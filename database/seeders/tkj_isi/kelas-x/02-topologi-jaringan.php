<?php

return [
    'mapel' => 'Dasar-dasar Teknik Jaringan Komputer dan Telekomunikasi',
    'judul' => 'Topologi Jaringan',
    'ringkasan' => 'Mengenal topologi bus, star, ring, mesh, dan tree beserta kelebihan, kekurangan, dan contoh pemakaiannya.',
    'konten' => <<<'TXT'
Bayangkan kamu harus menghubungkan sepuluh komputer di lab. Apakah kabelnya ditarik satu garis panjang, dikumpulkan ke satu titik, atau dihubungkan satu sama lain? Cara menyusun penghubung antar perangkat inilah yang disebut topologi jaringan.

## Pengertian Topologi Jaringan

Topologi jaringan adalah pola atau susunan hubungan antar perangkat dalam sebuah jaringan. Ada dua sudut pandang:

- Topologi fisik: bentuk nyata penempatan perangkat dan penarikan kabelnya.
- Topologi logika: jalur yang dilewati data saat berpindah dari satu perangkat ke perangkat lain.

Pilihan topologi mempengaruhi biaya, kemudahan pemasangan, kecepatan, serta seberapa tahan jaringan terhadap gangguan. Lima topologi dasar yang perlu kamu kenal adalah bus, star, ring, mesh, dan tree.

[gambar: topologi-dasar.svg | Lima topologi jaringan dasar: bus, star, ring, mesh, dan tree]

## Topologi Bus

Semua perangkat dihubungkan ke satu kabel utama yang disebut backbone. Pada kedua ujung kabel dipasang terminator supaya sinyal tidak memantul.

- Kelebihan: hemat kabel, murah, dan mudah dipasang untuk jaringan kecil.
- Kekurangan: jika kabel utama putus maka seluruh jaringan terganggu, sulit mencari titik kerusakan, dan performa turun saat perangkat bertambah banyak karena sering terjadi tabrakan data (collision).

Catatan: Topologi bus banyak dipakai pada jaringan lama dengan kabel koaksial. Sekarang hampir tidak dipakai lagi.

## Topologi Star

Semua perangkat dihubungkan ke satu titik pusat, biasanya switch (dulu hub). Setiap perangkat punya kabel sendiri ke pusat.

- Kelebihan: mudah dipasang dan dikelola, mudah menambah perangkat, serta kerusakan satu kabel hanya mempengaruhi satu perangkat.
- Kekurangan: butuh banyak kabel dan jika perangkat pusat (switch) mati maka seluruh jaringan ikut mati.

Tips: Jaringan lab komputer, kantor, dan rumah hampir semuanya memakai topologi star karena praktis dan mudah dicari kerusakannya. Inilah topologi paling umum saat ini.

## Topologi Ring

Perangkat disusun melingkar, setiap perangkat terhubung ke dua tetangganya. Data berjalan searah (atau dua arah pada varian tertentu) dari satu perangkat ke perangkat berikutnya sampai tiba di tujuan. Biasanya dipakai mekanisme token yang menentukan perangkat mana yang boleh mengirim.

- Kelebihan: pembagian giliran mengirim teratur sehingga tabrakan data jarang terjadi.
- Kekurangan: jika satu perangkat atau kabel bermasalah, aliran data bisa terputus kecuali memakai cincin ganda, dan menambah perangkat baru mengganggu jaringan.

## Topologi Mesh

Setiap perangkat terhubung langsung ke perangkat lain. Pada full mesh, semua perangkat saling terhubung. Pada partial mesh, hanya sebagian yang saling terhubung.

Jumlah kabel pada full mesh dihitung dengan rumus n x (n - 1) / 2, dengan n adalah jumlah perangkat.

Contoh: Untuk 5 perangkat, jumlah kabel = 5 x 4 / 2 = 10 kabel. Untuk 10 perangkat sudah menjadi 45 kabel. Itulah sebabnya mesh mahal.

- Kelebihan: sangat andal karena ada banyak jalur alternatif, dan jika satu jalur putus data dapat lewat jalur lain.
- Kekurangan: biaya dan jumlah kabel besar serta konfigurasi rumit. Karena itu mesh dipakai untuk bagian penting, misalnya penghubung antar router utama atau jaringan Wi-Fi mesh.

## Topologi Tree

Topologi tree (pohon) adalah gabungan beberapa topologi star yang disusun bertingkat. Ada perangkat induk di puncak, lalu cabang-cabang switch di bawahnya, dan komputer di ujungnya.

- Kelebihan: mudah diperluas dan dikelompokkan menurut ruangan atau lantai.
- Kekurangan: jika perangkat di puncak mati, semua cabang di bawahnya terputus.

Contoh: Gedung sekolah dengan satu switch utama di ruang server, satu switch tiap lantai, dan komputer di tiap ruang kelas.

## Perbandingan Singkat

| Topologi | Ciri utama | Kelebihan | Kekurangan |
|---|---|---|---|
| Bus | Satu kabel utama | Murah, hemat kabel | Kabel utama putus, semua mati |
| Star | Terpusat di switch | Mudah dikelola | Switch mati, semua mati |
| Ring | Melingkar | Giliran kirim teratur | Satu putus bisa ganggu semua |
| Mesh | Saling terhubung langsung | Sangat andal | Mahal dan rumit |
| Tree | Bertingkat | Mudah diperluas | Puncak mati, cabang terputus |

Penting: Kelemahan utama topologi star adalah ketergantungan pada perangkat pusat. Jika perangkat pusat mati, seluruh jaringan ikut mati. Sebaliknya, mesh paling andal karena punya banyak jalur alternatif, namun paling mahal.

## Ringkasan

- Topologi adalah susunan hubungan antar perangkat, baik fisik maupun logika.
- Bus memakai satu kabel utama, star terpusat pada switch, ring melingkar, mesh saling terhubung langsung, dan tree adalah gabungan star bertingkat.
- Star adalah topologi yang paling umum dipakai sekarang, mesh paling andal tetapi paling mahal.
TXT,
];
