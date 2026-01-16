<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required', // Can be email or NPM/NIP
            'password' => 'required',
        ]);

        $input = $request->email;
        $credentialKey = 'email';

        // Check if input is NOT an email (assume NPM/NIP)
        if (!filter_var($input, FILTER_VALIDATE_EMAIL)) {
            // Try to find student by NIM
            $student = Student::where('nim', $input)->first();
            if ($student) {
                $input = $student->user->email;
            } else {
                // Try to find lecturer by NIP
                $lecturer = Lecturer::where('nip', $input)->first();
                if ($lecturer) {
                    $input = $lecturer->user->email;
                }
            }
        }

        $credentials = [
            'email' => $input,
            'password' => $request->password
        ];

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    public function dashboard()
    {
        $user = Auth::user();

        switch ($user->role) {
            case 'admin':
                return redirect()->route('admin.dashboard');
            case 'dosen':
                return redirect()->route('dosen.dashboard');
            case 'mahasiswa':
                return redirect()->route('mahasiswa.dashboard');
            default:
                Auth::logout();
                return redirect()->route('login');
        }
    }
}
