<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SimulasiAi extends Model
{
    protected $table = 'simulasi_ai';

    protected $fillable = [
        'guru_id', 'pengampu_id', 'materi_id', 'judul',
        'prompt', 'materi_teks', 'html', 'riwayat', 'status',
    ];

    protected $casts = [
        'riwayat' => 'array',
    ];

    public function guru()
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    public function pengampu()
    {
        return $this->belongsTo(Pengampu::class);
    }

    public function materi()
    {
        return $this->belongsTo(Materi::class);
    }

    public function scopePublish($query)
    {
        return $query->where('status', 'publish');
    }
}
