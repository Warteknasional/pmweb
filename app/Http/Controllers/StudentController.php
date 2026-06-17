<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\User;
use App\Models\WaliMurid;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class StudentController extends Controller
{
    public function index()
    {
        // Ambil data siswa beserta relasi user (email) dan wali murid
        $students = Student::with(['user', 'waliMurid'])->paginate(10);
        return view('admin.students.index', compact('students'));
    }

    public function create()
    {
        return view('admin.students.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max|255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'wali_name' => 'required|string|max:255',
            'wali_phone' => 'required|string|max:20',
        ]);

        // Menggunakan Database Transaction agar jika salah satu tabel error, semua dibatalkan (Aman!)
        DB::transaction(function () use ($request) {
            // 1. Buat akun login di tabel users
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role_id' => 3, // Role 3 = Siswa
            ]);

            // 2. Buat data orang tua di tabel wali_murids
            $wali = WaliMurid::create([
                'name' => $request->wali_name,
                'phone' => $request->wali_phone,
            ]);

            // 3. Hubungkan semuanya ke tabel students
            Student::create([
                'user_id' => $user->id,
                'wali_murid_id' => $wali->id,
                'name' => $request->name,
                'status' => 'aktif',
            ]);
        });

        return redirect()->route('admin.students.index')
                         ->with('success', 'Data Siswa baru berhasil didaftarkan!');
    }

    public function destroy($id)
    {
        $student = Student::findOrFail($id);
        
        // Cari user terkait untuk dihapus (karena cascade, tabel student & wali ikut terhapus otomatis)
        $user = User::findOrFail($student->user_id);
        $user->delete();

        return redirect()->route('admin.students.index')
                         ->with('success', 'Data siswa berhasil dihapus dari sistem.');
    }
}