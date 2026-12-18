{{-- =========================================================
     MODAL GABUNG KELAS (guru)
     Gayanya sama dengan modal Buat Kelas. Guru memasukkan kode kelas
     dari guru yang membuat kelas + mapel yang dia ajar; siswa di kelas
     itu otomatis melihat mapelnya di Ruang Kelas.
     Dibuka lewat bukaModalGabung() atau otomatis kalau ada error
     validasi / URL berisi ?gabung=1
     Data: $mapelList (saran mapel yang sudah ada)
========================================================== --}}

@php
    $bukaOtomatisGabung = request()->boolean('gabung')
        || ($errors->any() && old('_form') === 'gabung-kelas');
    $dariFormGabung     = old('_form') === 'gabung-kelas';

    // Kelas "is-error" dipasang kalau server menolak isian ini
    $galatGabung = fn ($nama) => ($dariFormGabung && $errors->has($nama)) ? 'is-error' : '';
@endphp

<style>
    /* =====================================================
       LATAR GELAP + ANIMASI BUKA/TUTUP
    ====================================================== */
    #modal-gabung-kelas {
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

    #modal-gabung-kelas.active {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
    }

    /* =====================================================
       KOTAK MODAL
    ====================================================== */
    #modal-gabung-kelas .kotak-modal {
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

    #modal-gabung-kelas .kotak-modal::-webkit-scrollbar { display: none; }

    #modal-gabung-kelas.active .kotak-modal {
        transform: translateY(0) scale(1);
    }

    /* ---------- Kepala: ikon + judul ---------- */
    #modal-gabung-kelas .kepala-modal {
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

    #modal-gabung-kelas .ikon-kepala {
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

    #modal-gabung-kelas .ikon-kepala svg { width: 28px; height: 28px; }

    #modal-gabung-kelas .tombol-tutup {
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
    #modal-gabung-kelas .tombol-tutup:hover { background: #fff; color: #000; transform: rotate(90deg); }
    #modal-gabung-kelas .tombol-tutup svg { width: 16px; height: 16px; }

    /* ---------- Badan form ---------- */
    #modal-gabung-kelas .badan-modal {
        padding: 28px 40px 34px;
    }

    #modal-gabung-kelas .grup-isian + .grup-isian { margin-top: 22px; }

    #modal-gabung-kelas .modal-label {
        display: block;
        margin-bottom: 8px;
    }

    /* ---------- Kolom isian dengan ikon di kiri ---------- */
    #modal-gabung-kelas .kolom {
        position: relative;
    }

    #modal-gabung-kelas .kolom > .ikon-isian {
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
    #modal-gabung-kelas .kolom:focus-within > .ikon-isian { color: #315da8; }

    #modal-gabung-kelas .modal-input {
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
    #modal-gabung-kelas .modal-input:hover { border-color: #b4c3de; }
    #modal-gabung-kelas .modal-input:focus {
        border-color: #315da8;
        box-shadow: 0 0 0 4px rgba(49, 93, 168, .16);
    }
    #modal-gabung-kelas .modal-input.is-error {
        border-color: #f08a8a;
        background: #fffafa;
    }
    #modal-gabung-kelas .modal-input.is-error:focus {
        border-color: #dc2626;
        box-shadow: 0 0 0 4px rgba(220, 38, 38, .13);
    }

    #modal-gabung-kelas .modal-input.kode {
        font-family: ui-monospace, 'SF Mono', Menlo, Consolas, monospace;
        letter-spacing: .02em;
    }

    /* ---------- Teks bantuan & error ---------- */
    #modal-gabung-kelas .modal-bantuan,
    #modal-gabung-kelas .modal-galat {
        display: flex;
        align-items: flex-start;
        gap: 7px;
        margin-top: 8px;
        line-height: 1.4;
    }
    #modal-gabung-kelas .modal-bantuan svg,
    #modal-gabung-kelas .modal-galat svg {
        flex: none;
        width: 16px;
        height: 16px;
        margin-top: 1px;
    }
    #modal-gabung-kelas .modal-bantuan svg { color: #7d8ca8; }
    #modal-gabung-kelas .modal-galat[hidden] { display: none; }

    /* ---------- Tombol aksi ---------- */
    #modal-gabung-kelas .baris-tombol {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 30px;
        padding-top: 24px;
        border-top: 1px solid #e8edf6;
    }

    #modal-gabung-kelas .modal-batal,
    #modal-gabung-kelas #tombol-simpan-gabung {
        height: 52px;
        padding: 0 26px;
        border-radius: 14px;
        font-weight: 700;
        cursor: pointer;
        transition: transform .2s, box-shadow .2s, background .2s, border-color .2s;
    }

    #modal-gabung-kelas .modal-batal {
        background: #fff;
        border: 1.5px solid #d3dcec;
    }
    #modal-gabung-kelas .modal-batal:hover { background: #f4f7fc; border-color: #b4c3de; }

    #modal-gabung-kelas #tombol-simpan-gabung {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        border: 0;
        background: linear-gradient(145deg, #1a3266 0%, #315da8 100%);
        box-shadow: 0 10px 22px rgba(26, 50, 102, .30), inset 0 1px 0 rgba(255, 255, 255, .22);
    }
    #modal-gabung-kelas #tombol-simpan-gabung:hover:not(:disabled) {
        transform: translateY(-2px);
        box-shadow: 0 14px 28px rgba(26, 50, 102, .36), inset 0 1px 0 rgba(255, 255, 255, .22);
    }
    #modal-gabung-kelas #tombol-simpan-gabung:disabled { opacity: .75; cursor: wait; }
    #modal-gabung-kelas #tombol-simpan-gabung svg { width: 18px; height: 18px; }

    #modal-gabung-kelas #tombol-simpan-gabung .putar {
        display: none;
        width: 18px;
        height: 18px;
        border-radius: 999px;
        border: 2.5px solid rgba(255, 255, 255, .35);
        border-top-color: #fff;
        animation: putar-gabung .7s linear infinite;
    }
    #modal-gabung-kelas #tombol-simpan-gabung.memuat .putar { display: block; }
    #modal-gabung-kelas #tombol-simpan-gabung.memuat .ikon-tambah { display: none; }

    @keyframes putar-gabung { to { transform: rotate(360deg); } }

    /* Fokus keyboard yang jelas untuk tombol */
    #modal-gabung-kelas button:focus-visible {
        outline: 3px solid rgba(49, 93, 168, .45);
        outline-offset: 2px;
    }

    /* =====================================================
       UKURAN & WARNA TULISAN
       Mau lebih besar / lebih kecil? Ubah angka font-size di bawah.
       Mau ganti warna? Ubah nilai color (#000 = hitam pekat).
       Teks tombol "Gabung Kelas" sengaja dipisah dan tetap putih.
    ====================================================== */
    #modal-gabung-kelas .kotak-modal  { color: #000; }
    #modal-gabung-kelas .modal-judul  { font-size: 32px; font-weight: 800; line-height: 1.15; color: #000; letter-spacing: -.01em; }
    #modal-gabung-kelas .modal-sub    { font-size: 17px; color: #1e293b; margin-top: 4px; line-height: 1.4; }
    #modal-gabung-kelas .modal-sub strong { color: #000; }
    #modal-gabung-kelas .modal-label  { font-size: 16px; font-weight: 700; color: #000; }
    #modal-gabung-kelas .modal-input  { font-size: 17px; color: #000; }
    #modal-gabung-kelas .modal-bantuan { font-size: 14px; color: #475569; }
    #modal-gabung-kelas .modal-galat  { font-size: 14px; color: #dc2626; } /* pesan error tetap merah */
    #modal-gabung-kelas .modal-batal  { font-size: 16px; color: #000; }
    #modal-gabung-kelas #tombol-simpan-gabung { font-size: 16px; color: #fff; }
    #modal-gabung-kelas ::placeholder { color: #64748b; opacity: 1; font-family: inherit; letter-spacing: 0; } /* contoh isian dibuat abu-abu agar beda dengan isian asli */

    /* =====================================================
       LAYAR KECIL
    ====================================================== */
    @media (max-width: 520px) {
        #modal-gabung-kelas { padding: 14px; }
        #modal-gabung-kelas .kepala-modal { padding: 26px 22px 22px; gap: 14px; }
        #modal-gabung-kelas .ikon-kepala { width: 48px; height: 48px; border-radius: 15px; }
        #modal-gabung-kelas .ikon-kepala svg { width: 24px; height: 24px; }
        #modal-gabung-kelas .modal-judul { font-size: 24px; padding-right: 30px; }
        #modal-gabung-kelas .modal-sub { font-size: 15px; }
        #modal-gabung-kelas .badan-modal { padding: 22px 22px 26px; }
        #modal-gabung-kelas .baris-tombol { flex-direction: column-reverse; align-items: stretch; }
    }

    @media (prefers-reduced-motion: reduce) {
        #modal-gabung-kelas,
        #modal-gabung-kelas .kotak-modal,
        #modal-gabung-kelas .tombol-tutup,
        #modal-gabung-kelas #tombol-simpan-gabung { transition: none; }
        #modal-gabung-kelas #tombol-simpan-gabung .putar { animation-duration: 1.6s; }
    }
</style>
<div id="modal-gabung-kelas"
     class="{{ $bukaOtomatisGabung ? 'active' : '' }}"
     role="dialog" aria-modal="true" aria-labelledby="judul-modal-gabung">

    <div class="kotak-modal">

        {{-- Kepala --}}
        <div class="kepala-modal">
            <div class="ikon-kepala" aria-hidden="true">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM3 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 9.374 21c-2.331 0-4.512-.645-6.374-1.766Z"/>
                </svg>
            </div>

            <div>
                <h2 id="judul-modal-gabung" class="modal-judul">Gabung Kelas</h2>
                <p class="modal-sub">Masukkan <strong>kode kelas</strong> dari guru yang membuatnya, lalu isi mapel yang kamu ajar.</p>
            </div>

            <button type="button" onclick="tutupModalGabung()" aria-label="Tutup" class="tombol-tutup">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div class="badan-modal">
            <form method="POST" action="{{ route('guru.kelas.gabung.submit') }}" id="form-gabung-kelas" novalidate>
                @csrf
                <input type="hidden" name="_form" value="gabung-kelas">

                {{-- Kode Kelas --}}
                <div class="grup-isian">
                    <label for="gabung_kode_kelas" class="modal-label">Kode Kelas</label>
                    <div class="kolom">
                        <svg class="ikon-isian" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 8.25h15m-16.5 7.5h15m-1.8-13.5-3.9 19.5m-2.1-19.5-3.9 19.5"/>
                        </svg>
                        <input type="text" name="kode_kelas" id="gabung_kode_kelas" maxlength="20" autocomplete="off" spellcheck="false"
                               value="{{ $dariFormGabung ? old('kode_kelas') : '' }}"
                               placeholder="Contoh: TKJ1-2026"
                               class="modal-input kode {{ $galatGabung('kode_kelas') }}">
                    </div>
                    <p class="modal-bantuan">
                        <svg fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-7-4a1 1 0 1 1-2 0 1 1 0 0 1 2 0ZM9 9a.75.75 0 0 0 0 1.5h.253a.25.25 0 0 1 .244.304l-.459 2.066A1.75 1.75 0 0 0 10.747 15H11a.75.75 0 0 0 0-1.5h-.253a.25.25 0 0 1-.244-.304l.459-2.066A1.75 1.75 0 0 0 9.253 9H9Z" clip-rule="evenodd"/></svg>
                        <span>Minta kode ini ke guru yang membuat kelas. Huruf besar atau kecil sama saja.</span>
                    </p>
                    <p class="modal-galat" data-galat="kode_kelas" hidden>
                        <svg fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-8-5a.75.75 0 0 1 .75.75v4.5a.75.75 0 0 1-1.5 0v-4.5A.75.75 0 0 1 10 5Zm0 10a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd"/></svg>
                        <span>Wajib diisi.</span>
                    </p>
                    @if ($dariFormGabung) @error('kode_kelas')
                        <p class="modal-galat">
                            <svg fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-8-5a.75.75 0 0 1 .75.75v4.5a.75.75 0 0 1-1.5 0v-4.5A.75.75 0 0 1 10 5Zm0 10a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd"/></svg>
                            <span>{{ $message }}</span>
                        </p>
                    @enderror @endif
                </div>

                {{-- Mata Pelajaran (diketik manual, ada saran dari mapel yang sudah ada) --}}
                <div class="grup-isian">
                    <label for="gabung_nama_mapel" class="modal-label">Mata Pelajaran</label>
                    <div class="kolom">
                        <svg class="ikon-isian" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25"/>
                        </svg>
                        <input type="text" name="nama_mapel" id="gabung_nama_mapel" maxlength="255" autocomplete="off" list="gabung-daftar-mapel"
                               value="{{ $dariFormGabung ? old('nama_mapel') : '' }}"
                               placeholder="Contoh: Administrasi Infrastruktur Jaringan"
                               class="modal-input {{ $galatGabung('nama_mapel') }}">
                        <datalist id="gabung-daftar-mapel">
                            @foreach (($mapelList ?? collect()) as $m)
                                <option value="{{ $m->nama_mapel }}"></option>
                            @endforeach
                        </datalist>
                    </div>
                    <p class="modal-bantuan">
                        <svg fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-7-4a1 1 0 1 1-2 0 1 1 0 0 1 2 0ZM9 9a.75.75 0 0 0 0 1.5h.253a.25.25 0 0 1 .244.304l-.459 2.066A1.75 1.75 0 0 0 10.747 15H11a.75.75 0 0 0 0-1.5h-.253a.25.25 0 0 1-.244-.304l.459-2.066A1.75 1.75 0 0 0 9.253 9H9Z" clip-rule="evenodd"/></svg>
                        <span>Mapel yang kamu ajar di kelas ini. Belum ada di daftar? Otomatis dibuat dari yang kamu ketik.</span>
                    </p>
                    <p class="modal-galat" data-galat="nama_mapel" hidden>
                        <svg fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-8-5a.75.75 0 0 1 .75.75v4.5a.75.75 0 0 1-1.5 0v-4.5A.75.75 0 0 1 10 5Zm0 10a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd"/></svg>
                        <span>Isi mata pelajaran dulu.</span>
                    </p>
                    @if ($dariFormGabung) @error('nama_mapel')
                        <p class="modal-galat">
                            <svg fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-8-5a.75.75 0 0 1 .75.75v4.5a.75.75 0 0 1-1.5 0v-4.5A.75.75 0 0 1 10 5Zm0 10a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd"/></svg>
                            <span>{{ $message }}</span>
                        </p>
                    @enderror @endif
                </div>

                {{-- Tombol --}}
                <div class="baris-tombol">
                    <button type="button" onclick="tutupModalGabung()" class="modal-batal">Batal</button>

                    <button type="submit" id="tombol-simpan-gabung">
                        <svg class="ikon-tambah" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9"/>
                        </svg>
                        <span class="putar" aria-hidden="true"></span>
                        <span id="teks-simpan-gabung">Gabung Kelas</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    (function () {
        var modal = document.getElementById('modal-gabung-kelas');
        var form  = document.getElementById('form-gabung-kelas');
        var FIELD = ['kode_kelas', 'nama_mapel'];

        window.bukaModalGabung = function (e) {
            if (e) e.preventDefault();
            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
            setTimeout(function () { document.getElementById('gabung_kode_kelas').focus(); }, 250);
        };

        window.tutupModalGabung = function () {
            modal.classList.remove('active');
            document.body.style.overflow = '';

            // buang ?gabung=1 dari alamat supaya tidak terbuka lagi saat halaman di-refresh
            var url = new URL(window.location.href);
            if (url.searchParams.has('gabung')) {
                url.searchParams.delete('gabung');
                history.replaceState({}, '', url.pathname + url.search);
            }
        };

        // klik area gelap di luar kotak = tutup
        modal.addEventListener('mousedown', function (e) {
            if (e.target === modal) tutupModalGabung();
        });

        // tombol Esc = tutup
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && modal.classList.contains('active')) tutupModalGabung();
        });

        // begitu mulai mengetik, tanda merah di isian itu dihilangkan
        FIELD.forEach(function (nama) {
            form.elements[nama].addEventListener('input', function () {
                this.classList.remove('is-error');
                var pesan = form.querySelector('[data-galat="' + nama + '"]');
                if (pesan) pesan.hidden = true;
                // pesan dari server (di bawah isian ini) ikut disembunyikan
                var induk = this.closest('.grup-isian');
                if (induk) induk.querySelectorAll('.modal-galat:not([data-galat])').forEach(function (p) { p.hidden = true; });
            });
        });

        // cek isian wajib sebelum dikirim
        form.addEventListener('submit', function (e) {
            var salah = false;
            var pertama = null;

            FIELD.forEach(function (nama) {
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
            var tombol = document.getElementById('tombol-simpan-gabung');
            tombol.disabled = true;
            tombol.classList.add('memuat');
            document.getElementById('teks-simpan-gabung').textContent = 'Menggabungkan…';
        });

        // modal terbuka otomatis (error validasi / ?gabung=1)
        if (modal.classList.contains('active')) {
            document.body.style.overflow = 'hidden';
            // fokus ke isian yang bermasalah (kalau ada), kalau tidak ke kode kelas
            var salahServer = form.querySelector('.modal-input.is-error');
            setTimeout(function () { (salahServer || form.elements['kode_kelas']).focus(); }, 250);
        }
    })();
</script>
