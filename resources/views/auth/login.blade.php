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
           REGISTER NAVBAR BUTTON (di samping "Masuk")
        ====================================================== */

        .nav-auth {

            justify-self: end;

            display: flex;

            align-items: center;

            gap: 22px;
        }

        .nav-register-btn {

            display: inline-flex;

            align-items: center;

            justify-content: center;

            padding: 9px 22px;

            border-radius: 12px;

            color: #ffffff;

            text-decoration: none;

            font-family:
                'Space Grotesk',
                sans-serif;

            font-size: 1.4rem;

            font-weight: 700;

            cursor: pointer;

            background:
                linear-gradient(
                    135deg,
                    #5b46e8,
                    #7c3aed
                );

            box-shadow:
                0 8px 20px
                rgba(91,70,232,0.28);

            transition:
                transform 0.25s ease,
                box-shadow 0.25s ease;
        }

        .nav-register-btn:hover {

            transform:
                translateY(-2px);

            box-shadow:
                0 12px 26px
                rgba(91,70,232,0.40);
        }

        .mobile-register-btn {

            display: block;

            width: 100%;

            height: 50px;

            margin-top: 10px;

            border-radius: 12px;

            border:
                1px solid
                rgba(255,255,255,0.18);

            color: #ffffff;

            background:
                rgba(255,255,255,0.06);

            text-decoration: none;

            text-align: center;

            line-height: 48px;

            font-weight: 800;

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
            .nav-auth,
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

    

        /* =====================================================
           LOGIN FINAL OVERRIDE - HIGH CONTRAST + COLORFUL CARD
           Hanya untuk LOGIN, tidak mengubah REGISTER.
        ====================================================== */

        #login-modal .login-box {
            width: min(640px, 100%);
            min-height: 575px;
            padding: 55px 55px 45px;
            border-radius: 32px;

            background:
                radial-gradient(
                    circle at 0% 0%,
                    rgba(96, 165, 250, 0.38) 0%,
                    transparent 30%
                ),
                radial-gradient(
                    circle at 100% 100%,
                    rgba(139, 92, 246, 0.30) 0%,
                    transparent 34%
                ),
                linear-gradient(
                    145deg,
                    #e8f1ff 0%,
                    #f7f9ff 48%,
                    #eee9ff 100%
                );

            border: 1px solid rgba(99, 102, 241, 0.24);

            box-shadow:
                0 35px 90px rgba(0, 0, 0, 0.42),
                0 14px 38px rgba(59, 130, 246, 0.14),
                inset 0 1px 0 rgba(255, 255, 255, 0.95);
        }

        #login-modal .login-box::before {
            content: "";
            position: absolute;
            width: 240px;
            height: 240px;
            top: -120px;
            left: -90px;
            border-radius: 50%;
            background: rgba(59, 130, 246, 0.15);
            filter: blur(45px);
            pointer-events: none;
        }

        #login-modal .login-box::after {
            content: "";
            position: absolute;
            width: 220px;
            height: 220px;
            bottom: -120px;
            right: -70px;
            border-radius: 50%;
            background: rgba(124, 58, 237, 0.14);
            filter: blur(48px);
            pointer-events: none;
        }

        #login-modal .login-box > * {
            position: relative;
            z-index: 2;
        }

        #login-modal .login-header {
            margin-bottom: 38px;
            text-align: center;
        }

        #login-modal .login-header h2 {
            margin: 0 0 14px;
            color: #111827 !important;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 39px;
            line-height: 1.16;
            font-weight: 800;
            letter-spacing: -1px;
        }

        #login-modal .login-header p {
            max-width: 520px;
            margin: 0 auto;
            color: #334155 !important;
            font-size: 16px;
            line-height: 1.7;
            font-weight: 600;
        }

        #login-modal .login-header p strong {
            color: #312e81 !important;
            font-weight: 800;
        }

        #login-modal .form-label {
            color: #111827 !important;
            font-size: 15px;
            font-weight: 800;
        }

        #login-modal .login-input {
            height: 61px;
            border: 1.5px solid #b8c4d8;
            border-radius: 15px;
            background: rgba(255, 255, 255, 0.94);
            color: #111827 !important;
            font-size: 16px;
            font-weight: 500;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.04);
        }

        #login-modal .login-input::placeholder {
            color: #64748b !important;
            opacity: 1;
        }

        #login-modal .login-input:focus {
            border-color: #4f46e5;
            background: #ffffff;
            box-shadow:
                0 0 0 4px rgba(79, 70, 229, 0.12),
                0 8px 22px rgba(79, 70, 229, 0.08);
        }

        #login-modal .input-icon {
            color: #64748b !important;
        }

        #login-modal .input-wrapper:focus-within .input-icon {
            color: #4f46e5 !important;
        }

        #login-modal .remember {
            color: #334155 !important;
            font-size: 14px;
            font-weight: 600;
        }

        #login-modal .forgot-password {
            color: #3730a3 !important;
            font-size: 14px;
            font-weight: 800;
        }

        #login-modal .login-submit {
            height: 61px;
            border-radius: 15px;
            color: #ffffff !important;
            font-size: 17px;
            font-weight: 800;
            background:
                linear-gradient(
                    135deg,
                    #2563eb 0%,
                    #4f46e5 50%,
                    #7c3aed 100%
                );
            box-shadow:
                0 15px 30px rgba(79, 70, 229, 0.30);
        }

        #login-modal .register-text {
            color: #475569 !important;
            font-size: 15px;
            font-weight: 500;
        }

        #login-modal .register-text a {
            color: #3730a3 !important;
            font-weight: 800;
        }

        #login-modal .login-close {
            background: rgba(255, 255, 255, 0.92);
            color: #475569;
            border: 1px solid rgba(71, 85, 105, 0.12);
        }

        #login-modal .login-close:hover {
            background: #4f46e5;
            color: #ffffff;
        }

        @media (max-width: 767px) {
            #login-modal .login-box {
                width: min(100%, 640px);
                min-height: 545px;
                padding: 42px 24px 32px;
                border-radius: 25px;
            }

            #login-modal .login-header {
                margin-bottom: 30px;
            }

            #login-modal .login-header h2 {
                font-size: 31px;
                letter-spacing: -0.8px;
            }

            #login-modal .login-header p {
                font-size: 15px;
            }

            #login-modal .login-input,
            #login-modal .login-submit {
                height: 58px;
            }
        }

        @media (max-width: 420px) {
            #login-modal .login-box {
                padding: 37px 20px 28px;
                min-height: 525px;
            }

            #login-modal .login-header h2 {
                font-size: 28px;
            }

            #login-modal .login-header p {
                font-size: 14px;
            }
        }



        /* =====================================================
           FINAL OVERRIDE - LOGIN CARD BIRU TERANG
           Khusus LOGIN agar tidak mengubah REGISTER
        ====================================================== */

        #login-modal .login-box {
            width: min(640px, calc(100vw - 36px));
            min-height: 565px;
            padding: 54px 54px 46px;
            border-radius: 32px;
            position: relative;
            overflow: hidden;

            background:
                radial-gradient(
                    circle at 0% 0%,
                    rgba(96, 165, 250, 0.42) 0%,
                    rgba(96, 165, 250, 0.10) 26%,
                    transparent 48%
                ),
                radial-gradient(
                    circle at 100% 100%,
                    rgba(129, 140, 248, 0.34) 0%,
                    rgba(129, 140, 248, 0.08) 30%,
                    transparent 50%
                ),
                linear-gradient(
                    145deg,
                    #dbeafe 0%,
                    #eff6ff 42%,
                    #e0e7ff 100%
                );

            border: 1px solid rgba(147, 197, 253, 0.68);

            box-shadow:
                0 32px 85px rgba(3, 15, 35, 0.42),
                0 12px 35px rgba(37, 99, 235, 0.18),
                inset 0 1px 0 rgba(255, 255, 255, 0.95);
        }

        #login-modal .login-box::before {
            content: "";
            position: absolute;
            width: 260px;
            height: 260px;
            top: -150px;
            left: -90px;
            border-radius: 50%;
            background: rgba(59, 130, 246, 0.20);
            filter: blur(45px);
            pointer-events: none;
        }

        #login-modal .login-box::after {
            content: "";
            position: absolute;
            width: 240px;
            height: 240px;
            right: -100px;
            bottom: -130px;
            border-radius: 50%;
            background: rgba(99, 102, 241, 0.18);
            filter: blur(48px);
            pointer-events: none;
        }

        #login-modal .login-box > * {
            position: relative;
            z-index: 2;
        }

        /* =====================================================
           TOMBOL X - KANAN ATAS
        ====================================================== */

        #login-modal .login-close {
            position: absolute !important;
            top: 22px !important;
            right: 22px !important;
            left: auto !important;
            bottom: auto !important;

            width: 42px;
            height: 42px;

            display: flex;
            align-items: center;
            justify-content: center;

            border: 1px solid rgba(37, 99, 235, 0.15);
            border-radius: 50%;

            background: rgba(255, 255, 255, 0.72);
            color: #334155;

            box-shadow:
                0 8px 20px rgba(15, 23, 42, 0.10),
                inset 0 1px 0 rgba(255, 255, 255, 0.95);

            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);

            transition:
                transform 0.25s ease,
                background 0.25s ease,
                color 0.25s ease,
                box-shadow 0.25s ease;
        }

        #login-modal .login-close:hover {
            transform: rotate(90deg) scale(1.06);
            background: #ffffff;
            color: #1d4ed8;
            box-shadow:
                0 10px 24px rgba(37, 99, 235, 0.18);
        }

        #login-modal .login-close svg {
            width: 18px;
            height: 18px;
            stroke-width: 2.5;
        }

        /* =====================================================
           TEKS LOGIN - GELAP AGAR JELAS
        ====================================================== */

        #login-modal .login-header {
            text-align: center;
            margin-bottom: 38px;
        }

        #login-modal .login-header h2 {
            margin: 0 0 14px;
            color: #0f172a !important;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 39px;
            line-height: 1.15;
            font-weight: 800;
            letter-spacing: -1px;
        }

        #login-modal .login-header p {
            max-width: 520px;
            margin: 0 auto;
            color: #334155 !important;
            font-size: 16px;
            line-height: 1.7;
            font-weight: 600;
        }

        #login-modal .login-header p strong {
            color: #1e40af !important;
            font-weight: 800;
        }

        #login-modal .form-label {
            color: #0f172a !important;
            font-size: 15px;
            font-weight: 800;
        }

        #login-modal .login-input {
            height: 61px;
            border: 1.5px solid #93a9c7;
            border-radius: 15px;
            background: rgba(255, 255, 255, 0.92);
            color: #0f172a !important;
            font-size: 16px;
            font-weight: 500;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.05);
        }

        #login-modal .login-input::placeholder {
            color: #64748b !important;
            opacity: 1;
        }

        #login-modal .login-input:focus {
            border-color: #2563eb;
            box-shadow:
                0 0 0 4px rgba(37, 99, 235, 0.12),
                0 8px 22px rgba(37, 99, 235, 0.10);
        }

        #login-modal .input-icon {
            color: #64748b !important;
        }

        #login-modal .input-wrapper:focus-within .input-icon {
            color: #2563eb !important;
        }

        #login-modal .remember {
            color: #334155 !important;
            font-size: 14px;
            font-weight: 600;
        }

        #login-modal .forgot-password {
            color: #1d4ed8 !important;
            font-size: 14px;
            font-weight: 800;
        }

        #login-modal .login-submit {
            height: 61px;
            border-radius: 15px;
            color: #ffffff !important;
            font-size: 17px;
            font-weight: 800;
            background:
                linear-gradient(
                    135deg,
                    #2563eb 0%,
                    #4f46e5 52%,
                    #7c3aed 100%
                );
            box-shadow:
                0 15px 30px rgba(37, 99, 235, 0.30);
        }

        #login-modal .register-text {
            color: #475569 !important;
            font-size: 15px;
            font-weight: 500;
        }

        #login-modal .register-text a {
            color: #1d4ed8 !important;
            font-weight: 800;
        }

        @media (max-width: 767px) {
            #login-modal .login-box {
                width: min(100%, calc(100vw - 24px));
                min-height: 545px;
                padding: 45px 24px 32px;
                border-radius: 26px;
            }

            #login-modal .login-close {
                top: 16px !important;
                right: 16px !important;
            }

            #login-modal .login-header {
                margin-bottom: 31px;
            }

            #login-modal .login-header h2 {
                font-size: 31px;
            }

            #login-modal .login-header p {
                font-size: 15px;
            }

            #login-modal .login-input,
            #login-modal .login-submit {
                height: 58px;
            }
        }


        /* =====================================================
           FINAL OVERRIDE - REGISTER CARD SAMA DENGAN LOGIN
           Isi form register tetap, hanya tampilan card yang
           mengikuti card LOGIN.
        ====================================================== */

        #register-modal .login-box {
            width: min(640px, calc(100vw - 36px));
            min-height: 565px;
            padding: 54px 54px 46px;
            border-radius: 32px;
            position: relative;
            overflow: hidden;

            background:
                radial-gradient(
                    circle at 0% 0%,
                    rgba(96, 165, 250, 0.42) 0%,
                    rgba(96, 165, 250, 0.10) 26%,
                    transparent 48%
                ),
                radial-gradient(
                    circle at 100% 100%,
                    rgba(129, 140, 248, 0.34) 0%,
                    rgba(129, 140, 248, 0.08) 30%,
                    transparent 50%
                ),
                linear-gradient(
                    145deg,
                    #dbeafe 0%,
                    #eff6ff 42%,
                    #e0e7ff 100%
                );

            border: 1px solid rgba(147, 197, 253, 0.68);

            box-shadow:
                0 32px 85px rgba(3, 15, 35, 0.42),
                0 12px 35px rgba(37, 99, 235, 0.18),
                inset 0 1px 0 rgba(255, 255, 255, 0.95);
        }

        #register-modal .login-box::before {
            content: "";
            position: absolute;
            width: 260px;
            height: 260px;
            top: -150px;
            left: -90px;
            border-radius: 50%;
            background: rgba(59, 130, 246, 0.20);
            filter: blur(45px);
            pointer-events: none;
        }

        #register-modal .login-box::after {
            content: "";
            position: absolute;
            width: 240px;
            height: 240px;
            right: -100px;
            bottom: -130px;
            border-radius: 50%;
            background: rgba(99, 102, 241, 0.18);
            filter: blur(48px);
            pointer-events: none;
        }

        #register-modal .login-box > * {
            position: relative;
            z-index: 2;
        }

        #register-modal .login-close {
            position: absolute !important;
            top: 22px !important;
            right: 22px !important;
            left: auto !important;
            bottom: auto !important;

            width: 42px;
            height: 42px;

            display: flex;
            align-items: center;
            justify-content: center;

            border: 1px solid rgba(37, 99, 235, 0.15);
            border-radius: 50%;

            background: rgba(255, 255, 255, 0.72);
            color: #334155;

            box-shadow:
                0 8px 20px rgba(15, 23, 42, 0.10),
                inset 0 1px 0 rgba(255, 255, 255, 0.95);

            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);

            transition:
                transform 0.25s ease,
                background 0.25s ease,
                color 0.25s ease,
                box-shadow 0.25s ease;
        }

        #register-modal .login-close:hover {
            transform: rotate(90deg) scale(1.06);
            background: #ffffff;
            color: #1d4ed8;
            box-shadow:
                0 10px 24px rgba(37, 99, 235, 0.18);
        }

        #register-modal .login-close svg {
            width: 18px;
            height: 18px;
            stroke-width: 2.5;
        }

        #register-modal .login-header {
            text-align: center;
            margin-bottom: 38px;
        }

        #register-modal .login-header h2 {
            margin: 0 0 14px;
            color: #0f172a !important;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 39px;
            line-height: 1.15;
            font-weight: 800;
            letter-spacing: -1px;
        }

        #register-modal .login-header p {
            max-width: 520px;
            margin: 0 auto;
            color: #334155 !important;
            font-size: 16px;
            line-height: 1.7;
            font-weight: 600;
        }

        #register-modal .login-header p strong {
            color: #1e40af !important;
            font-weight: 800;
        }

        #register-modal .form-label {
            color: #0f172a !important;
            font-size: 15px;
            font-weight: 800;
        }

        #register-modal .login-input {
            height: 61px;
            border: 1.5px solid #93a9c7;
            border-radius: 15px;
            background: rgba(255, 255, 255, 0.92);
            color: #0f172a !important;
            font-size: 16px;
            font-weight: 500;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.05);
        }

        #register-modal .login-input::placeholder {
            color: #64748b !important;
            opacity: 1;
        }

        #register-modal .login-input:focus {
            border-color: #2563eb;
            box-shadow:
                0 0 0 4px rgba(37, 99, 235, 0.12),
                0 8px 22px rgba(37, 99, 235, 0.10);
        }

        #register-modal .input-icon {
            color: #64748b !important;
        }

        #register-modal .input-wrapper:focus-within .input-icon {
            color: #2563eb !important;
        }

        #register-modal .password-toggle {
            color: #64748b;
        }

        #register-modal .role-btn {
            border-color: #93a9c7;
        }

        #register-modal .field-hint {
            color: #64748b;
        }

        #register-modal .login-submit {
            height: 61px;
            border-radius: 15px;
            color: #ffffff !important;
            font-size: 17px;
            font-weight: 800;
            background:
                linear-gradient(
                    135deg,
                    #2563eb 0%,
                    #4f46e5 52%,
                    #7c3aed 100%
                );
            box-shadow:
                0 15px 30px rgba(37, 99, 235, 0.30);
        }

        #register-modal .register-text {
            color: #475569 !important;
            font-size: 15px;
            font-weight: 500;
        }

        #register-modal .register-text a {
            color: #1d4ed8 !important;
            font-weight: 800;
        }

        @media (max-width: 767px) {
            #register-modal .login-box {
                width: min(100%, calc(100vw - 24px));
                min-height: 545px;
                padding: 45px 24px 32px;
                border-radius: 26px;
            }

            #register-modal .login-close {
                top: 16px !important;
                right: 16px !important;
            }

            #register-modal .login-header {
                margin-bottom: 31px;
            }

            #register-modal .login-header h2 {
                font-size: 31px;
            }

            #register-modal .login-header p {
                font-size: 15px;
            }

            #register-modal .login-input,
            #register-modal .login-submit {
                height: 58px;
            }
        }

        @media (max-width: 420px) {
            #register-modal .login-box {
                padding: 37px 20px 28px;
                min-height: 525px;
            }

            #register-modal .login-header h2 {
                font-size: 28px;
            }

            #register-modal .login-header p {
                font-size: 14px;
            }
        }


/* =========================================================
   FINAL REGISTER FIX - CARD FIT + AGAMA SELECT
========================================================= */
#register-modal { box-sizing:border-box !important; width:100% !important; height:100% !important; padding:10px !important; display:flex !important; align-items:center !important; justify-content:center !important; overflow:hidden !important; }
#register-modal .login-box { box-sizing:border-box !important; width:min(640px,calc(100vw - 20px)) !important; height:auto !important; min-height:0 !important; max-height:calc(100vh - 20px) !important; overflow-x:hidden !important; overflow-y:auto !important; padding:34px 42px 20px !important; }
#register-modal .register-header { text-align:center !important; margin-bottom:18px !important; }
#register-modal .register-header h2 { margin:0 0 7px !important; color:#172033 !important; font-family:'Space Grotesk',sans-serif !important; font-size:32px !important; line-height:1.15 !important; font-weight:800 !important; letter-spacing:-.7px !important; }
#register-modal .register-header p { margin:0 auto !important; max-width:480px !important; color:#334155 !important; font-size:13px !important; line-height:1.5 !important; font-weight:500 !important; }
#register-modal .form-group { margin-bottom:10px !important; }
#register-modal .form-label { display:block !important; margin-bottom:5px !important; color:#172033 !important; font-size:11px !important; font-weight:800 !important; }
#register-modal .input-wrapper { height:42px !important; }
#register-modal .login-input { box-sizing:border-box !important; height:42px !important; min-height:42px !important; border-radius:10px !important; font-size:11px !important; }
#register-modal .password-row { display:grid !important; grid-template-columns:1fr 1fr !important; gap:10px !important; }
#register-modal .password-toggle { height:42px !important; }
#register-modal .agama-group { width:100% !important; margin-bottom:10px !important; }
#register-modal .agama-field { position:relative !important; display:flex !important; align-items:center !important; width:100% !important; height:42px !important; min-height:42px !important; }
#register-modal .agama-field-icon { position:absolute !important; left:13px !important; top:0 !important; bottom:0 !important; width:17px !important; display:flex !important; align-items:center !important; justify-content:center !important; color:#64748b !important; pointer-events:none !important; z-index:3 !important; }
#register-modal .agama-field-icon svg { width:15px !important; height:15px !important; }
#register-modal select.agama-field-select { display:block !important; position:relative !important; box-sizing:border-box !important; width:100% !important; height:42px !important; min-height:42px !important; margin:0 !important; padding:0 38px 0 40px !important; border:1.5px solid #b8c4d8 !important; border-radius:10px !important; outline:none !important; appearance:none !important; -webkit-appearance:none !important; background:#fff !important; color:#334155 !important; font-family:inherit !important; font-size:11px !important; font-weight:500 !important; line-height:42px !important; cursor:pointer !important; opacity:1 !important; visibility:visible !important; box-shadow:0 3px 10px rgba(15,23,42,.04) !important; }
#register-modal select.agama-field-select:focus { border-color:#4f46e5 !important; box-shadow:0 0 0 3px rgba(79,70,229,.11),0 6px 16px rgba(79,70,229,.07) !important; }
#register-modal .agama-field:focus-within .agama-field-icon { color:#4f46e5 !important; }
#register-modal .agama-field-arrow { position:absolute !important; right:11px !important; top:0 !important; bottom:0 !important; width:17px !important; display:flex !important; align-items:center !important; justify-content:center !important; color:#64748b !important; pointer-events:none !important; z-index:4 !important; }
#register-modal .agama-field-arrow svg { width:15px !important; height:15px !important; }
#register-modal .agama-field:focus-within .agama-field-arrow { color:#4f46e5 !important; }
#register-modal .field-hint { margin:3px 0 0 !important; color:#64748b !important; font-size:8.5px !important; line-height:1.3 !important; }
#register-modal .login-submit { height:42px !important; min-height:42px !important; margin-top:2px !important; border-radius:10px !important; font-size:12px !important; }
#register-modal .register-text { margin:9px 0 0 !important; padding-bottom:2px !important; text-align:center !important; font-size:9.5px !important; line-height:1.4 !important; }
#register-modal .login-box::-webkit-scrollbar { width:4px; }
#register-modal .login-box::-webkit-scrollbar-thumb { background:rgba(79,70,229,.25); border-radius:20px; }
@media(max-width:767px){
 #register-modal { padding:6px !important; }
 #register-modal .login-box { width:min(100%,430px) !important; max-height:calc(100vh - 12px) !important; padding:27px 20px 16px !important; border-radius:22px !important; }
 #register-modal .register-header { margin-bottom:15px !important; }
 #register-modal .register-header h2 { font-size:25px !important; margin-bottom:6px !important; }
 #register-modal .register-header p { max-width:340px !important; font-size:10.5px !important; line-height:1.45 !important; }
 #register-modal .form-group { margin-bottom:8px !important; }
 #register-modal .form-label { margin-bottom:4px !important; font-size:10px !important; }
 #register-modal .input-wrapper,#register-modal .login-input { height:38px !important; min-height:38px !important; }
 #register-modal .login-input { border-radius:9px !important; font-size:10.5px !important; }
 #register-modal .password-row { gap:8px !important; }
 #register-modal .password-toggle { height:38px !important; }
 #register-modal .agama-field,#register-modal select.agama-field-select { height:38px !important; min-height:38px !important; }
 #register-modal select.agama-field-select { padding:0 34px 0 37px !important; border-radius:9px !important; font-size:10.5px !important; line-height:38px !important; }
 #register-modal .agama-field-icon { left:11px !important; }
 #register-modal .agama-field-icon svg { width:14px !important; height:14px !important; }
 #register-modal .agama-field-arrow { right:9px !important; }
 #register-modal .agama-field-arrow svg { width:14px !important; height:14px !important; }
 #register-modal .field-hint { font-size:8px !important; }
 #register-modal .login-submit { height:39px !important; min-height:39px !important; font-size:11px !important; }
 #register-modal .register-text { margin-top:7px !important; font-size:8.5px !important; }
 #register-modal .login-close { top:10px !important; right:10px !important; width:30px !important; height:30px !important; }
}
@media(max-width:380px){
 #register-modal .login-box { max-height:calc(100vh - 8px) !important; padding:23px 16px 13px !important; }
 #register-modal .register-header h2 { font-size:23px !important; }
 #register-modal .register-header p { font-size:9.5px !important; }
 #register-modal .form-group { margin-bottom:6px !important; }
 #register-modal .input-wrapper,#register-modal .login-input,#register-modal .password-toggle,#register-modal .agama-field,#register-modal select.agama-field-select { height:36px !important; min-height:36px !important; }
 #register-modal .login-submit { height:37px !important; min-height:37px !important; }
}

    </style>


<style>
/* =========================================================
   FINAL REGISTER CARD SIZE FIX
   Memenuhi tinggi layar dengan ruang atas/bawah,
   tanpa scroll.
========================================================= */
#register-modal {
    box-sizing: border-box !important;
    width: 100% !important;
    height: 100dvh !important;
    min-height: 100vh !important;
    padding: 12px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    overflow: hidden !important;
}
#register-modal .login-box {
    box-sizing: border-box !important;
    width: min(640px, calc(100vw - 24px)) !important;
    height: min(650px, calc(100dvh - 24px)) !important;
    max-height: calc(100dvh - 24px) !important;
    min-height: 0 !important;
    margin: 0 !important;
    padding: 34px 45px 24px !important;
    overflow: hidden !important;
    display: flex !important;
    flex-direction: column !important;
    border-radius: 28px !important;
}
#register-modal .login-header,
#register-modal #form-register,
#register-modal .register-text {
    flex: 0 0 auto !important;
}
#register-modal .register-text { margin-bottom: 0 !important; }
@media (max-width: 767px) {
    #register-modal {
        height: 100dvh !important;
        min-height: 100vh !important;
        padding: 10px !important;
    }
    #register-modal .login-box {
        width: min(100%, 430px) !important;
        height: calc(100dvh - 20px) !important;
        max-height: calc(100dvh - 20px) !important;
        padding: 28px 20px 18px !important;
        border-radius: 23px !important;
    }
}
@media (max-width: 420px) {
    #register-modal { padding: 8px !important; }
    #register-modal .login-box {
        width: 100% !important;
        height: calc(100dvh - 16px) !important;
        max-height: calc(100dvh - 16px) !important;
        padding: 25px 17px 16px !important;
        border-radius: 20px !important;
    }
}
/* Layar HP pendek: rapatkan elemen agar tidak perlu scroll. */
@media (max-height: 700px) and (max-width: 767px) {
    #register-modal .login-box {
        padding-top: 23px !important;
        padding-bottom: 13px !important;
    }
    #register-modal .register-header { margin-bottom: 12px !important; }
    #register-modal .register-header h2 {
        font-size: 24px !important;
        margin-bottom: 5px !important;
    }
    #register-modal .register-header p {
        font-size: 9.5px !important;
        line-height: 1.35 !important;
    }
    #register-modal .form-group { margin-bottom: 7px !important; }
    #register-modal .form-label {
        margin-bottom: 3px !important;
        font-size: 9.5px !important;
    }
    #register-modal .input-wrapper,
    #register-modal .login-input,
    #register-modal .password-toggle,
    #register-modal .agama-field,
    #register-modal select.agama-field-select {
        height: 37px !important;
        min-height: 37px !important;
    }
    #register-modal select.agama-field-select { line-height: 37px !important; }
    #register-modal .field-hint {
        margin-top: 2px !important;
        font-size: 7.5px !important;
    }
    #register-modal .login-submit {
        height: 38px !important;
        min-height: 38px !important;
        margin-top: 1px !important;
    }
    #register-modal .register-text {
        margin-top: 7px !important;
        font-size: 8px !important;
    }
}
</style>


<style>
/* =========================================================
   Konekta - MATERI TECH PANEL FINAL DESIGN
   Menyesuaikan referensi card futuristik yang diberikan.
========================================================= */

.materi-grid {
    margin-top: 52px !important;
    display: grid !important;
    grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
    gap: 28px !important;
}

.materi-card {
    position: relative !important;
    min-height: 345px !important;
    height: 345px !important;
    padding: 0 !important;
    display: block !important;
    overflow: hidden !important;
    border-radius: 0 !important;
    background:
        linear-gradient(145deg, rgba(7, 29, 58, .98), rgba(4, 20, 43, .98)) !important;
    border: 1px solid rgba(42, 155, 255, .78) !important;
    box-shadow:
        0 0 0 1px rgba(13, 64, 126, .45) inset,
        0 18px 42px rgba(0, 0, 0, .28),
        0 0 26px rgba(18, 112, 214, .10) !important;
    clip-path: polygon(
        18px 0,
        calc(100% - 18px) 0,
        100% 18px,
        100% calc(100% - 18px),
        calc(100% - 18px) 100%,
        18px 100%,
        0 calc(100% - 18px),
        0 18px
    ) !important;
    backdrop-filter: none !important;
    -webkit-backdrop-filter: none !important;
    transition:
        transform .32s ease,
        border-color .32s ease,
        box-shadow .32s ease,
        background .32s ease !important;
}

.materi-card::before {
    content: "" !important;
    position: absolute !important;
    inset: 0 !important;
    width: auto !important;
    height: auto !important;
    top: 0 !important;
    right: auto !important;
    border-radius: 0 !important;
    background:
        radial-gradient(circle at 16% 14%, rgba(52, 146, 255, .12), transparent 24%),
        radial-gradient(circle at 88% 88%, rgba(157, 45, 255, .10), transparent 28%) !important;
    filter: none !important;
    pointer-events: none !important;
    transform: none !important;
}

.materi-card::after {
    content: "" !important;
    position: absolute !important;
    inset: 8px !important;
    border: 1px solid rgba(41, 137, 230, .22) !important;
    clip-path: polygon(
        13px 0,
        calc(100% - 13px) 0,
        100% 13px,
        100% calc(100% - 13px),
        calc(100% - 13px) 100%,
        13px 100%,
        0 calc(100% - 13px),
        0 13px
    ) !important;
    pointer-events: none !important;
}

.materi-card:hover {
    transform: translateY(-7px) !important;
    border-color: rgba(75, 177, 255, .98) !important;
    box-shadow:
        0 24px 55px rgba(0, 0, 0, .36),
        0 0 34px rgba(37, 132, 255, .24),
        0 0 12px rgba(170, 55, 255, .14) !important;
}

.materi-card:active {
    transform: translateY(-2px) scale(.985) !important;
}

.materi-card-main {
    position: relative !important;
    z-index: 5 !important;
    height: 100% !important;
    padding: 34px 38px 30px !important;
    display: grid !important;
    grid-template-columns: 108px minmax(0, 1fr) !important;
    gap: 22px !important;
}

.materi-icon {
    position: relative !important;
    width: 108px !important;
    height: 108px !important;
    margin: 8px 0 0 !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    border-radius: 0 !important;
    background: transparent !important;
    box-shadow: none !important;
    color: #fff !important;
    flex: none !important;
    transition: transform .32s ease !important;
}

.materi-icon::before {
    content: "" !important;
    position: absolute !important;
    inset: 5px !important;
    background: linear-gradient(145deg, rgba(47, 64, 151, .96), rgba(25, 26, 81, .96)) !important;
    border: 3px solid #b24cff !important;
    clip-path: polygon(50% 0, 92% 24%, 92% 76%, 50% 100%, 8% 76%, 8% 24%) !important;
    box-shadow:
        0 0 0 2px rgba(42, 127, 255, .85),
        0 0 18px rgba(159, 65, 255, .55),
        0 0 30px rgba(42, 119, 255, .22) !important;
}

.materi-icon::after {
    content: "" !important;
    position: absolute !important;
    inset: 12px !important;
    border: 1px solid rgba(118, 185, 255, .42) !important;
    clip-path: polygon(50% 0, 92% 24%, 92% 76%, 50% 100%, 8% 76%, 8% 24%) !important;
}

.materi-icon-hex {
    position: relative !important;
    z-index: 3 !important;
    width: 70px !important;
    height: 70px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
}

.materi-icon svg {
    width: 48px !important;
    height: 48px !important;
    stroke-width: 2.15 !important;
    color: #fff !important;
    filter: drop-shadow(0 0 7px rgba(255,255,255,.18)) !important;
}

.materi-card:hover .materi-icon {
    transform: translateY(-4px) scale(1.04) !important;
    box-shadow: none !important;
}

.materi-card-content {
    position: relative !important;
    min-width: 0 !important;
    display: flex !important;
    flex-direction: column !important;
    align-items: flex-start !important;
}

.materi-number {
    margin: 0 0 7px !important;
    font-family: 'Space Grotesk', sans-serif !important;
    font-size: 42px !important;
    line-height: 1 !important;
    font-weight: 900 !important;
    letter-spacing: -1px !important;
    background: linear-gradient(135deg, #3d91ff 0%, #8b5cf6 58%, #d946ef 100%) !important;
    -webkit-background-clip: text !important;
    background-clip: text !important;
    color: transparent !important;
    text-shadow: 0 0 20px rgba(104, 89, 255, .16) !important;
}

.materi-card h3 {
    position: relative !important;
    margin: 0 0 12px !important;
    color: #fff !important;
    font-family: 'Space Grotesk', sans-serif !important;
    font-size: 25px !important;
    line-height: 1.2 !important;
    font-weight: 800 !important;
    letter-spacing: -.4px !important;
}

.materi-card p {
    position: relative !important;
    margin: 0 !important;
    color: #c0d0e6 !important;
    font-size: 16px !important;
    line-height: 1.62 !important;
    font-weight: 500 !important;
    flex: 1 !important;
    max-width: 100% !important;
}

.materi-card-button {
    position: relative !important;
    z-index: 8 !important;
    margin-top: 18px !important;
    padding: 0 9px 0 20px !important;
    min-width: 172px !important;
    height: 58px !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    gap: 14px !important;
    border: 1px solid rgba(255,255,255,.12) !important;
    border-radius: 13px !important;
    color: #fff !important;
    background: linear-gradient(135deg, #c72cff 0%, #7b4cf5 52%, #2f75ff 100%) !important;
    box-shadow:
        0 12px 24px rgba(92, 62, 229, .30),
        0 0 18px rgba(130, 54, 255, .13) !important;
    font-size: 17px !important;
    font-weight: 800 !important;
    text-decoration: none !important;
    overflow: hidden !important;
    transition: transform .28s ease, box-shadow .28s ease !important;
}

.materi-card-button::before {
    content: "" !important;
    position: absolute !important;
    top: 0 !important;
    left: -130% !important;
    width: 80% !important;
    height: 100% !important;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,.28), transparent) !important;
    transform: skewX(-22deg) !important;
    transition: left .6s ease !important;
}

.materi-button-text,
.materi-button-icon {
    position: relative !important;
    z-index: 2 !important;
}

.materi-button-icon {
    width: 38px !important;
    height: 38px !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    border-radius: 10px !important;
    background: rgba(255,255,255,.15) !important;
    border: 1px solid rgba(255,255,255,.22) !important;
    transition: transform .28s ease, background .28s ease !important;
}

.materi-button-icon svg {
    width: 21px !important;
    height: 21px !important;
    stroke-width: 2.6 !important;
}

.materi-card:hover .materi-card-button {
    transform: translateX(5px) !important;
    box-shadow:
        0 15px 32px rgba(91, 71, 240, .42),
        0 0 22px rgba(137, 55, 255, .20) !important;
}

.materi-card:hover .materi-card-button::before {
    left: 140% !important;
}

.materi-card:hover .materi-button-icon {
    transform: translate(2px, -2px) rotate(3deg) !important;
    background: rgba(255,255,255,.24) !important;
}

.materi-card-corner {
    position: absolute !important;
    z-index: 7 !important;
    pointer-events: none !important;
}

.corner-top-left {
    top: 8px !important;
    left: 8px !important;
    width: 52px !important;
    height: 30px !important;
    border-top: 2px solid #22a7ff !important;
    border-left: 2px solid #22a7ff !important;
    clip-path: polygon(0 0, 100% 0, 70% 100%, 0 100%) !important;
}

.corner-top-right {
    top: 8px !important;
    right: 8px !important;
    width: 52px !important;
    height: 30px !important;
    border-top: 2px solid #22a7ff !important;
    border-right: 2px solid #22a7ff !important;
    clip-path: polygon(0 0, 100% 0, 100% 100%, 30% 100%) !important;
}

.corner-bottom-left {
    bottom: 8px !important;
    left: 8px !important;
    width: 52px !important;
    height: 30px !important;
    border-bottom: 2px solid #22a7ff !important;
    border-left: 2px solid #22a7ff !important;
    clip-path: polygon(0 0, 30% 0, 100% 100%, 0 100%) !important;
}

.corner-bottom-right {
    bottom: 8px !important;
    right: 8px !important;
    width: 52px !important;
    height: 30px !important;
    border-bottom: 2px solid #22a7ff !important;
    border-right: 2px solid #22a7ff !important;
    clip-path: polygon(0 100%, 70% 0, 100% 0, 100% 100%) !important;
}

.materi-accent-line {
    position: absolute !important;
    z-index: 6 !important;
    right: 80px !important;
    bottom: 9px !important;
    width: 150px !important;
    height: 3px !important;
    background: linear-gradient(90deg, transparent, #d946ef, #7c3aed) !important;
    box-shadow: 0 0 10px rgba(217,70,239,.35) !important;
    transform: skewX(-32deg) !important;
}

.materi-dots {
    position: absolute !important;
    z-index: 7 !important;
    width: 58px !important;
    height: 28px !important;
    opacity: .75 !important;
    background-image: radial-gradient(circle, #277bd2 2.2px, transparent 2.7px) !important;
    background-size: 12px 10px !important;
    pointer-events: none !important;
}

.materi-dots-top {
    top: 20px !important;
    right: 28px !important;
}

.materi-dots-bottom {
    right: 18px !important;
    bottom: 44px !important;
    width: 9px !important;
    height: 54px !important;
    background-size: 9px 10px !important;
}

/* Heading agar lebih mirip referensi */
#materi .section-heading h2 {
    font-size: clamp(36px, 4.4vw, 58px) !important;
    line-height: 1.08 !important;
    letter-spacing: -1.7px !important;
}

#materi .section-heading p {
    font-size: 21px !important;
    color: #c8d5e8 !important;
}

/* =========================================================
   REGISTER - FINAL PREVIOUS REQUESTS
========================================================= */
#register-modal {
    box-sizing: border-box !important;
    width: 100% !important;
    height: 100dvh !important;
    min-height: 100vh !important;
    padding: 20px 14px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    overflow-x: hidden !important;
    overflow-y: auto !important;
}

#register-modal .login-box {
    box-sizing: border-box !important;
    width: min(640px, calc(100vw - 28px)) !important;
    height: auto !important;
    min-height: 0 !important;
    max-height: none !important;
    margin: 0 !important;
    padding: 42px 45px 34px !important;
    overflow: visible !important;
    display: flex !important;
    flex-direction: column !important;
    transform: none !important;
}

#register-modal .input-wrapper,
#register-modal .login-input,
#register-modal .password-toggle,
#register-modal .agama-field,
#register-modal select.agama-field-select {
    min-height: 58px !important;
    height: 58px !important;
}

#register-modal .login-input,
#register-modal select.agama-field-select {
    font-size: 16px !important;
}

#register-modal .login-input::placeholder {
    font-size: 15px !important;
}

#register-modal .form-label {
    font-size: 15px !important;
}

#register-modal .field-hint {
    font-size: 16px !important;
    line-height: 1.45 !important;
    font-weight: 500 !important;
    margin-top: 7px !important;
}

#register-modal .login-submit {
    height: 58px !important;
    min-height: 58px !important;
    font-size: 18px !important;
    font-weight: 800 !important;
}

#register-modal .register-text {
    font-size: 15px !important;
}

@media (max-width: 900px) {
    .materi-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
    }
}

@media (max-width: 680px) {
    .materi-grid {
        grid-template-columns: 1fr !important;
        gap: 20px !important;
    }

    .materi-card {
        height: auto !important;
        min-height: 320px !important;
    }

    .materi-card-main {
        grid-template-columns: 86px minmax(0, 1fr) !important;
        gap: 17px !important;
        padding: 28px 27px 26px !important;
    }

    .materi-icon {
        width: 86px !important;
        height: 86px !important;
    }

    .materi-icon svg {
        width: 39px !important;
        height: 39px !important;
    }

    .materi-number {
        font-size: 35px !important;
    }

    .materi-card h3 {
        font-size: 22px !important;
    }

    .materi-card p {
        font-size: 15px !important;
    }

    #materi .section-heading h2 {
        font-size: 34px !important;
    }

    #materi .section-heading p {
        font-size: 17px !important;
    }
}

@media (max-width: 767px) {
    #register-modal {
        padding: 14px 8px !important;
    }

    #register-modal .login-box {
        width: min(100%, 500px) !important;
        padding: 32px 24px 26px !important;
    }

    #register-modal .input-wrapper,
    #register-modal .login-input,
    #register-modal .password-toggle,
    #register-modal .agama-field,
    #register-modal select.agama-field-select {
        min-height: 56px !important;
        height: 56px !important;
    }

    #register-modal .field-hint {
        font-size: 14.5px !important;
    }

    #register-modal .login-submit {
        height: 56px !important;
        min-height: 56px !important;
    }
}

@media (max-width: 520px) {
    .materi-card-main {
        grid-template-columns: 1fr !important;
    }

    .materi-icon {
        margin-top: 0 !important;
    }

    .materi-card-content {
        min-height: 0 !important;
    }

    .materi-card-button {
        min-width: 160px !important;
        height: 52px !important;
    }
}

@media (max-width: 420px) {
    #register-modal .login-box {
        width: 100% !important;
        padding: 27px 18px 22px !important;
        border-radius: 22px !important;
    }

    #register-modal .field-hint {
        font-size: 13.5px !important;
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
    // Login: tombol Kembali hanya muncul bila ada halaman sebelumnya di situs ini
    $kembaliHref = route('guru.home');
    $kembaliSembunyi = true;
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
        // Hanya tampil kalau asalnya dari halaman publik (beranda/masuk/daftar).
        // Dari halaman setelah login (mis. dashboard guru/siswa sesudah logout) tidak boleh muncul,
        // karena "Kembali" malah membawa ke halaman yang sudah tidak bisa diakses.
        var asalPublik = false;
        if (asalSama) {
            try {
                var jalur = new URL(document.referrer).pathname.replace(/\/+$/, '') || '/';
                asalPublik = ['/', '/guru', '/guru/masuk', '/guru/daftar', '/siswa/masuk', '/siswa/daftar', '/login', '/register'].indexOf(jalur) !== -1;
            } catch (e) {}
        }
        if (asalSama && asalPublik && history.length > 1) {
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


        </div>


        <!-- AUTH (pojok kanan): MASUK + DAFTAR -->

        <div class="nav-auth">

            <a
                href="{{ route($loginRouteName) }}"
                class="nav-link nav-login-link"
                onclick="return goToLoginCard(event);"
            >
                Masuk
            </a>

            <a
                href="#"
                class="nav-register-btn"
                onclick="openRegisterModal(); return false;"
            >
                Daftar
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

        <a
            href="#"
            class="mobile-register-btn"
            onclick="openRegisterModal(); return false;"
        >
            Daftar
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

                Materi yang Akan Kamu

                <span class="gradient-text">
                    Pelajari
                </span>

            </h2>

            <p>

                Kuasai dasar-dasar TKJ dengan materi lengkap dan mudah dipahami.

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

                <div
                    class="materi-card reveal"
                    style="transition-delay: {{ $i * 80 }}ms;"
                    aria-label="{{ $materi['judul'] }}"
                >

                    <span class="materi-card-corner corner-top-left"></span>
                    <span class="materi-card-corner corner-top-right"></span>
                    <span class="materi-card-corner corner-bottom-left"></span>
                    <span class="materi-card-corner corner-bottom-right"></span>

                    <span class="materi-dots materi-dots-top"></span>
                    <span class="materi-dots materi-dots-bottom"></span>

                    <span class="materi-accent-line"></span>

                    <div class="materi-card-main">

                        <div class="materi-icon">
                            <span class="materi-icon-hex">
                                <i data-lucide="{{ $materi['icon'] }}"></i>
                            </span>
                        </div>

                        <div class="materi-card-content">

                            <div class="materi-number">
                                {{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}
                            </div>

                            <h3>
                                {{ $materi['judul'] }}
                            </h3>

                            <p>
                                {{ $materi['desc'] }}
                            </p>


                        </div>

                    </div>

                </div>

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
                    3 Langkah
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

        <div class="login-header register-header">

            <h2 id="register-title">
                Buat Akun
            </h2>

            <p>
                Daftar sekarang dan mulai perjalanan belajarmu di
                <strong>Konekta</strong>.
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

            <input type="hidden" name="_form" value="register">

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



            <!-- AREA SISWA -->

            <div
                id="area-siswa"
                class="form-group @if($role === 'guru') hidden @endif"
            >

                <label
                    for="kode_kelas"
                    class="form-label"
                >
                    Kode Kelas
                </label>

                <div class="input-wrapper">

                    <input
                        type="text"
                        name="kode_kelas"
                        id="kode_kelas"
                        value="{{ old('kode_kelas') }}"
                        placeholder="Contoh: TKJ10A"
                        class="login-input"
                        style="padding-left:18px;"
                    >

                </div>

                <p class="field-hint">
                    Minta kode ini ke guru kalau sudah punya kelas.
                </p>

            </div>



            <!-- AREA GURU -->

            <div
                id="area-guru"
                class="@if($role === 'guru') @else hidden @endif"
            >

                <div class="form-group">

                    <label
                        for="nama_kelas"
                        class="form-label"
                    >
                        Nama Kelas Baru (opsional)
                    </label>

                    <div class="input-wrapper">

                        <input
                            type="text"
                            name="nama_kelas"
                            id="nama_kelas"
                            value="{{ old('nama_kelas') }}"
                            placeholder="Contoh: TKJ 10-1"
                            class="login-input"
                            style="padding-left:18px;"
                        >

                    </div>

                </div>

                <div class="form-group">

                    <label
                        for="kode_kelas_baru"
                        class="form-label"
                    >
                        Kode Kelas Baru (opsional)
                    </label>

                    <div class="input-wrapper">

                        <input
                            type="text"
                            name="kode_kelas_baru"
                            id="kode_kelas_baru"
                            value="{{ old('kode_kelas_baru') }}"
                            placeholder="Contoh: TKJ10A"
                            class="login-input"
                            style="padding-left:18px;"
                        >

                    </div>

                    <p class="field-hint">
                        Kode ini nanti dikasih ke siswa supaya bisa gabung kelasmu.
                    </p>

                </div>

            </div>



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

            <h2 id="login-title">
                Selamat Datang Kembali!
            </h2>

            <p>
                Masuk ke akunmu dan lanjutkan pembelajaran di
                <strong>Konekta</strong>.
            </p>

        </div>



        <!-- SUCCESS (mis. setelah daftar berhasil) -->

        @if (session('success'))

            <div class="alert alert-success">
                {{ session('success') }}
            </div>

        @endif


        <!-- ERROR (mis. email/password salah) -->

        @if ($errors->any() && old('_form') !== 'register')

            <div class="alert alert-error">

                <ul style="margin:0; padding-left:18px;">

                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach

                </ul>

            </div>

        @endif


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
                        value="{{ old('email') }}"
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
<script src="https://unpkg.com/lucide@1.89.0/dist/umd/lucide.min.js"></script>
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

        // Jeda sebelum masuk ke dashboard (milidetik)
        const JEDA_MASUK_DASHBOARD = 0;

        let sedangMemproses = false;

        loginForm.addEventListener(
            'submit',
            function (event) {

                // Cegah kirim ganda (klik berulang / tekan Enter)
                event.preventDefault();

                if (sedangMemproses) {
                    return;
                }

                sedangMemproses = true;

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

                // Setelah jeda, kirim form.
                // Server memverifikasi akun lalu mengarahkan
                // ke dashboard sesuai role (siswa / guru).
                // form.submit() tidak memicu event submit lagi.
                setTimeout(
                    function () {
                        loginForm.submit();
                    },
                    JEDA_MASUK_DASHBOARD
                );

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




<style>
/* =========================================================
   MATERI CARD V10
   Card dibuat lebih lebar/persegi panjang dan seluruh
   tombol, termasuk card nomor 04, dibuat selalu terlihat.
========================================================= */

#materi .section-container {
    width: 96% !important;
    max-width: 1320px !important;
}

/* 3 kolom tetap, dengan jarak lebih rapat agar card lebih lebar */
#materi .materi-grid {
    grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
    gap: 20px !important;
    align-items: stretch !important;
}

/* Card lebih pendek sehingga proporsinya menjadi persegi panjang */
#materi .materi-card {
    width: 100% !important;
    height: 292px !important;
    min-height: 292px !important;
    overflow: hidden !important;
}

/* Ruang dalam dibuat lebih efisien */
#materi .materi-card-main {
    height: 100% !important;
    box-sizing: border-box !important;
    padding: 26px 28px 22px !important;
    grid-template-columns: 82px minmax(0, 1fr) !important;
    gap: 18px !important;
}

/* Hexagon lebih kecil agar teks punya ruang lebih luas */
#materi .materi-icon {
    width: 82px !important;
    height: 82px !important;
    margin-top: 2px !important;
}

#materi .materi-icon::before {
    inset: 4px !important;
    border-width: 2px !important;
}

#materi .materi-icon::after {
    inset: 10px !important;
}

#materi .materi-icon-hex {
    width: 58px !important;
    height: 58px !important;
}

#materi .materi-icon svg {
    width: 38px !important;
    height: 38px !important;
}

/* Nomor */
#materi .materi-number {
    font-size: 34px !important;
    margin-bottom: 5px !important;
}

/* Judul */
#materi .materi-card h3 {
    font-size: 20px !important;
    line-height: 1.18 !important;
    margin-bottom: 8px !important;
}

/* Deskripsi */
#materi .materi-card p {
    font-size: 13px !important;
    line-height: 1.45 !important;
    overflow: hidden !important;
}

/* Tombol dibuat lebih pendek supaya tidak keluar card */
#materi .materi-card-button {
    min-width: 142px !important;
    width: 142px !important;
    height: 46px !important;
    min-height: 46px !important;
    margin-top: 10px !important;
    padding: 0 7px 0 16px !important;
    gap: 8px !important;
    border-radius: 11px !important;
    font-size: 14px !important;
    flex-shrink: 0 !important;
}

#materi .materi-button-icon {
    width: 30px !important;
    height: 30px !important;
    border-radius: 8px !important;
}

#materi .materi-button-icon svg {
    width: 17px !important;
    height: 17px !important;
}

/* Nomor 04 tidak boleh kehilangan tombol */
#materi .materi-card:nth-child(4) .materi-card-button {
    position: relative !important;
    z-index: 20 !important;
    margin-top: 8px !important;
}

/* Pastikan isi card tidak menembus area bawah */
#materi .materi-card-content {
    min-height: 0 !important;
    height: 100% !important;
    overflow: hidden !important;
}

/* Ornamen tetap berada di belakang tombol */
#materi .materi-dots-bottom,
#materi .materi-accent-line {
    z-index: 4 !important;
}

/* =========================================================
   TABLET
========================================================= */

@media (max-width: 1100px) {
    #materi .section-container {
        width: 94% !important;
    }

    #materi .materi-grid {
        gap: 18px !important;
    }

    #materi .materi-card {
        height: 300px !important;
        min-height: 300px !important;
    }

    #materi .materi-card-main {
        padding: 24px 22px 20px !important;
        grid-template-columns: 72px minmax(0, 1fr) !important;
        gap: 14px !important;
    }

    #materi .materi-icon {
        width: 72px !important;
        height: 72px !important;
    }

    #materi .materi-number {
        font-size: 31px !important;
    }

    #materi .materi-card h3 {
        font-size: 18px !important;
    }

    #materi .materi-card p {
        font-size: 12.5px !important;
    }
}

/* =========================================================
   MOBILE
========================================================= */

@media (max-width: 680px) {
    #materi .section-container {
        width: 92% !important;
    }

    #materi .materi-grid {
        grid-template-columns: 1fr !important;
        gap: 18px !important;
    }

    #materi .materi-card {
        height: auto !important;
        min-height: 290px !important;
    }

    #materi .materi-card-main {
        height: auto !important;
        grid-template-columns: 76px minmax(0, 1fr) !important;
        padding: 24px 22px 22px !important;
    }

    #materi .materi-icon {
        width: 76px !important;
        height: 76px !important;
    }

    #materi .materi-card p {
        font-size: 13px !important;
    }

    #materi .materi-card-button {
        height: 46px !important;
        min-height: 46px !important;
    }
}

@media (max-width: 480px) {
    #materi .materi-card-main {
        grid-template-columns: 1fr !important;
    }

    #materi .materi-icon {
        margin-bottom: 2px !important;
    }

    #materi .materi-card {
        min-height: 340px !important;
    }
}
</style>


<style>
/* =========================================================
   MATERI CARD V11
   - Jarak antar card diperbesar
   - Font card diperbesar
   - Card tetap lebar/persegi panjang
   - Tombol selalu berada di bagian bawah card
========================================================= */

#materi .section-container {
    width: 96% !important;
    max-width: 1400px !important;
}

/* Jarak horizontal & vertikal antar card */
#materi .materi-grid {
    grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
    column-gap: 30px !important;
    row-gap: 30px !important;
    align-items: stretch !important;
}

/* Card dibuat sedikit lebih tinggi untuk menampung font yang lebih besar */
#materi .materi-card {
    width: 100% !important;
    height: 315px !important;
    min-height: 315px !important;
}

/* Area isi card */
#materi .materi-card-main {
    height: 100% !important;
    box-sizing: border-box !important;
    padding: 28px 30px 24px !important;
    grid-template-columns: 88px minmax(0, 1fr) !important;
    gap: 20px !important;
}

/* Icon */
#materi .materi-icon {
    width: 88px !important;
    height: 88px !important;
    margin-top: 2px !important;
}

#materi .materi-icon-hex {
    width: 62px !important;
    height: 62px !important;
}

#materi .materi-icon svg {
    width: 40px !important;
    height: 40px !important;
}

/* Nomor 01 - 06 */
#materi .materi-number {
    font-size: 38px !important;
    line-height: 1 !important;
    margin-bottom: 7px !important;
    font-weight: 900 !important;
}

/* Judul materi */
#materi .materi-card h3 {
    font-size: 22px !important;
    line-height: 1.2 !important;
    margin: 0 0 10px !important;
    font-weight: 800 !important;
}

/* Deskripsi materi */
#materi .materi-card p {
    font-size: 14.5px !important;
    line-height: 1.5 !important;
    font-weight: 500 !important;
}

/* Konten dibuat flex supaya tombol tetap di bawah */
#materi .materi-card-content {
    height: 100% !important;
    min-height: 0 !important;
    display: flex !important;
    flex-direction: column !important;
    overflow: hidden !important;
}

/* Tombol */
#materi .materi-card-button {
    width: 148px !important;
    min-width: 148px !important;
    height: 48px !important;
    min-height: 48px !important;

    margin-top: auto !important;

    padding: 0 8px 0 17px !important;
    gap: 9px !important;

    border-radius: 12px !important;

    font-size: 15px !important;
    font-weight: 800 !important;

    flex-shrink: 0 !important;
}

/* Icon tombol */
#materi .materi-button-icon {
    width: 31px !important;
    height: 31px !important;
    border-radius: 8px !important;
}

#materi .materi-button-icon svg {
    width: 18px !important;
    height: 18px !important;
}

/* Pastikan tombol card 04 tidak terpotong */
#materi .materi-card:nth-child(4) .materi-card-button {
    position: relative !important;
    z-index: 30 !important;
}

/* =========================================================
   TABLET
========================================================= */

@media (max-width: 1100px) {
    #materi .section-container {
        width: 94% !important;
    }

    #materi .materi-grid {
        column-gap: 24px !important;
        row-gap: 26px !important;
    }

    #materi .materi-card {
        height: 320px !important;
        min-height: 320px !important;
    }

    #materi .materi-card-main {
        padding: 25px 23px 22px !important;
        grid-template-columns: 76px minmax(0, 1fr) !important;
        gap: 16px !important;
    }

    #materi .materi-icon {
        width: 76px !important;
        height: 76px !important;
    }

    #materi .materi-icon-hex {
        width: 56px !important;
        height: 56px !important;
    }

    #materi .materi-icon svg {
        width: 36px !important;
        height: 36px !important;
    }

    #materi .materi-number {
        font-size: 34px !important;
    }

    #materi .materi-card h3 {
        font-size: 19px !important;
    }

    #materi .materi-card p {
        font-size: 13.5px !important;
    }
}

/* =========================================================
   TABLET KECIL
========================================================= */

@media (max-width: 900px) {
    #materi .materi-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        column-gap: 24px !important;
        row-gap: 26px !important;
    }
}

/* =========================================================
   MOBILE
========================================================= */

@media (max-width: 680px) {
    #materi .section-container {
        width: 92% !important;
    }

    #materi .materi-grid {
        grid-template-columns: 1fr !important;
        gap: 22px !important;
    }

    #materi .materi-card {
        height: auto !important;
        min-height: 330px !important;
    }

    #materi .materi-card-main {
        height: auto !important;
        grid-template-columns: 82px minmax(0, 1fr) !important;
        padding: 26px 23px 24px !important;
        gap: 17px !important;
    }

    #materi .materi-icon {
        width: 82px !important;
        height: 82px !important;
    }

    #materi .materi-number {
        font-size: 35px !important;
    }

    #materi .materi-card h3 {
        font-size: 20px !important;
    }

    #materi .materi-card p {
        font-size: 14px !important;
        line-height: 1.5 !important;
    }

    #materi .materi-card-button {
        width: 148px !important;
        min-width: 148px !important;
        height: 48px !important;
        min-height: 48px !important;
    }
}

/* =========================================================
   HP KECIL
========================================================= */

@media (max-width: 520px) {
    #materi .materi-card-main {
        grid-template-columns: 1fr !important;
    }

    #materi .materi-card {
        min-height: 390px !important;
    }

    #materi .materi-icon {
        margin-bottom: 2px !important;
    }

    #materi .materi-number {
        font-size: 34px !important;
    }

    #materi .materi-card h3 {
        font-size: 20px !important;
    }

    #materi .materi-card p {
        font-size: 14px !important;
    }
}
</style>


<style>
/* =========================================================
   MATERI CARD V12
   - Deskripsi di bawah judul diperbesar
   - Tombol Pelajari selalu berada di tengah card
   - Tombol memakai warna solid, tanpa gradasi
   - Tetap responsive di berbagai ukuran perangkat
========================================================= */

/* =========================================================
   DESKRIPSI MATERI
========================================================= */

#materi .materi-card p {
    font-size: 17px !important;
    line-height: 1.55 !important;
    font-weight: 500 !important;
    letter-spacing: 0.05px !important;
}


/* =========================================================
   TOMBOL PELAJARI
========================================================= */

#materi .materi-card-button {
    /* Center horizontal di dalam area konten */
    align-self: center !important;

    /* Jangan menggunakan auto margin horizontal */
    margin-left: auto !important;
    margin-right: auto !important;

    /* Warna SOLID — tidak ada gradient */
    background: #6548e8 !important;
    background-image: none !important;

    border: 1px solid rgba(255, 255, 255, 0.18) !important;

    color: #ffffff !important;

    box-shadow:
        0 8px 20px rgba(101, 72, 232, 0.28) !important;

    transition:
        transform 0.25s ease,
        background-color 0.25s ease,
        box-shadow 0.25s ease !important;
}


/* Hilangkan efek gradient/shine dari tombol */
#materi .materi-card-button::before {
    display: none !important;
}


/* Hover */
#materi .materi-card-button:hover {
    background: #7558f0 !important;
    background-image: none !important;

    transform: translateY(-3px) !important;

    box-shadow:
        0 12px 26px rgba(101, 72, 232, 0.40) !important;
}


/* Saat ditekan */
#materi .materi-card-button:active {
    background: #5639d5 !important;
    transform: translateY(-1px) scale(0.98) !important;
}


/* Kotak icon tetap solid/transparan tanpa gradient */
#materi .materi-button-icon {
    background: rgba(255, 255, 255, 0.14) !important;
    background-image: none !important;

    border: 1px solid rgba(255, 255, 255, 0.22) !important;
}


/* =========================================================
   TABLET
========================================================= */

@media (max-width: 1100px) {
    #materi .materi-card p {
        font-size: 15.5px !important;
        line-height: 1.5 !important;
    }

    #materi .materi-card-button {
        align-self: center !important;
    }
}


/* =========================================================
   HP
========================================================= */

@media (max-width: 680px) {
    #materi .materi-card p {
        font-size: 15px !important;
        line-height: 1.5 !important;
    }

    #materi .materi-card-button {
        align-self: center !important;
        margin-left: auto !important;
        margin-right: auto !important;
    }
}


/* =========================================================
   HP KECIL
========================================================= */

@media (max-width: 520px) {
    #materi .materi-card p {
        font-size: 14.5px !important;
        line-height: 1.5 !important;
    }
}
</style>


<style>
/* =========================================================
   MATERI CARD V14 — FINAL RESPONSIVE FIX
   Struktur isi card dikunci relatif terhadap CARD, bukan
   terhadap area konten. Ini memperbaiki tombol yang naik
   ke tengah teks dan posisi nomor/judul yang berubah di HP.
========================================================= */

/* ---------- GRID ---------- */

#materi .section-container {
    width: min(96%, 1400px) !important;
    max-width: 1400px !important;
    margin-left: auto !important;
    margin-right: auto !important;
}

#materi .materi-grid {
    display: grid !important;
    grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
    column-gap: 30px !important;
    row-gap: 30px !important;
    align-items: stretch !important;
}

/* ---------- CARD ---------- */

#materi .materi-card {
    position: relative !important;
    width: 100% !important;
    height: 315px !important;
    min-height: 315px !important;
    box-sizing: border-box !important;
    overflow: hidden !important;
}

/*
 * PENTING:
 * .materi-card-content TIDAK dibuat position:absolute.
 * Dengan position:static, semua elemen absolute di bawahnya
 * akan mencari .materi-card sebagai containing block.
 */
#materi .materi-card-main {
    position: static !important;
    width: 100% !important;
    height: 100% !important;
    padding: 0 !important;
    display: block !important;
    box-sizing: border-box !important;
}

#materi .materi-card-content {
    position: static !important;
    width: 100% !important;
    height: 100% !important;
    min-height: 0 !important;
    display: block !important;
    overflow: visible !important;
}

/* ---------- ICON ---------- */

#materi .materi-icon {
    position: absolute !important;
    left: 28px !important;
    top: 28px !important;

    width: 78px !important;
    height: 78px !important;

    margin: 0 !important;
    z-index: 5 !important;
}

#materi .materi-icon-hex {
    width: 58px !important;
    height: 58px !important;
}

#materi .materi-icon svg {
    width: 38px !important;
    height: 38px !important;
}

/* ---------- NOMOR ---------- */

#materi .materi-number {
    position: absolute !important;
    left: 124px !important;
    top: 25px !important;

    margin: 0 !important;

    font-size: 36px !important;
    line-height: 1 !important;
    font-weight: 900 !important;

    z-index: 6 !important;
}

/* ---------- JUDUL ---------- */

#materi .materi-card h3 {
    position: absolute !important;
    left: 124px !important;
    right: 24px !important;
    top: 66px !important;

    margin: 0 !important;

    font-size: 20px !important;
    line-height: 1.2 !important;
    font-weight: 800 !important;

    z-index: 6 !important;
}

/* ---------- DESKRIPSI ---------- */

#materi .materi-card p {
    position: absolute !important;
    left: 124px !important;
    right: 24px !important;
    top: 101px !important;

    margin: 0 !important;

    font-size: 16px !important;
    line-height: 1.5 !important;
    font-weight: 500 !important;

    z-index: 6 !important;
}

/* ---------- TOMBOL ---------- */

#materi .materi-card-button {
    position: absolute !important;

    left: 50% !important;
    right: auto !important;
    top: auto !important;
    bottom: 22px !important;

    width: 148px !important;
    min-width: 148px !important;
    height: 48px !important;
    min-height: 48px !important;

    margin: 0 !important;
    padding: 0 8px 0 17px !important;

    transform: translateX(-50%) !important;

    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 9px !important;

    box-sizing: border-box !important;

    z-index: 50 !important;
}

/* Hover tetap center */
#materi .materi-card-button:hover {
    transform: translateX(-50%) translateY(-3px) !important;
}

/* Active tetap center */
#materi .materi-card-button:active {
    transform: translateX(-50%) translateY(-1px) scale(.98) !important;
}

/* ---------- ORNAMEN TIDAK BOLEH MENUTUP TOMBOL ---------- */

#materi .materi-dots,
#materi .materi-accent-line,
#materi .materi-card-corner {
    pointer-events: none !important;
}

#materi .materi-dots-bottom,
#materi .materi-accent-line {
    z-index: 3 !important;
}

/* =========================================================
   TABLET
========================================================= */

@media (max-width: 1100px) {

    #materi .materi-grid {
        column-gap: 24px !important;
        row-gap: 26px !important;
    }

    #materi .materi-card {
        height: 310px !important;
        min-height: 310px !important;
    }

    #materi .materi-icon {
        left: 23px !important;
        top: 25px !important;
        width: 70px !important;
        height: 70px !important;
    }

    #materi .materi-icon-hex {
        width: 54px !important;
        height: 54px !important;
    }

    #materi .materi-icon svg {
        width: 34px !important;
        height: 34px !important;
    }

    #materi .materi-number {
        left: 105px !important;
        top: 24px !important;
        font-size: 33px !important;
    }

    #materi .materi-card h3 {
        left: 105px !important;
        right: 20px !important;
        top: 61px !important;
        font-size: 18px !important;
    }

    #materi .materi-card p {
        left: 105px !important;
        right: 20px !important;
        top: 94px !important;
        font-size: 14.5px !important;
        line-height: 1.45 !important;
    }
}

/* =========================================================
   TABLET KECIL — 2 KOLOM
   Struktur isi setiap card TETAP SAMA.
========================================================= */

@media (max-width: 900px) {

    #materi .materi-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        column-gap: 24px !important;
        row-gap: 26px !important;
    }
}

/* =========================================================
   HP — 1 KOLOM
   Tidak mengubah posisi internal menjadi vertikal.
========================================================= */

@media (max-width: 680px) {

    #materi .section-container {
        width: 92% !important;
    }

    #materi .materi-grid {
        grid-template-columns: 1fr !important;
        column-gap: 0 !important;
        row-gap: 22px !important;
    }

    #materi .materi-card {
        height: 315px !important;
        min-height: 315px !important;
    }

    #materi .materi-icon {
        left: 24px !important;
        top: 25px !important;
        width: 72px !important;
        height: 72px !important;
    }

    #materi .materi-icon-hex {
        width: 55px !important;
        height: 55px !important;
    }

    #materi .materi-icon svg {
        width: 35px !important;
        height: 35px !important;
    }

    #materi .materi-number {
        left: 108px !important;
        top: 24px !important;
        font-size: 34px !important;
    }

    #materi .materi-card h3 {
        left: 108px !important;
        right: 22px !important;
        top: 63px !important;
        font-size: 19px !important;
        line-height: 1.2 !important;
    }

    #materi .materi-card p {
        left: 108px !important;
        right: 22px !important;
        top: 97px !important;
        font-size: 15px !important;
        line-height: 1.48 !important;
    }

    #materi .materi-card-button {
        left: 50% !important;
        bottom: 21px !important;
        width: 148px !important;
        min-width: 148px !important;
        height: 48px !important;
        min-height: 48px !important;
    }
}

/* =========================================================
   HP KECIL
   Tetap mempertahankan susunan horizontal icon + teks.
========================================================= */

@media (max-width: 420px) {

    #materi .materi-card {
        height: 320px !important;
        min-height: 320px !important;
    }

    #materi .materi-icon {
        left: 18px !important;
        top: 24px !important;
        width: 66px !important;
        height: 66px !important;
    }

    #materi .materi-icon-hex {
        width: 51px !important;
        height: 51px !important;
    }

    #materi .materi-icon svg {
        width: 32px !important;
        height: 32px !important;
    }

    #materi .materi-number {
        left: 96px !important;
        top: 23px !important;
        font-size: 31px !important;
    }

    #materi .materi-card h3 {
        left: 96px !important;
        right: 18px !important;
        top: 58px !important;
        font-size: 17px !important;
    }

    #materi .materi-card p {
        left: 96px !important;
        right: 18px !important;
        top: 90px !important;
        font-size: 14px !important;
        line-height: 1.45 !important;
    }

    #materi .materi-card-button {
        width: 140px !important;
        min-width: 140px !important;
        height: 46px !important;
        min-height: 46px !important;
        bottom: 19px !important;
    }
}
</style>


<style>
/* =========================================================
   MATERI CARD V15
   PERBAIKAN POSISI TOMBOL
   - Semua tombol naik sedikit dari bagian bawah card
   - Card 04 dipaksa mengikuti posisi tombol yang sama
   - Mengalahkan rule lama khusus nth-child(4)
========================================================= */

/* Semua tombol */
#materi .materi-card .materi-card-button {
    position: absolute !important;

    left: 50% !important;
    right: auto !important;
    top: auto !important;

    /* Naik sedikit dari bawah card */
    bottom: 38px !important;

    margin: 0 !important;

    width: 148px !important;
    min-width: 148px !important;
    height: 48px !important;
    min-height: 48px !important;

    transform: translateX(-50%) !important;

    z-index: 100 !important;

    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
}

/* =========================================================
   CARD NOMOR 04
   Rule lama nth-child(4) yang membuat tombol bergeser
   ditimpa secara khusus di sini.
========================================================= */

#materi .materi-card:nth-child(4) .materi-card-button {
    position: absolute !important;

    left: 50% !important;
    right: auto !important;
    top: auto !important;
    bottom: 38px !important;

    margin: 0 !important;

    transform: translateX(-50%) !important;

    z-index: 100 !important;
}

/* Hover semua tombol tetap berada di tengah */
#materi .materi-card .materi-card-button:hover,
#materi .materi-card:nth-child(4) .materi-card-button:hover {
    transform: translateX(-50%) translateY(-3px) !important;
}

/* Active */
#materi .materi-card .materi-card-button:active,
#materi .materi-card:nth-child(4) .materi-card-button:active {
    transform: translateX(-50%) translateY(-1px) scale(.98) !important;
}


/* =========================================================
   TABLET
========================================================= */

@media (max-width: 1100px) {
    #materi .materi-card .materi-card-button,
    #materi .materi-card:nth-child(4) .materi-card-button {
        bottom: 36px !important;
    }
}


/* =========================================================
   HP
========================================================= */

@media (max-width: 680px) {
    #materi .materi-card .materi-card-button,
    #materi .materi-card:nth-child(4) .materi-card-button {
        left: 50% !important;
        bottom: 36px !important;

        width: 148px !important;
        min-width: 148px !important;

        transform: translateX(-50%) !important;
    }

    #materi .materi-card .materi-card-button:hover,
    #materi .materi-card:nth-child(4) .materi-card-button:hover {
        transform: translateX(-50%) translateY(-3px) !important;
    }
}


/* =========================================================
   HP KECIL
========================================================= */

@media (max-width: 420px) {
    #materi .materi-card .materi-card-button,
    #materi .materi-card:nth-child(4) .materi-card-button {
        bottom: 34px !important;

        width: 140px !important;
        min-width: 140px !important;

        height: 46px !important;
        min-height: 46px !important;
    }
}
</style>


<style>
/* =========================================================
   FEATURE CARD V16
   Dibuat mengikuti gaya card MATERI:
   - Dark navy
   - Sudut/corner teknologi
   - Border biru tipis
   - Accent magenta di bawah
   - Dots decoration
   - Icon berbentuk hexagon
   - Tanpa tombol Pelajari
========================================================= */

#fitur .feature-grid {
    display: grid !important;
    grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
    gap: 30px !important;
    align-items: stretch !important;
}

/* CARD */
#fitur .feature-card {
    position: relative !important;

    min-height: 285px !important;
    height: 285px !important;

    padding: 30px 30px 28px !important;
    box-sizing: border-box !important;

    border-radius: 0 !important;

    background:
        linear-gradient(
            145deg,
            rgba(7, 29, 57, 0.98),
            rgba(5, 24, 48, 0.98)
        ) !important;

    border: 1px solid rgba(24, 151, 255, 0.55) !important;

    box-shadow:
        0 14px 35px rgba(0,0,0,0.22),
        inset 0 0 35px rgba(20,100,180,0.04) !important;

    overflow: hidden !important;

    transition:
        transform 0.3s ease,
        border-color 0.3s ease,
        box-shadow 0.3s ease !important;
}

/* Sudut teknologi */
#fitur .feature-card::before {
    content: "" !important;

    position: absolute !important;
    inset: 0 !important;

    pointer-events: none !important;

    background:
        linear-gradient(#1597ed,#1597ed) left 0 top 12px / 58px 1px no-repeat,
        linear-gradient(#1597ed,#1597ed) left 12px top 0 / 1px 58px no-repeat,
        linear-gradient(#1597ed,#1597ed) right 0 top 12px / 58px 1px no-repeat,
        linear-gradient(#1597ed,#1597ed) right 12px top 0 / 1px 58px no-repeat,
        linear-gradient(#1597ed,#1597ed) left 0 bottom 12px / 58px 1px no-repeat,
        linear-gradient(#1597ed,#1597ed) left 12px bottom 0 / 1px 58px no-repeat,
        linear-gradient(#1597ed,#1597ed) right 0 bottom 12px / 58px 1px no-repeat,
        linear-gradient(#1597ed,#1597ed) right 12px bottom 0 / 1px 58px no-repeat !important;

    opacity: .9 !important;
}

/* Garis magenta bawah */
#fitur .feature-card::after {
    content: "" !important;

    position: absolute !important;

    left: 28% !important;
    right: 12% !important;
    bottom: 8px !important;

    height: 2px !important;

    background: #d946ef !important;

    box-shadow:
        0 0 8px rgba(217,70,239,.65) !important;

    pointer-events: none !important;
}

/* Hover */
#fitur .feature-card:hover {
    transform: translateY(-7px) !important;

    border-color: rgba(30,160,255,.9) !important;

    box-shadow:
        0 22px 48px rgba(0,0,0,.30),
        0 0 22px rgba(37,99,235,.14) !important;
}

/* =========================================================
   DOT DECORATION
========================================================= */

#fitur .feature-card .feature-icon::after {
    content: "" !important;

    position: absolute !important;

    width: 44px !important;
    height: 32px !important;

    top: 17px !important;
    right: 20px !important;

    background-image: radial-gradient(
        circle,
        rgba(24,151,237,.75) 2px,
        transparent 2.5px
    ) !important;

    background-size: 11px 11px !important;

    opacity: .7 !important;

    pointer-events: none !important;
}

/* =========================================================
   ICON HEXAGON
========================================================= */

#fitur .feature-icon {
    position: relative !important;

    width: 72px !important;
    height: 72px !important;

    margin: 0 0 22px !important;

    display: flex !important;
    align-items: center !important;
    justify-content: center !important;

    border-radius: 0 !important;

    color: #fff !important;

    background:
        linear-gradient(
            145deg,
            #243b91,
            #171e61
        ) !important;

    clip-path: polygon(
        25% 4%,
        75% 4%,
        100% 25%,
        100% 75%,
        75% 96%,
        25% 96%,
        0 75%,
        0 25%
    ) !important;

    box-shadow: none !important;

    z-index: 2 !important;

    transition:
        transform .3s ease,
        filter .3s ease !important;
}

/* Glow/border semu pada icon */
#fitur .feature-icon::before {
    content: "" !important;

    position: absolute !important;
    inset: 4px !important;

    clip-path: inherit !important;

    border: 1px solid rgba(92,120,255,.7) !important;

    pointer-events: none !important;
}

#fitur .feature-card:hover .feature-icon {
    transform: translateY(-3px) scale(1.05) !important;

    filter:
        drop-shadow(0 8px 14px rgba(74,84,230,.35)) !important;
}

#fitur .feature-icon svg {
    width: 34px !important;
    height: 34px !important;

    stroke-width: 1.9 !important;

    z-index: 3 !important;
}

/* =========================================================
   TEKS
========================================================= */

#fitur .feature-card h3 {
    position: relative !important;

    margin: 0 0 10px !important;

    color: #ffffff !important;

    font-size: 21px !important;
    line-height: 1.25 !important;

    font-weight: 800 !important;

    z-index: 4 !important;
}

#fitur .feature-card p {
    position: relative !important;

    margin: 0 !important;

    color: #afc3dd !important;

    font-size: 15px !important;
    line-height: 1.6 !important;
    font-weight: 500 !important;

    z-index: 4 !important;
}

/* =========================================================
   TABLET
========================================================= */

@media (max-width: 1100px) {

    #fitur .feature-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        gap: 24px !important;
    }

    #fitur .feature-card {
        min-height: 285px !important;
        height: 285px !important;

        padding: 28px !important;
    }

    #fitur .feature-icon {
        width: 68px !important;
        height: 68px !important;

        margin-bottom: 20px !important;
    }

    #fitur .feature-card h3 {
        font-size: 20px !important;
    }

    #fitur .feature-card p {
        font-size: 14.5px !important;
    }
}

/* =========================================================
   HP
   Tetap 1 kolom dan bentuk card sama.
========================================================= */

@media (max-width: 680px) {

    #fitur .feature-grid {
        grid-template-columns: 1fr !important;
        gap: 22px !important;
    }

    #fitur .feature-card {
        width: 100% !important;

        min-height: 285px !important;
        height: 285px !important;

        padding: 27px 26px !important;
    }

    #fitur .feature-icon {
        width: 68px !important;
        height: 68px !important;

        margin-bottom: 20px !important;
    }

    #fitur .feature-card h3 {
        font-size: 20px !important;
    }

    #fitur .feature-card p {
        font-size: 15px !important;
        line-height: 1.55 !important;
    }
}

/* HP kecil */
@media (max-width: 420px) {

    #fitur .feature-card {
        min-height: 280px !important;
        height: 280px !important;

        padding: 24px 22px !important;
    }

    #fitur .feature-icon {
        width: 64px !important;
        height: 64px !important;

        margin-bottom: 18px !important;
    }

    #fitur .feature-icon svg {
        width: 31px !important;
        height: 31px !important;
    }

    #fitur .feature-card h3 {
        font-size: 19px !important;
    }

    #fitur .feature-card p {
        font-size: 14px !important;
        line-height: 1.55 !important;
    }
}
</style>


<style>
/* =========================================================
   V17 — CARD KEUNGGULAN MENGIKUTI BENTUK CARD MATERI
   Referensi: card tech dengan clipped corners / frame neon.
   Tidak ada tombol Pelajari.
========================================================= */

#fitur .feature-grid {
    display: grid !important;
    grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
    gap: 28px !important;
    align-items: stretch !important;
}

#fitur .feature-card {
    position: relative !important;
    height: 300px !important;
    min-height: 300px !important;
    box-sizing: border-box !important;
    overflow: hidden !important;

    padding: 30px 32px !important;

    border: 0 !important;
    border-radius: 0 !important;

    background:
        linear-gradient(145deg, #071d3a 0%, #04162d 100%) !important;

    box-shadow:
        inset 0 0 0 1px rgba(21,151,237,.45),
        0 14px 35px rgba(0,0,0,.25) !important;

    clip-path: polygon(
        0 18px,
        18px 0,
        calc(100% - 18px) 0,
        100% 18px,
        100% calc(100% - 18px),
        calc(100% - 18px) 100%,
        18px 100%,
        0 calc(100% - 18px)
    ) !important;

    transition: transform .3s ease, filter .3s ease !important;
}

/* Frame garis biru mengikuti bentuk card */
#fitur .feature-card::before {
    content: "" !important;
    position: absolute !important;
    inset: 0 !important;
    z-index: 1 !important;
    pointer-events: none !important;

    border: 1px solid rgba(24,151,255,.75) !important;

    clip-path: polygon(
        0 18px,
        18px 0,
        calc(100% - 18px) 0,
        100% 18px,
        100% calc(100% - 18px),
        calc(100% - 18px) 100%,
        18px 100%,
        0 calc(100% - 18px)
    ) !important;
}

/* Accent magenta di bawah */
#fitur .feature-card::after {
    content: "" !important;
    position: absolute !important;

    left: 28% !important;
    right: 14% !important;
    bottom: 9px !important;

    height: 2px !important;

    background: #d946ef !important;
    box-shadow: 0 0 10px rgba(217,70,239,.75) !important;

    z-index: 5 !important;
    pointer-events: none !important;
}

/* Corner tambahan */
#fitur .feature-card > * {
    position: relative !important;
    z-index: 3 !important;
}

#fitur .feature-card:hover {
    transform: translateY(-6px) !important;
    filter: brightness(1.08) !important;
}

/* Icon hexagon seperti card materi */
#fitur .feature-icon {
    position: relative !important;

    width: 76px !important;
    height: 76px !important;

    margin: 0 0 22px !important;

    display: flex !important;
    align-items: center !important;
    justify-content: center !important;

    border-radius: 0 !important;

    background:
        linear-gradient(145deg, #303f9f, #151c5b) !important;

    clip-path: polygon(
        25% 0,
        75% 0,
        100% 25%,
        100% 75%,
        75% 100%,
        25% 100%,
        0 75%,
        0 25%
    ) !important;

    color: #fff !important;
    box-shadow: none !important;

    z-index: 4 !important;
}

#fitur .feature-icon::before {
    content: "" !important;
    position: absolute !important;
    inset: 4px !important;

    clip-path: polygon(
        25% 0,
        75% 0,
        100% 25%,
        100% 75%,
        75% 100%,
        25% 100%,
        0 75%,
        0 25%
    ) !important;

    border: 2px solid rgba(90,130,255,.55) !important;
    pointer-events: none !important;
}

#fitur .feature-icon svg {
    width: 38px !important;
    height: 38px !important;
    stroke-width: 1.8 !important;
    z-index: 2 !important;
}

/* Dot pattern kanan atas */
#fitur .feature-card .feature-icon::after {
    content: "" !important;

    position: absolute !important;
    width: 52px !important;
    height: 40px !important;

    left: calc(100% + 250px) !important;
    top: -8px !important;

    background-image: radial-gradient(
        circle,
        rgba(24,151,237,.8) 2px,
        transparent 2.5px
    ) !important;

    background-size: 11px 11px !important;
    pointer-events: none !important;
}

/* Judul */
#fitur .feature-card h3 {
    position: relative !important;
    margin: 0 0 10px !important;

    color: #fff !important;
    font-size: 21px !important;
    line-height: 1.25 !important;
    font-weight: 800 !important;
}

/* Deskripsi */
#fitur .feature-card p {
    position: relative !important;
    margin: 0 !important;

    color: #b8c9df !important;
    font-size: 15px !important;
    line-height: 1.55 !important;
    font-weight: 500 !important;
}

/* =========================================================
   TABLET
========================================================= */

@media (max-width: 1100px) {
    #fitur .feature-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        gap: 24px !important;
    }

    #fitur .feature-card {
        height: 295px !important;
        min-height: 295px !important;
        padding: 28px !important;
    }

    #fitur .feature-icon {
        width: 70px !important;
        height: 70px !important;
        margin-bottom: 20px !important;
    }

    #fitur .feature-card h3 {
        font-size: 20px !important;
    }

    #fitur .feature-card p {
        font-size: 14.5px !important;
    }
}

/* =========================================================
   HP
========================================================= */

@media (max-width: 680px) {
    #fitur .feature-grid {
        grid-template-columns: 1fr !important;
        gap: 22px !important;
    }

    #fitur .feature-card {
        height: 285px !important;
        min-height: 285px !important;
        padding: 26px !important;
    }

    #fitur .feature-icon {
        width: 68px !important;
        height: 68px !important;
        margin-bottom: 19px !important;
    }

    #fitur .feature-icon svg {
        width: 34px !important;
        height: 34px !important;
    }

    #fitur .feature-card h3 {
        font-size: 20px !important;
    }

    #fitur .feature-card p {
        font-size: 15px !important;
        line-height: 1.55 !important;
    }
}

/* HP kecil */
@media (max-width: 420px) {
    #fitur .feature-card {
        height: 280px !important;
        min-height: 280px !important;
        padding: 24px 22px !important;
    }

    #fitur .feature-icon {
        width: 64px !important;
        height: 64px !important;
        margin-bottom: 17px !important;
    }

    #fitur .feature-icon svg {
        width: 31px !important;
        height: 31px !important;
    }

    #fitur .feature-card h3 {
        font-size: 19px !important;
    }

    #fitur .feature-card p {
        font-size: 14px !important;
    }
}
</style>


<style>
/* =========================================================
   V18 — FINAL FIX
   Section asli adalah #fitur, bukan #keunggulan.
   Bentuk card dibuat mengikuti card materi pada referensi.
========================================================= */

#fitur .feature-grid {
    display: grid !important;
    grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
    gap: 28px !important;
    margin-top: 55px !important;
}

#fitur .feature-card {
    position: relative !important;
    width: 100% !important;
    height: 300px !important;
    min-height: 300px !important;

    padding: 30px 32px !important;
    margin: 0 !important;

    border: 1px solid rgba(18,151,238,.78) !important;
    border-radius: 0 !important;

    background: #061a34 !important;

    overflow: hidden !important;

    clip-path: polygon(
        0 18px,
        18px 0,
        calc(100% - 18px) 0,
        100% 18px,
        100% calc(100% - 18px),
        calc(100% - 18px) 100%,
        18px 100%,
        0 calc(100% - 18px)
    ) !important;

    box-shadow:
        inset 0 0 25px rgba(25,119,220,.06),
        0 14px 35px rgba(0,0,0,.20) !important;
}

/* Frame/corner neon */
#fitur .feature-card::before {
    content: "" !important;
    position: absolute !important;
    inset: 0 !important;
    z-index: 1 !important;

    border: 1px solid rgba(21,151,237,.8) !important;

    clip-path: polygon(
        0 18px,
        18px 0,
        calc(100% - 18px) 0,
        100% 18px,
        100% calc(100% - 18px),
        calc(100% - 18px) 100%,
        18px 100%,
        0 calc(100% - 18px)
    ) !important;

    pointer-events: none !important;
}

/* Garis magenta bawah */
#fitur .feature-card::after {
    content: "" !important;
    position: absolute !important;

    left: 28% !important;
    right: 12% !important;
    bottom: 9px !important;

    height: 2px !important;

    background: #d946ef !important;
    box-shadow: 0 0 9px rgba(217,70,239,.7) !important;

    z-index: 5 !important;
    pointer-events: none !important;
}

/* Icon hexagon */
#fitur .feature-icon {
    position: relative !important;

    width: 76px !important;
    height: 76px !important;

    margin: 0 0 22px !important;

    display: flex !important;
    align-items: center !important;
    justify-content: center !important;

    border-radius: 0 !important;

    background: #222d78 !important;
    color: #fff !important;

    clip-path: polygon(
        25% 0,
        75% 0,
        100% 25%,
        100% 75%,
        75% 100%,
        25% 100%,
        0 75%,
        0 25%
    ) !important;

    box-shadow:
        0 0 0 2px rgba(78,109,235,.35),
        0 0 18px rgba(67,92,220,.22) !important;

    z-index: 4 !important;
}

#fitur .feature-icon svg {
    width: 38px !important;
    height: 38px !important;
    stroke-width: 1.8 !important;
    z-index: 3 !important;
}

/* Dot pattern kanan atas */
#fitur .feature-card .feature-icon::after {
    content: "" !important;

    position: absolute !important;

    left: calc(100% + 245px) !important;
    top: -8px !important;

    width: 52px !important;
    height: 40px !important;

    background-image: radial-gradient(
        circle,
        rgba(24,151,237,.8) 2px,
        transparent 2.5px
    ) !important;

    background-size: 11px 11px !important;

    pointer-events: none !important;
}

/* Teks */
#fitur .feature-card h3 {
    position: relative !important;
    z-index: 4 !important;

    margin: 0 0 10px !important;

    color: #fff !important;

    font-size: 21px !important;
    line-height: 1.25 !important;
    font-weight: 800 !important;
}

#fitur .feature-card p {
    position: relative !important;
    z-index: 4 !important;

    margin: 0 !important;

    color: #b8c9df !important;

    font-size: 15px !important;
    line-height: 1.55 !important;
    font-weight: 500 !important;
}

/* Hover */
#fitur .feature-card:hover {
    transform: translateY(-6px) !important;
    border-color: rgba(42,166,255,.95) !important;
    box-shadow:
        inset 0 0 28px rgba(25,119,220,.08),
        0 20px 42px rgba(0,0,0,.28) !important;
}

/* =========================================================
   RESPONSIVE — BENTUK INTERNAL TETAP SAMA
========================================================= */

@media (max-width: 1100px) {
    #fitur .feature-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        gap: 24px !important;
    }

    #fitur .feature-card {
        height: 295px !important;
        min-height: 295px !important;
        padding: 28px !important;
    }

    #fitur .feature-icon {
        width: 70px !important;
        height: 70px !important;
    }
}

@media (max-width: 680px) {
    #fitur .feature-grid {
        grid-template-columns: 1fr !important;
        gap: 22px !important;
    }

    #fitur .feature-card {
        height: 285px !important;
        min-height: 285px !important;
        padding: 26px !important;
    }

    #fitur .feature-icon {
        width: 68px !important;
        height: 68px !important;
    }

    #fitur .feature-card h3 {
        font-size: 20px !important;
    }

    #fitur .feature-card p {
        font-size: 15px !important;
    }
}

@media (max-width: 420px) {
    #fitur .feature-card {
        height: 280px !important;
        min-height: 280px !important;
        padding: 24px 22px !important;
    }

    #fitur .feature-icon {
        width: 64px !important;
        height: 64px !important;
    }

    #fitur .feature-card h3 {
        font-size: 19px !important;
    }

    #fitur .feature-card p {
        font-size: 14px !important;
    }
}
</style>


<style>
/* =========================================================
   V19 — JARAK ANTAR CARD MATERI DIPERBESAR
   Card 01–06 tetap sama, hanya jaraknya dibuat lebih lega.
========================================================= */

#materi .materi-grid {
    column-gap: 42px !important;
    row-gap: 38px !important;
}

/* Tablet */
@media (max-width: 1100px) {
    #materi .materi-grid {
        column-gap: 30px !important;
        row-gap: 32px !important;
    }
}

/* HP */
@media (max-width: 680px) {
    #materi .materi-grid {
        column-gap: 0 !important;
        row-gap: 28px !important;
    }
}
</style>


<style>
/* =========================================================
   V21 — TOMBOL PELAJARI + PANAH
   - Panah dikembalikan
   - Tombol tetap benar-benar di tengah card
   - Hover TIDAK menggeser tombol ke kanan/kiri
   - Jarak antar card tetap lega
========================================================= */

/* Jarak antar card desktop */
#materi .materi-grid {
    column-gap: 64px !important;
    row-gap: 54px !important;
}

/* Tombol */
#materi .materi-card-button {
    min-width: 150px !important;
    width: 150px !important;
    height: 54px !important;

    padding: 0 10px 0 18px !important;

    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 9px !important;

    border-radius: 13px !important;

    /* Posisi dasar harus tetap di tengah */
    transform: translateX(-50%) !important;
}

/* Tulisan tombol */
#materi .materi-button-text {
    margin: 0 !important;
    text-align: center !important;
    white-space: nowrap !important;
}

/* Panah */
#materi .materi-button-icon {
    width: 30px !important;
    height: 30px !important;

    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;

    flex: 0 0 30px !important;

    border-radius: 8px !important;

    background: rgba(255, 255, 255, 0.14) !important;
    border: 1px solid rgba(255, 255, 255, 0.22) !important;

    transform: none !important;
    transition: background .25s ease !important;
}

#materi .materi-button-icon svg {
    width: 18px !important;
    height: 18px !important;
    stroke-width: 2.5 !important;

    transform: none !important;
}

/* =========================================================
   HOVER
   Tombol boleh sedikit naik, TAPI TIDAK BOLEH BERGESER
   ke kanan atau kiri.
========================================================= */

#materi .materi-card:hover .materi-card-button,
#materi .materi-card .materi-card-button:hover {
    transform: translateX(-50%) translateY(-2px) !important;

    box-shadow:
        0 12px 28px rgba(91, 71, 240, .38),
        0 0 18px rgba(137, 55, 255, .16) !important;
}

/* Hilangkan animasi gerak panah */
#materi .materi-card:hover .materi-button-icon,
#materi .materi-button-icon:hover {
    transform: none !important;
    background: rgba(255, 255, 255, .20) !important;
}

/* Shine tombol tetap boleh berjalan, tanpa menggeser tombol */
#materi .materi-card:hover .materi-card-button::before {
    left: 140% !important;
}

/* Saat ditekan tetap center */
#materi .materi-card .materi-card-button:active {
    transform: translateX(-50%) translateY(-1px) scale(.98) !important;
}

/* =========================================================
   TABLET
========================================================= */

@media (max-width: 1100px) {
    #materi .materi-grid {
        column-gap: 44px !important;
        row-gap: 44px !important;
    }

    #materi .materi-card-button {
        transform: translateX(-50%) !important;
    }

    #materi .materi-card:hover .materi-card-button,
    #materi .materi-card .materi-card-button:hover {
        transform: translateX(-50%) translateY(-2px) !important;
    }
}

/* =========================================================
   HP
========================================================= */

@media (max-width: 680px) {
    #materi .materi-grid {
        grid-template-columns: 1fr !important;
        column-gap: 0 !important;
        row-gap: 34px !important;
    }

    #materi .materi-card-button {
        min-width: 145px !important;
        width: 145px !important;
        height: 52px !important;

        padding-left: 14px !important;
        padding-right: 7px !important;

        gap: 7px !important;

        transform: translateX(-50%) !important;
    }

    #materi .materi-button-icon {
        width: 28px !important;
        height: 28px !important;
        flex-basis: 28px !important;
    }

    #materi .materi-button-icon svg {
        width: 17px !important;
        height: 17px !important;
    }

    #materi .materi-card:hover .materi-card-button,
    #materi .materi-card .materi-card-button:hover {
        transform: translateX(-50%) translateY(-2px) !important;
    }
}

@media (max-width: 420px) {
    #materi .materi-grid {
        row-gap: 30px !important;
    }
}


/* =========================================================
   FINAL OVERRIDE — MATERI CARD TANPA TOMBOL PELAJARI
   ========================================================= */

/* Tombol Pelajari sudah dihapus dari HTML. Aturan ini juga
   menjaga agar tombol lama tidak muncul jika masih tersisa. */
#materi .materi-card-button {
    display: none !important;
}

/* Card dipendekkan setelah tombol dihilangkan */
#materi .materi-card {
    height: 230px !important;
    min-height: 230px !important;
}

/* Ruang isi dibuat lebih proporsional */
#materi .materi-card-main {
    height: 100% !important;
    box-sizing: border-box !important;
    padding: 24px 28px !important;
}

#materi .materi-card-content {
    height: 100% !important;
    min-height: 0 !important;
}

#materi .materi-card p {
    margin-bottom: 0 !important;
}

/* =========================================================
   FLOATING / MENGAMBANG
   Card bergerak naik-turun secara halus dan tidak mengganggu
   interaksi hover.
========================================================= */
@keyframes materiCardFloat {
    0%,
    100% {
        transform: translateY(0);
    }
    50% {
        transform: translateY(-7px);
    }
}

#materi .materi-card {
    animation: materiCardFloat 5s ease-in-out infinite;
    will-change: transform;
    cursor: default !important;
}

/* Gerakan tiap card dibuat sedikit berbeda agar terlihat natural */
#materi .materi-card:nth-child(1) {
    animation-delay: 0s;
}

#materi .materi-card:nth-child(2) {
    animation-delay: -1.1s;
}

#materi .materi-card:nth-child(3) {
    animation-delay: -2.2s;
}

#materi .materi-card:nth-child(4) {
    animation-delay: -0.6s;
}

#materi .materi-card:nth-child(5) {
    animation-delay: -1.7s;
}

#materi .materi-card:nth-child(6) {
    animation-delay: -2.8s;
}

/* Saat hover, floating dihentikan agar efek naiknya lebih stabil */
#materi .materi-card:hover {
    animation-play-state: paused;
}

/* Tidak ada efek link / klik */
#materi .materi-card,
#materi .materi-card:visited,
#materi .materi-card:focus {
    color: inherit !important;
    text-decoration: none !important;
}

/* Hormati pengaturan pengguna yang mengurangi animasi */
@media (prefers-reduced-motion: reduce) {
    #materi .materi-card {
        animation: none !important;
    }
}

/* Tablet */
@media (max-width: 1100px) {
    #materi .materi-card {
        height: 225px !important;
        min-height: 225px !important;
    }
}

/* Mobile */
@media (max-width: 768px) {
    #materi .materi-card {
        height: auto !important;
        min-height: 220px !important;
    }

    #materi .materi-card-main {
        padding: 22px !important;
    }
}

</style>

@php
    // Kartu mana yang dibuka otomatis setelah halaman dimuat ulang:
    // - daftar berhasil          -> kartu LOGIN (+ pesan sukses)
    // - error dari form daftar   -> kartu DAFTAR (supaya error terlihat)
    // - error lain (login salah) -> kartu LOGIN
    $bukaKartu = null;

    if (session('success')) {
        $bukaKartu = 'login';
    } elseif ($errors->any()) {
        $bukaKartu = old('_form') === 'register' ? 'register' : 'login';
    }
@endphp

@if ($bukaKartu)
<script>
    (function () {
        var target = @json($bukaKartu);

        if (target === 'register') {
            openRegisterModal();
        } else {
            goToLoginCard();
        }
    })();
</script>
@endif

</body>

</html>