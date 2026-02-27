<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Property;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalProperties = Property::count();
        $totalAgents     = User::where('role','agent')->count();
        $totalUsers      = User::where('role','user')->count();

        return view('admin.dashboard', compact('totalProperties','totalAgents','totalUsers'));
    }
}