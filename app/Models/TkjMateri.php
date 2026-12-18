<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TkjMateri extends Model
{
    protected $table = 'tkj_materi';

    protected $fillable = [
        'tkj_mapel_id', 'judul', 'ringkasan', 'konten', 'video_url',
        'urutan', 'status', 'dibuat_oleh',
    ];

    public function mapel()
    {
        return $this->belongsTo(TkjMapel::class, 'tkj_mapel_id');
    }

    public function pembuat()
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }

    public function progress()
    {
        return $this->hasMany(TkjProgress::class, 'tkj_materi_id');
    }

    public function soal()
    {
        return $this->hasMany(TkjSoal::class, 'tkj_materi_id');
    }

    public function latihan()
    {
        return $this->hasMany(TkjLatihan::class, 'tkj_materi_id');
    }

    public function scopePublish($query)
    {
        return $query->where('status', 'publish');
    }

    public function bisaDikelolaOleh(User $user): bool
    {
        return $this->dibuat_oleh === null || $this->dibuat_oleh === $user->id;
    }
}