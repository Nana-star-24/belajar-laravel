@extends('layouts.app')
@section('title', $pengampu->kelas->nama_kelas . ' - Konekta')
@section('page-title', $pengampu->kelas->nama_kelas)
@section('flash-kustom', '1')

@section('content')

    @php
        $kelas = $pengampu->kelas;

        $daftarTab = [
            'materi'     => 'Materi',
            'rpp'        => 'RPP',
            'modul-ajar' => 'Modul Ajar',
            'formatif'   => 'Asesmen Formatif',
            'sumatif'    => 'Asesmen Sumatif',
            'forum'      => 'Forum Diskusi',
        ];

        $btnUtama = 'inline-flex items-center gap-2 bg-gradient-to-br from-[#1a3266] to-[#315da8] text-white text-sm font-semibold px-4 py-2.5 rounded-xl shadow-lg shadow-blue-900/20 hover:-translate-y-0.5 transition-all duration-200';
        $btnKecil = 'inline-flex items-center text-xs font-semibold px-3 py-1.5 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 transition';
        $btnHapus = 'inline-flex items-center text-xs font-semibold px-3 py-1.5 rounded-lg border border-red-100 text-red-500 hover:bg-red-50 transition';
        $inputCls = 'w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400';
    @endphp


    {{-- Notifikasi persegi di tengah (tambah materi/RPP/modul/asesmen), warna sesuai jenis --}}
    @include('guru.kelas._notif')

    {{-- ===================== HEADER KELAS ===================== --}}
    <a href="{{ route('guru.kelas.index') }}"
       class="inline-flex items-center gap-1.5 text-sm text-slate-500 hover:text-blue-600 mb-4 transition">
        &larr; Kembali ke daftar kelas
    </a>

    <div class="relative overflow-hidden rounded-[26px] mb-6
                bg-gradient-to-br from-[#142b5c] via-[#1a3975] to-[#2b5aa4]
                px-6 py-6 md:px-8 md:py-7 shadow-xl shadow-blue-950/10">

        <div class="absolute -right-16 -top-20 w-64 h-64 rounded-full bg-white/10"></div>
        <div class="absolute right-20 -bottom-24 w-48 h-48 rounded-full bg-blue-300/10"></div>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">

            <div>
                <div class="flex flex-wrap items-center gap-2 mb-3">
                    <span class="bg-white/10 border border-white/10 text-blue-100 text-xs font-medium px-3 py-1.5 rounded-full">
                        {{ $pengampu->mapel->nama_mapel }}
                    </span>
                    <span class="bg-white/10 border border-white/10 text-blue-100 text-xs font-medium px-3 py-1.5 rounded-full">
                        {{ $kelas->tahun_ajaran ?? '-' }} {{ $kelas->semester }}
                    </span>
                </div>

                <h2 class="text-2xl md:text-3xl font-bold text-white tracking-tight">
                    {{ $kelas->nama_kelas }}
                </h2>

                <p class="text-blue-100/80 text-sm mt-1.5">
                    Kelola materi, perangkat ajar, asesmen, dan diskusi kelas ini.
                </p>
            </div>

            <div class="flex items-stretch gap-3">
                <div class="bg-white/10 backdrop-blur-sm border border-white/10 rounded-2xl px-5 py-3 min-w-[110px]">
                    <p class="text-blue-100/70 text-xs mb-1">Siswa</p>
                    <p class="text-2xl font-bold text-white">{{ $jumlahSiswa }}</p>
                </div>
                <div class="bg-white/10 backdrop-blur-sm border border-white/10 rounded-2xl px-5 py-3 min-w-[130px]">
                    <p class="text-blue-100/70 text-xs mb-1">Kode Kelas</p>
                    <p class="text-lg font-bold text-white font-mono tracking-wider">{{ $kelas->kode_kelas }}</p>
                </div>
            </div>

        </div>
    </div>


    {{-- ===================== TAB ===================== --}}
    <div class="flex gap-2 overflow-x-auto pb-2 mb-5 -mx-1 px-1">
        @foreach ($daftarTab as $kunci => $label)
            <a href="{{ route('guru.kelas.show', [$pengampu, 'tab' => $kunci]) }}"
               class="shrink-0 inline-flex items-center gap-2 text-sm font-semibold px-4 py-2.5 rounded-xl border transition
                      {{ $tab === $kunci
                          ? 'bg-gradient-to-br from-[#1a3266] to-[#315da8] text-white border-transparent shadow-md shadow-blue-900/20'
                          : 'bg-white text-slate-600 border-slate-200 hover:border-blue-200 hover:bg-blue-50 hover:text-blue-600' }}">
                {{ $label }}
                <span class="text-[11px] font-bold px-1.5 py-0.5 rounded-full
                             {{ $tab === $kunci ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-500' }}">
                    {{ $jumlah[$kunci] }}
                </span>
            </a>
        @endforeach
    </div>


    <div class="bg-white rounded-[22px] border border-slate-100 shadow-sm p-5 md:p-6">

        {{-- ===================== MATERI ===================== --}}
        @if ($tab === 'materi')

            {{-- ---------- header materi ---------- --}}
            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#142b5c] via-[#1a3975] to-[#2b5aa4] px-5 py-5 md:px-7 md:py-6 mb-6 shadow-lg shadow-blue-900/10">
                <div class="absolute -right-8 -top-10 w-40 h-40 rounded-full bg-white/10"></div>
                <div class="absolute right-24 -bottom-12 w-28 h-28 rounded-full bg-white/10"></div>
                <div class="absolute inset-0 opacity-[.08]" style="background-image: radial-gradient(circle, #fff 1px, transparent 1px); background-size: 16px 16px;"></div>

                <div class="relative flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 shrink-0 rounded-2xl bg-white/15 border border-white/20 backdrop-blur-sm text-white flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"/></svg>
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="text-xl font-bold text-white leading-tight">Materi</h3>
                                <span class="text-[11px] font-bold text-white/90 bg-white/15 border border-white/10 px-2 py-0.5 rounded-full">{{ count($materi) }} materi</span>
                            </div>
                            <p class="text-sm text-blue-100/80 mt-0.5">Materi pembelajaran untuk kelas ini.</p>
                        </div>
                    </div>

                    <a href="{{ route('guru.materi.create', ['pengampu' => $pengampu->id]) }}"
                        class="group inline-flex items-center justify-center gap-2 bg-white text-[#1a3266] px-5 py-2.5 rounded-xl text-sm font-bold shadow-lg shadow-black/10
                               hover:-translate-y-0.5 hover:shadow-xl active:scale-95 transition-all duration-200">
                        <span class="w-5 h-5 rounded-full bg-[#1a3266] text-white flex items-center justify-center group-hover:rotate-90 transition-transform duration-300">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                        </span>
                        Tambah Materi
                    </a>
                </div>
            </div>

            {{-- ---------- daftar materi ---------- --}}
            @php
                // tiap kartu dapat warna aksen berbeda supaya tidak monoton
                $aksen = [
                    ['ikon' => 'from-blue-500 to-indigo-600',  'bar' => 'bg-blue-500',    'chip' => 'bg-blue-50 text-blue-700 border-blue-100',       'glow' => 'hover:shadow-blue-100'],
                    ['ikon' => 'from-emerald-500 to-teal-600', 'bar' => 'bg-emerald-500', 'chip' => 'bg-emerald-50 text-emerald-700 border-emerald-100', 'glow' => 'hover:shadow-emerald-100'],
                    ['ikon' => 'from-amber-400 to-orange-500', 'bar' => 'bg-amber-500',   'chip' => 'bg-amber-50 text-amber-700 border-amber-100',     'glow' => 'hover:shadow-amber-100'],
                    ['ikon' => 'from-fuchsia-500 to-purple-600','bar' => 'bg-fuchsia-500','chip' => 'bg-fuchsia-50 text-fuchsia-700 border-fuchsia-100','glow' => 'hover:shadow-fuchsia-100'],
                    ['ikon' => 'from-sky-400 to-cyan-600',     'bar' => 'bg-sky-500',     'chip' => 'bg-sky-50 text-sky-700 border-sky-100',           'glow' => 'hover:shadow-sky-100'],
                ];
            @endphp

            <div class="grid grid-cols-1 gap-4">
            @forelse ($materi as $m)
                @php $c = $aksen[$loop->index % count($aksen)]; @endphp
                <div class="group relative flex flex-col md:flex-row md:items-center justify-between gap-4 overflow-hidden bg-white border border-slate-100 rounded-2xl pl-6 pr-4 py-4
                            shadow-sm hover:shadow-xl {{ $c['glow'] }} hover:-translate-y-0.5 hover:border-slate-200 transition-all duration-300">
                    {{-- garis aksen kiri --}}
                    <span class="absolute left-0 top-0 bottom-0 w-1.5 {{ $c['bar'] }} group-hover:w-2 transition-all duration-300"></span>

                    <div class="flex items-center gap-4 min-w-0">
                        {{-- ikon bernomor --}}
                        <div class="relative w-14 h-14 shrink-0 rounded-2xl bg-gradient-to-br {{ $c['ikon'] }} text-white flex items-center justify-center shadow-md group-hover:scale-105 group-hover:-rotate-3 transition-transform duration-300">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                            <span class="absolute -top-1.5 -right-1.5 w-5 h-5 rounded-full bg-white text-slate-700 text-[10px] font-extrabold flex items-center justify-center shadow ring-2 ring-white">{{ $loop->iteration }}</span>
                        </div>

                        <div class="min-w-0">
                            <p class="font-bold text-slate-800 text-base md:text-lg leading-snug truncate group-hover:text-[#1a3266] transition-colors">
                                {{-- Link menutupi seluruh card, jadi klik di mana saja membuka materi --}}
                                <a href="{{ route('guru.materi.show', $m) }}" class="after:absolute after:inset-0 after:content-['']">{{ $m->judul }}</a>
                            </p>

                            <div class="flex flex-wrap items-center gap-2 mt-2">
                                @if ($m->kompetensi_dasar)
                                    <span class="inline-flex items-center gap-1 text-[11px] font-semibold border px-2.5 py-1 rounded-full {{ $c['chip'] }}">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z"/><path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z"/></svg>
                                        {{ $m->kompetensi_dasar }}
                                    </span>
                                @endif

                                <span class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-500">
                                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/></svg>
                                    {{ $m->created_at->copy()->setTimezone('Asia/Jakarta')->locale('id')->translatedFormat('d F Y, H:i') }} WIB
                                </span>

                                @if ($m->lampiran_count)
                                    <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-slate-600 bg-slate-100 px-2.5 py-1 rounded-full">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M18.375 12.739l-7.693 7.693a4.5 4.5 0 01-6.364-6.364l10.94-10.94A3 3 0 1119.5 7.372L8.552 18.32m.009-.01l-.01.01m5.699-9.941l-7.81 7.81a1.5 1.5 0 002.112 2.13"/></svg>
                                        {{ $m->lampiran_count }} lampiran
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="relative z-10 flex items-center gap-2 shrink-0 md:opacity-70 md:group-hover:opacity-100 transition-opacity">
                        <a href="{{ route('guru.materi.edit', $m) }}"
                            class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 bg-slate-50 border border-slate-200 px-3.5 py-2 rounded-xl hover:bg-[#1a3266] hover:text-white hover:border-[#1a3266] active:scale-95 transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125"/></svg>
                            Edit
                        </a>
                        <form method="POST" action="{{ route('guru.materi.destroy', $m) }}" onsubmit="return confirm('Hapus materi ini beserta lampirannya?')">
                            @csrf @method('DELETE')
                            <button type="submit"
                                class="inline-flex items-center gap-1.5 text-xs font-semibold text-red-500 bg-red-50 border border-red-100 px-3.5 py-2 rounded-xl hover:bg-red-500 hover:text-white hover:border-red-500 active:scale-95 transition">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="text-center py-14 rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50/50">
                    <div class="w-16 h-16 mx-auto rounded-2xl bg-gradient-to-br from-blue-500 to-indigo-600 text-white flex items-center justify-center shadow-lg shadow-blue-500/20 mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"/></svg>
                    </div>
                    <p class="font-semibold text-slate-700">Belum ada materi di kelas ini</p>
                    <p class="text-sm text-slate-400 mt-1">Klik <span class="font-semibold text-slate-500">Tambah Materi</span> untuk mulai membagikan materi ke siswa.</p>
                </div>
            @endforelse
            </div>

            @if ($materiLama->isNotEmpty())
                <div class="mt-6 rounded-2xl border border-amber-100 bg-amber-50/60 p-4">
                    <p class="text-sm font-semibold text-amber-700 mb-1">Materi lama belum masuk kelas manapun</p>
                    <p class="text-xs text-amber-600/80 mb-3">Materi ini dibuat sebelum ada halaman kelas. Masukkan ke kelas ini supaya muncul di sini.</p>

                    @foreach ($materiLama as $m)
                        <div class="flex items-center justify-between gap-3 bg-white rounded-xl border border-amber-100 px-3.5 py-2.5 mb-2">
                            <p class="text-sm text-slate-700 truncate">{{ $m->judul }}</p>
                            <form method="POST" action="{{ route('guru.materi.tautkan', $m) }}">
                                @csrf
                                <input type="hidden" name="pengampu_id" value="{{ $pengampu->id }}">
                                <button type="submit" class="{{ $btnKecil }}">Masukkan ke kelas ini</button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @endif


        {{-- ===================== RPP & MODUL AJAR ===================== --}}
        @elseif ($tab === 'rpp' || $tab === 'modul-ajar')

            @php
                $jenisDok  = $tab === 'rpp' ? 'rpp' : 'modul_ajar';
                $labelDok  = $tab === 'rpp' ? 'RPP' : 'Modul Ajar';

                // palet aksen sama dengan kartu materi
                $aksenDok = [
                    ['ikon' => 'from-blue-500 to-indigo-600',  'bar' => 'bg-blue-500',    'chip' => 'bg-blue-50 text-blue-700 border-blue-100',       'glow' => 'hover:shadow-blue-100'],
                    ['ikon' => 'from-emerald-500 to-teal-600', 'bar' => 'bg-emerald-500', 'chip' => 'bg-emerald-50 text-emerald-700 border-emerald-100', 'glow' => 'hover:shadow-emerald-100'],
                    ['ikon' => 'from-amber-400 to-orange-500', 'bar' => 'bg-amber-500',   'chip' => 'bg-amber-50 text-amber-700 border-amber-100',     'glow' => 'hover:shadow-amber-100'],
                    ['ikon' => 'from-fuchsia-500 to-purple-600','bar' => 'bg-fuchsia-500','chip' => 'bg-fuchsia-50 text-fuchsia-700 border-fuchsia-100','glow' => 'hover:shadow-fuchsia-100'],
                    ['ikon' => 'from-sky-400 to-cyan-600',     'bar' => 'bg-sky-500',     'chip' => 'bg-sky-50 text-sky-700 border-sky-100',           'glow' => 'hover:shadow-sky-100'],
                ];
            @endphp

            {{-- ---------- header ---------- --}}
            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#142b5c] via-[#1a3975] to-[#2b5aa4] px-5 py-5 md:px-7 md:py-6 mb-6 shadow-lg shadow-blue-900/10">
                <div class="absolute -right-8 -top-10 w-40 h-40 rounded-full bg-white/10"></div>
                <div class="absolute right-24 -bottom-12 w-28 h-28 rounded-full bg-white/10"></div>
                <div class="absolute inset-0 opacity-[.08]" style="background-image: radial-gradient(circle, #fff 1px, transparent 1px); background-size: 16px 16px;"></div>

                <div class="relative flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 shrink-0 rounded-2xl bg-white/15 border border-white/20 backdrop-blur-sm text-white flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="text-xl font-bold text-white leading-tight">{{ $labelDok }}</h3>
                                <span class="text-[11px] font-bold text-white/90 bg-white/15 border border-white/10 px-2 py-0.5 rounded-full">{{ count($rpp) }} dokumen</span>
                            </div>
                            <p class="text-sm text-blue-100/80 mt-0.5">Dokumen {{ $labelDok }} untuk kelas ini (PDF, Word, PowerPoint, dll. maks. 20 MB).</p>
                        </div>
                    </div>

                    <a href="{{ route('guru.kelas.perangkat.create', [$pengampu, 'jenis' => $jenisDok]) }}"
                        class="group inline-flex items-center justify-center gap-2 bg-white text-[#1a3266] px-5 py-2.5 rounded-xl text-sm font-bold shadow-lg shadow-black/10
                               hover:-translate-y-0.5 hover:shadow-xl active:scale-95 transition-all duration-200">
                        <span class="w-5 h-5 rounded-full bg-[#1a3266] text-white flex items-center justify-center group-hover:rotate-90 transition-transform duration-300">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                        </span>
                        Tambah {{ $labelDok }}
                    </a>
                </div>
            </div>

            {{-- ---------- daftar dokumen ---------- --}}
            <div class="grid grid-cols-1 gap-4">
            @forelse ($rpp as $d)
                @php
                    $c = $aksenDok[$loop->index % count($aksenDok)];

                    $ext = strtolower(pathinfo($d->nama_asli ?? '', PATHINFO_EXTENSION));

                    $ukuranTeks = ! $d->ukuran_bytes ? null : ($d->ukuran_bytes >= 1048576
                        ? round($d->ukuran_bytes / 1048576, 1) . ' MB'
                        : number_format($d->ukuran_bytes / 1024, 0) . ' KB');
                @endphp

                <div class="group relative flex flex-col md:flex-row md:items-center justify-between gap-4 overflow-hidden bg-white border border-slate-100 rounded-2xl pl-6 pr-4 py-4
                            shadow-sm hover:shadow-xl {{ $c['glow'] }} hover:-translate-y-0.5 hover:border-slate-200 transition-all duration-300">
                    {{-- garis aksen kiri --}}
                    <span class="absolute left-0 top-0 bottom-0 w-1.5 {{ $c['bar'] }} group-hover:w-2 transition-all duration-300"></span>

                    <div class="flex items-center gap-4 min-w-0">
                        {{-- ikon bernomor --}}
                        <div class="relative w-14 h-14 shrink-0 rounded-2xl bg-gradient-to-br {{ $c['ikon'] }} text-white flex items-center justify-center shadow-md group-hover:scale-105 group-hover:-rotate-3 transition-transform duration-300">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                            <span class="absolute -top-1.5 -right-1.5 w-5 h-5 rounded-full bg-white text-slate-700 text-[10px] font-extrabold flex items-center justify-center shadow ring-2 ring-white">{{ $loop->iteration }}</span>
                        </div>

                        <div class="min-w-0">
                            <p class="font-bold text-slate-800 text-base md:text-lg leading-snug truncate group-hover:text-[#1a3266] transition-colors">
                                @if ($d->file_path)
                                    {{-- Tombol menutupi seluruh card, jadi klik di mana saja membuka tampilan file --}}
                                    <button type="button" data-lihat="{{ $d->id }}" title="Klik untuk melihat file"
                                       class="max-w-full truncate text-left after:absolute after:inset-0 after:content-['']">{{ $d->judul }}</button>
                                @else
                                    {{ $d->judul }}
                                @endif
                            </p>

                            @if ($d->deskripsi)
                                <p class="text-sm text-slate-500 mt-0.5 truncate">{{ \Illuminate\Support\Str::limit($d->deskripsi, 140) }}</p>
                            @endif

                            <div class="flex flex-wrap items-center gap-2 mt-2">
                                @if ($d->file_path)
                                    <span class="inline-flex max-w-[260px] items-center gap-1 text-[11px] font-semibold border px-2.5 py-1 rounded-full {{ $c['chip'] }}">
                                        <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M18.375 12.739l-7.693 7.693a4.5 4.5 0 01-6.364-6.364l10.94-10.94A3 3 0 1119.5 7.372L8.552 18.32m.009-.01l-.01.01m5.699-9.941l-7.81 7.81a1.5 1.5 0 002.112 2.13"/></svg>
                                        <span class="truncate">{{ $d->nama_asli }}</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center text-[11px] font-semibold text-amber-600 bg-amber-50 border border-amber-100 px-2.5 py-1 rounded-full">Belum ada file</span>
                                @endif

                                <span class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-500">
                                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/></svg>
                                    {{ $d->created_at->copy()->setTimezone('Asia/Jakarta')->locale('id')->translatedFormat('d F Y, H:i') }} WIB
                                </span>

                                @if ($ukuranTeks)
                                    <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-slate-600 bg-slate-100 px-2.5 py-1 rounded-full">
                                        {{ strtoupper($ext ?: 'file') }} &middot; {{ $ukuranTeks }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="relative z-10 flex flex-wrap items-center gap-2 shrink-0 md:opacity-70 md:group-hover:opacity-100 transition-opacity">
                        <a href="{{ route('guru.perangkat.edit', $d) }}"
                            class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 bg-slate-50 border border-slate-200 px-3.5 py-2 rounded-xl hover:bg-[#1a3266] hover:text-white hover:border-[#1a3266] active:scale-95 transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125"/></svg>
                            Edit
                        </a>

                        <form method="POST" action="{{ route('guru.perangkat.destroy', $d) }}" onsubmit="return confirm('Hapus dokumen ini?')">
                            @csrf @method('DELETE')
                            <button type="submit"
                                class="inline-flex items-center gap-1.5 text-xs font-semibold text-red-500 bg-red-50 border border-red-100 px-3.5 py-2 rounded-xl hover:bg-red-500 hover:text-white hover:border-red-500 active:scale-95 transition">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="text-center py-14 rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50/50">
                    <div class="w-16 h-16 mx-auto rounded-2xl bg-gradient-to-br from-blue-500 to-indigo-600 text-white flex items-center justify-center shadow-lg shadow-blue-500/20 mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                    </div>
                    <p class="font-semibold text-slate-700">Belum ada {{ $labelDok }} di kelas ini</p>
                    <p class="text-sm text-slate-400 mt-1">Klik <span class="font-semibold text-slate-500">Tambah {{ $labelDok }}</span> untuk mengunggah dokumen pertama.</p>
                </div>
            @endforelse
            </div>

            {{-- ---------- kartu tampilan file (muncul saat card dokumen diklik) ---------- --}}
            @php
                $dataFile = collect($rpp)->filter(fn ($x) => $x->file_path)->mapWithKeys(function ($x) {
                    $e = strtolower(pathinfo($x->nama_asli ?? '', PATHINFO_EXTENSION));
                    $u = ! $x->ukuran_bytes ? null : ($x->ukuran_bytes >= 1048576
                        ? round($x->ukuran_bytes / 1048576, 1) . ' MB'
                        : number_format($x->ukuran_bytes / 1024, 0) . ' KB');

                    return [$x->id => [
                        'judul'     => $x->judul,
                        'deskripsi' => $x->deskripsi,
                        'nama'      => $x->nama_asli,
                        'ext'       => $e,
                        'ukuran'    => $u,
                        'tanggal'   => $x->created_at->copy()->setTimezone('Asia/Jakarta')->locale('id')->translatedFormat('d F Y, H:i') . ' WIB',
                        'pratinjau' => in_array($e, ['pdf', 'txt']),
                        'docx'      => $e === 'docx',
                        'lihat'     => route('guru.perangkat.lihat', $x),
                        'unduh'     => route('guru.perangkat.unduh', $x),
                    ]];
                });
            @endphp

            <style>
                .lf-latar { position:fixed; inset:0; z-index:90; display:flex; align-items:center; justify-content:center; padding:1rem; background:rgba(15,23,42,.62); -webkit-backdrop-filter:blur(4px); backdrop-filter:blur(4px); animation:lfLatar .2s ease-out both; }
                .lf-latar[hidden] { display:none; }
                .lf-kartu { width:min(56rem, 100%); height:min(86vh, 46rem); display:flex; flex-direction:column; background:#fff; border-radius:24px; overflow:hidden; box-shadow:0 30px 70px rgba(15,23,42,.45); animation:lfMuncul .35s cubic-bezier(.2,1.2,.4,1) both; }
                .lf-kepala { position:relative; display:flex; align-items:center; gap:.9rem; padding:1rem 1.25rem; color:#fff; background:linear-gradient(135deg,#142b5c,#1a3975 55%,#2b5aa4); }
                .lf-ext { flex:none; width:3rem; height:3rem; border-radius:.9rem; display:flex; align-items:center; justify-content:center; font-size:.7rem; font-weight:800; letter-spacing:.04em; background:rgba(255,255,255,.18); border:1px solid rgba(255,255,255,.28); }
                .lf-judul { font-size:1.05rem; font-weight:800; line-height:1.3; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
                .lf-meta { margin-top:.1rem; font-size:.75rem; color:rgba(219,234,254,.85); overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
                .lf-x { margin-left:auto; flex:none; width:2.2rem; height:2.2rem; border-radius:999px; border:0; background:rgba(255,255,255,.14); color:#fff; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:background .15s; }
                .lf-x:hover { background:rgba(255,255,255,.28); }
                .lf-desk { padding:.7rem 1.25rem; font-size:.85rem; line-height:1.5; color:#475569; background:#f8fafc; border-bottom:1px solid #e2e8f0; }
                .lf-desk[hidden] { display:none; }
                .lf-isi { flex:1; min-height:0; background:#f1f5f9; display:flex; }
                .lf-btn[hidden] { display:none; }
                .lf-docx { flex:1; min-width:0; overflow:auto; background:#cbd5e1; }
                .lf-docx .docx-wrapper { background:#cbd5e1 !important; padding:18px 12px !important; }
                .lf-info { margin:auto; padding:2rem 1.5rem; max-width:22rem; text-align:center; font-size:.9rem; font-weight:700; color:#475569; }
                .lf-info a { display:inline-block; margin-top:.8rem; color:#1a3266; text-decoration:underline; }
                .lf-frame { flex:1; width:100%; height:100%; border:0; background:#fff; }
                .lf-kaki { display:flex; flex-wrap:wrap; align-items:center; gap:.5rem; padding:.85rem 1.25rem; border-top:1px solid #e2e8f0; background:#fff; }
                .lf-sp { margin-left:auto; }
                .lf-btn { display:inline-flex; align-items:center; justify-content:center; gap:.4rem; padding:.6rem 1.1rem; border-radius:.8rem; font-size:.85rem; font-weight:700; cursor:pointer; border:1px solid transparent; text-decoration:none; transition:filter .15s, background .15s; }
                .lf-btn:focus-visible, .lf-x:focus-visible { outline:3px solid #93c5fd; outline-offset:2px; }
                .lf-utama { color:#fff; background:linear-gradient(135deg,#1a3266,#315da8); }
                .lf-utama:hover { filter:brightness(1.12); }
                .lf-biasa { color:#334155; background:#fff; border-color:#cbd5e1; }
                .lf-biasa:hover { background:#f1f5f9; }
                @keyframes lfLatar { from { opacity:0; } to { opacity:1; } }
                @keyframes lfMuncul { from { opacity:0; transform:translateY(16px) scale(.96); } to { opacity:1; transform:none; } }
                @media (max-width:640px) { .lf-latar { padding:.5rem; } .lf-kartu { height:92vh; border-radius:20px; } .lf-sp { margin-left:0; } }
                @media (prefers-reduced-motion: reduce) { .lf-latar, .lf-kartu { animation:none; } }
            </style>

            <div id="lf-latar" class="lf-latar" hidden>
                <div class="lf-kartu" role="dialog" aria-modal="true" aria-labelledby="lf-judul">
                    <div class="lf-kepala">
                        <span id="lf-ext" class="lf-ext" aria-hidden="true"></span>
                        <div style="min-width:0">
                            <p id="lf-judul" class="lf-judul"></p>
                            <p id="lf-meta" class="lf-meta"></p>
                        </div>
                        <button type="button" id="lf-tutup" class="lf-x" aria-label="Tutup">
                            <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                    <p id="lf-desk" class="lf-desk" hidden></p>
                    <div id="lf-isi" class="lf-isi"></div>

                    <div class="lf-kaki">
                        <a id="lf-tab" href="#" target="_blank" rel="noopener" class="lf-btn lf-utama">Buka di tab baru</a>
                        <button type="button" id="lf-tutup-bawah" class="lf-btn lf-biasa lf-sp">Tutup</button>
                    </div>
                </div>
            </div>

            <script>
                (function () {
                    const DOK = @json($dataFile);
                    const URL_JSZIP = '{{ asset('vendor/docx-preview/jszip.min.js') }}';
                    const URL_DOCX = '{{ asset('vendor/docx-preview/docx-preview.min.js') }}';
                    const $ = id => document.getElementById(id);
                    const latar = $('lf-latar');
                    let fokusAwal = null, sesi = 0, pustaka = null;

                    // Pustaka pratinjau Word dimuat sekali saja, hanya saat file .docx pertama dibuka
                    const muatSkrip = src => new Promise((ok, gagal) => {
                        const el = document.createElement('script');
                        el.src = src; el.onload = ok; el.onerror = () => gagal(new Error('skrip'));
                        document.head.appendChild(el);
                    });
                    function siapkanDocx() {
                        if (!pustaka) {
                            pustaka = (window.JSZip ? Promise.resolve() : muatSkrip(URL_JSZIP))
                                .then(() => window.docx ? null : muatSkrip(URL_DOCX));
                        }
                        return pustaka.catch(e => { pustaka = null; throw e; });
                    }
                    function pesan(isi, teks, unduh) {
                        isi.textContent = '';
                        const k = document.createElement('div'); k.className = 'lf-info';
                        k.append(teks);
                        if (unduh) {
                            k.append(document.createElement('br'));
                            const a = document.createElement('a'); a.href = unduh; a.textContent = 'Unduh file untuk membukanya';
                            k.appendChild(a);
                        }
                        isi.appendChild(k);
                    }
                    function tampilDocx(d, isi, token) {
                        pesan(isi, 'Memuat dokumen\u2026');
                        Promise.all([
                            siapkanDocx(),
                            fetch(d.lihat, {credentials: 'same-origin'}).then(r => { if (!r.ok) throw new Error('http'); return r.arrayBuffer(); }),
                        ]).then(([, buf]) => {
                            if (token !== sesi) return;
                            const wadah = document.createElement('div'); wadah.className = 'lf-docx';
                            isi.textContent = ''; isi.appendChild(wadah);
                            return window.docx.renderAsync(buf, wadah, null, {inWrapper: true});
                        }).catch(() => {
                            if (token === sesi) pesan(isi, 'Dokumen ini tidak dapat ditampilkan.', d.unduh);
                        });
                    }

                    function buka(id) {
                        const d = DOK[id];
                        if (!d) return;
                        // Word (.docx) dan PDF/TXT tampil di kartu; jenis lain (.doc, PowerPoint, Excel) diunduh seperti semula
                        if (!d.pratinjau && !d.docx) { window.location.href = d.unduh; return; }
                        fokusAwal = document.activeElement;
                        const token = ++sesi;
                        $('lf-ext').textContent = (d.ext || 'file').toUpperCase().slice(0, 4);
                        $('lf-judul').textContent = d.judul;
                        $('lf-meta').textContent = [d.nama, d.ukuran, d.tanggal].filter(Boolean).join(' \u00b7 ');
                        const desk = $('lf-desk'); desk.textContent = d.deskripsi || ''; desk.hidden = !d.deskripsi;

                        const isi = $('lf-isi'); isi.textContent = '';
                        const tab = $('lf-tab'); tab.hidden = !d.pratinjau;
                        if (d.pratinjau) {
                            const f = document.createElement('iframe');
                            f.className = 'lf-frame'; f.title = 'Pratinjau ' + d.judul; f.src = d.lihat;
                            isi.appendChild(f);
                            tab.href = d.lihat;
                        } else {
                            tampilDocx(d, isi, token);
                        }
                        latar.hidden = false;
                        document.documentElement.style.overflow = 'hidden';
                        $('lf-tutup').focus();
                    }
                    function tutup() {
                        sesi++;
                        latar.hidden = true;
                        $('lf-isi').textContent = '';
                        document.documentElement.style.overflow = '';
                        try { fokusAwal && fokusAwal.focus && fokusAwal.focus(); } catch (e) {}
                    }

                    document.querySelectorAll('[data-lihat]').forEach(b => b.addEventListener('click', () => buka(b.dataset.lihat)));
                    $('lf-tutup').addEventListener('click', tutup);
                    $('lf-tutup-bawah').addEventListener('click', tutup);
                    latar.addEventListener('click', e => { if (e.target === latar) tutup(); });
                    document.addEventListener('keydown', e => {
                        if (latar.hidden) return;
                        if (e.key === 'Escape') { e.preventDefault(); tutup(); }
                        else if (e.key === 'Tab') { // fokus tetap di dalam kartu
                            const f = [...latar.querySelectorAll('a[href], button')].filter(x => !x.hidden);
                            if (!f.length) return;
                            const awal = f[0], akhir = f[f.length - 1];
                            if (e.shiftKey && document.activeElement === awal) { e.preventDefault(); akhir.focus(); }
                            else if (!e.shiftKey && document.activeElement === akhir) { e.preventDefault(); awal.focus(); }
                        }
                    });
                })();
            </script>


        {{-- ===================== ASESMEN FORMATIF / SUMATIF ===================== --}}
        @elseif ($tab === 'formatif' || $tab === 'sumatif')

            @php
                $labelAsesmen = $tab === 'formatif' ? 'Asesmen Formatif' : 'Asesmen Sumatif';
                $isFormatif   = $tab === 'formatif';

                // warna tema per jenis (sama dengan kartu kategori di dashboard)
                $tema = $isFormatif
                    ? ['blob' => 'bg-amber-300/25', 'ikon' => 'from-amber-400 to-orange-500', 'bar' => 'bg-amber-500', 'chipAktif' => 'bg-amber-50 text-amber-700 border-amber-100', 'glow' => 'hover:shadow-amber-100', 'hoverJudul' => 'group-hover:text-amber-600', 'kosong' => 'from-amber-400 to-orange-500 shadow-amber-500/25']
                    : ['blob' => 'bg-rose-300/25',  'ikon' => 'from-rose-500 to-red-600',    'bar' => 'bg-rose-500',  'chipAktif' => 'bg-rose-50 text-rose-700 border-rose-100',   'glow' => 'hover:shadow-rose-100',  'hoverJudul' => 'group-hover:text-rose-600',  'kosong' => 'from-rose-500 to-red-600 shadow-rose-500/25'];

                $totalAsesmen = $kuis->count();
                $totalSoal    = (int) $kuis->sum('soal_count');
                $totalSiswa   = (int) $kuis->sum('hasil_kuis_count');
            @endphp

            {{-- ---------- header asesmen ---------- --}}
            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#142b5c] via-[#1a3975] to-[#2b5aa4] px-5 py-5 md:px-7 md:py-6 mb-6 shadow-lg shadow-blue-900/10">
                <div class="absolute -right-8 -top-10 w-44 h-44 rounded-full {{ $tema['blob'] }}"></div>
                <div class="absolute right-24 -bottom-14 w-32 h-32 rounded-full bg-white/10"></div>
                <div class="absolute inset-0 opacity-[.08]" style="background-image: radial-gradient(circle, #fff 1px, transparent 1px); background-size: 16px 16px;"></div>

                <div class="relative flex flex-col lg:flex-row lg:items-center justify-between gap-5">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 shrink-0 rounded-2xl bg-gradient-to-br {{ $tema['ikon'] }} text-white flex items-center justify-center shadow-lg ring-2 ring-white/20">
                            @if ($isFormatif)
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/></svg>
                            @else
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z"/></svg>
                            @endif
                        </div>
                        <div>
                            <h3 class="text-xl md:text-2xl font-bold text-white leading-tight">{{ $labelAsesmen }}</h3>
                            <p class="text-sm text-blue-100/80 mt-0.5 max-w-xl">
                                {{ $isFormatif
                                    ? 'Penilaian selama proses belajar untuk memantau pemahaman siswa.'
                                    : 'Penilaian akhir untuk mengukur ketercapaian pembelajaran.' }}
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-2.5 shrink-0">
                    <a href="{{ route('guru.kuis.create', ['pengampu' => $pengampu->id, 'jenis' => $tab]) }}"
                        class="group inline-flex items-center justify-center gap-2 bg-white text-[#1a3266] px-5 py-2.5 rounded-xl text-sm font-bold shadow-lg shadow-black/10
                               hover:-translate-y-0.5 hover:shadow-xl active:scale-95 transition-all duration-200 shrink-0">
                        <span class="w-5 h-5 rounded-full bg-[#1a3266] text-white flex items-center justify-center group-hover:rotate-90 transition-transform duration-300">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                        </span>
                        Buat {{ $labelAsesmen }}
                    </a>
                    <a href="{{ route('guru.kuis.create-file', ['pengampu' => $pengampu->id, 'jenis' => $tab]) }}"
                        class="inline-flex items-center justify-center gap-2 bg-white/15 text-white border border-white/30 px-5 py-2.5 rounded-xl text-sm font-bold
                               hover:bg-white/25 hover:-translate-y-0.5 active:scale-95 transition-all duration-200 shrink-0">
                        <span aria-hidden="true">📎</span>
                        Kirim File
                    </a>
                    </div>
                </div>

                {{-- ringkasan --}}
                <div class="relative grid grid-cols-3 gap-3 mt-5">
                    <div class="rounded-xl bg-white/10 border border-white/10 backdrop-blur-sm px-4 py-3">
                        <p class="text-2xl md:text-3xl font-extrabold text-white leading-none">{{ $totalAsesmen }}</p>
                        <p class="text-xs text-blue-100/80 mt-1.5">Asesmen</p>
                    </div>
                    <div class="rounded-xl bg-white/10 border border-white/10 backdrop-blur-sm px-4 py-3">
                        <p class="text-2xl md:text-3xl font-extrabold text-white leading-none">{{ $totalSoal }}</p>
                        <p class="text-xs text-blue-100/80 mt-1.5">Total Soal</p>
                    </div>
                    <div class="rounded-xl bg-white/10 border border-white/10 backdrop-blur-sm px-4 py-3">
                        <p class="text-2xl md:text-3xl font-extrabold text-white leading-none">{{ $totalSiswa }}</p>
                        <p class="text-xs text-blue-100/80 mt-1.5">Pengerjaan Siswa</p>
                    </div>
                </div>
            </div>

            {{-- ---------- daftar asesmen ---------- --}}
            <div class="grid grid-cols-1 gap-4">
            @forelse ($kuis as $k)
                <div class="group relative flex flex-col md:flex-row md:items-center justify-between gap-4 overflow-hidden bg-white border border-slate-100 rounded-2xl pl-6 pr-4 py-4
                            shadow-sm hover:shadow-xl {{ $tema['glow'] }} hover:-translate-y-0.5 hover:border-slate-200 transition-all duration-300">
                    <span class="absolute left-0 top-0 bottom-0 w-1.5 {{ $tema['bar'] }} group-hover:w-2 transition-all duration-300"></span>

                    <div class="flex items-center gap-4 min-w-0">
                        <div class="relative w-14 h-14 shrink-0 rounded-2xl bg-gradient-to-br {{ $tema['ikon'] }} text-white flex items-center justify-center shadow-md group-hover:scale-105 group-hover:-rotate-3 transition-transform duration-300">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M11.35 3.836c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m8.9-4.414c.376.023.75.05 1.124.08 1.131.094 1.976 1.057 1.976 2.192V16.5A2.25 2.25 0 0118 18.75h-2.25m-7.5-10.5H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V18.75m-7.5-10.5h6.375c.621 0 1.125.504 1.125 1.125v9.375m-8.25-3l1.5 1.5 3-3.75"/></svg>
                            <span class="absolute -top-1.5 -right-1.5 w-5 h-5 rounded-full bg-white text-slate-700 text-[10px] font-extrabold flex items-center justify-center shadow ring-2 ring-white">{{ $loop->iteration }}</span>
                        </div>

                        <div class="min-w-0">
                            <a href="{{ $k->isFile() ? '#file-kuis-' . $k->id : route('guru.kuis.show', $k) }}" title="{{ $k->isFile() ? 'Lihat file' : 'Lihat soal' }}"
                                @if ($k->isFile()) onclick="event.preventDefault();document.getElementById('file-kuis-{{ $k->id }}').classList.toggle('hidden')" @endif
                                class="block font-bold text-slate-800 text-base md:text-lg leading-snug truncate {{ $tema['hoverJudul'] }} transition-colors
                                       after:absolute after:inset-0 after:content-[''] focus-visible:outline-none focus-visible:after:ring-4 focus-visible:after:ring-blue-200 focus-visible:after:rounded-2xl">{{ $k->judul }}</a>

                            <div class="flex flex-wrap items-center gap-2 mt-2">
                                @if ($k->isFile())
                                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold border px-2.5 py-1 rounded-full {{ $tema['chipAktif'] }}">
                                        📎 {{ $k->lampiran->count() }} file
                                    </span>
                                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 bg-slate-50 border border-slate-100 px-2.5 py-1 rounded-full">
                                        Asesmen berbentuk file
                                    </span>
                                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold {{ $k->pengumpulan_count ? 'text-emerald-700 bg-emerald-50 border-emerald-100' : 'text-slate-500 bg-slate-50 border-slate-100' }} border px-2.5 py-1 rounded-full">
                                        {{ $k->pengumpulan_count }} jawaban masuk
                                    </span>
                                @else
                                <span class="inline-flex items-center gap-1.5 text-xs font-semibold border px-2.5 py-1 rounded-full {{ $tema['chipAktif'] }}">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z"/></svg>
                                    {{ $k->soal_count }} soal
                                </span>
                                <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-sky-700 bg-sky-50 border border-sky-100 px-2.5 py-1 rounded-full">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    {{ $k->durasi_menit }} menit
                                </span>
                                <span class="inline-flex items-center gap-1.5 text-xs font-semibold {{ $k->hasil_kuis_count ? 'text-emerald-700 bg-emerald-50 border-emerald-100' : 'text-slate-500 bg-slate-50 border-slate-100' }} border px-2.5 py-1 rounded-full">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/></svg>
                                    {{ $k->hasil_kuis_count }} siswa mengerjakan
                                </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="relative z-10 flex items-center gap-2 shrink-0">
                        @if (! $k->isFile() && $k->lampiran->isNotEmpty())
                            <button type="button" onclick="document.getElementById('file-kuis-{{ $k->id }}').classList.toggle('hidden')"
                                class="inline-flex items-center gap-1.5 text-xs font-semibold text-white bg-gradient-to-r from-[#1a3266] to-[#315da8] px-4 py-2.5 rounded-xl shadow-md shadow-blue-900/10 hover:-translate-y-0.5 hover:shadow-lg active:scale-95 transition">
                                📎 File ({{ $k->lampiran->count() }})
                            </button>
                        @endif
                        <a href="{{ route('guru.kuis.edit', $k) }}"
                            class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#1a3266] bg-white border border-slate-200 px-4 py-2.5 rounded-xl hover:bg-slate-50 hover:border-slate-300 hover:-translate-y-0.5 active:scale-95 transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125"/></svg>
                            Edit
                        </a>
                        <a href="{{ $k->isFile() ? route('guru.kuis.jawaban.index', $k) : route('guru.kuis.rekap', $k) }}"
                            class="inline-flex items-center gap-1.5 text-xs font-semibold text-white bg-gradient-to-r from-[#1a3266] to-[#315da8] px-4 py-2.5 rounded-xl shadow-md shadow-blue-900/10 hover:-translate-y-0.5 hover:shadow-lg active:scale-95 transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/></svg>
                            Rekap Nilai
                        </a>
                        <form method="POST" action="{{ route('guru.kuis.destroy', $k) }}" onsubmit="return confirm('Hapus asesmen ini beserta hasilnya?')">
                            @csrf @method('DELETE')
                            <button type="submit"
                                class="inline-flex items-center gap-1.5 text-xs font-semibold text-red-500 bg-red-50 border border-red-100 px-3.5 py-2.5 rounded-xl hover:bg-red-500 hover:text-white hover:border-red-500 active:scale-95 transition">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
                @if ($k->isFile() || $k->lampiran->isNotEmpty())
                    @include('guru.kuis._lampiran-panel', ['kuis' => $k])
                @endif
            @empty
                <div class="text-center py-14 rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50/50">
                    <div class="w-16 h-16 mx-auto rounded-2xl bg-gradient-to-br {{ $tema['kosong'] }} text-white flex items-center justify-center shadow-lg mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/></svg>
                    </div>
                    <p class="font-semibold text-slate-700">Belum ada {{ strtolower($labelAsesmen) }} di kelas ini</p>
                    <p class="text-sm text-slate-400 mt-1">Klik <span class="font-semibold text-slate-500">Buat {{ $labelAsesmen }}</span> untuk menyusun soal, atau <span class="font-semibold text-slate-500">Kirim File</span> untuk mengirim soal berupa file.</p>
                </div>
            @endforelse
            </div>


        {{-- ===================== FORUM DISKUSI ===================== --}}
        @elseif ($tab === 'forum')

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
                <div>
                    <h3 class="text-lg font-bold text-slate-800">Forum Diskusi</h3>
                    <p class="text-sm text-slate-400 mt-0.5">Percakapan guru dan siswa di kelas {{ $kelas->nama_kelas }}.</p>
                </div>
                <a href="{{ route('diskusi.index', ['kelas' => $kelas->id]) }}" class="{{ $btnUtama }}">
                    Buka Forum
                </a>
            </div>

            @forelse ($pesanForum as $ps)
                <div class="flex gap-3 mb-3">
                    <div class="w-8 h-8 shrink-0 rounded-full bg-blue-50 text-blue-600 text-xs font-bold flex items-center justify-center">
                        {{ strtoupper(substr($ps->user->name, 0, 1)) }}
                    </div>
                    <div class="bg-slate-50 rounded-2xl rounded-tl-sm px-4 py-2.5 min-w-0">
                        <p class="text-xs font-semibold text-slate-700">
                            {{ $ps->user->name }}
                            <span class="font-normal text-slate-400">&middot; {{ $ps->created_at->translatedFormat('d M, H:i') }}</span>
                        </p>
                        <p class="text-sm text-slate-600 mt-0.5 break-words">{{ $ps->pesan }}</p>
                    </div>
                </div>
            @empty
                <p class="text-sm text-slate-400 text-center py-10">Belum ada percakapan. Mulai diskusi lewat tombol Buka Forum.</p>
            @endforelse

        @endif

    </div>

@endsection