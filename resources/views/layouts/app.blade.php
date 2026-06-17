<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AuBii Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8f9fa;
        }
        .sidebar {
            background-color: #2E3192;
            min-height: 100vh;
            color: white;
        }
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.75);
            font-weight: 500;
            padding: 12px 20px;
            border-radius: 8px;
            margin-bottom: 5px;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            color: white;
            background-color: rgba(255, 255, 255, 0.1);
        }
        .text-navy {
            color: #2E3192;
        }
        .btn-navy {
            background-color: #2E3192;
            color: white;
        }
        .btn-navy:hover {
            background-color: #1e2066;
            color: white;
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-3 col-lg-2 px-0 sidebar position-fixed d-none d-md-block shadow">
            <div class="p-4">
                <h4 class="fw-bold m-0 text-white"><i class="bi bi-gradient me-2"></i>AuBii Hub</h4>
                <small class="text-white-50">Learning Center</small>
            </div>
            <div class="px-3 mt-3">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('admin/dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                        <i class="bi bi-speedometer2 me-2"></i> Dashboard
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('admin/schedules*') ? 'active' : '' }}" href="{{ route('admin.schedules.index') }}">
                        <i class="bi bi-calendar3 me-2"></i> Penugasan Jadwal
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('admin/students*') ? 'active' : '' }}" href="{{ route('admin.students.index') }}">
                        <i class="bi bi-people me-2"></i> Data Siswa
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('admin/teachers*') ? 'active' : '' }}" href="{{ route('admin.teachers.index') }}">
                        <i class="bi bi-person-badge me-2"></i> Data Guru
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('admin/pengumumans*') ? 'active' : '' }}" href="{{ route('admin.pengumumans.index') }}">
                        <i class="bi bi-megaphone me-2"></i> Pengumuman
                    </a>
                </li>
            </ul>
        </div>
        </div>

        <div class="col-md-9 ms-sm-auto col-lg-10 px-md-4" style="margin-left: auto; padding-top: 20px;">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4 border-bottom bg-white p-3 rounded-3 shadow-sm">
                <h6 class="m-0 fw-semibold text-secondary">Selamat Datang, <span class="text-navy font-bold">Admin</span></h6>
                <button class="btn btn-sm btn-outline-danger rounded-3"><i class="bi bi-box-arrow-right me-1"></i> Keluar</button>
            </div>

            @yield('content')
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@2.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>