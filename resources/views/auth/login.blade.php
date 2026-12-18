@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
<div class="row justify-content-center align-items-start g-4 py-3">
    <div class="col-md-5">
        <div class="card p-4">
            <div class="mb-4">
                <h1 class="h4 fw-bold mb-1">Masuk ke Helpdesk</h1>
                <p class="text-muted small mb-0">Kelola pelaporan layanan dengan prioritas otomatis dan pemantauan SLA.</p>
            </div>

            <form action="{{ route('login.attempt') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required autofocus>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Kata Sandi</label>
                    <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label small" for="remember">Ingat saya</label>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-box-arrow-in-right me-1"></i>Masuk
                </button>
            </form>

            <hr class="my-4">
            <p class="text-center small mb-0">
                Belum memiliki akun pelapor?
                <a href="{{ route('register') }}" class="fw-semibold">Daftar di sini</a>
            </p>
        </div>
    </div>

    <div class="col-md-5">
        <div class="card p-4 bg-white">
            <h2 class="h6 fw-bold text-primary mb-2">
                <i class="bi bi-info-circle me-1"></i>Akun Simulasi Demo (Data Sintetis)
            </h2>
            <p class="small text-muted mb-3">
                Sesuai ketentuan PBKK, seluruh akun contoh di bawah ini adalah data sintetis (kata sandi semua akun: <code>password123</code>).
            </p>
            <div class="table-responsive">
                <table class="table table-sm table-bordered small mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Peran</th>
                            <th>Email</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><span class="badge bg-dark">Koordinator</span></td>
                            <td><code>koordinator@contoh.local</code></td>
                        </tr>
                        <tr>
                            <td><span class="badge bg-primary">Petugas</span></td>
                            <td><code>petugas1@contoh.local</code></td>
                        </tr>
                        <tr>
                            <td><span class="badge bg-secondary">Pelapor</span></td>
                            <td><code>pelapor1@contoh.local</code></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
