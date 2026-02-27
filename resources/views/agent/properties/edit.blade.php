@extends('agent.layout')
@section('content')

<div class="card form-card">

    <div class="page-title" style="margin-bottom:12px;">
        <h2>Edit Property</h2>
        <p>Update property info and save.</p>
    </div>

    @if($errors->any())
        <div class="alert danger">
            <div style="font-weight:700;margin-bottom:6px;">Please fix the following:</div>
            <ul style="margin:0;padding-left:18px;">
                @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('agent.properties.update', $property->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-grid">

            <div class="field full">
                <label for="title">Title</label>
                <input id="title" name="title" value="{{ old('title', $property->title) }}" required>
            </div>

            <div class="field">
                <label for="category_id">Category *</label>
                <select id="category_id" name="category_id" required>
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}" @selected(old('category_id', $property->category_id) == $c->id)>
                            {{ $c->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="field">
                <label for="price">Price</label>
                <input id="price" type="number" step="0.01" min="0" name="price" value="{{ old('price', $property->price) }}">
            </div>

            <div class="field">
                <label for="location">Location</label>
                <input id="location" name="location" value="{{ old('location', $property->location) }}">
            </div>

            <div class="field full">
                <label for="address">Address</label>
                <input id="address" name="address" value="{{ old('address', $property->address) }}">
            </div>

            <div class="field full">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="6">{{ old('description', $property->description) }}</textarea>
            </div>

            <div class="field">
                <label for="status">Status</label>
                <select id="status" name="status" required>
                    <option value="active" @selected(old('status', $property->status) == 'active')>Active</option>
                    <option value="inactive" @selected(old('status', $property->status) == 'inactive')>Inactive</option>
                </select>
            </div>

            <div class="field">
                <label for="image">Image (optional)</label>
                <input id="image" type="file" name="image" accept="image/*">

                @php $imgPath = $property->image ? asset('uploads/'.$property->image) : null; @endphp

                @if($imgPath)
                    <img id="preview" class="img-preview" src="{{ $imgPath }}" alt="current image">
                @else
                    <img id="preview" class="img-preview" style="display:none;" alt="image preview">
                @endif
            </div>

            <div class="field full">
                <label for="is_featured">Featured</label>
                <div class="checkline">
                    <input id="is_featured" type="checkbox" name="is_featured" value="1"
                           @checked(old('is_featured', (bool)$property->is_featured))>
                    <label for="is_featured" style="margin:0;">Featured Property</label>
                </div>
            </div>

        </div>

        <div class="top-actions" style="margin-top:14px;">
            <button class="btn btn-primary" type="submit">Update</button>
            <a class="btn btn-ghost" href="{{ route('agent.properties.index') }}">Back</a>
        </div>

    </form>

</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const input = document.getElementById('image');
  const img = document.getElementById('preview');
  if (!input || !img) return;

  input.addEventListener('change', (e) => {
    const file = e.target.files && e.target.files[0];
    if (!file) return;
    img.src = URL.createObjectURL(file);
    img.style.display = 'block';
  });
});
</script>

@endsection