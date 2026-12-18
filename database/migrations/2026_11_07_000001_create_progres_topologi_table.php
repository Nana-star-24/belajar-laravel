<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Satu baris per siswa: ringkasan progres simulasi topologi (bukan nilai).
        Schema::create('progres_topologi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();

            $table->unsignedInteger('jumlah_dibuka')->default(0);

            $table->unsignedInteger('total_ping')->default(0);
            $table->unsignedInteger('ping_berhasil')->default(0);
            $table->unsignedInteger('ping_gagal')->default(0);
            $table->unsignedInteger('ping_satu_jaringan_ok')->default(0);
            $table->unsignedInteger('ping_lewat_router_ok')->default(0);

            // Jumlah perangkat / kabel terbanyak yang pernah dibuat siswa
            $table->unsignedSmallInteger('pc_maks')->default(0);
            $table->unsignedSmallInteger('switch_maks')->default(0);
            $table->unsignedSmallInteger('router_maks')->default(0);
            $table->unsignedSmallInteger('koneksi_maks')->default(0);

            // Penyebab ping gagal: { kode: jumlah }
            $table->json('kesalahan')->nullable();

            $table->timestamp('pertama_dibuka')->nullable();
            $table->timestamp('terakhir_aktif')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('progres_topologi');
    }
};
