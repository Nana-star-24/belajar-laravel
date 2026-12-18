<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use App\Models\DiskusiPesan;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DiskusiController extends Controller
{
    // Tampilkan ruang diskusi UMUM kelas (bukan per materi). $kelasId opsional (dipakai guru kalau punya >1 kelas)
    public function index(Request $request)
    {
        $user = Auth::user();
        $kelas = $this->kelasAktif($user, $request->query('kelas'));

        if (! $kelas) {
            return view('diskusi.kosong');
        }

        $pesan = DiskusiPesan::with('user')
            ->where('kelas_id', $kelas->id)
            ->whereNull('materi_id')
            ->orderBy('created_at')
            ->get();

        $daftarKelasGuru = $user->isGuru() ? $this->kelasGuru($user) : collect();

        return view('diskusi.index', compact('kelas', 'pesan', 'daftarKelasGuru'));
    }

    // Kirim pesan baru. Kalau request punya 'materi_id', pesan masuk ke thread materi itu,
    // kalau tidak, masuk ke diskusi umum kelas (perilaku lama).
    public function kirim(Request $request)
    {
        $user = Auth::user();
        $kelas = $this->kelasAktif($user, $request->input('kelas_id'));

        abort_if(! $kelas, 403, 'Kamu tidak punya akses ke kelas ini.');

        $validated = $request->validate([
            'pesan' => 'required|string|max:2000',
            'materi_id' => 'nullable|exists:materi,id',
        ]);

        DiskusiPesan::create([
            'kelas_id' => $kelas->id,
            'materi_id' => $validated['materi_id'] ?? null,
            'user_id' => $user->id,
            'pesan' => $validated['pesan'],
        ]);

        // Notif ke pihak lain di kelas: kalau yang kirim siswa, notif ke guru; kalau guru, notif ke semua siswa
        $tujuanIds = $user->isSiswa()
            ? $kelas->siswa()->where('id', '!=', $user->id)->pluck('id')->push($kelas->guru_id)
            : $kelas->siswa()->pluck('id');

        Notifikasi::kirimKeBanyak(
            $tujuanIds,
            'Pesan baru di diskusi kelas',
            $user->name . ': ' . str($validated['pesan'])->limit(60),
            route('diskusi.index'),
            'diskusi'
        );

        return back();
    }

    // Dipanggil lewat JavaScript (polling) buat ambil pesan baru tanpa reload halaman.
    // Dipakai baik oleh diskusi umum maupun diskusi per materi (bedanya cuma parameter materi_id).
    public function pesanBaru(Request $request)
    {
        $user = Auth::user();
        $kelas = $this->kelasAktif($user, $request->query('kelas'));

        abort_if(! $kelas, 403);

        $materiId = $request->query('materi_id');
        $setelahId = (int) $request->query('setelah_id', 0);

        $pesan = $this->ruang($kelas->id, $materiId)
            ->with('user')
            ->where('id', '>', $setelahId)
            ->orderBy('created_at')
            ->get()
            ->map(fn ($p) => [
                'id' => $p->id,
                'nama' => $p->user->name,
                'role' => $p->user->role,
                'pesan' => $p->pesan,
                'punya_saya' => $p->user_id === $user->id,
                'bisa_hapus' => $p->user_id === $user->id || $user->isGuru(),
                'waktu' => $p->created_at->translatedFormat('H:i'),
            ]);

        // Daftar id yang MASIH ada di ruang ini, supaya pesan yang dihapus orang lain
        // ikut hilang di layar. Query ini sengaja SETELAH query pesan di atas, jadi pesan
        // yang masuk di antara dua query tidak akan dianggap "terhapus" oleh klien.
        $idAda = $this->ruang($kelas->id, $materiId)->pluck('id');

        return response()->json([
            'pesan' => $pesan,
            'ids' => $idAda,
        ]);
    }

    // Hapus satu atau beberapa pesan terpilih sekaligus (mode pilih ala WhatsApp).
    // Pemilik pesan boleh menghapus pesannya sendiri; guru (pengampu kelas tsb) boleh
    // menghapus pesan siapa pun di kelasnya. Pesan yang tidak boleh dihapus dilewati.
    public function hapusTerpilih(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'ids' => 'required|array|min:1|max:200',
            'ids.*' => 'integer',
        ]);

        $pesan = DiskusiPesan::whereIn('id', $validated['ids'])->get();

        // Sudah terhapus semua (misal guru baru saja mengosongkan chat): anggap berhasil
        if ($pesan->isEmpty()) {
            return $request->wantsJson()
                ? response()->json(['ok' => true, 'jumlah' => 0])
                : back();
        }

        $kelasGuruIds = $user->isGuru() ? $this->kelasGuru($user)->pluck('id') : collect();

        $idBoleh = $pesan
            ->filter(fn ($p) => $p->user_id === $user->id || $kelasGuruIds->contains($p->kelas_id))
            ->pluck('id');

        abort_if($idBoleh->isEmpty(), 403, 'Kamu tidak boleh menghapus pesan ini.');

        $jumlah = DiskusiPesan::whereIn('id', $idBoleh)->delete();

        return $request->wantsJson()
            ? response()->json(['ok' => true, 'jumlah' => $jumlah])
            : back();
    }

    // Hapus semua pesan di satu ruang (diskusi umum kelas, atau thread satu materi kalau ada materi_id).
    // Guru: menghapus SEMUA pesan di ruang itu. Siswa: hanya menghapus pesan miliknya sendiri.
    public function hapusSemua(Request $request)
    {
        $user = Auth::user();
        $kelas = $this->kelasAktif($user, $request->input('kelas_id'));

        abort_if(! $kelas, 403, 'Kamu tidak punya akses ke kelas ini.');

        $validated = $request->validate([
            'materi_id' => 'nullable|exists:materi,id',
        ]);

        $query = $this->ruang($kelas->id, $validated['materi_id'] ?? null);

        if (! $user->isGuru()) {
            $query->where('user_id', $user->id);
        }

        $jumlah = $query->delete();

        return $request->wantsJson()
            ? response()->json(['ok' => true, 'jumlah' => $jumlah])
            : back();
    }

    // Query dasar "satu ruang diskusi": umum (materi_id null) atau thread satu materi
    private function ruang(int $kelasId, $materiId = null)
    {
        return DiskusiPesan::where('kelas_id', $kelasId)
            ->where(function ($q) use ($materiId) {
                $materiId ? $q->where('materi_id', $materiId) : $q->whereNull('materi_id');
            });
    }

    // Tentukan kelas mana yang aktif dilihat, sekaligus cek hak akses
    private function kelasAktif($user, $kelasIdDipilih = null): ?Kelas
    {
        if ($user->isSiswa()) {
            return $user->kelas; // siswa cuma bisa lihat kelasnya sendiri
        }

        // Guru: kalau ada kelas dipilih, pastikan itu benar kelas yang dia ampu
        $daftar = $this->kelasGuru($user);

        if ($kelasIdDipilih) {
            return $daftar->firstWhere('id', (int) $kelasIdDipilih);
        }

        return $daftar->first();
    }

    // Semua kelas guru: yang dia buat DAN yang dia gabung sebagai pengampu
    private function kelasGuru($user)
    {
        return Kelas::whereIn('id', $user->pengampu()->pluck('kelas_id'))
            ->orWhere('guru_id', $user->id)
            ->orderBy('nama_kelas')
            ->get();
    }
}