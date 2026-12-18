<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Riwayat unduhan juga mencatat RPP & Modul Ajar. Tanpa foreign key (aman di SQLite):
        // kalau dokumennya dihapus guru, relasinya kosong dan halaman Unduhan menampilkan "File dihapus".
        Schema::table('unduhan', function (Blueprint $table) {
            $table->unsignedBigInteger('perangkat_ajar_id')->nullable()->after('kuis_pengumpulan_file_id')->index();
        });
    }

    public function down(): void
    {
        Schema::table('unduhan', function (Blueprint $table) {
            $table->dropIndex(['perangkat_ajar_id']);
            $table->dropColumn('perangkat_ajar_id');
        });
    }
};
