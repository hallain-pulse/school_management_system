<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TeacherAttendance;
use Carbon\Carbon;

class TeacherAttendanceController extends Controller
{
    public function markAttendance(Request $request)
    {
        // 1. Validate incoming request — allow status and require lat/lng
        $request->validate([
            'status'    => 'required|in:present,absent,leave',
            'latitude'  => 'required|regex:/^-?\d+(\.\d+)?$/', // basic numeric check
            'longitude' => 'required|regex:/^-?\d+(\.\d+)?$/',
        ]);

        // 2. Ensure auth user and teacher profile exist
        $user = auth()->user();
        $teacher = $user?->teacherDetail;

        if (! $teacher) {
            return back()->with('error', 'Teacher profile not found. Please complete your profile.');
        }

        $today = Carbon::today();

        // 3. Prevent duplicate attendance for same day
        $already = TeacherAttendance::where('teacher_id', $teacher->id)
            ->whereDate('attendance_date', $today)
            ->first();

        if ($already) {
            return back()->with('error', 'You already marked attendance today.');
        }

        // 4. Create attendance row
        TeacherAttendance::create([
            'teacher_id'      => $teacher->id,
            'attendance_date' => $today,
            'status'          => $request->status,
            'latitude'        => $request->latitude,
            'longitude'       => $request->longitude,
        ]);

        return back()->with('success', 'Attendance marked successfully.');
    }

    public function teacherView()
    {
        $teacher = auth()->user()?->teacherDetail;

        if (! $teacher) {
            return redirect()->route('teacher-detail.create')->with('error', 'Please complete your teacher profile first.');
        }

        $attendances = $teacher->attendances()->orderBy('attendance_date', 'desc')->get();

        return view('teacher.attendance', compact('attendances'));
    }

    // public function adminView()
    // {
    //     $attendances = TeacherAttendance::with('teacher')->orderBy('attendance_date', 'desc')->get();
    //     return view('admin.teacher_attendance', compact('attendances'));
    // }

    public function monthlySummary($teacherId)
{
    $teacher = \App\Models\TeacherDetail::findOrFail($teacherId);

    $currentMonth = Carbon::now()->month;
    $currentYear = Carbon::now()->year;

    // Fetch current month attendance only
    $attendances = TeacherAttendance::where('teacher_id', $teacher->id)
        ->whereYear('attendance_date', $currentYear)
        ->whereMonth('attendance_date', $currentMonth)
        ->orderBy('attendance_date', 'asc')
        ->get();

        return view('admin_teacherAttendance', [
            'teacher' => $teacher,
            'attendances' => $attendances
        ]);
        
}

}
