<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KuisPengumpulan extends Model
{
    protected $table = 'kuis_pengumpulan';

    protected $fillable = [
        'kuis_id', 'user_id', 'waktu_kumpul', 'nilai', 'komentar_guru', 'dinilai_at',
    ];

    protected $casts = [
        'waktu_kumpul' => 'datetime',
        'dinilai_at' => 'datetime',
        'nilai' => 'decimal:2',
    ];

    public function kuis()
    {
        return $this->belongsTo(Kuis::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function files()
    {
        return $this->hasMany(KuisPengumpulanFile::class, 'pengumpulan_id');
    }

    public function sudahDinilai(): bool
    {
        return $this->nilai !== null;
    }

    /** Nilai tanpa nol di belakang koma: 85.00 -> "85", 82.50 -> "82,5". */
    public function nilaiTampil(): ?string
    {
        if ($this->nilai === null) {
            return null;
        }

        return str_replace('.', ',', rtrim(rtrim(number_format((float) $this->nilai, 2, '.', ''), '0'), '.'));
    }
}
