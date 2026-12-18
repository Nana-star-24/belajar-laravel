<?php

namespace Tests\Feature;

use App\Models\Kuis;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class GuruRekapNilaiTest extends TestCase
{
    use RefreshDatabase;

    private User $guru;
    private int $kelasId;
    private int $pengampuId;

    protected function setUp(): void
    {
        parent::setUp();

        $this->guru = User::factory()->create(['role' => 'guru']);

        $this->kelasId = $this->buatKelas('XI TKJ 1', $this->guru);

        $mapelId = DB::table('mata_pelajaran')->insertGetId([
            'nama_mapel' => 'Administrasi Sistem Jaringan', 'created_at' => now(), 'updated_at' => now(),
        ]);

        $this->pengampuId = $this->buatPengampu($this->kelasId, $this->guru, $mapelId);
    }

    private function buatKelas(string $nama, User $guru): int
    {
        return DB::table('kelas')->insertGetId([
            'nama_kelas' => $nama, 'kode_kelas' => strtoupper(substr(md5($nama), 0, 6)), 'guru_id' => $guru->id,
            'tahun_ajaran' => 2026, 'semester' => 'Ganjil',
            'created_at' => now(), 'updated_at' => now(),
        ]);
    }

    private function buatPengampu(int $kelasId, User $guru, int $mapelId): int
    {
        return DB::table('pengampu')->insertGetId([
            'kelas_id' => $kelasId, 'guru_id' => $guru->id, 'mapel_id' => $mapelId,
            'created_at' => now(), 'updated_at' => now(),
        ]);
    }

    private function siswa(string $nama, ?int $kelasId = null): User
    {
        return User::factory()->create(['role' => 'siswa', 'kelas_id' => $kelasId ?? $this->kelasId, 'name' => $nama]);
    }

    private function kuis(string $judul, string $jenis, string $bentuk = 'soal', ?int $pengampuId = null, ?int $kelasId = null): Kuis
    {
        return Kuis::create([
            'judul' => $judul, 'jenis' => $jenis, 'bentuk' => $bentuk,
            'kelas_id' => $kelasId ?? $this->kelasId, 'guru_id' => $this->guru->id,
            'pengampu_id' => $pengampuId ?? $this->pengampuId, 'durasi_menit' => 30,
        ]);
    }

    private function hasil(Kuis $kuis, User $siswa, ?float $nilai, string $status = 'selesai'): void
    {
        DB::table('hasil_kuis')->insert([
            'kuis_id' => $kuis->id, 'user_id' => $siswa->id, 'nilai' => $nilai,
            'skor_total' => $nilai ?? 0, 'skor_maks' => 100,
            'waktu_mulai' => now()->subMinutes(20), 'waktu_selesai' => $status === 'selesai' ? now() : null,
            'status' => $status, 'created_at' => now(), 'updated_at' => now(),
        ]);
    }

    /** @return array{mapel:int, materi:array<int,int>} */
    private function kurikulumTkj(int $tingkat = 11, string $nama = 'Keamanan Jaringan', int $jumlahMateri = 2): array
    {
        $mapel = DB::table('tkj_mapel')->insertGetId([
            'tingkat' => $tingkat, 'nama' => $nama, 'urutan' => 1,
            'created_at' => now(), 'updated_at' => now(),
        ]);

        $materi = [];
        for ($i = 1; $i <= $jumlahMateri; $i++) {
            $materi[] = DB::table('tkj_materi')->insertGetId([
                'tkj_mapel_id' => $mapel, 'judul' => "Materi $i", 'urutan' => $i, 'status' => 'publish',
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }

        return ['mapel' => $mapel, 'materi' => $materi];
    }

    private function latihan(User $siswa, int $materiId, int $skor): void
    {
        DB::table('tkj_latihan')->insert([
            'user_id' => $siswa->id, 'tkj_materi_id' => $materiId, 'skor' => $skor,
            'benar' => $skor / 10, 'total' => 10, 'lulus' => $skor >= 70, 'xp_didapat' => 0,
            'created_at' => now(), 'updated_at' => now(),
        ]);
    }

    private function ujian(User $siswa, int $tingkat, int $skor): void
    {
        DB::table('tkj_ujian')->insert([
            'user_id' => $siswa->id, 'tingkat' => $tingkat, 'skor' => $skor,
            'benar' => $skor / 10, 'total' => 10, 'lulus' => $skor >= 70, 'xp_didapat' => 0,
            'soal_ids' => json_encode([]), 'created_at' => now(), 'updated_at' => now(),
        ]);
    }

    // =========================================================
    // AKSES
    // =========================================================

    public function test_siswa_tidak_boleh_membuka_rekap_guru(): void
    {
        $siswa = $this->siswa('Andi');

        $this->actingAs($siswa)->get(route('guru.rekap-nilai.index'))->assertForbidden();
        $this->actingAs($siswa)->get(route('guru.rekap-nilai.ekspor', ['kelas' => $this->kelasId]))->assertForbidden();
    }

    public function test_guru_tanpa_kelas_melihat_keadaan_kosong(): void
    {
        $guruBaru = User::factory()->create(['role' => 'guru']);

        $this->actingAs($guruBaru)->get(route('guru.rekap-nilai.index'))
            ->assertOk()
            ->assertSee('Belum ada kelas yang kamu ampu');
    }

    public function test_kelas_tanpa_siswa_menampilkan_keadaan_kosong(): void
    {
        $this->actingAs($this->guru)->get(route('guru.rekap-nilai.index'))
            ->assertOk()
            ->assertSee('Belum ada siswa di XI TKJ 1');
    }

    // =========================================================
    // ISI REKAP
    // =========================================================

    public function test_menampilkan_nilai_asesmen_dan_kurikulum_tkj_semua_siswa(): void
    {
        $andi = $this->siswa('Andi Pratama');
        $budi = $this->siswa('Budi Santoso');
        $this->siswa('Citra Belum');

        $f1 = $this->kuis('Formatif Subnetting', 'formatif');
        $f2 = $this->kuis('Formatif Routing', 'formatif');
        $s1 = $this->kuis('Sumatif Tengah Semester', 'sumatif');

        // Andi: formatif 80 & 90 (rata 85), sumatif 70
        $this->hasil($f1, $andi, 80);
        $this->hasil($f2, $andi, 90);
        $this->hasil($s1, $andi, 70);

        // Budi: formatif 60, sumatif sedang dikerjakan
        $this->hasil($f1, $budi, 60);
        $this->hasil($s1, $budi, null, 'berlangsung');

        $tkj = $this->kurikulumTkj(11, 'Keamanan Jaringan', 2);

        // Andi: materi 1 dicoba dua kali (terbaik 90), materi 2 skor 50  => rata terbaik 70, 1 lulus
        $this->latihan($andi, $tkj['materi'][0], 40);
        $this->latihan($andi, $tkj['materi'][0], 90);
        $this->latihan($andi, $tkj['materi'][1], 50);
        $this->ujian($andi, 11, 60);
        $this->ujian($andi, 11, 80); // skor terbaik 80 yang dihitung

        $respons = $this->actingAs($this->guru)->get(route('guru.rekap-nilai.index'))->assertOk();

        $respons->assertSee('Andi Pratama')
            ->assertSee('Budi Santoso')
            ->assertSee('Citra Belum')
            ->assertSee('Administrasi Sistem Jaringan')
            ->assertSee('Formatif Subnetting')
            ->assertSee('Sumatif Tengah Semester')
            ->assertSee('Keamanan Jaringan')
            ->assertSee('Mengerjakan');

        $rekap = $respons->viewData('rekap');
        $baris = $rekap['baris']->keyBy(fn ($b) => $b['siswa']->name);

        // Andi
        $this->assertSame(85.0, $baris['Andi Pratama']['formatif']['rata']);
        $this->assertSame(70.0, $baris['Andi Pratama']['sumatif']['rata']);
        $this->assertSame(70.0, $baris['Andi Pratama']['latihan']['rata']);   // (90 + 50) / 2
        $this->assertSame(2, $baris['Andi Pratama']['latihan']['dilatih']);
        $this->assertSame(1, $baris['Andi Pratama']['latihan']['lulus']);
        $this->assertSame(80.0, $baris['Andi Pratama']['ujian'][11]['skor']);
        $this->assertSame(2, $baris['Andi Pratama']['ujian'][11]['percobaan']);
        $this->assertSame(80.0, $baris['Andi Pratama']['ujianRata']);
        $this->assertSame(76.3, $baris['Andi Pratama']['gabungan']);          // (85 + 70 + 70 + 80) / 4 = 76,25

        // Budi: sumatif belum selesai, belum ada TKJ
        $this->assertSame(60.0, $baris['Budi Santoso']['formatif']['rata']);
        $this->assertNull($baris['Budi Santoso']['sumatif']['rata']);
        $this->assertSame('mengerjakan', $baris['Budi Santoso']['kuis'][$s1->id]['status']);
        $this->assertNull($baris['Budi Santoso']['latihan']['rata']);
        $this->assertSame(60.0, $baris['Budi Santoso']['gabungan']);

        // Siswa tanpa nilai sama sekali
        $this->assertNull($baris['Citra Belum']['gabungan']);

        // Ringkasan kelas = rata-rata dari siswa yang punya nilai
        $this->assertSame(72.5, $rekap['stat']['formatif']['rata']);   // (85 + 60) / 2
        $this->assertSame(2, $rekap['stat']['formatif']['siswa']);
        $this->assertSame(70.0, $rekap['stat']['latihan']['rata']);
    }

    public function test_asesmen_berbentuk_file_tidak_ikut_direkap(): void
    {
        $this->siswa('Andi Pratama');
        $this->kuis('Tugas Berkas Saja', 'formatif', 'file');
        $this->kuis('Formatif Bernilai', 'formatif');

        $this->actingAs($this->guru)->get(route('guru.rekap-nilai.index'))
            ->assertOk()
            ->assertSee('Formatif Bernilai')
            ->assertDontSee('Tugas Berkas Saja');
    }

    public function test_essay_yang_belum_dinilai_ditandai_menunggu_dan_tidak_dihitung(): void
    {
        $andi = $this->siswa('Andi Pratama');
        $k = $this->kuis('Sumatif Essay', 'sumatif');
        $this->hasil($k, $andi, null, 'selesai');

        $respons = $this->actingAs($this->guru)->get(route('guru.rekap-nilai.index'))
            ->assertOk()
            ->assertSee('Menunggu nilai');

        $baris = $respons->viewData('rekap')['baris'][0];

        $this->assertSame('menunggu', $baris['kuis'][$k->id]['status']);
        $this->assertNull($baris['sumatif']['rata']);
    }

    public function test_latihan_dari_materi_draft_tidak_dihitung(): void
    {
        $andi = $this->siswa('Andi Pratama');
        $tkj = $this->kurikulumTkj(10, 'Dasar Jaringan', 2);

        DB::table('tkj_materi')->where('id', $tkj['materi'][1])->update(['status' => 'draft']);

        $this->latihan($andi, $tkj['materi'][0], 80);
        $this->latihan($andi, $tkj['materi'][1], 20);

        $baris = $this->actingAs($this->guru)->get(route('guru.rekap-nilai.index'))
            ->viewData('rekap')['baris'][0];

        $this->assertSame(1, $baris['latihan']['dilatih']);
        $this->assertSame(80.0, $baris['latihan']['rata']);
    }

    // =========================================================
    // BATAS DATA ANTAR GURU / KELAS
    // =========================================================

    public function test_guru_hanya_melihat_asesmen_mapel_yang_dia_ampu(): void
    {
        $andi = $this->siswa('Andi Pratama');

        // Guru lain mengampu mapel lain di kelas yang sama
        $guruLain = User::factory()->create(['role' => 'guru']);
        $mapelLain = DB::table('mata_pelajaran')->insertGetId([
            'nama_mapel' => 'Pemrograman Web', 'created_at' => now(), 'updated_at' => now(),
        ]);
        $pengampuLain = $this->buatPengampu($this->kelasId, $guruLain, $mapelLain);

        $milikku = $this->kuis('Formatif Milikku', 'formatif');
        $milikLain = Kuis::create([
            'judul' => 'Formatif Guru Lain', 'jenis' => 'formatif', 'bentuk' => 'soal',
            'kelas_id' => $this->kelasId, 'guru_id' => $guruLain->id,
            'pengampu_id' => $pengampuLain, 'durasi_menit' => 30,
        ]);

        $this->hasil($milikku, $andi, 90);
        $this->hasil($milikLain, $andi, 10);

        $this->actingAs($this->guru)->get(route('guru.rekap-nilai.index'))
            ->assertOk()
            ->assertSee('Formatif Milikku')
            ->assertDontSee('Formatif Guru Lain')
            ->assertDontSee('Pemrograman Web');
    }

    public function test_kelas_milik_guru_lain_tidak_bisa_dibuka_dan_tidak_bisa_diekspor(): void
    {
        $guruLain = User::factory()->create(['role' => 'guru']);
        $kelasLain = $this->buatKelas('XII TKJ 9', $guruLain);
        $mapelId = DB::table('mata_pelajaran')->insertGetId([
            'nama_mapel' => 'Rahasia', 'created_at' => now(), 'updated_at' => now(),
        ]);
        $this->buatPengampu($kelasLain, $guruLain, $mapelId);
        $this->siswa('Siswa Kelas Orang Lain', $kelasLain);

        // ?kelas= milik orang lain: kembali ke kelas guru ini sendiri
        $this->actingAs($this->guru)->get(route('guru.rekap-nilai.index', ['kelas' => $kelasLain]))
            ->assertOk()
            ->assertDontSee('Siswa Kelas Orang Lain')
            ->assertDontSee('XII TKJ 9');

        $this->actingAs($this->guru)->get(route('guru.rekap-nilai.ekspor', ['kelas' => $kelasLain]))
            ->assertNotFound();
    }

    // =========================================================
    // EKSPOR CSV
    // =========================================================

    public function test_ekspor_csv_berisi_semua_kolom_dan_aman_dari_rumus_excel(): void
    {
        $andi = $this->siswa('Andi Pratama');
        $this->siswa('=HYPERLINK("http://jahat.example","klik")');

        $f1 = $this->kuis('Formatif Subnetting', 'formatif');
        $this->hasil($f1, $andi, 82.5);

        $tkj = $this->kurikulumTkj(11, 'Keamanan Jaringan', 1);
        $this->latihan($andi, $tkj['materi'][0], 90);
        $this->ujian($andi, 11, 75);

        $respons = $this->actingAs($this->guru)
            ->get(route('guru.rekap-nilai.ekspor', ['kelas' => $this->kelasId]))
            ->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=UTF-8');

        $this->assertStringContainsString('rekap-nilai-xi-tkj-1-', $respons->headers->get('content-disposition'));

        $isi = $respons->streamedContent();

        // BOM UTF-8 + pemisah titik koma
        $this->assertStringStartsWith("\xEF\xBB\xBF", $isi);

        $baris = array_map(fn ($b) => str_getcsv($b, ';', '"', '\\'), array_values(array_filter(explode("\n", substr($isi, 3)))));

        $judul = array_shift($baris);
        $this->assertContains('Nama', $judul);
        $this->assertContains('Administrasi Sistem Jaringan - Formatif Subnetting (Formatif)', $judul);
        $this->assertContains('TKJ XI - Keamanan Jaringan (rata-rata latihan)', $judul);
        $this->assertContains('Ujian Semester XI', $judul);
        $this->assertContains('Rata-rata Gabungan', $judul);

        $kolom = array_flip($judul);
        $this->assertCount(2, $baris);

        $dataAndi = collect($baris)->first(fn ($b) => $b[$kolom['Nama']] === 'Andi Pratama');

        $this->assertNotNull($dataAndi);
        $this->assertSame('82,5', $dataAndi[$kolom['Administrasi Sistem Jaringan - Formatif Subnetting (Formatif)']]);
        $this->assertSame('90', $dataAndi[$kolom['TKJ XI - Keamanan Jaringan (rata-rata latihan)']]);
        $this->assertSame('75', $dataAndi[$kolom['Ujian Semester XI']]);

        // Nama berawalan "=" tidak boleh dibaca Excel sebagai rumus
        $namaBerbahaya = collect($baris)->map(fn ($b) => $b[$kolom['Nama']])->first(fn ($n) => str_contains($n, 'HYPERLINK'));
        $this->assertStringStartsWith("'=", $namaBerbahaya);
    }
}
