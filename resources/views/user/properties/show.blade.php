@extends('layouts.user')
@section('title', $property->title ?? 'Property Details')
@section('pageTitle','Property Details')

@section('content')

@php
  $img = !empty($property->image) ? asset('uploads/'.$property->image) : null;

  $statusRaw = $property->status ?? 'inactive';
  $status = is_numeric($statusRaw) ? ((int)$statusRaw === 1 ? 'active' : 'inactive') : strtolower(trim((string)$statusRaw));
  $isActive = $status === 'active';

  $featured = (bool) ($property->is_featured ?? $property->featured ?? false);

  $agent = $property->agent ?? null;
  $agentName = $agent->name ?? 'Agent';

  $avgRating = $property->ratings->avg('rating');
  $totalRatings = $property->ratings->count();
  $userRating = auth()->check() ? $property->ratings->where('user_id', auth()->id())->first() : null;
@endphp

<style>
.up-grid{
  display:grid;
  grid-template-columns: 1.4fr 1fr;
  gap:14px;
}

.up-media{
  height:360px;
  overflow:hidden;
  border-radius:14px;
  background:rgba(255,255,255,.04);
  display:flex;
  align-items:center;
  justify-content:center;
}

.up-media img{
  width:100%;
  height:360px;
  object-fit:cover;
  display:block;
}

.up-noimg{
  color:var(--muted);
  font-size:13px;
}

.up-body{ margin-top:12px; }

.up-title{ margin:0 0 6px; }
.up-location{ margin:0 0 10px; }

.up-tags{
  display:flex;
  gap:10px;
  flex-wrap:wrap;
  align-items:center;
}

.up-price{
  margin-top:12px;
  font-size:20px;
  font-weight:900;
}

.up-section{ margin-top:12px; }
.up-section h4{ margin:0 0 6px; }

.up-desc{
  line-height:1.7;
}

.up-agent-row{
  display:flex;
  gap:12px;
  align-items:center;
}

.up-agent-avatar{
  width:56px;
  height:56px;
  border-radius:14px;
  object-fit:cover;
  border:1px solid var(--line);
}

.up-agent-name{ font-weight:800; }
.up-agent-email{ font-size:13px; }

.up-agent-block{ margin-top:14px; }
.up-agent-label{ font-size:12px; }
.up-agent-phone{ font-weight:700; }

.rating-summary{
  margin-top:14px;
  padding:14px;
  border:1px solid var(--line);
  border-radius:14px;
  background:rgba(255,255,255,.03);
}

.rating-big{
  font-size:22px;
  font-weight:800;
}

.rating-stars{
  display:flex;
  flex-direction:row-reverse;
  justify-content:flex-end;
  gap:4px;
  margin:8px 0 10px;
}

.rating-stars input{
  display:none;
}

.rating-stars label{
  font-size:28px;
  color:#cbd5e1;
  cursor:pointer;
  transition:.2s ease;
}

.rating-stars input:checked ~ label,
.rating-stars label:hover,
.rating-stars label:hover ~ label{
  color:#f59e0b;
}

.review-textarea{
  width:100%;
  min-height:100px;
  border:1px solid var(--line);
  border-radius:12px;
  padding:12px;
  outline:none;
  background:transparent;
  color:inherit;
  resize:vertical;
}

.review-list{
  margin-top:16px;
}

.review-card{
  border:1px solid var(--line);
  border-radius:14px;
  padding:12px;
  margin-bottom:10px;
  background:rgba(255,255,255,.03);
}

.review-head{
  display:flex;
  justify-content:space-between;
  gap:10px;
  margin-bottom:6px;
  flex-wrap:wrap;
}

.review-name{
  font-weight:700;
}

.review-stars{
  color:#f59e0b;
  font-weight:700;
}

.review-date{
  font-size:12px;
  color:var(--muted);
}

@media (max-width: 980px){
  .up-grid{ grid-template-columns: 1fr; }
  .up-media{ height:280px; }
  .up-media img{ height:280px; }
}
</style>

<div class="up-grid">

  <div class="card">
    <div class="up-media">
      @if($img)
        <img src="{{ $img }}" alt="{{ $property->title }}">
      @else
        <span class="up-noimg">No Image</span>
      @endif
    </div>

    <div class="up-body">
      <h2 class="up-title">{{ $property->title }}</h2>
      <p class="muted up-location">{{ $property->location ?? '-' }}</p>

      <div class="up-tags">
        <span class="badge">{{ $property->category->name ?? 'Uncategorized' }}</span>

        @if($isActive)
          <span class="badge success">Active</span>
        @else
          <span class="badge warn">Inactive</span>
        @endif

        @if($featured)
          <span class="badge success">Featured</span>
        @endif
      </div>

      <div class="up-price">
        ₹ {{ number_format((float)($property->price ?? 0), 2) }}
      </div>

      <div class="up-section">
        <h4>Description</h4>
        <div class="muted up-desc">
          {{ $property->description ?? 'No description.' }}
        </div>
      </div>

      <div class="rating-summary">
        <div class="rating-big">
          @if($totalRatings > 0)
            ⭐ {{ number_format($avgRating, 1) }} / 5
          @else
            No ratings yet
          @endif
        </div>
        <div class="muted">{{ $totalRatings }} rating(s)</div>
      </div>

      <div class="up-section">
        <h4>{{ $userRating ? 'Update Your Rating' : 'Add Your Rating' }}</h4>

        <form action="{{ route('user.properties.rating.store', $property->id) }}" method="POST">
          @csrf

          <div class="rating-stars">
            @for($i = 5; $i >= 1; $i--)
              <input
                type="radio"
                name="rating"
                value="{{ $i }}"
                id="star{{ $i }}"
                {{ (int) old('rating', $userRating->rating ?? 0) === $i ? 'checked' : '' }}
              >
              <label for="star{{ $i }}">★</label>
            @endfor
          </div>

          @error('rating')
            <div class="muted" style="color:#ef4444; margin-bottom:8px;">{{ $message }}</div>
          @enderror

          <textarea
            name="review"
            class="review-textarea"
            placeholder="Write your review..."
          >{{ old('review', $userRating->review ?? '') }}</textarea>

          @error('review')
            <div class="muted" style="color:#ef4444; margin-top:8px;">{{ $message }}</div>
          @enderror

          <div style="margin-top:12px;">
            <button type="submit" class="btn">
              {{ $userRating ? 'Update Rating' : 'Submit Rating' }}
            </button>
          </div>
        </form>
      </div>

      <div class="review-list">
        <h4>Customer Reviews</h4>

        @forelse($property->ratings->sortByDesc('created_at') as $rating)
          <div class="review-card">
            <div class="review-head">
              <div>
                <div class="review-name">{{ $rating->user->name ?? 'User' }}</div>
                <div class="review-date">{{ $rating->created_at?->format('d M Y, h:i A') }}</div>
              </div>
              <div class="review-stars">
                {{ str_repeat('★', (int) $rating->rating) }}{{ str_repeat('☆', 5 - (int) $rating->rating) }}
              </div>
            </div>

            <div class="muted">
              {{ $rating->review ?: 'No written review.' }}
            </div>
          </div>
        @empty
          <div class="muted">No reviews yet.</div>
        @endforelse
      </div>
    </div>
  </div>

  <div class="card">
    <h3 style="margin-top:0;">Agent</h3>

    <div class="up-agent-row">
      @if(!empty($agent) && !empty($agent->photo))
        <img src="{{ Storage::url($agent->photo) }}" alt="Agent" class="up-agent-avatar">
      @else
        <img
          src="https://ui-avatars.com/api/?name={{ urlencode($agentName) }}"
          alt="Agent"
          class="up-agent-avatar"
        >
      @endif

      <div>
        <div class="up-agent-name">{{ $agent->name ?? 'N/A' }}</div>
        <div class="muted up-agent-email">{{ $agent->email ?? '' }}</div>
      </div>
    </div>

    <div class="up-agent-block">
      <div class="muted up-agent-label">Phone</div>
      <div class="up-agent-phone">{{ $agent->phone ?? 'N/A' }}</div>
    </div>

    <div class="up-agent-block">
      <a class="btn btn-ghost" href="{{ route('user.properties.index') }}">Back</a>
    </div>
  </div>

</div>

@endsection