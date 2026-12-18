@extends('layouts.app')

@section('title', '404 — Halaman Tidak Ditemukan')

@section('content')
<div class="row justify-content-center py-5">
    <div class="col-md-6 text-center">
        <div class="card p-5">
            <div class="display-4 fw-bold text-secondary mb-2">404</div>
            <h1 class="h5 fw-bold mb-2">Data atau Halaman Tidak Ditemukan</h1>
            <p class="text-muted small mb-4">Tiket atau halaman yang Anda cari tidak tersedia atau telah dihapus.</p>
            <div>
                <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="btn btn-primary btn-sm">
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
