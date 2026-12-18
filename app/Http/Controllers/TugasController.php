<?php

namespace App\Http\Controllers;


use App\Models\Notifikasi;
use App\Models\Pengampu;
use App\Models\Tugas;
use App\Models\TugasSubmission;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TugasController extends Controller
{
    // =========================================================
    // ==================== BAGIAN GURU ========================
    // =========================================================

    public function guruIndex()
    {
        $tugas = Tugas::where('guru_id', Auth::id())
            ->withCount('submissions')
            ->with('kelas')
            ->latest()
            ->get();

        return view('guru.tugas.index', compact('tugas'));
    }

    public function guruCreate(Request $request)
    {
        $pengampuList = Pengampu::with(['kelas', 'mapel'])
            ->where('guru_id', Auth::id())
            ->get();

        // Datang dari dalam kelas: ?pengampu=ID supaya kelasnya sudah terpilih
        $pengampuTerpilih = (int) $request->query('pengampu');

        return view('guru.tugas.create', compact('pengampuList', 'pengampuTerpilih'));
    }

    public function guruStore(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'pengampu_id' => 'required|exists:pengampu,id',
            'deadline' => 'required|date',
        ]);

        $pengampu = Pengampu::where('id', $validated['pengampu_id'])
            ->where('guru_id', Auth::id())
            ->firstOrFail();

        $validated['kelas_id'] = $pengampu->kelas_id;
        $validated['guru_id'] = Auth::id();

        $tugas = Tugas::create($validated);

        $this->notifikasiTugasBaru($tugas);

        return redirect()
            ->route('guru.kelas.show', [$pengampu, 'tab' => 'praktik'])
            ->with('success', 'Praktik berhasil dibuat.');
    }

    // Kirim notifikasi "tugas baru" ke semua siswa di kelas yang dituju
    private function notifikasiTugasBaru(Tugas $tugas): void
    {
        $siswaIds = User::where('kelas_id', $tugas->kelas_id)
            ->where('role', 'siswa')
            ->where('notif_tugas_baru', true)
            ->pluck('id');

        if ($siswaIds->isEmpty()) {
            return;
        }

        $now = now();

        $baris = $siswaIds->map(fn ($userId) => [
            'user_id' => $userId,
            'tipe' => 'tugas_baru',
            'judul' => 'Tugas baru: ' . $tugas->judul,
            'pesan' => Auth::user()->name . ' memberikan tugas baru "' . $tugas->judul . '". Batas waktu: ' . $tugas->deadline->translatedFormat('d M Y, H:i') . '.',
            'url' => route('siswa.tugas.show', $tugas),
            'created_at' => $now,
            'updated_at' => $now,
        ])->all();

        Notifikasi::insert($baris);
    }

    public function guruEdit(Tugas $tugas)
    {
        $pengampuList = Pengampu::with(['kelas', 'mapel'])
            ->where('guru_id', Auth::id())
            ->get();

        return view('guru.tugas.edit', compact('tugas', 'pengampuList'));
    }

    public function guruUpdate(Request $request, Tugas $tugas)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'pengampu_id' => 'required|exists:pengampu,id',
            'deadline' => 'required|date',
        ]);

        $pengampu = Pengampu::where('id', $validated['pengampu_id'])
            ->where('guru_id', Auth::id())
            ->firstOrFail();

        $validated['kelas_id'] = $pengampu->kelas_id;

        $tugas->update($validated);

        return redirect()
            ->route('guru.kelas.show', [$pengampu, 'tab' => 'praktik'])
            ->with('success', 'Praktik berhasil diperbarui.');
    }

    public function guruDestroy(Tugas $tugas)
    {
        $tugas->delete();

        return back()->with('success', 'Tugas dihapus.');
    }

    // Guru buka kembali / tutup lagi pengumpulan secara manual
    public function toggleBukaPaksa(Tugas $tugas)
    {
        $tugas->update(['buka_paksa' => ! $tugas->buka_paksa]);

        $pesan = $tugas->buka_paksa
            ? 'Pengumpulan tugas dibuka kembali untuk siswa.'
            : 'Pengumpulan tugas ditutup lagi mengikuti deadline.';

        return back()->with('success', $pesan);
    }

    // Daftar pengumpulan semua siswa di kelas untuk 1 tugas (buat dinilai)
    public function guruSubmissions(Tugas $tugas)
    {
        $siswaKelas = $tugas->kelas->siswa;

        $submissions = TugasSubmission::where('tugas_id', $tugas->id)
            ->get()
            ->keyBy('user_id');

        return view('guru.tugas.submissions', compact('tugas', 'siswaKelas', 'submissions'));
    }

    // Guru simpan nilai + komentar untuk 1 submission siswa
    public function guruNilai(Request $request, TugasSubmission $submission)
    {
        $validated = $request->validate([
            'nilai' => 'nullable|numeric|min:0|max:100',
            'komentar_guru' => 'nullable|string',
        ]);

        $submission->update($validated);

        return back()->with('success', 'Nilai & komentar tersimpan untuk ' . $submission->user->name . '.');
    }

    // =========================================================
    // ==================== BAGIAN SISWA =======================
    // =========================================================

    public function siswaIndex()
    {
        $user = Auth::user();

        $tugas = Tugas::where('kelas_id', $user->kelas_id)
            ->latest()
            ->get()
            ->map(function ($t) use ($user) {
                $t->submission_saya = TugasSubmission::where('tugas_id', $t->id)
                    ->where('user_id', $user->id)
                    ->first();

                return $t;
            });

        return view('siswa.tugas.index', compact('tugas'));
    }

    public function siswaShow(Tugas $tugas)
    {
        $submission = TugasSubmission::firstOrNew([
            'tugas_id' => $tugas->id,
            'user_id' => Auth::id(),
        ]);

        return view('siswa.tugas.show', compact('tugas', 'submission'));
    }

    public function siswaSubmit(Request $request, Tugas $tugas)
    {
        if ($tugas->sudahDitutup()) {
            return back()->withErrors(['deadline' => 'Waktu pengumpulan tugas ini sudah berakhir.']);
        }

        $validated = $request->validate([
            'jawaban_teks' => 'nullable|string',
            'jawaban_link' => 'nullable|url',
        ]);

        if (empty($validated['jawaban_teks']) && empty($validated['jawaban_link'])) {
            return back()->withErrors(['jawaban_teks' => 'Isi jawaban atau link dulu ya, jangan kosong.'])->withInput();
        }

        TugasSubmission::updateOrCreate(
            ['tugas_id' => $tugas->id, 'user_id' => Auth::id()],
            [
                'jawaban_teks' => $validated['jawaban_teks'] ?? null,
                'jawaban_link' => $validated['jawaban_link'] ?? null,
                'waktu_kumpul' => now(),
            ]
        );

        $this->notifikasiTugasDikumpulkan($tugas);

        return back()->with('success', 'Tugas berhasil dikumpulkan!');
    }

    // Kirim notifikasi ke guru pemilik tugas saat ada siswa yang mengumpulkan
    private function notifikasiTugasDikumpulkan(Tugas $tugas): void
    {
        $guru = $tugas->guru;

        if (! $guru || ! $guru->notif_tugas_dikumpulkan) {
            return;
        }

        Notifikasi::create([
            'user_id' => $guru->id,
            'tipe' => 'tugas_dikumpulkan',
            'judul' => 'Tugas dikumpulkan: ' . $tugas->judul,
            'pesan' => Auth::user()->name . ' baru saja mengumpulkan tugas "' . $tugas->judul . '".',
            'url' => route('guru.tugas.submissions', $tugas),
        ]);
    }
}