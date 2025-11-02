<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Reels - Toonga</title>
    @include('partials.vite', ['assets' => ['resources/css/app.css']])
    <style>
        html, body { height: 100%; margin: 0; background: #000; }
        .scrollbar-hide::-webkit-scrollbar { display: none; }
        .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
        .reels-hint { animation: hintPulse 1.6s ease-in-out infinite; }
        @keyframes hintPulse { 0%,100% { opacity:.85; transform: translateY(0);} 50% { opacity:.4; transform: translateY(-3px);} }
        /* Simple fade and slide-up animations for overlays */
        .fade-enter { opacity: 0; }
        .fade-enter-active { opacity: 1; transition: opacity .3s ease; }
        .fade-leave { opacity: 1; }
        .fade-leave-active { opacity: 0; transition: opacity .3s ease; }
        .slide-up-enter { transform: translateY(100%); }
        .slide-up-enter-active { transform: translateY(0); transition: transform .3s ease; }
        .slide-up-leave { transform: translateY(0); }
        .slide-up-leave-active { transform: translateY(100%); transition: transform .3s ease; }
        /* Like heart burst */
        .like-burst { position:absolute; left:50%; top:50%; transform:translate(-50%,-50%) scale(0.6); opacity:0; pointer-events:none; }
        .like-burst.show { animation: likePop .7s ease forwards; }
        @keyframes likePop { 0%{ opacity:.2; transform:translate(-50%,-50%) scale(.5);} 50%{ opacity:1; transform:translate(-50%,-50%) scale(1);} 100%{ opacity:0; transform:translate(-50%,-50%) scale(1.3);} }
    </style>
    <meta name="reels-api" content="/api/public/reels">
</head>
<body class="bg-black">
    <div id="reels-root" class="h-screen overflow-hidden relative">
        <div id="loader" class="flex items-center justify-center h-full">
            <div class="animate-spin rounded-full h-16 w-16 border-4 border-purple-500 border-t-transparent"></div>
        </div>
        <div id="empty" class="hidden h-full w-full flex items-center justify-center text-white">
            <div class="text-center">
                <svg class="w-24 h-24 mx-auto mb-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                </svg>
                <h3 class="text-xl font-semibold mb-2">No Reels Yet</h3>
                <p class="text-gray-400">Check back later for amazing content!</p>
            </div>
        </div>
    </div>

    <!-- Comments Modal -->
    <div id="comments-overlay" class="hidden fixed inset-0 z-50">
        <div class="absolute inset-0 bg-black/70"></div>
        <div class="absolute inset-x-0 bottom-0">
            <div id="comments-sheet" class="bg-white rounded-t-2xl shadow-xl max-h-[75vh] overflow-hidden">
                <div class="flex items-center justify-between px-4 py-3 border-b">
                    <div class="font-semibold">Comments</div>
                    <button id="comments-close" class="p-2 rounded-full hover:bg-gray-100" aria-label="Close">
                        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <div id="comments-body" class="px-4 py-3 space-y-3 overflow-y-auto" style="max-height: 55vh">
                    <!-- Comments list dynamically injected here -->
                </div>
                <div class="border-t p-3 bg-gray-50">
                    <div class="flex gap-2">
                        <input id="guest-name" type="text" placeholder="Your name (optional)" class="hidden sm:block w-40 rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm" />
                        <input id="new-comment" type="text" placeholder="Write a comment..." class="flex-1 rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm" />
                        <button id="post-comment" class="px-4 py-2 rounded-md bg-indigo-600 text-white text-sm hover:bg-indigo-700">Post</button>
                    </div>
                </div>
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
        const overlay = document.getElementById('comments-overlay');
        const commentsBody = document.getElementById('comments-body');
        const commentsClose = document.getElementById('comments-close');
        const newCommentInput = document.getElementById('new-comment');
        const guestNameInput = document.getElementById('guest-name');
        const postCommentBtn = document.getElementById('post-comment');

        let reels = [];
        let currentIndex = 0;
        let scroller = null;
        const viewed = new Set();
        const viewTimers = new Map();
        const liked = new Set();
        let commentsOpenFor = null;
        let loadingComments = false;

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

            // Play/Pause overlay icon
            const playOverlay = h('div', { class: 'absolute inset-0 flex items-center justify-center pointer-events-none' });
            const playIcon = h('div', { class: 'bg-black/50 rounded-full p-6 opacity-0 transition-opacity duration-300' });
            playIcon.innerHTML = '<svg class="w-16 h-16 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z" /></svg>';
            playOverlay.appendChild(playIcon);
            container.appendChild(playOverlay);

            function flashPlayIcon(paused) {
                playIcon.innerHTML = paused
                    ? '<svg class="w-16 h-16 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z" /></svg>'
                    : '<svg class="w-16 h-16 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M6 4h4v16H6V4zm8 0h4v16h-4V4z" /></svg>';
                playIcon.style.opacity = '1';
                setTimeout(() => { playIcon.style.opacity = '0'; }, 650);
            }

            // Bottom overlay
            const bottomWrap = h('div', { class: 'pointer-events-none absolute inset-x-0 bottom-0 p-4' }, [
                h('div', { class: 'bg-gradient-to-t from-black/70 via-black/20 to-transparent rounded-xl -m-4 pb-8' }),
                h('div', { class: 'relative px-2 text-white' }, [
                    h('div', { class: 'text-lg font-semibold drop-shadow', text: (reel.title || reel.caption || reel.description || 'Toonga') }),
                    h('div', { class: 'mt-1 text-sm text-gray-200/80', text: (reel.subtitle || (reel.vendor && (reel.vendor.business_name || reel.vendor.name)) || '') }),
                    // Product info + CTA
                    (reel.product ? (function(){
                        const w = h('div', { class: 'mt-2 flex items-center gap-3 pointer-events-auto' });
                        const info = h('div', { class: 'flex-1' });
                        const priceText = formatPrice(reel.product.price, reel.product.currency);
                        info.appendChild(h('div', { class: 'text-sm font-medium', text: reel.product.name || '' }));
                        info.appendChild(h('div', { class: 'text-lg font-bold', text: priceText }));
                        let href = null;
                        if (reel.product.slug) href = `/products/${reel.product.slug}`;
                        const btn = h('a', { class: 'px-3 py-1.5 rounded-md bg-indigo-600 text-white text-sm hover:bg-indigo-700', href: href || '#', target: href ? '_self' : '' }, [ document.createTextNode('View Product') ]);
                        if (!href) btn.addEventListener('click', (e)=>{ e.preventDefault(); });
                        w.appendChild(info); w.appendChild(btn); return w; })() : null)
                ])
            ]);
            container.appendChild(bottomWrap);

            // Right action rail
            const rail = h('div', { class: 'absolute right-3 top-1/2 -translate-y-1/2 flex flex-col gap-4 text-white' });
            const btn = (svgPath, onClick, countText, fillClass) => {
                const b = h('button', { class: 'w-12 h-12 rounded-full bg-black/40 hover:bg-black/60 backdrop-blur flex items-center justify-center' });
                b.addEventListener('click', (e) => { e.stopPropagation(); onClick && onClick(); });
                const svg = h('svg', { class: 'w-6 h-6 ' + (fillClass||''), viewBox: '0 0 24 24', fill: 'currentColor' });
                svg.innerHTML = `<path d="${svgPath}"/>`;
                b.appendChild(svg);
                const wrap = h('div', {}, [ b ]);
                if (countText !== undefined) {
                    const span = h('div', { class: 'text-center text-xs mt-1 text-white', text: countText });
                    wrap.appendChild(span);
                }
                return wrap;
            };

            const heartPath = 'M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z';
            const likeWrap = btn(heartPath, async () => { await toggleLike(reel.id, likeWrap); }, formatCount(reel.likes_count), liked.has(reel.id) ? 'text-red-500' : '');
            rail.appendChild(likeWrap);

            const commentWrap = btn('M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm0 14H6l-2 2V4h16v12z', () => openComments(reel.id), formatCount(reel.comments_count||0));
            rail.appendChild(commentWrap);

            const shareWrap = btn('M18 8a3 3 0 11-6 0 3 3 0 016 0zM6 14a3 3 0 110-6 3 3 0 010 6zm12 2a3 3 0 11-6 0 3 3 0 016 0z', async () => {
                try {
                    const shareData = { title: reel.title || 'Toonga Reel', text: reel.description || '', url: window.location.href + `#reel-${reel.id}` };
                    if (navigator.share) await navigator.share(shareData); else { await navigator.clipboard.writeText(shareData.url); alert('Link copied to clipboard'); }
                } catch(e) { /* ignore */ }
            });
            rail.appendChild(shareWrap);
            container.appendChild(rail);

            // Mute toggle (top-left)
            const muteBtn = h('button', { class: 'absolute left-3 top-3 w-10 h-10 rounded-full bg-black/40 hover:bg-black/60 backdrop-blur flex items-center justify-center text-white' });
            const muteIcon = h('svg', { class: 'w-6 h-6', viewBox: '0 0 24 24', fill: 'currentColor' });
            function renderMuteIcon(muted) {
                muteIcon.innerHTML = muted
                    ? '<path d="M16.5 12a4.5 4.5 0 01-7.86 2.95l-1.42 1.42A6.5 6.5 0 0018.5 12h-2zm.5-9l-1.41 1.41L18.17 6H21l-4-3zM3 5.27l2.28 2.28L3 9h3l4 4v4l3.29 3.29L18.73 21 3 5.27z"/>'
                    : '<path d="M3 9v6h4l5 5V4L7 9H3zm13.5 3c0-1.77-1-3.29-2.5-4.03v8.05A4.49 4.49 0 0016.5 12z"/>';
            }
            renderMuteIcon(true);
            muteBtn.appendChild(muteIcon);
            muteBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                const isMuted = mediaEl.getAttribute('data-muted') !== '0';
                setMuted(mediaEl, type, !isMuted);
                renderMuteIcon(!isMuted);
            });
            container.appendChild(muteBtn);

            // Double click to like heart burst
            const burst = h('div', { class: 'like-burst', innerHTML: '<svg class="w-24 h-24 text-red-500" viewBox="0 0 24 24" fill="currentColor"><path d="'+heartPath+'"/></svg>' });
            container.appendChild(burst);
            container.addEventListener('dblclick', async () => {
                burst.classList.remove('show'); void burst.offsetWidth; burst.classList.add('show');
                await toggleLike(reel.id, likeWrap);
            });

            // Toggle play icon feedback
            container.addEventListener('click', () => {
                if (type === 'local') flashPlayIcon(!mediaEl.paused);
            });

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
                } else if (media && type === 'youtube') {
                    // Pause non-active YouTube iframes
                    if (i === currentIndex) sendYTCommand(media, 'playVideo'); else sendYTCommand(media, 'pauseVideo');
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

        function sendYTCommand(iframe, func) {
            try {
                iframe.contentWindow.postMessage(JSON.stringify({ event: 'command', func, args: '' }), '*');
            } catch (e) { /* ignore */ }
        }

        function setMuted(mediaEl, type, muted) {
            mediaEl.setAttribute('data-muted', muted ? '1' : '0');
            if (type === 'local') {
                mediaEl.muted = !!muted;
            } else if (type === 'youtube') {
                sendYTCommand(mediaEl, muted ? 'mute' : 'unMute');
            }
        }

        async function toggleLike(id, likeWrap) {
            const svg = likeWrap.querySelector('svg');
            const countSpan = likeWrap.querySelector('div.text-center');
            const isNowLiked = !liked.has(id);
            liked[isNowLiked ? 'add' : 'delete'](id);
            if (svg) svg.classList.toggle('text-red-500', isNowLiked);
            // Optimistic count update
            if (countSpan) {
                const current = countSpan.textContent || '0';
                const approx = parseApproxCount(current);
                countSpan.textContent = formatCount(Math.max(0, approx + (isNowLiked ? 1 : -1)));
            }
            try {
                await fetch(`/api/public/reels/${id}/like`, { method: 'POST', headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' } });
            } catch (e) {
                // revert
                liked[isNowLiked ? 'delete' : 'add'](id);
                if (svg) svg.classList.toggle('text-red-500', !isNowLiked);
                if (countSpan) {
                    const current = countSpan.textContent || '0';
                    const approx = parseApproxCount(current);
                    countSpan.textContent = formatCount(Math.max(0, approx + (isNowLiked ? -1 : 1)));
                }
            }
        }

        async function load() {
            try {
                const res = await fetch(apiUrl, { headers: { 'Accept': 'application/json' } });
                const payload = await res.json();
                reels = Array.isArray(payload) ? payload : (payload.data || []);
            } catch (e) {
                console.error('Failed to load reels', e);
                reels = [];
            }

            loader.classList.add('hidden');

            if (!reels || reels.length === 0) {
                emptyState.classList.remove('hidden');
                return;
            }

            scroller = document.createElement('div');
            scroller.className = 'snap-y snap-mandatory h-full overflow-y-scroll scrollbar-hide';
            scroller.addEventListener('scroll', onScroll, { passive: true });

            for (let i = 0; i < reels.length; i++) {
                const el = buildReelItem(reels[i], i);
                el.style.height = '100%';
                scroller.appendChild(el);
            }

            root.appendChild(scroller);
            setActive(0);

            // Swipe hint
            const hint = h('div', { class: 'absolute bottom-4 left-1/2 -translate-x-1/2 text-white text-sm reels-hint bg-black/40 rounded-full px-3 py-1 pointer-events-none' }, [ document.createTextNode('Swipe up for more') ]);
            root.appendChild(hint);
            setTimeout(() => { try { hint.remove(); } catch(e) {} }, 2500);
        }

        // Kick off
        load();

        // Comments modal logic
        async function openComments(id) {
            if (loadingComments) return;
            commentsOpenFor = id;
            loadingComments = true;
            commentsBody.innerHTML = '<div class="py-10 text-center text-gray-500">Loading comments...</div>';
            overlay.classList.remove('hidden');
            try {
                const res = await fetch(`/api/public/reels/${id}/comments`, { headers: { 'Accept': 'application/json' } });
                const data = await res.json();
                const list = Array.isArray(data) ? data : (data.data || []);
                renderComments(list);
            } catch (e) {
                commentsBody.innerHTML = '<div class="py-10 text-center text-red-500">Failed to load comments.</div>';
            } finally {
                loadingComments = false;
            }
        }
        function closeComments() { overlay.classList.add('hidden'); commentsOpenFor = null; }
        function renderComments(list) {
            commentsBody.innerHTML = '';
            if (!list || list.length === 0) {
                commentsBody.appendChild(h('div', { class: 'py-10 text-center text-gray-500', text: 'No comments yet. Be the first!' }));
                return;
            }
            list.forEach(c => {
                const row = h('div', { class: 'flex items-start gap-3' });
                const avatar = h('div', { class: 'w-9 h-9 rounded-full bg-gradient-to-br from-purple-500 to-pink-500 flex items-center justify-center text-white text-sm font-bold' });
                const name = (c.user && (c.user.name || c.user.email)) || 'Guest';
                avatar.textContent = (name||'?').charAt(0).toUpperCase();
                const body = h('div', { class: 'flex-1' });
                body.appendChild(h('div', { class: 'text-sm font-semibold', text: name }));
                if (c.created_at) body.appendChild(h('div', { class: 'text-xs text-gray-500', text: formatTimeAgo(c.created_at) }));
                body.appendChild(h('div', { class: 'mt-0.5 text-sm text-gray-800', text: c.comment || '' }));
                row.appendChild(avatar); row.appendChild(body);
                commentsBody.appendChild(row);
            });
        }
        async function postComment() {
            const id = commentsOpenFor; if (!id) return;
            const text = (newCommentInput.value || '').trim(); if (!text) return;
            const guestName = (guestNameInput.value || '').trim();
            postCommentBtn.disabled = true; postCommentBtn.textContent = 'Posting...';
            try {
                const res = await fetch(`/api/public/reels/${id}/comments`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                    body: JSON.stringify({ comment: text, guest_name: guestName || undefined })
                });
                const payload = await res.json();
                const item = payload && (payload.data || payload);
                if (item) {
                    // Prepend new comment
                    const current = commentsBody.querySelectorAll('div.flex.items-start').length;
                    renderComments([item]);
                    // append existing ones (simple approach: refetch list quickly)
                    try {
                        const r2 = await fetch(`/api/public/reels/${id}/comments`);
                        const d2 = await r2.json();
                        renderComments(Array.isArray(d2) ? d2 : (d2.data || []));
                    } catch(e) { /* ignore */ }
                    newCommentInput.value = '';
                }
            } catch (e) {
                alert('Failed to post comment');
            } finally { postCommentBtn.disabled = false; postCommentBtn.textContent = 'Post'; }
        }
        commentsClose.addEventListener('click', closeComments);
        overlay.addEventListener('click', (e) => { if (e.target === overlay) closeComments(); });
        postCommentBtn.addEventListener('click', postComment);

        // Keyboard navigation
        window.addEventListener('keydown', (e) => {
            if (!scroller) return;
            if (e.key === 'ArrowDown' || e.key === 'PageDown') { scroller.scrollTo({ top: (currentIndex+1)*scroller.clientHeight, behavior: 'smooth' }); e.preventDefault(); }
            if (e.key === 'ArrowUp' || e.key === 'PageUp') { scroller.scrollTo({ top: (currentIndex-1)*scroller.clientHeight, behavior: 'smooth' }); e.preventDefault(); }
            if (e.key === ' ') {
                const item = scroller.children[currentIndex]; if (!item) return;
                const media = item.querySelector('video,iframe'); const type = media?.dataset?.type;
                if (type === 'local') { media.paused ? media.play() : media.pause(); }
                e.preventDefault();
            }
        }, { passive: false });

        // Visibility pause
        document.addEventListener('visibilitychange', () => {
            if (!scroller) return;
            const item = scroller.children[currentIndex]; if (!item) return;
            const media = item.querySelector('video,iframe'); const type = media?.dataset?.type;
            if (document.hidden) {
                if (type === 'local') media.pause();
                if (type === 'youtube') sendYTCommand(media, 'pauseVideo');
            }
        });

        function parseApproxCount(text) {
            const t = (text||'').trim().toUpperCase();
            if (t.endsWith('M')) return Math.round(parseFloat(t)*1e6);
            if (t.endsWith('K')) return Math.round(parseFloat(t)*1e3);
            const n = parseInt(t.replace(/\D/g,''),10); return isNaN(n)?0:n;
        }

        function formatTimeAgo(date) {
            const d = new Date(date);
            const seconds = Math.floor((new Date() - d) / 1000);
            if (seconds < 60) return 'Just now';
            if (seconds < 3600) return Math.floor(seconds/60)+'m ago';
            if (seconds < 86400) return Math.floor(seconds/3600)+'h ago';
            if (seconds < 604800) return Math.floor(seconds/86400)+'d ago';
            return d.toLocaleDateString();
        }

        function formatPrice(price, currency) {
            try {
                const p = Number(price||0);
                if (currency && currency.symbol) return `${currency.symbol} ${p.toLocaleString('en-US',{minimumFractionDigits:0,maximumFractionDigits:0})}`;
                return `RWF ${p.toLocaleString('en-US',{minimumFractionDigits:0,maximumFractionDigits:0})}`;
            } catch(e) { return String(price||''); }
        }

        function formatCount(n) {
            n = Number(n || 0);
            if (n >= 1e9) return (n/1e9).toFixed(1)+'B';
            if (n >= 1e6) return (n/1e6).toFixed(1)+'M';
            if (n >= 1e3) return (n/1e3).toFixed(1)+'K';
            return String(n);
        }
    })();
    </script>
</body>
</html>
