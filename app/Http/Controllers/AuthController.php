<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;

class AuthController extends Controller
{
    // Display login page
    public function showLogin()
    {
        if (Auth::guard('student')->check()) {
            return redirect()->route('profile');
        }

        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('Login');
    }

    // Process login
    public function login(Request $request)
    {
        $validated = $request->validate([
            'account_type' => 'required|in:student,admin',
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $guard = $validated['account_type'];

        // Prevent simultaneous student/admin login
        Auth::guard('student')->logout();
        Auth::guard('admin')->logout();

        $emailColumn = $guard === 'student'
            ? 'student_email'
            : 'admin_email';

        $credentials = [
            $emailColumn => $validated['email'],
            'password' => $validated['password'],
        ];

        if (Auth::guard($guard)->attempt($credentials)) {

            $request->session()->regenerate();

            if ($guard === 'student') {
                return redirect()->intended(route('profile'));
            }

            return redirect()->intended(route('admin.dashboard'));
        }

        return back()
            ->withErrors([
                'email' => 'Invalid email or password.',
            ])
            ->withInput($request->only('account_type', 'email'));
    }

    // Logout
    public function logout(Request $request)
    {
        if (Auth::guard('student')->check()) {
            Auth::guard('student')->logout();
        }

        if (Auth::guard('admin')->check()) {
            Auth::guard('admin')->logout();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    // Display student registration page
    public function showRegister()
    {
        if (Auth::guard('student')->check()) {
            return redirect()->route('profile');
        }

        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('Register');
    }

    // Register a new student
    public function register(Request $request)
    {
        $validated = $request->validate([
            'student_name' => 'required|string|max:255',

            'student_email' => [
                'required',
                'email',
                'max:255',
                'unique:students,student_email',
            ],

            'password' => 'required|string|min:8|max:72|confirmed',
        ]);

        $student = \App\Models\Student::create([
            'student_name' => $validated['student_name'],
            'student_email' => $validated['student_email'],
            'password' => \Illuminate\Support\Facades\Hash::make(
                $validated['password']
            ),
        ]);

        // Automatically log in the newly registered student
        Auth::guard('student')->login($student);

        $request->session()->regenerate();

        return redirect()
            ->route('profile')
            ->with('success', 'Your student account has been created successfully!');
    }
}
