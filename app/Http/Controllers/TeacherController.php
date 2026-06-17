<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class TeacherController extends Controller
{
    public function index()
    {
        // Mengambil data guru beserta email akun login dari tabel users
        $teachers = Teacher::with('user')->paginate(10);
        return view('admin.teachers.index', compact('teachers'));
    }

    public function create()
    {
        return view('admin.teachers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'         => 'required|string|max:255',
            'email'        => 'required|email|unique:users,email',
            'password'     => 'required|min:6',
            'phone'        => 'required|string|max:20|unique:teachers,phone',
            'bank_name'    => 'nullable|string|max:50',
            'bank_account' => 'nullable|string|max:50',
            'base_salary'  => 'required|numeric|min:0',
        ]);

        // Transaction aman untuk multiple insert tabel berelasi
        DB::transaction(function () use ($request) {
            // 1. Buat akun login guru di tabel users
            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => Hash::make($request->password),
                'role_id'  => 2, // Role 2 = Guru
            ]);

            // 2. Simpan profil detail guru di tabel teachers
            Teacher::create([
                'user_id'      => $user->id,
                'name'         => $request->name,
                'phone'        => $request->phone,
                'bank_name'    => $request->bank_name,
                'bank_account' => $request->bank_account,
                'base_salary'  => $request->base_salary,
            ]);
        });

        return redirect()->route('admin.teachers.index')
                         ->with('success', 'Data Guru baru berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        $teacher = Teacher::findOrFail($id);
        
        // Hapus user terkait (Cascade akan otomatis membersihkan record di tabel teachers)
        $user = User::findOrFail($teacher->user_id);
        $user->delete();

        return redirect()->route('admin.teachers.index')
                         ->with('success', 'Data guru berhasil dihapus dari sistem.');
    }
}