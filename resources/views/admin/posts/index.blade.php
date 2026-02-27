@extends('layouts.admin', [
  'title' => 'Posts - Admin',
  'pageTitle' => 'Posts'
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
            <h2>Manage Posts</h2>
            <p>Posts with category, tags, status.</p>
        </div>

        <div class="top-actions">
            <a href="{{ route('admin.posts.create') }}" class="btn btn-primary">
                + Add Post
            </a>
        </div>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    
                    <th>Title</th>
                    <th>Category</th>
                    <th style="width:130px;">Status</th>
                    <th style="width:240px;">Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse($posts as $post)
                    <tr>
                       
                        <td style="font-weight:800;">
                            {{ $post->title }}
                        </td>

                        <td style="color:var(--muted);">
                            {{ $post->category?->name ?: '-' }}
                        </td>

                        <td>
                            @if($post->status === 'published')
                                <span class="badge success">Published</span>
                            @else
                                <span class="badge warn">{{ ucfirst($post->status) }}</span>
                            @endif
                        </td>

                        <td>
                            <div class="actions">
                                <a href="{{ route('admin.posts.edit', $post->id) }}" class="btn">
                                    Edit
                                </a>

                                <form class="inline-form"
                                      action="{{ route('admin.posts.destroy', $post->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Delete this post?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding:14px;color:var(--muted);">
                            No posts found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="height:12px;"></div>
    {{ $posts->links() }}

</div>

@endsection