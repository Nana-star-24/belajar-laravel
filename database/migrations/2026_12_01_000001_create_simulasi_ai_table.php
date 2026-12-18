<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Simulasi buatan AI: guru menulis prompt, AI membuat simulasi (satu halaman HTML),
// guru bisa merevisi lewat prompt lagi, lalu menerbitkannya ke kelas + mapel.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('simulasi_ai', function (Blueprint $table) {
            $table->id();
            $table->foreignId('guru_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('pengampu_id')->nullable()->constrained('pengampu')->nullOnDelete();
            $table->foreignId('materi_id')->nullable()->constrained('materi')->nullOnDelete();
            $table->string('judul');
            $table->text('prompt');
            $table->longText('html')->nullable();
            $table->json('riwayat')->nullable();      // daftar prompt revisi
            $table->string('status', 10)->default('draft'); // draft | publish
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('simulasi_ai');
    }
};
