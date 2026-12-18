@extends('layouts.app')
@section('title', 'Kirim File Asesmen - Konekta')
@section('page-title', 'Kirim File Asesmen')

@section('content')
    <div class="w-full max-w-none px-1 md:px-4 xl:px-8">

        @if ($pengampuList->isEmpty())
            <div class="bg-white rounded-3xl border border-amber-100 shadow-sm p-8 text-center animate-fade-up">
                <div class="w-14 h-14 mx-auto rounded-2xl bg-amber-50 text-amber-500 flex items-center justify-center mb-4">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
                </div>
                <p class="text-base text-slate-600">
                    Kamu belum jadi pengampu di kelas manapun. Buat atau gabung kelas dulu lewat menu <span class="font-semibold">Kelola Kelas</span>.
                </p>
            </div>
        @else
            <form method="POST" action="{{ route('guru.kuis.store-file') }}" class="space-y-6" id="form-file" enctype="multipart/form-data">
                @csrf

                <input type="hidden" name="jenis" value="{{ old('jenis', $jenis ?? 'formatif') }}">

                {{-- ============ HERO ============ --}}
                @php $sumatif = ($jenis ?? 'formatif') === 'sumatif'; @endphp
                <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#142b5c] via-[#1a3975] to-[#2b5aa4] px-6 py-8 md:px-10 md:py-10 shadow-lg shadow-blue-900/15 animate-fade-up">
                    <div class="absolute -right-10 -top-14 w-52 h-52 rounded-full bg-white/10"></div>
                    <div class="absolute right-24 -bottom-16 w-32 h-32 rounded-full bg-white/10"></div>
                    <div class="absolute inset-0 opacity-[.1]" style="background-image: radial-gradient(circle, #fff 1px, transparent 1px); background-size: 16px 16px;"></div>

                    <div class="relative flex items-center gap-4">
                        <div class="w-14 h-14 shrink-0 rounded-2xl bg-white/15 border border-white/20 backdrop-blur-sm text-white flex items-center justify-center text-3xl">📎</div>
                        <div class="min-w-0">
                            <span class="inline-flex items-center gap-1.5 text-base font-semibold text-white/90 bg-white/15 border border-white/10 px-2.5 py-1 rounded-full mb-2">
                                <span class="w-1.5 h-1.5 rounded-full {{ $sumatif ? 'bg-amber-300' : 'bg-emerald-300' }}"></span>
                                Asesmen {{ ucfirst($jenis ?? 'formatif') }}
                            </span>
                            <h2 class="text-2xl md:text-4xl font-bold text-white leading-tight">Kirim File Asesmen</h2>
                            <p class="text-base text-blue-100/80 mt-0.5">Kirim soal dalam bentuk file (PDF, Word, dll.) tanpa menyusun soal di aplikasi.</p>
                            <a href="{{ route('guru.kuis.create', ['pengampu' => $pengampuTerpilih ?: null, 'jenis' => $jenis ?? 'formatif']) }}"
                               class="inline-flex items-center gap-1.5 mt-3 text-sm font-semibold text-white/90 bg-white/10 border border-white/20 px-3.5 py-1.5 rounded-full hover:bg-white/20 transition">
                                📝 Mau buat soal di aplikasi? Klik di sini
                            </a>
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

                {{-- ============ INFO ============ --}}
                <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6 md:p-9 animate-fade-up stagger-1">
                    <div class="flex items-center gap-3 mb-5">
                        <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-[#1a3266] to-[#315da8] text-white flex items-center justify-center shadow-sm">
                            <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                        </span>
                        <div>
                            <h3 class="font-semibold text-slate-800 leading-tight">Informasi Asesmen</h3>
                            <p class="text-base text-slate-400">Judul dan kelas tujuan</p>
                        </div>
                    </div>

                    <div class="space-y-5">
                        <div>
                            <label class="block text-base font-medium text-slate-700 mb-1.5">Judul Asesmen</label>
                            <input type="text" name="judul" value="{{ old('judul') }}" required placeholder="Contoh: Lembar Soal Jaringan Dasar Bab 1"
                                class="w-full border border-slate-200 bg-slate-50/60 rounded-xl px-4 py-3.5 text-lg text-slate-800 placeholder:text-slate-400
                                       focus:outline-none focus:bg-white focus:border-blue-300 focus:ring-4 focus:ring-blue-100 transition">
                        </div>

                        <div>
                            <label class="block text-base font-medium text-slate-700 mb-1.5">Kelas &amp; Mapel</label>
                            <div class="relative">
                                <select name="pengampu_id" required
                                    class="w-full appearance-none border border-slate-200 bg-slate-50/60 rounded-xl pl-4 pr-10 py-3.5 text-lg text-slate-800
                                           focus:outline-none focus:bg-white focus:border-blue-300 focus:ring-4 focus:ring-blue-100 transition cursor-pointer">
                                    @foreach ($pengampuList as $p)
                                        <option value="{{ $p->id }}" @selected((int) old('pengampu_id', $pengampuTerpilih ?? 0) === $p->id)>{{ $p->kelas->nama_kelas }} ({{ $p->kelas->kode_kelas }}) &mdash; {{ $p->mapel->nama_mapel }}</option>
                                    @endforeach
                                </select>
                                <svg class="w-4 h-4 text-slate-400 absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ============ FILE ============ --}}
                <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6 md:p-9 animate-fade-up stagger-2">
                    <div class="flex items-center gap-3 mb-5">
                        <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-sky-400 to-blue-600 text-white flex items-center justify-center text-lg shadow-sm">📎</span>
                        <div>
                            <h3 class="font-semibold text-slate-800 leading-tight">File Asesmen</h3>
                            <p class="text-base text-slate-400">Siswa bisa membuka dan mengunduh file ini. Tidak ada durasi dan penilaian otomatis.</p>
                        </div>
                    </div>

                    <label for="input-lampiran"
                           class="flex flex-col items-center justify-center gap-1.5 text-center border-2 border-dashed border-slate-300 hover:border-blue-400 hover:bg-blue-50/40 rounded-2xl px-4 py-9 cursor-pointer transition">
                        <span class="text-3xl">⬆️</span>
                        <span class="text-lg font-semibold text-slate-700">Klik untuk memilih file</span>
                        <span class="text-base text-slate-400">PDF, Word, PowerPoint, Excel, gambar, ZIP, atau video &middot; maks. 20 MB per file</span>
                    </label>
                    <input type="file" id="input-lampiran" name="lampiran[]" multiple class="hidden"
                           accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.txt,.jpg,.jpeg,.png,.gif,.zip,.rar,.mp4,.mov">

                    <div id="daftar-lampiran" class="mt-4 space-y-2"></div>

                    @if ($errors->has('lampiran') || $errors->has('lampiran.*'))
                        @foreach (collect($errors->get('lampiran'))->merge(collect($errors->get('lampiran.*'))->flatten())->unique() as $pesan)
                            <p class="mt-2 text-base font-semibold text-red-600">{{ $pesan }}</p>
                        @endforeach
                    @endif
                </div>

                {{-- ============ AKSI ============ --}}
                <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-4 md:p-5 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-3">
                    <a href="{{ ! empty($pengampuTerpilih) ? route('guru.kelas.show', [$pengampuTerpilih, 'tab' => ($jenis ?? 'formatif')]) : route('guru.kuis.index') }}"
                        class="text-center px-6 py-3 rounded-xl border border-slate-200 text-slate-600 text-base font-medium hover:bg-slate-50 hover:border-slate-300 transition">
                        Batal
                    </a>
                    <button type="submit"
                        class="inline-flex items-center justify-center gap-2 bg-gradient-to-r from-[#1a3266] to-[#315da8] text-white px-7 py-3 rounded-xl font-semibold text-base
                               shadow-lg shadow-blue-900/20 hover:shadow-xl hover:shadow-blue-900/30 hover:-translate-y-0.5 active:scale-95 transition-all duration-200">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"/></svg>
                        Kirim ke Siswa
                    </button>
                </div>
            </form>
        @endif
    </div>

    {{-- pilih & kelola file sebelum dikirim --}}
    <script>
        (function () {
            const form = document.getElementById('form-file');
            const input = document.getElementById('input-lampiran');
            const daftar = document.getElementById('daftar-lampiran');
            if (!form || !input) return;

            let berkas = [];

            const ikon = (nama) => {
                const e = (nama.split('.').pop() || '').toLowerCase();
                if (e === 'pdf') return '📕';
                if (['doc', 'docx'].includes(e)) return '📘';
                if (['ppt', 'pptx'].includes(e)) return '📙';
                if (['xls', 'xlsx'].includes(e)) return '📗';
                if (['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(e)) return '🖼️';
                if (['mp4', 'mov', 'avi'].includes(e)) return '🎞️';
                if (['zip', 'rar'].includes(e)) return '🗜️';
                return '📎';
            };

            const ukuran = (b) => b >= 1048576 ? (b / 1048576).toFixed(1) + ' MB' : b >= 1024 ? (b / 1024).toFixed(1) + ' KB' : b + ' B';

            function sinkron() {
                const dt = new DataTransfer();
                berkas.forEach((f) => dt.items.add(f));
                input.files = dt.files;

                daftar.innerHTML = '';
                berkas.forEach((f, i) => {
                    const baris = document.createElement('div');
                    baris.className = 'flex items-center gap-3 bg-slate-50 border border-slate-100 rounded-xl px-4 py-3';

                    const ic = document.createElement('span');
                    ic.className = 'text-2xl shrink-0';
                    ic.textContent = ikon(f.name);

                    const info = document.createElement('div');
                    info.className = 'min-w-0 flex-1';
                    const nama = document.createElement('p');
                    nama.className = 'text-base font-semibold text-slate-800 truncate';
                    nama.textContent = f.name;
                    const uk = document.createElement('p');
                    uk.className = 'text-sm ' + (f.size > 20971520 ? 'text-red-600 font-semibold' : 'text-slate-400');
                    uk.textContent = ukuran(f.size) + (f.size > 20971520 ? ' (melebihi 20 MB)' : '');
                    info.append(nama, uk);

                    const hapus = document.createElement('button');
                    hapus.type = 'button';
                    hapus.className = 'text-sm font-semibold text-red-500 bg-red-50 border border-red-100 px-3 py-1.5 rounded-lg hover:bg-red-500 hover:text-white transition';
                    hapus.textContent = 'Hapus';
                    hapus.addEventListener('click', () => { berkas.splice(i, 1); sinkron(); });

                    baris.append(ic, info, hapus);
                    daftar.appendChild(baris);
                });
            }

            input.addEventListener('change', () => {
                Array.from(input.files).forEach((f) => {
                    const sudah = berkas.some((b) => b.name === f.name && b.size === f.size && b.lastModified === f.lastModified);
                    if (!sudah) berkas.push(f);
                });
                sinkron();
            });

            // input file disembunyikan, jadi `required` bawaan browser tidak bisa dipakai
            form.addEventListener('submit', (e) => {
                if (berkas.length === 0) {
                    e.preventDefault();
                    alert('Pilih minimal satu file dulu.');
                }
            });
        })();
    </script>
@endsection
