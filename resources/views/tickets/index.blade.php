@extends('layouts.app')

@section('title', 'Daftar Tiket')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Daftar Tiket Layanan</h1>
        <p class="text-muted small mb-0">Diurutkan otomatis berdasarkan status eskalasi SLA, skor prioritas tertinggi, dan tenggat SLA terdekat.</p>
    </div>
    @if(auth()->user()->isPelapor())
        <a href="{{ route('tickets.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>Buat Tiket Baru
        </a>
    @endif
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('tickets.index') }}" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label for="q" class="form-label small text-muted mb-1">Cari Kode / Judul</label>
                <input type="text" id="q" name="q" value="{{ $filters['q'] ?? '' }}" class="form-control form-control-sm" placeholder="Contoh: HD-2026 atau Wi-Fi...">
            </div>
            <div class="col-md-2">
                <label for="status" class="form-label small text-muted mb-1">Status</label>
                <select id="status" name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    @foreach(\App\Models\Ticket::STATUS_LABELS as $key => $label)
                        <option value="{{ $key }}" @selected(($filters['status'] ?? '') === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label for="priority_level" class="form-label small text-muted mb-1">Prioritas</label>
                <select id="priority_level" name="priority_level" class="form-select form-select-sm">
                    <option value="">Semua Prioritas</option>
                    @foreach(\App\Models\Ticket::PRIORITY_LABELS as $key => $label)
                        <option value="{{ $key }}" @selected(($filters['priority_level'] ?? '') === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label for="escalated" class="form-label small text-muted mb-1">Eskalasi SLA</label>
                <select id="escalated" name="escalated" class="form-select form-select-sm">
                    <option value="">Semua</option>
                    <option value="1" @selected(($filters['escalated'] ?? '') === '1')>Hanya Tereskalasi</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Filter</button>
                <a href="{{ route('tickets.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small">
                <tr>
                    <th>Kode</th>
                    <th>Judul Laporan</th>
                    <th>Kategori</th>
                    <th>Prioritas (Skor)</th>
                    <th>Status</th>
                    <th>Batas SLA</th>
                    <th>Petugas</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tickets as $ticket)
                    <tr class="{{ $ticket->is_escalated && $ticket->isActive() ? 'table-danger' : '' }}">
                        <td class="fw-semibold text-nowrap">
                            {{ $ticket->ticket_code }}
                            @if($ticket->is_escalated)
                                <div><span class="badge bg-danger">ESKALASI</span></div>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('tickets.show', $ticket) }}" class="fw-semibold text-decoration-none text-dark">
                                {{ $ticket->title }}
                            </a>
                            <div class="small text-muted">Pelapor: {{ $ticket->reporter->name }}</div>
                        </td>
                        <td class="small">{{ $ticket->category->name }}</td>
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
                            @if($ticket->isActive() && $ticket->isSlaBreached())
                                <span class="text-danger fw-semibold">Terlambat</span>
                            @elseif($ticket->isActive())
                                <span class="text-muted">{{ $ticket->sla_deadline_at->diffForHumans() }}</span>
                            @else
                                <span class="text-success">SLA Selesai</span>
                            @endif
                        </td>
                        <td class="small">{{ $ticket->assignee?->name ?? '-' }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('tickets.show', $ticket) }}" class="btn btn-sm btn-outline-primary">Buka</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-5">Belum ada tiket yang cocok dengan filter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($tickets->hasPages())
        <div class="card-footer bg-white">
            {{ $tickets->links() }}
        </div>
    @endif
</div>
@endsection
