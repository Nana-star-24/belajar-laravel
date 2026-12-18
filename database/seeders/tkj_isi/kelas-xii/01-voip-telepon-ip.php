<?php

return [
    'mapel' => 'Teknologi Layanan Jaringan',
    'judul' => 'VoIP dan Telepon IP',
    'ringkasan' => 'Memahami cara kerja VoIP, komponen, codec, protokol SIP dan RTP, faktor kualitas suara dan QoS, contoh konfigurasi Asterisk, serta mengatasi masalah umum.',
    'konten' => <<<'TXT'
Dulu, setiap kantor harus menarik kabel telepon terpisah dari kabel jaringan komputer, dan panggilan antarkota dikenai biaya per menit. Sekarang kantor dan sekolah dapat menelepon lewat jaringan komputer yang sudah ada, bahkan gratis antar-ekstensi. Teknologi yang membuat ini mungkin adalah VoIP.

## Apa Itu VoIP?

VoIP (Voice over IP) adalah teknologi yang mengirim suara dalam bentuk paket data melalui jaringan IP, baik LAN, WAN, maupun Internet. Suara dari mikrofon diubah menjadi data digital, dipecah menjadi paket kecil, lalu dikirim seperti data biasa dan disusun kembali menjadi suara di sisi penerima.

Telepon IP (IP phone) adalah telepon yang tersambung langsung ke jaringan komputer dan memakai VoIP, berbeda dengan telepon analog yang memakai jaringan PSTN (Public Switched Telephone Network).

## Kelebihan dan Kekurangan

| Aspek | Kelebihan | Kekurangan |
|---|---|---|
| Biaya | Panggilan antar-ekstensi gratis, tarif jarak jauh murah | Perlu investasi perangkat dan pengaturan awal |
| Infrastruktur | Memakai jaringan yang sudah ada, tidak perlu kabel telepon terpisah | Kualitas bergantung pada kualitas jaringan |
| Fitur | Voicemail, panggilan konferensi, IVR, dan pengalihan panggilan | Telepon mati jika listrik atau jaringan mati (kecuali switch dan IP PBX memakai UPS) |
| Fleksibilitas | Nomor ekstensi bisa dipakai dari mana saja lewat softphone | Rentan penyalahgunaan jika keamanan lemah |

## Komponen Sistem VoIP

- IP phone: pesawat telepon yang tersambung langsung ke jaringan, sering memakai PoE (Power over Ethernet) sehingga tidak butuh adaptor listrik sendiri.
- Softphone: aplikasi telepon di komputer atau ponsel, misalnya Linphone atau Zoiper.
- ATA (Analog Telephone Adapter): adaptor yang memungkinkan telepon analog biasa dipakai di jaringan VoIP.
- IP PBX: server pengatur panggilan antar-ekstensi, pembuatan voicemail, dan pengalihan. Contoh perangkat lunaknya adalah Asterisk, FreeSWITCH, dan FreePBX.
- VoIP gateway: penghubung antara jaringan VoIP dan jaringan telepon konvensional (PSTN).
- SIP trunk: layanan dari penyedia yang menghubungkan IP PBX ke jaringan telepon umum lewat Internet.

## Bagaimana Suara Menjadi Paket Data?

1. Suara analog dari mikrofon diukur ribuan kali per detik (sampling), lalu diubah menjadi angka digital.
2. Data digital dikompresi oleh codec (coder-decoder).
3. Hasilnya dipotong menjadi paket kecil, biasanya mewakili 20 milidetik suara, lalu dibungkus header RTP, UDP, dan IP.
4. Paket dikirim lewat jaringan.
5. Di sisi penerima, paket disusun ulang, didekompresi oleh codec, lalu diubah kembali menjadi suara analog.

## Codec

Codec menentukan kualitas suara dan bandwidth yang dipakai. Kedua ujung panggilan harus memakai codec yang sama, dan kesepakatan ini dinegosiasikan saat panggilan dimulai.

| Codec | Bitrate suara | Bandwidth per panggilan (kira-kira, dengan header) | Keterangan |
|---|---|---|---|
| G.711 (PCMU dan PCMA) | 64 kbps | 80 kbps | Kualitas jernih, tanpa kompresi, standar telepon |
| G.722 | 64 kbps | 80 kbps | Wideband, suara lebih jelas (HD voice) |
| G.729 | 8 kbps | 24 kbps | Terkompresi, hemat bandwidth, kualitas cukup |
| Opus | 6 sampai 510 kbps | Bervariasi | Modern, adaptif terhadap kondisi jaringan |

Contoh: Sebuah kantor ingin 20 panggilan berjalan bersamaan dengan codec G.711. Kebutuhan bandwidth kira-kira 20 x 80 kbps = 1.600 kbps atau sekitar 1,6 Mbps untuk satu arah. Dengan G.729, kebutuhannya turun menjadi sekitar 480 kbps.

Catatan: Angka bandwidth di atas adalah perkiraan dengan paket 20 milidetik dan header IP, UDP, serta RTP. Angka sebenarnya sedikit berbeda tergantung jenis jaringan dan ukuran paket.

## Protokol pada VoIP

| Protokol | Fungsi | Port |
|---|---|---|
| SIP (Session Initiation Protocol) | Memulai, mengatur, dan mengakhiri panggilan (signaling) | UDP atau TCP 5060, TLS 5061 |
| SDP (Session Description Protocol) | Menyampaikan informasi sesi, misalnya codec dan alamat media | Dibawa di dalam pesan SIP |
| RTP (Real-time Transport Protocol) | Membawa data suara yang sebenarnya (media) | UDP, port dinamis (misal 10000 sampai 20000) |
| RTCP | Melaporkan statistik kualitas panggilan | UDP, mengikuti RTP |
| H.323 | Protokol signaling yang lebih tua | TCP 1720 |

Alamat pengguna pada SIP berbentuk SIP URI, mirip alamat email, misalnya sip:1001@192.168.10.5.

## Alur Satu Panggilan

[gambar: voip-alur-panggilan.svg | Pesan SIP dan aliran RTP selama satu panggilan antara Telepon A dan Telepon B lewat IP PBX]

1. Telepon A menekan nomor, lalu mengirim INVITE ke IP PBX, yang meneruskannya ke Telepon B.
2. Telepon B mengirim 180 Ringing sehingga telepon A mendengar nada sambung.
3. Saat diangkat, Telepon B mengirim 200 OK. Telepon A membalas dengan ACK.
4. Percakapan berlangsung: paket suara RTP mengalir dua arah.
5. Salah satu pihak menutup telepon dengan mengirim BYE, dan dijawab 200 OK.

## Kualitas Suara

Data biasa tidak masalah jika terlambat satu detik, tetapi suara sangat peka. Tiga faktor yang perlu dijaga:

[gambar: voip-kualitas-suara.svg | Tiga faktor kualitas suara VoIP beserta batas yang disarankan]

- Latency: waktu tempuh paket. Batas yang disarankan adalah 150 milidetik satu arah (rekomendasi ITU-T G.114).
- Jitter: variasi waktu tiba antar paket. Sebaiknya di bawah sekitar 30 milidetik. Telepon memakai jitter buffer untuk meredamnya, tetapi buffer yang besar menambah latency.
- Packet loss: paket yang hilang. Sebaiknya di bawah 1 persen karena suara mulai putus-putus.

Kualitas panggilan sering dinilai dengan MOS (Mean Opinion Score) skala 1 sampai 5. Nilai di atas 4 dianggap baik.

## QoS untuk VoIP

QoS (Quality of Service) memberi prioritas pada paket suara agar tidak terganggu lalu lintas lain seperti unduhan file.

- Penandaan (marking): paket suara RTP diberi tanda DSCP EF (nilai 46), sedangkan signaling SIP biasanya diberi CS3 atau AF31.
- Voice VLAN: telepon IP ditempatkan di VLAN tersendiri agar terpisah dari data biasa.
- Antrean prioritas: router dan switch mendahulukan paket yang bertanda EF.
- Bandwidth: pastikan kapasitas link cukup untuk jumlah panggilan bersamaan.

Tips: Pisahkan telepon IP ke VLAN khusus (misalnya VLAN 50 untuk suara). Selain memudahkan QoS, ini mengurangi gangguan broadcast dan membuat keamanan lebih mudah diatur.

## Contoh Konfigurasi Asterisk

Skenario: dua ekstensi, 1001 dan 1002, di jaringan 192.168.10.0/24 dengan IP PBX 192.168.10.5. Contoh berikut memakai PJSIP, modul SIP yang dipakai Asterisk versi baru.

Berkas pjsip.conf berisi transport dan satu ekstensi (ekstensi 1002 dibuat dengan cara yang sama):

```ini
[transport-udp]
type=transport
protocol=udp
bind=0.0.0.0

[1001]
type=endpoint
context=internal
disallow=all
allow=ulaw
auth=1001
aors=1001

[1001]
type=auth
auth_type=userpass
username=1001
password=GantiDenganSandiKuat

[1001]
type=aor
max_contacts=1
```

Berkas extensions.conf berisi dialplan, yaitu aturan ke mana panggilan diarahkan:

```ini
[internal]
exten => _100X,1,Dial(PJSIP/${EXTEN},20)
 same => n,Hangup()
```

Pola _100X cocok untuk nomor 1000 sampai 1009. Perintah Dial memanggil ekstensi tujuan dan menunggu 20 detik sebelum menyerah. Codec ulaw adalah nama lain G.711 versi PCMU.

Setelah berkas disimpan, muat ulang dan periksa lewat konsol Asterisk:

```bash
sudo asterisk -rvvv
pjsip show endpoints
dialplan reload
core show channels
```

Lalu atur softphone di komputer atau ponsel: isi server dengan 192.168.10.5, username dan password sesuai ekstensi. Jika status berubah menjadi registered, ekstensi siap dipakai untuk menelepon.

Penting: Jangan memakai sandi mudah seperti 1001 atau 1234 untuk ekstensi. Salah satu serangan paling sering pada VoIP adalah penyalahgunaan ekstensi bersandi lemah untuk menelepon ke luar negeri, dan tagihannya ditanggung pemilik server.

## Keamanan VoIP

- Gunakan sandi kuat dan unik untuk setiap ekstensi.
- Batasi akses: jangan membuka port 5060 ke seluruh Internet kecuali memang perlu. Izinkan hanya alamat IP yang dikenal.
- Pakai TLS untuk signaling dan SRTP untuk mengenkripsi suara jika perangkat mendukung.
- Pasang fail2ban atau sejenisnya untuk memblokir alamat yang berulang kali gagal login.
- Batasi panggilan ke luar negeri dan atur batas biaya pada SIP trunk.
- Selalu perbarui perangkat lunak IP PBX.

## Menangani Masalah Umum

- Telepon tidak bisa registrasi: periksa alamat server, username, password, serta apakah port 5060 tidak diblokir firewall.
- Telepon berdering tetapi tidak ada suara, atau suara hanya satu arah (one-way audio): biasanya masalah NAT atau port RTP diblokir. Periksa aturan firewall untuk port RTP dan matikan fitur SIP ALG pada router.
- Suara putus-putus: cek packet loss dan jitter, lalu atur QoS atau tambah bandwidth.
- Suara menggema (echo): periksa pengaturan perangkat audio atau pakai headset.
- Jeda terlalu lama saat berbicara: periksa latency, terutama jika panggilan melewati VPN atau jalur yang jauh.
- Panggilan antar-ekstensi gagal: periksa dialplan, context ekstensi, dan codec yang sama di kedua ujung.

## Ringkasan

- VoIP mengirim suara sebagai paket data lewat jaringan IP dan dapat memakai IP phone, softphone, atau ATA.
- IP PBX seperti Asterisk mengatur panggilan, sedangkan gateway atau SIP trunk menghubungkan ke telepon konvensional.
- Codec mengubah suara menjadi data: G.711 jernih tetapi boros, G.729 hemat bandwidth.
- SIP mengatur panggilan (port 5060), RTP membawa suara (UDP port dinamis).
- Kualitas dijaga dengan batas latency 150 ms, jitter sekitar 30 ms, dan packet loss di bawah 1 persen, dibantu QoS dan voice VLAN.
- Amankan VoIP dengan sandi kuat, pembatasan akses, TLS dan SRTP.
TXT,
];
