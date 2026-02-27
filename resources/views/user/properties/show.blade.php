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
@endphp

<style>
/* ===== USER PROPERTY DETAILS (ONE PAGE CSS) ===== */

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

/* Agent card */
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

/* Responsive */
@media (max-width: 980px){
  .up-grid{ grid-template-columns: 1fr; }
  .up-media{ height:280px; }
  .up-media img{ height:280px; }
}
</style>

<div class="up-grid">

  {{-- LEFT: PROPERTY --}}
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
    </div>

  </div>

  {{-- RIGHT: AGENT --}}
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