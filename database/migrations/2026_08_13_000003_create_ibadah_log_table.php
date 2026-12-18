<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ibadah_log', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('jadwal_ibadah_id')->constrained('jadwal_ibadah')->cascadeOnDelete();
            $table->date('tanggal');
            $table->dateTime('waktu_checkin');
            $table->timestamps();

            $table->unique(['user_id', 'jadwal_ibadah_id', 'tanggal']); // 1x checkin per ibadah per hari
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ibadah_log');
    }
};
