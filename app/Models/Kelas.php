<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    protected $table = 'kelas';

    protected $fillable = ['nama_kelas', 'kode_kelas', 'guru_id', 'tahun_ajaran', 'semester'];

    // Daftar periode di dropdown: dari TAHUN_MULAI sampai TAHUN_AKHIR.
    // Mau diperpanjang? Cukup ubah TAHUN_AKHIR.
    public const TAHUN_MULAI = 2026;
    public const TAHUN_AKHIR = 2030;

    public static function daftarPeriode(): \Illuminate\Support\Collection
    {
        $list = collect();

        for ($tahun = self::TAHUN_MULAI; $tahun <= self::TAHUN_AKHIR; $tahun++) {
            foreach (['Ganjil', 'Genap'] as $semester) {
                $list->push([
                    'value' => $tahun . '-' . $semester,
                    'label' => $tahun . ' ' . $semester,
                ]);
            }
        }

        return $list;
    }

    // Periode berjalan: Juli-Desember = Ganjil, Januari-Juni = Genap.
    // Tahun ajaran mengikuti tahun mulainya (Jan 2026 -> 2025 Genap).
    public static function periodeSekarang(): array
    {
        $now = now();

        return $now->month >= 7
            ? ['tahun' => $now->year, 'semester' => 'Ganjil']
            : ['tahun' => $now->year - 1, 'semester' => 'Genap'];
    }

    // guru_id di sini sekarang cuma identitas wali kelas (opsional).
    // Guru yang benar-benar mengajar mapel tertentu di kelas ini
    // tercatat lewat relasi pengampu() di bawah, bisa lebih dari satu.
    public function guru()
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    public function siswa()
    {
        return $this->hasMany(User::class, 'kelas_id');
    }

    public function pengampu()
    {
        return $this->hasMany(Pengampu::class);
    }

    public function materi()
    {
        return $this->hasManyThrough(Materi::class, Pengampu::class, 'kelas_id', 'pengampu_id');
    }

    public function tugas()
    {
        return $this->hasManyThrough(Tugas::class, Pengampu::class, 'kelas_id', 'pengampu_id');
    }

    public function kuis()
    {
        return $this->hasManyThrough(Kuis::class, Pengampu::class, 'kelas_id', 'pengampu_id');
    }
}