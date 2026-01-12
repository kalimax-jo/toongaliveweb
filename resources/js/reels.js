(function() {
        const apiUrl = document.querySelector('meta[name="reels-api"]').getAttribute('content');
        const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const root = document.getElementById('reels-root');
        const docEl = document.documentElement;
        let bottomNavItems = [];
        const defaultMobileNavType = 'home';
        let scroller = null;
        const isAuthenticated = root?.dataset.auth === 'true';

        function getLoginUrlWithReturn() {
            return `/login?redirect=${encodeURIComponent(window.location.href)}`;
        }

        function redirectToLoginWithReturn() {
            window.location.href = getLoginUrlWithReturn();
        }

        function notify(type, message) {
            const toast = window.Toast;
            if (toast && typeof toast[type] === 'function') {
                toast[type](message);
                return;
            }
            showToast(message);
        }
        const confirmAction = (() => {
            let overlay = null;
            let messageEl = null;
            let resolveConfirm = null;
            const close = (result) => {
                if (!overlay) return;
                overlay.setAttribute('aria-hidden', 'true');
                overlay.style.opacity = '0';
                setTimeout(() => {
                    if (overlay) overlay.style.display = 'none';
                }, 120);
                if (resolveConfirm) {
                    resolveConfirm(result);
                    resolveConfirm = null;
                }
            };
            const build = () => {
                overlay = document.createElement('div');
                overlay.setAttribute('role', 'dialog');
                overlay.setAttribute('aria-modal', 'true');
                overlay.setAttribute('aria-hidden', 'true');
                overlay.style.cssText = [
                    'position:fixed',
                    'inset:0',
                    'display:none',
                    'align-items:center',
                    'justify-content:center',
                    'background:rgba(0,0,0,0.6)',
                    'z-index:9999',
                    'transition:opacity 0.12s ease'
                ].join(';');

                const card = document.createElement('div');
                card.style.cssText = [
                    'background:#111',
                    'color:#f5f5f5',
                    'border:1px solid #2b2b2b',
                    'border-radius:12px',
                    'padding:20px',
                    'width:min(92vw, 360px)',
                    'box-shadow:0 20px 45px rgba(0,0,0,0.45)'
                ].join(';');

                const title = document.createElement('div');
                title.textContent = 'Confirm action';
                title.style.cssText = 'font-weight:700;font-size:16px;margin-bottom:8px;';

                messageEl = document.createElement('div');
                messageEl.style.cssText = 'font-size:14px;line-height:1.4;color:#d6d6d6;margin-bottom:16px;';

                const actions = document.createElement('div');
                actions.style.cssText = 'display:flex;gap:10px;justify-content:flex-end;';

                const cancelBtn = document.createElement('button');
                cancelBtn.type = 'button';
                cancelBtn.textContent = 'Cancel';
                cancelBtn.style.cssText = [
                    'background:#1f1f1f',
                    'border:1px solid #2b2b2b',
                    'color:#f5f5f5',
                    'border-radius:999px',
                    'padding:8px 14px',
                    'cursor:pointer'
                ].join(';');
                cancelBtn.addEventListener('click', () => close(false));

                const confirmBtn = document.createElement('button');
                confirmBtn.type = 'button';
                confirmBtn.textContent = 'Confirm';
                confirmBtn.style.cssText = [
                    'background:#fdc700',
                    'border:1px solid #fdc700',
                    'color:#111',
                    'border-radius:999px',
                    'padding:8px 14px',
                    'cursor:pointer',
                    'font-weight:600'
                ].join(';');
                confirmBtn.addEventListener('click', () => close(true));

                actions.appendChild(cancelBtn);
                actions.appendChild(confirmBtn);
                card.appendChild(title);
                card.appendChild(messageEl);
                card.appendChild(actions);
                overlay.appendChild(card);

                overlay.addEventListener('click', (event) => {
                    if (event.target === overlay) {
                        close(false);
                    }
                });

                document.addEventListener('keydown', (event) => {
                    if (event.key === 'Escape' && overlay && overlay.style.display === 'flex') {
                        close(false);
                    }
                });

                document.body.appendChild(overlay);
            };

            const confirmFn = (message) => {
                if (!overlay) build();
                messageEl.textContent = message || 'Are you sure?';
                overlay.style.display = 'flex';
                overlay.style.opacity = '1';
                overlay.setAttribute('aria-hidden', 'false');
                return new Promise((resolve) => {
                    resolveConfirm = resolve;
                });
            };

            return confirmFn;
        })();

        if (!window.ReelsConfirm) {
            window.ReelsConfirm = confirmAction;
        }
        const requestConfirm = (message) => window.ReelsConfirm(message);
        let currentUser = null;
        try {
            currentUser = root?.dataset.user ? JSON.parse(root.dataset.user) : null;
        } catch (e) {
            currentUser = null;
        }
        const mobileQuery = window.matchMedia('(max-width: 768px)');

        const getInitialReelIdFromUrl = () => {
            try {
                const url = new URL(window.location.href);
                const queryId = url.searchParams.get('reel') || url.searchParams.get('reel_id') || url.searchParams.get('id');
                let candidate = queryId;

                if (!candidate && url.hash) {
                    const raw = url.hash.replace(/^#/, '').trim();
                    if (raw.startsWith('reel-')) candidate = raw.slice(5);
                    else candidate = raw;
                }

                const parsed = candidate ? parseInt(String(candidate), 10) : NaN;
                return Number.isFinite(parsed) ? parsed : null;
            } catch (e) {
                return null;
            }
        };

        const updateScrollerHeight = () => {
            if (scroller) {
                const offsetVar = getComputedStyle(docEl).getPropertyValue('--reels-viewport-offset')?.trim() || '0px';
                const offsetValue = offsetVar && offsetVar.length ? offsetVar : '0px';
                const viewportHeight = `calc(var(--vh, 1vh) * 100 - ${offsetValue})`;
                scroller.style.height = viewportHeight;
                scroller.style.maxHeight = viewportHeight;
            }
        };

        const updateResponsiveState = () => {
            const mobile = window.innerWidth <= 768;
            document.body.classList.toggle('is-mobile', mobile);
            document.body.classList.toggle('is-desktop', !mobile);
        };

        const setViewportUnit = () => {
            docEl.style.setProperty('--vh', `${window.innerHeight * 0.01}px`);
            updateScrollerHeight();
            updateResponsiveState();
        };
        setViewportUnit();
        window.addEventListener('resize', setViewportUnit);
        window.addEventListener('orientationchange', setViewportUnit);
        
        // Bottom Navigation Handler (legacy) - safely no-op if elements not present
        function initBottomNav() {
            bottomNavItems = Array.from(document.querySelectorAll('.bottom-nav-item'));
            if (!bottomNavItems.length) return; // nothing to initialize
            bottomNavItems.forEach(item => {
                item.addEventListener('click', (e) => {
                    e.preventDefault();
                    handleNavigation(item.dataset.nav, item).catch(() => {});
                });
            });
            setActiveNavByType(defaultMobileNavType);
        }

        function setActiveNavByType(navType) {
            if (!bottomNavItems || !bottomNavItems.length) return;
            bottomNavItems.forEach(nav => nav.classList.toggle('active', nav.dataset.nav === navType));
        }

        
        async function handleNavigation(navType, sourceItem = null) {
            if (navType !== 'comments') {
                const openComments = getOpenCommentsSection();
                if (openComments) {
                    hideMobileComments();
                }
            }

            switch(navType) {
                case 'home':
                    setActiveNavByType('home');
                    // Go to main home page
                    window.location.href = '/';
                    break;
                case 'search':
                    setActiveNavByType('search');
                    // Create search interface or redirect to products page
                    showSearchModal();
                    break;
                case 'comments': {
                    const commentsSection = getActiveCommentsSection();
                    if (!commentsSection) return;
                    
                    const isOpen = commentsSection.classList.contains('mobile-active');
                    if (isOpen) {
                        hideMobileComments();
                        if (sourceItem) sourceItem.classList.remove('active');
                    } else {
                        showMobileComments();
                        setActiveNavByType('comments');
                    }
                    break;
                }
                case 'profile':
                    setActiveNavByType('profile');
                    // Check if user is logged in
                    if (isAuthenticated) {
                        window.location.href = '/account';
                    } else {
                        // Redirect to login if not authenticated
                        const confirmed = await requestConfirm('You need to login to access your profile. Go to login page?');
                        if (confirmed) {
                            notify('info', 'Please login to continue.');
                            redirectToLoginWithReturn();
                        }
                    }
                    break;
            }
        }
        
        // Search Modal functionality
        function showSearchModal() {
            // Create search modal if it doesn't exist
            if (document.querySelector('.search-modal')) return;
            
            const modal = h('div', { class: 'search-modal' });
            modal.innerHTML = `
                <div class="search-modal-content">
                    <div class="search-header">
                        <input type="text" class="search-input" placeholder="Search products, vendors, categories..." autofocus>
                        <button class="search-close" aria-label="Close search">&times;</button>
                    </div>
                    <div class="search-results" id="searchResults">
                        <div class="search-suggestions">
                            <div class="suggestion-category">
                                <h4>Popular Categories</h4>
                                <div class="suggestion-items">
                                    <div class="suggestion-item" data-type="category" data-value="electronics">
                                        <span class="fa-solid fa-bolt suggestion-icon" aria-hidden="true"></span>
                                        <span>Electronics</span>
                                    </div>
                                    <div class="suggestion-item" data-type="category" data-value="fashion">
                                        <span class="fa-solid fa-shirt suggestion-icon" aria-hidden="true"></span>
                                        <span>Fashion</span>
                                    </div>
                                    <div class="suggestion-item" data-type="category" data-value="food">
                                        <span class="fa-solid fa-utensils suggestion-icon" aria-hidden="true"></span>
                                        <span>Food & Drinks</span>
                                    </div>
                                    <div class="suggestion-item" data-type="category" data-value="home">
                                        <span class="fa-solid fa-house suggestion-icon" aria-hidden="true"></span>
                                        <span>Home & Garden</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;            
            document.body.appendChild(modal);
            
            const searchInput = modal.querySelector('.search-input');
            const searchResults = modal.querySelector('#searchResults');
            const closeBtn = modal.querySelector('.search-close');
            
            // Close modal handlers
            const closeModal = () => {
                modal.remove();
            };
            
            closeBtn.addEventListener('click', closeModal);
            modal.addEventListener('click', (e) => {
                if (e.target === modal) closeModal();
            });
            
            // Search functionality
            let searchTimeout;
            searchInput.addEventListener('input', (e) => {
                clearTimeout(searchTimeout);
                const query = e.target.value.trim();
                
                if (query.length === 0) {
                    // Show default suggestions
                    searchResults.innerHTML = `
                        <div class="search-suggestions">
                            <div class="suggestion-category">
                                <h4>Popular Categories</h4>
                                <div class="suggestion-items">
                                    <div class="suggestion-item" data-type="category" data-value="electronics">
                                        <span class="fa-solid fa-bolt suggestion-icon" aria-hidden="true"></span>
                                        <span>Electronics</span>
                                    </div>
                                    <div class="suggestion-item" data-type="category" data-value="fashion">
                                        <span class="fa-solid fa-shirt suggestion-icon" aria-hidden="true"></span>
                                        <span>Fashion</span>
                                    </div>
                                    <div class="suggestion-item" data-type="category" data-value="food">
                                        <span class="fa-solid fa-utensils suggestion-icon" aria-hidden="true"></span>
                                        <span>Food & Drinks</span>
                                    </div>
                                    <div class="suggestion-item" data-type="category" data-value="home">
                                        <span class="fa-solid fa-house suggestion-icon" aria-hidden="true"></span>
                                        <span>Home & Garden</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                    return;
                }
                
                // Debounce search
                searchTimeout = setTimeout(() => {
                    performSearch(query, searchResults);
                }, 300);
            });
            
            // Handle search suggestions clicks
            searchResults.addEventListener('click', (e) => {
                const item = e.target.closest('.suggestion-item');
                if (item) {
                    const type = item.dataset.type;
                    const value = item.dataset.value;
                    
                    if (type === 'category') {
                        window.location.href = `/categories/${value}`;
                    } else if (type === 'product') {
                        window.location.href = `/products/${value}`;
                    } else if (type === 'vendor') {
                        window.location.href = `/vendors/${value}`;
                    }
                    closeModal();
                }
            });
            
            // Handle enter key
            searchInput.addEventListener('keypress', (e) => {
                if (e.key === 'Enter') {
                    const query = e.target.value.trim();
                    if (query) {
                        window.location.href = `/search?q=${encodeURIComponent(query)}`;
                        closeModal();
                    }
                }
            });
        }
        
        // Perform search via API
        async function performSearch(query, resultsContainer) {
            resultsContainer.innerHTML = '<div class="search-loading"><span class="fa-solid fa-spinner fa-spin suggestion-icon" aria-hidden="true"></span>Searching...</div>';
            
            try {
                const response = await fetch(`/api/store/search/suggestions?q=${encodeURIComponent(query)}`);
                const data = await response.json();
                
                let html = '';
                
                if (data.products && data.products.length > 0) {
                    html += `
                        <div class="suggestion-category">
                            <h4>Products</h4>
                            <div class="suggestion-items">
                    `;
                    data.products.slice(0, 5).forEach(product => {
                        html += `<div class="suggestion-item" data-type="product" data-value="${product.id}"><span class="fa-solid fa-box suggestion-icon" aria-hidden="true"></span><span>${product.name}</span></div>`;
                    });
                    html += `</div></div>`;
                }
                
                if (data.vendors && data.vendors.length > 0) {
                    html += `
                        <div class="suggestion-category">
                            <h4>Vendors</h4>
                            <div class="suggestion-items">
                    `;
                    data.vendors.slice(0, 3).forEach(vendor => {
                        html += `<div class="suggestion-item" data-type="vendor" data-value="${vendor.slug || vendor.id}"><span class="fa-solid fa-store suggestion-icon" aria-hidden="true"></span><span>${vendor.business_name || vendor.name}</span></div>`;
                    });
                    html += `</div></div>`;
                }
                
                if (html === '') {
                    html = '<div class="no-results">No results found for "' + query + '"</div>';
                }
                
                resultsContainer.innerHTML = html;
                
            } catch (error) {
                console.error('Search failed:', error);
                resultsContainer.innerHTML = '<div class="search-error">Search failed. Please try again.</div>';
            }
        }
        
        // Initialize bottom nav on mobile only if present
        if (window.innerWidth <= 768 && document.querySelector('.bottom-nav-item')) {
            initBottomNav();
        }
        const loader = document.getElementById('loader');
        const emptyState = document.getElementById('empty');

        let reels = [];
        let currentIndex = 0;
        let currentVolume = 0.7;
        let isMuted = true;
        const viewed = new Set();
        const viewTimers = new Map();

        const VOLUME_ICON_MUTED = `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width: 20px; height: 20px;"><path d="M11 5L6 9H2v6h4l5 4V5zM23 9l-6 6M17 9l6 6"/></svg>`;
        const VOLUME_ICON_ON = `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width: 20px; height: 20px;"><polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"/><path d="M19.07 4.93a10 10 0 0 1 0 14.14M15.54 8.46a5 5 0 0 1 0 7.07"/></svg>`;

        const getVolumeIcon = (muted) => muted ? VOLUME_ICON_MUTED : VOLUME_ICON_ON;

        function getVendorName(vendor) {
            if (!vendor) return 'Vendor';
            return vendor.business_name || vendor.name || vendor?.user?.name || vendor.contact_name || vendor.email || 'Vendor';
        }

        function normalizeMediaPath(path) {
            if (!path) return null;
            if (path.startsWith('http://') || path.startsWith('https://')) return path;
            const clean = path.replace(/^\/+/, '');
            if (clean.startsWith('storage/')) return `/${clean}`;
            return `/storage/${clean}`;
        }

        function getVendorLogo(vendor) {
            if (!vendor) return null;
            const logo = vendor.logo_url || vendor.logo;
            return normalizeMediaPath(logo);
        }

        function buildVendorBadge(name, logo) {
            const safeName = name || 'Vendor';
            const initial = safeName.trim().charAt(0).toUpperCase() || 'V';
            if (logo) {
                return `<img src="${logo}" alt="${safeName} logo" class="vendor-avatar-img" loading="lazy">`;
            }
            return `<span class="vendor-avatar-fallback">${initial}</span>`;
        }

        function resolveVendorSource(reel) {
            if (!reel) return null;
            return reel.vendor_profile || reel.vendorProfile || reel.vendor || reel.product?.vendor || null;
        }

        const followButtonRegistry = new Map();
        const followRequestState = new Map();

        function registerFollowButton(reelId, button) {
            if (!reelId || !button) return;
            if (!followButtonRegistry.has(reelId)) {
                followButtonRegistry.set(reelId, new Set());
            }
            followButtonRegistry.get(reelId).add(button);
        }

        function updateFollowButtonVisual(button, isFollowing) {
            if (!button) return;
            button.classList.toggle('is-following', isFollowing);
            button.textContent = isFollowing ? 'Following' : 'Follow';
            button.setAttribute('aria-pressed', isFollowing ? 'true' : 'false');
        }

        function syncFollowButtons(reelId, isFollowing) {
            const buttons = followButtonRegistry.get(reelId);
            if (!buttons) return;
            buttons.forEach(btn => updateFollowButtonVisual(btn, isFollowing));
        }

        async function handleFollowToggle(event, reel) {
            if (event) {
                event.preventDefault();
                event.stopPropagation();
            }
            if (!reel || !reel.vendor_id) return;

            if (!isAuthenticated) {
                const confirmed = await requestConfirm('You need to login to follow stores. Go to login page?');
                if (confirmed) {
                    notify('info', 'Please login to follow stores.');
                    redirectToLoginWithReturn();
                }
                return;
            }

            const reelId = reel.id;
            if (followRequestState.get(reelId)) return;

            const shouldFollow = !reel.is_following_vendor;
            const method = shouldFollow ? 'POST' : 'DELETE';
            const targetButton = event?.currentTarget;

            followRequestState.set(reelId, true);
            syncFollowButtons(reelId, shouldFollow);
            if (targetButton) {
                targetButton.disabled = true;
                targetButton.classList.add('is-loading');
            }

            try {
                const res = await fetch(`/api/public/vendors/${reel.vendor_id}/follow`, {
                    method,
                    headers: {
                        'X-CSRF-TOKEN': csrf,
                        'Accept': 'application/json',
                    },
                    credentials: 'same-origin',
                });

                if (!res.ok) {
                    if (res.status === 401) {
                        notify('info', 'Please login to manage follows.');
                        redirectToLoginWithReturn();
                    } else {
                        notify('error', 'Unable to update follow status. Please try again.');
                    }
                    syncFollowButtons(reelId, !!reel.is_following_vendor);
                    return;
                }

                const data = await res.json();
                const finalState = !!data.is_following;
                reel.is_following_vendor = finalState;
                syncFollowButtons(reelId, finalState);
                notify('success', finalState ? 'Following store' : 'Unfollowed store');
            } catch (err) {
                console.error('Follow toggle failed', err);
                notify('error', 'Network error while updating follow status.');
                syncFollowButtons(reelId, !!reel.is_following_vendor);
            } finally {
                followRequestState.delete(reelId);
                if (targetButton) {
                    targetButton.disabled = false;
                    targetButton.classList.remove('is-loading');
                }
            }
        }

        function buildFollowButton(reel, variant = 'desktop') {
            if (!reel || !reel.id || !reel.vendor_id) return null;
            const button = h('button', {
                class: `follow-btn follow-btn--${variant}`,
                type: 'button',
                'aria-pressed': reel.is_following_vendor ? 'true' : 'false',
            });
            registerFollowButton(reel.id, button);
            updateFollowButtonVisual(button, !!reel.is_following_vendor);
            button.addEventListener('click', (event) => handleFollowToggle(event, reel));
            return button;
        }

        function getOfferTarget(reel) {
            const offer = reel?.offer;
            if (!offer) return null;

            const ticketId = offer.ticket?.id || offer.ticket_id;
            if (ticketId) {
                return `/tickets/${ticketId}`;
            }

            const productId = offer.product?.id || offer.product_id || reel?.product?.id;
            if (productId) {
                return `/product/${productId}`;
            }

            return null;
        }

        function getOfferCtaLabel(reel) {
            return (reel?.offer?.cta_label || 'View offer').trim();
        }

        function buildOfferCtaButton(reel, variant = 'default') {
            const target = getOfferTarget(reel);
            if (!target) return null;

            const button = h('button', {
                type: 'button',
                class: `offer-cta offer-cta--${variant}`,
                text: getOfferCtaLabel(reel),
            });

            button.addEventListener('click', (event) => {
                event.stopPropagation();
                window.location.href = target;
            });

            return button;
        }

        function updateDesktopVolumeButton(button) {
            if (!button) return;
            button.classList.toggle('muted', isMuted);
            button.innerHTML = `${getVolumeIcon(isMuted)}<span class="label">${isMuted ? 'Muted' : 'Sound'}</span>`;
        }

        function updateMobileVolumeButton(button) {
            if (!button) return;
            const iconEl = button.querySelector('.mobile-action-icon');
            const labelEl = button.querySelector('.mobile-action-label');
            if (iconEl) {
                iconEl.classList.toggle('muted', isMuted);
                iconEl.innerHTML = getVolumeIcon(isMuted);
            }
            if (labelEl) {
                labelEl.textContent = isMuted ? 'Muted' : 'Sound';
            }
        }

        function updateVolumeButtonsUI() {
            document.querySelectorAll('.action.volume-btn').forEach(updateDesktopVolumeButton);
            document.querySelectorAll('.mobile-action-btn.volume-btn').forEach(updateMobileVolumeButton);
        }

        function toggleMute(e) {
            if (e) e.stopPropagation();
            isMuted = !isMuted;
            updateVolume();
            updateVolumeButtonsUI();
        }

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

        function embedUrl(rawUrl, type, options = {}) {
            const { muted = true } = options;
            if (!rawUrl) return null;
            try {
                if (type === 'youtube') {
                    const patterns = [/youtu\.be\/([\w-]{6,})/i, /v=([\w-]{6,})/i, /\/embed\/([\w-]{6,})/i, /\/shorts\/([\w-]{6,})/i];
                    let id = null; for (const p of patterns) { const m = rawUrl.match(p); if (m) { id = m[1]; break; } }
                    if (!id) return null;
                    const u = new URL(`https://www.youtube.com/embed/${id}`);
                    u.searchParams.set('autoplay','1'); u.searchParams.set('mute', muted ? '1' : '0'); u.searchParams.set('controls','0');
                    u.searchParams.set('modestbranding','1'); u.searchParams.set('rel','0'); u.searchParams.set('loop','1');
                    u.searchParams.set('playsinline','1'); u.searchParams.set('enablejsapi','1'); u.searchParams.set('showinfo','0');
                    u.searchParams.set('fs','0'); u.searchParams.set('iv_load_policy','3'); u.searchParams.set('cc_load_policy','0');
                    u.searchParams.set('disablekb','1'); u.searchParams.set('playlist', id);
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
                if (type === 'gdrive') {
                    const idMatch = rawUrl.match(/\/d\/([^/]+)/) || rawUrl.match(/[?&]id=([^&]+)/);
                    const fileId = idMatch ? idMatch[1] : null;
                    let base = rawUrl;
                    if (fileId) {
                        base = `https://drive.google.com/file/d/${fileId}/preview`;
                    } else if (rawUrl.includes('/view')) {
                        base = rawUrl.replace('/view', '/preview');
                    } else if (!rawUrl.includes('/preview')) {
                        base = `${rawUrl}/preview`;
                    }
                    try {
                        const u = new URL(base);
                        u.searchParams.set('autoplay', '1');
                        u.searchParams.set('mute', muted ? '1' : '0');
                        u.searchParams.set('controls', '0');
                        u.searchParams.set('loop', '1');
                        return u.toString();
                    } catch (err) {
                        const sep = base.includes('?') ? '&' : '?';
                        return `${base}${sep}autoplay=1&mute=${muted ? '1' : '0'}&controls=0&loop=1`;
                    }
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

        const rerenderForBreakpoint = () => {
            if (reels && reels.length > 0) {
                renderReels();
            }
        };

        if (mobileQuery.addEventListener) {
            mobileQuery.addEventListener('change', rerenderForBreakpoint);
        } else {
            mobileQuery.addListener(rerenderForBreakpoint);
        }

        // Mobile comments functionality
        function isMobileView() {
            return mobileQuery.matches;
        }

        function getActiveCommentsSection() {
            return document.querySelector('.reel-item-wrapper.is-active .comments');
        }

        function getOpenCommentsSection() {
            return document.querySelector('.comments.mobile-active');
        }

        function syncMobileCommentsButton(section, isActive) {
            if (!section) return;
            const wrapper = section.closest('.reel-item-wrapper');
            if (!wrapper) return;
            const button = wrapper.querySelector('.mobile-action-btn.mobile-comments-btn');
            if (button) {
                button.classList.toggle('active', Boolean(isActive));
            }
        }

        function showMobileComments() {
            if (!isMobileView()) return;

            const commentsSection = getActiveCommentsSection();
            if (!commentsSection) return;
            if (commentsSection.classList.contains('mobile-active')) return;

            const openSection = getOpenCommentsSection();
            if (openSection && openSection !== commentsSection) {
                openSection.classList.remove('mobile-active');
                syncMobileCommentsButton(openSection, false);
            }
            
            // Add mobile active class to show as overlay
            commentsSection.classList.add('mobile-active');
            syncMobileCommentsButton(commentsSection, true);
            
            // Prevent body scroll
            document.body.classList.add('comments-locked');
        }

        function hideMobileComments() {
            const commentsSection = getOpenCommentsSection();
            if (commentsSection) {
                commentsSection.classList.remove('mobile-active');
                syncMobileCommentsButton(commentsSection, false);
                // Restore body scroll
                document.body.classList.remove('comments-locked');
            }
        }

        // Close mobile comments when clicking outside
        document.addEventListener('click', (e) => {
            if (!isMobileView()) return;
            
            const commentsSection = getOpenCommentsSection();
            if (commentsSection && !commentsSection.contains(e.target)) {
                // Only close if clicking outside the comments panel
                const panel = commentsSection.querySelector('.panel');
                if (panel && !panel.contains(e.target)) {
                    hideMobileComments();
                }
            }
        });

        function showToast(message) {
            const toast = h('div', {
                class: 'fixed top-20 left-1/2 transform -translate-x-1/2 px-6 py-3 rounded-full font-semibold text-center z-50 transition-opacity',
                style: 'background-color: var(--accent); color: #000;',
                text: message
            });
            document.body.appendChild(toast);
            
            setTimeout(() => {
                toast.style.opacity = '0';
                setTimeout(() => toast.remove(), 300);
            }, 2000);
        }

        function setEmbedMuteState(media, muted) {
            const mutedSrc = media.dataset.embedMutedSrc;
            const unmutedSrc = media.dataset.embedUnmutedSrc;
            const targetSrc = muted ? (mutedSrc || unmutedSrc) : (unmutedSrc || mutedSrc);
            if (targetSrc && media.src !== targetSrc) {
                media.src = targetSrc;
            } else if (!targetSrc && media.contentWindow) {
                try {
                    media.contentWindow.postMessage(JSON.stringify({
                        event: 'command',
                        func: muted ? 'mute' : 'unMute',
                        args: []
                    }), '*');
                } catch (err) {
                    // ignore cross-origin issues
                }
            }
        }

        function updateVolume() {
            const items = scroller ? scroller.children : [];
            for (let i = 0; i < items.length; i++) {
                const media = items[i].querySelector('video,iframe');
                if (!media) continue;
                const type = media.dataset?.type;
                const isActive = i === currentIndex;
                const shouldBeMuted = isMuted || !isActive;
                if (type === 'local') {
                    media.muted = shouldBeMuted;
                    media.volume = shouldBeMuted ? 0 : currentVolume;
                } else if (media.tagName === 'IFRAME') {
                    setEmbedMuteState(media, shouldBeMuted);
                }
            }
        }

        function navigateToReel(direction) {
            const newIndex = currentIndex + direction;
            if (newIndex >= 0 && newIndex < reels.length && scroller) {
                scroller.scrollTo({
                    top: newIndex * scroller.clientHeight,
                    behavior: 'smooth'
                });
            }
        }

        function buildReelItem(reel, index) {
            const stage = h('div', { class: 'stage', role: 'application', 'aria-label': 'Video page wireframe' });
            const isMobile = isMobileView();
            const hasProduct = !!(reel.product && (reel.product.id || reel.product.slug || reel.product.name));
            const vendorSource = resolveVendorSource(reel);
            const vendorName = getVendorName(vendorSource);
            const vendorLogo = getVendorLogo(vendorSource);
            const vendorBadge = buildVendorBadge(vendorName, vendorLogo);
            let mobileCommentsCountEl = null;

            const actions = h('nav', { class: 'actions', 'aria-label': 'Actions' });

            const likeAction = h('div', { class: 'action', 'aria-label': 'Like' });
            likeAction.innerHTML = `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width: 18px; height: 18px;"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>`;
            if (reel.likes_count > 0) {
                likeAction.appendChild(h('span', { class: 'count', text: formatCount(reel.likes_count) }));
            }
            // Set initial liked state
            if (reel.is_liked_by_user) {
                likeAction.classList.add('liked');
            }
            likeAction.appendChild(h('span', { class: 'label', text: 'Like' }));
            likeAction.addEventListener('click', async (e) => {
                e.stopPropagation();
                if (!isAuthenticated) {
                    const confirmed = await requestConfirm('You need to login to like reels. Go to login page?');
                    if (confirmed) {
                        notify('info', 'Please login to like reels.');
                        redirectToLoginWithReturn();
                    }
                    return;
                }
                const isLikedNow = likeAction.classList.toggle('liked');
                if (isLikedNow) {
                    likeAction.style.animation = 'heartBeat 0.6s ease-in-out';
                    setTimeout(() => { likeAction.style.animation = ''; }, 600);
                }
                let countEl = likeAction.querySelector('.count');
                const currentCount = parseInt(countEl?.textContent?.replace(/[KMB]/g, '') || '0') || reel.likes_count || 0;
                const newCount = isLikedNow ? (currentCount + 1) : Math.max(0, currentCount - 1);
                if (!countEl && newCount > 0) { countEl = h('span', { class: 'count' }); likeAction.appendChild(countEl); }
                if (countEl) { countEl.textContent = formatCount(newCount); }
                try {
                    const res = await fetch(`/api/public/reels/${reel.id}/like`, { method: 'POST', headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' }, credentials: 'same-origin' });
                    if (!res.ok) {
                        likeAction.classList.toggle('liked');
                        if (countEl) countEl.textContent = formatCount(currentCount);
                        if (res.status === 401) {
                            notify('info', 'Please login to like reels.');
                            redirectToLoginWithReturn();
                        } else {
                            notify('error', 'Unable to like reel. Please try again.');
                        }
                        return;
                    }
                    const data = await res.json();
                    if (data && typeof data.likes_count !== 'undefined') {
                        if (countEl) countEl.textContent = formatCount(data.likes_count);
                        reel.likes_count = data.likes_count;
                        reel.is_liked_by_user = data.is_liked;
                    }
                    notify('success', (data?.is_liked ?? isLikedNow) ? 'Reel liked' : 'Like removed');
                } catch (e) {
                    likeAction.classList.toggle('liked');
                    if (countEl) countEl.textContent = formatCount(currentCount);
                    console.warn('like failed', e);
                    notify('error', 'Network error while liking reel.');
                }
            });
            actions.appendChild(likeAction);

            const shareAction = h('div', { class: 'action', 'aria-label': 'Share' });
            shareAction.innerHTML = `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width: 18px; height: 18px;"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/></svg>`;
            shareAction.appendChild(h('span', { class: 'label', text: 'Share' }));
            shareAction.addEventListener('click', async (e) => {
                e.stopPropagation();
                try {
                    const shareData = { 
                        title: reel.title || reel.caption || `Reel by ${vendorName}`, 
                        text: reel.description || reel.caption || '', 
                        url: `${window.location.origin}/reels#reel-${reel.id}` 
                    };
                    if (navigator.share) {
                        await navigator.share(shareData);
                        notify('success', 'Thanks for sharing!');
                    } else {
                        await navigator.clipboard.writeText(shareData.url);
                        notify('success', 'Link copied to clipboard!');
                    }
                } catch(e) {
                    console.warn('share failed', e);
                    notify('error', 'Share failed.');
                }
            });
            actions.appendChild(shareAction);

            const saveAction = h('div', { class: 'action', 'aria-label': 'Save' });
            saveAction.innerHTML = `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width: 18px; height: 18px;"><path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"/></svg>`;
            saveAction.appendChild(h('span', { class: 'label', text: 'Save' }));
            // Set initial saved state
            if (reel.is_saved_by_user) {
                saveAction.classList.add('saved');
            }
            saveAction.addEventListener('click', (e) => { e.stopPropagation(); showOptionsMenu(reel); });
            actions.appendChild(saveAction);

            // Volume Control Action
            const volumeAction = h('div', { class: 'action volume-btn', 'aria-label': 'Volume' });
            updateDesktopVolumeButton(volumeAction);
            volumeAction.addEventListener('click', toggleMute);
            actions.appendChild(volumeAction);



            if (hasProduct) {
                const buyAction = h('div', { class: 'action', 'aria-label': 'Buy' });
                buyAction.innerHTML = `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width: 18px; height: 18px;"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>`;
                buyAction.appendChild(h('span', { class: 'label', text: 'Buy' }));
                buyAction.addEventListener('click', (e) => { e.stopPropagation(); window.location.href = `/products/${reel.product.id}?buy=true`; });
                actions.appendChild(buyAction);
            }

            const phoneSection = h('section', { class: 'phone', 'aria-label': 'Phone preview' });
            
            // Navigation buttons positioned beside the phone
            const prevNavBtn = h('div', { class: 'nav-side-btn nav-prev', 'aria-label': 'Previous Video' });
            prevNavBtn.innerHTML = `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width: 20px; height: 20px;"><path d="M15 18l-6-6 6-6"/></svg>`;
            prevNavBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                navigateToReel(-1);
            });
            
            const nextNavBtn = h('div', { class: 'nav-side-btn nav-next', 'aria-label': 'Next Video' });
            nextNavBtn.innerHTML = `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width: 20px; height: 20px;"><path d="M9 18l6-6-6-6"/></svg>`;
            nextNavBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                navigateToReel(1);
            });
            
            phoneSection.appendChild(prevNavBtn);
            phoneSection.appendChild(nextNavBtn);
            
            const phoneShell = h('div', { class: 'phone-shell' });
            
            if (isMobile) {
                const tabs = h('div', { class: 'tabs', 'aria-label': 'Feed tabs' }, [
                    h('div', { class: 'tab is-active', text: 'For You' }),
                    h('div', { class: 'tab', text: 'Followed' })
                ]);
                phoneShell.appendChild(tabs);
            }

            const videoCard = h('div', { class: 'video-card', 'aria-label': 'Video area' });
            const type = videoTypeOf(reel.video_url, reel.video_type);
            let mediaEl;
            if (type === 'local') {
                mediaEl = h('video', { 
                    style: 'position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; z-index: 1;', 
                    src: reel.video_url, 
                    playsinline: '', 
                    loop: ''
                });
                mediaEl.muted = isMuted;
                mediaEl.volume = isMuted ? 0 : currentVolume;
                mediaEl.addEventListener('click', () => { if (mediaEl.paused) mediaEl.play(); else mediaEl.pause(); });
            } else {
                const mutedSrc = embedUrl(reel.video_url, type, { muted: true });
                const unmutedSrc = embedUrl(reel.video_url, type, { muted: false });
                const initialSrc = isMuted ? (mutedSrc || reel.video_url) : (unmutedSrc || mutedSrc || reel.video_url);
                mediaEl = h('iframe', { style: 'position: absolute; inset: 0; width: 100%; height: 100%; border: none; z-index: 1;', src: initialSrc, frameborder: '0', allow: 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture', allowfullscreen: '' });
                if (mutedSrc) mediaEl.dataset.embedMutedSrc = mutedSrc;
                if (unmutedSrc) mediaEl.dataset.embedUnmutedSrc = unmutedSrc;
            }
            mediaEl.dataset.reelId = reel.id;
            mediaEl.dataset.type = type;
            videoCard.appendChild(mediaEl);
            
            // Mobile-only side action buttons - ONLY create on mobile view
            if (isMobileView()) {
                // Mobile bottom info overlay - transparent vendor and product info
                const mobileBottomInfo = h('div', { class: 'mobile-bottom-info' });
                
                // Vendor name (mobile)
                if (vendorSource && (vendorSource.business_name || vendorSource.name)) {
                    const mobileVendorInfo = h('div', { class: 'mobile-vendor-info' });
                    const vendorHeader = h('div', { class: 'mobile-vendor-header' });
                    const vendorNameEl = h('div', { class: 'mobile-vendor-name vendor-chip' });
                    vendorNameEl.innerHTML = `
                        ${vendorBadge}
                        <span>${vendorName}</span>
                    `;
                    vendorHeader.appendChild(vendorNameEl);

                    const mobileCtaBtn = buildOfferCtaButton(reel, 'mobile');
                    if (mobileCtaBtn) {
                        vendorHeader.appendChild(mobileCtaBtn);
                    }

                    const followBtn = buildFollowButton(reel, 'mobile');
                    if (followBtn) {
                        vendorHeader.appendChild(followBtn);
                    }

                    mobileVendorInfo.appendChild(vendorHeader);

                    if (reel.title || reel.caption) {
                        mobileVendorInfo.appendChild(h('div', { class: 'mobile-reel-title', text: reel.title || reel.caption }));
                    }

                    mobileBottomInfo.appendChild(mobileVendorInfo);
                }
                
                // Product info (mobile)
                if (reel.product && reel.product.name) {
                    const mobileProductInfo = h('div', { class: 'mobile-product-info' });
                    const price = reel.product.price ? `${reel.product.currency || 'RWF'} ${(typeof reel.product.price === 'number' ? reel.product.price : parseFloat(reel.product.price)).toLocaleString()}` : '';
                    mobileProductInfo.innerHTML = `
                        <div class="mobile-product-name">${reel.product.name}</div>
                        ${price ? `<div class="mobile-product-price">${price}</div>` : ''}
                    `;
                    mobileBottomInfo.appendChild(mobileProductInfo);
                }
                
                if (mobileBottomInfo.children.length > 0) {
                    videoCard.appendChild(mobileBottomInfo);
                }
                const mobileActions = h('div', { class: 'mobile-side-actions' });
                
                // Like button (mobile)
                const mobileLikeBtn = h('div', { class: 'mobile-action-btn' });
            mobileLikeBtn.innerHTML = `
                <div class="mobile-action-icon ${reel.is_liked_by_user ? 'liked' : ''}">
                    <svg viewBox="0 0 24 24" fill="${reel.is_liked_by_user ? '#ff3040' : 'none'}" stroke="${reel.is_liked_by_user ? '#ff3040' : '#fdc700'}" stroke-width="2">
                        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                    </svg>
                </div>
                <div class="mobile-action-count">${formatCount(reel.likes_count || 0)}</div>
            `;
            mobileLikeBtn.addEventListener('click', async (e) => {
                e.stopPropagation();
                // Same like logic as desktop version
                if (!isAuthenticated) { 
                    const confirmed = await requestConfirm('You need to login to like reels. Go to login page?');
                    if (confirmed) { 
                        notify('info', 'Please login to like reels.');
                        redirectToLoginWithReturn();
                    } 
                    return; 
                }
                const iconEl = mobileLikeBtn.querySelector('.mobile-action-icon');
                const countEl = mobileLikeBtn.querySelector('.mobile-action-count');
                const wasLiked = iconEl.classList.toggle('liked');
                const svg = iconEl.querySelector('svg');
                if (wasLiked) {
                    svg.setAttribute('fill', '#ff3040');
                    svg.setAttribute('stroke', '#ff3040');
                } else {
                    svg.setAttribute('fill', 'none');
                    svg.setAttribute('stroke', '#fff');
                }
                const currentCount = parseInt(countEl.textContent.replace(/[KMB]/g, '')) || reel.likes_count || 0;
                const newCount = wasLiked ? currentCount + 1 : Math.max(0, currentCount - 1);
                countEl.textContent = formatCount(newCount);
                
                try {
                    const res = await fetch(`/api/public/reels/${reel.id}/like`, { method: 'POST', headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' }, credentials: 'same-origin' });
                    if (!res.ok) { 
                        iconEl.classList.toggle('liked'); 
                        if (wasLiked) { svg.setAttribute('fill', 'none'); svg.setAttribute('stroke', '#fff'); } 
                        else { svg.setAttribute('fill', '#ff3040'); svg.setAttribute('stroke', '#ff3040'); }
                        countEl.textContent = formatCount(currentCount);
                        if (res.status === 401) {
                            notify('info', 'Please login to like reels.');
                            redirectToLoginWithReturn();
                        } else {
                            notify('error', 'Unable to like reel. Please try again.');
                        }
                        return; 
                    }
                    const data = await res.json();
                    if (data && typeof data.likes_count !== 'undefined') { 
                        countEl.textContent = formatCount(data.likes_count); 
                        reel.likes_count = data.likes_count; 
                        reel.is_liked_by_user = data.is_liked; 
                    }
                    notify('success', (data?.is_liked ?? wasLiked) ? 'Reel liked' : 'Like removed');
                } catch (e) { 
                    iconEl.classList.toggle('liked'); 
                    countEl.textContent = formatCount(currentCount);
                    console.warn('like failed', e); 
                    notify('error', 'Network error while liking reel.');
                }
            });
            mobileActions.appendChild(mobileLikeBtn);
            
            // Share button (mobile)
            const mobileShareBtn = h('div', { class: 'mobile-action-btn' });
            mobileShareBtn.innerHTML = `
                <div class="mobile-action-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="#fdc700" stroke-width="2">
                        <circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/>
                        <line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/>
                    </svg>
                </div>
                <div class="mobile-action-count">${formatCount(reel.shares_count || 0)}</div>
            `;
            mobileShareBtn.addEventListener('click', async (e) => {
                e.stopPropagation();
                try {
                    const shareData = { 
                        title: reel.title || reel.caption || `Reel by ${vendorName}`, 
                        text: reel.description || reel.caption || '', 
                        url: `${window.location.origin}/reels#reel-${reel.id}` 
                    };
                    if (navigator.share) {
                        await navigator.share(shareData);
                        notify('success', 'Thanks for sharing!');
                    } else {
                        await navigator.clipboard.writeText(shareData.url);
                        notify('success', 'Link copied to clipboard!');
                    }
                } catch(e) {
                    console.warn('share failed', e);
                    notify('error', 'Share failed.');
                }
            });
            mobileActions.appendChild(mobileShareBtn);

            // Comments button (mobile)
            const mobileCommentsBtn = h('div', { class: 'mobile-action-btn mobile-comments-btn' });
            mobileCommentsBtn.innerHTML = `
                <div class="mobile-action-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="#fdc700" stroke-width="2">
                        <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8.5 8.5Z"/>
                    </svg>
                </div>
                <div class="mobile-action-count">${formatCount(reel.comments_count || 0)}</div>
            `;
            mobileCommentsCountEl = mobileCommentsBtn.querySelector('.mobile-action-count');
            mobileCommentsBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                const openSection = getOpenCommentsSection();
                const isThisReelOpen = openSection && stage.contains(openSection);
                if (isThisReelOpen) {
                    hideMobileComments();
                } else {
                    if (openSection && !stage.contains(openSection)) {
                        hideMobileComments();
                    }
                    showMobileComments();
                }
            });
            mobileActions.appendChild(mobileCommentsBtn);

            // Volume button (mobile)
            const mobileVolumeBtn = h('div', { class: 'mobile-action-btn volume-btn' });
            mobileVolumeBtn.innerHTML = `
                <div class="mobile-action-icon"></div>
                <div class="mobile-action-label"></div>
            `;
            updateMobileVolumeButton(mobileVolumeBtn);
            mobileVolumeBtn.addEventListener('click', toggleMute);
            mobileActions.appendChild(mobileVolumeBtn);
            
            // Save button (mobile)
            const mobileSaveBtn = h('div', { class: 'mobile-action-btn' });
            mobileSaveBtn.innerHTML = `
                <div class="mobile-action-icon ${reel.is_saved_by_user ? 'saved' : ''}">
                    <svg viewBox="0 0 24 24" fill="${reel.is_saved_by_user ? '#fdc700' : 'none'}" stroke="#fdc700" stroke-width="2">
                        <path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"/>
                    </svg>
                </div>
                <div class="mobile-action-count">${formatCount(reel.saves_count || 0)}</div>
            `;
            mobileSaveBtn.addEventListener('click', async (e) => {
                e.stopPropagation();
                if (!isAuthenticated) { 
                    const confirmed = await requestConfirm('You need to login to save reels. Go to login page?');
                    if (confirmed) { 
                        notify('info', 'Please login to save reels.');
                        redirectToLoginWithReturn();
                    } 
                    return; 
                }
                const iconEl = mobileSaveBtn.querySelector('.mobile-action-icon');
                const countEl = mobileSaveBtn.querySelector('.mobile-action-count');
                const wasSaved = iconEl.classList.toggle('saved');
                const svg = iconEl.querySelector('svg');
                if (wasSaved) {
                    svg.setAttribute('fill', '#fdc700');
                } else {
                    svg.setAttribute('fill', 'none');
                }
                const currentCount = parseInt(countEl.textContent.replace(/[KMB]/g, '')) || reel.saves_count || 0;
                const newCount = wasSaved ? currentCount + 1 : Math.max(0, currentCount - 1);
                countEl.textContent = formatCount(newCount);
                
                try {
                    const res = await fetch(`/api/public/reels/${reel.id}/save`, { method: 'POST', headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' }, credentials: 'same-origin' });
                    if (!res.ok) { 
                        iconEl.classList.toggle('saved'); 
                        if (wasSaved) { svg.setAttribute('fill', 'none'); } 
                        else { svg.setAttribute('fill', '#fdc700'); }
                        countEl.textContent = formatCount(currentCount);
                        if (res.status === 401) {
                            notify('info', 'Please login to save reels.');
                            redirectToLoginWithReturn();
                        } else {
                            notify('error', 'Unable to save reel. Please try again.');
                        }
                        return; 
                    }
                    const data = await res.json();
                    if (data && typeof data.saves_count !== 'undefined') { 
                        countEl.textContent = formatCount(data.saves_count); 
                        reel.saves_count = data.saves_count; 
                        reel.is_saved_by_user = data.is_saved; 
                    }
                    notify('success', (data?.is_saved ?? wasSaved) ? 'Reel saved' : 'Reel unsaved');
                } catch (e) { 
                    iconEl.classList.toggle('saved'); 
                    countEl.textContent = formatCount(currentCount);
                    console.warn('save failed', e); 
                    notify('error', 'Network error while saving reel.');
                }
            });
            mobileActions.appendChild(mobileSaveBtn);
            
            // Buy button (mobile - only if product exists)
            if (hasProduct) {
                const mobileBuyBtn = h('div', { class: 'mobile-action-btn' });
                mobileBuyBtn.innerHTML = `
                    <div class="mobile-action-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="#fdc700" stroke-width="2">
                            <rect x="1" y="4" width="22" height="16" rx="2" ry="2"/>
                            <line x1="1" y1="10" x2="23" y2="10"/>
                        </svg>
                    </div>
                    <div class="mobile-action-label">Buy</div>
                `;
                mobileBuyBtn.addEventListener('click', (e) => { 
                    e.stopPropagation(); 
                    window.location.href = `/products/${reel.product.id}?buy=true`; 
                });
                mobileActions.appendChild(mobileBuyBtn);
            }
                
                videoCard.appendChild(mobileActions);
            }
            
            // Bottom overlay with vendor and product info - ONLY for desktop/tablet view
            if (!isMobileView()) {
                const bottomOverlay = h('div', { class: 'bottom-overlay' });
                
                // Vendor info
                if (vendorSource && (vendorSource.business_name || vendorSource.name)) {
                    const vendorInfo = h('div', { class: 'vendor-overlay' });
                    vendorInfo.appendChild(h('div', { class: 'vendor-title', text: reel.title || vendorName }));
                    const vendorHandle = h('div', { class: 'vendor-handle vendor-chip' });
                    vendorHandle.innerHTML = `
                        ${vendorBadge}
                        <span>${vendorName}</span>
                    `;
                    vendorInfo.appendChild(vendorHandle);

                    bottomOverlay.appendChild(vendorInfo);
                }
                
                // Product info overlay (like your screenshot)
                if (reel.product && reel.product.name) {
                    const productOverlay = h('div', { class: 'product-overlay' });
                    const price = reel.product.price ? `${reel.product.currency || 'RWF'} ${(typeof reel.product.price === 'number' ? reel.product.price : parseFloat(reel.product.price)).toLocaleString()}` : '';
                    productOverlay.innerHTML = `
                        <div class="product-badge">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                            </svg>
                            <div class="product-details">
                                <div class="product-name">${reel.product.name}</div>
                                ${price ? `<div class="product-price">• ${price}</div>` : ''}
                            </div>
                        </div>
                    `;
                    productOverlay.addEventListener('click', (e) => { e.stopPropagation(); window.location.href = `/products/${reel.product.id}`; });
                    bottomOverlay.appendChild(productOverlay);
                }
                
                videoCard.appendChild(bottomOverlay);
            }
            
            // Meta section removed - now using mobile-style overlay
            
            phoneShell.appendChild(videoCard);
            phoneSection.appendChild(phoneShell);

            const commentsSection = h('aside', { class: 'comments', 'aria-label': 'Comments' });
            
            // Create separate vendor and product info section OUTSIDE comments
            const reelDetailsSection = h('div', { class: 'reel-details-section' });
            
            // Vendor Information Panel
            if (vendorSource && (vendorSource.business_name || vendorSource.name)) {
                const vendorName = getVendorName(vendorSource);
                const vendorPanel = h('div', { class: 'info-panel vendor-panel' });
                vendorPanel.innerHTML = `
                    <div class="panel-header">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 12px; height: 12px;">
                            <circle cx="12" cy="7" r="4"/><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                        </svg>
                        Vendor
                    </div>
                    <div class="panel-content">
                        <div class="vendor-name-display vendor-chip">
                            ${vendorBadge}
                            <span>${vendorName}</span>
                        </div>
                    </div>
                `;
                const panelContent = vendorPanel.querySelector('.panel-content');
                const panelActions = h('div', { class: 'vendor-panel-actions' });
                const panelCta = buildOfferCtaButton(reel, 'panel');
                if (panelCta) {
                    panelActions.appendChild(panelCta);
                }
                const followBtn = buildFollowButton(reel, 'panel');
                if (followBtn) {
                    panelActions.appendChild(followBtn);
                }
                if (panelContent && panelActions.children.length > 0) {
                    panelContent.appendChild(panelActions);
                }
                reelDetailsSection.appendChild(vendorPanel);
                console.log('Vendor details logged:', { name: vendorName, business_name: vendorSource.business_name });
            }
            
            // Product Information Panel
            if (reel.product && reel.product.name) {
                const productPanel = h('div', { class: 'info-panel product-panel' });
                const price = reel.product.price ? (typeof reel.product.price === 'number' ? reel.product.price : parseFloat(reel.product.price)) : null;
                const currency = reel.product.currency || 'RWF';
                
                productPanel.innerHTML = `
                    <div class="panel-header">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 12px; height: 12px;">
                            <path d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                        Product
                    </div>
                    <div class="panel-content">
                        <div class="product-name-display">${reel.product.name}</div>
                        ${price ? `<div class="product-price-display">${currency} ${price.toLocaleString()}</div>` : ''}
                    </div>
                `;
                reelDetailsSection.appendChild(productPanel);
                console.log('Product details logged:', { 
                    name: reel.product.name, 
                    price: reel.product.price, 
                    currency: reel.product.currency 
                });
            }
            
            // Add reel details section to comments area (but as separate panels)
            if (reelDetailsSection.children.length > 0) {
                commentsSection.appendChild(reelDetailsSection);
            }
            
            // Comments Panel (separate from vendor/product info)
            const panel = h('div', { class: 'panel', role: 'region', 'aria-labelledby': 'cHead' });
            const panelHead = h('div', { class: 'head', id: 'cHead' });
            const commentCountSpan = h('span', { class: 'title', text: `${formatCount(reel.comments_count || 0)} Comments` });
            panelHead.appendChild(commentCountSpan);
            
            // Add close button for mobile in header
            if (isMobileView()) {
                const mobileCloseBtn = h('button', { class: 'comments-close', type: 'button', 'aria-label': 'Close comments' });
                mobileCloseBtn.innerHTML = `
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                    </svg>
                `;
                const closeHandler = (event) => {
                    event.preventDefault();
                    event.stopPropagation();
                    hideMobileComments();
                };
                mobileCloseBtn.addEventListener('click', closeHandler);
                mobileCloseBtn.addEventListener('keydown', (event) => {
                    if (event.key === 'Enter' || event.key === ' ') {
                        event.preventDefault();
                        closeHandler(event);
                    }
                });
                panelHead.appendChild(mobileCloseBtn);
            } else {
                panelHead.appendChild(h('span', { 'aria-hidden': 'true', text: '⋯' }));
            }
            
            panel.appendChild(panelHead);
            
            const commentsList = h('div', { class: 'list', role: 'list' });
            const inputDiv = h('div', { class: 'input' });
            const commentInput = h('input', { type: 'text', placeholder: 'Add a comment…', 'aria-label': 'Add a comment' });
            const postBtn = h('button', { type: 'button', 'aria-label': 'Post comment', text: 'Post' });
            inputDiv.appendChild(commentInput);
            inputDiv.appendChild(postBtn);
            panel.appendChild(commentsList);
            panel.appendChild(inputDiv);
            commentsSection.appendChild(panel);

            if (!isMobile) {
                stage.appendChild(actions);
            }
            stage.appendChild(phoneSection);
            stage.appendChild(commentsSection);

            (async () => {
                commentsList.innerHTML = '<div style="color: #aaa; text-align: center; padding: 20px; font-size: 14px;">Loading comments...</div>';
                try {
                    const res = await fetch(`/api/public/reels/${reel.id}/comments`, { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' });
                    if (!res.ok) { throw new Error('Failed to load'); }
                    const comments = await res.json();
                    commentsList.innerHTML = '';
                    if (!comments || comments.length === 0) {
                        commentsList.innerHTML = '<div class="comments-empty" style="color: #aaa; text-align: center; padding: 20px; font-size: 14px;">No comments yet. Be the first!</div>';
                        return;
                    }
                    comments.forEach(comment => {
                        const commentEl = h('div', { class: 'comment', role: 'listitem' }, [
                            h('div', { class: 'name', text: comment.user?.name || 'Guest' }),
                            h('div', { class: 'text', text: comment.comment }),
                            h('div', { class: 'time', text: new Date(comment.created_at).toLocaleString() })
                        ]);
                        commentsList.appendChild(commentEl);
                    });
                } catch (e) { commentsList.innerHTML = '<div style="color: #fdc700; text-align: center; padding: 20px;">Error loading comments</div>'; }
            })();

            const postComment = async () => {
                const text = commentInput.value.trim();
                if (!text) return;
                if (!isAuthenticated) {
                    notify('info', 'Please login to comment.');
                    redirectToLoginWithReturn();
                    return;
                }
                try {
                    const res = await fetch(`/api/public/reels/${reel.id}/comments`, { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' }, credentials: 'same-origin', body: JSON.stringify({ comment: text }) });
                    if (!res.ok) {
                        if (res.status === 401) {
                            notify('info', 'Please login to comment.');
                            redirectToLoginWithReturn();
                        } else {
                            notify('error', 'Failed to post comment.');
                        }
                        return;
                    }
                    const newComment = await res.json();
                    const commentData = newComment.data || newComment;
                    if (!commentData.comment) { console.error('Invalid comment data received', newComment); showToast('Failed to post comment'); return; }
                    commentInput.value = '';
                    if (commentsList.querySelector('.comments-empty')) { commentsList.innerHTML = ''; }
                    const commentEl = h('div', { class: 'comment', role: 'listitem' }, [
                        h('div', { class: 'name', text: commentData.user?.name || currentUser?.name || 'You' }),
                        h('div', { class: 'text', text: commentData.comment }),
                        h('div', { class: 'time', text: 'Just now' })
                    ]);
                    commentsList.insertBefore(commentEl, commentsList.firstChild);
                    reel.comments_count = (reel.comments_count || 0) + 1;
                    commentCountSpan.textContent = `${formatCount(reel.comments_count)} Comments`;
                    if (mobileCommentsCountEl) {
                        mobileCommentsCountEl.textContent = formatCount(reel.comments_count);
                    }
                    notify('success', 'Comment posted');
                } catch (e) {
                    console.error('Post comment failed', e);
                    notify('error', 'Network error while posting comment.');
                }
            };
            postBtn.addEventListener('click', postComment);
            commentInput.addEventListener('keypress', (e) => { if (e.key === 'Enter') postComment(); });
            
            stage.id = `reel-item-${reel.id}`;
            return stage;
        }

        function setActive(idx) {
            currentIndex = Math.max(0, Math.min(idx, reels.length - 1));
            const items = scroller ? scroller.children : [];
            for (let i = 0; i < items.length; i++) {
                const isCurrent = i === currentIndex;
                items[i].classList.toggle('is-active', isCurrent);
                const media = items[i].querySelector('video,iframe');
                const type = media?.dataset?.type;
                if (media && type === 'local') {
                    if (isCurrent) {
                        media.volume = isMuted ? 0 : currentVolume;
                        media.muted = isMuted;
                        media.play().catch(() => {});
                    } else {
                        media.pause();
                    }
                }
            }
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
            updateVolume();
        }

        function onScroll() {
            if (!scroller || reels.length === 0) return;
            const newIndex = Math.round(scroller.scrollTop / scroller.clientHeight);
            if (newIndex !== currentIndex && newIndex < reels.length) setActive(newIndex);
        }

        async function showOptionsMenu(reel) {
            if (!isAuthenticated) {
                const confirmed = await requestConfirm('You need to login to save reels. Go to login page?');
                if (confirmed) {
                    notify('info', 'Please login to save reels.');
                    redirectToLoginWithReturn();
                }
                return;
            }
            (async () => {
                try {
                    const res = await fetch(`/api/public/reels/${reel.id}/save`, { method: 'POST', headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' }, credentials: 'same-origin' });
                    if (!res.ok) {
                        if (res.status === 401) {
                            notify('info', 'Please login to save reels.');
                            redirectToLoginWithReturn();
                        } else {
                            throw new Error('Failed to save');
                        }
                        return;
                    }
                    const data = await res.json();
                    if (data.saved !== undefined) {
                        reel.is_saved_by_user = data.saved;
                        reel.saves_count = data.saves_count;
                        
                        // Update save button visual state
                        const saveBtn = document.querySelector(`#reel-item-${reel.id} .action[aria-label="Save"]`);
                        if (saveBtn) {
                            if (data.saved) {
                                saveBtn.classList.add('saved');
                            } else {
                                saveBtn.classList.remove('saved');
                            }
                        }
                        
                        notify('success', data.saved ? 'Reel saved' : 'Reel unsaved');
                    }
                } catch (e) {
                    console.error('Save failed:', e);
                    notify('error', 'Failed to save reel. Please try again.');
                }
            })();
        }

        // Keyboard navigation
        document.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowUp' || e.key === 'k') {
                e.preventDefault();
                navigateToReel(-1);
            } else if (e.key === 'ArrowDown' || e.key === 'j') {
                e.preventDefault();
                navigateToReel(1);
            } else if (e.key === 'm') {
                e.preventDefault();
                toggleMute();
            }
        });

        function renderReels() {
            if (!reels || reels.length === 0) return;

            followButtonRegistry.clear();
            followRequestState.clear();
            root.innerHTML = '';
            scroller = document.createElement('div');
            scroller.className = 'reels-scroller snap-y snap-mandatory scrollbar-hide';
            scroller.addEventListener('scroll', onScroll, { passive: true });

            const requestedReelId = getInitialReelIdFromUrl();
            let initialIndex = 0;
            if (requestedReelId !== null) {
                const foundIndex = reels.findIndex(r => Number(r?.id) === requestedReelId);
                if (foundIndex >= 0) initialIndex = foundIndex;
            }

            reels.forEach((reel, i) => {
                const stage = buildReelItem(reel, i);
                const itemWrapper = h('div', { class: 'snap-start reel-item-wrapper' }, [stage]);
                scroller.appendChild(itemWrapper);
            });

            root.appendChild(scroller);
            updateScrollerHeight();

            // Scroll first, then activate to ensure the correct reel is playing.
            requestAnimationFrame(() => {
                if (!scroller) return;
                const pageHeight = scroller.clientHeight || window.innerHeight || 0;
                scroller.scrollTop = initialIndex * pageHeight;
                setActive(initialIndex);
            });
        }

        async function load() {
            try {
                console.log('Fetching reels from:', apiUrl);
                const res = await fetch(apiUrl, { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' });
                console.log('Response status:', res.status);
                
                if (!res.ok) throw new Error(`HTTP error! status: ${res.status}`);
                
                const payload = await res.json();
                console.log('Payload received:', payload);
                
                reels = Array.isArray(payload) ? payload : (payload.data || []);
                console.log('Loaded reels count:', reels.length);
                
                // Debug: Log first reel structure if available
                if (reels.length > 0) {
                    console.log('First reel data:', {
                        id: reels[0].id,
                        title: reels[0].title,
                        video_url: reels[0].video_url,
                        vendor: reels[0].vendor,
                        product: reels[0].product,
                        likes_count: reels[0].likes_count,
                        is_liked_by_user: reels[0].is_liked_by_user,
                        is_saved_by_user: reels[0].is_saved_by_user
                    });
                    
                    // Log vendor details if available
                    if (reels[0].vendor) {
                        console.log('Vendor details:', {
                            business_name: reels[0].vendor.business_name,
                            name: reels[0].vendor.name
                        });
                    }
                    
                    // Log product details if available
                    if (reels[0].product) {
                        console.log('Product details:', {
                            name: reels[0].product.name,
                            price: reels[0].product.price,
                            currency: reels[0].product.currency
                        });
                    }
                }
            } catch (e) {
                console.error('Failed to load reels', e);
                reels = [];
            }

            loader.classList.add('hidden');
            if (!reels || reels.length === 0) {
                emptyState.classList.remove('hidden');
                return;
            }

            renderReels();
        }

        load();
    })();
