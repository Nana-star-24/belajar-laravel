<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hasil_crimping', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->enum('jenis', ['straight', 'crossover']);
            $table->unsignedSmallInteger('percobaan_ke')->default(1);
            $table->unsignedInteger('waktu_detik')->nullable();
            $table->unsignedSmallInteger('jumlah_kesalahan')->default(0);
            $table->boolean('berhasil')->default(false);
            $table->json('detail')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hasil_crimping');
    }
};
