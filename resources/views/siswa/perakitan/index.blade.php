@extends('layouts.app')
@section('title', 'Simulasi Perakitan PC - Konekta')
@section('page-title', 'Simulasi Perakitan PC')

@section('content')
@include('siswa.simulasi._tab', ['lebar' => 'max-w-[96rem]'])
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@500;700;800&display=swap" rel="stylesheet">
<style>
.pc{--bg:#080c1c;--pn:rgba(18,24,54,.74);--ln:rgba(148,163,255,.2);--ac:#5eead4;--ok:#34d399;--er:#fb7185;--tx:#eef2ff;--mu:#a9b6dd;
 position:relative;font-family:Sora,system-ui,sans-serif;color:var(--tx);border-radius:28px;padding:1rem;max-width:96rem;margin:0 auto;container-type:inline-size;
 background:radial-gradient(900px 480px at 6% -8%,rgba(139,92,246,.5),transparent 60%),radial-gradient(820px 460px at 104% 2%,rgba(14,165,233,.42),transparent 55%),radial-gradient(900px 520px at 50% 112%,rgba(236,72,153,.32),transparent 60%),linear-gradient(160deg,#0c1236,#0a0f28 55%,#150b2e)}
.pc.layar{height:var(--h);display:grid;grid-template-rows:auto minmax(0,1fr) auto;gap:.65rem;padding:.8rem 1rem}
.latar{position:absolute;inset:0;overflow:hidden;border-radius:inherit;pointer-events:none;z-index:0}
.latar i{position:absolute;border-radius:50%;filter:blur(70px);opacity:.5}
.latar .o1{width:340px;height:340px;background:#7c3aed;left:-120px;top:38%;animation:melayang 16s ease-in-out infinite}
.latar .o2{width:300px;height:300px;background:#06b6d4;right:-100px;top:10%;animation:melayang 19s ease-in-out infinite reverse}
.latar .o3{width:280px;height:280px;background:#ec4899;left:40%;bottom:-120px;animation:melayang 22s ease-in-out infinite}
@keyframes melayang{0%,100%{transform:translate(0,0)}50%{transform:translate(40px,30px)}}
.pc>*:not(.latar){position:relative;z-index:1}

/* ---- baris atas ---- */
.atas{display:flex;align-items:center;flex-wrap:wrap;gap:.55rem .9rem}
.judul{display:flex;align-items:center;gap:.6rem}
.ikon{width:2.4rem;height:2.4rem;border-radius:.8rem;display:flex;align-items:center;justify-content:center;font-size:1.25rem;background:linear-gradient(135deg,#8b5cf6,#06b6d4);box-shadow:0 8px 22px -8px rgba(139,92,246,.85)}
.pc h1{font-size:1.2rem;font-weight:800;letter-spacing:-.02em;line-height:1.1;white-space:nowrap;background:linear-gradient(90deg,#fff 0%,#67e8f9 45%,#f0abfc 100%);-webkit-background-clip:text;background-clip:text;color:transparent}
.pills{display:flex;flex-wrap:wrap;gap:.35rem;flex:1;min-width:0}
.pill{display:inline-flex;align-items:center;gap:.3rem;padding:.3rem .65rem;border-radius:999px;font-size:.72rem;font-weight:700;background:rgba(var(--rgb),.16);border:1px solid rgba(var(--rgb),.55);color:var(--c);white-space:nowrap}
.cekbox{display:flex;gap:.45rem;align-items:center;padding:.35rem .7rem;border-radius:999px;background:rgba(251,191,36,.1);border:1px solid rgba(251,191,36,.4);font-size:.74rem;font-weight:700;color:#fde68a;cursor:pointer;white-space:nowrap}
.cekbox input{accent-color:#fbbf24;width:1rem;height:1rem}
.chip{display:inline-flex;align-items:center;gap:.35rem;border-radius:999px;padding:.35rem .85rem;font-size:.85rem;font-weight:700;color:#a7f3d0;font-variant-numeric:tabular-nums;background:linear-gradient(135deg,rgba(94,234,212,.2),rgba(168,85,247,.2));border:1px solid rgba(94,234,212,.5);box-shadow:0 0 24px -6px rgba(94,234,212,.7)}
.pc p,.pc small{color:var(--mu);font-size:.85rem;margin:0}
.kanan{display:flex;align-items:center;gap:.5rem}
.tombol{cursor:pointer;font-family:inherit;transition:.2s}
.tombol:hover{filter:brightness(1.18);transform:translateY(-1px)}
.tombol svg{width:.9rem;height:.9rem}

/* ---- tengah: papan + panel komponen ---- */
.rakit{display:grid;gap:.8rem;min-height:0}
.pc.layar .rakit{grid-template-columns:minmax(0,1fr) clamp(19rem,34%,29rem);align-items:stretch}
.kiri{min-width:0;min-height:0;display:flex;flex-direction:column}
.papan-wrap{position:relative;flex:1;min-height:0;display:flex}
.board{position:relative;flex:1;min-width:0;min-height:0;display:flex;background:linear-gradient(180deg,#070b1d,#0a1030);border-radius:22px;padding:.4rem;box-shadow:0 24px 60px -26px rgba(139,92,246,.75)}
.board::before{content:'';position:absolute;inset:0;border-radius:22px;padding:1.5px;background:linear-gradient(135deg,#8b5cf6,#38bdf8,#34d399,#f472b6);-webkit-mask:linear-gradient(#000 0 0) content-box,linear-gradient(#000 0 0);-webkit-mask-composite:xor;mask:linear-gradient(#000 0 0) content-box,linear-gradient(#000 0 0);mask-composite:exclude;pointer-events:none}
.board svg{display:block;width:100%;height:auto;user-select:none}
.pc.layar .board svg{flex:1;min-width:0;min-height:0;height:100%}
.zone{cursor:pointer;transition:.15s}
.zone.hot{stroke:var(--zc,#5eead4);stroke-width:3;stroke-dasharray:none;fill:var(--zc,#5eead4);fill-opacity:.16;animation:glow 1s infinite alternate}
.zone.hot.besar{fill-opacity:0}
.x{cursor:pointer}
@keyframes glow{from{opacity:.55}to{opacity:1}}
#pesan{position:absolute;top:.8rem;left:50%;transform:translateX(-50%);z-index:6;max-width:90%;padding:.45rem .9rem;border-radius:999px;background:rgba(60,12,30,.92);border:1px solid rgba(251,113,133,.7);color:#fecdd3;font-size:.8rem;font-weight:600;text-align:center;box-shadow:0 10px 30px -10px rgba(0,0,0,.8)}
#pesan:empty{display:none}
#hasil{position:absolute;left:.8rem;right:.8rem;bottom:.8rem;z-index:6;max-height:62%;overflow:auto}
#hasil:empty{display:none}
.vonis{position:relative;border-radius:18px;padding:.9rem 2.6rem .9rem 1rem;animation:pop .35s;box-shadow:0 16px 40px -12px rgba(0,0,0,.85);backdrop-filter:blur(8px);-webkit-backdrop-filter:blur(8px)}
@keyframes pop{from{transform:translateY(8px);opacity:0}}
.vonis.ok{background:linear-gradient(135deg,rgba(6,58,44,.95),rgba(8,40,70,.95));border:1px solid rgba(52,211,153,.7)}
.vonis.bad{background:linear-gradient(135deg,rgba(66,14,34,.96),rgba(40,12,52,.95));border:1px solid rgba(251,113,133,.7)}
.vonis ul{margin:.5rem 0 0 1.1rem;list-style:disc;font-size:.8rem;color:var(--tx)}
.vonis p{font-size:.8rem}
.tutup{position:absolute;top:.55rem;right:.55rem;width:1.7rem;height:1.7rem;border-radius:50%;border:1px solid rgba(255,255,255,.25);background:rgba(255,255,255,.08);color:#fff;font-size:.8rem;cursor:pointer;font-family:inherit}
.tutup:hover{background:rgba(255,255,255,.2)}

/* ---- panel komponen (satu kategori per tab) ---- */
.bin{position:relative;display:flex;flex-direction:column;min-height:0;background:var(--pn);backdrop-filter:blur(10px);-webkit-backdrop-filter:blur(10px);border:1px solid var(--ln);border-radius:22px;padding:.7rem;box-shadow:0 18px 40px -26px rgba(0,0,0,.8)}
.bin::before{content:'';position:absolute;left:0;right:0;top:0;height:3px;border-radius:22px 22px 0 0;background:linear-gradient(90deg,#8b5cf6,#38bdf8,#34d399,#fbbf24,#fb7185)}
.bin .jump{display:flex;flex-wrap:wrap;gap:.3rem;padding:.2rem 0 .55rem;border-bottom:1px solid var(--ln)}
.tab{padding:.28rem .6rem;border-radius:999px;border:1px solid rgba(var(--rgb,148,163,255),.5);background:rgba(var(--rgb,148,163,255),.1);color:var(--c,#c7d2fe);font-size:.68rem;font-weight:700;cursor:pointer;font-family:inherit;transition:.15s}
.tab:hover{background:rgba(var(--rgb,148,163,255),.28)}
.tab.done{border-color:var(--c)}
.tab.done::after{content:' ✓'}
.tab.on{background:var(--c);color:#07122b;border-color:var(--c);box-shadow:0 0 16px -4px rgba(var(--rgb),.95)}
.bin .isi{flex:1;min-height:0;overflow:auto;padding:.55rem .1rem .2rem}
.kat{display:none}
.kat.aktif{display:block}
.kat .parts{display:grid;grid-template-columns:repeat(auto-fill,minmax(8.3rem,1fr));gap:.5rem}
.part{position:relative;display:flex;flex-direction:column;align-items:center;gap:.35rem;padding:.55rem;border-radius:14px;border:1.5px solid rgba(var(--rgb),.3);background:linear-gradient(180deg,rgba(var(--rgb),.13),rgba(10,14,40,.85));color:var(--tx);text-align:center;cursor:grab;transition:.18s;outline:none}
.part:hover,.part:focus-visible{border-color:var(--c);transform:translateY(-3px);box-shadow:0 12px 26px -12px rgba(var(--rgb),.9)}
.part.pick{border-color:var(--c);background:linear-gradient(180deg,rgba(var(--rgb),.3),rgba(var(--rgb),.07));box-shadow:0 0 0 2px rgba(var(--rgb),.35)}
.part.pick::after{content:'✓';position:absolute;top:5px;right:5px;width:17px;height:17px;border-radius:50%;background:var(--c);color:#07122b;font-size:.64rem;font-weight:800;display:flex;align-items:center;justify-content:center}
.part .th{height:58px;display:flex;align-items:center;justify-content:center;width:100%;border-radius:10px;background:radial-gradient(circle at 50% 45%,rgba(var(--rgb),.25),transparent 72%)}
.part .th svg{height:100%;width:auto;max-width:100%}
.part b{display:block;font-size:.72rem;line-height:1.25}.part span{font-size:.64rem;color:var(--mu);line-height:1.3;display:block;margin-top:.1rem}
.spek{border-top:1px solid var(--ln);padding-top:.5rem;margin-top:.3rem}
.spek p{margin:.12rem 0;font-size:.7rem;line-height:1.35}.spek b{color:#c4b5fd}
@media(max-height:820px){.part .th{height:46px}.part span{display:none}.part{padding:.45rem}.kat .parts{gap:.4rem}.spek p{font-size:.66rem}}
@media(max-height:700px){.kat .parts{grid-template-columns:repeat(3,1fr)}.part .th{height:34px}.part b{font-size:.63rem}.part{padding:.35rem;gap:.2rem}.bin .jump{gap:.2rem}.tab{padding:.2rem .45rem;font-size:.62rem}.atas{gap:.4rem .7rem}.ikon{display:none}}

/* ---- baris bawah ---- */
.bawah{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:.6rem 1rem}
.progres{display:flex;align-items:center;flex-wrap:wrap;gap:.35rem .75rem;min-width:0}
.progres>b{font-size:.78rem;color:#e0e7ff;white-space:nowrap}
.progres-isi{display:flex;align-items:center;flex-wrap:wrap;gap:.35rem .75rem}
.ps{font-size:.78rem;color:var(--mu)}
.steps{display:flex;gap:.3rem;flex-wrap:wrap}
.steps i{--c:#a9b6dd;--rgb:148,163,255;font-style:normal;font-size:.68rem;font-weight:600;padding:.2rem .55rem;border-radius:999px;border:1px solid rgba(var(--rgb),.28);color:var(--mu)}
.steps i.on{--c:#34d399;--rgb:52,211,153;background:rgba(var(--rgb),.22);border-color:var(--c);color:var(--c)}
.aksi{display:flex;gap:.5rem}
.cta{padding:.7rem 1.3rem;border-radius:14px;border:0;font-weight:800;font-size:.88rem;color:#041428;background:linear-gradient(135deg,#34d399,#22d3ee 50%,#818cf8);box-shadow:0 12px 28px -12px rgba(34,211,238,.8);cursor:pointer;font-family:inherit;transition:.2s;white-space:nowrap}
.cta:hover:not(:disabled){transform:translateY(-2px);filter:brightness(1.08)}
.cta:disabled{opacity:.4;cursor:not-allowed;box-shadow:none}
.ghost{background:rgba(139,92,246,.14);color:#ddd6fe;box-shadow:none;border:1px solid rgba(167,139,250,.55)}
.ghost:hover:not(:disabled){background:rgba(139,92,246,.28)}
.pc button:focus-visible{outline:2px solid var(--ac);outline-offset:2px}
/* ---- layar penuh (bawaan browser, atau cadangan untuk browser yang tidak mendukung) ---- */
.pc:fullscreen{max-width:none;margin:0;border-radius:0;padding:.9rem 1.2rem;overflow:auto}
.pc:fullscreen.layar{overflow:hidden}
.pc:-webkit-full-screen{max-width:none;margin:0;border-radius:0;padding:.9rem 1.2rem;overflow:auto}
.pc.semu{position:fixed;inset:0;z-index:9999;margin:0;max-width:none;border-radius:0;overflow:auto;height:100dvh;padding:.9rem 1.2rem}
.pc.semu.layar{height:100dvh;overflow:hidden}
@media(prefers-reduced-motion:reduce){.latar i,.zone.hot,.vonis{animation:none}}
</style>

<div class="pc" id="pc">
    <div class="latar" aria-hidden="true"><i class="o1"></i><i class="o2"></i><i class="o3"></i></div>

    {{-- Baris atas --}}
    <div class="atas">
        <div class="judul">
            <span class="ikon" aria-hidden="true">🖥️</span>
            <h1>Simulasi Perakitan PC</h1>
        </div>
        <div id="butuh" class="pills"></div>
        <label class="cekbox">
            <input type="checkbox" id="gelang">
            ⚡ Gelang antistatik (ESD)
        </label>
        <div class="kanan">
            <span class="chip">⏱ <span id="timer">00:00</span></span>
            <button type="button" class="chip tombol" id="btn-penuh" aria-pressed="false" title="Layar penuh (tombol F)">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 4v5H4M15 4v5h5M9 20v-5H4M15 20v-5h5"/></svg>
                <span id="label-penuh">Layar penuh</span>
            </button>
        </div>
    </div>

    {{-- Tengah: papan rakit + panel komponen di samping --}}
    <div class="rakit">
        <div class="kiri">
            <div class="papan-wrap">
                <div class="board" id="board"></div>
                <p id="pesan"></p>
                <div id="hasil"></div>
            </div>
        </div>

        <aside class="bin" id="bin">
            <div class="jump" id="jump"></div>
            <div class="isi" id="katalog"></div>
            <div class="spek" id="spesifikasi"></div>
        </aside>
    </div>

    {{-- Baris bawah: progres + tombol --}}
    <div class="bawah">
        <div class="progres">
            <b>Progres latihanmu</b>
            <div class="progres-isi" id="progres-isi">
                <span class="ps">
                    @if ($progres->total_cek > 0)
                        {{ $progres->total_cek }} kali dicek ·
                        <span style="color:var(--ok)">{{ $progres->cek_berhasil }} berhasil</span> ·
                        {{ $progres->cek_gagal }} belum tepat
                        @if ($progres->waktu_tercepat) · tercepat {{ sprintf('%02d:%02d', intdiv($progres->waktu_tercepat, 60), $progres->waktu_tercepat % 60) }} @endif
                    @else
                        Belum ada latihan
                    @endif
                </span>
                <span class="steps">
                    @foreach ($progres->tahap() as $k => $ok)
                        <i class="{{ $ok ? 'on' : '' }}">{{ \App\Models\ProgresPerakitanPc::LABEL_TAHAP[$k] }}</i>
                    @endforeach
                </span>
            </div>
        </div>
        <div class="aksi">
            <button type="button" class="cta ghost" id="btn-reset">Ulangi</button>
            <button type="button" class="cta" id="btn-cek" disabled>Nyalakan PC &amp; Cek Rakitan</button>
        </div>
    </div>
</div>

<script>
(function () {
    const KATALOG = @json($katalog);
    const SKENARIO = @json($skenario);
    const SLOT = @json($slot);
    const LABEL = @json($label);
    const LABEL_TAHAP = @json(\App\Models\ProgresPerakitanPc::LABEL_TAHAP);
    const URL_CEK = @json(route('siswa.perakitan.cek'));
    const CSRF = @json(csrf_token());

/*ART-START*/
    const NOTCH = { DDR4: 14, DDR5: 22 };

    // Gradien, pola, dan efek bersama (dipasang sekali di halaman)
    const DEFS = `<defs>
<linearGradient id="pc-metal" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#f8fafc"/><stop offset=".45" stop-color="#cbd5e1"/><stop offset=".55" stop-color="#e5e9f0"/><stop offset="1" stop-color="#7c8aa0"/></linearGradient>
<linearGradient id="pc-metal2" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#e8edf3"/><stop offset=".4" stop-color="#9aa6b8"/><stop offset=".6" stop-color="#d3dae4"/><stop offset="1" stop-color="#6b778b"/></linearGradient>
<linearGradient id="pc-alu" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#8d99a8"/><stop offset=".5" stop-color="#e5e9ef"/><stop offset="1" stop-color="#8d99a8"/></linearGradient>
<linearGradient id="pc-dark" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#4a5568"/><stop offset="1" stop-color="#0f172a"/></linearGradient>
<linearGradient id="pc-darkh" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#1e293b"/><stop offset=".5" stop-color="#475569"/><stop offset="1" stop-color="#1e293b"/></linearGradient>
<linearGradient id="pc-pcb" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#17703c"/><stop offset="1" stop-color="#0d3b2a"/></linearGradient>
<linearGradient id="pc-gold" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#fff1b0"/><stop offset=".5" stop-color="#eab308"/><stop offset="1" stop-color="#a16207"/></linearGradient>
<linearGradient id="pc-gloss" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#fff" stop-opacity=".5"/><stop offset=".5" stop-color="#fff" stop-opacity="0"/><stop offset="1" stop-color="#fff" stop-opacity=".12"/></linearGradient>
<linearGradient id="pc-case" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#1b2538"/><stop offset="1" stop-color="#090e19"/></linearGradient>
<linearGradient id="pc-scr" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#1e3a5f"/><stop offset="1" stop-color="#081326"/></linearGradient>
<radialGradient id="pc-hub"><stop offset="0" stop-color="#fff"/><stop offset=".6" stop-color="#cbd5e1"/><stop offset="1" stop-color="#64748b"/></radialGradient>
<pattern id="pc-pin" width="6" height="6" patternUnits="userSpaceOnUse"><circle cx="3" cy="3" r="1.1" fill="#d4a017"/></pattern>
<filter id="pc-blur" x="-20%" y="-20%" width="140%" height="140%"><feGaussianBlur stdDeviation="3"/></filter>
<filter id="pc-blur2" x="-80%" y="-80%" width="260%" height="260%"><feGaussianBlur stdDeviation="38"/></filter>
<linearGradient id="pc-neon" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#8b5cf6"/><stop offset=".5" stop-color="#22d3ee"/><stop offset="1" stop-color="#f472b6"/></linearGradient>
<linearGradient id="pc-pcbk" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#1b2130"/><stop offset="1" stop-color="#090c14"/></linearGradient>
<linearGradient id="pc-cs-hitam" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#3a4354"/><stop offset="1" stop-color="#0b0f17"/></linearGradient>
<linearGradient id="pc-cs-biru" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#3d5578"/><stop offset="1" stop-color="#0f1a2a"/></linearGradient>
<linearGradient id="pc-cs-perak" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#f1f5f9"/><stop offset="1" stop-color="#8d99a8"/></linearGradient>
<pattern id="pc-hole" width="6" height="6" patternUnits="userSpaceOnUse"><circle cx="3" cy="3" r="1.4" fill="#44403c"/></pattern>
<pattern id="pc-dots" width="24" height="24" patternUnits="userSpaceOnUse"><circle cx="12" cy="12" r="1.2" fill="#1f2937"/></pattern>
</defs>`;

    const kilap = (x, y, w, h, rx, op) => `<rect x="${x}" y="${y}" width="${w}" height="${h}" rx="${rx}" fill="url(#pc-gloss)" opacity="${op}"/>`;
    const baut = (x, y, r) => `<circle cx="${x}" cy="${y}" r="${r}" fill="url(#pc-hub)" stroke="#334155" stroke-width=".8"/><line x1="${x - r * .6}" y1="${y}" x2="${x + r * .6}" y2="${y}" stroke="#475569" stroke-width=".9"/>`;

    function fan(cx, cy, r, col, n, hub) {
        hub = hub || 'url(#pc-hub)';
        let s = `<circle cx="${cx}" cy="${cy}" r="${r}" fill="#05070c" stroke="#2b3342" stroke-width="2.5"/>`;
        for (let i = 0; i < n; i++) {
            s += `<ellipse cx="${cx}" cy="${cy - r * 0.55}" rx="${r * 0.27}" ry="${r * 0.5}" fill="${col}" stroke="rgba(255,255,255,.28)" stroke-width=".7" transform="rotate(${(i * 360 / n).toFixed(1)} ${cx} ${cy}) rotate(18 ${cx} ${cy - r * 0.55})"/>`;
        }
        return s + `<circle cx="${cx}" cy="${cy}" r="${r * 0.28}" fill="${hub}" stroke="#334155" stroke-width=".8"/><circle cx="${cx}" cy="${cy}" r="${r}" fill="url(#pc-gloss)" opacity=".2"/>`;
    }

    // Ukuran gambar (viewBox) tiap komponen
    function ukuran(slot, p) {
        if (slot === 'casing') return p.form.length === 3 ? [120, 190] : (p.form.length === 2 ? [110, 165] : [100, 125]);
        if (slot === 'mobo') return [470, 400];
        if (slot === 'fan') return [100, 100];
        if (slot === 'cpu') return [100, 100];
        if (slot === 'cooler') return [140, 140];
        if (slot === 'ram') return [40, 170];
        if (slot === 'storage') return p.jenis === 'nvme' ? [130, 34] : [90, 130];
        if (slot === 'gpu') return p.tdp > 0 ? [260, 80] : [120, 90];
        return [190, 100]; // psu
    }

    // Gambar komponen (isi SVG)
    function gambar(slot, p) {
        if (slot === 'casing') return casingArt(p);
        if (slot === 'mobo') return `<g transform="scale(${SKALA[p.form]}) translate(-20 -20)">${pcb(p)}</g>`;
        if (slot === 'fan') return fanArt(p);
        if (slot === 'cpu') {
            const intel = /^Intel/.test(p.nama);
            const model = p.nama.replace(/^Intel Core /, '').replace(/^AMD /, '');
            const ihs = 'M16 10 H84 L90 16 V84 L84 90 H16 L10 84 V16 Z';
            const wr = intel ? '#1e40af' : '#b45309';
            let cap = '';
            for (let i = 0; i < 8; i++) { const x = 14 + i * 10; cap += `<rect x="${x}" y="4" width="4" height="2.5" fill="#caa23a"/><rect x="${x}" y="93.5" width="4" height="2.5" fill="#caa23a"/>`; }
            return `<rect x="2" y="2" width="96" height="96" rx="5" fill="url(#pc-pcb)" stroke="#052e16" stroke-width="1.5"/>${cap}
<path d="${ihs}" fill="url(#pc-metal2)" stroke="#5b6678" stroke-width="1"/>
<path d="M19 13 H81 L87 19 V81 L81 87 H19 L13 81 V19 Z" fill="none" stroke="#fff" stroke-opacity=".4" stroke-width=".8"/>
<text x="50" y="40" text-anchor="middle" font-size="12" font-weight="800" fill="#fff" opacity=".6">${intel ? 'INTEL' : 'AMD'}</text>
<text x="50" y="39" text-anchor="middle" font-size="12" font-weight="800" fill="${wr}">${intel ? 'INTEL' : 'AMD'}</text>
<text x="50" y="55" text-anchor="middle" font-size="9" font-weight="700" fill="#334155">${model}</text>
<text x="50" y="68" text-anchor="middle" font-size="6.5" fill="#475569">${p.socket} · ${p.tdp}W</text>
<path d="${ihs}" fill="url(#pc-gloss)" opacity=".6"/>
<path d="M2 80 L2 98 L20 98 Z" fill="url(#pc-gold)"/>`;
        }
        if (slot === 'cooler') {
            const amd = p.socket.includes('AM5');
            const pin = (x, y) => `<circle cx="${x}" cy="${y}" r="7.5" fill="#e5e7eb" stroke="#6b7280" stroke-width="1"/><circle cx="${x}" cy="${y}" r="3.4" fill="#111827"/><path d="M${x - 5.5} ${y} h11 M${x} ${y - 5.5} v11" stroke="#9ca3af" stroke-width=".7"/>`;
            return `<rect x="3" y="3" width="134" height="134" rx="14" fill="url(#pc-dark)" stroke="#05070c" stroke-width="2"/>
<rect x="7" y="7" width="126" height="126" rx="11" fill="none" stroke="#fff" stroke-opacity=".08"/>
<circle cx="70" cy="71" r="58" fill="#05070c" stroke="#2b3342" stroke-width="3"/>
${fan(70, 71, 52, '#2d3748', 9, '#111827')}
<circle cx="70" cy="71" r="14" fill="none" stroke="${amd ? '#ea580c' : '#2563eb'}" stroke-width="2.5"/>
<text x="70" y="74" text-anchor="middle" font-size="7" font-weight="800" fill="${amd ? '#fb923c' : '#60a5fa'}">${amd ? 'AMD' : 'intel'}</text>
${pin(17, 17)}${pin(123, 17)}${pin(17, 125)}${pin(123, 125)}
<text x="70" y="10" text-anchor="middle" font-size="6" font-weight="700" fill="#9ca3af">${p.socket.join(' / ')}</text>
${kilap(3, 3, 134, 134, 14, 0.18)}`;
        }
        if (slot === 'ram') {
            const d5 = p.tipe === 'DDR5';
            let chip = '';
            for (let i = 0; i < 8; i++) chip += `<rect x="7" y="${10 + i * 17}" width="26" height="14" rx="1.5" fill="#0b0f17" stroke="#2b3342" stroke-width=".7"/><rect x="10" y="${13 + i * 17}" width="9" height="1.3" fill="#64748b" opacity=".6"/>`;
            return `<rect x="2" y="2" width="36" height="160" rx="2" fill="url(#pc-pcb)" stroke="#052e16"/>${chip}
<rect x="6" y="42" width="28" height="70" rx="1.5" fill="#f8fafc" stroke="#cbd5e1"/><rect x="6" y="42" width="28" height="10" rx="1.5" fill="${d5 ? '#7c3aed' : '#2563eb'}"/>
<text x="20" y="50" text-anchor="middle" font-size="7" font-weight="800" fill="#fff">${p.tipe}</text>
<text x="20" y="66" text-anchor="middle" font-size="10" font-weight="800" fill="#0f172a">${p.gb}GB</text>
<text x="20" y="76" text-anchor="middle" font-size="5.5" fill="#334155">${d5 ? 'PC5-44800' : 'PC4-25600'}</text>
<text x="20" y="84" text-anchor="middle" font-size="5" fill="#475569">${d5 ? '5600 MT/s' : '3200 MT/s'}</text>
<path d="M9 98 H31" stroke="#0f172a" stroke-width="8" stroke-dasharray="1 .8 2 .8 1 1.2 .8 .8 2 .8"/>
<rect x="14" y="146" width="10" height="7" rx="1" fill="#0b0f17"/>${d5 ? '<rect x="27" y="144" width="9" height="10" rx="1" fill="#0b0f17" stroke="#2b3342"/>' : ''}
<rect x="6" y="148" width="3" height="2" fill="#caa23a"/><rect x="6" y="152" width="3" height="2" fill="#caa23a"/>
<rect x="3" y="160" width="34" height="8" fill="url(#pc-gold)"/>
<path d="M3 164 H37" stroke="#7c5a10" stroke-width="7" stroke-dasharray="0.9 1.1" opacity=".7"/>
<rect x="${NOTCH[p.tipe]}" y="158" width="4" height="12" fill="#0a101c"/>
${kilap(2, 2, 36, 158, 2, 0.3)}`;
        }
        if (slot === 'storage') {
            if (p.jenis === 'nvme') {
                return `<rect x="6" y="2" width="122" height="30" rx="3" fill="url(#pc-pcb)" stroke="#052e16"/>
<rect x="30" y="7" width="22" height="20" rx="1.5" fill="#0f172a" stroke="#334155"/><text x="41" y="19" text-anchor="middle" font-size="4" fill="#94a3b8">CTRL</text>
<rect x="58" y="7" width="30" height="20" rx="1.5" fill="#111827" stroke="#334155"/><text x="73" y="18" text-anchor="middle" font-size="4.5" fill="#94a3b8">NAND</text>
<rect x="92" y="7" width="30" height="20" rx="1.5" fill="#111827" stroke="#334155"/><text x="107" y="18" text-anchor="middle" font-size="4.5" fill="#94a3b8">512GB</text>
<rect x="19" y="9" width="3" height="2" fill="#caa23a"/><rect x="19" y="14" width="3" height="2" fill="#caa23a"/><rect x="19" y="19" width="3" height="2" fill="#caa23a"/><rect x="19" y="24" width="3" height="2" fill="#caa23a"/>
<rect x="0" y="6" width="9" height="22" fill="url(#pc-gold)"/><path d="M1 17 H9" stroke="#7c5a10" stroke-width="22" stroke-dasharray="0.9 1.1" opacity=".5"/><rect x="0" y="15" width="4" height="4" fill="#0a101c"/>
<circle cx="127" cy="17" r="3.2" fill="#0a101c"/>
${kilap(6, 2, 122, 30, 3, 0.3)}`;
            }
            if (p.jenis === 'ssd') {
                return `<rect x="2" y="2" width="86" height="126" rx="6" fill="url(#pc-metal2)" stroke="#475569" stroke-width="2"/>
${baut(10, 10, 3.5)}${baut(80, 10, 3.5)}${baut(10, 96, 3.5)}${baut(80, 96, 3.5)}
<rect x="14" y="20" width="62" height="64" rx="4" fill="#0369a1" stroke="#082f49"/><rect x="14" y="20" width="62" height="18" rx="4" fill="#38bdf8"/>
<text x="45" y="33" text-anchor="middle" font-size="11" font-weight="800" fill="#082f49">SSD</text>
<text x="45" y="56" text-anchor="middle" font-size="8" font-weight="700" fill="#fff">SATA III</text><text x="45" y="68" text-anchor="middle" font-size="8" font-weight="700" fill="#e0f2fe">480 GB</text>
<rect x="9" y="106" width="36" height="16" rx="2" fill="#0f172a" stroke="#334155"/><path d="M12 116 H42" stroke="#eab308" stroke-width="3" stroke-dasharray="1.4 1.1"/>
<rect x="49" y="106" width="34" height="16" rx="2" fill="#0f172a" stroke="#334155"/><path d="M52 116 H80" stroke="#eab308" stroke-width="3" stroke-dasharray="1.4 1.1"/>
${kilap(2, 2, 86, 126, 6, 0.55)}`;
            }
            return `<rect x="2" y="2" width="86" height="126" rx="6" fill="url(#pc-metal)" stroke="#475569" stroke-width="2"/>
<rect x="8" y="8" width="74" height="98" rx="4" fill="none" stroke="#64748b" stroke-opacity=".7" stroke-width="1.2"/>
<circle cx="45" cy="34" r="15" fill="url(#pc-hub)" stroke="#64748b"/><circle cx="45" cy="34" r="5" fill="#475569"/>
<rect x="11" y="56" width="68" height="44" rx="3" fill="#f8fafc" stroke="#94a3b8"/>
<text x="45" y="72" text-anchor="middle" font-size="12" font-weight="800" fill="#0f172a">HDD</text><text x="45" y="83" text-anchor="middle" font-size="6.5" font-weight="700" fill="#334155">1 TB · 7200 RPM</text>
<path d="M16 91 H74" stroke="#0f172a" stroke-width="6" stroke-dasharray="1 .8 2 .8 1 1.2 .8 .8"/>
${baut(10, 10, 3)}${baut(80, 10, 3)}${baut(10, 100, 3)}${baut(80, 100, 3)}
<rect x="2" y="110" width="86" height="18" rx="3" fill="url(#pc-pcb)" stroke="#052e16"/>
<rect x="9" y="114" width="34" height="10" rx="1.5" fill="#0f172a"/><path d="M12 119 H40" stroke="#eab308" stroke-width="3" stroke-dasharray="1.4 1.1"/>
<rect x="48" y="114" width="34" height="10" rx="1.5" fill="#0f172a"/><path d="M51 119 H79" stroke="#eab308" stroke-width="3" stroke-dasharray="1.4 1.1"/>
${kilap(2, 2, 86, 108, 6, 0.5)}`;
        }
        if (slot === 'gpu') {
            if (p.tdp === 0) {
                return `<rect x="6" y="14" width="108" height="62" rx="8" fill="#0f172a" stroke="#475569" stroke-dasharray="4 3"/>
<path d="M32 28 h56 l-5 22 h-46 z" fill="url(#pc-metal2)" stroke="#334155" stroke-width="2"/>
<path d="M38 33 h44 l-3.5 12 h-37 z" fill="#0b1220"/><path d="M42 41 h36" stroke="#eab308" stroke-width="2" stroke-dasharray="1.6 1.2"/>
<text x="60" y="66" text-anchor="middle" font-size="9" font-weight="700" fill="#cbd5e1">Output iGPU</text>`;
            }
            const rtx = /^RTX/.test(p.nama);
            const [a, ...b] = p.nama.split(' ');
            return `<rect x="0" y="2" width="9" height="74" fill="url(#pc-metal)" stroke="#64748b"/>
<rect x="2" y="12" width="5" height="10" rx="1" fill="#0f172a"/><rect x="2" y="28" width="5" height="10" rx="1" fill="#0f172a"/><rect x="2" y="44" width="5" height="10" rx="1" fill="#0f172a"/>
<rect x="8" y="6" width="246" height="60" rx="8" fill="url(#pc-dark)" stroke="#05070c" stroke-width="2"/>
<rect x="16" y="9" width="230" height="2.5" rx="1.2" fill="url(#pc-neon)" opacity=".95"/>
<path d="M112 8 L124 64 M176 8 L188 64" stroke="#05070c" stroke-opacity=".55" stroke-width="1.2"/>
<circle cx="64" cy="37" r="28" fill="#05070c" stroke="#1f2937" stroke-width="3"/><circle cx="148" cy="37" r="28" fill="#05070c" stroke="#1f2937" stroke-width="3"/>
${fan(64, 37, 25, rtx ? '#374151' : '#2d3748', 9, '#111827')}${fan(148, 37, 25, rtx ? '#374151' : '#2d3748', 9, '#111827')}
<rect x="194" y="16" width="52" height="44" rx="4" fill="#0b0f17" stroke="#2b3342"/>
<text x="220" y="35" text-anchor="middle" font-size="11" font-weight="800" fill="#e5e7eb">${a}</text><text x="220" y="48" text-anchor="middle" font-size="7" fill="#9ca3af">${b.join(' ')}</text>
<rect x="206" y="0" width="38" height="8" rx="1.5" fill="#0f172a" stroke="#475569"/><path d="M210 4 H240" stroke="#eab308" stroke-width="2.6" stroke-dasharray="1.6 1.4"/>
<rect x="30" y="66" width="120" height="9" fill="url(#pc-gold)"/><path d="M30 70.5 H150" stroke="#7c5a10" stroke-width="8" stroke-dasharray="0.9 1.1" opacity=".6"/><rect x="92" y="65" width="4" height="11" fill="#0a101c"/>
${kilap(8, 6, 246, 60, 8, 0.28)}`;
        }
        // psu
        let jeruji = '';
        [38, 30, 22, 14].forEach((r) => { jeruji += `<circle cx="52" cy="50" r="${r}" fill="none" stroke="#9ca3af" stroke-width=".9" opacity=".75"/>`; });
        return `<rect x="2" y="2" width="186" height="96" rx="8" fill="url(#pc-dark)" stroke="#05070c" stroke-width="2"/>
<circle cx="52" cy="50" r="42" fill="#05070c" stroke="#334155" stroke-width="2"/>
${fan(52, 50, 34, '#2d3748', 7, '#111827')}${jeruji}
<path d="M52 8 V92 M10 50 H94 M22 20 L82 80 M82 20 L22 80" stroke="#9ca3af" stroke-width=".7" opacity=".55"/>
<rect x="104" y="12" width="78" height="52" rx="4" fill="#111827" stroke="#475569"/>
<text x="143" y="40" text-anchor="middle" font-size="20" font-weight="800" fill="#e5e7eb">${p.watt}W</text>
<text x="143" y="54" text-anchor="middle" font-size="7" fill="#9ca3af">POWER SUPPLY · 80 PLUS</text>
<rect x="106" y="72" width="22" height="16" rx="2" fill="#05070c" stroke="#475569"/><rect x="132" y="72" width="22" height="16" rx="2" fill="#05070c" stroke="#475569"/><rect x="158" y="72" width="22" height="16" rx="2" fill="#05070c" stroke="#475569"/>
<path d="M109 80 H125 M135 80 H151 M161 80 H177" stroke="#eab308" stroke-width="3" stroke-dasharray="1.5 1.2"/>
${baut(98, 8, 3)}${baut(98, 92, 3)}
${kilap(2, 2, 186, 96, 8, 0.3)}`;
    }


    // ---------- Casing, motherboard, fan casing ----------
    // Warna tiap kategori komponen (dipakai di papan dan panel samping)
    const WARNA = { casing: '#a78bfa', mobo: '#34d399', cpu: '#38bdf8', cooler: '#22d3ee', ram: '#f472b6', storage: '#fbbf24', gpu: '#fb7185', fan: '#2dd4bf', psu: '#fb923c' };
    const rgbStr = (h) => [1, 3, 5].map((i) => parseInt(h.slice(i, i + 2), 16)).join(',');
    const warnaVar = (s) => `--c:${WARNA[s]};--rgb:${rgbStr(WARNA[s])}`;
    const SKALA = { ATX: 1, mATX: 0.9, ITX: 0.75 };   // skala papan motherboard di dalam casing

    function casingArt(p) {
        const [w, h] = ukuran('casing', p);
        const bh = h - 10, gw = Math.round(w * 0.62), silver = p.tema === 'perak';
        return `<rect x="8" y="${h - 8}" width="14" height="6" rx="2" fill="#05070c"/><rect x="${w - 22}" y="${h - 8}" width="14" height="6" rx="2" fill="#05070c"/>
<rect x="3" y="3" width="${w - 6}" height="${bh}" rx="7" fill="url(#pc-cs-${p.tema})" stroke="#05070c" stroke-width="2"/>
<rect x="9" y="10" width="${gw}" height="${bh - 16}" rx="4" fill="#06101f" stroke="#334155"/>
<rect x="15" y="22" width="${gw - 12}" height="${bh - 70}" rx="2" fill="#0b1a14" stroke="#14532d"/>
<circle cx="${9 + gw / 2}" cy="${Math.round(h * 0.3)}" r="${Math.round(w * 0.1)}" fill="#111827" stroke="#475569" stroke-width="1.5"/>
<rect x="21" y="${Math.round(h * 0.5)}" width="${gw - 24}" height="9" rx="2" fill="#1f2937" stroke="#475569"/>
<rect x="15" y="${bh - 34}" width="${gw - 12}" height="16" rx="2" fill="#0f172a" stroke="#1f2937"/>
<path d="M${9 + gw * 0.12} 10 L${9 + gw * 0.5} 10 L${9 + gw * 0.14} ${bh - 6} L9 ${bh - 6} Z" fill="#fff" opacity=".07"/>
<rect x="${gw + 16}" y="10" width="${w - gw - 26}" height="${bh - 16}" rx="3" fill="url(#pc-dots)" stroke="${silver ? '#64748b' : '#1f2937'}"/>
<circle cx="${w - 14}" cy="16" r="3" fill="${silver ? '#0f172a' : '#5eead4'}"/>`;
    }

    function fanArt(p) {
        return `<rect x="3" y="3" width="94" height="94" rx="9" fill="url(#pc-dark)" stroke="#05070c" stroke-width="2"/>
${baut(11, 11, 4)}${baut(89, 11, 4)}${baut(11, 89, 4)}${baut(89, 89, 4)}
${fan(50, 50, 38, '#2d3748', 9, '#111827')}
<circle cx="50" cy="50" r="41" fill="none" stroke="url(#pc-neon)" stroke-width="2.5" opacity=".95"/>
<text x="50" y="53" text-anchor="middle" font-size="8" font-weight="800" fill="#9ca3af">${p.ukuran}</text>
${kilap(3, 3, 94, 94, 9, 0.2)}`;
    }

    // Papan motherboard (koordinat 20..490 x 20..420), menyesuaikan tipe yang dipilih
    function pcb(m) {
        const n = NOTCH[m.ram] * 42 / 40;
        const hitam = m.pcb === 'hitam', lga = m.socket !== 'AM4';
        const tr = hitam ? '#3b4658' : '#1f8a62';
        let siripV = '', siripH = '', atx = '', cap = '', lubang = '';
        for (let i = 0; i < 12; i++) siripV += `<line x1="38" x2="90" y1="${66 + i * 11.5}" y2="${66 + i * 11.5}" stroke="#6b7686" stroke-width="1.8" opacity=".75"/>`;
        for (let i = 0; i < 26; i++) siripH += `<line x1="${122 + i * 5}" x2="${122 + i * 5}" y1="29" y2="49" stroke="#6b7686" stroke-width="1.6" opacity=".75"/>`;
        for (let i = 0; i < 12; i++) atx += `<rect x="457" y="${72 + i * 9.5}" width="7" height="6" rx="1" fill="#1f2937"/><rect x="468" y="${72 + i * 9.5}" width="7" height="6" rx="1" fill="#1f2937"/>`;
        [78, 100, 122, 144].forEach((y) => { cap += `<circle cx="294" cy="${y}" r="7.5" fill="#1e293b" stroke="url(#pc-gold)" stroke-width="2.6"/><circle cx="294" cy="${y}" r="3" fill="#64748b"/>`; });
        [[32, 32], [478, 32], [32, 408], [478, 408], [255, 408]].forEach(([x, y]) => { lubang += `<circle cx="${x}" cy="${y}" r="6" fill="#06130e" stroke="url(#pc-gold)" stroke-width="2.2"/>`; });
        return `<rect x="20" y="20" width="470" height="400" rx="10" fill="#000" opacity=".5" transform="translate(5 7)" filter="url(#pc-blur)"/>
<rect x="20" y="20" width="470" height="400" rx="10" fill="url(#pc-pcb${hitam ? 'k' : ''})" stroke="${hitam ? '#05070c' : '#052e16'}" stroke-width="3"/>
<path d="M270 90 H322 M270 98 H322 M270 106 H322 M270 114 H322 M270 122 H322 M270 130 H322 M270 138 H322 M270 146 H322" stroke="${tr}" stroke-width="1.4" opacity=".45" fill="none"/>
<path d="M20 230 H110 M60 300 V285 M430 150 H452 M110 215 V240 M440 270 V372 M200 215 V240 M255 260 H322 V300" stroke="${tr}" stroke-width="1.6" opacity=".45" fill="none"/>${lubang}
<rect x="34" y="60" width="60" height="140" rx="4" fill="url(#pc-alu)" stroke="#475569"/>${siripV}
<rect x="118" y="26" width="140" height="26" rx="4" fill="url(#pc-alu)" stroke="#475569"/>${siripH}
<rect x="40" y="24" width="52" height="15" rx="2" fill="#0f172a" stroke="#475569"/><path d="M44 31.5 H88" stroke="#eab308" stroke-width="3.5" stroke-dasharray="2 1.6"/>
<rect x="118" y="68" width="134" height="134" rx="6" fill="${lga ? 'url(#pc-darkh)' : '#a8a29e'}" stroke="#0b1220" stroke-width="2"/>
<rect x="126" y="76" width="118" height="118" rx="3" fill="${lga ? '#0b1220' : '#e7e5e4'}"/><rect x="126" y="76" width="118" height="118" rx="3" fill="url(#pc-${lga ? 'pin' : 'hole'})"/>
<path d="M252 72 h10 v118 q0 6 -6 6 h-4" fill="none" stroke="#cbd5e1" stroke-width="3" stroke-linecap="round"/>
<path d="M118 180 L118 202 L140 202 Z" fill="url(#pc-gold)"/>
<text x="185" y="232" text-anchor="middle" font-size="10" font-weight="700" fill="#d1fae5">Socket ${m.socket}</text>${cap}
<rect x="322" y="52" width="58" height="190" rx="3" fill="#0b141c" stroke="#475569" stroke-width="1.5"/><rect x="386" y="52" width="58" height="190" rx="3" fill="#0b141c" stroke="#475569" stroke-width="1.5"/>
<rect x="319" y="46" width="64" height="7" rx="2" fill="#e5e7eb"/><rect x="383" y="46" width="64" height="7" rx="2" fill="#e5e7eb"/>
<rect x="${(332 + n).toFixed(1)}" y="236" width="4" height="8" fill="#facc15"/><rect x="${(396 + n).toFixed(1)}" y="236" width="4" height="8" fill="#facc15"/>
<text x="383" y="264" text-anchor="middle" font-size="10" font-weight="700" fill="#d1fae5">${m.ram} · 2 slot</text>
<rect x="452" y="66" width="26" height="124" rx="3" fill="#e5e7eb" stroke="#9ca3af"/>${atx}
<rect x="446" y="208" width="32" height="8" rx="1" fill="#0f172a" stroke="#475569"/><rect x="446" y="220" width="32" height="8" rx="1" fill="#0f172a" stroke="#475569"/><rect x="446" y="232" width="32" height="8" rx="1" fill="#0f172a" stroke="#475569"/><rect x="446" y="244" width="32" height="8" rx="1" fill="#0f172a" stroke="#475569"/>
${m.m2 ? '<rect x="118" y="252" width="150" height="26" rx="3" fill="#0b141c" stroke="#475569" stroke-width="1.5"/><circle cx="274" cy="265" r="4.5" fill="url(#pc-gold)" stroke="#78350f"/>' : ''}
<rect x="392" y="292" width="70" height="56" rx="5" fill="url(#pc-alu)" stroke="#475569"/><path d="M400 300 V340 M408 300 V340 M416 300 V340 M424 300 V340 M432 300 V340 M440 300 V340 M448 300 V340 M456 300 V340" stroke="#6b7686" stroke-width="1.4" opacity=".7"/>
<text x="427" y="324" text-anchor="middle" font-size="9" font-weight="800" fill="#1e293b" stroke="#fff" stroke-width=".3">${m.chipset}</text>
<rect x="50" y="372" width="380" height="14" rx="3" fill="#0b141c" stroke="#475569" stroke-width="1.5"/><rect x="432" y="371" width="8" height="16" rx="2" fill="#e5e7eb"/>
<circle cx="460" cy="386" r="14" fill="url(#pc-metal)" stroke="#64748b" stroke-width="1.5"/><text x="460" y="388" text-anchor="middle" font-size="5" font-weight="700" fill="#334155">CR2032</text>
<text x="50" y="406" font-size="10" font-weight="700" fill="#d1fae5">PCIe x16</text><text x="128" y="406" font-size="10" font-weight="700" fill="#d1fae5" opacity=".7">${m.form}</text>
<text x="300" y="412" font-size="12" font-weight="800" fill="#d1fae5" opacity=".85">${m.nama}</text>`;
    }

    // Bagian dalam casing (tampak samping, panel dilepas)
    function rangka(p) {
        const t = p.tema;
        let s = `<rect x="6" y="6" width="748" height="522" rx="18" fill="url(#pc-cs-${t})" stroke="url(#pc-neon)" stroke-opacity=".75" stroke-width="3"/>
<rect x="14" y="14" width="110" height="506" rx="8" fill="#0b0f17" opacity=".55"/>
<rect x="132" y="16" width="614" height="504" rx="10" fill="#080c14" stroke="#1f2937" stroke-width="2"/>
<rect x="132" y="16" width="614" height="504" rx="10" fill="url(#pc-dots)" opacity=".7"/>
<rect x="136" y="18" width="606" height="4" rx="2" fill="url(#pc-neon)" opacity=".7" filter="url(#pc-blur)"/><rect x="136" y="18" width="606" height="3" rx="1.5" fill="url(#pc-neon)"/>
<rect x="17" y="30" width="3" height="470" rx="1.5" fill="url(#pc-neon)" opacity=".8"/>
<rect x="22" y="152" width="94" height="130" rx="4" fill="#0f172a" stroke="#475569"/>
<text x="69" y="222" text-anchor="middle" font-size="9" font-weight="700" fill="#64748b">I/O</text>`;
        for (let i = 0; i < 7; i++) s += `<rect x="22" y="${300 + i * 28}" width="92" height="22" rx="3" fill="#161d2b" stroke="#334155"/><line x1="30" x2="106" y1="${311 + i * 28}" y2="${311 + i * 28}" stroke="#0b0f17" stroke-width="3"/>`;
        return s + `<rect x="136" y="430" width="228" height="92" rx="6" fill="#0b1020" stroke="#1f2937"/>
<rect x="640" y="30" width="108" height="190" rx="8" fill="url(#pc-case)" stroke="#475569" stroke-width="1.5"/>
<path d="M644 62 H744 M644 122 H744 M644 182 H744" stroke="#1f2937" stroke-width="2"/>${baut(650, 40, 3)}${baut(738, 40, 3)}${baut(650, 210, 3)}${baut(738, 210, 3)}`;
    }

    // Gambar komponen (ilustrasi SVG)
    function dimensi(slot, id, p) { return ukuran(slot, p); }
    function isi(slot, id, p) { return gambar(slot, p); }

    // Posisi komponen. cpu/cooler/ram/gpu/NVMe memakai koordinat papan motherboard; sisanya koordinat kanvas.
    function posisi(slot, p) {
        if (slot === 'cpu') return { x: 135, y: 85, w: 100, h: 100 };
        if (slot === 'cooler') return { x: 105, y: 55, w: 160, h: 160 };
        if (slot === 'ram') return { x: 332, y: 60, w: 42, h: 178 };
        if (slot === 'storage') return p.jenis === 'nvme' ? { x: 125, y: 246, w: 140, h: 37 } : { x: 649, y: 52, w: 90, h: 130 };
        if (slot === 'gpu') return p.tdp > 0 ? { x: 40, y: 298, w: 292, h: 90 } : { x: 60, y: 300, w: 120, h: 90 };
        if (slot === 'fan') { const d = p.ukuran * 0.83; return { x: 66 - d / 2, y: 92 - d / 2, w: d, h: d }; }
        return { x: 144, y: 438, w: 196, h: 90 }; // psu
    }

    // Area jatuhan. grp = koordinat papan motherboard; rm = klik untuk mencabut
    const ZONA = [
        { id: 'casing', grp: false, rm: false, acc: ['casing'], x: 6,   y: 6,   w: 748, h: 522, label: 'Casing PC' },
        { id: 'mobo',   grp: false, rm: false, acc: ['mobo'],   x: 148, y: 24,  w: 470, h: 400, label: 'Motherboard' },
        { id: 'fan',    grp: false, rm: true,  acc: ['fan'],    x: 14,  y: 40,  w: 104, h: 104, label: 'Fan casing' },
        { id: 'bay',    grp: false, rm: true,  acc: ['storage'],x: 640, y: 30,  w: 108, h: 190, label: 'Bay drive' },
        { id: 'psu',    grp: false, rm: true,  acc: ['psu'],    x: 136, y: 432, w: 224, h: 96,  label: 'Bay PSU' },
        { id: 'cpu',    grp: true,  rm: true,  acc: ['cpu', 'cooler'], x: 100, y: 50,  w: 170, h: 170, label: 'Socket CPU' },
        { id: 'ram',    grp: true,  rm: true,  acc: ['ram'],    x: 316, y: 44,  w: 134, h: 204, label: 'Slot RAM' },
        { id: 'm2',     grp: true,  rm: true,  acc: ['storage'],x: 115, y: 240, w: 160, h: 50,  label: 'Slot M.2' },
        { id: 'gpu',    grp: true,  rm: true,  acc: ['gpu'],    x: 30,  y: 292, w: 440, h: 100, label: 'Slot PCIe x16' },
    ];

    // Slot mana yang sedang mengisi zona ini (null = kosong)
    function slotTerisi(z, pil) {
        if (z.id === 'cpu') return pil.cooler ? 'cooler' : (pil.cpu ? 'cpu' : null);
        if (z.id === 'm2' || z.id === 'bay') {
            if (!pil.storage) return null;
            const nvme = KATALOG.storage[pil.storage].jenis === 'nvme';
            return (z.id === 'm2') === nvme ? 'storage' : null;
        }
        const s = z.acc[0];
        return pil[s] ? s : null;
    }

    // Urutan/syarat fisik: null = boleh dipasang, selain itu pesan alasannya
    function syarat(slot, id, pil) {
        const p = KATALOG[slot][id];
        if (slot === 'casing') return null;
        if (!pil.casing) return 'Pasang casing dulu: seret casing ke papan.';
        if (slot === 'mobo' || slot === 'fan' || slot === 'psu') return null;
        if (slot === 'storage' && p.jenis !== 'nvme') return null;
        if (!pil.mobo) return 'Pasang motherboard dulu, karena komponen ini menempel di motherboard.';
        if (slot === 'storage' && !KATALOG.mobo[pil.mobo].m2) return 'Motherboard ini tidak punya slot M.2. Pilih SSD SATA atau ganti motherboard.';
        return null;
    }

    function monitor(mon) {
        const t = {
            idle: ['#05080f', '#64748b', 'NO SIGNAL', 'PC belum dinyalakan', '#475569'],
            ok:   ['#0e3a66', '#34d399', '✓ POST berhasil', 'Sistem memuat OS...', '#34d399'],
            bad:  ['#3a0d18', '#fb7185', '✗ POST gagal', 'beep beep beep...', '#fb7185'],
        }[mon];
        return `${mon === 'idle' ? '' : `<rect x="384" y="432" width="242" height="94" rx="14" fill="${mon === 'ok' ? '#34d399' : '#fb7185'}" opacity=".4" filter="url(#pc-blur2)"/>`}
<rect x="394" y="444" width="226" height="80" rx="9" fill="#05080f" opacity=".5" filter="url(#pc-blur)"/>
<rect x="392" y="438" width="226" height="80" rx="9" fill="url(#pc-dark)" stroke="#0b1220" stroke-width="2"/>
<rect x="398" y="444" width="214" height="66" rx="4" fill="${t[0]}"/>
<rect x="398" y="444" width="214" height="66" rx="4" fill="url(#pc-scr)" opacity="${mon === 'idle' ? 0.25 : 0.55}"/>
<text x="505" y="474" text-anchor="middle" font-size="14" font-weight="800" fill="${t[1]}">${t[2]}</text>
<text x="505" y="493" text-anchor="middle" font-size="10" fill="#94a3b8">${t[3]}</text>
<path d="M398 444 H468 L432 510 H398 Z" fill="#fff" opacity=".05"/>
<circle cx="604" cy="514" r="2.4" fill="${t[4]}"/>`;
    }

    function papan(st) {
        const { pilihan, urutan, status, mon, hot } = st;
        const cs = pilihan.casing ? KATALOG.casing[pilihan.casing] : null;
        const mb = pilihan.mobo ? KATALOG.mobo[pilihan.mobo] : null;
        const sc = mb ? SKALA[mb.form] : 1;
        const X = (x) => 148 + (x - 20) * sc, Y = (y) => 24 + (y - 20) * sc;
        const Z = (id) => ZONA.find((z) => z.id === id);
        const nyala = (z) => hot && z.acc.includes(hot.slot) && !syarat(hot.slot, hot.id, pilihan);
        const zonaSvg = (z, terisi, besar) => `<rect class="zone ${nyala(z) ? 'hot' : ''} ${besar ? 'besar' : ''}" style="--zc:${WARNA[z.acc[0]]}" data-zone="${z.id}" ${z.rm ? 'data-rm="1"' : ''} x="${z.x}" y="${z.y}" width="${z.w}" height="${z.h}" rx="10" fill="transparent" stroke="${terisi ? 'none' : WARNA[z.acc[0]]}" stroke-opacity=".7" stroke-dasharray="6 5"/>`;
        const labelSvg = (z) => `<text x="${z.x + z.w / 2}" y="${z.y + z.h / 2 + 4}" text-anchor="middle" font-size="11" font-weight="700" fill="${WARNA[z.acc[0]]}" opacity=".95">${z.label}</text>`;
        const lencana = (x, y, no, slot) => `<circle cx="${x}" cy="${y}" r="9.5" fill="${WARNA[slot]}" stroke="#0b1030" stroke-width="1.5"/><text x="${x}" y="${y + 4}" text-anchor="middle" font-size="11" font-weight="800" fill="#04231f">${no}</text>`;
        const tombol = (slot, x, y) => `<g class="x" data-lepas="${slot}" transform="translate(${x} ${y})"><circle r="9" fill="#fb7185" stroke="#0b0f17" stroke-width="1.5"/><path d="M-3.5 -3.5 L3.5 3.5 M3.5 -3.5 L-3.5 3.5" stroke="#fff" stroke-width="2" stroke-linecap="round"/></g>`;
        const warna = (slot) => status[slot] === 'ok' ? '#34d399' : (status[slot] === 'bad' ? '#fb7185' : null);

        const komp = (slot) => {
            const id = pilihan[slot];
            if (!id) return null;
            const p = KATALOG[slot][id];
            const [w, h] = dimensi(slot, id, p);
            const r = posisi(slot, p);
            let tepi = warna(slot);
            if (slot === 'cpu' && pilihan.cooler && tepi === '#34d399') tepi = null; // tertutup cooler
            return {
                r,
                a: `<rect x="${r.x + 3}" y="${r.y + 7}" width="${r.w}" height="${r.h}" rx="8" fill="#000" opacity=".5" filter="url(#pc-blur)"/>
<svg x="${r.x}" y="${r.y}" width="${r.w}" height="${r.h}" viewBox="0 0 ${w} ${h}" overflow="visible">${isi(slot, id, p)}</svg>`,
                b: `${tepi ? `<rect x="${r.x - 3}" y="${r.y - 3}" width="${r.w + 6}" height="${r.h + 6}" rx="8" fill="none" stroke="${tepi}" stroke-width="3"/>` : ''}${lencana(r.x + 2, r.y + 2, urutan.indexOf(slot) + 1, slot)}`,
            };
        };

        let s = `<svg viewBox="0 0 760 534" xmlns="http://www.w3.org/2000/svg" font-family="Sora,system-ui,sans-serif">
<circle cx="90" cy="70" r="150" fill="#8b5cf6" opacity=".2" filter="url(#pc-blur2)"/><circle cx="700" cy="400" r="130" fill="#06b6d4" opacity=".2" filter="url(#pc-blur2)"/><circle cx="560" cy="500" r="120" fill="#ec4899" opacity=".16" filter="url(#pc-blur2)"/>`;
        s += cs ? rangka(cs)
            : `<rect x="6" y="6" width="748" height="522" rx="18" fill="#0a1030" fill-opacity=".6" stroke="url(#pc-neon)" stroke-width="2.5" stroke-dasharray="9 7"/>
<text x="380" y="256" text-anchor="middle" font-size="26" font-weight="800" fill="url(#pc-neon)">Seret CASING PC ke sini</text>
<text x="380" y="286" text-anchor="middle" font-size="13" fill="#a9b6dd">Mulai dari casing, lalu motherboard, lalu komponen lainnya</text>`;
        s += zonaSvg(Z('casing'), true, true);

        let psuR = null;
        if (cs) {
            const zm = Object.assign({}, Z('mobo'), mb ? { w: 470 * sc, h: 400 * sc } : {});
            s += zonaSvg(zm, !!mb, true) + (mb ? '' : labelSvg(zm));
        }

        // ----- di dalam grup motherboard -----
        if (mb) {
            s += `<g transform="translate(${148 - 20 * sc} ${24 - 20 * sc}) scale(${sc})">${pcb(mb)}`;
            const nvme = pilihan.storage && KATALOG.storage[pilihan.storage].jenis === 'nvme';
            const dalam = ['cpu', 'ram', 'gpu', 'cooler'].concat(nvme ? ['storage'] : []);
            const tepiM = warna('mobo');
            dalam.forEach((sl) => { const k = komp(sl); if (k) s += k.a; });
            dalam.forEach((sl) => { const k = komp(sl); if (k) s += k.b; });
            s += (tepiM ? `<rect x="17" y="17" width="476" height="406" rx="12" fill="none" stroke="${tepiM}" stroke-width="3.5"/>` : '')
                + lencana(24, 26, urutan.indexOf('mobo') + 1, 'mobo') + tombol('mobo', 484, 28);
            ['cpu', 'ram', 'm2', 'gpu'].forEach((id) => {
                if (id === 'm2' && !mb.m2) return;
                const z = Z(id), t = slotTerisi(z, pilihan);
                if (!t) s += labelSvg(z);
                s += zonaSvg(z, !!t);
            });
            s += '</g>';
        }

        // ----- di luar motherboard: fan, bay drive, PSU, kabel -----
        if (cs) {
            const nvme2 = pilihan.storage && KATALOG.storage[pilihan.storage].jenis === 'nvme';
            const luar = ['fan', 'psu'].concat(pilihan.storage && !nvme2 ? ['storage'] : []);
            const hasil = {};
            luar.forEach((sl) => { hasil[sl] = komp(sl); });
            if (hasil.fan) s += hasil.fan.a;
            if (hasil.storage) s += hasil.storage.a;
            if (hasil.psu) { s += hasil.psu.a; psuR = hasil.psu.r; }
            if (psuR && mb) {
                const kabel = (d) => `<path d="${d}" fill="none" stroke="#475569" stroke-width="11" stroke-linecap="round" stroke-linejoin="round"/><path d="${d}" fill="none" stroke="#05070c" stroke-width="8" stroke-linecap="round" stroke-linejoin="round"/><path d="${d}" fill="none" stroke="#94a3b8" stroke-opacity=".7" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" transform="translate(-1.5 -1.5)"/>`;
                const yb = 431;
                s += kabel(`M${(psuR.x + psuR.w - 4).toFixed(1)} ${(psuR.y + psuR.h * 0.55).toFixed(1)} H${(psuR.x + psuR.w + 26).toFixed(1)} V${yb} H${X(500).toFixed(1)} V${Y(130).toFixed(1)} H${X(472).toFixed(1)}`);
                s += kabel(`M${(psuR.x + 18).toFixed(1)} ${(psuR.y + 4).toFixed(1)} V${yb} H136 V${Y(31.5).toFixed(1)} H${X(46).toFixed(1)}`);
                s += `<rect x="${X(449).toFixed(1)}" y="${Y(64).toFixed(1)}" width="${(31 * sc).toFixed(1)}" height="${(128 * sc).toFixed(1)}" rx="4" fill="#0b0f17" stroke="#2b3342"/>
<rect x="${X(38).toFixed(1)}" y="${Y(23).toFixed(1)}" width="${(56 * sc).toFixed(1)}" height="${(17 * sc).toFixed(1)}" rx="3" fill="#0b0f17" stroke="#2b3342"/>`;
            }
            luar.forEach((sl) => { if (hasil[sl]) s += hasil[sl].b; });
            ['fan', 'bay', 'psu'].forEach((id) => {
                const z = Z(id), t = slotTerisi(z, pilihan);
                if (!t) s += labelSvg(z);
                s += zonaSvg(z, !!t);
            });
            s += lencana(16, 16, urutan.indexOf('casing') + 1, 'casing') + tombol('casing', 738, 22);
        }

        return s + monitor(mon) + '</svg>';
    }
/*ART-END*/

    // ================== STATE & UI ==================
    const SK = Object.keys(SKENARIO)[0];
    let pilihan = {};
    let urutan = [];
    let status = {};
    let mon = 'idle';
    let hot = null;          // komponen yang sedang diseret
    let aktif = SLOT[0];     // kategori yang sedang tampil di panel samping
    let mulai = null, tick = null, tPesan = null;

    const $ = (id) => document.getElementById(id);
    const esc = (t) => String(t).replace(/[&<>"]/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]));

    function spek(slot, p) {
        switch (slot) {
            case 'casing': return `Muat ${p.form.join('/')} · VGA maks. ${p.gpu_max} mm · fan ${p.fan.join('/')} mm`;
            case 'mobo': return `${p.socket} · ${p.ram} · ${p.form} · ${p.m2 ? 'ada M.2' : 'tanpa M.2'}`;
            case 'cpu': return `Socket ${p.socket} · ${p.tdp} W · ${p.igpu ? 'ada iGPU' : 'tanpa iGPU'}`;
            case 'cooler': return `Untuk socket ${p.socket.join('/')}`;
            case 'ram': return `${p.tipe} · ${p.gb} GB`;
            case 'storage': return p.kec;
            case 'gpu': return p.tdp > 0 ? `${p.tdp} W · panjang ${p.len} mm` : 'Pakai grafis bawaan CPU';
            case 'fan': return `Ukuran ${p.ukuran} mm`;
            default: return `${p.watt} W`;
        }
    }

    function fmt(s) { return String(Math.floor(s / 60)).padStart(2, '0') + ':' + String(s % 60).padStart(2, '0'); }
    function detik() { return mulai ? Math.round((Date.now() - mulai) / 1000) : 0; }
    function startTimer() { if (mulai) return; mulai = Date.now(); tick = setInterval(() => { $('timer').textContent = fmt(detik()); }, 500); }
    function stopTimer() { clearInterval(tick); tick = null; }

    function pesan(t) {
        $('pesan').textContent = t;
        clearTimeout(tPesan);
        tPesan = setTimeout(() => { $('pesan').textContent = ''; }, 3500);
    }

    function drawInfo() {
        const b = SKENARIO[SK].butuh;
        const pil = (ikon, teks, hex) => `<span class="pill" style="--c:${hex};--rgb:${rgbStr(hex)}">${ikon} ${esc(teks)}</span>`;
        $('butuh').innerHTML = pil('🧠', `RAM minimal ${b.ram_min} GB`, '#f472b6')
            + (b.ssd ? pil('💾', 'Penyimpanan SSD', '#fbbf24') : '')
            + pil('🔗', 'Semua komponen saling cocok', '#2dd4bf');
    }

    function drawSpek() {
        const cs = pilihan.casing && KATALOG.casing[pilihan.casing];
        const mb = pilihan.mobo && KATALOG.mobo[pilihan.mobo];
        const baris = [];
        if (!cs) baris.push('Mulai dari <b>Casing</b>, lalu <b>Motherboard</b>, baru komponen lainnya. PSU dipasang paling akhir.');
        if (cs) baris.push(`<b>${esc(cs.nama)}</b>: muat motherboard ${cs.form.join('/')} · VGA maks. ${cs.gpu_max} mm · dudukan fan ${cs.fan.join('/')} mm`);
        if (mb) baris.push(`<b>${esc(mb.nama)}</b>: socket ${mb.socket} · RAM ${mb.ram} · ukuran ${mb.form} · ${mb.m2 ? 'ada slot M.2' : 'tanpa slot M.2'}`);
        $('spesifikasi').innerHTML = baris.map((b) => `<p>${b}</p>`).join('');
    }

    function drawBoard() {
        $('board').innerHTML = papan({ pilihan, urutan, status, mon, hot });
        $('btn-cek').disabled = SLOT.some((s) => !pilihan[s]);
    }

    // Panel komponen di samping: tiap kategori punya tab, hanya satu yang tampil
    function bangunBin() {
        $('jump').innerHTML = SLOT.map((s) => `<button type="button" class="tab" id="chip-${s}" data-jump="${s}" style="${warnaVar(s)}">${esc(LABEL[s])}</button>`).join('');
        $('katalog').innerHTML = SLOT.map((s) => `<section class="kat" id="kat-${s}" style="${warnaVar(s)}"><div class="parts">`
            + Object.entries(KATALOG[s]).map(([id, p]) => {
                const [w, h] = dimensi(s, id, p);
                return `<div class="part" role="button" tabindex="0" draggable="true" data-slot="${s}" data-part="${id}">
                    <div class="th"><svg viewBox="0 0 ${w} ${h}">${isi(s, id, p)}</svg></div>
                    <div><b>${esc(p.nama)}</b><span>${esc(spek(s, p))}</span></div></div>`;
            }).join('') + '</div></section>').join('');
        segarBin();
    }

    function segarBin() {
        document.querySelectorAll('.part').forEach((el) => el.classList.toggle('pick', pilihan[el.dataset.slot] === el.dataset.part));
        SLOT.forEach((s) => {
            const c = $('chip-' + s), k = $('kat-' + s);
            if (c) { c.classList.toggle('done', !!pilihan[s]); c.classList.toggle('on', s === aktif); }
            if (k) k.classList.toggle('aktif', s === aktif);
        });
    }

    function pilihKategori(s) { aktif = s; segarBin(); }

    // Setelah memasang komponen, loncat ke kategori berikutnya yang masih kosong
    function lanjut(slot) {
        const i = SLOT.indexOf(slot);
        const urut = SLOT.slice(i + 1).concat(SLOT.slice(0, i));
        const berikut = urut.find((s) => !pilihan[s]);
        if (berikut) aktif = berikut;
    }

    function redraw() { drawBoard(); drawSpek(); segarBin(); }

    function bersihHasil() { status = {}; mon = 'idle'; $('hasil').innerHTML = ''; }

    function pasang(slot, id) {
        startTimer(); bersihHasil();
        pilihan[slot] = id;
        urutan = urutan.filter((s) => s !== slot); urutan.push(slot);
        lanjut(slot);
        redraw();
    }

    // Ketuk atau seret komponen ke papan, dengan pengecekan syarat fisik dulu
    function ambil(slot, id) {
        const m = syarat(slot, id, pilihan);
        if (m) { drawBoard(); pesan(m); return; }
        pasang(slot, id);
    }

    // Mencabut komponen; mencabut casing/motherboard ikut melepas komponen yang menempel padanya
    function cabut(slot) {
        let hapus = [slot];
        if (slot === 'casing') hapus = SLOT.slice();
        if (slot === 'mobo') {
            hapus = ['mobo', 'cpu', 'cooler', 'ram', 'gpu'];
            if (pilihan.storage && KATALOG.storage[pilihan.storage].jenis === 'nvme') hapus.push('storage');
        }
        hapus.forEach((s) => { delete pilihan[s]; });
        urutan = urutan.filter((s) => pilihan[s]);
        aktif = slot;
        bersihHasil(); redraw();
    }

    function lepas(zid) {
        const z = ZONA.find((x) => x.id === zid);
        const slot = z && slotTerisi(z, pilihan);
        if (slot) cabut(slot);
    }

    function reset() {
        pilihan = {}; urutan = []; aktif = SLOT[0];
        stopTimer(); mulai = null; $('timer').textContent = '00:00';
        bersihHasil(); $('gelang').checked = false;
        redraw();
    }

    // ---- klik ----
    $('pc').addEventListener('click', (e) => {
        const tp = e.target.closest('[data-tutup]');
        if (tp) { $('hasil').innerHTML = ''; return; }
        const lp = e.target.closest('[data-lepas]');
        if (lp) { cabut(lp.dataset.lepas); return; }
        const z = e.target.closest('[data-zone]');
        if (z && z.dataset.rm) { lepas(z.dataset.zone); return; }
        const j = e.target.closest('[data-jump]');
        if (j) { pilihKategori(j.dataset.jump); return; }
        const part = e.target.closest('.part');
        if (part) { ambil(part.dataset.slot, part.dataset.part); return; }
        const t = e.target.closest('button');
        if (!t) return;
        if (t.id === 'btn-penuh') togglePenuh();
        else if (t.id === 'btn-reset') reset();
        else if (t.id === 'btn-cek') cek();
    });
    $('pc').addEventListener('keydown', (e) => {
        const part = e.target.closest && e.target.closest('.part');
        if (part && (e.key === 'Enter' || e.key === ' ')) { e.preventDefault(); ambil(part.dataset.slot, part.dataset.part); }
    });

    // ---- seret & lepas ----
    $('pc').addEventListener('dragstart', (e) => {
        const part = e.target.closest && e.target.closest('.part');
        if (!part) return;
        const { slot, part: id } = part.dataset;
        e.dataTransfer.setData('text/plain', slot + ':' + id);
        e.dataTransfer.effectAllowed = 'copy';
        setTimeout(() => { hot = { slot, id }; drawBoard(); }, 0);
    });
    $('pc').addEventListener('dragend', () => { hot = null; drawBoard(); });
    $('board').addEventListener('dragover', (e) => e.preventDefault());
    $('board').addEventListener('drop', (e) => {
        e.preventDefault();
        const [slot, id] = (e.dataTransfer.getData('text/plain') || ':').split(':');
        hot = null;
        if (!slot || !id || !KATALOG[slot] || !KATALOG[slot][id]) { drawBoard(); return; }
        const zs = document.elementsFromPoint(e.clientX, e.clientY)
            .filter((el) => el.dataset && el.dataset.zone)
            .map((el) => ZONA.find((z) => z.id === el.dataset.zone));
        if (zs.some((z) => z && z.acc.includes(slot))) { ambil(slot, id); return; }
        drawBoard();
        if (zs[0]) pesan(`${LABEL[slot]} tidak bisa dipasang di ${zs[0].label}. Cari tempat yang bentuknya cocok.`);
    });

    // Perbarui panel progres setelah setiap cek
    function tampilProgres(pg) {
        const wkt = pg.tercepat ? ` · tercepat ${fmt(pg.tercepat)}` : '';
        $('progres-isi').innerHTML = `<span class="ps">${pg.total} kali dicek · <span style="color:var(--ok)">${pg.berhasil} berhasil</span> · ${pg.gagal} belum tepat${wkt}</span>`
            + `<span class="steps">${Object.entries(pg.tahap).map(([k, ok]) => `<i class="${ok ? 'on' : ''}">${esc(LABEL_TAHAP[k])}</i>`).join('')}</span>`;
    }

    async function cek() {
        const btn = $('btn-cek'); btn.disabled = true;
        const waktu = detik();
        try {
            const res = await fetch(URL_CEK, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
                body: JSON.stringify({ skenario: SK, waktu_detik: waktu, gelang: $('gelang').checked, urutan, pilihan }),
            });
            const d = await res.json();
            if (!res.ok) throw new Error(d.message || 'Gagal memeriksa rakitan.');
            stopTimer();
            status = d.status; mon = d.berhasil ? 'ok' : 'bad'; drawBoard();
            if (d.progres) tampilProgres(d.progres);
            $('hasil').innerHTML = d.berhasil
                ? `<div class="vonis ok"><button type="button" class="tutup" data-tutup aria-label="Tutup">✕</button><b>✅ PC menyala! Rakitanmu benar.</b><p style="margin-top:.3rem">Waktu ${fmt(waktu)} · tanpa kesalahan.</p></div>`
                : `<div class="vonis bad"><button type="button" class="tutup" data-tutup aria-label="Tutup">✕</button><b>⚠️ PC belum bisa menyala (${d.kesalahan} kesalahan)</b><ul>${d.catatan.map((c) => `<li>${esc(c)}</li>`).join('')}</ul>
                   <p style="margin-top:.6rem">Komponen berbingkai merah perlu diperbaiki: klik komponennya di papan untuk mencabut, lalu pasang ulang.</p></div>`;
        } catch (err) {
            $('hasil').innerHTML = `<div class="vonis bad"><button type="button" class="tutup" data-tutup aria-label="Tutup">✕</button>${esc(err.message)}</div>`;
        }
        btn.disabled = SLOT.some((s) => !pilihan[s]);
    }

    // ---- layar penuh ----
    // Memakai Fullscreen API bila ada; bila tidak (misalnya iPhone), halaman diperbesar menutupi layar ("semu").
    let semu = false;
    const fsAktif = () => document.fullscreenElement || document.webkitFullscreenElement;
    const sedangPenuh = () => fsAktif() === $('pc') || semu;

    // Mode satu layar: tinggi halaman disesuaikan dengan sisa layar (header dan footer aplikasi dikurangi)
    function aturTinggi() {
        const pc = $('pc');
        const penuh = sedangPenuh();
        const lebar = (penuh || window.matchMedia('(min-width: 1024px)').matches) && pc.clientWidth >= (penuh ? 700 : 880);
        pc.classList.toggle('layar', lebar);
        if (!lebar) { pc.style.removeProperty('--h'); return; }
        if (penuh) { pc.style.setProperty('--h', Math.floor(window.innerHeight) + 'px'); return; }
        const induk = pc.parentElement || pc;
        const foot = document.querySelector('footer');
        const bawahInduk = parseFloat(getComputedStyle(induk).paddingBottom) || 0;
        const atas = pc.getBoundingClientRect().top + window.scrollY;
        const h = window.innerHeight - atas - bawahInduk - (foot ? foot.offsetHeight : 0) - 2;
        pc.style.setProperty('--h', Math.max(420, Math.floor(h)) + 'px');
    }
    window.addEventListener('resize', aturTinggi);

    function perbaruiTombolPenuh() {
        const p = sedangPenuh();
        $('label-penuh').textContent = p ? 'Keluar (Esc)' : 'Layar penuh';
        $('btn-penuh').setAttribute('aria-pressed', p ? 'true' : 'false');
        aturTinggi();
    }

    function setSemu(aktifkan) {
        semu = aktifkan;
        $('pc').classList.toggle('semu', aktifkan);
        document.documentElement.style.overflow = aktifkan ? 'hidden' : '';
        perbaruiTombolPenuh();
    }

    async function togglePenuh() {
        const pc = $('pc');
        if (sedangPenuh()) {
            if (fsAktif()) { const keluar = document.exitFullscreen || document.webkitExitFullscreen; if (keluar) await keluar.call(document); }
            if (semu) setSemu(false);
            return;
        }
        const minta = pc.requestFullscreen || pc.webkitRequestFullscreen;
        if (minta) {
            try { await minta.call(pc); return; } catch (err) { /* ditolak browser: pakai mode cadangan */ }
        }
        setSemu(true);
    }
    ['fullscreenchange', 'webkitfullscreenchange'].forEach((n) => document.addEventListener(n, perbaruiTombolPenuh));
    document.addEventListener('keydown', (e) => {
        const tag = (e.target && e.target.tagName) || '';
        if (e.key === 'Escape' && semu) { setSemu(false); return; }
        if ((e.key === 'f' || e.key === 'F') && !e.ctrlKey && !e.metaKey && !e.altKey && !/^(INPUT|TEXTAREA|SELECT)$/.test(tag)) { e.preventDefault(); togglePenuh(); }
    });

    $('pc').insertAdjacentHTML('afterbegin', `<svg width="0" height="0" style="position:absolute" aria-hidden="true">${DEFS}</svg>`);
    drawInfo(); bangunBin(); redraw(); aturTinggi();
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(aturTinggi);
})();
</script>
@endsection