@extends('layouts.app')
@section('title', 'Diskusi - Konekta')
@section('page-title', 'Ruang Diskusi')

@section('content')

    {{-- ========================================================= --}}
    {{-- HERO HEADER --}}
    {{-- ========================================================= --}}
    <div class="relative overflow-hidden rounded-[26px] mb-7
                bg-gradient-to-br from-[#142b5c] via-[#1a3975] to-[#2b5aa4]
                px-6 py-7 md:px-8 md:py-8
                shadow-xl shadow-blue-950/10
                animate-fade-up">

        <div class="absolute -right-16 -top-20 w-64 h-64 rounded-full bg-white/10"></div>
        <div class="absolute right-20 -bottom-24 w-48 h-48 rounded-full bg-blue-300/10"></div>
        <div class="absolute left-1/2 -top-20 w-32 h-32 rounded-full bg-white/5"></div>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
            <div class="flex items-center gap-4 min-w-0">
                <div class="w-14 h-14 shrink-0 rounded-2xl bg-white/10 border border-white/10 flex items-center justify-center text-2xl">
                    💬
                </div>

                <div class="min-w-0">
                    <div class="inline-flex items-center gap-2 bg-white/10 border border-white/10 text-blue-100 text-xs font-medium px-3 py-1.5 rounded-full mb-3">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                        Ruang Diskusi
                    </div>

                    <h2 class="text-2xl md:text-3xl font-bold text-white tracking-tight truncate">
                        {{ $kelas->nama_kelas }}
                    </h2>

                    <p class="text-blue-100/80 text-sm md:text-base mt-2 max-w-xl leading-relaxed">
                        Berdiskusi, bertanya, dan berbagi informasi bersama guru dan teman sekelas.
                    </p>
                </div>
            </div>

            <div class="flex items-center">
                <div class="bg-white/10 backdrop-blur-sm border border-white/10 rounded-2xl px-5 py-4 min-w-[120px]">
                    <p class="text-blue-100/70 text-xs mb-1">Kode Kelas</p>
                    <p class="text-lg font-bold text-white tracking-widest">{{ $kelas->kode_kelas }}</p>
                </div>
            </div>
        </div>
    </div>


    {{-- CONTAINER DISKUSI DI TENGAH --}}
    <div class="max-w-4xl mx-auto w-full">

        {{-- PILIH KELAS --}}
        @if ($daftarKelasGuru->count() > 1)
            <div class="bg-white rounded-[22px] shadow-sm border border-slate-100 p-4 mb-5 animate-fade-up">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center text-lg">
                            🏫
                        </div>
                        <div>
                            <p class="font-semibold text-sm text-slate-700">Pilih Kelas Diskusi</p>
                            <p class="text-xs text-slate-400">Ganti ruang diskusi kelas</p>
                        </div>
                    </div>

                    <form method="GET" action="{{ route('diskusi.index') }}">
                        <select
                            name="kelas"
                            onchange="this.form.submit()"
                            class="w-full sm:w-auto border border-slate-200 bg-slate-50 rounded-xl px-4 py-2.5 text-sm font-medium text-slate-600
                                   focus:outline-none focus:ring-2 focus:ring-blue-200 focus:border-transparent cursor-pointer">
                            @foreach ($daftarKelasGuru as $k)
                                <option value="{{ $k->id }}" {{ $k->id === $kelas->id ? 'selected' : '' }}>
                                    {{ $k->nama_kelas }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                </div>
            </div>
        @endif


        {{-- AREA DISKUSI --}}
        <div class="bg-white rounded-[26px] shadow-sm border border-slate-100 overflow-hidden animate-fade-up">

            {{-- HEADER CHAT --}}
            <div class="flex items-center justify-between px-5 md:px-6 py-3.5 border-b border-slate-100 bg-gradient-to-r from-slate-50 to-white">
                <div class="flex items-center gap-3">
                    <div class="relative">
                        <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center text-lg">
                            💬
                        </div>
                        <span class="absolute bottom-0 right-0 w-3 h-3 bg-emerald-500 border-2 border-white rounded-full"></span>
                    </div>
                    <div>
                        <p class="font-bold text-slate-800 text-sm">Diskusi Kelas</p>
                        <p class="text-xs text-slate-400">Percakapan bersama guru dan teman</p>
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <button type="button" id="btn-menu-chat" class="dc-iconbtn" title="Menu diskusi" aria-label="Menu diskusi">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><circle cx="12" cy="5" r="1.8"/><circle cx="12" cy="12" r="1.8"/><circle cx="12" cy="19" r="1.8"/></svg>
                    </button>

                    <div class="hidden sm:flex items-center gap-2 px-3 py-1.5 rounded-full bg-emerald-50 border border-emerald-100">
                        <span class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></span>
                        <span class="text-xs font-medium text-emerald-600">Aktif</span>
                    </div>
                </div>
            </div>

            {{-- CHAT BOX --}}
            <div id="chat-box" class="bg-slate-50/70 px-4 py-4 md:px-6 md:py-5 h-[22rem] md:h-[24rem] overflow-y-auto flex flex-col gap-3">

                @foreach ($pesan as $p)
                    @php
                        $punyaSaya = $p->user_id === auth()->id();
                        $bisaHapus = $punyaSaya || auth()->user()->isGuru();
                    @endphp

                    <div class="flex {{ $punyaSaya ? 'justify-end' : 'justify-start' }}" data-pesan-id="{{ $p->id }}" @if ($bisaHapus) data-bisa-hapus="1" @endif>
                        <div class="max-w-[85%] sm:max-w-[72%]">

                            @unless ($punyaSaya)
                                <div class="flex items-center gap-2 mb-1 ml-1">
                                    <div class="w-6 h-6 rounded-full bg-blue-100 text-blue-700 flex items-center justify-center text-[10px] font-bold">
                                        {{ strtoupper(substr($p->user->name, 0, 1)) }}
                                    </div>
                                    <p class="text-xs font-semibold text-slate-600">
                                        {{ $p->user->name }}
                                        <span class="text-slate-300 font-normal">
                                            · {{ $p->user->role === 'guru' ? 'Guru' : 'Siswa' }}
                                        </span>
                                    </p>
                                </div>
                            @endunless

                            <div class="dc-bubble rounded-2xl px-4 py-2.5 text-sm leading-relaxed shadow-sm
                                        {{ $punyaSaya
                                            ? 'bg-gradient-to-br from-[#1a3266] to-[#315da8] text-white rounded-br-md'
                                            : 'bg-white text-slate-700 border border-slate-100 rounded-bl-md' }}">
                                {{ $p->pesan }}
                                @if ($bisaHapus)
                                    <button type="button" class="dc-chev" aria-label="Opsi pesan"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9l6 6 6-6"/></svg></button>
                                @endif
                            </div>

                            <p class="text-[10px] mt-1 text-slate-400 {{ $punyaSaya ? 'text-right mr-1' : 'ml-1' }}">
                                {{ $p->created_at->translatedFormat('H:i') }}
                            </p>
                        </div>
                    </div>
                @endforeach

                {{-- Tampilan kosong: selalu ada di DOM, disembunyikan/ditampilkan oleh JS --}}
                <div id="pesan-kosong" class="m-auto text-center {{ $pesan->isEmpty() ? '' : 'hidden' }}">
                    <div class="w-16 h-16 mx-auto mb-3 rounded-2xl bg-blue-50 flex items-center justify-center text-3xl animate-float">
                        💬
                    </div>
                    <p class="font-semibold text-slate-600">Belum ada diskusi</p>
                    <p class="text-sm text-slate-400 mt-1">Mulai percakapan pertama dengan teman atau guru!</p>
                </div>

            </div>

            {{-- FORM KIRIM --}}
            <div class="p-4 md:p-5 border-t border-slate-100 bg-white">
                <form id="form-kirim" method="POST" action="{{ route('diskusi.kirim') }}" class="flex items-center gap-3">
                    @csrf
                    <input type="hidden" name="kelas_id" value="{{ $kelas->id }}">

                    <div class="flex-1 relative">
                        <input
                            type="text"
                            name="pesan"
                            id="input-pesan"
                            required
                            autocomplete="off"
                            placeholder="Tulis pesan untuk diskusi..."
                            class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-3 pr-12 text-sm text-slate-700
                                   placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-200
                                   focus:border-transparent focus:bg-white transition">
                        <span class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-300 text-base">💬</span>
                    </div>

                    <button
                        type="submit"
                        id="btn-kirim"
                        class="group bg-gradient-to-br from-[#1a3266] to-[#315da8] text-white px-5 sm:px-6 py-3 rounded-2xl
                               font-semibold text-sm shadow-lg shadow-blue-900/20 hover:-translate-y-0.5 hover:shadow-xl
                               active:translate-y-0 transition-all shrink-0 disabled:opacity-50 disabled:cursor-not-allowed
                               disabled:hover:translate-y-0 flex items-center gap-2">
                        <span class="hidden sm:inline">Kirim</span>
                        <svg class="w-4 h-4 group-hover:translate-x-0.5 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M14.752 11.168l-6.518-3.77A1 1 0 006.73 8.28l1.59 4.32a1 1 0 010 .8l-1.59 4.32a1 1 0 001.504 1.13l6.518-3.77a1 1 0 000-1.732z" />
                        </svg>
                    </button>
                </form>

                <p class="text-[11px] text-slate-400 mt-2 ml-2">
                    Tekan <span class="font-semibold text-slate-500">Enter</span> untuk mengirim pesan.
                </p>
            </div>

        </div>

    </div>

    @include('diskusi._hapus-ui')

    <script>
        const kelasId = {{ $kelas->id }};
        const userId = {{ auth()->id() }};
        let idTerakhir = {{ $pesan->last()->id ?? 0 }};
        let sedangKirim = false;

        const chatBox = document.getElementById('chat-box');
        const form = document.getElementById('form-kirim');
        const input = document.getElementById('input-pesan');
        const btn = document.getElementById('btn-kirim');
        const kosongEl = document.getElementById('pesan-kosong');

        chatBox.scrollTop = chatBox.scrollHeight;

        function esc(teks) {
            return String(teks).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
        }

        function cekKosong() {
            kosongEl.classList.toggle('hidden', chatBox.querySelector('[data-pesan-id]') !== null);
        }

        function tambahBubble(p) {
            const wrap = document.createElement('div');

            wrap.className = 'flex ' + (p.punya_saya ? 'justify-end' : 'justify-start');
            wrap.dataset.pesanId = p.id;
            if (p.bisa_hapus) wrap.dataset.bisaHapus = '1';

            const initial = p.nama ? p.nama.charAt(0).toUpperCase() : '?';

            const namaLabel = p.punya_saya
                ? ''
                : `
                    <div class="flex items-center gap-2 mb-1 ml-1">
                        <div class="w-6 h-6 rounded-full bg-blue-100 text-blue-700 flex items-center justify-center text-[10px] font-bold">
                            ${esc(initial)}
                        </div>
                        <p class="text-xs font-semibold text-slate-600">
                            ${esc(p.nama)}
                            <span class="text-slate-300 font-normal">
                                · ${p.role === 'guru' ? 'Guru' : 'Siswa'}
                            </span>
                        </p>
                    </div>
                `;

            const bubbleClass = p.punya_saya
                ? 'bg-gradient-to-br from-[#1a3266] to-[#315da8] text-white rounded-br-md'
                : 'bg-white text-slate-700 border border-slate-100 rounded-bl-md';

            const waktuClass = p.punya_saya ? 'text-right mr-1' : 'ml-1';

            const chev = p.bisa_hapus
                ? '<button type="button" class="dc-chev" aria-label="Opsi pesan"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9l6 6 6-6"/></svg></button>'
                : '';

            wrap.innerHTML = `
                <div class="max-w-[85%] sm:max-w-[72%]">
                    ${namaLabel}
                    <div class="dc-bubble rounded-2xl px-4 py-2.5 text-sm leading-relaxed shadow-sm ${bubbleClass}">
                        ${esc(p.pesan)}
                        ${chev}
                    </div>
                    <p class="text-[10px] mt-1 text-slate-400 ${waktuClass}">
                        ${p.waktu}
                    </p>
                </div>
            `;

            chatBox.appendChild(wrap);
        }

        function ambilPesanBaru() {
            fetch(`{{ route('diskusi.pesan-baru') }}?kelas=${kelasId}&setelah_id=${idTerakhir}`)
                .then(res => res.json())
                .then(data => {
                    // 1. tambah pesan baru (lewati kalau bubble-nya sudah ada)
                    data.pesan.forEach(p => {
                        if (!chatBox.querySelector(`[data-pesan-id="${p.id}"]`)) tambahBubble(p);
                        idTerakhir = Math.max(idTerakhir, p.id);
                    });

                    // 2. buang bubble yang sudah dihapus (oleh siapa pun)
                    const masihAda = new Set(data.ids);
                    chatBox.querySelectorAll('[data-pesan-id]').forEach(el => {
                        if (!masihAda.has(Number(el.dataset.pesanId))) el.remove();
                    });

                    cekKosong();
                    if (data.pesan.length > 0) chatBox.scrollTop = chatBox.scrollHeight;
                })
                .catch(() => {});
        }

        setInterval(ambilPesanBaru, 3000);

        // Hapus pesan ala WhatsApp (komponen di diskusi/_hapus-ui.blade.php)
        initHapusChat({
            chatBox: chatBox,
            tombolMenu: document.getElementById('btn-menu-chat'),
            kelasId: kelasId,
            isGuru: {{ auth()->user()->isGuru() ? 'true' : 'false' }},
            csrf: '{{ csrf_token() }}',
            urlTerpilih: '{{ route('diskusi.hapus-terpilih') }}',
            urlSemua: '{{ route('diskusi.hapus-semua') }}',
            setelahHapus: () => { cekKosong(); ambilPesanBaru(); },
        });

        input.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                form.requestSubmit();
            }
        });

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            if (sedangKirim) return;

            const isi = input.value.trim();
            if (!isi) return;

            const formData = new FormData(this);
            sedangKirim = true;
            btn.disabled = true;
            input.disabled = true;

            fetch(this.action, {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                body: formData,
            })
                .then(() => {
                    input.value = '';
                    ambilPesanBaru();
                })
                .finally(() => {
                    sedangKirim = false;
                    btn.disabled = false;
                    input.disabled = false;
                    input.focus();
                });
        });
    </script>

@endsection
