<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jadwal_ibadah', function (Blueprint $table) {
            $table->string('tipe_jadwal', 20)->default('waktu')->after('jam_selesai');
        });
    }

    public function down(): void
    {
        Schema::table('jadwal_ibadah', function (Blueprint $table) {
            $table->dropColumn('tipe_jadwal');
        });
    }
};
