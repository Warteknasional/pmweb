@extends('layouts.app')

@section('content')
<div class="container-fluid p-0">
    <div class="mb-4">
        <h3 class="fw-bold text-navy mb-1">Pusat Kendali Sistem</h3>
        <p class="text-muted small">Ringkasan aktivitas operasional dan statistik data bimbingan belajar AuBii.</p>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-3 bg-white h-100">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="rounded-3 p-3 me-3" style="background-color: rgba(46, 49, 146, 0.1); color: #2E3192;">
                        <i class="bi bi-people-fill fs-3"></i>
                    </div>
                    <div>
                        <h6 class="text-secondary small fw-bold mb-1">TOTAL SISWA</h6>
                        <h3 class="fw-bold m-0 text-navy">{{ $totalStudents }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-3 bg-white h-100">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="rounded-3 p-3 me-3" style="background-color: rgba(25, 135, 84, 0.1); color: #198754;">
                        <i class="bi bi-person-badge-fill fs-3"></i>
                    </div>
                    <div>
                        <h6 class="text-secondary small fw-bold mb-1">TOTAL GURU</h6>
                        <h3 class="fw-bold m-0 text-success">{{ $totalTeachers }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-3 bg-white h-100">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="rounded-3 p-3 me-3" style="background-color: rgba(253, 126, 20, 0.1); color: #fd7e14;">
                        <i class="bi bi-book-half fs-3"></i>
                    </div>
                    <div>
                        <h6 class="text-secondary small fw-bold mb-1">MATA PELAJARAN</h6>
                        <h3 class="fw-bold m-0" style="color: #fd7e14;">{{ $totalSubjects }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-3 bg-white h-100">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="rounded-3 p-3 me-3" style="background-color: rgba(220, 53, 69, 0.1); color: #dc3545;">
                        <i class="bi bi-megaphone-fill fs-3"></i>
                    </div>
                    <div>
                        <h6 class="text-secondary small fw-bold mb-1">PENGUMUMAN</h6>
                        <h3 class="fw-bold m-0 text-danger">{{ $totalAnnouncements }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-3 mb-4" style="background: linear-gradient(135deg, #2E3192 0%, #1b1d54 100%); color: white;">
        <div class="card-body p-5">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h2 class="fw-bold mb-2">Selamat Datang di Portal AuBii Hub!</h2>
                    <p class="m-0 text-white-50 opacity-75">Sistem ini mematangkan sinkronisasi data administrasi pendaftaran, jadwal kelas, dan kehadiran absensi berbasis QR Code secara terpusat.</p>
                </div>
                <div class="col-md-4 text-end d-none d-md-block">
                    <i class="bi bi-shield-check display-1 opacity-25"></i>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection