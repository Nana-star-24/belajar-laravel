<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PerangkatAjar extends Model
{
    protected $table = 'perangkat_ajar';

    protected $fillable = [
        'pengampu_id', 'jenis', 'judul', 'deskripsi',
        'file_path', 'nama_asli', 'ukuran_bytes',
    ];

    public function pengampu()
    {
        return $this->belongsTo(Pengampu::class);
    }
}
