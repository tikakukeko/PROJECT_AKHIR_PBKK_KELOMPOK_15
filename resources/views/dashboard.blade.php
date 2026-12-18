@extends('layouts.app')

@section('title', 'Dashboard')

@push('styles')
<style>
    .hero-greeting {
        font-size: clamp(1.7rem, 2.35vw, 2.2rem);
        font-weight: 800;
        line-height: 1.18;
        letter-spacing: -0.6px;
        color: var(--text-main);
    }
    .hero-orb {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.85rem;
        vertical-align: middle;
    }
    .feature-bento-card {
        background: var(--card-bg);
        border: 1px solid var(--border-soft);
        border-radius: 22px;
        padding: 18px 16px;
        box-shadow: var(--shadow-card);
        text-align: center;
        height: 100%;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        text-decoration: none;
        color: var(--text-main);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }
    .feature-bento-card:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow-float);
        color: var(--text-main);
    }
    .notif-floating {
        background: var(--card-bg);
        border: 1px solid var(--border-soft);
        border-radius: 18px;
        padding: 15px 16px;
        box-shadow: var(--shadow-float);
        position: relative;
        z-index: 2;
    }
    @media (min-width: 1200px) {
        .notif-floating {
            margin-left: -14px;
            margin-right: 10px;
        }
    }
    .notif-secondary {
        background: var(--card-soft);
        border: 1px solid var(--border-soft);
        border-radius: 18px;
        padding: 14px 16px;
    }
    .week-strip {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        text-align: center;
        gap: 4px;
    }
    .week-day-num {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.82rem;
        font-weight: 700;
        margin-top: 4px;
    }
    .week-day-num.today {
        background: var(--accent);
        color: #ffffff;
        box-shadow: 0 6px 14px rgba(107, 108, 246, 0.36);
    }
    .dotted-divider {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 0.72rem;
        font-weight: 700;
        color: var(--text-muted);
        margin: 14px 0 10px;
    }
    .dotted-divider::after {
        content: '';
        flex: 1;
        border-bottom: 1.5px dashed var(--border-soft);
    }
    .task-pill-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        background: var(--card-bg);
        border: 1px solid var(--border-soft);
        border-radius: 18px;
        padding: 13px 16px;
        margin-bottom: 10px;
        text-decoration: none;
        color: var(--text-main);
        box-shadow: 0 6px 18px rgba(26, 30, 74, 0.035);
        transition: transform 0.18s ease, border-color 0.18s ease;
    }
    .task-pill-row:hover {
        transform: translateY(-2px);
        border-color: var(--accent);
        color: var(--text-main);
    }
    .task-pill-row.escalated-row {
        border-left: 4px solid #d6455d;
    }
    .mini-progress {
        height: 5px;
        width: 64px;
        border-radius: 999px;
        background: var(--card-soft);
        overflow: hidden;
    }
    .mini-progress-bar {
        height: 100%;
        border-radius: 999px;
        background: var(--accent);
    }
    .purple-promo-card {
        background: linear-gradient(155deg, #6b6cf6 0%, #7d75fa 58%, #6360eb 100%);
        border-radius: 26px;
        padding: 24px 20px;
        color: #ffffff;
        box-shadow: 0 18px 36px rgba(107, 108, 246, 0.34);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: space-between;
        text-align: center;
        height: 100%;
    }
    .donut-ring {
        width: 48px;
        height: 48px;
        flex-shrink: 0;
        position: relative;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .donut-ring svg {
        transform: rotate(-90deg);
    }
    .donut-value {
        position: absolute;
        font-size: 0.72rem;
        font-weight: 800;
        color: var(--text-main);
    }
    .sla-label-accent {
        color: #c43d58;
    }
    [data-theme="dark"] .sla-label-accent {
        color: #ff8a9d;
    }
    .avatar-stack {
        display: inline-flex;
        align-items: center;
    }
    .avatar-dot {
        width: 26px;
        height: 26px;
        border-radius: 50%;
        font-size: 0.68rem;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        border: 2px solid var(--card-bg);
        margin-left: -7px;
    }
    .avatar-dot:first-child { margin-left: 0; }
</style>
@endpush

@section('content')
@php
    $firstName = explode(' ', trim($user->name))[0];
    $doneCount = $stats['resolved'] + $stats['locked'];
    $doneCirc = 2 * pi() * 19;
    $doneOffset = $doneCirc * (1 - ($stats['completion_rate'] / 100));
    $slaOffset = $doneCirc * (1 - ($stats['sla_compliance_rate'] / 100));

    $stageProgress = [
        \App\Models\Ticket::STATUS_OPEN => 20,
        \App\Models\Ticket::STATUS_TRIAGED => 40,
        \App\Models\Ticket::STATUS_IN_PROGRESS => 65,
        \App\Models\Ticket::STATUS_RESOLVED => 85,
        \App\Models\Ticket::STATUS_LOCKED => 100,
    ];
@endphp

@if($newlyEscalated > 0)
    <div class="alert alert-warning d-flex align-items-center py-2 px-3 small mb-3" role="alert">
        <i class="bi bi-exclamation-triangle-fill fs-6 me-2"></i>
        <div>
            <strong>Eskalasi Otomatis SLA:</strong> {{ $newlyEscalated }} tiket aktif terdeteksi melewati batas waktu SLA dan langsung ditandai eskalasi.
        </div>
    </div>
@endif

{{-- ROW 1: Greeting Hero + 4 Illustrated Bento Tiles --}}
<div class="row g-3 align-items-stretch mb-4">
    <div class="col-xl-4 col-lg-5 d-flex flex-column justify-content-center pe-lg-3">
        <h1 class="hero-greeting mb-2">
            Halo, {{ $firstName }}!
            <span class="hero-orb ms-1" style="background: var(--accent-soft); color: var(--accent);">
                <i class="bi bi-stars"></i>
            </span>
            <br>
            Bagaimana rencana<br>layanan hari ini?
        </h1>
        <p class="text-muted small mb-0" style="max-width: 340px;">
            Kelola tiket {{ strtolower($user->roleLabel()) }} lebih cepat dengan perhitungan prioritas otomatis <strong>Dampak × Urgensi</strong> dan pemantauan batas waktu <strong>SLA</strong>.
        </p>
    </div>

    <div class="col-xl-8 col-lg-7">
        <div class="row row-cols-2 row-cols-md-4 g-3 h-100">
            {{-- Tile 1: Dashed Add Quick Action --}}
            <div class="col">
                @if($user->isPelapor())
                    <a href="{{ route('tickets.create') }}" class="bento-dashed h-100 d-flex flex-column align-items-center justify-content-center text-decoration-none p-3 text-center">
                        <span class="plus-square mb-2"><i class="bi bi-plus-lg"></i></span>
                        <span class="small fw-bold" style="color: var(--text-main);">Buat Tiket</span>
                        <span class="text-muted" style="font-size: 0.72rem;">Ajukan laporan baru</span>
                    </a>
                @elseif($user->isKoordinator())
                    <a href="{{ route('categories.create') }}" class="bento-dashed h-100 d-flex flex-column align-items-center justify-content-center text-decoration-none p-3 text-center">
                        <span class="plus-square mb-2"><i class="bi bi-plus-lg"></i></span>
                        <span class="small fw-bold" style="color: var(--text-main);">Kategori Baru</span>
                        <span class="text-muted" style="font-size: 0.72rem;">Tambah layanan SLA</span>
                    </a>
                @else
                    <a href="{{ route('tickets.index', ['status' => 'triaged']) }}" class="bento-dashed h-100 d-flex flex-column align-items-center justify-content-center text-decoration-none p-3 text-center">
                        <span class="plus-square mb-2"><i class="bi bi-play-fill"></i></span>
                        <span class="small fw-bold" style="color: var(--text-main);">Mulai Tugas</span>
                        <span class="text-muted" style="font-size: 0.72rem;">{{ $stats['triaged'] }} siap ditangani</span>
                    </a>
                @endif
            </div>

            {{-- Tile 2: Triase & Lapor (Line-art SVG) --}}
            <div class="col">
                <a href="{{ route('tickets.index', ['status' => 'open']) }}" class="feature-bento-card">
                    <svg width="64" height="58" viewBox="0 0 64 58" fill="none" class="mb-2">
                        <rect x="10" y="12" width="44" height="38" rx="8" fill="#EEF0FF" stroke="#1A1935" stroke-width="2"/>
                        <path d="M10 22H54" stroke="#1A1935" stroke-width="2"/>
                        <path d="M21 8V15M32 8V15M43 8V15" stroke="#1A1935" stroke-width="2" stroke-linecap="round"/>
                        <rect x="18" y="28" width="12" height="10" rx="3" fill="#6B6CF6"/>
                        <path d="M35 31H46M35 37H43" stroke="#1A1935" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                    <div class="fw-bold small mb-1">Lapor & Triase</div>
                    <div class="text-muted" style="font-size: 0.74rem;">
                        <strong>{{ $stats['open'] + $stats['triaged'] }}</strong> tiket menunggu
                    </div>
                </a>
            </div>

            {{-- Tile 3: Ditanggapi --}}
            <div class="col">
                <a href="{{ route('tickets.index', ['status' => 'in_progress']) }}" class="feature-bento-card">
                    <svg width="64" height="58" viewBox="0 0 64 58" fill="none" class="mb-2">
                        <rect x="11" y="16" width="24" height="28" rx="6" transform="rotate(-8 11 16)" fill="#FFFFFF" stroke="#1A1935" stroke-width="2"/>
                        <rect x="28" y="13" width="24" height="28" rx="6" transform="rotate(7 28 13)" fill="#EEF0FF" stroke="#1A1935" stroke-width="2"/>
                        <path d="M34 24H45M34 30H42" stroke="#6B6CF6" stroke-width="2.2" stroke-linecap="round"/>
                        <circle cx="23" cy="28" r="3" fill="#6B6CF6"/>
                    </svg>
                    <div class="fw-bold small mb-1">Sedang Proses</div>
                    <div class="text-muted" style="font-size: 0.74rem;">
                        <strong>{{ $stats['in_progress'] }}</strong> tiket ditanggapi
                    </div>
                </a>
            </div>

            {{-- Tile 4: Selesai & Terkunci --}}
            <div class="col">
                <a href="{{ route('tickets.index', ['status' => 'locked']) }}" class="feature-bento-card">
                    <svg width="64" height="58" viewBox="0 0 64 58" fill="none" class="mb-2">
                        <rect x="11" y="14" width="42" height="32" rx="8" fill="#FFFFFF" stroke="#1A1935" stroke-width="2"/>
                        <rect x="16" y="19" width="16" height="10" rx="3" fill="#6B6CF6"/>
                        <circle cx="44" cy="24" r="4" fill="#56C2A2"/>
                        <path d="M17 36H46" stroke="#1A1935" stroke-width="2" stroke-linecap="round"/>
                        <path d="M22 46H42" stroke="#1A1935" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                    <div class="fw-bold small mb-1">Selesai & Arsip</div>
                    <div class="text-muted" style="font-size: 0.74rem;">
                        <strong>{{ $doneCount }}</strong> tiket tuntas
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>

{{-- ROW 2: 3-Column Bento Grid (Notifications | Featured Assignment | Calendar & SLA Schedule) --}}
<div class="row g-4 mb-4">
    {{-- Col 1: Notifikasi & Riwayat Terbaru --}}
    <div class="col-lg-4">
        <div class="bento-card p-4 h-100 d-flex flex-column justify-content-between">
            <div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h6 fw-bold mb-0">Notifikasi & Log</h2>
                    <a href="{{ route('tickets.index') }}" class="small text-muted text-decoration-none">
                        <i class="bi bi-funnel me-1"></i>Semua
                    </a>
                </div>

                @php
                    $firstLog = $recentLogs->first();
                    $secondLog = $recentLogs->skip(1)->first();
                @endphp

                {{-- Floating Primary Notification Card --}}
                @if($firstLog && $firstLog->ticket)
                    <div class="notif-floating mb-3">
                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <div>
                                <div class="fw-bold small d-flex align-items-center gap-1">
                                    <span>{{ ucfirst(str_replace('_', ' ', $firstLog->action)) }} • {{ $firstLog->ticket->ticket_code }}</span>
                                    <span class="rounded-circle d-inline-block" style="width:7px;height:7px;background:{{ $firstLog->action === 'escalated' ? '#d6455d' : '#56c2a2' }};"></span>
                                </div>
                                <div class="text-muted mt-1" style="font-size: 0.76rem;">
                                    {{ \Illuminate\Support\Str::limit($firstLog->note, 72) }}
                                </div>
                                <div class="d-flex align-items-center gap-3 mt-2 text-muted" style="font-size: 0.72rem;">
                                    <span><i class="bi bi-calendar3 me-1"></i>{{ $firstLog->created_at?->format('d M') }}</span>
                                    <span><i class="bi bi-clock me-1"></i>{{ $firstLog->created_at?->format('H:i') }}</span>
                                </div>
                            </div>
                            <a href="{{ route('tickets.show', $firstLog->ticket) }}" class="icon-circle-btn flex-shrink-0" style="width:32px;height:32px;" title="Buka Tiket">
                                <i class="bi bi-arrow-up-right small"></i>
                            </a>
                        </div>
                    </div>
                @else
                    <div class="notif-floating mb-3 text-muted small">
                        Belum ada aktivitas notifikasi terbaru.
                    </div>
                @endif

                {{-- Secondary Notification Card --}}
                @if($secondLog && $secondLog->ticket)
                    <a href="{{ route('tickets.show', $secondLog->ticket) }}" class="notif-secondary d-block text-decoration-none" style="color: var(--text-main);">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-bold small">{{ $secondLog->ticket->ticket_code }} | {{ $secondLog->actor?->name ?? 'Sistem SLA' }}</span>
                            <i class="bi bi-three-dots text-muted"></i>
                        </div>
                        <div class="text-muted mb-2" style="font-size: 0.75rem;">
                            <i class="bi bi-chat-dots me-1"></i>{{ $secondLog->ticket->title }}
                        </div>
                        <div class="rounded-3 px-2 py-1 text-muted" style="background: var(--card-bg); font-size: 0.73rem;">
                            {{ \Illuminate\Support\Str::limit($secondLog->note, 68) }}
                        </div>
                    </a>
                @endif
            </div>
        </div>
    </div>

    {{-- Col 2: Tiket Prioritas Utama (Mirrors "Assignments") --}}
    <div class="col-lg-4">
        <div class="bento-card p-4 h-100 d-flex flex-column justify-content-between">
            <div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h6 fw-bold mb-0">Prioritas Utama</h2>
                    <a href="{{ route('tickets.index') }}" class="small text-muted text-decoration-none">
                        <i class="bi bi-pencil-square me-1"></i>Kelola
                    </a>
                </div>

                @if($featuredTicket)
                    <div class="p-3 rounded-4 mb-3" style="background: var(--card-soft); border: 1px solid var(--border-soft);">
                        <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                            <span class="small text-muted fw-semibold text-truncate">{{ $featuredTicket->category->name }} • {{ $featuredTicket->ticket_code }}</span>
                            <a href="{{ route('tickets.show', $featuredTicket) }}" class="text-muted flex-shrink-0"><i class="bi bi-three-dots"></i></a>
                        </div>

                        <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                            <a href="{{ route('tickets.show', $featuredTicket) }}" class="fw-bold text-decoration-none" style="color: var(--text-main); line-height: 1.35;">
                                {{ \Illuminate\Support\Str::limit($featuredTicket->title, 58) }}
                            </a>
                            <span class="pill-soft pill-{{ $featuredTicket->priority_level }} flex-shrink-0">
                                {{ ucfirst($featuredTicket->priority_level) }} ({{ $featuredTicket->priority_score }})
                            </span>
                        </div>

                        <div class="d-flex justify-content-between align-items-center">
                            <span class="pill-soft pill-{{ $featuredTicket->status }}">
                                {{ $featuredTicket->statusLabel() }}
                            </span>
                            <div class="d-flex align-items-center gap-2 small text-muted">
                                <span>{{ $featuredTicket->assignee?->name ?? 'Belum ditugaskan' }}</span>
                                <span class="rounded-circle d-inline-flex align-items-center justify-content-center fw-bold text-white" style="width:24px;height:24px;background:#6b6cf6;font-size:0.68rem;">
                                    {{ strtoupper(substr($featuredTicket->assignee?->name ?? '?', 0, 1)) }}
                                </span>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="p-4 rounded-4 text-center text-muted small mb-3" style="background: var(--card-soft);">
                        Tidak ada tiket aktif saat ini.
                    </div>
                @endif
            </div>

            @if($user->isPelapor())
                <a href="{{ route('tickets.create') }}" class="bento-dashed d-flex align-items-center justify-content-center gap-2 py-3 text-decoration-none fw-semibold small" style="color: var(--text-main); border-radius: 16px;">
                    <span class="plus-square" style="width:24px;height:24px;font-size:0.85rem;border-radius:7px;"><i class="bi bi-plus"></i></span>
                    Buat tiket laporan baru
                </a>
            @else
                <a href="{{ route('tickets.index') }}" class="bento-dashed d-flex align-items-center justify-content-center gap-2 py-3 text-decoration-none fw-semibold small" style="color: var(--text-main); border-radius: 16px;">
                    <span class="plus-square" style="width:24px;height:24px;font-size:0.85rem;border-radius:7px;"><i class="bi bi-list-ul"></i></span>
                    Buka seluruh antrean tiket
                </a>
            @endif
        </div>
    </div>

    {{-- Col 3: Kalender & Tenggat SLA (Mirrors Calendar + Timeline) --}}
    <div class="col-lg-4">
        <div class="bento-card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h6 fw-bold mb-0 text-capitalize">{{ $currentMonthLabel }}</h2>
                <div class="d-flex gap-1 text-muted small">
                    <span class="icon-circle-btn" style="width:26px;height:26px;font-size:0.7rem;"><i class="bi bi-chevron-left"></i></span>
                    <span class="icon-circle-btn" style="width:26px;height:26px;font-size:0.7rem;"><i class="bi bi-chevron-right"></i></span>
                </div>
            </div>

            <div class="week-strip mb-2">
                @foreach($weekDays as $day)
                    <div>
                        <div class="text-muted" style="font-size: 0.72rem;">{{ $day['label'] }}</div>
                        <div class="week-day-num {{ $day['is_today'] ? 'today' : '' }}">{{ $day['number'] }}</div>
                    </div>
                @endforeach
            </div>

            @forelse($upcomingSlaTickets->take(2) as $slaTicket)
                <div class="dotted-divider">
                    <span>{{ $slaTicket->sla_deadline_at->format('d M • H:i') }} WIB</span>
                </div>
                <a href="{{ route('tickets.show', $slaTicket) }}" class="d-flex align-items-center justify-content-between gap-2 text-decoration-none p-2 rounded-3 overflow-hidden" style="color: var(--text-main); background: var(--card-soft); max-width: 100%;">
                    <div class="d-flex align-items-center gap-2 flex-grow-1 overflow-hidden" style="min-width: 0;">
                        <span class="icon-circle-btn flex-shrink-0" style="width:36px;height:36px;background: var(--card-bg);">
                            <i class="bi {{ $slaTicket->is_escalated ? 'bi-exclamation-octagon text-danger' : 'bi-clock-history text-primary' }}"></i>
                        </span>
                        <div class="overflow-hidden" style="min-width: 0;">
                            <div class="fw-bold small text-truncate">{{ $slaTicket->title }}</div>
                            <div class="text-muted text-truncate" style="font-size: 0.73rem;">
                                {{ $slaTicket->ticket_code }} • {{ $slaTicket->isSlaBreached() ? 'Melewati SLA' : $slaTicket->sla_deadline_at->diffForHumans() }}
                            </div>
                        </div>
                    </div>
                    <i class="bi bi-three-dots-vertical text-muted flex-shrink-0"></i>
                </a>
            @empty
                <div class="dotted-divider"><span>SLA TERKENDALI</span></div>
                <p class="small text-muted mb-0">Tidak ada tenggat SLA aktif yang mendesak.</p>
            @endforelse
        </div>
    </div>
</div>

{{-- ROW 3: Bottom Asymmetric Bento (Today Tasks Queue | Purple SLA Highlight Card | Donuts + Summary) --}}
<div class="row g-4 align-items-stretch">
    {{-- Left: Antrean Tiket Aktif (Mirrors "Today tasks") --}}
    <div class="col-xl-6 col-lg-7">
        <div class="bento-card p-4 h-100">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div class="d-flex align-items-center gap-3">
                    <h2 class="h6 fw-bold mb-0">Antrean Tiket Aktif</h2>
                    <div class="avatar-stack">
                        <span class="avatar-dot" style="background:#6b6cf6;">K</span>
                        <span class="avatar-dot" style="background:#56c2a2;">P1</span>
                        <span class="avatar-dot" style="background:#fd7e14;">P2</span>
                        <span class="avatar-dot" style="background:#1a1935;">+</span>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('tickets.index') }}" class="btn-soft-chip py-1 px-2" style="font-size: 0.75rem;">
                        <i class="bi bi-table"></i> Lihat Tabel
                    </a>
                    <a href="{{ route('tickets.index', ['escalated' => 1]) }}" class="btn-soft-chip py-1 px-2 text-danger" style="font-size: 0.75rem;">
                        <i class="bi bi-alarm"></i> Eskalasi ({{ $stats['escalated'] }})
                    </a>
                </div>
            </div>

            @forelse($priorityTickets->take(4) as $ticket)
                @php
                    $pct = $stageProgress[$ticket->status] ?? 20;
                @endphp
                <a href="{{ route('tickets.show', $ticket) }}" class="task-pill-row {{ $ticket->is_escalated ? 'escalated-row' : '' }}">
                    <div style="min-width: 0; flex: 1.5;">
                        <div class="fw-bold small text-truncate">
                            {{ $ticket->title }}
                        </div>
                        <div class="d-flex flex-wrap align-items-center gap-1 text-muted" style="font-size: 0.72rem;">
                            <span>{{ $ticket->ticket_code }} • {{ $ticket->created_at->format('d M, H:i') }}</span>
                            @if($ticket->is_escalated)
                                <span class="pill-soft pill-critical py-0 px-2" style="font-size: 0.62rem;">ESKALASI</span>
                            @endif
                        </div>
                    </div>

                    <div class="d-none d-sm-block text-nowrap" style="min-width: 92px;">
                        <div class="text-muted" style="font-size: 0.68rem;">Batas SLA</div>
                        <div class="fw-bold {{ $ticket->isSlaBreached() ? 'text-danger' : '' }}" style="font-size: 0.76rem;">
                            {{ $ticket->sla_deadline_at->format('d/m H:i') }}
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-2 text-nowrap">
                        <span class="fw-bold" style="font-size: 0.75rem;">{{ $pct }}%</span>
                        <div class="mini-progress">
                            <div class="mini-progress-bar" style="width: {{ $pct }}%; background: {{ $ticket->is_escalated ? '#d6455d' : 'var(--accent)' }};"></div>
                        </div>
                    </div>

                    <div class="d-none d-md-flex align-items-center gap-2 text-muted text-nowrap" style="font-size: 0.74rem;">
                        <span title="Tanggapan"><i class="bi bi-chat-left-text me-1"></i>{{ $ticket->responses_count }}</span>
                        <span class="pill-soft pill-{{ $ticket->priority_level }} py-1 px-2" style="font-size: 0.68rem;">
                            Skor {{ $ticket->priority_score }}
                        </span>
                    </div>
                </a>
            @empty
                <div class="text-center text-muted py-5 small">
                    Tidak ada tiket aktif pada antrean Anda saat ini.
                </div>
            @endforelse
        </div>
    </div>

    {{-- Center: Vibrant Purple Feature Card (Mirrors "Go premium!") --}}
    <div class="col-xl-3 col-lg-5">
        <div class="purple-promo-card">
            <div class="mt-1">
                <svg width="86" height="74" viewBox="0 0 86 74" fill="none">
                    <circle cx="43" cy="38" r="24" fill="#FFFFFF" fill-opacity="0.16"/>
                    <rect x="26" y="23" width="34" height="30" rx="9" fill="#FFFFFF" stroke="#1A1935" stroke-width="2.2"/>
                    <path d="M35 38L41 44L52 32" stroke="#6B6CF6" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M43 10V16M24 15L28 19M62 15L58 19" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round"/>
                </svg>
            </div>

            <div class="my-3">
                <h2 class="h5 fw-bold text-white mb-2">Pengawasan SLA</h2>
                <p class="small mb-0" style="color: rgba(255,255,255,0.88); line-height: 1.45;">
                    @if($stats['escalated'] > 0)
                        Terdapat <strong>{{ $stats['escalated'] }} tiket aktif</strong> melewati batas SLA dan telah dieskalasi otomatis.
                    @else
                        Seluruh tiket aktif saat ini masih berada dalam batas SLA yang ditetapkan.
                    @endif
                </p>
            </div>

            @if($user->isKoordinator())
                <form action="{{ route('sla.escalate') }}" method="POST" class="w-100">
                    @csrf
                    <button type="submit" class="btn w-100 fw-bold py-2" style="background: #1a1935; color: #ffffff; border-radius: 14px; font-size: 0.84rem;">
                        Jalankan Cek SLA
                    </button>
                </form>
            @else
                <a href="{{ route('tickets.index', ['escalated' => 1]) }}" class="btn w-100 fw-bold py-2" style="background: #1a1935; color: #ffffff; border-radius: 14px; font-size: 0.84rem;">
                    Lihat Eskalasi
                </a>
            @endif
        </div>
    </div>

    {{-- Right: 2 Circular Progress Rings + Quick Action Summary Card --}}
    <div class="col-xl-3 col-lg-12 d-flex flex-column gap-3">
        <div class="row g-3">
            {{-- Donut 1: Tingkat Penyelesaian --}}
            <div class="col-6">
                <div class="bento-card p-3 h-100 overflow-hidden">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <div class="donut-ring">
                            <svg width="48" height="48" viewBox="0 0 48 48">
                                <circle cx="24" cy="24" r="19" stroke="var(--card-soft)" stroke-width="4.5" fill="none"/>
                                <circle cx="24" cy="24" r="19" stroke="#56c2a2" stroke-width="4.5" fill="none" stroke-linecap="round"
                                    stroke-dasharray="{{ number_format($doneCirc, 2, '.', '') }}"
                                    stroke-dashoffset="{{ number_format($doneOffset, 2, '.', '') }}"/>
                            </svg>
                            <span class="donut-value">{{ $stats['completion_rate'] }}%</span>
                        </div>
                        <div class="overflow-hidden" style="min-width: 0;">
                            <div class="text-uppercase fw-bold text-truncate" style="font-size: 0.6rem; color: #38b893;">SELESAI</div>
                            <div class="fw-bold text-truncate" style="font-size: 0.78rem;">Tuntas</div>
                        </div>
                    </div>
                    <div class="text-muted" style="font-size: 0.7rem;">
                        {{ $doneCount }}/{{ $stats['total'] }} tiket tuntas
                    </div>
                </div>
            </div>

            {{-- Donut 2: Kepatuhan SLA --}}
            <div class="col-6">
                <div class="bento-card p-3 h-100 d-flex flex-column justify-content-between overflow-hidden">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <div class="donut-ring">
                            <svg width="48" height="48" viewBox="0 0 48 48">
                                <circle cx="24" cy="24" r="19" stroke="var(--card-soft)" stroke-width="4.5" fill="none"/>
                                <circle cx="24" cy="24" r="19" stroke="#c43d58" stroke-width="4.5" fill="none" stroke-linecap="round"
                                    stroke-dasharray="{{ number_format($doneCirc, 2, '.', '') }}"
                                    stroke-dashoffset="{{ number_format($slaOffset, 2, '.', '') }}"/>
                            </svg>
                            <span class="donut-value">{{ $stats['sla_compliance_rate'] }}%</span>
                        </div>
                        <div class="overflow-hidden" style="min-width: 0;">
                            <div class="text-uppercase fw-bold text-truncate sla-label-accent" style="font-size: 0.6rem;">SLA AMAN</div>
                            <div class="fw-bold text-truncate" style="font-size: 0.78rem;">Patuh</div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between gap-1">
                        <span class="text-muted text-truncate" style="font-size: 0.69rem;">{{ $stats['escalated'] }} lewat</span>
                        <a href="{{ route('tickets.index', ['escalated' => 1]) }}" class="btn btn-accent py-1 px-2 flex-shrink-0" style="font-size: 0.66rem; border-radius: 8px;">Cek</a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Bottom Summary Action Card (Mirrors "Board meeting") --}}
        <div class="bento-card p-3 flex-grow-1 d-flex flex-column justify-content-between">
            <div>
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <h3 class="h6 fw-bold mb-0">Ringkasan Antrean</h3>
                    <span class="small text-muted">{{ $stats['total'] }} Total</span>
                </div>
                <div class="small text-muted d-flex align-items-center gap-2 mb-3" style="font-size: 0.76rem;">
                    <span class="rounded-circle d-inline-block" style="width:7px;height:7px;background:var(--accent);"></span>
                    {{ $stats['open'] }} Lapor • {{ $stats['triaged'] }} Triase • {{ $stats['in_progress'] }} Proses
                </div>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('tickets.index') }}" class="btn-soft-chip flex-grow-1 justify-content-center py-2">
                    Semua Tiket
                </a>
                @if($user->isKoordinator())
                    <a href="{{ route('categories.index') }}" class="btn-accent flex-grow-1 justify-content-center py-2">
                        Kategori
                    </a>
                @elseif($user->isPelapor())
                    <a href="{{ route('tickets.create') }}" class="btn-accent flex-grow-1 justify-content-center py-2">
                        + Lapor
                    </a>
                @else
                    <a href="{{ route('tickets.index', ['status' => 'in_progress']) }}" class="btn-accent flex-grow-1 justify-content-center py-2">
                        Proses
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
