<?php

namespace App\Http\Controllers;

use App\Models\TkjMapel;
use App\Models\TkjMateri;
use App\Models\TkjSoal;
use App\Services\TkjBelajar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Kelola kurikulum TKJ (kelas X, XI, XII) oleh guru.
 *
 * Isi bawaan (tanpa pembuat) boleh diperbaiki guru mana pun.
 * Isi buatan guru hanya bisa diubah atau dihapus pembuatnya.
 */
class TkjKelolaController extends Controller
{
    // ------------------------------------------------------------------
    // DAFTAR
    // ------------------------------------------------------------------

    public function index(Request $request)
    {
        $tingkat = (int) $request->query('tingkat', 10);
        if (! array_key_exists($tingkat, TkjMapel::TINGKAT)) {
            $tingkat = 10;
        }

        $daftarMapel = TkjMapel::where('tingkat', $tingkat)
            ->orderBy('urutan')->orderBy('id')
            ->with(['materi' => fn ($q) => $q->withCount('soal')->orderBy('urutan')->orderBy('id'), 'materi.pembuat'])
            ->get();

        $jumlahPerTingkat = TkjMapel::withCount('materi')->get()
            ->groupBy('tingkat')
            ->map(fn ($g) => $g->sum('materi_count'));

        return view('guru.tkj.index', compact('tingkat', 'daftarMapel', 'jumlahPerTingkat'));
    }

    // ------------------------------------------------------------------
    // MATA PELAJARAN
    // ------------------------------------------------------------------

    public function mapelCreate(Request $request)
    {
        $mapel = new TkjMapel(['tingkat' => (int) $request->query('tingkat', 10)]);

        return view('guru.tkj.mapel-form', ['mapel' => $mapel, 'ubah' => false]);
    }

    public function mapelStore(Request $request)
    {
        $data = $this->validasiMapel($request);
        $data['urutan'] = $data['urutan'] ?? ((int) TkjMapel::where('tingkat', $data['tingkat'])->max('urutan') + 1);
        $data['dibuat_oleh'] = Auth::id();

        TkjMapel::create($data);

        return redirect()->route('guru.tkj.index', ['tingkat' => $data['tingkat']])
            ->with('success', 'Mata pelajaran ditambahkan.');
    }

    public function mapelEdit(TkjMapel $mapel)
    {
        $this->pastikanBisaKelola($mapel);

        return view('guru.tkj.mapel-form', ['mapel' => $mapel, 'ubah' => true]);
    }

    public function mapelUpdate(Request $request, TkjMapel $mapel)
    {
        $this->pastikanBisaKelola($mapel);

        $data = $this->validasiMapel($request);
        $data['urutan'] = $data['urutan'] ?? $mapel->urutan;
        $mapel->update($data);

        return redirect()->route('guru.tkj.index', ['tingkat' => $mapel->tingkat])
            ->with('success', 'Mata pelajaran diperbarui.');
    }

    public function mapelDestroy(TkjMapel $mapel)
    {
        $this->pastikanBisaKelola($mapel);

        if ($mapel->materi()->exists()) {
            return back()->withErrors(['mapel' => 'Hapus atau pindahkan dulu semua materi di mata pelajaran ini.']);
        }

        $tingkat = $mapel->tingkat;
        $mapel->delete();

        return redirect()->route('guru.tkj.index', ['tingkat' => $tingkat])
            ->with('success', 'Mata pelajaran dihapus.');
    }

    // ------------------------------------------------------------------
    // MATERI
    // ------------------------------------------------------------------

    public function materiCreate(Request $request)
    {
        $materi = new TkjMateri([
            'tkj_mapel_id' => $request->query('mapel'),
            'status' => 'publish',
        ]);

        return view('guru.tkj.materi-form', [
            'materi' => $materi,
            'ubah' => false,
            'semuaMapel' => $this->semuaMapel(),
        ]);
    }

    public function materiStore(Request $request)
    {
        $data = $this->validasiMateri($request);
        $data['urutan'] = $data['urutan'] ?? ((int) TkjMateri::where('tkj_mapel_id', $data['tkj_mapel_id'])->max('urutan') + 1);
        $data['dibuat_oleh'] = Auth::id();

        $materi = TkjMateri::create($data);

        return redirect()->route('guru.tkj.index', ['tingkat' => $materi->mapel->tingkat])
            ->with('success', 'Materi "' . $materi->judul . '" disimpan.');
    }

    public function materiEdit(TkjMateri $materi)
    {
        $this->pastikanBisaKelola($materi);

        return view('guru.tkj.materi-form', [
            'materi' => $materi,
            'ubah' => true,
            'semuaMapel' => $this->semuaMapel(),
        ]);
    }

    public function materiUpdate(Request $request, TkjMateri $materi)
    {
        $this->pastikanBisaKelola($materi);

        $data = $this->validasiMateri($request);
        $data['urutan'] = $data['urutan'] ?? $materi->urutan;
        $materi->update($data);

        return redirect()->route('guru.tkj.index', ['tingkat' => $materi->fresh()->mapel->tingkat])
            ->with('success', 'Materi diperbarui.');
    }

    public function materiDestroy(TkjMateri $materi)
    {
        $this->pastikanBisaKelola($materi);

        $tingkat = $materi->mapel->tingkat;
        $materi->delete();

        return redirect()->route('guru.tkj.index', ['tingkat' => $tingkat])
            ->with('success', 'Materi dihapus.');
    }

    // Pratinjau: halaman yang sama dengan yang dilihat siswa (termasuk materi draft)
    public function materiLihat(TkjMateri $materi)
    {
        $materi->load('mapel');

        return view('siswa.tkj.materi', array_merge(
            ['materi' => $materi, 'pratinjau' => true],
            TkjBelajar::dataBaca($materi, null),
            TkjBelajar::dataLatihan($materi, null),
            TkjBelajar::pecahKonten($materi->konten),
        ));
    }

    // ------------------------------------------------------------------
    // SOAL LATIHAN
    // Siapa pun guru boleh menambah soal ke materi mana pun. Mengubah/menghapus
    // hanya untuk soal bawaan atau soal buatan sendiri.
    // ------------------------------------------------------------------

    public function soalIndex(Request $request, TkjMateri $materi)
    {
        $materi->load('mapel');
        $daftarSoal = $materi->soal()->with('pembuat')->orderBy('urutan')->orderBy('id')->get();

        $soalUbah = null;
        if ($request->filled('ubah')) {
            $soalUbah = $daftarSoal->firstWhere('id', (int) $request->query('ubah'));
            if ($soalUbah) {
                $this->pastikanBisaKelola($soalUbah);
            }
        }

        return view('guru.tkj.soal', compact('materi', 'daftarSoal', 'soalUbah'));
    }

    public function soalStore(Request $request, TkjMateri $materi)
    {
        $data = $this->validasiSoal($request);
        $data['urutan'] = $data['urutan'] ?? ((int) $materi->soal()->max('urutan') + 1);
        $data['dibuat_oleh'] = Auth::id();

        $materi->soal()->create($data);

        return redirect()->route('guru.tkj.soal.index', $materi)->with('success', 'Soal ditambahkan.');
    }

    public function soalUpdate(Request $request, TkjSoal $soal)
    {
        $this->pastikanBisaKelola($soal);

        $data = $this->validasiSoal($request);
        $data['urutan'] = $data['urutan'] ?? $soal->urutan;
        $soal->update($data);

        return redirect()->route('guru.tkj.soal.index', $soal->tkj_materi_id)->with('success', 'Soal diperbarui.');
    }

    public function soalDestroy(TkjSoal $soal)
    {
        $this->pastikanBisaKelola($soal);

        $materiId = $soal->tkj_materi_id;
        $soal->delete();

        return redirect()->route('guru.tkj.soal.index', $materiId)->with('success', 'Soal dihapus.');
    }

    // ------------------------------------------------------------------
    // BANTUAN
    // ------------------------------------------------------------------

    private function pastikanBisaKelola($model): void
    {
        abort_unless(
            $model->bisaDikelolaOleh(Auth::user()),
            403,
            'Ini dibuat guru lain, jadi hanya pembuatnya yang bisa mengubah atau menghapus.'
        );
    }

    private function semuaMapel()
    {
        return TkjMapel::orderBy('tingkat')->orderBy('urutan')->orderBy('id')->get();
    }

    private function validasiMapel(Request $request): array
    {
        return $request->validate([
            'tingkat'   => ['required', Rule::in(array_keys(TkjMapel::TINGKAT))],
            'nama'      => ['required', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string', 'max:600'],
            'urutan'    => ['nullable', 'integer', 'min:0', 'max:999'],
        ]);
    }

    // Form soal punya 4 kolom pilihan (A-D). Kolom kosong dibuang dan nomor
    // jawaban benar disesuaikan, jadi guru boleh mengisi hanya 2 atau 3 pilihan.
    private function validasiSoal(Request $request): array
    {
        $data = $request->validate([
            'pertanyaan'    => ['required', 'string', 'max:1000'],
            'opsi'          => ['required', 'array', 'size:4'],
            'opsi.*'        => ['nullable', 'string', 'max:300'],
            'jawaban_benar' => ['required', 'integer', 'between:0,3'],
            'penjelasan'    => ['nullable', 'string', 'max:600'],
            'urutan'        => ['nullable', 'integer', 'min:0', 'max:999'],
        ]);

        $opsi = [];
        $jawaban = null;

        foreach ($data['opsi'] as $i => $teks) {
            $teks = trim((string) $teks);
            if ($teks === '') {
                continue;
            }
            if ((int) $i === (int) $data['jawaban_benar']) {
                $jawaban = count($opsi);
            }
            $opsi[] = $teks;
        }

        if (count($opsi) < 2) {
            throw ValidationException::withMessages(['opsi' => 'Isi minimal dua pilihan jawaban.']);
        }
        if ($jawaban === null) {
            throw ValidationException::withMessages(['jawaban_benar' => 'Pilihan yang ditandai benar masih kosong.']);
        }

        $data['opsi'] = $opsi;
        $data['jawaban_benar'] = $jawaban;

        return $data;
    }

    private function validasiMateri(Request $request): array
    {
        return $request->validate([
            'tkj_mapel_id' => ['required', 'exists:tkj_mapel,id'],
            'judul'        => ['required', 'string', 'max:200'],
            'ringkasan'    => ['nullable', 'string', 'max:500'],
            'konten'       => ['nullable', 'string'],
            'video_url'    => ['nullable', 'url', 'max:255'],
            'urutan'       => ['nullable', 'integer', 'min:0', 'max:999'],
            'status'       => ['required', Rule::in(['draft', 'publish'])],
        ]);
    }
}