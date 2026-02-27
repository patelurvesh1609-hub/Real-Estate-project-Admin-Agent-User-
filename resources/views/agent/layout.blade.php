<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title','Agent Panel')</title>
<link rel="stylesheet" href="{{ asset('assets/css/agent.css') }}"></head>
<body>

<div class="app">

    <aside class="sidebar">
        <div class="brand">
            <div class="brand-badge"></div>
            <div>
                <h1>Agent Panel</h1>
                <p>Manage your listings</p>
            </div>
        </div>

        <nav class="nav">
            <a href="{{ route('agent.dashboard') }}" class="{{ request()->routeIs('agent.dashboard') ? 'active' : '' }}">
                Dashboard <span>Home</span>
            </a>

            <a href="{{ route('agent.properties.index') }}" class="{{ request()->routeIs('agent.properties.*') ? 'active' : '' }}">
                Properties <span>Property</span>
            </a>

            
            <a href="{{ route('agent.profile') }}" class="{{ request()->routeIs('agent.profile') ? 'active' : '' }}">
                Profile <span>Account</span>
            </a>
        </nav>

        <div class="sidebar-footer">
           <form method="POST" action="{{ route('logout') }}">
    @csrf
    <button class="btn btn-ghost" type="submit">Logout</button>
</form>
        </div>
    </aside>

    <main class="main">

        <div class="topbar">
            <div class="page-title">
                <h2>@yield('page_title','Dashboard')</h2>
                <p>@yield('page_subtitle','Welcome back')</p>
            </div>

            <div class="top-actions">
                <span class="pill">{{ now()->format('d M Y') }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-ghost" type="submit">Logout</button>
                </form>
            </div>
        </div>

        @if(session('success'))
            <div class="alert success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert danger">{{ session('error') }}</div>
        @endif

        @yield('content')
    </main>

</div>

</body>
</html>