@extends('layouts.app')

@section('title', 'Buat Tiket Laporan')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h4 fw-bold mb-0">Buat Tiket Pengaduan Baru</h1>
            <a href="{{ route('tickets.index') }}" class="btn btn-sm btn-outline-secondary">← Kembali</a>
        </div>

        <div class="card p-4">
            <form action="{{ route('tickets.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="category_id" class="form-label fw-semibold">Kategori Layanan</label>
                    <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" @selected((string) old('category_id') === (string) $category->id)>
                                {{ $category->name }} (Ref. SLA {{ $category->default_sla_hours }} jam)
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="title" class="form-label fw-semibold">Judul Laporan</label>
                    <input type="text" id="title" name="title" value="{{ old('title') }}" class="form-control @error('title') is-invalid @enderror" placeholder="Ringkas kendala layanan Anda (min. 5 karakter)" required>
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label fw-semibold">Deskripsi Lengkap</label>
                    <textarea id="description" name="description" rows="4" class="form-control @error('description') is-invalid @enderror" placeholder="Jelaskan lokasi, waktu kejadian, serta detail kendala agar petugas dapat menindaklanjuti lebih cepat..." required>{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="impact" class="form-label fw-semibold">Tingkat Dampak (Impact)</label>
                        <select id="impact" name="impact" class="form-select @error('impact') is-invalid @enderror" required>
                            @foreach(\App\Models\Ticket::IMPACT_LABELS as $val => $label)
                                <option value="{{ $val }}" @selected((int) old('impact', 2) === $val)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <div class="form-text">Seberapa luas pengguna/unit yang terdampak kendala ini.</div>
                    </div>
                    <div class="col-md-6">
                        <label for="urgency" class="form-label fw-semibold">Tingkat Urgensi (Urgency)</label>
                        <select id="urgency" name="urgency" class="form-select @error('urgency') is-invalid @enderror" required>
                            @foreach(\App\Models\Ticket::URGENCY_LABELS as $val => $label)
                                <option value="{{ $val }}" @selected((int) old('urgency', 2) === $val)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <div class="form-text">Seberapa cepat penanganan dibutuhkan agar aktivitas berjalan.</div>
                    </div>
                </div>

                <div class="alert alert-light border d-flex justify-content-between align-items-center mb-4" id="priorityPreview">
                    <div>
                        <div class="small text-muted">Estimasi Prioritas Otomatis (Dampak × Urgensi)</div>
                        <div class="fw-bold" id="previewLabel">Sedang (Medium) — Skor 4</div>
                    </div>
                    <div class="text-end">
                        <div class="small text-muted">Target Batas SLA</div>
                        <span class="badge bg-primary fs-6" id="previewSla">24 Jam</span>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('tickets.index') }}" class="btn btn-light">Batal</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-send me-1"></i>Kirim Tiket Laporan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const impactEl = document.getElementById('impact');
    const urgencyEl = document.getElementById('urgency');
    const labelEl = document.getElementById('previewLabel');
    const slaEl = document.getElementById('previewSla');

    function updatePreview() {
        const score = parseInt(impactEl.value, 10) * parseInt(urgencyEl.value, 10);
        let level = 'Rendah (Low)';
        let sla = '72 Jam';
        let badge = 'bg-success';

        if (score >= 9) {
            level = 'Kritis (Critical)';
            sla = '2 Jam';
            badge = 'bg-danger';
        } else if (score >= 6) {
            level = 'Tinggi (High)';
            sla = '8 Jam';
            badge = 'bg-orange';
        } else if (score >= 3) {
            level = 'Sedang (Medium)';
            sla = '24 Jam';
            badge = 'bg-warning text-dark';
        }

        labelEl.textContent = `${level} — Skor ${score}`;
        slaEl.textContent = sla;
        slaEl.className = `badge fs-6 ${badge}`;
    }

    impactEl.addEventListener('change', updatePreview);
    urgencyEl.addEventListener('change', updatePreview);
    updatePreview();
});
</script>
@endpush
