@extends('layouts.app')

@section('title', 'Kategori Layanan')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1" style="letter-spacing: -0.4px;">Kategori Layanan</h1>
        <p class="text-muted small mb-0">Kelola kategori layanan dan referensi SLA default oleh Koordinator.</p>
    </div>
    <a href="{{ route('categories.create') }}" class="btn-ink">
        <i class="bi bi-plus-lg"></i> Tambah Kategori
    </a>
</div>

<div class="bento-card overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-4">Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th>Ref. SLA Default</th>
                    <th>Jumlah Tiket</th>
                    <th>Status</th>
                    <th class="text-end pe-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $category)
                    <tr>
                        <td class="ps-4 fw-bold">{{ $category->name }}</td>
                        <td class="small text-muted">{{ $category->description ?: '-' }}</td>
                        <td><span class="pill-soft pill-medium">{{ $category->default_sla_hours }} jam</span></td>
                        <td><span class="pill-soft pill-open">{{ $category->tickets_count }} tiket</span></td>
                        <td>
                            @if($category->is_active)
                                <span class="pill-soft pill-resolved">Aktif</span>
                            @else
                                <span class="pill-soft pill-open">Nonaktif</span>
                            @endif
                        </td>
                        <td class="text-end pe-4 text-nowrap">
                            <a href="{{ route('categories.edit', $category) }}" class="btn-soft-chip py-1 px-3 me-1">Ubah</a>
                            <form action="{{ route('categories.destroy', $category) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus kategori ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger py-1 px-3">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">Belum ada kategori layanan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($categories->hasPages())
        <div class="card-footer px-4 py-3">
            {{ $categories->links() }}
        </div>
    @endif
</div>
@endsection
