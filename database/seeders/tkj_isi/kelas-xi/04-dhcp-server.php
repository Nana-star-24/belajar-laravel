<?php

return [
    'mapel' => 'Administrasi Sistem Jaringan',
    'judul' => 'DHCP Server',
    'ringkasan' => 'Menjelaskan cara kerja DHCP lewat proses DORA, komponen konfigurasinya, cara membuat DHCP server di Cisco dan MikroTik, serta mengatasi masalah umum.',
    'konten' => <<<'TXT'
Di lab dengan 40 komputer, mengatur IP address, subnet mask, gateway, dan DNS satu per satu itu melelahkan dan rawan salah. Dua komputer bisa saja diberi IP yang sama dan terjadi konflik. DHCP menyelesaikan masalah ini dengan membagikan konfigurasi jaringan secara otomatis.

## Apa Itu DHCP?

DHCP (Dynamic Host Configuration Protocol) adalah protokol yang memberikan konfigurasi jaringan secara otomatis kepada perangkat yang terhubung. Server DHCP memegang daftar alamat (address pool), lalu meminjamkannya kepada client yang meminta.

Informasi yang biasanya dibagikan:

- Alamat IP
- Subnet mask
- Default gateway
- Alamat DNS server
- Lease time (lama peminjaman alamat)

DHCP memakai UDP: server mendengarkan di port 67 dan client memakai port 68.

## Proses DORA

Saat sebuah komputer baru tersambung, client belum punya IP sehingga ia berbicara lewat broadcast. Prosesnya terdiri atas empat langkah yang dikenal dengan singkatan DORA.

[gambar: dhcp-dora.svg | Empat pesan DORA antara client dan server DHCP]

1. Discover: client mengirim broadcast mencari server DHCP.
2. Offer: server menawarkan sebuah alamat IP beserta konfigurasinya.
3. Request: client meminta alamat yang ditawarkan (juga lewat broadcast supaya server DHCP lain tahu tawarannya dipilih).
4. Acknowledge: server menyetujui dan alamat resmi dipinjamkan kepada client.

Jika ada lebih dari satu server DHCP, client biasanya memilih tawaran yang datang pertama.

## Lease Time

Alamat yang diberikan DHCP bersifat pinjaman selama lease time. Rumus pembaruannya:

| Tahap | Waktu | Yang terjadi |
|---|---|---|
| Renew | Sekitar 50% lease berlalu | Client meminta perpanjangan ke server yang sama |
| Rebind | Sekitar 87,5% lease berlalu | Jika server tidak menjawab, client mencoba ke server DHCP mana pun |
| Habis | 100% | Client harus melepas alamat dan memulai proses DORA lagi |

Tips: Di jaringan Wi-Fi tamu yang perangkatnya sering berganti, pakai lease time pendek (misalnya 1 sampai 4 jam) supaya alamat cepat dipakai ulang. Untuk lab tetap, lease time panjang (1 hari atau lebih) mengurangi lalu lintas DHCP.

## Komponen Konfigurasi DHCP Server

- Address pool: rentang alamat yang boleh dibagikan, misalnya 192.168.10.100 sampai 192.168.10.200.
- Network dan mask: jaringan tempat pool berada.
- Gateway dan DNS: informasi yang dikirim bersama alamat IP.
- Lease time: lama peminjaman.
- Exclusion (alamat dikecualikan): alamat yang tidak boleh dibagikan karena dipakai perangkat dengan IP tetap, misalnya router dan server.
- Reservation (static lease): mengikat sebuah MAC address ke IP tertentu supaya perangkat tersebut selalu mendapat IP yang sama.

Ingat: Perangkat infrastruktur seperti router, server, dan printer jaringan biasanya diberi IP tetap di luar pool DHCP, atau memakai reservation.

## Contoh Konfigurasi di Router Cisco

Skenario: jaringan 192.168.10.0/24, gateway 192.168.10.1, DNS 8.8.8.8, alamat .1 sampai .10 dikecualikan untuk perangkat tetap.

```cisco
Router(config)# ip dhcp excluded-address 192.168.10.1 192.168.10.10
Router(config)# ip dhcp pool LAB
Router(dhcp-config)# network 192.168.10.0 255.255.255.0
Router(dhcp-config)# default-router 192.168.10.1
Router(dhcp-config)# dns-server 8.8.8.8
Router(dhcp-config)# lease 1
```

Perintah lease 1 berarti lease time 1 hari. Perintah excluded-address harus dibuat sebelum pool dipakai agar alamat tersebut tidak terlanjur dibagikan.

## Contoh Konfigurasi di MikroTik

```mikrotik
/ip pool add name=pool-lab ranges=192.168.10.100-192.168.10.200
/ip dhcp-server network add address=192.168.10.0/24 gateway=192.168.10.1 dns-server=8.8.8.8
/ip dhcp-server add name=dhcp-lab interface=ether2 address-pool=pool-lab lease-time=1d disabled=no
```

Alternatif yang lebih cepat untuk pemula adalah perintah /ip dhcp-server setup, yang menanyakan interface, jaringan, gateway, pool, dan DNS secara berurutan. Untuk melihat alamat yang sudah dipinjamkan gunakan /ip dhcp-server lease print.

## DHCP Relay

Broadcast DHCP tidak melewati router. Jika server DHCP berada di subnet berbeda dari client, router di jaringan client perlu bertindak sebagai DHCP relay yang meneruskan permintaan ke server. Di router Cisco dilakukan dengan perintah ip helper-address pada interface menuju client.

```cisco
Router(config)# interface gigabitethernet0/0.10
Router(config-subif)# ip helper-address 192.168.100.5
```

Dengan relay, satu server DHCP pusat dapat melayani banyak VLAN atau subnet.

## Memeriksa di Sisi Client

Pada Windows gunakan Command Prompt:

```cmd
ipconfig /all
ipconfig /release
ipconfig /renew
```

Perintah ipconfig /all menampilkan IP, mask, gateway, DNS, dan lease. Perintah ipconfig /release melepas alamat, lalu ipconfig /renew meminta alamat baru lewat proses DORA.

## Menangani Masalah Umum

- Client mendapat alamat 169.254.x.x (APIPA): client tidak berhasil menghubungi server DHCP. Periksa kabel, VLAN, dan apakah layanan DHCP aktif.
- Alamat habis: pool terlalu kecil atau lease terlalu panjang. Perbesar pool atau perpendek lease.
- Client mendapat alamat dari jaringan yang salah: ada rogue DHCP server, misalnya router rumahan yang dicolok tidak sengaja ke jaringan. Cabut perangkat tersebut atau aktifkan DHCP snooping pada switch.
- Konflik IP: ada perangkat dengan IP tetap yang masuk ke rentang pool. Keluarkan alamat tersebut dari pool.
- Client di subnet lain tidak mendapat alamat: periksa pengaturan DHCP relay.

Penting: Satu jaringan sebaiknya hanya punya satu server DHCP yang melayani rentang yang sama. Dua server dengan pool yang tumpang tindih menyebabkan IP ganda dan konfigurasi yang tidak konsisten.

## Ringkasan

- DHCP membagikan IP, mask, gateway, dan DNS secara otomatis.
- Prosesnya DORA: Discover, Offer, Request, Acknowledge. Server memakai UDP 67, client UDP 68.
- Alamat bersifat pinjaman (lease), diperbarui pada sekitar 50% waktu lease.
- Komponen utama: address pool, gateway, DNS, lease time, exclusion, dan reservation.
- Router dapat menjadi DHCP relay agar satu server melayani banyak subnet.
- Alamat 169.254.x.x menandakan client gagal mendapat IP dari DHCP.
TXT,
];
