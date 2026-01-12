{{-- Mobile App Navigation (Header + Drawer + Bottom Nav) --}}
{{-- Only for mobile (<1024px). Reuse across pages. --}}
<style>
  :root{
    --header-h: 48px;
    --bottom-nav-h: 64px;
    --accent: #f3b93a;
    --accent-strong: #fbbf24;
    --accent-glow: rgba(243,185,58,0.3);
    --ease: cubic-bezier(.2,.9,.25,1);
  }
  @media (min-width:1024px){
    .header, .app-bottom-nav, .app-drawer, .drawer-mask{display:none !important;}
    body{padding-top:0 !important; padding-bottom:0 !important;}
  }
  body{padding-top:var(--header-h);}
  @supports(padding:max(0px)){
    body{ padding-bottom: calc(var(--bottom-nav-h) + env(safe-area-inset-bottom)); }
  }
  @supports not (padding:max(0px)){
    body{ padding-bottom: var(--bottom-nav-h); }
  }
  .header{position:fixed;top:0;left:0;right:0;height:var(--header-h);background:#000;border-bottom:1px solid rgba(243,185,58,.18);z-index:200;}
  .header-inner{display:flex;align-items:center;justify-content:space-between;height:100%;padding:0 16px;}
  .logo{display:flex;align-items:center;gap:8px;font-weight:800;font-size:18px;color:var(--accent);}
  .logo img{width:24px;height:24px;border-radius:6px;}
  .nav-toggle{width:32px;height:32px;background:#0a0a0a;border:1px solid rgba(243,185,58,.28);border-radius:8px;display:flex;align-items:center;justify-content:center;color:var(--accent);cursor:pointer;transition:all .3s ease;}
  .nav-toggle:hover{background:#111;border-color:rgba(243,185,58,.44);}
  .app-bottom-nav{position:fixed;bottom:0;left:0;right:0;height:var(--bottom-nav-h);background:#000;border-top:1px solid rgba(243,185,58,.2);z-index:150;padding:env(safe-area-inset-bottom) 0 0;display:flex;align-items:center;justify-content:space-around;}
  .bn-item{position:relative;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:8px;border-radius:8px;color:#8b93a0;font-size:10px;font-weight:500;text-decoration:none;transition:all .3s var(--ease);min-width:48px;gap:4px;}
  .bn-item:hover,.bn-item.active{color:var(--accent);background:rgba(243,185,58,.08);}
  .ico{width:20px;height:20px;fill:currentColor;}
  .bn-count{position:absolute;top:6px;right:18px;min-width:18px;height:18px;padding:0 6px;border-radius:999px;background:var(--accent-strong);color:#111;font-size:11px;font-weight:700;line-height:1;display:flex;align-items:center;justify-content:center;box-shadow:0 6px 16px rgba(0,0,0,.45);}
  .app-drawer{position:fixed;top:var(--header-h);right:0;bottom:var(--bottom-nav-h);width:78%;max-width:380px;background:#000;border-left:1px solid rgba(243,185,58,0.25);box-shadow:0 18px 50px rgba(0,0,0,0.7);transform:translateX(100%);transition:transform 200ms var(--ease);z-index:300;display:flex;flex-direction:column;}
  .app-drawer.open{transform:translateX(0);}
  .drawer-header{padding:16px;border-bottom:1px solid rgba(243,185,58,0.18);color:var(--accent);font-weight:800;}
  .drawer-links{display:flex;flex-direction:column;gap:6px;padding:10px;}
  .drawer-link{display:flex;align-items:center;gap:8px;padding:10px 8px;border-radius:8px;color:#e8eef1;border:1px solid rgba(243,185,58,.12);font-size:13px;}
  .drawer-link:hover{background:rgba(243,185,58,.08);border-color:rgba(243,185,58,.25);}
  .drawer-mask{position:fixed;inset:0;background:rgba(0,0,0,.4);backdrop-filter:blur(2px);z-index:250;opacity:0;pointer-events:none;transition:opacity 200ms var(--ease);}
  .drawer-mask.open{opacity:1;pointer-events:auto;}
</style>
<header class="header" role="banner">
  <div class="header-inner">
    <a href="/" class="logo" aria-label="Toonga Home">
      <img src="{{ asset('image/logo.png') }}" alt="Toonga" />
      Toonga
    </a>
    <button class="nav-toggle" type="button" aria-label="Menu" id="mobileNavToggle">
      <svg aria-hidden="true" class="ico" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <line x1="3" y1="6" x2="21" y2="6"></line>
        <line x1="3" y1="12" x2="21" y2="12"></line>
        <line x1="3" y1="18" x2="21" y2="18"></line>
      </svg>
    </button>
  </div>
</header>
<div class="drawer-mask" id="drawerMask"></div>
<aside class="app-drawer" id="appDrawer" aria-hidden="true">
  <div class="drawer-header">Menu</div>
  <nav class="drawer-links" aria-label="Quick Links">
    <a class="drawer-link" href="/"><i class="fas fa-home"></i> Home</a>
    <a class="drawer-link" href="/reels"><i class="fas fa-martini-glass"></i> Nightlife Reels</a>
    <a class="drawer-link" href="{{ route('cart.index') }}"><i class="fas fa-shopping-cart"></i> Cart</a>
    <a class="drawer-link" href="{{ route('support') }}"><i class="fas fa-life-ring"></i> Help & Support</a>
    @guest
      <a class="drawer-link" href="/login"><i class="fas fa-user"></i> Sign In</a>
    @else
      <a class="drawer-link" href="/account"><i class="fas fa-user"></i> Account</a>
      <form method="POST" action="{{ route('logout') }}" style="margin:0;">
        @csrf
        <button type="submit" class="drawer-link" style="width:100%;border:0;cursor:pointer;text-align:left;">
          <i class="fas fa-sign-out-alt"></i> Logout
        </button>
      </form>
    @endguest
  </nav>
</aside>
<nav class="app-bottom-nav" role="navigation" aria-label="App Navigation">
  <a href="/" class="bn-item {{ request()->is('/') ? 'active' : '' }}" data-nav="home" aria-label="Home">
    <svg class="ico" viewBox="0 0 24 24" fill="currentColor"><path d="M12 3l9 8h-3v9h-5v-6H11v6H6v-9H3l9-8z"/></svg>
    <span>Home</span>
  </a>
  <a href="#" id="toongaOpenNavBottom" class="bn-item" data-nav="pay" aria-label="Pay with Toonga">
    <img src="/image/logo.png" alt="Toonga" class="ico" style="border-radius:6px" />
    <span>Pay</span>
  </a>
  <a href="{{ route('cart.index') }}" class="bn-item {{ request()->routeIs('cart.index') ? 'active' : '' }}" data-nav="cart" aria-label="Cart">
    <svg class="ico" viewBox="0 0 24 24" fill="currentColor"><path d="M7 18c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zm10 0c-1.1 0-1.99.9-1.99 2S15.9 22 17 22s2-.9 2-2-.9-2-2-2zM7.17 14h9.66c.75 0 1.41-.41 1.75-1.03l3.58-6.49A1 1 0 0018.89 5H6.21l-.94-2H2v2h2l3.6 7.59-1.35 2.44A2 2 0 006 17h12v-2H7.42a.25.25 0 01-.25-.25c0-.04.01-.08.03-.11L7.17 14z"/></svg>
    <span>Cart</span>
    @if(($cartCount ?? 0) > 0)
      <span class="bn-count" aria-hidden="true">{{ min($cartCount, 99) }}</span>
    @endif
  </a>
  @guest
    <a href="/login" class="bn-item" data-nav="account" aria-label="Account">
      <svg class="ico" viewBox="0 0 24 24" fill="currentColor"><path d="M12 12c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm0 2c-3.31 0-10 1.66-10 5v3h20v-3c0-3.34-6.69-5-10-5z"/></svg>
      <span>Account</span>
    </a>
  @else
    <a href="/account" class="bn-item" data-nav="account" aria-label="Account">
      <svg class="ico" viewBox="0 0 24 24" fill="currentColor"><path d="M12 12c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm0 2c-3.31 0-10 1.66-10 5v3h20v-3c0-3.34-6.69-5-10-5z"/></svg>
      <span>Account</span>
    </a>
  @endguest
</nav>
<script>
  (function(){
    const drawer = document.getElementById('appDrawer');
    const drawerMask = document.getElementById('drawerMask');
    const toggle = document.getElementById('mobileNavToggle');
    function open(){drawer.classList.add('open');drawer.setAttribute('aria-hidden','false');drawerMask.classList.add('open');}
    function close(){drawer.classList.remove('open');drawer.setAttribute('aria-hidden','true');drawerMask.classList.remove('open');}
    toggle?.addEventListener('click',()=>{drawer.classList.contains('open')?close():open();});
    drawerMask?.addEventListener('click',close);
    document.addEventListener('keydown',(e)=>{ if(e.key==='Escape') close(); });
    const payBtn = document.getElementById('toongaOpenNavBottom');
    payBtn?.addEventListener('click', function(e){
      e.preventDefault();
      const fab = document.getElementById('toongaFab');
      const headerBtn = document.getElementById('toongaOpenNav');
      if(fab){ fab.click(); return; }
      if(headerBtn){ headerBtn.click(); return; }
      window.location.href = '/pay/toonga/form';
    });
  })();
</script>
