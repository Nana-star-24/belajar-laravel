@extends('layouts.app')
@section('title', 'Cari Kata TKJ - Arena Game')
@section('page-title', 'Arena Game')

@php
    $cfg = [
        'csrf'         => csrf_token(),
        'urlMulai'     => route('siswa.arena.mulai', 'kata'),
        'urlSelesai'   => route('siswa.arena.selesai', 'kata'),
        'urlCek'       => route('siswa.arena.kata.cek'),
        'urlBantu'     => route('siswa.arena.kata.bantu'),
        'urlArena'     => route('siswa.arena.index'),
        'levels'       => \App\Services\ArenaGame::kataLevelInfo(),
        'lulus'        => $lulusLevel,
        'terbaik'      => $terbaik,
        'xp'           => $info['xp'],
        'bonus'        => \App\Services\ArenaGame::XP_SEMPURNA,
        'nilaiLulus'   => \App\Services\ArenaGame::NILAI_LULUS,
        'penaltiHuruf' => \App\Services\ArenaGame::KATA_PENALTI_HURUF,
    ];
@endphp

@section('content')
<style>
/* Layar penuh: game menutupi seluruh jendela browser (sidebar dan header aplikasi disembunyikan) */
html.kt-penuh,html.kt-penuh body{overflow:hidden!important}
.kt-wrap{position:fixed;inset:0;z-index:9990}
.kt-top{position:absolute;top:12px;left:16px;right:16px;z-index:60;display:flex;align-items:center;justify-content:space-between;pointer-events:none}
.kt-top>*{pointer-events:auto}
.kt-exit{display:inline-flex;align-items:center;padding:10px 16px;border-radius:999px;background:rgba(20,5,50,.45);color:#fff;font-weight:800;font-size:12px;letter-spacing:.08em;
  text-decoration:none;box-shadow:0 3px 0 rgba(0,0,0,.25);transition:background .15s}
.kt-exit:hover{background:rgba(20,5,50,.68)}
.kt-scroll{position:absolute;inset:0;z-index:1;overflow:auto;padding:68px 30px 24px;-webkit-overflow-scrolling:touch}
.kt-stage{--c1:#8b2fe0;--c2:#4f46e5;--c3:#0ea5e9;--c4:#ec4899;--grid:#2b1068;
  position:absolute;inset:0;overflow:hidden;color:#fff;
  font-family:system-ui,-apple-system,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif;
  background:linear-gradient(125deg,var(--c1),var(--c2),var(--c3),var(--c4),var(--c1));background-size:300% 300%;
  animation:kt-bg 24s ease-in-out infinite}
/* tiap level punya tema warna sendiri */
.kt-stage[data-tema="2"]{--c1:#059669;--c2:#0ea5e9;--c3:#7c3aed;--c4:#db2777;--grid:#0b3b4a}
.kt-stage[data-tema="3"]{--c1:#ea580c;--c2:#db2777;--c3:#7c3aed;--c4:#2563eb;--grid:#4a1a4d}
.kt-stage[data-tema="4"]{--c1:#dc2626;--c2:#9333ea;--c3:#4f46e5;--c4:#0891b2;--grid:#3b1030}
.kt-stage::after{content:"";position:absolute;inset:0;pointer-events:none;background:radial-gradient(ellipse at 50% 38%,rgba(255,255,255,.12),rgba(20,0,50,.34) 100%)}
.kt-menu,#kt-game{position:relative;z-index:1}
.kt-fx{position:absolute;inset:0;overflow:hidden;pointer-events:none;z-index:0}
.kt-fx i{position:absolute;bottom:-70px;font-style:normal;opacity:.3;animation:kt-naik linear infinite}
.kt-blob{position:absolute;border-radius:50%;animation:kt-ambang 14s ease-in-out infinite alternate}
.kt-blob.b1{width:340px;height:340px;left:-90px;top:-80px;background:radial-gradient(circle,rgba(244,114,182,.55),transparent 68%)}
.kt-blob.b2{width:380px;height:380px;right:-110px;bottom:-110px;background:radial-gradient(circle,rgba(34,211,238,.5),transparent 68%);animation-delay:-5s}
.kt-blob.b3{width:260px;height:260px;right:18%;top:-70px;background:radial-gradient(circle,rgba(253,224,71,.38),transparent 68%);animation-delay:-9s}
.kt-tools{display:flex;gap:8px}
.kt-tool{display:flex;align-items:center;justify-content:center;width:40px;height:40px;border:0;border-radius:50%;cursor:pointer;font-size:18px;color:#fff;
  background:rgba(20,5,50,.42);box-shadow:0 3px 0 rgba(0,0,0,.25);position:relative;transition:transform .1s,background .15s}
.kt-tool:hover{background:rgba(20,5,50,.62)}.kt-tool:active{transform:translateY(2px)}
.kt-tool.off{opacity:.65}.kt-tool.off::after{content:"";position:absolute;width:26px;height:3px;border-radius:2px;background:#fda4af;transform:rotate(-45deg)}
.kt-lvl{display:inline-block;margin-top:10px;padding:4px 12px;border-radius:999px;background:#fde047;color:#3b0764;font-weight:900;font-size:12px;letter-spacing:.06em;box-shadow:0 2px 0 rgba(0,0,0,.25)}
.kt-pilih{font-size:12px;font-weight:900;letter-spacing:.14em;color:rgba(255,255,255,.85);margin:2px 0 -4px;text-shadow:0 1px 2px rgba(0,0,0,.4)}
.kt-stage::before{content:"";position:absolute;inset:0;opacity:.13;pointer-events:none;
  background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='170' height='170'%3E%3Cg fill='none' stroke='white' stroke-width='1.5'%3E%3Ccircle cx='22' cy='24' r='6'/%3E%3Ccircle cx='128' cy='52' r='6'/%3E%3Ccircle cx='66' cy='140' r='6'/%3E%3Cpath d='M22 24L128 52L66 140Z'/%3E%3C/g%3E%3C/svg%3E")}
.kt-stage [hidden]{display:none!important}
.kt-stage button{font-family:inherit}

/* Logo */
.kt-logo{display:inline-flex;flex-direction:column;align-items:flex-start;gap:4px;user-select:none}
.kt-logo-top{display:flex;align-items:center;gap:8px;font-weight:900;font-size:46px;line-height:.95;letter-spacing:.02em;color:#fff;
  -webkit-text-stroke:2px #2b0a4d;paint-order:stroke fill;text-shadow:0 4px 0 #2b0a4d}
.kt-logo svg{width:50px;height:50px;flex:none;filter:drop-shadow(0 3px 0 #2b0a4d)}
.kt-pill{display:inline-block;padding:3px 16px 4px;border-radius:999px;background:#fde047;color:#3b0764;font-weight:900;font-size:19px;letter-spacing:.06em;
  border:3px solid #2b0a4d;box-shadow:0 3px 0 #2b0a4d}
.kt-logo.kecil .kt-logo-top{font-size:36px}.kt-logo.kecil svg{width:40px;height:40px}.kt-logo.kecil .kt-pill{font-size:15px}

/* Menu */
.kt-menu{position:relative;display:flex;flex-direction:column;align-items:center;gap:16px;text-align:center;padding:6px 0 4px;max-width:1040px;margin:0 auto;justify-content:center;min-height:calc(100vh - 100px);min-height:calc(100dvh - 100px)}
.kt-sub{max-width:560px;font-size:14px;line-height:1.55;color:rgba(255,255,255,.95);text-shadow:0 1px 2px rgba(0,0,0,.4)}
.kt-levels{display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:14px;width:100%;margin-top:4px}
.kt-lv{display:flex;flex-direction:column;align-items:flex-start;gap:3px;text-align:left;padding:16px;border-radius:20px;color:#fff;cursor:pointer;
  background:rgba(25,6,60,.34);border:3px solid transparent;transition:transform .12s,background .12s;backdrop-filter:blur(2px)}
.kt-lv:hover{background:rgba(25,6,60,.46);transform:translateY(-2px)}
.kt-lv.on{border-color:#fde047;background:rgba(25,6,60,.55);box-shadow:0 0 0 4px rgba(253,224,71,.18)}
.kt-lv b{font-size:16px;font-weight:800}.kt-lv small{font-size:12px;color:rgba(255,255,255,.8)}
.kt-lvl-pill{display:inline-block;padding:3px 12px;border-radius:999px;background:#fde047;color:#3b0764;font-weight:900;font-size:12px;letter-spacing:.08em;margin-bottom:7px;box-shadow:0 2px 0 rgba(0,0,0,.25)}
.kt-info{font-size:12px;color:rgba(255,255,255,.88);text-shadow:0 1px 2px rgba(0,0,0,.4)}

/* Tombol hijau 3D */
.kt-btn{display:flex;align-items:center;gap:10px;width:100%;margin-top:10px;padding:8px 16px 8px 8px;border:0;border-radius:999px;color:#fff;cursor:pointer;
  text-align:left;font-weight:900;letter-spacing:.05em;font-size:14px;line-height:1.1;text-shadow:0 2px 0 rgba(0,0,0,.25);
  background:linear-gradient(#7cf0a8,#22c55e);box-shadow:0 5px 0 #15803d,0 9px 14px rgba(0,0,0,.28);transition:transform .08s,box-shadow .08s,filter .15s}
.kt-btn:hover{filter:brightness(1.06)}
.kt-btn:active:not([disabled]){transform:translateY(4px);box-shadow:0 1px 0 #15803d,0 3px 6px rgba(0,0,0,.28)}
.kt-btn[disabled]{filter:grayscale(.85);opacity:.55;cursor:not-allowed}
.kt-btn small{display:block;margin-top:3px;font-size:10.5px;font-weight:700;letter-spacing:.02em;opacity:.9;text-shadow:none}
.kt-ic{display:flex;align-items:center;justify-content:center;flex:none;width:36px;height:36px;border-radius:50%;background:#fff;color:#15803d;font-size:17px;text-shadow:none}
.kt-btn.merah{background:linear-gradient(#fda4af,#f43f5e);box-shadow:0 5px 0 #be123c,0 9px 14px rgba(0,0,0,.28)}.kt-btn.merah .kt-ic{color:#be123c}
.kt-btn.merah:active:not([disabled]){box-shadow:0 1px 0 #be123c,0 3px 6px rgba(0,0,0,.28)}
.kt-btn.kuning{background:linear-gradient(#fde68a,#f59e0b);box-shadow:0 5px 0 #b45309,0 9px 14px rgba(0,0,0,.28)}.kt-btn.kuning .kt-ic{color:#b45309}
.kt-btn.kuning:active:not([disabled]){box-shadow:0 1px 0 #b45309,0 3px 6px rgba(0,0,0,.28)}
.kt-btn.biru{background:linear-gradient(#93c5fd,#3b82f6);box-shadow:0 5px 0 #1d4ed8,0 9px 14px rgba(0,0,0,.28)}.kt-btn.biru .kt-ic{color:#1d4ed8}
.kt-btn.biru:active:not([disabled]){box-shadow:0 1px 0 #1d4ed8,0 3px 6px rgba(0,0,0,.28)}
.kt-btn.besar{max-width:300px;justify-content:center;font-size:20px;padding:10px 24px 10px 10px;margin-top:6px}

/* Layar bermain */
.kt-play{position:relative;display:grid;grid-template-columns:minmax(250px,310px) minmax(0,1fr) minmax(210px,250px);gap:24px;align-items:center;min-height:calc(100vh - 100px);min-height:calc(100dvh - 100px)}
.kt-words{display:flex;flex-direction:column;gap:6px;margin-top:14px;max-height:calc(100vh - 270px);max-height:calc(100dvh - 270px);overflow-y:auto;padding-right:4px}
.kt-c{display:flex;gap:9px;padding:8px 9px;border-radius:12px;font-size:13px;line-height:1.38;color:#fff;background:rgba(0,0,0,.2);border:2px solid transparent;transition:background .2s,border-color .2s}
.kt-c small{display:block;margin-top:3px;font-size:11px;font-weight:700;opacity:.65}
.kt-c.done{background:rgba(34,197,94,.22);border-color:rgba(74,222,128,.55)}
.kt-c.done>div>span{opacity:.75}
.kt-c b{display:block;margin-top:3px;font-size:15px;font-weight:900;letter-spacing:.05em}
.kt-no{flex:none;display:flex;align-items:center;justify-content:center;width:24px;height:24px;border-radius:50%;background:#fde047;color:#3b0764;font-weight:900;font-size:12px}

.kt-board{position:relative;padding:10px;border-radius:24px;background:#fff;box-shadow:0 8px 0 rgba(0,0,0,.2),0 18px 30px rgba(0,0,0,.25);width:min(100%,calc(100vh - 110px));width:min(100%,calc(100dvh - 110px));margin:0 auto}
.kt-gridwrap{position:relative;overflow:hidden;aspect-ratio:1;border-radius:16px;background:var(--grid,#3a0d5c);container-type:inline-size;touch-action:none;user-select:none;-webkit-user-select:none;cursor:pointer}
.kt-letters{position:absolute;inset:0;display:grid;grid-template-columns:repeat(var(--n),1fr);grid-template-rows:repeat(var(--n),1fr)}
.kt-cell{position:relative;z-index:2;display:flex;align-items:center;justify-content:center;font-weight:900;color:#fff;text-shadow:0 1px 0 rgba(0,0,0,.4);
  font-size:5vw;font-size:calc(100cqw / var(--n) * .52);pointer-events:none}
.kt-cell.hint::before{content:"";position:absolute;inset:14%;border-radius:50%;background:rgba(250,204,21,.45);z-index:-1;animation:kt-pulse 1s ease-in-out 3}
.kt-ov{position:absolute;inset:0;width:100%;height:100%;z-index:1;pointer-events:none}
.kt-draw{stroke-dasharray:1;stroke-dashoffset:1;animation:kt-draw .35s ease-out forwards}
.kt-shake{animation:kt-shake .28s}
@@keyframes kt-draw{to{stroke-dashoffset:0}}
@@keyframes kt-pulse{0%,100%{transform:scale(.9);opacity:.7}50%{transform:scale(1.12);opacity:1}}
@@keyframes kt-shake{0%,100%{transform:translateX(0)}25%{transform:translateX(-4px)}75%{transform:translateX(4px)}}
@@keyframes kt-fall{to{transform:translateY(560px) rotate(540deg);opacity:0}}
@@keyframes kt-bg{0%{background-position:0% 50%}50%{background-position:100% 50%}100%{background-position:0% 50%}}
@@keyframes kt-bump{0%{transform:scale(1)}40%{transform:scale(1.3)}100%{transform:scale(1)}}
@@keyframes kt-delta{from{opacity:1;transform:translateY(0)}to{opacity:0;transform:translateY(-26px)}}
@@keyframes kt-naik{from{transform:translateY(0) rotate(0)}to{transform:translateY(calc(-1 * var(--tinggi,760px))) rotate(28deg)}}
@@keyframes kt-ambang{from{transform:translate(0,0) scale(1)}to{transform:translate(34px,26px) scale(1.18)}}
@@media (prefers-reduced-motion:reduce){.kt-stage,.kt-fx i,.kt-blob{animation:none!important}}
.kt-pause{position:absolute;inset:0;z-index:5;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:14px;background:rgba(58,13,92,.96);font-weight:900;font-size:28px}
.kt-toast{position:absolute;left:18px;right:18px;bottom:18px;z-index:6;padding:10px 14px;border-radius:14px;background:#15803d;color:#fff;font-size:13px;line-height:1.4;
  box-shadow:0 6px 16px rgba(0,0,0,.35);opacity:0;transform:translateY(10px);transition:opacity .25s,transform .25s;pointer-events:none}
.kt-toast.on{opacity:1;transform:none}.kt-toast.err{background:#be123c}.kt-toast b{letter-spacing:.04em}

.kt-timer{padding:14px 10px;border-radius:18px;background:rgba(0,0,0,.24);text-align:center}
.kt-timer .lbl{font-size:10.5px;font-weight:800;letter-spacing:.14em;color:rgba(255,255,255,.7)}
.kt-skorwrap{position:relative;display:flex;align-items:center;justify-content:center;margin-bottom:8px}
.kt-skor-angka{display:inline-block;font-size:48px;font-weight:900;line-height:1.05;color:#fde047;text-shadow:0 3px 0 rgba(0,0,0,.32);font-variant-numeric:tabular-nums}
.kt-skor-angka.bump{animation:kt-bump .4s ease-out}
.kt-delta{position:absolute;right:4px;top:-6px;font-size:17px;font-weight:900;opacity:0;pointer-events:none;text-shadow:0 2px 0 rgba(0,0,0,.35)}
.kt-delta.plus{color:#4ade80}.kt-delta.minus{color:#fda4af}.kt-delta.on{animation:kt-delta 1s ease-out forwards}
.kt-hud{display:none}
.kt-tool.aktif{background:rgba(253,224,71,.9);color:#3b0764}
.kt-time{font-size:34px;font-weight:900;line-height:1.1;font-variant-numeric:tabular-nums;margin-bottom:6px}
.kt-prog{margin-top:12px;font-size:12px;font-weight:800;letter-spacing:.06em;text-align:center}
.kt-bar{height:10px;margin-top:6px;border-radius:999px;background:rgba(0,0,0,.28);overflow:hidden}
.kt-bar i{display:block;height:100%;width:0;border-radius:999px;background:linear-gradient(90deg,#fde047,#4ade80);transition:width .35s}

/* Hasil */
.kt-modal{position:fixed;inset:0;z-index:30;display:flex;align-items:center;justify-content:center;padding:16px;overflow:auto;background:rgba(30,6,56,.82);backdrop-filter:blur(4px)}
.kt-card{position:relative;width:100%;max-width:580px;max-height:100%;overflow:auto;padding:24px;border-radius:26px;background:#fff;color:#1e293b;box-shadow:0 20px 50px rgba(0,0,0,.45)}
.kt-card h2{font-size:22px;font-weight:900;text-align:center;margin:4px 0}
.kt-trophy{font-size:54px;text-align:center;line-height:1}
.kt-skor{font-size:56px;font-weight:900;text-align:center;line-height:1.1;color:#7c2bb8}
.kt-ring{text-align:center;font-size:13px;color:#64748b;margin:2px 0 10px}
.kt-chips{display:flex;flex-wrap:wrap;justify-content:center;gap:8px;margin-bottom:8px}
.kt-chip{padding:5px 12px;border-radius:999px;background:#f1f5f9;font-size:12.5px;font-weight:800;color:#334155}
.kt-chip.rekor{background:#ffedd5;color:#c2410c}.kt-chip.xp{background:#ede9fe;color:#6d28d9}.kt-chip.lencana{background:#fef9c3;color:#a16207}
.kt-ul{list-style:none;margin:12px 0 0;padding:0;display:flex;flex-direction:column;gap:6px}
.kt-ul li{display:flex;gap:10px;padding:9px 11px;border-radius:12px;font-size:12.5px;line-height:1.4}
.kt-ul li.ok{background:#ecfdf5}.kt-ul li.no{background:#fff1f2}.kt-ul b{display:block;font-size:13px;letter-spacing:.03em;color:#0f172a}
.kt-aksi{display:flex;flex-direction:column;gap:10px;margin-top:16px}
.kt-aksi .kt-btn{max-width:none;margin-top:0;justify-content:center;font-size:15px;padding:10px 20px}
.kt-conf{position:absolute;inset:0;overflow:hidden;pointer-events:none;z-index:40}
.kt-conf i{position:absolute;top:-16px;width:9px;height:14px;border-radius:2px;animation:kt-fall linear forwards}

@@media (max-width:900px){
  .kt-scroll{padding:62px 14px 16px}
  .kt-menu{min-height:0}
  .kt-play{grid-template-columns:1fr;align-items:start;min-height:0}
  .kt-board{width:100%}
  .kt-hud{display:flex;position:sticky;top:48px;z-index:5;align-items:center;justify-content:space-between;gap:10px;margin:0 0 12px;padding:8px 14px;border-radius:16px;
    background:rgba(20,5,50,.62);backdrop-filter:blur(4px);font-size:12px;font-weight:800;letter-spacing:.06em}
  .kt-hud b{font-size:20px;font-variant-numeric:tabular-nums}.kt-hud .sk{color:#fde047;font-size:24px}
  .kt-exit{padding:9px 12px;font-size:11px}
  .kt-l{order:1;display:flex;flex-direction:column}
  .kt-m{order:2}.kt-r{order:3}
  .kt-words{max-height:none;overflow:visible;padding-right:0;margin-top:10px}
  .kt-r{display:grid;grid-template-columns:1fr 1fr;gap:0 12px}
  .kt-r .kt-timer,.kt-r .kt-prog-wrap{grid-column:span 2}
  .kt-logo-top{font-size:36px}
}
</style>

<div class="kt-wrap">
  <div id="kt-stage" class="kt-stage" data-tema="1">
    <div class="kt-fx" id="kt-fx" aria-hidden="true"><b class="kt-blob b1"></b><b class="kt-blob b2"></b><b class="kt-blob b3"></b></div>
    <div class="kt-top">
      <a class="kt-exit" id="kt-exit" href="{{ route('siswa.arena.index') }}">&larr; ARENA GAME</a>
      <div class="kt-tools">
        <button type="button" id="kt-t-layar" class="kt-tool" data-aksi="layar" title="Layar penuh" aria-label="Layar penuh" aria-pressed="false" hidden>⛶</button>
        <button type="button" id="kt-t-musik" class="kt-tool" data-aksi="musik" title="Musik latar" aria-label="Musik latar" aria-pressed="true">🎵</button>
        <button type="button" id="kt-t-suara" class="kt-tool" data-aksi="suara" title="Efek suara" aria-label="Efek suara" aria-pressed="true">🔊</button>
      </div>
    </div>
    <div class="kt-scroll">
      <div id="kt-menu" class="kt-menu"></div>
      <div id="kt-game" hidden></div>
      <div id="kt-hasil" hidden></div>
    </div>
  </div>
</div>
@include('partials.keluar-game')
@endsection

@push('scripts')
<script>
(() => {
  const CFG = @json($cfg);
  const $ = s => document.querySelector(s);
  const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
  const NS = 'http://www.w3.org/2000/svg';
  const PAL = ['#22c55e','#f59e0b','#ec4899','#06b6d4','#f97316','#a3e635','#818cf8','#fb7185','#14b8a6','#eab308','#c084fc','#38bdf8'];
  const OKT = [[0,1],[1,1],[1,0],[1,-1],[0,-1],[-1,-1],[-1,0],[-1,1]];

  const S = {
    level: 1, d: null, found: {}, hint: [], drag: null, tap: null,
    sibuk: false, jeda: false, selesai: false, berjalan: false, suara: true,
    t0: 0, akum: 0, timer: null, sisaHuruf: 0, skor: 0, tween: null, pal: 0, toast: null,
  };
  try { S.suara = localStorage.getItem('kt-suara') !== '0'; } catch (e) {}
  // mulai dari level pertama yang belum dimenangkan
  const belum = CFG.levels.find(l => !CFG.lulus.includes(l.level));
  S.level = belum ? belum.level : 1;

  const fmt = s => (s === undefined || s === null) ? '--:--' : String(Math.floor(s / 60)).padStart(2, '0') + ':' + String(s % 60).padStart(2, '0');

  async function api(url, body) {
    const res = await fetch(url, {method: 'POST',
      headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CFG.csrf},
      body: JSON.stringify(body)});
    const data = await res.json().catch(() => ({}));
    if (!res.ok) { const e = new Error(data.pesan || data.message || 'Terjadi kesalahan, coba lagi.'); e.status = res.status; throw e; }
    return data;
  }

  // ------------------------------------------------------------ audio (efek suara + musik latar, dibuat langsung di browser)
  const AU = {
    c: null,
    ctx() {
      if (this.c) return this.c;
      const Ctor = window.AudioContext || window.webkitAudioContext;
      if (!Ctor) return null;
      try { this.c = new Ctor(); } catch (e) { return null; }
      return this.c;
    },
  };
  const hz = m => 440 * Math.pow(2, (m - 69) / 12);

  function suara(jenis) {
    if (!S.suara) return;
    try {
      const ac = AU.ctx(); if (!ac) return;
      if (ac.state === 'suspended' && ac.resume) ac.resume();
      const nada = {benar: [660, 880], salah: [200], bantu: [520, 440], menang: [523, 659, 784, 1046]}[jenis] || [440];
      nada.forEach((f, i) => {
        const o = ac.createOscillator(), g = ac.createGain(), t = ac.currentTime + i * 0.1;
        o.type = jenis === 'salah' ? 'sawtooth' : 'triangle';
        o.frequency.value = f;
        g.gain.setValueAtTime(0.16, t);
        g.gain.exponentialRampToValueAtTime(0.0001, t + 0.2);
        o.connect(g); g.connect(ac.destination);
        o.start(t); o.stop(t + 0.22);
      });
    } catch (e) { /* perangkat tanpa audio: abaikan */ }
  }

  // Musik latar prosedural: tangga nada C mayor, urutan akor C - Am - F - G, 4 birama berulang.
  // Di menu temponya santai (hanya arpeggio, bas, melodi). Saat bermain lebih cepat dan ditambah ketukan.
  const MUSIK = {
    AKOR: [[60, 64, 67, 72], [57, 60, 64, 69], [53, 57, 60, 65], [55, 59, 62, 67]],
    BAS: [48, 45, 41, 43],
    ARP: [0, 1, 2, 3, 2, 1, 2, 1],
    // [ketukan, nada MIDI, panjang dalam ketukan-8]
    LEAD: [
      [[0, 76, 2], [2, 79, 2], [4, 76, 2], [6, 74, 2]],
      [[0, 72, 2], [2, 76, 2], [4, 81, 3], [7, 79, 1]],
      [[0, 77, 2], [2, 76, 2], [4, 72, 2], [6, 76, 2]],
      [[0, 74, 2], [2, 79, 2], [4, 83, 3], [7, 79, 1]],
    ],
    pref: true, mode: 'menu', tahan: false, timer: null, langkah: 0, nextT: 0, master: null, noise: null,

    buka() { // harus dipanggil dari gerakan pengguna (klik/ketuk) supaya browser mengizinkan audio
      if (!this.pref) return;
      const c = AU.ctx(); if (!c) return;
      try {
        if (c.state === 'suspended' && c.resume) c.resume();
        if (!this.master) { this.master = c.createGain(); this.master.gain.value = 0.0001; this.master.connect(c.destination); }
        this.master.gain.setTargetAtTime(1.3, c.currentTime, 0.3);
        if (!this.timer) { this.nextT = c.currentTime + 0.08; this.timer = setInterval(() => this.jadwal(), 50); }
      } catch (e) { /* audio tidak tersedia */ }
    },
    henti() {
      const c = AU.c;
      try { if (c && this.master) this.master.gain.setTargetAtTime(0.0001, c.currentTime, 0.12); } catch (e) {}
      setTimeout(() => { if (!this.pref && this.timer) { clearInterval(this.timer); this.timer = null; } }, 800);
    },
    jadwal() {
      const c = AU.c; if (!c || !this.master) return;
      if (this.tahan || document.hidden) { this.nextT = Math.max(this.nextT, c.currentTime + 0.05); return; }
      if (this.nextT < c.currentTime - 0.05) this.nextT = c.currentTime + 0.02; // tab sempat tertahan: jangan menyusul
      const dur = 60 / (this.mode === 'game' ? 116 : 96) / 2; // satu ketukan-8
      while (this.nextT < c.currentTime + 0.18) {
        this.satuLangkah(this.langkah, this.nextT, dur);
        this.nextT += dur;
        this.langkah = (this.langkah + 1) % 32;
      }
    },
    satuLangkah(i, t, dur) {
      const bar = (i >> 3) & 3, pos = i & 7;
      this.nada('triangle', hz(this.AKOR[bar][this.ARP[pos]]), t, dur * 1.7, 0.09);
      if (pos === 0 || pos === 4) this.nada('sine', hz(this.BAS[bar]), t, dur * 3.6, 0.2);
      for (const [p, m, len] of this.LEAD[bar]) if (p === pos) this.nada('sine', hz(m), t, dur * len * 0.95, 0.07);
      if (this.mode === 'game') {
        if (pos % 2 === 1) this.tik(t);
        if (pos === 0 || pos === 4) this.dug(t);
      }
    },
    nada(tipe, f, t, d, v) {
      const c = AU.c, o = c.createOscillator(), g = c.createGain();
      o.type = tipe; o.frequency.value = f;
      g.gain.setValueAtTime(0.0001, t);
      g.gain.linearRampToValueAtTime(v, t + 0.015);
      g.gain.exponentialRampToValueAtTime(0.0001, t + d);
      o.connect(g); g.connect(this.master);
      o.start(t); o.stop(t + d + 0.03);
    },
    tik(t) { // hi-hat: noise pendek
      const c = AU.c;
      if (!this.noise) {
        const n = Math.floor(c.sampleRate * 0.05 || 2200), b = c.createBuffer(1, n, c.sampleRate || 44100), d = b.getChannelData(0);
        for (let k = 0; k < n; k++) d[k] = Math.random() * 2 - 1;
        this.noise = b;
      }
      const src = c.createBufferSource(), hp = c.createBiquadFilter(), g = c.createGain();
      src.buffer = this.noise; hp.type = 'highpass'; hp.frequency.value = 7000;
      g.gain.setValueAtTime(0.035, t); g.gain.exponentialRampToValueAtTime(0.0001, t + 0.04);
      src.connect(hp); hp.connect(g); g.connect(this.master);
      src.start(t); src.stop(t + 0.05);
    },
    dug(t) { // bass drum lembut
      const c = AU.c, o = c.createOscillator(), g = c.createGain();
      o.type = 'sine';
      o.frequency.setValueAtTime(140, t); o.frequency.exponentialRampToValueAtTime(45, t + 0.12);
      g.gain.setValueAtTime(0.0001, t); g.gain.linearRampToValueAtTime(0.2, t + 0.008); g.gain.exponentialRampToValueAtTime(0.0001, t + 0.22);
      o.connect(g); g.connect(this.master);
      o.start(t); o.stop(t + 0.25);
    },
  };
  try { MUSIK.pref = localStorage.getItem('kt-musik') !== '0'; } catch (e) {}

  // ------------------------------------------------------------ tampilan umum
  const setTema = n => { $('#kt-stage').dataset.tema = String(n); };
  function gambarTools() {
    const m = $('#kt-t-musik'), u = $('#kt-t-suara');
    if (m) { m.setAttribute('aria-pressed', String(MUSIK.pref)); m.classList.toggle('off', !MUSIK.pref); }
    if (u) { u.setAttribute('aria-pressed', String(S.suara)); u.classList.toggle('off', !S.suara); }
    const l = $('#kt-t-layar'); if (l) { const on = !!(document.fullscreenElement || document.webkitFullscreenElement); l.setAttribute('aria-pressed', String(on)); l.classList.toggle('aktif', on); }
  }
  function hiasan() { // ikon jaringan yang melayang pelan di latar
    const ikon = ['🌐', '📡', '🖥️', '🔌', '📶', '💾', '🔒', '⚡', '🧩', '🛰️'], fx = $('#kt-fx');
    const tinggi = () => fx.parentNode.style.setProperty('--tinggi', (fx.parentNode.offsetHeight + 120) + 'px');
    tinggi(); window.addEventListener('resize', tinggi);
    fx.insertAdjacentHTML('beforeend', Array.from({length: 16}, (_, i) =>
      `<i style="left:${(i * 6.4 + Math.random() * 4).toFixed(1)}%;font-size:${(18 + Math.random() * 26).toFixed(0)}px;animation-duration:${(16 + Math.random() * 18).toFixed(1)}s;animation-delay:-${(Math.random() * 30).toFixed(1)}s">${ikon[i % ikon.length]}</i>`).join(''));
  }

  function logo(kecil) {
    return `<div class="kt-logo ${kecil ? 'kecil' : ''}" aria-label="Cari Kata TKJ">
      <div class="kt-logo-top"><span>CARI</span>
        <svg viewBox="0 0 64 64" aria-hidden="true"><circle cx="26" cy="26" r="18" fill="#fff" stroke="#2b0a4d" stroke-width="5"/>
          <circle cx="26" cy="26" r="12" fill="#c4b5fd"/><circle cx="20" cy="22" r="3" fill="#4c1d95"/><circle cx="31" cy="20" r="3" fill="#4c1d95"/><circle cx="27" cy="32" r="3" fill="#4c1d95"/>
          <path d="M20 22L31 20L27 32Z" fill="none" stroke="#4c1d95" stroke-width="1.8"/>
          <path d="M39 39L56 56" stroke="#2b0a4d" stroke-width="9" stroke-linecap="round"/><path d="M39 39L56 56" stroke="#22c55e" stroke-width="4.5" stroke-linecap="round"/></svg>
      </div><div class="kt-pill">KATA TKJ</div></div>`;
  }

  function pesan(teks, err = true, ms = 3500) {
    const t = $('#kt-toast');
    if (!t) { if (err) alert(teks); return; }
    t.className = 'kt-toast on' + (err ? ' err' : '');
    t.innerHTML = teks;
    clearTimeout(S.toast);
    S.toast = setTimeout(() => t.classList.remove('on'), ms);
  }

  // ------------------------------------------------------------ menu
  function tampilMenu() {
    $('#kt-game').hidden = true; $('#kt-hasil').hidden = true; $('#kt-menu').hidden = false;
    setTema(S.level); MUSIK.mode = 'menu'; MUSIK.tahan = false;
    const kartu = CFG.levels.map(l => `<button type="button" class="kt-lv ${S.level === l.level ? 'on' : ''}" data-aksi="pilih" data-level="${l.level}">
        <span class="kt-lvl-pill">LEVEL ${l.level}</span><b>${esc(l.judul)}</b>
        <small>${l.ukuran}×${l.ukuran} &middot; ${l.jumlah} soal${l.sulit ? ' &middot; tanpa jumlah huruf' : ''}</small>
        <small>${CFG.lulus.includes(l.level) ? '✅ Sudah dimenangkan' : 'Belum dimenangkan'} &middot; Terbaik ${fmt(CFG.terbaik[l.level])}</small></button>`).join('');
    $('#kt-menu').innerHTML = `${logo(false)}
      <p class="kt-sub">Baca soalnya, lalu cari jawabannya di dalam kotak huruf. Geser dari huruf pertama ke huruf terakhir jawaban, boleh miring dan terbalik. Bisa juga ketuk huruf awal lalu huruf akhir.</p>
      <div class="kt-pilih">PILIH LEVEL</div>
      <div class="kt-levels">${kartu}</div>
      <button type="button" class="kt-btn besar" data-aksi="mulai"><span class="kt-ic">▶</span>MAIN</button>
      <p class="kt-info">Menang pertama kali +${CFG.xp} XP per level. Tanpa petunjuk sama sekali dapat bonus +${CFG.bonus} XP. Skor naik tiap soal terjawab, buka huruf −${CFG.penaltiHuruf} poin.</p>`;
  }

  // ------------------------------------------------------------ mulai game
  async function mulai() {
    if (S.sibuk) return;
    S.sibuk = true;
    try {
      const d = await api(CFG.urlMulai, {level: S.level});
      Object.assign(S, {d, found: {}, hint: [], drag: null, tap: null, jeda: false, selesai: false, pal: 0,
        sisaHuruf: d.bantuan.huruf, skor: 0, akum: 0, t0: Date.now(), berjalan: true});
      setTema(S.level); MUSIK.mode = 'game'; MUSIK.tahan = false; MUSIK.buka();
      bangunGame();
      $('#kt-menu').hidden = true; $('#kt-hasil').hidden = true; $('#kt-game').hidden = false;
      clearInterval(S.timer);
      S.timer = setInterval(gambarWaktu, 250);
    } catch (e) { alert(e.message); }
    finally { S.sibuk = false; }
  }

  function bangunGame() {
    const d = S.d, n = d.n;
    const huruf = d.grid.join('').split('').map((h, i) => `<div class="kt-cell" data-i="${i}">${h}</div>`).join('');
    $('#kt-game').innerHTML = `<div class="kt-hud"><span>⏱ <b id="kt-time2">00:00</b></span><span>SKOR <b class="sk" id="kt-skor2">0</b></span><span><b id="kt-prog2">0/${d.kata.length}</b> SOAL</span></div>
      <div class="kt-play">
      <div class="kt-l">${logo(true)}<div class="kt-lvl">LEVEL ${S.level} &middot; ${esc(d.judul)}</div><div id="kt-words" class="kt-words"></div></div>
      <div class="kt-m"><div class="kt-board">
        <div id="kt-grid" class="kt-gridwrap" style="--n:${n}">
          <svg id="kt-ov" class="kt-ov" viewBox="0 0 ${n} ${n}" preserveAspectRatio="none"><g id="kt-gf"></g><g id="kt-gs"></g></svg>
          <div class="kt-letters">${huruf}</div>
          <div id="kt-pause" class="kt-pause" hidden><span>⏸ JEDA</span>
            <button type="button" class="kt-btn besar" data-aksi="lanjut"><span class="kt-ic">▶</span>LANJUT</button></div>
        </div>
        <div id="kt-toast" class="kt-toast"></div>
      </div></div>
      <div class="kt-r">
        <div class="kt-timer"><div class="lbl">WAKTU</div><div id="kt-time" class="kt-time">00:00</div>
          <div class="lbl">SKOR</div><div class="kt-skorwrap"><span id="kt-skor" class="kt-skor-angka">0</span><span id="kt-delta" class="kt-delta"></span></div>
          <div class="lbl">REKOR</div><div class="kt-time" style="font-size:22px;margin:0">${fmt(CFG.terbaik[S.level])}</div></div>
        <div class="kt-prog-wrap"><div class="kt-prog"><span id="kt-prog">0 / ${d.kata.length}</span> SOAL TERJAWAB</div><div class="kt-bar"><i id="kt-barisi"></i></div></div>
        <button type="button" id="kt-b-huruf" class="kt-btn" data-aksi="huruf"><span class="kt-ic">🔤</span><span>BUKA HURUF<small></small></span></button>
        <button type="button" id="kt-b-jeda" class="kt-btn kuning" data-aksi="jeda"><span class="kt-ic">⏸</span><span>JEDA</span></button>
        <button type="button" id="kt-b-nyerah" class="kt-btn merah" data-aksi="menyerah"><span class="kt-ic">🏳️</span><span>MENYERAH</span></button>
      </div></div>`;
    gambarKata(); gambarTombol(); gambarWaktu();
  }

  function gambarKata() {
    const d = S.d;
    $('#kt-words').innerHTML = d.kata.map((k, i) => {
      const f = S.found[k.id];
      return `<div class="kt-c ${f ? 'done' : ''}"><span class="kt-no">${i + 1}</span><div>
        <span>${esc(k.tanya)}</span>${f ? `<b style="color:${f.warna}">→ ${esc(f.kata)}</b>` : ''}
        <small>${k.panjang ? k.panjang + ' huruf' : 'jumlah huruf dirahasiakan'}</small></div></div>`;
    }).join('');
    const n = Object.keys(S.found).length;
    $('#kt-prog').textContent = `${n} / ${d.kata.length}`;
    const p2 = $('#kt-prog2'); if (p2) p2.textContent = `${n}/${d.kata.length}`;
    $('#kt-barisi').style.width = (100 * n / d.kata.length) + '%';
  }

  function gambarTombol() {
    const set = (id, label, mati) => { const b = $(id); if (!b) return; b.disabled = mati; const s = b.querySelector('small'); if (s) s.textContent = label; };
    const tutup = S.selesai;
    set('#kt-b-huruf', `−${CFG.penaltiHuruf} poin · sisa ${S.sisaHuruf}`, tutup || S.sisaHuruf <= 0);
    const j = $('#kt-b-jeda'); if (j) { j.disabled = tutup; j.querySelector('span:last-child').textContent = S.jeda ? 'LANJUT' : 'JEDA'; j.querySelector('.kt-ic').textContent = S.jeda ? '▶' : '⏸'; }
  }

  function detik() { return Math.floor((S.akum + (S.berjalan ? Date.now() - S.t0 : 0)) / 1000); }
  function gambarWaktu() { const w = fmt(detik()); ['#kt-time', '#kt-time2'].forEach(k => { const e = $(k); if (e) e.textContent = w; }); }

  // Skor berjalan: angka dihitung server (sama persis dengan skor akhir), di sini hanya ditampilkan.
  function setSkor(n) {
    const dari = S.skor, selisih = n - dari; S.skor = n;
    const el = $('#kt-skor'), el2 = $('#kt-skor2'); if (!el) return;
    clearInterval(S.tween);
    let i = 0;
    S.tween = setInterval(() => {
      i++;
      const v = i >= 12 ? n : Math.round(dari + selisih * i / 12);
      el.textContent = v; if (el2) el2.textContent = v;
      if (i >= 12) clearInterval(S.tween);
    }, 28);
    el.classList.remove('bump'); void el.offsetWidth; el.classList.add('bump');
    const d = $('#kt-delta');
    if (selisih && d) { d.textContent = (selisih > 0 ? '+' : '−') + Math.abs(selisih); d.className = 'kt-delta ' + (selisih > 0 ? 'plus' : 'minus'); void d.offsetWidth; d.classList.add('on'); }
  }

  // ------------------------------------------------------------ overlay (kapsul sorotan)
  function garis(p, warna, op, kelas) {
    const l = document.createElementNS(NS, 'line');
    l.setAttribute('x1', p[1] + .5); l.setAttribute('y1', p[0] + .5); l.setAttribute('x2', p[3] + .5); l.setAttribute('y2', p[2] + .5);
    l.setAttribute('stroke', warna); l.setAttribute('stroke-opacity', op); l.setAttribute('stroke-width', '.8'); l.setAttribute('stroke-linecap', 'round');
    if (kelas) { l.setAttribute('class', kelas); l.setAttribute('pathLength', '1'); }
    return l;
  }
  function gambarSeleksi() {
    const g = $('#kt-gs'); if (!g) return;
    g.replaceChildren();
    if (S.drag) g.appendChild(garis([S.drag.r0, S.drag.c0, S.drag.r1, S.drag.c1], '#ffffff', .45));
    if (S.tap) { const c = document.createElementNS(NS, 'circle'); c.setAttribute('cx', S.tap[1] + .5); c.setAttribute('cy', S.tap[0] + .5); c.setAttribute('r', '.42'); c.setAttribute('fill', '#fff'); c.setAttribute('fill-opacity', '.45'); g.appendChild(c); }
  }

  function tandai(id, kata, arti, pos) {
    const warna = PAL[S.pal++ % PAL.length];
    S.found[id] = {pos, warna, kata, arti};
    $('#kt-gf').appendChild(garis(pos, warna, .92, 'kt-draw'));
    gambarKata();
    pesan(`✅ <b>${esc(kata)}</b>: ${esc(arti)}`, false, 5500);
  }
  function tandaiHuruf(r, c) {
    const el = document.querySelector(`.kt-cell[data-i="${r * S.d.n + c}"]`);
    if (el) el.classList.add('hint');
  }

  // ------------------------------------------------------------ input (geser atau ketuk)
  function sel(e) {
    const b = $('#kt-grid').getBoundingClientRect(), n = S.d.n;
    const c = Math.min(n - 1, Math.max(0, Math.floor((e.clientX - b.left) / (b.width / n))));
    const r = Math.min(n - 1, Math.max(0, Math.floor((e.clientY - b.top) / (b.height / n))));
    return [r, c];
  }
  // kunci arah ke salah satu dari 8 arah
  function snap(r0, c0, r, c) {
    const n = S.d.n, dr = r - r0, dc = c - c0;
    if (!dr && !dc) return [r0, c0];
    const o = ((Math.round(Math.atan2(dr, dc) / (Math.PI / 4)) % 8) + 8) % 8;
    const [sr, sc] = OKT[o];
    let L = Math.max(0, Math.round((dr * sr + dc * sc) / (sr * sr + sc * sc)));
    while (L > 0 && (r0 + sr * L < 0 || r0 + sr * L >= n || c0 + sc * L < 0 || c0 + sc * L >= n)) L--;
    return [r0 + sr * L, c0 + sc * L];
  }

  function onDown(e) {
    const g = e.target.closest && e.target.closest('#kt-grid');
    if (!g || !S.d || S.jeda || S.selesai || S.sibuk) return;
    if (e.preventDefault) e.preventDefault();
    const [r, c] = sel(e);
    S.drag = {r0: r, c0: c, r1: r, c1: c};
    try { g.setPointerCapture && g.setPointerCapture(e.pointerId); } catch (x) {}
    gambarSeleksi();
  }
  function onMove(e) {
    if (!S.drag) return;
    const [r, c] = sel(e), [r1, c1] = snap(S.drag.r0, S.drag.c0, r, c);
    if (r1 !== S.drag.r1 || c1 !== S.drag.c1) { S.drag.r1 = r1; S.drag.c1 = c1; gambarSeleksi(); }
  }
  async function onUp() {
    if (!S.drag) return;
    const dr = S.drag; S.drag = null;
    if (dr.r0 === dr.r1 && dr.c0 === dr.c1) { // ketukan, bukan geseran
      if (S.tap && !(S.tap[0] === dr.r0 && S.tap[1] === dr.c0)) {
        const t = S.tap; S.tap = null; gambarSeleksi();
        return kirimPilihan(t[0], t[1], dr.r0, dr.c0);
      }
      S.tap = S.tap ? null : [dr.r0, dr.c0];
      gambarSeleksi();
      return;
    }
    S.tap = null; gambarSeleksi();
    return kirimPilihan(dr.r0, dr.c0, dr.r1, dr.c1);
  }
  document.addEventListener('pointerdown', onDown);
  document.addEventListener('pointermove', onMove);
  document.addEventListener('pointerup', onUp);
  document.addEventListener('pointercancel', () => { S.drag = null; gambarSeleksi(); });
  document.addEventListener('visibilitychange', () => { if (document.hidden && S.berjalan && !S.jeda) setJeda(true); });

  async function kirimPilihan(r1, c1, r2, c2) {
    if (S.sibuk || S.selesai) return;
    S.sibuk = true;
    try {
      const h = await api(CFG.urlCek, {r1, c1, r2, c2});
      if (h.ok) { tandai(h.id, h.kata, h.arti, h.pos); setSkor(h.skor); suara('benar'); if (h.selesai) await tutupGame(); }
      else {
        suara('salah');
        const g = $('#kt-grid'); if (g) { g.classList.remove('kt-shake'); void g.offsetWidth; g.classList.add('kt-shake'); }
      }
    } catch (e) { pesan(esc(e.message)); if (e.status === 422) tampilMenu(); }
    finally { S.sibuk = false; }
  }

  async function bantuHuruf() {
    if (S.sibuk || S.jeda || S.selesai) return;
    S.sibuk = true;
    try {
      const h = await api(CFG.urlBantu, {tipe: 'huruf'});
      if (!h.ok) { pesan(esc(h.pesan || 'Petunjuk tidak tersedia.')); return; }
      suara('bantu');
      S.hint.push([h.r, h.c]); tandaiHuruf(h.r, h.c); S.sisaHuruf = h.sisa; setSkor(h.skor);
      pesan(`💡 Satu huruf dibuka: <b>${esc(h.huruf)}</b> (−${CFG.penaltiHuruf} poin)`, false, 2800);
      gambarTombol();
    } catch (e) { pesan(esc(e.message)); if (e.status === 422) tampilMenu(); }
    finally { S.sibuk = false; }
  }

  function setJeda(nyala) {
    if (S.selesai || !S.d) return;
    if (nyala && !S.jeda) { S.akum += Date.now() - S.t0; S.berjalan = false; S.jeda = true; S.drag = null; S.tap = null; gambarSeleksi(); }
    else if (!nyala && S.jeda) { S.t0 = Date.now(); S.berjalan = true; S.jeda = false; }
    MUSIK.tahan = S.jeda;
    const p = $('#kt-pause'); if (p) p.hidden = !S.jeda;
    gambarTombol();
  }

  async function tutupGame() {
    if (S.selesai) return;
    S.akum += S.berjalan ? Date.now() - S.t0 : 0; S.berjalan = false; S.selesai = true;
    clearInterval(S.timer);
    gambarWaktu(); gambarTombol();
    try {
      const r = await api(CFG.urlSelesai, {jawaban: [Math.floor(S.akum / 1000)]});
      setTimeout(() => tampilHasil(r), r.lulus ? 700 : 150);
    } catch (e) { alert(e.message); tampilMenu(); }
  }

  // ------------------------------------------------------------ hasil
  function tampilHasil(r) {
    if (r.lulus) {
      if (!CFG.lulus.includes(S.level)) CFG.lulus.push(S.level);
      if (r.rekor) CFG.terbaik[S.level] = r.waktu;
    }
    const ulasan = (r.ulasan || []).map(u => `<li class="${u.ok ? 'ok' : 'no'}"><span aria-hidden="true">${u.ok ? '✅' : '❌'}</span><div><b>${esc(u.judul)}</b>${esc(u.keterangan)}</div></li>`).join('');
    const chips = [`<span class="kt-chip">⏱ ${fmt(r.waktu)}</span>`];
    if (r.rekor) chips.push('<span class="kt-chip rekor">🔥 Rekor baru!</span>');
    if (r.xp > 0) chips.push(`<span class="kt-chip xp">+${r.xp} XP</span>`);
    (r.lencanaBaru || []).forEach(n => chips.push(`<span class="kt-chip lencana">🏅 ${esc(n)}</span>`));
    const lanjut = r.lulus && S.level < CFG.levels.length;

    $('#kt-hasil').innerHTML = `<div class="kt-modal"><div class="kt-card">
      <div class="kt-trophy" aria-hidden="true">${r.lulus ? '🏆' : '💪'}</div>
      <h2>${r.lulus ? 'Semua soal terjawab!' : 'Belum berhasil, coba lagi ya'}</h2>
      <div class="kt-skor">${r.skor}</div>
      <div class="kt-ring">${esc(r.ringkas)}</div>
      <div class="kt-chips">${chips.join('')}</div>
      <div class="kt-ring">Peringkat XP: Level ${r.level.level} &middot; ${esc(r.level.nama)} &middot; ${r.level.xp} XP</div>
      <ul class="kt-ul">${ulasan}</ul>
      <div class="kt-aksi">
        ${lanjut ? '<button type="button" class="kt-btn" data-aksi="berikut"><span class="kt-ic">⏭</span>LEVEL BERIKUTNYA</button>' : ''}
        <button type="button" class="kt-btn kuning" data-aksi="menu"><span class="kt-ic">↻</span>${r.lulus ? 'MAIN LAGI' : 'COBA LAGI'}</button>
        <a class="kt-btn biru" href="${CFG.urlArena}" style="text-decoration:none"><span class="kt-ic">⌂</span>KEMBALI KE ARENA</a>
      </div></div>${r.lulus ? '<div class="kt-conf" id="kt-conf"></div>' : ''}</div>`;
    $('#kt-hasil').hidden = false;
    MUSIK.mode = 'menu';
    if (r.lulus) { confetti(); suara('menang'); }
  }

  function confetti() {
    const c = $('#kt-conf'); if (!c) return;
    const w = ['#fde047', '#4ade80', '#f472b6', '#38bdf8', '#fb923c', '#fff'];
    for (let i = 0; i < 46; i++) {
      const p = document.createElement('i');
      p.style.left = Math.random() * 100 + '%';
      p.style.background = w[i % w.length];
      p.style.animationDuration = (1.6 + Math.random() * 1.8) + 's';
      p.style.animationDelay = (Math.random() * 0.6) + 's';
      c.appendChild(p);
    }
  }

  // ------------------------------------------------------------ aksi tombol
  const AKSI = {
    pilih: d => { S.level = +d.level; tampilMenu(); },
    mulai,
    huruf: bantuHuruf,
    jeda: () => setJeda(!S.jeda),
    lanjut: () => setJeda(false),
    suara: () => { S.suara = !S.suara; try { localStorage.setItem('kt-suara', S.suara ? '1' : '0'); } catch (e) {} gambarTools(); if (S.suara) suara('benar'); },
    musik: () => {
      MUSIK.pref = !MUSIK.pref;
      try { localStorage.setItem('kt-musik', MUSIK.pref ? '1' : '0'); } catch (e) {}
      MUSIK.pref ? MUSIK.buka() : MUSIK.henti();
      gambarTools();
    },
    layar: () => {
      const e = $('#kt-stage'), on = document.fullscreenElement || document.webkitFullscreenElement;
      try {
        if (on) (document.exitFullscreen || document.webkitExitFullscreen).call(document);
        else { const r = e.requestFullscreen || e.webkitRequestFullscreen, p = r.call(e); if (p && p.catch) p.catch(() => {}); }
      } catch (x) { /* browser menolak layar penuh: halaman tetap memenuhi jendela */ }
    },
    menyerah: () => { if (!S.selesai && confirm('Yakin menyerah? Skormu dihitung dari soal yang sudah terjawab.')) tutupGame(); },
    menu: () => { S.d = null; tampilMenu(); },
    berikut: () => { S.level = Math.min(CFG.levels.length, S.level + 1); mulai(); },
  };
  $('#kt-stage').addEventListener('click', e => {
    const b = e.target.closest('[data-aksi]');
    if (b && AKSI[b.dataset.aksi]) AKSI[b.dataset.aksi](b.dataset);
  });

  // Browser baru mengizinkan audio setelah pengguna menyentuh halaman: musik mulai dari sentuhan pertama.
  const stage = $('#kt-stage');
  ['pointerdown', 'click'].forEach(e => stage.addEventListener(e, () => MUSIK.buka(), true));
  document.addEventListener('visibilitychange', () => {
    const c = AU.c; if (!c) return;
    if (document.hidden) { try { c.suspend && c.suspend(); } catch (e) {} } else if (MUSIK.pref) MUSIK.buka();
  });

  // Layar penuh: halaman menutupi seluruh jendela; tombol ⛶ menyembunyikan juga toolbar browser (kalau didukung).
  document.documentElement.classList.add('kt-penuh');
  const lp = $('#kt-t-layar'); if (lp && (stage.requestFullscreen || stage.webkitRequestFullscreen)) lp.hidden = false;
  ['fullscreenchange', 'webkitfullscreenchange'].forEach(e => document.addEventListener(e, gambarTools));
  KeluarGame.pasang({aktif: () => !!(S.d && !S.selesai)});

  hiasan();
  gambarTools();
  tampilMenu();
})();
</script>
@endpush