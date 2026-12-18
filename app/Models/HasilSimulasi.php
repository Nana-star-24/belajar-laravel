<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HasilSimulasi extends Model
{
    protected $table = 'hasil_simulasi';

    protected $fillable = [
        'user_id', 'simulasi_id', 'data_topologi', 'waktu_pengerjaan_detik',
        'jumlah_percobaan', 'berhasil', 'feedback_guru',
    ];

    protected $casts = [
        'data_topologi' => 'array',
        'berhasil' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function simulasi()
    {
        return $this->belongsTo(SimulasiTopologi::class, 'simulasi_id');
    }
}
