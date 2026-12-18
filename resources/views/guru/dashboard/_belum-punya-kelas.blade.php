{{-- =========================================================
     DASHBOARD GURU — BELUM PUNYA KELAS  (layar penuh, tanpa sidebar)
     File ini yang diedit kalau mau mengubah tampilan awal guru baru:
     banner "Buat Kelas Baru", stiker melayang, dan 3 kartu fitur.
     Untuk guru yang SUDAH punya kelas lihat:
     guru/dashboard/_punya-kelas.blade.php
     Sidebar disembunyikan oleh layouts/app.blade.php
     ($guruBelumPunyaKelas).
========================================================== --}}

    <style>
        @keyframes melayangA { 0%,100% { transform: translateY(0) rotate(-6deg); } 50% { transform: translateY(-12px) rotate(-3deg); } }
        @keyframes melayangB { 0%,100% { transform: translateY(0) rotate(5deg); } 50% { transform: translateY(-9px) rotate(8deg); } }
        .stiker-a { animation: melayangA 5s ease-in-out infinite; }
        .stiker-b { animation: melayangB 6s ease-in-out infinite; }
        @keyframes berputarPelan { to { transform: rotate(360deg); } }
        .cincin-putar { animation: berputarPelan 40s linear infinite; }
        @keyframes goyang { 0%,100% { transform: translateY(0) rotate(0deg); } 50% { transform: translateY(-14px) rotate(24deg); } }
        .goyang { animation: goyang 6s ease-in-out infinite; }
        @keyframes kedip  { 0%,100% { opacity: .35; transform: scale(.8); } 50% { opacity: 1; transform: scale(1.25); } }
        .kedip  { animation: kedip 2.6s ease-in-out infinite; }
        .garis-kisi { background-image: radial-gradient(rgba(255,255,255,.13) 1px, transparent 1px); background-size: 18px 18px; }
    </style>

    {{-- ========================================================= --}}
    {{-- HERO: BENTO                                               --}}
    {{-- ========================================================= --}}
    <div id="dash-layar" class="md:flex md:flex-col md:h-[calc(100vh-225px)] md:min-h-[360px]">

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 mb-4 md:flex-1 md:min-h-0">

        {{-- Kartu sapaan --}}
        <div class="lg:col-span-12 relative overflow-hidden rounded-[32px] border border-blue-400/30 shadow-2xl shadow-blue-900/30 px-6 md:px-10 py-4 md:py-[1.8vh] animate-fade-up flex flex-col justify-center items-center text-center"
             style="background: radial-gradient(55% 80% at 100% 0%, #2f6bff 0%, transparent 62%), radial-gradient(50% 70% at 0% 100%, #1e40af 0%, transparent 62%), radial-gradient(45% 60% at 70% 110%, #4338ca 0%, transparent 60%), #0e2a6e;">

            <div class="absolute inset-0 garis-kisi opacity-70 pointer-events-none"></div>
            <svg class="absolute -right-24 -top-24 w-[420px] h-[420px] cincin-putar opacity-40 pointer-events-none" viewBox="0 0 200 200" fill="none">
                <circle cx="100" cy="100" r="92" stroke="#93c5fd" stroke-width="1.2" stroke-dasharray="3 7"/>
                <circle cx="100" cy="100" r="68" stroke="#67e8f9" stroke-width="1.2" stroke-dasharray="2 9"/>
            </svg>

            {{-- hiasan: ditempatkan di sisi/tepi, bukan di belakang teks --}}
            <div class="hidden sm:block pointer-events-none">
                <span class="absolute top-6 left-[24%] w-5 h-5 rounded-full bg-sky-300 goyang"></span>
                <span class="absolute bottom-8 left-[15%] w-8 h-8 rounded-xl bg-blue-400 rotate-12 goyang" style="animation-delay:-2s"></span>
                <span class="absolute top-[16%] right-[23%] w-8 h-8 rounded-full border-[5px] border-cyan-300 goyang" style="animation-delay:-4s"></span>
                <span class="absolute bottom-8 right-[27%] w-3.5 h-3.5 rounded-full bg-white/70 goyang" style="animation-delay:-1s"></span>
                <span class="absolute top-4 left-1/2 text-xl text-sky-300 kedip">✦</span>
                <span class="absolute bottom-5 right-[17%] text-lg text-indigo-200 kedip" style="animation-delay:-1.2s">✦</span>
                <span class="absolute top-1/3 left-[10%] text-lg text-cyan-200 kedip" style="animation-delay:-.6s">✦</span>
                <svg class="absolute top-7 right-[31%] w-7 h-7 goyang text-sky-300" style="animation-delay:-3s" viewBox="0 0 24 24" fill="currentColor"><path d="M12 3l10 18H2L12 3z"/></svg>
                <svg class="absolute bottom-12 right-[12%] w-8 h-8 goyang text-white/70" style="animation-delay:-5s" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round"><path d="M12 4v16M4 12h16"/></svg>
                <svg class="absolute bottom-3 left-[43%] w-20 h-5 text-sky-300 opacity-80" viewBox="0 0 96 24" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round"><path d="M3 14c8-12 14 12 22 0s14 12 22 0 14 12 22 0 14 12 22 0"/></svg>
            </div>

            {{-- stiker melayang di kiri & kanan (khusus belum punya kelas) --}}
            @php
                $stikerKiri = [
                    ['📘', 'Materi',        'bg-blue-600',   'stiker-a', 'ml-0'],
                    ['📊', 'Progres Siswa', 'bg-cyan-600',   'stiker-b', 'ml-9'],
                    ['💬', 'Diskusi',       'bg-blue-700',   'stiker-a', 'ml-0'],
                ];
                $stikerKanan = [
                    ['📝', 'Tugas & Kuis',  'bg-sky-600',    'stiker-b', 'mr-0'],
                    ['🏆', 'Nilai',         'bg-indigo-600', 'stiker-a', 'mr-9'],
                    ['📅', 'Kalender',      'bg-indigo-700', 'stiker-b', 'mr-0'],
                ];
            @endphp
            <div class="hidden xl:flex flex-col items-start gap-4 absolute left-8 2xl:left-16 top-1/2 -translate-y-1/2 origin-left [@media(max-height:700px)]:scale-[.85] pointer-events-none">
                @foreach ($stikerKiri as $st)
                    <div class="{{ $st[4] }}">
                        <div class="{{ $st[3] }} flex items-center gap-2.5 bg-white rounded-2xl pl-2 pr-4 py-2 shadow-lg shadow-blue-900/30">
                            <span class="w-9 h-9 rounded-xl {{ $st[2] }} flex items-center justify-center text-base">{{ $st[0] }}</span>
                            <span class="text-sm font-extrabold text-slate-800 whitespace-nowrap">{{ $st[1] }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="hidden xl:flex flex-col items-end gap-4 absolute right-8 2xl:right-16 top-1/2 -translate-y-1/2 origin-right [@media(max-height:700px)]:scale-[.85] pointer-events-none">
                @foreach ($stikerKanan as $st)
                    <div class="{{ $st[4] }}">
                        <div class="{{ $st[3] }} flex items-center gap-2.5 bg-white rounded-2xl pl-2 pr-4 py-2 shadow-lg shadow-blue-900/30">
                            <span class="w-9 h-9 rounded-xl {{ $st[2] }} flex items-center justify-center text-base">{{ $st[0] }}</span>
                            <span class="text-sm font-extrabold text-slate-800 whitespace-nowrap">{{ $st[1] }}</span>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="relative w-full max-w-4xl flex flex-col items-center">
                <h1 class="font-black tracking-tight text-white leading-[1.04]" style="font-size: min(clamp(1.8rem, 7.2vh, 4rem), 8vw); text-wrap: balance;">
                    Kelola Kelas Lebih Mudah. <span class="bg-gradient-to-r from-sky-300 via-cyan-200 to-white bg-clip-text text-transparent"></span>
                </h1>

                <p class="max-w-xl mx-auto text-blue-100/90 leading-relaxed" style="margin-top: clamp(.4rem, 1.6vh, 1rem); font-size: clamp(.8rem, 2.1vh, 1.1rem);">
                Satu platform untuk mengelola kelas, materi, tugas, dan memantau perkembangan belajar siswa
                </p>

                <div class="flex flex-wrap items-center justify-center gap-3" style="margin-top: clamp(.6rem, 2.2vh, 1.4rem);">
                    <a href="{{ route('guru.kelas.create') }}" onclick="bukaModalKelas(event)"
                       class="group inline-flex items-center gap-2 rounded-full bg-white text-blue-800 font-bold text-sm pl-7 pr-2 py-2 shadow-[0_10px_40px_-8px_rgba(147,197,253,.55)] hover:-translate-y-0.5 transition">
                        Buat Kelas Baru
                        <span class="w-9 h-9 rounded-full bg-blue-600 text-white flex items-center justify-center text-xl leading-none transition group-hover:rotate-90">+</span>
                    </a>

                    <a href="{{ route('guru.kelas.gabung') }}" onclick="bukaModalGabung(event)"
                       class="group inline-flex items-center gap-2.5 rounded-full h-[52px] px-7 bg-white/10 text-white font-bold text-sm ring-1 ring-inset ring-white/45 backdrop-blur hover:bg-white/20 hover:-translate-y-0.5 transition">
                        <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9"/>
                        </svg>
                        Gabung Kelas
                    </a>
                </div>
            </div>
        </div>

    </div>

        {{-- ========================================================= --}}
        {{-- BELUM PUNYA KELAS                                         --}}
        {{-- ========================================================= --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach ([
                ['📘', 'Materi & Perangkat Ajar', 'Unggah materi, RPP, dan modul ajar untuk setiap kelas.', 'from-blue-600 to-indigo-800', 'shadow-blue-400/40'],
                ['📝', 'Tugas, Kuis & Asesmen', 'Buat tugas dan kuis dengan penilaian otomatis.', 'from-sky-600 to-blue-800', 'shadow-sky-400/40'],
                ['📊', 'Progres & Nilai Siswa', 'Pantau perkembangan belajar dan rekap nilai.', 'from-blue-700 to-blue-900', 'shadow-blue-400/40'],
            ] as $i => $f)
                <div class="group relative overflow-hidden rounded-[28px] bg-gradient-to-br {{ $f[3] }} text-white shadow-xl {{ $f[4] }} px-5 py-[18px] hover-lift animate-fade-up stagger-{{ $i + 1 }} flex items-center gap-4">
                    <div class="absolute -right-6 -top-8 w-28 h-28 rounded-full bg-white/10"></div>
                    <div class="absolute right-12 -bottom-10 w-20 h-20 rounded-full bg-white/5"></div>
                    <div class="relative w-14 h-14 shrink-0 rounded-2xl bg-white/25 backdrop-blur flex items-center justify-center text-[28px] {{ $i % 2 ? 'stiker-b' : 'stiker-a' }}">{{ $f[0] }}</div>
                    <div class="relative min-w-0">
                        <p class="text-[17px] font-extrabold leading-snug [text-shadow:0_1px_3px_rgba(0,10,60,.45)]">{{ $f[1] }}</p>
                        <p class="mt-0.5 text-[13.5px] font-semibold text-white leading-snug [text-shadow:0_1px_3px_rgba(0,10,60,.45)]">{{ $f[2] }}</p>
                    </div>
                </div>
            @endforeach
        </div>

    </div>{{-- /layar penuh --}}

    {{-- Pas satu layar: tinggi dihitung dari header & footer yang sebenarnya, jadi tidak ada scroll --}}
    <script>
    (function () {
        var w = document.getElementById('dash-layar');
        if (!w) return;

        function atur() {
            if (window.innerWidth < 768) { w.style.height = ''; return; }

            var atas   = w.getBoundingClientRect().top + window.pageYOffset;
            var footer = document.querySelector('footer');
            var main   = w.closest('main');
            var bawahMain = main ? (parseFloat(getComputedStyle(main).paddingBottom) || 0) : 0;
            var tinggi = window.innerHeight - atas - (footer ? footer.offsetHeight : 0) - bawahMain;

            w.style.height = Math.max(tinggi, 360) + 'px';

            // cadangan: kalau halaman masih lebih tinggi dari layar, pangkas selisihnya
            var lebih = document.documentElement.scrollHeight - window.innerHeight;
            if (lebih > 0) w.style.height = Math.max(w.offsetHeight - lebih, 360) + 'px';
        }

        atur();
        window.addEventListener('load', atur);
        window.addEventListener('resize', atur);
    })();
    </script>