<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'kelas_id', 'avatar', 'notif_tugas_baru', 'notif_tugas_dikumpulkan', 'notif_materi_baru'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    // Kelas yang diampu, kalau user ini guru
    public function kelasDiampu()
    {
        return $this->hasMany(Kelas::class, 'guru_id');
    }

    // Semua record pengampu milik guru ini (kelas yang dia bikin ATAU yang dia gabung mengajar)
    public function pengampu()
    {
        return $this->hasMany(Pengampu::class, 'guru_id');
    }

    public function progressMateri()
    {
        return $this->hasMany(ProgressMateri::class);
    }

    public function hasilKuis()
    {
        return $this->hasMany(HasilKuis::class);
    }

    public function hasilSimulasi()
    {
        return $this->hasMany(HasilSimulasi::class);
    }

    public function notifikasi()
    {
        return $this->hasMany(Notifikasi::class);
    }

    public function isGuru(): bool
    {
        return $this->role === 'guru';
    }

    public function isSiswa(): bool
    {
        return $this->role === 'siswa';
    }

    public function avatarUrl(): ?string
    {
        return $this->avatar ? asset('storage/' . $this->avatar) : null;
    }
}