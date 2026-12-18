<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HasilPerakitanPc extends Model
{
    protected $table = 'hasil_perakitan_pc';

    protected $fillable = ['user_id', 'skenario', 'percobaan_ke', 'waktu_detik', 'jumlah_kesalahan', 'berhasil', 'detail'];

    protected $casts = ['detail' => 'array', 'berhasil' => 'boolean'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
