<?php

return [
    'mapel' => 'Administrasi Infrastruktur Jaringan',
    'judul' => 'Subnetting dan VLSM',
    'ringkasan' => 'Membagi satu jaringan menjadi beberapa subnet, menghitung network, host, dan broadcast, serta memakai VLSM agar alamat IP terpakai efisien.',
    'konten' => <<<'TXT'
Sebuah sekolah punya satu blok alamat 192.168.1.0/24 untuk lab komputer, ruang guru, tata usaha, dan sambungan antar-router. Kalau semuanya ditaruh dalam satu jaringan, lalu lintas broadcast bercampur dan sulit diatur. Solusinya adalah subnetting: memecah satu jaringan besar menjadi beberapa jaringan kecil yang masing-masing punya tugas sendiri.

## Mengapa Perlu Subnetting?

- Efisiensi alamat: jumlah alamat IP disesuaikan dengan kebutuhan tiap bagian, tidak ada yang terbuang.
- Lalu lintas lebih tertata: broadcast hanya beredar di dalam subnet masing-masing.
- Keamanan dan pengelolaan: tiap subnet bisa diberi aturan akses sendiri, misalnya jaringan siswa dipisah dari jaringan administrasi.
- Mudah mencari gangguan karena masalah terbatas pada satu subnet.

## Mengingat Kembali: Prefix dan Subnet Mask

Subnet mask menentukan bagian network dan bagian host pada alamat IP. Penulisan prefix /n berarti ada n bit bernilai 1 dari kiri pada subnet mask. Contoh: /24 berarti 24 bit pertama untuk network sehingga maskanya 255.255.255.0, sedangkan /26 berarti 26 bit sehingga maskanya 255.255.255.192.

Dalam subnetting kita meminjam bit dari bagian host untuk dijadikan bagian network. Semakin banyak bit yang dipinjam, semakin banyak subnet yang terbentuk, tetapi semakin sedikit host di tiap subnet.

## Rumus yang Perlu Dihafal

- Jumlah subnet = 2 pangkat n, dengan n adalah jumlah bit yang dipinjam dari bagian host.
- Jumlah alamat per subnet = 2 pangkat h, dengan h adalah jumlah bit host yang tersisa.
- Jumlah host yang dapat dipakai = 2 pangkat h dikurangi 2.
- Block size (ukuran blok) = 256 dikurangi nilai oktet subnet mask yang berubah.

Dikurangi 2 karena alamat pertama dipakai sebagai network address dan alamat terakhir sebagai broadcast address. Keduanya tidak boleh dipasang pada perangkat.

## Tabel Prefix yang Sering Dipakai

| Prefix | Subnet mask | Jumlah alamat | Host dipakai | Block size |
|---|---|---|---|---|
| /24 | 255.255.255.0 | 256 | 254 | 256 |
| /25 | 255.255.255.128 | 128 | 126 | 128 |
| /26 | 255.255.255.192 | 64 | 62 | 64 |
| /27 | 255.255.255.224 | 32 | 30 | 32 |
| /28 | 255.255.255.240 | 16 | 14 | 16 |
| /29 | 255.255.255.248 | 8 | 6 | 8 |
| /30 | 255.255.255.252 | 4 | 2 | 4 |

Tips: Prefix /30 hanya menyisakan 2 host sehingga pas untuk link antara dua router. Prefix /31 dan /32 punya penggunaan khusus dan tidak dibahas di tingkat ini.

## Contoh 1: Membagi Menjadi 4 Subnet

Soal: bagi jaringan 192.168.10.0/24 menjadi 4 subnet yang sama besar.

1. Tentukan bit yang dipinjam. Butuh 4 subnet, sedangkan 2 pangkat 2 = 4, jadi pinjam 2 bit.
2. Prefix baru = 24 + 2 = /26, subnet mask 255.255.255.192.
3. Sisa bit host = 32 - 26 = 6, sehingga tiap subnet punya 64 alamat dan 62 host.
4. Block size = 256 - 192 = 64, jadi alamat network naik kelipatan 64.

[gambar: subnetting-blok.svg | Jaringan 192.168.10.0/24 dibagi menjadi empat subnet /26 beserta network, host, dan broadcast]

| Subnet | Network address | Host yang dapat dipakai | Broadcast |
|---|---|---|---|
| 1 | 192.168.10.0 | 192.168.10.1 sampai 192.168.10.62 | 192.168.10.63 |
| 2 | 192.168.10.64 | 192.168.10.65 sampai 192.168.10.126 | 192.168.10.127 |
| 3 | 192.168.10.128 | 192.168.10.129 sampai 192.168.10.190 | 192.168.10.191 |
| 4 | 192.168.10.192 | 192.168.10.193 sampai 192.168.10.254 | 192.168.10.255 |

Catatan: Broadcast sebuah subnet selalu satu angka sebelum network address subnet berikutnya. Contoh: broadcast subnet 1 adalah .63 karena subnet 2 dimulai dari .64.

## Contoh 2: Mencari Subnet dari Sebuah Alamat

Soal: sebuah komputer memakai 192.168.1.77/27. Tentukan network, rentang host, dan broadcast-nya.

1. Prefix /27 berarti subnet mask 255.255.255.224, block size = 256 - 224 = 32.
2. Kelipatan 32 yang tidak melebihi 77 adalah 64. Jadi network address = 192.168.1.64.
3. Subnet berikutnya dimulai dari 96, sehingga broadcast = 192.168.1.95.
4. Host yang dapat dipakai: 192.168.1.65 sampai 192.168.1.94 (30 host).

## Contoh 3: Menentukan Prefix dari Kebutuhan Host

Soal: sebuah ruangan membutuhkan 50 host. Prefix berapa yang paling pas?

Cari nilai h terkecil sehingga 2 pangkat h dikurangi 2 mencukupi. Untuk h = 5 hanya ada 30 host (kurang), untuk h = 6 ada 62 host (cukup). Jadi butuh 6 bit host, prefix = 32 - 6 = /26.

Ingat: Selalu hitung kebutuhan host dengan memperhitungkan 2 alamat khusus (network dan broadcast), dan sisakan ruang untuk pertumbuhan perangkat di masa depan.

## Cara Cepat dengan Block Size

1. Cari oktet yang nilai mask-nya bukan 255 atau 0. Itulah oktet yang berubah.
2. Hitung block size = 256 dikurangi nilai mask pada oktet tersebut.
3. Daftar kelipatan block size: itulah deretan network address.
4. Broadcast = network berikutnya dikurangi 1, dan host berada di antara network dan broadcast.

## VLSM (Variable Length Subnet Mask)

Pada subnetting biasa (FLSM), semua subnet berukuran sama. Padahal kebutuhan tiap bagian berbeda-beda: lab butuh 100 host, tetapi link antar-router cuma butuh 2. Jika semua dibuat /25, banyak alamat terbuang dan jaringan /24 tidak akan muat untuk empat subnet.

VLSM memungkinkan setiap subnet memakai panjang prefix yang berbeda sesuai kebutuhannya. Subnet yang butuh banyak host diberi prefix pendek, sedangkan subnet kecil diberi prefix panjang.

### Langkah Merancang VLSM

1. Daftar semua subnet beserta kebutuhan host-nya.
2. Urutkan dari kebutuhan terbesar ke terkecil.
3. Tentukan prefix tiap subnet (2 pangkat h dikurangi 2 harus mencukupi).
4. Alokasikan berurutan mulai dari alamat awal. Subnet berikutnya mulai tepat setelah broadcast subnet sebelumnya.
5. Periksa bahwa tidak ada subnet yang saling tumpang tindih.

### Contoh VLSM

Soal: jaringan 192.168.1.0/24 dibagi untuk Lab (100 host), Guru (50 host), Admin (25 host), dan link router (2 host).

| Subnet | Kebutuhan | Prefix | Network | Host dipakai | Broadcast |
|---|---|---|---|---|---|
| Lab | 100 host | /25 (126 host) | 192.168.1.0 | .1 sampai .126 | .127 |
| Guru | 50 host | /26 (62 host) | 192.168.1.128 | .129 sampai .190 | .191 |
| Admin | 25 host | /27 (30 host) | 192.168.1.192 | .193 sampai .222 | .223 |
| Link router | 2 host | /30 (2 host) | 192.168.1.224 | .225 sampai .226 | .227 |

[gambar: vlsm-pembagian.svg | Pembagian 192.168.1.0/24 dengan VLSM untuk lab, guru, admin, dan link router]

Alamat 192.168.1.228 sampai 192.168.1.255 masih bebas dan bisa dipakai untuk subnet baru. Seandainya memakai FLSM, kebutuhan Lab (100 host) memaksa semua subnet menjadi /25, padahal satu jaringan /24 hanya memuat dua subnet /25. Itulah keunggulan VLSM.

Penting: Alokasikan subnet terbesar lebih dulu. Jika subnet kecil ditempatkan lebih dulu, sisa alamat sering tidak lagi berada di batas kelipatan yang sesuai sehingga subnet besar tidak bisa dibuat.

## Kesalahan yang Sering Terjadi

- Lupa mengurangi 2 sehingga jumlah host terlalu besar satu pasang alamat.
- Memasang IP network address atau broadcast address pada perangkat.
- Membuat subnet yang saling tumpang tindih pada VLSM.
- Salah memasangkan subnet mask pada perangkat sehingga dua komputer di subnet yang sama dianggap berbeda jaringan.

## Menguji di Komputer

```cmd
ipconfig
ping 192.168.1.1
```

Setelah subnet dibuat, atur IP, mask, dan gateway tiap perangkat sesuai subnetnya, lalu uji dengan ping. Dua perangkat di subnet yang sama harus bisa saling ping. Untuk berbeda subnet, dibutuhkan router.

## Ringkasan

- Subnetting membagi satu jaringan menjadi beberapa subnet dengan meminjam bit host.
- Jumlah subnet = 2 pangkat n, host dipakai = 2 pangkat h dikurangi 2.
- Block size = 256 dikurangi nilai oktet mask yang berubah, dan alamat network naik kelipatan block size.
- Broadcast = network berikutnya dikurangi 1.
- VLSM memakai prefix berbeda tiap subnet. Urutkan dari kebutuhan terbesar agar alokasi rapi dan tidak tumpang tindih.
TXT,
];
