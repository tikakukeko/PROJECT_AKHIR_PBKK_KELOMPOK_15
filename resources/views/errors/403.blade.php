@extends('layouts.app')

@section('title', '403 — Akses Ditolak')

@section('content')
<div class="row justify-content-center py-5">
    <div class="col-md-6 text-center">
        <div class="card p-5">
            <div class="display-4 fw-bold text-danger mb-2">403</div>
            <h1 class="h5 fw-bold mb-2">Akses Tidak Diizinkan</h1>
            <p class="text-muted small mb-4">
                {{ $exception->getMessage() ?: 'Anda tidak memiliki izin di sisi server untuk mengakses halaman atau melakukan aksi ini.' }}
            </p>
            <div>
                <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="btn btn-primary btn-sm">
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
