<?php

namespace Database\Seeders;

use App\Models\TkjMapel;
use App\Models\TkjMateri;
use Illuminate\Database\Seeder;

/**
 * Memasang isi materi yang lebih lengkap (penjelasan panjang, tabel, gambar) untuk Jalur Belajar TKJ.
 *
 * Isi tiap materi ada di database/seeders/tkj_isi/<kelas>/*.php. Seeder ini hanya mengubah
 * ringkasan, isi, dan (bila ada) link video materi yang SUDAH ada, dicocokkan lewat nama mata pelajaran
 * dan judul materi. Soal latihan tidak disentuh sama sekali.
 *
 * PERHATIAN: isi materi yang sama judulnya akan DITIMPA. Kalau guru pernah mengedit materi lewat
 * menu Kurikulum TKJ, hasil editan itu akan diganti isi dari file ini.
 *
 * Jalankan setelah TkjKurikulumSeeder:
 *   php artisan db:seed --class=TkjIsiLengkapSeeder
 */
class TkjIsiLengkapSeeder extends Seeder
{
    public function run(): void
    {
        $berkas = glob(__DIR__ . '/tkj_isi/*/*.php') ?: [];
        sort($berkas);

        $diperbarui = 0;

        foreach ($berkas as $path) {
            $data = require $path;

            $mapel = TkjMapel::where('nama', $data['mapel'])->first();
            $materi = $mapel
                ? TkjMateri::where('tkj_mapel_id', $mapel->id)->where('judul', $data['judul'])->first()
                : null;

            if (! $materi) {
                $this->command?->warn('Dilewati (materi belum ada, jalankan TkjKurikulumSeeder dulu): ' . $data['judul']);
                continue;
            }

            $materi->update(array_filter([
                'ringkasan' => $data['ringkasan'] ?? null,
                'konten' => $data['konten'],
                'video_url' => $data['video'] ?? null,
            ], fn ($v) => $v !== null));

            $diperbarui++;
        }

        $this->command?->info("Isi materi diperbarui: {$diperbarui} dari " . count($berkas) . ' file.');
    }
}
