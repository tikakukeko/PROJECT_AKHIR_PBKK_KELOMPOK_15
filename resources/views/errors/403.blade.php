@extends('layouts.app')

@section('title', '403 — Akses Ditolak')

@section('content')
<div class="row justify-content-center py-5">
    <div class="col-md-6 text-center">
        <div class="bento-card p-5">
            <span class="pill-soft pill-critical mb-3">HTTP 403</span>
            <h1 class="h4 fw-bold mb-2">Akses Tidak Diizinkan</h1>
            <p class="text-muted small mb-4">
                {{ $exception->getMessage() ?: 'Anda tidak memiliki izin di sisi server untuk mengakses halaman atau melakukan aksi ini.' }}
            </p>
            <div>
                <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="btn-ink">
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
