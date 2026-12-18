<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Bentuk asesmen: 'soal' = guru menyusun soal (dikerjakan & dinilai di aplikasi),
        //                 'file' = guru hanya mengirim file (tanpa soal, tanpa durasi, tanpa nilai).
        if (! Schema::hasColumn('kuis', 'bentuk')) {
            Schema::table('kuis', function (Blueprint $table) {
                $table->string('bentuk', 10)->default('soal')->after('jenis');
            });
        }

        // Asesmen lama yang tidak punya soal sama sekali tapi punya file -> anggap asesmen berbentuk file
        $idFileSaja = DB::table('kuis')
            ->whereNotExists(fn ($q) => $q->select(DB::raw(1))->from('kuis_soal')->whereColumn('kuis_soal.kuis_id', 'kuis.id'))
            ->whereExists(fn ($q) => $q->select(DB::raw(1))->from('kuis_lampiran')->whereColumn('kuis_lampiran.kuis_id', 'kuis.id'))
            ->pluck('id');

        if ($idFileSaja->isNotEmpty()) {
            DB::table('kuis')->whereIn('id', $idFileSaja)->update(['bentuk' => 'file']);
        }
    }

    public function down(): void
    {
        Schema::table('kuis', function (Blueprint $table) {
            $table->dropColumn('bentuk');
        });
    }
};
