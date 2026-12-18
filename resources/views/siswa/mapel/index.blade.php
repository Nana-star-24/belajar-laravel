@extends('layouts.app')
@section('title', 'Ruang Kelas - Konekta')
@section('page-title', 'Ruang Kelas')

@section('content')

    @php
        $aksenMapel = [
            ['ikon' => 'from-blue-500 to-indigo-600',   'bar' => 'bg-blue-500',    'prog' => 'bg-blue-500',    'glow' => 'hover:shadow-blue-100'],
            ['ikon' => 'from-emerald-500 to-teal-600',  'bar' => 'bg-emerald-500', 'prog' => 'bg-emerald-500', 'glow' => 'hover:shadow-emerald-100'],
            ['ikon' => 'from-amber-400 to-orange-500',  'bar' => 'bg-amber-500',   'prog' => 'bg-amber-500',   'glow' => 'hover:shadow-amber-100'],
            ['ikon' => 'from-fuchsia-500 to-purple-600','bar' => 'bg-fuchsia-500', 'prog' => 'bg-fuchsia-500', 'glow' => 'hover:shadow-fuchsia-100'],
            ['ikon' => 'from-sky-400 to-cyan-600',      'bar' => 'bg-sky-500',     'prog' => 'bg-sky-500',     'glow' => 'hover:shadow-sky-100'],
        ];

        $inputKode = 'flex-1 min-w-0 border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400';
        $btnKode   = 'inline-flex items-center justify-center bg-gradient-to-br from-[#1a3266] to-[#315da8] text-white text-sm font-semibold px-5 py-2.5 rounded-xl shadow-md shadow-blue-900/20 hover:-translate-y-0.5 active:scale-95 transition';
    @endphp


    {{-- ========================================================= --}}
    {{-- HERO HEADER                                               --}}
    {{-- ========================================================= --}}

    <div class="relative overflow-hidden rounded-[26px] mb-7
                bg-gradient-to-br from-[#142b5c] via-[#1a3975] to-[#2b5aa4]
                px-6 py-7 md:px-8 md:py-8 shadow-xl shadow-blue-950/10 animate-fade-up">

        <div class="absolute -right-16 -top-20 w-64 h-64 rounded-full bg-white/10"></div>
        <div class="absolute right-20 -bottom-24 w-48 h-48 rounded-full bg-blue-300/10"></div>
        <div class="absolute left-1/2 -top-20 w-32 h-32 rounded-full bg-white/5"></div>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">

            <div>
                <div class="inline-flex items-center gap-2 bg-white/10 border border-white/10 text-blue-100 text-xs font-medium px-3 py-1.5 rounded-full mb-3">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                    Ruang Belajar Siswa
                </div>

                <h2 class="text-2xl md:text-3xl font-bold text-white tracking-tight">Ruang Kelas</h2>

                <p class="text-blue-100/80 text-sm md:text-base mt-2 max-w-xl leading-relaxed">
                    Pilih mata pelajaran untuk membuka materi, RPP, modul ajar, dan asesmen dari gurumu.
                </p>
            </div>

            <div class="flex items-center">
                <div class="bg-white/10 backdrop-blur-sm border border-white/10 rounded-2xl px-5 py-4 min-w-[120px]">
                    <p class="text-blue-100/70 text-xs mb-1">
                        Mata Pelajaran{{ $periodeLabel ? ' · ' . $periodeLabel : '' }}
                    </p>
                    <p class="text-2xl font-bold text-white">{{ $daftarMapel->count() }}</p>
                </div>
            </div>

        </div>
    </div>


    {{-- ========================================================= --}}
    {{-- FILTER PERIODE (TAHUN AJARAN + SEMESTER)                  --}}
    {{-- ========================================================= --}}

    @if ($kelas)
        <form method="GET"
              action="{{ route('siswa.ruang-kelas.index') }}"
              class="flex flex-col sm:flex-row sm:items-center gap-3 mb-6 animate-fade-up">

            <label for="periode" class="text-xs font-semibold text-slate-500 uppercase tracking-wider">
                Tahun Ajaran
            </label>

            <div class="relative w-full sm:w-64">

                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/>
                </svg>

                <select name="periode" id="periode" onchange="this.form.submit()"
                        class="w-full appearance-none bg-white border border-slate-200
                               text-slate-700 text-sm font-semibold
                               pl-10 pr-10 py-2.5 rounded-xl
                               focus:outline-none focus:border-blue-400 focus:ring-4 focus:ring-blue-100
                               transition-all cursor-pointer">

                    <option value="semua" @selected($periodeDipilih === 'semua')>Semua Periode</option>

                    @foreach ($periodeList as $per)
                        <option value="{{ $per['value'] }}" @selected($periodeDipilih === $per['value'])>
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
                <button type="submit" class="text-sm font-semibold text-blue-600">Terapkan</button>
            </noscript>
        </form>
    @endif


    @if (! $kelas)

        {{-- ===================== BELUM GABUNG KELAS ===================== --}}
        <div class="relative overflow-hidden rounded-[1.75rem] bg-white border border-slate-100 shadow-sm p-6 md:p-8 animate-fade-up">
            <div class="absolute -right-12 -top-12 w-44 h-44 rounded-full bg-indigo-50"></div>

            <div class="relative flex flex-col md:flex-row md:items-center gap-6">
                <div class="w-16 h-16 shrink-0 rounded-2xl bg-gradient-to-br from-blue-500 to-indigo-600 text-white flex items-center justify-center text-3xl shadow-lg shadow-blue-500/20">🏫</div>

                <div class="flex-1">
                    <h3 class="text-lg md:text-xl font-bold text-slate-800">Gabung ke kelasmu</h3>
                    <p class="text-sm text-slate-500 mt-1 mb-4">
                        Masukkan kode kelas dari gurumu. Setelah bergabung, semua mata pelajaran di kelas itu muncul di sini.
                    </p>

                    <form method="POST" action="{{ route('siswa.kelas.gabung.submit') }}" class="flex flex-col sm:flex-row gap-3 max-w-xl">
                        @csrf
                        <input type="text" name="kode_kelas" value="{{ old('kode_kelas') }}" required maxlength="20"
                               placeholder="Kode kelas, contoh: TKJ1-2026" class="{{ $inputKode }}">
                        <button type="submit" class="{{ $btnKode }}">Gabung Kelas</button>
                    </form>
                </div>
            </div>
        </div>

    @elseif (! $kelasCocok)

        {{-- ===================== KELAS TIDAK ADA DI PERIODE INI ===================== --}}
        <div class="relative overflow-hidden bg-white rounded-[26px] border border-slate-100 shadow-sm p-10 md:p-14 text-center animate-fade-up">
            <div class="absolute -top-20 -right-20 w-52 h-52 rounded-full bg-blue-50"></div>
            <div class="absolute -bottom-24 -left-20 w-52 h-52 rounded-full bg-slate-50"></div>

            <div class="relative">
                <div class="w-20 h-20 mx-auto rounded-[24px] bg-gradient-to-br from-blue-50 to-indigo-100 flex items-center justify-center mb-5 text-4xl animate-float">📚</div>
                <h3 class="text-lg font-bold text-slate-800 mb-2">Belum Ada Kelas</h3>
                <p class="text-sm text-slate-400 max-w-md mx-auto leading-relaxed mb-6">
                    Tidak ada kelas pada periode {{ $periodeLabel }}.
                    Kelasmu saat ini ({{ $kelas->nama_kelas }}) ada di periode {{ $kelas->tahun_ajaran ?? '-' }} {{ $kelas->semester }}.
                </p>
                <a href="{{ route('siswa.ruang-kelas.index', ['periode' => 'semua']) }}"
                   class="inline-flex items-center justify-center bg-slate-50 border border-slate-200 text-slate-600 text-sm font-semibold px-5 py-2.5 rounded-xl hover:bg-slate-100 hover:border-slate-300 transition-all">
                    Tampilkan semua periode
                </a>
            </div>
        </div>

    @else

        {{-- ===================== KELAS + MATA PELAJARAN ===================== --}}
        <div class="bg-white rounded-[1.75rem] border border-slate-100 shadow-sm p-5 md:p-6 animate-fade-up">

            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-5">
                <div>
                    <div class="flex flex-wrap items-center gap-2 mb-1.5">
                        <span class="text-[11px] font-bold text-indigo-600 bg-indigo-50 border border-indigo-100 px-2.5 py-1 rounded-full">
                            {{ $kelas->tahun_ajaran ?? '-' }} {{ $kelas->semester }}
                        </span>
                        <span class="text-[11px] font-bold text-slate-500 bg-slate-100 px-2.5 py-1 rounded-full">
                            {{ $daftarMapel->count() }} mata pelajaran
                        </span>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800">{{ $kelas->nama_kelas }}</h3>
                    <p class="text-sm text-slate-500">Pilih mata pelajaran untuk membuka materi, RPP, modul ajar, dan asesmen dari gurumu.</p>
                </div>

                {{-- gabung kelas lain (tanpa JavaScript, pakai <details>) --}}
                <details class="group md:text-right" @if ($errors->has('kode_kelas')) open @endif>
                    <summary class="list-none cursor-pointer inline-flex items-center gap-2 text-sm font-semibold text-indigo-600 border border-indigo-100 bg-indigo-50 hover:bg-indigo-100 px-4 py-2 rounded-xl transition select-none">
                        + Gabung kelas baru
                    </summary>

                    <form method="POST" action="{{ route('siswa.kelas.gabung.submit') }}" class="mt-3 flex flex-col sm:flex-row gap-3 md:justify-end">
                        @csrf
                        <input type="text" name="kode_kelas" value="{{ old('kode_kelas') }}" required maxlength="20"
                               placeholder="Kode kelas baru" class="{{ $inputKode }} md:max-w-[220px]">
                        <button type="submit" class="{{ $btnKode }}">Gabung</button>
                    </form>
                    <p class="text-xs text-slate-400 mt-2 max-w-sm md:ml-auto">
                        Kamu hanya aktif di satu kelas. Bergabung ke kelas baru akan memindahkanmu ke kelas tersebut.
                    </p>
                </details>
            </div>


            @if ($daftarMapel->isEmpty())
                <div class="text-center py-12 rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50/50">
                    <div class="w-14 h-14 mx-auto rounded-2xl bg-gradient-to-br from-blue-500 to-indigo-600 text-white flex items-center justify-center shadow-lg shadow-blue-500/20 mb-3 text-2xl">📚</div>
                    <p class="font-semibold text-slate-700">Belum ada mata pelajaran di kelas ini</p>
                    <p class="text-sm text-slate-400 mt-1">Mata pelajaran muncul setelah guru bergabung mengajar di kelas {{ $kelas->nama_kelas }}.</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
                    @foreach ($daftarMapel as $p)
                        @php
                            $c = $aksenMapel[$loop->index % count($aksenMapel)];
                            $r = $ringkasanMapel[$p->id];
                            $persen = $r['materi_total'] > 0 ? round($r['materi_selesai'] / $r['materi_total'] * 100) : 0;
                            $inisial = mb_strtoupper(mb_substr($p->mapel->nama_mapel, 0, 2));
                        @endphp

                        <div class="group relative overflow-hidden bg-white border border-slate-100 rounded-2xl p-5 pl-6
                                    shadow-sm hover:shadow-xl {{ $c['glow'] }} hover:-translate-y-0.5 hover:border-slate-200 transition-all duration-300">
                            <span class="absolute left-0 top-0 bottom-0 w-1.5 {{ $c['bar'] }} group-hover:w-2 transition-all duration-300"></span>

                            <div class="flex items-center gap-4">
                                <div class="w-14 h-14 shrink-0 rounded-2xl bg-gradient-to-br {{ $c['ikon'] }} text-white flex items-center justify-center font-extrabold text-lg shadow-md group-hover:scale-105 group-hover:-rotate-3 transition-transform duration-300">
                                    {{ $inisial }}
                                </div>

                                <div class="min-w-0">
                                    <p class="font-bold text-slate-800 text-lg leading-snug truncate group-hover:text-[#1a3266] transition-colors">
                                        {{-- Link menutupi seluruh kartu, klik di mana saja membuka mata pelajaran --}}
                                        <a href="{{ route('siswa.mapel.show', $p) }}" class="after:absolute after:inset-0 after:content-['']">{{ $p->mapel->nama_mapel }}</a>
                                    </p>
                                    <p class="text-xs text-slate-500 mt-0.5 truncate">Guru: {{ $p->guru->name ?? '-' }}</p>
                                </div>
                            </div>

                            <div class="mt-5">
                                <div class="flex items-center justify-between text-xs font-medium text-slate-500 mb-1.5">
                                    <span>Materi selesai</span>
                                    <span>{{ $r['materi_selesai'] }}/{{ $r['materi_total'] }}</span>
                                </div>
                                <div class="h-2 rounded-full bg-slate-100 overflow-hidden">
                                    <div class="h-full rounded-full {{ $c['prog'] }} transition-all duration-500" style="width: {{ $persen }}%"></div>
                                </div>
                            </div>

                            <div class="flex flex-wrap gap-2 mt-4">
                                <span class="inline-flex items-center text-[11px] font-semibold text-slate-600 bg-slate-100 px-2.5 py-1 rounded-full">📄 RPP {{ $r['rpp_total'] }}</span>
                                <span class="inline-flex items-center text-[11px] font-semibold text-slate-600 bg-slate-100 px-2.5 py-1 rounded-full">📘 Modul {{ $r['modul_total'] }}</span>
                                <span class="inline-flex items-center text-[11px] font-semibold text-slate-600 bg-slate-100 px-2.5 py-1 rounded-full">📝 Asesmen {{ $r['kuis_selesai'] }}/{{ $r['kuis_total'] }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

        </div>

    @endif

@endsection