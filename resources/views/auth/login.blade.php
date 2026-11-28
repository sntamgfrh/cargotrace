<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | CargoTrace</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            font-family: 'Inter', sans-serif;
            color: #f3f6fc;
            background:
                radial-gradient(circle at 15% 20%, rgba(67, 136, 255, 0.15), transparent 35%),
                radial-gradient(circle at 85% 80%, rgba(44, 201, 139, 0.08), transparent 30%),
                #080f1d;
            overflow-x: hidden;
        }

        /* KARTU LOGIN */

        .login-container {
            width: 100%;
            max-width: 1050px;
            min-height: 620px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            overflow: hidden;
            background: #111d30;
            border: 1px solid #24334b;
            border-radius: 22px;
            box-shadow: 0 25px 80px rgba(0, 0, 0, 0.35);
            animation: cardEntrance 1s cubic-bezier(.2,.8,.2,1) both;
        }

        @keyframes cardEntrance {
            from {
                opacity: 0;
                transform: translateY(35px) scale(.97);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        /* BAGIAN BANNER */

        .login-banner {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 55px 48px;
            overflow: hidden;
            background:
                linear-gradient(145deg, rgba(11, 20, 37, 0.9), rgba(22, 36, 58, 0.95));
        }

        .login-banner::before {
            content: "";
            position: absolute;
            width: 360px;
            height: 360px;
            right: -120px;
            top: 100px;
            border: 1px solid rgba(67, 136, 255, 0.2);
            border-radius: 50%;
            box-shadow:
                0 0 0 35px rgba(67, 136, 255, 0.035),
                0 0 0 70px rgba(67, 136, 255, 0.025);
            animation: ringRotate 25s linear infinite;
        }

        .login-banner::after {
            content: "";
            position: absolute;
            width: 180px;
            height: 180px;
            left: -90px;
            bottom: 60px;
            border: 1px solid rgba(44, 201, 139, .17);
            border-radius: 50%;
            animation: ringPulse 5s ease-in-out infinite;
        }

        @keyframes ringRotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        @keyframes ringPulse {
            0%, 100% {
                transform: scale(1);
                opacity: .35;
            }
            50% {
                transform: scale(1.2);
                opacity: .8;
            }
        }

        /* LOGO */

        .brand {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            gap: 13px;
            animation: slideDown .9s .2s both;
        }

        .brand-icon {
            width: 46px;
            height: 46px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 13px;
            background: #4388ff;
            color: white;
            font-size: 23px;
            font-weight: 800;
            animation:
                cargoFloat 3s ease-in-out infinite,
                cargoGlow 2.8s ease-in-out infinite;
            transform-origin: center;
        }

        @keyframes cargoFloat {
            0%, 100% {
                transform: translateY(0) rotate(0deg);
            }
            50% {
                transform: translateY(-8px) rotate(5deg);
            }
        }

        @keyframes cargoGlow {
            0%, 100% {
                box-shadow: 0 7px 18px rgba(67,136,255,.18);
            }
            50% {
                box-shadow: 0 12px 32px rgba(67,136,255,.55);
            }
        }

        .brand-name {
            font-size: 21px;
            font-weight: 800;
            letter-spacing: 0.5px;
            animation: textGlow 3s ease-in-out infinite;
        }

        .brand-caption {
            margin-top: 4px;
            color: #8b9bb2;
            font-size: 11px;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        @keyframes textGlow {
            0%, 100% { text-shadow: 0 0 0 transparent; }
            50% { text-shadow: 0 0 14px rgba(67,136,255,.45); }
        }

        /* DEKORASI IKON */

        .floating-icon {
            position: absolute;
            z-index: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(106, 158, 255, .22);
            border-radius: 16px;
            background: rgba(67, 136, 255, .09);
            color: #79aaff;
            backdrop-filter: blur(8px);
            animation: floatingIcon 5s ease-in-out infinite;
        }

        .floating-icon svg {
            width: 27px;
            height: 27px;
            stroke: currentColor;
            fill: none;
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;
            animation: iconRotate 7s ease-in-out infinite;
        }

        .icon-box-one {
            width: 62px;
            height: 62px;
            right: 75px;
            top: 180px;
        }

        .icon-box-two {
            width: 52px;
            height: 52px;
            right: 165px;
            bottom: 170px;
            animation-delay: -2s;
            color: #39d9a0;
            border-color: rgba(44,201,139,.25);
            background: rgba(44,201,139,.08);
        }

        .icon-box-three {
            width: 45px;
            height: 45px;
            right: 45px;
            bottom: 85px;
            animation-delay: -3.5s;
        }

        @keyframes floatingIcon {
            0%, 100% {
                transform: translateY(0) rotate(-4deg);
            }
            50% {
                transform: translateY(-18px) rotate(5deg);
            }
        }

        @keyframes iconRotate {
            0%, 100% { transform: rotate(0deg); }
            50% { transform: rotate(8deg); }
        }

        /* TULISAN BANNER */

        .banner-content {
            position: relative;
            z-index: 2;
            max-width: 410px;
        }

        .banner-label {
            display: inline-block;
            padding: 8px 13px;
            margin-bottom: 22px;
            border: 1px solid rgba(67, 136, 255, 0.3);
            border-radius: 30px;
            color: #79aaff;
            background: rgba(67, 136, 255, 0.1);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.2px;
            animation: fadeUp .8s .4s both, labelGlow 3s 1.2s infinite;
        }

        @keyframes labelGlow {
            0%, 100% {
                box-shadow: 0 0 0 rgba(67,136,255,0);
            }
            50% {
                box-shadow: 0 0 18px rgba(67,136,255,.18);
            }
        }

        .banner-content h1 {
            margin-bottom: 20px;
            font-size: 39px;
            line-height: 1.25;
            font-weight: 800;
            animation: fadeUp .9s .6s both;
        }

        .banner-content h1 span {
            color: #4388ff;
            display: inline-block;
            animation: wordFloat 3s ease-in-out infinite;
        }

        @keyframes wordFloat {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
        }

        .banner-content p {
            color: #8b9bb2;
            font-size: 14px;
            line-height: 1.9;
            animation: fadeUp .9s .85s both;
        }

        .banner-footer {
            position: relative;
            z-index: 2;
            color: #687b96;
            font-size: 11px;
            animation: fadeUp .9s 1s both;
        }

        /* BAGIAN FORM */

        .login-form-section {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 55px 48px;
            background: #111d30;
        }

        .login-form {
            width: 100%;
            max-width: 370px;
        }

        .form-heading {
            margin-bottom: 35px;
            animation: fadeUp .8s .35s both;
        }

        .form-heading h2 {
            margin-bottom: 10px;
            font-size: 28px;
            font-weight: 800;
        }

        .form-heading p {
            color: #8b9bb2;
            font-size: 13px;
            line-height: 1.7;
        }

        .role-label {
            display: inline-block;
            margin: 8px 0;
            color: #79aaff;
            font-size: 12px;
            font-weight: 700;
            animation: rolePulse 3s ease-in-out infinite;
        }

        @keyframes rolePulse {
            0%, 100% { opacity: .7; }
            50% { opacity: 1; }
        }

        /* INPUT */

        .form-group {
            margin-bottom: 21px;
            animation: fadeUp .8s both;
        }

        .form-group:nth-child(1) { animation-delay: .55s; }
        .form-group:nth-child(2) { animation-delay: .72s; }

        .form-group label {
            display: block;
            margin-bottom: 10px;
            color: #dce5f3;
            font-size: 12px;
            font-weight: 600;
            transition: color .25s;
        }

        .form-group:focus-within label {
            color: #79aaff;
        }

        .input-wrapper {
            position: relative;
            width: 100%;
        }

        .input-icon {
            position: absolute;
            top: 50%;
            left: 14px;
            width: 19px;
            height: 19px;
            transform: translateY(-50%);
            color: #7185a3;
            pointer-events: none;
            transition: .3s;
        }

        .input-icon svg {
            width: 100%;
            height: 100%;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .form-group:focus-within .input-icon {
            color: #4388ff;
            animation: iconBounce .5s ease;
        }

        @keyframes iconBounce {
            0%, 100% { transform: translateY(-50%) scale(1); }
            50% { transform: translateY(-60%) scale(1.2); }
        }

        .form-group input {
            width: 100%;
            height: 49px;
            padding: 0 44px;
            outline: none;
            border: 1px solid #24334b;
            border-radius: 9px;
            color: #f3f6fc;
            background: #0b1425;
            font-family: inherit;
            font-size: 13px;
            transition: .3s;
        }

        .form-group input:focus {
            border-color: #4388ff;
            box-shadow: 0 0 0 3px rgba(67, 136, 255, 0.12);
            transform: translateY(-2px);
        }

        .form-group input::placeholder {
            color: #64748b;
        }

        .password-toggle {
            position: absolute;
            top: 50%;
            right: 13px;
            transform: translateY(-50%);
            display: flex;
            align-items: center;
            justify-content: center;
            width: 27px;
            height: 27px;
            border: none;
            background: transparent;
            color: #7185a3;
            cursor: pointer;
            transition: .25s;
        }

        .password-toggle:hover {
            color: #79aaff;
            transform: translateY(-50%) scale(1.15);
        }

        .password-toggle svg {
            width: 19px;
            height: 19px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .error-message {
            margin-top: 8px;
            color: #f15b69;
            font-size: 11px;
            animation: shake .4s ease;
        }

        .login-error {
            margin-bottom: 20px;
            padding: 12px 14px;
            border: 1px solid rgba(241, 91, 105, 0.3);
            border-radius: 8px;
            color: #ff8791;
            background: rgba(241, 91, 105, 0.08);
            font-size: 12px;
            line-height: 1.6;
            animation: shake .5s ease;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }

        /* TOMBOL LOGIN */

        .login-button {
            position: relative;
            overflow: hidden;
            width: 100%;
            height: 49px;
            margin-top: 8px;
            border: none;
            border-radius: 9px;
            color: white;
            background: #4388ff;
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: .3s;
            animation: fadeUp .8s .9s both;
        }

        .login-button::before {
            content: "";
            position: absolute;
            top: 0;
            left: -100%;
            width: 60%;
            height: 100%;
            background: linear-gradient(
                100deg,
                transparent,
                rgba(255,255,255,.25),
                transparent
            );
            transform: skewX(-20deg);
            animation: buttonShine 4s 1.5s infinite;
        }

        @keyframes buttonShine {
            0%, 55% { left: -100%; }
            85%, 100% { left: 150%; }
        }

        .login-button:hover {
            background: #3277ed;
            transform: translateY(-3px);
            box-shadow: 0 10px 28px rgba(67, 136, 255, 0.3);
        }

        .login-button:active {
            transform: scale(.98);
        }

        .login-button span {
            position: relative;
            z-index: 1;
        }

        /* LINK ROLE */

        .role-links {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            justify-content: center;
            margin-top: 22px;
            animation: fadeUp .8s 1.05s both;
        }

        .role-links a {
            color: #8fb8ff;
            font-size: 11px;
            text-decoration: none;
            transition: .25s;
        }

        .role-links a:hover {
            color: white;
            transform: translateY(-3px);
            text-shadow: 0 0 12px rgba(67,136,255,.7);
        }

        .role-links span {
            color: #52647d;
        }

        /* SECURITY */

        .security-note {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 25px;
            color: #687b96;
            font-size: 11px;
            animation: fadeUp .8s 1.2s both;
        }

        .security-note svg {
            width: 15px;
            height: 15px;
            stroke: #39c995;
            fill: none;
            stroke-width: 1.8;
            animation: shieldPulse 2.5s ease-in-out infinite;
        }

        @keyframes shieldPulse {
            0%, 100% {
                transform: scale(1);
                filter: drop-shadow(0 0 0 transparent);
            }
            50% {
                transform: scale(1.15);
                filter: drop-shadow(0 0 5px rgba(57,201,149,.7));
            }
        }

        /* ANIMASI UMUM */

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(22px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* RESPONSIVE */

        @media (max-width: 760px) {
            .login-container {
                max-width: 480px;
                grid-template-columns: 1fr;
            }

            .login-banner {
                min-height: 260px;
                padding: 30px;
            }

            .banner-content {
                margin-top: 35px;
            }

            .banner-content h1 {
                font-size: 29px;
            }

            .banner-footer {
                display: none;
            }

            .login-form-section {
                padding: 40px 30px;
            }

            .icon-box-one {
                right: 40px;
                top: 115px;
            }

            .icon-box-two {
                right: 110px;
                bottom: 25px;
            }

            .icon-box-three {
                right: 25px;
                bottom: 25px;
            }
        }

        @media (max-width: 420px) {
            body {
                padding: 12px;
            }

            .login-banner,
            .login-form-section {
                padding: 28px 22px;
            }

            .banner-content h1 {
                font-size: 25px;
            }

            .icon-box-one {
                width: 45px;
                height: 45px;
                right: 22px;
            }

            .icon-box-two,
            .icon-box-three {
                display: none;
            }
        }

        /* AKSESIBILITAS */

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
</head>

<body>

    <div class="login-container">

        <section class="login-banner">

            <div class="brand">
                <div class="brand-icon">C</div>

                <div>
                    <div class="brand-name">CargoTrace</div>
                    <div class="brand-caption">Sistem Manajemen Logistik</div>
                </div>
            </div>

            <!-- IKON DEKORASI BERGERAK -->

            <div class="floating-icon icon-box-one">
                <svg viewBox="0 0 24 24">
                    <path d="M3 7.5 12 3l9 4.5v9L12 21l-9-4.5z"/>
                    <path d="M3 7.5 12 12l9-4.5M12 12v9"/>
                    <path d="M7.5 5.25 16.5 9.75"/>
                </svg>
            </div>

            <div class="floating-icon icon-box-two">
                <svg viewBox="0 0 24 24">
                    <path d="M3 16.5 12 3l9 13.5"/>
                    <path d="M5 16.5h14M8 16.5l-1 4h10l-1-4"/>
                    <path d="M12 3v8"/>
                </svg>
            </div>

            <div class="floating-icon icon-box-three">
                <svg viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 7v5l3 2"/>
                </svg>
            </div>

            <div class="banner-content">

                <span class="banner-label">
                    PLATFORM LOGISTIK PINTAR
                </span>

                <h1>
                    Kelola
                    <span>Logistik</span>
                    Dengan Percaya Diri.
                </h1>

                <p>
                    Pantau pengiriman, kelola armada, dan kendalikan
                    aktivitas logistik melalui satu platform yang
                    terintegrasi dan efisien.
                </p>

            </div>

            <div class="banner-footer">
                © {{ date('Y') }} CargoTrace. Hak cipta dilindungi.
            </div>

        </section>

        <section class="login-form-section">

            <div class="login-form">

                <div class="form-heading">

                    <h2>Selamat Datang Kembali</h2>

                    <p class="role-label">
                        {{ $roleLabel ?? "CargoTrace" }}
                    </p>

                    <p>
                        Masuk ke akun CargoTrace untuk melanjutkan
                        aktivitas pengelolaan logistik.
                    </p>

                </div>

                @if ($errors->any())
                    <div class="login-error">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ ($expectedRole ?? null) === 'administrator' ? route('administrator.login.store') : ((($expectedRole ?? null) === 'operator_logistik') ? route('operator.login.store') : ((($expectedRole ?? null) === 'pelanggan') ? route('customer.login.store') : route('login.store'))) }}" method="POST">

                    @csrf

                    <!-- EMAIL -->

                    <div class="form-group">

                        <label for="email">Alamat Email</label>

                        <div class="input-wrapper">

                            <span class="input-icon">
                                <svg viewBox="0 0 24 24">
                                    <rect x="3" y="5" width="18" height="14" rx="2"/>
                                    <path d="m3 7 9 6 9-6"/>
                                </svg>
                            </span>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="Masukkan email kamu"
                                autocomplete="email"
                                required
                            >

                        </div>

                        @error('email')
                            <div class="error-message">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <!-- PASSWORD -->

                    <div class="form-group">

                        <label for="password">Kata Sandi</label>

                        <div class="input-wrapper">

                            <span class="input-icon">
                                <svg viewBox="0 0 24 24">
                                    <rect x="4" y="10" width="16" height="11" rx="2"/>
                                    <path d="M8 10V7a4 4 0 0 1 8 0v3"/>
                                    <path d="M12 14v3"/>
                                </svg>
                            </span>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Masukkan kata sandi"
                                autocomplete="current-password"
                                required
                            >

                            <button
                                type="button"
                                class="password-toggle"
                                id="togglePassword"
                                aria-label="Tampilkan kata sandi"
                            >
                                <svg id="eyeIcon" viewBox="0 0 24 24">
                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>

                        </div>

                        @error('password')
                            <div class="error-message">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <!-- TOMBOL LOGIN -->

                    <button type="submit" class="login-button">
                        <span>Masuk ke CargoTrace</span>
                    </button>

                </form>

                <!-- PILIHAN ROLE -->

                <div class="role-links">

                    <a href="{{ route('administrator.login') }}">
                        Administrator
                    </a>

                    <span>|</span>

                    <a href="{{ route('operator.login') }}">
                        Operator
                    </a>

                    <span>|</span>

                    <a href="{{ route('customer.login') }}">
                        Customer
                    </a>

                </div>

                <!-- CATATAN KEAMANAN -->

                <div class="security-note">

                    <svg viewBox="0 0 24 24">
                        <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"/>
                        <path d="m9 12 2 2 4-4"/>
                    </svg>

                    Akses Aman · Sistem CargoTrace

                </div>

            </div>

        </section>

    </div>

    <script>
        // FITUR TAMPILKAN / SEMBUNYIKAN PASSWORD

        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');

        togglePassword.addEventListener('click', function () {

            const isPassword = passwordInput.type === 'password';

            passwordInput.type = isPassword ? 'text' : 'password';

            if (isPassword) {
                eyeIcon.innerHTML = `
                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/>
                    <path d="m3 3 18 18"/>
                `;

                togglePassword.setAttribute(
                    'aria-label',
                    'Sembunyikan kata sandi'
                );
            } else {
                eyeIcon.innerHTML = `
                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/>
                    <circle cx="12" cy="12" r="3"/>
                `;

                togglePassword.setAttribute(
                    'aria-label',
                    'Tampilkan kata sandi'
                );
            }

            togglePassword.animate(
                [
                    { transform: 'translateY(-50%) scale(1)' },
                    { transform: 'translateY(-50%) scale(1.2)' },
                    { transform: 'translateY(-50%) scale(1)' }
                ],
                {
                    duration: 300,
                    easing: 'ease-out'
                }
            );

        });
    </script>

</body>
</html>
