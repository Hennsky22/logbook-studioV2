
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('studio_crews', function (Blueprint $table) {
            $table->id();

            $table->string('studio', 100);
            $table->string('nama_crew', 100);

            $table->timestamps();

            $table->unique(
                ['studio', 'nama_crew'],
                'studio_crew_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('studio_crews');
    }
};
