<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tiap kolom dicek dulu, jadi aman walau sebagian sudah pernah ditambahkan.
        if (! Schema::hasColumn('kelas', 'tahun_ajaran')) {
            Schema::table('kelas', function (Blueprint $table) {
                $table->unsignedSmallInteger('tahun_ajaran')->nullable()->after('kode_kelas');
            });
        }

        if (! Schema::hasColumn('kelas', 'semester')) {
            Schema::table('kelas', function (Blueprint $table) {
                $table->string('semester', 10)->nullable()->after('tahun_ajaran'); // Ganjil / Genap
            });
        }

        // Kelas lama: periode ditentukan dari tanggal pembuatannya.
        // Juli-Desember = Ganjil, Januari-Juni = Genap.
        DB::table('kelas')
            ->where(function ($q) {
                $q->whereNull('tahun_ajaran')->orWhereNull('semester');
            })
            ->orderBy('id')
            ->each(function ($k) {
                $dibuat = \Illuminate\Support\Carbon::parse($k->created_at ?? now());

                DB::table('kelas')->where('id', $k->id)->update([
                    'tahun_ajaran' => $dibuat->month >= 7 ? $dibuat->year : $dibuat->year - 1,
                    'semester' => $dibuat->month >= 7 ? 'Ganjil' : 'Genap',
                ]);
            });
    }

    public function down(): void
    {
        Schema::table('kelas', function (Blueprint $table) {
            $table->dropColumn(['tahun_ajaran', 'semester']);
        });
    }
};
