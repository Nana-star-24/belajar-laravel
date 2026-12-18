<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengampu', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kelas_id')->constrained('kelas')->cascadeOnDelete();
            $table->foreignId('guru_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('mapel_id')->constrained('mata_pelajaran')->cascadeOnDelete();
            $table->timestamps();

            // 1 guru boleh ngajar 2 mapel di kelas yang sama,
            // tapi tidak boleh ada baris identik dobel.
            $table->unique(['kelas_id', 'guru_id', 'mapel_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengampu');
    }
};
