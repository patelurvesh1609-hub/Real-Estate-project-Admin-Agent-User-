@extends('layouts.admin', [
  'title' => 'Add Property - Admin',
  'pageTitle' => 'Add Property'
])

@section('content')

<div class="card form-card">

    <div class="page-title" style="margin-bottom:12px;">
        <h2>Add Property</h2>
        <p>Create a new property listing.</p>
    </div>

    @if($errors->any())
        <div class="alert danger">
            <div style="font-weight:700;margin-bottom:6px;">Please fix the following:</div>
            <ul style="margin:0;padding-left:18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.properties.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="form-grid">

            {{-- TITLE --}}
            <div class="field full">
                <label for="title">Title <span style="color:var(--danger);">*</span></label>
                <input id="title" type="text" name="title" value="{{ old('title') }}"
                       placeholder="e.g. Luxury 3BHK Apartment" required>
            </div>

            {{-- AGENT --}}
            <div class="field">
                <label for="agent_id">Agent <span style="color:var(--danger);">*</span></label>
                <select id="agent_id" name="agent_id" required>
                    <option value="">Select Agent</option>
                    @foreach($agents as $agent)
                        <option value="{{ $agent->id }}" @selected(old('agent_id') == $agent->id)>
                            {{ $agent->name }} ({{ $agent->email }})
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- CATEGORY --}}
            <div class="field">
                <label for="category_id">Category <span style="color:var(--danger);">*</span></label>
                <select id="category_id" name="category_id" required>
                    <option value="">Select Category</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- PRICE --}}
            <div class="field">
                <label for="price">Price</label>
                <input id="price" type="number" name="price" value="{{ old('price') }}"
                       step="0.01" min="0" placeholder="e.g. 2500000">
            </div>

            {{-- LOCATION --}}
            <div class="field">
                <label for="location">Location</label>
                <input id="location" type="text" name="location" value="{{ old('location') }}"
                       placeholder="e.g. Ahmedabad">
            </div>

            {{-- ADDRESS --}}
            <div class="field full">
                <label for="address">Address</label>
                <input id="address" type="text" name="address" value="{{ old('address') }}"
                       placeholder="Full address">
            </div>

            {{-- DESCRIPTION --}}
            <div class="field full">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="6"
                          placeholder="Write property details...">{{ old('description') }}</textarea>
            </div>

            {{-- STATUS --}}
            <div class="field">
                <label for="status">Status</label>
                <select id="status" name="status">
                    <option value="active" @selected(old('status','active') == 'active')>Active</option>
                    <option value="inactive" @selected(old('status') == 'inactive')>Inactive</option>
                </select>
            </div>

            {{-- FEATURED --}}
            <div class="field">
                <label for="is_featured">Featured</label>
                <div class="checkline">
                    <input id="is_featured" type="checkbox" name="is_featured" value="1" @checked(old('is_featured'))>
                    <label for="is_featured" style="margin:0;">Featured Property</label>
                </div>
                <p class="help">Featured properties can be shown on homepage sliders/sections.</p>
            </div>

            {{-- IMAGE --}}
            <div class="field full">
                <label for="image">Image</label>
                <input id="image" type="file" name="image" accept="image/*">
                <p class="help">Recommended: 1200×800, WebP/JPG.</p>

                <div style="margin-top:10px;">
                    <img id="imgPreview" class="img-preview" style="display:none; max-width:320px;" alt="image preview">
                </div>
            </div>

        </div>

        <div class="top-actions" style="margin-top:14px;">
            <button class="btn btn-primary" type="submit">Save Property</button>
            <a class="btn btn-ghost" href="{{ route('admin.properties.index') }}">Back</a>
        </div>

    </form>

</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const input = document.getElementById('image');
  const img = document.getElementById('imgPreview');

  if (!input || !img) return;

  input.addEventListener('change', (e) => {
    const file = e.target.files && e.target.files[0];
    if (!file) {
      img.style.display = 'none';
      img.src = '';
      return;
    }
    img.src = URL.createObjectURL(file);
    img.style.display = 'block';
  });
});
</script>

@endsection