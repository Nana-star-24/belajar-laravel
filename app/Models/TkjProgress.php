<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TkjProgress extends Model
{
    protected $table = 'tkj_progress';

    protected $fillable = ['user_id', 'tkj_materi_id', 'selesai', 'tanggal_selesai'];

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
        return $this->belongsTo(TkjMateri::class, 'tkj_materi_id');
    }
}
