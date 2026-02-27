<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Property;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PropertyController extends Controller
{
    public function index(Request $request)
    {
        $q = Property::query()
            ->with(['agent', 'category'])
            ->latest();

        // Optional filters (if you add search inputs later)
        if ($request->filled('search')) {
            $s = $request->search;
            $q->where(function ($x) use ($s) {
                $x->where('title', 'like', "%{$s}%")
                  ->orWhere('location', 'like', "%{$s}%")
                  ->orWhere('address', 'like', "%{$s}%");
            });
        }

        $properties = $q->paginate(10)->withQueryString();

        return view('admin.properties.index', compact('properties'));
    }

    public function create()
    {
        $agents = User::where('role', 'agent')->latest()->get();
        $categories = Category::latest()->get();

        return view('admin.properties.create', compact('agents', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|min:3|max:255',
            'agent_id'    => 'required|exists:users,id',
            'category_id' => 'required|exists:categories,id',
            'price'       => 'nullable|numeric|min:0',
            'location'    => 'nullable|string|max:255',
            'address'     => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'status'      => 'required|in:active,inactive',
            'is_featured' => 'nullable|boolean',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Upload image to public/uploads
        $imageName = null;
        if ($request->hasFile('image')) {
            $uploadPath = public_path('uploads');
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            $imageName = time() . '_' . Str::random(8) . '.' . $request->image->extension();
            $request->image->move($uploadPath, $imageName);
        }

        $property = Property::create([
            'title'       => $request->title,
            'slug'        => Str::slug($request->title) . '-' . time(),
            'agent_id'    => $request->agent_id,
            'category_id' => $request->category_id,
            'price'       => $request->price ?? 0,
            'location'    => $request->location,
            'address'     => $request->address,
            'description' => $request->description,
            'status'      => $request->status,
            'is_featured' => $request->boolean('is_featured'),
            'image'       => $imageName,
        ]);

        return redirect()->route('admin.properties.index')
            ->with('success', 'Property added successfully.');
    }

    public function show(Property $property)
    {
        $property->load(['agent', 'category']);

        return view('admin.properties.show', compact('property'));
    }

    public function edit(Property $property)
    {
        $agents = User::where('role', 'agent')->latest()->get();
        $categories = Category::latest()->get();

        return view('admin.properties.edit', compact('property', 'agents', 'categories'));
    }

    public function update(Request $request, Property $property)
    {
        $request->validate([
            'title'       => 'required|string|min:3|max:255',
            'agent_id'    => 'required|exists:users,id',
            'category_id' => 'required|exists:categories,id',
            'price'       => 'nullable|numeric|min:0',
            'location'    => 'nullable|string|max:255',
            'address'     => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'status'      => 'required|in:active,inactive',
            'is_featured' => 'nullable|boolean',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Replace image if uploaded
        if ($request->hasFile('image')) {
            // delete old image
            if (!empty($property->image) && file_exists(public_path('uploads/' . $property->image))) {
                unlink(public_path('uploads/' . $property->image));
            }

            $uploadPath = public_path('uploads');
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            $imageName = time() . '_' . Str::random(8) . '.' . $request->image->extension();
            $request->image->move($uploadPath, $imageName);

            $property->image = $imageName;
        }

        $property->title       = $request->title;
        $property->slug        = Str::slug($request->title) . '-' . $property->id;
        $property->agent_id    = $request->agent_id;
        $property->category_id = $request->category_id;
        $property->price       = $request->price ?? 0;
        $property->location    = $request->location;
        $property->address     = $request->address;
        $property->description = $request->description;
        $property->status      = $request->status;
        $property->is_featured = $request->boolean('is_featured');
        $property->save();

        return redirect()->route('admin.properties.index')
            ->with('success', 'Property updated successfully.');
    }

    public function destroy(Property $property)
    {
        if (!empty($property->image) && file_exists(public_path('uploads/' . $property->image))) {
            unlink(public_path('uploads/' . $property->image));
        }

        $property->delete();

        return redirect()->route('admin.properties.index')
            ->with('success', 'Property deleted successfully.');
    }
}