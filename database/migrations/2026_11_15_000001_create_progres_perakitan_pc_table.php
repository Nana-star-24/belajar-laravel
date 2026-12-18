<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Satu baris per siswa: ringkasan progres latihan perakitan PC (bukan nilai).
        Schema::create('progres_perakitan_pc', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();

            $table->unsignedInteger('jumlah_dibuka')->default(0);

            // Setiap kali siswa menekan "Nyalakan PC & Cek Rakitan"
            $table->unsignedInteger('total_cek')->default(0);
            $table->unsignedInteger('cek_berhasil')->default(0);
            $table->unsignedInteger('cek_gagal')->default(0);

            // Cek ke berapa saat pertama kali berhasil, dan waktu berhasil tercepat (detik)
            $table->unsignedInteger('percobaan_pertama_benar')->nullable();
            $table->unsignedInteger('waktu_tercepat')->nullable();

            // Penyebab rakitan gagal: { kode: jumlah }
            $table->json('kesalahan')->nullable();

            $table->timestamp('pertama_dibuka')->nullable();
            $table->timestamp('terakhir_aktif')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('progres_perakitan_pc');
    }
};
