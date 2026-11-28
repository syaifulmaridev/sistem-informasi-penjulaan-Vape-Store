<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Reset Password | REPUFF PADANG</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #06152b;
            --blue: #087cff;
            --cyan: #21c5ff;
            --text: #101c30;
            --muted: #71809a;
        }

        * {
            box-sizing: border-box;
        }

        html {
            min-height: 100%;
        }

        body {
            margin: 0;
            min-height: 100vh;
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Inter', sans-serif;
            background:
                radial-gradient(ellipse at 15% 10%,
                    rgba(0, 133, 255, .20), transparent 36%),
                radial-gradient(ellipse at 90% 80%,
                    rgba(0, 103, 255, .20), transparent 35%),
                linear-gradient(135deg, #020b18, #08284a 55%, #041329);
        }

        /* CARD UTAMA */
        .reset-wrapper {
            width: 100%;
            max-width: 1050px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: #fff;
            border: 1px solid rgba(255, 255, 255, .6);
            border-radius: 21px;
            overflow: hidden;
            box-shadow:
                0 22px 65px rgba(0, 0, 0, .35),
                0 0 28px rgba(0, 142, 255, .12);
        }

        /* PANEL KIRI */
        .visual-panel {
            position: relative;
            min-width: 0;
            min-height: 490px;
            margin: 7px;
            overflow: hidden;
            border: 1px solid rgba(33, 197, 255, .85);
            border-radius: 17px;
            background:
                radial-gradient(ellipse at 75% 40%,
                    #0875c6, transparent 48%),
                linear-gradient(145deg, #06182f, #06396b 60%, #02101f);
            color: #fff;
        }

        .visual-image {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
        }

        .visual-overlay {
            position: absolute;
            inset: 0;
            background:
                linear-gradient(90deg,
                    rgba(2, 15, 34, .82),
                    rgba(2, 20, 43, .45) 48%,
                    rgba(2, 15, 34, .04)),
                linear-gradient(0deg,
                    rgba(2, 10, 22, .5), transparent 65%);
        }

        .visual-content {
            position: relative;
            z-index: 2;
            min-height: 490px;
            height: 100%;
            padding: 30px 27px;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }

        .brand {
            display: inline-flex;
            flex-direction: column;
            align-items: flex-start;
            color: #fff;
            text-decoration: none;
        }

        .brand-name {
            font-size: 25px;
            line-height: 1;
            font-weight: 800;
            letter-spacing: -1.3px;
        }

        .brand-name span {
            color: var(--cyan);
        }

        .brand-city {
            width: 100%;
            margin-top: 5px;
            padding-left: 5px;
            text-align: center;
            font-size: 9px;
            font-weight: 600;
            letter-spacing: 5px;
        }

        .brand-category {
            margin-top: 24px;
            color: rgba(255, 255, 255, .85);
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 3.2px;
        }

        .visual-copy {
            margin-top: 30px;
            max-width: 290px;
        }

        .visual-copy h1 {
            margin: 0;
            font-size: clamp(29px, 3vw, 40px);
            line-height: 1.08;
            font-weight: 800;
            letter-spacing: -1.5px;
        }

        .visual-copy h1 span {
            color: var(--cyan);
        }

        .visual-copy p {
            max-width: 260px;
            margin: 15px 0 0;
            color: rgba(255, 255, 255, .9);
            font-size: 12px;
            line-height: 1.75;
        }

        .explore-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 23px;
            color: #fff;
            text-decoration: none;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 2.5px;
            line-height: 1.8;
        }

        .explore-icon {
            color: var(--cyan);
            font-size: 19px;
        }

        /* PANEL KANAN */
        .form-panel {
            min-width: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 38px;
            background: #fff;
        }

        .form-container {
            width: 100%;
            max-width: 370px;
            margin: 0 auto;
        }

        .form-brand {
            display: flex;
            justify-content: center;
            margin-bottom: 18px;
        }

        .form-brand .brand {
            align-items: center;
            color: var(--navy);
        }

        .form-brand .brand-name {
            font-size: 27px;
        }

        .form-brand .brand-city {
            font-size: 9px;
            letter-spacing: 6px;
        }

        .brand-line {
            width: 35px;
            height: 2px;
            margin: 0 auto 16px;
            background: var(--cyan);
        }

        .form-heading {
            margin-bottom: 24px;
            text-align: center;
        }

        .form-heading h2 {
            margin: 0;
            color: var(--text);
            font-size: clamp(26px, 2.8vw, 33px);
            font-weight: 800;
            letter-spacing: -1.3px;
        }

        .form-heading p {
            margin: 9px 0 0;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.8;
        }

        .form-group {
            margin-bottom: 17px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            color: #18253b;
            font-size: 12px;
            font-weight: 600;
        }

        .input-wrapper {
            display: flex;
            align-items: center;
            width: 100%;
            min-height: 47px;
            border: 1px solid #d6dfeb;
            border-radius: 10px;
            background: #fff;
            transition: border-color .2s, box-shadow .2s;
        }

        .input-wrapper:focus-within {
            border-color: var(--blue);
            box-shadow: 0 0 0 3px rgba(8, 124, 255, .09);
        }

        .input-icon {
            flex-shrink: 0;
            width: 18px;
            height: 18px;
            margin-left: 13px;
            color: #8293ad;
        }

        .form-input {
            flex: 1;
            width: 100%;
            min-width: 0;
            padding: 12px;
            border: 0;
            outline: none;
            background: transparent;
            color: #17253a;
            font-family: inherit;
            font-size: 12px;
        }

        .form-input::placeholder {
            color: #9aa9bf;
        }

        .toggle-password {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            width: 39px;
            height: 44px;
            border: 0;
            background: transparent;
            color: #8293ad;
            cursor: pointer;
        }

        .toggle-password:hover {
            color: var(--blue);
        }

        .toggle-password svg {
            width: 18px;
            height: 18px;
        }

        .field-error {
            margin-top: 6px;
            color: #dc2626;
            font-size: 11px;
            line-height: 1.5;
        }

        .submit-button {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            min-height: 48px;
            margin-top: 23px;
            padding: 12px;
            border: 0;
            border-radius: 10px;
            background: linear-gradient(110deg, #071426, #020b19);
            color: #fff;
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: transform .2s, box-shadow .2s;
        }

        .submit-button:hover {
            transform: translateY(-1px);
            box-shadow: 0 7px 18px rgba(4, 29, 61, .18);
        }

        .submit-button svg {
            width: 17px;
            height: 17px;
        }

        .back-link {
            display: block;
            margin-top: 21px;
            text-align: center;
            color: #006cff;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        .footer-text {
            margin-top: 24px;
            padding-top: 15px;
            border-top: 1px solid #edf0f5;
            text-align: center;
            color: #a0aabd;
            font-size: 10px;
        }

        /* LAPTOP KECIL */
        @media (max-width: 900px) and (min-width: 701px) {
            body {
                padding: 15px;
            }

            .reset-wrapper {
                max-width: 820px;
            }

            .visual-panel,
            .visual-content {
                min-height: 450px;
            }

            .visual-content {
                padding: 25px 20px;
            }

            .visual-copy h1 {
                font-size: 30px;
            }

            .brand-category {
                font-size: 8px;
                letter-spacing: 2px;
            }

            .form-panel {
                padding: 24px;
            }

            .form-container {
                max-width: 340px;
            }
        }

        /* MOBILE */
        @media (max-width: 700px) {
            body {
                padding: 14px;
                align-items: flex-start;
            }

            .reset-wrapper {
                max-width: 450px;
                grid-template-columns: 1fr;
                border-radius: 18px;
            }

            .visual-panel {
                min-height: 240px;
                margin: 6px;
                border-radius: 14px;
            }

            .visual-content {
                min-height: 240px;
                padding: 22px;
            }

            .brand-name {
                font-size: 22px;
            }

            .brand-category {
                margin-top: 14px;
                font-size: 8px;
                letter-spacing: 2px;
            }

            .visual-copy {
                margin-top: auto;
                max-width: 250px;
            }

            .visual-copy h1 {
                font-size: 28px;
            }

            .visual-copy p {
                margin-top: 8px;
                font-size: 11px;
                line-height: 1.6;
            }

            .explore-link {
                margin-top: 10px;
                font-size: 9px;
            }

            .form-panel {
                padding: 26px 22px;
            }

            .form-heading h2 {
                font-size: 28px;
            }
        }

        @media (max-height: 650px) and (min-width: 701px) {
            body {
                padding-top: 12px;
                padding-bottom: 12px;
            }

            .visual-panel,
            .visual-content {
                min-height: 440px;
            }

            .visual-content {
                padding-top: 22px;
                padding-bottom: 22px;
            }

            .form-panel {
                padding-top: 18px;
                padding-bottom: 18px;
            }

            .form-brand {
                margin-bottom: 10px;
            }

            .brand-line {
                margin-bottom: 10px;
            }

            .form-heading {
                margin-bottom: 16px;
            }

            .form-group {
                margin-bottom: 12px;
            }

            .submit-button {
                margin-top: 15px;
            }

            .back-link {
                margin-top: 13px;
            }

            .footer-text {
                margin-top: 15px;
                padding-top: 10px;
            }
        }
    </style>
</head>

<body>

    <main class="reset-wrapper">

        <!-- PANEL KIRI -->
        <section class="visual-panel">

            <img
                class="visual-image"
                src="{{ asset('images/pp.png') }}"
                alt="Koleksi perangkat vape dan pod"
            >

            <div class="visual-overlay"></div>

            <div class="visual-content">

                <a href="{{ url('/') }}" class="brand"
                   aria-label="REPUFF PADANG">
                    <span class="brand-name">
                        REPU<span>U</span>FF
                    </span>
                    <span class="brand-city">PADANG</span>
                </a>

                <div class="brand-category">
                    VAPE · POD · ACCESSORIES
                </div>

                <div class="visual-copy">
                    <h1>
                        YOUR VAPE.<br>
                        YOUR <span>STYLE.</span>
                    </h1>

                    <p>
                        Temukan berbagai pilihan vape, pod,
                        dan aksesori sesuai gaya kamu.
                    </p>

                    <a href="{{ url('/') }}" class="explore-link">
                        <span class="explore-icon">✦</span>
                        <span>
                            EXPLORE<br>
                            MORE PRODUCTS
                        </span>
                    </a>
                </div>

            </div>
        </section>


        <!-- PANEL KANAN -->
        <section class="form-panel">

            <div class="form-container">

                <div class="form-brand">
                    <a href="{{ url('/') }}" class="brand"
                       aria-label="REPUFF PADANG">
                        <span class="brand-name">
                            REP<span>U</span>FF
                        </span>
                        <span class="brand-city">PADANG</span>
                    </a>
                </div>

                <div class="brand-line"></div>

                <header class="form-heading">
                    <h2>New Password</h2>
                    <p>
                        Buat password baru yang aman<br>
                        untuk akun REPUFF PADANG.
                    </p>
                </header>


                <!-- RESET PASSWORD FORM -->
                <form method="POST" action="{{ route('password.store') }}">
                    @csrf

                    <!-- TOKEN RESET -->
                    <input
                        type="hidden"
                        name="token"
                        value="{{ $request->route('token') }}"
                    >


                    <!-- EMAIL -->
                    <div class="form-group">

                        <label for="email" class="form-label">
                            Email Address
                        </label>

                        <div class="input-wrapper">

                            <svg class="input-icon"
                                 viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.7"
                                 aria-hidden="true">
                                <rect x="3" y="5" width="18" height="14"
                                      rx="2"></rect>
                                <path d="m3 7 9 6 9-6"></path>
                            </svg>

                            <input
                                id="email"
                                class="form-input"
                                type="email"
                                name="email"
                                value="{{ old('email', $request->email) }}"
                                placeholder="Enter your email"
                                autocomplete="username"
                                required
                                autofocus
                            >

                        </div>

                        @error('email')
                            <p class="field-error">{{ $message }}</p>
                        @enderror

                    </div>


                    <!-- PASSWORD BARU -->
                    <div class="form-group">

                        <label for="password" class="form-label">
                            New Password
                        </label>

                        <div class="input-wrapper">

                            <svg class="input-icon"
                                 viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.7"
                                 aria-hidden="true">
                                <rect x="5" y="10" width="14" height="11"
                                      rx="2"></rect>
                                <path d="M8 10V7a4 4 0 0 1 8 0v3"></path>
                                <circle cx="12" cy="15" r="1"></circle>
                            </svg>

                            <input
                                id="password"
                                class="form-input"
                                type="password"
                                name="password"
                                placeholder="Enter your new password"
                                autocomplete="new-password"
                                required
                            >

                            <button
                                type="button"
                                class="toggle-password"
                                data-target="password"
                                aria-label="Tampilkan password"
                                aria-pressed="false"
                            >
                                <svg viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="1.7"
                                     aria-hidden="true">
                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                            </button>

                        </div>

                        @error('password')
                            <p class="field-error">{{ $message }}</p>
                        @enderror

                    </div>


                    <!-- KONFIRMASI PASSWORD -->
                    <div class="form-group">

                        <label for="password_confirmation"
                               class="form-label">
                            Confirm New Password
                        </label>

                        <div class="input-wrapper">

                            <svg class="input-icon"
                                 viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.7"
                                 aria-hidden="true">
                                <rect x="5" y="10" width="14" height="11"
                                      rx="2"></rect>
                                <path d="M8 10V7a4 4 0 0 1 8 0v3"></path>
                                <circle cx="12" cy="15" r="1"></circle>
                            </svg>

                            <input
                                id="password_confirmation"
                                class="form-input"
                                type="password"
                                name="password_confirmation"
                                placeholder="Confirm your new password"
                                autocomplete="new-password"
                                required
                            >

                            <button
                                type="button"
                                class="toggle-password"
                                data-target="password_confirmation"
                                aria-label="Tampilkan konfirmasi password"
                                aria-pressed="false"
                            >
                                <svg viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="1.7"
                                     aria-hidden="true">
                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                            </button>

                        </div>

                        @error('password_confirmation')
                            <p class="field-error">{{ $message }}</p>
                        @enderror

                    </div>


                    <!-- TOMBOL RESET -->
                    <button type="submit" class="submit-button">

                        <span>Reset Password</span>

                        <svg viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.8"
                             aria-hidden="true">
                            <path d="M5 12h14"></path>
                            <path d="m13 5 7 7-7 7"></path>
                        </svg>

                    </button>

                </form>


                <!-- KEMBALI KE LOGIN -->
                <a href="{{ route('login') }}" class="back-link">
                    &larr; Back to Sign In
                </a>


                <footer class="footer-text">
                    &copy; {{ date('Y') }} REPUFF PADANG.
                    All rights reserved.
                </footer>

            </div>

        </section>

    </main>


    <!-- TOGGLE PASSWORD -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.toggle-password').forEach(function (button) {
                button.addEventListener('click', function () {
                    const input = document.getElementById(button.dataset.target);

                    if (!input) {
                        return;
                    }

                    const showPassword = input.type === 'password';

                    input.type = showPassword ? 'text' : 'password';

                    button.setAttribute(
                        'aria-pressed',
                        showPassword ? 'true' : 'false'
                    );

                    button.setAttribute(
                        'aria-label',
                        showPassword
                            ? 'Sembunyikan password'
                            : 'Tampilkan password'
                    );
                });
            });
        });
    </script>

</body>
</html>