<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentDashboardController extends Controller

{
    public function index()
    {
        $user = auth()->user();

        // use the exact relationship name in your User model
        //$student = $user->studentDetail()->first() ?? null; (keep this 21 oct)
        $student = $user->studentDetail()
        ->with(['classDetail.schoolClass'])
        ->first();
        // each student belongs to one class; produce a collection to keep blade loops working
        $classes = $student ? collect([$student->classDetail]) : collect();

        // debug line (temporary) — uncomment to verify controller is executed:
        // dd(['controller student' => $student, 'classes' => $classes]);

        return view('student_dashboard', compact('student', 'classes'));
    }

    public function studentDashboard()
    {
        $student = auth()->user()->student; // current student
        $attendances = Attendance::where('student_id', $student->id)->get();
        $totalFine = $attendances->sum('fine_amount');

        return view('student_dashboard', compact('student', 'attendances', 'totalFine'));
    }
}

