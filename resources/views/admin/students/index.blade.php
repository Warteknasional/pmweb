@extends('layouts.app')

@section('content')
<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-navy mb-1">Manajemen Data Siswa</h3>
            <p class="text-muted small mb-0">Kelola data murid, akun aplikasi mobile, dan kontak wali murid.</p>
        </div>
        <a href="{{ route('admin.students.create') }}" class="btn btn-navy px-4 py-2 rounded-3 fw-semibold shadow-sm">
            <i class="bi bi-person-plus me-2"></i>Tambah Siswa Baru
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
                            <th class="px-4 py-3 text-secondary small fw-bold">NAMA SISWA</th>
                            <th class="py-3 text-secondary small fw-bold">EMAIL AKUN (MOBILE)</th>
                            <th class="py-3 text-secondary small fw-bold">WALI MURID</th>
                            <th class="py-3 text-secondary small fw-bold">KONTAK WALI</th>
                            <th class="py-3 text-secondary small fw-bold">STATUS</th>
                            <th class="py-3 text-secondary small fw-bold text-center">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($students as $item)
                            <tr>
                                <td class="px-4 py-3 fw-semibold text-navy">{{ $item->name }}</td>
                                <td><i class="bi bi-envelope text-secondary me-2"></i>{{ $item->user->email ?? '-' }}</td>
                                <td><i class="bi bi-person-heart text-secondary me-2"></i>{{ $item->waliMurid->name ?? '-' }}</td>
                                <td class="text-muted fw-medium">{{ $item->waliMurid->phone ?? '-' }}</td>
                                <td>
                                    <span class="badge {{ $item->status == 'aktif' ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }} fw-semibold px-2 py-1 text-uppercase">
                                        {{ $item->status }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <form action="{{ route('admin.students.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Menghapus siswa ini juga akan menghapus akun login mobile mereka. Yakin?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-link text-danger p-0"><i class="bi bi-trash3 fs-5"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="bi bi-people display-6 mb-3 d-block text-secondary"></i>
                                    Belum ada data siswa mendaftar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="mt-3">
        {{ $students->links() }}
    </div>
</div>
@endsection