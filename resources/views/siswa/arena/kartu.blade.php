@extends('layouts.app')
@section('title', $info['nama'] . ' - Arena Game')
@section('page-title', 'Arena Game')

@php
    $cfg = [
        'csrf'       => csrf_token(),
        'nama'       => $info['nama'],
        'urlMulai'   => route('siswa.arena.mulai', 'port'),
        'urlSelesai' => route('siswa.arena.selesai', 'port'),
        'levels'     => $levelInfo,
        'sudah'      => $lulusLevel,
        'skor'       => $skorTerbaik,
        'maks'       => $info['level'],
        'xp'         => $info['xp'],
        'bonus'      => \App\Services\ArenaGame::XP_SEMPURNA,
        'batasBonus' => $info['sempurna'],
    ];
@endphp

@section('content')
<style>
/* Layar penuh: game menutupi seluruh jendela browser (sidebar dan header aplikasi disembunyikan) */
html.kq-penuh,html.kq-penuh body{overflow:hidden!important}
.kq-wrap{position:fixed;inset:0;z-index:9990}
@@property --h{syntax:'<number>';inherits:true;initial-value:200}
/* Warna seluruh halaman diturunkan dari satu angka --h (hue). Tiap zona dan tiap level punya --h sendiri (diatur di JS). */
.kq-stage{--h:200;position:absolute;inset:0;overflow:hidden;color:#fff;
  font-family:system-ui,-apple-system,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif;
  background:
    radial-gradient(ellipse 90% 60% at 50% 108%,hsl(var(--h) 100% 55% / .3),transparent 70%),
    radial-gradient(1100px 650px at 12% -8%,hsl(var(--h) 90% 28% / .95),transparent 62%),
    radial-gradient(900px 650px at 100% 100%,hsl(calc(var(--h) - 50) 85% 26% / .9),transparent 58%),
    linear-gradient(180deg,hsl(calc(var(--h) + 8) 60% 7%),hsl(calc(var(--h) + 28) 65% 4%));
  transition:--h .9s ease}
.kq-stage::after{content:"";position:absolute;inset:0;pointer-events:none;z-index:1;background:radial-gradient(ellipse at 50% 42%,transparent 45%,rgba(0,0,0,.5) 100%)}
.kq-stage [hidden]{display:none!important}
.kq-stage button{font-family:inherit}
.kq-fx{position:absolute;inset:0;overflow:hidden;pointer-events:none;z-index:0}
#kq-net{position:absolute;inset:0;width:100%;height:100%}
.kq-blob{position:absolute;border-radius:50%;filter:blur(30px);animation:kq-ambang 16s ease-in-out infinite alternate}
.kq-blob.b1{width:420px;height:420px;left:-120px;top:-100px;background:radial-gradient(circle,hsl(var(--h) 100% 60% / .38),transparent 68%)}
.kq-blob.b2{width:460px;height:460px;right:-140px;bottom:10%;background:radial-gradient(circle,hsl(calc(var(--h) - 45) 100% 62% / .34),transparent 68%);animation-delay:-6s}
.kq-blob.b3{width:300px;height:300px;right:22%;top:-90px;background:radial-gradient(circle,hsl(calc(var(--h) + 40) 100% 65% / .26),transparent 68%);animation-delay:-10s}
/* lantai grid neon yang bergerak maju */
.kq-lantai{position:absolute;left:-50%;right:-50%;bottom:-6%;height:50%;transform:perspective(520px) rotateX(62deg);transform-origin:50% 100%;
  background-image:linear-gradient(hsl(var(--h) 100% 62% / .55) 1.5px,transparent 1.5px),linear-gradient(90deg,hsl(var(--h) 100% 62% / .55) 1.5px,transparent 1.5px);
  background-size:56px 56px;animation:kq-lantai 3.4s linear infinite;
  -webkit-mask-image:linear-gradient(to top,#000 8%,transparent 88%);mask-image:linear-gradient(to top,#000 8%,transparent 88%)}

/* Bilah atas */
.kq-top{position:absolute;top:12px;left:16px;right:16px;z-index:60;display:flex;align-items:center;justify-content:space-between;pointer-events:none}
.kq-top>*{pointer-events:auto}
.kq-exit{display:inline-flex;align-items:center;padding:12px 20px;border-radius:999px;background:rgba(20,5,50,.45);color:#fff;font-weight:800;font-size:14px;letter-spacing:.08em;text-decoration:none;box-shadow:0 3px 0 rgba(0,0,0,.25);transition:background .15s}
.kq-exit:hover{background:rgba(20,5,50,.68)}
.kq-tools{display:flex;gap:8px}
.kq-tool{display:flex;align-items:center;justify-content:center;width:48px;height:48px;border:0;border-radius:50%;cursor:pointer;font-size:22px;color:#fff;background:rgba(20,5,50,.42);box-shadow:0 3px 0 rgba(0,0,0,.25);position:relative;transition:transform .1s,background .15s}
.kq-tool .ic{width:23px;height:23px}
.kq-tool:hover{background:rgba(20,5,50,.62)}.kq-tool:active{transform:translateY(2px)}
.kq-tool.off{opacity:.65}.kq-tool.off::after{content:"";position:absolute;width:26px;height:3px;border-radius:2px;background:#fda4af;transform:rotate(-45deg)}
.kq-scroll{position:absolute;inset:0;z-index:1;overflow:auto;padding:76px 28px 28px;-webkit-overflow-scrolling:touch}

/* nama lagu yang sedang diputar, muncul sebentar */
.kq-lagu{position:absolute;top:70px;right:16px;z-index:60;display:flex;align-items:center;gap:8px;padding:8px 16px;border-radius:999px;font-size:14px;font-weight:800;background:rgba(10,14,30,.75);border:1px solid hsl(var(--h) 100% 68% / .6);box-shadow:0 0 18px hsl(var(--h) 100% 60% / .35);animation:kq-lagu .45s both}
.kq-lagu .ic{width:17px;height:17px}.kq-lagu .ic .a{fill:hsl(var(--h) 100% 72%)}
@@keyframes kq-lagu{from{opacity:0;transform:translateY(-8px)}to{opacity:1;transform:none}}
/* Logo */
.kq-logo{display:inline-flex;flex-direction:column;align-items:center;gap:8px;user-select:none}
.kq-logo-top{display:flex;align-items:center;gap:12px;font-weight:900;font-size:66px;line-height:.95;letter-spacing:.04em}
.kq-logo-top span{background:linear-gradient(90deg,#67e8f9,#a78bfa 55%,#f0abfc);-webkit-background-clip:text;background-clip:text;color:transparent;-webkit-text-fill-color:transparent;filter:drop-shadow(0 0 16px rgba(125,211,252,.5)) drop-shadow(0 3px 0 rgba(0,0,0,.45))}
.kq-logo svg{width:72px;height:72px;flex:none;filter:drop-shadow(0 0 14px rgba(103,232,249,.6))}
.kq-pill{display:inline-block;padding:4px 20px 5px;border-radius:999px;background:rgba(255,255,255,.07);color:#fff;font-weight:900;font-size:19px;letter-spacing:.34em;text-indent:.34em;border:2px solid hsl(var(--h) 100% 68%);box-shadow:0 0 20px hsl(var(--h) 100% 60% / .55),inset 0 0 14px hsl(var(--h) 100% 60% / .25);text-shadow:0 0 10px hsl(var(--h) 100% 70%)}
.kq-logo.kecil .kq-logo-top{font-size:30px}.kq-logo.kecil svg{width:36px;height:36px}.kq-logo.kecil .kq-pill{font-size:12px;padding:2px 12px 3px}

/* Panel kaca */
.kq-glass{background:linear-gradient(180deg,rgba(255,255,255,.1),rgba(255,255,255,.035));border:1px solid rgba(255,255,255,.15);border-radius:22px;backdrop-filter:blur(8px);-webkit-backdrop-filter:blur(8px);box-shadow:0 12px 32px rgba(0,0,0,.4),inset 0 1px 0 rgba(255,255,255,.14)}
.kq-chip{display:inline-block;font-size:11px;font-weight:800;border-radius:999px;padding:3px 11px;background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.2);color:#e2e8f0}
.kq-chip.tema{background:hsl(var(--h) 95% 62%);border-color:transparent;color:#06121f}
/* Ikon SVG: garis putih + satu warna aksen mengikuti tema level */
.ic{display:block;width:1em;height:1em;overflow:visible}
.ic .l{fill:none;stroke:#fff;stroke-width:2.6;stroke-linecap:round;stroke-linejoin:round}
.ic .f{fill:rgba(255,255,255,.14);stroke:#fff;stroke-width:2.6;stroke-linecap:round;stroke-linejoin:round}
.ic .a{fill:hsl(var(--h) 100% 72%)}
.kq-chip .ic{display:inline-block;width:1.25em;height:1.25em;vertical-align:-.3em;margin-right:5px}

/* Menu / peta */
.kq-menu{display:flex;flex-direction:column;align-items:center;gap:16px;text-align:center;max-width:1600px;margin:0 auto;justify-content:center;min-height:calc(100vh - 100px);min-height:calc(100dvh - 100px)}
.kq-sub{max-width:720px;font-size:17px;line-height:1.55;color:rgba(255,255,255,.95);text-shadow:0 1px 2px rgba(0,0,0,.4)}
.kq-prog{width:100%;max-width:640px}
.kq-prog-t{display:flex;justify-content:space-between;font-size:15px;font-weight:800;margin-bottom:5px;text-shadow:0 1px 2px rgba(0,0,0,.4)}
.kq-prog-b{height:12px;border-radius:99px;background:rgba(20,5,50,.45);overflow:hidden}
.kq-prog-b i{display:block;height:100%;border-radius:99px;background:linear-gradient(90deg,#fde047,#fb923c,#f43f5e);transition:width .6s}
.kq-zonas{display:flex;flex-wrap:wrap;justify-content:center;gap:14px;width:100%}
.kq-zona{box-sizing:border-box;flex:var(--n) 1 max(200px,calc(var(--n) * 120px + 28px));padding:16px 12px 10px}
.kq-zona.satu{flex:0 1 230px}
.kq-zona-h{display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:2px 8px;margin-bottom:10px}
.kq-zona-h b{font-size:14px;font-weight:900;letter-spacing:.12em}
.kq-zona-h span{font-size:14px;font-weight:800;color:rgba(255,255,255,.8)}
.kq-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(120px,1fr));gap:4px;align-items:start}
.kq-nd{display:flex;flex-direction:column;align-items:center;gap:4px;padding:8px 4px;border:0;border-radius:18px;background:none;color:#fff;cursor:pointer;transition:background .15s}
.kq-nd:hover{background:rgba(255,255,255,.1)}
.kq-nd.sel{background:rgba(255,255,255,.18)}
.kq-bulat{position:relative;display:flex;align-items:center;justify-content:center;width:80px;height:80px;border-radius:50%;font-size:44px;
  background:radial-gradient(circle at 30% 22%,rgba(255,255,255,.25),rgba(255,255,255,.03) 62%),hsl(var(--h) 55% 13%);
  border:2px solid hsl(var(--h) 100% 68% / .8);box-shadow:0 0 18px hsl(var(--h) 100% 60% / .38),inset 0 0 14px hsl(var(--h) 100% 60% / .22);transition:transform .12s,box-shadow .2s}
.kq-nd:hover .kq-bulat{transform:translateY(-2px) scale(1.06)}
.kq-bulat{margin-bottom:7px}
.kq-nd.sel .kq-bulat{outline:3px solid #fff;outline-offset:3px}
.kq-nd.done .kq-bulat{border-color:#4ade80;box-shadow:0 0 18px rgba(74,222,128,.45),inset 0 0 14px rgba(74,222,128,.22)}
.kq-nd.done .ic .a{fill:#86efac}
.kq-nd.now .kq-bulat{border-color:#fde047;animation:kq-denyut 1.6s infinite}
.kq-nd.now .ic .a{fill:#fde047}
.kq-nd.lock .kq-bulat{background:hsl(var(--h) 20% 12%);border-color:rgba(255,255,255,.16);box-shadow:none}
.kq-nd.lock .ic{opacity:.55}.kq-nd.lock .ic .a{fill:rgba(255,255,255,.55)}
.kq-cek{position:absolute;top:-6px;right:-6px;width:28px;height:28px;border-radius:50%;background:#4ade80;color:#052e16;font-style:normal;font-weight:900;font-size:17px;display:flex;align-items:center;justify-content:center;box-shadow:0 0 10px rgba(74,222,128,.7)}
.kq-nd b{font-size:18px;font-weight:900}
/* keterangan level, ditulis langsung di bawah lingkarannya */
.kq-jd{font-size:14.5px;font-weight:800;line-height:1.25;margin-top:5px;max-width:100%;display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden}
.kq-nd.lock .kq-jd{opacity:.62}
.kq-bin{font-size:17px;letter-spacing:-1px;color:#fde047;line-height:1}
.kq-bin em{font-style:normal;color:rgba(255,255,255,.28)}
.kq-zona-h b{display:flex;align-items:center;gap:8px;white-space:nowrap}
.kq-zdot{width:12px;height:12px;border-radius:50%;background:hsl(var(--zh) 100% 66%);box-shadow:0 0 10px hsl(var(--zh) 100% 60%)}
.kq-kunci .ic{display:inline-block;width:1.15em;height:1.15em;vertical-align:-.22em}
.kq-chips{display:flex;flex-wrap:wrap;gap:6px;margin-top:8px}
/* tombol mulai menempel di bawah layar supaya selalu terjangkau walau daftar level panjang */
.kq-mulai{position:sticky;bottom:0;z-index:6;align-self:stretch;display:flex;flex-direction:column;align-items:center;gap:6px;padding:30px 0 12px;margin-top:-10px;background:radial-gradient(ellipse 55% 100% at 50% 100%,hsl(var(--h) 60% 5% / .94) 45%,transparent 78%)}
.kq-mulai .kq-btn{font-size:24px;padding:18px 54px}
.kq-kunci{margin:0!important;font-size:15px;color:#fde68a!important;font-weight:800;background:rgba(0,0,0,.6);padding:4px 12px;border-radius:99px}
.kq-info{max-width:760px;font-size:14.5px;line-height:1.5;color:rgba(255,255,255,.88);text-shadow:0 1px 2px rgba(0,0,0,.4)}

/* Tombol */
.kq-btn{display:inline-flex;align-items:center;justify-content:center;gap:10px;padding:15px 40px;border:0;border-radius:999px;cursor:pointer;font-weight:900;font-size:19px;letter-spacing:.08em;
  background:linear-gradient(135deg,hsl(var(--h) 100% 60%),hsl(calc(var(--h) - 55) 95% 62%));color:#04111d;box-shadow:0 6px 0 hsl(var(--h) 75% 26%),0 0 30px hsl(var(--h) 100% 58% / .5);transition:transform .08s,box-shadow .08s,filter .15s}
.kq-btn:hover{filter:brightness(1.1)}
.kq-btn:active{transform:translateY(4px);box-shadow:0 2px 0 hsl(var(--h) 75% 26%),0 0 20px hsl(var(--h) 100% 58% / .4)}
.kq-btn .ic{display:inline-block;width:1.15em;height:1.15em}
.kq-btn .ic .l,.kq-btn .ic .f{stroke:#04111d}.kq-btn .ic .a{fill:#04111d}
.kq-btn.kuning{background:linear-gradient(#fde047,#f59e0b);color:#3b0764;box-shadow:0 6px 0 #b45309,0 0 26px rgba(253,224,71,.4)}
.kq-btn.kuning:active{box-shadow:0 2px 0 #b45309}
.kq-btn.polos{background:rgba(255,255,255,.1);color:#fff;border:1px solid rgba(255,255,255,.22);box-shadow:0 5px 0 rgba(0,0,0,.35);font-size:15px;padding:12px 26px}
.kq-btn.polos:active{box-shadow:0 1px 0 rgba(0,0,0,.35)}
.kq-btn.polos .ic .l,.kq-btn.polos .ic .f{stroke:#fff}.kq-btn.polos .ic .a{fill:#fff}
.kq-btn.kecil{white-space:nowrap;font-size:12px;padding:8px 16px;letter-spacing:.06em;box-shadow:0 3px 0 rgba(0,0,0,.35)}
.kq-btn:disabled{filter:none;opacity:1;background:#2b3042;color:#a8b0c2;cursor:not-allowed;transform:none;box-shadow:0 5px 0 rgba(0,0,0,.5)}
.kq-btn:disabled .ic .l,.kq-btn:disabled .ic .f{stroke:#a8b0c2}.kq-btn:disabled .ic .a{fill:#a8b0c2}

/* Permainan */
.kq-game{position:relative;display:flex;flex-direction:column;align-items:center;gap:12px;max-width:1040px;margin:0 auto}
.kq-gtop{display:flex;align-items:center;justify-content:space-between;gap:12px;width:100%}
.kq-lvl{display:inline-block;padding:4px 14px;border-radius:999px;background:#fde047;color:#3b0764;font-weight:900;font-size:12px;letter-spacing:.06em;box-shadow:0 2px 0 rgba(0,0,0,.25)}
.kq-hud{display:grid;grid-template-columns:repeat(4,1fr);gap:10px;width:100%;max-width:760px}
.kq-st{padding:8px 6px;text-align:center}
.kq-st small{display:block;font-size:10px;font-weight:800;letter-spacing:.12em;color:rgba(255,255,255,.75)}
.kq-st b{font-size:20px;font-weight:900}
.kq-st b.merah{color:#fda4af}.kq-st b.api{color:#fdba74}
.kq-seg{display:flex;gap:3px;margin-top:3px}
.kq-seg i{flex:1;height:5px;border-radius:9px;background:rgba(255,255,255,.2);transition:background .2s}
.kq-seg i.isi{background:linear-gradient(90deg,#fb923c,#f43f5e)}
.kq-bar{width:100%;max-width:760px;height:8px;border-radius:99px;background:rgba(20,5,50,.45);overflow:hidden}
.kq-bar i{display:block;height:100%;width:0;border-radius:99px;background:linear-gradient(90deg,#fde047,#fb923c);transition:width .5s}
.kq-intip{width:100%;max-width:760px;padding:10px 14px;border-radius:16px;background:rgba(253,224,71,.2);border:1px solid rgba(253,224,71,.55);font-size:14px}
.kq-intip .in{display:flex;align-items:center;justify-content:space-between;gap:12px}
.kq-intip .garis{height:4px;border-radius:9px;background:rgba(255,255,255,.2);margin-top:8px;overflow:hidden}
.kq-intip .garis i{display:block;height:100%;background:#fde047}
.kq-board{--c:5;--rasio:3;display:flex;flex-wrap:wrap;justify-content:center;gap:12px;width:min(100%,1000px,max(320px,calc((100vh - 330px) * var(--rasio))));width:min(100%,1000px,max(320px,calc((100dvh - 330px) * var(--rasio))))}
.kq-k{width:calc((100% - (var(--c) - 1) * 12px) / var(--c));aspect-ratio:1.2/1;perspective:900px;padding:0;background:none;border:0;cursor:pointer;-webkit-tap-highlight-color:transparent}
.kq-k .dlm{position:relative;width:100%;height:100%;transform-style:preserve-3d;transition:transform .45s cubic-bezier(.3,.7,.3,1.15)}
.kq-k.buka .dlm{transform:rotateY(180deg)}
.kq-k .mk{position:absolute;inset:0;backface-visibility:hidden;-webkit-backface-visibility:hidden;border-radius:18px;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:6px;text-align:center;font-weight:800}
/* punggung kartu: kaca gelap bergaris grid dengan ikon materi level dan tepi neon */
.kq-k .bl{background:linear-gradient(rgba(255,255,255,.06) 1px,transparent 1px) 0 0/14px 14px,linear-gradient(90deg,rgba(255,255,255,.06) 1px,transparent 1px) 0 0/14px 14px,
  radial-gradient(circle at 30% 20%,hsl(var(--h) 90% 46% / .55),transparent 60%),linear-gradient(145deg,hsl(var(--h) 55% 18%),hsl(calc(var(--h) - 60) 60% 12%));
  border:2px solid hsl(var(--h) 100% 68% / .85);box-shadow:0 7px 0 rgba(0,0,0,.4),0 0 22px hsl(var(--h) 100% 58% / .38),inset 0 0 22px hsl(var(--h) 100% 60% / .25);font-size:clamp(30px,4vw,46px);transition:filter .2s,transform .2s}
.kq-k .bl .ic{opacity:.95;filter:drop-shadow(0 0 8px hsl(var(--h) 100% 65% / .8))}
.kq-k .dp.j .tp{display:block;font-size:clamp(28px,3.2vw,40px);line-height:1}
.kq-k .dp.j .ic .a{fill:#fb7185}
.kq-k:not(.buka):hover .bl{filter:brightness(1.15);transform:translateY(-3px)}
.kq-k .dp{transform:rotateY(180deg);background:#fff;color:#1e1b4b;border:3px solid #e879f9;box-shadow:0 7px 0 rgba(0,0,0,.25),0 0 22px rgba(232,121,249,.5);font-size:clamp(13px,1.5vw,19px);line-height:1.2}
.kq-k .dp.a{border-color:#38bdf8;box-shadow:0 7px 0 rgba(0,0,0,.25),0 0 22px rgba(56,189,248,.5)}
.kq-k .dp.p{font-size:clamp(10.5px,1.1vw,14px);line-height:1.25}
.kq-k .lb{font-size:9px;letter-spacing:.12em;text-transform:uppercase;padding:1px 8px;border-radius:99px;margin-bottom:4px;background:#fae8ff;color:#a21caf}
.kq-k .dp.a .lb{background:#e0f2fe;color:#0369a1}
.kq-k.cocok .dp{background:#ecfdf5;color:#065f46;border-color:#34d399;box-shadow:0 7px 0 rgba(0,0,0,.25),0 0 26px rgba(52,211,153,.75)}
.kq-k.cocok .dp .lb{background:#d1fae5;color:#047857}
.kq-k .dp.j{background:linear-gradient(160deg,#3b0a1a,#1f0a12);color:#fecdd3;border-color:#f43f5e;box-shadow:0 7px 0 rgba(0,0,0,.3),0 0 24px rgba(244,63,94,.65)}
.kq-k .dp.j .lb{background:#fb7185;color:#4c0519}
.kq-k.salah .dp{background:#fff1f2;color:#9f1239;border-color:#fb7185;box-shadow:0 7px 0 rgba(0,0,0,.25),0 0 24px rgba(251,113,133,.75)}
.kq-k.salah .dp.j{background:linear-gradient(160deg,#3b0a1a,#1f0a12);color:#fecdd3}
.kq-k.masuk{animation:kq-masuk .45s both}
.kq-k.cocok{animation:kq-pop .45s}
.kq-k.salah{animation:kq-goyang .4s}
.kq-fakta{width:100%;max-width:760px;min-height:58px;padding:12px 16px;font-size:14px;line-height:1.45;text-align:left;color:rgba(255,255,255,.95)}
.kq-fakta b.ok{color:#86efac}.kq-fakta .err{color:#fecdd3}

/* Lapisan pembuka / level clear, hasil */
.kq-lapis{position:absolute;inset:0;z-index:80;display:flex;align-items:center;justify-content:center;text-align:center;padding:20px;background:rgba(20,5,50,.8);backdrop-filter:blur(5px);-webkit-backdrop-filter:blur(5px)}
.kq-pop{animation:kq-popbesar .5s cubic-bezier(.3,1.6,.5,1) both}
.kq-lapis .ik{font-size:84px;line-height:1.1;margin:8px 0;display:flex;justify-content:center;filter:drop-shadow(0 0 18px hsl(var(--h) 100% 60% / .7))}
.kq-lapis .tt{font-size:30px;font-weight:900;letter-spacing:.02em}
.kq-lapis .st{font-size:11px;font-weight:900;letter-spacing:.3em;color:#fde047}
.kq-lapis .sub{font-size:13px;color:rgba(255,255,255,.75);margin-top:6px}
.kq-hasil{display:flex;flex-direction:column;align-items:center;justify-content:center;min-height:calc(100vh - 100px);min-height:calc(100dvh - 100px)}
.kq-hcard{position:relative;width:100%;max-width:580px;padding:22px 24px;text-align:center;overflow:hidden}
.kq-hcard h2{margin:4px 0 0;font-size:32px;font-weight:900}
.kq-hbin{font-size:50px;margin-top:6px}
.kq-hbin span{display:inline-block;opacity:0;animation:kq-popbesar .5s forwards}
.kq-hbin span.mati{filter:grayscale(1);opacity:.3!important}
.kq-skor{font-size:66px;font-weight:900;line-height:1.05}
.kq-tiles{display:grid;gap:8px;margin-top:14px}
.kq-tile{padding:8px 4px;border-radius:14px;background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.18)}
.kq-tile small{display:block;font-size:10px;font-weight:800;letter-spacing:.1em;color:rgba(255,255,255,.7)}
.kq-tile b{font-size:19px;font-weight:900}
.kq-ban{margin-top:10px;padding:9px 12px;border-radius:14px;font-size:13px;font-weight:800;background:rgba(255,255,255,.14);border:1px solid rgba(255,255,255,.22)}
.kq-ban.hijau{background:rgba(34,197,94,.3);border-color:rgba(134,239,172,.5)}
.kq-ban.kuning{background:rgba(253,224,71,.25);border-color:rgba(253,224,71,.5)}
.kq-ban.merah{background:rgba(244,63,94,.3);border-color:rgba(253,164,175,.5)}
.kq-ban.ungu{background:rgba(139,92,246,.35);border-color:rgba(196,181,253,.5)}
.kq-catatan{margin-top:12px;text-align:left;border-radius:14px;border:1px solid rgba(255,255,255,.2);padding:10px 12px;font-size:13px}
.kq-catatan summary{cursor:pointer;font-size:11px;font-weight:900;letter-spacing:.1em}
.kq-catatan li{list-style:none;margin-top:8px;padding:8px 10px;border-radius:12px;background:rgba(255,255,255,.1)}
.kq-catatan li small{display:block;color:rgba(255,255,255,.75);margin-top:2px}
.kq-catatan ul{margin:0;padding:0}
.kq-aksi{display:flex;flex-direction:column;align-items:center;gap:12px;margin-top:18px}
.kq-aksi .baris{display:flex;flex-wrap:wrap;justify-content:center;gap:12px}

/* Efek */
.kq-pecah{position:absolute;z-index:15;pointer-events:none;animation:kq-pecah .8s ease-out forwards}
.kq-melayang{position:absolute;z-index:16;pointer-events:none;font-weight:900;white-space:nowrap;animation:kq-melayang 1s ease-out forwards;text-shadow:0 2px 0 rgba(0,0,0,.4)}
.kq-jatuh{position:absolute;top:-24px;z-index:30;pointer-events:none;animation:kq-jatuh linear forwards}
@@keyframes kq-bg{0%,100%{background-position:0 50%}50%{background-position:100% 50%}}
@@keyframes kq-lantai{to{background-position:0 56px}}
@@keyframes kq-ambang{from{transform:translate(0,0) scale(1)}to{transform:translate(40px,30px) scale(1.15)}}
@@keyframes kq-denyut{0%,100%{box-shadow:0 0 14px rgba(253,224,71,.5),0 0 0 0 rgba(253,224,71,.7)}50%{box-shadow:0 0 22px rgba(253,224,71,.7),0 0 0 12px rgba(253,224,71,0)}}
@@keyframes kq-masuk{from{opacity:0;transform:translateY(-24px) scale(.8)}to{opacity:1;transform:none}}
@@keyframes kq-pop{50%{transform:scale(1.09)}}
@@keyframes kq-goyang{0%,100%{transform:translateX(0)}25%{transform:translateX(-7px)}75%{transform:translateX(7px)}}
@@keyframes kq-popbesar{from{opacity:0;transform:scale(.4)}to{opacity:1;transform:scale(1)}}
@@keyframes kq-pecah{from{opacity:1;transform:translate(-50%,-50%)}to{opacity:0;transform:translate(calc(-50% + var(--dx)),calc(-50% + var(--dy))) scale(.4)}}
@@keyframes kq-melayang{from{opacity:1;transform:translate(-50%,0) scale(.8)}to{opacity:0;transform:translate(-50%,-60px) scale(1.4)}}
@@keyframes kq-jatuh{to{transform:translateY(1100px) rotate(540deg)}}
@@media (max-height:760px) and (min-width:701px){
  .kq-scroll{padding-top:64px;padding-bottom:14px}
  .kq-menu{gap:12px;min-height:0}
  .kq-logo-top{font-size:52px}.kq-logo svg{width:58px;height:58px}.kq-pill{font-size:15px;padding:3px 18px 4px}
  .kq-sub{font-size:15px;line-height:1.45}
  .kq-game{gap:8px}.kq-st{padding:5px 6px}.kq-st b{font-size:17px}.kq-intip{padding:7px 12px}
  .kq-board{width:min(100%,1000px,max(320px,calc((100vh - 290px) * var(--rasio))));width:min(100%,1000px,max(320px,calc((100dvh - 290px) * var(--rasio))))}
}
@@media (max-width:700px){
  .kq-scroll{padding:62px 12px 20px}
  .kq-logo-top{font-size:44px}.kq-logo svg{width:50px;height:50px}.kq-pill{font-size:14px}
  .kq-sub{font-size:15.5px}.kq-grid{grid-template-columns:repeat(auto-fill,minmax(100px,1fr))}
  .kq-bulat{width:72px;height:72px;font-size:40px}.kq-jd{font-size:13.5px}.kq-zona.satu{flex:1 1 100%}
  .kq-mulai .kq-btn{font-size:19px;padding:15px 34px}
  .kq-hud{gap:6px}.kq-st b{font-size:16px}
  .kq-board{--c:3!important;--rasio:9!important;gap:8px}
  .kq-k{width:calc((100% - 16px) / 3);aspect-ratio:1/1.05}
  .kq-btn{font-size:16px;padding:12px 28px}
  .kq-skor{font-size:54px}
}
@@media (prefers-reduced-motion:reduce){.kq-stage,.kq-lantai,.kq-blob,.kq-nd.now .kq-bulat,.kq-pop,.kq-k.masuk,.kq-k.cocok,.kq-k.salah{animation:none!important}.kq-k .dlm{transition:none}.kq-hbin span{opacity:1;animation:none}}
</style>

<div class="kq-wrap">
  <div id="kq-stage" class="kq-stage" data-zona="X" style="--h:196">
    <div class="kq-fx" id="kq-fx" aria-hidden="true"><b class="kq-blob b1"></b><b class="kq-blob b2"></b><b class="kq-blob b3"></b><i class="kq-lantai"></i><canvas id="kq-net"></canvas></div>
    <div class="kq-top">
      <a class="kq-exit" id="kq-exit" href="{{ route('siswa.arena.index') }}">&larr; ARENA GAME</a>
      <div class="kq-tools">
        <button type="button" id="kq-t-layar" class="kq-tool" data-aksi="layar" title="Layar penuh" aria-label="Layar penuh" aria-pressed="false" hidden>⛶</button>
        <button type="button" id="kq-t-musik" class="kq-tool" data-aksi="musik" title="Musik latar" aria-label="Musik latar" aria-pressed="true">🎵</button>
        <button type="button" id="kq-t-suara" class="kq-tool" data-aksi="suara" title="Efek suara" aria-label="Efek suara" aria-pressed="true">🔊</button>
      </div>
    </div>
    <div class="kq-lagu" id="kq-lagu" hidden></div>
    <div class="kq-scroll" id="kq-scroll">
      <div id="kq-menu" class="kq-menu"></div>
      <div id="kq-game" class="kq-game" hidden></div>
      <div id="kq-hasil" class="kq-hasil" hidden></div>
    </div>
    <div id="kq-lapis" class="kq-lapis" hidden></div>
  </div>
</div>
@include('partials.keluar-game')
@endsection

@push('scripts')
<script>
(() => {
  'use strict';
  const CFG = @json($cfg);
  const $ = id => document.getElementById(id);
  const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'}[c]));
  const LV = CFG.levels, MAKS = CFG.maks;
  const S = {level: 1, sudah: (CFG.sudah || []).map(Number), skor: Object.assign({}, CFG.skor || {}), mode: 'menu', sibuk: false, kirimSedang: false};
  const info = n => LV.find(l => l.level === n) || LV[0];
  const terbuka = n => n === 1 || S.sudah.includes(n - 1);
  // Skor selalu 0 kalau level belum selesai, jadi skor > 0 = selesai = minimal 1 bintang
  const bintang = s => s >= 90 ? 3 : s >= 80 ? 2 : s > 0 ? 1 : 0;
  const fmtWaktu = ms => { const s = Math.floor(ms / 1000); return Math.floor(s / 60) + ':' + String(s % 60).padStart(2, '0'); };
  const bintangHtml = n => `${'★'.repeat(n)}<em>${'★'.repeat(3 - n)}</em>`;
  // Ikon SVG satu gaya (garis putih + satu titik warna aksen), satu per materi level. Kelas .l garis, .f isi, .a aksen.
  const ICON = {
    1: '<circle class="f" cx="24" cy="24" r="16"/><ellipse class="l" cx="24" cy="24" rx="7" ry="16"/><path class="l" d="M8 24h32M10.5 15h27M10.5 33h27"/><circle class="a" cx="39" cy="9" r="3.6"/>',
    2: '<path class="l" d="M24 24L10 10M24 24L38 10M24 24L10 38M24 24L38 38"/><circle class="f" cx="24" cy="24" r="6.5"/><circle class="a" cx="10" cy="10" r="4.2"/><circle class="a" cx="38" cy="10" r="4.2"/><circle class="a" cx="10" cy="38" r="4.2"/><circle class="a" cx="38" cy="38" r="4.2"/>',
    3: '<rect class="f" x="5" y="25" width="38" height="15" rx="5"/><path class="l" d="M13 25V14M35 25V14"/><circle class="a" cx="13" cy="12" r="2.8"/><circle class="a" cx="35" cy="12" r="2.8"/><circle class="a" cx="14" cy="32.5" r="2"/><circle class="a" cx="21" cy="32.5" r="2"/><path class="l" d="M28 32.5h9"/>',
    4: '<path class="f" d="M24 6l17 8-17 8-17-8z"/><path class="l" d="M7 23l17 8 17-8"/><path class="l" d="M7 32l17 8 17-8"/><circle class="a" cx="24" cy="14" r="3"/>',
    5: '<rect class="f" x="5" y="10" width="38" height="28" rx="6"/><path class="l" d="M14 19v10M22 29V19h5a3.5 3.5 0 010 7h-5"/><circle class="a" cx="35" cy="30" r="2.2"/>',
    6: '<rect class="f" x="12" y="12" width="24" height="24" rx="5"/><rect class="a" x="19" y="19" width="10" height="10" rx="2"/><path class="l" d="M18 6v6M24 6v6M30 6v6M18 36v6M24 36v6M30 36v6M6 18h6M6 24h6M6 30h6M36 18h6M36 24h6M36 30h6"/>',
    7: '<rect class="f" x="6" y="8" width="36" height="32" rx="5"/><path class="l" d="M24 8v32M24 24h18"/><rect class="a" x="27.5" y="27.5" width="11" height="9" rx="2"/>',
    8: '<path class="l" d="M13 37h9a6 6 0 006-6V19a6 6 0 016-6h3"/><path class="l" d="M35 7l6 6-6 6"/><circle class="f" cx="9" cy="37" r="5"/><circle class="a" cx="9" cy="37" r="2"/>',
    9: '<rect class="f" x="8" y="8" width="32" height="14" rx="4"/><rect class="f" x="8" y="26" width="32" height="14" rx="4"/><circle class="a" cx="15" cy="15" r="2.3"/><circle class="a" cx="15" cy="33" r="2.3"/><path class="l" d="M23 15h11M23 33h11"/>',
    10: '<path class="f" d="M24 5l15 5.5V22c0 10-6.5 17-15 21C15.5 39 9 32 9 22V10.5z"/><circle class="a" cx="24" cy="21" r="4.2"/><path class="l" d="M24 25.5V32"/>',
    11: '<path class="l" d="M10 27v-4a14 14 0 0128 0v4"/><rect class="f" x="6" y="26" width="8" height="12" rx="4"/><rect class="f" x="34" y="26" width="8" height="12" rx="4"/><path class="l" d="M38 38c0 4-4 6-9 6h-3"/><circle class="a" cx="24" cy="44" r="2.6"/>',
    layar: '<path class="l" d="M6 18V6h12M30 6h12v12M42 30v12H30M18 42H6V30"/>',
    suara: '<path class="f" d="M5 18h8l11-9v30l-11-9H5z"/><path class="l" d="M32 17c3 4 3 10 0 14M37 12c6 7 6 17 0 24"/>',
    musik: '<path class="l" d="M18 36V10l22-5v26"/><circle class="f" cx="12" cy="37" r="6"/><circle class="f" cx="34" cy="32" r="6"/>',
    kunci: '<rect class="f" x="11" y="21" width="26" height="19" rx="5"/><path class="l" d="M16 21v-5a8 8 0 0116 0v5"/><circle class="a" cx="24" cy="30" r="2.6"/>',
    Virus: '<circle class="f" cx="24" cy="24" r="9"/><path class="l" d="M24 15V7M24 33v8M15 24H7M33 24h8M17.6 17.6L12 12M36 36l-5.6-5.6M30.4 17.6L36 12M17.6 30.4L12 36"/><circle class="a" cx="24" cy="6" r="2.6"/><circle class="a" cx="24" cy="42" r="2.6"/><circle class="a" cx="6" cy="24" r="2.6"/><circle class="a" cx="42" cy="24" r="2.6"/><circle class="a" cx="21" cy="22" r="1.8"/><circle class="a" cx="27.5" cy="26" r="1.8"/>',
    Bug: '<ellipse class="f" cx="24" cy="29" rx="10" ry="12"/><circle class="f" cx="24" cy="14" r="5"/><path class="l" d="M14 25H6M14 33H8M34 25h8M34 33h6M20 10l-4-4M28 10l4-4M24 19v22"/><circle class="a" cx="20" cy="27" r="2"/><circle class="a" cx="28" cy="27" r="2"/>',
    Malware: '<circle class="f" cx="21" cy="28" r="13"/><path class="l" d="M30 19l7-7M36 6l1.5 4.5M43 13l-4.5 1"/><circle class="a" cx="38" cy="10" r="2.6"/><path class="l" d="M15 24a8 8 0 016-4"/>',
    Korslet: '<path class="f" d="M27 4L10 27h12l-3 17 19-25H26z"/><circle class="a" cx="37" cy="9" r="2.4"/>',
    waktu: '<circle class="f" cx="24" cy="27" r="14"/><path class="l" d="M24 27V18M19 6h10M36 12l3-3"/><circle class="a" cx="24" cy="27" r="2.6"/>',
    langkah: '<path class="f" d="M15 6c4 0 6 4 5 9s-1 8-5 8-6-4-5-9 1-8 5-8z"/><path class="f" d="M33 22c4 0 6 4 5 9s-1 8-5 8-6-4-5-9 1-8 5-8z"/><circle class="a" cx="15" cy="29" r="3"/><circle class="a" cx="33" cy="33" r="3"/>',
    mata: '<path class="f" d="M4 24C10 14 17 10 24 10s14 4 20 14c-6 10-13 14-20 14S10 34 4 24z"/><circle class="a" cx="24" cy="24" r="5.5"/>',
    mataX: '<path class="f" d="M4 24C10 14 17 10 24 10s14 4 20 14c-6 10-13 14-20 14S10 34 4 24z"/><circle class="a" cx="24" cy="24" r="5.5"/><path class="l" d="M8 41L40 7"/>',
  };
  // Kotak aturan: emoji di depan teks dari server diganti ikon SVG yang seragam
  const CHIPIC = {'👣': 'langkah', '⏱': 'waktu', '🦠': 'Virus', '🙈': 'mataX', '👀': 'mata'};
  const chipHtml = daftar => (daftar || []).map(c => {
    const t = String(c), i = t.indexOf(' '), k = CHIPIC[t.slice(0, i)];
    return `<span class="kq-chip">${k ? ic(k) + esc(t.slice(i + 1)) : esc(t)}</span>`;
  }).join('');
  const ic = k => `<svg class="ic" viewBox="0 0 48 48" aria-hidden="true" focusable="false">${ICON[k] || ICON[1]}</svg>`;
  // mulai dari level pertama yang belum selesai
  while (S.sudah.includes(S.level) && S.level < MAKS) S.level++;

  async function api(url, body) {
    const res = await fetch(url, {method: 'POST',
      headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CFG.csrf},
      body: JSON.stringify(body)});
    const data = await res.json().catch(() => ({}));
    if (!res.ok) { const e = new Error(data.pesan || data.message || 'Terjadi kesalahan, coba lagi.'); e.status = res.status; throw e; }
    return data;
  }

  // ------------------------------------------------------------ suara & efek
  // ------------------------------------------------------------ audio (efek suara + musik latar dibuat langsung di browser)
  // Satu AudioContext dipakai bersama oleh efek suara dan musik.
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
  let suara = true;
  try { suara = localStorage.getItem('arena-suara') !== '0'; } catch (e) {}
  function nada(f, t = .12, tipe = 'sine', mulai = 0, vol = .1) {
    if (!suara) return;
    try {
      const ac = AU.ctx(); if (!ac) return;
      if (ac.state === 'suspended' && ac.resume) ac.resume();
      const o = ac.createOscillator(), g = ac.createGain(), t0 = ac.currentTime + mulai;
      o.type = tipe; o.frequency.value = f;
      g.gain.setValueAtTime(vol, t0); g.gain.exponentialRampToValueAtTime(.0001, t0 + t);
      o.connect(g); g.connect(ac.destination); o.start(t0); o.stop(t0 + t);
    } catch (e) {}
  }
  // Musik latar prosedural, satu lagu untuk tiap zona kelas (4 birama berulang, 16 langkah per birama).
  //   akor/bas: nada MIDI per birama | arp: urutan nada akor | lead: [langkah, nada MIDI, panjang]
  //   kick/snare/hat: langkah drum | basPos: langkah bas | intip, gerak, dst. tidak berpengaruh di sini
  // Di peta dan saat menghafal musik lembut (tanpa drum). Begitu kartu mulai dibuka, drum ikut masuk.
  const LAGU = {
    X: {nama: 'Neon Circuit', bpm: 92,
      akor: [[57, 60, 64, 69], [53, 57, 60, 65], [60, 64, 67, 72], [55, 59, 62, 67]], bas: [45, 41, 48, 43],
      arp: [0, 2, 1, 3, 2, 1, 3, 2], arpGap: 2, arpTipe: 'triangle', arpVol: 0.075,
      lead: [
        [[0, 76, 3], [4, 72, 2], [6, 74, 2], [8, 76, 4], [12, 79, 3]],
        [[0, 77, 3], [4, 76, 2], [6, 72, 2], [8, 74, 4], [12, 72, 3]],
        [[0, 79, 3], [4, 76, 2], [6, 79, 2], [8, 84, 4], [12, 83, 2], [14, 79, 2]],
        [[0, 81, 3], [4, 79, 2], [6, 76, 2], [8, 74, 6], [14, 76, 2]],
      ], leadTipe: 'triangle', leadVol: 0.09,
      pad: {tipe: 'sawtooth', vol: 0.03, lpf: 900},
      basPos: [0, 8], basLen: 6, basTipe: 'sine', basVol: 0.26, basAtas: [],
      kick: [0, 7, 10], snare: [4, 12], hat: [2, 6, 10, 14], hatBuka: [], drumVol: 0.8},
    XI: {nama: 'Sunset Packet', bpm: 108,
      akor: [[52, 55, 59, 64], [48, 52, 55, 60], [55, 59, 62, 67], [50, 54, 57, 62]], bas: [40, 36, 43, 38],
      arp: [0, 1, 2, 3, 2, 1, 2, 3], arpGap: 2, arpTipe: 'sawtooth', arpVol: 0.045, arpLpf: 2600,
      lead: [
        [[0, 83, 2], [2, 79, 2], [4, 76, 4], [8, 79, 2], [10, 83, 2], [12, 86, 4]],
        [[0, 84, 2], [2, 79, 2], [4, 76, 4], [8, 79, 2], [10, 84, 2], [12, 88, 4]],
        [[0, 86, 2], [2, 83, 2], [4, 79, 4], [8, 83, 2], [10, 86, 2], [12, 86, 4]],
        [[0, 81, 2], [2, 78, 2], [4, 74, 4], [8, 78, 2], [10, 81, 2], [12, 86, 4]],
      ], leadTipe: 'sawtooth', leadVol: 0.05, leadLpf: 3200,
      pad: {tipe: 'sawtooth', vol: 0.03, lpf: 1100},
      basPos: [0, 2, 4, 6, 8, 10, 12, 14], basLen: 2, basTipe: 'sawtooth', basVol: 0.17, basLpf: 520, basAtas: [6, 14],
      kick: [0, 6, 8, 14], snare: [4, 12], hat: [0, 2, 4, 6, 8, 10, 12, 14], hatBuka: [], drumVol: 0.95},
    XII: {nama: 'Final Boss Protocol', bpm: 126,
      akor: [[62, 65, 69, 74], [58, 62, 65, 70], [55, 58, 62, 67], [57, 61, 64, 69]], bas: [38, 34, 43, 45],
      arp: [0, 1, 2, 3, 2, 3, 1, 2], arpGap: 1, arpTipe: 'sawtooth', arpVol: 0.035, arpLpf: 3000,
      lead: [
        [[0, 74, 3], [4, 77, 3], [8, 81, 4], [12, 77, 2], [14, 74, 2]],
        [[0, 74, 3], [4, 77, 3], [8, 82, 4], [12, 77, 2], [14, 74, 2]],
        [[0, 70, 3], [4, 74, 3], [8, 79, 4], [12, 74, 2], [14, 70, 2]],
        [[0, 73, 3], [4, 76, 3], [8, 81, 4], [12, 80, 2], [14, 76, 2]],
      ], leadTipe: 'sawtooth', leadVol: 0.055, leadLpf: 3600,
      pad: {tipe: 'sawtooth', vol: 0.032, lpf: 1300},
      basPos: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15], basLen: 1.3, basTipe: 'sawtooth', basVol: 0.15, basLpf: 420, basAtas: [6, 14],
      kick: [0, 4, 8, 12], snare: [4, 12], hat: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15], hatBuka: [6, 14], drumVol: 1.05},
  };
  const MUSIK = {
    pref: true, mode: 'menu', tahan: false, timer: null, langkah: 0, nextT: 0, zona: 'X', zonaNext: 'X', vol: 1.5,
    master: null, delay: null, noise: null, kabar: null,
    setZona(z) { if (!LAGU[z]) return; this.zonaNext = z; if (!this.timer) this.zona = z; },
    buatGraf() { // rantai audio: semua suara -> master -> kompresor -> speaker, plus gema (delay) tipis
      const c = AU.c;
      this.master = c.createGain(); this.master.gain.value = 0.0001;
      const k = c.createDynamicsCompressor();
      k.threshold.value = -18; k.ratio.value = 4; k.attack.value = 0.005; k.release.value = 0.2;
      this.master.connect(k); k.connect(c.destination);
      this.delay = c.createDelay(1.0); const fb = c.createGain(), wet = c.createGain();
      fb.gain.value = 0.32; wet.gain.value = 0.5;
      this.delay.connect(fb); fb.connect(this.delay); this.delay.connect(wet); wet.connect(this.master);
      this.delay.delayTime.value = 60 / LAGU[this.zona].bpm * 0.75;
      this.noise = null;
    },
    buka() { // harus dipanggil dari gerakan pengguna (klik/ketuk) supaya browser mengizinkan audio
      if (!this.pref) return;
      const c = AU.ctx(); if (!c) return;
      try {
        if (c.state === 'suspended' && c.resume) c.resume();
        const baru = !this.master;
        if (baru) this.buatGraf();
        this.master.gain.setTargetAtTime(this.tahan ? 0.0001 : this.vol, c.currentTime, 0.3);
        if (!this.timer) { this.nextT = c.currentTime + 0.08; this.timer = setInterval(() => this.jadwal(), 50); if (this.kabar) this.kabar(LAGU[this.zona].nama); }
      } catch (e) { /* audio tidak tersedia */ }
    },
    henti() {
      const c = AU.c;
      try { if (c && this.master) this.master.gain.setTargetAtTime(0.0001, c.currentTime, 0.12); } catch (e) {}
      setTimeout(() => { if (!this.pref && this.timer) { clearInterval(this.timer); this.timer = null; } }, 800);
    },
    tahanSet(v) { // jeda sebentar (misalnya saat fanfare level clear); musik meredam lalu naik lagi
      this.tahan = v;
      const c = AU.c; if (!c || !this.master) return;
      try { this.master.gain.setTargetAtTime(v || !this.pref ? 0.0001 : this.vol, c.currentTime, v ? 0.08 : 0.4); } catch (e) {}
    },
    jadwal() {
      const c = AU.c; if (!c || !this.master) return;
      if (this.tahan || document.hidden) { this.nextT = Math.max(this.nextT, c.currentTime + 0.05); return; }
      if (this.nextT < c.currentTime - 0.05) this.nextT = c.currentTime + 0.02; // tab sempat tertahan: jangan menyusul
      while (this.nextT < c.currentTime + 0.2) {
        if ((this.langkah & 15) === 0 && this.zonaNext !== this.zona) { // ganti lagu hanya di awal birama
          this.zona = this.zonaNext; this.langkah = 0;
          this.delay.delayTime.setTargetAtTime(60 / LAGU[this.zona].bpm * 0.75, c.currentTime, 0.05);
          if (this.kabar) this.kabar(LAGU[this.zona].nama);
        }
        const lagu = LAGU[this.zona], dur = 60 / lagu.bpm / 4; // satu langkah = not 1/16
        this.satuLangkah(this.langkah, this.nextT, dur, lagu);
        this.nextT += dur;
        this.langkah = (this.langkah + 1) % 64;
      }
    },
    satuLangkah(i, t, dur, lagu) {
      const bar = i >> 4, pos = i & 15, akor = lagu.akor[bar], game = this.mode === 'game';
      // pad: akor panjang di awal birama
      if (pos === 0) for (const m of akor.slice(0, 3)) {
        for (const dt of [-7, 7]) this.nada(lagu.pad.tipe, hz(m), t, dur * 15.5, lagu.pad.vol, {atk: dur * 3, lpf: lagu.pad.lpf, detune: dt});
      }
      // arpeggio
      if (pos % lagu.arpGap === 0) {
        const n = akor[lagu.arp[(pos / lagu.arpGap) % lagu.arp.length]] + 12;
        this.nada(lagu.arpTipe, hz(n), t, dur * lagu.arpGap * 1.6, lagu.arpVol * (game ? 1 : 0.85), {lpf: lagu.arpLpf, lpfAkhir: 700, kirim: 0.4});
      }
      // bas
      if (lagu.basPos.includes(pos)) {
        const m = lagu.bas[bar] + (lagu.basAtas.includes(pos) ? 12 : 0);
        this.nada(lagu.basTipe, hz(m), t, dur * lagu.basLen, lagu.basVol, {lpf: lagu.basLpf});
      }
      // melodi
      for (const [p, m, len] of lagu.lead[bar]) if (p === pos) this.nada(lagu.leadTipe, hz(m), t, dur * len * 0.95, lagu.leadVol * (game ? 1 : 0.8), {lpf: lagu.leadLpf, kirim: 0.55});
      // drum hanya saat kartu sudah mulai dibuka
      if (game) {
        if (lagu.kick.includes(pos)) this.kick(t, lagu.drumVol);
        if (lagu.snare.includes(pos)) this.snare(t, lagu.drumVol);
        if (lagu.hat.includes(pos)) this.hatTik(t, lagu.hatBuka.includes(pos), lagu.drumVol);
      }
    },
    nada(tipe, f, t, d, v, o = {}) { // satu nada dengan envelope; opsi: lpf (filter), kirim (ke gema), detune, atk
      const c = AU.c, osc = c.createOscillator(), g = c.createGain(), atk = o.atk || 0.012;
      osc.type = tipe; osc.frequency.value = f; if (o.detune) osc.detune.value = o.detune;
      g.gain.setValueAtTime(0.0001, t);
      g.gain.linearRampToValueAtTime(v, t + atk);
      g.gain.exponentialRampToValueAtTime(0.0001, t + Math.max(d, atk + 0.02));
      osc.connect(g);
      let out = g;
      if (o.lpf) {
        const lp = c.createBiquadFilter(); lp.type = 'lowpass'; lp.Q.value = 1;
        lp.frequency.setValueAtTime(o.lpf, t);
        if (o.lpfAkhir) lp.frequency.exponentialRampToValueAtTime(o.lpfAkhir, t + d);
        g.connect(lp); out = lp;
      }
      out.connect(this.master);
      if (o.kirim) { const k = c.createGain(); k.gain.value = o.kirim; out.connect(k); k.connect(this.delay); }
      osc.start(t); osc.stop(t + d + 0.05);
    },
    bunyiNoise() { // buffer noise dipakai bersama untuk snare dan hi-hat
      const c = AU.c;
      if (!this.noise) {
        const n = Math.max(2200, Math.floor(c.sampleRate * 0.25)), b = c.createBuffer(1, n, c.sampleRate), d = b.getChannelData(0);
        for (let k = 0; k < n; k++) d[k] = Math.random() * 2 - 1;
        this.noise = b;
      }
      return this.noise;
    },
    kick(t, v) {
      const c = AU.c, o = c.createOscillator(), g = c.createGain();
      o.type = 'sine'; o.frequency.setValueAtTime(150, t); o.frequency.exponentialRampToValueAtTime(45, t + 0.12);
      g.gain.setValueAtTime(0.0001, t); g.gain.linearRampToValueAtTime(0.3 * v, t + 0.008); g.gain.exponentialRampToValueAtTime(0.0001, t + 0.24);
      o.connect(g); g.connect(this.master); o.start(t); o.stop(t + 0.27);
    },
    snare(t, v) {
      const c = AU.c, src = c.createBufferSource(), bp = c.createBiquadFilter(), g = c.createGain();
      src.buffer = this.bunyiNoise(); bp.type = 'bandpass'; bp.frequency.value = 1900; bp.Q.value = 0.8;
      g.gain.setValueAtTime(0.0001, t); g.gain.linearRampToValueAtTime(0.1 * v, t + 0.004); g.gain.exponentialRampToValueAtTime(0.0001, t + 0.15);
      src.connect(bp); bp.connect(g); g.connect(this.master); src.start(t); src.stop(t + 0.18);
      this.nada('triangle', 190, t, 0.09, 0.06 * v);
    },
    hatTik(t, buka, v) {
      const c = AU.c, src = c.createBufferSource(), hp = c.createBiquadFilter(), g = c.createGain(), d = buka ? 0.13 : 0.045;
      src.buffer = this.bunyiNoise(); hp.type = 'highpass'; hp.frequency.value = 7000;
      g.gain.setValueAtTime(buka ? 0.045 * v : 0.03 * v, t); g.gain.exponentialRampToValueAtTime(0.0001, t + d);
      src.connect(hp); hp.connect(g); g.connect(this.master); src.start(t); src.stop(t + d + 0.02);
    },
  };
  try { MUSIK.pref = localStorage.getItem('kq-musik') !== '0'; } catch (e) {}
  const BUNYI = {
    balik: () => nada(520, .08),
    cocok: n => { nada(660, .1); nada(880 + Math.min(n, 5) * 80, .16, 'sine', .09); },
    salah: () => nada(170, .25, 'sawtooth', 0, .07),
    mulai: () => { nada(660, .1); nada(990, .2, 'triangle', .1); },
    menang: () => [523, 659, 784, 1047].forEach((f, i) => nada(f, .22, 'triangle', i * .12)),
    kalah: () => [392, 330, 262].forEach((f, i) => nada(f, .25, 'triangle', i * .15)),
  };
  const bunyi = (k, ...a) => BUNYI[k] && BUNYI[k](...a);
  function titikDi(el, wadah) {
    const r = el.getBoundingClientRect(), b = wadah.getBoundingClientRect();
    return [r.left - b.left + r.width / 2, r.top - b.top + r.height / 2];
  }
  function ledakan(el, n = 8) {
    const w = $('kq-game'), [x, y] = titikDi(el, w);
    for (let i = 0; i < n; i++) {
      const s = document.createElement('span');
      s.className = 'kq-pecah'; s.textContent = ['✨', '⭐', '💫', '🔹'][i % 4];
      s.style.cssText = `left:${x}px;top:${y}px;--dx:${(Math.random() - .5) * 150}px;--dy:${(Math.random() - .85) * 120}px`;
      w.appendChild(s); setTimeout(() => s.remove(), 850);
    }
  }
  function melayang(el, teks, warna) {
    const w = $('kq-game'), [x, y] = titikDi(el, w), s = document.createElement('span');
    s.className = 'kq-melayang'; s.textContent = teks; s.style.cssText = `left:${x}px;top:${y}px;color:${warna};font-size:20px`;
    w.appendChild(s); setTimeout(() => s.remove(), 1050);
  }
  function hujan(wadah, n = 40) {
    for (let i = 0; i < n; i++) {
      const s = document.createElement('span');
      s.className = 'kq-jatuh'; s.textContent = ['🎉', '✨', '⭐', '🃏', '🔷', '🎊'][i % 6];
      s.style.cssText = `left:${Math.random() * 100}%;font-size:${14 + Math.random() * 16}px;animation-duration:${2 + Math.random() * 2.5}s;animation-delay:${Math.random() * .8}s`;
      wadah.appendChild(s); setTimeout(() => s.remove(), 5500);
    }
  }

  // ------------------------------------------------------------ tampilan umum
  // Tiap zona punya warna dasar (hue), dan tiap level menggeser warnanya sedikit, jadi latar tiap level berbeda.
  const HUE = {X: 196, XI: 28, XII: 336};
  function setTema(n) {
    const L = info(n), serumpun = LV.filter(l => l.kelas === L.kelas), i = serumpun.findIndex(l => l.level === n);
    const h = HUE[L.kelas] + (i - (serumpun.length - 1) / 2) * 12;
    const st = $('kq-stage'); st.dataset.zona = L.kelas; st.style.setProperty('--h', h);
    NET.hue = h;
    MUSIK.setZona(L.kelas);
  }
  // Latar: jaringan titik dan garis yang bergerak pelan (tema jaringan komputer), warnanya mengikuti --h
  const NET = {
    x: null, w: 0, h: 0, n: [], hue: 196, hueNow: 196,
    mulai() {
      const c = $('kq-net'); if (!c || !c.getContext) return;
      const x = c.getContext('2d'); if (!x) return;
      this.x = x; this.hueNow = this.hue;
      const ukur = () => {
        const r = c.parentNode.getBoundingClientRect(), k = Math.min(window.devicePixelRatio || 1, 2);
        c.width = Math.max(1, Math.round(r.width * k)); c.height = Math.max(1, Math.round(r.height * k));
        this.w = r.width; this.h = r.height; x.setTransform(k, 0, 0, k, 0, 0); this.isi();
      };
      ukur();
      const diam = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      window.addEventListener('resize', () => { ukur(); if (diam) this.gambar(false); });
      if (diam) this.gambar(false);
      else { const putar = () => { this.gambar(true); requestAnimationFrame(putar); }; putar(); }
    },
    isi() {
      const n = Math.max(22, Math.min(64, Math.round(this.w * this.h / 24000)));
      this.n = Array.from({length: n}, () => ({x: Math.random() * this.w, y: Math.random() * this.h,
        vx: (Math.random() - .5) * .35, vy: (Math.random() - .5) * .35, r: 1.2 + Math.random() * 2.2, hub: Math.random() < .14}));
    },
    gambar(gerak) {
      const x = this.x, w = this.w, h = this.h, J = 150;
      x.clearRect(0, 0, w, h);
      let d = this.hue - this.hueNow; if (d > 180) d -= 360; if (d < -180) d += 360;
      this.hueNow += d * .06;
      const H = this.hueNow;
      for (const p of this.n) {
        if (gerak) {
          p.x += p.vx; p.y += p.vy;
          if (p.x < -20) p.x = w + 20; else if (p.x > w + 20) p.x = -20;
          if (p.y < -20) p.y = h + 20; else if (p.y > h + 20) p.y = -20;
        }
      }
      x.lineWidth = 1;
      for (let i = 0; i < this.n.length; i++) {
        const a = this.n[i];
        for (let j = i + 1; j < this.n.length; j++) {
          const b = this.n[j], dx = a.x - b.x, dy = a.y - b.y, k = dx * dx + dy * dy;
          if (k < J * J) {
            x.strokeStyle = `hsla(${H},100%,72%,${((1 - Math.sqrt(k) / J) * .4).toFixed(3)})`;
            x.beginPath(); x.moveTo(a.x, a.y); x.lineTo(b.x, b.y); x.stroke();
          }
        }
      }
      for (const p of this.n) {
        x.fillStyle = `hsla(${p.hub ? H + 60 : H},100%,${p.hub ? 80 : 74}%,${p.hub ? .95 : .8})`;
        x.shadowColor = `hsla(${p.hub ? H + 60 : H},100%,70%,.9)`; x.shadowBlur = p.hub ? 16 : 6;
        x.beginPath(); x.arc(p.x, p.y, p.hub ? p.r + 1.4 : p.r, 0, 6.2832); x.fill();
      }
      x.shadowBlur = 0;
    },
  };
  function gambarTools() {
    const u = $('kq-t-suara'); if (u) { u.setAttribute('aria-pressed', String(suara)); u.classList.toggle('off', !suara); }
    const m = $('kq-t-musik'); if (m) { m.setAttribute('aria-pressed', String(MUSIK.pref)); m.classList.toggle('off', !MUSIK.pref); }
    const l = $('kq-t-layar'); if (l) l.setAttribute('aria-pressed', String(!!(document.fullscreenElement || document.webkitFullscreenElement)));
  }
  function logo(kecil) {
    return `<div class="kq-logo ${kecil ? 'kecil' : ''}" aria-label="${esc(CFG.nama)}">
      <div class="kq-logo-top"><span>MEMORY</span>
        <svg viewBox="0 0 64 64" aria-hidden="true"><g transform="rotate(-12 24 40)"><rect x="6" y="14" width="30" height="40" rx="6" fill="#1e1b4b" stroke="#a78bfa" stroke-width="3"/></g>
          <g transform="rotate(10 40 34)"><rect x="24" y="10" width="30" height="40" rx="6" fill="#0f172a" stroke="#67e8f9" stroke-width="3"/>
          <path d="M33 22l13 3-8 13z" fill="none" stroke="#67e8f9" stroke-width="2" stroke-linejoin="round"/>
          <circle cx="33" cy="22" r="3.4" fill="#fde047"/><circle cx="46" cy="25" r="3.4" fill="#f0abfc"/><circle cx="38" cy="38" r="3.4" fill="#86efac"/></g></svg>
      </div><div class="kq-pill">QUEST TKJ</div></div>`;
  }

  // ------------------------------------------------------------ menu / peta level
  const ZONA = {X: ['ZONA KELAS X', HUE.X], XI: ['ZONA KELAS XI', HUE.XI], XII: ['ZONA KELAS XII', HUE.XII]};
  function tampilMenu() {
    S.mode = 'menu'; MUSIK.mode = 'menu'; MUSIK.tahanSet(false);
    $('kq-game').hidden = true; $('kq-hasil').hidden = true; $('kq-menu').hidden = false;
    setTema(S.level);
    const depan = LV.find(l => !S.sudah.includes(l.level) && terbuka(l.level));
    const totalB = LV.reduce((a, l) => a + bintang(S.skor[l.level] || 0), 0);

    const node = l => {
      const n = l.level, buka = terbuka(n), beres = S.sudah.includes(n), skr = depan && depan.level === n, s = bintang(S.skor[n] || 0);
      return `<button type="button" class="kq-nd ${S.level === n ? 'sel' : ''} ${beres ? 'done' : skr ? 'now' : buka ? '' : 'lock'}" data-aksi="pilih" data-level="${n}" aria-pressed="${S.level === n}" aria-label="Level ${n}: ${esc(l.judul)}${buka ? '' : ' (terkunci)'}">
        <span class="kq-bulat">${ic(buka ? n : 'kunci')}${beres ? '<i class="kq-cek">✓</i>' : ''}</span>
        <b>${n}</b><span class="kq-bin">${bintangHtml(s)}</span>
        <span class="kq-jd">${esc(l.judul)}</span></button>`;
    };
    const zonaHtml = ['X', 'XI', 'XII'].map(k => {
      const daftar = LV.filter(l => l.kelas === k);
      if (!daftar.length) return '';
      const beres = daftar.filter(l => S.sudah.includes(l.level)).length;
      return `<div class="kq-zona kq-glass ${daftar.length === 1 ? 'satu' : ''}" style="--n:${daftar.length}"><div class="kq-zona-h"><b><i class="kq-zdot" style="--zh:${ZONA[k][1]}"></i>${ZONA[k][0]}</b><span>${beres}/${daftar.length} selesai</span></div>
        <div class="kq-grid">${daftar.map(node).join('')}</div></div>`;
    }).join('');

    const buka = terbuka(S.level), beres = S.sudah.includes(S.level);
    const labelMain = !buka ? `${ic('kunci')} SELESAIKAN LEVEL ${S.level - 1} DULU` : beres ? `↻ MAIN LAGI LEVEL ${S.level}` : `▶ MULAI LEVEL ${S.level}`;

    $('kq-menu').innerHTML = `${logo(false)}
      <p class="kq-sub">Hafalkan kartu, lalu cocokkan istilah dengan artinya. Tiap level punya aturan main sendiri, dari batas waktu dan langkah sampai kartu jebakan.</p>
      <div class="kq-prog"><div class="kq-prog-t"><span>${S.sudah.length} dari ${MAKS} level selesai</span><span>⭐ ${totalB} / ${MAKS * 3}</span></div>
        <div class="kq-prog-b"><i style="width:${S.sudah.length / MAKS * 100}%"></i></div></div>
      <div class="kq-zonas">${zonaHtml}</div>
      <div class="kq-mulai"><button type="button" class="kq-btn" data-aksi="mulai" ${buka ? '' : 'disabled'}>${labelMain}</button>
        ${buka ? '' : `<p class="kq-kunci">${ic('kunci')} Selesaikan Level ${S.level - 1} dulu untuk membuka level ini.</p>`}</div>
      <p class="kq-info">Menang pertama kali +${CFG.xp} XP per level. Skor ${CFG.batasBonus} ke atas dapat bonus +${CFG.bonus} XP. Selesaikan semua pasangan untuk membuka level berikutnya: ⭐ selesai, ⭐⭐ skor 80+, ⭐⭐⭐ skor 90+.</p>`;
  }

  async function mulai() {
    if (S.sibuk || !terbuka(S.level)) return;
    S.sibuk = true;
    try {
      const d = await api(CFG.urlMulai, {level: S.level});
      setTema(S.level);
      S.mode = 'game';
      $('kq-menu').hidden = true; $('kq-hasil').hidden = true; $('kq-game').hidden = false;
      $('kq-scroll').scrollTop = 0;
      PORT.mulai(d);
    } catch (e) { alert(e.message); }
    finally { S.sibuk = false; }
  }

  async function kirim(jawaban) {
    if (S.kirimSedang) return;
    S.kirimSedang = true;
    try {
      const res = await api(CFG.urlSelesai, {jawaban});
      $('kq-game').hidden = true;
      tampilHasil(res);
    } catch (e) {
      alert(e.message);
      if (e.status === 422) tampilMenu();
    } finally { S.kirimSedang = false; }
  }

  // ------------------------------------------------------------ papan kartu
  const PORT = {
    d: null, buka: [], cocok: new Set(), langkah: [], kunci: true, gerak: 0, combo: 0, terbaik: 0, kena: 0, berakhir: false,
    intip: false, hitung: 0, t0: 0, selesaiMs: 0, tick: null, sesi: 0,
    el: id => $('k' + id),
    chipHtml,
    lapis(html, ms) {
      const l = $('kq-lapis'); l.innerHTML = html; l.hidden = false;
      return new Promise(r => setTimeout(() => { l.hidden = true; r(); }, ms));
    },
    hentikan() { // keluar di tengah permainan
      clearInterval(this.tick); this.sesi++; this.berakhir = true; this.kunci = true;
      $('kq-lapis').hidden = true;
    },
    mulai(d) {
      clearInterval(this.tick);
      const s = ++this.sesi;
      MUSIK.mode = 'menu'; MUSIK.tahanSet(false); // lembut selama pembuka dan fase menghafal
      Object.assign(this, {d, buka: [], cocok: new Set(), langkah: [], kunci: true, gerak: 0, combo: 0, terbaik: 0, kena: 0, berakhir: false, intip: false, t0: 0, selesaiMs: 0});
      this.bangun();
      const m = d.meta, chip = this.chipHtml(m.chip);
      this.lapis(`<div class="kq-pop"><p class="st">LEVEL ${S.level} &middot; ${esc(m.tema).toUpperCase()}</p>
        <p class="ik" aria-hidden="true">${ic(S.level)}</p><p class="tt">${esc(m.judul)}</p>
        <p class="sub">Kelas ${esc(m.kelas)} &middot; ${m.pasang} pasang kartu</p>
        ${chip ? `<div class="kq-chips" style="justify-content:center;margin-top:12px">${chip}</div>` : ''}</div>`, chip ? 2800 : 1700)
        .then(() => { if (s === this.sesi) this.mulaiIntip(); });
    },
    bangun() {
      const m = this.d.meta, total = m.pasang, n = this.d.kartu.length, chip = this.chipHtml(m.chip);
      const cols = n <= 10 ? 5 : n <= 12 ? 4 : n <= 15 ? 5 : n === 16 ? 4 : 6, rows = Math.ceil(n / cols);
      const kartu = this.d.kartu.map((k, i) => {
        const panjang = String(k.teks).length > 9;
        const depan = k.jebakan
          ? `<div class="mk dp j"><span class="lb">Jebakan</span><span class="tp" aria-hidden="true">${ic(ICON[k.teks] ? k.teks : 'Virus')}</span><span style="font-size:.8em;margin-top:2px">${esc(k.teks)}</span></div>`
          : `<div class="mk dp ${k.jenis === (m.label || [])[0] ? 't' : 'a'} ${panjang ? 'p' : ''}"><span class="lb">${esc(k.jenis)}</span><span>${esc(k.teks)}</span></div>`;
        return `<button type="button" id="k${k.id}" data-aksi="balik" data-id="${k.id}" class="kq-k masuk" style="animation-delay:${i * 45}ms" aria-label="Kartu">
          <div class="dlm"><div class="mk bl" aria-hidden="true">${ic(S.level)}</div>${depan}</div></button>`;
      }).join('');
      $('kq-game').innerHTML = `
        <div class="kq-gtop"><span class="kq-lvl">LEVEL ${S.level} &middot; ${esc(m.judul).toUpperCase()}</span>
          <button type="button" class="kq-btn polos kecil" data-aksi="peta">&larr; PETA</button></div>
        <div class="kq-hud">
          <div class="kq-st kq-glass"><small>PASANGAN</small><b id="kq-ketemu">0/${total}</b></div>
          <div class="kq-st kq-glass"><small>LANGKAH</small><b id="kq-langkah">0${m.gerak ? '/' + m.gerak : ''}</b></div>
          <div class="kq-st kq-glass"><small>WAKTU</small><b id="kq-waktu">${m.waktu ? fmtWaktu(m.waktu * 1000) : '0:00'}</b></div>
          <div class="kq-st kq-glass"><small>COMBO</small><b id="kq-combo">×0</b><div class="kq-seg" id="kq-seg"><i></i><i></i><i></i><i></i><i></i></div></div>
        </div>
        <div class="kq-bar"><i id="kq-bar"></i></div>
        ${chip ? `<div class="kq-chips" style="justify-content:center"><span class="kq-chip tema">${esc(m.tema)}</span>${chip}</div>` : ''}
        <div id="kq-intip" class="kq-intip" hidden></div>
        <div class="kq-board" style="--c:${cols};--rasio:${(cols / rows * 1.2).toFixed(2)}">${kartu}</div>
        <div id="kq-fakta" class="kq-fakta kq-glass">💡 Cocokkan istilah dengan artinya. Fakta materi muncul di sini setiap pasangan cocok.</div>`;
    },
    mulaiIntip() {
      // Level tanpa intip: kartu langsung tertutup, permainan dimulai
      if (this.d.meta.intip <= 0) { this.intip = true; this.siap(); return; }
      this.intip = true; this.hitung = this.d.meta.intip;
      this.d.kartu.forEach(k => this.el(k.id).classList.add('buka'));
      const i = $('kq-intip'); i.hidden = false;
      i.innerHTML = `<div class="in"><span>👀 <b>Hafalkan posisinya!</b> Kartu ditutup dalam <b id="kq-hitung">${this.hitung}</b> detik.</span>
        <button type="button" class="kq-btn kuning kecil" data-aksi="siap">SAYA SIAP</button></div>
        <div class="garis"><i id="kq-garis" style="width:100%;transition:width ${this.hitung}s linear"></i></div>`;
      setTimeout(() => { const b = $('kq-garis'); if (b) b.style.width = '0%'; }, 60);
      this.tick = setInterval(() => {
        if (--this.hitung <= 0) this.siap();
        else { const e = $('kq-hitung'); if (e) e.textContent = this.hitung; }
      }, 1000);
    },
    siap() {
      if (!this.intip) return;
      clearInterval(this.tick);
      this.intip = false;
      $('kq-intip').hidden = true;
      this.d.kartu.forEach(k => this.el(k.id).classList.remove('buka'));
      bunyi('mulai');
      const s = this.sesi, m = this.d.meta;
      setTimeout(() => {
        if (s !== this.sesi) return;
        this.kunci = false; this.t0 = Date.now();
        MUSIK.mode = 'game'; // kartu mulai dibuka: drum ikut masuk
        this.tick = setInterval(() => {
          const e = $('kq-waktu'); if (!e) return;
          const lalu = Date.now() - this.t0;
          if (m.waktu) {
            const sisa = m.waktu * 1000 - lalu;
            e.textContent = fmtWaktu(Math.max(0, sisa) + 999);
            e.className = sisa <= 10000 ? 'merah' : '';
            if (sisa <= 0) this.habis('waktu');
          } else e.textContent = fmtWaktu(lalu);
        }, 250);
        $('kq-fakta').innerHTML = m.intip <= 0
          ? '🙈 <b>Tanpa intip!</b> Buka kartu satu per satu dan ingat posisinya.'
          : '🎯 <b>Mulai!</b> Buka dua kartu yang berpasangan.';
      }, 550);
    },
    hud() {
      const m = this.d.meta, t = m.pasang, k = this.cocok.size / 2;
      $('kq-ketemu').textContent = `${k}/${t}`;
      const l = $('kq-langkah');
      l.textContent = m.gerak ? `${this.gerak}/${m.gerak}` : this.gerak;
      l.className = m.gerak && this.gerak >= m.gerak - 2 ? 'merah' : '';
      $('kq-bar').style.width = (k / t * 100) + '%';
      $('kq-combo').textContent = '×' + this.combo;
      $('kq-combo').className = this.combo >= 3 ? 'api' : '';
      document.querySelectorAll('#kq-seg i').forEach((e, i) => e.classList.toggle('isi', i < Math.min(this.combo, 5)));
    },
    fakta(html) { $('kq-fakta').innerHTML = html; },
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
          if (this.combo >= 2) melayang(this.el(b), `🔥 COMBO ×${this.combo}`, '#fdba74');
          const i = this.d.info[ka.pasang];
          this.fakta(`<b class="ok">✅ ${esc(i.judul)}</b><br>${esc(i.keterangan)}`);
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
            ? `<span class="err">${esc(kj.ikon)} Kena jebakan <b>${esc(kj.teks)}</b>! Langkahmu bertambah 1.</span>`
            : '<span class="err">❌ Belum cocok. Ingat posisinya ya!</span>');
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
      bunyi('menang'); MUSIK.tahanSet(true);
      this.d.kartu.forEach((k, i) => setTimeout(() => { if (s === this.sesi && !k.jebakan) ledakan(this.el(k.id), 4); }, i * 60));
      this.lapis('<div class="kq-pop"><p class="ik" aria-hidden="true">🎉</p><p class="tt" style="color:#fde047">LEVEL CLEAR!</p><p class="sub">Menghitung skor…</p></div>', 1500)
        .then(() => { if (s === this.sesi) kirim(this.langkah); });
    },
    // Waktu atau batas langkah habis sebelum semua pasangan ketemu
    habis(alasan) {
      if (this.berakhir) return;
      clearInterval(this.tick);
      this.kunci = true; this.berakhir = true; this.selesaiMs = Date.now() - this.t0;
      const s = this.sesi, waktu = alasan === 'waktu';
      bunyi('kalah'); MUSIK.tahanSet(true);
      // Kartu yang baru dibuka sebelah (belum sempat dipasangkan) tidak dikirim, supaya jumlah langkah genap
      const kirimLangkah = this.langkah.slice(0, this.langkah.length - (this.langkah.length % 2));
      this.lapis(`<div class="kq-pop"><p class="ik" aria-hidden="true">${waktu ? '⏰' : '👣'}</p><p class="tt" style="color:#fda4af">${waktu ? 'WAKTU HABIS!' : 'LANGKAH HABIS!'}</p><p class="sub">Menghitung hasil…</p></div>`, 1500)
        .then(() => { if (s === this.sesi) kirim(kirimLangkah); });
    },
  };

  // ------------------------------------------------------------ layar hasil
  function tampilHasil(r) {
    S.mode = 'hasil'; MUSIK.mode = 'menu'; MUSIK.tahanSet(false);
    if (r.lulus && !S.sudah.includes(S.level)) S.sudah.push(S.level);
    S.skor[S.level] = Math.max(S.skor[S.level] || 0, r.skor);
    const ok = r.lulus, b = bintang(r.skor), L = info(S.level), m = PORT.d.meta;
    bunyi(ok ? 'menang' : 'kalah');
    const judul = !ok ? 'BELUM BERHASIL' : r.skor >= 90 ? 'SEMPURNA!' : r.skor >= 80 ? 'KEREN!' : 'LEVEL SELESAI!';
    const nextL = LV.find(x => x.level === S.level + 1);
    const tamatSemua = ok && !nextL && S.sudah.length >= MAKS;
    const ban = (teks, k) => `<p class="kq-ban ${k}">${teks}</p>`;
    const banner = ok && nextL ? ban(`🔓 Level ${nextL.level} terbuka: ${esc(nextL.judul)}`, 'hijau')
      : tamatSemua ? ban('🎓 Selamat! Semua level sudah kamu selesaikan.', 'kuning') : '';
    const xp = r.xp > 0 ? ban(`+${r.xp} XP`, 'ungu') : (ok ? '<p class="kq-info" style="margin:10px auto 0">XP level ini sudah pernah kamu dapat.</p>' : '');
    const lencana = (r.lencanaBaru || []).map(n => ban(`🏅 Lencana baru: ${esc(n)}`, 'kuning')).join('');
    const ulasan = (r.ulasan || []).map(u => `<li>✅ <b>${esc(u.judul)}</b><small>${esc(u.keterangan)}</small></li>`).join('');
    const saran = ok && b < 3 ? `<p class="kq-info">Main lagi untuk mengejar ${b < 2 ? '⭐⭐ (skor 80+)' : '⭐⭐⭐ (skor 90+)'}.</p>` : '';
    const tile = (t, v) => `<div class="kq-tile"><small>${t}</small><b>${v}</b></div>`;
    const tiles = [tile('LANGKAH', PORT.gerak), tile('WAKTU', fmtWaktu(PORT.selesaiMs)), tile('COMBO', '×' + PORT.terbaik)];
    if (m.jebakan > 0) tiles.push(tile('JEBAKAN', PORT.kena + '×'));
    const bin = [0, 1, 2].map(i => `<span class="${i < b ? '' : 'mati'}" style="animation-delay:${.3 + i * .35}s">⭐</span>`).join('');

    const h = $('kq-hasil'); h.hidden = false;
    h.innerHTML = `<div class="kq-hcard kq-glass" id="kq-hcard">
      <span class="kq-chip tema">LEVEL ${S.level} &middot; ${esc(L.judul.toUpperCase())}</span>
      <h2 style="color:${ok ? '#fde047' : '#e2e8f0'}">${ok ? '🏆' : '💪'} ${judul}</h2>
      ${ok ? `<div class="kq-hbin" aria-label="${b} bintang">${bin}</div>` : ''}
      <div class="kq-skor" id="kq-skor" style="color:${ok ? '#86efac' : '#cbd5e1'}">0</div><small style="font-weight:800;letter-spacing:.1em;opacity:.75">SKOR</small>
      ${!ok ? ban(esc(r.ringkas), 'merah') : ''}
      <div class="kq-tiles" style="grid-template-columns:repeat(${tiles.length},1fr)">${tiles.join('')}</div>
      ${banner}${xp}${lencana}
      <p class="kq-info" style="margin:10px auto 0">Level ${r.level.level} &middot; ${esc(r.level.nama)} &middot; ${r.level.xp} XP</p>
      ${ulasan ? `<details class="kq-catatan" ${ok ? '' : 'open'}><summary>📖 CATATAN BELAJAR</summary><ul>${ulasan}</ul></details>` : ''}
      <div class="kq-aksi">
        ${ok && nextL ? `<button type="button" class="kq-btn" data-aksi="berikut">LEVEL ${nextL.level} &#9654;</button>` : ''}
        <div class="baris">
          <button type="button" class="kq-btn ${ok && nextL ? 'polos' : 'kuning'}" data-aksi="mulai">${ok ? '↻ MAIN LAGI' : '↻ COBA LAGI'}</button>
          <button type="button" class="kq-btn polos" data-aksi="peta">&larr; PETA LEVEL</button>
        </div>${saran}
      </div></div>`;
    // skor naik pelan-pelan
    const t0 = performance.now(), el = $('kq-skor');
    (function naik(t) { const p = Math.min(1, (t - t0) / 900); el.textContent = Math.round(r.skor * (1 - Math.pow(1 - p, 3))); if (p < 1) requestAnimationFrame(naik); })(t0);
    if (ok) hujan($('kq-hcard'));
    $('kq-scroll').scrollTop = 0;
  }

  // ------------------------------------------------------------ aksi tombol
  const AKSI = {
    pilih: d => { S.level = +d.level; tampilMenu(); },
    mulai,
    berikut: () => { S.level = Math.min(MAKS, S.level + 1); mulai(); },
    balik: d => PORT.balik(+d.id),
    siap: () => PORT.siap(),
    peta: () => {
      if (S.mode === 'game' && !PORT.berakhir && !confirm('Kembali ke peta? Kemajuan ronde ini akan hilang.')) return;
      PORT.hentikan(); tampilMenu();
    },
    musik: () => {
      MUSIK.pref = !MUSIK.pref;
      try { localStorage.setItem('kq-musik', MUSIK.pref ? '1' : '0'); } catch (e) {}
      MUSIK.pref ? MUSIK.buka() : MUSIK.henti();
      gambarTools();
    },
    suara: () => {
      suara = !suara;
      try { localStorage.setItem('arena-suara', suara ? '1' : '0'); } catch (e) {}
      gambarTools(); if (suara) bunyi('balik');
    },
    layar: () => {
      const e = $('kq-stage'), on = document.fullscreenElement || document.webkitFullscreenElement;
      try {
        if (on) (document.exitFullscreen || document.webkitExitFullscreen).call(document);
        else { const r = e.requestFullscreen || e.webkitRequestFullscreen, p = r.call(e); if (p && p.catch) p.catch(() => {}); }
      } catch (x) { /* browser menolak layar penuh: halaman tetap memenuhi jendela */ }
    },
  };
  const stage = $('kq-stage');
  stage.addEventListener('click', e => {
    const b = e.target.closest('[data-aksi]');
    if (b && !b.disabled && AKSI[b.dataset.aksi]) AKSI[b.dataset.aksi](b.dataset);
  });

  // Browser baru mengizinkan audio setelah pengguna menyentuh halaman: musik mulai dari sentuhan pertama.
  ['pointerdown', 'click'].forEach(e => stage.addEventListener(e, () => MUSIK.buka(), true));
  document.addEventListener('visibilitychange', () => {
    const c = AU.c; if (!c) return;
    if (document.hidden) { try { c.suspend && c.suspend(); } catch (e) {} } else if (MUSIK.pref) MUSIK.buka();
  });
  // nama lagu muncul sebentar di pojok kanan atas
  let lagu = null;
  MUSIK.kabar = nama => {
    const e = $('kq-lagu'); if (!e) return;
    e.innerHTML = `${ic('musik')}<span>${esc(nama)}</span>`; e.hidden = false;
    e.style.animation = 'none'; void e.offsetWidth; e.style.animation = '';
    clearTimeout(lagu); lagu = setTimeout(() => { e.hidden = true; }, 3800);
  };
  [['kq-t-layar', 'layar'], ['kq-t-musik', 'musik'], ['kq-t-suara', 'suara']].forEach(([id, k]) => { const e = $(id); if (e) e.innerHTML = ic(k); });

  // Layar penuh: halaman menutupi seluruh jendela; tombol ⛶ menyembunyikan juga toolbar browser (kalau didukung).
  document.documentElement.classList.add('kq-penuh');
  const lp = $('kq-t-layar'); if (lp && (stage.requestFullscreen || stage.webkitRequestFullscreen)) lp.hidden = false;
  ['fullscreenchange', 'webkitfullscreenchange'].forEach(e => document.addEventListener(e, gambarTools));
  KeluarGame.pasang({aktif: () => S.mode === 'game' && !PORT.berakhir});

  NET.mulai();
  gambarTools();
  tampilMenu();
})();
</script>
@endpush