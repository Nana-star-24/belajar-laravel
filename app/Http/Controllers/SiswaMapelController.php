<?php

namespace App\Http\Controllers;

use App\Models\DiskusiPesan;
use App\Models\HasilKuis;
use App\Models\Kelas;
use App\Models\Kuis;
use App\Models\Materi;
use App\Models\PerangkatAjar;
use App\Models\Pengampu;
use App\Models\Unduhan;
use App\Services\MapelSiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

/**
 * Ruang Kelas siswa: daftar mata pelajaran di kelasnya (index)
 * dan isi satu mata pelajaran (show).
 */
class SiswaMapelController extends Controller
{
    // Halaman Ruang Kelas: kelas siswa + mata pelajaran di dalamnya.
    // Bisa difilter per periode (tahun ajaran + semester) lewat ?periode=2026-Ganjil,
    // sama seperti halaman Kelola Kelas milik guru.
    public function index(Request $request)
    {
        $user = Auth::user();
        $kelas = $user->kelas;

        // Daftar periode tetap: 2026 Ganjil, 2026 Genap, ... sampai 2030
        $periodeList = Kelas::daftarPeriode();

        // Periode kelas siswa sendiri; jadi pilihan awal kalau ada di daftar,
        // kalau tidak (misal kelas lama) tampilkan semua periode
        $periodeKelas = $kelas ? ($kelas->tahun_ajaran . '-' . $kelas->semester) : null;
        $default = $periodeKelas && $periodeList->contains('value', $periodeKelas)
            ? $periodeKelas
            : 'semua';

        $periodeDipilih = (string) $request->query('periode', $default);

        if ($periodeDipilih !== 'semua' && ! $periodeList->contains('value', $periodeDipilih)) {
            $periodeDipilih = $default;
        }

        $periodeLabel = $periodeList->firstWhere('value', $periodeDipilih)['label'] ?? null;

        // Kelas hanya ditampilkan kalau periodenya cocok dengan filter
        $kelasCocok = $kelas && ($periodeDipilih === 'semua' || $periodeKelas === $periodeDipilih);

        [$daftarMapel, $ringkasanMapel] = $kelasCocok
            ? app(MapelSiswa::class)->untuk($user)
            : [collect(), collect()];

        return view('siswa.mapel.index', compact(
            'kelas', 'kelasCocok', 'daftarMapel', 'ringkasanMapel',
            'periodeList', 'periodeDipilih', 'periodeLabel'
        ));
    }

    // Halaman dalam satu mata pelajaran:
    // materi, RPP, modul ajar, asesmen formatif/sumatif, forum
    public function show(Request $request, Pengampu $pengampu)
    {
        $user = Auth::user();

        // Siswa hanya boleh membuka mata pelajaran di kelasnya sendiri
        abort_unless($user->kelas_id && $pengampu->kelas_id === $user->kelas_id, 403);

        $pengampu->load(['kelas', 'mapel', 'guru']);

        $tabValid = ['materi', 'rpp', 'modul-ajar', 'formatif', 'sumatif', 'forum'];
        $tab = in_array($request->query('tab'), $tabValid, true) ? $request->query('tab') : 'materi';

        $jumlah = [
            'materi' => Materi::publish()->where('pengampu_id', $pengampu->id)->count(),
            'rpp' => $pengampu->perangkatAjar()->where('jenis', 'rpp')->count(),
            'modul-ajar' => $pengampu->perangkatAjar()->where('jenis', 'modul_ajar')->count(),
            'formatif' => Kuis::where('pengampu_id', $pengampu->id)->where('jenis', 'formatif')->count(),
            'sumatif' => Kuis::where('pengampu_id', $pengampu->id)->where('jenis', 'sumatif')->count(),
            'forum' => DiskusiPesan::where('kelas_id', $pengampu->kelas_id)->whereNull('materi_id')->count(),
        ];

        $materi = $perangkat = $kuis = $pesanForum = collect();

        switch ($tab) {
            case 'materi':
                $materi = Materi::publish()
                    ->where('pengampu_id', $pengampu->id)
                    ->withCount('lampiran')
                    ->with(['progress' => fn ($q) => $q->where('user_id', $user->id)])
                    ->orderBy('urutan')
                    ->get();
                break;

            case 'rpp':
            case 'modul-ajar':
                $perangkat = $pengampu->perangkatAjar()
                    ->where('jenis', $tab === 'rpp' ? 'rpp' : 'modul_ajar')
                    ->latest()
                    ->get();
                break;

            case 'formatif':
            case 'sumatif':
                $kuis = Kuis::where('pengampu_id', $pengampu->id)
                    ->where('jenis', $tab)
                    ->withCount('soal')
                    ->with([
                        'lampiran',
                        'pengumpulan' => fn ($q) => $q->where('user_id', $user->id)->with('files'),
                    ])
                    ->latest()
                    ->get()
                    ->each(function ($k) use ($user) {
                        $k->hasil_saya = HasilKuis::where('kuis_id', $k->id)
                            ->where('user_id', $user->id)
                            ->first();
                    });
                break;

            case 'forum':
                $pesanForum = DiskusiPesan::with('user')
                    ->where('kelas_id', $pengampu->kelas_id)
                    ->whereNull('materi_id')
                    ->latest()
                    ->take(8)
                    ->get()
                    ->reverse()
                    ->values();
                break;
        }

        return view('siswa.mapel.show', compact(
            'pengampu', 'tab', 'jumlah', 'materi', 'perangkat', 'kuis', 'pesanForum'
        ));
    }

    // Buka RPP / modul ajar langsung di browser (PDF/teks)
    public function perangkatLihat(PerangkatAjar $perangkat)
    {
        $this->pastikanDiKelasSaya($perangkat);

        return Storage::disk('public')->response($perangkat->file_path, $perangkat->nama_asli, [], 'inline');
    }

    // Unduh RPP / modul ajar -> dicatat ke riwayat Unduhan siswa (membuka lewat perangkatLihat tidak dicatat)
    public function perangkatUnduh(PerangkatAjar $perangkat)
    {
        $this->pastikanDiKelasSaya($perangkat);

        $unduhan = Unduhan::where('user_id', Auth::id())
            ->where('perangkat_ajar_id', $perangkat->id)
            ->first();

        if ($unduhan) {
            // Sudah pernah diunduh -> tambah hitungan & naik ke paling atas
            $unduhan->increment('jumlah_unduh');
        } else {
            Unduhan::create([
                'user_id' => Auth::id(),
                'perangkat_ajar_id' => $perangkat->id,
                'nama_file' => $perangkat->nama_asli,
                'ekstensi' => strtolower(pathinfo($perangkat->nama_asli ?? '', PATHINFO_EXTENSION)),
                'ukuran_bytes' => $perangkat->ukuran_bytes,
            ]);
        }

        return Storage::disk('public')->download($perangkat->file_path, $perangkat->nama_asli);
    }

    // Dokumen hanya boleh dibuka siswa yang kelasnya sama dengan kelas dokumen
    private function pastikanDiKelasSaya(PerangkatAjar $perangkat): void
    {
        $kelasId = Auth::user()->kelas_id;

        abort_unless($kelasId && $perangkat->pengampu && $perangkat->pengampu->kelas_id === $kelasId, 403);
        abort_unless($perangkat->file_path && Storage::disk('public')->exists($perangkat->file_path), 404);
    }
}