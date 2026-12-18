<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login Guru - Konekta</title>

    <!-- Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700;800&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;

            background:
                radial-gradient(circle at 20% 20%, rgba(37, 99, 235, .25), transparent 35%),
                radial-gradient(circle at 80% 80%, rgba(124, 58, 237, .25), transparent 35%),
                linear-gradient(135deg, #020817, #071a33 50%, #020617);
        }

        /* Background blur */
        body::before {
            content: "";
            position: absolute;
            inset: -50px;

            background:
                radial-gradient(circle at 25% 35%, rgba(30, 64, 175, .35), transparent 30%),
                radial-gradient(circle at 75% 65%, rgba(79, 70, 229, .30), transparent 30%);

            filter: blur(45px);
            z-index: 0;
        }

        .background-glow {
            position: absolute;
            width: 450px;
            height: 450px;
            border-radius: 50%;
            background: rgba(37, 99, 235, .15);
            filter: blur(100px);
            left: -150px;
            top: -100px;
        }

        .background-glow-2 {
            position: absolute;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            background: rgba(124, 58, 237, .18);
            filter: blur(100px);
            right: -100px;
            bottom: -100px;
        }

        /* =====================================================
           WRAPPER
           Disesuaikan agar menampung ukuran card yang sama
           dengan card login siswa (max 640px).
        ====================================================== */

        .auth-wrapper {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 640px;
            padding: 25px;
        }

        /* =====================================================
           CARD
           Disamakan persis dengan #login-modal .login-box
           pada halaman login siswa: ukuran, radius, gradient
           background, border, dan shadow.
        ====================================================== */

        .auth-card {
            position: relative;
            width: min(640px, calc(100vw - 36px));
            min-height: 565px;
            margin: 0 auto;

            padding: 54px 54px 46px;
            border-radius: 32px;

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

        .auth-card::before {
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

        .auth-card::after {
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

        .auth-card > * {
            position: relative;
            z-index: 2;
        }

        /* =====================================================
           CLOSE
           Posisi & gaya disamakan dengan .login-close pada
           card login siswa.
        ====================================================== */

        .close-btn {
            position: absolute;
            top: 20px;
            right: 26px;

            width: 36px;
            height: 36px;

            display: flex;
            align-items: center;
            justify-content: center;

            border: none;
            border-radius: 50%;

            background: #ffffff;
            color: #475569;

            cursor: pointer;

            box-shadow:
                0 12px 28px rgba(15, 23, 42, 0.22),
                0 4px 10px rgba(15, 23, 42, 0.10);

            z-index: 10;

            transition:
                transform 0.25s ease,
                color 0.25s ease,
                box-shadow 0.25s ease;
        }

        .close-btn svg {
            width: 15px;
            height: 15px;
            stroke: currentColor;
            stroke-width: 2.3;
            stroke-linecap: round;
            fill: none;
        }

        .close-btn:hover {
            transform: scale(1.08);
            color: #1d4ed8;
            box-shadow:
                0 14px 32px rgba(15, 23, 42, 0.26),
                0 5px 12px rgba(15, 23, 42, 0.12);
        }

        /* =====================================================
           HEADER
           Disamakan dengan .login-header pada card siswa.
        ====================================================== */

        .auth-header {
            text-align: center;
            margin-bottom: 38px;
        }

        .auth-header h1 {
            color: #0f172a;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 39px;
            line-height: 1.15;
            font-weight: 800;
            letter-spacing: -1px;
            margin-bottom: 14px;
        }

        .auth-header p {
            max-width: 520px;
            margin: 0 auto;

            color: #334155;
            font-size: 16px;
            line-height: 1.7;
            font-weight: 600;
        }

        .brand {
            color: #1e40af;
            font-weight: 800;
        }

        .guru-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;

            margin-top: 14px;
            padding: 7px 14px;

            border-radius: 20px;

            background: rgba(37, 99, 235, .12);
            color: #1d4ed8;

            font-size: 12px;
            font-weight: 700;
        }

        /* Alert */
        .alert-success {
            padding: 12px 14px;
            margin-bottom: 18px;

            border-radius: 10px;

            background: #dcfce7;
            color: #166534;

            font-size: 13px;
        }

        .alert-error {
            padding: 12px 14px;
            margin-bottom: 18px;

            border-radius: 10px;

            background: #fee2e2;
            color: #991b1b;

            font-size: 13px;
        }

        /* =====================================================
           FORM
           Disamakan dengan .form-label / .login-input pada
           card siswa.
        ====================================================== */

        .form-group {
            margin-bottom: 22px;
        }

        .form-label {
            display: block;
            margin-bottom: 9px;

            color: #0f172a;

            font-size: 15px;
            font-weight: 800;
        }

        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 17px;
            top: 50%;
            transform: translateY(-50%);

            color: #64748b;
            font-size: 15px;

            pointer-events: none;

            transition: color 0.2s ease;
        }

        .input-wrapper:focus-within .input-icon {
            color: #2563eb;
        }

        .form-input {
            width: 100%;
            height: 61px;

            padding: 0 45px;

            border: 1.5px solid #93a9c7;
            border-radius: 15px;

            background: rgba(255, 255, 255, .92);

            color: #0f172a;

            font-family: inherit;
            font-size: 16px;
            font-weight: 500;

            outline: none;

            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.05);

            transition: all .2s ease;
        }

        .form-input::placeholder {
            color: #64748b;
        }

        .form-input:focus {
            border-color: #2563eb;

            box-shadow:
                0 0 0 4px rgba(37, 99, 235, .12),
                0 8px 22px rgba(37, 99, 235, .10);

            background: #ffffff;
        }

        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);

            border: none;
            background: transparent;

            color: #64748b;
            cursor: pointer;

            font-size: 16px;
        }

        /* Options */
        .login-options {
            display: flex;
            justify-content: space-between;
            align-items: center;

            margin: -4px 0 26px;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 8px;

            color: #334155;
            font-size: 14px;
            font-weight: 600;
        }

        .remember input {
            width: 16px;
            height: 16px;
            accent-color: #2563eb;
        }

        .forgot {
            color: #1d4ed8;
            text-decoration: none;

            font-size: 14px;
            font-weight: 800;
        }

        .forgot:hover {
            text-decoration: underline;
        }

        /* =====================================================
           BUTTON
           Disamakan dengan .login-submit pada card siswa.
        ====================================================== */

        .submit-btn {
            width: 100%;
            height: 61px;

            border: none;
            border-radius: 15px;

            background: linear-gradient(
                135deg,
                #2563eb 0%,
                #4f46e5 52%,
                #7c3aed 100%
            );

            color: white;

            font-family: inherit;
            font-size: 17px;
            font-weight: 800;

            cursor: pointer;

            box-shadow:
                0 15px 30px rgba(37, 99, 235, .30);

            transition: all .2s ease;
        }

        .submit-btn:hover {
            transform: translateY(-2px);

            box-shadow:
                0 18px 36px rgba(37, 99, 235, .38);
        }

        .submit-btn:active {
            transform: translateY(0) scale(.98);
        }

        /* =====================================================
           FOOTER
           Disamakan dengan .register-text pada card siswa.
        ====================================================== */

        .auth-footer {
            text-align: center;
            margin-top: 27px;

            color: #475569;
            font-size: 15px;
            font-weight: 500;
        }

        .auth-footer a {
            color: #1d4ed8;
            font-weight: 800;
            text-decoration: none;
        }

        .auth-footer a:hover {
            text-decoration: underline;
        }

        /* Back */
        .back-home {
            display: block;
            text-align: center;

            margin-top: 16px;

            color: #64748b;
            text-decoration: none;

            font-size: 13px;
            font-weight: 600;
        }

        .back-home:hover {
            color: #2563eb;
        }

        /* =====================================================
           RESPONSIVE
           Angka disamakan dengan breakpoint card siswa
           (767px & 420px).
        ====================================================== */

        @media (max-width: 767px) {

            .auth-wrapper {
                padding: 15px;
            }

            .auth-card {
                width: min(100%, calc(100vw - 24px));
                min-height: 545px;

                padding: 45px 24px 32px;
                border-radius: 26px;
            }

            .close-btn {
                top: 16px;
                right: 16px;
            }

            .auth-header {
                margin-bottom: 31px;
            }

            .auth-header h1 {
                font-size: 31px;
            }

            .auth-header p {
                font-size: 15px;
            }

            .form-input,
            .submit-btn {
                height: 58px;
            }
        }

        @media (max-width: 420px) {

            .auth-card {
                padding: 37px 20px 28px;
                min-height: 525px;
            }

            .auth-header h1 {
                font-size: 28px;
            }

            .auth-header p {
                font-size: 14px;
            }
        }
    </style>
</head>

<body>

    <div class="background-glow"></div>
    <div class="background-glow-2"></div>

    <div class="auth-wrapper">

        <div class="auth-card">

            <!-- Tombol close -->
            <a href="{{ route('guru.home') }}" class="close-btn">
                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </a>

            <!-- =================================================
                 HEADER
                 Teks sambutan dibedakan tergantung apakah guru
                 sudah pernah login sebelumnya di perangkat ini.

                 Deteksi memakai cookie "guru_name" yang HARUS
                 di-set dari controller login guru setelah login
                 berhasil, contoh di GuruAuthController:

                 return redirect(...)->cookie(
                     'guru_name', $guru->name, 60 * 24 * 365
                 );
            ================================================== -->

            @php
                $guruName = request()->cookie('guru_name');
            @endphp

            <div class="auth-header">

                @if($guruName)

                    <h1>Selamat Datang Kembali, {{ $guruName }}!</h1>

                    <p>
                        Masuk ke akun Anda untuk mengelola pembelajaran di
                        <span class="brand">Konekta.</span>
                    </p>

                @else

                    <h1>Selamat Datang di Konekta!</h1>

                    <p>
                        Masuk atau daftar sebagai guru untuk mulai
                        mengelola pembelajaran.
                    </p>

                @endif

            </div>

            <!-- Success -->
            @if(session('success'))
                <div class="alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Error umum -->
            @if($errors->any())
                <div class="alert-error">
                    {{ $errors->first() }}
                </div>
            @endif

            <!-- Form Login -->
            <form action="{{ route('guru.login.submit') }}" method="POST" id="form-login-guru">
                @csrf

                <!-- Email -->
                <div class="form-group">

                    <label class="form-label">
                        Email
                    </label>

                    <div class="input-wrapper">

                        <i class="fa-regular fa-envelope input-icon"></i>

                        <input
                            type="email"
                            name="email"
                            class="form-input"
                            value="{{ old('email') }}"
                            placeholder="Masukkan email atau username"
                            required
                            autofocus
                        >

                    </div>

                </div>

                <!-- Password -->
                <div class="form-group">

                    <label class="form-label">
                        Password
                    </label>

                    <div class="input-wrapper">

                        <i class="fa-solid fa-lock input-icon"></i>

                        <input
                            type="password"
                            name="password"
                            id="guruPassword"
                            class="form-input"
                            placeholder="Masukkan password"
                            required
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            onclick="togglePassword()"
                        >
                            <i class="fa-regular fa-eye" id="eyeIcon"></i>
                        </button>

                    </div>

                </div>

                <!-- Remember -->
                <div class="login-options">

                    <label class="remember">
                        <input
                            type="checkbox"
                            name="remember"
                            value="1"
                        >

                        <span>Ingat saya</span>
                    </label>

                    <a href="#" class="forgot">
                        Lupa password?
                    </a>

                </div>

                <!-- Button -->
                <button type="submit" class="submit-btn" id="guru-btn-submit">
                    Masuk
                </button>

            </form>

            <!-- Register -->
            <div class="auth-footer">
                Belum punya akun?
                <a href="{{ route('guru.register') }}">
                    Daftar di sini
                </a>
            </div>

        </div>

    </div>

    <script>
        /* =====================================================
           LOGIN GURU: JEDA LALU MASUK DASHBOARD
        ====================================================== */

        (function () {

            const JEDA_MASUK_DASHBOARD = 0;

            const form = document.getElementById('form-login-guru');
            const tombol = document.getElementById('guru-btn-submit');

            if (!form || !tombol) {
                return;
            }

            let sedangMemproses = false;

            form.addEventListener('submit', function (event) {

                event.preventDefault();

                if (sedangMemproses) {
                    return;
                }

                sedangMemproses = true;

                tombol.disabled = true;
                tombol.textContent = 'Memproses...';

                setTimeout(function () {
                    form.submit();
                }, JEDA_MASUK_DASHBOARD);

            });

        })();

        /* =====================================================
           KLIK DI LUAR CARD
           Kalau area di luar .auth-card diklik, halaman akan
           kembali ke beranda publik.
        ====================================================== */

        document.addEventListener('click', function (event) {

            const card = document.querySelector('.auth-card');

            if (card && !card.contains(event.target)) {

                window.location.href = "{{ route('guru.home') }}";

            }

        });

        function togglePassword() {

            const password = document.getElementById('guruPassword');
            const icon = document.getElementById('eyeIcon');

            if (password.type === 'password') {

                password.type = 'text';

                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');

            } else {

                password.type = 'password';

                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');

            }
        }
    </script>

</body>
</html>