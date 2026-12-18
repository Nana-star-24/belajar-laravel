<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgressMateri extends Model
{
    protected $table = 'progress_materi';

    protected $fillable = ['user_id', 'materi_id', 'selesai', 'tanggal_selesai'];

    protected $casts = [
        'selesai' => 'boolean',
        'tanggal_selesai' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function materi()
    {
        return $this->belongsTo(Materi::class);
    }
}
