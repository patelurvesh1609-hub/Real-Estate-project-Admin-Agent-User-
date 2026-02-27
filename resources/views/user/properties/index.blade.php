@extends('layouts.user')
@section('title','Properties')
@section('pageTitle','Properties')

@section('content')
<div class="card">

  <div class="topbar" style="margin-bottom:12px;">
    <div class="page-title">
      <h2>All Properties</h2>
      <p>Browse listings (view only).</p>
    </div>

    <form method="GET" action="{{ route('user.properties.index') }}" style="display:flex; gap:10px;">
      <input class="input" type="text" name="q" value="{{ $q ?? '' }}" placeholder="Search title..." />
      <button class="btn btn-primary">Search</button>
    </form>
  </div>

  <div class="grid" style="display:grid; grid-template-columns:repeat(3,1fr); gap:14px;">
    @forelse($properties as $item)
      <a href="{{ route('user.properties.show', $item->id) }}" class="card" style="text-decoration:none; display:block;">

        <div style="height:160px; overflow:hidden; border-radius:14px; background:rgba(255,255,255,.04); display:flex; align-items:center; justify-content:center;">
          @if(!empty($item->image))
            <img
              src="{{ asset('uploads/'.$item->image) }}"
              style="width:100%; height:160px; object-fit:cover;"
              alt="{{ $item->title }}"
            />
          @else
            <span style="color:var(--muted); font-size:13px;">No Image</span>
          @endif
        </div>

        <div style="padding-top:10px;">
          <h3 style="margin:0 0 6px;">{{ $item->title }}</h3>

          <p class="muted" style="margin:0;">
            {{ $item->location ?? '-' }}
          </p>

          <div style="display:flex; justify-content:space-between; align-items:center; margin-top:10px;">
            <div style="font-weight:800;">₹ {{ number_format((float)($item->price ?? 0), 2) }}</div>

            @if(($item->status ?? '') === 'active')
              <span class="badge success">Active</span>
            @else
              <span class="badge warn">Inactive</span>
            @endif
          </div>
        </div>

      </a>
    @empty
      <div class="muted">No properties found.</div>
    @endforelse
  </div>

  <div style="height:12px;"></div>
  {{ $properties->links() }}

</div>
@endsection