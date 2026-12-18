<?php

namespace App\Http\Controllers;

use App\Models\TkjArena;
use App\Services\ArenaGame;
use App\Services\TkjGame;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ArenaController extends Controller
{
    public function index()
    {
        $uid = Auth::id();
        $riwayat = TkjArena::where('user_id', $uid)->get(['game', 'level', 'skor', 'lulus'])->groupBy('game');

        $rekap = [];
        foreach (ArenaGame::GAME as $kode => $g) {
            $baris = $riwayat->get($kode, collect());
            $rekap[$kode] = [
                'main'     => $baris->count(),
                'terbaik'  => (int) $baris->max('skor'),
                // Kartu TKJ: skor > 0 berarti semua pasangan ketemu, jadi levelnya sudah selesai
                'lulus'    => $baris->filter(fn ($b) => $b->lulus || ($kode === 'port' && $b->skor > 0))->pluck('level')->unique()->count(),
            ];
        }

        return view('siswa.arena.index', [
            'game'  => ArenaGame::GAME,
            'rekap' => $rekap,
            'level' => TkjGame::infoLevel(TkjGame::totalXp($uid)),
        ]);
    }

    public function main(string $game)
    {
        $uid = Auth::id();
        $info = ArenaGame::GAME[$game];

        $lulusLevel = TkjArena::where('user_id', $uid)->where('game', $game)
            ->where(function ($q) use ($game) {
                $q->where('lulus', true);
                // Kartu TKJ: skor > 0 berarti semua pasangan ketemu (level selesai), walau skornya di bawah 70
                if ($game === 'port') {
                    $q->orWhere('skor', '>', 0);
                }
            })
            ->distinct()->pluck('level')->map(fn ($l) => (int) $l)->values();

        // Cari Kata TKJ punya tampilan sendiri dan rekor waktu per level
        if ($game === 'kata') {
            $terbaik = TkjArena::where('user_id', $uid)->where('game', 'kata')->where('lulus', true)
                ->whereNotNull('waktu_detik')
                ->selectRaw('level, MIN(waktu_detik) as t')->groupBy('level')
                ->get()->pluck('t', 'level')->map(fn ($t) => (int) $t);

            return view('siswa.arena.kata', [
                'info'       => $info,
                'lulusLevel' => $lulusLevel,
                'terbaik'    => $terbaik,
            ]);
        }

        // TKJ Memory Quest (kartu memori) juga punya tampilan layar penuh sendiri: peta level, skor terbaik, dan bintang
        if ($game === 'port') {
            return view('siswa.arena.kartu', [
                'info'        => $info,
                'lulusLevel'  => $lulusLevel,
                'levelInfo'   => ArenaGame::portLevelInfo(),
                'skorTerbaik' => TkjArena::where('user_id', $uid)->where('game', $game)->selectRaw('level, MAX(skor) as s')
                    ->groupBy('level')->pluck('s', 'level')->map(fn ($v) => (int) $v)->all(),
            ]);
        }

        return view('siswa.arena.main', [
            'kode'        => $game,
            'info'        => $info,
            'lulusLevel'  => $lulusLevel,
            'levelInfo'   => [],
            'skorTerbaik' => [],
        ]);
    }

    // Membuat soal baru. Kuncinya disimpan di session, tidak dikirim ke browser.
    public function mulai(Request $request, string $game): JsonResponse
    {
        $maks = ArenaGame::GAME[$game]['level'];
        $level = (int) $request->input('level', 1);
        abort_unless($level >= 1 && $level <= $maks, 422, 'Level tidak dikenal.');

        [$klien, $kunci] = ArenaGame::mulai($game, $level);

        $request->session()->put("arena.$game", [
            'kunci' => $kunci,
            'level' => $level,
            'mulai' => now()->timestamp,
        ]);

        return response()->json($klien);
    }

    // Cari Kata: mengecek satu pilihan huruf (dari sel awal ke sel akhir).
    public function kataCek(Request $request): JsonResponse
    {
        $sesi = $request->session()->get('arena.kata');
        if (! $sesi) {
            return response()->json(['pesan' => 'Permainan belum dimulai. Mulai lagi ya.'], 422);
        }

        $v = $this->validasi($request, [
            'r1' => 'required|integer', 'c1' => 'required|integer',
            'r2' => 'required|integer', 'c2' => 'required|integer',
        ]);
        if ($v instanceof JsonResponse) {
            return $v;
        }

        $hasil = ArenaGame::kataCek($sesi['kunci'], (int) $v['r1'], (int) $v['c1'], (int) $v['r2'], (int) $v['c2']);
        $request->session()->put('arena.kata', $sesi);

        return response()->json($hasil);
    }

    // Cari Kata: petunjuk membuka satu huruf (mengurangi skor).
    public function kataBantu(Request $request): JsonResponse
    {
        $sesi = $request->session()->get('arena.kata');
        if (! $sesi) {
            return response()->json(['pesan' => 'Permainan belum dimulai. Mulai lagi ya.'], 422);
        }

        $v = $this->validasi($request, ['tipe' => 'required|in:huruf']);
        if ($v instanceof JsonResponse) {
            return $v;
        }

        $hasil = ArenaGame::kataBantu($sesi['kunci']);
        $request->session()->put('arena.kata', $sesi);

        return response()->json($hasil);
    }

    // Menilai jawaban di server, mencatat hasil, lalu memberi XP dan lencana.
    public function selesai(Request $request, string $game): JsonResponse
    {
        $sesi = $request->session()->get("arena.$game");

        if (! $sesi) {
            return response()->json(['pesan' => 'Permainan belum dimulai atau sudah selesai. Mulai lagi ya.'], 422);
        }

        $v = $this->validasi($request, ['jawaban' => 'present|array|max:400']);
        if ($v instanceof JsonResponse) {
            return $v;
        }

        // Waktu sebenarnya sejak permainan dimulai (jam server). Dipakai level berbatas waktu di Kartu TKJ.
        $server = max(0, now()->timestamp - $sesi['mulai']);
        $kunci = $sesi['kunci'];
        if ($game === 'port') {
            $kunci['detik'] = $server;
        }

        $hasil = ArenaGame::nilai($game, $kunci, $v['jawaban']);
        $request->session()->forget("arena.$game");

        $uid = Auth::id();
        $info = ArenaGame::GAME[$game];
        $level = (int) $sesi['level'];

        // Waktu tercatat dari server. Cari Kata boleh melaporkan waktu aktif (tanpa jeda),
        // tapi tidak pernah lebih lama dari waktu sebenarnya sejak permainan dimulai.
        $waktu = $server;
        $rekor = false;

        if ($game === 'kata') {
            $klien = $v['jawaban'][0] ?? null;
            $waktu = is_numeric($klien) ? max(0, min((int) $klien, $server)) : $server;

            if ($hasil['lulus']) {
                $lama = TkjArena::where('user_id', $uid)->where('game', 'kata')->where('level', $level)
                    ->where('lulus', true)->whereNotNull('waktu_detik')->min('waktu_detik');
                $rekor = $lama === null || $waktu < $lama;
            }
        }
        $waktu = min(65535, $waktu);

        TkjArena::create([
            'user_id'     => $uid,
            'game'        => $game,
            'level'       => $level,
            'skor'        => $hasil['skor'],
            'lulus'       => $hasil['lulus'],
            'waktu_detik' => $waktu,
            'detail'      => ['ringkas' => $hasil['ringkas']],
        ]);

        // XP hanya diberikan sekali per (game, level) dan sekali untuk bonus sempurna
        $xp = 0;
        if ($hasil['lulus']) {
            $label = $info['level'] > 1 ? "{$info['nama']} level $level" : $info['nama'];
            $xp += TkjGame::beriXp($uid, $info['xp'], "arena-$game", $level, $label);
        }
        if ($info['sempurna'] !== null && $hasil['skor'] >= $info['sempurna']) {
            $urut = $info['urut'];
            $xp += TkjGame::beriXp($uid, ArenaGame::XP_SEMPURNA, 'arena-sempurna', $urut, "Bonus sempurna {$info['nama']}");
        }

        return response()->json($hasil + [
            'xp'          => $xp,
            'lencanaBaru' => TkjGame::cekLencana($uid),
            'level'       => TkjGame::infoLevel(TkjGame::totalXp($uid)),
            'waktu'       => $waktu,
            'rekor'       => $rekor,
        ]);
    }

    /**
     * Validasi yang selalu membalas JSON 422. Aplikasi ini hanya merender JSON untuk alamat api/*,
     * jadi $request->validate() akan mengalihkan (302) dan tidak cocok untuk panggilan fetch dari game.
     */
    private function validasi(Request $request, array $aturan): array|JsonResponse
    {
        $validator = Validator::make($request->all(), $aturan);

        if ($validator->fails()) {
            return response()->json(['pesan' => 'Data yang dikirim tidak valid.', 'galat' => $validator->errors()], 422);
        }

        return $validator->validated();
    }
}