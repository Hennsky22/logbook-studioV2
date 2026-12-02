<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StudioCrew extends Model
{
    use HasFactory;

    protected $table = 'studio_crews';

    protected $fillable = [
        'studio',
        'nama_crew',
    ];
}
