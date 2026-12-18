<?php

namespace App\Http\Controllers;

use App\Models\HasilKuis;
use App\Models\Kuis;
use App\Models\Pengampu;
use App\Models\TkjLatihan;
use App\Models\TkjMapel;
use App\Models\TkjMateri;
use App\Models\TkjUjian;
use App\Services\TkjGame;
use Illuminate\Support\Facades\Auth;

/**
 * Rekap nilai siswa:
 *  1. Asesmen formatif & sumatif dari guru (per mata pelajaran di kelasnya)
 *  2. Jalur Belajar TKJ: latihan per materi + ujian semester per tingkat
 */
class RekapNilaiController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // =====================================================
        // 1. ASESMEN FORMATIF & SUMATIF (kuis guru)
        // =====================================================

        $daftarMapel = collect();

        if ($user->kelas_id) {
            $pengampu = Pengampu::with(['mapel', 'guru'])
                ->where('kelas_id', $user->kelas_id)
                ->get()
                ->filter(fn ($p) => $p->mapel !== null)
                ->sortBy(fn ($p) => $p->mapel->nama_mapel)
                ->values();

            // Asesmen berbentuk file tidak punya nilai, jadi tidak ikut direkap
            $kuisSemua = Kuis::whereIn('pengampu_id', $pengampu->pluck('id'))
                ->whereIn('jenis', ['formatif', 'sumatif'])
                ->where('bentuk', '!=', Kuis::BENTUK_FILE)
                ->orderBy('created_at')
                ->orderBy('id')
                ->get();

            $hasil = HasilKuis::where('user_id', $user->id)
                ->whereIn('kuis_id', $kuisSemua->pluck('id'))
                ->where('status', 'selesai')
                ->get()
                ->keyBy('kuis_id');

            foreach ($pengampu as $p) {
                $baris = $kuisSemua->where('pengampu_id', $p->id)->map(function ($k) use ($hasil) {
                    $h = $hasil->get($k->id);

                    return [
                        'kuis' => $k,
                        'selesai' => $h !== null,
                        'nilai' => ($h && $h->nilai !== null) ? (float) $h->nilai : null,
                    ];
                })->values();

                if ($baris->isEmpty()) {
                    continue;
                }

                $nilaiMapel = $baris->pluck('nilai')->filter(fn ($n) => $n !== null);

                $daftarMapel->push([
                    'pengampu' => $p,
                    'baris' => $baris,
                    'rata' => $nilaiMapel->isNotEmpty() ? round($nilaiMapel->avg(), 1) : null,
                    'selesai' => $baris->where('selesai', true)->count(),
                ]);
            }
        }

        $semuaBaris = $daftarMapel->flatMap(fn ($m) => $m['baris']);

        $ringkasKuis = function (string $jenis) use ($semuaBaris) {
            $jenisIni = $semuaBaris->filter(fn ($b) => $b['kuis']->jenis === $jenis);
            $nilai = $jenisIni->pluck('nilai')->filter(fn ($n) => $n !== null);

            return [
                'rata' => $nilai->isNotEmpty() ? round($nilai->avg(), 1) : null,
                'dinilai' => $nilai->count(),
                'total' => $jenisIni->count(),
            ];
        };

        // =====================================================
        // 2. JALUR BELAJAR TKJ
        // =====================================================

        // Latihan: satu materi bisa dikerjakan berulang, yang dihitung nilai terbaiknya
        $latihanSemua = TkjLatihan::where('user_id', $user->id)->orderBy('id')->get();

        $materiMap = TkjMateri::with('mapel')
            ->whereIn('id', $latihanSemua->pluck('tkj_materi_id')->unique())
            ->get()
            ->keyBy('id');

        $perMateri = $latihanSemua->groupBy('tkj_materi_id')->map(function ($percobaan, $materiId) use ($materiMap) {
            $materi = $materiMap->get($materiId);

            if (! $materi || ! $materi->mapel) {
                return null;
            }

            return [
                'materi' => $materi,
                'terbaik' => $percobaan->sortByDesc('skor')->first(),
                'percobaan' => $percobaan->count(),
                'lulus' => $percobaan->contains('lulus', true),
            ];
        })->filter()->values();

        $totalMateri = TkjMateri::publish()
            ->selectRaw('tkj_mapel_id, count(*) as jml')
            ->groupBy('tkj_mapel_id')
            ->pluck('jml', 'tkj_mapel_id');

        $jalurMapel = $perMateri
            ->groupBy(fn ($i) => $i['materi']->tkj_mapel_id)
            ->map(function ($items) {
                $items = $items->sortBy(fn ($i) => $i['materi']->urutan)->values();

                return [
                    'mapel' => $items->first()['materi']->mapel,
                    'items' => $items,
                    'rata' => round($items->avg(fn ($i) => $i['terbaik']->skor), 1),
                    'lulus' => $items->where('lulus', true)->count(),
                ];
            })
            ->sortBy(fn ($g) => $g['mapel']->tingkat * 1000 + $g['mapel']->urutan)
            ->values();

        // Ujian semester: tiga tingkat, selalu ditampilkan walau belum pernah diujikan
        $ujianSemua = TkjUjian::where('user_id', $user->id)->orderBy('id')->get()->groupBy('tingkat');

        $ujian = collect(TkjMapel::TINGKAT)->map(function ($label, $tingkat) use ($ujianSemua) {
            $p = $ujianSemua->get($tingkat, collect());

            return [
                'tingkat' => $tingkat,
                'label' => $label,
                'percobaan' => $p->count(),
                'terbaik' => $p->sortByDesc('skor')->first(),
                'terakhir' => $p->last(),
                'lulus' => $p->contains('lulus', true),
            ];
        })->values();

        $ujianTerbaik = $ujian->filter(fn ($u) => $u['terbaik'])->map(fn ($u) => $u['terbaik']->skor);

        $statTkj = [
            'latihan' => [
                'rata' => $perMateri->isNotEmpty() ? round($perMateri->avg(fn ($i) => $i['terbaik']->skor), 1) : null,
                'jumlah' => $perMateri->count(),
            ],
            'ujian' => [
                'rata' => $ujianTerbaik->isNotEmpty() ? round($ujianTerbaik->avg(), 1) : null,
                'jumlah' => $ujianTerbaik->count(),
            ],
        ];

        return view('siswa.rekap-nilai.index', [
            'daftarMapel' => $daftarMapel,
            'statFormatif' => $ringkasKuis('formatif'),
            'statSumatif' => $ringkasKuis('sumatif'),
            'jalurMapel' => $jalurMapel,
            'totalMateri' => $totalMateri,
            'ujian' => $ujian,
            'statTkj' => $statTkj,
            'nilaiLulus' => TkjGame::NILAI_LULUS,
        ]);
    }
}
