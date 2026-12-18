<?php

use App\Http\Controllers\ArenaController;
use App\Http\Controllers\BantuanController;
use App\Http\Controllers\CrimpingController;
use App\Http\Controllers\AgendaAkademikController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DiskusiController;
use App\Http\Controllers\GuruRekapNilaiController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\PerakitanPcController;
use App\Http\Controllers\PerangkatAjarController;
use App\Http\Controllers\KuisController;
use App\Http\Controllers\KuisJawabanController;
use App\Http\Controllers\MateriController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RekapNilaiController;
use App\Http\Controllers\TopologiController;
use App\Http\Controllers\SimulasiController;
use App\Http\Controllers\SimulasiAiController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\SiswaMapelController;
use App\Http\Controllers\TkjController;
use App\Http\Controllers\TkjKelolaController;
use App\Http\Controllers\TkjUjianController;
use App\Http\Controllers\TugasController;
use App\Http\Controllers\UnduhanController;
use Illuminate\Support\Facades\Route;


// =========================================================
// HALAMAN AUTENTIKASI
// =========================================================

Route::get('/', [AuthController::class, 'beranda'])
    ->name('beranda');

Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');


// =========================================================
// HALAMAN AUTENTIKASI KHUSUS SISWA
// =========================================================
// Halaman login & register terpisah,
// peran sudah terkunci "siswa"
// =========================================================

Route::get('/siswa/daftar', [AuthController::class, 'showRegisterSiswa'])
    ->name('siswa.register');

Route::post('/siswa/daftar', [AuthController::class, 'registerSiswa'])
    ->name('siswa.register.submit');

Route::get('/siswa/masuk', [AuthController::class, 'showLoginSiswa'])
    ->name('siswa.login');

Route::post('/siswa/masuk', [AuthController::class, 'loginSiswa'])
    ->name('siswa.login.submit');


// =========================================================
// HALAMAN AUTENTIKASI KHUSUS GURU
// =========================================================
// Halaman login & register benar-benar terpisah
// dari halaman autentikasi siswa.
// Peran sudah terkunci "guru" dari server.
// =========================================================

Route::get('/guru/daftar', [AuthController::class, 'showRegisterGuru'])
    ->name('guru.register');

Route::post('/guru/daftar', [AuthController::class, 'registerGuru'])
    ->name('guru.register.submit');

Route::get('/guru/masuk', [AuthController::class, 'showLoginGuru'])
    ->name('guru.login');

Route::post('/guru/masuk', [AuthController::class, 'loginGuru'])
    ->name('guru.login.submit');


// =========================================================
// BERANDA PUBLIK GURU
// =========================================================
// Halaman landing/beranda guru sebelum login
// File:
// resources/views/guru/beranda.blade.php
//
// URL:
// http://127.0.0.1:8000/guru
// =========================================================

Route::get('/guru', function () {
    return view('guru.beranda');
})->name('guru.home');


// =========================================================
// PROFIL & DISKUSI
// Berlaku untuk siswa & guru
// =========================================================

Route::middleware('auth')->group(function () {

    // =====================================================
    // PROFIL
    // =====================================================

    Route::get('/profil', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::put('/profil', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::post('/profil/avatar', [ProfileController::class, 'avatarUpdate'])
        ->name('profile.avatar.update');

    Route::post('/profil/avatar/hapus', [ProfileController::class, 'avatarDestroy'])
        ->name('profile.avatar.destroy');

    Route::put('/profil/notifikasi', [ProfileController::class, 'notifikasiUpdate'])
        ->name('profile.notifikasi.update');

    Route::delete('/profil', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');


    // =====================================================
    // DISKUSI
    // =====================================================

    Route::get('/diskusi', [DiskusiController::class, 'index'])
        ->name('diskusi.index');

    Route::post('/diskusi/kirim', [DiskusiController::class, 'kirim'])
        ->name('diskusi.kirim');

    Route::get('/diskusi/pesan-baru', [DiskusiController::class, 'pesanBaru'])
        ->name('diskusi.pesan-baru');

    Route::delete('/diskusi/hapus-terpilih', [DiskusiController::class, 'hapusTerpilih'])
        ->name('diskusi.hapus-terpilih');

    Route::delete('/diskusi/hapus-semua', [DiskusiController::class, 'hapusSemua'])
        ->name('diskusi.hapus-semua');


    // =====================================================
    // NOTIFIKASI
    // =====================================================

    Route::get('/notifikasi', [NotifikasiController::class, 'index'])
        ->name('notifikasi.index');

    Route::post('/notifikasi/{notifikasi}/baca', [NotifikasiController::class, 'tandaiBaca'])
        ->name('notifikasi.baca');

    Route::post('/notifikasi/baca-semua', [NotifikasiController::class, 'tandaiSemuaBaca'])
        ->name('notifikasi.baca-semua');


    // =====================================================
    // BANTUAN (chatbot tanya jawab, siswa & guru)
    // =====================================================

    Route::post('/bantuan/tanya', [BantuanController::class, 'tanya'])
        ->middleware('throttle:30,1')
        ->name('bantuan.tanya');
});


// =========================================================
// SISWA
// middleware auth + role:siswa
// =========================================================

Route::middleware(['auth', 'role:siswa'])
    ->prefix('siswa')
    ->name('siswa.')
    ->group(function () {

        // =====================================================
        // DASHBOARD SISWA
        // =====================================================

        Route::get('/dashboard', [DashboardController::class, 'siswa'])
            ->name('dashboard');


        // =====================================================
        // REKAP NILAI SISWA (asesmen formatif/sumatif + Jalur Belajar TKJ)
        // =====================================================

        Route::get('/rekap-nilai', [RekapNilaiController::class, 'index'])
            ->name('rekap-nilai.index');


        // =====================================================
        // MATA PELAJARAN SISWA
        // =====================================================
        // Kelas siswa -> pilih mata pelajaran (dibuat guru) ->
        // tab: materi, asesmen formatif/sumatif, praktik, forum
        // =====================================================

        // Ruang Kelas: kartu kelas + daftar mata pelajaran (bisa difilter per periode)
        Route::get('/ruang-kelas', [SiswaMapelController::class, 'index'])
            ->name('ruang-kelas.index');

        // Alamat lama, tetap hidup supaya link lama tidak rusak
        Route::redirect('/mapel', '/siswa/ruang-kelas')
            ->name('mapel.index');

        Route::get('/mapel/{pengampu}', [SiswaMapelController::class, 'show'])
            ->whereNumber('pengampu')
            ->name('mapel.show');

        // Materi TKJ: kurikulum kelas X, XI, XII (milik platform, bukan milik satu kelas)
        Route::get('/tkj', [TkjController::class, 'index'])->name('tkj.index');
        Route::get('/tkj/materi/{materi}', [TkjController::class, 'materi'])
            ->whereNumber('materi')->name('tkj.materi');
        Route::post('/tkj/materi/{materi}/selesai', [TkjController::class, 'selesai'])
            ->whereNumber('materi')->name('tkj.selesai');

        // Latihan soal otomatis per materi TKJ (terpisah dari kuis guru)
        Route::get('/tkj/materi/{materi}/latihan', [TkjController::class, 'latihan'])
            ->whereNumber('materi')->name('tkj.latihan');
        Route::post('/tkj/materi/{materi}/latihan', [TkjController::class, 'kirimLatihan'])
            ->whereNumber('materi')->name('tkj.latihan.kirim');
        Route::get('/tkj/latihan/{latihan}', [TkjController::class, 'hasil'])
            ->whereNumber('latihan')->name('tkj.latihan.hasil');

        // Ujian semester per tingkat TKJ: menguji semua materi di tingkat itu
        Route::get('/tkj/ujian/{tingkat}', [TkjUjianController::class, 'tampil'])
            ->whereNumber('tingkat')->name('tkj.ujian');
        Route::post('/tkj/ujian/{tingkat}', [TkjUjianController::class, 'kirim'])
            ->whereNumber('tingkat')->name('tkj.ujian.kirim');
        Route::get('/tkj/ujian/hasil/{ujian}', [TkjUjianController::class, 'hasil'])
            ->whereNumber('ujian')->name('tkj.ujian.hasil');

        // RPP & Modul Ajar yang dikirim guru (lihat / unduh)
        Route::get('/perangkat-ajar/{perangkat}/lihat', [SiswaMapelController::class, 'perangkatLihat'])
            ->name('perangkat.lihat');

        Route::get('/perangkat-ajar/{perangkat}/unduh', [SiswaMapelController::class, 'perangkatUnduh'])
            ->name('perangkat.unduh');


        // =====================================================
        // MATERI SISWA
        // =====================================================

        Route::get('/materi', [MateriController::class, 'index'])
            ->name('materi.index');

        Route::get('/materi/{materi}', [MateriController::class, 'show'])
            ->name('materi.show');

        Route::post('/materi/{materi}/selesai', [MateriController::class, 'tandaiSelesai'])
            ->name('materi.selesai');

        Route::get('/materi-lampiran/{lampiran}/unduh', [UnduhanController::class, 'unduh'])
            ->name('materi.lampiran.unduh');


        // =====================================================
        // UNDUHAN SISWA
        // =====================================================

        Route::get('/unduhan', [UnduhanController::class, 'index'])
            ->name('unduhan.index');

        Route::delete('/unduhan/{unduhan}', [UnduhanController::class, 'destroy'])
            ->whereNumber('unduhan')
            ->name('unduhan.destroy');


        // =====================================================
        // KUIS SISWA
        // =====================================================

        Route::get('/kuis', [KuisController::class, 'siswaIndex'])
            ->name('kuis.index');

        Route::get('/kuis/{kuis}/mulai', [KuisController::class, 'mulai'])
            ->name('kuis.mulai');

        Route::post('/kuis/{kuis}/submit', [KuisController::class, 'submit'])
            ->name('kuis.submit');

        Route::get('/kuis/{kuis}/hasil', [KuisController::class, 'hasil'])
            ->name('kuis.hasil');

        Route::get('/kuis-lampiran/{lampiran}/unduh', [KuisController::class, 'lampiranUnduhSiswa'])
            ->name('kuis.lampiran.unduh');

        // Jawaban siswa (upload file) untuk asesmen berbentuk file
        Route::post('/kuis/{kuis}/jawaban', [KuisJawabanController::class, 'simpan'])
            ->whereNumber('kuis')
            ->name('kuis.jawaban.simpan');

        Route::delete('/kuis/{kuis}/jawaban', [KuisJawabanController::class, 'hapus'])
            ->whereNumber('kuis')
            ->name('kuis.jawaban.hapus');

        Route::delete('/kuis-jawaban-file/{file}', [KuisJawabanController::class, 'hapusFile'])
            ->whereNumber('file')
            ->name('kuis.jawaban.hapus-file');

        Route::get('/kuis-jawaban-file/{file}/unduh', [KuisJawabanController::class, 'unduhSiswa'])
            ->whereNumber('file')
            ->name('kuis.jawaban.unduh');


        // =====================================================
        // SIMULASI (halaman induk: Topologi, Crimping, Perakitan PC)
        // =====================================================

        Route::get('/pusat-simulasi', [SimulasiController::class, 'index'])
            ->name('pusat-simulasi.index');


        // =====================================================
        // SIMULASI TOPOLOGI SISWA (bawaan, selalu tersedia)
        // =====================================================

        Route::get('/simulasi', [TopologiController::class, 'index'])
            ->name('simulasi.index');

        Route::post('/simulasi/catat', [TopologiController::class, 'catat'])
            ->middleware('throttle:120,1')
            ->name('simulasi.catat');


        // =====================================================
        // SIMULASI CRIMPING SISWA
        // =====================================================

        Route::get('/crimping', [CrimpingController::class, 'index'])
            ->name('crimping.index');

        Route::post('/crimping/cek', [CrimpingController::class, 'cek'])
            ->name('crimping.cek');


        // =====================================================
        // SIMULASI PERAKITAN PC SISWA
        // =====================================================

        Route::get('/perakitan-pc', [PerakitanPcController::class, 'index'])
            ->name('perakitan.index');

        Route::post('/perakitan-pc/cek', [PerakitanPcController::class, 'cek'])
            ->middleware('throttle:60,1')
            ->name('perakitan.cek');


        // =====================================================
        // SIMULASI BUATAN GURU (dibuat lewat prompt AI)
        // =====================================================

        Route::get('/simulasi-guru', [SimulasiAiController::class, 'siswaIndex'])
            ->name('simulasi-guru.index');

        Route::get('/simulasi-guru/{simulasi}', [SimulasiAiController::class, 'siswaShow'])
            ->whereNumber('simulasi')
            ->name('simulasi-guru.show');

        Route::get('/simulasi-guru/{simulasi}/tampil', [SimulasiAiController::class, 'siswaTampil'])
            ->whereNumber('simulasi')
            ->name('simulasi-guru.tampil');


        // =====================================================
        // ARENA GAME TKJ (belajar mandiri, tidak masuk nilai kelas)
        // =====================================================

        Route::get('/arena', [ArenaController::class, 'index'])
            ->name('arena.index');

        // Cari Kata TKJ: cek pilihan huruf dan petunjuk
        Route::post('/arena/kata/cek', [ArenaController::class, 'kataCek'])
            ->name('arena.kata.cek');

        Route::post('/arena/kata/bantu', [ArenaController::class, 'kataBantu'])
            ->name('arena.kata.bantu');

        Route::get('/arena/{game}', [ArenaController::class, 'main'])
            ->whereIn('game', ['topologi', 'detektif', 'subnet', 'port', 'kata'])
            ->name('arena.main');

        Route::post('/arena/{game}/mulai', [ArenaController::class, 'mulai'])
            ->whereIn('game', ['topologi', 'detektif', 'subnet', 'port', 'kata'])
            ->name('arena.mulai');

        Route::post('/arena/{game}/selesai', [ArenaController::class, 'selesai'])
            ->whereIn('game', ['topologi', 'detektif', 'subnet', 'port', 'kata'])
            ->name('arena.selesai');


        // =====================================================
        // TUGAS SISWA
        // =====================================================

        Route::get('/tugas', [TugasController::class, 'siswaIndex'])
            ->name('tugas.index');

        Route::get('/tugas/{tugas}', [TugasController::class, 'siswaShow'])
            ->name('tugas.show');

        Route::post('/tugas/{tugas}/submit', [TugasController::class, 'siswaSubmit'])
            ->name('tugas.submit');


        // =====================================================
        // GABUNG KELAS SISWA (pakai kode kelas dari guru)
        // =====================================================

        Route::get('/kelas/gabung', [KelasController::class, 'siswaGabungForm'])
            ->name('kelas.gabung');

        Route::post('/kelas/gabung', [KelasController::class, 'siswaGabungStore'])
            ->name('kelas.gabung.submit');
    });


// =========================================================
// GURU
// middleware auth + role:guru
// =========================================================

Route::middleware(['auth', 'role:guru'])
    ->prefix('guru')
    ->name('guru.')
    ->group(function () {

        // =====================================================
        // DASHBOARD GURU
        // =====================================================

        Route::get('/dashboard', [DashboardController::class, 'guru'])
            ->name('dashboard');


        // =====================================================
        // AGENDA KALENDER AKADEMIK (tambah & hapus)
        // =====================================================

        Route::post('/agenda', [AgendaAkademikController::class, 'store'])->name('agenda.store');
        Route::delete('/agenda/{agenda}', [AgendaAkademikController::class, 'destroy'])->name('agenda.destroy');


        // =====================================================
        // KURIKULUM TKJ (kelas X, XI, XII)
        // =====================================================

        Route::prefix('tkj')->name('tkj.')->group(function () {
            Route::get('/', [TkjKelolaController::class, 'index'])->name('index');

            Route::get('/mapel/buat', [TkjKelolaController::class, 'mapelCreate'])->name('mapel.create');
            Route::post('/mapel', [TkjKelolaController::class, 'mapelStore'])->name('mapel.store');
            Route::get('/mapel/{mapel}/ubah', [TkjKelolaController::class, 'mapelEdit'])->whereNumber('mapel')->name('mapel.edit');
            Route::put('/mapel/{mapel}', [TkjKelolaController::class, 'mapelUpdate'])->whereNumber('mapel')->name('mapel.update');
            Route::delete('/mapel/{mapel}', [TkjKelolaController::class, 'mapelDestroy'])->whereNumber('mapel')->name('mapel.destroy');

            Route::get('/materi/buat', [TkjKelolaController::class, 'materiCreate'])->name('materi.create');
            Route::post('/materi', [TkjKelolaController::class, 'materiStore'])->name('materi.store');
            Route::get('/materi/{materi}', [TkjKelolaController::class, 'materiLihat'])->whereNumber('materi')->name('materi.lihat');
            Route::get('/materi/{materi}/ubah', [TkjKelolaController::class, 'materiEdit'])->whereNumber('materi')->name('materi.edit');
            Route::put('/materi/{materi}', [TkjKelolaController::class, 'materiUpdate'])->whereNumber('materi')->name('materi.update');
            Route::delete('/materi/{materi}', [TkjKelolaController::class, 'materiDestroy'])->whereNumber('materi')->name('materi.destroy');

            Route::get('/materi/{materi}/soal', [TkjKelolaController::class, 'soalIndex'])->whereNumber('materi')->name('soal.index');
            Route::post('/materi/{materi}/soal', [TkjKelolaController::class, 'soalStore'])->whereNumber('materi')->name('soal.store');
            Route::put('/soal/{soal}', [TkjKelolaController::class, 'soalUpdate'])->whereNumber('soal')->name('soal.update');
            Route::delete('/soal/{soal}', [TkjKelolaController::class, 'soalDestroy'])->whereNumber('soal')->name('soal.destroy');
        });


        // =====================================================
        // KELOLA SISWA
        // =====================================================

        Route::get('/siswa', [SiswaController::class, 'index'])
            ->name('siswa.index');


        // =====================================================
        // REKAP NILAI GURU (semua siswa per kelas:
        // asesmen formatif/sumatif + kurikulum TKJ, bisa diunduh CSV)
        // =====================================================

        Route::get('/rekap-nilai', [GuruRekapNilaiController::class, 'index'])
            ->name('rekap-nilai.index');

        Route::get('/rekap-nilai/ekspor', [GuruRekapNilaiController::class, 'ekspor'])
            ->name('rekap-nilai.ekspor');


        // =====================================================
        // KELOLA KELAS GURU (lihat daftar, buat kelas baru, gabung kelas guru lain)
        // =====================================================

        Route::get('/kelas', [KelasController::class, 'index'])
            ->name('kelas.index');

        Route::get('/kelas/buat', [KelasController::class, 'create'])
            ->name('kelas.create');

        Route::post('/kelas', [KelasController::class, 'store'])
            ->name('kelas.store');

        // Gabung mengajar di kelas yang sudah dibuat guru lain (pakai kode kelas)
        Route::get('/kelas/gabung', [KelasController::class, 'gabungForm'])
            ->name('kelas.gabung');

        Route::post('/kelas/gabung', [KelasController::class, 'gabungStore'])
            ->name('kelas.gabung.submit');

        // Halaman dalam kelas (satu card kelas = satu pengampu)
        Route::get('/kelas/{pengampu}', [KelasController::class, 'show'])
            ->whereNumber('pengampu')
            ->name('kelas.show');

        // RPP & Modul Ajar di dalam kelas
        Route::post('/kelas/{pengampu}/perangkat', [PerangkatAjarController::class, 'store'])
            ->whereNumber('pengampu')
            ->name('kelas.perangkat.store');

        Route::get('/kelas/{pengampu}/perangkat/create', [PerangkatAjarController::class, 'create'])
            ->whereNumber('pengampu')
            ->name('kelas.perangkat.create');

        Route::get('/perangkat-ajar/{perangkat}/edit', [PerangkatAjarController::class, 'edit'])
            ->name('perangkat.edit');

        Route::get('/perangkat-ajar/{perangkat}/unduh', [PerangkatAjarController::class, 'unduh'])
            ->name('perangkat.unduh');

        Route::get('/perangkat-ajar/{perangkat}/lihat', [PerangkatAjarController::class, 'lihat'])
            ->name('perangkat.lihat');

        Route::put('/perangkat-ajar/{perangkat}', [PerangkatAjarController::class, 'update'])
            ->name('perangkat.update');

        Route::delete('/perangkat-ajar/{perangkat}', [PerangkatAjarController::class, 'destroy'])
            ->name('perangkat.destroy');

        // Tautkan materi lama ke kelas
        Route::post('/materi/{materi}/tautkan', [MateriController::class, 'tautkan'])
            ->name('materi.tautkan');

        // =====================================================
        // MATERI GURU
        // =====================================================
        // Route eksplisit karena MateriController
        // dipakai bersama oleh siswa & guru
        // =====================================================

        Route::get('/materi', [MateriController::class, 'guruIndex'])
            ->name('materi.index');

        Route::get('/materi/create', [MateriController::class, 'create'])
            ->name('materi.create');

        Route::get('/materi/{materi}', [MateriController::class, 'guruShow'])
            ->name('materi.show');

        Route::post('/materi', [MateriController::class, 'store'])
            ->name('materi.store');

        Route::get('/materi/{materi}/edit', [MateriController::class, 'edit'])
            ->name('materi.edit');

        Route::put('/materi/{materi}', [MateriController::class, 'update'])
            ->name('materi.update');

        Route::patch('/materi/{materi}', [MateriController::class, 'update']);

        Route::delete('/materi/{materi}', [MateriController::class, 'destroy'])
            ->name('materi.destroy');


        // =====================================================
        // HAPUS LAMPIRAN MATERI
        // =====================================================

        Route::delete(
            '/materi-lampiran/{lampiran}',
            [MateriController::class, 'hapusLampiran']
        )->name('materi.hapus-lampiran');


        // =====================================================
        // KUIS GURU
        // =====================================================

        Route::get('/kuis', [KuisController::class, 'guruIndex'])
            ->name('kuis.index');

        Route::get('/kuis/create', [KuisController::class, 'guruCreate'])
            ->name('kuis.create');

        // Asesmen berbentuk file (formatif & sumatif)
        Route::get('/kuis/create-file', [KuisController::class, 'guruCreateFile'])
            ->name('kuis.create-file');

        Route::post('/kuis/file', [KuisController::class, 'guruStoreFile'])
            ->name('kuis.store-file');

        Route::post('/kuis/{kuis}/lampiran', [KuisController::class, 'lampiranStore'])
            ->whereNumber('kuis')
            ->name('kuis.lampiran.store');

        Route::get('/kuis-lampiran/{lampiran}/unduh', [KuisController::class, 'lampiranUnduhGuru'])
            ->name('kuis.lampiran.unduh');

        // Jawaban siswa + penilaian manual untuk asesmen berbentuk file
        Route::get('/kuis/{kuis}/jawaban', [KuisJawabanController::class, 'index'])
            ->whereNumber('kuis')
            ->name('kuis.jawaban.index');

        Route::put('/kuis/{kuis}/jawaban/{pengumpulan}/nilai', [KuisJawabanController::class, 'nilai'])
            ->whereNumber(['kuis', 'pengumpulan'])
            ->name('kuis.jawaban.nilai');

        Route::get('/kuis-jawaban-file/{file}/unduh', [KuisJawabanController::class, 'unduhGuru'])
            ->whereNumber('file')
            ->name('kuis.jawaban.unduh');

        Route::delete('/kuis-lampiran/{lampiran}', [KuisController::class, 'lampiranDestroy'])
            ->name('kuis.lampiran.destroy');

        Route::post('/kuis', [KuisController::class, 'guruStore'])
            ->name('kuis.store');

        Route::get('/kuis/{kuis}', [KuisController::class, 'guruShow'])
            ->whereNumber('kuis')
            ->name('kuis.show');

        Route::get('/kuis/{kuis}/edit', [KuisController::class, 'guruEdit'])
            ->name('kuis.edit');

        Route::put('/kuis/{kuis}', [KuisController::class, 'guruUpdate'])
            ->name('kuis.update');

        Route::delete('/kuis/{kuis}', [KuisController::class, 'guruDestroy'])
            ->name('kuis.destroy');

        Route::get('/kuis/{kuis}/rekap', [KuisController::class, 'rekap'])
            ->name('kuis.rekap');

        // Hapus nilai + jawaban satu siswa (siswa bisa mengerjakan ulang)
        Route::delete('/kuis/{kuis}/hasil/{hasil}', [KuisController::class, 'guruHapusHasil'])
            ->whereNumber(['kuis', 'hasil'])
            ->name('kuis.hasil.destroy');


        // =====================================================
        // PROGRES SIMULASI TOPOLOGI GURU (hanya melihat)
        // =====================================================

        Route::get('/simulasi', [TopologiController::class, 'guruIndex'])
            ->name('simulasi.index');


        // =====================================================
        // SIMULASI BUATAN GURU (kode dari chat AI, ditempel lalu diterbitkan)
        // =====================================================

        Route::get('/simulasi-ai', [SimulasiAiController::class, 'guruIndex'])
            ->name('simulasi-ai.index');

        Route::get('/simulasi-ai/buat', [SimulasiAiController::class, 'guruCreate'])
            ->name('simulasi-ai.create');

        Route::post('/simulasi-ai', [SimulasiAiController::class, 'guruStore'])
            ->name('simulasi-ai.store');

        Route::get('/simulasi-ai/{simulasi}', [SimulasiAiController::class, 'guruShow'])
            ->whereNumber('simulasi')
            ->name('simulasi-ai.show');

        Route::get('/simulasi-ai/{simulasi}/tampil', [SimulasiAiController::class, 'guruTampil'])
            ->whereNumber('simulasi')
            ->name('simulasi-ai.tampil');

        Route::put('/simulasi-ai/{simulasi}', [SimulasiAiController::class, 'guruUpdate'])
            ->whereNumber('simulasi')
            ->name('simulasi-ai.update');

        Route::post('/simulasi-ai/{simulasi}/terbitkan', [SimulasiAiController::class, 'guruTerbitkan'])
            ->whereNumber('simulasi')
            ->name('simulasi-ai.terbitkan');

        Route::delete('/simulasi-ai/{simulasi}', [SimulasiAiController::class, 'guruHapus'])
            ->whereNumber('simulasi')
            ->name('simulasi-ai.destroy');


        // =====================================================
        // HASIL CRIMPING GURU
        // =====================================================

        Route::get('/crimping', [CrimpingController::class, 'guruIndex'])
            ->name('crimping.index');


        // =====================================================
        // HASIL PERAKITAN PC GURU
        // =====================================================

        Route::get('/perakitan-pc', [PerakitanPcController::class, 'guruIndex'])
            ->name('perakitan.index');


        // =====================================================
        // TUGAS GURU
        // =====================================================

        Route::get('/tugas', [TugasController::class, 'guruIndex'])
            ->name('tugas.index');

        Route::get('/tugas/create', [TugasController::class, 'guruCreate'])
            ->name('tugas.create');

        Route::post('/tugas', [TugasController::class, 'guruStore'])
            ->name('tugas.store');

        Route::get('/tugas/{tugas}/edit', [TugasController::class, 'guruEdit'])
            ->name('tugas.edit');

        Route::put('/tugas/{tugas}', [TugasController::class, 'guruUpdate'])
            ->name('tugas.update');

        Route::delete('/tugas/{tugas}', [TugasController::class, 'guruDestroy'])
            ->name('tugas.destroy');

        Route::post(
            '/tugas/{tugas}/toggle-paksa',
            [TugasController::class, 'toggleBukaPaksa']
        )->name('tugas.toggle-paksa');

        Route::get(
            '/tugas/{tugas}/submissions',
            [TugasController::class, 'guruSubmissions']
        )->name('tugas.submissions');

        Route::post(
            '/tugas-submission/{submission}/nilai',
            [TugasController::class, 'guruNilai']
        )->name('tugas.nilai');

    });