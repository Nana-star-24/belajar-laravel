@extends('layouts.app')

@section('title', 'Latihan: ' . $materi->judul . ' - Jalur Belajar TKJ')
@section('page-title', 'Jalur Belajar TKJ')

@php
    $total = $soal->count();
    $tema = $materi->mapel->tema();
    $ico = fn (string $d, string $c = 'h-4 w-4') =>
        '<svg class="' . $c . '" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="' . $d . '"/></svg>';
    $kiri = 'M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18';
@endphp

@section('content')
<div class="mx-auto w-full max-w-3xl pb-28" style="{{ $tema['css'] }}">

    <a href="{{ route('siswa.tkj.materi', $materi) }}" class="mb-5 inline-flex items-center gap-2 text-sm font-medium text-slate-500 hover:text-slate-800">
        {!! $ico($kiri) !!} Kembali ke materi
    </a>

    <header class="animate-fade-up mb-6 overflow-hidden rounded-[24px] px-6 py-7 text-white shadow-lg shadow-slate-900/10 md:px-8"
            style="background: radial-gradient(60% 90% at 90% -10%, rgba(255,255,255,.22), transparent 60%), linear-gradient(120deg, var(--m-dark) 0%, var(--m-primary) 100%);">
        <p class="text-sm text-white/80">{{ $tema['ikon'] }} {{ $materi->mapel->nama }}</p>
        <h1 class="mt-1 text-2xl font-extrabold leading-tight tracking-tight md:text-3xl">Latihan: {{ $materi->judul }}</h1>

        <ul class="mt-5 flex flex-wrap gap-2 text-xs font-semibold">
            <li class="rounded-full bg-white/15 px-3 py-1.5 ring-1 ring-white/20">{{ $total }} soal pilihan ganda</li>
            <li class="rounded-full bg-white/15 px-3 py-1.5 ring-1 ring-white/20">Lulus dengan nilai {{ \App\Services\TkjGame::NILAI_LULUS }} ke atas</li>
            <li class="rounded-full bg-emerald-400/20 px-3 py-1.5 text-emerald-100 ring-1 ring-emerald-300/40">+{{ \App\Services\TkjGame::XP_LULUS }} XP saat pertama kali lulus</li>
        </ul>
    </header>

    <p class="mb-6 rounded-xl bg-slate-100 px-4 py-3 text-sm leading-6 text-slate-600">
        Latihan ini untuk belajar mandiri dan tidak masuk nilai kelas dari guru. Kamu boleh mengulang sebanyak yang kamu mau.
    </p>

    <form method="POST" action="{{ route('siswa.tkj.latihan.kirim', $materi) }}" id="form-latihan" class="space-y-5">
        @csrf

        @include('siswa.tkj._soal', ['soal' => $soal])

        {{-- Bilah kumpul --}}
        <div class="sticky bottom-4 z-20 flex items-center justify-between gap-4 rounded-2xl border border-slate-200 bg-white/95 px-5 py-3.5 shadow-xl shadow-slate-900/10 backdrop-blur">
            <p class="text-sm text-slate-600">Terjawab <span id="jml-jawab" class="font-bold text-slate-900">0</span> dari {{ $total }}</p>
            <button type="submit" class="rounded-xl bg-gradient-to-br from-[var(--m-dark)] to-[var(--m-primary)] px-6 py-2.5 text-sm font-bold text-white shadow-md transition hover:brightness-110 active:scale-[.98]">
                Kumpulkan jawaban
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
(function () {
    var form = document.getElementById('form-latihan');
    var tampil = document.getElementById('jml-jawab');
    if (!form || !tampil) return;
    function hitung() {
        tampil.textContent = form.querySelectorAll('input[type=radio]:checked').length;
    }
    form.addEventListener('change', hitung);
    hitung();
})();
</script>
@endpush