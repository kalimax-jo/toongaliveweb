document.addEventListener('DOMContentLoaded', function() {

    /* ===== iOS/Android FULL HEIGHT FIX ===== */
    function setAppHeightVar() {
        const vv = window.visualViewport;
        const h = vv ? vv.height : window.innerHeight;
        document.documentElement.style.setProperty('--app-height', `${Math.floor(h)}px`);
        document.querySelectorAll('.reel-item-wrapper').forEach(wrapper => {
            wrapper.style.height = `${h}px`;
        });
    }
    setAppHeightVar();
    window.addEventListener('resize', setAppHeightVar);
    window.addEventListener('orientationchange', setAppHeightVar);
    if (window.visualViewport) window.visualViewport.addEventListener('resize', setAppHeightVar);

    /* ===== DRAWER FUNCTIONALITY ===== */
    (function setupDrawer() {
        const drawer = document.getElementById('appDrawer');
        const drawerMask = document.getElementById('drawerMask');
        const menuBtn = document.getElementById('reelsMenuBtn');
        const closeBtn = document.getElementById('drawerCloseBtn');
        if (!drawer || !menuBtn) return;

        function openDrawer() {
            drawer.classList.add('open');
            drawer.setAttribute('aria-hidden', 'false');
            drawerMask && drawerMask.classList.add('open');
            document.body.style.overflow = 'hidden';
        }
        function closeDrawer() {
            drawer.classList.remove('open');
            drawer.setAttribute('aria-hidden', 'true');
            drawerMask && drawerMask.classList.remove('open');
            document.body.style.overflow = '';
        }

        menuBtn.addEventListener('click', function() {
            drawer.classList.contains('open') ? closeDrawer() : openDrawer();
        });
        closeBtn && closeBtn.addEventListener('click', closeDrawer);
        drawerMask && drawerMask.addEventListener('click', closeDrawer);

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && drawer.classList.contains('open')) closeDrawer();
        });
    })();

    const apiMeta = document.querySelector('meta[name="reels-api"]');
    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
    const apiUrl = apiMeta ? apiMeta.getAttribute('content') : '/api/public/reels';
    const csrf = csrfMeta ? csrfMeta.getAttribute('content') : '';

    const reelsRoot = document.getElementById('reels-root');
    const loader = document.getElementById('loader');
    const emptyState = document.getElementById('emptyState');
    const swipeIndicator = document.getElementById('swipeIndicator');
    const sideActions = document.getElementById('sideActions');
    const floatingAppButtons = document.getElementById('floatingAppButtons');

    const likeBtn = document.getElementById('likeBtn');
    const likeCount = document.getElementById('likeCount');
    const commentBtn = document.getElementById('commentBtn');
    const commentCount = document.getElementById('commentCount');
    const shareBtn = document.getElementById('shareBtn');
    const saveBtn = document.getElementById('saveBtn');
    const soundBtn = document.getElementById('soundBtn');
    const volumeSlider = document.getElementById('volumeSlider');
    const volumeSliderWrap = document.getElementById('volumeSliderWrap');

    const commentsOverlay = document.getElementById('comments-overlay');
    const commentsClose = document.getElementById('comments-close');
    const commentInput = document.getElementById('comment-input');
    const commentPostBtn = document.getElementById('comment-post-btn');
    const commentsList = document.getElementById('comments-list');
    const commentsTitle = document.getElementById('comments-title');
    const commentsHeaderSub = document.getElementById('comments-header-sub');

    let reelsData = [];
    let currentReelIndex = 0;
    let touchStartY = 0;
    let isMuted = true;
    let volumeLevel = 0;
    let lastTap = 0;
    let hasInteracted = false;
    let isSwiping = false;
    let scroller = null;
    let commentsLoadedForReelId = null;
    let reelObserver = null;

    // Track play attempts per video (prevents infinite tries)
    const playAttempts = new WeakMap();

    // Follow button registry
    const followButtonRegistry = new Map();

    // Volume auto-hide
    let volumeHideTimer = null;

    function clearVolumeHide() {
        if (volumeHideTimer) { clearTimeout(volumeHideTimer); volumeHideTimer = null; }
    }
    function scheduleVolumeHide() {
        clearVolumeHide();
        volumeHideTimer = setTimeout(hideVolumeSlider, 3000);
    }
    function showVolumeSlider() {
        if (!volumeSliderWrap) return;
        volumeSliderWrap.classList.remove('hidden');
        volumeSliderWrap.classList.remove('vs-hidden');
        volumeSliderWrap.setAttribute('aria-hidden', 'false');
        scheduleVolumeHide();
    }
    function hideVolumeSlider() {
        if (!volumeSliderWrap) return;
        volumeSliderWrap.classList.add('vs-hidden');
        volumeSliderWrap.setAttribute('aria-hidden', 'true');
        clearVolumeHide();
        setTimeout(() => volumeSliderWrap.classList.add('hidden'), 300);
    }

    /* ===== Autoplay prompt helper ===== */
    function showAutoplayPrompt(reelEl, videoEl) {
        if (!reelEl || !videoEl) return;
        if (reelEl.querySelector('.autoplay-prompt')) return;

        const wrap = document.createElement('div');
        wrap.className = 'autoplay-prompt';

        const btn = document.createElement('button');
        btn.type = 'button';
        btn.innerHTML = '<i class="fas fa-play"></i><span>Tap to play video</span>';
        btn.addEventListener('click', function() {
            try {
                videoEl.muted = false;
                videoEl.play().catch(() => {});
            } catch(e) {
                try { videoEl.play().catch(() => {}); } catch(er) {}
            }
            wrap.remove();
        });

        wrap.appendChild(btn);
        reelEl.appendChild(wrap);
    }

    /* ===== Auth ===== */
    function getAuthState() {
        const authValue = reelsRoot?.dataset.auth;
        return authValue === 'true' || authValue === '1';
    }

    /* ===== Media path normalizer (IMPORTANT FIX) ===== */
    function normalizeMediaPath(path) {
        if (!path) return null;
        const p = String(path).trim();
        if (!p) return null;

        // already absolute
        if (p.startsWith('http://') || p.startsWith('https://')) return p;

        // if it's a data/blob url
        if (p.startsWith('blob:') || p.startsWith('data:')) return p;

        // clean leading slashes
        const clean = p.replace(/^\/+/, '');

        // if already "storage/.."
        if (clean.startsWith('storage/')) return `/${clean}`;

        // if already "public/storage/.."
        if (clean.startsWith('public/storage/')) return `/${clean.replace(/^public\//,'')}`;

        // typical Laravel disk: /storage/...
        return `/storage/${clean}`;
    }

    /* ===== Vendor helpers ===== */
    function getVendorName(vendor) {
        if (!vendor) return 'Vendor';
        return vendor.business_name || vendor.name || vendor?.user?.name || vendor.contact_name || vendor.email || 'Vendor';
    }
    function getVendorLogo(vendor) {
        if (!vendor) return null;
        const logo = vendor.logo_url || vendor.logo;
        return normalizeMediaPath(logo);
    }
    function resolveVendorSource(reel) {
        if (!reel) return null;
        return reel.vendor_profile || reel.vendorProfile || reel.vendor || reel.product?.vendor || null;
    }

    /* ===== FOLLOW BUTTON SYSTEM ===== */
    function registerFollowButton(reelId, button) {
        if (!reelId || !button) return;
        if (!followButtonRegistry.has(reelId)) followButtonRegistry.set(reelId, new Set());
        followButtonRegistry.get(reelId).add(button);
    }

    function updateFollowButtonVisual(button, isFollowing) {
        if (!button) return;
        button.classList.toggle('following', isFollowing);
        button.innerHTML = isFollowing
            ? '<i class="fas fa-check"></i> Following'
            : '<i class="fas fa-plus"></i> Follow';
        button.setAttribute('aria-pressed', isFollowing ? 'true' : 'false');
    }

    function syncFollowButtons(reelId, isFollowing) {
        const buttons = followButtonRegistry.get(reelId);
        if (!buttons) return;
        buttons.forEach(btn => updateFollowButtonVisual(btn, isFollowing));
    }

    function createLoginRedirect() {
        const returnUrl = encodeURIComponent(window.location.pathname + window.location.hash);
        return `/login?intended=${returnUrl}`;
    }

    async function handleFollowToggle(event, reel) {
        if (event) { event.preventDefault(); event.stopPropagation(); }
        if (!reel || !reel.vendor_id) return;

        if (!getAuthState()) {
            showToast('Please login to follow stores', 'error');
            setTimeout(() => window.location.href = createLoginRedirect(), 1200);
            return;
        }

        const shouldFollow = !reel.is_following_vendor;
        const method = shouldFollow ? 'POST' : 'DELETE';
        const targetButton = event?.currentTarget;

        syncFollowButtons(reel.id, shouldFollow);
        if (targetButton) targetButton.disabled = true;

        try {
            const res = await fetch(`/api/public/vendors/${reel.vendor_id}/follow`, {
                method,
                headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                credentials: 'same-origin',
            });

            if (!res.ok) {
                if (res.status === 401) {
                    showToast('Please login to manage follows', 'error');
                    setTimeout(() => window.location.href = createLoginRedirect(), 1000);
                } else {
                    showToast('Unable to update follow status', 'error');
                }
                syncFollowButtons(reel.id, !!reel.is_following_vendor);
                return;
            }

            const data = await res.json().catch(() => ({}));
            const finalState = !!data.is_following;
            reel.is_following_vendor = finalState;
            syncFollowButtons(reel.id, finalState);

            showToast(
                finalState
                    ? `You're now following ${getVendorName(resolveVendorSource(reel))}!`
                    : `Unfollowed store`,
                'success'
            );
        } catch (err) {
            showToast('Network error while updating follow', 'error');
            syncFollowButtons(reel.id, !!reel.is_following_vendor);
        } finally {
            if (targetButton) targetButton.disabled = false;
        }
    }

    function buildFollowButton(reel) {
        if (!reel || !reel.id || !reel.vendor_id) return null;

        const button = document.createElement('button');
        button.className = 'follow-btn';
        button.type = 'button';
        registerFollowButton(reel.id, button);
        updateFollowButtonVisual(button, !!reel.is_following_vendor);
        button.addEventListener('click', (event) => handleFollowToggle(event, reel));
        return button;
    }

    function createVendorProductOverlay(reel) {
        const overlay = document.createElement('div');
        overlay.className = 'vendor-product-overlay';

        const vendorSource = resolveVendorSource(reel);
        const vendorName = getVendorName(vendorSource);
        const vendorLogo = getVendorLogo(vendorSource);

        let vendorAvatarHtml = '';
        if (vendorLogo) {
            vendorAvatarHtml = `
                <div class="vendor-avatar">
                    <img src="${vendorLogo}" alt="${vendorName} logo" loading="lazy">
                </div>
            `;
        } else {
            const initial = vendorName.trim().charAt(0).toUpperCase() || 'V';
            vendorAvatarHtml = `<div class="vendor-avatar-fallback-large">${initial}</div>`;
        }

        overlay.innerHTML = `
            <div class="vendor-card">
                <div class="vendor-info">
                    ${vendorAvatarHtml}
                    <div class="vendor-details">
                        <div class="vendor-name">${vendorName}</div>
                        <div class="vendor-handle">${reel.store_name || ''}</div>
                    </div>
                </div>
                <div class="follow-btn-container"></div>
            </div>
        `;

        const followBtnContainer = overlay.querySelector('.follow-btn-container');
        const followBtn = buildFollowButton(reel);
        if (followBtn && followBtnContainer) followBtnContainer.appendChild(followBtn);

        return overlay;
    }

    /* ===== Toast ===== */
    function showToast(message, type = 'info') {
        const container = document.getElementById('toastContainer');
        const toast = document.createElement('div');
        toast.className = `toast ${type}`;
        toast.textContent = message;
        container.appendChild(toast);

        requestAnimationFrame(() => {
            toast.style.opacity = '1';
            toast.style.transform = 'translateY(0) translateX(0)';
        });

        setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.transform = 'translateY(-15px) translateX(15px)';
            setTimeout(() => toast.remove(), 350);
        }, 3500);

        toast.addEventListener('click', () => {
            toast.style.opacity = '0';
            toast.style.transform = 'translateY(-15px) translateX(15px)';
            setTimeout(() => toast.remove(), 350);
        });
    }

    /* ===== Helpers ===== */
    function detectVideoType(url) {
        if (!url) return 'local';
        if (url.includes('youtube.com') || url.includes('youtu.be')) return 'youtube';
        if (url.includes('tiktok.com')) return 'tiktok';
        if (url.includes('instagram.com')) return 'instagram';
        if (url.includes('drive.google.com')) return 'gdrive';
        return 'local';
    }

    function extractYouTubeId(url) {
        const patterns = [
            /youtu\.be\/([a-zA-Z0-9_-]{11})/,
            /youtube\.com\/watch\?v=([a-zA-Z0-9_-]{11})/,
            /youtube\.com\/embed\/([a-zA-Z0-9_-]{11})/,
            /youtube\.com\/shorts\/([a-zA-Z0-9_-]{11})/
        ];
        for (const p of patterns) {
            const m = url.match(p);
            if (m) return m[1];
        }
        return null;
    }

    function createYouTubeEmbedUrl(videoId) {
        return `https://www.youtube.com/embed/${videoId}?autoplay=0&mute=1&controls=0&modestbranding=1&rel=0&playsinline=1&enablejsapi=1`;
    }

    function formatCount(count) {
        count = Number(count || 0);
        if (count >= 1_000_000) return (count / 1_000_000).toFixed(1) + 'M';
        if (count >= 1_000)    return (count / 1_000).toFixed(1) + 'K';
        return count.toString();
    }

    function createVideoFallback(url, type, container) {
        const fallback = document.createElement('div');
        fallback.className = 'video-fallback';

        let platformName = 'External';
        let platformColor = '#f3b93a';

        if (type === 'youtube') { platformName = 'YouTube'; platformColor = '#ff0000'; }
        else if (type === 'tiktok') { platformName = 'TikTok'; platformColor = '#000000'; }
        else if (type === 'instagram') { platformName = 'Instagram'; platformColor = '#E4405F'; }

        const content = document.createElement('div');
        content.className = 'fallback-content';

        const safeUrl = url && url !== '#' ? url : null;

        content.innerHTML = `
            <div class="fallback-play-btn" style="background:${platformColor}">
                <i class="fas fa-play"></i>
            </div>
            <h3 style="color:#fff;margin-bottom:8px;">${safeUrl ? `Watch on ${platformName}` : 'Video missing'}</h3>
            <p style="color:rgba(255,255,255,0.7);font-size:14px;">
                ${safeUrl ? `Tap to open this reel in ${platformName}` : 'This reel does not have a valid video URL.'}
            </p>
        `;

        content.querySelector('.fallback-play-btn')
            .addEventListener('click', () => {
                if (safeUrl) window.open(safeUrl, '_blank', 'noopener');
            });

        fallback.appendChild(content);
        container.appendChild(fallback);
    }

    function controlYouTubeIframe(iframe, command, args = []) {
        if (!iframe || !iframe.contentWindow) return;
        try {
            iframe.contentWindow.postMessage(JSON.stringify({
                event: 'command',
                func: command,
                args: args
            }), '*');
        } catch (err) {}
    }

    /* ===== IMPORTANT FIX: robust video src resolver ===== */
    function resolveReelVideoSrc(reel) {
        let src =
            reel?.video_url ||
            reel?.video ||
            reel?.media_url ||
            reel?.video_path ||
            reel?.videoPath ||
            reel?.path ||
            reel?.url ||
            reel?.file_url ||
            reel?.file ||
            reel?.videoFile ||
            '';

        src = (typeof src === 'string') ? src.trim() : (src ? String(src).trim() : '');

        const normalized = normalizeMediaPath(src);
        return normalized || src || '';
    }

    function createReelElement(reel, index) {
        const wrapper = document.createElement('div');
        wrapper.className = 'reel-item-wrapper';
        wrapper.dataset.index = index;
        wrapper.dataset.reelId = reel.id;

        const videoContainer = document.createElement('div');
        videoContainer.className = 'video-container';

        const src = resolveReelVideoSrc(reel);

        if (!src) {
            createVideoFallback('#', 'local', videoContainer);
            wrapper.appendChild(createVendorProductOverlay(reel));
            wrapper.appendChild(videoContainer);
            return wrapper;
        }

        const type = detectVideoType(src);

        if (type === 'youtube') {
            const videoId = extractYouTubeId(src);
            if (videoId) {
                const iframe = document.createElement('iframe');
                iframe.className = 'video-iframe';
                iframe.src = createYouTubeEmbedUrl(videoId);
                iframe.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture';
                iframe.allowFullscreen = true;
                iframe.setAttribute('playsinline', '');
                iframe.setAttribute('webkit-playsinline', '');
                videoContainer.appendChild(iframe);
            } else {
                createVideoFallback(src, 'youtube', videoContainer);
            }
        } else if (type === 'local') {
            const video = document.createElement('video');
            video.className = 'video-element';
            video.setAttribute('playsinline', '');
            video.setAttribute('webkit-playsinline', '');
            video.setAttribute('autoplay', '');
            video.muted = true;
            video.loop = true;
            video.playsInline = true;
            video.preload = 'auto';
            video.defaultMuted = true;
            video.src = src;

            video.addEventListener('error', function() {
                showToast('Video failed to load (check URL / storage path)', 'error');
                showAutoplayPrompt(wrapper, video);
            });

            video.addEventListener('loadeddata', function() {
                video.dataset.ready = 'true';
            });

            try { video.load(); } catch(e) {}

            videoContainer.appendChild(video);
        } else {
            createVideoFallback(src, type, videoContainer);
        }

        wrapper.appendChild(createVendorProductOverlay(reel));
        wrapper.appendChild(videoContainer);
        return wrapper;
    }

    async function loadReelsData() {
        try {
            const res = await fetch(apiUrl, {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
            });
            if (!res.ok) throw new Error(res.status);
            const data = await res.json();

            if (Array.isArray(data)) return data;
            if (data && Array.isArray(data.data)) return data.data;
            if (data && Array.isArray(data.reels)) return data.reels;
            return [];
        } catch (e) {
            showToast('Failed to load reels', 'error');
            return [];
        }
    }

    function hideLoader() { if (loader) loader.style.display = 'none'; }

    function showEmptyState() {
        hideLoader();
        emptyState.classList.remove('hidden');
        sideActions.classList.add('hidden');
        floatingAppButtons.classList.add('hidden');
    }

    function updateVideoInfo(reel) {
        likeCount.textContent = formatCount(reel.likes_count || reel.likes || 0);

        const commentsTotal =
            reel.comments_count ||
            (Array.isArray(reel.comments) ? reel.comments.length : 0);

        commentCount.textContent = formatCount(commentsTotal);
        commentsTitle.textContent = `${commentsTotal || 0} Comments`;
        commentsHeaderSub.textContent = 'Join the conversation';

        likeBtn.classList.toggle('liked', !!reel.is_liked_by_user);
        saveBtn.classList.toggle('saved', !!reel.is_saved_by_user);

        updateSoundButton();
    }

    function applyVolumeToCurrentReel() {
        if (!scroller) return;
        const currentReel = scroller.children[currentReelIndex];
        if (!currentReel) return;

        const video = currentReel.querySelector('video');
        const iframe = currentReel.querySelector('iframe.video-iframe');

        const vol = volumeLevel;
        const muted = vol === 0 || isMuted;

        if (video) {
            video.muted = muted;
            video.volume = muted ? 0 : (vol / 100);
        }

        if (iframe) {
            controlYouTubeIframe(iframe, 'setVolume', [vol]);
            controlYouTubeIframe(iframe, muted ? 'mute' : 'unMute');
        }
    }

    function playVideoElement(video) {
        if (!video) return Promise.resolve(false);

        // Force muted for autoplay
        video.muted = true;

        return video.play().then(() => {
            return true;
        }).catch(error => {
            // Keep retrying, don't give up
            console.log('Autoplay retry:', error.message);
            return false;
        });
    }

    function playCurrentVideo() {
        if (!scroller) return;

        const currentReel = scroller.children[currentReelIndex];
        if (!currentReel) return;

        const video = currentReel.querySelector('video');
        const iframe = currentReel.querySelector('iframe.video-iframe');

        const muted = isMuted || volumeLevel === 0;

        Array.from(scroller.children).forEach((reelEl, i) => {
            if (i === currentReelIndex) return;
            const v = reelEl.querySelector('video');
            const f = reelEl.querySelector('iframe.video-iframe');
            if (v) {
                try { v.pause(); } catch(e) {}
            }
            if (f) { controlYouTubeIframe(f, 'pauseVideo'); }
        });

        if (video) {
            video.muted = true; // Always start muted for autoplay
            video.volume = muted ? 0 : (volumeLevel / 100);
            video.loop = true; // Enable loop for continuous playback

            // Immediate play attempt
            playVideoElement(video);
            
            // Retry every 100ms for first 5 seconds
            const retryInterval = setInterval(() => {
                if (video.paused) {
                    playVideoElement(video);
                }
            }, 100);
            
            setTimeout(() => clearInterval(retryInterval), 5000);
            
            // Long-term monitoring - keep video playing
            const keepAlive = setInterval(() => {
                if (video.paused && currentReel === scroller.children[currentReelIndex]) {
                    playVideoElement(video);
                }
            }, 1000);
            
            // Store interval for cleanup
            video.dataset.keepAliveInterval = keepAlive;
            
            // Cleanup on pause event from switching reels
            video.addEventListener('pause', function cleanupOnSwitch() {
                if (currentReel !== scroller.children[currentReelIndex]) {
                    clearInterval(keepAlive);
                    video.removeEventListener('pause', cleanupOnSwitch);
                }
            });
            
            // Handle ended event - replay immediately
            video.addEventListener('ended', function replayVideo() {
                playVideoElement(video);
            });
            
        } else if (iframe) {
            controlYouTubeIframe(iframe, 'playVideo');
            controlYouTubeIframe(iframe, muted ? 'mute' : 'unMute');
        }

        applyVolumeToCurrentReel();
    }

    function updateSoundButton() {
        const icon = soundBtn.querySelector('i');
        const muted = isMuted || volumeLevel === 0;
        icon.className = muted ? 'fas fa-volume-mute' : 'fas fa-volume-up';
    }

    function getSnapPageHeight() {
        if (!scroller) return window.innerHeight;
        return scroller.clientHeight || window.innerHeight;
    }

    function navigateToReel(index) {
        if (index < 0 || index >= reelsData.length) return;
        showReel(index);
    }

    function showReel(index) {
        if (index < 0 || index >= reelsData.length) return;

        if (scroller && scroller.children[currentReelIndex]) {
            const currentVideo = scroller.children[currentReelIndex].querySelector('video');
            const currentIframe = scroller.children[currentReelIndex].querySelector('iframe.video-iframe');
            if (currentVideo) { try { currentVideo.pause(); } catch(e) {} }
            if (currentIframe) { controlYouTubeIframe(currentIframe, 'pauseVideo'); }
        }

        currentReelIndex = index;

        if (scroller) {
            const pageH = getSnapPageHeight();
            scroller.scrollTo({ top: index * pageH, behavior: 'smooth' });
        }

        const reel = reelsData[index];
        updateVideoInfo(reel);

        setTimeout(() => playCurrentVideo(), 250);
        commentsLoadedForReelId = null;
    }

    function setupTouchEvents() {
        if (!scroller) return;
        scroller.addEventListener('touchstart', handleTouchStart, { passive: true });
        scroller.addEventListener('touchmove', handleTouchMove, { passive: true });
        scroller.addEventListener('touchend',  handleTouchEnd,  { passive: true });
    }

    function handleTouchStart(e) {
        touchStartY = e.touches[0].clientY;
        isSwiping = false;
    }

    function handleTouchMove(e) {
        if (!touchStartY) return;
        const diffY = Math.abs(e.touches[0].clientY - touchStartY);
        if (diffY > 10) isSwiping = true;
    }

    function handleTouchEnd(e) {
        // Mark as interacted to enable unmute option
        if (!hasInteracted) {
            hasInteracted = true;
        }
        
        if (!touchStartY || !isSwiping) {
            const now = Date.now();
            const diff = now - lastTap;
            if (diff < 300 && diff > 0) {
                const heart = document.createElement('div');
                heart.className = 'heart-animation';
                heart.innerHTML = '<i class="fas fa-heart"></i>';
                heart.style.top  = e.changedTouches[0].clientY + 'px';
                heart.style.left = e.changedTouches[0].clientX + 'px';
                document.body.appendChild(heart);
                setTimeout(() => heart.remove(), 900);
                handleLike();
            }
            lastTap = now;
            touchStartY = 0;
            isSwiping = false;
            return;
        }

        const touchEndY = e.changedTouches[0].clientY;
        const diffY = touchStartY - touchEndY;

        if (Math.abs(diffY) > 60) {
            if (diffY > 0) {
                if (currentReelIndex < reelsData.length - 1) navigateToReel(currentReelIndex + 1);
            } else {
                if (currentReelIndex > 0) navigateToReel(currentReelIndex - 1);
            }
        }

        touchStartY = 0;
        isSwiping = false;
    }

    async function handleLike() {
        const reel = reelsData[currentReelIndex];
        if (!reel) return;

        if (!getAuthState()) {
            showToast('Please login to like reels', 'error');
            setTimeout(() => window.location.href = createLoginRedirect(), 1100);
            return;
        }

        const wasLiked = likeBtn.classList.toggle('liked');
        const current = reel.likes_count || 0;
        const newCount = wasLiked ? current + 1 : Math.max(0, current - 1);
        reel.likes_count = newCount;
        likeCount.textContent = formatCount(newCount);

        try {
            const res = await fetch(`/api/public/reels/${reel.id}/like`, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' }
            });
            if (!res.ok) throw new Error('bad');
            reel.is_liked_by_user = wasLiked;
        } catch {
            likeBtn.classList.toggle('liked');
            reel.likes_count = current;
            likeCount.textContent = formatCount(current);
        }
    }

    async function handleSave() {
        const reel = reelsData[currentReelIndex];
        if (!reel) return;

        if (!getAuthState()) {
            showToast('Please login to save reels', 'error');
            setTimeout(() => window.location.href = createLoginRedirect(), 1100);
            return;
        }

        const wasSaved = saveBtn.classList.toggle('saved');

        try {
            const res = await fetch(`/api/public/reels/${reel.id}/save`, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' }
            });
            if (!res.ok) throw new Error('bad');
            reel.is_saved_by_user = wasSaved;
            showToast(wasSaved ? 'Reel saved!' : 'Reel unsaved', 'success');
        } catch {
            saveBtn.classList.toggle('saved');
            showToast('Failed to save reel', 'error');
        }
    }

    function handleShare() {
        const reel = reelsData[currentReelIndex];
        if (!reel) return;

        const url = reel.share_url || (window.location.origin + '/reels/' + reel.id);

        if (navigator.share) {
            navigator.share({
                title: 'Toonga Reels',
                text: reel.caption || 'Check out this reel!',
                url
            }).catch(() => {});
        } else {
            navigator.clipboard.writeText(url)
                .then(() => showToast('Link copied to clipboard', 'success'))
                .catch(() => showToast('Failed to copy link', 'error'));
        }
    }

    window.toggleSound = function toggleSound() {
        showVolumeSlider();

        if (isMuted || volumeLevel === 0) {
            isMuted = false;
            if (!volumeSlider.value || volumeSlider.value === '0') {
                volumeLevel = 80;
                volumeSlider.value = '80';
            } else {
                volumeLevel = parseInt(volumeSlider.value || '80', 10);
            }
        } else {
            isMuted = true;
            volumeLevel = 0;
            volumeSlider.value = '0';
        }

        updateSoundButton();
        applyVolumeToCurrentReel();
        showToast(isMuted ? 'Sound muted' : 'Sound on', 'info');
    };

    function onVolumeChange(e) {
        const value = parseInt(e.target.value, 10);
        if (isNaN(value)) return;

        volumeLevel = value;
        isMuted = value === 0;
        updateSoundButton();
        applyVolumeToCurrentReel();

        showVolumeSlider();
        scheduleVolumeHide();
    }

    /* ===== Comments ===== */
    function formatCommentDate(raw) {
        if (!raw) return '';
        const d = new Date(raw);
        if (!isNaN(d.getTime())) {
            const diff = Date.now() - d.getTime();
            const minutes = Math.floor(diff / 60000);
            const hours = Math.floor(diff / 3600000);
            const days = Math.floor(diff / 86400000);

            if (minutes < 60) return minutes + 'm ago';
            if (hours < 24) return hours + 'h ago';
            if (days < 7) return days + 'd ago';

            return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
        }
        return String(raw).split(/[ ,]/)[0];
    }

    function renderCommentsList(comments) {
        commentsList.innerHTML = '';

        if (!comments || !comments.length) {
            const empty = document.createElement('div');
            empty.className = 'comments-empty';
            empty.textContent = 'No comments yet. Be the first one.';
            commentsList.appendChild(empty);
            return;
        }

        comments.forEach(c => {
            const item = document.createElement('div');
            item.className = 'comment-item';

            const name = c.user?.name || c.user_name || c.author_name || 'User';
            const rawTime = c.created_at || c.created_at_human || c.created_at_readable || c.time_ago || '';
            const time = formatCommentDate(rawTime);
            const text = c.comment || c.body || c.text || c.content || '';

            item.innerHTML = `
                <div class="comment-header">
                    <span class="comment-name"></span>
                    <span class="comment-time"></span>
                </div>
                <div class="comment-text"></div>
            `;
            item.querySelector('.comment-name').textContent = name;
            item.querySelector('.comment-time').textContent = time;
            item.querySelector('.comment-text').textContent = text;

            commentsList.appendChild(item);
        });
    }

    async function loadCommentsForCurrentReel() {
        const reel = reelsData[currentReelIndex];
        if (!reel) return;

        if (commentsLoadedForReelId === reel.id) return;
        commentsLoadedForReelId = reel.id;

        commentsList.innerHTML = '<div class="comments-loading">Loading comments...</div>';

        try {
            const res = await fetch(`/api/public/reels/${reel.id}/comments`, {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
            });
            if (!res.ok) throw new Error('Failed loading comments');

            const data = await res.json();
            const list = Array.isArray(data)
                ? data
                : (Array.isArray(data.comments) ? data.comments : (Array.isArray(data.data) ? data.data : []));

            renderCommentsList(list);

            const total = reel.comments_count ?? (Array.isArray(list) ? list.length : 0) ?? 0;
            commentsTitle.textContent = `${total} Comments`;
        } catch (err) {
            commentsList.innerHTML = '<div class="comments-empty">Failed to load comments.</div>';
        }
    }

    function showComments() {
        commentsOverlay.classList.add('show');
        loadCommentsForCurrentReel();
        setTimeout(() => commentInput.focus(), 100);
    }

    function hideComments() {
        commentsOverlay.classList.remove('show');
        commentInput.blur();
    }

    function postComment() {
        const text = commentInput.value.trim();
        if (!text) return;

        if (!getAuthState()) {
            showToast('Please login to comment on reels', 'error');
            setTimeout(() => window.location.href = createLoginRedirect(), 1100);
            return;
        }

        const reel = reelsData[currentReelIndex];
        if (!reel) return;

        commentPostBtn.disabled = true;

        const formData = new FormData();
        formData.append('comment', text);

        fetch(`/api/public/reels/${reel.id}/comments`, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
            body: formData
        })
        .then(async (res) => {
            if (!res.ok) throw new Error('Failed');
            const data = await res.json().catch(() => ({}));

            const displayName = data?.user?.name || 'You';
            const createdAt = data?.comment?.created_at || new Date().toISOString();
            const dateOnly = formatCommentDate(createdAt);

            const item = document.createElement('div');
            item.className = 'comment-item';
            item.innerHTML = `
                <div class="comment-header">
                    <span class="comment-name"></span>
                    <span class="comment-time"></span>
                </div>
                <div class="comment-text"></div>
            `;
            item.querySelector('.comment-name').textContent = displayName;
            item.querySelector('.comment-time').textContent = dateOnly;
            item.querySelector('.comment-text').textContent = text;

            const empty = commentsList.querySelector('.comments-empty');
            if (empty) empty.remove();

            commentsList.appendChild(item);
            commentsList.scrollTop = commentsList.scrollHeight;

            commentInput.value = '';
            reel.comments_count = (reel.comments_count || 0) + 1;
            commentCount.textContent = formatCount(reel.comments_count);
            commentsTitle.textContent = `${reel.comments_count} Comments`;

            showToast('Comment posted!', 'success');
        })
        .catch(() => {
            showToast('Failed to post comment', 'error');
        })
        .finally(() => {
            commentPostBtn.disabled = !commentInput.value.trim();
        });
    }

    /* ===== IntersectionObserver ===== */
    function setupIntersectionObserver() {
        if (!scroller) return;
        if (reelObserver) reelObserver.disconnect();

        reelObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (!entry.isIntersecting) return;
                if (entry.intersectionRatio < 0.7) return;

                const idx = parseInt(entry.target.dataset.index, 10) || 0;
                if (idx === currentReelIndex) return;

                currentReelIndex = idx;
                const reel = reelsData[idx];
                if (!reel) return;

                updateVideoInfo(reel);
                playCurrentVideo();
                commentsLoadedForReelId = null;
            });
        }, {
            threshold: [0.7],
            rootMargin: '0px'
        });

        Array.from(scroller.children).forEach(el => reelObserver.observe(el));
    }

    function renderReels() {
        if (!reelsData.length) { showEmptyState(); return; }

        reelsRoot.innerHTML = '';
        scroller = document.createElement('div');
        scroller.className = 'reels-scroller';

        reelsData.forEach((reel, index) => {
            scroller.appendChild(createReelElement(reel, index));
        });

        reelsRoot.appendChild(scroller);

        setupTouchEvents();
        setupIntersectionObserver();

        showReel(0);

        setTimeout(() => {
            setAppHeightVar();
            playCurrentVideo();
        }, 400);

        // Global video monitor - ensure current video is always playing
        setInterval(() => {
            if (!scroller || currentReelIndex < 0) return;
            const currentReel = scroller.children[currentReelIndex];
            if (!currentReel) return;
            
            const video = currentReel.querySelector('video');
            if (video && video.paused && video.readyState >= 2) {
                playVideoElement(video);
            }
        }, 2000); // Check every 2 seconds

        hideLoader();
        sideActions.classList.remove('hidden');
        floatingAppButtons.classList.remove('hidden');

        setTimeout(() => {
            swipeIndicator.classList.add('show');
            setTimeout(() => swipeIndicator.classList.remove('show'), 2500);
        }, 1000);
    }

    /* ===== Events ===== */
    function setupEventListeners() {
        likeBtn.addEventListener('click', handleLike);
        commentBtn.addEventListener('click', showComments);
        shareBtn.addEventListener('click', handleShare);
        saveBtn.addEventListener('click', handleSave);

        soundBtn.addEventListener('click', function() {
            window.toggleSound();
            showVolumeSlider();
        });

        volumeSlider.addEventListener('input', onVolumeChange);
        volumeSlider.addEventListener('pointerenter', clearVolumeHide);
        volumeSlider.addEventListener('pointerleave', scheduleVolumeHide);
        volumeSlider.addEventListener('focus', clearVolumeHide);
        volumeSlider.addEventListener('blur', scheduleVolumeHide);

        commentsClose.addEventListener('click', hideComments);
        commentInput.addEventListener('input', () => { commentPostBtn.disabled = !commentInput.value.trim(); });
        commentPostBtn.addEventListener('click', postComment);
        commentInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter' && !commentPostBtn.disabled) postComment();
        });
        commentsOverlay.addEventListener('click', (e) => {
            if (e.target === commentsOverlay) hideComments();
        });

        window.addEventListener('resize', setAppHeightVar);
        window.addEventListener('orientationchange', setAppHeightVar);
    }

    async function init() {
        setupEventListeners();
        reelsData = await loadReelsData();
        if (reelsData.length) renderReels();
        else showEmptyState();
    }

    /* ===== DOWNLOAD APP NOTIFICATION ===== */
    (function setupDownloadAppNotification() {
        const notification = document.getElementById('downloadAppNotification');
        const closeBtn = document.getElementById('downloadAppNotificationClose');
        
        if (!notification || !closeBtn) return;

        // Check if notification was previously dismissed
        const dismissedTime = localStorage.getItem('toonga_app_notification_dismissed');
        const now = Date.now();
        const oneWeek = 7 * 24 * 60 * 60 * 1000; // 7 days in milliseconds

        // Show notification if not dismissed or if more than a week has passed
        if (!dismissedTime || (now - parseInt(dismissedTime)) > oneWeek) {
            // Show notification after 5 seconds
            setTimeout(() => {
                notification.classList.remove('hidden');
                
                // Auto-hide after 3 seconds
                setTimeout(() => {
                    notification.classList.add('hidden');
                }, 3000);
            }, 5000);
        }

        // Handle close button
        closeBtn.addEventListener('click', () => {
            notification.classList.add('hidden');
            localStorage.setItem('toonga_app_notification_dismissed', Date.now().toString());
        });

        // Also dismiss on link click
        const links = notification.querySelectorAll('.download-app-note-btn');
        links.forEach(link => {
            link.addEventListener('click', () => {
                localStorage.setItem('toonga_app_notification_dismissed', Date.now().toString());
            });
        });
    })();

    window.openComments = showComments;

    init();
});
