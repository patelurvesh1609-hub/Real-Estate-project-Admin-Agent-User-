@extends('layouts.admin', [
  'title' => 'Sliders - Admin',
  'pageTitle' => 'Sliders'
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
            <h2>Manage Sliders</h2>
            <p>Upload homepage slider images.</p>
        </div>

        <div class="top-actions">
            <a href="{{ route('admin.sliders.create') }}" class="btn btn-primary">
                + Add Slider
            </a>
        </div>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th style="width:160px;">Image</th>
                    <th>Title</th>
                    <th style="width:120px;">Order</th>
                    <th style="width:140px;">Status</th>
                    <th style="width:240px;">Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse($sliders as $s)
                    <tr>

                        <td>
                            <img src="{{ asset('storage/' . $s->image) }}" class="slider-thumb" alt="">
                        </td>

                        <td style="font-weight:800;">
                            {{ $s->title ?: '-' }}
                        </td>

                        <td style="color:var(--muted);">
                            {{ $s->sort_order }}
                        </td>

                        <td>
                            @if($s->status === 'active')
                                <span class="badge success">Active</span>
                            @else
                                <span class="badge warn">Inactive</span>
                            @endif
                        </td>

                        <td>
                            <div class="actions">
                                <a href="{{ route('admin.sliders.edit', $s->id) }}" class="btn">
                                    Edit
                                </a>

                                <form class="inline-form"
                                      action="{{ route('admin.sliders.destroy', $s->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Delete this slider?')">
                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-danger" type="submit">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="padding:14px;color:var(--muted);">
                            No sliders found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="height:12px;"></div>
    {{ $sliders->links() }}

</div>

@endsection