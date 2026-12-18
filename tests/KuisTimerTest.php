<?php

namespace Tests\Feature;

use App\Models\HasilKuis;
use App\Models\Kuis;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class KuisTimerTest extends TestCase
{
    use RefreshDatabase;

    private User $guru;
    private User $siswa;
    private int $pengampuId;

    protected function setUp(): void
    {
        parent::setUp();

        $this->guru = User::factory()->create(['role' => 'guru']);

        $kelasId = DB::table('kelas')->insertGetId([
            'nama_kelas' => 'TKJ 10-1', 'kode_kelas' => 'ABC123', 'guru_id' => $this->guru->id,
            'tahun_ajaran' => 2026, 'semester' => 'Ganjil',
            'created_at' => now(), 'updated_at' => now(),
        ]);

        $this->siswa = User::factory()->create(['role' => 'siswa', 'kelas_id' => $kelasId]);

        $mapelId = DB::table('mata_pelajaran')->insertGetId([
            'nama_mapel' => 'Jaringan', 'created_at' => now(), 'updated_at' => now(),
        ]);

        $this->pengampuId = DB::table('pengampu')->insertGetId([
            'kelas_id' => $kelasId, 'guru_id' => $this->guru->id, 'mapel_id' => $mapelId,
            'created_at' => now(), 'updated_at' => now(),
        ]);

        $this->freezeTime();
    }

    private function buatKuis(int $durasi = 30): Kuis
    {
        $this->actingAs($this->guru)->post(route('guru.kuis.store'), [
            'judul' => 'Asesmen Jaringan',
            'pengampu_id' => $this->pengampuId,
            'jenis' => 'sumatif',
            'durasi_menit' => $durasi,
            'soal' => [
                0 => [
                    'tipe' => 'pilgan', 'skor' => 10, 'pertanyaan' => 'Perangkat penghubung jaringan?',
                    'opsi' => ['A' => 'Router', 'B' => 'Mouse', 'C' => 'Printer', 'D' => 'Monitor'],
                    'jawaban_benar' => 'A',
                ],
                1 => [
                    'tipe' => 'benar_salah', 'skor' => 10, 'pertanyaan' => 'IP address bersifat unik.',
                    'jawaban_benar' => 'Benar',
                ],
            ],
        ])->assertSessionHasNoErrors();

        return Kuis::firstOrFail();
    }

    private function mulai(Kuis $kuis)
    {
        return $this->actingAs($this->siswa)->get(route('siswa.kuis.mulai', ['kuis' => $kuis, 'mulai' => 1]));
    }

    private function jawabBenar(Kuis $kuis): array
    {
        [$pg, $bs] = $kuis->soal->all();

        return ['jawaban' => [$pg->id => 'A', $bs->id => 'Benar']];
    }

    public function test_membuka_kuis_pertama_kali_menampilkan_info_dan_belum_memulai_waktu(): void
    {
        $kuis = $this->buatKuis(45);

        $this->actingAs($this->siswa)->get(route('siswa.kuis.mulai', $kuis))
            ->assertOk()
            ->assertSee('Mulai sekarang')
            ->assertSee('45');

        $this->assertSame(0, HasilKuis::count());
    }

    public function test_mulai_sekarang_membuat_hasil_dan_menampilkan_timer_sesuai_durasi(): void
    {
        $kuis = $this->buatKuis(30);

        $this->mulai($kuis)->assertOk()->assertSee('timer-pill')->assertSee('var sisaAwal = 1800;', false);

        $this->assertSame(1, HasilKuis::where('status', 'berlangsung')->count());
    }

    public function test_refresh_tidak_mengulang_waktu(): void
    {
        $kuis = $this->buatKuis(30);
        $this->mulai($kuis);

        $this->travel(10)->minutes();

        // buka lagi tanpa ?mulai=1 (seperti refresh / kembali dari halaman lain): langsung lanjut, sisa 20 menit
        $this->actingAs($this->siswa)->get(route('siswa.kuis.mulai', $kuis))
            ->assertOk()->assertSee('var sisaAwal = 1200;', false);
    }

    public function test_kumpul_sebelum_waktu_habis_memakai_notifikasi_biasa(): void
    {
        $kuis = $this->buatKuis(30);
        $this->mulai($kuis);
        $this->travel(10)->minutes();

        $this->actingAs($this->siswa)->post(route('siswa.kuis.submit', $kuis), $this->jawabBenar($kuis))
            ->assertRedirect(route('siswa.kuis.hasil', $kuis))
            ->assertSessionHas('notif_jawaban.tipe', 'kirim');

        $this->assertEqualsWithDelta(100.0, (float) HasilKuis::firstOrFail()->nilai, 0.01);
    }

    public function test_kumpul_otomatis_saat_waktu_habis_tetap_dinilai(): void
    {
        $kuis = $this->buatKuis(30);
        $this->mulai($kuis);
        $this->travel(30)->minutes();
        $this->travel(5)->seconds(); // auto-submit browser tiba sesaat setelah batas

        $this->actingAs($this->siswa)->post(route('siswa.kuis.submit', $kuis), $this->jawabBenar($kuis))
            ->assertRedirect(route('siswa.kuis.hasil', $kuis))
            ->assertSessionHas('notif_jawaban.tipe', 'waktu');

        $hasil = HasilKuis::firstOrFail();
        $this->assertSame('selesai', $hasil->status);
        $this->assertEqualsWithDelta(100.0, (float) $hasil->nilai, 0.01);
    }

    public function test_jawaban_yang_masuk_jauh_setelah_waktu_habis_tidak_dinilai(): void
    {
        $kuis = $this->buatKuis(30);
        $this->mulai($kuis);
        $this->travel(30)->minutes();
        $this->travel(121)->seconds(); // lewat toleransi 120 detik

        $this->actingAs($this->siswa)->post(route('siswa.kuis.submit', $kuis), $this->jawabBenar($kuis))
            ->assertSessionHas('notif_jawaban.tipe', 'waktu');

        $hasil = HasilKuis::firstOrFail();
        $this->assertSame('selesai', $hasil->status);
        $this->assertEqualsWithDelta(0.0, (float) $hasil->nilai, 0.01);
    }

    public function test_siswa_kembali_setelah_waktu_lewat_jauh_dikumpulkan_otomatis_tanpa_jawaban(): void
    {
        $kuis = $this->buatKuis(30);
        $this->mulai($kuis);
        $this->travel(45)->minutes();

        $this->actingAs($this->siswa)->get(route('siswa.kuis.mulai', $kuis))
            ->assertRedirect(route('siswa.kuis.hasil', $kuis))
            ->assertSessionHas('notif_jawaban.tipe', 'waktu');

        $hasil = HasilKuis::firstOrFail();
        $this->assertSame('selesai', $hasil->status);
        $this->assertEqualsWithDelta(0.0, (float) $hasil->nilai, 0.01);
    }

    public function test_kartu_waktu_habis_tampil_di_halaman_hasil(): void
    {
        $kuis = $this->buatKuis(30);
        $this->mulai($kuis);
        $this->travel(31)->minutes();

        $this->actingAs($this->siswa)->followingRedirects()
            ->post(route('siswa.kuis.submit', $kuis), $this->jawabBenar($kuis))
            ->assertOk()
            ->assertSee('Waktu habis')
            ->assertSee('dikumpulkan otomatis');
    }
}
