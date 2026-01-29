<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $siteSettings['site_name'] ?? 'Toonga' }} - Admin</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet">
    @include('partials.vite', ['assets' => ['resources/css/app.css','resources/js/app.js']])
    <style>
        .admin-shell { min-height: 100vh; background: #0f172a; color: #f8fafc; }
        .admin-shell a { color: inherit; }
        .admin-nav { width: 260px; background: #0f172a; border-right: 1px solid rgba(255,255,255,0.08); }
        .admin-nav h2 { font-size: 1.1rem; letter-spacing: 0.1em; text-transform: uppercase; margin-bottom: 0.75rem; }
        .admin-nav ul { list-style: none; padding: 0; margin: 0; }
        .admin-nav li + li { margin-top: 0.25rem; }
        .admin-nav a { display: block; padding: 0.65rem 1rem; border-radius: 0.5rem; transition: background 0.2s; }
        .admin-nav a.active, .admin-nav a:focus, .admin-nav a:hover { background: rgba(248,250,252,0.1); }
        .admin-nav ul ul { margin-top: 0.35rem; }
        .admin-nav ul ul li a { padding-left: 1.5rem; font-size: 0.9rem; }
        .admin-content { flex: 1; background: #f8fafc; color: #0f172a; display: flex; flex-direction: column; }
        .admin-header { padding: 1.25rem 1.5rem; border-bottom: 1px solid #e2e8f0; background: #fff; }
        .admin-body { padding: 1.5rem; flex: 1; }
    </style>
    @stack('head')
</head>
<body class="admin-shell">
    <div class="flex">
        <aside class="admin-nav p-6">
            <div class="mb-6">
                <div class="text-lg font-semibold">Toonga Admin</div>
                <div class="text-xs text-slate-400">{{ $siteSettings['site_tagline'] ?? 'Manage your marketplace' }}</div>
            </div>
            <nav>
                <ul>
                    <li><a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a></li>
                    <li><a href="{{ route('admin.ads') }}" class="{{ request()->routeIs('admin.ads*') ? 'active' : '' }}">Ads</a></li>
                    <li><a href="{{ route('admin.partners') }}" class="{{ request()->routeIs('admin.partners*') ? 'active' : '' }}">Partners</a></li>
                    <li><a href="{{ route('admin.orders') }}" class="{{ request()->routeIs('admin.orders*') ? 'active' : '' }}">Orders</a></li>
                    <li>
                        <div class="space-y-1">
                            <a href="{{ route('admin.products') }}" class="{{ request()->routeIs('admin.products*') ? 'active' : '' }}">Products</a>
                            <ul>
                                <li><a href="{{ route('admin.products.approval') }}" class="{{ request()->routeIs('admin.products.approval') ? 'active' : '' }}">Pending Approvals</a></li>
                            </ul>
                        </div>
                    </li>
                    <li>
                        <div class="space-y-1">
                            <a href="{{ url('/admin/experience') }}" class="{{ request()->is('admin/experience') ? 'active' : '' }}">Experience</a>
                            <ul>
                                <li><a href="{{ url('/admin/experience/dashboard') }}" class="{{ request()->is('admin/experience/dashboard') ? 'active' : '' }}">Dashboard</a></li>
                                <li><a href="{{ url('/admin/experience/experiences') }}" class="{{ request()->is('admin/experience/experiences') ? 'active' : '' }}">Experiences</a></li>
                                <li><a href="{{ url('/admin/experience/pending') }}" class="{{ request()->is('admin/experience/pending') ? 'active' : '' }}">Pending Approvals</a></li>
                                <li><a href="{{ url('/admin/experience/categories') }}" class="{{ request()->is('admin/experience/categories') ? 'active' : '' }}">Categories &amp; Tags</a></li>
                                <li><a href="{{ url('/admin/experience/slots') }}" class="{{ request()->is('admin/experience/slots') ? 'active' : '' }}">Slots</a></li>
                                <li><a href="{{ url('/admin/experience/addons') }}" class="{{ request()->is('admin/experience/addons') ? 'active' : '' }}">Add-ons</a></li>
                                <li><a href="{{ url('/admin/experience/policies') }}" class="{{ request()->is('admin/experience/policies') ? 'active' : '' }}">Policies</a></li>
                                <li><a href="{{ url('/admin/experience/bookings') }}" class="{{ request()->is('admin/experience/bookings') ? 'active' : '' }}">Bookings</a></li>
                                <li><a href="{{ url('/admin/experience/tickets') }}" class="{{ request()->is('admin/experience/tickets') ? 'active' : '' }}">Tickets (QR)</a></li>
                                <li>
                                    <a href="{{ url('/admin/experience/preferences') }}" class="{{ request()->is('admin/experience/preferences') ? 'active' : '' }}">Preference Questionnaire</a>
                                    <ul>
                                        <li><a href="{{ url('/admin/experience/preferences/questions') }}" class="{{ request()->is('admin/experience/preferences/questions') ? 'active' : '' }}">Questions</a></li>
                                        <li><a href="{{ url('/admin/experience/preferences/options') }}" class="{{ request()->is('admin/experience/preferences/options') ? 'active' : '' }}">Options</a></li>
                                        <li><a href="{{ url('/admin/experience/preferences/answers') }}" class="{{ request()->is('admin/experience/preferences/answers') ? 'active' : '' }}">Answers / Completion</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </div>
                    </li>
                    <li><a href="{{ route('admin.momo-test') }}" class="{{ request()->routeIs('admin.momo-test*') || request()->routeIs('admin.momo-simulator*') ? 'active' : '' }}">Payment Testing</a></li>
                    <li><a href="{{ route('admin.users') }}" class="{{ request()->routeIs('admin.users*') ? 'active' : '' }}">Users</a></li>
                    <li><a href="{{ route('admin.notifications') }}" class="{{ request()->routeIs('admin.notifications') ? 'active' : '' }}">Push Notifications</a></li>
                    <li>
                        <div class="space-y-1">
                            <a href="{{ route('admin.nightlife') }}" class="{{ request()->routeIs('admin.nightlife') ? 'active' : '' }}">Nightlife</a>
                            <ul>
                                <li><a href="{{ route('admin.nightlife.tickets') }}" class="{{ request()->routeIs('admin.nightlife.tickets') ? 'active' : '' }}">Ticket Management</a></li>
                            </ul>
                        </div>
                    </li>
                    <li><a href="{{ route('admin.settings') }}" class="{{ request()->routeIs('admin.settings') ? 'active' : '' }}">Settings</a></li>
                </ul>
            </nav>
        </aside>
        <main class="admin-content">
            <header class="admin-header flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-semibold text-slate-900">@yield('title', 'Admin tools')</h1>
                    <p class="text-sm text-slate-500">@yield('subtitle', 'Manage your experience')</p>
                </div>
                <div class="text-xs text-slate-500">Signed in as {{ auth()->user()?->name ?? 'Admin' }}</div>
            </header>
            <section class="admin-body">
                @yield('content')
            </section>
        </main>
    </div>
    @stack('scripts')
</body>
</html>
