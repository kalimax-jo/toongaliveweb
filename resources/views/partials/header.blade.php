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
      <a class="hbtn" href="{{ route('cart.index') }}" title="Cart" aria-label="Cart">
        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
          <circle cx="9" cy="21" r="1"/>
          <circle cx="20" cy="21" r="1"/>
          <path d="M1 1h4l2.68 12.39a2 2 0 002 1.61h7.72a2 2 0 002-1.61L21 6H6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        <span>Cart</span>
      </a>

      <!-- Contact + Stores -->
      <div class="header-cta" style="display:flex;align-items:center;gap:8px;margin:0 8px;">
        <a class="hbtn small" href="mailto:support@toonga.rw" title="Email" aria-label="Email"><i class="fa-solid fa-envelope"></i></a>
        <a class="hbtn small" href="tel:+250788000000" title="Call" aria-label="Call"><i class="fa-solid fa-phone"></i></a>
        <a class="hbtn small" href="#" title="App Store" aria-label="App Store"><i class="fa-brands fa-apple"></i></a>
        <a class="hbtn small" href="#" title="Google Play" aria-label="Google Play"><i class="fa-brands fa-google-play"></i></a>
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
    /* Artistic Header CSS (mirrors homepage) */
    header.site-header{
      position:fixed;top:0;left:0;right:0;z-index:70;width:100%;height:var(--header-h);
      transition:all .35s var(--ease);
      background: linear-gradient(135deg, rgba(10,10,10,0.85) 0%, rgba(20,15,10,0.9) 50%, rgba(15,10,5,0.85) 100%);
      border-bottom:2px solid transparent;
      backdrop-filter: blur(20px) saturate(120%);
      -webkit-backdrop-filter: blur(20px) saturate(120%);
      overflow:visible;
    }
    header.site-header::before{content:'';position:absolute;bottom:-2px;left:-100%;width:300%;height:2px;background:linear-gradient(90deg,transparent 0%,var(--accent) 25%,var(--accent-strong) 50%,var(--accent) 75%,transparent 100%);animation:borderFlow 8s linear infinite;opacity:.6;z-index:1}
    @keyframes borderFlow{0%{left:-100%}100%{left:100%}}
    header.site-header::after{content:'';position:absolute;top:50%;left:20%;width:150px;height:150px;background:radial-gradient(circle,var(--accent-glow) 0%,transparent 70%);border-radius:50%;animation:orbFloat 15s ease-in-out infinite;pointer-events:none;filter:blur(40px);opacity:.3;transform:translateY(-50%);z-index:0}
    @keyframes orbFloat{0%,100%{transform:translate(0,-50%) scale(1)}33%{transform:translate(30px,calc(-50% + 10px)) scale(1.1)}66%{transform:translate(-20px,calc(-50% - 5px)) scale(.9)}}
    header.site-header.scrolled{background: linear-gradient(135deg, rgba(5,5,5,0.98) 0%, rgba(15,10,8,0.98) 50%, rgba(10,8,5,0.98) 100%);box-shadow: 0 10px 40px rgba(243,185,58,0.1), 0 20px 60px rgba(0,0,0,0.9);border-bottom-color: rgba(243,185,58,0.2)}
    .header-inner{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:8px 0;height:100%;position:relative;z-index:2}
    /* rest of header-scoped styles preserved... */
  </style>

  <script>
    (function(){
      const dropdowns = document.querySelectorAll('[data-dropdown]');
      function openDropdown(el, open){ if(!el) return; el.classList.toggle('open', open); const btn=el.querySelector('button[aria-haspopup]'); const panel=el.querySelector('.dropdown-panel'); if(btn) btn.setAttribute('aria-expanded', String(open)); if(panel) panel.setAttribute('aria-hidden', String(!open)); }
      document.addEventListener('click', (e)=>{ const t=e.target; if(!(t instanceof Element)) return; const wrap=t.closest('[data-dropdown]'); dropdowns.forEach(d=>{ if(d!==wrap) d.classList.remove('open'); }); });
      document.addEventListener('keydown', (e)=>{ if(e.key==='Escape'){ dropdowns.forEach(d=>d.classList.remove('open')); }});

      // Populate categories
      const elCatItems=document.getElementById('cat-items'); const elCatLabel=document.getElementById('cat-label'); const elCatDropdown=document.getElementById('cat-dropdown');
      async function loadCats(){ try{ const res=await fetch('/api/categories',{headers:{Accept:'application/json'}}); const data=await res.json(); const cats=Array.isArray(data)?data:(data.data||[]); if(!elCatItems) return; elCatItems.innerHTML=''; cats.filter(c=>c&&c.is_active).forEach(c=>{ const slug=(c.slug||(c.name||'').toLowerCase().replace(/\s+/g,'-')); const a=document.createElement('a'); a.className='dropdown-item'; a.href=(slug==='nightlife')?'/reels':('/categories/'+slug); a.setAttribute('data-cat',slug); a.textContent=c.name||slug; elCatItems.appendChild(a); }); elCatItems.querySelectorAll('[data-cat]').forEach(a=>a.addEventListener('click',(ev)=>{ const s=ev.currentTarget.getAttribute('data-cat'); if(s&&elCatLabel){ elCatLabel.textContent=s.charAt(0).toUpperCase()+s.slice(1); openDropdown(elCatDropdown,false);} })); }catch(e){} }
      loadCats();

      document.getElementById('cat-toggle')?.addEventListener('click',(e)=>{ e.stopPropagation(); const dd=document.getElementById('cat-dropdown'); const willOpen=!dd.classList.contains('open'); openDropdown(dd,willOpen); });
      document.getElementById('rewards-toggle')?.addEventListener('click',(e)=>{ e.stopPropagation(); const dd=document.getElementById('rewards-dropdown'); const willOpen=!dd.classList.contains('open'); openDropdown(dd,willOpen); });
      document.getElementById('rewards-close')?.addEventListener('click',()=>{ openDropdown(document.getElementById('rewards-dropdown'),false); });

      // header scrolled state
      const elHeader = document.getElementById('site-header');
      const THRESH = 10; let scrolled=false; function onScroll(){ const next = window.scrollY > THRESH; if(next!==scrolled){ scrolled = next; elHeader?.classList.toggle('scrolled', scrolled); } }
      window.addEventListener('scroll', onScroll, { passive:true });
      onScroll();
    })();
  </script>
</header>
