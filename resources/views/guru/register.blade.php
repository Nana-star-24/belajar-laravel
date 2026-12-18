<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Daftar Guru - Konekta</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700;800&family=Inter:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;

            font-family: 'Inter', sans-serif;

            display: flex;
            align-items: center;
            justify-content: center;

            padding: 20px;

            background: #06152d;

            overflow-x: hidden;
        }

        h1, h2, .font-display {
            font-family: 'Space Grotesk', sans-serif;
        }

        /* ================= BACKGROUND GLOW ================= */

        .glow-one {
            position: fixed;
            width: 400px;
            height: 400px;
            left: -150px;
            top: -100px;
            border-radius: 50%;
            background: rgba(37, 99, 235, .18);
            filter: blur(100px);
            pointer-events: none;
        }

        .glow-two {
            position: fixed;
            width: 400px;
            height: 400px;
            right: -150px;
            bottom: -150px;
            border-radius: 50%;
            background: rgba(124, 58, 237, .20);
            filter: blur(100px);
            pointer-events: none;
        }

        /* ================= WRAPPER (area klik-luar) ================= */

        .auth-wrapper {
            position: relative;
            z-index: 2;

            width: 100%;
            min-height: 100%;

            display: flex;
            align-items: center;
            justify-content: center;

            cursor: pointer;
        }

        /* ================= CARD (diperbesar) ================= */

        .auth-card {
            position: relative;
            overflow: hidden;

            width: min(760px, calc(100vw - 28px));

            padding: 56px 62px 46px;

            border-radius: 32px;

            cursor: default;

            background:
                radial-gradient(circle at 0% 0%, rgba(96, 165, 250, .42) 0%, rgba(96, 165, 250, .10) 26%, transparent 48%),
                radial-gradient(circle at 100% 100%, rgba(129, 140, 248, .34) 0%, rgba(129, 140, 248, .08) 30%, transparent 50%),
                linear-gradient(145deg, #dbeafe 0%, #eff6ff 42%, #e0e7ff 100%);

            border: 1px solid rgba(147, 197, 253, .68);

            box-shadow:
                0 32px 85px rgba(3, 15, 35, .42),
                0 12px 35px rgba(37, 99, 235, .18),
                inset 0 1px 0 rgba(255, 255, 255, .95);
        }

        .auth-card::before {
            content: "";
            position: absolute;
            width: 300px;
            height: 300px;
            top: -160px;
            left: -100px;
            border-radius: 50%;
            background: rgba(59, 130, 246, .20);
            filter: blur(50px);
            pointer-events: none;
        }

        .auth-card::after {
            content: "";
            position: absolute;
            width: 280px;
            height: 280px;
            right: -110px;
            bottom: -140px;
            border-radius: 50%;
            background: rgba(99, 102, 241, .18);
            filter: blur(52px);
            pointer-events: none;
        }

        .auth-card > * {
            position: relative;
            z-index: 2;
        }

        /* ================= CLOSE BUTTON ================= */

        .close-btn {
            position: absolute;
            top: 24px;
            right: 24px;

            width: 44px;
            height: 44px;

            display: flex;
            align-items: center;
            justify-content: center;

            border: 1px solid rgba(37, 99, 235, .15);
            border-radius: 50%;

            background: rgba(255, 255, 255, .72);
            color: #334155;
            text-decoration: none;

            box-shadow:
                0 8px 20px rgba(15, 23, 42, .10),
                inset 0 1px 0 rgba(255, 255, 255, .95);

            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);

            transition: transform .25s ease, background .25s ease, color .25s ease, box-shadow .25s ease;
        }

        .close-btn:hover {
            transform: rotate(90deg) scale(1.06);
            background: #ffffff;
            color: #1d4ed8;
            box-shadow: 0 10px 24px rgba(37, 99, 235, .18);
        }

        .close-btn svg {
            width: 19px;
            height: 19px;
            stroke-width: 2.5;
        }

        /* ================= HEADER ================= */

        .auth-header {
            text-align: center;
            margin-bottom: 36px;
        }

        .auth-header h1 {
            margin: 0 0 12px;
            color: #0f172a;
            font-size: 39px;
            line-height: 1.15;
            font-weight: 800;
            letter-spacing: -1px;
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

        /* ================= ALERT ================= */

        .alert-error {
            padding: 14px 16px;
            margin-bottom: 22px;
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
            border-radius: 12px;
            font-size: 14px;
            line-height: 1.5;
        }

        /* ================= FORM ================= */

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            color: #0f172a;
            font-size: 15px;
            font-weight: 800;
        }

        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 18px;
            top: 0;
            bottom: 0;
            display: flex;
            align-items: center;
            color: #64748b;
            pointer-events: none;
        }

        .input-icon svg { width: 18px; height: 18px; }

        .form-input {
            width: 100%;
            height: 60px;

            padding: 0 20px 0 49px;

            border: 1.5px solid #93a9c7;
            border-radius: 15px;

            background: rgba(255, 255, 255, .92);
            color: #0f172a;

            font-family: inherit;
            font-size: 16px;
            font-weight: 500;

            outline: none;

            box-shadow: 0 4px 12px rgba(15, 23, 42, .05);

            transition: border-color .25s ease, box-shadow .25s ease, background .25s ease;
        }

        .form-input::placeholder {
            color: #64748b;
        }

        .form-input:focus {
            border-color: #2563eb;
            background: #ffffff;
            box-shadow:
                0 0 0 4px rgba(37, 99, 235, .12),
                0 8px 22px rgba(37, 99, 235, .10);
        }

        .input-wrapper:focus-within .input-icon {
            color: #2563eb;
        }

        .password-toggle {
            position: absolute;
            right: 16px;
            top: 0;
            bottom: 0;

            display: flex;
            align-items: center;

            border: none;
            background: transparent;
            color: #64748b;
            cursor: pointer;
        }

        .password-toggle svg { width: 18px; height: 18px; }

        .password-toggle:hover { color: #2563eb; }

        /* Two columns (password) */
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        /* ================= SUBMIT BUTTON ================= */

        .submit-btn {
            width: 100%;
            height: 62px;

            margin-top: 8px;

            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;

            border: none;
            border-radius: 16px;

            background: linear-gradient(135deg, #2563eb 0%, #4f46e5 52%, #7c3aed 100%);

            color: #ffffff;

            font-family: inherit;
            font-size: 18px;
            font-weight: 800;

            cursor: pointer;

            box-shadow: 0 15px 30px rgba(37, 99, 235, .30);

            transition: transform .25s ease, box-shadow .25s ease, filter .25s ease;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            filter: brightness(1.05);
            box-shadow: 0 18px 36px rgba(37, 99, 235, .38);
        }

        .submit-btn:active {
            transform: scale(.98);
        }

        /* ================= FOOTER ================= */

        .auth-footer {
            text-align: center;
            margin-top: 26px;
            color: #475569;
            font-size: 16px;
            font-weight: 500;
        }

        .auth-footer a {
            color: #1d4ed8;
            font-weight: 800;
            text-decoration: none;
        }

        .auth-footer a:hover { text-decoration: underline; }

        /* ================= RESPONSIVE ================= */

        @media (max-width: 900px) {

            .auth-card {
                width: min(100%, calc(100vw - 24px));
                padding: 48px 34px 36px;
                border-radius: 28px;
            }
        }

        @media (max-width: 767px) {

            .auth-card {
                padding: 42px 24px 32px;
                border-radius: 26px;
            }

            .close-btn {
                top: 16px;
                right: 16px;
            }

            .auth-header { margin-bottom: 26px; }

            .auth-header h1 { font-size: 28px; }

            .auth-header p { font-size: 14.5px; }

            .form-row {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .form-input {
                height: 54px;
            }

            .submit-btn {
                height: 56px;
                font-size: 17px;
            }
        }

        @media (max-width: 420px) {

            .auth-card {
                padding: 34px 18px 26px;
                border-radius: 22px;
            }

            .auth-header h1 { font-size: 24px; }
        }
    </style>
</head>

<body>

    <div class="glow-one"></div>
    <div class="glow-two"></div>

    <div class="auth-wrapper" id="auth-wrapper">

        <div class="auth-card">

            <!-- Close -->
            <a href="{{ route('guru.home') }}" class="close-btn" aria-label="Tutup">
                <i data-lucide="x"></i>
            </a>

            <!-- Header -->
            <div class="auth-header">

                <h1>Buat Akun Guru</h1>

                <p>
                    Daftarkan akun guru untuk mulai mengelola pembelajaran di
                    <span class="brand">Konekta</span>.
                </p>

            </div>

            <!-- Error -->
            @if($errors->any())
                <div class="alert-error">
                    {{ $errors->first() }}
                </div>
            @endif

            <!-- Form -->
            <form action="{{ route('guru.register.submit') }}" method="POST">

                @csrf

                <!-- Nama -->
                <div class="form-group">

                    <label class="form-label">Nama Lengkap</label>

                    <div class="input-wrapper">

                        <div class="input-icon"><i data-lucide="user"></i></div>

                        <input
                            type="text"
                            name="name"
                            class="form-input"
                            value="{{ old('name') }}"
                            placeholder="Masukkan nama lengkap"
                            required
                            autofocus
                        >

                    </div>

                </div>

                <!-- Email -->
                <div class="form-group">

                    <label class="form-label">Email</label>

                    <div class="input-wrapper">

                        <div class="input-icon"><i data-lucide="mail"></i></div>

                        <input
                            type="email"
                            name="email"
                            class="form-input"
                            value="{{ old('email') }}"
                            placeholder="Masukkan email atau username"
                            required
                        >

                    </div>

                </div>

                <!-- Password -->
                <div class="form-row">

                    <div class="form-group">

                        <label class="form-label">Password</label>

                        <div class="input-wrapper">

                            <div class="input-icon"><i data-lucide="lock"></i></div>

                            <input
                                type="password"
                                name="password"
                                id="password"
                                class="form-input"
                                placeholder="Password"
                                required
                                style="padding-right:46px;"
                            >

                            <button
                                type="button"
                                class="password-toggle"
                                onclick="togglePassword('password', 'eyePassword')"
                            >
                                <i data-lucide="eye" id="eyePassword"></i>
                            </button>

                        </div>

                    </div>

                    <!-- Ulangi -->
                    <div class="form-group">

                        <label class="form-label">Ulangi</label>

                        <div class="input-wrapper">

                            <div class="input-icon"><i data-lucide="lock"></i></div>

                            <input
                                type="password"
                                name="password_confirmation"
                                id="passwordConfirmation"
                                class="form-input"
                                placeholder="Ulangi password"
                                required
                                style="padding-right:46px;"
                            >

                            <button
                                type="button"
                                class="password-toggle"
                                onclick="togglePassword('passwordConfirmation', 'eyeConfirmation')"
                            >
                                <i data-lucide="eye" id="eyeConfirmation"></i>
                            </button>

                        </div>

                    </div>

                </div>

                <!-- Submit -->
                <button type="submit" class="submit-btn">
                    Daftar
                </button>

            </form>

            <!-- Login -->
            <div class="auth-footer">
                Sudah punya akun?
                <a href="{{ route('guru.login') }}">Masuk di sini</a>
            </div>

        </div>

    </div>

    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
<script>
        if (window.lucide) { lucide.createIcons(); }

        function togglePassword(inputId, iconId) {

            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);

            if (input.type === 'password') {
                input.type = 'text';
                icon.setAttribute('data-lucide', 'eye-off');
            } else {
                input.type = 'password';
                icon.setAttribute('data-lucide', 'eye');
            }

            if (window.lucide) { lucide.createIcons(); }
        }

        /* ================= KLIK DI LUAR CARD -> KEMBALI KE BERANDA ================= */

        const authWrapper = document.getElementById('auth-wrapper');

        if (authWrapper) {

            authWrapper.addEventListener('click', function (event) {

                if (event.target === authWrapper) {

                    window.location.href = "{{ route('guru.home') }}";

                }

            });

        }
    </script>

</body>
</html>