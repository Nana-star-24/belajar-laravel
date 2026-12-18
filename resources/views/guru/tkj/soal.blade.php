@extends('layouts.app')

@section('title', 'Soal Latihan - ' . $materi->judul)
@section('page-title', 'Kelola Mapel')

@php
    $user = auth()->user();
    $huruf = ['A', 'B', 'C', 'D'];
    $ubah = $soalUbah !== null;

    $input = 'w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 placeholder:text-slate-400 focus:border-blue-400 focus:bg-white focus:outline-none focus:ring-4 focus:ring-blue-100';
    $label = 'mb-1.5 block text-sm font-semibold text-slate-700';

    // Nilai awal form (old() dipakai saat validasi gagal)
    $opsiAwal = old('opsi', $ubah ? array_pad($soalUbah->opsi, 4, '') : ['', '', '', '']);
    $benarAwal = (int) old('jawaban_benar', $ubah ? $soalUbah->jawaban_benar : 0);

    $ico = fn (string $d, string $c = 'h-3.5 w-3.5') =>
        '<svg class="' . $c . '" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="' . $d . '"/></svg>';
    $pensil = 'M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10';
    $sampah = 'M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0';
@endphp

@section('content')
<div class="w-full pb-10">

    <a href="{{ route('guru.tkj.index', ['tingkat' => $materi->mapel->tingkat]) }}" class="mb-5 inline-flex items-center gap-2 text-sm font-medium text-slate-500 hover:text-slate-800">&larr; Kembali ke kurikulum</a>

    <div class="mb-6">
        <p class="text-sm text-slate-500">Kelas {{ \App\Models\TkjMapel::TINGKAT[$materi->mapel->tingkat] ?? '' }} &middot; {{ $materi->mapel->nama }}</p>
        <h2 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-800">Soal latihan: {{ $materi->judul }}</h2>
        <p class="mt-1.5 max-w-2xl text-sm leading-6 text-slate-500">
            Soal dinilai otomatis dan hanya untuk belajar mandiri. Hasilnya tidak masuk nilai kelas. Siswa lulus dengan nilai {{ \App\Services\TkjGame::NILAI_LULUS }} ke atas.
        </p>
    </div>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-[minmax(0,1fr)_420px]">

        {{-- DAFTAR SOAL --}}
        <section aria-label="Daftar soal" class="min-w-0 space-y-4">
            @forelse ($daftarSoal as $s)
                <article class="rounded-[20px] border bg-white p-5 shadow-sm {{ $soalUbah && $soalUbah->id === $s->id ? 'border-blue-300 ring-4 ring-blue-50' : 'border-slate-200/80' }}">

                    <div class="flex items-start justify-between gap-4">
                        <p class="font-semibold leading-7 text-slate-800">{{ $loop->iteration }}. {{ $s->pertanyaan }}</p>

                        <div class="flex shrink-0 items-center">
                            @if ($s->bisaDikelolaOleh($user))
                                <a href="{{ route('guru.tkj.soal.index', ['materi' => $materi, 'ubah' => $s->id]) }}#form-soal"
                                   class="inline-flex items-center gap-1.5 rounded-lg px-2.5 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100">{!! $ico($pensil) !!} Ubah</a>
                                <form method="POST" action="{{ route('guru.tkj.soal.destroy', $s) }}" onsubmit="return confirm('Hapus soal ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg px-2.5 py-2 text-xs font-semibold text-rose-600 hover:bg-rose-50">{!! $ico($sampah) !!} Hapus</button>
                                </form>
                            @endif
                        </div>
                    </div>

                    <ul class="mt-3 space-y-1.5">
                        @foreach ($s->opsi as $i => $teks)
                            <li class="flex items-start gap-3 rounded-lg px-3 py-2 text-sm {{ $i === (int) $s->jawaban_benar ? 'bg-emerald-50 font-medium text-emerald-900' : 'text-slate-600' }}">
                                <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded text-[11px] font-bold {{ $i === (int) $s->jawaban_benar ? 'bg-emerald-200 text-emerald-800' : 'bg-slate-100 text-slate-400' }}">{{ $huruf[$i] ?? $i + 1 }}</span>
                                <span class="flex-1">{{ $teks }}</span>
                                @if ($i === (int) $s->jawaban_benar)<span class="shrink-0 text-xs">Benar</span>@endif
                            </li>
                        @endforeach
                    </ul>

                    @if ($s->penjelasan)
                        <p class="mt-3 text-xs leading-5 text-slate-500"><span class="font-semibold text-slate-600">Penjelasan:</span> {{ $s->penjelasan }}</p>
                    @endif

                    <p class="mt-3 text-xs text-slate-400">{{ $s->pembuat ? 'Dibuat ' . $s->pembuat->name : 'Soal bawaan' }}</p>
                </article>
            @empty
                <div class="rounded-[20px] border-2 border-dashed border-slate-200 bg-white px-6 py-12 text-center">
                    <p class="font-semibold text-slate-700">Belum ada soal untuk materi ini</p>
                    <p class="mx-auto mt-1 max-w-sm text-sm text-slate-400">Tambahkan soal lewat form di samping. Tiga soal sudah cukup untuk memulai.</p>
                </div>
            @endforelse
        </section>


        {{-- FORM --}}
        <aside id="form-soal" class="xl:sticky xl:top-28 xl:self-start">
            <div class="rounded-[20px] border border-slate-200/80 bg-white p-5 shadow-sm md:p-6">
                <h3 class="text-lg font-bold text-slate-800">{{ $ubah ? 'Ubah soal' : 'Tambah soal' }}</h3>

                <form method="POST" action="{{ $ubah ? route('guru.tkj.soal.update', $soalUbah) : route('guru.tkj.soal.store', $materi) }}" class="mt-5 space-y-4">
                    @csrf
                    @if ($ubah) @method('PUT') @endif

                    <div>
                        <label for="pertanyaan" class="{{ $label }}">Pertanyaan</label>
                        <textarea id="pertanyaan" name="pertanyaan" rows="3" required maxlength="1000" class="{{ $input }}" placeholder="Tulis pertanyaannya">{{ old('pertanyaan', $ubah ? $soalUbah->pertanyaan : '') }}</textarea>
                    </div>

                    <fieldset>
                        <legend class="{{ $label }}">Pilihan jawaban</legend>
                        <p class="mb-2.5 text-xs text-slate-500">Isi minimal A dan B. Pilih bulatan di kiri untuk menandai jawaban yang benar.</p>

                        <div class="space-y-2.5">
                            @foreach ($huruf as $i => $h)
                                <div class="flex items-center gap-3">
                                    <label class="flex shrink-0 cursor-pointer items-center gap-2" title="Tandai {{ $h }} sebagai jawaban benar">
                                        <input type="radio" name="jawaban_benar" value="{{ $i }}" @checked($benarAwal === $i) class="h-4 w-4 accent-emerald-600">
                                        <span class="w-4 text-sm font-bold text-slate-500">{{ $h }}</span>
                                    </label>
                                    <input type="text" name="opsi[{{ $i }}]" maxlength="300" value="{{ $opsiAwal[$i] ?? '' }}"
                                           @if ($i < 2) required @endif
                                           placeholder="{{ $i < 2 ? 'Pilihan ' . $h : 'Pilihan ' . $h . ' (opsional)' }}" class="{{ $input }}">
                                </div>
                            @endforeach
                        </div>
                    </fieldset>

                    <div>
                        <label for="penjelasan" class="{{ $label }}">Penjelasan <span class="font-normal text-slate-400">(opsional, tampil setelah siswa selesai)</span></label>
                        <textarea id="penjelasan" name="penjelasan" rows="2" maxlength="600" class="{{ $input }}" placeholder="Kenapa jawabannya itu?">{{ old('penjelasan', $ubah ? $soalUbah->penjelasan : '') }}</textarea>
                    </div>

                    <div>
                        <label for="urutan" class="{{ $label }}">Urutan <span class="font-normal text-slate-400">(opsional)</span></label>
                        <input id="urutan" name="urutan" type="number" min="0" max="999" value="{{ old('urutan', $ubah ? $soalUbah->urutan : '') }}" placeholder="Kosong = paling akhir" class="{{ $input }}">
                    </div>

                    <div class="flex flex-col-reverse gap-3 pt-1 sm:flex-row sm:justify-end">
                        @if ($ubah)
                            <a href="{{ route('guru.tkj.soal.index', $materi) }}" class="inline-flex items-center justify-center rounded-xl border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">Batal</a>
                        @endif
                        <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-gradient-to-br from-[#1a3266] to-[#315da8] px-6 py-2.5 text-sm font-semibold text-white shadow-md shadow-blue-900/20 transition hover:-translate-y-0.5">
                            {{ $ubah ? 'Simpan perubahan' : 'Tambah soal' }}
                        </button>
                    </div>
                </form>
            </div>
        </aside>
    </div>
</div>
@endsection