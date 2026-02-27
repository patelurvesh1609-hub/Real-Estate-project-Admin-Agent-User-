@extends('layouts.admin', [
  'title' => 'Edit Slider - Admin',
  'pageTitle' => 'Edit Slider'
])

@section('content')

<div class="card form-card">

    <div class="page-title" style="margin-bottom:12px;">
        <h2>Edit Slider</h2>
        <p>Update slider image and settings.</p>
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

    <form method="POST"
          action="{{ route('admin.sliders.update', $slider->id) }}"
          enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-grid">

            <div class="field full">
                <label for="title">Title (optional)</label>
                <input id="title"
                       name="title"
                       value="{{ old('title', $slider->title) }}"
                       placeholder="Slider title">
            </div>

            <div class="field full">
                <label for="image">Change Image (optional)</label>
                <input id="image" type="file" name="image" accept="image/*">
                <p class="help">Upload only if you want to replace the current slider image.</p>

                <img
                    id="preview"
                    class="img-preview"
                    src="{{ asset('storage/'.$slider->image) }}"
                    alt="current slider image"
                >
            </div>

            <div class="field">
                <label for="sort_order">Sort Order</label>
                <input id="sort_order"
                       type="number"
                       name="sort_order"
                       value="{{ old('sort_order', $slider->sort_order) }}"
                       min="0">
                <p class="help">Lower number appears first.</p>
            </div>

            <div class="field">
                <label for="status">Status</label>
                <select id="status" name="status">
                    <option value="active"
                        @selected(old('status', $slider->status) == 'active')>
                        Active
                    </option>

                    <option value="inactive"
                        @selected(old('status', $slider->status) == 'inactive')>
                        Inactive
                    </option>
                </select>
            </div>

        </div>

        <div class="top-actions" style="margin-top:14px;">
            <button class="btn btn-primary" type="submit">Update</button>
            <a href="{{ route('admin.sliders.index') }}" class="btn btn-ghost">Back</a>
        </div>

    </form>

</div>

@push('scripts')
<script>
document.getElementById('image')?.addEventListener('change', function(e){
    const file = e.target.files?.[0];
    const img = document.getElementById('preview');
    if(!file || !img) return;

    img.src = URL.createObjectURL(file);
});
</script>
@endpush

@endsection