@extends('layouts.app')

@section('title', 'Daftar Pelapor')

@section('content')
<div class="row justify-content-center py-3">
    <div class="col-md-6 col-lg-5">
        <div class="bento-card p-4 p-md-5">
            <span class="pill-soft pill-low mb-2"><i class="bi bi-person-plus"></i> Akun Pelapor Baru</span>
            <h1 class="h3 fw-bold mb-1" style="letter-spacing: -0.4px;">Registrasi Pelapor</h1>
            <p class="text-muted small mb-4">Buat akun untuk mengajukan tiket pengaduan dan memantau progres SLA secara langsung.</p>

            <form action="{{ route('register.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="name" class="form-label small fw-semibold">Nama Lengkap</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" placeholder="Nama lengkap Anda" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label small fw-semibold">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="nama@contoh.local" required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label small fw-semibold">Kata Sandi</label>
                    <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                    <div class="form-text">Minimal 8 karakter.</div>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password_confirmation" class="form-label small fw-semibold">Konfirmasi Kata Sandi</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
                </div>

                <button type="submit" class="btn-ink w-100 justify-content-center py-2">Daftar Sekarang</button>
            </form>

            <hr class="my-4" style="border-color: var(--border-soft);">
            <p class="text-center small text-muted mb-0">
                Sudah punya akun? <a href="{{ route('login') }}" class="fw-bold text-decoration-none" style="color: var(--accent);">Masuk</a>
            </p>
        </div>
    </div>
</div>
@endsection
