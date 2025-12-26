<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attendance;
use App\Models\StudentAdmission;
use App\Models\ClassDetailing;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    /**
     * ✅ Store or update attendance for all students of a class
     */
    public function markAttendance(Request $request)
    {
        $request->validate([
            'class_id' => 'required|exists:school_classes,id',
            'attendance' => 'required|array',
        ]);

        $classId = $request->class_id;
        $date = $request->date ?? now()->toDateString();

        foreach ($request->attendance as $studentId => $status) {
            // fine calculation rule
            $fine = 0;
            if ($status === 'absent') {
                $fine = 1000;
            } elseif ($status === 'late') {
                $fine = 500;
            }

            Attendance::updateOrCreate(
                [
                    'student_id' => $studentId,
                    'class_id'   => $classId,
                    'date'       => $date,
                ],
                [
                    'status'      => $status,
                    'fine_amount' => $fine,
                ]
            );
        }

        return redirect()->back()->with('success', 'Attendance marked successfully!');
    }

    // /** (22 Oct)
    //  * 📊 Show attendance summary for the admin or teacher
    //  * Displays total absents, fines, and attendance record for a given class.
    //  */
    // public function summary($class_id)
    // {
    //     $class = ClassDetailing::with('schoolClass')->findOrFail($class_id);

    //     // get attendance for current month
    //     $monthStart = Carbon::now()->startOfMonth();
    //     $monthEnd = Carbon::now()->endOfMonth();

    //     $attendanceRecords = Attendance::with('studentAttendance')
    //         ->where('class_id', $class_id)
    //         ->whereBetween('date', [$monthStart, $monthEnd])
    //         ->get();

    //     // group by student
    //     $summary = $attendanceRecords
    //         ->groupBy('student_id')
    //         ->map(function ($records) {
    //             $totalAbsent = $records->where('status', 'absent')->count();
    //             $totalLate = $records->where('status', 'late')->count();
    //             $fine = $records->sum('fine_amount');

    //             return [
    //                 'student' => $records->first()->studentAttendance,
    //                 'total_absent' => $totalAbsent,
    //                 'total_late' => $totalLate,
    //                 'fine' => $fine,
    //             ];
    //         });

    //     return view('attendance.summary', compact('class', 'summary'));
    // }


    // public function summary($classId)
    // {
    //     $class = ClassDetailing::with('schoolClass')->findOrFail($classId);
    //     $month = now()->month;
    
    //     $students = StudentAdmission::where('class_id', $schoolClassId)->get();
    
    //     $attendanceSummary = Attendance::where('class_id', $classId)
    //         ->whereMonth('date', $month)
    //         ->get()
    //         ->groupBy('student_id');
    
    //     return view('teacher.partials.summary', compact('students', 'attendanceSummary', 'class'));
    // }
    public function summary($classId)
{
    $class = ClassDetailing::with('schoolClass')->findOrFail($classId);
    $students = StudentAdmission::where('class_id', $classId)->get();

    $summary = collect();

    foreach ($students as $student) {
        $records = Attendance::where('student_id', $student->id)->get();
        $summary->push([
            'student' => $student,
            'total_absent' => $records->where('status', 'absent')->count(),
            'total_late' => $records->where('status', 'late')->count(),
            'fine' => $records->sum('fine_amount'),
        ]);
    }

    // ✅ Return only table rows partial
    return view('summary', compact('summary'))->render();
}



    
}
