<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

// class TeacherAccepted
// {
//     /**
//      * Handle an incoming request.
//      *
//      * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
//      */
//     public function handle(Request $request, Closure $next): Response
//     {
//         return $next($request);
//     }
// }

class TeacherAccepted
{
    public function handle(Request $request, Closure $next)
    {
        $user = auth()->user();

        if (!$user || !$user->teacherDetail) {
            abort(403);
        }

        if ($user->teacherDetail->status !== 'accepted') {
            abort(403, 'Access denied. Your profile is not accepted.');
        }

        return $next($request);
    }
}
