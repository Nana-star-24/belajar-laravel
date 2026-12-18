<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Daftar
        @if(($lockedRole ?? null) === 'siswa')
            Siswa
        @elseif(($lockedRole ?? null) === 'guru')
            Guru
        @endif
        - Konekta
    </title>


    <!-- =========================================================
         GOOGLE FONT
    ========================================================== -->

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link
        rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin
    >

    <link
        href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >


    <style>

        /* =====================================================
           GLOBAL
        ====================================================== */

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;

            font-family: 'Inter', sans-serif;

            background: #06152d;

            color: #ffffff;

            overflow-x: hidden;
        }

        h1,
        h2,
        h3,
        h4,
        .font-display {
            font-family: 'Space Grotesk', sans-serif;
        }

        button,
        a,
        input {
            -webkit-tap-highlight-color: transparent;
        }


        /* =====================================================
           NAVBAR
        ====================================================== */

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
                1px solid
                rgba(255, 255, 255, 0.08);

            transition:
                background 0.3s ease,
                box-shadow 0.3s ease;
        }

        #site-nav.scrolled {

            background:
                rgba(3, 13, 29, 0.97);

            box-shadow:
                0 10px 40px
                rgba(0, 0, 0, 0.28);
        }


        /* =====================================================
           NAV CONTAINER
        ====================================================== */

        .nav-container {

            width: 100%;

            height: 76px;

            padding:
                0 38px;

            display: grid;

            grid-template-columns:
                1fr auto 1fr;

            align-items: center;
        }


        /* =====================================================
           LOGO
        ====================================================== */

        .site-logo {

            justify-self: start;

            display: flex;

            align-items: center;

            gap: 12px;

            color: #ffffff;

            text-decoration: none;

            transition:
                transform 0.25s ease;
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

        .site-logo-icon svg {

            width: 31px;
            height: 31px;
        }

        .site-logo-text {

            font-family:
                'Space Grotesk',
                sans-serif;

            font-size: 32.4px;

            line-height: 1;

            font-weight: 800;

            letter-spacing: -0.6px;
        }


        /* =====================================================
           NAV MENU
        ====================================================== */

        .nav-menu {

            justify-self: center;

            display: flex;

            align-items: center;

            justify-content: center;

            gap: 26px;
        }

        .nav-link {

            position: relative;

            color: #e7edf7;

            text-decoration: none;

            font-family:
                'Space Grotesk',
                sans-serif;

            font-size: 1.6rem;

            font-weight: 700;

            padding: 8px 2px;

            transition:
                color 0.25s ease,
                transform 0.25s ease;
        }

        .nav-link:hover {

            color: #ffffff;

            transform:
                translateY(-1px);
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

            transition:
                width 0.3s ease;
        }

        .nav-link:hover::after {
            width: 100%;
        }


        /* =====================================================
           LOGIN NAVBAR LINK
        ====================================================== */

        .nav-login-link {

            justify-self: end;

            cursor: pointer;
        }


        /* =====================================================
           MOBILE BUTTON
        ====================================================== */

        .mobile-menu-btn {

            display: none;

            width: 43px;
            height: 43px;

            border: 1px solid
                rgba(255,255,255,0.12);

            border-radius: 11px;

            background:
                rgba(255,255,255,0.06);

            color: white;

            align-items: center;
            justify-content: center;

            cursor: pointer;
        }


        /* =====================================================
           MOBILE MENU
        ====================================================== */

        #mobile-menu {

            display: none;

            position: fixed;

            top: 76px;

            left: 0;
            right: 0;

            z-index: 8999;

            padding: 20px;

            background:
                rgba(4,16,36,0.98);

            border-bottom:
                1px solid
                rgba(255,255,255,0.08);

            box-shadow:
                0 20px 40px
                rgba(0,0,0,0.30);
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
                rgba(99,102,241,0.12);

            transform:
                translateX(4px);
        }

        .mobile-login-btn {

            width: 100%;

            height: 50px;

            margin-top: 8px;

            border: none;

            border-radius: 12px;

            color: #ffffff;

            background:
                linear-gradient(
                    135deg,
                    #5b46e8,
                    #7c3aed
                );

            font-weight: 800;

            cursor: pointer;
        }


        /* =====================================================
           HERO
           PERBAIKAN:
           Tinggi hero mengikuti tinggi layar.
           Navbar tetap fixed di atas.
        ====================================================== */

        #hero {

            position: relative;

            /* Hero dibuat sedikit lebih tinggi agar bagian bawah
               visual/dashboard tidak terpotong pada layar pendek. */
            height:
                calc(100vh + 76px);

            min-height:
                720px;

            padding-top:
                76px;

            overflow: hidden;

            display: flex;

            align-items: flex-start;
        }

        .hero-image {

            position: absolute;

            inset: 0;

            width: 100%;
            height: 100%;

            object-fit: cover;

            object-position: center right;

            z-index: 0;
        }

        .hero-overlay {

            position: absolute;

            inset: 0;

            z-index: 1;

            background:
                linear-gradient(
                    90deg,
                    rgba(3,15,35,0.98) 0%,
                    rgba(3,15,35,0.90) 28%,
                    rgba(3,15,35,0.60) 50%,
                    rgba(3,15,35,0.15) 78%,
                    rgba(3,15,35,0.05) 100%
                );
        }

        .hero-overlay-bottom {

            position: absolute;

            left: 0;
            right: 0;
            bottom: 0;

            height: 180px;

            z-index: 2;

            background:
                linear-gradient(
                    180deg,
                    transparent,
                    #06152d
                );
        }

        .hero-content {

            position: relative;

            z-index: 5;

            width: 100%;

            padding:
                48px 38px
                110px;
        }

        .hero-inner {

            width: 100%;

            max-width: 760px;
        }


        /* =====================================================
           HERO BADGE
        ====================================================== */

        .badge-trust {

            display: inline-flex;

            align-items: center;

            padding:
                16px 30px;

            margin-bottom: 30px;

            border-radius: 999px;

            background:
                rgba(255,255,255,0.075);

            border:
                1px solid
                rgba(255,255,255,0.20);

            color: #eef2ff;

            font-size: 26px;

            font-weight: 700;

            letter-spacing: -0.2px;

            backdrop-filter:
                blur(12px);

            -webkit-backdrop-filter:
                blur(12px);

            box-shadow:
                0 10px 30px
                rgba(0,0,0,0.12);
        }


        /* =====================================================
           HERO SLIDER
        ====================================================== */

        .hero-slider {

            position: relative;

            min-height: 330px;
        }

        .hero-slide {

            position: absolute;

            inset: 0;

            opacity: 0;

            transform:
                translateY(22px);

            pointer-events: none;

            transition:
                opacity 0.7s ease,
                transform 0.7s ease;
        }

        .hero-slide.active {

            opacity: 1;

            transform:
                translateY(0);

            pointer-events: auto;
        }

        .hero-title {

            margin: 0;

            color: #ffffff;

            font-family:
                'Space Grotesk',
                sans-serif;

            font-size:
                clamp(
                    48px,
                    5.5vw,
                    72px
                );

            line-height: 1.08;

            font-weight: 800;

            letter-spacing: -2px;
        }

        .gradient-text {

            background:
                linear-gradient(
                    90deg,
                    #818cf8,
                    #c4b5fd,
                    #818cf8
                );

            background-size:
                200% auto;

            -webkit-background-clip: text;

            background-clip: text;

            color: transparent;

            animation:
                gradientShift
                4s linear infinite;
        }

        .gradient-text-green {

            background:
                linear-gradient(
                    90deg,
                    #22c55e,
                    #86efac,
                    #22c55e
                );

            background-size:
                200% auto;

            -webkit-background-clip: text;

            background-clip: text;

            color: transparent;

            animation:
                gradientShift
                4s linear infinite;
        }

        @keyframes gradientShift {

            to {
                background-position:
                    200% center;
            }
        }

        .hero-description {

            margin-top: 24px;

            max-width: 720px;

            color: #c7d2fe;

            font-size: 21px;

            line-height: 1.65;
        }


        /* =====================================================
           HERO DOT
        ====================================================== */

        .hero-controls {

            margin-top: 5px;

            display: flex;

            align-items: center;

            gap: 10px;
        }

        .hero-dot {

            width: 9px;
            height: 9px;

            border: none;

            padding: 0;

            border-radius: 50%;

            background:
                rgba(255,255,255,0.30);

            cursor: pointer;

            transition:
                width 0.3s ease,
                background 0.3s ease;
        }

        .hero-dot.active {

            width: 35px;

            border-radius: 999px;

            background:
                linear-gradient(
                    90deg,
                    #818cf8,
                    #c4b5fd
                );
        }

        .hero-progress {

            width: 190px;

            height: 3px;

            margin-top: 13px;

            border-radius: 999px;

            background:
                rgba(255,255,255,0.15);

            overflow: hidden;
        }

        .hero-progress-bar {

            width: 0%;

            height: 100%;

            border-radius: 999px;

            background:
                linear-gradient(
                    90deg,
                    #818cf8,
                    #c4b5fd
                );
        }


        /* =====================================================
           HERO BUTTONS
        ====================================================== */

        .hero-buttons {

            margin-top: 34px;

            display: flex;

            align-items: center;

            gap: 13px;
        }

        .hero-btn {

            min-width: 190px;

            height: 60px;

            padding:
                0 28px;

            display: inline-flex;

            align-items: center;

            justify-content: center;

            border-radius: 12px;

            text-decoration: none;

            font-size: 17px;

            font-weight: 800;

            transition:
                transform 0.25s ease,
                box-shadow 0.25s ease,
                background 0.25s ease;
        }

        .hero-btn-primary {

            color: #ffffff;

            background:
                linear-gradient(
                    135deg,
                    #5b46e8,
                    #7c3aed
                );

            box-shadow:
                0 10px 25px
                rgba(91,70,232,0.28);
        }

        .hero-btn-primary:hover {

            transform:
                translateY(-3px);

            box-shadow:
                0 16px 32px
                rgba(91,70,232,0.40);
        }

        .hero-btn-secondary {

            color: #ffffff;

            border:
                1px solid
                rgba(255,255,255,0.25);

            background:
                rgba(255,255,255,0.025);
        }

        .hero-btn-secondary:hover {

            transform:
                translateY(-3px);

            background:
                rgba(255,255,255,0.08);

            border-color:
                rgba(255,255,255,0.45);
        }

        .hero-btn:active {

            transform:
                scale(0.96);
        }


        /* =====================================================
           GENERAL SECTION
        ====================================================== */

        .tkj-section {

            position: relative;

            padding:
                105px 0;

            overflow: hidden;
        }

        .tkj-tech-bg {

            position: relative;

            background:
                linear-gradient(
                    180deg,
                    #071a33 0%,
                    #0a2343 100%
                );
        }

        .section-pattern {

            position: absolute;

            inset: 0;

            pointer-events: none;

            opacity: 0.075;

            background-image:
                url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='220' height='220' viewBox='0 0 220 220'%3E%3Cg fill='none' stroke='%2390B4E8' stroke-width='1.4'%3E%3Cpath d='M10 30 H80 V90 H150 V30 H210'/%3E%3Cpath d='M10 150 H60 V190 H130 V150 H210'/%3E%3Cpath d='M110 10 V70'/%3E%3Cpath d='M110 130 V210'/%3E%3Ccircle cx='80' cy='90' r='4'/%3E%3Ccircle cx='150' cy='90' r='4'/%3E%3Ccircle cx='60' cy='190' r='4'/%3E%3Ccircle cx='130' cy='150' r='4'/%3E%3Ccircle cx='110' cy='70' r='4'/%3E%3Ccircle cx='110' cy='130' r='4'/%3E%3C/g%3E%3C/svg%3E");

            background-size:
                220px 220px;
        }

        .glow {

            position: absolute;

            border-radius: 50%;

            filter:
                blur(90px);

            pointer-events: none;
        }

        .glow-blue {

            width: 430px;
            height: 430px;

            background:
                rgba(59,130,246,0.18);

            top: -150px;
            left: -150px;
        }

        .glow-purple {

            width: 390px;
            height: 390px;

            background:
                rgba(139,92,246,0.18);

            bottom: -160px;
            right: -130px;
        }

        .section-container {

            position: relative;

            z-index: 5;

            width: 90%;

            max-width: 1220px;

            margin:
                0 auto;
        }

        .section-heading {

            max-width: 780px;

            margin:
                0 auto;

            text-align: center;
        }

        .section-heading h2 {

            margin: 0;

            color: #ffffff;

            font-size:
                clamp(
                    36px,
                    4.8vw,
                    52px
                );

            line-height: 1.15;

            font-weight: 800;

            letter-spacing: -1px;
        }

        .section-heading p {

            margin-top: 18px;

            color: #afc3dd;

            font-size: 19px;

            line-height: 1.7;
        }


        /* =====================================================
           MATERI GRID
        ====================================================== */

        .materi-grid {

            margin-top: 55px;

            display: grid;

            grid-template-columns:
                repeat(3, 1fr);

            gap: 26px;
        }

        .materi-card {

            position: relative;

            min-height: 340px;

            padding: 34px;

            display: flex;

            flex-direction: column;

            align-items: flex-start;

            text-decoration: none;

            overflow: hidden;

            border-radius: 22px;

            background:
                linear-gradient(
                    145deg,
                    rgba(19,50,87,0.94),
                    rgba(13,39,71,0.82)
                );

            border:
                1px solid
                rgba(120,170,230,0.20);

            box-shadow:
                0 14px 35px
                rgba(0,0,0,0.18);

            backdrop-filter:
                blur(12px);

            -webkit-backdrop-filter:
                blur(12px);

            transition:
                transform 0.3s ease,
                border-color 0.3s ease,
                box-shadow 0.3s ease;
        }

        .materi-card::before {

            content: "";

            position: absolute;

            width: 180px;
            height: 180px;

            top: -100px;
            right: -100px;

            border-radius: 50%;

            background:
                rgba(124,58,237,0.20);

            filter:
                blur(35px);

            transition:
                transform 0.4s ease;
        }

        .materi-card:hover {

            transform:
                translateY(-8px);

            border-color:
                rgba(139,92,246,0.55);

            box-shadow:
                0 22px 55px
                rgba(58,53,150,0.30);
        }

        .materi-card:hover::before {

            transform:
                scale(1.5);
        }

        .materi-card:active {

            transform:
                scale(0.97);
        }

        .materi-icon {

            position: relative;

            width: 70px;
            height: 70px;

            display: flex;

            align-items: center;
            justify-content: center;

            margin-bottom: 24px;

            border-radius: 18px;

            color: #ffffff;

            background:
                linear-gradient(
                    135deg,
                    #4f46e5,
                    #7c3aed
                );

            box-shadow:
                0 12px 25px
                rgba(99,70,229,0.30);

            transition:
                transform 0.3s ease,
                box-shadow 0.3s ease;
        }

        .materi-card:hover .materi-icon {

            transform:
                translateY(-3px)
                scale(1.07);

            box-shadow:
                0 15px 32px
                rgba(99,70,229,0.45);
        }

        .materi-icon svg {

            width: 35px;
            height: 35px;
        }

        .materi-card h3 {

            position: relative;

            margin: 0 0 12px;

            color: #ffffff;

            font-size: 26px;

            line-height: 1.25;

            font-weight: 800;
        }

        .materi-card p {

            position: relative;

            margin: 0;

            color: #afc3dd;

            font-size: 17px;

            line-height: 1.6;

            flex: 1;
        }

        .materi-card-button {

            position: relative;

            margin-top: 22px;

            display: inline-flex;

            align-items: center;

            gap: 8px;

            padding:
                13px 20px;

            border-radius: 10px;

            color: #ffffff;

            background:
                linear-gradient(
                    135deg,
                    #6366f1,
                    #8b5cf6
                );

            font-size: 16px;

            font-weight: 800;

            transition:
                transform 0.25s ease,
                box-shadow 0.25s ease;
        }

        .materi-card:hover .materi-card-button {

            transform:
                translateX(4px);

            box-shadow:
                0 8px 20px
                rgba(99,102,241,0.40);
        }

        .materi-card-button svg {

            width: 16px;
            height: 16px;
        }


        /* =====================================================
           KEUNGGULAN
        ====================================================== */

        .feature-grid {

            margin-top: 55px;

            display: grid;

            grid-template-columns:
                repeat(3, 1fr);

            gap: 24px;
        }

        .feature-card {

            min-height: 280px;

            padding: 34px;

            border-radius: 20px;

            background:
                rgba(14,41,74,0.88);

            border:
                1px solid
                rgba(120,170,230,0.16);

            transition:
                transform 0.3s ease,
                border-color 0.3s ease,
                box-shadow 0.3s ease;
        }

        .feature-card:hover {

            transform:
                translateY(-7px);

            border-color:
                rgba(139,92,246,0.45);

            box-shadow:
                0 20px 45px
                rgba(79,70,229,0.23);
        }

        .feature-icon {

            width: 66px;
            height: 66px;

            display: flex;

            align-items: center;
            justify-content: center;

            margin-bottom: 22px;

            border-radius: 16px;

            color: #ffffff;

            background:
                linear-gradient(
                    135deg,
                    #4f46e5,
                    #7c3aed
                );

            transition:
                transform 0.3s ease;
        }

        .feature-card:hover .feature-icon {

            transform:
                scale(1.08)
                rotate(-2deg);
        }

        .feature-icon svg {

            width: 33px;
            height: 33px;
        }

        .feature-card h3 {

            margin: 0 0 12px;

            color: #ffffff;

            font-size: 23px;

            font-weight: 800;
        }

        .feature-card p {

            margin: 0;

            color: #afc3dd;

            font-size: 16px;

            line-height: 1.7;
        }


        /* =====================================================
           ALUR BELAJAR
        ====================================================== */

        .timeline {

            margin-top: 65px;

            display: flex;

            align-items: flex-start;

            justify-content: space-between;
        }

        .timeline-step {

            position: relative;

            flex: 1;

            text-align: center;

            padding:
                0 14px;
        }

        .timeline-line {

            position: absolute;

            top: 43px;

            left: 50%;

            width: 100%;

            height: 3px;

            background:
                linear-gradient(
                    90deg,
                    rgba(99,102,241,0.45),
                    rgba(139,92,246,0.20)
                );
        }

        .timeline-step:last-child .timeline-line {
            display: none;
        }

        .timeline-circle {

            position: relative;

            z-index: 2;

            width: 86px;
            height: 86px;

            margin:
                0 auto;

            display: flex;

            align-items: center;
            justify-content: center;

            border-radius: 50%;

            color: #ffffff;

            font-size: 25px;

            font-weight: 800;

            background:
                linear-gradient(
                    135deg,
                    #4f46e5,
                    #8b5cf6
                );

            border:
                2px solid
                rgba(255,255,255,0.15);

            box-shadow:
                0 0 30px
                rgba(99,102,241,0.30);

            transition:
                transform 0.3s ease,
                box-shadow 0.3s ease;
        }

        .timeline-step:hover .timeline-circle {

            transform:
                scale(1.10);

            box-shadow:
                0 0 45px
                rgba(99,102,241,0.50);
        }

        .timeline-content {

            margin-top: 24px;
        }

        .timeline-content svg {

            width: 29px;
            height: 29px;

            color: #c7d2fe;

            margin-bottom: 10px;
        }

        .timeline-content h3 {

            margin: 0 0 10px;

            color: #ffffff;

            font-size: 22px;

            font-weight: 800;
        }

        .timeline-content p {

            max-width: 270px;

            margin:
                0 auto;

            color: #afc3dd;

            font-size: 17px;

            line-height: 1.6;
        }


        /* =====================================================
           CTA
        ====================================================== */

        .cta-section {

            padding:
                90px 0 100px;

            background:
                #071a33;
        }

        .cta-box {

            position: relative;

            width: 90%;

            max-width: 1220px;

            min-height: 390px;

            margin:
                0 auto;

            display: flex;

            align-items: center;

            justify-content: center;

            overflow: hidden;

            border-radius: 28px;

            background:
                linear-gradient(
                    135deg,
                    #111c4e,
                    #312e81,
                    #4c1d95
                );

            box-shadow:
                0 25px 70px
                rgba(0,0,0,0.22);
        }

        .cta-content {

            position: relative;

            z-index: 5;

            max-width: 800px;

            padding:
                65px 25px;

            text-align: center;
        }

        .cta-content h2 {

            margin: 0;

            color: #ffffff;

            font-size:
                clamp(
                    36px,
                    5vw,
                    54px
                );

            font-weight: 800;
        }

        .cta-content p {

            margin-top: 18px;

            color: #e6e8ff;

            font-size: 19px;

            line-height: 1.7;
        }

        .cta-buttons {

            margin-top: 34px;

            display: flex;

            align-items: center;

            justify-content: center;

            gap: 16px;
        }

        .cta-primary,
        .cta-secondary {

            min-width: 190px;

            height: 58px;

            padding:
                0 26px;

            display: inline-flex;

            align-items: center;

            justify-content: center;

            border-radius: 12px;

            text-decoration: none;

            font-size: 17px;

            font-weight: 800;

            transition:
                transform 0.25s ease,
                box-shadow 0.25s ease;
        }

        .cta-primary {

            color: #4338ca;

            background: #ffffff;
        }

        .cta-secondary {

            color: #ffffff;

            border:
                1px solid
                rgba(255,255,255,0.40);
        }

        .cta-primary:hover,
        .cta-secondary:hover {

            transform:
                translateY(-3px);
        }

        .cta-primary:hover {

            box-shadow:
                0 14px 30px
                rgba(0,0,0,0.22);
        }

        .cta-secondary:hover {

            background:
                rgba(255,255,255,0.10);
        }


        /* =====================================================
           FOOTER
        ====================================================== */

        .footer {

            background:
                #040f21;

            border-top:
                1px solid
                rgba(120,170,230,0.12);

            padding:
                65px 0 25px;
        }

        .footer-container {

            width: 90%;

            max-width: 1220px;

            margin:
                0 auto;
        }

        .footer-grid {

            display: grid;

            grid-template-columns:
                1.3fr 1fr 1fr 1fr;

            justify-content:
                space-between;

            gap: 60px;
        }

        .footer-logo {

            display: flex;

            align-items: center;

            gap: 12px;
        }

        .footer-logo svg {

            width: 34px;
            height: 34px;
        }

        .footer-logo span {

            color: #ffffff;

            font-family:
                'Space Grotesk',
                sans-serif;

            font-size: 35.1px;

            font-weight: 800;
        }

        .footer-description {

            max-width: 420px;

            margin-top: 18px;

            color: #afc3dd;

            font-size: 17px;

            line-height: 1.7;
        }

        .footer h4 {

            margin:
                0 0 19px;

            color: #ffffff;

            font-size: 19px;

            font-weight: 800;
        }

        .footer-link {

            display: block;

            margin-bottom: 13px;

            color: #afc3dd;

            text-decoration: none;

            font-size: 16px;

            transition:
                color 0.2s ease,
                transform 0.2s ease;
        }

        .footer-link:hover {

            color: #8b5cf6;

            transform:
                translateX(3px);
        }

        .footer-bottom {

            margin-top: 50px;

            padding-top: 23px;

            border-top:
                1px solid
                rgba(255,255,255,0.08);

            text-align: center;

            color: #7890ac;

            font-size: 15px;
        }


        /* =====================================================
           SCROLL REVEAL
        ====================================================== */

        .reveal {

            opacity: 0;

            transform:
                translateY(30px);

            transition:
                opacity 0.7s ease,
                transform 0.7s ease;
        }

        .reveal.visible {

            opacity: 1;

            transform:
                translateY(0);
        }


        /* =====================================================
           LOGIN MODAL OVERLAY
        ====================================================== */

        #register-modal {

            position: fixed;

            inset: 0;

            z-index: 20000;

            display: flex;

            align-items: center;

            justify-content: center;

            padding: 25px;

            background:
                rgba(1,8,22,0.76);

            backdrop-filter:
                blur(10px);

            -webkit-backdrop-filter:
                blur(10px);

            opacity: 0;

            visibility: hidden;

            pointer-events: none;

            transition:
                opacity 0.3s ease,
                visibility 0.3s ease;
        }

        #register-modal.active {

            opacity: 1;

            visibility: visible;

            pointer-events: auto;
        }


        #login-modal {

            position: fixed;

            inset: 0;

            z-index: 20000;

            display: flex;

            align-items: center;

            justify-content: center;

            padding: 25px;

            background:
                rgba(1,8,22,0.76);

            backdrop-filter:
                blur(10px);

            -webkit-backdrop-filter:
                blur(10px);

            opacity: 0;

            visibility: hidden;

            pointer-events: none;

            transition:
                opacity 0.3s ease,
                visibility 0.3s ease;
        }

        #login-modal.active {

            opacity: 1;

            visibility: visible;

            pointer-events: auto;
        }


        /* =====================================================
           LOGIN BOX
        ====================================================== */

        .login-box {

            position: relative;

            width:
                min(
                    520px,
                    100%
                );

            max-height:
                calc(100vh - 50px);

            overflow-y: auto;

            scrollbar-width: none;

            -ms-overflow-style: none;

            padding:
                43px;

            border-radius: 26px;

            background:
                #ffffff;

            box-shadow:
                0 35px 100px
                rgba(0,0,0,0.50);

            transform:
                translateY(30px)
                scale(0.94);

            transition:
                transform 0.4s
                cubic-bezier(
                    0.16,
                    1,
                    0.3,
                    1
                );
        }

        .login-box::-webkit-scrollbar {
            display: none;
        }

        #register-modal.active .login-box {

            transform:
                translateY(0)
                scale(1);
        }

        #login-modal.active .login-box {

            transform:
                translateY(0)
                scale(1);
        }


        /* =====================================================
           LOGIN CLOSE
        ====================================================== */

        .login-close {

            position: absolute;

            top: 19px;
            right: 19px;

            width: 42px;
            height: 42px;

            display: flex;

            align-items: center;
            justify-content: center;

            border: none;

            border-radius: 50%;

            background:
                #f1f3f7;

            color: #64748b;

            cursor: pointer;

            transition:
                background 0.25s ease,
                color 0.25s ease,
                transform 0.25s ease;
        }

        .login-close:hover {

            background:
                #e7e9ef;

            color: #1e293b;

            transform:
                rotate(90deg);
        }

        .login-close svg {

            width: 19px;
            height: 19px;
        }


        /* =====================================================
           LOGIN HEADER
        ====================================================== */

        .login-header {

            margin-bottom: 31px;
        }

        .login-badge {

            display: inline-flex;

            align-items: center;

            gap: 8px;

            padding:
                8px 13px;

            margin-bottom: 17px;

            border-radius: 999px;

            color: #5b46e8;

            background:
                #f3f1ff;

            border:
                1px solid
                #ddd7ff;

            font-size: 13px;

            font-weight: 800;
        }

        .login-header h2 {

            margin: 0 0 9px;

            color: #172033;

            font-size: 32px;

            line-height: 1.15;

            font-weight: 800;

            letter-spacing: -0.7px;
        }

        .login-header h2 span {

            color: #6847e8;
        }

        .login-header p {

            margin: 0;

            color: #64748b;

            font-size: 15px;

            line-height: 1.6;
        }


        /* =====================================================
           LOGIN FORM
        ====================================================== */

        .form-group {

            margin-bottom: 22px;
        }

        .form-label {

            display: block;

            margin-bottom: 9px;

            color: #263449;

            font-size: 14px;

            font-weight: 800;
        }

        .input-wrapper {

            position: relative;

            width: 100%;

            height: 57px;
        }

        .input-icon {

            position: absolute;

            top: 0;
            bottom: 0;
            left: 17px;

            display: flex;

            align-items: center;

            color: #94a3b8;

            pointer-events: none;
        }

        .input-icon svg {

            width: 18px;
            height: 18px;
        }

        .login-input {

            width: 100%;
            height: 57px;

            padding:
                0 18px 0 49px;

            border:
                1.5px solid
                #d9e0ea;

            border-radius: 13px;

            outline: none;

            color: #172033;

            background:
                #ffffff;

            font-size: 15px;

            transition:
                border-color 0.25s ease,
                box-shadow 0.25s ease;
        }

        .login-input::placeholder {

            color: #9aa6b6;
        }

        .login-input:focus {

            border-color:
                #6847e8;

            box-shadow:
                0 0 0 4px
                rgba(104,71,232,0.10);
        }


        /* =====================================================
           PASSWORD
        ====================================================== */

        .password-input {

            padding-right:
                52px;
        }

        .password-toggle {

            position: absolute;

            top: 0;
            right: 0;

            width: 50px;
            height: 57px;

            display: flex;

            align-items: center;
            justify-content: center;

            border: none;

            background: transparent;

            color: #94a3b8;

            cursor: pointer;
        }

        .password-toggle:hover {

            color: #5b46e8;
        }


        /* =====================================================
           LOGIN OPTIONS
        ====================================================== */

        .login-options {

            display: flex;

            align-items: center;

            justify-content: space-between;

            margin:
                4px 0 26px;

            font-size: 13px;
        }

        .remember {

            display: flex;

            align-items: center;

            gap: 8px;

            color: #64748b;

            cursor: pointer;
        }

        .remember input {

            width: 16px;
            height: 16px;

            accent-color:
                #6747ed;

            cursor: pointer;
        }

        .forgot-password {

            color: #5b46e8;

            text-decoration: none;

            font-weight: 700;
        }

        .forgot-password:hover {

            text-decoration:
                underline;
        }


        /* =====================================================
           LOGIN SUBMIT
        ====================================================== */

        .login-submit {

            width: 100%;

            height: 57px;

            display: flex;

            align-items: center;
            justify-content: center;

            gap: 9px;

            border: none;

            border-radius: 13px;

            color: #ffffff;

            background:
                linear-gradient(
                    135deg,
                    #5b46e8,
                    #7c3aed
                );

            font-size: 16px;

            font-weight: 800;

            cursor: pointer;

            box-shadow:
                0 12px 28px
                rgba(91,70,232,0.28);

            transition:
                transform 0.25s ease,
                box-shadow 0.25s ease,
                filter 0.25s ease;
        }

        .login-submit:hover {

            transform:
                translateY(-2px);

            filter:
                brightness(1.05);

            box-shadow:
                0 16px 34px
                rgba(91,70,232,0.38);
        }

        .login-submit:active {

            transform:
                scale(0.98);
        }

        .login-submit:disabled {

            opacity:
                0.85;

            cursor:
                not-allowed;
        }


        /* =====================================================
           LOGIN REGISTER
        ====================================================== */

        .register-text {

            margin-top: 27px;

            text-align: center;

            color: #64748b;

            font-size: 14px;
        }

        .register-text a {

            color: #5b46e8;

            text-decoration: none;

            font-weight: 800;
        }

        .register-text a:hover {

            text-decoration:
                underline;
        }


        /* =====================================================
           REGISTER: SELECT FIELD
        ====================================================== */

        select.login-input {

            padding-left: 18px;

            appearance: none;

            -webkit-appearance: none;

            background-image:
                url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='18' height='18' viewBox='0 0 24 24' fill='none' stroke='%2394a3b8' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");

            background-repeat: no-repeat;

            background-position: right 16px center;

            padding-right: 42px;
        }

        .field-hint {

            margin: 7px 0 0;

            color: #94a3b8;

            font-size: 12.5px;

            line-height: 1.5;
        }


        /* =====================================================
           REGISTER: PILIH PERAN
        ====================================================== */

        .role-grid {

            display: grid;

            grid-template-columns: 1fr 1fr;

            gap: 12px;
        }

        .role-btn {

            border: 1.5px solid #d9e0ea;

            border-radius: 13px;

            padding: 14px 0;

            font-weight: 800;

            font-size: 14px;

            color: #374151;

            background: #ffffff;

            cursor: pointer;

            transition:
                transform 0.18s ease,
                box-shadow 0.18s ease,
                background 0.18s ease,
                border-color 0.18s ease,
                color 0.18s ease;
        }

        .role-btn:active {
            transform: scale(0.96);
        }

        .role-btn.role-siswa-active {

            background:
                linear-gradient(
                    135deg,
                    #5b46e8,
                    #7c3aed
                );

            color: #ffffff;

            border-color: transparent;

            box-shadow:
                0 10px 24px -8px
                rgba(91,70,232,0.5);
        }

        .role-btn.role-guru-active {

            background:
                linear-gradient(
                    135deg,
                    #f59e0b,
                    #ea580c
                );

            color: #ffffff;

            border-color: transparent;

            box-shadow:
                0 10px 24px -8px
                rgba(234,88,12,0.45);
        }


        /* =====================================================
           REGISTER: SLIDE DOWN AREA
        ====================================================== */

        .reg-slide-down {
            animation: regSlideDown 0.25s ease both;
        }

        @keyframes regSlideDown {

            from {
                opacity: 0;
                transform: translateY(-8px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }


        /* =====================================================
           ERROR / SUCCESS
        ====================================================== */

        .alert {

            margin-bottom: 21px;

            padding:
                13px 15px;

            border-radius: 12px;

            font-size: 13px;

            line-height: 1.5;
        }

        .alert-success {

            color: #166534;

            background: #f0fdf4;

            border:
                1px solid
                #bbf7d0;
        }

        .alert-error {

            color: #b91c1c;

            background: #fef2f2;

            border:
                1px solid
                #fecaca;
        }


        /* =====================================================
           SPINNER
        ====================================================== */

        .spinner {

            width: 18px;

            height: 18px;

            border:
                2.5px solid
                rgba(255,255,255,0.40);

            border-top-color:
                #ffffff;

            border-radius: 50%;

            animation:
                spin 0.7s linear infinite;
        }

        @keyframes spin {

            to {
                transform:
                    rotate(360deg);
            }
        }


        /* =====================================================
           RESPONSIVE TABLET
        ====================================================== */

        @media (max-width: 1100px) {

            .nav-container {
                padding:
                    0 25px;
            }

            .nav-menu {
                gap:
                    25px;
            }

            .nav-link {
                font-size:
                    15px;
            }

            .materi-grid {
                grid-template-columns:
                    repeat(2, 1fr);
            }

            .feature-grid {
                grid-template-columns:
                    repeat(2, 1fr);
            }

            .hero-title {
                font-size:
                    clamp(
                        44px,
                        6.5vw,
                        60px
                    );
            }
        }


        /* =====================================================
           RESPONSIVE MOBILE
        ====================================================== */

        @media (max-width: 767px) {

            #site-nav {
                height: 68px;
            }

            .nav-container {
                height: 68px;

                padding:
                    0 17px;
            }

            .site-logo-icon {
                width: 34px;
                height: 34px;
            }

            .site-logo-icon svg {
                width: 28px;
                height: 28px;
            }

            .site-logo-text {
                font-size: 25.65px;
            }

            .nav-menu,
            .nav-login-link {
                display: none;
            }

            .mobile-menu-btn {
                display: flex;

                justify-self: end;
            }

            #mobile-menu {
                top: 68px;
            }


            /* =================================================
               PERBAIKAN HERO MOBILE
            ================================================== */

            #hero {

                /* Memberi ruang ekstra di bagian bawah agar visual
                   tidak terpotong pada layar mobile yang pendek. */
                height:
                    calc(100svh + 68px);

                min-height:
                    680px;

                padding-top:
                    68px;

                align-items:
                    flex-start;
            }

            .hero-image {

                object-position:
                    65% center;
            }

            .hero-overlay {

                background:
                    linear-gradient(
                        180deg,
                        rgba(3,15,35,0.93),
                        rgba(3,15,35,0.78) 55%,
                        rgba(3,15,35,0.95)
                    );
            }

            .hero-content {

                padding:
                    40px 20px 100px;
            }

            .hero-inner {

                max-width:
                    100%;
            }

            .badge-trust {

                padding:
                    12px 20px;

                font-size:
                    18px;

                margin-bottom:
                    22px;
            }

            .hero-slider {

                min-height:
                    360px;
            }

            .hero-title {

                font-size:
                    clamp(
                        40px,
                        10vw,
                        52px
                    );

                letter-spacing:
                    -1.2px;
            }

            .hero-description {

                font-size:
                    18px;
            }

            .hero-buttons {

                flex-direction:
                    column;

                align-items:
                    stretch;
            }

            .hero-btn {

                width:
                    100%;
            }

            .tkj-section {

                padding:
                    80px 0;
            }

            .section-container {

                width:
                    calc(100% - 34px);
            }

            .section-heading h2 {

                font-size:
                    34px;
            }

            .section-heading p {

                font-size:
                    17px;
            }

            .materi-grid {

                grid-template-columns:
                    1fr;

                gap:
                    18px;

                margin-top:
                    40px;
            }

            .materi-card {

                min-height:
                    290px;

                padding:
                    28px;
            }

            .materi-icon {

                width:
                    60px;

                height:
                    60px;

                margin-bottom:
                    18px;
            }

            .materi-icon svg {

                width:
                    30px;

                height:
                    30px;
            }

            .materi-card h3 {

                font-size:
                    23px;
            }

            .materi-card p {

                font-size:
                    16px;
            }

            .feature-grid {

                grid-template-columns:
                    1fr;

                gap:
                    18px;

                margin-top:
                    40px;
            }

            .timeline {

                flex-direction:
                    column;

                align-items:
                    stretch;

                gap:
                    34px;

                margin-top:
                    45px;
            }

            .timeline-step {

                display:
                    flex;

                align-items:
                    flex-start;

                text-align:
                    left;

                padding:
                    0;
            }

            .timeline-line {

                top:
                    76px;

                left:
                    38px;

                width:
                    2px;

                height:
                    calc(100% + 34px);

                background:
                    rgba(99,102,241,0.35);
            }

            .timeline-step:last-child
            .timeline-line {

                display:
                    none;
            }

            .timeline-circle {

                flex-shrink:
                    0;

                margin:
                    0;

                width:
                    76px;

                height:
                    76px;

                font-size:
                    22px;
            }

            .timeline-content {

                margin:
                    0 0 0 20px;

                padding-top:
                    4px;
            }

            .timeline-content h3 {

                font-size:
                    20px;
            }

            .timeline-content p {

                max-width:
                    none;

                margin:
                    0;

                font-size:
                    16px;
            }

            .cta-section {

                padding-top:
                    60px;

                padding-bottom:
                    75px;
            }

            .cta-box {

                width:
                    calc(100% - 34px);

                min-height:
                    420px;

                border-radius:
                    23px;
            }

            .cta-content p {

                font-size:
                    17px;
            }

            .cta-primary,
            .cta-secondary {

                font-size:
                    16px;

                height:
                    54px;
            }

            .cta-buttons {

                flex-direction:
                    column;
            }

            .cta-primary,
            .cta-secondary {

                width:
                    100%;
            }

            .footer-grid {

                grid-template-columns:
                    1fr 1fr;

                gap:
                    38px 28px;
            }

            .footer-grid > div:first-child {

                grid-column:
                    1 / -1;
            }

            .login-box {

                width:
                    100%;

                padding:
                    32px 23px 27px;

                border-radius:
                    22px;
            }

            .login-header h2 {

                font-size:
                    27px;
            }

            .login-header p {

                font-size:
                    14px;
            }

            .login-options {

                align-items:
                    flex-start;

                gap:
                    10px;
            }
        }


        /* =====================================================
           VERY SMALL MOBILE
        ====================================================== */

        @media (max-width: 420px) {

            .site-logo-text {
                font-size:
                    24.3px;
            }

            .hero-title {

                font-size:
                    38px;
            }

            .hero-slider {

                min-height:
                    380px;
            }

            .login-box {

                padding:
                    30px 19px 25px;
            }

            .login-header h2 {

                font-size:
                    25px;
            }
        }


        /* =====================================================
           REDUCED MOTION
        ====================================================== */

        @media (prefers-reduced-motion: reduce) {

            *,
            *::before,
            *::after {

                scroll-behavior:
                    auto !important;

                animation-duration:
                    0.01ms !important;

                animation-iteration-count:
                    1 !important;

                transition-duration:
                    0.01ms !important;
            }

        }

    </style>

<style>
/* Reset dasar (setara Preflight Tailwind). Dipasang sebagai pengganti Tailwind CDN
   yang tidak dipakai di halaman ini, supaya tampilan tetap sama tapi tidak perlu
   mengunduh dan mengompilasi Tailwind di browser. */
*,::before,::after{box-sizing:border-box;border-width:0;border-style:solid;border-color:#e5e7eb}
html{line-height:1.5;-webkit-text-size-adjust:100%;-moz-tab-size:4;tab-size:4}
body{margin:0;line-height:inherit}
hr{height:0;color:inherit;border-top-width:1px}
h1,h2,h3,h4,h5,h6{font-size:inherit;font-weight:inherit}
a{color:inherit;text-decoration:inherit}
b,strong{font-weight:bolder}
button,input,select,textarea{font-family:inherit;font-size:100%;font-weight:inherit;line-height:inherit;color:inherit;margin:0;padding:0}
button,select{text-transform:none}
button,[type=button],[type=reset],[type=submit]{-webkit-appearance:button;background-color:transparent;background-image:none}
blockquote,dl,dd,h1,h2,h3,h4,h5,h6,hr,figure,p,pre{margin:0}
ol,ul,menu{list-style:none;margin:0;padding:0}
textarea{resize:vertical}
input::placeholder,textarea::placeholder{opacity:1;color:#9ca3af}
img,svg,video,canvas,audio,iframe,embed,object{display:block;vertical-align:middle}
img,video{max-width:100%;height:auto}
[hidden]{display:none}
</style>
</head>


<body>

@php
    // Daftar: kembali ke halaman login
    $kembaliHref = route(($lockedRole ?? null) === 'siswa' ? 'siswa.login' : (($lockedRole ?? null) === 'guru' ? 'guru.login' : 'login'));
    $kembaliSembunyi = false;
@endphp
{{-- TOMBOL KEMBALI --}}
<style>
    .tombol-kembali-auth{position:fixed;top:18px;left:18px;z-index:9999;display:inline-flex;align-items:center;gap:8px;padding:10px 16px;border-radius:12px;background:rgba(255,255,255,.92);color:#334155;font:600 14px/1 'Inter',system-ui,sans-serif;text-decoration:none;border:1px solid rgba(148,163,184,.35);box-shadow:0 6px 18px rgba(15,23,42,.14);backdrop-filter:blur(8px);transition:transform .2s ease,box-shadow .2s ease,color .2s ease}
    .tombol-kembali-auth:hover{transform:translateX(-2px);color:#4f46e5;box-shadow:0 10px 24px rgba(15,23,42,.2)}
    .tombol-kembali-auth svg{width:16px;height:16px}
    .tombol-kembali-auth[hidden]{display:none}
</style>
<a href="{{ $kembaliHref }}" id="tombol-kembali-auth" class="tombol-kembali-auth" {{ $kembaliSembunyi ? 'hidden' : '' }} aria-label="Kembali">
    <svg fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
    Kembali
</a>
<script>
    (function () {
        var t = document.getElementById('tombol-kembali-auth');
        if (!t) return;
        var asalSama = document.referrer && document.referrer.indexOf(location.origin) === 0 && document.referrer !== location.href;
        if (asalSama && history.length > 1) {
            t.hidden = false;
            t.addEventListener('click', function (e) { e.preventDefault(); history.back(); });
        }
    })();
</script>



@php

    /*
    |--------------------------------------------------------------------------
    | ROLE
    |--------------------------------------------------------------------------
    */

    $role = $lockedRole ?? null;

    $loginRouteName =
        $role === 'guru'
            ? 'guru.login'
            : (
                $role === 'siswa'
                    ? 'siswa.login'
                    : 'login'
            );

    $loginActionRoute =
        $role === 'guru'
            ? 'guru.login.submit'
            : (
                $role === 'siswa'
                    ? 'siswa.login.submit'
                    : 'login'
            );

    $registerActionRoute =
        $role === 'guru'
            ? 'guru.register.submit'
            : (
                $role === 'siswa'
                    ? 'siswa.register.submit'
                    : 'register'
            );

@endphp



<!-- =========================================================
     NAVBAR
========================================================== -->

<nav id="site-nav">

    <div class="nav-container">


        <!-- LOGO -->

        <a
            href="#top"
            class="site-logo"
        >

            <div class="site-logo-icon">

                <svg width="34" height="34" viewBox="0 0 200 200" aria-hidden="true"><rect width="200" height="200" rx="44" fill="#0B1F3A" stroke="#2DD4BF" stroke-width="6"/><path d="M65 45V155M65 100L140 45M65 100L140 155" fill="none" stroke="#2DD4BF" stroke-width="16" stroke-linecap="round"/><g fill="#FFFFFF" stroke="none"><circle cx="65" cy="45" r="16"/><circle cx="65" cy="155" r="16"/><circle cx="140" cy="45" r="16"/><circle cx="140" cy="155" r="16"/></g><circle cx="65" cy="100" r="20" fill="#FBBF24" stroke="none"/></svg>

            </div>

            <span class="site-logo-text">
                Konekta
            </span>

        </a>



        <!-- MENU -->

        <div class="nav-menu">

            <a
                href="#top"
                class="nav-link"
            >
                Beranda
            </a>

            <a
                href="#materi"
                class="nav-link"
            >
                Materi
            </a>

            <a
                href="#fitur"
                class="nav-link"
            >
                Fitur
            </a>

            <a
                href="#tentang"
                class="nav-link"
            >
                Tentang
            </a>


            <!-- LOGIN -->

            <a
                href="{{ route($loginRouteName) }}"
                class="nav-link nav-login-link"
                onclick="return goToLoginCard(event);"
            >
                Masuk
            </a>

        </div>



        <!-- MOBILE MENU -->

        <button
            type="button"
            class="mobile-menu-btn"
            id="mobile-menu-button"
        >

            <i
                data-lucide="menu"
            ></i>

        </button>

    </div>


    <!-- MOBILE NAV -->

    <div id="mobile-menu">

        <a
            href="#top"
            class="mobile-nav-link"
        >
            Beranda
        </a>

        <a
            href="#materi"
            class="mobile-nav-link"
        >
            Materi
        </a>

        <a
            href="#fitur"
            class="mobile-nav-link"
        >
            Fitur
        </a>

        <a
            href="#tentang"
            class="mobile-nav-link"
        >
            Tentang
        </a>

        <a
            href="{{ route($loginRouteName) }}"
            class="mobile-login-btn"
            style="text-decoration:none; display:block; text-align:center; line-height:50px;"
            onclick="return goToLoginCard(event);"
        >

            Masuk

        </a>

        

    </div>

</nav>



<!-- ANCHOR -->

<div id="top"></div>



<!-- =========================================================
     HERO
========================================================== -->

<section id="hero">


    <!-- BACKGROUND -->

    <img
        src="{{ asset('images/poster-tjkt-baru.png') }}"
        alt="Poster Jurusan TJKT SMK Negeri 1 Sungailiat"
        class="hero-image"
        loading="eager"
    >


    <!-- OVERLAY -->

    <div class="hero-overlay"></div>

    <div class="hero-overlay-bottom"></div>



    <!-- CONTENT -->

    <div class="hero-content">

        <div class="hero-inner">


            <!-- BADGE -->

            <div
                class="badge-trust reveal"
                id="badge-trust"
            >

                Platform Belajar TKJ Terpercaya

            </div>



            <!-- SLIDER -->

            <div
                class="hero-slider"
                id="hero-slider"
            >


                <!-- SLIDE 1 -->

                <div
                    class="hero-slide active"
                    data-index="0"
                >

                    <h1 class="hero-title">

                        Belajar TKJ,

                        <span class="gradient-text">
                            Wujudkan Masa Depan Digital
                        </span>

                    </h1>

                    <p class="hero-description">

                        Materi, praktik, dan sertifikasi untuk siswa
                        Teknik Jaringan Komputer &amp; Telekomunikasi,
                        semua dalam satu platform.

                    </p>

                </div>



                <!-- SLIDE 2 -->

                <div
                    class="hero-slide"
                    data-index="1"
                >

                    <h1 class="hero-title">

                        Materi

                        <span class="gradient-text-green">
                            Terstruktur
                        </span>

                        &amp; Lengkap

                    </h1>

                    <p class="hero-description">

                        Dari dasar jaringan sampai konfigurasi
                        lanjutan, semua tersusun rapi dan mudah
                        diikuti.

                    </p>

                </div>



                <!-- SLIDE 3 -->

                <div
                    class="hero-slide"
                    data-index="2"
                >

                    <h1 class="hero-title">

                        Praktik Langsung,

                        <span class="gradient-text">
                            Bukan Cuma Teori
                        </span>

                    </h1>

                    <p class="hero-description">

                        Konfigurasi jaringan, coding, dan
                        troubleshooting melalui pembelajaran
                        yang interaktif.

                    </p>

                </div>

            </div>



            <!-- DOT -->

            <div class="hero-controls">

                <button
                    class="hero-dot active"
                    data-slide="0"
                    aria-label="Slide 1"
                ></button>

                <button
                    class="hero-dot"
                    data-slide="1"
                    aria-label="Slide 2"
                ></button>

                <button
                    class="hero-dot"
                    data-slide="2"
                    aria-label="Slide 3"
                ></button>

            </div>


            <!-- PROGRESS -->

            <div class="hero-progress">

                <div
                    class="hero-progress-bar"
                    id="hero-progress-bar"
                ></div>

            </div>



            <!-- BUTTON -->

            <div class="hero-buttons">

                <a
                    href="#"
                    class="hero-btn hero-btn-primary"
                    onclick="openRegisterModal(); return false;"
                >
                    Daftar Sekarang
                </a>

                <a
                    href="#materi"
                    class="hero-btn hero-btn-secondary"
                >
                    Jelajahi Materi
                </a>

            </div>

        </div>

    </div>

</section>



<!-- =========================================================
     MATERI
========================================================== -->

<section
    id="materi"
    class="tkj-section tkj-tech-bg"
>

    <div class="section-pattern"></div>

    <div class="glow glow-blue"></div>

    <div class="glow glow-purple"></div>


    <div class="section-container">


        <!-- HEADING -->

        <div class="section-heading reveal">

            <h2>

                Pelajari Dunia

                <span class="gradient-text">
                    TKJ
                </span>

            </h2>

            <p>

                Materi lengkap untuk membantu kamu memahami
                teori hingga praktik Teknik Komputer dan Jaringan.

            </p>

        </div>



        <!-- CARDS -->

        <div class="materi-grid">


            @php

                $materiList = [

                    [
                        'icon' => 'network',
                        'judul' => 'Jaringan Komputer',
                        'desc' => 'Pelajari dasar jaringan, LAN, WAN, IP Address, subnetting, dan konfigurasi jaringan.'
                    ],

                    [
                        'icon' => 'server',
                        'judul' => 'Server & Sistem Operasi',
                        'desc' => 'Pelajari dasar server, Linux, Windows Server, dan administrasi sistem.'
                    ],

                    [
                        'icon' => 'router',
                        'judul' => 'Perangkat Jaringan',
                        'desc' => 'Kenali router, switch, access point, kabel jaringan, dan perangkat networking lainnya.'
                    ],

                    [
                        'icon' => 'shield',
                        'judul' => 'Keamanan Jaringan',
                        'desc' => 'Pelajari dasar keamanan jaringan, firewall, keamanan data, dan cybersecurity.'
                    ],

                    [
                        'icon' => 'wifi',
                        'judul' => 'Telekomunikasi',
                        'desc' => 'Pelajari fiber optic, komunikasi data, transmisi, dan teknologi telekomunikasi.'
                    ],

                    [
                        'icon' => 'terminal',
                        'judul' => 'Praktik TKJ',
                        'desc' => 'Tingkatkan kemampuan melalui latihan dan simulasi praktik jaringan.'
                    ]

                ];

            @endphp



            @foreach ($materiList as $i => $materi)

                <a
                    href="#"
                    class="materi-card reveal"
                    onclick="openRegisterModal(); return false;"
                    style="
                        transition-delay:
                        {{ $i * 80 }}ms;
                    "
                >

                    <div class="materi-icon">

                        <i
                            data-lucide="{{ $materi['icon'] }}"
                        ></i>

                    </div>


                    <h3>
                        {{ $materi['judul'] }}
                    </h3>


                    <p>
                        {{ $materi['desc'] }}
                    </p>


                    <span class="materi-card-button">

                        Pelajari

                        <i
                            data-lucide="arrow-right"
                        ></i>

                    </span>

                </a>

            @endforeach

        </div>

    </div>

</section>



<!-- =========================================================
     KEUNGGULAN
========================================================== -->

<section
    id="fitur"
    class="tkj-section tkj-tech-bg"
>

    <div class="section-pattern"></div>

    <div class="glow glow-purple"></div>


    <div class="section-container">


        <div class="section-heading reveal">

            <h2>
                Kenapa Belajar di
                <span class="gradient-text">
                    Konekta?
                </span>
            </h2>

            <p>
                Belajar lebih mudah, terarah, dan menyenangkan
                dalam satu platform.
            </p>

        </div>



        <div class="feature-grid">


            @php

                $fiturList = [

                    [
                        'icon' => 'book-open',
                        'judul' => 'Materi Terstruktur',
                        'desc' => 'Materi disusun secara bertahap agar siswa dapat belajar dari dasar hingga tingkat lanjutan.'
                    ],

                    [
                        'icon' => 'flask-conical',
                        'judul' => 'Belajar dengan Praktik',
                        'desc' => 'Tidak hanya memahami teori, siswa juga dapat mempelajari praktik jaringan dan teknologi komputer.'
                    ],

                    [
                        'icon' => 'clipboard-check',
                        'judul' => 'Kuis & Evaluasi',
                        'desc' => 'Uji pemahaman setelah mempelajari materi melalui kuis dan evaluasi.'
                    ]

                ];

            @endphp



            @foreach ($fiturList as $i => $fitur)

                <div
                    class="feature-card reveal"
                    style="
                        transition-delay:
                        {{ $i * 100 }}ms;
                    "
                >

                    <div class="feature-icon">

                        <i
                            data-lucide="{{ $fitur['icon'] }}"
                        ></i>

                    </div>

                    <h3>
                        {{ $fitur['judul'] }}
                    </h3>

                    <p>
                        {{ $fitur['desc'] }}
                    </p>

                </div>

            @endforeach

        </div>

    </div>

</section>



<!-- =========================================================
     ALUR BELAJAR
========================================================== -->

<section
    id="tentang"
    class="tkj-section tkj-tech-bg"
>

    <div class="section-pattern"></div>

    <div class="glow glow-blue"></div>


    <div class="section-container">


        <div class="section-heading reveal">

            <h2>
                Mulai Belajar dalam
                <span class="gradient-text">
                    4 Langkah
                </span>
            </h2>

            <p>
                Ikuti proses belajar yang sederhana dan terarah
                bersama Konekta.
            </p>

        </div>



        <div class="timeline">


            @php

                $steps = [

                    [
                        'nomor' => '01',
                        'icon' => 'user-plus',
                        'judul' => 'Daftar Akun',
                        'desc' => 'Buat akun sebagai siswa untuk mulai menggunakan Konekta.'
                    ],

                    [
                        'nomor' => '02',
                        'icon' => 'book-open',
                        'judul' => 'Pilih Materi',
                        'desc' => 'Pilih materi TKJ sesuai kebutuhan dan kemampuanmu.'
                    ],

                    [
                        'nomor' => '03',
                        'icon' => 'list-checks',
                        'judul' => 'Belajar & Kuis',
                        'desc' => 'Pelajari materi dan uji pemahaman melalui kuis.'
                    ],

                    [
                        'nomor' => '04',
                        'icon' => 'award',
                        'judul' => 'Dapatkan Sertifikat',
                        'desc' => 'Selesaikan pembelajaran dan dapatkan sertifikat sebagai bukti pencapaian.'
                    ]

                ];

            @endphp



            @foreach ($steps as $i => $step)

                <div
                    class="timeline-step reveal"
                    style="
                        transition-delay:
                        {{ $i * 100 }}ms;
                    "
                >

                    <div class="timeline-line"></div>


                    <div class="timeline-circle">

                        {{ $step['nomor'] }}

                    </div>


                    <div class="timeline-content">

                        <i
                            data-lucide="{{ $step['icon'] }}"
                        ></i>

                        <h3>
                            {{ $step['judul'] }}
                        </h3>

                        <p>
                            {{ $step['desc'] }}
                        </p>

                    </div>

                </div>

            @endforeach

        </div>

    </div>

</section>



<!-- =========================================================
     CTA
========================================================== -->

<section class="cta-section">

    <div class="cta-box">

        <div class="section-pattern"></div>

        <div
            class="glow glow-blue"
            style="
                top:-120px;
                left:-100px;
            "
        ></div>

        <div
            class="glow glow-purple"
            style="
                bottom:-120px;
                right:-100px;
            "
        ></div>


        <div class="cta-content reveal">

            <h2>
                Siap Menguasai Dunia TKJ?
            </h2>

            <p>

                Mulai perjalanan belajar dan tingkatkan
                kemampuanmu di bidang Teknik Komputer dan
                Jaringan bersama Konekta.

            </p>


            <div class="cta-buttons">

                <a
                    href="#"
                    class="cta-primary"
                    onclick="openRegisterModal(); return false;"
                >
                    Daftar Sekarang
                </a>

                <a
                    href="#materi"
                    class="cta-secondary"
                >
                    Jelajahi Materi
                </a>

            </div>

        </div>

    </div>

</section>



<!-- =========================================================
     FOOTER
========================================================== -->

<footer class="footer">

    <div class="footer-container">


        <div class="footer-grid">


            <!-- BRAND -->

            <div>

                <div class="footer-logo">

                    <svg width="34" height="34" viewBox="0 0 200 200" aria-hidden="true"><rect width="200" height="200" rx="44" fill="#0B1F3A" stroke="#2DD4BF" stroke-width="6"/><path d="M65 45V155M65 100L140 45M65 100L140 155" fill="none" stroke="#2DD4BF" stroke-width="16" stroke-linecap="round"/><g fill="#FFFFFF" stroke="none"><circle cx="65" cy="45" r="16"/><circle cx="65" cy="155" r="16"/><circle cx="140" cy="45" r="16"/><circle cx="140" cy="155" r="16"/></g><circle cx="65" cy="100" r="20" fill="#FBBF24" stroke="none"/></svg>

                    <span>
                        Konekta
                    </span>

                </div>


                <p class="footer-description">

                    Platform pembelajaran Teknik Komputer dan
                    Jaringan untuk membantu siswa belajar teori,
                    praktik, dan teknologi jaringan secara lebih mudah.

                </p>

            </div>



            <!-- NAVIGASI -->

            <div>

                <h4>
                    Navigasi
                </h4>

                <a
                    href="#top"
                    class="footer-link"
                >
                    Beranda
                </a>

                <a
                    href="#materi"
                    class="footer-link"
                >
                    Materi
                </a>

                <a
                    href="#fitur"
                    class="footer-link"
                >
                    Fitur
                </a>

                <a
                    href="#tentang"
                    class="footer-link"
                >
                    Tentang
                </a>

            </div>



            <!-- PEMBELAJARAN -->

            <div>

                <h4>
                    Pembelajaran
                </h4>

                <a
                    href="#materi"
                    class="footer-link"
                >
                    Jaringan Komputer
                </a>

                <a
                    href="#materi"
                    class="footer-link"
                >
                    Server
                </a>

                <a
                    href="#materi"
                    class="footer-link"
                >
                    Keamanan Jaringan
                </a>

                <a
                    href="#materi"
                    class="footer-link"
                >
                    Telekomunikasi
                </a>

            </div>



            <!-- BANTUAN -->

            <div>

                <h4>
                    Bantuan
                </h4>

                <a
                    href="#"
                    class="footer-link"
                >
                    FAQ
                </a>

                <a
                    href="#"
                    class="footer-link"
                >
                    Kontak
                </a>

                <a
                    href="#"
                    class="footer-link"
                >
                    Kebijakan Privasi
                </a>

                <a
                    href="#"
                    class="footer-link"
                >
                    Syarat &amp; Ketentuan
                </a>

            </div>

        </div>



        <div class="footer-bottom">

            &copy; 2026 Konekta.
            All rights reserved.

        </div>

    </div>

</footer>



<!-- =========================================================
     REGISTER MODAL
========================================================== -->

<div
    id="register-modal"
    aria-hidden="true"
>


    <div
        class="login-box"
        role="dialog"
        aria-modal="true"
        aria-labelledby="register-title"
    >


        <!-- CLOSE -->

        <button
            type="button"
            class="login-close"
            id="close-register"
            aria-label="Tutup"
        >

            <i
                data-lucide="x"
            ></i>

        </button>



        <!-- HEADER -->

        <div class="login-header">


            @if($role === 'guru')

                <div class="login-badge">

                    <i
                        data-lucide="graduation-cap"
                        style="
                            width:16px;
                            height:16px;
                        "
                    ></i>

                    Guru

                </div>

            @elseif($role === 'siswa')

                <div class="login-badge">

                    <i
                        data-lucide="graduation-cap"
                        style="
                            width:16px;
                            height:16px;
                        "
                    ></i>

                    Siswa

                </div>

            @else

                <div class="login-badge">

                    <i
                        data-lucide="user"
                        style="
                            width:16px;
                            height:16px;
                        "
                    ></i>

                    Akun Konekta

                </div>

            @endif


            <h2 id="register-title">

                <span>
                    Buat
                </span>

                Akun

            </h2>


            <p>

                Gratis, cuma butuh beberapa detik untuk
                mulai belajar di <strong>Konekta</strong>.

            </p>

        </div>



        <!-- SUCCESS -->

        @if (session('success'))

            <div class="alert alert-success">

                {{ session('success') }}

            </div>

        @endif



        <!-- ERROR -->

        @if ($errors->any())

            <div class="alert alert-error">

                <ul
                    style="
                        margin:0;
                        padding-left:18px;
                    "
                >

                    @foreach ($errors->all() as $error)

                        <li>
                            {{ $error }}
                        </li>

                    @endforeach

                </ul>

            </div>

        @endif



        <!-- FORM -->

        <form
            method="POST"
            action="{{ route($registerActionRoute) }}"
            id="form-register"
        >

            @csrf

            <input
                type="hidden"
                name="role"
                id="role-input"
                value="{{ $role ?? 'siswa' }}"
            >



            <!-- NAMA LENGKAP -->

            <div class="form-group">

                <label
                    for="name"
                    class="form-label"
                >
                    Nama Lengkap
                </label>


                <div class="input-wrapper">


                    <div class="input-icon">

                        <i
                            data-lucide="user"
                        ></i>

                    </div>


                    <input
                        type="text"
                        name="name"
                        id="name"
                        value="{{ old('name') }}"
                        required
                        autofocus
                        autocomplete="name"
                        placeholder="Masukkan nama lengkap"
                        class="login-input"
                    >

                </div>

            </div>



            <!-- EMAIL -->

            <div class="form-group">

                <label
                    for="email"
                    class="form-label"
                >
                    Email
                </label>


                <div class="input-wrapper">


                    <div class="input-icon">

                        <i
                            data-lucide="mail"
                        ></i>

                    </div>


                    <input
                        type="email"
                        name="email"
                        id="email"
                        value="{{ old('email') }}"
                        required
                        autocomplete="email"
                        placeholder="Masukkan email atau username"
                        class="login-input"
                    >

                </div>

            </div>



            <!-- PASSWORD + ULANGI -->

            <div
                style="
                    display:grid;
                    grid-template-columns:1fr 1fr;
                    gap:14px;
                "
            >

                <div class="form-group">

                    <label
                        for="password-input"
                        class="form-label"
                    >
                        Password
                    </label>


                    <div class="input-wrapper">


                        <input
                            type="password"
                            name="password"
                            id="password-input"
                            required
                            autocomplete="new-password"
                            placeholder="Password"
                            class="login-input password-input"
                            style="padding-left:18px;"
                        >


                        <button
                            type="button"
                            class="password-toggle"
                            id="toggle-password"
                            aria-label="Tampilkan password"
                        >

                            <i
                                data-lucide="eye"
                                id="password-eye"
                            ></i>

                        </button>

                    </div>

                </div>


                <div class="form-group">

                    <label
                        for="password-confirm-input"
                        class="form-label"
                    >
                        Ulangi
                    </label>


                    <div class="input-wrapper">


                        <input
                            type="password"
                            name="password_confirmation"
                            id="password-confirm-input"
                            required
                            autocomplete="new-password"
                            placeholder="Ulangi password"
                            class="login-input password-input"
                            style="padding-left:18px;"
                        >


                        <button
                            type="button"
                            class="password-toggle"
                            id="toggle-password-confirm"
                            aria-label="Tampilkan password"
                        >

                            <i
                                data-lucide="eye"
                                id="password-confirm-eye"
                            ></i>

                        </button>

                    </div>

                </div>

            </div>



            @if(! $role)

            <!-- DAFTAR SEBAGAI -->

            <div class="form-group">

                <label class="form-label">
                    Daftar sebagai
                </label>

                <div class="role-grid">

                    <button
                        type="button"
                        id="btn-siswa"
                        class="role-btn role-siswa-active"
                        onclick="pilihPeran('siswa')"
                    >
                        🎓 Siswa
                    </button>

                    <button
                        type="button"
                        id="btn-guru"
                        class="role-btn"
                        onclick="pilihPeran('guru')"
                    >
                        🧑‍🏫 Guru
                    </button>

                </div>

            </div>

            @endif



            <!-- SUBMIT -->

            <button
                type="submit"
                id="btn-submit"
                class="login-submit"
                style="margin-top:4px;"
            >

                <span id="btn-text">
                    Daftar
                </span>

            </button>

        </form>



        <!-- LOGIN -->

        <div class="register-text">

            Sudah punya akun?

            <a
                href="{{ route($loginRouteName) }}"
                onclick="return goToLoginCard(event);"
            >
                Masuk di sini
            </a>

        </div>

    </div>

</div>



<!-- =========================================================
     LOGIN MODAL (agar tombol "Masuk" langsung tampil di sini,
     tanpa pindah halaman)
========================================================== -->

<div
    id="login-modal"
    aria-hidden="true"
>


    <div
        class="login-box"
        role="dialog"
        aria-modal="true"
        aria-labelledby="login-title"
    >


        <!-- CLOSE -->

        <button
            type="button"
            class="login-close"
            id="close-login"
            aria-label="Tutup"
        >

            <i
                data-lucide="x"
            ></i>

        </button>



        <!-- HEADER -->

        <div class="login-header">


            @if($role === 'guru')

                <div class="login-badge">

                    <i
                        data-lucide="graduation-cap"
                        style="
                            width:16px;
                            height:16px;
                        "
                    ></i>

                    Guru

                </div>

            @elseif($role === 'siswa')

                <div class="login-badge">

                    <i
                        data-lucide="graduation-cap"
                        style="
                            width:16px;
                            height:16px;
                        "
                    ></i>

                    Siswa

                </div>

            @else

                <div class="login-badge">

                    <i
                        data-lucide="user"
                        style="
                            width:16px;
                            height:16px;
                        "
                    ></i>

                    Akun Konekta

                </div>

            @endif


            <h2 id="login-title">

                <span>
                    Masuk
                </span>

                ke Akun

            </h2>


            <p>

                Lanjutkan pembelajaranmu di
                <strong>Konekta</strong>.

            </p>

        </div>



        <!-- FORM -->

        <form
            method="POST"
            action="{{ route($loginActionRoute) }}"
            id="form-login"
        >

            @csrf



            <!-- EMAIL -->

            <div class="form-group">

                <label
                    for="login-email"
                    class="form-label"
                >
                    Email
                </label>


                <div class="input-wrapper">


                    <div class="input-icon">

                        <i
                            data-lucide="mail"
                        ></i>

                    </div>


                    <input
                        type="email"
                        name="email"
                        id="login-email"
                        required
                        autocomplete="email"
                        placeholder="Masukkan email atau username"
                        class="login-input"
                    >

                </div>

            </div>



            <!-- PASSWORD -->

            <div class="form-group">

                <label
                    for="login-password-input"
                    class="form-label"
                >
                    Password
                </label>


                <div class="input-wrapper">


                    <div class="input-icon">

                        <i
                            data-lucide="lock"
                        ></i>

                    </div>


                    <input
                        type="password"
                        name="password"
                        id="login-password-input"
                        required
                        autocomplete="current-password"
                        placeholder="Masukkan password"
                        class="login-input password-input"
                    >


                    <button
                        type="button"
                        class="password-toggle"
                        id="toggle-login-password"
                        aria-label="Tampilkan password"
                    >

                        <i
                            data-lucide="eye"
                        ></i>

                    </button>

                </div>

            </div>



            <!-- OPTIONS -->

            <div class="login-options">


                <label class="remember">

                    <input
                        type="checkbox"
                        name="remember"
                        id="login-remember"
                    >

                    <span>
                        Ingat saya
                    </span>

                </label>


                <a
                    href="#"
                    class="forgot-password"
                >
                    Lupa password?
                </a>

            </div>



            <!-- SUBMIT -->

            <button
                type="submit"
                id="login-btn-submit"
                class="login-submit"
            >

                <span id="login-btn-text">
                    Masuk
                </span>

            </button>

        </form>



        <!-- REGISTER -->

        <div class="register-text">

            Belum punya akun?

            <a
                href="#"
                onclick="closeLoginModal(); openRegisterModal(); return false;"
            >
                Daftar di sini
            </a>

        </div>

    </div>

</div>



<!-- =========================================================
     JAVASCRIPT
========================================================== -->

<script src="https://unpkg.com/gsap@3.12.5/dist/gsap.min.js"></script>
<script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
<script>


    /* =====================================================
       LUCIDE ICON
    ====================================================== */

    if (window.lucide) {

        lucide.createIcons();

    }



    /* =====================================================
       NAVBAR SCROLL
    ====================================================== */

    const siteNav =
        document.getElementById(
            'site-nav'
        );

    function updateNavbar() {

        if (!siteNav) return;

        if (window.scrollY > 15) {

            siteNav.classList.add(
                'scrolled'
            );

        } else {

            siteNav.classList.remove(
                'scrolled'
            );

        }

    }

    window.addEventListener(
        'scroll',
        updateNavbar
    );

    updateNavbar();



    /* =====================================================
       MOBILE MENU
    ====================================================== */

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
                '.mobile-nav-link'
            )
            .forEach(function (link) {

                link.addEventListener(
                    'click',
                    function () {

                        mobileMenu.classList.remove(
                            'active'
                        );

                    }
                );

            });

    }



    /* =====================================================
       REGISTER MODAL
    ====================================================== */

    const registerModal =
        document.getElementById(
            'register-modal'
        );

    const closeRegisterButton =
        document.getElementById(
            'close-register'
        );


    function openRegisterModal() {

        if (!registerModal) return;

        registerModal.classList.add(
            'active'
        );

        registerModal.setAttribute(
            'aria-hidden',
            'false'
        );

        document.body.style.overflow =
            'hidden';


        setTimeout(function () {

            const nameInput =
                document.getElementById(
                    'name'
                );

            if (nameInput) {

                nameInput.focus();

            }

        }, 350);

    }


    function closeRegisterModal() {

        if (!registerModal) return;

        registerModal.classList.remove(
            'active'
        );

        registerModal.setAttribute(
            'aria-hidden',
            'true'
        );

        document.body.style.overflow =
            '';

    }


    if (closeRegisterButton) {

        closeRegisterButton.addEventListener(
            'click',
            closeRegisterModal
        );

    }


    /* =====================================================
       CLICK AREA LUAR MODAL
    ====================================================== */

    if (registerModal) {

        registerModal.addEventListener(
            'click',
            function (event) {

                if (
                    event.target ===
                    registerModal
                ) {

                    closeRegisterModal();

                }

            }
        );

    }


    /* =====================================================
       ESC
    ====================================================== */

    document.addEventListener(
        'keydown',
        function (event) {

            if (
                event.key === 'Escape' &&
                registerModal &&
                registerModal.classList.contains(
                    'active'
                )
            ) {

                closeRegisterModal();

            }

        }
    );



    /* =====================================================
       LOGIN MODAL (dibuka dari tombol "Masuk")
    ====================================================== */

    const loginModal =
        document.getElementById(
            'login-modal'
        );

    const closeLoginButton =
        document.getElementById(
            'close-login'
        );


    function openLoginModal() {

        if (!loginModal) return;

        loginModal.classList.add(
            'active'
        );

        loginModal.setAttribute(
            'aria-hidden',
            'false'
        );

        document.body.style.overflow =
            'hidden';


        setTimeout(function () {

            const loginEmailInput =
                document.getElementById(
                    'login-email'
                );

            if (loginEmailInput) {

                loginEmailInput.focus();

            }

        }, 350);

    }


    function closeLoginModal() {

        if (!loginModal) return;

        loginModal.classList.remove(
            'active'
        );

        loginModal.setAttribute(
            'aria-hidden',
            'true'
        );

        document.body.style.overflow =
            '';

    }


    function goToLoginCard(event) {

        if (event) {
            event.preventDefault();
        }

        closeRegisterModal();
        openLoginModal();

        return false;

    }


    if (closeLoginButton) {

        closeLoginButton.addEventListener(
            'click',
            closeLoginModal
        );

    }


    if (loginModal) {

        loginModal.addEventListener(
            'click',
            function (event) {

                if (
                    event.target ===
                    loginModal
                ) {

                    closeLoginModal();

                }

            }
        );

    }


    document.addEventListener(
        'keydown',
        function (event) {

            if (
                event.key === 'Escape' &&
                loginModal &&
                loginModal.classList.contains(
                    'active'
                )
            ) {

                closeLoginModal();

            }

        }
    );


    const loginPasswordInput =
        document.getElementById(
            'login-password-input'
        );

    const loginPasswordToggle =
        document.getElementById(
            'toggle-login-password'
        );

    if (
        loginPasswordInput &&
        loginPasswordToggle
    ) {

        loginPasswordToggle.addEventListener(
            'click',
            function () {

                loginPasswordInput.type =
                    loginPasswordInput.type === 'password'
                        ? 'text'
                        : 'password';

                loginPasswordToggle.innerHTML =
                    loginPasswordInput.type === 'password'
                        ? '<i data-lucide="eye"></i>'
                        : '<i data-lucide="eye-off"></i>';

                if (window.lucide) {
                    lucide.createIcons();
                }

            }
        );

    }


    const loginForm =
        document.getElementById(
            'form-login'
        );

    if (loginForm) {

        loginForm.addEventListener(
            'submit',
            function () {

                const loginSubmitButton =
                    document.getElementById(
                        'login-btn-submit'
                    );

                const loginButtonText =
                    document.getElementById(
                        'login-btn-text'
                    );

                if (
                    loginSubmitButton &&
                    loginButtonText
                ) {

                    loginSubmitButton.disabled =
                        true;

                    loginButtonText.textContent =
                        'Memproses...';

                    loginSubmitButton.insertAdjacentHTML(
                        'afterbegin',
                        '<span class="spinner"></span>'
                    );

                }

            }
        );

    }



    /* =====================================================
       PILIH PERAN (SISWA / GURU)
    ====================================================== */

    function pilihPeran(peran) {

        const roleInput =
            document.getElementById('role-input');

        const btnSiswa =
            document.getElementById('btn-siswa');

        const btnGuru =
            document.getElementById('btn-guru');

        const areaSiswa =
            document.getElementById('area-siswa');

        const areaGuru =
            document.getElementById('area-guru');

        if (!roleInput || !btnSiswa || !btnGuru) return;

        roleInput.value = peran;

        if (peran === 'siswa') {

            btnSiswa.classList.add('role-siswa-active');
            btnGuru.classList.remove('role-guru-active');

            if (areaSiswa) {
                areaSiswa.classList.remove('hidden');
                areaSiswa.classList.add('reg-slide-down');
            }

            if (areaGuru) {
                areaGuru.classList.add('hidden');
            }

        } else {

            btnGuru.classList.add('role-guru-active');
            btnSiswa.classList.remove('role-siswa-active');

            if (areaGuru) {
                areaGuru.classList.remove('hidden');
                areaGuru.classList.add('reg-slide-down');
            }

            if (areaSiswa) {
                areaSiswa.classList.add('hidden');
            }

        }

        if (window.gsap) {

            gsap.fromTo(
                peran === 'siswa' ? btnSiswa : btnGuru,
                { scale: .93 },
                { scale: 1, duration: .35, ease: 'back.out(3)' }
            );

        }

    }



    /* =====================================================
       PASSWORD TOGGLE
    ====================================================== */

    function pasangTogglePassword(toggleId, inputId) {

        const toggleBtn =
            document.getElementById(toggleId);

        const pwInput =
            document.getElementById(inputId);

        if (!toggleBtn || !pwInput) return;

        toggleBtn.addEventListener(
            'click',
            function () {

                pwInput.type =
                    pwInput.type === 'password'
                        ? 'text'
                        : 'password';

                toggleBtn.innerHTML =
                    pwInput.type === 'password'
                        ? '<i data-lucide="eye"></i>'
                        : '<i data-lucide="eye-off"></i>';

                if (window.lucide) {
                    lucide.createIcons();
                }

            }
        );

    }

    pasangTogglePassword('toggle-password', 'password-input');
    pasangTogglePassword('toggle-password-confirm', 'password-confirm-input');


    /* =====================================================
       REGISTER SUBMIT
    ====================================================== */

    const registerForm =
        document.getElementById(
            'form-register'
        );

    if (registerForm) {

        registerForm.addEventListener(
            'submit',
            function () {

                const submitButton =
                    document.getElementById(
                        'btn-submit'
                    );

                const buttonText =
                    document.getElementById(
                        'btn-text'
                    );


                if (
                    submitButton &&
                    buttonText
                ) {

                    submitButton.disabled =
                        true;

                    buttonText.textContent =
                        'Memproses...';


                    submitButton.insertAdjacentHTML(
                        'afterbegin',
                        '<span class="spinner"></span>'
                    );

                }

            }
        );

    }



    /* =====================================================
       HERO SLIDER
    ====================================================== */

    (function () {

        const slider =
            document.getElementById(
                'hero-slider'
            );

        const progressBar =
            document.getElementById(
                'hero-progress-bar'
            );

        if (!slider) return;


        const slides =
            slider.querySelectorAll(
                '.hero-slide'
            );

        const dots =
            document.querySelectorAll(
                '.hero-dot'
            );


        if (!slides.length) return;


        const DURATION =
            5500;

        let current =
            0;

        let timer =
            null;


        function runProgress() {

            if (!progressBar) return;


            progressBar.style.transition =
                'none';

            progressBar.style.width =
                '0%';


            requestAnimationFrame(
                function () {

                    requestAnimationFrame(
                        function () {

                            progressBar.style.transition =
                                'width ' +
                                DURATION +
                                'ms linear';

                            progressBar.style.width =
                                '100%';

                        }
                    );

                }
            );

        }


        function showSlide(index) {

            slides[current]
                .classList
                .remove('active');


            if (dots[current]) {

                dots[current]
                    .classList
                    .remove('active');

            }


            current =
                (index + slides.length)
                %
                slides.length;


            slides[current]
                .classList
                .add('active');


            if (dots[current]) {

                dots[current]
                    .classList
                    .add('active');

            }


            runProgress();

        }


        function nextSlide() {

            showSlide(
                current + 1
            );

        }


        function startAutoPlay() {

            clearInterval(timer);

            timer =
                setInterval(
                    nextSlide,
                    DURATION
                );

            runProgress();

        }


        dots.forEach(
            function (dot, index) {

                dot.addEventListener(
                    'click',
                    function () {

                        showSlide(
                            index
                        );

                        startAutoPlay();

                    }
                );

            }
        );


        slider.addEventListener(
            'mouseenter',
            function () {

                clearInterval(timer);

            }
        );


        slider.addEventListener(
            'mouseleave',
            function () {

                startAutoPlay();

            }
        );


        startAutoPlay();

    })();



    /* =====================================================
       SCROLL REVEAL
    ====================================================== */

    (function () {

        const elements =
            document.querySelectorAll(
                '.reveal'
            );


        if (!elements.length) return;


        const reducedMotion =
            window.matchMedia(
                '(prefers-reduced-motion: reduce)'
            ).matches;


        if (
            reducedMotion ||
            !('IntersectionObserver' in window)
        ) {

            elements.forEach(
                function (element) {

                    element.classList.add(
                        'visible'
                    );

                }
            );

            return;

        }


        const observer =
            new IntersectionObserver(
                function (entries) {

                    entries.forEach(
                        function (entry) {

                            if (
                                entry.isIntersecting
                            ) {

                                entry.target.classList.add(
                                    'visible'
                                );

                                observer.unobserve(
                                    entry.target
                                );

                            }

                        }
                    );

                },
                {
                    threshold: 0.12,

                    rootMargin:
                        '0px 0px -40px 0px'
                }
            );


        elements.forEach(
            function (element) {

                observer.observe(
                    element
                );

            }
        );

    })();




</script>



</body>

</html>