<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Login InoMitha - Sistem Informasi IntanMitha Collection">
    <title>Login | InoMitha</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=2">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/inomitha.css') }}?v={{ filemtime(public_path('css/inomitha.css')) }}">

    <style>
        body.im-login-body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 28px;
            position: relative;
            overflow-x: hidden;
            background:
                radial-gradient(circle at 12% 16%, rgba(189, 102, 136, 0.28), transparent 36%),
                radial-gradient(circle at 88% 84%, rgba(20, 184, 166, 0.20), transparent 38%),
                radial-gradient(circle at 82% 14%, rgba(226, 170, 75, 0.24), transparent 32%),
                radial-gradient(circle at 18% 88%, rgba(143, 70, 103, 0.20), transparent 34%),
                linear-gradient(145deg, #fbf0f5 0%, #f6e7f0 50%, #f1f5f8 100%);
        }

        .im-login-pattern {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 0;
            background-image:
                url("data:image/svg+xml,%3Csvg width='56' height='56' viewBox='0 0 56 56' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' stroke='%238f4667' stroke-opacity='0.09' stroke-width='1.1'%3E%3Cpath d='M28 6L50 28L28 50L6 28Z'/%3E%3Ccircle cx='28' cy='28' r='4'/%3E%3C/g%3E%3C/svg%3E");
        }

        .im-login-orb {
            position: fixed;
            border-radius: 50%;
            pointer-events: none;
            z-index: 1;
            filter: blur(18px);
        }

        .im-login-orb-1 {
            width: 260px;
            height: 260px;
            top: -80px;
            left: 5%;
            background: rgba(189, 102, 136, 0.24);
        }

        .im-login-orb-2 {
            width: 240px;
            height: 240px;
            bottom: -70px;
            right: 6%;
            background: rgba(226, 170, 75, 0.22);
        }

        .im-login-shell {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 1120px;
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1.05fr);
            border-radius: 28px;
            overflow: hidden;
            background: linear-gradient(160deg, #ffffff 0%, #fdf6fa 100%);
            border: 1px solid rgba(255, 255, 255, 0.95);
            box-shadow: 0 32px 86px rgba(94, 36, 65, 0.24), 0 0 0 1px rgba(189, 102, 136, 0.16);
            animation: imLoginFadeUp 0.45s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        @keyframes imLoginFadeUp {
            from {
                opacity: 0;
                transform: translateY(16px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Brand Panel */
        .im-login-brand {
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 32px;
            padding: 48px 46px;
            color: #ffffff;
            background:
                radial-gradient(circle at 85% 15%, rgba(201, 146, 59, 0.28), transparent 34%),
                radial-gradient(circle at 10% 90%, rgba(15, 118, 110, 0.28), transparent 40%),
                linear-gradient(155deg, #28111f 0%, #5a1d3c 52%, #7e3056 100%);
        }

        .im-login-brand::before {
            content: "";
            position: absolute;
            width: 320px;
            height: 320px;
            top: -140px;
            right: -120px;
            border: 42px solid rgba(255, 255, 255, 0.05);
            border-radius: 50%;
            pointer-events: none;
        }

        .im-login-brand::after {
            content: "";
            position: absolute;
            width: 240px;
            height: 240px;
            bottom: -110px;
            left: -90px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.05);
            pointer-events: none;
        }

        .im-login-brand-top,
        .im-login-brand-bottom {
            position: relative;
            z-index: 2;
        }

        .im-login-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 26px;
            padding: 8px 14px;
            border-radius: var(--im-radius-pill);
            border: 1px solid rgba(255, 255, 255, 0.22);
            background: rgba(255, 255, 255, 0.1);
            font-size: 0.875rem;
            font-weight: 700;
            color: #fceef4;
        }

        .im-login-pill-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #f5d598;
            box-shadow: 0 0 0 4px rgba(245, 213, 152, 0.22);
        }

        .im-login-brand-head {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 20px;
        }

        .im-login-brand-head h1 {
            font-size: 2.25rem;
            font-weight: 800;
            letter-spacing: -0.025em;
            line-height: 1.15;
            color: #ffffff;
        }

        .im-login-store {
            margin-top: 4px;
            font-size: 1rem;
            font-weight: 600;
            color: #f3d69c;
        }

        .im-login-desc {
            margin-bottom: 28px;
            color: #f3e4ec;
            font-size: 1rem;
            line-height: 1.7;
        }

        .im-login-features {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .im-login-feature {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            border-radius: 14px;
            border: 1px solid rgba(255, 255, 255, 0.12);
            background: rgba(255, 255, 255, 0.08);
            font-size: 0.9375rem;
            font-weight: 500;
            color: #ffffff;
        }

        .im-login-feature-icon {
            width: 32px;
            height: 32px;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            background: rgba(245, 213, 152, 0.18);
            color: #f5d598;
        }

        .im-login-brand-bottom {
            display: flex;
            align-items: center;
            gap: 10px;
            padding-top: 18px;
            border-top: 1px solid rgba(255, 255, 255, 0.14);
            color: #e9d4de;
            font-size: 0.9375rem;
            font-weight: 500;
        }

        .im-status-dot {
            width: 9px;
            height: 9px;
            border-radius: 50%;
            background: #34d399;
            box-shadow: 0 0 0 4px rgba(52, 211, 153, 0.22);
        }

        /* Form Panel */
        .im-login-form-panel {
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 50px 48px;
            background:
                radial-gradient(circle at 95% 8%, rgba(226, 170, 75, 0.10), transparent 35%),
                radial-gradient(circle at 8% 92%, rgba(189, 102, 136, 0.09), transparent 35%),
                linear-gradient(165deg, #ffffff 0%, #fdf5f9 100%);
        }

        .im-login-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 10px;
            color: var(--im-primary);
            font-size: 0.875rem;
            font-weight: 800;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }

        .im-login-form-panel h2 {
            margin-bottom: 10px;
            color: var(--im-text);
            font-size: clamp(1.625rem, 2.2vw, 1.95rem);
            font-weight: 800;
            letter-spacing: -0.02em;
            line-height: 1.25;
        }

        .im-login-subtitle {
            margin-bottom: 28px;
            color: var(--im-text-muted);
            font-size: 1rem;
            line-height: 1.6;
        }

        .im-login-alert {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 22px;
            padding: 14px 16px;
            border-radius: 12px;
            font-size: 0.9375rem;
            font-weight: 600;
        }

        .im-login-alert-success {
            background: var(--im-success-bg);
            border: 1px solid var(--im-success-border);
            color: var(--im-success);
        }

        .im-login-alert-error {
            background: var(--im-danger-bg);
            border: 1px solid var(--im-danger-border);
            color: var(--im-danger);
        }

        .im-login-group {
            margin-bottom: 20px;
        }

        .im-login-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--im-text);
            font-size: 0.9375rem;
            font-weight: 700;
        }

        .im-login-input-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }

        .im-login-input-icon {
            position: absolute;
            left: 16px;
            color: var(--im-text-muted);
            pointer-events: none;
            display: flex;
            align-items: center;
        }

        .im-login-input {
            width: 100%;
            height: 52px;
            padding: 12px 48px 12px 46px;
            border: 1.5px solid var(--im-border-strong);
            border-radius: 13px;
            background: var(--im-surface-alt);
            color: var(--im-text);
            font-size: 1rem;
            transition: border-color var(--im-transition), box-shadow var(--im-transition), background var(--im-transition);
        }

        .im-login-input:focus {
            outline: none;
            background: #ffffff;
            border-color: var(--im-primary);
            box-shadow: 0 0 0 4px rgba(107, 36, 71, 0.12);
        }

        .im-password-toggle {
            position: absolute;
            right: 12px;
            width: 36px;
            height: 36px;
            border: none;
            border-radius: 9px;
            background: transparent;
            color: var(--im-text-muted);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background var(--im-transition), color var(--im-transition);
        }

        .im-password-toggle:hover {
            background: var(--im-primary-light);
            color: var(--im-primary);
        }

        .eye-hidden {
            display: none;
        }

        .im-login-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin: 6px 0 26px;
        }

        .im-remember {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: var(--im-text-secondary);
            font-size: 0.9375rem;
            font-weight: 600;
            cursor: pointer;
        }

        .im-remember input[type="checkbox"] {
            width: 18px;
            height: 18px;
            accent-color: var(--im-primary);
            cursor: pointer;
        }

        .im-secure-tag {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: var(--im-teal);
            font-size: 0.875rem;
            font-weight: 700;
        }

        .im-login-submit {
            position: relative;
            overflow: hidden;
            width: 100%;
            height: 54px;
            border: none;
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            color: #ffffff;
            background: linear-gradient(135deg, var(--im-primary) 0%, var(--im-primary-soft) 100%);
            box-shadow: 0 12px 28px rgba(143, 70, 103, 0.34), 0 0 0 1px rgba(245, 213, 152, 0.25);
            font-size: 1.0625rem;
            font-weight: 700;
            cursor: pointer;
            transition: transform var(--im-transition), box-shadow var(--im-transition), background var(--im-transition);
        }

        .im-login-submit::after {
            content: "";
            position: absolute;
            top: 0;
            left: -120%;
            width: 65%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.32), transparent);
            transform: skewX(-20deg);
            transition: left 0.55s ease;
            pointer-events: none;
        }

        .im-login-submit:hover::after {
            left: 140%;
        }

        .im-login-submit:hover {
            transform: translateY(-2px);
            background: linear-gradient(135deg, var(--im-primary-dark) 0%, var(--im-primary) 100%);
            box-shadow: 0 14px 30px rgba(107, 36, 71, 0.34);
        }

        .im-login-submit:disabled {
            opacity: 0.78;
            cursor: wait;
            transform: none;
        }

        .im-login-spinner {
            display: none;
            width: 18px;
            height: 18px;
            border: 2.5px solid rgba(255, 255, 255, 0.35);
            border-top-color: #ffffff;
            border-radius: 50%;
            animation: imSpin 0.75s linear infinite;
        }

        .im-login-submit.loading .im-login-spinner {
            display: inline-block;
        }

        @keyframes imSpin {
            to { transform: rotate(360deg); }
        }

        .im-login-footer {
            margin-top: 28px;
            padding-top: 20px;
            border-top: 1px solid var(--im-border);
            text-align: center;
            color: var(--im-text-muted);
            font-size: 0.875rem;
        }

        @media (max-width: 920px) {
            .im-login-shell {
                grid-template-columns: 1fr;
                max-width: 580px;
            }

            .im-login-brand {
                padding: 34px 32px;
            }

            .im-login-features,
            .im-login-brand-bottom {
                display: none;
            }

            .im-login-form-panel {
                padding: 38px 32px;
            }
        }

        @media (max-width: 520px) {
            body.im-login-body {
                padding: 14px;
            }

            .im-login-brand,
            .im-login-form-panel {
                padding: 28px 22px;
            }

            .im-login-options {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body class="im-login-body">

    <div class="im-login-pattern" aria-hidden="true"></div>
    <div class="im-login-orb im-login-orb-1" aria-hidden="true"></div>
    <div class="im-login-orb im-login-orb-2" aria-hidden="true"></div>

    <main class="im-login-shell">

        {{-- BRAND / INFORMATION PANEL --}}
        <section class="im-login-brand">
            <div class="im-login-brand-top">
                <div class="im-login-pill">
                    <span class="im-login-pill-dot"></span>
                    Integrated Business System
                </div>

                <div class="im-login-brand-head">
                    <x-brand-logo size="54" />
                    <div>
                        <h1>InoMitha</h1>
                        <p class="im-login-store">IntanMitha Collection</p>
                    </div>
                </div>

                <p class="im-login-desc">
                    Sistem informasi bisnis terintegrasi untuk mengelola pelanggan,
                    transaksi penjualan, persediaan produk, laporan, serta analisis
                    bisnis berbasis kecerdasan buatan.
                </p>

                <div class="im-login-features">
                    <div class="im-login-feature">
                        <span class="im-login-feature-icon">
                            <x-icon name="users" size="18" />
                        </span>
                        <span>Manajemen pelanggan &amp; riwayat transaksi</span>
                    </div>

                    <div class="im-login-feature">
                        <span class="im-login-feature-icon">
                            <x-icon name="shopping-bag" size="18" />
                        </span>
                        <span>Penjualan &amp; persediaan stok terintegrasi</span>
                    </div>

                    <div class="im-login-feature">
                        <span class="im-login-feature-icon">
                            <x-icon name="bar-chart-3" size="18" />
                        </span>
                        <span>Laporan &amp; ringkasan performa real-time</span>
                    </div>

                    <div class="im-login-feature">
                        <span class="im-login-feature-icon">
                            <x-icon name="sparkles" size="18" />
                        </span>
                        <span>AI Business Assistant dengan Gemini</span>
                    </div>
                </div>
            </div>

            <div class="im-login-brand-bottom">
                <span class="im-status-dot"></span>
                <span>Sistem InoMitha siap digunakan (Admin &amp; Petugas)</span>
            </div>
        </section>

        {{-- LOGIN FORM --}}
        <section class="im-login-form-panel">
            <div>
                <div class="im-login-eyebrow">
                    <x-icon name="shield-check" size="17" />
                    <span>Akses Terproteksi</span>
                </div>

                <h2>Selamat Datang Kembali</h2>

                <p class="im-login-subtitle">
                    Masuk menggunakan akun Admin atau Petugas untuk mengelola
                    operasional IntanMitha Collection.
                </p>
            </div>

            @if (session('success'))
                <div class="im-login-alert im-login-alert-success">
                    <x-icon name="check-circle-2" size="20" />
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="im-login-alert im-login-alert-error">
                    <x-icon name="alert-circle" size="20" />
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form action="{{ route('login.process') }}" method="POST" id="loginForm">
                @csrf

                <div class="im-login-group">
                    <label for="email">Alamat Email</label>
                    <div class="im-login-input-wrap">
                        <span class="im-login-input-icon">
                            <x-icon name="mail" size="19" />
                        </span>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="im-login-input"
                            placeholder="nama@inomitha.com"
                            value="{{ old('email') }}"
                            autocomplete="email"
                            required
                            autofocus
                        >
                    </div>
                </div>

                <div class="im-login-group">
                    <label for="password">Password</label>
                    <div class="im-login-input-wrap">
                        <span class="im-login-input-icon">
                            <x-icon name="lock" size="19" />
                        </span>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="im-login-input"
                            placeholder="Masukkan password Anda"
                            autocomplete="current-password"
                            required
                        >
                        <button
                            type="button"
                            class="im-password-toggle"
                            id="passwordToggle"
                            aria-label="Tampilkan password"
                            aria-pressed="false"
                            title="Tampilkan password"
                        >
                            <span id="eyeOpen">
                                <x-icon name="eye" size="19" />
                            </span>
                            <span id="eyeClosed" class="eye-hidden">
                                <x-icon name="eye-off" size="19" />
                            </span>
                        </button>
                    </div>
                </div>

                <div class="im-login-options">
                    <label class="im-remember">
                        <input
                            type="checkbox"
                            name="remember"
                            value="1"
                            {{ old('remember') ? 'checked' : '' }}
                        >
                        <span>Ingat saya</span>
                    </label>

                    <span class="im-secure-tag">
                        <x-icon name="shield-check" size="17" />
                        <span>Koneksi Aman</span>
                    </span>
                </div>

                <button type="submit" class="im-login-submit" id="loginButton">
                    <span class="im-login-spinner" id="loginSpinner"></span>
                    <span id="loginButtonText">Masuk ke InoMitha</span>
                    <x-icon name="arrow-right" size="19" />
                </button>
            </form>

            <p class="im-login-footer">
                &copy; {{ date('Y') }} <strong>InoMitha</strong> &middot; IntanMitha Collection Management System
            </p>
        </section>

    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const passwordInput = document.getElementById('password');
            const passwordToggle = document.getElementById('passwordToggle');
            const eyeOpen = document.getElementById('eyeOpen');
            const eyeClosed = document.getElementById('eyeClosed');

            if (passwordInput && passwordToggle && eyeOpen && eyeClosed) {
                passwordToggle.addEventListener('click', function () {
                    const isHidden = passwordInput.type === 'password';
                    passwordInput.type = isHidden ? 'text' : 'password';
                    eyeOpen.style.display = isHidden ? 'none' : 'inline-flex';
                    eyeClosed.style.display = isHidden ? 'inline-flex' : 'none';
                    passwordToggle.setAttribute('aria-label', isHidden ? 'Sembunyikan password' : 'Tampilkan password');
                    passwordToggle.setAttribute('title', isHidden ? 'Sembunyikan password' : 'Tampilkan password');
                    passwordToggle.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
                });
            }

            const loginForm = document.getElementById('loginForm');
            const loginButton = document.getElementById('loginButton');
            const loginButtonText = document.getElementById('loginButtonText');

            if (loginForm && loginButton && loginButtonText) {
                loginForm.addEventListener('submit', function () {
                    loginButton.disabled = true;
                    loginButton.classList.add('loading');
                    loginButtonText.textContent = 'Memverifikasi akun...';
                });
            }
        });
    </script>

</body>
</html>
