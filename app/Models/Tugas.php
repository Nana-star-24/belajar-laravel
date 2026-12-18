<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tugas extends Model
{
    protected $table = 'tugas';

    protected $fillable = [
        'judul', 'deskripsi', 'kelas_id', 'guru_id',
        'pengampu_id', 'deadline', 'buka_paksa',
    ];

    protected $casts = [
        'deadline' => 'datetime',
        'buka_paksa' => 'boolean',
    ];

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

    public function submissions()
    {
        return $this->hasMany(TugasSubmission::class);
    }

    // Sudah lewat deadline DAN guru belum membuka kembali secara paksa
    public function sudahDitutup(): bool
    {
        return ! $this->buka_paksa && now()->greaterThan($this->deadline);
    }
}
