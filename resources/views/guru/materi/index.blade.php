@extends('layouts.app')
@section('title', 'Kelola Materi - Konekta')
@section('page-title', 'Kelola Materi')

@section('content')

    @php
        $warnaMateri = [
            ['grad' => 'from-[#1a3266] to-[#315da8]', 'soft' => 'bg-blue-50', 'text' => 'text-blue-600', 'blob' => 'bg-blue-300/20'],
            ['grad' => 'from-sky-500 to-blue-700', 'soft' => 'bg-sky-50', 'text' => 'text-sky-600', 'blob' => 'bg-sky-300/20'],
            ['grad' => 'from-emerald-500 to-teal-700', 'soft' => 'bg-emerald-50', 'text' => 'text-emerald-600', 'blob' => 'bg-emerald-300/20'],
            ['grad' => 'from-amber-400 to-orange-600', 'soft' => 'bg-amber-50', 'text' => 'text-amber-600', 'blob' => 'bg-amber-300/20'],
            ['grad' => 'from-violet-500 to-purple-700', 'soft' => 'bg-violet-50', 'text' => 'text-violet-600', 'blob' => 'bg-violet-300/20'],
        ];
    @endphp

    {{-- ========================================================= --}}
    {{-- HERO HEADER --}}
    {{-- ========================================================= --}}
    <div class="relative overflow-hidden rounded-[26px] mb-7
                bg-gradient-to-br from-[#142b5c] via-[#1a3975] to-[#2b5aa4]
                px-6 py-7 md:px-8 md:py-8
                shadow-xl shadow-blue-950/10
                animate-fade-up">

        <div class="absolute -right-16 -top-20 w-64 h-64 rounded-full bg-white/10"></div>
        <div class="absolute right-20 -bottom-24 w-48 h-48 rounded-full bg-blue-300/10"></div>
        <div class="absolute left-1/2 -top-20 w-32 h-32 rounded-full bg-white/5"></div>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
            <div>
                <div class="inline-flex items-center gap-2 bg-white/10 border border-white/10 text-blue-100 text-xs font-medium px-3 py-1.5 rounded-full mb-3">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                    Ruang Kerja Guru
                </div>

                <h2 class="text-2xl md:text-3xl font-bold text-white tracking-tight">Kelola Materi</h2>

                <p class="text-blue-100/80 text-sm md:text-base mt-2 max-w-xl leading-relaxed">
                    Susun dan bagikan materi pembelajaran untuk mendukung proses belajar siswa di kelasmu.
                </p>
            </div>

            <div class="flex items-center">
                <div class="bg-white/10 backdrop-blur-sm border border-white/10 rounded-2xl px-5 py-4 min-w-[120px]">
                    <p class="text-blue-100/70 text-xs mb-1">Total Materi</p>
                    <p class="text-2xl font-bold text-white">{{ $materi->count() }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- ========================================================= --}}
    {{-- HEADER DAFTAR MATERI --}}
    {{-- ========================================================= --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6 animate-fade-up">
        <div>
            <h3 class="text-lg font-bold text-slate-800">Daftar Materi</h3>
            <p class="text-sm text-slate-400 mt-1">Semua materi yang kamu buat untuk kelasmu.</p>
        </div>

        <a href="{{ route('guru.materi.create') }}"
            class="group inline-flex items-center gap-2 bg-gradient-to-br from-[#1a3266] to-[#315da8]
                   text-white text-sm font-semibold px-4 py-2.5 rounded-xl
                   shadow-lg shadow-blue-900/20 hover:-translate-y-0.5 hover:shadow-xl hover:shadow-blue-900/25
                   transition-all duration-200">
            <svg class="w-4 h-4 group-hover:rotate-90 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
            </svg>
            Materi Baru
        </a>
    </div>

    {{-- ========================================================= --}}
    {{-- DAFTAR MATERI --}}
    {{-- ========================================================= --}}
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
        @forelse ($materi as $i => $m)
            @php $warna = $warnaMateri[$i % count($warnaMateri)]; @endphp

            <div class="group relative overflow-hidden bg-white rounded-[22px] border border-slate-100 shadow-sm
                        hover:shadow-xl hover:shadow-slate-200/60 hover:-translate-y-1 transition-all duration-300
                        animate-fade-up stagger-{{ ($i % 5) + 1 }}">

                <div class="absolute -right-10 -top-10 w-32 h-32 rounded-full {{ $warna['blob'] }} group-hover:scale-125 transition-transform duration-500"></div>
                <div class="absolute -right-5 top-16 w-16 h-16 rounded-full {{ $warna['blob'] }} opacity-50"></div>

                <div class="relative p-5">
                    <div class="flex items-start justify-between gap-3 mb-4">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-12 h-12 shrink-0 rounded-2xl bg-gradient-to-br {{ $warna['grad'] }} text-white
                                        flex items-center justify-center shadow-lg shadow-blue-900/10
                                        group-hover:scale-105 transition-transform duration-300">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"/>
                                </svg>
                            </div>

                            <div class="min-w-0">
                                <p class="text-[11px] font-medium text-slate-400 uppercase tracking-wider mb-0.5">Materi</p>
                                <h4 class="font-bold text-slate-800 text-base truncate">{{ $m->judul }}</h4>
                            </div>
                        </div>

                        <span class="shrink-0 text-[11px] font-semibold px-2.5 py-1.5 rounded-full
                                     {{ $m->status === 'publish' ? 'bg-emerald-50 text-emerald-600' : 'bg-slate-100 text-slate-500' }}">
                            {{ ucfirst($m->status) }}
                        </span>
                    </div>

                    <div class="h-px bg-slate-100 mb-4"></div>

                    <p class="text-xs text-slate-400 leading-relaxed line-clamp-2 min-h-[2rem]">
                        {{ $m->kompetensi_dasar }}
                    </p>

                    <div class="flex items-center gap-2 mt-3 flex-wrap">
                        @if ($m->lampiran_count > 0)
                            <span class="text-[11px] font-semibold px-2.5 py-1 rounded-full {{ $warna['soft'] }} {{ $warna['text'] }}">
                                📎 {{ $m->lampiran_count }} file
                            </span>
                        @endif
                        @if ($m->video_url)
                            <span class="text-[11px] font-semibold px-2.5 py-1 rounded-full bg-purple-50 text-purple-600">
                                🎬 Video
                            </span>
                        @endif
                    </div>

                    <div class="flex items-center justify-between mt-5 pt-4 border-t border-slate-50">
                        <div class="flex items-center gap-3">
                            <a href="{{ route('guru.materi.show', $m) }}" class="text-xs font-semibold text-slate-500 hover:text-slate-700 transition-colors">Lihat</a>
                            <a href="{{ route('guru.materi.edit', $m) }}" class="text-xs font-semibold {{ $warna['text'] }} hover:underline">Edit</a>
                        </div>
                        <form method="POST" action="{{ route('guru.materi.destroy', $m) }}" onsubmit="return confirm('Hapus materi ini beserta semua filenya?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs font-semibold text-red-500 hover:underline">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>

        @empty

            {{-- ================================================= --}}
            {{-- EMPTY STATE --}}
            {{-- ================================================= --}}
            <div class="col-span-full relative overflow-hidden bg-white rounded-[26px] border border-slate-100 shadow-sm p-10 md:p-14 text-center animate-fade-up">
                <div class="absolute -top-20 -right-20 w-52 h-52 rounded-full bg-blue-50"></div>
                <div class="absolute -bottom-24 -left-20 w-52 h-52 rounded-full bg-slate-50"></div>

                <div class="relative">
                    <div class="w-20 h-20 mx-auto rounded-[24px] bg-gradient-to-br from-blue-50 to-indigo-100 flex items-center justify-center mb-5 animate-float">
                        <svg class="w-9 h-9 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"/>
                        </svg>
                    </div>

                    <h3 class="text-lg font-bold text-slate-800 mb-2">Belum Ada Materi</h3>

                    <p class="text-sm text-slate-400 max-w-md mx-auto leading-relaxed mb-6">
                        Kamu belum membuat materi apa pun. Buat materi baru untuk mulai membagikan bahan ajar ke siswa.
                    </p>

                    <a href="{{ route('guru.materi.create') }}"
                        class="inline-flex items-center justify-center gap-2 bg-gradient-to-br from-[#1a3266] to-[#315da8]
                               text-white text-sm font-semibold px-5 py-2.5 rounded-xl shadow-lg shadow-blue-900/20
                               hover:-translate-y-0.5 hover:shadow-xl transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                        </svg>
                        Buat Materi Baru
                    </a>
                </div>
            </div>

        @endforelse
    </div>

@endsection
