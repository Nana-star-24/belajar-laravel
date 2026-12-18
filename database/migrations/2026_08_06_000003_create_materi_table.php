<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('materi', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('kompetensi_dasar'); // contoh: KD 3.1 Pengenalan Jaringan
            $table->longText('konten'); // isi materi (HTML/richtext)
            $table->string('file_pdf')->nullable();
            $table->string('video_url')->nullable();
            $table->integer('urutan')->default(0);
            $table->enum('status', ['draft', 'publish'])->default('draft');
            $table->foreignId('guru_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('materi');
    }
};
