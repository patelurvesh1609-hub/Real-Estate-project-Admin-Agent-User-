@extends('layouts.admin', [
  'title' => 'Admin Dashboard - Real Estate',
  'pageTitle' => 'Dashboard'
])

@section('content')

<div class="card">
    <div class="topbar" style="margin-bottom:6px;">
        <div class="page-title">
            <h2>Welcome, {{ auth()->user()->name ?? 'Admin' }}</h2>
            <p>Manage properties, content, and settings from one place.</p>
        </div>

        <div class="top-actions">
            <a class="btn btn-primary" href="{{ route('admin.properties.create') }}">+ Add Property</a>
           
        </div>
    </div>
</div>

<div style="height:14px;"></div>

<div class="grid">
    <div class="card stat">
        <div>
            <h3>Total Properties</h3>
            <p class="sub">Active listings in system</p>
            <div class="num">{{ $totalProperties }}</div>
        </div>
        <span class="badge">Live</span>
    </div>

    <div class="card stat">
        <div>
            <h3>Total Agents</h3>
            <p class="sub">Registered agents</p>
            <div class="num">{{ $totalAgents }}</div>
        </div>
        <span class="badge">People</span>
    </div>

    <div class="card stat">
        <div>
            <h3>Total Users</h3>
            <p class="sub">Customers using portal</p>
            <div class="num">{{ $totalUsers }}</div>
        </div>
        <span class="badge">Accounts</span>
    </div>
</div>

<div style="height:14px;"></div>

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
    </div>
</div>

@endsection