<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KuisLampiran extends Model
{
    protected $table = 'kuis_lampiran';

    protected $fillable = ['kuis_id', 'path', 'nama_asli', 'ekstensi', 'ukuran_bytes'];

    public function kuis()
    {
        return $this->belongsTo(Kuis::class);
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

    // Emoji ikon sesuai jenis file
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

    // File yang bisa langsung dibuka di tab baru oleh browser (tanpa diunduh)
    public function bisaDibuka(): bool
    {
        return in_array(strtolower($this->ekstensi ?? ''), ['pdf', 'jpg', 'jpeg', 'png', 'gif', 'txt', 'mp4'], true);
    }
}
