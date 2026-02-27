@extends('layouts.admin', [
  'title' => 'Edit Feature - Admin',
  'pageTitle' => 'Edit Feature'
])

@section('content')

<div class="card form-card">

    <div class="page-title" style="margin-bottom:12px;">
        <h2>Edit Feature</h2>
        <p>Update feature name and save.</p>
    </div>

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="alert danger">
            <div style="font-weight:700;margin-bottom:6px;">
                Please fix the following:
            </div>

            <ul style="margin:0;padding-left:18px;">
                @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.features.update', $feature->id) }}">
        @csrf
        @method('PUT')

        <div class="form-grid">
            <div class="field full">
                <label for="name">Feature Name</label>

                <input
                    id="name"
                    type="text"
                    name="name"
                    value="{{ old('name', $feature->name) }}"
                    placeholder="e.g. Swimming Pool"
                    required
                >

                <p class="help">Modify the feature name and click update.</p>
            </div>
        </div>

        <div class="top-actions" style="margin-top:14px;">
            <button class="btn btn-primary" type="submit">
                Update
            </button>

            <a class="btn btn-ghost" href="{{ route('admin.features.index') }}">
                Back
            </a>
        </div>

    </form>

</div>

@endsection