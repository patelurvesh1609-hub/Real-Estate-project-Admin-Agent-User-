<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Admin Panel - Real Estate' }}</title>

    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
    @stack('styles')

    <script defer src="{{ asset('assets/js/admin.js') }}"></script>
</head>
<body>

<div class="app">

    {{-- Sidebar --}}
    <aside class="sidebar" id="sidebar">
        <div class="brand">
            <div class="brand-logo">RE</div>
            <div class="brand-text">
                <div class="brand-title">Real Estate</div>
                <div class="brand-sub">Admin Panel</div>
            </div>
        </div>

        <nav class="nav">
            <div class="nav-section">CONTENT</div>

            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
               href="{{ route('admin.dashboard') }}">
                <span class="dot"></span> Dashboard
            </a>

            <a class="nav-link {{ request()->routeIs('admin.tags.*') ? 'active' : '' }}"
               href="{{ route('admin.tags.index') }}">
                <span class="dot"></span> Tags
            </a>

            <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}"
               href="{{ route('admin.categories.index') }}">
                <span class="dot"></span> Categories
            </a>

            <a class="nav-link {{ request()->routeIs('admin.posts.*') ? 'active' : '' }}"
               href="{{ route('admin.posts.index') }}">
                <span class="dot"></span> Posts
            </a>

            <a class="nav-link {{ request()->routeIs('admin.features.*') ? 'active' : '' }}"
               href="{{ route('admin.features.index') }}">
                <span class="dot"></span> Features
            </a>

            <a class="nav-link {{ request()->routeIs('admin.properties.*') ? 'active' : '' }}"
               href="{{ route('admin.properties.index') }}">
                <span class="dot"></span> Properties
            </a>

            <a class="nav-link {{ request()->routeIs('admin.sliders.*') ? 'active' : '' }}"
               href="{{ route('admin.sliders.index') }}">
                <span class="dot"></span> Sliders
            </a>

            <a class="nav-link {{ request()->routeIs('admin.testimonials.*') ? 'active' : '' }}"
               href="{{ route('admin.testimonials.index') }}">
                <span class="dot"></span> Testimonials
            </a>

            <a class="nav-link {{ request()->routeIs('admin.galleries.*') ? 'active' : '' }}"
               href="{{ route('admin.galleries.index') }}">
                <span class="dot"></span> Galleries
            </a>

            <div class="nav-divider"></div>
            <div class="nav-section">ACCOUNT</div>

            <a class="nav-link {{ request()->routeIs('admin.profile.*') ? 'active' : '' }}"
               href="{{ route('admin.profile.edit') }}">
                <span class="dot"></span> Profile
            </a>

           

        </nav>
    </aside>

    {{-- Main --}}
    <main class="main">

        {{-- Topbar --}}
        <header class="topbar">
            <button class="icon-btn" type="button" id="sidebarToggle" aria-label="Toggle sidebar">☰</button>

            <div class="topbar-title">
                {{ $pageTitle ?? 'Dashboard' }}
            </div>

            <div class="topbar-right">
                <div class="pill">
                    <span class="pill-dot"></span>
                    <span>Online</span>
                </div>

                <div class="profile" id="profileMenu">
                    <button class="profile-btn" type="button">
                        <div class="avatar">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</div>
                        <div class="profile-text">
                            <div class="profile-name">{{ auth()->user()->name ?? 'Admin' }}</div>
                            <div class="profile-role">Admin</div>
                        </div>
                        <div class="caret">▾</div>
                    </button>

                    <div class="dropdown" id="dropdown">
                        <a href="{{ route('admin.profile.edit') }}" class="dd-link">Profile</a>
                       
                        <div class="dd-divider"></div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="dd-link danger" type="submit">Logout</button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        {{-- Content --}}
        <section class="content">
            @yield('content')
        </section>

        <footer class="footer">
            © {{ date('Y') }} Real Estate Admin
        </footer>

    </main>
</div>

@stack('scripts')
</body>
</html>