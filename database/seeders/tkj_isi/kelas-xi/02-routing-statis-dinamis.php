<?php

return [
    'mapel' => 'Administrasi Infrastruktur Jaringan',
    'judul' => 'Routing Statis dan Dinamis',
    'ringkasan' => 'Memahami cara kerja tabel routing, mengonfigurasi rute statis dan default route, serta mengenal routing dinamis RIP dan OSPF beserta cara mengujinya.',
    'konten' => <<<'TXT'
Dua komputer di jaringan yang sama bisa langsung berkomunikasi lewat switch. Tetapi ketika komputer di LAN sekolah ingin menjangkau komputer di LAN cabang, paket harus melewati router. Router perlu tahu ke mana paket diteruskan. Proses memilih jalur inilah yang disebut routing.

## Apa yang Dilakukan Router?

Router bekerja di lapisan Network (OSI). Saat menerima paket, router membaca alamat IP tujuan, mencarinya di tabel routing, lalu meneruskan paket ke jalur yang sesuai. Jika tidak ada rute yang cocok dan tidak ada default route, paket dibuang.

## Tabel Routing

Tabel routing berisi daftar jaringan tujuan dan cara menjangkaunya. Setiap baris umumnya memuat:

- Network tujuan beserta prefix, misalnya 192.168.2.0/24.
- Next hop: alamat router berikutnya yang akan dilewati paket.
- Interface keluar: port tempat paket dikirim.
- Metric: nilai biaya jalur. Semakin kecil semakin baik.
- Administrative Distance (AD): tingkat kepercayaan sumber rute.

Router mempelajari rute dari tiga sumber: jaringan yang terhubung langsung, rute statis yang diisi administrator, dan rute dinamis dari protokol routing.

Catatan: Jika beberapa rute cocok dengan tujuan paket, router memilih rute dengan prefix paling panjang (paling spesifik). Rute 192.168.2.0/24 dipilih mendahului rute 192.168.0.0/16 untuk tujuan 192.168.2.5.

## Contoh Topologi

Dua jaringan dihubungkan oleh dua router. R1 dan R2 dihubungkan oleh link 10.0.0.0/30 dengan R1 memakai 10.0.0.1 dan R2 memakai 10.0.0.2.

[gambar: routing-dua-router.svg | R1 dan R2 menghubungkan LAN 192.168.1.0/24 dan LAN 192.168.2.0/24 lewat link 10.0.0.0/30]

Tanpa konfigurasi apa pun, R1 hanya tahu dua jaringan yang terhubung langsung ke dirinya. Ia belum tahu cara mencapai 192.168.2.0/24. Karena itu ping dari PC-A ke PC-B gagal. Rute harus ditambahkan, baik secara manual (statis) maupun otomatis (dinamis).

## Routing Statis

Pada routing statis, administrator memasukkan rute satu per satu.

- Kelebihan: sederhana, ringan karena tidak ada pertukaran informasi, lebih aman, dan perilakunya mudah diprediksi.
- Kekurangan: harus diubah manual setiap topologi berubah, tidak menyesuaikan diri jika jalur putus, dan merepotkan pada jaringan besar.

### Konfigurasi di Router Cisco

Format perintah: ip route [network tujuan] [subnet mask] [next hop].

```cisco
R1(config)# ip route 192.168.2.0 255.255.255.0 10.0.0.2
R2(config)# ip route 192.168.1.0 255.255.255.0 10.0.0.1
```

Rute harus dibuat di kedua arah. R1 perlu tahu jalan ke LAN 2, dan R2 perlu tahu jalan kembali ke LAN 1. Jika salah satu terlupa, paket sampai ke tujuan tetapi balasannya tidak kembali.

### Konfigurasi di MikroTik

```mikrotik
/ip route add dst-address=192.168.2.0/24 gateway=10.0.0.2
/ip route print
```

### Default Route

Default route adalah rute cadangan untuk semua tujuan yang tidak ada di tabel routing, yaitu 0.0.0.0/0. Biasanya diarahkan ke router ISP sehingga semua lalu lintas ke Internet keluar lewat sana.

```cisco
R1(config)# ip route 0.0.0.0 0.0.0.0 10.0.0.2
```

```mikrotik
/ip route add dst-address=0.0.0.0/0 gateway=10.0.0.2
```

Tips: Pada jaringan kantor atau sekolah kecil, kombinasi beberapa rute statis dan satu default route ke ISP sudah cukup dan paling mudah dipelihara.

## Routing Dinamis

Pada routing dinamis, router saling bertukar informasi rute memakai protokol routing. Jika sebuah jalur putus, router lain diberi tahu dan jalur alternatif dipilih otomatis.

- Kelebihan: menyesuaikan diri terhadap perubahan topologi dan cocok untuk jaringan besar.
- Kekurangan: memakai CPU, memori, dan bandwidth untuk pertukaran informasi, serta konfigurasi lebih kompleks.

### Distance Vector dan Link State

- Distance vector: router berbagi isi tabel routing ke tetangganya secara berkala. Jalur dinilai dari jarak (jumlah lompatan). Contoh: RIP.
- Link state: tiap router mengumpulkan informasi seluruh topologi, lalu menghitung jalur terbaik sendiri. Konvergensi lebih cepat dan cocok untuk jaringan besar. Contoh: OSPF.

### RIP (Routing Information Protocol)

RIP memakai jumlah hop sebagai metric, dengan batas maksimal 15 hop (hop ke-16 dianggap tidak terjangkau). Informasi rute dikirim berkala sekitar tiap 30 detik. Gunakan RIP versi 2 karena mendukung subnet mask (VLSM).

```cisco
R1(config)# router rip
R1(config-router)# version 2
R1(config-router)# network 192.168.1.0
R1(config-router)# network 10.0.0.0
R1(config-router)# no auto-summary
```

### OSPF (Open Shortest Path First)

OSPF memakai cost (berdasar bandwidth) sebagai metric dan menghitung jalur terpendek dengan algoritma Dijkstra. Jaringan dikelompokkan dalam area, dan area 0 (backbone) wajib ada. Perintah network memakai wildcard mask, yaitu kebalikan dari subnet mask (misalnya /24 menjadi 0.0.0.255, /30 menjadi 0.0.0.3).

```cisco
R1(config)# router ospf 1
R1(config-router)# network 192.168.1.0 0.0.0.255 area 0
R1(config-router)# network 10.0.0.0 0.0.0.3 area 0
```

## Administrative Distance

Jika sebuah tujuan dipelajari dari beberapa sumber, router memilih sumber dengan AD terkecil.

| Sumber rute | AD bawaan |
|---|---|
| Terhubung langsung (Connected) | 0 |
| Rute statis | 1 |
| EIGRP | 90 |
| OSPF | 110 |
| RIP | 120 |

## Perbandingan Singkat

| Aspek | Routing statis | Routing dinamis |
|---|---|---|
| Pengisian rute | Manual oleh administrator | Otomatis lewat protokol |
| Respons saat jalur putus | Tidak otomatis | Otomatis mencari jalur lain |
| Beban router | Sangat ringan | Lebih berat |
| Cocok untuk | Jaringan kecil dan sederhana | Jaringan besar dan sering berubah |
| Contoh | ip route | RIP, OSPF |

## Memeriksa dan Menguji Routing

```cisco
R1# show ip route
R1# ping 192.168.2.10
R1# traceroute 192.168.2.10
```

Pada show ip route, kode C berarti terhubung langsung, S rute statis, R rute RIP, dan O rute OSPF. Di MikroTik gunakan /ip route print. Perintah traceroute memperlihatkan setiap router yang dilewati sehingga mudah menemukan titik gagal.

## Menangani Masalah Umum

- Ping gagal padahal rute sudah dibuat: periksa apakah rute balik ada di router seberang.
- Next hop salah ketik atau tidak berada dalam jaringan yang terhubung langsung.
- Komputer belum memakai gateway yang benar.
- Interface router masih shutdown atau salah alamat IP.

Penting: Next hop harus berupa alamat router tetangga yang dapat dijangkau langsung. Jika diisi alamat yang tidak terhubung langsung, rute tidak akan dipakai.

## Ringkasan

- Router meneruskan paket berdasarkan tabel routing, dan memilih rute dengan prefix paling spesifik.
- Routing statis diisi manual, cocok untuk jaringan kecil. Rute harus dibuat dua arah.
- Default route 0.0.0.0/0 dipakai untuk semua tujuan yang tidak dikenal, biasanya mengarah ke ISP.
- Routing dinamis (RIP, OSPF) bertukar informasi otomatis dan menyesuaikan diri saat topologi berubah.
- AD menentukan sumber rute yang dipercaya: statis 1, OSPF 110, RIP 120.
TXT,
];
