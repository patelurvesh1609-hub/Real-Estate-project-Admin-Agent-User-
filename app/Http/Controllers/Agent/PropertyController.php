<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PropertyController extends Controller
{
    public function index(Request $request)
    {
        $agentId = auth()->id();

        $q = Property::query()
            ->with(['category'])
            ->where('agent_id', $agentId)
            ->latest();

        if ($request->filled('search')) {
            $s = $request->search;
            $q->where(function ($x) use ($s) {
                $x->where('title', 'like', "%{$s}%")
                  ->orWhere('location', 'like', "%{$s}%")
                  ->orWhere('address', 'like', "%{$s}%");
            });
        }

        $properties = $q->paginate(10)->withQueryString();

        return view('agent.properties.index', compact('properties'));
    }

    public function create()
    {
        $categories = Category::latest()->get();
        return view('agent.properties.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|min:3|max:255',
            'category_id' => 'required|exists:categories,id',
            'price'       => 'nullable|numeric|min:0',
            'location'    => 'nullable|string|max:255',
            'address'     => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'status'      => 'required|in:active,inactive',
            'is_featured' => 'nullable|boolean',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $imageName = null;
        if ($request->hasFile('image')) {
            $uploadPath = public_path('uploads');
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            $imageName = time() . '_' . Str::random(8) . '.' . $request->image->extension();
            $request->image->move($uploadPath, $imageName);
        }

        Property::create([
            'title'       => $request->title,
            'slug'        => Str::slug($request->title) . '-' . time(),
            'agent_id'    => auth()->id(),
            'category_id' => $request->category_id,
            'price'       => $request->price ?? 0,
            'location'    => $request->location,
            'address'     => $request->address,
            'description' => $request->description,
            'status'      => $request->status,
            'is_featured' => $request->boolean('is_featured'),
            'image'       => $imageName,
        ]);

        return redirect()->route('agent.properties.index')
            ->with('success', 'Property added successfully.');
    }

    public function show(Property $property)
    {
        $this->authorizeOwner($property);

        $property->load(['category']);

        return view('agent.properties.show', compact('property'));
    }

    public function edit(Property $property)
    {
        $this->authorizeOwner($property);

        $categories = Category::latest()->get();

        return view('agent.properties.edit', compact('property', 'categories'));
    }

    public function update(Request $request, Property $property)
    {
        $this->authorizeOwner($property);

        $request->validate([
            'title'       => 'required|string|min:3|max:255',
            'category_id' => 'required|exists:categories,id',
            'price'       => 'nullable|numeric|min:0',
            'location'    => 'nullable|string|max:255',
            'address'     => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'status'      => 'required|in:active,inactive',
            'is_featured' => 'nullable|boolean',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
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
        $property->category_id = $request->category_id;
        $property->price       = $request->price ?? 0;
        $property->location    = $request->location;
        $property->address     = $request->address;
        $property->description = $request->description;
        $property->status      = $request->status;
        $property->is_featured = $request->boolean('is_featured');
        $property->save();

        return redirect()->route('agent.properties.index')
            ->with('success', 'Property updated successfully.');
    }

    public function destroy(Property $property)
    {
        $this->authorizeOwner($property);

        if (!empty($property->image) && file_exists(public_path('uploads/' . $property->image))) {
            unlink(public_path('uploads/' . $property->image));
        }

        $property->delete();

        return redirect()->route('agent.properties.index')
            ->with('success', 'Property deleted successfully.');
    }

    private function authorizeOwner(Property $property): void
    {
        if ($property->agent_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }
    }
}