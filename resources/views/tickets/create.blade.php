@extends('layouts.app')

@section('title', 'Buat Tiket Laporan')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h1 class="h4 fw-bold mb-0">Buat Tiket Pengaduan Baru</h1>
                <p class="text-muted small mb-0">Skor prioritas & tenggat SLA dihitung otomatis dari Dampak × Urgensi.</p>
            </div>
            <a href="{{ route('tickets.index') }}" class="btn-soft-chip">← Kembali</a>
        </div>

        <div class="bento-card p-4 p-md-5">
            <form action="{{ route('tickets.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="category_id" class="form-label small fw-semibold">Kategori Layanan</label>
                    <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                        <option value="" data-sla="24">-- Pilih Kategori --</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" data-sla="{{ $category->default_sla_hours }}" @selected((string) old('category_id') === (string) $category->id)>
                                {{ $category->name }} (SLA Dasar {{ $category->default_sla_hours }} jam)
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="title" class="form-label small fw-semibold">Judul Laporan</label>
                    <input type="text" id="title" name="title" value="{{ old('title') }}" class="form-control @error('title') is-invalid @enderror" placeholder="Ringkas kendala layanan Anda (min. 5 karakter)" required>
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label small fw-semibold">Deskripsi Lengkap</label>
                    <textarea id="description" name="description" rows="4" class="form-control @error('description') is-invalid @enderror" placeholder="Jelaskan lokasi, waktu kejadian, serta detail kendala agar petugas dapat menindaklanjuti lebih cepat..." required>{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label for="impact" class="form-label small fw-semibold">Tingkat Dampak (Impact)</label>
                        <select id="impact" name="impact" class="form-select @error('impact') is-invalid @enderror" required>
                            @foreach(\App\Models\Ticket::IMPACT_LABELS as $val => $label)
                                <option value="{{ $val }}" @selected((int) old('impact', 2) === $val)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <div class="form-text">Seberapa luas pengguna/unit yang terdampak kendala ini.</div>
                    </div>
                    <div class="col-md-6">
                        <label for="urgency" class="form-label small fw-semibold">Tingkat Urgensi (Urgency)</label>
                        <select id="urgency" name="urgency" class="form-select @error('urgency') is-invalid @enderror" required>
                            @foreach(\App\Models\Ticket::URGENCY_LABELS as $val => $label)
                                <option value="{{ $val }}" @selected((int) old('urgency', 2) === $val)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <div class="form-text">Seberapa cepat penanganan dibutuhkan agar aktivitas berjalan.</div>
                    </div>
                </div>

                <div class="bento-dashed p-3 d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4" id="priorityPreview" style="border-radius: 18px;">
                    <div>
                        <div class="small text-muted">Estimasi Prioritas & SLA Otomatis (Kategori × Dampak × Urgensi)</div>
                        <div class="fw-bold" id="previewLabel">Sedang (Medium) — Skor 4</div>
                        <div class="text-muted" style="font-size: 0.74rem;" id="previewFormula">SLA Dasar 24 jam × Faktor 1.00 = 24 Jam</div>
                    </div>
                    <div class="text-end">
                        <div class="small text-muted mb-1">Target Batas SLA</div>
                        <span class="pill-soft pill-medium fs-6" id="previewSla">24 Jam</span>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('tickets.index') }}" class="btn-soft-chip">Batal</a>
                    <button type="submit" class="btn-ink">
                        <i class="bi bi-send"></i> Kirim Tiket Laporan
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
    const categoryEl = document.getElementById('category_id');
    const impactEl = document.getElementById('impact');
    const urgencyEl = document.getElementById('urgency');
    const labelEl = document.getElementById('previewLabel');
    const formulaEl = document.getElementById('previewFormula');
    const slaEl = document.getElementById('previewSla');

    function updatePreview() {
        const selectedOption = categoryEl.options[categoryEl.selectedIndex];
        const baseSla = parseInt(selectedOption?.getAttribute('data-sla') || '24', 10) || 24;
        const score = parseInt(impactEl.value, 10) * parseInt(urgencyEl.value, 10);

        let level = 'Rendah (Low)';
        let multiplier = 1.5;
        let pillClass = 'pill-low';

        if (score >= 9) {
            level = 'Kritis (Critical)';
            multiplier = 0.25;
            pillClass = 'pill-critical';
        } else if (score >= 6) {
            level = 'Tinggi (High)';
            multiplier = 0.50;
            pillClass = 'pill-high';
        } else if (score >= 3) {
            level = 'Sedang (Medium)';
            multiplier = 1.00;
            pillClass = 'pill-medium';
        }

        const slaHours = Math.max(1, Math.ceil(baseSla * multiplier));

        labelEl.textContent = `${level} — Skor ${score}`;
        formulaEl.textContent = `SLA Dasar Kategori (${baseSla} jam) × Faktor ${multiplier.toFixed(2)} = ${slaHours} Jam`;
        slaEl.textContent = `${slaHours} Jam`;
        slaEl.className = `pill-soft fs-6 ${pillClass}`;
    }

    categoryEl.addEventListener('change', updatePreview);
    impactEl.addEventListener('change', updatePreview);
    urgencyEl.addEventListener('change', updatePreview);
    updatePreview();
});
</script>
@endpush
