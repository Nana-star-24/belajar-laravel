@extends('layouts.app')
@section('title', $kuis->judul . ' - Konekta')
@section('page-title', 'Detail Asesmen')

@section('content')
    @php
        // 2.50 -> 2.5, 1.00 -> 1
        $fmt = fn ($n) => rtrim(rtrim(number_format((float) $n, 2, '.', ''), '0'), '.');

        $sumatif = $kuis->jenis === 'sumatif';
        $sudahDikerjakan = $kuis->hasil_kuis_count > 0;

        $kembali = $kuis->pengampu_id
            ? route('guru.kelas.show', [$kuis->pengampu_id, 'tab' => $kuis->jenis])
            : route('guru.kuis.index');

        $labelTipe = [
            'pilihan_ganda' => 'Pilihan Ganda',
            'essay' => 'Essay',
            'benar_salah' => 'Benar / Salah',
        ];
        $warnaTipe = [
            'pilihan_ganda' => 'text-blue-700 bg-blue-50 border-blue-100',
            'essay' => 'text-violet-700 bg-violet-50 border-violet-100',
            'benar_salah' => 'text-teal-700 bg-teal-50 border-teal-100',
        ];
    @endphp

    <div class="w-full max-w-none px-1 md:px-4 xl:px-8 space-y-6">

        {{-- ============ HERO ============ --}}
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#142b5c] via-[#1a3975] to-[#2b5aa4] px-6 py-7 md:px-10 md:py-9 shadow-lg shadow-blue-900/15 animate-fade-up">
            <div class="absolute -right-10 -top-14 w-52 h-52 rounded-full {{ $sumatif ? 'bg-rose-300/20' : 'bg-amber-300/20' }}"></div>
            <div class="absolute right-24 -bottom-16 w-32 h-32 rounded-full bg-white/10"></div>
            <div class="absolute inset-0 opacity-[.08]" style="background-image: radial-gradient(circle, #fff 1px, transparent 1px); background-size: 16px 16px;"></div>

            <div class="relative">
                <a href="{{ $kembali }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-blue-100/80 hover:text-white transition mb-4">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
                    Kembali ke daftar asesmen
                </a>

                <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-5">
                    <div class="min-w-0">
                        <span class="inline-flex items-center gap-1.5 text-sm font-semibold text-white/90 bg-white/15 border border-white/10 px-2.5 py-1 rounded-full mb-3">
                            <span class="w-1.5 h-1.5 rounded-full {{ $sumatif ? 'bg-amber-300' : 'bg-emerald-300' }}"></span>
                            Asesmen {{ ucfirst($kuis->jenis) }}
                        </span>
                        <h2 class="text-2xl md:text-4xl font-bold text-white leading-tight break-words">{{ $kuis->judul }}</h2>
                        <p class="text-base text-blue-100/80 mt-1.5">
                            {{ $kuis->kelas->nama_kelas ?? '-' }}
                            @if ($kuis->pengampu?->mapel)
                                &middot; {{ $kuis->pengampu->mapel->nama_mapel }}
                            @endif
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 shrink-0">
                        <a href="{{ route('guru.kuis.edit', $kuis) }}"
                            class="inline-flex items-center gap-2 bg-white text-[#1a3266] px-5 py-2.5 rounded-xl text-sm font-bold shadow-lg shadow-black/10
                                   hover:-translate-y-0.5 hover:shadow-xl active:scale-95 transition-all duration-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125"/></svg>
                            Edit Asesmen
                        </a>
                        <a href="{{ route('guru.kuis.rekap', $kuis) }}"
                            class="inline-flex items-center gap-2 bg-white/15 text-white border border-white/20 px-5 py-2.5 rounded-xl text-sm font-semibold backdrop-blur-sm
                                   hover:bg-white/25 active:scale-95 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/></svg>
                            Rekap Nilai
                        </a>
                    </div>
                </div>

                {{-- ringkasan --}}
                <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mt-6">
                    <div class="rounded-xl bg-white/10 border border-white/10 backdrop-blur-sm px-4 py-3">
                        <p class="text-2xl md:text-3xl font-extrabold text-white leading-none">{{ $kuis->soal->count() }}</p>
                        <p class="text-xs text-blue-100/80 mt-1.5">Soal</p>
                    </div>
                    <div class="rounded-xl bg-white/10 border border-white/10 backdrop-blur-sm px-4 py-3">
                        <p class="text-2xl md:text-3xl font-extrabold text-white leading-none">{{ $fmt($totalSkor) }}</p>
                        <p class="text-xs text-blue-100/80 mt-1.5">Total Poin</p>
                    </div>
                    <div class="rounded-xl bg-white/10 border border-white/10 backdrop-blur-sm px-4 py-3">
                        <p class="text-2xl md:text-3xl font-extrabold text-white leading-none">{{ $kuis->durasi_menit }}<span class="text-base font-semibold text-blue-100/80"> mnt</span></p>
                        <p class="text-xs text-blue-100/80 mt-1.5">Durasi</p>
                    </div>
                    <div class="rounded-xl bg-white/10 border border-white/10 backdrop-blur-sm px-4 py-3">
                        <p class="text-2xl md:text-3xl font-extrabold text-white leading-none">{{ $kuis->hasil_kuis_count }}</p>
                        <p class="text-xs text-blue-100/80 mt-1.5">Siswa Mengerjakan</p>
                    </div>
                </div>
            </div>
        </div>

        @if ($sudahDikerjakan)
            <div class="flex items-start gap-3 rounded-2xl border border-amber-200 bg-amber-50 px-5 py-4 text-sm text-amber-900 animate-fade-up">
                <svg class="w-5 h-5 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                <p>Soal dikunci karena sudah ada siswa yang mengerjakan. Kamu hanya bisa mengubah judul dan durasi lewat <span class="font-semibold">Edit Asesmen</span>.</p>
            </div>
        @endif

        {{-- ============ DAFTAR SOAL ============ --}}
        <div class="space-y-5">
            @forelse ($kuis->soal as $s)
                @php
                    $skor = $s->pivot->skor;
                    $tipe = $s->tipe_soal;
                @endphp

                <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden animate-fade-up">
                    {{-- header soal --}}
                    <div class="flex flex-wrap items-center justify-between gap-3 px-5 md:px-8 py-4 bg-gradient-to-r from-slate-50 to-white border-b border-slate-100">
                        <div class="flex items-center gap-3">
                            <span class="w-10 h-10 rounded-full bg-gradient-to-br from-[#1a3266] to-[#315da8] text-white text-base font-bold flex items-center justify-center shadow-sm">{{ $loop->iteration }}</span>
                            <p class="font-bold text-slate-800 text-lg">Soal {{ $loop->iteration }}</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-semibold border px-3 py-1.5 rounded-full {{ $warnaTipe[$tipe] ?? 'text-slate-600 bg-slate-50 border-slate-100' }}">
                                {{ $labelTipe[$tipe] ?? ucfirst(str_replace('_', ' ', $tipe)) }}
                            </span>
                            <span class="text-xs font-semibold text-emerald-700 bg-emerald-50 border border-emerald-100 px-3 py-1.5 rounded-full">
                                {{ $fmt($skor) }} poin
                            </span>
                        </div>
                    </div>

                    <div class="p-5 md:p-8">
                        <p class="text-lg text-slate-800 leading-relaxed mb-6">{!! nl2br(e($s->pertanyaan)) !!}</p>

                        {{-- ===== PILIHAN GANDA ===== --}}
                        @if ($tipe === 'pilihan_ganda')
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                @foreach (($s->opsi_jawaban ?? []) as $huruf => $teks)
                                    @php $benar = (string) $huruf === (string) $s->jawaban_benar; @endphp
                                    <div class="flex items-center gap-3 rounded-2xl border p-2.5
                                                {{ $benar ? 'border-emerald-300 bg-emerald-50 ring-4 ring-emerald-100' : 'border-slate-200 bg-white' }}">
                                        <span class="w-11 h-11 shrink-0 rounded-xl flex items-center justify-center font-bold text-base
                                                     {{ $benar ? 'bg-emerald-500 text-white' : 'bg-slate-100 text-slate-500' }}">
                                            @if ($benar)
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                            @else
                                                {{ $huruf }}
                                            @endif
                                        </span>
                                        <p class="min-w-0 flex-1 text-base {{ $benar ? 'text-emerald-900 font-medium' : 'text-slate-700' }} break-words">{{ $teks }}</p>
                                        @if ($benar)
                                            <span class="shrink-0 text-[11px] font-bold text-emerald-700 bg-emerald-100 px-2 py-1 rounded-full mr-1">Jawaban benar</span>
                                        @endif
                                    </div>
                                @endforeach
                            </div>

                        {{-- ===== BENAR / SALAH ===== --}}
                        @elseif ($tipe === 'benar_salah')
                            <div class="grid grid-cols-2 gap-3 max-w-2xl">
                                @foreach (['Benar', 'Salah'] as $nilai)
                                    @php $benar = $nilai === $s->jawaban_benar; @endphp
                                    <div class="flex items-center justify-center gap-2 rounded-2xl border-2 py-4 text-lg font-bold
                                                {{ $benar
                                                    ? ($nilai === 'Benar' ? 'border-emerald-400 bg-emerald-50 text-emerald-600' : 'border-rose-400 bg-rose-50 text-rose-600')
                                                    : 'border-slate-200 bg-white text-slate-400' }}">
                                        {{ $nilai }}
                                        @if ($benar)
                                            <span class="text-[11px] font-bold bg-white/80 px-2 py-0.5 rounded-full">Jawaban benar</span>
                                        @endif
                                    </div>
                                @endforeach
                            </div>

                        {{-- ===== ESSAY ===== --}}
                        @else
                            <p class="text-sm font-semibold text-slate-500 mb-2">Kunci jawaban</p>
                            <div class="rounded-2xl border border-emerald-100 bg-emerald-50/60 px-5 py-4 text-base text-slate-800 leading-relaxed">
                                {!! nl2br(e($s->kunci_jawaban ?: '-')) !!}
                            </div>

                            <p class="text-sm font-semibold text-slate-500 mt-5 mb-2">Kata kunci penilaian</p>
                            @if (! empty($s->kata_kunci))
                                <div class="flex flex-wrap gap-2">
                                    @foreach ($s->kata_kunci as $kk)
                                        <span class="text-sm font-medium text-violet-700 bg-violet-50 border border-violet-100 px-3 py-1 rounded-full">{{ $kk }}</span>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-sm text-slate-400">Tidak diisi. Kata kunci diambil otomatis dari kunci jawaban.</p>
                            @endif
                        @endif

                        @if (! empty($s->pembahasan))
                            <div class="mt-5 rounded-2xl bg-sky-50 border border-sky-100 px-5 py-4">
                                <p class="text-sm font-semibold text-sky-700 mb-1">Pembahasan</p>
                                <p class="text-base text-slate-700 leading-relaxed">{!! nl2br(e($s->pembahasan)) !!}</p>
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="text-center py-14 rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50/50">
                    <p class="font-semibold text-slate-700">Asesmen ini belum punya soal</p>
                    <a href="{{ route('guru.kuis.edit', $kuis) }}" class="inline-block mt-3 text-sm font-semibold text-blue-600 hover:underline">Tambah soal lewat Edit</a>
                </div>
            @endforelse
        </div>
    </div>
@endsection
