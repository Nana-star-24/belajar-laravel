<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SimulasiTopologi extends Model
{
    protected $table = 'simulasi_topologi';

    protected $fillable = ['judul', 'deskripsi', 'tipe', 'target_konfigurasi', 'guru_id'];

    protected $casts = [
        'target_konfigurasi' => 'array',
    ];

    public function guru()
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    public function hasil()
    {
        return $this->hasMany(HasilSimulasi::class, 'simulasi_id');
    }
}
