@extends('layouts.admin', [
  'title' => 'Edit Testimonial - Admin',
  'pageTitle' => 'Edit Testimonial'
])

@section('content')

<div class="card form-card">

    <div class="page-title" style="margin-bottom:12px;">
        <h2>Edit Testimonial</h2>
        <p>Update testimonial details and save.</p>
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
          action="{{ route('admin.testimonials.update', $testimonial->id) }}"
          enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-grid">

            <div class="field">
                <label for="name">Name</label>
                <input id="name" name="name" value="{{ old('name', $testimonial->name) }}" required>
            </div>

            <div class="field">
                <label for="role">Role (optional)</label>
                <input id="role" name="role" value="{{ old('role', $testimonial->role) }}" placeholder="Buyer / Seller / Investor">
            </div>

            <div class="field full">
                <label for="photo">Change Photo (optional)</label>
                <input id="photo" type="file" name="photo" accept="image/*">
                <p class="help">Upload only if you want to replace the current photo.</p>

                @php
                    $photoPath = $testimonial->photo ? asset('storage/' . $testimonial->photo) : null;
                @endphp

                @if($photoPath)
                    <img id="preview" class="avatar-preview" src="{{ $photoPath }}" alt="current photo">
                @else
                    <img id="preview" class="avatar-preview" style="display:none;" alt="photo preview">
                @endif
            </div>

            <div class="field">
                <label for="rating">Rating</label>
                <select id="rating" name="rating" required>
                    @for($i = 5; $i >= 1; $i--)
                        <option value="{{ $i }}" @selected(old('rating', $testimonial->rating) == $i)>
                            {{ $i }} Star
                        </option>
                    @endfor
                </select>
            </div>

            <div class="field">
                <label for="status">Status</label>
                <select id="status" name="status">
                    <option value="active" @selected(old('status', $testimonial->status) == 'active')>Active</option>
                    <option value="inactive" @selected(old('status', $testimonial->status) == 'inactive')>Inactive</option>
                </select>
            </div>

            <div class="field full">
                <label for="message">Message</label>
                <textarea id="message" name="message" rows="5" required>{{ old('message', $testimonial->message) }}</textarea>
            </div>

        </div>

        <div class="top-actions" style="margin-top:14px;">
            <button class="btn btn-primary" type="submit">Update</button>
            <a href="{{ route('admin.testimonials.index') }}" class="btn btn-ghost">Back</a>
        </div>

    </form>

</div>

@push('scripts')
<script>
document.getElementById('photo')?.addEventListener('change', function(e){
    const file = e.target.files?.[0];
    const img = document.getElementById('preview');
    if(!file || !img) return;

    img.src = URL.createObjectURL(file);
    img.style.display = 'block';
});
</script>
@endpush

@endsection