<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Skor per soal sebelumnya unsignedSmallInteger (hanya bilangan bulat).
     * Diubah jadi decimal(6,2) supaya guru bisa memberi skor seperti 2.5 atau 0.75.
     * Data lama (1, 2, 5, 10, ...) otomatis menjadi 1.00, 2.00, 5.00, 10.00.
     *
     * Kolom lain (jawaban_siswa.skor_didapat / skor_maks dan hasil_kuis.skor_total / skor_maks)
     * sudah bertipe decimal sejak awal, jadi tidak perlu diubah.
     */
    public function up(): void
    {
        Schema::table('kuis_soal', function (Blueprint $table) {
            $table->decimal('skor', 6, 2)->default(1)->change();
        });
    }

    public function down(): void
    {
        // Peringatan: nilai desimal akan dibulatkan menjadi bilangan bulat
        Schema::table('kuis_soal', function (Blueprint $table) {
            $table->unsignedSmallInteger('skor')->default(1)->change();
        });
    }
};
