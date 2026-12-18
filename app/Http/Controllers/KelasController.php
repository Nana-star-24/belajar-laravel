<?php

namespace App\Http\Controllers;

use App\Models\DiskusiPesan;
use App\Models\Kelas;
use App\Models\Kuis;
use App\Models\Materi;
use App\Models\MataPelajaran;
use App\Models\Pengampu;
use App\Models\Tugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KelasController extends Controller
{
    // =========================================================
    // ==================== BAGIAN GURU ========================
    // =========================================================

    // Daftar kelas + mapel yang diampu guru ini (lewat tabel pengampu)
    // Daftar kelas yang diampu guru ini, bisa difilter per periode
    // (tahun ajaran + semester) lewat ?periode=2026-Ganjil
    public function index(Request $request)
    {
        $semua = Pengampu::with(['kelas', 'mapel'])
            ->where('guru_id', Auth::id())
            ->get()
            ->filter(fn ($p) => $p->kelas !== null);

        // Daftar periode tetap: 2026 Ganjil, 2026 Genap, ... sampai 2030
        // (tidak bergantung pada kelas yang sudah dibuat guru)
        $periodeList = Kelas::daftarPeriode();

        // Default: periode sekarang
        $now = Kelas::periodeSekarang();
        $nilaiSekarang = $now['tahun'] . '-' . $now['semester'];

        $default = $periodeList->contains('value', $nilaiSekarang)
            ? $nilaiSekarang
            : 'semua';

        $periodeDipilih = $request->query('periode', $default);

        $pengampu = $periodeDipilih === 'semua'
            ? $semua
            : $semua->filter(fn ($p) => ($p->kelas->tahun_ajaran . '-' . $p->kelas->semester) === $periodeDipilih);

        $pengampu = $pengampu->values();

        // Dipakai form Buat Kelas (modal) di halaman ini
        $mapelList = MataPelajaran::orderBy('nama_mapel')->get();

        return view('guru.kelas.index', compact('pengampu', 'periodeList', 'periodeDipilih', 'mapelList'));
    }

    // Halaman dalam kelas: semua perangkat & aktivitas satu pengampu (kelas + mapel)
    // dikelompokkan per tab: materi, rpp, modul-ajar, formatif, sumatif, forum
    public function show(Request $request, Pengampu $pengampu)
    {
        abort_unless($pengampu->guru_id === Auth::id(), 403);

        $pengampu->load(['kelas', 'mapel']);

        $tabValid = ['materi', 'rpp', 'modul-ajar', 'formatif', 'sumatif', 'forum'];
        $tab = in_array($request->query('tab'), $tabValid, true) ? $request->query('tab') : 'materi';

        $jumlah = [
            'materi' => Materi::where('pengampu_id', $pengampu->id)->count(),
            'rpp' => $pengampu->perangkatAjar()->where('jenis', 'rpp')->count(),
            'modul-ajar' => $pengampu->perangkatAjar()->where('jenis', 'modul_ajar')->count(),
            'formatif' => Kuis::where('pengampu_id', $pengampu->id)->where('jenis', 'formatif')->count(),
            'sumatif' => Kuis::where('pengampu_id', $pengampu->id)->where('jenis', 'sumatif')->count(),
            'forum' => DiskusiPesan::where('kelas_id', $pengampu->kelas_id)->whereNull('materi_id')->count(),
        ];

        $materi = $rpp = $kuis = $tugas = $pesanForum = $materiLama = collect();

        switch ($tab) {
            case 'materi':
                $materi = Materi::where('pengampu_id', $pengampu->id)
                    ->withCount('lampiran')
                    ->orderBy('urutan')
                    ->get();

                // Materi buatan guru ini sebelum ada fitur kelas (belum tertaut ke kelas manapun)
                $materiLama = Materi::where('guru_id', Auth::id())
                    ->whereNull('pengampu_id')
                    ->orderBy('urutan')
                    ->get();
                break;

            case 'rpp':
            case 'modul-ajar':
                $rpp = $pengampu->perangkatAjar()
                    ->where('jenis', $tab === 'rpp' ? 'rpp' : 'modul_ajar')
                    ->latest()
                    ->get();
                break;

            case 'formatif':
            case 'sumatif':
                $kuis = Kuis::where('pengampu_id', $pengampu->id)
                    ->where('jenis', $tab)
                    ->withCount(['soal', 'hasilKuis', 'pengumpulan'])
                    ->with('lampiran')
                    ->latest()
                    ->get();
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

        $jumlahSiswa = $pengampu->kelas->siswa()->count();

        return view('guru.kelas.show', compact(
            'pengampu', 'tab', 'jumlah', 'jumlahSiswa',
            'materi', 'materiLama', 'rpp', 'kuis', 'tugas', 'pesanForum'
        ));
    }

    // Form bikin kelas baru (rombel baru)
    // Form buat kelas sekarang berupa modal di halaman Kelola Kelas.
    // Alamat lama (dan link dari dashboard) diarahkan ke sana dengan modal terbuka.
    public function create()
    {
        return redirect()->route('guru.kelas.index', ['buat' => 1]);
    }

    // Simpan kelas baru. Guru yang bikin otomatis jadi pengampu
    // untuk satu mapel yang dia pilih di form ini.
    public function store(Request $request)
    {
        // Rapikan nama mapel yang diketik manual: buang spasi di awal/akhir dan spasi ganda
        $request->merge([
            'nama_mapel' => preg_replace('/\s+/u', ' ', trim((string) $request->input('nama_mapel'))),
        ]);

        $validated = $request->validate([
            'nama_kelas' => 'required|string|max:255',
            'kode_kelas' => 'required|string|max:20|unique:kelas,kode_kelas',
            'nama_mapel' => 'required|string|max:255',
            'tahun_ajaran' => 'required|integer|min:2000|max:2100',
            'semester' => 'required|in:Ganjil,Genap',
        ], [
            'nama_kelas.required' => 'Nama kelas wajib diisi.',
            'kode_kelas.required' => 'Kode kelas wajib diisi.',
            'kode_kelas.unique' => 'Kode kelas ini sudah dipakai kelas lain, coba kode yang berbeda.',
            'nama_mapel.required' => 'Isi mata pelajaran dulu.',
            'nama_mapel.max' => 'Nama mata pelajaran maksimal 255 karakter.',
        ]);

        // Pakai mapel yang sudah ada (tidak peduli besar-kecil huruf);
        // kalau belum ada, otomatis dibuat dari yang diketik.
        $mapel = MataPelajaran::whereRaw('LOWER(nama_mapel) = ?', [mb_strtolower($validated['nama_mapel'])])->first()
            ?? MataPelajaran::create(['nama_mapel' => $validated['nama_mapel']]);

        $kelas = Kelas::create([
            'nama_kelas' => $validated['nama_kelas'],
            'kode_kelas' => $validated['kode_kelas'],
            'guru_id' => Auth::id(),
            'tahun_ajaran' => $validated['tahun_ajaran'],
            'semester' => $validated['semester'],
        ]);

        Pengampu::create([
            'kelas_id' => $kelas->id,
            'guru_id' => Auth::id(),
            'mapel_id' => $mapel->id,
        ]);

        // Dibuat dari modal di dashboard: tetap di dashboard
        if ($request->input('_dari') === 'dashboard') {
            return redirect()->route('guru.dashboard')
                ->with('success', 'Kelas berhasil dibuat, kamu otomatis jadi pengampu mapel di kelas ini.');
        }

        // Buka periode kelas yang baru dibuat supaya langsung terlihat di daftar
        return redirect()
            ->route('guru.kelas.index', ['periode' => $validated['tahun_ajaran'] . '-' . $validated['semester']])
            ->with('success', 'Kelas berhasil dibuat, kamu otomatis jadi pengampu mapel di kelas ini.');
    }

    // Gabung ke kelas yang SUDAH ADA (dibuat guru lain): formnya berupa modal
    // di halaman Kelola Kelas, jadi alamat ini cukup membukanya (sama seperti create()).
    public function gabungForm()
    {
        return redirect()->route('guru.kelas.index', ['gabung' => 1]);
    }

    public function gabungStore(Request $request)
    {
        // Rapikan input: kode tanpa spasi pinggir, nama mapel tanpa spasi ganda
        $request->merge([
            'kode_kelas' => trim((string) $request->input('kode_kelas')),
            'nama_mapel' => preg_replace('/\s+/u', ' ', trim((string) $request->input('nama_mapel'))),
        ]);

        $validated = $request->validate([
            'kode_kelas' => 'required|string|max:20',
            'nama_mapel' => 'required|string|max:255',
        ], [
            'kode_kelas.required' => 'Masukkan kode kelas dulu.',
            'nama_mapel.required' => 'Isi mata pelajaran yang kamu ajar dulu.',
            'nama_mapel.max' => 'Nama mata pelajaran maksimal 255 karakter.',
        ]);

        // Kode kelas tidak peduli besar-kecil huruf (sama seperti saat siswa gabung)
        $kelas = Kelas::whereRaw('LOWER(kode_kelas) = ?', [mb_strtolower($validated['kode_kelas'])])->first();

        if (! $kelas) {
            return back()->withErrors([
                'kode_kelas' => 'Kode kelas tidak ditemukan. Cek lagi kode dari guru yang membuat kelas.',
            ])->withInput();
        }

        // Pakai mapel yang sudah ada; kalau belum ada, otomatis dibuat dari yang diketik
        $mapel = MataPelajaran::whereRaw('LOWER(nama_mapel) = ?', [mb_strtolower($validated['nama_mapel'])])->first()
            ?? MataPelajaran::create(['nama_mapel' => $validated['nama_mapel']]);

        $sudahAda = Pengampu::where('kelas_id', $kelas->id)
            ->where('guru_id', Auth::id())
            ->where('mapel_id', $mapel->id)
            ->exists();

        if ($sudahAda) {
            return back()->withErrors([
                'nama_mapel' => 'Kamu sudah jadi pengampu mapel ini di kelas tersebut.',
            ])->withInput();
        }

        Pengampu::create([
            'kelas_id' => $kelas->id,
            'guru_id' => Auth::id(),
            'mapel_id' => $mapel->id,
        ]);

        // Buka periode kelas yang baru digabung supaya langsung terlihat di daftar
        return redirect()
            ->route('guru.kelas.index', ['periode' => $kelas->tahun_ajaran . '-' . $kelas->semester])
            ->with('success', 'Berhasil gabung mengajar ' . $mapel->nama_mapel . ' di kelas ' . $kelas->nama_kelas . '.');
    }

    // =========================================================
    // ==================== BAGIAN SISWA =======================
    // =========================================================

    // Form join kelas, ditampilkan kalau siswa belum punya kelas_id
    public function siswaGabungForm()
    {
        return view('siswa.kelas.gabung');
    }

    public function siswaGabungStore(Request $request)
    {
        // Rapikan input: spasi di awal/akhir sering ikut tersalin
        $request->merge(['kode_kelas' => trim((string) $request->input('kode_kelas'))]);

        $validated = $request->validate([
            'kode_kelas' => 'required|string|max:20|exists:kelas,kode_kelas',
        ], [
            'kode_kelas.required' => 'Masukkan kode kelas dulu.',
            'kode_kelas.exists' => 'Kode kelas tidak ditemukan. Cek lagi kode dari gurumu.',
        ]);

        $kelas = Kelas::where('kode_kelas', $validated['kode_kelas'])->firstOrFail();

        if (Auth::user()->kelas_id === $kelas->id) {
            return redirect()->route('siswa.ruang-kelas.index')
                ->with('success', 'Kamu sudah tergabung di kelas ' . $kelas->nama_kelas . '.');
        }

        Auth::user()->update(['kelas_id' => $kelas->id]);

        return redirect()->route('siswa.ruang-kelas.index')
            ->with('success', 'Berhasil gabung ke kelas ' . $kelas->nama_kelas . '. Mata pelajarannya ada di Ruang Kelas.');
    }
}