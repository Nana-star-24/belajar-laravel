<?php

namespace App\Http\Controllers;

use App\Models\AgendaAkademik;
use App\Models\DiskusiPesan;
use App\Models\HasilKuis;
use App\Models\Kuis;
use App\Models\Materi;
use App\Models\MataPelajaran;
use App\Models\PerangkatAjar;
use App\Models\Tugas;
use App\Models\TugasSubmission;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function siswa()
    {
        $user = Auth::user();

        $totalMateri = Materi::publish()->count();
        $materiSelesai = $user->progressMateri()->where('selesai', true)->count();
        $persenProgress = $totalMateri > 0 ? round(($materiSelesai / $totalMateri) * 100) : 0;

        $rataNilai = $user->hasilKuis()->whereNotNull('nilai')->avg('nilai');

        $asesmenFormatif = collect();
        $asesmenSumatif = collect();

        if ($user->kelas_id) {
            // Asesmen formatif & sumatif buatan guru yang belum selesai dikerjakan siswa.
            // Yang sudah lewat batas waktunya tidak ditampilkan lagi.
            $hasilSaya = HasilKuis::where('user_id', $user->id)->get()->keyBy('kuis_id');

            $asesmen = Kuis::where('kelas_id', $user->kelas_id)
                ->whereIn('jenis', ['formatif', 'sumatif'])
                ->where('bentuk', Kuis::BENTUK_SOAL) // asesmen berbentuk file tidak "dikerjakan", cukup dibuka di mapel
                ->where(function ($q) {
                    $q->whereNull('waktu_selesai')->orWhere('waktu_selesai', '>=', now());
                })
                ->with('pengampu.mapel')
                ->withCount('soal')
                ->orderByRaw('waktu_mulai is null, waktu_mulai asc')
                ->latest()
                ->get()
                ->map(function ($k) use ($hasilSaya) {
                    $k->hasil_saya = $hasilSaya->get($k->id);

                    return $k;
                })
                ->reject(fn ($k) => $k->hasil_saya && $k->hasil_saya->status === 'selesai')
                ->values();

            $asesmenFormatif = $asesmen->where('jenis', 'formatif')->take(5)->values();
            $asesmenSumatif = $asesmen->where('jenis', 'sumatif')->take(5)->values();
        }

        $aktivitasTerakhir = $user->progressMateri()
            ->where('selesai', true)
            ->with('materi')
            ->latest('tanggal_selesai')
            ->take(4)
            ->get();

        return view('siswa.dashboard', compact(
            'totalMateri', 'materiSelesai', 'persenProgress', 'rataNilai',
            'asesmenFormatif', 'asesmenSumatif', 'aktivitasTerakhir'
        ));
    }

    public function guru()
    {
        $user = Auth::user();
        $kelasList = $user->kelasDiampu;

        // Kelas utama untuk tampilan dashboard: kelas yang dia buat, atau kalau belum ada,
        // kelas yang dia gabung (lewat pengampu). Tanpa ini, guru yang hanya "gabung kelas"
        // tetap dianggap belum punya kelas di dashboard.
        $kelasUtama = $kelasList->first()
            ?? $user->pengampu()->with('kelas')->get()->pluck('kelas')->filter()->first();

        // Saran mapel untuk modal Gabung Kelas
        $mapelList = MataPelajaran::orderBy('nama_mapel')->get();

        // Semua kelas yang diajar guru ini: kelas yang dia buat DAN kelas yang dia gabung
        // (lewat tabel pengampu), tanpa dobel kalau satu kelas diajar untuk beberapa mapel
        $kelasIds = $user->pengampu()->pluck('kelas_id')
            ->merge($kelasList->pluck('id'))
            ->unique()
            ->values();

        $totalKelas = $kelasIds->count();

        // Daftar kelas (satu baris = satu kelas + mapel yang diajar) untuk tujuan klik kartu
        $pengampuList = $user->pengampu()->with(['kelas', 'mapel'])->get()
            ->filter(fn ($p) => $p->kelas !== null)
            ->values();
        $pengampuIds = $pengampuList->pluck('id');

        // Total tiap kategori dari SEMUA kelas yang diajar (sama dengan angka di tab dalam kelas)
        $statKategori = [
            'materi'     => Materi::whereIn('pengampu_id', $pengampuIds)->count(),
            'rpp'        => PerangkatAjar::whereIn('pengampu_id', $pengampuIds)->where('jenis', 'rpp')->count(),
            'modul-ajar' => PerangkatAjar::whereIn('pengampu_id', $pengampuIds)->where('jenis', 'modul_ajar')->count(),
            'formatif'   => Kuis::whereIn('pengampu_id', $pengampuIds)->where('jenis', 'formatif')->count(),
            'sumatif'    => Kuis::whereIn('pengampu_id', $pengampuIds)->where('jenis', 'sumatif')->count(),
            'praktik'    => Tugas::whereIn('pengampu_id', $pengampuIds)->count(),
            'forum'      => DiskusiPesan::whereIn('kelas_id', $kelasIds)->whereNull('materi_id')->count(),
        ];

        // Data kalender akademik: libur nasional + deadline tugas + jadwal kuis + agenda buatan guru
        $kalenderEvents = $this->eventKalender($user->id, $pengampuIds, $pengampuList);

        $jumlahSiswa = User::whereIn('kelas_id', $kelasIds)->where('role', 'siswa')->count();
        $jumlahMateri = Materi::where('guru_id', $user->id)->count();

        $tugasAktif = Tugas::where('guru_id', $user->id)
            ->where(function ($q) {
                $q->where('deadline', '>=', now())->orWhere('buka_paksa', true);
            })
            ->count();

        $perluDinilai = TugasSubmission::whereHas('tugas', fn ($q) => $q->where('guru_id', $user->id))
            ->whereNotNull('waktu_kumpul')
            ->whereNull('nilai')
            ->count();

        $tugasTerbaru = Tugas::where('guru_id', $user->id)
            ->withCount('submissions')
            ->with('kelas')
            ->latest()
            ->take(5)
            ->get();

        return view('guru.dashboard', compact(
            'kelasUtama', 'mapelList', 'totalKelas', 'pengampuList', 'statKategori', 'kalenderEvents', 'jumlahSiswa', 'jumlahMateri', 'tugasAktif', 'perluDinilai', 'tugasTerbaru'
        ));
    }

    // ------------------------------------------------------------------
    // Kalender akademik
    // ------------------------------------------------------------------

    private function eventKalender(int $guruId, $pengampuIds, $pengampuList): array
    {
        $events = [];
        $tz = 'Asia/Jakarta';
        $tahunIni = now($tz)->year;
        $namaKelas = $pengampuList->pluck('kelas.nama_kelas', 'kelas_id');

        // 1) Libur nasional
        foreach ($this->liburNasional($tahunIni - 1, $tahunIni + 1) as $tanggal => $nama) {
            $events[] = ['t' => $tanggal, 's' => null, 'j' => $nama, 'k' => 'libur', 'ket' => 'Libur nasional', 'id' => null];
        }

        $awal = now($tz)->subYear()->startOfYear();
        $akhir = now($tz)->addYear()->endOfYear();

        // 2) Deadline tugas
        Tugas::whereIn('pengampu_id', $pengampuIds)
            ->whereBetween('deadline', [$awal, $akhir])
            ->get()
            ->each(function ($t) use (&$events, $tz, $namaKelas) {
                $d = $t->deadline->copy()->setTimezone($tz);
                $events[] = [
                    't' => $d->format('Y-m-d'), 's' => null,
                    'j' => 'Deadline: ' . $t->judul, 'k' => 'tugas',
                    'ket' => ($namaKelas[$t->kelas_id] ?? 'Kelas') . ' • pukul ' . $d->format('H:i'),
                    'id' => null,
                ];
            });

        // 3) Jadwal kuis
        Kuis::whereIn('pengampu_id', $pengampuIds)
            ->whereNotNull('waktu_mulai')
            ->whereBetween('waktu_mulai', [$awal, $akhir])
            ->get()
            ->each(function ($q) use (&$events, $tz, $namaKelas) {
                $d = $q->waktu_mulai->copy()->setTimezone($tz);
                $events[] = [
                    't' => $d->format('Y-m-d'), 's' => null,
                    'j' => 'Kuis: ' . $q->judul, 'k' => 'kuis',
                    'ket' => ($namaKelas[$q->kelas_id] ?? 'Kelas') . ' • mulai ' . $d->format('H:i'),
                    'id' => null,
                ];
            });

        // 4) Agenda buatan guru
        AgendaAkademik::where('guru_id', $guruId)->get()->each(function ($a) use (&$events) {
            $events[] = [
                't' => $a->tanggal_mulai->format('Y-m-d'),
                's' => $a->tanggal_selesai ? $a->tanggal_selesai->format('Y-m-d') : null,
                'j' => $a->judul, 'k' => $a->jenis,
                'ket' => $a->catatan ?: '', 'id' => $a->id,
            ];
        });

        return $events;
    }

    /**
     * Libur nasional. 2026 mengikuti SKB 3 Menteri; tahun lain hanya
     * memuat tanggal yang tetap setiap tahun (hari besar bergeser tiap tahun,
     * tambahkan sendiri lewat "Tambah Agenda" atau perbarui daftar ini).
     */
    private function liburNasional(int $dari, int $sampai): array
    {
        $libur = [];

        for ($y = $dari; $y <= $sampai; $y++) {
            $libur["$y-01-01"] = 'Tahun Baru Masehi';
            $libur["$y-05-01"] = 'Hari Buruh Internasional';
            $libur["$y-06-01"] = 'Hari Lahir Pancasila';
            $libur["$y-08-17"] = 'Hari Kemerdekaan RI';
            $libur["$y-12-25"] = 'Hari Raya Natal';
        }

        $libur += [
            '2026-01-16' => "Isra Mi'raj Nabi Muhammad SAW",
            '2026-02-17' => 'Tahun Baru Imlek 2577',
            '2026-03-19' => 'Hari Suci Nyepi',
            '2026-03-21' => 'Idul Fitri 1447 H',
            '2026-03-22' => 'Idul Fitri 1447 H',
            '2026-04-03' => 'Wafat Yesus Kristus',
            '2026-04-05' => 'Hari Paskah',
            '2026-05-14' => 'Kenaikan Yesus Kristus',
            '2026-05-27' => 'Idul Adha 1447 H',
            '2026-05-31' => 'Hari Raya Waisak',
            '2026-06-16' => 'Tahun Baru Islam 1448 H',
            '2026-08-25' => 'Maulid Nabi Muhammad SAW',
        ];

        return $libur;
    }
}