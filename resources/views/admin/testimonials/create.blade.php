@extends('layouts.admin', [
  'title' => 'Create Testimonial - Admin',
  'pageTitle' => 'Create Testimonial'
])

@section('content')

<div class="card form-card">

    <div class="page-title" style="margin-bottom:12px;">
        <h2>Add Testimonial</h2>
        <p>Create a new customer testimonial.</p>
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
          action="{{ route('admin.testimonials.store') }}"
          enctype="multipart/form-data">
        @csrf

        <div class="form-grid">

            <div class="field">
                <label for="name">Name</label>
                <input id="name" name="name" value="{{ old('name') }}" required>
            </div>

            <div class="field">
                <label for="role">Role (optional)</label>
                <input id="role"
                       name="role"
                       value="{{ old('role') }}"
                       placeholder="Buyer / Seller / Investor">
            </div>

            <div class="field full">
                <label for="photo">Photo (optional)</label>
                <input id="photo" type="file" name="photo" accept="image/*">

                <img id="preview"
                     class="avatar-preview"
                     style="display:none;"
                     alt="preview">
            </div>

            <div class="field">
                <label for="rating">Rating</label>
                <select id="rating" name="rating" required>
                    @for($i = 5; $i >= 1; $i--)
                        <option value="{{ $i }}"
                            @selected(old('rating',5) == $i)>
                            {{ $i }} Star
                        </option>
                    @endfor
                </select>
            </div>

            <div class="field">
                <label for="status">Status</label>
                <select id="status" name="status">
                    <option value="active"
                        @selected(old('status','active') == 'active')>
                        Active
                    </option>

                    <option value="inactive"
                        @selected(old('status') == 'inactive')>
                        Inactive
                    </option>
                </select>
            </div>

            <div class="field full">
                <label for="message">Message</label>
                <textarea id="message"
                          name="message"
                          rows="5"
                          required>{{ old('message') }}</textarea>
            </div>

        </div>

        <div class="top-actions" style="margin-top:14px;">
            <button class="btn btn-primary" type="submit">Save</button>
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