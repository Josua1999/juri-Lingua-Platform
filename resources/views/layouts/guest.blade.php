<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $pageTitle ?? 'Masuk' }} — Juri Lingua Academica</title>
    <meta name="description" content="Masuk ke akun Juri Lingua Academica — platform penyuntingan akademik terpercaya #1 di Indonesia.">

    <!-- Fonts -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/google-sans@5.0.0/index.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --navy: #0B1330;
            --teal: #537A7A;
            --sage: #82A6A4;
            --dark: #1A1A1A;
            --light: #F4F7F7;
            --white: #FFFFFF;
            --gray-50: #F8FAFB;
            --gray-100: #EEF2F3;
            --gray-200: #D9E0E2;
            --gray-400: #8A9BA0;
            --gray-600: #556468;
            --error: #C53030;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body, h1, h2, h3, h4, h5, h6, p, span, a, div, li, ul, table, th, td, button, input, textarea, select, strong, em, sup {
            font-family: 'Google Sans', -apple-system, BlinkMacSystemFont, sans-serif;
        }

        .font-serif, .auth-brand-logo span {
            font-family: 'DM Serif Display', Georgia, serif !important;
        }

        body {
            color: var(--dark);
            background: var(--light);
            -webkit-font-smoothing: antialiased;
            min-height: 100vh;
        }

        h1, h2, h3, .font-serif {
            font-weight: 700;
            color: var(--navy);
        }

        a { text-decoration: none; color: inherit; }

        /* Layout */
        .auth-page {
            display: grid;
            grid-template-columns: 1fr 1fr;
            min-height: 100vh;
        }

        /* Left Panel — Brand */
        .auth-brand {
            background: var(--navy);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 64px;
            position: relative;
            overflow: hidden;
        }

        .auth-brand::before {
            content: '';
            position: absolute;
            top: -100px;
            right: -100px;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: var(--teal);
            opacity: 0.08;
        }

        .auth-brand::after {
            content: '';
            position: absolute;
            bottom: -80px;
            left: -60px;
            width: 250px;
            height: 250px;
            border-radius: 50%;
            background: var(--sage);
            opacity: 0.06;
        }

        .auth-brand-content {
            position: relative;
            z-index: 1;
            max-width: 400px;
            text-align: center;
        }

        .auth-brand-logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-bottom: 48px;
        }

        .auth-brand-logo img {
            height: 44px;
            width: auto;
            border-radius: 12px;
        }

        .auth-brand-logo span {
            font-family: 'DM Serif Display', serif;
            font-size: 22px;
            color: var(--white);
        }

        .auth-brand h2 {
            font-size: 32px;
            color: var(--white);
            line-height: 1.25;
            margin-bottom: 20px;
        }

        .auth-brand-desc {
            font-size: 15px;
            line-height: 1.7;
            color: rgba(255,255,255,0.55);
            margin-bottom: 48px;
        }

        .auth-brand-features {
            list-style: none;
            text-align: left;
        }

        .auth-brand-features li {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 0;
            border-bottom: 1px solid rgba(255,255,255,0.06);
            font-size: 14px;
            color: rgba(255,255,255,0.7);
        }

        .auth-brand-features li:last-child {
            border-bottom: none;
        }

        .auth-brand-features li .feat-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: rgba(83,122,122,0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .auth-brand-features li .feat-icon svg {
            width: 18px; height: 18px;
            color: rgba(255,255,255,0.8);
            stroke-width: 1.5;
        }

        .auth-brand-trust {
            margin-top: 48px;
            display: flex;
            align-items: center;
            gap: 16px;
            justify-content: center;
        }

        .auth-trust-avatars {
            display: flex;
        }

        .auth-trust-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            color: var(--white);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: 700;
            border: 2px solid var(--navy);
            margin-left: -6px;
        }

        .auth-trust-avatar:first-child { margin-left: 0; }

        .auth-trust-text {
            font-size: 13px;
            color: rgba(255,255,255,0.5);
        }

        .auth-trust-text strong {
            color: rgba(255,255,255,0.8);
        }

        /* Right Panel — Form */
        .auth-form-panel {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 48px;
            background: var(--white);
        }

        .auth-form-container {
            width: 100%;
            max-width: 420px;
        }

        .auth-form-header {
            margin-bottom: 36px;
        }

        .auth-form-header h1 {
            font-size: 28px;
            margin-bottom: 8px;
        }

        .auth-form-header p {
            font-size: 14px;
            color: var(--gray-600);
            line-height: 1.6;
        }

        /* Form Elements */
        .auth-field {
            margin-bottom: 20px;
        }

        .auth-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 8px;
        }

        .auth-input {
            width: 100%;
            padding: 13px 16px;
            border: 1.5px solid var(--gray-200);
            border-radius: 14px;
            font-size: 14px;
            font-family: inherit;
            color: var(--dark);
            background: var(--white);
            transition: border-color 0.2s, box-shadow 0.2s;
            outline: none;
        }

        .auth-input:focus {
            border-color: var(--teal);
            box-shadow: 0 0 0 4px rgba(83,122,122,0.1);
        }

        .auth-input::placeholder {
            color: var(--gray-400);
        }

        .auth-input.error {
            border-color: var(--error);
        }

        .auth-error {
            font-size: 12px;
            color: var(--error);
            margin-top: 6px;
        }

        .auth-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
        }

        .auth-checkbox-label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: var(--gray-600);
            cursor: pointer;
        }

        .auth-checkbox-label input[type="checkbox"] {
            width: 16px;
            height: 16px;
            border-radius: 5px;
            border: 1.5px solid var(--gray-200);
            accent-color: var(--teal);
            cursor: pointer;
        }

        .auth-forgot {
            font-size: 13px;
            font-weight: 500;
            color: var(--teal);
            transition: color 0.2s;
        }

        .auth-forgot:hover {
            color: var(--navy);
        }

        .auth-btn {
            width: 100%;
            padding: 14px 24px;
            background: var(--teal);
            color: var(--white);
            font-size: 15px;
            font-weight: 600;
            font-family: inherit;
            border: none;
            border-radius: 14px;
            cursor: pointer;
            transition: all 0.25s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .auth-btn:hover {
            background: var(--navy);
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(11,19,48,0.15);
        }

        .auth-btn svg {
            width: 18px;
            height: 18px;
            transition: transform 0.2s;
        }

        .auth-btn:hover svg {
            transform: translateX(3px);
        }

        .auth-divider {
            display: flex;
            align-items: center;
            gap: 16px;
            margin: 28px 0;
        }

        .auth-divider::before,
        .auth-divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--gray-100);
        }

        .auth-divider span {
            font-size: 12px;
            color: var(--gray-400);
            font-weight: 500;
            white-space: nowrap;
        }

        .auth-alt-link {
            text-align: center;
            font-size: 14px;
            color: var(--gray-600);
        }

        .auth-alt-link a {
            color: var(--teal);
            font-weight: 600;
            transition: color 0.2s;
        }

        .auth-alt-link a:hover {
            color: var(--navy);
        }

        .auth-footer {
            margin-top: 48px;
            text-align: center;
            font-size: 12px;
            color: var(--gray-400);
        }

        .auth-footer a {
            color: var(--gray-600);
            font-weight: 500;
            transition: color 0.2s;
        }

        .auth-footer a:hover {
            color: var(--teal);
        }

        /* Session Status */
        .auth-session-status {
            padding: 12px 16px;
            background: rgba(83,122,122,0.08);
            border: 1px solid rgba(83,122,122,0.2);
            border-radius: 12px;
            font-size: 13px;
            color: var(--teal);
            margin-bottom: 24px;
        }

        /* Password toggle */
        .auth-input-wrap {
            position: relative;
        }

        .auth-input-wrap .auth-input {
            padding-right: 48px;
        }

        .auth-pw-toggle {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--gray-400);
            cursor: pointer;
            padding: 4px;
            transition: color 0.2s;
        }

        .auth-pw-toggle:hover {
            color: var(--teal);
        }

        /* Animation */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(16px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .auth-form-container {
            animation: fadeUp 0.6s ease forwards;
        }

        .auth-brand-content {
            animation: fadeUp 0.7s 0.1s ease forwards;
            opacity: 0;
        }

        /* Select */
        .auth-select {
            width: 100%;
            padding: 13px 16px;
            border: 1.5px solid var(--gray-200);
            border-radius: 14px;
            font-size: 14px;
            font-family: inherit;
            color: var(--dark);
            background: var(--white);
            transition: border-color 0.2s, box-shadow 0.2s;
            outline: none;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%238A9BA0' stroke-width='2'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 16px center;
            padding-right: 40px;
        }

        .auth-select:focus {
            border-color: var(--teal);
            box-shadow: 0 0 0 4px rgba(83,122,122,0.1);
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .auth-page {
                grid-template-columns: 1fr;
            }

            .auth-brand {
                display: none;
            }

            .auth-form-panel {
                padding: 32px 24px;
            }
        }
    </style>
</head>
<body>
    <div class="auth-page">
        <!-- Left: Brand Panel -->
        <div class="auth-brand">
            <div class="auth-brand-content">
                <div class="auth-brand-logo">
                    <img src="{{ asset('image/logo.jpeg') }}" alt="Juri Lingua">
                    <span>Juri Lingua</span>
                </div>

                <h2>Dari Manuskrip ke Publikasi — Lebih Cepat, Lebih Percaya Diri.</h2>
                <p class="auth-brand-desc">
                    Platform penyuntingan akademik terpercaya untuk dosen, peneliti, dan mahasiswa Indonesia.
                </p>

                <ul class="auth-brand-features">
                    <li>
                        <span class="feat-icon"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg></span>
                        Penyuntingan profesional oleh editor bersertifikat
                    </li>
                    <li>
                        <span class="feat-icon"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></span>
                        Harga transparan dalam Rupiah — mulai Rp 200/kata
                    </li>
                    <li>
                        <span class="feat-icon"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg></span>
                        Dokumen terenkripsi AES-256 & kebijakan kerahasiaan ketat
                    </li>
                    <li>
                        <span class="feat-icon"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg></span>
                        Surat Penawaran resmi untuk pencairan dana hibah kampus
                    </li>
                    <li>
                        <span class="feat-icon"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg></span>
                        Sertifikat Keaslian dengan QR Code terverifikasi
                    </li>
                </ul>

                <div class="auth-brand-trust">
                    <div class="auth-trust-avatars">
                        <div class="auth-trust-avatar" style="background:#537A7A">D</div>
                        <div class="auth-trust-avatar" style="background:#82A6A4">R</div>
                        <div class="auth-trust-avatar" style="background:#0B1330">P</div>
                        <div class="auth-trust-avatar" style="background:#537A7A">A</div>
                    </div>
                    <div class="auth-trust-text">
                        <strong>200+ naskah</strong> disunting oleh akademisi Indonesia
                    </div>
                </div>

                <!-- Testimonial Mini -->
                <div class="auth-testimonial" style="margin-top: 32px; background: rgba(255,255,255,0.03); border: 1.5px solid rgba(255,255,255,0.06); border-radius: 16px; padding: 20px; text-align: left; backdrop-filter: blur(10px);">
                    <div class="testi-stars" style="color: #FBBF24; font-size: 14px; margin-bottom: 8px; letter-spacing: 2px;">★★★★★</div>
                    <p style="color: rgba(255,255,255,0.85); font-size: 13px; line-height: 1.6; font-style: italic; margin-bottom: 12px; font-weight: 400;">
                        "Sangat membantu kelolosan paper saya di Scopus Q1. Pembayaran fleksibel dengan invoice resmi universitas memudahkan klaim dana penelitian DIPA."
                    </p>
                    <div class="testi-author" style="display: flex; align-items: center; gap: 10px;">
                        <div class="testi-author-avatar" style="width: 32px; height: 32px; border-radius: 50%; background: var(--teal); display: flex; align-items: center; justify-content: center; color: white; font-weight: 600; font-size: 11px;">
                            RK
                        </div>
                        <div>
                            <h4 style="color: white; font-size: 12.5px; font-weight: 600; margin: 0;">Dr. Rina Kartika</h4>
                            <p style="color: rgba(255,255,255,0.45); font-size: 11px; margin: 0;">Dosen FK, Universitas Mulawarman</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right: Form Panel -->
        <div class="auth-form-panel">
            <div class="auth-form-container">
                {{ $slot }}

                <div class="auth-footer">
                    © {{ date('Y') }} Juri Lingua Academica · <a href="{{ route('kebijakan-privasi') }}">Kebijakan Privasi</a> · <a href="{{ route('faq') }}">Bantuan</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            const btn = input.nextElementSibling;
            if (input.type === 'password') {
                input.type = 'text';
                btn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>';
            } else {
                input.type = 'password';
                btn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>';
            }
        }
    </script>
</body>
</html>
