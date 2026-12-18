<?php

namespace Tests\Feature;

use App\Models\HasilKuis;
use App\Models\Kuis;
use App\Models\KuisLampiran;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AsesmenFileTest extends TestCase
{
    use RefreshDatabase;

    private User $guru;
    private User $siswa;
    private int $pengampuId;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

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
    }

    private function kirimFile(array $override = [])
    {
        return $this->actingAs($this->guru)->post(route('guru.kuis.store-file'), array_replace([
            'judul' => 'Lembar Soal Bab 1',
            'pengampu_id' => $this->pengampuId,
            'jenis' => 'sumatif',
            'lampiran' => [UploadedFile::fake()->create('soal.pdf', 100, 'application/pdf')],
        ], $override));
    }

    private function payloadSoal(array $override = []): array
    {
        return array_replace([
            'judul' => 'Asesmen Jaringan',
            'pengampu_id' => $this->pengampuId,
            'jenis' => 'formatif',
            'durasi_menit' => 30,
            'soal' => [0 => [
                'tipe' => 'benar_salah', 'skor' => 5, 'pertanyaan' => 'IP address bersifat unik.',
                'jawaban_benar' => 'Benar',
            ]],
        ], $override);
    }

    public function test_guru_bisa_kirim_file_saja_tanpa_soal(): void
    {
        $this->kirimFile()->assertSessionHasNoErrors()->assertRedirect();

        $kuis = Kuis::firstOrFail();
        $this->assertSame('file', $kuis->bentuk);
        $this->assertTrue($kuis->isFile());
        $this->assertSame('sumatif', $kuis->jenis);
        $this->assertCount(0, $kuis->soal);
        $this->assertCount(1, $kuis->lampiran);
        Storage::disk('public')->assertExists($kuis->lampiran->first()->path);
    }

    public function test_kirim_file_tanpa_file_ditolak(): void
    {
        $this->kirimFile(['lampiran' => []])->assertSessionHasErrors('lampiran');
        $this->assertSame(0, Kuis::count());
    }

    public function test_kirim_file_dengan_tipe_tidak_didukung_ditolak(): void
    {
        $this->kirimFile(['lampiran' => [UploadedFile::fake()->create('virus.exe', 10)]])
            ->assertSessionHasErrors('lampiran.0');
        $this->assertSame(0, Kuis::count());
    }

    public function test_membuat_soal_tidak_lagi_menerima_file(): void
    {
        $payload = $this->payloadSoal(['lampiran' => [UploadedFile::fake()->create('soal.pdf', 10, 'application/pdf')]]);

        $this->actingAs($this->guru)->post(route('guru.kuis.store'), $payload)
            ->assertSessionHasNoErrors();

        $kuis = Kuis::firstOrFail();
        $this->assertSame('soal', $kuis->bentuk);
        $this->assertCount(1, $kuis->soal);
        $this->assertSame(0, KuisLampiran::count());
    }

    public function test_file_tidak_bisa_ditambahkan_ke_asesmen_berisi_soal(): void
    {
        $this->actingAs($this->guru)->post(route('guru.kuis.store'), $this->payloadSoal());
        $kuis = Kuis::firstOrFail();

        $this->actingAs($this->guru)
            ->post(route('guru.kuis.lampiran.store', $kuis), ['lampiran' => [UploadedFile::fake()->create('x.pdf', 10, 'application/pdf')]])
            ->assertStatus(422);

        $this->assertSame(0, KuisLampiran::count());
    }

    public function test_file_bisa_ditambahkan_ke_asesmen_file(): void
    {
        $this->kirimFile();
        $kuis = Kuis::firstOrFail();

        $this->actingAs($this->guru)
            ->post(route('guru.kuis.lampiran.store', $kuis), ['lampiran' => [UploadedFile::fake()->create('lagi.pdf', 10, 'application/pdf')]])
            ->assertSessionHasNoErrors();

        $this->assertSame(2, $kuis->lampiran()->count());
    }

    public function test_siswa_tidak_bisa_mengerjakan_asesmen_file_dan_tidak_dibuat_hasil(): void
    {
        $this->kirimFile();
        $kuis = Kuis::firstOrFail();

        $this->actingAs($this->siswa)->get(route('siswa.kuis.mulai', $kuis))
            ->assertRedirect(route('siswa.mapel.show', [$this->pengampuId, 'tab' => 'sumatif']));

        $this->actingAs($this->siswa)->post(route('siswa.kuis.submit', $kuis))
            ->assertRedirect(route('siswa.mapel.show', [$this->pengampuId, 'tab' => 'sumatif']));

        $this->assertSame(0, HasilKuis::count());
    }

    public function test_siswa_melihat_dan_mengunduh_file_asesmen(): void
    {
        $this->kirimFile();
        $kuis = Kuis::firstOrFail();

        $this->actingAs($this->siswa)->get(route('siswa.mapel.show', [$this->pengampuId, 'tab' => 'sumatif']))
            ->assertOk()
            ->assertSee('Lembar Soal Bab 1')
            ->assertSee('soal.pdf')
            ->assertDontSee('Mulai kerjakan');

        $this->actingAs($this->siswa)
            ->get(route('siswa.kuis.lampiran.unduh', $kuis->lampiran->first()))
            ->assertOk();
    }

    public function test_guru_melihat_form_terpisah_dan_tab_kelas(): void
    {
        $this->actingAs($this->guru)->get(route('guru.kuis.create', ['pengampu' => $this->pengampuId]))
            ->assertOk()->assertDontSee('input-lampiran', false);

        $this->actingAs($this->guru)->get(route('guru.kuis.create-file', ['pengampu' => $this->pengampuId]))
            ->assertOk()->assertSee('input-lampiran', false);

        $this->kirimFile();

        $this->actingAs($this->guru)->get(route('guru.kelas.show', [$this->pengampuId, 'tab' => 'sumatif']))
            ->assertOk()->assertSee('Buat Soal')->assertSee('Kirim File')->assertSee('Lembar Soal Bab 1');
    }

    public function test_dashboard_siswa_tidak_menampilkan_asesmen_file_sebagai_tugas(): void
    {
        $this->kirimFile();

        $this->actingAs($this->siswa)->get(route('siswa.dashboard'))
            ->assertOk()->assertDontSee('Lembar Soal Bab 1');
    }
}
