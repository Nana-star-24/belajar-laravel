<?php

namespace Tests\Unit;

use App\Services\PenilaianEssay;
use PHPUnit\Framework\TestCase;

class PenilaianEssayTest extends TestCase
{
    private PenilaianEssay $penilai;

    protected function setUp(): void
    {
        parent::setUp();
        $this->penilai = new PenilaianEssay();
    }

    public function test_kata_kunci_semua_terpenuhi_nilai_penuh(): void
    {
        $r = $this->penilai->nilai(
            'Router meneruskan paket berdasarkan alamat IP tujuan lewat gateway.',
            null,
            ['router', 'alamat ip', 'gateway']
        );

        $this->assertSame(1.0, $r['rasio']);
    }

    public function test_sebagian_kata_kunci_memberi_nilai_sebagian(): void
    {
        $r = $this->penilai->nilai(
            'Router dipakai untuk menghubungkan jaringan.',
            null,
            ['router', 'alamat ip', 'gateway', 'jaringan']
        );

        $this->assertSame(0.5, $r['rasio']);
        $this->assertStringContainsString('2 dari 4', $r['keterangan']);
        $this->assertStringContainsString('alamat ip', $r['keterangan']);
    }

    public function test_sinonim_dengan_garis_miring(): void
    {
        $r = $this->penilai->nilai('Gerbang jaringan keluar.', null, ['gateway/gerbang']);

        $this->assertSame(1.0, $r['rasio']);
    }

    public function test_frasa_butuh_semua_katanya(): void
    {
        $this->assertSame(0.0, $this->penilai->nilai('Alamat rumah saya jauh.', null, ['alamat ip'])['rasio']);
        $this->assertSame(1.0, $this->penilai->nilai('IP adalah alamat unik.', null, ['alamat ip'])['rasio']);
    }

    public function test_toleran_huruf_besar_tanda_baca_dan_imbuhan(): void
    {
        $r = $this->penilai->nilai('PENGIRIMAN data, melalui JARINGAN!', null, ['kirim', 'jaringan']);

        $this->assertSame(1.0, $r['rasio']);
    }

    public function test_toleran_typo_ringan(): void
    {
        $r = $this->penilai->nilai('Protokl yang dipakai adalah routter.', null, ['protokol', 'router']);

        $this->assertSame(1.0, $r['rasio']);
    }

    public function test_jawaban_kosong_atau_tidak_nyambung_nol(): void
    {
        $this->assertSame(0.0, $this->penilai->nilai('', null, ['router'])['rasio']);
        $this->assertSame(0.0, $this->penilai->nilai('   ', null, ['router'])['rasio']);
        $this->assertSame(0.0, $this->penilai->nilai('Saya suka makan nasi goreng.', null, ['router', 'gateway'])['rasio']);
    }

    public function test_tanpa_kata_kunci_dipakai_kata_inti_kunci_jawaban(): void
    {
        $kunci = 'Router adalah perangkat yang meneruskan paket data antar jaringan berdasarkan alamat IP.';

        $bagus = $this->penilai->nilai('Router itu perangkat untuk meneruskan paket data antar jaringan lewat alamat IP.', $kunci);
        $this->assertSame(1.0, $bagus['rasio']);

        $setengah = $this->penilai->nilai('Router adalah perangkat jaringan.', $kunci);
        $this->assertGreaterThan(0.0, $setengah['rasio']);
        $this->assertLessThan(1.0, $setengah['rasio']);

        $salah = $this->penilai->nilai('Kabel dipasang di dinding.', $kunci);
        $this->assertSame(0.0, $salah['rasio']);
    }

    public function test_tanpa_kunci_dan_tanpa_kata_kunci_tidak_bisa_dinilai(): void
    {
        $r = $this->penilai->nilai('Apa saja jawabannya.', null, []);

        $this->assertSame(0.0, $r['rasio']);
        $this->assertStringContainsString('belum diisi', $r['keterangan']);
    }

    public function test_nilai_deterministik(): void
    {
        $a = $this->penilai->nilai('Router dan gateway.', null, ['router', 'gateway', 'switch']);
        $b = $this->penilai->nilai('Router dan gateway.', null, ['router', 'gateway', 'switch']);

        $this->assertSame($a, $b);
    }
}
