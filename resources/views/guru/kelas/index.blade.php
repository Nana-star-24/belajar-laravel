@extends('layouts.app')
@section('title', 'Kelola Kelas - Konekta')
@section('page-title', 'Kelola Kelas')

@section('content')

    @php
        $periodeList    = $periodeList ?? collect();
        $periodeDipilih = $periodeDipilih ?? '';
        $periodeLabel   = optional($periodeList->firstWhere('value', $periodeDipilih))['label'] ?? null;

        $warnaKelas = [
            [
                'grad' => 'from-[#1a3266] to-[#315da8]',
                'soft' => 'bg-blue-50',
                'text' => 'text-blue-600',
                'blob' => 'bg-blue-300/20',
            ],
            [
                'grad' => 'from-sky-500 to-blue-700',
                'soft' => 'bg-sky-50',
                'text' => 'text-sky-600',
                'blob' => 'bg-sky-300/20',
            ],
            [
                'grad' => 'from-emerald-500 to-teal-700',
                'soft' => 'bg-emerald-50',
                'text' => 'text-emerald-600',
                'blob' => 'bg-emerald-300/20',
            ],
            [
                'grad' => 'from-amber-400 to-orange-600',
                'soft' => 'bg-amber-50',
                'text' => 'text-amber-600',
                'blob' => 'bg-amber-300/20',
            ],
            [
                'grad' => 'from-violet-500 to-purple-700',
                'soft' => 'bg-violet-50',
                'text' => 'text-violet-600',
                'blob' => 'bg-violet-300/20',
            ],
        ];
    @endphp


    {{-- ========================================================= --}}
    {{-- HERO HEADER                                               --}}
    {{-- ========================================================= --}}

    <div class="relative overflow-hidden rounded-[26px] mb-7
                bg-gradient-to-br from-[#142b5c] via-[#1a3975] to-[#2b5aa4]
                px-6 py-7 md:px-8 md:py-8
                shadow-xl shadow-blue-950/10
                animate-fade-up">

        {{-- Decorative circles --}}
        <div class="absolute -right-16 -top-20
                    w-64 h-64 rounded-full
                    bg-white/10">
        </div>

        <div class="absolute right-20 -bottom-24
                    w-48 h-48 rounded-full
                    bg-blue-300/10">
        </div>

        <div class="absolute left-1/2 -top-20
                    w-32 h-32 rounded-full
                    bg-white/5">
        </div>


        <div class="relative z-10
                    flex flex-col lg:flex-row
                    lg:items-center lg:justify-between
                    gap-6">

            {{-- Hero Text --}}
            <div>

                <h2 class="text-2xl md:text-3xl
                           font-bold text-white
                           tracking-tight">

                    Kelola Kelas

                </h2>


                <p class="text-blue-100/80
                          text-sm md:text-base
                          mt-2 max-w-xl
                          leading-relaxed">

                    Kelola kelas yang kamu buat atau kelas yang kamu ikuti
                    untuk mendukung proses pembelajaran siswa.

                </p>

            </div>


            {{-- Statistik --}}
            <div class="flex items-center">

                <div class="bg-white/10 backdrop-blur-sm
                            border border-white/10
                            rounded-2xl
                            px-5 py-4
                            min-w-[120px]">

                    <p class="text-blue-100/70 text-xs mb-1">
                        Total Kelas{{ $periodeLabel ? ' · ' . $periodeLabel : '' }}
                    </p>

                    <p class="text-2xl font-bold text-white">
                        {{ $pengampu->count() }}
                    </p>

                </div>

            </div>

        </div>

    </div>


    {{-- ========================================================= --}}
    {{-- HEADER DAFTAR KELAS                                      --}}
    {{-- ========================================================= --}}

    <div class="flex flex-col sm:flex-row
                sm:items-center
                justify-between
                gap-4 mb-6
                animate-fade-up">

        <div>

            <h3 class="text-lg font-bold text-slate-800">
                Daftar Kelas
            </h3>

            <p class="text-sm text-slate-400 mt-1">
                Pilih kelas untuk mengelola pembelajaran.
            </p>

        </div>


        {{-- Tombol --}}
        <div class="flex items-center gap-2">

            {{-- Gabung Kelas (kelas yang dibuat guru lain) --}}
            <a href="{{ route('guru.kelas.gabung') }}" onclick="bukaModalGabung(event)"
                class="group inline-flex items-center
                       gap-2
                       bg-white
                       text-[#1a3266]
                       text-sm font-semibold
                       px-4 py-2.5
                       rounded-xl
                       border border-slate-200
                       shadow-sm
                       hover:-translate-y-0.5
                       hover:border-[#315da8]/40
                       hover:shadow-md
                       transition-all duration-200">

                <svg class="w-4 h-4"
                     fill="none"
                     stroke="currentColor"
                     viewBox="0 0 24 24"
                     stroke-width="2.2">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75"/>

                </svg>

                Gabung Kelas

            </a>

            {{-- Kelas Baru --}}
            <a href="{{ route('guru.kelas.create') }}" onclick="bukaModalKelas(event)"
                class="group inline-flex items-center
                       gap-2
                       bg-gradient-to-br
                       from-[#1a3266] to-[#315da8]
                       text-white
                       text-sm font-semibold
                       px-4 py-2.5
                       rounded-xl
                       shadow-lg shadow-blue-900/20
                       hover:-translate-y-0.5
                       hover:shadow-xl
                       hover:shadow-blue-900/25
                       transition-all duration-200">

                <svg class="w-4 h-4
                            group-hover:rotate-90
                            transition-transform duration-300"
                     fill="none"
                     stroke="currentColor"
                     viewBox="0 0 24 24"
                     stroke-width="2.5">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M12 4.5v15m7.5-7.5h-15"/>

                </svg>

                Kelas Baru

            </a>

        </div>

    </div>


    {{-- ========================================================= --}}
    {{-- FILTER PERIODE (TAHUN AJARAN + SEMESTER)                  --}}
    {{-- ========================================================= --}}

    <form method="GET"
          action="{{ route('guru.kelas.index') }}"
          class="flex flex-col sm:flex-row sm:items-center gap-3 mb-6 animate-fade-up">

        <label for="periode"
               class="text-xs font-semibold text-slate-500 uppercase tracking-wider">
            Tahun Ajaran
        </label>

        <div class="relative w-full sm:w-64">

            <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"
                 fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/>
            </svg>

            <select name="periode"
                    id="periode"
                    onchange="this.form.submit()"
                    class="w-full appearance-none bg-white border border-slate-200
                           text-slate-700 text-sm font-semibold
                           pl-10 pr-10 py-2.5 rounded-xl
                           focus:outline-none focus:border-blue-400
                           focus:ring-4 focus:ring-blue-100
                           transition-all cursor-pointer">

                <option value="semua" @selected($periodeDipilih === 'semua')>
                    Semua Periode
                </option>

                @foreach ($periodeList as $per)
                    <option value="{{ $per['value'] }}"
                            @selected($periodeDipilih === $per['value'])>
                        {{ $per['label'] }}
                    </option>
                @endforeach

            </select>

            <svg class="w-4 h-4 text-slate-400 absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none"
                 fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
            </svg>

        </div>

        <noscript>
            <button type="submit"
                    class="text-sm font-semibold text-blue-600">
                Terapkan
            </button>
        </noscript>

    </form>


    {{-- ========================================================= --}}
    {{-- DAFTAR KELAS                                             --}}
    {{-- ========================================================= --}}

    <div class="grid grid-cols-1
                md:grid-cols-2
                xl:grid-cols-3
                gap-5">

        @forelse ($pengampu as $i => $p)

            @php
                $warna = $warnaKelas[$i % count($warnaKelas)];
            @endphp


            {{-- ================================================= --}}
            {{-- CARD KELAS                                        --}}
            {{-- ================================================= --}}

            <div class="group relative overflow-hidden
                        bg-white
                        rounded-[22px]
                        border border-slate-100
                        shadow-sm
                        hover:shadow-xl
                        hover:shadow-slate-200/60
                        hover:-translate-y-1
                        transition-all duration-300
                        animate-fade-up
                        stagger-{{ ($i % 5) + 1 }}">


                {{-- Seluruh card bisa diklik: masuk ke halaman dalam kelas --}}
                <a href="{{ route('guru.kelas.show', $p) }}"
                   class="absolute inset-0 z-10"
                   aria-label="Buka kelas {{ $p->kelas->nama_kelas }}">
                </a>

                {{-- Background Decoration --}}
                <div class="absolute -right-10 -top-10
                            w-32 h-32 rounded-full
                            {{ $warna['blob'] }}
                            group-hover:scale-125
                            transition-transform duration-500">
                </div>

                <div class="absolute -right-5 top-16
                            w-16 h-16 rounded-full
                            {{ $warna['blob'] }}
                            opacity-50">
                </div>


                <div class="relative p-5">


                    {{-- ================================================= --}}
                    {{-- CARD HEADER                                       --}}
                    {{-- ================================================= --}}

                    <div class="flex items-start
                                justify-between
                                gap-3 mb-5">

                        <div class="flex items-center
                                    gap-3 min-w-0">

                            {{-- Icon --}}
                            <div class="w-12 h-12
                                        shrink-0
                                        rounded-2xl
                                        bg-gradient-to-br
                                        {{ $warna['grad'] }}
                                        text-white
                                        flex items-center
                                        justify-center
                                        shadow-lg
                                        shadow-blue-900/10
                                        group-hover:scale-105
                                        transition-transform
                                        duration-300">

                                <svg class="w-5 h-5"
                                     fill="none"
                                     stroke="currentColor"
                                     viewBox="0 0 24 24"
                                     stroke-width="1.6">

                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M12 6.042A8.967 8.967
                                             0 006 3.75c-1.052 0
                                             -2.062.18-3 .512v14.25A8.987
                                             8.987 0 016 18c2.305
                                             0 4.408.867 6 2.292m0
                                             -14.25a8.966 8.966 0
                                             016-2.292c1.052 0
                                             2.062.18 3 .512v14.25A8.987
                                             8.987 0 0118 18a8.967
                                             8.967 0 00-6 2.292m0
                                             -14.25v14.25"/>

                                </svg>

                            </div>


                            {{-- Nama Kelas --}}
                            <div class="min-w-0">

                                <p class="text-[11px]
                                          font-medium
                                          text-slate-400
                                          uppercase
                                          tracking-wider
                                          mb-0.5">

                                    Kelas

                                </p>

                                <h4 class="font-bold
                                           text-slate-800
                                           text-base
                                           truncate">

                                    {{ $p->kelas->nama_kelas }}

                                </h4>

                            </div>

                        </div>


                        {{-- Mapel --}}
                        <span class="shrink-0
                                     {{ $warna['soft'] }}
                                     {{ $warna['text'] }}
                                     text-[11px]
                                     font-semibold
                                     px-2.5 py-1.5
                                     rounded-full">

                            {{ $p->mapel->nama_mapel }}

                        </span>

                    </div>


                    {{-- Divider --}}
                    <div class="h-px
                                bg-slate-100
                                mb-4">
                    </div>


                    {{-- ================================================= --}}
                    {{-- KODE KELAS                                       --}}
                    {{-- ================================================= --}}

                    <div>

                        <div class="flex items-center
                                    justify-between
                                    mb-2">

                            <p class="text-xs
                                      font-medium
                                      text-slate-400">

                                Kode Kelas

                            </p>

                            <span class="text-[10px]
                                         text-slate-300
                                         uppercase
                                         tracking-wider">

                                Class Code

                            </span>

                        </div>


                        <div class="flex items-center
                                    justify-between
                                    {{ $warna['soft'] }}
                                    border border-slate-100
                                    rounded-xl
                                    px-3.5 py-2.5
                                    transition-all
                                    duration-200">

                            <div class="flex items-center
                                        gap-2">

                                <div class="w-7 h-7
                                            rounded-lg
                                            bg-white
                                            flex items-center
                                            justify-center
                                            shadow-sm">

                                    <svg class="w-3.5 h-3.5
                                                {{ $warna['text'] }}"
                                         fill="none"
                                         stroke="currentColor"
                                         viewBox="0 0 24 24"
                                         stroke-width="2">

                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              d="M9.568 3H5.25A2.25
                                                 2.25 0 003 5.25v4.318
                                                 c0 .597.237 1.17.659
                                                 1.591l9.581 9.581c.699
                                                 .699 1.78.872 2.607.33a18.095
                                                 18.095 0 005.223-5.223c.542
                                                 -.827.369-1.908-.33-2.607L11.16
                                                 3.66A2.25 2.25 0 009.568 3z"/>

                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              d="M6 6h.008v.008H6V6z"/>

                                    </svg>

                                </div>


                                <span class="font-mono
                                             text-sm
                                             font-bold
                                             {{ $warna['text'] }}
                                             tracking-wider">

                                    {{ $p->kelas->kode_kelas }}

                                </span>

                            </div>


                            {{-- Arrow --}}
                            <svg class="w-4 h-4
                                        text-slate-300
                                        group-hover:translate-x-1
                                        transition-all duration-200"
                                 fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24"
                                 stroke-width="2">

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M9 5l7 7-7 7"/>

                            </svg>

                        </div>

                    </div>


                    {{-- ================================================= --}}
                    {{-- FOOTER CARD                                      --}}
                    {{-- ================================================= --}}

                    <div class="flex items-center
                                justify-between
                                mt-5">

                        <span class="inline-flex
                                     items-center
                                     gap-1.5
                                     text-[11px]
                                     text-slate-400">

                            <span class="w-1.5 h-1.5
                                         rounded-full
                                         bg-emerald-400">
                            </span>

                            {{ $p->kelas->tahun_ajaran ?? '-' }}
                            {{ $p->kelas->semester ?? '' }}

                        </span>


                        <span class="text-[11px]
                                     font-medium
                                     {{ $warna['text'] }}
                                     opacity-0
                                     group-hover:opacity-100
                                     transition-opacity">

                            Kelola kelas →

                        </span>

                    </div>

                </div>

            </div>


        @empty


            {{-- ================================================= --}}
            {{-- EMPTY STATE                                      --}}
            {{-- ================================================= --}}

            <div class="col-span-full
                        relative overflow-hidden
                        bg-white
                        rounded-[26px]
                        border border-slate-100
                        shadow-sm
                        p-10 md:p-14
                        text-center
                        animate-fade-up">


                {{-- Decoration --}}
                <div class="absolute -top-20 -right-20
                            w-52 h-52
                            rounded-full
                            bg-blue-50">
                </div>

                <div class="absolute -bottom-24 -left-20
                            w-52 h-52
                            rounded-full
                            bg-slate-50">
                </div>


                <div class="relative">


                    {{-- Icon --}}
                    <div class="w-20 h-20
                                mx-auto
                                rounded-[24px]
                                bg-gradient-to-br
                                from-blue-50
                                to-indigo-100
                                flex items-center
                                justify-center
                                mb-5
                                animate-float">

                        <svg class="w-9 h-9
                                    text-blue-400"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24"
                             stroke-width="1.5">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M12 6.042A8.967 8.967
                                     0 006 3.75c-1.052 0
                                     -2.062.18-3 .512v14.25A8.987
                                     8.987 0 016 18c2.305
                                     0 4.408.867 6 2.292m0
                                     -14.25a8.966 8.966 0
                                     016-2.292c1.052 0
                                     2.062.18 3 .512v14.25A8.987
                                     8.987 0 0118 18a8.967
                                     8.967 0 00-6 2.292m0
                                     -14.25v14.25"/>

                        </svg>

                    </div>


                    {{-- Title --}}
                    <h3 class="text-lg
                               font-bold
                               text-slate-800
                               mb-2">

                        Belum Ada Kelas

                    </h3>


                    {{-- Description --}}
                    <p class="text-sm
                              text-slate-400
                              max-w-md
                              mx-auto
                              leading-relaxed
                              mb-6">

                        @if ($periodeLabel)
                            Tidak ada kelas pada periode {{ $periodeLabel }}.
                            Pilih periode lain, atau buat kelas baru untuk periode ini.
                        @else
                            Kamu belum memiliki kelas.
                            Buat kelas baru, atau gabung ke kelas guru lain dengan kode kelas.
                        @endif

                    </p>


                    {{-- Buttons --}}
                    <div class="flex flex-col
                                sm:flex-row
                                justify-center
                                gap-2">

                        {{-- Buat Kelas --}}
                        <a href="{{ route('guru.kelas.create') }}" onclick="bukaModalKelas(event)"
                            class="inline-flex
                                   items-center
                                   justify-center
                                   gap-2
                                   bg-gradient-to-br
                                   from-[#1a3266]
                                   to-[#315da8]
                                   text-white
                                   text-sm
                                   font-semibold
                                   px-5 py-2.5
                                   rounded-xl
                                   shadow-lg
                                   shadow-blue-900/20
                                   hover:-translate-y-0.5
                                   hover:shadow-xl
                                   transition-all">

                            <svg class="w-4 h-4"
                                 fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24"
                                 stroke-width="2.5">

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M12 4.5v15m7.5-7.5h-15"/>

                            </svg>

                            Buat Kelas Baru

                        </a>

                        {{-- Gabung Kelas --}}
                        <a href="{{ route('guru.kelas.gabung') }}" onclick="bukaModalGabung(event)"
                            class="inline-flex
                                   items-center
                                   justify-center
                                   gap-2
                                   bg-white
                                   text-[#1a3266]
                                   text-sm
                                   font-semibold
                                   px-5 py-2.5
                                   rounded-xl
                                   border border-slate-200
                                   shadow-sm
                                   hover:-translate-y-0.5
                                   hover:shadow-md
                                   transition-all">

                            Gabung Kelas

                        </a>

                        </div>

                </div>

            </div>

        @endforelse

    </div>

    {{-- Form Buat Kelas (modal) --}}
    @include('guru.kelas._modal-buat')

    {{-- Form Gabung Kelas (modal) --}}
    @include('guru.kelas._modal-gabung')

@endsection