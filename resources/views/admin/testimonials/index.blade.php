@extends('layouts.admin', [
  'title' => 'Testimonials - Admin',
  'pageTitle' => 'Testimonials'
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
            <h2>Manage Testimonials</h2>
            <p>Customer reviews for homepage.</p>
        </div>

        <div class="top-actions">
            <a href="{{ route('admin.testimonials.create') }}" class="btn btn-primary">
                + Add Testimonial
            </a>
        </div>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
          
                    <th style="width:110px;">Photo</th>
                    <th>Name</th>
                    <th>Role</th>
                    <th style="width:120px;">Rating</th>
                    <th style="width:140px;">Status</th>
                    <th style="width:240px;">Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse($testimonials as $t)
                    <tr>
                      

                        <td>
                            @if($t->photo)
                                <img src="{{ asset('storage/' . $t->photo) }}" class="avatar-thumb" alt="">
                            @else
                                <span style="color:var(--muted); font-size:13px;">No Photo</span>
                            @endif
                        </td>

                        <td style="font-weight:850;">
                            {{ $t->name }}
                        </td>

                        <td style="color:var(--muted);">
                            {{ $t->role ?: '-' }}
                        </td>

                        <td>
                            {{ $t->rating }}/5
                        </td>

                        <td>
                            @if($t->status === 'active')
                                <span class="badge success">Active</span>
                            @else
                                <span class="badge warn">Inactive</span>
                            @endif
                        </td>

                        <td>
                            <div class="actions">
                                <a href="{{ route('admin.testimonials.edit', $t->id) }}" class="btn">
                                    Edit
                                </a>

                                <form class="inline-form"
                                      action="{{ route('admin.testimonials.destroy', $t->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Delete this testimonial?')">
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
                        <td colspan="7" style="padding:14px;color:var(--muted);">
                            No testimonials found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="height:12px;"></div>
    {{ $testimonials->links() }}

</div>

@endsection