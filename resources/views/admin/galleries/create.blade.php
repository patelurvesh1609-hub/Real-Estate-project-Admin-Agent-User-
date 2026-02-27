@extends('layouts.admin', [
  'title' => 'Add Gallery - Admin',
  'pageTitle' => 'Add Gallery'
])

@section('content')

<div class="card form-card">

    <div class="page-title" style="margin-bottom:12px;">
        <h2>Add Gallery Image</h2>
        <p>Upload an image and set status.</p>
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

    <form method="POST" action="{{ route('admin.galleries.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="form-grid">
            <div class="field full">
                <label for="title">Title (optional)</label>
                <input id="title" name="title" value="{{ old('title') }}" placeholder="e.g. Living Room">
            </div>

            <div class="field full">
                <label for="image">Image</label>
                <input id="image" type="file" name="image" required accept="image/*">
                <p class="help">JPG/PNG/WebP recommended.</p>

                <img id="preview" class="img-preview" style="display:none;" alt="preview">
            </div>

            <div class="field full">
                <label for="status">Status</label>
                <select id="status" name="status">
                    <option value="active" @selected(old('status','active')=='active')>Active</option>
                    <option value="inactive" @selected(old('status')=='inactive')>Inactive</option>
                </select>
            </div>
        </div>

        <div class="top-actions" style="margin-top:14px;">
            <button class="btn btn-primary" type="submit">Save</button>
            <a class="btn btn-ghost" href="{{ route('admin.galleries.index') }}">Back</a>
        </div>
    </form>

</div>

{{-- Keep JS in this view, or move to app.js if you prefer --}}
@push('scripts')
<script>
  document.getElementById('image')?.addEventListener('change', function(e){
    const file = e.target.files?.[0];
    const img = document.getElementById('preview');
    if (!file || !img) return;

    img.src = URL.createObjectURL(file);
    img.style.display = 'block';
  });
</script>
@endpush

@endsection