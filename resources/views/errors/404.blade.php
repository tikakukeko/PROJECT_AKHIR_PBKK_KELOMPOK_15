@extends('layouts.app')

@section('title', '404 — Halaman Tidak Ditemukan')

@section('content')
<div class="row justify-content-center py-5">
    <div class="col-md-6 text-center">
        <div class="bento-card p-5">
            <span class="pill-soft pill-medium mb-3">HTTP 404</span>
            <h1 class="h4 fw-bold mb-2">Data atau Halaman Tidak Ditemukan</h1>
            <p class="text-muted small mb-4">Tiket atau halaman yang Anda cari tidak tersedia atau telah dihapus.</p>
            <div>
                <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="btn-ink">
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
