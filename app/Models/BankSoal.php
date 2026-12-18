<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BankSoal extends Model
{
    protected $table = 'bank_soal';

    protected $fillable = [
        'materi_id', 'guru_id', 'pertanyaan', 'tipe_soal',
        'opsi_jawaban', 'jawaban_benar', 'kunci_jawaban', 'kata_kunci', 'pembahasan',
    ];

    protected $casts = [
        'opsi_jawaban' => 'array',
        'kata_kunci' => 'array',
    ];

    public function materi()
    {
        return $this->belongsTo(Materi::class);
    }

    public function guru()
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    public function kuis()
    {
        return $this->belongsToMany(Kuis::class, 'kuis_soal', 'soal_id', 'kuis_id')
            ->withPivot('urutan', 'skor');
    }
}