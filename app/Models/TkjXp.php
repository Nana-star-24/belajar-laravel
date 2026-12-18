<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TkjXp extends Model
{
    protected $table = 'tkj_xp';

    protected $fillable = ['user_id', 'jumlah', 'sumber', 'sumber_id', 'keterangan'];
}
