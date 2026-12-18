<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Mencatat siswa mana saja yang benar-benar sudah membuka sebuah materi
        Schema::create('materi_dilihat', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('materi_id')->constrained('materi')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['user_id', 'materi_id']); // 1 siswa dihitung 1x per materi
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('materi_dilihat');
    }
};
