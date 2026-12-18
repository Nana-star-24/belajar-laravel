<?php

namespace Tests\Feature;

use App\Models\BankSoal;
use App\Models\HasilKuis;
use App\Models\Kuis;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class KuisPenilaianOtomatisTest extends TestCase
{
    use RefreshDatabase;

    private User $guru;
    private User $siswa;
    private int $pengampuId;
    private int $kelasId;

    protected function setUp(): void
    {
        parent::setUp();

        $this->guru = User::factory()->create(['role' => 'guru']);

        $this->kelasId = DB::table('kelas')->insertGetId([
            'nama_kelas' => 'TKJ 10-1', 'kode_kelas' => 'ABC123', 'guru_id' => $this->guru->id,
            'tahun_ajaran' => 2026, 'semester' => 'Ganjil',
            'created_at' => now(), 'updated_at' => now(),
        ]);

        $this->siswa = User::factory()->create(['role' => 'siswa', 'kelas_id' => $this->kelasId]);

        $mapelId = DB::table('mata_pelajaran')->insertGetId([
            'nama_mapel' => 'Jaringan', 'created_at' => now(), 'updated_at' => now(),
        ]);

        $this->pengampuId = DB::table('pengampu')->insertGetId([
            'kelas_id' => $this->kelasId, 'guru_id' => $this->guru->id, 'mapel_id' => $mapelId,
            'created_at' => now(), 'updated_at' => now(),
        ]);
    }

    private function payloadCampur(array $override = []): array
    {
        return array_replace_recursive([
            'judul' => 'Asesmen Jaringan',
            'pengampu_id' => $this->pengampuId,
            'jenis' => 'sumatif',
            'durasi_menit' => 30,
            'soal' => [
                0 => [
                    'tipe' => 'pilgan', 'skor' => 10, 'pertanyaan' => 'Perangkat penghubung jaringan?',
                    'opsi' => ['A' => 'Router', 'B' => 'Mouse', 'C' => 'Printer', 'D' => 'Monitor'],
                    'jawaban_benar' => 'A',
                ],
                1 => [
                    'tipe' => 'benar_salah', 'skor' => 5, 'pertanyaan' => 'IP address bersifat unik.',
                    'jawaban_benar' => 'Benar',
                ],
                2 => [
                    'tipe' => 'essay', 'skor' => 20, 'pertanyaan' => 'Jelaskan fungsi router.',
                    'kunci_jawaban' => 'Router meneruskan paket data antar jaringan berdasarkan alamat IP.',
                    'kata_kunci' => 'router, alamat ip, gateway/gerbang',
                ],
            ],
        ], $override);
    }

    private function buatKuisCampur(): Kuis
    {
        $this->actingAs($this->guru)
            ->post(route('guru.kuis.store'), $this->payloadCampur())
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        return Kuis::firstOrFail();
    }

    public function test_guru_bisa_membuat_kuis_campuran_dengan_skor_per_soal(): void
    {
        $kuis = $this->buatKuisCampur();

        $soal = $kuis->soal;
        $this->assertCount(3, $soal);
        $this->assertSame(['pilihan_ganda', 'benar_salah', 'essay'], $soal->pluck('tipe_soal')->all());
        $this->assertSame([10, 5, 20], $soal->map(fn ($s) => (int) $s->pivot->skor)->all());

        $essay = $soal[2];
        $this->assertSame(['router', 'alamat ip', 'gateway/gerbang'], $essay->kata_kunci);
        $this->assertStringContainsString('Router meneruskan', $essay->kunci_jawaban);
    }

    public function test_essay_tanpa_kunci_jawaban_ditolak(): void
    {
        $payload = $this->payloadCampur();
        unset($payload['soal'][2]['kunci_jawaban']);

        $this->actingAs($this->guru)
            ->post(route('guru.kuis.store'), $payload)
            ->assertSessionHasErrors('soal.2.kunci_jawaban');

        $this->assertSame(0, Kuis::count());
    }

    public function test_benar_salah_tanpa_jawaban_atau_nilai_aneh_ditolak(): void
    {
        $payload = $this->payloadCampur();
        unset($payload['soal'][1]['jawaban_benar']);

        $this->actingAs($this->guru)->post(route('guru.kuis.store'), $payload)
            ->assertSessionHasErrors('soal.1.jawaban_benar');

        $payload['soal'][1]['jawaban_benar'] = 'Mungkin';
        $this->actingAs($this->guru)->post(route('guru.kuis.store'), $payload)
            ->assertSessionHasErrors('soal.1.jawaban_benar');

        $this->assertSame(0, Kuis::count());
    }

    public function test_pilgan_dengan_jawaban_benar_di_luar_a_sampai_d_ditolak(): void
    {
        $payload = $this->payloadCampur(['soal' => [0 => ['jawaban_benar' => 'Z']]]);

        $this->actingAs($this->guru)->post(route('guru.kuis.store'), $payload)
            ->assertSessionHasErrors('soal.0.jawaban_benar');
    }

    public function test_skor_harus_angka_positif(): void
    {
        $payload = $this->payloadCampur(['soal' => [0 => ['skor' => 0]]]);

        $this->actingAs($this->guru)->post(route('guru.kuis.store'), $payload)
            ->assertSessionHasErrors('soal.0.skor');
    }

    public function test_nilai_otomatis_untuk_campuran_pilgan_benar_salah_dan_essay(): void
    {
        $kuis = $this->buatKuisCampur();
        [$pg, $bs, $es] = $kuis->soal->all();

        $this->actingAs($this->siswa)->get(route('siswa.kuis.mulai', ['kuis' => $kuis, 'mulai' => 1]))->assertOk();

        $this->actingAs($this->siswa)->post(route('siswa.kuis.submit', $kuis), [
            'jawaban' => [
                $pg->id => 'A',                                                    // benar  -> 10 / 10
                $bs->id => 'Salah',                                                // salah  ->  0 /  5
                $es->id => 'Router dipakai untuk mengatur alamat IP di jaringan.', // 2 dari 3 kata kunci -> 13.33 / 20
            ],
        ])->assertRedirect(route('siswa.kuis.hasil', $kuis));

        $hasil = HasilKuis::firstOrFail();
        $this->assertSame('selesai', $hasil->status);
        $this->assertEqualsWithDelta(23.33, (float) $hasil->skor_total, 0.01);
        $this->assertEqualsWithDelta(35.0, (float) $hasil->skor_maks, 0.01);
        $this->assertEqualsWithDelta(66.66, (float) $hasil->nilai, 0.02);

        $j = $hasil->jawaban->keyBy('soal_id');
        $this->assertSame('benar', $j[$pg->id]->status);
        $this->assertSame('salah', $j[$bs->id]->status);
        $this->assertSame('sebagian', $j[$es->id]->status);
        $this->assertEqualsWithDelta(13.33, $j[$es->id]->skor_didapat, 0.01);
        $this->assertStringContainsString('2 dari 3', $j[$es->id]->keterangan);
    }

    public function test_semua_benar_nilai_100_dan_semua_kosong_nilai_0(): void
    {
        $kuis = $this->buatKuisCampur();
        [$pg, $bs, $es] = $kuis->soal->all();

        $siswa2 = User::factory()->create(['role' => 'siswa', 'kelas_id' => $this->kelasId]);

        $this->actingAs($this->siswa)->get(route('siswa.kuis.mulai', ['kuis' => $kuis, 'mulai' => 1]));
        $this->actingAs($this->siswa)->post(route('siswa.kuis.submit', $kuis), ['jawaban' => [
            $pg->id => 'a',
            $bs->id => 'benar',
            $es->id => 'Router meneruskan paket ke gateway berdasarkan alamat IP.',
        ]]);

        $this->actingAs($siswa2)->get(route('siswa.kuis.mulai', ['kuis' => $kuis, 'mulai' => 1]));
        $this->actingAs($siswa2)->post(route('siswa.kuis.submit', $kuis), ['jawaban' => []]);

        $this->assertEqualsWithDelta(100.0, (float) HasilKuis::where('user_id', $this->siswa->id)->value('nilai'), 0.01);
        $this->assertEqualsWithDelta(0.0, (float) HasilKuis::where('user_id', $siswa2->id)->value('nilai'), 0.01);
    }

    public function test_skor_berbeda_mempengaruhi_nilai_akhir(): void
    {
        // soal 1 bernilai 90, soal 2 bernilai 10: benar hanya soal bernilai 10 -> nilai 10, bukan 50
        $payload = $this->payloadCampur();
        $payload['soal'] = [
            0 => ['tipe' => 'pilgan', 'skor' => 90, 'pertanyaan' => 'Q1', 'opsi' => ['A' => 'a', 'B' => 'b', 'C' => 'c', 'D' => 'd'], 'jawaban_benar' => 'A'],
            1 => ['tipe' => 'benar_salah', 'skor' => 10, 'pertanyaan' => 'Q2', 'jawaban_benar' => 'Benar'],
        ];
        $this->actingAs($this->guru)->post(route('guru.kuis.store'), $payload)->assertSessionHasNoErrors();

        $kuis = Kuis::firstOrFail();
        [$q1, $q2] = $kuis->soal->all();

        $this->actingAs($this->siswa)->get(route('siswa.kuis.mulai', ['kuis' => $kuis, 'mulai' => 1]));
        $this->actingAs($this->siswa)->post(route('siswa.kuis.submit', $kuis), ['jawaban' => [$q1->id => 'B', $q2->id => 'Benar']]);

        $this->assertEqualsWithDelta(10.0, (float) HasilKuis::firstOrFail()->nilai, 0.01);
    }

    public function test_submit_kedua_tidak_mengubah_nilai(): void
    {
        $kuis = $this->buatKuisCampur();
        [$pg, $bs, $es] = $kuis->soal->all();

        $this->actingAs($this->siswa)->get(route('siswa.kuis.mulai', ['kuis' => $kuis, 'mulai' => 1]));
        $this->actingAs($this->siswa)->post(route('siswa.kuis.submit', $kuis), ['jawaban' => [$pg->id => 'B']]);
        $nilaiAwal = (float) HasilKuis::firstOrFail()->nilai;

        // coba kirim ulang dengan jawaban yang benar semua
        $this->actingAs($this->siswa)->post(route('siswa.kuis.submit', $kuis), ['jawaban' => [
            $pg->id => 'A', $bs->id => 'Benar', $es->id => 'Router alamat IP gateway',
        ]])->assertRedirect(route('siswa.kuis.hasil', $kuis));

        $this->assertEqualsWithDelta($nilaiAwal, (float) HasilKuis::firstOrFail()->nilai, 0.001);
    }

    public function test_halaman_kerjakan_hasil_dan_rekap_tampil(): void
    {
        $kuis = $this->buatKuisCampur();
        [$pg, $bs, $es] = $kuis->soal->all();

        $this->actingAs($this->siswa)->get(route('siswa.kuis.mulai', ['kuis' => $kuis, 'mulai' => 1]))
            ->assertOk()
            ->assertSee('Perangkat penghubung jaringan?')
            ->assertSee('IP address bersifat unik.')
            ->assertSee('Jelaskan fungsi router.')
            ->assertSee('10 poin')
            ->assertSee('20 poin')
            ->assertSee('name="jawaban['.$es->id.']"', false)
            ->assertDontSee('```', false);

        $this->actingAs($this->siswa)->post(route('siswa.kuis.submit', $kuis), ['jawaban' => [
            $pg->id => 'A', $bs->id => 'Salah', $es->id => 'Router dipakai untuk alamat IP.',
        ]]);

        $this->actingAs($this->siswa)->get(route('siswa.kuis.hasil', $kuis))
            ->assertOk()
            ->assertSee('Router dipakai untuk alamat IP.')
            ->assertSee('Sebagian')
            ->assertDontSee('```', false);

        $this->actingAs($this->guru)->get(route('guru.kuis.rekap', $kuis))
            ->assertOk()
            ->assertSee($this->siswa->name)
            ->assertSee('Router dipakai untuk alamat IP.');
    }

    public function test_form_buat_kuis_tampil_dengan_semua_tipe_dan_skor(): void
    {
        $this->actingAs($this->guru)
            ->get(route('guru.kuis.create', ['pengampu' => $this->pengampuId, 'jenis' => 'sumatif']))
            ->assertOk()
            ->assertSee('data-tipe="pilgan"', false)
            ->assertSee('data-tipe="essay"', false)
            ->assertSee('data-tipe="benar_salah"', false)
            ->assertSee('[skor]', false)
            ->assertSee('[kata_kunci]', false)
            ->assertSee('total-skor', false);
    }
}
