{{-- resources/views/layouts/user.blade.php --}}
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>@yield('title','User Panel')</title>

    {{-- ✅ DASHBOARD CSS --}}
    <link rel="stylesheet" href="{{ asset('assets/css/dashboard.css') }}">
</head>
<body>

<!-- {{-- ✅ LOADING SPINNER --}}
<div id="page-loader">
    <div class="loader"></div>
</div> -->

<div class="app">

    {{-- SIDEBAR --}}
    <aside class="sidebar">

        <div class="brand">
            <div class="brand-badge"></div>
            <div>
                <h1>Real Estate</h1>
                <p>User Panel</p>
            </div>
        </div>

        <nav class="nav">
            <a href="{{ route('user.dashboard') }}" class="{{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
                Dashboard
            </a>

            <a href="{{ route('user.properties.index') }}" class="{{ request()->routeIs('user.properties.*') ? 'active' : '' }}">
                Properties
            </a>

            <a href="{{ route('user.profile') }}" class="{{ request()->routeIs('user.profile') ? 'active' : '' }}">
                Profile
            </a>

            {{-- ❌ No Messages --}}
        </nav>

        <div class="sidebar-footer">
            Logged in as User
        </div>

    </aside>

    {{-- MAIN --}}
    <main class="main">

        <div class="topbar">
            <div class="page-title">
                <h2>@yield('pageTitle','Dashboard')</h2>
                <p>Welcome back 👋</p>
            </div>

            <div class="top-actions">
                <span class="pill">{{ auth()->user()->name }}</span>

                <form action="{{ route('logout') }}" method="POST" class="inline-form">
                    @csrf
                    <button type="submit" class="btn btn-danger">Logout</button>
                </form>
            </div>
        </div>

        {{-- Alerts --}}
        @if(session('success'))
            <div class="alert success"><strong>{{ session('success') }}</strong></div>
        @endif

        @if(session('error'))
            <div class="alert danger"><strong>{{ session('error') }}</strong></div>
        @endif

        @yield('content')

    </main>

</div>

{{-- ✅ DASHBOARD JS --}}
<script src="{{ asset('assets/js/dashboard.js') }}"></script>

</body>
</html>