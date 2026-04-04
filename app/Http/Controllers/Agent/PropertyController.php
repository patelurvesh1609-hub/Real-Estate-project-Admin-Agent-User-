<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class PropertyController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->get('search'));

        $properties = Property::with(['category', 'ratings'])
            ->where('agent_id', auth()->id())
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('location', 'like', "%{$search}%")
                      ->orWhere('address', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('agent.properties.index', compact('properties', 'search'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('agent.properties.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'location' => 'required|string|max:255',
            'address' => 'required|string|max:500',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_featured' => 'nullable|boolean',
            'status' => 'required|in:active,inactive',
        ]);

        $imageName = null;

        if ($request->hasFile('image')) {
            $imageName = time() . '_' . Str::random(8) . '.' . $request->file('image')->getClientOriginalExtension();
            $request->file('image')->move(public_path('uploads'), $imageName);
        }

        Property::create([
            'agent_id' => auth()->id(),
            'category_id' => $request->category_id,
            'title' => $request->title,
            'slug' => Str::slug($request->title) . '-' . time(),
            'description' => $request->description,
            'price' => $request->price,
            'location' => $request->location,
            'address' => $request->address,
            'image' => $imageName,
            'is_featured' => $request->boolean('is_featured'),
            'status' => $request->status,
        ]);

        return redirect()
            ->route('agent.properties.index')
            ->with('success', 'Property added successfully.');
    }

    public function show(Property $property)
    {
        abort_if($property->agent_id !== auth()->id(), 403);

        $property->load([
            'category',
            'agent',
            'ratings.user',
        ]);

        return view('agent.properties.show', compact('property'));
    }

    public function edit(Property $property)
    {
        abort_if($property->agent_id !== auth()->id(), 403);

        $categories = Category::orderBy('name')->get();

        return view('agent.properties.edit', compact('property', 'categories'));
    }

    public function update(Request $request, Property $property)
    {
        abort_if($property->agent_id !== auth()->id(), 403);

        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'location' => 'required|string|max:255',
            'address' => 'required|string|max:500',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_featured' => 'nullable|boolean',
            'status' => 'required|in:active,inactive',
        ]);

        $imageName = $property->image;

        if ($request->hasFile('image')) {
            if (!empty($property->image) && file_exists(public_path('uploads/' . $property->image))) {
                @unlink(public_path('uploads/' . $property->image));
            }

            $imageName = time() . '_' . Str::random(8) . '.' . $request->file('image')->getClientOriginalExtension();
            $request->file('image')->move(public_path('uploads'), $imageName);
        }

        $property->update([
            'category_id' => $request->category_id,
            'title' => $request->title,
            'slug' => Str::slug($request->title) . '-' . $property->id,
            'description' => $request->description,
            'price' => $request->price,
            'location' => $request->location,
            'address' => $request->address,
            'image' => $imageName,
            'is_featured' => $request->boolean('is_featured'),
            'status' => $request->status,
        ]);

        return redirect()
            ->route('agent.properties.index')
            ->with('success', 'Property updated successfully.');
    }

    public function destroy(Property $property)
    {
        abort_if($property->agent_id !== auth()->id(), 403);

        if (!empty($property->image) && file_exists(public_path('uploads/' . $property->image))) {
            @unlink(public_path('uploads/' . $property->image));
        }

        $property->delete();

        return redirect()
            ->route('agent.properties.index')
            ->with('success', 'Property deleted successfully.');
    }
}