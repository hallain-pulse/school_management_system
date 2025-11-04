<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SubjectDetailing;
use App\Models\TeacherDetail;
use App\Models\ClassDetailing;
use App\Models\Department;
use App\Models\SchoolClass;


class SubjectDetailingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // make sure model names and column names match your DB
       // $classes = ClassDetailing::with('schoolClass:id,name')->get();
       $classes = SchoolClass::select('id', 'name')->get();
        $teachers = TeacherDetail::select('id','first_name','last_name')->get();
        $departments = Department::select('id','department')->get();

        // debug guard to help if they are empty
        // dd($classes->count(), $teachers->count());

        return view('subject', compact('classes', 'teachers','departments'));
        // If your blade file is resources/views/subjects/create.blade.php use:
        // return view('subjects.create', compact('classes','teachers'));
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
           
            'class_id'     => 'required|exists:classes_detailings,id',
            'teacher_id'   => 'required|exists:teachers_details,id',
            'subject_name' => 'required|string|max:255',
            'department_id'   => 'required|exists:departments,id',
            'category'     => 'nullable|string|max:255',
        ]);

        SubjectDetailing::create([
            'class_id' => $request->class_id,
            'teacher_id' => $request->teacher_id,
            'subject_name' => $request->subject_name,
            'category' => $request->category,
            'department_id' => $request->department_id, // ✅ save department
        ]);
    

        return redirect()->back()->with('success', 'Subject distribution saved successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
