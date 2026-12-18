<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('perangkat_ajar')) {
            return;
        }

        // RPP dan Modul Ajar: dokumen milik satu pengampu (kelas + mapel + guru)
        Schema::create('perangkat_ajar', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengampu_id')->constrained('pengampu')->cascadeOnDelete();
            $table->string('jenis', 20); // rpp | modul_ajar
            $table->string('judul');
            $table->text('deskripsi')->nullable();
            $table->string('file_path')->nullable();
            $table->string('nama_asli')->nullable();
            $table->unsignedBigInteger('ukuran_bytes')->nullable();
            $table->timestamps();

            $table->index(['pengampu_id', 'jenis']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('perangkat_ajar');
    }
};
