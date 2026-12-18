@extends('layouts.app')
@section('title', 'Kelola Kuis - Konekta')
@section('page-title', 'Kelola Kuis')

@section('content')

    @php
        $warnaKuis = [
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

                <h2 class="text-2xl md:text-3xl font-bold text-white tracking-tight">Kelola Kuis</h2>

                <p class="text-blue-100/80 text-sm md:text-base mt-2 max-w-xl leading-relaxed">
                    Buat dan pantau kuis untuk mengukur pemahaman siswa di setiap kelas yang kamu ampu.
                </p>
            </div>

            <div class="flex items-center">
                <div class="bg-white/10 backdrop-blur-sm border border-white/10 rounded-2xl px-5 py-4 min-w-[120px]">
                    <p class="text-blue-100/70 text-xs mb-1">Total Kuis</p>
                    <p class="text-2xl font-bold text-white">{{ $kuis->count() }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- ========================================================= --}}
    {{-- HEADER DAFTAR KUIS --}}
    {{-- ========================================================= --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6 animate-fade-up">
        <div>
            <h3 class="text-lg font-bold text-slate-800">Daftar Kuis</h3>
            <p class="text-sm text-slate-400 mt-1">Semua kuis yang kamu buat.</p>
        </div>

        <a href="{{ route('guru.kuis.create') }}"
            class="group inline-flex items-center gap-2 bg-gradient-to-br from-[#1a3266] to-[#315da8]
                   text-white text-sm font-semibold px-4 py-2.5 rounded-xl
                   shadow-lg shadow-blue-900/20 hover:-translate-y-0.5 hover:shadow-xl hover:shadow-blue-900/25
                   transition-all duration-200">
            <svg class="w-4 h-4 group-hover:rotate-90 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
            </svg>
            Kuis Baru
        </a>
    </div>

    {{-- ========================================================= --}}
    {{-- DAFTAR KUIS --}}
    {{-- ========================================================= --}}
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
        @forelse ($kuis as $i => $k)
            @php $warna = $warnaKuis[$i % count($warnaKuis)]; @endphp

            <div class="group relative overflow-hidden bg-white rounded-[22px] border border-slate-100 shadow-sm
                        hover:shadow-xl hover:shadow-slate-200/60 hover:-translate-y-1 transition-all duration-300
                        animate-fade-up stagger-{{ ($i % 5) + 1 }}">

                <div class="absolute -right-10 -top-10 w-32 h-32 rounded-full {{ $warna['blob'] }} group-hover:scale-125 transition-transform duration-500"></div>
                <div class="absolute -right-5 top-16 w-16 h-16 rounded-full {{ $warna['blob'] }} opacity-50"></div>

                <div class="relative p-5">
                    <div class="flex items-start gap-3 mb-4">
                        <div class="w-12 h-12 shrink-0 rounded-2xl bg-gradient-to-br {{ $warna['grad'] }} text-white
                                    flex items-center justify-center shadow-lg shadow-blue-900/10
                                    group-hover:scale-105 transition-transform duration-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3-15H6.75a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 006.75 21h10.5a2.25 2.25 0 002.25-2.25V6.108c0-.484-.179-.95-.503-1.31L16.5 2.25a1.5 1.5 0 00-1.06-.44H9z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.25 2.25v3.75a1.5 1.5 0 001.5 1.5h3.75"/>
                            </svg>
                        </div>

                        <div class="min-w-0">
                            <p class="text-[11px] font-medium text-slate-400 uppercase tracking-wider mb-0.5">Kuis</p>
                            <h4 class="font-bold text-slate-800 text-base truncate">
                                <a href="{{ route('guru.kuis.show', $k) }}" title="Lihat soal"
                                    class="after:absolute after:inset-0 after:content-['']">{{ $k->judul }}</a>
                            </h4>
                        </div>
                    </div>

                    <div class="h-px bg-slate-100 mb-4"></div>

                    <div class="flex items-center justify-between {{ $warna['soft'] }} border border-slate-100 rounded-xl px-3.5 py-2.5">
                        <span class="text-xs font-semibold {{ $warna['text'] }} truncate">
                            {{ $k->kelas->nama_kelas ?? '-' }}
                        </span>
                        <span class="text-[11px] text-slate-500 shrink-0">
                            {{ $k->soal_count }} soal &middot; {{ $k->durasi_menit }} menit
                        </span>
                    </div>

                    <div class="relative z-10 flex items-center justify-between mt-5 pt-4 border-t border-slate-50">
                        <div class="flex items-center gap-4">
                            <a href="{{ route('guru.kuis.rekap', $k) }}"
                                class="text-xs font-semibold {{ $warna['text'] }} hover:underline">
                                Lihat Nilai →
                            </a>
                            <a href="{{ route('guru.kuis.edit', $k) }}" class="text-xs font-semibold text-slate-500 hover:text-slate-700 hover:underline">Edit</a>
                        </div>
                        <form method="POST" action="{{ route('guru.kuis.destroy', $k) }}" onsubmit="return confirm('Hapus kuis ini?')">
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
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3-15H6.75a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 006.75 21h10.5a2.25 2.25 0 002.25-2.25V6.108c0-.484-.179-.95-.503-1.31L16.5 2.25a1.5 1.5 0 00-1.06-.44H9z"/>
                        </svg>
                    </div>

                    <h3 class="text-lg font-bold text-slate-800 mb-2">Belum Ada Kuis</h3>

                    <p class="text-sm text-slate-400 max-w-md mx-auto leading-relaxed mb-6">
                        Kamu belum membuat kuis apa pun. Buat kuis baru untuk mulai menguji pemahaman siswa.
                    </p>

                    <a href="{{ route('guru.kuis.create') }}"
                        class="inline-flex items-center justify-center gap-2 bg-gradient-to-br from-[#1a3266] to-[#315da8]
                               text-white text-sm font-semibold px-5 py-2.5 rounded-xl shadow-lg shadow-blue-900/20
                               hover:-translate-y-0.5 hover:shadow-xl transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                        </svg>
                        Buat Kuis Baru
                    </a>
                </div>
            </div>

        @endforelse
    </div>

@endsection
