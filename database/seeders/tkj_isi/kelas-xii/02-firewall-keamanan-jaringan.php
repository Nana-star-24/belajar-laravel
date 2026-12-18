<?php

return [
    'mapel' => 'Keamanan Jaringan',
    'judul' => 'Firewall dan Dasar Keamanan Jaringan',
    'ringkasan' => 'Memahami prinsip CIA, ancaman jaringan yang umum, jenis dan aturan firewall, zona LAN dan DMZ, contoh konfigurasi di MikroTik dan Cisco, serta praktik keamanan dasar.',
    'konten' => <<<'TXT'
Sekolah menyimpan data nilai, data siswa, dan server aplikasi. Semuanya terhubung ke Internet, yang berarti bisa dijangkau siapa saja di seluruh dunia, termasuk pihak yang berniat jahat. Keamanan jaringan adalah upaya melindungi data dan layanan itu dari akses tanpa izin, kerusakan, dan gangguan.

## Istilah Dasar

- Aset: sesuatu yang berharga dan perlu dilindungi, misalnya data siswa, server, dan perangkat jaringan.
- Ancaman (threat): sesuatu yang berpotensi merugikan aset, misalnya peretas atau malware.
- Kerentanan (vulnerability): kelemahan yang bisa dimanfaatkan, misalnya sandi lemah atau perangkat lunak yang belum diperbarui.
- Risiko: kemungkinan ancaman memanfaatkan kerentanan sehingga menimbulkan kerugian.
- Serangan (attack): tindakan nyata untuk menembus atau mengganggu sistem.

## Prinsip CIA

[gambar: cia-triad.svg | Segitiga CIA: confidentiality, integrity, dan availability]

- Confidentiality (kerahasiaan): data hanya dapat dibaca oleh pihak yang berhak. Dijaga dengan enkripsi, sandi, dan pengaturan hak akses.
- Integrity (keutuhan): data tidak diubah tanpa izin dan tetap asli. Dijaga dengan hash, tanda tangan digital, dan kontrol akses.
- Availability (ketersediaan): layanan dapat diakses saat dibutuhkan. Dijaga dengan backup, redundansi, dan perlindungan dari serangan DoS.

Contoh: Jika seseorang membaca nilai siswa tanpa izin, yang dilanggar adalah kerahasiaan. Jika nilai diubah diam-diam, yang dilanggar adalah keutuhan. Jika server rapor tidak bisa dibuka saat pembagian rapor karena dibanjiri permintaan, yang dilanggar adalah ketersediaan.

Selain CIA, ada konsep AAA yang sering dipakai pada perangkat jaringan: Authentication (membuktikan identitas), Authorization (menentukan apa yang boleh dilakukan), dan Accounting (mencatat aktivitas).

## Ancaman Jaringan yang Umum

| Ancaman | Cara kerja singkat | Pencegahan |
|---|---|---|
| Malware (virus, worm, trojan, ransomware, spyware) | Perangkat lunak berbahaya yang merusak, mencuri, atau mengunci data | Antivirus, pembaruan, tidak memasang aplikasi sembarangan, backup |
| Phishing | Menipu pengguna lewat pesan atau situs palsu agar menyerahkan sandi atau data pribadi | Teliti alamat pengirim dan tautan, pakai verifikasi dua langkah |
| Social engineering | Memanipulasi orang agar membocorkan informasi | Edukasi pengguna, prosedur verifikasi |
| Brute force | Mencoba banyak sandi secara otomatis | Sandi kuat, batasi percobaan login, MFA |
| DoS dan DDoS | Membanjiri layanan dengan permintaan hingga tidak bisa diakses | Firewall, pembatasan koneksi, layanan anti-DDoS |
| Man-in-the-middle | Penyerang menyadap atau mengubah komunikasi di tengah jalan | Enkripsi (HTTPS, VPN), waspada Wi-Fi umum |
| Sniffing | Menangkap paket yang lewat jaringan | Gunakan protokol terenkripsi, hindari Telnet dan FTP polos |
| ARP spoofing | Memalsukan pasangan IP dan MAC agar lalu lintas dibelokkan | Port security, dynamic ARP inspection |
| SQL injection | Menyisipkan perintah database lewat formulir web | Validasi input, query terparameter |
| Rogue DHCP atau rogue AP | Perangkat liar yang menyamar jadi server DHCP atau Wi-Fi resmi | DHCP snooping, pemantauan Wi-Fi |

Catatan: Banyak serangan berhasil bukan karena teknologi yang lemah, tetapi karena manusia. Pengguna yang waspada sering lebih efektif daripada perangkat mahal.

## Pertahanan Berlapis

Tidak ada satu alat yang menjamin keamanan penuh. Karena itu dipakai pertahanan berlapis (defense in depth): jika satu lapisan tertembus, lapisan berikutnya masih melindungi.

- Fisik: ruang server terkunci, kamera, dan akses terbatas.
- Jaringan: firewall, segmentasi VLAN, VPN, dan IDS atau IPS.
- Perangkat (host): antivirus, pembaruan sistem, dan firewall di komputer.
- Aplikasi: validasi input dan pembaruan perangkat lunak.
- Data: enkripsi dan backup.
- Manusia: pelatihan dan kebijakan keamanan.

## Firewall

Firewall adalah perangkat atau perangkat lunak yang menyaring lalu lintas jaringan berdasarkan aturan (rule). Firewall berada di batas antar jaringan, misalnya antara LAN sekolah dan Internet, lalu menentukan paket mana yang boleh lewat dan mana yang ditolak.

### Jenis Firewall

- Packet filtering (stateless): memeriksa tiap paket secara terpisah berdasarkan alamat asal dan tujuan, port, dan protokol. Cepat dan sederhana, tetapi tidak mengingat koneksi.
- Stateful inspection: melacak status koneksi, sehingga hanya balasan dari koneksi yang sah yang boleh masuk. Ini jenis yang paling umum.
- Application layer (proxy): memeriksa isi lalu lintas pada tingkat aplikasi, misalnya memblokir situs tertentu.
- Next-Generation Firewall (NGFW): menggabungkan stateful, pengenalan aplikasi, pencegahan intrusi, dan pemfilteran konten.

Berdasarkan lokasinya, ada firewall jaringan (perangkat di tepi jaringan) dan firewall host (perangkat lunak di tiap komputer atau server, misalnya Windows Defender Firewall dan ufw).

### Cara Aturan Dibaca

Aturan dibaca dari atas ke bawah, dan aturan pertama yang cocok langsung dipakai (first match). Karena itu urutan sangat penting: aturan yang lebih spesifik ditaruh di atas. Di ujung daftar biasanya ada penolakan menyeluruh (implicit deny): semua yang tidak diizinkan secara eksplisit akan ditolak.

| No | Aksi | Asal | Tujuan | Protokol dan port | Keterangan |
|---|---|---|---|---|---|
| 1 | Izinkan | Koneksi yang sudah terbentuk | Mana saja | Mana saja | Balasan dari koneksi sah |
| 2 | Izinkan | LAN 192.168.10.0/24 | Mana saja | TCP 80 dan 443 | Siswa membuka web |
| 3 | Izinkan | LAN 192.168.10.0/24 | Mana saja | UDP dan TCP 53 | Permintaan DNS |
| 4 | Izinkan | Internet | Web server (DMZ) | TCP 443 | Situs sekolah dapat diakses publik |
| 5 | Tolak | Mana saja | Mana saja | Mana saja | Tolak semua selain di atas |

Ingat: Prinsip terbaik adalah default deny, yaitu menolak semuanya lebih dulu lalu hanya mengizinkan yang benar-benar dibutuhkan. Ini lebih aman daripada mengizinkan semuanya lalu memblokir satu per satu.

## Zona Jaringan: LAN, DMZ, dan Internet

[gambar: firewall-zona.svg | Firewall memisahkan Internet, DMZ, dan LAN dengan aturan lalu lintas yang berbeda]

- Internet (WAN): zona tidak tepercaya.
- LAN: zona internal yang tepercaya, berisi komputer dan server data sekolah.
- DMZ (Demilitarized Zone): zona perantara untuk server yang harus bisa diakses dari Internet, seperti web server dan mail server.

Server publik ditaruh di DMZ karena paling sering diserang. Jika server tersebut berhasil dibobol, penyerang masih terhalang firewall untuk masuk ke LAN. Komunikasi dari DMZ ke LAN dibatasi ketat atau ditolak sama sekali.

## NAT dan Port Forwarding

NAT (Network Address Translation) mengubah alamat IP privat menjadi IP publik agar banyak perangkat bisa memakai satu alamat publik. Efek sampingnya, perangkat di balik NAT tidak bisa dijangkau langsung dari Internet, sehingga menambah lapisan perlindungan.

Jika sebuah server di dalam ingin dapat diakses dari luar, dibuat port forwarding atau dst-nat: lalu lintas ke port tertentu di IP publik diarahkan ke IP server di dalam. Buka hanya port yang dibutuhkan.

## Contoh Konfigurasi Firewall di MikroTik

Chain input mengatur lalu lintas yang menuju router itu sendiri, sedangkan chain forward mengatur lalu lintas yang melewati router. Asumsi: ether1 terhubung ke Internet.

```mikrotik
/ip firewall filter
add chain=input connection-state=established,related action=accept comment="izinkan balasan koneksi"
add chain=input connection-state=invalid action=drop comment="buang paket tidak valid"
add chain=input protocol=icmp action=accept comment="izinkan ping"
add chain=input in-interface=ether1 action=drop comment="tolak akses ke router dari Internet"
add chain=forward connection-state=established,related action=accept
add chain=forward connection-state=invalid action=drop
```

```mikrotik
/ip firewall nat
add chain=srcnat out-interface=ether1 action=masquerade comment="NAT ke Internet"
```

Aturan connection-state=established,related harus berada di atas aturan drop supaya balasan dari koneksi yang sah tetap lewat. Aturan masquerade pada chain srcnat adalah NAT yang membuat seluruh LAN bisa memakai satu IP publik.

Penting: Saat mengatur firewall lewat jaringan, kesalahan satu aturan bisa memutus akses kamu sendiri ke router. Di MikroTik gunakan Safe Mode (tombol Safe Mode di Winbox) sebelum mengubah aturan agar perubahan otomatis dibatalkan jika koneksi terputus.

## Contoh ACL di Router Cisco

ACL (Access Control List) adalah daftar aturan di router Cisco untuk mengizinkan atau menolak lalu lintas. Contoh: melarang VLAN siswa (192.168.20.0/24) mengakses VLAN administrasi (192.168.30.0/24), tetapi lalu lintas lain tetap boleh.

```cisco
Router(config)# ip access-list extended BLOK-SISWA
Router(config-ext-nacl)# deny ip 192.168.20.0 0.0.0.255 192.168.30.0 0.0.0.255
Router(config-ext-nacl)# permit ip any any
Router(config-ext-nacl)# exit
Router(config)# interface gigabitethernet0/0.20
Router(config-subif)# ip access-group BLOK-SISWA in
```

ACL memakai wildcard mask (kebalikan subnet mask), dan di ujungnya ada deny any tersembunyi. Karena itu permit ip any any perlu ditulis jika lalu lintas lainnya ingin tetap diizinkan. Periksa dengan show access-lists.

## Firewall di Komputer atau Server Linux

Pada server Linux dengan ufw, kebijakan dasarnya menolak semua yang masuk, lalu membuka layanan yang dibutuhkan.

```bash
sudo ufw default deny incoming
sudo ufw default allow outgoing
sudo ufw allow 22/tcp
sudo ufw allow 443/tcp
sudo ufw enable
sudo ufw status verbose
```

Tips: Buka SSH (port 22) lebih dulu sebelum menjalankan ufw enable ketika mengatur server lewat jaringan, kalau tidak sesi kamu akan terputus dan tidak bisa masuk lagi.

## Sistem Deteksi dan Pencegahan Intrusi

- IDS (Intrusion Detection System): mendeteksi aktivitas mencurigakan lalu memberi peringatan. Contohnya Snort dan Suricata.
- IPS (Intrusion Prevention System): selain mendeteksi, juga langsung memblokir lalu lintas berbahaya.

Firewall menyaring berdasarkan alamat dan port, sedangkan IDS atau IPS memeriksa pola serangan di dalam isi paket. Keduanya saling melengkapi.

## Praktik Keamanan Dasar di Jaringan Sekolah

- Perbarui sistem operasi, firmware, dan aplikasi secara rutin.
- Pakai sandi yang panjang dan unik, serta aktifkan verifikasi dua langkah (MFA) bila tersedia.
- Ganti sandi bawaan perangkat jaringan, dan matikan layanan yang tidak dipakai.
- Segmentasi jaringan dengan VLAN dan batasi antar-VLAN dengan ACL atau firewall.
- Prinsip hak akses minimum: beri pengguna hanya akses yang dibutuhkan.
- Amankan Wi-Fi dengan WPA2 atau WPA3, jangan memakai Wi-Fi terbuka untuk jaringan internal.
- Gunakan HTTPS, SSH, dan VPN. Hindari Telnet dan FTP polos karena sandi terkirim tanpa enkripsi.
- Lakukan backup rutin dengan aturan 3-2-1: tiga salinan data, di dua jenis media, dan satu salinan di luar lokasi.
- Aktifkan pencatatan log dan periksa secara berkala.

## Menguji Keamanan Jaringan

Alat seperti nmap dapat dipakai untuk mengetahui perangkat dan port apa saja yang terbuka di jaringan.

```bash
nmap -sn 192.168.10.0/24
nmap -p 1-1024 192.168.10.3
```

Perintah pertama mencari perangkat yang aktif tanpa memindai port. Perintah kedua memeriksa port 1 sampai 1024 pada satu perangkat. Hasilnya dipakai untuk memastikan tidak ada layanan yang terbuka tanpa sengaja.

Penting: Uji keamanan hanya boleh dilakukan pada jaringan milik sendiri atau dengan izin tertulis dari pemiliknya. Memindai atau menyerang sistem milik orang lain tanpa izin adalah pelanggaran hukum, termasuk menurut UU ITE.

## Langkah Saat Terjadi Insiden

1. Identifikasi: pastikan benar ada insiden dan catat gejalanya.
2. Isolasi: putuskan perangkat yang terdampak dari jaringan agar tidak menyebar.
3. Pembersihan: hapus malware atau tutup celah yang dimanfaatkan, lalu ganti sandi yang terpengaruh.
4. Pemulihan: kembalikan layanan dari backup yang bersih.
5. Evaluasi: pelajari penyebabnya dan perbaiki aturan agar tidak terulang.

## Ringkasan

- Keamanan jaringan melindungi aset dari ancaman yang memanfaatkan kerentanan.
- Prinsip CIA: kerahasiaan, keutuhan, dan ketersediaan. Konsep AAA: autentikasi, otorisasi, dan pencatatan.
- Ancaman umum: malware, phishing, brute force, DoS dan DDoS, man-in-the-middle, dan ARP spoofing.
- Firewall menyaring lalu lintas menurut aturan yang dibaca dari atas ke bawah, dan sebaiknya memakai prinsip default deny.
- Server publik ditempatkan di DMZ agar LAN tetap terlindungi. NAT dan port forwarding perlu diatur hati-hati.
- Keamanan yang baik adalah berlapis: perangkat, segmentasi, pembaruan, sandi kuat, backup, dan pengguna yang waspada.
TXT,
];
