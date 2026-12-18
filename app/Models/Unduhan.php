<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Unduhan extends Model
{
    protected $table = 'unduhan';

    protected $fillable = [
        'user_id', 'materi_lampiran_id', 'materi_id', 'kuis_lampiran_id', 'kuis_id', 'kuis_pengumpulan_file_id', 'perangkat_ajar_id',
        'nama_file', 'ekstensi', 'ukuran_bytes', 'jumlah_unduh',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function lampiran()
    {
        return $this->belongsTo(MateriLampiran::class, 'materi_lampiran_id');
    }

    public function materi()
    {
        return $this->belongsTo(Materi::class);
    }

    public function kuisLampiran()
    {
        return $this->belongsTo(KuisLampiran::class, 'kuis_lampiran_id');
    }

    public function kuis()
    {
        return $this->belongsTo(Kuis::class, 'kuis_id');
    }

    // RPP / Modul Ajar yang diunduh
    public function perangkat()
    {
        return $this->belongsTo(PerangkatAjar::class, 'perangkat_ajar_id');
    }

    // File jawaban milik siswa sendiri (asesmen berbentuk file)
    public function jawabanFile()
    {
        return $this->belongsTo(KuisPengumpulanFile::class, 'kuis_pengumpulan_file_id');
    }

    // Format ukuran file jadi mudah dibaca, misal "2.3 MB"
    public function ukuranFormatted(): string
    {
        $bytes = $this->ukuran_bytes ?? 0;

        if ($bytes >= 1048576) {
            return round($bytes / 1048576, 1) . ' MB';
        }

        if ($bytes >= 1024) {
            return round($bytes / 1024, 1) . ' KB';
        }

        return $bytes . ' B';
    }

    // Emoji ikon sesuai jenis file, biar gampang dikenali sekilas
    public function ikon(): string
    {
        return match (strtolower($this->ekstensi ?? '')) {
            'pdf' => '📕',
            'doc', 'docx' => '📘',
            'ppt', 'pptx' => '📙',
            'xls', 'xlsx' => '📗',
            'jpg', 'jpeg', 'png', 'gif', 'webp' => '🖼️',
            'mp4', 'mov', 'avi' => '🎞️',
            'zip', 'rar' => '🗜️',
            default => '📎',
        };
    }
}