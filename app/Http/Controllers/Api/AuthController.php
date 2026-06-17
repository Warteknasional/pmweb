<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // 1. Validasi input dari Mobile Kotlin
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // 2. Cari user berdasarkan email di database MySQL
        $user = User::where('email', $request->email)->first();

        // 3. Cek apakah user ada dan password-nya cocok
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Email atau password salah!'
            ], 401);
        }

        // 4. Inisialisasi ID profil spesifik berdasarkan role_id
        $student_id = null;
        $teacher_id = null;

        if ($user->role_id == 2) { // Role Guru
            $teacher = Teacher::where('user_id', $user->id)->first();
            $teacher_id = $teacher ? $teacher->id : null;
        } elseif ($user->role_id == 3) { // Role Siswa
            $student = Student::where('user_id', $user->id)->first();
            $student_id = $student ? $student->id : null;
        }

        // 5. Generate Token Akses Sanctum
        $token = $user->createToken('auth_token')->plainTextToken;

        // 6. Kembalikan data lengkap berbentuk JSON untuk diparsing Volley di Kotlin
        return response()->json([
            'status' => 'success',
            'message' => 'Login berhasil',
            'data' => [
                'token' => $token,
                'role_id' => (int) $user->role_id,
                'user_id' => $user->id,
                'student_id' => $student_id,
                'teacher_id' => $teacher_id,
                'name' => $user->name
            ]
        ], 200);
    }

    public function logout(Request $request)
    {
        // Hapus token yang sedang digunakan saat logout di mobile
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Berhasil logout'
        ], 200);
    }
}