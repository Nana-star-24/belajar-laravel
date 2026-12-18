<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HasilCrimping extends Model
{
    protected $table = 'hasil_crimping';

    protected $fillable = ['user_id', 'jenis', 'percobaan_ke', 'waktu_detik', 'jumlah_kesalahan', 'berhasil', 'detail'];

    protected $casts = ['detail' => 'array', 'berhasil' => 'boolean'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
