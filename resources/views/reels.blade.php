<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Reels - Toonga</title>
    @include('partials.vite', ['assets' => [
        'resources/css/app.css',
        'resources/css/reels-desktop.css',
        'resources/css/reels-mobile.css',
        'resources/js/reels.js',
    ]])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- styles moved to Vite assets -->
    <meta name="reels-api" content="/api/public/reels">
</head>
@php
    $reelsCurrentUser = auth()->check() ? auth()->user()->only(['id','name','email']) : null;
@endphp
<body class="bg-black reels-page">
    <div class="mobile-topbar" role="banner">
        <div class="container mtb-inner">
            <a class="logo-wrap" href="/" title="Toonga - Save While Spending">
                <div class="logo-badge">
                    <img src="/image/logo.png" alt="Toonga logo" width="20" height="20">
                    <span class="logo-dot" aria-hidden="true"></span>
                </div>
                <div class="logo-text">
                    <div class="logo-title">Toonga</div>
                    <div class="logo-sub">Save While Spending</div>
                </div>
            </a>
            <div class="spacer"></div>
            @guest
                <a href="/login" class="mtb-btn" aria-label="Account">
                    <i class="fas fa-user"></i>
                </a>
            @else
                <a href="/profile" class="mtb-avatar" aria-label="Account">
                    <span class="mtb-initial">{{ strtoupper(substr(auth()->user()->name ?? 'U',0,1)) }}</span>
                </a>
            @endguest
        </div>
    </div>
    @include('partials.site-header')
    <div id="reels-root"
        data-auth="{{ auth()->check() ? 'true' : 'false' }}"
        data-user='@json($reelsCurrentUser)'>
        <div id="loader" class="flex items-center justify-center h-full">
            <div class="animate-spin rounded-full h-16 w-16 border-4 border-yellow-500 border-t-transparent"></div>
        </div>
        <div id="empty" class="hidden h-full w-full flex items-center justify-center text-white">
            <div class="text-center">
                <svg class="w-24 h-24 mx-auto mb-4" style="color: #fdc700;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                </svg>
                <h3 class="text-xl font-semibold mb-2" style="color: #fdc700;">No Reels Yet</h3>
                <p style="color: #fdc700; opacity: 0.7;">Check back later for amazing content!</p>
            </div>
        </div>
    </div>

    <!-- Mobile Bottom Navigation -->
    <div class="mobile-bottom-nav">
        <div class="bottom-nav-item active" data-nav="home">
            <svg class="bottom-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
                <polyline points="9,22 9,12 15,12 15,22"/>
            </svg>
            <span class="bottom-nav-label">Home</span>
        </div>
        
        <div class="bottom-nav-item" data-nav="search">
            <svg class="bottom-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="11" cy="11" r="8"/>
                <path d="M21 21l-4.35-4.35"/>
            </svg>
            <span class="bottom-nav-label">Search</span>
        </div>

        <div class="bottom-nav-item" data-nav="comments">
            <svg class="bottom-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8.5 8.5Z"/>
            </svg>
            <span class="bottom-nav-label">Comments</span>
        </div>
        
        <div class="bottom-nav-item" data-nav="profile">
            <svg class="bottom-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/>
                <circle cx="12" cy="7" r="4"/>
            </svg>
            <span class="bottom-nav-label">Profile</span>
        </div>
    </div>

    <!-- script moved to Vite asset -->
</body>
</html>









