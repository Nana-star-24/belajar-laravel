<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Satu baris = jawaban satu siswa untuk satu asesmen berbentuk file (sekaligus nilai manual dari guru)
        Schema::create('kuis_pengumpulan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kuis_id')->constrained('kuis')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->timestamp('waktu_kumpul')->nullable();   // terakhir kali siswa mengubah jawabannya
            $table->decimal('nilai', 5, 2)->nullable();      // diisi manual oleh guru (0-100)
            $table->text('komentar_guru')->nullable();
            $table->timestamp('dinilai_at')->nullable();
            $table->timestamps();

            $table->unique(['kuis_id', 'user_id']);
        });

        // File-file jawaban milik satu pengumpulan
        Schema::create('kuis_pengumpulan_file', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengumpulan_id')->constrained('kuis_pengumpulan')->cascadeOnDelete();
            $table->string('path');
            $table->string('nama_asli');
            $table->string('ekstensi', 10)->nullable();
            $table->unsignedBigInteger('ukuran_bytes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kuis_pengumpulan_file');
        Schema::dropIfExists('kuis_pengumpulan');
    }
};
