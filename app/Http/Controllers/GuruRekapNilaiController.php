<?php

namespace App\Http\Controllers;

use App\Models\HasilKuis;
use App\Models\Kelas;
use App\Models\Kuis;
use App\Models\Pengampu;
use App\Models\TkjLatihan;
use App\Models\TkjMapel;
use App\Models\TkjMateri;
use App\Models\TkjUjian;
use App\Models\User;
use App\Services\TkjGame;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Rekap nilai semua siswa untuk guru, per kelas yang diampu:
 *  1. Asesmen formatif & sumatif (kuis berbentuk soal) dari mata pelajaran yang guru ini ampu
 *  2. Kurikulum TKJ: latihan per materi (dikelompokkan per mata pelajaran TKJ)
 *     dan ujian semester per tingkat X / XI / XII
 *
 * Kurikulum TKJ milik platform (bukan milik satu kelas), jadi semua siswa di kelas
 * tampil dengan nilai TKJ mereka sendiri, siapa pun guru yang mengampu kelasnya.
 */
class GuruRekapNilaiController extends Controller
{
    public function index(Request $request)
    {
        $daftarKelas = $this->daftarKelasGuru();

        $kelas = $daftarKelas->isEmpty()
            ? null
            : ($daftarKelas->firstWhere('id', (int) $request->query('kelas')) ?? $daftarKelas->first());

        return view('guru.rekap-nilai.index', [
            'daftarKelas' => $daftarKelas,
            'kelas' => $kelas,
            'rekap' => $kelas ? $this->susunRekap($kelas) : null,
            'nilaiLulus' => TkjGame::NILAI_LULUS,
            'tingkatList' => TkjMapel::TINGKAT,
        ]);
    }

    /**
     * Unduh rekap satu kelas sebagai CSV (dibuka di Excel / Google Sheets).
     * Pemisah titik koma dan desimal koma supaya langsung rapi di Excel berbahasa Indonesia.
     */
    public function ekspor(Request $request): StreamedResponse
    {
        $kelas = $this->daftarKelasGuru()->firstWhere('id', (int) $request->query('kelas'));

        abort_if($kelas === null, 404);

        $rekap = $this->susunRekap($kelas);

        $judul = [
            'No', 'Nama', 'Email',
        ];

        foreach ($rekap['kuis'] as $k) {
            $judul[] = $k->pengampu->mapel->nama_mapel . ' - ' . $k->judul . ' (' . ucfirst($k->jenis) . ')';
        }

        array_push(
            $judul,
            'Rata-rata Formatif',
            'Rata-rata Sumatif',
            'Rata-rata Latihan TKJ',
            'Materi TKJ Dilatih',
            'Materi TKJ Lulus'
        );

        foreach ($rekap['mapelTkj'] as $m) {
            $judul[] = 'TKJ ' . $m->labelTingkat() . ' - ' . $m->nama . ' (rata-rata latihan)';
        }

        foreach (TkjMapel::TINGKAT as $label) {
            $judul[] = 'Ujian Semester ' . $label;
        }

        array_push($judul, 'Rata-rata Ujian Semester', 'Rata-rata Gabungan');

        $namaBerkas = 'rekap-nilai-' . Str::slug($kelas->nama_kelas) . '-' . now()->format('Ymd') . '.csv';

        return response()->streamDownload(function () use ($rekap, $judul) {
            $out = fopen('php://output', 'w');

            // BOM supaya Excel membaca UTF-8 dengan benar
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, $judul, ';', '"', '\\');

            foreach ($rekap['baris'] as $i => $b) {
                $baris = [$i + 1, $b['siswa']->name, $b['siswa']->email];

                foreach ($rekap['kuis'] as $k) {
                    $baris[] = match ($b['kuis'][$k->id]['status']) {
                        'dinilai' => $b['kuis'][$k->id]['nilai'],
                        'menunggu' => 'Menunggu penilaian',
                        'mengerjakan' => 'Sedang mengerjakan',
                        default => 'Belum mengerjakan',
                    };
                }

                array_push(
                    $baris,
                    $b['formatif']['rata'],
                    $b['sumatif']['rata'],
                    $b['latihan']['rata'],
                    $b['latihan']['dilatih'],
                    $b['latihan']['lulus']
                );

                foreach ($rekap['mapelTkj'] as $m) {
                    $baris[] = $b['tkjMapel'][$m->id]['rata'] ?? null;
                }

                foreach (array_keys(TkjMapel::TINGKAT) as $tingkat) {
                    $baris[] = $b['ujian'][$tingkat]['skor'] ?? null;
                }

                array_push($baris, $b['ujianRata'], $b['gabungan']);

                fputcsv($out, array_map(fn ($v) => $this->sel($v), $baris), ';', '"', '\\');
            }

            fclose($out);
        }, $namaBerkas, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    // =========================================================
    // PENYUSUN DATA
    // =========================================================

    /** Kelas-kelas tempat guru ini mengampu minimal satu mata pelajaran. */
    private function daftarKelasGuru(): Collection
    {
        $kelasIds = Pengampu::where('guru_id', Auth::id())->pluck('kelas_id')->unique();

        return Kelas::whereIn('id', $kelasIds)
            ->withCount(['siswa' => fn ($q) => $q->where('role', 'siswa')])
            ->orderBy('nama_kelas')
            ->get();
    }

    private function susunRekap(Kelas $kelas): array
    {
        $siswa = User::where('role', 'siswa')
            ->where('kelas_id', $kelas->id)
            ->orderBy('name')
            ->get();

        $siswaIds = $siswa->pluck('id');

        // =====================================================
        // 1. ASESMEN FORMATIF & SUMATIF (hanya mapel yang guru ini ampu)
        // =====================================================

        $pengampu = Pengampu::with('mapel')
            ->where('guru_id', Auth::id())
            ->where('kelas_id', $kelas->id)
            ->get()
            ->filter(fn ($p) => $p->mapel !== null)
            ->sortBy(fn ($p) => $p->mapel->nama_mapel)
            ->values();

        // Asesmen berbentuk file tidak punya nilai, jadi tidak ikut direkap
        $kuisSemua = Kuis::with('pengampu.mapel')
            ->whereIn('pengampu_id', $pengampu->pluck('id'))
            ->whereIn('jenis', ['formatif', 'sumatif'])
            ->where('bentuk', '!=', Kuis::BENTUK_FILE)
            ->orderBy('created_at')
            ->orderBy('id')
            ->get();

        // Kolom dikelompokkan per mata pelajaran
        $kolomMapel = $pengampu
            ->map(fn ($p) => [
                'pengampu' => $p,
                'kuis' => $kuisSemua->where('pengampu_id', $p->id)->values(),
            ])
            ->filter(fn ($m) => $m['kuis']->isNotEmpty())
            ->values();

        $kuis = $kolomMapel->flatMap(fn ($m) => $m['kuis'])->values();

        $hasil = HasilKuis::whereIn('kuis_id', $kuis->pluck('id'))
            ->whereIn('user_id', $siswaIds)
            ->get()
            ->groupBy('user_id')
            ->map(fn ($g) => $g->keyBy('kuis_id'));

        // =====================================================
        // 2. KURIKULUM TKJ
        // =====================================================

        $mapelTkj = TkjMapel::orderBy('tingkat')->orderBy('urutan')->orderBy('id')->get();

        // Hanya materi yang sudah dipublikasikan yang dihitung
        $materiPublish = TkjMateri::publish()->get(['id', 'tkj_mapel_id'])->keyBy('id');

        $totalMateri = $materiPublish
            ->groupBy('tkj_mapel_id')
            ->map(fn ($g) => $g->count());

        $latihanSemua = TkjLatihan::whereIn('user_id', $siswaIds)
            ->get(['user_id', 'tkj_materi_id', 'skor', 'lulus'])
            ->filter(fn ($l) => $materiPublish->has($l->tkj_materi_id))
            ->groupBy('user_id');

        $ujianSemua = TkjUjian::whereIn('user_id', $siswaIds)
            ->get(['user_id', 'tingkat', 'skor', 'lulus'])
            ->groupBy('user_id');

        // =====================================================
        // 3. GABUNGKAN PER SISWA
        // =====================================================

        $baris = $siswa->map(function ($s) use ($kuis, $hasil, $materiPublish, $latihanSemua, $ujianSemua) {
            // ---- asesmen guru
            $nilaiKuis = [];

            foreach ($kuis as $k) {
                $h = $hasil->get($s->id)?->get($k->id);

                if ($h && $h->status === 'selesai') {
                    $nilaiKuis[$k->id] = [
                        'status' => $h->nilai !== null ? 'dinilai' : 'menunggu',
                        'nilai' => $h->nilai !== null ? (float) $h->nilai : null,
                    ];
                } else {
                    $nilaiKuis[$k->id] = [
                        'status' => $h ? 'mengerjakan' : 'belum',
                        'nilai' => null,
                    ];
                }
            }

            $ringkasJenis = function (string $jenis) use ($kuis, $nilaiKuis) {
                $ids = $kuis->where('jenis', $jenis)->pluck('id');
                $nilai = $ids->map(fn ($id) => $nilaiKuis[$id]['nilai'])->filter(fn ($n) => $n !== null);

                return [
                    'rata' => $nilai->isNotEmpty() ? round($nilai->avg(), 1) : null,
                    'dinilai' => $nilai->count(),
                    'total' => $ids->count(),
                ];
            };

            // ---- latihan TKJ: satu materi bisa diulang, yang dihitung skor terbaiknya
            $perMateri = ($latihanSemua->get($s->id) ?? collect())
                ->groupBy('tkj_materi_id')
                ->map(fn ($p) => [
                    'skor' => (float) $p->max('skor'),
                    'lulus' => $p->contains('lulus', true),
                    'mapel' => $materiPublish[$p->first()->tkj_materi_id]->tkj_mapel_id,
                ]);

            $tkjMapel = $perMateri->groupBy('mapel')->map(fn ($items) => [
                'rata' => round($items->avg('skor'), 1),
                'dilatih' => $items->count(),
                'lulus' => $items->where('lulus', true)->count(),
            ]);

            $latihan = [
                'rata' => $perMateri->isNotEmpty() ? round($perMateri->avg('skor'), 1) : null,
                'dilatih' => $perMateri->count(),
                'lulus' => $perMateri->where('lulus', true)->count(),
            ];

            // ---- ujian semester per tingkat: yang dihitung skor terbaiknya
            $ujian = ($ujianSemua->get($s->id) ?? collect())
                ->groupBy('tingkat')
                ->map(fn ($p) => [
                    'skor' => (float) $p->max('skor'),
                    'lulus' => $p->contains('lulus', true),
                    'percobaan' => $p->count(),
                ]);

            $ujianRata = $ujian->isNotEmpty() ? round($ujian->avg('skor'), 1) : null;

            $formatif = $ringkasJenis('formatif');
            $sumatif = $ringkasJenis('sumatif');

            // Gabungan = rata-rata dari komponen yang sudah punya nilai (bobot sama)
            $komponen = collect([$formatif['rata'], $sumatif['rata'], $latihan['rata'], $ujianRata])
                ->filter(fn ($n) => $n !== null);

            return [
                'siswa' => $s,
                'kuis' => $nilaiKuis,
                'formatif' => $formatif,
                'sumatif' => $sumatif,
                'latihan' => $latihan,
                'tkjMapel' => $tkjMapel->all(),
                'ujian' => $ujian->all(),
                'ujianRata' => $ujianRata,
                'gabungan' => $komponen->isNotEmpty() ? round($komponen->avg(), 1) : null,
            ];
        })->values();

        // =====================================================
        // 4. RINGKASAN KELAS
        // =====================================================

        $ringkas = function (Collection $nilai) {
            $nilai = $nilai->filter(fn ($n) => $n !== null);

            return [
                'rata' => $nilai->isNotEmpty() ? round($nilai->avg(), 1) : null,
                'siswa' => $nilai->count(),
            ];
        };

        $stat = [
            'formatif' => $ringkas($baris->map(fn ($b) => $b['formatif']['rata'])),
            'sumatif' => $ringkas($baris->map(fn ($b) => $b['sumatif']['rata'])),
            'latihan' => $ringkas($baris->map(fn ($b) => $b['latihan']['rata'])),
            'ujian' => $ringkas($baris->map(fn ($b) => $b['ujianRata'])),
            'gabungan' => $ringkas($baris->map(fn ($b) => $b['gabungan'])),
        ];

        // Rata-rata kelas per asesmen (baris paling bawah di tabel asesmen)
        $rataKuis = $kuis->mapWithKeys(function ($k) use ($baris) {
            $nilai = $baris->map(fn ($b) => $b['kuis'][$k->id]['nilai'])->filter(fn ($n) => $n !== null);

            return [$k->id => $nilai->isNotEmpty() ? round($nilai->avg(), 1) : null];
        });

        return [
            'baris' => $baris,
            'kuis' => $kuis,
            'kolomMapel' => $kolomMapel,
            'rataKuis' => $rataKuis,
            'mapelTkj' => $mapelTkj,
            'totalMateri' => $totalMateri,
            'stat' => $stat,
        ];
    }

    /**
     * Siapkan satu sel CSV: angka memakai koma desimal, dan teks yang diawali
     * karakter rumus (= + - @) diberi tanda petik supaya tidak dieksekusi Excel
     * (nama siswa diisi sendiri oleh siswa, jadi tidak boleh dipercaya begitu saja).
     */
    private function sel(mixed $nilai): string
    {
        if ($nilai === null) {
            return '';
        }

        if (is_int($nilai) || is_float($nilai)) {
            return str_replace('.', ',', (string) $nilai);
        }

        $teks = (string) $nilai;

        return preg_match('/^[=+\-@\t\r]/', $teks) ? "'" . $teks : $teks;
    }
}
