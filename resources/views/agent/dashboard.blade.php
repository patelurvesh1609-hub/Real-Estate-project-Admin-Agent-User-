@extends('agent.layout')

@section('title','Agent Dashboard - SmartEstate Portal')
@section('page_title','Dashboard')
@section('page_subtitle','Overview of your account')

@section('content')
<div class="grid">
    <a href="{{ route('agent.properties.index') }}" style="text-decoration:none; color:inherit; display:block;">
        <div class="card stat" style="cursor:pointer; transition:0.3s;">
            <div>
                <h3>Total Properties</h3>
                <p class="sub">All listings created by you</p>
                <div class="num">{{ $totalProperties ?? 0 }}</div>
            </div>
            <span class="badge success">Active</span>
        </div>
    </a>

    <div class="card stat">
        <div>
            <h3>Featured</h3>
            <p class="sub">Featured listings</p>
            <div class="num">{{ $featuredCount ?? 0 }}</div>
        </div>
        <span class="badge warn">Boost</span>
    </div>

    <div class="card stat">
        <div>
            <h3>Pending</h3>
            <p class="sub">Awaiting approval</p>
            <div class="num">{{ $pendingCount ?? 0 }}</div>
        </div>
        <span class="badge">Review</span>
    </div>
</div>

<div style="height:14px;"></div>

<style>
    .card.stat:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.12);
    }
</style>
@endsection