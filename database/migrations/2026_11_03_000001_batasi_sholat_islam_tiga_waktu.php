<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    // Halaman Ibadah untuk agama Islam hanya memakai tiga sholat ini.
    private const DIPAKAI = ['Sholat Dhuha', 'Sholat Dzuhur', 'Sholat Ashar'];

    // Jadwal Islam lain (misalnya Subuh, Maghrib, Isya yang ditambahkan manual) dinonaktifkan,
    // bukan dihapus, jadi datanya dan catatan check-in lama tetap aman.
    public function up(): void
    {
        DB::table('jadwal_ibadah')
            ->where('agama', 'islam')
            ->whereNotIn('nama_ibadah', self::DIPAKAI)
            ->update(['aktif' => false, 'updated_at' => now()]);
    }

    public function down(): void
    {
        // Tidak ada yang perlu dikembalikan: baris yang dinonaktifkan tetap ada di tabel,
        // dan bisa diaktifkan lagi dengan mengubah kolom aktif menjadi 1.
    }
};
