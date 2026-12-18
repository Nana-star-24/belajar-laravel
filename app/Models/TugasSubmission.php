<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TugasSubmission extends Model
{
    protected $table = 'tugas_submission';

    protected $fillable = [
        'tugas_id', 'user_id', 'jawaban_teks', 'jawaban_link',
        'waktu_kumpul', 'nilai', 'komentar_guru',
    ];

    protected $casts = [
        'waktu_kumpul' => 'datetime',
    ];

    public function tugas()
    {
        return $this->belongsTo(Tugas::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
