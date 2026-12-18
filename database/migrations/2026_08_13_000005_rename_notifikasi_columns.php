<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('notifikasi', function (Blueprint $table) {
            if (Schema::hasColumn('notifikasi', 'type') && ! Schema::hasColumn('notifikasi', 'tipe')) {
                $table->renameColumn('type', 'tipe');
            }

            if (Schema::hasColumn('notifikasi', 'read_at') && ! Schema::hasColumn('notifikasi', 'dibaca_at')) {
                $table->renameColumn('read_at', 'dibaca_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('notifikasi', function (Blueprint $table) {
            if (Schema::hasColumn('notifikasi', 'tipe')) {
                $table->renameColumn('tipe', 'type');
            }

            if (Schema::hasColumn('notifikasi', 'dibaca_at')) {
                $table->renameColumn('dibaca_at', 'read_at');
            }
        });
    }
};
