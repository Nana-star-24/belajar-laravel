<?php

namespace Tests\Feature;

use App\Http\Controllers\PerakitanPcController;
use App\Models\ProgresPerakitanPc;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PerakitanGuruKartuTest extends TestCase
{
    use RefreshDatabase;

    private function siapkan(bool $denganProgres = true): User
    {
        $guru = User::factory()->create(['role' => 'guru']);

        $kelasId = DB::table('kelas')->insertGetId([
            'nama_kelas' => 'X TJKT 2', 'kode_kelas' => 'XYZ789', 'guru_id' => $guru->id,
            'tahun_ajaran' => 2026, 'semester' => 'Ganjil', 'created_at' => now(), 'updated_at' => now(),
        ]);
        $mapelId = DB::table('mata_pelajaran')->insertGetId(['nama_mapel' => 'Jaringan', 'created_at' => now(), 'updated_at' => now()]);
        DB::table('pengampu')->insert(['kelas_id' => $kelasId, 'guru_id' => $guru->id, 'mapel_id' => $mapelId, 'created_at' => now(), 'updated_at' => now()]);

        $lala = User::factory()->create(['role' => 'siswa', 'name' => 'Lala', 'kelas_id' => $kelasId]);
        User::factory()->create(['role' => 'siswa', 'name' => 'Budi', 'kelas_id' => $kelasId]);

        $kode = array_keys(PerakitanPcController::PENYEBAB);
        if ($denganProgres) ProgresPerakitanPc::create([
            'user_id' => $lala->id, 'jumlah_dibuka' => 1, 'total_cek' => 1, 'cek_berhasil' => 0, 'cek_gagal' => 1,
            'kesalahan' => [$kode[0] => 1, $kode[1] => 1], 'terakhir_aktif' => now(),
        ]);

        return $guru;
    }

    public function test_kartu_siswa_tertutup_dan_berisi_detail_yang_bisa_dibuka(): void
    {
        $guru = $this->siapkan();

        $res = $this->actingAs($guru)->get(route('guru.perakitan.index'))->assertOk();

        // 2 siswa -> 2 kartu, semuanya tertutup saat halaman dibuka
        $this->assertSame(2, substr_count($res->getContent(), 'data-buka="false"'));
        $this->assertSame(2, substr_count($res->getContent(), 'class="pp-toggle'));
        $this->assertSame(2, substr_count($res->getContent(), 'aria-controls="pp-detail-'));
        // di markup kartu tidak ada yang sudah terbuka (data-buka="true" di CSS tidak dihitung)
        $this->assertSame(0, preg_match_all('/<div data-s="[^"]*"[^>]*data-buka="true"/s', $res->getContent()));

        // tombol dan panel detail saling terhubung
        $res->assertSee('class="pp-detail"', false)
            ->assertSee('aria-controls="pp-detail-', false)
            ->assertSee('Klik kartu siswa untuk melihat progres dan pembahasannya.')
            ->assertSee('Mencoba merakit')   // isi detail tetap ada di halaman (hanya disembunyikan CSS)
            ->assertSee('Sering salah');

    }

    public function test_kesalahan_paling_sering_tampil_ringkas_dan_bisa_digeser(): void
    {
        $guru = $this->siapkan();
        $kode = array_keys(PerakitanPcController::PENYEBAB);

        $this->actingAs($guru)->get(route('guru.perakitan.index'))
            ->assertOk()
            ->assertSee('Kesalahan paling sering')
            ->assertSee('class="pp-geser', false)
            ->assertSee('Geser ke samping untuk melihat kesalahan lainnya')
            // kartu memakai judul singkat + penjelasan, seperti halaman crimping
            ->assertSee('Gelang antistatik')
            ->assertSee('Lupa memakai gelang antistatik (ESD) sebelum menyentuh komponen.')
            ->assertSee('Ukuran motherboard');
    }

    public function test_semua_jenis_kesalahan_yang_terjadi_tampil_sebagai_kartu(): void
    {
        $guru = $this->siapkan(false);
        $lala = User::where('name', 'Lala')->firstOrFail();

        // 6 jenis kesalahan dari percobaan siswa
        ProgresPerakitanPc::create([
            'user_id' => $lala->id, 'jumlah_dibuka' => 1, 'total_cek' => 6, 'cek_berhasil' => 0, 'cek_gagal' => 6,
            'kesalahan' => ['gelang' => 10, 'form' => 8, 'cpu_socket' => 6, 'cooler_socket' => 4, 'ram_tipe' => 2, 'ram_kapasitas' => 1],
            'terakhir_aktif' => now(),
        ]);

        $res = $this->actingAs($guru)->get(route('guru.perakitan.index'))->assertOk();

        $judul = ['Gelang antistatik', 'Ukuran motherboard', 'Socket CPU', 'Pendingin CPU', 'Tipe RAM', 'Kapasitas RAM'];
        foreach ($judul as $j) {
            $res->assertSee($j);
        }

        // jumlah kartu = jumlah jenis kesalahan (6), urutan dari yang paling sering
        $isi = $res->getContent();
        $this->assertSame(6, substr_count($isi, 'snap-start shrink-0'));
        $posisi = array_map(fn ($j) => strpos($isi, $j), $judul);
        $urut = $posisi;
        sort($urut);
        $this->assertSame($urut, $posisi);
    }

    public function test_kode_kesalahan_yang_tidak_dikenal_tetap_tampil_tanpa_error(): void
    {
        $guru = $this->siapkan(false);
        $lala = User::where('name', 'Lala')->firstOrFail();

        ProgresPerakitanPc::create([
            'user_id' => $lala->id, 'jumlah_dibuka' => 1, 'total_cek' => 1, 'cek_berhasil' => 0, 'cek_gagal' => 1,
            'kesalahan' => ['kode_baru_xyz' => 3], 'terakhir_aktif' => now(),
        ]);

        $this->actingAs($guru)->get(route('guru.perakitan.index'))
            ->assertOk()
            ->assertSee('kode_baru_xyz');
    }

    public function test_tanpa_kesalahan_menampilkan_keadaan_kosong(): void
    {
        $guru = $this->siapkan(false);

        $this->actingAs($guru)->get(route('guru.perakitan.index'))
            ->assertOk()
            ->assertSee('Belum ada rakitan yang gagal.')
            ->assertDontSee('class="pp-geser', false)
            ->assertDontSee('Geser ke samping');
    }
}
