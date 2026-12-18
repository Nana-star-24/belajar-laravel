<?php

return [
    'mapel' => 'Dasar-dasar Teknik Jaringan Komputer dan Telekomunikasi',
    'judul' => 'Pengalamatan IP Dasar (IPv4)',
    'ringkasan' => 'Memahami struktur alamat IPv4, konversi biner dan desimal, kelas alamat, IP privat dan publik, subnet mask, serta cara mengatur dan menguji IP di komputer.',
    'konten' => <<<'TXT'
Agar surat sampai, alamat rumah harus jelas. Begitu juga di jaringan: setiap perangkat butuh alamat supaya data bisa dikirim ke tujuan yang tepat. Alamat ini disebut IP address (Internet Protocol address). Di materi ini kamu akan mempelajari IPv4, versi alamat IP yang paling banyak dipakai.

## Apa Itu IP Address?

IP address adalah alamat logika yang diberikan kepada setiap perangkat di jaringan. Berbeda dengan MAC address yang melekat pada perangkat keras, IP address bisa diubah dan diatur sesuai jaringan tempat perangkat berada.

Alamat IPv4 panjangnya 32 bit. Untuk memudahkan, 32 bit itu dibagi menjadi empat kelompok yang disebut oktet, masing-masing 8 bit, ditulis dalam angka desimal dan dipisahkan titik. Contohnya 192.168.1.10.

[gambar: struktur-ipv4.svg | Empat oktet pada alamat IPv4, pembagian network dan host, serta kelas alamat]

## Biner dan Desimal

Komputer bekerja dengan bilangan biner (hanya 0 dan 1), sedangkan manusia lebih mudah membaca desimal. Satu oktet terdiri atas 8 bit, dan tiap posisi bit bernilai pangkat dua: 128, 64, 32, 16, 8, 4, 2, 1.

[gambar: biner-desimal.svg | Nilai posisi bit pada satu oktet beserta dua contoh konversi]

### Mengubah Biner ke Desimal

Jumlahkan nilai posisi yang bernilai 1.

Contoh: 11000000 berarti 128 + 64 = 192. Lalu 00001010 berarti 8 + 2 = 10.

### Mengubah Desimal ke Biner

Kurangkan dengan nilai posisi terbesar yang masih muat, mulai dari 128.

Contoh: 168. 168 - 128 = 40 (bit 128 = 1). 64 tidak muat (0). 32 muat, 40 - 32 = 8 (bit 32 = 1). 16 tidak muat (0). 8 muat, sisa 0 (bit 8 = 1). Sisanya 0. Hasilnya 10101000.

Ingat: Karena satu oktet 8 bit, nilai terkecilnya 00000000 = 0 dan terbesarnya 11111111 = 255. Jadi angka tiap oktet hanya boleh 0 sampai 255. Alamat 192.168.1.300 tidak valid.

## Bagian Network dan Bagian Host

Alamat IP terdiri atas dua bagian: network ID (menunjukkan jaringannya) dan host ID (menunjukkan perangkatnya). Dua perangkat berada di jaringan yang sama jika network ID-nya sama. Pembagian kedua bagian ini ditentukan oleh subnet mask.

## Kelas Alamat IPv4

| Kelas | Oktet pertama | Subnet mask bawaan | Biasa dipakai untuk |
|---|---|---|---|
| A | 1 - 126 | 255.0.0.0 (/8) | Jaringan sangat besar |
| B | 128 - 191 | 255.255.0.0 (/16) | Jaringan menengah |
| C | 192 - 223 | 255.255.255.0 (/24) | Jaringan kecil seperti sekolah dan rumah |
| D | 224 - 239 | - | Multicast |
| E | 240 - 255 | - | Cadangan dan penelitian |

Catatan: Subnet mask bawaan kelas C adalah 255.255.255.0 karena 24 bit pertama dipakai untuk bagian jaringan. Penulisan /24 artinya ada 24 bit bernilai 1 pada subnet mask. Alamat berawalan 127 dicadangkan untuk loopback, yaitu komputer itu sendiri (127.0.0.1).

## IP Privat dan IP Publik

- IP publik: alamat unik yang bisa dikenali di Internet dan diberikan oleh ISP.
- IP privat: alamat yang dipakai di jaringan lokal, tidak bisa langsung diakses dari Internet, dan boleh dipakai berulang di jaringan yang berbeda.

| Rentang IP privat | Kelas | Mask |
|---|---|---|
| 10.0.0.0 sampai 10.255.255.255 | A | /8 |
| 172.16.0.0 sampai 172.31.255.255 | B | /12 |
| 192.168.0.0 sampai 192.168.255.255 | C | /16 |

Contoh: 192.168.1.10 adalah IP privat, sedangkan 8.8.8.8 adalah IP publik. Alamat 172.40.1.1 bukan IP privat karena di luar rentang 172.16 sampai 172.31.

Router di rumah atau sekolah memakai NAT sehingga banyak perangkat ber-IP privat bisa mengakses Internet lewat satu IP publik.

## Alamat Khusus

| Alamat | Arti |
|---|---|
| 127.0.0.1 | Loopback, menunjuk komputer sendiri (dipakai untuk menguji) |
| 169.254.x.x | APIPA, alamat otomatis saat komputer gagal mendapat IP dari DHCP |
| Alamat pertama dalam jaringan | Network address (identitas jaringan), tidak boleh dipakai perangkat |
| Alamat terakhir dalam jaringan | Broadcast address (kirim ke semua perangkat), tidak boleh dipakai perangkat |

## Contoh Perhitungan Satu Jaringan

Ambil 192.168.1.10 dengan subnet mask 255.255.255.0 (/24).

| Informasi | Nilai |
|---|---|
| Network address | 192.168.1.0 |
| Alamat host yang bisa dipakai | 192.168.1.1 sampai 192.168.1.254 |
| Broadcast address | 192.168.1.255 |
| Jumlah host | 254 |

Rumus jumlah host yang bisa dipakai: 2 pangkat h dikurangi 2, dengan h adalah jumlah bit host. Pada /24 ada 8 bit host sehingga 256 - 2 = 254 host. Dikurangi 2 karena network address dan broadcast address tidak boleh dipakai.

## Gateway dan DNS

- Default gateway: alamat router yang dipakai untuk keluar dari jaringan lokal, misalnya 192.168.1.1.
- DNS server: penerjemah nama situs menjadi IP address (misalnya google.com menjadi alamat angka).

## Mengatur dan Menguji IP

Pada Windows: buka pengaturan adapter jaringan, pilih properti Internet Protocol Version 4, lalu isi IP address, subnet mask, default gateway, dan DNS. Setelah itu uji lewat Command Prompt.

```cmd
ipconfig
ping 127.0.0.1
ping 192.168.1.1
ping google.com
```

Perintah ipconfig menampilkan IP, mask, dan gateway komputer. Perintah ping mengirim paket uji ke tujuan. Jika ping 127.0.0.1 berhasil, berarti protokol TCP/IP di komputermu normal. Jika ping ke gateway berhasil tetapi ke Internet gagal, periksa koneksi router atau DNS.

Penting: Dua perangkat dalam satu jaringan tidak boleh memakai IP address yang sama. Ini menyebabkan konflik IP dan salah satu perangkat akan terputus.

## Sekilas tentang IPv6

IPv4 hanya menyediakan sekitar 4,3 miliar alamat sehingga mulai habis. Solusinya adalah IPv6 yang panjangnya 128 bit, ditulis heksadesimal, misalnya 2001:db8::1. IPv6 menyediakan alamat yang jumlahnya hampir tak terbatas.

## Ringkasan

- IPv4 terdiri atas 32 bit, dibagi menjadi 4 oktet, tiap oktet bernilai 0 sampai 255.
- Konversi biner dan desimal memakai nilai posisi 128, 64, 32, 16, 8, 4, 2, 1.
- Kelas A, B, dan C memiliki mask bawaan 255.0.0.0, 255.255.0.0, dan 255.255.255.0.
- IP privat: 10.x.x.x, 172.16 sampai 172.31.x.x, dan 192.168.x.x.
- Jumlah host per jaringan = 2 pangkat jumlah bit host dikurangi 2.
- Uji koneksi dengan ipconfig dan ping.
TXT,
];
