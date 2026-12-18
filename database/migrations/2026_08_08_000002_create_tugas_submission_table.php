<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tugas_submission', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tugas_id')->constrained('tugas')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->text('jawaban_teks')->nullable();
            $table->string('jawaban_link')->nullable();
            $table->dateTime('waktu_kumpul')->nullable();
            $table->decimal('nilai', 5, 2)->nullable();
            $table->text('komentar_guru')->nullable();
            $table->timestamps();

            $table->unique(['tugas_id', 'user_id']); // 1 siswa 1 pengumpulan per tugas (bisa update)
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tugas_submission');
    }
};
