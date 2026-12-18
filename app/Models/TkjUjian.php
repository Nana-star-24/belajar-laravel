<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TkjUjian extends Model
{
    protected $table = 'tkj_ujian';

    protected $fillable = [
        'user_id', 'tingkat', 'skor', 'benar', 'total',
        'lulus', 'xp_didapat', 'soal_ids', 'jawaban',
    ];

    protected $casts = [
        'lulus' => 'boolean',
        'soal_ids' => 'array',
        'jawaban' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
