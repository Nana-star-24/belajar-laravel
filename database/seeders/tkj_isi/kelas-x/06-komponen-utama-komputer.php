<?php

return [
    'mapel' => 'Sistem Komputer',
    'judul' => 'Komponen Utama Komputer',
    'ringkasan' => 'Mengenal komponen hardware komputer: CPU, RAM, penyimpanan (HDD dan SSD), motherboard, power supply, serta perangkat input dan output.',
    'konten' => <<<'TXT'
Komputer terlihat seperti satu benda, padahal di dalamnya ada banyak komponen yang bekerja sama. Sebelum belajar jaringan lebih jauh, kamu perlu paham dulu "tubuh" komputer. Pemahaman ini juga berguna saat merakit dan memperbaiki komputer.

## Sistem Komputer

Sistem komputer terdiri atas tiga unsur yang saling melengkapi:

- Hardware (perangkat keras): bagian yang bisa disentuh, seperti prosesor, RAM, dan monitor.
- Software (perangkat lunak): program yang dijalankan, seperti sistem operasi dan aplikasi.
- Brainware: manusia yang mengoperasikan dan mengelola komputer.

## Alur Kerja Komputer

Semua komputer bekerja dengan pola dasar yang sama: input, proses, penyimpanan, dan output. Data masuk lewat perangkat input, diolah oleh prosesor dengan bantuan memori, disimpan jika perlu, lalu hasilnya ditampilkan lewat perangkat output.

[gambar: komponen-komputer.svg | Komponen utama komputer dan hubungannya dengan motherboard]

## Motherboard

Motherboard (papan induk) adalah papan sirkuit utama tempat semua komponen dipasang dan saling berhubungan. Di dalamnya ada soket prosesor, slot RAM, slot ekspansi (misalnya PCIe untuk kartu grafis), konektor penyimpanan (SATA dan M.2), chipset, serta chip BIOS atau UEFI yang berisi program awal untuk menyalakan komputer.

## Prosesor (CPU)

CPU (Central Processing Unit) adalah "otak" komputer yang menjalankan instruksi program. Bagian pentingnya:

- ALU (Arithmetic Logic Unit): melakukan operasi hitung dan logika.
- CU (Control Unit): mengatur dan mengarahkan jalannya instruksi.
- Register dan cache: memori kecil yang sangat cepat di dalam prosesor.

Kecepatan prosesor dipengaruhi oleh clock speed (satuan GHz) dan jumlah core. Prosesor dengan banyak core bisa mengerjakan beberapa tugas sekaligus. Prosesor menghasilkan panas sehingga perlu pendingin (heatsink dan kipas).

## Memori Utama (RAM)

RAM (Random Access Memory) menyimpan data dan program yang sedang dipakai secara sementara supaya prosesor bisa mengaksesnya dengan cepat. RAM bersifat volatile: isinya hilang saat listrik mati atau komputer dimatikan. Makin besar RAM, makin lancar komputer menjalankan banyak aplikasi sekaligus. Jenis yang umum saat ini adalah DDR4 dan DDR5.

Catatan: Jangan tertukar. RAM menyimpan sementara (cepat, hilang saat mati), sedangkan penyimpanan seperti SSD dan HDD menyimpan permanen (tetap ada walau komputer mati).

## Penyimpanan (Storage)

Penyimpanan menyimpan sistem operasi, aplikasi, dan file secara permanen.

| Aspek | HDD | SSD |
|---|---|---|
| Cara kerja | Piringan magnetik yang berputar | Chip memori flash, tanpa bagian bergerak |
| Kecepatan | Lebih lambat | Jauh lebih cepat |
| Ketahanan guncangan | Rentan | Lebih tahan |
| Harga per kapasitas | Lebih murah | Lebih mahal |
| Suara dan panas | Berisik, lebih panas | Senyap |

Tips: Memasang sistem operasi di SSD membuat komputer menyala dan membuka aplikasi jauh lebih cepat. HDD masih cocok untuk menyimpan arsip besar dengan harga murah.

## Power Supply Unit (PSU)

PSU mengubah listrik arus bolak-balik (AC) dari stopkontak menjadi tegangan arus searah (DC) yang dibutuhkan komponen, misalnya 3,3 V, 5 V, dan 12 V. Kapasitasnya dinyatakan dalam watt. Pilih PSU yang kapasitasnya cukup untuk seluruh komponen, karena PSU yang kurang kuat bisa membuat komputer mati sendiri atau merusak komponen.

## Kartu Grafis (GPU)

GPU mengolah gambar dan video lalu mengirimkannya ke monitor. Banyak prosesor sudah memiliki grafis bawaan (integrated). Untuk desain, video, dan permainan berat dipakai kartu grafis terpisah (dedicated) di slot PCIe.

## Perangkat Input dan Output

| Jenis | Fungsi | Contoh |
|---|---|---|
| Input | Memasukkan data ke komputer | Keyboard, mouse, scanner, mikrofon, webcam |
| Output | Menampilkan hasil pengolahan | Monitor, printer, speaker, proyektor |
| Input dan output | Bisa keduanya | Layar sentuh, modem, NIC |

## Satuan Data

Komputer menyimpan data dalam bentuk bit (0 atau 1). Satuan di atasnya:

| Satuan | Nilai |
|---|---|
| 1 byte | 8 bit |
| 1 KB (kilobyte) | 1.024 byte |
| 1 MB (megabyte) | 1.024 KB |
| 1 GB (gigabyte) | 1.024 MB |
| 1 TB (terabyte) | 1.024 GB |

## Urutan Singkat Merakit Komputer

1. Siapkan tempat kerja yang kering dan gunakan gelang antistatis agar listrik statis tidak merusak komponen.
2. Pasang prosesor ke soket motherboard, lalu pasang pendingin dengan pasta termal.
3. Pasang modul RAM ke slot, tekan sampai klip terkunci.
4. Pasang motherboard ke casing, lalu pasang PSU.
5. Pasang SSD atau HDD, lalu sambungkan kabel data dan daya.
6. Pasang kartu grafis jika ada, sambungkan kabel panel casing, lalu periksa semua sambungan.
7. Sambungkan monitor, keyboard, dan mouse, lalu nyalakan dan masuk ke BIOS untuk memastikan semua komponen terbaca.

Penting: Selalu cabut kabel listrik sebelum membuka casing atau memasang komponen. Keselamatan kerja (K3) adalah yang utama, dan jangan memaksa memasang komponen yang tidak masuk karena posisinya kemungkinan terbalik.

## Ringkasan

- Sistem komputer terdiri atas hardware, software, dan brainware.
- CPU memproses instruksi, RAM menyimpan data sementara (volatile), SSD dan HDD menyimpan permanen.
- SSD jauh lebih cepat daripada HDD karena tanpa bagian bergerak.
- PSU mengubah listrik AC menjadi tegangan DC untuk komponen, motherboard menghubungkan semuanya.
TXT,
];
