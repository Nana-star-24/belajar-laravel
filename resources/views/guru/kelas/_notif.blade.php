{{--
  Card notifikasi persegi di tengah layar untuk halaman dalam kelas guru
  (sesudah menambah Materi / RPP / Modul Ajar / Asesmen Formatif / Asesmen Sumatif).
  Tiap jenis punya warna dan ikon sendiri (sama dengan warna kategori di dashboard guru).
  Dipasang di guru/kelas/show.blade.php SETELAH blok PHP yang mendefinisikan $daftarTab.
  Halaman pemakai wajib punya section flash-kustom (nilai 1) agar banner hijau layout tidak dobel.
  Memakai: $tab, $daftarTab, $jumlah, $pengampu.
--}}
@if (session('success'))
    @php
        $pesanNk = trim(session('success'));
        $tema = [
            'materi'     => ['#2563EB', '#1E3A8A', '#EFF6FF', '#BFDBFE'],
            'rpp'        => ['#0284C7', '#075985', '#F0F9FF', '#BAE6FD'],
            'modul-ajar' => ['#7C3AED', '#4C1D95', '#F5F3FF', '#DDD6FE'],
            'formatif'   => ['#059669', '#064E3B', '#ECFDF5', '#A7F3D0'],
            'sumatif'    => ['#4F46E5', '#312E81', '#EEF2FF', '#C7D2FE'],
            'forum'      => ['#DB2777', '#831843', '#FDF2F8', '#FBCFE8'],
        ];
        $ikonNk = [
            'materi' => 'M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z',
            'rpp' => 'M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z',
            'modul-ajar' => 'M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0118 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25',
            'formatif' => 'M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10',
            'sumatif' => 'M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z',
            'forum' => 'M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 01-.825-.242m9.345-8.334a2.126 2.126 0 00-.476-.095 48.64 48.64 0 00-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0011.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155',
        ];
        [$wUtama, $wGelap, $wLembut, $wAksen] = $tema[$tab] ?? $tema['materi'];
        $pathNk = $ikonNk[$tab] ?? $ikonNk['materi'];
        $labelNk = $daftarTab[$tab] ?? 'Data';

        $tambahNk = (bool) preg_match('/(ditambahkan|dibuat|dikirim)/i', $pesanNk);
        $kalimatNk = rtrim(preg_split('/(?<=[.!])\s+/', $pesanNk, -1, PREG_SPLIT_NO_EMPTY)[0] ?? $pesanNk, '.');
        $judulNk = $tambahNk ? $labelNk . ' ditambahkan!'
            : (stripos($pesanNk, 'diperbarui') !== false ? 'Perubahan tersimpan!'
            : (stripos($pesanNk, 'dihapus') !== false ? 'Berhasil dihapus' : $kalimatNk));
        $subNk = ($judulNk === $kalimatNk) ? null : $pesanNk;
        $totalNk = isset($jumlah[$tab]) ? (int) $jumlah[$tab] : null;

        $urlTambahNk = null;
        if ($tambahNk) {
            $urlTambahNk = match ($tab) {
                'materi'              => route('guru.materi.create', ['pengampu' => $pengampu->id]),
                'rpp', 'modul-ajar'   => route('guru.kelas.perangkat.create', [$pengampu, 'jenis' => $tab === 'rpp' ? 'rpp' : 'modul_ajar']),
                'formatif', 'sumatif' => route('guru.kuis.create', ['pengampu' => $pengampu->id, 'jenis' => $tab]),
                default               => null,
            };
        }
        $percikNk = [[-92,-70],[-48,-104],[0,-112],[48,-104],[92,-70],[-108,-12],[108,-12],[-84,48],[84,48],[-30,70],[30,70]];
    @endphp
    <style>
        .nk-latar { background:rgba(15,23,42,.58); -webkit-backdrop-filter:blur(4px); backdrop-filter:blur(4px); animation:nkLatar .25s ease-out both; }
        .nk-kartu { width:min(21rem, calc(100vw - 2rem)); aspect-ratio:1/1; background:#fff; box-shadow:0 30px 70px rgba(15,23,42,.45); animation:nkMuncul .5s cubic-bezier(.2,1.35,.45,1) both; }
        .nk-kartu::before { content:""; position:absolute; inset:0 0 auto 0; height:48%; z-index:0;
            background: radial-gradient(80% 90% at 50% 0%, var(--n-aksen), transparent 72%), linear-gradient(180deg, var(--n-lembut), #fff); }
        .nk-isi { position:relative; z-index:1; }
        .nk-lingkar { position:relative; width:5.25rem; height:5.25rem; }
        .nk-ikon { position:relative; z-index:2; width:100%; height:100%; border-radius:999px; display:flex; align-items:center; justify-content:center; color:#fff;
            background:linear-gradient(135deg, var(--n-gelap), var(--n-utama)); box-shadow:0 12px 26px -6px var(--n-utama); animation:nkBesar .55s .12s cubic-bezier(.2,1.6,.4,1) both; }
        .nk-lencana { position:absolute; z-index:3; right:-.35rem; bottom:-.2rem; width:1.9rem; height:1.9rem; border-radius:999px; background:#10b981; color:#fff; border:3px solid #fff;
            display:flex; align-items:center; justify-content:center; box-shadow:0 6px 14px rgba(16,185,129,.45); animation:nkBesar .45s .6s cubic-bezier(.2,1.8,.4,1) both; }
        .nk-centang { stroke-dasharray:32; stroke-dashoffset:32; animation:nkGambar .35s .8s ease-out forwards; }
        .nk-cincin { position:absolute; inset:0; border-radius:999px; border:3px solid var(--n-utama); opacity:0; animation:nkCincin 1.3s .35s ease-out 2; }
        .nk-percik { position:absolute; left:50%; top:50%; width:.55rem; height:.55rem; margin:-.275rem 0 0 -.275rem; border-radius:2px; opacity:0; z-index:1;
            animation:nkPercik .9s .45s cubic-bezier(.2,.8,.3,1) forwards; }
        .nk-chip { background:var(--n-lembut); color:var(--n-gelap); }
        .nk-utama { background:linear-gradient(135deg, var(--n-gelap), var(--n-utama)); }
        .nk-utama:hover { filter:brightness(1.1); }
        .nk-utama:focus-visible, .nk-kedua:focus-visible { outline:3px solid var(--n-aksen); outline-offset:2px; }
        .nk-kedua { color:var(--n-utama); }
        .nk-kedua:hover { background:var(--n-lembut); }
        .nk-keluar .nk-kartu { animation:nkKeluar .22s ease-in forwards; }
        .nk-keluar.nk-latar { animation:nkLatarKeluar .22s ease-in forwards; }
        @keyframes nkLatar { from { opacity:0; } to { opacity:1; } }
        @keyframes nkLatarKeluar { to { opacity:0; } }
        @keyframes nkMuncul { from { opacity:0; transform:translateY(18px) scale(.82); } to { opacity:1; transform:none; } }
        @keyframes nkKeluar { to { opacity:0; transform:translateY(10px) scale(.94); } }
        @keyframes nkBesar { from { transform:scale(0); } to { transform:scale(1); } }
        @keyframes nkGambar { to { stroke-dashoffset:0; } }
        @keyframes nkCincin { 0% { opacity:.55; transform:scale(1); } 100% { opacity:0; transform:scale(1.9); } }
        @keyframes nkPercik { 0% { opacity:1; transform:translate(0,0) scale(.4) rotate(0); } 100% { opacity:0; transform:translate(var(--x), var(--y)) scale(1) rotate(200deg); } }
        @media (prefers-reduced-motion: reduce) {
            .nk-latar, .nk-kartu, .nk-ikon, .nk-lencana, .nk-cincin, .nk-percik, .nk-keluar .nk-kartu, .nk-keluar.nk-latar { animation:none !important; }
            .nk-centang { animation:none; stroke-dashoffset:0; } .nk-percik, .nk-cincin { display:none; }
        }
    </style>

    <div id="nk-flash" class="nk-latar fixed inset-0 z-[80] flex items-center justify-center p-4"
         style="--n-utama:{{ $wUtama }}; --n-gelap:{{ $wGelap }}; --n-lembut:{{ $wLembut }}; --n-aksen:{{ $wAksen }};">
        <div class="nk-kartu relative flex flex-col items-center justify-center overflow-hidden rounded-[28px] px-6 py-7 text-center" role="alertdialog" aria-modal="true" aria-labelledby="nk-judul">
            <div class="nk-isi flex w-full flex-col items-center">
                <div class="nk-lingkar" aria-hidden="true">
                    <span class="nk-cincin"></span>
                    @foreach ($percikNk as $i => [$x, $y])
                        <span class="nk-percik" style="--x:{{ $x }}px; --y:{{ $y }}px; background:{{ $i % 3 === 0 ? 'var(--n-utama)' : ($i % 3 === 1 ? 'var(--n-aksen)' : '#fbbf24') }}; animation-delay:{{ .45 + ($i % 4) * .04 }}s"></span>
                    @endforeach
                    <div class="nk-ikon">
                        <svg class="h-9 w-9" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $pathNk }}"/></svg>
                    </div>
                    <span class="nk-lencana">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"><path class="nk-centang" d="M5 12.75l4.5 4.5L19 7"/></svg>
                    </span>
                </div>

                <h2 id="nk-judul" class="mt-4 text-2xl font-extrabold leading-tight tracking-tight text-slate-900">{{ $judulNk }}</h2>
                @if ($subNk)
                    <p class="mt-1 line-clamp-3 text-sm leading-snug text-slate-500">{{ $subNk }}</p>
                @endif
                @if ($totalNk !== null)
                    <span class="nk-chip mt-3 rounded-full px-3 py-1 text-xs font-extrabold leading-snug">{{ $totalNk }} {{ $labelNk }} di kelas ini</span>
                @endif

                <div class="mt-5 flex w-full flex-col gap-2">
                    <button type="button" id="nk-tutup" class="nk-utama w-full rounded-xl px-4 py-3 text-sm font-bold text-white shadow-lg shadow-slate-900/10 transition active:scale-[.98]">Oke</button>
                    @if ($urlTambahNk)
                        <a href="{{ $urlTambahNk }}" class="nk-kedua w-full rounded-xl px-4 py-2.5 text-sm font-bold transition">+ Tambah lagi</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <script>
        (function () {
            const latar = document.getElementById('nk-flash');
            const fokusAwal = document.activeElement;
            const tekan = e => { if (e.key === 'Escape') tutup(); };
            const tutup = () => {
                if (latar.classList.contains('nk-keluar')) return;
                latar.classList.add('nk-keluar');
                document.removeEventListener('keydown', tekan);
                setTimeout(() => { latar.remove(); try { fokusAwal && fokusAwal.focus && fokusAwal.focus(); } catch (e) {} }, 230);
            };
            document.getElementById('nk-tutup').addEventListener('click', tutup);
            latar.addEventListener('click', e => { if (e.target === latar) tutup(); });
            document.addEventListener('keydown', tekan);
            document.getElementById('nk-tutup').focus({preventScroll: true});
        })();
    </script>
@endif