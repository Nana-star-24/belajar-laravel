<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TkjLencana extends Model
{
    protected $table = 'tkj_lencana';

    protected $fillable = ['user_id', 'kode', 'diraih_pada'];

    protected $casts = ['diraih_pada' => 'datetime'];
}
