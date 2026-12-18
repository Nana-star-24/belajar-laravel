<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Materi extends Model
{
    protected $table = 'materi';

    protected $fillable = [
        'judul', 'kompetensi_dasar', 'konten', 'file_pdf',
        'video_url', 'urutan', 'status', 'guru_id', 'pengampu_id',
    ];

    public function guru()
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    public function pengampu()
    {
        return $this->belongsTo(Pengampu::class);
    }

    public function progress()
    {
        return $this->hasMany(ProgressMateri::class);
    }

    public function bankSoal()
    {
        return $this->hasMany(BankSoal::class);
    }

    public function lampiran()
    {
        return $this->hasMany(MateriLampiran::class);
    }

    public function diskusi()
    {
        return $this->hasMany(DiskusiPesan::class);
    }

    public function scopePublish($query)
    {
        return $query->where('status', 'publish');
    }
}
