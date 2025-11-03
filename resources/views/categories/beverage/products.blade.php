@extends('layouts.app')

@section('content')
<!-- Toonga-like compact header (only one header remains) -->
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
            header.site-header::before{
                content:'';position:absolute;bottom:-2px;left:-100%;width:300%;height:2px;
                background:linear-gradient(90deg,transparent 0%,var(--accent) 25%,var(--accent-strong) 50%,var(--accent) 75%,transparent 100%);
                animation:borderFlow 8s linear infinite;opacity:.6;z-index:1;
            }
            @keyframes borderFlow{0%{left:-100%}100%{left:100%}}
            header.site-header::after{
                content:'';position:absolute;top:50%;left:20%;width:150px;height:150px;
                background: radial-gradient(circle, var(--accent-glow) 0%, transparent 70%);
                border-radius:50%;animation:orbFloat 15s ease-in-out infinite;pointer-events:none;
                filter:blur(40px);opacity:.3;transform:translateY(-50%);z-index:0;
            }
            @keyframes orbFloat{0%,100%{transform:translate(0,-50%) scale(1)}33%{transform:translate(30px,calc(-50% + 10px)) scale(1.1)}66%{transform:translate(-20px,calc(-50% - 5px)) scale(.9)}}
            header.site-header.scrolled{
                background: linear-gradient(135deg, rgba(5,5,5,0.98) 0%, rgba(15,10,8,0.98) 50%, rgba(10,8,5,0.98) 100%);
                box-shadow: 0 10px 40px rgba(243,185,58,0.1), 0 20px 60px rgba(0,0,0,0.9);
                border-bottom-color: rgba(243,185,58,0.2);
            }
            .header-inner{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:8px 0;height:100%;position:relative;z-index:2}
            .logo-wrap{display:flex;align-items:center;gap:10px;padding:6px;border-radius:12px;transition:transform .35s var(--ease), filter .35s var(--ease);position:relative;z-index:2}
            .logo-wrap::before{content:'';position:absolute;inset:-4px;background:radial-gradient(circle at center,var(--accent-glow),transparent);border-radius:14px;opacity:0;transition:opacity .35s var(--ease);z-index:-1;filter:blur(12px)}
            .logo-wrap:hover{transform:translateY(-2px)}
            .logo-wrap:hover::before{opacity:1}
            .logo-badge{position:relative;padding:8px;border-radius:12px;background:linear-gradient(135deg, rgba(243,185,58,0.1), rgba(251,191,36,0.05));border:1px solid rgba(243,185,58,0.3);box-shadow:0 4px 14px rgba(0,0,0,0.6), inset 0 1px 0 rgba(255,255,255,0.1), 0 0 20px rgba(243,185,58,0.1);display:flex;align-items:center;justify-content:center;width:36px;height:36px;animation:logoGlow 3s ease-in-out infinite}
            @keyframes logoGlow{0%,100%{box-shadow:0 4px 14px rgba(0,0,0,0.6), inset 0 1px 0 rgba(255,255,255,0.1), 0 0 20px rgba(243,185,58,0.1)}50%{box-shadow:0 4px 14px rgba(0,0,0,0.6), inset 0 1px 0 rgba(255,255,255,0.1), 0 0 30px rgba(243,185,58,0.3)}}
            .logo-badge img{display:block;width:20px;height:20px;border-radius:6px;object-fit:cover;filter:brightness(1.1) drop-shadow(0 2px 4px rgba(0,0,0,0.5))}
            .logo-dot{position:absolute;top:-3px;right:-3px;width:10px;height:10px;background:#10b981;border-radius:999px;box-shadow:0 0 0 2px rgba(0,0,0,0.8), 0 0 10px rgba(16,185,129,0.5);animation:dotPulse 2000ms infinite;z-index:10}
            @keyframes dotPulse{0%{transform:scale(1);box-shadow:0 0 0 2px rgba(0,0,0,0.8),0 0 10px rgba(16,185,129,0.5)}50%{transform:scale(1.2);box-shadow:0 0 0 3px rgba(0,0,0,0.8),0 0 20px rgba(16,185,129,0.8)}100%{transform:scale(1);box-shadow:0 0 0 2px rgba(0,0,0,0.8),0 0 10px rgba(16,185,129,0.5)}}
            .logo-text{display:none}
            @media(min-width:480px){.logo-text{display:block}}
            .logo-title{font-size:15px;font-weight:800;line-height:1.2;background:linear-gradient(135deg,#fef3c7,var(--accent-strong),#fde68a);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;letter-spacing:.5px;filter:drop-shadow(0 0 10px var(--accent-glow))}
            .logo-sub{font-size:11px;opacity:.7;line-height:1.3;color:var(--muted-2);font-weight:500;letter-spacing:.3px}
            .spacer{flex:1;min-width:8px}
            .header-actions{display:flex;align-items:center;gap:8px;position:relative;z-index:2}
            .hbtn{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:36px;height:36px;padding:0 14px;border-radius:11px;border:1px solid rgba(243,185,58,0.15);background:linear-gradient(135deg, rgba(30,30,30,0.6), rgba(20,20,20,0.8));color:#e6eef0;cursor:pointer;transition:all .25s var(--ease);box-shadow:0 4px 12px rgba(0,0,0,0.5), inset 0 1px 0 rgba(255,255,255,0.05);-webkit-tap-highlight-color:transparent;font-weight:500;font-size:13px;position:relative;overflow:hidden}
            .hbtn::before{content:'';position:absolute;inset:0;background:linear-gradient(135deg,var(--accent-glow),transparent);opacity:0;transition:opacity .25s var(--ease);border-radius:11px;z-index:0}
            .hbtn>*{position:relative;z-index:1}
            .hbtn:hover{transform:translateY(-3px);box-shadow:0 8px 24px rgba(0,0,0,0.6), 0 0 30px rgba(243,185,58,0.2), inset 0 1px 0 rgba(255,255,255,0.1);background:linear-gradient(135deg, rgba(40,35,30,0.8), rgba(30,25,20,0.9));border-color:rgba(243,185,58,0.4)}
            .hbtn:hover::before{opacity:.3}
            .hbtn:active{transform:translateY(-1px)}
            .hbtn .icon{width:18px;height:18px;display:inline-block;flex:0 0 auto;opacity:.95;filter: drop-shadow(0 1px 2px rgba(0,0,0,0.3))}
            .badge{display:inline-flex;align-items:center;justify-content:center;min-width:18px;height:18px;padding:0 5px;border-radius:999px;background:var(--accent);color:#000;font-size:11px;font-weight:700;line-height:1}
            .divider{width:1px;height:14px;background:rgba(243,185,58,0.2);margin:0 6px}
            .dropdown{position:relative}
            .dropdown-panel{position:absolute;top:calc(100% + 10px);right:0;min-width:240px;border-radius:16px;overflow:hidden;border:1px solid rgba(243,185,58,0.2);backdrop-filter:blur(16px) saturate(120%);-webkit-backdrop-filter:blur(16px) saturate(120%);background:linear-gradient(135deg, rgba(15,15,15,0.98), rgba(20,18,15,0.98));box-shadow:0 20px 60px rgba(0,0,0,0.8), 0 0 40px rgba(243,185,58,0.1), inset 0 1px 0 rgba(255,255,255,0.05);display:none;transform-origin:top right;transition:opacity .2s var(--ease), transform .2s var(--ease);opacity:0;transform:translateY(-6px) scale(.98);z-index:100}
            .dropdown.open .dropdown-panel{display:block;opacity:1;transform:translateY(0) scale(1)}
            .dropdown-list{max-height:400px;overflow-y:auto}
            .dropdown-item{width:100%;display:block;text-align:left;padding:12px 16px;color:#e9eef0;background:transparent;border:none;cursor:pointer;font-size:14px;transition:all .2s var(--ease);position:relative}
            .dropdown-item::before{content:'';position:absolute;left:0;top:0;bottom:0;width:3px;background:linear-gradient(180deg,var(--accent),var(--accent-strong));opacity:0;transition:opacity .2s var(--ease)}
            .dropdown-item:hover{background:rgba(243,185,58,0.08);transform:translateX(4px);color:var(--accent-strong)}
            .dropdown-item:hover::before{opacity:1}
            .dropdown-head{padding:14px 16px;border-bottom:1px solid rgba(243,185,58,0.15);color:#eef4f6;background:linear-gradient(180deg, rgba(243,185,58,0.05), transparent)}
            .dropdown-head-title{font-weight:600;font-size:15px}
            .dropdown-muted{color:var(--muted);font-size:13px;margin-top:4px}

            /* small icon buttons for contact links */
            .hbtn.small{ padding:6px 8px; border-radius:10px; min-height:32px }
            .header-cta .hbtn i{ font-size:14px }
            /* Hide header Pay button if present */
            #toongaOpenNav{ display:none !important }
            /* Hide Search button if present */
            .header-actions .hbtn[title="Search"], .header-actions .hbtn[aria-label="Search"]{ display:none !important }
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

<!-- Page wrapper (offset by fixed header) -->
<div class="min-h-screen bg-black text-white flex" style="margin-top: var(--header-h);">
    <!-- Fixed Left Sidebar -->
    <div class="w-64 border-r p-4 fixed left-0 h-full overflow-y-auto"
         style="background-color:#000000; border-color:#262626; top: var(--header-h);">
        <div class="mb-6">
            <h2 class="text-base font-medium" style="color:#bd8624;">Refine Selection</h2>
        </div>
        
        <form method="GET" class="space-y-6">
            <div>
                <h3 class="text-white text-xs font-medium mb-3 uppercase tracking-wider">COLLECTION</h3>
                <div class="grid grid-cols-2 gap-2">
                    <label class="chip is-selected flex items-center justify-center px-2 py-2 rounded-md cursor-pointer text-xs font-medium min-h-[32px]">
                        <input type="checkbox" name="sub[]" value="" class="hidden" onclick="this.form.reset(); this.form.submit();">
                        <span class="mr-1 text-xs">🏺</span>
                        All
                    </label>
                    <label class="chip flex items-center justify-center px-2 py-2 rounded-md cursor-pointer text-xs min-h-[32px]">
                        <input type="checkbox" name="sub[]" value="wine" class="hidden">
                        <span class="mr-1 text-xs">🍷</span>
                        Wine
                    </label>
                    <label class="chip flex items-center justify-center px-2 py-2 rounded-md cursor-pointer text-xs min-h-[32px]">
                        <input type="checkbox" name="sub[]" value="whiskey" class="hidden">
                        <span class="mr-1 text-xs">🥃</span>
                        Whiskey
                    </label>
                    <label class="chip flex items-center justify-center px-2 py-2 rounded-md cursor-pointer text-xs min-h-[32px]">
                        <input type="checkbox" name="sub[]" value="vodka" class="hidden">
                        <span class="mr-1 text-xs">🍸</span>
                        Vodka
                    </label>
                    <label class="chip flex items-center justify-center px-2 py-2 rounded-md cursor-pointer text-xs min-h-[32px]">
                        <input type="checkbox" name="sub[]" value="champagne" class="hidden">
                        <span class="mr-1 text-xs">🍾</span>
                        Champag...
                    </label>
                    <label class="chip flex items-center justify-center px-2 py-2 rounded-md cursor-pointer text-xs min-h-[32px]">
                        <input type="checkbox" name="sub[]" value="rum" class="hidden">
                        <span class="mr-1 text-xs">🍹</span>
                        Rum
                    </label>
                    <label class="chip flex items-center justify-center px-2 py-2 rounded-md cursor-pointer text-xs min-h-[32px]">
                        <input type="checkbox" name="sub[]" value="gin" class="hidden">
                        <span class="mr-1 text-xs">🍸</span>
                        Gin
                    </label>
                </div>
            </div>

            <div>
                <h3 class="text-white text-xs font-medium mb-3 uppercase tracking-wider">PRICE RANGE (RWF)</h3>
                <div class="space-y-2">
                    <div class="flex justify-between text-xs text-gray-400 mb-1">
                        <span>Min</span>
                        <span>Max</span>
                    </div>
                    <div class="flex space-x-2">
                        <input type="number" name="min_price" value="{{ $filters['min_price'] ?? '' }}" placeholder="0" 
                               class="w-full px-2 py-1.5 rounded-md text-white text-xs placeholder-gray-400 focus:outline-none"
                               style="background-color:#000000; border:1px solid #2a2a2a;">
                        <input type="number" name="max_price" value="{{ $filters['max_price'] ?? '' }}" placeholder="500K" 
                               class="w-full px-2 py-1.5 rounded-md text-white text-xs placeholder-gray-400 focus:outline-none"
                               style="background-color:#000000; border:1px solid #2a2a2a;">
                    </div>
                </div>
            </div>

            <div>
                <h3 class="text-white text-xs font-medium mb-3 uppercase tracking-wider">BRANDS</h3>
                <div class="space-y-2">
                    <label class="flex items-center space-x-2 cursor-pointer">
                        <input type="checkbox" name="brand[]" value="moet" class="w-3 h-3 bg-black border border-gray-600 rounded-sm">
                        <span class="text-white text-xs">Moet & Chandon</span>
                    </label>
                    <label class="flex items-center space-x-2 cursor-pointer">
                        <input type="checkbox" name="brand[]" value="dom" class="w-3 h-3 bg-black border border-gray-600 rounded-sm">
                        <span class="text-white text-xs">Dom Pérignon</span>
                    </label>
                    <div class="text-gray-500 text-xs mt-2">localhost:5183</div>
                </div>
            </div>

            <button type="submit" class="w-full px-3 py-2 font-medium rounded-md transition-colors text-sm btn-primary">
                Apply Filters
            </button>
        </form>
    </div>

    <!-- Main Content Area -->
    <div class="flex-1 ml-64 bg-black">
        <!-- Old/first header fully removed -->

        <div class="p-6">
            @if (session('success'))
                <div class="fixed top-4 right-4 z-50 bg-green-600 text-white px-4 py-2 rounded-lg shadow-lg">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="fixed top-4 right-4 z-50 bg-red-600 text-white px-4 py-2 rounded-lg shadow-lg">
                    {{ session('error') }}
                </div>
            @endif

            @php
                $view = request('view','grid');
            @endphp
            @if($products->count() > 0)
                @php $activeDiscount = $activeDiscount ?? 0; @endphp
                @if($view === 'grid')
                <div class="grid grid-cols-5 xl:grid-cols-5 lg:grid-cols-4 md:grid-cols-3 sm:grid-cols-2 gap-4">
                    @foreach($products as $product)
                        @php
                            $price = (int) ($product->price ?? $product->amount ?? 0);
                            $hasDiscount = (int)$activeDiscount > 0;
                            $discounted = $hasDiscount ? max(0, $price - ($price * $activeDiscount) / 100) : $price;
                            $status = strtolower((string)($product->status ?? ''));
                            $isOut = $status === 'out of stock' || $status === 'out' || $status === 'soldout' || (isset($product->stock_quantity) && (int)$product->stock_quantity === 0);
                            $brand = $product->brand ?? $product->vendor_name ?? null;
                        @endphp
                        <div class="group">
                            <article class="card-lux relative flex flex-col overflow-hidden rounded-2xl border shadow-sm hover:shadow-lg transition-all duration-300 cursor-pointer select-none outline-none focus-visible:ring-2 focus-visible:ring-offset-0 {{ $isOut ? 'opacity-60' : '' }}"
                                     style="
                                        background-color:#000000;
                                        border-color: rgba(189,134,36,0.18);
                                        box-shadow: 0 4px 32px -6px rgba(0,0,0,0.55), 0 0 0 1px rgba(189,134,36,0.05);
                                        backdrop-filter: blur(10px) saturate(140%);
                                        -webkit-backdrop-filter: blur(10px) saturate(140%);
                                     "
                                     aria-label="Product: {{ $product->name }}{{ $isOut ? ' (Out of Stock)' : '' }}">
                                @if($hasDiscount)
                                    <div class="absolute top-2 right-2 z-10">
                                        <span class="inline-flex rounded-full px-2 py-0.5 text-[10px] font-medium" style="background:#bd8624; color:#0a0a0a; box-shadow: 0 2px 4px rgba(0,0,0,0.4)">-{{ $activeDiscount }}%</span>
                                    </div>
                                @endif

                                <div class="relative w-full h-36" style="background-color:#000000; background-image: radial-gradient(circle at 25% 25%, rgba(189,134,36,0.15) 0%, transparent 55%), radial-gradient(circle at 75% 75%, rgba(84,12,24,0.15) 0%, transparent 55%);">
                                    <img src="{{ $product->featured_image_url }}" alt="{{ $product->name }}" loading="lazy" class="h-full w-full object-contain object-center p-2 transition-transform duration-500 group-hover:scale-105"
                                         onerror="this.src='data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%22200%22 height=%22300%22><rect fill=%22%23000000%22 width=%22200%22 height=%22300%22/><text x=%2250%25%22 y=%2250%25%22 text-anchor=%22middle%22 fill=%22%239CA3AF%22 font-size=%2214%22>No Image</text></svg>'">
                                    @if($isOut)
                                        <div class="absolute inset-0 flex items-center justify-center bg-black/50 text-sm font-medium text-gray-200 backdrop-blur-sm">Out of Stock</div>
                                    @endif
                                    <div class="pointer-events-none absolute inset-0" style="background: linear-gradient(to top, rgba(0,0,0,0.35), rgba(0,0,0,0) 60%)"></div>
                                </div>

                                <div class="p-2 flex flex-col gap-2">
                                    <div class="flex items-center gap-2">
                                        <h3 class="truncate font-semibold text-[12px]" style="color:#f5f5f5" title="{{ $product->name }}">{{ $product->name }}</h3>
                                        @if($brand)
                                            <span class="h-1 w-1 rounded-full" style="background-color: rgba(189,134,36,0.55)"></span>
                                            <span class="truncate max-w-[70px] text-[11px]" style="color:#b5b5b5">{{ $brand }}</span>
                                        @endif
                                    </div>

                                    <div class="flex items-end gap-2">
                                        @if($hasDiscount)
                                            <span class="line-through text-xs" style="color:#3d3d3d">Rwf {{ number_format($price,0) }}</span>
                                        @endif
                                        <span class="font-bold text-[13px]" style="color:#bd8624;">
                                            Rwf {{ number_format($discounted, 0) }}
                                        </span>
                                    </div>

                                    @if(!empty($product->can_have_miles) && ($product->miles_reward ?? 0) > 0)
                                        <div class="text-[11px]" style="color:#b5b5b5">Est. Reward: {{ number_format($product->miles_reward) }} miles</div>
                                    @endif

                                    <div class="mt-1 flex gap-2">
                                        <form method="POST" action="{{ route('cart.add') }}" class="flex-1">
                                            @csrf
                                            <input type="hidden" name="product_id" value="{{ $product->id }}" />
                                            <input type="hidden" name="quantity" value="1" />
                                            <button type="submit" class="w-full inline-flex items-center justify-center gap-1 rounded-md border font-medium px-2 py-1 text-[11px] disabled:cursor-not-allowed disabled:opacity-40 btn-outline-primary"
                                                @if($isOut) disabled @endif>
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
                                                Cart
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('cart.buy') }}" class="flex-1">
                                            @csrf
                                            <input type="hidden" name="product_id" value="{{ $product->id }}" />
                                            <input type="hidden" name="quantity" value="1" />
                                            <button type="submit" class="w-full inline-flex items-center justify-center gap-1 rounded-md font-semibold px-2 py-1 text-[11px] disabled:cursor-not-allowed disabled:opacity-40 btn-primary"
                                                @if($isOut) disabled @endif>
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 6h15l-1.5 9H7.5L6 6z"/><circle cx="9" cy="20" r="1"/><circle cx="18" cy="20" r="1"/></svg>
                                                Buy
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
                @elseif($view === 'timeline')
                <div class="max-w-7xl mx-auto relative px-4 md:px-6">
                    <div class="timeline-line"></div>
                    <div class="flex flex-col gap-10 relative z-10">
                        @foreach($products as $i => $product)
                            @php
                                $isLeft = ($i % 2) === 0;
                                $brand = $product->brand ?? $product->vendor_name ?? '';
                                $img = $product->featured_image_url;
                            @endphp
                            <div class="relative">
                                <div class="grid grid-cols-[1fr_70px_1fr] md:grid-cols-[1fr_90px_1fr] items-center gap-4 md:gap-6">
                                    <div class="w-full flex items-center {{ $isLeft ? 'justify-end pr-2' : 'justify-start pl-2' }}">
                                        @if($isLeft)
                                            <div class="max-w-sm w-full">
                                                <div class="rounded-2xl border overflow-hidden"
                                                     style="background-color:#000000; border-color: rgba(189,134,36,0.25)">
                                                    <div class="h-36 bg-black/60 flex items-center justify-center">
                                                        <img src="{{ $img }}" alt="{{ $product->name }}" class="h-full w-full object-contain p-3"
                                                             onerror="this.src='data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%22200%22 height=%22160%22><rect fill=%22%23000000%22 width=%22200%22 height=%22160%22/><text x=%2250%25%22 y=%2250%25%22 text-anchor=%22middle%22 fill=%22%239CA3AF%22 font-size=%2212%22>No Image</text></svg>'" />
                                                    </div>
                                                    <div class="p-3">
                                                        <div class="flex items-center gap-2">
                                                            <h4 class="text-[13px] font-semibold text-white/95 truncate">{{ $product->name }}</h4>
                                                            @if($brand)
                                                                <span class="h-1 w-1 rounded-full" style="background-color: rgba(189,134,36,0.6)"></span>
                                                                <span class="text-[11px] text-gray-300 truncate max-w-[90px]">{{ $brand }}</span>
                                                            @endif
                                                        </div>
                                                        <div class="mt-1 text-[12px]" style="color:#bd8624;">Rwf {{ number_format((int) ($product->price ?? 0),0) }}</div>
                                                    </div>
                                                </div>
                                            </div>
                                        @else
                                            <div class="w-full max-w-sm cursor-default group">
                                                <div class="relative backdrop-blur-xl rounded-r-2xl p-4 border border-transparent transition-all duration-300 overflow-hidden"
                                                     style="background-color: rgba(0,0,0,0.55)">
                                                    <div class="relative z-10">
                                                        <h3 class="text-[14px] font-semibold text-white/95 truncate mb-1">{{ $product->name }}</h3>
                                                        @if($brand)
                                                            <div class="text-[11px] mb-2 font-medium uppercase" style="color:#bd8624">{{ $brand }}</div>
                                                        @endif
                                                        <p class="text-[12px] text-white/70 line-clamp-2">{{ $product->short_description ?? '' }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="relative flex items-center justify-center h-full">
                                        <div class="timeline-dot"></div>
                                    </div>
                                    <div class="w-full flex items-center justify-start pl-2">
                                        @if(!$isLeft)
                                            <div class="max-w-sm w-full">
                                                <div class="rounded-2xl border overflow-hidden"
                                                     style="background-color:#000000; border-color: rgba(189,134,36,0.25)">
                                                    <div class="h-36 bg-black/60 flex items-center justify-center">
                                                        <img src="{{ $img }}" alt="{{ $product->name }}" class="h-full w-full object-contain p-3"
                                                             onerror="this.src='data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%22200%22 height=%22160%22><rect fill=%22%23000000%22 width=%22200%22 height=%22160%22/><text x=%2250%25%22 y=%2250%25%22 text-anchor=%22middle%22 fill=%22%239CA3AF%22 font-size=%2212%22>No Image</text></svg>'" />
                                                    </div>
                                                    <div class="p-3">
                                                        <div class="flex items-center gap-2">
                                                            <h4 class="text-[13px] font-semibold text-white/95 truncate">{{ $product->name }}</h4>
                                                            @if($brand)
                                                                <span class="h-1 w-1 rounded-full" style="background-color: rgba(189,134,36,0.6)"></span>
                                                                <span class="text-[11px] text-gray-300 truncate max-w-[90px]">{{ $brand }}</span>
                                                            @endif
                                                        </div>
                                                        <div class="mt-1 text-[12px]" style="color:#bd8624;">Rwf {{ number_format((int) ($product->price ?? 0),0) }}</div>
                                                    </div>
                                                </div>
                                            </div>
                                        @else
                                            <div class="w-full max-w-sm cursor-default group">
                                                <div class="relative bg-[rgba(0,0,0,0.55)] backdrop-blur-xl rounded-l-2xl p-4 border border-transparent transition-all duration-300 overflow-hidden">
                                                    <div class="relative z-10">
                                                        <h3 class="text-[14px] font-semibold text-white/95 truncate mb-1">{{ $product->name }}</h3>
                                                        @if($brand)
                                                            <div class="text-[11px]" style="color:#bd8624">{{ $brand }}</div>
                                                        @endif
                                                        <p class="text-[12px] text-white/70 line-clamp-2">{{ $product->short_description ?? '' }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                @elseif($view === 'carousel')
                    <div class="text-center text-gray-400 py-10">Carousel view coming soon.</div>
                @endif
            @else
                <div class="text-center text-gray-400 py-20">
                    <h2 class="text-2xl font-bold mb-4">No products found</h2>
                    <p>Try adjusting your filters or search terms.</p>
                </div>
            @endif

            @if($products->hasPages())
                <div class="mt-8 flex justify-center">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" />
<style>
    :root{
        --primary:#bd8624;
        --primary-contrast:#0a0a0a;
        --bg:#000000; --bg-deep:#030305;
        --accent:#bd8624; --accent-strong:#d39a2c;
        --accent-glow: rgba(189,134,36,0.3);
        --muted:#8b93a0; --muted-2:#aeb6bd;
        --focus-color: rgba(189,134,36,0.14);
        --shadow-soft: 0 8px 26px rgba(0,0,0,0.6);
        --shadow-strong: 0 18px 50px rgba(0,0,0,0.7);
        --header-h: 44px; --header-h-lg: 52px;
        --radius: 10px; --ease: cubic-bezier(.2,.9,.25,1);
        --container-w: 1100px; --trans: 160ms var(--ease);
    }

    .site-header, .site-header *{ font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial; }
    .container{max-width:var(--container-w);margin:0 auto;padding:0 12px}

    /* Header sizing and layering */
    header.site-header{
      position:fixed;top:0;left:0;right:0;z-index:1000;width:100%;height:var(--header-h);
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
    .header-inner{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:8px 0;height:var(--header-h);position:relative;z-index:2}
    @media(min-width:640px){ .header-inner{height:var(--header-h-lg)} }

    .spacer{flex:1;min-width:8px}
    .header-actions{display:flex;align-items:center;gap:8px;position:relative;z-index:2}

    .logo-wrap{display:flex;align-items:center;gap:10px;padding:6px;border-radius:12px;transition:transform .35s var(--ease), filter .35s var(--ease);position:relative;z-index:2}
    .logo-wrap::before{content:'';position:absolute;inset:-4px;background:radial-gradient(circle at center,var(--accent-glow),transparent);border-radius:14px;opacity:0;transition:opacity .35s var(--ease);z-index:-1;filter:blur(12px)}
    .logo-wrap:hover{transform:translateY(-2px)}
    .logo-wrap:hover::before{opacity:1}
    .logo-badge{position:relative;padding:8px;border-radius:12px;background:linear-gradient(135deg, rgba(243,185,58,0.1), rgba(251,191,36,0.05));border:1px solid rgba(243,185,58,0.3);box-shadow:0 4px 14px rgba(0,0,0,0.6), inset 0 1px 0 rgba(255,255,255,0.1), 0 0 20px rgba(243,185,58,0.1);display:flex;align-items:center;justify-content:center;width:36px;height:36px;animation:logoGlow 3s ease-in-out infinite}
    @keyframes logoGlow{0%,100%{box-shadow:0 4px 14px rgba(0,0,0,0.6), inset 0 1px 0 rgba(255,255,255,0.1), 0 0 20px rgba(243,185,58,0.1)}50%{box-shadow:0 4px 14px rgba(0,0,0,0.6), inset 0 1px 0 rgba(255,255,255,0.1), 0 0 30px rgba(243,185,58,0.3)}}
    .logo-badge img{display:block;width:20px;height:20px;border-radius:6px;object-fit:cover;filter:brightness(1.1) drop-shadow(0 2px 4px rgba(0,0,0,0.5))}
    .logo-dot{position:absolute;top:-3px;right:-3px;width:10px;height:10px;background:#10b981;border-radius:999px;box-shadow:0 0 0 2px rgba(0,0,0,0.8), 0 0 10px rgba(16,185,129,0.5);animation:dotPulse 2000ms infinite;z-index:10}
    @keyframes dotPulse{0%{transform:scale(1); box-shadow:0 0 0 2px rgba(0,0,0,0.8), 0 0 10px rgba(16,185,129,0.5);}50%{transform:scale(1.2); box-shadow:0 0 0 3px rgba(0,0,0,0.8), 0 0 20px rgba(16,185,129,0.8);}100%{transform:scale(1); box-shadow:0 0 0 2px rgba(0,0,0,0.8), 0 0 10px rgba(16,185,129,0.5);}}
    .logo-text{display:none}
    @media(min-width:480px){ .logo-text{display:block} }
    .logo-title{font-size:15px;font-weight:800;line-height:1.2;background:linear-gradient(135deg,#fef3c7,var(--accent-strong),#fde68a);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;letter-spacing:.5px;filter:drop-shadow(0 0 10px var(--accent-glow))}
    .logo-sub{font-size:11px;opacity:.7;line-height:1.3;color:var(--muted-2);font-weight:500;letter-spacing:.3px}

    .hbtn{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:36px;height:36px;padding:0 14px;border-radius:11px;border:1px solid rgba(243,185,58,0.15);background:linear-gradient(135deg, rgba(30,30,30,0.6), rgba(20,20,20,0.8));color:#e6eef0;cursor:pointer;transition:all .25s var(--ease);box-shadow:0 4px 12px rgba(0,0,0,0.5), inset 0 1px 0 rgba(255,255,255,0.05);-webkit-tap-highlight-color:transparent;font-weight:500;font-size:13px;position:relative;overflow:hidden;z-index:1}
    .hbtn::before{content:'';position:absolute;inset:0;background:linear-gradient(135deg,var(--accent-glow),transparent);opacity:0;transition:opacity .25s var(--ease);border-radius:11px;z-index:0}
    .hbtn>*{position:relative;z-index:1}
    .hbtn:hover{transform:translateY(-3px);box-shadow:0 8px 24px rgba(0,0,0,0.6), 0 0 30px rgba(243,185,58,0.2), inset 0 1px 0 rgba(255,255,255,0.1);background:linear-gradient(135deg, rgba(40,35,30,0.8), rgba(30,25,20,0.9));border-color:rgba(243,185,58,0.4)}
    .hbtn:hover::before{opacity:.3}
    .hbtn:active{transform:translateY(-1px)}
    .hbtn .icon{width:18px;height:18px;display:inline-block;flex:0 0 auto;opacity:.95;filter: drop-shadow(0 1px 2px rgba(0,0,0,0.3))}

    /* Cart badge: always on top, not clipped */
    .cart-btn{ position:relative; }
    .cart-badge{
      position:absolute; top:-6px; right:-6px; min-width:16px; height:16px; padding:0 4px;
      border-radius:999px; background:#bd8624; color:#0b0b0b; font-size:10px;
      display:inline-flex; align-items:center; justify-content:center; font-weight:800; line-height:1;
      z-index: 2; pointer-events:none;
      box-shadow: 0 0 0 1px rgba(0,0,0,0.5), 0 6px 12px rgba(0,0,0,0.45);
    }

    .dropdown{position:relative}
    .dropdown-panel{position:absolute;top:calc(100% + 10px);right:0;min-width:240px;border-radius:16px;overflow:hidden;border:1px solid rgba(243,185,58,0.2);backdrop-filter: blur(16px) saturate(120%);-webkit-backdrop-filter: blur(16px) saturate(120%);background: linear-gradient(135deg, rgba(15,15,15,0.98), rgba(20,18,15,0.98));box-shadow:0 20px 60px rgba(0,0,0,0.8), 0 0 40px rgba(243,185,58,0.1), inset 0 1px 0 rgba(255,255,255,0.05);display:none;transform-origin: top right;transition: opacity .2s var(--ease), transform .2s var(--ease);opacity:0;transform: translateY(-6px) scale(.98);z-index: 1001}
    .dropdown.open .dropdown-panel{ display:block; opacity:1; transform: translateY(0) scale(1); }
    .dropdown-list{max-height:400px;overflow-y:auto}
    .dropdown-item{width:100%;display:block;text-align:left;padding:12px 16px;color:#e9eef0;background:transparent;border:none;cursor:pointer;font-size:14px;transition:all .2s var(--ease);position:relative}
    .dropdown-item::before{content:'';position:absolute;left:0;top:0;bottom:0;width:3px;background:linear-gradient(180deg,var(--accent),var(--accent-strong));opacity:0;transition:opacity .2s var(--ease)}
    .dropdown-item:hover{ background: rgba(243,185,58,0.08); transform: translateX(4px); color: var(--accent-strong) }
    .dropdown-item:hover::before{opacity:1}
    .dropdown-head{padding:14px 16px;border-bottom:1px solid rgba(243,185,58,0.15); color:#eef4f6; background: linear-gradient(180deg, rgba(243,185,58,0.05), transparent)}
    .dropdown-muted{color:var(--muted);font-size:13px;margin-top:4px}

    /* Force-hide any legacy/first header that may come from layouts.app */
    header:not(#site-header){ display:none !important; }

    .fixed { z-index: 30; }
    .overflow-y-auto::-webkit-scrollbar { width: 4px; }
    .overflow-y-auto::-webkit-scrollbar-track { background: #000000; }
    .overflow-y-auto::-webkit-scrollbar-thumb { background: #3a3a3a; border-radius: 2px; }
    .overflow-y-auto::-webkit-scrollbar-thumb:hover { background: #555; }

    input[type="checkbox"] {
        appearance: none;
        background-color: #000000;
        border: 1px solid #3a3a3a;
        border-radius: 0.125rem;
        display: inline-block;
        position: relative;
        cursor: pointer;
    }
    input[type="checkbox"]:checked {
        background-color: var(--primary);
        border-color: var(--primary);
    }
    input[type="checkbox"]:checked::after {
        content: '✓';
        font-size: 10px;
        color: var(--primary-contrast);
        position: absolute; top: 50%; left: 50%;
        transform: translate(-50%, -50%);
        font-weight: bold;
    }

    .chip{ background-color:#000000; color:#ffffff; border:1px solid #262626; }
    .chip:hover{ border-color:#3a3a3a; }
    .is-selected{ background-color: var(--primary) !important; color: var(--primary-contrast) !important; border-color: var(--primary) !important; }

    .line-clamp-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }

    .group:hover .group-hover\:scale-105 { transform: scale(1.05); }
    .card-lux:hover { transform: translateY(-6px) scale(1.02); }
    .card-lux:active { transform: scale(0.985); }
    .card-lux:focus { box-shadow: 0 0 0 2px #bd862455, 0 0 0 4px rgba(0,0,0,0.4); }

    .timeline-line {
        position: absolute; left: 50%; transform: translateX(-50%);
        height: 100%; width: 3px; border-radius: 2px;
        background: linear-gradient(180deg, #ff8a00, #e52e71, #9d50bb, #00c6ff, #ff8a00);
        background-size: 400% 400%; animation: gradientMove 8s ease infinite; z-index: 0;
    }
    @keyframes gradientMove { 0%{background-position:0% 50%} 50%{background-position:100% 50%} 100%{background-position:0% 50%} }
    .timeline-dot { width:14px; height:14px; border-radius:50%; background:white; box-shadow:0 0 10px #ffb300,0 0 20px #e52e71,0 0 30px #00c6ff; z-index:10; }

    .btn-primary{ background-color: var(--primary); color: var(--primary-contrast); box-shadow: 0 4px 18px -4px rgba(189,134,36,0.35); }
    .btn-primary:hover{ filter: brightness(1.12); }
    .btn-outline-primary{
        border-color: rgba(189,134,36,0.25);
        background: linear-gradient(135deg, rgba(189,134,36,0.12), rgba(189,134,36,0.04));
        color: var(--primary);
    }
    .btn-outline-primary:hover{
        background: linear-gradient(135deg, rgba(189,134,36,0.18), rgba(189,134,36,0.08));
    }

    .active-chip{ background-color: var(--primary); color: var(--primary-contrast); }

    button:hover { transform: translateY(-1px); box-shadow: 0 2px 4px rgba(0,0,0,0.2); }

    .pagination { display: flex; justify-content: center; gap: 0.5rem; }
    .pagination > * {
        padding: 0.5rem 1rem; background: #000000; border-radius: 0.375rem;
        color: #9CA3AF; text-decoration: none; border: 1px solid #262626;
        transition: all 0.2s; font-size: 0.875rem;
    }
    .pagination > *:hover { background: #000000; color: white; transform: translateY(-1px); border-color:#3a3a3a; }
    .pagination .active { background: var(--primary); color: var(--primary-contrast); border-color: var(--primary); }

    input:focus, select:focus, button:focus {
        outline: none; border-color: var(--primary) !important; box-shadow: 0 0 0 2px rgba(189,134,36,0.25);
    }

    @media (max-width: 1024px) {
        .ml-64 { margin-left: 0; }
        .fixed.left-0 { position: relative; width: 100%; height: auto; top: 0 !important; }
        .flex { flex-direction: column; }
    }
    @media (max-width: 768px) { .w-80 { width: 100%; } }

    * { transition-property: background-color, border-color, color, transform, box-shadow, opacity;
        transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1); transition-duration: 200ms; }

    .filter { filter: drop-shadow(0 25px 25px rgba(0,0,0,0.4)); }

    .badge{display:inline-flex;align-items:center;justify-content:center;min-width:18px;height:18px;padding:0 5px;border-radius:999px;background:var(--accent);color:#000;font-size:11px;font-weight:700;line-height:1}

    /* small icon buttons for contact links */
    .hbtn.small{ padding:6px 8px; border-radius:10px; min-height:32px }
    .header-cta .hbtn i{ font-size:14px }
    /* Hide header Pay button if present */
    #toongaOpenNav{ display:none !important }
    /* Hide Search button to mirror homepage */
    .header-actions .hbtn[title="Search"], .header-actions .hbtn[aria-label="Search"]{ display:none !important }
</style>
@endpush

@push('scripts')
<script>
  // Header interactions (dropdowns, scroll state, categories)
  (function(){
    const SCROLL_THRESHOLD = 10;
    const dropdowns = document.querySelectorAll('[data-dropdown]');
    const elHeader = document.getElementById('site-header');
    const elCatDropdown = document.getElementById('cat-dropdown');
    const elCatToggle = document.getElementById('cat-toggle');
    const elRewardsDropdown = document.getElementById('rewards-dropdown');
    const elRewardsToggle = document.getElementById('rewards-toggle');
    const elRewardsBadge = document.getElementById('rewards-badge');
    const elRewardsClose = document.getElementById('rewards-close');
    const elCatItems = document.getElementById('cat-items');
    const elUserDropdown = document.getElementById('user-dropdown');
    const elUserToggle = document.getElementById('user-toggle');
    const logoLink = document.querySelector('a.logo-wrap');
    if (logoLink) { logoLink.setAttribute('href','/'); logoLink.setAttribute('title','Toonga - Save While Spending'); }

    function openDropdown(el, open){
      if(!el) return;
      dropdowns.forEach(d => { if(d !== el) d.classList.remove('open'); });
      el.classList.toggle('open', open);
      const btn = el.querySelector('button[aria-haspopup]');
      const panel = el.querySelector('.dropdown-panel');
      if(btn) btn.setAttribute('aria-expanded', String(open));
      if(panel) panel.setAttribute('aria-hidden', String(!open));
    }

    document.addEventListener('click', (e)=>{
      const t = e.target;
      if(!(t instanceof Element)) return;
      const wrap = t.closest('[data-dropdown]');
      dropdowns.forEach(d => { if(d !== wrap) d.classList.remove('open'); });
    });

    document.addEventListener('keydown', (e)=>{
      if(e.key === 'Escape'){ dropdowns.forEach(d => d.classList.remove('open')); }
    });

    elCatToggle?.addEventListener('click', (e)=>{
      e.stopPropagation();
      const willOpen = !elCatDropdown?.classList.contains('open');
      openDropdown(elCatDropdown, willOpen);
    });

    elRewardsToggle?.addEventListener('click', (e)=>{
      e.stopPropagation();
      const willOpen = !elRewardsDropdown?.classList.contains('open');
      openDropdown(elRewardsDropdown, willOpen);
    });

    elRewardsClose?.addEventListener('click', ()=>{
      openDropdown(elRewardsDropdown, false);
    });

    elUserToggle?.addEventListener('click', (e)=>{
      e.stopPropagation();
      const willOpen = !elUserDropdown?.classList.contains('open');
      openDropdown(elUserDropdown, willOpen);
    });

    async function loadCategories(){
      try{
        const res = await fetch('/api/categories', { headers: { 'Accept':'application/json' }});
        const data = await res.json();
        const cats = Array.isArray(data) ? data : (data?.data || []);
        if(!elCatItems) return;
        elCatItems.innerHTML = '';
        cats.filter(c => c && (typeof c.is_active === 'undefined' || c.is_active)).forEach(c => {
          const slug = (c.slug || String(c.name||'').toLowerCase().replace(/\s+/g,'-'));
          const a = document.createElement('a');
          a.className = 'dropdown-item';
          a.href = slug === 'nightlife' ? '/reels' : ('/categories/' + slug);
          a.setAttribute('data-cat', slug);
          a.textContent = c.name || slug;
          a.addEventListener('click', ()=>{
            const label = document.getElementById('cat-label');
            if(label) label.textContent = c.name || slug;
            openDropdown(elCatDropdown, false);
          });
          elCatItems.appendChild(a);
        });
        const label = document.getElementById('cat-label');
        if(label && !label.textContent.trim() && cats.length){
          label.textContent = cats[0]?.name || label.textContent;
        }
      } catch(e){
        console.warn('Failed to load categories', e);
      }
    }

    loadCategories();

    const setRewardsCount = (n)=>{
      if(!elRewardsBadge) return;
      if(n > 0){
        elRewardsBadge.style.display = 'flex';
        elRewardsBadge.textContent = String(Math.min(9, n));
      } else {
        elRewardsBadge.style.display = 'none';
      }
    };
    setRewardsCount(0);

    const syncScrollState = ()=>{
      const next = window.scrollY > SCROLL_THRESHOLD;
      elHeader?.classList.toggle('scrolled', next);
    };
    window.addEventListener('scroll', syncScrollState, { passive:true });
    syncScrollState();
  })();

  // Existing page JS
  document.addEventListener('DOMContentLoaded', function() {
      setTimeout(() => {
          const messages = document.querySelectorAll('.fixed.top-4.right-4');
          messages.forEach(msg => {
              msg.style.opacity = '0';
              msg.style.transform = 'translateX(100%)';
              setTimeout(() => msg.remove(), 300);
          });
      }, 4000);

      document.querySelectorAll('label').forEach(btn => {
          if (btn.querySelector('input[name="sub[]"]')) {
              btn.addEventListener('click', function() {
                  document.querySelectorAll('label').forEach(b => {
                      if (b.querySelector('input[name="sub[]"]')) {
                          b.classList.remove('is-selected');
                      }
                  });
                  this.classList.add('is-selected');
              });
          }
      });

      document.querySelectorAll('form button[type="submit"]').forEach(btn => {
          btn.addEventListener('click', function() {
              this.classList.add('opacity-70', 'pointer-events-none');
              const originalContent = this.innerHTML;
              this.innerHTML = '<svg class="w-3 h-3 animate-spin mx-auto" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>';
              setTimeout(() => {
                  this.innerHTML = originalContent;
                  this.classList.remove('opacity-70', 'pointer-events-none');
              }, 1500);
          });
      });

      document.querySelectorAll('img').forEach(img => {
          img.addEventListener('error', function() {
              this.src = 'data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" width="180" height="240" viewBox="0 0 180 240"><rect width="180" height="240" fill="%23000000"/><text x="90" y="120" font-family="Arial" font-size="12" fill="%239CA3AF" text-anchor="middle" dy=".3em">No Image</text></svg>';
          });
      });
  });
</script>
@endpush


