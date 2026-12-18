@extends('layouts.app')
@section('title', 'Kelola Tugas - Konekta')
@section('page-title', 'Kelola Tugas')

@section('content')

    @php
        $warnaTugas = [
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

                <h2 class="text-2xl md:text-3xl font-bold text-white tracking-tight">Kelola Tugas</h2>

                <p class="text-blue-100/80 text-sm md:text-base mt-2 max-w-xl leading-relaxed">
                    Buat, pantau tenggat, dan nilai tugas yang kamu berikan ke kelasmu.
                </p>
            </div>

            <div class="flex items-center">
                <div class="bg-white/10 backdrop-blur-sm border border-white/10 rounded-2xl px-5 py-4 min-w-[120px]">
                    <p class="text-blue-100/70 text-xs mb-1">Total Tugas</p>
                    <p class="text-2xl font-bold text-white">{{ $tugas->count() }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- ========================================================= --}}
    {{-- HEADER DAFTAR TUGAS --}}
    {{-- ========================================================= --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6 animate-fade-up">
        <div>
            <h3 class="text-lg font-bold text-slate-800">Daftar Tugas</h3>
            <p class="text-sm text-slate-400 mt-1">Semua tugas yang kamu buat untuk kelasmu.</p>
        </div>

        <a href="{{ route('guru.tugas.create') }}"
            class="group inline-flex items-center gap-2 bg-gradient-to-br from-[#1a3266] to-[#315da8]
                   text-white text-sm font-semibold px-4 py-2.5 rounded-xl
                   shadow-lg shadow-blue-900/20 hover:-translate-y-0.5 hover:shadow-xl hover:shadow-blue-900/25
                   transition-all duration-200">
            <svg class="w-4 h-4 group-hover:rotate-90 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
            </svg>
            Tugas Baru
        </a>
    </div>

    {{-- ========================================================= --}}
    {{-- DAFTAR TUGAS --}}
    {{-- ========================================================= --}}
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
        @forelse ($tugas as $i => $t)
            @php
                $warna = $warnaTugas[$i % count($warnaTugas)];
                $ditutup = $t->sudahDitutup();
            @endphp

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
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>

                            <div class="min-w-0">
                                <p class="text-[11px] font-medium text-slate-400 uppercase tracking-wider mb-0.5">Tugas</p>
                                <h4 class="font-bold text-slate-800 text-base truncate">{{ $t->judul }}</h4>
                            </div>
                        </div>

                        <span class="shrink-0 text-[11px] font-semibold px-2.5 py-1.5 rounded-full
                                     {{ $ditutup ? 'bg-red-50 text-red-600' : 'bg-emerald-50 text-emerald-600' }}">
                            {{ $ditutup ? 'Ditutup' : 'Terbuka' }}
                        </span>
                    </div>

                    <div class="h-px bg-slate-100 mb-4"></div>

                    <div class="{{ $warna['soft'] }} border border-slate-100 rounded-xl px-3.5 py-2.5 space-y-1">
                        <p class="text-xs font-semibold {{ $warna['text'] }} truncate">{{ $t->kelas->nama_kelas ?? '-' }}</p>
                        <p class="text-[11px] text-slate-500">
                            Deadline: <span class="font-medium text-slate-700">{{ $t->deadline->translatedFormat('d M Y, H:i') }}</span>
                        </p>
                        <p class="text-[11px] text-slate-500">{{ $t->submissions_count }} siswa sudah mengumpulkan</p>
                    </div>

                    @if ($t->buka_paksa)
                        <span class="inline-block mt-3 text-[11px] font-semibold px-2.5 py-1 rounded-full bg-amber-50 text-amber-600">
                            Dibuka manual
                        </span>
                    @endif

                    <div class="flex items-center justify-between mt-5 pt-4 border-t border-slate-50 gap-2 flex-wrap">
                        <div class="flex items-center gap-3">
                            <a href="{{ route('guru.tugas.submissions', $t) }}" class="text-xs font-semibold {{ $warna['text'] }} hover:underline">
                                Lihat &amp; Nilai
                            </a>
                            <a href="{{ route('guru.tugas.edit', $t) }}" class="text-xs font-semibold text-slate-500 hover:text-slate-700">Edit</a>
                        </div>

                        <form method="POST" action="{{ route('guru.tugas.toggle-paksa', $t) }}">
                            @csrf
                            <button type="submit" class="text-xs font-semibold text-slate-500 border border-slate-200 rounded-lg px-2.5 py-1 hover:bg-slate-50 transition-colors">
                                {{ $t->buka_paksa ? 'Tutup Lagi' : 'Buka Kembali' }}
                            </button>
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
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>

                    <h3 class="text-lg font-bold text-slate-800 mb-2">Belum Ada Tugas</h3>

                    <p class="text-sm text-slate-400 max-w-md mx-auto leading-relaxed mb-6">
                        Kamu belum membuat tugas apa pun. Buat tugas baru untuk memberi latihan ke siswa.
                    </p>

                    <a href="{{ route('guru.tugas.create') }}"
                        class="inline-flex items-center justify-center gap-2 bg-gradient-to-br from-[#1a3266] to-[#315da8]
                               text-white text-sm font-semibold px-5 py-2.5 rounded-xl shadow-lg shadow-blue-900/20
                               hover:-translate-y-0.5 hover:shadow-xl transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                        </svg>
                        Buat Tugas Baru
                    </a>
                </div>
            </div>

        @endforelse
    </div>

@endsection
