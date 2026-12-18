@extends('layouts.app')
@section('title', 'Nilai Tugas - Konekta')
@section('page-title', 'Nilai: ' . $tugas->judul)

@section('content')
    <div class="mb-6 flex flex-wrap items-center gap-3 text-sm">
        <span class="px-3 py-1.5 rounded-lg bg-white border border-slate-200 text-slate-600">
            Deadline: <span class="font-medium">{{ $tugas->deadline->translatedFormat('l, d F Y h:i A') }}</span>
        </span>
        <span class="px-3 py-1.5 rounded-lg {{ $tugas->sudahDitutup() ? 'bg-red-50 text-red-600' : 'bg-green-50 text-green-600' }}">
            {{ $tugas->sudahDitutup() ? 'Pengumpulan Ditutup' : 'Pengumpulan Masih Terbuka' }}
        </span>
        <a href="{{ $tugas->pengampu_id ? route('guru.kelas.show', [$tugas->pengampu_id, 'tab' => 'praktik']) : route('guru.tugas.index') }}" class="text-indigo-600 hover:underline text-sm ml-auto">&larr; Kembali ke praktik</a>
    </div>

    <div class="space-y-4">
        @forelse ($siswaKelas as $siswa)
            @php $sub = $submissions->get($siswa->id); @endphp

            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5">
                <div class="flex items-start justify-between gap-4 flex-wrap">
                    <div>
                        <p class="font-semibold text-slate-800">{{ $siswa->name }}</p>

                        @if ($sub && $sub->waktu_kumpul)
                            <p class="text-xs text-green-600 mt-1">
                                ✓ Dikumpulkan: {{ $sub->waktu_kumpul->translatedFormat('l, d F Y \p\u\k\u\l h:i A') }}
                            </p>

                            @if ($sub->jawaban_teks)
                                <p class="text-sm text-slate-600 mt-2 whitespace-pre-line">{{ $sub->jawaban_teks }}</p>
                            @endif
                            @if ($sub->jawaban_link)
                                <a href="{{ $sub->jawaban_link }}" target="_blank" class="text-sm text-indigo-600 hover:underline mt-1 inline-block break-all">
                                    {{ $sub->jawaban_link }}
                                </a>
                            @endif
                        @else
                            <p class="text-xs text-slate-400 mt-1">Belum mengumpulkan</p>
                        @endif
                    </div>
                </div>

                @if ($sub)
                    <form method="POST" action="{{ route('guru.tugas.nilai', $sub) }}" class="mt-4 pt-4 border-t border-slate-100 flex flex-wrap items-end gap-3">
                        @csrf
                        <div class="w-24">
                            <label class="block text-xs font-medium text-slate-500 mb-1">Nilai</label>
                            <input type="number" name="nilai" value="{{ $sub->nilai }}" min="0" max="100" step="0.1"
                                class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        </div>
                        <div class="flex-1 min-w-[200px]">
                            <label class="block text-xs font-medium text-slate-500 mb-1">Komentar</label>
                            <input type="text" name="komentar_guru" value="{{ $sub->komentar_guru }}" placeholder="Beri masukan untuk siswa..."
                                class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        </div>
                        <button type="submit" class="bg-indigo-600 text-white text-sm font-medium px-4 py-2 rounded-lg hover:bg-indigo-700 transition">
                            Simpan
                        </button>
                    </form>
                @endif
            </div>
        @empty
            <p class="text-sm text-slate-400 text-center py-10">Belum ada siswa di kelas ini.</p>
        @endforelse
    </div>
@endsection