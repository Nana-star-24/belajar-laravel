@extends('layouts.app')
@section('title', 'Diskusi - Konekta')
@section('page-title', 'Ruang Diskusi')

@section('content')

    <div class="relative overflow-hidden bg-white rounded-[26px] border border-slate-100 shadow-sm p-10 md:p-14 text-center max-w-lg mx-auto animate-fade-up">
        <div class="absolute -top-20 -right-20 w-52 h-52 rounded-full bg-blue-50"></div>
        <div class="absolute -bottom-24 -left-20 w-52 h-52 rounded-full bg-slate-50"></div>

        <div class="relative">
            <div class="w-20 h-20 mx-auto rounded-[24px] bg-gradient-to-br from-blue-50 to-indigo-100 flex items-center justify-center mb-5 animate-float text-3xl">
                💬
            </div>

            <h3 class="text-lg font-bold text-slate-800 mb-2">Belum Ada Ruang Diskusi</h3>

            <p class="text-sm text-slate-400 max-w-md mx-auto leading-relaxed">
                @if (auth()->user()->role === 'guru')
                    Kamu belum punya kelas. Buat kelas dulu lewat halaman register.
                @else
                    Kamu belum tergabung ke kelas manapun. Minta kode kelas ke gurumu, lalu masukkan lewat halaman Profil / Register.
                @endif
            </p>
        </div>
    </div>

@endsection
