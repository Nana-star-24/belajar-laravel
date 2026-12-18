<?php

namespace Database\Seeders;

use App\Models\TkjMateri;
use App\Models\TkjSoal;
use Illuminate\Database\Seeder;

/**
 * Melengkapi soal latihan Jalur Belajar TKJ sampai tepat 10 soal per materi.
 *
 * Soal lama tidak dihapus atau diubah. Seeder hanya MENAMBAH soal sampai jumlahnya 10;
 * materi yang sudah punya 10 soal atau lebih (misalnya karena guru menambah sendiri) dibiarkan.
 * Aman dijalankan berulang kali:
 *   php artisan db:seed --class=TkjSoalLengkapSeeder
 */
class TkjSoalLengkapSeeder extends Seeder
{
    public const TARGET = 10;

    public function run(): void
    {
        // Pastikan 3 soal bawaan sudah ada (aman diulang)
        $this->call(TkjSoalSeeder::class);

        $ditambah = 0;
        $putar = 0; // penghitung untuk menyebar posisi jawaban benar secara merata (A, B, C, D bergantian)

        foreach ($this->bank() as $judul => $daftar) {
            $materi = TkjMateri::where('judul', $judul)->first();

            if (! $materi) {
                continue;
            }

            $jumlah = TkjSoal::where('tkj_materi_id', $materi->id)->count();
            $urutan = (int) TkjSoal::where('tkj_materi_id', $materi->id)->max('urutan');

            foreach ($daftar as [$tanya, $opsi, $benar, $penjelasan]) {
                [$opsi, $benar] = $this->seimbangkan($opsi, $benar, $putar++ % 4);

                if ($jumlah >= self::TARGET) {
                    continue;
                }

                $baru = TkjSoal::firstOrCreate(
                    ['tkj_materi_id' => $materi->id, 'pertanyaan' => $tanya],
                    ['opsi' => $opsi, 'jawaban_benar' => $benar, 'penjelasan' => $penjelasan, 'urutan' => ++$urutan]
                );

                if ($baru->wasRecentlyCreated) {
                    $jumlah++;
                    $ditambah++;
                }
            }
        }

        $this->command?->info("Soal ditambahkan: {$ditambah}.");
    }

    /**
     * Menggeser urutan pilihan supaya jawaban benar jatuh di posisi $target (0 = A ... 3 = D).
     * Pilihan yang berupa angka atau berurutan (mis. 255.255.255.0, /24, 32 bit) tidak digeser
     * agar tetap terbaca rapi.
     */
    private function seimbangkan(array $opsi, int $benar, int $target): array
    {
        $berurutan = collect($opsi)->every(fn ($o) => preg_match('/^[\d\/.]/', (string) $o) === 1);

        if ($berurutan || count($opsi) !== 4) {
            return [$opsi, $benar];
        }

        $geser = ($target - $benar + 4) % 4;
        $baru = [];

        foreach ($opsi as $i => $teks) {
            $baru[($i + $geser) % 4] = $teks;
        }

        ksort($baru);

        return [array_values($baru), ($benar + $geser) % 4];
    }

    // [pertanyaan, [pilihan...], nomor jawaban benar (mulai 0), penjelasan]
    private function bank(): array
    {
        return [

            // ===================== KELAS X =====================

            'Pengenalan Jaringan Komputer' => [
                ['Perangkat yang mengirim atau menerima data dalam jaringan, seperti PC, laptop, dan printer, disebut...', ['Perangkat akhir (host)', 'Media transmisi', 'Protokol', 'Gateway'], 0, 'Host adalah perangkat akhir yang menjadi sumber atau tujuan data.'],
                ['Aturan komunikasi yang membuat perangkat dapat saling mengerti disebut...', ['Topologi', 'Bandwidth', 'Protokol', 'Server'], 2, 'Contoh protokol: TCP/IP, HTTP, dan FTP.'],
                ['Ponsel yang terhubung ke earphone lewat Bluetooth termasuk jenis jaringan...', ['LAN', 'PAN', 'MAN', 'WAN'], 1, 'PAN menjangkau area sangat dekat, sekitar 1 sampai 10 meter.'],
                ['Jaringan yang menghubungkan kantor-kantor cabang dalam satu kota termasuk...', ['PAN', 'LAN', 'MAN', 'WAN'], 2, 'MAN (Metropolitan Area Network) mencakup satu kota.'],
                ['Manakah yang BUKAN manfaat jaringan komputer?', ['Berbagi printer', 'Berbagi koneksi Internet', 'Menyimpan data secara terpusat', 'Membuat komputer tidak membutuhkan listrik'], 3, 'Jaringan memudahkan berbagi sumber daya, tetapi tidak menghilangkan kebutuhan listrik.'],
                ['Kelebihan model client-server dibanding peer to peer adalah...', ['Biayanya paling murah', 'Tidak memerlukan komputer khusus', 'Data terpusat sehingga lebih mudah dikontrol dan diamankan', 'Layanan tetap jalan walau server mati'], 2, 'Pengelolaan terpusat memudahkan kontrol dan keamanan, tetapi server yang mati menghentikan layanan.'],
                ['Jaringan Wi-Fi di sekolah yang memakai media nirkabel biasa disebut...', ['WLAN', 'WAN', 'PAN', 'VPN'], 0, 'WLAN adalah LAN yang memakai media nirkabel.'],
            ],

            'Topologi Jaringan' => [
                ['Pada topologi bus, semua perangkat dihubungkan ke...', ['Switch pusat', 'Satu kabel utama (backbone)', 'Router pada tiap perangkat', 'Dua perangkat tetangga'], 1, 'Kabel utama yang dilewati semua perangkat disebut backbone.'],
                ['Terminator pada ujung kabel topologi bus berfungsi untuk...', ['Menambah kecepatan', 'Memberi alamat IP', 'Mencegah sinyal memantul', 'Menyaring virus'], 2, 'Tanpa terminator sinyal memantul dan mengganggu komunikasi.'],
                ['Pada topologi star, jika kabel antara satu komputer dan switch putus, maka...', ['Seluruh jaringan ikut mati', 'Hanya komputer yang kabelnya putus yang terputus dari jaringan', 'Switch ikut rusak', 'Semua kabel lain ikut putus'], 1, 'Setiap perangkat punya kabel sendiri ke pusat sehingga gangguan satu kabel tidak mempengaruhi yang lain.'],
                ['Berapa jumlah kabel yang dibutuhkan topologi full mesh untuk 5 perangkat?', ['5', '8', '10', '20'], 2, 'Rumusnya n x (n - 1) / 2 = 5 x 4 / 2 = 10 kabel.'],
                ['Topologi yang memiliki banyak jalur alternatif sehingga paling andal tetapi mahal adalah...', ['Bus', 'Star', 'Ring', 'Mesh'], 3, 'Jika satu jalur putus, data dapat lewat jalur lain, namun jumlah kabelnya besar.'],
                ['Pada topologi ring, setiap perangkat terhubung ke...', ['Satu kabel utama', 'Dua perangkat tetangganya sehingga membentuk lingkaran', 'Semua perangkat lain secara langsung', 'Hanya satu switch pusat'], 1, 'Data berjalan dari satu perangkat ke perangkat berikutnya dalam lingkaran.'],
                ['Topologi tree adalah gabungan beberapa topologi...', ['Bus yang disusun melingkar', 'Mesh tanpa switch', 'Star yang disusun bertingkat', 'Ring dua arah'], 2, 'Tree memiliki perangkat induk di puncak dan cabang-cabang switch di bawahnya.'],
            ],

            'Perangkat Jaringan' => [
                ['MAC address memiliki panjang...', ['32 bit', '48 bit', '64 bit', '128 bit'], 1, 'MAC address 48 bit, ditulis dalam 12 digit heksadesimal.'],
                ['Perangkat yang meneruskan data ke semua port tanpa memilih tujuan adalah...', ['Switch', 'Router', 'Hub', 'Access point'], 2, 'Hub menyebarkan data ke semua port sehingga boros bandwidth dan kurang aman.'],
                ['Switch menentukan port tujuan dengan melihat...', ['IP address', 'MAC address', 'Nama domain', 'Nomor port aplikasi'], 1, 'Switch menyimpan MAC address table dan bekerja di lapisan Data Link.'],
                ['Pada kabel straight-through, kedua ujung kabel memakai urutan...', ['T568B dan T568B (sama)', 'T568A dan T568B', 'Warna yang diacak', 'Hanya empat kabel'], 0, 'Straight untuk perangkat berbeda jenis, misalnya komputer ke switch.'],
                ['Tugas utama access point adalah...', ['Memancarkan sinyal Wi-Fi agar perangkat nirkabel dapat terhubung', 'Menerjemahkan nama domain', 'Menyimpan file pengguna', 'Menyaring virus'], 0, 'Access point menjembatani perangkat nirkabel ke jaringan kabel.'],
                ['Urutan warna T568B untuk pin 1 sampai 4 adalah...', ['Putih-hijau, hijau, putih-oranye, biru', 'Oranye, putih-oranye, hijau, putih-hijau', 'Putih-oranye, oranye, putih-hijau, biru', 'Biru, putih-biru, oranye, putih-oranye'], 2, 'Urutan lengkap T568B: putih-oranye, oranye, putih-hijau, biru, putih-biru, hijau, putih-cokelat, cokelat.'],
                ['Jarak maksimal kabel UTP untuk satu segmen LAN adalah sekitar...', ['10 meter', '50 meter', '100 meter', '1.000 meter'], 2, 'Lebih dari 100 meter sinyal melemah dan perlu penguat atau switch.'],
            ],

            'Model OSI dan TCP/IP' => [
                ['Lapisan paling bawah (lapisan 1) pada model OSI adalah...', ['Application', 'Network', 'Data Link', 'Physical'], 3, 'Physical mengirim sinyal melalui media fisik seperti kabel.'],
                ['Satuan data (PDU) pada lapisan Transport disebut...', ['Bit', 'Frame', 'Packet', 'Segment'], 3, 'Urutan PDU: data, segment, packet, frame, bit.'],
                ['Satuan data (PDU) pada lapisan Data Link disebut...', ['Segment', 'Packet', 'Frame', 'Bit'], 2, 'Frame berisi header MAC dan trailer FCS.'],
                ['Proses membungkus data dengan header saat turun dari lapisan atas ke bawah disebut...', ['Dekapsulasi', 'Enkapsulasi', 'Fragmentasi', 'Enkripsi'], 1, 'Di sisi penerima proses sebaliknya disebut dekapsulasi.'],
                ['Protokol Transport yang berorientasi koneksi dan menjamin data sampai berurutan adalah...', ['UDP', 'ICMP', 'TCP', 'ARP'], 2, 'TCP memakai three-way handshake, sedangkan UDP lebih cepat tetapi tanpa jaminan.'],
                ['Nomor port yang dipakai HTTPS adalah...', ['80', '443', '53', '22'], 1, 'HTTP memakai port 80, HTTPS memakai port 443.'],
                ['Model TCP/IP memiliki berapa lapisan?', ['3', '4', '5', '7'], 1, 'Application, Transport, Internet, dan Network Access.'],
            ],

            'Pengalamatan IP Dasar (IPv4)' => [
                ['Alamat IPv4 memiliki panjang...', ['16 bit', '32 bit', '64 bit', '128 bit'], 1, 'Dibagi menjadi 4 oktet yang masing-masing 8 bit.'],
                ['Bilangan biner 11000000 sama dengan desimal...', ['128', '160', '192', '224'], 2, '128 + 64 = 192.'],
                ['Desimal 10 jika ditulis biner 8 bit menjadi...', ['00001100', '00001010', '00010010', '00000110'], 1, '8 + 2 = 10, jadi bit 8 dan bit 2 bernilai 1.'],
                ['Notasi /24 pada subnet mask berarti...', ['24 host', '24 bit pertama bernilai 1', '24 subnet', '24 oktet'], 1, '/24 sama dengan 255.255.255.0, yaitu 24 bit untuk bagian jaringan.'],
                ['Alamat 192.168.1.300 tidak valid karena...', ['Oktetnya tidak boleh lebih dari 255', 'Terlalu pendek', 'Itu alamat broadcast', 'Itu alamat privat'], 0, 'Satu oktet 8 bit, nilainya hanya 0 sampai 255.'],
                ['Berapa jumlah host yang dapat dipakai pada jaringan kelas C dengan mask /24?', ['256', '255', '254', '253'], 2, '2 pangkat 8 dikurangi 2 = 254, karena network dan broadcast address tidak dipakai.'],
                ['Alamat 127.0.0.1 dipakai sebagai...', ['Alamat broadcast', 'Loopback (komputer itu sendiri)', 'Gateway bawaan', 'Alamat DNS publik'], 1, 'Dipakai untuk menguji TCP/IP di komputer sendiri, misalnya dengan ping 127.0.0.1.'],
            ],

            'Komponen Utama Komputer' => [
                ['Bagian CPU yang melakukan operasi hitung dan logika adalah...', ['CU', 'ALU', 'Cache', 'BIOS'], 1, 'ALU adalah Arithmetic Logic Unit, sedangkan CU mengatur jalannya instruksi.'],
                ['RAM bersifat volatile artinya...', ['Isinya hilang saat listrik mati', 'Isinya tersimpan permanen', 'Hanya dapat dibaca', 'Tidak dapat diganti'], 0, 'Data permanen disimpan di SSD atau HDD.'],
                ['Keunggulan SSD dibanding HDD adalah...', ['Memakai piringan magnetik', 'Lebih cepat dan tanpa bagian yang bergerak', 'Selalu lebih murah per kapasitas', 'Lebih berisik'], 1, 'SSD memakai memori flash sehingga lebih cepat, senyap, dan tahan guncangan.'],
                ['Urutan alur kerja dasar komputer yang benar adalah...', ['Proses, input, output, penyimpanan', 'Input, proses, penyimpanan, output', 'Output, input, proses, penyimpanan', 'Penyimpanan, output, input, proses'], 1, 'Data masuk lewat input, diolah prosesor, disimpan bila perlu, lalu hasilnya ditampilkan lewat output.'],
                ['Manakah yang termasuk perangkat input?', ['Printer', 'Monitor', 'Scanner', 'Speaker'], 2, 'Scanner memasukkan data ke komputer, sedangkan lainnya adalah perangkat output.'],
                ['Satu byte sama dengan berapa bit?', ['4', '8', '16', '1.024'], 1, '1 byte = 8 bit.'],
                ['Chip pada motherboard yang berisi program awal untuk menyalakan komputer adalah...', ['GPU', 'RAM', 'BIOS atau UEFI', 'PSU'], 2, 'BIOS atau UEFI menjalankan pemeriksaan awal lalu memulai sistem operasi.'],
            ],

            // ===================== KELAS XI =====================

            'Subnetting dan VLSM' => [
                ['Subnet mask untuk prefix /24 adalah...', ['255.255.0.0', '255.255.255.0', '255.255.255.128', '255.255.255.192'], 1, '/24 berarti 24 bit pertama bernilai 1.'],
                ['Alamat pertama dalam sebuah subnet dipakai sebagai...', ['Broadcast address', 'Gateway wajib', 'Network address', 'DNS server'], 2, 'Alamat pertama menjadi identitas jaringan dan tidak boleh dipakai perangkat.'],
                ['Alamat terakhir dalam sebuah subnet disebut...', ['Network address', 'Broadcast address', 'Gateway', 'Loopback'], 1, 'Broadcast dipakai untuk mengirim data ke semua perangkat dalam subnet.'],
                ['Jaringan 192.168.1.0/24 dibagi menjadi 4 subnet sama besar memakai prefix...', ['/25', '/26', '/27', '/28'], 1, 'Empat subnet butuh 2 bit tambahan, jadi 24 + 2 = /26.'],
                ['Alamat network subnet kedua pada pembagian 192.168.1.0/24 menjadi 4 subnet /26 adalah...', ['192.168.1.32', '192.168.1.64', '192.168.1.96', '192.168.1.128'], 1, 'Setiap subnet /26 berukuran 64 alamat: 0, 64, 128, 192.'],
                ['VLSM berarti...', ['Semua subnet harus memakai prefix yang sama', 'Setiap subnet boleh memakai panjang prefix berbeda sesuai kebutuhan host', 'Subnet tanpa subnet mask', 'Menggabungkan beberapa VLAN'], 1, 'VLSM membuat pemakaian alamat IP lebih efisien.'],
                ['Link antar-router yang hanya membutuhkan 2 host cukup memakai prefix...', ['/24', '/28', '/29', '/30'], 3, '/30 menyediakan 4 alamat, 2 di antaranya bisa dipakai host.'],
            ],

            'Routing Statis dan Dinamis' => [
                ['Routing adalah proses router...', ['Menentukan jalur terbaik untuk meneruskan paket ke jaringan tujuan', 'Membagikan alamat IP', 'Menerjemahkan nama domain', 'Menyimpan data pengguna'], 0, 'Router memilih jalur berdasarkan tabel routing.'],
                ['Routing yang cocok untuk jaringan kecil karena sederhana dan ringan adalah...', ['Dinamis', 'Statis', 'Tidak ada yang cocok', 'Hanya OSPF'], 1, 'Pada jaringan kecil rute jarang berubah sehingga routing statis memadai.'],
                ['Perintah rute statis pada router Cisco diawali dengan...', ['ip address', 'show route', 'ip route', 'ip dhcp'], 2, 'Contoh: ip route 192.168.2.0 255.255.255.0 10.0.0.2.'],
                ['Perintah menambah rute statis pada MikroTik adalah...', ['/ip address print', '/ip route add', '/ip dhcp-server setup', '/system reset'], 1, 'Contoh: /ip route add dst-address=192.168.2.0/24 gateway=10.0.0.2.'],
                ['Keunggulan routing dinamis dibanding statis adalah...', ['Konfigurasinya selalu lebih sederhana', 'Menyesuaikan diri otomatis ketika topologi berubah', 'Tidak memerlukan router', 'Tidak memakai protokol apa pun'], 1, 'Router saling bertukar informasi rute secara otomatis.'],
                ['Kekurangan routing dinamis adalah...', ['Tidak dapat dipakai di jaringan besar', 'Konfigurasinya lebih kompleks', 'Tidak bisa bertukar informasi rute', 'Hanya bekerja pada satu router'], 1, 'Karena itu routing dinamis cocok untuk jaringan besar yang sering berubah.'],
                ['Pada perintah ip route 192.168.2.0 255.255.255.0 10.0.0.2, alamat 10.0.0.2 adalah...', ['Jaringan tujuan', 'Subnet mask', 'Next hop atau gateway tujuan', 'Alamat broadcast'], 2, 'Itu alamat router berikutnya yang dituju untuk mencapai jaringan 192.168.2.0.'],
            ],

            'VLAN' => [
                ['VLAN adalah singkatan dari...', ['Variable Local Network', 'Virtual LAN', 'Visible LAN', 'Verified LAN'], 1, 'VLAN membagi satu switch fisik menjadi beberapa jaringan logika.'],
                ['Manfaat VLAN adalah...', ['Menambah lalu lintas broadcast', 'Mengganti fungsi router', 'Mengurangi lalu lintas broadcast dan meningkatkan keamanan', 'Menghapus kebutuhan switch'], 2, 'Divisi yang berbeda dapat dipisahkan tanpa perangkat tambahan.'],
                ['Port switch yang hanya membawa satu VLAN dan dipakai untuk perangkat pengguna disebut port...', ['Trunk', 'Access', 'Console', 'Uplink'], 1, 'Port trunk membawa banyak VLAN antar-switch.'],
                ['Agar perangkat di VLAN yang berbeda dapat berkomunikasi diperlukan...', ['Hub', 'Repeater', 'Router atau switch layer 3', 'Kabel crossover'], 2, 'Ini disebut inter-VLAN routing.'],
                ['Konfigurasi inter-VLAN dengan satu link antara router dan switch disebut...', ['Port mirroring', 'Router on a stick', 'Link aggregation', 'Port security'], 1, 'Satu interface router dibagi menjadi beberapa subinterface untuk tiap VLAN.'],
                ['VLAN memudahkan pengelompokan perangkat tanpa perlu...', ['Memasang switch baru', 'Memindahkan kabel secara fisik', 'Mengatur alamat IP', 'Menyalakan komputer'], 1, 'Pengelompokan dilakukan lewat konfigurasi, bukan perubahan kabel.'],
                ['Divisi keuangan dan divisi umum sebaiknya dipisah VLAN berbeda agar...', ['Keamanan meningkat karena lalu lintas dipisahkan', 'Kabel menjadi lebih panjang', 'Tidak membutuhkan alamat IP', 'Listrik lebih hemat'], 0, 'Perangkat di VLAN berbeda tidak dapat berhubungan langsung.'],
            ],

            'DHCP Server' => [
                ['DHCP adalah singkatan dari...', ['Domain Host Control Protocol', 'Direct Host Connection Protocol', 'Dynamic Host Configuration Protocol', 'Dynamic Hyper Control Protocol'], 2, 'DHCP membagikan konfigurasi jaringan secara otomatis.'],
                ['Pada proses DORA, tahap ketika client mencari server DHCP adalah...', ['Offer', 'Discover', 'Request', 'Acknowledge'], 1, 'Discover dikirim client secara broadcast.'],
                ['Tahap Offer pada proses DORA dilakukan oleh...', ['Server DHCP', 'Client', 'Switch', 'Server DNS'], 0, 'Server menawarkan alamat IP yang tersedia.'],
                ['Tanpa DHCP, administrator harus...', ['Tidak perlu melakukan apa pun', 'Mengganti semua kabel', 'Mengatur alamat IP tiap perangkat secara manual', 'Mematikan jaringan'], 2, 'DHCP menghemat waktu dan mengurangi kesalahan konfigurasi.'],
                ['Rentang alamat IP yang boleh dibagikan oleh server DHCP disebut...', ['Routing table', 'Lease table', 'MAC table', 'Address pool'], 3, 'Address pool menentukan alamat awal dan akhir yang bisa dipinjamkan.'],
                ['Perintah konfigurasi awal DHCP server pada MikroTik adalah...', ['/ip route add', '/ip dhcp-server setup', '/system reboot', '/interface print'], 1, 'Perintah ini membimbing pengaturan pool, gateway, DNS, dan lease time.'],
                ['Jika lease time sebuah alamat IP habis, maka...', ['Komputer otomatis mati', 'Alamat harus diperpanjang atau diminta kembali oleh client', 'Jaringan terhapus', 'Alamat menjadi IP publik'], 1, 'Client biasanya memperpanjang sebelum lease habis.'],
            ],

            'DNS Server' => [
                ['Fungsi utama DNS adalah...', ['Membagikan alamat IP otomatis', 'Menyaring paket berbahaya', 'Menerjemahkan nama domain menjadi alamat IP', 'Mengenkripsi data VPN'], 2, 'Nama yang mudah diingat diubah menjadi alamat IP.'],
                ['Record DNS yang memetakan nama ke alamat IPv6 adalah...', ['A', 'AAAA', 'MX', 'NS'], 1, 'Record A untuk IPv4, AAAA untuk IPv6.'],
                ['Record yang membuat nama alias menunjuk ke nama lain adalah...', ['A', 'MX', 'NS', 'CNAME'], 3, 'CNAME berasal dari Canonical Name.'],
                ['Record yang menunjukkan server DNS yang berwenang atas sebuah domain adalah...', ['MX', 'NS', 'A', 'CNAME'], 1, 'NS berasal dari Name Server.'],
                ['Urutan penyelesaian nama pada DNS yang benar adalah...', ['Authoritative server, TLD server, root server', 'TLD server, root server, authoritative server', 'Root server, TLD server, authoritative server', 'Root server, authoritative server, TLD server'], 2, 'Dimulai dari root, lalu TLD seperti .id atau .com, lalu server milik domain.'],
                ['Penyimpanan hasil pencarian DNS sementara oleh resolver agar permintaan berikutnya lebih cepat disebut...', ['Lease', 'Tunnel', 'Cache', 'Gateway'], 2, 'Cache mempercepat pencarian nama yang sering diminta.'],
                ['Manakah yang merupakan contoh TLD (top level domain)?', ['www', 'contoh.sch.id', '192.168.1.1', '.id'], 3, 'TLD adalah bagian paling akhir dari nama domain, misalnya .id atau .com.'],
            ],

            // ===================== KELAS XII =====================

            'Pengenalan WAN dan VPN' => [
                ['WAN dipakai untuk menghubungkan...', ['Perangkat dalam satu meja', 'Jaringan yang berjauhan, misalnya kantor pusat dan cabang', 'Hanya perangkat Bluetooth', 'Dua kabel UTP'], 1, 'WAN mencakup jarak jauh antar kota atau antar negara.'],
                ['Jalur sewa khusus dari operator untuk menghubungkan dua lokasi disebut...', ['Hotspot', 'Loopback', 'Bluetooth', 'Leased line'], 3, 'Leased line stabil tetapi biayanya mahal.'],
                ['Manakah contoh teknologi WAN dari operator?', ['USB', 'HTML', 'MPLS', 'ARP'], 2, 'Metro ethernet dan MPLS juga termasuk teknologi WAN.'],
                ['Keunggulan VPN dibanding jalur sewa khusus adalah...', ['Biayanya jauh lebih murah', 'Selalu lebih cepat', 'Tidak memakai enkripsi', 'Tidak membutuhkan internet'], 0, 'VPN memanfaatkan internet yang sudah ada.'],
                ['VPN remote access dipakai untuk...', ['Menghubungkan dua kantor cabang', 'Menghubungkan satu pengguna, misalnya karyawan di rumah, ke jaringan kantor', 'Membagikan alamat IP otomatis', 'Menerjemahkan nama domain'], 1, 'Site-to-site menghubungkan jaringan dengan jaringan.'],
                ['Data pada VPN dienkripsi supaya...', ['Tetap aman saat melewati jaringan publik', 'Kabelnya lebih murah', 'Alamat IP berubah sendiri', 'Jaraknya menjadi lebih jauh'], 0, 'Enkripsi mencegah data dibaca pihak lain di internet.'],
                ['Protokol VPN yang umum dipakai adalah...', ['HTTP dan FTP', 'SMTP dan POP3', 'IPsec dan OpenVPN', 'ARP dan RARP'], 2, 'WireGuard juga termasuk protokol VPN.'],
            ],

            'VoIP dan Telepon IP' => [
                ['VoIP adalah singkatan dari...', ['Video over IP', 'Voice over IP', 'Voice on Internet Page', 'Virtual over IP'], 1, 'Suara dikirim sebagai paket data melalui jaringan IP.'],
                ['Contoh IP PBX yang sering dipakai adalah...', ['Nginx', 'Wireshark', 'Apache', 'Asterisk'], 3, 'IP PBX mengatur pembuatan dan perpindahan panggilan.'],
                ['Fungsi gateway pada sistem VoIP adalah...', ['Membagikan alamat IP', 'Menyimpan email', 'Menghubungkan VoIP dengan jaringan telepon biasa', 'Mengenkripsi harddisk'], 2, 'Gateway memungkinkan panggilan antara VoIP dan telepon konvensional.'],
                ['Perangkat pengguna pada VoIP adalah...', ['Terminator', 'IP phone atau softphone', 'Hub', 'Crimping tool'], 1, 'Softphone adalah aplikasi telepon di komputer atau ponsel.'],
                ['Latency pada jaringan VoIP berarti...', ['Keterlambatan paket', 'Variasi keterlambatan', 'Paket yang hilang', 'Kapasitas kabel'], 0, 'Latency tinggi membuat percakapan terasa tertunda.'],
                ['Packet loss pada VoIP berarti...', ['Keterlambatan paket', 'Variasi keterlambatan', 'Kapasitas kabel', 'Paket yang hilang selama pengiriman'], 3, 'Packet loss membuat suara putus-putus.'],
                ['QoS pada jaringan VoIP berfungsi untuk...', ['Menghapus paket data', 'Memprioritaskan paket suara', 'Mengganti alamat IP', 'Menambah jumlah port'], 1, 'Paket suara didahulukan agar kualitas panggilan terjaga.'],
            ],

            'Firewall dan Dasar Keamanan Jaringan' => [
                ['Confidentiality pada prinsip CIA berarti...', ['Layanan selalu tersedia', 'Data hanya dapat dibaca oleh pihak yang berhak', 'Data tidak diubah tanpa izin', 'Data dihapus berkala'], 1, 'Kerahasiaan dijaga misalnya dengan enkripsi dan hak akses.'],
                ['Integrity pada prinsip CIA berarti...', ['Data hanya dapat dibaca pihak berhak', 'Layanan selalu tersedia', 'Data tidak diubah tanpa izin', 'Data selalu dienkripsi'], 2, 'Keutuhan memastikan data tetap asli.'],
                ['Availability pada prinsip CIA berarti...', ['Data tidak dapat dibaca', 'Data tidak diubah', 'Layanan tetap dapat diakses saat dibutuhkan', 'Data dienkripsi'], 2, 'Contoh ancamannya adalah serangan DoS.'],
                ['Firewall stateful berbeda dari stateless karena...', ['Hanya memeriksa tiap paket secara terpisah', 'Melacak status koneksi', 'Menghapus virus', 'Mengubah alamat IP'], 1, 'Firewall stateless hanya memeriksa tiap paket tanpa mengingat koneksi.'],
                ['Aturan firewall biasanya menyaring lalu lintas berdasarkan...', ['Warna kabel', 'Merek perangkat', 'Alamat asal dan tujuan, port, dan protokol', 'Ukuran layar'], 2, 'Aturan menentukan lalu lintas mana yang diizinkan atau ditolak.'],
                ['Phishing adalah...', ['Membanjiri layanan sampai tidak bisa diakses', 'Menyadap komunikasi di tengah jalan', 'Perangkat lunak berbahaya', 'Menipu pengguna agar menyerahkan data pribadi'], 3, 'Biasanya lewat pesan atau situs palsu.'],
                ['Pada serangan man-in-the-middle, penyerang...', ['Menyadap atau mengubah komunikasi di tengah jalan', 'Membanjiri server dengan permintaan', 'Menipu lewat email', 'Memutus kabel listrik'], 0, 'Penyerang berada di antara dua pihak yang berkomunikasi.'],
            ],
        ];
    }
}
