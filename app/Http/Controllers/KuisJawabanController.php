<?php

namespace App\Http\Controllers;

use App\Models\Kuis;
use App\Models\KuisPengumpulan;
use App\Models\KuisPengumpulanFile;
use App\Models\Notifikasi;
use App\Models\Unduhan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Jawaban siswa (upload file) untuk asesmen berbentuk file, beserta penilaian manual oleh guru.
 *
 * File jawaban disimpan di disk "local" (storage/app/private), bukan disk public,
 * supaya pekerjaan siswa tidak bisa dibuka lewat URL langsung — hanya lewat controller ini.
 */
class KuisJawabanController extends Controller
{
    private const TIPE_FILE = MateriController::TIPE_FILE_DIIZINKAN;

    // Maksimal jumlah file dalam satu jawaban
    private const MAKS_FILE = 5;

    private const DISK = 'local';
    private const FOLDER = 'kuis-jawaban';

    // =========================================================
    // ==================== BAGIAN SISWA =======================
    // =========================================================

    /**
     * Tombol "Simpan perubahan": mengirim sekaligus
     *  - file baru yang ditambahkan (jawaban[]), dan
     *  - file pengganti untuk file yang sudah ada (pengganti[ID_FILE]).
     * Upload pertama kali juga lewat sini.
     */
    public function simpan(Request $request, Kuis $kuis)
    {
        $this->pastikanBolehMengumpulkan($kuis);

        $pengumpulan = $this->pengumpulanSaya($kuis);
        $this->pastikanBelumDinilai($pengumpulan);

        $aturanFile = 'nullable|file|mimes:' . self::TIPE_FILE . '|max:20480';

        $request->validate([
            'jawaban' => 'nullable|array',
            'jawaban.*' => $aturanFile,
            'pengganti' => 'nullable|array',
            'pengganti.*' => $aturanFile,
        ], [
            'jawaban.*.mimes' => 'Jenis file tidak didukung. Gunakan PDF, Word, PowerPoint, Excel, gambar, ZIP, atau video.',
            'jawaban.*.max' => 'Ukuran satu file maksimal 20 MB.',
            'jawaban.*.uploaded' => 'File gagal diunggah. Pastikan ukurannya maksimal 20 MB.',
            'pengganti.*.mimes' => 'Jenis file tidak didukung. Gunakan PDF, Word, PowerPoint, Excel, gambar, ZIP, atau video.',
            'pengganti.*.max' => 'Ukuran satu file maksimal 20 MB.',
            'pengganti.*.uploaded' => 'File gagal diunggah. Pastikan ukurannya maksimal 20 MB.',
        ]);

        $tambah = array_values(array_filter($request->file('jawaban', []) ?? []));
        $ganti = array_filter($request->file('pengganti', []) ?? []);

        if (! $tambah && ! $ganti) {
            return back()
                ->withErrors(['jawaban' => 'Belum ada perubahan. Pilih file untuk ditambahkan atau diganti dulu.'])
                ->withInput(['_kuis_id' => $kuis->id]);
        }

        $jumlahSekarang = $pengumpulan?->files()->count() ?? 0;

        if ($tambah && $jumlahSekarang + count($tambah) > self::MAKS_FILE) {
            $sisa = max(self::MAKS_FILE - $jumlahSekarang, 0);

            return back()
                ->withErrors(['jawaban' => 'Maksimal ' . self::MAKS_FILE . ' file per jawaban. Kamu hanya bisa menambah ' . $sisa . ' file lagi.'])
                ->withInput(['_kuis_id' => $kuis->id]);
        }

        // File yang mau diganti harus milik jawaban siswa ini
        $fileSaya = $pengumpulan ? $pengumpulan->files->keyBy('id') : collect();
        abort_if(collect($ganti)->keys()->contains(fn ($id) => ! $fileSaya->has((int) $id)), 403);

        $baru = false;
        $pathLama = [];

        DB::transaction(function () use ($kuis, $tambah, $ganti, $fileSaya, &$pengumpulan, &$baru, &$pathLama) {
            $pengumpulan ??= KuisPengumpulan::create([
                'kuis_id' => $kuis->id,
                'user_id' => Auth::id(),
            ]);

            $baru = $pengumpulan->wasRecentlyCreated;

            foreach ($ganti as $idFile => $upload) {
                $file = $fileSaya[(int) $idFile];
                $pathLama[] = $file->path;

                $file->update([
                    'path' => $upload->store(self::FOLDER . '/' . $kuis->id, self::DISK),
                    'nama_asli' => $upload->getClientOriginalName(),
                    'ekstensi' => strtolower($upload->getClientOriginalExtension()),
                    'ukuran_bytes' => $upload->getSize(),
                ]);

                // Riwayat unduhan menyimpan salinan nama file; samakan dengan file pengganti
                // (toBase() supaya waktu "terakhir diunduh" tidak ikut berubah).
                Unduhan::where('kuis_pengumpulan_file_id', $file->id)->toBase()->update([
                    'nama_file' => $file->nama_asli,
                    'ekstensi' => $file->ekstensi,
                    'ukuran_bytes' => $file->ukuran_bytes,
                ]);
            }

            foreach ($tambah as $upload) {
                $this->simpanFile($pengumpulan, $upload);
            }

            $pengumpulan->update(['waktu_kumpul' => now()]);
        });

        foreach ($pathLama as $path) {
            Storage::disk(self::DISK)->delete($path);
        }

        // Guru diberi tahu hanya saat siswa pertama kali mengumpulkan (bukan setiap kali mengubah)
        if ($baru && $kuis->guru_id) {
            Notifikasi::kirim(
                (int) $kuis->guru_id,
                'Jawaban asesmen masuk',
                Auth::user()->name . ' mengumpulkan jawaban "' . $kuis->judul . '".',
                route('guru.kuis.jawaban.index', $kuis),
                'asesmen'
            );
        }

        if ($baru) {
            return $this->kembali($kuis, 'kirim', 'Jawaban terkirim', 'Jawabanmu untuk "' . $kuis->judul . '" berhasil dikirim.');
        }

        $ringkas = array_filter([
            $ganti ? count($ganti) . ' file diganti' : null,
            $tambah ? count($tambah) . ' file ditambahkan' : null,
        ]);

        return $this->kembali($kuis, 'edit', 'Perubahan tersimpan', ucfirst(implode(' dan ', $ringkas)) . '.');
    }

    /** Hapus satu file jawaban. Kalau itu file terakhir, jawaban dianggap belum dikumpulkan. */
    public function hapusFile(KuisPengumpulanFile $file)
    {
        $pengumpulan = $this->pastikanMilikSaya($file);
        $kuis = $pengumpulan->kuis;

        $this->pastikanBolehMengumpulkan($kuis);
        $this->pastikanBelumDinilai($pengumpulan);

        Storage::disk(self::DISK)->delete($file->path);
        $file->delete();

        if ($pengumpulan->files()->count() === 0) {
            $pengumpulan->delete();

            return $this->kembali($kuis, 'hapus', 'Jawaban dihapus', 'Semua file sudah dihapus. Kamu bisa mengirim jawaban lagi.');
        }

        $pengumpulan->update(['waktu_kumpul' => now()]);

        return $this->kembali($kuis, 'hapus', 'File dihapus', 'File sudah dihapus dari jawabanmu.');
    }

    /** Hapus seluruh jawaban (semua file) milik siswa untuk asesmen ini. */
    public function hapus(Kuis $kuis)
    {
        $this->pastikanBolehMengumpulkan($kuis);

        $pengumpulan = $this->pengumpulanSaya($kuis);
        abort_if(! $pengumpulan, 404, 'Kamu belum mengirim jawaban.');
        $this->pastikanBelumDinilai($pengumpulan);

        $this->hapusSemuaFile($pengumpulan);
        $pengumpulan->delete();

        return $this->kembali($kuis, 'hapus', 'Jawaban dihapus', 'Semua file sudah dihapus. Kamu bisa mengirim jawaban lagi.');
    }

    /** Siswa melihat / mengunduh file jawabannya sendiri. */
    public function unduhSiswa(Request $request, KuisPengumpulanFile $file)
    {
        $this->pastikanMilikSaya($file);
        abort_unless(Storage::disk(self::DISK)->exists($file->path), 404, 'File tidak ditemukan.');

        // Hanya unduhan sungguhan yang masuk halaman Unduhan; membuka file di tab baru (?lihat=1) tidak.
        if (! ($request->boolean('lihat') && $file->bisaDibuka())) {
            $this->catatUnduhan($file);
        }

        return $this->kirimFile($request, $file);
    }

    /** Masuk ke halaman Unduhan siswa; unduhan berulang menambah hitungan dan naik ke paling atas. */
    private function catatUnduhan(KuisPengumpulanFile $file): void
    {
        $unduhan = Unduhan::where('user_id', Auth::id())
            ->where('kuis_pengumpulan_file_id', $file->id)
            ->first();

        if ($unduhan) {
            $unduhan->increment('jumlah_unduh');

            return;
        }

        Unduhan::create([
            'user_id' => Auth::id(),
            'kuis_pengumpulan_file_id' => $file->id,
            'kuis_id' => $file->pengumpulan->kuis_id,
            'nama_file' => $file->nama_asli,
            'ekstensi' => $file->ekstensi,
            'ukuran_bytes' => $file->ukuran_bytes,
        ]);
    }

    // =========================================================
    // ==================== BAGIAN GURU ========================
    // =========================================================

    /** Daftar jawaban semua siswa di kelas untuk satu asesmen file, lengkap dengan form nilai. */
    public function index(Kuis $kuis)
    {
        $this->pastikanMilikGuru($kuis);
        abort_unless($kuis->isFile(), 404);

        $kuis->load(['kelas', 'pengampu.mapel']);

        $daftarSiswa = User::where('role', 'siswa')
            ->where('kelas_id', $kuis->kelas_id)
            ->orderBy('name')
            ->get();

        $pengumpulan = KuisPengumpulan::with('files')
            ->where('kuis_id', $kuis->id)
            ->get()
            ->keyBy('user_id');

        $sudahKumpul = $daftarSiswa->filter(fn ($s) => $pengumpulan->has($s->id))->values();
        $belumKumpul = $daftarSiswa->reject(fn ($s) => $pengumpulan->has($s->id))->values();

        $dinilai = $pengumpulan->filter(fn ($p) => $p->sudahDinilai())->count();
        $rataRata = $dinilai ? $pengumpulan->filter(fn ($p) => $p->sudahDinilai())->avg('nilai') : null;

        return view('guru.kuis.jawaban', compact(
            'kuis', 'daftarSiswa', 'pengumpulan', 'sudahKumpul', 'belumKumpul', 'dinilai', 'rataRata'
        ));
    }

    /** Simpan nilai manual + komentar. Nilai dikosongkan = nilai dicabut (siswa boleh mengedit lagi). */
    public function nilai(Request $request, Kuis $kuis, KuisPengumpulan $pengumpulan)
    {
        $this->pastikanMilikGuru($kuis);
        abort_unless((int) $pengumpulan->kuis_id === (int) $kuis->id, 404);

        $validated = $request->validate([
            'nilai' => 'nullable|numeric|min:0|max:100',
            'komentar_guru' => 'nullable|string|max:1000',
        ], [
            'nilai.numeric' => 'Nilai harus berupa angka.',
            'nilai.min' => 'Nilai minimal 0.',
            'nilai.max' => 'Nilai maksimal 100.',
            'komentar_guru.max' => 'Komentar maksimal 1000 karakter.',
        ]);

        $nilaiBaru = isset($validated['nilai']) && $validated['nilai'] !== '' ? round((float) $validated['nilai'], 2) : null;
        $berubah = $nilaiBaru !== ($pengumpulan->nilai !== null ? (float) $pengumpulan->nilai : null);

        $pengumpulan->update([
            'nilai' => $nilaiBaru,
            'komentar_guru' => $validated['komentar_guru'] ?? null,
            'dinilai_at' => $nilaiBaru !== null ? now() : null,
        ]);

        if ($nilaiBaru !== null && $berubah) {
            Notifikasi::kirim(
                (int) $pengumpulan->user_id,
                'Jawabanmu sudah dinilai',
                'Nilai untuk "' . $kuis->judul . '": ' . $pengumpulan->fresh()->nilaiTampil() . '.',
                $kuis->urlDaftarAsesmen(),
                'asesmen'
            );
        }

        return back()
            ->with('notif_jawaban', [
                'tipe' => 'kirim',
                'judul' => 'Penilaian tersimpan',
                'pesan' => $nilaiBaru !== null
                    ? 'Nilai ' . $pengumpulan->user->name . ': ' . $pengumpulan->fresh()->nilaiTampil() . '.'
                    : 'Nilai ' . $pengumpulan->user->name . ' dikosongkan. Siswa bisa mengubah jawabannya lagi.',
            ])
            ->with('fokus_pengumpulan', $pengumpulan->id);
    }

    /** Guru melihat / mengunduh file jawaban siswa. */
    public function unduhGuru(Request $request, KuisPengumpulanFile $file)
    {
        $this->pastikanMilikGuru($file->pengumpulan->kuis);

        return $this->kirimFile($request, $file);
    }

    // =========================================================
    // ==================== PEMBANTU ===========================
    // =========================================================

    private function pengumpulanSaya(Kuis $kuis): ?KuisPengumpulan
    {
        return KuisPengumpulan::where('kuis_id', $kuis->id)
            ->where('user_id', Auth::id())
            ->first();
    }

    /** Siswa harus di kelas yang sama, asesmen harus berbentuk file, dan batas waktu (jika ada) belum lewat. */
    private function pastikanBolehMengumpulkan(Kuis $kuis): void
    {
        abort_unless((int) $kuis->kelas_id === (int) Auth::user()->kelas_id, 403);
        abort_unless($kuis->isFile(), 403, 'Asesmen ini tidak menerima jawaban berupa file.');
        abort_if(
            $kuis->waktu_selesai && now()->gt($kuis->waktu_selesai),
            403,
            'Batas waktu pengumpulan sudah lewat.'
        );
    }

    /** Jawaban yang sudah dinilai terkunci; guru bisa membukanya lagi dengan mengosongkan nilai. */
    private function pastikanBelumDinilai(?KuisPengumpulan $pengumpulan): void
    {
        abort_if(
            $pengumpulan && $pengumpulan->sudahDinilai(),
            403,
            'Jawaban sudah dinilai guru, jadi tidak bisa diubah lagi.'
        );
    }

    private function pastikanMilikSaya(KuisPengumpulanFile $file): KuisPengumpulan
    {
        $pengumpulan = $file->pengumpulan;
        abort_unless((int) $pengumpulan->user_id === (int) Auth::id(), 403);

        return $pengumpulan;
    }

    private function pastikanMilikGuru(Kuis $kuis): void
    {
        abort_unless((int) $kuis->guru_id === (int) Auth::id(), 403, 'Asesmen ini bukan milikmu.');
    }

    private function simpanFile(KuisPengumpulan $pengumpulan, $upload): void
    {
        $pengumpulan->files()->create([
            'path' => $upload->store(self::FOLDER . '/' . $pengumpulan->kuis_id, self::DISK),
            'nama_asli' => $upload->getClientOriginalName(),
            'ekstensi' => strtolower($upload->getClientOriginalExtension()),
            'ukuran_bytes' => $upload->getSize(),
        ]);
    }

    private function hapusSemuaFile(KuisPengumpulan $pengumpulan): void
    {
        foreach ($pengumpulan->files as $f) {
            Storage::disk(self::DISK)->delete($f->path);
        }
    }

    /** ?lihat=1 membuka file langsung di tab baru (jika jenisnya bisa), selain itu diunduh. */
    private function kirimFile(Request $request, KuisPengumpulanFile $file)
    {
        $disk = Storage::disk(self::DISK);
        abort_unless($disk->exists($file->path), 404, 'File tidak ditemukan.');

        if ($request->boolean('lihat') && $file->bisaDibuka()) {
            return $disk->response($file->path, $file->nama_asli);
        }

        return $disk->download($file->path, $file->nama_asli);
    }

    /**
     * Kembali ke tab asesmen di mata pelajaran, dengan panel jawaban tetap terbuka.
     * $tipe: kirim | edit | hapus -> menampilkan kartu notifikasi (partial siswa.kuis._notif-jawaban).
     */
    private function kembali(Kuis $kuis, ?string $tipe = null, ?string $judul = null, ?string $pesan = null)
    {
        $redirect = redirect($kuis->urlDaftarAsesmen())->with('buka_jawaban', $kuis->id);

        if ($tipe) {
            $redirect->with('notif_jawaban', ['tipe' => $tipe, 'judul' => $judul, 'pesan' => $pesan]);
        }

        return $redirect;
    }
}