@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
<div class="row justify-content-center align-items-stretch g-4 py-3">
    <div class="col-lg-5">
        <div class="bento-card p-4 p-md-5 h-100 d-flex flex-column justify-content-center">
            <div class="mb-4">
                <span class="pill-soft pill-medium mb-2"><i class="bi bi-shield-lock"></i> PBKK Informatika UNIB</span>
                <h1 class="h3 fw-bold mb-1" style="letter-spacing: -0.4px;">Masuk ke Helpdesk</h1>
                <p class="text-muted small mb-0">Kelola pelaporan layanan dengan prioritas otomatis dan pemantauan SLA.</p>
            </div>

            <form action="{{ route('login.attempt') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label small fw-semibold">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="nama@contoh.local" autocomplete="email" required autofocus>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label small fw-semibold">Kata Sandi</label>
                    <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="••••••••" autocomplete="current-password" required>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label small text-muted" for="remember">Ingat sesi saya</label>
                </div>

                <button type="submit" class="btn-ink w-100 justify-content-center py-2">
                    <i class="bi bi-box-arrow-in-right"></i> Masuk ke Dashboard
                </button>
            </form>

            <hr class="my-4" style="border-color: var(--border-soft);">
            <p class="text-center small text-muted mb-0">
                Belum memiliki akun pelapor?
                <a href="{{ route('register') }}" class="fw-bold text-decoration-none" style="color: var(--accent);">Daftar di sini</a>
            </p>
        </div>
    </div>

    <div class="col-lg-5 d-flex flex-column gap-3">
        {{-- Purple Promo Card matching reference --}}
        <div class="p-4 text-white" style="background: linear-gradient(145deg, #6b6cf6 0%, #7d75fa 60%, #6360eb 100%); border-radius: 26px; box-shadow: 0 18px 36px rgba(107, 108, 246, 0.28);">
            <div class="d-flex align-items-center gap-3 mb-2">
                <span class="rounded-4 d-inline-flex align-items-center justify-content-center bg-white" style="width:46px;height:46px;color:#6b6cf6;font-size:1.35rem;">
                    <i class="bi bi-lightning-charge-fill"></i>
                </span>
                <div>
                    <h2 class="h6 fw-bold text-white mb-0">Prioritas Otomatis & Eskalasi SLA</h2>
                    <div class="small" style="color: rgba(255,255,255,0.85);">Alur Lapor → Triase → Tanggapi → Selesai → Terkunci</div>
                </div>
            </div>
        </div>

        {{-- Demo Account Selector --}}
        <div class="bento-card p-4 flex-grow-1">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h2 class="h6 fw-bold mb-0"><i class="bi bi-person-badge me-1" style="color: var(--accent);"></i>Akun Simulasi Demo</h2>
                <span class="pill-soft pill-low">Data Sintetis</span>
            </div>
            <p class="small text-muted mb-3">
                Klik salah satu peran di bawah untuk mengisi otomatis form login (kata sandi: <code>password123</code>).
            </p>

            <div class="d-flex flex-column gap-2">
                <button type="button" class="btn-soft-chip justify-content-between w-100 py-2 px-3 demo-fill" data-email="koordinator@contoh.local">
                    <span><span class="pill-soft pill-locked me-2">Koordinator</span><code>koordinator@contoh.local</code></span>
                    <i class="bi bi-arrow-right-short fs-5"></i>
                </button>
                <button type="button" class="btn-soft-chip justify-content-between w-100 py-2 px-3 demo-fill" data-email="petugas1@contoh.local">
                    <span><span class="pill-soft pill-in_progress me-2">Petugas</span><code>petugas1@contoh.local</code></span>
                    <i class="bi bi-arrow-right-short fs-5"></i>
                </button>
                <button type="button" class="btn-soft-chip justify-content-between w-100 py-2 px-3 demo-fill" data-email="pelapor1@contoh.local">
                    <span><span class="pill-soft pill-low me-2">Pelapor</span><code>pelapor1@contoh.local</code></span>
                    <i class="bi bi-arrow-right-short fs-5"></i>
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('.demo-fill').forEach(function (btn) {
    btn.addEventListener('click', function () {
        document.getElementById('email').value = this.getAttribute('data-email');
        document.getElementById('password').value = 'password123';
    });
});
</script>
@endpush
