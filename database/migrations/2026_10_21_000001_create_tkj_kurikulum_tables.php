<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Mata pelajaran dalam kurikulum TKJ, dikelompokkan per tingkat (10 / 11 / 12).
        // Milik platform, bukan milik satu guru atau satu kelas.
        Schema::create('tkj_mapel', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('tingkat');           // 10, 11, atau 12
            $table->string('nama');
            $table->text('deskripsi')->nullable();
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->foreignId('dibuat_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['tingkat', 'urutan']);
        });

        // Materi di dalam satu mata pelajaran TKJ
        Schema::create('tkj_materi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tkj_mapel_id')->constrained('tkj_mapel')->cascadeOnDelete();
            $table->string('judul');
            $table->text('ringkasan')->nullable();            // tujuan belajar, tampil di bawah judul
            $table->longText('konten')->nullable();
            $table->string('video_url')->nullable();
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->string('status', 10)->default('publish'); // draft | publish
            $table->foreignId('dibuat_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['tkj_mapel_id', 'urutan']);
        });

        // Materi TKJ mana yang sudah diselesaikan siswa
        Schema::create('tkj_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('tkj_materi_id')->constrained('tkj_materi')->cascadeOnDelete();
            $table->boolean('selesai')->default(true);
            $table->timestamp('tanggal_selesai')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'tkj_materi_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tkj_progress');
        Schema::dropIfExists('tkj_materi');
        Schema::dropIfExists('tkj_mapel');
    }
};
