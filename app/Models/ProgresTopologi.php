<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgresTopologi extends Model
{
    protected $table = 'progres_topologi';

    protected $fillable = [
        'user_id', 'jumlah_dibuka',
        'total_ping', 'ping_berhasil', 'ping_gagal',
        'ping_satu_jaringan_ok', 'ping_lewat_router_ok',
        'pc_maks', 'switch_maks', 'router_maks', 'koneksi_maks',
        'kesalahan', 'pertama_dibuka', 'terakhir_aktif',
    ];

    protected $casts = [
        'kesalahan' => 'array',
        'pertama_dibuka' => 'datetime',
        'terakhir_aktif' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Tiga tahap pencapaian (true = sudah tercapai)
    public function tahap(): array
    {
        return [
            'topologi' => $this->koneksi_maks > 0,
            'satu_jaringan' => $this->ping_satu_jaringan_ok > 0,
            'lewat_router' => $this->ping_lewat_router_ok > 0,
        ];
    }

    public function jumlahTahap(): int
    {
        return count(array_filter($this->tahap()));
    }
}
