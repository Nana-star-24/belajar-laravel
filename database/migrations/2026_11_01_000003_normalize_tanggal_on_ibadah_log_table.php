<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    // Di SQLite, catatan lama tersimpan sebagai '2026-08-31 00:00:00'. Nilai itu tidak cocok
    // dengan pencarian per tanggal, sehingga halaman siswa tidak pernah menampilkan
    // "Sudah Dilakukan" dan monitor guru tampak kosong. Di MySQL kolom date sudah memotong jamnya
    // sehingga tidak ada baris yang terpengaruh.
    public function up(): void
    {
        DB::table('ibadah_log')
            ->where('tanggal', 'like', '% %')
            ->orderBy('id')
            ->each(function ($baris) {
                DB::table('ibadah_log')->where('id', $baris->id)->update([
                    'tanggal' => substr((string) $baris->tanggal, 0, 10),
                ]);
            });
    }

    public function down(): void
    {
        // Tidak perlu dikembalikan: format Y-m-d tetap valid untuk kolom date.
    }
};
