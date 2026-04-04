<?php

namespace App\Http\Controllers;

use App\Mail\LoginMail;
use App\Mail\WelcomeMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email',
            'phone'    => 'nullable|string|max:20',
            'role'     => ['required', Rule::in(['user', 'agent'])],
            'password' => 'required|min:6|confirmed',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'phone'    => $request->phone,
            'role'     => $request->role,
            'password' => Hash::make($request->password),
        ]);

        try {
            Mail::to($user->email)->send(new WelcomeMail($user));
        } catch (\Exception $e) {
        }

        Auth::login($user);
        $request->session()->regenerate();

        return match ($user->role) {
            'agent' => redirect()->route('agent.dashboard')->with('success', 'Registered successfully.'),
            default => redirect()->route('user.dashboard')->with('success', 'Registered successfully.'),
        };
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($request->only('email', 'password'), $remember)) {
            $request->session()->regenerate();

            $user = auth()->user();

            try {
                Mail::to($user->email)->send(new LoginMail($user));
            } catch (\Exception $e) {
            }

            return match ($user->role) {
                'admin' => redirect()->route('admin.dashboard'),
                'agent' => redirect()->route('agent.dashboard'),
                default => redirect()->route('user.dashboard'),
            };
        }

        return back()
            ->withInput($request->only('email'))
            ->with('error', 'Invalid email or password');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}