<?php

namespace Tests\Feature;

use App\Models\Kuis;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class RekapKuisTest extends TestCase
{
    use RefreshDatabase;

    private User $guru;
    private int $kelasId;
    private Kuis $kuis;

    protected function setUp(): void
    {
        parent::setUp();

        $this->guru = User::factory()->create(['role' => 'guru']);

        $this->kelasId = DB::table('kelas')->insertGetId([
            'nama_kelas' => 'TKJ 10-1', 'kode_kelas' => 'ABC123', 'guru_id' => $this->guru->id,
            'tahun_ajaran' => 2026, 'semester' => 'Ganjil',
            'created_at' => now(), 'updated_at' => now(),
        ]);

        $this->kuis = Kuis::create([
            'judul' => 'Dasar Jaringan Mikrotik', 'jenis' => 'formatif', 'bentuk' => 'soal',
            'kelas_id' => $this->kelasId, 'guru_id' => $this->guru->id, 'durasi_menit' => 30,
        ]);
    }

    private function siswa(string $nama): User
    {
        return User::factory()->create(['role' => 'siswa', 'kelas_id' => $this->kelasId, 'name' => $nama]);
    }

    private function hasil(User $siswa, float $nilai, string $status = 'selesai'): void
    {
        DB::table('hasil_kuis')->insert([
            'kuis_id' => $this->kuis->id, 'user_id' => $siswa->id, 'nilai' => $nilai,
            'skor_total' => $nilai, 'skor_maks' => 100,
            'waktu_mulai' => now()->subMinutes(20), 'waktu_selesai' => $status === 'selesai' ? now() : null,
            'status' => $status, 'created_at' => now(), 'updated_at' => now(),
        ]);
    }

    public function test_rekap_kosong_menampilkan_keadaan_kosong_dan_total_siswa(): void
    {
        $this->siswa('Andi Pratama');
        $this->siswa('Budi Santoso');

        $this->actingAs($this->guru)->get(route('guru.kuis.rekap', $this->kuis))
            ->assertOk()
            ->assertSee('Belum ada siswa yang mengerjakan')
            ->assertSee('Belum Mengerjakan')
            ->assertSee('Andi Pratama')
            ->assertSee('Budi Santoso');
    }

    public function test_rekap_menampilkan_statistik_peringkat_dan_yang_belum_mengerjakan(): void
    {
        $juara = $this->siswa('Citra Juara');
        $tengah = $this->siswa('Dewi Tengah');
        $bawah = $this->siswa('Eko Bawah');
        $proses = $this->siswa('Fajar Proses');
        $this->siswa('Gita Belum');

        $this->hasil($juara, 95);
        $this->hasil($tengah, 80);
        $this->hasil($bawah, 40);
        $this->hasil($proses, 0, 'berlangsung');

        $this->actingAs($this->guru)->get(route('guru.kuis.rekap', $this->kuis))
            ->assertOk()
            ->assertSee('Dasar Jaringan Mikrotik')
            ->assertSee('Citra Juara')
            ->assertSee('🥇')
            ->assertSee('Sebaran Nilai')
            ->assertSee('71.67', false) // dibulatkan oleh $fmt -> 71,67 tampil sebagai 71.67
            ->assertSee('Sedang mengerjakan')
            ->assertSee('Gita Belum')
            ->assertDontSee('Tidak ada siswa yang cocok dengan pencarian.0');
    }
}
