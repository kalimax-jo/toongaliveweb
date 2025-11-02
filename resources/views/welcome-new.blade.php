<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Toonga — Marketplace</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    :root{
      /* base */
      --bg: #000000;                     /* pure black baseline */
      --bg-deep: #030305;
      --glass: rgba(255,255,255,0.03);

      /* accents */
      --accent: #f3b93a;
      --accent-strong: #fbbf24;
      --muted: #8b93a0;
      --muted-2: #aeb6bd;
      --focus-color: rgba(243,185,58,0.14);

      /* shadows */
      --shadow-soft: 0 8px 26px rgba(0,0,0,0.6);
      --shadow-strong: 0 18px 50px rgba(0,0,0,0.7);

      --header-h: 48px;
      --radius: 12px;
      --ease: cubic-bezier(.2,.9,.25,1);

      --container-w: 1100px;
      --trans: 200ms var(--ease);
    }

    *{box-sizing:border-box;margin:0;padding:0;font-family:Inter, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;}
    /* solid dark background only */
    html,body{height:100%;margin:0;background:var(--bg);color:#e8eef1;-webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale;-webkit-text-size-adjust:100%;}
    body{padding-top:var(--header-h);transition:background .25s var(--ease);overflow-x:hidden}

    a{color:inherit;text-decoration:none}
    a:hover{text-decoration:none}
    .container{max-width:var(--container-w);margin:0 auto;padding:0 20px}

    /* breakpoints */
    .md-hidden{display:block}
    .md-flex{display:none}
    @media(min-width:768px){ .md-hidden{display:none} .md-flex{display:flex} }
    .lg-flex{display:none}
    @media(min-width:1024px){ .lg-flex{display:flex} }
    @media(min-width:640px){ :root{ --header-h:56px } }

    /* Header (copied/adapted from sample) */
    header.site-header{
      position:fixed;top:0;left:0;right:0;z-index:70;width:100%;
      transition:background .35s var(--ease), box-shadow .35s var(--ease), border-color .35s var(--ease), transform .2s var(--ease);
      background: linear-gradient(180deg, rgba(6,6,6,0.6), rgba(6,6,6,0.45));
      border-bottom:1px solid rgba(255,255,255,0.02);
      backdrop-filter: blur(8px) saturate(110%);
      -webkit-backdrop-filter: blur(8px) saturate(110%);
    }
    header.site-header.scrolled{
      background: linear-gradient(180deg, rgba(6,6,6,0.85), rgba(3,3,3,0.88));
      box-shadow: var(--shadow-strong);
    }
    .header-inner{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:8px 0;height:48px}
    @media(min-width:640px){ .header-inner{height:56px} }

    .logo-wrap{
      display:flex;align-items:center;gap:10px;padding:6px;border-radius:10px;
      transition:transform .25s var(--ease);
    }
    .logo-wrap:hover{ transform:translateY(-2px) }
    .logo-badge{
      position:relative;padding:6px;border-radius:10px;
      background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));
      border: 1px solid rgba(255,255,255,0.04);
      box-shadow: 0 4px 14px rgba(0,0,0,0.6);
      display:flex;align-items:center;justify-content:center;
      width:36px;height:36px;
    }
    .logo-badge img{display:block;width:24px;height:24px;border-radius:6px;object-fit:cover;filter:brightness(.97);}
    .logo-dot{position:absolute;top:-3px;right:-3px;width:8px;height:8px;background:#10b981;border-radius:999px;box-shadow:0 3px 8px rgba(16,185,129,0.18);animation:dotPulse 2000ms infinite;}
    @keyframes dotPulse{0%{transform:scale(1)}50%{transform:scale(1.18)}100%{transform:scale(1)}}

    .logo-text{display:none}
    @media(min-width:480px){ .logo-text{display:block} }
    .logo-title{font-size:14px;font-weight:700;line-height:1;color:#eef4f6}
    .logo-sub{font-size:11px;opacity:.8;line-height:1.1;color:var(--muted)}

    .spacer{flex:1;min-width:8px}

    .header-actions{display:flex;align-items:center;gap:8px}

    /* uniform header buttons */
    .hbtn{
      display:inline-flex;align-items:center;justify-content:center;gap:8px;
      min-height:36px;height:36px;padding:0 12px;border-radius:10px;
      border:1px solid rgba(255,255,255,0.04);
      background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));
      color:#e6eef0;cursor:pointer;
      transition:transform .18s var(--ease), box-shadow .18s var(--ease), background .18s var(--ease);
      box-shadow: 0 6px 16px rgba(0,0,0,0.45);
      -webkit-tap-highlight-color: transparent;
      font-weight:500;font-size:13px;
    }
    .hbtn:hover{ transform: translateY(-3px); box-shadow: 0 14px 36px rgba(0,0,0,0.55); background: rgba(255,255,255,0.04); }
    .hbtn:active{ transform: translateY(-1px); }
    .hbtn .icon{width:18px;height:18px;display:inline-block;flex:0 0 auto;opacity:.95}
    .divider{width:1px;height:14px;background:rgba(255,255,255,0.06);margin:0 6px}

    /* dropdown */
    .dropdown{position:relative}
    .dropdown-panel{
      position:absolute;top:calc(100% + 8px);right:0;width:240px;border-radius:14px;overflow:hidden;
      border:1px solid rgba(255,255,255,0.04);
      backdrop-filter: blur(12px) saturate(110%);
      -webkit-backdrop-filter: blur(12px) saturate(110%);
      background: linear-gradient(180deg, rgba(8,8,8,0.95), rgba(10,10,10,0.97));
      box-shadow: 0 28px 70px rgba(0,0,0,0.6);
      display:none;
      transform-origin: top right;
      transition: opacity .18s var(--ease), transform .18s var(--ease);
      opacity:0; transform: translateY(-6px) scale(.995);
    }
    .dropdown.open .dropdown-panel{ display:block; opacity:1; transform: translateY(0) scale(1); }
    .dropdown-item{width:100%;display:block;text-align:left;padding:12px 14px;color:#e9eef0;background:transparent;border:none;cursor:pointer;font-size:14px}
    .dropdown-item:hover{ background: rgba(255,255,255,0.02); transform: translateX(4px); }
    .dropdown-head{padding:12px 14px;border-bottom:1px solid rgba(255,255,255,0.03); color:#eef4f6}
    .dropdown-muted{color:var(--muted);font-size:13px;margin-top:4px}

    /* hero: no decorative color on background — hide orbs/overlay so bg stays dark */
    .hero{
      position:relative;
      min-height:calc(100vh - var(--header-h));
      display:flex;align-items:center;justify-content:center;
      text-align:center;padding:0 0 18px 0;overflow:hidden;
    }
    .hero__bg{position:absolute;inset:0;pointer-events:none;}
    /* hide orbs and overlay to ensure background remains purely dark */
    .orb, .hero__overlay{display:none !important;}

    .hero-content{
      position:relative;z-index:2;
      max-width:920px;margin:0 auto;
      padding:12px 16px 6px;
    }
    .eyebrow{
      letter-spacing:0.2em;color:var(--muted);
      font-weight:600;font-size:11px;margin-bottom:6px;
    }
    h1{
      margin:0 0 6px 0;font-weight:300;
      font-size:clamp(28px,5.8vw,56px);line-height:1.02;color:#f7fafb;text-shadow: 0 2px 20px rgba(0,0,0,0.6)
    }
    .highlight{
      color:var(--accent);font-weight:600;
    }
    .lead{
      margin:0;color:var(--muted-2);
      font-size:clamp(14px,2.2vw,17px);line-height:1.6;
    }

    /* Categories avatars kept from your original but colors adjusted slightly */
    .avatar-track{
      display:flex;gap:14px;justify-content:center;
      flex-wrap:wrap;overflow:hidden;
      padding:6px 2px;margin-top:50px;
    }

    .avatar-item{
      display:flex;flex-direction:column;
      align-items:center;gap:8px;
      width:112px;text-align:center;
      transition:transform var(--trans);
    }
    .avatar-item:hover{transform:translateY(-4px)}
    .ring{
      position:relative;width:112px;height:112px;
      border-radius:50%;display:flex;
      align-items:center;justify-content:center;
    }
    .ring::before{
      content:"";position:absolute;inset:0;
      border-radius:50%;
      background:linear-gradient(135deg,var(--accent),#bf7f16);
      opacity:0.95;filter:blur(6px);
    }
    .inner{
      position:relative;width:96px;height:96px;
      border-radius:50%;
      background:linear-gradient(135deg,#fde68a,#fbbf24);
      display:flex;align-items:center;justify-content:center;
      box-shadow:0 12px 30px rgba(0,0,0,0.35);
      overflow:hidden;
    }
    .inner img{
      max-width:76%;max-height:76%;
      object-fit:contain;
      filter:drop-shadow(0 6px 12px rgba(0,0,0,0.45));
    }
    .avatar-item span{
      font-size:14px;color:#e9eef8;
    }

    /* Responsive adjustments */
    @media (max-width:768px){
      :root{--header-h:56px}
      .header-inner{padding:0 14px}
      .logo-sub{display:none}
      .hbtn{padding:8px;border-radius:9px}
      .hbtn span:not(.badge){display:none}
      .avatar-item{width:96px}
      .ring{width:96px;height:96px}
      .inner{width:80px;height:80px}
      .avatar-item span{font-size:13px}
      .hero-content{padding:12px}
    }

    @media (max-width:480px){
      .header-actions{gap:6px}
      .avatar-track{gap:12px}
      .avatar-item{width:90px}
      .ring{width:90px;height:90px}
      .inner{width:74px;height:74px}
    }

    /* Utilities */
    .muted{color:var(--muted)}
    .muted-2{color:var(--muted-2)}

    /* reduced motion */
    @media (prefers-reduced-motion: reduce){
      *{transition:none!important;animation:none!important}
    }
  </style>
</head>
<body>
  <header id="site-header" class="site-header" role="banner" style="background:rgba(6,6,6,0.6)">
    <div class="container header-inner">
      <a class="logo-wrap" href="/categories/beverage" title="Toonga — Save While Spending">
        <div class="logo-badge">
          <img src="/image/logo.png" alt="Toonga logo" width="24" height="24" style="display:block;width:24px;height:24px;border-radius:6px;object-fit:cover">
          <span class="logo-dot" aria-hidden="true"></span>
        </div>
        <div class="logo-text">
          <div class="logo-title">Toonga</div>
          <div class="logo-sub">Save While Spending</div>
        </div>
      </a>

      <div class="spacer"></div>

      <nav class="header-actions">
        <div id="cat-dropdown" class="dropdown" data-dropdown>
          <button id="cat-toggle" class="hbtn" aria-haspopup="menu" aria-expanded="false">
            <span id="cat-label" style="max-width:120px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">Beverage</span>
            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <path d="M6 9l6 6 6-6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </button>
          <div class="dropdown-panel">
            <div class="dropdown-head">
              <div class="dropdown-head-title">Categories</div>
              <div class="dropdown-muted">Choose a category</div>
            </div>
            <div id="cat-items" class="dropdown-list"></div>
          </div>
        </div>

        <button class="hbtn" title="Search" aria-label="Search">
          <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <circle cx="11" cy="11" r="7" stroke-width="2"/>
            <path d="M21 21l-3.5-3.5" stroke-width="2" stroke-linecap="round"/>
          </svg>
          <span>Search</span>
        </button>

        <div id="rewards-dropdown" class="dropdown" data-dropdown>
          <button id="rewards-toggle" class="hbtn" aria-haspopup="menu" aria-expanded="false" title="Special offers">
            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <path d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <span id="rewards-badge" class="badge" style="display:none">0</span>
            <span>Offers</span>
          </button>
          <div id="rewards-panel" class="dropdown-panel" style="min-width:260px">
            <div class="dropdown-head">
              <div class="dropdown-head-title">Special Offers</div>
              <div class="dropdown-muted">Redeem using your miles</div>
            </div>
            <div id="rewards-list" style="padding:6px">
              <div class="dropdown-item" style="cursor:default;opacity:0.6">No offers available right now.</div>
            </div>
            <div style="padding:8px 10px;text-align:right">
              <button id="rewards-close" class="hbtn" style="background:transparent;border:0;padding:8px 10px">Close</button>
            </div>
          </div>
        </div>

        <button class="hbtn" title="Cart" aria-label="Cart">
          <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <circle cx="9" cy="21" r="1"/>
            <circle cx="20" cy="21" r="1"/>
            <path d="M1 1h4l2.68 12.39a2 2 0 002 1.61h7.72a2 2 0 002-1.61L21 6H6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
          <span>Cart</span>
        </button>

        <a href="/login" class="hbtn" title="Sign In">
          <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2" stroke-width="2" stroke-linecap="round"/>
            <circle cx="12" cy="7" r="4" stroke-width="2"/>
          </svg>
          <span style="font-size:13px">Sign In</span>
        </a>
      </nav>
    </div>
  </header>

  <main>
    <section class="hero" role="region" aria-label="Hero">
      <div class="hero__bg" aria-hidden="true">
        <div class="orb orb--gold" aria-hidden="true"></div>
        <div class="orb orb--blue" aria-hidden="true"></div>
        <div class="hero__overlay" aria-hidden="true"></div>
      </div>

      <div class="container hero-content">
        <div class="eyebrow">SAVE WHILE SPENDING</div>
        <h1>Elevate your <span class="highlight">moments</span></h1>
        <p class="lead muted-2">
          Toonga is your gateway to an elevated lifestyle filled with flavor, rhythm, and connection.
        </p>

        <div id="cat-avatars" class="avatar-track" aria-live="polite"></div>
      </div>
    </section>
  </main>

  <script>
    (function () {
      const SCROLL_THRESHOLD = 10;
      const elHeader = document.getElementById('site-header');
      const elCatDropdown = document.getElementById('cat-dropdown');
      const elCatToggle = document.getElementById('cat-toggle');
      const elCatLabel = document.getElementById('cat-label');
      const elCatItems = document.getElementById('cat-items');
      const elCatAvatars = document.getElementById('cat-avatars');
      const elRewardsDropdown = document.getElementById('rewards-dropdown');
      const elRewardsToggle = document.getElementById('rewards-toggle');
      const elRewardsBadge = document.getElementById('rewards-badge');
      const elRewardsClose = document.getElementById('rewards-close');

      let scrolled = false;
      let selectedCategory = 'beverage';

      function openDropdown(dropEl, open = true) {
        if (!dropEl) return;
        document.querySelectorAll('.dropdown.open').forEach(d => {
          if (d !== dropEl) d.classList.remove('open');
        });
        dropEl.classList.toggle('open', open);
        const panel = dropEl.querySelector('.dropdown-panel');
        const btn = dropEl.querySelector('button[aria-haspopup]');
        if (btn) btn.setAttribute('aria-expanded', String(open));
        if (panel) panel.setAttribute('aria-hidden', String(!open));
      }

      document.addEventListener('click', (ev) => {
        const tgt = ev.target;
        if (!(tgt instanceof Element)) return;
        if (!tgt.closest('[data-dropdown]')) {
          openDropdown(elCatDropdown, false);
          openDropdown(elRewardsDropdown, false);
        }
      });

      document.addEventListener('keydown', (ev) => {
        if (ev.key === 'Escape') {
          openDropdown(elCatDropdown, false);
          openDropdown(elRewardsDropdown, false);
        }
      });

      elCatToggle?.addEventListener('click', (e) => {
        e.stopPropagation();
        const willOpen = !elCatDropdown.classList.contains('open');
        openDropdown(elCatDropdown, willOpen);
        if (willOpen) {
          setTimeout(() => {
            const first = elCatItems && elCatItems.querySelector('.dropdown-item');
            if (first) first.focus();
          }, 120);
        }
      });

      elRewardsToggle?.addEventListener('click', (e) => {
        e.stopPropagation();
        const willOpen = !elRewardsDropdown.classList.contains('open');
        openDropdown(elRewardsDropdown, willOpen);
      });

      elRewardsClose?.addEventListener('click', (e) => {
        e.stopPropagation();
        openDropdown(elRewardsDropdown, false);
      });

      let scrollT;
      function onScroll() {
        clearTimeout(scrollT);
        scrollT = setTimeout(() => {
          const next = window.scrollY > SCROLL_THRESHOLD;
          if (next !== scrolled) {
            scrolled = next;
            elHeader.classList.toggle('scrolled', scrolled);
          }
        }, 8);
      }
      window.addEventListener('scroll', onScroll, { passive: true });

      function setRewardsCount(n) {
        if (!elRewardsBadge) return;
        if (n > 0) {
          elRewardsBadge.style.display = 'flex';
          elRewardsBadge.textContent = String(Math.min(99, n));
        } else {
          elRewardsBadge.style.display = 'none';
        }
      }

      function buildAvatars(cats) {
        // Use the correct images directory and consistent filenames
        const base = '/image/';
        const known = {
          beverage: base + 'beverage.png',
          travel: base + 'travel.png',
          cars: base + 'cars.png',
          houses: base + 'house.png',
          housing: base + 'house.png',
          nightlife: base + 'night.png',
          'night-life': base + 'night.png',
          electronics: base + 'electronics.png'
        };

        // Normalize various slugs to our known keys
        function normalizeKey(k){
          const s = String(k || '').toLowerCase();
          if (s.includes('night')) return 'nightlife';
          if (s.includes('house') || s.includes('home')) return 'houses';
          if (s.includes('car') || s.includes('auto')) return 'cars';
          if (s.includes('travel') || s.includes('tour') || s.includes('trip')) return 'travel';
          if (s.includes('electro') || s.includes('gadget') || s.includes('tech')) return 'electronics';
          if (s.includes('bever') || s.includes('drink') || s.includes('wine') || s.includes('spirit')) return 'beverage';
          return s;
        }

        if (!elCatAvatars) return;
        elCatAvatars.innerHTML = '';
        cats.forEach(c => {
          const name = (c.name || '').trim();
          if (!name) return;
          const rawKey = (c.slug || name).toLowerCase().replace(/\s+/g,'-');
          const key = normalizeKey(rawKey);
          const img = known[key] || known['beverage'];

          const a = document.createElement('a');
          const targetHref = (key === 'nightlife') ? '/reels' : ('/categories/' + rawKey);
          a.href = targetHref;
          a.className = 'avatar-item';
          a.title = name;
          a.innerHTML = `
            <div class="ring" aria-hidden="true">
              <div class="inner"><img src="${img}" alt="${name}"></div>
            </div>
            <span>${name}</span>
          `;

          // Graceful fallback if an image is missing
          const imgEl = a.querySelector('img');
          if (imgEl) {
            imgEl.addEventListener('error', () => {
              imgEl.src = known['beverage'];
            }, { once: true });
          }

          elCatAvatars.appendChild(a);
        });
      }

      async function loadCategories() {
        try {
          const res = await fetch('/api/categories', { headers: { Accept: 'application/json' }});
          if (!res.ok) throw new Error('network');
          const data = await res.json();
          if (!Array.isArray(data)) throw new Error('bad-data');
          const cats = data.filter(c => c && (typeof c.is_active === 'undefined' || c.is_active)).slice(0,12);
          if (cats.length === 0) throw new Error('empty');
          buildAvatars(cats);

          if (elCatItems) {
            elCatItems.innerHTML = '';
            cats.forEach(c => {
              const slug = (c.slug || String(c.name||'').toLowerCase().replace(/\s+/g,'-'));
            const a = document.createElement('a');
            a.className = 'dropdown-item';
            a.href = (slug === 'nightlife') ? '/reels' : ('/categories/' + slug);
            a.setAttribute('data-cat', slug);
            a.textContent = c.name || slug;
              a.tabIndex = 0;
              elCatItems.appendChild(a);
            });
            elCatItems.querySelectorAll('[data-cat]').forEach(el => {
              el.addEventListener('click', (ev) => {
                const slug = ev.currentTarget.getAttribute('data-cat');
                if (slug) {
                  selectedCategory = slug;
                  elCatLabel.textContent = slug.charAt(0).toUpperCase() + slug.slice(1);
                  openDropdown(elCatDropdown, false);
                }
              });
            });
          }
        } catch (err) {
          const fallback = [
            { name: 'Beverage', slug: 'beverage' },
            { name: 'Travel', slug: 'travel' },
            { name: 'Housing', slug: 'housing' },
            { name: 'Electronics', slug: 'electronics' },
            { name: 'Cars', slug: 'cars' },
            { name: 'Nightlife', slug: 'nightlife' }
          ];
          buildAvatars(fallback);
          if (elCatItems) {
            elCatItems.innerHTML = '';
            fallback.forEach(c => {
              const a = document.createElement('a');
              a.className = 'dropdown-item';
              a.href = (c.slug === 'nightlife') ? '/reels' : ('/categories/' + c.slug);
              a.setAttribute('data-cat', c.slug);
              a.textContent = c.name;
              elCatItems.appendChild(a);
            });
            elCatItems.querySelectorAll('[data-cat]').forEach(el=>{
              el.addEventListener('click', (ev) => {
                const slug = ev.currentTarget.getAttribute('data-cat');
                if (slug) {
                  selectedCategory = slug;
                  elCatLabel.textContent = slug.charAt(0).toUpperCase() + slug.slice(1);
                  openDropdown(elCatDropdown, false);
                }
              });
            });
          }
        }
      }

      setRewardsCount(0);
      loadCategories();
      onScroll();
    })();
  </script>
</body>
</html>
