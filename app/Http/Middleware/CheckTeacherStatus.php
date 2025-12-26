<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckTeacherStatus
{
    // public function handle(Request $request, Closure $next)
    // {
    //     $teacher = Auth::user()->teacherDetail;

    //     if (!$teacher) {
    //         return redirect()->route('login')->with('error', 'Teacher profile not found.');
    //     }

    //     if ($teacher->status === 'rejected') {
    //         return redirect()->route('teacher.dashboard')
    //             ->with('error', 'Your profile has been rejected. You cannot access this section.');
    //     }

    //     if ($teacher->status === 'underview') {
    //         return redirect()->route('teacher.dashboard')
    //             ->with('info', 'Your profile is under review. You cannot access this section yet.');
    //     }

    //     // Accepted -> allow access
    //     return $next($request);
    // }

    public function handle(Request $request, Closure $next)
{
    {
        $user = auth()->user();

        if (!$user || !$user->teacherDetail) {
            abort(403);
        }

        // Share status globally with all views
        // view()->share('teacherStatus', $user->teacherDetail->status);
        view()->share('teacherStatus', strtolower(trim($user->teacherDetail->status)));


        return $next($request);
    }
}
}