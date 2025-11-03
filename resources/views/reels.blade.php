<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Expose current authenticated user to client JS (null when guest) -->
    <script>
        window.currentUser = @json(auth()->user() ? auth()->user()->only(['id','name','email']) : null);
    </script>
    <title>Reels - Toonga</title>
    @include('partials.vite', ['assets' => ['resources/css/app.css']])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        html, body { height: 100%; margin: 0; background: #000; font-family: Inter, system-ui, -apple-system, sans-serif; }
        .scrollbar-hide::-webkit-scrollbar { display: none; }
        .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
        .reels-hint { animation: hintPulse 1.6s ease-in-out infinite; }
        @keyframes hintPulse { 0%,100% { opacity:.85; transform: translateY(0);} 50% { opacity:.4; transform: translateY(-3px);} }
        
        /* HIDE HEADER - All branding hidden */
        .site-header {
            display: none !important;
        }
        
        /* Reels container - FULL SCREEN (no padding for header) */
        #reels-root {
            padding-top: 0;
            height: 100vh;
        }
        
        /* Action buttons styling - Instagram style */
        .action-rail {
            display: flex;
            flex-direction: column;
            gap: 20px;
            align-items: center;
        }
        
        .action-btn {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
            cursor: pointer;
            background: rgba(0,0,0,0.6);
            backdrop-filter: blur(10px);
            border-radius: 50%;
            border: 2px solid #fdc700;
            position: relative;
        }
        
        .action-btn svg {
            width: 26px;
            height: 26px;
            stroke: #fdc700;
            fill: none;
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.8));
        }
        
        .action-btn:hover {
            background: #000;
            border-color: #fdc700;
            transform: scale(1.1);
            box-shadow: 0 0 20px rgba(253,199,0,0.5);
        }
        
        .action-btn:active {
            transform: scale(0.95);
        }
        
        .action-btn.like-btn.liked {
            background: #fdc700;
            border-color: #fdc700;
        }
        
        .action-btn.like-btn.liked svg {
            fill: #000;
            stroke: #000;
            animation: likeAnimation 0.3s ease;
        }
        
        .action-btn.save-btn.saved {
            background: #fdc700;
            border-color: #fdc700;
        }
        
        .action-btn.save-btn.saved svg {
            fill: #000;
            stroke: #000;
        }
        
        .more-btn svg {
            fill: #fdc700;
            stroke: none;
        }
        
        @keyframes likeAnimation {
            0% { transform: scale(1); }
            50% { transform: scale(1.3); }
            100% { transform: scale(1); }
        }
        
        .action-count {
            text-align: center;
            font-size: 12px;
            font-weight: 700;
            color: #fdc700;
            margin-top: 2px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.8);
            line-height: 1;
        }
        
        .vendor-avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            border: 3px solid #fdc700;
            background: #fdc700;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 18px;
            color: #000;
            box-shadow: 0 4px 12px rgba(0,0,0,0.8), 0 0 20px rgba(253,199,0,0.5);
            cursor: pointer;
            transition: all 0.2s ease;
        }
        
        .vendor-avatar:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 16px rgba(0,0,0,0.9), 0 0 30px rgba(253,199,0,0.7);
        }
        
        .vendor-avatar img {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
        }
        
        /* Responsive adjustments */
        @media (max-width: 640px) {
            .action-btn {
                width: 44px;
                height: 44px;
            }
            .action-btn svg {
                width: 22px;
                height: 22px;
            }
            .vendor-avatar {
                width: 44px;
                height: 44px;
            }
            .action-rail {
                gap: 16px;
            }
        }
        
        /* Comment panel responsive styles */
        .comment-panel {
            position: absolute;
            left: 16px;
            top: 16px;
            bottom: 120px;
            z-index: 10;
            display: flex;
            flex-direction: column;
            width: 350px;
            max-width: calc(100vw - 200px);
            background-color: rgba(0,0,0,0.85);
            border: 3px solid #fdc700;
            border-radius: 12px;
            overflow: hidden;
            backdrop-filter: blur(10px);
        }
        
        @media (max-width: 1280px) {
            .comment-panel {
                width: 320px;
                max-width: calc(100vw - 180px);
                bottom: 110px;
            }
        }
        
        @media (max-width: 1024px) {
            .comment-panel {
                width: 300px;
                max-width: calc(100vw - 160px);
                bottom: 100px;
            }
        }
        
        @media (max-width: 768px) {
            .comment-panel {
                width: 280px;
                max-width: calc(100vw - 140px);
                left: 12px;
                top: 12px;
                bottom: 90px;
            }
            
            /* Hide comment panel by default on mobile, show with .active class */
            .comment-panel {
                transform: translateX(-120%);
                transition: transform 0.3s ease;
            }
            
            .comment-panel.active {
                transform: translateX(0);
            }
            
            /* Show comment toggle button on mobile */
            .comment-toggle-btn {
                display: flex !important;
            }
        }
        
        @media (max-width: 640px) {
            .comment-panel {
                width: 260px;
                max-width: calc(100vw - 120px);
                left: 8px;
                top: 8px;
                bottom: 80px;
                border-width: 2px;
            }
        }
        
        @media (max-width: 480px) {
            .comment-panel {
                width: auto;
                left: 8px;
                right: 80px;
                bottom: 70px;
                max-width: none;
            }
        }
        
        /* Comment toggle button - hidden on desktop */
        .comment-toggle-btn {
            display: none;
            position: absolute;
            left: 16px;
            bottom: 140px;
            z-index: 9;
            width: 48px;
            height: 48px;
            align-items: center;
            justify-content: center;
            background-color: rgba(0,0,0,0.85);
            border: 2px solid #fdc700;
            border-radius: 50%;
            cursor: pointer;
            transition: all 0.2s ease;
            backdrop-filter: blur(10px);
        }
        
        .comment-toggle-btn:hover {
            background-color: #fdc700;
            transform: scale(1.1);
        }
        
        .comment-toggle-btn:hover svg {
            stroke: #000;
        }
        
        .comment-toggle-btn .badge {
            position: absolute;
            top: -4px;
            right: -4px;
            background-color: #fdc700;
            color: #000;
            font-size: 10px;
            font-weight: 700;
            padding: 2px 6px;
            border-radius: 10px;
            min-width: 18px;
            text-align: center;
        }
        
        /* Hide up/down navigation buttons on mobile */
        @media (max-width: 768px) {
            .video-nav-buttons {
                display: none !important;
            }
        }
            text-align: center;
        }
        
        /* Comment panel scrollbar */
        .comment-panel .comments-scroll {
            scrollbar-width: thin;
            scrollbar-color: rgba(75, 85, 99, 0.5) rgba(0, 0, 0, 0.3);
        }
        
        .comment-panel .comments-scroll::-webkit-scrollbar {
            width: 4px;
        }
        
        .comment-panel .comments-scroll::-webkit-scrollbar-track {
            background: rgba(0, 0, 0, 0.3);
            border-radius: 2px;
        }
        
        .comment-panel .comments-scroll::-webkit-scrollbar-thumb {
            background: rgba(75, 85, 99, 0.5);
            border-radius: 2px;
        }
        
        .comment-panel .comments-scroll::-webkit-scrollbar-thumb:hover {
            background: rgba(75, 85, 99, 0.7);
        }
    </style>
    <meta name="reels-api" content="/api/public/reels">
</head>
<body class="bg-black">
    <!-- Header - HIDDEN -->
    <header class="site-header">
        <div class="header-inner">
            <a href="/" class="logo-wrap">
                <div class="logo-badge">
                    <img src="/image/logo.png" alt="Toonga">
                </div>
                <div class="logo-text">
                    <div class="logo-title">Toonga</div>
                    <div class="logo-sub">Save While Spending</div>
                </div>
            </a>
            
            <nav class="header-nav">
                <a href="/" class="nav-btn">
                    <i class="fas fa-home"></i>
                    <span class="hidden sm:inline">Home</span>
                </a>
                <a href="/offers" class="nav-btn">
                    <i class="fas fa-gift"></i>
                    <span class="hidden sm:inline">Offers</span>
                </a>
                <a href="/cart" class="nav-btn">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="hidden sm:inline">Cart</span>
                </a>
                @auth
                    <a href="/account" class="nav-btn">
                        <i class="fas fa-user"></i>
                        <span class="hidden sm:inline">Account</span>
                    </a>
                @else
                    <a href="/login" class="nav-btn primary">
                        <i class="fas fa-sign-in-alt"></i>
                        <span>Sign In</span>
                    </a>
                @endauth
            </nav>
        </div>
    </header>
    <div id="reels-root" class="h-screen overflow-hidden relative">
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

    <script>
    (function() {
        const apiUrl = document.querySelector('meta[name="reels-api"]').getAttribute('content');
        const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const root = document.getElementById('reels-root');
        const loader = document.getElementById('loader');
        const emptyState = document.getElementById('empty');
        const isAuthenticated = {{ auth()->check() ? 'true' : 'false' }};
        const currentUser = @json(auth()->check() ? auth()->user()->only(['id', 'name', 'email']) : null);

        let reels = [];
        let currentIndex = 0;
        let scroller = null;
        const viewed = new Set();
        const viewTimers = new Map();

        function videoTypeOf(url, declaredType) {
            const type = (declaredType || '').toLowerCase();
            if (["youtube","tiktok","instagram","gdrive"].includes(type)) return type;
            if (!url) return 'local';
            if (url.includes('youtube.com') || url.includes('youtu.be')) return 'youtube';
            if (url.includes('tiktok.com')) return 'tiktok';
            if (url.includes('instagram.com')) return 'instagram';
            if (url.includes('drive.google.com')) return 'gdrive';
            return 'local';
        }

        function embedUrl(rawUrl, type) {
            if (!rawUrl) return null;
            try {
                if (type === 'youtube') {
                    const patterns = [/youtu\.be\/([\w-]{6,})/i, /v=([\w-]{6,})/i, /\/embed\/([\w-]{6,})/i, /\/shorts\/([\w-]{6,})/i];
                    let id = null; for (const p of patterns) { const m = rawUrl.match(p); if (m) { id = m[1]; break; } }
                    if (!id) return null;
                    const u = new URL(`https://www.youtube.com/embed/${id}`);
                    u.searchParams.set('autoplay','1'); u.searchParams.set('mute','1'); u.searchParams.set('controls','0');
                    u.searchParams.set('modestbranding','1'); u.searchParams.set('rel','0'); u.searchParams.set('loop','1');
                    u.searchParams.set('playsinline','1'); u.searchParams.set('enablejsapi','1'); u.searchParams.set('showinfo','0');
                    u.searchParams.set('fs','0'); u.searchParams.set('iv_load_policy','3'); u.searchParams.set('cc_load_policy','0');
                    u.searchParams.set('disablekb','1'); u.searchParams.set('widget_referrer', window.location.href);
                    u.searchParams.set('playlist', id);
                    return u.toString();
                }
                if (type === 'tiktok') {
                    const m = rawUrl.match(/\/video\/(\d+)/); const id = m ? m[1] : null; if (!id) return null;
                    return `https://www.tiktok.com/embed/v2/video/${id}`;
                }
                if (type === 'instagram') {
                    const patterns = [/instagram\.com\/reel\/([A-Za-z0-9_-]+)/, /instagram\.com\/p\/([A-Za-z0-9_-]+)/, /instagram\.com\/reels\/([A-Za-z0-9_-]+)/];
                    let id = null; for (const p of patterns) { const m = rawUrl.match(p); if (m) { id = m[1]; break; } }
                    if (!id) return null; return `https://www.instagram.com/p/${id}/embed`;
                }
            } catch (e) { console.warn('embed parse error', e); }
            return null;
        }

        function h(tag, attrs = {}, children = []) {
            const el = document.createElement(tag);
            for (const [k,v] of Object.entries(attrs)) {
                if (k === 'class') el.className = v;
                else if (k === 'text') el.textContent = v;
                else if (k.startsWith('on') && typeof v === 'function') el.addEventListener(k.slice(2), v, { passive: true });
                else if (v !== null && v !== undefined) el.setAttribute(k, v);
            }
            for (const c of [].concat(children)) { if (c) el.appendChild(c); }
            return el;
        }

        function formatCount(n) {
            n = Number(n || 0);
            if (n >= 1e9) return (n/1e9).toFixed(1)+'B';
            if (n >= 1e6) return (n/1e6).toFixed(1)+'M';
            if (n >= 1e3) return (n/1e3).toFixed(1)+'K';
            return String(n);
        }

        function buildReelItem(reel, index) {
            const container = h('div', { class: 'snap-start h-full w-full relative' });

            // Media
            const mediaWrap = h('div', { class: 'absolute inset-0' });
            const type = videoTypeOf(reel.video_url, reel.video_type);
            let mediaEl;
            if (type === 'local') {
                mediaEl = h('video', { class: 'w-full h-full object-cover', src: reel.video_url, playsinline: '', loop: '', muted: '' });
                mediaEl.addEventListener('click', () => {
                    if (mediaEl.paused) mediaEl.play(); else mediaEl.pause();
                });
            } else {
                const src = embedUrl(reel.video_url, type);
                mediaEl = h('iframe', { class: 'w-full h-full', src: src || reel.video_url, frameborder: '0', allow: 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture', allowfullscreen: '' });
            }
            mediaEl.dataset.reelId = reel.id;
            mediaEl.dataset.type = type;
            mediaWrap.appendChild(mediaEl);
            container.appendChild(mediaWrap);

            // Bottom overlay
            const overlayContent = [
                h('div', { class: 'text-lg font-semibold drop-shadow', text: (reel.title || reel.caption || reel.description || 'Toonga') })
            ];
            
            // Add vendor name prominently
            if (reel.vendor) {
                const vendorName = h('div', { 
                    class: 'mt-1 flex items-center gap-2 text-sm'
                });
                
                // Build vendor display with logo if available
                let vendorHTML = '';
                if (reel.vendor.logo_url) {
                    vendorHTML += `<img src="${reel.vendor.logo_url}" alt="${reel.vendor.business_name || 'Vendor'}" class="w-5 h-5 rounded-full object-cover border border-yellow-500">`;
                }
                vendorHTML += `<span class="text-yellow-500 font-semibold">@${reel.vendor.business_name || reel.vendor.name || 'Vendor'}</span>`;
                if (reel.subtitle) {
                    vendorHTML += `<span class="text-gray-300">• ${reel.subtitle}</span>`;
                }
                
                vendorName.innerHTML = vendorHTML;
                overlayContent.push(vendorName);
            } else if (reel.subtitle) {
                overlayContent.push(h('div', { class: 'mt-1 text-sm text-gray-200/80', text: reel.subtitle }));
            }
            
            // Add linked product if available
            if (reel.product) {
                const productLink = h('a', {
                    href: `/products/${reel.product.id}`,
                    class: 'pointer-events-auto mt-3 inline-flex items-center gap-2 px-4 py-2 rounded-full font-semibold text-sm transition',
                    style: 'background-color: #d1d5db; color: #000;'
                });
                productLink.setAttribute('onmouseover', 'this.style.backgroundColor = "#9ca3af"');
                productLink.setAttribute('onmouseout', 'this.style.backgroundColor = "#d1d5db"');
                productLink.innerHTML = `
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                    <span>${reel.product.name || 'View Product'}</span>
                    ${reel.product.price ? `<span class="font-bold">• ${reel.product.currency?.symbol || 'RWF'} ${reel.product.price}</span>` : ''}
                `;
                overlayContent.push(productLink);
            }
            
            const bottomWrap = h('div', { class: 'pointer-events-none absolute inset-x-0 bottom-0 p-4' }, [
                h('div', { class: 'bg-gradient-to-t from-black/70 via-black/20 to-transparent rounded-xl -m-4 pb-8' }),
                h('div', { class: 'relative px-2 text-white' }, overlayContent)
            ]);
            container.appendChild(bottomWrap);

            // Right action rail - Instagram style
            const rail = h('div', { class: 'absolute right-3 bottom-24 flex flex-col gap-6 items-center' });
            
            // Like button
            const likeBtn = h('button', { class: 'action-btn like-btn' });
            
            // Set initial liked state based on user data
            if (reel.is_liked_by_user) {
                likeBtn.classList.add('liked');
            }
            
            likeBtn.innerHTML = `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
            </svg>`;
            const likeCount = h('div', { class: 'action-count', text: formatCount(reel.likes_count || 0) });
            const likeWrap = h('div', { class: 'flex flex-col items-center gap-1' }, [likeBtn, likeCount]);
            likeBtn.addEventListener('click', async (e) => {
                e.stopPropagation();
                
                // Check if user is authenticated
                if (!isAuthenticated) {
                    if (confirm('You need to login to like reels. Go to login page?')) {
                        window.location.href = '/login';
                    }
                    return;
                }
                
                const wasLiked = likeBtn.classList.contains('liked');
                likeBtn.classList.toggle('liked');
                
                // Optimistic update
                const currentCount = parseInt(likeCount.textContent.replace(/[KMB]/g, '')) || reel.likes_count || 0;
                const newCount = wasLiked ? Math.max(0, currentCount - 1) : currentCount + 1;
                likeCount.textContent = formatCount(newCount);
                
                try {
                    const res = await fetch(`/api/public/reels/${reel.id}/like`, { 
                        method: 'POST', 
                        headers: { 
                            'X-CSRF-TOKEN': csrf, 
                            'Accept': 'application/json' 
                        },
                        credentials: 'same-origin'
                    });
                    
                    if (!res.ok) {
                        // Revert on error
                        likeBtn.classList.toggle('liked');
                        likeCount.textContent = formatCount(currentCount);
                        
                        if (res.status === 401) {
                            alert('Please login to like reels');
                            window.location.href = '/login';
                        }
                        return;
                    }
                    
                    const data = await res.json();
                    if (data && typeof data.likes_count !== 'undefined') {
                        likeCount.textContent = formatCount(data.likes_count);
                        reel.likes_count = data.likes_count;
                        reel.is_liked_by_user = data.is_liked;
                    }
                } catch (e) { 
                    // Revert on error
                    likeBtn.classList.toggle('liked');
                    likeCount.textContent = formatCount(currentCount);
                    console.warn('like failed', e); 
                }
            });
            rail.appendChild(likeWrap);

            // Share button
            const shareBtn = h('button', { class: 'action-btn share-btn' });
            shareBtn.innerHTML = `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="18" cy="5" r="3"/>
                <circle cx="6" cy="12" r="3"/>
                <circle cx="18" cy="19" r="3"/>
                <line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/>
                <line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/>
            </svg>`;
            const shareCount = h('div', { class: 'action-count', text: formatCount(reel.shares_count || 0) });
            const shareWrap = h('div', { class: 'flex flex-col items-center gap-1' }, [shareBtn, shareCount]);
            shareBtn.addEventListener('click', async (e) => {
                e.stopPropagation();
                try {
                    const shareData = { 
                        title: reel.title || 'Toonga Reel', 
                        text: reel.description || '', 
                        url: window.location.origin + '/reels#reel-' + reel.id
                    };
                    if (navigator.share) {
                        await navigator.share(shareData);
                    } else {
                        await navigator.clipboard.writeText(shareData.url);
                    }
                } catch(e) { console.warn('share failed', e); }
            });
            rail.appendChild(shareWrap);

            // Save/Bookmark button (replacing three dots)
            const saveBtn = h('button', { class: 'action-btn save-btn' });
            
            // Set initial saved state
            if (reel.is_saved_by_user) {
                saveBtn.classList.add('saved');
            }
            
            saveBtn.innerHTML = `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"/>
            </svg>`;
            const saveCount = h('div', { class: 'action-count', text: formatCount(reel.saves_count || 0) });
            const saveWrap = h('div', { class: 'flex flex-col items-center gap-1' }, [saveBtn, saveCount]);
            saveBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                
                // Toggle saved state optimistically
                const wasSaved = saveBtn.classList.contains('saved');
                saveBtn.classList.toggle('saved');
                
                showOptionsMenu(reel);
            });
            rail.appendChild(saveWrap);
            
            // Add to Cart button (only if product exists)
            if (reel.product) {
                const cartBtn = h('button', { class: 'action-btn cart-btn' });
                cartBtn.innerHTML = `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="9" cy="21" r="1"/>
                    <circle cx="20" cy="21" r="1"/>
                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                </svg>`;
                const cartLabel = h('div', { class: 'action-count', text: 'Cart' });
                const cartWrap = h('div', { class: 'flex flex-col items-center gap-1' }, [cartBtn, cartLabel]);
                cartBtn.addEventListener('click', async (e) => {
                    e.stopPropagation();
                    try {
                        const res = await fetch('/api/cart/add', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': csrf,
                                'Accept': 'application/json'
                            },
                            credentials: 'same-origin',
                            body: JSON.stringify({ 
                                product_id: reel.product.id,
                                quantity: 1
                            })
                        });
                        
                        if (!res.ok) {
                            if (res.status === 401) {
                                alert('Please login to add items to cart');
                                window.location.href = '/login';
                                return;
                            }
                            throw new Error('Failed to add to cart');
                        }
                        
                        showToast('Added to cart!');
                    } catch (e) {
                        console.error('Add to cart failed', e);
                        showToast('Failed to add to cart');
                    }
                });
                rail.appendChild(cartWrap);
                
                // Buy Now button
                const buyBtn = h('button', { class: 'action-btn buy-btn' });
                buyBtn.innerHTML = `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="1" y="4" width="22" height="16" rx="2" ry="2"/>
                    <line x1="1" y1="10" x2="23" y2="10"/>
                </svg>`;
                const buyLabel = h('div', { class: 'action-count', text: 'Buy' });
                const buyWrap = h('div', { class: 'flex flex-col items-center gap-1' }, [buyBtn, buyLabel]);
                buyBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    window.location.href = `/products/${reel.product.id}?buy=true`;
                });
                rail.appendChild(buyWrap);
            }
            
            // Comment toggle button (visible on mobile only)
            const commentToggleBtn = h('button', {
                class: 'comment-toggle-btn'
            });
            commentToggleBtn.innerHTML = `
                <svg viewBox="0 0 24 24" fill="none" stroke="#fdc700" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width: 24px; height: 24px;">
                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                </svg>
                <span class="badge">${formatCount(reel.comments_count || 0)}</span>
            `;
            
            // Permanent comment section panel on the left
            const commentPanel = h('div', {
                class: 'comment-panel'
            });
            
            // Toggle button click handler
            commentToggleBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                commentPanel.classList.toggle('active');
            });
            
            // Close panel when clicking outside on mobile
            container.addEventListener('click', (e) => {
                if (window.innerWidth <= 768 && 
                    commentPanel.classList.contains('active') && 
                    !commentPanel.contains(e.target) && 
                    !commentToggleBtn.contains(e.target)) {
                    commentPanel.classList.remove('active');
                }
            });
            
            // Header with close button for mobile
            const commentHeader = h('div', {
                class: 'flex items-center justify-between px-4 py-3',
                style: 'border-bottom: 1px solid rgba(253, 199, 0, 0.3); background-color: rgba(0,0,0,0.95);'
            });
            
            const headerLeft = document.createElement('div');
            headerLeft.style.cssText = 'display: flex; align-items: center; gap: 8px;';
            headerLeft.innerHTML = `
                <svg viewBox="0 0 24 24" fill="none" stroke="#fdc700" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width: 18px; height: 18px;">
                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                </svg>
                <span style="color: #fdc700; font-weight: 600; font-size: 14px;">${formatCount(reel.comments_count || 0)} Comments</span>
            `;
            
            const closeBtn = h('button', {
                class: 'md:hidden',
                style: 'width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; border-radius: 50%; background: transparent; transition: all 0.2s;'
            });
            closeBtn.innerHTML = `
                <svg viewBox="0 0 24 24" fill="none" stroke="#fdc700" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width: 20px; height: 20px;">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            `;
            closeBtn.setAttribute('onmouseover', 'this.style.backgroundColor = "rgba(253, 199, 0, 0.1)"');
            closeBtn.setAttribute('onmouseout', 'this.style.backgroundColor = "transparent"');
            closeBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                commentPanel.classList.remove('active');
            });
            
            commentHeader.appendChild(headerLeft);
            commentHeader.appendChild(closeBtn);
            commentPanel.appendChild(commentHeader);
            
            // Comments list container
            const commentsList = h('div', {
                class: 'comments-scroll flex-1 overflow-y-auto px-4 py-3'
            });
            commentsList.innerHTML = '<div style="color: #d1d5db; text-align: center; padding: 20px; font-size: 14px;">Loading comments...</div>';
            commentPanel.appendChild(commentsList);
            
            // Load comments immediately
            (async () => {
                try {
                    const res = await fetch(`/api/public/reels/${reel.id}/comments`, {
                        headers: { 'Accept': 'application/json' },
                        credentials: 'same-origin'
                    });
                    if (!res.ok) {
                        commentsList.innerHTML = '<div style="color: #d1d5db; text-align: center; padding: 20px; font-size: 14px;">Failed to load comments</div>';
                        return;
                    }
                    const comments = await res.json();
                    
                    if (!comments || comments.length === 0) {
                        commentsList.innerHTML = '<div style="color: #d1d5db; text-align: center; padding: 20px; font-size: 14px;">No comments yet. Be the first!</div>';
                    } else {
                        commentsList.innerHTML = '';
                        comments.forEach(comment => {
                            const commentEl = h('div', {
                                class: 'mb-3 pb-3',
                                style: 'border-bottom: 1px solid rgba(75, 85, 99, 0.3);'
                            });
                            commentEl.innerHTML = `
                                <div style="display: flex; gap: 10px;">
                                    <div style="flex-shrink: 0; width: 36px; height: 36px; border-radius: 50%; background: linear-gradient(135deg, #fdc700 0%, #d4a500 100%); display: flex; align-items: center; justify-content: center; color: #000; font-weight: 700; font-size: 14px; box-shadow: 0 2px 8px rgba(253, 199, 0, 0.3);">
                                        ${comment.user?.name?.charAt(0).toUpperCase() || 'G'}
                                    </div>
                                    <div style="flex: 1;">
                                        <div style="color: #f9fafb; font-weight: 600; font-size: 13px; margin-bottom: 4px;">
                                            ${comment.user?.name || 'Guest'}
                                        </div>
                                        <div style="color: #d1d5db; font-size: 14px; line-height: 1.5;">
                                            ${comment.comment}
                                        </div>
                                        <div style="color: #9ca3af; font-size: 11px; margin-top: 4px;">
                                            ${new Date(comment.created_at).toLocaleString()}
                                        </div>
                                    </div>
                                </div>
                            `;
                            commentsList.appendChild(commentEl);
                        });
                    }
                } catch (e) {
                    commentsList.innerHTML = '<div style="color: #fdc700; text-align: center; padding: 20px;">Error loading comments</div>';
                }
            })();
            
            // Comment input area
            const commentInput = h('div', {
                class: 'px-4 py-3',
                style: 'border-top: 1px solid rgba(253, 199, 0, 0.3); background-color: rgba(0,0,0,0.95);'
            });
            const inputBox = h('textarea', {
                placeholder: 'Add a comment...',
                class: 'w-full px-3 py-2 rounded-lg resize-none',
                style: 'background-color: rgba(17, 24, 39, 0.8); border: 1px solid rgba(75, 85, 99, 0.5); color: #f9fafb; font-size: 14px; outline: none; min-height: 42px; max-height: 80px;',
                rows: 1
            });
            inputBox.addEventListener('focus', () => {
                inputBox.style.borderColor = '#fdc700';
                inputBox.style.backgroundColor = 'rgba(17, 24, 39, 1)';
            });
            inputBox.addEventListener('blur', () => {
                inputBox.style.borderColor = 'rgba(75, 85, 99, 0.5)';
                inputBox.style.backgroundColor = 'rgba(17, 24, 39, 0.8)';
            });
            inputBox.addEventListener('input', () => {
                inputBox.style.height = 'auto';
                inputBox.style.height = Math.min(inputBox.scrollHeight, 80) + 'px';
            });
            
            const sendBtn = h('button', {
                class: 'mt-2 w-full py-2 rounded-lg font-semibold transition',
                style: 'background-color: #d1d5db; color: #000; border: none; font-size: 14px;'
            });
            sendBtn.textContent = 'Post Comment';
            sendBtn.setAttribute('onmouseover', 'this.style.backgroundColor = "#9ca3af"; this.style.transform = "scale(1.02)"');
            sendBtn.setAttribute('onmouseout', 'this.style.backgroundColor = "#d1d5db"; this.style.transform = "scale(1)"');
            
            sendBtn.addEventListener('click', async () => {
                const text = inputBox.value.trim();
                if (!text) return;
                
                // Check if user is logged in
                if (!isAuthenticated) {
                    alert('Please login to comment');
                    window.location.href = '/login';
                    return;
                }
                
                try {
                    const res = await fetch(`/api/public/reels/${reel.id}/comments`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrf,
                            'Accept': 'application/json'
                        },
                        credentials: 'same-origin',
                        body: JSON.stringify({ comment: text })
                    });
                    
                    if (!res.ok) {
                        if (res.status === 401) {
                            alert('Please login to comment');
                            window.location.href = '/login';
                        }
                        return;
                    }
                    
                    const newComment = await res.json();
                    
                    // Validate comment has required data - check both direct and nested structures
                    if (!newComment) {
                        console.error('Invalid comment data received: null response');
                        return;
                    }
                    
                    // Handle both {comment: "text", user: {...}} and {data: {comment: "text", user: {...}}} structures
                    const commentData = newComment.data || newComment;
                    
                    if (!commentData.comment) {
                        console.error('Invalid comment data received: missing comment text', newComment);
                        showToast('Failed to post comment');
                        return;
                    }
                    
                    inputBox.value = '';
                    inputBox.style.height = 'auto';
                    
                    // Add new comment to list
                    if (commentsList.querySelector('div[style*="No comments"]') || commentsList.querySelector('div[style*="Loading"]')) {
                        commentsList.innerHTML = '';
                    }
                    
                    const commentEl = h('div', {
                        class: 'mb-3 pb-3',
                        style: 'border-bottom: 1px solid rgba(75, 85, 99, 0.3);'
                    });
                    commentEl.innerHTML = `
                        <div style="display: flex; gap: 10px;">
                            <div style="flex-shrink: 0; width: 36px; height: 36px; border-radius: 50%; background: linear-gradient(135deg, #fdc700 0%, #d4a500 100%); display: flex; align-items: center; justify-content: center; color: #000; font-weight: 700; font-size: 14px; box-shadow: 0 2px 8px rgba(253, 199, 0, 0.3);">
                                ${commentData.user?.name?.charAt(0).toUpperCase() || currentUser?.name?.charAt(0).toUpperCase() || 'U'}
                            </div>
                            <div style="flex: 1;">
                                <div style="color: #f9fafb; font-weight: 600; font-size: 13px; margin-bottom: 4px;">
                                    ${commentData.user?.name || currentUser?.name || 'User'}
                                </div>
                                <div style="color: #d1d5db; font-size: 14px; line-height: 1.5;">
                                    ${commentData.comment}
                                </div>
                                <div style="color: #9ca3af; font-size: 11px; margin-top: 4px;">
                                    Just now
                                </div>
                            </div>
                        </div>
                    `;
                    commentsList.insertBefore(commentEl, commentsList.firstChild);
                    
                    // Update count
                    reel.comments_count = (reel.comments_count || 0) + 1;
                    commentHeader.querySelector('span').textContent = `${formatCount(reel.comments_count)} Comments`;
                    commentToggleBtn.querySelector('.badge').textContent = formatCount(reel.comments_count);
                } catch (e) {
                    console.error('Post comment failed', e);
                }
            });
            
            commentInput.appendChild(inputBox);
            commentInput.appendChild(sendBtn);
            commentPanel.appendChild(commentInput);
            
            // Add toggle button and panel to container
            container.appendChild(commentToggleBtn);
            container.appendChild(commentPanel);
            
            // Up/Down navigation buttons on the right side (middle) - hidden on mobile
            const videoNavButtons = h('div', { 
                class: 'video-nav-buttons absolute right-4 top-1/2 transform -translate-y-1/2 flex flex-col gap-3 z-10',
                style: 'margin-right: 80px;' // Offset from action rail
            });
            
            // Up button
            const upBtn = h('button', {
                class: 'w-12 h-12 flex items-center justify-center rounded-full transition',
                style: 'background-color: rgba(0,0,0,0.7); border: 2px solid #fdc700;'
            });
            upBtn.innerHTML = `<svg viewBox="0 0 24 24" fill="none" stroke="#fdc700" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" style="width: 24px; height: 24px;">
                <path d="M18 15l-6-6-6 6"/>
            </svg>`;
            upBtn.setAttribute('onmouseover', 'this.style.backgroundColor = "#fdc700"; this.querySelector("svg").style.stroke = "#000"');
            upBtn.setAttribute('onmouseout', 'this.style.backgroundColor = "rgba(0,0,0,0.7)"; this.querySelector("svg").style.stroke = "#fdc700"');
            upBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                if (currentIndex > 0) {
                    scroller.scrollTo({ top: (currentIndex - 1) * scroller.clientHeight, behavior: 'smooth' });
                }
            });
            videoNavButtons.appendChild(upBtn);
            
            // Down button
            const downBtn = h('button', {
                class: 'w-12 h-12 flex items-center justify-center rounded-full transition',
                style: 'background-color: rgba(0,0,0,0.7); border: 2px solid #fdc700;'
            });
            downBtn.innerHTML = `<svg viewBox="0 0 24 24" fill="none" stroke="#fdc700" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" style="width: 24px; height: 24px;">
                <path d="M6 9l6 6 6-6"/>
            </svg>`;
            downBtn.setAttribute('onmouseover', 'this.style.backgroundColor = "#fdc700"; this.querySelector("svg").style.stroke = "#000"');
            downBtn.setAttribute('onmouseout', 'this.style.backgroundColor = "rgba(0,0,0,0.7)"; this.querySelector("svg").style.stroke = "#fdc700"');
            downBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                if (currentIndex < reels.length - 1) {
                    scroller.scrollTo({ top: (currentIndex + 1) * scroller.clientHeight, behavior: 'smooth' });
                }
            });
            videoNavButtons.appendChild(downBtn);
            
            container.appendChild(videoNavButtons);
            container.appendChild(rail);

            container.id = `reel-item-${reel.id}`;
            return container;
        }

        function setActive(idx) {
            currentIndex = Math.max(0, Math.min(idx, reels.length - 1));
            const items = scroller ? scroller.children : [];
            for (let i = 0; i < items.length; i++) {
                const media = items[i].querySelector('video,iframe');
                const type = media?.dataset?.type;
                if (media && type === 'local') {
                    if (i === currentIndex) {
                        media.play().catch(() => {});
                    } else {
                        media.pause();
                    }
                }
            }
            // view count timer
            const currentReel = reels[currentIndex];
            if (currentReel && !viewed.has(currentReel.id)) {
                if (viewTimers.has(currentReel.id)) clearTimeout(viewTimers.get(currentReel.id));
                const t = setTimeout(async () => {
                    try {
                        await fetch(`/api/public/reels/${currentReel.id}/view`, { method: 'POST', headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' } });
                        viewed.add(currentReel.id);
                    } catch (e) { /* ignore */ }
                }, 2000);
                viewTimers.set(currentReel.id, t);
            }
        }

        function onScroll() {
            if (!scroller || reels.length === 0) return;
            const newIndex = Math.round(scroller.scrollTop / scroller.clientHeight);
            if (newIndex !== currentIndex && newIndex < reels.length) setActive(newIndex);
        }

        // Show comments modal
        async function showCommentsModal(reel, commentCountElement) {
            try {
                const res = await fetch(`/api/public/reels/${reel.id}/comments`, {
                    headers: { 'Accept': 'application/json' }
                });
                const comments = await res.json();
                
                // Create modal
                const modal = h('div', { 
                    class: 'fixed inset-0 z-50 flex items-end sm:items-center justify-center backdrop-blur-sm',
                    style: 'background-color: rgba(0,0,0,0.9);',
                    onclick: (e) => { if (e.target === modal) modal.remove(); }
                });
                
                const content = h('div', { 
                    class: 'w-full sm:max-w-lg sm:rounded-t-2xl rounded-t-2xl max-h-[80vh] flex flex-col',
                    style: 'background-color: #000; border: 2px solid #fdc700;'
                });
                
                // Header
                const header = h('div', { class: 'flex items-center justify-between p-4', style: 'border-bottom: 2px solid #fdc700;' }, [
                    h('h3', { class: 'text-lg font-semibold', style: 'color: #fdc700;', text: 'Comments' }),
                    h('button', { 
                        class: 'hover:opacity-70 transition',
                        style: 'color: #fdc700; font-size: 24px; font-weight: bold;',
                        onclick: () => modal.remove(),
                        text: '✕'
                    })
                ]);
                content.appendChild(header);
                
                // Comments list
                const commentsList = h('div', { class: 'flex-1 overflow-y-auto p-4 space-y-3' });
                if (comments && comments.length > 0) {
                    comments.forEach(comment => {
                        const commentEl = h('div', { class: 'flex gap-3' }, [
                            h('div', { class: 'w-8 h-8 rounded-full flex items-center justify-center font-bold flex-shrink-0', style: 'background-color: #fdc700; color: #000;', text: (comment.user?.name || 'Guest').charAt(0).toUpperCase() }),
                            h('div', { class: 'flex-1' }, [
                                h('div', { class: 'font-semibold text-sm', style: 'color: #fdc700;', text: comment.user?.name || 'Guest' }),
                                h('div', { class: 'text-sm mt-1', style: 'color: #fdc700; opacity: 0.8;', text: comment.comment })
                            ])
                        ]);
                        commentsList.appendChild(commentEl);
                    });
                } else {
                    commentsList.appendChild(h('div', { class: 'text-center py-8', style: 'color: #fdc700; opacity: 0.6;', text: 'No comments yet. Be the first!' }));
                }
                content.appendChild(commentsList);
                
                // Comment form
                const form = h('form', { class: 'p-4', style: 'border-top: 2px solid #fdc700;' });
                const input = h('input', { 
                    type: 'text',
                    placeholder: 'Add a comment...',
                    class: 'w-full px-4 py-2 rounded-full focus:outline-none transition',
                    style: 'background-color: #000; border: 2px solid #fdc700; color: #fdc700;'
                });
                input.setAttribute('onfocus', 'this.style.boxShadow = "0 0 10px rgba(253,199,0,0.5)"');
                input.setAttribute('onblur', 'this.style.boxShadow = "none"');
                
                const submitBtn = h('button', {
                    type: 'submit',
                    class: 'mt-2 w-full px-4 py-2 rounded-full font-semibold transition',
                    style: 'background-color: #fdc700; color: #000;',
                    text: 'Post Comment'
                });
                submitBtn.setAttribute('onmouseover', 'this.style.opacity = "0.8"');
                submitBtn.setAttribute('onmouseout', 'this.style.opacity = "1"');
                
                form.appendChild(input);
                form.appendChild(submitBtn);
                
                form.onsubmit = async (e) => {
                    e.preventDefault();
                    const commentText = input.value.trim();
                    if (!commentText) return;
                    
                    // Check if user is authenticated
                    if (!isAuthenticated) {
                        if (confirm('You need to login to comment. Go to login page?')) {
                            window.location.href = '/login';
                        }
                        return;
                    }
                    
                    try {
                        const headers = {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrf,
                            'Accept': 'application/json'
                        };
                        
                        const res = await fetch(`/api/public/reels/${reel.id}/comments`, {
                            method: 'POST',
                            headers: headers,
                            credentials: 'same-origin', // Include cookies for session authentication
                            body: JSON.stringify({ comment: commentText })
                        });
                        
                        if (!res.ok) {
                            const errorData = await res.json().catch(() => ({}));
                            console.error('Comment failed:', errorData);
                            if (res.status === 401) {
                                alert('Please login to comment');
                                window.location.href = '/login';
                            } else {
                                alert(errorData.message || 'Failed to post comment');
                            }
                            return;
                        }
                        
                        const data = await res.json();
                        
                        if (data.success) {
                            // Add new comment to list
                            const newComment = h('div', { class: 'flex gap-3' }, [
                                h('div', { class: 'w-8 h-8 rounded-full flex items-center justify-center font-bold flex-shrink-0', style: 'background-color: #fdc700; color: #000;', text: (data.data.user?.name || 'You').charAt(0).toUpperCase() }),
                                h('div', { class: 'flex-1' }, [
                                    h('div', { class: 'font-semibold text-sm', style: 'color: #fdc700;', text: data.data.user?.name || 'You' }),
                                    h('div', { class: 'text-sm mt-1', style: 'color: #fdc700; opacity: 0.8;', text: data.data.comment })
                                ])
                            ]);
                            commentsList.insertBefore(newComment, commentsList.firstChild);
                            input.value = '';
                            
                            // Update comment count
                            reel.comments_count = (reel.comments_count || 0) + 1;
                            if (commentCountElement) {
                                commentCountElement.textContent = formatCount(reel.comments_count);
                            }
                        }
                    } catch (e) {
                        console.error('Failed to post comment', e);
                        alert('Please login to comment');
                    }
                };
                
                content.appendChild(form);
                modal.appendChild(content);
                document.body.appendChild(modal);
            } catch (e) {
                console.error('Failed to load comments', e);
            }
        }

        // Show options menu - now just for save/unsave action
        function showOptionsMenu(reel) {
            // Check if user is authenticated
            if (!isAuthenticated) {
                if (confirm('You need to login to save reels. Go to login page?')) {
                    window.location.href = '/login';
                }
                return;
            }
            
            // Directly save/unsave without showing menu
            (async () => {
                try {
                    const res = await fetch(`/api/reels/${reel.id}/save`, {
                        method: 'POST',
                        headers: { 
                            'X-CSRF-TOKEN': csrf, 
                            'Accept': 'application/json' 
                        },
                        credentials: 'same-origin'
                    });
                    
                    if (!res.ok) {
                        if (res.status === 401) {
                            alert('Please login to save reels');
                            window.location.href = '/login';
                        } else {
                            throw new Error('Failed to save');
                        }
                        return;
                    }
                    
                    const data = await res.json();
                    if (data.saved !== undefined) {
                        reel.is_saved_by_user = data.saved;
                        reel.saves_count = data.saves_count;
                        
                        // Show visual feedback
                        const message = data.saved ? '✅ Reel saved!' : '🔖 Reel unsaved';
                        const notification = h('div', {
                            class: 'fixed top-20 left-1/2 transform -translate-x-1/2 px-6 py-3 rounded-full font-semibold text-center z-50 transition-opacity',
                            style: 'background-color: #fdc700; color: #000;',
                            text: message
                        });
                        document.body.appendChild(notification);
                        
                        // Remove notification after 2 seconds
                        setTimeout(() => {
                            notification.style.opacity = '0';
                            setTimeout(() => notification.remove(), 300);
                        }, 2000);
                    }
                } catch (e) {
                    console.error('Save failed:', e);
                    alert('Failed to save reel. Please try again.');
                }
            })();
        }

        async function load() {
            try {
                console.log('Fetching reels from:', apiUrl);
                const res = await fetch(apiUrl, { headers: { 'Accept': 'application/json' } });
                console.log('Response status:', res.status);
                
                if (!res.ok) {
                    throw new Error(`HTTP error! status: ${res.status}`);
                }
                
                const payload = await res.json();
                console.log('Payload received:', payload);
                
                reels = Array.isArray(payload) ? payload : (payload.data || []);
                console.log('Loaded reels:', reels.length);
                
                // Debug: Log first reel structure
                if (reels.length > 0) {
                    console.log('First reel data:', {
                        id: reels[0].id,
                        title: reels[0].title,
                        has_vendor: !!reels[0].vendor,
                        vendor_data: reels[0].vendor,
                        has_product: !!reels[0].product,
                        product_data: reels[0].product
                    });
                }
            } catch (e) {
                console.error('Failed to load reels', e);
                reels = [];
            }

            // Always hide loader
            loader.classList.add('hidden');
            console.log('Loader hidden');

            if (!reels || reels.length === 0) {
                console.log('No reels, showing empty state');
                emptyState.classList.remove('hidden');
                return;
            }

            console.log('Building reels UI...');
            scroller = document.createElement('div');
            scroller.className = 'snap-y snap-mandatory h-full overflow-y-scroll scrollbar-hide';
            scroller.addEventListener('scroll', onScroll, { passive: true });

            for (let i = 0; i < reels.length; i++) {
                const el = buildReelItem(reels[i], i);
                el.style.height = '100%';
                scroller.appendChild(el);
            }

            root.appendChild(scroller);
            console.log('Reels UI built, activating first reel');
            setActive(0);
        }

        // Kick off
        load();
    })();
    </script>
</body>
</html>