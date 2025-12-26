<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StudentAdmission;
use App\Models\ClassDetailing;
use App\Models\SchoolClass;


class StudentAdmissionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        // {-----Mine older one 31 oct}
        // // eager load class relation to avoid N+1 queries
        // $students = StudentAdmission::with('classDetail')->get();

        // $status = $request->query('status');   // e.g., "accepted", "rejected", etc.

        // $query = StudentAdmission::query();    // start with base query
    
        // if ($status) {
        //     $query->where('status', $status);  // filter only if status is given
        // }
        // // for search bar
        // if ($search = $request->input('search')) {
        //     $query->where(function($q) use ($search) {
        //         $q->where('student_firstName', 'like', "%{$search}%")
        //           ->orWhere('student_lastName', 'like', "%{$search}%");
        //     });
        // }
    
        // $students = $query->get();
        // // pass data to blade
        // return view('indexStudent', compact('students', 'status'));

        // {-----after detailed study got the cleaner version incl pagination 31 oct}

       // / optional validation
    $request->validate([
        'status' => 'nullable|string',
        'search' => 'nullable|string|max:100',
    ]);

    $status = $request->query('status');
    $search = $request->query('search');

    $students = StudentAdmission::query()
    ->with('classDetail.schoolClass')
        ->select('id', 'student_firstName', 'student_lastName', 'class_id', 'status', 'created_at')
        ->when($status, fn($q, $status) => $q->where('status', $status))
        ->when($search, fn($q, $search) =>
            $q->where(function($sub) use ($search) {
                $sub->where('student_firstName', 'like', "%{$search}%")
                    ->orWhere('student_lastName', 'like', "%{$search}%");
            })
        )
        ->orderBy('created_at', 'desc')
        ->paginate(4) // 👈 only 4 records per page
        ->withQueryString(); // 👈 keeps search & filters on next pages

    return view('indexStudent', [
        'students' => $students,
        'status'   => $status,
        'search'   => $search,
    ]);
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // make sure model names and column names match your DB
        $classes = SchoolClass::select('id', 'name')->get();
       

        // debug guard to help if they are empty
        // dd($classes->count(), $teachers->count());

        return view('addStudent', compact('classes'));
    }
    /**
     * Store a newly created resource in storage.
     */
    public function addStudents(Request $request)
    {
       // dd($request->all());
        // ✅ Step 1: Validation
        $validated = $request->validate([
            // Student Info
            'student_firstName'   => 'required|string|max:255',
            'student_lastName'    => 'required|string|max:255',
            'student_email'       => 'nullable|email',
            'student_dob'         => 'required|date',
            'student_gender'      => 'required|string',
            'class_id'            => 'required|integer',
            'student_postal_address' => 'required|string',
            'student_postal_code' => 'nullable|string|max:50',
            'student_district'    => 'nullable|string|max:100',
            'student_province'    => 'required|string|max:100',

            // Files
            'profile_image'       => 'required|file|mimes:jpg,jpeg,png|max:2048',
            'certificate'         => 'required|file|mimes:pdf,jpg,jpeg,png|max:4096',

            // Parent / Guardian Info
            'parent_first_name'   => 'nullable|string|max:255',
            'parent_last_name'    => 'nullable|string|max:255',
            'cnic'                => 'nullable|string|max:20',
            'parents_alive'       => 'nullable|boolean',
            'relationship'        => 'nullable|string|max:100',

            // Guardian
            'guardian_first_name'     => 'nullable|string|max:255',
            'guardian_last_name'      => 'nullable|string|max:255',
            'guardian_relation_detail'=> 'nullable|string|max:255',
            'guardian_cnic'           => 'nullable|string|max:20',

            // Contact
            'parent_contact'      => 'nullable|string|max:20',
            'parent_email'        => 'nullable|email',

            // Terms
            'terms'               => 'required|boolean',
        ]);

        // ✅ Step 2: Handle file uploads
        if ($request->hasFile('profile_image')) {
            $validated['profile_image'] = $request->file('profile_image')->store('uploads/students', 'public');
        }

        if ($request->hasFile('certificate')) {
            $validated['certificate'] = $request->file('certificate')->store('uploads/certificates', 'public');
        }

        // ✅ Step 3: Save into DB
       //$students= StudentAdmission::create($validated);
       $student = auth()->user()->studentDetail()->create($validated);

        // ✅ Step 4: Redirect with success message
       // return redirect()->back()->with('success', 'Student admission submitted successfully!');
       return redirect()->route('student.dashboard')->with('success', 'Student details stored successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        // Eager load the classDetail for a single student
        $students = StudentAdmission::with('classDetail')->findOrFail($id);

        return view('viewStudent', compact('students'));
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
{
    $student = StudentAdmission::findOrFail($id);
    //$classes = ClassDetailing::select('id', 'class')->orderBy('class')->get();
    $classes = ClassDetailing::with('schoolClass:id,name')->get();


    return view('editStudent', compact('student', 'classes'));
}


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
{
    // Find the student
    $student = StudentAdmission::findOrFail($id);

    // Validation
    $validated = $request->validate([
        // Student Info
        'student_firstName'   => 'required|string|max:255',
        'student_lastName'    => 'required|string|max:255',
        'student_email'       => 'nullable|email',
        'student_dob'         => 'required|date',
        'student_gender'      => 'required|string',
        'class_id'            => 'required|integer',
        'student_postal_address' => 'required|string',
        'student_postal_code' => 'nullable|string|max:50',
        'student_district'    => 'nullable|string|max:100',
        'student_province'    => 'required|string|max:100',

        // Files
        'profile_image'       => 'nullable|file|mimes:jpg,jpeg,png|max:2048',
        'certificate'         => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:4096',

        // Parent / Guardian Info
        'parent_first_name'   => 'nullable|string|max:255',
        'parent_last_name'    => 'nullable|string|max:255',
        'cnic'                => 'nullable|string|max:20',
        'parents_alive'       => 'nullable|boolean',
        'relationship'        => 'nullable|string|max:100',

        'guardian_first_name'     => 'nullable|string|max:255',
        'guardian_last_name'      => 'nullable|string|max:255',
        'guardian_relation_detail'=> 'nullable|string|max:255',
        'guardian_cnic'           => 'nullable|string|max:20',

        'parent_contact'      => 'nullable|string|max:20',
        'parent_email'        => 'nullable|email',

        // Terms (optional in update)
        'terms'               => 'sometimes|boolean',
    ]);

    // Handle profile image
    if ($request->hasFile('profile_image')) {
        // Delete old image if exists
        if ($student->profile_image && \Storage::disk('public')->exists($student->profile_image)) {
            \Storage::disk('public')->delete($student->profile_image);
        }
        $validated['profile_image'] = $request->file('profile_image')->store('uploads/students', 'public');
    } else {
        // Keep old image
        $validated['profile_image'] = $student->profile_image;
    }

    // Handle certificate
    if ($request->hasFile('certificate')) {
        if ($student->certificate && \Storage::disk('public')->exists($student->certificate)) {
            \Storage::disk('public')->delete($student->certificate);
        }
        $validated['certificate'] = $request->file('certificate')->store('uploads/certificates', 'public');
    } else {
        $validated['certificate'] = $student->certificate;
    }

    // Update student
    $student->update($validated);

   // 
//    return redirect()->route('student.dashboard', $student->id)
//                      ->with('success', 'Student details updated successfully!');
// return redirect()->route('students.index') (23 Oct----- mentioning separate update for student and admin redirect below)
//                  ->with('success', 'Student details updated successfully!');
if (auth()->user()->role === 'admin') {
    // if admin updated student
    return redirect()->route('students.index')->with('success', 'Student updated successfully!');
} else {
    // if student updated own profile
    return redirect()->route('student.dashboard')->with('success', 'Profile updated successfully!');
}


}


    /**
     * Remove the specified resource from storage.
     */
    /**
 * Remove the specified student from storage.
 */
public function destroy($id)
{
    $student = StudentAdmission::findOrFail($id);

    // Delete profile image if exists
    if ($student->profile_image && \Storage::disk('public')->exists($student->profile_image)) {
        \Storage::disk('public')->delete($student->profile_image);
    }

    // Delete certificate if exists
    if ($student->certificate && \Storage::disk('public')->exists($student->certificate)) {
        \Storage::disk('public')->delete($student->certificate);
    }

    // Delete the student record
    $student->delete();

    return redirect()->route('students.index')
                     ->with('success', 'Student deleted successfully!');
}


// for student auth
public function myStudentProfile()
    {
        $student = auth()->user()->studentDetail;
    
        if (!$student) {
            // No record yet → admission form (create)
            return redirect()->route('student-detail.create');
        }
    
        // Already exists → go to edit
        return redirect()->route('student-detail.edit', $student->id);
    }

    public function updateStatus(Request $request, StudentAdmission $student)
    {
        $request->validate([
            'status' => 'required|in:under_review,accepted,rejected',
            'reasonOfRejection' => 'nullable|string|max:250'
        ]);
    
        $student->status = $request->status;
        $student->save();

        if ($request->status === 'rejected') {
            $student->reasonOfRejection = $request->reasonOfRejection;
        } else {
            $student->reasonOfRejection = null;
        }
    
        return redirect()->back()->with('success', 'Student status updated successfully!');
    } 
}
