<?php

namespace App\Services;

/**
 * Arena Game TKJ: game belajar mandiri.
 *
 * Soal dan kunci dibuat di server. Kunci disimpan di session, jadi browser
 * tidak pernah menerima jawaban yang benar sebelum permainan selesai.
 * Hasilnya TIDAK memengaruhi nilai kuis/tugas guru.
 */
class ArenaGame
{
    public const NILAI_LULUS = TkjGame::NILAI_LULUS;

    public const XP_SEMPURNA = 20;

    // 'sempurna' = skor minimal untuk bonus XP (null = tidak ada bonus)
    // 'urut'     = nomor TETAP game ini, dipakai sebagai kunci XP bonus sempurna. Jangan diubah atau
    //              digeser walau game lain dihapus: nomor 1-3 dulu dipakai Susun Topologi, Detektif Jaringan,
    //              dan Subnet Racer (sudah dihapus dari katalog), jadi jangan dipakai lagi untuk game baru.
    public const GAME = [
        'port' => [
            'urut' => 4, 'nama' => 'TKJ Memory Quest', 'ikon' => '🃏', 'level' => 11, 'xp' => 20, 'sempurna' => 90,
            'warna' => 'from-fuchsia-600 via-purple-700 to-indigo-800',
            'deskripsi' => 'Misi kartu memori 11 level: cocokkan istilah dengan artinya, dengan aturan main berbeda di tiap level. Tiap level mengambil satu materi TKJ kelas X sampai XII.',
            'cara' => 'Hafalkan kartu saat dibuka sebentar di awal, lalu buka dua kartu per giliran. Kalau cocok, kartu tetap terbuka dan combo naik. Tiap level punya aturan sendiri: ada yang dibatasi waktu atau langkah, ada yang tanpa intip, dan ada kartu jebakan yang menambah langkah. Level baru terbuka setelah level sebelumnya diselesaikan (semua pasangan ketemu). Makin sedikit langkah, makin tinggi skor dan bintangnya.',
        ],
        'kata' => [
            'urut' => 5, 'nama' => 'Cari Kata TKJ', 'ikon' => '🔍', 'level' => 4, 'xp' => 25, 'sempurna' => 100, 'unggulan' => true,
            'warna' => 'from-purple-600 via-fuchsia-700 to-violet-800',
            'deskripsi' => 'Jawab soal-soal TKJ dengan mencari jawabannya di kotak huruf. Lawan waktu dan pecahkan rekormu!',
            'cara' => 'Geser dari huruf pertama ke huruf terakhir sebuah kata.',
        ],
    ];

    // ------------------------------------------------------------------
    // API UTAMA
    // ------------------------------------------------------------------

    /** Mengembalikan [data untuk browser, kunci untuk session]. */
    public static function mulai(string $game, int $level): array
    {
        return match ($game) {
            'topologi' => self::mulaiTopologi($level),
            'detektif' => self::mulaiDetektif(),
            'subnet'   => self::mulaiSubnet(),
            'port'     => self::mulaiPort($level),
            'kata'     => self::mulaiKata($level),
        };
    }

    /**
     * Menilai jawaban. Hasil: skor (0-100), lulus, ringkas, dan ulasan
     * (daftar ['judul', 'ok', 'keterangan']) untuk ditampilkan di akhir.
     */
    public static function nilai(string $game, array $kunci, array $jawaban): array
    {
        return match ($game) {
            'topologi' => self::nilaiTopologi($kunci, $jawaban),
            'port'     => self::nilaiPort($kunci, $jawaban),
            'kata'     => self::nilaiKata($kunci),
            default    => self::nilaiKuis($kunci, $jawaban),
        };
    }

    // ------------------------------------------------------------------
    // 1. SUSUN TOPOLOGI
    // ------------------------------------------------------------------

    // Kanvas 600 x 350. tipe: pc | switch | router | server | isp
    private const TOPOLOGI = [
        1 => [
            'judul' => 'Topologi Star',
            'misi'  => 'Hubungkan setiap PC ke switch di tengah memakai kabel UTP. Tidak ada PC yang boleh disambung langsung ke PC lain.',
            'cek'   => 'tepat',
            'node'  => [
                ['id' => 'sw',  'tipe' => 'switch', 'nama' => 'Switch', 'x' => 300, 'y' => 170],
                ['id' => 'pc1', 'tipe' => 'pc', 'nama' => 'PC 1', 'x' => 100, 'y' => 65],
                ['id' => 'pc2', 'tipe' => 'pc', 'nama' => 'PC 2', 'x' => 500, 'y' => 65],
                ['id' => 'pc3', 'tipe' => 'pc', 'nama' => 'PC 3', 'x' => 100, 'y' => 265],
                ['id' => 'pc4', 'tipe' => 'pc', 'nama' => 'PC 4', 'x' => 500, 'y' => 265],
            ],
            'tautan' => [['sw', 'pc1'], ['sw', 'pc2'], ['sw', 'pc3'], ['sw', 'pc4']],
            'konsep' => 'Di topologi star semua perangkat terhubung ke satu titik pusat (switch). Kalau satu kabel PC putus, PC lain tetap jalan. Kelemahannya, kalau switch mati, seluruh jaringan ikut mati.',
        ],
        2 => [
            'judul' => 'Topologi Ring',
            'misi'  => 'Bentuk topologi ring: setiap komputer tersambung ke tepat dua komputer lain sehingga membentuk lingkaran tertutup.',
            'cek'   => 'ring',
            'node'  => [
                ['id' => 'a', 'tipe' => 'pc', 'nama' => 'PC A', 'x' => 300, 'y' => 55],
                ['id' => 'b', 'tipe' => 'pc', 'nama' => 'PC B', 'x' => 510, 'y' => 170],
                ['id' => 'c', 'tipe' => 'pc', 'nama' => 'PC C', 'x' => 300, 'y' => 275],
                ['id' => 'd', 'tipe' => 'pc', 'nama' => 'PC D', 'x' => 90,  'y' => 170],
            ],
            'tautan' => [],
            'konsep' => 'Di topologi ring setiap perangkat punya tepat dua tetangga dan data berputar mengikuti lingkaran. Hemat kabel, tapi satu kabel atau perangkat bermasalah bisa memutus lingkarannya.',
        ],
        3 => [
            'judul' => 'Dua LAN dengan Router',
            'misi'  => 'Ada dua LAN, kiri dan kanan. Sambungkan tiap PC ke switch di sisinya, lalu hubungkan kedua switch ke router supaya dua LAN bisa saling berkomunikasi.',
            'cek'   => 'tepat',
            'node'  => [
                ['id' => 'r',   'tipe' => 'router', 'nama' => 'Router', 'x' => 300, 'y' => 170],
                ['id' => 'sw1', 'tipe' => 'switch', 'nama' => 'Switch 1', 'x' => 170, 'y' => 170],
                ['id' => 'sw2', 'tipe' => 'switch', 'nama' => 'Switch 2', 'x' => 430, 'y' => 170],
                ['id' => 'pc1', 'tipe' => 'pc', 'nama' => 'PC 1', 'x' => 55,  'y' => 65],
                ['id' => 'pc2', 'tipe' => 'pc', 'nama' => 'PC 2', 'x' => 55,  'y' => 270],
                ['id' => 'pc3', 'tipe' => 'pc', 'nama' => 'PC 3', 'x' => 545, 'y' => 65],
                ['id' => 'pc4', 'tipe' => 'pc', 'nama' => 'PC 4', 'x' => 545, 'y' => 270],
            ],
            'tautan' => [['r', 'sw1'], ['r', 'sw2'], ['sw1', 'pc1'], ['sw1', 'pc2'], ['sw2', 'pc3'], ['sw2', 'pc4']],
            'konsep' => 'Switch menyambungkan perangkat di dalam satu LAN. Router menyambungkan jaringan yang berbeda dan meneruskan paket antar-network, makanya dua switch ini dihubungkan lewat router, bukan langsung.',
        ],
        4 => [
            'judul' => 'Jaringan Kantor ke Internet',
            'misi'  => 'Sambungkan internet dari ISP ke router, router ke switch, lalu switch ke dua PC dan satu server.',
            'cek'   => 'tepat',
            'node'  => [
                ['id' => 'isp', 'tipe' => 'isp', 'nama' => 'ISP / Internet', 'x' => 300, 'y' => 35],
                ['id' => 'r',   'tipe' => 'router', 'nama' => 'Router', 'x' => 300, 'y' => 115],
                ['id' => 'sw',  'tipe' => 'switch', 'nama' => 'Switch', 'x' => 300, 'y' => 195],
                ['id' => 'pc1', 'tipe' => 'pc', 'nama' => 'PC 1', 'x' => 110, 'y' => 285],
                ['id' => 'srv', 'tipe' => 'server', 'nama' => 'Server', 'x' => 300, 'y' => 285],
                ['id' => 'pc2', 'tipe' => 'pc', 'nama' => 'PC 2', 'x' => 490, 'y' => 285],
            ],
            'tautan' => [['isp', 'r'], ['r', 'sw'], ['sw', 'pc1'], ['sw', 'srv'], ['sw', 'pc2']],
            'konsep' => 'Alur umumnya: ISP, lalu router (gateway ke internet), lalu switch, lalu perangkat. Router berada di batas antara jaringan lokal dan internet, sedangkan switch membagi koneksi ke perangkat di dalam jaringan lokal.',
        ],
    ];

    private static function mulaiTopologi(int $level): array
    {
        $t = self::TOPOLOGI[$level];

        $klien = [
            'judul' => $t['judul'],
            'misi'  => $t['misi'],
            'node'  => $t['node'],
        ];
        $kunci = [
            'cek'    => $t['cek'],
            'tautan' => $t['tautan'],
            'node'   => array_column($t['node'], 'id'),
            'nama'   => array_column($t['node'], 'nama', 'id'),
            'konsep' => $t['konsep'],
        ];

        return [$klien, $kunci];
    }

    private static function kunciTautan(string $a, string $b): string
    {
        $p = [$a, $b];
        sort($p);

        return implode('|', $p);
    }

    private static function nilaiTopologi(array $kunci, array $jawaban): array
    {
        $dikenal = array_flip($kunci['node']);

        // Buang kabel yang tidak valid dan kabel ganda
        $kirim = [];
        foreach ($jawaban as $p) {
            if (! is_array($p) || count($p) !== 2) {
                continue;
            }
            [$a, $b] = array_values($p);
            if (! is_string($a) || ! is_string($b) || $a === $b || ! isset($dikenal[$a], $dikenal[$b])) {
                continue;
            }
            $kirim[self::kunciTautan($a, $b)] = [$a, $b];
        }

        $ulasan = [];

        if ($kunci['cek'] === 'ring') {
            $n = count($kunci['node']);
            $derajat = array_fill_keys($kunci['node'], 0);
            foreach ($kirim as [$a, $b]) {
                $derajat[$a]++;
                $derajat[$b]++;
            }
            $dua = count(array_filter($derajat, fn ($d) => $d === 2));

            // Graf sederhana 4 simpul dengan 4 kabel dan semua derajat 2 pasti satu lingkaran utuh.
            $lulus = count($kirim) === $n && $dua === $n;
            $skor = $lulus ? 100 : (int) round(90 * $dua / $n);

            if (! $lulus) {
                foreach ($derajat as $id => $d) {
                    if ($d !== 2) {
                        $ulasan[] = ['judul' => $kunci['nama'][$id] . ' punya ' . $d . ' kabel', 'ok' => false,
                            'keterangan' => 'Di topologi ring setiap komputer harus punya tepat 2 kabel.'];
                    }
                }
            }
            $ringkas = $lulus ? 'Lingkaran tertutup terbentuk dengan benar.' : "$dua dari $n komputer sudah punya tepat 2 kabel.";
        } else {
            $perlu = array_map(fn ($t) => self::kunciTautan($t[0], $t[1]), $kunci['tautan']);
            $ada = array_keys($kirim);

            $benar = count(array_intersect($perlu, $ada));
            $kurang = array_diff($perlu, $ada);
            $lebih = array_diff($ada, $perlu);

            $lulus = ! $kurang && ! $lebih;
            $skor = max(0, (int) round(100 * ($benar - count($lebih)) / count($perlu)));

            $nama = fn (string $k) => implode(' ke ', array_map(fn ($id) => $kunci['nama'][$id], explode('|', $k)));
            foreach ($kurang as $k) {
                $ulasan[] = ['judul' => 'Kabel ' . $nama($k) . ' belum dipasang', 'ok' => false, 'keterangan' => 'Kabel ini dibutuhkan agar jaringannya lengkap.'];
            }
            foreach ($lebih as $k) {
                $ulasan[] = ['judul' => 'Kabel ' . $nama($k) . ' tidak diperlukan', 'ok' => false, 'keterangan' => 'Lepas kabel ini, sambungan seperti ini tidak sesuai topologi yang diminta.'];
            }
            $ringkas = $lulus ? 'Semua kabel terpasang dengan benar.' : "$benar dari " . count($perlu) . ' kabel yang dibutuhkan sudah benar.';
        }

        $ulasan[] = ['judul' => 'Konsepnya', 'ok' => true, 'keterangan' => $kunci['konsep']];

        return compact('skor', 'lulus', 'ringkas', 'ulasan');
    }

    // ------------------------------------------------------------------
    // 2. DETEKTIF JARINGAN
    // ------------------------------------------------------------------

    private const KASUS = [
        [
            'judul' => 'Kabel baru, lampu mati',
            'cerita' => 'Kamu baru selesai crimping kabel UTP dan memasangnya dari PC ke switch. Lampu LAN di kartu jaringan PC tidak menyala sama sekali.',
            'bukti' => "C:\\> ipconfig\n\nEthernet adapter Ethernet:\n   Media State . . . . . : Media disconnected",
            'benar' => 'Kabel putus atau urutan warna/crimping-nya salah sehingga tidak ada kontak ke pin',
            'salah' => ['DNS server salah diisi', 'IP address bentrok dengan PC lain', 'Firewall memblokir port 80'],
            'penjelasan' => '"Media disconnected" artinya PC tidak mendeteksi sinyal sama sekali di kabel. Ini masalah lapisan fisik: kabel putus, konektor tidak menyentuh pin, atau crimping salah. DNS, IP, dan firewall baru relevan setelah link menyala.',
        ],
        [
            'judul' => 'IP aneh 169.254',
            'cerita' => 'Laptop tersambung ke Wi-Fi kantor, tapi tidak bisa membuka apa pun. Teman-temannya normal.',
            'bukti' => "C:\\> ipconfig\n\nWireless LAN adapter Wi-Fi:\n   IPv4 Address. . . . . : 169.254.37.12\n   Subnet Mask . . . . . : 255.255.0.0\n   Default Gateway . . . :",
            'benar' => 'Laptop tidak mendapat alamat IP dari DHCP server',
            'salah' => ['Kabel LAN-nya terbalik', 'Website yang dituju sedang down', 'Port SSH ditutup di router'],
            'penjelasan' => 'Alamat 169.254.x.x adalah APIPA, alamat yang dibuat sendiri oleh Windows ketika DHCP tidak menjawab. Gateway kosong menegaskan laptop belum diberi konfigurasi dari DHCP server.',
        ],
        [
            'judul' => 'Ping IP bisa, nama tidak',
            'cerita' => 'Di PC kantor, internet terasa mati: browser tidak bisa membuka google.com. Padahal kata temanmu koneksinya aman.',
            'bukti' => "C:\\> ping 8.8.8.8\nReply from 8.8.8.8: bytes=32 time=21ms TTL=116\n\nC:\\> ping google.com\nPing request could not find host google.com.\nPlease check the name and try again.",
            'benar' => 'DNS server tidak terjangkau atau salah dikonfigurasi',
            'salah' => ['Kabel UTP putus', 'Subnet mask salah', 'Switch mati total'],
            'penjelasan' => 'Ping ke IP berhasil, berarti jalur ke internet hidup. Yang gagal hanya penerjemahan nama ke IP, tugas DNS.',
        ],
        [
            'judul' => 'Gateway beda subnet',
            'cerita' => 'PC baru di ruang guru bisa ping PC tetangganya, tapi tidak bisa keluar ke jaringan lain atau internet.',
            'bukti' => "C:\\> ipconfig\n   IPv4 Address. . . . . : 192.168.1.20\n   Subnet Mask . . . . . : 255.255.255.0\n   Default Gateway . . . : 192.168.2.1\n\nC:\\> ping 192.168.1.15\nReply from 192.168.1.15: bytes=32 time<1ms",
            'benar' => 'Default gateway berada di network yang berbeda dari IP PC',
            'salah' => ['Kartu jaringan rusak', 'DHCP server kehabisan IP', 'Kabel crossover terpasang di tempat yang salah'],
            'penjelasan' => 'Dengan mask /24, PC ada di 192.168.1.0. Gateway 192.168.2.1 ada di network lain, jadi PC tidak bisa menjangkaunya. Karena itu hanya perangkat satu network yang bisa di-ping.',
        ],
        [
            'judul' => 'Peringatan IP conflict',
            'cerita' => 'Dua PC di lab muncul pesan "There is an IP address conflict". Koneksi keduanya putus-nyambung.',
            'bukti' => "PC-LAB-03: 192.168.10.25\nPC-LAB-07: 192.168.10.25\n\nSystem: There is an IP address conflict with another system on the network.",
            'benar' => 'Dua perangkat memakai alamat IP yang sama',
            'salah' => ['Switch kekurangan port', 'Kabel melebihi 100 meter', 'Subnet mask terlalu besar'],
            'penjelasan' => 'Setiap perangkat dalam satu network harus punya IP unik. Biasanya terjadi ketika ada IP statis yang bentrok dengan IP yang dibagikan DHCP, atau dua IP statis yang sama.',
        ],
        [
            'judul' => 'Satu lantai mati semua',
            'cerita' => 'Semua PC di lantai 2 tiba-tiba tidak bisa terhubung ke server di lantai 1. PC di lantai 1 aman.',
            'bukti' => "Lantai 2: 12 PC, semua lampu LAN menyala\nSwitch lantai 2: lampu uplink (port ke lantai 1) MATI\nSwitch lantai 1: port ke lantai 2 MATI",
            'benar' => 'Kabel uplink antara switch lantai 2 dan lantai 1 bermasalah',
            'salah' => ['Semua 12 kartu jaringan rusak bersamaan', 'DNS server salah', 'Semua PC punya IP yang sama'],
            'penjelasan' => 'Masalah yang menimpa banyak perangkat sekaligus biasanya ada di titik bersama. PC menyala berarti masing-masing ke switch lantai 2 aman, yang terputus adalah jalur uplink yang menghubungkan ke lantai 1.',
        ],
        [
            'judul' => 'Wi-Fi ada, internet tidak',
            'cerita' => 'HP tersambung ke Wi-Fi sekolah, tapi muncul tulisan "tanpa internet". Teman satu kelas juga mengalami hal yang sama.',
            'bukti' => "C:\\> ping 192.168.0.1   (router)\nReply from 192.168.0.1: time=2ms\n\nC:\\> ping 8.8.8.8\nRequest timed out.\nRequest timed out.",
            'benar' => 'Router tidak punya koneksi ke ISP (masalah di sisi WAN)',
            'salah' => ['Password Wi-Fi salah', 'Kartu Wi-Fi di HP rusak', 'Subnet mask HP salah'],
            'penjelasan' => 'Ping ke router berhasil, jadi jaringan lokal baik-baik saja. Ping ke internet gagal untuk semua orang, artinya jalur dari router ke ISP yang bermasalah.',
        ],
        [
            'judul' => 'Beda subnet tanpa router',
            'cerita' => 'Dua PC disambung ke satu switch yang sama. PC A tidak bisa ping PC B.',
            'bukti' => "PC A: 192.168.1.10 / 255.255.255.0\nPC B: 192.168.2.10 / 255.255.255.0\n\nC:\\> ping 192.168.2.10\nDestination host unreachable.",
            'benar' => 'Keduanya berada di network berbeda dan tidak ada router yang menghubungkan',
            'salah' => ['Kabel dari PC B kurang panjang', 'Switch tidak mendukung ping', 'Nama PC B terlalu panjang'],
            'penjelasan' => 'Switch hanya meneruskan trafik dalam satu network. PC A di 192.168.1.0/24 dan PC B di 192.168.2.0/24, sehingga untuk saling bicara perlu router, atau cukup samakan network-nya.',
        ],
        [
            'judul' => 'Lampu nyala, tapi lambat dan putus-putus',
            'cerita' => 'Kabel hasil crimping siswa terdeteksi tersambung dan lampu LAN menyala, tapi kecepatannya hanya 10 Mbps dan sering putus. Warna kabel di kedua ujung sama-sama diurutkan "asal berpasangan".',
            'bukti' => "Link speed: 10 Mbps Half Duplex\nPacket loss saat ping 100 paket: 38%\nUrutan ujung A: oranye, putih-oranye, hijau, putih-hijau, biru, putih-biru, coklat, putih-coklat",
            'benar' => 'Urutan warna tidak mengikuti standar T568A/B sehingga pasangan kabel twisted pair tidak benar',
            'salah' => ['Router kehabisan IP', 'DNS cache penuh', 'Port 443 diblokir'],
            'penjelasan' => 'Standar T568A/B mengatur pin mana yang berpasangan sesuai lilitan kabel. Kalau urutan dilanggar, pasangan terbelah (split pair) dan sinyal saling mengganggu. Link masih bisa menyala tapi turun ke kecepatan rendah dan banyak paket hilang.',
        ],
        [
            'judul' => 'Ping bisa, website tidak',
            'cerita' => 'Server web sekolah bisa di-ping dari semua PC, tapi halaman webnya tidak bisa dibuka dari mana pun.',
            'bukti' => "C:\\> ping 192.168.1.50\nReply from 192.168.1.50: time<1ms\n\nC:\\> telnet 192.168.1.50 80\nConnecting To 192.168.1.50...Could not open connection on port 80.",
            'benar' => 'Port 80 di server tertutup oleh firewall atau layanan web belum berjalan',
            'salah' => ['Kabel server putus', 'Server tidak punya alamat IP', 'Switch mati'],
            'penjelasan' => 'Ping membuktikan server hidup dan jalurnya normal. Yang gagal hanya koneksi ke port 80 (HTTP), jadi layanan web-nya mati atau diblokir firewall.',
        ],
        [
            'judul' => 'Subnet mask terlalu sempit',
            'cerita' => 'PC kasir tidak bisa menjangkau router yang sebenarnya terletak persis di sebelahnya dalam satu LAN.',
            'bukti' => "PC kasir : 192.168.1.10 / 255.255.255.252\nGateway   : 192.168.1.1\n\nC:\\> ping 192.168.1.1\nDestination host unreachable.",
            'benar' => 'Subnet mask /30 membuat PC menganggap gateway berada di network yang berbeda',
            'salah' => ['Kabel UTP kurang panjang', 'Router belum dikasih password', 'DNS server mati'],
            'penjelasan' => 'Dengan /30, blok yang berisi 192.168.1.10 adalah .8 sampai .11, sedangkan gateway .1 ada di blok lain. PC mengira gateway "di luar" dan tidak mengirim paket langsung ke sana.',
        ],
        [
            'judul' => 'Kabel terlalu panjang',
            'cerita' => 'Kamera CCTV di gudang belakang sering putus. Teknisi tadi menarik kabel UTP sepanjang 160 meter dari switch ke kamera tanpa perangkat penguat.',
            'bukti' => "Jarak kabel : 160 m\nLink       : naik-turun tiap beberapa menit\nIP kamera  : benar, gateway benar, tidak ada konflik",
            'benar' => 'Panjang kabel UTP melebihi batas 100 meter sehingga sinyal melemah',
            'salah' => ['Subnet mask kamera salah', 'DNS kamera kosong', 'Kamera memakai kabel crossover'],
            'penjelasan' => 'Batas panjang segmen Ethernet pada kabel UTP adalah sekitar 100 meter. Lebih dari itu sinyal melemah dan link jadi tidak stabil. Solusinya pakai switch tambahan (repeater), atau gunakan fiber optic.',
        ],
    ];

    private static function mulaiDetektif(): array
    {
        $ids = array_rand(self::KASUS, 6);
        shuffle($ids);

        $soal = [];
        $kunci = ['benar' => [], 'soal' => []];

        foreach ($ids as $id) {
            $k = self::KASUS[$id];
            [$opsi, $idx] = self::kocok($k['benar'], $k['salah']);

            $soal[] = [
                'judul' => $k['judul'], 'cerita' => $k['cerita'], 'bukti' => $k['bukti'],
                'teks' => 'Apa penyebab paling mungkin?', 'pilihan' => $opsi,
            ];
            $kunci['benar'][] = $idx;
            $kunci['soal'][] = ['judul' => $k['judul'], 'pilihan' => $opsi, 'penjelasan' => $k['penjelasan']];
        }

        return [['soal' => $soal, 'detik' => 0], $kunci];
    }

    // ------------------------------------------------------------------
    // 3. SUBNET RACER
    // ------------------------------------------------------------------

    private static function mulaiSubnet(): array
    {
        $jenis = ['kelas', 'host', 'mask', 'network', 'broadcast', 'host', 'network', 'broadcast'];
        shuffle($jenis);

        $soal = [];
        $kunci = ['benar' => [], 'soal' => []];

        foreach ($jenis as $j) {
            [$teks, $benar, $salah, $penjelasan, $tetap] = self::soalSubnet($j);

            // Soal kelas IP memakai urutan pilihan tetap (A, B, C, D)
            if ($tetap) {
                $opsi = $tetap;
                $idx = array_search($benar, $opsi, true);
            } else {
                [$opsi, $idx] = self::kocok($benar, $salah);
            }

            $soal[] = ['judul' => null, 'cerita' => null, 'bukti' => null, 'teks' => $teks, 'pilihan' => $opsi];
            $kunci['benar'][] = $idx;
            $kunci['soal'][] = ['judul' => $teks, 'pilihan' => $opsi, 'penjelasan' => $penjelasan];
        }

        return [['soal' => $soal, 'detik' => 20], $kunci];
    }

    private static function mask(int $p): int
    {
        return (0xFFFFFFFF << (32 - $p)) & 0xFFFFFFFF;
    }

    /** IP acak yang valid sebagai host (bukan alamat network atau broadcast) untuk prefix $p. */
    private static function ipAcak(int $p): array
    {
        $mask = self::mask($p);

        do {
            $ip = match (random_int(0, 2)) {
                0 => [192, 168, random_int(0, 255), random_int(1, 254)],
                1 => [10, random_int(0, 255), random_int(0, 255), random_int(1, 254)],
                default => [172, random_int(16, 31), random_int(0, 255), random_int(1, 254)],
            };
            $n = ip2long(implode('.', $ip));
            $net = $n & $mask;
            $bc = $net | (~$mask & 0xFFFFFFFF);
        } while ($n === $net || $n === $bc);

        return [$n, $net, $bc];
    }

    /** Daftar angka IP menjadi teks, membuang yang di luar rentang 32 bit. */
    private static function ipTeks(array $angka): array
    {
        return array_map(
            'long2ip',
            array_filter($angka, fn ($x) => $x >= 0 && $x <= 0xFFFFFFFF)
        );
    }

    /** @return array [teks soal, jawaban benar, pengecoh, penjelasan, pilihan tetap atau null] */
    private static function soalSubnet(string $jenis): array
    {
        switch ($jenis) {
            case 'kelas':
                $kelas = ['A' => [1, 126], 'B' => [128, 191], 'C' => [192, 223], 'D' => [224, 239]];
                $k = array_rand($kelas);
                $ip = random_int(...$kelas[$k]) . '.' . random_int(0, 255) . '.' . random_int(0, 255) . '.' . random_int(1, 254);
                $o = (int) explode('.', $ip)[0];
                [$a, $b] = $kelas[$k];

                return [
                    "IP $ip termasuk kelas berapa?",
                    "Kelas $k" . ($k === 'D' ? ' (multicast)' : ''),
                    [],
                    "Lihat oktet pertama: $o berada di rentang $a sampai $b, itu kelas $k. Rentang kelas A: 1-126, B: 128-191, C: 192-223, D: 224-239.",
                    ['Kelas A', 'Kelas B', 'Kelas C', 'Kelas D (multicast)'],
                ];

            case 'host':
                $p = random_int(24, 30);
                $h = 32 - $p;
                $benar = 2 ** $h - 2;

                return [
                    "Berapa jumlah host valid pada jaringan /$p?",
                    (string) $benar,
                    [2 ** $h, 2 ** $h - 1, 2 ** ($h + 1) - 2, 2 ** ($h - 1) - 2],
                    "/$p berarti ada $h bit host. Jumlah host valid = 2^$h - 2 = $benar, dikurangi 2 karena satu alamat dipakai sebagai network dan satu sebagai broadcast.",
                    null,
                ];

            case 'mask':
                $p = random_int(24, 30);
                $cand = array_filter([$p - 2, $p - 1, $p + 1, $p + 2], fn ($x) => $x >= 8 && $x <= 32);

                return [
                    "Berapa subnet mask untuk /$p?",
                    long2ip(self::mask($p)),
                    array_map(fn ($x) => long2ip(self::mask($x)), $cand),
                    "/$p artinya $p bit pertama bernilai 1, sisanya 0. Jadi maskernya " . long2ip(self::mask($p)) . '.',
                    null,
                ];

            case 'network':
                $p = random_int(25, 29);
                [$n, $net, $bc] = self::ipAcak($p);
                $blok = 2 ** (32 - $p);

                return [
                    'Alamat network dari ' . long2ip($n) . "/$p adalah...",
                    long2ip($net),
                    self::ipTeks([$bc, $n, $net + 1, $net + $blok, $net - $blok, $bc - 1]),
                    "Alamat network = IP AND mask. Ukuran blok /$p adalah $blok alamat, jadi " . long2ip($n) . ' masuk blok ' . long2ip($net) . ' sampai ' . long2ip($bc) . '. Alamat pertama blok itulah alamat network.',
                    null,
                ];

            default: // broadcast
                $p = random_int(25, 29);
                [$n, $net, $bc] = self::ipAcak($p);
                $blok = 2 ** (32 - $p);

                return [
                    'Alamat broadcast dari ' . long2ip($n) . "/$p adalah...",
                    long2ip($bc),
                    self::ipTeks([$net, $bc - 1, $bc + 1, $n, $bc + $blok]),
                    "Ukuran blok /$p adalah $blok alamat, jadi " . long2ip($n) . ' masuk blok ' . long2ip($net) . ' sampai ' . long2ip($bc) . '. Alamat terakhir blok itulah alamat broadcast.',
                    null,
                ];
        }
    }

    // ------------------------------------------------------------------
    // PENILAIAN KUIS (dipakai Detektif Jaringan dan Subnet Racer)
    // ------------------------------------------------------------------

    private static function nilaiKuis(array $kunci, array $jawaban): array
    {
        $total = count($kunci['benar']);
        $benar = 0;
        $ulasan = [];

        foreach ($kunci['benar'] as $i => $idx) {
            $s = $kunci['soal'][$i];
            $j = $jawaban[$i] ?? null;
            $ok = is_int($j) && $j === $idx;
            $benar += $ok ? 1 : 0;

            $kamu = is_int($j) && isset($s['pilihan'][$j]) ? $s['pilihan'][$j] : null;
            $ket = ($ok ? '' : ($kamu === null ? 'Waktu habis atau tidak dijawab. ' : "Jawabanmu: $kamu. "))
                . 'Jawaban tepat: ' . $s['pilihan'][$idx] . '. ' . $s['penjelasan'];

            $ulasan[] = ['judul' => $s['judul'], 'ok' => $ok, 'keterangan' => $ket];
        }

        $skor = (int) round(100 * $benar / max(1, $total));

        return [
            'skor' => $skor,
            'lulus' => $skor >= self::NILAI_LULUS,
            'ringkas' => "$benar dari $total soal benar.",
            'ulasan' => $ulasan,
        ];
    }

    // ------------------------------------------------------------------
    // 4. PASANGKAN KARTU TKJ (kartu memori, satu level = satu materi)
    // ------------------------------------------------------------------
    // Tiap level mengambil kartu dari satu materi di kurikulum TKJ (kelas X, XI, XII).
    // 'bank'   = [istilah, ciri/arti, catatan belajar]. Teks kartu dibuat singkat supaya muat.
    // 'pasang' = jumlah pasangan yang dimainkan. Bank boleh lebih banyak, jadi isi kartu berganti tiap main.
    // Aturan khusus tiap level supaya alur mainnya berbeda. Semua batas dihitung dari jumlah pasangan level itu.
    //   'intip'   = pengali waktu intip di awal (1 = normal, 0 = tanpa intip)
    //   'gerak'   = batas langkah = jumlah pasangan x angka ini
    //   'waktu'   = batas waktu (detik) = jumlah pasangan x angka ini
    //   'jebakan' = jumlah kartu jebakan (tidak punya pasangan; membukanya menambah 1 langkah hukuman)
    private const PORT_ATURAN = [
        1  => ['tema' => 'Latihan'],
        2  => ['tema' => 'Intip Kilat', 'intip' => 0.5],
        3  => ['tema' => 'Batas Langkah', 'gerak' => 3.5],
        4  => ['tema' => 'Awas Jebakan', 'jebakan' => 1],
        5  => ['tema' => 'Lawan Waktu', 'waktu' => 16],
        6  => ['tema' => 'Kilat dan Hemat', 'intip' => 0.5, 'gerak' => 3],
        7  => ['tema' => 'Jebakan Ganda', 'jebakan' => 2, 'gerak' => 4],
        8  => ['tema' => 'Tanpa Intip', 'intip' => 0, 'gerak' => 4.5],
        9  => ['tema' => 'Cepat dan Waspada', 'waktu' => 12, 'jebakan' => 1],
        10 => ['tema' => 'Mata Elang', 'intip' => 0.5, 'gerak' => 3, 'waktu' => 14],
        11 => ['tema' => 'Boss Akhir', 'intip' => 0.5, 'gerak' => 3.2, 'waktu' => 14, 'jebakan' => 2],
    ];

    // Langkah hukuman tambahan tiap kali membuka kartu jebakan
    private const PORT_PENALTI_JEBAKAN = 1;

    // [ikon, nama] kartu jebakan, dipakai bergantian
    private const PORT_JEBAKAN = [['🦠', 'Virus'], ['🐛', 'Bug'], ['💣', 'Malware'], ['🔌', 'Korslet']];

    private const PORT_LEVEL = [
        1 => ['judul' => 'Pengenalan Jaringan Komputer', 'kelas' => 'X', 'ikon' => '🌐', 'pasang' => 5, 'label' => ['Jenis', 'Ciri'], 'bank' => [
            ['LAN', 'Satu ruangan atau gedung', 'Local Area Network: jangkauan terbatas, misalnya satu gedung sekolah.'],
            ['MAN', 'Satu kota', 'Metropolitan Area Network mencakup satu kota.'],
            ['WAN', 'Antarkota atau antarnegara', 'Wide Area Network. Internet adalah WAN terbesar.'],
            ['PAN', 'Beberapa meter, misal Bluetooth', 'Personal Area Network menghubungkan perangkat dalam jarak dekat.'],
            ['Client-Server', 'Ada server yang melayani', 'Server khusus melayani permintaan dari client.'],
            ['Peer-to-Peer', 'Semua komputer setara', 'Setiap komputer bisa menjadi client sekaligus server.'],
        ]],
        2 => ['judul' => 'Topologi Jaringan', 'kelas' => 'X', 'ikon' => '🕸️', 'pasang' => 5, 'label' => ['Topologi', 'Ciri'], 'bank' => [
            ['Bus', 'Satu kabel utama', 'Hemat kabel, tetapi jika kabel utama putus seluruh jaringan terganggu.'],
            ['Star', 'Terhubung ke switch pusat', 'Paling banyak dipakai di LAN. Gangguan satu kabel tidak mematikan jaringan.'],
            ['Ring', 'Melingkar, data satu arah', 'Lalu lintas teratur, tetapi satu titik putus dapat mengganggu seluruh jaringan.'],
            ['Mesh', 'Saling terhubung langsung', 'Sangat andal karena banyak jalur alternatif, tetapi mahal dan rumit.'],
            ['Tree', 'Gabungan star bertingkat', 'Cocok untuk jaringan besar yang terbagi per bagian atau per lantai.'],
            ['Topologi', 'Susunan perangkat dan kabel', 'Cara perangkat dalam jaringan disusun dan dihubungkan.'],
        ]],
        3 => ['judul' => 'Perangkat Jaringan', 'kelas' => 'X', 'ikon' => '🔀', 'pasang' => 6, 'label' => ['Perangkat', 'Fungsi'], 'bank' => [
            ['NIC', 'Kartu jaringan di komputer', 'Setiap NIC punya alamat fisik unik yang disebut MAC address.'],
            ['Hub', 'Meneruskan ke semua port', 'Tidak memilih tujuan, sehingga boros dan kurang aman.'],
            ['Switch', 'Meneruskan sesuai MAC address', 'Lebih efisien daripada hub karena hanya mengirim ke port tujuan.'],
            ['Router', 'Menghubungkan dua jaringan', 'Menentukan jalur paket berdasarkan alamat IP.'],
            ['Access Point', 'Memancarkan Wi-Fi', 'Agar perangkat bisa terhubung tanpa kabel.'],
            ['Modem', 'Menyambung ke penyedia internet', 'Mengubah sinyal dari ISP agar bisa dipakai di jaringan kita.'],
            ['Repeater', 'Menguatkan sinyal', 'Supaya jangkauan jaringan bisa lebih jauh.'],
            ['Kabel UTP', 'Konektor RJ-45 untuk LAN', 'Media transmisi yang umum di jaringan LAN.'],
            ['Fiber optik', 'Mengirim data berupa cahaya', 'Cepat dan tahan gangguan listrik, cocok untuk jarak jauh.'],
        ]],
        4 => ['judul' => 'Model OSI dan TCP/IP', 'kelas' => 'X', 'ikon' => '📚', 'pasang' => 6, 'label' => ['Lapisan', 'Fungsi'], 'bank' => [
            ['Application', 'Antarmuka layanan (HTTP, DNS)', 'Lapisan paling atas, tempat layanan yang dipakai pengguna.'],
            ['Presentation', 'Format, enkripsi, kompresi', 'Mengatur bentuk data agar bisa dipahami kedua sisi.'],
            ['Session', 'Membuka dan menutup sesi', 'Mengelola sesi komunikasi antar perangkat.'],
            ['Transport', 'TCP atau UDP', 'Pengiriman antar-proses. Datanya disebut segmen.'],
            ['Network', 'Alamat IP dan router', 'Pengalamatan logika dan pemilihan jalur. Datanya disebut paket.'],
            ['Data Link', 'Alamat MAC dan switch', 'Pengiriman antar perangkat terdekat. Datanya disebut frame.'],
            ['Physical', 'Sinyal, kabel, konektor', 'Lapisan paling bawah.'],
        ]],
        5 => ['judul' => 'Pengalamatan IP Dasar (IPv4)', 'kelas' => 'X', 'ikon' => '🔢', 'pasang' => 6, 'label' => ['Istilah', 'Arti'], 'bank' => [
            ['Kelas A', 'Oktet pertama 1–126', 'Subnet mask bawaan 255.0.0.0.'],
            ['Kelas B', 'Oktet pertama 128–191', 'Subnet mask bawaan 255.255.0.0.'],
            ['Kelas C', 'Oktet pertama 192–223', 'Subnet mask bawaan 255.255.255.0.'],
            ['IPv4', '32 bit, empat oktet', 'Ditulis desimal dipisah titik, tiap oktet bernilai 0 sampai 255.'],
            ['Subnet mask', 'Pemisah network dan host', 'Menentukan bagian alamat untuk jaringan dan bagian untuk perangkat.'],
            ['Gateway', 'Pintu keluar ke jaringan lain', 'Alamat router yang dipakai untuk keluar, termasuk ke internet.'],
            ['IP privat', 'Hanya untuk jaringan lokal', 'Contohnya 192.168.x.x. Alamat privat tidak dirutekan di internet.'],
        ]],
        6 => ['judul' => 'Komponen Utama Komputer', 'kelas' => 'X', 'ikon' => '🖥️', 'pasang' => 6, 'label' => ['Komponen', 'Fungsi'], 'bank' => [
            ['CPU', 'Otak komputer, menjalankan instruksi', 'Processor menjalankan instruksi dan menjadi otak komputer.'],
            ['RAM', 'Memori sementara, hilang saat mati', 'Menyimpan data dan program yang sedang dipakai.'],
            ['SSD', 'Penyimpanan permanen, jauh lebih cepat', 'SSD jauh lebih cepat daripada HDD.'],
            ['HDD', 'Penyimpanan permanen, lebih lambat', 'Menyimpan data secara permanen, tetapi lebih lambat daripada SSD.'],
            ['Motherboard', 'Menghubungkan semua komponen', 'Papan utama tempat komponen dipasang dan saling terhubung.'],
            ['Power Supply', 'Mengubah listrik AC jadi DC', 'Memberi tegangan DC yang dibutuhkan komponen.'],
            ['Keyboard', 'Perangkat input', 'Input memasukkan data ke komputer, seperti keyboard dan mouse.'],
            ['Monitor', 'Perangkat output', 'Output menampilkan hasil pengolahan, seperti monitor dan printer.'],
        ]],
        7 => ['judul' => 'Subnetting dan VLSM', 'kelas' => 'XI', 'ikon' => '✂️', 'pasang' => 6, 'label' => ['Prefix', 'Jumlah host'], 'bank' => [
            ['/24', '254 host', '8 bit host: 2^8 − 2 = 254.'],
            ['/25', '126 host', '7 bit host: 2^7 − 2 = 126.'],
            ['/26', '62 host', '6 bit host: 2^6 − 2 = 62 (mask 255.255.255.192).'],
            ['/27', '30 host', '5 bit host: 2^5 − 2 = 30.'],
            ['/28', '14 host', '4 bit host: 2^4 − 2 = 14.'],
            ['/29', '6 host', '3 bit host: 2^3 − 2 = 6.'],
            ['/30', '2 host', '2 bit host: 2^2 − 2 = 2. Cocok untuk link antar-router pada VLSM.'],
        ]],
        8 => ['judul' => 'Routing Statis dan VLAN', 'kelas' => 'XI', 'ikon' => '🧭', 'pasang' => 6, 'label' => ['Istilah', 'Arti'], 'bank' => [
            ['Routing statis', 'Rute diisi manual admin', 'Sederhana dan ringan, tetapi tidak menyesuaikan diri jika jalur putus.'],
            ['Routing dinamis', 'Router bertukar rute otomatis', 'Cocok untuk jaringan besar, tetapi konfigurasinya lebih kompleks.'],
            ['RIP dan OSPF', 'Protokol routing dinamis', 'Dipakai router untuk saling bertukar informasi rute.'],
            ['VLAN', 'Satu switch jadi beberapa jaringan logika', 'Setiap VLAN adalah satu broadcast domain.'],
            ['Port access', 'Membawa satu VLAN', 'Dipakai untuk menghubungkan perangkat pengguna.'],
            ['Port trunk', 'Membawa banyak VLAN (802.1Q)', 'Dipakai antar-switch.'],
            ['Inter-VLAN routing', 'Butuh router atau switch layer 3', 'Tanpa itu, perangkat di VLAN berbeda tidak bisa saling berhubungan.'],
        ]],
        9 => ['judul' => 'DHCP dan DNS Server', 'kelas' => 'XI', 'ikon' => '📡', 'pasang' => 7, 'label' => ['Istilah', 'Arti'], 'bank' => [
            ['Discover', 'Client mencari server DHCP', 'Tahap 1 proses DORA.'],
            ['Offer', 'Server menawarkan alamat IP', 'Tahap 2 proses DORA.'],
            ['Request', 'Client meminta IP yang ditawarkan', 'Tahap 3 proses DORA.'],
            ['Acknowledge', 'Server mengonfirmasi, IP resmi dipakai', 'Tahap 4 proses DORA.'],
            ['Lease time', 'Lama IP dipinjamkan', 'Alamat IP dipinjamkan dalam jangka waktu tertentu.'],
            ['DNS', 'Nama domain jadi IP (port 53)', 'DNS menerjemahkan nama domain menjadi alamat IP.'],
            ['Record A', 'Nama ke alamat IPv4', 'Untuk IPv6 dipakai record AAAA.'],
            ['Record MX', 'Server penerima email', 'Menunjukkan server yang menerima email untuk domain.'],
            ['Record CNAME', 'Nama alias ke nama lain', 'Membuat alias yang menunjuk ke nama lain.'],
        ]],
        10 => ['judul' => 'Pengenalan WAN dan VPN', 'kelas' => 'XI', 'ikon' => '🛡️', 'pasang' => 6, 'label' => ['Istilah', 'Arti'], 'bank' => [
            ['Leased line', 'Jalur sewa khusus', 'Salah satu teknologi WAN untuk menghubungkan lokasi berjauhan.'],
            ['MPLS', 'Layanan WAN dari operator', 'Pilihan WAN yang disediakan operator.'],
            ['Metro Ethernet', 'Ethernet antar-lokasi satu kota', 'Salah satu pilihan WAN yang umum dipakai.'],
            ['VPN', 'Terowongan terenkripsi lewat internet', 'Biayanya jauh lebih murah dibanding jalur sewa.'],
            ['Site-to-site', 'Menyambung kantor ke kantor', 'Menghubungkan jaringan kantor dengan jaringan kantor lain.'],
            ['Remote access', 'Satu pengguna ke jaringan kantor', 'Misalnya karyawan yang bekerja dari rumah.'],
            ['IPsec · OpenVPN', 'Protokol VPN yang umum', 'WireGuard juga termasuk protokol VPN yang umum.'],
        ]],
        11 => ['judul' => 'VoIP dan Keamanan Jaringan', 'kelas' => 'XII', 'ikon' => '🔐', 'pasang' => 8, 'label' => ['Istilah', 'Arti'], 'bank' => [
            ['VoIP', 'Suara dikirim sebagai paket data', 'Panggilan telepon yang memakai jaringan IP.'],
            ['SIP', 'Memulai dan mengakhiri panggilan', 'Session Initiation Protocol.'],
            ['RTP', 'Membawa data suara', 'Real-time Transport Protocol.'],
            ['IP PBX', 'Mengatur panggilan, mis. Asterisk', 'Mengatur pembuatan dan perpindahan panggilan.'],
            ['Jitter', 'Variasi keterlambatan paket', 'Bersama latency dan packet loss, memengaruhi kualitas suara.'],
            ['QoS', 'Memprioritaskan paket suara', 'Membantu menjaga kualitas panggilan.'],
            ['Confidentiality', 'Data hanya dibaca yang berhak', 'Salah satu prinsip CIA.'],
            ['Integrity', 'Data tidak diubah tanpa izin', 'Salah satu prinsip CIA.'],
            ['Availability', 'Layanan selalu bisa diakses', 'Salah satu prinsip CIA.'],
            ['Firewall', 'Menyaring lalu lintas dengan aturan', 'Aturan bisa berdasarkan alamat, port, dan protokol.'],
            ['Phishing', 'Menipu agar data pribadi diserahkan', 'Ancaman umum pada keamanan jaringan.'],
            ['DDoS', 'Membanjiri layanan sampai tak bisa diakses', 'Ancaman umum pada keamanan jaringan.'],
        ]],
    ];

    /** Aturan lengkap satu level; batas langkah dan waktu dihitung dari jumlah pasangan. */
    public static function portAturan(int $level, int $pasang): array
    {
        $a = self::PORT_ATURAN[$level] ?? [];
        $dasar = (int) ceil(2 + $pasang * 0.5); // lama intip normal (detik)
        $kali = $a['intip'] ?? 1;

        $hasil = [
            'tema'    => $a['tema'] ?? 'Latihan',
            'intip'   => $kali > 0 ? max(1, (int) ceil($dasar * $kali)) : 0,
            'gerak'   => isset($a['gerak']) ? (int) ceil($pasang * $a['gerak']) : null,
            'waktu'   => isset($a['waktu']) ? (int) ($pasang * $a['waktu']) : null,
            'jebakan' => (int) ($a['jebakan'] ?? 0),
        ];

        $chip = [];
        if ($hasil['intip'] === 0) {
            $chip[] = '🙈 Tanpa intip';
        } elseif ($kali < 1) {
            $chip[] = '👀 Intip kilat';
        }
        if ($hasil['gerak'] !== null) {
            $chip[] = '👣 Maks ' . $hasil['gerak'] . ' langkah';
        }
        if ($hasil['waktu'] !== null) {
            $chip[] = '⏱ ' . $hasil['waktu'] . ' detik';
        }
        if ($hasil['jebakan'] > 0) {
            $chip[] = '🦠 ' . $hasil['jebakan'] . ' jebakan';
        }
        $hasil['chip'] = $chip;

        return $hasil;
    }

    private static function portPasang(array $c): int
    {
        return min($c['pasang'], count($c['bank']));
    }

    /** Info level untuk layar pemilihan level di browser. */
    public static function portLevelInfo(): array
    {
        $o = [];
        foreach (self::PORT_LEVEL as $lv => $c) {
            $n = self::portPasang($c);
            $a = self::portAturan($lv, $n);
            $o[] = [
                'level' => $lv, 'judul' => $c['judul'], 'kelas' => $c['kelas'], 'ikon' => $c['ikon'], 'pasang' => $n,
                'aturan' => ['tema' => $a['tema'], 'chip' => $a['chip']],
            ];
        }

        return $o;
    }

    private static function mulaiPort(int $level): array
    {
        $level = isset(self::PORT_LEVEL[$level]) ? $level : 1;
        $c = self::PORT_LEVEL[$level];
        $n = self::portPasang($c);
        $aturan = self::portAturan($level, $n);

        $ids = (array) array_rand($c['bank'], $n);
        shuffle($ids);

        $kartu = [];
        $info = [];
        foreach ($ids as $p => $id) {
            [$istilah, $arti, $catatan] = $c['bank'][$id];
            $kartu[] = ['teks' => $istilah, 'jenis' => $c['label'][0], 'pasang' => $p];
            $kartu[] = ['teks' => $arti, 'jenis' => $c['label'][1], 'pasang' => $p];
            $info[$p] = ['judul' => "$istilah = $arti", 'keterangan' => $catatan];
        }

        // Kartu jebakan: tidak punya pasangan (nilai 'pasang' negatif dan unik, jadi tidak pernah cocok)
        for ($j = 0; $j < $aturan['jebakan']; $j++) {
            [$ikon, $nama] = self::PORT_JEBAKAN[$j % count(self::PORT_JEBAKAN)];
            $kartu[] = ['teks' => $nama, 'jenis' => 'Jebakan', 'pasang' => -($j + 1), 'jebakan' => true, 'ikon' => $ikon];
        }

        shuffle($kartu);
        $jebakan = [];
        foreach ($kartu as $i => $k) {
            $kartu[$i]['id'] = $i;
            if (! empty($k['jebakan'])) {
                $jebakan[] = $i;
            }
        }

        $meta = [
            'judul' => $c['judul'], 'kelas' => $c['kelas'], 'ikon' => $c['ikon'], 'label' => $c['label'],
            'pasang' => $n, 'tema' => $aturan['tema'], 'chip' => $aturan['chip'],
            'intip' => $aturan['intip'], // detik untuk menghafal sebelum kartu ditutup (0 = tanpa intip)
            'gerak' => $aturan['gerak'], 'waktu' => $aturan['waktu'], 'jebakan' => $aturan['jebakan'],
        ];

        return [
            ['kartu' => $kartu, 'info' => $info, 'meta' => $meta],
            [
                'pasang' => array_column($kartu, 'pasang'), 'info' => $info, 'jebakan' => $jebakan,
                'batas_gerak' => $aturan['gerak'], 'batas_waktu' => $aturan['waktu'], 'intip' => $aturan['intip'],
            ],
        ];
    }

    private static function nilaiPort(array $kunci, array $jawaban): array
    {
        $pasang = $kunci['pasang'];
        $jebakan = array_flip($kunci['jebakan'] ?? []);
        $nyata = count($pasang) - count($jebakan); // jumlah kartu yang punya pasangan
        $jumlah = intdiv($nyata, 2);
        $batasGerak = $kunci['batas_gerak'] ?? null;
        $batasWaktu = $kunci['batas_waktu'] ?? null;
        $detik = $kunci['detik'] ?? null; // waktu sebenarnya sejak mulai, diisi controller dari jam server
        $jawaban = array_values($jawaban);
        $gerak = 0;
        $kena = 0;
        $cocok = [];
        $beruntun = 0;
        $combo = 0;
        $habisLangkah = false;
        $valid = count($jawaban) % 2 === 0 && count($jawaban) <= 400;

        // Mainkan ulang semua langkah di server dan pastikan tidak ada yang janggal.
        for ($i = 0; $valid && $i < count($jawaban); $i += 2) {
            $a = $jawaban[$i];
            $b = $jawaban[$i + 1];

            if (! is_int($a) || ! is_int($b) || $a === $b || ! isset($pasang[$a], $pasang[$b]) || isset($cocok[$a]) || isset($cocok[$b])) {
                $valid = false;
                break;
            }

            $gerak++;
            if (isset($jebakan[$a]) || isset($jebakan[$b])) {
                $gerak += self::PORT_PENALTI_JEBAKAN;
                $kena++;
                $beruntun = 0;
            } elseif ($pasang[$a] === $pasang[$b]) {
                $cocok[$a] = $cocok[$b] = true;
                $combo = max($combo, ++$beruntun);
            } else {
                $beruntun = 0;
            }

            // Langkah melewati batas: permainan berakhir di sini
            if ($batasGerak !== null && $gerak > $batasGerak) {
                $habisLangkah = true;
                break;
            }
        }

        // Waktu dicek dari jam server. Ada kelonggaran untuk layar pembuka, waktu intip, dan koneksi.
        $telat = $batasWaktu !== null && $detik !== null && $detik > $batasWaktu + ($kunci['intip'] ?? 0) + 10;

        // Level dianggap menang kalau semua kartu berpasangan ketemu dalam batas yang berlaku, berapa pun skornya.
        // Skor hanya menentukan bintang (80+ = 2, 90+ = 3) dan bonus XP sempurna.
        $selesai = $valid && ! $habisLangkah && ! $telat && count($cocok) === $nyata;
        // Makin banyak pasangan, makin kecil pengurangan per langkah tambahan (6 pasangan = 5 poin).
        $penalti = max(2, intdiv(30, max(1, $jumlah)));
        $skor = $selesai ? max(30, min(100, 100 - ($gerak - $jumlah) * $penalti)) : 0;

        $ulasan = array_map(fn ($i) => ['judul' => $i['judul'], 'ok' => true, 'keterangan' => $i['keterangan']], array_values($kunci['info']));

        if ($selesai) {
            $ringkas = "Semua pasangan ketemu dalam $gerak langkah (paling cepat $jumlah). Combo terbaik: {$combo}x."
                . ($kena ? " Kena jebakan {$kena}x (+" . ($kena * self::PORT_PENALTI_JEBAKAN) . ' langkah).' : '');
        } elseif ($habisLangkah || ($valid && $batasGerak !== null && $gerak >= $batasGerak)) {
            $ringkas = "Batas $batasGerak langkah sudah habis sebelum semua pasangan ketemu.";
        } elseif ($telat || ($batasWaktu !== null && $detik !== null && $detik >= $batasWaktu)) {
            $ringkas = 'Waktu habis sebelum semua pasangan ketemu.';
        } else {
            $ringkas = 'Permainan belum selesai atau datanya tidak valid.';
        }

        return [
            'skor' => $skor,
            'lulus' => $selesai,
            'ringkas' => $ringkas,
            'ulasan' => $ulasan,
        ];
    }

    // ------------------------------------------------------------------
    // 5. CARI KATA TKJ (word search)
    // ------------------------------------------------------------------
    // Kotak huruf dan letak kata dibuat di server. Browser hanya menerima kotak
    // hurufnya; setiap pilihan dicek ke server lewat kataCek().

    public const KATA_MAKS_HURUF = 6;
    public const KATA_PENALTI_HURUF = 3;

    // arah = [baris, kolom]. Semua level berupa soal pertanyaan; jawabannya dicari di kotak huruf.
    // sulit = true: jumlah huruf jawaban tidak diberi tahu.
    private const KATA_LEVEL = [
        1 => ['judul' => 'Perangkat Jaringan', 'ukuran' => 10, 'jumlah' => 8, 'sulit' => false,
              'arah' => [[0, 1], [1, 0]]],
        2 => ['judul' => 'Protokol & Layanan', 'ukuran' => 11, 'jumlah' => 9, 'sulit' => false,
              'arah' => [[0, 1], [1, 0], [1, 1]]],
        3 => ['judul' => 'Istilah Jaringan', 'ukuran' => 12, 'jumlah' => 10, 'sulit' => false,
              'arah' => [[0, 1], [1, 0], [1, 1], [0, -1], [-1, 0]]],
        4 => ['judul' => 'Tebak dari Petunjuk', 'ukuran' => 12, 'jumlah' => 8, 'sulit' => true,
              'arah' => [[0, 1], [1, 0], [1, 1], [-1, 1], [0, -1], [-1, 0], [-1, -1], [1, -1]]],
    ];

    private const KATA_BANK = [
        1 => [
            ['ROUTER', 'Perangkat yang menghubungkan dua jaringan atau lebih dan meneruskan paket antar-network.', 'Perangkat apa yang menghubungkan dua jaringan berbeda dan meneruskan paket di antaranya?'],
            ['SWITCH', 'Menghubungkan perangkat dalam satu LAN dan meneruskan data berdasarkan alamat MAC.', 'Perangkat apa yang menghubungkan komputer dalam satu LAN dan meneruskan data berdasarkan alamat MAC?'],
            ['MODEM', 'Mengubah sinyal agar komputer bisa tersambung ke jaringan penyedia internet (ISP).', 'Perangkat apa yang mengubah sinyal agar komputer bisa tersambung ke penyedia internet (ISP)?'],
            ['HUB', 'Penghubung sederhana yang menyiarkan data ke semua port, tanpa memilah tujuan.', 'Perangkat sederhana apa yang menyiarkan data ke semua port tanpa memilah tujuan?'],
            ['SERVER', 'Komputer yang menyediakan layanan, misalnya web atau file, untuk perangkat lain.', 'Komputer apa yang menyediakan layanan, misalnya web atau file, untuk komputer lain?'],
            ['REPEATER', 'Menguatkan sinyal supaya jangkauan jaringan bisa lebih jauh.', 'Perangkat apa yang menguatkan sinyal supaya jangkauan jaringan lebih jauh?'],
            ['BRIDGE', 'Menghubungkan dua segmen jaringan LAN menjadi satu.', 'Perangkat apa yang menyambungkan dua segmen LAN menjadi satu?'],
            ['ANTENA', 'Memancarkan dan menerima sinyal pada jaringan nirkabel.', 'Perangkat apa yang memancarkan dan menerima sinyal pada jaringan nirkabel?'],
            ['TESTER', 'Alat untuk memeriksa apakah kabel LAN hasil crimping sudah tersambung benar.', 'Alat apa yang dipakai untuk mengecek sambungan LAN hasil crimping sudah benar?'],
            ['KONEKTOR', 'Bagian di ujung kabel, misalnya RJ45, yang dipasang lewat proses crimping.', 'Bagian apa di ujung sambungan UTP, seperti RJ45, yang dipasang lewat proses crimping?'],
            ['FIBER', 'Kabel serat optik yang mengirim data memakai cahaya.', 'Jenis penghantar apa yang mengirim data memakai cahaya (serat optik)?'],
            ['NIC', 'Kartu jaringan di komputer yang menjadi pintu masuk koneksi ke LAN.', 'Kartu apa di dalam komputer yang menjadi pintu masuk koneksi ke LAN?'],
            ['KABEL', 'Media penghantar sinyal data secara fisik pada jaringan berkabel.', 'Media fisik apa yang menghantarkan sinyal data antar perangkat jaringan, misalnya jenis UTP?'],
        ],
        2 => [
            ['HTTP', 'Protokol untuk membuka halaman web (port 80).', 'Protokol apa untuk membuka halaman web, memakai port 80?'],
            ['HTTPS', 'Versi HTTP yang aman karena dienkripsi (port 443).', 'Protokol apa untuk membuka web secara aman dengan enkripsi, memakai port 443?'],
            ['DNS', 'Menerjemahkan nama domain menjadi alamat IP (port 53).', 'Layanan apa yang menerjemahkan nama domain menjadi alamat IP (port 53)?'],
            ['DHCP', 'Membagikan alamat IP secara otomatis kepada perangkat di jaringan.', 'Protokol apa yang membagikan alamat IP secara otomatis ke perangkat di jaringan?'],
            ['FTP', 'Protokol untuk mentransfer file antar komputer (port 21).', 'Protokol apa untuk mentransfer file antar komputer, memakai port 21?'],
            ['SSH', 'Remote terminal yang terenkripsi (port 22).', 'Protokol apa untuk remote terminal yang terenkripsi, memakai port 22?'],
            ['SMTP', 'Protokol untuk mengirim email (port 25).', 'Protokol apa yang dipakai untuk mengirim email (port 25)?'],
            ['TELNET', 'Remote terminal tanpa enkripsi (port 23), sudah jarang dipakai.', 'Protokol remote terminal tanpa enkripsi di port 23, yang sudah jarang dipakai, namanya apa?'],
            ['IMAP', 'Protokol untuk membaca email yang tetap tersimpan di server.', 'Protokol apa untuk membaca email yang tetap tersimpan di server?'],
            ['ICMP', 'Protokol di balik perintah ping untuk mengirim pesan kontrol dan kesalahan.', 'Protokol apa di balik perintah ping untuk mengirim pesan kontrol dan kesalahan?'],
            ['TCP', 'Protokol pengiriman data yang andal, dengan koneksi dan pengecekan kesalahan.', 'Protokol apa yang mengirim data secara andal dengan koneksi dan pengecekan kesalahan?'],
            ['UDP', 'Protokol pengiriman data cepat tanpa membuat koneksi lebih dulu.', 'Protokol apa yang mengirim data cepat tanpa membuat koneksi lebih dulu?'],
            ['SNMP', 'Protokol untuk memantau dan mengelola perangkat jaringan.', 'Protokol apa untuk memantau dan mengelola perangkat jaringan?'],
            ['NTP', 'Protokol untuk menyinkronkan waktu antar perangkat.', 'Protokol apa untuk menyinkronkan waktu antar perangkat?'],
            ['RDP', 'Protokol remote desktop milik Windows (port 3389).', 'Protokol apa untuk remote desktop Windows, memakai port 3389?'],
        ],
        3 => [
            ['SUBNET', 'Pembagian satu jaringan besar menjadi beberapa jaringan yang lebih kecil.', 'Apa istilah untuk bagian jaringan kecil hasil pembagian satu jaringan besar?'],
            ['GATEWAY', 'Pintu keluar sebuah jaringan menuju jaringan lain, misalnya internet.', 'Apa nama pintu keluar sebuah jaringan menuju jaringan lain, misalnya internet?'],
            ['BROADCAST', 'Alamat untuk mengirim data ke semua perangkat dalam satu jaringan.', 'Alamat apa yang dipakai untuk mengirim data ke semua perangkat dalam satu jaringan?'],
            ['BANDWIDTH', 'Kapasitas maksimum data yang dapat dilewatkan dalam satu waktu.', 'Apa istilah kapasitas maksimum data yang bisa dilewatkan dalam satu waktu?'],
            ['LATENCY', 'Waktu tunda yang dibutuhkan data untuk sampai ke tujuan.', 'Apa istilah waktu tunda yang dibutuhkan data untuk sampai ke tujuan?'],
            ['FIREWALL', 'Penyaring lalu lintas jaringan yang memblokir akses yang tidak diizinkan.', 'Apa nama penyaring lalu lintas jaringan yang memblokir akses tidak diizinkan?'],
            ['TOPOLOGI', 'Bentuk susunan perangkat dan kabel dalam sebuah jaringan.', 'Apa istilah bentuk susunan perangkat dan kabel dalam sebuah jaringan?'],
            ['PROTOKOL', 'Aturan yang disepakati agar perangkat dapat saling berkomunikasi.', 'Apa istilah aturan yang disepakati agar perangkat bisa saling berkomunikasi?'],
            ['ETHERNET', 'Standar teknologi LAN berkabel yang paling umum dipakai.', 'Apa nama standar teknologi LAN berkabel yang paling umum dipakai?'],
            ['HOTSPOT', 'Titik akses nirkabel tempat perangkat bisa tersambung ke internet.', 'Apa nama titik akses nirkabel tempat perangkat bisa tersambung ke internet?'],
            ['PACKET', 'Potongan data yang dikirim lewat jaringan.', 'Apa istilah potongan data yang dikirim lewat jaringan?'],
            ['ROUTING', 'Proses menentukan jalur terbaik bagi paket menuju tujuannya.', 'Apa istilah proses menentukan jalur terbaik bagi paket menuju tujuannya?'],
            ['NETMASK', 'Penanda bagian network dan bagian host pada sebuah alamat IP.', 'Apa nama penanda bagian network dan bagian host pada alamat IP?'],
            ['TRACEROUTE', 'Perintah untuk menelusuri jalur yang dilewati paket sampai ke tujuan.', 'Perintah apa untuk menelusuri jalur yang dilewati paket sampai tujuan?'],
            ['PING', 'Perintah untuk menguji apakah perangkat lain bisa dijangkau.', 'Perintah apa untuk menguji apakah perangkat lain bisa dijangkau?'],
            ['PORT', 'Nomor yang menandai layanan tertentu pada sebuah perangkat.', 'Apa nama nomor yang menandai layanan tertentu pada sebuah perangkat?'],
        ],
        4 => [
            ['CROSSOVER', 'Jenis kabel UTP yang urutan pin di kedua ujungnya berbeda, dulu dipakai menghubungkan dua perangkat sejenis.', 'Jenis kabel UTP apa yang urutan pin di kedua ujungnya berbeda?'],
            ['STRAIGHT', 'Jenis kabel UTP dengan urutan warna sama di kedua ujung, misalnya dari PC ke switch.', 'Jenis kabel UTP apa dengan urutan warna sama di kedua ujung, misalnya dari PC ke switch?'],
            ['VLAN', 'Pemisahan jaringan secara logika di dalam satu switch fisik.', 'Apa nama pemisahan jaringan secara logika di dalam satu switch fisik?'],
            ['NAT', 'Teknik menerjemahkan alamat IP privat menjadi alamat IP publik.', 'Teknik apa yang menerjemahkan alamat IP privat menjadi alamat IP publik?'],
            ['PROXY', 'Server perantara antara pengguna dan internet yang bisa menyaring dan menyimpan cache.', 'Server perantara apa antara pengguna dan internet yang bisa menyaring dan menyimpan cache?'],
            ['BACKBONE', 'Jalur utama berkecepatan tinggi yang menghubungkan jaringan-jaringan kecil.', 'Apa nama jalur utama berkecepatan tinggi yang menghubungkan jaringan-jaringan kecil?'],
            ['MULTICAST', 'Pengiriman data ke sekelompok perangkat tertentu sekaligus.', 'Apa nama pengiriman data ke sekelompok perangkat tertentu sekaligus?'],
            ['UNICAST', 'Pengiriman data dari satu pengirim ke satu penerima.', 'Apa nama pengiriman data dari satu pengirim ke satu penerima?'],
            ['LOOPBACK', 'Alamat khusus 127.0.0.1 untuk menguji jaringan di komputer sendiri.', 'Apa nama alamat khusus 127.0.0.1 untuk menguji jaringan di komputer sendiri?'],
            ['TUNNEL', 'Jalur terenkripsi yang membungkus data, dasar dari VPN.', 'Apa istilah "terowongan" terenkripsi yang membungkus data saat melintasi jaringan publik?'],
            ['CRIMPING', 'Proses memasang konektor RJ45 pada ujung kabel UTP memakai tang khusus.', 'Apa nama proses memasang konektor RJ45 ke ujung kabel UTP memakai tang khusus?'],
            ['PATCHPANEL', 'Papan penghubung terpusat tempat ujung-ujung kabel jaringan dirapikan.', 'Apa nama papan tempat ujung-ujung kabel jaringan dirapikan secara terpusat?'],
            ['VPN', 'Jaringan privat virtual yang mengamankan koneksi lewat internet publik.', 'Apa singkatan dari jaringan privat virtual yang mengamankan koneksi lewat internet publik?'],
            ['SUBNETTING', 'Teknik membagi satu network menjadi beberapa jaringan yang lebih kecil.', 'Apa nama teknik membagi satu network menjadi beberapa jaringan yang lebih kecil?'],
        ],
    ];

    /** Info level untuk layar pemilihan level di browser. */
    public static function kataLevelInfo(): array
    {
        $o = [];
        foreach (self::KATA_LEVEL as $lv => $c) {
            $o[] = ['level' => $lv, 'judul' => $c['judul'], 'ukuran' => $c['ukuran'], 'jumlah' => $c['jumlah'], 'sulit' => $c['sulit']];
        }

        return $o;
    }

    private static function mulaiKata(int $level): array
    {
        $c = self::KATA_LEVEL[$level];
        $hasil = null;
        $pilih = [];

        for ($coba = 0; $coba < 30 && ! $hasil; $coba++) {
            $pilih = self::pilihKata(self::KATA_BANK[$level], $c['jumlah']);
            $hasil = self::susunGrid(array_column($pilih, 0), $c['ukuran'], $c['arah']);
        }
        if (! $hasil) {
            throw new \RuntimeException('Gagal menyusun kotak huruf.');
        }

        [$grid, $posisi] = $hasil;

        // Daftar soal tampil dalam urutan acak; jawabannya hanya ada di kotak huruf.
        $daftar = [];
        $kata = [];
        foreach ($pilih as $id => [$k, $arti, $tanya]) {
            $daftar[] = ['id' => $id, 'tanya' => $tanya, 'panjang' => $c['sulit'] ? null : strlen($k)];
            $kata[$id] = ['kata' => $k, 'arti' => $arti, 'tanya' => $tanya, 'pos' => $posisi[$k]];
        }

        $klien = [
            'judul' => $c['judul'], 'n' => $c['ukuran'], 'grid' => $grid, 'kata' => $daftar,
            'bantuan' => ['huruf' => self::KATA_MAKS_HURUF],
        ];
        $kunci = [
            'n' => $c['ukuran'], 'grid' => $grid, 'kata' => $kata,
            'ditemukan' => [], 'huruf' => 0, 'terungkap' => [],
        ];

        return [$klien, $kunci];
    }

    /** Memilih kata acak yang tidak saling memuat (termasuk kalau dibaca terbalik). */
    private static function pilihKata(array $bank, int $jumlah): array
    {
        shuffle($bank);
        $pilih = [];

        foreach ($bank as $b) {
            if (count($pilih) >= $jumlah) {
                break;
            }
            $bentrok = false;
            foreach ($pilih as $p) {
                foreach ([$p[0], strrev($p[0])] as $v) {
                    if (str_contains($v, $b[0]) || str_contains($b[0], $v)) {
                        $bentrok = true;
                        break 2;
                    }
                }
            }
            if (! $bentrok) {
                $pilih[] = $b;
            }
        }

        return $pilih;
    }

    /** Menaruh kata di kotak n x n. Mengembalikan [baris-baris huruf, letak tiap kata] atau null. */
    private static function susunGrid(array $kata, int $n, array $arah): ?array
    {
        usort($kata, fn ($a, $b) => strlen($b) <=> strlen($a));
        $grid = array_fill(0, $n, array_fill(0, $n, ''));
        $posisi = [];

        foreach ($kata as $w) {
            $len = strlen($w);
            $taruh = false;

            for ($coba = 0; $coba < 300 && ! $taruh; $coba++) {
                [$dr, $dc] = $arah[array_rand($arah)];
                $r0 = random_int(0, $n - 1);
                $c0 = random_int(0, $n - 1);
                $r1 = $r0 + $dr * ($len - 1);
                $c1 = $c0 + $dc * ($len - 1);

                if ($r1 < 0 || $r1 >= $n || $c1 < 0 || $c1 >= $n) {
                    continue;
                }

                $muat = true;
                $tumpang = 0;
                for ($i = 0; $i < $len; $i++) {
                    $sel = $grid[$r0 + $dr * $i][$c0 + $dc * $i];
                    if ($sel === $w[$i]) {
                        $tumpang++;
                    } elseif ($sel !== '') {
                        $muat = false;
                        break;
                    }
                }
                if (! $muat || $tumpang === $len) {
                    continue;
                }

                for ($i = 0; $i < $len; $i++) {
                    $grid[$r0 + $dr * $i][$c0 + $dc * $i] = $w[$i];
                }
                $posisi[$w] = [$r0, $c0, $r1, $c1];
                $taruh = true;
            }

            if (! $taruh) {
                return null;
            }
        }

        // Sel kosong diisi huruf acak; separuhnya diambil dari huruf kata-kata itu supaya lebih mengecoh.
        $pool = implode('', $kata);
        $baris = [];
        for ($r = 0; $r < $n; $r++) {
            for ($c = 0; $c < $n; $c++) {
                if ($grid[$r][$c] === '') {
                    $grid[$r][$c] = random_int(0, 1) ? $pool[random_int(0, strlen($pool) - 1)] : chr(random_int(65, 90));
                }
            }
            $baris[] = implode('', $grid[$r]);
        }

        return [$baris, $posisi];
    }

    /**
     * Mengecek satu pilihan (dari sel awal ke sel akhir). Kata boleh dibaca maju atau mundur.
     * $kunci diubah langsung (daftar kata yang sudah ketemu).
     */
    public static function kataCek(array &$kunci, int $r1, int $c1, int $r2, int $c2): array
    {
        $n = $kunci['n'];
        foreach ([$r1, $c1, $r2, $c2] as $v) {
            if ($v < 0 || $v >= $n) {
                return ['ok' => false];
            }
        }

        $dr = $r2 - $r1;
        $dc = $c2 - $c1;
        if (($dr === 0 && $dc === 0) || ($dr !== 0 && $dc !== 0 && abs($dr) !== abs($dc))) {
            return ['ok' => false];
        }

        $len = max(abs($dr), abs($dc)) + 1;
        $sr = $dr <=> 0;
        $sc = $dc <=> 0;
        $s = '';
        for ($i = 0; $i < $len; $i++) {
            $s .= $kunci['grid'][$r1 + $sr * $i][$c1 + $sc * $i];
        }
        $balik = strrev($s);

        foreach ($kunci['kata'] as $id => $k) {
            if (in_array($id, $kunci['ditemukan'], true)) {
                continue;
            }
            if ($s === $k['kata'] || $balik === $k['kata']) {
                $kunci['ditemukan'][] = $id;

                return [
                    'ok' => true, 'id' => $id, 'kata' => $k['kata'], 'arti' => $k['arti'],
                    'pos' => [$r1, $c1, $r2, $c2],
                    'sisa' => count($kunci['kata']) - count($kunci['ditemukan']),
                    'selesai' => count($kunci['ditemukan']) === count($kunci['kata']),
                    'skor' => self::kataSkor($kunci),
                ];
            }
        }

        return ['ok' => false];
    }

    /**
     * Skor berjalan: 100 dibagi rata ke semua soal, dikurangi penalti tiap huruf yang dibuka.
     * Rumus yang sama dipakai untuk skor akhir, jadi angka di layar selalu sama dengan hasilnya.
     */
    public static function kataSkor(array $kunci): int
    {
        $total = max(1, count($kunci['kata']));

        return max(0, (int) round(100 * count($kunci['ditemukan']) / $total) - $kunci['huruf'] * self::KATA_PENALTI_HURUF);
    }

    /** Petunjuk: membuka satu huruf dari salah satu jawaban. Mengurangi skor dan jumlahnya terbatas. */
    public static function kataBantu(array &$kunci): array
    {
        $belum = array_values(array_diff(array_keys($kunci['kata']), $kunci['ditemukan']));
        if (! $belum) {
            return ['ok' => false, 'pesan' => 'Semua soal sudah terjawab.'];
        }
        if ($kunci['huruf'] >= self::KATA_MAKS_HURUF) {
            return ['ok' => false, 'pesan' => 'Petunjuk huruf sudah habis.'];
        }
        shuffle($belum);

        foreach ($belum as $id) {
            [$r0, $c0, $r1, $c1] = $kunci['kata'][$id]['pos'];
            $len = strlen($kunci['kata'][$id]['kata']);
            $sr = $r1 <=> $r0;
            $sc = $c1 <=> $c0;
            for ($i = 0; $i < $len; $i++) {
                $r = $r0 + $sr * $i;
                $c = $c0 + $sc * $i;
                if (! in_array("$r,$c", $kunci['terungkap'], true)) {
                    $kunci['terungkap'][] = "$r,$c";
                    $kunci['huruf']++;

                    return [
                        'ok' => true, 'tipe' => 'huruf', 'r' => $r, 'c' => $c, 'huruf' => $kunci['grid'][$r][$c],
                        'sisa' => self::KATA_MAKS_HURUF - $kunci['huruf'], 'skor' => self::kataSkor($kunci),
                    ];
                }
            }
        }

        return ['ok' => false, 'pesan' => 'Tidak ada huruf lagi yang bisa dibuka.'];
    }

    private static function nilaiKata(array $kunci): array
    {
        $total = count($kunci['kata']);
        $dapat = count($kunci['ditemukan']);
        $semua = $dapat === $total;
        $skor = self::kataSkor($kunci);
        $penalti = $kunci['huruf'] * self::KATA_PENALTI_HURUF;

        $ulasan = [];
        foreach ($kunci['kata'] as $id => $k) {
            $ketemu = in_array($id, $kunci['ditemukan'], true);
            $ulasan[] = [
                'judul' => $k['kata'],
                'ok' => $ketemu,
                'keterangan' => ($ketemu ? '' : 'Belum ketemu. ') . 'Soal: ' . $k['tanya'] . ' Penjelasan: ' . $k['arti'],
            ];
        }

        $ringkas = $semua
            ? "Semua $total soal terjawab" . ($penalti > 0 ? ", memakai {$kunci['huruf']} petunjuk huruf (-$penalti poin)." : ' tanpa petunjuk.')
            : "$dapat dari $total soal terjawab.";

        // Lulus hanya kalau semua soal terjawab; menyerah di tengah jalan tidak pernah dihitung menang.
        return [
            'skor' => $skor,
            'lulus' => $semua && $skor >= self::NILAI_LULUS,
            'ringkas' => $ringkas,
            'ulasan' => $ulasan,
        ];
    }

    // ------------------------------------------------------------------
    // ALAT BANTU
    // ------------------------------------------------------------------

    /** Mengacak pilihan: 1 benar + maksimal 3 pengecoh unik. Mengembalikan [pilihan, indeks benar]. */
    private static function kocok(string $benar, array $salah): array
    {
        $salah = array_values(array_unique(array_filter(
            array_map('strval', $salah),
            fn ($s) => $s !== $benar
        )));
        shuffle($salah);

        $opsi = array_merge([$benar], array_slice($salah, 0, 3));
        shuffle($opsi);

        return [$opsi, array_search($benar, $opsi, true)];
    }
}