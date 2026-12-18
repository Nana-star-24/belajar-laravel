@extends('layouts.app')
@section('title', 'Simulasi Crimping Kabel - Konekta')
@section('page-title', 'Simulasi Crimping Kabel')

@section('content')
@include('siswa.simulasi._tab', ['lebar' => 'max-w-4xl'])
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@500;700;800&display=swap" rel="stylesheet">
<style>
.lab{--bg:#0b1220;--pn:#121b2e;--ln:#26344f;--cu:#e0a15c;--ok:#34d399;--er:#fb7185;--tx:#e6edf7;--mu:#8da0bf;--mm:5px;
 font-family:Sora,system-ui,sans-serif;background:radial-gradient(900px 400px at 85% -10%,#1d2f55 0,transparent 60%),var(--bg);color:var(--tx);border-radius:28px;padding:1.25rem;max-width:56rem;margin:0 auto}
@media(min-width:640px){.lab{--mm:6px;padding:2rem}}
.lab h1{font-size:clamp(1.4rem,4vw,2rem);font-weight:800;letter-spacing:-.02em}
.lab p{color:var(--mu);font-size:.85rem}
.chip{border:1px solid var(--ln);background:var(--pn);border-radius:999px;padding:.35rem .8rem;font-size:.8rem;color:var(--cu);font-variant-numeric:tabular-nums}
.tile{text-align:left;padding:1rem;border-radius:18px;border:1.5px solid var(--ln);background:var(--pn);color:var(--tx);transition:.2s;cursor:pointer}
.tile:hover{border-color:var(--cu)}.tile.on{border-color:var(--cu);background:#1b2338;box-shadow:0 0 0 4px rgba(224,161,92,.12)}
.tile b{display:block;font-size:.95rem}.tile span{font-size:.78rem;color:var(--mu)}
.mini{display:flex;gap:2px;margin-top:.6rem}.mini i{flex:1;height:10px;border-radius:3px}
.cta{width:100%;padding:.95rem;border-radius:16px;border:0;font-weight:700;font-size:.95rem;color:#1a1208;background:linear-gradient(180deg,#f2b877,#d8924a);box-shadow:0 8px 24px rgba(224,161,92,.25);cursor:pointer;transition:.15s;font-family:inherit}
.cta:active{transform:translateY(1px) scale(.99)}
.ghost{background:var(--pn);color:var(--tx);box-shadow:none;border:1px solid var(--ln)}
.track{display:flex;align-items:center;margin:1.2rem 0 1rem}
.node{display:flex;flex-direction:column;align-items:center;gap:.3rem;font-size:.68rem;color:var(--mu);flex:0 0 auto;width:3.6rem;text-align:center}
.node i{width:1.7rem;height:1.7rem;border-radius:50%;display:grid;place-items:center;font-style:normal;font-weight:700;font-size:.75rem;border:1.5px solid var(--ln);background:var(--pn)}
.node.now{color:var(--tx)}.node.now i{border-color:var(--cu);color:var(--cu);box-shadow:0 0 14px rgba(224,161,92,.5)}
.node.done i{background:var(--ok);border-color:var(--ok);color:#052e1f}
.bar{flex:1;height:2px;background:var(--ln);margin-bottom:1.1rem}.bar.done{background:var(--ok)}
.stage{position:relative;height:250px;border-radius:22px;border:1px solid var(--ln);overflow:hidden;display:grid;place-items:center;
 background:linear-gradient(rgba(255,255,255,.03) 1px,transparent 1px) 0 0/100% 24px,linear-gradient(90deg,rgba(255,255,255,.03) 1px,transparent 1px) 0 0/24px 100%,#0e1626}
.ctl{margin-top:1rem;background:var(--pn);border:1px solid var(--ln);border-radius:20px;padding:1.1rem}
.row{display:flex;align-items:center}
.cab{display:flex;align-items:center;width:min(100%,520px)}
.jk{flex:1;height:64px;border-radius:12px 0 0 12px;background:linear-gradient(180deg,#4b6ea8,#2c4572 55%,#223657);box-shadow:inset 0 3px 6px rgba(255,255,255,.2)}
.fan{display:flex;flex-direction:column;gap:3px;justify-content:center;transition:width .15s}
.fan i,.hw{display:block;height:7px;border-radius:0 4px 4px 0;box-shadow:inset 0 2px 2px rgba(255,255,255,.35),inset 0 -2px 2px rgba(0,0,0,.25)}
.cut{position:absolute;top:44px;bottom:44px;border-left:2px dashed var(--er);transition:left .1s}
.ghostw{opacity:.22}
.slots{display:grid;grid-template-columns:repeat(8,1fr);gap:.4rem;width:min(100%,520px)}
.slot{display:flex;flex-direction:column;align-items:center;gap:.35rem;padding:.5rem .2rem;border-radius:14px;border:1.5px dashed var(--ln);cursor:grab;transition:.2s}
.slot.sel{border-color:var(--cu);background:rgba(224,161,92,.1);transform:translateY(-6px)}
.slot.ok{border-color:var(--ok)}.slot.bad{border-color:var(--er)}
.vw{width:1.5rem;height:7.5rem;border-radius:999px;box-shadow:inset 3px 0 3px rgba(255,255,255,.35),inset -3px 0 3px rgba(0,0,0,.25)}
.slot small{font-size:.68rem;color:var(--mu)}
.rj{position:relative;width:150px;height:116px;border-radius:10px;background:linear-gradient(135deg,rgba(255,255,255,.55),rgba(190,215,235,.25));border:1.5px solid rgba(190,215,235,.7);box-shadow:0 10px 30px rgba(0,0,0,.4)}
.pins{position:absolute;right:10px;top:8px;display:flex;gap:3px}.pins i{width:6px;height:22px;background:linear-gradient(#ffe29a,#c8932f);border-radius:1px}
.clip{position:absolute;right:30px;width:60px;height:16px;border-radius:6px;background:rgba(190,215,235,.5);border:1.5px solid rgba(190,215,235,.8);transition:.3s}
.clip.bawah{bottom:-14px}.clip.atas{top:-14px;border-color:var(--er)}
.wr{position:absolute;left:-60px;top:36px;width:150px;display:flex;flex-direction:column;gap:3px;transform:translateX(-40px);transition:transform .9s cubic-bezier(.2,.8,.2,1)}
.wr.go{transform:translateX(0)}
.jaw{position:absolute;left:50%;width:210px;margin-left:-105px;height:50px;background:linear-gradient(#5b6b86,#364359);border-radius:10px;box-shadow:0 6px 18px rgba(0,0,0,.5)}
.jaw.t{top:20px;transform:translateY(calc(var(--p,0)*38px))}.jaw.b{bottom:20px;transform:translateY(calc(var(--p,0)*-38px))}
.meter{height:8px;border-radius:9px;background:var(--bg);overflow:hidden;margin-top:.9rem}.meter div{height:100%;width:0;background:linear-gradient(90deg,var(--cu),#ffd7a1)}
input[type=range]{width:100%;accent-color:#e0a15c}
.big{font-size:1.5rem;font-weight:800;color:var(--cu);text-align:center;font-variant-numeric:tabular-nums}
.tester{background:#1a2235;border:1px solid var(--ln);border-radius:18px;padding:.9rem 1rem;margin-top:.7rem}
.led{width:1.9rem;height:1.9rem;border-radius:50%;display:grid;place-items:center;font-size:.72rem;font-weight:700;background:#0b1220;border:1px solid var(--ln);color:var(--mu);transition:.25s}
.led.on{background:var(--ok);color:#052e1f;box-shadow:0 0 18px var(--ok);border-color:var(--ok)}
.led.err{background:var(--er);color:#3a0613;box-shadow:0 0 18px var(--er);border-color:var(--er)}
.vonis{border-radius:18px;padding:1rem;margin-top:1rem;animation:pop .4s}
@keyframes pop{from{transform:scale(.96);opacity:0}}
.lab button:focus-visible,.slot:focus-visible{outline:2px solid var(--cu);outline-offset:2px}
@media(prefers-reduced-motion:reduce){.lab *{transition:none!important;animation:none!important}}
.chip.off{opacity:.45;text-decoration:line-through}button.chip{cursor:pointer;font-family:inherit}
.why{margin-top:1rem;padding:.8rem 1rem;border-radius:14px;background:rgba(96,165,250,.08);border:1px solid rgba(96,165,250,.25);font-size:.8rem;line-height:1.55;color:var(--tx)}
.why:before{content:"Kenapa begini? ";font-weight:700;color:#93c5fd}
details.tile summary{cursor:pointer;font-weight:700;list-style:none}
.conf{position:absolute;inset:0;pointer-events:none;overflow:hidden}.conf i{position:absolute;top:-14px;width:8px;height:14px;animation:fall 2.4s linear forwards}
@keyframes fall{to{transform:translateY(520px) rotate(540deg);opacity:0}}
.svgwr{transform:translateX(-70px);transition:transform .9s cubic-bezier(.2,.8,.2,1)}.svgwr.go{transform:none}
.jkbar{height:30px;border-radius:14px 14px 4px 4px;background:linear-gradient(#6aa0ea,#2f5eae 50%,#162f63);color:rgba(255,255,255,.5);font-size:.65rem;display:grid;place-items:center;margin-bottom:-2px}
.vw{position:relative;border-radius:12px 12px 4px 4px}.vw:after{content:'';position:absolute;bottom:-7px;left:25%;width:50%;height:9px;border-radius:0 0 3px 3px;background:linear-gradient(90deg,#9a5b24,#f0b070,#9a5b24)}

.lab{background:radial-gradient(700px 380px at 92% -8%,rgba(139,92,246,.55),transparent 62%),radial-gradient(640px 380px at 0% 8%,rgba(14,165,233,.5),transparent 60%),radial-gradient(760px 420px at 50% 112%,rgba(236,72,153,.45),transparent 62%),#0b1220;
 background-size:150% 150%,150% 150%,150% 150%,auto;animation:aur 16s ease-in-out infinite alternate}
@keyframes aur{to{background-position:100% 60%,0% 100%,60% 0%,0 0}}
.lab h1{background:linear-gradient(90deg,#fbbf24,#f472b6,#22d3ee);-webkit-background-clip:text;background-clip:text;color:transparent}
.chip{background:linear-gradient(135deg,rgba(34,211,238,.18),rgba(244,114,182,.18))}
.cta{background:linear-gradient(90deg,#f59e0b,#ec4899,#8b5cf6);color:#fff;box-shadow:0 8px 28px rgba(236,72,153,.4)}
.cta.ghost{background:var(--pn);box-shadow:none}
.tile.on{border-color:#22d3ee;background:#16233a;box-shadow:0 0 0 4px rgba(34,211,238,.15),0 0 26px rgba(34,211,238,.25)}
.node:nth-child(1){--nc:#f472b6}.node:nth-child(3){--nc:#fbbf24}.node:nth-child(5){--nc:#34d399}.node:nth-child(7){--nc:#22d3ee}.node:nth-child(9){--nc:#a78bfa}
.lab .node.now i{border-color:var(--nc);color:var(--nc);box-shadow:0 0 20px var(--nc)}.lab .node.now{color:var(--nc)}
.lab .node.done i{background:var(--nc);border-color:var(--nc);color:#0b1220}
.stage{border:2px solid transparent;box-shadow:0 0 44px rgba(167,139,250,.28);
 background:linear-gradient(rgba(255,255,255,.035) 1px,transparent 1px) 0 0/100% 24px,linear-gradient(90deg,rgba(255,255,255,.035) 1px,transparent 1px) 0 0/24px 100%,linear-gradient(#0e1626,#0e1626),linear-gradient(135deg,#22d3ee,#a78bfa,#f472b6,#fbbf24);
 background-origin:padding-box,padding-box,padding-box,border-box;background-clip:padding-box,padding-box,padding-box,border-box}
.ctl{border-top:2px solid #a78bfa;background:linear-gradient(180deg,rgba(167,139,250,.1),var(--pn))}.ctl:empty{display:none}
.meter div{background:linear-gradient(90deg,#22d3ee,#a78bfa,#f472b6)}.big{background:linear-gradient(90deg,#fbbf24,#f472b6);-webkit-background-clip:text;background-clip:text;color:transparent}

.pagebg{position:fixed;inset:0;z-index:0;pointer-events:none;
 background:radial-gradient(620px 430px at 8% 12%,rgba(34,211,238,.9),transparent 60%),radial-gradient(700px 470px at 92% 8%,rgba(167,139,250,.95),transparent 60%),
 radial-gradient(740px 490px at 85% 95%,rgba(244,114,182,.9),transparent 60%),radial-gradient(660px 430px at 10% 92%,rgba(251,191,36,.75),transparent 60%),
 linear-gradient(135deg,#312e81,#6d28d9 45%,#be185d);background-size:130% 130%;animation:pg 20s ease-in-out infinite alternate}
@keyframes pg{to{background-position:100% 100%}}
@media(min-width:768px){.pagebg{left:16rem}}
@media(prefers-reduced-motion:reduce){.pagebg{animation:none}}
.lab{position:relative;z-index:1;box-shadow:0 24px 70px rgba(15,10,60,.55)}

/* tema selaras sidebar: navy, biru, indigo */
.pagebg{background:radial-gradient(640px 440px at 6% 10%,rgba(56,189,248,.55),transparent 60%),radial-gradient(720px 480px at 94% 6%,rgba(99,102,241,.7),transparent 60%),
 radial-gradient(760px 500px at 88% 96%,rgba(129,140,248,.55),transparent 60%),radial-gradient(680px 440px at 8% 94%,rgba(59,130,246,.55),transparent 60%),linear-gradient(135deg,#12244a,#1a3266 45%,#254a91);background-size:130% 130%}
.lab{background:radial-gradient(700px 380px at 92% -8%,rgba(99,102,241,.55),transparent 62%),radial-gradient(640px 380px at 0% 8%,rgba(56,189,248,.45),transparent 60%),radial-gradient(760px 420px at 50% 112%,rgba(79,70,229,.45),transparent 62%),#0b1426;background-size:150% 150%,150% 150%,150% 150%,auto}
.lab h1{background:linear-gradient(90deg,#7dd3fc,#a5b4fc,#c4b5fd);-webkit-background-clip:text;background-clip:text;color:transparent}
.chip{background:linear-gradient(135deg,rgba(56,189,248,.18),rgba(129,140,248,.2))}
.cta{background:linear-gradient(90deg,#3b82f6,#4f46e5,#7c3aed);color:#fff;box-shadow:0 8px 28px rgba(79,70,229,.45)}
.cta.ghost{background:var(--pn);box-shadow:none}
.tile.on{border-color:#818cf8;background:#16233f;box-shadow:0 0 0 4px rgba(129,140,248,.2),0 0 26px rgba(99,102,241,.3)}
.stage{box-shadow:0 0 44px rgba(99,102,241,.3);
 background:linear-gradient(rgba(255,255,255,.035) 1px,transparent 1px) 0 0/100% 24px,linear-gradient(90deg,rgba(255,255,255,.035) 1px,transparent 1px) 0 0/24px 100%,linear-gradient(#0e1626,#0e1626),linear-gradient(135deg,#38bdf8,#6366f1,#a78bfa,#38bdf8);
 background-origin:padding-box,padding-box,padding-box,border-box;background-clip:padding-box,padding-box,padding-box,border-box}
.ctl{border-top:2px solid #6366f1;background:linear-gradient(180deg,rgba(99,102,241,.12),var(--pn))}.ctl:empty{display:none}
.meter div{background:linear-gradient(90deg,#38bdf8,#6366f1,#a78bfa)}
.big{background:linear-gradient(90deg,#7dd3fc,#c4b5fd);-webkit-background-clip:text;background-clip:text;color:transparent}

/* bar judul indigo-ungu tua (selaras kalender) + tulisan putih jelas */
/* tulisan di kartu lebih jelas */
.lab{--mu:#c3d0e6;--tx:#f4f7fd}
.lab p{font-size:.92rem}
.lab h1{font-size:clamp(1.8rem,4.5vw,2.4rem);font-weight:800}
.tile b{font-size:1.05rem}.tile span{font-size:.85rem;color:#d5deef}
.lab .chip{font-size:.85rem;font-weight:600;color:#fcd9a8}
.node{font-size:.74rem;color:#c3d0e6}
.why{font-size:.88rem;color:#f4f7fd}

/* ===== tema biru + putih ===== */
.pagebg{background:radial-gradient(640px 440px at 6% 10%,rgba(147,197,253,.55),transparent 60%),radial-gradient(720px 480px at 94% 6%,rgba(56,189,248,.6),transparent 60%),
 radial-gradient(760px 500px at 88% 96%,rgba(96,165,250,.6),transparent 60%),radial-gradient(680px 440px at 8% 94%,rgba(255,255,255,.35),transparent 60%),linear-gradient(135deg,#1e3a8a,#1d4ed8 45%,#2563eb);background-size:130% 130%}
.lab{--bg:#eff6ff;--pn:#ffffff;--ln:#bfd6f6;--tx:#0f1f3d;--mu:#4a5f82;--cu:#1d4ed8;animation:none;color:var(--tx);
 background:radial-gradient(620px 320px at 100% 0,rgba(96,165,250,.28),transparent 60%),radial-gradient(520px 320px at 0 100%,rgba(56,189,248,.2),transparent 60%),#ffffff;background-size:auto;
 box-shadow:0 24px 70px rgba(18,36,74,.45)}
.lab h1{background:linear-gradient(90deg,#1e3a8a,#3b82f6,#2563eb);-webkit-background-clip:text;background-clip:text;color:transparent}
.lab .chip{background:#dbeafe;border-color:#93c5fd;color:#1e3a8a}
.tile{background:#fff;color:var(--tx)}.tile b{color:var(--tx)}.tile span{color:var(--mu)}
.tile:hover{border-color:#3b82f6}
.tile.on{border-color:#3b82f6;background:#eff6ff;box-shadow:0 0 0 4px rgba(59,130,246,.18)}
.cta{background:linear-gradient(90deg,#3b82f6,#1d4ed8);color:#fff;box-shadow:0 8px 22px rgba(29,78,216,.4)}
.cta.ghost{background:#fff;color:#1e3a8a;border:1px solid #bfdbfe;box-shadow:none}
.node{color:var(--mu)}.node i{background:#fff;border-color:#bfdbfe}
/*n*/.node:nth-child(1){--nc:#2563eb}.node:nth-child(3){--nc:#0ea5e9}.node:nth-child(5){--nc:#6366f1}.node:nth-child(7){--nc:#0891b2}.node:nth-child(9){--nc:#7c3aed}
.lab .node.now{color:var(--nc);font-weight:700}.lab .node.done i{background:var(--nc);border-color:var(--nc);color:#fff}
.stage{box-shadow:0 0 36px rgba(59,130,246,.3);
 background:linear-gradient(rgba(255,255,255,.05) 1px,transparent 1px) 0 0/100% 24px,linear-gradient(90deg,rgba(255,255,255,.05) 1px,transparent 1px) 0 0/24px 100%,linear-gradient(#0a1a3a,#0a1a3a),linear-gradient(135deg,#60a5fa,#3b82f6,#38bdf8,#60a5fa);
 background-origin:padding-box,padding-box,padding-box,border-box;background-clip:padding-box,padding-box,padding-box,border-box}
.ctl{background:linear-gradient(180deg,#eff6ff,#fff);border:1px solid var(--ln);border-top:3px solid #3b82f6}
.big{background:linear-gradient(90deg,#1e3a8a,#2563eb);-webkit-background-clip:text;background-clip:text;color:transparent}
.meter{background:#dbeafe}.meter div{background:linear-gradient(90deg,#60a5fa,#1d4ed8)}
.slot{border-color:#bfdbfe}.slot.sel{background:rgba(59,130,246,.12);border-color:#1d4ed8}
.why{background:#e0f2fe;border:1px solid #bae6fd;color:#1e3a5f}.why:before{color:#0369a1}
.tester{background:#eff6ff;border-color:var(--ln)}.led{background:#e0ecff;border-color:#bfdbfe;color:#4a5f82}
.led.on{color:#fff}.led.err{color:#fff}
details.tile summary{color:var(--tx)}

/* ===== kartu biru navy seperti sidebar; latar menyesuaikan ===== */
.pagebg{background:radial-gradient(640px 440px at 6% 10%,rgba(255,255,255,.6),transparent 60%),radial-gradient(720px 480px at 94% 6%,rgba(125,211,252,.75),transparent 60%),
 radial-gradient(760px 500px at 88% 96%,rgba(165,180,252,.65),transparent 60%),radial-gradient(680px 440px at 8% 94%,rgba(147,197,253,.6),transparent 60%),linear-gradient(135deg,#bfdbfe,#93c5fd 45%,#60a5fa);background-size:130% 130%}
.lab{--bg:#0f2048;--pn:rgba(255,255,255,.08);--ln:rgba(147,197,253,.3);--tx:#f1f6ff;--mu:#c9d8f0;--cu:#7dd3fc;color:var(--tx);
 background:radial-gradient(620px 320px at 100% 0,rgba(96,165,250,.3),transparent 60%),linear-gradient(135deg,#12244a,#1a3266 55%,#254a91);background-size:auto;box-shadow:0 24px 70px rgba(10,20,50,.55)}
.lab h1{background:linear-gradient(90deg,#ffffff,#bfdbfe,#93c5fd);-webkit-background-clip:text;background-clip:text;color:transparent}
.lab .chip{background:rgba(255,255,255,.12);border-color:rgba(255,255,255,.28);color:#e6f0ff}
.tile{background:rgba(255,255,255,.08);color:var(--tx)}.tile b{color:#fff}.tile span{color:var(--mu)}
.tile:hover{border-color:#93c5fd}
.tile.on{border-color:#60a5fa;background:rgba(96,165,250,.2);box-shadow:0 0 0 4px rgba(96,165,250,.22)}
.cta.ghost{background:rgba(255,255,255,.1);color:#e6f0ff;border:1px solid rgba(255,255,255,.28)}
.node i{background:rgba(255,255,255,.08);border-color:rgba(147,197,253,.4)}
.ctl{background:rgba(255,255,255,.07);border:1px solid rgba(147,197,253,.25);border-top:3px solid #60a5fa}
.big{background:linear-gradient(90deg,#ffffff,#93c5fd);-webkit-background-clip:text;background-clip:text;color:transparent}
.meter{background:rgba(0,0,0,.3)}
.slot{border-color:rgba(147,197,253,.4)}.slot.sel{background:rgba(96,165,250,.2);border-color:#93c5fd}
.why{background:rgba(96,165,250,.14);border:1px solid rgba(147,197,253,.35);color:#eaf2ff}.why:before{color:#93c5fd}
.tester{background:rgba(255,255,255,.07);border-color:rgba(147,197,253,.25)}.led{background:#0a1a3a;border-color:rgba(147,197,253,.4);color:#c9d8f0}
.led.on{color:#052e1f}.led.err{color:#3a0613}
.bt{transform:translateY(-14px);transition:transform .5s .1s}.bb{transform:translateY(14px);transition:transform .5s .1s}.act .bt,.act .bb{transform:none}
.act .cutoff{transform:translateY(50px) rotate(12deg);opacity:0;transition:transform .8s .5s,opacity .5s .7s}
.foto{position:absolute;display:flex;flex-direction:column;align-items:center;gap:4px;pointer-events:none}
.foto img{min-height:0;flex:1;object-fit:contain;filter:drop-shadow(0 10px 16px rgba(0,0,0,.55))}
.foto small{font-size:.68rem;font-weight:700;color:#e6f0ff;background:rgba(10,26,58,.7);border:1px solid rgba(147,197,253,.4);border-radius:999px;padding:.1rem .6rem}
.foto.k img{transform:scale(calc(1 - var(--p,0)*.06));filter:drop-shadow(0 10px 16px rgba(0,0,0,.55)) drop-shadow(0 0 calc(var(--p,0)*24px) rgba(96,165,250,.95))}
.rwy{margin-top:1.4rem;padding:1.1rem 1.2rem;border-radius:22px;background:linear-gradient(180deg,rgba(255,255,255,.11),rgba(255,255,255,.04));border:1px solid rgba(147,197,253,.3);box-shadow:0 12px 30px rgba(8,18,50,.35)}
.rwy-h{display:flex;justify-content:space-between;align-items:baseline;margin-bottom:.8rem}.rwy-h h3{font-weight:800;font-size:1.2rem;color:#fff}.rwy-sub{font-size:.78rem;color:var(--mu)}
.rwy-top{display:flex;gap:1rem;align-items:flex-end;margin-bottom:.8rem}.rwy-st{flex:1;display:grid;grid-template-columns:repeat(3,1fr);gap:.6rem}
.rwy-st div{background:rgba(255,255,255,.08);border-radius:14px;padding:.6rem .8rem}.rwy-st b{display:block;font-size:1.4rem;font-weight:800;color:#fff}.rwy-st small{color:var(--mu);font-size:.72rem}
.rwy-bars{display:flex;align-items:flex-end;gap:5px;height:58px;width:110px;flex:none}.rwy-bars i{flex:1;border-radius:5px 5px 2px 2px;background:linear-gradient(#bfdbfe,#3b82f6)}
.rwy-i{display:flex;align-items:center;gap:.8rem;padding:.7rem .3rem;border-top:1px solid rgba(147,197,253,.18)}
.ring{--c:#93c5fd;width:3.1rem;height:3.1rem;flex:none;border-radius:50%;position:relative;display:grid;place-items:center;background:conic-gradient(var(--c) calc(var(--s)*1%),rgba(255,255,255,.14) 0)}
.ring:before{content:'';position:absolute;inset:5px;border-radius:50%;background:#16295a}.ring span{position:relative;font-weight:800;font-size:.85rem;color:#fff}
.rwy-i.ok .ring{--c:#34d399}.rwy-i.er .ring{--c:#fb7185}.rwy-m{flex:1;min-width:0}.rwy-m b{display:block;color:#fff;font-size:.98rem}.rwy-m small{color:var(--mu);font-size:.76rem}
.tg{font-size:.72rem;font-weight:700;padding:.2rem .7rem;border-radius:999px;white-space:nowrap}.rwy-i.ok .tg{background:rgba(52,211,153,.18);color:#6ee7b7}.rwy-i.er .tg{background:rgba(251,113,133,.18);color:#fda4af}
.res{animation:pop .4s}.rtop{display:flex;gap:1.4rem;align-items:center;flex-wrap:wrap}.rinfo{flex:1;min-width:14rem}.rinfo h3{font-size:1.6rem;font-weight:800;margin:.3rem 0 .1rem}
.sring{--s:0;--c:#34d399;width:9.5rem;height:9.5rem;border-radius:50%;position:relative;display:grid;place-items:center;flex:none;background:conic-gradient(var(--c) calc(var(--s)*1%),rgba(255,255,255,.14) 0);box-shadow:0 0 40px rgba(96,165,250,.4)}
.sring:before{content:'';position:absolute;inset:11px;border-radius:50%;background:#14275a}.sring>div{position:relative;text-align:center}.sring b{display:block;font-size:2.8rem;line-height:1;font-weight:800;color:#fff}.sring small{color:var(--mu);font-size:.74rem}
.gr{display:inline-block;font-weight:800;font-size:.72rem;letter-spacing:.12em;padding:.2rem .8rem;border-radius:999px;background:#fde047;color:#3b0764}
.chips{display:flex;gap:.5rem;flex-wrap:wrap;margin-top:.6rem}.chips span{font-size:.78rem;background:rgba(255,255,255,.1);border:1px solid rgba(147,197,253,.3);border-radius:999px;padding:.2rem .75rem;color:#e6f0ff;letter-spacing:0}
.pem{margin-top:1.3rem}.pem h4{font-weight:800;color:#fff;font-size:1.1rem;margin-bottom:.7rem}
.cardp{background:rgba(255,255,255,.07);border:1px solid rgba(147,197,253,.22);border-radius:16px;padding:.8rem 1rem;margin-bottom:.65rem}.cardp.x{border-color:rgba(251,113,133,.55)}
.cardp .t{display:flex;gap:.55rem;align-items:center;font-weight:700;color:#fff;font-size:.92rem}.cardp .t em{font-style:normal;flex:none;width:1.4rem;height:1.4rem;border-radius:50%;display:grid;place-items:center;font-size:.8rem;background:#34d399;color:#052e1f}
.cardp.x .t em{background:#fb7185;color:#3a0613}.cardp p{font-size:.84rem;color:var(--mu);margin-top:.35rem;line-height:1.5}
.pg{display:grid;grid-template-columns:5.4rem repeat(8,1fr);gap:4px;align-items:center;margin-top:.45rem}.pg>small{font-size:.7rem;color:var(--mu)}
.sw{display:block;width:100%;height:13px;border-radius:4px}.sw.bad{outline:2px solid #fb7185;outline-offset:1px}
#hasil{animation:pop .45s}
.hcard{background:rgba(255,255,255,.08);border:1px solid rgba(147,197,253,.28);border-radius:22px;padding:1.2rem 1.3rem;margin-bottom:.8rem;box-shadow:0 12px 30px rgba(8,18,50,.3)}
.hcard .rinfo h3{font-size:1.9rem;font-weight:800;margin:.35rem 0 .1rem}
#hasil .sring{width:10.5rem;height:10.5rem}#hasil .sring b{font-size:3.2rem}
.star{color:#fde047;font-size:1.5rem;letter-spacing:.2rem;margin-top:.5rem}.star i{font-style:normal;opacity:.3}.star i.on{opacity:1}
h2.jd{font-weight:800;color:#fff;font-size:1.15rem;margin:1.6rem 0 .7rem;display:flex;align-items:center;gap:.5rem}h2.jd:before{content:'';width:.3rem;height:1.1rem;border-radius:4px;background:linear-gradient(#7dd3fc,#818cf8)}
.cardp .v{margin-left:auto;font-weight:500;font-size:.78rem;color:var(--mu)}
.rin{display:grid;gap:.5rem}.rin div{display:flex;justify-content:space-between;font-size:.92rem;color:#e6f0ff}.rin .m b{color:#fda4af}.rin .tot{border-top:1px solid rgba(147,197,253,.3);padding-top:.6rem;font-weight:800;font-size:1.05rem}
.up{margin:1rem 0 .5rem;font-weight:800;color:#bfdbfe;font-size:1rem}
.g3{display:grid;gap:.7rem;grid-template-columns:1fr;margin-bottom:.4rem}@media(min-width:760px){.g3{grid-template-columns:repeat(3,1fr)}}.g3 .cardp{margin:0}
.conf.cf{position:fixed;inset:0;z-index:9999}.conf.cf i{animation-duration:3.2s}
</style>

<div class="pagebg"></div>
<div class="lab" id="lab">
 <div class="row" style="justify-content:space-between;gap:1rem">
  <div><p>Laboratorium interaktif</p><h1>Crimping kabel UTP</h1></div>
  <div class="row" style="gap:.4rem;flex-wrap:wrap"><button class="chip" id="bM" onclick="togM()">Musik</button><button class="chip" id="bS" onclick="togS()">Suara</button><span class="chip" id="waktu" style="display:none">00:00</span></div>
 </div>

 <div id="mulai" style="margin-top:1.25rem">
  <p style="margin:1.1rem 0 .5rem;color:var(--tx);font-weight:700">Pilih jenis kabel</p>
  <div class="row" style="gap:.75rem" id="pilih-jenis"></div>
  <details class="tile" style="margin-top:1.1rem"><summary>Pelajari dulu standar warna kabel (opsional)</summary><div id="belajar"></div></details>
  <button class="cta" style="margin-top:1.25rem" onclick="mulai()">Mulai crimping</button>
  @if ($riwayat->count())
   @php
    $skor = fn ($r) => max(0, 100 - 5 * $r->jumlah_kesalahan - ($r->berhasil && $r->waktu_detik ? min(15, intdiv(max(0, $r->waktu_detik - 120), 15)) : 0));
    $daftar = $riwayat->map(fn ($r) => ['r' => $r, 's' => $skor($r)]);
   @endphp
   <section class="rwy">
    <div class="rwy-h"><h3>Riwayat Ujianmu</h3><span class="rwy-sub">{{ $riwayat->count() }} percobaan terakhir</span></div>
    <div class="rwy-top">
     <div class="rwy-st">
      <div><b>{{ $daftar->max('s') }}</b><small>Skor terbaik</small></div>
      <div><b>{{ (int) round($daftar->avg('s')) }}</b><small>Rata-rata</small></div>
      <div><b>{{ $riwayat->where('berhasil', true)->count() }}/{{ $riwayat->count() }}</b><small>Berhasil</small></div>
     </div>
     <div class="rwy-bars" title="Tren skor, dari yang lama ke terbaru">@foreach ($daftar->reverse() as $d)<i style="height:{{ max(8, $d['s']) }}%"></i>@endforeach</div>
    </div>
    @foreach ($daftar as $d)
     @php $r = $d['r']; $s = $d['s']; $g = $s >= 90 ? 'A' : ($s >= 75 ? 'B' : ($s >= 60 ? 'C' : 'D')); @endphp
     <div class="rwy-i {{ $r->berhasil ? 'ok' : 'er' }}">
      <div class="ring" style="--s:{{ $s }}"><span>{{ $s }}</span></div>
      <div class="rwy-m"><b>Kabel {{ ucfirst($r->jenis) }}, nilai {{ $g }}</b>
       <small>{{ $r->waktu_detik ? gmdate('i:s', $r->waktu_detik) : '-' }} &middot; {{ $r->jumlah_kesalahan }} kesalahan &middot; {{ $r->created_at->translatedFormat('d M Y, H:i') }}</small></div>
      <span class="tg">{{ $r->berhasil ? 'Berhasil' : 'Belum sesuai' }}</span>
     </div>
    @endforeach
   </section>
  @endif
 </div>

 <div id="hasil" style="display:none"></div>
 <div id="sim" style="display:none">
  <div class="track" id="stepper"></div>
  <div class="stage" id="stage"></div>
  <div class="ctl" id="panel"></div>
  <div id="ref" class="ctl" style="display:none;margin-top:.7rem"></div>
 </div>
</div>
@endsection

@push('scripts')
<script>
const WARNA={wo:['Putih-Oranye','#fb923c',1],o:['Oranye','#ea580c'],wg:['Putih-Hijau','#4ade80',1],b:['Biru','#2563eb'],
 wb:['Putih-Biru','#60a5fa',1],g:['Hijau','#16a34a'],wbr:['Putih-Coklat','#b7791f',1],br:['Coklat','#713f12']};
const STD={B:@json($b),A:@json($a)};
const JENIS={straight:['Straight','Kedua ujung T568B. PC ke switch.',['B','B']],crossover:['Crossover','Ujung A T568B, ujung B T568A. PC ke PC.',['B','A']]};
const LANGKAH=['Kupas','Urutkan','Potong','Masukkan','Crimp'];
const WHY=['Jaket luar dikupas sekitar 2 sampai 3 cm. Terlalu pendek, kawat sulit diurutkan. Terlalu panjang, kawat terbuka tanpa pelindung sehingga rentan gangguan dan konektor terasa longgar.',
 'Kabel UTP berisi 4 pasang kawat yang dipilin untuk meredam gangguan antar-kabel (crosstalk). Urutan standar T568A atau T568B menjaga tiap pasangan berada di pin yang tepat. Straight memakai standar sama di kedua ujung, crossover memakai standar berbeda.',
 'Ujung kawat dipotong rata sekitar 1,1 sampai 1,4 cm supaya semuanya menyentuh pin emas. Jika terlalu pendek, ada kawat yang tidak menyentuh pin dan lampu tester tidak menyala.',
 'Posisi klip menentukan arah baca kawat. Saat pin menghadap ke atas, klip berada di bawah. Jika klip terbalik, urutan kawat terbaca dari arah berlawanan.',
 'Tang crimping menekan pin sehingga ujungnya menembus selubung kawat dan menyentuh tembaga di dalamnya, sekaligus menjepit jaket kabel supaya tidak mudah lepas.'];
const PENJ=[['posisi warna','Urutan warna menjaga pasangan kawat tetap berada di pin yang benar. Salah urutan membuat sinyal bocor antar-pasangan dan koneksi gagal.'],
 ['klip','Saat pin menghadap ke atas, klip harus di bawah. Jika terbalik, kabel terbaca dari arah berlawanan.'],
 ['kupasan','Kupasan yang tidak ideal membuat kawat sulit disusun atau terbuka tanpa pelindung.'],
 ['panjang kabel','Potongan terlalu pendek tidak menyentuh pin, terlalu panjang membuat jaket tidak ikut terjepit.']];
let S={mode:'uji',jenis:'straight'},st,tick=0,held=null,timer=null;
const $=id=>document.getElementById(id);
const bg=k=>{const [,c,s]=WARNA[k];return s?`repeating-linear-gradient(45deg,#f8fafc 0 6px,${c} 6px 12px)`:c};
const vw=k=>`<i class="vw" title="${WARNA[k][0]}" style="background:${bg(k)}"></i>`;
const hw=(k,w)=>`<i class="hw" title="${WARNA[k][0]}" style="width:${w};background:${bg(k)}"></i>`;
const mini=a=>`<div class="mini">${STD[a].map(k=>`<i style="background:${bg(k)}"></i>`).join('')}</div>`;
const vib=n=>navigator.vibrate&&navigator.vibrate(n);
let ac=null,sfx=true,musOn=true;try{musOn=localStorage.getItem('mus')!=='0';sfx=localStorage.getItem('sfx')!=='0'}catch(e){}
function bip(f=620,d=.07){if(!sfx)return;try{ac=ac||new (window.AudioContext||window.webkitAudioContext)();const o=ac.createOscillator(),g=ac.createGain();
 o.frequency.value=f;o.type='triangle';g.gain.setValueAtTime(.08,ac.currentTime);g.gain.exponentialRampToValueAtTime(.001,ac.currentTime+d);
 o.connect(g);g.connect(ac.destination);o.start();o.stop(ac.currentTime+d)}catch(e){}}

const ST={ceria:{bpm:112,ch:[[130.81,261.63,329.63,392],[98,196,246.94,293.66],[110,220,261.63,329.63],[87.31,174.61,220,261.63]],arp:8,aw:'square',av:.035,k:1}};
const gaya='ceria';
let mus={on:false,ch:0,next:0,id:null,g:null,au:null};
function nota(f,t,d,ty,v){const o=ac.createOscillator(),g=ac.createGain();o.type=ty;o.frequency.value=f;g.gain.setValueAtTime(0,t);
 g.gain.linearRampToValueAtTime(v,t+.08);g.gain.exponentialRampToValueAtTime(.0001,t+d);o.connect(g);g.connect(mus.g);o.start(t);o.stop(t+d+.1)}
function kick(t){const o=ac.createOscillator(),g=ac.createGain();o.frequency.setValueAtTime(130,t);o.frequency.exponentialRampToValueAtTime(40,t+.15);
 g.gain.setValueAtTime(.5,t);g.gain.exponentialRampToValueAtTime(.001,t+.2);o.connect(g);g.connect(mus.g);o.start(t);o.stop(t+.25)}
function jadwal(){const s=ST[gaya],beat=60/s.bpm;while(mus.on&&mus.g&&mus.next<ac.currentTime+1.2){const c=s.ch[mus.ch%4],t=mus.next;
 nota(c[0],t,beat*4,'sine',.5);c.slice(1).forEach(f=>nota(f,t,beat*4,'triangle',.12));
 for(let i=0;i<s.arp;i++){const f=(s.k?c[1+i%(c.length-1)]:c[1+Math.floor(Math.random()*(c.length-1))])*2;nota(f,t+i*beat*4/s.arp,s.k?beat*.4:beat*4/s.arp*.9,s.aw,s.av)}
 if(s.k)for(let i=0;i<4;i++)kick(t+i*beat);
 mus.next+=beat*4;mus.ch++}}
function musik(on){try{
 if(!on){mus.on=false;clearInterval(mus.id);if(mus.g){mus.g.disconnect();mus.g=null}return}
 if(mus.on)return;mus.on=true;
 ac=ac||new (window.AudioContext||window.webkitAudioContext)();
 const f=ac.createBiquadFilter();f.type='lowpass';f.frequency.value=gaya==='ceria'?3200:1600;mus.g=ac.createGain();mus.g.gain.value=.2;mus.g.connect(f);f.connect(ac.destination);
 ac.resume();mus.next=ac.currentTime+.1;mus.id=setInterval(jadwal,300);jadwal()}catch(e){}}
document.addEventListener('visibilitychange',()=>{if(ac&&mus.on)document.hidden?ac.suspend():ac.resume()});
function chip(){$('bM').textContent='Musik '+(musOn?'aktif':'mati');$('bM').classList.toggle('off',!musOn);$('bS').textContent='Suara '+(sfx?'aktif':'mati');$('bS').classList.toggle('off',!sfx)}
function togM(){musOn=!musOn;try{localStorage.setItem('mus',musOn?'1':'0')}catch(e){}musik(musOn);chip()}
function togS(){sfx=!sfx;try{localStorage.setItem('sfx',sfx?'1':'0')}catch(e){}chip();bip(700)}
function belajar(){return ['B','A'].map(a=>`<p style="margin:.8rem 0 .3rem;color:var(--tx)"><b>T568${a}</b></p><div class="mini" style="gap:6px">${STD[a].map((k,i)=>`<div style="flex:1;text-align:center"><i style="display:block;height:16px;border-radius:4px;background:${bg(k)}"></i><small style="font-size:.62rem">${i+1}<br>${WARNA[k][0]}</small></div>`).join('')}</div>`).join('')+'<p style="margin-top:.9rem">Straight memakai standar yang sama di kedua ujung (PC ke switch). Crossover memakai T568B di satu ujung dan T568A di ujung lain (PC ke PC). Di simulasi, daftar warna ini tidak ditampilkan lagi, jadi coba hafalkan polanya.</p>'}
const DEFS='<linearGradient id="sh" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#fff" stop-opacity=".55"/><stop offset=".35" stop-color="#fff" stop-opacity="0"/><stop offset="1" stop-color="#000" stop-opacity=".45"/></linearGradient>'
+'<linearGradient id="jk" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#6aa0ea"/><stop offset=".45" stop-color="#2f5eae"/><stop offset="1" stop-color="#162f63"/></linearGradient>'
+'<linearGradient id="au" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#fff0b8"/><stop offset=".5" stop-color="#d9a441"/><stop offset="1" stop-color="#8a5f17"/></linearGradient>'
+'<linearGradient id="st" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#4b5565"/><stop offset=".45" stop-color="#cbd5e1"/><stop offset="1" stop-color="#3b4452"/></linearGradient>'
+'<linearGradient id="gl" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#fff" stop-opacity=".6"/><stop offset="1" stop-color="#b6d3ea" stop-opacity=".25"/></linearGradient>'
+'<linearGradient id="rb" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#7f1d1d"/><stop offset=".5" stop-color="#ef4444"/><stop offset="1" stop-color="#7f1d1d"/></linearGradient>';
function strand(d,k){const [,c,s]=WARNA[k],f='fill="none" stroke-linecap="round"';
 return `<path d="${d}" ${f} stroke="rgba(0,0,0,.45)" stroke-width="10"/><path d="${d}" ${f} stroke="${s?'#f1f5f9':c}" stroke-width="8"/>`
 +(s?`<path d="${d}" fill="none" stroke="${c}" stroke-width="8" stroke-dasharray="7 9"/>`:'')+`<path d="${d}" ${f} stroke="rgba(255,255,255,.35)" stroke-width="2" transform="translate(0,-2)"/>`}
function pair(a,b,x0,x1,y0,y1){const pts=ph=>{let d='';for(let x=x0;x<=x1;x+=4){const t=(x-x0)/(x1-x0),c=y0+(y1-y0)*t*t*(3-2*t);d+=(d?'L':'M')+x+' '+(c+4.5*Math.sin(x/10+ph)).toFixed(1)}return d};
 return strand(pts(0),a)+strand(pts(Math.PI),b)}
function rule(x,mm,zone){let r=`<rect x="${x}" y="204" width="${mm*6}" height="26" rx="3" fill="url(#st)"/>`;
 if(zone){const a=zone[0],b=Math.min(zone[1],mm);if(b>a)r+=`<rect x="${x+a*6}" y="204" width="${(b-a)*6}" height="26" fill="#34d399" fill-opacity=".35"/>`}
 for(let m=0;m<=mm;m++){const L=m%10?m%5?6:10:15;r+=`<line x1="${x+m*6}" y1="204" x2="${x+m*6}" y2="${204+L}" stroke="#111827"/>`;if(m&&m%10==0)r+=`<text x="${x+m*6}" y="227" font-size="9" text-anchor="middle" fill="#111827">${m}</text>`}
 return r+`<text x="${x+mm*3}" y="196" font-size="13" font-weight="700" text-anchor="middle" fill="#e0a15c">${mm} mm</text>`}
const DEFS2='<linearGradient id="sk" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#ffdcb5"/><stop offset="1" stop-color="#e8a870"/></linearGradient><linearGradient id="bl" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#1e3a8a"/><stop offset=".5" stop-color="#3b82f6"/><stop offset="1" stop-color="#1e3a8a"/></linearGradient><linearGradient id="sl" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#1d4ed8"/><stop offset=".5" stop-color="#60a5fa"/><stop offset="1" stop-color="#1d4ed8"/></linearGradient>';
function fist(){return ''}
function cutter(x,c,y1,y2){const rid=[0,1,2,3,4,5].map(i=>`<line x1="${x-12}" y1="${24+i*6}" x2="${x+12}" y2="${24+i*6}" stroke="rgba(0,0,0,.3)" stroke-width="1.6"/>`).join('');
 return `<g class="bt" filter="url(#ds)"><rect x="${x-14}" y="12" width="28" height="48" rx="9" fill="url(#${c})"/><rect x="${x-14}" y="12" width="28" height="48" rx="9" fill="url(#sh)"/>${rid}<path d="M${x-11} 60 L${x+11} 60 L${x+14} 74 L${x+1} ${y1} L${x-1} ${y1} L${x-14} 74Z" fill="url(#st)" stroke="#334155"/><circle cx="${x}" cy="70" r="5.5" fill="#94a3b8" stroke="#334155"/><line x1="${x-3}" y1="68" x2="${x+3}" y2="72" stroke="#334155" stroke-width="1.4"/></g><g class="bb" filter="url(#ds)"><path d="M${x-12} 200 L${x+12} 200 L${x+1} ${y2} L${x-1} ${y2}Z" fill="url(#st)" stroke="#334155"/></g>`}
function aksi(){const s=$('stage');if(s.classList.contains('act'))return;s.classList.add('act');vib(30);bip(900,.05);setTimeout(()=>bip(480,.09),170);setTimeout(()=>{s.classList.remove('act');langkah()},1000)}
const DEFS3='<filter id="ds" x="-20%" y="-20%" width="140%" height="150%"><feDropShadow dx="0" dy="7" stdDeviation="5" flood-color="#000" flood-opacity=".5"/></filter><filter id="ds2" x="-10%" y="-30%" width="120%" height="170%"><feDropShadow dx="0" dy="3" stdDeviation="2.5" flood-color="#000" flood-opacity=".45"/></filter><radialGradient id="vg" cx=".5" cy=".5" r=".75"><stop offset=".55" stop-color="#000" stop-opacity="0"/><stop offset="1" stop-color="#000" stop-opacity=".5"/></radialGradient><linearGradient id="mt" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#22385c"/><stop offset="1" stop-color="#13213d"/></linearGradient>';
const MAT=(()=>{let g='';for(let x=0;x<=640;x+=20)g+=`<line x1="${x}" y1="0" x2="${x}" y2="250" stroke="rgba(255,255,255,${x%100?.05:.12})"/>`;for(let y=0;y<=250;y+=20)g+=`<line x1="0" y1="${y}" x2="640" y2="${y}" stroke="rgba(255,255,255,${y%100?.05:.12})"/>`;return `<rect width="640" height="250" fill="url(#mt)"/>${g}`})();
const jacket=(x0,x1)=>`<g filter="url(#ds)"><rect x="${x0}" y="78" width="${x1-x0}" height="94" rx="14" fill="url(#jk)"/><rect x="${x0}" y="78" width="${x1-x0}" height="94" rx="14" fill="url(#sh)"/><rect x="${x0+6}" y="86" width="${x1-x0-12}" height="7" rx="3.5" fill="#fff" fill-opacity=".22"/><text x="${x0+70}" y="131" font-size="11" letter-spacing="1" fill="#fff" fill-opacity=".55">UTP CAT5e  24AWG  CMX</text><ellipse cx="${x1}" cy="125" rx="9" ry="47" fill="#1d3f82"/><ellipse cx="${x1}" cy="125" rx="9" ry="47" fill="none" stroke="#bcd3f7" stroke-opacity=".6" stroke-width="1.5"/><ellipse cx="${x1+1}" cy="125" rx="4" ry="38" fill="#0f2a5c"/></g><path d="M${x1} 110 q12 -4 22 2 t20 -2" fill="none" stroke="#f1f5f9" stroke-width="1.4"/>`;
const IMG={k:'{{ asset("images/crimping/alat-crimper.png") }}',r:'{{ asset("images/crimping/konektor-rj45.png") }}'};
function foto(){const f=(c,css,src,cap)=>`<div class="foto ${c}" style="${css}"><img src="${src}" alt="" onerror="this.parentNode.style.display='none'"><small>${cap}</small></div>`;
 return st.step===3?f('','right:2%;bottom:5%;height:40%',IMG.r,'Konektor RJ45 asli'):st.step===4?f('k','right:3%;top:4%;height:92%',IMG.k,'Tang crimping asli'):''}
function scene(u){const jx=520-u.kupas*6,ys=u.urutan.map((k,n)=>86+n*9.7);let i='';
 if(st.step===0){const P=[['wo','o'],['wg','g'],['b','wb'],['wbr','br']],c0=[98,116,134,152],c1=[66,104,146,184];
  i='<g filter="url(#ds2)">'+P.map((p,n)=>pair(p[0],p[1],jx-30,520,c0[n],c1[n])).join('')+'</g>'+jacket(-10,jx)+rule(jx,u.kupas,latihan()?[20,30]:0)+fist(130,125,-35)+cutter(jx,'bl',84,166)}
 if(st.step===2){const p=Math.min(u.potong,u.kupas),xc=jx+p*6,L=(a,b)=>u.urutan.map((k,n)=>strand(`M${a} ${ys[n]} L${b} ${ys[n]}`,k)).join('');
  i=`<g class="cutoff" style="transform-origin:${xc}px 125px" opacity=".25">${L(xc,520)}</g><g filter="url(#ds2)">${L(jx-10,xc)}</g>${jacket(-10,jx)}${rule(jx,u.kupas,latihan()?[11,14]:0)}${fist(130,125,-35)}${cutter(xc,'rb',122,128)}`}
 if(st.step===3){const w=u.urutan.map((k,n)=>strand(`M300 ${ys[n]} L440 ${ys[n]}`,k)).join(''),A=u.klip==='atas',pn=Array.from({length:8},(_,n)=>`<rect x="${80+n*7}" y="17" width="4" height="8" fill="url(#au)"/>`).join('');
  i=`<g id="wr" class="svgwr">${w}${jacket(-70,300)}${fist(110,125,-35)}</g><rect x="250" y="68" width="200" height="114" rx="10" filter="url(#ds)" fill="url(#gl)" stroke="#dbeafe" stroke-opacity=".7" stroke-width="2"/><rect x="252" y="76" width="34" height="98" rx="6" fill="#cbd5e1" fill-opacity=".25" stroke="#e2e8f0" stroke-opacity=".5"/>`
  +ys.map(y=>`<rect x="400" y="${y-3}" width="26" height="6" rx="1" fill="url(#au)" stroke="#6b4a10" stroke-width=".5"/>`).join('')
  +ys.slice(0,7).map(y=>`<line x1="396" y1="${y+4.85}" x2="430" y2="${y+4.85}" stroke="rgba(255,255,255,.55)"/>`).join('')+[0,1,2,3,4,5].map(i=>`<line x1="${258+i*5}" y1="80" x2="${258+i*5}" y2="170" stroke="rgba(255,255,255,.28)"/>`).join('')+'<path d="M262 70 L336 70 L284 180 L254 180Z" fill="#fff" fill-opacity=".13"/><rect x="330" y="62" width="40" height="8" rx="3" fill="#cbd5e1" fill-opacity=".5" stroke="#e2e8f0" stroke-opacity=".6"/>'+`<text x="350" y="204" font-size="11" text-anchor="middle" fill="#8da0bf">Tampak atas, pin menghadap ke atas</text><g transform="translate(475,24)"><rect width="155" height="78" rx="10" fill="rgba(255,255,255,.04)" stroke="#26344f"/><rect x="20" y="24" width="115" height="26" rx="4" fill="url(#gl)" stroke="#dbeafe" stroke-opacity=".6"/>${pn}<path d="${A?'M22 24 L30 12 L66 12 L74 24Z':'M22 50 L30 62 L66 62 L74 50Z'}" fill="#cbd5e1" fill-opacity=".45" stroke="${A?'#fb7185':'#cbd5e1'}"/><text x="78" y="74" font-size="10" text-anchor="middle" fill="#8da0bf">Tampak samping, klip ${u.klip}</text></g>`}
 if(st.step===4){const pins=Array.from({length:8},(_,n)=>`<rect x="${288+n*8}" y="99" width="5" height="12" fill="url(#au)"/>`).join(''),A=u.klip==='atas',te=y=>Array.from({length:20},(_,n)=>`<path d="M${206+n*11} ${y} l5 ${y<100?9:-9} l5 ${y<100?-9:9}Z" fill="#e5e7eb"/>`).join('');
  i=`<rect x="-10" y="112" width="290" height="28" rx="6" fill="url(#jk)"/><rect x="-10" y="112" width="290" height="28" rx="6" fill="url(#sh)"/><rect x="270" y="106" width="130" height="40" rx="5" fill="url(#gl)" stroke="#dbeafe" stroke-opacity=".7" stroke-width="2"/><path d="${A?'M285 106 L293 96 L330 96 L338 106Z':'M285 146 L293 156 L330 156 L338 146Z'}" fill="#cbd5e1" fill-opacity=".45"/><g style="transform:translateY(calc(var(--p,0)*6px))">${pins}</g>`
  +`<g style="transform:translateY(calc(var(--p,0)*30px))"><rect x="200" y="-10" width="240" height="84" rx="10" fill="url(#st)"/><rect x="262" y="52" width="140" height="22" rx="3" fill="#0b1220" fill-opacity=".55"/><circle cx="214" cy="12" r="6" fill="#94a3b8" stroke="#334155"/><circle cx="426" cy="12" r="6" fill="#94a3b8" stroke="#334155"/><text x="320" y="30" font-size="11" font-weight="700" fill="#334155" text-anchor="middle" letter-spacing="2">CRIMP RJ45</text>${te(74)}<line x1="432" y1="30" x2="612" y2="78" stroke="#b91c1c" stroke-width="24" stroke-linecap="round"/><line x1="432" y1="25" x2="612" y2="72" stroke="rgba(255,255,255,.3)" stroke-width="5" stroke-linecap="round"/><line x1="470" y1="40" x2="606" y2="77" stroke="rgba(0,0,0,.35)" stroke-width="22" stroke-dasharray="2 10"/></g><g style="transform:translateY(calc(var(--p,0)*-24px))"><rect x="200" y="178" width="240" height="84" rx="10" fill="url(#st)"/><rect x="262" y="178" width="140" height="22" rx="3" fill="#0b1220" fill-opacity=".55"/><circle cx="214" cy="236" r="6" fill="#94a3b8" stroke="#334155"/><circle cx="426" cy="236" r="6" fill="#94a3b8" stroke="#334155"/>${te(178)}<line x1="432" y1="226" x2="612" y2="162" stroke="#b91c1c" stroke-width="24" stroke-linecap="round"/><line x1="432" y1="221" x2="612" y2="157" stroke="rgba(255,255,255,.3)" stroke-width="5" stroke-linecap="round"/><line x1="470" y1="212" x2="606" y2="164" stroke="rgba(0,0,0,.35)" stroke-width="22" stroke-dasharray="2 10"/></g><g style="transform-origin:585px 120px;transform:scaleY(calc(1 - var(--p,0)*.35))">${fist(585,120,90,1.35)}</g>`}
 return i}
function draw(){const k4=st.step===4;$('stage').innerHTML=`<svg viewBox="0 0 ${k4?450:640} 250" style="width:${k4?'66%':'100%'};height:100%;${k4?'justify-self:start':''}"><defs>${DEFS}${DEFS2}${DEFS3}</defs>${MAT}${scene(st.ujung[st.end])}<rect width="640" height="250" fill="url(#vg)" pointer-events="none"/></svg>${foto()}`}
function tampil(){
 const t=(key,data,pv)=>Object.entries(data).map(([k,v])=>`<button class="tile ${S[key]===k?'on':''}" style="flex:1" onclick="S.${key}='${k}';tampil()"><b>${v[0]}</b><span>${v[1]}</span>${pv?pv(k):''}</button>`).join('');
  $('pilih-jenis').innerHTML=t('jenis',JENIS,k=>mini(JENIS[k][2][0])+mini(JENIS[k][2][1]));
 $('belajar').innerHTML=belajar();chip();
}
const acak=()=>[...STD.B].sort(()=>Math.random()-.5);
const target=()=>STD[JENIS[S.jenis][2][st.end]];
const latihan=()=>S.mode==='latihan';
const fmt=s=>String(Math.floor(s/60)).padStart(2,'0')+':'+String(s%60).padStart(2,'0');

function mulai(){
 st={end:0,step:0,t0:Date.now(),sel:null,ujung:[0,1].map(()=>({urutan:acak(),kupas:15,potong:15,klip:'bawah'}))};
 $('mulai').style.display='none';$('sim').style.display='block';$('waktu').style.display='inline-block';
 if(musOn)musik(true);
 timer=setInterval(()=>$('waktu').textContent=fmt(Math.round((Date.now()-st.t0)/1000)),500);
 render();
}
const btn=(t,f,c='')=>`<button class="cta ${c}" style="margin-top:1rem" onclick="${f}">${t}</button>`;

function render(){
 const u=st.ujung[st.end],nama=st.end?'B':'A',std=JENIS[S.jenis][2][st.end],mm='var(--mm)';
 $('stepper').innerHTML=LANGKAH.map((l,i)=>`<div class="node ${i===st.step?'now':i<st.step?'done':''}"><i>${i<st.step?'&#10003;':i+1}</i>${l}</div>${i<4?`<div class="bar ${i<st.step?'done':''}"></div>`:''}`).join('');
 $('ref').style.display='none';

 let s='',h=`<p>Ujung ${nama}, langkah ${st.step+1} dari 5</p>`;
 const wires=(w,ghost)=>`<div class="fan" style="width:${w}">${u.urutan.map(k=>hw(k,'100%')).join('')}</div>`;
 if(st.step===0){
  s=`<div class="cab"><div class="jk"></div>${wires(`calc(${u.kupas} * ${mm})`)}</div>
     <div style="position:absolute;bottom:14px;color:var(--cu);font-size:.8rem" id="lbl">${u.kupas} mm terkupas</div>`;
  h+=`<p style="margin:.4rem 0 .8rem">Geser untuk mengatur panjang jaket yang dikupas${latihan()?' (ideal 20 sampai 30 mm)':''}.</p>
   <input type="range" min="10" max="50" value="${u.kupas}" oninput="uset('kupas',this.value)"><div class="big"><span id="nilai">${u.kupas}</span> mm</div>${btn('Kupas jaket','aksi()')}`;
 }
 if(st.step===1){
  s=`<div style="width:min(100%,520px)"><div class="jkbar">UTP CAT5e</div><div class="slots" style="width:100%">${u.urutan.map((k,i)=>`<div class="slot ${st.sel===i?'sel':''}" tabindex="0" draggable="true"
    ondragstart="held=${i}" ondragover="event.preventDefault()" ondrop="tukar(held,${i})" onclick="pilih(${i})">${vw(k)}<small>${i+1}</small></div>`).join('')}</div></div>`;
  h+=`<p style="margin:.4rem 0">Ketuk dua kabel untuk menukar posisinya, atau seret di komputer. Posisi 1 ada di kiri.</p>${btn('Lanjut','langkah()')}`;
 }
 if(st.step===2){
  const p=Math.min(u.potong,u.kupas);
  s=`<div class="cab"><div class="jk"></div><div class="row" style="width:calc(${u.kupas} * ${mm});position:relative">
     <div class="fan" style="width:calc(${p} * ${mm})">${u.urutan.map(k=>hw(k,'100%')).join('')}</div>
     <div class="fan ghostw" style="flex:1">${u.urutan.map(k=>hw(k,'100%')).join('')}</div></div></div>
     <div class="cut" id="cut" style="left:calc(100% - 520px + 0px)"></div>`;
  h+=`<p style="margin:.4rem 0 .8rem">Ratakan dan potong ujung kabel${latihan()?' (ideal 11 sampai 14 mm)':''}. Maksimal sama dengan kupasan (${u.kupas} mm).</p>
   <input type="range" min="6" max="${u.kupas}" value="${p}" oninput="uset('potong',this.value)"><div class="big"><span id="nilai">${p}</span> mm</div>${btn('Potong rata','aksi()')}`;
 }
 if(st.step===3){
  s=`<div class="rj"><div class="wr" id="wr">${u.urutan.map(k=>hw(k,'100%')).join('')}</div><div class="pins">${'<i></i>'.repeat(8)}</div><div class="clip ${u.klip}"></div></div>`;
  h+=`<p style="margin:.4rem 0 .8rem">Pegang konektor RJ45 dengan pin menghadap ke atas, lalu pilih sisi klip plastiknya.</p>
   <div class="row" style="gap:.7rem">${['bawah','atas'].map(k=>`<button class="tile ${u.klip===k?'on':''}" style="flex:1" onclick="st.ujung[st.end].klip='${k}';render()"><b>Klip menghadap ${k}</b></button>`).join('')}</div>${btn('Masukkan sampai mentok','langkah()')}`;
  setTimeout(()=>$('wr')&&$('wr').classList.add('go'),60);
 }
 if(st.step===4){
  s=`<div class="jaw t"></div><div class="rj" style="width:130px;height:92px"><div class="wr go" style="left:-30px;top:26px;width:130px">${u.urutan.map(k=>hw(k,'100%')).join('')}</div><div class="pins">${'<i></i>'.repeat(8)}</div></div><div class="jaw b"></div>`;
  h+=`<p style="margin:.4rem 0">Tekan dan tahan tombol untuk menjepit konektor dengan tang crimping.</p><div class="meter"><div id="bar"></div></div>
   <button class="cta" style="margin-top:1rem;touch-action:none;user-select:none" onpointerdown="tekan()" onpointerup="lepas()" onpointerleave="lepas()">Tahan untuk crimp</button>`;
 }
 h+=`<div class="why">${WHY[st.step]}</div>`;$('panel').innerHTML=h;if(st.step===1)$('stage').innerHTML=s;else draw();
 if(st.step===2){const c=$('cut');if(c)c.style.display='none'}
}
function uset(k,v){st.ujung[st.end][k]=+v;$('nilai').textContent=v;draw()}
function pilih(i){if(st.sel===null)st.sel=i;else{tukar(st.sel,i);st.sel=null}render()}
function tukar(a,b){const x=st.ujung[st.end].urutan;[x[a],x[b]]=[x[b],x[a]];vib(12);bip(640);render()}
function tekan(){tick=0;bip(220,.1);held=setInterval(()=>{tick+=4;$('bar').style.width=tick+'%';$('stage').style.setProperty('--p',tick/100);if(tick>=100){lepas();vib([30,40,60]);bip(420,.25);langkah()}},50)}
function lepas(){clearInterval(held);if(tick<100&&$('bar')){$('bar').style.width='0';$('stage').style.setProperty('--p',0)}}
function langkah(){
 const u=st.ujung[st.end];if(st.step===2)u.potong=Math.min(u.potong,u.kupas);
 if(++st.step>4){st.step=0;if(++st.end>1)return kirim()}
 render();
}

async function kirim(){
 clearInterval(timer);st.dt=Math.round((Date.now()-st.t0)/1000);$('stepper').innerHTML='';$('ref').style.display='none';
 $('stage').innerHTML='<p style="color:var(--cu)">Menyambungkan LAN tester...</p>';$('panel').innerHTML='';
 const res=await fetch('{{ route("siswa.crimping.cek") }}',{method:'POST',
  headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}'},
  body:JSON.stringify({mode:S.mode,jenis:S.jenis,waktu_detik:Math.round((Date.now()-st.t0)/1000),ujung:st.ujung})});
 if(!res.ok){$('stage').innerHTML='<p style="color:var(--er)">Gagal memeriksa kabel. Coba lagi.</p>'+'';$('panel').innerHTML=btn('Coba lagi','location.reload()');return}
 hasil(await res.json());
}
function hasil(r){
 const baris=(id,l)=>`<div class="tester"><div class="row" style="gap:.4rem;flex-wrap:wrap"><span style="width:4.2rem;font-size:.75rem;color:var(--mu)">${l}</span>${[0,1,2,3,4,5,6,7].map(i=>`<div class="led" id="${id}${i}">${i+1}</div>`).join('')}</div></div>`;
 $('stage').style.height='auto';$('stage').style.display='block';$('stage').style.padding='1rem';
 $('stage').innerHTML=`<p style="color:var(--cu);font-weight:700">LAN tester</p>${baris('a','Ujung A')}${baris('b','Ujung B')}<div id="vonis"></div>`;
 r.lampu.forEach((l,i)=>setTimeout(()=>{
  $('a'+l.a).classList.add(l.ok?'on':'err');bip(l.ok?880:180,.12);
  if(l.b!==null)$('b'+l.b).classList.add(l.ok?'on':'err');
  if(i===7)setTimeout(()=>vonis(r),1600);
 },420*(i+1)));
}
const KU=[20,30],PO=[11,14];
function vonis(r){
 const NM=k=>WARNA[k][0],sw=(k,c='')=>`<i class="sw ${c}" title="${NM(k)}" style="background:${bg(k)}"></i>`;
 const dt=st.dt,pk=5*r.kesalahan,pw=r.berhasil?Math.min(15,Math.floor(Math.max(0,dt-120)/15)):0,sk=Math.max(0,100-pk-pw);
 const gr=sk>=90?'A':sk>=75?'B':sk>=60?'C':'D',col=r.berhasil?'#34d399':'#fb7185',bin=sk>=90?3:sk>=75?2:sk>=60?1:0;
 const pesan={A:'Luar biasa! Kamu sudah menguasai crimping.',B:'Bagus! Tinggal sedikit lagi menuju sempurna.',C:'Lumayan. Pelajari pembahasan di bawah, lalu coba lagi.',D:'Jangan menyerah. Baca pembahasannya dan coba lagi.'}[gr];
 const ok=(b,j,v,y,n)=>`<div class="cardp ${b?'':'x'}"><div class="t"><em>${b?'&#10003;':'&#10007;'}</em>${j}<span class="v">${v}</span></div><p>${b?y:n}</p></div>`;
 const ujung=[0,1].map(e=>{const std=JENIS[S.jenis][2][e],tg=STD[std],u=st.ujung[e],us=u.klip==='atas'?[...u.urutan].reverse():u.urutan;
  const bn=us.filter((k,i)=>k===tg[i]).length,sl=us.map((k,i)=>k===tg[i]?'':`Pin ${i+1}: kamu memasang ${NM(k)}, seharusnya ${NM(tg[i])}.`).filter(Boolean);
  return `<div class="up">Ujung ${e?'B':'A'} (T568${std})</div><div class="cardp ${bn<8?'x':''}"><div class="t"><em>${bn<8?'&#10007;':'&#10003;'}</em>Urutan warna<span class="v">${bn} dari 8 pin benar</span></div>
   <div class="pg"><small>Kamu</small>${us.map((k,i)=>sw(k,k===tg[i]?'':'bad')).join('')}</div><div class="pg"><small>Seharusnya</small>${tg.map(k=>sw(k)).join('')}</div>
   <div class="pg"><small>Pin</small>${[1,2,3,4,5,6,7,8].map(n=>`<small style="text-align:center">${n}</small>`).join('')}</div>
   ${sl.length?`<p>${sl.slice(0,4).join('<br>')}${sl.length>4?`<br>dan ${sl.length-4} pin lainnya.`:''}</p><p>Urutan warna menjaga tiap pasangan kawat tetap berada di pin yang tepat. Salah urutan membuat sinyal bocor antar-pasangan dan koneksi gagal.</p>`:'<p>Semua pin sudah di posisi yang benar. Pasangan kawat tetap di pin yang tepat sehingga sinyal tidak bocor.</p>'}
   ${u.klip==='atas'?'<p>Karena klip menghadap ke atas, urutan kawat terbaca terbalik. Daftar di atas sudah memperhitungkan hal itu.</p>':''}</div>
   <div class="g3">${ok(u.kupas>=KU[0]&&u.kupas<=KU[1],'Kupasan jaket',u.kupas+' mm','Pas. Kawat cukup panjang untuk diurutkan dan tidak terbuka berlebihan.',`Idealnya ${KU[0]} sampai ${KU[1]} mm. Terlalu pendek membuat kawat sulit diurutkan, terlalu panjang membuat kawat terbuka tanpa pelindung.`)}
   ${ok(u.potong>=PO[0]&&u.potong<=PO[1],'Panjang potongan',u.potong+' mm','Rata dan pas. Semua kawat menyentuh pin emas.',`Idealnya ${PO[0]} sampai ${PO[1]} mm. Terlalu pendek, kawat tidak menyentuh pin. Terlalu panjang, jaket tidak ikut terjepit.`)}
   ${ok(u.klip==='bawah','Posisi klip','klip '+u.klip,'Benar. Saat pin menghadap ke atas, klip berada di bawah.','Saat pin menghadap ke atas, klip harus di bawah. Jika terbalik, urutan kawat terbaca dari arah berlawanan.')}</div>`}).join('');
 $('hasil').innerHTML=`<div class="hcard"><div class="rtop"><div class="sring" id="sr" style="--c:${col}"><div><b id="sn">0</b><small>dari 100</small></div></div>
  <div class="rinfo"><span class="gr">NILAI ${gr}</span><h3 style="color:${col}">${r.berhasil?'Kabel berhasil!':'Kabel belum sesuai'}</h3><p>${pesan}</p>
  <div class="star">${[1,2,3].map(i=>`<i class="${i<=bin?'on':''}">&#9733;</i>`).join('')}</div>
  <div class="chips"><span>Kabel ${JENIS[S.jenis][0]}</span><span>Waktu ${fmt(dt)}</span><span>${r.kesalahan} kesalahan</span></div></div></div></div>
  <h2 class="jd">Rincian skor</h2><div class="hcard"><div class="rin"><div><span>Nilai dasar</span><b>100</b></div><div class="m"><span>Kesalahan (${r.kesalahan} x 5 poin)</span><b>-${pk}</b></div>
  <div class="m"><span>Waktu pengerjaan${pw?'':' (dalam batas 2 menit)'}</span><b>-${pw}</b></div><div class="tot"><span>Skor akhir</span><span>${sk}</span></div></div></div>
  <h2 class="jd">Pembahasan</h2>${ujung}
  <h2 class="jd">Catatan sistem</h2><div class="hcard">${r.catatan.length?r.catatan.map(c=>`<p style="margin:.15rem 0">&bull; ${c}</p>`).join(''):'<p style="margin:0">Tidak ada catatan. Semua langkah sudah sesuai standar.</p>'}</div>
  <p style="text-align:center;font-size:.78rem;margin:.8rem 0">Hasil ujianmu sudah tersimpan dan bisa dilihat guru.</p>${btn('Coba lagi','location.reload()')}`;
 $('sim').style.transition='opacity .4s';$('sim').style.opacity=0;
 setTimeout(()=>{$('sim').style.display='none';$('hasil').style.display='block';window.scrollTo({top:0,behavior:'smooth'});
  let n=0;const iv=setInterval(()=>{n=Math.min(sk,n+2);$('sn').textContent=n;$('sr').style.setProperty('--s',n);if(n>=sk)clearInterval(iv)},20);
  if(r.berhasil){bip(523,.15);setTimeout(()=>bip(659,.15),150);setTimeout(()=>bip(784,.35),300);
   document.body.insertAdjacentHTML('beforeend',`<div class="conf cf">${Array.from({length:36},(_,i)=>`<i style="left:${Math.random()*100}%;background:${['#7dd3fc','#34d399','#fde047','#fb7185'][i%4]};animation-delay:${Math.random()*.8}s"></i>`).join('')}</div>`);
   setTimeout(()=>document.querySelectorAll('.cf').forEach(x=>x.remove()),4500)}},450)}
tampil();
</script>
@endpush