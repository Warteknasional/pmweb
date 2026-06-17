@extends('layouts.app')

@section('content')
<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-navy mb-1">Manajemen Penugasan Jadwal</h3>
            <p class="text-muted small mb-0">Atur plot jadwal guru mendampingi siswa bimbingan secara terpusat.</p>
        </div>
        <a href="{{ route('admin.schedules.create') }}" class="btn btn-navy px-4 py-2 rounded-3 fw-semibold shadow-sm">
            <i class="bi bi-plus-lg me-2"></i>Buat Jadwal Baru
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-4 py-3 text-secondary small fw-bold">HARI</th>
                            <th class="py-3 text-secondary small fw-bold">MATA PELAJARAN</th>
                            <th class="py-3 text-secondary small fw-bold">GURU PENDAMPING</th>
                            <th class="py-3 text-secondary small fw-bold">SISWA</th>
                            <th class="py-3 text-secondary small fw-bold">JAM BELAJAR</th>
                            <th class="py-3 text-secondary small fw-bold text-center">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($schedules as $item)
                            <tr>
                                <td class="px-4 py-3"><span class="badge bg-primary-subtle text-primary fw-semibold px-2 py-1 text-uppercase">{{ $item->day }}</span></td>
                                <td class="fw-semibold text-navy">{{ $item->mataPelajaran->name ?? '-' }}</td>
                                <td><i class="bi bi-person text-secondary me-2"></i>{{ $item->teacher->name ?? '-' }}</td>
                                <td><i class="bi bi-mortarboard text-secondary me-2"></i>{{ $item->student->name ?? '-' }}</td>
                                <td class="text-muted fw-medium">{{ substr($item->start_time, 0, 5) }} - {{ substr($item->end_time, 0, 5) }} WIB</td>
                                <td class="text-center">
                                    <form action="{{ route('admin.schedules.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus jadwal penugasan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-link text-danger p-0"><i class="bi bi-trash3 fs-5"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="bi bi-calendar-x display-6 mb-3 d-block text-secondary"></i>
                                    Belum ada data jadwal penugasan yang di-plot.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div class="mt-3">
        {{ $schedules->links() }}
    </div>
</div>
@endsection