<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $pageTitle ?? 'Juri Lingua Academica' }} — Platform Penyuntingan Akademik #1 di Indonesia</title>
    <meta name="description" content="{{ $metaDescription ?? 'Juri Lingua Academica — platform penyuntingan akademik terpercaya untuk dosen, peneliti, dan mahasiswa Indonesia.' }}">

    <!-- Fonts -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/google-sans@5.0.0/index.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --navy: #0B1330;
            --teal: #537A7A;
            --sage: #82A6A4;
            --dark: #111827;
            --light: #F8FAFB;
            --white: #FFFFFF;
            --gray-50: #F9FAFB;
            --gray-100: #F3F4F6;
            --gray-200: #E5E7EB;
            --gray-300: #D1D5DB;
            --gray-400: #9CA3AF;
            --gray-500: #6B7280;
            --gray-600: #4B5563;
            --success: #059669;
            --warning: #D97706;
            --error: #DC2626;
        }

        body, h1, h2, h3, h4, h5, h6, p, span, a, div, li, ul, table, th, td, button, input, textarea, select, strong, em, sup {
            font-family: 'Google Sans', -apple-system, BlinkMacSystemFont, sans-serif;
        }

        .font-serif, .pub-nav-logo-text, .pricing-card-price, .calc-result-price {
            font-family: 'DM Serif Display', Georgia, serif !important;
        }

        body {
            color: var(--dark);
            background: var(--white);
            -webkit-font-smoothing: antialiased;
            line-height: 1.6;
        }

        h1, h2, h3, .font-serif {
            font-weight: 700;
            color: var(--navy);
        }

        a { text-decoration: none; color: inherit; }

        .icon-box {
            width: 40px; height: 40px; border-radius: 12px;
            background: var(--gray-50); border: 1px solid var(--gray-100);
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0; transition: all 0.2s;
        }
        .icon-box svg { width: 20px; height: 20px; color: var(--gray-500); stroke-width: 1.5; }

        /* ===== NAVBAR ===== */
        .pub-nav {
            position: absolute; top: 0; left: 0; right: 0; z-index: 1000;
            width: 100%;
            margin: 0;
            background: transparent;
            border: none;
            border-bottom: none;
            border-radius: 0;
            box-shadow: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .pub-nav.scrolled {
            position: fixed;
            top: 0;
            background: rgba(255, 255, 255, 0.82);
            backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
            box-shadow: 0 4px 20px rgba(11, 19, 48, 0.03);
            border-bottom: none;
            border-radius: 0;
        }
        .pub-nav-inner {
            max-width: 1140px;
            margin: 0 auto;
            height: 72px; padding: 0 24px;
            display: flex; align-items: center; justify-content: space-between;
            transition: all 0.3s ease;
        }
        .pub-nav.scrolled .pub-nav-inner {
            height: 60px;
        }
        .pub-nav-logo { display: flex; align-items: center; transition: transform 0.2s; }
        .pub-nav-logo:hover { transform: scale(1.02); }
        .pub-nav-logo img { height: 38px; width: auto; object-fit: contain; transition: height 0.3s ease; }
        .pub-nav.scrolled .pub-nav-logo img { height: 32px; }

        .pub-nav-links { display: flex; align-items: center; gap: 4px; list-style: none; }
        .pub-nav-links > li { position: relative; }
        .pub-nav-links > li > a {
            font-size: 13px; font-weight: 500; color: var(--gray-600);
            padding: 8px 14px; border-radius: 100px; transition: all 0.2s ease;
            display: inline-flex; align-items: center; gap: 4px;
        }
        .pub-nav-links > li > a:hover, .pub-nav-links > li > a.active { color: var(--navy); background: rgba(83, 122, 122, 0.06); font-weight: 600; }
        .pub-nav-links > li > a svg { width: 14px; height: 14px; transition: transform 0.2s; }
        .pub-nav-links > li:hover > a svg { transform: rotate(180deg); }

        .pub-mega-menu {
            position: absolute; top: calc(100% + 8px); left: 50%; transform: translateX(-50%) translateY(4px);
            width: 460px; padding: 12px;
            background: #ffffff;
            border: 1px solid rgba(11, 19, 48, 0.08); border-radius: 16px;
            box-shadow: 0 20px 48px rgba(11, 19, 48, 0.12);
            opacity: 0; visibility: hidden; transition: all 0.2s ease;
            display: grid; grid-template-columns: 1fr 1fr; gap: 2px; z-index: 200;
        }
        .pub-nav-links > li:hover .pub-mega-menu { opacity: 1; visibility: visible; transform: translateX(-50%) translateY(0); }

        .pub-mega-item { display: flex; gap: 12px; padding: 12px; border-radius: 12px; transition: background 0.15s; }
        .pub-mega-item:hover { background: rgba(0,0,0,0.03); }
        .pub-mega-item:hover .icon-box { background: var(--navy); border-color: var(--navy); }
        .pub-mega-item:hover .icon-box svg { color: var(--white); }
        .pub-mega-text h4 { font-family: 'Inter', sans-serif; font-size: 13px; font-weight: 600; color: var(--dark); margin-bottom: 2px; }
        .pub-mega-text p { font-size: 11px; color: var(--gray-400); line-height: 1.4; }

        .pub-nav-right { display: flex; align-items: center; gap: 8px; }
        .pub-nav-login { font-size: 13px; font-weight: 600; color: var(--gray-600); padding: 8px 16px; border-radius: 8px; transition: all 0.15s; }
        .pub-nav-login:hover { color: var(--dark); background: var(--gray-50); }
        .pub-nav-cta {
            font-size: 13px; font-weight: 600; padding: 9px 20px;
            background: var(--navy); color: var(--white); border-radius: 100px;
            transition: all 0.2s; border: none; cursor: pointer;
            display: inline-flex; align-items: center; gap: 8px;
            box-shadow: 0 4px 14px rgba(11, 19, 48, 0.1);
        }
        .pub-nav-cta:hover {
            background: var(--teal);
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(11, 19, 48, 0.15);
        }
        .pub-nav-cta svg {
            width: 14px;
            height: 14px;
            transition: transform 0.2s;
        }
        .pub-nav-cta:hover svg {
            transform: translateX(2px);
        }
        .pub-nav-toggle { display: none; background: none; border: none; padding: 8px; cursor: pointer; color: var(--navy); }

        /* ===== BREADCRUMB ===== */
        .pub-breadcrumb {
            max-width: 1200px;
            margin: 0 auto;
            padding: 96px 32px 0;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: var(--gray-400);
            position: relative;
            z-index: 10;
        }

        .pub-breadcrumb a {
            color: var(--gray-400);
            font-weight: 500;
            transition: color 0.2s;
        }

        .pub-breadcrumb a:hover {
            color: var(--teal);
        }

        .pub-breadcrumb .sep {
            color: var(--gray-200);
        }

        .pub-breadcrumb .current {
            color: var(--navy);
            font-weight: 600;
        }

        /* ===== PAGE HERO ===== */
        .page-hero {
            max-width: 1200px;
            margin: 0 auto;
            padding: 56px 32px 48px;
            text-align: center;
        }

        .page-hero-eyebrow {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: var(--teal);
            margin-bottom: 12px;
        }

        .page-hero h1 {
            font-size: 44px;
            line-height: 1.15;
            letter-spacing: -0.5px;
            margin-bottom: 16px;
        }

        .page-hero p {
            font-size: 16px;
            line-height: 1.7;
            color: var(--gray-600);
            max-width: 560px;
            margin: 0 auto;
        }

        /* ===== SECTION HELPERS ===== */
        .pub-section {
            max-width: 1200px;
            margin: 0 auto;
            padding: 80px 32px;
        }

        .pub-section-alt {
            background: var(--gray-50);
            border-top: 1px solid var(--gray-100);
            border-bottom: 1px solid var(--gray-100);
        }

        .section-header {
            text-align: center;
            max-width: 560px;
            margin: 0 auto 48px;
        }

        .section-eyebrow {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: var(--teal);
            margin-bottom: 12px;
        }

        .section-title {
            font-size: 36px;
            line-height: 1.2;
            letter-spacing: -0.3px;
            margin-bottom: 16px;
        }

        .section-desc {
            font-size: 15px;
            line-height: 1.7;
            color: var(--gray-600);
        }

        .btn-primary {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 13px 28px; background: var(--navy); color: var(--white);
            font-size: 14px; font-weight: 600; border-radius: 12px;
            transition: all 0.2s; border: none; cursor: pointer; font-family: inherit;
        }
        .btn-primary:hover { background: var(--teal); transform: translateY(-1px); box-shadow: 0 4px 12px rgba(11,19,48,0.12); }
        .btn-primary svg { width: 16px; height: 16px; }

        .btn-secondary {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 13px 28px; background: transparent; color: var(--dark);
            font-size: 14px; font-weight: 600; border-radius: 12px;
            border: 1.5px solid var(--gray-200); transition: all 0.2s; cursor: pointer; font-family: inherit;
        }
        .btn-secondary:hover { border-color: var(--teal); color: var(--teal); }

        .btn-white {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 16px 36px;
            background: var(--white);
            color: var(--navy);
            font-size: 15px;
            font-weight: 700;
            border-radius: 100px;
            border: none;
            cursor: pointer;
            transition: all 0.25s;
        }

        .btn-white:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(0,0,0,0.15);
        }

        /* ===== CTA BOX (Shared) ===== */
        .pub-cta-section {
            max-width: 1200px;
            margin: 0 auto;
            padding: 80px 32px;
        }

        .pub-cta-box {
            background: var(--navy);
            border-radius: 32px;
            padding: 72px 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 48px;
            position: relative;
            overflow: hidden;
        }

        .pub-cta-box::before {
            content: '';
            position: absolute;
            top: -40px;
            right: -40px;
            width: 200px;
            height: 200px;
            border-radius: 50%;
            background: var(--teal);
            opacity: 0.1;
        }

        .pub-cta-box::after {
            content: '';
            position: absolute;
            bottom: -60px;
            left: 30%;
            width: 280px;
            height: 280px;
            border-radius: 50%;
            background: var(--sage);
            opacity: 0.06;
        }

        .pub-cta-content {
            position: relative;
            z-index: 1;
            max-width: 480px;
        }

        .pub-cta-content h2 {
            font-size: 36px;
            color: var(--white);
            margin-bottom: 16px;
            line-height: 1.2;
        }

        .pub-cta-content p {
            font-size: 15px;
            line-height: 1.7;
            color: rgba(255,255,255,0.6);
        }

        .pub-cta-actions {
            position: relative;
            z-index: 1;
            display: flex;
            flex-direction: column;
            gap: 16px;
            align-items: center;
        }

        .pub-cta-login {
            font-size: 13px;
            color: rgba(255,255,255,0.5);
        }

        .pub-cta-login a {
            color: rgba(255,255,255,0.8);
            font-weight: 600;
            text-decoration: underline;
            text-underline-offset: 2px;
        }

        .pub-cta-login a:hover {
            color: var(--white);
        }

        /* ===== FOOTER ===== */
        .pub-footer {
            background: #FAFCFD;
            border-top: 1px solid rgba(11, 19, 48, 0.05);
        }

        .pub-footer-inner {
            max-width: 1200px;
            margin: 0 auto;
            padding: 80px 32px 40px;
        }

        .pub-footer-grid {
            display: grid;
            grid-template-columns: 1.5fr 1fr 1fr 1fr;
            gap: 48px;
            margin-bottom: 64px;
        }

        .pub-footer-brand {
            max-width: 280px;
        }

        .pub-footer-logo {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }

        .pub-footer-logo img {
            height: 38px;
            width: auto;
            object-fit: contain;
        }

        .pub-footer-brand p {
            font-size: 13.5px;
            line-height: 1.75;
            color: var(--gray-600);
            margin-bottom: 24px;
        }

        .pub-footer-socials {
            display: flex;
            gap: 10px;
        }

        .pub-social-link {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: rgba(83, 122, 122, 0.05);
            border: 1px solid rgba(83, 122, 122, 0.12);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--teal);
            transition: all 0.25s ease;
        }

        .pub-social-link svg {
            width: 18px;
            height: 18px;
        }

        .pub-social-link:hover {
            background: var(--navy);
            border-color: var(--navy);
            color: var(--white);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(11, 19, 48, 0.12);
        }

        .pub-footer-col h4 {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: var(--navy);
            margin-bottom: 24px;
        }

        .pub-footer-col ul {
            list-style: none;
        }

        .pub-footer-col ul li {
            margin-bottom: 12px;
        }

        .pub-footer-col ul a {
            font-size: 13.5px;
            color: var(--gray-500);
            font-weight: 500;
            transition: all 0.25s ease;
            display: inline-block;
        }

        .pub-footer-col ul a:hover {
            color: var(--teal);
            transform: translateX(4px);
        }

        .pub-footer-bottom {
            padding-top: 32px;
            border-top: 1px solid rgba(11, 19, 48, 0.05);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .pub-footer-copy {
            font-size: 12px;
            color: var(--gray-400);
        }

        .pub-footer-legal {
            font-size: 12.5px;
            font-weight: 600;
            color: var(--navy);
        }

        /* ===== FLOATING WHATSAPP ===== */
        .pub-whatsapp {
            position: fixed;
            bottom: 24px;
            right: 24px;
            z-index: 90;
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: #25D366;
            color: var(--white);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 16px rgba(37,211,102,0.35);
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .pub-whatsapp:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 24px rgba(37,211,102,0.45);
        }

        .pub-whatsapp svg {
            width: 28px;
            height: 28px;
        }

        .pub-whatsapp-tooltip {
            position: absolute;
            right: 68px;
            top: 50%;
            transform: translateY(-50%);
            background: var(--navy);
            color: var(--white);
            font-size: 13px;
            font-weight: 600;
            padding: 8px 16px;
            border-radius: 10px;
            white-space: nowrap;
            opacity: 0;
            visibility: hidden;
            transition: all 0.25s ease;
        }

        .pub-whatsapp:hover .pub-whatsapp-tooltip {
            opacity: 1;
            visibility: visible;
        }

        /* ===== ANIMATIONS ===== */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .animate-in {
            animation: fadeUp 0.6s ease forwards;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 1024px) {
            .pub-nav-links { display: none; }
            .pub-nav-toggle { display: block; }

            .page-hero h1 { font-size: 32px; }
            .section-title { font-size: 28px; }

            .pub-cta-box {
                flex-direction: column;
                text-align: center;
                padding: 48px 32px;
            }
            .pub-cta-content { max-width: 100%; }

            .pub-footer-grid {
                grid-template-columns: 1fr 1fr;
                gap: 32px;
            }
        }

        @media (max-width: 640px) {
            .pub-footer-grid {
                grid-template-columns: 1fr;
            }
            .pub-footer-bottom {
                flex-direction: column;
                text-align: center;
            }
            .pub-section { padding: 48px 20px; }
            .pub-cta-section { padding: 48px 20px; }
        }

    </style>
    <!-- ===== PAGE-SPECIFIC STYLES (injected via slot) ===== -->
    @stack('styles')
</head>
<body>

    <!-- ===== NAVBAR ===== -->
    <nav class="pub-nav">
        <div class="pub-nav-inner">
            <a href="{{ route('home') }}" class="pub-nav-logo">
                <img src="{{ asset('image/logo.png') }}" alt="Juri Lingua">
            </a>

            <ul class="pub-nav-links">
                <!-- Layanan Dropdown -->
                <li>
                    <a href="#" class="{{ request()->is('layanan/*') ? 'active' : '' }}">
                        Layanan
                        <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg>
                    </a>
                    <div class="pub-mega-menu">
                        <a href="{{ route('layanan.detail', 'proofreading') }}" class="pub-mega-item">
                            <div class="icon-box"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg></div>
                            <div class="pub-mega-text"><h4>Proofreading</h4><p>Koreksi ejaan, grammar, & typo naskah</p></div>
                        </a>
                        <a href="{{ route('layanan.detail', 'english-editing') }}" class="pub-mega-item">
                            <div class="icon-box"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg></div>
                            <div class="pub-mega-text"><h4>English Editing</h4><p>Penyuntingan bahasa Inggris profesional</p></div>
                        </a>
                        <a href="{{ route('layanan.detail', 'similarity-check') }}" class="pub-mega-item">
                            <div class="icon-box"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg></div>
                            <div class="pub-mega-text"><h4>Similarity Check</h4><p>Parafrase profesional turunkan similarity</p></div>
                        </a>
                        <a href="{{ route('layanan.detail', 'ai-humanization') }}" class="pub-mega-item">
                            <div class="icon-box"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg></div>
                            <div class="pub-mega-text"><h4>AI Humanization</h4><p>Bypass detektor AI Turnitin</p></div>
                        </a>
                        <a href="{{ route('layanan.detail', 'publication-assistance') }}" class="pub-mega-item">
                            <div class="icon-box"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg></div>
                            <div class="pub-mega-text"><h4>Publication Assistance</h4><p>Bantuan end-to-end publikasi jurnal</p></div>
                        </a>
                    </div>
                </li>
                <li><a href="{{ route('harga') }}" class="{{ request()->is('harga') ? 'active' : '' }}">Harga</a></li>
                <li><a href="{{ route('tentang') }}" class="{{ request()->is('tentang') ? 'active' : '' }}">Tentang</a></li>
                <li><a href="{{ route('faq') }}" class="{{ request()->is('faq') ? 'active' : '' }}">FAQ</a></li>
                <li><a href="{{ route('blog') }}" class="{{ request()->is('blog') ? 'active' : '' }}">Blog</a></li>
                <li><a href="{{ route('kontak') }}" class="{{ request()->is('kontak') ? 'active' : '' }}">Kontak</a></li>
            </ul>

            <div class="pub-nav-right">
                @auth
                    <a href="{{ route('dashboard') }}" class="pub-nav-cta">
                        <span>Dasbor Saya</span>
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" width="16" height="16"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="pub-nav-login">Masuk</a>
                    <a href="{{ route('register') }}" class="pub-nav-cta">
                        <span>Daftar Gratis</span>
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" width="16" height="16"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                @endauth
            </div>

            <!-- Mobile Toggle -->
            <button class="pub-nav-toggle" onclick="document.querySelector('.pub-nav-links').classList.toggle('show')">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 12h18M3 6h18M3 18h18"/></svg>
            </button>
        </div>
    </nav>

    <!-- Breadcrumb (optional) -->
    @isset($breadcrumbs)
    <div class="pub-breadcrumb">
        <a href="{{ route('home') }}">Beranda</a>
        @foreach($breadcrumbs as $crumb)
            <span class="sep">›</span>
            @if($loop->last)
                <span class="current">{{ $crumb['label'] }}</span>
            @else
                <a href="{{ $crumb['url'] }}">{{ $crumb['label'] }}</a>
            @endif
        @endforeach
    </div>
    @endisset

    <!-- Main Content -->
    <main>
        {{ $slot }}
    </main>

    <!-- ===== CTA SECTION (optional, controlled via $showCta) ===== -->
    @if($showCta ?? true)
    <section class="pub-cta-section">
        <div class="pub-cta-box">
            <div class="pub-cta-content">
                <h2>Siap Meningkatkan Kualitas Publikasi Anda?</h2>
                <p>Daftarkan akun gratis Anda sekarang. Pantau progres naskah secara real-time, unduh sertifikat keaslian, dan nikmati layanan penyuntingan profesional.</p>
            </div>
            <div class="pub-cta-actions">
                <a href="{{ route('register') }}" class="btn-white">
                    Buat Akun Gratis
                    <svg viewBox="0 0 20 20" fill="currentColor" width="18" height="18"><path fill-rule="evenodd" d="M3 10a.75.75 0 01.75-.75h10.638L10.23 5.29a.75.75 0 111.04-1.08l5.5 5.25a.75.75 0 010 1.08l-5.5 5.25a.75.75 0 11-1.04-1.08l4.158-3.96H3.75A.75.75 0 013 10z" clip-rule="evenodd"/></svg>
                </a>
                <span class="pub-cta-login">Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a></span>
            </div>
        </div>
    </section>
    @endif

    <!-- ===== FOOTER ===== -->
    <footer class="pub-footer">
        <div class="pub-footer-inner">
            <div class="pub-footer-grid">
                <!-- Brand Column -->
                <div class="pub-footer-brand">
                    <div class="pub-footer-logo">
                        <img src="{{ asset('image/logo.png') }}" alt="Juri Lingua">
                    </div>
                    <p>Platform penyuntingan akademik terpercaya #1 di Indonesia untuk dosen, peneliti, dan mahasiswa.</p>
                    <div class="pub-footer-socials">
                        <a href="https://instagram.com/jurilingua" target="_blank" rel="noopener" class="pub-social-link" aria-label="Instagram">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
                        </a>
                        <a href="https://linkedin.com/company/jurilingua" target="_blank" rel="noopener" class="pub-social-link" aria-label="LinkedIn">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path><rect x="2" y="9" width="4" height="12"></rect><circle cx="4" cy="4" r="2"></circle></svg>
                        </a>
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', config('jurilingua.company.phone', '6281234567890')) }}" target="_blank" rel="noopener" class="pub-social-link" aria-label="WhatsApp">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>
                        </a>
                    </div>
                </div>

                <!-- Layanan -->
                <div class="pub-footer-col">
                    <h4>Layanan</h4>
                    <ul>
                        <li><a href="{{ route('layanan.detail', 'proofreading') }}">Proofreading</a></li>
                        <li><a href="{{ route('layanan.detail', 'english-editing') }}">English Editing</a></li>
                        <li><a href="{{ route('layanan.detail', 'similarity-check') }}">Similarity Check</a></li>
                        <li><a href="{{ route('layanan.detail', 'ai-humanization') }}">AI Humanization</a></li>
                        <li><a href="{{ route('layanan.detail', 'publication-assistance') }}">Publication Assistance</a></li>
                    </ul>
                </div>

                <!-- Perusahaan -->
                <div class="pub-footer-col">
                    <h4>Perusahaan</h4>
                    <ul>
                        <li><a href="{{ route('tentang') }}">Tentang Kami</a></li>
                        <li><a href="{{ route('harga') }}">Harga</a></li>
                        <li><a href="{{ route('kontak') }}">Kontak</a></li>
                        <li><a href="{{ route('faq') }}">FAQ</a></li>
                    </ul>
                </div>

                <!-- Bantuan -->
                <div class="pub-footer-col">
                    <h4>Bantuan</h4>
                    <ul>
                        <li><a href="{{ route('konsultasi') }}">Konsultasi Gratis</a></li>
                        <li><a href="{{ route('faq') }}">Pusat Bantuan</a></li>
                        <li><a href="{{ route('kebijakan-privasi') }}">Kebijakan Privasi</a></li>
                        <li><a href="{{ route('ketentuan-layanan') }}">Ketentuan Layanan</a></li>
                    </ul>
                </div>
            </div>

            <div class="pub-footer-bottom">
                <span class="pub-footer-copy">&copy; {{ date('Y') }} Juri Lingua Academica. Hak Cipta Dilindungi.</span>
                <span class="pub-footer-legal">PT Juri Lingua Nusantara</span>
            </div>
        </div>
    </footer>

    <!-- ===== FLOATING WHATSAPP ===== -->
    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', config('jurilingua.company.phone', '6281234567890')) }}?text={{ urlencode('Halo Juri Lingua, saya ingin bertanya tentang layanan penyuntingan akademik.') }}" target="_blank" rel="noopener" class="pub-whatsapp">
        <span class="pub-whatsapp-tooltip">Chat dengan kami</span>
        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
    </a>

    <script>
        window.addEventListener('scroll', () => {
            const nav = document.querySelector('.pub-nav');
            if (nav) {
                if (window.scrollY > 20) {
                    nav.classList.add('scrolled');
                } else {
                    nav.classList.remove('scrolled');
                }
            }
        });
    </script>

    @stack('scripts')
</body>
</html>
