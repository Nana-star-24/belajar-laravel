<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgendaAkademik extends Model
{
    protected $table = 'agenda_akademik';

    protected $fillable = [
        'guru_id', 'judul', 'jenis', 'tanggal_mulai', 'tanggal_selesai', 'catatan',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
    ];

    public function guru()
    {
        return $this->belongsTo(User::class, 'guru_id');
    }
}
