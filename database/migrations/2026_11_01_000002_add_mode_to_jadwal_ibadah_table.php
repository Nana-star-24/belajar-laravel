<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Pengingat harian untuk agama selain Islam: tanpa jam, cukup sekali sehari.
    // Nama bisa diubah langsung di tabel jadwal_ibadah.
    private const HARIAN = [
        'kristen'  => 'Doa Harian',
        'katolik'  => 'Doa Harian',
        'hindu'    => 'Sembahyang Harian',
        'buddha'   => 'Meditasi / Doa Harian',
        'konghucu' => 'Doa Harian',
        'lainnya'  => 'Ibadah Harian',
    ];

    // Jadwal Islam yang ikut jadwal sholat dari API
    private const API = [
        'Sholat Dhuha'  => 'dhuha',
        'Sholat Dzuhur' => 'dzuhur',
        'Sholat Ashar'  => 'ashar',
    ];

    public function up(): void
    {
        Schema::table('jadwal_ibadah', function (Blueprint $table) {
            // jam   = jam tetap (jam_mulai - jam_selesai)
            // api   = mengikuti jadwal sholat dari API; jam tetap jadi cadangan
            // harian = pengingat harian tanpa jam
            $table->string('mode', 10)->default('jam')->after('nama_ibadah');
            $table->string('kunci_waktu', 20)->nullable()->after('mode');
        });

        foreach (self::API as $nama => $kunci) {
            DB::table('jadwal_ibadah')
                ->where('agama', 'islam')
                ->where('nama_ibadah', $nama)
                ->update(['mode' => 'api', 'kunci_waktu' => $kunci]);
        }

        foreach (self::HARIAN as $agama => $nama) {
            $ada = DB::table('jadwal_ibadah')->where('agama', $agama)->where('mode', 'harian')->exists();

            if (! $ada) {
                DB::table('jadwal_ibadah')->insert([
                    'agama'       => $agama,
                    'nama_ibadah' => $nama,
                    'mode'        => 'harian',
                    'kunci_waktu' => null,
                    'jam_mulai'   => '00:00:00',
                    'jam_selesai' => '23:59:59',
                    'aktif'       => true,
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        DB::table('jadwal_ibadah')->where('mode', 'harian')->delete();

        Schema::table('jadwal_ibadah', function (Blueprint $table) {
            $table->dropColumn(['mode', 'kunci_waktu']);
        });
    }
};
