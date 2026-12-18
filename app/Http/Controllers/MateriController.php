<?php

namespace App\Http\Controllers;

use App\Models\DiskusiPesan;
use App\Models\Materi;
use App\Models\MateriDilihat;
use App\Models\MateriLampiran;
use App\Models\Notifikasi;
use App\Models\Pengampu;
use App\Models\ProgressMateri;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MateriController extends Controller
{
    // Tipe file yang diizinkan diupload guru
    const TIPE_FILE_DIIZINKAN = 'pdf,doc,docx,ppt,pptx,xls,xlsx,txt,jpg,jpeg,png,gif,zip,rar,mp4,mov';

    // =========================================================
    // ==================== BAGIAN SISWA =======================
    // =========================================================

    // Daftar materi sekarang ada di dalam masing-masing mata pelajaran (Ruang Kelas siswa)
    public function index()
    {
        return redirect()->route('siswa.ruang-kelas.index');
    }

    public function show(Materi $materi)
    {
        $user = Auth::user();

        // progress dibatasi ke siswa yang sedang login, supaya status "selesai"
        // tidak ikut menyala karena siswa lain
        $materi->load([
            'lampiran',
            'pengampu.mapel',
            'pengampu.guru',
            'progress' => fn ($q) => $q->where('user_id', $user->id),
        ]);

        // Catat bahwa siswa ini benar-benar sudah membuka materi (dihitung sekali per siswa)
        if (Auth::user()->role === 'siswa') {
            MateriDilihat::firstOrCreate([
                'user_id' => Auth::id(),
                'materi_id' => $materi->id,
            ]);
        }

        $kelas = Auth::user()->kelas; // null kalau siswa belum tergabung ke kelas manapun

        $pesanMateri = $kelas
            ? DiskusiPesan::with('user')
                ->where('kelas_id', $kelas->id)
                ->where('materi_id', $materi->id)
                ->orderBy('created_at')
                ->get()
            : collect();

        // Posisi materi di dalam mata pelajarannya + materi sebelumnya/berikutnya
        $sebelumnya = $berikutnya = $posisi = null;
        $totalMateri = $selesaiMapel = 0;
        $jalur = collect();

        if ($materi->pengampu_id) {
            $urutan = Materi::publish()
                ->where('pengampu_id', $materi->pengampu_id)
                ->orderBy('urutan')
                ->orderBy('id')
                ->get(['id', 'judul']);

            $totalMateri = $urutan->count();
            $idx = $urutan->search(fn ($m) => $m->id === $materi->id);

            if ($idx !== false) {
                $posisi = $idx + 1;
                $sebelumnya = $idx > 0 ? $urutan[$idx - 1] : null;
                $berikutnya = $urutan[$idx + 1] ?? null;
            }

            $idSelesai = ProgressMateri::where('user_id', $user->id)
                ->where('selesai', true)
                ->whereIn('materi_id', $urutan->pluck('id'))
                ->pluck('materi_id');

            $selesaiMapel = $idSelesai->count();

            // Jalur materi: satu entri per materi (dipakai untuk bilah langkah di hero)
            $jalur = $urutan->map(fn ($m) => [
                'id'      => $m->id,
                'judul'   => $m->judul,
                'selesai' => $idSelesai->contains($m->id),
                'aktif'   => $m->id === $materi->id,
            ]);
        }

        return view('siswa.materi.show', compact(
            'materi', 'kelas', 'pesanMateri',
            'sebelumnya', 'berikutnya', 'posisi', 'totalMateri', 'selesaiMapel', 'jalur'
        ));
    }

    public function tandaiSelesai(Materi $materi)
    {
        ProgressMateri::updateOrCreate(
            ['user_id' => Auth::id(), 'materi_id' => $materi->id],
            ['selesai' => true, 'tanggal_selesai' => now()]
        );

        // Info progres mata pelajaran, tampil sebagai label kecil di card notifikasi
        $pesan = 'Materi ditandai selesai.';

        if ($materi->pengampu_id) {
            $idMateri = Materi::publish()->where('pengampu_id', $materi->pengampu_id)->pluck('id');
            $selesai = ProgressMateri::where('user_id', Auth::id())
                ->where('selesai', true)
                ->whereIn('materi_id', $idMateri)
                ->count();

            if ($idMateri->isNotEmpty()) {
                $pesan .= ' ' . $selesai . ' dari ' . $idMateri->count() . ' materi selesai.';
            }
        }

        return back()->with('success', $pesan);
    }

    // =========================================================
    // ==================== BAGIAN GURU ========================
    // =========================================================

    public function guruIndex()
    {
        $materi = Materi::where('guru_id', Auth::id())->withCount('lampiran')->orderBy('urutan')->get();

        return view('guru.materi.index', compact('materi'));
    }

    public function create(Request $request)
    {
        // Datang dari dalam kelas: ?pengampu=ID supaya materi langsung tertaut ke kelas itu
        $pengampu = $this->pengampuGuru($request->query('pengampu'));

        return view('guru.materi.create', compact('pengampu'));
    }

    public function edit(Materi $materi)
    {
        $materi->load('lampiran');

        return view('guru.materi.edit', compact('materi'));
    }

    // Halaman "Lihat" untuk guru: preview materi seperti yang dilihat siswa,
    // plus ruang diskusi materi ini supaya guru bisa membalas pertanyaan siswa.
    // Kelas diambil dari materi itu sendiri (materi selalu milik satu kelas),
    // jadi tidak ada pilihan kelas lagi.
    public function guruShow(Materi $materi)
    {
        $materi->load(['lampiran', 'pengampu.kelas', 'pengampu.mapel']);

        // Hanya guru pemilik materi / pengampu kelasnya yang boleh membuka
        abort_unless(
            $materi->guru_id === Auth::id()
                || ($materi->pengampu && $materi->pengampu->guru_id === Auth::id()),
            403
        );

        $kelas = $materi->pengampu?->kelas;

        $pesanMateri = $kelas
            ? DiskusiPesan::with('user')
                ->where('kelas_id', $kelas->id)
                ->where('materi_id', $materi->id)
                ->orderBy('created_at')
                ->get()
            : collect();

        $jumlahSiswa = $kelas ? $kelas->siswa()->count() : 0;

        // Jumlah siswa di kelas ini yang benar-benar sudah membuka materi
        $jumlahDilihat = $kelas
            ? MateriDilihat::where('materi_id', $materi->id)
                ->whereHas('user', fn ($q) => $q->where('kelas_id', $kelas->id)->where('role', 'siswa'))
                ->count()
            : 0;

        return view('guru.materi.show', compact('materi', 'kelas', 'pesanMateri', 'jumlahSiswa', 'jumlahDilihat'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kompetensi_dasar' => 'required|string|max:255',
            'konten' => 'required|string',
            'urutan' => 'nullable|integer',
            'status' => 'nullable|in:draft,publish',
            'video_url' => 'nullable|url',
            'pengampu_id' => 'nullable|exists:pengampu,id',
            'lampiran' => 'nullable|array',
            'lampiran.*' => 'file|mimes:' . self::TIPE_FILE_DIIZINKAN . '|max:20480',
        ]);

        unset($validated['lampiran']);
        $validated['guru_id'] = Auth::id();
        $validated['status'] = $validated['status'] ?? 'publish';
        $validated['urutan'] = $validated['urutan'] ?? 0;

        // Materi hanya boleh ditautkan ke kelas yang memang diampu guru ini
        if (! empty($validated['pengampu_id'])) {
            abort_unless($this->pengampuGuru($validated['pengampu_id']), 403);
        }

        $materi = Materi::create($validated);

        $this->simpanLampiran($request, $materi);

        if ($materi->status === 'publish') {
            $this->notifikasiMateriBaru($materi);
        }

        return $this->kembaliKeKelas($materi, 'Materi berhasil ditambahkan.');
    }

    public function update(Request $request, Materi $materi)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kompetensi_dasar' => 'required|string|max:255',
            'konten' => 'required|string',
            'video_url' => 'nullable|url',
            'lampiran' => 'nullable|array',
            'lampiran.*' => 'file|mimes:' . self::TIPE_FILE_DIIZINKAN . '|max:20480',
        ]);

        unset($validated['lampiran']);

        // Materi baru dianggap "baru muncul" buat siswa kalau statusnya
        // baru pertama kali berubah dari draft menjadi publish
        $barusanDipublish = $materi->status !== 'publish';
        $validated['status'] = 'publish';

        $materi->update($validated);

        $this->simpanLampiran($request, $materi);

        if ($barusanDipublish) {
            $this->notifikasiMateriBaru($materi);
        }

        return $this->kembaliKeKelas($materi, 'Materi berhasil diperbarui.');
    }

    // Tautkan materi lama (belum punya kelas) ke kelas yang sedang dibuka
    public function tautkan(Request $request, Materi $materi)
    {
        abort_unless($materi->guru_id === Auth::id(), 403);

        $validated = $request->validate(['pengampu_id' => 'required|exists:pengampu,id']);

        $pengampu = $this->pengampuGuru($validated['pengampu_id']);
        abort_unless($pengampu, 403);

        $materi->update(['pengampu_id' => $pengampu->id]);

        return back()->with('success', 'Materi "' . $materi->judul . '" dimasukkan ke kelas ini.');
    }

    // Pengampu milik guru yang sedang login (null kalau bukan miliknya / tidak ada)
    private function pengampuGuru($id): ?Pengampu
    {
        if (! $id) {
            return null;
        }

        return Pengampu::with(['kelas', 'mapel'])
            ->where('id', $id)
            ->where('guru_id', Auth::id())
            ->first();
    }

    // Setelah simpan: balik ke halaman dalam kelas kalau materi tertaut ke kelas
    private function kembaliKeKelas(Materi $materi, string $pesan)
    {
        if ($materi->pengampu_id) {
            return redirect()
                ->route('guru.kelas.show', [$materi->pengampu_id, 'tab' => 'materi'])
                ->with('success', $pesan);
        }

        return redirect()->route('guru.materi.index')->with('success', $pesan);
    }

    // Kirim notifikasi "materi baru" ke semua siswa (materi bersifat global, bukan per kelas)
    private function notifikasiMateriBaru(Materi $materi): void
    {
        $siswaIds = User::where('role', 'siswa')
            ->where('notif_materi_baru', true)
            ->pluck('id');

        if ($siswaIds->isEmpty()) {
            return;
        }

        $now = now();

        $baris = $siswaIds->map(fn ($userId) => [
            'user_id' => $userId,
            'tipe' => 'materi_baru',
            'judul' => 'Materi baru: ' . $materi->judul,
            'pesan' => Auth::user()->name . ' menambahkan materi baru "' . $materi->judul . '".',
            'url' => route('siswa.materi.show', $materi),
            'created_at' => $now,
            'updated_at' => $now,
        ])->all();

        Notifikasi::insert($baris);
    }

    // Simpan semua file yang diupload (bisa lebih dari satu sekaligus) sebagai lampiran terpisah
    private function simpanLampiran(Request $request, Materi $materi): void
    {
        if (! $request->hasFile('lampiran')) {
            return;
        }

        foreach ($request->file('lampiran') as $file) {
            $path = $file->store('materi', 'public');

            MateriLampiran::create([
                'materi_id' => $materi->id,
                'path' => $path,
                'nama_asli' => $file->getClientOriginalName(),
                'ekstensi' => strtolower($file->getClientOriginalExtension()),
                'ukuran_bytes' => $file->getSize(),
            ]);
        }
    }

    public function hapusLampiran(MateriLampiran $lampiran)
    {
        Storage::disk('public')->delete($lampiran->path);
        $lampiran->delete();

        return back()->with('success', 'File dihapus.');
    }

    public function destroy(Materi $materi)
    {
        foreach ($materi->lampiran as $lampiran) {
            Storage::disk('public')->delete($lampiran->path);
        }

        $materi->delete(); // lampiran ikut terhapus otomatis (cascade)

        return back()->with('success', 'Materi dihapus.');
    }
}