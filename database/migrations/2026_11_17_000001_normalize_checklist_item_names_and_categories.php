<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $items = [
            'PC Terrestrial' => 'Komputer / IT',
            'PC OTT' => 'Komputer / IT',
            'PC Streaming' => 'Komputer / IT',
            'PC Soliton' => 'Komputer / IT',
            'PC Soliton Zao X' => 'Video Transmission',
            'Speaker JBL' => 'Audio',
            'Video Mixer ATEM' => 'Video',
            'Monitor Multiviewer' => 'Video',
            'Monitor On Air' => 'Video',
            'Monitor Data Video (Bawah)' => 'Video',
            'Monitor Vector Scope (Atas)' => 'Video',
            'Video Router Blackmagic (Atas)' => 'Video',
            'Video Router Blackmagic (Bawah)' => 'Video',
            'Video Processor AJA F54' => 'Video',
            'Audio Processor' => 'Audio',
            'Encoder Joglo' => 'Encoder',
            'Encoder OTT' => 'Encoder',
            'Encoder Bayah' => 'Encoder',
            'Cisco Link Publik DKI Switch (Atas)' => 'Network',
            'Cisco Link Publik DKI Switch (Bawah)' => 'Network',
            'Access Point' => 'Network',
            'DA' => 'Lainnya',
        ];

        foreach ($items as $name => $category) {
            DB::table('items')->where('nama_barang', $name)->update([
                'nama_barang' => $name,
                'kategori' => $category,
            ]);
        }
    }

    public function down(): void
    {
        // Tidak mengubah nama/kategori kembali agar data inventaris tidak rusak.
    }
};
