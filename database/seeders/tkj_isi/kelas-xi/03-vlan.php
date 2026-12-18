<?php

return [
    'mapel' => 'Administrasi Infrastruktur Jaringan',
    'judul' => 'VLAN',
    'ringkasan' => 'Memahami fungsi VLAN, port access dan trunk dengan tag 802.1Q, cara membuat VLAN di switch, serta inter-VLAN routing memakai router on a stick.',
    'konten' => <<<'TXT'
Bayangkan satu gedung sekolah dengan satu switch besar yang menghubungkan komputer guru, siswa, dan tata usaha. Semua perangkat berada dalam satu jaringan sehingga broadcast dari satu komputer sampai ke semua komputer lain, dan siswa bisa saja menjangkau komputer administrasi. VLAN hadir untuk memisahkan kelompok perangkat tanpa harus membeli switch baru.

## Apa Itu VLAN?

VLAN (Virtual Local Area Network) adalah teknik membagi satu switch fisik menjadi beberapa jaringan logika yang terpisah. Setiap VLAN adalah satu broadcast domain sendiri. Perangkat di VLAN yang berbeda tidak bisa saling berkomunikasi langsung walaupun tersambung pada switch yang sama.

Biasanya satu VLAN dipasangkan dengan satu subnet IP. Misalnya VLAN 10 untuk guru memakai 192.168.10.0/24 dan VLAN 20 untuk siswa memakai 192.168.20.0/24.

## Manfaat VLAN

- Mengurangi lalu lintas broadcast karena broadcast hanya beredar di dalam satu VLAN.
- Meningkatkan keamanan karena kelompok yang berbeda dipisah.
- Fleksibel: pengelompokan perangkat ditentukan lewat konfigurasi, bukan lewat penarikan kabel.
- Pengelolaan lebih mudah dan biaya perangkat lebih hemat.

## Port Access dan Port Trunk

[gambar: vlan-trunk.svg | Satu switch dengan tiga VLAN pada port access dan satu port trunk ke router]

### Port Access

Port access hanya membawa satu VLAN dan dipakai untuk menghubungkan perangkat pengguna seperti PC, printer, atau access point. Frame yang keluar dari port access tidak diberi tag, sehingga perangkat pengguna tidak perlu tahu soal VLAN.

### Port Trunk

Port trunk membawa banyak VLAN sekaligus dalam satu kabel. Dipakai antar-switch atau antara switch dan router. Agar penerima tahu frame berasal dari VLAN mana, frame diberi tag menurut standar IEEE 802.1Q.

## Tag 802.1Q

Tag 802.1Q berukuran 4 byte yang disisipkan ke dalam frame Ethernet. Di dalamnya ada VLAN ID sepanjang 12 bit sehingga nomor VLAN yang valid berkisar 1 sampai 4094.

| Jenis VLAN | Keterangan |
|---|---|
| VLAN 1 (default) | VLAN bawaan, semua port berada di sini sebelum dikonfigurasi |
| VLAN data | VLAN untuk lalu lintas pengguna biasa |
| Native VLAN | VLAN yang frame-nya dikirim tanpa tag di port trunk (bawaan: VLAN 1) |
| VLAN 1002 - 1005 | Dicadangkan untuk teknologi lama dan tidak boleh dihapus |

Catatan: Praktik yang baik adalah tidak memakai VLAN 1 untuk lalu lintas pengguna, dan menyamakan native VLAN di kedua ujung trunk.

## Membuat VLAN di Switch Cisco

Skenario: VLAN 10 untuk guru, VLAN 20 untuk siswa, VLAN 30 untuk administrasi.

### Langkah 1: Membuat VLAN

```cisco
Switch(config)# vlan 10
Switch(config-vlan)# name GURU
Switch(config-vlan)# vlan 20
Switch(config-vlan)# name SISWA
Switch(config-vlan)# vlan 30
Switch(config-vlan)# name ADMIN
Switch(config-vlan)# exit
```

### Langkah 2: Menetapkan Port Access

```cisco
Switch(config)# interface range fastethernet0/1 - 2
Switch(config-if-range)# switchport mode access
Switch(config-if-range)# switchport access vlan 10
Switch(config-if-range)# exit
Switch(config)# interface range fastethernet0/3 - 4
Switch(config-if-range)# switchport mode access
Switch(config-if-range)# switchport access vlan 20
```

### Langkah 3: Menyiapkan Port Trunk

```cisco
Switch(config)# interface gigabitethernet0/1
Switch(config-if)# switchport mode trunk
Switch(config-if)# switchport trunk allowed vlan 10,20,30
```

Tips: Pada switch yang mendukung beberapa jenis enkapsulasi trunk, tambahkan perintah switchport trunk encapsulation dot1q sebelum switchport mode trunk. Pada switch seri 2960 perintah ini tidak diperlukan.

### Langkah 4: Memeriksa

```cisco
Switch# show vlan brief
Switch# show interfaces trunk
```

Perintah show vlan brief menampilkan daftar VLAN dan port yang menjadi anggotanya. Perintah show interfaces trunk menampilkan port trunk, native VLAN, dan VLAN yang diizinkan.

## Komunikasi Antar-VLAN

Perangkat di VLAN berbeda berada di jaringan berbeda. Sama seperti jaringan berbeda lainnya, mereka hanya bisa berhubungan lewat perangkat layer 3. Ada dua cara umum:

- Router on a stick: satu port router dihubungkan ke port trunk switch, lalu dipecah menjadi beberapa sub-interface, satu per VLAN.
- Switch layer 3: switch yang bisa routing, memakai interface virtual (SVI) untuk tiap VLAN.

### Router on a Stick

```cisco
Router(config)# interface gigabitethernet0/0
Router(config-if)# no shutdown
Router(config-if)# exit
Router(config)# interface gigabitethernet0/0.10
Router(config-subif)# encapsulation dot1q 10
Router(config-subif)# ip address 192.168.10.1 255.255.255.0
Router(config-subif)# exit
Router(config)# interface gigabitethernet0/0.20
Router(config-subif)# encapsulation dot1q 20
Router(config-subif)# ip address 192.168.20.1 255.255.255.0
```

Alamat tiap sub-interface (192.168.10.1 dan 192.168.20.1) dipakai sebagai default gateway oleh komputer di VLAN masing-masing. Port switch yang menuju router harus berupa port trunk.

### Switch Layer 3 (SVI)

```cisco
Switch(config)# ip routing
Switch(config)# interface vlan 10
Switch(config-if)# ip address 192.168.10.1 255.255.255.0
Switch(config-if)# no shutdown
Switch(config)# interface vlan 20
Switch(config-if)# ip address 192.168.20.1 255.255.255.0
Switch(config-if)# no shutdown
```

Dengan switch layer 3, routing antar-VLAN berlangsung di dalam switch sehingga lebih cepat dan tidak membebani satu kabel trunk ke router.

## VLAN di MikroTik

Pada router MikroTik, VLAN dibuat sebagai interface virtual di atas interface fisik.

```mikrotik
/interface vlan add name=vlan10 vlan-id=10 interface=ether2
/ip address add address=192.168.10.1/24 interface=vlan10
```

## Menangani Masalah Umum

- Komputer tidak bisa ping gateway: periksa apakah port switch berada pada VLAN yang benar.
- VLAN tidak melewati trunk: periksa daftar VLAN yang diizinkan pada trunk dan pastikan VLAN sudah dibuat di kedua switch.
- Native VLAN berbeda di dua ujung trunk sehingga muncul peringatan dan lalu lintas kacau.
- Gateway di komputer tidak sesuai alamat sub-interface atau SVI VLAN-nya.
- Port router atau sub-interface masih dalam keadaan shutdown.

Penting: VLAN hanya memisahkan jaringan di layer 2. Jika dua VLAN diizinkan berkomunikasi lewat router, atur juga aturan akses (misalnya ACL) supaya siswa tetap tidak bisa menjangkau jaringan administrasi.

## Ringkasan

- VLAN membagi satu switch fisik menjadi beberapa jaringan logika, masing-masing satu broadcast domain.
- Port access membawa satu VLAN untuk perangkat pengguna, port trunk membawa banyak VLAN dengan tag 802.1Q.
- Nomor VLAN yang valid 1 sampai 4094, dan sebaiknya VLAN 1 tidak dipakai untuk data pengguna.
- Komunikasi antar-VLAN membutuhkan perangkat layer 3: router on a stick atau switch layer 3 dengan SVI.
- Periksa dengan show vlan brief dan show interfaces trunk.
TXT,
];
