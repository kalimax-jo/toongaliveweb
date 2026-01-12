@extends('layouts.app')

@section('content')
@php
    /*
    |--------------------------------------------------------------------------
    | NORMALIZE CART SO NOTHING BREAKS
    |--------------------------------------------------------------------------
    */
    $cart = $cart ?? session('cart', []);

    if (!is_array($cart)) {
        $cart = [];
    }

    // Always have an 'items' array
    $cart['items'] = isset($cart['items']) && is_array($cart['items'])
        ? $cart['items']
        : [];

    // Always have a 'total'
    if (!isset($cart['total'])) {
        $cart['total'] = 0;
        foreach ($cart['items'] as $it) {
            $cart['total'] += (int)($it['subtotal'] ?? 0);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | CART COUNT (BADGE)
    |--------------------------------------------------------------------------
    */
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

    /*
    |--------------------------------------------------------------------------
    | ACTIVE CATEGORY
    |--------------------------------------------------------------------------
    */
    $activeCategoryName = 'Browse';
    if (isset($category)) {
        if (is_object($category) && isset($category->name)) {
            $activeCategoryName = (string) $category->name;
        } elseif (is_array($category) && isset($category['name'])) {
            $activeCategoryName = (string) $category['name'];
        }
    }
    $activeCategorySlug = \Illuminate\Support\Str::slug($activeCategoryName, '-');

    /*
    |--------------------------------------------------------------------------
    | ITEMS COUNT
    |--------------------------------------------------------------------------
    */
    $itemsCount = !empty($cart['items']) ? count($cart['items']) : 0;
@endphp

@include('partials.site-header')

{{-- Main content --}}
<div class="min-h-screen bg-black text-white cart-page-root">
    <div class="max-w-5xl mx-auto px-4 pb-10">
        {{-- Page heading --}}
        <div class="mb-6 sm:mb-8">
            <p class="text-xs sm:text-sm text-[color:var(--muted-2)] uppercase tracking-[0.18em] mb-1">
                Cart
            </p>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight mb-1">
                Your Cart
            </h1>
            <p class="text-xs sm:text-sm text-gray-400">
                @if($itemsCount > 0)
                    {{ $itemsCount }} {{ \Illuminate\Support\Str::plural('item', $itemsCount) }}
                    in your bag – review your order before checkout.
                @else
                    Review your items and proceed to secure checkout.
                @endif
            </p>
        </div>

        {{-- Alerts --}}
        @if (session('success'))
            <div class="cart-flash cart-flash--success"
                 data-variant="success"
                 role="alert">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="cart-flash cart-flash--error"
                 data-variant="error"
                 role="alert">
                {{ session('error') }}
            </div>
        @endif

        @if (empty($cart['items']))
            <div class="rounded-2xl border p-6 text-gray-400"
                 style="background:rgba(255,255,255,0.02); border-color:#262626;">
                Your cart is empty.
            </div>
        @else
            {{-- Items + Summary grid --}}
            <div class="grid gap-6 lg:grid-cols-[minmax(0,2.1fr)_minmax(260px,1fr)]">
                {{-- Items card --}}
                <div class="rounded-2xl border overflow-hidden cart-shell"
                     style="background:rgba(255,255,255,0.02); border-color:#262626;">
                    <div class="px-4 py-3 border-b border-[#262626] flex items-center justify-between">
                        <div class="flex items-center gap-2 text-xs sm:text-sm text-gray-300">
                            <span class="inline-flex items-center justify-center w-5 h-5 rounded-full text-[11px] font-semibold"
                                  style="background:rgba(243,185,58,0.16); color:#fbbf24;">
                                {{ $itemsCount }}
                            </span>
                            <span class="font-medium tracking-wide">Cart items</span>
                        </div>
                        <a href="{{ route('categories.products', $activeCategorySlug ?: 'beverage') }}"
                           class="text-[11px] sm:text-xs text-gray-400 hover:text-gray-200 transition-colors">
                            + Add more items
                        </a>
                    </div>

                    <div class="cart-items-scroll">
                    <table class="cart-table min-w-full">
                        <thead style="background:#0a0a0a; border-bottom:1px solid #262626;">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs sm:text-sm font-semibold" style="color:#e5e7eb;">
                                Item
                            </th>
                            <th class="px-4 py-3 text-right text-xs sm:text-sm font-semibold" style="color:#e5e7eb;">
                                Price
                            </th>
                            <th class="px-4 py-3 text-right text-xs sm:text-sm font-semibold" style="color:#e5e7eb;">
                                Qty
                            </th>
                            <th class="px-4 py-3 text-right text-xs sm:text-sm font-semibold" style="color:#e5e7eb;">
                                Subtotal
                            </th>
                            <th class="px-4 py-3 text-right text-xs sm:text-sm font-semibold" style="color:#e5e7eb;">
                                {{-- Remove --}}
                            </th>
                        </tr>
                        </thead>
                        <tbody class="divide-y" style="divide-color:#262626">
                        @foreach ($cart['items'] as $key => $item)
                            <tr class="hover:bg-[rgba(255,255,255,0.02)]">
                                {{-- Item --}}
                                <td class="px-4 py-3" data-label="Item">
                                    <div class="flex items-center gap-3">
                                        <div class="cart-item-thumb flex-shrink-0">
                                            <img src="{{ $item['image'] ?? '' }}"
                                                 alt="{{ $item['name'] ?? 'Item' }}"
                                                 class="cart-item-thumb-img"
                                                 onerror="this.src='data:image/svg+xml,<svg xmlns=&quot;http://www.w3.org/2000/svg&quot; width=&quot;56&quot; height=&quot;56&quot;><rect width=&quot;56&quot; height=&quot;56&quot; fill=&quot;%23000000&quot;/><text x=&quot;50%&quot; y=&quot;50%&quot; dy=&quot;.35em&quot; text-anchor=&quot;middle&quot; fill=&quot;%239CA3AF&quot; font-size=&quot;8&quot;>No Image</text></svg>'">
                                        </div>
                                        <div>
                                            <div class="font-medium text-xs sm:text-sm"
                                                 style="color:#f3f4f6">
                                                {{ $item['name'] ?? 'Item' }}
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                {{-- Price --}}
                                <td class="px-4 py-3 text-right text-xs sm:text-sm" data-label="Price"
                                    style="color:#d1d5db">
                                    RWF {{ number_format($item['price'] ?? 0, 0) }}
                                </td>

                                {{-- Quantity --}}
                                <td class="px-4 py-3 text-right text-xs sm:text-sm" data-label="Qty"
                                    style="color:#d1d5db">
                                    {{ $item['quantity'] ?? 1 }}
                                </td>

                                {{-- Subtotal --}}
                                <td class="px-4 py-3 text-right text-xs sm:text-sm font-medium"
                                    data-label="Subtotal" style="color:#bd8624">
                                    RWF {{ number_format($item['subtotal'] ?? 0, 0) }}
                                </td>

                                {{-- Remove single item --}}
                                <td class="px-4 py-3 text-right" data-label="Remove">
                                                                        <form method="POST" action="{{ route('cart.remove', $key) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="hbtn small"
                                                style="padding:4px 8px; min-height:28px;">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                        <tfoot style="background:#0a0a0a; border-top:1px solid #262626;">
                        <tr>
                            <td class="px-4 py-3" colspan="4" data-label="Actions">
                                {{-- FIXED: use POST only (no spoofed DELETE) like the working version --}}
                                <form method="POST" action="{{ route('cart.clear') }}">
                                    @csrf
                                    <button type="submit" class="hbtn" style="padding:8px 12px">
                                        Clear cart
                                    </button>
                                </form>
                            </td>
                            <td class="px-4 py-3 text-right text-sm sm:text-base font-semibold"
                                data-label="Total" style="color:#bd8624">
                                Total: RWF {{ number_format($cart['total'] ?? 0, 0) }}
                            </td>
                        </tr>
                        </tfoot>
                    </table>
                    </div>
                </div>

                {{-- Order summary --}}
                <aside
                    class="rounded-2xl border px-4 py-4 sm:px-5 sm:py-5 lg:px-6 lg:py-6 flex flex-col gap-4 lg:gap-5"
                    style="background:radial-gradient(circle at top, rgba(243,185,58,0.16), #050505); border-color:#262626;">
                    <div class="flex items-center justify-between gap-2">
                        <div>
                            <h2 class="text-sm sm:text-base font-semibold">Order summary</h2>
                            <p class="text-[11px] sm:text-xs text-gray-400 mt-0.5">
                                {{ $itemsCount }} {{ \Illuminate\Support\Str::plural('item', $itemsCount) }}
                                • RWF {{ number_format($cart['total'] ?? 0, 0) }}
                            </p>
                        </div>
                        <button type="button"
                                class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-[10px] sm:text-xs font-medium"
                                style="background:rgba(15,15,15,0.9); border:1px solid rgba(243,185,58,0.35);">
                            <span class="w-1.5 h-1.5 rounded-full"
                                  style="background:#22c55e; box-shadow:0 0 0 4px rgba(34,197,94,0.25);"></span>
                            Secure checkout
                        </button>
                    </div>

                    <div class="space-y-2 text-xs sm:text-sm text-gray-300">
                        <div class="flex justify-between">
                            <span>Items subtotal</span>
                            <span>RWF {{ number_format($cart['total'] ?? 0, 0) }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span>Fees &amp; delivery</span>
                            <span class="inline-flex items-center gap-1 text-[11px] sm:text-xs">
                                <span
                                    class="px-2 py-0.5 rounded-full border border-gray-700/70 text-gray-400 text-[10px] uppercase tracking-[0.16em]">
                                    Soon
                                </span>
                                <span class="text-gray-400 hidden sm:inline">Calculated later</span>
                            </span>
                        </div>
                        <div class="h-px bg-gradient-to-r from-transparent via-[#262626] to-transparent my-2"></div>
                        <div class="flex justify-between items-baseline">
                            <div class="text-[11px] sm:text-xs text-gray-400 uppercase tracking-[0.22em]">
                                Total to pay
                            </div>
                            <div class="text-right">
                                <div class="text-sm sm:text-base font-semibold">
                                    RWF {{ number_format($cart['total'] ?? 0, 0) }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('checkout.start') }}" class="mt-2">
                        @csrf
                        <button type="submit"
                                class="w-full flex items-center justify-center gap-2 rounded-xl py-2.5 sm:py-3 text-sm sm:text-base font-semibold btn-primary">
                            <i class="fa-solid fa-lock text-xs sm:text-sm"></i>
                            Proceed to checkout
                        </button>
                    </form>

                    <p class="text-[11px] sm:text-xs text-gray-500 leading-relaxed">
                        By proceeding, you’ll confirm your order, choose a payment method, and complete payment
                        using Toonga’s secure checkout.
                    </p>
                </aside>
            </div>
        @endif
    </div>
</div>

{{-- Bottom navigation (mobile) --}}
<nav class="app-bottom-nav" role="navigation" aria-label="App Navigation">
    <a href="/" class="bn-item" data-nav="home" aria-label="Home">
        <svg class="ico" viewBox="0 0 24 24" fill="currentColor">
            <path d="M12 3l9 8h-3v9h-5v-6h-2v6H6v-9H3l9-8z"/>
        </svg>
        <span>Home</span>
    </a>
    <a href="#" id="toongaOpenNavBottom" class="bn-item" data-nav="pay" aria-label="Pay with Toonga">
        <img src="/image/logo.png" alt="Toonga" class="ico" style="border-radius:6px"/>
        <span>Pay</span>
    </a>
    <a href="{{ route('cart.index') }}" class="bn-item active" data-nav="cart" aria-label="Cart">
        <svg class="ico" viewBox="0 0 24 24" fill="currentColor">
            <path
                d="M7 18c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zm10 0c-1.1 0-1.99.9-1.99 2S15.9 22 17 22s2-.9 2-2-.9-2-2-2zM7.17 14h9.66c.75 0 1.41-.41 1.75-1.03l3.58-6.49A1 1 0 0018.89 5H6.21l-.94-2H2v2h2l3.6 7.59-1.35 2.44A2 2 0 006 17h12v-2H7.42a.25.25 0 01-.25-.25c0-.04.01-.08.03-.11L7.17 14z"/>
        </svg>
        <span>Cart</span>
        <span class="bn-count" aria-hidden="true" style="display:none">0</span>
    </a>
    @guest
        <a href="/login" class="bn-item" data-nav="account" aria-label="Account">
            <svg class="ico" viewBox="0 0 24 24" fill="currentColor">
                <path
                    d="M12 12c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm0 2c-3.31 0-10 1.66-10 5v3h20v-3c0-3.34-6.69-5-10-5z"/>
            </svg>
            <span>Account</span>
        </a>
    @else
        <a href="/account" class="bn-item" data-nav="account" aria-label="Account">
            <svg class="ico" viewBox="0 0 24 24" fill="currentColor">
                <path
                    d="M12 12c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm0 2c-3.31 0-10 1.66-10 5v3h20v-3c0-3.34-6.69-5-10-5z"/>
            </svg>
            <span>Account</span>
        </a>
    @endguest
</nav>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
<link rel="stylesheet"
      href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" />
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

    /* Main page spacing so content never hides behind header */
    .cart-page-root{
        padding-top: calc(var(--header-h) + 24px);
    }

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
    @keyframes orbFloat{
        0%,100%{transform:translate(0,-50%) scale(1)}
        33%{transform:translate(30px,calc(-50% + 10px)) scale(1.1)}
        66%{transform:translate(-20px,calc(-50% - 5px)) scale(.9)}
    }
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
    @keyframes logoGlow{
        0%,100%{box-shadow:0 4px 14px rgba(0,0,0,0.6), inset 0 1px 0 rgba(255,255,255,0.1), 0 0 20px rgba(243,185,58,0.1)}
        50%{box-shadow:0 4px 14px rgba(0,0,0,0.6), inset 0 1px 0 rgba(255,255,255,0.1), 0 0 30px rgba(243,185,58,0.3)}
    }
    .logo-badge img{display:block;width:20px;height:20px;border-radius:6px;object-fit:cover;filter:brightness(1.1) drop-shadow(0 2px 4px rgba(0,0,0,0.5))}
    .logo-dot{position:absolute;top:-3px;right:-3px;width:10px;height:10px;background:#10b981;border-radius:999px;box-shadow:0 0 0 2px rgba(0,0,0,0.8), 0 0 10px rgba(16,185,129,0.5);animation:dotPulse 2000ms infinite;z-index:10}
    @keyframes dotPulse{
        0%{transform:scale(1); box-shadow:0 0 0 2px rgba(0,0,0,0.8), 0 0 10px rgba(16,185,129,0.5);}
        50%{transform:scale(1.2); box-shadow:0 0 0 3px rgba(0,0,0,0.8), 0 0 20px rgba(16,185,129,0.8);}
        100%{transform:scale(1); box-shadow:0 0 0 2px rgba(0,0,0,0.8), 0 0 10px rgba(16,185,129,0.5);}
    }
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
    .dropdown-item::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 3px;
        background: linear-gradient(180deg, var(--accent), var(--accent-strong));
        opacity: 0;
        transition: opacity .2s var(--ease);
    }
    .dropdown-item:hover{background: rgba(243,185,58,0.08);transform: translateX(4px);color: var(--accent-strong);}
    .dropdown-item:hover::before { opacity: 1; }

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

    .cart-flash{display:none;}

    .cart-toast-container{
        position:fixed;
        bottom:calc(var(--bottom-nav-h, 64px) + 16px + env(safe-area-inset-bottom, 0px));
        left:50%;
        transform:translateX(-50%);
        display:flex;
        flex-direction:column;
        gap:10px;
        z-index:140;
        pointer-events:none;
        width:min(420px, 90vw);
    }
    .cart-toast{
        width:100%;
        border-radius:14px;
        padding:12px 16px;
        font-size:12px;
        line-height:1.4;
        font-weight:600;
        background:rgba(10,10,10,0.95);
        border:1px solid rgba(243,185,58,0.25);
        box-shadow:0 18px 45px rgba(0,0,0,0.6);
        color:#fefce8;
        opacity:0;
        transform:translateY(10px);
        transition:opacity .25s var(--ease), transform .25s var(--ease);
        text-align:center;
        pointer-events:auto;
    }
    .cart-toast.visible{
        opacity:1;
        transform:translateY(0);
    }
    .cart-toast--success{border-color:rgba(34,197,94,0.45);color:#dcfce7;}
    .cart-toast--warning{border-color:rgba(250,204,21,0.6);color:#fef08a;}
    .cart-toast--error{border-color:rgba(248,113,113,0.5);color:#fee2e2;}

    .cart-shell{
        display:flex;
        flex-direction:column;
        max-height:min(460px, 65vh);
    }
    .cart-items-scroll{
        flex:1;
        min-height:0;
        overflow-y:auto;
        overscroll-behavior:contain;
    }
    .cart-items-scroll::-webkit-scrollbar{width:6px}
    .cart-items-scroll::-webkit-scrollbar-track{background:rgba(255,255,255,0.04);border-radius:999px}
    .cart-items-scroll::-webkit-scrollbar-thumb{background:rgba(243,185,58,0.4);border-radius:999px}

    .cart-table{width:100%;border-collapse:separate;border-spacing:0}
    .cart-table thead th{font-family:'Plus Jakarta Sans',sans-serif;font-weight:600;letter-spacing:0.02em}
    .cart-table tbody td{font-family:'Plus Jakarta Sans',sans-serif}

    /* Thumbnail for cart item image */
    .cart-item-thumb{
        position: relative;
        width: 52px;
        height: 52px;
        border-radius: 14px;
        overflow: hidden;
        border: 1px solid #262626;
        background: radial-gradient(circle at 30% 0, rgba(243,185,58,0.16), #050505);
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .cart-item-thumb-img{
        width: 100%;
        height: 100%;
        object-fit: contain;
        padding: 6px;
    }
    @media (min-width: 640px){
        .cart-item-thumb{
            width: 56px;
            height: 56px;
            border-radius: 16px;
        }
    }

    header:not(#site-header){display:none !important;}

    @media (max-width:640px){
        :root{
            --container-w: 100%;
            --header-h: 56px;
            --bottom-nav-h: calc(64px + env(safe-area-inset-bottom, 0px));
        }

        .cart-page-root{
            padding-top: 16px; /* mobile uses its own top bar */
        }

        .container{padding:0 14px}
        header.site-header{display:none;}
        .mobile-topbar{display:block;}
        body{padding-top:0;padding-bottom:calc(var(--bottom-nav-h) + 12px);}
        .app-bottom-nav{display:flex;align-items:center;}
        .header-actions .hbtn{padding:6px 8px;gap:6px}
        .header-actions .hbtn span{display:none}
        #toongaOpenNav{display:none !important}

        /* Responsive table -> cards */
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

        .cart-item-thumb{
            width: 52px;
            height: 52px;
        }

        .cart-shell{max-height:none;}
        .cart-items-scroll{max-height:none;overflow:visible;}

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
        .cart-shell{border-radius:18px;}
    }
</style>
@endpush

@push('scripts')
<script>
        const cartNotify = (() => {
            let container;
            const HIDE_AFTER = 5000;
            const FADE_DURATION = 350;

            function ensureContainer(){
                if (container && document.body.contains(container)) {
                    return container;
                }
                container = document.createElement('div');
                container.className = 'cart-toast-container';
                document.body.appendChild(container);
                return container;
            }

            function hideToast(toast){
                if (!toast || toast.__hiding) return;
                toast.__hiding = true;
                toast.classList.remove('visible');
                const removeNode = () => toast.remove();
                toast.addEventListener('transitionend', removeNode, { once: true });
                setTimeout(removeNode, FADE_DURATION + 100);
            }

            return function notify(message, variant = 'info'){
                if (!message || typeof document === 'undefined') return;
                const wrap = ensureContainer();
                const toast = document.createElement('div');
                toast.className = 'cart-toast' + (variant ? ` cart-toast--${variant}` : '');
                toast.textContent = message;
                wrap.appendChild(toast);
                requestAnimationFrame(() => toast.classList.add('visible'));
                const timer = setTimeout(() => hideToast(toast), HIDE_AFTER);
                toast.addEventListener('click', () => hideToast(toast));
                toast.__timer = timer;
            };
        })();

        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.cart-flash').forEach((el) => {
                const variant = el.dataset.variant || 'info';
                const message = (el.textContent || '').trim();
                if (message) {
                    cartNotify(message, variant);
                }
                el.remove();
            });
        });

    // ========== Header + dropdown logic (from provided page) ==========
    (function () {
      const SCROLL_THRESHOLD = 10;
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

      let scrolled = false;
      let selectedCategory = '{{ $activeCategorySlug ?: 'beverage' }}';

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
          openDropdown(elUserDropdown, false);
        }
      });

      document.addEventListener('keydown', (ev) => {
        if (ev.key === 'Escape') {
          openDropdown(elCatDropdown, false);
          openDropdown(elRewardsDropdown, false);
          openDropdown(elUserDropdown, false);
        }
      });

      elCatToggle?.addEventListener('click', (e) => {
        e.stopPropagation();
        requestAnimationFrame(() => {
          if (!elCatDropdown?.classList.contains('open')) return;
          const first = elCatItems?.querySelector('.dropdown-item');
          if (first) first.focus();
        });
      });

      elRewardsToggle?.addEventListener('click', (e) => {
        e.stopPropagation();
        requestAnimationFrame(() => {
          if (!elRewardsDropdown?.classList.contains('open')) return;
          const focusable = elRewardsDropdown?.querySelector('button, a, .dropdown-item');
          focusable?.focus();
        });
      });

      elRewardsClose?.addEventListener('click', (e) => {
        e.stopPropagation();
        openDropdown(elRewardsDropdown, false);
      });

      elUserToggle?.addEventListener('click', (e) => {
        e.stopPropagation();
        const willOpen = !elUserDropdown.classList.contains('open');
        openDropdown(elUserDropdown, willOpen);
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

      async function loadCategories() {
        try {
          const res = await fetch('/api/categories', { headers: { Accept: 'application/json' }});
          if (!res.ok) throw new Error('network');
          const data = await res.json();
          if (!Array.isArray(data)) throw new Error('bad-data');
          // Only display categories that are explicitly marked active
          const cats = data.filter(c => c && c.is_active === true);
          if (cats.length === 0) throw new Error('empty');
          
         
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
          console.error('Failed to load categories:', err);
          const fallback = [
            { name: 'Beverage', slug: 'beverage' },
            { name: 'Travel', slug: 'travel' },
            { name: 'Housing', slug: 'housing' },
            { name: 'Electronics', slug: 'electronics' },
            { name: 'Cars', slug: 'cars' },
            { name: 'Nightlife', slug: 'nightlife' }
          ];
          
          cartNotify('Using fallback categories: ' + fallback.map(c => c.name).join(', '), 'warning');
          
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

    // Update cart badges
    (function(){
        let cartCount = {{ $cartCount }};
        window.__cartCount = cartCount;

        function updateCartBadges(count){
            const display = Math.min(Math.max(Number(count) || 0, 0), 99);
            window.__cartCount = display;
            if (document.body) {
                document.body.dataset.cartCount = String(display);
            }
            const desktopBtn = document.querySelector('.hbtn.cart-link');
            if (desktopBtn) {
                const badge = desktopBtn.querySelector('.badge-count');
                if (badge) {
                    if (display > 0) {
                        badge.style.display = 'flex';
                        badge.textContent = display;
                    } else {
                        badge.style.display = 'none';
                        badge.textContent = '0';
                    }
                }
            }
            const mobileBtn = document.querySelector('.app-bottom-nav .bn-item[data-nav="cart"]');
            if (mobileBtn) {
                const badge = mobileBtn.querySelector('.bn-count');
                if (badge) {
                    if (display > 0) {
                        badge.style.display = 'flex';
                        badge.textContent = display;
                    } else {
                        badge.style.display = 'none';
                        badge.textContent = '0';
                    }
                }
            }
        }
        updateCartBadges(cartCount);
    })();

    // Toonga pay bottom button
    (function(){
      const payButton = document.getElementById('toongaOpenNavBottom');
      if (payButton) {
        payButton.addEventListener('click', (e) => {
          e.preventDefault();
          const headerPayButton = document.getElementById('toongaOpenNav');
          if (headerPayButton) {
            headerPayButton.click();
          } else {
            window.location.href = '/pay/toonga/form';
          }
        });
      }
    })();
</script>
@endpush
