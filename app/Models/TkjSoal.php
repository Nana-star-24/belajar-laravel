<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TkjSoal extends Model
{
    protected $table = 'tkj_soal';

    protected $fillable = [
        'tkj_materi_id', 'pertanyaan', 'opsi', 'jawaban_benar',
        'penjelasan', 'urutan', 'dibuat_oleh',
    ];

    protected $casts = ['opsi' => 'array'];

    public function materi()
    {
        return $this->belongsTo(TkjMateri::class, 'tkj_materi_id');
    }

    public function pembuat()
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }

    // Soal bawaan (tanpa pembuat) boleh diperbaiki guru mana pun,
    // soal buatan guru hanya boleh diubah/dihapus pembuatnya.
    public function bisaDikelolaOleh(User $user): bool
    {
        return $this->dibuat_oleh === null || $this->dibuat_oleh === $user->id;
    }
}
