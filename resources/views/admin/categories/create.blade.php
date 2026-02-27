@extends('layouts.admin', [
  'title' => 'Create Category - Admin',
  'pageTitle' => 'Create Category'
])

@section('content')

<div class="card form-card">
    <div class="page-title" style="margin-bottom:12px;">
        <h2>Add New Category</h2>
        <p>Enter category name and save.</p>
    </div>

    @if ($errors->any())
        <div class="alert danger">
            <div style="font-weight:700; margin-bottom:6px;">Please fix the following:</div>
            <ul style="margin:0; padding-left:18px;">
                @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.categories.store') }}">
        @csrf

        <div class="form-grid">
            <div class="field full">
                <label for="name">Category Name</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="e.g. Apartments" required>
                <p class="help">Keep it short and unique.</p>
            </div>
        </div>

        <div class="top-actions" style="margin-top:14px;">
            <button class="btn btn-primary" type="submit">Save</button>
            <a class="btn btn-ghost" href="{{ route('admin.categories.index') }}">Back</a>
        </div>
    </form>
</div>

@endsection