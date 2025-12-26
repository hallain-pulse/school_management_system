<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StudentAdmission;
use App\Models\Attendance;
use App\Models\TeacherDetail;
use App\Models\ClassDetailing;
use App\Models\TeacherAttendance;

class TeacherDashboardController extends Controller

{

// Work on github has started
//     public function index() (-------23 Oct , after login new teacher, forms was not opening )
//     {  
//         $user = auth()->user();
//         $teacher = \App\Models\TeacherDetail::where('user_id', $user->id)->first();
    
//         if (!$teacher) {
//             return view('teacher_dashboard', [
//                 'teacher' => null,
//                 'classes' => collect(),
//                 'subjects' => collect(),
//                 'students' => collect(),
//                 'attendanceSummary' => collect(),
//             ]);
//         }
    
//         // ✅ Fetch all assigned classes
//        // $classes = $teacher->classes()->with('schoolClass')->get();   (21 Oct)
//        // $classes = $teacher->classes()->with(['students', 'schoolClass'])->get(); (22 Oct)
//        $classes = $teacher->classes()->with(['schoolClass'])->get();
    
//         // ✅ Fetch all subjects assigned to this teacher
//         $subjects = $teacher->subjects()->with('classDetail')->get();

//         // 🚫 Don’t load students here
//         $students = collect();

    
//         // ✅ Get all students from all classes teacher teaches
//         $classIds = $classes->pluck('id');
//         $students = \App\Models\StudentAdmission::whereIn('class_id', $classIds)->get();
    
//         // ✅ Attendance Summary for current month
//         $month = now()->month;
//         $attendanceSummary = \App\Models\Attendance::whereIn('class_id', $classIds)
//             ->whereMonth('date', $month)
//             ->get()
//             ->groupBy('student_id');
    
//         // ✅ Return data to view
//         return view('teacher_dashboard', compact('teacher', 'classes', 'subjects', 'students', 'attendanceSummary'));
//     }
//     public function getStudentsByClass($classDetailId)
// {
//     // find class_detailing row and eager-load students
//     $classDetail = ClassDetailing::with(['students'])->findOrFail($classDetailId);

//     // $classDetail->students() must return StudentAdmission rows
//     $students = $classDetail->students ?? collect();

//     // return rendered partial (HTML)
//     return view('students-list', compact('students'))->render();
// }

public function index()
{
    $user = auth()->user();
    $teacher = \App\Models\TeacherDetail::where('user_id', $user->id)->first();

    // Determine teacher status
   
    // 🟡 Step 1: If teacher has not filled their profile yet
    if (!$teacher) {
        return view('teacher_dashboard', [
            'teacher' => null,
            'classes' => collect(),
            'subjects' => collect(),
            'students' => collect(),
            'attendanceSummary' => collect(),
            'showProfilePrompt' => true, // 🔸 this flag controls showing "fill your profile" message
            'teacherStatus' => null,     // No status yet
        ]);
    }

    $teacherStatus = $teacher->status; // 'accepted', 'under_review', 'rejected'

    // 🟢 Step 2: Once profile exists, load all related data normally
    $classes = $teacher->classes()->with(['schoolClass'])->get();
    $subjects = $teacher->subjects()->with('classDetail')->get();
    $students = collect();

    $classIds = $classes->pluck('id');
    $students = \App\Models\StudentAdmission::whereIn('class_id', $classIds)->get();

    $month = now()->month;
    $attendanceSummary = \App\Models\Attendance::whereIn('class_id', $classIds)
        ->whereMonth('date', $month)
        ->get()
        ->groupBy('student_id');

        // 🔹 Fetch teacher attendance records
    $attendances = TeacherAttendance::where('teacher_id', $teacher->id)
    ->orderBy('attendance_date', 'desc')
    ->get();

    return view('teacher_dashboard', compact(
        'teacher',
        'classes',
        'subjects',
        'students',
        'attendanceSummary',
        'attendances', // 🔹 pass this to blade
        'teacherStatus' // 🔹  blade will know teacher's status
    ));
}
    // 🔹 This method is used by your AJAX attendance form
    public function getStudentsByClass($classDetailId)
    {
        // find class_detailing row and eager-load students
        $classDetail = ClassDetailing::with(['students'])->findOrFail($classDetailId);

        // $classDetail->students() must return StudentAdmission rows
        $students = $classDetail->students ?? collect();

        // return rendered partial (HTML)
        return view('students-list', compact('students'))->render();
    }
}


