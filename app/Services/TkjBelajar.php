<?php

namespace App\Services;

use App\Models\Kelas;
use App\Models\TkjLatihan;
use App\Models\TkjMateri;
use App\Models\TkjProgress;
use App\Models\TkjSoal;
use App\Models\TkjUjian;
use Illuminate\Support\Collection;

/**
 * Logika bersama untuk halaman belajar TKJ (dipakai siswa dan pratinjau guru).
 */
class TkjBelajar
{
    // Tingkat siswa dibaca dari nama kelasnya: "X TKJ 1" -> 10, "XI TKJ 2" -> 11, "XII ..." -> 12.
    // Kalau tidak terbaca, mulai dari kelas X.
    public static function tingkatDariKelas(?Kelas $kelas): int
    {
        if (! $kelas) {
            return 10;
        }

        if (preg_match('/^\s*(XII|XI|X)\b/i', $kelas->nama_kelas, $m)) {
            return ['X' => 10, 'XI' => 11, 'XII' => 12][strtoupper($m[1])];
        }

        if (preg_match('/\b(12|11|10)\b/', $kelas->nama_kelas, $m)) {
            return (int) $m[1];
        }

        return 10;
    }

    /**
     * Memecah isi materi menjadi blok-blok yang siap ditampilkan.
     *
     * Penulisan isi materi (semua opsional, teks biasa tetap berfungsi seperti dulu):
     *   ## Judul bagian                       subjudul (baris pendek tanpa tanda baca akhir juga dianggap subjudul)
     *   ### Judul kecil                       sub-subjudul di dalam sebuah bagian
     *   [gambar: nama-file.svg | keterangan]  gambar dari public/images/tkj, atau alamat lengkap (https://...)
     *   [video: https://youtu.be/xxxx | judul] video YouTube yang ditanam di tengah materi
     *   - butir daftar / 1. butir bernomor    daftar
     *   | Kolom A | Kolom B |                 tabel, baris pertama jadi kepala tabel
     *   Tips: / Catatan: / Penting: / Contoh: / Ingat:   kotak berwarna di awal paragraf
     *   ```                                   blok kode (boleh diberi nama bahasa setelah tiga tanda kutip)
     *
     * @return array{isi: array, bagian: array, menit: int}
     */
    public static function pecahKonten(?string $konten): array
    {
        $teks = trim(str_replace(["\r\n", "\r"], "\n", (string) $konten));
        $baris = $teks === '' ? [] : explode("\n", $teks);

        $blok = [];
        $para = [];

        $tutupPara = function () use (&$blok, &$para) {
            if ($para) {
                $blok[] = self::blokParagraf($para);
                $para = [];
            }
        };

        $n = count($baris);
        for ($i = 0; $i < $n; $i++) {
            $t = trim($baris[$i]);

            if ($t === '') {
                $tutupPara();
                continue;
            }

            // Blok kode
            if (str_starts_with($t, '```')) {
                $tutupPara();
                $bahasa = trim(substr($t, 3));
                $kode = [];
                for ($i++; $i < $n && ! str_starts_with(trim($baris[$i]), '```'); $i++) {
                    $kode[] = rtrim($baris[$i]);
                }
                $blok[] = ['tipe' => 'kode', 'bahasa' => $bahasa, 'teks' => implode("\n", $kode)];
                continue;
            }

            // Gambar
            if (preg_match('/^\[gambar:\s*([^|\]]+?)\s*(?:\|\s*(.*?))?\s*\]$/iu', $t, $m)) {
                $tutupPara();
                $src = self::urlGambar($m[1]);
                if ($src) {
                    $blok[] = ['tipe' => 'gambar', 'src' => $src, 'keterangan' => $m[2] ?? ''];
                }
                continue;
            }

            // Video
            if (preg_match('/^\[video:\s*([^|\]]+?)\s*(?:\|\s*(.*?))?\s*\]$/iu', $t, $m)) {
                $tutupPara();
                $url = trim($m[1]);
                if (preg_match('~^https?://[^\s"\'<>]+$~i', $url)) {
                    $blok[] = ['tipe' => 'video', 'url' => $url, 'embed' => self::embedYoutube($url), 'judul' => $m[2] ?? ''];
                }
                continue;
            }

            // Sub-subjudul (tidak masuk daftar isi)
            if (preg_match('/^###\s+(.+)$/u', $t, $m)) {
                $tutupPara();
                $blok[] = ['tipe' => 'h3', 'teks' => trim($m[1])];
                continue;
            }

            // Subjudul eksplisit
            if (preg_match('/^##\s+(.+)$/u', $t, $m)) {
                $tutupPara();
                $blok[] = ['tipe' => 'h', 'teks' => trim($m[1])];
                continue;
            }

            // Tabel
            if (str_starts_with($t, '|')) {
                $tutupPara();
                $barisTabel = [];
                for (; $i < $n && str_starts_with(trim($baris[$i]), '|'); $i++) {
                    $sel = array_map('trim', explode('|', trim(trim($baris[$i]), '|')));
                    if (! (count(array_filter($sel, fn ($c) => ! preg_match('/^:?-{2,}:?$/', $c))) === 0)) {
                        $barisTabel[] = $sel;
                    }
                }
                $i--;
                if ($barisTabel) {
                    $blok[] = ['tipe' => 'tabel', 'kepala' => array_shift($barisTabel), 'baris' => $barisTabel];
                }
                continue;
            }

            // Daftar berbutir / bernomor
            $bernomor = (bool) preg_match('/^\d+[.)]\s+/u', $t);
            if ($bernomor || preg_match('/^[-*•]\s+/u', $t)) {
                $tutupPara();
                $item = [];
                for (; $i < $n; $i++) {
                    $x = trim($baris[$i]);
                    $cocok = $bernomor ? preg_match('/^\d+[.)]\s+(.+)$/u', $x, $mm) : preg_match('/^[-*•]\s+(.+)$/u', $x, $mm);
                    if (! $cocok) {
                        break;
                    }
                    $item[] = trim($mm[1]);
                }
                $i--;
                $blok[] = ['tipe' => $bernomor ? 'ol' : 'ul', 'item' => $item];
                continue;
            }

            $para[] = $t;
        }
        $tutupPara();

        // Baris tunggal yang pendek dan tidak berakhir tanda baca = subjudul
        $isi = [];
        $bagian = [];

        foreach ($blok as $i => $b) {
            $subjudul = $b['tipe'] === 'h'
                || ($b['tipe'] === 'p'
                    && $b['satuBaris']
                    && mb_strlen($b['teks']) <= 70
                    && isset($blok[$i + 1])
                    && ! preg_match('/[.;,!:?]$/u', $b['teks']));

            if ($subjudul) {
                $id = 'bagian-' . (count($bagian) + 1);
                $bagian[] = ['id' => $id, 'judul' => $b['teks']];
                $isi[] = ['tipe' => 'h', 'id' => $id, 'teks' => $b['teks']];
            } else {
                unset($b['satuBaris']);
                $isi[] = $b;
            }
        }

        $bersih = preg_replace('/\[(gambar|video):[^\]]*\]/iu', ' ', $teks);
        $kata = trim((string) $bersih) === '' ? 0 : count(preg_split('/\s+/u', trim($bersih)));

        return ['isi' => $isi, 'bagian' => $bagian, 'menit' => max(1, (int) ceil($kata / 200))];
    }

    private static function blokParagraf(array $baris): array
    {
        $teks = implode("\n", $baris);

        if (preg_match('/^(Tips|Catatan|Penting|Peringatan|Contoh|Ingat):\s*(.+)$/isu', $teks, $m)) {
            $jenis = mb_strtolower($m[1]);

            return ['tipe' => 'info', 'jenis' => $jenis === 'peringatan' ? 'penting' : $jenis, 'teks' => trim($m[2])];
        }

        return ['tipe' => 'p', 'teks' => $teks, 'satuBaris' => count($baris) === 1];
    }

    /**
     * Alamat embed untuk link YouTube (watch, youtu.be, atau embed). Null kalau bukan YouTube.
     */
    public static function embedYoutube(?string $url): ?string
    {
        if ($url && preg_match('~(?:youtube\.com/watch\?(?:[^#]*&)?v=|youtu\.be/|youtube\.com/embed/)([A-Za-z0-9_-]{6,})~', $url, $m)) {
            return 'https://www.youtube.com/embed/' . $m[1];
        }

        return null;
    }

    /**
     * Alamat gambar yang aman: link https lengkap, atau nama file di public/images/tkj.
     */
    public static function urlGambar(string $src): ?string
    {
        $src = trim($src);

        if (preg_match('~^https?://[^\s"\'<>]+$~i', $src)) {
            return $src;
        }

        if (preg_match('~^[A-Za-z0-9_\-./]+$~', $src) && ! str_contains($src, '..')) {
            return asset(str_contains($src, '/') ? ltrim($src, '/') : 'images/tkj/' . $src);
        }

        return null;
    }

    // ------------------------------------------------------------------
    // UJIAN SEMESTER
    // ------------------------------------------------------------------

    /**
     * Keadaan ujian semester satu tingkat untuk seorang siswa:
     * terbuka kalau semua materi tingkat itu sudah ditandai selesai.
     */
    public static function dataUjian(int $tingkat, ?int $userId): array
    {
        $idMateri = TkjMateri::publish()
            ->whereHas('mapel', fn ($q) => $q->where('tingkat', $tingkat))
            ->pluck('id');

        $soalTersedia = TkjSoal::whereIn('tkj_materi_id', $idMateri)->count();

        $selesai = $userId
            ? TkjProgress::where('user_id', $userId)->where('selesai', true)
                ->whereIn('tkj_materi_id', $idMateri)->count()
            : 0;

        $riwayat = $userId ? TkjUjian::where('user_id', $userId)->where('tingkat', $tingkat) : null;

        return [
            'totalMateri' => $idMateri->count(),
            'selesai'     => $selesai,
            'soalTersedia' => $soalTersedia,
            'jumlahSoal'  => min(TkjGame::SOAL_UJIAN, $soalTersedia),
            'terbuka'     => $idMateri->isNotEmpty() && $selesai >= $idMateri->count() && $soalTersedia > 0,
            'skorTerbaik' => $riwayat ? $riwayat->max('skor') : null,
            'percobaan'   => $riwayat ? $riwayat->count() : 0,
            'lulus'       => $riwayat ? (clone $riwayat)->where('lulus', true)->exists() : false,
        ];
    }

    /**
     * Mengambil soal ujian dari semua materi di satu tingkat, secara bergiliran per materi
     * supaya setiap materi ikut teruji, lalu diacak.
     */
    public static function pilihSoalUjian(int $tingkat, int $maks): Collection
    {
        $perMateri = TkjSoal::whereHas('materi', fn ($q) => $q->publish()
                ->whereHas('mapel', fn ($m) => $m->where('tingkat', $tingkat)))
            ->get()
            ->groupBy('tkj_materi_id')
            ->map(fn ($daftar) => $daftar->shuffle())
            ->shuffle();

        $hasil = collect();

        for ($i = 0; $hasil->count() < $maks; $i++) {
            $adaLagi = false;

            foreach ($perMateri as $daftar) {
                if ($daftar->has($i)) {
                    $hasil->push($daftar[$i]);
                    $adaLagi = true;

                    if ($hasil->count() >= $maks) {
                        break;
                    }
                }
            }

            if (! $adaLagi) {
                break;
            }
        }

        return $hasil->shuffle()->values();
    }

    /**
     * Ringkasan latihan sebuah materi: jumlah soal dan hasil terbaik siswa.
     */
    public static function dataLatihan(TkjMateri $materi, ?int $userId): array
    {
        $riwayat = $userId
            ? TkjLatihan::where('user_id', $userId)->where('tkj_materi_id', $materi->id)
            : null;

        return [
            'jumlahSoal'  => $materi->soal()->count(),
            'skorTerbaik' => $riwayat ? $riwayat->max('skor') : null,
            'percobaan'   => $riwayat ? $riwayat->count() : 0,
        ];
    }

    /**
     * Data halaman baca: posisi materi di mata pelajarannya, materi sebelum/sesudah,
     * dan status selesai (khusus siswa yang sedang login).
     */
    public static function dataBaca(TkjMateri $materi, ?int $userId): array
    {
        $daftar = TkjMateri::publish()
            ->where('tkj_mapel_id', $materi->tkj_mapel_id)
            ->orderBy('urutan')->orderBy('id')
            ->get(['id', 'judul']);

        $idSelesai = $userId
            ? TkjProgress::where('user_id', $userId)->where('selesai', true)
                ->whereIn('tkj_materi_id', $daftar->pluck('id'))->pluck('tkj_materi_id')
            : collect();

        $idx = $daftar->search(fn ($m) => $m->id === $materi->id);

        return [
            'jalur' => $daftar->map(fn ($m) => [
                'id' => $m->id,
                'judul' => $m->judul,
                'selesai' => $idSelesai->contains($m->id),
                'aktif' => $m->id === $materi->id,
            ]),
            'posisi' => $idx === false ? null : $idx + 1,
            'totalMateri' => $daftar->count(),
            'selesaiMapel' => $idSelesai->count(),
            'selesai' => $idSelesai->contains($materi->id),
            'sebelumnya' => ($idx !== false && $idx > 0) ? $daftar[$idx - 1] : null,
            'berikutnya' => $idx !== false ? ($daftar[$idx + 1] ?? null) : null,
        ];
    }
}