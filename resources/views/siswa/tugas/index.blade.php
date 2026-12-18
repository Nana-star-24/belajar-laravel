@extends('layouts.app')

@section('title', 'Tugas - Konekta')
@section('page-title', 'Tugas')

@section('content')
<style>
    /* Penyamaan UI/UX dengan halaman Materi */
    .tkj-page-hero {
        background: #1b376f !important;
        border-radius: 2rem !important;
        padding: 1.75rem 1.5rem !important;
        margin-bottom: 1.5rem !important;
        box-shadow: 0 18px 28px -18px rgba(15, 38, 86, .55) !important;
        min-height: 232px;
    }
    @media (min-width: 768px) {
        .tkj-page-hero { padding: 1.75rem 1.6rem !important; }
    }
    .tkj-page-hero h1, .tkj-page-hero h2 {
        letter-spacing: -.035em !important;
        font-weight: 800 !important;
    }
    .tkj-page-hero p { line-height: 1.55 !important; }
    .tkj-page-hero > div:not(.absolute), .tkj-page-hero .relative { position: relative; z-index: 10; }
    .tkj-page-hero .bg-white\/10, .tkj-page-hero .bg-white\/15 {
        border-color: rgba(255,255,255,.13) !important;
        background: rgba(255,255,255,.09) !important;
    }
    .tkj-page-hero .rounded-full { border-radius: 9999px !important; }
    .tkj-page-hero .rounded-3xl, .tkj-page-hero .rounded-2xl { border-radius: 1rem !important; }
    .tkj-page-hero .text-blue-100 { color: #dbeafe !important; }
    .tkj-page-hero .text-blue-200 { color: #bfdbfe !important; }
    .tkj-page-hero .absolute { pointer-events:none; }
</style>


    {{-- ================= BANNER ATAS FULL WIDTH ================= --}}
    <div class="tkj-page-hero relative overflow-hidden rounded-3xl
                bg-gradient-to-br from-[#182f62]
                p-7 md:p-10 mb-8 text-white shadow-xl">

        {{-- Dekorasi background --}}
        <div class="absolute -right-20 -top-20 w-72 h-72 bg-white/10 rounded-full"></div>
        <div class="absolute right-24 bottom-[-110px] w-64 h-64 bg-blue-300/[0.05] rounded-full"></div>
        <div class="absolute -left-16 bottom-[-90px] w-52 h-52 bg-blue-300/10 rounded-full"></div>

        <div class="relative z-10">

            {{-- Badge --}}
            <div class="inline-flex items-center gap-2
                        px-4 py-2 rounded-full
                        bg-white/15 backdrop-blur-md
                        border border-white/20
                        text-sm font-semibold mb-5">

                <span class="w-2 h-2 rounded-full bg-blue-200"></span>

                Tugas Pembelajaran

            </div>

            {{-- Judul --}}
            <h2 class="text-3xl md:text-4xl font-bold mb-3 leading-tight">
                Selesaikan Tugasmu
            </h2>

            {{-- Deskripsi --}}
            <p class="text-blue-100 text-sm md:text-base
                      max-w-2xl leading-relaxed">

                Kelola dan selesaikan semua tugas yang diberikan oleh guru.
                Pastikan kamu mengumpulkan tugas sebelum batas waktu berakhir.

            </p>

            {{-- Info kecil --}}
            <div class="flex flex-wrap items-center gap-3 mt-7">

                <div class="flex items-center gap-2
                            px-4 py-2.5 rounded-2xl
                            bg-white/10 border border-white/10
                            backdrop-blur-sm">

                    <span class="text-lg">📚</span>

                    <div>
                        <p class="text-xs text-blue-200">
                            Total Tugas
                        </p>

                        <p class="font-bold text-sm">
                            {{ $tugas->count() }} Tugas
                        </p>
                    </div>

                </div>

                <div class="flex items-center gap-2
                            px-4 py-2.5 rounded-2xl
                            bg-white/10 border border-white/10
                            backdrop-blur-sm">

                    <span class="text-lg">⏰</span>

                    <div>
                        <p class="text-xs text-blue-200">
                            Pengingat
                        </p>

                        <p class="font-bold text-sm">
                            Cek Deadline
                        </p>
                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- ================= DAFTAR TUGAS ================= --}}
    <div class="space-y-4">

        @forelse ($tugas as $t)

            @php
                $sub = $t->submission_saya;
                $ditutup = $t->sudahDitutup();
                $sudahKumpul = $sub && $sub->waktu_kumpul;
            @endphp


            <a href="{{ route('siswa.tugas.show', $t) }}"
               class="group relative block overflow-hidden
                      bg-white rounded-3xl shadow-sm
                      border border-slate-100
                      p-5 md:p-6
                      hover:border-blue-200
                      hover:shadow-lg
                      hover:-translate-y-1
                      transition duration-300">

                {{-- Garis dekorasi --}}
                <div class="absolute left-0 top-0 bottom-0 w-1
                            bg-gradient-to-b from-blue-500 via-blue-500 to-purple-500
                            opacity-0 group-hover:opacity-100 transition">
                </div>


                <div class="flex items-start justify-between gap-4">

                    {{-- Bagian kiri --}}
                    <div class="flex items-start gap-4">

                        {{-- Icon --}}
                        <div class="w-12 h-12 md:w-14 md:h-14
                                    shrink-0 rounded-2xl
                                    bg-blue-50
                                    flex items-center justify-center
                                    text-2xl
                                    group-hover:bg-blue-100
                                    transition">

                            📝

                        </div>


                        <div>

                            {{-- Judul + Status --}}
                            <div class="flex flex-wrap items-center gap-2 mb-2">

                                <p class="font-bold text-slate-800
                                          text-base md:text-lg
                                          group-hover:text-[#1D478F]
                                          transition">

                                    {{ $t->judul }}

                                </p>


                                {{-- STATUS --}}
                                @if ($sudahKumpul)

                                    <span class="inline-flex items-center gap-1
                                                 text-xs px-3 py-1
                                                 rounded-full
                                                 bg-green-50
                                                 text-green-600
                                                 font-semibold">

                                        ✓ Sudah Dikumpulkan

                                    </span>

                                @elseif ($ditutup)

                                    <span class="inline-flex items-center gap-1
                                                 text-xs px-3 py-1
                                                 rounded-full
                                                 bg-red-50
                                                 text-red-600
                                                 font-semibold">

                                        ✕ Ditutup

                                    </span>

                                @else

                                    <span class="inline-flex items-center gap-1
                                                 text-xs px-3 py-1
                                                 rounded-full
                                                 bg-amber-50
                                                 text-amber-600
                                                 font-semibold">

                                        ⏳ Belum Dikerjakan

                                    </span>

                                @endif

                            </div>


                            {{-- Deadline --}}
                            <div class="flex items-center gap-2
                                        text-sm text-slate-500">

                                <span class="w-7 h-7 rounded-lg
                                             bg-slate-50
                                             flex items-center justify-center
                                             text-xs">

                                    📅

                                </span>

                                <span>

                                    Deadline:
                                    <span class="font-medium text-slate-600">

                                        {{ $t->deadline->translatedFormat('l, d F Y h:i A') }}

                                    </span>

                                </span>

                            </div>


                            {{-- Nilai --}}
                            @if ($sub && $sub->nilai !== null)

                                <div class="mt-3 inline-flex items-center gap-2
                                            px-3 py-1.5
                                            rounded-xl
                                            bg-blue-50">

                                    <span class="text-sm">
                                        ⭐
                                    </span>

                                    <span class="text-sm
                                                 font-semibold
                                                 text-[#2458B8]">

                                        Nilai: {{ $sub->nilai }}

                                    </span>

                                </div>

                            @endif

                        </div>

                    </div>


                    {{-- Tombol kanan --}}
                    <div class="shrink-0">

                        <div class="w-10 h-10 rounded-xl
                                    bg-slate-50
                                    group-hover:bg-[#2458B8]
                                    text-slate-400
                                    group-hover:text-white
                                    flex items-center justify-center
                                    transition duration-300">

                            <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform"
                                 fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M9 5l7 7-7 7"/>

                            </svg>

                        </div>

                    </div>

                </div>

            </a>

        @empty


            {{-- ================= EMPTY STATE ================= --}}
            <div class="bg-white rounded-3xl
                        shadow-sm border border-slate-100
                        p-12 text-center">

                <div class="w-20 h-20 mx-auto mb-5
                            rounded-3xl
                            bg-blue-50
                            flex items-center justify-center
                            text-4xl">

                    📝

                </div>

                <h3 class="font-bold text-slate-700 text-lg mb-2">
                    Belum Ada Tugas
                </h3>

                <p class="text-sm text-slate-400 max-w-sm mx-auto">
                    Saat ini belum ada tugas yang diberikan oleh guru.
                    Tugas baru akan muncul di halaman ini.
                </p>

            </div>

        @endforelse

    </div>

@endsection