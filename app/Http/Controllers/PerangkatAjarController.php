<?php

namespace App\Http\Controllers;

use App\Models\PerangkatAjar;
use App\Models\Pengampu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

// RPP dan Modul Ajar di dalam kelas (khusus guru pengampu)
class PerangkatAjarController extends Controller
{
    const TIPE_FILE = 'pdf,doc,docx,ppt,pptx,xls,xlsx,txt,zip,rar';

    // Halaman tambah RPP / Modul Ajar
    public function create(Request $request, Pengampu $pengampu)
    {
        abort_unless($pengampu->guru_id === Auth::id(), 403);

        $jenis = $request->query('jenis') === 'modul_ajar' ? 'modul_ajar' : 'rpp';
        $label = $jenis === 'rpp' ? 'RPP' : 'Modul Ajar';
        $tabKembali = $jenis === 'rpp' ? 'rpp' : 'modul-ajar';

        $pengampu->load(['kelas', 'mapel']);

        return view('guru.perangkat.create', compact('pengampu', 'jenis', 'label', 'tabKembali'));
    }

    // Halaman edit RPP / Modul Ajar
    public function edit(PerangkatAjar $perangkat)
    {
        $this->pastikanMilikGuru($perangkat);

        $perangkat->load(['pengampu.kelas', 'pengampu.mapel']);

        $pengampu = $perangkat->pengampu;
        $label = $perangkat->jenis === 'rpp' ? 'RPP' : 'Modul Ajar';
        $tabKembali = $perangkat->jenis === 'rpp' ? 'rpp' : 'modul-ajar';

        return view('guru.perangkat.edit', compact('perangkat', 'pengampu', 'label', 'tabKembali'));
    }

    public function store(Request $request, Pengampu $pengampu)
    {
        abort_unless($pengampu->guru_id === Auth::id(), 403);

        $validated = $request->validate([
            'jenis' => 'required|in:rpp,modul_ajar',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'file' => 'nullable|file|mimes:' . self::TIPE_FILE . '|max:20480',
        ]);

        $data = [
            'pengampu_id' => $pengampu->id,
            'jenis' => $validated['jenis'],
            'judul' => $validated['judul'],
            'deskripsi' => $validated['deskripsi'] ?? null,
        ];

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $data['file_path'] = $file->store('perangkat-ajar', 'public');
            $data['nama_asli'] = $file->getClientOriginalName();
            $data['ukuran_bytes'] = $file->getSize();
        }

        PerangkatAjar::create($data);

        $label = $validated['jenis'] === 'rpp' ? 'RPP' : 'Modul ajar';

        return redirect()
            ->route('guru.kelas.show', [$pengampu, 'tab' => $validated['jenis'] === 'rpp' ? 'rpp' : 'modul-ajar'])
            ->with('success', $label . ' berhasil ditambahkan.');
    }

    // Ubah judul, keterangan, dan (opsional) ganti file
    public function update(Request $request, PerangkatAjar $perangkat)
    {
        $this->pastikanMilikGuru($perangkat);

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'file' => 'nullable|file|mimes:' . self::TIPE_FILE . '|max:20480',
        ]);

        $data = [
            'judul' => $validated['judul'],
            'deskripsi' => $validated['deskripsi'] ?? null,
        ];

        if ($request->hasFile('file')) {
            $file = $request->file('file');

            if ($perangkat->file_path) {
                Storage::disk('public')->delete($perangkat->file_path);
            }

            $data['file_path'] = $file->store('perangkat-ajar', 'public');
            $data['nama_asli'] = $file->getClientOriginalName();
            $data['ukuran_bytes'] = $file->getSize();
        }

        $perangkat->update($data);

        $label = $perangkat->jenis === 'rpp' ? 'RPP' : 'Modul ajar';

        return redirect()
            ->route('guru.kelas.show', [$perangkat->pengampu_id, 'tab' => $perangkat->jenis === 'rpp' ? 'rpp' : 'modul-ajar'])
            ->with('success', $label . ' berhasil diperbarui.');
    }

    // Buka file langsung di browser (PDF/teks) saat dokumen diklik, bukan diunduh
    public function lihat(PerangkatAjar $perangkat)
    {
        $this->pastikanMilikGuru($perangkat);

        abort_unless($perangkat->file_path && Storage::disk('public')->exists($perangkat->file_path), 404);

        return Storage::disk('public')->response($perangkat->file_path, $perangkat->nama_asli, [], 'inline');
    }

    public function unduh(PerangkatAjar $perangkat)
    {
        $this->pastikanMilikGuru($perangkat);

        abort_unless($perangkat->file_path && Storage::disk('public')->exists($perangkat->file_path), 404);

        return Storage::disk('public')->download($perangkat->file_path, $perangkat->nama_asli);
    }

    public function destroy(PerangkatAjar $perangkat)
    {
        $this->pastikanMilikGuru($perangkat);

        if ($perangkat->file_path) {
            Storage::disk('public')->delete($perangkat->file_path);
        }

        $perangkat->delete();

        return back()->with('success', 'Dokumen dihapus.');
    }

    private function pastikanMilikGuru(PerangkatAjar $perangkat): void
    {
        abort_unless($perangkat->pengampu && $perangkat->pengampu->guru_id === Auth::id(), 403);
    }
}