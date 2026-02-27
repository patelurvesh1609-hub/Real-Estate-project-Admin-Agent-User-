<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\Http\Request;

class UserPropertyController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->get('q');

        $properties = Property::with(['category','agent'])
            ->when($q, fn($qr) => $qr->where('title', 'like', "%{$q}%"))
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('user.properties.index', compact('properties', 'q'));
    }

    public function show(Property $property)
    {
        $property->load(['category','agent']);

        return view('user.properties.show', compact('property'));
    }

    
}