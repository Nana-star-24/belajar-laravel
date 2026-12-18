<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('progress_materi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('materi_id')->constrained('materi')->cascadeOnDelete();
            $table->boolean('selesai')->default(false);
            $table->timestamp('tanggal_selesai')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'materi_id']); // 1 siswa hanya 1 record progress per materi
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('progress_materi');
    }
};
