<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Riwayat unduhan sekarang juga mencatat file asesmen (formatif & sumatif).
        // Tanpa foreign key supaya aman di SQLite; kalau file/asesmennya dihapus,
        // relasinya kosong dan halaman Unduhan menampilkan "File dihapus".
        Schema::table('unduhan', function (Blueprint $table) {
            $table->unsignedBigInteger('kuis_lampiran_id')->nullable()->after('materi_id')->index();
            $table->unsignedBigInteger('kuis_id')->nullable()->after('kuis_lampiran_id');
        });
    }

    public function down(): void
    {
        Schema::table('unduhan', function (Blueprint $table) {
            $table->dropIndex(['kuis_lampiran_id']);
            $table->dropColumn(['kuis_lampiran_id', 'kuis_id']);
        });
    }
};
