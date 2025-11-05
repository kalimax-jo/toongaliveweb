@extends('layouts.app')

@section('content')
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

    $activeCategoryName = 'Browse';
    if (isset($category)) {
        if (is_object($category) && isset($category->name)) {
            $activeCategoryName = (string) $category->name;
        } elseif (is_array($category) && isset($category['name'])) {
            $activeCategoryName = (string) $category['name'];
        }
    }
    $activeCategorySlug = \Illuminate\Support\Str::slug($activeCategoryName, '-');
@endphp

<div class="mobile-topbar" role="banner">
  <div class="container mtb-inner">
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
    @guest
      <a href="/login" class="mtb-btn" aria-label="Account">
        <i class="fas fa-user"></i>
      </a>
    @else
      <a href="/profile" class="mtb-avatar" aria-label="Account">
        <span class="mtb-initial">{{ strtoupper(substr(auth()->user()->name ?? 'U',0,1)) }}</span>
      </a>
    @endguest
  </div>
</div>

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
      <div id="cat-dropdown" class="dropdown" data-dropdown>
        <button id="cat-toggle" class="hbtn" aria-haspopup="menu" aria-expanded="false">
          <span id="cat-label" style="max-width:120px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">{{ $activeCategoryName }}</span>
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

      <div class="header-cta" style="display:flex;align-items:center;gap:8px;margin:0 8px;">
        <a class="hbtn small" href="mailto:support@toonga.rw" title="Email" aria-label="Email"><i class="fa-solid fa-envelope"></i></a>
        <a class="hbtn small" href="tel:+250788000000" title="Call" aria-label="Call"><i class="fa-solid fa-phone"></i></a>
        <a class="hbtn small" href="#" title="App Store" aria-label="App Store"><i class="fa-brands fa-apple"></i></a>
        <a class="hbtn small" href="#" title="Google Play" aria-label="Google Play"><i class="fa-brands fa-google-play"></i></a>
      </div>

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
              <form id="logout-form" method="POST" action="{{ route('logout') }}">@csrf
                <button type="submit" class="dropdown-item">Logout</button>
              </form>
            </div>
          </div>
        </div>
      @endguest
    </nav>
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
        <table class="cart-table min-w-full">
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
                <td class="px-4 py-3" data-label="Item">
                  <div class="flex items-center gap-3">
                    <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="w-12 h-12 rounded object-cover border" style="border-color:#262626"
                      onerror="this.src='data:image/svg+xml,<svg xmlns=&quot;http://www.w3.org/2000/svg&quot; width=&quot;48&quot; height=&quot;48&quot;><rect width=&quot;48&quot; height=&quot;48&quot; fill=&quot;%23000000&quot;/><text x=&quot;50%&quot; y=&quot;50%&quot; dy=&quot;.35em&quot; text-anchor=&quot;middle&quot; fill=&quot;%239CA3AF&quot; font-size=&quot;8&quot;>No Image</text></svg>'">
                    <div>
                      <div class="font-medium" style="color:#f3f4f6">{{ $item['name'] }}</div>
                    </div>
                  </div>
                </td>
                <td class="px-4 py-3 text-right" data-label="Price" style="color:#d1d5db">RWF {{ number_format($item['price'], 0) }}</td>
                <td class="px-4 py-3 text-right" data-label="Qty" style="color:#d1d5db">{{ $item['quantity'] }}</td>
                <td class="px-4 py-3 text-right" data-label="Subtotal" style="color:#bd8624">RWF {{ number_format($item['subtotal'], 0) }}</td>
              </tr>
            @endforeach
          </tbody>
          <tfoot style="background:#0a0a0a; border-top:1px solid #262626;">
            <tr>
              <td class="px-4 py-3" colspan="3" data-label="Actions">
                <form method="POST" action="{{ route('cart.clear') }}">
                  @csrf
                  <button type="submit" class="hbtn" style="padding:8px 12px">
                    Clear cart
                  </button>
                </form>
              </td>
              <td class="px-4 py-3 text-right text-lg font-semibold" data-label="Total" style="color:#bd8624">Total: RWF {{ number_format($cart['total'], 0) }}</td>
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

<nav class="app-bottom-nav" role="navigation" aria-label="App Navigation">
  <a href="/" class="bn-item" data-nav="home" aria-label="Home">
    <svg class="ico" viewBox="0 0 24 24" fill="currentColor"><path d="M12 3l9 8h-3v9h-5v-6h-2v6H6v-9H3l9-8z"/></svg>
    <span>Home</span>
  </a>
  <a href="#" id="toongaOpenNavBottom" class="bn-item" data-nav="pay" aria-label="Pay with Toonga">
    <img src="/image/logo.png" alt="Toonga" class="ico" style="border-radius:6px"/>
    <span>Pay</span>
  </a>
  <a href="{{ route('cart.index') }}" class="bn-item active" data-nav="cart" aria-label="Cart">
    <svg class="ico" viewBox="0 0 24 24" fill="currentColor"><path d="M7 18c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zm10 0c-1.1 0-1.99.9-1.99 2S15.9 22 17 22s2-.9 2-2-.9-2-2-2zM7.17 14h9.66c.75 0 1.41-.41 1.75-1.03l3.58-6.49A1 1 0 0018.89 5H6.21l-.94-2H2v2h2l3.6 7.59-1.35 2.44A2 2 0 006 17h12v-2H7.42a.25.25 0 01-.25-.25c0-.04.01-.08.03-.11L7.17 14z"/></svg>
    <span>Cart</span>
    @if($cartCount > 0)
      <span class="bn-count" aria-hidden="true">{{ min($cartCount, 99) }}</span>
    @endif
  </a>
  @guest
    <a href="/login" class="bn-item" data-nav="account" aria-label="Account">
      <svg class="ico" viewBox="0 0 24 24" fill="currentColor"><path d="M12 12c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm0 2c-3.31 0-10 1.66-10 5v3h20v-3c0-3.34-6.69-5-10-5z"/></svg>
      <span>Account</span>
    </a>
  @else
    <a href="/profile" class="bn-item" data-nav="account" aria-label="Account">
      <svg class="ico" viewBox="0 0 24 24" fill="currentColor"><path d="M12 12c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm0 2c-3.31 0-10 1.66-10 5v3h20v-3c0-3.34-6.69-5-10-5z"/></svg>
      <span>Account</span>
    </a>
  @endguest
</nav>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" />
<style>
  :root{
    --bg: #000000;
    --bg-deep: #030305;
    --glass: rgba(255,255,255,0.03);
    --accent: #f3b93a;
    --accent-strong: #fbbf24;
    --accent-glow: rgba(243,185,58,0.3);
    --muted: #8b93a0;
    --muted-2: #aeb6bd;
    --focus-color: rgba(243,185,58,0.14);
    --shadow-soft: 0 8px 26px rgba(0,0,0,0.6);
    --shadow-strong: 0 18px 50px rgba(0,0,0,0.7);
    --header-h: 48px;
    --radius: 12px;
    --ease: cubic-bezier(.2,.9,.25,1);
    --container-w: 1100px;
    --trans: 200ms var(--ease);
    --bottom-nav-h: 64px;
  }

  body{
    background: var(--bg);
    color:#e8eef1;
    font-family: 'Plus Jakarta Sans', 'Inter', system-ui, -apple-system, "Segoe UI", sans-serif;
  }

  .container{max-width:var(--container-w);margin:0 auto;padding:0 20px}
  .spacer{flex:1;min-width:8px}

  .mobile-topbar{
    display:none;
    position:sticky;top:0;z-index:65;
    height:56px;
    background: linear-gradient(135deg, rgba(10,10,10,0.92) 0%, rgba(20,15,10,0.95) 50%, rgba(15,10,5,0.92) 100%);
    border-bottom: 1px solid rgba(243,185,58,0.18);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
  }
  .mtb-inner{display:flex;align-items:center;gap:10px;height:56px}
  .mtb-btn,
  .mtb-avatar{
    display:inline-flex;align-items:center;justify-content:center;
    width:36px;height:36px;border-radius:10px;
    background: rgba(255,255,255,0.06);
    border:1px solid rgba(243,185,58,0.18);
    color:#e8eef1;
  }
  .mtb-btn i{font-size:16px}
  .mtb-avatar{color:inherit}
  .mtb-initial{
    color:#111;
    background: linear-gradient(135deg, #fde68a, #fbbf24);
    width:28px;height:28px;border-radius:8px;
    display:flex;align-items:center;justify-content:center;
    font-size:13px;font-weight:900;
  }

  .site-header{
    position:fixed;top:0;left:0;right:0;
    z-index:70;width:100%;height:var(--header-h);
    transition:all .35s var(--ease);
    background: linear-gradient(135deg, rgba(10,10,10,0.85) 0%, rgba(20,15,10,0.9) 50%, rgba(15,10,5,0.85) 100%);
    border-bottom:2px solid transparent;
    backdrop-filter: blur(20px) saturate(120%);
    -webkit-backdrop-filter: blur(20px) saturate(120%);
    overflow:visible;
  }
  .site-header::before{
    content:'';position:absolute;bottom:-2px;left:-100%;width:300%;height:2px;
    background:linear-gradient(90deg,transparent 0%,var(--accent) 25%,var(--accent-strong) 50%,var(--accent) 75%,transparent 100%);
    animation:borderFlow 8s linear infinite;opacity:.6;z-index:1;
  }
  @keyframes borderFlow{0%{left:-100%}100%{left:100%}}
  .site-header::after{
    content:'';position:absolute;top:50%;left:20%;width:150px;height:150px;
    background: radial-gradient(circle, var(--accent-glow) 0%, transparent 70%);
    border-radius:50%;animation:orbFloat 15s ease-in-out infinite;
    pointer-events:none;filter:blur(40px);opacity:.3;transform:translateY(-50%);z-index:0;
  }
  @keyframes orbFloat{0%,100%{transform:translate(0,-50%) scale(1)}33%{transform:translate(30px,calc(-50% + 10px)) scale(1.1)}66%{transform:translate(-20px,calc(-50% - 5px)) scale(.9)}}
  .site-header.scrolled{
    background: linear-gradient(135deg, rgba(5,5,5,0.98) 0%, rgba(15,10,8,0.98) 50%, rgba(10,8,5,0.98) 100%);
    box-shadow: 0 10px 40px rgba(243,185,58,0.1), 0 20px 60px rgba(0,0,0,0.9);
    border-bottom-color: rgba(243,185,58,0.2);
  }
  .header-inner{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:8px 0;position:relative;height:100%;z-index:2}
  .header-actions{display:flex;align-items:center;gap:8px;position:relative;z-index:2}

  .logo-wrap{display:flex;align-items:center;gap:10px;padding:6px;border-radius:12px;transition:transform .35s var(--ease), filter .35s var(--ease);position:relative;z-index:2}
  .logo-wrap::before{content:'';position:absolute;inset:-4px;background:radial-gradient(circle at center,var(--accent-glow),transparent);border-radius:14px;opacity:0;transition:opacity .35s var(--ease);z-index:-1;filter:blur(12px)}
  .logo-wrap:hover{transform:translateY(-2px)}
  .logo-wrap:hover::before{opacity:1}
  .logo-badge{position:relative;padding:8px;border-radius:12px;background:linear-gradient(135deg, rgba(243,185,58,0.1), rgba(251,191,36,0.05));border: 1px solid rgba(243,185,58,0.3);box-shadow:0 4px 14px rgba(0,0,0,0.6), inset 0 1px 0 rgba(255,255,255,0.1), 0 0 20px rgba(243,185,58,0.1);display:flex;align-items:center;justify-content:center;width:36px;height:36px;animation:logoGlow 3s ease-in-out infinite}
  @keyframes logoGlow{0%,100%{box-shadow:0 4px 14px rgba(0,0,0,0.6), inset 0 1px 0 rgba(255,255,255,0.1), 0 0 20px rgba(243,185,58,0.1)}50%{box-shadow:0 4px 14px rgba(0,0,0,0.6), inset 0 1px 0 rgba(255,255,255,0.1), 0 0 30px rgba(243,185,58,0.3)}}
  .logo-badge img{display:block;width:20px;height:20px;border-radius:6px;object-fit:cover;filter:brightness(1.1) drop-shadow(0 2px 4px rgba(0,0,0,0.5))}
  .logo-dot{position:absolute;top:-3px;right:-3px;width:10px;height:10px;background:#10b981;border-radius:999px;box-shadow:0 0 0 2px rgba(0,0,0,0.8), 0 0 10px rgba(16,185,129,0.5);animation:dotPulse 2000ms infinite;z-index:10}
  @keyframes dotPulse{0%{transform:scale(1); box-shadow:0 0 0 2px rgba(0,0,0,0.8), 0 0 10px rgba(16,185,129,0.5);}50%{transform:scale(1.2); box-shadow:0 0 0 3px rgba(0,0,0,0.8), 0 0 20px rgba(16,185,129,0.8);}100%{transform:scale(1); box-shadow:0 0 0 2px rgba(0,0,0,0.8), 0 0 10px rgba(16,185,129,0.5);}}
  .logo-text{display:none}
  @media(min-width:480px){ .logo-text{display:block} }
  .logo-title{font-size:15px;font-weight:800;line-height:1.2;background: linear-gradient(135deg, #fef3c7, var(--accent-strong), #fde68a);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;letter-spacing:0.5px;filter: drop-shadow(0 0 10px var(--accent-glow))}
  .logo-sub{font-size:11px;opacity:.7;line-height:1.3;color:var(--muted-2);font-weight:500;letter-spacing: 0.3px;}

  .hbtn{
    display:inline-flex;align-items:center;justify-content:center;gap:8px;
    min-height:36px;height:36px;padding:0 14px;
    border-radius:11px;
    border:1px solid rgba(243,185,58,0.15);
    background: linear-gradient(135deg, rgba(30,30,30,0.6), rgba(20,20,20,0.8));
    color:#e6eef0;cursor:pointer;transition:all .25s var(--ease);
    box-shadow: 0 4px 12px rgba(0,0,0,0.5), inset 0 1px 0 rgba(255,255,255,0.05);
    font-weight:500;font-size:13px;position:relative;overflow:hidden;
    -webkit-tap-highlight-color:transparent;
  }
  .hbtn::before{content:'';position:absolute;inset:0;background: linear-gradient(135deg, var(--accent-glow), transparent);opacity:0;transition: opacity .25s var(--ease);border-radius:11px;z-index:0}
  .hbtn>*{position:relative;z-index:1}
  .hbtn:hover{
    transform: translateY(-3px);
    box-shadow: 0 8px 24px rgba(0,0,0,0.6), 0 0 30px rgba(243,185,58,0.2), inset 0 1px 0 rgba(255,255,255,0.1);
    background: linear-gradient(135deg, rgba(40,35,30,0.8), rgba(30,25,20,0.9));
    border-color: rgba(243,185,58,0.4);
  }
  .hbtn:hover::before{opacity:0.3}
  .hbtn:active{transform:translateY(-1px)}
  .hbtn.small{padding:6px 8px;border-radius:10px;min-height:32px}
  .header-cta .hbtn i{font-size:14px}
  .icon{width:18px;height:18px;display:inline-block;flex:0 0 auto;opacity:.95;filter: drop-shadow(0 1px 2px rgba(0,0,0,0.3))}

  .badge{
    display:inline-flex;align-items:center;justify-content:center;
    min-width:18px;height:18px;padding:0 5px;border-radius:999px;
    background:var(--accent);color:#000;font-size:11px;font-weight:700;line-height:1;
  }
  .badge-count{
    position:absolute;top:-12px;right:-14px;min-width:18px;height:18px;padding:0 6px;
    background:var(--accent-strong);color:#111;border-radius:999px;font-size:11px;font-weight:700;line-height:1;
    box-shadow:0 6px 16px rgba(0,0,0,0.45);display:flex;align-items:center;justify-content:center;
  }

  .dropdown{position:relative}
  .dropdown-panel{
    position:absolute;top:calc(100% + 10px);right:0;min-width:240px;border-radius:16px;overflow:hidden;
    border:1px solid rgba(243,185,58,0.2);
    backdrop-filter: blur(16px) saturate(120%);
    -webkit-backdrop-filter: blur(16px) saturate(120%);
    background: linear-gradient(135deg, rgba(15,15,15,0.98), rgba(20,18,15,0.98));
    box-shadow: 0 20px 60px rgba(0,0,0,0.8), 0 0 40px rgba(243,185,58,0.1), inset 0 1px 0 rgba(255,255,255,0.05);
    display:none;transform-origin: top right;transition: opacity .2s var(--ease), transform .2s var(--ease);
    opacity:0;transform: translateY(-6px) scale(.98);z-index:100;
  }
  .dropdown.open .dropdown-panel{display:block;opacity:1;transform: translateY(0) scale(1);}
  .dropdown-head{padding:14px 16px;border-bottom:1px solid rgba(243,185,58,0.15);color:#eef4f6;background: linear-gradient(180deg, rgba(243,185,58,0.05), transparent);}
  .dropdown-head-title{font-weight:600;font-size:15px;}
  .dropdown-muted{color:var(--muted);font-size:13px;margin-top:4px}
  .dropdown-item{
    width:100%;display:block;text-align:left;padding:12px 16px;color:#e9eef0;background:transparent;border:none;cursor:pointer;font-size:14px;transition:all .2s var(--ease);position:relative;
  }
  .dropdown-item:hover{background: rgba(243,185,58,0.08);transform: translateX(4px);color: var(--accent-strong);}

  .app-bottom-nav{
    display:none;
    position:fixed;left:0;right:0;bottom:0;
    height:var(--bottom-nav-h);
    background: rgba(10,10,10,0.96);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    border-top: 1px solid rgba(243,185,58,0.18);
    z-index: 60;
    padding-bottom: env(safe-area-inset-bottom, 0px);
  }
  .app-bottom-nav .bn-item{
    flex:1;display:flex;flex-direction:column;align-items:center;justify-content:center;
    color:#e8eef1;text-decoration:none;font-size:11px;gap:4px;position:relative;
  }
  .app-bottom-nav .bn-item .ico{width:22px;height:22px;display:block}
  .app-bottom-nav .bn-item.active,
  .app-bottom-nav .bn-item:focus{color:#fbbf24}
  .bn-count{
    position:absolute;top:6px;right:18px;min-width:18px;height:18px;padding:0 6px;border-radius:999px;
    background:var(--accent-strong);color:#111;font-size:11px;font-weight:700;line-height:1;display:flex;align-items:center;justify-content:center;box-shadow:0 6px 16px rgba(0,0,0,0.45);
  }

  .btn-primary{
    background: linear-gradient(180deg, var(--accent), var(--accent-strong));
    color:#050505;
    box-shadow: 0 4px 18px -4px rgba(243,185,58,0.35);
    border:none;
  }
  .btn-primary:hover{filter:brightness(1.08)}

  .cart-table{width:100%;border-collapse:separate;border-spacing:0}
  .cart-table thead th{font-family:'Plus Jakarta Sans',sans-serif;font-weight:600;letter-spacing:0.02em}
  .cart-table tbody td{font-family:'Plus Jakarta Sans',sans-serif}

  header:not(#site-header){display:none !important;}

  @media (max-width:640px){
    :root{ --container-w: 100%; --header-h: 56px; --bottom-nav-h: calc(64px + env(safe-area-inset-bottom, 0px)); }
    .container{padding:0 14px}
    header.site-header{display:none;}
    .mobile-topbar{display:block;}
    body{padding-top:0;padding-bottom:calc(var(--bottom-nav-h) + 12px);}
    .app-bottom-nav{display:flex;align-items:center;}
    .header-actions .hbtn{padding:6px 8px;gap:6px}
    .header-actions .hbtn span{display:none}
    #toongaOpenNav{display:none !important}

    .cart-table thead{display:none}
    .cart-table tbody,
    .cart-table tr,
    .cart-table td{display:block;width:100%}
    .cart-table tr{
      padding:14px 16px;
      border:1px solid rgba(243,185,58,0.15);
      border-radius:16px;
      margin-bottom:12px;
      background: rgba(10,10,10,0.75);
      box-shadow:0 12px 32px rgba(0,0,0,0.35);
    }
    .cart-table tbody td{
      padding:8px 0 !important;
      text-align:right;
      border-bottom:none !important;
      position:relative;
    }
    .cart-table tbody td::before{
      content:attr(data-label);
      position:absolute;
      left:0;
      text-align:left;
      color:var(--muted-2);
      font-weight:600;
      font-size:12px;
      text-transform:uppercase;
      letter-spacing:0.05em;
    }
    .cart-table tbody td:first-child{
      padding-top:0;
      text-align:left;
    }
    .cart-table tbody td:first-child::before{display:none}
    .cart-table tbody td:last-child{
      font-size:15px;
      font-weight:600;
    }
    .cart-table tfoot tr{
      display:flex;
      flex-direction:column;
      gap:12px;
      padding:16px;
      border:1px solid rgba(243,185,58,0.15);
      border-radius:18px;
      margin-top:8px;
      background:rgba(10,10,10,0.8);
    }
    .cart-table tfoot td{
      display:block;
      text-align:right !important;
      padding:0 !important;
    }
    .cart-table tfoot td:first-child{
      order:2;
      text-align:left !important;
    }
    .cart-table tfoot td:last-child{
      font-size:16px;
    }
    .cart-table img{
      width:48px;height:48px;
    }
    .mt-6.flex.justify-end{
      flex-direction:column;
      align-items:stretch;
      gap:12px;
    }
    .mt-6.flex.justify-end form{
      width:100%;
    }
    .mt-6.flex.justify-end button{
      width:100%;
    }
  }

  @media (max-width:480px){
    .header-inner{padding:4px 6px}
    .logo-text{display:none}
    .hbtn span:not(.badge){display:none}
  }
</style>
@endpush

@push('scripts')
<script>
  (function(){
    const SCROLL_THRESHOLD = 10;
    let scrolled = false;
    let selectedCategory = '{{ $activeCategorySlug ?: 'beverage' }}';
    let cartCount = {{ $cartCount }};
    window.__cartCount = cartCount;

    const elHeader = document.getElementById('site-header');
    const elCatDropdown = document.getElementById('cat-dropdown');
    const elCatToggle = document.getElementById('cat-toggle');
    const elCatLabel = document.getElementById('cat-label');
    const elCatItems = document.getElementById('cat-items');
    const elRewardsDropdown = document.getElementById('rewards-dropdown');
    const elRewardsToggle = document.getElementById('rewards-toggle');
    const elRewardsBadge = document.getElementById('rewards-badge');
    const elRewardsClose = document.getElementById('rewards-close');
    const elUserDropdown = document.getElementById('user-dropdown');
    const elUserToggle = document.getElementById('user-toggle');

    function updateCartBadges(count){
      const display = Math.min(Math.max(Number(count) || 0, 0), 99);
      window.__cartCount = display;
      if (document.body) {
        document.body.dataset.cartCount = String(display);
      }
      const desktopBtn = document.querySelector('.hbtn.cart-link');
      if (desktopBtn) {
        let badge = desktopBtn.querySelector('.badge-count');
        if (display > 0) {
          if (!badge) {
            badge = document.createElement('span');
            badge.className = 'badge-count';
            desktopBtn.appendChild(badge);
          }
          badge.textContent = display;
        } else if (badge) {
          badge.remove();
        }
      }
      const mobileBtn = document.querySelector('.app-bottom-nav .bn-item[data-nav="cart"]');
      if (mobileBtn) {
        let badge = mobileBtn.querySelector('.bn-count');
        if (display > 0) {
          if (!badge) {
            badge = document.createElement('span');
            badge.className = 'bn-count';
            badge.setAttribute('aria-hidden','true');
            mobileBtn.appendChild(badge);
          }
          badge.textContent = display;
        } else if (badge) {
          badge.remove();
        }
      }
    }
    updateCartBadges(cartCount);

    function openDropdown(el, open){
      if(!el) return;
      el.classList.toggle('open', open);
      const btn = el.querySelector('button[aria-haspopup]');
      const panel = el.querySelector('.dropdown-panel');
      if(btn) btn.setAttribute('aria-expanded', String(open));
      if(panel) panel.setAttribute('aria-hidden', String(!open));
    }

    document.addEventListener('click', (e)=>{
      const target = e.target;
      if(!(target instanceof Element)) return;
      const wrap = target.closest('[data-dropdown]');
      [elCatDropdown, elRewardsDropdown, elUserDropdown].forEach(drop=>{
        if(drop && drop !== wrap){ drop.classList.remove('open'); }
      });
    });

    document.addEventListener('keydown', (e)=>{
      if(e.key === 'Escape'){
        [elCatDropdown, elRewardsDropdown, elUserDropdown].forEach(drop=>drop?.classList.remove('open'));
      }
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
    elRewardsClose?.addEventListener('click', ()=>openDropdown(elRewardsDropdown,false));
    elUserToggle?.addEventListener('click', (e)=>{
      e.stopPropagation();
      const willOpen = !elUserDropdown?.classList.contains('open');
      openDropdown(elUserDropdown, willOpen);
    });

    function isNight(cat){
      return typeof cat === 'string' && /night/i.test(cat);
    }
    function applyHeaderBackground(){
      if(!elHeader) return;
      const bg = isNight(selectedCategory)
        ? 'linear-gradient(90deg, #3b003f, #030306 55%, #5a003f)'
        : (scrolled ? 'linear-gradient(135deg, rgba(5,5,5,0.98) 0%, rgba(15,10,8,0.98) 50%, rgba(10,8,5,0.98) 100%)'
                   : 'linear-gradient(135deg, rgba(10,10,10,0.85) 0%, rgba(20,15,10,0.9) 50%, rgba(15,10,5,0.85) 100%)');
      elHeader.style.background = bg;
      elHeader.classList.toggle('scrolled', scrolled);
    }
    window.addEventListener('scroll', ()=>{
      const next = window.scrollY > SCROLL_THRESHOLD;
      if(next !== scrolled){
        scrolled = next;
        applyHeaderBackground();
      }
    }, { passive:true });
    applyHeaderBackground();

    async function loadCategories(){
      try{
        const res = await fetch('/api/categories',{ headers:{'Accept':'application/json'}});
        const data = await res.json();
        if(!Array.isArray(data) || !elCatItems) return;
        elCatItems.innerHTML = '';
        data.filter(c => !('is_active' in c) || c.is_active).forEach(c=>{
          const slug = (c.slug || String(c.name||'').toLowerCase().replace(/\s+/g,'-'));
          const anchor = document.createElement('a');
          anchor.className = 'dropdown-item';
          anchor.href = slug === 'nightlife' ? '/reels' : `/categories/${slug}`;
          anchor.dataset.cat = slug;
          anchor.textContent = c.name || slug;
          anchor.addEventListener('click', ()=>{
            selectedCategory = slug;
            if(elCatLabel) elCatLabel.textContent = c.name || slug;
            applyHeaderBackground();
          });
          elCatItems.appendChild(anchor);
        });
      }catch(e){
        console.warn('Failed to load categories', e);
      }
    }
    loadCategories();

    function setRewardsCount(n){
      if(!elRewardsBadge) return;
      if(n > 0){
        elRewardsBadge.style.display = 'flex';
        elRewardsBadge.textContent = String(Math.min(n, 99));
      } else {
        elRewardsBadge.style.display = 'none';
      }
    }
    setRewardsCount(0);
  })();
</script>
@endpush
