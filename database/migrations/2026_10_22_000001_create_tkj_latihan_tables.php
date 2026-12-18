<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Soal latihan pilihan ganda di akhir setiap materi TKJ
        Schema::create('tkj_soal', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tkj_materi_id')->constrained('tkj_materi')->cascadeOnDelete();
            $table->text('pertanyaan');
            $table->json('opsi');                               // ["...", "...", ...] 2 sampai 4 pilihan
            $table->unsignedTinyInteger('jawaban_benar');       // nomor pilihan yang benar, mulai dari 0
            $table->text('penjelasan')->nullable();
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->foreignId('dibuat_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['tkj_materi_id', 'urutan']);
        });

        // Setiap kali siswa mengerjakan latihan = satu baris.
        // Terpisah dari tabel kuis guru, jadi tidak masuk nilai kelas.
        Schema::create('tkj_latihan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('tkj_materi_id')->constrained('tkj_materi')->cascadeOnDelete();
            $table->unsignedTinyInteger('skor');                // 0 - 100
            $table->unsignedSmallInteger('benar');
            $table->unsignedSmallInteger('total');
            $table->boolean('lulus')->default(false);
            $table->unsignedSmallInteger('xp_didapat')->default(0);
            $table->json('jawaban')->nullable();                // {soal_id: nomor pilihan siswa}
            $table->timestamps();

            $table->index(['user_id', 'tkj_materi_id']);
        });

        // Catatan XP. Unik per (siswa, sumber, id sumber) supaya satu hal hanya dihargai sekali.
        Schema::create('tkj_xp', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedSmallInteger('jumlah');
            $table->string('sumber', 20);                       // selesai | lulus | sempurna
            $table->unsignedBigInteger('sumber_id');            // id materi
            $table->string('keterangan')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'sumber', 'sumber_id']);
        });

        // Lencana yang sudah diraih siswa (daftar lencananya ada di kode: App\Services\TkjGame)
        Schema::create('tkj_lencana', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('kode', 40);
            $table->timestamp('diraih_pada')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'kode']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tkj_lencana');
        Schema::dropIfExists('tkj_xp');
        Schema::dropIfExists('tkj_latihan');
        Schema::dropIfExists('tkj_soal');
    }
};
