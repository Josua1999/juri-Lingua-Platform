<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verifikasi Sertifikat — Juri Lingua Academica</title>
    <meta name="description" content="Halaman verifikasi sertifikat keaslian penyuntingan akademik Juri Lingua Academica.">

    <!-- Fonts -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/google-sans@5.0.0/index.min.css">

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
            --success: #2E7D5B;
            --success-light: #dcfce7;
            --danger: #C53030;
            --danger-light: #fee2e2;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body, h1, h2, h3, h4, h5, h6, p, span, a, div, li, ul, table, th, td, button, input, textarea, select, strong, em, sup, .font-serif {
            font-family: 'Google Sans', -apple-system, BlinkMacSystemFont, sans-serif !important;
        }

        body {
            color: var(--dark);
            background: var(--light);
            -webkit-font-smoothing: antialiased;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        h1, h2, h3, .font-serif {
            font-weight: 700;
            color: var(--navy);
        }

        a { text-decoration: none; color: inherit; }

        /* Navbar */
        .verify-nav {
            background: rgba(255,255,255,0.92);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--gray-100);
        }

        .verify-nav-inner {
            max-width: 800px;
            margin: 0 auto;
            padding: 0 32px;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .verify-nav-logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .verify-nav-logo img {
            height: 42px;
            width: auto;
            object-fit: contain;
        }

        .verify-nav-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: var(--gray-400);
        }

        /* Main */
        .verify-main {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 48px 24px;
        }

        .verify-card {
            width: 100%;
            max-width: 560px;
            background: var(--white);
            border: 1px solid var(--gray-200);
            border-radius: 24px;
            padding: 40px;
            box-shadow:
                0 4px 6px rgba(0,0,0,0.02),
                0 12px 40px rgba(11,19,48,0.06);
            animation: fadeUp 0.6s ease forwards;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(16px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Status Icon */
        .verify-status-icon {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 28px;
        }

        .verify-status-icon.valid {
            background: rgba(46,125,91,0.08);
            border: 2px solid rgba(46,125,91,0.15);
            color: var(--success);
        }

        .verify-status-icon.invalid {
            background: rgba(197,48,48,0.08);
            border: 2px solid rgba(197,48,48,0.15);
            color: var(--danger);
        }

        .verify-title {
            text-align: center;
            font-size: 24px;
            margin-bottom: 6px;
        }

        .verify-subtitle {
            text-align: center;
            font-size: 13px;
            color: var(--gray-600);
            margin-bottom: 32px;
            line-height: 1.6;
        }

        /* Detail Rows */
        .verify-details {
            border-top: 1px solid var(--gray-100);
        }

        .verify-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding: 14px 0;
            border-bottom: 1px solid var(--gray-100);
            gap: 16px;
        }

        .verify-row:last-child {
            border-bottom: none;
        }

        .verify-row-label {
            font-size: 13px;
            color: var(--gray-400);
            font-weight: 500;
            flex-shrink: 0;
        }

        .verify-row-value {
            font-size: 13px;
            font-weight: 600;
            color: var(--navy);
            text-align: right;
        }

        .verify-row-value.doc-name {
            font-style: italic;
            color: var(--dark);
            word-break: break-word;
        }

        .verify-row-value.service-type {
            color: var(--teal);
        }

        /* Footer Info */
        .verify-footer-info {
            margin-top: 28px;
            padding: 16px 20px;
            background: var(--gray-50);
            border: 1px solid var(--gray-100);
            border-radius: 14px;
            font-size: 12px;
            line-height: 1.7;
            color: var(--gray-600);
            text-align: center;
        }

        .verify-footer-info a {
            color: var(--teal);
            font-weight: 600;
        }

        .verify-footer-info a:hover {
            color: var(--navy);
        }

        /* Invalid State */
        .verify-invalid-alert {
            margin-top: 24px;
            padding: 16px 20px;
            background: rgba(197,48,48,0.04);
            border: 1px solid rgba(197,48,48,0.12);
            border-radius: 14px;
            font-size: 13px;
            color: var(--danger);
            line-height: 1.6;
            text-align: center;
        }

        .verify-invalid-alert strong {
            font-weight: 700;
        }

        /* Page Footer */
        .verify-page-footer {
            border-top: 1px solid var(--gray-100);
            background: var(--white);
            padding: 20px 32px;
            text-align: center;
            font-size: 12px;
            color: var(--gray-400);
        }

        /* Responsive */
        @media (max-width: 640px) {
            .verify-card {
                padding: 28px 24px;
                border-radius: 20px;
            }

            .verify-title {
                font-size: 20px;
            }

            .verify-row {
                flex-direction: column;
                gap: 4px;
            }

            .verify-row-value {
                text-align: left;
            }

            .verify-nav-label {
                display: none;
            }
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <header class="verify-nav">
        <div class="verify-nav-inner">
            <a href="/" class="verify-nav-logo">
                <img src="{{ asset('image/logo.png') }}" alt="Juri Lingua">
            </a>
            <span class="verify-nav-label">Sistem Verifikasi Publik</span>
        </div>
    </header>

    <!-- Main Content -->
    <main class="verify-main">
        <div class="verify-card">

            @if($valid)
                <!-- VALID STATE -->
                <div class="verify-status-icon valid">✓</div>
                <h2 class="verify-title">Sertifikat Valid & Sah</h2>
                <p class="verify-subtitle">
                    Dokumen ini telah disunting secara profesional oleh tim Juri Lingua Academica.
                </p>

                <div class="verify-details">
                    <div class="verify-row">
                        <span class="verify-row-label">Nomor Sertifikat</span>
                        <span class="verify-row-value" style="font-family:monospace;">{{ $certificate->certificate_number }}</span>
                    </div>

                    <div class="verify-row">
                        <span class="verify-row-label">Nama Berkas</span>
                        <span class="verify-row-value doc-name">"{{ $order->document->original_filename }}"</span>
                    </div>

                    <div class="verify-row">
                        <span class="verify-row-label">Penulis / Peneliti</span>
                        <span class="verify-row-value">{{ $order->user->name }}</span>
                    </div>

                    <div class="verify-row">
                        <span class="verify-row-label">Afiliasi Universitas</span>
                        <span class="verify-row-value">{{ $order->user->university ?? '-' }}</span>
                    </div>

                    <div class="verify-row">
                        <span class="verify-row-label">Jenis Layanan</span>
                        <span class="verify-row-value service-type">{{ $order->service_label }}</span>
                    </div>

                    <div class="verify-row">
                        <span class="verify-row-label">Style Bahasa</span>
                        <span class="verify-row-value">{{ ucfirst($order->language_style) }} English</span>
                    </div>

                    <div class="verify-row">
                        <span class="verify-row-label">Tanggal Penerbitan</span>
                        <span class="verify-row-value">{{ $certificate->created_at->timezone(config('jurilingua.timezone'))->format('d F Y, H:i') }} WITA</span>
                    </div>
                </div>

                <div class="verify-footer-info">
                    Reviewer jurnal ilmiah dapat mempercayai keaslian suntingan tata bahasa naskah ini.<br>
                    Untuk pertanyaan mengenai sertifikat ini, hubungi <a href="mailto:{{ $company['email'] }}">{{ $company['email'] }}</a>.
                </div>
            @else
                <!-- INVALID STATE -->
                <div class="verify-status-icon invalid">✗</div>
                <h2 class="verify-title" style="color: var(--danger);">Sertifikat Tidak Valid</h2>
                <p class="verify-subtitle">
                    Token verifikasi sertifikat tidak ditemukan di sistem kami.
                </p>

                <div class="verify-invalid-alert">
                    <strong>⚠️ PERINGATAN</strong><br>
                    Sertifikat ini kemungkinan telah dimodifikasi atau dipalsukan. Harap berhati-hati jika naskah melampirkan sertifikat Juri Lingua yang tidak terdaftar. Segera laporkan pemalsuan ini ke tim administrasi kami.
                </div>

                <div class="verify-footer-info" style="margin-top: 20px;">
                    Hubungi kami jika Anda memiliki pertanyaan: <a href="mailto:admin@jurilingua.com">admin@jurilingua.com</a>
                </div>
            @endif

        </div>
    </main>

    <!-- Footer -->
    <footer class="verify-page-footer">
        &copy; {{ date('Y') }} Juri Lingua Academica. Hak Cipta Dilindungi.
    </footer>
</body>
</html>
