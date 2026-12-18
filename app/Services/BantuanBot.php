<?php

namespace App\Services;

use Illuminate\Support\Facades\Route;

/**
 * Chatbot bantuan Konekta (berbasis aturan, tanpa API luar).
 *
 * Cara kerja:
 *  1. Pesan dinormalkan (huruf kecil, tanda baca dibuang).
 *  2. Setiap topik punya daftar "kunci" (kata/frasa). Frasa yang lebih panjang
 *     bernilai lebih tinggi, dan salah ketik ringan (1 huruf) masih dikenali.
 *  3. Topik dengan skor tertinggi dipilih. Kalau tidak ada yang cukup cocok,
 *     bot menjawab fallback + saran pertanyaan.
 *
 * Menambah topik baru: cukup tambah satu item di topikSiswa() / topikGuru() / topikUmum().
 */
class BantuanBot
{
    /** Skor minimum supaya sebuah topik dianggap cocok. */
    private const AMBANG = 2.0;

    // =========================================================
    // PINTU MASUK
    // =========================================================

    /**
     * @return array{jawaban: string, tautan: array<int, array{label: string, url: string}>, saran: array<int, string>, dikenali: bool}
     */
    public static function jawab(string $pesan, string $role): array
    {
        $role = $role === 'guru' ? 'guru' : 'siswa';
        $bersih = self::normal($pesan);

        if ($bersih === '') {
            return self::fallback($role);
        }

        $token = explode(' ', $bersih);

        // Cari topik terbaik
        $terbaik = null;
        $skorTerbaik = 0.0;

        foreach (self::semuaTopik($role) as $topik) {
            $skor = self::skor($bersih, $token, $topik['kunci']);

            if ($skor > $skorTerbaik) {
                $skorTerbaik = $skor;
                $terbaik = $topik;
            }
        }

        if ($terbaik !== null && $skorTerbaik >= self::AMBANG) {
            return self::bungkus(
                $terbaik['jawaban'],
                self::resolveTautan($terbaik['tautan'] ?? []),
                [],
                true
            );
        }

        // Tidak ada topik yang cocok: cek sapaan / terima kasih (hanya kalau pesannya pendek)
        if ($bersih === 'p' || (count($token) <= 4 && self::adaKata($bersih, ['halo', 'hai', 'hi', 'hello', 'assalamualaikum', 'selamat pagi', 'selamat siang', 'selamat sore', 'selamat malam']))) {
            return self::bungkus(
                'Halo! Aku asisten bantuan Konekta. Tanya aja soal fitur yang kamu bingungkan, atau pilih salah satu pertanyaan di bawah.',
                [],
                self::saranAwal($role),
                true
            );
        }

        if (count($token) <= 6 && self::adaKata($bersih, ['terima kasih', 'makasih', 'thanks', 'thx', 'tengkyu'])) {
            return self::bungkus('Sama-sama! Kalau masih ada yang bingung, tanya lagi ya.', [], [], true);
        }

        return self::fallback($role);
    }

    /** Pertanyaan pembuka yang tampil sebagai tombol cepat. */
    public static function saranAwal(string $role): array
    {
        return $role === 'guru'
            ? [
                'Bagaimana cara membuat kelas?',
                'Cara membuat kuis atau asesmen',
                'Cara memberi tugas dan menilainya',
                'Bagaimana mengunduh rekap nilai?',
            ]
            : [
                'Bagaimana cara gabung kelas?',
                'Cara mengumpulkan tugas',
                'Cara mengerjakan kuis',
                'Apa saja game di Arena?',
            ];
    }

    // =========================================================
    // PENCOCOKAN
    // =========================================================

    private static function skor(string $bersih, array $token, array $kunci): float
    {
        $skor = 0.0;
        $haystack = ' ' . $bersih . ' ';

        foreach ($kunci as $k) {
            $k = self::normal($k);
            if ($k === '') {
                continue;
            }

            $kataKunci = explode(' ', $k);
            $bobot = count($kataKunci) * 2.0;

            // 1) Frasa persis (utuh sebagai kata)
            if (str_contains($haystack, ' ' . $k . ' ')) {
                $skor += $bobot;
                continue;
            }

            // 2) Kunci satu kata: toleransi salah ketik 1 huruf (kata cukup panjang)
            if (count($kataKunci) === 1) {
                if (self::kataAda($k, $token)) {
                    $skor += 1.5;
                }
                continue;
            }

            // 3) Frasa beberapa kata: semua kata ada walau urutannya beda / ada salah ketik ringan
            $semuaAda = true;
            foreach ($kataKunci as $kata) {
                if (! self::kataAda($kata, $token)) {
                    $semuaAda = false;
                    break;
                }
            }
            if ($semuaAda) {
                $skor += $bobot * 0.75;
            }
        }

        return $skor;
    }

    /** Apakah kata ada di daftar token (persis, atau selisih 1 huruf untuk kata panjang). */
    private static function kataAda(string $kata, array $token): bool
    {
        $panjang = mb_strlen($kata);

        foreach ($token as $t) {
            if ($t === $kata) {
                return true;
            }

            if ($panjang >= 6 && mb_strlen($t) >= 5 && abs(mb_strlen($t) - $panjang) <= 1 && levenshtein($t, $kata) <= 1) {
                return true;
            }
        }

        return false;
    }

    private static function adaKata(string $bersih, array $daftar): bool
    {
        $haystack = ' ' . $bersih . ' ';

        foreach ($daftar as $kata) {
            if (str_contains($haystack, ' ' . $kata . ' ')) {
                return true;
            }
        }

        return false;
    }

    private static function normal(string $teks): string
    {
        $teks = mb_strtolower($teks, 'UTF-8');
        $teks = preg_replace('/[^\p{L}\p{N}\s]+/u', ' ', $teks) ?? '';
        $teks = preg_replace('/\s+/u', ' ', $teks) ?? '';

        return trim($teks);
    }

    // =========================================================
    // FORMAT KELUARAN
    // =========================================================

    private static function fallback(string $role): array
    {
        return self::bungkus(
            "Maaf, aku belum nemu jawaban yang pas untuk itu. Coba pakai kata kunci yang lebih spesifik (misalnya \"kode kelas\", \"deadline tugas\", atau \"crimping\"), atau pilih salah satu pertanyaan di bawah.\n\nKalau tetap buntu, tanya lewat menu Diskusi.",
            self::resolveTautan([['diskusi.index', 'Buka Diskusi']]),
            self::saranAwal($role),
            false
        );
    }

    private static function bungkus(string $jawaban, array $tautan, array $saran, bool $dikenali): array
    {
        return [
            'jawaban' => $jawaban,
            'tautan' => $tautan,
            'saran' => $saran,
            'dikenali' => $dikenali,
        ];
    }

    /**
     * Ubah [['nama.route', 'Label']] jadi [['label' => ..., 'url' => ...]].
     * Route yang tidak ada dilewati supaya tidak error kalau nama route berubah.
     */
    private static function resolveTautan(array $daftar): array
    {
        $hasil = [];

        foreach ($daftar as [$nama, $label]) {
            if (Route::has($nama)) {
                $hasil[] = ['label' => $label, 'url' => route($nama, [], false)];
            }
        }

        return $hasil;
    }

    private static function semuaTopik(string $role): array
    {
        return array_merge(
            $role === 'guru' ? self::topikGuru() : self::topikSiswa(),
            self::topikUmum()
        );
    }

    // =========================================================
    // BASIS PENGETAHUAN: UNTUK SEMUA PENGGUNA
    // =========================================================

    private static function topikUmum(): array
    {
        return [
            [
                'id' => 'tentang-bot',
                'kunci' => ['kamu siapa', 'siapa kamu', 'kamu bisa apa', 'bisa bantu apa', 'fitur bantuan', 'chatbot', 'bantuan'],
                'jawaban' => "Aku asisten bantuan Konekta. Aku bisa jelasin cara pakai fitur-fitur di web ini, misalnya kelas, tugas, kuis, simulasi, sampai pengaturan akun. Ketik pertanyaanmu dengan bahasa sehari-hari aja.",
            ],
            [
                'id' => 'diskusi',
                'kunci' => ['diskusi', 'forum', 'chat kelas', 'ngobrol', 'kirim pesan', 'hapus pesan', 'hapus diskusi'],
                'jawaban' => "Menu Diskusi dipakai siswa dan guru untuk saling kirim pesan. Kamu bisa menghapus pesan terpilih atau semua pesan lewat tombol hapus di halaman Diskusi.",
                'tautan' => [['diskusi.index', 'Buka Diskusi']],
            ],
            [
                'id' => 'notifikasi',
                'kunci' => ['notifikasi', 'lonceng', 'pemberitahuan', 'notif'],
                'jawaban' => "Notifikasi ada di ikon lonceng di bagian atas. Begitu dropdown-nya dibuka, semua notifikasi otomatis ditandai sudah dibaca. Kamu juga bisa memilih jenis notifikasi yang ingin diterima di halaman Profil.",
                'tautan' => [['notifikasi.index', 'Semua Notifikasi'], ['profile.edit', 'Pengaturan Profil']],
            ],
            [
                'id' => 'profil',
                'kunci' => ['profil', 'ganti nama', 'ubah nama', 'ganti email', 'ubah email', 'ganti password', 'ubah password', 'ganti kata sandi', 'foto profil', 'avatar', 'ganti foto', 'hapus akun'],
                'jawaban' => "Semua pengaturan akun ada di halaman Profil: ubah nama, email, password, foto profil, dan atur jenis notifikasi. Untuk ganti password, isi kolom password baru lalu simpan. Menghapus akun juga lewat halaman ini.",
                'tautan' => [['profile.edit', 'Buka Profil']],
            ],
            [
                'id' => 'lupa-password',
                'kunci' => ['lupa password', 'lupa kata sandi', 'reset password', 'tidak bisa login', 'gak bisa login', 'nggak bisa login', 'gagal login', 'password salah'],
                'jawaban' => "Tautan \"Lupa password?\" di halaman login belum aktif, jadi belum ada reset otomatis lewat email. Kalau kamu masih bisa masuk, ganti password di halaman Profil. Kalau tidak bisa masuk sama sekali, minta bantuan guru atau admin sekolah untuk mengatur ulang akunmu. Pastikan juga kamu login lewat halaman yang sesuai: siswa lewat halaman masuk siswa, guru lewat halaman masuk guru.",
            ],
            [
                'id' => 'keluar',
                'kunci' => ['logout', 'keluar akun', 'cara keluar', 'sign out'],
                'jawaban' => "Klik tombol Keluar di sidebar, lalu konfirmasi \"Ya, Keluar\" pada jendela yang muncul.",
            ],
            [
                'id' => 'akses-ditolak',
                'kunci' => ['403', 'tidak punya akses', 'akses ditolak', 'forbidden', 'halaman tidak bisa dibuka'],
                'jawaban' => "Pesan \"Kamu tidak punya akses ke halaman ini\" muncul kalau kamu membuka halaman milik peran lain, misalnya akun siswa membuka halaman guru. Kembali ke dashboard lewat sidebar. Kalau kamu merasa salah peran, cek peran akunmu dengan gurumu atau admin.",
            ],
        ];
    }

    // =========================================================
    // BASIS PENGETAHUAN: SISWA
    // =========================================================

    private static function topikSiswa(): array
    {
        return [
            [
                'id' => 'siswa-gabung-kelas',
                'kunci' => ['gabung kelas', 'kode kelas', 'masuk kelas', 'join kelas', 'daftar kelas', 'kelas belum muncul', 'kode tidak ditemukan', 'kode kelas salah'],
                'jawaban' => "Minta kode kelas ke gurumu, lalu buka halaman Gabung Kelas, masukkan kodenya dan kirim. Kalau muncul \"Kode kelas tidak ditemukan\", cek lagi kodenya persis seperti dari guru (huruf dan angkanya). Setelah berhasil, mata pelajaran kelasmu muncul di Ruang Kelas.",
                'tautan' => [['siswa.kelas.gabung', 'Gabung Kelas'], ['siswa.ruang-kelas.index', 'Ruang Kelas']],
            ],
            [
                'id' => 'siswa-ruang-kelas',
                'kunci' => ['ruang kelas', 'mata pelajaran', 'mapel', 'periode', 'lihat materi kelas', 'daftar mapel'],
                'jawaban' => "Ruang Kelas menampilkan kartu kelasmu beserta daftar mata pelajaran dari guru, dan bisa difilter per periode. Klik salah satu mapel untuk melihat tab materi, asesmen formatif, asesmen sumatif, praktik, dan forum.",
                'tautan' => [['siswa.ruang-kelas.index', 'Buka Ruang Kelas']],
            ],
            [
                'id' => 'siswa-materi',
                'kunci' => ['materi', 'belajar materi', 'tandai selesai', 'selesai membaca', 'lampiran materi', 'unduh materi', 'download materi'],
                'jawaban' => "Materi dari guru ada di dalam mata pelajaran di Ruang Kelas, atau lewat menu Materi. Setelah selesai membaca, klik tombol tandai selesai supaya progresmu tercatat. Kalau materi punya lampiran, kamu bisa mengunduhnya, dan file yang sudah diunduh tercatat di menu Unduhan.",
                'tautan' => [['siswa.materi.index', 'Daftar Materi'], ['siswa.unduhan.index', 'Unduhan']],
            ],
            [
                'id' => 'siswa-tkj',
                'kunci' => ['materi tkj', 'jalur belajar', 'kurikulum tkj', 'kelas x', 'kelas xi', 'kelas xii', 'latihan soal', 'ujian semester', 'ujian tkj'],
                'jawaban' => "Materi TKJ berisi kurikulum kelas X, XI, dan XII. Di tiap materi kamu bisa membaca, menandai selesai, lalu mengerjakan latihan soal otomatis. Ada juga ujian semester per tingkat yang menguji semua materi di tingkat itu. Hasilnya masuk ke Rekap Nilai (bagian Jalur Belajar TKJ).",
                'tautan' => [['siswa.tkj.index', 'Materi TKJ'], ['siswa.rekap-nilai.index', 'Rekap Nilai']],
            ],
            [
                'id' => 'siswa-kuis',
                'kunci' => ['kuis', 'asesmen', 'formatif', 'sumatif', 'kerjakan kuis', 'mulai kuis', 'ngerjain kuis', 'mengerjakan kuis', 'durasi kuis', 'waktu kuis', 'soal essay', 'soal pilihan ganda', 'hasil kuis'],
                'jawaban' => "Buka kuis lewat tab asesmen formatif atau sumatif di mata pelajaran, atau lewat menu Kuis, lalu klik mulai. Setiap kuis punya durasi dalam menit, jadi perhatikan waktunya. Soal bisa berupa pilihan ganda, benar/salah, atau essay, dan essay dinilai otomatis berdasarkan kunci dari guru. Setelah kamu kirim, hasilnya bisa dilihat di halaman hasil dan Rekap Nilai. Beberapa asesmen berbentuk file: unduh filenya dari halaman asesmen.",
                'tautan' => [['siswa.kuis.index', 'Daftar Kuis'], ['siswa.rekap-nilai.index', 'Rekap Nilai']],
            ],
            [
                'id' => 'siswa-tugas',
                'kunci' => ['tugas', 'kumpul tugas', 'kumpulkan tugas', 'mengumpulkan tugas', 'ngumpulin tugas', 'kumpulin tugas', 'kirim tugas', 'submit tugas', 'deadline', 'batas waktu', 'tugas ditutup', 'nilai tugas', 'jawaban tugas'],
                'jawaban' => "Buka menu Tugas, pilih tugasnya, lalu isi jawaban berupa teks atau tempel link (misalnya link Google Drive yang diawali https://). Salah satunya harus diisi, tidak boleh kosong dua-duanya. Setelah deadline lewat, pengumpulan ditutup; kalau masih perlu, minta gurumu membuka kembali pengumpulannya. Nilai dan komentar dari guru muncul di halaman tugas tersebut.",
                'tautan' => [['siswa.tugas.index', 'Daftar Tugas']],
            ],
            [
                'id' => 'siswa-nilai',
                'kunci' => ['rekap nilai', 'nilai saya', 'lihat nilai', 'skor', 'hasil belajar', 'nilai formatif', 'nilai sumatif', 'raport', 'rapor'],
                'jawaban' => "Semua nilaimu dikumpulkan di Rekap Nilai: asesmen formatif, asesmen sumatif, dan hasil Jalur Belajar TKJ (latihan dan ujian).",
                'tautan' => [['siswa.rekap-nilai.index', 'Rekap Nilai']],
            ],
            [
                'id' => 'siswa-simulasi',
                'kunci' => ['pusat simulasi', 'simulasi', 'praktik', 'praktikum', 'simulasi topologi', 'topologi jaringan'],
                'jawaban' => "Pusat Simulasi punya tiga praktik: Simulasi Topologi, Simulasi Crimping kabel, dan Simulasi Perakitan PC. Pilih salah satunya dari halaman Pusat Simulasi. Tanya aku \"crimping\" atau \"perakitan pc\" kalau mau tips tiap simulasinya.",
                'tautan' => [['siswa.pusat-simulasi.index', 'Pusat Simulasi'], ['siswa.simulasi.index', 'Simulasi Topologi']],
            ],
            [
                'id' => 'siswa-crimping',
                'kunci' => ['crimping', 'kabel utp', 'rj45', 'straight', 'crossover', 't568a', 't568b', 'urutan warna kabel', 'urutan kabel', 'konektor', 'kabel lan'],
                'jawaban' => "Di Simulasi Crimping, pilih dulu jenis kabelnya:\n- Straight: kedua ujung memakai standar yang sama (T568B di kedua ujung).\n- Crossover: satu ujung T568B, ujung lainnya T568A.\n\nUrutan warna T568B: putih-oranye, oranye, putih-hijau, biru, putih-biru, hijau, putih-coklat, coklat.\nUrutan T568A: putih-hijau, hijau, putih-oranye, biru, putih-biru, oranye, putih-coklat, coklat.\n\nPotong kabel sampai panjang bagian yang masuk konektor sekitar 11 sampai 14 mm, dan perhatikan arah klip konektor: kalau klip ada di atas, urutan kabel terbaca terbalik. Setelah selesai, tekan tombol cek untuk melihat catatan apa yang masih salah.",
                'tautan' => [['siswa.crimping.index', 'Simulasi Crimping']],
            ],
            [
                'id' => 'siswa-perakitan',
                'kunci' => ['perakitan pc', 'rakit pc', 'merakit komputer', 'rakit komputer', 'komponen pc', 'motherboard', 'socket', 'ddr4', 'ddr5', 'psu', 'power supply', 'kompatibel', 'tidak cocok', 'prosesor', 'vga', 'casing'],
                'jawaban' => "Di Simulasi Perakitan PC kamu memilih komponen untuk tiap slot: casing, motherboard, CPU, pendingin, RAM, storage, kartu grafis, fan casing, dan power supply. Lalu tekan cek untuk melihat apakah rakitanmu cocok. Hal yang perlu kamu perhatikan:\n- Socket CPU harus sama dengan motherboard (misalnya LGA1700, AM4, atau AM5).\n- Tipe RAM (DDR4 atau DDR5) harus sesuai motherboard.\n- Ukuran motherboard harus muat di casing.\n- Daya power supply harus cukup untuk komponenmu.\n- CPU yang tidak punya grafis bawaan butuh kartu grafis.",
                'tautan' => [['siswa.perakitan.index', 'Simulasi Perakitan PC']],
            ],
            [
                'id' => 'siswa-arena',
                'kunci' => ['arena', 'game', 'main game', 'xp', 'level', 'cari kata tkj', 'game cari kata', 'game detektif', 'game subnet', 'game port', 'game topologi', 'permainan'],
                'jawaban' => "Arena TKJ adalah tempat belajar mandiri lewat game. Ada lima game: Topologi, Detektif, Subnet, Port, dan Cari Kata TKJ (yang punya tombol petunjuk kalau kamu buntu). Setiap main kamu mendapat XP dan bisa naik level. Hasil Arena tidak masuk ke nilai kelas, jadi santai aja.",
                'tautan' => [['siswa.arena.index', 'Buka Arena']],
            ],
            [
                'id' => 'siswa-unduhan',
                'kunci' => ['unduhan', 'download', 'file terunduh', 'riwayat unduh', 'hapus unduhan'],
                'jawaban' => "Menu Unduhan mencatat file lampiran materi atau asesmen yang pernah kamu unduh, jadi gampang dicari lagi. Item yang tidak kamu perlukan bisa dihapus dari daftar.",
                'tautan' => [['siswa.unduhan.index', 'Unduhan']],
            ],
            [
                'id' => 'siswa-menu',
                'kunci' => ['menu apa saja', 'fitur apa saja', 'ada fitur apa', 'cara pakai', 'panduan', 'tutorial', 'mulai dari mana', 'baru pertama'],
                'jawaban' => "Garis besar fitur untuk siswa:\n- Ruang Kelas: materi, kuis, dan tugas dari gurumu\n- Materi TKJ: kurikulum X, XI, XII + latihan dan ujian\n- Rekap Nilai: semua nilaimu\n- Pusat Simulasi: topologi, crimping, perakitan PC\n- Arena: game belajar\n- Diskusi dan Profil\n\nKalau baru mulai, gabung kelas dulu pakai kode dari gurumu.",
                'tautan' => [['siswa.kelas.gabung', 'Gabung Kelas'], ['siswa.dashboard', 'Dashboard']],
            ],
        ];
    }

    // =========================================================
    // BASIS PENGETAHUAN: GURU
    // =========================================================

    private static function topikGuru(): array
    {
        return [
            [
                'id' => 'guru-buat-kelas',
                'kunci' => ['buat kelas', 'kelas baru', 'tambah kelas', 'membuat kelas', 'bikin kelas', 'bagikan kode', 'kode kelas', 'kode kelas sudah dipakai'],
                'jawaban' => "Buka menu Kelas lalu klik tombol buat kelas. Isi data kelas dan kode kelas (maksimal 20 karakter dan harus unik; kalau muncul \"sudah dipakai\", ganti dengan kode lain). Bagikan kode itu ke siswa supaya mereka bisa gabung lewat halaman Gabung Kelas.",
                'tautan' => [['guru.kelas.index', 'Menu Kelas']],
            ],
            [
                'id' => 'guru-gabung-mengajar',
                'kunci' => ['gabung mengajar', 'ampu kelas', 'mengampu', 'tambah pengampu', 'gabung ke kelas', 'kelas rekan', 'guru lain'],
                'jawaban' => "Kamu bisa ikut mengajar di kelas yang sudah dibuat guru lain: masukkan kode kelasnya dan pilih mata pelajaran yang kamu ampu. Kombinasi kelas dan mapel yang sama tidak bisa didaftarkan dua kali oleh guru yang sama.",
                'tautan' => [['guru.kelas.gabung', 'Gabung Mengajar'], ['guru.kelas.index', 'Menu Kelas']],
            ],
            [
                'id' => 'guru-belum-punya-kelas',
                'kunci' => ['sidebar hilang', 'menu hilang', 'menu tidak muncul', 'menu kosong', 'belum punya kelas', 'belum ada kelas', 'tampilan awal guru'],
                'jawaban' => "Menu lengkap di sidebar baru muncul setelah kamu punya kelas. Selama belum, dashboard guru menampilkan halaman awal saja. Buat kelas baru, atau gabung mengajar ke kelas yang sudah ada dengan kode kelas, dan menunya akan terbuka.",
                'tautan' => [['guru.kelas.index', 'Menu Kelas']],
            ],
            [
                'id' => 'guru-materi',
                'kunci' => ['materi', 'buat materi', 'tambah materi', 'upload materi', 'unggah materi', 'tautkan materi', 'lampiran materi', 'edit materi', 'hapus materi'],
                'jawaban' => "Buka menu Materi lalu buat materi baru; kamu bisa menambahkan lampiran file. Materi yang sudah dibuat bisa ditautkan ke kelas atau mata pelajaran yang kamu ampu supaya muncul di sisi siswa. Materi juga bisa diedit atau dihapus kapan saja dari daftar materi.",
                'tautan' => [['guru.materi.index', 'Daftar Materi'], ['guru.materi.create', 'Buat Materi']],
            ],
            [
                'id' => 'guru-kuis',
                'kunci' => ['buat kuis', 'membuat kuis', 'buat asesmen', 'bikin kuis', 'bikin asesmen', 'asesmen formatif', 'asesmen sumatif', 'formatif', 'sumatif', 'kuis', 'soal essay', 'kunci jawaban', 'durasi kuis', 'pilihan ganda', 'benar salah'],
                'jawaban' => "Cara membuat asesmen: buka halaman kelas (mata pelajaran), pilih tab formatif atau sumatif, lalu tambah asesmen baru (atau lewat menu Kuis). Isi judul dan durasi dalam menit, lalu tambah soal. Tipe soal yang tersedia: pilihan ganda, benar/salah, dan essay. Untuk pilihan ganda dan benar/salah pilih jawaban yang benar. Untuk essay, kunci jawaban wajib diisi supaya bisa dinilai otomatis, dan kata kunci bersifat opsional.",
                'tautan' => [['guru.kuis.index', 'Daftar Kuis'], ['guru.kuis.create', 'Buat Kuis']],
            ],
            [
                'id' => 'guru-kuis-file',
                'kunci' => ['asesmen file', 'kuis file', 'asesmen berbentuk file', 'unggah soal', 'upload soal', 'soal dalam file', 'lampiran kuis', 'tambah file asesmen'],
                'jawaban' => "Selain soal otomatis, kamu bisa membuat asesmen berbentuk file (misalnya soal dalam PDF atau dokumen). Pilih opsi asesmen file saat membuat kuis, lalu unggah filenya. Kamu juga bisa menambah file lagi ke asesmen file yang sudah ada dari panel lampiran.",
                'tautan' => [['guru.kuis.create-file', 'Buat Asesmen File']],
            ],
            [
                'id' => 'guru-kuis-terkunci',
                'kunci' => ['edit kuis', 'ubah soal', 'ganti soal', 'bisa diedit', 'diedit', 'edit soal', 'soal diedit', 'soal tidak bisa diubah', 'soal terkunci', 'kuis terkunci', 'hapus kuis'],
                'jawaban' => "Begitu sudah ada siswa yang mengerjakan, soal terkunci supaya nilai yang sudah masuk tetap sah. Pada kondisi itu hanya judul dan durasi yang masih bisa diubah. Kalau soalnya memang harus diganti, buat kuis baru.",
                'tautan' => [['guru.kuis.index', 'Daftar Kuis']],
            ],
            [
                'id' => 'guru-rekap-kuis',
                'kunci' => ['rekap kuis', 'hasil kuis', 'nilai kuis', 'lihat jawaban siswa', 'siapa yang sudah mengerjakan', 'siswa mengerjakan kuis'],
                'jawaban' => "Buka kuisnya dari daftar Kuis, lalu masuk ke halaman rekap untuk melihat siapa saja yang sudah mengerjakan beserta nilainya. Untuk rekap nilai satu kelas sekaligus, pakai menu Rekap Nilai.",
                'tautan' => [['guru.kuis.index', 'Daftar Kuis'], ['guru.rekap-nilai.index', 'Rekap Nilai']],
            ],
            [
                'id' => 'guru-tugas',
                'kunci' => ['buat tugas', 'beri tugas', 'memberi tugas', 'bikin tugas', 'ngasih tugas', 'kasih tugas', 'tugas', 'nilai tugas', 'menilai tugas', 'buka paksa', 'buka kembali tugas', 'deadline tugas', 'pengumpulan tugas', 'komentar tugas'],
                'jawaban' => "Buka menu Tugas, buat tugas baru, isi judul, pilih kelas/mata pelajaran, dan tentukan deadline. Siswa otomatis mendapat notifikasi tugas baru. Untuk menilai, buka daftar pengumpulan tugasnya, lalu beri nilai (0 sampai 100) dan komentar untuk tiap siswa. Kalau ada siswa yang terlambat, kamu bisa memakai tombol buka paksa supaya pengumpulan dibuka lagi walau deadline lewat; klik lagi untuk menutupnya sesuai deadline.",
                'tautan' => [['guru.tugas.index', 'Daftar Tugas'], ['guru.tugas.create', 'Buat Tugas']],
            ],
            [
                'id' => 'guru-rekap-nilai',
                'kunci' => ['rekap nilai', 'ekspor nilai', 'export nilai', 'unduh nilai', 'unduh rekap', 'download rekap', 'csv', 'excel', 'google sheets', 'nilai satu kelas', 'kolom menyatu'],
                'jawaban' => "Di menu Rekap Nilai, pilih kelasnya lalu klik ekspor untuk mengunduh rekap sebagai file CSV yang bisa dibuka di Excel atau Google Sheets. File ini memakai titik koma sebagai pemisah kolom dan koma untuk desimal. Kalau di Excel semua kolom tampil menyatu, gunakan Data lalu Text to Columns dengan pemisah titik koma.",
                'tautan' => [['guru.rekap-nilai.index', 'Rekap Nilai']],
            ],
            [
                'id' => 'guru-perangkat-ajar',
                'kunci' => ['perangkat ajar', 'rpp', 'modul ajar', 'kirim rpp', 'unggah rpp', 'upload modul'],
                'jawaban' => "Perangkat ajar (RPP dan Modul Ajar) ditambahkan dari halaman kelas/mata pelajaran yang kamu ampu. Siswa bisa melihat dan mengunduh perangkat yang kamu kirim. Perangkat yang sudah ada bisa diedit atau dihapus dari halaman kelas yang sama.",
                'tautan' => [['guru.kelas.index', 'Menu Kelas']],
            ],
            [
                'id' => 'guru-kelola-tkj',
                'kunci' => ['kelola tkj', 'materi tkj', 'mapel tkj', 'bank soal', 'soal tkj', 'tambah soal tkj', 'kurikulum tkj'],
                'jawaban' => "Menu TKJ dipakai untuk mengelola mata pelajaran TKJ, materinya, dan soal latihan per materi. Kamu bisa menambah, mengubah, atau menghapus mapel, materi, dan soal dari halaman itu. Soal yang kamu buat dipakai di latihan dan ujian siswa.",
                'tautan' => [['guru.tkj.index', 'Kelola TKJ']],
            ],
            [
                'id' => 'guru-siswa',
                'kunci' => ['daftar siswa', 'data siswa', 'lihat siswa', 'siswa saya', 'anggota kelas'],
                'jawaban' => "Menu Siswa menampilkan daftar siswa yang bergabung di kelasmu.",
                'tautan' => [['guru.siswa.index', 'Daftar Siswa']],
            ],
            [
                'id' => 'guru-agenda',
                'kunci' => ['agenda', 'agenda akademik', 'kalender', 'jadwal akademik', 'tambah agenda', 'hapus agenda'],
                'jawaban' => "Agenda akademik ada di kalender pada dashboard guru. Klik tanggalnya lalu pilih tambah agenda di tanggal itu. Agenda yang sudah tidak perlu bisa dihapus dari kalender yang sama.",
                'tautan' => [['guru.dashboard', 'Dashboard Guru']],
            ],
            [
                'id' => 'guru-pantau-simulasi',
                'kunci' => ['pantau simulasi', 'hasil simulasi', 'hasil crimping', 'hasil perakitan', 'hasil topologi', 'monitor simulasi', 'simulasi siswa', 'crimping', 'perakitan pc'],
                'jawaban' => "Kamu bisa memantau hasil praktik siswa lewat tiga menu: Simulasi (topologi), Crimping, dan Perakitan PC. Tiap halaman menampilkan hasil yang dikerjakan siswa.",
                'tautan' => [['guru.simulasi.index', 'Simulasi Topologi'], ['guru.crimping.index', 'Crimping'], ['guru.perakitan.index', 'Perakitan PC']],
            ],
            [
                'id' => 'guru-menu',
                'kunci' => ['menu apa saja', 'fitur apa saja', 'ada fitur apa', 'cara pakai', 'panduan', 'tutorial', 'mulai dari mana', 'baru pertama'],
                'jawaban' => "Garis besar fitur untuk guru:\n- Kelas: buat kelas atau gabung mengajar, lalu kelola materi, asesmen, tugas, dan perangkat ajar\n- TKJ: kelola mapel, materi, dan soal TKJ\n- Siswa dan Rekap Nilai (bisa diekspor CSV)\n- Simulasi, Crimping, Perakitan PC: pantau hasil praktik siswa\n- Diskusi dan Profil\n\nUrutan paling gampang: buat kelas, bagikan kode kelas ke siswa, lalu isi materi dan tugas.",
                'tautan' => [['guru.kelas.index', 'Menu Kelas'], ['guru.dashboard', 'Dashboard']],
            ],
        ];
    }
}