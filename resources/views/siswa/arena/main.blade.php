@extends('layouts.app')
@section('title', $info['nama'] . ' - Arena Game TKJ')
@section('page-title', 'Arena Game')

@section('content')
<style>
  .arena-gelap { background-color:#0f172a; background-image: radial-gradient(circle at 15% 0%, rgba(217,70,239,.22), transparent 45%), radial-gradient(circle at 100% 100%, rgba(99,102,241,.25), transparent 50%); }
  /* kartu 3D */
  .papan-kartu { --c:3; display:flex; flex-wrap:wrap; justify-content:center; gap:.75rem; }
  @media (min-width:640px) { .papan-kartu { --c:4; } }
  .k3 { width:calc((100% - (var(--c) - 1) * .75rem) / var(--c)); perspective:900px; height:6.5rem; padding:0; background:none; border:0; cursor:pointer; -webkit-tap-highlight-color:transparent; }
  @media (min-width:640px) { .k3 { height:7.25rem; } }
  .k3 .dlm { position:relative; width:100%; height:100%; transform-style:preserve-3d; transition:transform .45s cubic-bezier(.3,.7,.3,1.15); }
  .k3.buka .dlm { transform:rotateY(180deg); }
  .k3 .mk { position:absolute; inset:0; backface-visibility:hidden; -webkit-backface-visibility:hidden; border-radius:1.1rem; display:flex; flex-direction:column; align-items:center; justify-content:center; padding:.45rem; text-align:center; font-weight:700; }
  .k3 .bl { background:radial-gradient(circle at 28% 18%, rgba(255,255,255,.32), transparent 46%), repeating-linear-gradient(45deg, rgba(255,255,255,.07) 0 6px, transparent 6px 12px), linear-gradient(135deg,#6366f1,#a21caf); border:2px solid rgba(255,255,255,.28); box-shadow:0 8px 18px rgba(0,0,0,.4), inset 0 0 26px rgba(255,255,255,.14); font-size:1.75rem; transition:filter .2s, transform .2s; }
  .k3:not(.buka):hover .bl { filter:brightness(1.18); transform:translateY(-2px); }
  .k3 .dp { transform:rotateY(180deg); background:#f8fafc; color:#0f172a; border:2px solid #e879f9; box-shadow:0 0 18px rgba(232,121,249,.45); }
  .k3 .dp.a { border-color:#38bdf8; box-shadow:0 0 18px rgba(56,189,248,.45); }
  .k3 .lb { font-size:9px; letter-spacing:.12em; text-transform:uppercase; padding:1px 8px; border-radius:99px; margin-bottom:.3rem; background:#fae8ff; color:#a21caf; }
  .k3 .dp.a .lb { background:#e0f2fe; color:#0369a1; }
  .k3.cocok .dp { background:#ecfdf5; color:#065f46; border-color:#34d399; box-shadow:0 0 22px rgba(52,211,153,.7); }
  .k3.cocok .dp .lb { background:#d1fae5; color:#047857; }
  .k3 .dp.j { background:linear-gradient(160deg,#3b0a1a,#1f0a12); color:#fecdd3; border-color:#f43f5e; box-shadow:0 0 20px rgba(244,63,94,.6); }
  .k3 .dp.j .lb { background:#fb7185; color:#4c0519; }
  .cp { display:inline-block; font-size:11px; font-weight:700; border-radius:99px; padding:.2rem .65rem; background:rgba(255,255,255,.1); border:1px solid rgba(255,255,255,.16); color:#e2e8f0; }
  .k3.salah .dp { background:#fff1f2; color:#9f1239; border-color:#fb7185; box-shadow:0 0 20px rgba(251,113,133,.7); }
  .k3.masuk { animation:masuk .45s both; }
  .k3.cocok { animation:pop .45s; }
  .k3.salah { animation:goyang .4s; }
  @keyframes masuk { from { opacity:0; transform:translateY(-24px) scale(.8); } to { opacity:1; transform:none; } }
  @keyframes pop { 50% { transform:scale(1.09); } }
  @keyframes goyang { 0%,100% { transform:translateX(0); } 25% { transform:translateX(-7px); } 75% { transform:translateX(7px); } }
  /* lapisan intro/hitung mundur, efek, dan peta */
  .lapis { position:absolute; inset:0; z-index:20; display:flex; flex-direction:column; align-items:center; justify-content:center; text-align:center; padding:1rem; background:rgba(15,23,42,.85); backdrop-filter:blur(3px); }
  .lapis.hidden { display:none; }
  .pop-besar { animation:popBesar .5s cubic-bezier(.3,1.6,.5,1) both; }
  @keyframes popBesar { from { opacity:0; transform:scale(.4); } to { opacity:1; transform:scale(1); } }
  .pecah { position:absolute; z-index:15; pointer-events:none; animation:pecah .8s ease-out forwards; }
  @keyframes pecah { from { opacity:1; transform:translate(-50%,-50%); } to { opacity:0; transform:translate(calc(-50% + var(--dx)), calc(-50% + var(--dy))) scale(.4); } }
  .melayang { position:absolute; z-index:16; pointer-events:none; font-weight:900; white-space:nowrap; animation:melayang 1s ease-out forwards; }
  @keyframes melayang { from { opacity:1; transform:translate(-50%,0) scale(.8); } to { opacity:0; transform:translate(-50%,-60px) scale(1.4); } }
  .jatuh { position:absolute; top:-24px; z-index:30; pointer-events:none; animation:jatuh linear forwards; }
  @keyframes jatuh { to { transform:translateY(900px) rotate(540deg); } }
  .denyut { animation:denyut 1.6s infinite; }
  @keyframes denyut { 0%,100% { box-shadow:0 0 0 0 rgba(232,121,249,.65); } 50% { box-shadow:0 0 0 10px rgba(232,121,249,0); } }
  .seg { height:6px; flex:1; border-radius:9px; background:rgba(255,255,255,.14); transition:background .2s; }
  .seg.isi { background:linear-gradient(90deg,#fb923c,#f43f5e); }
  .bin { display:inline-block; opacity:0; animation:popBesar .5s forwards; }
  @media (prefers-reduced-motion: reduce) {
    .k3 .dlm { transition:none; } .k3, .pop-besar, .pecah, .melayang, .jatuh, .denyut { animation:none !important; } .bin { opacity:1; animation:none; }
  }
</style>
<div class="max-w-4xl mx-auto space-y-5">
    <div class="rounded-3xl bg-gradient-to-br {{ $info['warna'] }} text-white p-6 sm:p-8">
        <a href="{{ route('siswa.arena.index') }}" class="text-xs font-semibold tracking-wider text-white/70 hover:text-white">&larr; ARENA GAME</a>
        <h1 class="text-2xl sm:text-3xl font-bold mt-1"><span aria-hidden="true">{{ $info['ikon'] }}</span> {{ $info['nama'] }}</h1>
        <p class="text-white/80 text-sm mt-2">{{ $info['deskripsi'] }}</p>
    </div>

    {{-- Menu --}}
    @if ($kode === 'port')
    <div id="menu" class="arena-gelap text-white rounded-2xl border border-slate-800 shadow-xl p-5 space-y-4">
        <div class="flex items-center justify-between">
            <p class="text-xs font-extrabold tracking-widest text-fuchsia-300">🗺️ PETA PETUALANGAN</p>
            <button type="button" onclick="gantiSuara()" class="text-lg" aria-label="Nyalakan atau matikan suara"><span class="btn-suara">🔊</span></button>
        </div>
        <p class="text-sm text-slate-300">{{ $info['cara'] }}</p>
        <div id="pilih-level"></div>
        <div id="info-level"></div>
        <p class="text-xs text-slate-400">
            Menang pertama kali: +{{ $info['xp'] }} XP di setiap level.
            @if ($info['sempurna'] !== null)
                Bonus +{{ \App\Services\ArenaGame::XP_SEMPURNA }} XP kalau skormu {{ $info['sempurna'] }} ke atas.
            @endif
            Selesaikan semua pasangan untuk membuka level berikutnya. ⭐ = selesai, ⭐⭐ = skor 80+, ⭐⭐⭐ = skor 90+.
        </p>
        <button id="tombol-mulai" onclick="mulai()" class="w-full py-3.5 rounded-xl bg-gradient-to-r from-fuchsia-600 to-indigo-600 text-white font-extrabold tracking-wide shadow-lg shadow-fuchsia-900/40 hover:brightness-110 active:scale-[.99] disabled:opacity-60 disabled:grayscale disabled:cursor-not-allowed transition">▶ MULAI</button>
    </div>
    @else
    <div id="menu" class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 space-y-4">
        <div>
            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Cara main</p>
            <p class="text-sm text-slate-600">{{ $info['cara'] }}</p>
        </div>
        <div id="pilih-level"></div>
        <p class="text-xs text-slate-500">
            Menang pertama kali: +{{ $info['xp'] }} XP{{ $info['level'] > 1 ? ' di setiap level' : '' }}.
            @if ($info['sempurna'] !== null)
                Bonus +{{ \App\Services\ArenaGame::XP_SEMPURNA }} XP kalau skormu {{ $info['sempurna'] }} ke atas.
            @endif
            Skor {{ \App\Services\ArenaGame::NILAI_LULUS }} ke atas dihitung menang.
        </p>
        <button id="tombol-mulai" onclick="mulai()" class="w-full py-3 rounded-xl bg-indigo-600 text-white font-semibold hover:bg-indigo-700 disabled:opacity-60 transition">Mulai bermain</button>
    </div>
    @endif

    {{-- Papan permainan --}}
    <div id="papan" class="hidden relative overflow-hidden rounded-2xl p-5 sm:p-6 {{ $kode === 'port' ? 'arena-gelap text-white border border-slate-800 shadow-xl' : 'bg-white border border-slate-100 shadow-sm' }}"></div>

    {{-- Hasil --}}
    <div id="hasil" class="hidden relative overflow-hidden rounded-2xl p-5 sm:p-6 {{ $kode === 'port' ? 'arena-gelap text-white border border-slate-800 shadow-xl' : 'bg-white border border-slate-100 shadow-sm' }}"></div>
</div>
@include('partials.keluar-game')
@endsection

@push('scripts')
<script>
const KODE = @json($kode);
const MAKS = @json($info['level']);
const SUDAH = @json($lulusLevel);
const INFO_LEVEL = @json($levelInfo ?? []);
const SKOR = @json($skorTerbaik ?? []);
const URL_MULAI = '{{ route("siswa.arena.mulai", $kode) }}';
const URL_SELESAI = '{{ route("siswa.arena.selesai", $kode) }}';
const URL_ARENA = '{{ route("siswa.arena.index") }}';

const $ = id => document.getElementById(id);
const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
let level = 1, kirimSedang = false;
// Game bertingkat materi: mulai dari level pertama yang belum dimenangkan
if (INFO_LEVEL.length) { while (SUDAH.includes(level) && level < MAKS) level++; }
const terbuka = n => !INFO_LEVEL.length || n === 1 || SUDAH.includes(n - 1);

async function api(url, body) {
  const res = await fetch(url, {method:'POST',
    headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}'},
    body: JSON.stringify(body)});
  const data = await res.json().catch(() => ({}));
  if (!res.ok) { const e = new Error(data.pesan || data.message || 'Terjadi kesalahan, coba lagi.'); e.status = res.status; throw e; }
  return data;
}

function renderMenu() {
  const el = $('pilih-level');
  if (MAKS <= 1) { el.innerHTML = ''; return; }
  if (INFO_LEVEL.length) { renderPeta(el); return; }
  el.innerHTML = '<p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Pilih level</p><div class="grid grid-cols-2 sm:grid-cols-4 gap-3">' +
    Array.from({length: MAKS}, (_, i) => i + 1).map(n =>
      `<button onclick="level=${n};renderMenu()" class="p-3 rounded-xl border-2 text-sm font-semibold transition ${level === n ? 'border-indigo-500 bg-indigo-50 text-indigo-700' : 'border-slate-100 text-slate-600 hover:border-indigo-200'}">Level ${n} ${SUDAH.includes(n) ? '✅' : ''}</button>`).join('') + '</div>';
}

async function mulai() {
  if (INFO_LEVEL.length && !terbuka(level)) return;
  const tombol = $('tombol-mulai');
  tombol.disabled = true;
  try {
    const data = await api(URL_MULAI, {level});
    $('menu').classList.add('hidden');
    $('hasil').classList.add('hidden');
    $('papan').classList.remove('hidden');
    GAME[KODE].mulai(data);
  } catch (e) { alert(e.message); }
  finally { tombol.disabled = false; }
}

async function kirim(jawaban) {
  if (kirimSedang) return;
  kirimSedang = true;
  try {
    const res = await api(URL_SELESAI, {jawaban});
    $('papan').classList.add('hidden');
    tampilHasil(res);
  } catch (e) {
    alert(e.message);
    if (e.status === 422) { $('papan').classList.add('hidden'); $('menu').classList.remove('hidden'); }
  } finally { kirimSedang = false; }
}

function ulangi() {
  $('hasil').classList.add('hidden');
  $('menu').classList.remove('hidden');
  renderMenu();
}

// ---------------------------------------------------------------
// EFEK GAME: suara, ledakan, teks melayang, hujan konfeti
// ---------------------------------------------------------------
let suara = true, ac = null;
try { suara = localStorage.getItem('arena-suara') !== '0'; } catch (e) {}
function nada(f, t = .12, tipe = 'sine', mulai = 0, vol = .06) {
  if (!suara) return;
  try {
    ac = ac || new (window.AudioContext || window.webkitAudioContext)();
    const o = ac.createOscillator(), g = ac.createGain(), t0 = ac.currentTime + mulai;
    o.type = tipe; o.frequency.value = f;
    g.gain.setValueAtTime(vol, t0); g.gain.exponentialRampToValueAtTime(.0001, t0 + t);
    o.connect(g); g.connect(ac.destination); o.start(t0); o.stop(t0 + t);
  } catch (e) {}
}
const BUNYI = {
  balik: () => nada(520, .08),
  cocok: n => { nada(660, .1); nada(880 + Math.min(n, 5) * 80, .16, 'sine', .09); },
  salah: () => nada(170, .25, 'sawtooth', 0, .04),
  mulai: () => { nada(660, .1); nada(990, .2, 'triangle', .1); },
  menang: () => [523, 659, 784, 1047].forEach((f, i) => nada(f, .22, 'triangle', i * .12)),
  kalah: () => [392, 330, 262].forEach((f, i) => nada(f, .25, 'triangle', i * .15)),
};
const bunyi = (k, ...a) => BUNYI[k] && BUNYI[k](...a);
function gantiSuara() {
  suara = !suara;
  try { localStorage.setItem('arena-suara', suara ? '1' : '0'); } catch (e) {}
  document.querySelectorAll('.btn-suara').forEach(e => e.textContent = suara ? '🔊' : '🔇');
  if (suara) bunyi('balik');
}
function titikDi(el, wadah) {
  const r = el.getBoundingClientRect(), b = wadah.getBoundingClientRect();
  return [r.left - b.left + r.width / 2, r.top - b.top + r.height / 2];
}
function ledakan(el, n = 8) {
  const w = $('papan'), [x, y] = titikDi(el, w);
  for (let i = 0; i < n; i++) {
    const s = document.createElement('span');
    s.className = 'pecah'; s.textContent = ['✨', '⭐', '💫', '🔹'][i % 4];
    s.style.cssText = `left:${x}px;top:${y}px;--dx:${(Math.random() - .5) * 150}px;--dy:${(Math.random() - .85) * 120}px`;
    w.appendChild(s); setTimeout(() => s.remove(), 850);
  }
}
function melayang(el, teks, kelas) {
  const w = $('papan'), [x, y] = titikDi(el, w), s = document.createElement('span');
  s.className = 'melayang ' + kelas; s.textContent = teks; s.style.cssText = `left:${x}px;top:${y}px`;
  w.appendChild(s); setTimeout(() => s.remove(), 1050);
}
function hujan(wadah, n = 36) {
  for (let i = 0; i < n; i++) {
    const s = document.createElement('span');
    s.className = 'jatuh'; s.textContent = ['🎉', '✨', '⭐', '🟣', '🔷', '🎊'][i % 6];
    s.style.cssText = `left:${Math.random() * 100}%;font-size:${14 + Math.random() * 14}px;animation-duration:${2 + Math.random() * 2.5}s;animation-delay:${Math.random() * .8}s`;
    wadah.appendChild(s); setTimeout(() => s.remove(), 5500);
  }
}
const fmtWaktu = ms => { const s = Math.floor(ms / 1000); return Math.floor(s / 60) + ':' + String(s % 60).padStart(2, '0'); };
// Skor port selalu 0 kalau belum selesai, jadi skor > 0 = level selesai = minimal 1 bintang
const bintang = s => s >= 90 ? 3 : s >= 80 ? 2 : s > 0 ? 1 : 0;

// ---------------------------------------------------------------
// PETA LEVEL (menu game Kartu TKJ)
// ---------------------------------------------------------------
function renderPeta(el) {
  const zona = {
    X:   ['🌱', 'ZONA KELAS X',   'text-sky-300',   'border-sky-400/25 bg-sky-400/[.05]'],
    XI:  ['⚡', 'ZONA KELAS XI',  'text-amber-300', 'border-amber-400/25 bg-amber-400/[.05]'],
    XII: ['👑', 'ZONA KELAS XII', 'text-rose-300',  'border-rose-400/25 bg-rose-400/[.05]'],
  };
  const depan = INFO_LEVEL.find(l => !SUDAH.includes(l.level) && terbuka(l.level));
  const totalBintang = INFO_LEVEL.reduce((a, l) => a + bintang(SKOR[l.level] || 0), 0);
  const node = l => {
    const n = l.level, buka = terbuka(n), selesai = SUDAH.includes(n), sekarang = depan && depan.level === n, s = bintang(SKOR[n] || 0);
    const gaya = selesai ? 'bg-emerald-500/20 border-emerald-400' : sekarang ? 'bg-fuchsia-500/30 border-fuchsia-400 denyut' : buka ? 'bg-white/10 border-white/25' : 'bg-white/5 border-white/10 grayscale';
    const centang = selesai ? '<span class="absolute -top-1 -right-1 w-5 h-5 rounded-full bg-emerald-400 text-slate-900 text-[11px] font-black flex items-center justify-center shadow">✓</span>' : '';
    return `<button type="button" onclick="level=${n};renderMenu()" aria-pressed="${level === n}" aria-label="Level ${n}: ${esc(l.judul)}${buka ? '' : ' (terkunci)'}" class="group flex flex-col items-center gap-1 py-1.5 rounded-xl transition ${level === n ? 'bg-white/10' : 'hover:bg-white/5'} ${buka ? '' : 'opacity-60'}">
      <span class="relative w-14 h-14 rounded-full border-2 flex items-center justify-center text-2xl transition group-hover:scale-105 ${gaya} ${level === n ? 'ring-4 ring-white/70' : ''}">${buka ? l.ikon : '🔒'}${centang}</span>
      <span class="text-[11px] font-extrabold text-slate-200">${n}</span>
      <span class="text-[10px] tracking-tighter text-amber-300">${'★'.repeat(s)}<span class="text-white/20">${'★'.repeat(3 - s)}</span></span></button>`;
  };
  let html = `<div class="flex items-center justify-between text-xs mb-2"><span class="font-bold text-slate-300">${SUDAH.length} dari ${MAKS} level selesai</span><span class="font-extrabold text-amber-300">⭐ ${totalBintang} / ${MAKS * 3}</span></div>
    <div class="h-2 rounded-full bg-white/10 overflow-hidden"><div class="h-full rounded-full bg-gradient-to-r from-fuchsia-500 to-amber-300 transition-all" style="width:${SUDAH.length / MAKS * 100}%"></div></div>`;
  for (const k of ['X', 'XI', 'XII']) {
    const daftar = INFO_LEVEL.filter(l => l.kelas === k);
    if (!daftar.length) continue;
    const beres = daftar.filter(l => SUDAH.includes(l.level)).length;
    html += `<div class="mt-3 rounded-2xl border p-3 ${zona[k][3]}">
      <div class="flex items-center justify-between mb-1"><p class="text-[11px] font-extrabold tracking-widest ${zona[k][2]}">${zona[k][0]} ${zona[k][1]}</p><span class="text-[10px] font-bold text-slate-400">${beres}/${daftar.length} selesai</span></div>
      <div class="grid grid-cols-3 sm:grid-cols-6 gap-1">${daftar.map(node).join('')}</div></div>`;
  }
  el.innerHTML = html;

  const l = INFO_LEVEL.find(x => x.level === level), buka = terbuka(level), selesai = SUDAH.includes(level), rekor = SKOR[level] || 0, b = bintang(rekor);
  const lencana = (teks, gaya) => `<span class="inline-block text-[10px] font-extrabold tracking-wider rounded-full px-2 py-0.5 ${gaya}">${teks}</span>`;
  const atr = l.aturan || {tema: '', chip: []};
  const aturanHtml = `<p class="text-xs font-bold text-fuchsia-300 mt-1">${esc(atr.tema)}</p>` + (atr.chip.length ? `<div class="flex flex-wrap gap-1 mt-1">${PORT.chipHtml(atr.chip)}</div>` : '');
  const status = !buka ? lencana('🔒 TERKUNCI', 'bg-white/10 text-slate-300')
    : selesai ? lencana('✓ SELESAI', 'bg-emerald-500/20 text-emerald-300')
    : lencana('SIAP DIMAINKAN', 'bg-fuchsia-500/25 text-fuchsia-200');
  $('info-level').innerHTML = `<div class="rounded-xl bg-white/5 border border-white/10 p-3 flex items-center gap-3">
    <span class="text-3xl" aria-hidden="true">${buka ? l.ikon : '🔒'}</span>
    <div class="min-w-0 flex-1"><p class="font-extrabold truncate">Level ${l.level}: ${esc(l.judul)}</p>
      <p class="text-xs text-slate-400">Kelas ${esc(l.kelas)} &middot; ${l.pasang} pasang kartu &middot; ${rekor ? 'rekor skor ' + rekor : 'belum ada rekor'}</p>
      ${aturanHtml}
      ${buka ? '' : `<p class="text-xs text-amber-300 mt-1">Selesaikan Level ${level - 1} dulu untuk membuka level ini.</p>`}</div>
    <div class="text-right shrink-0 space-y-1">${status}<p class="text-xs text-amber-300">${'★'.repeat(b)}<span class="text-white/20">${'★'.repeat(3 - b)}</span></p></div></div>`;

  const tombol = $('tombol-mulai');
  tombol.disabled = !buka;
  tombol.textContent = !buka ? `🔒 SELESAIKAN LEVEL ${level - 1} DULU` : selesai ? `↻ MAIN LAGI LEVEL ${level}` : `▶ MULAI LEVEL ${level}`;
}

function tampilHasilGame(r) {
  if (r.lulus && !SUDAH.includes(level)) SUDAH.push(level);
  SKOR[level] = Math.max(SKOR[level] || 0, r.skor);
  const ok = r.lulus, b = bintang(r.skor), l = INFO_LEVEL.find(x => x.level === level) || {};
  bunyi(ok ? 'menang' : 'kalah');
  const judul = !ok ? 'BELUM BERHASIL' : r.skor >= 90 ? 'SEMPURNA!' : r.skor >= 80 ? 'KEREN!' : 'LEVEL SELESAI!';
  const bintangHtml = [0, 1, 2].map(i => `<span class="bin text-5xl ${i < b ? '' : 'grayscale opacity-30'}" style="animation-delay:${.3 + i * .35}s">⭐</span>`).join('');
  const xp = r.xp > 0 ? `<p class="text-sm font-extrabold text-violet-200 bg-violet-500/25 border border-violet-300/30 rounded-xl px-3 py-2">+${r.xp} XP</p>`
    : (ok ? '<p class="text-xs text-slate-400">XP level ini sudah pernah kamu dapat.</p>' : '');
  const lencana = (r.lencanaBaru || []).map(n => `<p class="text-sm font-bold text-amber-200 bg-amber-400/20 border border-amber-300/30 rounded-xl px-3 py-2">🏅 Lencana baru: ${esc(n)}</p>`).join('');
  const ulasan = (r.ulasan || []).map(u => `<li class="flex gap-3 p-3 rounded-xl bg-white/5"><span aria-hidden="true">✅</span>
    <div><p class="text-sm font-semibold">${esc(u.judul)}</p><p class="text-xs text-slate-400 mt-0.5">${esc(u.keterangan)}</p></div></li>`).join('');
  const nextL = INFO_LEVEL.find(x => x.level === level + 1);
  const tamatSemua = ok && !nextL && SUDAH.length >= MAKS;
  const banner = ok && nextL ? `<p class="text-sm font-bold text-emerald-200 bg-emerald-500/20 border border-emerald-300/30 rounded-xl px-3 py-2">🔓 Level ${nextL.level} terbuka: ${esc(nextL.judul)}</p>`
    : tamatSemua ? '<p class="text-sm font-bold text-amber-200 bg-amber-400/20 border border-amber-300/30 rounded-xl px-3 py-2">🎓 Selamat! Semua level sudah kamu selesaikan.</p>' : '';
  const saranBintang = ok && b < 3 ? `<p class="text-xs text-slate-400 text-center mt-2">Main lagi untuk mengejar ${b < 2 ? '⭐⭐ (skor 80+)' : '⭐⭐⭐ (skor 90+)'}.</p>` : '';
  const tile = (t, v) => `<div class="rounded-xl bg-white/5 border border-white/10 py-2"><p class="text-[10px] font-bold tracking-wider text-slate-400">${t}</p><p class="font-extrabold text-lg">${v}</p></div>`;

  const h = $('hasil');
  h.classList.remove('hidden');
  h.innerHTML = `
    <div class="text-center">
      <p class="text-xs font-extrabold tracking-[.3em] text-fuchsia-300">LEVEL ${level} &middot; ${esc(l.judul || '')}</p>
      <h2 class="text-3xl font-extrabold mt-1 ${ok ? 'text-amber-300' : 'text-slate-200'}">${ok ? '🏆' : '💪'} ${judul}</h2>
      ${ok ? `<div class="mt-3" aria-label="${b} bintang">${bintangHtml}</div>` : ''}
      <p id="skor-angka" class="text-6xl font-extrabold mt-2 ${ok ? 'text-emerald-300' : 'text-slate-300'}">0</p>
      <p class="text-xs text-slate-400">SKOR</p>
    </div>
    ${!ok ? `<p class="text-sm text-rose-200 bg-rose-500/15 border border-rose-300/25 rounded-xl px-3 py-2 mt-4 text-center">${esc(r.ringkas)}</p>` : ''}
    <div class="grid ${PORT.d.meta.jebakan > 0 ? 'grid-cols-4' : 'grid-cols-3'} gap-2 text-center mt-4">${tile('LANGKAH', PORT.gerak)}${tile('WAKTU', fmtWaktu(PORT.selesaiMs))}${tile('COMBO', '×' + PORT.terbaik)}${PORT.d.meta.jebakan > 0 ? tile('JEBAKAN', PORT.kena + '×') : ''}</div>
    <div class="mt-4 space-y-2">${banner}${xp}${lencana}
      <p class="text-xs text-slate-400 text-center">Level ${r.level.level} &middot; ${esc(r.level.nama)} &middot; ${r.level.xp} XP</p></div>
    ${ulasan ? `<details class="mt-4 rounded-xl border border-white/10 p-3" ${ok ? '' : 'open'}><summary class="cursor-pointer text-xs font-extrabold tracking-wider text-slate-300">📖 CATATAN BELAJAR</summary><ul class="space-y-2 mt-3">${ulasan}</ul></details>` : ''}
    <div class="mt-5 space-y-3">
      ${ok && nextL ? `<button onclick="level++;renderMenu();mulai()" class="w-full py-3.5 rounded-xl bg-gradient-to-r from-emerald-500 to-teal-500 text-white font-extrabold shadow-lg shadow-emerald-900/40 hover:brightness-110 active:scale-[.99] transition">LEVEL ${nextL.level}: ${esc(nextL.judul).toUpperCase()} ▶</button>` : ''}
      <div class="flex flex-col sm:flex-row gap-3">
        <button onclick="mulai()" class="flex-1 py-3 rounded-xl ${ok && nextL ? 'border border-white/20 text-slate-200 font-bold hover:bg-white/10' : 'bg-gradient-to-r from-fuchsia-600 to-indigo-600 text-white font-extrabold shadow-lg hover:brightness-110'} transition">${ok ? '↻ MAIN LAGI' : '↻ COBA LAGI'}</button>
        <button onclick="ulangi()" class="flex-1 py-3 rounded-xl border border-white/20 text-slate-200 font-bold hover:bg-white/10 transition">🗺️ PETA LEVEL</button>
      </div>
      ${saranBintang}
    </div>`;
  // skor naik pelan-pelan
  const t0 = performance.now(), el = $('skor-angka');
  (function naik(t) { const p = Math.min(1, (t - t0) / 900); el.textContent = Math.round(r.skor * (1 - Math.pow(1 - p, 3))); if (p < 1) requestAnimationFrame(naik); })(t0);
  if (ok) hujan(h);
  window.scrollTo({top: 0, behavior: 'smooth'});
}

function tampilHasil(r) {
  if (KODE === 'port') return tampilHasilGame(r);
  if (r.lulus && !SUDAH.includes(level)) SUDAH.push(level);
  const ok = r.lulus;
  const ulasan = (r.ulasan || []).map(u =>
    `<li class="flex gap-3 p-3 rounded-xl ${u.ok ? 'bg-emerald-50' : 'bg-rose-50'}"><span aria-hidden="true">${u.ok ? '✅' : '❌'}</span>
       <div><p class="text-sm font-semibold text-slate-800">${esc(u.judul)}</p><p class="text-xs text-slate-600 mt-0.5">${esc(u.keterangan)}</p></div></li>`).join('');
  const lencana = (r.lencanaBaru || []).map(n => `<p class="text-sm font-semibold text-amber-700 bg-amber-50 rounded-xl px-3 py-2">🏅 Lencana baru: ${esc(n)}</p>`).join('');
  const xp = r.xp > 0
    ? `<p class="text-sm font-bold text-violet-700 bg-violet-50 rounded-xl px-3 py-2">+${r.xp} XP</p>`
    : (ok ? '<p class="text-xs text-slate-500">XP untuk pencapaian ini sudah pernah kamu dapat.</p>' : '');

  $('hasil').classList.remove('hidden');
  $('hasil').innerHTML = `
    <div class="text-center space-y-1">
      <div class="text-5xl" aria-hidden="true">${ok ? '🏆' : '💪'}</div>
      ${KODE === 'port' && ok ? `<p class="text-3xl tracking-widest" aria-label="${r.skor >= 90 ? 3 : r.skor >= 80 ? 2 : 1} bintang">${'⭐'.repeat(r.skor >= 90 ? 3 : r.skor >= 80 ? 2 : 1)}<span class="opacity-20">${'⭐'.repeat(r.skor >= 90 ? 0 : r.skor >= 80 ? 1 : 2)}</span></p>` : ''}
      <h2 class="text-xl font-bold text-slate-800">${ok ? 'Misi berhasil!' : 'Belum berhasil, coba lagi ya'}</h2>
      <p class="text-5xl font-extrabold ${ok ? 'text-emerald-600' : 'text-slate-700'}">${r.skor}</p>
      <p class="text-sm text-slate-500">${esc(r.ringkas)}</p>
    </div>
    <div class="mt-4 space-y-2">${xp}${lencana}
      <p class="text-xs text-slate-500">Level ${r.level.level} &middot; ${esc(r.level.nama)} &middot; ${r.level.xp} XP</p>
    </div>
    ${ulasan ? `<p class="text-xs font-bold text-slate-400 uppercase tracking-wider mt-5 mb-2">${KODE === 'port' ? 'Catatan belajar' : 'Ulasan'}</p><ul class="space-y-2">${ulasan}</ul>` : ''}
    <div class="mt-5 flex flex-col sm:flex-row gap-3">
      ${(KODE === 'topologi' || KODE === 'port') && ok && level < MAKS ? '<button onclick="level++;renderMenu();mulai()" class="flex-1 py-3 rounded-xl bg-emerald-600 text-white font-semibold hover:bg-emerald-700 transition">Level berikutnya</button>' : ''}
      <button onclick="ulangi()" class="flex-1 py-3 rounded-xl bg-indigo-600 text-white font-semibold hover:bg-indigo-700 transition">${ok ? 'Main lagi' : 'Coba lagi'}</button>
      <a href="${URL_ARENA}" class="flex-1 py-3 rounded-xl border border-slate-200 text-center text-slate-600 font-semibold hover:bg-slate-50 transition">Kembali ke Arena</a>
    </div>`;
  window.scrollTo({top: 0, behavior: 'smooth'});
}

// ---------------------------------------------------------------
// GAME 1: SUSUN TOPOLOGI (klik dua perangkat untuk memasang kabel)
// ---------------------------------------------------------------
const IKON = {pc:'🖥️', switch:'🔀', router:'📡', server:'🗄️', isp:'☁️'};
const TOPO = {
  d: null, kabel: new Set(), pilih: null,
  mulai(d) { this.d = d; this.kabel = new Set(); this.pilih = null; this.gambar(); },
  node(id) { return this.d.node.find(n => n.id === id); },
  klik(id) {
    if (this.pilih === null) this.pilih = id;
    else if (this.pilih === id) this.pilih = null;
    else {
      const k = [this.pilih, id].sort().join('|');
      this.kabel.has(k) ? this.kabel.delete(k) : this.kabel.add(k);
      this.pilih = null;
    }
    this.gambar();
  },
  lepas(k) { this.kabel.delete(k); this.gambar(); },
  reset() { this.kabel.clear(); this.pilih = null; this.gambar(); },
  periksa() { kirim([...this.kabel].map(k => k.split('|'))); },
  gambar() {
    const garis = [...this.kabel].map(k => {
      const [a, b] = k.split('|').map(id => this.node(id));
      return `<g onclick="TOPO.lepas('${k}')" class="cursor-pointer">
        <line x1="${a.x}" y1="${a.y}" x2="${b.x}" y2="${b.y}" stroke="transparent" stroke-width="20"/>
        <line x1="${a.x}" y1="${a.y}" x2="${b.x}" y2="${b.y}" stroke="#6366f1" stroke-width="4" stroke-linecap="round"/></g>`;
    }).join('');
    const titik = this.d.node.map(n => {
      const aktif = this.pilih === n.id;
      return `<g onclick="TOPO.klik('${n.id}')" class="cursor-pointer">
        <circle cx="${n.x}" cy="${n.y}" r="30" fill="${aktif ? '#eef2ff' : '#fff'}" stroke="${aktif ? '#6366f1' : '#cbd5e1'}" stroke-width="${aktif ? 4 : 2}"/>
        <text x="${n.x}" y="${n.y}" font-size="26" text-anchor="middle" dominant-baseline="central">${IKON[n.tipe] || '❓'}</text>
        <text x="${n.x}" y="${n.y + 46}" font-size="13" font-weight="600" text-anchor="middle" fill="#334155">${esc(n.nama)}</text></g>`;
    }).join('');
    const petunjuk = this.pilih ? `Pilih perangkat kedua untuk dihubungkan dengan ${esc(this.node(this.pilih).nama)}.` : 'Klik satu perangkat untuk mulai memasang kabel.';
    $('papan').innerHTML = `
      <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">${esc(this.d.judul)}</p>
      <p class="text-sm text-slate-700 mt-1 mb-3">${esc(this.d.misi)}</p>
      <svg viewBox="0 0 600 350" class="w-full h-auto select-none bg-slate-50 rounded-2xl border border-slate-100">${garis}${titik}</svg>
      <p class="text-xs text-slate-500 mt-3">${petunjuk} Kabel terpasang: <b>${this.kabel.size}</b></p>
      <div class="mt-3 grid grid-cols-2 gap-3">
        <button onclick="TOPO.reset()" class="py-3 rounded-xl border border-slate-200 text-slate-600 font-semibold hover:bg-slate-50 transition">Lepas semua</button>
        <button onclick="TOPO.periksa()" class="py-3 rounded-xl bg-indigo-600 text-white font-semibold hover:bg-indigo-700 transition">Periksa</button>
      </div>`;
  },
};

// ---------------------------------------------------------------
// GAME 2 dan 3: KUIS (Detektif Jaringan, Subnet Racer)
// ---------------------------------------------------------------
const KUIS = {
  d: null, i: 0, jwb: [], t: null, selesai: false,
  mulai(d) { this.d = d; this.i = 0; this.jwb = []; this.selesai = false; this.gambar(); },
  gambar() {
    const s = this.d.soal[this.i], n = this.d.soal.length, dt = this.d.detik;
    $('papan').innerHTML = `
      <div class="flex items-center justify-between text-xs font-semibold text-slate-400 mb-2">
        <span>Soal ${this.i + 1} dari ${n}</span>
        ${dt ? `<span>⏱ <span id="sisa">${dt}</span> detik</span>` : ''}
      </div>
      ${dt ? `<div class="h-1.5 bg-slate-100 rounded-full overflow-hidden mb-4"><div id="bar" class="h-full bg-indigo-500" style="width:100%;transition:width ${dt}s linear"></div></div>` : '<div class="mb-4"></div>'}
      ${s.judul ? `<h3 class="font-bold text-slate-800">${esc(s.judul)}</h3>` : ''}
      ${s.cerita ? `<p class="text-sm text-slate-600 mt-1">${esc(s.cerita)}</p>` : ''}
      ${s.bukti ? `<pre class="mt-3 bg-slate-900 text-emerald-300 text-xs rounded-xl p-4 overflow-x-auto whitespace-pre-wrap">${esc(s.bukti)}</pre>` : ''}
      <p class="font-semibold text-slate-800 mt-4 mb-3">${esc(s.teks)}</p>
      <div class="grid gap-2">${s.pilihan.map((p, j) =>
        `<button onclick="KUIS.jawab(${j})" class="text-left p-3.5 rounded-xl border-2 border-slate-100 hover:border-indigo-300 hover:bg-indigo-50 text-sm transition">${esc(p)}</button>`).join('')}</div>`;
    if (dt) this.timer(dt);
  },
  timer(dt) {
    clearInterval(this.t);
    let sisa = dt;
    setTimeout(() => { const b = $('bar'); if (b) b.style.width = '0%'; }, 50);
    this.t = setInterval(() => {
      sisa--;
      const e = $('sisa'); if (e) e.textContent = Math.max(0, sisa);
      if (sisa <= 0) this.jawab(null);
    }, 1000);
  },
  jawab(j) {
    if (this.selesai) return;
    clearInterval(this.t);
    this.jwb.push(j);
    this.i++;
    if (this.i < this.d.soal.length) this.gambar();
    else { this.selesai = true; kirim(this.jwb); }
  },
};

// ---------------------------------------------------------------
// GAME 4: PASANGKAN KARTU TKJ (kartu memori, satu level = satu materi)
// Alur: intro level -> intip kartu -> kartu ditutup -> cocokkan sambil jaga combo -> level clear.
// Semua langkah tetap dinilai ulang di server.
// ---------------------------------------------------------------
const PORT = {
  d: null, buka: [], cocok: new Set(), langkah: [], kunci: true, gerak: 0, combo: 0, terbaik: 0, kena: 0, berakhir: false,
  intip: false, hitung: 0, t0: 0, selesaiMs: 0, tick: null, sesi: 0,
  el: id => $('k' + id),
  chipHtml: daftar => (daftar || []).map(c => `<span class="cp">${esc(c)}</span>`).join(''),
  lapis(html, ms) {
    const l = $('lapis'); l.innerHTML = html; l.classList.remove('hidden');
    return new Promise(r => setTimeout(() => { l.classList.add('hidden'); r(); }, ms));
  },
  mulai(d) {
    clearInterval(this.tick);
    const s = ++this.sesi;
    Object.assign(this, {d, buka: [], cocok: new Set(), langkah: [], kunci: true, gerak: 0, combo: 0, terbaik: 0, kena: 0, berakhir: false, intip: false, t0: 0, selesaiMs: 0});
    this.bangun();
    const m = d.meta, chip = this.chipHtml(m.chip);
    this.lapis(`<div class="pop-besar"><p class="text-xs font-extrabold tracking-[.3em] text-fuchsia-300">LEVEL ${level} &middot; ${esc(m.tema).toUpperCase()}</p>
      <p class="text-5xl my-2" aria-hidden="true">${esc(m.ikon)}</p><p class="text-2xl font-extrabold">${esc(m.judul)}</p>
      <p class="text-xs text-slate-400 mt-1">Kelas ${esc(m.kelas)} &middot; ${m.pasang} pasang kartu</p>
      ${chip ? `<div class="flex flex-wrap justify-center gap-1.5 mt-3">${chip}</div>` : ''}</div>`, chip ? 2800 : 1700)
      .then(() => { if (s === this.sesi) this.mulaiIntip(); });
  },
  bangun() {
    const m = this.d.meta, total = m.pasang, chip = this.chipHtml(m.chip);
    const kartu = this.d.kartu.map((k, i) => {
      const panjang = String(k.teks).length > 9;
      const depan = k.jebakan
        ? `<div class="mk dp j"><span class="lb">Jebakan</span><span class="text-2xl leading-none" aria-hidden="true">${esc(k.ikon)}</span><span class="text-xs mt-0.5">${esc(k.teks)}</span></div>`
        : `<div class="mk dp ${k.jenis === (m.label || [])[0] ? 't' : 'a'}"><span class="lb">${esc(k.jenis)}</span><span class="${panjang ? 'text-xs sm:text-[13px] leading-snug' : 'text-lg'}">${esc(k.teks)}</span></div>`;
      return `<button id="k${k.id}" onclick="PORT.balik(${k.id})" class="k3 masuk" style="animation-delay:${i * 45}ms" aria-label="Kartu">
        <div class="dlm"><div class="mk bl" aria-hidden="true">${esc(m.ikon)}</div>${depan}</div></button>`;
    }).join('');
    $('papan').innerHTML = `
      <div class="flex items-center justify-between gap-2 mb-3">
        <p class="text-sm font-extrabold truncate"><span aria-hidden="true">${esc(m.ikon)}</span> Level ${level}: ${esc(m.judul)}</p>
        <div class="flex items-center gap-3 shrink-0 text-xs font-bold text-slate-300">⏱ <span id="h-waktu">${m.waktu ? fmtWaktu(m.waktu * 1000) : '0:00'}</span>
          <button type="button" onclick="gantiSuara()" class="text-base" aria-label="Nyalakan atau matikan suara"><span class="btn-suara">${suara ? '🔊' : '🔇'}</span></button></div>
      </div>
      ${chip ? `<div class="flex flex-wrap gap-1.5 mb-3"><span class="cp !bg-fuchsia-500/25 !border-fuchsia-300/30 !text-fuchsia-100">${esc(m.tema)}</span>${chip}</div>` : ''}
      <div class="h-2 rounded-full bg-white/10 overflow-hidden mb-3"><div id="h-bar" class="h-full rounded-full bg-gradient-to-r from-fuchsia-500 to-amber-300 transition-all duration-500" style="width:0%"></div></div>
      <div class="grid grid-cols-3 gap-2 mb-3 text-center">
        <div class="rounded-xl bg-white/5 border border-white/10 py-1.5"><p class="text-[10px] font-bold tracking-wider text-slate-400">PASANGAN</p><p id="h-ketemu" class="font-extrabold">0/${total}</p></div>
        <div class="rounded-xl bg-white/5 border border-white/10 py-1.5"><p class="text-[10px] font-bold tracking-wider text-slate-400">LANGKAH</p><p id="h-langkah" class="font-extrabold">0${m.gerak ? '/' + m.gerak : ''}</p></div>
        <div class="rounded-xl bg-white/5 border border-white/10 py-1.5 px-2"><p class="text-[10px] font-bold tracking-wider text-slate-400">COMBO</p><p id="h-combo" class="font-extrabold">×0</p>
          <div id="h-seg" class="flex gap-0.5 mt-1"><i class="seg"></i><i class="seg"></i><i class="seg"></i><i class="seg"></i><i class="seg"></i></div></div>
      </div>
      <div id="intip" class="hidden rounded-xl bg-amber-400/15 border border-amber-300/40 p-3 mb-3"></div>
      <div class="papan-kartu">${kartu}</div>
      <div id="fakta" class="mt-4 min-h-[3.5rem] rounded-xl bg-white/5 border border-white/10 p-3 text-sm text-slate-300">💡 Cocokkan istilah dengan artinya. Fakta materi muncul di sini setiap pasangan cocok.</div>
      <div id="lapis" class="lapis hidden"></div>`;
  },
  mulaiIntip() {
    // Level tanpa intip: kartu langsung tertutup, permainan dimulai
    if (this.d.meta.intip <= 0) { this.intip = true; this.siap(); return; }
    this.intip = true; this.hitung = this.d.meta.intip;
    this.d.kartu.forEach(k => this.el(k.id).classList.add('buka'));
    const i = $('intip'); i.classList.remove('hidden');
    i.innerHTML = `<div class="flex items-center justify-between gap-3"><p class="text-sm text-amber-100">👀 <b>Hafalkan posisinya!</b> Kartu ditutup dalam <b id="intip-hitung">${this.hitung}</b> detik.</p>
      <button type="button" onclick="PORT.siap()" class="shrink-0 px-3 py-1.5 rounded-lg bg-amber-400 text-slate-900 text-xs font-extrabold hover:bg-amber-300 transition">SAYA SIAP</button></div>
      <div class="h-1 rounded-full bg-white/10 mt-2 overflow-hidden"><div id="intip-bar" class="h-full bg-amber-300" style="width:100%;transition:width ${this.hitung}s linear"></div></div>`;
    setTimeout(() => { const b = $('intip-bar'); if (b) b.style.width = '0%'; }, 60);
    this.tick = setInterval(() => {
      if (--this.hitung <= 0) this.siap();
      else { const e = $('intip-hitung'); if (e) e.textContent = this.hitung; }
    }, 1000);
  },
  siap() {
    if (!this.intip) return;
    clearInterval(this.tick);
    this.intip = false;
    $('intip').classList.add('hidden');
    this.d.kartu.forEach(k => this.el(k.id).classList.remove('buka'));
    bunyi('mulai');
    const s = this.sesi, m = this.d.meta;
    setTimeout(() => {
      if (s !== this.sesi) return;
      this.kunci = false; this.t0 = Date.now();
      this.tick = setInterval(() => {
        const e = $('h-waktu'); if (!e) return;
        const lalu = Date.now() - this.t0;
        if (m.waktu) {
          const sisa = m.waktu * 1000 - lalu;
          e.textContent = fmtWaktu(Math.max(0, sisa) + 999);
          e.className = sisa <= 10000 ? 'text-rose-400 font-extrabold' : '';
          if (sisa <= 0) this.habis('waktu');
        } else e.textContent = fmtWaktu(lalu);
      }, 250);
      $('fakta').innerHTML = m.intip <= 0
        ? '🙈 <b>Tanpa intip!</b> Buka kartu satu per satu dan ingat posisinya.'
        : '🎯 <b>Mulai!</b> Buka dua kartu yang berpasangan.';
    }, 550);
  },
  hud() {
    const m = this.d.meta, t = m.pasang, k = this.cocok.size / 2;
    $('h-ketemu').textContent = `${k}/${t}`;
    const l = $('h-langkah');
    l.textContent = m.gerak ? `${this.gerak}/${m.gerak}` : this.gerak;
    l.className = 'font-extrabold ' + (m.gerak && this.gerak >= m.gerak - 2 ? 'text-rose-400' : '');
    $('h-bar').style.width = (k / t * 100) + '%';
    $('h-combo').textContent = '×' + this.combo;
    $('h-combo').className = 'font-extrabold ' + (this.combo >= 3 ? 'text-orange-400' : '');
    document.querySelectorAll('#h-seg i').forEach((e, i) => e.classList.toggle('isi', i < Math.min(this.combo, 5)));
  },
  fakta(html) {
    const f = $('fakta'); f.innerHTML = html;
    f.classList.remove('pop-besar'); void f.offsetWidth; f.classList.add('pop-besar');
  },
  balik(id) {
    if (this.kunci || this.intip || this.berakhir || this.cocok.has(id) || this.buka.includes(id)) return;
    bunyi('balik');
    this.buka.push(id); this.langkah.push(id);
    this.el(id).classList.add('buka');
    if (this.buka.length < 2) return;

    const [a, b] = this.buka, ka = this.d.kartu[a], kb = this.d.kartu[b], m = this.d.meta, s = this.sesi;
    const jebak = !!(ka.jebakan || kb.jebakan), sama = !jebak && ka.pasang === kb.pasang;
    this.gerak += jebak ? 2 : 1; this.kunci = true; // membuka kartu jebakan = 1 langkah + 1 langkah hukuman
    // Langkah sudah mentok dan masih ada pasangan yang belum ketemu: level gagal
    const mentok = () => m.gerak && this.gerak >= m.gerak && this.cocok.size < m.pasang * 2;
    if (sama) {
      this.combo++; this.terbaik = Math.max(this.terbaik, this.combo);
      setTimeout(() => {
        if (s !== this.sesi || this.berakhir) return;
        [a, b].forEach(x => { this.cocok.add(x); this.el(x).classList.add('cocok'); ledakan(this.el(x), 6); });
        this.buka = []; this.kunci = false;
        bunyi('cocok', this.combo);
        if (this.combo >= 2) melayang(this.el(b), `🔥 COMBO ×${this.combo}`, 'text-orange-300 text-lg');
        const i = this.d.info[ka.pasang];
        this.fakta(`<b class="text-emerald-300">✅ ${esc(i.judul)}</b><br><span class="text-slate-300">${esc(i.keterangan)}</span>`);
        this.hud();
        if (this.cocok.size === m.pasang * 2) this.tamat();
        else if (mentok()) this.habis('langkah');
      }, 480);
    } else {
      this.combo = 0;
      if (jebak) this.kena++;
      setTimeout(() => {
        if (s !== this.sesi || this.berakhir) return;
        [a, b].forEach(x => this.el(x).classList.add('salah'));
        bunyi('salah');
        if (navigator.vibrate) navigator.vibrate(jebak ? [40, 40, 60] : 40);
        const kj = ka.jebakan ? ka : kb.jebakan ? kb : null;
        this.fakta(kj
          ? `<span class="text-rose-300">${esc(kj.ikon)} Kena jebakan <b>${esc(kj.teks)}</b>! Langkahmu bertambah 1.</span>`
          : '<span class="text-rose-300">❌ Belum cocok. Ingat posisinya ya!</span>');
        this.hud();
      }, 480);
      setTimeout(() => {
        if (s !== this.sesi || this.berakhir) return;
        [a, b].forEach(x => { const e = this.el(x); e.classList.remove('buka', 'salah'); });
        this.buka = [];
        if (mentok()) { this.habis('langkah'); return; }
        this.kunci = false;
      }, 1250);
    }
  },
  tamat() {
    clearInterval(this.tick);
    this.kunci = true; this.berakhir = true; this.selesaiMs = Date.now() - this.t0;
    const s = this.sesi;
    bunyi('menang');
    this.d.kartu.forEach((k, i) => setTimeout(() => { if (s === this.sesi && !k.jebakan) ledakan(this.el(k.id), 4); }, i * 60));
    this.lapis('<div class="pop-besar"><p class="text-5xl mb-2" aria-hidden="true">🎉</p><p class="text-3xl font-extrabold tracking-wide text-amber-300">LEVEL CLEAR!</p><p class="text-xs text-slate-300 mt-2">Menghitung skor…</p></div>', 1500)
      .then(() => { if (s === this.sesi) kirim(this.langkah); });
  },
  // Waktu atau batas langkah habis sebelum semua pasangan ketemu
  habis(alasan) {
    if (this.berakhir) return;
    clearInterval(this.tick);
    this.kunci = true; this.berakhir = true; this.selesaiMs = Date.now() - this.t0;
    const s = this.sesi, waktu = alasan === 'waktu';
    bunyi('kalah');
    // Kartu yang baru dibuka sebelah (belum sempat dipasangkan) tidak dikirim, supaya jumlah langkah genap
    const kirimLangkah = this.langkah.slice(0, this.langkah.length - (this.langkah.length % 2));
    this.lapis(`<div class="pop-besar"><p class="text-5xl mb-2" aria-hidden="true">${waktu ? '⏰' : '👣'}</p><p class="text-3xl font-extrabold tracking-wide text-rose-300">${waktu ? 'WAKTU HABIS!' : 'LANGKAH HABIS!'}</p><p class="text-xs text-slate-300 mt-2">Menghitung hasil…</p></div>`, 1500)
      .then(() => { if (s === this.sesi) kirim(kirimLangkah); });
  },
};

const GAME = {topologi: TOPO, detektif: KUIS, subnet: KUIS, port: PORT};
renderMenu();
// Konfirmasi keluar: aktif selama papan permainan tampil
KeluarGame.pasang({aktif: () => !$('papan').classList.contains('hidden')});
</script>
@endpush