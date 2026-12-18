<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tipe soal: pilihan_ganda | essay | benar_salah (enum lama tidak punya benar_salah)
        Schema::table('bank_soal', function (Blueprint $table) {
            $table->string('tipe_soal', 30)->default('pilihan_ganda')->change();
        });

        Schema::table('bank_soal', function (Blueprint $table) {
            $table->text('kunci_jawaban')->nullable()->after('jawaban_benar');   // kunci essay
            $table->json('kata_kunci')->nullable()->after('kunci_jawaban');      // kata kunci penilaian essay
        });

        // Skor per soal disimpan di pivot, karena soal yang sama bisa dipakai di kuis lain
        Schema::table('kuis_soal', function (Blueprint $table) {
            $table->unsignedSmallInteger('skor')->default(1)->after('urutan');
        });

        Schema::table('jawaban_siswa', function (Blueprint $table) {
            $table->decimal('skor_didapat', 6, 2)->default(0)->after('is_correct');
            $table->decimal('skor_maks', 6, 2)->default(0)->after('skor_didapat'); // snapshot skor soal saat dikerjakan
            $table->text('keterangan')->nullable()->after('skor_maks');            // alasan nilai (terutama essay)
        });

        Schema::table('hasil_kuis', function (Blueprint $table) {
            $table->decimal('skor_total', 8, 2)->nullable()->after('nilai');
            $table->decimal('skor_maks', 8, 2)->nullable()->after('skor_total');
        });
    }

    public function down(): void
    {
        Schema::table('hasil_kuis', function (Blueprint $table) {
            $table->dropColumn(['skor_total', 'skor_maks']);
        });

        Schema::table('jawaban_siswa', function (Blueprint $table) {
            $table->dropColumn(['skor_didapat', 'skor_maks', 'keterangan']);
        });

        Schema::table('kuis_soal', function (Blueprint $table) {
            $table->dropColumn('skor');
        });

        Schema::table('bank_soal', function (Blueprint $table) {
            $table->dropColumn(['kunci_jawaban', 'kata_kunci']);
        });
    }
};
