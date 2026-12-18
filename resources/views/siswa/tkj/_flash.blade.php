{{--
  Card notifikasi persegi di tengah layar (mis. sesudah "Tandai selesai") untuk Jalur Belajar TKJ.
  Pasang DI DALAM wrapper bertema (style="{{ $tema['css'] }}") supaya warnanya ikut mata pelajaran
  lewat --m-primary, --m-dark, --m-soft, --m-accent.
  Halaman pemakai wajib punya @section('flash-kustom', '1') agar banner hijau bawaan layout tidak dobel.
  Memakai (kalau ada): $materi, $berikutnya, $rMateri dari halaman materi.
--}}
@if (session('success'))
    @php
        $bagian = preg_split('/(?<=[.!])\s+/', trim(session('success')), -1, PREG_SPLIT_NO_EMPTY);
        $kalimatPertama = rtrim(array_shift($bagian) ?? 'Berhasil', '.');
        $selesaiBaca = stripos($kalimatPertama, 'selesai') !== false;
        $judulKartu = $selesaiBaca ? 'Materi selesai!' : $kalimatPertama;
        $subKartu = $selesaiBaca && isset($materi) ? $materi->judul : null;
        $lanjut = (isset($berikutnya) && $berikutnya && isset($rMateri)) ? $berikutnya : null;
        // arah percikan di sekeliling ikon
        $percik = [[-92,-70],[-48,-104],[0,-112],[48,-104],[92,-70],[-108,-12],[108,-12],[-84,48],[84,48],[-30,70],[30,70]];
    @endphp
    <style>
        .tf-latar { background:rgba(15,23,42,.58); -webkit-backdrop-filter:blur(4px); backdrop-filter:blur(4px); animation:tfLatar .25s ease-out both; }
        .tf-kartu { width:min(21rem, calc(100vw - 2rem)); aspect-ratio:1/1; background:#fff; box-shadow:0 30px 70px rgba(15,23,42,.45); animation:tfMuncul .5s cubic-bezier(.2,1.35,.45,1) both; }
        .tf-kartu::before { content:""; position:absolute; inset:0 0 auto 0; height:48%; z-index:0;
            background: radial-gradient(80% 90% at 50% 0%, var(--m-accent), transparent 72%), linear-gradient(180deg, var(--m-soft), #fff); }
        .tf-isi { position:relative; z-index:1; }
        .tf-lingkar { position:relative; width:5.25rem; height:5.25rem; }
        .tf-ikon { position:relative; z-index:2; width:100%; height:100%; border-radius:999px; display:flex; align-items:center; justify-content:center; color:#fff;
            background:linear-gradient(135deg, var(--m-dark), var(--m-primary)); box-shadow:0 12px 26px -6px var(--m-primary); animation:tfBesar .55s .12s cubic-bezier(.2,1.6,.4,1) both; }
        .tf-cincin { position:absolute; inset:0; border-radius:999px; border:3px solid var(--m-primary); opacity:0; animation:tfCincin 1.3s .35s ease-out 2; }
        .tf-centang { stroke-dasharray:32; stroke-dashoffset:32; animation:tfGambar .45s .5s ease-out forwards; }
        .tf-percik { position:absolute; left:50%; top:50%; width:.55rem; height:.55rem; margin:-.275rem 0 0 -.275rem; border-radius:2px; opacity:0; z-index:1;
            animation:tfPercik .9s .45s cubic-bezier(.2,.8,.3,1) forwards; }
        .tf-chip { background:var(--m-soft); color:var(--m-dark); }
        .tf-utama { background:linear-gradient(135deg, var(--m-dark), var(--m-primary)); }
        .tf-utama:hover { filter:brightness(1.1); }
        .tf-utama:focus-visible, .tf-kedua:focus-visible { outline:3px solid var(--m-accent); outline-offset:2px; }
        .tf-kedua { color:var(--m-primary); }
        .tf-kedua:hover { background:var(--m-soft); }
        .tf-keluar .tf-kartu { animation:tfKeluar .22s ease-in forwards; }
        .tf-keluar.tf-latar { animation:tfLatarKeluar .22s ease-in forwards; }
        @keyframes tfLatar { from { opacity:0; } to { opacity:1; } }
        @keyframes tfLatarKeluar { to { opacity:0; } }
        @keyframes tfMuncul { from { opacity:0; transform:translateY(18px) scale(.82); } to { opacity:1; transform:none; } }
        @keyframes tfKeluar { to { opacity:0; transform:translateY(10px) scale(.94); } }
        @keyframes tfBesar { from { transform:scale(0); } to { transform:scale(1); } }
        @keyframes tfGambar { to { stroke-dashoffset:0; } }
        @keyframes tfCincin { 0% { opacity:.55; transform:scale(1); } 100% { opacity:0; transform:scale(1.9); } }
        @keyframes tfPercik { 0% { opacity:1; transform:translate(0,0) scale(.4) rotate(0); } 100% { opacity:0; transform:translate(var(--x), var(--y)) scale(1) rotate(200deg); } }
        @media (prefers-reduced-motion: reduce) {
            .tf-latar, .tf-kartu, .tf-ikon, .tf-cincin, .tf-percik, .tf-keluar .tf-kartu, .tf-keluar.tf-latar { animation:none !important; }
            .tf-centang { animation:none; stroke-dashoffset:0; } .tf-percik, .tf-cincin { display:none; }
        }
    </style>

    <div id="tf-flash" class="tf-latar fixed inset-0 z-[80] flex items-center justify-center p-4">
        <div class="tf-kartu relative flex flex-col items-center justify-center overflow-hidden rounded-[28px] px-6 py-7 text-center" role="alertdialog" aria-modal="true" aria-labelledby="tf-judul">
            <div class="tf-isi flex w-full flex-col items-center">
                <div class="tf-lingkar" aria-hidden="true">
                    <span class="tf-cincin"></span>
                    @foreach ($percik as $i => [$x, $y])
                        <span class="tf-percik" style="--x:{{ $x }}px; --y:{{ $y }}px; background:{{ $i % 3 === 0 ? 'var(--m-primary)' : ($i % 3 === 1 ? 'var(--m-accent)' : '#fbbf24') }}; animation-delay:{{ .45 + ($i % 4) * .04 }}s"></span>
                    @endforeach
                    <div class="tf-ikon">
                        <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"><path class="tf-centang" d="M5 12.75l4.5 4.5L19 7"/></svg>
                    </div>
                </div>

                <h2 id="tf-judul" class="mt-4 text-2xl font-extrabold leading-tight tracking-tight text-slate-900">{{ $judulKartu }}</h2>
                @if ($subKartu)
                    <p class="mt-1 line-clamp-2 text-sm leading-snug text-slate-500">{{ $subKartu }}</p>
                @endif

                @if (count($bagian))
                    <div class="mt-3 flex flex-wrap justify-center gap-1.5">
                        @foreach ($bagian as $baris)
                            <span class="tf-chip rounded-full px-3 py-1 text-xs font-extrabold leading-snug">{{ $baris }}</span>
                        @endforeach
                    </div>
                @endif

                <div class="mt-5 flex w-full flex-col gap-2">
                    @if ($lanjut)
                        <a href="{{ $rMateri($lanjut->id) }}" id="tf-utama" class="tf-utama flex w-full items-center justify-center gap-2 rounded-xl px-4 py-3 text-sm font-bold text-white shadow-lg shadow-slate-900/10 transition active:scale-[.98]">
                            Materi berikutnya
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                        </a>
                        <button type="button" id="tf-tutup" class="tf-kedua w-full rounded-xl px-4 py-2.5 text-sm font-bold transition">Tutup</button>
                    @else
                        <button type="button" id="tf-tutup" class="tf-utama w-full rounded-xl px-4 py-3 text-sm font-bold text-white shadow-lg shadow-slate-900/10 transition active:scale-[.98]">Lanjut</button>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <script>
        (function () {
            const latar = document.getElementById('tf-flash');
            const fokusAwal = document.activeElement;
            const tutup = () => {
                if (latar.classList.contains('tf-keluar')) return;
                latar.classList.add('tf-keluar');
                setTimeout(() => { latar.remove(); try { fokusAwal && fokusAwal.focus && fokusAwal.focus(); } catch (e) {} document.removeEventListener('keydown', tekan); }, 230);
            };
            const tekan = e => { if (e.key === 'Escape') tutup(); };
            document.getElementById('tf-tutup').addEventListener('click', tutup);
            latar.addEventListener('click', e => { if (e.target === latar) tutup(); });
            document.addEventListener('keydown', tekan);
            (document.getElementById('tf-utama') || document.getElementById('tf-tutup')).focus({preventScroll: true});
        })();
    </script>
@endif