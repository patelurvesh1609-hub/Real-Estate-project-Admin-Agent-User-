<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Property;

class UserDashboardController extends Controller
{
    public function index()
    {
        $totalProperties = Property::count(); 
        // OR: Property::where('user_id', auth()->id())->count();

        return view('user.dashboard', compact('totalProperties'));
    }
}