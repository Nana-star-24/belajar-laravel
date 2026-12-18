<?php

return [
    'mapel' => 'Teknologi Jaringan Berbasis Luas (WAN)',
    'judul' => 'Pengenalan WAN dan VPN',
    'ringkasan' => 'Menjelaskan teknologi WAN, topologi dan pilihan koneksi antarlokasi, serta cara kerja VPN, jenis, protokol, dan contoh penerapannya.',
    'konten' => <<<'TXT'
Sebuah perusahaan punya kantor pusat di Jakarta dan cabang di Surabaya. Karyawan di kedua kota perlu memakai aplikasi dan file yang sama. LAN hanya menjangkau satu gedung, jadi dibutuhkan jaringan yang menghubungkan lokasi yang berjauhan. Itulah peran WAN.

## Apa Itu WAN?

WAN (Wide Area Network) adalah jaringan yang menghubungkan beberapa jaringan lokal (LAN) yang terpisah jarak jauh, bisa antarkota, antarpulau, bahkan antarnegara. Internet adalah WAN terbesar di dunia.

Perbedaan utama dengan LAN: pada WAN, penghubung antarlokasi biasanya disediakan oleh penyedia layanan (ISP atau operator telekomunikasi), sehingga ada biaya langganan dan kita tidak memiliki kabelnya sendiri.

| Aspek | LAN | WAN |
|---|---|---|
| Jangkauan | Satu gedung atau kampus | Antarkota hingga antarnegara |
| Kepemilikan | Dimiliki dan dikelola sendiri | Memakai layanan operator |
| Kecepatan | Sangat tinggi dan murah | Bervariasi, biaya lebih besar |
| Latensi | Sangat rendah | Lebih tinggi karena jarak jauh |
| Teknologi | Ethernet, Wi-Fi | Leased line, MPLS, fiber, VPN |

## Perangkat pada WAN

- Router: penghubung utama antara LAN dan WAN, meneruskan paket antarjaringan.
- Modem atau ONT: mengubah sinyal dari operator (DSL, kabel, atau fiber) agar dapat dipakai router.
- Switch WAN dan perangkat operator: dikelola penyedia layanan di sisi mereka.

Router di tepi jaringan yang menghadap WAN disebut edge router. Pengaturan alamat IP publik, NAT, dan routing ke ISP dilakukan di sini.

## Topologi WAN

- Point-to-point: dua lokasi dihubungkan langsung oleh satu jalur. Sederhana dan stabil.
- Hub-and-spoke: satu lokasi pusat (hub) terhubung ke banyak cabang (spoke). Pengelolaan terpusat, tetapi komunikasi antarcabang harus lewat pusat.
- Full mesh: setiap lokasi terhubung langsung ke semua lokasi lain. Sangat andal, tetapi mahal.
- Partial mesh: sebagian lokasi saling terhubung langsung sebagai kompromi biaya dan keandalan.

## Pilihan Teknologi WAN

| Teknologi | Keterangan | Kelebihan | Kekurangan |
|---|---|---|---|
| Leased line | Jalur sewa khusus dan eksklusif antar dua lokasi | Bandwidth terjamin, stabil, aman | Mahal, tidak fleksibel |
| Metro Ethernet | Ethernet antarlokasi dalam satu kota atau wilayah dari operator | Mudah diintegrasikan dengan LAN, kecepatan tinggi | Terbatas wilayah layanan |
| MPLS | Jaringan privat operator yang meneruskan paket berdasarkan label | Kualitas layanan (QoS) baik, mendukung banyak cabang | Biaya langganan tinggi |
| Broadband dan fiber (FTTH) | Koneksi Internet kecepatan tinggi dari ISP | Murah dan mudah didapat | Bandwidth tidak selalu dijamin |
| Seluler 4G dan 5G, satelit | Koneksi nirkabel jarak jauh | Menjangkau daerah tanpa kabel | Latensi dan biaya lebih tinggi |

Catatan: Pilihan teknologi menyeimbangkan tiga hal: biaya, kecepatan dan jaminan kualitas, serta keamanan. Banyak organisasi kini memakai koneksi Internet biasa yang diamankan dengan VPN sebagai pengganti jalur sewa yang mahal.

## Dua Cara Membawa Data: Circuit dan Packet

- Circuit switching: jalur khusus dibentuk selama komunikasi berlangsung, seperti telepon rumah dahulu. Kualitas terjamin tetapi boros.
- Packet switching: data dipecah menjadi paket yang dapat melewati jalur berbeda lalu disusun kembali. Efisien dan dipakai pada Internet modern.

## Mengapa Dibutuhkan VPN?

Jika dua kantor dihubungkan lewat Internet, data melewati jaringan publik yang bisa disadap. Jalur sewa memang aman tetapi mahal. VPN memberi jalan tengah: biaya Internet biasa dengan keamanan yang mendekati jaringan privat.

## Apa Itu VPN?

VPN (Virtual Private Network) adalah teknologi yang membuat jaringan privat virtual di atas jaringan publik. VPN membuat terowongan (tunnel) terenkripsi sehingga dua lokasi atau perangkat seolah-olah berada dalam satu jaringan privat.

[gambar: vpn-site-to-site.svg | Dua LAN terhubung lewat terowongan VPN terenkripsi melintasi Internet]

Empat hal yang diberikan VPN:

- Tunneling: paket asli dibungkus di dalam paket lain untuk dikirim lewat Internet.
- Enkripsi (kerahasiaan): isi paket diacak sehingga penyadap hanya melihat data tidak bermakna.
- Autentikasi: memastikan kedua ujung terowongan memang pihak yang sah.
- Integritas: memastikan data tidak diubah selama perjalanan.

## Jenis VPN

- Site-to-site: menghubungkan dua jaringan sekaligus, misalnya kantor pusat dan cabang. Dua router atau firewall menjadi ujung terowongan, dan komputer di dalam LAN tidak perlu menjalankan aplikasi VPN apa pun.
- Remote access: menghubungkan satu pengguna, misalnya guru yang bekerja dari rumah, ke jaringan sekolah. Perangkat pengguna menjalankan aplikasi VPN client.

## Protokol VPN

| Protokol | Ciri utama | Port bawaan |
|---|---|---|
| IPsec | Standar luas pada router dan firewall, memakai IKE untuk negosiasi kunci dan ESP untuk enkripsi | UDP 500 dan 4500 |
| L2TP/IPsec | L2TP membuat terowongan, IPsec mengamankannya | UDP 1701 (dengan IPsec) |
| OpenVPN | Open source, fleksibel, berbasis SSL/TLS | UDP 1194 |
| WireGuard | Modern, sederhana, cepat, kode ringkas | UDP 51820 |
| SSTP | Membawa VPN lewat HTTPS, mudah menembus firewall | TCP 443 |
| PPTP | Lama dan sudah dianggap tidak aman | TCP 1723 |

Penting: Hindari PPTP untuk data yang penting karena enkripsinya sudah lemah. Pilih IPsec, OpenVPN, atau WireGuard.

## Contoh Penerapan Site-to-Site

Skenario: kantor pusat memakai LAN 192.168.1.0/24 dan cabang 192.168.2.0/24. Kedua router terhubung ke Internet dengan IP publik. Terowongan memakai alamat 10.10.10.1 (pusat) dan 10.10.10.2 (cabang).

1. Pastikan kedua router bisa saling menjangkau lewat IP publiknya (uji dengan ping).
2. Buat interface terowongan dan tentukan kunci atau sertifikat di kedua ujung.
3. Beri alamat IP pada ujung terowongan (10.10.10.1 dan 10.10.10.2).
4. Tambahkan rute: jaringan cabang lewat terowongan di pusat, dan sebaliknya.
5. Izinkan lalu lintas VPN pada firewall (port protokol yang dipakai).
6. Uji dengan ping antar-LAN dan periksa bahwa status terowongan aktif.

Contoh berkas konfigurasi WireGuard di sisi pusat:

```ini
[Interface]
PrivateKey = <kunci-privat-pusat>
Address = 10.10.10.1/24
ListenPort = 51820

[Peer]
PublicKey = <kunci-publik-cabang>
AllowedIPs = 10.10.10.2/32, 192.168.2.0/24
Endpoint = 198.51.100.20:51820
```

Bagian AllowedIPs menentukan jaringan mana yang boleh dilewatkan lewat terowongan ke peer tersebut. Di sini 192.168.2.0/24 adalah LAN cabang. Konfigurasi di sisi cabang dibuat serupa dengan alamat dan kunci yang dibalik. Alamat 198.51.100.20 dan 203.0.113.10 pada contoh ini adalah alamat dokumentasi, bukan alamat sungguhan.

## Hal yang Perlu Diperhatikan

- MTU: pembungkusan paket menambah ukuran header. Jika MTU tidak disesuaikan, file besar bisa gagal terkirim atau lambat.
- Tumpang tindih subnet: LAN pusat dan cabang harus memakai subnet berbeda. Jika keduanya 192.168.1.0/24, routing tidak bisa dilakukan.
- Keamanan kunci: kunci privat dan pre-shared key harus dijaga dan tidak dibagikan sembarangan.
- Ketersediaan: jika koneksi Internet salah satu lokasi putus, terowongan ikut terputus. Pertimbangkan jalur cadangan.
- Performa: kecepatan VPN dibatasi bandwidth Internet dan kemampuan enkripsi perangkat.

## Menangani Masalah Umum

- Terowongan tidak terbentuk: periksa konektivitas IP publik, kesamaan kunci atau pre-shared key, dan apakah firewall menutup port VPN.
- Terowongan aktif tetapi LAN tidak bisa saling ping: periksa rute dan aturan firewall pada kedua router.
- Terowongan sering putus: periksa kestabilan koneksi Internet dan pengaturan keepalive.
- Hanya sebagian lalu lintas yang lewat: periksa daftar jaringan yang diizinkan (misalnya AllowedIPs atau policy IPsec).

Tips: Saat belajar, simulasikan VPN dengan dua router virtual dan satu router lagi sebagai Internet di tengah. Ubah satu pengaturan pada satu waktu supaya mudah menemukan sebab ketika terowongan gagal.

## Ringkasan

- WAN menghubungkan LAN yang berjauhan lewat layanan operator.
- Pilihan WAN: leased line, metro ethernet, MPLS, broadband atau fiber, serta seluler dan satelit. Setiap pilihan menyeimbangkan biaya, kualitas, dan keamanan.
- VPN membuat terowongan terenkripsi di atas Internet dengan tunneling, enkripsi, autentikasi, dan integritas.
- Site-to-site menghubungkan dua jaringan, remote access menghubungkan satu pengguna.
- Protokol yang umum: IPsec, OpenVPN, dan WireGuard. Hindari PPTP.
- Subnet di tiap lokasi harus berbeda agar routing lewat terowongan berfungsi.
TXT,
];
