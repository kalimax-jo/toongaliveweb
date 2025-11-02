@extends('layouts.app')

@section('content')
@php
  // Prefer existing app-provided variables if present; fallback to session-based estimate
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
          foreach ($cartSession as $it) { $cartCount += (int)($it['quantity'] ?? 1); }
      }
  }
@endphp

<!-- Compact dark header (same as products page) -->
<header id="site-header" class="site-header">
  <div class="container header-inner">
    <!-- Logo -->
    <a href="/categories/beverage" class="logo-wrap" title="Toonga — Save While Spending">
      <div class="logo-badge" style="transition:transform .18s var(--ease)">
        <img src="/image/logo.png" alt="Toonga logo" width="20" height="20" style="display:block;width:20px;height:20px;border-radius:5px;object-fit:cover">
        <span class="logo-dot" aria-hidden="true"></span>
      </div>
      <div class="logo-text">
        <div class="logo-title">Toonga</div>
        <div class="logo-sub">Save While Spending</div>
      </div>
    </a>

    <div style="flex:1;min-width:6px"></div>

    <!-- Header actions -->
    <div class="header-actions">
      <!-- Category dropdown -->
      <div id="cat-dropdown" class="dropdown" data-dropdown>
        <button id="cat-toggle" class="hbtn" aria-haspopup="menu" aria-expanded="false">
          <span id="cat-label" style="max-width:120px;display:inline-block;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">Beverage</span>
          <svg class="hbtn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M6 9l6 6 6-6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </button>
        <div class="dropdown-panel" role="menu">
          <div class="dropdown-head">
            <div style="font-weight:600">Categories</div>
            <div class="dropdown-muted">Choose a category</div>
          </div>
          <div id="cat-items"><!-- populated by JS from /api/categories --></div>
        </div>
      </div>

      <!-- Search -->
      <button class="hbtn" title="Search" aria-label="Search">
        <svg class="hbtn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"><circle cx="11" cy="11" r="7" stroke-width="2"/><path d="M21 21l-3.5-3.5" stroke-width="2" stroke-linecap="round"/></svg>
      </button>

      <!-- Offers -->
      <div id="rewards-dropdown" class="dropdown" data-dropdown>
        <button id="rewards-toggle" class="hbtn" aria-haspopup="menu" aria-expanded="false" title="Special offers">
          <div style="position:relative">
            <svg class="hbtn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            <span id="rewards-badge" class="dot-badge" style="display:none">0</span>
          </div>
        </button>
        <div class="dropdown-panel" role="menu" style="width:240px">
          <div class="dropdown-head">
            <div style="font-weight:600">Special Offers</div>
            <div class="dropdown-muted">Redeem using your miles</div>
          </div>
          <div id="rewards-list">
            <div class="dropdown-item" style="cursor:default">No offers available right now.</div>
          </div>
          <div style="padding:8px 10px;text-align:right"><button id="rewards-close" class="dropdown-item" style="display:inline-block;width:auto">Close</button></div>
        </div>
      </div>

      <!-- Cart -->
      <a href="{{ route('cart.index', [], false) ?: '/cart' }}" class="hbtn cart-btn" title="Cart" aria-label="Cart">
        <svg class="hbtn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
          <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
          <path d="M1 1h4l2.68 12.39a2 2 0 002 1.61h7.72a2 2 0 002-1.61L21 6H6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        @if((int)$cartCount > 0)
          <span class="cart-badge" aria-label="Cart items" title="{{ $cartCount }}">
            {{ (int)$cartCount > 99 ? '99+' : (int)$cartCount }}
          </span>
        @endif
        <span class="sr-only">Cart</span>
      </a>

      <!-- Auth -->
      @guest
      <a href="/login" class="hbtn" title="Sign In">
        <svg class="hbtn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2" stroke-width="2" stroke-linecap="round"/><circle cx="12" cy="7" r="4" stroke-width="2"/></svg>
        <span style="font-size:12px">Sign In</span>
      </a>
      @else
      <a href="{{ route('logout') }}" class="hbtn" title="Sign Out"
         onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
        <svg class="hbtn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
        <span style="font-size:12px">Sign Out</span>
      </a>
      <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
      @endguest
    </div>
  </div>
</header>

<!-- Content wrapper with pure black background -->
<div class="min-h-screen bg-black text-white" style="margin-top: var(--header-h);">
  <div class="max-w-5xl mx-auto px-4 py-10">
    <h1 class="text-2xl font-bold mb-6">Your Cart</h1>

    @if (session('success'))
      <div class="mb-4 p-3 rounded border text-green-300" style="background:rgba(16,185,129,0.10); border-color:#065f46;">
        {{ session('success') }}
      </div>
    @endif
    @if (session('error'))
      <div class="mb-4 p-3 rounded border text-red-300" style="background:rgba(239,68,68,0.10); border-color:#7f1d1d;">
        {{ session('error') }}
      </div>
    @endif

    @if (empty($cart['items']))
      <div class="rounded-2xl border p-6 text-gray-400" style="background:rgba(255,255,255,0.02); border-color:#262626;">
        Your cart is empty.
      </div>
    @else
      <div class="rounded-2xl border overflow-hidden" style="background:rgba(255,255,255,0.02); border-color:#262626;">
        <table class="min-w-full">
          <thead style="background:#0a0a0a; border-bottom:1px solid #262626;">
            <tr>
              <th class="px-4 py-3 text-left text-sm font-semibold" style="color:#e5e7eb;">Item</th>
              <th class="px-4 py-3 text-right text-sm font-semibold" style="color:#e5e7eb;">Price</th>
              <th class="px-4 py-3 text-right text-sm font-semibold" style="color:#e5e7eb;">Qty</th>
              <th class="px-4 py-3 text-right text-sm font-semibold" style="color:#e5e7eb;">Subtotal</th>
            </tr>
          </thead>
          <tbody class="divide-y" style="divide-color:#262626">
            @foreach ($cart['items'] as $item)
              <tr class="hover:bg-[rgba(255,255,255,0.02)]">
                <td class="px-4 py-3">
                  <div class="flex items-center gap-3">
                    <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="w-12 h-12 rounded object-cover border" style="border-color:#262626"
                      onerror="this.src='data:image/svg+xml,<svg xmlns=&quot;http://www.w3.org/2000/svg&quot; width=&quot;48&quot; height=&quot;48&quot;><rect width=&quot;48&quot; height=&quot;48&quot; fill=&quot;%23000000&quot;/><text x=&quot;50%&quot; y=&quot;50%&quot; dy=&quot;.35em&quot; text-anchor=&quot;middle&quot; fill=&quot;%239CA3AF&quot; font-size=&quot;8&quot;>No Image</text></svg>'">
                    <div>
                      <div class="font-medium" style="color:#f3f4f6">{{ $item['name'] }}</div>
                    </div>
                  </div>
                </td>
                <td class="px-4 py-3 text-right" style="color:#d1d5db">RWF {{ number_format($item['price'], 0) }}</td>
                <td class="px-4 py-3 text-right" style="color:#d1d5db">{{ $item['quantity'] }}</td>
                <td class="px-4 py-3 text-right" style="color:#bd8624">RWF {{ number_format($item['subtotal'], 0) }}</td>
              </tr>
            @endforeach
          </tbody>
          <tfoot style="background:#0a0a0a; border-top:1px solid #262626;">
            <tr>
              <td class="px-4 py-3" colspan="3">
                <form method="POST" action="{{ route('cart.clear') }}">
                  @csrf
                  <button type="submit" class="hbtn" style="padding:8px 12px">
                    Clear cart
                  </button>
                </form>
              </td>
              <td class="px-4 py-3 text-right text-lg font-semibold" style="color:#bd8624">Total: RWF {{ number_format($cart['total'], 0) }}</td>
            </tr>
          </tfoot>
        </table>
      </div>

      <div class="mt-6 flex justify-end">
        <form method="POST" action="{{ route('checkout.start') }}">
          @csrf
          <button type="submit" class="px-6 py-3 rounded font-semibold btn-primary">
            Proceed to Checkout
          </button>
        </form>
      </div>
    @endif
  </div>
</div>
@endsection

@push('styles')
<style>
  :root{
    --primary:#bd8624;
    --primary-contrast:#0a0a0a;
    --bg:#000000; --bg-deep:#030305;
    --accent:#bd8624; --accent-strong:#d39a2c;
    --muted:#8b93a0; --muted-2:#aeb6bd;
    --focus-color: rgba(189,134,36,0.14);
    --shadow-soft: 0 8px 26px rgba(0,0,0,0.6);
    --shadow-strong: 0 18px 50px rgba(0,0,0,0.7);
    --header-h: 44px; --header-h-lg: 52px;
    --radius: 10px; --ease: cubic-bezier(.2,.9,.25,1);
    --container-w: 1100px; --trans: 160ms var(--ease);
  }

  @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');
  .site-header, .site-header *{ font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial; }
  .container{max-width:var(--container-w);margin:0 auto;padding:0 12px}

  /* Header */
  .site-header{
    position:fixed;top:0;left:0;right:0;z-index:1000;width:100%;
    transition:background .25s var(--ease), box-shadow .25s var(--ease), border-color .25s var(--ease), transform .15s var(--ease);
    background: linear-gradient(180deg, rgba(6,6,6,0.6), rgba(6,6,6,0.45));
    border-bottom:1px solid rgba(255,255,255,0.02);
    backdrop-filter: blur(8px) saturate(110%);
  }
  .site-header.scrolled{
    background: linear-gradient(180deg, rgba(6,6,6,0.85), rgba(3,3,3,0.88));
    box-shadow: var(--shadow-strong);
  }
  .header-inner{display:flex;align-items:center;justify-content:space-between;gap:8px;padding:6px 0;height:var(--header-h)}
  @media(min-width:640px){ .header-inner{height:var(--header-h-lg)} }
  .header-actions{display:flex;align-items:center;gap:8px}

  .logo-wrap{display:flex;align-items:center;gap:8px;padding:4px 6px;border-radius:8px}
  .logo-badge{
    position:relative;padding:4px;border-radius:8px;
    background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));
    border: 1px solid rgba(255,255,255,0.04);
    box-shadow: 0 4px 12px rgba(0,0,0,0.6);
    display:flex;align-items:center;justify-content:center;width:32px;height:32px;
  }
  .logo-badge img{display:block;width:20px;height:20px;border-radius:5px;object-fit:cover;filter:brightness(.97)}
  .logo-dot{position:absolute;top:-3px;right:-3px;width:7px;height:7px;background:#10b981;border-radius:999px;box-shadow:0 2px 6px rgba(16,185,129,0.18);animation:dotPulse 2000ms infinite;}
  @keyframes dotPulse{0%{transform:scale(1)}50%{transform:scale(1.12)}100%{transform:scale(1)}}
  .logo-text{display:none}
  @media(min-width:480px){ .logo-text{display:block} }
  .logo-title{font-size:13px;font-weight:700;line-height:1;color:#eef4f6}
  .logo-sub{font-size:10px;opacity:.85;line-height:1.1;color:var(--muted)}

  .hbtn{
    display:inline-flex;align-items:center;justify-content:center;gap:6px;
    min-height:32px;height:32px;padding:0 10px;border-radius:10px;
    border:1px solid rgba(255,255,255,0.04);
    background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));
    color:#e6eef0;cursor:pointer;font-size:13px;
    transition:transform .14s var(--ease), box-shadow .14s var(--ease), background .14s var(--ease);
    box-shadow: 0 6px 14px rgba(0,0,0,0.45);
    position:relative; z-index:1;
  }
  .hbtn:hover{ transform: translateY(-2px); box-shadow: 0 10px 28px rgba(0,0,0,0.45); background: rgba(255,255,255,0.04); }
  .hbtn:active{ transform: translateY(0); }
  .hbtn-icon{width:14px;height:14px;display:inline-block;flex:0 0 auto;opacity:.95}

  .dropdown{position:relative}
  .dropdown-panel{
    position:absolute;top:calc(100% + 6px);right:0;width:220px;border-radius:12px;overflow:hidden;
    border:1px solid rgba(255,255,255,0.04);
    backdrop-filter: blur(10px) saturate(110%);
    background: linear-gradient(180deg, rgba(8,8,8,0.95), rgba(10,10,10,0.97));
    box-shadow: 0 22px 52px rgba(0,0,0,0.6);
    display:none;
    transform-origin: top right;
    transition: opacity .14s var(--ease), transform .14s var(--ease);
    opacity:0; transform: translateY(-6px) scale(.995);
    z-index: 1001;
  }
  .dropdown.open .dropdown-panel{ display:block; opacity:1; transform: translateY(0) scale(1); }
  .dropdown-item{width:100%;display:block;text-align:left;padding:10px 12px;color:#e9eef0;background:transparent;border:none;cursor:pointer;font-size:13px}
  .dropdown-item:hover{ background: rgba(255,255,255,0.02); transform: translateX(4px); }
  .dropdown-head{padding:10px 12px;border-bottom:1px solid rgba(255,255,255,0.03); color:#eef4f6}
  .dropdown-muted{color:var(--muted);font-size:12px;margin-top:4px}

  /* Cart badge and offer dot */
  .cart-btn{ position:relative; }
  .cart-badge{
    position:absolute; top:-6px; right:-6px; min-width:16px; height:16px; padding:0 4px;
    border-radius:999px; background:#bd8624; color:#0b0b0b; font-size:10px;
    display:inline-flex; align-items:center; justify-content:center; font-weight:800; line-height:1;
    z-index: 2; pointer-events:none;
    box-shadow: 0 0 0 1px rgba(0,0,0,0.5), 0 6px 12px rgba(0,0,0,0.45);
  }
  .dot-badge{
    position:absolute; top:-6px; right:-6px; width:14px; height:14px; border-radius:50%;
    background:#10b981; color:#0b0b0b; font-size:9px; display:flex; align-items:center; justify-content:center; font-weight:700;
    z-index: 2; pointer-events:none; box-shadow: 0 6px 12px rgba(0,0,0,0.45);
  }

  /* Force-hide any legacy header from the layout */
  header:not(#site-header){ display:none !important; }

  /* Buttons */
  .btn-primary{
    background-color: var(--primary);
    color: var(--primary-contrast);
    box-shadow: 0 4px 18px -4px rgba(189,134,36,0.35);
  }
  .btn-primary:hover{ filter: brightness(1.12); }

  /* Focus states */
  button:focus, a.hbtn:focus {
    outline: none; box-shadow: 0 0 0 2px rgba(189,134,36,0.25);
  }
</style>
@endpush

@push('scripts')
<script>
  (function(){
    const SCROLL_THRESHOLD = 10;
    let scrolled = false;
    let selectedCategory = 'beverage';

    const elHeader = document.getElementById('site-header');
    const elCatDropdown = document.getElementById('cat-dropdown');
    const elCatToggle = document.getElementById('cat-toggle');
    const elRewardsDropdown = document.getElementById('rewards-dropdown');
    const elRewardsToggle = document.getElementById('rewards-toggle');
    const elRewardsBadge = document.getElementById('rewards-badge');
    const elRewardsClose = document.getElementById('rewards-close');
    const elCatItems = document.getElementById('cat-items');

    function isNight(cat){
      if(!cat) return false;
      return cat === 'nightlife' || cat === 'night-life' || (typeof cat === 'string' && cat.toLowerCase().includes('night'));
    }
    function setHeaderBackground(){
      let bg;
      if(isNight(selectedCategory)){
        bg = 'linear-gradient(90deg, #3b003f, #030306 55%, #5a003f)';
      } else if(selectedCategory === 'beverage'){
        bg = 'rgba(3,3,3,0.95)';
      } else {
        bg = scrolled ? 'rgba(2,2,2,0.98)' : 'rgba(6,6,6,0.6)';
      }
      if(elHeader){
        elHeader.style.background = bg;
        elHeader.classList.toggle('scrolled', scrolled && !isNight(selectedCategory));
      }
    }
    function toggleDropdown(dropEl, state){
      if(!dropEl) return;
      const open = (typeof state === 'boolean') ? state : !dropEl.classList.contains('open');
      dropEl.classList.toggle('open', open);
      const btn = dropEl.querySelector('button[aria-haspopup]');
      if(btn) btn.setAttribute('aria-expanded', String(open));
    }
    document.addEventListener('click', (e)=>{
      const t = e.target;
      if(!(t instanceof Element)) return;
      const inDrop = t.closest('[data-dropdown]');
      if(!inDrop){
        toggleDropdown(elCatDropdown, false);
        toggleDropdown(elRewardsDropdown, false);
      }
    });
    elCatToggle?.addEventListener('click', (e)=>{
      e.stopPropagation();
      toggleDropdown(elCatDropdown);
    });
    elRewardsToggle?.addEventListener('click', (e)=>{
      e.stopPropagation();
      toggleDropdown(elRewardsDropdown);
    });
    elRewardsClose?.addEventListener('click', ()=>{
      toggleDropdown(elRewardsDropdown, false);
    });

    async function loadCategories(){
      try{
        const res = await fetch('/api/categories', { headers: { 'Accept':'application/json' }});
        const data = await res.json();
        if(!Array.isArray(data)) return;
        const cats = data
          .filter(c => c && (typeof c.is_active === 'undefined' || c.is_active))
          .sort((a,b)=>{
            if(typeof a.sort_order === 'number' && typeof b.sort_order === 'number') return a.sort_order - b.sort_order;
            return String(a.name||'').localeCompare(String(b.name||''));
          });
        if(elCatItems){
          elCatItems.innerHTML = '';
          cats.forEach(c => {
            const slug = (c.slug || String(c.name||'').toLowerCase().replace(/\s+/g,'-'));
            const a = document.createElement('a');
            a.className = 'dropdown-item';
            a.href = '/categories/' + slug;
            a.setAttribute('data-cat', slug);
            a.textContent = c.name || slug;
            elCatItems.appendChild(a);
          });
          elCatItems.querySelectorAll('[data-cat]').forEach(el=>{
            el.addEventListener('click', (ev)=>{
              const slug = ev.currentTarget.getAttribute('data-cat');
              if(slug){ selectedCategory = slug; setHeaderBackground(); }
            });
          });
        }
        const first = cats[0];
        const hasBev = cats.find(c => (c.slug||'') === 'beverage');
        if(hasBev) { selectedCategory = 'beverage'; } else if(first && first.slug) { selectedCategory = first.slug; }
        setHeaderBackground();
        const logo = document.querySelector('a.logo-wrap');
        if(logo && first && first.slug){ logo.setAttribute('href', '/categories/' + (hasBev ? 'beverage' : first.slug)); }
      } catch(e){
        console.warn('Failed to load categories', e);
      }
    }

    function onScroll(){
      const next = window.scrollY > SCROLL_THRESHOLD;
      if(next !== scrolled){ scrolled = next; setHeaderBackground(); }
    }
    window.addEventListener('scroll', onScroll, { passive:true });

    function setRewardsCount(n){
      if(!elRewardsBadge) return;
      if(n > 0){
        elRewardsBadge.style.display = 'flex';
        elRewardsBadge.textContent = String(Math.min(9, n));
      } else {
        elRewardsBadge.style.display = 'none';
      }
    }

    setRewardsCount(0);
    setHeaderBackground();
    loadCategories();
  })();
</script>
@endpush