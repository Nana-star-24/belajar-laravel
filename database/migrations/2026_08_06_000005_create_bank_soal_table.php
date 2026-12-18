<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bank_soal', function (Blueprint $table) {
            $table->id();
            $table->foreignId('materi_id')->nullable()->constrained('materi')->nullOnDelete();
            $table->foreignId('guru_id')->constrained('users')->cascadeOnDelete();
            $table->text('pertanyaan');
            $table->enum('tipe_soal', ['pilihan_ganda', 'essay', 'drag_drop', 'isian_singkat'])
                ->default('pilihan_ganda');
            $table->json('opsi_jawaban')->nullable(); // ["A" => "...", "B" => "...", ...]
            $table->string('jawaban_benar')->nullable(); // key opsi yang benar, atau isian
            $table->text('pembahasan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bank_soal');
    }
};
