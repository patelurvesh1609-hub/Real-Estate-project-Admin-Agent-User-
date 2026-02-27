<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProperties = Property::where('agent_id', Auth::id())->count();
        $featuredCount   = Property::where('agent_id', Auth::id())->where('is_featured', 1)->count();
        $pendingCount    = Property::where('agent_id', Auth::id())->where('status', 0)->count(); // 0 = pending (optional)

        return view('agent.dashboard', compact('totalProperties','featuredCount','pendingCount'));
    }
}