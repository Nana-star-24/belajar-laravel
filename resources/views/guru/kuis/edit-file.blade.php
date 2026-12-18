@extends('layouts.app')
@section('title', 'Edit Asesmen File - Konekta')
@section('page-title', 'Edit: ' . $kuis->judul)

@section('content')
    {{-- kartu notifikasi & konfirmasi hapus (tengah layar) --}}
    @include('siswa.kuis._notif-jawaban')

    @php
        $sumatif = ($kuis->jenis ?? 'formatif') === 'sumatif';
        $idForm = 'form-edit-file';
        $urlKembali = $kuis->pengampu_id
            ? route('guru.kelas.show', [$kuis->pengampu_id, 'tab' => $kuis->jenis ?? 'formatif'])
            : route('guru.kuis.index');
        $accept = '.pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.txt,.jpg,.jpeg,.png,.gif,.zip,.rar,.mp4,.mov';
        $banyakFile = $kuis->lampiran->count();
    @endphp

    <div class="w-full max-w-none px-1 md:px-4 xl:px-8 space-y-6">

        {{-- form utama kosong: input di bawah terhubung lewat atribut form= supaya form Hapus file tidak bersarang --}}
        <form id="{{ $idForm }}" method="POST" action="{{ route('guru.kuis.update', $kuis) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
        </form>

        {{-- ============ HERO ============ --}}
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#142b5c] via-[#1a3975] to-[#2b5aa4] px-6 py-8 md:px-10 md:py-10 shadow-lg shadow-blue-900/15 animate-fade-up">
            <div class="absolute -right-10 -top-14 w-52 h-52 rounded-full bg-white/10"></div>
            <div class="absolute right-24 -bottom-16 w-32 h-32 rounded-full bg-white/10"></div>
            <div class="absolute inset-0 opacity-[.1]" style="background-image: radial-gradient(circle, #fff 1px, transparent 1px); background-size: 16px 16px;"></div>

            <div class="relative flex items-center gap-4">
                <div class="w-14 h-14 shrink-0 rounded-2xl bg-white/15 border border-white/20 backdrop-blur-sm text-white flex items-center justify-center text-3xl">✏️</div>
                <div class="min-w-0">
                    <h2 class="text-2xl md:text-4xl font-bold text-white leading-tight break-words">Edit Asesmen</h2>
                    <p class="text-base text-blue-100/80 mt-0.5">
                        {{ $kuis->kelas?->nama_kelas }} &middot; {{ $kuis->pengampu?->mapel?->nama_mapel }}
                    </p>
                </div>
            </div>
        </div>

        {{-- ============ ERROR ============ --}}
        @if ($errors->any())
            <div class="rounded-2xl border border-red-100 bg-red-50 px-5 py-4 text-base text-red-600 animate-fade-up">
                <p class="font-semibold mb-1">Ada yang perlu diperbaiki:</p>
                <ul class="list-disc pl-5 space-y-0.5">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if ($jumlahJawaban > 0)
            <div class="rounded-2xl border border-sky-100 bg-sky-50 px-5 py-4 text-base text-sky-700 animate-fade-up">
                Sudah ada <span class="font-semibold">{{ $jumlahJawaban }} jawaban</span> masuk untuk asesmen ini. Mengubah judul atau menambah file tidak menghapus jawaban siswa.
            </div>
        @endif

        {{-- ============ INFORMASI ============ --}}
        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6 md:p-9 animate-fade-up stagger-1">
            <div class="flex items-center gap-3 mb-5">
                <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-[#1a3266] to-[#315da8] text-white flex items-center justify-center text-lg shadow-sm">📝</span>
                <div>
                    <h3 class="font-semibold text-slate-800 leading-tight">Informasi Asesmen</h3>
                    <p class="text-base text-slate-400">Judul yang dilihat siswa</p>
                </div>
            </div>

            <label for="judul-edit" class="block text-base font-medium text-slate-700 mb-1.5">Judul Asesmen</label>
            <input id="judul-edit" type="text" name="judul" form="{{ $idForm }}" value="{{ old('judul', $kuis->judul) }}" required maxlength="255"
                   class="w-full border border-slate-200 bg-slate-50/60 rounded-xl px-4 py-3.5 text-lg text-slate-800 placeholder:text-slate-400
                          focus:outline-none focus:bg-white focus:border-blue-300 focus:ring-4 focus:ring-blue-100 transition">
        </div>

        {{-- ============ FILE SOAL ============ --}}
        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6 md:p-9 animate-fade-up stagger-2">
            <div class="flex items-center gap-3 mb-5">
                <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-sky-400 to-blue-600 text-white flex items-center justify-center text-lg shadow-sm">📎</span>
                <div>
                    <h3 class="font-semibold text-slate-800 leading-tight">File Asesmen ({{ $banyakFile }})</h3>
                    <p class="text-base text-slate-400">Hapus file lama atau tambah file baru. Minimal satu file.</p>
                </div>
            </div>

            <div class="space-y-2">
                @foreach ($kuis->lampiran as $f)
                    <div class="flex flex-wrap items-center gap-3 bg-slate-50 border border-slate-100 rounded-xl px-4 py-3">
                        <span class="text-2xl shrink-0" aria-hidden="true">{{ $f->ikon() }}</span>
                        <div class="min-w-0 flex-1">
                            <p class="text-base font-semibold text-slate-800 truncate" title="{{ $f->nama_asli }}">{{ $f->nama_asli }}</p>
                            <p class="text-sm text-slate-400">{{ strtoupper($f->ekstensi) }} &middot; {{ $f->ukuranFormatted() }}</p>
                        </div>

                        @if ($f->bisaDibuka())
                            <a href="{{ route('guru.kuis.lampiran.unduh', ['lampiran' => $f, 'lihat' => 1]) }}" target="_blank" rel="noopener"
                               class="text-sm font-semibold text-blue-700 bg-blue-50 border border-blue-100 px-4 py-2 rounded-lg hover:bg-blue-100 transition">Buka</a>
                        @endif
                        <a href="{{ route('guru.kuis.lampiran.unduh', $f) }}"
                           class="text-sm font-semibold text-slate-600 bg-white border border-slate-200 px-4 py-2 rounded-lg hover:bg-slate-100 transition">Unduh</a>

                        @if ($banyakFile > 1)
                            <form method="POST" action="{{ route('guru.kuis.lampiran.destroy', $f) }}"
                                  onsubmit="return konfirmHapus(this)"
                                  data-konfirm-judul="Hapus file ini?"
                                  data-konfirm-pesan="{{ $f->nama_asli }} akan dihapus dari asesmen. Siswa tidak bisa lagi membuka atau mengunduhnya.">
                                @csrf
                                @method('DELETE')
                                <input type="hidden" name="dari" value="edit">
                                <button type="submit"
                                        class="text-sm font-semibold text-red-500 bg-red-50 border border-red-100 px-4 py-2 rounded-lg hover:bg-red-500 hover:text-white transition">Hapus</button>
                            </form>
                        @endif
                    </div>
                @endforeach
            </div>

            @if ($banyakFile <= 1)
                <p class="mt-3 text-sm text-slate-400">Ini satu-satunya file. Tambahkan file baru dulu kalau ingin menghapusnya.</p>
            @endif

            <div class="mt-5 rounded-2xl border-2 border-dashed border-slate-300 px-5 py-5">
                <label for="input-lampiran-baru" class="block text-base font-semibold text-slate-700">
                    Tambah file baru <span class="font-normal text-slate-400">(bisa lebih dari satu)</span>
                </label>
                <input id="input-lampiran-baru" type="file" name="lampiran[]" form="{{ $idForm }}" multiple accept="{{ $accept }}"
                       class="mt-2 block w-full text-base text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-slate-100 file:px-5 file:py-2.5 file:text-base file:font-semibold file:text-slate-700 hover:file:bg-slate-200">
                <p class="text-sm text-slate-400 mt-1.5">PDF, Word, PowerPoint, Excel, gambar, ZIP, atau video &middot; maks. 20 MB per file.</p>
            </div>
        </div>

        {{-- ============ AKSI ============ --}}
        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-4 md:p-5 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-3">
            <a href="{{ $urlKembali }}"
               class="text-center px-6 py-3 rounded-xl border border-slate-200 text-slate-600 text-base font-medium hover:bg-slate-50 hover:border-slate-300 transition">
                Kembali
            </a>
            <button type="submit" form="{{ $idForm }}"
                    class="inline-flex items-center justify-center gap-2 bg-gradient-to-r from-[#1a3266] to-[#315da8] text-white px-7 py-3 rounded-xl font-semibold text-base
                           shadow-lg shadow-blue-900/20 hover:shadow-xl hover:shadow-blue-900/30 hover:-translate-y-0.5 active:scale-95 transition-all duration-200">
                Simpan perubahan
            </button>
        </div>
    </div>
@endsection