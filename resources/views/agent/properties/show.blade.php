@extends('agent.layout')

@section('content')

@php
  $img = $property->image ? asset('uploads/'.$property->image) : null;

  $status = strtolower($property->status ?? 'inactive');
  $featured = (bool) ($property->is_featured ?? false);
@endphp

<style>
/* ===== Agent Property Details ===== */

.pd-card{ padding:18px; }

.pd-head{
  display:flex;
  justify-content:space-between;
  align-items:flex-start;
  gap:14px;
  border-bottom:1px solid var(--line);
  padding-bottom:14px;
  margin-bottom:16px;
}

.pd-title{
  margin:0;
  font-size:22px;
  font-weight:800;
}

.pd-meta{
  margin:6px 0 0;
  color:var(--muted);
  font-size:13px;
}

.pd-actions{ display:flex; gap:10px; flex-wrap:wrap; }

.pd-body{
  display:grid;
  grid-template-columns:minmax(340px,520px) minmax(360px,1fr);
  gap:18px;
  align-items:start;
}

/* Image */
.pd-media{
  border:1px solid var(--line);
  border-radius:var(--radius);
  overflow:hidden;
  background:rgba(255,255,255,.02);
}

.pd-media img{
  width:100%;
  height:320px;
  object-fit:cover;
  display:block;
}

.pd-noimg{
  height:320px;
  display:flex;
  align-items:center;
  justify-content:center;
  color:var(--muted);
}

/* Info Grid */
.pd-grid{
  display:grid;
  grid-template-columns:repeat(2, minmax(180px,1fr));
  gap:12px;
}

.pd-item{
  border:1px solid var(--line);
  border-radius:14px;
  padding:12px;
  background:rgba(255,255,255,.02);
}

.pd-label{
  display:block;
  color:var(--muted);
  font-size:12px;
  margin-bottom:6px;
}

.pd-value{
  display:block;
  font-weight:750;
}

/* Description */
.pd-desc{
  border:1px solid var(--line);
  border-radius:14px;
  padding:12px;
  background:rgba(255,255,255,.02);
}

.pd-text{
  margin-top:6px;
  line-height:1.7;
}

/* Badge */
.badge{
  padding:4px 10px;
  border-radius:20px;
  font-size:12px;
  display:inline-block;
}

.badge-active{
  background:rgba(34,197,94,.2);
  color:#22c55e;
}

.badge-inactive{
  background:rgba(239,68,68,.2);
  color:#ef4444;
}

/* Responsive */
@media(max-width:980px){
  .pd-body{ grid-template-columns:1fr; }
  .pd-grid{ grid-template-columns:1fr; }
}
</style>

<div class="grid">
  <div class="card pd-card">

    {{-- Header --}}
    <div class="pd-head">
      <div>
        <h2 class="pd-title">{{ $property->title }}</h2>
        <p class="pd-meta">
          Created: {{ $property->created_at?->format('d M Y') }}
        </p>
      </div>

      <div class="pd-actions">
        <a href="{{ route('agent.properties.edit',$property->id) }}" class="btn btn-primary">Edit</a>
        <a href="{{ route('agent.properties.index') }}" class="btn">Back</a>
      </div>
    </div>

    {{-- Body --}}
    <div class="pd-body">

      {{-- Image --}}
      <div class="pd-media">
        @if($img)
          <img src="{{ $img }}" alt="Property image">
        @else
          <div class="pd-noimg">No Image Uploaded</div>
        @endif
      </div>

      {{-- Info --}}
      <div style="display:flex; flex-direction:column; gap:14px;">

        <div class="pd-grid">

          <div class="pd-item">
            <span class="pd-label">Category</span>
            <span class="pd-value">{{ $property->category?->name ?? '-' }}</span>
          </div>

          <div class="pd-item">
            <span class="pd-label">Price</span>
            <span class="pd-value">₹ {{ number_format($property->price) }}</span>
          </div>

          <div class="pd-item">
            <span class="pd-label">Location</span>
            <span class="pd-value">{{ $property->location ?? '-' }}</span>
          </div>

          <div class="pd-item">
            <span class="pd-label">Status</span>
            <span class="badge {{ $status == 'active' ? 'badge-active' : 'badge-inactive' }}">
              {{ ucfirst($status) }}
            </span>
          </div>

          <div class="pd-item">
            <span class="pd-label">Featured</span>
            <span class="pd-value">{{ $featured ? 'Yes' : 'No' }}</span>
          </div>

          <div class="pd-item">
            <span class="pd-label">Address</span>
            <span class="pd-value">{{ $property->address ?? '-' }}</span>
          </div>

        </div>

        <div class="pd-desc">
          <span class="pd-label">Description</span>
          <div class="pd-text">
            {{ $property->description ?: 'No description added.' }}
          </div>
        </div>

      </div>

    </div>
  </div>
</div>

@endsection