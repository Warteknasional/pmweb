@extends('layouts.app')

@section('content')
<div class="container-fluid p-0" style="max-width: 800px; margin: 0 auto;">
    <div class="mb-4">
        <a href="{{ route('admin.schedules.index') }}" class="btn btn-sm btn-link text-secondary p-0 text-decoration-none">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
        </a>
        <h3 class="fw-bold text-navy mt-2">Buat Plot Jadwal Baru</h3>
        <p class="text-muted small">Hubungkan instruktur, siswa, dan waktu belajar dalam satu penugasan resmi.</p>
    </div>

    @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-4">
            <form action="{{ route('admin.schedules.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold text-secondary small">MATA PELAJARAN</label>
                    <select name="mata_pelajaran_id" class="form-select rounded-3 @error('mata_pelajaran_id') is-invalid @enderror" required>
                        <option value="" selected disabled>-- Pilih Mata Pelajaran --</option>
                        @foreach($mataPelajarans as $mapel)
                            <option value="{{ $mapel->id }}" {{ old('mata_pelajaran_id') == $mapel->id ? 'selected' : '' }}>{{ $mapel->name }}</option>
                        @endforeach
                    </select>
                    @error('mata_pelajaran_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold text-secondary small">GURU PENDAMPING</label>
                        <select name="teacher_id" class="form-select rounded-3 @error('teacher_id') is-invalid @enderror" required>
                            <option value="" selected disabled>-- Pilih Guru --</option>
                            @foreach($teachers as $guru)
                                <option value="{{ $guru->id }}" {{ old('teacher_id') == $guru->id ? 'selected' : '' }}>{{ $guru->name }}</option>
                            @endforeach
                        </select>
                        @error('teacher_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold text-secondary small">SISWA BIMBINGAN</label>
                        <select name="student_id" class="form-select rounded-3 @error('student_id') is-invalid @enderror" required>
                            <option value="" selected disabled>-- Pilih Siswa --</option>
                            @foreach($students as $siswa)
                                <option value="{{ $siswa->id }}" {{ old('student_id') == $siswa->id ? 'selected' : '' }}>{{ $siswa->name }}</option>
                            @endforeach
                        </select>
                        @error('student_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold text-secondary small">HARI BELAJAR</label>
                    <select name="day" class="form-select rounded-3 @error('day') is-invalid @enderror" required>
                        <option value="" selected disabled>-- Pilih Hari --</option>
                        <option value="senin" {{ old('day') == 'senin' ? 'selected' : '' }}>Senin</option>
                        <option value="selasa" {{ old('day') == 'selasa' ? 'selected' : '' }}>Selasa</option>
                        <option value="rabu" {{ old('day') == 'rabu' ? 'selected' : '' }}>Rabu</option>
                        <option value="kamis" {{ old('day') == 'kamis' ? 'selected' : '' }}>Kamis</option>
                        <option value="jumat" {{ old('day') == 'jumat' ? 'selected' : '' }}>Jumat</option>
                        <option value="sabtu" {{ old('day') == 'sabtu' ? 'selected' : '' }}>Sabtu</option>
                        <option value="minggu" {{ old('day') == 'minggu' ? 'selected' : '' }}>Minggu</option>
                    </select>
                    @error('day') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="form-label fw-semibold text-secondary small">JAM MULAI</label>
                        <input type="time" name="start_time" class="form-control rounded-3 @error('start_time') is-invalid @enderror" value="{{ old('start_time') }}" required>
                        @error('start_time') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6 mb-4">
                        <label class="form-label fw-semibold text-secondary small">JAM SELESAI</label>
                        <input type="time" name="end_time" class="form-control rounded-3 @error('end_time') is-invalid @enderror" value="{{ old('end_time') }}" required>
                        @error('end_time') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-navy py-2 rounded-3 fw-semibold shadow-sm">
                        <i class="bi bi-calendar-plus me-2"></i>Simpan dan Plot Jadwal
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection