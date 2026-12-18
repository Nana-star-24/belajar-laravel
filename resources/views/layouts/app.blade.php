<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Konekta')</title>
    <link rel="stylesheet" href="{{ asset('css/tailwind.css') }}?v={{ @filemtime(public_path('css/tailwind.css')) }}">
    <script src="https://unpkg.com/@lottiefiles/dotlottie-wc@0.9.4/dist/dotlottie-wc.js" type="module"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Space+Grotesk:wght@700&display=swap" rel="stylesheet">
    <style>
        html { font-size: 17px; scroll-behavior: smooth; -webkit-text-size-adjust: 100%; }
        body { font-family: 'Inter', sans-serif; }

        /* ================= RESPONSIF ================= */
        /* HP kecil: skala font sedikit lebih ringkas supaya konten muat */
        @media (max-width: 480px) { html { font-size: 16px; } }

        /* Cegah halaman bergeser ke samping (clip tidak merusak position: sticky) */
        html, body { max-width: 100%; overflow-x: clip; }
        main img, main video, main iframe, main canvas { max-width: 100%; }
        main pre { overflow-x: auto; max-width: 100%; }
        main { overflow-wrap: break-word; }

        /* Sidebar menjadi laci geser di layar < md */
        @media (max-width: 767.98px) {
            #sidebar {
                transform: translateX(-100%);
                visibility: hidden;
                transition: transform .3s cubic-bezier(.22,1,.36,1), visibility 0s linear .3s;
            }
            body.menu-terbuka #sidebar {
                transform: translateX(0);
                visibility: visible;
                transition: transform .3s cubic-bezier(.22,1,.36,1), visibility 0s;
            }
            body.menu-terbuka { overflow: hidden; }
        }
        @media (prefers-reduced-motion: reduce) {
            #sidebar { transition: none !important; }
        }

        /* ================= ANIMASI GLOBAL ================= */
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes popIn { from { opacity: 0; transform: scale(.94) translateY(-6px); } to { opacity: 1; transform: scale(1) translateY(0); } }
        @keyframes floatY { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-6px); } }
        @keyframes pulseGlow { 0%, 100% { box-shadow: 0 0 0 0 rgba(99,102,241,.35); } 50% { box-shadow: 0 0 0 10px rgba(99,102,241,0); } }
        @keyframes ringGlow { 0%, 100% { box-shadow: 0 0 0 0 rgba(99,102,241,.45); } 50% { box-shadow: 0 0 0 6px rgba(99,102,241,0); } }
        @keyframes shimmer { 0% { background-position: -400px 0; } 100% { background-position: 400px 0; } }
        @keyframes spinSlow { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
        @keyframes bounceSoft { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-3px); } }
        @keyframes wave { 0%, 100% { transform: rotate(0deg); } 20% { transform: rotate(14deg); } 40% { transform: rotate(-8deg); } 60% { transform: rotate(14deg); } 80% { transform: rotate(0deg); } }

        .animate-fade-up { opacity: 0; animation: fadeInUp .55s cubic-bezier(.22,1,.36,1) forwards; }
        .animate-fade-in { opacity: 0; animation: fadeIn .4s ease forwards; }
        .animate-pop-in { animation: popIn .18s cubic-bezier(.22,1,.36,1) both; }
        .animate-float { animation: floatY 3.2s ease-in-out infinite; }
        .animate-pulse-glow { animation: pulseGlow 2.4s ease-in-out infinite; }
        .animate-ring-glow { animation: ringGlow 2.2s ease-in-out infinite; }
        .animate-wave { display: inline-block; transform-origin: 70% 70%; animation: wave 2.2s ease-in-out infinite; }
        .animate-bounce-soft { animation: bounceSoft 1.6s ease-in-out infinite; }

        .stagger-1 { animation-delay: .04s; } .stagger-2 { animation-delay: .09s; }
        .stagger-3 { animation-delay: .14s; } .stagger-4 { animation-delay: .19s; }
        .stagger-5 { animation-delay: .24s; } .stagger-6 { animation-delay: .29s; }
        .stagger-7 { animation-delay: .34s; } .stagger-8 { animation-delay: .39s; }
        .stagger-9 { animation-delay: .44s; } .stagger-10 { animation-delay: .49s; }

        .hover-lift { transition: transform .28s cubic-bezier(.22,1,.36,1), box-shadow .28s ease, border-color .28s ease; }
        .hover-lift:hover { transform: translateY(-4px); box-shadow: 0 16px 32px -12px rgba(30,41,59,.14); }

        .skeleton { position: relative; overflow: hidden; background: #eef0f4; }
        .skeleton::after {
            content: ''; position: absolute; inset: 0;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,.75), transparent);
            background-size: 400px 100%; animation: shimmer 1.4s infinite;
        }

        /* Lottie sebagai background dekoratif */
        .lottie-bg {
            position: absolute;
            pointer-events: none;
            user-select: none;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800">

    @php
        $guruBelumPunyaKelas = auth()->check()
            && auth()->user()->role === 'guru'
            && ! auth()->user()->pengampu()->exists();
    @endphp

    <div class="flex min-h-screen">

        @if (! $guruBelumPunyaKelas)
        {{-- SIDEBAR --}}
        <aside id="sidebar" aria-label="Menu utama" class="fixed inset-y-0 left-0 z-50 flex flex-col w-72 max-w-[85vw] md:max-w-none md:sticky md:top-0 md:inset-y-auto md:z-auto md:h-screen md:self-start md:w-64 bg-gradient-to-b from-[#12244a] via-[#1a3266] to-[#254a91] border-r border-white/10 shrink-0 shadow-2xl md:shadow-none">
            <div class="px-6 py-5 flex items-center gap-2.5 border-b border-white/10">
                {{-- logo: ikon monitor + "Konekta" (sama seperti di halaman register) --}}
                <div class="flex items-center gap-3 min-w-0">
                    <svg class="w-[34px] h-[34px] shrink-0" width="34" height="34" viewBox="0 0 200 200" aria-hidden="true"><rect width="200" height="200" rx="44" fill="#0B1F3A" stroke="#2DD4BF" stroke-width="6"/><path d="M65 45V155M65 100L140 45M65 100L140 155" fill="none" stroke="#2DD4BF" stroke-width="16" stroke-linecap="round"/><g fill="#FFFFFF" stroke="none"><circle cx="65" cy="45" r="16"/><circle cx="65" cy="155" r="16"/><circle cx="140" cy="45" r="16"/><circle cx="140" cy="155" r="16"/></g><circle cx="65" cy="100" r="20" fill="#FBBF24" stroke="none"/></svg>
                    <span class="leading-none font-bold text-white whitespace-nowrap" style="font-size:29px; font-family:'Space Grotesk','Inter',sans-serif; letter-spacing:-0.6px;">Konekta</span>
                </div>
                <button type="button" onclick="tutupMenu()" aria-label="Tutup menu"
                    class="md:hidden ml-auto -mr-2 w-10 h-10 rounded-lg text-indigo-100 hover:bg-white/10 flex items-center justify-center transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto overscroll-contain">
                @php $role = auth()->user()->role; @endphp

                <a href="{{ route($role . '.dashboard') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition
                    {{ request()->routeIs($role . '.dashboard') ? 'bg-white text-[#16305e] shadow-sm' : 'hover:bg-white/10 text-indigo-100' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    Dashboard
                </a>

                <p class="px-3 pt-3 pb-1 text-[11px] font-semibold text-indigo-300/70 uppercase tracking-wider">Pembelajaran</p>

                @if ($role === 'siswa')
                    <a href="{{ route('siswa.ruang-kelas.index') }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition
                        {{ request()->routeIs('siswa.ruang-kelas.*', 'siswa.mapel.*', 'siswa.materi.*', 'siswa.kelas.*', 'siswa.kuis.*', 'siswa.tugas.*') ? 'bg-white text-[#16305e] shadow-sm' : 'hover:bg-white/10 text-indigo-100' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"/></svg>
                        Ruang Kelas
                    </a>
                    <a href="{{ route('siswa.tkj.index') }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition
                        {{ request()->routeIs('siswa.tkj.*') ? 'bg-white text-[#16305e] shadow-sm' : 'hover:bg-white/10 text-indigo-100' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0112 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 013 12c0-1.605.42-3.113 1.157-4.418"/></svg>
                        Jalur Belajar TKJ
                    </a>
                    <a href="{{ route('siswa.rekap-nilai.index') }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition
                        {{ request()->routeIs('siswa.rekap-nilai.*') ? 'bg-white text-[#16305e] shadow-sm' : 'hover:bg-white/10 text-indigo-100' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        Rekap Nilai
                    </a>
                    <a href="{{ route('siswa.pusat-simulasi.index') }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition
                        {{ request()->routeIs('siswa.pusat-simulasi.*', 'siswa.simulasi.*', 'siswa.simulasi-guru.*', 'siswa.crimping.*', 'siswa.perakitan.*') ? 'bg-white text-[#16305e] shadow-sm' : 'hover:bg-white/10 text-indigo-100' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                        Simulasi
                    </a>

                    <a href="{{ route('siswa.arena.index') }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition
                        {{ request()->routeIs('siswa.arena.*') ? 'bg-white text-[#16305e] shadow-sm' : 'hover:bg-white/10 text-indigo-100' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Arena Game
                    </a>

                    <a href="{{ route('siswa.unduhan.index') }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition
                        {{ request()->routeIs('siswa.unduhan.*') ? 'bg-white text-[#16305e] shadow-sm' : 'hover:bg-white/10 text-indigo-100' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5 5-5M12 15V3"/></svg>
                        Unduhan
                    </a>
                @else
                    <a href="{{ route('guru.kelas.index') }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition
                        {{ request()->routeIs('guru.kelas.*', 'guru.materi.*', 'guru.tugas.*', 'guru.kuis.*') ? 'bg-white text-[#16305e] shadow-sm' : 'hover:bg-white/10 text-indigo-100' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/></svg>
                        Kelola Kelas
                    </a>
                    <a href="{{ route('guru.tkj.index') }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition
                        {{ request()->routeIs('guru.tkj.*') ? 'bg-white text-[#16305e] shadow-sm' : 'hover:bg-white/10 text-indigo-100' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0112 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 013 12c0-1.605.42-3.113 1.157-4.418"/></svg>
                        Kelola Mapel
                    </a>
                    <a href="{{ route('guru.siswa.index') }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition
                        {{ request()->routeIs('guru.siswa.*') ? 'bg-white text-[#16305e] shadow-sm' : 'hover:bg-white/10 text-indigo-100' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m5-1.13a4 4 0 100-8 4 4 0 000 8zm6-1a3 3 0 10-3-3m-8 3a3 3 0 11-3-3"/></svg>
                        Kelola Siswa
                    </a>
                    <a href="{{ route('guru.rekap-nilai.index') }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition
                        {{ request()->routeIs('guru.rekap-nilai.*') ? 'bg-white text-[#16305e] shadow-sm' : 'hover:bg-white/10 text-indigo-100' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        Rekap Nilai
                    </a>
                    <a href="{{ route('guru.simulasi-ai.index') }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition
                        {{ request()->routeIs('guru.simulasi.*', 'guru.simulasi-ai.*', 'guru.crimping.*', 'guru.perakitan.*') ? 'bg-white text-[#16305e] shadow-sm' : 'hover:bg-white/10 text-indigo-100' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                        Simulasi
                    </a>
                    
                @endif

                <p class="px-3 pt-3 pb-1 text-[11px] font-semibold text-indigo-300/70 uppercase tracking-wider">Lainnya</p>

                <a href="{{ route('diskusi.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition
                    {{ request()->routeIs('diskusi.*') ? 'bg-white text-[#16305e] shadow-sm' : 'hover:bg-white/10 text-indigo-100' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8-1.181 0-2.303-.2-3.328-.564L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                    Diskusi
                </a>

                <a href="{{ route('profile.edit') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition
                    {{ request()->routeIs('profile.*') ? 'bg-white text-[#16305e] shadow-sm' : 'hover:bg-white/10 text-indigo-100' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    Profil
                </a>
            </nav>

            <div class="p-3 pb-[max(0.75rem,env(safe-area-inset-bottom))] space-y-3">
                <div class="hidden md:block relative rounded-2xl bg-white text-[#12244a] p-4 overflow-hidden hover-lift shadow-lg shadow-black/20">
                    <div class="relative z-10 flex items-center gap-2 mb-1">
                        <span class="w-12 h-12 rounded-lg bg-indigo-50 text-[#254a91] flex items-center justify-center shrink-0 overflow-hidden">
                            <dotlottie-wc
                                src="https://lottie.host/ef2cf71d-01cb-4729-8e61-32421999f2ff/70nVf4SrbD.lottie"
                                autoplay loop
                                style="width: 150%; height: 150%;">
                            </dotlottie-wc>
                        </span>
                        <p class="font-semibold text-sm">Butuh Bantuan?</p>
                    </div>
                    <p class="relative z-10 text-xs text-slate-500 mb-3">Tanya asisten bantuan atau hubungi admin.</p>
                    <button type="button" data-buka-bantuan aria-haspopup="dialog" class="relative z-10 w-full flex items-center justify-center gap-1.5 text-center bg-gradient-to-br from-[#1a3266] to-[#254a91] text-white text-xs font-semibold rounded-lg py-2 hover:brightness-110 transition-all duration-200 hover:gap-2.5 group">
                        Pusat Bantuan
                        <svg class="w-3.5 h-3.5 transition-transform duration-200 group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </button>
                </div>

                <button type="button" onclick="bukaModalLogout()"
                    class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-red-300 hover:bg-white/10 transition">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    Logout
                </button>
            </div>
        </aside>

        {{-- Latar gelap untuk laci menu (hanya HP) --}}
        <div id="sidebar-backdrop" onclick="tutupMenu()" class="hidden fixed inset-0 z-[45] bg-slate-900/50 backdrop-blur-sm md:hidden"></div>
        @endif

        {{-- MAIN --}}
        <div class="flex-1 flex flex-col min-w-0">

            {{-- TOPBAR --}}
            <header class="bg-white border-b border-slate-100 px-3 sm:px-4 md:px-8 py-3 md:py-4 flex items-center justify-between gap-2 sticky top-0 z-20">
                <div class="flex items-center gap-2 sm:gap-3 min-w-0">
                    @if (! $guruBelumPunyaKelas)
                    <button type="button" id="tombol-menu" onclick="bukaMenu()" aria-label="Buka menu" aria-controls="sidebar" aria-expanded="false"
                        class="md:hidden -ml-1 w-10 h-10 shrink-0 rounded-lg text-slate-600 hover:bg-slate-100 active:bg-slate-200 flex items-center justify-center transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    @endif
                    <h1 class="text-lg font-semibold text-slate-800 truncate">@yield('page-title', 'Dashboard')</h1>
                </div>

                <div class="flex items-center gap-1.5 sm:gap-5 shrink-0">
                    <div class="sm:relative">
                        <button type="button" onclick="toggleDropdownNotifikasi()" aria-label="Notifikasi" class="inline-flex text-slate-400 hover:text-slate-600 relative p-2 sm:p-1">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" /></svg>
                            <span id="badge-notifikasi" class="absolute top-0 right-0 w-5 h-5 rounded-full bg-red-500 text-white text-xs font-semibold flex items-center justify-center {{ ($jumlahNotifikasi ?? 0) > 0 ? '' : 'hidden' }}">{{ $jumlahNotifikasi ?? 0 }}</span>
                        </button>

                        <div id="dropdown-notifikasi" class="hidden fixed inset-x-3 top-[4.25rem] sm:absolute sm:inset-x-auto sm:top-auto sm:right-0 sm:mt-3 sm:w-80 bg-white rounded-2xl shadow-xl border border-slate-100 z-30 overflow-hidden">
                            <div class="flex items-center justify-between px-4 py-3 border-b border-slate-100">
                                <p class="font-semibold text-base text-slate-800">Notifikasi</p>
                            </div>

                            <div id="daftar-notifikasi-dropdown" class="max-h-80 overflow-y-auto divide-y divide-slate-50">
                                @forelse (($notifikasiTerbaru ?? []) as $notif)
                                    <form method="POST" action="{{ route('notifikasi.baca', $notif) }}">
                                        @csrf
                                        <button type="submit" class="w-full text-left px-4 py-3 hover:bg-slate-50 transition item-notifikasi {{ $notif->sudahDibaca() ? '' : 'bg-indigo-50/50' }}">
                                            <p class="text-sm font-medium text-slate-800 flex items-center gap-2">
                                                @if (! $notif->sudahDibaca())
                                                    <span class="w-1.5 h-1.5 rounded-full bg-indigo-600 shrink-0 titik-belum-dibaca"></span>
                                                @endif
                                                {{ $notif->judul }}
                                            </p>
                                            <p class="text-xs text-slate-500 mt-0.5 line-clamp-2">{{ $notif->pesan }}</p>
                                            <p class="text-[11px] text-slate-400 mt-1">{{ $notif->created_at->diffForHumans() }}</p>
                                        </button>
                                    </form>
                                @empty
                                    <p class="px-4 py-6 text-center text-sm text-slate-400">Belum ada notifikasi.</p>
                                @endforelse
                            </div>

                            <a href="{{ route('notifikasi.index') }}" class="block text-center text-xs font-medium text-indigo-600 py-3 border-t border-slate-100 hover:bg-slate-50">
                                Lihat semua notifikasi
                            </a>
                        </div>
                    </div>

                    <div class="hidden sm:block w-px h-8 bg-slate-100"></div>

                    <button type="button" onclick="bukaModalLogout()"
                        aria-label="Keluar" class="{{ $guruBelumPunyaKelas ? '' : 'md:hidden' }} text-red-500 hover:bg-red-50 p-2 rounded-lg transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    </button>

                    <a href="{{ route('profile.edit') }}" aria-label="Profil" class="w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center font-semibold text-base sm:text-lg shrink-0 overflow-hidden">
                        @if (auth()->user()->avatarUrl())
                            <img src="{{ auth()->user()->avatarUrl() }}" alt="Foto profil" class="w-full h-full object-cover">
                        @else
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        @endif
                    </a>
                    <div class="hidden sm:block text-base">
                        <p class="font-semibold text-slate-700 leading-tight">{{ auth()->user()->name }}</p>
                        <p class="text-slate-400 text-sm capitalize leading-tight">{{ auth()->user()->role }}</p>
                    </div>
                </div>
            </header>

            <main class="flex-1 p-4 md:p-8">
                @if (session('success') && ! $__env->hasSection('flash-kustom'))
                    <div class="mb-6 p-3 rounded-lg bg-green-50 border border-green-200 text-green-700 text-sm">
                        {{ session('success') }}
                    </div>
                @endif
                @if ($errors->any())
                    <div class="mb-6 p-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>

            <footer class="px-4 md:px-8 py-5 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-400">
                <p>&copy; {{ date('Y') }} Konekta. All rights reserved.</p>
                <p>Dibuat dengan ❤️ untuk pendidikan Indonesia.</p>
            </footer>
        </div>
    </div>

    @stack('scripts')

    {{-- CHATBOT BANTUAN (siswa & guru) --}}
    @include('partials.bantuan-bot')

    {{-- MODAL KONFIRMASI LOGOUT --}}
    <div id="modal-logout" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm" onclick="tutupModalLogout()"></div>

        <div class="relative bg-white rounded-2xl shadow-xl w-full max-w-sm p-6 text-center">
            <div class="w-14 h-14 mx-auto rounded-full bg-red-50 flex items-center justify-center mb-4">
                <svg class="w-7 h-7 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
            </div>

            <h3 class="text-lg font-bold text-slate-800 mb-1">Yakin mau keluar?</h3>
            <p class="text-sm text-slate-500 mb-6">Kamu perlu login lagi untuk masuk ke dashboard.</p>

            <div class="grid grid-cols-2 gap-3">
                <button type="button" onclick="tutupModalLogout()"
                    class="py-2.5 rounded-xl border border-slate-300 text-slate-700 font-medium text-sm hover:bg-slate-50 transition">
                    Batal
                </button>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full py-2.5 rounded-xl bg-red-500 text-white font-medium text-sm hover:bg-red-600 transition">
                        Ya, Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        /* ==================== MENU LACI (HP) ==================== */
        function bukaMenu() {
            document.body.classList.add('menu-terbuka');
            document.getElementById('sidebar-backdrop')?.classList.remove('hidden');
            document.getElementById('tombol-menu')?.setAttribute('aria-expanded', 'true');
        }
        function tutupMenu() {
            document.body.classList.remove('menu-terbuka');
            document.getElementById('sidebar-backdrop')?.classList.add('hidden');
            document.getElementById('tombol-menu')?.setAttribute('aria-expanded', 'false');
        }
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape') tutupMenu(); });
        // Tutup laci saat pindah halaman lewat menu, atau saat layar dilebarkan ke desktop
        document.querySelectorAll('#sidebar nav a, #sidebar [data-buka-bantuan]').forEach(function (a) { a.addEventListener('click', tutupMenu); });
        window.matchMedia('(min-width: 768px)').addEventListener('change', function (e) { if (e.matches) tutupMenu(); });

        function bukaModalLogout() {
            tutupMenu();
            document.getElementById('modal-logout').classList.remove('hidden');
        }
        function tutupModalLogout() {
            document.getElementById('modal-logout').classList.add('hidden');
        }

        function toggleDropdownNotifikasi() {
            const dropdown = document.getElementById('dropdown-notifikasi');
            const sedangTertutup = dropdown.classList.contains('hidden');
            dropdown.classList.toggle('hidden');

            // Begitu dropdown dibuka, langsung tandai semua notifikasi sebagai dibaca
            if (sedangTertutup) {
                tandaiSemuaNotifikasiDibaca();
            }
        }

        function tandaiSemuaNotifikasiDibaca() {
            const badge = document.getElementById('badge-notifikasi');
            if (badge && badge.classList.contains('hidden')) {
                return; // sudah tidak ada yang belum dibaca
            }

            fetch('{{ route('notifikasi.baca-semua') }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                },
            }).catch(() => {});

            // Update tampilan langsung tanpa perlu reload halaman
            if (badge) {
                badge.classList.add('hidden');
            }
            document.querySelectorAll('#daftar-notifikasi-dropdown .item-notifikasi').forEach(function (el) {
                el.classList.remove('bg-indigo-50/50');
            });
            document.querySelectorAll('#daftar-notifikasi-dropdown .titik-belum-dibaca').forEach(function (el) {
                el.remove();
            });
        }

        document.addEventListener('click', function (e) {
            const dropdown = document.getElementById('dropdown-notifikasi');
            const tombol = e.target.closest('button[onclick="toggleDropdownNotifikasi()"]');
            if (! dropdown.contains(e.target) && ! tombol) {
                dropdown.classList.add('hidden');
            }
        });

        /* ==================== ANGKA COUNT-UP ==================== */
        function animasiCountUp(el) {
            const target = parseFloat(el.dataset.countup);
            if (isNaN(target)) return;
            const desimal = el.dataset.countup.includes('.') ? 1 : 0;
            const durasi = 900;
            const mulai = performance.now();

            function langkah(sekarang) {
                const progress = Math.min((sekarang - mulai) / durasi, 1);
                const eased = 1 - Math.pow(1 - progress, 3);
                el.textContent = (target * eased).toFixed(desimal);
                if (progress < 1) requestAnimationFrame(langkah);
                else el.textContent = target.toFixed(desimal);
            }
            requestAnimationFrame(langkah);
        }

        const observerCountUp = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animasiCountUp(entry.target);
                    observerCountUp.unobserve(entry.target);
                }
            });
        }, { threshold: 0.4 });

        document.querySelectorAll('[data-countup]').forEach(el => observerCountUp.observe(el));
    </script>

</body>
</html>