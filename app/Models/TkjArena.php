<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TkjArena extends Model
{
    protected $table = 'tkj_arena';

    protected $fillable = ['user_id', 'game', 'level', 'skor', 'lulus', 'waktu_detik', 'detail'];

    protected $casts = ['lulus' => 'boolean', 'detail' => 'array'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
