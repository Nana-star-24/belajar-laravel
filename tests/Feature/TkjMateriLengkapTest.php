<?php

namespace Tests\Feature;

use App\Models\TkjMapel;
use App\Models\TkjMateri;
use App\Models\TkjProgress;
use App\Models\TkjSoal;
use App\Models\TkjUjian;
use App\Models\User;
use App\Services\TkjBelajar;
use App\Services\TkjGame;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TkjMateriLengkapTest extends TestCase
{
    use RefreshDatabase;

    private function buatMateri(int $tingkat = 10, int $jumlahSoal = 3, string $judul = 'Materi A', ?TkjMapel $mapel = null): TkjMateri
    {
        $mapel ??= TkjMapel::create(['tingkat' => $tingkat, 'nama' => 'Dasar Jaringan', 'urutan' => 1]);
        $materi = TkjMateri::create([
            'tkj_mapel_id' => $mapel->id, 'judul' => $judul, 'konten' => "Paragraf pembuka.\n\n## Bagian satu\n\nIsi.",
            'urutan' => 1, 'status' => 'publish',
        ]);

        for ($i = 1; $i <= $jumlahSoal; $i++) {
            TkjSoal::create([
                'tkj_materi_id' => $materi->id, 'pertanyaan' => "Soal $i $judul?",
                'opsi' => ['Benar', 'Salah 1', 'Salah 2', 'Salah 3'], 'jawaban_benar' => 0, 'urutan' => $i,
            ]);
        }

        return $materi;
    }

    public function test_parser_mengenali_semua_jenis_blok(): void
    {
        $konten = <<<'TXT'
Paragraf pembuka yang cukup panjang untuk jadi teks biasa dan bukan subjudul sama sekali ya.

## Judul Bagian

### Judul Kecil

[gambar: topologi-star.svg | Topologi star]

[video: https://youtu.be/abcdefghijk | Penjelasan topologi]

Tips: Selalu cek kabel dulu.

- satu
- dua

1. langkah a
2. langkah b

| Perangkat | Fungsi |
|---|---|
| Router | Antar jaringan |
| Switch | Dalam jaringan |

```cisco
enable
configure terminal
```

Penutup.
TXT;

        $hasil = TkjBelajar::pecahKonten($konten);
        $tipe = array_column($hasil['isi'], 'tipe');

        $this->assertSame(['p', 'h', 'h3', 'gambar', 'video', 'info', 'ul', 'ol', 'tabel', 'kode', 'p'], $tipe);
        $this->assertSame('Judul Bagian', $hasil['bagian'][0]['judul']);
        $this->assertStringEndsWith('/images/tkj/topologi-star.svg', $hasil['isi'][3]['src']);
        $this->assertSame('https://www.youtube.com/embed/abcdefghijk', $hasil['isi'][4]['embed']);
        $this->assertSame('tips', $hasil['isi'][5]['jenis']);
        $this->assertSame(['Perangkat', 'Fungsi'], $hasil['isi'][8]['kepala']);
        $this->assertCount(2, $hasil['isi'][8]['baris']);
        $this->assertSame("enable\nconfigure terminal", $hasil['isi'][9]['teks']);
    }

    public function test_parser_menolak_alamat_gambar_berbahaya_dan_tetap_mendukung_teks_lama(): void
    {
        $hasil = TkjBelajar::pecahKonten("Pembuka.\n\n[gambar: javascript:alert(1) | x]\n\n[gambar: ../rahasia.png]\n\nSubjudul Lama\n\nIsi lama.");

        $this->assertSame(['p', 'h', 'p'], array_column($hasil['isi'], 'tipe'));
        $this->assertSame('Subjudul Lama', $hasil['bagian'][0]['judul']);
    }

    public function test_halaman_materi_menampilkan_gambar_dan_kotak_tips(): void
    {
        $siswa = User::factory()->create(['role' => 'siswa']);
        $materi = $this->buatMateri();
        $materi->update(['konten' => "Pembuka materi ini.\n\n[gambar: osi.svg | Tujuh lapisan OSI]\n\nTips: Hafalkan dengan singkatan."]);

        $this->actingAs($siswa)->get(route('siswa.tkj.materi', $materi))
            ->assertOk()
            ->assertSee('Tujuh lapisan OSI')
            ->assertSee('images/tkj/osi.svg', false)
            ->assertSee('Hafalkan dengan singkatan.');
    }

    public function test_ujian_terkunci_sebelum_semua_materi_selesai(): void
    {
        $siswa = User::factory()->create(['role' => 'siswa']);
        $this->buatMateri();

        $this->actingAs($siswa)->get(route('siswa.tkj.ujian', 10))
            ->assertRedirect(route('siswa.tkj.index', ['tingkat' => 10]));
    }

    public function test_ujian_terbuka_dinilai_dan_memberi_xp_sekali(): void
    {
        $siswa = User::factory()->create(['role' => 'siswa']);
        $mapel = TkjMapel::create(['tingkat' => 10, 'nama' => 'Dasar Jaringan', 'urutan' => 1]);
        $m1 = $this->buatMateri(10, 3, 'Materi A', $mapel);
        $m2 = $this->buatMateri(10, 3, 'Materi B', $mapel);

        foreach ([$m1, $m2] as $m) {
            TkjProgress::create(['user_id' => $siswa->id, 'tkj_materi_id' => $m->id, 'selesai' => true, 'tanggal_selesai' => now()]);
        }

        $this->actingAs($siswa)->get(route('siswa.tkj.ujian', 10))->assertOk()->assertSee('Ujian Kelas X');

        $semua = TkjSoal::all();
        $kirim = fn (array $jawaban) => $this->actingAs($siswa)->post(route('siswa.tkj.ujian.kirim', 10), [
            'soal_ids' => $semua->pluck('id')->all(),
            'jawaban' => $jawaban,
        ]);

        // Semua benar
        $kirim($semua->mapWithKeys(fn ($s) => [$s->id => 0])->all())->assertRedirect();
        $ujian = TkjUjian::first();
        $this->assertSame(100, $ujian->skor);
        $this->assertTrue($ujian->lulus);
        $this->assertSame(TkjGame::XP_UJIAN + TkjGame::XP_UJIAN_UNGGUL, $ujian->xp_didapat);

        // Ulang: XP tidak bertambah lagi
        $kirim($semua->mapWithKeys(fn ($s) => [$s->id => 0])->all());
        $this->assertSame(0, TkjUjian::orderByDesc('id')->first()->xp_didapat);

        // Halaman hasil memuat rekap per materi
        $this->actingAs($siswa)->get(route('siswa.tkj.ujian.hasil', $ujian))
            ->assertOk()->assertSee('Hasil per materi')->assertSee('Materi A');
    }

    public function test_ujian_menolak_soal_dari_tingkat_lain_dan_hasil_milik_orang_lain(): void
    {
        $siswa = User::factory()->create(['role' => 'siswa']);
        $lain = User::factory()->create(['role' => 'siswa']);
        $x = $this->buatMateri(10, 3, 'Materi X');
        $xi = $this->buatMateri(11, 3, 'Materi XI');
        TkjProgress::create(['user_id' => $siswa->id, 'tkj_materi_id' => $x->id, 'selesai' => true, 'tanggal_selesai' => now()]);

        $this->actingAs($siswa)->post(route('siswa.tkj.ujian.kirim', 10), [
            'soal_ids' => $xi->soal->pluck('id')->all(),
            'jawaban' => [],
        ])->assertRedirect(route('siswa.tkj.ujian', 10));
        $this->assertSame(0, TkjUjian::count());

        $ujian = TkjUjian::create([
            'user_id' => $siswa->id, 'tingkat' => 10, 'skor' => 50, 'benar' => 1, 'total' => 2,
            'lulus' => false, 'xp_didapat' => 0, 'soal_ids' => [], 'jawaban' => [],
        ]);
        $this->actingAs($lain)->get(route('siswa.tkj.ujian.hasil', $ujian))->assertForbidden();
    }

    public function test_latihan_menampilkan_pilihan_dalam_urutan_tetap_dan_dinilai_benar(): void
    {
        $siswa = User::factory()->create(['role' => 'siswa']);
        $materi = $this->buatMateri(10, 4);

        // Huruf A-D di halaman mengerjakan harus sama dengan di pembahasan: urutan pilihan tidak boleh berubah
        $this->actingAs($siswa)->get(route('siswa.tkj.latihan', $materi))
            ->assertOk()
            ->assertSeeInOrder(['>A<', 'Benar', '>B<', 'Salah 1', '>C<', 'Salah 2', '>D<', 'Salah 3'], false);

        $this->actingAs($siswa)->post(route('siswa.tkj.latihan.kirim', $materi), [
            'jawaban' => $materi->soal->mapWithKeys(fn ($s) => [$s->id => 0])->all(),
        ]);

        $this->assertSame(100, $materi->latihan()->first()->skor);
    }

    public function test_index_menampilkan_kartu_ujian_terkunci_dan_halaman_tidak_error(): void
    {
        $siswa = User::factory()->create(['role' => 'siswa']);
        $this->buatMateri();

        $this->actingAs($siswa)->get(route('siswa.tkj.index', ['tingkat' => 10]))
            ->assertOk()->assertSee('Ujian Kelas X')->assertSee('Belum terbuka');
    }

    public function test_seeder_isi_lengkap_memperbarui_materi_tanpa_mengubah_soal_dan_semua_gambar_ada(): void
    {
        $this->seed(\Database\Seeders\TkjKurikulumSeeder::class);
        $this->seed(\Database\Seeders\TkjSoalSeeder::class);
        $soalSebelum = TkjSoal::count();

        $this->seed(\Database\Seeders\TkjIsiLengkapSeeder::class);

        $this->assertSame($soalSebelum, TkjSoal::count(), 'Soal latihan tidak boleh berubah.');

        $materi = TkjMateri::where('judul', 'Topologi Jaringan')->firstOrFail();
        $this->assertGreaterThan(2500, mb_strlen($materi->konten));

        // Semua materi hasil seeder: bisa diurai, punya gambar, dan file gambarnya benar-benar ada
        foreach (glob(database_path('seeders/tkj_isi/*/*.php')) as $path) {
            $data = require $path;
            $hasil = TkjBelajar::pecahKonten($data['konten']);
            $gambar = array_values(array_filter($hasil['isi'], fn ($b) => $b['tipe'] === 'gambar'));

            $this->assertNotEmpty($gambar, $data['judul'] . ' belum punya gambar.');
            $this->assertGreaterThanOrEqual(3, count($hasil['bagian']), $data['judul']);

            foreach ($gambar as $g) {
                $file = public_path('images/tkj/' . basename($g['src']));
                $this->assertFileExists($file, $data['judul'] . ' merujuk gambar yang tidak ada.');
                $this->assertNotFalse(simplexml_load_file($file), basename($file) . ' bukan SVG yang valid.');
            }
        }
    }

    public function test_seeder_soal_lengkap_membuat_tepat_10_soal_per_materi_dan_aman_diulang(): void
    {
        $this->seed(\Database\Seeders\TkjKurikulumSeeder::class);
        $this->seed(\Database\Seeders\TkjSoalSeeder::class);
        $this->seed(\Database\Seeders\TkjSoalLengkapSeeder::class);

        $materi = TkjMateri::with('soal')->get();
        $this->assertCount(14, $materi->filter(fn ($m) => $m->soal->isNotEmpty()));

        foreach ($materi->filter(fn ($m) => $m->soal->isNotEmpty()) as $m) {
            $this->assertSame(10, $m->soal->count(), $m->judul . ' harus punya tepat 10 soal.');
            $this->assertSame($m->soal->count(), $m->soal->pluck('pertanyaan')->unique()->count(), $m->judul . ' punya soal ganda.');

            foreach ($m->soal as $s) {
                $this->assertCount(4, $s->opsi, $m->judul . ': ' . $s->pertanyaan);
                $this->assertContains($s->jawaban_benar, [0, 1, 2, 3]);
                $this->assertSame(4, count(array_unique($s->opsi)), 'Pilihan kembar: ' . $s->pertanyaan);
                $this->assertNotEmpty($s->penjelasan);
            }
        }

        // Jalankan lagi: jumlahnya tidak boleh bertambah
        $this->seed(\Database\Seeders\TkjSoalLengkapSeeder::class);
        $this->assertSame(140, TkjSoal::count());
    }
}