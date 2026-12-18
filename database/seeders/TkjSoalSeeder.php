<?php

namespace Database\Seeders;

use App\Models\TkjMateri;
use App\Models\TkjSoal;
use Illuminate\Database\Seeder;

/**
 * Soal latihan bawaan (3 soal per materi contoh).
 * Aman dijalankan berulang kali:  php artisan db:seed --class=TkjSoalSeeder
 * Guru bisa menambah dan memperbaiki soal dari menu Kurikulum TKJ > Soal.
 */
class TkjSoalSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->bank() as $judul => $daftar) {
            $materi = TkjMateri::where('judul', $judul)->first();

            if (! $materi) {
                continue;
            }

            foreach ($daftar as $i => [$tanya, $opsi, $benar, $penjelasan]) {
                TkjSoal::firstOrCreate(
                    ['tkj_materi_id' => $materi->id, 'pertanyaan' => $tanya],
                    ['opsi' => $opsi, 'jawaban_benar' => $benar, 'penjelasan' => $penjelasan, 'urutan' => $i + 1]
                );
            }
        }
    }

    // [pertanyaan, [pilihan...], nomor jawaban benar (mulai 0), penjelasan]
    private function bank(): array
    {
        return [

            'Pengenalan Jaringan Komputer' => [
                ['Jaringan yang mencakup satu gedung sekolah termasuk jenis...', ['PAN', 'LAN', 'MAN', 'WAN'], 1, 'LAN mencakup area terbatas seperti satu ruangan atau satu gedung.'],
                ['Internet adalah contoh jaringan...', ['LAN', 'MAN', 'PAN', 'WAN'], 3, 'Internet menghubungkan jaringan di seluruh dunia, jadi termasuk WAN terbesar.'],
                ['Pada model peer-to-peer, setiap komputer...', ['Hanya berperan sebagai client', 'Setara dan bisa menjadi client sekaligus server', 'Hanya berperan sebagai server', 'Tidak boleh berbagi file'], 1, 'Peer-to-peer tidak memakai server khusus, semua komputer berkedudukan setara.'],
            ],

            'Topologi Jaringan' => [
                ['Topologi yang semua perangkatnya terhubung ke satu titik pusat seperti switch adalah...', ['Bus', 'Star', 'Ring', 'Mesh'], 1, 'Itulah ciri topologi star.'],
                ['Kelemahan utama topologi star adalah...', ['Boros kabel', 'Jika perangkat pusat mati, seluruh jaringan ikut mati', 'Sulit menambah perangkat', 'Data hanya berjalan satu arah'], 1, 'Semua lalu lintas melewati perangkat pusat.'],
                ['Topologi dengan banyak jalur alternatif sehingga sangat andal tetapi mahal adalah...', ['Bus', 'Ring', 'Mesh', 'Tree'], 2, 'Pada mesh setiap perangkat terhubung langsung ke perangkat lain.'],
            ],

            'Perangkat Jaringan' => [
                ['Perangkat yang meneruskan data hanya ke port tujuan berdasarkan MAC address adalah...', ['Hub', 'Switch', 'Repeater', 'Modem'], 1, 'Hub meneruskan ke semua port, switch hanya ke port tujuan.'],
                ['Perangkat yang menghubungkan dua jaringan berbeda berdasarkan alamat IP adalah...', ['Switch', 'Hub', 'Router', 'NIC'], 2, 'Router menentukan jalur paket antar-jaringan.'],
                ['Alamat fisik unik pada kartu jaringan disebut...', ['IP address', 'MAC address', 'Gateway', 'Subnet mask'], 1, 'MAC address melekat pada NIC.'],
            ],

            'Model OSI dan TCP/IP' => [
                ['Lapisan OSI yang mengatur pengalamatan logika dan pemilihan jalur adalah...', ['Physical', 'Data Link', 'Network', 'Transport'], 2, 'Alamat IP dan router bekerja di lapisan Network.'],
                ['Berapa jumlah lapisan pada model OSI?', ['4', '5', '7', '9'], 2, 'Physical, Data Link, Network, Transport, Session, Presentation, Application.'],
                ['Switch bekerja terutama pada lapisan...', ['Network', 'Data Link', 'Transport', 'Application'], 1, 'Switch memakai MAC address, yaitu alamat lapisan Data Link.'],
            ],

            'Pengalamatan IP Dasar (IPv4)' => [
                ['Alamat IPv4 terdiri atas berapa bit?', ['16', '32', '64', '128'], 1, 'Empat oktet, masing-masing 8 bit.'],
                ['Manakah yang termasuk alamat IP privat?', ['8.8.8.8', '172.40.1.1', '192.168.1.10', '200.10.5.3'], 2, 'Rentang privat: 10.x.x.x, 172.16-31.x.x, dan 192.168.x.x.'],
                ['Subnet mask bawaan kelas C adalah...', ['255.0.0.0', '255.255.0.0', '255.255.255.0', '255.255.255.255'], 2, 'Kelas C memakai 24 bit untuk bagian jaringan.'],
            ],

            'Komponen Utama Komputer' => [
                ['Komponen yang menyimpan data dan program yang sedang dipakai secara sementara adalah...', ['SSD', 'RAM', 'Motherboard', 'Power Supply'], 1, 'Isi RAM hilang saat komputer dimatikan.'],
                ['Media penyimpanan yang jauh lebih cepat daripada HDD adalah...', ['SSD', 'Pita magnetik', 'CD-ROM', 'Disket'], 0, 'SSD tidak memiliki bagian bergerak.'],
                ['Fungsi power supply adalah...', ['Mengolah data', 'Mengubah listrik AC menjadi tegangan DC untuk komponen', 'Menyimpan file', 'Menampilkan gambar'], 1, 'Komponen komputer membutuhkan tegangan DC.'],
            ],

            'Subnetting dan VLSM' => [
                ['Rumus jumlah host yang dapat dipakai pada sebuah subnet adalah...', ['2^n', '2^n - 2', '2^n + 2', 'n^2'], 1, 'Dua alamat dikurangi karena dipakai sebagai alamat network dan broadcast.'],
                ['Subnet mask untuk prefix /26 adalah...', ['255.255.255.0', '255.255.255.128', '255.255.255.192', '255.255.255.224'], 2, '/26 berarti 26 bit jaringan, jadi oktet keempat bernilai 192.'],
                ['Berapa host yang dapat dipakai pada satu subnet /26?', ['30', '62', '64', '126'], 1, '2^6 = 64 alamat, dikurangi 2 menjadi 62 host.'],
            ],

            'Routing Statis dan Dinamis' => [
                ['Routing yang rutenya dimasukkan manual oleh administrator disebut...', ['Dinamis', 'Statis', 'Hybrid', 'Adaptif'], 1, 'Pada routing statis semua rute ditulis sendiri.'],
                ['Manakah yang merupakan protokol routing dinamis?', ['OSPF', 'DHCP', 'DNS', 'HTTP'], 0, 'RIP dan OSPF adalah protokol routing dinamis.'],
                ['Kelemahan routing statis adalah...', ['Konfigurasinya sangat rumit di jaringan kecil', 'Tidak menyesuaikan diri otomatis jika ada jalur yang putus', 'Tidak bisa dipakai di router', 'Selalu lebih lambat daripada routing dinamis'], 1, 'Jika jalur berubah, administrator harus memperbarui rute sendiri.'],
            ],

            'VLAN' => [
                ['Setiap VLAN merupakan satu...', ['Collision domain', 'Broadcast domain', 'Routing domain', 'DNS zone'], 1, 'Broadcast tidak melewati batas VLAN.'],
                ['Port yang membawa banyak VLAN sekaligus antar-switch disebut...', ['Access', 'Trunk', 'Console', 'Mirror'], 1, 'Port access hanya membawa satu VLAN.'],
                ['Standar penandaan (tagging) VLAN adalah...', ['IEEE 802.3', 'IEEE 802.11', 'IEEE 802.1Q', 'IEEE 802.15'], 2, '802.1Q menambahkan tag VLAN pada frame.'],
            ],

            'DHCP Server' => [
                ['Urutan proses DHCP yang benar adalah...', ['Discover, Offer, Request, Acknowledge', 'Offer, Discover, Acknowledge, Request', 'Request, Offer, Discover, Acknowledge', 'Acknowledge, Request, Offer, Discover'], 0, 'Singkatannya DORA.'],
                ['Jangka waktu peminjaman alamat IP oleh DHCP disebut...', ['Lease time', 'Time to live', 'Timeout', 'Uptime'], 0, 'Setelah lease time habis, alamat harus diperpanjang.'],
                ['Selain alamat IP, DHCP juga membagikan...', ['Hanya password Wi-Fi', 'Subnet mask, gateway, dan DNS', 'Hanya nama komputer', 'Sertifikat digital'], 1, 'Konfigurasi dasar jaringan dibagikan sekaligus.'],
            ],

            'DNS Server' => [
                ['DNS bekerja pada port...', ['21', '53', '80', '443'], 1, 'Port 53 dipakai DNS.'],
                ['Record yang memetakan nama domain ke alamat IPv4 adalah...', ['MX', 'CNAME', 'A', 'NS'], 2, 'Record AAAA dipakai untuk IPv6.'],
                ['Record MX berfungsi untuk...', ['Menunjuk server yang menerima email', 'Membuat nama alias', 'Menunjuk alamat IPv6', 'Menunjuk server DNS yang berwenang'], 0, 'MX berasal dari Mail Exchanger.'],
            ],

            'Pengenalan WAN dan VPN' => [
                ['VPN bekerja dengan membuat...', ['Kabel baru', 'Terowongan terenkripsi melalui internet', 'Salinan dari internet', 'Server DNS baru'], 1, 'Data dibungkus dan dienkripsi sehingga aman melewati jaringan publik.'],
                ['VPN yang menghubungkan dua jaringan kantor disebut...', ['Remote access', 'Site-to-site', 'Peer-to-peer', 'Client-server'], 1, 'Remote access menghubungkan satu pengguna ke jaringan kantor.'],
                ['Manakah yang merupakan protokol VPN?', ['WireGuard', 'HTTP', 'SMTP', 'FTP'], 0, 'IPsec dan OpenVPN juga termasuk protokol VPN.'],
            ],

            'VoIP dan Telepon IP' => [
                ['Protokol yang dipakai untuk memulai dan mengakhiri panggilan VoIP adalah...', ['RTP', 'SIP', 'DNS', 'SMTP'], 1, 'SIP mengatur sesi panggilan.'],
                ['Variasi keterlambatan paket suara disebut...', ['Jitter', 'Bandwidth', 'Throughput', 'Latency'], 0, 'Jitter yang tinggi membuat suara terputus-putus.'],
                ['Protokol yang membawa data suara sebenarnya pada VoIP adalah...', ['SIP', 'RTP', 'ARP', 'ICMP'], 1, 'RTP mengangkut data suara secara real-time.'],
            ],

            'Firewall dan Dasar Keamanan Jaringan' => [
                ['Tiga prinsip CIA dalam keamanan informasi adalah...', ['Confidentiality, Integrity, Availability', 'Control, Identity, Access', 'Cache, Internet, Authentication', 'Connection, Interface, Application'], 0, 'Kerahasiaan, keutuhan, dan ketersediaan.'],
                ['Praktik firewall yang baik adalah...', ['Mengizinkan semua lalu lintas lalu memblokir yang berbahaya', 'Menolak semua lalu lintas lalu hanya mengizinkan yang diperlukan', 'Mematikan firewall saat jaringan lambat', 'Hanya memblokir port 80'], 1, 'Prinsip default deny lebih aman.'],
                ['Serangan yang membanjiri layanan sampai tidak dapat diakses disebut...', ['Phishing', 'DoS atau DDoS', 'Man-in-the-middle', 'Malware'], 1, 'DDoS berasal dari banyak sumber sekaligus.'],
            ],
        ];
    }
}
