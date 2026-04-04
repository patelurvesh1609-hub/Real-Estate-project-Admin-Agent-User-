@extends('agent.layout')

@section('content')

@if(session('success'))
<div class="alert success">
    <strong>{{ session('success') }}</strong>
</div>
@endif

<div class="card">
    <div class="topbar" style="margin-bottom:12px;">
        <div class="page-title">
            <h2>My Properties</h2>
            <p>Manage your own listings.</p>
        </div>

        <div class="top-actions">
            <a href="{{ route('agent.properties.create') }}" class="btn btn-primary">
                + Add Property
            </a>
        </div>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th style="width:110px;">Image</th>
                    <th>Title</th>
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
                <tr class="click-row" onclick="window.location='{{ route('agent.properties.show',$p->id) }}'">

                    <td onclick="event.stopPropagation();">
                        @if($p->image)
                            <img src="{{ asset('uploads/'.$p->image) }}" class="table-thumb" alt="Property Image">
                        @else
                            <span style="color:var(--muted); font-size:13px;">No Image</span>
                        @endif
                    </td>

                    <td style="font-weight:800;">{{ $p->title }}</td>

                    <td style="color:var(--muted);">
                        {{ $p->category?->name ?? '-' }}
                    </td>

                    <td>₹ {{ number_format((float)$p->price, 2) }}</td>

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

                    <td>
                        @if($p->status === 'active')
                            <span class="badge success">Active</span>
                        @else
                            <span class="badge warn">Inactive</span>
                        @endif
                    </td>

                    <td>
                        @if($p->is_featured)
                            <span class="badge success">Yes</span>
                        @else
                            <span class="badge">No</span>
                        @endif
                    </td>

                    <td onclick="event.stopPropagation();">
                        <div class="actions">
                            <a href="{{ route('agent.properties.show',$p->id) }}" class="btn btn-primary">View</a>
                            <a href="{{ route('agent.properties.edit',$p->id) }}" class="btn">Edit</a>

                            <form class="inline-form"
                                  action="{{ route('agent.properties.destroy',$p->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Delete this property?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Delete</button>
                            </form>
                        </div>
                    </td>

                </tr>
            @empty
                <tr>
                    <td colspan="8" style="padding:14px;color:var(--muted);">
                        No properties found.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div style="height:12px;"></div>
    {{ $properties->links() }}

</div>

<style>
.click-row{
    cursor:pointer;
    transition:.15s ease;
}
.click-row:hover{
    background:rgba(255,255,255,.03);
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