<?php

namespace App\Http\Controllers;

use App\Models\BankSoal;
use App\Models\HasilKuis;
use App\Models\JawabanSiswa;
use App\Models\Kuis;
use App\Models\KuisLampiran;
use App\Models\Notifikasi;
use App\Models\Unduhan;
use App\Models\Pengampu;
use App\Models\User;
use App\Services\PenilaianEssay;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class KuisController extends Controller
{
    /**
     * Toleransi (detik) setelah waktu habis untuk jawaban yang terlambat masuk
     * (koneksi lambat saat kumpul otomatis). Lewat dari ini, jawaban tidak dinilai.
     */
    private const TOLERANSI_DETIK = 120;

    // Tipe file yang boleh dilampirkan ke asesmen (sama dengan lampiran materi)
    private const TIPE_FILE = MateriController::TIPE_FILE_DIIZINKAN;

    // =========================================================
    // ==================== BAGIAN GURU ========================
    // =========================================================

    public function guruIndex()
    {
        $kuis = Kuis::where('guru_id', Auth::id())
            ->withCount('soal')
            ->with('kelas')
            ->latest()
            ->get();

        return view('guru.kuis.index', compact('kuis'));
    }

    public function guruCreate(Request $request)
    {
        $pengampuList = Pengampu::with(['kelas', 'mapel'])
            ->where('guru_id', Auth::id())
            ->get();

        // Datang dari dalam kelas: ?pengampu=ID&jenis=formatif|sumatif
        $pengampuTerpilih = (int) $request->query('pengampu');
        $jenis = in_array($request->query('jenis'), ['formatif', 'sumatif'], true)
            ? $request->query('jenis')
            : 'formatif';

        return view('guru.kuis.create', compact('pengampuList', 'pengampuTerpilih', 'jenis'));
    }

    public function guruStore(Request $request)
    {
        $this->normalisasiSkor($request);

        $validated = $this->validasiFormKuis($request);

        $pengampu = Pengampu::where('id', $validated['pengampu_id'])
            ->where('guru_id', Auth::id())
            ->firstOrFail();

        DB::transaction(function () use ($validated, $pengampu) {
            $kuis = Kuis::create([
                'judul' => $validated['judul'],
                'jenis' => $validated['jenis'],
                'kelas_id' => $pengampu->kelas_id,
                'guru_id' => Auth::id(),
                'pengampu_id' => $pengampu->id,
                'durasi_menit' => $validated['durasi_menit'],
            ]);

            $this->simpanSoal($kuis, $validated['soal']);
        });

        $label = $validated['jenis'] === 'sumatif' ? 'Asesmen sumatif' : 'Asesmen formatif';

        return redirect()
            ->route('guru.kelas.show', [$pengampu, 'tab' => $validated['jenis']])
            ->with('success', $label . ' berhasil dibuat dengan ' . count($validated['soal']) . ' soal.');
    }

    // ---------- Asesmen berbentuk file (formatif & sumatif) ----------

    /** Form kirim asesmen berupa file: ?pengampu=ID&jenis=formatif|sumatif */
    public function guruCreateFile(Request $request)
    {
        $pengampuList = Pengampu::with(['kelas', 'mapel'])
            ->where('guru_id', Auth::id())
            ->get();

        $pengampuTerpilih = (int) $request->query('pengampu');
        $jenis = in_array($request->query('jenis'), ['formatif', 'sumatif'], true)
            ? $request->query('jenis')
            : 'formatif';

        return view('guru.kuis.create-file', compact('pengampuList', 'pengampuTerpilih', 'jenis'));
    }

    public function guruStoreFile(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'jenis' => 'required|in:formatif,sumatif',
            'pengampu_id' => 'required|integer',
            'lampiran' => 'required|array|min:1',
            'lampiran.*' => 'file|mimes:' . self::TIPE_FILE . '|max:20480',
        ], [
            'lampiran.required' => 'Pilih minimal satu file untuk dikirim.',
            'lampiran.min' => 'Pilih minimal satu file untuk dikirim.',
            'lampiran.*.mimes' => 'Jenis file tidak didukung. Gunakan PDF, Word, PowerPoint, Excel, gambar, ZIP, atau video.',
            'lampiran.*.max' => 'Ukuran satu file maksimal 20 MB.',
            'lampiran.*.uploaded' => 'File gagal diunggah. Pastikan ukurannya maksimal 20 MB.',
        ]);

        $pengampu = Pengampu::where('id', $validated['pengampu_id'])
            ->where('guru_id', Auth::id())
            ->firstOrFail();

        $kuis = DB::transaction(function () use ($validated, $pengampu, $request) {
            $kuis = Kuis::create([
                'judul' => $validated['judul'],
                'jenis' => $validated['jenis'],
                'bentuk' => Kuis::BENTUK_FILE,
                'kelas_id' => $pengampu->kelas_id,
                'guru_id' => Auth::id(),
                'pengampu_id' => $pengampu->id,
            ]);

            $this->simpanLampiran($kuis, $request->file('lampiran', []));

            return $kuis;
        });

        $label = $validated['jenis'] === 'sumatif' ? 'Asesmen sumatif' : 'Asesmen formatif';

        return redirect()
            ->route('guru.kelas.show', [$pengampu, 'tab' => $validated['jenis']])
            ->with('success', $label . ' berupa file berhasil dikirim (' . $kuis->lampiran()->count() . ' file).');
    }

    /** Tambah file ke asesmen berbentuk file yang sudah ada. */
    public function lampiranStore(Request $request, Kuis $kuis)
    {
        $this->pastikanMilikGuru($kuis);
        abort_unless($kuis->isFile(), 403, 'File hanya bisa ditambahkan ke asesmen berbentuk file.');

        $request->validate([
            'lampiran' => 'required|array|min:1',
            'lampiran.*' => 'file|mimes:' . self::TIPE_FILE . '|max:20480',
        ], [
            'lampiran.required' => 'Pilih minimal satu file untuk diunggah.',
            'lampiran.*.mimes' => 'Jenis file tidak didukung. Gunakan PDF, Word, PowerPoint, Excel, gambar, ZIP, atau video.',
            'lampiran.*.max' => 'Ukuran satu file maksimal 20 MB.',
            'lampiran.*.uploaded' => 'File gagal diunggah. Pastikan ukurannya maksimal 20 MB.',
        ]);

        $this->simpanLampiran($kuis, $request->file('lampiran', []));

        return back()
            ->with('success', 'File berhasil ditambahkan.')
            ->with('buka_file', $kuis->id);
    }

    public function lampiranDestroy(KuisLampiran $lampiran)
    {
        $kuis = $lampiran->kuis;
        $this->pastikanMilikGuru($kuis);

        $dariEdit = request('dari') === 'edit';

        // Di halaman edit, asesmen file tidak boleh kehilangan file terakhirnya
        if ($dariEdit && $kuis->isFile() && $kuis->lampiran()->count() <= 1) {
            return back()->withErrors(['lampiran' => 'Asesmen harus punya minimal satu file. Tambahkan file baru dulu sebelum menghapus yang ini.']);
        }

        Storage::disk('public')->delete($lampiran->path);
        $nama = $lampiran->nama_asli;
        $lampiran->delete();

        if ($dariEdit) {
            return back()->with('notif_jawaban', [
                'tipe' => 'hapus',
                'judul' => 'File dihapus',
                'pesan' => $nama . ' sudah dihapus dari asesmen.',
            ]);
        }

        return back()
            ->with('success', 'File dihapus dari asesmen.')
            ->with('buka_file', $kuis->id);
    }

    public function lampiranUnduhGuru(Request $request, KuisLampiran $lampiran)
    {
        $this->pastikanMilikGuru($lampiran->kuis);

        return $this->kirimLampiran($request, $lampiran);
    }

    public function lampiranUnduhSiswa(Request $request, KuisLampiran $lampiran)
    {
        abort_unless((int) $lampiran->kuis->kelas_id === (int) Auth::user()->kelas_id, 403);
        abort_unless(Storage::disk('public')->exists($lampiran->path), 404, 'File tidak ditemukan.');

        // Hanya unduhan sungguhan yang dicatat; membuka file di tab baru (?lihat=1) tidak.
        if (! ($request->boolean('lihat') && $lampiran->bisaDibuka())) {
            $this->catatUnduhan($lampiran);
        }

        return $this->kirimLampiran($request, $lampiran);
    }

    /** Masuk ke halaman Unduhan siswa; unduhan berulang menambah hitungan dan naik ke paling atas. */
    private function catatUnduhan(KuisLampiran $lampiran): void
    {
        $unduhan = Unduhan::where('user_id', Auth::id())
            ->where('kuis_lampiran_id', $lampiran->id)
            ->first();

        if ($unduhan) {
            $unduhan->increment('jumlah_unduh');

            return;
        }

        Unduhan::create([
            'user_id' => Auth::id(),
            'kuis_lampiran_id' => $lampiran->id,
            'kuis_id' => $lampiran->kuis_id,
            'nama_file' => $lampiran->nama_asli,
            'ekstensi' => $lampiran->ekstensi,
            'ukuran_bytes' => $lampiran->ukuran_bytes,
        ]);
    }

    /** ?lihat=1 membuka file langsung di tab baru (jika jenisnya bisa), selain itu diunduh. */
    private function kirimLampiran(Request $request, KuisLampiran $lampiran)
    {
        $disk = Storage::disk('public');
        abort_unless($disk->exists($lampiran->path), 404, 'File tidak ditemukan.');

        if ($request->boolean('lihat') && $lampiran->bisaDibuka()) {
            return $disk->response($lampiran->path, $lampiran->nama_asli);
        }

        return $disk->download($lampiran->path, $lampiran->nama_asli);
    }

    private function simpanLampiran(Kuis $kuis, array $files): void
    {
        foreach ($files as $file) {
            $kuis->lampiran()->create([
                'path' => $file->store('kuis', 'public'),
                'nama_asli' => $file->getClientOriginalName(),
                'ekstensi' => strtolower($file->getClientOriginalExtension()),
                'ukuran_bytes' => $file->getSize(),
            ]);
        }
    }

    /** Detail asesmen: semua soal beserta kunci jawaban dan skornya (klik kartu asesmen). */
    public function guruShow(Kuis $kuis)
    {
        $this->pastikanMilikGuru($kuis);

        $kuis->load(['kelas', 'pengampu.mapel', 'soal'])->loadCount('hasilKuis');

        $totalSkor = $kuis->soal->sum(fn ($s) => (float) $s->pivot->skor);

        return view('guru.kuis.show', compact('kuis', 'totalSkor'));
    }

    /**
     * Form edit memakai ulang view create. Kalau sudah ada siswa yang mengerjakan,
     * soal dikunci (jawaban siswa menempel ke soal_id, jadi soal tidak boleh diubah/dihapus
     * supaya nilai yang sudah masuk tetap sah); judul dan durasi masih bisa diubah.
     */
    public function guruEdit(Kuis $kuis)
    {
        $this->pastikanMilikGuru($kuis);

        // Asesmen berbentuk file punya halaman edit sendiri (judul + kelola file soal)
        if ($kuis->isFile()) {
            $kuis->load(['lampiran', 'kelas', 'pengampu.mapel']);
            $jumlahJawaban = $kuis->pengumpulan()->count();

            return view('guru.kuis.edit-file', compact('kuis', 'jumlahJawaban'));
        }

        $kuis->load('soal');

        $pengampuList = Pengampu::with(['kelas', 'mapel'])
            ->where('guru_id', Auth::id())
            ->get();

        $pengampuTerpilih = (int) $kuis->pengampu_id;
        $jenis = $kuis->jenis;
        $jumlahHasil = $kuis->hasilKuis()->count();
        $terkunci = $jumlahHasil > 0;
        $soalAwal = $kuis->soal->map(fn ($s) => $this->soalUntukForm($s))->values();

        return view('guru.kuis.create', compact(
            'kuis', 'pengampuList', 'pengampuTerpilih', 'jenis', 'jumlahHasil', 'terkunci', 'soalAwal'
        ));
    }

    public function guruUpdate(Request $request, Kuis $kuis)
    {
        $this->pastikanMilikGuru($kuis);

        // Asesmen berbentuk file: ubah judul + tambah file soal baru (hapus file lewat tombol Hapus di halaman edit)
        if ($kuis->isFile()) {
            $validated = $request->validate([
                'judul' => 'required|string|max:255',
                'lampiran' => 'nullable|array',
                'lampiran.*' => 'file|mimes:' . self::TIPE_FILE . '|max:20480',
            ], [
                'judul.required' => 'Judul asesmen wajib diisi.',
                'lampiran.*.mimes' => 'Jenis file tidak didukung. Gunakan PDF, Word, PowerPoint, Excel, gambar, ZIP, atau video.',
                'lampiran.*.max' => 'Ukuran satu file maksimal 20 MB.',
                'lampiran.*.uploaded' => 'File gagal diunggah. Pastikan ukurannya maksimal 20 MB.',
            ]);

            $baru = array_values(array_filter($request->file('lampiran', []) ?? []));

            DB::transaction(function () use ($kuis, $validated, $baru) {
                $kuis->update(['judul' => $validated['judul']]);
                $this->simpanLampiran($kuis, $baru);
            });

            return back()->with('notif_jawaban', [
                'tipe' => 'edit',
                'judul' => 'Perubahan tersimpan',
                'pesan' => $baru ? 'Judul diperbarui dan ' . count($baru) . ' file ditambahkan.' : 'Judul asesmen diperbarui.',
            ]);
        }

        // Sudah ada yang mengerjakan: hanya judul & durasi yang boleh berubah
        if ($kuis->hasilKuis()->exists()) {
            $kuis->update($request->validate([
                'judul' => 'required|string|max:255',
                'durasi_menit' => 'required|integer|min:1',
            ]));

            return redirect()
                ->route('guru.kuis.show', $kuis)
                ->with('success', 'Judul dan durasi diperbarui. Soal tidak diubah karena sudah ada siswa yang mengerjakan.');
        }

        $this->normalisasiSkor($request);
        $request->merge(['jenis' => $kuis->jenis]); // jenis tidak bisa diganti lewat form edit

        $validated = $this->validasiFormKuis($request);

        $pengampu = Pengampu::where('id', $validated['pengampu_id'])
            ->where('guru_id', Auth::id())
            ->firstOrFail();

        DB::transaction(function () use ($kuis, $validated, $pengampu) {
            // Cek ulang di dalam transaksi: jangan timpa soal kalau ada siswa yang baru saja mulai
            abort_if($kuis->hasilKuis()->exists(), 409, 'Ada siswa yang baru saja mulai mengerjakan, soal tidak bisa diubah.');

            $kuis->update([
                'judul' => $validated['judul'],
                'kelas_id' => $pengampu->kelas_id,
                'pengampu_id' => $pengampu->id,
                'durasi_menit' => $validated['durasi_menit'],
            ]);

            // Susun ulang soal: lepas yang lama, hapus yang tidak dipakai kuis lain, lalu simpan yang baru
            $soalLama = $kuis->soal()->get();
            $kuis->soal()->detach();

            foreach ($soalLama as $lama) {
                if (! DB::table('kuis_soal')->where('soal_id', $lama->id)->exists()) {
                    $lama->delete();
                }
            }

            $this->simpanSoal($kuis, $validated['soal']);
        });

        return redirect()
            ->route('guru.kuis.show', $kuis)
            ->with('success', 'Asesmen berhasil diperbarui (' . count($validated['soal']) . ' soal).');
    }

    /** Hanya guru pembuat asesmen yang boleh melihat detail / mengubahnya. */
    private function pastikanMilikGuru(Kuis $kuis): void
    {
        abort_unless((int) $kuis->guru_id === (int) Auth::id(), 403, 'Asesmen ini bukan milikmu.');
    }

    /** Bentuk data satu soal sama persis dengan field form (dipakai untuk mengisi form edit). */
    private function soalUntukForm(BankSoal $s): array
    {
        return [
            'tipe' => match ($s->tipe_soal) {
                'essay' => 'essay',
                'benar_salah' => 'benar_salah',
                default => 'pilgan',
            },
            'skor' => (float) ($s->pivot->skor ?? 1),
            'pertanyaan' => $s->pertanyaan,
            'opsi' => $s->opsi_jawaban ?? [],
            'jawaban_benar' => $s->jawaban_benar,
            'kunci_jawaban' => $s->kunci_jawaban,
            'kata_kunci' => implode(', ', $s->kata_kunci ?? []),
        ];
    }

    /** Validasi form asesmen (dipakai pembuatan dan edit). */
    private function validasiFormKuis(Request $request): array
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'pengampu_id' => 'required|exists:pengampu,id',
            'jenis' => 'required|in:formatif,sumatif',
            'durasi_menit' => 'required|integer|min:1',
            'soal' => 'required|array|min:1',
            'soal.*.tipe' => 'required|in:pilgan,essay,benar_salah',
            'soal.*.skor' => 'required|numeric|decimal:0,2|min:0.01|max:100',
            'soal.*.pertanyaan' => 'required|string',

            // pilihan ganda
            'soal.*.opsi.A' => 'required_if:soal.*.tipe,pilgan|nullable|string',
            'soal.*.opsi.B' => 'required_if:soal.*.tipe,pilgan|nullable|string',
            'soal.*.opsi.C' => 'required_if:soal.*.tipe,pilgan|nullable|string',
            'soal.*.opsi.D' => 'required_if:soal.*.tipe,pilgan|nullable|string',

            // pilihan ganda (A-D) dan benar/salah (Benar/Salah)
            'soal.*.jawaban_benar' => 'required_if:soal.*.tipe,pilgan,benar_salah|nullable|string',

            // essay: kunci wajib supaya bisa dinilai otomatis, kata kunci opsional
            'soal.*.kunci_jawaban' => 'required_if:soal.*.tipe,essay|nullable|string|max:5000',
            'soal.*.kata_kunci' => 'nullable|string|max:1000',
        ], [
            'soal.*.kunci_jawaban.required_if' => 'Kunci jawaban essay wajib diisi agar bisa dinilai otomatis.',
            'soal.*.jawaban_benar.required_if' => 'Pilih jawaban yang benar untuk setiap soal pilihan ganda / benar-salah.',
            'soal.*.skor.numeric' => 'Skor soal harus berupa angka, contoh: 2 atau 2.5.',
            'soal.*.skor.decimal' => 'Skor soal maksimal 2 angka di belakang koma, contoh: 2.5 atau 0.75.',
            'soal.*.skor.min' => 'Skor soal minimal 0.01.',
            'soal.*.skor.max' => 'Skor soal maksimal 100.',
        ]);

        // Pastikan nilai jawaban_benar cocok dengan tipenya
        foreach ($validated['soal'] as $i => $s) {
            $nomor = $i + 1;

            if ($s['tipe'] === 'pilgan' && ! in_array($s['jawaban_benar'] ?? null, ['A', 'B', 'C', 'D'], true)) {
                throw ValidationException::withMessages(["soal.$i.jawaban_benar" => "Soal $nomor: jawaban benar harus A, B, C, atau D."]);
            }

            if ($s['tipe'] === 'benar_salah' && ! in_array($s['jawaban_benar'] ?? null, ['Benar', 'Salah'], true)) {
                throw ValidationException::withMessages(["soal.$i.jawaban_benar" => "Soal $nomor: pilih Benar atau Salah."]);
            }
        }

        return $validated;
    }

    /** Simpan daftar soal hasil validasi ke bank_soal dan kaitkan ke kuis dengan urutan + skornya. */
    private function simpanSoal(Kuis $kuis, array $soalList): void
    {
        foreach ($soalList as $i => $s) {
            $data = [
                'guru_id' => Auth::id(),
                'pertanyaan' => $s['pertanyaan'],
            ];

            if ($s['tipe'] === 'essay') {
                $data += [
                    'tipe_soal' => 'essay',
                    'kunci_jawaban' => $s['kunci_jawaban'],
                    'kata_kunci' => $this->pecahKataKunci($s['kata_kunci'] ?? ''),
                ];
            } elseif ($s['tipe'] === 'benar_salah') {
                $data += [
                    'tipe_soal' => 'benar_salah',
                    'opsi_jawaban' => ['Benar' => 'Benar', 'Salah' => 'Salah'],
                    'jawaban_benar' => $s['jawaban_benar'],
                ];
            } else {
                $data += [
                    'tipe_soal' => 'pilihan_ganda',
                    'opsi_jawaban' => $s['opsi'],
                    'jawaban_benar' => $s['jawaban_benar'],
                ];
            }

            $bankSoal = BankSoal::create($data);

            $kuis->soal()->attach($bankSoal->id, ['urutan' => $i, 'skor' => round((float) $s['skor'], 2)]);
        }
    }

    /**
     * Terima skor dengan koma desimal gaya Indonesia ("2,5") maupun titik ("2.5"),
     * lalu ubah ke titik sebelum divalidasi.
     */
    private function normalisasiSkor(Request $request): void
    {
        $soal = $request->input('soal');

        if (! is_array($soal)) {
            return;
        }

        foreach ($soal as $i => $s) {
            if (is_array($s) && isset($s['skor']) && is_string($s['skor'])) {
                $soal[$i]['skor'] = str_replace(',', '.', trim($s['skor']));
            }
        }

        $request->merge(['soal' => $soal]);
    }

    /** "router, alamat ip, gateway/gerbang" -> ['router', 'alamat ip', 'gateway/gerbang'] */
    private function pecahKataKunci(string $teks): array
    {
        $daftar = preg_split('/[,\n;]+/u', $teks, -1, PREG_SPLIT_NO_EMPTY) ?: [];

        return array_values(array_filter(array_map('trim', $daftar), fn ($k) => $k !== ''));
    }

    public function guruDestroy(Kuis $kuis)
    {
        $this->pastikanMilikGuru($kuis);

        foreach ($kuis->lampiran as $f) {
            Storage::disk('public')->delete($f->path);
        }

        // File jawaban siswa (disk private) ikut dibersihkan; barisnya terhapus lewat cascade
        foreach ($kuis->pengumpulan()->with('files')->get() as $pengumpulan) {
            foreach ($pengumpulan->files as $f) {
                Storage::disk('local')->delete($f->path);
            }
        }

        $kuis->delete();

        return back()->with('success', 'Kuis dihapus.');
    }

    /**
     * Hapus nilai + seluruh jawaban satu siswa untuk asesmen ini (dari halaman rekap).
     * Baris jawaban_siswa ikut terhapus lewat cascade. Siswa bisa mengerjakan ulang.
     */
    public function guruHapusHasil(Kuis $kuis, HasilKuis $hasil)
    {
        $this->pastikanMilikGuru($kuis);
        abort_unless((int) $hasil->kuis_id === (int) $kuis->id, 404);

        $hasil->load('user');
        $namaSiswa = $hasil->user?->name ?? 'Siswa';
        $siswaId = $hasil->user_id;

        DB::transaction(function () use ($hasil) {
            $hasil->jawaban()->delete();
            $hasil->delete();
        });

        if ($siswaId) {
            Notifikasi::kirim(
                (int) $siswaId,
                'Hasil asesmen dihapus',
                'Guru menghapus nilai dan jawabanmu untuk "' . $kuis->judul . '". Kamu bisa mengerjakannya lagi.',
                $kuis->urlDaftarAsesmen(),
                'asesmen'
            );
        }

        // Kartu notifikasi di tengah layar (partial siswa.kuis._notif-jawaban)
        return back()->with('notif_jawaban', [
            'tipe' => 'hapus',
            'judul' => 'Nilai & jawaban dihapus',
            'pesan' => 'Hasil ' . $namaSiswa . ' sudah dihapus. Siswa bisa mengerjakan ulang asesmen ini.',
        ]);
    }

    public function rekap(Kuis $kuis)
    {
        $rekap = HasilKuis::with(['user', 'jawaban.soal'])
            ->where('kuis_id', $kuis->id)
            ->orderByDesc('nilai')
            ->get();

        // Semua siswa di kelas kuis ini
        $daftarSiswa = User::where('role', 'siswa')
            ->where('kelas_id', $kuis->kelas_id)
            ->orderBy('name')
            ->get();

        $totalSiswa = $daftarSiswa->count();

        // Siswa yang belum punya catatan hasil sama sekali
        // (yang sedang mengerjakan dihitung terpisah di view)
        $sudahAda = $rekap->pluck('user_id')->all();
        $belumMengerjakan = $daftarSiswa->whereNotIn('id', $sudahAda)->values();

        return view('guru.kuis.rekap', compact('kuis', 'rekap', 'totalSiswa', 'belumMengerjakan'));
    }

    // =========================================================
    // ==================== BAGIAN SISWA =======================
    // =========================================================

    public function siswaIndex()
    {
        $user = Auth::user();

        $kuis = Kuis::where('kelas_id', $user->kelas_id)
            ->withCount('soal')
            ->with('lampiran')
            ->latest()
            ->get()
            ->map(function ($k) use ($user) {
                $k->hasil_saya = HasilKuis::where('kuis_id', $k->id)->where('user_id', $user->id)->first();

                return $k;
            });

        return view('siswa.kuis.index', compact('kuis'));
    }

    public function mulai(Request $request, Kuis $kuis, PenilaianEssay $penilaianEssay)
    {
        if ($kuis->isFile()) {
            return redirect($kuis->urlDaftarAsesmen());
        }

        $hasilLama = HasilKuis::where('kuis_id', $kuis->id)->where('user_id', Auth::id())->first();

        if ($hasilLama && $hasilLama->status === 'selesai') {
            return redirect()->route('siswa.kuis.hasil', $kuis);
        }

        // Belum pernah mulai: tampilkan info durasi dulu. Waktu baru berjalan saat siswa menekan "Mulai sekarang",
        // supaya membuka halaman tanpa sengaja tidak langsung menghabiskan waktu.
        if (! $hasilLama && ! $request->boolean('mulai')) {
            return view('siswa.kuis.mulai-info', [
                'kuis' => $kuis,
                'jumlahSoal' => $kuis->soal->count(),
            ]);
        }

        $hasil = HasilKuis::firstOrCreate(
            ['kuis_id' => $kuis->id, 'user_id' => Auth::id()],
            ['waktu_mulai' => now(), 'status' => 'berlangsung']
        );

        $batas = $this->batasWaktu($kuis, $hasil);

        // Siswa baru kembali setelah waktu lewat jauh: kumpulkan otomatis tanpa jawaban
        if (now()->greaterThan($batas->copy()->addSeconds(self::TOLERANSI_DETIK))) {
            $this->kumpulkan($kuis, $hasil, [], $penilaianEssay);

            return redirect()->route('siswa.kuis.hasil', $kuis)->with('notif_jawaban', $this->notifWaktuHabis($kuis, false));
        }

        $soal = $kuis->soal;
        $sisaDetik = max(0, $batas->getTimestamp() - now()->getTimestamp());

        return view('siswa.kuis.kerjakan', compact('kuis', 'soal', 'hasil', 'sisaDetik'));
    }

    /** Batas akhir pengerjaan = waktu mulai siswa + durasi yang diatur guru. */
    private function batasWaktu(Kuis $kuis, HasilKuis $hasil)
    {
        $mulai = $hasil->waktu_mulai ?? $hasil->created_at ?? now();

        return $mulai->copy()->addMinutes(max(1, (int) $kuis->durasi_menit));
    }

    private function notifWaktuHabis(Kuis $kuis, bool $jawabanDinilai): array
    {
        return [
            'tipe' => 'waktu',
            'judul' => 'Waktu habis',
            'pesan' => $jawabanDinilai
                ? 'Waktu pengerjaan "' . $kuis->judul . '" sudah habis. Jawaban yang sudah kamu isi dikumpulkan otomatis.'
                : 'Waktu pengerjaan "' . $kuis->judul . '" sudah berakhir, jadi tidak ada jawaban yang bisa dinilai.',
        ];
    }

    public function submit(Request $request, Kuis $kuis, PenilaianEssay $penilaianEssay)
    {
        $hasil = HasilKuis::where('kuis_id', $kuis->id)->where('user_id', Auth::id())->firstOrFail();

        // Sudah dikumpulkan: jangan nilai ulang (mencegah submit berkali-kali untuk memperbaiki nilai)
        if ($hasil->status === 'selesai') {
            return redirect()->route('siswa.kuis.hasil', $kuis);
        }

        $batas = $this->batasWaktu($kuis, $hasil);
        $terlambatJauh = now()->greaterThan($batas->copy()->addSeconds(self::TOLERANSI_DETIK));
        $waktuHabis = now()->greaterThanOrEqualTo($batas);

        // Jawaban yang masuk jauh setelah waktu habis tidak dipakai (timer tidak bisa dilewati lewat browser)
        $jawabanRequest = $terlambatJauh ? [] : $request->input('jawaban', []);

        $this->kumpulkan($kuis, $hasil, $jawabanRequest, $penilaianEssay);

        if ($waktuHabis) {
            return redirect()->route('siswa.kuis.hasil', $kuis)
                ->with('notif_jawaban', $this->notifWaktuHabis($kuis, ! $terlambatJauh));
        }

        // Kartu notifikasi di tengah layar (partial siswa.kuis._notif-jawaban, di-include di halaman hasil)
        return redirect()->route('siswa.kuis.hasil', $kuis)->with('notif_jawaban', [
            'tipe' => 'kirim',
            'judul' => 'Jawaban terkumpul',
            'pesan' => 'Jawabanmu untuk "' . $kuis->judul . '" berhasil dikumpulkan.',
        ]);
    }

    /** Menilai semua soal lalu menutup pengerjaan (dipakai kumpul manual maupun otomatis). */
    private function kumpulkan(Kuis $kuis, HasilKuis $hasil, array $jawabanRequest, PenilaianEssay $penilaianEssay): void
    {
        $soalList = $kuis->soal;

        DB::transaction(function () use ($soalList, $jawabanRequest, $hasil, $penilaianEssay) {
            $skorTotal = 0.0;
            $skorMaks = 0.0;

            foreach ($soalList as $soal) {
                $maks = (float) ($soal->pivot->skor ?? 1);
                $jawaban = $this->bersihkanJawaban($jawabanRequest[$soal->id] ?? null);

                [$didapat, $keterangan] = $this->nilaiSoal($soal, $jawaban, $maks, $penilaianEssay);

                $skorTotal += $didapat;
                $skorMaks += $maks;

                JawabanSiswa::updateOrCreate(
                    ['hasil_kuis_id' => $hasil->id, 'soal_id' => $soal->id],
                    [
                        'jawaban' => $jawaban,
                        'is_correct' => $didapat >= $maks,
                        'skor_didapat' => $didapat,
                        'skor_maks' => $maks,
                        'keterangan' => $keterangan,
                    ]
                );
            }

            $hasil->update([
                'skor_total' => round($skorTotal, 2),
                'skor_maks' => round($skorMaks, 2),
                'nilai' => $skorMaks > 0 ? round($skorTotal / $skorMaks * 100, 2) : 0,
                'waktu_selesai' => now(),
                'status' => 'selesai',
            ]);
        });
    }

    private function bersihkanJawaban(mixed $jawaban): ?string
    {
        if (! is_string($jawaban)) {
            return null;
        }

        $jawaban = trim($jawaban);

        return $jawaban === '' ? null : mb_substr($jawaban, 0, 5000);
    }

    /**
     * Nilai satu soal sesuai tipenya.
     *
     * @return array{0: float, 1: string|null}  [skor didapat, keterangan]
     */
    private function nilaiSoal(BankSoal $soal, ?string $jawaban, float $maks, PenilaianEssay $penilaianEssay): array
    {
        if ($jawaban === null) {
            return [0.0, 'Tidak dijawab.'];
        }

        if ($soal->tipe_soal === 'essay') {
            $penilaian = $penilaianEssay->nilai($jawaban, $soal->kunci_jawaban, $soal->kata_kunci ?? []);

            return [round($maks * $penilaian['rasio'], 2), $penilaian['keterangan']];
        }

        // pilihan ganda (A-D) dan benar/salah: jawaban harus sama dengan kunci
        $benar = strtoupper($jawaban) === strtoupper(trim((string) $soal->jawaban_benar));

        return [$benar ? $maks : 0.0, null];
    }

    public function hasil(Kuis $kuis)
    {
        $hasil = HasilKuis::with('jawaban.soal')
            ->where('kuis_id', $kuis->id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return view('siswa.kuis.hasil', compact('kuis', 'hasil'));
    }
}