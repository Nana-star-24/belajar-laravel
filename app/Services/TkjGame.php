<?php

namespace App\Services;

use App\Models\TkjArena;
use App\Models\TkjLatihan;
use App\Models\TkjLencana;
use App\Models\TkjMapel;
use App\Models\TkjProgress;
use App\Models\TkjUjian;
use App\Models\TkjXp;
use Illuminate\Database\QueryException;

/**
 * Gamifikasi ringan bertema TKJ: XP, level, streak, dan lencana.
 *
 * Semuanya berdiri sendiri dan TIDAK memengaruhi nilai kuis/tugas guru.
 */
class TkjGame
{
    public const NILAI_LULUS = 70;   // skor minimal agar latihan dianggap lulus

    public const XP_SELESAI  = 10;   // selesai membaca materi (sekali per materi)
    public const XP_LULUS    = 30;   // pertama kali lulus latihan sebuah materi
    public const XP_SEMPURNA = 20;   // pertama kali nilai 100 di sebuah materi

    public const SOAL_UJIAN         = 40;   // jumlah soal ujian semester (kalau bank soalnya cukup)
    public const XP_UJIAN           = 100;  // pertama kali lulus ujian semester sebuah tingkat
    public const NILAI_UNGGUL_UJIAN = 90;   // nilai ujian semester yang dianggap unggul
    public const XP_UJIAN_UNGGUL    = 50;   // bonus pertama kali unggul di ujian semester sebuah tingkat

    // Level bertema karier TKJ. 'xp' = total XP minimal untuk mencapai level itu.
    public const LEVEL = [
        1 => ['nama' => 'Teknisi Pemula',        'xp' => 0],
        2 => ['nama' => 'Teknisi Junior',        'xp' => 100],
        3 => ['nama' => 'Teknisi Jaringan',      'xp' => 250],
        4 => ['nama' => 'Administrator Jaringan', 'xp' => 450],
        5 => ['nama' => 'Network Engineer',      'xp' => 700],
        6 => ['nama' => 'Arsitek Jaringan',      'xp' => 1000],
    ];

    // Ikon (heroicons outline) untuk lencana
    private const IKON = [
        'bolt'   => 'M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z',
        'buku'   => 'M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25',
        'cek'    => 'M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
        'bintang' => 'M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z',
        'perisai' => 'M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z',
        'api'    => 'M15.362 5.214A8.252 8.252 0 0112 21 8.25 8.25 0 016.038 7.048 8.287 8.287 0 009 9.6a8.983 8.983 0 013.361-6.867 8.21 8.21 0 003 2.48z',
    ];

    // Daftar lencana. Warna memakai kelas Tailwind utuh supaya ikut terbaca oleh CDN.
    public const LENCANA = [
        'plug-and-play'    => ['nama' => 'Plug & Play',       'deskripsi' => 'Selesaikan materi pertamamu.',                          'ikon' => 'bolt',    'warna' => 'bg-amber-100 text-amber-700'],
        'patch-cable'      => ['nama' => 'Patch Cable',       'deskripsi' => 'Selesaikan 5 materi.',                                  'ikon' => 'buku',    'warna' => 'bg-sky-100 text-sky-700'],
        'ping-sukses'      => ['nama' => 'Ping Sukses',       'deskripsi' => 'Lulus latihan pertamamu (nilai 70 ke atas).',           'ikon' => 'cek',     'warna' => 'bg-emerald-100 text-emerald-700'],
        'zero-packet-loss' => ['nama' => 'Zero Packet Loss',  'deskripsi' => 'Raih nilai 100 pada sebuah latihan.',                   'ikon' => 'bintang', 'warna' => 'bg-violet-100 text-violet-700'],
        'full-mesh'        => ['nama' => 'Full Mesh',         'deskripsi' => 'Selesaikan semua materi dalam satu mata pelajaran.',    'ikon' => 'perisai', 'warna' => 'bg-teal-100 text-teal-700'],
        'uptime-3'         => ['nama' => 'Uptime 3 Hari',     'deskripsi' => 'Belajar 3 hari berturut-turut.',                        'ikon' => 'api',     'warna' => 'bg-orange-100 text-orange-700'],
        'uptime-7'         => ['nama' => 'Uptime 7 Hari',     'deskripsi' => 'Belajar 7 hari berturut-turut.',                        'ikon' => 'api',     'warna' => 'bg-rose-100 text-rose-700'],
        'lulus-semester'   => ['nama' => 'Lulus Ujian Semester', 'deskripsi' => 'Lulus ujian semester pertamamu (nilai 70 ke atas).',    'ikon' => 'perisai', 'warna' => 'bg-fuchsia-100 text-fuchsia-700'],
        'juara-semester'   => ['nama' => 'Juara Semester',    'deskripsi' => 'Raih nilai 90 ke atas pada ujian semester.',            'ikon' => 'bintang', 'warna' => 'bg-yellow-100 text-yellow-700'],
        'lulusan-tkj'      => ['nama' => 'Lulusan TKJ',       'deskripsi' => 'Lulus ujian semester kelas X, XI, dan XII.',            'ikon' => 'bolt',    'warna' => 'bg-cyan-100 text-cyan-700'],
        'pemain-arena'     => ['nama' => 'Pemain Arena',      'deskripsi' => 'Menangkan satu game di Arena Game.',                    'ikon' => 'bolt',    'warna' => 'bg-lime-100 text-lime-700'],
        'master-arena'     => ['nama' => 'Master Arena',      'deskripsi' => 'Menangkan semua game di Arena Game.',                   'ikon' => 'perisai', 'warna' => 'bg-indigo-100 text-indigo-700'],
        'pemburu-kata'     => ['nama' => 'Pemburu Kata',      'deskripsi' => 'Selesaikan Cari Kata TKJ tanpa memakai petunjuk.',     'ikon' => 'api',     'warna' => 'bg-orange-100 text-orange-700'],
    ];

    // ------------------------------------------------------------------
    // XP & LEVEL
    // ------------------------------------------------------------------

    public static function totalXp(int $userId): int
    {
        return (int) TkjXp::where('user_id', $userId)->sum('jumlah');
    }

    public static function infoLevel(int $xp): array
    {
        $level = 1;
        foreach (self::LEVEL as $n => $d) {
            if ($xp >= $d['xp']) {
                $level = $n;
            }
        }

        $sekarang = self::LEVEL[$level];
        $berikut = self::LEVEL[$level + 1] ?? null;

        return [
            'level'       => $level,
            'nama'        => $sekarang['nama'],
            'xp'          => $xp,
            'namaBerikut' => $berikut['nama'] ?? null,
            'sisa'        => $berikut ? $berikut['xp'] - $xp : 0,
            'persen'      => $berikut
                ? (int) floor(($xp - $sekarang['xp']) / ($berikut['xp'] - $sekarang['xp']) * 100)
                : 100,
        ];
    }

    /**
     * Memberi XP. Satu (siswa, sumber, materi) hanya dihargai sekali.
     * Mengembalikan XP yang benar-benar ditambahkan (0 kalau sudah pernah).
     */
    public static function beriXp(int $userId, int $jumlah, string $sumber, int $sumberId, string $keterangan): int
    {
        try {
            $baris = TkjXp::firstOrCreate(
                ['user_id' => $userId, 'sumber' => $sumber, 'sumber_id' => $sumberId],
                ['jumlah' => $jumlah, 'keterangan' => $keterangan]
            );
        } catch (QueryException $e) {
            return 0; // dikirim dua kali bersamaan, yang kedua diabaikan
        }

        return $baris->wasRecentlyCreated ? $jumlah : 0;
    }

    // ------------------------------------------------------------------
    // STREAK
    // ------------------------------------------------------------------

    // Jumlah hari berturut-turut (sampai hari ini atau kemarin) siswa menyelesaikan
    // materi atau mengerjakan latihan.
    public static function streak(int $userId): int
    {
        $tanggal = TkjProgress::where('user_id', $userId)
            ->where('selesai', true)->whereNotNull('tanggal_selesai')
            ->pluck('tanggal_selesai')
            ->merge(TkjLatihan::where('user_id', $userId)->pluck('created_at'))
            ->merge(TkjUjian::where('user_id', $userId)->pluck('created_at'))
            ->merge(TkjArena::where('user_id', $userId)->pluck('created_at'))
            ->map(fn ($d) => $d->toDateString())
            ->unique()
            ->values();

        $hariIni = now()->toDateString();
        $kemarin = now()->subDay()->toDateString();

        if (! $tanggal->contains($hariIni) && ! $tanggal->contains($kemarin)) {
            return 0;
        }

        $kursor = $tanggal->contains($hariIni) ? now() : now()->subDay();
        $jumlah = 0;

        while ($tanggal->contains($kursor->toDateString())) {
            $jumlah++;
            $kursor = $kursor->copy()->subDay();
        }

        return $jumlah;
    }

    // ------------------------------------------------------------------
    // LENCANA
    // ------------------------------------------------------------------

    /**
     * Mengecek semua syarat lencana dan menyimpan yang baru diraih.
     * Mengembalikan daftar nama lencana yang baru didapat.
     */
    public static function cekLencana(int $userId): array
    {
        $sudah = TkjLencana::where('user_id', $userId)->pluck('kode')->all();

        $idSelesai = TkjProgress::where('user_id', $userId)->where('selesai', true)->pluck('tkj_materi_id');
        $latihan = TkjLatihan::where('user_id', $userId);
        $streak = self::streak($userId);

        $mapelPenuh = TkjMapel::with(['materi' => fn ($q) => $q->publish()])->get()
            ->contains(fn ($m) => $m->materi->count() >= 2
                && $m->materi->pluck('id')->diff($idSelesai)->isEmpty());

        $ujian = TkjUjian::where('user_id', $userId);
        $tingkatLulus = (clone $ujian)->where('lulus', true)->distinct()->pluck('tingkat');

        $arenaLulus = TkjArena::where('user_id', $userId)->where('lulus', true)->distinct()->pluck('game');

        $syarat = [
            'plug-and-play'    => $idSelesai->count() >= 1,
            'patch-cable'      => $idSelesai->count() >= 5,
            'ping-sukses'      => (clone $latihan)->where('lulus', true)->exists(),
            'zero-packet-loss' => (clone $latihan)->where('skor', 100)->exists(),
            'full-mesh'        => $mapelPenuh,
            'uptime-3'         => $streak >= 3,
            'uptime-7'         => $streak >= 7,
            'lulus-semester'   => $tingkatLulus->isNotEmpty(),
            'juara-semester'   => (clone $ujian)->where('skor', '>=', self::NILAI_UNGGUL_UJIAN)->exists(),
            'lulusan-tkj'      => collect([10, 11, 12])->diff($tingkatLulus)->isEmpty(),
            'pemain-arena'     => $arenaLulus->isNotEmpty(),
            'master-arena'     => collect(array_keys(ArenaGame::GAME))->diff($arenaLulus)->isEmpty(),
            'pemburu-kata'     => TkjArena::where('user_id', $userId)->where('game', 'kata')->where('skor', 100)->exists(),
        ];

        $baru = [];

        foreach ($syarat as $kode => $terpenuhi) {
            if ($terpenuhi && ! in_array($kode, $sudah, true)) {
                try {
                    TkjLencana::firstOrCreate(['user_id' => $userId, 'kode' => $kode], ['diraih_pada' => now()]);
                    $baru[] = self::LENCANA[$kode]['nama'];
                } catch (QueryException $e) {
                    // sudah tercatat oleh permintaan lain
                }
            }
        }

        return $baru;
    }

    // ------------------------------------------------------------------
    // RINGKASAN UNTUK TAMPILAN
    // ------------------------------------------------------------------

    public static function ringkasan(int $userId): array
    {
        $diraih = TkjLencana::where('user_id', $userId)->pluck('diraih_pada', 'kode');

        $lencana = collect(self::LENCANA)->map(fn ($d, $kode) => $d + [
            'kode'    => $kode,
            'path'    => self::IKON[$d['ikon']],
            'diraih'  => $diraih->has($kode),
            'tanggal' => $diraih->get($kode),
        ])->values();

        return [
            'level'      => self::infoLevel(self::totalXp($userId)),
            'streak'     => self::streak($userId),
            'lencana'    => $lencana,
            'jumlahDiraih' => $lencana->where('diraih', true)->count(),
        ];
    }
}