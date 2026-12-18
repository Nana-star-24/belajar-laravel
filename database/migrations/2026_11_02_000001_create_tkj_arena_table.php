<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Riwayat bermain Arena Game (belajar mandiri, tidak masuk nilai kelas)
        Schema::create('tkj_arena', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('game', 20);                       // topologi | detektif | subnet | port
            $table->unsignedTinyInteger('level')->default(1); // hanya topologi yang punya banyak level
            $table->unsignedTinyInteger('skor');              // 0-100
            $table->boolean('lulus')->default(false);
            $table->unsignedSmallInteger('waktu_detik')->nullable();
            $table->json('detail')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'game']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tkj_arena');
    }
};
