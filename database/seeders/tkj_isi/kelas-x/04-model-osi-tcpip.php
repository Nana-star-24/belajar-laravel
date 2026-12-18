<?php

return [
    'mapel' => 'Dasar-dasar Teknik Jaringan Komputer dan Telekomunikasi',
    'judul' => 'Model OSI dan TCP/IP',
    'ringkasan' => 'Memahami tujuh lapisan model OSI, empat lapisan TCP/IP, proses enkapsulasi data, serta perbedaan TCP dan UDP.',
    'konten' => <<<'TXT'
Ketika kamu membuka sebuah situs web, data berpindah melewati banyak perangkat dan teknologi yang dibuat oleh banyak pabrik berbeda. Supaya semuanya bisa saling bekerja sama, dibutuhkan "bahasa" dan pembagian tugas yang disepakati bersama. Itulah fungsi model referensi jaringan: OSI dan TCP/IP.

## Mengapa Perlu Model Berlapis?

Model berlapis memecah proses komunikasi yang rumit menjadi tugas-tugas kecil. Tiap lapisan hanya mengurus bagiannya sendiri dan berhubungan dengan lapisan di atas serta di bawahnya. Keuntungannya:

- Perangkat dari pabrik berbeda tetap bisa saling terhubung karena memakai standar yang sama.
- Mencari kerusakan lebih mudah karena masalah bisa dilokalisasi per lapisan.
- Perubahan di satu lapisan tidak mengganggu lapisan lain.
- Belajar dan mengajar jaringan lebih terstruktur.

## Model OSI: Tujuh Lapisan

OSI (Open Systems Interconnection) dibuat oleh organisasi standar ISO. Modelnya terdiri atas tujuh lapisan, dihitung dari bawah ke atas.

[gambar: model-osi-tcpip.svg | Tujuh lapisan OSI beserta fungsi, contoh protokol, dan padanannya di TCP/IP]

| No | Lapisan | Tugas utama | Contoh |
|---|---|---|---|
| 7 | Application | Menyediakan layanan jaringan untuk aplikasi pengguna | HTTP, FTP, SMTP, DNS |
| 6 | Presentation | Mengatur format data, enkripsi, dan kompresi | JPEG, SSL/TLS |
| 5 | Session | Membuka, mengatur, dan menutup sesi komunikasi | NetBIOS, RPC |
| 4 | Transport | Pengiriman data antar proses secara andal atau cepat | TCP, UDP |
| 3 | Network | Pengalamatan logika (IP) dan pemilihan jalur | IP, ICMP, router |
| 2 | Data Link | Pengalamatan fisik (MAC) dan akses media | Ethernet, switch |
| 1 | Physical | Mengirim sinyal melalui media fisik | Kabel UTP, serat optik, hub |

Tips: Supaya mudah hafal urutan dari lapisan 7 ke 1, pakai kalimat "All People Seem To Need Data Processing" (Application, Presentation, Session, Transport, Network, Data Link, Physical). Dari lapisan 1 ke 7 bisa dengan "Please Do Not Throw Sausage Pizza Away".

## Satuan Data pada Tiap Lapisan

Data yang berpindah memiliki nama berbeda di setiap lapisan, disebut PDU (Protocol Data Unit).

| Lapisan | PDU |
|---|---|
| Application, Presentation, Session | Data |
| Transport | Segment (TCP) atau datagram (UDP) |
| Network | Packet |
| Data Link | Frame |
| Physical | Bit |

## Enkapsulasi dan Dekapsulasi

Ketika pengirim mengirim data, data turun dari lapisan atas ke bawah. Tiap lapisan menambahkan informasi kepala (header) sebagai "bungkus". Proses membungkus ini disebut enkapsulasi. Di sisi penerima, bungkus dibuka satu per satu dari lapisan bawah ke atas, yang disebut dekapsulasi.

[gambar: enkapsulasi.svg | Data dibungkus header di tiap lapisan hingga menjadi bit yang dikirim lewat kabel]

Contoh: Kamu mengirim email. Aplikasi email membuat data. Lapisan Transport menambah header TCP (port) menjadi segment. Lapisan Network menambah header IP (alamat asal dan tujuan) menjadi packet. Lapisan Data Link menambah header MAC menjadi frame. Terakhir lapisan Physical mengubahnya menjadi bit-bit sinyal yang dikirim melalui kabel.

## Perangkat dan Lapisan OSI

Mengetahui perangkat bekerja di lapisan mana sangat membantu saat troubleshooting.

- Hub dan kabel: lapisan 1 (Physical)
- Switch dan NIC: lapisan 2 (Data Link), karena memakai MAC address
- Router: lapisan 3 (Network), karena memakai IP address

Penting: Lapisan Network bertugas pengalamatan logika dan pemilihan jalur, sedangkan switch bekerja terutama pada lapisan Data Link. Dua hal ini sering diujikan.

## Model TCP/IP: Empat Lapisan

TCP/IP adalah model yang benar-benar dipakai di Internet. Modelnya lebih ringkas, hanya empat lapisan.

| Lapisan TCP/IP | Padanan di OSI | Contoh protokol |
|---|---|---|
| Application | Application, Presentation, Session (7-5) | HTTP, HTTPS, DNS, SMTP, FTP |
| Transport | Transport (4) | TCP, UDP |
| Internet | Network (3) | IP, ICMP |
| Network Access | Data Link dan Physical (2-1) | Ethernet, Wi-Fi |

## TCP dan UDP

Pada lapisan Transport ada dua protokol utama.

| Aspek | TCP | UDP |
|---|---|---|
| Koneksi | Membuat koneksi lebih dulu (three-way handshake) | Tanpa koneksi |
| Keandalan | Menjamin data sampai dan berurutan | Tidak ada jaminan |
| Kecepatan | Lebih lambat | Lebih cepat dan ringan |
| Contoh pemakaian | Web, email, transfer file | Streaming, game online, panggilan suara, DNS |

### Nomor Port yang Perlu Dikenal

| Layanan | Port | Protokol |
|---|---|---|
| HTTP | 80 | TCP |
| HTTPS | 443 | TCP |
| FTP | 21 | TCP |
| SSH | 22 | TCP |
| SMTP (kirim email) | 25 | TCP |
| DNS | 53 | UDP dan TCP |

Ingat: Port membedakan layanan di satu komputer yang sama. IP address menunjukkan komputernya, port menunjukkan aplikasinya.

## Ringkasan

- Model berlapis membuat komunikasi jaringan terstruktur dan mudah dilacak masalahnya.
- OSI punya 7 lapisan: Application, Presentation, Session, Transport, Network, Data Link, Physical.
- PDU berturut-turut: data, segment, packet, frame, bit. Data dibungkus saat dikirim (enkapsulasi) dan dibuka saat diterima (dekapsulasi).
- Router bekerja di lapisan Network, switch di Data Link, hub di Physical.
- TCP/IP memiliki 4 lapisan. TCP andal dan berorientasi koneksi, UDP cepat tanpa jaminan.
TXT,
];
