<?php

use App\Http\Controllers\BoyController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\contactController;
use App\Http\Controllers\ClassController;
use App\Http\Controllers\StudentAdmissionController;
use App\Http\Controllers\TeacherDetailController;
use App\Http\Controllers\ClassDetailingController;
use App\Http\Controllers\DegreeController;
use App\Http\Controllers\SubjectDetailingController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TeacherDashboardController;
use App\Http\Controllers\StudentDashboardController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\TeacherAttendanceController;
use Illuminate\Support\Facades\Route;

//Route::resource('boys',BoyController::class); // for boys table and form

//Route::resource('students',StudentController::class); //form one to one relation, data fetch from joing main table to foreign key table

//Route::resource('contacts',ContactController::class);  //for inverse relation, join for data from foreign key table to main table

// Route::view('/dollar','dollar');
// Route::view('/ws','wscube');
Route::view('/sss','sms');

//Route::view('/index','index');
Route::view('/index','indexStudent');
Route::view('/index1','indexTeacher');
Route::view('/index2','indexSubject');
Route::view('/add','addStudent');
Route::view('/tss','teachers');
Route::view('/sub','subject');
Route::view('/cls','class');

Route::resource('students', StudentAdmissionController::class);
Route::post('/add-student', [StudentAdmissionController::class, 'addStudents'])
    ->name('student-admission.store');

    Route::post('/add-teacher', [TeacherDetailController::class, 'addTeacher'])
    ->name('teacher-admission.store');
    Route::post('/cls', [ClassController::class, 'store'])->name('classes.store');

 //   Route::resource('teachers', TeacherController::class);

  //  Route::resource('teachers', StudentAdmissionController::class);


// Show the form to create a class
Route::get('/cls', [ClassDetailingController::class, 'create'])->name('classes.create');

// Store the new class
Route::post('/classes', [ClassDetailingController::class, 'store'])->name('classes.store');


Route::get('/tss', [TeacherDetailController::class, 'create'])->name('teachers.create');

Route::resource('degrees', DegreeController::class);



//Route::resource('subject', SubjectDetailingController::class);    //, 'create'])->name('subjects.create');
// Route::get('/subjects/class', [ClassDetailingController::class, 'create'])->name('subjects.create');
// Route::get('/subjects/teacher', [TeacherDetailController::class, 'create'])->name('subjects.create');
// Route::post('/sub', [SubjectDetailingController::class, 'store'])->name('subject.store');


Route::resource('subjects', SubjectDetailingController::class);
Route::get('/sub', [SubjectDetailingController::class, 'create'])->name('subjects.create');

Route::get('/add', [StudentAdmissionController::class, 'create'])->name('students.create');



Route::resource('teachers', TeacherDetailController::class);

Route::get('/index1', [TeacherDetailController::class, 'index'])->name('teachers.index1');






Route::resource('students', StudentAdmissionController::class);
Route::get('/index', [StudentAdmissionController::class, 'index'])->name('students.index');




Route::get('/auth', [LoginController::class, 'showAuthPage'])->name('auth'); // split screen page
Route::post('/login', [AuthController::class, 'login']);
Route::get('/login', [LoginController::class, 'showAuthPage'])->name('login.form');



Route::post('/login',    [LoginController::class, 'login'])->name('login');
Route::post('/register', [RegisterController::class, 'register'])->name('register');
Route::post('/logout',   [LoginController::class, 'logout'])->name('logout');

// Example dashboards (you can replace with your real ones)
Route::middleware('auth')->group(function () {
   //Route::get('/admin/dashboard',   fn() => 'Admin Dashboard')->name('admin.dashboard');

   Route::get('/admin/dashboard', function () {
    return view('sms'); // your teacher dashboard blade
})->name('admin.dashboard');

   // For Teachers
    Route::get('/teacher-detail/create', [TeacherDetailController::class, 'create'])->name('teacher-detail.create');
    Route::post('/teacher-detail', [TeacherDetailController::class, 'store'])->name('teacher-detail.store');
    // just for opeining the form / entry for form ,, this will not edit/ update
    Route::get('/teacher/profile', [TeacherDetailController::class, 'myTeacherProfile'])
    ->name('teacher.profile');
    // Later, if you want to allow editing:
    Route::get('/teacher-detail/{id}/edit', [TeacherDetailController::class, 'edit'])->name('teacher-detail.edit');
    Route::put('/teacher-detail/{id}', [TeacherDetailController::class, 'update'])->name('teacher-detail.update');
    

    // Route::get('/teacher/dashboard', function () {
    //     return view('sms'); // your teacher dashboard blade
    // })->name('teacher.dashboard');

    // Route::get('/teacher/view', function () {
    //     return view('teacher_dashBoard'); // your teacher dashboard blade
    // })->name('teacher.forming');

    Route::get('/teacher/view', [TeacherDashboardController::class, 'index'])
    ->name('teacher.forming')
    ->middleware('auth');


    // Route::get('/student/dashboard', function () {
    //     return view('sms'); // your teacher dashboard blade
    // })->name('student.dashboard');
    
   // Route::get('/add', fn() => 'Student Dashboard')->name('student.dashboard');

   // {{-------for students -------}}
//    Route::get('/student/dashboard', function () {
//     return view('sms'); // your teacher dashboard blade
// })->name('student.dashboard');

// Route::get('/student/view', function () {
//     return view('student_dashboard'); // your teacher dashboard blade
// })->name('student.forming');


// Below routes will perform CRUD functions
Route::get('/student-detail/create', [StudentAdmissionController::class, 'create'])->name('student-detail.create');
Route::post('/student-detail', [StudentAdmissionController::class, 'addStudents'])->name('teacher-detail.addStudents');

 // just for opeining the form / entry for form ,, this will not edit/ update
 Route::get('/student/profile', [StudentAdmissionController::class, 'mystudentProfile'])
 ->name('student.profile');

// Later, if you want to allow editing:
    Route::get('/student-detail/{id}/edit', [StudentAdmissionController::class, 'edit'])->name('student-detail.edit');
    Route::put('/student-detail/{id}', [StudentAdmissionController::class, 'update'])->name('student-detail.update');

});

// for teacherdashboardcontroller


Route::get('/teacher/dashboard', [TeacherDashboardController::class, 'index'])
     ->name('teacher.dashboard')
     ->middleware('auth'); // so only logged-in users can access


     /// for student Dashoad controller viwing the blade file initially
     Route::get('/student/dashboard', [StudentDashboardController::class, 'index'])
     ->name('student.dashboard')
     ->middleware('auth'); // so only logged-in users can access

     //// for statuses of teachers only
     Route::patch('/teachers/{teacher}/status', [TeacherDetailController::class, 'updateStatus'])
     ->name('teachers.updateStatus')
     ->middleware('auth'); // only admin can access

     //// for statuses of teachers only
     Route::patch('/students/{student}/status', [StudentAdmissionController::class, 'updateStatus'])
     ->name('student.updateStatus')
     ->middleware('auth'); // only admin can access
    
    //  added on 23 Oct for fill in your credential opening form
     Route::get('/teacher/create', [TeacherDetailController::class, 'create'])
    ->name('teacher.create')
    ->middleware('auth');


     //// for OTP related code

    

    //  Route::post('/send-otp', [LoginController::class, 'sendOtp'])->name('otp.send');
    //  Route::get('/verify-otp', [LoginController::class, 'showOtpForm'])->name('otp.verify');
    //  Route::post('/verify-otp', [LoginController::class, 'verifyOtp'])->name('otp.check');


    // for attendances




// Dashboards
// Route::get('/teacher/dashboard', [TeacherDashboardController::class, 'teacherDashboard'])->middleware('auth');
// Route::get('/student/dashboard', [TeacherDashboardController::class, 'studentDashboard'])->middleware('auth');

// Attendance
Route::post('/attendance/mark', [AttendanceController::class, 'markAttendance'])->name('attendance.store')->middleware('auth');

Route::get('/attendance/summary/{class_id}', [AttendanceController::class, 'summary'])->name('attendance.summary')->middleware('auth');

Route::get('/teacher/classes/{id}/students', [TeacherDashboardController::class, 'getStudentsByClass'])
    ->name('teacher.classes.students')
    ->middleware('auth');


    Route::middleware(['auth'])->group(function () {
        Route::get('/teacher/dashboard', [TeacherDashboardController::class, 'index'])->name('teacher.dashboard');
       // Route::get('/teacher/class/{id}/students', [TeacherDashboardController::class, 'getStudentsByClass'])->name('teacher.getStudentsByClass');
    });
    
   // Route::get('/attendance/summary/{class_id}', [AttendanceController::class, 'summary'])->middleware('auth');;

   Route::middleware(['auth'])->group(function () {

    // 1️⃣ Mark teacher attendance (status + location)
    Route::post('/teacher/attendance/mark', 
        [TeacherAttendanceController::class, 'markAttendance']
    )->name('teacher.attendance.mark');

    // 2️⃣ Fetch attendance history
    Route::get('/teacher/attendance/history', 
        [TeacherAttendanceController::class, 'teacherView']
    )->name('teacher.attendance.history');
});



Route::middleware(['auth'])->group(function () {

    // Admin: View all teacher attendance
    // Route::get('/admin/teacher-attendance', 
    //     [TeacherAttendanceController::class, 'adminView']
    // )->name('admin.teacher.attendance');

    // 1️⃣ teacher attendance to admin
    Route::get('/admin/teacher/{teacherId}/attendance-summary', 
    [TeacherAttendanceController::class, 'monthlySummary']
)->name('admin.teacher.attendance.summary');


});

// for CV format 

Route::get('/teacher/{id}/cv', [TeacherDetailController::class, 'generateCV'])->name('teacher.cv');



Route::get('/teacher/{id}/cv/download', [TeacherDetailController::class, 'downloadCV'])
->name('teacher.cv.download')
->middleware('auth');


     Route::get('/dashboard/cv/download', [TeacherDetailController::class, 'downloadOwnCV'])
    ->name('teacher.cv.download.own')
    ->middleware('auth');

    // Route::get('/teacher/cv/download', [TeacherDetailController::class, 'downloadCV'])
    // ->middleware(['auth', 'check.teacher.status']);

    Route::middleware(['auth', 'check.teacher.status'])->group(function() {
        Route::get('/teacher/cv/download', [TeacherDetailController::class, 'downloadCV'])->name('teacher.cv.download');
        Route::get('/teacher/edit', [TeacherDetailController::class, 'edit'])->name('teacher.edit');
        Route::post('/teacher/update', [TeacherDetailController::class, 'update'])->name('teacher.update');
        Route::get('/teacher/attendance', [AttendanceController::class, 'index'])->name('teacher.attendance');
        Route::post('/teacher/attendance/mark', [AttendanceController::class, 'mark'])->name('teacher.attendance.mark');
    });
    
    Route::get('/teacher/dashboard', [TeacherDashboardController::class, 'index'])
    ->middleware(['auth', 'check.teacher.status'])
    ->name('teacher.dashboard');

    Route::middleware([
        'auth',
        'check.teacher.status',
        'teacher.accepted'
    ])->group(function () {
    
        Route::get('/teacher/classes', [TeacherClassController::class, 'index']);
        Route::get('/teacher/subjects', [TeacherSubjectController::class, 'index']);
        Route::post('/teacher/attendance', [AttendanceController::class, 'store']);
        Route::get('/teacher/cv/download', [TeacherDetailController::class, 'downloadCV']);
        Route::get('/teacher/profile/edit', [TeacherProfileController::class, 'edit']);
    
    });
    