<?php

namespace App\Http\Controllers;

use App\Models\ProgresTopologi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class TopologiController extends Controller
{
    // Penyebab ping gagal yang dicatat dari browser, beserta labelnya untuk guru
    const PENYEBAB = [
        'ip_kosong'               => 'IP PC belum diisi / tidak valid',
        'mask_salah'              => 'Subnet mask belum diisi / salah',
        'tujuan_tidak_valid'      => 'IP tujuan tidak valid',
        'tidak_ada_kabel'         => 'PC belum dikabel',
        'tujuan_tidak_ditemukan'  => 'Tujuan tidak terjangkau (kabel / IP tujuan)',
        'mask_beda'               => 'Subnet mask tidak cocok',
        'gateway_kosong'          => 'Default gateway kosong',
        'gateway_beda_subnet'     => 'Gateway di subnet yang salah',
        'gateway_tidak_merespons' => 'Gateway tidak ditemukan (kabel / IP router)',
        'tanpa_rute'              => 'Router tidak punya rute ke tujuan',
        'port_belum_dikabel'      => 'Port router belum dikabel',
        'balasan_hilang'          => 'PC tujuan tidak punya gateway yang benar',
    ];

    // ---------------------------------------------------------
    // SISWA: simulasi selalu tersedia, tanpa tugas dari guru
    // ---------------------------------------------------------

    public function index()
    {
        return view('siswa.simulasi.index');
    }

    // Catatan progres otomatis dari browser (tidak ada tombol, tidak ada nilai)
    public function catat(Request $request)
    {
        // Validasi manual supaya selalu membalas JSON 422 (bukan redirect),
        // karena endpoint ini dipanggil diam-diam dari browser.
        $validator = Validator::make($request->all(), [
            'aksi' => 'required|in:buka,bangun,ping',
            'ok' => 'nullable|boolean',
            'kode' => 'nullable|string|in:' . implode(',', array_keys(self::PENYEBAB)),
            'lewat_router' => 'nullable|boolean',
            'pc' => 'nullable|integer|min:0|max:100',
            'switch' => 'nullable|integer|min:0|max:100',
            'router' => 'nullable|integer|min:0|max:100',
            'koneksi' => 'nullable|integer|min:0|max:300',
        ]);

        if ($validator->fails()) {
            return response()->json(['ok' => false], 422);
        }

        $v = $validator->validated();

        $p = ProgresTopologi::firstOrCreate(
            ['user_id' => Auth::id()],
            ['pertama_dibuka' => now()]
        );

        // Baris baru belum memuat nilai default kolom (0) dari database
        if ($p->wasRecentlyCreated) {
            $p->refresh();
        }

        if ($v['aksi'] === 'buka') {
            $p->jumlah_dibuka++;
        }

        if ($v['aksi'] === 'ping') {
            $p->total_ping++;

            if ($request->boolean('ok')) {
                $p->ping_berhasil++;

                if ($request->boolean('lewat_router')) {
                    $p->ping_lewat_router_ok++;
                } else {
                    $p->ping_satu_jaringan_ok++;
                }
            } else {
                $p->ping_gagal++;

                if (! empty($v['kode'])) {
                    $k = $p->kesalahan ?? [];
                    $k[$v['kode']] = ($k[$v['kode']] ?? 0) + 1;
                    $p->kesalahan = $k;
                }
            }
        }

        foreach (['pc', 'switch', 'router', 'koneksi'] as $f) {
            if (isset($v[$f])) {
                $kolom = $f . '_maks';
                $p->$kolom = max((int) $p->$kolom, (int) $v[$f]);
            }
        }

        $p->terakhir_aktif = now();
        $p->save();

        return response()->json(['ok' => true]);
    }

    // ---------------------------------------------------------
    // GURU: hanya melihat progres siswa di kelas yang diajar
    // ---------------------------------------------------------

    public function guruIndex()
    {
        $guru = Auth::user();

        $kelasIds = $guru->pengampu()->pluck('kelas_id')
            ->merge($guru->kelasDiampu->pluck('id'))
            ->unique()
            ->values();

        $siswa = User::where('role', 'siswa')
            ->whereIn('kelas_id', $kelasIds)
            ->with('kelas')
            ->orderBy('name')
            ->get();

        $progres = ProgresTopologi::whereIn('user_id', $siswa->pluck('id'))
            ->get()
            ->keyBy('user_id');

        $kesalahan = [];

        foreach ($progres as $p) {
            foreach (($p->kesalahan ?? []) as $kode => $n) {
                $kesalahan[$kode] = ($kesalahan[$kode] ?? 0) + $n;
            }
        }

        arsort($kesalahan);

        return view('guru.simulasi.index', [
            'siswa' => $siswa,
            'progres' => $progres,
            'kesalahan' => $kesalahan,
            'penyebab' => self::PENYEBAB,
        ]);
    }
}
