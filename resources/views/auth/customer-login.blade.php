<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Customer Login | CargoTrace</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg: #080f1d;
            --panel: #111d30;
            --panel-light: #16243a;
            --border: #24334b;
            --text: #f3f6fc;
            --muted: #8b9bb2;
            --blue: #4388ff;
            --blue-hover: #3278ee;
            --red: #f15b69;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            font-family: 'Inter', sans-serif;
            color: var(--text);
            background:
                radial-gradient(
                    circle at 50% 0%,
                    rgba(67, 136, 255, 0.15),
                    transparent 42%
                ),
                radial-gradient(
                    circle at 100% 100%,
                    rgba(37, 99, 235, 0.08),
                    transparent 35%
                ),
                var(--bg);

            display: flex;
            justify-content: center;
            align-items: center;
            padding: 30px 18px;
            overflow-x: hidden;
            position: relative;
        }

        body::before,
        body::after {
            content: "";
            position: fixed;
            width: 420px;
            height: 420px;
            border: 1px solid rgba(67, 136, 255, 0.07);
            border-radius: 50%;
            pointer-events: none;
        }

        body::before {
            top: -250px;
            left: -180px;
        }

        body::after {
            bottom: -280px;
            right: -180px;
            width: 520px;
            height: 520px;
        }

        .login-wrapper {
            width: 100%;
            max-width: 450px;
            position: relative;
            z-index: 1;
        }

        .brand {
            text-align: center;
            margin-bottom: 28px;
        }

        .brand-icon {
            width: 58px;
            height: 58px;
            margin: 0 auto 15px;
            border-radius: 17px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            background: linear-gradient(
                135deg,
                #4388ff,
                #2563eb
            );
            box-shadow: 0 10px 35px rgba(67, 136, 255, 0.28);
            animation: customerMarkFloat 3.2s ease-in-out infinite, customerMarkGlow 2.8s ease-in-out infinite;
            transform-origin: 50% 55%;
        }

        @keyframes customerMarkFloat {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-6px) rotate(-4deg); }
        }

        @keyframes customerMarkGlow {
            0%, 100% { box-shadow: 0 8px 22px rgba(67,136,255,.20); }
            50% { box-shadow: 0 14px 38px rgba(67,136,255,.46); }
        }

        @media (prefers-reduced-motion: reduce) {
            .brand-icon { animation: none; }
        }

        .brand-icon svg {
            width: 30px;
            height: 30px;
        }

        .brand-name {
            font-size: 25px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .brand-name span {
            color: var(--blue);
        }

        .brand-description {
            color: var(--muted);
            font-size: 12px;
            margin-top: 7px;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .login-card {
            background: rgba(17, 29, 48, 0.94);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 36px;
            box-shadow:
                0 25px 70px rgba(0, 0, 0, 0.35),
                0 0 40px rgba(67, 136, 255, 0.04);
            backdrop-filter: blur(15px);
        }

        .customer-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #79aaff;
            background: rgba(67, 136, 255, 0.10);
            border: 1px solid rgba(67, 136, 255, 0.20);
            border-radius: 30px;
            padding: 7px 12px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            margin-bottom: 20px;
        }

        .status-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--blue);
            box-shadow: 0 0 10px var(--blue);
        }

        .login-title {
            font-size: 25px;
            font-weight: 700;
            letter-spacing: -0.8px;
            margin-bottom: 9px;
        }

        .login-subtitle {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.7;
            margin-bottom: 28px;
        }

        .alert-error {
            padding: 13px 15px;
            margin-bottom: 20px;
            background: rgba(241, 91, 105, 0.10);
            border: 1px solid rgba(241, 91, 105, 0.30);
            border-radius: 10px;
            color: #ff929b;
            font-size: 12px;
            line-height: 1.6;
        }

        .form-group {
            margin-bottom: 19px;
        }

        .form-label {
            display: block;
            color: #dbe5f5;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper svg {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            width: 18px;
            height: 18px;
            color: var(--muted);
            pointer-events: none;
        }

        .form-control {
            width: 100%;
            height: 49px;
            padding: 0 15px 0 45px;
            border-radius: 10px;
            border: 1px solid var(--border);
            outline: none;
            background: #0c1728;
            color: var(--text);
            font-family: inherit;
            font-size: 13px;
            transition: 0.2s ease;
        }

        .form-control::placeholder {
            color: #63748d;
        }

        .form-control:focus {
            border-color: var(--blue);
            box-shadow: 0 0 0 3px rgba(67, 136, 255, 0.12);
        }

        .password-toggle {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: var(--muted);
            cursor: pointer;
            font-family: inherit;
            font-size: 11px;
            font-weight: 600;
        }

        .password-toggle:hover {
            color: white;
        }

        .password-input {
            padding-right: 65px;
        }

        .form-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 4px 0 24px;
        }

        .remember-label {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--muted);
            font-size: 11px;
            cursor: pointer;
        }

        .remember-label input {
            accent-color: var(--blue);
            width: 14px;
            height: 14px;
        }

        .login-button {
            width: 100%;
            height: 49px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(
                135deg,
                #4388ff,
                #2563eb
            );
            color: white;
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.2s ease;
            box-shadow: 0 8px 22px rgba(37, 99, 235, 0.22);
        }

        .login-button:hover {
            background: linear-gradient(
                135deg,
                #5594ff,
                #3475f0
            );
            transform: translateY(-1px);
            box-shadow: 0 10px 28px rgba(37, 99, 235, 0.32);
        }

        .login-button:active {
            transform: translateY(0);
        }

        .divider {
            display: flex;
            align-items: center;
            gap: 13px;
            margin: 25px 0;
            color: #63748d;
            font-size: 10px;
        }

        .divider::before,
        .divider::after {
            content: "";
            flex: 1;
            height: 1px;
            background: var(--border);
        }

        .tracking-link {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            color: #82b1ff;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
            transition: 0.2s;
        }

        .tracking-link:hover {
            color: white;
        }

        .tracking-link svg {
            width: 16px;
            height: 16px;
        }

        .bottom-links {
            text-align: center;
            margin-top: 25px;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.8;
        }

        .bottom-links a {
            color: #82b1ff;
            text-decoration: none;
            font-weight: 600;
        }

        .bottom-links a:hover {
            color: white;
        }

        .footer {
            text-align: center;
            margin-top: 25px;
            color: #63748d;
            font-size: 10px;
            line-height: 1.8;
        }

        @media (max-width: 480px) {
            body {
                padding: 22px 15px;
            }

            .login-card {
                padding: 27px 22px;
                border-radius: 16px;
            }

            .login-title {
                font-size: 22px;
            }

            .brand-name {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>

    <main class="login-wrapper">

        <!-- BRAND -->
        <header class="brand">

            <div class="brand-icon">
                <svg viewBox="0 0 24 24" fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round">

                    <path d="M3 7.5 12 3l9 4.5-9 4.5-9-4.5Z"/>
                    <path d="M3 12l9 4.5 9-4.5"/>
                    <path d="M3 16.5 12 21l9-4.5"/>
                    <path d="M12 12v9"/>

                </svg>
            </div>

            <div class="brand-name">
                Cargo<span>Trace</span>
            </div>

            <p class="brand-description">
                Logistik & Pelacakan Pengiriman
            </p>

        </header>


        <!-- LOGIN CARD -->
        <section class="login-card">

            <div class="customer-label">
                <span class="status-dot"></span>
                Portal Customer
            </div>

            <h1 class="login-title">
                Selamat Datang Kembali
            </h1>

            <p class="login-subtitle">
                Masuk ke akun CargoTrace untuk memantau
                status dan perjalanan pengiriman paket Anda.
            </p>


            <!-- ERROR MESSAGE -->
            @if ($errors->any())

                <div class="alert-error">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>

            @endif


            <!-- LOGIN FORM -->
            <form action="{{ route('customer.login.store') }}" method="POST">

                @csrf

                <div class="form-group">

                    <label for="email" class="form-label">
                        Alamat Email
                    </label>

                    <div class="input-wrapper">

                        <svg viewBox="0 0 24 24" fill="none"
                            stroke="currentColor"
                            stroke-width="1.7"
                            stroke-linecap="round"
                            stroke-linejoin="round">

                            <rect x="3" y="5" width="18" height="14" rx="2"/>
                            <path d="m3 7 9 6 9-6"/>

                        </svg>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="form-control"
                            placeholder="Masukkan email Anda"
                            value="{{ old('email') }}"
                            autocomplete="email"
                            required
                            autofocus
                        >

                    </div>

                </div>


                <div class="form-group">

                    <label for="password" class="form-label">
                        Password
                    </label>

                    <div class="input-wrapper">

                        <svg viewBox="0 0 24 24" fill="none"
                            stroke="currentColor"
                            stroke-width="1.7"
                            stroke-linecap="round"
                            stroke-linejoin="round">

                            <rect x="4" y="10" width="16" height="11" rx="2"/>
                            <path d="M8 10V7a4 4 0 0 1 8 0v3"/>
                            <path d="M12 14v3"/>

                        </svg>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control password-input"
                            placeholder="Masukkan kata sandi"
                            autocomplete="current-password"
                            required
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            onclick="togglePassword()"
                        >
                            Lihat
                        </button>

                    </div>

                </div>


                <div class="form-options">

                    <label class="remember-label">
                        <input type="checkbox" name="remember" value="1">
                        Ingat saya
                    </label>

                </div>


                <button type="submit" class="login-button">
                    Masuk ke Portal Customer
                </button>

            </form>


        </section>


        <!-- BOTTOM LINKS -->
        <div class="bottom-links">

            Bukan halaman login Anda?

            <br>

            <a href="{{ route('login') }}">
                Login Administrator / Operator Logistik
            </a>

        </div>


        <footer class="footer">
            &copy; {{ date('Y') }} CargoTrace.
            Hak cipta dilindungi.
            <br>
            Secure Customer Shipment Portal
        </footer>

    </main>


    <script>
        function togglePassword() {

            const passwordInput = document.getElementById('password');
            const toggleButton = document.querySelector('.password-toggle');

            if (passwordInput.type === 'password') {

                passwordInput.type = 'text';
                toggleButton.textContent = 'Sembunyikan';

            } else {

                passwordInput.type = 'password';
                toggleButton.textContent = 'Lihat';

            }

        }
    </script>

</body>
</html>
