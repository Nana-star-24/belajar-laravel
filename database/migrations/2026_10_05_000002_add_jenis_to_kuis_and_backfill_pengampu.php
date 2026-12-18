<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Kuis lama dianggap asesmen formatif
        if (! Schema::hasColumn('kuis', 'jenis')) {
            Schema::table('kuis', function (Blueprint $table) {
                $table->string('jenis', 20)->default('formatif')->after('judul'); // formatif | sumatif
            });
        }

        // Tugas & kuis lama yang belum punya pengampu_id: cari pengampu
        // dengan kelas + guru yang sama supaya muncul di dalam kelasnya.
        foreach (['tugas', 'kuis'] as $tabel) {
            DB::table($tabel)->whereNull('pengampu_id')->orderBy('id')->each(function ($row) use ($tabel) {
                $pengampuId = DB::table('pengampu')
                    ->where('kelas_id', $row->kelas_id)
                    ->where('guru_id', $row->guru_id)
                    ->value('id');

                if ($pengampuId) {
                    DB::table($tabel)->where('id', $row->id)->update(['pengampu_id' => $pengampuId]);
                }
            });
        }

        // Materi lama (tidak punya kelas): kalau gurunya hanya punya 1 pengampu, tautkan ke situ.
        // Sisanya bisa ditautkan manual lewat tombol di tab Materi.
        DB::table('materi')->whereNull('pengampu_id')->orderBy('id')->each(function ($row) {
            $ids = DB::table('pengampu')->where('guru_id', $row->guru_id)->pluck('id');

            if ($ids->count() === 1) {
                DB::table('materi')->where('id', $row->id)->update(['pengampu_id' => $ids->first()]);
            }
        });
    }

    public function down(): void
    {
        Schema::table('kuis', function (Blueprint $table) {
            $table->dropColumn('jenis');
        });
    }
};
