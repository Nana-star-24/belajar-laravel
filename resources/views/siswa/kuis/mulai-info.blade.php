@extends('layouts.app')
@section('title', $kuis->judul . ' - Konekta')
@section('page-title', 'Kerjakan Kuis')

@section('content')

<div class="max-w-xl mx-auto">

    <div class="relative overflow-hidden bg-white rounded-3xl border border-slate-100 shadow-sm">

        {{-- Kepala --}}
        <div class="relative overflow-hidden bg-gradient-to-br from-indigo-600 via-blue-700 to-purple-800 text-white p-6 sm:p-8">
            <div class="absolute -right-12 -top-12 w-48 h-48 rounded-full bg-white/10"></div>
            <div class="absolute -left-14 -bottom-20 w-44 h-44 rounded-full bg-purple-300/20"></div>

            <div class="relative z-10">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/15 backdrop-blur border border-white/20 text-xs font-semibold mb-4">
                    📝 {{ ucfirst($kuis->jenis ?? 'Kuis') }}
                </div>
                <h2 class="text-xl sm:text-2xl font-bold leading-tight break-words">{{ $kuis->judul }}</h2>
            </div>
        </div>

        <div class="p-5 sm:p-7">

            {{-- Ringkasan --}}
            <div class="grid grid-cols-2 gap-3 mb-6">
                <div class="rounded-2xl bg-indigo-50 border border-indigo-100 p-4 text-center">
                    <p class="text-2xl font-extrabold text-indigo-700 leading-none">{{ $jumlahSoal }}</p>
                    <p class="text-xs font-semibold text-indigo-500 mt-2">Soal</p>
                </div>
                <div class="rounded-2xl bg-amber-50 border border-amber-100 p-4 text-center">
                    <p class="text-2xl font-extrabold text-amber-600 leading-none">{{ $kuis->durasi_menit }}</p>
                    <p class="text-xs font-semibold text-amber-600/80 mt-2">Menit</p>
                </div>
            </div>

            <p class="text-sm font-bold text-slate-700 mb-3">Sebelum mulai, perhatikan ini</p>

            <ul class="space-y-2.5 text-sm text-slate-500 leading-relaxed mb-7">
                <li class="flex gap-2.5"><span class="mt-2 w-1.5 h-1.5 rounded-full bg-indigo-400 shrink-0"></span>Waktu mulai dihitung saat kamu menekan tombol <strong class="text-slate-700">Mulai sekarang</strong> dan tidak bisa dijeda.</li>
                <li class="flex gap-2.5"><span class="mt-2 w-1.5 h-1.5 rounded-full bg-indigo-400 shrink-0"></span>Menutup halaman atau me-refresh tidak menghentikan waktu. Kamu bisa membuka kuis lagi selama waktunya belum habis.</li>
                <li class="flex gap-2.5"><span class="mt-2 w-1.5 h-1.5 rounded-full bg-indigo-400 shrink-0"></span>Saat waktu habis, jawaban yang sudah kamu isi dikumpulkan otomatis.</li>
                <li class="flex gap-2.5"><span class="mt-2 w-1.5 h-1.5 rounded-full bg-indigo-400 shrink-0"></span>Pastikan koneksi internetmu stabil dan baterai cukup.</li>
            </ul>

            <div class="flex flex-col-reverse sm:flex-row gap-3">
                <a href="{{ $kuis->urlDaftarAsesmen() }}"
                   class="flex-1 inline-flex items-center justify-center px-5 py-3.5 rounded-2xl text-sm font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 transition">
                    Kembali
                </a>
                <a href="{{ route('siswa.kuis.mulai', ['kuis' => $kuis, 'mulai' => 1]) }}"
                   class="flex-1 inline-flex items-center justify-center gap-2 px-5 py-3.5 rounded-2xl text-sm font-bold text-white bg-gradient-to-r from-indigo-600 via-blue-600 to-purple-600 shadow-lg shadow-indigo-200 hover:shadow-xl hover:-translate-y-0.5 transition">
                    <span>▶</span> Mulai sekarang
                </a>
            </div>

        </div>
    </div>

</div>

@endsection
