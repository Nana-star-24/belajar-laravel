<?php

namespace App\Http\Controllers;

use App\Models\HasilCrimping;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CrimpingController extends Controller
{
    // Kode warna: w = putih, o = oranye, g = hijau, b = biru, br = coklat
    const T568B = ['wo', 'o', 'wg', 'b', 'wb', 'g', 'wbr', 'br'];
    const T568A = ['wg', 'g', 'wo', 'b', 'wb', 'o', 'wbr', 'br'];

    // Straight: B-B. Crossover: B-A.
    const STANDAR = ['straight' => ['B', 'B'], 'crossover' => ['B', 'A']];

    // Batas ideal (mm)
    const KUPAS = [20, 30];
    const POTONG = [11, 14];

    private function urutan(string $s): array
    {
        return $s === 'A' ? self::T568A : self::T568B;
    }

    public function index()
    {
        return view('siswa.crimping.index', [
            'b' => self::T568B,
            'a' => self::T568A,
            'riwayat' => HasilCrimping::where('user_id', Auth::id())->latest()->take(5)->get(),
        ]);
    }

    public function cek(Request $request)
    {
        $v = $request->validate([
            'mode' => 'required|in:latihan,uji',
            'jenis' => 'required|in:straight,crossover',
            'waktu_detik' => 'nullable|integer|min:0',
            'ujung' => 'required|array|size:2',
            'ujung.*.urutan' => 'required|array|size:8',
            'ujung.*.urutan.*' => 'required|in:' . implode(',', self::T568B),
            'ujung.*.kupas' => 'required|integer|min:0|max:100',
            'ujung.*.potong' => 'required|integer|min:0|max:100',
            'ujung.*.klip' => 'required|in:bawah,atas',
        ]);

        $kesalahan = 0;
        $catatan = [];
        $efektif = [];
        $kontak = true;

        foreach ($v['ujung'] as $i => $u) {
            $nama = $i === 0 ? 'Ujung A' : 'Ujung B';
            $std = self::STANDAR[$v['jenis']][$i];

            // Klip konektor di atas = kabel terbaca terbalik
            $urut = array_values($u['urutan']);
            $efektif[$i] = $u['klip'] === 'atas' ? array_reverse($urut) : $urut;

            $target = $this->urutan($std);
            $salah = count(array_filter($efektif[$i], fn ($c, $k) => $c !== $target[$k], ARRAY_FILTER_USE_BOTH));
            if ($salah) {
                $kesalahan += $salah;
                $catatan[] = "$nama: $salah posisi warna belum sesuai T568$std.";
            }
            if ($u['klip'] === 'atas') {
                $kesalahan++;
                $catatan[] = "$nama: klip konektor harus menghadap ke bawah.";
            }
            if ($u['kupas'] < self::KUPAS[0] || $u['kupas'] > self::KUPAS[1]) {
                $kesalahan++;
                $catatan[] = "$nama: kupasan jaket {$u['kupas']} mm, idealnya " . implode('–', self::KUPAS) . ' mm.';
            }
            if ($u['potong'] < self::POTONG[0] || $u['potong'] > self::POTONG[1]) {
                $kesalahan++;
                $catatan[] = "$nama: panjang kabel setelah dipotong {$u['potong']} mm, idealnya " . implode('–', self::POTONG) . ' mm.';
                if ($u['potong'] < self::POTONG[0]) {
                    $kontak = false; // kabel tidak menyentuh pin
                }
            }
        }

        // Simulasi LAN tester: lampu A ke-i harus menyala di lampu B yang sesuai jenis kabel
        $harapan = $v['jenis'] === 'straight' ? [0, 1, 2, 3, 4, 5, 6, 7] : [2, 5, 0, 3, 4, 1, 6, 7];
        $lampu = [];
        foreach ($efektif[0] as $i => $warna) {
            $j = array_search($warna, $efektif[1], true);
            $lampu[] = ['a' => $i, 'b' => $kontak ? $j : null, 'ok' => $kontak && $j === $harapan[$i]];
        }

        $berhasil = $kesalahan === 0;

        if ($v['mode'] === 'uji') {
            HasilCrimping::create([
                'user_id' => Auth::id(),
                'jenis' => $v['jenis'],
                'percobaan_ke' => HasilCrimping::where('user_id', Auth::id())->where('jenis', $v['jenis'])->count() + 1,
                'waktu_detik' => $v['waktu_detik'] ?? null,
                'jumlah_kesalahan' => $kesalahan,
                'berhasil' => $berhasil,
                'detail' => ['ujung' => $v['ujung'], 'catatan' => $catatan],
            ]);
        }

        return response()->json(compact('berhasil', 'kesalahan', 'lampu', 'catatan'));
    }

    public function guruIndex()
    {
        return view('guru.crimping.index', [
            'hasil' => HasilCrimping::with('user')->latest()->get(),
        ]);
    }
}
