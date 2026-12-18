<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('unduhan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('materi_lampiran_id')->nullable()
                ->constrained('materi_lampiran')->nullOnDelete();
            $table->foreignId('materi_id')->nullable()
                ->constrained('materi')->nullOnDelete();

            // Disimpan terpisah (snapshot) supaya riwayat tetap tampil
            // walau lampiran aslinya sudah dihapus guru
            $table->string('nama_file');
            $table->string('ekstensi', 10)->nullable();
            $table->unsignedBigInteger('ukuran_bytes')->nullable();

            $table->unsignedInteger('jumlah_unduh')->default(1);

            // created_at = pertama kali diunduh, updated_at = terakhir diunduh
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('unduhan');
    }
};
