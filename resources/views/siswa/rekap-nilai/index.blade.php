@extends('layouts.app')
@section('title', 'Rekap Nilai - Konekta')
@section('page-title', 'Rekap Nilai')

@section('content')

<style>
    /* Animasi gauge & bar (tanpa JS). Dimatikan untuk pengguna yang memilih gerak minimal. */
    @keyframes ring-in { from { stroke-dashoffset: var(--full); } }
    @keyframes bar-in  { from { transform: scaleX(0); } }
    @keyframes naik-in { from { opacity: 0; transform: translateY(14px); } }
    .ring-anim { animation: ring-in 1.2s cubic-bezier(.22,1,.36,1) both; }
    .bar-anim  { animation: bar-in 1s cubic-bezier(.22,1,.36,1) both; transform-origin: left; }
    .naik-anim { animation: naik-in .6s cubic-bezier(.22,1,.36,1) both; }
    @media (prefers-reduced-motion: reduce) {
        .ring-anim, .bar-anim, .naik-anim { animation: none; }
    }
</style>

@php
    $tz = 'Asia/Jakarta';
    $namaDpn = explode(' ', trim(auth()->user()->name))[0];

    // 85 -> 85, 72.5 -> 72.5, null -> –
    $fmt = fn ($n) => $n === null ? '–' : (floor($n) == $n ? (int) $n : round($n, 1));

    // Warna gradasi (teks & bar) + predikat menurut nilai
    $warna = function ($n) {
        if ($n === null) return ['from-slate-300 to-slate-400', 'Belum ada nilai'];
        if ($n >= 85)    return ['from-emerald-500 to-teal-500', 'Sangat baik'];
        if ($n >= 75)    return ['from-sky-500 to-blue-600', 'Baik'];
        if ($n >= 60)    return ['from-amber-400 to-orange-500', 'Cukup'];
        return ['from-rose-500 to-red-500', 'Perlu ditingkatkan'];
    };

    // Warna solid untuk gauge SVG
    $hex = function ($n) {
        if ($n === null) return '#cbd5e1';
        if ($n >= 85)    return '#10b981';
        if ($n >= 75)    return '#0ea5e9';
        if ($n >= 60)    return '#f59e0b';
        return '#f43f5e';
    };

    // Lingkar gauge r=42 => 2*pi*42 = 263.9 ; offset = bagian yang belum terisi
    $penuh = 263.9;
    $offset = fn ($n) => round($penuh * (1 - max(0, min(100, (float) ($n ?? 0))) / 100), 2);
    $persen = fn ($n) => max(0, min(100, (float) ($n ?? 0)));

    // Warna titik tiap mata pelajaran kelas
    $titik = ['from-fuchsia-500 to-pink-500', 'from-sky-500 to-blue-600', 'from-emerald-500 to-teal-500', 'from-amber-400 to-orange-500', 'from-violet-500 to-indigo-600', 'from-rose-500 to-red-500'];

    // Gauge di banner: [label, nilai, keterangan, warna di latar gelap]
    $gauge = [
        ['Formatif',       $statFormatif['rata'],       $statFormatif['dinilai'] . ' dari ' . $statFormatif['total'] . ' asesmen', '#38bdf8'],
        ['Sumatif',        $statSumatif['rata'],        $statSumatif['dinilai'] . ' dari ' . $statSumatif['total'] . ' asesmen',   '#e879f9'],
        ['Latihan TKJ',    $statTkj['latihan']['rata'], $statTkj['latihan']['jumlah'] . ' materi dilatih',                          '#34d399'],
        ['Ujian Semester', $statTkj['ujian']['rata'],   $statTkj['ujian']['jumlah'] . ' dari 3 tingkat',                             '#fbbf24'],
    ];
@endphp

<div class="max-w-6xl mx-auto space-y-6">

    {{-- ================= BANNER ================= --}}
    <section class="relative overflow-hidden rounded-[2rem] bg-gradient-to-br from-[#14275a] via-[#1d3a8a] to-violet-700 p-6 md:p-10 shadow-2xl shadow-indigo-300/40 naik-anim">
        <svg class="absolute inset-0 w-full h-full opacity-[0.07]" aria-hidden="true">
            <defs>
                <pattern id="grid-rekap" width="36" height="36" patternUnits="userSpaceOnUse">
                    <path d="M36 0H0V36" fill="none" stroke="#fff" stroke-width="1"/>
                </pattern>
            </defs>
            <rect width="100%" height="100%" fill="url(#grid-rekap)"/>
        </svg>
        <div class="absolute -top-28 -right-16 w-80 h-80 rounded-full bg-fuchsia-400/25 blur-3xl"></div>
        <div class="absolute -bottom-32 left-1/3 w-80 h-80 rounded-full bg-cyan-300/20 blur-3xl"></div>
        <div class="absolute right-8 top-6 text-7xl md:text-8xl opacity-15 select-none">📊</div>

        <div class="relative">
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-sky-200">Rekap Nilai &middot; {{ $namaDpn }}</p>
            <h2 class="text-3xl md:text-4xl font-black text-white mt-2 leading-tight">Perjalanan nilaimu</h2>
            <p class="text-sm md:text-base text-indigo-100/80 mt-2 max-w-xl">Semua nilai asesmen dari guru dan Jalur Belajar TKJ dalam satu tempat.</p>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-x-4 gap-y-8 mt-8">
                @foreach ($gauge as [$label, $rata, $ket, $warnaGauge])
                    <div class="text-center">
                        <div class="relative w-28 h-28 md:w-32 md:h-32 mx-auto">
                            <svg viewBox="0 0 100 100" class="w-full h-full -rotate-90" aria-hidden="true">
                                <circle cx="50" cy="50" r="42" fill="none" stroke="rgba(255,255,255,.14)" stroke-width="9"/>
                                @if ($rata !== null)
                                    <circle cx="50" cy="50" r="42" fill="none" stroke="{{ $warnaGauge }}" stroke-width="9" stroke-linecap="round"
                                            stroke-dasharray="{{ $penuh }}" stroke-dashoffset="{{ $offset($rata) }}" class="ring-anim" style="--full: {{ $penuh }}"/>
                                @endif
                            </svg>
                            <div class="absolute inset-0 flex items-center justify-center">
                                <span class="text-3xl md:text-4xl font-black text-white"
                                      @if ($rata !== null) data-count="{{ $rata }}" data-dec="{{ floor($rata) == $rata ? 0 : 1 }}" @endif>{{ $fmt($rata) }}</span>
                            </div>
                        </div>
                        <p class="mt-3 text-xs font-extrabold uppercase tracking-widest" style="color: {{ $warnaGauge }}">{{ $label }}</p>
                        <p class="text-xs text-white/60 mt-0.5">{{ $ket }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>


    <div class="bg-white rounded-[22px] border border-slate-100 shadow-sm p-5 md:p-8 space-y-12">

        {{-- ================= ASESMEN MATA PELAJARAN ================= --}}
        <section>
            <h3 class="text-2xl font-black text-slate-800">Asesmen Mata Pelajaran</h3>
            <div class="h-1.5 w-14 rounded-full bg-gradient-to-r from-sky-500 to-fuchsia-500 mt-2 mb-2"></div>
            <p class="text-sm text-slate-500">Nilai asesmen formatif dan sumatif dari guru di kelasmu.</p>

            @forelse ($daftarMapel as $m)
                @php
                    $p = $m['pengampu'];
                    $gradTitik = $titik[$loop->index % count($titik)];
                    [$gradRata] = $warna($m['rata']);
                @endphp

                <div class="mt-7 pt-6 {{ $loop->first ? '' : 'border-t border-slate-100' }}">
                    <div class="flex items-end justify-between gap-4">
                        <div class="min-w-0 flex items-center gap-3">
                            <span class="shrink-0 w-11 h-11 rounded-2xl bg-gradient-to-br {{ $gradTitik }} flex items-center justify-center text-white text-lg font-black shadow-md">{{ mb_strtoupper(mb_substr($p->mapel->nama_mapel, 0, 1)) }}</span>
                            <div class="min-w-0">
                                <a href="{{ route('siswa.mapel.show', [$p, 'tab' => 'formatif']) }}" class="block font-extrabold text-lg text-slate-800 truncate hover:text-indigo-600 transition">{{ $p->mapel->nama_mapel }}</a>
                                <p class="text-xs text-slate-400">Guru: {{ $p->guru->name ?? '-' }} &middot; {{ $m['selesai'] }} dari {{ $m['baris']->count() }} asesmen dikerjakan</p>
                            </div>
                        </div>
                        <div class="shrink-0 text-right leading-none">
                            <p class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Rata-rata</p>
                            <p class="text-4xl font-black mt-1 bg-gradient-to-br {{ $gradRata }} bg-clip-text text-transparent">{{ $fmt($m['rata']) }}</p>
                        </div>
                    </div>

                    <div class="mt-3 divide-y divide-slate-100 sm:ml-14">
                        @foreach ($m['baris'] as $b)
                            @php
                                $k = $b['kuis'];
                                [$gradNilai, $predikat] = $warna($b['nilai']);
                                $formatif = $k->jenis === 'formatif';
                            @endphp
                            <div class="py-3.5">
                                <div class="flex items-center justify-between gap-3">
                                    <div class="min-w-0 flex items-center gap-3">
                                        <span class="shrink-0 text-[11px] font-bold px-3 py-1 rounded-full {{ $formatif ? 'bg-sky-100 text-sky-700' : 'bg-fuchsia-100 text-fuchsia-700' }}">{{ $formatif ? 'Formatif' : 'Sumatif' }}</span>
                                        <p class="font-semibold text-slate-700 truncate">{{ $k->judul }}</p>
                                    </div>

                                    <div class="shrink-0 flex items-center gap-4">
                                        @if ($b['nilai'] !== null)
                                            <div class="text-right leading-none">
                                                <p class="text-2xl font-black bg-gradient-to-br {{ $gradNilai }} bg-clip-text text-transparent">{{ $fmt($b['nilai']) }}</p>
                                                <p class="hidden sm:block text-[10px] font-bold uppercase tracking-wide text-slate-400 mt-0.5">{{ $predikat }}</p>
                                            </div>
                                            <a href="{{ route('siswa.kuis.hasil', $k) }}" class="text-xs font-bold text-indigo-600 hover:underline whitespace-nowrap">Lihat &rarr;</a>
                                        @elseif ($b['selesai'])
                                            <span class="text-[11px] font-bold px-3 py-1 rounded-full bg-amber-100 text-amber-700">Menunggu nilai</span>
                                        @else
                                            <span class="hidden sm:inline text-xs font-semibold text-slate-400">Belum dikerjakan</span>
                                            <a href="{{ route('siswa.kuis.mulai', $k) }}" class="text-xs font-bold text-white px-4 py-2 rounded-full bg-gradient-to-br from-[#1a3266] to-[#315da8] hover:-translate-y-0.5 transition whitespace-nowrap">Kerjakan &rarr;</a>
                                        @endif
                                    </div>
                                </div>

                                @if ($b['nilai'] !== null)
                                    <div class="mt-2.5 h-2 rounded-full bg-slate-100 overflow-hidden">
                                        <div class="bar-anim h-full rounded-full bg-gradient-to-r {{ $gradNilai }}" style="width: {{ $persen($b['nilai']) }}%"></div>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="mt-6 text-center py-10 rounded-2xl bg-slate-50">
                    <p class="text-4xl">📝</p>
                    <p class="font-bold text-slate-700 mt-2">Belum ada asesmen</p>
                    <p class="text-sm text-slate-500 mt-1">
                        @if (auth()->user()->kelas_id)
                            Guru belum membuat asesmen formatif atau sumatif di kelasmu.
                        @else
                            Kamu belum bergabung ke kelas. <a href="{{ route('siswa.kelas.gabung') }}" class="font-semibold text-indigo-600 hover:underline">Gabung kelas</a> untuk melihat nilaimu.
                        @endif
                    </p>
                </div>
            @endforelse

            @if ($daftarMapel->isNotEmpty())
                <div class="flex flex-wrap gap-x-5 gap-y-1.5 mt-7 text-[11px] font-semibold text-slate-500">
                    <span class="inline-flex items-center gap-1.5"><i class="w-2.5 h-2.5 rounded-full bg-emerald-500"></i>85 – 100 Sangat baik</span>
                    <span class="inline-flex items-center gap-1.5"><i class="w-2.5 h-2.5 rounded-full bg-sky-500"></i>75 – 84 Baik</span>
                    <span class="inline-flex items-center gap-1.5"><i class="w-2.5 h-2.5 rounded-full bg-amber-500"></i>60 – 74 Cukup</span>
                    <span class="inline-flex items-center gap-1.5"><i class="w-2.5 h-2.5 rounded-full bg-rose-500"></i>di bawah 60</span>
                </div>
            @endif
        </section>


        {{-- ================= JALUR BELAJAR TKJ ================= --}}
        <section>
            <h3 class="text-2xl font-black text-slate-800">Jalur Belajar TKJ</h3>
            <div class="h-1.5 w-14 rounded-full bg-gradient-to-r from-emerald-500 to-amber-400 mt-2 mb-2"></div>
            <p class="text-sm text-slate-500">Nilai terbaik dari semua percobaanmu. Lulus jika nilai {{ $nilaiLulus }} ke atas. Nilai ini terpisah dari nilai kelas.</p>

            {{-- Ujian semester: jalur X -> XI -> XII --}}
            <p class="text-xs font-extrabold uppercase tracking-widest text-amber-600 mt-8">Ujian Semester</p>

            <div class="relative mt-5">
                <div class="hidden md:block absolute top-6 left-[16.6%] right-[16.6%] h-1 rounded-full bg-gradient-to-r from-sky-300 via-violet-300 to-fuchsia-300"></div>

                <div class="relative grid grid-cols-1 md:grid-cols-3 gap-10 md:gap-4">
                    @foreach ($ujian as $u)
                        @php
                            $t = $u['terbaik'];
                            $gradTingkat = ['from-sky-500 to-blue-600', 'from-violet-500 to-indigo-600', 'from-fuchsia-500 to-pink-500'][$loop->index];
                        @endphp
                        <div class="flex flex-col items-center text-center">
                            <div class="w-12 h-12 rounded-full bg-gradient-to-br {{ $gradTingkat }} text-white font-black flex items-center justify-center shadow-lg ring-4 ring-white">{{ $u['label'] }}</div>
                            <p class="mt-2 text-sm font-extrabold text-slate-700">Kelas {{ $u['label'] }}</p>

                            <div class="relative w-28 h-28 mt-3">
                                <svg viewBox="0 0 100 100" class="w-full h-full -rotate-90" aria-hidden="true">
                                    <circle cx="50" cy="50" r="42" fill="none" stroke="#f1f5f9" stroke-width="9"/>
                                    @if ($t)
                                        <circle cx="50" cy="50" r="42" fill="none" stroke="{{ $hex($t->skor) }}" stroke-width="9" stroke-linecap="round"
                                                stroke-dasharray="{{ $penuh }}" stroke-dashoffset="{{ $offset($t->skor) }}" class="ring-anim" style="--full: {{ $penuh }}"/>
                                    @endif
                                </svg>
                                <div class="absolute inset-0 flex flex-col items-center justify-center leading-none">
                                    @if ($t)
                                        <span class="text-3xl font-black text-slate-800">{{ $fmt($t->skor) }}</span>
                                        <span class="text-[9px] font-extrabold uppercase tracking-wide text-slate-400 mt-1">Terbaik</span>
                                    @else
                                        <span class="text-3xl font-black text-slate-300">–</span>
                                    @endif
                                </div>
                            </div>

                            <div class="mt-3">
                                @if ($t)
                                    <span class="text-[11px] font-bold px-3 py-1 rounded-full {{ $u['lulus'] ? 'bg-emerald-500 text-white' : 'bg-rose-500 text-white' }}">{{ $u['lulus'] ? 'Lulus' : 'Belum lulus' }}</span>
                                @else
                                    <span class="text-[11px] font-bold px-3 py-1 rounded-full bg-slate-100 text-slate-500">Belum diujikan</span>
                                @endif
                            </div>

                            @if ($t)
                                <p class="text-[11px] text-slate-400 mt-2">{{ $u['percobaan'] }}x percobaan &middot; terakhir {{ $u['terakhir']->created_at->copy()->setTimezone($tz)->locale('id')->translatedFormat('d M Y') }}</p>
                                <a href="{{ route('siswa.tkj.ujian.hasil', $t) }}" class="mt-2 text-xs font-bold text-indigo-600 hover:underline">Lihat hasil &rarr;</a>
                            @else
                                <a href="{{ route('siswa.tkj.ujian', $u['tingkat']) }}" class="mt-3 text-xs font-bold text-white px-5 py-2 rounded-full bg-gradient-to-br from-amber-400 to-orange-500 shadow-md shadow-orange-200 hover:-translate-y-0.5 transition">Mulai ujian &rarr;</a>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Latihan per mata pelajaran TKJ --}}
            <p class="text-xs font-extrabold uppercase tracking-widest text-emerald-600 mt-12">Latihan per Materi</p>

            @forelse ($jalurMapel as $g)
                @php
                    $mp = $g['mapel'];
                    $tema = $mp->tema();
                    $jmlMateri = $totalMateri[$mp->id] ?? $g['items']->count();
                @endphp

                <div class="mt-5">
                    <div class="rounded-2xl px-4 md:px-5 py-4 flex items-center justify-between gap-4 text-white shadow-lg"
                         style="background: linear-gradient(135deg, {{ $tema['utama'] }}, {{ $tema['gelap'] }})">
                        <div class="min-w-0 flex items-center gap-3">
                            <span class="shrink-0 w-11 h-11 rounded-xl bg-white/20 flex items-center justify-center text-2xl">{{ $tema['ikon'] }}</span>
                            <div class="min-w-0">
                                <p class="font-extrabold text-lg truncate">{{ $mp->nama }}</p>
                                <p class="text-xs text-white/75">Kelas {{ $mp->labelTingkat() }} &middot; {{ $g['items']->count() }} dari {{ $jmlMateri }} materi dilatih &middot; {{ $g['lulus'] }} lulus</p>
                            </div>
                        </div>
                        <div class="shrink-0 text-right leading-none">
                            <p class="text-[10px] font-extrabold uppercase tracking-wider text-white/70">Rata-rata</p>
                            <p class="text-3xl font-black mt-1">{{ $fmt($g['rata']) }}</p>
                        </div>
                    </div>

                    <div class="divide-y divide-slate-100 px-1 md:px-3">
                        @foreach ($g['items'] as $i)
                            @php [$gradL] = $warna($i['terbaik']->skor); @endphp
                            <div class="py-3.5">
                                <div class="flex items-center justify-between gap-3">
                                    <div class="min-w-0 flex items-center gap-3">
                                        <span class="shrink-0 text-[11px] font-bold px-3 py-1 rounded-full {{ $i['lulus'] ? 'bg-emerald-500 text-white' : 'bg-rose-100 text-rose-700' }}">{{ $i['lulus'] ? 'Lulus' : 'Belum lulus' }}</span>
                                        <div class="min-w-0">
                                            <p class="font-semibold text-slate-700 truncate">{{ $i['materi']->judul }}</p>
                                            <p class="text-[11px] text-slate-400">{{ $i['percobaan'] }}x percobaan &middot; {{ $i['terbaik']->benar }}/{{ $i['terbaik']->total }} benar</p>
                                        </div>
                                    </div>
                                    <div class="shrink-0 flex items-center gap-4">
                                        <p class="text-2xl font-black bg-gradient-to-br {{ $gradL }} bg-clip-text text-transparent">{{ $fmt($i['terbaik']->skor) }}</p>
                                        <a href="{{ route('siswa.tkj.latihan.hasil', $i['terbaik']) }}" class="text-xs font-bold text-indigo-600 hover:underline whitespace-nowrap">Lihat &rarr;</a>
                                    </div>
                                </div>
                                <div class="mt-2.5 h-2 rounded-full bg-slate-100 overflow-hidden">
                                    <div class="bar-anim h-full rounded-full" style="width: {{ $persen($i['terbaik']->skor) }}%; background: linear-gradient(90deg, {{ $tema['aksen'] }}, {{ $tema['utama'] }})"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="mt-4 text-center py-10 rounded-2xl bg-slate-50">
                    <p class="text-4xl">🧭</p>
                    <p class="font-bold text-slate-700 mt-2">Belum ada latihan TKJ</p>
                    <p class="text-sm text-slate-500 mt-1">Selesaikan latihan di akhir materi untuk melihat nilainya di sini.</p>
                    <a href="{{ route('siswa.tkj.index') }}" class="inline-block mt-3 text-sm font-bold text-indigo-600 hover:underline">Buka Jalur Belajar TKJ &rarr;</a>
                </div>
            @endforelse
        </section>

    </div>
</div>

<script>
    // Angka di banner naik dari 0 (nilai asli sudah tertulis, jadi tetap benar tanpa JS)
    document.addEventListener('DOMContentLoaded', function () {
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

        document.querySelectorAll('[data-count]').forEach(function (el) {
            var tujuan = parseFloat(el.dataset.count);
            if (isNaN(tujuan)) return;
            var desimal = parseInt(el.dataset.dec || '0', 10);
            var mulai = performance.now(), durasi = 1100;

            function langkah(now) {
                var p = Math.min(1, (now - mulai) / durasi);
                var e = 1 - Math.pow(1 - p, 3);
                el.textContent = (tujuan * e).toFixed(desimal);
                if (p < 1) requestAnimationFrame(langkah);
                else el.textContent = tujuan.toFixed(desimal);
            }
            requestAnimationFrame(langkah);
        });
    });
</script>

@endsection