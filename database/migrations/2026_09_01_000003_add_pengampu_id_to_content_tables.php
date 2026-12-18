<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Nullable dulu supaya data lama (materi/tugas/kuis yang sudah ada)
        // tidak error waktu migration jalan. Nanti diisi manual atau lewat seeder.
        Schema::table('materi', function (Blueprint $table) {
            $table->foreignId('pengampu_id')->nullable()->after('guru_id')
                ->constrained('pengampu')->nullOnDelete();
        });

        Schema::table('tugas', function (Blueprint $table) {
            $table->foreignId('pengampu_id')->nullable()->after('guru_id')
                ->constrained('pengampu')->nullOnDelete();
        });

        Schema::table('kuis', function (Blueprint $table) {
            $table->foreignId('pengampu_id')->nullable()->after('guru_id')
                ->constrained('pengampu')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('materi', function (Blueprint $table) {
            $table->dropConstrainedForeignId('pengampu_id');
        });

        Schema::table('tugas', function (Blueprint $table) {
            $table->dropConstrainedForeignId('pengampu_id');
        });

        Schema::table('kuis', function (Blueprint $table) {
            $table->dropConstrainedForeignId('pengampu_id');
        });
    }
};
