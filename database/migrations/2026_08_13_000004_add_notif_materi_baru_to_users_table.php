<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Dipakai siswa: dapat notif saat guru menambahkan materi baru
            $table->boolean('notif_materi_baru')->default(true)->after('notif_tugas_dikumpulkan');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['notif_materi_baru']);
        });
    }
};
