<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    // ===============================
    // GET: /admin/profile
    // ===============================
    public function edit()
    {
        $user = auth()->user();
        return view('admin.profile.edit', compact('user'));
    }

    // ===============================
    // POST: /admin/profile/update
    // ===============================
    public function update(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name'  => ['required','string','max:100'],
            'email' => ['required','email','max:150','unique:users,email,'.$user->id],
            'phone' => ['nullable','string','max:15'],
        ]);

        // Update fields
        $user->update([
            'name'  => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
        ]);

        return back()->with('success', 'Profile updated successfully.');
    }

    // ===============================
    // GET: /admin/password
    // ===============================
    public function passwordForm()
    {
        return view('admin.profile.password');
    }

    // ===============================
    // POST: /admin/password/update
    // ===============================
    public function updatePassword(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'current_password' => ['required'],
            'new_password'     => ['required','min:6','confirmed'],
        ],[
            'new_password.confirmed' => 'Confirm password does not match.',
        ]);

        // Check current password
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->with('error', 'Current password is incorrect.');
        }

        // Update password
        $user->update([
            'password' => Hash::make($request->new_password)
        ]);

        return back()->with('success', 'Password changed successfully.');
    }
}