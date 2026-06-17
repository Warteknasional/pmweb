@extends('layouts.app')

@section('content')
<div class="container-fluid p-0" style="max-width: 800px; margin: 0 auto;">
    <div class="mb-4">
        <a href="{{ route('admin.pengumumans.index') }}" class="btn btn-sm btn-link text-secondary p-0 text-decoration-none">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
        </a>
        <h3 class="fw-bold text-navy mt-2">Tulis Pengumuman Baru</h3>
        <p class="text-muted small">Informasi yang disubmit di sini langsung disiarkan secara global ke seluruh gawai pengguna.</p>
    </div>

    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-4">
            <form action="{{ route('admin.pengumumans.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold text-secondary small">JUDUL PENGUMUMAN / BROADCAST</label>
                    <input type="text" name="title" class="form-control rounded-3 @error('title') is-invalid @enderror" value="{{ old('title') }}" placeholder="Maksal: Libur Semester Ganjil / Perubahan Jam Belajar" required>
                    @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold text-secondary small">ISI INFORMASI LENGKAP</label>
                    <textarea name="content" class="form-control rounded-3 @error('content') is-invalid @enderror" rows="6" placeholder="Ketikkan detail pengumuman di sini..." required>{{ old('content') }}</textarea>
                    @error('content') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-navy py-2 rounded-3 fw-semibold shadow-sm">
                        <i class="bi bi-send-check-fill me-2"></i>Terbitkan Sekarang
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection