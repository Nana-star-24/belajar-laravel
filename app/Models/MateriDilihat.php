<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MateriDilihat extends Model
{
    protected $table = 'materi_dilihat';

    protected $fillable = ['user_id', 'materi_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function materi()
    {
        return $this->belongsTo(Materi::class);
    }
}
