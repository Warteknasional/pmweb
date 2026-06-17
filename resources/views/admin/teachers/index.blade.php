@extends('layouts.app')

@section('content')
<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-navy mb-1">Manajemen Data Guru</h3>
            <p class="text-muted small mb-0">Kelola informasi instruktur, gaji pokok, serta akun aplikasi mobile mengajar.</p>
        </div>
        <a href="{{ route('admin.teachers.create') }}" class="btn btn-navy px-4 py-2 rounded-3 fw-semibold shadow-sm">
            <i class="bi bi-person-plus-fill me-2"></i>Tambah Guru Baru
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
                            <th class="px-4 py-3 text-secondary small fw-bold">NAMA GURU</th>
                            <th class="py-3 text-secondary small fw-bold">EMAIL LOGIN</th>
                            <th class="py-3 text-secondary small fw-bold">NO. TELEPON</th>
                            <th class="py-3 text-secondary small fw-bold">GAJI POKOK</th>
                            <th class="py-3 text-secondary small fw-bold">REKENING BANK</th>
                            <th class="py-3 text-secondary small fw-bold text-center">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($teachers as $item)
                            <tr>
                                <td class="px-4 py-3 fw-semibold text-navy">{{ $item->name }}</td>
                                <td><i class="bi bi-envelope text-secondary me-2"></i>{{ $item->user->email ?? '-' }}</td>
                                <td><i class="bi bi-telephone text-secondary me-2"></i>{{ $item->phone }}</td>
                                <td class="fw-medium text-dark">Rp {{ number_format($item->base_salary, 0, ',', '.') }}</td>
                                <td>
                                    @if($item->bank_name)
                                        <span class="badge bg-light text-dark border fw-normal px-2 py-1">
                                            <i class="bi bi-credit-card me-1 text-primary"></i>{{ $item->bank_name }} - {{ $item->bank_account }}
                                        </span>
                                    @else
                                        <span class="text-muted small">Belum diatur</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <form action="{{ route('admin.teachers.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Menghapus data guru juga menghapus akun login mobile mereka serta plot jadwal terkait. Yakin?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-link text-danger p-0"><i class="bi bi-trash3 fs-5"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="bi bi-person-badge display-6 mb-3 d-block text-secondary"></i>
                                    Belum ada data guru terdaftar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="mt-3">
        {{ $teachers->links() }}
    </div>
</div>
@endsection