<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use Illuminate\Http\Request;

class ApiScheduleController extends Controller
{
    public function getJadwal(Request $request)
    {
        $user = $request->user(); // Mengambil data user yang sedang login dari token

        // Jika Role adalah GURU (role_id = 2)
        if ($user->role_id == 2) {
            $schedules = Schedule::with(['student', 'mataPelajaran'])
                ->whereHas('teacher', function($query) use ($user) {
                    $query->where('user_id', $user->id);
                })
                ->get()
                ->map(function ($item) {
                    return [
                        'schedule_id' => $item->id,
                        'day' => $item->day,
                        'start_time' => $item->start_time,
                        'end_time' => $item->end_time,
                        'student_name' => $item->student->name,
                        'subject_name' => $item->mataPelajaran->name,
                    ];
                });

            return response()->json($schedules, 200);
        }

        // Jika Role adalah SISWA (role_id = 3)
        if ($user->role_id == 3) {
            $schedules = Schedule::with(['teacher', 'mataPelajaran'])
                ->whereHas('student', function($query) use ($user) {
                    $query->where('user_id', $user->id);
                })
                ->get()
                ->map(function ($item) {
                    return [
                        'schedule_id' => $item->id,
                        'day' => $item->day,
                        'start_time' => $item->start_time,
                        'end_time' => $item->end_time,
                        'teacher_name' => $item->teacher->name,
                        'subject_name' => $item->mataPelajaran->name,
                    ];
                });

            return response()->json($schedules, 200);
        }

        return response()->json(['message' => 'Role tidak dikenali'], 403);
    }
}