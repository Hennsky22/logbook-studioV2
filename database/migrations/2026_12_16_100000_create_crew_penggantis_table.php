<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('crew_penggantis', function (Blueprint $table) {
            $table->id();
            $table->string('studio');
            $table->date('tanggal');
            $table->string('unit_kerja');
            $table->string('crew_digantikan')->nullable();
            $table->string('crew_pengganti');
            $table->string('keterangan')->nullable();
            $table->timestamps();

            $table->index(['studio', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('crew_penggantis');
    }
};