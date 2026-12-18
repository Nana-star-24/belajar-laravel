<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgresPerakitanPc extends Model
{
    protected $table = 'progres_perakitan_pc';

    protected $fillable = [
        'user_id', 'jumlah_dibuka',
        'total_cek', 'cek_berhasil', 'cek_gagal',
        'percobaan_pertama_benar', 'waktu_tercepat',
        'kesalahan', 'pertama_dibuka', 'terakhir_aktif',
    ];

    protected $casts = [
        'kesalahan' => 'array',
        'pertama_dibuka' => 'datetime',
        'terakhir_aktif' => 'datetime',
    ];

    // Nama tiga tahap pencapaian
    public const LABEL_TAHAP = [
        'mencoba' => 'Mencoba merakit',
        'benar' => 'Rakitan benar',
        'konsisten' => 'Benar 3 kali',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Tiga tahap pencapaian (true = sudah tercapai)
    public function tahap(): array
    {
        return [
            'mencoba' => $this->total_cek > 0,
            'benar' => $this->cek_berhasil > 0,
            'konsisten' => $this->cek_berhasil >= 3,
        ];
    }

    public function jumlahTahap(): int
    {
        return count(array_filter($this->tahap()));
    }
}
