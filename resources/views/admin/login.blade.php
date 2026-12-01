<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TellHer | Admin Central Console</title>

    <link rel="icon" type="image/jpeg" href="{{ asset('tellher-logo.jpeg') }}?v=2">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700&family=Newsreader:wght@400&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            background: #FAF8F5;
            font-family: 'Manrope', sans-serif;
            color: #454443;
            display: flex;
            justify-content: center;
        }

        .page {
            width: 100%;
            max-width: 1280px;
            padding: 92px 24px 45px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .container {
            width: 100%;
            max-width: 460px;
        }

        /* Header */

        .gateway-header {
            width: 100%;
            padding-bottom: 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .gateway-label {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #8E8680;
            font-size: 11px;
            font-weight: 500;
            line-height: 16.5px;
            letter-spacing: 0.55px;
            text-transform: uppercase;
        }

        .shield-icon {
            width: 11px;
            height: 14px;
            color: #C58F96;
            flex-shrink: 0;
        }

        .ssl-status {
            padding: 4px 12px;
            display: flex;
            align-items: center;
            gap: 6px;
            border-radius: 999px;
            background: rgba(242, 237, 231, 0.7);
            outline: 1px solid rgba(234, 229, 222, 0.6);
            color: #454443;
            font-size: 11px;
            font-weight: 500;
            line-height: 16.5px;
        }

        .status-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #C58F96;
        }

        /* Login card */

        .login-card {
            width: 100%;
            background: #FFFFFF;
            border: 1px solid #EAE5DE;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(69, 68, 67, 0.06);
        }

        .card-content {
            padding: 40px;
        }

        .intro {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        /* Logo TellHer */
        .logo-symbol {
            width: 72px;
            height: 72px;
            margin-bottom: 16px;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            border-radius: 50%;
            background: #FAF0F1;
            border: 1px solid rgba(197, 143, 150, 0.3);
        }

        .logo-symbol img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            padding: 5px;
        }

        .brand-name {
            font-family: 'Newsreader', serif;
            font-size: 32px;
            font-weight: 400;
            line-height: 40px;
            color: #454443;
        }

        .brand-subtitle {
            padding-top: 4px;
            color: #8E8680;
            font-size: 12px;
            font-weight: 500;
            line-height: 18px;
            letter-spacing: 2.4px;
            text-transform: uppercase;
        }

        .description {
            max-width: 340px;
            padding-top: 10px;
            color: #716B66;
            font-size: 14px;
            font-weight: 400;
            line-height: 22.75px;
        }

        .divider {
            height: 1px;
            margin: 28px 0;
            background: #EAE5DE;
        }

        /* Form */

        .login-form {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .form-group {
            width: 100%;
        }

        .label-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }

        .form-label {
            color: #454443;
            font-size: 12px;
            font-weight: 600;
            line-height: 16px;
        }

        .label-note {
            color: #8E8680;
            font-size: 10px;
            font-weight: 500;
            line-height: 15px;
            letter-spacing: 1px;
            text-transform: uppercase;
            text-align: right;
        }

        .input-wrapper {
            position: relative;
            margin-top: 6px;
        }

        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            width: 17px;
            height: 17px;
            color: #8E8680;
            pointer-events: none;
        }

        .form-input {
            width: 100%;
            height: 43px;
            padding: 10px 16px 10px 44px;
            border: 1px solid #EAE5DE;
            border-radius: 12px;
            background: #FFFFFF;
            color: #454443;
            font-family: 'Manrope', sans-serif;
            font-size: 14px;
            outline: none;
            transition: border-color 0.2s;
        }

        .form-input::placeholder {
            color: rgba(142, 134, 128, 0.6);
        }

        .form-input:focus {
            border-color: #C58F96;
        }

        .password-input {
            padding-right: 44px;
        }

        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            padding: 4px;
            border: none;
            background: transparent;
            color: #8E8680;
            cursor: pointer;
            display: flex;
            align-items: center;
        }

        .toggle-password svg {
            width: 18px;
            height: 18px;
        }

        /* Remember and forgot password */

        .form-options {
            padding-top: 4px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }

        .remember-option {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #716B66;
            font-size: 12px;
            line-height: 16px;
            cursor: pointer;
        }

        .remember-option input {
            width: 16px;
            height: 16px;
            margin: 0;
            accent-color: #C58F96;
            cursor: pointer;
        }

        .forgot-password {
            color: #C58F96;
            font-size: 12px;
            line-height: 16px;
            text-decoration: underline;
            white-space: nowrap;
        }

        /* Login button */

        .login-button {
            width: 100%;
            min-height: 44px;
            padding: 12px 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            border: none;
            border-radius: 12px;
            background: #454443;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
            color: #FFFFFF;
            font-family: 'Manrope', sans-serif;
            font-size: 14px;
            font-weight: 600;
            line-height: 20px;
            letter-spacing: 0.35px;
            cursor: pointer;
            transition: background 0.2s;
        }

        .login-button:hover {
            background: #343332;
        }

        .login-button svg {
            width: 16px;
            height: 16px;
        }

        .error-message {
            padding: 10px 12px;
            border: 1px solid #F0D1D4;
            border-radius: 8px;
            background: #FFF7F7;
            color: #B45F68;
            font-size: 12px;
            line-height: 18px;
        }

        /* Card footer */

        .card-footer {
            min-height: 58px;
            padding: 20px 30px 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            border-top: 1px solid #EAE5DE;
            background: #F8F5F1;
        }

        .footer-badge {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #716B66;
            font-size: 11px;
            font-weight: 500;
            line-height: 16.5px;
            white-space: nowrap;
        }

        .footer-badge svg {
            width: 13px;
            height: 15px;
            flex-shrink: 0;
        }

        .footer-divider {
            width: 1px;
            height: 14px;
            background: #EAE5DE;
            flex-shrink: 0;
        }

        /* Security information */

        .security-info {
            max-width: 420px;
            padding-top: 32px;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .security-title {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            color: #8E8680;
            font-size: 11px;
            font-weight: 600;
            line-height: 16.5px;
            letter-spacing: 0.55px;
            text-transform: uppercase;
        }

        .security-title svg {
            width: 13px;
            height: 15px;
            color: #C58F96;
        }

        .security-description {
            padding-top: 5px;
            color: #8E8680;
            font-size: 11px;
            font-weight: 400;
            line-height: 17.88px;
        }

        /* System status */

        .system-status {
            margin-top: 24px;
            padding: 6px 14px;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            border-radius: 999px;
            background: rgba(242, 237, 231, 0.8);
            outline: 1px solid rgba(234, 229, 222, 0.7);
            color: #454443;
            font-size: 12px;
            font-weight: 500;
            line-height: 16px;
        }

        .system-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #7F8E7E;
        }

        .system-version {
            color: #8E8680;
            font-weight: 400;
        }

        .system-separator {
            color: rgba(142, 134, 128, 0.4);
        }

        @media (max-width: 520px) {
            .page {
                padding: 35px 16px;
            }

            .card-content {
                padding: 28px 24px;
            }

            .card-footer {
                padding: 16px 18px;
                gap: 8px;
            }

            .footer-badge {
                gap: 5px;
                font-size: 9px;
            }

            .description br,
            .security-description br {
                display: none;
            }

            .form-options {
                flex-wrap: wrap;
            }
        }
    </style>
</head>

<body>
<div class="page">
    <div class="container">

        <!-- Header -->
        <div class="gateway-header">
            <div class="gateway-label">
                <svg class="shield-icon" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2L3 6V11C3 16.55 6.84 21.74 12 23C17.16 21.74 21 16.55 21 11V6L12 2Z"/>
                </svg>
                <span>Clinical Gateway</span>
            </div>

            <div class="ssl-status">
                <span class="status-dot"></span>
                <span>SSL E2EE Active</span>
            </div>
        </div>

        <!-- Login Card -->
        <div class="login-card">
            <div class="card-content">

                <!-- Intro -->
                <div class="intro">
                    <div class="logo-symbol">
                        <img src="{{ asset('tellher-logo.jpeg') }}" alt="Logo TellHer">
                    </div>

                    <div class="brand-name">TellHer</div>

                    <div class="brand-subtitle">
                        Admin Central Console
                    </div>

                    <div class="description">
                        Portal Masuk Administrator — Kelola ekosistem tata<br>
                        kelola dan analitik kesehatan wanita TellHer.
                    </div>
                </div>

                <div class="divider"></div>

                <!-- Login Form -->
                <form
                    class="login-form"
                    action="{{ route('admin.login.process') }}"
                    method="POST"
                >
                    @csrf

                    @if ($errors->any())
                        <div class="error-message">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <!-- Email -->
                    <div class="form-group">
                        <div class="label-row">
                            <label class="form-label" for="email">
                                Email Administrator
                            </label>

                            <span class="label-note">
                                Kredensial Resmi
                            </span>
                        </div>

                        <div class="input-wrapper">
                            <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <rect x="3" y="5" width="18" height="14" rx="2"/>
                                <path d="M3 7L12 13L21 7"/>
                            </svg>

                            <input
                                class="form-input"
                                type="email"
                                id="email"
                                name="email"
                                placeholder="admin@tellher.health"
                                value="{{ old('email') }}"
                                autocomplete="username"
                                required
                            >
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="form-group">
                        <div class="label-row">
                            <label class="form-label" for="password">
                                Kata Sandi
                            </label>

                            <span class="label-note">
                                Enkripsi 256-Bit
                            </span>
                        </div>

                        <div class="input-wrapper">
                            <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <rect x="5" y="10" width="14" height="11" rx="2"/>
                                <path d="M8 10V7a4 4 0 0 1 8 0v3"/>
                                <circle cx="12" cy="15" r="1"/>
                            </svg>

                            <input
                                class="form-input password-input"
                                type="password"
                                id="password"
                                name="password"
                                placeholder="••••••••••••"
                                autocomplete="current-password"
                                required
                            >

                            <button
                                class="toggle-password"
                                type="button"
                                id="togglePassword"
                                aria-label="Tampilkan kata sandi"
                            >
                                <svg id="eyeIcon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="M2 12S5.5 5 12 5S22 12 22 12S18.5 19 12 19S2 12 2 12Z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Remember and Forgot -->
                    <div class="form-options">
                        <label class="remember-option">
                            <input type="checkbox" name="remember" value="1">
                            <span>Ingat saya di perangkat ini</span>
                        </label>

                        <span class="forgot-password">
                            Lupa kata sandi?
                        </span>
                    </div>

                    <!-- Submit -->
                    <button class="login-button" type="submit">
                        <span>Masuk ke Dashboard</span>

                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M5 12H19"/>
                            <path d="M12 5L19 12L12 19"/>
                        </svg>
                    </button>
                </form>
            </div>

            <!-- Card Footer -->
            <div class="card-footer">
                <div class="footer-badge">
                    <svg viewBox="0 0 24 24" fill="none" stroke="#C58F96" stroke-width="1.8">
                        <path d="M12 2L4 5V11C4 16 7.5 20 12 22C16.5 20 20 16 20 11V5L12 2Z"/>
                        <path d="M9 12L11 14L15 10"/>
                    </svg>
                    <span>HIPAA Compliant</span>
                </div>

                <div class="footer-divider"></div>

                <div class="footer-badge">
                    <svg viewBox="0 0 24 24" fill="none" stroke="#7F8E7E" stroke-width="1.8">
                        <path d="M12 2L4 5V11C4 16 7.5 20 12 22C16.5 20 20 16 20 11V5L12 2Z"/>
                    </svg>
                    <span>GDPR Protected</span>
                </div>

                <div class="footer-divider"></div>

                <div class="footer-badge">
                    <svg viewBox="0 0 24 24" fill="none" stroke="#C58F96" stroke-width="1.8">
                        <path d="M12 2C7 2 4 6 4 11V14"/>
                        <path d="M8 22V13C8 10 9.5 8 12 8S16 10 16 13V18"/>
                        <path d="M12 13V22"/>
                        <path d="M20 12V15C20 19 17 22 14 22"/>
                    </svg>
                    <span>2FA Ready</span>
                </div>
            </div>
        </div>

        <!-- Security Information -->
        <div class="security-info">
            <div class="security-title">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <rect x="5" y="10" width="14" height="11" rx="2"/>
                    <path d="M8 10V7a4 4 0 0 1 8 0v3"/>
                    <circle cx="12" cy="15" r="1"/>
                </svg>

                <span>Akses Terotorisasi Terbatas</span>
            </div>

            <div class="security-description">
                Dilindungi oleh Enkripsi End-to-End & Standar Kepatuhan Medis HIPAA/GDPR.<br>
                Sistem ini ditujukan khusus staf medis & teknis berwenang TellHer Health<br>
                System. Akses tidak sah akan dicatat dan ditindaklanjuti.
            </div>
        </div>

        <!-- System Status -->
        <div class="system-status">
            <span class="system-dot"></span>
            <span>Semua Layanan Operasional</span>
            <span class="system-separator">•</span>
            <span class="system-version">v2.4.0-prod</span>
        </div>

    </div>
</div>

<script>
    const passwordInput = document.getElementById('password');
    const togglePassword = document.getElementById('togglePassword');

    togglePassword.addEventListener('click', function () {
        const isPassword = passwordInput.type === 'password';

        passwordInput.type = isPassword ? 'text' : 'password';

        this.setAttribute(
            'aria-label',
            isPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'
        );
    });
</script>

</body>
</html>
