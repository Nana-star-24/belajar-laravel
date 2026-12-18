<?php

return [
    'mapel' => 'Dasar-dasar Teknik Jaringan Komputer dan Telekomunikasi',
    'judul' => 'Perangkat Jaringan',
    'ringkasan' => 'Mengenal fungsi NIC dan MAC address, hub, switch, router, access point, modem, serta media transmisi kabel UTP lengkap dengan urutan warna T568B.',
    'konten' => <<<'TXT'
Sebuah jaringan tidak akan jalan hanya dengan komputer. Perlu perangkat yang menghubungkan, meneruskan, dan mengatur lalu lintas data. Di materi ini kamu akan mengenal perangkat jaringan utama, tugas masing-masing, dan cara membedakannya.

## Gambaran Perangkat Jaringan

[gambar: perangkat-jaringan.svg | Perangkat jaringan yang sering dipakai beserta lapisan OSI tempatnya bekerja]

Perangkat-perangkat di atas bekerja pada lapisan yang berbeda dalam model OSI (akan dipelajari di materi berikutnya). Secara garis besar: hub dan modem di lapisan 1 (Physical), switch dan NIC di lapisan 2 (Data Link), dan router di lapisan 3 (Network).

## NIC dan MAC Address

NIC (Network Interface Card) atau kartu jaringan adalah perangkat yang menghubungkan komputer ke jaringan. Bentuknya bisa kartu tambahan, bisa juga sudah menyatu di motherboard (onboard) atau berupa adaptor Wi-Fi.

Setiap NIC memiliki alamat fisik yang unik di seluruh dunia yang disebut MAC address. Alamat ini ditanam oleh pabrik dan berukuran 48 bit, ditulis dalam 12 digit heksadesimal.

Contoh: 00:1A:2B:3C:4D:5E. Tiga bagian pertama (00:1A:2B) menunjukkan pabrik pembuatnya, tiga bagian berikutnya adalah nomor seri kartu tersebut.

Ingat: MAC address melekat pada NIC (alamat fisik, lapisan Data Link), sedangkan IP address bisa diganti-ganti dan bersifat logika (lapisan Network).

## Hub

Hub adalah perangkat sederhana yang menyalurkan data ke semua port tanpa memilih. Ketika sebuah komputer mengirim data, hub mengirimkannya ke seluruh komputer lain, dan hanya komputer tujuan yang memprosesnya.

- Kekurangan: boros bandwidth, banyak tabrakan data, dan kurang aman karena semua perangkat bisa melihat data yang lewat.
- Hub sudah jarang dipakai dan umumnya digantikan switch.

## Switch

Switch meneruskan data hanya ke port yang menuju tujuan, dengan melihat MAC address. Switch menyimpan daftar pasangan MAC address dan nomor port dalam tabel yang disebut MAC address table.

Dengan begitu lalu lintas data lebih efisien, lebih cepat, dan lebih aman dibanding hub. Switch bekerja di lapisan Data Link dan menjadi pusat pada topologi star.

Tips: Untuk membedakannya, ingat: hub itu "berteriak ke semua orang", sedangkan switch "berbicara langsung ke orang yang dituju".

## Router

Router menghubungkan dua atau lebih jaringan yang berbeda dan menentukan jalur terbaik bagi paket data berdasarkan alamat IP. Contohnya menghubungkan jaringan lab ke jaringan Internet. Router bekerja di lapisan Network. Router rumah biasanya sekaligus berfungsi sebagai switch kecil, access point, dan pembagi alamat IP (DHCP).

| Perangkat | Memakai alamat | Meneruskan data ke | Lapisan |
|---|---|---|---|
| Hub | Tidak memakai | Semua port | 1 (Physical) |
| Switch | MAC address | Port tujuan saja | 2 (Data Link) |
| Router | IP address | Jaringan tujuan | 3 (Network) |

## Access Point dan Modem

Access Point (AP) memancarkan sinyal Wi-Fi sehingga perangkat nirkabel bisa terhubung ke jaringan kabel. AP dipasang di titik yang strategis supaya sinyal merata.

Modem (modulator-demodulator) mengubah sinyal digital dari komputer menjadi sinyal yang bisa dikirim lewat media penyedia layanan Internet (ISP), dan sebaliknya. Pada layanan Internet rumah, modem sering tergabung dalam satu perangkat dengan router.

## Media Transmisi

Media transmisi adalah jalur yang dilewati sinyal data.

| Media | Cara kerja | Ciri |
|---|---|---|
| Kabel UTP | Sinyal listrik melalui pasangan kabel tembaga | Murah, paling umum di LAN, jarak maksimal sekitar 100 meter |
| Serat optik | Sinyal cahaya melalui serat kaca | Sangat cepat, jarak jauh, kebal gangguan listrik, lebih mahal |
| Nirkabel | Gelombang radio | Praktis, tetapi lebih mudah terganggu dan perlu keamanan tambahan |

Pada kabel UTP (Unshielded Twisted Pair), ada delapan kabel kecil yang dipilin berpasangan supaya gangguan elektromagnetik berkurang. Kategori yang umum dipakai adalah Cat5e (hingga 1 Gbps) dan Cat6 (mendukung kecepatan lebih tinggi pada jarak pendek).

## Urutan Kabel UTP T568B

Kabel UTP dihubungkan ke perangkat memakai konektor RJ45. Urutan warna kabel mengikuti standar, yang paling umum adalah T568B.

[gambar: urutan-kabel-t568b.svg | Urutan warna pin 1 sampai 8 pada standar T568B]

- Kabel straight-through: kedua ujung memakai urutan yang sama (T568B dengan T568B). Dipakai untuk menghubungkan perangkat berbeda jenis, misalnya komputer ke switch.
- Kabel crossover: satu ujung T568A dan ujung lain T568B. Dipakai untuk menghubungkan perangkat sejenis secara langsung, misalnya komputer ke komputer. Switch dan NIC modern biasanya sudah otomatis menyesuaikan sehingga crossover jarang dibutuhkan.

### Langkah Membuat Kabel (Crimping)

1. Kupas kulit luar kabel sekitar 2 sampai 3 cm memakai crimping tool atau stripper.
2. Urai pasangan kabel lalu susun sesuai urutan T568B dan luruskan.
3. Potong ujung kabel agar rata, sisakan sekitar 1,2 cm dari kulit luar.
4. Masukkan kabel ke konektor RJ45 sampai semua ujung tembaga menyentuh bagian depan konektor.
5. Tekan memakai crimping tool sampai konektor terkunci.
6. Ulangi di ujung lain, lalu uji memakai LAN tester. Semua lampu harus menyala berurutan.

Penting: Jika lampu LAN tester ada yang tidak menyala atau urutannya loncat, berarti ada kabel yang salah urutan atau belum menyentuh pin. Potong lalu ulangi crimping, jangan dipaksakan.

## Ringkasan

- NIC menghubungkan komputer ke jaringan dan memiliki MAC address unik (alamat fisik 48 bit).
- Hub menyebarkan data ke semua port, switch meneruskan ke port tujuan berdasarkan MAC address, router menghubungkan jaringan berbeda berdasarkan IP address.
- Access point memancarkan Wi-Fi, modem menghubungkan ke ISP.
- Media transmisi: kabel UTP, serat optik, nirkabel. Urutan T568B: putih-oranye, oranye, putih-hijau, biru, putih-biru, hijau, putih-cokelat, cokelat.
TXT,
];
