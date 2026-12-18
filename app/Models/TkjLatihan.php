<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TkjLatihan extends Model
{
    protected $table = 'tkj_latihan';

    protected $fillable = [
        'user_id', 'tkj_materi_id', 'skor', 'benar', 'total',
        'lulus', 'xp_didapat', 'jawaban',
    ];

    protected $casts = [
        'lulus' => 'boolean',
        'jawaban' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function materi()
    {
        return $this->belongsTo(TkjMateri::class, 'tkj_materi_id');
    }
}
