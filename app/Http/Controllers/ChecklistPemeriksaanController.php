<?php

namespace App\Http\Controllers;

use App\Models\ChecklistPemeriksaan;
use App\Models\ChecklistKeteranganHarian;
use App\Models\ChecklistCrewHarian;
use App\Models\Item;
use App\Models\StudioCrew;
use App\Models\CrewPengganti;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ChecklistPemeriksaanController extends Controller
{
    private const STUDIOS = [
        'Studio Master Control Room',
        'Studio Berita',
        'Studio Penyiaran',
    ];

    /*
    |--------------------------------------------------------------------------
    | HALAMAN CHECKLIST
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $validated = $request->validate([
            'studio' => [
                'required',
                'string',
                Rule::in(self::STUDIOS),
            ],
            'tanggal_crew' => [
                'nullable',
                'date_format:Y-m-d',
            ],
        ]);

        $studio = $validated['studio'];
        $tanggal = now('Asia/Jakarta')->toDateString();
        $tanggalCrew = $validated['tanggal_crew'] ?? $tanggal;

        // Urutkan nama barang secara natural.
        $items = Item::where('studio', $studio)
            ->get()
            ->sort(function ($a, $b) {
                return strnatcasecmp($a->nama_barang, $b->nama_barang);
            })
            ->values();

        $pemeriksaan = ChecklistPemeriksaan::whereDate(
            'tanggal_pemeriksaan',
            $tanggal
        )
            ->whereIn('item_id', $items->pluck('id'))
            ->get()
            ->keyBy('item_id');

        $keteranganHarian = ChecklistKeteranganHarian::where(
            'studio',
            $studio
        )
            ->whereDate('tanggal', $tanggal)
            ->first();

        $crewRecords = ChecklistCrewHarian::where('studio', $studio)
            ->whereDate('tanggal', $tanggalCrew)
            ->get()
            ->keyBy('nama_crew');

        // Mengambil daftar unit kerja dari pengaturan Admin.
        $crewList = StudioCrew::where('studio', $studio)
            ->orderBy('nama_crew')
            ->get();

        // Crew Pengganti di halaman checklist adalah daftar sementara.
        // Data tersimpan tetap berada di database untuk laporan admin,
        // tetapi tidak dimunculkan kembali setelah halaman dibuka/di-refresh.
        $crewPengganti = collect();

        return view('dashboard.checklist', compact(
            'tanggal',
            'tanggalCrew',
            'studio',
            'items',
            'pemeriksaan',
            'keteranganHarian',
            'crewRecords',
            'crewList',
            'crewPengganti'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | MENYIMPAN PEMERIKSAAN SATU BARANG
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $validated = $request->validate([
            'studio' => [
                'required',
                'string',
                Rule::in(self::STUDIOS),
            ],
            'item_id' => [
                'required',
                'integer',
                Rule::exists('items', 'id')
                    ->where('studio', $request->input('studio')),
            ],
            'kondisi' => [
                'required',
                Rule::in(['Baik', 'Error', 'Rusak']),
            ],
            'catatan' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        $tanggal = now('Asia/Jakarta')->toDateString();

        DB::transaction(function () use ($validated, $tanggal) {
            ChecklistPemeriksaan::updateOrCreate(
                [
                    'item_id' => $validated['item_id'],
                    'tanggal_pemeriksaan' => $tanggal,
                ],
                [
                    'user_id' => Auth::id(),
                    'kondisi' => $validated['kondisi'],
                    'catatan' => $validated['catatan'] ?? null,
                ]
            );

            Item::whereKey($validated['item_id'])->update([
                'kondisi_barang' => $validated['kondisi'],
            ]);
        });

        return redirect()
            ->route('dashboard.checklist', [
                'studio' => $validated['studio'],
            ])
            ->with('success', 'Pemeriksaan barang berhasil disimpan.');
    }

    /*
    |--------------------------------------------------------------------------
    | MENYIMPAN PERSONEL UNIT KERJA
    |--------------------------------------------------------------------------
    */

    public function storeCrew(Request $request)
    {
        $validated = $request->validate([
            'studio' => [
                'required',
                'string',
                Rule::in(self::STUDIOS),
            ],
            'tanggal_crew' => [
                'required',
                'date_format:Y-m-d',
            ],
            'crew' => [
                'required',
                'array',
            ],
            'crew.*' => [
                'nullable',
                'string',
                'max:100',
                'regex:/^[\pL\s.\'-]+$/u',
            ],
        ]);

        $studio = $validated['studio'];
        $tanggalCrew = $validated['tanggal_crew'];
        $crewInput = $validated['crew'];

        DB::transaction(function () use ($studio, $tanggalCrew, $crewInput) {
            foreach ($crewInput as $unit => $namaCrew) {
                ChecklistCrewHarian::updateOrCreate(
                    [
                        'studio' => $studio,
                        'tanggal' => $tanggalCrew,
                        'nama_crew' => trim((string) $unit),
                    ],
                    [
                        'user_id' => Auth::id(),
                        'keterangan' => trim((string) $namaCrew) !== ''
                            ? trim((string) $namaCrew)
                            : null,
                    ]
                );
            }
        });

        return redirect()
            ->route('dashboard.checklist', [
                'studio' => $studio,
                'tanggal_crew' => $tanggalCrew,
            ])
            ->with('success', 'Nama crew berhasil disimpan.');
    }

    /*
    |--------------------------------------------------------------------------
    | MENAMBAHKAN UNIT KERJA DARI HALAMAN CHECKLIST
    |--------------------------------------------------------------------------
    */

    public function storeCrewUnit(Request $request)
    {
        $request->merge([
            'nama_crew' => trim((string) $request->input('nama_crew')),
        ]);

        $validated = $request->validate([
            'studio' => [
                'required',
                'string',
                Rule::in(self::STUDIOS),
            ],
            'tanggal_crew' => [
                'nullable',
                'date_format:Y-m-d',
            ],
            'nama_crew' => [
                'required',
                'string',
                'max:100',
                'regex:/^[\pL\s.\'-]+$/u',
                Rule::unique('studio_crews', 'nama_crew')
                    ->where(fn ($query) => $query->where(
                        'studio',
                        $request->input('studio')
                    )),
            ],
        ], [
            'nama_crew.required' => 'Nama unit kerja wajib diisi.',
            'nama_crew.regex' => 'Nama unit kerja hanya boleh berisi huruf, spasi, titik, apostrof, atau tanda hubung.',
            'nama_crew.unique' => 'Unit kerja tersebut sudah terdaftar pada studio ini.',
        ]);

        StudioCrew::create([
            'studio' => $validated['studio'],
            'nama_crew' => $validated['nama_crew'],
        ]);

        return redirect()
            ->route('dashboard.checklist', [
                'studio' => $validated['studio'],
                'tanggal_crew' => $validated['tanggal_crew']
                    ?? now('Asia/Jakarta')->toDateString(),
            ])
            ->with('success', 'Unit kerja berhasil ditambahkan.');
    }

    /**
     * Mengubah nama unit kerja tanpa menghapus riwayat personel sebelumnya.
     */
    public function updateCrewUnit(Request $request, $id)
    {
        $validated = $request->validate([
            'studio' => ['required', 'string', Rule::in(self::STUDIOS)],
            'tanggal_crew' => ['nullable', 'date_format:Y-m-d'],
            'nama_crew' => [
                'required', 'string', 'max:100',
                'regex:/^[\pL\s.\'-]+$/u',
            ],
        ], [
            'nama_crew.regex' => 'Nama unit kerja hanya boleh berisi huruf, spasi, titik, apostrof, atau tanda hubung.',
        ]);

        $unit = StudioCrew::where('studio', $validated['studio'])->findOrFail($id);
        $namaLama = $unit->nama_crew;
        $namaBaru = trim($validated['nama_crew']);

        $sudahAda = StudioCrew::where('studio', $validated['studio'])
            ->where('nama_crew', $namaBaru)
            ->where('id', '!=', $unit->id)
            ->exists();

        if ($sudahAda) {
            return back()->withErrors(['nama_crew' => 'Nama unit kerja tersebut sudah digunakan di studio ini.']);
        }

        DB::transaction(function () use ($unit, $namaLama, $namaBaru, $validated) {
            $unit->update(['nama_crew' => $namaBaru]);
            ChecklistCrewHarian::where('studio', $validated['studio'])
                ->where('nama_crew', $namaLama)
                ->update(['nama_crew' => $namaBaru]);
        });

        return redirect()->route('dashboard.checklist', [
            'studio' => $validated['studio'],
            'tanggal_crew' => $validated['tanggal_crew'] ?? now('Asia/Jakarta')->toDateString(),
        ])->with('success', 'Nama unit kerja berhasil diperbarui.');
    }

    /*
    |--------------------------------------------------------------------------
    | MENYIMPAN KETERANGAN HARIAN DAN TANDA TANGAN
    |--------------------------------------------------------------------------
    */

    public function storeKeterangan(Request $request)
    {
        $validated = $request->validate([
            'studio' => [
                'required',
                'string',
                Rule::in(self::STUDIOS),
            ],
            'keterangan' => [
                'nullable',
                'string',
                'max:5000',
            ],
            'foto_tanda_tangan' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        $tanggal = now('Asia/Jakarta')->toDateString();

        $old = ChecklistKeteranganHarian::where(
            'studio',
            $validated['studio']
        )
            ->whereDate('tanggal', $tanggal)
            ->first();

        $foto = $old?->foto_tanda_tangan;

        if ($request->hasFile('foto_tanda_tangan')) {
            $foto = $request->file('foto_tanda_tangan')
                ->store('tanda-tangan', 'public');
        }

        ChecklistKeteranganHarian::updateOrCreate(
            [
                'studio' => $validated['studio'],
                'tanggal' => $tanggal,
            ],
            [
                'user_id' => Auth::id(),
                'keterangan' => $validated['keterangan'] ?? null,
                'foto_tanda_tangan' => $foto,
            ]
        );

        if (
            $old?->foto_tanda_tangan
            && $foto !== $old->foto_tanda_tangan
        ) {
            Storage::disk('public')->delete(
                $old->foto_tanda_tangan
            );
        }

        return redirect()
            ->route('dashboard.checklist', [
                'studio' => $validated['studio'],
            ])
            ->with('success', 'Keterangan dan tanda tangan berhasil disimpan.');
    }

    /*
    |--------------------------------------------------------------------------
    | MENAMBAHKAN PERALATAN CHECKLIST
    |--------------------------------------------------------------------------
    */

    public function storeChecklistItem(Request $request)
    {
        $validated = $request->validate([
            'studio' => [
                'required',
                'string',
                Rule::in(self::STUDIOS),
            ],
            'nama_barang' => [
                'required',
                'string',
                'max:255',
            ],
        ]);

        Item::create([
            'studio' => $validated['studio'],
            'nama_barang' => trim($validated['nama_barang']),
            'tahun_masuk' => null,
            'status_barang' => 'Tersedia',
            'kondisi_barang' => 'Baik',
        ]);

        return redirect()
            ->route('dashboard.checklist', [
                'studio' => $validated['studio'],
            ])
            ->with('success', 'Peralatan baru berhasil ditambahkan ke checklist.');
    }

    /*
    |--------------------------------------------------------------------------
    | MENGUBAH NAMA PERALATAN CHECKLIST
    |--------------------------------------------------------------------------
    */

    public function updateChecklistItem(Request $request, int $item)
    {
        $validated = $request->validate([
            'studio' => [
                'required',
                'string',
                Rule::in(self::STUDIOS),
            ],
            'nama_barang' => [
                'required',
                'string',
                'max:255',
                Rule::unique('items', 'nama_barang')
                    ->where(
                        fn ($query) => $query->where(
                            'studio',
                            $request->input('studio')
                        )
                    )
                    ->ignore($item),
            ],
        ]);

        $barang = Item::where(
            'studio',
            $validated['studio']
        )->findOrFail($item);

        $barang->nama_barang = trim($validated['nama_barang']);
        $barang->save();

        return redirect()
            ->route('dashboard.checklist', [
                'studio' => $validated['studio'],
            ])
            ->with('success', 'Nama barang berhasil diperbarui.');
    }

    /*
    |--------------------------------------------------------------------------
    | RIWAYAT PEMERIKSAAN
    |--------------------------------------------------------------------------
    */

    public function history(Request $request)
    {
        $validated = $request->validate([
            'studio' => [
                'required',
                'string',
                Rule::in(self::STUDIOS),
            ],
            'tanggal' => [
                'nullable',
                'date_format:Y-m-d',
            ],
        ]);

        $query = ChecklistPemeriksaan::with(['item', 'user'])
            ->whereHas(
                'item',
                fn ($q) => $q->where(
                    'studio',
                    $validated['studio']
                )
            )
            ->orderByDesc('tanggal_pemeriksaan')
            ->orderBy('item_id');

        if (!empty($validated['tanggal'])) {
            $query->whereDate(
                'tanggal_pemeriksaan',
                $validated['tanggal']
            );
        }

        $riwayat = $query->paginate(15)->withQueryString();

        $tanggal = $validated['tanggal'] ?? null;
        $studio = $validated['studio'];

        return view('dashboard.history', compact(
            'riwayat',
            'tanggal',
            'studio'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | MENYIMPAN SEMUA CHECKLIST DAN PERSONEL
    |--------------------------------------------------------------------------
    */

    
public function storeAll(Request $request)
{
    $validated = $request->validate([
        'studio' => [
            'required',
            'string',
            Rule::in(self::STUDIOS),
        ],

        // Validasi tanggal personel
        'tanggal_crew' => [
            'required',
            'date_format:Y-m-d',
            'after_or_equal:' . now('Asia/Jakarta')->toDateString(),
        ],

        // Validasi data personel
        'crew' => [
            'required',
            'array',
        ],
        'crew.*' => [
            'nullable',
            'string',
            'max:100',
            'regex:/^[\pL\s.\'-]+$/u',
        ],

        // Validasi pemeriksaan barang
        'pemeriksaan' => [
            'required',
            'array',
        ],
        'pemeriksaan.*.kondisi' => [
            'required',
            Rule::in(['Baik', 'Error', 'Rusak']),
        ],
        'pemeriksaan.*.catatan' => [
            'nullable',
            'string',
            'max:1000',
        ],

        // Validasi keterangan dan tanda tangan
        'keterangan' => [
            'nullable',
            'string',
            'max:5000',
        ],
        'foto_tanda_tangan' => [
            'nullable',
            'image',
            'mimes:jpg,jpeg,png,webp',
            'max:2048',
        ],
        // Crew pengganti disimpan bersama tombol Simpan Semua Pemeriksaan.
        'crew_pengganti_existing' => ['nullable', 'array'],
        'crew_pengganti_existing.*.unit_kerja' => ['nullable', 'string', 'max:100', 'regex:/^[\pL\s.\'-]*$/u'],
        'crew_pengganti_existing.*.nama_crew' => ['required', 'string', 'max:100', 'regex:/^[\pL\s.\'-]+$/u'],
        'crew_pengganti_baru' => ['nullable', 'array'],
        'crew_pengganti_baru.*.unit_kerja' => ['nullable', 'string', 'max:100', 'regex:/^[\pL\s.\'-]*$/u'],
        'crew_pengganti_baru.*.nama_crew' => ['required', 'string', 'max:100', 'regex:/^[\pL\s.\'-]+$/u'],
    ], [
        'pemeriksaan.*.kondisi.required' =>
            'Semua kondisi barang wajib dipilih sebelum menyimpan.',
    ]);

    $studio = $validated['studio'];
    $today = now('Asia/Jakarta')->toDateString();
    $tanggalCrew = $validated['tanggal_crew'];
    $checks = $validated['pemeriksaan'];
    $crewData = $validated['crew'];

    /*
    |--------------------------------------------------------------------------
    | VALIDASI BARANG SESUAI STUDIO
    |--------------------------------------------------------------------------
    */

    $ids = array_map('intval', array_keys($checks));

    $validIds = Item::where('studio', $studio)
        ->whereIn('id', $ids)
        ->pluck('id')
        ->map(fn ($id) => (int) $id)
        ->all();

    if (count($validIds) !== count($ids)) {
        return back()
            ->withErrors([
                'pemeriksaan' => 'Ada barang yang tidak sesuai dengan studio ini.',
            ])
            ->withInput();
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDASI UNIT KERJA SESUAI STUDIO
    |--------------------------------------------------------------------------
    */

    $crewList = StudioCrew::where('studio', $studio)
        ->orderBy('nama_crew')
        ->pluck('nama_crew')
        ->all();

    $inputUnits = array_keys($crewData);
    $invalidUnits = array_diff($inputUnits, $crewList);

    if (!empty($invalidUnits)) {
        return back()
            ->withErrors([
                'crew' => 'Terdapat unit kerja yang tidak terdaftar pada studio ini.',
            ])
            ->withInput();
    }

    /*
    |--------------------------------------------------------------------------
    | FOTO TANDA TANGAN
    |--------------------------------------------------------------------------
    */

    $old = ChecklistKeteranganHarian::where('studio', $studio)
        ->whereDate('tanggal', $today)
        ->first();

    $oldPhoto = $old?->foto_tanda_tangan;
    $photo = $oldPhoto;

    if ($request->hasFile('foto_tanda_tangan')) {
        $photo = $request->file('foto_tanda_tangan')
            ->store('tanda-tangan', 'public');
    }

    try {
        DB::transaction(function () use (
            $validated,
            $studio,
            $today,
            $tanggalCrew,
            $checks,
            $crewData,
            $crewList,
            $photo
        ) {

            /*
            |--------------------------------------------------------------------------
            | SIMPAN PEMERIKSAAN BARANG
            |--------------------------------------------------------------------------
            */

            foreach ($checks as $id => $data) {
                ChecklistPemeriksaan::updateOrCreate(
                    [
                        'item_id' => (int) $id,
                        'tanggal_pemeriksaan' => $today,
                    ],
                    [
                        'user_id' => Auth::id(),
                        'kondisi' => $data['kondisi'],
                        'catatan' => $data['catatan'] ?? null,
                    ]
                );

                Item::where('id', (int) $id)
                    ->where('studio', $studio)
                    ->update([
                        'kondisi_barang' => $data['kondisi'],
                    ]);
            }

            /*
            |--------------------------------------------------------------------------
            | SIMPAN PERSONEL UNIT KERJA
            |--------------------------------------------------------------------------
            */

            foreach ($crewList as $unit) {
                ChecklistCrewHarian::updateOrCreate(
                    [
                        'studio' => $studio,
                        'tanggal' => $tanggalCrew,
                        'nama_crew' => $unit,
                    ],
                    [
                        'user_id' => Auth::id(),
                        'keterangan' => trim(
                            $crewData[$unit] ?? ''
                        ) ?: null,
                    ]
                );
            }

            /*
            |--------------------------------------------------------------------------
            | SIMPAN KETERANGAN DAN TANDA TANGAN
            |--------------------------------------------------------------------------
            */

            ChecklistKeteranganHarian::updateOrCreate(
                [
                    'studio' => $studio,
                    'tanggal' => $today,
                ],
                [
                    'user_id' => Auth::id(),
                    'keterangan' => $validated['keterangan'] ?? null,
                    'foto_tanda_tangan' => $photo,
                    'waktu_submit' => now('Asia/Jakarta'),
                ]
            );

            /*
            |--------------------------------------------------------------------------
            | SIMPAN CREW PENGGANTI BERSAMA PEMERIKSAAN
            |--------------------------------------------------------------------------
            */
            foreach (($validated['crew_pengganti_existing'] ?? []) as $replacementId => $data) {
                $replacement = CrewPengganti::where('studio', $studio)
                    ->whereDate('tanggal', $today)
                    ->find($replacementId);

                if ($replacement) {
                    $replacement->update([
                        'unit_kerja' => trim($data['unit_kerja'] ?? ''),
                        'nama_crew' => trim($data['nama_crew']),
                        'crew_pengganti' => trim($data['nama_crew']),
                    ]);
                }
            }

            foreach (($validated['crew_pengganti_baru'] ?? []) as $data) {
                $namaCrew = trim($data['nama_crew'] ?? '');
                if ($namaCrew === '') {
                    continue;
                }

                CrewPengganti::create([
                    'studio' => $studio,
                    'tanggal' => $today,
                    'unit_kerja' => trim($data['unit_kerja'] ?? ''),
                    'nama_crew' => $namaCrew,
                    'crew_pengganti' => $namaCrew,
                ]);
            }
        });

    } catch (\Throwable $e) {

        if ($photo && $photo !== $oldPhoto) {
            Storage::disk('public')->delete($photo);
        }

        throw $e;
    }

    /*
    |--------------------------------------------------------------------------
    | HAPUS FOTO LAMA JIKA DIGANTI
    |--------------------------------------------------------------------------
    */

    if ($oldPhoto && $photo !== $oldPhoto) {
        Storage::disk('public')->delete($oldPhoto);
    }

    /*
    |--------------------------------------------------------------------------
    | KEMBALI KE HALAMAN CHECKLIST
    |--------------------------------------------------------------------------
    */

    return redirect()
        ->route('dashboard.checklist', [
            'studio' => $studio,
            'tanggal_crew' => $tanggalCrew,
        ])
        ->with(
            'success',
            'Checklist pemeriksaan, personel unit kerja, dan keterangan berhasil disimpan.'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | CREW PENGGANTI
    |--------------------------------------------------------------------------
    */

    public function storeCrewPengganti(Request $request)
    {
        $request->merge([
            'unit_kerja' => trim((string) $request->input('unit_kerja')),
            'nama_crew' => trim((string) $request->input('nama_crew')),
        ]);

        $validated = $request->validate([
            'studio' => ['required', 'string', Rule::in(self::STUDIOS)],
            'unit_kerja' => ['nullable', 'string', 'max:100', 'regex:/^[\pL\s.\'-]*$/u'],
            'nama_crew' => ['required', 'string', 'max:100', 'regex:/^[\pL\s.\'-]+$/u'],
        ]);

        CrewPengganti::create([
            'studio' => $validated['studio'],
            'tanggal' => now('Asia/Jakarta')->toDateString(),
            'unit_kerja' => $validated['unit_kerja'] ?? '',
            'nama_crew' => $validated['nama_crew'],
            'crew_pengganti' => $validated['nama_crew'],
        ]);

        return redirect()
            ->route('dashboard.checklist', ['studio' => $validated['studio']])
            ->with('success', 'Crew pengganti berhasil ditambahkan.');
    }

    public function updateCrewPengganti(Request $request, int $id)
    {
        $request->merge([
            'unit_kerja' => trim((string) $request->input('unit_kerja')),
            'nama_crew' => trim((string) $request->input('nama_crew')),
        ]);

        $validated = $request->validate([
            'studio' => ['required', 'string', Rule::in(self::STUDIOS)],
            'unit_kerja' => ['nullable', 'string', 'max:100', 'regex:/^[\pL\s.\'-]*$/u'],
            'nama_crew' => ['required', 'string', 'max:100', 'regex:/^[\pL\s.\'-]+$/u'],
        ]);

        $crew = CrewPengganti::where('studio', $validated['studio'])
            ->findOrFail($id);

        // Data historis tidak dapat diubah dari halaman checklist harian.
        if ($crew->tanggal !== now('Asia/Jakarta')->toDateString()) {
            return redirect()
                ->route('dashboard.checklist', ['studio' => $validated['studio']])
                ->with('error', 'Data crew pengganti tanggal sebelumnya tidak dapat diedit.');
        }

        $crew->update([
            'unit_kerja' => $validated['unit_kerja'] ?? '',
            'nama_crew' => $validated['nama_crew'],
            'crew_pengganti' => $validated['nama_crew'],
        ]);

        return redirect()
            ->route('dashboard.checklist', ['studio' => $validated['studio']])
            ->with('success', 'Data crew pengganti berhasil diperbarui.');
    }

}