@extends('layouts.admin', [
  'title' => 'Create Slider - Admin',
  'pageTitle' => 'Create Slider'
])

@section('content')

<div class="card form-card">

    <div class="page-title" style="margin-bottom:12px;">
        <h2>Add Slider</h2>
        <p>Upload slider image, set status and sort order.</p>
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

    <form method="POST" action="{{ route('admin.sliders.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="form-grid">

            <div class="field full">
                <label for="title">Title (optional)</label>
                <input id="title" name="title" value="{{ old('title') }}" placeholder="e.g. New Launch">
            </div>

            <div class="field full">
                <label for="image">Image</label>
                <input id="image" type="file" name="image" required accept="image/*">
                <p class="help">Recommended: 1600×600, WebP/JPG.</p>

                <img id="preview" class="img-preview" style="display:none;" alt="preview">
            </div>

            <div class="field">
                <label for="sort_order">Sort Order</label>
                <input id="sort_order" type="number" name="sort_order" value="{{ old('sort_order', 0) }}" min="0">
                <p class="help">Lower number shows first.</p>
            </div>

            <div class="field">
                <label for="status">Status</label>
                <select id="status" name="status">
                    <option value="active" @selected(old('status','active') == 'active')>Active</option>
                    <option value="inactive" @selected(old('status') == 'inactive')>Inactive</option>
                </select>
            </div>

        </div>

        <div class="top-actions" style="margin-top:14px;">
            <button class="btn btn-primary" type="submit">Save</button>
            <a href="{{ route('admin.sliders.index') }}" class="btn btn-ghost">Back</a>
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
    img.style.display = 'block';
  });
</script>
@endpush

@endsection