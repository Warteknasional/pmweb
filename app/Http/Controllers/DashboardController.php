<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Teacher;
use App\Models\MataPelajaran;
use App\Models\Pengumuman;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Hitung total data secara dinamis dari database MySQL
        $totalStudents = Student::count();
        $totalTeachers = Teacher::count();
        $totalSubjects = MataPelajaran::count();
        $totalAnnouncements = Pengumuman::count();

        return view('admin.dashboard', compact(
            'totalStudents', 
            'totalTeachers', 
            'totalSubjects', 
            'totalAnnouncements'
        ));
    }
}