@extends('layouts.app')

@section('title', 'Daftar Tiket')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1" style="letter-spacing: -0.4px;">Daftar Tiket Layanan</h1>
        <p class="text-muted small mb-0">Diurutkan otomatis berdasarkan status eskalasi SLA, skor prioritas tertinggi, dan tenggat SLA terdekat.</p>
    </div>
    @if(auth()->user()->isPelapor())
        <a href="{{ route('tickets.create') }}" class="btn-accent">
            <i class="bi bi-plus-lg"></i> Buat Tiket Baru
        </a>
    @endif
</div>

<div class="bento-card p-3 p-md-4 mb-4">
    <form method="GET" action="{{ route('tickets.index') }}" class="row g-2 align-items-end">
        <div class="col-md-4">
            <label for="q" class="form-label small text-muted fw-semibold mb-1">Cari Kode / Judul</label>
            <input type="text" id="q" name="q" value="{{ $filters['q'] ?? '' }}" class="form-control form-control-sm" placeholder="Contoh: HD-2026 atau Wi-Fi...">
        </div>
        <div class="col-md-2">
            <label for="status" class="form-label small text-muted fw-semibold mb-1">Status</label>
            <select id="status" name="status" class="form-select form-select-sm">
                <option value="">Semua Status</option>
                @foreach(\App\Models\Ticket::STATUS_LABELS as $key => $label)
                    <option value="{{ $key }}" @selected(($filters['status'] ?? '') === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label for="priority_level" class="form-label small text-muted fw-semibold mb-1">Prioritas</label>
            <select id="priority_level" name="priority_level" class="form-select form-select-sm">
                <option value="">Semua Prioritas</option>
                @foreach(\App\Models\Ticket::PRIORITY_LABELS as $key => $label)
                    <option value="{{ $key }}" @selected(($filters['priority_level'] ?? '') === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label for="escalated" class="form-label small text-muted fw-semibold mb-1">Eskalasi SLA</label>
            <select id="escalated" name="escalated" class="form-select form-select-sm">
                <option value="">Semua</option>
                <option value="1" @selected(($filters['escalated'] ?? '') === '1')>Hanya Tereskalasi</option>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn-accent flex-grow-1 justify-content-center py-2">Filter</button>
            <a href="{{ route('tickets.index') }}" class="btn-soft-chip py-2">Reset</a>
        </div>
    </form>
</div>

<div class="bento-card overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-4">Kode</th>
                    <th>Judul Laporan</th>
                    <th>Kategori</th>
                    <th>Prioritas (Skor)</th>
                    <th>Status</th>
                    <th>Batas SLA</th>
                    <th>Petugas</th>
                    <th class="text-end pe-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tickets as $ticket)
                    <tr class="{{ $ticket->is_escalated && $ticket->isActive() ? 'table-danger' : '' }}">
                        <td class="ps-4 fw-bold text-nowrap">
                            <div>{{ $ticket->ticket_code }}</div>
                            @if($ticket->is_escalated)
                                <span class="pill-soft pill-critical py-0 px-2 mt-1" style="font-size:0.66rem;">ESKALASI</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('tickets.show', $ticket) }}" class="fw-bold text-decoration-none" style="color: var(--text-main);">
                                {{ $ticket->title }}
                            </a>
                            <div class="small text-muted">Pelapor: {{ $ticket->reporter->name }}</div>
                        </td>
                        <td class="small">{{ $ticket->category->name }}</td>
                        <td class="text-nowrap">
                            <span class="pill-soft pill-{{ $ticket->priority_level }}">
                                {{ $ticket->priorityLabel() }} ({{ $ticket->priority_score }})
                            </span>
                        </td>
                        <td>
                            <span class="pill-soft pill-{{ $ticket->status }}">{{ $ticket->statusLabel() }}</span>
                        </td>
                        <td class="small text-nowrap">
                            <div class="fw-semibold">{{ $ticket->sla_deadline_at->format('d/m/Y H:i') }}</div>
                            @if($ticket->isActive() && $ticket->isSlaBreached())
                                <span class="text-danger fw-bold">Terlambat</span>
                            @elseif($ticket->isActive())
                                <span class="text-muted">{{ $ticket->sla_deadline_at->diffForHumans() }}</span>
                            @else
                                <span class="text-success fw-semibold">SLA Selesai</span>
                            @endif
                        </td>
                        <td class="small">{{ $ticket->assignee?->name ?? '-' }}</td>
                        <td class="text-end pe-4 text-nowrap">
                            <a href="{{ route('tickets.show', $ticket) }}" class="btn-soft-chip py-1 px-3">Buka</a>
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
        <div class="card-footer px-4 py-3">
            {{ $tickets->links() }}
        </div>
    @endif
</div>
@endsection
