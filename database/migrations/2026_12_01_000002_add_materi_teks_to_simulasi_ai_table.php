<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Materi untuk simulasi ditulis bebas oleh guru (bukan dipilih dari daftar materi).
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('simulasi_ai', function (Blueprint $table) {
            $table->longText('materi_teks')->nullable()->after('prompt');
        });
    }

    public function down(): void
    {
        Schema::table('simulasi_ai', function (Blueprint $table) {
            $table->dropColumn('materi_teks');
        });
    }
};
