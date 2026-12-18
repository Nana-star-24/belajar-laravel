<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('diskusi_pesan', function (Blueprint $table) {
            // materi_id null = pesan diskusi umum kelas (fitur lama, tidak berubah)
            // materi_id terisi = pesan diskusi khusus topik/materi tertentu
            $table->foreignId('materi_id')
                ->nullable()
                ->after('kelas_id')
                ->constrained('materi')
                ->cascadeOnDelete();

            $table->index(['kelas_id', 'materi_id']);
        });
    }

    public function down(): void
    {
        Schema::table('diskusi_pesan', function (Blueprint $table) {
            $table->dropForeign(['materi_id']);
            $table->dropIndex(['kelas_id', 'materi_id']);
            $table->dropColumn('materi_id');
        });
    }
};
