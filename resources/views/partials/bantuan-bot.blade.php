{{--
    CHATBOT BANTUAN (siswa & guru)
    Dipasang sekali di layouts/app.blade.php, jadi muncul di semua halaman setelah login.
    Jawaban datang dari POST bantuan.tanya -> App\Services\BantuanBot.
--}}
@auth
@php
    $botRole  = auth()->user()->role === 'guru' ? 'guru' : 'siswa';
    $botSaran = \App\Services\BantuanBot::saranAwal($botRole);
    $botNama  = \Illuminate\Support\Str::of(auth()->user()->name)->trim()->before(' ')->toString();
    // Kartu "Butuh Bantuan?" di sidebar adalah pemicu utama. Tombol melayang hanya
    // dipakai di layar kecil (sidebar tersembunyi) atau saat sidebar tidak ada.
    $botAdaSidebar = ! ($guruBelumPunyaKelas ?? false);
@endphp

<style>
    @keyframes botDot { 0%, 80%, 100% { opacity: .25; transform: translateY(0); } 40% { opacity: 1; transform: translateY(-3px); } }
    #bot-ketik span { display: inline-block; width: 6px; height: 6px; border-radius: 9999px; background: #94a3b8; animation: botDot 1.2s infinite ease-in-out; }
    #bot-ketik span:nth-child(2) { animation-delay: .15s; }
    #bot-ketik span:nth-child(3) { animation-delay: .3s; }
    #bot-pesan { scroll-behavior: smooth; overscroll-behavior: contain; }
    @media (prefers-reduced-motion: reduce) {
        #bot-pesan { scroll-behavior: auto; }
        #bot-tombol, #bot-kotak { animation: none !important; transition: none !important; }
        #bot-ketik span { animation: none; opacity: .6; }
    }
</style>

{{-- Tombol melayang --}}
<button type="button" id="bot-tombol"
    aria-label="Buka bantuan" aria-expanded="false" aria-controls="bot-panel"
    class="{{ $botAdaSidebar ? 'md:hidden ' : '' }}fixed bottom-[calc(1.25rem+env(safe-area-inset-bottom))] right-4 sm:right-5 z-40 w-14 h-14 rounded-full bg-gradient-to-br from-[#1a3266] to-[#254a91] text-white shadow-lg shadow-indigo-900/30 flex items-center justify-center hover:brightness-110 hover:scale-105 active:scale-95 transition animate-pulse-glow">
    <svg id="bot-ikon-buka" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
    <svg id="bot-ikon-tutup" class="w-6 h-6 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
</button>

{{-- Panel percakapan --}}
<div id="bot-panel" role="dialog" aria-modal="true" aria-label="Asisten bantuan Konekta"
    class="hidden fixed inset-0 z-40 flex items-center justify-center p-3 sm:p-8">

    {{-- Latar gelap: klik untuk menutup --}}
    <div id="bot-latar" class="absolute inset-0 bg-slate-900/45 backdrop-blur-[2px]"></div>

    {{-- Kotak percakapan (di tengah layar) --}}
    <div id="bot-kotak" class="relative w-full max-w-3xl h-full sm:h-[42rem] max-h-full bg-white rounded-2xl shadow-2xl shadow-slate-900/30 border border-slate-200 flex flex-col overflow-hidden">

    {{-- Header --}}
    <div class="bg-gradient-to-br from-[#12244a] to-[#254a91] text-white px-4 sm:px-5 py-3.5 flex items-center gap-3 shrink-0">
        <div class="w-9 h-9 rounded-full bg-white/15 flex items-center justify-center shrink-0">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
        </div>
        <div class="min-w-0 flex-1">
            <p class="font-bold text-sm leading-tight">Asisten Bantuan</p>
            <p class="text-[11px] text-indigo-200 leading-tight">Tanya cara pakai fitur Konekta</p>
        </div>
        <button type="button" id="bot-reset" title="Mulai percakapan baru" aria-label="Mulai percakapan baru"
            class="w-9 h-9 sm:w-8 sm:h-8 rounded-lg hover:bg-white/10 flex items-center justify-center transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
        </button>
        <button type="button" id="bot-tutup" title="Tutup" aria-label="Tutup bantuan"
            class="w-9 h-9 sm:w-8 sm:h-8 rounded-lg hover:bg-white/10 flex items-center justify-center transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>

    {{-- Daftar pesan --}}
    <div id="bot-pesan" class="flex-1 overflow-y-auto px-3.5 sm:px-6 py-4 sm:py-5 space-y-3 sm:space-y-4 bg-slate-50" aria-live="polite"></div>

    {{-- Tombol saran cepat --}}
    <div id="bot-saran" class="px-3 sm:px-6 pt-2.5 pb-1.5 flex flex-wrap gap-1.5 bg-slate-50 border-t border-slate-100 max-h-24 sm:max-h-28 overflow-y-auto"></div>

    {{-- Input --}}
    <form id="bot-form" class="p-3 sm:px-6 sm:py-4 bg-white border-t border-slate-100 flex items-center gap-2 shrink-0" autocomplete="off">
        <input type="text" id="bot-input" maxlength="300" placeholder="Tulis pertanyaanmu..."
            class="flex-1 min-w-0 text-base sm:text-sm rounded-xl border border-slate-300 px-3.5 py-2.5 focus:outline-none focus:ring-2 focus:ring-indigo-300 focus:border-indigo-400">
        <button type="submit" id="bot-kirim" aria-label="Kirim"
            class="w-11 h-11 sm:w-10 sm:h-10 rounded-xl bg-gradient-to-br from-[#1a3266] to-[#254a91] text-white flex items-center justify-center shrink-0 hover:brightness-110 disabled:opacity-50 disabled:cursor-not-allowed transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
        </button>
    </form>
    </div>
</div>

<script>
(function () {
    const URL_TANYA   = @json(route('bantuan.tanya', [], false));
    const CSRF        = @json(csrf_token());
    const SARAN_AWAL  = {{ \Illuminate\Support\Js::from($botSaran) }};
    const NAMA        = {{ \Illuminate\Support\Js::from($botNama) }};
    const KUNCI_SIMPAN = 'bantuan-bot-' + @json($botRole);
    const MAKS_RIWAYAT = 30;

    const el = {
        tombol: document.getElementById('bot-tombol'),
        panel: document.getElementById('bot-panel'),
        kotak: document.getElementById('bot-kotak'),
        ikonBuka: document.getElementById('bot-ikon-buka'),
        ikonTutup: document.getElementById('bot-ikon-tutup'),
        tutup: document.getElementById('bot-tutup'),
        reset: document.getElementById('bot-reset'),
        pesan: document.getElementById('bot-pesan'),
        saran: document.getElementById('bot-saran'),
        form: document.getElementById('bot-form'),
        input: document.getElementById('bot-input'),
        kirim: document.getElementById('bot-kirim'),
    };

    let riwayat = [];
    let sedangMenunggu = false;
    let pemicuTerakhir = null;   // elemen yang membuka panel (untuk mengembalikan fokus)

    /* ---------- penyimpanan sementara (per tab, hilang saat tab ditutup) ---------- */
    function muat() {
        try {
            const data = JSON.parse(sessionStorage.getItem(KUNCI_SIMPAN) || '[]');
            return Array.isArray(data) ? data : [];
        } catch (e) { return []; }
    }
    function simpan() {
        try { sessionStorage.setItem(KUNCI_SIMPAN, JSON.stringify(riwayat.slice(-MAKS_RIWAYAT))); } catch (e) {}
    }

    /* ---------- tampilan ---------- */
    function buatGelembung(item) {
        const dariUser = item.dari === 'user';

        const baris = document.createElement('div');
        baris.className = 'flex ' + (dariUser ? 'justify-end' : 'justify-start');

        const gelembung = document.createElement('div');
        gelembung.className = 'max-w-[88%] sm:max-w-[75%] rounded-2xl px-3.5 sm:px-4 py-2.5 sm:py-3 text-[13px] sm:text-sm leading-relaxed whitespace-pre-line break-words ' +
            (dariUser
                ? 'bg-[#254a91] text-white rounded-br-md'
                : 'bg-white text-slate-700 border border-slate-200 rounded-bl-md shadow-sm');
        gelembung.textContent = item.teks;   // textContent: aman dari HTML injection

        if (!dariUser && Array.isArray(item.tautan) && item.tautan.length) {
            const kotak = document.createElement('div');
            kotak.className = 'mt-2.5 flex flex-wrap gap-1.5 whitespace-normal';
            item.tautan.forEach(function (t) {
                const a = document.createElement('a');
                a.href = t.url;
                a.textContent = t.label + ' →';
                a.className = 'inline-block text-xs font-semibold text-[#254a91] bg-indigo-50 hover:bg-indigo-100 rounded-lg px-2.5 py-1 transition';
                kotak.appendChild(a);
            });
            gelembung.appendChild(kotak);
        }

        baris.appendChild(gelembung);
        return baris;
    }

    function gulirKeBawah() {
        el.pesan.scrollTop = el.pesan.scrollHeight;
    }

    function gambarSemua() {
        el.pesan.innerHTML = '';
        riwayat.forEach(function (item) { el.pesan.appendChild(buatGelembung(item)); });
        gulirKeBawah();
    }

    function tambah(item) {
        riwayat.push(item);
        el.pesan.appendChild(buatGelembung(item));
        gulirKeBawah();
        simpan();
    }

    function tampilkanSaran(daftar) {
        el.saran.innerHTML = '';
        (daftar || []).forEach(function (teks) {
            const b = document.createElement('button');
            b.type = 'button';
            b.textContent = teks;
            b.className = 'text-xs text-left text-[#254a91] bg-white border border-indigo-200 hover:bg-indigo-50 rounded-full px-3 py-1.5 transition';
            b.addEventListener('click', function () { kirimPertanyaan(teks); });
            el.saran.appendChild(b);
        });
        el.saran.classList.toggle('hidden', !(daftar && daftar.length));
    }

    function tampilkanMengetik() {
        const baris = document.createElement('div');
        baris.id = 'bot-ketik-baris';
        baris.className = 'flex justify-start';
        baris.innerHTML = '<div id="bot-ketik" class="bg-white border border-slate-200 rounded-2xl rounded-bl-md shadow-sm px-4 py-3 flex items-center gap-1" aria-label="Asisten sedang mengetik"><span></span><span></span><span></span></div>';
        el.pesan.appendChild(baris);
        gulirKeBawah();
    }
    function sembunyikanMengetik() {
        const b = document.getElementById('bot-ketik-baris');
        if (b) b.remove();
    }

    function setMenunggu(nilai) {
        sedangMenunggu = nilai;
        el.kirim.disabled = nilai;
        el.input.disabled = nilai;
        if (!nilai && !el.panel.classList.contains('hidden')) el.input.focus();
    }

    /* ---------- percakapan ---------- */
    function sambutan() {
        const sapa = NAMA ? 'Halo, ' + NAMA + '! ' : 'Halo! ';
        tambah({
            dari: 'bot',
            teks: sapa + 'Aku asisten bantuan Konekta. Ada fitur yang bikin bingung? Tanya aja, atau pilih salah satu pertanyaan di bawah.',
        });
        tampilkanSaran(SARAN_AWAL);
    }

    function kirimPertanyaan(teks) {
        teks = (teks || '').trim();
        if (!teks || sedangMenunggu) return;

        tambah({ dari: 'user', teks: teks });
        tampilkanSaran([]);
        el.input.value = '';
        setMenunggu(true);
        tampilkanMengetik();

        fetch(URL_TANYA, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': CSRF,
                'X-Requested-With': 'XMLHttpRequest',
            },
            credentials: 'same-origin',
            body: JSON.stringify({ pesan: teks }),
        })
        .then(function (res) {
            if (res.status === 429) throw new Error('Terlalu banyak pertanyaan dalam waktu singkat. Tunggu sebentar lalu coba lagi ya.');
            if (res.status === 419) throw new Error('Sesimu sudah habis. Muat ulang halaman ini lalu coba lagi.');
            if (res.status === 401) throw new Error('Kamu perlu login lagi untuk memakai bantuan.');
            if (res.status === 422) {
                return res.json().then(function (d) {
                    const pesan = d && d.errors && d.errors.pesan ? d.errors.pesan[0] : 'Pertanyaannya belum bisa diproses.';
                    throw new Error(pesan);
                });
            }
            if (!res.ok) throw new Error('Maaf, bantuan sedang bermasalah. Coba lagi sebentar lagi.');
            return res.json();
        })
        .then(function (data) {
            sembunyikanMengetik();
            tambah({ dari: 'bot', teks: data.jawaban, tautan: data.tautan || [] });
            tampilkanSaran(data.saran || []);
        })
        .catch(function (err) {
            sembunyikanMengetik();
            const pesan = err && err.message && err.message !== 'Failed to fetch'
                ? err.message
                : 'Koneksi bermasalah. Cek internetmu lalu coba lagi.';
            tambah({ dari: 'bot', teks: pesan });
        })
        .finally(function () { setMenunggu(false); });
    }

    /* ---------- buka / tutup ---------- */
    function buka() {
        el.panel.classList.remove('hidden');
        el.kotak.classList.remove('animate-pop-in');
        void el.kotak.offsetWidth;
        el.kotak.classList.add('animate-pop-in');
        document.body.classList.add('overflow-hidden');
        el.ikonBuka.classList.add('hidden');
        el.ikonTutup.classList.remove('hidden');
        el.tombol.setAttribute('aria-expanded', 'true');
        el.tombol.setAttribute('aria-label', 'Tutup bantuan');
        el.tombol.classList.remove('animate-pulse-glow');
        document.querySelectorAll('[data-buka-bantuan]').forEach(function (b) { b.setAttribute('aria-expanded', 'true'); });
        gulirKeBawah();
        el.input.focus();
    }
    function tutup() {
        el.panel.classList.add('hidden');
        resetViewport();
        document.body.classList.remove('overflow-hidden');
        el.ikonBuka.classList.remove('hidden');
        el.ikonTutup.classList.add('hidden');
        el.tombol.setAttribute('aria-expanded', 'false');
        el.tombol.setAttribute('aria-label', 'Buka bantuan');
        const kembali = (pemicuTerakhir && pemicuTerakhir.offsetParent !== null) ? pemicuTerakhir : el.tombol;
        if (kembali && kembali.offsetParent !== null) kembali.focus();
        document.querySelectorAll('[data-buka-bantuan]').forEach(function (b) { b.setAttribute('aria-expanded', 'false'); });
    }
    function mulaiBaru() {
        riwayat = [];
        simpan();
        el.pesan.innerHTML = '';
        sambutan();
    }

    function alihkan(pemicu) {
        pemicuTerakhir = pemicu;
        el.panel.classList.contains('hidden') ? buka() : tutup();
    }

    el.tombol.addEventListener('click', function () { alihkan(el.tombol); });

    // Tombol "Pusat Bantuan" di sidebar (dan elemen lain bertanda data-buka-bantuan)
    document.querySelectorAll('[data-buka-bantuan]').forEach(function (b) {
        b.addEventListener('click', function () { alihkan(b); });
    });
    window.bukaBantuan = function () { if (el.panel.classList.contains('hidden')) alihkan(el.tombol); };
    el.tutup.addEventListener('click', tutup);
    el.panel.addEventListener('click', function (e) {
        if (e.target === el.panel || e.target.id === 'bot-latar') tutup();
    });
    el.reset.addEventListener('click', mulaiBaru);
    el.form.addEventListener('submit', function (e) {
        e.preventDefault();
        kirimPertanyaan(el.input.value);
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && !el.panel.classList.contains('hidden')) tutup();
    });

    /* ---------- HP: panel ikut naik saat keyboard muncul ---------- */
    function resetViewport() {
        el.panel.style.top = '';
        el.panel.style.bottom = '';
        el.panel.style.height = '';
    }

    function sesuaikanViewport() {
        const vv = window.visualViewport;
        if (!vv || el.panel.classList.contains('hidden')) return;

        const layarKecil = window.innerWidth < 640;
        const tertutup = Math.max(0, window.innerHeight - vv.height - vv.offsetTop);

        if (layarKecil && tertutup > 80) {          // keyboard terbuka: pas-kan panel ke area yang terlihat
            el.panel.style.top = vv.offsetTop + 'px';
            el.panel.style.bottom = 'auto';
            el.panel.style.height = vv.height + 'px';
            gulirKeBawah();
        } else {
            resetViewport();
        }
    }
    if (window.visualViewport) {
        window.visualViewport.addEventListener('resize', sesuaikanViewport);
        window.visualViewport.addEventListener('scroll', sesuaikanViewport);
    }
    window.addEventListener('orientationchange', function () { setTimeout(sesuaikanViewport, 250); });

    /* ---------- mulai ---------- */
    riwayat = muat();
    if (riwayat.length) {
        gambarSemua();
        // Saran awal hanya tampil lagi kalau percakapan baru berisi sambutan
        tampilkanSaran(riwayat.length === 1 ? SARAN_AWAL : []);
    } else {
        sambutan();
    }
})();
</script>
@endauth
