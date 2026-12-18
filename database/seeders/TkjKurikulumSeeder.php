<?php

namespace Database\Seeders;

use App\Models\TkjMapel;
use App\Models\TkjMateri;
use Illuminate\Database\Seeder;

/**
 * Kerangka kurikulum TKJ kelas X, XI, XII + beberapa materi contoh.
 * Aman dijalankan berulang kali (tidak menggandakan data):
 *   php artisan db:seed --class=TkjKurikulumSeeder
 *
 * Guru bisa melengkapi dan memperbaiki isinya dari menu "Kurikulum TKJ".
 */
class TkjKurikulumSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->kurikulum() as $tingkat => $daftarMapel) {
            foreach ($daftarMapel as $i => $m) {
                $mapel = TkjMapel::firstOrCreate(
                    ['tingkat' => $tingkat, 'nama' => $m['nama']],
                    ['deskripsi' => $m['deskripsi'], 'urutan' => $i + 1]
                );

                foreach ($m['materi'] ?? [] as $j => $materi) {
                    TkjMateri::firstOrCreate(
                        ['tkj_mapel_id' => $mapel->id, 'judul' => $materi['judul']],
                        [
                            'ringkasan' => $materi['ringkasan'],
                            'konten' => trim($materi['konten']),
                            'urutan' => $j + 1,
                            'status' => 'publish',
                        ]
                    );
                }
            }
        }

        // Soal latihan bawaan untuk materi di atas
        $this->call(TkjSoalSeeder::class);
    }

    private function kurikulum(): array
    {
        return [

            // ============================== KELAS X ==============================
            10 => [
                [
                    'nama' => 'Dasar-dasar Teknik Jaringan Komputer dan Telekomunikasi',
                    'deskripsi' => 'Fondasi jaringan: pengertian, topologi, perangkat, model referensi, dan pengalamatan dasar.',
                    'materi' => [
                        [
                            'judul' => 'Pengenalan Jaringan Komputer',
                            'ringkasan' => 'Menjelaskan pengertian, manfaat, dan jenis jaringan komputer.',
                            'konten' => <<<'TXT'
Jaringan komputer adalah kumpulan perangkat seperti komputer, printer, dan server yang saling terhubung sehingga dapat bertukar data dan berbagi sumber daya.

Manfaat Jaringan

Dengan jaringan, file, printer, dan koneksi internet bisa dipakai bersama. Komunikasi menjadi cepat lewat email, pesan, dan panggilan video, dan data dapat disimpan serta dikelola terpusat di server.

Jenis Jaringan Berdasarkan Jangkauan

LAN (Local Area Network) mencakup area terbatas, misalnya satu ruangan atau satu gedung sekolah.
MAN (Metropolitan Area Network) mencakup satu kota.
WAN (Wide Area Network) mencakup area luas antarkota atau antarnegara. Internet adalah contoh WAN terbesar.
PAN (Personal Area Network) menghubungkan perangkat dalam jarak beberapa meter, misalnya lewat Bluetooth.

Client-Server dan Peer-to-Peer

Pada model client-server, ada server khusus yang melayani permintaan dari client. Pada model peer-to-peer, setiap komputer setara dan dapat berperan sebagai client sekaligus server.
TXT,
                        ],
                        [
                            'judul' => 'Topologi Jaringan',
                            'ringkasan' => 'Membedakan topologi bus, star, ring, mesh, dan tree beserta kelebihan dan kekurangannya.',
                            'konten' => <<<'TXT'
Topologi jaringan adalah cara perangkat-perangkat dalam jaringan disusun dan dihubungkan, baik secara fisik maupun logika.

Topologi Bus

Semua perangkat terhubung pada satu kabel utama. Hemat kabel dan murah, tetapi jika kabel utama putus seluruh jaringan terganggu, dan kinerja turun saat perangkat bertambah.

Topologi Star

Semua perangkat terhubung ke satu titik pusat seperti switch. Mudah dipasang dan dicari kerusakannya, dan gangguan satu kabel tidak mematikan jaringan. Kelemahannya, jika perangkat pusat mati maka seluruh jaringan ikut mati. Topologi inilah yang paling banyak dipakai di LAN saat ini.

Topologi Ring

Perangkat tersambung melingkar sehingga data berjalan satu arah mengikuti cincin. Pengaturan lalu lintas data teratur, tetapi satu titik putus dapat mengganggu seluruh jaringan.

Topologi Mesh

Setiap perangkat terhubung langsung ke perangkat lain. Sangat andal karena ada banyak jalur alternatif, tetapi biayanya tinggi dan pemasangannya rumit.

Topologi Tree

Gabungan beberapa topologi star yang disusun bertingkat. Cocok untuk jaringan besar yang terbagi per bagian atau per lantai.
TXT,
                        ],
                        [
                            'judul' => 'Perangkat Jaringan',
                            'ringkasan' => 'Mengenal fungsi NIC, hub, switch, router, access point, dan media transmisi.',
                            'konten' => <<<'TXT'
Sebuah jaringan dibangun dari beberapa perangkat yang masing-masing punya tugas berbeda.

Perangkat Utama

NIC (Network Interface Card) adalah kartu jaringan di setiap komputer yang menghubungkannya ke jaringan. Setiap NIC punya alamat fisik unik yang disebut MAC address.
Hub meneruskan data ke semua port tanpa memilih tujuan, sehingga boros dan kurang aman.
Switch meneruskan data hanya ke port tujuan berdasarkan MAC address, sehingga lebih efisien daripada hub.
Router menghubungkan dua jaringan yang berbeda dan menentukan jalur pengiriman paket berdasarkan alamat IP.
Access Point memancarkan jaringan nirkabel (Wi-Fi) agar perangkat bisa terhubung tanpa kabel.

Media Transmisi

Kabel UTP dipakai pada jaringan LAN dengan konektor RJ-45. Kabel fiber optik mengirim data berupa cahaya, berkecepatan tinggi dan tahan gangguan listrik, sehingga cocok untuk jarak jauh.

Perangkat Pendukung

Modem mengubah sinyal dari penyedia layanan internet agar bisa dipakai oleh perangkat di jaringan kita. Repeater menguatkan sinyal agar jangkauan lebih jauh.
TXT,
                        ],
                        [
                            'judul' => 'Model OSI dan TCP/IP',
                            'ringkasan' => 'Menyebutkan lapisan model OSI dan TCP/IP serta fungsi tiap lapisan.',
                            'konten' => <<<'TXT'
Model referensi dipakai agar perangkat dari produsen berbeda tetap dapat saling berkomunikasi. Dua model yang wajib dikenal adalah OSI dan TCP/IP.

Tujuh Lapisan Model OSI

Dari atas ke bawah, lapisannya adalah:
- Application: antarmuka layanan bagi pengguna, misalnya HTTP dan DNS
- Presentation: format, enkripsi, dan kompresi data
- Session: membuka, mengelola, dan menutup sesi komunikasi
- Transport: pengiriman antar-proses, memakai TCP atau UDP
- Network: pengalamatan logika dan pemilihan jalur (IP, router)
- Data Link: pengalamatan fisik (MAC) dan pengiriman antar perangkat terdekat (switch)
- Physical: sinyal, kabel, dan konektor

Model TCP/IP

TCP/IP lebih ringkas dengan empat lapisan: Application, Transport, Internet, dan Network Access. Model inilah yang benar-benar dipakai di internet.

Enkapsulasi

Saat data dikirim, setiap lapisan menambahkan header miliknya. Data menjadi segmen di lapisan Transport, paket di lapisan Network, dan frame di lapisan Data Link.
TXT,
                        ],
                        [
                            'judul' => 'Pengalamatan IP Dasar (IPv4)',
                            'ringkasan' => 'Memahami struktur alamat IPv4, kelas alamat, alamat privat, subnet mask, dan gateway.',
                            'konten' => <<<'TXT'
Alamat IP adalah identitas logika sebuah perangkat di jaringan, sehingga data dapat dikirim ke tujuan yang tepat.

Struktur IPv4

IPv4 terdiri atas 32 bit yang ditulis dalam empat bagian (oktet) berbasis desimal dan dipisahkan titik, misalnya 192.168.1.10. Setiap oktet bernilai 0 sampai 255.

Kelas Alamat

Kelas A memakai oktet pertama 1 sampai 126 dengan subnet mask bawaan 255.0.0.0.
Kelas B memakai oktet pertama 128 sampai 191 dengan subnet mask bawaan 255.255.0.0.
Kelas C memakai oktet pertama 192 sampai 223 dengan subnet mask bawaan 255.255.255.0.

Alamat IP Privat

Alamat privat hanya dipakai di jaringan lokal dan tidak dirutekan di internet. Rentangnya adalah 10.0.0.0 sampai 10.255.255.255, 172.16.0.0 sampai 172.31.255.255, dan 192.168.0.0 sampai 192.168.255.255.

Subnet Mask dan Gateway

Subnet mask menentukan bagian alamat yang menunjukkan jaringan dan bagian yang menunjukkan perangkat (host). Gateway adalah alamat router yang dipakai perangkat untuk keluar ke jaringan lain, termasuk internet.
TXT,
                        ],
                    ],
                ],
                [
                    'nama' => 'Sistem Komputer',
                    'deskripsi' => 'Mengenal komponen komputer, cara kerjanya, dan dasar perakitan.',
                    'materi' => [
                        [
                            'judul' => 'Komponen Utama Komputer',
                            'ringkasan' => 'Menyebutkan komponen utama komputer dan fungsinya.',
                            'konten' => <<<'TXT'
Komputer bekerja dari kerja sama beberapa komponen perangkat keras yang masing-masing punya fungsi sendiri.

Komponen Inti

Processor (CPU) menjalankan instruksi dan menjadi otak komputer.
RAM menyimpan data dan program yang sedang dipakai secara sementara dan isinya hilang saat komputer mati.
Penyimpanan (HDD atau SSD) menyimpan data secara permanen. SSD jauh lebih cepat daripada HDD.
Motherboard menghubungkan semua komponen.
Power Supply mengubah listrik AC menjadi tegangan DC yang dibutuhkan komponen.

Perangkat Input dan Output

Input memasukkan data ke komputer, misalnya keyboard dan mouse. Output menampilkan hasil pengolahan, misalnya monitor dan printer.
TXT,
                        ],
                    ],
                ],
                [
                    'nama' => 'Pemrograman Dasar',
                    'deskripsi' => 'Logika pemrograman, algoritma, dan dasar penulisan program.',
                ],
            ],

            // ============================== KELAS XI =============================
            11 => [
                [
                    'nama' => 'Administrasi Infrastruktur Jaringan',
                    'deskripsi' => 'Merancang dan mengatur jaringan: subnetting, routing, dan VLAN.',
                    'materi' => [
                        [
                            'judul' => 'Subnetting dan VLSM',
                            'ringkasan' => 'Membagi satu jaringan menjadi beberapa subnet dan menghitung jumlah host.',
                            'konten' => <<<'TXT'
Subnetting adalah membagi satu jaringan besar menjadi beberapa jaringan kecil (subnet) agar pemakaian alamat IP lebih efisien dan lalu lintas lebih tertata.

Rumus Dasar

Jumlah host yang dapat dipakai pada sebuah subnet adalah 2 pangkat n dikurangi 2, dengan n adalah jumlah bit host. Dua alamat dikurangi karena alamat pertama dipakai sebagai alamat network dan alamat terakhir sebagai alamat broadcast.

Contoh

Jaringan 192.168.1.0/24 dibagi menjadi 4 subnet dengan prefix /26. Subnet mask menjadi 255.255.255.192 dan setiap subnet punya 64 alamat atau 62 host. Alamat network keempat subnet adalah 192.168.1.0, 192.168.1.64, 192.168.1.128, dan 192.168.1.192.

VLSM

Variable Length Subnet Mask memungkinkan setiap subnet memakai panjang prefix yang berbeda sesuai kebutuhan host. Subnet yang membutuhkan banyak host diberi prefix lebih pendek, sedangkan link antar-router yang hanya butuh 2 host cukup memakai /30.
TXT,
                        ],
                        [
                            'judul' => 'Routing Statis dan Dinamis',
                            'ringkasan' => 'Membedakan routing statis dan dinamis serta mengonfigurasi rute statis.',
                            'konten' => <<<'TXT'
Routing adalah proses router menentukan jalur terbaik untuk meneruskan paket menuju jaringan tujuan.

Routing Statis

Rute dimasukkan secara manual oleh administrator. Sederhana, ringan, dan aman untuk jaringan kecil, tetapi tidak menyesuaikan diri otomatis jika ada jalur yang putus.

Contoh Konfigurasi

Pada router Cisco: ip route 192.168.2.0 255.255.255.0 10.0.0.2
Pada MikroTik: /ip route add dst-address=192.168.2.0/24 gateway=10.0.0.2

Routing Dinamis

Router saling bertukar informasi rute secara otomatis memakai protokol routing, misalnya RIP dan OSPF. Cocok untuk jaringan besar karena dapat menyesuaikan diri ketika topologi berubah, tetapi konfigurasinya lebih kompleks.
TXT,
                        ],
                        [
                            'judul' => 'VLAN',
                            'ringkasan' => 'Memahami fungsi VLAN, port access dan trunk, serta inter-VLAN routing.',
                            'konten' => <<<'TXT'
VLAN (Virtual LAN) membagi satu switch fisik menjadi beberapa jaringan logika yang terpisah. Setiap VLAN adalah satu broadcast domain.

Manfaat VLAN

VLAN mengurangi lalu lintas broadcast, meningkatkan keamanan karena divisi yang berbeda dipisah, dan memudahkan pengelompokan perangkat tanpa harus memindahkan kabel.

Port Access dan Trunk

Port access hanya membawa satu VLAN dan dipakai untuk menghubungkan perangkat pengguna. Port trunk membawa banyak VLAN sekaligus antar-switch dan memakai standar penandaan IEEE 802.1Q.

Komunikasi Antar-VLAN

Perangkat di VLAN yang berbeda tidak bisa saling berhubungan langsung. Diperlukan router atau switch layer 3 untuk inter-VLAN routing, misalnya dengan konfigurasi router on a stick.
TXT,
                        ],
                    ],
                ],
                [
                    'nama' => 'Administrasi Sistem Jaringan',
                    'deskripsi' => 'Mengelola layanan server jaringan: DHCP, DNS, web, dan lainnya.',
                    'materi' => [
                        [
                            'judul' => 'DHCP Server',
                            'ringkasan' => 'Menjelaskan cara kerja DHCP dan komponen konfigurasinya.',
                            'konten' => <<<'TXT'
DHCP (Dynamic Host Configuration Protocol) membagikan konfigurasi jaringan secara otomatis kepada perangkat, sehingga administrator tidak perlu mengatur alamat IP satu per satu.

Proses DORA

Ada empat tahap yang dilalui client untuk mendapatkan alamat IP:
- Discover: client mencari server DHCP
- Offer: server menawarkan alamat IP
- Request: client meminta alamat yang ditawarkan
- Acknowledge: server mengonfirmasi dan alamat resmi dipakai

Yang Dibagikan Server

Selain alamat IP, server DHCP memberikan subnet mask, gateway, dan alamat DNS. Alamat dipinjamkan dalam jangka waktu tertentu yang disebut lease time.

Konfigurasi

Hal yang perlu ditentukan adalah rentang alamat (address pool), gateway, DNS, dan lease time. Pada MikroTik, konfigurasi awal dapat dibuat dengan perintah /ip dhcp-server setup.
TXT,
                        ],
                        [
                            'judul' => 'DNS Server',
                            'ringkasan' => 'Memahami fungsi DNS, jenis record, dan hierarki penyelesaian nama.',
                            'konten' => <<<'TXT'
DNS (Domain Name System) menerjemahkan nama domain yang mudah diingat, misalnya contoh.sch.id, menjadi alamat IP yang dipakai komputer. DNS bekerja di port 53.

Jenis Record

Record A memetakan nama ke alamat IPv4.
Record AAAA memetakan nama ke alamat IPv6.
Record CNAME membuat nama alias yang menunjuk ke nama lain.
Record MX menunjukkan server yang menerima email untuk domain.
Record NS menunjukkan server DNS yang berwenang atas domain.

Hierarki DNS

Penyelesaian nama berjalan dari root server, lalu TLD server seperti .id atau .com, kemudian authoritative server milik domain tersebut. Resolver biasanya menyimpan hasilnya sementara (cache) agar permintaan berikutnya lebih cepat.
TXT,
                        ],
                    ],
                ],
                [
                    'nama' => 'Teknologi Jaringan Berbasis Luas (WAN)',
                    'deskripsi' => 'Menghubungkan jaringan lintas lokasi: teknologi WAN dan VPN.',
                    'materi' => [
                        [
                            'judul' => 'Pengenalan WAN dan VPN',
                            'ringkasan' => 'Menjelaskan teknologi WAN dan cara VPN mengamankan koneksi antarlokasi.',
                            'konten' => <<<'TXT'
WAN menghubungkan jaringan-jaringan yang berjauhan, misalnya kantor pusat dan cabang di kota yang berbeda.

Teknologi WAN

Beberapa pilihan yang umum dipakai adalah leased line (jalur sewa khusus), metro ethernet, MPLS dari operator, dan koneksi broadband atau fiber ke internet.

VPN

Virtual Private Network membuat terowongan (tunnel) terenkripsi melewati internet sehingga dua lokasi seolah-olah berada pada satu jaringan privat. Biayanya jauh lebih murah dibanding jalur sewa.

Jenis VPN

Site-to-site menghubungkan jaringan kantor dengan jaringan kantor lain. Remote access menghubungkan satu pengguna, misalnya karyawan yang bekerja dari rumah, ke jaringan kantor. Protokol yang umum adalah IPsec, OpenVPN, dan WireGuard.
TXT,
                        ],
                    ],
                ],
            ],

            // ============================== KELAS XII ============================
            12 => [
                [
                    'nama' => 'Teknologi Layanan Jaringan',
                    'deskripsi' => 'Layanan di atas jaringan: telepon IP, multimedia, dan layanan lainnya.',
                    'materi' => [
                        [
                            'judul' => 'VoIP dan Telepon IP',
                            'ringkasan' => 'Menjelaskan cara kerja VoIP, protokol yang dipakai, dan faktor kualitas suara.',
                            'konten' => <<<'TXT'
VoIP (Voice over IP) mengirim suara dalam bentuk paket data melalui jaringan IP, sehingga panggilan telepon dapat memakai jaringan komputer dan internet.

Komponen VoIP

IP Phone atau softphone adalah perangkat pengguna. IP PBX, misalnya Asterisk, mengatur pembuatan dan perpindahan panggilan. Gateway menghubungkan VoIP dengan jaringan telepon biasa.

Protokol

SIP (Session Initiation Protocol) dipakai untuk memulai, mengatur, dan mengakhiri panggilan. RTP (Real-time Transport Protocol) membawa data suara yang sebenarnya.

Kualitas Suara

Suara sangat peka terhadap gangguan jaringan. Tiga hal yang perlu dijaga adalah latency (keterlambatan), jitter (variasi keterlambatan), dan packet loss (paket yang hilang). Pengaturan QoS membantu memprioritaskan paket suara.
TXT,
                        ],
                    ],
                ],
                [
                    'nama' => 'Keamanan Jaringan',
                    'deskripsi' => 'Melindungi jaringan: firewall, ancaman umum, dan prinsip keamanan informasi.',
                    'materi' => [
                        [
                            'judul' => 'Firewall dan Dasar Keamanan Jaringan',
                            'ringkasan' => 'Menjelaskan fungsi firewall, ancaman umum, dan prinsip CIA.',
                            'konten' => <<<'TXT'
Keamanan jaringan bertujuan menjaga agar data dan layanan tetap terlindungi dari akses dan gangguan yang tidak sah.

Prinsip CIA

Confidentiality menjaga data hanya dapat dibaca pihak yang berhak. Integrity menjaga data tidak diubah tanpa izin. Availability menjaga layanan tetap bisa diakses saat dibutuhkan.

Firewall

Firewall menyaring lalu lintas berdasarkan aturan, misalnya alamat asal dan tujuan, port, dan protokol. Firewall stateful juga melacak status koneksi, sedangkan stateless hanya memeriksa tiap paket secara terpisah. Praktik yang baik adalah menolak semua lalu lintas secara bawaan, lalu hanya mengizinkan yang memang diperlukan.

Ancaman Umum

Malware adalah perangkat lunak berbahaya. Phishing menipu pengguna agar menyerahkan data pribadi. Serangan DoS dan DDoS membanjiri layanan sampai tidak dapat diakses. Pada man-in-the-middle, penyerang menyadap atau mengubah komunikasi di tengah jalan.
TXT,
                        ],
                    ],
                ],
                [
                    'nama' => 'Produk Kreatif dan Kewirausahaan',
                    'deskripsi' => 'Merancang produk dan usaha di bidang teknologi jaringan.',
                ],
            ],
        ];
    }
}