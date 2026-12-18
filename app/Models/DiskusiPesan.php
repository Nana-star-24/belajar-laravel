<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DiskusiPesan extends Model
{
    protected $table = 'diskusi_pesan';

    protected $fillable = ['kelas_id', 'materi_id', 'user_id', 'pesan'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    public function materi()
    {
        return $this->belongsTo(Materi::class);
    }
}
