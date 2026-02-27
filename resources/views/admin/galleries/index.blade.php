@extends('layouts.admin', [
  'title' => 'Galleries - Admin',
  'pageTitle' => 'Galleries'
])

@section('content')

@if(session('success'))
    <div class="alert success">
        <strong>{{ session('success') }}</strong>
    </div>
@endif

<div class="card">

    <div class="topbar" style="margin-bottom:12px;">
        <div class="page-title">
            <h2>Manage Gallery</h2>
            <p>Upload photos for website gallery.</p>
        </div>

        <div class="top-actions">
            <a href="{{ route('admin.galleries.create') }}" class="btn btn-primary">
                + Add Image
            </a>
        </div>
    </div>

    <div class="gallery-grid">
        @forelse($galleries as $g)
            <div class="gallery-item">
                <img src="{{ asset('storage/' . $g->image) }}" class="gallery-img" alt="">

                <div class="gallery-meta">
                    <div style="font-weight:800;">
                        {{ $g->title ?: 'Gallery Image' }}
                    </div>

                    <div style="margin-top:8px;">
                        @if($g->status === 'active')
                            <span class="badge success">Active</span>
                        @else
                            <span class="badge warn">Inactive</span>
                        @endif
                    </div>

                    <div class="actions" style="margin-top:12px; flex-wrap:wrap;">
                        <a href="{{ route('admin.galleries.edit', $g->id) }}" class="btn">
                            Edit
                        </a>

                        <form class="inline-form"
                              action="{{ route('admin.galleries.destroy', $g->id) }}"
                              method="POST"
                              onsubmit="return confirm('Delete this image?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-danger">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div style="color:var(--muted); padding:10px;">
                No gallery images found.
            </div>
        @endforelse
    </div>

    <div style="height:12px;"></div>
    {{ $galleries->links() }}

</div>

@endsection