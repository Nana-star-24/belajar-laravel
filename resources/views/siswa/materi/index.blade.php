@extends('layouts.app')

@section('title', 'Materi - Konekta')
@section('page-title', 'Materi Pembelajaran')

@php
    $totalMateri = $materi->count();

    $materiSelesai = $materi->filter(
        fn ($m) => $m->progress->first()?->selesai ?? false
    )->count();

    $persenProgress = $totalMateri > 0
        ? round(($materiSelesai / $totalMateri) * 100)
        : 0;

    // Warna setiap materi
    $warnaMateri = [
        [
            'header' => 'bg-gradient-to-br from-[#2458B8] to-[#1D478F]',
            'soft' => 'bg-blue-50',
            'icon' => 'text-blue-600',
            'button' => 'bg-[#2458B8] hover:bg-[#1D478F]',
            'text' => 'text-[#2458B8]',
            'border' => 'border-blue-200/80',
            'shadow' => 'hover:shadow-blue-200/50',
        ],
        [
            'header' => 'bg-gradient-to-br from-[#5B3FA6] to-[#453080]',
            'soft' => 'bg-purple-50',
            'icon' => 'text-purple-600',
            'button' => 'bg-[#5B3FA6] hover:bg-[#453080]',
            'text' => 'text-[#5B3FA6]',
            'border' => 'border-purple-200/80',
            'shadow' => 'hover:shadow-purple-200/50',
        ],
        [
            'header' => 'bg-gradient-to-br from-[#167C91] to-[#126276]',
            'soft' => 'bg-cyan-50',
            'icon' => 'text-cyan-600',
            'button' => 'bg-[#167C91] hover:bg-[#126276]',
            'text' => 'text-[#167C91]',
            'border' => 'border-cyan-200/80',
            'shadow' => 'hover:shadow-cyan-200/50',
        ],
        [
            'header' => 'bg-gradient-to-br from-[#354B91] to-[#29396F]',
            'soft' => 'bg-indigo-50',
            'icon' => 'text-indigo-600',
            'button' => 'bg-[#354B91] hover:bg-[#29396F]',
            'text' => 'text-[#354B91]',
            'border' => 'border-indigo-200/80',
            'shadow' => 'hover:shadow-indigo-200/50',
        ],
    ];
@endphp

@section('content')

<div class="space-y-6">

    {{-- ================= HERO / PROGRESS ================= --}}
    <div class="relative overflow-hidden rounded-[2rem] bg-[#182f62] text-white p-6 md:p-8 shadow-xl shadow-blue-950/20">

        {{-- Dekorasi --}}
        <div class="absolute -top-24 -right-20 w-72 h-72 rounded-full bg-white/[0.04]"></div>
        <div class="absolute -bottom-32 right-32 w-80 h-80 rounded-full bg-blue-400/[0.05]"></div>

        <div class="relative z-10">

            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">

                {{-- LEFT --}}
                <div class="flex-1">

                    <div class="flex items-center gap-3 mb-4">

                        <div class="w-12 h-12 rounded-2xl bg-white/10 border border-white/10 flex items-center justify-center">

                            <svg class="w-6 h-6 text-blue-100"
                                 fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24"
                                 stroke-width="1.8">

                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"/>

                            </svg>

                        </div>

                        <div>

                            <p class="text-blue-200 text-xs font-semibold uppercase tracking-[0.15em]">
                                Ruang Belajar
                            </p>

                            <h2 class="text-2xl md:text-3xl font-bold tracking-tight">
                                Materi Pembelajaran
                            </h2>

                        </div>

                    </div>


                    <p class="text-blue-100 text-sm md:text-base max-w-xl leading-relaxed">
                        Jelajahi materi pembelajaran yang telah disiapkan guru dan
                        tingkatkan pemahamanmu sedikit demi sedikit.
                    </p>

                </div>


                {{-- STATISTIK --}}
                <div class="flex gap-3 shrink-0">

                    <div class="bg-white/[0.08] border border-white/10 rounded-2xl px-5 py-4 min-w-[110px]">

                        <p class="text-xs text-blue-200 mb-1">
                            Total Materi
                        </p>

                        <p class="text-2xl font-bold text-white">
                            {{ $totalMateri }}
                        </p>

                    </div>


                    <div class="bg-white/[0.08] border border-white/10 rounded-2xl px-5 py-4 min-w-[110px]">

                        <p class="text-xs text-blue-200 mb-1">
                            Selesai
                        </p>

                        <p class="text-2xl font-bold text-white">
                            {{ $materiSelesai }}
                        </p>

                    </div>

                </div>

            </div>


            {{-- PROGRESS --}}
            <div class="mt-7 pt-5 border-t border-white/10">

                <div class="flex items-center justify-between text-sm mb-2">

                    <div class="flex items-center gap-2">

                        <svg class="w-4 h-4 text-blue-200"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24"
                             stroke-width="2">

                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>

                        </svg>

                        <span class="text-blue-100">
                            Progress belajar
                        </span>

                    </div>

                    <span class="font-bold text-white">
                        {{ $persenProgress }}%
                    </span>

                </div>


                <div class="w-full h-2.5 bg-white/10 rounded-full overflow-hidden">

                    <div
                        class="h-full rounded-full bg-blue-200 transition-all duration-700"
                        style="width: {{ $persenProgress }}%">
                    </div>

                </div>


                <p class="text-xs text-blue-200 mt-2">
                    {{ $materiSelesai }} dari {{ $totalMateri }} materi telah kamu selesaikan.
                </p>

            </div>

        </div>

    </div>


    {{-- ================= HEADER ================= --}}
    <div class="flex items-center justify-between mb-5">

        <div>

            <h3 class="text-lg font-bold text-slate-800">
                Daftar Materi
            </h3>

            <p class="text-sm text-slate-400 mt-1">
                Pilih materi untuk mulai belajar.
            </p>

        </div>


        <div class="hidden sm:flex items-center gap-2 text-xs text-slate-500 bg-white border border-slate-200 rounded-xl px-3 py-2 shadow-sm">

            <svg class="w-4 h-4 text-indigo-500"
                 fill="none"
                 stroke="currentColor"
                 viewBox="0 0 24 24"
                 stroke-width="2">

                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M12 6v6l4 2"/>

                <circle cx="12" cy="12" r="9"/>

            </svg>

            Belajar sesuai kecepatanmu

        </div>

    </div>


    {{-- ================= EMPTY ================= --}}
    @if ($materi->isEmpty())

        <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-12 text-center">

            <div class="w-20 h-20 mx-auto mb-5 rounded-3xl bg-indigo-50 flex items-center justify-center">

                <svg class="w-10 h-10 text-indigo-400"
                     fill="none"
                     stroke="currentColor"
                     viewBox="0 0 24 24"
                     stroke-width="1.5">

                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"/>

                </svg>

            </div>

            <h3 class="font-bold text-slate-700 mb-2">
                Belum Ada Materi
            </h3>

            <p class="text-sm text-slate-400 max-w-sm mx-auto">
                Materi pembelajaran belum tersedia saat ini. Silakan kembali lagi nanti.
            </p>

        </div>


    {{-- ================= MATERI GRID ================= --}}
    @else

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">

            @foreach ($materi as $m)

                @php
                    $selesai = $m->progress->first()?->selesai ?? false;
                    $warna = $warnaMateri[$loop->index % count($warnaMateri)];
                @endphp


                {{-- ================= CARD ================= --}}
                <a
                    href="{{ route('siswa.materi.show', $m) }}"
                    class="group relative bg-white rounded-3xl border {{ $warna['border'] }} overflow-hidden flex flex-col min-h-[340px] transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl {{ $warna['shadow'] }}"
                >

                    {{-- ================= HEADER BERWARNA ================= --}}
                    <div class="relative h-[155px] overflow-hidden {{ $warna['header'] }}">

                        {{-- Dekorasi lingkaran --}}
                        <div class="absolute -right-10 -top-16 w-44 h-44 rounded-full bg-white/10"></div>

                        <div class="absolute -right-5 top-10 w-24 h-24 rounded-full border border-white/10"></div>


                        {{-- Nomor --}}
                        <div class="absolute top-5 left-5 w-11 h-11 rounded-xl bg-white/20 border border-white/25 backdrop-blur-sm flex items-center justify-center text-white font-bold text-sm shadow-sm">

                            {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}

                        </div>


                        {{-- Status --}}
                        <div class="absolute top-5 right-5">

                            @if ($selesai)

                                <span class="inline-flex items-center gap-1.5 text-[11px] font-semibold px-3 py-1.5 rounded-full bg-white/95 text-emerald-600 shadow-sm">

                                    <svg class="w-3.5 h-3.5"
                                         fill="none"
                                         stroke="currentColor"
                                         viewBox="0 0 24 24"
                                         stroke-width="2.5">

                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M5 13l4 4L19 7"/>

                                    </svg>

                                    Selesai

                                </span>

                            @else

                                <span class="inline-flex items-center gap-1.5 text-[11px] font-medium px-3 py-1.5 rounded-full bg-white/95 text-slate-500 shadow-sm">

                                    <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>

                                    Belum

                                </span>

                            @endif

                        </div>


                        {{-- ================= ILUSTRASI JARINGAN ================= --}}
                        <div class="absolute right-5 bottom-4 w-32 h-24 text-white/90">

                            <svg viewBox="0 0 160 120"
                                 fill="none"
                                 xmlns="http://www.w3.org/2000/svg"
                                 class="w-full h-full transition-transform duration-500 group-hover:scale-110 group-hover:rotate-2">

                                {{-- Gelombang sinyal --}}
                                <path d="M92 18C108 18 121 24 132 35"
                                      stroke="currentColor"
                                      stroke-width="3"
                                      stroke-linecap="round"
                                      opacity=".6"/>

                                <path d="M100 28C111 28 120 32 128 40"
                                      stroke="currentColor"
                                      stroke-width="3"
                                      stroke-linecap="round"
                                      opacity=".7"/>


                                {{-- Router --}}
                                <rect x="48" y="48" width="70" height="38" rx="8"
                                      fill="white"
                                      fill-opacity=".18"
                                      stroke="white"
                                      stroke-opacity=".6"
                                      stroke-width="2"/>

                                <rect x="56" y="56" width="54" height="5" rx="2.5"
                                      fill="white"
                                      fill-opacity=".5"/>


                                {{-- Lampu --}}
                                <circle cx="59" cy="75" r="3" fill="white"/>
                                <circle cx="69" cy="75" r="3" fill="white" fill-opacity=".7"/>
                                <circle cx="79" cy="75" r="3" fill="white" fill-opacity=".5"/>


                                {{-- Antena --}}
                                <path d="M65 48V36"
                                      stroke="white"
                                      stroke-width="2"
                                      stroke-linecap="round"/>

                                <path d="M101 48V36"
                                      stroke="white"
                                      stroke-width="2"
                                      stroke-linecap="round"/>


                                {{-- Perangkat kiri --}}
                                <rect x="12" y="70" width="30" height="22" rx="4"
                                      fill="white"
                                      fill-opacity=".16"
                                      stroke="white"
                                      stroke-opacity=".5"
                                      stroke-width="1.5"/>

                                <path d="M18 76H36M18 82H31"
                                      stroke="white"
                                      stroke-opacity=".7"
                                      stroke-width="1.5"
                                      stroke-linecap="round"/>


                                {{-- Perangkat kanan --}}
                                <rect x="124" y="70" width="30" height="22" rx="4"
                                      fill="white"
                                      fill-opacity=".16"
                                      stroke="white"
                                      stroke-opacity=".5"
                                      stroke-width="1.5"/>

                                <path d="M130 76H148M130 82H143"
                                      stroke="white"
                                      stroke-opacity=".7"
                                      stroke-width="1.5"
                                      stroke-linecap="round"/>


                                {{-- Garis koneksi --}}
                                <path d="M42 80H48M118 80H124"
                                      stroke="white"
                                      stroke-opacity=".6"
                                      stroke-width="2"
                                      stroke-linecap="round"/>

                            </svg>

                        </div>


                        {{-- ================= GELOMBANG PUTIH ================= --}}
                        <svg
                            class="absolute bottom-[-1px] left-0 w-full h-14"
                            viewBox="0 0 500 80"
                            preserveAspectRatio="none"
                            fill="white">

                            <path d="M0 55C80 15 150 15 230 42C330 75 410 65 500 25V80H0Z"/>

                        </svg>

                    </div>


                    {{-- ================= CONTENT ================= --}}
                    <div class="px-5 pt-5 flex-1">

                        <p class="text-[10px] font-bold {{ $warna['text'] }} uppercase tracking-[0.12em]">

                            Materi Pembelajaran

                        </p>


                        <h3 class="text-lg font-bold text-slate-800 leading-snug mt-2 {{ $warna['text'] }} transition-colors duration-300">

                            {{ $m->judul }}

                        </h3>


                        @if ($m->kompetensi_dasar)

                            <p class="text-sm text-slate-400 leading-relaxed mt-2 line-clamp-2">

                                {{ $m->kompetensi_dasar }}

                            </p>

                        @else

                            <p class="text-sm text-slate-400 mt-2">

                                Pelajari materi ini untuk meningkatkan pemahamanmu.

                            </p>

                        @endif

                    </div>


                    {{-- ================= FOOTER ================= --}}
                    <div class="mx-5 mt-5 pt-4 pb-5 border-t border-slate-100 flex items-center justify-between">

                        <div class="flex items-center gap-2">

                            @if ($m->video_url)

                                <span class="inline-flex items-center gap-1.5 text-xs font-medium text-rose-500 bg-rose-50 px-2.5 py-1.5 rounded-lg">

                                    <svg class="w-3.5 h-3.5"
                                         fill="currentColor"
                                         viewBox="0 0 24 24">

                                        <path d="M8 5v14l11-7z"/>

                                    </svg>

                                    Video tersedia

                                </span>

                            @else

                                <span class="inline-flex items-center gap-1.5 text-xs text-slate-400">

                                    <svg class="w-4 h-4"
                                         fill="none"
                                         stroke="currentColor"
                                         viewBox="0 0 24 24"
                                         stroke-width="2">

                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 6v6l4 2"/>

                                        <circle cx="12" cy="12" r="9"/>

                                    </svg>

                                    Siap dipelajari

                                </span>

                            @endif

                        </div>


                        {{-- Tombol Buka --}}
                        <div class="inline-flex items-center gap-2 {{ $warna['button'] }} text-white text-xs font-semibold px-4 py-2.5 rounded-full shadow-sm group-hover:shadow-md transition-all duration-300">

                            <span>
                                Buka
                            </span>

                            <svg class="w-3.5 h-3.5 transition-transform duration-300 group-hover:translate-x-1"
                                 fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24"
                                 stroke-width="2">

                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 5l7 7-7 7"/>

                            </svg>

                        </div>

                    </div>


                    {{-- Hover glow --}}
                    <div class="absolute -right-16 -bottom-16 w-40 h-40 {{ $warna['soft'] }} rounded-full blur-3xl opacity-0 group-hover:opacity-100 transition-opacity duration-500 pointer-events-none"></div>

                </a>

            @endforeach

        </div>

    @endif

</div>

@endsection