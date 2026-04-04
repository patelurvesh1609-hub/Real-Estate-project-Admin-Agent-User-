<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Agent Panel - SmartEstate Portal' }}</title>

    {{-- CSS --}}
    <link rel="stylesheet" href="{{ asset('assets/css/agent.css') }}">
</head>

<body>

{{-- ================= TOP NAVBAR ================= --}}
<header class="topbar">
    <div class="brand">
        <div class="logo">SE</div>

        <div>
            <h3>SmartEstate Portal</h3>
            <small>Agent Panel</small>
        </div>
    </div>

    <div class="top-actions">
        <span class="date">{{ now()->format('d M Y') }}</span>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn logout-btn">Logout</button>
        </form>
    </div>
</header>

{{-- ================= LAYOUT ================= --}}
<div class="layout">

    {{-- ===== SIDEBAR ===== --}}
    <aside class="sidebar">

        <a href="{{ url('/agent/dashboard') }}"
           class="menu-link {{ request()->is('agent/dashboard') ? 'active' : '' }}">
            Dashboard
            <span>Home</span>
        </a>

        <a href="{{ route('agent.properties.index') }}"
           class="menu-link {{ request()->is('agent/properties*') ? 'active' : '' }}">
            Properties
            <span>Manage Listings</span>
        </a>

        <a href="{{ url('/agent/profile') }}"
           class="menu-link {{ request()->is('agent/profile*') ? 'active' : '' }}">
            Profile
            <span>Account Settings</span>
        </a>

        <div class="menu-divider"></div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="menu-link logout full">
                Logout
            </button>
        </form>

    </aside>

    {{-- ===== MAIN CONTENT ===== --}}
    <main class="main-content">

        <div class="page-header">
            <h2>{{ $pageTitle ?? 'Dashboard' }}</h2>

            @hasSection('actions')
                <div>@yield('actions')</div>
            @endif
        </div>

        {{-- PAGE CONTENT --}}
        @yield('content')

    </main>

</div>

</body>
</html>