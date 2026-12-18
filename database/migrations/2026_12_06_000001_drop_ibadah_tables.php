<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

/**
 * Fitur ibadah sudah dihapus dari aplikasi, jadi tabelnya ikut dibuang.
 * Urutan penting: ibadah_log punya relasi ke jadwal_ibadah, jadi dihapus duluan.
 * Kolom users.agama sengaja dibiarkan supaya data lama tidak hilang.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('ibadah_log');
        Schema::dropIfExists('jadwal_ibadah');
    }

    public function down(): void
    {
        // Tidak dikembalikan: fitur ibadah sudah dihapus permanen.
    }
};
