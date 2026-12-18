@extends('layouts.app')
@section('title', isset($kuis) ? 'Edit Asesmen - Konekta' : 'Kuis Baru - Konekta')
@section('page-title', isset($kuis) ? 'Edit Asesmen' : 'Kuis Baru')

@section('content')
    @php
        $edit = isset($kuis);
        $terkunci = $terkunci ?? false;
        $jumlahHasil = $jumlahHasil ?? 0;

        // isi awal daftar soal: input lama (kalau validasi gagal) > data dari database (edit) > kosong
        $soalForm = is_array(old('soal')) ? array_values(old('soal')) : ($soalAwal ?? []);
    @endphp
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
            <form method="POST" action="{{ $edit ? route('guru.kuis.update', $kuis) : route('guru.kuis.store') }}" class="space-y-6" id="form-kuis">
                @csrf
                @if ($edit)
                    @method('PUT')
                @endif

                <input type="hidden" name="jenis" value="{{ old('jenis', $jenis ?? 'formatif') }}">

                {{-- ============ HERO ============ --}}
                @php $sumatif = ($jenis ?? 'formatif') === 'sumatif'; @endphp
                <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#142b5c] via-[#1a3975] to-[#2b5aa4] px-6 py-8 md:px-10 md:py-10 shadow-lg shadow-blue-900/15 animate-fade-up">
                    <div class="absolute -right-10 -top-14 w-52 h-52 rounded-full bg-white/10"></div>
                    <div class="absolute right-24 -bottom-16 w-32 h-32 rounded-full bg-white/10"></div>
                    <div class="absolute inset-0 opacity-[.1]" style="background-image: radial-gradient(circle, #fff 1px, transparent 1px); background-size: 16px 16px;"></div>

                    <div class="relative flex items-center gap-4">
                        <div class="w-14 h-14 shrink-0 rounded-2xl bg-white/15 border border-white/20 backdrop-blur-sm text-white flex items-center justify-center">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z"/></svg>
                        </div>
                        <div class="min-w-0">
                            <span class="inline-flex items-center gap-1.5 text-base font-semibold text-white/90 bg-white/15 border border-white/10 px-2.5 py-1 rounded-full mb-2">
                                <span class="w-1.5 h-1.5 rounded-full {{ $sumatif ? 'bg-amber-300' : 'bg-emerald-300' }}"></span>
                                Asesmen {{ ucfirst($jenis ?? 'formatif') }}
                            </span>
                            <h2 class="text-2xl md:text-4xl font-bold text-white leading-tight">{{ $edit ? 'Edit Asesmen' : 'Buat Kuis Baru' }}</h2>
                            <p class="text-base text-blue-100/80 mt-0.5">
                                {{ $edit
                                    ? 'Ubah judul, durasi, atau soal. Perubahan langsung berlaku untuk siswa.'
                                    : 'Susun soal pilihan ganda, essay, atau benar/salah untuk siswa di kelasmu.' }}
                            </p>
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

                {{-- ============ INFO KUIS ============ --}}
                <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6 md:p-9 animate-fade-up stagger-1">
                    <div class="flex items-center gap-3 mb-5">
                        <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-[#1a3266] to-[#315da8] text-white flex items-center justify-center shadow-sm">
                            <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                        </span>
                        <div>
                            <h3 class="font-semibold text-slate-800 leading-tight">Informasi Kuis</h3>
                            <p class="text-base text-slate-400">Judul, kelas, dan lama pengerjaan</p>
                        </div>
                    </div>

                    <div class="space-y-5">
                        <div>
                            <label class="block text-base font-medium text-slate-700 mb-1.5">Judul Kuis</label>
                            <input type="text" name="judul" value="{{ old('judul', $kuis->judul ?? '') }}" required placeholder="Contoh: Kuis Jaringan Dasar Bab 1"
                                class="w-full border border-slate-200 bg-slate-50/60 rounded-xl px-4 py-3.5 text-lg text-slate-800 placeholder:text-slate-400
                                       focus:outline-none focus:bg-white focus:border-blue-300 focus:ring-4 focus:ring-blue-100 transition">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                            <div class="sm:col-span-2">
                                <label class="block text-base font-medium text-slate-700 mb-1.5">Kelas &amp; Mapel</label>
                                <div class="relative">
                                    <select name="pengampu_id" required @disabled($terkunci)
                                        class="w-full appearance-none border border-slate-200 bg-slate-50/60 rounded-xl pl-4 pr-10 py-3.5 text-lg text-slate-800
                                               focus:outline-none focus:bg-white focus:border-blue-300 focus:ring-4 focus:ring-blue-100 transition cursor-pointer">
                                        @foreach ($pengampuList as $p)
                                            <option value="{{ $p->id }}" @selected((int) old('pengampu_id', $pengampuTerpilih ?? 0) === $p->id)>{{ $p->kelas->nama_kelas }} ({{ $p->kelas->kode_kelas }}) &mdash; {{ $p->mapel->nama_mapel }}</option>
                                        @endforeach
                                    </select>
                                    <svg class="w-4 h-4 text-slate-400 absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                                </div>
                            </div>

                            <div>
                                <label class="block text-base font-medium text-slate-700 mb-1.5">Durasi</label>
                                <div class="relative">
                                    <input type="number" name="durasi_menit" value="{{ old('durasi_menit', $kuis->durasi_menit ?? 30) }}" required min="1"
                                        class="w-full border border-slate-200 bg-slate-50/60 rounded-xl pl-4 pr-16 py-3.5 text-lg text-slate-800
                                               focus:outline-none focus:bg-white focus:border-blue-300 focus:ring-4 focus:ring-blue-100 transition">
                                    <span class="absolute right-4 top-1/2 -translate-y-1/2 text-base font-medium text-slate-400 pointer-events-none">menit</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                @if ($terkunci)
                    {{-- ============ SOAL DIKUNCI ============ --}}
                    <div class="flex items-start gap-3 rounded-3xl border border-amber-200 bg-amber-50 px-6 py-5 animate-fade-up">
                        <span class="w-10 h-10 shrink-0 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                        </span>
                        <div class="text-base text-amber-900 leading-relaxed">
                            <p class="font-semibold">Soal dikunci karena sudah ada {{ $jumlahHasil }} siswa yang mengerjakan.</p>
                            <p class="text-sm text-amber-800/90 mt-1">
                                Soal, kunci jawaban, dan skor tidak bisa diubah supaya nilai yang sudah masuk tetap sah.
                                Kamu masih bisa mengubah <strong>judul</strong> dan <strong>durasi</strong> di atas.
                                <a href="{{ route('guru.kuis.show', $kuis) }}" class="font-semibold underline hover:text-amber-950">Lihat soal</a>
                            </p>
                        </div>
                    </div>
                @else
                {{-- ============ DAFTAR SOAL ============ --}}
                <div class="flex items-center justify-between px-1 pt-2">
                    <div class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-blue-500 to-indigo-600 text-white flex items-center justify-center shadow-sm">
                            <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 6.75h12M8.25 12h12m-12 5.25h12M3.75 6.75h.007v.008H3.75V6.75zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zM3.75 12h.007v.008H3.75V12zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm-.375 5.25h.007v.008H3.75v-.008zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/></svg>
                        </span>
                        <div>
                            <h3 class="font-semibold text-slate-800 leading-tight">Daftar Soal</h3>
                            <p class="text-base text-slate-400">Pilih tipe &amp; skor di setiap nomor</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-base font-semibold text-blue-700 bg-blue-50 border border-blue-100 px-3 py-1.5 rounded-full">
                            <span id="jumlah-soal">1</span> soal
                        </span>
                        <span class="text-base font-semibold text-emerald-700 bg-emerald-50 border border-emerald-100 px-3 py-1.5 rounded-full">
                            <span id="total-skor">0</span> poin
                        </span>
                    </div>
                </div>

                <div id="daftar-soal" class="space-y-5"></div>

                <button type="button" onclick="tambahSoal()"
                    class="group w-full flex items-center justify-center gap-2 border-2 border-dashed border-blue-200 bg-blue-50/30 text-blue-600 rounded-3xl py-4 text-base font-semibold
                           hover:bg-blue-50 hover:border-blue-400 hover:-translate-y-0.5 transition-all duration-300 active:scale-[.99]">
                    <span class="w-7 h-7 rounded-full bg-blue-600 text-white flex items-center justify-center group-hover:rotate-90 transition-transform duration-300">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                    </span>
                    Tambah Soal
                </button>
                @endif

                {{-- ============ AKSI ============ --}}
                <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-4 md:p-5 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-3">
                    <a href="{{ $edit ? route('guru.kuis.show', $kuis) : (! empty($pengampuTerpilih) ? route('guru.kelas.show', [$pengampuTerpilih, 'tab' => ($jenis ?? 'formatif')]) : route('guru.kuis.index')) }}"
                        class="text-center px-6 py-3 rounded-xl border border-slate-200 text-slate-600 text-base font-medium hover:bg-slate-50 hover:border-slate-300 transition">
                        Batal
                    </a>
                    <button type="submit"
                        class="inline-flex items-center justify-center gap-2 bg-gradient-to-r from-[#1a3266] to-[#315da8] text-white px-7 py-3 rounded-xl font-semibold text-base
                               shadow-lg shadow-blue-900/20 hover:shadow-xl hover:shadow-blue-900/30 hover:-translate-y-0.5 active:scale-95 transition-all duration-200">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                        {{ $edit ? 'Simpan Perubahan' : 'Simpan Kuis' }}
                    </button>
                </div>
            </form>
        @endif
    </div>

    {{-- ============ TEMPLATE SOAL ============ --}}
    <template id="template-soal">
        <div class="soal-block bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden animate-fade-up" data-tipe="pilgan">
            {{-- header: nomor, tipe, skor, hapus --}}
            <div class="flex flex-col gap-4 px-5 md:px-8 py-4 bg-gradient-to-r from-slate-50 to-white border-b border-slate-100 xl:flex-row xl:items-center xl:justify-between">
                <div class="flex items-center gap-3">
                    <span class="soal-angka w-11 h-11 rounded-full bg-gradient-to-br from-[#1a3266] to-[#315da8] text-white text-lg font-bold flex items-center justify-center shadow-sm">1</span>
                    <p class="font-bold text-slate-800 text-xl soal-nomor">Soal 1</p>
                </div>

                <div class="flex flex-wrap items-center gap-x-6 gap-y-3">
                    {{-- pilihan tipe --}}
                    <div class="flex items-center gap-2">
                        <span class="text-sm font-semibold text-slate-500">Tipe</span>
                        <input type="hidden" name="__NAME__[tipe]" class="input-tipe" value="pilgan">
                        <div class="inline-flex rounded-xl bg-slate-100 p-1">
                            <button type="button" data-tipe="pilgan" onclick="gantiTipe(this)" class="btn-tipe px-4 py-2 rounded-lg text-base font-semibold transition">Pilgan</button>
                            <button type="button" data-tipe="essay" onclick="gantiTipe(this)" class="btn-tipe px-4 py-2 rounded-lg text-base font-semibold transition">Essay</button>
                            <button type="button" data-tipe="benar_salah" onclick="gantiTipe(this)" class="btn-tipe px-4 py-2 rounded-lg text-base font-semibold transition">Benar/Salah</button>
                        </div>
                    </div>

                    {{-- pilihan skor --}}
                    <div class="flex items-center gap-2">
                        <span class="text-sm font-semibold text-slate-500">Skor</span>
                        <div class="inline-flex rounded-xl bg-slate-100 p-1">
                            @foreach ([0.5, 1, 2, 2.5, 5, 10] as $s)
                                <button type="button" data-skor="{{ $s }}" onclick="pilihSkor(this)" class="btn-skor px-3 py-2 rounded-lg text-base font-semibold transition">{{ $s }}</button>
                            @endforeach
                        </div>
                        <input type="number" name="__NAME__[skor]" value="1" min="0.01" max="100" step="any" inputmode="decimal" required oninput="sinkronSkor(this)"
                            class="input-skor w-24 border border-slate-200 bg-white rounded-xl px-3 py-2.5 text-base font-semibold text-center text-slate-800
                                   focus:outline-none focus:border-blue-300 focus:ring-4 focus:ring-blue-100 transition" title="Skor custom">
                    </div>

                    <button type="button" onclick="hapusSoal(this)"
                        class="btn-hapus inline-flex items-center gap-1.5 text-sm font-semibold text-red-500 bg-red-50 hover:bg-red-500 hover:text-white px-4 py-2.5 rounded-xl transition active:scale-95">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                        Hapus
                    </button>
                </div>
            </div>

            <div class="p-5 md:p-8">
                <textarea name="__NAME__[pertanyaan]" rows="3" required placeholder="Tulis pertanyaan..."
                    class="w-full border border-slate-200 bg-slate-50/60 rounded-2xl px-5 py-4 mb-6 text-lg text-slate-800 placeholder:text-slate-400 resize-y
                           focus:outline-none focus:bg-white focus:border-blue-300 focus:ring-4 focus:ring-blue-100 transition"></textarea>

                {{-- ===== PILIHAN GANDA ===== --}}
                <div class="panel-tipe" data-panel="pilgan">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach (['A','B','C','D'] as $huruf)
                            <div class="opsi flex items-center gap-3 rounded-2xl border border-slate-200 bg-white p-2.5 transition-all duration-200">
                                <label class="shrink-0 cursor-pointer" title="Tandai sebagai jawaban benar">
                                    <input type="radio" name="__NAME__[jawaban_benar]" value="{{ $huruf }}" required class="opsi-radio sr-only">
                                    <span class="opsi-bubble w-12 h-12 rounded-xl bg-slate-100 text-slate-500 font-bold text-lg flex items-center justify-center transition-all duration-200 hover:bg-emerald-100 hover:text-emerald-600">
                                        <span class="opsi-huruf">{{ $huruf }}</span>
                                        <svg class="opsi-cek hidden w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                    </span>
                                </label>
                                <input type="text" name="__NAME__[opsi][{{ $huruf }}]" required placeholder="Opsi {{ $huruf }}"
                                    class="min-w-0 flex-1 bg-transparent px-1 py-2.5 text-lg text-slate-800 placeholder:text-slate-400 focus:outline-none">
                            </div>
                        @endforeach
                    </div>
                    <p class="flex items-center gap-2 text-sm text-slate-400 mt-5">
                        <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"/></svg>
                        Klik kotak huruf di samping opsi yang merupakan jawaban benar.
                    </p>
                </div>

                {{-- ===== ESSAY ===== --}}
                <div class="panel-tipe hidden" data-panel="essay">
                    <div class="flex items-start gap-3 rounded-2xl bg-emerald-50 border border-emerald-100 px-4 py-3 mb-5">
                        <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z"/></svg>
                        <p class="text-sm text-emerald-800 leading-relaxed">
                            Essay <strong>dinilai otomatis</strong> dari kata kunci. Skor didapat = skor soal &times; (kata kunci yang disebut siswa &divide; seluruh kata kunci).
                        </p>
                    </div>

                    <label class="block text-base font-semibold text-slate-700 mb-2">Kunci jawaban</label>
                    <textarea name="__NAME__[kunci_jawaban]" rows="3" required disabled maxlength="5000" placeholder="Tulis jawaban yang benar. Siswa juga akan melihat ini saat melihat hasilnya."
                        class="w-full border border-slate-200 bg-slate-50/60 rounded-2xl px-5 py-4 text-lg text-slate-800 placeholder:text-slate-400 resize-y
                               focus:outline-none focus:bg-white focus:border-blue-300 focus:ring-4 focus:ring-blue-100 transition"></textarea>

                    <label class="block text-base font-semibold text-slate-700 mt-5 mb-2">Kata kunci penilaian <span class="font-normal text-slate-400">(disarankan)</span></label>
                    <input type="text" name="__NAME__[kata_kunci]" disabled maxlength="1000" placeholder="router, alamat ip, gateway/gerbang"
                        class="w-full border border-slate-200 bg-slate-50/60 rounded-2xl px-5 py-3.5 text-lg text-slate-800 placeholder:text-slate-400
                               focus:outline-none focus:bg-white focus:border-blue-300 focus:ring-4 focus:ring-blue-100 transition">
                    <ul class="text-sm text-slate-400 mt-3 space-y-1 list-disc pl-5">
                        <li>Pisahkan dengan koma. Contoh: <span class="font-mono text-slate-500">router, alamat ip, gateway</span></li>
                        <li>Tulis sinonim dengan garis miring: <span class="font-mono text-slate-500">gateway/gerbang</span> (salah satu cukup)</li>
                        <li>Frasa seperti <span class="font-mono text-slate-500">alamat ip</span> dianggap terpenuhi bila semua katanya disebut.</li>
                        <li>Kosongkan jika ingin kata kunci diambil otomatis dari kunci jawaban.</li>
                    </ul>
                </div>

                {{-- ===== BENAR / SALAH ===== --}}
                <div class="panel-tipe hidden" data-panel="benar_salah">
                    <p class="text-base font-semibold text-slate-700 mb-3">Jawaban yang benar:</p>
                    <div class="grid grid-cols-2 gap-4 max-w-2xl">
                        @foreach (['Benar' => 'Benar', 'Salah' => 'Salah'] as $nilai => $label)
                            <label class="bs-opsi cursor-pointer">
                                <input type="radio" name="__NAME__[jawaban_benar]" value="{{ $nilai }}" disabled class="bs-radio sr-only">
                                <span class="bs-kotak flex items-center justify-center gap-2 rounded-2xl border-2 border-slate-200 bg-white py-5 text-xl font-bold text-slate-500 transition-all duration-200 hover:border-slate-300" data-nilai="{{ $nilai }}">
                                    {{ $label }}
                                </span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </template>

    <style>
        /* opsi pilgan yang dipilih sebagai jawaban benar */
        .opsi:has(.opsi-radio:checked) {
            border-color: #34d399;
            background: #ecfdf5;
            box-shadow: 0 0 0 4px rgba(52, 211, 153, .15);
        }
        .opsi:has(.opsi-radio:focus-visible) {
            border-color: #60a5fa;
            box-shadow: 0 0 0 4px rgba(96, 165, 250, .2);
        }
        .opsi-radio:checked + .opsi-bubble { background: #10b981; color: #fff; }
        .opsi-radio:checked + .opsi-bubble .opsi-huruf { display: none; }
        .opsi-radio:checked + .opsi-bubble .opsi-cek { display: block; }

        /* benar / salah */
        .bs-radio:checked + .bs-kotak[data-nilai="Benar"] { border-color: #10b981; background: #ecfdf5; color: #059669; box-shadow: 0 0 0 4px rgba(52, 211, 153, .15); }
        .bs-radio:checked + .bs-kotak[data-nilai="Salah"] { border-color: #f43f5e; background: #fff1f2; color: #e11d48; box-shadow: 0 0 0 4px rgba(244, 63, 94, .12); }
        .bs-radio:focus-visible + .bs-kotak { box-shadow: 0 0 0 4px rgba(96, 165, 250, .25); }

        /* tombol segmented (tipe & skor) */
        .btn-tipe, .btn-skor { color: #64748b; }
        .btn-tipe:hover, .btn-skor:hover { color: #1a3266; }
        .btn-tipe.aktif, .btn-skor.aktif { background: #fff; color: #1a3266; box-shadow: 0 1px 3px rgba(15, 23, 42, .15); }
    </style>

    <script>
        let jumlahSoal = 0;

        function tambahSoal(fokus = true, data = null) {
            const template = document.getElementById('template-soal').innerHTML;
            const html = template.replaceAll('__NAME__', `soal[${jumlahSoal}]`);

            const wrapper = document.createElement('div');
            wrapper.innerHTML = html;
            const blok = wrapper.firstElementChild;
            document.getElementById('daftar-soal').appendChild(blok);

            jumlahSoal++;
            terapkanTipe(blok, 'pilgan');
            sinkronSkor(blok.querySelector('.input-skor'));
            if (data) isiSoal(blok, data);
            renomorSoal();

            if (fokus) {
                blok.scrollIntoView({ behavior: 'smooth', block: 'center' });
                const ta = blok.querySelector('textarea');
                if (ta) ta.focus({ preventScroll: true });
            }
        }

        // isi satu blok soal dari data (dipakai saat edit, dan saat form dikembalikan setelah validasi gagal)
        function isiSoal(blok, d) {
            const tipe = ['pilgan', 'essay', 'benar_salah'].includes(d.tipe) ? d.tipe : 'pilgan';
            terapkanTipe(blok, tipe);

            const isi = (selektor, nilai) => {
                const el = blok.querySelector(selektor);
                if (el && nilai !== null && nilai !== undefined) el.value = nilai;
            };

            isi('[name$="[pertanyaan]"]', d.pertanyaan);
            isi('.input-skor', d.skor);
            ['A', 'B', 'C', 'D'].forEach(h => isi(`[name$="[opsi][${h}]"]`, d.opsi ? d.opsi[h] : ''));
            isi('[name$="[kunci_jawaban]"]', d.kunci_jawaban);
            isi('[name$="[kata_kunci]"]', d.kata_kunci);

            if (d.jawaban_benar) {
                const panel = blok.querySelector(`.panel-tipe[data-panel="${tipe}"]`);
                const radio = panel && Array.from(panel.querySelectorAll('input[type="radio"]'))
                    .find(r => r.value === d.jawaban_benar);
                if (radio) radio.checked = true;
            }

            sinkronSkor(blok.querySelector('.input-skor'));
        }

        function hapusSoal(tombol) {
            tombol.closest('.soal-block').remove();
            renomorSoal();
        }

        // ---------- tipe soal ----------
        function gantiTipe(tombol) {
            terapkanTipe(tombol.closest('.soal-block'), tombol.dataset.tipe);
        }

        function terapkanTipe(blok, tipe) {
            blok.dataset.tipe = tipe;
            blok.querySelector('.input-tipe').value = tipe;

            blok.querySelectorAll('.btn-tipe').forEach(b => {
                b.classList.toggle('aktif', b.dataset.tipe === tipe);
            });

            // tampilkan panel yang sesuai; input di panel lain di-disable
            // supaya tidak ikut validasi (required) dan tidak ikut terkirim
            blok.querySelectorAll('.panel-tipe').forEach(panel => {
                const aktif = panel.dataset.panel === tipe;
                panel.classList.toggle('hidden', !aktif);
                panel.querySelectorAll('input, textarea').forEach(el => {
                    el.disabled = !aktif;
                    if (el.dataset.wajib === undefined) {
                        el.dataset.wajib = el.required ? '1' : '0';
                    }
                    el.required = aktif && el.dataset.wajib === '1';
                });
            });

            // benar/salah wajib pilih salah satu
            if (tipe === 'benar_salah') {
                blok.querySelectorAll('.bs-radio').forEach(r => r.required = true);
            }
        }

        // ---------- skor ----------
        function pilihSkor(tombol) {
            const blok = tombol.closest('.soal-block');
            const input = blok.querySelector('.input-skor');
            input.value = tombol.dataset.skor;
            sinkronSkor(input);
        }

        function sinkronSkor(input) {
            const blok = input.closest('.soal-block');
            blok.querySelectorAll('.btn-skor').forEach(b => {
                b.classList.toggle('aktif', input.value !== '' && parseFloat(b.dataset.skor) === parseFloat(input.value));
            });
            hitungTotalSkor();
        }

        function hitungTotalSkor() {
            let total = 0;
            document.querySelectorAll('.input-skor').forEach(i => {
                total += parseFloat(i.value) || 0;
            });
            const el = document.getElementById('total-skor');
            // dibulatkan 2 desimal supaya 0.1 + 0.2 tidak tampil 0.30000000000000004
            if (el) el.textContent = Math.round(total * 100) / 100;
        }

        function renomorSoal() {
            const blok = document.querySelectorAll('.soal-block');

            blok.forEach((el, i) => {
                el.querySelector('.soal-nomor').textContent = `Soal ${i + 1}`;
                el.querySelector('.soal-angka').textContent = i + 1;
                // soal terakhir yang tersisa tidak bisa dihapus
                el.querySelector('.btn-hapus').classList.toggle('hidden', blok.length === 1);
            });

            const penghitung = document.getElementById('jumlah-soal');
            if (penghitung) penghitung.textContent = blok.length;
            hitungTotalSkor();
        }

        // isi awal: soal dari database (edit) / input lama (validasi gagal); kalau kosong, munculkan 1 soal
        // (tidak ada daftar soal sama sekali kalau asesmen sedang dikunci)
        const soalAwal = @json($soalForm);

        if (document.getElementById('daftar-soal')) {
            if (soalAwal.length) {
                soalAwal.forEach(d => tambahSoal(false, d));
            } else {
                tambahSoal(false);
            }
        }

        document.getElementById('form-kuis').addEventListener('submit', function (e) {
            if (document.getElementById('daftar-soal') && document.querySelectorAll('.soal-block').length === 0) {
                e.preventDefault();
                alert('Tambahkan minimal 1 soal dulu.');
            }
        });
    </script>
@endsection