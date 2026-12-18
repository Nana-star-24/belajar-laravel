{{-- =========================================================
     MODAL BUAT KELAS
     Muncul di atas halaman Kelola Kelas dengan latar blur,
     gayanya mengikuti modal login.
     Dibuka lewat bukaModalKelas() atau otomatis kalau
     ada error validasi / URL berisi ?buat=1
========================================================== --}}

@php
    $periodeNow   = \App\Models\Kelas::periodeSekarang();
    $bukaOtomatis = request()->boolean('buat')
        || ($errors->any() && old('_form') === 'buat-kelas');
    $dariForm     = old('_form') === 'buat-kelas';

    // Kelas "is-error" dipasang kalau server menolak isian ini
    $galatServer = fn ($nama) => ($dariForm && $errors->has($nama)) ? 'is-error' : '';
@endphp

<style>
    /* =====================================================
       LATAR GELAP + ANIMASI BUKA/TUTUP
    ====================================================== */
    #modal-buat-kelas {
        position: fixed;
        inset: 0;
        z-index: 20000;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 25px;
        background:
            radial-gradient(ellipse at 50% 0%, rgba(49, 93, 168, .35) 0%, transparent 60%),
            rgba(1, 8, 22, 0.78);
        -webkit-backdrop-filter: blur(10px);
        backdrop-filter: blur(10px);
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        transition: opacity .3s ease, visibility .3s ease;
    }

    #modal-buat-kelas.active {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
    }

    /* =====================================================
       KOTAK MODAL
    ====================================================== */
    #modal-buat-kelas .kotak-modal {
        position: relative;
        width: min(580px, 100%);
        max-height: calc(100vh - 50px);
        overflow-y: auto;
        scrollbar-width: none;
        border-radius: 28px;
        background: #fff;
        border: 1px solid rgba(255, 255, 255, .6);
        box-shadow:
            0 40px 100px rgba(0, 0, 0, .45),
            0 12px 32px rgba(26, 50, 102, .18);
        transform: translateY(30px) scale(.96);
        transition: transform .4s cubic-bezier(.16, 1, .3, 1);
    }

    #modal-buat-kelas .kotak-modal::-webkit-scrollbar { display: none; }

    #modal-buat-kelas.active .kotak-modal {
        transform: translateY(0) scale(1);
    }

    /* ---------- Kepala: ikon + judul ---------- */
    #modal-buat-kelas .kepala-modal {
        position: relative;
        display: flex;
        align-items: center;
        gap: 18px;
        padding: 32px 40px 26px;
        background:
            radial-gradient(circle at 0% 0%, rgba(96, 165, 250, .30) 0%, transparent 45%),
            radial-gradient(circle at 100% 0%, rgba(139, 92, 246, .16) 0%, transparent 40%),
            linear-gradient(180deg, #eef4ff 0%, #f9fbff 100%);
        border-bottom: 1px solid #e3eaf6;
    }

    #modal-buat-kelas .ikon-kepala {
        flex: none;
        width: 58px;
        height: 58px;
        border-radius: 18px;
        display: grid;
        place-items: center;
        color: #fff;
        background: linear-gradient(145deg, #1a3266 0%, #315da8 100%);
        box-shadow: 0 10px 22px rgba(26, 50, 102, .32), inset 0 1px 0 rgba(255, 255, 255, .25);
    }

    #modal-buat-kelas .ikon-kepala svg { width: 28px; height: 28px; }

    #modal-buat-kelas .tombol-tutup {
        position: absolute;
        top: 16px;
        right: 16px;
        width: 38px;
        height: 38px;
        border-radius: 999px;
        display: grid;
        place-items: center;
        color: #334155;
        background: rgba(255, 255, 255, .85);
        border: 1px solid #dbe3f0;
        cursor: pointer;
        transition: background .2s, color .2s, transform .2s;
    }
    #modal-buat-kelas .tombol-tutup:hover { background: #fff; color: #000; transform: rotate(90deg); }
    #modal-buat-kelas .tombol-tutup svg { width: 16px; height: 16px; }

    /* ---------- Badan form ---------- */
    #modal-buat-kelas .badan-modal {
        padding: 28px 40px 34px;
    }

    #modal-buat-kelas .grup-isian + .grup-isian { margin-top: 22px; }

    #modal-buat-kelas .modal-label {
        display: block;
        margin-bottom: 8px;
    }

    /* ---------- Kolom isian dengan ikon di kiri ---------- */
    #modal-buat-kelas .kolom {
        position: relative;
    }

    #modal-buat-kelas .kolom > .ikon-isian {
        position: absolute;
        left: 15px;
        top: 50%;
        width: 20px;
        height: 20px;
        transform: translateY(-50%);
        color: #7d8ca8;
        pointer-events: none;
        transition: color .2s;
    }
    #modal-buat-kelas .kolom:focus-within > .ikon-isian { color: #315da8; }

    #modal-buat-kelas .modal-input {
        width: 100%;
        height: 54px;
        padding: 0 16px 0 46px;
        border-radius: 14px;
        border: 1.5px solid #d3dcec;
        background: #fff;
        box-shadow: 0 1px 2px rgba(15, 23, 42, .05);
        transition: border-color .2s, box-shadow .2s, background .2s;
        outline: none;
    }
    #modal-buat-kelas .modal-input:hover { border-color: #b4c3de; }
    #modal-buat-kelas .modal-input:focus {
        border-color: #315da8;
        box-shadow: 0 0 0 4px rgba(49, 93, 168, .16);
    }
    #modal-buat-kelas .modal-input.is-error {
        border-color: #f08a8a;
        background: #fffafa;
    }
    #modal-buat-kelas .modal-input.is-error:focus {
        border-color: #dc2626;
        box-shadow: 0 0 0 4px rgba(220, 38, 38, .13);
    }

    #modal-buat-kelas .modal-input.kode {
        font-family: ui-monospace, 'SF Mono', Menlo, Consolas, monospace;
        letter-spacing: .02em;
    }

    /* ---------- Dropdown periode ---------- */
    #modal-buat-kelas select.modal-input {
        appearance: none;
        -webkit-appearance: none;
        padding-left: 16px;
        padding-right: 44px;
        cursor: pointer;
        font-weight: 600;
    }
    #modal-buat-kelas .kolom > .panah {
        position: absolute;
        right: 15px;
        top: 50%;
        width: 18px;
        height: 18px;
        transform: translateY(-50%);
        color: #64748b;
        pointer-events: none;
    }

    #modal-buat-kelas .grid-periode {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }

    /* ---------- Teks bantuan & error ---------- */
    #modal-buat-kelas .modal-bantuan,
    #modal-buat-kelas .modal-galat {
        display: flex;
        align-items: flex-start;
        gap: 7px;
        margin-top: 8px;
        line-height: 1.4;
    }
    #modal-buat-kelas .modal-bantuan svg,
    #modal-buat-kelas .modal-galat svg {
        flex: none;
        width: 16px;
        height: 16px;
        margin-top: 1px;
    }
    #modal-buat-kelas .modal-bantuan svg { color: #7d8ca8; }
    #modal-buat-kelas .modal-galat[hidden] { display: none; }

    /* ---------- Tombol aksi ---------- */
    #modal-buat-kelas .baris-tombol {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 30px;
        padding-top: 24px;
        border-top: 1px solid #e8edf6;
    }

    #modal-buat-kelas .modal-batal,
    #modal-buat-kelas #tombol-simpan-kelas {
        height: 52px;
        padding: 0 26px;
        border-radius: 14px;
        font-weight: 700;
        cursor: pointer;
        transition: transform .2s, box-shadow .2s, background .2s, border-color .2s;
    }

    #modal-buat-kelas .modal-batal {
        background: #fff;
        border: 1.5px solid #d3dcec;
    }
    #modal-buat-kelas .modal-batal:hover { background: #f4f7fc; border-color: #b4c3de; }

    #modal-buat-kelas #tombol-simpan-kelas {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        border: 0;
        background: linear-gradient(145deg, #1a3266 0%, #315da8 100%);
        box-shadow: 0 10px 22px rgba(26, 50, 102, .30), inset 0 1px 0 rgba(255, 255, 255, .22);
    }
    #modal-buat-kelas #tombol-simpan-kelas:hover:not(:disabled) {
        transform: translateY(-2px);
        box-shadow: 0 14px 28px rgba(26, 50, 102, .36), inset 0 1px 0 rgba(255, 255, 255, .22);
    }
    #modal-buat-kelas #tombol-simpan-kelas:disabled { opacity: .75; cursor: wait; }
    #modal-buat-kelas #tombol-simpan-kelas svg { width: 18px; height: 18px; }

    #modal-buat-kelas #tombol-simpan-kelas .putar {
        display: none;
        width: 18px;
        height: 18px;
        border-radius: 999px;
        border: 2.5px solid rgba(255, 255, 255, .35);
        border-top-color: #fff;
        animation: putar-kelas .7s linear infinite;
    }
    #modal-buat-kelas #tombol-simpan-kelas.memuat .putar { display: block; }
    #modal-buat-kelas #tombol-simpan-kelas.memuat .ikon-tambah { display: none; }

    @keyframes putar-kelas { to { transform: rotate(360deg); } }

    /* Fokus keyboard yang jelas untuk tombol */
    #modal-buat-kelas button:focus-visible {
        outline: 3px solid rgba(49, 93, 168, .45);
        outline-offset: 2px;
    }

    /* =====================================================
       UKURAN & WARNA TULISAN
       Mau lebih besar / lebih kecil? Ubah angka font-size di bawah.
       Mau ganti warna? Ubah nilai color (#000 = hitam pekat).
       Teks tombol "Buat Kelas" sengaja dipisah dan tetap putih.
    ====================================================== */
    #modal-buat-kelas .kotak-modal  { color: #000; }
    #modal-buat-kelas .modal-judul  { font-size: 32px; font-weight: 800; line-height: 1.15; color: #000; letter-spacing: -.01em; }
    #modal-buat-kelas .modal-sub    { font-size: 17px; color: #1e293b; margin-top: 4px; line-height: 1.4; }
    #modal-buat-kelas .modal-sub strong { color: #000; }
    #modal-buat-kelas .modal-label  { font-size: 16px; font-weight: 700; color: #000; }
    #modal-buat-kelas .modal-input  { font-size: 17px; color: #000; }
    #modal-buat-kelas .modal-bantuan { font-size: 14px; color: #475569; }
    #modal-buat-kelas .modal-galat  { font-size: 14px; color: #dc2626; } /* pesan error tetap merah */
    #modal-buat-kelas .modal-batal  { font-size: 16px; color: #000; }
    #modal-buat-kelas #tombol-simpan-kelas { font-size: 16px; color: #fff; }
    #modal-buat-kelas ::placeholder { color: #64748b; opacity: 1; font-family: inherit; letter-spacing: 0; } /* contoh isian dibuat abu-abu agar beda dengan isian asli */

    /* =====================================================
       LAYAR KECIL
    ====================================================== */
    @media (max-width: 520px) {
        #modal-buat-kelas { padding: 14px; }
        #modal-buat-kelas .kepala-modal { padding: 26px 22px 22px; gap: 14px; }
        #modal-buat-kelas .ikon-kepala { width: 48px; height: 48px; border-radius: 15px; }
        #modal-buat-kelas .ikon-kepala svg { width: 24px; height: 24px; }
        #modal-buat-kelas .modal-judul { font-size: 24px; padding-right: 30px; }
        #modal-buat-kelas .modal-sub { font-size: 15px; }
        #modal-buat-kelas .badan-modal { padding: 22px 22px 26px; }
        #modal-buat-kelas .baris-tombol { flex-direction: column-reverse; align-items: stretch; }
    }

    @media (prefers-reduced-motion: reduce) {
        #modal-buat-kelas,
        #modal-buat-kelas .kotak-modal,
        #modal-buat-kelas .tombol-tutup,
        #modal-buat-kelas #tombol-simpan-kelas { transition: none; }
        #modal-buat-kelas #tombol-simpan-kelas .putar { animation-duration: 1.6s; }
    }
</style>

<div id="modal-buat-kelas"
     class="{{ $bukaOtomatis ? 'active' : '' }}"
     role="dialog" aria-modal="true" aria-labelledby="judul-modal-kelas">

    <div class="kotak-modal">

        {{-- Kepala --}}
        <div class="kepala-modal">
            <div class="ikon-kepala" aria-hidden="true">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5"/>
                </svg>
            </div>

            <div>
                <h2 id="judul-modal-kelas" class="modal-judul">Buat Kelas Baru</h2>
                <p class="modal-sub">Isi data kelas, lalu bagikan <strong>kode kelas</strong> ke siswa.</p>
            </div>

            <button type="button" onclick="tutupModalKelas()" aria-label="Tutup" class="tombol-tutup">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div class="badan-modal">
            <form method="POST" action="{{ route('guru.kelas.store') }}" id="form-buat-kelas" novalidate>
                @csrf
                <input type="hidden" name="_form" value="buat-kelas">
                <input type="hidden" name="_dari" value="{{ ($dariDashboard ?? false) ? 'dashboard' : 'kelas' }}">

                {{-- Nama Kelas --}}
                <div class="grup-isian">
                    <label for="nama_kelas" class="modal-label">Nama Kelas</label>
                    <div class="kolom">
                        <svg class="ikon-isian" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z"/>
                        </svg>
                        <input type="text" name="nama_kelas" id="nama_kelas" maxlength="255" autocomplete="off"
                               value="{{ $dariForm ? old('nama_kelas') : '' }}"
                               placeholder="Contoh: XI TKJ 1"
                               class="modal-input {{ $galatServer('nama_kelas') }}">
                    </div>
                    <p class="modal-galat" data-galat="nama_kelas" hidden>
                        <svg fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-8-5a.75.75 0 0 1 .75.75v4.5a.75.75 0 0 1-1.5 0v-4.5A.75.75 0 0 1 10 5Zm0 10a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd"/></svg>
                        <span>Wajib diisi.</span>
                    </p>
                    @if ($dariForm) @error('nama_kelas')
                        <p class="modal-galat">
                            <svg fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-8-5a.75.75 0 0 1 .75.75v4.5a.75.75 0 0 1-1.5 0v-4.5A.75.75 0 0 1 10 5Zm0 10a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd"/></svg>
                            <span>{{ $message }}</span>
                        </p>
                    @enderror @endif
                </div>

                {{-- Kode Kelas --}}
                <div class="grup-isian">
                    <label for="kode_kelas" class="modal-label">Kode Kelas</label>
                    <div class="kolom">
                        <svg class="ikon-isian" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 8.25h15m-16.5 7.5h15m-1.8-13.5-3.9 19.5m-2.1-19.5-3.9 19.5"/>
                        </svg>
                        <input type="text" name="kode_kelas" id="kode_kelas" maxlength="20" autocomplete="off"
                               value="{{ $dariForm ? old('kode_kelas') : '' }}"
                               placeholder="Contoh: TKJ1-2026"
                               class="modal-input kode {{ $galatServer('kode_kelas') }}">
                    </div>
                    <p class="modal-bantuan">
                        <svg fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-7-4a1 1 0 1 1-2 0 1 1 0 0 1 2 0ZM9 9a.75.75 0 0 0 0 1.5h.253a.25.25 0 0 1 .244.304l-.459 2.066A1.75 1.75 0 0 0 10.747 15H11a.75.75 0 0 0 0-1.5h-.253a.25.25 0 0 1-.244-.304l.459-2.066A1.75 1.75 0 0 0 9.253 9H9Z" clip-rule="evenodd"/></svg>
                        <span>Kode ini dipakai siswa atau guru lain untuk bergabung ke kelas.</span>
                    </p>
                    <p class="modal-galat" data-galat="kode_kelas" hidden>
                        <svg fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-8-5a.75.75 0 0 1 .75.75v4.5a.75.75 0 0 1-1.5 0v-4.5A.75.75 0 0 1 10 5Zm0 10a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd"/></svg>
                        <span>Wajib diisi.</span>
                    </p>
                    @if ($dariForm) @error('kode_kelas')
                        <p class="modal-galat">
                            <svg fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-8-5a.75.75 0 0 1 .75.75v4.5a.75.75 0 0 1-1.5 0v-4.5A.75.75 0 0 1 10 5Zm0 10a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd"/></svg>
                            <span>{{ $message }}</span>
                        </p>
                    @enderror @endif
                </div>

                {{-- Mata Pelajaran (diisi manual) --}}
                <div class="grup-isian">
                    <label for="nama_mapel" class="modal-label">Mata Pelajaran</label>
                    <div class="kolom">
                        <svg class="ikon-isian" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25"/>
                        </svg>
                        <input type="text" name="nama_mapel" id="nama_mapel" maxlength="255" autocomplete="off"
                               value="{{ $dariForm ? old('nama_mapel') : '' }}"
                               placeholder="Contoh: Administrasi Infrastruktur Jaringan"
                               class="modal-input {{ $galatServer('nama_mapel') }}">
                    </div>
                    <p class="modal-galat" data-galat="nama_mapel" hidden>
                        <svg fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-8-5a.75.75 0 0 1 .75.75v4.5a.75.75 0 0 1-1.5 0v-4.5A.75.75 0 0 1 10 5Zm0 10a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd"/></svg>
                        <span>Isi mata pelajaran dulu.</span>
                    </p>
                    @if ($dariForm) @error('nama_mapel')
                        <p class="modal-galat">
                            <svg fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-8-5a.75.75 0 0 1 .75.75v4.5a.75.75 0 0 1-1.5 0v-4.5A.75.75 0 0 1 10 5Zm0 10a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd"/></svg>
                            <span>{{ $message }}</span>
                        </p>
                    @enderror @endif
                </div>

                {{-- Periode --}}
                <div class="grup-isian">
                    <span class="modal-label">Periode Ajaran</span>
                    <div class="grid-periode">
                        <div class="kolom">
                            <select name="tahun_ajaran" id="tahun_ajaran" class="modal-input" aria-label="Tahun ajaran">
                                @for ($y = \App\Models\Kelas::TAHUN_MULAI; $y <= \App\Models\Kelas::TAHUN_AKHIR; $y++)
                                    <option value="{{ $y }}"
                                        @selected((int) ($dariForm ? old('tahun_ajaran') : $periodeNow['tahun']) === $y)>
                                        {{ $y }}
                                    </option>
                                @endfor
                            </select>
                            <svg class="panah" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/></svg>
                        </div>

                        <div class="kolom">
                            <select name="semester" id="semester" class="modal-input" aria-label="Semester">
                                @foreach (['Ganjil', 'Genap'] as $smt)
                                    <option value="{{ $smt }}"
                                        @selected(($dariForm ? old('semester') : $periodeNow['semester']) === $smt)>
                                        {{ $smt }}
                                    </option>
                                @endforeach
                            </select>
                            <svg class="panah" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/></svg>
                        </div>
                    </div>
                    <p class="modal-bantuan">
                        <svg fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-7-4a1 1 0 1 1-2 0 1 1 0 0 1 2 0ZM9 9a.75.75 0 0 0 0 1.5h.253a.25.25 0 0 1 .244.304l-.459 2.066A1.75 1.75 0 0 0 10.747 15H11a.75.75 0 0 0 0-1.5h-.253a.25.25 0 0 1-.244-.304l.459-2.066A1.75 1.75 0 0 0 9.253 9H9Z" clip-rule="evenodd"/></svg>
                        <span>Kelas dikelompokkan berdasarkan periode ini.</span>
                    </p>
                </div>

                {{-- Tombol --}}
                <div class="baris-tombol">
                    <button type="button" onclick="tutupModalKelas()" class="modal-batal">Batal</button>

                    <button type="submit" id="tombol-simpan-kelas">
                        <svg class="ikon-tambah" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                        </svg>
                        <span class="putar" aria-hidden="true"></span>
                        <span id="teks-simpan-kelas">Buat Kelas</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    (function () {
        var modal = document.getElementById('modal-buat-kelas');
        var form  = document.getElementById('form-buat-kelas');

        window.bukaModalKelas = function (e) {
            if (e) e.preventDefault();
            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
            setTimeout(function () { document.getElementById('nama_kelas').focus(); }, 250);
        };

        window.tutupModalKelas = function () {
            modal.classList.remove('active');
            document.body.style.overflow = '';

            // buang ?buat=1 dari alamat supaya tidak terbuka lagi saat halaman di-refresh
            var url = new URL(window.location.href);
            if (url.searchParams.has('buat')) {
                url.searchParams.delete('buat');
                history.replaceState({}, '', url.pathname + url.search);
            }
        };

        // klik area gelap di luar kotak = tutup
        modal.addEventListener('mousedown', function (e) {
            if (e.target === modal) tutupModalKelas();
        });

        // tombol Esc = tutup
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && modal.classList.contains('active')) tutupModalKelas();
        });

        // begitu mulai mengetik, tanda merah di isian itu dihilangkan
        ['nama_kelas', 'kode_kelas', 'nama_mapel'].forEach(function (nama) {
            form.elements[nama].addEventListener('input', function () {
                this.classList.remove('is-error');
                var pesan = form.querySelector('[data-galat="' + nama + '"]');
                if (pesan) pesan.hidden = true;
            });
        });

        // cek isian wajib sebelum dikirim
        form.addEventListener('submit', function (e) {
            var salah = false;
            var pertama = null;

            ['nama_kelas', 'kode_kelas', 'nama_mapel'].forEach(function (nama) {
                var field = form.elements[nama];
                var pesan = form.querySelector('[data-galat="' + nama + '"]');
                var kosong = !field.value.trim();

                pesan.hidden = !kosong;
                field.classList.toggle('is-error', kosong);
                if (kosong) {
                    salah = true;
                    if (!pertama) pertama = field;
                }
            });

            if (salah) {
                e.preventDefault();
                pertama.focus();
                return;
            }

            // cegah klik ganda + tampilkan tanda memuat
            var tombol = document.getElementById('tombol-simpan-kelas');
            tombol.disabled = true;
            tombol.classList.add('memuat');
            document.getElementById('teks-simpan-kelas').textContent = 'Menyimpan…';
        });

        // modal terbuka otomatis (error validasi / ?buat=1)
        if (modal.classList.contains('active')) {
            document.body.style.overflow = 'hidden';
        }
    })();
</script>