<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class AdminController extends Controller
{
    // 👉 Show all agents
    public function agents()
    {
        $agents = User::where('role', 'agent')->latest()->get();
        return view('admin.agents.index', compact('agents'));
    }

    // 👉 Show all users
    public function users()
    {
        $users = User::where('role', 'user')->latest()->get();
        return view('admin.users.index', compact('users'));
    }
}