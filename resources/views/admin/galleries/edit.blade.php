@extends('layouts.admin', [
  'title' => 'Edit Gallery - Admin',
  'pageTitle' => 'Edit Gallery'
])

@section('content')

<div class="card form-card">

    <div class="page-title" style="margin-bottom:12px;">
        <h2>Edit Gallery Image</h2>
        <p>Update title, status, or replace the image.</p>
    </div>

    @if ($errors->any())
        <div class="alert danger">
            <div style="font-weight:700;margin-bottom:6px;">Please fix the following:</div>
            <ul style="margin:0;padding-left:18px;">
                @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.galleries.update', $gallery->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-grid">

            <div class="field full">
                <label for="title">Title (optional)</label>
                <input id="title" name="title" value="{{ old('title', $gallery->title) }}" placeholder="e.g. Front View">
            </div>

            <div class="field full">
                <label for="image">Change Image (optional)</label>
                <input id="image" type="file" name="image" accept="image/*">
                <p class="help">Leave empty to keep the current image.</p>

                <img
                    id="preview"
                    class="img-preview"
                    src="{{ asset('storage/' . $gallery->image) }}"
                    alt="current image"
                >
            </div>

            <div class="field full">
                <label for="status">Status</label>
                <select id="status" name="status">
                    <option value="active" @selected(old('status', $gallery->status) == 'active')>Active</option>
                    <option value="inactive" @selected(old('status', $gallery->status) == 'inactive')>Inactive</option>
                </select>
            </div>

        </div>

        <div class="top-actions" style="margin-top:14px;">
            <button class="btn btn-primary" type="submit">Update</button>
            <a class="btn btn-ghost" href="{{ route('admin.galleries.index') }}">Back</a>
        </div>

    </form>

</div>

@push('scripts')
<script>
  document.getElementById('image')?.addEventListener('change', function(e){
    const file = e.target.files?.[0];
    const img = document.getElementById('preview');
    if (!file || !img) return;
    img.src = URL.createObjectURL(file);
  });
</script>
@endpush

@endsection