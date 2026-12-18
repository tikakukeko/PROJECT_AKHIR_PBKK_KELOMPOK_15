@extends('layouts.app')

@section('title', 'Detail Tiket ' . $ticket->ticket_code)

@section('content')
@php
    $steps = [
        \App\Models\Ticket::STATUS_OPEN => 'Lapor',
        \App\Models\Ticket::STATUS_TRIAGED => 'Triase Prioritas',
        \App\Models\Ticket::STATUS_IN_PROGRESS => 'Ditanggapi',
        \App\Models\Ticket::STATUS_RESOLVED => 'Selesai',
        \App\Models\Ticket::STATUS_LOCKED => 'Terkunci',
    ];
    $stepKeys = array_keys($steps);
    $currentStepIndex = array_search($ticket->status, $stepKeys, true);
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <div class="d-flex flex-wrap align-items-center gap-2">
            <h1 class="h4 fw-bold mb-0">{{ $ticket->ticket_code }}</h1>
            <span class="pill-soft pill-{{ $ticket->status }}">{{ $ticket->statusLabel() }}</span>
            <span class="pill-soft pill-{{ $ticket->priority_level }}">{{ $ticket->priorityLabel() }} (Skor {{ $ticket->priority_score }})</span>
            @if($ticket->is_escalated)
                <span class="pill-soft pill-critical"><i class="bi bi-exclamation-octagon"></i> TERESKALASI SLA</span>
            @endif
        </div>
        <div class="text-muted small mt-1">Dibuat pada {{ $ticket->created_at->format('d/m/Y H:i') }} • Kategori: {{ $ticket->category->name }}</div>
    </div>

    <div class="d-flex gap-2">
        @can('update', $ticket)
            <a href="{{ route('tickets.edit', $ticket) }}" class="btn-soft-chip">
                <i class="bi bi-pencil"></i> Ubah
            </a>
        @endcan
        @can('delete', $ticket)
            <form action="{{ route('tickets.destroy', $ticket) }}" method="POST" onsubmit="return confirm('Hapus tiket ini?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-outline-danger py-2 px-3">
                    <i class="bi bi-trash me-1"></i>Hapus
                </button>
            </form>
        @endcan
        <a href="{{ route('tickets.index') }}" class="btn-soft-chip">← Daftar Tiket</a>
    </div>
</div>

{{-- Stepper Alur Sistem --}}
<div class="bento-card p-4 mb-4">
    <div class="d-flex justify-content-between align-items-start">
        @foreach($steps as $key => $label)
            @php
                $idx = array_search($key, $stepKeys, true);
                $stateClass = '';
                if ($ticket->isLocked() && $key === \App\Models\Ticket::STATUS_LOCKED) {
                    $stateClass = 'locked';
                } elseif ($idx < $currentStepIndex) {
                    $stateClass = 'completed';
                } elseif ($idx === $currentStepIndex) {
                    $stateClass = 'active';
                }
            @endphp
            <div class="workflow-step {{ $stateClass }}">
                <div class="step-dot">{{ $idx + 1 }}</div>
                <div class="small {{ $idx === $currentStepIndex ? 'fw-bold' : 'text-muted' }}" style="{{ $idx === $currentStepIndex ? 'color: var(--accent);' : '' }}">{{ $label }}</div>
            </div>
        @endforeach
    </div>
</div>

@if($ticket->is_escalated)
    <div class="alert alert-danger d-flex align-items-center mb-4">
        <i class="bi bi-alarm-fill fs-5 me-2"></i>
        <div>
            <strong>Tiket Melewati SLA!</strong> Dieskalasi otomatis pada {{ $ticket->escalated_at?->format('d/m/Y H:i') }} karena melewati batas waktu {{ $ticket->sla_deadline_at->format('d/m/Y H:i') }}.
        </div>
    </div>
@endif

<div class="row g-4">
    <div class="col-lg-8">
        {{-- Informasi Utama --}}
        <div class="bento-card p-4 mb-4">
            <h2 class="h5 fw-bold mb-3">{{ $ticket->title }}</h2>
            <p class="mb-4" style="white-space: pre-line; line-height: 1.65;">{{ $ticket->description }}</p>

            <div class="row g-3 small rounded-4 p-3" style="background: var(--card-soft);">
                <div class="col-sm-4">
                    <div class="text-muted">Pelapor</div>
                    <div class="fw-bold">{{ $ticket->reporter->name }}</div>
                </div>
                <div class="col-sm-4">
                    <div class="text-muted">Petugas Penanggung Jawab</div>
                    <div class="fw-bold">{{ $ticket->assignee?->name ?? 'Belum ditugaskan' }}</div>
                </div>
                <div class="col-sm-4">
                    <div class="text-muted">Batas SLA</div>
                    <div class="fw-bold {{ $ticket->isActive() && $ticket->isSlaBreached() ? 'text-danger' : '' }}">
                        {{ $ticket->sla_deadline_at->format('d/m/Y H:i') }}
                    </div>
                    <div class="text-muted" style="font-size: 0.72rem;">Ref. kategori: {{ $ticket->category->default_sla_hours }} jam</div>
                </div>
                <div class="col-sm-4">
                    <div class="text-muted">Dampak × Urgensi</div>
                    <div class="fw-bold">{{ $ticket->impact }} × {{ $ticket->urgency }} = Skor {{ $ticket->priority_score }}</div>
                </div>
                <div class="col-sm-4">
                    <div class="text-muted">Waktu Selesai</div>
                    <div class="fw-bold">{{ $ticket->resolved_at?->format('d/m/Y H:i') ?? '-' }}</div>
                </div>
                <div class="col-sm-4">
                    <div class="text-muted">Waktu Terkunci</div>
                    <div class="fw-bold">{{ $ticket->locked_at?->format('d/m/Y H:i') ?? '-' }}</div>
                </div>
            </div>

            @if($ticket->resolution_note)
                <div class="p-3 rounded-4 mt-3" style="background: #e5f7f1; color: #16654e;">
                    <div class="fw-bold small mb-1"><i class="bi bi-check2-circle me-1"></i>Ringkasan Penyelesaian:</div>
                    <div class="small" style="white-space: pre-line;">{{ $ticket->resolution_note }}</div>
                </div>
            @endif
        </div>

        {{-- Tanggapan Tiket --}}
        <div class="bento-card p-4 mb-4">
            <h3 class="h6 fw-bold mb-3">
                <i class="bi bi-chat-left-text me-1" style="color: var(--accent);"></i>Tanggapan & Diskusi ({{ $responses->count() }})
            </h3>

            @forelse($responses as $resp)
                <div class="rounded-4 p-3 mb-3" style="background: {{ $resp->is_internal_note ? 'rgba(255, 193, 7, 0.14)' : 'var(--card-soft)' }}; border: 1px solid var(--border-soft);">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <span class="fw-bold small">{{ $resp->user->name }}</span>
                            <span class="pill-soft pill-medium py-0 px-2" style="font-size:0.68rem;">{{ $resp->user->roleLabel() }}</span>
                            @if($resp->is_internal_note)
                                <span class="pill-soft pill-triaged py-0 px-2" style="font-size:0.68rem;">Catatan Internal</span>
                            @endif
                        </div>
                        <small class="text-muted">{{ $resp->created_at->format('d/m/Y H:i') }}</small>
                    </div>
                    <div class="small" style="white-space: pre-line;">{{ $resp->message }}</div>
                </div>
            @empty
                <p class="text-muted small mb-3">Belum ada tanggapan pada tiket ini.</p>
            @endforelse

            @if($ticket->isLocked())
                <div class="p-3 rounded-4 small fw-semibold" style="background: #1a1935; color: #ffffff;">
                    <i class="bi bi-lock-fill me-2"></i>Tiket berstatus <strong>Terkunci</strong>. Pengiriman tanggapan baru dinonaktifkan di sisi server untuk menjaga integritas arsip.
                </div>
            @else
                @can('respond', $ticket)
                    <form action="{{ route('tickets.responses.store', $ticket) }}" method="POST" class="mt-3">
                        @csrf
                        <div class="mb-2">
                            <label for="message" class="form-label small fw-semibold">Tulis Tanggapan</label>
                            <textarea id="message" name="message" rows="3" class="form-control @error('message') is-invalid @enderror" placeholder="Ketik tanggapan atau klarifikasi penanganan..." required>{{ old('message') }}</textarea>
                            @error('message')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        @if(!auth()->user()->isPelapor())
                            <div class="form-check mb-3">
                                <input type="checkbox" class="form-check-input" id="is_internal_note" name="is_internal_note" value="1">
                                <label class="form-check-label small text-muted" for="is_internal_note">Simpan sebagai catatan internal (tidak terlihat oleh Pelapor)</label>
                            </div>
                        @endif
                        <button type="submit" class="btn-accent">
                            <i class="bi bi-send"></i> Kirim Tanggapan
                        </button>
                    </form>
                @endcan
            @endif
        </div>
    </div>

    <div class="col-lg-4">
        {{-- Panel Aksi Koordinator: Triase --}}
        @can('triage', $ticket)
            <div class="bento-card p-4 mb-4" style="border-top: 4px solid var(--accent);">
                <h3 class="h6 fw-bold mb-3"><i class="bi bi-sliders me-1" style="color: var(--accent);"></i>Triase Prioritas & Penugasan</h3>
                <form action="{{ route('tickets.triage', $ticket) }}" method="POST">
                    @csrf
                    <div class="mb-2">
                        <label for="triage_category" class="form-label small fw-semibold">Kategori</label>
                        <select id="triage_category" name="category_id" class="form-select form-select-sm" required>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" @selected($ticket->category_id === $cat->id)>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label for="assignee_id" class="form-label small fw-semibold">Tugaskan ke Petugas</label>
                        <select id="assignee_id" name="assignee_id" class="form-select form-select-sm" required>
                            <option value="">-- Pilih Petugas --</option>
                            @foreach($officers as $officer)
                                <option value="{{ $officer->id }}" @selected($ticket->assignee_id === $officer->id)>{{ $officer->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label for="triage_impact" class="form-label small fw-semibold">Dampak (1–3)</label>
                            <select id="triage_impact" name="impact" class="form-select form-select-sm" required>
                                @foreach([1, 2, 3] as $v)
                                    <option value="{{ $v }}" @selected($ticket->impact === $v)>{{ $v }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6">
                            <label for="triage_urgency" class="form-label small fw-semibold">Urgensi (1–3)</label>
                            <select id="triage_urgency" name="urgency" class="form-select form-select-sm" required>
                                @foreach([1, 2, 3] as $v)
                                    <option value="{{ $v }}" @selected($ticket->urgency === $v)>{{ $v }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="triage_note" class="form-label small fw-semibold">Catatan Triase (opsional)</label>
                        <textarea id="triage_note" name="triage_note" rows="2" class="form-control form-control-sm" placeholder="Alasan penyesuaian prioritas / arahan..."></textarea>
                    </div>
                    <button type="submit" class="btn-accent w-100 justify-content-center">Simpan Triase & Tugaskan</button>
                </form>
            </div>
        @endcan

        @can('startProgress', $ticket)
            <div class="bento-card p-3 mb-3">
                <form action="{{ route('tickets.start', $ticket) }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn-accent w-100 justify-content-center">
                        <i class="bi bi-play-circle"></i> Mulai Tanggapi Tiket
                    </button>
                </form>
            </div>
        @endcan

        @can('resolve', $ticket)
            <div class="bento-card p-4 mb-4" style="border-top: 4px solid #56c2a2;">
                <h3 class="h6 fw-bold mb-2"><i class="bi bi-check-circle me-1" style="color: #56c2a2;"></i>Selesaikan Tiket</h3>
                <form action="{{ route('tickets.resolve', $ticket) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="resolution_note" class="form-label small fw-semibold">Ringkasan Solusi</label>
                        <textarea id="resolution_note" name="resolution_note" rows="3" class="form-control form-control-sm" placeholder="Jelaskan tindakan perbaikan yang sudah dilakukan..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-success btn-sm w-100 py-2">Tandai Selesai</button>
                </form>
            </div>
        @endcan

        @can('lock', $ticket)
            <div class="bento-card p-4 mb-4" style="border-top: 4px solid #1a1935;">
                <h3 class="h6 fw-bold mb-2"><i class="bi bi-lock me-1"></i>Kunci Tiket (Arsip)</h3>
                <p class="small text-muted mb-2">Setelah dikunci, tiket tidak dapat diubah atau dibalas lagi.</p>
                <form action="{{ route('tickets.lock', $ticket) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <input type="text" name="lock_note" class="form-control form-control-sm" placeholder="Catatan penguncian (opsional)">
                    </div>
                    <button type="submit" class="btn-ink w-100 justify-content-center">Kunci Tiket Sekarang</button>
                </form>
            </div>
        @endcan

        {{-- Riwayat Aktivitas --}}
        <div class="bento-card p-4">
            <h3 class="h6 fw-bold mb-3"><i class="bi bi-clock-history me-1" style="color: var(--accent);"></i>Riwayat Aktivitas Tiket</h3>
            @forelse($ticket->logs as $log)
                <div class="timeline-item small">
                    <div class="fw-bold text-uppercase" style="font-size: 0.7rem; color: var(--accent);">{{ str_replace('_', ' ', $log->action) }}</div>
                    <div>{{ $log->note }}</div>
                    <div class="text-muted" style="font-size: 0.74rem;">
                        {{ $log->actor?->name ?? 'Sistem Otomatis' }} • {{ $log->created_at?->format('d/m/Y H:i') }}
                    </div>
                </div>
            @empty
                <p class="text-muted small mb-0">Belum ada riwayat aktivitas.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
