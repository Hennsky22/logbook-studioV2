<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Pemeliharaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ManagementController extends Controller
{
    private const STUDIO_MAP = [
        'Master Control Room' => 'Studio Master Control Room',
        'Studio Master Control Room' => 'Studio Master Control Room',
        'Studio Berita' => 'Studio Berita',
        'Studio Penyiaran' => 'Studio Penyiaran',
        // Nama tampilan baru, tetap diarahkan ke nama studio lama di database.
        'Studio 9' => 'Studio Penyiaran',
    ];

    private function resolveStudio(?string $studio): string
    {
        return self::STUDIO_MAP[$studio ?? 'Master Control Room'] ?? self::STUDIO_MAP['Master Control Room'];
    }

    private function studioLabel(string $studio): string
    {
        return match ($studio) {
            'Studio Master Control Room' => 'Master Control Room',
            'Studio Penyiaran' => 'Studio 9',
            default => $studio,
        };
    }

    private function studioRedirect(string $studio)
    {
        return redirect()->route('items.index', ['studio' => $this->studioLabel($studio)]);
    }

    public function index()
    {
        $pemeliharaans = Pemeliharaan::with('item')->latest()->get();
        return view('management.maintenance', compact('pemeliharaans'));
    }

    public function loans()
    {
        return view('management.loans');
    }

    public function maintenance()
    {
        return view('management.maintenance');
    }

    public function items(Request $request)
    {
        $studio = $this->resolveStudio($request->query('studio'));
        $namaStudio = $this->studioLabel($studio);
        $query = Item::where('studio', $studio);

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(fn ($q) => $q->where('nama_barang', 'like', "%{$search}%")
                ->orWhere('merk', 'like', "%{$search}%")
                ->orWhere('serial_number', 'like', "%{$search}%"));
        }

        $items = $query->latest()->get();
        $totalBarang = Item::where('studio', $studio)->count();
        $kondisiBaik = Item::where('studio', $studio)->where('kondisi_barang', 'Baik')->count();
        $perluPerbaikan = Item::where('studio', $studio)->where('kondisi_barang', 'Perlu Perbaikan')->count();
        $judulStudio = 'Inventaris ' . $namaStudio;

        return view('management.items', compact(
            'items', 'totalBarang', 'kondisiBaik', 'perluPerbaikan',
            'judulStudio', 'namaStudio', 'studio'
        ));
    }

    public function createItem(Request $request)
    {
        $studio = $this->resolveStudio($request->query('studio'));
        $namaStudio = $this->studioLabel($studio);

        return view('management.create-item', compact('studio', 'namaStudio'));
    }

    /** Menyimpan barang baru dari form Admin tanpa kategori. */
    public function storeItem(Request $request)
    {
        $validated = $request->validate([
            'studio' => ['required', Rule::in([
                'Studio Master Control Room',
                'Studio Berita',
                'Studio Penyiaran',
            ])],
            'nama_barang' => ['required', 'string', 'max:255'],
        ]);

        $studio = $validated['studio'];

        Item::create([
            'studio' => $studio,
            'nama_barang' => trim($validated['nama_barang']),
            'serial_number' => null,
            'merk' => null,
            'foto' => null,
            'tahun_produksi' => null,
            'tahun_masuk' => null,
            'status_barang' => 'Tersedia',
            'kondisi_barang' => 'Baik',
        ]);

        return $this->studioRedirect($studio)->with('success', 'Barang berhasil ditambahkan.');
    }

    public function editItem(Request $request, Item $item)
    {
        $studio = $this->resolveStudio($request->query('studio', $item->studio));
        abort_unless($item->studio === $studio, 404);
        $namaStudio = $this->studioLabel($studio);

        return view('management.edit-item', compact('item', 'studio', 'namaStudio'));
    }

    public function updateItem(Request $request, Item $item)
    {
        $studio = $this->resolveStudio($request->input('studio', $request->query('studio', $item->studio)));
        abort_unless($item->studio === $studio, 404);

        $validated = $request->validate([
            'nama_barang' => ['required', 'string', 'max:255'],
            'merk' => ['nullable', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:255'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status_barang' => ['required', Rule::in(['Tersedia', 'Dipinjam', 'Dalam Pemeliharaan'])],
            'kondisi_barang' => ['required', Rule::in(['Baik', 'Perlu Perbaikan', 'Rusak'])],
        ]);

        unset($validated['serial_number'], $validated['tahun_produksi'], $validated['tahun_masuk']);

        if ($request->hasFile('foto')) {
            if ($item->foto) {
                Storage::disk('public')->delete($item->foto);
            }
            $validated['foto'] = $request->file('foto')->store('barang', 'public');
        }

        $item->update($validated);

        return $this->studioRedirect($studio)->with('success', 'Data barang berhasil diperbarui.');
    }

    public function destroyItem(Request $request, Item $item)
    {
        $studio = $this->resolveStudio($request->input('studio', $request->query('studio', $item->studio)));
        abort_unless($item->studio === $studio, 404);

        if (Pemeliharaan::where('item_id', $item->id)->exists()) {
            return $this->studioRedirect($studio)->with('error', 'Barang tidak dapat dihapus karena masih memiliki riwayat pemeliharaan. Silakan pertahankan data barang agar riwayat tetap tersimpan.');
        }

        $foto = $item->foto;
        $item->delete();

        if ($foto) {
            Storage::disk('public')->delete($foto);
        }

        return $this->studioRedirect($studio)->with('success', 'Barang berhasil dihapus.');
    }

    public function showItemPhoto(Request $request, Item $item)
    {
        $studio = $this->resolveStudio($request->query('studio', $item->studio));
        abort_unless($item->studio === $studio, 404);

        if (!$item->foto || !Storage::disk('public')->exists($item->foto)) {
            return $this->studioRedirect($studio)->with('error', 'Foto barang tidak ditemukan.');
        }

        return view('management.item-photo', compact('item'));
    }
}
