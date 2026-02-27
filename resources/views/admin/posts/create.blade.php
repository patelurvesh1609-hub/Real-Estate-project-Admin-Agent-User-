@extends('layouts.admin', [
  'title' => 'Create Post - Admin',
  'pageTitle' => 'Create Post'
])

@section('content')

<div class="card form-card">

    <div class="page-title" style="margin-bottom:12px;">
        <h2>Add New Post</h2>
        <p>Fill post data and save.</p>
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

    <form method="POST" action="{{ route('admin.posts.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="form-grid">

            <div class="field">
                <label for="title">Title</label>
                <input id="title" name="title" value="{{ old('title') }}" placeholder="Enter title" required>
            </div>

            <div class="field">
                <label for="category_id">Category</label>
                <select id="category_id" name="category_id" required>
                    <option value="">Select category</option>
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}" @selected(old('category_id') == $c->id)>
                            {{ $c->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="field full">
                <label for="tags">Tags</label>
                <select id="tags" name="tags[]" multiple class="multi-select">
                    @foreach($tags as $t)
                        <option value="{{ $t->id }}" @selected(collect(old('tags', []))->contains($t->id))>
                            {{ $t->name }}
                        </option>
                    @endforeach
                </select>
                <p class="help">Hold CTRL (Windows) / CMD (Mac) to select multiple tags.</p>
            </div>

            <div class="field full">
                <label for="content">Content</label>
                <textarea id="content" name="content" rows="7" placeholder="Write post content...">{{ old('content') }}</textarea>
            </div>

            <div class="field">
                <label for="status">Status</label>
                <select id="status" name="status" required>
                    <option value="draft" @selected(old('status') == 'draft')>Draft</option>
                    <option value="published" @selected(old('status') == 'published')>Published</option>
                </select>
            </div>

            <div class="field">
                <label for="thumbnail">Thumbnail (optional)</label>
                <input id="thumbnail" type="file" name="thumbnail" accept="image/*">
                <p class="help">Recommended: 1200×630, WebP/JPG.</p>

                <img id="thumbPreview" class="img-preview" style="display:none;" alt="thumbnail preview">
            </div>

        </div>

        <div class="top-actions" style="margin-top:14px;">
            <button class="btn btn-primary" type="submit">Save</button>
            <a class="btn btn-ghost" href="{{ route('admin.posts.index') }}">Back</a>
        </div>
    </form>

</div>

@push('scripts')
<script>
  document.getElementById('thumbnail')?.addEventListener('change', function(e){
    const file = e.target.files?.[0];
    const img = document.getElementById('thumbPreview');
    if (!file || !img) return;
    img.src = URL.createObjectURL(file);
    img.style.display = 'block';
  });
</script>
@endpush

@endsection