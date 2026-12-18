@extends('layouts.app')
@section('title', 'Edit Tugas - Konekta')
@section('page-title', 'Edit Tugas')

@section('content')
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 max-w-xl">
        <form method="POST" action="{{ route('guru.tugas.update', $tugas) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Judul Tugas</label>
                <input type="text" name="judul" value="{{ old('judul', $tugas->judul) }}" required
                    class="w-full border border-slate-300 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-indigo-400">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Deskripsi / Instruksi</label>
                <textarea name="deskripsi" rows="5"
                    class="w-full border border-slate-300 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-indigo-400">{{ old('deskripsi', $tugas->deskripsi) }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Kelas &amp; Mapel</label>
                <select name="pengampu_id" required class="w-full border border-slate-300 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                    @foreach ($pengampuList as $p)
                        <option value="{{ $p->id }}" {{ $tugas->pengampu_id === $p->id ? 'selected' : '' }}>{{ $p->kelas->nama_kelas }} ({{ $p->kelas->kode_kelas }}) &mdash; {{ $p->mapel->nama_mapel }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Deadline Pengumpulan</label>
                <input type="datetime-local" name="deadline" value="{{ old('deadline', $tugas->deadline->format('Y-m-d\TH:i')) }}" required
                    class="w-full border border-slate-300 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                <p class="text-xs text-slate-400 mt-1">Kamu bisa perpanjang deadline di sini, atau pakai tombol "Buka Kembali" di daftar tugas.</p>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="bg-indigo-600 text-white px-5 py-2.5 rounded-xl font-medium text-sm hover:bg-indigo-700 transition">
                    Simpan Perubahan
                </button>
                <a href="{{ $tugas->pengampu_id ? route('guru.kelas.show', [$tugas->pengampu_id, 'tab' => 'praktik']) : route('guru.tugas.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-600 text-sm hover:bg-slate-50 transition">
                    Batal
                </a>
                <form method="POST" action="{{ route('guru.tugas.destroy', $tugas) }}" onsubmit="return confirm('Hapus tugas ini beserta semua pengumpulannya?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="px-5 py-2.5 rounded-xl border border-red-200 text-red-500 text-sm hover:bg-red-50 transition">
                        Hapus
                    </button>
                </form>
            </div>
        </form>
    </div>
@endsection