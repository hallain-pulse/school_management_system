<?php

namespace App\Http\Controllers;
use App\Models\TeacherDetail;   // import model
use App\Models\ClassDetailing;
use App\Models\SchoolClass; 
use Illuminate\Http\Request;

class ClassDetailingController extends Controller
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
    $teachers = TeacherDetail::all(); // for teacher dropdown
    $schoolClasses = SchoolClass::all(); // fetch all classes dropdown
    return view('class', compact('teachers','schoolClasses'));
}

public function store(Request $request)
{
    // $request->validate([
    //     'class' => 'required|string|max:100',
    //     'class_strength' => 'nullable|integer',
    //     'teacher_id' => 'nullable|exists:teachers_details,id',
    // ]);

    // updated one below
    $request->validate([
        'school_class_id' => 'required|exists:school_classes,id',  // FK to school_classes
        'class_strength'  => 'nullable|integer',
        'teacher_id'      => 'nullable|exists:teachers_details,id', // FK to teacher_details
    ]);
    
    ClassDetailing::create($request->all());
    
    return redirect()->back()->with('success', 'Class added successfully!');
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
