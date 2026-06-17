<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\MataPelajaran;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index()
    {
        // Ambil jadwal lengkap beserta relasi gurunya, siswanya, dan mapelnya
        $schedules = Schedule::with(['student', 'teacher', 'mataPelajaran'])
                             ->orderBy('day', 'asc')
                             ->paginate(10);
                             
        return view('admin.schedules.index', compact('schedules'));
    }

    public function create()
    {
        // Ambil data untuk dropdown di form
        $students = Student::where('status', 'aktif')->get();
        $teachers = Teacher::all();
        $mataPelajarans = MataPelajaran::orderBy('name', 'asc')->get();

        return view('admin.schedules.create', compact('students', 'teachers', 'mataPelajarans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id'        => 'required|exists:students,id',
            'teacher_id'        => 'required|exists:teachers,id',
            'mata_pelajaran_id' => 'required|exists:mata_pelajarans,id',
            'day'               => 'required|string',
            'start_time'        => 'required',
            'end_time'          => 'required|after:start_time',
        ]);

        // Cek Double Booking / Bentrok Jadwal Guru di hari dan jam yang sama
        $bentrokGuru = Schedule::where('teacher_id', $request->teacher_id)
            ->where('day', $request->day)
            ->where(function($query) use ($request) {
                $query->whereBetween('start_time', [$request->start_time, $request->end_time])
                      ->orWhereBetween('end_time', [$request->start_time, $request->end_time]);
            })->exists();

        if ($bentrokGuru) {
            return redirect()->back()->withInput()->with('error', 'Gagal! Guru yang bersangkutan sudah memiliki jadwal mengajar di jam tersebut.');
        }

        Schedule::create($request->all());

        return redirect()->route('admin.schedules.index')
                         ->with('success', 'Jadwal penugasan berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        $schedule = Schedule::findOrFail($id);
        $schedule->delete();

        return redirect()->route('admin.schedules.index')
                         ->with('success', 'Jadwal penugasan berhasil dihapus.');
    }
}