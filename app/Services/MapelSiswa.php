<?php

namespace App\Services;

use App\Models\HasilKuis;
use App\Models\Kuis;
use App\Models\Materi;
use App\Models\Pengampu;
use App\Models\Tugas;
use App\Models\TugasSubmission;
use App\Models\User;
use Illuminate\Support\Collection;

/**
 * Daftar mata pelajaran di kelas siswa + ringkasan progresnya.
 * Dipakai di dashboard siswa.
 */
class MapelSiswa
{
    /**
     * @return array{0: Collection, 1: Collection}  [daftar pengampu, ringkasan per pengampu_id]
     */
    public function untuk(User $user): array
    {
        if (! $user->kelas_id) {
            return [collect(), collect()];
        }

        $daftar = Pengampu::with(['mapel', 'guru'])
            ->where('kelas_id', $user->kelas_id)
            ->get()
            ->filter(fn ($p) => $p->mapel !== null)
            ->sortBy(fn ($p) => $p->mapel->nama_mapel)
            ->values();

        $ringkasan = $daftar->mapWithKeys(function ($p) use ($user) {
            $materiIds = Materi::publish()->where('pengampu_id', $p->id)->pluck('id');
            $kuisIds = Kuis::where('pengampu_id', $p->id)->pluck('id');
            $tugasIds = Tugas::where('pengampu_id', $p->id)->pluck('id');

            return [$p->id => [
                'materi_total' => $materiIds->count(),
                'materi_selesai' => $user->progressMateri()
                    ->where('selesai', true)
                    ->whereIn('materi_id', $materiIds)
                    ->count(),
                'kuis_total' => $kuisIds->count(),
                'kuis_selesai' => HasilKuis::where('user_id', $user->id)
                    ->where('status', 'selesai')
                    ->whereIn('kuis_id', $kuisIds)
                    ->count(),
                'tugas_total' => $tugasIds->count(),
                'tugas_selesai' => TugasSubmission::where('user_id', $user->id)
                    ->whereNotNull('waktu_kumpul')
                    ->whereIn('tugas_id', $tugasIds)
                    ->count(),
                'rpp_total' => $p->perangkatAjar()->where('jenis', 'rpp')->count(),
                'modul_total' => $p->perangkatAjar()->where('jenis', 'modul_ajar')->count(),
            ]];
        });

        return [$daftar, $ringkasan];
    }
}
