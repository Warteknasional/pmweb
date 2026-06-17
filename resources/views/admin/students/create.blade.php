@extends('layouts.app')

@section('content')
<div class="container-fluid p-0" style="max-width: 800px; margin: 0 auto;">
    <div class="mb-4">
        <a href="{{ route('admin.students.index') }}" class="btn btn-sm btn-link text-secondary p-0 text-decoration-none">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
        </a>
        <h3 class="fw-bold text-navy mt-2">Registrasi Siswa Baru</h3>
        <p class="text-muted small">Input data murid sekaligus generate otomatis akun login mobile bimbingan belajar.</p>
    </div>

    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-4">
            <form action="{{ route('admin.students.store') }}" method="POST">
                @csrf

                <h5 class="fw-bold text-navy mb-3"><i class="bi bi-person-vcard me-2"></i>Data Pribadi Murid</h5>
                <div class="mb-3">
                    <label class="form-label fw-semibold text-secondary small">NAMA LENGKAP SISWA</label>
                    <input type="text" name="name" class="form-control rounded-3 @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Masukkan nama lengkap siswa" required>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold text-secondary small">EMAIL (UNTUK LOGIN HP)</label>
                        <input type="email" name="email" class="form-control rounded-3 @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="contoh: murid@aubii.com" required>
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold text-secondary small">PASSWORD AKUN</label>
                        <input type="password" name="password" class="form-control rounded-3 @error('password') is-invalid @enderror" placeholder="Minimal 6 karakter" required>
                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <hr class="my-4 text-secondary">

                <h5 class="fw-bold text-navy mb-3"><i class="bi bi-telephone-inbound me-2"></i>Kontak Darurat Orang Tua / Wali</h5>
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="form-label fw-semibold text-secondary small">NAMA WALI MURID</label>
                        <input type="text" name="wali_name" class="form-control rounded-3 @error('wali_name') is-invalid @enderror" value="{{ old('wali_name') }}" placeholder="Nama Ibu / Ayah" required>
                        @error('wali_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 mb-4">
                        <label class="form-label fw-semibold text-secondary small">NOMOR WHATSAPP WALI</label>
                        <input type="text" name="wali_phone" class="form-control rounded-3 @error('wali_phone') is-invalid @enderror" value="{{ old('wali_phone') }}" placeholder="contoh: 0812xxxxxxxx" required>
                        @error('wali_phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-navy py-2 rounded-3 fw-semibold shadow-sm">
                        <i class="bi bi-save me-2"></i>Simpan & Daftarkan Murid
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection