<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Juri Lingua Platform - Dashboard">

    <title>{{ $pageTitle ?? 'Dashboard' }} — Juri Lingua</title>

    <!-- Fonts -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/google-sans@5.0.0/index.min.css">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --panel-sidebar-w: 260px;
            --panel-bg: #F4F7F7;
            --panel-sidebar-bg: #ffffff;
            --panel-card-bg: #ffffff;
            --panel-border: #EEF2F3;
            --panel-text: #0B1330;
            --panel-text-secondary: #556468;
            --panel-text-muted: #8A9BA0;
            --panel-accent: #537A7A;
            --panel-accent-light: #dceae9;
            --panel-accent-hover: #0B1330;
            --panel-accent-surface: #eef4f3;
            --panel-danger: #C53030;
            --panel-warning: #D4A017;
            --panel-info: #3b82f6;
            --panel-success: #2E7D5B;
        }

        * { box-sizing: border-box; }

        body, h1, h2, h3, h4, h5, h6, p, span, a, div, li, ul, table, th, td, button, input, textarea, select, strong, em, sup {
            font-family: 'Google Sans', -apple-system, BlinkMacSystemFont, sans-serif !important;
        }

        body.panel-body {
            background: var(--panel-bg);
            color: var(--panel-text);
            margin: 0;
            padding: 0;
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
        }

        /* === SIDEBAR === */
        .panel-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--panel-sidebar-w);
            height: 100vh;
            background: var(--panel-sidebar-bg);
            border-right: 1px solid var(--panel-border);
            display: flex;
            flex-direction: column;
            z-index: 50;
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .panel-sidebar-logo {
            padding: 24px 24px 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid var(--panel-border);
        }

        .panel-sidebar-logo img {
            height: 36px;
            width: auto;
            border-radius: 8px;
        }

        .panel-sidebar-logo span {
            font-weight: 700;
            font-size: 16px;
            color: var(--panel-text);
            letter-spacing: -0.3px;
        }

        .panel-nav {
            flex: 1;
            overflow-y: auto;
            padding: 16px 12px;
        }

        .panel-nav-section {
            margin-bottom: 24px;
        }

        .panel-nav-label {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: var(--panel-text-muted);
            padding: 0 12px;
            margin-bottom: 8px;
        }

        .panel-nav-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 10px;
            font-size: 13.5px;
            font-weight: 500;
            color: var(--panel-text-secondary);
            text-decoration: none;
            transition: all 0.2s ease;
            margin-bottom: 2px;
        }

        .panel-nav-item:hover {
            background: var(--panel-accent-surface);
            color: var(--panel-accent);
        }

        .panel-nav-item.active {
            background: var(--panel-accent);
            color: #ffffff;
            font-weight: 600;
            box-shadow: 0 2px 8px rgba(83, 122, 122, 0.3);
        }

        .panel-nav-item.active svg {
            color: #ffffff;
        }

        .panel-nav-item svg {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
            color: var(--panel-text-muted);
            transition: color 0.2s ease;
        }

        .panel-nav-item:hover svg {
            color: var(--panel-accent);
        }

        .panel-nav-badge {
            margin-left: auto;
            background: var(--panel-accent);
            color: #fff;
            font-size: 10px;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 10px;
            min-width: 20px;
            text-align: center;
        }

        .panel-nav-item.active .panel-nav-badge {
            background: rgba(255,255,255,0.25);
        }

        /* Sidebar User Profile */
        .panel-sidebar-user {
            padding: 16px;
            border-top: 1px solid var(--panel-border);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .panel-sidebar-user-avatar {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: var(--panel-accent);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 14px;
            flex-shrink: 0;
        }

        .panel-sidebar-user-info {
            flex: 1;
            min-width: 0;
        }

        .panel-sidebar-user-name {
            font-size: 13px;
            font-weight: 600;
            color: var(--panel-text);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .panel-sidebar-user-role {
            font-size: 11px;
            color: var(--panel-text-muted);
            text-transform: capitalize;
        }

        .panel-sidebar-logout {
            padding: 8px;
            border-radius: 8px;
            border: none;
            background: transparent;
            cursor: pointer;
            color: var(--panel-text-muted);
            transition: all 0.2s ease;
        }

        .panel-sidebar-logout:hover {
            background: #fee2e2;
            color: var(--panel-danger);
        }

        /* === MAIN CONTENT === */
        .panel-main {
            margin-left: var(--panel-sidebar-w);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Header */
        .panel-header {
            padding: 24px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            background: var(--panel-bg);
            position: sticky;
            top: 0;
            z-index: 30;
        }

        .panel-header-left {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .panel-header-greeting {
            font-size: 22px;
            font-weight: 700;
            color: var(--panel-text);
            letter-spacing: -0.5px;
        }

        .panel-header-sub {
            font-size: 13px;
            color: var(--panel-text-muted);
        }

        .panel-header-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .panel-header-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s ease;
            border: none;
            cursor: pointer;
        }

        .panel-header-btn-primary {
            background: var(--panel-accent);
            color: #fff;
            border-radius: 100px;
            box-shadow: 0 2px 8px rgba(83, 122, 122, 0.25);
        }

        .panel-header-btn-primary:hover {
            background: var(--panel-accent-hover);
            box-shadow: 0 4px 12px rgba(11, 19, 48, 0.2);
            transform: translateY(-1px);
        }

        .panel-notification-btn {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            border: 1px solid var(--panel-border);
            background: var(--panel-card-bg);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
            position: relative;
        }

        .panel-notification-btn:hover {
            border-color: var(--panel-accent);
            background: var(--panel-accent-surface);
        }

        .panel-notification-btn svg {
            width: 18px;
            height: 18px;
            color: var(--panel-text-secondary);
        }

        /* Content Area */
        .panel-content {
            padding: 0 32px 32px;
            flex: 1;
        }

        /* === STAT CARDS === */
        .panel-stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .panel-stat-card {
            background: var(--panel-card-bg);
            border: 1px solid var(--panel-border);
            border-radius: 16px;
            padding: 20px;
            transition: all 0.3s ease;
        }

        .panel-stat-card:hover {
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.06);
            transform: translateY(-2px);
        }

        .panel-stat-card.accent {
            background: var(--panel-accent);
            border-color: var(--panel-accent);
            color: #fff;
        }

        .panel-stat-card.accent .panel-stat-label {
            color: rgba(255,255,255,0.7);
        }

        .panel-stat-card.accent .panel-stat-value {
            color: #fff;
        }

        .panel-stat-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 14px;
            font-size: 18px;
        }

        .panel-stat-icon.green {
            background: var(--panel-accent-light);
        }

        .panel-stat-icon.blue {
            background: #dbeafe;
        }

        .panel-stat-icon.amber {
            background: #fef3c7;
        }

        .panel-stat-icon.rose {
            background: #fce7f3;
        }

        .panel-stat-card.accent .panel-stat-icon {
            background: rgba(255,255,255,0.15);
        }

        .panel-stat-label {
            font-size: 12px;
            font-weight: 600;
            color: var(--panel-text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }

        .panel-stat-value {
            font-size: 26px;
            font-weight: 800;
            color: var(--panel-text);
            letter-spacing: -0.5px;
            line-height: 1.1;
        }

        .panel-stat-value small {
            font-size: 14px;
            font-weight: 500;
            color: var(--panel-text-muted);
        }

        .panel-stat-change {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 11px;
            font-weight: 600;
            margin-top: 8px;
            padding: 3px 8px;
            border-radius: 6px;
        }

        .panel-stat-change.up {
            background: #dcfce7;
            color: #16a34a;
        }

        .panel-stat-change.down {
            background: #fee2e2;
            color: #dc2626;
        }

        /* === CARDS / SECTIONS === */
        .panel-card {
            background: var(--panel-card-bg);
            border: 1px solid var(--panel-border);
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 20px;
        }

        .panel-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .panel-card-title {
            font-size: 16px;
            font-weight: 700;
            color: var(--panel-text);
            letter-spacing: -0.3px;
        }

        .panel-card-action {
            font-size: 12px;
            font-weight: 600;
            color: var(--panel-accent);
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .panel-card-action:hover {
            color: var(--panel-accent-hover);
        }

        /* === TABLE === */
        .panel-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        .panel-table thead th {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: var(--panel-text-muted);
            padding: 12px 16px;
            text-align: left;
            border-bottom: 1px solid var(--panel-border);
            white-space: nowrap;
        }

        .panel-table tbody tr {
            transition: background 0.15s ease;
        }

        .panel-table tbody tr:hover {
            background: var(--panel-accent-surface);
        }

        .panel-table tbody td {
            padding: 14px 16px;
            font-size: 13px;
            color: var(--panel-text);
            border-bottom: 1px solid #f0f3f0;
            vertical-align: middle;
        }

        .panel-table tbody tr:last-child td {
            border-bottom: none;
        }

        /* === BADGES === */
        .panel-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        .panel-badge-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .panel-badge.draft { background: #f1f5f9; color: #64748b; }
        .panel-badge.draft .panel-badge-dot { background: #94a3b8; }

        .panel-badge.pending_payment { background: #fef3c7; color: #92400e; }
        .panel-badge.pending_payment .panel-badge-dot { background: #f59e0b; }

        .panel-badge.finding_editor { background: #dbeafe; color: #1e40af; }
        .panel-badge.finding_editor .panel-badge-dot { background: #3b82f6; }

        .panel-badge.editing { background: #e0e7ff; color: #3730a3; }
        .panel-badge.editing .panel-badge-dot { background: #6366f1; }

        .panel-badge.quality_review { background: #f3e8ff; color: #6b21a8; }
        .panel-badge.quality_review .panel-badge-dot { background: #a855f7; }

        .panel-badge.completed { background: #dcfce7; color: #166534; }
        .panel-badge.completed .panel-badge-dot { background: #22c55e; }

        .panel-badge.cancelled { background: #fee2e2; color: #991b1b; }
        .panel-badge.cancelled .panel-badge-dot { background: #ef4444; }

        /* === BUTTONS === */
        .panel-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            border-radius: 10px;
            font-size: 12.5px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
            white-space: nowrap;
        }

        .panel-btn svg {
            width: 14px;
            height: 14px;
        }

        .panel-btn-primary {
            background: var(--panel-accent);
            color: #fff;
            border-radius: 100px;
        }

        .panel-btn-primary:hover {
            background: var(--panel-accent-hover);
            transform: translateY(-1px);
            box-shadow: 0 3px 8px rgba(11, 19, 48, 0.15);
        }

        .panel-btn-outline {
            background: transparent;
            color: var(--panel-text-secondary);
            border: 1px solid var(--panel-border);
        }

        .panel-btn-outline:hover {
            border-color: var(--panel-accent);
            color: var(--panel-accent);
            background: var(--panel-accent-surface);
        }

        .panel-btn-danger {
            background: #fee2e2;
            color: #dc2626;
        }

        .panel-btn-danger:hover {
            background: #fecaca;
        }

        .panel-btn-warning {
            background: #fef3c7;
            color: #92400e;
        }

        .panel-btn-warning:hover {
            background: #fde68a;
        }

        .panel-btn-sm {
            padding: 6px 12px;
            font-size: 11.5px;
            border-radius: 8px;
        }

        /* === FORM INPUTS === */
        .panel-input {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid var(--panel-border);
            border-radius: 10px;
            font-size: 13px;
            font-family: inherit;
            color: var(--panel-text);
            background: #fff;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
            outline: none;
        }

        .panel-input:focus {
            border-color: var(--panel-accent);
            box-shadow: 0 0 0 3px rgba(45, 106, 79, 0.1);
        }

        .panel-input::placeholder {
            color: var(--panel-text-muted);
        }

        .panel-select {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid var(--panel-border);
            border-radius: 10px;
            font-size: 13px;
            font-family: inherit;
            color: var(--panel-text);
            background: #fff;
            transition: border-color 0.2s ease;
            outline: none;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%239ba89b' stroke-width='2'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 12px center;
            padding-right: 36px;
        }

        .panel-select:focus {
            border-color: var(--panel-accent);
            box-shadow: 0 0 0 3px rgba(45, 106, 79, 0.1);
        }

        .panel-label {
            display: block;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: var(--panel-text-muted);
            margin-bottom: 6px;
        }

        /* === ALERTS === */
        .panel-alert {
            padding: 14px 18px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .panel-alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .panel-alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .panel-alert-info {
            background: #dbeafe;
            color: #1e40af;
            border: 1px solid #bfdbfe;
        }

        /* === GRID === */
        .panel-grid-2 {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .panel-grid-3 {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        /* === PROGRESS TRACKER === */
        .panel-progress-tracker {
            display: flex;
            align-items: center;
            gap: 0;
            padding: 0;
        }

        .panel-progress-step {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            font-weight: 500;
            color: var(--panel-text-muted);
            white-space: nowrap;
        }

        .panel-progress-step.active {
            color: var(--panel-accent);
            font-weight: 700;
        }

        .panel-progress-step.completed {
            color: var(--panel-success);
        }

        .panel-progress-dot {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            border: 2px solid var(--panel-border);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            font-weight: 700;
            flex-shrink: 0;
            background: #fff;
        }

        .panel-progress-step.active .panel-progress-dot {
            border-color: var(--panel-accent);
            background: var(--panel-accent);
            color: #fff;
        }

        .panel-progress-step.completed .panel-progress-dot {
            border-color: var(--panel-success);
            background: var(--panel-success);
            color: #fff;
        }

        .panel-progress-line {
            width: 32px;
            height: 2px;
            background: var(--panel-border);
            flex-shrink: 0;
            margin: 0 4px;
        }

        .panel-progress-line.completed {
            background: var(--panel-success);
        }

        /* === EMPTY STATE === */
        .panel-empty {
            text-align: center;
            padding: 60px 24px;
        }

        .panel-empty-icon {
            font-size: 48px;
            margin-bottom: 16px;
        }

        .panel-empty-title {
            font-size: 18px;
            font-weight: 700;
            color: var(--panel-text);
            margin-bottom: 8px;
        }

        .panel-empty-desc {
            font-size: 13px;
            color: var(--panel-text-muted);
            max-width: 360px;
            margin: 0 auto;
        }

        /* === MOBILE OVERLAY === */
        .panel-sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.3);
            z-index: 40;
        }

        .panel-mobile-toggle {
            display: none;
            width: 42px;
            height: 42px;
            border-radius: 12px;
            border: 1px solid var(--panel-border);
            background: var(--panel-card-bg);
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .panel-mobile-toggle svg {
            width: 20px;
            height: 20px;
            color: var(--panel-text-secondary);
        }

        /* === ANIMATIONS === */
        @keyframes panelFadeIn {
            from { opacity: 0; transform: translateY(8px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .panel-animate {
            animation: panelFadeIn 0.4s ease forwards;
        }

        .panel-animate-delay-1 { animation-delay: 0.05s; opacity: 0; }
        .panel-animate-delay-2 { animation-delay: 0.1s; opacity: 0; }
        .panel-animate-delay-3 { animation-delay: 0.15s; opacity: 0; }
        .panel-animate-delay-4 { animation-delay: 0.2s; opacity: 0; }

        /* === RESPONSIVE === */
        @media (max-width: 1024px) {
            .panel-sidebar {
                transform: translateX(-100%);
            }

            .panel-sidebar.open {
                transform: translateX(0);
            }

            .panel-sidebar-overlay.open {
                display: block;
            }

            .panel-main {
                margin-left: 0;
            }

            .panel-mobile-toggle {
                display: flex;
            }

            .panel-grid-2, .panel-grid-3 {
                grid-template-columns: 1fr;
            }

            .panel-content {
                padding: 0 16px 24px;
            }

            .panel-header {
                padding: 16px;
            }
        }

        @media (max-width: 640px) {
            .panel-stats-grid {
                grid-template-columns: 1fr 1fr;
            }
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
            color: #ffffff;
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
            background: var(--panel-text);
            color: #ffffff;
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
    </style>
</head>

<body class="panel-body">
    {{-- Sidebar Overlay for Mobile --}}
    <div class="panel-sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

    {{-- Sidebar --}}
    <aside class="panel-sidebar" id="panelSidebar">
        {{-- Logo --}}
        <div class="panel-sidebar-logo">
            <img src="{{ asset('image/logo.jpeg') }}" alt="Juri Lingua">
            <span>Juri Lingua</span>
        </div>

        {{-- Navigation --}}
        <nav class="panel-nav">
            @if(Auth::user()->role === 'admin')
                <div class="panel-nav-section">
                    <div class="panel-nav-label">Utama</div>
                    <a href="{{ route('admin.orders') }}" class="panel-nav-item {{ request()->routeIs('admin.orders') ? 'active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
                        Overview
                    </a>
                    <a href="{{ route('admin.orders') }}?status=pending_payment" class="panel-nav-item {{ request()->routeIs('admin.orders') && request('status') === 'pending_payment' ? 'active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                        Pesanan
                        @php $pendingCount = \App\Models\Order::where('status', 'pending_payment')->count(); @endphp
                        @if($pendingCount > 0)
                            <span class="panel-nav-badge">{{ $pendingCount }}</span>
                        @endif
                    </a>
                </div>

                <div class="panel-nav-section">
                    <div class="panel-nav-label">Analitik</div>
                    <a href="{{ route('admin.statistics') }}" class="panel-nav-item {{ request()->routeIs('admin.statistics') ? 'active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
                        Statistik
                    </a>
                </div>

                <div class="panel-nav-section">
                    <div class="panel-nav-label">Lainnya</div>
                    <a href="{{ route('profile.edit') }}" class="panel-nav-item {{ request()->routeIs('profile.edit') ? 'active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
                        Pengaturan
                    </a>
                </div>

            @elseif(Auth::user()->role === 'editor')
                <div class="panel-nav-section">
                    <div class="panel-nav-label">Utama</div>
                    <a href="{{ route('editor.dashboard') }}" class="panel-nav-item {{ request()->routeIs('editor.dashboard') ? 'active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
                        Dashboard
                    </a>
                </div>

                <div class="panel-nav-section">
                    <div class="panel-nav-label">Lainnya</div>
                    <a href="{{ route('profile.edit') }}" class="panel-nav-item {{ request()->routeIs('profile.edit') ? 'active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
                        Pengaturan
                    </a>
                </div>

            @else {{-- Client --}}
                <div class="panel-nav-section">
                    <div class="panel-nav-label">Utama</div>
                    <a href="{{ route('client.dashboard') }}" class="panel-nav-item {{ request()->routeIs('client.dashboard') ? 'active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
                        Dashboard
                    </a>
                    <a href="{{ route('checkout') }}" class="panel-nav-item {{ request()->routeIs('checkout') ? 'active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        Pesan Baru
                    </a>
                </div>

                <div class="panel-nav-section">
                    <div class="panel-nav-label">Pesanan</div>
                    <a href="{{ route('client.dashboard') }}" class="panel-nav-item {{ request()->routeIs('dashboard.order') ? 'active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                        Pesanan Saya
                    </a>
                </div>

                <div class="panel-nav-section">
                    <div class="panel-nav-label">Lainnya</div>
                    <a href="{{ route('profile.edit') }}" class="panel-nav-item {{ request()->routeIs('profile.edit') ? 'active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
                        Pengaturan
                    </a>
                </div>
            @endif
        </nav>

        {{-- User Section --}}
        <div class="panel-sidebar-user">
            <div class="panel-sidebar-user-avatar">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
            <div class="panel-sidebar-user-info">
                <div class="panel-sidebar-user-name">{{ Auth::user()->name }}</div>
                <div class="panel-sidebar-user-role">{{ Auth::user()->role }}</div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="panel-sidebar-logout" title="Keluar">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                </button>
            </form>
        </div>
    </aside>

    {{-- Main Content --}}
    <div class="panel-main">
        {{-- Header --}}
        <header class="panel-header">
            <div class="panel-header-left" style="display:flex; flex-direction:row; align-items:center; gap:16px;">
                <button class="panel-mobile-toggle" onclick="toggleSidebar()">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
                </button>
                <div>
                    <div class="panel-header-greeting">{{ $greeting ?? 'Selamat Datang' }}, {{ Auth::user()->name }} 👋</div>
                    <div class="panel-header-sub">{{ $headerSub ?? 'Berikut ringkasan panel Anda hari ini' }}</div>
                </div>
            </div>
            <div class="panel-header-right">
                @isset($headerAction)
                    {{ $headerAction }}
                @endisset

                <button class="panel-notification-btn" title="Notifikasi">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                </button>
            </div>
        </header>

        {{-- Flash Messages --}}
        <div class="panel-content">
            @if(session('success'))
                <div class="panel-alert panel-alert-success panel-animate">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="panel-alert panel-alert-error panel-animate">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                    {{ session('error') }}
                </div>
            @endif

            {{-- Page Content --}}
            {{ $slot }}
        </div>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('panelSidebar');
            const overlay = document.getElementById('sidebarOverlay');
            sidebar.classList.toggle('open');
            overlay.classList.toggle('open');
        }
    </script>

    <!-- ===== FLOATING WHATSAPP ===== -->
    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', config('jurilingua.company.phone', '6281234567890')) }}?text={{ urlencode('Halo Juri Lingua, saya ingin bertanya tentang layanan penyuntingan akademik.') }}" target="_blank" rel="noopener" class="pub-whatsapp">
        <span class="pub-whatsapp-tooltip">Chat dengan kami</span>
        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
    </a>
</body>
</html>
