@extends('layouts.app')

@section('content')
<div class="container-fluid p-0" style="max-width: 800px; margin: 0 auto;">
    <div class="mb-4">
        <a href="{{ route('admin.teachers.index') }}" class="btn btn-sm btn-link text-secondary p-0 text-decoration-none">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
        </a>
        <h3 class="fw-bold text-navy mt-2">Registrasi Instruktur / Guru Baru</h3>
        <p class="text-muted small">Daftarkan biodata guru, akun login aplikasi mobile mengajar, dan konfigurasi payroll.</p>
    </div>

    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-4">
            <form action="{{ route('admin.teachers.store') }}" method="POST">
                @csrf

                <h5 class="fw-bold text-navy mb-3"><i class="bi bi-person-lines-fill me-2"></i>Biodata & Akun Login</h5>
                <div class="mb-3">
                    <label class="form-label fw-semibold text-secondary small">NAMA LENGKAP GURU (BESERTA GELAR)</label>
                    <input type="text" name="name" class="form-control rounded-3 @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="contoh: Siti Aminah, S.Pd" required>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold text-secondary small">EMAIL UTAMA (LOGIN HP)</label>
                        <input type="email" name="email" class="form-control rounded-3 @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="contoh: guru@aubii.com" required>
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold text-secondary small">PASSWORD AKUN</label>
                        <input type="password" name="password" class="form-control rounded-3 @error('password') is-invalid @enderror" placeholder="Minimal 6 karakter" required>
                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold text-secondary small">NOMOR TELEPON / WHATSAPP ACTIVE</label>
                    <input type="text" name="phone" class="form-control rounded-3 @error('phone') is-invalid @enderror" value="{{ old('phone') }}" placeholder="contoh: 0812xxxxxxxx" required>
                    @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <hr class="my-4 text-secondary">

                <h5 class="fw-bold text-navy mb-3"><i class="bi bi-cash-coin me-2"></i>Konfigurasi Gaji & Finansial</h5>
                <div class="mb-3">
                    <label class="form-label fw-semibold text-secondary small">GAJI POKOK BULANAN (RP)</label>
                    <input type="number" name="base_salary" class="form-control rounded-3 @error('base_salary') is-invalid @enderror" value="{{ old('base_salary', 1000000) }}" required>
                    @error('base_salary') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="form-label fw-semibold text-secondary small">NAMA BANK</label>
                        <input type="text" name="bank_name" class="form-control rounded-3 @error('bank_name') is-invalid @enderror" value="{{ old('bank_name') }}" placeholder="contoh: BCA, Mandiri, BRI">
                        @error('bank_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 mb-4">
                        <label class="form-label fw-semibold text-secondary small">NOMOR REKENING</label>
                        <input type="text" name="bank_account" class="form-control rounded-3 @error('bank_account') is-invalid @enderror" value="{{ old('bank_account') }}" placeholder="Masukkan nomor rekening">
                        @error('bank_account') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-navy py-2 rounded-3 fw-semibold shadow-sm">
                        <i class="bi bi-save-fill me-2"></i>Daftarkan Guru & Akun
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection