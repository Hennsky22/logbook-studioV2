<?php

namespace App\Http\Controllers;

use App\Models\StudioCrew;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudioCrewController extends Controller
{
    private const STUDIOS = [
        'Studio Master Control Room',
        'Studio Berita',
        'Studio Penyiaran',
    ];

    public function index(Request $request)
    {
        $studio = $request->input(
            'studio',
            self::STUDIOS[0]
        );

        if (!in_array($studio, self::STUDIOS, true)) {
            $studio = self::STUDIOS[0];
        }

        $crews = StudioCrew::where('studio', $studio)
            ->orderBy('nama_crew')
            ->get();

        $studios = self::STUDIOS;

        return view('management.crews', compact(
            'studio',
            'studios',
            'crews'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'studio' => [
                'required',
                Rule::in(self::STUDIOS),
            ],
            'nama_crew' => [
                'required',
                'string',
                'max:100',
            ],
        ]);

        $nama = trim($validated['nama_crew']);

        $sudahAda = StudioCrew::where(
            'studio',
            $validated['studio']
        )->whereRaw(
            'LOWER(nama_crew) = ?',
            [mb_strtolower($nama)]
        )->exists();

        if ($sudahAda) {
            return back()
                ->withErrors([
                    'nama_crew' => 'Nama crew tersebut sudah terdaftar di studio ini.',
                ])
                ->withInput();
        }

        StudioCrew::create([
            'studio' => $validated['studio'],
            'nama_crew' => $nama,
        ]);

        return redirect()
            ->route('management.crews.index', [
                'studio' => $validated['studio'],
            ])
            ->with('success', 'Nama crew berhasil ditambahkan.');
    }

    public function update(Request $request, StudioCrew $crew)
    {
        $validated = $request->validate([
            'studio' => [
                'required',
                Rule::in(self::STUDIOS),
            ],
            'nama_crew' => [
                'required',
                'string',
                'max:100',
            ],
        ]);

        if ($crew->studio !== $validated['studio']) {
            abort(404);
        }

        $nama = trim($validated['nama_crew']);

        $sudahAda = StudioCrew::where('studio', $crew->studio)
            ->whereRaw('LOWER(nama_crew) = ?', [mb_strtolower($nama)])
            ->where('id', '!=', $crew->id)
            ->exists();

        if ($sudahAda) {
            return back()
                ->withErrors([
                    'nama_crew' => 'Nama crew tersebut sudah terdaftar di studio ini.',
                ])
                ->withInput();
        }

        $crew->update([
            'nama_crew' => $nama,
        ]);

        return redirect()
            ->route('management.crews.index', [
                'studio' => $crew->studio,
            ])
            ->with('success', 'Nama crew berhasil diperbarui.');
    }

    public function destroy(StudioCrew $crew)
    {
        $studio = $crew->studio;

        $crew->delete();

        return redirect()
            ->route('management.crews.index', [
                'studio' => $studio,
            ])
            ->with('success', 'Nama crew berhasil dihapus.');
    }
}
