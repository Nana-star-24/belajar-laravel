@extends('layouts.app')
@section('title', 'Arena Game - Konekta')
@section('page-title', 'Arena Game')

@section('content')
@php
    $jumlahGame = count($game);
    $totalMain = collect($rekap)->sum('main');
    $dimenangkan = collect($rekap)->filter(fn ($r) => $r['lulus'] > 0)->count();
    $cincin = max(4, min(100, (int) $level['persen'])) * 3.6;
@endphp

<div class="w-full max-w-none px-1 md:px-4 xl:px-8 space-y-6">

    {{-- ============ HERO ============ --}}
    <div class="relative overflow-hidden rounded-[2rem] bg-gradient-to-br from-violet-600 via-indigo-700 to-blue-800 text-white p-6 sm:p-9 shadow-xl shadow-indigo-900/20 animate-fade-up">
        <div class="absolute -right-16 -top-20 w-72 h-72 rounded-full bg-white/10"></div>
        <div class="absolute right-40 -bottom-24 w-56 h-56 rounded-full bg-fuchsia-400/20"></div>
        <div class="absolute inset-0 opacity-[.10]" style="background-image: radial-gradient(circle, #fff 1px, transparent 1px); background-size: 18px 18px;"></div>
        <span class="absolute right-[44%] top-6 text-3xl opacity-30 hidden lg:block" style="animation: floatY 5s ease-in-out infinite" aria-hidden="true">🔌</span>
        <span class="absolute right-[36%] bottom-8 text-2xl opacity-25 hidden lg:block" style="animation: floatY 6s ease-in-out infinite .8s" aria-hidden="true">🌐</span>

        <div class="relative grid lg:grid-cols-[1fr_auto] gap-7 lg:gap-10 items-center">
            <div>
                <span class="inline-flex items-center gap-2 rounded-full bg-white/15 border border-white/15 px-3 py-1 text-xs font-bold tracking-wider text-indigo-100">
                    🎮 BELAJAR SAMBIL BERMAIN
                </span>
                <h1 class="text-3xl sm:text-4xl font-extrabold mt-3 leading-tight">Arena Game TKJ</h1>
                <p class="text-indigo-100/90 text-[15px] mt-2 max-w-xl">
                    Latih hafalan port &amp; protokol dan istilah-istilah TKJ lewat permainan. Menang untuk mengumpulkan XP dan lencana. Ini belajar mandiri dan tidak masuk nilai kelas.
                </p>

                <div class="flex flex-wrap gap-2.5 mt-5">
                    <span class="inline-flex items-center gap-2 rounded-2xl bg-white/12 border border-white/15 px-3.5 py-2 text-sm">
                        <span class="text-lg">🕹️</span>
                        <span><b class="font-extrabold">{{ $totalMain }}</b> <span class="text-indigo-100/80">kali bermain</span></span>
                    </span>
                    <span class="inline-flex items-center gap-2 rounded-2xl bg-white/12 border border-white/15 px-3.5 py-2 text-sm">
                        <span class="text-lg">🏆</span>
                        <span><b class="font-extrabold">{{ $dimenangkan }}</b><span class="text-indigo-100/80"> dari {{ $jumlahGame }} game dimenangkan</span></span>
                    </span>
                </div>
            </div>

            {{-- level --}}
            <div class="rounded-3xl bg-white/12 backdrop-blur-sm border border-white/20 p-5 w-full lg:w-80">
                <div class="flex items-center gap-4">
                    <div class="relative w-[4.5rem] h-[4.5rem] shrink-0 rounded-full p-[6px]" style="background: conic-gradient(#fde047 {{ $cincin }}deg, rgba(255,255,255,.2) 0deg);">
                        <div class="w-full h-full rounded-full bg-indigo-800 flex flex-col items-center justify-center leading-none">
                            <span class="text-[9px] font-bold tracking-wider text-indigo-200">LEVEL</span>
                            <span class="text-2xl font-extrabold mt-0.5">{{ $level['level'] }}</span>
                        </div>
                    </div>
                    <div class="min-w-0">
                        <p class="font-bold text-lg leading-tight truncate">{{ $level['nama'] }}</p>
                        <p class="text-sm text-indigo-100/80 mt-0.5">{{ number_format($level['xp'], 0, ',', '.') }} XP</p>
                    </div>
                </div>

                <div class="h-2.5 rounded-full bg-white/20 mt-4 overflow-hidden">
                    <div class="h-full rounded-full bg-gradient-to-r from-amber-300 to-yellow-200" style="width: {{ (int) $level['persen'] }}%"></div>
                </div>
                <p class="text-xs text-indigo-100/80 mt-2">
                    @if ($level['namaBerikut'])
                        {{ number_format($level['sisa'], 0, ',', '.') }} XP lagi menuju <span class="font-semibold text-white">{{ $level['namaBerikut'] }}</span>
                    @else
                        Level tertinggi, kamu sudah sampai di puncak! 🎉
                    @endif
                </p>
            </div>
        </div>
    </div>

    {{-- ============ DAFTAR GAME ============ --}}
    <div class="flex items-end justify-between px-1 animate-fade-up stagger-1">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Pilih Permainan</h2>
            <p class="text-sm text-slate-400 mt-0.5">{{ $jumlahGame }} game siap dimainkan</p>
        </div>
    </div>

    <div class="grid md:grid-cols-2 gap-6">
        @foreach ($game as $kode => $g)
            @php
                $r = $rekap[$kode];
                $unggulan = ! empty($g['unggulan']);
                $banyakLevel = $g['level'] > 1;
                $levelSelesai = min($r['lulus'], $g['level']);
                $semuaSelesai = $levelSelesai >= $g['level'];
                $pernahMain = $r['main'] > 0;
                $terbaik = (int) $r['terbaik'];
                $persenLevel = $g['level'] > 0 ? (int) round($levelSelesai / $g['level'] * 100) : 0;
                $warna = $loop->odd ? 'from-blue-600 via-blue-700 to-indigo-800' : 'from-sky-500 via-blue-600 to-blue-800';
            @endphp

            <article class="group relative flex flex-col rounded-2xl bg-white border border-slate-200 shadow-sm overflow-hidden animate-fade-up stagger-{{ min($loop->iteration + 1, 4) }}
                            hover:-translate-y-1 hover:shadow-lg hover:border-blue-200 transition-all duration-300 focus-within:ring-4 focus-within:ring-blue-200">

                {{-- banner polos --}}
                <div class="relative h-24 bg-gradient-to-br {{ $warna }}">
                    <span class="absolute left-5 top-4 rounded-full bg-black/25 px-3 py-1 text-[11px] font-bold text-white">
                        @if (! $pernahMain)
                            Belum pernah main
                        @elseif ($semuaSelesai)
                            {{ $banyakLevel ? 'Semua level selesai' : 'Sudah dimenangkan' }}
                        @else
                            {{ $banyakLevel ? 'Sedang berlatih' : 'Belum menang' }}
                        @endif
                    </span>

                    @if ($unggulan)
                        <span class="absolute right-5 top-4 rounded-full bg-yellow-300 text-blue-900 text-[11px] font-extrabold px-3 py-1">BARU</span>
                    @endif
                </div>

                <div class="relative flex-1 flex flex-col px-6 pb-6 pt-11">
                    <span class="absolute -top-8 left-6 flex items-center justify-center w-16 h-16 rounded-2xl bg-white shadow-md ring-4 ring-white text-4xl leading-none" aria-hidden="true">{{ $g['ikon'] }}</span>

                    <h3 class="text-lg font-extrabold text-slate-800 leading-tight">{{ $g['nama'] }}</h3>
                    <p class="text-sm text-slate-500 mt-1">{{ $g['deskripsi'] }}</p>

                    {{-- cara main: tombol -> popup --}}
                    @php
                        // Pecah penjelasan jadi kalimat-kalimat pendek supaya mudah dibaca di popup
                        $langkah = preg_split('/(?<=[.!?])\s+(?=\p{Lu})/u', trim($g['cara']), -1, PREG_SPLIT_NO_EMPTY) ?: [$g['cara']];
                    @endphp

                    <button type="button" onclick="this.nextElementSibling.showModal()"
                            class="relative z-10 mt-4 self-start inline-flex items-center gap-2 rounded-full border px-3.5 py-1.5 text-sm font-semibold transition
                                   focus:outline-none focus-visible:ring-4 focus-visible:ring-blue-200
                                   {{ $pernahMain
                                        ? 'border-slate-200 bg-slate-50 text-slate-700 hover:border-blue-300 hover:bg-blue-50 hover:text-blue-700'
                                        : 'border-blue-200 bg-blue-50 text-blue-700 hover:bg-blue-100' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9.5 9.25a2.5 2.5 0 1 1 3.9 2.07c-.8.55-1.4 1.1-1.4 2.18M12 17h.01M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                        Cara main
                    </button>

                    <dialog class="dlg-cara m-auto w-[min(92vw,30rem)] max-h-[85vh] overflow-hidden rounded-2xl border-0 bg-white p-0 text-slate-700 shadow-2xl backdrop:bg-slate-900/50 backdrop:backdrop-blur-sm"
                            aria-labelledby="cara-{{ $kode }}"
                            onclick="if (event.target === this) this.close()">
                        <div class="flex items-center gap-4 bg-gradient-to-br {{ $warna }} px-6 py-5 text-white">
                            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-white text-3xl leading-none" aria-hidden="true">{{ $g['ikon'] }}</span>
                            <div class="min-w-0">
                                <p class="text-xs font-semibold text-white/80">Cara main</p>
                                <h4 id="cara-{{ $kode }}" class="text-lg font-extrabold leading-tight">{{ $g['nama'] }}</h4>
                            </div>
                            <button type="button" onclick="this.closest('dialog').close()" aria-label="Tutup"
                                    class="ml-auto flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-white/15 transition hover:bg-white/25 focus:outline-none focus-visible:ring-4 focus-visible:ring-white/40">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>

                        <div class="max-h-[60vh] overflow-y-auto px-6 pt-5 pb-6">
                            @if (count($langkah) > 1)
                                <ul class="space-y-3">
                                    @foreach ($langkah as $kalimat)
                                        <li class="flex gap-3 text-sm leading-relaxed">
                                            <span class="mt-[7px] h-2 w-2 shrink-0 rounded-full bg-gradient-to-br {{ $warna }}" aria-hidden="true"></span>
                                            <span>{{ $kalimat }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <p class="text-sm leading-relaxed">{{ $langkah[0] }}</p>
                            @endif

                            <button type="button" autofocus onclick="this.closest('dialog').close()"
                                    class="mt-6 w-full rounded-xl bg-gradient-to-r {{ $warna }} px-5 py-3 font-bold text-white transition hover:brightness-110 focus:outline-none focus-visible:ring-4 focus-visible:ring-blue-300">
                                Mengerti
                            </button>
                        </div>
                    </dialog>

                    {{-- statistik: satu baris, tanpa kotak warna-warni --}}
                    <div class="grid grid-cols-3 divide-x divide-slate-100 mt-5 py-3 border-y border-slate-100 text-center">
                        <div>
                            <p class="text-xl font-extrabold text-slate-800 leading-none">{{ $pernahMain ? $terbaik : '–' }}</p>
                            <p class="text-[11px] text-slate-400 mt-1">Skor terbaik</p>
                        </div>
                        <div>
                            <p class="text-xl font-extrabold text-slate-800 leading-none">
                                @if ($banyakLevel)
                                    {{ $levelSelesai }}<span class="text-xs font-bold text-slate-400">/{{ $g['level'] }}</span>
                                @else
                                    {{ $semuaSelesai && $pernahMain ? '✓' : '–' }}
                                @endif
                            </p>
                            <p class="text-[11px] text-slate-400 mt-1">{{ $banyakLevel ? 'Level selesai' : 'Status' }}</p>
                        </div>
                        <div>
                            <p class="text-xl font-extrabold text-blue-700 leading-none">+{{ $g['xp'] }}<span class="text-xs font-bold text-blue-400"> XP</span></p>
                            <p class="text-[11px] text-slate-400 mt-1">{{ $banyakLevel ? 'per level' : 'sekali menang' }}</p>
                        </div>
                    </div>

                    @if ($banyakLevel)
                        <div class="h-1.5 rounded-full bg-slate-100 mt-3 overflow-hidden">
                            <div class="h-full rounded-full bg-gradient-to-r {{ $warna }}" style="width: {{ $persenLevel }}%"></div>
                        </div>
                    @endif

                    {{-- tombol (seluruh kartu ikut bisa diklik) --}}
                    <div class="mt-auto pt-5">
                        <a href="{{ route('siswa.arena.main', $kode) }}"
                           class="flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r {{ $warna }} text-white px-5 py-3 font-bold
                                  hover:brightness-110 transition focus:outline-none focus-visible:ring-4 focus-visible:ring-blue-300
                                  after:absolute after:inset-0 after:content-['']">
                            {{ $pernahMain ? 'Main Lagi' : 'Mulai Main' }}
                            <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.8"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                        </a>
                    </div>
                </div>
            </article>
        @endforeach
    </div>

    {{-- ============ CATATAN ============ --}}
    <div class="flex items-start gap-3 rounded-2xl bg-amber-50 border border-amber-100 px-5 py-4 text-sm text-amber-800 animate-fade-up stagger-4">
        <span class="text-xl leading-none">⭐</span>
        <p>XP tiap level hanya diberikan <b>sekali</b>, tapi kamu boleh main sebanyak yang kamu mau untuk berlatih. Skor sempurna memberi bonus XP tambahan.</p>
    </div>
</div>
<style>
    dialog.dlg-cara[open] { animation: popIn .2s cubic-bezier(.22,1,.36,1); }
    @media (prefers-reduced-motion: reduce) { dialog.dlg-cara[open] { animation: none; } }
</style>
@endsection
