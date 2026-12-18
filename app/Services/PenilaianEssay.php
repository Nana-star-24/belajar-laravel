<?php

namespace App\Services;

/**
 * Penilai essay otomatis berbasis kata kunci (tanpa AI, tanpa biaya, hasil selalu sama).
 *
 * Cara kerja:
 *  - Guru mengisi kata kunci (boleh frasa, boleh sinonim dipisah "/"), misalnya:
 *        router, alamat ip, gateway/gerbang
 *    Nilai = jumlah kata kunci yang disebut siswa / jumlah kata kunci.
 *  - Kalau kata kunci kosong, kata inti diambil otomatis dari kunci jawaban
 *    (stopword dibuang). Nilai penuh diberikan bila ~75% kata inti tercakup,
 *    karena siswa wajar memakai kalimat sendiri.
 *  - Pencocokan toleran terhadap imbuhan (me-, ber-, -kan, -an, dll.),
 *    huruf besar/kecil, tanda baca, dan typo ringan.
 *
 * Batasan: ini mencocokkan kata, bukan memahami makna. Jawaban yang benar tetapi
 * memakai istilah yang sama sekali berbeda dari kata kunci bisa kurang nilainya,
 * jadi isi kata kunci dengan sinonim yang mungkin dipakai siswa.
 */
class PenilaianEssay
{
    /** Persentase kata inti kunci jawaban yang dianggap sudah "lengkap" (mode otomatis). */
    private const AMBANG_PENUH = 0.75;

    private const STOPWORDS = [
        'yang', 'dan', 'di', 'ke', 'dari', 'untuk', 'pada', 'dengan', 'dalam', 'adalah', 'ialah',
        'itu', 'ini', 'atau', 'juga', 'agar', 'supaya', 'karena', 'sebab', 'sehingga', 'maka',
        'dapat', 'bisa', 'akan', 'telah', 'sudah', 'sedang', 'oleh', 'bagi', 'antara', 'sebagai',
        'serta', 'tetapi', 'tapi', 'namun', 'jika', 'bila', 'apabila', 'saat', 'ketika', 'lebih',
        'sangat', 'para', 'tersebut', 'suatu', 'sebuah', 'seperti', 'yaitu', 'yakni', 'secara',
        'merupakan', 'hanya', 'saja', 'lah', 'pun', 'nya', 'si', 'sang', 'ada', 'tidak', 'bukan',
    ];

    /**
     * @param  string|null  $jawaban    jawaban siswa
     * @param  string|null  $kunci      kunci / pedoman jawaban
     * @param  array        $kataKunci  daftar kata kunci dari guru (boleh kosong)
     * @return array{rasio: float, keterangan: string}  rasio 0.0 – 1.0
     */
    public function nilai(?string $jawaban, ?string $kunci, array $kataKunci = []): array
    {
        $tokenJawaban = $this->tokens($jawaban ?? '');

        if (! $tokenJawaban) {
            return ['rasio' => 0.0, 'keterangan' => 'Jawaban kosong.'];
        }

        $stemJawaban = array_values(array_unique(array_map([$this, 'stem'], $tokenJawaban)));

        $eksplisit = $this->susunKataKunci($kataKunci);
        $otomatis = false;

        if (! $eksplisit) {
            $eksplisit = $this->kataIntiDariKunci($kunci ?? '');
            $otomatis = true;
        }

        if (! $eksplisit) {
            return ['rasio' => 0.0, 'keterangan' => 'Kunci jawaban belum diisi, soal tidak dapat dinilai otomatis.'];
        }

        $terpenuhi = [];
        $belum = [];

        foreach ($eksplisit as $item) {
            if ($this->cocok($item['alternatif'], $stemJawaban)) {
                $terpenuhi[] = $item['label'];
            } else {
                $belum[] = $item['label'];
            }
        }

        $total = count($eksplisit);
        $cakupan = count($terpenuhi) / $total;
        $rasio = $otomatis ? min(1.0, $cakupan / self::AMBANG_PENUH) : $cakupan;
        $rasio = round($rasio, 4);

        $keterangan = $otomatis
            ? sprintf('Mencakup %d dari %d kata inti kunci jawaban.', count($terpenuhi), $total)
            : sprintf('Kata kunci terpenuhi %d dari %d.', count($terpenuhi), $total);

        if ($belum && $rasio < 1.0) {
            $keterangan .= ' Belum disebut: ' . implode(', ', array_slice($belum, 0, 8)) . '.';
        }

        return ['rasio' => $rasio, 'keterangan' => $keterangan];
    }

    // ------------------------------------------------------------------
    // Penyusunan kata kunci
    // ------------------------------------------------------------------

    /** @return list<array{label: string, alternatif: list<list<string>>}> */
    private function susunKataKunci(array $kataKunci): array
    {
        $hasil = [];

        foreach ($kataKunci as $kata) {
            $kata = trim((string) $kata);
            if ($kata === '') {
                continue;
            }

            $alternatif = [];
            foreach (explode('/', $kata) as $bagian) {
                $stems = array_map([$this, 'stem'], $this->tokens($bagian));
                if ($stems) {
                    $alternatif[] = $stems;
                }
            }

            if ($alternatif) {
                $hasil[] = ['label' => $kata, 'alternatif' => $alternatif];
            }
        }

        return $hasil;
    }

    /** @return list<array{label: string, alternatif: list<list<string>>}> */
    private function kataIntiDariKunci(string $kunci): array
    {
        $hasil = [];
        $sudah = [];

        foreach ($this->tokens($kunci) as $token) {
            if (in_array($token, self::STOPWORDS, true) || mb_strlen($token) < 3) {
                continue;
            }

            $stem = $this->stem($token);
            if (isset($sudah[$stem])) {
                continue;
            }

            $sudah[$stem] = true;
            $hasil[] = ['label' => $token, 'alternatif' => [[$stem]]];
        }

        return $hasil;
    }

    // ------------------------------------------------------------------
    // Pencocokan
    // ------------------------------------------------------------------

    /** Salah satu alternatif cocok jika SEMUA kata di dalamnya muncul di jawaban (urutan bebas). */
    private function cocok(array $alternatif, array $stemJawaban): bool
    {
        foreach ($alternatif as $stems) {
            $semua = true;

            foreach ($stems as $stem) {
                if (! $this->adaDi($stem, $stemJawaban)) {
                    $semua = false;
                    break;
                }
            }

            if ($semua) {
                return true;
            }
        }

        return false;
    }

    private function adaDi(string $stem, array $stemJawaban): bool
    {
        $panjang = mb_strlen($stem);

        foreach ($stemJawaban as $kandidat) {
            if ($kandidat === $stem) {
                return true;
            }

            // toleransi typo: 1 huruf untuk kata >= 5, 2 huruf untuk kata >= 9
            if ($panjang >= 5 && abs(mb_strlen($kandidat) - $panjang) <= 2) {
                $batas = $panjang >= 9 ? 2 : 1;
                if (levenshtein($stem, $kandidat) <= $batas) {
                    return true;
                }
            }
        }

        return false;
    }

    // ------------------------------------------------------------------
    // Normalisasi teks
    // ------------------------------------------------------------------

    /** @return list<string> */
    private function tokens(string $teks): array
    {
        $teks = mb_strtolower($teks);
        $bagian = preg_split('/[^\p{L}\p{N}]+/u', $teks, -1, PREG_SPLIT_NO_EMPTY);

        return $bagian === false ? [] : $bagian;
    }

    /**
     * Stemming ringan bahasa Indonesia. Dipakai di dua sisi (kunci & jawaban),
     * jadi yang penting konsisten, bukan sempurna secara linguistik.
     */
    private function stem(string $kata): string
    {
        if (mb_strlen($kata) <= 4) {
            return $kata;
        }

        foreach (['nya', 'kan', 'lah', 'kah', 'an', 'i'] as $akhiran) {
            if (str_ends_with($kata, $akhiran) && mb_strlen($kata) - mb_strlen($akhiran) >= 4) {
                $kata = mb_substr($kata, 0, mb_strlen($kata) - mb_strlen($akhiran));
                break;
            }
        }

        foreach (['meng', 'meny', 'peng', 'peny', 'mem', 'men', 'pem', 'pen', 'ber', 'ter', 'per', 'me', 'pe', 'di', 'ke', 'se'] as $awalan) {
            if (str_starts_with($kata, $awalan) && mb_strlen($kata) - mb_strlen($awalan) >= 4) {
                return mb_substr($kata, mb_strlen($awalan));
            }
        }

        return $kata;
    }
}
