@extends('layouts.app')

@section('title', 'Daftar Pelapor')

@section('content')
<div class="row justify-content-center py-3">
    <div class="col-md-5">
        <div class="card p-4">
            <h1 class="h4 fw-bold mb-1">Registrasi Pelapor</h1>
            <p class="text-muted small mb-4">Buat akun untuk mengajukan tiket pengaduan dan memantau progres SLA secara langsung.</p>

            <form action="{{ route('register.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="name" class="form-label">Nama Lengkap</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Kata Sandi</label>
                    <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                    <div class="form-text">Minimal 8 karakter.</div>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password_confirmation" class="form-label">Konfirmasi Kata Sandi</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary w-100">Daftar Sekarang</button>
            </form>

            <hr class="my-4">
            <p class="text-center small mb-0">
                Sudah punya akun? <a href="{{ route('login') }}" class="fw-semibold">Masuk</a>
            </p>
        </div>
    </div>
</div>
@endsection
