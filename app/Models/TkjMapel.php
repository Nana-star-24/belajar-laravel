<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TkjMapel extends Model
{
    protected $table = 'tkj_mapel';

    protected $fillable = ['tingkat', 'nama', 'deskripsi', 'urutan', 'dibuat_oleh'];

    // Tingkat kelas => label romawi
    public const TINGKAT = [10 => 'X', 11 => 'XI', 12 => 'XII'];

    // Palet warna per mata pelajaran supaya halaman belajar tidak monoton.
    // [utama, gelap, lembut, aksen]
    public const PALET = [
        ['#2563EB', '#1E3A8A', '#EFF6FF', '#BFDBFE'],   // biru
        ['#059669', '#064E3B', '#ECFDF5', '#A7F3D0'],   // hijau
        ['#7C3AED', '#4C1D95', '#F5F3FF', '#DDD6FE'],   // ungu
        ['#EA580C', '#7C2D12', '#FFF7ED', '#FED7AA'],   // oranye
        ['#DB2777', '#831843', '#FDF2F8', '#FBCFE8'],   // pink
        ['#0D9488', '#134E4A', '#F0FDFA', '#99F6E4'],   // teal
        ['#DC2626', '#7F1D1D', '#FEF2F2', '#FECACA'],   // merah
        ['#D97706', '#78350F', '#FFFBEB', '#FDE68A'],   // amber
        ['#4F46E5', '#312E81', '#EEF2FF', '#C7D2FE'],   // indigo
        ['#0891B2', '#164E63', '#ECFEFF', '#A5F3FC'],   // cyan
    ];

    /**
     * Warna mata pelajaran ini. 'css' siap ditempel ke atribut style
     * (variabel --m-primary, --m-dark, --m-soft, --m-accent).
     */
    public function tema(): array
    {
        [$utama, $gelap, $lembut, $aksen] = self::PALET[$this->id % count(self::PALET)];

        return [
            'utama'  => $utama,
            'gelap'  => $gelap,
            'lembut' => $lembut,
            'aksen'  => $aksen,
            'css'    => "--m-primary: {$utama}; --m-dark: {$gelap}; --m-soft: {$lembut}; --m-accent: {$aksen};",
            'ikon'   => $this->ikon(),
        ];
    }

    // Emoji penanda topik, dipilih dari kata di nama mata pelajaran.
    public function ikon(): string
    {
        $nama = mb_strtolower($this->nama);

        foreach ([
            'keamanan'      => '🔐',
            'pemrograman'   => '👨‍💻',
            'kewirausahaan' => '💡',
            'wan'           => '🛰️',
            'layanan'       => '☎️',
            'administrasi'  => '🛠️',
            'sistem'        => '⚙️',
            'komputer'      => '💻',
            'jaringan'      => '🌐',
        ] as $kata => $emoji) {
            if (str_contains($nama, $kata)) {
                return $emoji;
            }
        }

        return '📘';
    }

    public function materi()
    {
        return $this->hasMany(TkjMateri::class, 'tkj_mapel_id');
    }

    public function pembuat()
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }

    public function labelTingkat(): string
    {
        return self::TINGKAT[$this->tingkat] ?? (string) $this->tingkat;
    }

    // Isi bawaan (dibuat_oleh kosong) boleh diperbaiki guru mana pun;
    // isi buatan guru hanya boleh diubah/dihapus pembuatnya.
    public function bisaDikelolaOleh(User $user): bool
    {
        return $this->dibuat_oleh === null || $this->dibuat_oleh === $user->id;
    }
}