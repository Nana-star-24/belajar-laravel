<?php

namespace App\Http\Controllers;

use App\Models\DiskusiPesan;
use App\Models\HasilKuis;
use App\Models\Kuis;
use App\Models\KuisPengumpulan;
use App\Models\Materi;
use App\Models\MateriDilihat;
use App\Models\ProgresPerakitanPc;
use App\Models\ProgresTopologi;
use App\Models\ProgressMateri;
use App\Models\Tugas;
use App\Models\TugasSubmission;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SiswaController extends Controller
{
    // Batas untuk lencana status "Perlu perhatian" di card detail siswa.
    // Ubah angkanya di sini kalau aturannya mau lebih longgar / ketat.
    private const HARI_TIDAK_AKTIF   = 7;   // tidak ada aktivitas lebih dari N hari
    private const MIN_PROGRES_MATERI = 30;  // progres materi di bawah N% (kalau ada materi)
    private const MIN_TUGAS_TERLEWAT = 2;   // tugas lewat tenggat belum dikumpulkan >= N
    private const MIN_RATA_KUIS      = 60;  // rata-rata nilai kuis di bawah N

    // Daftar siswa untuk guru, difilter per kelas yang guru ini ampu
    public function index(Request $request)
    {
        $daftarKelas = Auth::user()->kelasDiampu()->withCount('siswa')->orderBy('nama_kelas')->get();

        $kelasAktif = null;

        if ($daftarKelas->isNotEmpty()) {
            $kelasId = $request->query('kelas');

            $kelasAktif = $kelasId
                ? $daftarKelas->firstWhere('id', (int) $kelasId)
                : $daftarKelas->first();
        }

        $siswa = $kelasAktif
            ? User::where('kelas_id', $kelasAktif->id)
                ->where('role', 'siswa')
                ->orderBy('name')
                ->get()
            : collect();

        // Data ringkas per siswa untuk card detail (progres materi & tugas terkumpul)
        $detailSiswa = $kelasAktif ? $this->detailSiswa($kelasAktif, $siswa) : [];

        return view('guru.siswa.index', compact('daftarKelas', 'kelasAktif', 'siswa', 'detailSiswa'));
    }

    private function detailSiswa($kelas, $siswa): array
    {
        $siswaIds = $siswa->pluck('id');

        // Materi publish yang terhubung ke kelas ini (lewat pengampu)
        $materiIds = Materi::publish()
            ->whereHas('pengampu', fn ($q) => $q->where('kelas_id', $kelas->id))
            ->pluck('id');

        // Tugas yang diberikan ke kelas ini (id + tenggatnya, untuk hitung yang terlewat)
        $tugasKelas = Tugas::where('kelas_id', $kelas->id)->get(['id', 'deadline']);
        $tugasIds   = $tugasKelas->pluck('id');

        // Kuis / asesmen kelas ini
        $kuisIds = Kuis::where('kelas_id', $kelas->id)->pluck('id');

        $materiSelesai = ProgressMateri::whereIn('user_id', $siswaIds)
            ->whereIn('materi_id', $materiIds)
            ->where('selesai', true)
            ->selectRaw('user_id, COUNT(*) as total')
            ->groupBy('user_id')
            ->pluck('total', 'user_id');

        // Tugas yang sudah dikumpulkan: user_id => [tugas_id, tugas_id, ...]
        $tugasDikumpulkan = TugasSubmission::whereIn('user_id', $siswaIds)
            ->whereIn('tugas_id', $tugasIds)
            ->whereNotNull('waktu_kumpul')
            ->get(['user_id', 'tugas_id'])
            ->groupBy('user_id')
            ->map(fn ($baris) => $baris->pluck('tugas_id')->all());

        // Nilai kuis: asesmen soal (otomatis) + asesmen file (dinilai guru)
        $hasilKuis = HasilKuis::whereIn('user_id', $siswaIds)
            ->whereIn('kuis_id', $kuisIds)
            ->where('status', 'selesai')
            ->get(['user_id', 'nilai'])
            ->groupBy('user_id');

        $kumpulKuis = KuisPengumpulan::whereIn('user_id', $siswaIds)
            ->whereIn('kuis_id', $kuisIds)
            ->whereNotNull('waktu_kumpul')
            ->get(['user_id', 'nilai'])
            ->groupBy('user_id');

        // Progres simulasi TKJ
        $progresTopologi  = ProgresTopologi::whereIn('user_id', $siswaIds)->get()->keyBy('user_id');
        $progresPerakitan = ProgresPerakitanPc::whereIn('user_id', $siswaIds)->get()->keyBy('user_id');

        $aktivitas = $this->aktivitasTerakhir($siswaIds, $progresTopologi, $progresPerakitan);

        $totalMateri = $materiIds->count();
        $totalTugas  = $tugasIds->count();
        $totalKuis   = $kuisIds->count();
        $sekarang    = now();

        $hasil = [];

        foreach ($siswa as $s) {
            $selesai   = (int) ($materiSelesai[$s->id] ?? 0);
            $sudahKumpul = $tugasDikumpulkan->get($s->id, []);
            $terkumpul = count($sudahKumpul);

            $materiPersen = $totalMateri > 0 ? (int) round($selesai / $totalMateri * 100) : 0;

            // ---------- tugas yang tertinggal ----------
            $belumKumpul = $tugasKelas->whereNotIn('id', $sudahKumpul);
            $tugasBelum  = $belumKumpul->count();
            $tugasLewat  = $belumKumpul->filter(fn ($t) => $t->deadline && $t->deadline->lt($sekarang))->count();

            // ---------- kuis ----------
            $nilaiKuis = $hasilKuis->get($s->id, collect())->pluck('nilai')
                ->merge($kumpulKuis->get($s->id, collect())->pluck('nilai'))
                ->filter(fn ($n) => $n !== null)
                ->map(fn ($n) => (float) $n);

            $kuisDikerjakan = $hasilKuis->get($s->id, collect())->count()
                + $kumpulKuis->get($s->id, collect())->count();

            $kuisRata = $nilaiKuis->isNotEmpty() ? round($nilaiKuis->avg(), 1) : null;

            // ---------- terakhir aktif ----------
            $terakhir  = $aktivitas[$s->id] ?? null;
            $hariLalu  = $terakhir ? (int) floor(($sekarang->timestamp - $terakhir->timestamp) / 86400) : null;

            // ---------- status + alasan ----------
            $alasan = [];
            if ($terakhir && $hariLalu > self::HARI_TIDAK_AKTIF) {
                $alasan[] = 'Tidak aktif ' . $hariLalu . ' hari';
            }
            // progres materi rendah hanya dihitung kalau akunnya sudah cukup lama (siswa baru masih wajar 0%)
            $akunBaru = $s->created_at->gt($sekarang->copy()->subDays(self::HARI_TIDAK_AKTIF));
            if ($totalMateri > 0 && ! $akunBaru && $materiPersen < self::MIN_PROGRES_MATERI) {
                $alasan[] = 'Progres materi baru ' . $materiPersen . '%';
            }
            if ($tugasLewat >= self::MIN_TUGAS_TERLEWAT) {
                $alasan[] = $tugasLewat . ' tugas lewat tenggat';
            }
            if ($kuisRata !== null && $kuisRata < self::MIN_RATA_KUIS) {
                $alasan[] = 'Rata-rata kuis ' . rtrim(rtrim(number_format($kuisRata, 1, ',', ''), '0'), ',');
            }

            $status = ! $terakhir ? 'belum' : (count($alasan) ? 'perhatian' : 'aktif');
            if ($status === 'belum') {
                $alasan = [];
            }

            $hasil[$s->id] = [
                'nama'            => $s->name,
                'email'           => $s->email,
                'inisial'         => strtoupper(mb_substr($s->name, 0, 1)),
                'avatar'          => $s->avatarUrl(),
                'kelas'           => $kelas->nama_kelas,
                'bergabung'       => $s->created_at->translatedFormat('d M Y'),
                'materi_selesai'  => $selesai,
                'materi_total'    => $totalMateri,
                'materi_persen'   => $materiPersen,
                'tugas_terkumpul' => $terkumpul,
                'tugas_total'     => $totalTugas,
                'tugas_persen'    => $totalTugas > 0 ? (int) round($terkumpul / $totalTugas * 100) : 0,

                // --- ringkasan tambahan ---
                'status'          => $status,
                'alasan'          => $alasan,

                'aktif_teks'      => $terakhir ? $this->teksWaktuLalu($terakhir, $sekarang) : 'Belum pernah',
                'aktif_detail'    => $terakhir ? $terakhir->translatedFormat('d M Y, H:i') : null,
                'aktif_nada'      => ! $terakhir ? 'netral'
                                     : ($hariLalu <= 3 ? 'baik' : ($hariLalu <= self::HARI_TIDAK_AKTIF ? 'sedang' : 'buruk')),

                'kuis_rata'       => $kuisRata,
                'kuis_dikerjakan' => $kuisDikerjakan,
                'kuis_total'      => $totalKuis,
                'kuis_nada'       => $kuisRata === null ? 'netral'
                                     : ($kuisRata >= 75 ? 'baik' : ($kuisRata >= self::MIN_RATA_KUIS ? 'sedang' : 'buruk')),

                'tugas_belum'     => $tugasBelum,
                'tugas_lewat'     => $tugasLewat,
                'tugas_nada'      => $totalTugas === 0 ? 'netral'
                                     : ($tugasLewat > 0 ? 'buruk' : ($tugasBelum > 0 ? 'sedang' : 'baik')),

                'simulasi'        => [
                    $this->ringkasSimulasi('Topologi jaringan', $progresTopologi->get($s->id)),
                    $this->ringkasSimulasi('Perakitan PC', $progresPerakitan->get($s->id), count(ProgresPerakitanPc::LABEL_TAHAP)),
                ],
            ];
        }

        return $hasil;
    }

    // Satu baris progres simulasi: berapa tahap tercapai dari total, plus status tiap langkah
    private function ringkasSimulasi(string $nama, $progres, int $total = 3): array
    {
        $langkah = $progres ? array_values($progres->tahap()) : array_fill(0, $total, false);

        return [
            'nama'    => $nama,
            'tahap'   => count(array_filter($langkah)),
            'total'   => $total,
            'langkah' => $langkah,
            'dibuka'  => (bool) $progres,
        ];
    }

    // Waktu aktivitas terakhir tiap siswa: yang paling baru dari semua jejak
    // (materi, tugas, kuis, diskusi, simulasi, dan sesi login yang masih tercatat).
    // Aplikasi ini tidak punya kolom "terakhir login", jadi dikumpulkan dari jejak-jejak ini.
    private function aktivitasTerakhir($siswaIds, $progresTopologi, $progresPerakitan): array
    {
        $sumber = [];

        $maks = fn (string $model, string $kolom = 'updated_at') => $model::whereIn('user_id', $siswaIds)
            ->selectRaw("user_id, MAX($kolom) as t")
            ->groupBy('user_id')
            ->pluck('t', 'user_id');

        foreach ([ProgressMateri::class, MateriDilihat::class, TugasSubmission::class,
                  HasilKuis::class, KuisPengumpulan::class, DiskusiPesan::class] as $model) {
            foreach ($maks($model) as $id => $t) {
                $sumber[$id][] = Carbon::parse($t);
            }
        }

        foreach ([$progresTopologi, $progresPerakitan] as $kumpulan) {
            foreach ($kumpulan as $id => $p) {
                if ($p->terakhir_aktif) {
                    $sumber[$id][] = $p->terakhir_aktif;
                }
            }
        }

        // Sesi login yang masih tersimpan (SESSION_DRIVER=database)
        if (Schema::hasTable('sessions')) {
            $sesi = DB::table('sessions')
                ->whereIn('user_id', $siswaIds)
                ->selectRaw('user_id, MAX(last_activity) as t')
                ->groupBy('user_id')
                ->pluck('t', 'user_id');

            foreach ($sesi as $id => $t) {
                $sumber[$id][] = Carbon::createFromTimestamp((int) $t, config('app.timezone'));
            }
        }

        return collect($sumber)
            ->map(fn ($daftar) => collect($daftar)->max())
            ->all();
    }

    private function teksWaktuLalu(Carbon $waktu, Carbon $sekarang): string
    {
        $detik = max(0, $sekarang->timestamp - $waktu->timestamp);

        if ($detik < 300)      return 'Baru saja';
        if ($detik < 3600)     return floor($detik / 60) . ' menit lalu';
        if ($detik < 86400)    return floor($detik / 3600) . ' jam lalu';
        if ($detik < 86400 * 60) return floor($detik / 86400) . ' hari lalu';

        return floor($detik / (86400 * 30)) . ' bulan lalu';
    }
}