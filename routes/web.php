<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\PengumumanController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. Halaman Utama Otomatis Redirect ke Dashboard Admin
Route::get('/', function () {
    return redirect()->route('admin.dashboard');
});

// 2. KELOMPOK RUTE WEB ADMIN AUBII (100% SINKRON DENGAN SIDEBAR)
Route::prefix('admin')->name('admin.')->group(function () {
    
    // Halaman Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // CRUD Penugasan Jadwal
    Route::resource('schedules', ScheduleController::class);
    
    // CRUD Data Siswa
    Route::resource('students', StudentController::class);
    
    // CRUD Data Guru
    Route::resource('teachers', TeacherController::class);
    
    // CRUD Pengumuman (Menggunakan 'pengumumans' agar klop dengan route:list jamak)
    Route::resource('pengumumans', PengumumanController::class);
    
});