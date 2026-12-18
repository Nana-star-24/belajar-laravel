@extends('layouts.app')
@section('title', $materi->judul . ' - Konekta')
@section('page-title', 'Lihat Materi')

@php
    // Video YouTube ditampilkan langsung di halaman
    $embedUrl = null;
    if ($materi->video_url) {
        if (preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/)([a-zA-Z0-9_-]+)/', $materi->video_url, $match)) {
            $embedUrl = 'https://www.youtube.com/embed/' . $match[1];
        }
    }

    $pengampu  = $materi->pengampu;
    $dipublish = $materi->status === 'publish';

    $urlKembali = $materi->pengampu_id
        ? route('guru.kelas.show', [$materi->pengampu_id, 'tab' => 'materi'])
        : route('guru.materi.index');
@endphp

@section('content')

    <div class="w-full">

        {{-- ===================== KEMBALI ===================== --}}
        <a href="{{ $urlKembali }}"
           class="inline-flex items-center gap-1.5 text-sm text-slate-500 hover:text-blue-600 mb-4 transition">
            &larr; Kembali ke materi
        </a>


        {{-- ===================== HEADER MATERI ===================== --}}
        <div class="relative overflow-hidden rounded-[26px] mb-6
                    bg-gradient-to-br from-[#142b5c] via-[#1a3975] to-[#2b5aa4]
                    px-6 py-7 md:px-10 md:py-9 shadow-xl shadow-blue-950/10">

            <div class="absolute -right-16 -top-20 w-64 h-64 rounded-full bg-white/10"></div>
            <div class="absolute right-24 -bottom-24 w-48 h-48 rounded-full bg-blue-300/10"></div>

            <div class="relative z-10">

                <div class="flex flex-wrap items-center gap-2 mb-4">

                    @if ($pengampu && $pengampu->mapel)
                        <span class="bg-white/10 border border-white/10 text-blue-100 text-sm font-medium px-4 py-2 rounded-full">
                            {{ $pengampu->mapel->nama_mapel }}
                        </span>
                    @endif

                    @if ($kelas)
                        <span class="bg-white/10 border border-white/10 text-blue-100 text-sm font-medium px-4 py-2 rounded-full">
                            {{ $kelas->nama_kelas }}
                        </span>
                        <span class="bg-white/10 border border-white/10 text-blue-100 text-sm font-medium px-4 py-2 rounded-full">
                            {{ $kelas->tahun_ajaran ?? '-' }} {{ $kelas->semester }}
                        </span>
                    @endif

                </div>

                <h2 class="text-3xl md:text-4xl font-bold text-white tracking-tight">
                    {{ $materi->judul }}
                </h2>

                @if ($materi->kompetensi_dasar)
                    <p class="text-blue-100 text-base md:text-lg mt-3 max-w-2xl">
                        {{ $materi->kompetensi_dasar }}
                    </p>
                @endif

                @if ($kelas)
                    <p class="text-blue-50 text-sm md:text-base font-medium mt-5">
                        @if ($jumlahDilihat > 0)
                            Dilihat oleh {{ $jumlahDilihat }} dari {{ $jumlahSiswa }} siswa di kelas ini
                        @else
                            Belum dilihat oleh siswa
                        @endif
                    </p>
                @endif

            </div>
        </div>


        {{-- Kolom isi & diskusi: di tengah halaman --}}
        <div class="max-w-4xl mx-auto">

        {{-- ===================== ISI MATERI ===================== --}}
        <div class="bg-white rounded-[22px] border border-slate-100 shadow-sm p-5 md:p-7">

            @if ($embedUrl)
                <div class="aspect-video mb-6 rounded-2xl overflow-hidden shadow-md shadow-slate-900/10">
                    <iframe class="w-full h-full" src="{{ $embedUrl }}" title="Video materi" frameborder="0" allowfullscreen></iframe>
                </div>
            @elseif ($materi->video_url)
                <a href="{{ $materi->video_url }}" target="_blank" rel="noopener"
                   class="flex items-center gap-3 mb-6 p-4 rounded-2xl border border-slate-200 bg-slate-50 hover:bg-blue-50 hover:border-blue-200 transition">
                    <span class="w-10 h-10 rounded-xl bg-gradient-to-br from-[#1a3266] to-[#315da8] text-white flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                    </span>
                    <span class="text-sm font-semibold text-slate-700">Buka video referensi</span>
                </a>
            @endif

            <div class="text-[15px] leading-relaxed text-slate-700 whitespace-pre-line">{{ $materi->konten }}</div>

            {{-- File terlampir: tampil sebagai file, klik untuk buka / unduh --}}
            @if ($materi->lampiran->isNotEmpty())
                <div class="mt-8 pt-6 border-t border-slate-100">

                    <p class="text-sm font-bold text-slate-800 mb-3">
                        File Terlampir
                        <span class="ml-1 text-[11px] font-bold px-2 py-0.5 rounded-full bg-slate-100 text-slate-500">{{ $materi->lampiran->count() }}</span>
                    </p>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach ($materi->lampiran as $l)
                            @php
                                $ext = strtolower($l->ekstensi ?: pathinfo($l->nama_asli, PATHINFO_EXTENSION));
                                $warnaIkon = match (true) {
                                    $ext === 'pdf' => 'bg-red-500',
                                    in_array($ext, ['doc', 'docx']) => 'bg-blue-600',
                                    in_array($ext, ['xls', 'xlsx']) => 'bg-emerald-600',
                                    in_array($ext, ['ppt', 'pptx']) => 'bg-orange-500',
                                    in_array($ext, ['zip', 'rar']) => 'bg-amber-600',
                                    in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']) => 'bg-pink-500',
                                    in_array($ext, ['mp4', 'mov', 'avi']) => 'bg-purple-600',
                                    default => 'bg-slate-500',
                                };
                            @endphp

                            <a href="{{ asset('storage/' . $l->path) }}" target="_blank" rel="noopener"
                               title="Klik untuk membuka / mengunduh"
                               class="flex items-center gap-3 border border-slate-200 bg-white hover:bg-slate-50 hover:border-blue-200 rounded-xl pl-2.5 pr-4 py-2.5 transition">
                                <span class="shrink-0 w-10 h-10 rounded-lg {{ $warnaIkon }} text-white text-[10px] font-bold uppercase flex items-center justify-center tracking-wide">
                                    {{ $ext ?: 'file' }}
                                </span>
                                <span class="min-w-0">
                                    <span class="block text-sm font-medium text-slate-700 truncate">{{ $l->nama_asli }}</span>
                                    <span class="block text-[11px] text-slate-400">{{ $l->ukuranFormatted() }}</span>
                                </span>
                            </a>
                        @endforeach
                    </div>

                </div>
            @endif

        </div>


        {{-- ===================== DISKUSI ===================== --}}
        {{-- Diskusi otomatis untuk kelas pemilik materi ini --}}
        @if ($kelas)
            @include('diskusi._thread', [
                'kelas'       => $kelas,
                'materi'      => $materi,
                'pesanMateri' => $pesanMateri,
                'tema'        => 'guru',
                'subjudul'    => 'Pertanyaan dan jawaban seputar materi ini di kelas ' . $kelas->nama_kelas,
                'teksKosong'  => 'Belum ada pertanyaan dari siswa. Diskusi materi ini akan muncul di sini.',
            ])
        @else
            <div class="bg-white rounded-[22px] border border-slate-100 shadow-sm p-6 mt-6 text-center">
                <p class="text-sm font-semibold text-slate-700">Materi ini belum masuk ke kelas manapun</p>
                <p class="text-sm text-slate-400 mt-1">
                    Masukkan materi ke sebuah kelas lewat tab Materi di dalam kelas, supaya diskusi dengan siswa bisa dimulai.
                </p>
            </div>
        @endif

        </div>{{-- /kolom tengah --}}

    </div>

@endsection