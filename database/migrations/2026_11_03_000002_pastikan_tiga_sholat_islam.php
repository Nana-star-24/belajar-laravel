<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    // Jadwal sholat untuk agama Islam dirapikan menjadi tepat tiga: Dhuha, Dzuhur, Ashar.
    // 'cari'  = potongan nama yang dikenali di baris yang sudah ada (variasi ejaan)
    // 'jam'   = jam tetap cadangan kalau baris harus dibuat baru (dipakai bila API tidak tersedia)
    private const BAKU = [
        'dhuha'  => ['nama' => 'Sholat Dhuha',  'cari' => ['dhuha', 'duha'],                        'jam' => ['07:00:00', '10:00:00']],
        'dzuhur' => ['nama' => 'Sholat Dzuhur', 'cari' => ['dzuhur', 'zuhur', 'dhuhur', 'dzuhr'],   'jam' => ['12:00:00', '13:00:00']],
        'ashar'  => ['nama' => 'Sholat Ashar',  'cari' => ['ashar', 'asar', 'ashr'],                 'jam' => ['15:00:00', '16:00:00']],
    ];

    public function up(): void
    {
        $baris = DB::table('jadwal_ibadah')->where('agama', 'islam')->orderBy('id')->get();
        $dipakai = [];

        foreach (self::BAKU as $kunci => $b) {
            // Baris yang sudah ada: cocok lewat kunci_waktu atau lewat nama
            $cocok = $baris->first(fn ($r) => ! in_array($r->id, $dipakai, true)
                && ($r->kunci_waktu === $kunci || Str::contains(Str::lower($r->nama_ibadah), $b['cari'])));

            if ($cocok) {
                DB::table('jadwal_ibadah')->where('id', $cocok->id)->update([
                    'nama_ibadah' => $b['nama'],
                    'mode'        => 'api',
                    'kunci_waktu' => $kunci,
                    'aktif'       => true,
                    'updated_at'  => now(),
                ]);
                $dipakai[] = $cocok->id;

                continue;
            }

            // Belum ada (misalnya Dhuha terhapus): dibuat baru, ikut jadwal sholat dari API
            $dipakai[] = DB::table('jadwal_ibadah')->insertGetId([
                'agama'       => 'islam',
                'nama_ibadah' => $b['nama'],
                'mode'        => 'api',
                'kunci_waktu' => $kunci,
                'jam_mulai'   => $b['jam'][0],
                'jam_selesai' => $b['jam'][1],
                'aktif'       => true,
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);
        }

        // Jadwal Islam lainnya (Subuh, Maghrib, Isya, atau duplikat) dinonaktifkan, tidak dihapus,
        // jadi catatan check-in lama tetap aman.
        DB::table('jadwal_ibadah')
            ->where('agama', 'islam')
            ->whereNotIn('id', $dipakai)
            ->update(['aktif' => false, 'updated_at' => now()]);
    }

    public function down(): void
    {
        // Tidak ada yang dikembalikan: baris yang dinonaktifkan tetap ada di tabel dan bisa
        // diaktifkan lagi dengan mengubah kolom aktif menjadi 1.
    }
};
