@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Dashboard {{ $user->roleLabel() }}</h1>
        <p class="text-muted small mb-0">Ringkasan status tiket, prioritas otomatis, dan pemantauan batas waktu SLA.</p>
    </div>

    <div class="d-flex gap-2">
        @if($user->isPelapor())
            <a href="{{ route('tickets.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>Buat Tiket Laporan
            </a>
        @endif

        @if($user->isKoordinator())
            <form action="{{ route('sla.escalate') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="btn btn-outline-danger">
                    <i class="bi bi-alarm me-1"></i>Cek Eskalasi SLA
                </button>
            </form>
            <a href="{{ route('categories.index') }}" class="btn btn-outline-primary">
                <i class="bi bi-tags me-1"></i>Kelola Kategori
            </a>
        @endif
    </div>
</div>

@if($newlyEscalated > 0)
    <div class="alert alert-warning d-flex align-items-center" role="alert">
        <i class="bi bi-exclamation-triangle-fill fs-5 me-2"></i>
        <div>
            <strong>Eskalasi Otomatis SLA:</strong> {{ $newlyEscalated }} tiket aktif terdeteksi melewati batas waktu SLA dan telah ditandai eskalasi secara otomatis.
        </div>
    </div>
@endif

<div class="row g-3 mb-4">
    <div class="col-6 col-md-4 col-lg-2">
        <div class="card p-3 h-100">
            <div class="text-muted small">Total Tiket</div>
            <div class="fs-3 fw-bold">{{ $stats['total'] }}</div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-lg-2">
        <div class="card p-3 h-100 border-start border-4 border-secondary">
            <div class="text-muted small">Lapor</div>
            <div class="fs-3 fw-bold text-secondary">{{ $stats['open'] }}</div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-lg-2">
        <div class="card p-3 h-100 border-start border-4 border-info">
            <div class="text-muted small">Triase</div>
            <div class="fs-3 fw-bold text-info">{{ $stats['triaged'] }}</div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-lg-2">
        <div class="card p-3 h-100 border-start border-4 border-primary">
            <div class="text-muted small">Ditanggapi</div>
            <div class="fs-3 fw-bold text-primary">{{ $stats['in_progress'] }}</div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-lg-2">
        <div class="card p-3 h-100 border-start border-4 border-success">
            <div class="text-muted small">Selesai / Terkunci</div>
            <div class="fs-3 fw-bold text-success">{{ $stats['resolved'] + $stats['locked'] }}</div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-lg-2">
        <div class="card p-3 h-100 border-start border-4 border-danger">
            <div class="text-muted small">Eskalasi SLA</div>
            <div class="fs-3 fw-bold text-danger">{{ $stats['escalated'] }}</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h2 class="h6 fw-bold mb-0">
            <i class="bi bi-fire text-danger me-1"></i>Antrean Tiket Aktif Berdasarkan Prioritas & SLA
        </h2>
        <a href="{{ route('tickets.index') }}" class="btn btn-sm btn-link text-decoration-none">Lihat Semua →</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small">
                <tr>
                    <th>Kode</th>
                    <th>Judul & Kategori</th>
                    <th>Prioritas (Skor)</th>
                    <th>Status</th>
                    <th>Batas SLA</th>
                    <th>Petugas</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($priorityTickets as $ticket)
                    <tr class="{{ $ticket->is_escalated ? 'table-danger' : '' }}">
                        <td class="fw-semibold text-nowrap">
                            {{ $ticket->ticket_code }}
                            @if($ticket->is_escalated)
                                <div><span class="badge bg-danger"><i class="bi bi-exclamation-octagon me-1"></i>ESKALASI</span></div>
                            @endif
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $ticket->title }}</div>
                            <div class="small text-muted">{{ $ticket->category->name }} • Pelapor: {{ $ticket->reporter->name }}</div>
                        </td>
                        <td class="text-nowrap">
                            <span class="badge {{ $ticket->priorityBadgeClass() }}">
                                {{ $ticket->priorityLabel() }} ({{ $ticket->priority_score }})
                            </span>
                        </td>
                        <td>
                            <span class="badge {{ $ticket->statusBadgeClass() }}">{{ $ticket->statusLabel() }}</span>
                        </td>
                        <td class="small text-nowrap">
                            <div>{{ $ticket->sla_deadline_at->format('d/m/Y H:i') }}</div>
                            @if($ticket->isSlaBreached())
                                <span class="text-danger fw-semibold">Melewati SLA</span>
                            @else
                                <span class="text-muted">{{ $ticket->sla_deadline_at->diffForHumans() }}</span>
                            @endif
                        </td>
                        <td class="small">{{ $ticket->assignee?->name ?? 'Belum ditugaskan' }}</td>
                        <td class="text-end">
                            <a href="{{ route('tickets.show', $ticket) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Tidak ada tiket aktif saat ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
