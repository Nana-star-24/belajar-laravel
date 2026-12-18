<?php

return [
    'mapel' => 'Administrasi Sistem Jaringan',
    'judul' => 'DNS Server',
    'ringkasan' => 'Memahami fungsi DNS, struktur nama domain, hierarki penyelesaian nama, jenis record, contoh zone file, konfigurasi dasar, dan pengujian dengan nslookup dan dig.',
    'konten' => <<<'TXT'
Kamu mengetik google.com di browser, bukan 142.250.x.x. Manusia mudah mengingat nama, sedangkan komputer hanya bisa berkomunikasi memakai alamat IP. Tugas menerjemahkan nama menjadi alamat IP dikerjakan oleh DNS, yang sering disebut sebagai buku telepon Internet.

## Apa Itu DNS?

DNS (Domain Name System) adalah sistem yang menerjemahkan nama domain, misalnya contoh.sch.id, menjadi alamat IP, dan sebaliknya. DNS bekerja di lapisan Application dan memakai port 53, umumnya UDP untuk pertanyaan biasa dan TCP untuk data yang besar seperti transfer zone.

Tanpa DNS, kita harus menghafal alamat IP setiap situs. Jika sebuah layanan pindah server, alamat IP-nya berubah tanpa pengguna perlu tahu, karena cukup record DNS-nya yang diperbarui.

## Struktur Nama Domain

Nama domain dibaca dari kanan ke kiri, dari tingkat tertinggi ke terendah. Contoh: www.contoh.sch.id.

- Root: puncak hierarki, ditulis sebagai titik di ujung nama (www.contoh.sch.id.).
- TLD (Top Level Domain): bagian paling kanan, misalnya .id, .com, atau .org.
- Domain tingkat dua: misalnya sch.id (khusus sekolah di Indonesia).
- Domain milik organisasi: contoh.sch.id.
- Subdomain atau nama host: www atau mail, yang dibuat oleh pemilik domain.

Nama lengkap dari root sampai host disebut FQDN (Fully Qualified Domain Name).

## Hierarki dan Cara Kerja Penyelesaian Nama

[gambar: dns-hierarki.svg | Hierarki DNS dari root hingga www.contoh.sch.id beserta urutan pencarian resolver]

Ketika komputer menanyakan www.contoh.sch.id, ia tidak langsung menghubungi semua server. Prosesnya:

1. Komputer menanyakan ke DNS resolver (biasanya milik ISP, sekolah, atau layanan seperti 8.8.8.8).
2. Jika jawabannya tidak ada di cache, resolver bertanya ke server root.
3. Root menjawab dengan menunjukkan server TLD .id.
4. Server .id menunjukkan server yang mengurus sch.id, lalu ke server yang berwenang atas contoh.sch.id.
5. Server authoritative itu memberi jawaban akhir, yaitu alamat IP dari www.
6. Resolver menyimpan jawaban di cache selama TTL, lalu meneruskan ke komputer.

### Rekursif dan Iteratif

- Query rekursif: client meminta resolver menyelesaikan sampai tuntas dan memberikan jawaban akhir.
- Query iteratif: resolver bertanya ke server satu per satu, dan tiap server hanya memberi petunjuk ke server berikutnya.

Catatan: TTL (Time To Live) pada record menentukan berapa detik jawaban boleh disimpan di cache. TTL pendek membuat perubahan record cepat terlihat, tetapi memperbanyak query ke server.

## Jenis Server DNS

- Authoritative server: menyimpan data asli sebuah domain dan memberi jawaban resmi.
- Recursive resolver: mencari jawaban untuk client dan menyimpannya di cache.
- Caching DNS: server lokal (misalnya di router sekolah) yang menyimpan hasil query sehingga akses berulang lebih cepat.
- Master (primary) dan slave (secondary): server utama menyimpan zone asli, server cadangan menyalin zone tersebut untuk redundansi.

## Jenis Record DNS

| Record | Fungsi | Contoh |
|---|---|---|
| A | Nama ke alamat IPv4 | www.contoh.sch.id menjadi 192.168.10.3 |
| AAAA | Nama ke alamat IPv6 | www.contoh.sch.id menjadi 2001:db8::3 |
| CNAME | Alias yang menunjuk ke nama lain | web.contoh.sch.id menunjuk ke www.contoh.sch.id |
| MX | Server penerima email domain, dengan prioritas | 10 mail.contoh.sch.id |
| NS | Server DNS yang berwenang atas domain | ns1.contoh.sch.id |
| PTR | Alamat IP ke nama (reverse lookup) | 192.168.10.3 menjadi www.contoh.sch.id |
| TXT | Teks bebas, sering untuk verifikasi domain dan keamanan email | v=spf1 ... |
| SOA | Informasi awal zone: server utama, kontak admin, serial | Satu per zone |

## Contoh Zone File

Berikut contoh zone file untuk domain contoh.sch.id pada server BIND. Tanda titik koma memulai komentar.

```bind
$TTL 86400
@   IN  SOA ns1.contoh.sch.id. admin.contoh.sch.id. (
        2026110101 ; serial
        3600       ; refresh
        900        ; retry
        604800     ; expire
        86400 )    ; minimum
@     IN  NS   ns1.contoh.sch.id.
ns1   IN  A    192.168.10.2
www   IN  A    192.168.10.3
mail  IN  A    192.168.10.4
web   IN  CNAME www
@     IN  MX   10 mail.contoh.sch.id.
```

Perhatikan titik di akhir nama lengkap (ns1.contoh.sch.id.). Tanpa titik, BIND akan menambahkan nama zone di belakangnya sehingga hasilnya salah. Angka serial harus dinaikkan setiap kali isi zone diubah supaya server slave mau menyalin pembaruan.

## Konfigurasi DNS di MikroTik

MikroTik dapat berperan sebagai caching DNS sekaligus menyimpan beberapa record statis untuk jaringan lokal.

```mikrotik
/ip dns set servers=8.8.8.8,1.1.1.1 allow-remote-requests=yes
/ip dns static add name=www.contoh.sch.id address=192.168.10.3
/ip dns print
```

Perintah allow-remote-requests=yes membuat router menerima pertanyaan DNS dari komputer di LAN. Komputer lalu diarahkan memakai alamat router sebagai DNS, biasanya otomatis lewat DHCP.

Tips: Jika komputer di lab diberi DNS berupa alamat router MikroTik, hasil query ikut tersimpan di cache router. Akses ke situs yang sama dari komputer lain menjadi lebih cepat dan hemat kuota.

## Menguji DNS

```cmd
nslookup www.contoh.sch.id
nslookup -type=MX contoh.sch.id
nslookup 192.168.10.3
```

```bash
dig contoh.sch.id A
dig contoh.sch.id MX
dig @8.8.8.8 www.contoh.sch.id
```

Perintah nslookup menampilkan server DNS yang menjawab dan hasilnya. Pada dig, tambahkan @alamat-server untuk menanyakan ke server tertentu. Membandingkan hasil dari dua server DNS berguna untuk mencari tahu apakah masalah ada pada resolver yang dipakai.

## Menangani Masalah Umum

- Ping ke alamat IP berhasil, tetapi ping ke nama gagal: hampir pasti masalah DNS. Periksa pengaturan DNS di komputer atau DHCP.
- Situs terbuka dengan alamat IP tetapi tidak dengan nama: server DNS tidak bisa dijangkau atau salah isi.
- Perubahan record belum terlihat: cache masih menyimpan jawaban lama sampai TTL habis. Di Windows bersihkan dengan ipconfig /flushdns.
- Jawaban salah untuk nama tertentu: periksa record A dan CNAME di zone, serta pastikan serial zone sudah naik.
- Zone gagal dimuat pada BIND: periksa titik di akhir nama lengkap dan tanda kurung pada SOA.

Penting: DNS tidak menjamin keaslian jawaban jika tidak diamankan. Itulah sebabnya ada upaya pengamanan seperti DNSSEC. Gunakan juga resolver terpercaya dan batasi siapa yang boleh bertanya ke server DNS di jaringan sekolah.

## Ringkasan

- DNS menerjemahkan nama domain menjadi alamat IP dan memakai port 53.
- Nama domain tersusun dari root, TLD, domain, dan host, dibaca dari kanan ke kiri.
- Resolver mencari dari root, TLD, lalu server authoritative, dan menyimpan hasil di cache selama TTL.
- Record penting: A, AAAA, CNAME, MX, NS, PTR, TXT, dan SOA.
- Uji dengan nslookup atau dig. Jika ping IP berhasil tetapi ping nama gagal, curigai DNS.
TXT,
];
