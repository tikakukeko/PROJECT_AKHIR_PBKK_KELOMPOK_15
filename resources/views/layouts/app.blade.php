<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Helpdesk Tiket Layanan') — PBKK UNIB</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        main {
            flex: 1;
        }
        .navbar-brand {
            font-weight: 700;
            letter-spacing: -0.2px;
        }
        .bg-orange {
            background-color: #fd7e14 !important;
        }
        .card {
            border: 0;
            box-shadow: 0 0.125rem 0.5rem rgba(15, 23, 42, 0.06);
        }
        .workflow-step {
            position: relative;
            text-align: center;
            flex: 1;
        }
        .workflow-step .step-dot {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.85rem;
            font-weight: 700;
            background: #e2e8f0;
            color: #475569;
            margin-bottom: 6px;
        }
        .workflow-step.active .step-dot {
            background: #0d6efd;
            color: #fff;
            box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.2);
        }
        .workflow-step.completed .step-dot {
            background: #198754;
            color: #fff;
        }
        .workflow-step.locked .step-dot {
            background: #212529;
            color: #fff;
        }
        .timeline-item {
            border-left: 2px solid #dee2e6;
            padding-left: 1rem;
            padding-bottom: 1rem;
            position: relative;
        }
        .timeline-item::before {
            content: '';
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: #0d6efd;
            position: absolute;
            left: -6px;
            top: 4px;
        }
        .timeline-item:last-child {
            padding-bottom: 0;
        }
    </style>
    @stack('styles')
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="{{ auth()->check() ? route('dashboard') : route('login') }}">
            <i class="bi bi-headset me-1"></i> Helpdesk Tiket Layanan
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            @auth
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active fw-semibold' : '' }}" href="{{ route('dashboard') }}">
                            <i class="bi bi-speedometer2 me-1"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('tickets.index', 'tickets.show', 'tickets.edit') ? 'active fw-semibold' : '' }}" href="{{ route('tickets.index') }}">
                            <i class="bi bi-ticket-detailed me-1"></i>Daftar Tiket
                        </a>
                    </li>
                    @if(auth()->user()->isPelapor())
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('tickets.create') ? 'active fw-semibold' : '' }}" href="{{ route('tickets.create') }}">
                                <i class="bi bi-plus-circle me-1"></i>Buat Tiket
                            </a>
                        </li>
                    @endif
                    @if(auth()->user()->isKoordinator())
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('categories.*') ? 'active fw-semibold' : '' }}" href="{{ route('categories.index') }}">
                                <i class="bi bi-tags me-1"></i>Kategori Layanan
                            </a>
                        </li>
                    @endif
                </ul>

                <div class="d-flex align-items-center gap-3 text-white">
                    <div class="text-end small lh-sm">
                        <div class="fw-semibold">{{ auth()->user()->name }}</div>
                        <span class="badge bg-light text-primary">{{ auth()->user()->roleLabel() }}</span>
                    </div>
                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm">
                            <i class="bi bi-box-arrow-right me-1"></i>Keluar
                        </button>
                    </form>
                </div>
            @else
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('login') ? 'active fw-semibold' : '' }}" href="{{ route('login') }}">Masuk</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('register') ? 'active fw-semibold' : '' }}" href="{{ route('register') }}">Daftar Pelapor</a>
                    </li>
                </ul>
            @endauth
        </div>
    </div>
</nav>

<main class="container py-4">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <div class="fw-semibold mb-1"><i class="bi bi-exclamation-circle me-1"></i>Terdapat kesalahan pada input Anda:</div>
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</main>

<footer class="bg-white border-top py-3 mt-auto">
    <div class="container d-flex flex-wrap justify-content-between align-items-center small text-muted">
        <span>Helpdesk Tiket Layanan — Project Akhir PBKK, Prodi Informatika, Universitas Bengkulu</span>
        <span>Alur: Lapor → Triase Prioritas → Ditanggapi → Selesai → Terkunci</span>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
