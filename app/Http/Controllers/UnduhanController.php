<?php

namespace App\Http\Controllers;

use App\Models\MateriLampiran;
use App\Models\Unduhan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class UnduhanController extends Controller
{
    // Siswa klik file di halaman materi -> dicatat ke riwayat unduhan, lalu file diunduh
    public function unduh(Request $request, MateriLampiran $lampiran)
    {
        if (! Storage::disk('public')->exists($lampiran->path)) {
            abort(404, 'File tidak ditemukan.');
        }

        // ?lihat=1 (tombol Buka): tampilkan langsung di tab baru, tidak dihitung sebagai unduhan
        if ($request->boolean('lihat') && $lampiran->bisaDibuka()) {
            return Storage::disk('public')->response($lampiran->path, $lampiran->nama_asli);
        }

        $unduhan = Unduhan::where('user_id', Auth::id())
            ->where('materi_lampiran_id', $lampiran->id)
            ->first();

        if ($unduhan) {
            // Sudah pernah diunduh sebelumnya -> tambah hitungan & pindah ke paling atas
            $unduhan->increment('jumlah_unduh');
        } else {
            Unduhan::create([
                'user_id' => Auth::id(),
                'materi_lampiran_id' => $lampiran->id,
                'materi_id' => $lampiran->materi_id,
                'nama_file' => $lampiran->nama_asli,
                'ekstensi' => $lampiran->ekstensi,
                'ukuran_bytes' => $lampiran->ukuran_bytes,
            ]);
        }

        return Storage::disk('public')->download($lampiran->path, $lampiran->nama_asli);
    }

    // Halaman "Unduhan": daftar semua file yang pernah diunduh siswa ini
    public function index()
    {
        $unduhan = Unduhan::where('user_id', Auth::id())
            ->with(['lampiran', 'kuisLampiran', 'jawabanFile', 'perangkat', 'materi', 'kuis'])
            ->latest('updated_at')
            ->paginate(15);

        return view('siswa.unduhan.index', compact('unduhan'));
    }

    // Hapus satu file dari riwayat unduhan siswa (filenya sendiri tidak ikut terhapus)
    public function destroy(Unduhan $unduhan)
    {
        abort_unless((int) $unduhan->user_id === (int) Auth::id(), 403);

        $nama = $unduhan->nama_file;
        $unduhan->delete();

        // Kartu notifikasi di tengah layar (partial siswa.kuis._notif-jawaban)
        return back()->with('notif_jawaban', [
            'tipe' => 'hapus',
            'judul' => 'File dihapus',
            'pesan' => $nama . ' sudah dihapus dari riwayat unduhan.',
        ]);
    }
}