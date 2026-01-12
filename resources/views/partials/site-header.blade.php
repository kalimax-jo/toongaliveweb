@php
  $cartCount = $cartCount
      ?? ($cartItemsCount ?? null)
      ?? ($cart_item_count ?? null)
      ?? ($cart_items_count ?? null)
      ?? ($cart_count ?? null)
      ?? (session('cart_count') ?? null);

  if ($cartCount === null) {
      $cartCount = 0;
      $cartSession = session('cart');
      if (is_array($cartSession)) {
          if (isset($cartSession['items']) && is_array($cartSession['items'])) {
              foreach ($cartSession['items'] as $item) {
                  $cartCount += (int) ($item['quantity'] ?? 0);
              }
          } else {
              foreach ($cartSession as $item) {
                  if (is_array($item)) {
                      $cartCount += (int) ($item['quantity'] ?? 0);
                  }
              }
          }
      }
  }
  $cartCount = max(0, (int) $cartCount);
@endphp
<header id="site-header" class="site-header" role="banner">
  <div class="container header-inner">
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

    <nav class="header-actions">
      <!-- Category dropdown -->
      <div id="cat-dropdown" class="dropdown" data-dropdown>
        <button id="cat-toggle" class="hbtn" aria-haspopup="menu" aria-expanded="false">
          <span id="cat-label" style="max-width:120px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">{{ isset($category) ? ($category->name ?? 'Browse') : 'Browse' }}</span>
          <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M6 9l6 6 6-6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </button>
        <div class="dropdown-panel">
          <div class="dropdown-head">
            <div class="dropdown-head-title">Categories</div>
            <div class="dropdown-muted">Choose a category</div>
          </div>
          <div id="cat-items" class="dropdown-list"></div>
        </div>
      </div>

      <!-- Offers -->
      <div id="rewards-dropdown" class="dropdown" data-dropdown>
        <button id="rewards-toggle" class="hbtn" aria-haspopup="menu" aria-expanded="false" title="Special offers">
          <i class="fa-solid fa-gift icon" aria-hidden="true"></i>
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

      <!-- Cart -->
      <a class="hbtn cart-link" href="{{ route('cart.index') }}" title="Cart" aria-label="Cart">
        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
          <circle cx="9" cy="21" r="1"/>
          <circle cx="20" cy="21" r="1"/>
          <path d="M1 1h4l2.68 12.39a2 2 0 002 1.61h7.72a2 2 0 002-1.61L21 6H6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        <span>Cart</span>
        @if($cartCount > 0)
          <span class="badge-count" aria-live="polite">{{ min($cartCount, 99) }}</span>
        @endif
      </a>

      <!-- Contact + Stores Dropdown -->
      <div id="contact-dropdown" class="dropdown" data-dropdown style="margin:0 8px;">
        <button id="contact-toggle" class="hbtn small" aria-haspopup="menu" aria-expanded="false" title="Contact & Apps" style="background:#000; color:#e8eef1;">
          <span style="margin-left:6px;font-weight:600;">Contact & Apps</span>
        </button>
        <div class="dropdown-panel" style="min-width:180px;">
          <div class="dropdown-head">
            <div class="dropdown-head-title">Contact & Apps</div>
          </div>
          <div style="padding:6px;display:flex;flex-direction:column;gap:6px;">
            <a class="dropdown-item" style="gap:4px;" href="{{ route('support') }}" title="Help & Support" aria-label="Help & Support"><i class="fa-solid fa-life-ring"></i> Help & Support</a>
            <a class="dropdown-item" style="gap:4px;" href="#" title="App Store" aria-label="App Store"><i class="fa-brands fa-apple"></i> App Store</a>
            <a class="dropdown-item" style="gap:4px;" href="#" title="Google Play" aria-label="Google Play"><i class="fa-brands fa-google-play"></i> Google Play</a>
            <div style="height:1px;background:rgba(243,185,58,0.18);margin:6px 0;"></div>
            <a class="dropdown-item" style="gap:4px;" href="{{ route('team.access') }}" title="Team Member Access" aria-label="Team Member Access">
              <i class="fa-solid fa-users"></i> Team Member Access
            </a>
          </div>
        </div>
      </div>

      <!-- Auth -->
      @guest
        <a href="/login" class="hbtn" title="Sign In"><svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2" stroke-width="2" stroke-linecap="round"/><circle cx="12" cy="7" r="4" stroke-width="2"/></svg><span>Sign In</span></a>
      @else
        <div id="user-dropdown" class="dropdown" data-dropdown>
          <button id="user-toggle" class="hbtn" aria-haspopup="menu" aria-expanded="false" title="Account">
            <span style="display:inline-flex;align-items:center;justify-content:center;width:18px;height:18px;border-radius:50%;background:#f3b93a;color:#111;font-weight:900;font-size:11px">{{ strtoupper(substr(auth()->user()->name ?? 'U',0,1)) }}</span>
            <span style="max-width:120px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">{{ auth()->user()->name ?? 'Account' }}</span>
            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M6 9l6 6 6-6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </button>
          <div class="dropdown-panel" style="min-width:220px">
            <div class="dropdown-head">
              <div class="dropdown-head-title">Signed in</div>
              <div class="dropdown-muted" style="max-width:180px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ auth()->user()->email ?? '' }}</div>
            </div>
            <div style="padding:6px">
              <a class="dropdown-item" href="/account">My Account</a>
              <form id="logout-form" method="POST" action="/logout">@csrf
                <button type="submit" class="dropdown-item">Logout</button>
              </form>
            </div>
          </div>
        </div>
      @endguest
    </nav>
  </div>

  <style>
    /* minimal tweaks for compact icon buttons if page lacks them */
    .hbtn.small{ padding:6px 8px; border-radius:10px; min-height:32px; background:#000 !important; color:#e8eef1 !important; box-shadow:none !important; }
    .header-cta .hbtn i{ font-size:14px }
    .hbtn, .hbtn.small {
      transition: background-color .25s var(--ease), color .25s var(--ease);
      background: #000 !important;
      color: #e8eef1 !important;
      box-shadow: none !important;
    }
    .hbtn:hover, .hbtn.small:hover {
      background: #181818 !important;
      color: #f3b93a !important;
      transform: none !important;
      box-shadow: none !important;
    }
    /* Hide header Pay button if present */
    #toongaOpenNav{ display:none !important }
    /* Hide Search button if present */
    .header-actions .hbtn[title="Search"], .header-actions .hbtn[aria-label="Search"]{ display:none !important }
    .hbtn.cart-link{ position:relative; overflow:visible; }
    .hbtn.cart-link .badge-count{
      position:absolute;
      top:-6px; right:-6px;
      min-width:18px; height:18px;
      padding:0 6px;
      border-radius:999px;
      background:var(--accent, #f3b93a);
      color:#111;
      font-size:11px;
      font-weight:700;
      line-height:1;
      box-shadow:0 6px 16px rgba(0,0,0,0.45);
      display:flex;
      align-items:center;
      justify-content:center;
    }

    header.site-header {
      box-shadow: 0 8px 32px -8px rgba(0,0,0,0.45), 0 2px 8px rgba(243,185,58,0.08);
      padding-top: 22px;
      padding-bottom: 32px;
      margin-top: 0;
      margin-bottom: 0;
    }
    /* Added horizontal padding so items do not touch edges */
    header.site-header .header-inner { padding-left:20px; padding-right:20px; }
    @media (max-width:640px){ header.site-header .header-inner { padding-left:16px; padding-right:16px; } }
  </style>

  <script>
        // Contact dropdown logic
        document.getElementById('contact-toggle')?.addEventListener('click', function(e) {
          e.stopPropagation();
          const dd = document.getElementById('contact-dropdown');
          const willOpen = !dd.classList.contains('open');
          dd.classList.toggle('open', willOpen);
          const btn = dd.querySelector('button[aria-haspopup]');
          const panel = dd.querySelector('.dropdown-panel');
          if(btn) btn.setAttribute('aria-expanded', String(willOpen));
          if(panel) panel.setAttribute('aria-hidden', String(!willOpen));
        });
    (function(){
      const dropdowns = document.querySelectorAll('[data-dropdown]');
      function openDropdown(el, open){ if(!el) return; el.classList.toggle('open', open); const btn=el.querySelector('button[aria-haspopup]'); const panel=el.querySelector('.dropdown-panel'); if(btn) btn.setAttribute('aria-expanded', String(open)); if(panel) panel.setAttribute('aria-hidden', String(!open)); }
      document.addEventListener('click', (e)=>{ const t=e.target; if(!(t instanceof Element)) return; const wrap=t.closest('[data-dropdown]'); dropdowns.forEach(d=>{ if(d!==wrap) d.classList.remove('open'); }); });
      document.addEventListener('keydown', (e)=>{ if(e.key==='Escape'){ dropdowns.forEach(d=>d.classList.remove('open')); }});

      // Populate categories
      const elCatItems=document.getElementById('cat-items'); const elCatLabel=document.getElementById('cat-label'); const elCatDropdown=document.getElementById('cat-dropdown');
      async function loadCats(){ try{ const res=await fetch('/api/categories',{headers:{Accept:'application/json'}}); const data=await res.json(); const cats=Array.isArray(data)?data:(data.data||[]); if(!elCatItems) return; elCatItems.innerHTML=''; cats.filter(c=>c&&c.is_active).forEach(c=>{ const slug=(c.slug||(c.name||'').toLowerCase().replace(/\s+/g,'-')); const a=document.createElement('a'); a.className='dropdown-item'; a.href=(slug==='nightlife')?'/reels':('/categories/'+slug); a.setAttribute('data-cat',slug); a.textContent=c.name||slug; elCatItems.appendChild(a); }); elCatItems.querySelectorAll('[data-cat]').forEach(a=>a.addEventListener('click',(ev)=>{ const s=ev.currentTarget.getAttribute('data-cat'); if(s&&elCatLabel){ elCatLabel.textContent=s.charAt(0).toUpperCase()+s.slice(1); openDropdown(elCatDropdown,false);} })); }catch(e){} }
      loadCats();

      // Populate offers into rewards panel for global header
      (async function loadRewardsPanel(){
        try{
          const endpoints = ['/api/offers','/api/rewards','/api/special-offers','/api/miles/offers'];
          let offers = null;
          for(const ep of endpoints){
            try{
              const r = await fetch(ep, { headers:{ Accept: 'application/json' } });
              if(!r.ok) continue;
              const j = await r.json();
              if(Array.isArray(j)) { offers = j; break; }
              if(Array.isArray(j.offers)) { offers = j.offers; break; }
              if(Array.isArray(j.data)) { offers = j.data; break; }
            }catch(e){ }
          }
          const list = document.getElementById('rewards-list');
          const badge = document.getElementById('rewards-badge');
          if(!list) return;
          list.innerHTML = '';
          if(!offers || offers.length === 0){
            const d = document.createElement('div');
            d.className = 'dropdown-item';
            d.style.cursor = 'default';
            d.style.opacity = '0.6';
            d.textContent = 'No offers available right now.';
            list.appendChild(d);
            if(badge) badge.style.display = 'none';
            return;
          }
          offers.forEach(o=>{
            const it = document.createElement('a');
            it.className = 'dropdown-item';
            it.href = o.url || ('/offers/' + (o.id || ''));
            it.textContent = o.title || o.name || ('Offer ' + (o.id || ''));
            list.appendChild(it);
          });
          if(badge) { badge.style.display = 'flex'; badge.textContent = String(Math.min(offers.length,99)); }
        }catch(e){ /* ignore */ }
      })();
      document.getElementById('cat-toggle')?.addEventListener('click',(e)=>{ e.stopPropagation(); const dd=document.getElementById('cat-dropdown'); const willOpen=!dd.classList.contains('open'); openDropdown(dd,willOpen); });
      document.getElementById('rewards-toggle')?.addEventListener('click',(e)=>{ e.stopPropagation(); const dd=document.getElementById('rewards-dropdown'); const willOpen=!dd.classList.contains('open'); openDropdown(dd,willOpen); });
      document.getElementById('rewards-close')?.addEventListener('click',()=>{ openDropdown(document.getElementById('rewards-dropdown'),false); });
    })();
  </script>
</header>

