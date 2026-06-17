<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use Illuminate\Http\Request;

class ApiAttendanceController extends Controller
{
    public function store(Request $request)
    {
        // Validasi payload dari mobile
        $request->validate([
            'student_id'  => 'required|exists:students,id',
            'schedule_id' => 'required|exists:schedules,id',
        ]);

        // Cek antibom absen: Apakah siswa sudah absen di jadwal ini pada hari yang sama?
        $sudahAbsen = Attendance::where('student_id', $request->student_id)
                                ->where('schedule_id', $request->schedule_id)
                                ->whereDate('attendance_date', now()->toDateString())
                                ->first();

        if ($sudahAbsen) {
            return response()->json([
                'status' => 'error',
                'message' => 'Kamu sudah melakukan absensi pada jadwal ini hari ini!'
            ], 400);
        }

        // Simpan data ke tabel MySQL terpusat
        Attendance::create([
            'student_id'      => $request->student_id,
            'schedule_id'     => $request->schedule_id,
            'status'          => 'hadir',
            'attendance_date' => now()->toDateString(),
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Absensi berhasil dicatat! Selamat belajar.'
        ], 200);
    }
}