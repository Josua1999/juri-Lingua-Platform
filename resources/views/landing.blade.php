<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Juri Lingua — Premium Academic Editing & Proofreading</title>
    <meta name="description" content="Platform penyuntingan akademik terpercaya untuk dosen, peneliti, dan mahasiswa Indonesia.">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/google-sans@5.0.0/index.min.css">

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
            --gray-700: #374151;
            --glass: rgba(255,255,255,0.6);
            --glass-border: rgba(255,255,255,0.18);
            --glass-shadow: rgba(11,19,48,0.04);
            --success: #059669;
            --error: #DC2626;
            --radius: 16px;
            --radius-lg: 24px;
            --radius-xl: 32px;
        }

        body, h1, h2, h3, h4, h5, h6, p, span, a, div, li, ul, table, th, td, button, input, textarea, select, strong, em, sup {
            font-family: 'Google Sans', -apple-system, BlinkMacSystemFont, sans-serif !important;
        }

        body {
            color: var(--dark);
            background: var(--white);
            -webkit-font-smoothing: antialiased;
            line-height: 1.6;
        }

        h1, h2, h3 { font-weight: 700; color: var(--navy); }
        a { text-decoration: none; color: inherit; }

        .container { max-width: 1140px; margin: 0 auto; padding: 0 24px; }

        /* ===== BUTTONS ===== */
        .btn-primary {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 13px 28px; background: var(--navy); color: var(--white);
            font-size: 14px; font-weight: 600; border-radius: 12px;
            transition: all 0.2s; border: none; cursor: pointer;
            font-family: inherit;
        }
        .btn-primary:hover { background: var(--teal); transform: translateY(-1px); box-shadow: 0 4px 12px rgba(11,19,48,0.12); }
        .btn-primary svg { width: 16px; height: 16px; }

        .btn-ghost {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 13px 28px; background: transparent; color: var(--dark);
            font-size: 14px; font-weight: 600; border-radius: 12px;
            border: 1.5px solid var(--gray-200); transition: all 0.2s;
            cursor: pointer; font-family: inherit;
        }
        .btn-ghost:hover { border-color: var(--teal); color: var(--teal); }

        /* ===== ICON WRAPPER ===== */
        .icon-box {
            width: 40px; height: 40px; border-radius: 12px;
            background: var(--gray-50); border: 1px solid var(--gray-100);
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0; transition: all 0.2s;
        }
        .icon-box svg { width: 20px; height: 20px; color: var(--gray-500); stroke-width: 1.5; }

        /* ===== NAVBAR ===== */
        .nav {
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
        .nav.scrolled {
            position: fixed;
            top: 0;
            background: rgba(255, 255, 255, 0.82);
            backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
            box-shadow: 0 4px 20px rgba(11, 19, 48, 0.03);
            border-bottom: none;
        }
        .nav-inner {
            max-width: 1140px;
            margin: 0 auto;
            height: 72px; padding: 0 24px;
            display: flex; align-items: center; justify-content: space-between;
            transition: all 0.3s ease;
        }
        .nav.scrolled .nav-inner {
            height: 60px;
        }
        .nav-logo { display: flex; align-items: center; transition: transform 0.2s; }
        .nav-logo:hover { transform: scale(1.02); }
        .nav-logo img { height: 38px; width: auto; object-fit: contain; transition: height 0.3s ease; }
        .nav.scrolled .nav-logo img { height: 32px; }
 
        .nav-links { display: flex; align-items: center; gap: 4px; list-style: none; }
        .nav-links > li { position: relative; }
        .nav-links > li > a {
            font-size: 13px; font-weight: 500; color: var(--gray-600);
            padding: 8px 14px; border-radius: 100px; transition: all 0.2s ease;
            display: inline-flex; align-items: center; gap: 4px;
        }
        .nav-links > li > a:hover { color: var(--navy); background: rgba(83, 122, 122, 0.06); }
        .nav-links > li > a svg { width: 14px; height: 14px; transition: transform 0.2s; }
        .nav-links > li:hover > a svg { transform: rotate(180deg); }
 
        /* Mega Menu — Glass */
        .nav-mega {
            position: absolute; top: calc(100% + 8px); left: 50%; transform: translateX(-50%) translateY(4px);
            width: 460px; padding: 12px;
            background: #ffffff;
            border: 1px solid rgba(11, 19, 48, 0.08); border-radius: var(--radius);
            box-shadow: 0 20px 48px rgba(11, 19, 48, 0.12);
            opacity: 0; visibility: hidden; transition: all 0.2s ease;
            display: grid; grid-template-columns: 1fr 1fr; gap: 2px; z-index: 200;
        }
        .nav-links > li:hover .nav-mega { opacity: 1; visibility: visible; transform: translateX(-50%) translateY(0); }
 
        .nav-mega-item {
            display: flex; gap: 12px; padding: 12px; border-radius: 12px; transition: background 0.15s;
        }
        .nav-mega-item:hover { background: rgba(0,0,0,0.03); }
        .nav-mega-item:hover .icon-box { background: var(--navy); border-color: var(--navy); }
        .nav-mega-item:hover .icon-box svg { color: var(--white); }
        .nav-mega-text h4 { font-family: 'Inter', sans-serif; font-size: 13px; font-weight: 600; color: var(--dark); margin-bottom: 2px; }
        .nav-mega-text p { font-size: 11px; color: var(--gray-400); line-height: 1.4; }
 
        .nav-actions { display: flex; align-items: center; gap: 8px; }
        .nav-login { font-size: 13px; font-weight: 600; color: var(--gray-600); padding: 8px 16px; border-radius: 8px; transition: all 0.15s; }
        .nav-login:hover { color: var(--dark); background: var(--gray-50); }
        .nav-cta {
            font-size: 13px; font-weight: 600; padding: 9px 22px;
            background: var(--navy); color: var(--white); border-radius: 100px;
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 12px rgba(11, 19, 48, 0.08);
        }
        .nav-cta:hover {
            background: var(--teal);
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(11, 19, 48, 0.15);
        }
        .nav-cta svg {
            width: 14px; height: 14px;
            stroke-width: 2.5;
            transition: transform 0.2s ease;
        }
        .nav-cta:hover svg {
            transform: translateX(2px);
        }

        /* ===== HERO ===== */
        .hero {
            min-height: 100vh;
            display: flex; flex-direction: column;
            justify-content: center;
            position: relative;
            background-image: 
                radial-gradient(circle at 50% 30%, rgba(255, 255, 255, 0.75) 0%, rgba(248, 250, 251, 0.92) 60%, #ffffff 100%), 
                url('{{ asset("image/academic_proofreading_bg.png") }}');
            background-size: cover;
            background-position: center top;
            background-repeat: no-repeat;
            overflow: visible; /* To allow floating cards and stats bar overlap */
        }
        .hero-grid-overlay {
            position: absolute;
            inset: 0;
            background-image: 
                linear-gradient(rgba(11, 19, 48, 0.018) 1px, transparent 1px),
                linear-gradient(90deg, rgba(11, 19, 48, 0.018) 1px, transparent 1px);
            background-size: 56px 56px;
            background-position: center top;
            z-index: 1;
            pointer-events: none;
        }
        .hero-bottom-fade {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 120px;
            background: linear-gradient(to bottom, rgba(255, 255, 255, 0) 0%, #F8FAFB 100%);
            z-index: 2;
            pointer-events: none;
        }
        .hero-bg-glows-container {
            position: absolute;
            inset: 0;
            overflow: hidden;
            z-index: 0;
            pointer-events: none;
        }
        .hero-bg-glow {
            position: absolute;
            border-radius: 50%;
            filter: blur(120px);
            opacity: 0.35;
            mix-blend-mode: multiply;
            animation: floatGlow 18s ease-in-out infinite;
        }
        .hero-bg-glow.glow-1 {
            width: 480px; height: 480px;
            background: radial-gradient(circle, rgba(83, 122, 122, 0.25) 0%, rgba(130, 166, 164, 0.05) 100%);
            top: -10%; left: 10%;
            animation-duration: 20s;
        }
        .hero-bg-glow.glow-2 {
            width: 520px; height: 520px;
            background: radial-gradient(circle, rgba(11, 19, 48, 0.07) 0%, rgba(83, 122, 122, 0.02) 100%);
            bottom: 15%; right: 8%;
            animation-duration: 24s;
            animation-delay: -5s;
        }
        .hero-bg-glow.glow-3 {
            width: 350px; height: 350px;
            background: radial-gradient(circle, rgba(130, 166, 164, 0.2) 0%, rgba(255, 255, 255, 0) 100%);
            top: 20%; right: 25%;
            animation-duration: 15s;
            animation-delay: -2s;
        }
        @keyframes floatGlow {
            0%, 100% { transform: translate(0, 0) scale(1); }
            33% { transform: translate(30px, -40px) scale(1.08); }
            66% { transform: translate(-20px, 20px) scale(0.95); }
        }

        .hero-content {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 130px 0 64px;
            position: relative;
            z-index: 2;
        }
        .hero-text-wrap {
            max-width: 820px;
            margin: 0 auto;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        
        .hero-eyebrow {
            display: inline-flex; align-items: center; gap: 10px;
            padding: 8px 16px 8px 12px;
            background: rgba(255, 255, 255, 0.7);
            border: 1px solid rgba(83, 122, 122, 0.2);
            box-shadow: 0 4px 14px rgba(11, 19, 48, 0.02), inset 0 1px 0 rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-radius: 100px; font-size: 13px; font-weight: 600; color: var(--navy); margin-bottom: 24px;
            position: relative;
            transition: all 0.3s ease;
        }
        .hero-eyebrow:hover {
            border-color: rgba(83, 122, 122, 0.35);
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(11, 19, 48, 0.04);
        }
        .hero-dot-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            width: 8px;
            height: 8px;
        }
        .hero-dot {
            width: 8px; height: 8px;
            background: var(--teal);
            border-radius: 50%;
        }
        .hero-dot-pulse {
            position: absolute;
            width: 18px; height: 18px;
            border: 2px solid rgba(83, 122, 122, 0.4);
            border-radius: 50%;
            animation: dotPulse 2s cubic-bezier(0.16, 1, 0.3, 1) infinite;
        }
        @keyframes dotPulse {
            0% { transform: scale(0.5); opacity: 1; }
            100% { transform: scale(1.6); opacity: 0; }
        }

        .hero h1 {
            font-size: 54px;
            line-height: 1.15;
            letter-spacing: -1.5px;
            margin-bottom: 24px;
            color: var(--navy);
            font-weight: 800;
        }
        .hero h1 em {
            font-style: normal;
            background: linear-gradient(135deg, var(--navy) 0%, var(--teal) 55%, var(--sage) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            display: inline-block;
            position: relative;
        }
        .hero h1 em::after {
            content: '';
            position: absolute;
            bottom: 2px; left: 0; width: 100%; height: 3px;
            background: linear-gradient(90deg, rgba(83, 122, 122, 0) 0%, rgba(83, 122, 122, 0.35) 50%, rgba(130, 166, 164, 0) 100%);
            border-radius: 2px;
        }
        .hero-desc {
            font-size: 16px;
            line-height: 1.75;
            color: var(--gray-600);
            max-width: 620px;
            margin-bottom: 36px;
        }
        .hero-cta { display: flex; gap: 16px; justify-content: center; }

        .hero-cta .btn-primary {
            padding: 10px 10px 10px 28px;
            font-size: 14.5px;
            border-radius: 100px;
            background: var(--navy);
            color: var(--white);
            display: inline-flex;
            align-items: center;
            gap: 16px;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            border: none;
            cursor: pointer;
            font-weight: 600;
            box-shadow: 0 4px 18px rgba(11, 19, 48, 0.12);
        }
        .btn-accent-circle {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: var(--sage);
            color: var(--navy);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            flex-shrink: 0;
        }
        .btn-accent-circle svg {
            width: 16px; height: 16px;
            fill: none; stroke: currentColor; stroke-width: 2;
        }
        .hero-cta .btn-primary:hover {
            transform: translateY(-2px);
            background: var(--teal);
            box-shadow: 0 8px 24px rgba(11, 19, 48, 0.2);
        }
        .hero-cta .btn-primary:hover .btn-accent-circle {
            background: var(--navy);
            color: var(--white);
            transform: rotate(360deg);
        }

        .hero-cta .btn-ghost {
            padding: 10px 28px;
            font-size: 14.5px;
            border-radius: 100px;
            background: rgba(255, 255, 255, 0.75);
            border: 1px solid rgba(11, 19, 48, 0.12);
            color: var(--navy);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            display: inline-flex; align-items: center; gap: 8px; font-weight: 600;
        }
        .hero-cta .btn-ghost:hover {
            background: var(--light);
            border-color: var(--teal);
            color: var(--teal);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(11, 19, 48, 0.05);
        }

        /* Hero Dashboard Mockup Structure */
        .hero-dashboard-wrapper {
            width: 100%;
            max-width: 900px;
            margin: 64px auto 0;
            position: relative;
        }
        .hero-dashboard-mockup {
            width: 100%;
            background: rgba(255, 255, 255, 0.85);
            border: 1px solid rgba(255, 255, 255, 0.8);
            box-shadow: 0 30px 60px rgba(11, 19, 48, 0.06), inset 0 1px 0 rgba(255, 255, 255, 0.8);
            border-radius: 24px;
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            padding: 24px;
            display: flex;
            flex-direction: column;
            gap: 20px;
            text-align: left;
            position: relative;
            z-index: 2;
        }
        
        .mockup-window-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid rgba(11, 19, 48, 0.05);
            padding-bottom: 16px;
            margin-bottom: 4px;
        }
        .mockup-window-dots {
            display: flex;
            gap: 6px;
        }
        .mockup-window-dot {
            width: 10px; height: 10px;
            border-radius: 50%;
        }
        .mockup-window-dot.red { background: #FF5F56; }
        .mockup-window-dot.yellow { background: #FFBD2E; }
        .mockup-window-dot.green { background: #27C93F; }
        
        .mockup-window-path {
            background: rgba(11, 19, 48, 0.04);
            padding: 4px 16px;
            border-radius: 6px;
            font-size: 11px;
            color: var(--gray-500);
            font-family: monospace;
        }
        .mockup-window-status {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 11px;
            font-weight: 600;
            color: var(--gray-600);
        }
        .mockup-pulse-dot {
            width: 7px; height: 7px;
            background: #10B981;
            border-radius: 50%;
            position: relative;
        }
        .mockup-pulse-dot::after {
            content: '';
            position: absolute;
            inset: -4px;
            border: 1px solid rgba(16, 185, 129, 0.6);
            border-radius: 50%;
            animation: dotPulse 2s infinite;
        }

        .mockup-grid {
            display: grid;
            grid-template-columns: 1.15fr 0.85fr;
            gap: 20px;
        }
        .mockup-card {
            background: var(--white);
            border: 1px solid rgba(11, 19, 48, 0.03);
            box-shadow: 0 4px 12px rgba(11, 19, 48, 0.015);
            border-radius: 16px;
            padding: 18px;
        }
        .mockup-card-title {
            font-size: 12.5px;
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .mockup-card-title svg {
            width: 15px; height: 15px;
            color: var(--teal);
            stroke-width: 2;
        }

        /* Floating glass badges */
        .hero-badge-float-container {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            pointer-events: none;
            z-index: 10;
        }
        .hero-badge-float {
            position: absolute;
            pointer-events: auto;
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.75);
            box-shadow: 0 20px 40px rgba(11, 19, 48, 0.08), 0 2px 6px rgba(11, 19, 48, 0.02);
            border-radius: 16px;
            padding: 12px 18px;
            display: flex;
            align-items: center;
            gap: 12px;
            width: max-content;
            max-width: 250px;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .hero-badge-float:hover {
            transform: scale(1.05) translateY(-5px) !important;
            box-shadow: 0 28px 56px rgba(11, 19, 48, 0.12);
        }
        .hero-badge-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: rgba(83, 122, 122, 0.08);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            color: var(--teal);
        }
        .hero-badge-icon svg {
            width: 18px;
            height: 18px;
            color: var(--teal);
            stroke-width: 2;
        }
        .hero-badge-float-text {
            font-size: 12px; font-weight: 700; color: var(--navy); line-height: 1.35;
        }
        .hero-badge-float-text span {
            display: block; font-weight: 500; font-size: 10px; color: var(--gray-500); margin-top: 1px;
        }
        
        .hero-badge-float.b1 {
            left: -80px;
            top: 18%;
            animation: floatBadgeB1 6s ease-in-out infinite;
        }
        .hero-badge-float.b2 {
            right: -70px;
            top: 10%;
            animation: floatBadgeB2 6.5s ease-in-out infinite;
        }
        .hero-badge-float.b3 {
            left: -50px;
            top: 65%;
            animation: floatBadgeB3 7s ease-in-out infinite;
        }

        @keyframes floatBadgeB1 {
            0%, 100% { transform: translateY(0) rotate(-2deg); }
            50% { transform: translateY(-10px) rotate(-1deg); }
        }
        @keyframes floatBadgeB2 {
            0%, 100% { transform: translateY(0) rotate(1deg); }
            50% { transform: translateY(-12px) rotate(2deg); }
        }
        @keyframes floatBadgeB3 {
            0%, 100% { transform: translateY(0) rotate(-1deg); }
            50% { transform: translateY(-8px) rotate(1deg); }
        }

        /* Decorative dots */
        .hero-dots {
            position: absolute;
            z-index: 1;
        }
        .hero-dots.dots-tl { top: -8px; left: 6%; }
        .hero-dots.dots-br { bottom: 4%; right: 2%; }
        .hero-dots circle { fill: var(--gray-200); }

        /* Hero Stats Bar — overlapping glassmorphic floating deck */
        .hero-stats-bar {
            background: rgba(255, 255, 255, 0.78);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border: 1px solid rgba(255, 255, 255, 0.6);
            border-radius: 24px;
            box-shadow: 0 15px 35px rgba(11, 19, 48, 0.05), inset 0 1px 0 rgba(255, 255, 255, 0.8);
            position: relative;
            z-index: 10;
            max-width: 1140px;
            width: calc(100% - 48px);
            margin: 48px auto 0;
            transform: translateY(50%);
            transition: all 0.3s ease;
        }
        .hero-stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            padding: 24px;
        }
        .hero-stat-item {
            display: flex;
            align-items: center;
            gap: 16px;
            text-align: left;
            position: relative;
            padding: 10px 16px;
            border-radius: 16px;
            transition: all 0.3s ease;
        }
        .hero-stat-item:hover {
            background: rgba(83, 122, 122, 0.06);
            transform: translateY(-2px);
        }
        .hero-stat-item:not(:last-child)::after {
            content: '';
            position: absolute;
            right: -8px;
            top: 50%;
            transform: translateY(-50%);
            width: 1px;
            height: 36px;
            background: rgba(11, 19, 48, 0.08);
        }
        .hero-stat-icon-box {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: rgba(83, 122, 122, 0.08);
            color: var(--teal);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .hero-stat-item:hover .hero-stat-icon-box {
            background: var(--teal);
            color: var(--white);
            box-shadow: 0 4px 12px rgba(83, 122, 122, 0.2);
            transform: scale(1.05);
        }
        .hero-stat-icon-box svg {
            width: 20px;
            height: 20px;
            stroke-width: 1.75;
        }
        .hero-stat-content {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }
        .hero-stat-number {
            font-size: 24px;
            font-weight: 800;
            color: var(--navy);
            line-height: 1.1;
            display: flex;
            align-items: baseline;
            gap: 1px;
        }
        .hero-stat-number span {
            font-size: 13px;
            font-weight: 700;
            color: var(--teal);
        }
        .hero-stat-label {
            font-size: 12px;
            font-weight: 600;
            color: var(--gray-500);
            line-height: 1.35;
        }

        /* ===== TRUST STRIP (inside testimonials) ===== */
        .trust-strip {
            display: flex; align-items: center; justify-content: center;
            gap: 32px; flex-wrap: wrap;
            margin-bottom: 48px; padding: 24px 32px;
            background: rgba(255,255,255,0.6); backdrop-filter: blur(12px);
            border: 1px solid rgba(0,0,0,0.04); border-radius: 20px;
        }
        .trust-strip-left { display: flex; align-items: center; gap: 12px; }
        .trust-strip-avatars { display: flex; }
        .trust-strip-avatar {
            width: 30px; height: 30px; border-radius: 50%; background: var(--teal);
            color: var(--white); display: flex; align-items: center; justify-content: center;
            font-size: 10px; font-weight: 700; border: 2px solid var(--white); margin-left: -6px;
        }
        .trust-strip-avatar:first-child { margin-left: 0; }
        .trust-strip-info strong { font-size: 13px; color: var(--dark); }
        .trust-strip-info span { display: block; font-size: 11px; color: var(--gray-400); margin-top: 1px; }
        .trust-strip-divider { width: 1px; height: 32px; background: var(--gray-200); }
        .trust-strip-rating { display: flex; align-items: center; gap: 6px; }
        .trust-strip-rating svg { width: 14px; height: 14px; color: #F59E0B; }
        .trust-strip-rating-text { font-size: 13px; font-weight: 700; color: var(--dark); }
        .trust-strip-rating-sub { font-size: 11px; color: var(--gray-400); margin-left: 2px; font-weight: 400; }
        .trust-strip-divider2 { width: 1px; height: 32px; background: var(--gray-200); }
        .trust-strip-badges { display: flex; align-items: center; gap: 6px; }
        .trust-strip-badge {
            padding: 5px 12px; background: var(--white); border: 1px solid var(--gray-100);
            border-radius: 8px; font-size: 11px; font-weight: 600; color: var(--gray-600);
        }

        /* ===== (Stats now inside hero — see .hero-stats-bar above) ===== */

        /* ===== SECTION SHARED ===== */
        .section { padding: 88px 0; }
        .section-alt { background: var(--gray-50); border-top: 1px solid var(--gray-100); border-bottom: 1px solid var(--gray-100); }
        .section-header { text-align: center; max-width: 520px; margin: 0 auto 48px; }
        .section-eyebrow { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 1.5px; color: var(--teal); margin-bottom: 10px; }
        .section-title { font-size: 32px; line-height: 1.2; margin-bottom: 12px; }
        .section-desc { font-size: 14px; line-height: 1.7; color: var(--gray-500); }

        /* ===== SERVICES REDESIGN (REF: USER IMAGE STYLE) ===== */
        .services-section-header {
            margin-bottom: 56px;
            width: 100%;
        }
        .services-header-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
            flex-wrap: wrap;
            gap: 12px;
        }
        .services-badge-pill {
            background: var(--navy);
            color: var(--white);
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 6px 14px;
            border-radius: 30px;
            display: inline-block;
        }
        .services-tagline {
            font-size: 13px;
            font-weight: 500;
            color: var(--gray-500);
            letter-spacing: 0.2px;
        }
        .services-section-title {
            font-size: 38px;
            line-height: 1.25;
            color: var(--navy);
            font-weight: 700;
            max-width: 980px;
            letter-spacing: -0.5px;
            margin: 0;
        }
        .services-section-title span.highlight-teal { color: var(--teal); }
        .services-section-title span.highlight-sage { color: var(--sage); }

        /* ===== SERVICES CAROUSEL ===== */
        .services-carousel-wrapper {
            position: relative;
            overflow: hidden;
            width: 100%;
            margin-top: 48px;
            padding: 10px 0 24px 0; /* padding to prevent card hover shadows from being clipped */
            cursor: grab;
        }
        .services-carousel-wrapper:active {
            cursor: grabbing;
        }
        .services-carousel-track {
            display: flex;
            gap: 28px;
            transition: transform 0.6s cubic-bezier(0.2, 0.9, 0.3, 1);
            will-change: transform;
            width: 100%;
        }
        .services-carousel-track .service-card {
            flex: 0 0 calc(33.333% - 19px); /* 3 cards on desktop */
            min-width: 320px;
            box-sizing: border-box;
            user-select: none;
            -webkit-user-drag: none;
            grid-column: auto !important; 
        }

        .service-card {
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            border-radius: 32px;
            padding: 36px 36px 32px 36px;
            min-height: 440px;
            transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            border: 1px solid rgba(11, 19, 48, 0.05);
            box-shadow: 0 4px 20px rgba(11, 19, 48, 0.02);
            text-decoration: none;
            cursor: pointer;
        }
        .service-card > * {
            position: relative;
            z-index: 2;
        }
        .service-card:hover {
            transform: translateY(-8px);
        }

        /* Card Themes & Colors */
        .card-proofreading {
            background-image: 
                linear-gradient(135deg, rgba(226, 234, 233, 0.88) 0%, rgba(226, 234, 233, 0.98) 100%), 
                url('{{ asset("image/service_proofreading.png") }}');
            background-size: cover;
            background-position: center;
            color: var(--navy);
        }
        .card-proofreading:hover {
            box-shadow: 0 20px 40px rgba(83, 122, 122, 0.12);
        }
        .card-english-editing {
            background-image: 
                linear-gradient(135deg, rgba(68, 102, 102, 0.88) 0%, rgba(68, 102, 102, 0.98) 100%), 
                url('{{ asset("image/service_english_editing.png") }}');
            background-size: cover;
            background-position: center;
            color: var(--white);
        }
        .card-english-editing:hover {
            box-shadow: 0 20px 40px rgba(74, 109, 107, 0.25);
        }
        .card-similarity {
            background-image: 
                linear-gradient(135deg, rgba(131, 168, 166, 0.88) 0%, rgba(131, 168, 166, 0.98) 100%), 
                url('{{ asset("image/service_similarity_check.png") }}');
            background-size: cover;
            background-position: center;
            color: var(--navy);
        }
        .card-similarity:hover {
            box-shadow: 0 20px 40px rgba(131, 168, 166, 0.18);
        }
        .card-ai-humanization {
            background-image: 
                linear-gradient(135deg, rgba(17, 26, 54, 0.88) 0%, rgba(17, 26, 54, 0.98) 100%), 
                url('{{ asset("image/service_ai_humanization.png") }}');
            background-size: cover;
            background-position: center;
            color: var(--white);
        }
        .card-ai-humanization:hover {
            box-shadow: 0 20px 40px rgba(17, 26, 54, 0.3);
        }
        .card-publication {
            background-image: 
                linear-gradient(135deg, rgba(232, 218, 185, 0.88) 0%, rgba(232, 218, 185, 0.98) 100%), 
                url('{{ asset("image/service_publication_assistance.png") }}');
            background-size: cover;
            background-position: center;
            color: var(--navy);
        }
        .card-publication:hover {
            box-shadow: 0 20px 40px rgba(232, 218, 185, 0.25);
        }

        /* Carousel Navigation Controls in Header */
        .services-carousel-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 40px;
            margin-bottom: 56px;
            width: 100%;
        }
        .services-header-left {
            flex: 1;
        }
        .carousel-controls {
            display: flex;
            gap: 12px;
            margin-bottom: 8px;
        }
        .carousel-control-btn {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: var(--white);
            border: 1px solid rgba(11, 19, 48, 0.08);
            color: var(--navy);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 12px rgba(11, 19, 48, 0.03);
        }
        .carousel-control-btn:hover {
            background: var(--navy);
            color: var(--white);
            border-color: var(--navy);
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(11, 19, 48, 0.12);
        }
        .carousel-control-btn:active {
            transform: translateY(0);
        }
        .carousel-control-btn svg {
            width: 18px;
            height: 18px;
        }

        /* Carousel Dots Pagination */
        .carousel-dots {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            margin-top: 24px;
        }
        .carousel-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--gray-300);
            border: none;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            padding: 0;
        }
        .carousel-dot.active {
            background: var(--teal);
            width: 24px;
            border-radius: 4px;
        }

        /* Card Header */
        .service-card-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 24px;
            width: 100%;
        }
        .service-card h3 {
            font-size: 22px;
            font-weight: 700;
            line-height: 1.2;
            margin: 0;
            color: inherit;
        }
        .service-badge-group {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 6px;
        }
        .service-status-pill {
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 3px 8px;
            border-radius: 20px;
            display: inline-block;
        }
        .card-dark-theme .service-status-pill {
            background: rgba(255, 255, 255, 0.15);
            color: var(--white);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .card-light-theme .service-status-pill {
            background: rgba(11, 19, 48, 0.06);
            color: var(--navy);
            border: 1px solid rgba(11, 19, 48, 0.1);
        }
        .service-price-pill {
            font-size: 10px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 20px;
            display: inline-block;
            white-space: nowrap;
        }
        .card-dark-theme .service-price-pill {
            background: rgba(255, 255, 255, 0.1);
            color: var(--white);
        }
        .card-light-theme .service-price-pill {
            background: rgba(11, 19, 48, 0.05);
            color: var(--navy);
        }

        /* Card Content */
        .service-card-body {
            display: flex;
            flex-direction: column;
            flex-grow: 1;
            margin-bottom: 24px;
        }
        .service-card-desc {
            font-size: 13px;
            line-height: 1.6;
            margin: 0 0 20px 0;
        }
        .card-dark-theme .service-card-desc { color: rgba(255, 255, 255, 0.8); }
        .card-light-theme .service-card-desc { color: rgba(11, 19, 48, 0.7); }

        .service-card-features {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 8px;
            border-top: 1px solid rgba(0, 0, 0, 0.05);
            padding-top: 16px;
        }
        .card-dark-theme .service-card-features {
            border-top-color: rgba(255, 255, 255, 0.1);
        }
        .service-card-features li {
            font-size: 12px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .card-dark-theme .service-card-features li { color: rgba(255, 255, 255, 0.9); }
        .card-light-theme .service-card-features li { color: rgba(11, 19, 48, 0.8); }
        
        .service-card-features .check-icon {
            width: 14px;
            height: 14px;
            stroke-width: 2.5;
            flex-shrink: 0;
        }
        .card-dark-theme .service-card-features .check-icon { color: rgba(255, 255, 255, 0.8); }
        .card-light-theme .service-card-features .check-icon { color: var(--navy); }

        /* Card Footer */
        .service-card-footer {
            display: flex;
            align-items: center;
            margin-top: auto;
            padding-top: 16px;
            border-top: 1px solid rgba(0, 0, 0, 0.05);
        }
        .card-dark-theme .service-card-footer {
            border-top-color: rgba(255, 255, 255, 0.1);
        }
        .service-card-action {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            font-weight: 600;
            transition: color 0.2s;
        }
        .card-dark-theme .service-card-action { color: rgba(255, 255, 255, 0.8); }
        .card-light-theme .service-card-action { color: rgba(11, 19, 48, 0.6); }

        .service-card:hover .service-card-action {
            color: inherit;
        }
        .service-card-action svg {
            width: 14px;
            height: 14px;
            transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .service-card:hover .service-card-action svg {
            transform: translateX(4px);
        }

        /* SVG Watermark Background */
        .card-watermark {
            position: absolute;
            bottom: -24px;
            right: -24px;
            width: 200px;
            height: 200px;
            z-index: 1;
            pointer-events: none;
            transition: transform 0.6s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.6s;
        }
        .service-card:hover .card-watermark {
            transform: scale(1.08) rotate(-4deg);
        }
        .card-proofreading .card-watermark { color: rgba(11, 19, 48, 0.04); }
        .card-english-editing .card-watermark { color: rgba(255, 255, 255, 0.05); }
        .card-similarity .card-watermark { color: rgba(11, 19, 48, 0.04); }
        .card-ai-humanization .card-watermark { color: rgba(255, 255, 255, 0.04); }
        .card-publication .card-watermark { color: rgba(11, 19, 48, 0.04); }

        /* Responsive Grid Media Queries */
        @media (max-width: 1024px) {
            .services-carousel-track .service-card {
                flex: 0 0 calc(50% - 14px); /* 2 cards at once */
            }
            .services-carousel-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 20px;
            }
            .carousel-controls {
                align-self: flex-end;
            }
        }

        @media (max-width: 768px) {
            .services-section-title {
                font-size: 28px;
            }
            .services-carousel-track .service-card {
                flex: 0 0 100%; /* 1 card at once */
            }
            .services-carousel-track {
                gap: 20px;
            }
            .services-carousel-wrapper {
                padding: 10px 0 16px 0;
            }
            .service-card {
                min-height: auto;
                padding: 28px 24px;
            }
            .card-watermark {
                width: 150px;
                height: 150px;
                bottom: -16px;
                right: -16px;
            }
            .services-header-top {
                flex-direction: column;
                align-items: flex-start;
                gap: 8px;
            }
        }

        /* ===== FEATURES ===== */
        /* ===== INTERACTIVE WORKFLOW REDESIGN ===== */
        .workflow-container {
            display: grid;
            grid-template-columns: 1fr 1.25fr;
            gap: 48px;
            align-items: center;
        }
        .workflow-steps {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        .workflow-step-btn {
            background: rgba(255, 255, 255, 0.45);
            border: 1px solid rgba(11, 19, 48, 0.04);
            border-left: 4px solid transparent;
            border-radius: 16px;
            padding: 22px 26px;
            text-align: left;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            display: flex;
            gap: 20px;
            align-items: flex-start;
            outline: none;
            width: 100%;
        }
        .workflow-step-btn:hover {
            background: rgba(255, 255, 255, 0.85);
            border-color: rgba(83, 122, 122, 0.18);
            transform: translateX(4px);
        }
        .workflow-step-btn.active {
            background: var(--white);
            border-color: rgba(11, 19, 48, 0.08);
            border-left: 4px solid var(--teal);
            box-shadow: 0 12px 32px rgba(11, 19, 48, 0.05);
            transform: translateX(6px);
        }
        .workflow-step-num {
            width: 36px;
            height: 36px;
            border-radius: 12px;
            background: rgba(83, 122, 122, 0.08);
            border: 1px solid rgba(83, 122, 122, 0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: 700;
            color: var(--navy);
            flex-shrink: 0;
            transition: all 0.3s;
        }
        .workflow-step-btn.active .workflow-step-num {
            background: var(--navy);
            color: var(--white);
            border-color: var(--navy);
            box-shadow: 0 4px 10px rgba(11, 19, 48, 0.15);
        }
        .workflow-step-content h3 {
            font-size: 16px;
            font-weight: 700;
            color: var(--navy);
            margin: 0 0 6px 0;
            transition: color 0.3s;
        }
        .workflow-step-content p {
            font-size: 12.5px;
            line-height: 1.55;
            color: var(--gray-500);
            margin: 0;
        }

        /* High-fidelity Mock Browser styles */
        .mock-browser {
            background: var(--white);
            border: 1px solid rgba(11, 19, 48, 0.08);
            border-radius: 24px;
            box-shadow: 0 20px 48px rgba(11, 19, 48, 0.05);
            height: 420px;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            position: relative;
        }
        .mock-browser-header {
            height: 44px;
            background: var(--gray-50);
            border-bottom: 1px solid var(--gray-100);
            display: flex;
            align-items: center;
            padding: 0 20px;
            gap: 12px;
            flex-shrink: 0;
        }
        .mock-browser-dots {
            display: flex;
            gap: 6px;
        }
        .mock-browser-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--gray-300);
        }
        .mock-browser-dot:nth-child(1) { background: rgba(220, 38, 38, 0.4); }
        .mock-browser-dot:nth-child(2) { background: rgba(217, 119, 6, 0.4); }
        .mock-browser-dot:nth-child(3) { background: rgba(5, 150, 105, 0.4); }

        .mock-browser-address {
            flex-grow: 1;
            max-width: 320px;
            height: 24px;
            background: var(--white);
            border: 1px solid var(--gray-200);
            border-radius: 6px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            color: var(--gray-400);
            font-weight: 500;
            letter-spacing: 0.1px;
        }
        .mock-browser-body {
            flex-grow: 1;
            position: relative;
            background: var(--white);
            padding: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .mock-screen {
            position: absolute;
            inset: 32px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            opacity: 0;
            visibility: hidden;
            transform: scale(0.97) translateY(8px);
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .mock-screen.active {
            opacity: 1;
            visibility: visible;
            transform: scale(1) translateY(0);
        }

        /* Mock UI Details styling */
        .mock-ui-card {
            background: var(--white);
            border: 1px solid rgba(11, 19, 48, 0.08);
            border-radius: 20px;
            padding: 24px;
            width: 100%;
            box-shadow: 0 8px 32px rgba(11, 19, 48, 0.04);
            text-align: left;
        }
        .mock-ui-title {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            color: var(--teal);
            letter-spacing: 1.2px;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .mock-upload-zone {
            border: 2px dashed rgba(83, 122, 122, 0.2);
            border-radius: 16px;
            padding: 20px;
            background: rgba(83, 122, 122, 0.02);
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 12px;
        }
        .mock-file-row {
            display: flex;
            align-items: center;
            gap: 12px;
            background: var(--white);
            border: 1px solid var(--gray-200);
            border-radius: 12px;
            padding: 10px 14px;
            width: 100%;
            box-shadow: 0 2px 8px rgba(0,0,0,0.02);
        }
        .mock-file-details {
            flex-grow: 1;
            overflow: hidden;
        }
        .mock-file-name {
            font-size: 12.5px;
            font-weight: 700;
            color: var(--navy);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .mock-file-meta {
            font-size: 10.5px;
            color: var(--gray-500);
        }
        .mock-progress-container {
            width: 100%;
            margin-top: 10px;
        }
        .mock-progress-bar {
            width: 100%;
            height: 5px;
            background: var(--gray-100);
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 8px;
        }
        .mock-progress-fill {
            height: 100%;
            background: var(--success);
            border-radius: 10px;
            width: 0%;
            animation: progressAnim 2.5s infinite ease-in-out;
        }
        .mock-badge-success {
            background: rgba(5, 150, 105, 0.08);
            color: var(--success);
            border: 1px solid rgba(5, 150, 105, 0.15);
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 10.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        /* Config Mock Screen Styles */
        .mock-config-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-bottom: 14px;
        }
        .mock-config-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 12px;
            background: var(--gray-50);
            border: 1px solid var(--gray-100);
            border-radius: 10px;
        }
        .mock-config-label {
            font-size: 11.5px;
            color: var(--gray-500);
            font-weight: 500;
        }
        .mock-config-value {
            font-size: 11.5px;
            color: var(--navy);
            font-weight: 700;
        }
        .mock-price-panel {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(83, 122, 122, 0.05);
            border: 1px solid rgba(83, 122, 122, 0.12);
            padding: 12px 16px;
            border-radius: 12px;
        }

        /* Payment Mock Screen Styles */
        .mock-payment-options {
            display: grid;
            grid-template-columns: 1.1fr 1fr;
            gap: 12px;
            margin-bottom: 12px;
        }
        .mock-qris-card {
            border: 1.5px solid var(--teal);
            background: rgba(83, 122, 122, 0.03);
            border-radius: 14px;
            padding: 14px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .mock-qris-qr {
            width: 80px;
            height: 80px;
            background: url("data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%2280%22 height=%2280%22 viewBox=%220 0 80 80%22><rect width=%2280%22 height=%2280%22 fill=%22%23ffffff%22/><rect x=%225%22 y=%225%22 width=%2225%22 height=%2225%22 fill=%22%230B1330%22/><rect x=%2210%22 y=%2210%22 width=%2215%22 height=%2215%22 fill=%22%23ffffff%22/><rect x=%2215%22 y=%2215%22 width=%225%22 height=%225%22 fill=%22%230B1330%22/><rect x=%2250%22 y=%225%22 width=%2225%22 height=%2225%22 fill=%22%230B1330%22/><rect x=%2255%22 y=%2210%22 width=%2215%22 height=%2215%22 fill=%22%23ffffff%22/><rect x=%2260%22 y=%2215%22 width=%225%22 height=%225%22 fill=%22%230B1330%22/><rect x=%225%22 y=%2250%22 width=%2225%22 height=%2225%22 fill=%22%230B1330%22/><rect x=%2210%22 y=%2255%22 width=%2215%22 height=%2215%22 fill=%22%23ffffff%22/><rect x=%2215%22 y=%2260%22 width=%225%22 height=%225%22 fill=%22%230B1330%22/><rect x=%2240%22 y=%2240%22 width=%2210%22 height=%2210%22 fill=%22%230B1330%22/><rect x=%2250%22 y=%2250%22 width=%2210%22 height=%2210%22 fill=%22%230B1330%22/><rect x=%2260%22 y=%2240%22 width=%2215%22 height=%2215%22 fill=%22%230B1330%22/><rect x=%2240%22 y=%2260%22 width=%2215%22 height=%2215%22 fill=%22%230B1330%22/></svg>") center/cover no-repeat;
            border: 1px solid var(--gray-200);
            border-radius: 6px;
            padding: 4px;
            box-shadow: 0 4px 12px rgba(11,19,48,0.03);
        }
        .mock-va-card {
            border: 1px dashed var(--gray-200);
            background: var(--gray-50);
            border-radius: 14px;
            padding: 14px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-align: center;
        }

        /* Download Mock Screen Styles */
        .mock-download-card {
            display: flex;
            align-items: center;
            gap: 14px;
            background: var(--gray-50);
            border: 1px solid var(--gray-100);
            border-radius: 16px;
            padding: 14px 18px;
            margin-bottom: 16px;
        }
        .mock-cert-icon-wrapper {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            background: rgba(130, 166, 164, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--teal);
            flex-shrink: 0;
        }

        @keyframes progressAnim {
            0% { width: 0%; }
            45% { width: 75%; }
            80%, 100% { width: 100%; }
        }

        @media (max-width: 1024px) {
            .workflow-container {
                grid-template-columns: 1fr;
                gap: 32px;
            }
            .mock-browser {
                height: 380px;
            }
            .mock-browser-body {
                padding: 24px;
            }
            .mock-screen {
                inset: 24px;
            }
            .workflow-step-btn.active {
                transform: translateY(-2px);
            }
        }
        
        /* Official PDF Quotation styling */
        .quotation-box {
            background: var(--white); border: 1px solid rgba(0, 0, 0, 0.05);
            border-radius: 12px; padding: 20px;
            box-shadow: 0 8px 24px rgba(11, 19, 48, 0.04);
        }
        .quotation-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; }
        .quotation-head-title { font-weight: 700; font-size: 13px; color: var(--navy); }
        .quotation-head-badge {
            font-size: 9px; font-weight: 700; color: var(--success);
            background: rgba(5,150,105,0.08); border: 1px solid rgba(5,150,105,0.15);
            padding: 3px 8px; border-radius: 20px; text-transform: uppercase; letter-spacing: 0.5px;
        }
        .quotation-row { display: flex; justify-content: space-between; padding: 8px 0; font-size: 12px; border-bottom: 1px dashed rgba(0,0,0,0.04); }
        .quotation-row:last-of-type { border-bottom: none; }
        .quotation-row-label { color: var(--gray-400); }
        .quotation-row-value { font-weight: 600; color: var(--dark); }
        .quotation-total { display: flex; justify-content: space-between; padding: 12px 0 0; margin-top: 8px; border-top: 1px solid rgba(0, 0, 0, 0.05); font-weight: 700; }
        .quotation-total-label { font-size: 12px; color: var(--dark); }
        .quotation-total-value { font-size: 15px; color: var(--teal); font-family: 'DM Serif Display', serif; }
        
        .feature-card .btn-pdf-sample {
            display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            margin-top: 16px; padding: 10px 18px; background: transparent;
            border: 1px solid var(--gray-200); border-radius: 10px;
            font-size: 12px; font-weight: 600; color: var(--gray-600);
            transition: all 0.2s; cursor: pointer; text-decoration: none;
        }
        .feature-card .btn-pdf-sample:hover {
            border-color: var(--teal); color: var(--teal);
            background: rgba(83, 122, 122, 0.02);
        }
        .feature-card .btn-pdf-sample svg { width: 14px; height: 14px; color: var(--error); }

        /* ===== WHY US (Problem/Solution) ===== */
        /* ===== INTERACTIVE WHY US ===== */
        .why-tabs {
            display: flex;
            justify-content: center;
            gap: 12px;
            margin-bottom: 32px;
            flex-wrap: wrap;
        }
        
        .why-tab-btn {
            background: rgba(255, 255, 255, 0.45);
            border: 1px solid rgba(0, 0, 0, 0.04);
            backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px);
            border-radius: 100px;
            padding: 12px 24px;
            font-size: 13px;
            font-weight: 600;
            color: var(--gray-500);
            cursor: pointer;
            transition: all 0.25s ease;
            outline: none;
            border-style: solid;
        }
        
        .why-tab-btn:hover {
            background: rgba(255, 255, 255, 0.85);
            color: var(--navy);
            border-color: rgba(83, 122, 122, 0.15);
        }
        
        .why-tab-btn.active {
            background: var(--navy);
            color: var(--white);
            border-color: var(--navy);
            box-shadow: 0 8px 20px rgba(11, 19, 48, 0.15);
        }
        
        .why-panel {
            background: rgba(255, 255, 255, 0.65);
            backdrop-filter: blur(24px); -webkit-backdrop-filter: blur(24px);
            border: 1px solid rgba(0, 0, 0, 0.04);
            border-radius: 32px;
            box-shadow: 0 20px 48px rgba(11, 19, 48, 0.03);
            overflow: hidden;
            position: relative;
            min-height: 260px;
        }
        
        .why-content-deck {
            display: grid;
            grid-template-columns: 1fr 1fr;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: absolute;
            inset: 0;
            opacity: 0;
            visibility: hidden;
            transform: scale(0.98) translateY(10px);
        }
        
        .why-content-deck.active {
            opacity: 1;
            visibility: visible;
            transform: scale(1) translateY(0);
            position: relative;
        }
        
        .why-pane-side {
            padding: 40px;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        
        .why-pane-side.problem-side {
            border-right: 1px solid var(--gray-100);
            background: rgba(220, 38, 38, 0.01);
        }
        
        .why-pane-side.solution-side {
            background: rgba(5, 150, 105, 0.01);
        }
        
        .pane-badge {
            align-self: flex-start;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            padding: 4px 12px;
            border-radius: 100px;
        }
        
        .pane-badge.prob {
            background: rgba(220, 38, 38, 0.08);
            color: var(--error);
        }
        
        .pane-badge.sol {
            background: rgba(5, 150, 105, 0.08);
            color: var(--success);
        }
        
        .why-pane-side h3 {
            font-size: 16px;
            font-weight: 700;
            color: var(--navy);
            margin: 0;
        }
        
        .why-pane-side p {
            font-size: 13px;
            line-height: 1.7;
            color: var(--gray-600);
        }
        
        .pane-meta {
            margin-top: auto;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 11px;
            font-weight: 600;
        }
        
        .pane-meta.prob-meta { color: var(--error); }
        .pane-meta.sol-meta { color: var(--success); }
        .pane-meta svg { width: 14px; height: 14px; stroke-width: 2.5; }

        @media (max-width: 768px) {
            .why-content-deck {
                grid-template-columns: 1fr;
            }
            .why-pane-side.problem-side {
                border-right: none;
                border-bottom: 1px solid var(--gray-100);
            }
        }

        /* ===== ADVANTAGES REDESIGN (REF: USER IMAGE STYLE) ===== */
        .adv-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 20px;
            margin-top: 48px;
        }
        .adv-card {
            position: relative;
            overflow: hidden;
            background: var(--white);
            border: 1px solid rgba(11, 19, 48, 0.05);
            border-radius: 28px;
            padding: 32px 24px;
            min-height: 240px;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            justify-content: space-between;
            text-align: left;
            transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.4s cubic-bezier(0.16, 1, 0.3, 1), border-color 0.4s;
            box-shadow: 0 4px 20px rgba(11, 19, 48, 0.02);
            text-decoration: none;
        }
        .adv-card > * {
            position: relative;
            z-index: 2;
        }
        .adv-card:hover {
            transform: translateY(-6px);
            border-color: rgba(83, 122, 122, 0.25);
            box-shadow: 0 16px 36px rgba(11, 19, 48, 0.06);
        }
        .adv-card .icon-box {
            margin-bottom: 20px;
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: rgba(83, 122, 122, 0.06);
            border: 1px solid rgba(83, 122, 122, 0.12);
            color: var(--teal);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .adv-card:hover .icon-box {
            background: var(--navy);
            border-color: var(--navy);
            color: var(--white);
        }
        .adv-card:hover .icon-box svg {
            color: var(--white);
        }
        .adv-card h4 {
            font-size: 16px;
            font-weight: 700;
            color: var(--navy);
            margin: 0 0 8px 0;
        }
        .adv-card p {
            font-size: 11.5px;
            line-height: 1.6;
            color: var(--gray-500);
            margin: 0;
        }
        .adv-watermark {
            position: absolute;
            bottom: -16px;
            right: -16px;
            width: 120px;
            height: 120px;
            z-index: 1;
            color: rgba(11, 19, 48, 0.03);
            pointer-events: none;
            transition: transform 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .adv-card:hover .adv-watermark {
            transform: scale(1.1) rotate(-6deg);
        }

        @media (max-width: 1024px) {
            .adv-grid {
                grid-template-columns: repeat(3, 1fr) !important;
            }
        }
        @media (max-width: 768px) {
            .adv-grid {
                grid-template-columns: repeat(2, 1fr) !important;
            }
            .adv-card {
                min-height: auto !important;
                padding: 28px 20px;
            }
        }
        @media (max-width: 480px) {
            .adv-grid {
                grid-template-columns: 1fr !important;
                gap: 16px;
            }
        }

        /* ===== TESTIMONIALS ===== */
        .testi-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; }
        .testi-card {
            background: var(--white); border: 1px solid var(--gray-100);
            border-radius: var(--radius-lg); padding: 28px 24px; transition: all 0.2s;
        }
        .testi-card:hover { box-shadow: 0 4px 16px rgba(0,0,0,0.03); }
        .testi-stars { display: flex; gap: 2px; margin-bottom: 14px; }
        .testi-stars svg { width: 14px; height: 14px; color: #F59E0B; }
        .testi-text { font-size: 13px; line-height: 1.7; color: var(--gray-500); font-style: italic; margin-bottom: 18px; }
        .testi-author { display: flex; align-items: center; gap: 10px; }
        .testi-avatar {
            width: 36px; height: 36px; border-radius: 50%;
            background: var(--gray-100); color: var(--gray-500);
            display: flex; align-items: center; justify-content: center; font-weight: 600; font-size: 13px;
        }
        .testi-name { font-size: 13px; font-weight: 600; color: var(--dark); }
        .testi-role { font-size: 11px; color: var(--gray-400); }



        /* ===== CTA ===== */
        .cta-section { padding: 80px 0; }
        .cta-box {
            background: var(--navy); border-radius: var(--radius-xl);
            padding: 64px 56px; display: flex; align-items: center;
            justify-content: space-between; gap: 40px; position: relative; overflow: hidden;
        }
        .cta-box::before { content: ''; position: absolute; top: -60px; right: -60px; width: 200px; height: 200px; border-radius: 50%; background: var(--teal); opacity: 0.08; }
        .cta-box::after { content: ''; position: absolute; bottom: -80px; left: 25%; width: 260px; height: 260px; border-radius: 50%; background: var(--sage); opacity: 0.05; }
        .cta-content { position: relative; z-index: 1; max-width: 440px; }
        .cta-content h2 { font-size: 32px; color: var(--white); margin-bottom: 12px; line-height: 1.2; }
        .cta-content p { font-size: 14px; line-height: 1.7; color: rgba(255,255,255,0.5); margin-bottom: 28px; }
        .cta-actions { position: relative; z-index: 1; display: flex; flex-direction: column; gap: 12px; align-items: center; }
        .btn-white {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 14px 32px; background: var(--white); color: var(--navy);
            font-size: 14px; font-weight: 700; border-radius: 12px;
            border: none; cursor: pointer; transition: all 0.2s; font-family: inherit;
        }
        .btn-white:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        .cta-login { font-size: 12px; color: rgba(255,255,255,0.4); }
        .cta-login a { color: rgba(255,255,255,0.7); font-weight: 600; text-decoration: underline; text-underline-offset: 2px; }
        .cta-login a:hover { color: var(--white); }

        /* ===== FOOTER ===== */
        .site-footer {
            background: #FAFCFD;
            border-top: 1px solid rgba(11, 19, 48, 0.05);
        }
        .footer-inner {
            padding: 80px 0 40px;
        }
        .footer-grid {
            display: grid;
            grid-template-columns: 1.5fr 1fr 1fr 1fr;
            gap: 48px;
            margin-bottom: 64px;
        }
        .footer-brand {
            max-width: 280px;
        }
        .footer-logo {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }
        .footer-logo img {
            height: 38px;
            width: auto;
            object-fit: contain;
            border-radius: 0;
        }
        .footer-brand p {
            font-size: 13.5px;
            line-height: 1.75;
            color: var(--gray-600);
            margin-bottom: 24px;
        }
        .footer-socials {
            display: flex;
            gap: 10px;
        }
        .social-link {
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
        .social-link svg {
            width: 18px;
            height: 18px;
        }
        .social-link:hover {
            background: var(--navy);
            border-color: var(--navy);
            color: var(--white);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(11, 19, 48, 0.12);
        }
        .footer-col h4 {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: var(--navy);
            margin-bottom: 24px;
        }
        .footer-col ul {
            list-style: none;
        }
        .footer-col ul li {
            margin-bottom: 12px;
        }
        .footer-col ul a {
            font-size: 13.5px;
            color: var(--gray-500);
            font-weight: 500;
            transition: all 0.25s ease;
            display: inline-block;
        }
        .footer-col ul a:hover {
            color: var(--teal);
            transform: translateX(4px);
        }
        .footer-bottom {
            padding-top: 32px;
            border-top: 1px solid rgba(11, 19, 48, 0.05);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }
        .footer-copy {
            font-size: 12px;
            color: var(--gray-400);
        }
        .footer-legal {
            font-size: 12.5px;
            font-weight: 600;
            color: var(--navy);
        }

        /* ===== FLOATING WA ===== */
        .wa-float {
            position: fixed; bottom: 20px; right: 20px; z-index: 90;
            width: 52px; height: 52px; border-radius: 14px;
            background: #25D366; color: var(--white);
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 4px 12px rgba(37,211,102,0.3); transition: all 0.2s;
        }
        .wa-float:hover { transform: scale(1.05); box-shadow: 0 6px 20px rgba(37,211,102,0.4); }
        .wa-float svg { width: 24px; height: 24px; }

        /* Adjust top padding of #layanan on desktop to prevent overlap from floating stats deck */
        @media (min-width: 1025px) {
            #layanan {
                padding-top: 140px !important;
            }
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 1024px) {
            .hero { min-height: auto; }
            .hero-content { padding: 80px 0 48px; }
            .hero-grid { grid-template-columns: 1fr; gap: 48px; text-align: center; }
            .hero h1 { font-size: 42px; }
            .hero-desc { margin: 0 auto 32px; }
            .hero-cta { justify-content: center; }
            
            /* Responsive Dashboard Mockup */
            .hero-dashboard-mockup {
                margin: 40px auto 0;
                padding: 16px;
            }
            .mockup-grid {
                grid-template-columns: 1fr;
                gap: 16px;
            }
            .hero-badge-float-container {
                display: none; /* Hide floating badges on tablet to avoid overlap clutter */
            }

            /* Stats Bar on tablet */
            .hero-stats-bar {
                transform: translateY(0);
                margin: 40px auto 0;
                width: 100%;
                border-radius: 20px;
            }
            .hero-stats-grid {
                grid-template-columns: 1fr 1fr;
                gap: 16px;
                padding: 20px;
            }
            .hero-stat-item:not(:last-child)::after { display: none; }
            
            .services-grid, .features-grid { grid-template-columns: 1fr; }
            .why-grid { grid-template-columns: 1fr; }
            .adv-grid { grid-template-columns: repeat(3, 1fr); }
            .testi-grid { grid-template-columns: 1fr; max-width: 440px; margin: 0 auto; }
            .cta-box { flex-direction: column; text-align: center; padding: 48px 32px; }
            .footer-grid { grid-template-columns: 1fr 1fr; gap: 28px; }
        }
        @media (max-width: 640px) {
            .hero h1 { font-size: 32px; }
            .section-title { font-size: 26px; }
            .stat-number { font-size: 28px; }
            .nav-links { display: none; }
            .hero-cta { flex-direction: column; width: 100%; }
            .hero-cta .btn-primary, .hero-cta .btn-ghost { width: 100%; justify-content: center; }
            
            /* Stats Bar on mobile */
            .hero-stats-grid {
                grid-template-columns: 1fr;
                gap: 12px;
                padding: 16px;
            }
            .hero-stat-item {
                padding: 8px 12px;
            }
            
            .adv-grid { grid-template-columns: 1fr 1fr; }
            .footer-grid { grid-template-columns: 1fr; }
            .footer-bottom { flex-direction: column; text-align: center; gap: 8px; }
        }
    </style>
</head>
<body>

    <!-- NAVBAR -->
    <nav class="nav">
        <div class="nav-inner">
            <a href="/" class="nav-logo">
                <img src="{{ asset('image/logo.png') }}" alt="Juri Lingua">
            </a>

            <ul class="nav-links">
                <li>
                    <a href="#layanan">
                        Layanan
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </a>
                    <div class="nav-mega">
                        <a href="{{ route('layanan.detail', 'proofreading') }}" class="nav-mega-item">
                            <div class="icon-box"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg></div>
                            <div class="nav-mega-text"><h4>Proofreading</h4><p>Koreksi ejaan, grammar, & typo naskah</p></div>
                        </a>
                        <a href="{{ route('layanan.detail', 'english-editing') }}" class="nav-mega-item">
                            <div class="icon-box"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg></div>
                            <div class="nav-mega-text"><h4>English Editing</h4><p>Penyuntingan bahasa Inggris profesional</p></div>
                        </a>
                        <a href="{{ route('layanan.detail', 'similarity-check') }}" class="nav-mega-item">
                            <div class="icon-box"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg></div>
                            <div class="nav-mega-text"><h4>Similarity Check</h4><p>Parafrase profesional turunkan similarity</p></div>
                        </a>
                        <a href="{{ route('layanan.detail', 'ai-humanization') }}" class="nav-mega-item">
                            <div class="icon-box"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg></div>
                            <div class="nav-mega-text"><h4>AI Humanization</h4><p>Bypass detektor AI Turnitin</p></div>
                        </a>
                        <a href="{{ route('layanan.detail', 'publication-assistance') }}" class="nav-mega-item">
                            <div class="icon-box"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg></div>
                            <div class="nav-mega-text"><h4>Publication Assistance</h4><p>Bantuan end-to-end publikasi jurnal</p></div>
                        </a>
                    </div>
                </li>
                <li><a href="{{ route('harga') }}">Harga</a></li>
                <li><a href="{{ route('tentang') }}">Tentang</a></li>
                <li><a href="{{ route('faq') }}">FAQ</a></li>
                <li><a href="{{ route('kontak') }}">Kontak</a></li>
            </ul>

            @auth
                <a href="{{ route('dashboard') }}" class="nav-cta">
                    <span>Dasbor Saya</span>
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            @else
                <div class="nav-actions">
                    <a href="{{ route('login') }}" class="nav-login">Masuk</a>
                    <a href="{{ route('register') }}" class="nav-cta">
                        <span>Daftar Gratis</span>
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                </div>
            @endauth
        </div>
    </nav>

    <!-- HERO -->
    <section class="hero">
        <!-- Background Grid Overlay & Soft Glows -->
        <div class="hero-grid-overlay"></div>
        <div class="hero-bg-glows-container">
            <div class="hero-bg-glow glow-1"></div>
            <div class="hero-bg-glow glow-2"></div>
            <div class="hero-bg-glow glow-3"></div>
        </div>

        <!-- Smooth Bottom Fade to next section -->
        <div class="hero-bottom-fade"></div>

        <div class="hero-content">
            <div class="container">
                <div class="hero-text-wrap">
                    <div class="hero-eyebrow">
                        <span class="hero-dot-wrapper">
                            <span class="hero-dot"></span>
                            <span class="hero-dot-pulse"></span>
                        </span>
                        Platform Akademik #1 di Indonesia
                    </div>
                    <h1>Publikasi Akademik Jadi Lebih <em>Mudah & Terpercaya</em></h1>
                    <p class="hero-desc">Juri Lingua membantu dosen, peneliti, dan akademisi menyunting naskah ilmiah dengan jaminan sertifikat keaslian dan enkripsi dokumen mutakhir secara instan.</p>
                    <div class="hero-cta">
                        <a href="{{ route('checkout') }}" class="btn-primary">
                            <span>Daftar Sekarang</span>
                            <span class="btn-accent-circle">
                                <svg viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                            </span>
                        </a>
                        <a href="#layanan" class="btn-ghost">
                            <span>Pelajari Layanan</span>
                            <svg style="width: 16px; height: 16px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </a>
                    </div>

                    <!-- Dashboard Mockup Juri Lingua & Floating Badges -->
                    <div class="hero-dashboard-wrapper">
                        <!-- Floating Glass Badges -->
                        <div class="hero-badge-float-container">
                            <!-- Badge 1: Incident / Word count detection speed -->
                            <div class="hero-badge-float b1">
                                <div class="hero-badge-icon">
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                                <div class="hero-badge-float-text">Estimasi Cepat<span>Word Count 2 Detik</span></div>
                            </div>
                            
                            <!-- Badge 2: Security compliance check -->
                            <div class="hero-badge-float b2">
                                <div class="hero-badge-icon">
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                </div>
                                <div class="hero-badge-float-text">Enkripsi AES-256<span>Kerahasiaan Dokumen 100%</span></div>
                            </div>
                            
                            <!-- Badge 3: QR Certificate status -->
                            <div class="hero-badge-float b3">
                                <div class="hero-badge-icon">
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                </div>
                                <div class="hero-badge-float-text">Sertifikat Resmi<span>Terintegrasi QR Verification</span></div>
                            </div>
                        </div>

                        <!-- Dashboard Mockup Card -->
                        <div class="hero-dashboard-mockup">
                            <!-- Header Window -->
                            <div class="mockup-window-header">
                                <div class="mockup-window-dots">
                                    <span class="mockup-window-dot red"></span>
                                    <span class="mockup-window-dot yellow"></span>
                                    <span class="mockup-window-dot green"></span>
                                </div>
                                <div class="mockup-window-path">jurilingua.com/analitica/workspace</div>
                                <div class="mockup-window-status">
                                    <span class="mockup-pulse-dot"></span>
                                    <span>Workspace Prof. Dr. Aris P.</span>
                                </div>
                            </div>

                            <!-- Grid Mockup Content -->
                            <div class="mockup-grid">
                                <!-- Left side: active document and status -->
                                <div>
                                    <div class="mockup-card">
                                        <div class="mockup-card-title">
                                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                            Naskah Aktif Akademisi
                                        </div>
                                        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 14px;">
                                            <div style="width: 36px; height: 36px; border-radius: 8px; background: rgba(83, 122, 122, 0.1); display: flex; align-items: center; justify-content: center; color: var(--teal);">
                                                <svg style="width: 18px; height: 18px;" fill="currentColor" viewBox="0 0 24 24"><path d="M14 2H6c-1.1 0-1.99.9-1.99 2L4 20c0 1.1.89 2 1.99 2H18c1.1 0 2-.9 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"/></svg>
                                            </div>
                                            <div>
                                                <div style="font-size: 13px; font-weight: 700; color: var(--dark); overflow: hidden; text-overflow: ellipsis; white-space: nowrap; max-width: 250px;">Manuscript_Scopus_Final_Draft.docx</div>
                                                <div style="font-size: 11px; color: var(--gray-500);">3.248 kata terdeteksi otomatis</div>
                                            </div>
                                        </div>
                                        <div style="background: rgba(83, 122, 122, 0.08); padding: 8px 12px; border-radius: 8px; font-size: 11px; font-weight: 700; color: var(--teal); display: inline-flex; align-items: center; gap: 6px;">
                                            <span style="display: inline-block; width: 6px; height: 6px; border-radius: 50%; background: var(--teal);"></span> Selesai Dihitung (2 Detik)
                                        </div>
                                    </div>

                                    <div class="mockup-card" style="margin-top: 14px;">
                                        <div class="mockup-card-title">
                                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                                            Progres Pengerjaan Real-time
                                        </div>
                                        <div style="display: flex; flex-direction: column; gap: 10px;">
                                            <div style="display: flex; align-items: center; gap: 8px; font-size: 11.5px;">
                                                <div style="width: 16px; height: 16px; border-radius: 50%; background: rgba(16, 185, 129, 0.15); display: flex; align-items: center; justify-content: center; color: #10B981; font-size: 9px; font-weight: bold;">✓</div>
                                                <span style="color: var(--gray-400); text-decoration: line-through;">Unggah Dokumen & Hitung Kata</span>
                                            </div>
                                            <div style="display: flex; align-items: center; gap: 8px; font-size: 11.5px;">
                                                <div style="width: 16px; height: 16px; border-radius: 50%; background: rgba(83, 122, 122, 0.15); display: flex; align-items: center; justify-content: center; color: var(--teal); font-size: 9px; font-weight: bold;">•</div>
                                                <span style="font-weight: 700; color: var(--navy);">Proofreading & Language Editing (Sedang Diproses - 84%)</span>
                                            </div>
                                            <div style="display: flex; align-items: center; gap: 8px; font-size: 11.5px;">
                                                <div style="width: 16px; height: 16px; border-radius: 50%; background: var(--gray-100); display: flex; align-items: center; justify-content: center; color: var(--gray-400); font-size: 9px;"></div>
                                                <span style="color: var(--gray-400);">Unduh Naskah & Sertifikat Proofreading</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Right side: Turnitin analysis & encryption status -->
                                <div style="display: flex; flex-direction: column;">
                                    <div class="mockup-card" style="flex: 1; display: flex; flex-direction: column; justify-content: space-between;">
                                        <div>
                                            <div class="mockup-card-title">
                                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                Kualitas Proofreading & Tata Bahasa
                                            </div>
                                            <div style="display: flex; align-items: baseline; gap: 6px; margin: 12px 0 6px;">
                                                <span style="font-size: 32px; font-weight: 800; color: var(--navy); line-height: 1;">99%</span>
                                                <span style="font-size: 11.5px; font-weight: 700; color: #10B981; background: rgba(16, 185, 129, 0.1); padding: 2px 8px; border-radius: 20px;">Scopus Ready</span>
                                            </div>
                                            <div style="width: 100%; height: 6px; background: var(--gray-100); border-radius: 3px; overflow: hidden; margin-top: 10px;">
                                                <div style="width: 99%; height: 100%; background: linear-gradient(90deg, var(--teal), #10B981); border-radius: 3px;"></div>
                                            </div>
                                            <div style="font-size: 10px; color: var(--gray-500); margin-top: 10px; line-height: 1.4;">Penyuntingan tata bahasa, pilihan diksi akademik, dan struktur tulisan sesuai standar jurnal reputasi.</div>
                                        </div>
                                        
                                        <div style="margin-top: 16px; border-top: 1px solid rgba(11, 19, 48, 0.05); padding-top: 12px;">
                                            <div style="font-size: 10.5px; font-weight: 700; color: var(--gray-400); margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.5px;">Enkripsi Keamanan</div>
                                            <div style="display: flex; align-items: center; gap: 8px;">
                                                <svg style="width: 15px; height: 15px; color: #10B981;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                                <span style="font-size: 11.5px; font-weight: 700; color: var(--navy);">AES-256 Kriptografi Aktif</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Hero Bottom Stats Bar (Overlapping deck) -->
        <div class="hero-stats-bar">
            <div class="container">
                <div class="hero-stats-grid">
                    <!-- Stat 1: Naskah disunting -->
                    <div class="hero-stat-item">
                        <div class="hero-stat-icon-box">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                        <div class="hero-stat-content">
                            <div class="hero-stat-number">200<span>+</span></div>
                            <div class="hero-stat-label">Naskah disunting</div>
                        </div>
                    </div>

                    <!-- Stat 2: Jenis Layanan -->
                    <div class="hero-stat-item">
                        <div class="hero-stat-icon-box">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                            </svg>
                        </div>
                        <div class="hero-stat-content">
                            <div class="hero-stat-number">5<span> Jenis</span></div>
                            <div class="hero-stat-label">Layanan penyuntingan</div>
                        </div>
                    </div>

                    <!-- Stat 3: Dokumen terenkripsi -->
                    <div class="hero-stat-item">
                        <div class="hero-stat-icon-box">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                            </svg>
                        </div>
                        <div class="hero-stat-content">
                            <div class="hero-stat-number">100<span>%</span></div>
                            <div class="hero-stat-label">Dokumen terenkripsi</div>
                        </div>
                    </div>

                    <!-- Stat 4: Estimasi word count -->
                    <div class="hero-stat-item">
                        <div class="hero-stat-icon-box">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div class="hero-stat-content">
                            <div class="hero-stat-number">2<span> Detik</span></div>
                            <div class="hero-stat-label">Estimasi word count</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SERVICES -->
    <section class="section" id="layanan" style="background: #F8FAFB; overflow: hidden;">
        <div class="container">
            <div class="services-carousel-header">
                <div class="services-header-left">
                    <div class="services-header-top">
                        <span class="services-badge-pill">Layanan Utama</span>
                    </div>
                    <h2 class="services-section-title" style="margin-top: 12px;">
                        Tingkatkan <span class="highlight-teal">kualitas publikasi</span> naskah akademik Anda dan raih <span class="highlight-teal">kelayakan jurnal global</span> melalui penyuntingan presisi tinggi — semuanya dalam <span class="highlight-sage">satu platform terintegrasi</span>.
                    </h2>
                </div>
                <!-- Carousel Controls -->
                <div class="carousel-controls">
                    <button class="carousel-control-btn prev-btn" aria-label="Previous service">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    </button>
                    <button class="carousel-control-btn next-btn" aria-label="Next service">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </div>
            </div>
            
            <div class="services-carousel-wrapper">
                <div class="services-carousel-track">
                <!-- 1. Proofreading -->
                <a href="{{ route('layanan.detail', 'proofreading') }}" class="service-card card-proofreading card-light-theme">
                    <!-- Watermark -->
                    <svg class="card-watermark" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                    </svg>
                    
                    <div class="service-card-header">
                        <h3>Proofreading</h3>
                        <div class="service-badge-group">
                            <span class="service-price-pill">Rp 200/kata</span>
                        </div>
                    </div>
                    
                    <div class="service-card-body">
                        <p class="service-card-desc">Koreksi ejaan, tata bahasa (grammar), tanda baca, dan typo untuk memastikan naskah akademik Anda bersih dari kesalahan penulisan teknis.</p>
                        <ul class="service-card-features">
                            <li>
                                <svg class="check-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                                Sertifikat Resmi Juri Lingua
                            </li>
                            <li>
                                <svg class="check-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                                Koreksi Ejaan & Grammar
                            </li>
                            <li>
                                <svg class="check-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                                Editor Berpengalaman
                            </li>
                        </ul>
                    </div>
                    
                    <div class="service-card-footer">
                        <div class="service-card-action">
                            Lihat Detail 
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                            </svg>
                        </div>
                    </div>
                </a>

                <!-- 2. English Editing -->
                <a href="{{ route('layanan.detail', 'english-editing') }}" class="service-card card-english-editing card-dark-theme">
                    <!-- Watermark -->
                    <svg class="card-watermark" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>
                    </svg>

                    <div class="service-card-header">
                        <h3>English Editing</h3>
                        <div class="service-badge-group">
                            <span class="service-status-pill">Terpopuler</span>
                            <span class="service-price-pill">Rp 250/kata</span>
                        </div>
                    </div>
                    
                    <div class="service-card-body">
                        <p class="service-card-desc">Penyuntingan bahasa Inggris profesional — grammar, sentence structure, academic tone, dan konsistensi format sesuai standar jurnal internasional.</p>
                        <ul class="service-card-features">
                            <li>
                                <svg class="check-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                                Sertifikat Resmi Juri Lingua
                            </li>
                            <li>
                                <svg class="check-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                                Koreksi Grammar & Gaya Bahasa
                            </li>
                            <li>
                                <svg class="check-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                                Garansi Re-editing Sepuasnya
                            </li>
                        </ul>
                    </div>
                    
                    <div class="service-card-footer">
                        <div class="service-card-action">
                            Lihat Detail 
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                            </svg>
                        </div>
                    </div>
                </a>

                <!-- 3. Similarity Check -->
                <a href="{{ route('layanan.detail', 'similarity-check') }}" class="service-card card-similarity card-light-theme">
                    <!-- Watermark -->
                    <svg class="card-watermark" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>

                    <div class="service-card-header">
                        <h3>Similarity Check</h3>
                        <div class="service-badge-group">
                            <span class="service-status-pill" style="background: rgba(11, 19, 48, 0.08); color: var(--navy); border-color: rgba(11, 19, 48, 0.15);">Terlaris</span>
                            <span class="service-price-pill">Rp 250/kata</span>
                        </div>
                    </div>
                    
                    <div class="service-card-body">
                        <p class="service-card-desc">Parafrase profesional oleh editor ahli untuk menurunkan indeks kesamaan Turnitin/iThenticate hingga ke batas aman (&lt; 20%).</p>
                        <ul class="service-card-features">
                            <li>
                                <svg class="check-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                                Parafrase Manual oleh Editor Ahli
                            </li>
                            <li>
                                <svg class="check-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                                Garansi Indeks Kesamaan &lt; 20%
                            </li>
                            <li>
                                <svg class="check-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                                Laporan Plagiarisme Resmi (Turnitin)
                            </li>
                        </ul>
                    </div>
                    
                    <div class="service-card-footer">
                        <div class="service-card-action">
                            Lihat Detail 
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                            </svg>
                        </div>
                    </div>
                </a>

                <!-- 4. AI Humanization -->
                <a href="{{ route('layanan.detail', 'ai-humanization') }}" class="service-card card-ai-humanization card-dark-theme">
                    <!-- Watermark -->
                    <svg class="card-watermark" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                    </svg>

                    <div class="service-card-header">
                        <h3>AI Humanization</h3>
                        <div class="service-badge-group">
                            <span class="service-price-pill">Rp 300/kata</span>
                        </div>
                    </div>
                    
                    <div class="service-card-body">
                        <p class="service-card-desc">Memanusiakan tulisan akademis berbasis AI agar lolos detektor AI Turnitin dan terbaca natural oleh reviewer jurnal.</p>
                        <ul class="service-card-features">
                            <li>
                                <svg class="check-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                                Bypass 100% Detektor AI Turnitin
                            </li>
                            <li>
                                <svg class="check-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                                Pertahankan Konteks Naskah Asli
                            </li>
                            <li>
                                <svg class="check-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                                Hasil Teks Natural (High Human-Score)
                            </li>
                        </ul>
                    </div>
                    
                    <div class="service-card-footer">
                        <div class="service-card-action">
                            Lihat Detail 
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                            </svg>
                        </div>
                    </div>
                </a>

                <!-- 5. Publication Assistance -->
                <a href="{{ route('layanan.detail', 'publication-assistance') }}" class="service-card card-publication card-light-theme">
                    <!-- Watermark -->
                    <svg class="card-watermark" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>

                    <div class="service-card-header">
                        <h3>Publication Assistance</h3>
                        <div class="service-badge-group">
                            <span class="service-price-pill">Rp 1.5jt/proyek</span>
                        </div>
                    </div>
                    
                    <div class="service-card-body">
                        <p class="service-card-desc">Bantuan end-to-end publikasi jurnal ilmiah — dari formatting, cover letter, hingga rekomendasi jurnal target yang tepat.</p>
                        <ul class="service-card-features">
                            <li>
                                <svg class="check-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                                Pendampingan End-to-End oleh Editor
                            </li>
                            <li>
                                <svg class="check-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                                Rekomendasi Target Jurnal (Q1-Q4)
                            </li>
                            <li>
                                <svg class="check-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                                Formatting &amp; Cover Letter Gratis
                            </li>
                        </ul>
                    </div>
                    
                    <div class="service-card-footer">
                        <div class="service-card-action">
                            Lihat Detail 
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                            </svg>
                        </div>
                    </div>
                </a>
            </div> <!-- Close services-carousel-track -->
        </div> <!-- Close services-carousel-wrapper -->
        
        <!-- Carousel Dots Pagination -->
        <div class="carousel-dots"></div>
    </div> <!-- Close container -->
</section>

    <!-- FEATURES -->
    <section class="section section-alt" id="fitur" style="background: #F8FAFB; border-top: 1px solid rgba(0,0,0,0.05); border-bottom: 1px solid rgba(0,0,0,0.05);">
        <div class="container">
            <div class="services-section-header">
                <div class="services-header-top">
                    <span class="services-badge-pill" style="background: var(--teal); color: var(--white);">Alur Kerja</span>
                </div>
                <h2 class="services-section-title">
                    Cepat, Transparan, dan <span class="highlight-teal">Tanpa Ribet</span>
                </h2>
                <p class="services-tagline" style="margin-top: 12px; font-size: 14px; color: var(--gray-500); max-width: 600px;">
                    Dari unggah naskah hingga unduh sertifikat — semua bisa dipantau real-time dari dasbor Anda.
                </p>
            </div>
            
            <!-- Interactive Workflow -->
            <div class="workflow-container" x-data="{ activeStep: 1 }">
                <!-- Left: Navigation Steps -->
                <div class="workflow-steps">
                    <!-- Step 1 Button -->
                    <button @click="activeStep = 1" @mouseenter="activeStep = 1" :class="activeStep === 1 ? 'active' : ''" class="workflow-step-btn">
                        <div class="workflow-step-num">1</div>
                        <div class="workflow-step-content">
                            <h3>Unggah Naskah</h3>
                            <p>Unggah file .docx Anda. Jumlah kata akan dihitung secara otomatis dalam waktu 2 detik.</p>
                        </div>
                    </button>
                    <!-- Step 2 Button -->
                    <button @click="activeStep = 2" @mouseenter="activeStep = 2" :class="activeStep === 2 ? 'active' : ''" class="workflow-step-btn">
                        <div class="workflow-step-num">2</div>
                        <div class="workflow-step-content">
                            <h3>Pilih Layanan &amp; Durasi</h3>
                            <p>Tentukan spesialisasi editing dan durasi pengerjaan. Estimasi selesai dihitung transparan.</p>
                        </div>
                    </button>
                    <!-- Step 3 Button -->
                    <button @click="activeStep = 3" @mouseenter="activeStep = 3" :class="activeStep === 3 ? 'active' : ''" class="workflow-step-btn">
                        <div class="workflow-step-num">3</div>
                        <div class="workflow-step-content">
                            <h3>Metode Pembayaran</h3>
                            <p>Bayar instan via VA/QRIS atau hubungi kami untuk pengerjaan pasca-bayar dana kampus.</p>
                        </div>
                    </button>
                    <!-- Step 4 Button -->
                    <button @click="activeStep = 4" @mouseenter="activeStep = 4" :class="activeStep === 4 ? 'active' : ''" class="workflow-step-btn">
                        <div class="workflow-step-num">4</div>
                        <div class="workflow-step-content">
                            <h3>Unduh Hasil &amp; Sertifikat</h3>
                            <p>Dapatkan naskah yang sudah disunting rapi beserta Sertifikat Keaslian ber-QR Code.</p>
                        </div>
                    </button>
                </div>

                <!-- Right: Interactive Viewport (Mock Browser Shell) -->
                <div class="mock-browser">
                    <!-- Browser Window Header -->
                    <div class="mock-browser-header">
                        <div class="mock-browser-dots">
                            <div class="mock-browser-dot"></div>
                            <div class="mock-browser-dot"></div>
                            <div class="mock-browser-dot"></div>
                        </div>
                        <div class="mock-browser-address">jurilingua.com/dashboard/order</div>
                    </div>
                    
                    <div class="mock-browser-body">
                        <!-- Step 1 Viewport: Unggah Naskah -->
                        <div :class="activeStep === 1 ? 'active' : ''" class="mock-screen" x-cloak>
                            <div class="mock-ui-card">
                                <div class="mock-ui-title">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="color:var(--teal)"><path stroke-linecap="round" stroke-linejoin="round" d="M12 16.5V9.75m0 0l3 3m-3-3l-3 3M6.75 19.5a4.5 4.5 0 01-1.41-8.775 5.25 5.25 0 0110.233-2.33 3 3 0 013.758 3.848A3.752 3.752 0 0118 19.5H6.75z"/></svg>
                                    Unggah Naskah Anda
                                </div>
                                <div class="mock-upload-zone">
                                    <div class="mock-file-row">
                                        <!-- Document Outline SVG -->
                                        <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="color: var(--teal); flex-shrink: 0;">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                                        </svg>
                                        <div class="mock-file-details">
                                            <div class="mock-file-name">Manuscript_Scopus_Draft.docx</div>
                                            <div class="mock-file-meta">3,248 kata terdeteksi</div>
                                        </div>
                                    </div>
                                    <div class="mock-progress-container">
                                        <div class="mock-progress-bar">
                                            <div class="mock-progress-fill"></div>
                                        </div>
                                        <div style="display:flex; justify-content:space-between; align-items:center;">
                                            <div class="mock-badge-success">
                                                <svg width="10" height="10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                                Selesai Dihitung
                                            </div>
                                            <span style="font-size:10px; color:var(--gray-400); font-weight:600;">(2 Detik)</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Step 2 Viewport: Pilih Layanan & Durasi -->
                        <div :class="activeStep === 2 ? 'active' : ''" class="mock-screen" x-cloak>
                            <div class="mock-ui-card">
                                <div class="mock-ui-title">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="color:var(--teal)"><path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.43l-1.003.828c-.293.241-.438.613-.43.992a7.723 7.723 0 010 .255c-.008.378.137.75.43.991l1.004.827c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.43l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.991l-1.004-.827a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.28z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    Konfigurasi Layanan &amp; Estimasi
                                </div>
                                <div class="mock-config-list">
                                    <div class="mock-config-item">
                                        <span class="mock-config-label">Layanan</span>
                                        <span class="mock-config-value">English Editing (Premium)</span>
                                    </div>
                                    <div class="mock-config-item">
                                        <span class="mock-config-label">Durasi Pengerjaan</span>
                                        <span class="mock-config-value" style="color:var(--teal)">Ekspres (2 Hari)</span>
                                    </div>
                                    <div class="mock-config-item">
                                        <span class="mock-config-label">Estimasi Selesai</span>
                                        <span class="mock-config-value">Kamis, 18 Juni</span>
                                    </div>
                                </div>
                                <div class="mock-price-panel">
                                    <div>
                                        <div style="font-size:9.5px; text-transform:uppercase; font-weight:700; color:var(--gray-500); letter-spacing:0.5px;">Estimasi Biaya</div>
                                        <div style="font-size:16px; font-weight:700; color:var(--success);">Rp 1.136.800</div>
                                    </div>
                                    <div style="font-size:10px; font-weight:700; color:var(--teal); background:rgba(83, 122, 122, 0.08); padding:5px 10px; border-radius:20px; border:1px solid rgba(83, 122, 122, 0.15)">
                                        Transparan
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Step 3 Viewport: Metode Pembayaran -->
                        <div :class="activeStep === 3 ? 'active' : ''" class="mock-screen" x-cloak>
                            <div class="mock-ui-card">
                                <div class="mock-ui-title">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="color:var(--teal)"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-5.625 3h18.75c.621 0 1.125-.504 1.125-1.125V5.625c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v12.75c0 .621.504 1.125 1.125 1.125z"/></svg>
                                    Pilih Metode Pembayaran
                                </div>
                                <div class="mock-payment-options">
                                    <div class="mock-qris-card">
                                        <div class="mock-qris-qr"></div>
                                        <span style="font-size:10.5px; font-weight:700; color:var(--navy);">QRIS / VA Instan</span>
                                    </div>
                                    <div class="mock-va-card">
                                        <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" style="color:var(--gray-500)">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 18V6a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 6v3.75m-18 0h18"/>
                                        </svg>
                                        <span style="font-size:10px; font-weight:600; color:var(--gray-500); line-height:1.3">Surat Penawaran / Dana Kampus</span>
                                    </div>
                                </div>
                                <div style="display:flex; align-items:center; justify-content:center; gap:6px; font-size:10.5px; font-weight:600; color:var(--success); background:rgba(5, 150, 105, 0.05); padding:8px; border-radius:10px; border:1px solid rgba(5,150,105,0.12)">
                                    <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                    Koneksi Aman &amp; Terenkripsi AES-256
                                </div>
                            </div>
                        </div>

                        <!-- Step 4 Viewport: Unduh Hasil & Sertifikat -->
                        <div :class="activeStep === 4 ? 'active' : ''" class="mock-screen" x-cloak>
                            <div class="mock-ui-card">
                                <div class="mock-ui-title">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="color:var(--teal)"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z"/></svg>
                                    Suntingan Selesai
                                </div>
                                <div class="mock-download-card">
                                    <div class="mock-cert-icon-wrapper">
                                        <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                    </div>
                                    <div style="flex-grow:1">
                                        <div style="font-size:12px; font-weight:700; color:var(--navy);">Sertifikat Keaslian (PDF)</div>
                                        <div style="font-size:10px; color:var(--gray-400);">Kode QR Aktif &amp; Terverifikasi</div>
                                    </div>
                                    <div style="width:28px; height:28px; background:url('data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%2228%22 height=%2228%22 viewBox=%220 0 28 28%22><rect width=%2228%22 height=%2228%22 fill=%22%23ffffff%22/><rect x=%222%22 y=%222%22 width=%228%22 height=%228%22 fill=%22%23111111%22/><rect x=%224%22 y=%224%22 width=%224%22 height=%224%22 fill=%22%23ffffff%22/><rect x=%2218%22 y=%222%22 width=%228%22 height=%228%22 fill=%22%23111111%22/><rect x=%2220%22 y=%224%22 width=%224%22 height=%224%22 fill=%22%23ffffff%22/><rect x=%222%22 y=%2218%22 width=%228%22 height=%228%22 fill=%22%23111111%22/><rect x=%224%22 y=%2220%22 width=%224%22 height=%224%22 fill=%22%23ffffff%22/><rect x=%2214%22 y=%2214%22 width=%224%22 height=%224%22 fill=%22%23111111%22/><rect x=%2218%22 y=%2218%22 width=%224%22 height=%224%22 fill=%22%23111111%22/><rect x=%2222%22 y=%2222%22 width=%224%22 height=%224%22 fill=%22%23111111%22/></svg>') center/cover no-repeat; border:1px solid var(--gray-200); border-radius:4px;"></div>
                                </div>
                                <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px;">
                                    <a href="#" class="btn-primary" style="padding:10px 0; font-size:11px; border-radius:10px; justify-content:center;" onclick="event.preventDefault(); alert('Mengunduh naskah hasil suntingan...');">
                                        Unduh Naskah Hasil
                                    </a>
                                    <a href="#" class="btn-ghost" style="padding:10px 0; font-size:11px; border-radius:10px; justify-content:center; background:var(--white);" onclick="event.preventDefault(); alert('Mengunduh sertifikat keaslian...');">
                                        Unduh Sertifikat
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- WHY US -->
    <section class="section">
        <div class="container">
            <div class="section-header">
                <div class="section-eyebrow">Mengapa Kami Ada</div>
                <h2 class="section-title">Masalah yang Kami Pecahkan</h2>
                <p class="section-desc">Akademisi Indonesia menghadapi tantangan unik saat mempublikasikan karya ilmiah ke jurnal internasional.</p>
            </div>
            <div x-data="{ challengeTab: 'language' }">
                <div class="why-tabs">
                    <button class="why-tab-btn" :class="challengeTab === 'language' ? 'active' : ''" @click="challengeTab = 'language'">
                        Bahasa & Jurnal
                    </button>
                    <button class="why-tab-btn" :class="challengeTab === 'similarity' ? 'active' : ''" @click="challengeTab = 'similarity'">
                        Similarity Index
                    </button>
                    <button class="why-tab-btn" :class="challengeTab === 'finance' ? 'active' : ''" @click="challengeTab = 'finance'">
                        Biaya & Hibah
                    </button>
                </div>
                
                <div class="why-panel">
                    <!-- Deck 1: Language -->
                    <div class="why-content-deck" :class="challengeTab === 'language' ? 'active' : ''" x-show="challengeTab === 'language'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100">
                        <div class="why-pane-side problem-side">
                            <span class="pane-badge prob">Tantangan</span>
                            <h3>Bahasa Inggris belum cukup baik untuk standar jurnal bereputasi, naskah ditolak berulang kali</h3>
                            <p>Banyak akademisi Indonesia menghadapi penolakan (desk rejection) berulang kali hanya karena keterbatasan penyusunan argumen dalam bahasa Inggris akademik, meskipun hasil risetnya sangat bernilai.</p>
                            <div class="pane-meta prob-meta">
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4.5c-.77-.833-2.694-.833-3.464 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                                Penolakan Berulang Karena Bahasa
                            </div>
                        </div>
                        <div class="why-pane-side solution-side">
                            <span class="pane-badge sol">Solusi Juri Lingua</span>
                            <h3>Editor profesional dengan pengalaman menyunting naskah untuk Scopus/WoS — kualitas setara platform global</h3>
                            <p>Disunting oleh akademisi senior dan native editor yang terbiasa menangani manuskrip bereputasi tinggi. Kualitas tata bahasa dan gaya penulisan akhir dijamin setara dengan platform global.</p>
                            <div class="pane-meta sol-meta">
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Standardisasi Jurnal Internasional
                            </div>
                        </div>
                    </div>

                    <!-- Deck 2: Similarity -->
                    <div class="why-content-deck" :class="challengeTab === 'similarity' ? 'active' : ''" x-show="challengeTab === 'similarity'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100">
                        <div class="why-pane-side problem-side">
                            <span class="pane-badge prob">Tantangan</span>
                            <h3>Similarity index terlalu tinggi, tapi tidak tahu cara menurunkan tanpa mengubah substansi</h3>
                            <p>Prosedur screening plagiarisme kampus yang ketat sering menjadi batu sandungan. Menurunkan similarity index secara mandiri sangat sulit dilakukan tanpa merusak keaslian ide ilmiah.</p>
                            <div class="pane-meta prob-meta">
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4.5c-.77-.833-2.694-.833-3.464 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                                Tingkat Kemiripan Tinggi
                            </div>
                        </div>
                        <div class="why-pane-side solution-side">
                            <span class="pane-badge sol">Solusi Juri Lingua</span>
                            <h3>Parafrase manual oleh editor ahli yang memahami konteks akademis, bukan software otomatis</h3>
                            <p>Kami menyusun ulang kalimat yang memicu similarity index secara manual dengan pemahaman sains yang mendalam, bukan menggunakan spin-bot AI yang merusak struktur logika naskah.</p>
                            <div class="pane-meta sol-meta">
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Parafrase Akademik Akurat
                            </div>
                        </div>
                    </div>

                    <!-- Deck 3: Finance -->
                    <div class="why-content-deck" :class="challengeTab === 'finance' ? 'active' : ''" x-show="challengeTab === 'finance'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100">
                        <div class="why-pane-side problem-side">
                            <span class="pane-badge prob">Tantangan</span>
                            <h3>Platform editing global mahal, dalam USD/EUR, tanpa dukungan administrasi dana hibah kampus</h3>
                            <p>Biaya platform global sangat tinggi karena konversi kurs. Selain itu, mereka tidak dapat menerbitkan kuitansi lokal maupun Surat Penawaran Resmi untuk pelaporan dana BOPTN/Hibah.</p>
                            <div class="pane-meta prob-meta">
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4.5c-.77-.833-2.694-.833-3.464 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                                Masalah Anggaran & Pajak Lokal
                            </div>
                        </div>
                        <div class="why-pane-side solution-side">
                            <span class="pane-badge sol">Solusi Juri Lingua</span>
                            <h3>Harga transparan dalam Rupiah + Surat Penawaran Resmi untuk pencairan dana hibah</h3>
                            <p>Seluruh transaksi disajikan dalam Rupiah dengan harga tetap (fixed rate). Kami mendukung penuh birokrasi kampus dengan menyediakan kuitansi berstempel dan Surat Penawaran Resmi siap cetak.</p>
                            <div class="pane-meta sol-meta">
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Dukungan Birokrasi Keuangan
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ADVANTAGES -->
    <section class="section section-alt" style="background: #F8FAFB; border-top: 1px solid rgba(0,0,0,0.05); border-bottom: 1px solid rgba(0,0,0,0.05);">
        <div class="container">
            <div class="services-section-header">
                <div class="services-header-top">
                    <span class="services-badge-pill" style="background: var(--teal); color: var(--white);">Keunggulan</span>
                </div>
                <h2 class="services-section-title">
                    5 Pilar Diferensiasi Kami Yang Membedakan Dari <span class="highlight-teal">Platform Global</span>
                </h2>
            </div>
            
            <div class="adv-grid">
                <!-- 1. Keamanan -->
                <div class="adv-card">
                    <svg class="adv-watermark" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                    <div class="icon-box">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </div>
                    <div>
                        <h4>Keamanan</h4>
                        <p>Enkripsi AES-256-CBC untuk setiap dokumen yang diunggah.</p>
                    </div>
                </div>

                <!-- 2. Harga Rupiah -->
                <div class="adv-card">
                    <svg class="adv-watermark" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    <div class="icon-box">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h4>Harga Rupiah</h4>
                        <p>Bayar dalam Rupiah, tanpa konversi mata uang asing.</p>
                    </div>
                </div>

                <!-- 3. Surat Penawaran -->
                <div class="adv-card">
                    <svg class="adv-watermark" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <div class="icon-box">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <div>
                        <h4>Surat Penawaran</h4>
                        <p>Surat Penawaran Resmi untuk pencairan dana hibah kampus.</p>
                    </div>
                </div>

                <!-- 4. Sertifikat QR -->
                <div class="adv-card">
                    <svg class="adv-watermark" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                    </svg>
                    <div class="icon-box">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                        </svg>
                    </div>
                    <div>
                        <h4>Sertifikat QR</h4>
                        <p>Sertifikat keaslian dengan QR Code yang bisa diverifikasi publik.</p>
                    </div>
                </div>

                <!-- 5. Real-time Track -->
                <div class="adv-card">
                    <svg class="adv-watermark" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                    <div class="icon-box">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                    </div>
                    <div>
                        <h4>Real-time Track</h4>
                        <p>Pantau progres naskah secara real-time dari dashboard.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- TESTIMONIALS + TRUST -->
    <section class="section">
        <div class="container">
            <div class="section-header">
                <div class="section-eyebrow">Testimoni</div>
                <h2 class="section-title">Dipercaya Akademisi Indonesia</h2>
                <p class="section-desc">Dosen, peneliti, dan mahasiswa dari berbagai universitas yang sudah merasakan layanan Juri Lingua.</p>
            </div>

            <!-- Trust Strip -->
            <div class="trust-strip">
                <div class="trust-strip-left">
                    <div class="trust-strip-avatars">
                        <div class="trust-strip-avatar" style="background:var(--teal)">D</div>
                        <div class="trust-strip-avatar" style="background:var(--sage)">R</div>
                        <div class="trust-strip-avatar" style="background:var(--navy)">P</div>
                        <div class="trust-strip-avatar" style="background:var(--teal)">A</div>
                        <div class="trust-strip-avatar" style="background:var(--sage)">S</div>
                    </div>
                    <div class="trust-strip-info">
                        <strong>200+ Klien Puas</strong>
                        <span>Dari 20+ universitas di Indonesia</span>
                    </div>
                </div>
                <div class="trust-strip-divider"></div>
                <div class="trust-strip-rating">
                    <svg viewBox="0 0 20 20" fill="currentColor"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    <svg viewBox="0 0 20 20" fill="currentColor"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    <svg viewBox="0 0 20 20" fill="currentColor"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    <svg viewBox="0 0 20 20" fill="currentColor"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    <svg viewBox="0 0 20 20" fill="currentColor"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    <span class="trust-strip-rating-text">4.9<span class="trust-strip-rating-sub">/ 5.0</span></span>
                </div>
                <div class="trust-strip-divider2"></div>
                <div class="trust-strip-badges">
                    <span class="trust-strip-badge">Scopus</span>
                    <span class="trust-strip-badge">SINTA</span>
                    <span class="trust-strip-badge">WoS</span>
                    <span class="trust-strip-badge">Turnitin</span>
                </div>
            </div>

            <!-- Testimonial Cards -->
            <div class="testi-grid">
                <div class="testi-card">
                    <div class="testi-stars">
                        <svg viewBox="0 0 20 20" fill="currentColor"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <svg viewBox="0 0 20 20" fill="currentColor"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <svg viewBox="0 0 20 20" fill="currentColor"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <svg viewBox="0 0 20 20" fill="currentColor"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <svg viewBox="0 0 20 20" fill="currentColor"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    </div>
                    <p class="testi-text">"Paper saya akhirnya diterima di jurnal Scopus Q2 setelah menggunakan layanan English Editing. Track Changes-nya sangat membantu saya belajar dari kesalahan."</p>
                    <div class="testi-author">
                        <div class="testi-avatar">R</div>
                        <div><div class="testi-name">Dr. Rina Kartika</div><div class="testi-role">Dosen FK, Universitas Mulawarman</div></div>
                    </div>
                </div>
                <div class="testi-card">
                    <div class="testi-stars">
                        <svg viewBox="0 0 20 20" fill="currentColor"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <svg viewBox="0 0 20 20" fill="currentColor"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <svg viewBox="0 0 20 20" fill="currentColor"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <svg viewBox="0 0 20 20" fill="currentColor"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <svg viewBox="0 0 20 20" fill="currentColor"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    </div>
                    <p class="testi-text">"Fitur Surat Penawaran sangat membantu saya mencairkan dana hibah. Tidak perlu repot buat dokumen sendiri. Prosesnya sangat cepat dan profesional."</p>
                    <div class="testi-author">
                        <div class="testi-avatar">A</div>
                        <div><div class="testi-name">Prof. Ahmad Dahlan</div><div class="testi-role">Peneliti, LIPI</div></div>
                    </div>
                </div>
                <div class="testi-card">
                    <div class="testi-stars">
                        <svg viewBox="0 0 20 20" fill="currentColor"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <svg viewBox="0 0 20 20" fill="currentColor"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <svg viewBox="0 0 20 20" fill="currentColor"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <svg viewBox="0 0 20 20" fill="currentColor"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <svg viewBox="0 0 20 20" fill="currentColor"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    </div>
                    <p class="testi-text">"Similarity saya turun dari 42% ke 11% setelah menggunakan Similarity Check. Editornya benar-benar paham konteks akademis, bukan sekadar parafrase otomatis."</p>
                    <div class="testi-author">
                        <div class="testi-avatar">S</div>
                        <div><div class="testi-name">Siti Nurhaliza, M.Si.</div><div class="testi-role">Mahasiswa S3, IPB</div></div>
                    </div>
                </div>
            </div>
        </div>
    </section>



    <!-- CTA -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-box">
                <div class="cta-content">
                    <h2>Siap Meningkatkan Kualitas Publikasi Anda?</h2>
                    <p>Daftarkan akun gratis Anda sekarang. Pantau progres naskah secara real-time, unduh sertifikat keaslian, dan nikmati layanan penyuntingan profesional.</p>
                </div>
                <div class="cta-actions">
                    <a href="{{ route('register') }}" class="btn-white">
                        Buat Akun Gratis
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" width="16" height="16"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                    <span class="cta-login">Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a></span>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="site-footer">
        <div class="container">
            <div class="footer-inner">
                <div class="footer-grid">
                    <div class="footer-brand">
                        <div class="footer-logo">
                            <img src="{{ asset('image/logo.png') }}" alt="Juri Lingua">
                        </div>
                        <p>Platform penyuntingan akademik terpercaya #1 di Indonesia untuk dosen, peneliti, dan mahasiswa.</p>
                        <div class="footer-socials">
                            <a href="https://instagram.com/jurilingua" target="_blank" rel="noopener" class="social-link" aria-label="Instagram">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
                            </a>
                            <a href="https://linkedin.com/company/jurilingua" target="_blank" rel="noopener" class="social-link" aria-label="LinkedIn">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path><rect x="2" y="9" width="4" height="12"></rect><circle cx="4" cy="4" r="2"></circle></svg>
                            </a>
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', config('jurilingua.company.phone', '6281234567890')) }}" target="_blank" rel="noopener" class="social-link" aria-label="WhatsApp">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>
                            </a>
                        </div>
                    </div>
                    <div class="footer-col">
                        <h4>Layanan</h4>
                        <ul>
                            <li><a href="{{ route('layanan.detail', 'proofreading') }}">Proofreading</a></li>
                            <li><a href="{{ route('layanan.detail', 'english-editing') }}">English Editing</a></li>
                            <li><a href="{{ route('layanan.detail', 'similarity-check') }}">Similarity Check</a></li>
                            <li><a href="{{ route('layanan.detail', 'ai-humanization') }}">AI Humanization</a></li>
                            <li><a href="{{ route('layanan.detail', 'publication-assistance') }}">Publication Assistance</a></li>
                        </ul>
                    </div>
                    <div class="footer-col">
                        <h4>Perusahaan</h4>
                        <ul>
                            <li><a href="{{ route('tentang') }}">Tentang Kami</a></li>
                            <li><a href="{{ route('harga') }}">Harga</a></li>
                            <li><a href="{{ route('kontak') }}">Kontak</a></li>
                            <li><a href="{{ route('faq') }}">FAQ</a></li>
                        </ul>
                    </div>
                    <div class="footer-col">
                        <h4>Bantuan</h4>
                        <ul>
                            <li><a href="{{ route('konsultasi') }}">Konsultasi Gratis</a></li>
                            <li><a href="{{ route('faq') }}">Pusat Bantuan</a></li>
                            <li><a href="#">Kebijakan Privasi</a></li>
                            <li><a href="#">Ketentuan Layanan</a></li>
                        </ul>
                    </div>
                </div>
                <div class="footer-bottom">
                    <span class="footer-copy">&copy; {{ date('Y') }} Juri Lingua Academica. Hak Cipta Dilindungi.</span>
                    <span class="footer-legal">PT Juri Lingua Nusantara</span>
                </div>
            </div>
        </div>
    </footer>

    <!-- FLOATING WA -->
    <a href="https://wa.me/6281234567890?text=Halo%20Juri%20Lingua%2C%20saya%20ingin%20bertanya%20tentang%20layanan." target="_blank" rel="noopener" class="wa-float">
        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
    </a>

    <script>
        // Navbar Scroll Effect
        window.addEventListener('scroll', () => {
            const nav = document.querySelector('.nav');
            if (nav) {
                if (window.scrollY > 20) {
                    nav.classList.add('scrolled');
                } else {
                    nav.classList.remove('scrolled');
                }
            }
        });

        // Services Carousel
        document.addEventListener('DOMContentLoaded', () => {
            const track = document.querySelector('.services-carousel-track');
            const wrapper = document.querySelector('.services-carousel-wrapper');
            const cards = Array.from(track.children);
            const prevBtn = document.querySelector('.prev-btn');
            const nextBtn = document.querySelector('.next-btn');
            const dotsContainer = document.querySelector('.carousel-dots');
            
            let currentIndex = 0;
            let startX = 0;
            let currentX = 0;
            let isDragging = false;
            let startTranslate = 0;
            let autoPlayTimer = null;
            const autoPlayDelay = 4000;

            function getVisibleSlidesCount() {
                const width = window.innerWidth;
                if (width > 1024) return 3;
                if (width > 768) return 2;
                return 1;
            }

            function getMaxIndex() {
                const visibleCount = getVisibleSlidesCount();
                return Math.max(0, cards.length - visibleCount);
            }

            function getSlideWidth() {
                if (cards.length === 0) return 0;
                const card = cards[0];
                const cardStyle = window.getComputedStyle(card);
                const cardWidth = card.getBoundingClientRect().width;
                const marginRight = parseFloat(cardStyle.marginRight) || 0;
                const gap = parseFloat(window.getComputedStyle(track).gap) || 0;
                return cardWidth + Math.max(marginRight, gap);
            }

            function initDots() {
                if (!dotsContainer) return;
                dotsContainer.innerHTML = '';
                const maxIdx = getMaxIndex();
                for (let i = 0; i <= maxIdx; i++) {
                    const dot = document.createElement('button');
                    dot.classList.add('carousel-dot');
                    if (i === currentIndex) dot.classList.add('active');
                    dot.addEventListener('click', () => {
                        goToSlide(i);
                        resetAutoPlay();
                    });
                    dotsContainer.appendChild(dot);
                }
            }

            function goToSlide(index) {
                if (!track) return;
                const maxIdx = getMaxIndex();
                currentIndex = Math.min(Math.max(0, index), maxIdx);
                
                const slideWidth = getSlideWidth();
                const translateValue = -currentIndex * slideWidth;
                
                track.style.transform = `translateX(${translateValue}px)`;
                
                if (dotsContainer) {
                    const dots = Array.from(dotsContainer.children);
                    dots.forEach((dot, idx) => {
                        if (idx === currentIndex) {
                            dot.classList.add('active');
                        } else {
                            dot.classList.remove('active');
                        }
                    });
                }

                if (prevBtn && nextBtn) {
                    prevBtn.style.opacity = currentIndex === 0 ? '0.35' : '1';
                    prevBtn.style.pointerEvents = currentIndex === 0 ? 'none' : 'auto';
                    
                    nextBtn.style.opacity = currentIndex === maxIdx ? '0.35' : '1';
                    nextBtn.style.pointerEvents = currentIndex === maxIdx ? 'none' : 'auto';
                }
            }

            function nextSlide() {
                const maxIdx = getMaxIndex();
                if (currentIndex < maxIdx) {
                    goToSlide(currentIndex + 1);
                } else {
                    goToSlide(0);
                }
            }

            function prevSlide() {
                if (currentIndex > 0) {
                    goToSlide(currentIndex - 1);
                } else {
                    goToSlide(getMaxIndex());
                }
            }

            if (nextBtn && prevBtn) {
                nextBtn.addEventListener('click', () => {
                    nextSlide();
                    resetAutoPlay();
                });

                prevBtn.addEventListener('click', () => {
                    prevSlide();
                    resetAutoPlay();
                });
            }

            window.addEventListener('resize', () => {
                initDots();
                const maxIdx = getMaxIndex();
                if (currentIndex > maxIdx) {
                    currentIndex = maxIdx;
                }
                goToSlide(currentIndex);
            });

            // Swipe & Drag controls
            if (wrapper) {
                wrapper.addEventListener('mousedown', dragStart);
                wrapper.addEventListener('touchstart', dragStart, { passive: true });
                
                window.addEventListener('mousemove', dragMove);
                window.addEventListener('touchmove', dragMove, { passive: false });
                
                window.addEventListener('mouseup', dragEnd);
                window.addEventListener('touchend', dragEnd);
            }

            function dragStart(e) {
                isDragging = true;
                startX = e.type === 'touchstart' ? e.touches[0].clientX : e.clientX;
                currentX = startX;
                
                const style = window.getComputedStyle(track);
                const matrix = new WebKitCSSMatrix(style.transform);
                startTranslate = matrix.m41;
                
                track.style.transition = 'none';
                pauseAutoPlay();
            }

            function dragMove(e) {
                if (!isDragging) return;
                
                const clientX = e.type === 'touchmove' ? e.touches[0].clientX : e.clientX;
                const diffX = clientX - startX;
                
                if (e.type === 'touchmove') {
                    if (Math.abs(diffX) > 10) {
                        e.preventDefault();
                    }
                }

                currentX = clientX;
                const translate = startTranslate + diffX;
                
                const maxIdx = getMaxIndex();
                const maxTranslate = -maxIdx * getSlideWidth();
                
                let finalTranslate = translate;
                if (translate > 0) {
                    finalTranslate = translate * 0.35;
                } else if (translate < maxTranslate) {
                    finalTranslate = maxTranslate + (translate - maxTranslate) * 0.35;
                }

                track.style.transform = `translateX(${finalTranslate}px)`;
            }

            function dragEnd() {
                if (!isDragging) return;
                isDragging = false;
                
                track.style.transition = '';
                
                const diffX = currentX - startX;
                const threshold = getSlideWidth() * 0.2;
                
                if (diffX < -threshold) {
                    nextSlide();
                } else if (diffX > threshold) {
                    prevSlide();
                } else {
                    goToSlide(currentIndex);
                }
                
                resetAutoPlay();
            }

            function startAutoPlay() {
                if (autoPlayTimer) return;
                autoPlayTimer = setInterval(nextSlide, autoPlayDelay);
            }

            function pauseAutoPlay() {
                if (autoPlayTimer) {
                    clearInterval(autoPlayTimer);
                    autoPlayTimer = null;
                }
            }

            function resetAutoPlay() {
                pauseAutoPlay();
                startAutoPlay();
            }

            if (wrapper) {
                wrapper.addEventListener('mouseenter', pauseAutoPlay);
                wrapper.addEventListener('mouseleave', startAutoPlay);
            }

            // Init
            initDots();
            goToSlide(0);
            startAutoPlay();
        });
    </script>
</body>
</html>
