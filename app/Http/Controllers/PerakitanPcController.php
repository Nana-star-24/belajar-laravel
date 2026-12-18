<?php

namespace App\Http\Controllers;

use App\Models\ProgresPerakitanPc;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PerakitanPcController extends Controller
{
    // Urutan kategori (juga urutan di panel komponen)
    const SLOT = ['casing', 'mobo', 'cpu', 'cooler', 'ram', 'storage', 'gpu', 'fan', 'psu'];

    const LABEL = [
        'casing' => 'Casing PC', 'mobo' => 'Motherboard', 'cpu' => 'Prosesor (CPU)',
        'cooler' => 'Pendingin CPU', 'ram' => 'RAM', 'storage' => 'Storage (HDD/SSD)',
        'gpu' => 'Kartu grafis (VGA)', 'fan' => 'Fan Casing', 'psu' => 'Power Supply (PSU)',
    ];

    // Sumber kebenaran spesifikasi komponen (dikirim ke view, dicek ulang di server)
    const KATALOG = [
        'casing' => [
            'case-atx'  => ['nama' => 'Casing ATX Mid Tower', 'tema' => 'hitam', 'form' => ['ATX', 'mATX', 'ITX'], 'gpu_max' => 350, 'fan' => [120, 140]],
            'case-matx' => ['nama' => 'Casing Micro-ATX',     'tema' => 'biru',  'form' => ['mATX', 'ITX'],        'gpu_max' => 290, 'fan' => [120]],
            'case-itx'  => ['nama' => 'Casing Mini-ITX',      'tema' => 'perak', 'form' => ['ITX'],                'gpu_max' => 215, 'fan' => [80]],
        ],
        'mobo' => [
            'mb-h610m'  => ['nama' => 'Motherboard H610M',         'chipset' => 'H610', 'socket' => 'LGA1700', 'ram' => 'DDR4', 'form' => 'mATX', 'm2' => true,  'pcb' => 'hijau'],
            'mb-b660'   => ['nama' => 'Motherboard B660 ATX',      'chipset' => 'B660', 'socket' => 'LGA1700', 'ram' => 'DDR4', 'form' => 'ATX',  'm2' => true,  'pcb' => 'hitam'],
            'mb-b760m'  => ['nama' => 'Motherboard B760M DDR5',    'chipset' => 'B760', 'socket' => 'LGA1700', 'ram' => 'DDR5', 'form' => 'mATX', 'm2' => true,  'pcb' => 'hitam'],
            'mb-b660i'  => ['nama' => 'Motherboard B660I Mini-ITX', 'chipset' => 'B660', 'socket' => 'LGA1700', 'ram' => 'DDR4', 'form' => 'ITX',  'm2' => true,  'pcb' => 'hitam'],
            'mb-a320m'  => ['nama' => 'Motherboard A320M',         'chipset' => 'A320', 'socket' => 'AM4',     'ram' => 'DDR4', 'form' => 'mATX', 'm2' => false, 'pcb' => 'hijau'],
            'mb-b650m'  => ['nama' => 'Motherboard B650M',         'chipset' => 'B650', 'socket' => 'AM5',     'ram' => 'DDR5', 'form' => 'mATX', 'm2' => true,  'pcb' => 'hitam'],
        ],
        'cpu' => [
            'i3-12100'  => ['nama' => 'Intel Core i3-12100',  'socket' => 'LGA1700', 'tdp' => 60, 'igpu' => true],
            'i5-12400f' => ['nama' => 'Intel Core i5-12400F', 'socket' => 'LGA1700', 'tdp' => 65, 'igpu' => false],
            'r5-7600'   => ['nama' => 'AMD Ryzen 5 7600',     'socket' => 'AM5',     'tdp' => 65, 'igpu' => true],
            'r5-5600'   => ['nama' => 'AMD Ryzen 5 5600',     'socket' => 'AM4',     'tdp' => 65, 'igpu' => false],
        ],
        'cooler' => [
            'cool-intel' => ['nama' => 'Cooler Intel LGA1700', 'socket' => ['LGA1700']],
            'cool-amd'   => ['nama' => 'Cooler AMD AM4/AM5',   'socket' => ['AM4', 'AM5']],
        ],
        'ram' => [
            'ddr4-8'  => ['nama' => 'RAM DDR4 8 GB',  'tipe' => 'DDR4', 'gb' => 8],
            'ddr4-16' => ['nama' => 'RAM DDR4 16 GB', 'tipe' => 'DDR4', 'gb' => 16],
            'ddr5-16' => ['nama' => 'RAM DDR5 16 GB', 'tipe' => 'DDR5', 'gb' => 16],
            'ddr5-32' => ['nama' => 'RAM DDR5 32 GB', 'tipe' => 'DDR5', 'gb' => 32],
        ],
        'storage' => [
            'hdd-1tb'  => ['nama' => 'HDD 1 TB',            'jenis' => 'hdd',  'kec' => 'Lambat (±100 MB/s)'],
            'ssd-sata' => ['nama' => 'SSD SATA 480 GB',     'jenis' => 'ssd',  'kec' => 'Cepat (±550 MB/s)'],
            'ssd-nvme' => ['nama' => 'SSD NVMe M.2 512 GB', 'jenis' => 'nvme', 'kec' => 'Sangat cepat (±3000 MB/s)'],
        ],
        'gpu' => [
            'gpu-none' => ['nama' => 'Tanpa VGA (pakai iGPU)', 'tdp' => 0,   'len' => 0],
            'gtx-1650' => ['nama' => 'GTX 1650 4 GB',          'tdp' => 75,  'len' => 200],
            'rtx-4060' => ['nama' => 'RTX 4060 8 GB',          'tdp' => 115, 'len' => 240],
        ],
        'fan' => [
            'fan-80'  => ['nama' => 'Fan Casing 80 mm',  'ukuran' => 80],
            'fan-120' => ['nama' => 'Fan Casing 120 mm', 'ukuran' => 120],
            'fan-140' => ['nama' => 'Fan Casing 140 mm', 'ukuran' => 140],
        ],
        'psu' => [
            'psu-300' => ['nama' => 'PSU 300 W', 'watt' => 300],
            'psu-450' => ['nama' => 'PSU 450 W', 'watt' => 450],
            'psu-550' => ['nama' => 'PSU 550 W', 'watt' => 550],
            'psu-750' => ['nama' => 'PSU 750 W', 'watt' => 750],
        ],
    ];

    // Penyebab rakitan gagal (kode dicatat ke progres siswa, label ditampilkan ke guru)
    const PENYEBAB = [
        'gelang' => 'Lupa memakai gelang antistatik (ESD)',
        'form' => 'Ukuran motherboard tidak muat di casing',
        'cpu_socket' => 'Socket CPU tidak cocok dengan motherboard',
        'cooler_socket' => 'Pendingin CPU tidak cocok dengan socket',
        'ram_tipe' => 'Tipe RAM (DDR4/DDR5) tidak cocok dengan motherboard',
        'ram_kapasitas' => 'Kapasitas RAM kurang dari kebutuhan',
        'storage_m2' => 'SSD NVMe dipasang di motherboard tanpa slot M.2',
        'storage_hdd' => 'Memilih HDD padahal PC butuh SSD',
        'vga_igpu' => 'CPU tanpa iGPU tidak diberi kartu grafis',
        'vga_panjang' => 'Kartu grafis terlalu panjang untuk casing',
        'fan_ukuran' => 'Ukuran fan tidak sesuai dudukan casing',
        'psu_daya' => 'Daya PSU kurang untuk rakitan',
        'urutan_casing' => 'Urutan: casing harus dipasang pertama',
        'urutan_mobo' => 'Urutan: motherboard harus dipasang sebelum CPU, RAM, cooler, VGA',
        'urutan_cooler' => 'Urutan: pendingin dipasang sebelum CPU',
        'urutan_psu' => 'Urutan: PSU harus dipasang paling akhir',
    ];

    // Kebutuhan PC yang harus dipenuhi rakitan (motherboard dipilih siswa sendiri)
    const SKENARIO = [
        'umum' => [
            'nama' => 'PC Umum', 'ikon' => '🖥️',
            'cerita' => 'Rakit PC desktop standar untuk belajar, Office, dan browsing. Pilih sendiri casing, motherboard, dan komponen lainnya, lalu pastikan semuanya cocok.',
            'butuh' => ['ram_min' => 8, 'ssd' => true, 'gpu' => false],
        ],
    ];

    // Satu baris progres per siswa (dibuat saat pertama kali dibuka)
    private function progres(): ProgresPerakitanPc
    {
        $p = ProgresPerakitanPc::firstOrCreate(
            ['user_id' => Auth::id()],
            ['pertama_dibuka' => now()]
        );

        // Baris baru belum memuat nilai default kolom (0) dari database
        if ($p->wasRecentlyCreated) {
            $p->refresh();
        }

        return $p;
    }

    public function index()
    {
        $p = $this->progres();
        $p->jumlah_dibuka++;
        $p->terakhir_aktif = now();
        $p->save();

        return view('siswa.perakitan.index', [
            'katalog' => self::KATALOG,
            'skenario' => self::SKENARIO,
            'slot' => self::SLOT,
            'label' => self::LABEL,
            'progres' => $p,
        ]);
    }

    public function cek(Request $request)
    {
        $aturan = [
            'skenario' => 'required|in:' . implode(',', array_keys(self::SKENARIO)),
            'waktu_detik' => 'nullable|integer|min:0',
            'gelang' => 'required|boolean',
            'urutan' => 'required|array|size:' . count(self::SLOT),
            'urutan.*' => 'required|in:' . implode(',', self::SLOT) . '|distinct',
            'pilihan' => 'required|array',
        ];
        foreach (self::SLOT as $s) {
            $aturan["pilihan.$s"] = 'required|in:' . implode(',', array_keys(self::KATALOG[$s]));
        }
        $v = $request->validate($aturan);

        $butuh = self::SKENARIO[$v['skenario']]['butuh'];
        $p = [];
        foreach (self::SLOT as $s) {
            $p[$s] = self::KATALOG[$s][$v['pilihan'][$s]];
        }
        $casing = $p['casing'];
        $mobo = $p['mobo'];

        $kesalahan = 0;
        $catatan = [];
        $kodeSalah = [];
        $status = array_fill_keys(self::SLOT, 'ok');
        $salah = function (string $slot, string $kode, string $pesan) use (&$kesalahan, &$catatan, &$kodeSalah, &$status) {
            $kesalahan++;
            $catatan[] = $pesan;
            $kodeSalah[] = $kode;
            $status[$slot] = 'bad';
        };

        // 1. Keselamatan kerja
        if (! $v['gelang']) {
            $kesalahan++;
            $kodeSalah[] = 'gelang';
            $catatan[] = 'Keselamatan: pakai gelang antistatik (ESD) dulu sebelum menyentuh komponen.';
        }

        // 2. Ukuran motherboard harus muat di casing
        if (! in_array($mobo['form'], $casing['form'], true)) {
            $salah('mobo', 'form', "Motherboard {$mobo['form']} tidak muat di {$casing['nama']}. Casing ini hanya mendukung motherboard " . implode('/', $casing['form']) . '.');
        }

        // 3. CPU harus cocok dengan socket motherboard
        if ($p['cpu']['socket'] !== $mobo['socket']) {
            $salah('cpu', 'cpu_socket', "CPU memakai socket {$p['cpu']['socket']}, sedangkan motherboard bersocket {$mobo['socket']}. Tidak bisa terpasang.");
        }

        // 4. Cooler harus mendukung socket
        if (! in_array($mobo['socket'], $p['cooler']['socket'], true)) {
            $salah('cooler', 'cooler_socket', 'Pendingin ini untuk socket ' . implode('/', $p['cooler']['socket']) . ", tidak cocok dengan socket {$mobo['socket']}.");
        }

        // 5. Tipe dan kapasitas RAM
        if ($p['ram']['tipe'] !== $mobo['ram']) {
            $salah('ram', 'ram_tipe', "Motherboard memakai {$mobo['ram']}, tetapi RAM yang dipasang {$p['ram']['tipe']}. Posisi takik berbeda, tidak bisa masuk slot.");
        } elseif ($p['ram']['gb'] < $butuh['ram_min']) {
            $salah('ram', 'ram_kapasitas', "Kapasitas RAM {$p['ram']['gb']} GB kurang, PC ini butuh minimal {$butuh['ram_min']} GB.");
        }

        // 6. Penyimpanan
        if ($p['storage']['jenis'] === 'nvme' && ! $mobo['m2']) {
            $salah('storage', 'storage_m2', "{$mobo['nama']} tidak punya slot M.2, jadi SSD NVMe tidak bisa dipasang. Pilih SSD SATA.");
        } elseif ($butuh['ssd'] && $p['storage']['jenis'] === 'hdd') {
            $salah('storage', 'storage_hdd', 'HDD terlalu lambat untuk PC ini. Pilih SSD supaya sistem cepat menyala.');
        }

        // 7. Kartu grafis: output video dan panjang kartu
        if ($v['pilihan']['gpu'] === 'gpu-none') {
            if (! $p['cpu']['igpu']) {
                $salah('gpu', 'vga_igpu', 'CPU ini tidak punya iGPU, jadi tanpa VGA layar tidak akan menampilkan gambar.');
            }
        } elseif ($p['gpu']['len'] > $casing['gpu_max']) {
            $salah('gpu', 'vga_panjang', "Kartu grafis sepanjang {$p['gpu']['len']} mm tidak muat di {$casing['nama']} (maksimal {$casing['gpu_max']} mm).");
        }

        // 8. Fan casing harus sesuai dudukan casing
        if (! in_array($p['fan']['ukuran'], $casing['fan'], true)) {
            $salah('fan', 'fan_ukuran', "{$casing['nama']} hanya punya dudukan fan " . implode('/', $casing['fan']) . " mm, bukan {$p['fan']['ukuran']} mm.");
        }

        // 9. Daya PSU: (CPU + VGA + 100 W komponen lain) + cadangan 30%
        $perlu = (int) ceil(($p['cpu']['tdp'] + $p['gpu']['tdp'] + 100) * 1.3);
        if ($p['psu']['watt'] < $perlu) {
            $salah('psu', 'psu_daya', "Daya PSU {$p['psu']['watt']} W kurang. Dengan cadangan 30% rakitan ini butuh sekitar {$perlu} W.");
        }

        // 10. Urutan perakitan
        $u = array_flip($v['urutan']);
        $terakhir = count(self::SLOT) - 1;
        if ($u['casing'] !== 0) {
            $salah('mobo', 'urutan_casing', 'Urutan salah: casing dipasang pertama sebagai rumah semua komponen.');
        }
        if ($u['mobo'] > min($u['cpu'], $u['ram'], $u['cooler'], $u['gpu'])) {
            $salah('mobo', 'urutan_mobo', 'Urutan salah: pasang motherboard ke casing dulu sebelum CPU, RAM, cooler, dan VGA.');
        }
        if ($u['cooler'] < $u['cpu']) {
            $salah('cooler', 'urutan_cooler', 'Urutan salah: pasang CPU dulu, baru pendingin (cooler menutupi CPU).');
        }
        if ($u['psu'] !== $terakhir) {
            $salah('psu', 'urutan_psu', 'Urutan salah: PSU dipasang paling akhir, setelah semua komponen terpasang, supaya kabel daya bisa dirapikan.');
        }

        $berhasil = $kesalahan === 0;

        // Catat progres latihan siswa secara otomatis (bukan nilai)
        $p = $this->progres();
        $p->total_cek++;
        if ($berhasil) {
            $p->cek_berhasil++;
            if ($p->percobaan_pertama_benar === null) {
                $p->percobaan_pertama_benar = $p->total_cek;
            }
            $waktu = (int) ($v['waktu_detik'] ?? 0);
            if ($waktu > 0) {
                $p->waktu_tercepat = $p->waktu_tercepat ? min($p->waktu_tercepat, $waktu) : $waktu;
            }
        } else {
            $p->cek_gagal++;
            $k = $p->kesalahan ?? [];
            foreach (array_unique($kodeSalah) as $kode) {
                $k[$kode] = ($k[$kode] ?? 0) + 1;
            }
            $p->kesalahan = $k;
        }
        $p->terakhir_aktif = now();
        $p->save();

        return response()->json([
            'berhasil' => $berhasil,
            'kesalahan' => $kesalahan,
            'catatan' => $catatan,
            'status' => $status,
            'psu_perlu' => $perlu,
            'progres' => [
                'total' => $p->total_cek,
                'berhasil' => $p->cek_berhasil,
                'gagal' => $p->cek_gagal,
                'tercepat' => $p->waktu_tercepat,
                'tahap' => $p->tahap(),
            ],
        ]);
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

        $progres = ProgresPerakitanPc::whereIn('user_id', $siswa->pluck('id'))
            ->get()
            ->keyBy('user_id');

        $kesalahan = [];
        foreach ($progres as $p) {
            foreach (($p->kesalahan ?? []) as $kode => $n) {
                $kesalahan[$kode] = ($kesalahan[$kode] ?? 0) + $n;
            }
        }
        arsort($kesalahan);

        return view('guru.perakitan.index', [
            'siswa' => $siswa,
            'progres' => $progres,
            'kesalahan' => $kesalahan,
            'penyebab' => self::PENYEBAB,
        ]);
    }
}