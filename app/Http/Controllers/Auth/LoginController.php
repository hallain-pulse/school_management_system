<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Role;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;

class LoginController extends Controller
{
    public function showAuthPage()
    {
        $roles = Role::orderBy('name')->get(); // for the signup dropdown on the same page
        return view('loginForm', compact('roles'));
    }

    public function login(Request $request)
    {
        $creds = $request->validate([
            'email' => ['required','email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($creds, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $role = auth()->user()->role?->slug;
            return match ($role) {
                'admin'   => redirect()->route('admin.dashboard'),
                'teacher' => redirect()->route('teacher.dashboard'),
                'student' => redirect()->route('student.dashboard'),
                default   => redirect()->route('auth')->with('status','Logged in'),
            };
        }

        return back()->withErrors(['email' => 'Invalid credentials.'])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('auth');
    }


    // OTP related stuffs
//     public function sendOtp(Request $request)
// {
//     // 1️⃣ Validate email + password
//     $request->validate([
//         'email' => 'required|email',
//         'password' => 'required',
//     ]);

//     // 2️⃣ Check credentials (if email + password match a user)
//     if (Auth::attempt($request->only('email', 'password'))) {
//         $user = Auth::user();

//         // ✅ SECURITY IMPROVEMENTS

//         // Generate a secure random 6-digit OTP
//         $otp = random_int(100000, 999999);

//         // Instead of saving OTP as plain number, hash it before storing
//         // This way even if DB is hacked, attacker can’t see OTP
//         $user->otp_code = Hash::make($otp);

//         // Set OTP expiry time (1 minute from now)
//         $user->otp_expires_at = Carbon::now()->addMinute();

//         // Reset OTP attempt count (for rate limiting)
//         $user->otp_attempts = 0;

//         $user->save();

//         // Send OTP via email (in real apps use proper Mailable class)
//         Mail::raw("Your OTP code is: $otp (valid for 1 minute)", function ($message) use ($user) {
//             $message->to($user->email)
//                     ->subject('Your OTP Code');
//         });

//         // ❌ DO NOT keep user logged in yet
//         // We log them out and only allow after OTP verification
//         Auth::logout();

//         // Store email temporarily in session so we know who is verifying OTP
//         session(['otp_email' => $user->email]);

//         // Redirect to OTP verify screen
//         return redirect()->route('otp.verify')
//             ->with('success', 'An OTP has been sent to your email. Please verify within 1 minute.');
//     }

//     // 3️⃣ If login fails
//     return back()->withErrors(['email' => 'Invalid login details']);
// }




                                                                    // wait a little
// public function sendOtp(Request $request)
// {                                                                            
//     $email = $request->input('email') ?? session('otp_email');

//     $user = \App\Models\User::where('email', $email)->first();
//     if (!$user) {
//         return back()->withErrors(['email' => 'User not found.']);
//     }

//     // generate + send OTP again
//     $otp = random_int(100000, 999999);
//     $user->otp_code = Hash::make($otp);
//     $user->otp_expires_at = Carbon::now()->addMinute();
//     $user->otp_attempts = 0;
//     $user->save();

//     Mail::raw("Your OTP code is: $otp (valid for 1 minute)", function ($message) use ($user) {
//         $message->to($user->email)
//                 ->subject('Your OTP Code');
//     });

//     session(['otp_email' => $user->email]);

//     return redirect()->route('otp.verify')->with('success', 'New OTP sent to your email.');
// }

// /// for verifying OTP

// public function verifyOtp(Request $request)
// {
//     // 1️⃣ Validate that OTP is entered
//     $request->validate([
//         'otp_code' => 'required|digits:6',
//     ]);

//     // 2️⃣ Get the email we stored in session during sendOtp()
//     $email = session('otp_email');
//     if (!$email) {
//         return redirect()->route('login')->withErrors(['otp' => 'Session expired. Please login again.']);
//     }

//     // 3️⃣ Find the user by email
//     $user = \App\Models\User::where('email', $email)->first();
//     if (!$user) { 
//         return redirect()->route('login')->withErrors(['otp' => 'User not found.']);
//     }

//     // 4️⃣ Check expiry
//     if (Carbon::now()->greaterThan($user->otp_expires_at)) {
//         return redirect()->route('login')->withErrors(['otp' => 'OTP expired. Please login again.']);
//     }

//     // 5️⃣ Optional: rate-limit attempts
//     if ($user->otp_attempts >= 3) { // allow only 3 tries
//         return redirect()->route('login')->withErrors(['otp' => 'Too many attempts. Please login again.']);
//     }

//     // 6️⃣ Verify OTP (compare with hashed)
//     if (Hash::check($request->otp_code, $user->otp_code)) {
//         // ✅ OTP correct → clear OTP and login user
//         $user->otp_code = null;
//         $user->otp_expires_at = null;
//         $user->otp_attempts = 0;
//         $user->save();

//         Auth::login($user); // finally log in

//         // Forget OTP session
//         session()->forget('otp_email');

//         return redirect()->route('teacher.dashboard')
//             ->with('success', 'Login successful! Welcome back.');
//     } else {
//         // ❌ OTP wrong → increase attempts
//         $user->otp_attempts = $user->otp_attempts + 1;
//         $user->save();

//         return back()->withErrors(['otp' => 'Invalid OTP. Please try again.']);
//     }
// }

// public function showOtpForm()
// {
//     $email = session('otp_email'); // get email stored after sendOtp()
//     return view('verify-otp', compact('email'));
// }

}

