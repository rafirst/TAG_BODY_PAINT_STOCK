<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'TAG BODY PAINT STOCK') — Toyota Bengkel</title>

    {{-- Google Fonts: Rajdhani (display otomotif) + DM Sans (body) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;500;600;700&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,300&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        /* ════════════════════════════════════════════════
           CSS VARIABLES — TOYOTA PALETTE
        ════════════════════════════════════════════════ */
        :root {
            --black:      #0a0a0a;
            --black-2:    #111111;
            --black-3:    #1a1a1a;
            --black-4:    #222222;
            --panel:      #161616;
            --border:     #2a2a2a;
            --border-2:   #333333;

            --red:        #EB0A1E;   /* Toyota Red */
            --red-dark:   #c00818;
            --red-glow:   rgba(235,10,30,0.18);

            --silver:     #C0C0C0;
            --silver-2:   #8a8a8a;
            --silver-3:   #505050;

            --white:      #F5F5F5;
            --white-dim:  #aaaaaa;

            --blue:       #3b82f6;

            --font-display: 'Rajdhani', sans-serif;
            --font-body:    'DM Sans', sans-serif;

            --radius:     4px;
            --radius-lg:  8px;
            --transition: 0.2s cubic-bezier(0.4,0,0.2,1);
        }

        /* ════════════════════════════════════════════════
           RESET & BASE
        ════════════════════════════════════════════════ */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: var(--font-body);
            background-color: var(--black);
            color: var(--white);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            font-size: 14px;
            line-height: 1.6;
        }

        /* Diagonal carbon-fiber texture overlay */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image:
                repeating-linear-gradient(
                    45deg,
                    transparent,
                    transparent 2px,
                    rgba(255,255,255,0.012) 2px,
                    rgba(255,255,255,0.012) 4px
                );
            pointer-events: none;
            z-index: 0;
        }

        /* ════════════════════════════════════════════════
           TOPBAR
        ════════════════════════════════════════════════ */
        .topbar {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: var(--black-2);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            padding: 0 2rem;
            height: 60px;
            gap: 1.5rem;
        }

        /* Red racing stripe on top */
        .topbar::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--red), #ff4d5e, var(--red));
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
            flex-shrink: 0;
        }

        .brand-logo {
            width: 36px;
            height: 36px;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Toyota-inspired ellipse logo (CSS only) */
        .brand-logo::before {
            content: 'T';
            font-family: var(--font-display);
            font-size: 22px;
            font-weight: 700;
            color: var(--red);
            position: relative;
            z-index: 2;
        }

        .brand-logo-ring {
            position: absolute;
            inset: 0;
            border: 2px solid var(--red);
            border-radius: 50%;
            opacity: 0.6;
        }

        .brand-logo-ring:nth-child(2) {
            width: 60%;
            height: 100%;
            left: 20%;
            border-radius: 50%;
        }

        .brand-name {
            font-family: var(--font-display);
            font-size: 20px;
            font-weight: 700;
            letter-spacing: 3px;
            color: var(--white);
            text-transform: uppercase;
        }

        .brand-name span {
            color: var(--red);
        }

        .brand-sub {
            font-size: 9px;
            letter-spacing: 2px;
            color: var(--silver-2);
            text-transform: uppercase;
            line-height: 1;
        }

        .brand-text { display: flex; flex-direction: column; gap: 1px; }

        /* Topbar nav */
        .topnav {
            display: flex;
            align-items: center;
            gap: 0.25rem;
            margin-left: auto;
        }

        .topnav a {
            display: flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.4rem 0.85rem;
            text-decoration: none;
            color: var(--silver-2);
            font-family: var(--font-display);
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            border-radius: var(--radius);
            transition: all var(--transition);
            border: 1px solid transparent;
        }

        .topnav a:hover,
        .topnav a.active {
            color: var(--white);
            background: var(--black-4);
            border-color: var(--border-2);
        }

        .topnav a.active {
            color: var(--red);
            border-color: var(--red-glow);
            background: rgba(235,10,30,0.08);
        }

        .topnav a i { font-size: 14px; }

        /* Export button */
        .btn-export {
            display: flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.4rem 0.9rem;
            background: rgba(192,192,192,0.08);
            border: 1px solid var(--silver-3);
            color: var(--silver);
            font-family: var(--font-display);
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            text-decoration: none;
            border-radius: var(--radius);
            transition: all var(--transition);
            margin-left: 0.5rem;
        }

        .btn-export:hover {
            background: rgba(192,192,192,0.16);
            border-color: var(--silver);
            color: var(--white);
        }

        /* ════════════════════════════════════════════════
           SIDEBAR
        ════════════════════════════════════════════════ */
        .layout {
            display: flex;
            flex: 1;
            position: relative;
            z-index: 1;
        }

        .sidebar {
            width: 220px;
            background: var(--panel);
            border-right: 1px solid var(--border);
            padding: 1.5rem 0;
            flex-shrink: 0;
            position: sticky;
            top: 60px;
            height: calc(100vh - 60px);
            overflow-y: auto;
        }

        .sidebar-section {
            padding: 0 1rem 1rem;
        }

        .sidebar-label {
            font-family: var(--font-display);
            font-size: 9px;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: var(--silver-3);
            padding: 0 0.75rem;
            margin-bottom: 0.4rem;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            padding: 0.55rem 0.75rem;
            text-decoration: none;
            color: var(--silver-2);
            font-size: 13px;
            font-weight: 500;
            border-radius: var(--radius);
            transition: all var(--transition);
            border-left: 2px solid transparent;
            margin-bottom: 2px;
        }

        .sidebar-link i {
            font-size: 15px;
            width: 18px;
            text-align: center;
        }

        .sidebar-link:hover {
            color: var(--white);
            background: var(--black-4);
            border-left-color: var(--border-2);
        }

        .sidebar-link.active {
            color: var(--red);
            background: var(--red-glow);
            border-left-color: var(--red);
            font-weight: 600;
        }

        .sidebar-divider {
            border: none;
            border-top: 1px solid var(--border);
            margin: 1rem;
        }

        /* Speedometer gauge decoration */
        .sidebar-gauge {
            margin: 1.5rem 1rem 0;
            padding: 1rem;
            background: var(--black-3);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            text-align: center;
        }

        .gauge-title {
            font-family: var(--font-display);
            font-size: 9px;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--silver-3);
            margin-bottom: 0.5rem;
        }

        .gauge-arc {
            width: 80px;
            height: 40px;
            margin: 0 auto;
            border: 3px solid var(--border-2);
            border-bottom: none;
            border-radius: 80px 80px 0 0;
            position: relative;
            overflow: hidden;
        }

        .gauge-arc::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform-origin: bottom center;
            transform: translateX(-50%) rotate(30deg);
            width: 2px;
            height: 90%;
            background: var(--red);
            border-radius: 2px;
        }

        .gauge-val {
            font-family: var(--font-display);
            font-size: 18px;
            font-weight: 700;
            color: var(--white);
            margin-top: 0.25rem;
        }

        .gauge-unit {
            font-size: 9px;
            color: var(--silver-3);
            letter-spacing: 1px;
        }

        /* ════════════════════════════════════════════════
           MAIN CONTENT
        ════════════════════════════════════════════════ */
        .main {
            flex: 1;
            padding: 2rem;
            min-width: 0;
        }

        /* Page header */
        .page-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            margin-bottom: 2rem;
            gap: 1rem;
        }

        .page-title-wrap {}

        .page-eyebrow {
            font-family: var(--font-display);
            font-size: 10px;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: var(--red);
            margin-bottom: 0.25rem;
        }

        .page-title {
            font-family: var(--font-display);
            font-size: 28px;
            font-weight: 700;
            letter-spacing: 1px;
            color: var(--white);
            line-height: 1.1;
        }

        .page-title-sub {
            font-size: 12px;
            color: var(--silver-2);
            margin-top: 0.25rem;
        }

        .page-actions { display: flex; gap: 0.5rem; align-items: center; }

        /* ════════════════════════════════════════════════
           STAT CARDS
        ════════════════════════════════════════════════ */
        .stat-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 1.25rem;
            position: relative;
            overflow: hidden;
            transition: border-color var(--transition);
        }

        .stat-card:hover { border-color: var(--border-2); }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 2px;
        }

        .stat-card.red::before   { background: var(--red); }
        .stat-card.silver::before { background: var(--silver); }
        .stat-card.white::before  { background: var(--white-dim); }
        .stat-card.green::before  { background: #27ae60; }

        .stat-icon {
            width: 36px;
            height: 36px;
            border-radius: var(--radius);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            margin-bottom: 0.75rem;
        }

        .stat-card.red .stat-icon    { background: var(--red-glow); color: var(--red); }
        .stat-card.silver .stat-icon { background: rgba(192,192,192,0.1); color: var(--silver); }
        .stat-card.white .stat-icon  { background: rgba(245,245,245,0.07); color: var(--white-dim); }
        .stat-card.green .stat-icon  { background: rgba(39,174,96,0.1); color: #27ae60; }

        .stat-val {
            font-family: var(--font-display);
            font-size: 30px;
            font-weight: 700;
            line-height: 1;
            color: var(--white);
        }

        .stat-label {
            font-size: 11px;
            color: var(--silver-2);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 0.25rem;
        }

        .stat-corner {
            position: absolute;
            right: 1rem;
            bottom: 0.75rem;
            font-size: 48px;
            opacity: 0.04;
            line-height: 1;
        }

        /* ════════════════════════════════════════════════
           TABLE / PANEL
        ════════════════════════════════════════════════ */
        .panel {
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            overflow: hidden;
        }

        .panel-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1rem 1.25rem;
            border-bottom: 1px solid var(--border);
        }

        .panel-title {
            font-family: var(--font-display);
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--white);
        }

        .panel-body { padding: 1.25rem; }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        thead th {
            padding: 0.65rem 1rem;
            text-align: left;
            font-family: var(--font-display);
            font-size: 10px;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--silver-3);
            border-bottom: 1px solid var(--border);
            background: var(--black-3);
            white-space: nowrap;
        }

        tbody td {
            padding: 0.8rem 1rem;
            border-bottom: 1px solid var(--border);
            color: var(--white-dim);
            vertical-align: middle;
        }

        tbody tr:last-child td { border-bottom: none; }

        tbody tr:hover td {
            background: var(--black-3);
            color: var(--white);
        }

        /* ════════════════════════════════════════════════
           BADGES
        ════════════════════════════════════════════════ */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            padding: 0.2rem 0.6rem;
            border-radius: 2px;
            font-family: var(--font-display);
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .badge-red    { background: var(--red-glow); color: var(--red); border: 1px solid rgba(235,10,30,0.3); }
        .badge-silver { background: rgba(192,192,192,0.08); color: var(--silver); border: 1px solid var(--silver-3); }
        .badge-green  { background: rgba(39,174,96,0.1); color: #27ae60; border: 1px solid rgba(39,174,96,0.3); }
        .badge-blue   { background: rgba(59,130,246,0.1); color: #3b82f6; border: 1px solid rgba(59,130,246,0.3); }
        .badge-warn   { background: rgba(230,160,30,0.1); color: #e6a01e; border: 1px solid rgba(230,160,30,0.3); }

        /* ════════════════════════════════════════════════
           BUTTONS
        ════════════════════════════════════════════════ */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.5rem 1rem;
            border: 1px solid transparent;
            border-radius: var(--radius);
            font-family: var(--font-display);
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            text-decoration: none;
            cursor: pointer;
            transition: all var(--transition);
            white-space: nowrap;
        }

        .btn-primary {
            background: var(--red);
            color: var(--white);
            border-color: var(--red);
        }

        .btn-primary:hover {
            background: var(--red-dark);
            border-color: var(--red-dark);
            color: var(--white);
            box-shadow: 0 0 16px var(--red-glow);
        }

        .btn-secondary {
            background: transparent;
            color: var(--silver);
            border-color: var(--border-2);
        }

        .btn-secondary:hover {
            background: var(--black-4);
            color: var(--white);
            border-color: var(--silver-3);
        }

        .btn-danger {
            background: transparent;
            color: var(--red);
            border-color: rgba(235,10,30,0.3);
        }

        .btn-danger:hover {
            background: var(--red-glow);
            border-color: var(--red);
        }

        .btn-sm {
            padding: 0.3rem 0.65rem;
            font-size: 10px;
        }

        .btn-icon {
            width: 30px;
            height: 30px;
            padding: 0;
            justify-content: center;
        }

        /* ════════════════════════════════════════════════
           FORMS
        ════════════════════════════════════════════════ */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.25rem;
        }

        .form-grid.cols-3 { grid-template-columns: 1fr 1fr 1fr; }
        .form-full { grid-column: 1 / -1; }

        .form-group { display: flex; flex-direction: column; gap: 0.4rem; }

        .form-label {
            font-family: var(--font-display);
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--silver-2);
        }

        .form-label .req { color: var(--red); margin-left: 2px; }

        .form-control {
            background: var(--black-3);
            border: 1px solid var(--border-2);
            border-radius: var(--radius);
            padding: 0.6rem 0.85rem;
            color: var(--white);
            font-family: var(--font-body);
            font-size: 13px;
            transition: all var(--transition);
            width: 100%;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--red);
            background: var(--black-4);
            box-shadow: 0 0 0 3px var(--red-glow);
        }

        .form-control::placeholder { color: var(--silver-3); }

        select.form-control option {
            background: var(--black-3);
            color: var(--white);
        }

        textarea.form-control { resize: vertical; min-height: 90px; }

        .form-hint { font-size: 11px; color: var(--silver-3); }

        .form-error {
            font-size: 11px;
            color: #ff6b6b;
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        .form-control.is-invalid { border-color: #ff4444; }

        /* ════════════════════════════════════════════════
           ALERTS / FLASH
        ════════════════════════════════════════════════ */
        .alert {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            padding: 0.85rem 1.1rem;
            border-radius: var(--radius);
            margin-bottom: 1.5rem;
            font-size: 13px;
            border: 1px solid;
        }

        .alert-success {
            background: rgba(39,174,96,0.08);
            border-color: rgba(39,174,96,0.3);
            color: #5ddb95;
        }

        .alert-danger {
            background: var(--red-glow);
            border-color: rgba(235,10,30,0.4);
            color: #ff7b84;
        }

        .alert i { margin-top: 1px; flex-shrink: 0; }

        /* ════════════════════════════════════════════════
           PAGINATION
        ════════════════════════════════════════════════ */
        .pagination-wrap {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.85rem 1.25rem;
            border-top: 1px solid var(--border);
            font-size: 12px;
            color: var(--silver-2);
        }

        .pagination {
            display: flex;
            gap: 0.25rem;
            list-style: none;
        }

        .page-link {
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 30px;
            height: 30px;
            padding: 0 0.5rem;
            border-radius: var(--radius);
            text-decoration: none;
            color: var(--silver-2);
            font-size: 12px;
            border: 1px solid var(--border);
            transition: all var(--transition);
        }

        .page-link:hover,
        .page-item.active .page-link {
            background: var(--red);
            border-color: var(--red);
            color: var(--white);
        }

        .page-item.disabled .page-link {
            opacity: 0.3;
            pointer-events: none;
        }

        /* ── Fix Laravel pagination SVG chevron size ── */
        .pagination-wrap nav svg,
        nav[aria-label] svg {
            width: 8px !important;
            height: 8px !important;
            min-width: 8px !important;
            min-height: 8px !important;
            max-width: 8px !important;
            max-height: 8px !important;
            display: inline-block !important;
        }

        .pagination-wrap nav span,
        .pagination-wrap nav a,
        nav[aria-label] span,
        nav[aria-label] a {
            font-size: 11px !important;
            padding: 4px 8px !important;
            min-height: auto !important;
        }

        nav[aria-label] {
            font-size: 11px;
        }

        /* ════════════════════════════════════════════════
           PHOTO UPLOAD
        ════════════════════════════════════════════════ */
        .upload-zone {
            border: 2px dashed var(--border-2);
            border-radius: var(--radius-lg);
            padding: 2rem;
            text-align: center;
            cursor: pointer;
            transition: all var(--transition);
        }

        .upload-zone:hover {
            border-color: var(--red);
            background: var(--red-glow);
        }

        .upload-zone i {
            font-size: 32px;
            color: var(--silver-3);
            display: block;
            margin-bottom: 0.5rem;
        }

        .upload-zone p {
            font-size: 12px;
            color: var(--silver-2);
        }

        .upload-zone input[type="file"] {
            display: none;
        }

        /* ════════════════════════════════════════════════
           RACING STRIPE DECORATIONS
        ════════════════════════════════════════════════ */
        .stripe-accent {
            height: 1px;
            background: linear-gradient(90deg, var(--red), transparent);
            margin-bottom: 1.5rem;
        }

        /* ════════════════════════════════════════════════
           RESPONSIVE
        ════════════════════════════════════════════════ */
        @media (max-width: 768px) {
            .sidebar { display: none; }
            .main { padding: 1rem; }
            .form-grid { grid-template-columns: 1fr; }
            .topbar { padding: 0 1rem; }
            .brand-sub, .topnav a span { display: none; }
        }

        /* ════════════════════════════════════════════════
           UTILITY
        ════════════════════════════════════════════════ */
        .text-red    { color: var(--red); }
        .text-silver { color: var(--silver); }
        .text-dim    { color: var(--silver-2); }
        .text-white  { color: var(--white); }
        .text-right  { text-align: right; }
        .text-center { text-align: center; }
        .fw-bold     { font-weight: 600; }
        .font-display { font-family: var(--font-display); }
        .mb-0 { margin-bottom: 0; }
        .mt-1 { margin-top: 0.5rem; }
        .mt-2 { margin-top: 1rem; }
        .d-flex { display: flex; }
        .align-center { align-items: center; }
        .gap-1 { gap: 0.5rem; }
        .gap-2 { gap: 1rem; }
        .w-100 { width: 100%; }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(8px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .fade-in { animation: fadeIn 0.4s ease both; }
    </style>

    @stack('styles')
</head>
<body>

{{-- ══ TOPBAR ══════════════════════════════════════════════════ --}}
<header class="topbar">
    <a href="{{ route('stocks.index') }}" class="brand">
        <div class="brand-logo">
            <div class="brand-logo-ring"></div>
            <div class="brand-logo-ring"></div>
        </div>
        <div class="brand-text">
            <span class="brand-name">TAG BODY PAINT <span>STOCK</span></span>
            <span class="brand-sub">Bengkel Management</span>
        </div>
    </a>

    <nav class="topnav">
        <a href="{{ route('stocks.index') }}" class="{{ request()->routeIs('stocks.*') ? 'active' : '' }}">
            <i class="bi bi-grid-3x3-gap"></i>
            <span>Stok</span>
        </a>
        <a href="{{ route('stock-ins.index') }}" class="{{ request()->routeIs('stock-ins.*') ? 'active' : '' }}">
            <i class="bi bi-box-arrow-in-down"></i>
            <span>Masuk</span>
        </a>
        <a href="{{ route('stock-outs.index') }}" class="{{ request()->routeIs('stock-outs.*') ? 'active' : '' }}">
            <i class="bi bi-box-arrow-up"></i>
            <span>Keluar</span>
        </a>
        <a href="{{ route('returns.index') }}" class="{{ request()->routeIs('returns.*') ? 'active' : '' }}">
            <i class="bi bi-arrow-counterclockwise"></i>
            <span>Returns</span>
        </a>
        <a href="{{ route('export.excel') }}" class="btn-export">
            <i class="bi bi-file-earmark-excel"></i>
            <span>Export</span>
        </a>
        <form action="{{ route('logout') }}" method="POST" style="display:inline">
            @csrf
            <button type="submit" class="btn-export" style="border-color: #F44336; color: #F44336;"
                onmouseover="this.style.borderColor='#F44336'; this.style.color='#fff'; this.style.background='rgba(244,67,54,0.2)'"
                onmouseout="this.style.borderColor='#F44336'; this.style.color='#F44336'; this.style.background='transparent'">
                <i class="bi bi-box-arrow-right"></i>
                <span>Logout</span>
            </button>
        </form>
    </nav>
</header>

{{-- ══ LAYOUT ═══════════════════════════════════════════════════ --}}
<div class="layout">

    {{-- SIDEBAR --}}
    <aside class="sidebar">
        <div class="sidebar-section">
            <div class="sidebar-label">Master Data</div>
            <a href="{{ route('stocks.index') }}" class="sidebar-link {{ request()->routeIs('stocks.index') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a href="{{ route('stocks.master') }}" class="sidebar-link {{ request()->routeIs('stocks.master') ? 'active' : '' }}">
                <i class="bi bi-boxes"></i> Master Stock
            </a>
        </div>

        <hr class="sidebar-divider">

        <div class="sidebar-section">
            <div class="sidebar-label">Transaksi</div>
            <a href="{{ route('stock-ins.create') }}" class="sidebar-link {{ request()->routeIs('stock-ins.create') ? 'active' : '' }}">
                <i class="bi bi-box-arrow-in-down"></i> Barang Masuk
            </a>
            <a href="{{ route('stock-outs.create') }}" class="sidebar-link {{ request()->routeIs('stock-outs.create') ? 'active' : '' }}">
                <i class="bi bi-tools"></i> Work Order
            </a>
            <a href="{{ route('returns.create') }}" class="sidebar-link {{ request()->routeIs('returns.create') ? 'active' : '' }}">
                <i class="bi bi-arrow-counterclockwise"></i> Returns
            </a>
        </div>

        <hr class="sidebar-divider">

        @if(auth()->user()?->is_admin)
        <div class="sidebar-section">
            <div class="sidebar-label">Histori</div>
            <a href="{{ route('stock-ins.index') }}" class="sidebar-link {{ request()->routeIs('stock-ins.index') ? 'active' : '' }}">
                <i class="bi bi-clock-history"></i> Histori Stock In
            </a>
            <a href="{{ route('stock-outs.index') }}" class="sidebar-link {{ request()->routeIs('stock-outs.index') ? 'active' : '' }}">
                <i class="bi bi-clock-history"></i> Histori Stock Out
            </a>
            <a href="{{ route('work-orders.index') }}" class="sidebar-link {{ request()->routeIs('work-orders.*') ? 'active' : '' }}">
                <i class="bi bi-clock-history"></i> Histori Work Order
            </a>
            <a href="{{ route('returns.index') }}" class="sidebar-link {{ request()->routeIs('returns.index') ? 'active' : '' }}">
                <i class="bi bi-clock-history"></i> Histori Return
            </a>
        </div>

        <hr class="sidebar-divider">
        @endif

        <div class="sidebar-section">
            <div class="sidebar-label">Laporan</div>
            <a href="{{ route('export.excel') }}" class="sidebar-link">
                <i class="bi bi-file-earmark-excel"></i> Export Excel
            </a>
        </div>

        @if(auth()->user()?->is_admin)
            <hr class="sidebar-divider">

            <div class="sidebar-section">
                <div class="sidebar-label">Admin</div>
                <a href="{{ route('admin.users.index') }}" class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <i class="bi bi-people-fill"></i> Manajemen User
                </a>
                <a href="{{ route('audit-logs.index') }}" class="sidebar-link {{ request()->routeIs('audit-logs.*') ? 'active' : '' }}">
                    <i class="bi bi-clock-history"></i> Audit Log
                </a>
            </div>
        @endif

        <div class="sidebar-gauge">
            <div class="gauge-title">System</div>
            <div class="gauge-arc"></div>
            <div class="gauge-val">ON</div>
            <div class="gauge-unit">STATUS · AKTIF</div>
        </div>
    </aside>

    {{-- MAIN --}}
    <main class="main fade-in">

        {{-- Flash messages --}}
        @if(session('success'))
            <div class="alert alert-success">
                <i class="bi bi-check-circle-fill"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if($errors->has('error'))
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <span>{{ $errors->first('error') }}</span>
            </div>
        @endif

        @yield('content')
    </main>
</div>

@stack('scripts')

{{-- ══ Fix Laravel pagination SVG chevron — override inline attribute ══ --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('nav[aria-label] svg').forEach(function (svg) {
            svg.setAttribute('width', '8');
            svg.setAttribute('height', '8');
            svg.style.width = '8px';
            svg.style.height = '8px';
        });
    });
</script>

</body>
</html>