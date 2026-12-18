<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JawabanSiswa extends Model
{
    protected $table = 'jawaban_siswa';

    protected $fillable = [
        'hasil_kuis_id', 'soal_id', 'jawaban', 'is_correct',
        'skor_didapat', 'skor_maks', 'keterangan',
    ];

    protected $casts = [
        'is_correct' => 'boolean',
        'skor_didapat' => 'float',
        'skor_maks' => 'float',
    ];

    public function hasilKuis()
    {
        return $this->belongsTo(HasilKuis::class);
    }

    public function soal()
    {
        return $this->belongsTo(BankSoal::class, 'soal_id');
    }

    /**
     * benar | sebagian | salah.
     * Data lama (sebelum ada skor) tidak punya skor_maks, jadi pakai is_correct.
     */
    public function getStatusAttribute(): string
    {
        if ((float) $this->skor_maks <= 0) {
            return $this->is_correct ? 'benar' : 'salah';
        }

        if ($this->skor_didapat >= $this->skor_maks) {
            return 'benar';
        }

        return $this->skor_didapat > 0 ? 'sebagian' : 'salah';
    }
}