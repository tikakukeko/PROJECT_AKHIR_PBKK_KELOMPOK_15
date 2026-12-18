@extends('layouts.app')

@section('title', 'Tambah Kategori Layanan')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h4 fw-bold mb-0">Tambah Kategori Layanan</h1>
            <a href="{{ route('categories.index') }}" class="btn-soft-chip">← Kembali</a>
        </div>

        <div class="bento-card p-4 p-md-5">
            <form action="{{ route('categories.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label small fw-semibold">Nama Kategori</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label small fw-semibold">Deskripsi</label>
                    <textarea id="description" name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                </div>

                <div class="mb-3">
                    <label for="default_sla_hours" class="form-label small fw-semibold">Referensi SLA Default (Jam)</label>
                    <input type="number" id="default_sla_hours" name="default_sla_hours" min="1" max="720" value="{{ old('default_sla_hours', 24) }}" class="form-control @error('default_sla_hours') is-invalid @enderror" required>
                </div>

                <div class="form-check mb-4">
                    <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1" @checked(old('is_active', true))>
                    <label class="form-check-label small" for="is_active">Kategori Aktif</label>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('categories.index') }}" class="btn-soft-chip">Batal</a>
                    <button type="submit" class="btn-ink">Simpan Kategori</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
