<?php

namespace Tests\Feature;

use App\Models\TkjArena;
use App\Models\TkjLencana;
use App\Models\TkjXp;
use App\Models\User;
use App\Services\ArenaGame;
use App\Services\TkjGame;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArenaGameTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function siswa(): User
    {
        return User::factory()->create(['role' => 'siswa']);
    }

    /** Mulai game, lalu kembalikan [data untuk browser, isi session]. */
    private function mulai(User $u, string $game, int $level = 1): array
    {
        $r = $this->actingAs($u)->postJson(route('siswa.arena.mulai', $game), ['level' => $level])->assertOk();

        return [$r->json(), session("arena.$game")];
    }

    /** Selesai game dengan session yang sama seperti yang dipegang browser. */
    private function selesai(User $u, string $game, array $sesi, array $jawaban)
    {
        return $this->actingAs($u)->withSession(["arena.$game" => $sesi])
            ->postJson(route('siswa.arena.selesai', $game), ['jawaban' => $jawaban]);
    }

    private function jawabanBenar(string $game, array $sesi): array
    {
        if ($game === 'port') {
            $oleh = [];
            foreach ($sesi['kunci']['pasang'] as $id => $p) {
                if ($p >= 0) { // kartu jebakan (pasang negatif) tidak punya pasangan
                    $oleh[$p][] = $id;
                }
            }

            return array_merge(...array_values($oleh));
        }

        return $sesi['kunci']['benar'];
    }

    /** Dua kartu asli yang pasti tidak berpasangan (untuk langkah yang sengaja salah). */
    private function langkahSalah(array $sesi): array
    {
        $satuPerPasang = [];
        foreach ($sesi['kunci']['pasang'] as $id => $p) {
            if ($p >= 0) {
                $satuPerPasang[$p] ??= $id;
            }
        }
        $ids = array_values($satuPerPasang);

        return [$ids[0], $ids[1]];
    }

    public function test_hub_dan_semua_halaman_game_terbuka_untuk_siswa(): void
    {
        $u = $this->siswa();

        $this->actingAs($u)->get(route('siswa.arena.index'))
            ->assertOk()->assertSee('TKJ Memory Quest')
            ->assertDontSee('Susun Topologi')->assertDontSee('Detektif Jaringan')->assertDontSee('Subnet Racer');

        $hub = $this->actingAs($u)->get(route('siswa.arena.index'))->assertSee('Cari Kata TKJ')->assertSee('BARU')->getContent();

        // Tinggal dua kartu, keduanya bisa dibuka lewat tautannya
        $this->assertMatchesRegularExpression('#<a href="[^"]*/arena/port"#', $hub);
        $this->assertMatchesRegularExpression('#<a href="[^"]*/arena/kata"#', $hub);
        $this->assertStringContainsString('Mulai Main', $hub);
        $this->assertStringContainsString('Belum pernah main', $hub);

        foreach (array_keys(ArenaGame::GAME) as $game) {
            $r = $this->actingAs($u)->get(route('siswa.arena.main', $game))->assertOk();
            // Cari Kata dan TKJ Memory Quest punya layar penuh sendiri; game lain memakai layar umum
            if ($game === 'kata') {
                $r->assertSee('kt-stage', false)->assertSee('@media', false)->assertSee('kt-t-musik', false)->assertSee('data-tema', false);
            } elseif ($game === 'port') {
                $r->assertSee('kq-stage', false)->assertSee('@media', false)->assertSee('kq-t-layar', false)->assertSee('data-zona', false)->assertSee('TKJ Memory Quest');
            } else {
                $r->assertSee('Mulai bermain');
            }
        }

        $this->actingAs($u)->get('/siswa/arena/tidak-ada')->assertNotFound();
    }

    public function test_guru_dan_tamu_tidak_boleh_masuk(): void
    {
        $this->get(route('siswa.arena.index'))->assertRedirect();

        $guru = User::factory()->create(['role' => 'guru']);
        $this->actingAs($guru)->get(route('siswa.arena.index'))->assertForbidden();
        $this->actingAs($guru)->postJson(route('siswa.arena.mulai', 'port'))->assertForbidden();
    }

    public function test_kunci_jawaban_tidak_dikirim_ke_browser(): void
    {
        $u = $this->siswa();

        foreach (['port'] as $game) {
            [$data] = $this->mulai($u, $game);
            $teks = json_encode($data);
            $this->assertStringNotContainsString('penjelasan', $teks, "$game membocorkan penjelasan");
            $this->assertStringNotContainsString('"benar"', $teks, "$game membocorkan kunci");
            $this->assertStringNotContainsString('konsep', $teks, "$game membocorkan konsep");
        }
    }

    public function test_cari_kata_tidak_membocorkan_letak_kata(): void
    {
        $u = $this->siswa();

        foreach ([1, 4] as $lv) {
            [$data, $sesi] = $this->mulai($u, 'kata', $lv);
            $teks = json_encode($data);
            $this->assertStringNotContainsString('"pos"', $teks);
            $this->assertStringNotContainsString('"arti"', $teks);
            $this->assertCount($data['n'], $data['grid']);

            foreach ($data['kata'] as $i => $k) {
                $this->assertStringEndsWith('?', $k['tanya'], 'daftar berisi soal pertanyaan');
                $this->assertArrayNotHasKey('teks', $k);
                $this->assertArrayNotHasKey('kata', $k);
                $lv === 4 ? $this->assertNull($k['panjang']) : $this->assertIsInt($k['panjang']);
                // soal tidak boleh membocorkan jawabannya sendiri
                $this->assertStringNotContainsStringIgnoringCase($sesi['kunci']['kata'][$i]['kata'], $k['tanya']);
            }
            // letak kata hanya ada di session server
            $this->assertArrayHasKey('pos', $sesi['kunci']['kata'][0]);
        }
    }

    public function test_selesai_tanpa_mulai_ditolak(): void
    {
        $this->actingAs($this->siswa())
            ->postJson(route('siswa.arena.selesai', 'port'), ['jawaban' => [0, 1, 2]])
            ->assertStatus(422);
    }

    public function test_game_yang_sudah_dihapus_tidak_bisa_dibuka_lagi(): void
    {
        $u = $this->siswa();

        foreach (['topologi', 'detektif', 'subnet'] as $game) {
            $this->actingAs($u)->get(route('siswa.arena.index'))->assertDontSee("arena/$game");
            $this->actingAs($u)->get("/siswa/arena/$game")->assertNotFound();
            $this->actingAs($u)->postJson("/siswa/arena/$game/mulai", ['level' => 1])->assertNotFound();
            $this->actingAs($u)->postJson("/siswa/arena/$game/selesai", ['jawaban' => []])->assertNotFound();
        }

        $this->assertSame(['port', 'kata'], array_keys(ArenaGame::GAME));
    }

    public function test_port_sempurna_beri_xp_sekali_saja(): void
    {
        $u = $this->siswa();

        [, $sesi] = $this->mulai($u, 'port');
        $r = $this->selesai($u, 'port', $sesi, $this->jawabanBenar('port', $sesi))->assertOk();
        $r->assertJsonPath('skor', 100)->assertJsonPath('lulus', true)->assertJsonPath('xp', 50);
        $this->assertContains('Pemain Arena', $r->json('lencanaBaru'));
        $this->assertSame(50, TkjGame::totalXp($u->id));
        $this->assertSame(1, TkjArena::where('user_id', $u->id)->count());

        // Main lagi dan menang lagi: tercatat, tapi XP tidak diberikan dua kali
        [, $sesi] = $this->mulai($u, 'port');
        $r = $this->selesai($u, 'port', $sesi, $this->jawabanBenar('port', $sesi))->assertOk();
        $r->assertJsonPath('xp', 0)->assertJsonPath('lencanaBaru', []);
        $this->assertSame(50, TkjGame::totalXp($u->id));
        $this->assertSame(2, TkjArena::where('user_id', $u->id)->count());
    }

    public function test_port_gagal_tidak_dapat_xp(): void
    {
        $u = $this->siswa();
        [, $sesi] = $this->mulai($u, 'port');

        $r = $this->selesai($u, 'port', $sesi, [])->assertOk();
        $r->assertJsonPath('skor', 0)->assertJsonPath('lulus', false)->assertJsonPath('xp', 0);
        $this->assertSame(0, TkjGame::totalXp($u->id));
    }

    public function test_port_selesai_dengan_skor_rendah_tetap_lulus_dan_membuka_level_berikutnya(): void
    {
        $u = $this->siswa();
        [, $sesi] = $this->mulai($u, 'port');

        $pasang = $sesi['kunci']['pasang'];
        $jumlah = intdiv(count($pasang), 2);
        $penalti = max(2, intdiv(30, $jumlah));
        $salah = intdiv(30, $penalti) + 1; // cukup banyak langkah salah supaya skor di bawah 70

        // Dua kartu yang pasti tidak berpasangan
        $a = array_key_first($pasang);
        $b = null;
        foreach ($pasang as $id => $p) {
            if ($p !== $pasang[$a]) {
                $b = $id;
                break;
            }
        }

        $jawaban = [];
        for ($i = 0; $i < $salah; $i++) {
            array_push($jawaban, $a, $b);
        }
        $jawaban = array_merge($jawaban, $this->jawabanBenar('port', $sesi));

        $r = $this->selesai($u, 'port', $sesi, $jawaban)->assertOk();
        $this->assertLessThan(ArenaGame::NILAI_LULUS, $r->json('skor'));
        $this->assertGreaterThan(0, $r->json('skor'));
        $r->assertJsonPath('lulus', true)->assertJsonPath('xp', ArenaGame::GAME['port']['xp']);

        // Level 1 tercatat selesai di peta, jadi level 2 terbuka
        $this->actingAs($u)->get(route('siswa.arena.main', 'port'))
            ->assertOk()->assertSee('"sudah":[1]', false);
    }

    public function test_port_tiap_level_punya_aturan_berbeda(): void
    {
        $u = $this->siswa();

        [$d1] = $this->mulai($u, 'port', 1);
        $this->assertSame([], $d1['meta']['chip']);
        $this->assertNull($d1['meta']['gerak']);
        $this->assertNull($d1['meta']['waktu']);
        $this->assertSame(0, $d1['meta']['jebakan']);

        [$d3] = $this->mulai($u, 'port', 3);
        $this->assertSame(21, $d3['meta']['gerak']);

        [$d4, $s4] = $this->mulai($u, 'port', 4);
        $this->assertSame(1, $d4['meta']['jebakan']);
        $this->assertCount(13, $d4['kartu']); // 6 pasang + 1 kartu jebakan
        $this->assertCount(1, $s4['kunci']['jebakan']);

        [$d5] = $this->mulai($u, 'port', 5);
        $this->assertSame(96, $d5['meta']['waktu']);

        [$d8] = $this->mulai($u, 'port', 8);
        $this->assertSame(0, $d8['meta']['intip']); // tanpa intip

        [$d11] = $this->mulai($u, 'port', 11);
        $this->assertSame(26, $d11['meta']['gerak']);
        $this->assertSame(112, $d11['meta']['waktu']);
        $this->assertSame(2, $d11['meta']['jebakan']);
        $this->assertCount(18, $d11['kartu']); // 8 pasang + 2 kartu jebakan
    }

    public function test_port_batas_langkah_habis_membuat_level_gagal(): void
    {
        $u = $this->siswa();
        [$d, $sesi] = $this->mulai($u, 'port', 3);
        $batas = $d['meta']['gerak'];

        $jawaban = [];
        for ($i = 0; $i <= $batas; $i++) { // satu langkah lebih banyak dari batas
            array_push($jawaban, ...$this->langkahSalah($sesi));
        }
        $jawaban = array_merge($jawaban, $this->jawabanBenar('port', $sesi));

        $r = $this->selesai($u, 'port', $sesi, $jawaban)->assertOk();
        $r->assertJsonPath('lulus', false)->assertJsonPath('skor', 0)->assertJsonPath('xp', 0);
        $this->assertStringContainsString('Batas', $r->json('ringkas'));

        // Selesai tepat di batas langkah masih sah
        [$d, $sesi] = $this->mulai($u, 'port', 3);
        $benar = $this->jawabanBenar('port', $sesi);
        $jawaban = [];
        for ($i = 0; $i < $d['meta']['gerak'] - intdiv(count($benar), 2); $i++) {
            array_push($jawaban, ...$this->langkahSalah($sesi));
        }
        $this->selesai($u, 'port', $sesi, array_merge($jawaban, $benar))
            ->assertOk()->assertJsonPath('lulus', true);
    }

    public function test_port_kena_jebakan_menambah_satu_langkah_hukuman(): void
    {
        $u = $this->siswa();
        [, $sesi] = $this->mulai($u, 'port', 4);

        $jebakan = $sesi['kunci']['jebakan'][0];
        $benar = $this->jawabanBenar('port', $sesi);
        $penalti = max(2, intdiv(30, intdiv(count($benar), 2)));

        // Membuka kartu jebakan dihitung 2 langkah (1 langkah + 1 hukuman)
        $r = $this->selesai($u, 'port', $sesi, array_merge([$jebakan, $benar[0]], $benar))->assertOk();
        $r->assertJsonPath('lulus', true)->assertJsonPath('skor', 100 - 2 * $penalti);
        $this->assertStringContainsString('jebakan', $r->json('ringkas'));

        // Tanpa menyentuh jebakan, level tetap bisa selesai sempurna
        [, $sesi] = $this->mulai($u, 'port', 4);
        $this->selesai($u, 'port', $sesi, $this->jawabanBenar('port', $sesi))
            ->assertOk()->assertJsonPath('lulus', true)->assertJsonPath('skor', 100);
    }

    public function test_port_waktu_habis_membuat_level_gagal(): void
    {
        $u = $this->siswa();
        [, $sesi] = $this->mulai($u, 'port', 5);
        $sesi['mulai'] = now()->timestamp - 3600; // seolah permainan dimulai sejam lalu

        $r = $this->selesai($u, 'port', $sesi, $this->jawabanBenar('port', $sesi))->assertOk();
        $r->assertJsonPath('lulus', false)->assertJsonPath('skor', 0)->assertJsonPath('xp', 0);
        $this->assertStringContainsString('Waktu habis', $r->json('ringkas'));

        // Selesai dalam batas waktu tetap sah
        [, $sesi] = $this->mulai($u, 'port', 5);
        $this->selesai($u, 'port', $sesi, $this->jawabanBenar('port', $sesi))
            ->assertOk()->assertJsonPath('lulus', true);
    }

    public function test_nomor_xp_bonus_sempurna_tetap_walau_game_lain_dihapus(): void
    {
        $u = $this->siswa();

        // Siswa ini dulu sudah menerima bonus sempurna Detektif Jaringan (nomor 2, game yang kini dihapus)
        TkjXp::create(['user_id' => $u->id, 'sumber' => 'arena-sempurna', 'sumber_id' => 2, 'jumlah' => 20, 'keterangan' => 'Bonus sempurna Detektif Jaringan']);

        // Bonus Pasangkan Port tetap diberikan, dan memakai nomor tetapnya (4), bukan nomor urut baru
        [, $sesi] = $this->mulai($u, 'port');
        $this->selesai($u, 'port', $sesi, $this->jawabanBenar('port', $sesi))->assertOk()->assertJsonPath('xp', 50);
        $this->assertTrue(TkjXp::where('user_id', $u->id)->where('sumber', 'arena-sempurna')->where('sumber_id', 4)->exists());

        // Cari Kata (nomor 5) juga tidak bentrok dengan bonus lama
        $this->menangKata($u, 1)->assertOk();
        $this->assertTrue(TkjXp::where('user_id', $u->id)->where('sumber', 'arena-sempurna')->where('sumber_id', 5)->exists());
        $this->assertSame([4, 5], array_values(array_map(fn ($g) => $g['urut'], ArenaGame::GAME)));
    }

    public function test_lencana_subnet_sempurna_sudah_dihapus_tapi_data_lama_tidak_merusak_halaman(): void
    {
        $u = $this->siswa();
        $this->assertArrayNotHasKey('subnet-sempurna', TkjGame::LENCANA);

        // Siswa yang dulu sempat meraihnya tetap bisa membuka halaman tanpa error
        TkjLencana::create(['user_id' => $u->id, 'kode' => 'subnet-sempurna', 'diraih_pada' => now()]);
        $this->actingAs($u)->get(route('siswa.tkj.index'))->assertOk()->assertDontSee('Subnet Sempurna');
    }

    public function test_port_sempurna_dan_langkah_curang_ditolak(): void
    {
        $u = $this->siswa();

        [, $sesi] = $this->mulai($u, 'port');
        $r = $this->selesai($u, 'port', $sesi, $this->jawabanBenar('port', $sesi))->assertOk();
        $r->assertJsonPath('skor', 100)->assertJsonPath('lulus', true)->assertJsonPath('xp', 50);

        // Mengirim kartu yang sama dua kali dalam satu langkah
        [, $sesi] = $this->mulai($u, 'port');
        $this->selesai($u, 'port', $sesi, [0, 0])->assertOk()->assertJsonPath('skor', 0);

        // Curang: "mencocokkan" setiap kartu dengan dirinya sendiri supaya semua kartu terbuka
        [, $sesi] = $this->mulai($u, 'port');
        $curang = array_merge(...array_map(fn ($i) => [$i, $i], range(0, 11)));
        $this->selesai($u, 'port', $sesi, $curang)->assertOk()->assertJsonPath('skor', 0)->assertJsonPath('lulus', false);

        // Mengaku selesai tanpa memainkan semua kartu
        [, $sesi] = $this->mulai($u, 'port');
        $this->selesai($u, 'port', $sesi, [])->assertOk()->assertJsonPath('skor', 0)->assertJsonPath('lulus', false);
    }

    public function test_menang_semua_game_dapat_master_arena(): void
    {
        $u = $this->siswa();

        [, $sesi] = $this->mulai($u, 'port');
        $r = $this->selesai($u, 'port', $sesi, $this->jawabanBenar('port', $sesi))->assertOk();
        $this->assertNotContains('Master Arena', $r->json('lencanaBaru'), 'Cari Kata belum dimenangkan');

        $r = $this->menangKata($u, 1);
        $this->assertContains('Master Arena', $r->json('lencanaBaru'));
    }

    public function test_hub_menampilkan_riwayat_dan_halaman_tkj_tetap_terbuka(): void
    {
        $u = $this->siswa();
        [, $sesi] = $this->mulai($u, 'port');
        $this->selesai($u, 'port', $sesi, $this->jawabanBenar('port', $sesi))->assertOk();

        $this->actingAs($u)->get(route('siswa.arena.index'))->assertOk()->assertSee('Skor terbaik')->assertSee('Sudah dimenangkan')->assertSee('Main Lagi')->assertSee('✓ Menang', false);

        // Lencana baru ikut tampil di halaman Materi TKJ yang sudah ada
        $this->actingAs($u)->get(route('siswa.tkj.index'))->assertOk()->assertSee('Pemain Arena')->assertSee('Master Arena');
    }

    // ------------------------------------------------------------------
    // Cari Kata TKJ
    // ------------------------------------------------------------------

    /** Kirim satu pilihan huruf. Mengembalikan [respons, isi session terbaru]. */
    private function kataCek(User $u, array $sesi, array $pos): array
    {
        $r = $this->actingAs($u)->withSession(['arena.kata' => $sesi])
            ->postJson(route('siswa.arena.kata.cek'), ['r1' => $pos[0], 'c1' => $pos[1], 'r2' => $pos[2], 'c2' => $pos[3]]);

        return [$r, session('arena.kata')];
    }

    private function kataBantu(User $u, array $sesi, string $tipe): array
    {
        $r = $this->actingAs($u)->withSession(['arena.kata' => $sesi])
            ->postJson(route('siswa.arena.kata.bantu'), ['tipe' => $tipe]);

        return [$r, session('arena.kata')];
    }

    /** Main satu ronde sampai semua kata ketemu, lalu selesai. */
    private function menangKata(User $u, int $level, int $waktu = 30, ?int $sudahBerjalan = null)
    {
        [, $sesi] = $this->mulai($u, 'kata', $level);
        if ($sudahBerjalan !== null) {
            $sesi['mulai'] = now()->timestamp - $sudahBerjalan;
        }
        foreach ($sesi['kunci']['kata'] as $k) {
            [$r, $sesi] = $this->kataCek($u, $sesi, $k['pos']);
            $r->assertOk()->assertJsonPath('ok', true);
        }

        return $this->selesai($u, 'kata', $sesi, [$waktu])->assertOk();
    }

    public function test_cari_kata_menang_tanpa_petunjuk_dapat_xp_dan_lencana(): void
    {
        $u = $this->siswa();

        $r = $this->menangKata($u, 1);
        $r->assertJsonPath('skor', 100)->assertJsonPath('lulus', true)->assertJsonPath('xp', 45); // 25 + bonus 20
        $this->assertContains('Pemburu Kata', $r->json('lencanaBaru'));
        $this->assertSame(45, TkjGame::totalXp($u->id));

        // Level lain punya XP sendiri, bonus sempurna tidak diulang
        $r = $this->menangKata($u, 2);
        $r->assertJsonPath('xp', 25);
        $this->assertSame(70, TkjGame::totalXp($u->id));
    }

    public function test_cari_kata_arah_terbalik_dan_pilihan_salah(): void
    {
        $u = $this->siswa();
        [, $sesi] = $this->mulai($u, 'kata', 3);
        $k = $sesi['kunci']['kata'][0];

        // pilihan salah: dua sel acak
        [$r, $sesi] = $this->kataCek($u, $sesi, [0, 0, 0, 1]);
        $r->assertOk()->assertJsonPath('ok', false);

        // dibaca dari ujung ke pangkal tetap diterima
        [$p0, $p1, $p2, $p3] = $k['pos'];
        [$r, $sesi] = $this->kataCek($u, $sesi, [$p2, $p3, $p0, $p1]);
        $r->assertOk()->assertJsonPath('ok', true)->assertJsonPath('kata', $k['kata']);

        // kata yang sama tidak dihitung dua kali
        [$r, $sesi] = $this->kataCek($u, $sesi, $k['pos']);
        $r->assertJsonPath('ok', false);

        // koordinat di luar kotak
        [$r] = $this->kataCek($u, $sesi, [0, 0, 99, 0]);
        $r->assertOk()->assertJsonPath('ok', false);
    }

    public function test_cari_kata_petunjuk_huruf_mengurangi_skor_dan_ada_batasnya(): void
    {
        $u = $this->siswa();
        [, $sesi] = $this->mulai($u, 'kata', 1);

        [$r, $sesi] = $this->kataBantu($u, $sesi, 'huruf');
        $r->assertOk()->assertJsonPath('ok', true)->assertJsonPath('sisa', 5);

        foreach ($sesi['kunci']['kata'] as $k) {
            [, $sesi] = $this->kataCek($u, $sesi, $k['pos']);
        }

        // 1 huruf (-3) = 97: tetap lulus tapi tanpa bonus sempurna dan lencana Pemburu Kata
        $r = $this->selesai($u, 'kata', $sesi, [20])->assertOk();
        $r->assertJsonPath('skor', 97)->assertJsonPath('lulus', true)->assertJsonPath('xp', 25);
        $this->assertNotContains('Pemburu Kata', $r->json('lencanaBaru'));

        // batas petunjuk huruf: 6 per ronde
        [, $sesi] = $this->mulai($u, 'kata', 1);
        for ($i = 0; $i < 6; $i++) {
            [$r, $sesi] = $this->kataBantu($u, $sesi, 'huruf');
            $r->assertJsonPath('ok', true);
        }
        [$r] = $this->kataBantu($u, $sesi, 'huruf');
        $r->assertOk()->assertJsonPath('ok', false);

        // Kiriman tidak valid dibalas 422 JSON, bukan dialihkan (302)
        $this->actingAs($u)->postJson(route('siswa.arena.kata.bantu'), ['tipe' => 'lain'])
            ->assertStatus(422)->assertJsonPath('pesan', 'Data yang dikirim tidak valid.');
    }

    public function test_cari_kata_buka_jawaban_sudah_dihapus(): void
    {
        $u = $this->siswa();
        [$data, $sesi] = $this->mulai($u, 'kata', 1);

        $this->assertArrayNotHasKey('kata', $data['bantuan'], 'klien tidak lagi mengenal petunjuk kata');
        $this->assertArrayNotHasKey('bantu_kata', $sesi['kunci']);

        // petunjuk bertipe "kata" kini ditolak server
        $this->actingAs($u)->withSession(['arena.kata' => $sesi])
            ->postJson(route('siswa.arena.kata.bantu'), ['tipe' => 'kata'])->assertStatus(422);
    }

    public function test_cari_kata_skor_berjalan_sama_dengan_skor_akhir(): void
    {
        $u = $this->siswa();
        [, $sesi] = $this->mulai($u, 'kata', 1);
        $total = count($sesi['kunci']['kata']);
        $dapat = 0;
        $penalti = 0;
        $terakhir = null;

        foreach ($sesi['kunci']['kata'] as $k) {
            [$r, $sesi] = $this->kataCek($u, $sesi, $k['pos']);
            $dapat++;
            $terakhir = (int) round(100 * $dapat / $total) - $penalti;
            $r->assertJsonPath('ok', true)->assertJsonPath('skor', $terakhir);

            if ($dapat === 3) { // buka huruf: skor turun 3 dan penaltinya terbawa sampai akhir
                [$b, $sesi] = $this->kataBantu($u, $sesi, 'huruf');
                $penalti = 3;
                $terakhir -= 3;
                $b->assertJsonPath('skor', $terakhir);
            }
        }

        // angka terakhir di layar = skor akhir yang dinilai server
        $this->selesai($u, 'kata', $sesi, [30])->assertOk()->assertJsonPath('skor', $terakhir)->assertJsonPath('skor', 97);
    }

    public function test_cari_kata_menyerah_tidak_dihitung_menang(): void
    {
        $u = $this->siswa();
        [, $sesi] = $this->mulai($u, 'kata', 1);
        foreach (array_slice($sesi['kunci']['kata'], 0, 3) as $k) {
            [, $sesi] = $this->kataCek($u, $sesi, $k['pos']);
        }

        $r = $this->selesai($u, 'kata', $sesi, [10])->assertOk();
        $r->assertJsonPath('lulus', false)->assertJsonPath('xp', 0)->assertJsonPath('skor', 38);
        $this->assertCount(8, $r->json('ulasan'));
        $this->assertSame(0, TkjGame::totalXp($u->id));
    }

    public function test_cari_kata_level_petunjuk_menunjukkan_kata_saat_ketemu(): void
    {
        $u = $this->siswa();
        $r = $this->menangKata($u, 4);
        $r->assertJsonPath('lulus', true)->assertJsonPath('xp', 45);
    }

    public function test_cari_kata_tanpa_mulai_ditolak(): void
    {
        $u = $this->siswa();
        $this->actingAs($u)->postJson(route('siswa.arena.kata.cek'), ['r1' => 0, 'c1' => 0, 'r2' => 0, 'c2' => 3])->assertStatus(422);
        $this->actingAs($u)->postJson(route('siswa.arena.kata.bantu'), ['tipe' => 'huruf'])->assertStatus(422);
        $this->actingAs($u)->postJson(route('siswa.arena.kata.cek'), ['r1' => 'x'])->assertStatus(422);
    }

    public function test_cari_kata_rekor_waktu_dan_batas_waktu_dari_server(): void
    {
        // Jam dibekukan supaya "waktu server" tepat sesuai hitungan dan tidak berubah kalau detik berganti saat tes jalan.
        $this->freezeTime();
        $u = $this->siswa();

        // dimulai 100 detik lalu, pemain melaporkan 50 detik aktif (ada jeda) -> rekor pertama
        $r = $this->menangKata($u, 1, 50, 100);
        $r->assertJsonPath('waktu', 50)->assertJsonPath('rekor', true);

        // lebih cepat -> rekor baru
        $r = $this->menangKata($u, 1, 40, 100);
        $r->assertJsonPath('waktu', 40)->assertJsonPath('rekor', true);

        // lebih lambat -> bukan rekor
        $r = $this->menangKata($u, 1, 60, 100);
        $r->assertJsonPath('waktu', 60)->assertJsonPath('rekor', false);

        // waktu yang dilaporkan tidak boleh LEBIH BESAR dari waktu sebenarnya di server
        $r = $this->menangKata($u, 1, 9999, 70);
        $r->assertJsonPath('waktu', 70);

        // layar game menampilkan rekor terbaik (40 detik = 00:40)
        $this->actingAs($u)->get(route('siswa.arena.main', 'kata'))->assertOk()->assertSee('"1":40', false);
    }
}