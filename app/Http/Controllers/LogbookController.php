<?php

namespace App\Http\Controllers;

use App\Models\Logbook;
use App\Models\Item;
use App\Models\ChecklistPemeriksaan;
use App\Models\ChecklistKeteranganHarian;
use App\Models\ChecklistCrewHarian;
use App\Models\CrewPengganti;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LogbookController extends Controller
{
    /**
     * Dashboard admin Logbook Studio.
     * Statistik kondisi hanya mengambil pemeriksaan terbaru setiap barang pada hari ini.
     * Karena dibatasi tanggal hari ini, rekap akan mulai dari nol pada hari berikutnya
     * sampai ada pemeriksaan baru yang disimpan.
     */
    public function index(Request $request)
    {
        $hariIni = now('Asia/Jakarta')->toDateString();

        $studios = [
            [
                'database' => 'Studio Master Control Room',
                'nama' => 'Master Control Room',
                'kode' => 'STUDIO 01',
                'slug' => 'mcr',
            ],
            [
                'database' => 'Studio Berita',
                'nama' => 'Studio Berita',
                'kode' => 'STUDIO 02',
                'slug' => 'berita',
            ],
            [
                'database' => 'Studio Penyiaran',
                'nama' => 'Studio 9',
                'kode' => 'STUDIO 03',
                'slug' => 'penyiaran',
            ],
        ];

        $ringkasanStudio = collect();
        $totalBarang = 0;
        $totalBaik = 0;
        $totalError = 0;
        $totalRusak = 0;
        $totalSudahDiperiksa = 0;
        $totalBelumDiperiksa = 0;

        foreach ($studios as $studio) {
            $items = Item::where('studio', $studio['database'])->get();
            $totalItemStudio = $items->count();

            // Jika satu barang diperiksa lebih dari sekali hari ini, gunakan catatan terakhir.
            $pemeriksaanHariIni = ChecklistPemeriksaan::with('item')
                ->whereDate('tanggal_pemeriksaan', $hariIni)
                ->whereIn('item_id', $items->pluck('id'))
                ->orderByDesc('id')
                ->get()
                ->unique('item_id')
                ->values();

            $baik = $pemeriksaanHariIni->where('kondisi', 'Baik')->count();
            $error = $pemeriksaanHariIni->where('kondisi', 'Error')->count();
            $rusak = $pemeriksaanHariIni->where('kondisi', 'Rusak')->count();
            $sudahDiperiksa = $pemeriksaanHariIni->count();
            $belumDiperiksa = max(0, $totalItemStudio - $sudahDiperiksa);

            $ringkasanStudio->push((object) [
                'nama' => $studio['nama'],
                'database' => $studio['database'],
                'kode' => $studio['kode'],
                'slug' => $studio['slug'],
                'total_barang' => $totalItemStudio,
                'baik' => $baik,
                'error' => $error,
                'rusak' => $rusak,
                'sudah_diperiksa' => $sudahDiperiksa,
                'belum_diperiksa' => $belumDiperiksa,
                'selesai' => $totalItemStudio > 0 && $sudahDiperiksa >= $totalItemStudio,
            ]);

            $totalBarang += $totalItemStudio;
            $totalBaik += $baik;
            $totalError += $error;
            $totalRusak += $rusak;
            $totalSudahDiperiksa += $sudahDiperiksa;
            $totalBelumDiperiksa += $belumDiperiksa;
        }

        $totalStudioSelesai = $ringkasanStudio->where('selesai', true)->count();
        $totalStudioBelumSelesai = $ringkasanStudio->where('selesai', false)->count();

        return view('logbooks.home', compact(
            'hariIni',
            'ringkasanStudio',
            'totalBarang',
            'totalBaik',
            'totalError',
            'totalRusak',
            'totalSudahDiperiksa',
            'totalBelumDiperiksa',
            'totalStudioSelesai',
            'totalStudioBelumSelesai'
        ));
    }

    /**
     * Halaman laporan logbook dan pemeriksaan kondisi barang.
     */
    public function reports(Request $request)
    {
        $studioMap = [
            'berita' => 'Studio Berita',
            'Studio Berita' => 'Studio Berita',
            'penyiaran' => 'Studio Penyiaran',
            'Studio Penyiaran' => 'Studio Penyiaran',
            'mcr' => 'Studio Master Control Room',
            'master_control_room' => 'Studio Master Control Room',
            'studio_master_control_room' => 'Studio Master Control Room',
            'Master Control Room' => 'Studio Master Control Room',
            'Studio Master Control Room' => 'Studio Master Control Room',
        ];

        $studioInput = $request->query('studio');
        $studioBarang = $studioMap[$studioInput] ?? null;

        /*
        |--------------------------------------------------------------------------
        | LAPORAN LOGBOOK AKTIVITAS
        |--------------------------------------------------------------------------
        */

        $query = Logbook::query();

        if ($request->filled('studio')) {
            $kodeStudio = [
                'berita' => 'berita',
                'Studio Berita' => 'berita',
                'penyiaran' => 'penyiaran',
                'Studio Penyiaran' => 'penyiaran',
                'mcr' => 'mcr',
                'master_control_room' => 'mcr',
                'studio_master_control_room' => 'mcr',
                'Master Control Room' => 'mcr',
                'Studio Master Control Room' => 'mcr',
            ][$studioInput] ?? null;

            if ($kodeStudio) {
                $query->where('studio', $kodeStudio);
            }
        }

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate(
                'tanggal',
                '>=',
                $request->tanggal_mulai
            );
        }

        if ($request->filled('tanggal_akhir')) {
            $query->whereDate(
                'tanggal',
                '<=',
                $request->tanggal_akhir
            );
        }

        /*
        |--------------------------------------------------------------------------
        | LAPORAN PERSONEL UNIT KERJA
        |--------------------------------------------------------------------------
        */

        $crewQuery = ChecklistCrewHarian::query();

        if ($studioBarang) {
            $crewQuery->where('studio', $studioBarang);
        }

        if ($request->filled('tanggal_mulai')) {
            $crewQuery->whereDate('tanggal', '>=', $request->tanggal_mulai);
        }

        if ($request->filled('tanggal_akhir')) {
            $crewQuery->whereDate('tanggal', '<=', $request->tanggal_akhir);
        }

        $personelUnitKerja = $crewQuery
            ->orderByDesc('tanggal')
            ->orderBy('studio')
            ->orderBy('nama_crew')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | LAPORAN CREW PENGGANTI
        |--------------------------------------------------------------------------
        | Data diambil dari tabel crew_penggantis dan mengikuti filter laporan.
        */

        $crewPenggantiQuery = CrewPengganti::query();

        if ($studioBarang) {
            $crewPenggantiQuery->where('studio', $studioBarang);
        }

        if ($request->filled('tanggal_mulai')) {
            $crewPenggantiQuery->whereDate('tanggal', '>=', $request->tanggal_mulai);
        }

        if ($request->filled('tanggal_akhir')) {
            $crewPenggantiQuery->whereDate('tanggal', '<=', $request->tanggal_akhir);
        }

        $laporanCrewPengganti = $crewPenggantiQuery
            ->orderByDesc('tanggal')
            ->orderBy('studio')
            ->orderBy('unit_kerja')
            ->orderBy('nama_crew')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | REKAP FREKUENSI PENGISIAN CREW
        |--------------------------------------------------------------------------
        | Persentase dihitung dari total seluruh catatan crew sesuai filter
        | studio dan rentang tanggal yang sedang dipilih.
        */
        // Rekap nama orang yang bertugas; nama_crew adalah nama unit kerja.
        $personelTerisi = $personelUnitKerja->filter(function ($personel) {
            return trim((string) ($personel->keterangan ?? '')) !== '';
        });

        $totalPengisianCrew = $personelTerisi->count();

        $rekapCrew = $personelTerisi
            ->groupBy(function ($personel) {
                return trim((string) ($personel->keterangan ?? ''));
            })
            ->map(function ($dataCrew, $namaCrew) use ($totalPengisianCrew) {
                $jumlahPengisian = $dataCrew->count();

                return (object) [
                    'nama_crew' => $namaCrew,
                    'jumlah_pengisian' => $jumlahPengisian,
                    'persentase' => $totalPengisianCrew > 0
                        ? ($jumlahPengisian / $totalPengisianCrew) * 100
                        : 0,
                ];
            })
            ->sortByDesc('jumlah_pengisian')
            ->values();

        /*
        |--------------------------------------------------------------------------
        | LAPORAN PENYELESAIAN CHECKLIST
        |--------------------------------------------------------------------------
        | Nama kepala studio diambil dari akun yang melakukan Simpan Semua.
        */

        $laporanSubmitQuery = ChecklistKeteranganHarian::query()
            ->leftJoin(
                'users',
                'checklist_keterangan_harians.user_id',
                '=',
                'users.id'
            )
            ->select(
                'checklist_keterangan_harians.*',
                'users.name as nama_kepala_studio'
            )
            ->whereNotNull('checklist_keterangan_harians.waktu_submit');

        if ($studioBarang) {
            $laporanSubmitQuery->where(
                'checklist_keterangan_harians.studio',
                $studioBarang
            );
        }

        if ($request->filled('tanggal_mulai')) {
            $laporanSubmitQuery->whereDate(
                'checklist_keterangan_harians.tanggal',
                '>=',
                $request->tanggal_mulai
            );
        }

        if ($request->filled('tanggal_akhir')) {
            $laporanSubmitQuery->whereDate(
                'checklist_keterangan_harians.tanggal',
                '<=',
                $request->tanggal_akhir
            );
        }

        $laporanPenyelesaian = $laporanSubmitQuery
            ->orderByDesc('checklist_keterangan_harians.tanggal')
            ->orderBy('checklist_keterangan_harians.studio')
            ->get();

        $logbooks = $query
            ->orderByDesc('tanggal')
            ->orderByDesc('jam_mulai')
            ->get();

        $totalLogbook = $logbooks->count();

        $totalNormal = $logbooks
            ->where('kondisi_akhir', 'Normal')
            ->count();

        $totalPerluPerbaikan = $logbooks
            ->where('kondisi_akhir', 'Perlu Perbaikan')
            ->count();

        $totalBelumSelesai = $logbooks
            ->where('kondisi_akhir', 'Belum Selesai')
            ->count();

        /*
        |--------------------------------------------------------------------------
        | LAPORAN CHECKLIST KONDISI BARANG
        |--------------------------------------------------------------------------
        */

        $checklistQuery = ChecklistPemeriksaan::with([
            'item',
            'user',
        ]);

        if ($studioBarang) {
            $checklistQuery->whereHas('item', function ($q) use ($studioBarang) {
                $q->where('studio', $studioBarang);
            });
        }

        if ($request->filled('tanggal_mulai')) {
            $checklistQuery->whereDate(
                'tanggal_pemeriksaan',
                '>=',
                $request->tanggal_mulai
            );
        }

        if ($request->filled('tanggal_akhir')) {
            $checklistQuery->whereDate(
                'tanggal_pemeriksaan',
                '<=',
                $request->tanggal_akhir
            );
        }

        $pemeriksaan = $checklistQuery
            ->orderByDesc('tanggal_pemeriksaan')
            ->orderBy('item_id')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | MENGAMBIL KETERANGAN DAN FOTO TANDA TANGAN HARIAN
        |--------------------------------------------------------------------------
        */

        $daftarStudio = $pemeriksaan
            ->filter(fn ($row) => $row->item !== null)
            ->map(fn ($row) => $row->item->studio)
            ->unique()
            ->values();

        $keteranganQuery = ChecklistKeteranganHarian::with('user');

        if ($studioBarang) {
            $keteranganQuery->where('studio', $studioBarang);
        }

        if ($request->filled('tanggal_mulai')) {
            $keteranganQuery->whereDate(
                'tanggal',
                '>=',
                $request->tanggal_mulai
            );
        }

        if ($request->filled('tanggal_akhir')) {
            $keteranganQuery->whereDate(
                'tanggal',
                '<=',
                $request->tanggal_akhir
            );
        }

        $dataKeterangan = $keteranganQuery
            ->orderByDesc('tanggal')
            ->orderBy('studio')
            ->get();

        // Data keterangan umum ditampilkan pada tabel tersendiri di halaman Admin.
        $laporanKeteranganHarian = $dataKeterangan
            ->filter(function ($data) {
                return !empty(trim((string) $data->keterangan));
            })
            ->values();

        /*
         * Membuat indeks berdasarkan studio dan tanggal.
         */
        $keteranganMap = $dataKeterangan->keyBy(function ($data) {
            return $data->studio . '|' .
                $data->tanggal->format('Y-m-d');
        });

        /*
         * Menggabungkan keterangan dan foto ke data pemeriksaan.
         */
        $pemeriksaan->each(function ($row) use ($keteranganMap) {

            $studio = $row->item?->studio;

            $tanggal = $row->tanggal_pemeriksaan
                ? $row->tanggal_pemeriksaan->format('Y-m-d')
                : null;

            $key = $studio . '|' . $tanggal;

            $keteranganHarian = $keteranganMap->get($key);

            $row->keterangan_harian = $keteranganHarian?->keterangan;

            $row->foto_tanda_tangan = $keteranganHarian?->foto_tanda_tangan;

        });

        /*
        |--------------------------------------------------------------------------
        | REKAPITULASI PEMERIKSAAN
        |--------------------------------------------------------------------------
        */

        $totalPemeriksaan = $pemeriksaan->count();

        $totalKondisiBaik = $pemeriksaan
            ->where('kondisi', 'Baik')
            ->count();

        $totalKondisiError = $pemeriksaan
            ->where('kondisi', 'Error')
            ->count();

        $totalKondisiRusak = $pemeriksaan
            ->where('kondisi', 'Rusak')
            ->count();

        // Persentase kondisi barang dibandingkan total seluruh pemeriksaan.
        $persentaseKondisiBaik = $totalPemeriksaan > 0
            ? ($totalKondisiBaik / $totalPemeriksaan) * 100
            : 0;

        $persentaseKondisiError = $totalPemeriksaan > 0
            ? ($totalKondisiError / $totalPemeriksaan) * 100
            : 0;

        $persentaseKondisiRusak = $totalPemeriksaan > 0
            ? ($totalKondisiRusak / $totalPemeriksaan) * 100
            : 0;

        // Distribusi kondisi per barang berdasarkan semua catatan barang itu.
        $pemeriksaanPerBarang = $pemeriksaan->groupBy('item_id');
        $pemeriksaan->each(function ($hasil) use ($pemeriksaanPerBarang) {
            $rows = $pemeriksaanPerBarang->get($hasil->item_id, collect());
            $total = $rows->count();
            $hasil->persentase_baik = $total ? $rows->where('kondisi', 'Baik')->count() / $total * 100 : 0;
            $hasil->persentase_error = $total ? $rows->where('kondisi', 'Error')->count() / $total * 100 : 0;
            $hasil->persentase_rusak = $total ? $rows->where('kondisi', 'Rusak')->count() / $total * 100 : 0;
        });

        // Rekap kehadiran crew berdasarkan jumlah pemeriksaan yang dilakukan.
        // Persentase kehadiran = jumlah pemeriksaan crew / total seluruh pemeriksaan x 100.
        $rekapPemeriksaanCrew = $pemeriksaan
            ->groupBy(fn ($hasil) => $hasil->user_id ?? ('tanpa-user-' . ($hasil->user->name ?? '')))
            ->map(function ($rows) use ($totalPemeriksaan) {
                $totalCrew = $rows->count();

                return (object) [
                    'nama_crew' => $rows->first()->user->name ?? 'Pengguna tidak ditemukan',
                    'total_pemeriksaan' => $totalCrew,
                    'persentase_kehadiran' => $totalPemeriksaan > 0
                        ? ($totalCrew / $totalPemeriksaan) * 100
                        : 0,
                ];
            })
            ->sortByDesc('total_pemeriksaan')
            ->values();

        /*
         |--------------------------------------------------------------------------
         | REKAP PENGGUNAAN USER: LOGIN + AKTIVITAS APLIKASI
         |--------------------------------------------------------------------------
         | Aktivitas lama tetap dapat dihitung dari data logbook dan checklist
         | yang sudah tersimpan, meskipun riwayat login belum tersedia.
         */
        $loginCounts = DB::table('user_login_histories')
            ->select('user_id', DB::raw('COUNT(*) as jumlah'))
            ->when($request->filled('tanggal_mulai'), function ($q) use ($request) {
                $q->whereDate('logged_in_at', '>=', $request->tanggal_mulai);
            })
            ->when($request->filled('tanggal_akhir'), function ($q) use ($request) {
                $q->whereDate('logged_in_at', '<=', $request->tanggal_akhir);
            })
            ->groupBy('user_id')
            ->pluck('jumlah', 'user_id');

        // Aktivitas pembuatan logbook.
        $logbookActivityQuery = (clone $query)
            // Hapus pengurutan laporan utama agar query agregasi aman
            // pada MySQL dengan mode ONLY_FULL_GROUP_BY.
            ->reorder()
            ->whereNotNull('user_id');

        $logbookActivityCounts = $logbookActivityQuery
            ->select('user_id', DB::raw('COUNT(*) as jumlah'))
            ->groupBy('user_id')
            ->pluck('jumlah', 'user_id');

        // Aktivitas pemeriksaan barang pada checklist.
        $checklistActivityQuery = ChecklistPemeriksaan::query()
            ->whereNotNull('user_id');

        if ($studioBarang) {
            $checklistActivityQuery->whereHas('item', function ($q) use ($studioBarang) {
                $q->where('studio', $studioBarang);
            });
        }

        if ($request->filled('tanggal_mulai')) {
            $checklistActivityQuery->whereDate('tanggal_pemeriksaan', '>=', $request->tanggal_mulai);
        }

        if ($request->filled('tanggal_akhir')) {
            $checklistActivityQuery->whereDate('tanggal_pemeriksaan', '<=', $request->tanggal_akhir);
        }

        $checklistActivityCounts = $checklistActivityQuery
            ->select('user_id', DB::raw('COUNT(*) as jumlah'))
            ->groupBy('user_id')
            ->pluck('jumlah', 'user_id');

        // Aktivitas pengisian personel unit kerja.
        $crewActivityQuery = ChecklistCrewHarian::query()
            ->whereNotNull('user_id');

        if ($studioBarang) {
            $crewActivityQuery->where('studio', $studioBarang);
        }

        if ($request->filled('tanggal_mulai')) {
            $crewActivityQuery->whereDate('tanggal', '>=', $request->tanggal_mulai);
        }

        if ($request->filled('tanggal_akhir')) {
            $crewActivityQuery->whereDate('tanggal', '<=', $request->tanggal_akhir);
        }

        $crewActivityCounts = $crewActivityQuery
            ->select('user_id', DB::raw('COUNT(*) as jumlah'))
            ->groupBy('user_id')
            ->pluck('jumlah', 'user_id');

        // Aktivitas pengisian keterangan harian / submit checklist.
        $keteranganActivityQuery = ChecklistKeteranganHarian::query()
            ->whereNotNull('user_id');

        if ($studioBarang) {
            $keteranganActivityQuery->where('studio', $studioBarang);
        }

        if ($request->filled('tanggal_mulai')) {
            $keteranganActivityQuery->whereDate('tanggal', '>=', $request->tanggal_mulai);
        }

        if ($request->filled('tanggal_akhir')) {
            $keteranganActivityQuery->whereDate('tanggal', '<=', $request->tanggal_akhir);
        }

        $keteranganActivityCounts = $keteranganActivityQuery
            ->select('user_id', DB::raw('COUNT(*) as jumlah'))
            ->groupBy('user_id')
            ->pluck('jumlah', 'user_id');

        // Tampilkan seluruh user, termasuk user yang belum memiliki aktivitas (0%).
        $rekapPenggunaanUser = DB::table('users')
            ->select('id', 'name')
            ->orderBy('name')
            ->get()
            ->map(function ($user) use (
                $loginCounts,
                $logbookActivityCounts,
                $checklistActivityCounts,
                $crewActivityCounts,
                $keteranganActivityCounts
            ) {
                $userId = $user->id;

                $user->jumlah_login = (int) ($loginCounts[$userId] ?? 0);

                $user->jumlah_aktivitas =
                    (int) ($logbookActivityCounts[$userId] ?? 0)
                    + (int) ($checklistActivityCounts[$userId] ?? 0)
                    + (int) ($crewActivityCounts[$userId] ?? 0)
                    + (int) ($keteranganActivityCounts[$userId] ?? 0);

                $user->total_penggunaan = $user->jumlah_login + $user->jumlah_aktivitas;

                return $user;
            });

        $totalLoginUser = (int) $rekapPenggunaanUser->sum('jumlah_login');
        $totalAktivitasUser = (int) $rekapPenggunaanUser->sum('jumlah_aktivitas');
        $totalPenggunaanUser = $totalLoginUser + $totalAktivitasUser;

        $rekapPenggunaanUser->each(function ($user) use ($totalPenggunaanUser) {
            $user->persentase_penggunaan = $totalPenggunaanUser > 0
                ? ($user->total_penggunaan / $totalPenggunaanUser) * 100
                : 0;
        });

        $rekapPenggunaanUser = $rekapPenggunaanUser
            ->sortByDesc('total_penggunaan')
            ->values();

        return view('reports.index', compact(
            'logbooks',
            'totalLogbook',
            'totalNormal',
            'totalPerluPerbaikan',
            'totalBelumSelesai',
            'pemeriksaan',
            'totalPemeriksaan',
            'totalKondisiBaik',
            'totalKondisiError',
            'totalKondisiRusak',
            'persentaseKondisiBaik',
            'persentaseKondisiError',
            'persentaseKondisiRusak',
            'rekapPemeriksaanCrew',
            'personelUnitKerja',
            'laporanCrewPengganti',
            'rekapCrew',
            'totalPengisianCrew',
            'laporanPenyelesaian',
            'laporanKeteranganHarian',
            'rekapPenggunaanUser',
            'totalLoginUser',
            'totalAktivitasUser',
            'totalPenggunaanUser'
        ));
    }

    /**
     * Form tambah logbook.
     */
    public function create()
    {
        return view('logbooks.create');
    }

    /**
     * Simpan logbook baru.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'tanggal' => ['required', 'date'],
            'studio' => ['required', 'in:berita,penyiaran,mcr'],
            'jam_mulai' => ['required'],
            'jam_selesai' => ['required'],
            'jenis_kegiatan' => ['required', 'string'],
            'nama_kegiatan' => ['required', 'string', 'max:255'],
            'uraian_kegiatan' => ['required', 'string'],
            'petugas' => ['required', 'string', 'max:255'],
            'kendala' => ['nullable', 'string'],
            'penyebab' => ['nullable', 'string'],
            'penanganan' => ['nullable', 'string'],
            'kondisi_akhir' => ['nullable', 'string'],
            'nama_pelapor' => ['nullable', 'string', 'max:255'],
        ]);

        $data['user_id'] = Auth::id();

        Logbook::create($data);

        return redirect('/logbooks')
            ->with('success', 'Logbook berhasil disimpan!');
    }
}
