<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hasil_simulasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('simulasi_id')->constrained('simulasi_topologi')->cascadeOnDelete();
            $table->json('data_topologi')->nullable(); // hasil rangkaian node & koneksi milik siswa
            $table->integer('waktu_pengerjaan_detik')->nullable();
            $table->integer('jumlah_percobaan')->default(1);
            $table->boolean('berhasil')->default(false);
            $table->text('feedback_guru')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hasil_simulasi');
    }
};
