<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notifikasi extends Model
{
    protected $table = 'notifikasi';

    protected $fillable = ['user_id', 'judul', 'pesan', 'tipe', 'url', 'dibaca_at'];

    protected function casts(): array
    {
        return [
            'dibaca_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeBelumDibaca($query)
    {
        return $query->whereNull('dibaca_at');
    }

    public function sudahDibaca(): bool
    {
        return ! is_null($this->dibaca_at);
    }

    // Cara singkat kirim notifikasi ke 1 user:
    // Notifikasi::kirim($userId, 'Tugas baru', 'Ada tugas baru di kelasmu.', route('siswa.tugas.index'), 'tugas');
    public static function kirim(int $userId, string $judul, ?string $pesan = null, ?string $url = null, ?string $tipe = null): self
    {
        return static::create([
            'user_id' => $userId,
            'judul' => $judul,
            'pesan' => $pesan,
            'url' => $url,
            'tipe' => $tipe,
        ]);
    }

    // Kirim ke banyak user sekaligus, misal semua siswa 1 kelas
    public static function kirimKeBanyak(iterable $userIds, string $judul, ?string $pesan = null, ?string $url = null, ?string $tipe = null): void
    {
        foreach ($userIds as $userId) {
            static::kirim($userId, $judul, $pesan, $url, $tipe);
        }
    }
}