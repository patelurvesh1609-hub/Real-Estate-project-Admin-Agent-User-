<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Feature;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class FeatureController extends Controller
{
    public function index()
    {
        $features = Feature::latest()->paginate(10);
        return view('admin.features.index', compact('features'));
    }

    public function create()
    {
        return view('admin.features.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:80|unique:features,name',
        ]);

        $slug = Str::slug($request->name);
        $base = $slug; $i = 1;
        while (Feature::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$i++;
        }

        Feature::create([
            'name' => $request->name,
            'slug' => $slug,
        ]);

        return redirect()->route('admin.features.index')->with('success', 'Feature created successfully.');
    }

    public function edit(Feature $feature)
    {
        return view('admin.features.edit', compact('feature'));
    }

    public function update(Request $request, Feature $feature)
    {
        $request->validate([
            'name' => 'required|string|max:80|unique:features,name,' . $feature->id,
        ]);

        $slug = Str::slug($request->name);
        $base = $slug; $i = 1;
        while (Feature::where('slug', $slug)->where('id','!=',$feature->id)->exists()) {
            $slug = $base.'-'.$i++;
        }

        $feature->update([
            'name' => $request->name,
            'slug' => $slug,
        ]);

        return redirect()->route('admin.features.index')->with('success', 'Feature updated successfully.');
    }

    public function destroy(Feature $feature)
    {
        $feature->delete();
        return redirect()->route('admin.features.index')->with('success', 'Feature deleted successfully.');
    }
}
