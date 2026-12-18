@extends('layouts.app')

@section('title', 'Hasil Latihan - Jalur Belajar TKJ')
@section('page-title', 'Jalur Belajar TKJ')

@php
    $huruf = ['A', 'B', 'C', 'D', 'E'];
    $lulus = $latihan->lulus;
    $tema = $materi->mapel->tema();
    $keliling = 276.46; // 2 * pi * 44
    $ico = fn (string $d, string $c = 'h-4 w-4') =>
        '<svg class="' . $c . '" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="' . $d . '"/></svg>';
    $kiri = 'M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18';
    $kanan = 'M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3';
    $cek = 'M4.5 12.75l6 6 9-13.5';
    $silang = 'M6 18L18 6M6 6l12 12';
    $ulang = 'M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99';
@endphp

@section('content')
<div class="mx-auto w-full max-w-3xl pb-12" style="{{ $tema['css'] }}">

    <a href="{{ route('siswa.tkj.materi', $materi) }}" class="mb-5 inline-flex items-center gap-2 text-sm font-medium text-slate-500 hover:text-slate-800">
        {!! $ico($kiri) !!} Kembali ke materi
    </a>

    {{-- Ringkasan hasil --}}
    <section class="animate-fade-up mb-6 rounded-[24px] border border-slate-200/80 bg-white p-6 shadow-sm md:p-8" aria-label="Hasil latihan">
        <div class="flex flex-col items-center gap-6 text-center sm:flex-row sm:text-left">

            <div class="relative h-28 w-28 shrink-0" role="img" aria-label="Skor {{ $latihan->skor }} dari 100">
                <svg class="h-28 w-28 -rotate-90" viewBox="0 0 100 100" aria-hidden="true">
                    <circle cx="50" cy="50" r="44" fill="none" stroke="#e2e8f0" stroke-width="9"/>
                    <circle cx="50" cy="50" r="44" fill="none" stroke="{{ $lulus ? '#10b981' : '#f59e0b' }}" stroke-width="9" stroke-linecap="round"
                            stroke-dasharray="{{ round($latihan->skor / 100 * $keliling, 2) }} {{ $keliling }}"/>
                </svg>
                <span class="absolute inset-0 flex flex-col items-center justify-center">
                    <span class="text-3xl font-extrabold leading-none text-slate-800">{{ $latihan->skor }}</span>
                    <span class="mt-1 text-[11px] text-slate-400">dari 100</span>
                </span>
            </div>

            <div class="min-w-0 flex-1">
                <p class="text-sm text-slate-500">{{ $materi->judul }}</p>
                <h1 class="mt-1 text-2xl font-extrabold tracking-tight {{ $lulus ? 'text-emerald-700' : 'text-amber-700' }}">
                    {{ $latihan->skor === 100 ? 'Sempurna!' : ($lulus ? 'Kamu lulus!' : 'Belum lulus, coba lagi ya') }}
                </h1>
                <p class="mt-1.5 text-slate-600">
                    {{ $latihan->benar }} dari {{ $latihan->total }} soal benar.
                    @unless ($lulus) Nilai minimal untuk lulus adalah {{ \App\Services\TkjGame::NILAI_LULUS }}. @endunless
                </p>

                <div class="mt-4 flex flex-wrap justify-center gap-2 text-xs font-semibold sm:justify-start">
                    @if ($latihan->xp_didapat > 0)
                        <span class="rounded-full bg-emerald-50 px-3 py-1.5 text-emerald-700 ring-1 ring-emerald-200">+{{ $latihan->xp_didapat }} XP</span>
                    @else
                        <span class="rounded-full bg-slate-100 px-3 py-1.5 text-slate-500">Tidak ada XP baru: XP hanya untuk pencapaian pertama</span>
                    @endif
                </div>
            </div>
        </div>

        {{-- Naik level / lencana baru --}}
        @if ($naikLevel || count($lencanaBaru))
            <div class="mt-6 space-y-2 border-t border-slate-100 pt-5">
                @if ($naikLevel)
                    <p class="rounded-xl bg-indigo-50 px-4 py-3 text-sm font-semibold text-indigo-800">Naik level! Sekarang kamu {{ $naikLevel }}.</p>
                @endif
                @foreach ($lencanaBaru as $nama)
                    <p class="rounded-xl bg-amber-50 px-4 py-3 text-sm font-semibold text-amber-800">Lencana baru: {{ $nama }}</p>
                @endforeach
            </div>
        @endif

        {{-- Level --}}
        <div class="mt-6 border-t border-slate-100 pt-5">
            <div class="mb-1.5 flex items-baseline justify-between text-sm">
                <span class="font-semibold text-slate-800">Level {{ $game['level'] }} &middot; {{ $game['nama'] }}</span>
                <span class="text-slate-500">{{ $game['xp'] }} XP</span>
            </div>
            <div class="h-2 overflow-hidden rounded-full bg-slate-100" role="progressbar" aria-valuenow="{{ $game['persen'] }}" aria-valuemin="0" aria-valuemax="100">
                <div class="h-full rounded-full bg-[var(--m-primary)]" style="width: {{ $game['persen'] }}%"></div>
            </div>
            @if ($game['namaBerikut'])
                <p class="mt-1.5 text-xs text-slate-500">{{ $game['sisa'] }} XP lagi menuju {{ $game['namaBerikut'] }}</p>
            @endif
        </div>
    </section>

    {{-- Aksi --}}
    <div class="mb-8 flex flex-col gap-3 sm:flex-row">
        <a href="{{ route('siswa.tkj.latihan', $materi) }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:border-slate-300 hover:bg-slate-50">
            {!! $ico($ulang) !!} Coba lagi
        </a>
        @if ($berikutnya)
            <a href="{{ route('siswa.tkj.materi', $berikutnya->id) }}"
               class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl bg-gradient-to-br from-[var(--m-dark)] to-[var(--m-primary)] px-5 py-3 text-sm font-bold text-white shadow-md shadow-blue-900/20 transition hover:brightness-110">
                Lanjut: {{ \Illuminate\Support\Str::limit($berikutnya->judul, 40) }} {!! $ico($kanan) !!}
            </a>
        @else
            <a href="{{ route('siswa.tkj.index', ['tingkat' => $materi->mapel->tingkat]) }}"
               class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl bg-gradient-to-br from-[var(--m-dark)] to-[var(--m-primary)] px-5 py-3 text-sm font-bold text-white shadow-md shadow-blue-900/20 transition hover:brightness-110">
                Kembali ke Jalur Belajar {!! $ico($kanan) !!}
            </a>
        @endif
    </div>

    {{-- Pembahasan --}}
    <h2 class="mb-4 text-lg font-bold text-slate-800">Pembahasan</h2>

    <div class="space-y-4">
        @foreach ($soal as $s)
            @php
                $pilih = $latihan->jawaban[$s->id] ?? null;
                $benar = $pilih !== null && (int) $pilih === (int) $s->jawaban_benar;
            @endphp

            <article class="rounded-[20px] border bg-white p-5 shadow-sm md:p-6 {{ $benar ? 'border-emerald-200' : 'border-rose-200' }}">

                <div class="mb-4 flex items-start gap-3">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full {{ $benar ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                        {!! $ico($benar ? $cek : $silang, 'h-4 w-4') !!}
                    </span>
                    <div>
                        <p class="text-[16px] font-semibold leading-7 text-slate-800">{{ $loop->iteration }}. {{ $s->pertanyaan }}</p>
                        @if ($pilih === null)
                            <p class="mt-0.5 text-xs font-semibold text-rose-600">Tidak dijawab</p>
                        @endif
                    </div>
                </div>

                <ul class="space-y-2">
                    @foreach ($s->opsi as $i => $teks)
                        @php
                            $kunci = $i === (int) $s->jawaban_benar;
                            $dipilihSalah = $pilih !== null && $i === (int) $pilih && ! $kunci;
                        @endphp
                        <li class="flex items-start gap-3 rounded-xl border px-4 py-2.5 text-[15px] leading-6
                            {{ $kunci ? 'border-emerald-300 bg-emerald-50 text-emerald-900' : ($dipilihSalah ? 'border-rose-300 bg-rose-50 text-rose-900' : 'border-slate-100 text-slate-500') }}">
                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-md text-xs font-bold {{ $kunci ? 'bg-emerald-200 text-emerald-800' : ($dipilihSalah ? 'bg-rose-200 text-rose-800' : 'bg-slate-100 text-slate-400') }}">{{ $huruf[$i] ?? $i + 1 }}</span>
                            <span class="flex-1">{{ $teks }}</span>
                            @if ($kunci)
                                <span class="shrink-0 text-xs font-semibold">Jawaban benar</span>
                            @elseif ($dipilihSalah)
                                <span class="shrink-0 text-xs font-semibold">Jawabanmu</span>
                            @endif
                        </li>
                    @endforeach
                </ul>

                @if ($s->penjelasan)
                    <p class="mt-4 rounded-xl bg-slate-50 px-4 py-3 text-sm leading-6 text-slate-600">
                        <span class="font-semibold text-slate-700">Penjelasan:</span> {{ $s->penjelasan }}
                    </p>
                @endif
            </article>
        @endforeach
    </div>
</div>
@endsection