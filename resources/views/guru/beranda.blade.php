<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Beranda Guru - Konekta</title>

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>

        /* =========================================================
           GLOBAL
        ========================================================= */

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #06152b;
            color: #f5f7ff;
            overflow-x: hidden;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        button {
            font-family: inherit;
        }

        :root {
            --navy: #06152b;
            --navy-2: #081d38;
            --card: #0a1f3d;

            --blue: #4f8cff;
            --cyan: #38bdf8;
            --purple: #7c5cff;
            --purple-light: #9b8cff;

            --white: #f5f7ff;
            --text: #d8e2f2;
            --muted: #9eafc8;

            --border: rgba(79, 140, 255, 0.25);
        }


        /* =========================================================
           CIRCUIT BACKGROUND
        ========================================================= */

        .guru-page {
            min-height: 100vh;

            background:
                radial-gradient(
                    circle at 85% 10%,
                    rgba(79, 140, 255, 0.12),
                    transparent 28%
                ),
                radial-gradient(
                    circle at 15% 45%,
                    rgba(124, 92, 255, 0.08),
                    transparent 25%
                ),
                var(--navy);

            position: relative;
        }

        .guru-page::before {
            content: "";

            position: fixed;
            inset: 0;

            pointer-events: none;

            opacity: 0.12;

            background-image:
                linear-gradient(
                    rgba(56, 189, 248, 0.18) 1px,
                    transparent 1px
                ),
                linear-gradient(
                    90deg,
                    rgba(56, 189, 248, 0.18) 1px,
                    transparent 1px
                );

            background-size: 80px 80px;

            mask-image:
                linear-gradient(
                    to bottom,
                    black,
                    transparent 90%
                );
        }


        /* =========================================================
           NAVBAR
        ========================================================= */

        #site-nav {
            position: fixed;

            top: 0;
            left: 0;
            right: 0;

            width: 100%;
            height: 76px;

            z-index: 9000;

            background:
                linear-gradient(
                    180deg,
                    rgba(4, 16, 36, 0.96),
                    rgba(4, 16, 36, 0.86)
                );

            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);

            border-bottom:
                1px solid rgba(255, 255, 255, 0.08);

            transition:
                background 0.3s ease,
                box-shadow 0.3s ease;
        }

        #site-nav.scrolled {
            background: rgba(3, 13, 29, 0.97);

            box-shadow:
                0 10px 40px rgba(0, 0, 0, 0.28);
        }

        .nav-container {
            width: 100%;
            height: 76px;

            padding: 0 38px;

            display: grid;

            grid-template-columns:
                 1fr auto auto;

            align-items: center;
        }

        .site-logo {
            justify-self: start;

            display: flex;
            align-items: center;

            gap: 12px;

            color: #ffffff;

            text-decoration: none;

            transition: transform 0.25s ease;
        }

        .site-logo:hover {
            transform: translateY(-1px);
        }

        .site-logo-icon {
            width: 39px;
            height: 39px;

            display: flex;
            align-items: center;
            justify-content: center;

            color: #ffffff;
        }

        .site-logo-icon svg,
        .site-logo-icon i {
            width: 31px;
            height: 31px;
        }

        .site-logo-text {
            font-family: 'Space Grotesk', sans-serif;

            font-size: 32.4px;

            line-height: 1;

            font-weight: 800;

            letter-spacing: -0.6px;
        }

        .nav-menu {
            justify-self: end;
            margin-right: 30px;

            display: flex;
            align-items: center;
            justify-content: center;

            gap: 26px;
        }

        .nav-link {
            position: relative;

            color: #e7edf7;

            text-decoration: none;

            font-family: 'Space Grotesk', sans-serif;

            font-size: 1.6rem;

            font-weight: 700;

            padding: 8px 2px;

            transition:
                color 0.25s ease,
                transform 0.25s ease;
        }

        .nav-link:hover {
            color: #ffffff;

            transform: translateY(-1px);
        }

        .nav-link::after {
            content: "";

            position: absolute;

            left: 0;
            bottom: 0;

            width: 0;
            height: 2px;

            border-radius: 20px;

            background:
                linear-gradient(
                    90deg,
                    #6366f1,
                    #a78bfa
                );

            transition: width 0.3s ease;
        }

        .nav-link:hover::after {
            width: 100%;
        }

        .nav-actions {
            position: relative;
            padding-left: 30px;
            justify-self: end;

            display: flex;
            align-items: center;

            gap: 18px;
        }

        .nav-actions::before {
            content: "";
            position: absolute;
            left: 0;
            top: 50%;
            width: 1px;
            height: 26px;
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-50%);
        }

        .nav-login-link {
            cursor: pointer;
        }

        .nav-daftar-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;

            padding: 10px 20px;

            border-radius: 10px;

            color: #ffffff;

            text-decoration: none;

            font-family: 'Space Grotesk', sans-serif;

            font-size: 1.5rem;

            font-weight: 700;

            background:
                linear-gradient(
                    135deg,
                    #5b46e8,
                    #7c3aed
                );

            box-shadow:
                0 10px 25px rgba(91, 70, 232, 0.28);

            transition:
                transform 0.25s ease,
                box-shadow 0.25s ease;
        }

        .nav-daftar-btn:hover {
            transform: translateY(-2px);

            box-shadow:
                0 14px 30px rgba(91, 70, 232, 0.40);
        }

        .mobile-menu-btn {
            display: none;

            width: 43px;
            height: 43px;

            border:
                1px solid rgba(255, 255, 255, 0.12);

            border-radius: 11px;

            background:
                rgba(255, 255, 255, 0.06);

            color: white;

            align-items: center;
            justify-content: center;

            cursor: pointer;
        }

        #mobile-menu {
            display: none;

            position: fixed;

            top: 76px;

            left: 0;
            right: 0;

            z-index: 8999;

            padding: 20px;

            background:
                rgba(4, 16, 36, 0.98);

            border-bottom:
                1px solid rgba(255, 255, 255, 0.08);

            box-shadow:
                0 20px 40px rgba(0, 0, 0, 0.30);
        }

        #mobile-menu.active {
            display: block;
        }

        .mobile-nav-link {
            display: block;

            color: #ffffff;

            text-decoration: none;

            padding: 13px 15px;

            border-radius: 10px;

            font-size: 16px;

            font-weight: 700;

            transition:
                background 0.2s ease,
                transform 0.2s ease;
        }

        .mobile-nav-link:hover {
            background:
                rgba(99, 102, 241, 0.12);

            transform: translateX(4px);
        }

        .mobile-login-btn,
        .mobile-daftar-btn {
            width: 100%;
            height: 50px;

            margin-top: 8px;

            border: none;

            border-radius: 12px;

            color: #ffffff;

            font-weight: 800;

            cursor: pointer;

            text-decoration: none;

            display: block;

            text-align: center;

            line-height: 50px;
        }

        .mobile-login-btn {
            background:
                rgba(255, 255, 255, 0.06);

            border:
                1px solid rgba(255, 255, 255, 0.15);
        }

        .mobile-daftar-btn {
            background:
                linear-gradient(
                    135deg,
                    #5b46e8,
                    #7c3aed
                );
        }


        /* =========================================================
           HERO
        ========================================================= */

        .guru-hero {
            min-height: 700px;

            padding: 105px 28px 58px;

            position: relative;

            display: flex;
            align-items: center;

            overflow: hidden;
        }

        .guru-hero-container {
            width: 100%;

            max-width: 1240px;

            margin: auto;

            display: grid;

            grid-template-columns:
                minmax(0, 0.94fr)
                minmax(0, 1.06fr);

            gap: 58px;

            align-items: center;
        }

        .guru-hero-content {
            position: relative;
            z-index: 3;
        }

        .guru-badge {
            display: inline-flex;
            align-items: center;

            /* Jarak icon dengan tulisan */
            gap: 10px;

            /* Ukuran badge menyesuaikan font yang lebih besar */
            padding: 10px 18px;

            margin-top:  -27px;
            /* Jarak badge dengan judul Kelola Pembelajaran */
            margin-bottom: 30px;

            border-radius: 999px;

            font-size: 24px;
            font-weight: 700;
            line-height: 1.5;
            letter-spacing: .3px;

            color: #dbeafe;

            background:
                rgba(30, 58, 95, .35);

            border:
                1px solid rgba(96, 165, 250, .45);
        }

        /* Icon mengikuti ukuran font agar proporsional */
        .guru-badge i,
        .guru-badge svg {
            width: 26px;
            height: 26px;

            flex-shrink: 0;
            color: #65b5ff;
        }

        .guru-hero h1 {
            font-size:
                clamp(48px, 5vw, 66px);

            line-height: 1.02;

            letter-spacing: -2.8px;

            font-weight: 800;

            margin-bottom: 24px;
        }

        .guru-gradient-text {
            background:
                linear-gradient(
                    90deg,
                    #6ca5ff,
                    #9b8cff
                );

            -webkit-background-clip: text;
            background-clip: text;

            color: transparent;
        }

        .guru-hero-description {
    font-size: 18px !important;
    line-height: 1.7 !important;
    color: #b8c5d6;
    max-width: 620px;
    margin-bottom: 28px;
}
        

        /* =========================================================
           HERO BUTTONS - UKURAN DIPERBESAR
        ========================================================= */
        .guru-hero-buttons {
            display: flex;
            align-items: center;

            gap: 16px;

            margin-top: 28px;

            flex-wrap: wrap;
        }

        .guru-primary-btn,
        .guru-secondary-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;

            gap: 11px;

            min-height: 56px;

            padding: 16px 28px;

            border-radius: 11px;

            font-size: 18px;
            font-weight: 700;
            line-height: 1.2;

            transition: 0.3s ease;
        }

        .guru-primary-btn svg,
        .guru-secondary-btn svg {
            width: 21px;
            height: 21px;
            flex-shrink: 0;
            stroke-width: 2.2;
        }

        .guru-primary-btn {
            background:
                linear-gradient(
                    135deg,
                    #4f8cff,
                    #7c5cff
                );

            color: white;

            box-shadow:
                0 10px 30px rgba(79, 140, 255, 0.18);
        }

        .guru-primary-btn:hover {
            transform: translateY(-3px);

            box-shadow:
                0 14px 35px rgba(79, 140, 255, 0.28);
        }

        .guru-secondary-btn {
            color: #dce8fa;

            background:
                rgba(255,255,255,0.025);

            border:
                1px solid rgba(130, 170, 220, 0.25);
        }

        .guru-secondary-btn:hover {
            background:
                rgba(79, 140, 255, 0.08);

            border-color:
                rgba(79, 140, 255, 0.55);

            transform: translateY(-3px);
        }

        .guru-hero-note {
            display: flex;
            align-items: center;

            gap: 8px;

            margin-top: 20px;

            color: #8296b5;

            font-size: 17px;
        }

        .guru-hero-note i {
            width: 14px;
            height: 14px;

            color: #5f9dff;
        }


        /* =========================================================
           GURU WORKSPACE
        ========================================================= */

        .guru-dashboard-wrapper {
            position: relative;

            min-height: 500px;

            display: flex;
            align-items: center;
            justify-content: center;
        }

        .guru-dashboard-glow {
            position: absolute;

            width: 520px;
            height: 430px;

            border-radius: 50%;

            background:
                radial-gradient(
                    circle,
                    rgba(43,116,255,.30),
                    rgba(99,72,255,.12) 45%,
                    transparent 72%
                );

            filter: blur(28px);

            pointer-events: none;
        }

        .guru-dashboard {
            position: relative;

            width: 100%;

            /* Diperlebar agar setiap card workspace lebih lega */
            max-width: 780px;

            padding: 24px 28px 28px;

            border-radius: 18px;

            background:
                linear-gradient(
                    145deg,
                    rgba(7,31,65,.98),
                    rgba(3,18,40,.98)
                );

            border:
                1px solid rgba(59,130,246,.52);

            box-shadow:
                0 30px 85px rgba(0,0,0,.46),
                0 0 45px rgba(37,99,235,.16),
                inset 0 1px 0 rgba(255,255,255,.07);

            animation:
                guruPanelFloat 5s ease-in-out infinite;

            z-index: 2;
        }

        .guru-dashboard::after {
            content: "";

            position: absolute;

            left: 7%;
            right: 7%;

            bottom: -18px;

            height: 25px;

            border-radius: 50%;

            background:
                linear-gradient(
                    90deg,
                    #2563eb,
                    #7c3aed
                );

            filter: blur(4px);

            opacity: .72;

            box-shadow:
                0 0 35px rgba(59,130,246,.65);

            z-index: -1;
        }

        @keyframes guruPanelFloat {

            0%, 100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-7px);
            }

        }

        /* =========================================
           HEADER RUANG KERJA GURU
        ========================================= */

        .guru-workspace-top {
            display: flex;
            justify-content: space-between;
            align-items: center;

            padding-bottom: 20px;
            margin-bottom: 20px;

            border-bottom:
                1px solid rgba(130, 170, 220, .13);
        }

        .guru-workspace-title {
    display: flex;
    align-items: center;

    gap: 16px; /* jarak icon dan tulisan */
}


/* ICON KOTAK */
.guru-workspace-title-icon {
    width: 50px; /* diperbesar */
    height: 50px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 12px;

    background: rgba(37, 99, 235, .14);

    color: #60a5fa;

    border: 1px solid rgba(59, 130, 246, .30);

    box-shadow:
        0 0 22px rgba(37, 99, 235, .15);

    flex-shrink: 0;
}


/* ICON DI DALAM KOTAK */
.guru-workspace-title-icon svg {
    width: 26px;
    height: 26px;

    stroke-width: 2;
}


/* JUDUL: RUANG KERJA GURU */
.guru-workspace-title strong {
    display: block;

    font-size: 24px; /* diperbesar */
    font-weight: 800;

    color: #f8fafc;

    line-height: 1.25;
}


/* DESKRIPSI */
.guru-workspace-title span {
    display: block;

    margin-top: 6px;

    color: #aebed4;

    font-size: 17px; /* diperbesar */
    font-weight: 500;

    line-height: 1.5;
}
  

       
        .guru-workspace-status {
            display: flex;
            align-items: center;

            gap: 8px;

            color: #b3c3da;

            font-size: 12px;
            font-weight: 500;
        }

        .guru-workspace-status i {
            width: 8px;
            height: 8px;

            border-radius: 50%;

            background: #5ee6a8;

            box-shadow:
                0 0 10px rgba(94, 230, 168, .8);
        }

        .guru-workspace-grid {
            display: grid;

            grid-template-columns:
                repeat(2,minmax(0,1fr));

            gap: 13px;
        }

        .guru-workspace-card {
            min-height: 132px;

            padding: 18px;

            border-radius: 13px;

            background:
                linear-gradient(
                    145deg,
                    rgba(7,31,63,.94),
                    rgba(4,20,43,.94)
                );

            border:
                1px solid rgba(59,130,246,.30);

            position: relative;

            overflow: hidden;

            transition: .28s ease;
        }

        .guru-workspace-card::before {
            content: "";

            position: absolute;

            inset: 0;

            background:
                radial-gradient(
                    circle at 10% 0%,
                    rgba(59,130,246,.10),
                    transparent 45%
                );

            pointer-events: none;
        }

        .guru-workspace-card:hover {
            transform: translateY(-4px);

            border-color:
                rgba(96,165,250,.7);

            box-shadow:
                0 14px 30px rgba(37,99,235,.15);
        }

        .guru-workspace-icon {
            width: 43px;
            height: 43px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 11px;

            color: #8ab9ff;

            background:
                linear-gradient(
                    145deg,
                    rgba(37,99,235,.55),
                    rgba(37,99,235,.16)
                );

            border:
                1px solid rgba(96,165,250,.30);

            box-shadow:
                0 0 22px rgba(37,99,235,.20);

            margin-bottom: 14px;
        }

        .guru-workspace-card:nth-child(1)
        .guru-workspace-icon {
            background:
                linear-gradient(
                    145deg,
                    #5b45f5,
                    #5d7cff
                );

            color: #fff;

            box-shadow:
                0 0 25px rgba(99,102,241,.35);
        }

        .guru-workspace-card:nth-child(4)
        .guru-workspace-icon {
            background:
                linear-gradient(
                    145deg,
                    rgba(124,58,237,.60),
                    rgba(124,58,237,.16)
                );

            color: #d8b4fe;
        }

        .guru-workspace-icon svg {
            width: 22px;
            height: 22px;
        }

        .guru-workspace-card h3 {
            position: relative;

            font-size: 20px;

            margin-bottom: 7px;

            color: #f8fafc;
        }

        .guru-workspace-card p {
            position: relative;

            max-width: 230px;

            color: #8ea3c1;

            font-size: 18px;

            line-height: 1.65;
        }

        .guru-workspace-arrow {
            position: absolute;

            right: 13px;
            bottom: 13px;

            width: 27px;
            height: 27px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 50%;

            background:
                rgba(37,99,235,.15);

            color: #75aaff;

            border:
                1px solid rgba(59,130,246,.18);
        }

        .guru-workspace-arrow svg {
            width: 14px;
            height: 14px;
        }

        .guru-float-card {
            position: absolute;

            width: 76px;
            height: 76px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 15px;

            background:
                linear-gradient(
                    145deg,
                    rgba(12,38,76,.98),
                    rgba(5,20,44,.98)
                );

            border:
                1px solid rgba(99,102,241,.48);

            box-shadow:
                0 18px 38px rgba(0,0,0,.4),
                0 0 25px rgba(99,102,241,.18);

            z-index: 4;

            animation:
                guruFloat 4.2s ease-in-out infinite;
        }

        .guru-float-card svg {
            width: 35px;
            height: 35px;

            color: #8b7cff;

            filter:
                drop-shadow(
                    0 0 10px rgba(124,92,255,.55)
                );
        }

        .guru-float-left {
            left: -8px;
            bottom: 63px;

            transform: rotate(-13deg);
        }

        .guru-float-right {
            right: -10px;
            top: 190px;

            transform: rotate(10deg);

            animation-delay: -1.5s;
        }

        .guru-float-right svg {
            color: #6aa7ff;
        }

        @keyframes guruFloat {

            0%, 100% {
                margin-top: 0;
            }

            50% {
                margin-top: -9px;
            }

        }


        /* =========================================================
           SECTION GENERAL
        ========================================================= */

        .guru-section {
            position: relative;

            padding: 100px 28px;
        }

        .guru-section-container {
            max-width: 1120px;

            margin: auto;
        }

        .guru-section-heading {
            text-align: center;

            margin-bottom: 55px;
        }

        .guru-section-heading .small-title {
            display: inline-block;

            margin-bottom: 13px;

            color: #669eff;

            font-size: 11px;

            font-weight: 800;

            letter-spacing: 1.8px;

            text-transform: uppercase;
        }

        .guru-section-heading h2 {
            font-size:
                clamp(30px, 4vw, 43px);

            line-height: 1.15;

            letter-spacing: -1px;

            margin-bottom: 14px;
        }

        .guru-section-heading p {
            max-width: 650px;

            margin: auto;

            color: var(--muted);

            font-size: 14px;

            line-height: 1.7;
        }


        /* =========================================================
           4 BENEFIT CARDS
           UKURAN TULISAN DIPERBESAR
        ========================================================= */

        .guru-benefits .guru-section-container {
            width: 100%;

            /* Area 4 card dibuat lebih lebar */
            max-width: 1450px;

            margin: 0 auto;
        }

        .guru-benefits {
            padding-top: 12px !important;

            padding-bottom: 85px;

            background: transparent;

            border: 0;
        }

        .guru-benefits .guru-section-heading {
            display: none;
        }

        .guru-benefit-grid {
            display: grid;

            /* Tetap 4 kolom agar keempat card sejajar */
            grid-template-columns:
                repeat(4, minmax(0, 1fr));

            /* Jarak antar card diperlebar */
            gap: 28px;

            width: 100%;

            margin: 0 auto;

            border: 0;

            border-radius: 0;

            overflow: visible;

            background: transparent;
        }

        /* CARD */

        .guru-benefit {
            position: relative;

            /* Lebih pendek agar bentuknya persegi panjang horizontal */
            min-height: 150px;

            padding: 24px 26px;

            text-align: left;

            display: flex;

            align-items: flex-start;

            gap: 16px;

            border:
                1px solid rgba(79, 140, 255, 0.24);

            border-radius: 18px;

            background:
                linear-gradient(
                    145deg,
                    rgba(9, 31, 61, 0.92),
                    rgba(4, 20, 41, 0.94)
                );

            box-shadow:
                0 18px 42px rgba(0, 0, 0, 0.22),
                inset 0 1px 0 rgba(255, 255, 255, 0.035);

            overflow: hidden;

            transition:
                transform 0.3s ease,
                border-color 0.3s ease,
                box-shadow 0.3s ease,
                background 0.3s ease;

            animation:
                guruBenefitFloat 5s ease-in-out infinite;
        }

        .guru-benefit:nth-child(2) {
            animation-delay: -1.2s;
        }

        .guru-benefit:nth-child(3) {
            animation-delay: -2.4s;
        }

        .guru-benefit:nth-child(4) {
            animation-delay: -3.6s;
        }

        .guru-benefit::before {
            content: '';

            position: absolute;

            width: 120px;
            height: 120px;

            top: -65px;
            right: -50px;

            border-radius: 50%;

            background:
                rgba(59, 130, 246, 0.12);

            filter: blur(25px);

            pointer-events: none;
        }

        .guru-benefit::after {
            content: '';

            position: absolute;

            left: 20px;
            right: 20px;

            bottom: 0;

            height: 1px;

            background:
                linear-gradient(
                    90deg,
                    transparent,
                    rgba(96, 165, 250, 0.45),
                    transparent
                );

            opacity: 0.65;

            pointer-events: none;
        }

        .guru-benefit:hover {
            transform: translateY(-8px);

            border-color:
                rgba(96, 165, 250, 0.55);

            background:
                linear-gradient(
                    145deg,
                    rgba(12, 40, 77, 0.98),
                    rgba(5, 24, 48, 0.98)
                );

            box-shadow:
                0 24px 48px rgba(0, 0, 0, 0.30),
                0 0 28px rgba(37, 99, 235, 0.12),
                inset 0 1px 0 rgba(255, 255, 255, 0.06);
        }

        .guru-benefit:hover {
            animation-play-state: paused;
        }

        /* ICON */

        .guru-benefit i {
            position: relative;

            z-index: 2;

            flex: 0 0 50px;

            width: 50px;
            height: 50px;

            padding: 12px;

            margin: 0;

            border-radius: 14px;

            color: #9fc4ff;

            background:
                linear-gradient(
                    145deg,
                    rgba(37, 99, 235, 0.26),
                    rgba(37, 99, 235, 0.08)
                );

            border:
                1px solid rgba(96, 165, 250, 0.26);

            box-shadow:
                0 0 25px rgba(37, 99, 235, 0.18),
                inset 0 1px 0 rgba(255, 255, 255, 0.07);

            transition:
                transform 0.3s ease,
                box-shadow 0.3s ease;
        }

        .guru-benefit:nth-child(1) i {
            color: #9ec5ff;
        }

        .guru-benefit:nth-child(2) i {
            color: #a9d6ff;

            background:
                linear-gradient(
                    145deg,
                    rgba(14, 165, 233, 0.25),
                    rgba(37, 99, 235, 0.08)
                );
        }

        .guru-benefit:nth-child(3) i {
            color: #b4a7ff;

            background:
                linear-gradient(
                    145deg,
                    rgba(124, 92, 255, 0.26),
                    rgba(99, 102, 241, 0.08)
                );
        }

        .guru-benefit:nth-child(4) i {
            color: #c1b7ff;

            background:
                linear-gradient(
                    145deg,
                    rgba(99, 102, 241, 0.28),
                    rgba(124, 58, 237, 0.08)
                );
        }

        .guru-benefit:hover i {
            transform:
                scale(1.06)
                rotate(-2deg);

            box-shadow:
                0 0 30px rgba(37, 99, 235, 0.28),
                inset 0 1px 0 rgba(255, 255, 255, 0.09);
        }

        /* JUDUL CARD */

        .guru-benefit h3 {
            position: relative;

            z-index: 2;

            font-size: 18px;

            line-height: 1.3;

            margin: 2px 0 9px;

            font-weight: 800;

            color: #f8fafc;
        }

        /* DESKRIPSI CARD */

        .guru-benefit p {
            position: relative;

            z-index: 2;

            max-width: 250px;

            color: #a4b5cc;

            font-size: 20px;

            line-height: 1.6;

            font-weight: 500;
        }

        @keyframes guruBenefitFloat {

            0%, 100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-4px);
            }

        }


        /* =========================================================
           FEATURE STRIP
           DESAIN BARU - INFINITE MARQUEE / RANTAI BERJALAN
        ========================================================= */

        .guru-feature-strip-section {
            position: relative;
            padding: 78px 0 95px;
            overflow: hidden;
        }

        .guru-feature-strip-section::before {
            content: "";
            position: absolute;
            width: 520px;
            height: 360px;
            top: 90px;
            right: -180px;
            border-radius: 50%;
            background:
                radial-gradient(
                    circle,
                    rgba(79, 140, 255, 0.10),
                    transparent 68%
                );
            filter: blur(18px);
            pointer-events: none;
        }

        .guru-feature-strip-section::after {
            content: "";
            position: absolute;
            width: 430px;
            height: 300px;
            left: -180px;
            bottom: 30px;
            border-radius: 50%;
            background:
                radial-gradient(
                    circle,
                    rgba(124, 92, 255, 0.07),
                    transparent 70%
                );
            filter: blur(20px);
            pointer-events: none;
        }

        .guru-feature-strip-section
.guru-section-container {
    position: relative;
    z-index: 2;
    max-width: none;
    width: 100%;
    padding: 0;
}

        .guru-feature-heading {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 70px;
            align-items: center;
            margin-bottom: 42px;
            max-width: 1180px;
            margin-left: auto;
            margin-right: auto;
            padding: 0 28px;
        }

        .guru-feature-heading .small-title {
            display: inline-block;
            margin-bottom: 14px;
            color: #669eff;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 1.8px;
            text-transform: uppercase;
            display: none !important;
        }

        .guru-feature-heading h2 {
            font-size: clamp(48px, 5.2vw, 68px);
            line-height: 1.04;
            letter-spacing: -2.8px;
            margin: 0;
        }

        .guru-feature-heading h2 span {
            background:
                linear-gradient(
                    90deg,
                    #60a5fa,
                    #818cf8,
                    #a78bfa
                );

            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .guru-feature-heading p {
            max-width: 570px;
            color: #aebed4;
            font-size: 17px;
            font-weight: 500;
            line-height: 1.75;
            margin: 20px 0 0;
        }

        .guru-feature-heading-text {
            align-self: center;
        }

        /* =========================================================
           LAPTOP MOCKUP - DASHBOARD GURU (ANIMATED)
        ========================================================= */

        .guru-feature-laptop {
            position: relative;
            width: 100%;
            max-width: 480px;
            margin: 0 0 0 auto;
        }

        .guru-laptop-shell {
            position: relative;
            background:
                linear-gradient(
                    155deg,
                    #14213d,
                    #0a1428
                );
            border: 1px solid rgba(96, 165, 250, 0.28);
            border-radius: 16px 16px 5px 5px;
            padding: 12px 12px 16px;
            box-shadow:
                0 35px 70px rgba(0, 0, 0, 0.45),
                0 0 50px rgba(37, 99, 235, 0.14),
                inset 0 1px 0 rgba(255, 255, 255, 0.06);
        }

        .guru-laptop-notch {
            position: absolute;
            top: 5px;
            left: 50%;
            transform: translateX(-50%);
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #0b1626;
            border: 1px solid rgba(148, 180, 230, 0.35);
        }

        .guru-laptop-screen {
            position: relative;
            overflow: hidden;
            border-radius: 8px;
            aspect-ratio: 16 / 11;
            background: #0b1730;
            border: 1px solid rgba(59, 130, 246, 0.2);
            display: flex;
        }

        .guru-laptop-base {
            position: relative;
            height: 12px;
            margin: 0 -16px;
            border-radius: 0 0 10px 10px;
            background:
                linear-gradient(
                    180deg,
                    #1c2b4d,
                    #0d1730
                );
            box-shadow: 0 8px 18px rgba(0, 0, 0, 0.35);
        }

        .guru-laptop-base::after {
            content: "";
            position: absolute;
            left: 50%;
            top: 0;
            transform: translateX(-50%);
            width: 70px;
            height: 5px;
            border-radius: 0 0 6px 6px;
            background: #24365e;
        }

        /* SIDEBAR */

        .guru-dash-sidebar {
            width: 34%;
            min-width: 0;
            background: rgba(6, 15, 33, 0.85);
            border-right: 1px solid rgba(96, 165, 250, 0.12);
            padding: 7% 6%;
            display: flex;
            flex-direction: column;
            gap: 6%;
        }

        .guru-dash-logo {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 4%;
        }

        .guru-dash-logo .guru-dash-logo-icon {
            width: 16px;
            height: 16px;
            border-radius: 4px;
            background: linear-gradient(145deg, #4f8cff, #7c5cff);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .guru-dash-logo .guru-dash-logo-icon svg {
            width: 10px;
            height: 10px;
            color: #fff;
        }

        .guru-dash-logo span {
            font-size: 7.5px;
            font-weight: 800;
            letter-spacing: -0.2px;
            color: #f1f5fb;
            white-space: nowrap;
        }

        .guru-dash-nav {
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        .guru-dash-nav-item {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 5px 6px;
            border-radius: 5px;
            color: #7f93b3;
            transition: background 0.25s ease, color 0.25s ease;
        }

        .guru-dash-nav-item svg {
            width: 9px;
            height: 9px;
            flex-shrink: 0;
        }

        .guru-dash-nav-item span {
            font-size: 6.6px;
            font-weight: 600;
            white-space: nowrap;
        }

        .guru-dash-nav-item.is-active {
            background: linear-gradient(135deg, #4f6cff, #6a5cff);
            color: #ffffff;
        }

        /* MAIN */

        .guru-dash-main {
            flex: 1;
            padding: 6% 7%;
            display: flex;
            flex-direction: column;
            gap: 6%;
            min-width: 0;
        }

        .guru-dash-topbar {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
        }

        .guru-dash-topbar h4 {
            font-size: 9.5px;
            font-weight: 800;
            color: #f8fafc;
            margin-bottom: 2px;
        }

        .guru-dash-topbar p {
            font-size: 6.6px;
            color: #93a6c2;
            font-weight: 500;
        }

        .guru-dash-topbar-icons {
            display: flex;
            align-items: center;
            gap: 5px;
            flex-shrink: 0;
        }

        .guru-dash-topbar-icons i {
            width: 14px;
            height: 14px;
            border-radius: 50%;
            background: rgba(96, 165, 250, 0.14);
            border: 1px solid rgba(96, 165, 250, 0.25);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .guru-dash-topbar-icons i svg {
            width: 7px;
            height: 7px;
            color: #8ab4ff;
        }

        .guru-dash-topbar-icons .guru-dash-avatar {
            background: linear-gradient(135deg, #4f8cff, #7c5cff);
            border: none;
        }

        .guru-dash-stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 5px;
        }

        .guru-dash-stat-card {
            background: rgba(15, 33, 63, 0.85);
            border: 1px solid rgba(96, 165, 250, 0.16);
            border-radius: 6px;
            padding: 6px 5px;
            position: relative;
        }

        .guru-dash-stat-card i {
            width: 13px;
            height: 13px;
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 4px;
            background: rgba(79, 140, 255, 0.16);
        }

        .guru-dash-stat-card i svg {
            width: 7px;
            height: 7px;
            color: #8fb4ff;
        }

        .guru-dash-stat-card strong {
            display: block;
            font-size: 9px;
            font-weight: 800;
            color: #f5f7ff;
            line-height: 1.1;
        }

        .guru-dash-stat-card small {
            display: block;
            font-size: 5.4px;
            color: #8ea3c1;
            font-weight: 600;
            margin-top: 1px;
            white-space: nowrap;
        }

        .guru-dash-panels {
            display: grid;
            grid-template-columns: 1.4fr 1fr;
            gap: 5px;
            flex: 1;
        }

        .guru-dash-panel {
            background: rgba(15, 33, 63, 0.85);
            border: 1px solid rgba(96, 165, 250, 0.16);
            border-radius: 6px;
            padding: 6px 7px;
            display: flex;
            flex-direction: column;
        }

        .guru-dash-panel-title {
            font-size: 6.4px;
            font-weight: 700;
            color: #dbe6f5;
            margin-bottom: 4px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .guru-dash-panel-title .guru-dash-pill {
            font-size: 5.2px;
            font-weight: 800;
            color: #8fe0b5;
            background: rgba(94, 230, 168, 0.14);
            padding: 1px 4px;
            border-radius: 6px;
        }

        .guru-dash-chart {
            flex: 1;
            display: flex;
            align-items: flex-end;
        }

        .guru-dash-chart svg {
            width: 100%;
            height: auto;
            display: block;
        }

        .guru-dash-tasklist {
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        .guru-dash-task {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 5.8px;
            font-weight: 600;
            color: #aebed4;
        }

        .guru-dash-task .guru-dash-badge {
            width: 11px;
            height: 11px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 5.6px;
            font-weight: 800;
            color: #fff;
            background: linear-gradient(135deg, #4f8cff, #7c5cff);
            flex-shrink: 0;
            margin-right: 5px;
        }

        .guru-dash-task span {
            flex: 1;
        }

        /* ANIMATED CURSOR */

        .guru-dash-cursor {
            position: absolute;
            top: 46%;
            left: 40%;
            z-index: 20;
            width: 12px;
            height: 12px;
            pointer-events: none;
            animation: guruCursorMove 9s ease-in-out infinite;
            filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.5));
        }

        .guru-dash-cursor svg {
            width: 100%;
            height: 100%;
            display: block;
        }

        .guru-dash-cursor::after {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: rgba(124, 92, 255, 0.55);
            opacity: 0;
            transform: scale(0.4);
            animation: guruCursorClick 9s ease-in-out infinite;
        }

        @keyframes guruCursorMove {
            0%   { top: 46%; left: 40%; }
            8%   { top: 46%; left: 40%; }
            22%  { top: 22%; left: 63%; }
            30%  { top: 22%; left: 63%; }
            48%  { top: 58%; left: 30%; }
            56%  { top: 58%; left: 30%; }
            74%  { top: 78%; left: 68%; }
            82%  { top: 78%; left: 68%; }
            100% { top: 46%; left: 40%; }
        }

        @keyframes guruCursorClick {
            0%, 6%    { opacity: 0; transform: scale(0.3); }
            9%        { opacity: 0.9; transform: scale(1.5); }
            14%, 100% { opacity: 0; transform: scale(0.3); }
        }

        @media (max-width: 900px) {

            .guru-feature-laptop {
                max-width: 460px;
                margin: 0 auto;
            }

        }

        @media (max-width: 700px) {

            .guru-feature-laptop {
                max-width: 320px;
            }

            .guru-dash-stat-card small {
                display: none;
            }

        }


        /* Wrapper: masks the edges and hides overflow so the track can loop */
        .guru-feature-strip-viewport {
    position: relative;
    width: 100vw;
    margin-left: calc(50% - 50vw);
    overflow: hidden;

    /* Hilangkan efek potong/fade di kiri kanan */
    -webkit-mask-image: none;
    mask-image: none;
}

        /* Track: doubled set of cards that scrolls left forever, looping seamlessly */
        .guru-feature-strip {
            display: flex;
            align-items: stretch;
            gap: 18px;
            width: max-content;

            animation: guruStripScroll 28s linear infinite;
        }

        .guru-feature-strip-viewport:hover .guru-feature-strip {
            animation-play-state: paused;
        }

        @keyframes guruStripScroll {
            from {
                transform: translateX(0);
            }
            to {
                /* moves exactly one full set of cards to the left, then loop is invisible */
                transform: translateX(-50%);
            }
        }

        .guru-feature-strip-card {
            position: relative;
            flex: 0 0 390px;
            min-height: 165px;
            padding: 25px 28px;
            border: 1px solid rgba(79, 140, 255, 0.23);
            border-radius: 17px;
            background:
                linear-gradient(
                    145deg,
                    rgba(10, 31, 61, 0.94),
                    rgba(5, 21, 43, 0.96)
                );
            box-shadow:
                0 16px 38px rgba(0, 0, 0, 0.18),
                inset 0 1px 0 rgba(255, 255, 255, 0.035);
            overflow: hidden;
            transition:
                transform 0.3s ease,
                border-color 0.3s ease,
                box-shadow 0.3s ease,
                background 0.3s ease;
        }

        .guru-feature-strip-card::before {
            content: "";
            position: absolute;
            width: 150px;
            height: 150px;
            top: -80px;
            right: -55px;
            border-radius: 50%;
            background:
                radial-gradient(
                    circle,
                    rgba(59, 130, 246, 0.14),
                    transparent 68%
                );
            filter: blur(8px);
            pointer-events: none;
        }

        .guru-feature-strip-card::after {
            content: "";
            position: absolute;
            left: 23px;
            right: 23px;
            bottom: 0;
            height: 1px;
            background:
                linear-gradient(
                    90deg,
                    transparent,
                    rgba(96, 165, 250, 0.38),
                    transparent
                );
            opacity: 0.7;
            pointer-events: none;
        }

        .guru-feature-strip-card:hover {
            transform: translateY(-4px);
            border-color: rgba(96, 165, 250, 0.58);
            background:
                linear-gradient(
                    145deg,
                    rgba(12, 39, 75, 0.98),
                    rgba(5, 24, 48, 0.98)
                );
            box-shadow:
                0 22px 45px rgba(0, 0, 0, 0.28),
                0 0 28px rgba(37, 99, 235, 0.10),
                inset 0 1px 0 rgba(255, 255, 255, 0.06);
        }

        .guru-feature-strip-icon {
            position: relative;
            z-index: 2;

            width: 48px;
            height: 48px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 13px;

            color: #73a9ff;

            border:
                1px solid rgba(59, 130, 246, 0.30);

            background:
                linear-gradient(
                    145deg,
                    rgba(37, 99, 235, 0.23),
                    rgba(37, 99, 235, 0.07)
                );

            box-shadow:
                0 0 24px rgba(37, 99, 235, 0.15),
                inset 0 1px 0 rgba(255, 255, 255, 0.06);

            margin-bottom: 19px;

            transition:
                transform 0.3s ease,
                box-shadow 0.3s ease;
        }

        .guru-feature-strip-card[data-color="cyan"]
        .guru-feature-strip-icon {
            color: #8ccfff;

            background:
                linear-gradient(
                    145deg,
                    rgba(14, 165, 233, 0.23),
                    rgba(37, 99, 235, 0.07)
                );
        }

        .guru-feature-strip-card[data-color="purple"]
        .guru-feature-strip-icon {
            color: #b48cff;

            background:
                linear-gradient(
                    145deg,
                    rgba(124, 58, 237, 0.24),
                    rgba(99, 102, 241, 0.07)
                );

            border-color:
                rgba(124, 58, 237, 0.30);
        }

        .guru-feature-strip-card[data-color="indigo"]
        .guru-feature-strip-icon {
            color: #9f9aff;

            background:
                linear-gradient(
                    145deg,
                    rgba(99, 102, 241, 0.24),
                    rgba(124, 58, 237, 0.07)
                );

            border-color:
                rgba(99, 102, 241, 0.30);
        }

        .guru-feature-strip-icon svg {
            width: 23px;
            height: 23px;
        }

        .guru-feature-strip-card:hover
        .guru-feature-strip-icon {
            transform: scale(1.05);
            box-shadow:
                0 0 30px rgba(37, 99, 235, 0.25),
                inset 0 1px 0 rgba(255, 255, 255, 0.09);
        }

        .guru-feature-strip-card h3 {
            position: relative;
            z-index: 2;

            font-size: 18px;
            line-height: 1.3;
            font-weight: 800;
            color: #f5f7ff;
            margin-bottom: 9px;
        }

        .guru-feature-strip-card p {
            position: relative;
            z-index: 2;

            max-width: 310px;
            color: #8ea3c1;
            font-size: 13px;
            line-height: 1.65;
            font-weight: 500;
        }
        /* =========================================================
           TEACHER SECTION
        ========================================================= */

        .guru-teacher-section {
            background:
                radial-gradient(
                    circle at 10% 50%,
                    rgba(79, 140, 255, 0.07),
                    transparent 30%
                ),
                rgba(8, 29, 56, 0.55);
        }

        .guru-teacher-layout {
            display: grid;

            grid-template-columns:
                0.95fr 1.05fr;

            gap: 80px;

            align-items: center;
        }

        .guru-teacher-visual {
            position: relative;
            min-height: 560px;
        }

        .guru-visual-glow {
            position: absolute;
            inset: 6% 2% 4% 2%;
            background:
                radial-gradient(circle at 25% 30%, rgba(79, 140, 255, 0.34), transparent 55%),
                radial-gradient(circle at 78% 78%, rgba(124, 92, 255, 0.32), transparent 55%);
            filter: blur(55px);
            pointer-events: none;
            animation: guruGlow 9s ease-in-out infinite alternate;
        }

        .guru-visual-grid {
            position: absolute;
            inset: 0;
            background-image: radial-gradient(rgba(120, 160, 230, 0.25) 1px, transparent 1px);
            background-size: 22px 22px;
            -webkit-mask-image: radial-gradient(ellipse at center, #000 28%, transparent 72%);
            mask-image: radial-gradient(ellipse at center, #000 28%, transparent 72%);
            pointer-events: none;
        }

        .guru-visual-main {
            position: absolute;
            left: 0;
            top: 46px;
            width: 90%;
            padding: 28px;
            border-radius: 22px;
            background: linear-gradient(160deg, rgba(14, 40, 78, 0.93), rgba(8, 26, 51, 0.97));
            border: 1px solid rgba(79, 140, 255, 0.22);
            box-shadow:
                0 32px 70px rgba(0, 0, 0, 0.38),
                inset 0 1px 0 rgba(255, 255, 255, 0.06);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            transition: transform 0.5s ease, box-shadow 0.5s ease;
        }

        .guru-visual-main::before {
            content: "";
            position: absolute;
            inset: 0;
            padding: 1px;
            border-radius: inherit;
            background: linear-gradient(135deg, rgba(108, 165, 255, 0.65), transparent 42%, rgba(124, 92, 255, 0.55));
            -webkit-mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            pointer-events: none;
        }

        .guru-teacher-visual:hover .guru-visual-main {
            transform: translateY(-4px);
            box-shadow:
                0 40px 80px rgba(0, 0, 0, 0.42),
                0 0 50px rgba(79, 140, 255, 0.12),
                inset 0 1px 0 rgba(255, 255, 255, 0.08);
        }

        .guru-visual-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 18px;
        }

        .guru-visual-title {
            display: block;
            font-size: 19px;
            font-weight: 700;
            color: #f5f7ff;
        }

        .guru-visual-sub {
            display: block;
            margin-top: 3px;
            font-size: 14px;
            color: #7188a8;
        }

        .guru-visual-pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 14px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
            color: #8db8ff;
            background: rgba(79, 140, 255, 0.12);
            border: 1px solid rgba(79, 140, 255, 0.25);
        }

        .guru-live-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #34d399;
            box-shadow: 0 0 0 0 rgba(52, 211, 153, 0.6);
            animation: guruPulse 2s ease-out infinite;
        }

        .guru-visual-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            margin-bottom: 20px;
        }

        .guru-visual-stats > div {
            padding: 13px 15px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(120, 160, 210, 0.13);
        }

        .guru-visual-stats strong {
            display: block;
            font-size: 26px;
            font-weight: 800;
            color: #f5f7ff;
            line-height: 1.2;
        }

        .guru-visual-stats span {
            font-size: 13px;
            color: #7f94b3;
        }

        .guru-visual-bars {
            display: flex;
            align-items: flex-end;
            gap: 12px;
            height: 190px;
            padding: 22px 4px 0;
            border-bottom: 1px solid rgba(120, 160, 210, 0.2);
            background: repeating-linear-gradient(
                to top,
                rgba(120, 160, 210, 0.1) 0,
                rgba(120, 160, 210, 0.1) 1px,
                transparent 1px,
                transparent 32px
            );
        }

        .guru-bar {
            position: relative;
            flex: 1;
            height: 0;
            border-radius: 8px 8px 0 0;
            background: linear-gradient(to top, rgba(79, 140, 255, 0.55), rgba(124, 92, 255, 0.95));
            box-shadow: 0 0 22px rgba(124, 92, 255, 0.22);
            transition:
                height 1s cubic-bezier(0.2, 0.8, 0.2, 1) calc(var(--i) * 0.09s + 0.25s),
                filter 0.3s ease;
        }

        .guru-reveal.show .guru-bar {
            height: var(--h);
        }

        .guru-bar::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            border-radius: 8px 8px 0 0;
            background: rgba(255, 255, 255, 0.55);
        }

        .guru-bar:hover {
            filter: brightness(1.25);
        }

        .guru-bar-val {
            position: absolute;
            top: -26px;
            left: 50%;
            transform: translateX(-50%);
            font-size: 14px;
            font-weight: 700;
            color: #cfe0ff;
            opacity: 0;
            transition: opacity 0.5s ease calc(var(--i) * 0.09s + 1s);
        }

        .guru-reveal.show .guru-bar-val {
            opacity: 1;
        }

        .guru-bar:last-child {
            background: linear-gradient(to top, #38bdf8, #7c5cff);
            box-shadow: 0 0 30px rgba(56, 189, 248, 0.38);
        }

        .guru-bar:last-child .guru-bar-val {
            top: -26px;
            padding: 2px 7px;
            border-radius: 6px;
            color: #06152b;
            background: #7dd3fc;
        }

        .guru-visual-axis {
            display: flex;
            gap: 12px;
            padding: 8px 4px 0;
        }

        .guru-visual-axis span {
            flex: 1;
            text-align: center;
            font-size: 13px;
            color: #6b82a4;
        }

        .guru-visual-chip {
            position: absolute;
            top: 0;
            right: 8px;
            z-index: 3;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 13px 20px 13px 14px;
            border-radius: 14px;
            background: rgba(8, 26, 51, 0.96);
            border: 1px solid rgba(52, 211, 153, 0.32);
            box-shadow: 0 18px 40px rgba(0, 0, 0, 0.32);
            animation: guruFloat 7s ease-in-out -2s infinite;
        }

        .guru-visual-chip-icon {
            width: 38px;
            height: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
            background: rgba(52, 211, 153, 0.14);
            color: #34d399;
        }

        .guru-visual-chip-icon i,
        .guru-visual-chip-icon svg {
            width: 20px;
            height: 20px;
        }

        .guru-visual-chip strong {
            display: block;
            font-size: 22px;
            font-weight: 800;
            color: #f5f7ff;
            line-height: 1.1;
        }

        .guru-visual-chip span {
            font-size: 13px;
            color: #7f94b3;
        }

        .guru-visual-floating {
            position: absolute;
            right: 0;
            bottom: 4px;
            z-index: 3;
            width: 260px;
            padding: 22px;
            border-radius: 18px;
            background: rgba(8, 26, 51, 0.97);
            border: 1px solid rgba(124, 92, 255, 0.35);
            box-shadow:
                0 24px 50px rgba(0, 0, 0, 0.4),
                0 0 40px rgba(124, 92, 255, 0.12);
            animation: guruFloat 6s ease-in-out infinite;
        }

        .guru-floating-top {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 14px;
        }

        .guru-floating-icon {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: rgba(124, 92, 255, 0.16);
            color: #a897ff;
        }

        .guru-floating-icon i,
        .guru-floating-icon svg {
            width: 21px;
            height: 21px;
        }

        .guru-floating-top strong {
            font-size: 15px;
            color: #f5f7ff;
        }

        .guru-floating-value {
            font-size: 42px;
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 4px;
            background: linear-gradient(90deg, #7dd3fc, #a897ff);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .guru-floating-desc {
            color: #7f94b3;
            font-size: 14px;
            margin-bottom: 14px;
        }

        .guru-floating-track {
            height: 6px;
            border-radius: 99px;
            background: rgba(255, 255, 255, 0.08);
            overflow: hidden;
        }

        .guru-floating-fill {
            width: 0;
            height: 100%;
            border-radius: inherit;
            background: linear-gradient(90deg, #4f8cff, #7c5cff);
            transition: width 1.3s cubic-bezier(0.2, 0.8, 0.2, 1) 0.9s;
        }

        .guru-reveal.show .guru-floating-fill {
            width: 78%;
        }

        @keyframes guruFloat {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }

        @keyframes guruGlow {
            from { opacity: 0.65; transform: scale(0.96); }
            to { opacity: 1; transform: scale(1.05); }
        }

        @keyframes guruPulse {
            0% { box-shadow: 0 0 0 0 rgba(52, 211, 153, 0.55); }
            70% { box-shadow: 0 0 0 7px rgba(52, 211, 153, 0); }
            100% { box-shadow: 0 0 0 0 rgba(52, 211, 153, 0); }
        }

        @keyframes guruRise {
            from { opacity: 0; transform: translateY(14px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .guru-teacher-content h2 {
            font-size:
                clamp(36px, 4.8vw, 58px);

            line-height: 1.15;

            letter-spacing: -1px;

            margin-bottom: 20px;
        }

        .guru-teacher-content .small-title {
            display: inline-block;
            margin-bottom: 16px;
            padding: 7px 14px;
            border-radius: 999px;
            font-size: 14px;
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #8db8ff;
            background: rgba(79, 140, 255, 0.12);
            border: 1px solid rgba(79, 140, 255, 0.3);
        }

        .guru-teacher-content > p {
            color: var(--muted);

            font-size: 17px;

            line-height: 1.8;

            margin-bottom: 25px;
        }

        .guru-teacher-content .guru-gradient-text {
            background-size: 220% auto;
            animation: guruShimmer 7s ease-in-out infinite alternate;
        }

        @keyframes guruShimmer {
            from { background-position: 0% 50%; }
            to { background-position: 100% 50%; }
        }

        .guru-check-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .guru-check {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 14px 18px 14px 14px;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.025);
            border: 1px solid rgba(120, 160, 210, 0.14);
            transition:
                transform 0.3s ease,
                border-color 0.3s ease,
                background 0.3s ease,
                box-shadow 0.3s ease;
        }

        .guru-reveal.show .guru-check {
            animation: guruRise 0.65s ease backwards;
            animation-delay: calc(0.3s + var(--i) * 0.13s);
        }

        .guru-check:hover {
            transform: translateX(6px);
            border-color: rgba(79, 140, 255, 0.45);
            background: rgba(79, 140, 255, 0.07);
            box-shadow: 0 14px 34px rgba(0, 0, 0, 0.22);
        }

        .guru-check-icon {
            width: 50px;
            height: 50px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            color: #8db8ff;
            background: linear-gradient(135deg, rgba(79, 140, 255, 0.2), rgba(124, 92, 255, 0.2));
            border: 1px solid rgba(79, 140, 255, 0.3);
            transition: transform 0.3s ease, color 0.3s ease;
        }

        .guru-check:hover .guru-check-icon {
            transform: scale(1.08) rotate(-4deg);
            color: #c3d9ff;
        }

        .guru-check-icon i,
        .guru-check-icon svg {
            width: 24px;
            height: 24px;
        }

        .guru-check-text strong {
            display: block;
            margin-bottom: 3px;
            font-size: 18px;
            font-weight: 700;
            color: #f5f7ff;
        }

        .guru-check-text span {
            display: block;
            font-size: 15px;
            line-height: 1.55;
            color: #8ea3c1;
        }

        /* =========================================================
           HOW IT WORKS
        ========================================================= */

        .guru-steps {
            display: grid;
            grid-template-columns:
                repeat(3, 1fr);
            gap: 0;
            position: relative;
        }

        .guru-step {
            text-align: center;
            padding: 15px 28px;
            position: relative;
        }

        .guru-step:not(:last-child)::after {
            content: "";
            position: absolute;
            top: 55px;
            left: calc(50% + 62px);
            width: calc(100% - 124px);
            height: 2px;
            border-radius: 2px;
            background:
                linear-gradient(
                    90deg,
                    rgba(79,140,255,0.7),
                    rgba(79,140,255,0.12)
                );
        }

        .guru-step-number {
            width: 80px;
            height: 80px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 28px;
            border-radius: 50%;
            background:
                linear-gradient(
                    135deg,
                    #4f8cff,
                    #7c5cff
                );
            box-shadow:
                0 14px 34px rgba(79, 140, 255, 0.28);
            font-size: 24px;
            font-weight: 800;
            position: relative;
            z-index: 2;
        }

        .guru-step i,
        .guru-step svg {
            display: block;
            width: 38px;
            height: 38px;
            margin: 0 auto 16px;
            color: #a9c6ff;
        }

        .guru-step h3 {
            font-size: 25px;
            line-height: 1.25;
            margin-bottom: 12px;
            color: #f5f7ff;
        }

        .guru-step p {
            max-width: 330px;
            margin: 0 auto;
            color: #a3b6d1;
            font-size: 17px;
            line-height: 1.65;
        }

        /* Judul section "Cara Kerja" diperbesar */
        #cara-kerja .guru-section-heading {
            margin-bottom: 70px;
        }

        #cara-kerja .guru-section-heading .small-title {
            margin-bottom: 16px;
            font-size: 15px;
            letter-spacing: 2.6px;
        }

        #cara-kerja .guru-section-heading h2 {
            font-size: clamp(36px, 5vw, 58px);
            margin-bottom: 18px;
        }

        #cara-kerja .guru-section-heading p {
            max-width: 760px;
            font-size: 19px;
            line-height: 1.65;
            color: #b4c3da;
        }

        /* =========================================================
           CTA
        ========================================================= */

        .guru-cta-section {
            padding: 90px 28px 110px;
        }

        .guru-cta {
            position: relative;

            max-width: 1060px;

            margin: auto;

            padding: 65px 40px;

            text-align: center;

            border-radius: 22px;

            overflow: hidden;

            background:
                linear-gradient(
                    120deg,
                    #182e79,
                    #40218a
                );

            border:
                1px solid rgba(150, 170, 255, 0.22);

            box-shadow:
                0 30px 70px rgba(0, 0, 0, 0.25);
        }

        .guru-cta::before {
            content: "";

            position: absolute;

            inset: 0;

            opacity: 0.09;

            background-image:
                linear-gradient(
                    90deg,
                    rgba(255,255,255,0.35) 1px,
                    transparent 1px
                ),
                linear-gradient(
                    rgba(255,255,255,0.35) 1px,
                    transparent 1px
                );

            background-size: 50px 50px;
        }

        .guru-cta-content {
            position: relative;

            z-index: 2;
        }

        .guru-cta h2 {
            font-size:
                clamp(28px, 4vw, 43px);

            line-height: 1.2;

            margin-bottom: 14px;
        }

        .guru-cta p {
            max-width: 600px;

            margin:
                auto auto 28px;

            color:
                rgba(235,240,255,0.8);

            font-size: 13px;

            line-height: 1.7;
        }

        .guru-cta-buttons {
            display: flex;

            justify-content: center;

            gap: 12px;

            flex-wrap: wrap;
        }

        .guru-cta .guru-primary-btn {
            background: white;

            color: #37228b;

            box-shadow: none;
        }

        .guru-cta .guru-primary-btn:hover {
            box-shadow:
                0 12px 30px rgba(0, 0, 0, 0.18);
        }

        .guru-cta .guru-secondary-btn {
            color: white;

            border-color:
                rgba(255,255,255,0.35);

            background:
                rgba(255,255,255,0.04);
        }


        /* =========================================================
           FOOTER
        ========================================================= */

        .guru-footer {
            background: #041224;
            border-top:
                1px solid rgba(100, 160, 240, 0.14);
            padding: 80px 28px 30px;
        }

        .guru-footer-container {
            max-width: 1240px;
            margin: auto;
        }

        .guru-footer-grid {
            display: grid;
            grid-template-columns:
                1.6fr 1fr 1fr 1fr;
            gap: 56px;
            padding-bottom: 56px;
        }

        .guru-footer .site-logo {
            gap: 14px;
        }

        .guru-footer .site-logo-icon {
            width: 50px;
            height: 50px;
        }

        .guru-footer .site-logo-icon i,
        .guru-footer .site-logo-icon svg {
            width: 40px;
            height: 40px;
        }

        .guru-footer .site-logo-text {
            font-size: 41.85px;
        }

        .guru-footer-brand p {
            max-width: 380px;
            margin-top: 22px;
            color: #9bb0cc;
            font-size: 16px;
            line-height: 1.75;
        }

        .guru-footer h4 {
            font-size: 19px;
            font-weight: 700;
            color: #f5f7ff;
            margin-bottom: 22px;
        }

        .guru-footer-links {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .guru-footer-links a {
            color: #9bb0cc;
            font-size: 16px;
            line-height: 1.4;
            transition: color 0.2s ease, transform 0.2s ease;
        }

        .guru-footer-links a:hover {
            color: #ffffff;
            transform: translateX(4px);
        }

        .guru-footer-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 26px;
            border-top:
                1px solid rgba(100, 160, 240, 0.16);
            color: #8aa0bf;
            font-size: 14px;
        }

        /* =========================================================
           SCROLL ANIMATION
        ========================================================= */

        .guru-reveal {
            opacity: 0;

            transform: translateY(25px);

            transition:
                opacity 0.7s ease,
                transform 0.7s ease;
        }

        .guru-reveal.show {
            opacity: 1;

            transform: translateY(0);
        }


        /* =========================================================
           RESPONSIVE TABLET
        ========================================================= */

        @media (max-width: 1100px) {

            .nav-container {
                padding: 0 25px;
            }

            .nav-menu {
                gap: 25px;
            }

            .nav-link {
                font-size: 15px;
            }

            .guru-benefit-grid {
                grid-template-columns:
                    repeat(2, minmax(0, 1fr));

                gap: 24px;
            }

            .guru-benefit {
                min-height: 155px;
            }

        }


        /* =========================================================
           RESPONSIVE 900PX
        ========================================================= */

        @media (max-width: 900px) {

            .guru-hero-container {
                grid-template-columns: 1fr;

                gap: 55px;
            }

            .guru-hero {
                padding-top: 125px;
            }

            .guru-dashboard-wrapper {
                max-width: 650px;

                margin: auto;
            }

            .guru-teacher-layout {
                grid-template-columns: 1fr;

                gap: 55px;
            }

            .guru-teacher-visual {
                max-width: 650px;

                width: 100%;

                margin: auto;
            }

            .guru-footer-grid {
                grid-template-columns:
                    repeat(2, 1fr);
            }

            .guru-feature-heading {
                grid-template-columns: 1fr;

                gap: 40px;

                text-align: center;
            }

            .guru-feature-heading p {
                margin: 20px auto 0;
            }

            .guru-feature-strip-card {
                flex-basis: 230px;
            }

        }


        /* =========================================================
           RESPONSIVE MOBILE NAVBAR
        ========================================================= */

        @media (max-width: 767px) {

            #site-nav {
                height: 68px;
            }

            .nav-container {
                height: 68px;

                padding: 0 17px;
            }

            .site-logo-icon {
                width: 34px;
                height: 34px;
            }

            .site-logo-icon svg,
            .site-logo-icon i {
                width: 28px;
                height: 28px;
            }

            .site-logo-text {
                font-size: 25.65px;
            }

            .nav-menu,
            .nav-actions {
                display: none;
            }

            .mobile-menu-btn {
                display: flex;

                justify-self: end;
            }

            #mobile-menu {
                top: 68px;
            }

        }


        /* =========================================================
           RESPONSIVE MOBILE
        ========================================================= */

        @media (max-width: 700px) {

            .guru-hero {
                min-height: auto;

                padding:
                    115px 20px 70px;
            }

            .guru-hero-container {
                gap: 45px;
            }

            .guru-hero h1 {
                font-size: 42px;

                letter-spacing: -1.8px;
            }

            .guru-hero-description {
    font-size: 30px; /* sebelumnya kemungkinan 14px atau 15px */
    line-height: 1.7;
    color: #b8c5d6;
    max-width: 620px;
    margin-bottom: 28px;
}

            .guru-hero-buttons {
                flex-direction: column;

                align-items: stretch;
            }

            .guru-primary-btn,
            .guru-secondary-btn {
                width: 100%;
            }

            .guru-dashboard {
                padding: 14px;

                border-radius: 15px;
            }

            .guru-stat-grid {
                gap: 8px;
            }

            .guru-stat-card {
                padding: 12px;
            }

            .guru-stat-card strong {
                font-size: 20px;
            }

            .guru-dashboard-bottom {
                grid-template-columns: 1fr;
            }

            .guru-section {
                padding: 75px 20px;
            }

            .guru-section-heading {
                margin-bottom: 38px;
            }

            /* =====================================================
               BENEFIT CARD MOBILE
            ===================================================== */

            .guru-benefits {
                padding:
                    10px 20px 55px !important;
            }

            .guru-benefit-grid {
                grid-template-columns: 1fr;

                gap: 14px;
            }

            .guru-benefit {
                min-height: 147px;

                padding: 22px 20px;

                gap: 14px;
            }

            .guru-benefit i {
                flex-basis: 46px;

                width: 46px;
                height: 46px;

                padding: 10px;
            }

            .guru-benefit h3 {
                font-size: 20px;
            }

            .guru-benefit p {
                max-width: none;

                font-size: 15px;

                line-height: 1.55;
            }

            .guru-feature-strip-section {
                padding:
                    65px 0 75px;
            }

            .guru-feature-heading {
                padding: 0 20px;
                gap: 32px;
                margin-bottom: 35px;
            }

            .guru-feature-heading p {
                max-width: 620px;
                font-size: 15px;
                line-height: 1.7;
            }

            .guru-feature-heading h2 {
                font-size: clamp(40px, 10vw, 52px);
                letter-spacing: -2px;
            }

            .guru-feature-strip-card {
                flex-basis: 210px;
                min-height: 190px;
                padding: 22px 20px;
            }

            .guru-feature-strip-card h3 {
                font-size: 17px;
            }

            .guru-feature-strip-card p {
                font-size: 13px;
            }
            .guru-steps {
                grid-template-columns: 1fr;

                gap: 35px;
            }

            .guru-step {
                padding: 0 10px;
            }

            .guru-step-number {
                width: 68px;
                height: 68px;
                font-size: 20px;
                margin-bottom: 22px;
            }

            .guru-step h3 {
                font-size: 22px;
            }

            .guru-step p {
                font-size: 16px;
            }

            #cara-kerja .guru-section-heading h2 {
                font-size: 34px;
            }

            #cara-kerja .guru-section-heading p {
                font-size: 16px;
            }

            .guru-step:not(:last-child)::after {
                display: none;
            }

            .guru-teacher-visual {
                min-height: 500px;
            }

            .guru-visual-main {
                left: 0;
                width: 100%;
                padding: 18px;
            }

            .guru-visual-title {
                font-size: 17px;
            }

            .guru-visual-stats {
                gap: 8px;
            }

            .guru-visual-stats strong {
                font-size: 20px;
            }

            .guru-visual-stats span {
                font-size: 11px;
            }

            .guru-visual-bars {
                height: 160px;
            }

            .guru-visual-bars,
            .guru-visual-axis {
                gap: 8px;
            }

            .guru-visual-chip {
                right: 0;
            }

            .guru-visual-floating {
                right: 0;
                width: 230px;
                padding: 18px;
            }

            .guru-floating-value {
                font-size: 34px;
            }

            .guru-check-text strong {
                font-size: 16px;
            }

            .guru-check-text span {
                font-size: 14px;
            }

            .guru-cta-section {
                padding:
                    60px 20px 80px;
            }

            .guru-cta {
                padding:
                    48px 22px;

                border-radius: 18px;
            }

            .guru-cta-buttons {
                flex-direction: column;
            }

            .guru-footer {
                padding:
                    50px 20px 20px;
            }

            .guru-footer-grid {
                grid-template-columns: 1fr;

                gap: 32px;
            }

            .guru-footer-bottom {
                flex-direction: column;

                gap: 10px;

                text-align: center;
            }

        }


        /* =========================================================
           DESKTOP HERO FULL WIDTH
        ========================================================= */

        @media (min-width: 901px) {

            .guru-hero {
                padding-left: 38px;
                padding-right: 38px;
            }

            .guru-hero-container {
                width: 100%;

                max-width: none;

                margin: 0;

                padding: 0;

                grid-template-columns:
                    minmax(0, 0.94fr)
                    minmax(0, 1.06fr);

                gap: 48px;
            }

            .guru-hero-content {
                width: 100%;

                max-width: 650px;
            }

        }

        @media (max-width: 900px) {

            .guru-hero-container {
                width: 100%;

                max-width: none;

                margin: 0;
            }

        }


        /* =========================================================
           REDUCED MOTION
        ========================================================= */

        @media (prefers-reduced-motion: reduce) {

            html {
                scroll-behavior: auto;
            }

            *,
            *::before,
            *::after {
                animation-duration: 0.01ms !important;

                animation-iteration-count: 1 !important;

                transition-duration: 0.01ms !important;
            }

            .guru-benefit {
                animation: none;
                transition: none;
            }

            .guru-feature-strip {
                animation: none;
            }

            .guru-dash-cursor,
            .guru-dash-cursor::after {
                animation: none;
                opacity: 0;
            }

        }

    </style>
</head>


<body>

<div class="guru-page">


    <!-- =========================================================
         NAVBAR
    ========================================================= -->

    <nav id="site-nav">

        <div class="nav-container">

            <!-- LOGO -->

            <a href="#beranda" class="site-logo">

                <div class="site-logo-icon">
                    <svg width="34" height="34" viewBox="0 0 200 200" aria-hidden="true"><rect width="200" height="200" rx="44" fill="#0B1F3A" stroke="#2DD4BF" stroke-width="6"/><path d="M65 45V155M65 100L140 45M65 100L140 155" fill="none" stroke="#2DD4BF" stroke-width="16" stroke-linecap="round"/><g fill="#FFFFFF" stroke="none"><circle cx="65" cy="45" r="16"/><circle cx="65" cy="155" r="16"/><circle cx="140" cy="45" r="16"/><circle cx="140" cy="155" r="16"/></g><circle cx="65" cy="100" r="20" fill="#FBBF24" stroke="none"/></svg>
                </div>

                <span class="site-logo-text">
                    Konekta
                </span>

            </a>


            <!-- MENU -->

            <div class="nav-menu">

                <a href="#beranda" class="nav-link">
                    Beranda
                </a>

                <a href="#fitur" class="nav-link">
                    Fitur
                </a>

                <a href="#cara-kerja" class="nav-link">
                    Cara Kerja
                </a>

                <a href="#tentang" class="nav-link">
                    Tentang
                </a>

            </div>


            <!-- MASUK & DAFTAR -->

            <div class="nav-actions">

                <a
                    href="{{ route('guru.login') }}"
                    class="nav-link nav-login-link"
                >
                    Masuk
                </a>

                <a
                    href="{{ route('guru.register') }}"
                    class="nav-daftar-btn"
                >
                    Daftar
                </a>

            </div>


            <!-- MOBILE -->

            <button
                type="button"
                class="mobile-menu-btn"
                id="mobile-menu-button"
                aria-label="Menu"
            >
                <i data-lucide="menu"></i>
            </button>

        </div>


        <!-- MOBILE MENU -->

        <div id="mobile-menu">

            <a href="#beranda" class="mobile-nav-link">
                Beranda
            </a>

            <a href="#fitur" class="mobile-nav-link">
                Fitur
            </a>

            <a href="#cara-kerja" class="mobile-nav-link">
                Cara Kerja
            </a>

            <a href="#tentang" class="mobile-nav-link">
                Tentang
            </a>

            <a
                href="{{ route('guru.login') }}"
                class="mobile-login-btn"
            >
                Masuk
            </a>

            <a
                href="{{ route('guru.register') }}"
                class="mobile-daftar-btn"
            >
                Daftar
            </a>

        </div>

    </nav>


    <!-- =========================================================
         HERO
    ========================================================= -->

    <section
        class="guru-hero"
        id="beranda"
    >

        <div class="guru-hero-container">


            <!-- HERO TEXT -->

            <div class="guru-hero-content guru-reveal">

                <div class="guru-badge">

                    <i data-lucide="graduation-cap"></i>

                    PLATFORM PEMBELAJARAN UNTUK GURU TKJ

                </div>


                <h1>

                    Kelola Pembelajaran,
                    <span class="guru-gradient-text">
                        Bangun Generasi Digital.
                    </span>

                </h1>


                <p class="guru-hero-description">

                    Kelola kelas, materi, kuis, dan perkembangan
                    siswa dalam satu platform pembelajaran TKJ
                    yang terintegrasi dan mudah digunakan.

                </p>


                <div class="guru-hero-buttons">

                    <a
                        href="{{ route('guru.login') }}"
                        class="guru-primary-btn"
                    >

                        Mulai Mengajar

                        <i data-lucide="arrow-right"></i>

                    </a>


                    <a
                        href="#fitur"
                        class="guru-secondary-btn"
                    >

                        Pelajari Fitur

                        <i data-lucide="arrow-down"></i>

                    </a>

                </div>


                <div class="guru-hero-note">

                    <i data-lucide="shield-check"></i>

                    Dirancang untuk membantu guru mengajar
                    lebih mudah dan terarah.

                </div>

            </div>


            <!-- RUANG KERJA GURU -->

            <div class="guru-dashboard-wrapper guru-reveal">

                <div class="guru-dashboard-glow"></div>

                <div class="guru-dashboard">

                    <div class="guru-workspace-top">

                        <div class="guru-workspace-title">

                            <div class="guru-workspace-title-icon">
                                <i data-lucide="layout-dashboard"></i>
                            </div>

                            <div>

                                <strong>
                                    Ruang Kerja Guru
                                </strong>

                                <span>
                                    Semua kebutuhan mengajar dalam satu tempat.
                                </span>

                            </div>

                        </div>


                    </div>


                    <div class="guru-workspace-grid">

                        <div class="guru-workspace-card">

                            <div class="guru-workspace-icon">
                                <i data-lucide="users"></i>
                            </div>

                            <h3>
                                Kelola Kelas
                            </h3>

                            <p>
                                Atur kelas, siswa, dan jadwal pembelajaran dengan mudah.
                            </p>

                            <span class="guru-workspace-arrow">
                                <i data-lucide="arrow-right"></i>
                            </span>

                        </div>


                        <div class="guru-workspace-card">

                            <div class="guru-workspace-icon">
                                <i data-lucide="book-open"></i>
                            </div>

                            <h3>
                                Materi Pembelajaran
                            </h3>

                            <p>
                                Buat dan bagikan materi interaktif kepada siswa.
                            </p>

                            <span class="guru-workspace-arrow">
                                <i data-lucide="arrow-right"></i>
                            </span>

                        </div>


                        <div class="guru-workspace-card">

                            <div class="guru-workspace-icon">
                                <i data-lucide="clipboard-check"></i>
                            </div>

                            <h3>
                                Kuis &amp; Evaluasi
                            </h3>

                            <p>
                                Buat kuis, tugas, dan penilaian secara otomatis.
                            </p>

                            <span class="guru-workspace-arrow">
                                <i data-lucide="arrow-right"></i>
                            </span>

                        </div>


                    </div>

                </div>


                <div class="guru-float-card guru-float-left">

                    <i data-lucide="graduation-cap"></i>

                </div>


                <div class="guru-float-card guru-float-right">

                    <i data-lucide="chart-no-axes-combined"></i>

                </div>

            </div>

        </div>

    </section>


    <!-- =========================================================
         BENEFITS
    ========================================================= -->

    <section class="guru-section guru-benefits">

        <div class="guru-section-container">

            <div class="guru-benefit-grid guru-reveal">


                <!-- CARD 1 -->

                <div class="guru-benefit">

                    <i data-lucide="shield-check"></i>

                    <div>

                        <h3>
                            Aman &amp; Terpercaya
                        </h3>

                        <p>
                            Data guru dan siswa terlindungi dengan sistem keamanan terbaik.
                        </p>

                    </div>

                </div>


                <!-- CARD 2 -->

                <div class="guru-benefit">

                    <i data-lucide="zap"></i>

                    <div>

                        <h3>
                            Mudah Digunakan
                        </h3>

                        <p>
                            Tampilan sederhana dan intuitif untuk pengalaman mengajar yang nyaman.
                        </p>

                    </div>

                </div>


                <!-- CARD 3 -->

                <div class="guru-benefit">

                    <i data-lucide="layers-3"></i>

                    <div>

                        <h3>
                            Terintegrasi
                        </h3>

                        <p>
                            Semua kebutuhan pembelajaran terhubung dalam satu platform.
                        </p>

                    </div>

                </div>


                <!-- CARD 4 -->

                <div class="guru-benefit">

                    <i data-lucide="headphones"></i>

                    <div>

                        <h3>
                            Dukungan Penuh
                        </h3>

                        <p>
                            Tim support siap membantu kapan saja saat Anda membutuhkan.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- =========================================================
         FEATURES (INFINITE MARQUEE)
    ========================================================= -->

    <section
        class="guru-section guru-feature-strip-section"
        id="fitur"
    >

        <div class="guru-section-container">


            <div class="guru-feature-heading guru-reveal">

                <div class="guru-feature-heading-text">

                    <h2>
                        Fitur Lengkap untuk<br>

                        <span>
                            Pembelajaran Modern
                        </span>

                    </h2>

                    <p>
                        Bantu siswa belajar lebih efektif dan capai tujuan pembelajaran dengan fitur-fitur unggulan Konekta.
                    </p>

                </div>


                <!-- LAPTOP MOCKUP: DASHBOARD GURU (ANIMATED CURSOR) -->

                <div class="guru-feature-laptop">

                    <div class="guru-laptop-shell">

                        <span class="guru-laptop-notch"></span>

                        <div class="guru-laptop-screen">

                            <!-- SIDEBAR -->

                            <div class="guru-dash-sidebar">

                                <div class="guru-dash-logo">
                                    <span class="guru-dash-logo-icon">
                                        <svg width="34" height="34" viewBox="0 0 200 200" aria-hidden="true"><rect width="200" height="200" rx="44" fill="#0B1F3A" stroke="#2DD4BF" stroke-width="6"/><path d="M65 45V155M65 100L140 45M65 100L140 155" fill="none" stroke="#2DD4BF" stroke-width="16" stroke-linecap="round"/><g fill="#FFFFFF" stroke="none"><circle cx="65" cy="45" r="16"/><circle cx="65" cy="155" r="16"/><circle cx="140" cy="45" r="16"/><circle cx="140" cy="155" r="16"/></g><circle cx="65" cy="100" r="20" fill="#FBBF24" stroke="none"/></svg>
                                    </span>
                                    <span>Konekta</span>
                                </div>

                                <div class="guru-dash-nav">

                                    <div class="guru-dash-nav-item is-active">
                                        <i data-lucide="layout-dashboard"></i>
                                        <span>Beranda</span>
                                    </div>

                                    <div class="guru-dash-nav-item">
                                        <i data-lucide="book-open"></i>
                                        <span>Materi</span>
                                    </div>

                                    <div class="guru-dash-nav-item">
                                        <i data-lucide="clipboard-check"></i>
                                        <span>Kuis &amp; Tugas</span>
                                    </div>

                                    <div class="guru-dash-nav-item">
                                        <i data-lucide="users"></i>
                                        <span>Siswa</span>
                                    </div>

                                    <div class="guru-dash-nav-item">
                                        <i data-lucide="star"></i>
                                        <span>Penilaian</span>
                                    </div>

                                    <div class="guru-dash-nav-item">
                                        <i data-lucide="file-text"></i>
                                        <span>Laporan</span>
                                    </div>

                                    <div class="guru-dash-nav-item">
                                        <i data-lucide="settings"></i>
                                        <span>Pengaturan</span>
                                    </div>

                                </div>

                            </div>


                            <!-- MAIN -->

                            <div class="guru-dash-main">

                                <div class="guru-dash-topbar">

                                    <div>
                                        <h4>Dashboard Guru</h4>
                                        <p>Selamat datang kembali, Guru! 👋</p>
                                    </div>

                                    <div class="guru-dash-topbar-icons">
                                        <i><svg data-lucide="bell" xmlns="http://www.w3.org/2000/svg"></svg></i>
                                        <i class="guru-dash-avatar"></i>
                                    </div>

                                </div>


                                <div class="guru-dash-stats">

                                    <div class="guru-dash-stat-card">
                                        <i><svg data-lucide="users" xmlns="http://www.w3.org/2000/svg"></svg></i>
                                        <strong>128</strong>
                                        <small>Siswa Aktif</small>
                                    </div>

                                    <div class="guru-dash-stat-card">
                                        <i><svg data-lucide="book-open" xmlns="http://www.w3.org/2000/svg"></svg></i>
                                        <strong>24</strong>
                                        <small>Materi</small>
                                    </div>

                                    <div class="guru-dash-stat-card">
                                        <i><svg data-lucide="clipboard-check" xmlns="http://www.w3.org/2000/svg"></svg></i>
                                        <strong>18</strong>
                                        <small>Kuis</small>
                                    </div>

                                    <div class="guru-dash-stat-card">
                                        <i><svg data-lucide="clipboard-list" xmlns="http://www.w3.org/2000/svg"></svg></i>
                                        <strong>12</strong>
                                        <small>Tugas</small>
                                    </div>

                                </div>


                                <div class="guru-dash-panels">

                                    <div class="guru-dash-panel">

                                        <div class="guru-dash-panel-title">
                                            Perkembangan Pembelajaran
                                            <span class="guru-dash-pill">86%</span>
                                        </div>

                                        <div class="guru-dash-chart">
                                            <svg viewBox="0 0 200 60" preserveAspectRatio="none">
                                                <polyline
                                                    points="0,48 30,42 60,45 90,26 120,32 150,14 200,8"
                                                    fill="none"
                                                    stroke="#5b8cff"
                                                    stroke-width="3"
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                />
                                                <polygon
                                                    points="0,48 30,42 60,45 90,26 120,32 150,14 200,8 200,60 0,60"
                                                    fill="url(#guruChartFill)"
                                                    opacity="0.35"
                                                />
                                                <defs>
                                                    <linearGradient id="guruChartFill" x1="0" y1="0" x2="0" y2="1">
                                                        <stop offset="0%" stop-color="#5b8cff" />
                                                        <stop offset="100%" stop-color="#5b8cff" stop-opacity="0" />
                                                    </linearGradient>
                                                </defs>
                                            </svg>
                                        </div>

                                    </div>

                                    <div class="guru-dash-panel">

                                        <div class="guru-dash-panel-title">
                                            Tugas Perlu Diperiksa
                                        </div>

                                        <div class="guru-dash-tasklist">

                                            <div class="guru-dash-task">
                                                <span class="guru-dash-badge">5</span>
                                                <span>Tugas menunggu</span>
                                            </div>

                                            <div class="guru-dash-task">
                                                <span class="guru-dash-badge">3</span>
                                                <span>Kuis menunggu</span>
                                            </div>

                                            <div class="guru-dash-task">
                                                <span class="guru-dash-badge">2</span>
                                                <span>Diskusi menunggu</span>
                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>

                            <!-- ANIMATED CURSOR -->

                            <span class="guru-dash-cursor">
                                <svg viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M2 1.5 L2 13.5 L5.2 10.6 L7.3 15 L9.4 14 L7.3 9.6 L11.4 9.2 Z"
                                        fill="#ffffff"
                                        stroke="#1c2b4d"
                                        stroke-width="0.8"
                                        stroke-linejoin="round"
                                    />
                                </svg>
                            </span>

                        </div>

                    </div>

                    <div class="guru-laptop-base"></div>

                </div>

            </div>


            <div class="guru-feature-strip-viewport">

                <div class="guru-feature-strip" id="guru-feature-strip">

                    <!-- SET 1 -->

                    <div class="guru-feature-strip-card" data-color="blue">
                        <div class="guru-feature-strip-icon">
                            <i data-lucide="users-round"></i>
                        </div>
                        <h3>Kelola Kelas</h3>
                        <p>Buat dan kelola kelas dengan praktis.</p>
                    </div>

                    <div class="guru-feature-strip-card" data-color="cyan">
                        <div class="guru-feature-strip-icon">
                            <i data-lucide="book-open"></i>
                        </div>
                        <h3>Materi Interaktif</h3>
                        <p>Buat materi menarik dan mudah dipahami.</p>
                    </div>

                    <div class="guru-feature-strip-card" data-color="purple">
                        <div class="guru-feature-strip-icon">
                            <i data-lucide="clipboard-check"></i>
                        </div>
                        <h3>Kuis &amp; Tugas</h3>
                        <p>Evaluasi hasil pembelajaran secara otomatis.</p>
                    </div>

                    <div class="guru-feature-strip-card" data-color="indigo">
                        <div class="guru-feature-strip-icon">
                            <i data-lucide="chart-column"></i>
                        </div>
                        <h3>Laporan Lengkap</h3>
                        <p>Pantau perkembangan siswa secara real-time.</p>
                    </div>


                    <!-- SET 2 (duplicate, aria-hidden, makes the loop seamless) -->

                    <div class="guru-feature-strip-card" data-color="blue" aria-hidden="true">
                        <div class="guru-feature-strip-icon">
                            <i data-lucide="users-round"></i>
                        </div>
                        <h3>Kelola Kelas</h3>
                        <p>Buat dan kelola kelas dengan praktis.</p>
                    </div>

                    <div class="guru-feature-strip-card" data-color="cyan" aria-hidden="true">
                        <div class="guru-feature-strip-icon">
                            <i data-lucide="book-open"></i>
                        </div>
                        <h3>Materi Interaktif</h3>
                        <p>Buat materi menarik dan mudah dipahami.</p>
                    </div>

                    <div class="guru-feature-strip-card" data-color="purple" aria-hidden="true">
                        <div class="guru-feature-strip-icon">
                            <i data-lucide="clipboard-check"></i>
                        </div>
                        <h3>Kuis &amp; Tugas</h3>
                        <p>Evaluasi hasil pembelajaran secara otomatis.</p>
                    </div>

                    <div class="guru-feature-strip-card" data-color="indigo" aria-hidden="true">
                        <div class="guru-feature-strip-icon">
                            <i data-lucide="chart-column"></i>
                        </div>
                        <h3>Laporan Lengkap</h3>
                        <p>Pantau perkembangan siswa secara real-time.</p>
                    </div>


                </div>

            </div>

        </div>

    </section>


    <!-- =========================================================
         TEACHER SECTION
    ========================================================= -->

    <section
        class="guru-section guru-teacher-section"
        id="tentang"
    >

        <div class="guru-section-container">


            <div class="guru-teacher-layout">


                <!-- VISUAL -->

                <div class="guru-teacher-visual guru-reveal">

                    <div class="guru-visual-glow"></div>
                    <div class="guru-visual-grid"></div>

                    <div class="guru-visual-main">

                        <div class="guru-visual-top">

                            <div>
                                <span class="guru-visual-title">
                                    Perkembangan Kelas
                                </span>
                                <span class="guru-visual-sub">
                                    6 pekan terakhir
                                </span>
                            </div>

                            <span class="guru-visual-pill">
                                <i class="guru-live-dot"></i>
                                Semester Aktif
                            </span>

                        </div>

                        <div class="guru-visual-stats">
                            <div>
                                <strong>32</strong>
                                <span>Siswa aktif</span>
                            </div>
                            <div>
                                <strong>12</strong>
                                <span>Tugas masuk</span>
                            </div>
                            <div>
                                <strong>86</strong>
                                <span>Rata-rata nilai</span>
                            </div>
                        </div>

                        <div class="guru-visual-bars">
                            <div class="guru-bar" style="--h:48%;--i:0"><span class="guru-bar-val">62</span></div>
                            <div class="guru-bar" style="--h:65%;--i:1"><span class="guru-bar-val">70</span></div>
                            <div class="guru-bar" style="--h:52%;--i:2"><span class="guru-bar-val">65</span></div>
                            <div class="guru-bar" style="--h:82%;--i:3"><span class="guru-bar-val">81</span></div>
                            <div class="guru-bar" style="--h:72%;--i:4"><span class="guru-bar-val">76</span></div>
                            <div class="guru-bar" style="--h:94%;--i:5"><span class="guru-bar-val">86</span></div>
                        </div>

                        <div class="guru-visual-axis">
                            <span>P1</span><span>P2</span><span>P3</span><span>P4</span><span>P5</span><span>P6</span>
                        </div>

                    </div>


                    <div class="guru-visual-chip">
                        <span class="guru-visual-chip-icon">
                            <i data-lucide="check-circle-2"></i>
                        </span>
                        <div>
                            <strong>92%</strong>
                            <span>Tugas terkumpul</span>
                        </div>
                    </div>


                    <div class="guru-visual-floating">

                        <div class="guru-floating-top">

                            <div class="guru-floating-icon">
                                <i data-lucide="trending-up"></i>
                            </div>

                            <strong>
                                Progress Siswa
                            </strong>

                        </div>

                        <div class="guru-floating-value">
                            +24%
                        </div>

                        <div class="guru-floating-desc">
                            Peningkatan aktivitas belajar
                        </div>

                        <div class="guru-floating-track">
                            <div class="guru-floating-fill"></div>
                        </div>

                    </div>

                </div>


                <!-- TEXT -->

                <div class="guru-teacher-content guru-reveal">

                    <span class="small-title">
                        UNTUK GURU TKJ
                    </span>

                    <h2>

                        Guru Tidak Hanya Mengajar.

                        <span class="guru-gradient-text">
                            Guru Membentuk Perjalanan Belajar.
                        </span>

                    </h2>


                    <p>
                        Konekta membantu guru mengelola proses pembelajaran dari awal hingga evaluasi, sehingga setiap siswa dapat belajar dengan lebih terarah.
                    </p>


                    <div class="guru-check-list">

                        <div class="guru-check" style="--i:0">

                            <span class="guru-check-icon">
                                <i data-lucide="layout-dashboard"></i>
                            </span>

                            <div class="guru-check-text">
                                <strong>Kelola kelas dalam satu tempat</strong>
                                <span>Materi, tugas, dan asesmen tersusun rapi dalam satu dashboard.</span>
                            </div>

                        </div>

                        <div class="guru-check" style="--i:1">

                            <span class="guru-check-icon">
                                <i data-lucide="activity"></i>
                            </span>

                            <div class="guru-check-text">
                                <strong>Pantau aktivitas belajar siswa</strong>
                                <span>Lihat siapa yang aktif dan siapa yang perlu didampingi.</span>
                            </div>

                        </div>

                        <div class="guru-check" style="--i:2">

                            <span class="guru-check-icon">
                                <i data-lucide="clipboard-check"></i>
                            </span>

                            <div class="guru-check-text">
                                <strong>Evaluasi hasil pembelajaran dengan mudah</strong>
                                <span>Rekap nilai dan hasil kuis tersaji otomatis untuk setiap kelas.</span>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- =========================================================
         HOW IT WORKS
    ========================================================= -->

    <section
        class="guru-section"
        id="cara-kerja"
    >

        <div class="guru-section-container">


            <div class="guru-section-heading guru-reveal">

                <span class="small-title">
                    CARA KERJA
                </span>

                <h2>

                    Mulai Mengajar dalam

                    <span class="guru-gradient-text">
                        3 Langkah
                    </span>

                </h2>

                <p>
                    Proses sederhana untuk memulai dan mengelola pembelajaran bersama siswa.
                </p>

            </div>


            <div class="guru-steps">


                <!-- STEP 1 -->

                <div class="guru-step guru-reveal">

                    <div class="guru-step-number">
                        01
                    </div>

                    <i data-lucide="user-plus"></i>

                    <h3>
                        Buat Akun Guru
                    </h3>

                    <p>
                        Daftarkan akun dan lengkapi profil guru.
                    </p>

                </div>


                <!-- STEP 2 -->

                <div class="guru-step guru-reveal">

                    <div class="guru-step-number">
                        02
                    </div>

                    <i data-lucide="school"></i>

                    <h3>
                        Kelola Kelas
                    </h3>

                    <p>
                        Buat kelas dan tambahkan siswa ke dalam pembelajaran.
                    </p>

                </div>


                <!-- STEP 3 -->

                <div class="guru-step guru-reveal">

                    <div class="guru-step-number">
                        03
                    </div>

                    <i data-lucide="presentation"></i>

                    <h3>
                        Mulai Mengajar
                    </h3>

                    <p>
                        Bagikan materi, buat kuis, dan pantau perkembangan siswa.
                    </p>

                </div>

            </div>

        </div>

    </section>


    <!-- =========================================================
         CTA
    ========================================================= -->

    <section class="guru-cta-section">

        <div class="guru-cta guru-reveal">

            <div class="guru-cta-content">

                <h2>
                    Siap Membuat Pembelajaran
                    TKJ Lebih Terarah?
                </h2>

                <p>
                    Mulai kelola kelas dan pembelajaran TKJ dalam satu platform yang sederhana dan terintegrasi.
                </p>


                <div class="guru-cta-buttons">

                    <a
                        href="{{ route('guru.login') }}"
                        class="guru-primary-btn"
                    >

                        Mulai Mengajar

                        <i data-lucide="arrow-right"></i>

                    </a>


                    <a
                        href="#fitur"
                        class="guru-secondary-btn"
                    >
                        Lihat Fitur
                    </a>

                </div>

            </div>

        </div>

    </section>


    <!-- =========================================================
         FOOTER
    ========================================================= -->

    <footer class="guru-footer">

        <div class="guru-footer-container">


            <div class="guru-footer-grid">


                <!-- BRAND -->

                <div class="guru-footer-brand">

                    <a href="#" class="site-logo">

                        <span class="site-logo-icon">
                            <svg width="34" height="34" viewBox="0 0 200 200" aria-hidden="true"><rect width="200" height="200" rx="44" fill="#0B1F3A" stroke="#2DD4BF" stroke-width="6"/><path d="M65 45V155M65 100L140 45M65 100L140 155" fill="none" stroke="#2DD4BF" stroke-width="16" stroke-linecap="round"/><g fill="#FFFFFF" stroke="none"><circle cx="65" cy="45" r="16"/><circle cx="65" cy="155" r="16"/><circle cx="140" cy="45" r="16"/><circle cx="140" cy="155" r="16"/></g><circle cx="65" cy="100" r="20" fill="#FBBF24" stroke="none"/></svg>
                        </span>

                        <span class="site-logo-text">
                            Konekta
                        </span>

                    </a>


                    <p>
                        Platform pembelajaran Teknik Komputer dan Jaringan untuk membantu guru mengelola pembelajaran secara lebih mudah dan terarah.
                    </p>

                </div>


                <!-- NAVIGASI -->

                <div>

                    <h4>
                        Navigasi
                    </h4>

                    <div class="guru-footer-links">

                        <a href="#beranda">
                            Beranda
                        </a>

                        <a href="#fitur">
                            Fitur
                        </a>

                        <a href="#cara-kerja">
                            Cara Kerja
                        </a>

                        <a href="#tentang">
                            Tentang
                        </a>

                    </div>

                </div>


                <!-- UNTUK GURU -->

                <div>

                    <h4>
                        Untuk Guru
                    </h4>

                    <div class="guru-footer-links">

                        <a href="#fitur">
                            Kelola Kelas
                        </a>

                        <a href="#fitur">
                            Materi
                        </a>

                        <a href="#fitur">
                            Kuis
                        </a>

                        <a href="#fitur">
                            Progress Siswa
                        </a>

                    </div>

                </div>


                <!-- BANTUAN -->

                <div>

                    <h4>
                        Bantuan
                    </h4>

                    <div class="guru-footer-links">

                        <a href="#">
                            FAQ
                        </a>

                        <a href="#">
                            Kontak
                        </a>

                        <a href="#">
                            Kebijakan Privasi
                        </a>

                        <a href="#">
                            Syarat &amp; Ketentuan
                        </a>

                    </div>

                </div>

            </div>


            <div class="guru-footer-bottom">

                <span>
                    © 2026 Konekta. All rights reserved.
                </span>

                <span>
                    Platform Pembelajaran TKJ
                </span>

            </div>

        </div>

    </footer>


</div>


<script>

    /* =========================================================
       LUCIDE ICON
    ========================================================= */

    lucide.createIcons();


    /* =========================================================
       NAVBAR SCROLL
    ========================================================= */

    const siteNav =
        document.getElementById('site-nav');

    function updateNavbar() {

        if (!siteNav) return;

        if (window.scrollY > 15) {

            siteNav.classList.add('scrolled');

        } else {

            siteNav.classList.remove('scrolled');

        }

    }

    window.addEventListener(
        'scroll',
        updateNavbar
    );

    updateNavbar();


    /* =========================================================
       MOBILE MENU
    ========================================================= */

    const mobileMenuButton =
        document.getElementById(
            'mobile-menu-button'
        );

    const mobileMenu =
        document.getElementById(
            'mobile-menu'
        );

    if (
        mobileMenuButton &&
        mobileMenu
    ) {

        mobileMenuButton.addEventListener(
            'click',
            function () {

                mobileMenu.classList.toggle(
                    'active'
                );

            }
        );


        mobileMenu
            .querySelectorAll(
                '.mobile-nav-link, .mobile-login-btn, .mobile-daftar-btn'
            )
            .forEach(
                function (link) {

                    link.addEventListener(
                        'click',
                        function () {

                            mobileMenu.classList.remove(
                                'active'
                            );

                        }
                    );

                }
            );

    }


    /* =========================================================
       SCROLL REVEAL
    ========================================================= */

    const guruRevealElements =
        document.querySelectorAll(
            '.guru-reveal'
        );

    const guruObserver =
        new IntersectionObserver(
            (entries) => {

                entries.forEach(
                    entry => {

                        if (
                            entry.isIntersecting
                        ) {

                            entry.target.classList.add(
                                'show'
                            );

                            guruObserver.unobserve(
                                entry.target
                            );

                        }

                    }
                );

            },
            {
                threshold: 0.12
            }
        );


    guruRevealElements.forEach(
        element => {

            guruObserver.observe(
                element
            );

        }
    );


    /* =========================================================
       SMOOTH NAVIGATION
    ========================================================= */

    document.querySelectorAll(
        '.nav-menu a[href^="#"], .mobile-nav-link[href^="#"], .guru-footer a[href^="#"]'
    ).forEach(
        link => {

            link.addEventListener(
                'click',
                function(e) {

                    const targetId =
                        this.getAttribute(
                            'href'
                        );

                    if (
                        targetId &&
                        targetId !== '#'
                    ) {

                        const target =
                            document.querySelector(
                                targetId
                            );

                        if (target) {

                            e.preventDefault();

                            target.scrollIntoView({
                                behavior: 'smooth'
                            });

                        }

                    }

                }
            );

        }
    );

</script>

</body>
</html>