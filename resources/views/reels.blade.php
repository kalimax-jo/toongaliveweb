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

    <script>
    (function() {
        const apiUrl = document.querySelector('meta[name="reels-api"]').getAttribute('content');
        const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const root = document.getElementById('reels-root');
        const loader = document.getElementById('loader');
        const emptyState = document.getElementById('empty');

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
            const bottomWrap = h('div', { class: 'pointer-events-none absolute inset-x-0 bottom-0 p-4' }, [
                h('div', { class: 'bg-gradient-to-t from-black/70 via-black/20 to-transparent rounded-xl -m-4 pb-8' }),
                h('div', { class: 'relative px-2 text-white' }, [
                    h('div', { class: 'text-lg font-semibold drop-shadow', text: (reel.title || reel.caption || reel.description || 'Toonga') }),
                    h('div', { class: 'mt-1 text-sm text-gray-200/80', text: (reel.subtitle || (reel.vendor && reel.vendor.business_name) || '') })
                ])
            ]);
            container.appendChild(bottomWrap);

            // Right action rail
            const rail = h('div', { class: 'absolute right-3 top-1/2 -translate-y-1/2 flex flex-col gap-4 text-white' });
            const btn = (svgPath, onClick, countText) => {
                const b = h('button', { class: 'w-12 h-12 rounded-full bg-black/40 hover:bg-black/60 backdrop-blur flex items-center justify-center' });
                b.addEventListener('click', (e) => { e.stopPropagation(); onClick && onClick(); });
                const svg = h('svg', { class: 'w-6 h-6', viewBox: '0 0 24 24', fill: 'currentColor' });
                svg.innerHTML = `<path d="${svgPath}"/>`;
                b.appendChild(svg);
                const wrap = h('div', {}, [ b ]);
                if (countText !== undefined) {
                    const span = h('div', { class: 'text-center text-xs mt-1 text-white', text: countText });
                    wrap.appendChild(span);
                }
                return wrap;
            };

            const likeCount = h('span', { class: 'hidden' });
            const likeWrap = btn('M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z', async () => {
                try {
                    const res = await fetch(`/api/public/reels/${reel.id}/like`, { method: 'POST', headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' } });
                    const data = await res.json();
                    const span = likeWrap.querySelector('div.text-center'); if (span && data && typeof data.likes_count !== 'undefined') span.textContent = formatCount(data.likes_count);
                } catch (e) { console.warn('like failed', e); }
            }, formatCount(reel.likes_count));
            rail.appendChild(likeWrap);

            const commentWrap = btn('M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2v10z');
            rail.appendChild(commentWrap);

            const shareWrap = btn('M18 8a3 3 0 11-6 0 3 3 0 016 0zM6 14a3 3 0 110-6 3 3 0 010 6zm12 2a3 3 0 11-6 0 3 3 0 016 0z', async () => {
                try {
                    const shareData = { title: reel.title || 'Toonga Reel', text: reel.description || '', url: window.location.href + `#reel-${reel.id}` };
                    if (navigator.share) await navigator.share(shareData); else { await navigator.clipboard.writeText(shareData.url); alert('Link copied to clipboard'); }
                } catch(e) { /* ignore */ }
            });
            rail.appendChild(shareWrap);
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
        }

        // Kick off
        load();
    })();
    </script>
</body>
</html>
