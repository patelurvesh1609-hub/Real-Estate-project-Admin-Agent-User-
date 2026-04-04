@extends('layouts.admin', [
  'title' => 'Admin Dashboard - SmartEstate Portal',
  'pageTitle' => 'Dashboard'
])

@section('content')

{{-- ================= WELCOME CARD ================= --}}
<div class="card">
    <div class="topbar" style="margin-bottom:6px;">
        <div class="page-title">
            <h2>Welcome, {{ auth()->user()->name ?? 'Admin' }}</h2>
            <p>Manage SmartEstate Portal efficiently from one place.</p>
        </div>

        <div class="top-actions">
            <a class="btn btn-primary" href="{{ route('admin.properties.create') }}">
                + Add Property
            </a>
        </div>
    </div>
</div>

<div style="height:14px;"></div>

{{-- ================= STATS CARDS ================= --}}
<div class="grid">

    {{-- PROPERTIES --}}
    <a href="{{ route('admin.properties.index') }}" style="text-decoration:none; color:inherit;">
        <div class="card stat hover-card">
            <div>
                <h3>Total Properties</h3>
                <p class="sub">Active listings in system</p>
                <div class="num">{{ $totalProperties }}</div>
            </div>
            <span class="badge">Live</span>
        </div>
    </a>

    {{-- AGENTS --}}
    <a href="{{ route('admin.agents.index') }}" style="text-decoration:none; color:inherit;">
        <div class="card stat hover-card">
            <div>
                <h3>Total Agents</h3>
                <p class="sub">Registered agents</p>
                <div class="num">{{ $totalAgents }}</div>
            </div>
            <span class="badge">People</span>
        </div>
    </a>

    {{-- USERS --}}
    <a href="{{ route('admin.users.index') }}" style="text-decoration:none; color:inherit;">
        <div class="card stat hover-card">
            <div>
                <h3>Total Users</h3>
                <p class="sub">Customers using portal</p>
                <div class="num">{{ $totalUsers }}</div>
            </div>
            <span class="badge">Accounts</span>
        </div>
    </a>

</div>

<div style="height:14px;"></div>

{{-- ================= QUICK ACTIONS ================= --}}
<div class="card">
    <div class="topbar" style="margin-bottom:10px;">
        <div class="page-title">
            <h2 style="font-size:16px;">Quick Actions</h2>
            <p>Jump to common admin tasks.</p>
        </div>
    </div>

    <div class="top-actions" style="justify-content:flex-start; flex-wrap:wrap;">
        <a href="{{ route('admin.properties.index') }}" class="btn">Manage Properties</a>
        <a href="{{ route('admin.categories.index') }}" class="btn">Manage Categories</a>
        <a href="{{ route('admin.tags.index') }}" class="btn">Manage Tags</a>
        <a href="{{ route('admin.agents.index') }}" class="btn">Manage Agents</a>
        <a href="{{ route('admin.users.index') }}" class="btn">Manage Users</a>
    </div>
</div>

@endsection