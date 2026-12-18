<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // File pendukung asesmen (formatif & sumatif) yang diunggah guru
        Schema::create('kuis_lampiran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kuis_id')->constrained('kuis')->cascadeOnDelete();
            $table->string('path');
            $table->string('nama_asli');
            $table->string('ekstensi', 10)->nullable();
            $table->unsignedBigInteger('ukuran_bytes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kuis_lampiran');
    }
};
