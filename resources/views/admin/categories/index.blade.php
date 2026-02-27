@extends('layouts.admin', [
  'title' => 'Categories - Admin',
  'pageTitle' => 'Categories'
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
            <h2>Manage Categories</h2>
            <p>Create, update and delete categories.</p>
        </div>

        <div class="top-actions">
            <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
                + Add Category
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
                @forelse($categories as $category)
                    <tr>
                        
                        <td style="font-weight:800;">{{ $category->name }}</td>
                        <td style="color:var(--muted);">{{ $category->slug }}</td>
                        <td>
                            <div class="actions">
                                <a class="btn" href="{{ route('admin.categories.edit', $category->id) }}">
                                    Edit
                                </a>

                                <form class="inline-form"
                                      action="{{ route('admin.categories.destroy', $category->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Delete this category?')">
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
                        <td colspan="4" style="color:var(--muted); padding:14px;">
                            No categories found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="height:12px;"></div>
    {{ $categories->links() }}

</div>

@endsection