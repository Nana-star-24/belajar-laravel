<?php

namespace Tests\Feature;

use App\Models\Kelas;
use App\Models\ProgresTopologi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TopologiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function guruDenganKelas(): array
    {
        $guru = User::factory()->create(['role' => 'guru']);
        $kelas = Kelas::create(['nama_kelas' => 'TKJ 10-1', 'kode_kelas' => 'ABC123', 'guru_id' => $guru->id]);

        return [$guru, $kelas];
    }

    public function test_siswa_langsung_bisa_membuka_simulasi_tanpa_tugas_dari_guru(): void
    {
        $siswa = User::factory()->create(['role' => 'siswa']);

        $this->actingAs($siswa)
            ->get(route('siswa.simulasi.index'))
            ->assertOk()
            ->assertSee('Simulasi Topologi')
            ->assertSee('Petunjuk')
            ->assertDontSee('Kumpulkan');
    }

    public function test_tamu_tidak_bisa_membuka_atau_mencatat(): void
    {
        $this->get(route('siswa.simulasi.index'))->assertRedirect();
        $this->postJson(route('siswa.simulasi.catat'), ['aksi' => 'buka'])->assertRedirect();
        $this->assertSame(0, ProgresTopologi::count());
    }

    public function test_catat_buka_dan_bangun(): void
    {
        $siswa = User::factory()->create(['role' => 'siswa']);

        $this->actingAs($siswa)->postJson(route('siswa.simulasi.catat'), ['aksi' => 'buka'])->assertOk();
        $this->actingAs($siswa)->postJson(route('siswa.simulasi.catat'), ['aksi' => 'buka'])->assertOk();
        $this->actingAs($siswa)->postJson(route('siswa.simulasi.catat'), [
            'aksi' => 'bangun', 'pc' => 3, 'switch' => 1, 'router' => 0, 'koneksi' => 3,
        ])->assertOk();
        // rekor lama tidak boleh turun
        $this->actingAs($siswa)->postJson(route('siswa.simulasi.catat'), [
            'aksi' => 'bangun', 'pc' => 1, 'switch' => 0, 'router' => 0, 'koneksi' => 1,
        ])->assertOk();

        $p = ProgresTopologi::where('user_id', $siswa->id)->firstOrFail();

        $this->assertSame(2, $p->jumlah_dibuka);
        $this->assertSame(3, $p->pc_maks);
        $this->assertSame(3, $p->koneksi_maks);
        $this->assertSame(1, $p->jumlahTahap()); // baru "membuat topologi"
        $this->assertNotNull($p->terakhir_aktif);
    }

    public function test_catat_ping_berhasil_gagal_dan_tahap(): void
    {
        $siswa = User::factory()->create(['role' => 'siswa']);
        $url = route('siswa.simulasi.catat');

        $this->actingAs($siswa)->postJson($url, ['aksi' => 'ping', 'ok' => true, 'lewat_router' => false, 'pc' => 2, 'switch' => 1, 'router' => 0, 'koneksi' => 2])->assertOk();
        $this->actingAs($siswa)->postJson($url, ['aksi' => 'ping', 'ok' => true, 'lewat_router' => true, 'pc' => 2, 'switch' => 2, 'router' => 1, 'koneksi' => 4])->assertOk();
        $this->actingAs($siswa)->postJson($url, ['aksi' => 'ping', 'ok' => false, 'kode' => 'gateway_kosong'])->assertOk();
        $this->actingAs($siswa)->postJson($url, ['aksi' => 'ping', 'ok' => false, 'kode' => 'gateway_kosong'])->assertOk();
        $this->actingAs($siswa)->postJson($url, ['aksi' => 'ping', 'ok' => false, 'kode' => 'tanpa_rute'])->assertOk();

        $p = ProgresTopologi::where('user_id', $siswa->id)->firstOrFail();

        $this->assertSame(5, $p->total_ping);
        $this->assertSame(2, $p->ping_berhasil);
        $this->assertSame(3, $p->ping_gagal);
        $this->assertSame(1, $p->ping_satu_jaringan_ok);
        $this->assertSame(1, $p->ping_lewat_router_ok);
        $this->assertSame(['gateway_kosong' => 2, 'tanpa_rute' => 1], $p->kesalahan);
        $this->assertSame(3, $p->jumlahTahap());
        $this->assertSame(1, ProgresTopologi::count()); // satu baris per siswa
    }

    public function test_kode_kesalahan_tidak_dikenal_ditolak(): void
    {
        $siswa = User::factory()->create(['role' => 'siswa']);

        $this->actingAs($siswa)
            ->postJson(route('siswa.simulasi.catat'), ['aksi' => 'ping', 'ok' => false, 'kode' => 'sembarang'])
            ->assertStatus(422);
    }

    public function test_guru_melihat_progres_siswa_di_kelasnya_saja(): void
    {
        [$guru, $kelas] = $this->guruDenganKelas();
        [$guruLain, $kelasLain] = [User::factory()->create(['role' => 'guru']), null];
        $kelasLain = Kelas::create(['nama_kelas' => 'TKJ 11-2', 'kode_kelas' => 'XYZ789', 'guru_id' => $guruLain->id]);

        $rajin = User::factory()->create(['role' => 'siswa', 'kelas_id' => $kelas->id, 'name' => 'Siswa Rajin']);
        $belum = User::factory()->create(['role' => 'siswa', 'kelas_id' => $kelas->id, 'name' => 'Siswa Belum']);
        $luar = User::factory()->create(['role' => 'siswa', 'kelas_id' => $kelasLain->id, 'name' => 'Siswa Kelas Lain']);

        ProgresTopologi::create([
            'user_id' => $rajin->id, 'jumlah_dibuka' => 3, 'total_ping' => 4, 'ping_berhasil' => 3, 'ping_gagal' => 1,
            'ping_satu_jaringan_ok' => 2, 'ping_lewat_router_ok' => 1, 'pc_maks' => 2, 'koneksi_maks' => 4,
            'kesalahan' => ['gateway_kosong' => 1], 'terakhir_aktif' => now(),
        ]);
        ProgresTopologi::create(['user_id' => $luar->id, 'jumlah_dibuka' => 1, 'total_ping' => 9]);

        $this->actingAs($guru)
            ->get(route('guru.simulasi.index'))
            ->assertOk()
            ->assertSee('Siswa Rajin')
            ->assertSee('Siswa Belum')
            ->assertDontSee('Siswa Kelas Lain')
            ->assertSee('Default gateway kosong')
            ->assertSee('Tuntas');
    }

    public function test_guru_tanpa_siswa_melihat_pesan_kosong(): void
    {
        [$guru] = $this->guruDenganKelas();

        $this->actingAs($guru)
            ->get(route('guru.simulasi.index'))
            ->assertOk()
            ->assertSee('Belum ada siswa');
    }

    public function test_siswa_tidak_bisa_membuka_halaman_guru(): void
    {
        $siswa = User::factory()->create(['role' => 'siswa']);

        $status = $this->actingAs($siswa)->get(route('guru.simulasi.index'))->getStatusCode();

        $this->assertNotSame(200, $status);
    }
}
