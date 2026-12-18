@extends('layouts.app')
@section('title', 'Gabung Kelas - Konekta')
@section('page-title', 'Gabung Kelas')

@section('content')
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 max-w-xl">
        <p class="text-sm text-slate-500 mb-4">Masukkan kode kelas yang diberikan oleh gurumu untuk mulai belajar.</p>

        <form method="POST" action="{{ route('siswa.kelas.gabung.submit') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Kode Kelas</label>
                <input type="text" name="kode_kelas" value="{{ old('kode_kelas') }}" required maxlength="20"
                    placeholder="Contoh: TKJ1-2026"
                    class="w-full border border-slate-300 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-indigo-400">
            </div>

            <div class="pt-2">
                <button type="submit" class="bg-indigo-600 text-white px-5 py-2.5 rounded-xl font-medium text-sm hover:bg-indigo-700 transition">
                    Gabung Kelas
                </button>
            </div>
        </form>
    </div>
@endsection
