<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Ujian semester per tingkat (X / XI / XII): soal diambil dari semua materi di tingkat itu.
        // Setiap kali siswa mengerjakan ujian = satu baris. Terpisah dari kuis guru.
        Schema::create('tkj_ujian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedTinyInteger('tingkat');            // 10, 11, atau 12
            $table->unsignedTinyInteger('skor');               // 0 - 100
            $table->unsignedSmallInteger('benar');
            $table->unsignedSmallInteger('total');
            $table->boolean('lulus')->default(false);
            $table->unsignedSmallInteger('xp_didapat')->default(0);
            $table->json('soal_ids');                          // urutan id soal yang keluar
            $table->json('jawaban')->nullable();               // {soal_id: nomor pilihan siswa}
            $table->timestamps();

            $table->index(['user_id', 'tingkat']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tkj_ujian');
    }
};
