<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Riwayat unduhan juga mencatat file jawaban milik siswa sendiri (asesmen berbentuk file).
        // Tanpa foreign key (aman di SQLite): kalau file jawabannya dihapus, relasinya kosong
        // dan halaman Unduhan menampilkan "File dihapus".
        Schema::table('unduhan', function (Blueprint $table) {
            $table->unsignedBigInteger('kuis_pengumpulan_file_id')->nullable()->after('kuis_id')->index();
        });
    }

    public function down(): void
    {
        Schema::table('unduhan', function (Blueprint $table) {
            $table->dropIndex(['kuis_pengumpulan_file_id']);
            $table->dropColumn('kuis_pengumpulan_file_id');
        });
    }
};
