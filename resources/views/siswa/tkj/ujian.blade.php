@extends('layouts.app')

@section('title', 'Ujian Semester Kelas ' . \App\Models\TkjMapel::TINGKAT[$tingkat] . ' - Jalur Belajar TKJ')
@section('page-title', 'Jalur Belajar TKJ')

@php
    $total = $soal->count();
    $labelKelas = \App\Models\TkjMapel::TINGKAT[$tingkat];
    [$wUtama, $wGelap, $wLembut, $wAksen] = [
        10 => ['#2563EB', '#1E3A8A', '#EFF6FF', '#BFDBFE'],
        11 => ['#059669', '#064E3B', '#ECFDF5', '#A7F3D0'],
        12 => ['#7C3AED', '#4C1D95', '#F5F3FF', '#DDD6FE'],
    ][$tingkat];
    $ico = fn (string $d, string $c = 'h-4 w-4') =>
        '<svg class="' . $c . '" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="' . $d . '"/></svg>';
    $kiri = 'M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18';
@endphp

@section('content')
<div class="mx-auto w-full max-w-3xl pb-28" style="--m-primary: {{ $wUtama }}; --m-dark: {{ $wGelap }}; --m-soft: {{ $wLembut }}; --m-accent: {{ $wAksen }};">

    <a href="{{ route('siswa.tkj.index', ['tingkat' => $tingkat]) }}" class="mb-5 inline-flex items-center gap-2 text-sm font-medium text-slate-500 hover:text-slate-800">
        {!! $ico($kiri) !!} Kembali ke Jalur Belajar
    </a>

    <header class="animate-fade-up mb-6 overflow-hidden rounded-[24px] px-6 py-8 text-white shadow-lg md:px-8"
            style="background: radial-gradient(50% 80% at 90% 0%, rgba(255,255,255,.25), transparent 60%), radial-gradient(40% 60% at 0% 100%, rgba(251,191,36,.35), transparent 70%), linear-gradient(130deg, var(--m-dark), var(--m-primary) 55%, #DB2777);">
        <p class="text-sm font-semibold text-white/85">🎓 Ujian Semester</p>
        <h1 class="mt-1 text-2xl font-extrabold leading-tight tracking-tight md:text-3xl">Ujian Kelas {{ $labelKelas }}</h1>

        <ul class="mt-5 flex flex-wrap gap-2 text-xs font-semibold">
            <li class="rounded-full bg-white/20 px-3 py-1.5 ring-1 ring-white/30">{{ $total }} soal pilihan ganda</li>
            <li class="rounded-full bg-white/20 px-3 py-1.5 ring-1 ring-white/30">Dari semua materi kelas {{ $labelKelas }}</li>
            <li class="rounded-full bg-white/20 px-3 py-1.5 ring-1 ring-white/30">Lulus dengan nilai {{ \App\Services\TkjGame::NILAI_LULUS }} ke atas</li>
            <li class="rounded-full bg-amber-300/25 px-3 py-1.5 text-amber-100 ring-1 ring-amber-200/40">+{{ \App\Services\TkjGame::XP_UJIAN }} XP saat pertama kali lulus</li>
        </ul>
    </header>

    <p class="mb-6 rounded-xl bg-slate-100 px-4 py-3 text-sm leading-6 text-slate-600">
        Ujian ini untuk belajar mandiri dan tidak masuk nilai kelas dari guru. Soalnya diacak tiap kali kamu mulai, dan setelah selesai kamu bisa melihat materi mana yang masih perlu diulang.
    </p>

    <form method="POST" action="{{ route('siswa.tkj.ujian.kirim', $tingkat) }}" id="form-latihan" class="space-y-5">
        @csrf
        @foreach ($soal as $s)
            <input type="hidden" name="soal_ids[]" value="{{ $s->id }}">
        @endforeach

        @include('siswa.tkj._soal', ['soal' => $soal, 'tampilMateri' => true])

        <div class="sticky bottom-4 z-20 flex items-center justify-between gap-4 rounded-2xl border border-slate-200 bg-white/95 px-5 py-3.5 shadow-xl shadow-slate-900/10 backdrop-blur">
            <p class="text-sm text-slate-600">Terjawab <span id="jml-jawab" class="font-bold text-slate-900">0</span> dari {{ $total }}</p>
            <button type="submit" class="rounded-xl bg-gradient-to-br from-[var(--m-dark)] to-[var(--m-primary)] px-6 py-2.5 text-sm font-bold text-white shadow-md transition hover:brightness-110 active:scale-[.98]">
                Kumpulkan ujian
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
