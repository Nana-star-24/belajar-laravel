@extends('layouts.app')

@section('title', 'Dashboard Siswa - Konekta')
@section('page-title', 'Dashboard')

@section('content')

{{-- kartu notifikasi di tengah layar --}}
@include('siswa.kuis._notif-jawaban')

<script>document.documentElement.classList.add('js');</script>

<style>
    /* Reveal saat di-scroll (hanya aktif kalau JS jalan) */
    .js .reveal { opacity: 0; transform: translateY(18px); transition: opacity .6s ease, transform .6s cubic-bezier(.22,1,.36,1); }
    .js .reveal.in { opacity: 1; transform: none; }

    /* Cahaya yang mengikuti kursor */
    .spot { position: relative; }
    .spot-layer { pointer-events: none; position: absolute; inset: 0; opacity: 0; transition: opacity .3s;
        background: radial-gradient(380px circle at var(--mx, 50%) var(--my, 50%), rgba(255,255,255,.22), transparent 45%); }
    .spot:hover .spot-layer { opacity: 1; }
    .spot-gelap .spot-layer { background: radial-gradient(320px circle at var(--mx, 50%) var(--my, 50%), rgba(99,102,241,.10), transparent 45%); }

    [data-tilt] { transform-style: preserve-3d; will-change: transform; }

    /* Pesan hero berganti */
    #pesan-hero { transition: opacity .4s ease, transform .4s ease; }
    #pesan-hero.keluar { opacity: 0; transform: translateY(6px); }

    /* Tab asesmen */
    .tab-asesmen { transition: all .25s ease; }
    .tab-asesmen.aktif { background: #fff; color: #1e3a8a; box-shadow: 0 4px 14px rgba(30,58,138,.14); }
    .item-asesmen { transition: opacity .25s ease, transform .25s ease; }
    .item-asesmen.sembunyi { display: none; }

    @media (prefers-reduced-motion: reduce) {
        .js .reveal { opacity: 1; transform: none; transition: none; }
        [data-tilt] { transform: none !important; }
    }
</style>

@php
    $jamSkrg = now()->hour;
    $sapaan  = $jamSkrg < 11 ? 'Selamat pagi' : ($jamSkrg < 15 ? 'Selamat siang' : ($jamSkrg < 18 ? 'Selamat sore' : 'Selamat malam'));
    $namaDpn = explode(' ', trim(auth()->user()->name))[0];
    $jmlAsesmen = $asesmenFormatif->count() + $asesmenSumatif->count();
    $semuaAsesmen = $asesmenFormatif->concat($asesmenSumatif)
        ->sortBy(fn ($k) => $k->waktu_selesai?->timestamp ?? PHP_INT_MAX)->values();
    $predikat = ! $rataNilai ? 'Belum ada nilai' : ($rataNilai >= 85 ? 'Luar biasa' : ($rataNilai >= 75 ? 'Sangat baik' : ($rataNilai >= 60 ? 'Cukup baik' : 'Ayo tingkatkan')));
    $pintasan = [
        ['Ruang Kelas',       'Materi, kuis, tugas', route('siswa.ruang-kelas.index'), '📚', 'from-indigo-500 to-blue-600',   'shadow-indigo-300'],
        ['Jalur Belajar TKJ', 'Belajar bertahap',    route('siswa.tkj.index'),         '🧭', 'from-sky-500 to-cyan-600',      'shadow-sky-300'],
        ['Simulasi',          'Topologi, crimping, PC', route('siswa.pusat-simulasi.index'), '🧪', 'from-violet-500 to-purple-600', 'shadow-violet-300'],
        ['Arena Game',        'Main sambil belajar', route('siswa.arena.index'),       '🎮', 'from-rose-500 to-pink-600',     'shadow-rose-300'],
        ['Unduhan',           'File dari guru',      route('siswa.unduhan.index'),     '📥', 'from-emerald-500 to-teal-600',  'shadow-emerald-300'],
    ];
@endphp

<div class="space-y-7">

    {{-- ================= HERO ================= --}}
    <div class="spot relative overflow-hidden rounded-[2rem] bg-gradient-to-br from-[#14275a] via-[#1d3a8a] to-violet-700 p-7 md:p-11 shadow-2xl shadow-indigo-300/40 animate-fade-up">

        <div class="spot-layer"></div>

        <svg class="absolute inset-0 w-full h-full opacity-[0.07]" aria-hidden="true">
            <defs>
                <pattern id="grid-hero" width="36" height="36" patternUnits="userSpaceOnUse">
                    <path d="M36 0H0V36" fill="none" stroke="#fff" stroke-width="1"/>
                </pattern>
            </defs>
            <rect width="100%" height="100%" fill="url(#grid-hero)"/>
        </svg>
        <div class="absolute -top-28 -right-16 w-80 h-80 rounded-full bg-fuchsia-400/25 blur-3xl"></div>
        <div class="absolute -bottom-32 left-1/3 w-80 h-80 rounded-full bg-cyan-300/20 blur-3xl"></div>
        <div class="absolute top-8 right-1/3 w-2.5 h-2.5 rounded-full bg-white/60 animate-bounce-soft"></div>
        <div class="absolute bottom-10 right-12 w-2 h-2 rounded-full bg-yellow-200/70 animate-bounce-soft"></div>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-9">

            <div class="min-w-0">
                <div class="inline-flex flex-wrap items-center gap-x-3 gap-y-1 px-4 py-2 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-sm font-semibold text-white mb-6">
                    <span class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        {{ now()->translatedFormat('l, d F Y') }}
                    </span>
                    <span class="hidden sm:inline text-white/40">|</span>
                    <span id="jam-hidup" class="tabular-nums text-yellow-200">{{ now()->format('H:i:s') }}</span>
                </div>

                <h2 class="text-4xl md:text-5xl font-extrabold tracking-tight text-white leading-[1.1]">
                    {{ $sapaan }},<br class="sm:hidden"> {{ $namaDpn }} <span class="animate-wave">👋</span>
                </h2>

                <p id="pesan-hero" class="text-white/90 text-base md:text-lg max-w-xl mt-4 leading-relaxed min-h-[3.5rem]">
                    Yuk lanjutkan perjalanan belajarmu. Selesaikan materi, ikuti asesmen, dan tingkatkan kemampuanmu hari ini.
                </p>

                <div class="flex flex-wrap gap-3 mt-7">
                    <a href="{{ route('siswa.ruang-kelas.index') }}"
                       class="inline-flex items-center gap-2 px-6 py-3.5 rounded-2xl bg-white text-[#16305e] text-base font-extrabold shadow-lg shadow-black/10 hover:-translate-y-0.5 hover:shadow-xl active:translate-y-0 transition">
                        Lanjut Belajar
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                    </a>
                    <a href="{{ route('siswa.tkj.index') }}"
                       class="inline-flex items-center gap-2 px-6 py-3.5 rounded-2xl bg-white/10 hover:bg-white/20 backdrop-blur-md border border-white/30 text-white text-base font-bold transition">
                        🧭 Jalur Belajar TKJ
                    </a>
                </div>
            </div>

            {{-- Progres --}}
            <div class="flex items-center gap-6 shrink-0 bg-white/10 backdrop-blur-xl border border-white/25 rounded-3xl px-7 py-6 shadow-xl shadow-black/10">
                <div class="relative w-32 h-32">
                    <svg class="w-32 h-32 -rotate-90" viewBox="0 0 44 44">
                        <circle cx="22" cy="22" r="18" fill="none" stroke="rgba(255,255,255,.18)" stroke-width="4"/>
                        <circle cx="22" cy="22" r="18" fill="none" stroke="#fde68a" stroke-width="4" stroke-linecap="round"
                                stroke-dasharray="113.1" style="stroke-dashoffset:113.1;transition:stroke-dashoffset 1.3s cubic-bezier(.22,1,.36,1)"
                                data-ring-progress="{{ $persenProgress }}"/>
                    </svg>
                    <div class="absolute inset-0 flex flex-col items-center justify-center text-white">
                        <span class="text-3xl font-extrabold leading-none">{{ $persenProgress }}<span class="text-base text-white/70">%</span></span>
                        <span class="text-xs text-white/75 mt-1 font-medium">progres</span>
                    </div>
                </div>

                <div>
                    <p class="text-sm font-semibold text-indigo-100">Materi selesai</p>
                    <p class="text-3xl font-extrabold text-white leading-tight">{{ $materiSelesai }}<span class="text-lg font-semibold text-white/60"> / {{ $totalMateri }}</span></p>
                    <p class="text-sm text-indigo-100/90 mt-2 max-w-[10rem] leading-snug">
                        {{ $persenProgress >= 100 ? 'Semua materi tuntas. Keren!' : ($persenProgress > 0 ? 'Terus semangat, kamu di jalur yang benar.' : 'Mulai materi pertamamu hari ini.') }}
                    </p>
                </div>
            </div>

        </div>
    </div>


    {{-- ================= AKSES CEPAT ================= --}}
    <section class="reveal">
        <div class="flex items-end justify-between mb-4 px-1">
            <div>
                <h3 class="text-xl font-extrabold text-slate-800">Akses Cepat</h3>
                <p class="text-sm text-slate-500 mt-0.5">Langsung ke fitur yang paling sering dipakai</p>
            </div>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-5 gap-3 md:gap-4">
            @foreach ($pintasan as [$nama, $ket, $url, $ikon, $grad, $bayang])
                <a href="{{ $url }}" data-tilt
                   class="spot spot-gelap group relative overflow-hidden bg-white rounded-2xl border border-slate-100 p-4 md:p-5 shadow-sm hover:shadow-xl hover:border-indigo-100 transition-shadow duration-300">
                    <div class="spot-layer"></div>
                    <div class="relative w-14 h-14 rounded-2xl bg-gradient-to-br {{ $grad }} flex items-center justify-center text-3xl shadow-lg {{ $bayang }} group-hover:scale-110 group-hover:-rotate-6 transition-transform duration-300">
                        {{ $ikon }}
                    </div>
                    <p class="relative mt-4 text-[15px] font-extrabold text-slate-800 leading-tight">{{ $nama }}</p>
                    <p class="relative text-sm text-slate-500 mt-1 leading-snug">{{ $ket }}</p>
                </a>
            @endforeach
        </div>
    </section>


    {{-- ================= STATISTIK ================= --}}
    <section class="reveal">
        <div class="mb-4 px-1">
            <h3 class="text-xl font-extrabold text-slate-800">Ringkasan Belajarmu</h3>
            <p class="text-sm text-slate-500 mt-0.5">Perkembangan terbaru dari materi dan asesmen</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

            {{-- Progress materi --}}
            <a href="{{ route('siswa.ruang-kelas.index') }}" data-tilt
               class="spot group relative overflow-hidden rounded-3xl p-7 text-white bg-gradient-to-br from-indigo-500 to-blue-600 shadow-lg shadow-indigo-200 hover:shadow-2xl hover:shadow-indigo-300/60 transition-shadow duration-300">
                <div class="spot-layer"></div>
                <div class="absolute -right-6 -top-6 w-32 h-32 rounded-full bg-white/15 group-hover:scale-125 transition-transform duration-500"></div>
                <div class="absolute right-6 bottom-5 text-7xl opacity-20 group-hover:opacity-30 group-hover:scale-110 transition">📖</div>
                <p class="relative text-base font-bold text-indigo-50">Progress Materi</p>
                <p class="relative text-5xl font-extrabold mt-3 leading-none"><span data-countup="{{ (int) $persenProgress }}">0</span><span class="text-3xl text-white/70">%</span></p>
                <p class="relative text-sm text-indigo-50/95 mt-2">{{ $materiSelesai }} dari {{ $totalMateri }} materi selesai</p>
                <div class="relative mt-5 h-2.5 bg-white/25 rounded-full overflow-hidden">
                    <div class="h-full bg-white rounded-full transition-all duration-1000 ease-out" style="width:0%" data-bar-progress="{{ $persenProgress }}"></div>
                </div>
            </a>

            {{-- Rata-rata nilai --}}
            <div data-tilt
               class="spot group relative overflow-hidden rounded-3xl p-7 text-white bg-gradient-to-br from-emerald-500 to-teal-600 shadow-lg shadow-emerald-200 hover:shadow-2xl hover:shadow-emerald-300/60 transition-shadow duration-300">
                <div class="spot-layer"></div>
                <div class="absolute -right-6 -top-6 w-32 h-32 rounded-full bg-white/15 group-hover:scale-125 transition-transform duration-500"></div>
                <div class="absolute right-6 bottom-5 text-7xl opacity-20 group-hover:opacity-30 group-hover:scale-110 transition">🏆</div>
                <p class="relative text-base font-bold text-emerald-50">Rata-rata Nilai</p>
                <p class="relative text-5xl font-extrabold mt-3 leading-none">
                    @if ($rataNilai)
                        <span data-countup="{{ round($rataNilai, 1) }}">0</span>
                    @else
                        -
                    @endif
                </p>
                <p class="relative text-sm text-emerald-50/95 mt-2">Dari semua asesmen yang dikerjakan</p>
                <span class="relative inline-flex mt-5 px-4 py-1.5 rounded-full bg-white/25 text-sm font-bold">{{ $predikat }}</span>
            </div>

            {{-- Asesmen menunggu --}}
            <a href="#asesmen" data-tilt
               class="spot group relative overflow-hidden rounded-3xl p-7 text-white bg-gradient-to-br from-amber-400 to-orange-500 shadow-lg shadow-amber-200 hover:shadow-2xl hover:shadow-amber-300/60 transition-shadow duration-300">
                <div class="spot-layer"></div>
                <div class="absolute -right-6 -top-6 w-32 h-32 rounded-full bg-white/20 group-hover:scale-125 transition-transform duration-500"></div>
                <div class="absolute right-6 bottom-5 text-7xl opacity-20 group-hover:opacity-30 group-hover:scale-110 transition">📝</div>
                <p class="relative text-base font-bold text-amber-50">Asesmen Menunggu</p>
                <p class="relative text-5xl font-extrabold mt-3 leading-none"><span data-countup="{{ (int) $jmlAsesmen }}">0</span></p>
                <p class="relative text-sm text-amber-50 mt-2">Formatif dan sumatif belum selesai</p>
                <div class="relative flex flex-wrap gap-2 mt-5">
                    <span class="px-3.5 py-1.5 rounded-full bg-white/25 text-sm font-bold">{{ $asesmenFormatif->count() }} formatif</span>
                    <span class="px-3.5 py-1.5 rounded-full bg-white/25 text-sm font-bold">{{ $asesmenSumatif->count() }} sumatif</span>
                </div>
            </a>

        </div>
    </section>


    {{-- ================= KONTEN ================= --}}
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

        {{-- KOLOM UTAMA: ASESMEN --}}
        <section id="asesmen" class="xl:col-span-2 scroll-mt-24 reveal">

            @if ($semuaAsesmen->isNotEmpty())

                <div class="bg-white rounded-[1.75rem] border border-slate-100 shadow-sm overflow-hidden">

                    <div class="p-6 md:p-7 bg-gradient-to-r from-indigo-50 via-sky-50 to-rose-50 border-b border-slate-100">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div>
                                <h3 class="text-xl font-extrabold text-slate-800">Asesmen Untukmu</h3>
                                <p class="text-sm text-slate-600 mt-0.5">Asesmen yang dibuat gurumu dan belum selesai kamu kerjakan</p>
                            </div>

                            {{-- Tab filter --}}
                            <div class="inline-flex p-1.5 rounded-2xl bg-white/70 border border-white gap-1 self-start" role="tablist">
                                <button type="button" data-filter="semua" class="tab-asesmen aktif px-4 py-2 rounded-xl text-sm font-bold text-slate-600">
                                    Semua <span class="ml-1 text-xs opacity-70">{{ $semuaAsesmen->count() }}</span>
                                </button>
                                <button type="button" data-filter="formatif" class="tab-asesmen px-4 py-2 rounded-xl text-sm font-bold text-slate-600">
                                    Formatif <span class="ml-1 text-xs opacity-70">{{ $asesmenFormatif->count() }}</span>
                                </button>
                                <button type="button" data-filter="sumatif" class="tab-asesmen px-4 py-2 rounded-xl text-sm font-bold text-slate-600">
                                    Sumatif <span class="ml-1 text-xs opacity-70">{{ $asesmenSumatif->count() }}</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="p-3 md:p-4 space-y-2" id="daftar-asesmen">
                        @foreach ($semuaAsesmen as $k)
                            @php
                                $w       = $k->jenis === 'sumatif' ? 'rose' : 'sky';
                                $ikon    = $k->jenis === 'sumatif' ? '🎯' : '📝';
                                $lanjut  = $k->hasil_saya && $k->hasil_saya->status === 'berlangsung';
                                $mendesak = $k->waktu_selesai && now()->diffInHours($k->waktu_selesai, false) <= 24;
                            @endphp

                            <div data-jenis="{{ $k->jenis }}"
                                 class="item-asesmen group flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-4 md:p-5 rounded-2xl border border-slate-100 hover:border-{{ $w }}-200 hover:bg-{{ $w }}-50/60 hover:shadow-md transition">

                                <div class="flex items-center gap-4 min-w-0">
                                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-{{ $w }}-100 to-{{ $w }}-50 flex items-center justify-center shrink-0 text-2xl group-hover:scale-110 transition-transform">{{ $ikon }}</div>

                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-center gap-2 mb-1">
                                            <span class="text-xs px-2.5 py-1 rounded-full bg-{{ $w }}-100 text-{{ $w }}-700 font-bold uppercase tracking-wide">{{ $k->jenis }}</span>
                                            @if ($lanjut)
                                                <span class="text-xs px-2.5 py-1 rounded-full bg-amber-100 text-amber-700 font-bold">Sedang dikerjakan</span>
                                            @elseif ($mendesak)
                                                <span class="text-xs px-2.5 py-1 rounded-full bg-red-100 text-red-600 font-bold animate-pulse">Segera berakhir</span>
                                            @endif
                                        </div>

                                        <p class="font-extrabold text-base md:text-lg text-slate-800 leading-snug">{{ $k->judul }}</p>

                                        <p class="text-sm text-slate-500 mt-1">
                                            {{ $k->pengampu?->mapel?->nama_mapel ?? 'Asesmen' }}
                                            &middot; {{ $k->soal_count }} soal
                                            @if ($k->durasi_menit) &middot; {{ $k->durasi_menit }} menit @endif
                                        </p>

                                        @if ($k->waktu_selesai)
                                            <p class="text-sm mt-1.5 font-bold {{ $mendesak ? 'text-red-500' : 'text-' . $w . '-600' }}">
                                                ⏳ Batas {{ $k->waktu_selesai->translatedFormat('d M, H:i') }}
                                                <span class="font-semibold opacity-80">({{ $k->waktu_selesai->locale('id')->diffForHumans() }})</span>
                                            </p>
                                        @elseif ($k->waktu_mulai)
                                            <p class="text-sm mt-1.5 font-bold text-{{ $w }}-600">🗓️ Mulai {{ $k->waktu_mulai->translatedFormat('d M, H:i') }}</p>
                                        @endif
                                    </div>
                                </div>

                                <a href="{{ route('siswa.kuis.mulai', $k) }}"
                                   class="shrink-0 inline-flex items-center justify-center gap-2 text-sm font-extrabold bg-gradient-to-r from-{{ $w }}-500 to-{{ $w }}-600 text-white px-6 py-3 rounded-xl shadow-md shadow-{{ $w }}-200 hover:-translate-y-0.5 hover:shadow-lg active:translate-y-0 transition">
                                    Kerjakan
                                    <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                                </a>

                            </div>
                        @endforeach

                        <div id="asesmen-kosong-filter" class="hidden py-12 text-center">
                            <div class="text-4xl mb-2">🔍</div>
                            <p class="font-bold text-slate-600">Tidak ada asesmen di kategori ini</p>
                            <p class="text-sm text-slate-500 mt-1">Coba pilih tab lain.</p>
                        </div>
                    </div>

                </div>

            @else

                <div class="relative overflow-hidden bg-white rounded-[1.75rem] border border-slate-100 shadow-sm py-20 text-center">
                    <div class="absolute -top-14 -right-14 w-44 h-44 rounded-full bg-indigo-50"></div>
                    <div class="absolute -bottom-16 -left-12 w-40 h-40 rounded-full bg-emerald-50"></div>
                    <div class="relative">
                        <div class="w-24 h-24 mx-auto rounded-3xl bg-gradient-to-br from-indigo-100 to-violet-100 flex items-center justify-center text-5xl mb-5 animate-float">✨</div>
                        <p class="font-extrabold text-slate-800 text-xl">Belum ada asesmen</p>
                        <p class="text-base text-slate-500 mt-2 max-w-sm mx-auto">Asesmen formatif dan sumatif dari gurumu akan muncul di sini begitu dibuat.</p>
                    </div>
                </div>

            @endif

        </section>


        {{-- SIDEBAR --}}
        <div class="space-y-6">

            {{-- AKTIVITAS --}}
            <section class="reveal bg-white rounded-[1.75rem] border border-slate-100 shadow-sm overflow-hidden">

                <div class="p-6 bg-gradient-to-r from-indigo-50 to-white border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h3 class="font-extrabold text-xl text-slate-800">Aktivitas Terakhir</h3>
                        <p class="text-sm text-slate-500 mt-0.5">Materi yang baru kamu selesaikan</p>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-indigo-400 to-indigo-600 text-white flex items-center justify-center text-2xl shadow-lg shadow-indigo-200">🕓</div>
                </div>

                <div class="p-6">
                    @forelse ($aktivitasTerakhir as $aktivitas)
                        <div class="relative flex gap-4 {{ ! $loop->last ? 'pb-6' : '' }}">
                            @unless ($loop->last)
                                <div class="absolute left-[19px] top-10 bottom-0 w-0.5 bg-indigo-100"></div>
                            @endunless

                            <div class="relative z-10 w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-400 to-emerald-600 text-white flex items-center justify-center shrink-0 shadow-md shadow-emerald-100">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            </div>

                            <div class="min-w-0">
                                <p class="text-[15px] text-slate-600 leading-snug">
                                    Menyelesaikan materi
                                    <span class="font-extrabold text-slate-800">{{ $aktivitas->materi->judul ?? '-' }}</span>
                                </p>
                                <p class="text-sm text-slate-500 mt-1">{{ $aktivitas->tanggal_selesai?->locale('id')->diffForHumans() }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-6">
                            <div class="text-5xl mb-3">🌱</div>
                            <p class="text-base font-bold text-slate-600">Belum ada aktivitas</p>
                            <p class="text-sm text-slate-500 mt-1">Selesaikan materi pertamamu untuk memulai.</p>
                        </div>
                    @endforelse
                </div>

            </section>

        </div>

    </div>

</div>


@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const kurangGerak = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // ---- Cincin & bar progres ----
    document.querySelectorAll('[data-ring-progress]').forEach(function (el) {
        const persen = parseFloat(el.dataset.ringProgress) || 0;
        const offset = 113.1 - (113.1 * Math.min(persen, 100) / 100);
        setTimeout(() => { el.style.strokeDashoffset = offset; }, 200);
    });
    document.querySelectorAll('[data-bar-progress]').forEach(function (el) {
        const persen = parseFloat(el.dataset.barProgress) || 0;
        setTimeout(() => { el.style.width = Math.min(persen, 100) + '%'; }, 200);
    });

    // ---- Jam hidup ----
    const jam = document.getElementById('jam-hidup');
    if (jam) {
        const p2 = n => String(n).padStart(2, '0');
        setInterval(() => {
            const d = new Date();
            jam.textContent = p2(d.getHours()) + ':' + p2(d.getMinutes()) + ':' + p2(d.getSeconds());
        }, 1000);
    }

    // ---- Pesan hero berganti ----
    const pesan = document.getElementById('pesan-hero');
    if (pesan && !kurangGerak) {
        const daftar = [
            'Yuk lanjutkan perjalanan belajarmu. Selesaikan materi, ikuti asesmen, dan tingkatkan kemampuanmu hari ini.',
            'Belajar sedikit tapi rutin lebih baik daripada sekaligus tapi jarang. Satu materi hari ini sudah cukup bagus.',
            'Jangan lupa coba Simulasi Crimping dan Topologi. Praktik membuat konsepnya lebih mudah diingat.',
            'Ada soal yang sulit? Tanyakan di ruang diskusi, gurumu dan temanmu siap membantu.',
        ];
        let i = 0;
        setInterval(() => {
            pesan.classList.add('keluar');
            setTimeout(() => {
                i = (i + 1) % daftar.length;
                pesan.textContent = daftar[i];
                pesan.classList.remove('keluar');
            }, 400);
        }, 7000);
    }

    // ---- Cahaya mengikuti kursor ----
    document.querySelectorAll('.spot').forEach(function (el) {
        el.addEventListener('mousemove', function (e) {
            const r = el.getBoundingClientRect();
            el.style.setProperty('--mx', (e.clientX - r.left) + 'px');
            el.style.setProperty('--my', (e.clientY - r.top) + 'px');
        });
    });

    // ---- Efek miring 3D halus ----
    if (!kurangGerak && window.matchMedia('(hover: hover)').matches) {
        document.querySelectorAll('[data-tilt]').forEach(function (el) {
            el.addEventListener('mousemove', function (e) {
                const r = el.getBoundingClientRect();
                const x = (e.clientX - r.left) / r.width - 0.5;
                const y = (e.clientY - r.top) / r.height - 0.5;
                el.style.transition = 'transform .12s ease-out, box-shadow .3s';
                el.style.transform = 'perspective(800px) rotateX(' + (-y * 7) + 'deg) rotateY(' + (x * 9) + 'deg) translateY(-4px)';
            });
            el.addEventListener('mouseleave', function () {
                el.style.transition = 'transform .5s cubic-bezier(.22,1,.36,1), box-shadow .3s';
                el.style.transform = '';
            });
        });
    }

    // ---- Muncul saat di-scroll ----
    const reveal = document.querySelectorAll('.reveal');
    if ('IntersectionObserver' in window) {
        const io = new IntersectionObserver(function (entries) {
            entries.forEach(function (en) {
                if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); }
            });
        }, { threshold: 0.08 });
        reveal.forEach(el => io.observe(el));
    } else {
        reveal.forEach(el => el.classList.add('in'));
    }

    // ---- Tab filter asesmen ----
    const tabs = document.querySelectorAll('[data-filter]');
    const items = document.querySelectorAll('.item-asesmen');
    const kosong = document.getElementById('asesmen-kosong-filter');
    tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            const f = tab.dataset.filter;
            tabs.forEach(t => t.classList.toggle('aktif', t === tab));
            let tampil = 0;
            items.forEach(function (it) {
                const cocok = f === 'semua' || it.dataset.jenis === f;
                it.classList.toggle('sembunyi', !cocok);
                if (cocok) tampil++;
            });
            if (kosong) kosong.classList.toggle('hidden', tampil > 0);
        });
    });
});
</script>
@endpush

@endsection