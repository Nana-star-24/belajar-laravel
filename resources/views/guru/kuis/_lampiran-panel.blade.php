{{-- =========================================================
     Panel "File pendukung" satu asesmen (dipakai di daftar asesmen guru)
     Butuh: $kuis
     Upload hanya untuk asesmen berbentuk file. Asesmen berisi soal hanya
     menampilkan/menghapus file lama (jika ada), tidak bisa menambah file.
========================================================== --}}
@php
    $bisaTambah = $kuis->isFile();
    $daftarFile = $kuis->lampiran;
    $terbuka    = (int) session('buka_file') === (int) $kuis->id || (int) old('_kuis_id') === (int) $kuis->id;
    $galatFile  = (int) old('_kuis_id') === (int) $kuis->id
        ? collect($errors->get('lampiran'))->merge(collect($errors->get('lampiran.*'))->flatten())->unique()->values()
        : collect();
@endphp

<div id="file-kuis-{{ $kuis->id }}" class="{{ $terbuka ? '' : 'hidden' }} rounded-2xl border border-slate-200 bg-slate-50/70 p-5">

    <div class="flex items-center justify-between gap-3">
        <div class="flex items-center gap-2.5">
            <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-sky-400 to-blue-600 text-white flex items-center justify-center text-base shadow-sm">📎</span>
            <div>
                <p class="font-bold text-slate-800 leading-tight">File Pendukung</p>
                <p class="text-xs text-slate-500">{{ $bisaTambah ? 'Siswa bisa membuka dan mengunduh file ini.' : 'File lama dari asesmen ini. File baru tidak bisa ditambahkan ke asesmen berisi soal.' }}</p>
            </div>
        </div>
        <button type="button" onclick="document.getElementById('file-kuis-{{ $kuis->id }}').classList.add('hidden')"
                class="w-8 h-8 rounded-full bg-white border border-slate-200 text-slate-500 hover:bg-slate-100 flex items-center justify-center" aria-label="Tutup">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>

    {{-- daftar file --}}
    <div class="mt-4 space-y-2">
        @forelse ($daftarFile as $f)
            <div class="flex items-center gap-3 bg-white border border-slate-100 rounded-xl px-3.5 py-2.5">
                <span class="text-2xl shrink-0">{{ $f->ikon() }}</span>
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-semibold text-slate-800 truncate">{{ $f->nama_asli }}</p>
                    <p class="text-xs text-slate-400">{{ strtoupper($f->ekstensi) }} &middot; {{ $f->ukuranFormatted() }}</p>
                </div>

                @if ($f->bisaDibuka())
                    <a href="{{ route('guru.kuis.lampiran.unduh', ['lampiran' => $f, 'lihat' => 1]) }}" target="_blank" rel="noopener"
                       class="text-xs font-semibold text-blue-700 bg-blue-50 border border-blue-100 px-3 py-1.5 rounded-lg hover:bg-blue-100 transition">Buka</a>
                @endif
                <a href="{{ route('guru.kuis.lampiran.unduh', $f) }}"
                   class="text-xs font-semibold text-slate-600 bg-white border border-slate-200 px-3 py-1.5 rounded-lg hover:bg-slate-100 transition">Unduh</a>

                <form method="POST" action="{{ route('guru.kuis.lampiran.destroy', $f) }}" onsubmit="return confirm('Hapus file ini dari asesmen?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-xs font-semibold text-red-500 bg-red-50 border border-red-100 px-3 py-1.5 rounded-lg hover:bg-red-500 hover:text-white transition">Hapus</button>
                </form>
            </div>
        @empty
            <p class="text-sm text-slate-400 py-1">Belum ada file.{{ $bisaTambah ? ' Tambahkan lewat form di bawah.' : '' }}</p>
        @endforelse
    </div>

    @if ($bisaTambah)
    {{-- tambah file --}}
    <form method="POST" action="{{ route('guru.kuis.lampiran.store', $kuis) }}" enctype="multipart/form-data"
          class="mt-4 flex flex-col sm:flex-row sm:items-center gap-3">
        @csrf
        <input type="hidden" name="_kuis_id" value="{{ $kuis->id }}">

        <label class="flex-1 min-w-0 flex items-center gap-3 bg-white border-2 border-dashed border-slate-300 hover:border-blue-400 rounded-xl px-4 py-3 cursor-pointer transition">
            <span class="text-xl">⬆️</span>
            <span class="min-w-0 text-sm text-slate-600 truncate" data-nama-file>Pilih file (boleh lebih dari satu, maks. 20 MB per file)</span>
            <input type="file" name="lampiran[]" multiple required class="hidden"
                   accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.txt,.jpg,.jpeg,.png,.gif,.zip,.rar,.mp4,.mov"
                   onchange="var n=this.files.length;this.closest('label').querySelector('[data-nama-file]').textContent=n===0?'Pilih file (boleh lebih dari satu, maks. 20 MB per file)':(n===1?this.files[0].name:n+' file dipilih')">
        </label>

        <button type="submit"
                class="inline-flex items-center justify-center gap-2 text-sm font-bold text-white bg-gradient-to-r from-[#1a3266] to-[#315da8] px-5 py-3 rounded-xl shadow-md hover:-translate-y-0.5 transition">
            Unggah
        </button>
    </form>
    @endif

    @foreach ($galatFile as $pesan)
        <p class="mt-2 text-sm font-semibold text-red-600">{{ $pesan }}</p>
    @endforeach
</div>