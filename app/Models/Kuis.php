<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kuis extends Model
{
    protected $table = 'kuis';

    // Bentuk asesmen: guru menyusun soal, atau hanya mengirim file
    public const BENTUK_SOAL = 'soal';
    public const BENTUK_FILE = 'file';

    protected $fillable = [
        'judul', 'jenis', 'bentuk', 'kelas_id', 'guru_id', 'pengampu_id', 'durasi_menit',
        'waktu_mulai', 'waktu_selesai',
    ];

    protected $casts = [
        'waktu_mulai' => 'datetime',
        'waktu_selesai' => 'datetime',
    ];

    /**
     * Halaman tujuan "kembali" untuk siswa: tab asesmen (formatif/sumatif) di mata pelajaran
     * tempat kuis ini berada. Kalau kuis belum punya mata pelajaran, jatuh ke daftar kuis biasa.
     */
    public function urlDaftarAsesmen(): string
    {
        if ($this->pengampu_id && in_array($this->jenis, ['formatif', 'sumatif'], true)) {
            return route('siswa.mapel.show', ['pengampu' => $this->pengampu_id, 'tab' => $this->jenis]);
        }

        return route('siswa.kuis.index');
    }

    /** Asesmen berbentuk file saja: tidak ada soal, durasi, maupun nilai. */
    public function isFile(): bool
    {
        return $this->bentuk === self::BENTUK_FILE;
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    public function guru()
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    public function pengampu()
    {
        return $this->belongsTo(Pengampu::class);
    }

    public function soal()
    {
        return $this->belongsToMany(BankSoal::class, 'kuis_soal', 'kuis_id', 'soal_id')
            ->withPivot('urutan', 'skor')
            ->orderBy('kuis_soal.urutan');
    }

    public function hasilKuis()
    {
        return $this->hasMany(HasilKuis::class);
    }

    public function lampiran()
    {
        return $this->hasMany(KuisLampiran::class);
    }

    /** Jawaban siswa (file) untuk asesmen berbentuk file. */
    public function pengumpulan()
    {
        return $this->hasMany(KuisPengumpulan::class);
    }
}