@extends('layouts.admin', [
    'title' => 'Property Details - Admin',
    'pageTitle' => 'Property Details'
])

@section('content')

@php
    $img = $property->image ? asset('uploads/'.$property->image) : null;

    $rawStatus = $property->status ?? 'inactive';
    $status = is_numeric($rawStatus)
        ? ((int) $rawStatus === 1 ? 'active' : 'inactive')
        : strtolower(trim((string) $rawStatus));

    $featured = (bool) ($property->is_featured ?? $property->featured ?? false);

    $avgRating = $property->ratings->avg('rating');
    $totalRatings = $property->ratings->count();
@endphp

<style>
.property-card{
    background:#0f1a2e;
    border-radius:16px;
    padding:25px;
    box-shadow:0 10px 30px rgba(0,0,0,.25);
}

.property-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
    gap:14px;
}

.property-header h2{
    margin:0;
    font-size:22px;
    color:#fff;
}

.meta{
    color:#a9b4d0;
    font-size:14px;
    margin-top:6px;
}

.btn{
    padding:8px 16px;
    border-radius:10px;
    text-decoration:none;
    font-size:14px;
    display:inline-block;
}

.btn-primary{
    background:linear-gradient(45deg,#6d5efc,#00d4ff);
    color:#fff;
}

.btn-dark{
    background:#1e293b;
    color:#fff;
}

.property-body{
    display:flex;
    gap:25px;
}

.property-image img{
    width:360px;
    height:280px;
    object-fit:cover;
    border-radius:14px;
    border:1px solid rgba(255,255,255,.08);
    display:block;
}

.no-img{
    width:360px;
    height:280px;
    border-radius:14px;
    border:1px solid rgba(255,255,255,.08);
    display:flex;
    justify-content:center;
    align-items:center;
    color:#a9b4d0;
    background:#111c33;
}

.info-grid{
    flex:1;
    display:grid;
    grid-template-columns:repeat(2,1fr);
    gap:15px;
}

.info-box{
    background:#111c33;
    border-radius:14px;
    padding:15px;
    border:1px solid rgba(255,255,255,.08);
}

.info-box label{
    font-size:13px;
    color:#a9b4d0;
    display:block;
    margin-bottom:5px;
}

.info-box p{
    margin:0;
    font-weight:600;
    color:#fff;
}

.full{
    grid-column:span 2;
}

.badge{
    padding:5px 12px;
    border-radius:20px;
    font-size:12px;
    display:inline-block;
}

.badge-success{
    background:rgba(34,197,94,.2);
    color:#22c55e;
}

.badge-danger{
    background:rgba(239,68,68,.2);
    color:#ef4444;
}

.rating-section{
    margin-top:24px;
    background:#111c33;
    border-radius:14px;
    padding:20px;
    border:1px solid rgba(255,255,255,.08);
}

.rating-summary{
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:15px;
    flex-wrap:wrap;
    margin-bottom:16px;
}

.rating-title{
    margin:0;
    color:#fff;
    font-size:18px;
}

.rating-value{
    font-size:24px;
    font-weight:800;
    color:#f59e0b;
    margin-top:6px;
}

.rating-count{
    color:#a9b4d0;
    font-size:14px;
    margin-top:4px;
}

.review-list{
    margin-top:10px;
}

.review-card{
    background:#0f1a2e;
    border:1px solid rgba(255,255,255,.08);
    border-radius:12px;
    padding:14px;
    margin-bottom:10px;
}

.review-head{
    display:flex;
    justify-content:space-between;
    gap:10px;
    flex-wrap:wrap;
    margin-bottom:8px;
}

.review-user{
    color:#fff;
    font-weight:700;
}

.review-date{
    color:#a9b4d0;
    font-size:12px;
    margin-top:2px;
}

.review-stars{
    color:#f59e0b;
    font-weight:700;
}

.review-text{
    color:#dbe4ff;
    font-size:14px;
    line-height:1.6;
}

.no-review{
    color:#a9b4d0;
    font-size:14px;
}

@media (max-width: 950px){
    .property-body{ flex-direction:column; }
    .property-image img, .no-img{ width:100%; height:240px; }
    .info-grid{ grid-template-columns:1fr; }
    .full{ grid-column:span 1; }
    .property-header{ flex-direction:column; align-items:flex-start; }
}
</style>

<div class="property-card">

    <div class="property-header">
        <div>
            <h2>{{ $property->title }}</h2>
            <p class="meta">
                Created: {{ $property->created_at?->format('d M Y') }}
                @if($property->agent)
                    · Agent: {{ $property->agent->name }}
                @endif
            </p>
        </div>

        <div>
            <a href="{{ route('admin.properties.edit', $property->id) }}" class="btn btn-primary">Edit</a>
            <a href="{{ route('admin.properties.index') }}" class="btn btn-dark">Back</a>
        </div>
    </div>

    <div class="property-body">

        <div class="property-image">
            @if($img)
                <img src="{{ $img }}" alt="Property Image">
            @else
                <div class="no-img">No Image Uploaded</div>
            @endif
        </div>

        <div class="info-grid">

            <div class="info-box">
                <label>Agent</label>
                <p>{{ $property->agent->name ?? '-' }}</p>
            </div>

            <div class="info-box">
                <label>Agent Phone</label>
                <p>{{ $property->agent->phone ?? '-' }}</p>
            </div>

            <div class="info-box">
                <label>Category</label>
                <p>{{ $property->category->name ?? '-' }}</p>
            </div>

            <div class="info-box">
                <label>Price</label>
                <p>₹ {{ number_format((float) ($property->price ?? 0)) }}</p>
            </div>

            <div class="info-box">
                <label>Location</label>
                <p>{{ $property->location ?? '-' }}</p>
            </div>

            <div class="info-box">
                <label>Status</label>
                <p>
                    @if($status === 'active')
                        <span class="badge badge-success">Active</span>
                    @else
                        <span class="badge badge-danger">Inactive</span>
                    @endif
                </p>
            </div>

            <div class="info-box">
                <label>Featured</label>
                <p>{{ $featured ? 'Yes' : 'No' }}</p>
            </div>

            <div class="info-box">
                <label>Rating</label>
                <p>
                    @if($totalRatings > 0)
                        ⭐ {{ number_format($avgRating, 1) }} / 5
                    @else
                        No ratings yet
                    @endif
                </p>
            </div>

            <div class="info-box full">
                <label>Address</label>
                <p>{{ $property->address ?? '-' }}</p>
            </div>

            <div class="info-box full">
                <label>Description</label>
                <p>{{ $property->description ?: 'No description added.' }}</p>
            </div>

        </div>
    </div>

    <div class="rating-section">
        <div class="rating-summary">
            <div>
                <h3 class="rating-title">Customer Ratings & Reviews</h3>
                @if($totalRatings > 0)
                    <div class="rating-value">⭐ {{ number_format($avgRating, 1) }} / 5</div>
                    <div class="rating-count">{{ $totalRatings }} review(s)</div>
                @else
                    <div class="rating-count">No ratings yet</div>
                @endif
            </div>
        </div>

        <div class="review-list">
            @forelse($property->ratings->sortByDesc('created_at') as $rating)
                <div class="review-card">
                    <div class="review-head">
                        <div>
                            <div class="review-user">{{ $rating->user->name ?? 'User' }}</div>
                            <div class="review-date">{{ $rating->created_at?->format('d M Y, h:i A') }}</div>
                        </div>

                        <div class="review-stars">
                            {{ str_repeat('★', (int) $rating->rating) }}{{ str_repeat('☆', 5 - (int) $rating->rating) }}
                        </div>
                    </div>

                    <div class="review-text">
                        {{ $rating->review ?: 'No written review.' }}
                    </div>
                </div>
            @empty
                <div class="no-review">No customer reviews available.</div>
            @endforelse
        </div>
    </div>

</div>

@endsection