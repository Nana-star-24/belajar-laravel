@extends('layouts.app')
@section('title', 'Simulasi - Konekta')
@section('page-title', 'Simulasi')

@section('content')
@include('siswa.simulasi._tab')

<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">

<style>
    .sim-display { font-family: 'Space Grotesk', 'Inter', sans-serif; letter-spacing: -.015em; }

    /* ---------- Banner ---------- */
    .sim-hero {
        background-color: #0b1b3a;
        background-image: radial-gradient(rgba(255,255,255,.06) 1px, transparent 1px);
        background-size: 18px 18px;
    }
    .sim-mono { font-family: ui-monospace, 'Cascadia Mono', Consolas, 'Liberation Mono', monospace; }

    /* Baris terminal muncul satu per satu saat halaman dibuka */
    @keyframes sim-tampil { from { opacity: 0; transform: translateY(3px); } }
    .sim-baris { animation: sim-tampil .25s ease-out backwards; animation-delay: var(--d, 0s); }
    @keyframes sim-kedip { 50% { opacity: 0; } }
    .sim-kursor {
        display: inline-block; width: 8px; height: 1.05em; vertical-align: -3px;
        background: #cbd5e1; animation: sim-kedip 1s steps(1) infinite;
    }

    /* ---------- Kartu ---------- */
    .sim-kartu {
        transition: transform .28s cubic-bezier(.22,1,.36,1), box-shadow .28s ease, border-color .28s ease;
    }
    .sim-kartu:hover {
        transform: translateY(-4px);
        border-color: var(--a);
        box-shadow: 0 18px 34px -14px rgba(15,23,42,.28);
    }
    .sim-kartu:hover { border-color: color-mix(in srgb, var(--a) 55%, white); }

    .sim-art {
        background-color: #0b1b3a;
        background-image:
            radial-gradient(120% 90% at 50% 0%, color-mix(in srgb, var(--a) 30%, #0b1b3a) 0%, transparent 70%),
            radial-gradient(rgba(255,255,255,.07) 1px, transparent 1px);
        background-size: 100% 100%, 14px 14px;
    }

    .sim-chip {
        background: #f1f5f9; border: 1px solid #e2e8f0; color: #334155;
    }
    @supports (background: color-mix(in srgb, red 10%, white)) {
        .sim-chip {
            background: color-mix(in srgb, var(--a) 9%, white);
            border-color: color-mix(in srgb, var(--a) 32%, white);
        }
    }

    /* Ilustrasi bergerak hanya saat kartu di-hover */
    @keyframes sim-alir { to { stroke-dashoffset: -20; } }
    @keyframes sim-putar { to { transform: rotate(360deg); } }
    .sim-kartu:hover .sim-alir { animation: sim-alir .9s linear infinite; }
    .sim-kartu:hover .sim-kipas { animation: sim-putar 1.1s linear infinite; }
    .sim-kipas { transform-box: fill-box; transform-origin: center; }
    .sim-kabel { transition: transform .55s cubic-bezier(.22,1,.36,1); }
    .sim-kartu:hover .sim-kabel { transform: translateX(9px); }
    .sim-cpu { transition: filter .3s ease; }
    .sim-kartu:hover .sim-cpu { filter: drop-shadow(0 0 6px #5eead4); }

    @media (prefers-reduced-motion: reduce) {
        .sim-baris, .sim-kursor { animation: none; }
        .sim-kartu, .sim-kabel, .sim-cpu { transition: none; }
        .sim-kartu:hover { transform: none; }
        .sim-kartu:hover .sim-alir, .sim-kartu:hover .sim-kipas { animation: none; }
        .sim-kartu:hover .sim-kabel { transform: none; }
    }
</style>

@php
    $daftar = [
        [
            'id'    => 'topologi',
            'nama'  => 'Simulasi Topologi',
            'ket'   => 'Rancang jaringan: pasang PC, switch, dan router, atur IP, lalu uji dengan ping.',
            'url'   => route('siswa.simulasi.index'),
            'warna' => '#8b5cf6',
            'chip'  => ['PC', 'Switch', 'Router', 'Ping'],
        ],
        [
            'id'    => 'crimping',
            'nama'  => 'Simulasi Crimping',
            'ket'   => 'Latihan menyusun urutan kabel UTP (T568A / T568B) sebelum di-crimping.',
            'url'   => route('siswa.crimping.index'),
            'warna' => '#f59e0b',
            'chip'  => ['Kabel UTP', 'T568A', 'T568B'],
        ],
        [
            'id'    => 'perakitan',
            'nama'  => 'Simulasi Perakitan PC',
            'ket'   => 'Pasang komponen PC ke tempat yang benar, dari CPU sampai kabel daya.',
            'url'   => route('siswa.perakitan.index'),
            'warna' => '#14b8a6',
            'chip'  => ['CPU', 'RAM', 'Kabel daya'],
        ],
    ];
@endphp

<div class="max-w-7xl mx-auto space-y-5 md:space-y-6">

    {{-- ================= BANNER ================= --}}
    <section class="sim-hero rounded-[1.75rem] px-6 py-8 md:px-10 md:py-11 grid lg:grid-cols-[1.05fr_1fr] gap-8 lg:gap-12 items-center">
        <div>
            <h2 class="sim-display text-white font-bold leading-[1.1] text-[1.9rem] md:text-[2.6rem]">
                Ruang praktik TKJ di browser
            </h2>
            <p class="mt-4 text-slate-300 leading-relaxed max-w-md">
                Pasang kabel, rakit PC, dan uji jaringan sesukamu. Salah? Ulangi saja, tidak ada alat yang rusak. Pilih satu simulasi di bawah untuk mulai.
            </p>
        </div>

        <div class="rounded-xl overflow-hidden border border-white/10 shadow-2xl shadow-black/40 w-full max-w-lg lg:justify-self-end"
             role="img" aria-label="Contoh perintah ping yang berhasil di Command Prompt">
            <div class="flex items-center gap-2 px-4 py-2.5 bg-[#13254f]">
                <span class="w-2.5 h-2.5 rounded-full bg-[#8b5cf6]"></span>
                <span class="w-2.5 h-2.5 rounded-full bg-[#f59e0b]"></span>
                <span class="w-2.5 h-2.5 rounded-full bg-[#14b8a6]"></span>
                <span class="ml-2 text-xs font-medium text-slate-300">Command Prompt</span>
            </div>
            <div class="sim-mono bg-[#07122b] px-4 py-4 text-[12.5px] md:text-[13px] leading-6 text-slate-200">
                <p class="sim-baris" style="--d:.25s">C:\&gt; ping 192.168.1.1</p>
                <p class="sim-baris mt-2" style="--d:1s">Reply from 192.168.1.1: bytes=32 time&lt;1ms TTL=64</p>
                <p class="sim-baris" style="--d:1.4s">Reply from 192.168.1.1: bytes=32 time&lt;1ms TTL=64</p>
                <p class="sim-baris" style="--d:1.8s">Reply from 192.168.1.1: bytes=32 time&lt;1ms TTL=64</p>
                <p class="sim-baris mt-2 text-teal-300" style="--d:2.4s">Packets: Sent = 3, Received = 3, Lost = 0 (0% loss)</p>
                <p class="sim-baris mt-2" style="--d:2.9s">C:\&gt; <span class="sim-kursor"></span></p>
            </div>
        </div>
    </section>

    {{-- ================= KARTU SIMULASI ================= --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 lg:gap-5">
        @foreach ($daftar as $k)
            <a href="{{ $k['url'] }}"
               style="--a: {{ $k['warna'] }}"
               class="sim-kartu group flex flex-col bg-white rounded-[1.5rem] border border-slate-200 p-3 shadow-sm focus:outline-none focus-visible:ring-4 focus-visible:ring-indigo-200">

                {{-- Ilustrasi --}}
                <div class="sim-art rounded-2xl h-40 md:h-44 overflow-hidden flex items-center justify-center">

                    @if ($k['id'] === 'topologi')
                        <svg viewBox="0 0 240 140" fill="none" class="w-full h-full p-1.5" aria-hidden="true">
                            <g class="sim-alir" stroke="#a78bfa" stroke-width="2" stroke-linecap="round" stroke-dasharray="4 6">
                                <path d="M54 36 L104 64"/>
                                <path d="M54 104 L104 76"/>
                                <path d="M136 70 H186"/>
                            </g>
                            {{-- PC atas --}}
                            <rect x="20" y="24" width="34" height="24" rx="4" fill="#1b2f63" stroke="#a78bfa" stroke-width="1.6"/>
                            <rect x="26" y="30" width="22" height="12" rx="2" fill="#a78bfa" opacity=".35"/>
                            <path d="M30 54h14" stroke="#a78bfa" stroke-width="2" stroke-linecap="round"/>
                            {{-- PC bawah --}}
                            <rect x="20" y="92" width="34" height="24" rx="4" fill="#1b2f63" stroke="#a78bfa" stroke-width="1.6"/>
                            <rect x="26" y="98" width="22" height="12" rx="2" fill="#a78bfa" opacity=".35"/>
                            <path d="M30 122h14" stroke="#a78bfa" stroke-width="2" stroke-linecap="round"/>
                            {{-- Switch --}}
                            <rect x="104" y="54" width="32" height="32" rx="5" fill="#1b2f63" stroke="#c4b5fd" stroke-width="1.6"/>
                            <circle cx="112" cy="62" r="1.8" fill="#4ade80"/>
                            <circle cx="120" cy="62" r="1.8" fill="#4ade80"/>
                            <circle cx="128" cy="62" r="1.8" fill="#c4b5fd" opacity=".5"/>
                            <rect x="109" y="72" width="5" height="7" rx="1" fill="#a78bfa"/>
                            <rect x="117.5" y="72" width="5" height="7" rx="1" fill="#a78bfa"/>
                            <rect x="126" y="72" width="5" height="7" rx="1" fill="#a78bfa"/>
                            {{-- Router --}}
                            <path d="M196 58 L192 44 M212 58 L216 44" stroke="#c4b5fd" stroke-width="2" stroke-linecap="round"/>
                            <circle cx="192" cy="43" r="2.4" fill="#c4b5fd"/>
                            <circle cx="216" cy="43" r="2.4" fill="#c4b5fd"/>
                            <rect x="186" y="58" width="36" height="24" rx="5" fill="#1b2f63" stroke="#c4b5fd" stroke-width="1.6"/>
                            <circle cx="195" cy="70" r="2" fill="#4ade80"/>
                            <circle cx="203" cy="70" r="2" fill="#a78bfa"/>
                            <circle cx="211" cy="70" r="2" fill="#a78bfa" opacity=".5"/>
                        </svg>

                    @elseif ($k['id'] === 'crimping')
                        <svg viewBox="0 0 240 140" fill="none" class="w-full h-full p-1.5" aria-hidden="true">
                            {{-- 8 kabel urutan T568B --}}
                            <g class="sim-kabel" stroke-width="5">
                                {{-- 1 putih-oranye --}}
                                <path d="M14 45.5H190" stroke="#f8fafc"/>
                                <path d="M14 45.5H190" stroke="#f97316" stroke-dasharray="5 5"/>
                                {{-- 2 oranye --}}
                                <path d="M14 52.5H190" stroke="#f97316"/>
                                {{-- 3 putih-hijau --}}
                                <path d="M14 59.5H190" stroke="#f8fafc"/>
                                <path d="M14 59.5H190" stroke="#22c55e" stroke-dasharray="5 5"/>
                                {{-- 4 biru --}}
                                <path d="M14 66.5H190" stroke="#3b82f6"/>
                                {{-- 5 putih-biru --}}
                                <path d="M14 73.5H190" stroke="#f8fafc"/>
                                <path d="M14 73.5H190" stroke="#3b82f6" stroke-dasharray="5 5"/>
                                {{-- 6 hijau --}}
                                <path d="M14 80.5H190" stroke="#22c55e"/>
                                {{-- 7 putih-cokelat --}}
                                <path d="M14 87.5H190" stroke="#f8fafc"/>
                                <path d="M14 87.5H190" stroke="#b45309" stroke-dasharray="5 5"/>
                                {{-- 8 cokelat --}}
                                <path d="M14 94.5H190" stroke="#b45309"/>
                            </g>
                            {{-- Badan konektor RJ45 --}}
                            <rect x="120" y="36" width="96" height="68" rx="9" fill="#e2e8f0" fill-opacity=".14" stroke="#e2e8f0" stroke-opacity=".65" stroke-width="1.6"/>
                            <rect x="156" y="26" width="38" height="10" rx="3" fill="#e2e8f0" fill-opacity=".14" stroke="#e2e8f0" stroke-opacity=".65" stroke-width="1.4"/>
                            {{-- Pin emas --}}
                            <g fill="#fbbf24">
                                <rect x="196" y="43" width="14" height="5" rx="1"/>
                                <rect x="196" y="50" width="14" height="5" rx="1"/>
                                <rect x="196" y="57" width="14" height="5" rx="1"/>
                                <rect x="196" y="64" width="14" height="5" rx="1"/>
                                <rect x="196" y="71" width="14" height="5" rx="1"/>
                                <rect x="196" y="78" width="14" height="5" rx="1"/>
                                <rect x="196" y="85" width="14" height="5" rx="1"/>
                                <rect x="196" y="92" width="14" height="5" rx="1"/>
                            </g>
                        </svg>

                    @else
                        <svg viewBox="0 0 240 140" fill="none" class="w-full h-full p-1.5" aria-hidden="true">
                            {{-- PCB --}}
                            <rect x="30" y="12" width="180" height="116" rx="9" fill="#0f4f4a" stroke="#2dd4bf" stroke-width="1.6"/>
                            <path d="M40 112 H70 L78 104 H120 M150 30 H196 M52 90 H98" stroke="#2dd4bf" stroke-opacity=".28" stroke-width="1.4" stroke-linecap="round"/>
                            {{-- Soket + CPU --}}
                            <rect x="50" y="30" width="48" height="48" rx="5" fill="#0b3a37" stroke="#5eead4" stroke-width="1.6"/>
                            <g class="sim-cpu">
                                <rect x="57" y="37" width="34" height="34" rx="4" fill="#99f6e4"/>
                                <rect x="64" y="44" width="20" height="20" rx="2.5" fill="#0f766e" opacity=".55"/>
                                <circle cx="60.5" cy="40.5" r="1.4" fill="#0f766e"/>
                            </g>
                            {{-- Slot RAM --}}
                            <rect x="116" y="22" width="9" height="58" rx="2" fill="#0b3a37" stroke="#5eead4" stroke-width="1.3"/>
                            <rect x="130" y="22" width="9" height="58" rx="2" fill="#0b3a37" stroke="#5eead4" stroke-width="1.3"/>
                            <rect x="117.5" y="24" width="6" height="54" rx="1.5" fill="#5eead4"/>
                            <path d="M118.5 34h4M118.5 44h4M118.5 54h4M118.5 64h4" stroke="#0f766e" stroke-width="1.6" stroke-linecap="round"/>
                            {{-- Kipas --}}
                            <circle cx="178" cy="50" r="19" fill="#0b3a37" stroke="#5eead4" stroke-width="1.4"/>
                            <g class="sim-kipas" fill="#5eead4">
                                <ellipse cx="178" cy="41" rx="4.5" ry="8"/>
                                <ellipse cx="178" cy="41" rx="4.5" ry="8" transform="rotate(90 178 50)"/>
                                <ellipse cx="178" cy="41" rx="4.5" ry="8" transform="rotate(180 178 50)"/>
                                <ellipse cx="178" cy="41" rx="4.5" ry="8" transform="rotate(270 178 50)"/>
                            </g>
                            <circle cx="178" cy="50" r="3.4" fill="#0f4f4a"/>
                            {{-- Slot PCIe --}}
                            <rect x="50" y="92" width="100" height="9" rx="2.5" fill="#0b3a37" stroke="#5eead4" stroke-width="1.3"/>
                            {{-- Konektor daya --}}
                            <rect x="170" y="98" width="28" height="16" rx="3" fill="#f8fafc"/>
                            <path d="M176 102v8M184 102v8M192 102v8" stroke="#94a3b8" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    @endif
                </div>

                {{-- Isi kartu --}}
                <div class="px-3 pt-4 pb-3 flex-1 flex flex-col">
                    <h3 class="sim-display text-xl font-bold text-slate-800 leading-tight">{{ $k['nama'] }}</h3>
                    <p class="text-sm text-slate-500 mt-1.5 leading-relaxed">{{ $k['ket'] }}</p>

                    <ul class="flex flex-wrap gap-1.5 mt-4">
                        @foreach ($k['chip'] as $c)
                            <li class="sim-chip text-xs font-semibold px-2.5 py-1 rounded-full">{{ $c }}</li>
                        @endforeach
                    </ul>

                    <div class="mt-auto pt-5">
                        <span class="flex items-center justify-between rounded-xl bg-[#16305e] text-white pl-4 pr-2 py-2 text-sm font-bold">
                            Mulai praktik
                            <span class="grid place-items-center w-8 h-8 rounded-full bg-white/15 group-hover:bg-[color:var(--a)] transition-colors duration-300">
                                <svg class="w-3.5 h-3.5 translate-x-px" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M7 4.5v15a1 1 0 0 0 1.5.86l12.5-7.5a1 1 0 0 0 0-1.72L8.5 3.64A1 1 0 0 0 7 4.5Z"/></svg>
                            </span>
                        </span>
                    </div>
                </div>
            </a>
        @endforeach
    </div>
</div>
@endsection