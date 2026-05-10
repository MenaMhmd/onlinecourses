<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class StudentAuthController extends Controller
{
    // ── Register ──
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        
        $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name'  => ['required', 'string', 'max:255'],
            'email'      => ['required', 'email', 'unique:students,email'],
            'password'   => ['required', 'confirmed', Rules\Password::defaults()],
            'terms'      => ['accepted'],
        ]);

        $student = Student::create([
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'email'      => $request->email,
            'password'   => Hash::make($request->password),
        ]);

        Auth::guard('student')->login($student);

        return redirect()->route('courses')->with('success', 'Your account has been created successfully!');
    
    }

    // ── Login ──
    public function showLogin()
    {
        return view('auth.login');
    }

   public function login(Request $request)
{
    $credentials = $request->validate([
        'email'    => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::guard('student')->attempt($credentials, $request->boolean('remember'))) {
        $request->session()->regenerate();

        $student = Auth::guard('student')->user();

        // ── Check if admin ──
        if ($student->email === 'admin@gmail.com') {
            return redirect()->route('admin.dashboard')
                   ->with('success', 'Welcome back, Admin!');
        }

        // ── Normal student ──
        return redirect()->intended(route('courses'))
               ->with('success', 'Welcome back, ' . $student->first_name . '!');
    }

    return back()->withErrors([
        'email' => 'These credentials do not match our records.',
    ])->onlyInput('email');
}

    // ── Logout ──
    public function logout(Request $request)
    {
        Auth::guard('student')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}