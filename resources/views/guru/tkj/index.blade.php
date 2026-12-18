@extends('layouts.app')

@section('title', 'Kelola Mapel - Konekta')
@section('page-title', 'Kelola Mapel')

@php
    $labelTingkat = \App\Models\TkjMapel::TINGKAT;
    $user = auth()->user();

    $ico = fn (string $d, string $c = 'h-4 w-4') =>
        '<svg class="' . $c . '" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="' . $d . '"/></svg>';
    $plus   = 'M12 4.5v15m7.5-7.5h-15';
    $pensil = 'M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10';
    $mata   = 'M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178zM15 12a3 3 0 11-6 0 3 3 0 016 0z';
    $sampah = 'M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0';
@endphp

@section('content')
<div class="w-full pb-10">

    {{-- Header --}}
    <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
        <div>
            <h2 class="text-2xl font-extrabold tracking-tight text-slate-800 md:text-3xl">Kelola Mapel</h2>
            <p class="mt-1.5 max-w-2xl text-sm leading-6 text-slate-500">
                Materi kelas X sampai XII yang dipelajari semua siswa. Kamu bisa menambah mata pelajaran dan materi. Isi buatan guru lain hanya bisa diubah pembuatnya.
            </p>
        </div>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('guru.tkj.mapel.create', ['tingkat' => $tingkat]) }}"
               class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:border-slate-300 hover:bg-slate-50">
                {!! $ico($plus) !!} Tambah mata pelajaran
            </a>
            <a href="{{ route('guru.tkj.materi.create') }}"
               class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-br from-[#1a3266] to-[#315da8] px-4 py-2.5 text-sm font-semibold text-white shadow-md shadow-blue-900/20 transition hover:-translate-y-0.5">
                {!! $ico($plus) !!} Tambah materi
            </a>
        </div>
    </div>

    {{-- Tab tingkat --}}
    <nav class="mb-6 flex flex-wrap gap-2" aria-label="Pilih tingkat kelas">
        @foreach ($labelTingkat as $t => $label)
            @php $aktif = $t === $tingkat; @endphp
            <a href="{{ route('guru.tkj.index', ['tingkat' => $t]) }}" @if ($aktif) aria-current="page" @endif
               class="inline-flex items-center gap-3 rounded-2xl border px-5 py-2.5 text-sm font-semibold transition
                      {{ $aktif ? 'border-[#1F3C7A] bg-[#1F3C7A] text-white shadow-lg shadow-blue-900/15' : 'border-slate-200 bg-white text-slate-600 hover:border-slate-300 hover:text-slate-900' }}">
                Kelas {{ $label }}
                <span class="text-xs font-medium {{ $aktif ? 'text-white/70' : 'text-slate-400' }}">{{ (int) ($jumlahPerTingkat[$t] ?? 0) }} materi</span>
            </a>
        @endforeach
    </nav>

    {{-- Daftar mata pelajaran --}}
    @forelse ($daftarMapel as $mapel)
        <section class="mb-6 overflow-hidden rounded-[20px] border border-slate-200/80 bg-white shadow-sm">

            <div class="flex flex-col gap-3 border-b border-slate-100 px-6 py-5 md:flex-row md:items-center md:justify-between md:px-8">
                <div class="min-w-0">
                    <h3 class="text-lg font-bold text-slate-800">{{ $mapel->nama }}</h3>
                    @if ($mapel->deskripsi)
                        <p class="mt-1 max-w-2xl text-sm leading-6 text-slate-500">{{ $mapel->deskripsi }}</p>
                    @endif
                </div>

                <div class="flex shrink-0 flex-wrap items-center gap-2">
                    <a href="{{ route('guru.tkj.materi.create', ['mapel' => $mapel->id]) }}"
                       class="inline-flex items-center gap-1.5 rounded-lg bg-indigo-50 px-3 py-2 text-xs font-semibold text-indigo-700 transition hover:bg-indigo-100">
                        {!! $ico($plus, 'h-3.5 w-3.5') !!} Materi
                    </a>

                    @if ($mapel->bisaDikelolaOleh($user))
                        <a href="{{ route('guru.tkj.mapel.edit', $mapel) }}"
                           class="inline-flex items-center gap-1.5 rounded-lg px-3 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-100">
                            {!! $ico($pensil, 'h-3.5 w-3.5') !!} Ubah
                        </a>
                        @if ($mapel->materi->isEmpty())
                            <form method="POST" action="{{ route('guru.tkj.mapel.destroy', $mapel) }}"
                                  onsubmit="return confirm('Hapus mata pelajaran {{ addslashes($mapel->nama) }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg px-3 py-2 text-xs font-semibold text-rose-600 transition hover:bg-rose-50">
                                    {!! $ico($sampah, 'h-3.5 w-3.5') !!} Hapus
                                </button>
                            </form>
                        @endif
                    @endif
                </div>
            </div>

            @if ($mapel->materi->isEmpty())
                <p class="px-6 py-8 text-sm text-slate-400 md:px-8">Belum ada materi. Klik "Materi" untuk menambahkan yang pertama.</p>
            @else
                <ol class="divide-y divide-slate-100">
                    @foreach ($mapel->materi as $m)
                        <li class="flex flex-col gap-3 px-6 py-4 sm:flex-row sm:items-center md:px-8">

                            <div class="flex min-w-0 flex-1 items-center gap-4">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-slate-100 text-sm font-bold text-slate-500">{{ $loop->iteration }}</span>

                                <div class="min-w-0">
                                    <p class="flex flex-wrap items-center gap-2 font-semibold text-slate-800">
                                        <span class="truncate">{{ $m->judul }}</span>
                                        @if ($m->status === 'draft')
                                            <span class="rounded-full bg-amber-50 px-2 py-0.5 text-[11px] font-bold text-amber-700 ring-1 ring-amber-200">Draft</span>
                                        @endif
                                    </p>
                                    <p class="mt-0.5 text-xs text-slate-400">
                                        {{ $m->pembuat ? 'Dibuat ' . $m->pembuat->name : 'Materi bawaan' }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex shrink-0 items-center gap-1">
                                <a href="{{ route('guru.tkj.soal.index', $m) }}"
                                   class="inline-flex items-center gap-1.5 rounded-lg px-3 py-2 text-xs font-semibold {{ $m->soal_count > 0 ? 'text-indigo-700 hover:bg-indigo-50' : 'text-amber-700 hover:bg-amber-50' }}">
                                    Soal ({{ $m->soal_count }})
                                </a>
                                <a href="{{ route('guru.tkj.materi.lihat', $m) }}"
                                   class="inline-flex items-center gap-1.5 rounded-lg px-3 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-100">
                                    {!! $ico($mata, 'h-3.5 w-3.5') !!} Lihat
                                </a>

                                @if ($m->bisaDikelolaOleh($user))
                                    <a href="{{ route('guru.tkj.materi.edit', $m) }}"
                                       class="inline-flex items-center gap-1.5 rounded-lg px-3 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-100">
                                        {!! $ico($pensil, 'h-3.5 w-3.5') !!} Ubah
                                    </a>
                                    <form method="POST" action="{{ route('guru.tkj.materi.destroy', $m) }}"
                                          onsubmit="return confirm('Hapus materi {{ addslashes($m->judul) }}?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg px-3 py-2 text-xs font-semibold text-rose-600 transition hover:bg-rose-50">
                                            {!! $ico($sampah, 'h-3.5 w-3.5') !!} Hapus
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ol>
            @endif
        </section>

    @empty
        <div class="rounded-[20px] border-2 border-dashed border-slate-200 bg-white px-6 py-14 text-center">
            <p class="font-semibold text-slate-700">Belum ada mata pelajaran di kelas {{ $labelTingkat[$tingkat] }}</p>
            <p class="mx-auto mt-1 max-w-md text-sm text-slate-400">Tambahkan mata pelajaran pertama, lalu isi dengan materi.</p>
            <a href="{{ route('guru.tkj.mapel.create', ['tingkat' => $tingkat]) }}"
               class="mt-5 inline-flex items-center gap-2 rounded-xl bg-gradient-to-br from-[#1a3266] to-[#315da8] px-4 py-2.5 text-sm font-semibold text-white shadow-md shadow-blue-900/20">
                {!! $ico($plus) !!} Tambah mata pelajaran
            </a>
        </div>
    @endforelse

</div>
@endsection