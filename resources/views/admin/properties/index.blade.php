@extends('layouts.admin', [
  'title' => 'Properties - Admin',
  'pageTitle' => 'Properties'
])

@section('content')

{{-- SUCCESS MESSAGE --}}
@if(session('success'))
<div class="alert success">
    <strong>{{ session('success') }}</strong>
</div>
@endif

<div class="card">

    {{-- HEADER --}}
    <div class="topbar" style="margin-bottom:12px;">
        <div class="page-title">
            <h2>Manage Properties</h2>
            <p>Add, update and delete listings.</p>
        </div>

        <div class="top-actions">
            <a href="{{ route('admin.properties.create') }}" class="btn btn-primary">
                + Add Property
            </a>
        </div>
    </div>

    {{-- TABLE --}}
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th style="width:110px;">Image</th>
                    <th>Title</th>
                    <th>Agent</th>
                    <th>Category</th>
                    <th style="width:140px;">Price</th>
                    <th style="width:130px;">Rating</th>
                    <th style="width:120px;">Status</th>
                    <th style="width:120px;">Featured</th>
                    <th style="width:240px;">Action</th>
                </tr>
            </thead>

            <tbody>
            @forelse($properties as $p)

                <tr class="click-row"
                    onclick="window.location='{{ route('admin.properties.show',$p->id) }}'">

                    {{-- IMAGE --}}
                    <td onclick="event.stopPropagation();">
                        @if($p->image)
                            <img
                                src="{{ asset('uploads/'.$p->image) }}"
                                class="table-thumb"
                                alt="Property Image">
                        @else
                            <span style="color:var(--muted); font-size:13px;">
                                No Image
                            </span>
                        @endif
                    </td>

                    {{-- TITLE --}}
                    <td style="font-weight:800;">
                        {{ $p->title }}
                    </td>

                    {{-- AGENT --}}
                    <td style="color:var(--muted);">
                        {{ $p->agent?->name ?? '-' }}
                    </td>

                    {{-- CATEGORY --}}
                    <td style="color:var(--muted);">
                        {{ $p->category?->name ?? '-' }}
                    </td>

                    {{-- PRICE --}}
                    <td>
                        ₹ {{ number_format((float)$p->price, 2) }}
                    </td>

                    {{-- RATING --}}
                    <td>
                        @php
                            $avgRating = $p->ratings->avg('rating');
                            $totalRatings = $p->ratings->count();
                        @endphp

                        @if($totalRatings > 0)
                            <div style="line-height:1.4;">
                                <div style="color:#f59e0b; font-weight:700;">
                                    ⭐ {{ number_format($avgRating, 1) }}
                                </div>
                                <small style="color:var(--muted);">
                                    {{ $totalRatings }} review(s)
                                </small>
                            </div>
                        @else
                            <span style="color:var(--muted);">No rating</span>
                        @endif
                    </td>

                    {{-- STATUS --}}
                    <td>
                        @if($p->status === 'active')
                            <span class="badge success">Active</span>
                        @else
                            <span class="badge warn">Inactive</span>
                        @endif
                    </td>

                    {{-- FEATURED --}}
                    <td>
                        @if($p->is_featured)
                            <span class="badge success">Yes</span>
                        @else
                            <span class="badge">No</span>
                        @endif
                    </td>

                    {{-- ACTIONS --}}
                    <td onclick="event.stopPropagation();">
                        <div class="actions">

                            <a href="{{ route('admin.properties.show',$p->id) }}"
                               class="btn btn-primary">
                                View
                            </a>

                            <a href="{{ route('admin.properties.edit',$p->id) }}"
                               class="btn">
                                Edit
                            </a>

                            <form class="inline-form"
                                  action="{{ route('admin.properties.destroy',$p->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Delete this property?')">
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
                    <td colspan="9" style="padding:14px;color:var(--muted);">
                        No properties found.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{-- PAGINATION --}}
    <div style="height:12px;"></div>
    {{ $properties->links() }}

</div>

{{-- ROW HOVER STYLE --}}
<style>
.click-row{
    cursor:pointer;
    transition: .15s ease;
}
.click-row:hover{
    background: rgba(255,255,255,.03);
}

.table-thumb{
    width:70px;
    height:55px;
    object-fit:cover;
    border-radius:10px;
    border:1px solid var(--line);
}
</style>

@endsection