{{--
    Partial diskusi per-materi/topik.
    Wajib dikirim dari view pemanggil:
    - $kelas        : model Kelas aktif (bisa null kalau user belum/tidak punya kelas)
    - $materi       : model Materi yang sedang dibuka
    - $pesanMateri  : koleksi DiskusiPesan (sudah with('user')), khusus materi ini
    Opsional:
    - $tema         : 'guru' untuk tampilan tema guru (default: tampilan siswa)
    - $subjudul     : teks kecil di bawah judul
    - $teksKosong   : teks saat belum ada pesan
--}}

@php
    $tema = $tema ?? 'default';

    $kls = $tema === 'guru'
        ? [
            'wrap'    => 'bg-white rounded-[22px] border border-slate-100 shadow-sm p-5 md:p-6 mt-6',
            'ikonBox' => 'w-10 h-10 rounded-xl bg-gradient-to-br from-[#1a3266] to-[#315da8] flex items-center justify-center shrink-0',
            'ikon'    => 'w-5 h-5 text-white',
            'judul'   => 'text-lg font-bold text-slate-800',
            'chatbox' => 'bg-slate-50 rounded-2xl p-4 h-80 overflow-y-auto flex flex-col gap-3 mb-4',
            'saya'    => 'bg-gradient-to-br from-[#1a3266] to-[#315da8] text-white rounded-br-sm',
            'lain'    => 'bg-white text-slate-700 border border-slate-200 rounded-bl-sm',
            'input'   => 'flex-1 border border-slate-200 bg-slate-50 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-400 focus:ring-4 focus:ring-blue-100',
            'tombol'  => 'bg-gradient-to-br from-[#1a3266] to-[#315da8] text-white px-6 py-3 rounded-xl font-semibold text-sm shadow-lg shadow-blue-900/20 hover:-translate-y-0.5 transition shrink-0 disabled:opacity-50 disabled:cursor-not-allowed',
        ]
        : [
            'wrap'    => 'bg-white rounded-2xl shadow-sm border border-slate-100 p-6 mt-6',
            'ikonBox' => '',
            'ikon'    => 'w-5 h-5 text-indigo-500',
            'judul'   => 'font-semibold text-slate-800',
            'chatbox' => 'bg-slate-50 rounded-xl p-4 h-72 overflow-y-auto flex flex-col gap-3 mb-4',
            'saya'    => 'bg-indigo-600 text-white rounded-br-sm',
            'lain'    => 'bg-white text-slate-700 border border-slate-200 rounded-bl-sm',
            'input'   => 'flex-1 border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400',
            'tombol'  => 'bg-indigo-600 text-white px-5 py-2.5 rounded-xl font-medium text-sm hover:bg-indigo-700 transition shrink-0 disabled:opacity-50 disabled:cursor-not-allowed',
        ];

    $teksKosong = $teksKosong ?? 'Belum ada yang nanya soal materi ini. Mulai diskusinya!';
@endphp

<div class="{{ $kls['wrap'] }}">
    <div class="flex items-center gap-3 mb-4">
        <span class="{{ $kls['ikonBox'] }}">
            <svg class="{{ $kls['ikon'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8-1.181 0-2.303-.2-3.328-.564L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
        </span>
        <div>
            <h3 class="{{ $kls['judul'] }}">Diskusi Materi Ini</h3>
            @if (! empty($subjudul))
                <p class="text-xs text-slate-400 mt-0.5">{{ $subjudul }}</p>
            @endif
        </div>
    </div>

    @if (! $kelas)
        <p class="text-sm text-slate-400 text-center py-6">
            Kamu belum tergabung ke kelas manapun, jadi belum bisa ikut diskusi materi ini.
        </p>
    @else
        @php $materiKey = 'materi-' . $materi->id; @endphp

        <div class="flex justify-end mb-2">
            <button type="button" id="btn-menu-chat-{{ $materiKey }}" class="dc-iconbtn" title="Menu diskusi" aria-label="Menu diskusi">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><circle cx="12" cy="5" r="1.8"/><circle cx="12" cy="12" r="1.8"/><circle cx="12" cy="19" r="1.8"/></svg>
            </button>
        </div>

        <div id="chat-box-{{ $materiKey }}" class="{{ $kls['chatbox'] }}">
            @foreach ($pesanMateri as $p)
                @php
                    $punyaSaya = $p->user_id === auth()->id();
                    $bisaHapus = $punyaSaya || auth()->user()->isGuru();
                @endphp
                <div class="flex {{ $punyaSaya ? 'justify-end' : 'justify-start' }}" data-pesan-id="{{ $p->id }}" @if ($bisaHapus) data-bisa-hapus="1" @endif>
                    <div class="max-w-[75%]">
                        @unless ($punyaSaya)
                            <p class="text-xs font-medium text-slate-500 mb-1 ml-1">
                                {{ $p->user->name }}
                                <span class="text-slate-300">&middot; {{ $p->user->role === 'guru' ? 'Guru' : 'Siswa' }}</span>
                            </p>
                        @endunless
                        <div class="dc-bubble rounded-2xl px-4 py-2.5 text-sm {{ $punyaSaya ? $kls['saya'] : $kls['lain'] }}">
                            {{ $p->pesan }}
                            @if ($bisaHapus)
                                <button type="button" class="dc-chev" aria-label="Opsi pesan"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9l6 6 6-6"/></svg></button>
                            @endif
                        </div>
                        <p class="text-[10px] text-slate-300 mt-1 {{ $punyaSaya ? 'text-right mr-1' : 'ml-1' }}">
                            {{ $p->created_at->translatedFormat('H:i') }}
                        </p>
                    </div>
                </div>
            @endforeach

            {{-- Tampilan kosong: selalu ada di DOM, disembunyikan/ditampilkan oleh JS --}}
            <p id="pesan-kosong-{{ $materiKey }}" class="text-sm text-slate-400 text-center m-auto {{ $pesanMateri->isEmpty() ? '' : 'hidden' }}">{{ $teksKosong }}</p>
        </div>

        <form id="form-kirim-{{ $materiKey }}" method="POST" action="{{ route('diskusi.kirim') }}" class="flex items-center gap-2">
            @csrf
            <input type="hidden" name="kelas_id" value="{{ $kelas->id }}">
            <input type="hidden" name="materi_id" value="{{ $materi->id }}">
            <input type="text" name="pesan" id="input-pesan-{{ $materiKey }}" required autocomplete="off" placeholder="Tanya soal materi ini..."
                class="{{ $kls['input'] }}">
            <button type="submit" id="btn-kirim-{{ $materiKey }}" class="{{ $kls['tombol'] }}">
                Kirim
            </button>
        </form>

        @include('diskusi._hapus-ui')

        <script>
            (function () {
                const kelasId = {{ $kelas->id }};
                const materiId = {{ $materi->id }};
                let idTerakhir = {{ $pesanMateri->last()->id ?? 0 }};
                let sedangKirim = false;

                const chatBox = document.getElementById('chat-box-{{ $materiKey }}');
                const form = document.getElementById('form-kirim-{{ $materiKey }}');
                const input = document.getElementById('input-pesan-{{ $materiKey }}');
                const btn = document.getElementById('btn-kirim-{{ $materiKey }}');
                const kosongEl = document.getElementById('pesan-kosong-{{ $materiKey }}');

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

                    const namaLabel = p.punya_saya ? '' : `<p class="text-xs font-medium text-slate-500 mb-1 ml-1">${esc(p.nama)} <span class="text-slate-300">&middot; ${p.role === 'guru' ? 'Guru' : 'Siswa'}</span></p>`;
                    const bubbleClass = p.punya_saya ? @json($kls['saya']) : @json($kls['lain']);
                    const waktuClass = p.punya_saya ? 'text-right mr-1' : 'ml-1';

                    const chev = p.bisa_hapus
                        ? '<button type="button" class="dc-chev" aria-label="Opsi pesan"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9l6 6 6-6"/></svg></button>'
                        : '';

                    wrap.innerHTML = `
                        <div class="max-w-[75%]">
                            ${namaLabel}
                            <div class="dc-bubble rounded-2xl px-4 py-2.5 text-sm ${bubbleClass}">
                                ${esc(p.pesan)}
                                ${chev}
                            </div>
                            <p class="text-[10px] text-slate-300 mt-1 ${waktuClass}">${p.waktu}</p>
                        </div>
                    `;
                    chatBox.appendChild(wrap);
                }

                function ambilPesanBaru() {
                    fetch(`{{ route('diskusi.pesan-baru') }}?kelas=${kelasId}&materi_id=${materiId}&setelah_id=${idTerakhir}`)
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
                    tombolMenu: document.getElementById('btn-menu-chat-{{ $materiKey }}'),
                    kelasId: kelasId,
                    materiId: materiId,
                    isGuru: {{ auth()->user()->isGuru() ? 'true' : 'false' }},
                    csrf: '{{ csrf_token() }}',
                    urlTerpilih: '{{ route('diskusi.hapus-terpilih') }}',
                    urlSemua: '{{ route('diskusi.hapus-semua') }}',
                    bulat: true,
                    setelahHapus: () => { cekKosong(); ambilPesanBaru(); },
                });

                // Enter di dalam input otomatis submit form (form cuma punya 1 tombol submit,
                // jadi ini juga jalan otomatis secara default, tapi dibuat eksplisit biar pasti).
                input.addEventListener('keydown', function (e) {
                    if (e.key === 'Enter' && !e.shiftKey) {
                        e.preventDefault();
                        form.requestSubmit();
                    }
                });

                form.addEventListener('submit', function (e) {
                    e.preventDefault();

                    if (sedangKirim) return; // cegah kirim dobel kalau masih proses

                    const isi = input.value.trim();
                    if (!isi) return;

                    const formData = new FormData(this); // ambil data DULU, sebelum input di-disable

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
            })();
        </script>
    @endif
</div>