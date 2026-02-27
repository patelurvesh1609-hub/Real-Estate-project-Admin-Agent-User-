@extends('layouts.admin', [
  'title' => 'Features - Admin',
  'pageTitle' => 'Features'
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
            <h2>Manage Features</h2>
            <p>Create, update and delete features.</p>
        </div>

        <div class="top-actions">
            <a href="{{ route('admin.features.create') }}" class="btn btn-primary">
                + Add Feature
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
                @forelse($features as $feature)
                    <tr>
                      
                        <td style="font-weight:800;">{{ $feature->name }}</td>
                        <td style="color:var(--muted);">{{ $feature->slug }}</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('admin.features.edit', $feature->id) }}" class="btn">
                                    Edit
                                </a>

                                <form class="inline-form"
                                      action="{{ route('admin.features.destroy', $feature->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Delete this feature?')">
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
                            No features found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="height:12px;"></div>
    {{ $features->links() }}

</div>

@endsection