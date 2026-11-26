
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#101c3a">

    <title>Login | Sistem Informasi Kedisiplinan</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}?v=2">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #14213d;
            --navy-light: #1d3767;
            --blue: #315fad;
            --blue-light: #eaf1fc;
            --text: #1b2942;
            --muted: #71809a;
            --border: #e5ebf5;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            font-family: 'DM Sans', sans-serif;
            background: #f3f6fc;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 35px;
            color: var(--text);
        }

        .page-container {
            width: 100%;
            max-width: 1240px;
            min-height: 700px;
            display: grid;
            grid-template-columns: 1.05fr 0.95fr;
            background: #fff;
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 28px 90px rgba(20, 33, 61, 0.14), 0 4px 14px rgba(20, 33, 61, 0.04);
        }

        /* LEFT PANEL */

        .visual-panel {
            position: relative;
            overflow: hidden;
            background:
                radial-gradient(circle at 82% 12%, rgba(111, 151, 225, 0.30), transparent 34%),
                radial-gradient(circle at 15% 88%, rgba(48, 91, 157, 0.24), transparent 35%),
                linear-gradient(145deg, #14213d 0%, #1b3564 58%, #244b83 100%);
            padding: 50px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            color: #fff;
        }

        .visual-panel::before {
            content: "";
            position: absolute;
            width: 430px;
            height: 430px;
            border: 1px solid rgba(255,255,255,0.10);
            border-radius: 50%;
            top: 130px;
            left: -170px;
        }

        .visual-panel::after {
            content: "";
            position: absolute;
            width: 340px;
            height: 340px;
            border: 1px solid rgba(255,255,255,0.10);
            border-radius: 50%;
            bottom: -160px;
            right: -100px;
        }

        .brand {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .brand-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background: rgba(255,255,255,0.13);
            border: 1px solid rgba(255,255,255,0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 19px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .brand-name {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 0.2px;
        }

        .brand-subtitle {
            margin-top: 4px;
            font-size: 11px;
            color: #aabbdc;
        }

        .visual-content {
            position: relative;
            z-index: 2;
            margin-top: 40px;
            margin-bottom: 35px;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 13px;
            border-radius: 30px;
            background: rgba(255,255,255,0.10);
            border: 1px solid rgba(255,255,255,0.15);
            color: #d6e3ff;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
        }

        .eyebrow-dot {
            width: 7px;
            height: 7px;
            background: #69d6b1;
            border-radius: 50%;
        }

        .visual-content h1 {
            max-width: 440px;
            margin-top: 25px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: clamp(28px, 3vw, 39px);
            line-height: 1.3;
            font-weight: 800;
            letter-spacing: -1.5px;
        }

        .visual-content h1 span {
            color: #8fb2ff;
        }

        .visual-content > p {
            max-width: 390px;
            margin-top: 17px;
            color: #b5c4df;
            font-size: 13px;
            line-height: 1.9;
        }

        /* ILLUSTRATION */

        .illustration {
            position: relative;
            z-index: 2;
            height: 180px;
            margin-top: 25px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .illustration-card {
            width: 245px;
            padding: 22px;
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 16px;
            background: rgba(255,255,255,0.10);
            backdrop-filter: blur(10px);
            transform: rotate(-4deg);
            box-shadow: 0 15px 40px rgba(0,0,0,0.12);
        }

        .illustration-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 19px;
        }

        .illustration-top span {
            font-size: 10px;
            color: #dce7ff;
            font-weight: 600;
        }

        .illustration-icon {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: rgba(255,255,255,0.17);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
        }

        .illustration-number {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 29px;
            font-weight: 800;
            margin-bottom: 7px;
        }

        .illustration-line {
            height: 6px;
            margin-top: 10px;
            border-radius: 10px;
            background: rgba(255,255,255,0.18);
        }

        .illustration-line.short {
            width: 65%;
        }

        .floating-card {
            position: absolute;
            top: 0;
            right: 12%;
            width: 47px;
            height: 47px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
            background: rgba(255,255,255,0.13);
            border: 1px solid rgba(255,255,255,0.2);
            transform: rotate(10deg);
        }

        .panel-footer {
            position: relative;
            z-index: 2;
            padding-top: 20px;
            border-top: 1px solid rgba(255,255,255,0.15);
            color: #aabbdc;
            font-size: 11px;
            line-height: 1.8;
        }

        /* RIGHT PANEL */

        .form-panel {
            padding: 65px 55px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .mobile-brand {
            display: none;
        }

        .form-heading {
            margin-bottom: 35px;
        }

        .form-heading .small-label {
            margin-bottom: 13px;
            color: var(--blue);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .form-heading h2 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 29px;
            font-weight: 800;
            letter-spacing: -1px;
            color: var(--navy);
        }

        .form-heading p {
            margin-top: 10px;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
        }

        .alert-error {
            display: flex;
            gap: 10px;
            align-items: flex-start;
            padding: 13px 15px;
            margin-bottom: 23px;
            border-radius: 10px;
            background: #fff1f1;
            border: 1px solid #ffdada;
            color: #c33d3d;
            font-size: 12px;
            line-height: 1.6;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-group label {
            display: block;
            margin-bottom: 10px;
            color: #273650;
            font-size: 12px;
            font-weight: 700;
        }

        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            width: 18px;
            height: 18px;
            color: #8796ad;
            pointer-events: none;
        }

        .form-group input {
            width: 100%;
            height: 53px;
            padding: 0 48px;
            border: 1px solid var(--border);
            border-radius: 10px;
            outline: none;
            background: #fbfcfe;
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            transition: 0.25s;
        }

        .form-group input::placeholder {
            color: #a8b2c2;
        }

        .form-group input:focus {
            background: #fff;
            border-color: var(--blue);
            box-shadow: 0 0 0 4px rgba(49,95,173,0.10);
        }

        .form-group input.is-invalid {
            border-color: #e36b6b;
        }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 11px;
            transform: translateY(-50%);
            width: 36px;
            height: 36px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid transparent;
            border-radius: 10px;
            background: transparent;
            color: #8290a7;
            cursor: pointer;
            transition: color .2s ease, background .2s ease, border-color .2s ease;
        }

        .toggle-password:hover {
            color: var(--blue);
            background: var(--blue-light);
            border-color: rgba(50,105,219,.10);
        }

        .toggle-password:focus-visible {
            outline: 3px solid rgba(50,105,219,.20);
            outline-offset: 2px;
        }

        .toggle-password svg {
            width: 19px;
            height: 19px;
            display: block;
            stroke: currentColor;
        }

        .error-message {
            margin-top: 7px;
            color: #d14343;
            font-size: 11px;
        }

        .login-button {
            width: 100%;
            height: 53px;
            margin-top: 7px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(110deg, #376fce, #2856ad);
            color: white;
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 9px 22px rgba(49,95,173,0.22);
            transition: 0.25s;
        }

        .login-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 13px 26px rgba(49,95,173,0.28);
        }

        .login-button:active {
            transform: translateY(0);
        }

        .security-note {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            margin-top: 23px;
            color: #94a0b2;
            font-size: 10px;
        }

        .security-note svg {
            width: 14px;
            height: 14px;
            color: #6e9a87;
        }

        .form-footer {
            margin-top: 42px;
            padding-top: 19px;
            border-top: 1px solid #edf0f5;
            text-align: center;
            color: #a0aabb;
            font-size: 10px;
            line-height: 1.8;
        }

        .developer-credit {
            margin-top: 13px;
            padding-top: 12px;
            border-top: 1px solid #f0f2f7;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 3px;
        }

        .developer-credit span {
            color: #98a4b7;
            font-size: 9px;
            font-weight: 600;
            letter-spacing: .8px;
            text-transform: uppercase;
        }

        .developer-credit strong {
            color: var(--blue);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .15px;
        }

        /* RESPONSIVE */

        @media (max-width: 900px) {
            body {
                padding: 25px;
            }

            .page-container {
                max-width: 700px;
                grid-template-columns: 0.85fr 1fr;
            }

            .visual-panel {
                padding: 35px 28px;
            }

            .form-panel {
                padding: 50px 32px;
            }

            .visual-content h1 {
                font-size: 28px;
            }
        }

        @media (max-width: 650px) {
            body {
                padding: 16px;
                background: #fff;
            }

            .page-container {
                display: block;
                max-width: 430px;
                min-height: auto;
                border-radius: 0;
                box-shadow: none;
            }

            .visual-panel {
                display: none;
            }

            .form-panel {
                padding: 35px 10px;
            }

            .mobile-brand {
                display: flex;
                align-items: center;
                gap: 12px;
                margin-bottom: 55px;
            }

            .mobile-brand .brand-icon {
                background: var(--blue-light);
                color: var(--blue);
                border: none;
            }

            .mobile-brand .brand-name {
                color: var(--navy);
            }

            .mobile-brand .brand-subtitle {
                color: var(--muted);
            }

            .form-heading h2 {
                font-size: 26px;
            }

            .form-footer {
                margin-top: 45px;
            }
        }


        /* PREMIUM REFINEMENTS */
        .page-container {
            border: 1px solid rgba(255,255,255,.85);
        }

        .visual-panel {
            isolation: isolate;
        }

        .visual-panel::before,
        .visual-panel::after {
            pointer-events: none;
        }

        .brand-icon {
            background: rgba(255,255,255,.12);
            border-color: rgba(255,255,255,.24);
            box-shadow: inset 0 1px 0 rgba(255,255,255,.12);
        }

        .eyebrow {
            background: rgba(255,255,255,.08);
            backdrop-filter: blur(8px);
        }

        .illustration-card {
            background: linear-gradient(145deg, rgba(255,255,255,.15), rgba(255,255,255,.07));
            border-color: rgba(255,255,255,.22);
            box-shadow: 0 22px 48px rgba(5,15,35,.20), inset 0 1px 0 rgba(255,255,255,.10);
        }

        .form-panel {
            background: #fff;
        }

        .form-heading h2 {
            letter-spacing: -1.15px;
        }

        .form-group input {
            border-radius: 12px;
            background: #fbfcff;
        }

        .form-group input:focus {
            box-shadow: 0 0 0 4px rgba(49,95,173,.10);
        }

        .login-button {
            border-radius: 12px;
            letter-spacing: .1px;
        }

        .login-button:focus-visible,
        .toggle-password:focus-visible {
            outline: 3px solid rgba(111,151,225,.45);
            outline-offset: 3px;
        }

        @media (max-width: 650px) {
            body {
                background: #f3f6fc;
            }

            .page-container {
                border: 0;
                border-radius: 20px;
                box-shadow: 0 16px 45px rgba(20,33,61,.09);
            }

            .form-panel {
                padding: 34px 24px;
            }
        }

    </style>
</head>

<body>

    <main class="page-container">

        <!-- PANEL KIRI -->
        <section class="visual-panel">

            <header class="brand">
                <div class="brand-icon">67</div>

                <div>
                    <div class="brand-name">SMP NEGERI 67 BANDUNG</div>
                    <div class="brand-subtitle">Sistem Informasi Kedisiplinan</div>
                </div>
            </header>

            <div class="visual-content">

                <div class="eyebrow">
                    <span class="eyebrow-dot"></span>
                    STUDENT DISCIPLINE SYSTEM
                </div>

                <h1>
                    Membangun
                    <span>Kedisiplinan</span>
                    untuk Masa Depan.
                </h1>

                <p>
                    Platform informasi terpadu untuk membantu pengelolaan
                    laporan pelanggaran, pencatatan poin, serta pemantauan
                    kedisiplinan siswa secara lebih terstruktur.
                </p>

                <div class="illustration">

                    <div class="floating-card">✦</div>

                    <div class="illustration-card">

                        <div class="illustration-top">
                            <span>DISCIPLINE MANAGEMENT</span>
                            <div class="illustration-icon">▤</div>
                        </div>

                        <div class="illustration-number">67.</div>

                        <div class="illustration-line"></div>
                        <div class="illustration-line short"></div>

                    </div>

                </div>

            </div>

            <footer class="panel-footer">
                Sistem Informasi Kedisiplinan Siswa
                <br>
                SMP Negeri 67 Bandung
            </footer>

        </section>

        <!-- PANEL KANAN -->
        <section class="form-panel">

            <header class="mobile-brand">
                <div class="brand-icon">67</div>

                <div>
                    <div class="brand-name">SMP NEGERI 67 BANDUNG</div>
                    <div class="brand-subtitle">Sistem Informasi Kedisiplinan</div>
                </div>
            </header>

            <div class="form-heading">
                <div class="small-label">ACCOUNT ACCESS</div>

                <h2>Selamat Datang</h2>

                <p>
                    Masuk ke akun Anda untuk mengakses
                    Sistem Informasi Kedisiplinan Siswa.
                </p>
            </div>

            @if ($errors->any())
                <div class="alert-error">
                    <span>!</span>

                    <div>
                        {{ $errors->first() }}
                    </div>
                </div>
            @endif

            <form action="{{ route('login.process') }}" method="POST">
                @csrf

                <!-- USERNAME -->
                <div class="form-group">

                    <label for="username">Username</label>

                    <div class="input-wrapper">

                        <svg class="input-icon" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor"
                             stroke-width="1.8">
                            <circle cx="12" cy="8" r="4"/>
                            <path d="M5 21v-2a7 7 0 0 1 14 0v2"/>
                        </svg>

                        <input
                            type="text"
                            id="username"
                            name="username"
                            placeholder="Masukkan username Anda"
                            value="{{ old('username') }}"
                            autocomplete="username"
                            class="@error('username') is-invalid @enderror"
                            required
                            autofocus
                        >

                    </div>

                    @error('username')
                        <div class="error-message">{{ $message }}</div>
                    @enderror

                </div>

                <!-- PASSWORD -->
                <div class="form-group">

                    <label for="password">Password</label>

                    <div class="input-wrapper">

                        <svg class="input-icon" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor"
                             stroke-width="1.8">
                            <rect x="4" y="10" width="16" height="11" rx="2"/>
                            <path d="M8 10V7a4 4 0 0 1 8 0v3"/>
                        </svg>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Masukkan password Anda"
                            autocomplete="current-password"
                            class="@error('password') is-invalid @enderror"
                            required
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            id="togglePassword"
                            aria-label="Tampilkan password"
                            aria-pressed="false"
                            title="Tampilkan password"
                        >
                            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>

                    </div>

                    @error('password')
                        <div class="error-message">{{ $message }}</div>
                    @enderror

                </div>

                <button type="submit" class="login-button">
                    Masuk ke Sistem
                    <span aria-hidden="true"> →</span>
                </button>

            </form>

            <div class="security-note">

                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2">
                    <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"/>
                    <path d="m9 12 2 2 4-4"/>
                </svg>

                Akses sistem dilindungi dengan autentikasi akun.

            </div>

            <footer class="form-footer">
                &copy; {{ date('Y') }} SMP Negeri 67 Bandung.
                <br>
                Sistem Informasi Kedisiplinan Siswa.

                <div class="developer-credit">
                    <span>Designed &amp; Developed by</span>
                    <strong>Melannie Natasya Crystal</strong>
                </div>
            </footer>

        </section>

    </main>

    <script>
        const passwordInput = document.getElementById('password');
        const toggleButton = document.getElementById('togglePassword');

        toggleButton.addEventListener('click', function () {

            const isHidden = passwordInput.type === 'password';

            passwordInput.type = isHidden ? 'text' : 'password';

            toggleButton.innerHTML = isHidden
                ? `<svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                       <path d="M3 3l18 18"/>
                       <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                       <path d="M9.9 5.2A10.8 10.8 0 0 1 12 5c6.5 0 10 7 10 7a15.8 15.8 0 0 1-4 4.8"/>
                       <path d="M6.6 6.6C3.7 8.5 2 12 2 12s3.5 7 10 7c1.2 0 2.3-.2 3.3-.6"/>
                   </svg>`
                : `<svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                       <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/>
                       <circle cx="12" cy="12" r="3"/>
                   </svg>`;

            toggleButton.setAttribute(
                'aria-label',
                isHidden ? 'Sembunyikan password' : 'Tampilkan password'
            );
            toggleButton.setAttribute('title', isHidden ? 'Sembunyikan password' : 'Tampilkan password');
            toggleButton.setAttribute('aria-pressed', String(isHidden));

        });
    </script>

</body>
</html>
