@extends('layouts.app')

@section('title', 'Ubah Tiket ' . $ticket->ticket_code)

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h4 fw-bold mb-0">Ubah Tiket {{ $ticket->ticket_code }}</h1>
            <a href="{{ route('tickets.show', $ticket) }}" class="btn-soft-chip">← Kembali ke Detail</a>
        </div>

        <div class="bento-card p-4 p-md-5">
            <form action="{{ route('tickets.update', $ticket) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="category_id" class="form-label small fw-semibold">Kategori Layanan</label>
                    <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" @selected((string) old('category_id', $ticket->category_id) === (string) $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="title" class="form-label small fw-semibold">Judul Laporan</label>
                    <input type="text" id="title" name="title" value="{{ old('title', $ticket->title) }}" class="form-control @error('title') is-invalid @enderror" required>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label small fw-semibold">Deskripsi Lengkap</label>
                    <textarea id="description" name="description" rows="4" class="form-control @error('description') is-invalid @enderror" required>{{ old('description', $ticket->description) }}</textarea>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label for="impact" class="form-label small fw-semibold">Tingkat Dampak</label>
                        <select id="impact" name="impact" class="form-select" required>
                            @foreach(\App\Models\Ticket::IMPACT_LABELS as $val => $label)
                                <option value="{{ $val }}" @selected((int) old('impact', $ticket->impact) === $val)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="urgency" class="form-label small fw-semibold">Tingkat Urgensi</label>
                        <select id="urgency" name="urgency" class="form-select" required>
                            @foreach(\App\Models\Ticket::URGENCY_LABELS as $val => $label)
                                <option value="{{ $val }}" @selected((int) old('urgency', $ticket->urgency) === $val)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('tickets.show', $ticket) }}" class="btn-soft-chip">Batal</a>
                    <button type="submit" class="btn-ink">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
