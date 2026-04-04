<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\Http\Request;

class UserPropertyController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->get('search'));

        $properties = Property::with(['category', 'agent'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('location', 'like', "%{$search}%")
                      ->orWhere('address', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('user.properties.index', compact('properties', 'search'));
    }

    public function show(Property $property)
    {
        $property->load([
            'category',
            'agent',
            'ratings',
        ]);

        return view('user.properties.show', compact('property'));
    }
}