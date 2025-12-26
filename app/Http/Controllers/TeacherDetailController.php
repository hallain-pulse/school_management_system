<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Barryvdh\DomPDF\Facade\Pdf;


use App\Models\TeacherDetail;
use App\Models\TeacherQualification;
use App\Models\Degree;
use App\Models\SubjectDetailing;
use App\Models\ExperienceDetail;


class TeacherDetailController extends Controller
{
    /**
     * Display a listing of the resource.
     */

     //{{----- below commneted is the intial index for teacher controller-----}}
    // public function index()
    // {
    //     $teachers = TeacherDetail::with([
    //         'subjects.classDetail',
    //         'subjects.department',
    //         'qualifications.degree'
    //     ])->get();
        
        
    //     return view('indexTeacher', compact('teachers'));
    // }
    public function index(Request $request)
{
    $status = $request->query('status'); // 'pending', 'accepted', 'rejected' or null

    $query = TeacherDetail::with([
        'subjects.classDetail',
        'subjects.department',
        'qualifications.degree',
        //'classDetail.schoolClass' change it like if fails 5 nov
        'allocatedClasses.schoolClass'
    ]);

    if ($status) {
        $query->where('status', $status);
    }
    // for search bar
    if ($search = $request->input('search')) {
        $query->where(function($q) use ($search) {
            $q->where('first_name', 'like', "%{$search}%")
              ->orWhere('last_name', 'like', "%{$search}%");
        });
    }
    $teachers = $query->get();


    

    return view('indexTeacher', compact('teachers', 'status'));
}


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $degrees = Degree::all();   // fetch seeded degrees
        return view('teachers', compact('degrees'));

        if (auth()->check() && auth()->user()->role && auth()->user()->role->name === 'admin') {
            return redirect()->route('teachers.index')
                             ->with('error', 'Admins cannot add teachers manually.');
        }
    
        return view('indexTeacher'); // your original view for teacher creation
    
    }

    /**
     * Store a newly created resource in storage.
     */
    public function addTeacher(Request $request)
    {
      // 1️⃣ Validate incoming request
    
      //  return redirect()->route('teacher.dashboard')->with('success', 'Teacher details stored successfully!');

       // dd($request->all());

    //     $validator = Validator::make($request->all(), [
    //         'profile_image' => 'nullable|file|mimes:jpg,jpeg,png,gif|max:2048', // handle file upload separately if needed
    //         'first_name' => 'required|string|max:100',
    //         'last_name' => 'required|string|max:100',
    //         'dob' => 'nullable|date',
    //         'cnic' => 'nullable|string|max:20',
    //         'email' => 'required|email|unique:teachers_details,email',
    //         'gender' => 'required|string',
    //         'available_from' => 'nullable|date',

    //         // Skills & subjects
    //         'skills' => 'nullable|array',
    //         'subjects_you_can_teach' => 'nullable|array',

    //         // Academic
    //         'degrees' => 'nullable|array',
    //         'degrees.*' => 'nullable|string|max:255',

    //         'academic_from_dates' => 'nullable|array',
    //         'academic_from_dates.*' => 'nullable|date',

    //         'academic_to_dates' => 'nullable|array',
    //         'academic_to_dates.*' => 'nullable|date',
    //         'major_subjects' => 'nullable|array',
    //         'institutions' => 'nullable|array',
    //         'grades' => 'nullable|array',

    //         // Experience
    //         'organizations' => 'nullable|array',
    //         'organizations.*' => 'nullable|string|max:255',
    //         'titles' => 'nullable|array',
    //         'experience_from_dates' => 'nullable|array',
    //         'experience_from_dates.*' => 'nullable|date',
    //         'experience_to_dates' => 'nullable|array',
    //         'experience_to_dates.*' => 'nullable|date',
    //         'certificates' => 'required|array',
    //         'certificates.*' => 'file|mimes:pdf,jpg,jpeg,png|max:4096',

    //         'status' => 'nullable|in:under_review,accepted,rejected',
    //         'reasonOfRejection' => 'nullable|string|max:250',
    //         'classSection' => 'nullable|string|max:50',
    //     ]);

    
    //        if ($validator->fails()) {
    //         dd('Validation failed', $validator->errors()->toArray());
    //     }
    
    //     $validated = $validator->validated();
    //     dd('Validation passed', $validated);
    // // }
        // // 🔹 Debug incoming form data
        // dd($request->all());

        // // 🔹 Validation (arrays for multi-input fields)
 //  (25 Oct temporarily-------)    
 
 
     $validated = $request->validate([
         'profile_image' => 'nullable|file|mimes:jpg,jpeg,png,gif|max:2048',
         'first_name' => 'required|string|max:100',
         'last_name' => 'required|string|max:100',
         'dob' => 'nullable|date',
         'cnic' => 'nullable|string|max:20',
         'email' => [
             'required',
             'email',
             'regex:/^[a-zA-Z0-9._%+-]+@(gmail\.com|yahoo\.com|pk\.co)$/i',
             'unique:teachers_details,email',
         ],
         'gender' => 'required|string',
         'available_from' => 'nullable|date',
         'skills' => 'nullable',
         'subjects_you_can_teach' => 'nullable|array',
         'subjects_you_can_teach.*' => 'nullable|string|max:255',
         'degree_id' => 'nullable|array',
         'degree_id.*' => 'nullable|string|max:255',
         'academic_from_dates' => 'nullable|array',
         'academic_from_dates.*' => 'nullable|date',
         'academic_to_dates' => 'nullable|array',
         'academic_to_dates.*' => 'nullable|date',
         'major_subjects' => 'nullable|array',
         'major_subjects.*' => 'nullable|string|max:255',
         'institutions' => 'nullable|array',
         'institutions.*' => 'nullable|string|max:255',
         'grades' => 'nullable|array',
         'grades.*' => 'nullable|string|max:255',
         'organizations' => 'nullable|array',
         'organizations.*' => 'nullable|string|max:255',
         'titles' => 'nullable|array',
         'titles.*' => 'nullable|string|max:255',
         'experience_from_dates' => 'nullable|array',
         'experience_from_dates.*' => 'nullable|date',
         'experience_to_dates' => 'nullable|array',
         'experience_to_dates.*' => 'nullable|date',
         'certificates' => 'nullable|array',
         'certificates.*' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:4096',
         'status' => 'nullable|in:under_review,accepted,rejected',
         'reasonOfRejection' => 'nullable|string|max:250',
         'classSection' => 'nullable|string|max:50',
     ]);
 
     // ✅ Handle profile image
     if ($request->hasFile('profile_image')) {
         $validated['profile_image'] = $request->file('profile_image')->store('uploads/teachers', 'public');
     }
 
     // ✅ Handle certificates
     if ($request->hasFile('certificates')) {
         $paths = [];
         foreach ($request->file('certificates') as $file) {
             $paths[] = $file->store('uploads/certificates', 'public');
         }
         $validated['certificates'] = $paths;
     }
 
     // ✅ Identify the user or create if admin
     if (auth()->check()) {
         $user = auth()->user();
 
         if ($user->role_id == 1) { // admin adding teacher
             $user = User::firstOrCreate(
                 ['email' => $validated['email']],
                 [
                     'name' => $validated['first_name'].' '.$validated['last_name'],
                     'password' => bcrypt(Str::random(8)),
                     'role_id' => 2,
                 ]
             );
         }
     } else {
         return back()->withErrors('You must be logged in to add teacher details.');
     }
 
   // ✅ Create or find the teacher by user ID
// $teacher = TeacherDetail::firstOrNew(['user_id' => $user->id]);

// // ✅ Fill with validated fields
// $teacher->fill($validated);

// // Force skills to always be an array
// $skillsInput = $request->input('skills');
// if (is_string($skillsInput)) {
//     $skillsInput = $skillsInput ? explode(',', $skillsInput) : [];
// }
// $teacher->skills = $skillsInput; // mutator handles imploding
// $teacher->subjects_you_can_teach = $request->input('subjects_you_can_teach');

// // ✅ Save the teacher
// $teacher->save();

// Create or find the teacher
$teacher = TeacherDetail::firstOrNew(['user_id' => $user->id]);

// Fill validated fields (except skills/subjects)
$fillData = $validated;
unset($fillData['skills'], $fillData['subjects_you_can_teach']);
$teacher->fill($fillData);

// Handle skills (string from hidden input)
$skillsInput = $request->input('skills'); // e.g. "Math,Science"
if (is_string($skillsInput)) {
    $skillsInput = $skillsInput ? explode(',', $skillsInput) : [];
}
$teacher->skills = $skillsInput; // mutator handles imploding

// Handle subjects_you_can_teach (array from checkboxes)
$teacher->subjects_you_can_teach = $request->input('subjects_you_can_teach', []);

// Save teacher
$teacher->save();



    
     // ✅ Save qualifications
     if (!empty($request->degree_id)) {
         foreach ($request->degree_id as $i => $degreeId) {
             if (trim($degreeId) == '') continue;
 
             \App\Models\TeacherQualification::create([
                 'teacher_id' => $teacher->id,
                 'degree_id' => $degreeId,
                 'academic_from_dates' => $request->academic_from_dates[$i] ?? null,
                 'academic_to_dates' => $request->academic_to_dates[$i] ?? null,
                 'institutions' => $request->institutions[$i] ?? null,
                 'major_subjects' => $request->major_subjects[$i] ?? null,
                 'grades' => $request->grades[$i] ?? null,
             ]);
         }
     }
 
     // ✅ Save experiences
     if (!empty($request->organizations)) {
         foreach ($request->organizations as $i => $org) {
             $certificatePath = null;
             if (!empty($request->file('certificates')[$i])) {
                 $certificatePath = $request->file('certificates')[$i]->store('uploads/certificates', 'public');
             }
 
             \App\Models\ExperienceDetail::create([
                 'teacher_id' => $teacher->id,
                 'organizations' => $org,
                 'titles' => $request->titles[$i] ?? null,
                 'experience_from_dates' => $request->experience_from_dates[$i] ?? null,
                 'experience_to_dates' => $request->experience_to_dates[$i] ?? null,
                 'certificates' => $certificatePath ?? '',
             ]);
         }
     }
 
     return redirect()->route('teacher.dashboard')->with('success', 'Teacher saved successfully!');
 }
 
    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        // Fetch teacher with relationships (24 Oct)
        // $teacher = TeacherDetail::with([
        //     'qualifications',   // teacher_qualifications
        //     'experiences', // teacher_experiences
        //     'classDetails.schoolClass', // <-- NEW (classes assigned)
        // ])->findOrFail($id);
        $teacher = TeacherDetail::with([
            'qualifications',
            'experiences',
            'classes.schoolClass',
        ])->findOrFail($id);
        

      
    

        return view('viewTeacher', compact('teacher'));
    }

    /**
     * Show the form for editing the specified resource.ss
     */
    public function edit($id)
{
    $teacher = TeacherDetail::with(['qualifications', 'experiences'])->findOrFail($id);
    //dd($teacher->experiences); 
    $degrees = Degree::all();

    return view('editTeacher', compact('teacher', 'degrees'));
}


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
{
    $teacher = TeacherDetail::findOrFail($id);

    $validated = $request->validate([
        'profile_image' => 'nullable|file|mimes:jpg,jpeg,png,gif|max:2048',
        'first_name' => 'required|string|max:100',
        'last_name' => 'required|string|max:100',
        'dob' => 'nullable|date',
        'cnic' => 'nullable|string|max:20',
    //      'email'         => [ (24 Oct)
    //     'required',
    //     'email', 
    //     'regex:/^[a-zA-Z0-9._%+-]+@(gmail\.com|yahoo\.com|pk\.co)$/i',
    //     'unique:teachers_details,email',
    // ]. $teacher->id, // ✅ allow same email for this teacher
        'email' => [
         'required',
         'email',
         'regex:/^[a-zA-Z0-9._%+-]+@(gmail\.com|yahoo\.com|pk\.co)$/i',
         Rule::unique('teachers_details', 'email')->ignore($teacher->id),
            ],

        'gender' => 'required|string',
        'available_from' => 'nullable|date',

        // Skills & subjects
        //'skills' => 'nullable|array',
    //     'skills' => 'nullable|string',
    //     'skills.*' => 'nullable|string|max:255',
    //    // 'subjects_you_can_teach' => 'nullable|array',
    //    'subjects_you_can_teach' => 'nullable|string',
    //     'subjects_you_can_teach.*' => 'nullable|string|max:255',
             // SKILLS: you send a single hidden string "HTML,CSS,JS"
    'skills' => 'nullable',

    // SUBJECTS: you send checkboxes -> an array
    'subjects_you_can_teach' => 'nullable|array',
    'subjects_you_can_teach.*' => 'nullable|string|max:255',

        // Academic
        'degree_id' => 'nullable|array',
        'degree_id.*' => 'nullable|string|max:255',
        'academic_from_dates' => 'nullable|array',
        'academic_from_dates.*' => 'nullable|date',
        'academic_to_dates' => 'nullable|array',
        'academic_to_dates.*' => 'nullable|date',
        'major_subjects' => 'nullable|array',
        'major_subjects.*' => 'nullable|string|max:255',
        'institutions' => 'nullable|array',
        'institutions.*' => 'nullable|string|max:255',
        'grades' => 'nullable|array',
        'grades.*' => 'nullable|string|max:255',

        // Experience
        'organizations' => 'nullable|array',
        'organizations.*' => 'nullable|string|max:255',
        'titles' => 'nullable|array',
        'titles.*' => 'nullable|string|max:255',
        'experience_from_dates' => 'nullable|array',
        'experience_from_dates.*' => 'nullable|date',
        'experience_to_dates' => 'nullable|array',
        'experience_to_dates.*' => 'nullable|date',

        // Certificates
        'certificates' => 'nullable|array',
        'certificates.*' => 'file|mimes:pdf,jpg,jpeg,png|max:4096',

        'status' => 'nullable|in:under_review,accepted,rejected',
        'reasonOfRejection' => 'nullable|string|max:250',
        'classSection' => 'nullable|string|max:50',
    ]);

    // ✅ Profile image replacement
    if ($request->hasFile('profile_image')) {
        if ($teacher->profile_image && \Storage::disk('public')->exists($teacher->profile_image)) {
            \Storage::disk('public')->delete($teacher->profile_image);
        }
        $validated['profile_image'] = $request->file('profile_image')->store('uploads/students', 'public');
    }

    // ✅ Certificates replacement
    if ($request->hasFile('certificates')) {
        if (is_array($teacher->certificates)) {
            foreach ($teacher->certificates as $oldFile) {
                if (\Storage::disk('public')->exists($oldFile)) {
                    \Storage::disk('public')->delete($oldFile);
                }
            }
        }

        $paths = [];
        foreach ($request->file('certificates') as $file) {
            $paths[] = $file->store('uploads/certificates', 'public');
        }
        $validated['certificates'] = $paths;
    }

    
    // ✅ Update teacher safely
    $teacher->fill($validated);

    // let your mutators handle conversions
    $teacher->skills = $request->input('skills');
    $teacher->subjects_you_can_teach = $request->input('subjects_you_can_teach');

    $teacher->save();


    //$teacher->update($validated);

// sync qualifications and experiences as you already do...


//     // ✅ Fix array-to-string saving (skills + subjects)
// $teacher->skills = is_array($request->skills) ? implode(',', $request->skills) : ($request->skills ?? null);
// $teacher->subjects_you_can_teach = is_array($request->subjects_you_can_teach)
//     ? implode(',', $request->subjects_you_can_teach)
//     : ($request->subjects_you_can_teach ?? null);
// $teacher->save();


    // ✅ Sync academic qualifications
    \App\Models\TeacherQualification::where('teacher_id', $teacher->id)->delete();

    if (!empty($request->degree_id)) {
        foreach ($request->degree_id as $i => $degreeId) {
            if (trim($degreeId) == '') continue;

            \App\Models\TeacherQualification::create([
                'teacher_id'      => $teacher->id,
                'degree_id'       => $degreeId,
                'academic_from_dates' => $request->academic_from_dates[$i] ?? null,
                'academic_to_dates'   => $request->academic_to_dates[$i] ?? null,
                'institutions'    => $request->institutions[$i] ?? null,
                'major_subjects'  => $request->major_subjects[$i] ?? null,
                'grades'          => $request->grades[$i] ?? null,
            ]);
        }
    }
    $user = auth()->user();
    $roleSlug = $user?->role?->slug ?? null;


  if ($roleSlug === 'teacher') {
    return redirect()
        ->route('teacher.dashboard')
        ->with('success', 'Profile updated successfully.');
} else {
    return redirect()
        ->route('teachers.index')
        ->with('success', 'Teacher updated successfully.');
}

}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $teacher = TeacherDetail::findOrFail($id);
    
        //  Delete profile image if exists
        if ($teacher->profile_image && \Storage::disk('public')->exists($teacher->profile_image)) {
            \Storage::disk('public')->delete($teacher->profile_image);
        }
    
        //  Delete certificates if exists
        if (is_array($teacher->certificates)) {
            foreach ($teacher->certificates as $file) {
                if (\Storage::disk('public')->exists($file)) {
                    \Storage::disk('public')->delete($file);
                }
            }
        }
    
        // Delete related qualifications
        \App\Models\TeacherQualification::where('teacher_id', $teacher->id)->delete();
    
        //  Delete related experiences
        \App\Models\ExperienceDetail::where('teacher_id', $teacher->id)->delete();
    
        //  Finally delete teacher
        $teacher->delete();
    
        return redirect()->route('teachers.index')->with('success', 'Teacher deleted successfully.');
    }
    

// for auth
  ///for auth *user* link to teacherdetail

    public function myTeacherProfile()
    {
        $teacher = auth()->user()->teacherDetail;
    
        if (!$teacher) {
            // No record yet → admission form (create)
            return redirect()->route('teacher-detail.create');
        }
    
        // Already exists → go to edit
        return redirect()->route('teacher-detail.edit', $teacher->id);
    }
    
    public function updateStatus(Request $request, TeacherDetail $teacher)
    {
        $request->validate([
            'status' => 'required|in:under_review,accepted,rejected',
            'reasonOfRejection' => 'nullable|string|max:250'
        ]);
    
        $teacher->status = $request->status;
        $teacher->save();

        if ($request->status === 'rejected') {
            $teacher->reasonOfRejection = $request->reasonOfRejection;
        } else {
            $teacher->reasonOfRejection = null;
        }
        $teacher->save();
        return redirect()->back()->with('success', 'Teacher status updated successfully!');
    } 


     // method/ function for CV format generation

public function generateCV($id)
{
    // 1️⃣ Fetch the teacher with qualifications and experiences
    $teacher = TeacherDetail::with(['qualifications.degree', 'experiences'])->findOrFail($id);

    // 2️⃣ Load a Blade view for the CV and pass data
    $pdf = Pdf::loadView('teachers.cv', compact('teacher'));

    // 3️⃣ Optional: Set paper size, orientation
    $pdf->setPaper('A4', 'portrait');

    // 4️⃣ Download or stream PDF
    return $pdf->download($teacher->first_name . '_' . $teacher->last_name . '_CV.pdf');
}




public function downloadCV($id)
{
    $teacher = TeacherDetail::find($id); // fetch teacher by ID

    if (!$teacher) {
        return back()->with('error', 'Teacher profile not found.');
    }

    // Load CV blade and pass teacher data
    $pdf = Pdf::loadView('cv', compact('teacher'))->setPaper('a4');

    // Final PDF download
    return $pdf->download($teacher->first_name . '_CV.pdf');
}

public function downloadOwnCV()
{
    $teacher = auth()->user()->teacherDetail;

    if (!$teacher) {
        return back()->with('error', 'Teacher profile not found.');
    }

    $pdf = Pdf::loadView('cv', compact('teacher'))->setPaper('a4');

    return $pdf->download($teacher->first_name . '_CV.pdf');
}


}
