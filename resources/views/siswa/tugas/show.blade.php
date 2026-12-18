@extends('layouts.app')
@section('title', $tugas->judul . ' - Konekta')
@section('page-title', 'Detail Tugas')

@section('content')

```
@php
    $ditutup = $tugas->sudahDitutup();
@endphp


{{-- ================= TOMBOL KEMBALI ================= --}}
<a href="{{ route('siswa.tugas.index') }}"
   class="group inline-flex items-center gap-3 mb-6">

    <div class="w-11 h-11 rounded-2xl
                bg-white border border-slate-200 shadow-sm
                flex items-center justify-center
                text-slate-500
                group-hover:bg-indigo-600
                group-hover:text-white
                group-hover:border-indigo-600
                group-hover:-translate-x-1
                transition-all duration-300">

        <svg class="w-5 h-5"
             fill="none"
             stroke="currentColor"
             viewBox="0 0 24 24">

            <path stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M15 19l-7-7 7-7"/>

        </svg>

    </div>

    <div>
        <p class="text-xs text-slate-400">
            Kembali
        </p>

        <p class="text-sm font-semibold text-slate-700 group-hover:text-indigo-600 transition">
            Daftar Tugas
        </p>
    </div>

</a>


{{-- ================= HEADER TUGAS ================= --}}
<div class="relative overflow-hidden rounded-3xl
            bg-gradient-to-br from-indigo-600 via-blue-700 to-purple-800
            p-7 md:p-10 mb-6 text-white shadow-xl">

    {{-- Dekorasi --}}
    <div class="absolute -right-20 -top-20 w-80 h-80 bg-white/10 rounded-full"></div>

    <div class="absolute right-24 bottom-[-100px]
                w-64 h-64 bg-purple-300/20 rounded-full"></div>

    <div class="absolute -left-20 bottom-[-100px]
                w-60 h-60 bg-blue-300/10 rounded-full"></div>


    <div class="relative z-10">

        {{-- Badge --}}
        <div class="flex flex-wrap items-center gap-3 mb-6">

            <span class="inline-flex items-center gap-2
                         px-4 py-2 rounded-full
                         bg-white/15 backdrop-blur-md
                         border border-white/20
                         text-xs font-semibold">

                <span class="text-base">📝</span>

                Detail Tugas

            </span>


            @if ($ditutup)

                <span class="inline-flex items-center gap-2
                             px-4 py-2 rounded-full
                             bg-red-400/20
                             border border-red-200/30
                             text-red-100
                             text-xs font-semibold">

                    🔒 Pengumpulan Ditutup

                </span>

            @else

                <span class="inline-flex items-center gap-2
                             px-4 py-2 rounded-full
                             bg-green-400/20
                             border border-green-200/30
                             text-green-100
                             text-xs font-semibold">

                    ● Masih Dibuka

                </span>

            @endif

        </div>


        {{-- Judul --}}
        <h2 class="text-3xl md:text-4xl font-bold
                   leading-tight mb-4 max-w-3xl">

            {{ $tugas->judul }}

        </h2>


        {{-- Deadline --}}
        <div class="inline-flex items-center gap-3
                    px-4 py-3 rounded-2xl
                    bg-white/10 backdrop-blur-sm
                    border border-white/10">

            <div class="w-10 h-10 rounded-xl
                        bg-white/15
                        flex items-center justify-center
                        text-lg">

                📅

            </div>

            <div>

                <p class="text-xs text-indigo-200 mb-1">
                    Batas Pengumpulan
                </p>

                <p class="text-sm font-semibold text-white">

                    {{ $tugas->deadline->translatedFormat('l, d F Y \p\u\k\u\l h:i A') }}

                </p>

            </div>

        </div>

    </div>

</div>


{{-- ================= ALERT DEADLINE ================= --}}
@if ($ditutup)

    <div class="mb-6 p-5 rounded-2xl
                bg-red-50 border border-red-100
                flex items-start gap-4">

        <div class="w-11 h-11 shrink-0
                    rounded-xl bg-red-100
                    flex items-center justify-center
                    text-xl">

            ⏰

        </div>

        <div>

            <p class="font-bold text-red-700 mb-1">
                Waktu Pengumpulan Sudah Berakhir
            </p>

            <p class="text-sm text-red-600 leading-relaxed">
                Waktu pengumpulan tugas ini sudah berakhir.
                Hubungi gurumu jika kamu membutuhkan perpanjangan waktu.
            </p>

        </div>

    </div>

@endif


{{-- ================= DESKRIPSI ================= --}}
@if ($tugas->deskripsi)

    <div class="bg-white rounded-3xl
                shadow-sm border border-slate-100
                p-6 md:p-8 mb-6">

        <div class="flex items-center gap-4 mb-6">

            <div class="w-12 h-12 rounded-2xl
                        bg-indigo-50
                        flex items-center justify-center
                        text-xl">

                📖

            </div>

            <div>

                <h3 class="font-bold text-slate-800 text-lg">
                    Instruksi Tugas
                </h3>

                <p class="text-xs text-slate-400 mt-1">
                    Baca instruksi berikut sebelum mengerjakan
                </p>

            </div>

        </div>


        <div class="text-slate-600 leading-8 whitespace-pre-line">

            {{ $tugas->deskripsi }}

        </div>

    </div>

@endif


{{-- ================= NILAI ================= --}}
@if ($submission->exists && $submission->nilai !== null)

    <div class="mb-6 rounded-3xl overflow-hidden
                bg-gradient-to-r from-indigo-50 to-blue-50
                border border-indigo-100">

        <div class="p-6 flex flex-col md:flex-row
                    md:items-center gap-5">

            <div class="w-16 h-16 shrink-0 rounded-2xl
                        bg-indigo-600 text-white
                        flex items-center justify-center
                        text-2xl shadow-lg">

                ⭐

            </div>


            <div class="flex-1">

                <p class="text-sm text-indigo-500 font-medium mb-1">
                    Hasil Penilaian
                </p>

                <p class="text-2xl font-bold text-indigo-700">
                    Nilai kamu: {{ $submission->nilai }}
                </p>

            </div>


            @if ($submission->komentar_guru)

                <div class="md:max-w-sm
                            bg-white/70 rounded-2xl
                            px-4 py-3 border border-white">

                    <p class="text-xs font-bold text-indigo-500 mb-1">
                        💬 Komentar Guru
                    </p>

                    <p class="text-sm text-slate-600">
                        {{ $submission->komentar_guru }}
                    </p>

                </div>

            @endif

        </div>

    </div>

@endif


{{-- ================= FORM PENGUMPULAN ================= --}}
<div class="bg-white rounded-3xl
            shadow-sm border border-slate-100
            overflow-hidden">

    {{-- Header Form --}}
    <div class="px-6 md:px-8 py-6
                border-b border-slate-100
                flex items-center gap-4">

        <div class="w-12 h-12 rounded-2xl
                    bg-blue-50
                    flex items-center justify-center
                    text-xl">

            📤

        </div>

        <div>

            <h3 class="font-bold text-slate-800 text-lg">
                Pengumpulan Tugas
            </h3>

            <p class="text-xs text-slate-400 mt-1">
                Masukkan jawaban atau link hasil tugas kamu
            </p>

        </div>

    </div>


    <form method="POST"
          action="{{ route('siswa.tugas.submit', $tugas) }}"
          class="p-6 md:p-8 space-y-6">

        @csrf


        {{-- Jawaban --}}
        <div>

            <label class="flex items-center gap-2
                          text-sm font-bold text-slate-700 mb-2">

                <span class="w-7 h-7 rounded-lg
                             bg-indigo-50 text-indigo-600
                             flex items-center justify-center
                             text-xs">

                    ✎

                </span>

                Jawaban Tugas

            </label>


            <textarea name="jawaban_teks"
                      rows="6"
                      {{ $ditutup ? 'disabled' : '' }}
                      placeholder="Tuliskan jawaban tugas kamu di sini..."
                      class="w-full border border-slate-200
                             rounded-2xl px-5 py-4
                             text-sm text-slate-700
                             leading-relaxed
                             bg-slate-50
                             focus:bg-white
                             focus:outline-none
                             focus:ring-4
                             focus:ring-indigo-100
                             focus:border-indigo-400
                             transition
                             disabled:bg-slate-100
                             disabled:text-slate-400
                             disabled:cursor-not-allowed">{{ old('jawaban_teks', $submission->jawaban_teks) }}</textarea>

        </div>


        {{-- Link --}}
        <div>

            <label class="flex items-center gap-2
                          text-sm font-bold text-slate-700 mb-2">

                <span class="w-7 h-7 rounded-lg
                             bg-blue-50 text-blue-600
                             flex items-center justify-center
                             text-xs">

                    🔗

                </span>

                Link Tugas

                <span class="text-xs font-normal text-slate-400">
                    (Opsional)
                </span>

            </label>


            <input type="url"
                   name="jawaban_link"
                   value="{{ old('jawaban_link', $submission->jawaban_link) }}"
                   {{ $ditutup ? 'disabled' : '' }}
                   placeholder="Contoh: Google Drive atau GitHub"
                   class="w-full border border-slate-200
                          rounded-2xl px-5 py-4
                          text-sm text-slate-700
                          bg-slate-50
                          focus:bg-white
                          focus:outline-none
                          focus:ring-4
                          focus:ring-indigo-100
                          focus:border-indigo-400
                          transition
                          disabled:bg-slate-100
                          disabled:text-slate-400
                          disabled:cursor-not-allowed">

        </div>


        {{-- Status Pengumpulan --}}
        @if ($submission->exists && $submission->waktu_kumpul)

            <div class="flex items-center gap-3
                        p-4 rounded-2xl
                        bg-green-50 border border-green-100">

                <div class="w-10 h-10 rounded-xl
                            bg-green-100
                            flex items-center justify-center
                            text-green-600">

                    ✓

                </div>

                <div>

                    <p class="text-sm font-bold text-green-700">
                        Tugas Sudah Dikumpulkan
                    </p>

                    <p class="text-xs text-green-600 mt-1">

                        Terakhir dikumpulkan:
                        {{ $submission->waktu_kumpul->translatedFormat('l, d F Y \p\u\k\u\l h:i A') }}

                    </p>

                </div>

            </div>

        @endif


        {{-- Tombol --}}
        @unless ($ditutup)

            <div class="pt-2">

                <button type="submit"
                        class="w-full md:w-auto
                               min-w-[230px]
                               bg-gradient-to-r
                               from-indigo-600
                               via-blue-600
                               to-purple-600
                               text-white
                               px-7 py-4
                               rounded-2xl
                               font-bold text-sm
                               shadow-lg shadow-indigo-200
                               hover:shadow-xl
                               hover:scale-[1.02]
                               active:scale-[0.98]
                               transition-all
                               flex items-center
                               justify-center gap-3">

                    <span class="text-base">

                        {{ $submission->exists ? '🔄' : '📤' }}

                    </span>

                    {{ $submission->exists ? 'Kumpulkan Ulang' : 'Kumpulkan Tugas' }}

                </button>

            </div>

        @endunless

    </form>

</div>
```

@endsection
