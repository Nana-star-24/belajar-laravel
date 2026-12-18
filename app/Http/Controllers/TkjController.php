<?php

namespace App\Http\Controllers;

use App\Models\TkjLatihan;
use App\Models\TkjMapel;
use App\Models\TkjMateri;
use App\Models\TkjProgress;
use App\Services\TkjBelajar;
use App\Services\TkjGame;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Jalur Belajar TKJ untuk siswa: kurikulum kelas X, XI, dan XII,
 * latihan soal otomatis, XP, level, dan lencana.
 *
 * Semua di sini berdiri sendiri dan tidak memengaruhi nilai kuis/tugas guru.
 */
class TkjController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $tingkatSaya = TkjBelajar::tingkatDariKelas($user->kelas);

        $tingkat = (int) $request->query('tingkat', $tingkatSaya);
        if (! array_key_exists($tingkat, TkjMapel::TINGKAT)) {
            $tingkat = $tingkatSaya;
        }

        $daftarMapel = TkjMapel::where('tingkat', $tingkat)
            ->orderBy('urutan')->orderBy('id')
            ->with(['materi' => fn ($q) => $q->publish()->withCount('soal')->orderBy('urutan')->orderBy('id')])
            ->get();

        $idSelesai = TkjProgress::where('user_id', $user->id)
            ->where('selesai', true)
            ->pluck('tkj_materi_id')
            ->all();

        // Skor terbaik latihan per materi
        $skorTerbaik = TkjLatihan::where('user_id', $user->id)
            ->groupBy('tkj_materi_id')
            ->selectRaw('tkj_materi_id, max(skor) as terbaik')
            ->pluck('terbaik', 'tkj_materi_id')
            ->all();

        // Jumlah materi & yang sudah selesai per tingkat, untuk label tab
        $totalPerTingkat = DB::table('tkj_materi')
            ->join('tkj_mapel', 'tkj_mapel.id', '=', 'tkj_materi.tkj_mapel_id')
            ->where('tkj_materi.status', 'publish')
            ->groupBy('tkj_mapel.tingkat')
            ->selectRaw('tkj_mapel.tingkat as t, count(*) as n')
            ->pluck('n', 't');

        $selesaiPerTingkat = DB::table('tkj_progress')
            ->join('tkj_materi', 'tkj_materi.id', '=', 'tkj_progress.tkj_materi_id')
            ->join('tkj_mapel', 'tkj_mapel.id', '=', 'tkj_materi.tkj_mapel_id')
            ->where('tkj_progress.user_id', $user->id)
            ->where('tkj_progress.selesai', true)
            ->where('tkj_materi.status', 'publish')
            ->groupBy('tkj_mapel.tingkat')
            ->selectRaw('tkj_mapel.tingkat as t, count(*) as n')
            ->pluck('n', 't');

        $game = TkjGame::ringkasan($user->id);
        $ujian = TkjBelajar::dataUjian($tingkat, $user->id);

        return view('siswa.tkj.index', compact(
            'tingkat', 'tingkatSaya', 'daftarMapel', 'idSelesai', 'skorTerbaik',
            'totalPerTingkat', 'selesaiPerTingkat', 'game', 'ujian'
        ));
    }

    public function materi(TkjMateri $materi)
    {
        // Materi yang masih draft tidak boleh dibuka siswa
        abort_unless($materi->status === 'publish', 404);

        $materi->load('mapel');

        return view('siswa.tkj.materi', array_merge(
            ['materi' => $materi, 'pratinjau' => false],
            TkjBelajar::dataBaca($materi, Auth::id()),
            TkjBelajar::dataLatihan($materi, Auth::id()),
            TkjBelajar::pecahKonten($materi->konten),
        ));
    }

    public function selesai(TkjMateri $materi)
    {
        abort_unless($materi->status === 'publish', 404);

        $userId = Auth::id();
        $levelSebelum = TkjGame::infoLevel(TkjGame::totalXp($userId))['level'];

        TkjProgress::updateOrCreate(
            ['user_id' => $userId, 'tkj_materi_id' => $materi->id],
            ['selesai' => true, 'tanggal_selesai' => now()]
        );

        $xp = TkjGame::beriXp($userId, TkjGame::XP_SELESAI, 'selesai', $materi->id, 'Selesai membaca: ' . $materi->judul);
        $lencana = TkjGame::cekLencana($userId);
        $levelBaru = TkjGame::infoLevel(TkjGame::totalXp($userId));

        $pesan = 'Materi ditandai selesai.';
        if ($xp > 0) {
            $pesan .= " +{$xp} XP.";
        }
        if ($lencana) {
            $pesan .= ' Lencana baru: ' . implode(', ', $lencana) . '.';
        }
        if ($levelBaru['level'] > $levelSebelum) {
            $pesan .= ' Naik level jadi ' . $levelBaru['nama'] . '!';
        }

        return back()->with('success', $pesan);
    }

    // ------------------------------------------------------------------
    // LATIHAN
    // ------------------------------------------------------------------

    public function latihan(TkjMateri $materi)
    {
        abort_unless($materi->status === 'publish', 404);

        $soal = $materi->soal()->orderBy('urutan')->orderBy('id')->get();

        if ($soal->isEmpty()) {
            return redirect()->route('siswa.tkj.materi', $materi)
                ->withErrors(['latihan' => 'Materi ini belum punya soal latihan.']);
        }

        $materi->load('mapel');

        return view('siswa.tkj.latihan', compact('materi', 'soal'));
    }

    public function kirimLatihan(Request $request, TkjMateri $materi)
    {
        abort_unless($materi->status === 'publish', 404);

        $soal = $materi->soal()->orderBy('urutan')->orderBy('id')->get();

        if ($soal->isEmpty()) {
            return redirect()->route('siswa.tkj.materi', $materi)
                ->withErrors(['latihan' => 'Materi ini belum punya soal latihan.']);
        }

        $userId = Auth::id();
        $levelSebelum = TkjGame::infoLevel(TkjGame::totalXp($userId))['level'];

        // Penilaian otomatis: soal yang tidak dijawab dihitung salah
        $jawaban = (array) $request->input('jawaban', []);
        $benar = 0;
        $tersimpan = [];

        foreach ($soal as $s) {
            $pilihan = $jawaban[$s->id] ?? null;
            $pilihan = is_numeric($pilihan) ? (int) $pilihan : null;
            $tersimpan[$s->id] = $pilihan;

            if ($pilihan !== null && $pilihan === (int) $s->jawaban_benar) {
                $benar++;
            }
        }

        $total = $soal->count();
        $skor = (int) round($benar / $total * 100);
        $lulus = $skor >= TkjGame::NILAI_LULUS;

        // XP hanya untuk pencapaian pertama, supaya mengulang latihan tidak bisa dipakai "menambang" XP
        $xp = 0;
        if ($lulus) {
            $xp += TkjGame::beriXp($userId, TkjGame::XP_LULUS, 'lulus', $materi->id, 'Lulus latihan: ' . $materi->judul);
        }
        if ($skor === 100) {
            $xp += TkjGame::beriXp($userId, TkjGame::XP_SEMPURNA, 'sempurna', $materi->id, 'Nilai sempurna: ' . $materi->judul);
        }

        $latihan = TkjLatihan::create([
            'user_id' => $userId,
            'tkj_materi_id' => $materi->id,
            'skor' => $skor,
            'benar' => $benar,
            'total' => $total,
            'lulus' => $lulus,
            'xp_didapat' => $xp,
            'jawaban' => $tersimpan,
        ]);

        $lencana = TkjGame::cekLencana($userId);
        $levelBaru = TkjGame::infoLevel(TkjGame::totalXp($userId));

        return redirect()->route('siswa.tkj.latihan.hasil', $latihan)
            ->with('lencana_baru', $lencana)
            ->with('naik_level', $levelBaru['level'] > $levelSebelum ? $levelBaru['nama'] : null);
    }

    public function hasil(TkjLatihan $latihan)
    {
        abort_unless($latihan->user_id === Auth::id(), 403);

        $materi = $latihan->materi()->with('mapel')->firstOrFail();
        $soal = $materi->soal()->orderBy('urutan')->orderBy('id')->get();

        $jalur = TkjBelajar::dataBaca($materi, Auth::id());
        $game = TkjGame::infoLevel(TkjGame::totalXp(Auth::id()));

        return view('siswa.tkj.hasil', [
            'latihan' => $latihan,
            'materi' => $materi,
            'soal' => $soal,
            'berikutnya' => $jalur['berikutnya'],
            'game' => $game,
            'lencanaBaru' => (array) session('lencana_baru', []),
            'naikLevel' => session('naik_level'),
        ]);
    }
}