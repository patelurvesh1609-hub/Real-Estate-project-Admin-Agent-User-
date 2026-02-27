<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    // -------------------------
    // SHOW PAGES
    // -------------------------
    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    // -------------------------
    // REGISTER (POST)
    // -------------------------
    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email',
            'phone'    => 'nullable|string|max:20',              // ✅ ADD PHONE
            'role'     => ['required', Rule::in(['user','agent'])],
            'password' => 'required|min:6|confirmed',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'phone'    => $request->phone,                       // ✅ SAVE PHONE
            'role'     => $request->role,
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return match ($user->role) {
            'agent'  => redirect()->route('agent.dashboard'),
            default  => redirect()->route('user.dashboard'),
        };
    }

    // -------------------------
    // LOGIN (POST)
    // -------------------------
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($request->only('email', 'password'), $remember)) {
            $request->session()->regenerate();

            return match (auth()->user()->role) {
                'admin' => redirect()->route('admin.dashboard'),
                'agent' => redirect()->route('agent.dashboard'),
                default => redirect()->route('user.dashboard'),
            };
        }

        return back()
            ->withInput($request->only('email'))
            ->with('error', 'Invalid email or password');
    }

    // -------------------------
    // LOGOUT
    // -------------------------
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}