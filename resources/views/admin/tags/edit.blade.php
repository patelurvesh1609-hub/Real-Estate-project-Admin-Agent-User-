@extends('layouts.admin', [
  'title' => 'Edit Tag - Admin',
  'pageTitle' => 'Edit Tag'
])

@section('content')

<div class="card form-card">

    <div class="page-title" style="margin-bottom:12px;">
        <h2>Edit Tag</h2>
        <p>Update tag name and save.</p>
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

    <form method="POST" action="{{ route('admin.tags.update', $tag->id) }}">
        @csrf
        @method('PUT')

        <div class="form-grid">
            <div class="field full">
                <label for="name">Tag Name</label>
                <input id="name" type="text" name="name" value="{{ old('name', $tag->name) }}" required>
                <p class="help">Edit the tag label used across posts/properties.</p>
            </div>
        </div>

        <div class="top-actions" style="margin-top:14px;">
            <button class="btn btn-primary" type="submit">Update</button>
            <a class="btn btn-ghost" href="{{ route('admin.tags.index') }}">Back</a>
        </div>

    </form>

</div>

@endsection