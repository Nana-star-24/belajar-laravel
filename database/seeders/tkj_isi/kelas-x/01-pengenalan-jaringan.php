<?php

return [
    'mapel' => 'Dasar-dasar Teknik Jaringan Komputer dan Telekomunikasi',
    'judul' => 'Pengenalan Jaringan Komputer',
    'ringkasan' => 'Memahami apa itu jaringan komputer, manfaatnya, jenis jaringan berdasarkan jangkauan (PAN, LAN, MAN, WAN), serta model client-server dan peer-to-peer.',
    'konten' => <<<'TXT'
Pernahkah kamu mengirim foto lewat WhatsApp, mencetak tugas dari laptop ke printer sekolah, atau menonton video di YouTube? Semua itu bisa terjadi karena ada jaringan komputer. Di materi ini kamu akan mengenal apa itu jaringan komputer, mengapa jaringan penting, dan jenis-jenisnya.

## Apa Itu Jaringan Komputer?

Jaringan komputer adalah sekumpulan perangkat (komputer, laptop, ponsel, printer, server, dan perangkat lain) yang saling terhubung melalui media tertentu sehingga bisa bertukar data dan berbagi sumber daya. Media penghubungnya bisa berupa kabel (misalnya kabel UTP atau serat optik) maupun nirkabel (misalnya Wi-Fi dan Bluetooth).

Agar bisa saling "mengerti", perangkat-perangkat itu harus memakai aturan komunikasi yang sama. Aturan ini disebut protokol, contohnya TCP/IP, HTTP, dan FTP. Kamu akan mempelajarinya lebih dalam di materi Model OSI dan TCP/IP.

## Mengapa Jaringan Itu Penting?

Dengan jaringan, banyak pekerjaan menjadi lebih cepat, hemat, dan mudah dikelola. Manfaat utamanya:

- Berbagi file dan data: dokumen tugas cukup disimpan di satu tempat lalu diakses banyak orang.
- Berbagi perangkat: satu printer atau satu scanner bisa dipakai seluruh komputer di lab.
- Berbagi koneksi Internet: satu langganan Internet bisa dipakai banyak perangkat sekaligus.
- Komunikasi: surel, pesan instan, dan panggilan video semuanya berjalan di atas jaringan.
- Penyimpanan terpusat dan cadangan data (backup): data penting disimpan di server sehingga lebih aman.
- Menghemat biaya: tidak perlu membeli printer atau perangkat lunak untuk setiap komputer.

Tips: Coba perhatikan lab komputer di sekolahmu. Semua komputer biasanya terhubung ke satu switch, lalu ke router untuk keluar ke Internet. Itulah contoh jaringan yang nyata di sekitarmu.

## Komponen Dasar Sebuah Jaringan

Sebuah jaringan sederhana minimal terdiri atas beberapa komponen berikut.

| Komponen | Penjelasan | Contoh |
|---|---|---|
| Perangkat akhir (host) | Perangkat yang mengirim atau menerima data | PC, laptop, ponsel, printer |
| Perangkat jaringan | Perangkat yang mengatur dan meneruskan data | Switch, router, access point |
| Media transmisi | Jalur yang dilewati sinyal | Kabel UTP, serat optik, gelombang radio |
| Protokol | Aturan komunikasi antar perangkat | TCP/IP, HTTP, DNS |
| Perangkat lunak | Sistem operasi dan aplikasi jaringan | Windows, Linux, browser |

## Jenis Jaringan Berdasarkan Jangkauan

Jaringan dibedakan menurut seberapa luas area yang dijangkaunya. Makin luas jangkauannya, biasanya makin kompleks dan mahal pembangunannya.

[gambar: jenis-jaringan.svg | Perbandingan jangkauan PAN, LAN, MAN, dan WAN]

| Jenis | Kepanjangan | Jangkauan | Contoh |
|---|---|---|---|
| PAN | Personal Area Network | Sangat dekat, sekitar 1 sampai 10 meter | Ponsel dengan earphone Bluetooth |
| LAN | Local Area Network | Satu ruangan atau satu gedung | Lab komputer, jaringan kantor atau rumah |
| MAN | Metropolitan Area Network | Satu kota | Jaringan penghubung kantor cabang dalam satu kota |
| WAN | Wide Area Network | Antar kota, antar negara, bahkan dunia | Internet, jaringan antar cabang bank |

Catatan: Internet adalah contoh WAN terbesar karena menghubungkan jutaan jaringan di seluruh dunia. Jaringan Wi-Fi di sekolah biasanya disebut WLAN (Wireless LAN), yaitu LAN yang memakai media nirkabel.

## Jenis Jaringan Berdasarkan Peran Komputer

Selain jangkauan, jaringan juga dibedakan dari cara komputernya berperan.

[gambar: client-server-p2p.svg | Client-server memakai server pusat, peer to peer menjadikan semua komputer setara]

### Client-Server

Pada model ini ada satu atau lebih komputer khusus yang bertugas sebagai server. Server menyediakan layanan, misalnya penyimpanan file, web, atau email. Komputer lain berperan sebagai client yang meminta layanan itu. Pengelolaan data terpusat sehingga lebih mudah dikontrol dan diamankan, tetapi jika server mati maka layanan ikut terhenti.

### Peer to Peer (P2P)

Pada model ini tidak ada server khusus. Setiap komputer berkedudukan setara dan bisa menjadi client sekaligus server. Modelnya murah dan mudah dipasang sehingga cocok untuk jaringan kecil seperti rumah atau kantor kecil, tetapi sulit dikelola dan diamankan jika komputernya sudah banyak.

| Aspek | Client-Server | Peer to Peer |
|---|---|---|
| Server khusus | Ada | Tidak ada |
| Keamanan | Lebih mudah dikontrol | Diatur di tiap komputer |
| Biaya | Lebih mahal | Lebih murah |
| Cocok untuk | Sekolah, perusahaan, layanan Internet | Rumah atau kantor kecil |

Ingat: Pada peer to peer, setiap komputer setara dan bisa menjadi client sekaligus server. Pada client-server, peran server dan client dipisahkan.

## Ringkasan

- Jaringan komputer adalah kumpulan perangkat yang saling terhubung untuk bertukar data dan berbagi sumber daya.
- Jaringan memerlukan perangkat akhir, perangkat jaringan, media transmisi, dan protokol.
- Menurut jangkauan: PAN (sangat dekat), LAN (satu gedung), MAN (satu kota), WAN (sangat luas, contohnya Internet).
- Menurut peran: client-server (ada server pusat) dan peer to peer (semua setara).
TXT,
];
