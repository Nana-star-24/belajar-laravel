@extends('layouts.app')
@section('title', 'Tugas Baru - Konekta')
@section('page-title', 'Tugas Baru')

@section('content')
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 max-w-xl">
        @if ($pengampuList->isEmpty())
            <p class="text-sm text-amber-600 bg-amber-50 border border-amber-200 rounded-xl p-3">
                Kamu belum jadi pengampu di kelas manapun. Buat atau gabung kelas dulu lewat menu Kelola Kelas.
            </p>
        @else
            <form method="POST" action="{{ route('guru.tugas.store') }}" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Judul Tugas</label>
                    <input type="text" name="judul" value="{{ old('judul') }}" required
                        class="w-full border border-slate-300 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Deskripsi / Instruksi</label>
                    <textarea name="deskripsi" rows="5"
                        class="w-full border border-slate-300 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-indigo-400">{{ old('deskripsi') }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Kelas &amp; Mapel</label>
                    <select name="pengampu_id" required class="w-full border border-slate-300 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        @foreach ($pengampuList as $p)
                            <option value="{{ $p->id }}" @selected((int) old('pengampu_id', $pengampuTerpilih ?? 0) === $p->id)>{{ $p->kelas->nama_kelas }} ({{ $p->kelas->kode_kelas }}) &mdash; {{ $p->mapel->nama_mapel }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Deadline Pengumpulan</label>
                    <input type="datetime-local" name="deadline" value="{{ old('deadline') }}" required
                        class="w-full border border-slate-300 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                    <p class="text-xs text-slate-400 mt-1">Setelah waktu ini, siswa otomatis tidak bisa mengumpulkan lagi (kecuali kamu buka manual).</p>
                </div>

                <div class="flex gap-3 pt-2">
                    <button type="submit" class="bg-indigo-600 text-white px-5 py-2.5 rounded-xl font-medium text-sm hover:bg-indigo-700 transition">
                        Buat Tugas
                    </button>
                    <a href="{{ ! empty($pengampuTerpilih) ? route('guru.kelas.show', [$pengampuTerpilih, 'tab' => 'praktik']) : route('guru.tugas.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-600 text-sm hover:bg-slate-50 transition">
                        Batal
                    </a>
                </div>
            </form>
        @endif
    </div>
@endsection