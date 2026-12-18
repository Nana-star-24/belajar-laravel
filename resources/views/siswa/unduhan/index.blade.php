@extends('layouts.app')
@section('title', 'Unduhan - Konekta')
@section('page-title', 'Unduhan')

@section('content')

{{-- kartu notifikasi & konfirmasi hapus (tengah layar) --}}
@include('siswa.kuis._notif-jawaban')

<style>
    /* =========================================================
       HERO — TIDAK DIUBAH
       ========================================================= */
    .tkj-page-hero {
        background: #1b376f !important;
        border-radius: 2rem !important;
        padding: 1.75rem 1.5rem !important;
        margin-bottom: 1.5rem !important;
        box-shadow: 0 18px 28px -18px rgba(15, 38, 86, .55) !important;
        min-height: 232px;
    }

    @media (min-width: 768px) {
        .tkj-page-hero {
            padding: 1.75rem 1.6rem !important;
        }
    }

    .tkj-page-hero h1,
    .tkj-page-hero h2 {
        letter-spacing: -.035em !important;
        font-weight: 800 !important;
    }

    .tkj-page-hero p {
        line-height: 1.55 !important;
    }

    .tkj-page-hero > div:not(.absolute),
    .tkj-page-hero .relative {
        position: relative;
        z-index: 10;
    }

    .tkj-page-hero .bg-white\/10,
    .tkj-page-hero .bg-white\/15 {
        border-color: rgba(255,255,255,.13) !important;
        background: rgba(255,255,255,.09) !important;
    }

    .tkj-page-hero .rounded-full {
        border-radius: 9999px !important;
    }

    .tkj-page-hero .rounded-3xl,
    .tkj-page-hero .rounded-2xl {
        border-radius: 1rem !important;
    }

    .tkj-page-hero .text-blue-100 {
        color: #dbeafe !important;
    }

    .tkj-page-hero .text-blue-200 {
        color: #bfdbfe !important;
    }

    .tkj-page-hero .absolute {
        pointer-events: none;
    }


    /* =========================================================
       AREA DOWNLOAD
       FULL WIDTH
       ========================================================= */

    .download-wrap {
        width: 100%;
        max-width: none;
        margin: 0;

        /* Responsif mengikuti lebar area konten (bukan lebar layar),
           karena di layar >= 768px sebagian lebar dipakai sidebar. */
        container-type: inline-size;
        container-name: unduhan;
    }

    .download-panel {
        width: 100%;
        position: relative;
        overflow: hidden;

        border: 1px solid rgba(211, 226, 247, .9);
        border-radius: 24px;

        background:
            linear-gradient(
                180deg,
                rgba(255,255,255,.99),
                rgba(248,251,255,.99)
            );

        box-shadow:
            0 20px 45px rgba(31, 63, 108, .07),
            0 4px 14px rgba(31, 63, 108, .035),
            inset 0 1px 0 rgba(255,255,255,.95);
    }

    .download-panel::before {
        content: "";
        position: absolute;

        width: 420px;
        height: 220px;

        left: -170px;
        top: 20px;

        border-radius: 50%;

        background: rgba(82, 153, 255, .07);

        filter: blur(40px);

        pointer-events: none;
    }


    /* =========================================================
       HEADER FILE
       ========================================================= */

    .download-panel-head {
        width: 100%;

        position: relative;
        z-index: 2;

        display: flex;
        align-items: center;

        gap: 13px;

        min-height: 76px;

        padding: 13px 22px;

        border-bottom: 1px solid #e9eff7;

        background:
            linear-gradient(
                100deg,
                #ffffff 0%,
                #f7faff 100%
            );
    }

    .download-folder {
        width: 43px;
        height: 43px;

        flex: 0 0 auto;

        display: grid;
        place-items: center;

        border-radius: 14px;

        background:
            linear-gradient(
                145deg,
                #eef6ff,
                #e3efff
            );

        border: 1px solid #d8e9ff;

        box-shadow:
            0 7px 16px rgba(40, 112, 214, .08),
            inset 0 1px 0 #fff;
    }

    .download-panel-head-title {
        margin: 0;

        color: #183d76;

        font-size: 17px;
        line-height: 1.2;

        font-weight: 850;

        letter-spacing: -.02em;
    }

    .download-panel-head-sub {
        margin: 4px 0 0;

        color: #9aaac1;

        font-size: 12px;
        line-height: 1.3;
    }


    /* =========================================================
       LIST
       ========================================================= */

    .download-list {
        position: relative;
        z-index: 2;

        width: 100%;

        padding: 12px;

        display: flex;
        flex-direction: column;

        gap: 12px;

        box-sizing: border-box;
    }


    /* =========================================================
       FILE CARD
       ========================================================= */

    .download-item {
        --accent: #2874ef;
        --accent-light: #eaf3ff;
        --accent-border: #bfdcff;

        position: relative;

        width: 100%;

        min-height: 145px;

        display: flex;
        align-items: center;

        gap: 24px;

        padding: 18px 26px;

        box-sizing: border-box;

        overflow: hidden;

        text-decoration: none !important;

        border-radius: 18px;

        border: 1px solid var(--accent-border);

        background:
            radial-gradient(
                circle at 10% 50%,
                rgba(73, 145, 255, .10),
                transparent 22%
            ),
            linear-gradient(
                105deg,
                #fafdff 0%,
                #f7fbff 52%,
                #ffffff 100%
            );

        box-shadow:
            0 10px 24px rgba(41, 85, 139, .055),
            inset 0 1px 0 rgba(255,255,255,.95);

        transition:
            transform .28s ease,
            box-shadow .28s ease,
            border-color .28s ease;
    }

    .download-item::before {
        content: "";

        position: absolute;

        left: 0;
        top: 13px;
        bottom: 13px;

        width: 3px;

        border-radius: 0 5px 5px 0;

        background:
            linear-gradient(
                180deg,
                var(--accent-light),
                var(--accent)
            );

        opacity: .9;
    }

    .download-item:hover {
        transform: translateY(-2px);

        border-color: var(--accent);

        box-shadow:
            0 17px 32px rgba(41, 85, 139, .09),
            0 0 28px rgba(52, 130, 245, .08);
    }

    .download-item.disabled .file-visual,
    .download-item.disabled .file-info {
        opacity: .55;
    }

    .file-action {
        gap: 10px;
    }

    .file-action a,
    .file-action button {
        text-decoration: none !important;
        cursor: pointer;
        font-family: inherit;
    }

    .file-action form {
        margin: 0;
    }

    .download-button.danger {
        min-width: 104px;

        color: #dc2626;

        background: #fff;

        border: 1px solid #fecaca;

        box-shadow: 0 5px 13px rgba(220, 38, 38, .07);
    }

    .download-button.danger:hover {
        background: #fef2f2;

        border-color: #f87171;
    }

    .download-item:hover .download-button.danger {
        transform: none;

        box-shadow: 0 5px 13px rgba(220, 38, 38, .12);
    }


    /* =========================================================
       VISUAL FILE
       ========================================================= */

    .file-visual {
        position: relative;

        width: 150px;
        height: 92px;

        flex: 0 0 150px;

        display: grid;
        place-items: center;
    }

    .file-visual::before {
        content: "";

        position: absolute;

        width: 110px;
        height: 48px;

        left: 20px;
        bottom: 8px;

        border-radius: 50%;

        background: var(--accent);

        opacity: .09;

        filter: blur(9px);
    }

    .file-visual::after {
        content: "";

        position: absolute;

        width: 108px;
        height: 27px;

        left: 21px;
        bottom: 12px;

        border-radius: 50%;

        border: 1px solid var(--accent-border);

        background: rgba(255,255,255,.45);

        transform:
            perspective(80px)
            rotateX(55deg);

        box-shadow:
            0 5px 12px rgba(52, 103, 170, .08);
    }


    /* =========================================================
       FILE PAPER
       ========================================================= */

    .file-paper {
        position: relative;
        z-index: 3;

        width: 62px;
        height: 74px;

        display: flex;

        align-items: flex-end;
        justify-content: center;

        padding-bottom: 12px;

        border-radius: 8px 8px 10px 10px;

        background:
            linear-gradient(
                145deg,
                #ffffff,
                #edf5ff
            );

        border: 1px solid rgba(112, 158, 214, .35);

        box-shadow:
            0 10px 17px rgba(42, 82, 137, .14),
            inset 0 1px 0 #fff;

        transform:
            perspective(180px)
            rotateY(-9deg)
            rotateZ(-2deg);
    }

    .file-paper::before {
        content: "";

        position: absolute;

        right: 0;
        top: 0;

        width: 18px;
        height: 18px;

        background:
            linear-gradient(
                225deg,
                #d6e8ff 50%,
                transparent 51%
            );

        border-radius: 0 7px 0 5px;
    }


    /* =========================================================
       FILE ICON
       ========================================================= */

    .file-paper-icon {
        position: relative;
        z-index: 2;

        width: 38px;
        height: 44px;

        display: grid;
        place-items: center;

        border-radius: 6px;

        color: white;

        font-size: 18px;

        font-weight: 900;

        background:
            linear-gradient(
                145deg,
                #ff8059,
                #ed4b2f
            );

        box-shadow:
            0 5px 10px rgba(238, 81, 45, .22);
    }

    .file-paper-icon.pdf {
        background:
            linear-gradient(
                145deg,
                #ef6464,
                #d93636
            );
    }

    .file-paper-icon.word {
        background:
            linear-gradient(
                145deg,
                #4d9cff,
                #1769d8
            );
    }

    .file-paper-icon.excel {
        background:
            linear-gradient(
                145deg,
                #40b978,
                #16834e
            );
    }

    .file-paper-icon.zip {
        background:
            linear-gradient(
                145deg,
                #a1b4cf,
                #7186a5
            );
    }

    .file-paper-icon.image {
        background:
            linear-gradient(
                145deg,
                #8e75ff,
                #6446e8
            );
    }


    /* =========================================================
       DEKORASI VISUAL
       ========================================================= */

    .file-rays {
        position: absolute;

        z-index: 1;

        left: 8px;
        top: 9px;

        width: 122px;
        height: 68px;

        border-radius: 50%;

        border:
            1px solid rgba(99, 157, 229, .14);

        box-shadow:
            0 0 0 12px rgba(99,157,229,.025),
            0 0 0 24px rgba(99,157,229,.018);
    }


    /* =========================================================
   INFORMASI FILE — DIPERBESAR
   ========================================================= */

.file-info {
    min-width: 0;
    flex: 1 1 auto;
    padding: 5px 0;
}

.file-name {
    margin: 0;

    color: #173c78;

    font-size: 20px;
    line-height: 1.4;

    font-weight: 850;

    letter-spacing: -.02em;

    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.file-meta {
    display: flex;

    flex-wrap: wrap;

    align-items: center;

    gap: 10px;

    margin-top: 10px;

    color: #8298b8;

    font-size: 13px;

    line-height: 1.5;
}

.meta-pill {
    display: inline-flex;

    align-items: center;

    gap: 6px;

    white-space: nowrap;
}

.meta-judul {
    white-space: normal;
    min-width: 0;
    overflow-wrap: anywhere;
}

.meta-dot {
    flex: 0 0 6px;
    width: 6px;
    height: 6px;

    border-radius: 50%;

    background: var(--accent);

    box-shadow:
        0 0 0 3px var(--accent-light);
}

.meta-separator {
    color: #b8c7da;

    font-size: 12px;
}


    /* =========================================================
       BUTTON
       ========================================================= */

    .file-action {
        flex: 0 0 auto;

        display: flex;

        align-items: center;

        margin-left: auto;
    }

    .download-button {
        display: inline-flex;

        align-items: center;
        justify-content: center;

        gap: 11px;

        min-width: 156px;

        height: 56px;

        padding: 0 26px;

        border-radius: 999px;

        color: #fff;

        background:
            linear-gradient(
                135deg,
                #4a97ff,
                #1763e6
            );

        box-shadow:
            0 12px 26px rgba(38, 112, 235, .30),
            0 0 0 4px rgba(61, 140, 255, .10),
            inset 0 1px 0 rgba(255,255,255,.4);

        font-size: 16px;

        letter-spacing: .01em;

        border: 0;

        font-weight: 800;

        transition: .25s ease;
    }

    .download-button.outline {
        color: #2874e8;

        background: #fff;

        border: 1px solid #8bb9ff;

        box-shadow:
            0 5px 13px rgba(49, 115, 218, .07);
    }

    .download-item:hover
    .download-button:not(.outline) {
        transform: translateX(-2px);

        box-shadow:
            0 12px 23px rgba(38, 112, 235, .28),
            inset 0 1px 0 rgba(255,255,255,.4);
    }

    .download-item:hover
    .download-button.outline {
        background: #eff6ff;

        transform: translateX(-2px);
    }



    /* ---- tombol aksi diperbesar ---- */

    .file-action {
        gap: 14px;
    }

    .download-button svg {
        width: 20px;
        height: 20px;
        flex: 0 0 auto;
    }

    .file-action a.download-button:hover,
    .file-action button.download-button:hover {
        transform: translateY(-2px) !important;
    }

    .file-action a.download-button:active,
    .file-action button.download-button:active {
        transform: scale(.97) !important;
    }

    .file-action a.download-button:hover {
        box-shadow:
            0 16px 32px rgba(38, 112, 235, .38),
            0 0 0 5px rgba(61, 140, 255, .14) !important;
    }

    .download-button.danger {
        min-width: 142px;

        border-width: 1.5px;

        font-weight: 800;

        background: linear-gradient(180deg, #fff, #fff6f6);
    }

    .download-button.danger:hover {
        color: #fff;

        background: linear-gradient(135deg, #f26a6a, #dc2626);

        border-color: #dc2626;
    }

    .download-item:hover .download-button.danger:hover {
        box-shadow:
            0 14px 28px rgba(220, 38, 38, .30),
            0 0 0 5px rgba(248, 113, 113, .16);
    }

    .download-button.outline {
        font-size: 15px;
    }

    /* =========================================================
       EMPTY
       ========================================================= */

    .download-empty {
        padding: 65px 25px;

        text-align: center;
    }

    .download-empty-icon {
        width: 76px;
        height: 76px;

        margin: 0 auto 16px;

        display: grid;
        place-items: center;

        border-radius: 23px;

        background: #eef6ff;

        border: 1px solid #dbeaff;

        font-size: 32px;
    }


    /* =========================================================
       PAGINATION
       ========================================================= */

    .download-pagination {
        margin-top: 18px;
    }


    /* =========================================================
       RESPONSIF (mengikuti lebar area konten)
       > 920px  : tampilan lebar (kartu satu baris)
       <= 920px : sedikit lebih ringkas
       <= 740px : kartu bertumpuk, tombol di baris bawah
       <= 440px : ekstra ringkas untuk HP kecil
       ========================================================= */

    @container unduhan (max-width: 920px) {

        .download-item {
            gap: 18px;
            padding: 16px 20px;
        }

        .file-visual {
            width: 116px;
            flex-basis: 116px;
        }

        .file-name {
            font-size: 18px;
        }

        .download-button {
            min-width: 120px;
            height: 50px;
            font-size: 14px;
        }

        .download-button.danger {
            min-width: 116px;
        }
    }


    @container unduhan (max-width: 740px) {

        .download-panel {
            border-radius: 20px;
        }

        .download-panel-head {
            min-height: 0;
            padding: 12px 16px;
        }

        .download-panel-head-title {
            font-size: 16px;
        }

        .download-list {
            padding: 10px;
            gap: 10px;
        }

        .download-item {
            flex-wrap: wrap;
            align-items: flex-start;
            gap: 12px 14px;

            min-height: 0;
            padding: 14px 14px 14px 16px;

            border-radius: 16px;
        }

        /* ikon file diperkecil, hiasan 3D dihilangkan supaya tidak makan tempat */
        .file-visual {
            width: 68px;
            height: 76px;
            flex: 0 0 68px;
        }

        .file-visual::before,
        .file-visual::after,
        .file-rays {
            display: none;
        }

        .file-paper {
            transform:
                perspective(180px)
                rotateY(-9deg)
                rotateZ(-2deg)
                scale(.9);
        }

        .file-info {
            flex: 1 1 0;
            min-width: 0;
            padding: 0;
            align-self: center;
        }

        /* nama file boleh 2 baris, bukan terpotong "..." di tengah */
        .file-name {
            font-size: 16px;
            line-height: 1.35;

            white-space: normal;
            display: -webkit-box;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 2;
            overflow-wrap: anywhere;
        }

        .file-meta {
            gap: 4px 8px;
            margin-top: 8px;
            font-size: 12px;
        }

        .file-meta + .file-meta {
            margin-top: 5px !important;
        }

        /* tombol pindah ke baris bawah, selebar kartu, teks tetap terlihat */
        .file-action {
            flex: 1 1 100%;
            width: 100%;
            margin-left: 0;
            gap: 10px;
        }

        .file-action > a,
        .file-action > span,
        .file-action > form {
            flex: 1 1 0;
            min-width: 0;
        }

        .file-action .download-button,
        .file-action .download-button.danger {
            width: 100%;
            min-width: 0;
            height: 46px;
            padding: 0 14px;
            gap: 8px;
            font-size: 14px;
        }

        .download-button svg {
            width: 18px;
            height: 18px;
        }

        .download-empty {
            padding: 48px 20px;
        }

        .download-pagination {
            margin-top: 14px;
            overflow-x: auto;
        }
    }


    @container unduhan (max-width: 440px) {

        .download-list {
            padding: 8px;
            gap: 8px;
        }

        .download-item {
            gap: 10px 12px;
            padding: 12px 12px 12px 14px;
        }

        .file-visual {
            width: 52px;
            height: 62px;
            flex-basis: 52px;
        }

        .file-paper {
            transform:
                perspective(180px)
                rotateY(-9deg)
                rotateZ(-2deg)
                scale(.76);
        }

        .file-name {
            font-size: 15px;
        }

        .file-action .download-button,
        .file-action .download-button.danger {
            height: 44px;
            padding: 0 10px;
        }
    }

</style>


{{-- =========================================================
     HERO / BANNER BIRU
     TIDAK DIUBAH
     ========================================================= --}}

<div class="tkj-page-hero relative overflow-hidden rounded-[28px] bg-gradient-to-br from-[#182f62] p-7 md:p-9 mb-6 text-white shadow-xl">

    <div class="absolute -right-16 -top-16 w-64 h-64 bg-white/10 rounded-full"></div>

    <div class="absolute -left-10 -bottom-24 w-52 h-52 bg-blue-300/10 rounded-full"></div>

    <div class="absolute right-8 bottom-5 opacity-10">

        <svg
            class="w-32 h-32 md:w-40 md:h-40"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
        >

            <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="1"
                d="M12 3v12m0 0l4-4m-4 4l-4-4M5 17v2a2 2 0 002 2h10a2 2 0 002-2v-2"
            />

        </svg>

    </div>


    <div class="relative z-10">

        {{-- Badge --}}

        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/15 backdrop-blur-md border border-white/20 text-xs font-semibold mb-5">

            <span class="text-base">
                📥
            </span>

            Pusat File Siswa

        </div>


        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-6">

            <div>

                <h2 class="text-3xl md:text-4xl font-bold tracking-tight mb-3">
                    Riwayat Unduhan
                </h2>

                <p class="text-blue-100 text-sm md:text-base max-w-2xl leading-relaxed">

                    Semua file materi dan asesmen yang pernah kamu unduh tersimpan di sini.
                    Kamu bisa melihat kembali dan mengunduh file kapan saja.

                </p>

            </div>


            {{-- Statistik --}}

            <div class="flex items-center gap-3 shrink-0">

                <div class="bg-white/10 backdrop-blur-md border border-white/15 rounded-2xl px-5 py-4 min-w-[120px]">

                    <p class="text-xs text-blue-100 mb-1">
                        Total File
                    </p>

                    <p class="text-2xl font-bold">
                        {{ $unduhan->total() }}
                    </p>

                </div>

            </div>

        </div>

    </div>

</div>



{{-- =========================================================
     DAFTAR FILE
     FULL WIDTH
     ========================================================= --}}

<div class="download-wrap">

    <div class="download-panel">


        {{-- =====================================================
             HEADER
             ===================================================== --}}

        <div class="download-panel-head">

            <div class="download-folder">

                <svg
                    width="21"
                    height="21"
                    viewBox="0 0 24 24"
                    fill="none"
                >

                    <path
                        d="M3.5 7.5A2.5 2.5 0 0 1 6 5h4l2 2h6a2.5 2.5 0 0 1 2.5 2.5v8A2.5 2.5 0 0 1 18 20H6a2.5 2.5 0 0 1-2.5-2.5v-10Z"
                        fill="#FFD96A"
                    />

                    <path
                        d="M3.5 9h17v8.5A2.5 2.5 0 0 1 18 20H6a2.5 2.5 0 0 1-2.5-2.5V9Z"
                        fill="#FFCA3D"
                    />

                    <path
                        d="M3.5 9h17"
                        stroke="#E9AD22"
                        stroke-width="1"
                    />

                </svg>

            </div>


            <div>

                <p class="download-panel-head-title">
                    File yang Pernah Diunduh
                </p>

                <p class="download-panel-head-sub">
                    Buka file kapan saja, atau hapus dari riwayat.
                </p>

            </div>

        </div>



        {{-- =====================================================
             LIST FILE
             ===================================================== --}}

        <div class="download-list">

            @forelse ($unduhan as $u)

                @php

                    $extension = strtolower(
                        pathinfo(
                            $u->nama_file,
                            PATHINFO_EXTENSION
                        )
                    );

                    $iconClass = match($extension) {

                        'pdf' => 'pdf',

                        'doc',
                        'docx' => 'word',

                        'xls',
                        'xlsx',
                        'csv' => 'excel',

                        'zip',
                        'rar',
                        '7z' => 'zip',

                        'png',
                        'jpg',
                        'jpeg',
                        'webp',
                        'gif' => 'image',

                        default => '',
                    };


                    $iconText = match($extension) {

                        'pdf' => 'PDF',

                        'doc',
                        'docx' => 'W',

                        'xls',
                        'xlsx',
                        'csv' => 'X',

                        'zip',
                        'rar',
                        '7z' => 'ZIP',

                        'png',
                        'jpg',
                        'jpeg',
                        'webp',
                        'gif' => 'IMG',

                        default => 'FILE',
                    };


                    $urlBuka = $u->lampiran
                        ? route('siswa.materi.lampiran.unduh', ['lampiran' => $u->lampiran, 'lihat' => 1])
                        : ($u->kuisLampiran
                            ? route('siswa.kuis.lampiran.unduh', ['lampiran' => $u->kuisLampiran, 'lihat' => 1])
                            : ($u->jawabanFile
                                ? route('siswa.kuis.jawaban.unduh', ['file' => $u->jawabanFile, 'lihat' => 1])
                                : ($u->perangkat
                                    ? (in_array($extension, ['pdf', 'txt'], true)
                                        ? route('siswa.perangkat.lihat', $u->perangkat)
                                        : route('siswa.perangkat.unduh', $u->perangkat))
                                    : null)));

                    $isAvailable = (bool) $urlBuka;

                    // Hanya jenis ini yang bisa ditampilkan browser; lainnya akan diunduh saat dibuka
                    $bisaBuka = in_array($extension, ['pdf', 'jpg', 'jpeg', 'png', 'gif', 'txt', 'mp4'], true);

                @endphp



                {{-- =================================================
                     FILE ITEM
                     ================================================= --}}

                <div
                    class="download-item {{ $isAvailable ? '' : 'disabled' }}"

                    style="
                        --accent:
                        {{ $iconClass === 'zip'
                            ? '#7d93b5'
                            : ($iconClass === 'word'
                                ? '#2874df'
                                : '#2874ef')
                        }};

                        --accent-light:
                        {{ $iconClass === 'zip'
                            ? '#eef2f7'
                            : '#eaf3ff'
                        }};

                        --accent-border:
                        {{ $iconClass === 'zip'
                            ? '#d7e1ee'
                            : '#c7defc'
                        }};
                    "
                >


                    {{-- =================================================
                         VISUAL FILE
                         ================================================= --}}

                    <div class="file-visual">

                        <span class="file-rays"></span>


                        <div class="file-paper">


                            <div class="file-paper-icon {{ $iconClass }}">


                                @if (
                                    $extension === 'zip' ||
                                    $extension === 'rar' ||
                                    $extension === '7z'
                                )

                                    <svg
                                        width="24"
                                        height="27"
                                        viewBox="0 0 24 27"
                                        fill="none"
                                    >

                                        <path
                                            d="M7 2h10l4 4v17a2 2 0 0 1-2 2H7a4 4 0 0 1-4-4V6a4 4 0 0 1 4-4Z"
                                            fill="rgba(255,255,255,.96)"
                                        />

                                        <path
                                            d="M12 5v3m0 2v3m0 2v3m0 2v2"
                                            stroke="#7186a5"
                                            stroke-width="2"
                                            stroke-linecap="round"
                                        />

                                    </svg>

                                @else

                                    <span
                                        style="
                                            font-size:
                                            {{ strlen($iconText) > 3
                                                ? '8px'
                                                : '18px'
                                            }};
                                        "
                                    >
                                        {{ $iconText }}
                                    </span>

                                @endif

                            </div>

                        </div>

                    </div>



                    {{-- =================================================
                         INFORMASI FILE
                         ================================================= --}}

                    <div class="file-info">

                        <p
                            class="file-name"
                            title="{{ $u->nama_file }}"
                        >
                            {{ $u->nama_file }}
                        </p>


                        {{-- Metadata pertama --}}

                        <div class="file-meta">

                            <span class="meta-pill">

                                <span class="meta-dot"></span>

                                {{ strtoupper($extension ?: 'FILE') }}

                            </span>


                            @if ($u->materi)

                                <span class="meta-separator">
                                    •
                                </span>

                                <span class="meta-pill meta-judul">

                                    {{ $u->materi->judul }}

                                </span>

                            @elseif ($u->perangkat)

                                <span class="meta-separator">
                                    •
                                </span>

                                <span class="meta-pill meta-judul">

                                    {{ $u->perangkat->jenis === 'rpp' ? 'RPP' : 'Modul Ajar' }}: {{ $u->perangkat->judul }}

                                </span>

                            @elseif ($u->kuis)

                                <span class="meta-separator">
                                    •
                                </span>

                                <span class="meta-pill meta-judul">

                                    {{ $u->kuis_pengumpulan_file_id ? 'Jawabanmu • ' : '' }}Asesmen {{ $u->kuis->jenis }}: {{ $u->kuis->judul }}

                                </span>

                            @endif


                            <span class="meta-separator">
                                •
                            </span>


                            <span class="meta-pill">

                                {{ $u->jumlah_unduh }}x diunduh

                            </span>

                        </div>



                        {{-- Metadata kedua --}}

                        <div
                            class="file-meta"
                            style="margin-top:7px;"
                        >

                            <span class="meta-pill">

                                <svg
                                    width="13" height="13"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.7"
                                >

                                    <path
                                        d="M4 5.5A2.5 2.5 0 0 1 6.5 3h11A2.5 2.5 0 0 1 20 5.5v13a2.5 2.5 0 0 1-2.5 2.5h-11A2.5 2.5 0 0 1 4 18.5v-13Z"
                                    />

                                    <path
                                        d="M8 8h8M8 12h8M8 16h5"
                                    />

                                </svg>

                                {{ $u->ukuranFormatted() }}

                            </span>


                            <span class="meta-separator">
                                •
                            </span>


                            <span class="meta-pill">

                                <svg
                                    width="13" height="13"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.7"
                                >

                                    <circle
                                        cx="12"
                                        cy="12"
                                        r="9"
                                    />

                                    <path
                                        d="M12 7v5l3 2"
                                    />

                                </svg>

                                {{ $u->updated_at->diffForHumans() }}

                            </span>

                        </div>

                    </div>



                    {{-- =================================================
                         ACTION BUTTON
                         ================================================= --}}

                    <div class="file-action">

                        @if ($isAvailable)

                            <a
                                href="{{ $urlBuka }}"
                                @if ($bisaBuka) target="_blank" rel="noopener" @endif
                                class="download-button"
                            >

                                <svg
                                    width="13"
                                    height="13"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                >

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M2.5 12S6 5 12 5s9.5 7 9.5 7-3.5 7-9.5 7S2.5 12 2.5 12Z"
                                    />

                                    <circle cx="12" cy="12" r="2.6" />

                                </svg>

                                <span class="button-text">
                                    Buka
                                </span>

                            </a>

                        @else

                            <span
                                class="download-button outline"
                                style="color:#9aaac0; border-color:#d7e1ee;"
                            >

                                <span class="button-text">
                                    File dihapus
                                </span>

                            </span>

                        @endif


                        <form
                            method="POST"
                            action="{{ route('siswa.unduhan.destroy', $u) }}"
                            onsubmit="return konfirmHapus(this)"
                            data-konfirm-judul="Hapus dari riwayat?"
                            data-konfirm-pesan="{{ $u->nama_file }} akan dihapus dari riwayat unduhan. Filenya sendiri tidak ikut terhapus."
                        >

                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                class="download-button danger"
                                title="Hapus dari riwayat"
                                aria-label="Hapus dari riwayat"
                            >

                                <svg
                                    width="13"
                                    height="13"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                >

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M4 7h16M10 11v6M14 11v6M6 7l1 12a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2l1-12M9 7V4h6v3"
                                    />

                                </svg>

                                <span class="button-text">
                                    Hapus
                                </span>

                            </button>

                        </form>

                    </div>

                </div>


            @empty


                {{-- =================================================
                     EMPTY STATE
                     ================================================= --}}

                <div class="download-empty">

                    <div class="download-empty-icon">
                        📥
                    </div>


                    <h3 class="font-bold text-slate-700 mb-2">
                        Belum Ada Unduhan
                    </h3>


                    <p class="text-sm text-slate-400 max-w-sm mx-auto leading-relaxed">

                        File yang kamu unduh dari halaman materi atau asesmen akan
                        otomatis tersimpan dan muncul di halaman ini.

                    </p>

                </div>


            @endforelse

        </div>

    </div>



    {{-- =========================================================
         PAGINATION
         ========================================================= --}}

    @if ($unduhan->hasPages())

        <div class="download-pagination">

            {{ $unduhan->links() }}

        </div>

    @endif

</div>

@endsection