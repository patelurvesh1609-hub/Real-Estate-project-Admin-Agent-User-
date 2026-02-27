@extends('layouts.admin', [
  'title' => 'Tags - Admin',
  'pageTitle' => 'Tags'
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
            <h2>Manage Tags</h2>
            <p>Create, update and delete tags.</p>
        </div>

        <div class="top-actions">
            <a href="{{ route('admin.tags.create') }}" class="btn btn-primary">
                + Add Tag
            </a>
        </div>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    
                    <th>Name</th>
                    <th>Slug</th>
                    <th style="width:240px;">Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse($tags as $tag)
                    <tr>
                        

                        <td style="font-weight:800;">
                            {{ $tag->name }}
                        </td>

                        <td style="color:var(--muted);">
                            {{ $tag->slug }}
                        </td>

                        <td>
                            <div class="actions">
                                <a href="{{ route('admin.tags.edit', $tag->id) }}" class="btn">
                                    Edit
                                </a>

                                <form class="inline-form"
                                      action="{{ route('admin.tags.destroy', $tag->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Delete this tag?')">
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
                        <td colspan="4" style="padding:14px;color:var(--muted);">
                            No tags found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="height:12px;"></div>
    {{ $tags->links() }}

</div>

@endsection