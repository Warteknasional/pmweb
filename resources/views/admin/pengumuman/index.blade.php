@extends('layouts.app')

@section('content')
<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-navy mb-1">Pusat Informasi & Pengumuman</h3>
            <p class="text-muted small mb-0">Rilis info terbaru yang akan langsung muncul di aplikasi mobile Guru & Siswa.</p>
        </div>
        <a href="{{ route('admin.pengumumans.create') }}" class="btn btn-navy px-4 py-2 rounded-3 fw-semibold shadow-sm">
            <i class="bi bi-megaphone-fill me-2"></i>Buat Pengumuman Baru
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-4 py-3 text-secondary small fw-bold" style="width: 25%;">TANGGAL TERBIT</th>
                            <th class="py-3 text-secondary small fw-bold" style="width: 25%;">JUDUL INFORMASI</th>
                            <th class="py-3 text-secondary small fw-bold" style="width: 40%;">ISI PENGUMUMAN</th>
                            <th class="py-3 text-secondary small fw-bold text-center" style="width: 10%;">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pengumumans as $item)
                            <tr>
                                <td class="px-4 py-3 text-muted fw-medium">{{ $item->created_at->format('d M Y - H:i') }} WIB</td>
                                <td class="fw-bold text-navy">{{ $item->title }}</td>
                                <td class="text-secondary text-truncate" style="max-width: 300px;">{{ $item->content }}</td>
                                <td class="text-center">
                                    <form action="{{ route('admin.pengumuman.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus pengumuman ini? Info di aplikasi mobile juga akan hilang.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-link text-danger p-0"><i class="bi bi-trash3 fs-5"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted">
                                    <i class="bi bi-megaphone display-6 mb-3 d-block text-secondary"></i>
                                    Belum ada pengumuman yang diterbitkan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="mt-3">
        {{ $pengumumans->links() }}
    </div>
</div>
@endsection