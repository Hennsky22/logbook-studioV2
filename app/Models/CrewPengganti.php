<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CrewPengganti extends Model
{
    protected $table = 'crew_penggantis';

    protected $fillable = [
        'studio',
        'tanggal',
        'unit_kerja',
        'nama_crew',
        'crew_digantikan',
        'crew_pengganti',
        'keterangan',
    ];

    protected $casts = [
        'tanggal' => 'date:Y-m-d',
    ];
}
