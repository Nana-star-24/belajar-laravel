<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Dipakai siswa: dapat notif saat guru memberi tugas baru
            $table->boolean('notif_tugas_baru')->default(true)->after('kelas_id');

            // Dipakai guru: dapat notif saat siswa mengumpulkan tugas
            $table->boolean('notif_tugas_dikumpulkan')->default(true)->after('notif_tugas_baru');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['notif_tugas_baru', 'notif_tugas_dikumpulkan']);
        });
    }
};
