{{-- Daftar file asesmen berbentuk file (siswa). Butuh: $kuis (dengan relasi lampiran) --}}
<div class="space-y-2">
    @forelse ($kuis->lampiran as $f)
        <div class="flex items-center gap-3 bg-slate-50 border border-slate-100 rounded-xl px-3.5 py-2.5">
            <span class="text-2xl shrink-0">{{ $f->ikon() }}</span>
            <div class="min-w-0 flex-1">
                <p class="text-sm font-semibold text-slate-800 truncate">{{ $f->nama_asli }}</p>
                <p class="text-xs text-slate-400">{{ strtoupper($f->ekstensi) }} &middot; {{ $f->ukuranFormatted() }}</p>
            </div>

            @if ($f->bisaDibuka())
                <a href="{{ route('siswa.kuis.lampiran.unduh', ['lampiran' => $f, 'lihat' => 1]) }}" target="_blank" rel="noopener"
                   class="text-xs font-semibold text-indigo-700 bg-indigo-50 border border-indigo-100 px-3 py-1.5 rounded-lg hover:bg-indigo-100 transition">Buka</a>
            @endif
            <a href="{{ route('siswa.kuis.lampiran.unduh', $f) }}"
               class="text-xs font-semibold text-slate-600 bg-white border border-slate-200 px-3 py-1.5 rounded-lg hover:bg-slate-100 transition">Unduh</a>
        </div>
    @empty
        <p class="text-sm text-slate-400">Belum ada file.</p>
    @endforelse
</div>
