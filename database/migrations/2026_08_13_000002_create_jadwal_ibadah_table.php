<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_ibadah', function (Blueprint $table) {
            $table->id();
            $table->enum('agama', ['islam', 'kristen', 'katolik', 'hindu', 'buddha', 'konghucu', 'lainnya']);
            $table->string('nama_ibadah'); // contoh: "Sholat Dhuha"
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        // Default untuk Islam sesuai permintaan (Dhuha, Dzuhur, Ashar).
        // Untuk agama lain sengaja TIDAK diisi otomatis di sini, karena jam
        // ibadah tiap agama beda-beda tergantung komunitas/sekolah masing-masing.
        // Guru bisa tambahkan sendiri lewat halaman "Kelola Jadwal Ibadah".
        DB::table('jadwal_ibadah')->insert([
            ['agama' => 'islam', 'nama_ibadah' => 'Sholat Dhuha', 'jam_mulai' => '07:00:00', 'jam_selesai' => '10:00:00', 'aktif' => true, 'created_at' => now(), 'updated_at' => now()],
            ['agama' => 'islam', 'nama_ibadah' => 'Sholat Dzuhur', 'jam_mulai' => '12:00:00', 'jam_selesai' => '13:00:00', 'aktif' => true, 'created_at' => now(), 'updated_at' => now()],
            ['agama' => 'islam', 'nama_ibadah' => 'Sholat Ashar', 'jam_mulai' => '15:00:00', 'jam_selesai' => '16:00:00', 'aktif' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_ibadah');
    }
};
