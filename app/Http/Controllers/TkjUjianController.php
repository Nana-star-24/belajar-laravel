<?php

namespace App\Http\Controllers;

use App\Models\TkjMapel;
use App\Models\TkjSoal;
use App\Models\TkjUjian;
use App\Services\TkjBelajar;
use App\Services\TkjGame;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Ujian semester Jalur Belajar TKJ: satu ujian per tingkat (X, XI, XII) yang menguji
 * semua materi di tingkat itu. Terbuka setelah semua materinya ditandai selesai.
 *
 * Berdiri sendiri dan tidak masuk nilai kelas dari guru.
 */
class TkjUjianController extends Controller
{
    public function tampil(int $tingkat)
    {
        abort_unless(isset(TkjMapel::TINGKAT[$tingkat]), 404);

        $data = TkjBelajar::dataUjian($tingkat, Auth::id());

        if (! $data['terbuka']) {
            return redirect()->route('siswa.tkj.index', ['tingkat' => $tingkat])
                ->withErrors(['ujian' => 'Ujian semester terbuka setelah semua materi kelas ' . TkjMapel::TINGKAT[$tingkat] . ' kamu tandai selesai.']);
        }

        $soal = TkjBelajar::pilihSoalUjian($tingkat, TkjGame::SOAL_UJIAN);

        return view('siswa.tkj.ujian', compact('tingkat', 'soal', 'data'));
    }

    public function kirim(Request $request, int $tingkat)
    {
        abort_unless(isset(TkjMapel::TINGKAT[$tingkat]), 404);

        $userId = Auth::id();
        $data = TkjBelajar::dataUjian($tingkat, $userId);

        if (! $data['terbuka']) {
            return redirect()->route('siswa.tkj.index', ['tingkat' => $tingkat])
                ->withErrors(['ujian' => 'Ujian semester belum terbuka.']);
        }

        // Soal yang dikerjakan harus benar-benar soal tingkat ini
        $ids = collect((array) $request->input('soal_ids', []))
            ->filter(fn ($v) => is_numeric($v))
            ->map(fn ($v) => (int) $v)
            ->unique()
            ->values();

        $soal = TkjSoal::whereIn('id', $ids)
            ->whereHas('materi', fn ($q) => $q->publish()
                ->whereHas('mapel', fn ($m) => $m->where('tingkat', $tingkat)))
            ->get()
            ->keyBy('id');

        $urut = $ids->filter(fn ($id) => $soal->has($id))->values();

        if ($urut->count() !== $data['jumlahSoal']) {
            return redirect()->route('siswa.tkj.ujian', $tingkat)
                ->withErrors(['ujian' => 'Soal ujian tidak lengkap, silakan mulai ulang.']);
        }

        $levelSebelum = TkjGame::infoLevel(TkjGame::totalXp($userId))['level'];

        // Penilaian otomatis: soal yang tidak dijawab dihitung salah
        $jawaban = (array) $request->input('jawaban', []);
        $benar = 0;
        $tersimpan = [];

        foreach ($urut as $id) {
            $pilihan = $jawaban[$id] ?? null;
            $pilihan = is_numeric($pilihan) ? (int) $pilihan : null;
            $tersimpan[$id] = $pilihan;

            if ($pilihan !== null && $pilihan === (int) $soal[$id]->jawaban_benar) {
                $benar++;
            }
        }

        $total = $urut->count();
        $skor = (int) round($benar / $total * 100);
        $lulus = $skor >= TkjGame::NILAI_LULUS;
        $label = 'kelas ' . TkjMapel::TINGKAT[$tingkat];

        // XP hanya untuk pencapaian pertama di tiap tingkat
        $xp = 0;
        if ($lulus) {
            $xp += TkjGame::beriXp($userId, TkjGame::XP_UJIAN, 'ujian', $tingkat, 'Lulus ujian semester ' . $label);
        }
        if ($skor >= TkjGame::NILAI_UNGGUL_UJIAN) {
            $xp += TkjGame::beriXp($userId, TkjGame::XP_UJIAN_UNGGUL, 'ujian-unggul', $tingkat, 'Nilai unggul ujian semester ' . $label);
        }

        $ujian = TkjUjian::create([
            'user_id' => $userId,
            'tingkat' => $tingkat,
            'skor' => $skor,
            'benar' => $benar,
            'total' => $total,
            'lulus' => $lulus,
            'xp_didapat' => $xp,
            'soal_ids' => $urut->all(),
            'jawaban' => $tersimpan,
        ]);

        $lencana = TkjGame::cekLencana($userId);
        $levelBaru = TkjGame::infoLevel(TkjGame::totalXp($userId));

        return redirect()->route('siswa.tkj.ujian.hasil', $ujian)
            ->with('lencana_baru', $lencana)
            ->with('naik_level', $levelBaru['level'] > $levelSebelum ? $levelBaru['nama'] : null);
    }

    public function hasil(TkjUjian $ujian)
    {
        abort_unless($ujian->user_id === Auth::id(), 403);

        $soal = TkjSoal::with('materi.mapel')
            ->whereIn('id', $ujian->soal_ids)
            ->get()
            ->keyBy('id');

        $urut = collect($ujian->soal_ids)->filter(fn ($id) => $soal->has($id))
            ->map(fn ($id) => $soal[$id])->values();

        // Rekap per materi: materi mana yang masih lemah
        $rekap = $urut->groupBy('tkj_materi_id')->map(function ($daftar) use ($ujian) {
            $benar = $daftar->filter(function ($s) use ($ujian) {
                $p = $ujian->jawaban[$s->id] ?? null;

                return $p !== null && (int) $p === (int) $s->jawaban_benar;
            })->count();

            return [
                'materi' => $daftar->first()->materi,
                'benar' => $benar,
                'total' => $daftar->count(),
                'persen' => (int) round($benar / $daftar->count() * 100),
            ];
        })->sortBy('persen')->values();

        return view('siswa.tkj.ujian-hasil', [
            'ujian' => $ujian,
            'soal' => $urut,
            'rekap' => $rekap,
            'game' => TkjGame::infoLevel(TkjGame::totalXp(Auth::id())),
            'lencanaBaru' => (array) session('lencana_baru', []),
            'naikLevel' => session('naik_level'),
        ]);
    }
}
