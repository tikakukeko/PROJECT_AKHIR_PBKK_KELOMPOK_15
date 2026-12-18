<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Helpdesk Tiket Layanan') — PBKK UNIB</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --page-bg: #f3f5fc;
            --navbar-bg: rgba(255, 255, 255, 0.88);
            --card-bg: #ffffff;
            --card-soft: #f2f4fc;
            --text-main: #1a1935;
            --text-muted: #7a7e9a;
            --border-soft: rgba(107, 108, 246, 0.12);
            --accent: #6b6cf6;
            --accent-hover: #5859e6;
            --accent-soft: #eef0ff;
            --ink-btn: #1a1935;
            --ink-btn-text: #ffffff;
            --shadow-nav: 0 8px 28px rgba(26, 30, 74, 0.05);
            --shadow-card: 0 12px 32px rgba(26, 30, 74, 0.05);
            --shadow-float: 0 16px 36px rgba(26, 30, 74, 0.085);
            --input-bg: #f5f6fb;
            --table-hover: #f7f8fe;
            --navbar-height: 72px;
        }

        [data-theme="dark"] {
            --page-bg: #111326;
            --navbar-bg: rgba(22, 24, 45, 0.88);
            --card-bg: #1c1f3a;
            --card-soft: #242848;
            --text-main: #f3f4fc;
            --text-muted: #9da2c4;
            --border-soft: rgba(139, 141, 255, 0.16);
            --accent: #7677ff;
            --accent-hover: #6465f2;
            --accent-soft: rgba(118, 119, 255, 0.18);
            --ink-btn: #f3f4fc;
            --ink-btn-text: #16182d;
            --shadow-nav: 0 10px 28px rgba(0, 0, 0, 0.34);
            --shadow-card: 0 10px 28px rgba(0, 0, 0, 0.25);
            --shadow-float: 0 14px 34px rgba(0, 0, 0, 0.34);
            --input-bg: #232746;
            --table-hover: rgba(118, 119, 255, 0.09);
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: var(--page-bg);
            color: var(--text-main);
            min-height: 100vh;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
            display: flex;
            flex-direction: column;
        }

        /* Fixed Full-Width Top Navbar */
        .fixed-topbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: var(--navbar-height);
            z-index: 1030;
            background: var(--navbar-bg);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border-soft);
            box-shadow: var(--shadow-nav);
            padding: 0 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 28px;
            min-width: 0;
        }

        .brand-mark {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: var(--text-main);
            font-weight: 800;
            font-size: 1rem;
            letter-spacing: -0.3px;
            white-space: nowrap;
        }

        .brand-mark:hover {
            color: var(--text-main);
        }

        .brand-icon {
            width: 36px;
            height: 36px;
            border-radius: 12px;
            background: linear-gradient(145deg, #6b6cf6, #7a73fb);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.05rem;
            box-shadow: 0 6px 14px rgba(107, 108, 246, 0.3);
            flex-shrink: 0;
        }

        .topbar-tabs {
            display: flex;
            align-items: center;
            gap: 22px;
        }

        .topbar-tab {
            text-decoration: none;
            color: var(--text-muted);
            font-size: 0.88rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 6px 2px;
            position: relative;
            white-space: nowrap;
            transition: color 0.18s ease;
        }

        .topbar-tab:hover,
        .topbar-tab.active {
            color: var(--text-main);
        }

        .topbar-tab.active::after {
            content: '';
            position: absolute;
            left: 0;
            right: 0;
            bottom: -6px;
            height: 2.5px;
            border-radius: 999px;
            background: var(--accent);
        }

        .topbar-search {
            position: relative;
            flex: 0 1 280px;
            min-width: 180px;
        }

        .topbar-search input {
            width: 100%;
            height: 40px;
            border-radius: 14px;
            border: 1px solid var(--border-soft);
            background: var(--input-bg);
            color: var(--text-main);
            padding: 0 14px 0 38px;
            font-size: 0.84rem;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s, background-color 0.2s;
        }

        .topbar-search input:focus {
            background: var(--card-bg);
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(107, 108, 246, 0.15);
        }

        .topbar-search i {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 0.88rem;
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }

        /* Fixed Curved Left Purple Icon Rail */
        .side-rail-fixed {
            position: fixed;
            left: 0;
            top: calc(50% + (var(--navbar-height) / 2));
            transform: translateY(-50%);
            z-index: 1020;
            width: 68px;
            background: linear-gradient(180deg, #6b6cf6 0%, #7570f7 55%, #6563ec 100%);
            border-radius: 0 34px 34px 0;
            padding: 26px 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 14px;
            box-shadow: 10px 16px 34px rgba(107, 108, 246, 0.28);
        }

        .rail-link {
            width: 44px;
            height: 44px;
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: rgba(255, 255, 255, 0.84);
            font-size: 1.12rem;
            text-decoration: none;
            position: relative;
            transition: all 0.2s ease;
            border: 0;
            background: transparent;
            cursor: pointer;
        }

        .rail-link:hover {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.16);
            transform: translateY(-1px);
        }

        .rail-link.active {
            background: #ffffff;
            color: #6b6cf6;
            box-shadow: 0 8px 18px rgba(26, 25, 53, 0.16);
        }

        .rail-badge {
            position: absolute;
            top: 4px;
            right: 2px;
            font-size: 0.52rem;
            font-weight: 800;
            letter-spacing: 0.3px;
            background: #53d2b0;
            color: #0e382d;
            padding: 1px 4px;
            border-radius: 999px;
            line-height: 1.1;
        }

        /* Full-Viewport Page Canvas (No Outer Boxed Container) */
        .page-workspace {
            flex: 1;
            width: 100%;
            min-height: 100vh;
            padding-top: calc(var(--navbar-height) + 26px);
            padding-bottom: 28px;
            padding-right: 36px;
            padding-left: 36px;
            display: flex;
            flex-direction: column;
        }

        .page-workspace.has-rail {
            padding-left: 100px;
        }

        /* Light / Dark Segmented Pill */
        .theme-switch {
            display: inline-flex;
            align-items: center;
            background: var(--card-soft);
            padding: 4px;
            border-radius: 13px;
            border: 1px solid var(--border-soft);
            gap: 2px;
        }

        .theme-btn {
            border: 0;
            background: transparent;
            color: var(--text-muted);
            font-size: 0.78rem;
            font-weight: 600;
            padding: 5px 11px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .theme-btn.active {
            background: var(--accent);
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(107, 108, 246, 0.35);
        }

        .icon-circle-btn {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            border: 1px solid var(--border-soft);
            background: var(--card-bg);
            color: var(--text-main);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: all 0.18s ease;
            position: relative;
        }

        .icon-circle-btn:hover {
            border-color: var(--accent);
            color: var(--accent);
        }

        .btn-soft-chip {
            background: var(--card-soft);
            color: var(--text-main);
            border: 1px solid var(--border-soft);
            border-radius: 12px;
            padding: 8px 13px;
            font-size: 0.82rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            text-decoration: none;
            white-space: nowrap;
            transition: all 0.18s ease;
        }

        .btn-soft-chip:hover {
            border-color: var(--accent);
            color: var(--accent);
        }

        .btn-ink {
            background: var(--ink-btn);
            color: var(--ink-btn-text);
            border: 0;
            border-radius: 13px;
            padding: 9px 18px;
            font-size: 0.83rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            text-decoration: none;
            white-space: nowrap;
            transition: transform 0.15s ease, opacity 0.15s ease;
        }

        .btn-ink:hover {
            color: var(--ink-btn-text);
            opacity: 0.92;
            transform: translateY(-1px);
        }

        .btn-accent {
            background: var(--accent);
            color: #ffffff;
            border: 0;
            border-radius: 13px;
            padding: 9px 18px;
            font-size: 0.83rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            text-decoration: none;
            white-space: nowrap;
            transition: all 0.18s ease;
        }

        .btn-accent:hover {
            background: var(--accent-hover);
            color: #ffffff;
            transform: translateY(-1px);
        }

        /* Unified Bento Cards & Bootstrap Overrides */
        .bento-card,
        .card {
            background: var(--card-bg);
            color: var(--text-main);
            border: 1px solid var(--border-soft);
            border-radius: 24px;
            box-shadow: var(--shadow-card);
        }

        .card-header,
        .card-footer {
            background: transparent !important;
            border-color: var(--border-soft) !important;
        }

        .bento-dashed {
            background: var(--card-soft);
            border: 1.8px dashed rgba(107, 108, 246, 0.34);
            border-radius: 24px;
            transition: all 0.2s ease;
        }

        .bento-dashed:hover {
            border-color: var(--accent);
            background: var(--accent-soft);
            transform: translateY(-2px);
        }

        .plus-square {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: var(--accent);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            box-shadow: 0 6px 14px rgba(107, 108, 246, 0.35);
        }

        .text-muted {
            color: var(--text-muted) !important;
        }

        .form-control,
        .form-select {
            background-color: var(--input-bg);
            color: var(--text-main);
            border: 1px solid var(--border-soft);
            border-radius: 13px;
            padding: 0.6rem 0.9rem;
            font-size: 0.88rem;
        }

        .form-control:focus,
        .form-select:focus {
            background-color: var(--card-bg);
            color: var(--text-main);
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(107, 108, 246, 0.15);
        }

        .form-control::placeholder {
            color: var(--text-muted);
        }

        .table {
            color: var(--text-main);
            --bs-table-bg: transparent;
            --bs-table-color: var(--text-main);
            --bs-table-hover-bg: var(--table-hover);
            --bs-table-border-color: var(--border-soft);
        }

        .table thead th {
            background: var(--card-soft);
            color: var(--text-muted);
            font-weight: 700;
            font-size: 0.74rem;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            border-bottom: 1px solid var(--border-soft);
            padding-top: 12px;
            padding-bottom: 12px;
        }

        .table tbody td {
            padding-top: 14px;
            padding-bottom: 14px;
            vertical-align: middle;
        }

        .table-danger {
            --bs-table-bg: rgba(220, 53, 69, 0.08);
            --bs-table-hover-bg: rgba(220, 53, 69, 0.13);
        }

        .dropdown-menu {
            background: var(--card-bg);
            border: 1px solid var(--border-soft);
            border-radius: 18px;
            box-shadow: var(--shadow-float);
            padding: 8px;
        }

        .dropdown-item {
            color: var(--text-main);
            border-radius: 10px;
            font-size: 0.84rem;
            padding: 8px 12px;
        }

        .dropdown-item:hover {
            background: var(--card-soft);
            color: var(--accent);
        }

        /* Soft Pastel Badges */
        .pill-soft {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 12px;
            border-radius: 10px;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.1px;
            white-space: nowrap;
        }

        .pill-critical { background: #fde6ea; color: #c8334e; }
        .pill-high { background: #fff0e3; color: #d46b16; }
        .pill-medium { background: #eef0ff; color: #5b5ce6; }
        .pill-low { background: #e5f7f1; color: #1f8a6b; }

        .pill-open { background: #eceef6; color: #4c5270; }
        .pill-triaged { background: #fff4df; color: #b57312; }
        .pill-in_progress { background: #eef0ff; color: #5b5ce6; }
        .pill-resolved { background: #56c2a2; color: #ffffff; }
        .pill-locked { background: #1a1935; color: #ffffff; }

        [data-theme="dark"] .pill-open { background: rgba(157, 162, 196, 0.2); color: #cfd3ee; }
        [data-theme="dark"] .pill-triaged { background: rgba(245, 176, 65, 0.22); color: #ffd485; }
        [data-theme="dark"] .pill-in_progress { background: rgba(118, 119, 255, 0.24); color: #b9baff; }
        [data-theme="dark"] .pill-locked { background: #363a63; color: #f3f4fc; }
        [data-theme="dark"] .pill-critical { background: rgba(214, 69, 93, 0.24); color: #ff8ca0; }
        [data-theme="dark"] .pill-high { background: rgba(253, 126, 20, 0.24); color: #ffb374; }
        [data-theme="dark"] .pill-medium { background: rgba(107, 108, 246, 0.24); color: #b4b5ff; }
        [data-theme="dark"] .pill-low { background: rgba(86, 194, 162, 0.24); color: #7be0c2; }
        [data-theme="dark"] .text-danger { color: #ff8a9d !important; }
        [data-theme="dark"] .alert-success { background: rgba(86, 194, 162, 0.16); color: #8ff0d1; border-color: rgba(86, 194, 162, 0.35); }
        [data-theme="dark"] .alert-danger { background: rgba(214, 69, 93, 0.18); color: #ffa3b2; border-color: rgba(214, 69, 93, 0.38); }
        [data-theme="dark"] .alert-warning { background: rgba(245, 176, 65, 0.18); color: #ffd992; border-color: rgba(245, 176, 65, 0.38); }
        [data-theme="dark"] .btn-close { filter: invert(1) grayscale(100%) brightness(200%); }

        code {
            color: var(--accent);
            background: var(--accent-soft);
            padding: 2px 7px;
            border-radius: 7px;
            font-size: 0.82em;
            font-weight: 600;
        }

        .bg-orange { background-color: #fd7e14 !important; }

        .btn-primary {
            background-color: var(--accent);
            border-color: var(--accent);
            border-radius: 12px;
            font-weight: 600;
        }
        .btn-primary:hover {
            background-color: var(--accent-hover);
            border-color: var(--accent-hover);
        }
        .btn-outline-primary {
            color: var(--accent);
            border-color: rgba(107, 108, 246, 0.35);
            border-radius: 12px;
            font-weight: 600;
        }
        .btn-outline-primary:hover {
            background-color: var(--accent);
            border-color: var(--accent);
            color: #ffffff;
        }
        .btn-outline-secondary,
        .btn-outline-danger,
        .btn-light,
        .btn-success,
        .btn-dark,
        .btn-info {
            border-radius: 12px;
            font-weight: 600;
        }

        /* Workflow Stepper */
        .workflow-step {
            position: relative;
            text-align: center;
            flex: 1;
        }
        .workflow-step .step-dot {
            width: 34px;
            height: 34px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.85rem;
            font-weight: 800;
            background: var(--card-soft);
            color: var(--text-muted);
            margin-bottom: 6px;
        }
        .workflow-step.active .step-dot {
            background: var(--accent);
            color: #fff;
            box-shadow: 0 6px 16px rgba(107, 108, 246, 0.38);
        }
        .workflow-step.completed .step-dot {
            background: #56c2a2;
            color: #fff;
        }
        .workflow-step.locked .step-dot {
            background: #1a1935;
            color: #fff;
        }

        .timeline-item {
            border-left: 2px solid var(--border-soft);
            padding-left: 1rem;
            padding-bottom: 1rem;
            position: relative;
        }
        .timeline-item::before {
            content: '';
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: var(--accent);
            position: absolute;
            left: -6px;
            top: 4px;
        }
        .timeline-item:last-child {
            padding-bottom: 0;
        }

        .alert {
            border-radius: 16px;
            border: 1px solid var(--border-soft);
        }

        .shell-footer {
            margin-top: auto;
            padding-top: 28px;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            font-size: 0.78rem;
            color: var(--text-muted);
        }

        /* Responsive Mobile & Tablet */
        @media (max-width: 1199.98px) {
            .topbar-search {
                display: none;
            }
        }

        @media (max-width: 991.98px) {
            .fixed-topbar {
                padding: 0 16px;
            }
            .topbar-tabs {
                display: none;
            }
            .side-rail-fixed {
                top: auto;
                bottom: 12px;
                left: 14px;
                right: 14px;
                width: auto;
                transform: none;
                flex-direction: row;
                justify-content: space-around;
                border-radius: 22px;
                padding: 8px 12px;
                gap: 4px;
            }
            .page-workspace,
            .page-workspace.has-rail {
                padding-left: 16px;
                padding-right: 16px;
                padding-bottom: 92px;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
{{-- Fixed Full-Width Top Navbar --}}
<header class="fixed-topbar">
    @auth
        <div class="topbar-left">
            <a href="{{ route('dashboard') }}" class="brand-mark">
                <span class="brand-icon"><i class="bi bi-headset"></i></span>
                <span class="d-none d-sm-inline">Helpdesk</span>
            </a>

            <nav class="topbar-tabs" aria-label="Menu Atas">
                <a href="{{ route('dashboard') }}" class="topbar-tab {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid"></i> Dashboard
                </a>
                <a href="{{ route('tickets.index') }}" class="topbar-tab {{ request()->routeIs('tickets.index', 'tickets.show', 'tickets.edit') ? 'active' : '' }}">
                    <i class="bi bi-diagram-3"></i> Alur Tiket
                </a>
                @if(auth()->user()->isKoordinator())
                    <a href="{{ route('categories.index') }}" class="topbar-tab {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                        <i class="bi bi-sliders"></i> Kategori SLA
                    </a>
                @elseif(auth()->user()->isPelapor())
                    <a href="{{ route('tickets.create') }}" class="topbar-tab {{ request()->routeIs('tickets.create') ? 'active' : '' }}">
                        <i class="bi bi-plus-circle"></i> Lapor Baru
                    </a>
                @endif
            </nav>
        </div>

        <form action="{{ route('tickets.index') }}" method="GET" class="topbar-search">
            <i class="bi bi-search"></i>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari kode atau judul tiket...">
        </form>

        <div class="topbar-actions">
            <div class="theme-switch" role="group" aria-label="Pilih tema warna">
                <button type="button" class="theme-btn" data-set-theme="light">
                    <i class="bi bi-sun-fill"></i> <span class="d-none d-md-inline">Light</span>
                </button>
                <button type="button" class="theme-btn" data-set-theme="dark">
                    <i class="bi bi-moon-stars"></i> <span class="d-none d-md-inline">Dark</span>
                </button>
            </div>

            <a href="{{ route('tickets.index', ['escalated' => 1]) }}" class="icon-circle-btn" title="Notifikasi Eskalasi SLA">
                <i class="bi bi-bell"></i>
            </a>

            <div class="dropdown">
                <button class="btn-soft-chip dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <span class="rounded-circle d-inline-flex align-items-center justify-content-center fw-bold text-white" style="width:22px;height:22px;background:#6b6cf6;font-size:0.7rem;">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </span>
                    <span class="d-none d-sm-inline">{{ auth()->user()->roleLabel() }}</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li class="px-3 py-2 small">
                        <div class="fw-bold">{{ auth()->user()->name }}</div>
                        <div class="text-muted">{{ auth()->user()->email }}</div>
                    </li>
                    <li><hr class="dropdown-divider my-1"></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger fw-semibold">
                                <i class="bi bi-box-arrow-right me-2"></i>Keluar Sistem
                            </button>
                        </form>
                    </li>
                </ul>
            </div>

            @if(auth()->user()->isPelapor())
                <a href="{{ route('tickets.create') }}" class="btn-ink">
                    <i class="bi bi-plus-lg"></i> <span class="d-none d-sm-inline">Buat Tiket</span>
                </a>
            @elseif(auth()->user()->isKoordinator())
                <form action="{{ route('sla.escalate') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn-ink">
                        <i class="bi bi-alarm"></i> <span class="d-none d-sm-inline">Cek SLA</span>
                    </button>
                </form>
            @else
                <a href="{{ route('tickets.index', ['status' => 'triaged']) }}" class="btn-ink">
                    <i class="bi bi-list-check"></i> <span class="d-none d-sm-inline">Antrean Tugas</span>
                </a>
            @endif
        </div>
    @else
        <a href="{{ route('login') }}" class="brand-mark">
            <span class="brand-icon"><i class="bi bi-headset"></i></span>
            <span>Helpdesk Tiket Layanan</span>
        </a>
        <div class="topbar-actions">
            <div class="theme-switch" role="group" aria-label="Pilih tema warna">
                <button type="button" class="theme-btn" data-set-theme="light"><i class="bi bi-sun-fill"></i> Light</button>
                <button type="button" class="theme-btn" data-set-theme="dark"><i class="bi bi-moon-stars"></i> Dark</button>
            </div>
            <a href="{{ route('login') }}" class="btn-soft-chip">Masuk</a>
            <a href="{{ route('register') }}" class="btn-ink">Daftar Pelapor</a>
        </div>
    @endauth
</header>

@auth
    {{-- Fixed Curved Left Purple Icon Rail --}}
    <aside class="side-rail-fixed" aria-label="Navigasi Cepat">
        <a href="{{ route('dashboard') }}" class="rail-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" title="Dashboard">
            <i class="bi bi-grid-fill"></i>
        </a>
        <a href="{{ route('tickets.index') }}" class="rail-link {{ request()->routeIs('tickets.index', 'tickets.show', 'tickets.edit') && request('escalated') !== '1' ? 'active' : '' }}" title="Daftar Tiket">
            <i class="bi bi-ticket-detailed-fill"></i>
        </a>
        <a href="{{ route('tickets.index', ['escalated' => 1]) }}" class="rail-link {{ request()->routeIs('tickets.index') && request('escalated') === '1' ? 'active' : '' }}" title="Pantauan Eskalasi SLA">
            <i class="bi bi-pie-chart-fill"></i>
            <span class="rail-badge">SLA</span>
        </a>
        @if(auth()->user()->isPelapor())
            <a href="{{ route('tickets.create') }}" class="rail-link {{ request()->routeIs('tickets.create') ? 'active' : '' }}" title="Buat Tiket Baru">
                <i class="bi bi-plus-square-fill"></i>
            </a>
        @endif
        @if(auth()->user()->isKoordinator())
            <a href="{{ route('categories.index') }}" class="rail-link {{ request()->routeIs('categories.*') ? 'active' : '' }}" title="Kategori Layanan">
                <i class="bi bi-tags-fill"></i>
            </a>
        @endif
        <a href="{{ route('tickets.index', ['status' => 'open']) }}" class="rail-link" title="Tiket Menunggu Triase">
            <i class="bi bi-bell-fill"></i>
        </a>
        <form action="{{ route('logout') }}" method="POST" class="m-0">
            @csrf
            <button type="submit" class="rail-link" title="Keluar">
                <i class="bi bi-box-arrow-left"></i>
            </button>
        </form>
    </aside>
@endauth

{{-- Full-Viewport Main Content (No Boxed Shell Container) --}}
<div class="page-workspace @auth has-rail @endauth">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show py-2 px-3 small" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show py-2 px-3 small" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show py-2 px-3 small" role="alert">
            <div class="fw-semibold mb-1"><i class="bi bi-exclamation-circle me-1"></i>Terdapat kesalahan pada input Anda:</div>
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <main class="flex-grow-1">
        @yield('content')
    </main>

    <footer class="shell-footer">
        <span><strong>Helpdesk Tiket Layanan</strong> • Project Akhir PBKK, Informatika Universitas Bengkulu</span>
        <span>Alur: Lapor → Triase Prioritas → Ditanggapi → Selesai → Terkunci</span>
    </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
(function () {
    const root = document.documentElement;
    const saved = localStorage.getItem('helpdesk_theme') || 'light';

    function applyTheme(theme) {
        root.setAttribute('data-theme', theme);
        localStorage.setItem('helpdesk_theme', theme);
        document.querySelectorAll('[data-set-theme]').forEach(function (btn) {
            btn.classList.toggle('active', btn.getAttribute('data-set-theme') === theme);
        });
    }

    applyTheme(saved);

    document.querySelectorAll('[data-set-theme]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            applyTheme(btn.getAttribute('data-set-theme'));
        });
    });
})();
</script>
@stack('scripts')
</body>
</html>
