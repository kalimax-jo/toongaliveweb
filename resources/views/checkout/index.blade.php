@extends('layouts.app')

@section('hide_header')
@endsection

@section('content')
@php
    $cart = session('cart', []);
    if (empty($cart['items'])) {
        $cart['items'] = [];
        $cart['total'] = 0;
    }
@endphp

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
          <span id="cat-label" class="truncate-label">
            {{ isset($category) ? ($category->name ?? 'Browse') : 'Browse' }}
          </span>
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

      <!-- Offers -->
      <div id="rewards-dropdown" class="dropdown" data-dropdown>
        <button id="rewards-toggle" class="hbtn" aria-haspopup="menu" aria-expanded="false" title="Special offers">
          <i class="fa-solid fa-gift icon" aria-hidden="true"></i>
          <span id="rewards-badge" class="badge" style="display:none">0</span>
          <span class="hide-xs">Offers</span>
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
            <button id="rewards-close" class="hbtn small-ghost">Close</button>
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
        <span class="hide-sm">Cart</span>
        @if($cartCount > 0)
          <span class="badge-count" aria-live="polite">{{ min($cartCount, 99) }}</span>
        @endif
      </a>

      <!-- Contact + Stores Dropdown -->
      <div id="contact-dropdown" class="dropdown contact-dd" data-dropdown>
        <button id="contact-toggle" class="hbtn small" aria-haspopup="menu" aria-expanded="false" title="Contact & Apps">
          <span class="hide-xs">Contact & Apps</span>
          <i class="fa-solid fa-chevron-down icon hide-sm"></i>
        </button>
        <div class="dropdown-panel" style="min-width:190px;">
          <div class="dropdown-head">
            <div class="dropdown-head-title">Contact & Apps</div>
          </div>
          <div class="dropdown-contact-list">
            <a class="dropdown-item" href="mailto:support@toonga.rw" title="Email" aria-label="Email">
              <i class="fa-solid fa-envelope"></i> Email
            </a>
            <a class="dropdown-item" href="tel:+250788000000" title="Call" aria-label="Call">
              <i class="fa-solid fa-phone"></i> Call
            </a>
            <a class="dropdown-item" href="#" title="App Store" aria-label="App Store">
              <i class="fa-brands fa-apple"></i> App Store
            </a>
            <a class="dropdown-item" href="#" title="Google Play" aria-label="Google Play">
              <i class="fa-brands fa-google-play"></i> Google Play
            </a>
          </div>
        </div>
      </div>

      <!-- Auth -->
      @guest
        <a href="/login" class="hbtn hide-xs" title="Sign In">
          <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2" stroke-width="2" stroke-linecap="round"/>
            <circle cx="12" cy="7" r="4" stroke-width="2"/>
          </svg>
          <span>Sign In</span>
        </a>
      @else
        <div id="user-dropdown" class="dropdown" data-dropdown>
          <button id="user-toggle" class="hbtn" aria-haspopup="menu" aria-expanded="false" title="Account">
            <span class="user-avatar">
              {{ strtoupper(substr(auth()->user()->name ?? 'U',0,1)) }}
            </span>
            <span class="truncate-label">
              {{ auth()->user()->name ?? 'Account' }}
            </span>
            <svg class="icon hide-xs" viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <path d="M6 9l6 6 6-6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </button>
          <div class="dropdown-panel" style="min-width:220px">
            <div class="dropdown-head">
              <div class="dropdown-head-title">Signed in</div>
              <div class="dropdown-muted truncate-label">
                {{ auth()->user()->email ?? '' }}
              </div>
            </div>
            <div style="padding:6px">
              <a class="dropdown-item" href="/account">My Account</a>
              <form id="logout-form" method="POST" action="/logout">
                @csrf
                <button type="submit" class="dropdown-item">Logout</button>
              </form>
            </div>
          </div>
        </div>
      @endguest
    </nav>
  </div>

  <style>
    .hbtn.small{ padding:6px 10px; border-radius:10px; min-height:32px; background:#000000; }
    .small-ghost{
      background:transparent !important;
      border:0 !important;
      box-shadow:none !important;
      padding:8px 10px !important;
    }
    .hbtn, .hbtn.small {
      transition: background-color .25s var(--ease), color .25s var(--ease), transform .2s var(--ease), box-shadow .2s var(--ease);
      background: #000000;
      color: #e8eef1;
      box-shadow: 0 4px 12px rgba(0,0,0,0.45), inset 0 1px 0 rgba(255,255,255,0.05);
    }
    .hbtn:hover, .hbtn.small:hover {
      background: #050505;
      color: #f3b93a;
      transform: translateY(-1px);
      box-shadow: 0 6px 18px rgba(0,0,0,0.65);
    }
    #toongaOpenNav{ display:none !important }
    .header-actions .hbtn[title="Search"],
    .header-actions .hbtn[aria-label="Search"]{ display:none !important }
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
      margin: 0;
    }
  </style>
</header>

<!-- ===== CHECKOUT CONTENT ===== -->
<main class="checkout-main">
  <div class="checkout-page">
    <div class="checkout-container">
      <div class="checkout-header">
        <div class="checkout-header-main">
          <h1 class="checkout-title">Checkout</h1>
          <p class="checkout-subtitle">Confirm your order and complete payment securely.</p>
        </div>
        @if (!empty($cart['items']))
          <div class="checkout-header-chip md-flex">
            <span>{{ count($cart['items']) }} item{{ count($cart['items']) === 1 ? '' : 's' }}</span>
            <span>RWF {{ number_format($cart['total'], 0) }}</span>
          </div>
        @endif
      </div>

      @if (empty($cart['items']))
        <div class="empty-state">
          <div class="empty-state-text">
            <h2>Your cart is empty</h2>
            <p>Add items to your cart, then come back to complete your order.</p>
          </div>
          <a href="/" class="btn btn-secondary">
            Continue shopping
          </a>
        </div>
      @else
        <!-- Mobile summary bar -->
        <div class="checkout-mobile-meta md-hidden" role="status" aria-live="polite">
          <div class="meta-block">
            <span class="meta-label">Items</span>
            <span class="meta-value">{{ count($cart['items']) }}</span>
          </div>
          <div class="meta-block">
            <span class="meta-label">Total</span>
            <span class="meta-value meta-total">RWF {{ number_format($cart['total'], 0) }}</span>
          </div>
          <a href="{{ route('cart.index') }}" class="meta-link" aria-label="Review items in cart">Review cart</a>
        </div>

        <div class="checkout-grid">
          <!-- Order Summary (left / wide) -->
          <div>
            <div class="checkout-card">
              <div class="checkout-card-header">
                <span>Order Summary</span>
                <span class="order-count">({{ count($cart['items']) }} items)</span>
              </div>

              <div class="checkout-card-body">
                <ul class="order-items">
                  @foreach ($cart['items'] as $item)
                    <li class="order-item">
                      <div class="order-item-media">
                        <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="order-item-image">
                      </div>
                      <div class="order-item-details">
                        <div class="order-item-row">
                          <div class="order-item-name" title="{{ $item['name'] }}">
                            {{ $item['name'] }}
                          </div>
                          <div class="order-item-price">RWF {{ number_format($item['subtotal'], 0) }}</div>
                        </div>
                        <div class="order-item-meta">
                          <div class="order-item-qty">
                            Qty <span>{{ $item['quantity'] }}</span>
                          </div>
                          <div class="order-item-sku">
                            SKU: {{ $item['sku'] ?? '-' }}
                          </div>
                        </div>
                      </div>
                    </li>
                  @endforeach
                </ul>

                <div class="order-summary-line">
                  <div>Items</div>
                  <div class="summary-amount-muted">
                    RWF {{ number_format(collect($cart['items'])->sum('subtotal'), 0) }}
                  </div>
                </div>

                <div class="order-summary-line">
                  <div>Delivery</div>
                  <div class="summary-amount-muted">Calculated at checkout</div>
                </div>

                <div class="order-summary-line total">
                  <div>Subtotal</div>
                  <div class="amount">RWF {{ number_format($cart['total'], 0) }}</div>
                </div>
              </div>
            </div>
          </div>

          <!-- Payment (right) -->
          <div>
            <div class="checkout-card">
              <div class="checkout-card-header">
                <span>Payment</span>
              </div>

              <div class="checkout-card-body">
                @php
                  $pm = null;
                  $momoAccounts = collect();
                  try {
                    $momo = collect(); $bank = collect(); $cards = collect();
                    if (\Illuminate\Support\Facades\Schema::hasTable('user_momo_accounts')) {
                      $momo = \App\Models\UserMomoAccount::where('user_id', $user->id)
                        ->orderByDesc('is_default')
                        ->get();
                      $momoAccounts = $momo;
                    }
                    if (\Illuminate\Support\Facades\Schema::hasTable('user_bank_accounts')) {
                      $bank = \App\Models\UserBankAccount::where('user_id', $user->id)->where('is_default', true)->get();
                    }
                    if (\Illuminate\Support\Facades\Schema::hasTable('user_cards')) {
                      $cards = \App\Models\UserCard::where('user_id', $user->id)->where('is_default', true)->get();
                    }

                    $pm = $momo->first() ?? $bank->first() ?? $cards->first();
                  } catch (\Throwable $e) { $pm = null; }
                @endphp

                <div class="order-summary-line total payment-total-line">
                  <div>Total</div>
                  <div class="amount">RWF {{ number_format($cart['total'], 0) }}</div>
                </div>

                <form id="checkout-payment-form" action="{{ route('checkout.pay') }}" method="POST" class="checkout-form">
                  @csrf
                  <div class="form-group">
                    <label class="form-label">Payment method</label>
                    @if ($momoAccounts->isNotEmpty())
                      <div class="form-hint">Select a saved MTN MoMo number or enter a new one.</div>
                    @else
                      <div class="form-hint">Enter your MTN MoMo number below.</div>
                    @endif
                  </div>
                  @if ($momoAccounts->isNotEmpty())
                    <div class="form-group">
                      <label class="form-label">Saved MTN MoMo Numbers</label>
                      <div class="saved-momo-list">
                        @foreach ($momoAccounts as $index => $account)
                          @php
                            $phone = preg_replace('/\s+/', '', $account->phone ?? '');
                            $label = $phone;
                            if (!empty($account->name)) {
                              $label = $account->name . ' · ' . $phone;
                            }
                            $isChecked = (!empty($pm?->phone) && $phone === preg_replace('/\s+/', '', $pm->phone)) || ($index === 0 && empty($pm?->phone));
                          @endphp
                          <label class="saved-momo-item">
                            <input
                              type="radio"
                              name="saved_momo_choice"
                              value="{{ $phone }}"
                              class="saved-momo-radio"
                              @if($isChecked) checked @endif
                            >
                            <span class="saved-momo-label">{{ $label }}</span>
                          </label>
                        @endforeach
                        <label class="saved-momo-item">
                          <input type="radio" name="saved_momo_choice" value="" class="saved-momo-radio">
                          <span class="saved-momo-label">Use a different number</span>
                        </label>
                      </div>
                    </div>
                  @endif
                  <div class="form-group">
                    <label for="checkout-msisdn" class="form-label">MTN MoMo Number</label>
                    <div class="msisdn-row">
                      <div class="msisdn-prefix">+250</div>
                      <input
                        id="checkout-msisdn"
                        name="msisdn"
                        type="tel"
                        inputmode="numeric"
                        pattern="(?:\+?2507\d{8}|07\d{8}|7\d{8})"
                        required
                        value="{{ old('msisdn', preg_replace('/\s+/', '', $pm->phone ?? $user->phone ?? '')) }}"
                        placeholder="7XXXXXXXX"
                        class="form-input"
                      >
                    </div>
                    <p class="form-hint">Rwanda MTN number that will approve the payment.</p>
                  </div>

                  <div class="form-group delivery-request-group">
                    <label class="form-label">Delivery request</label>
                    <label class="delivery-toggle">
                      <input id="delivery-request-toggle" name="delivery_requested" type="checkbox" value="1">
                      <span>Request delivery to your address</span>
                    </label>
                    <textarea
                      id="delivery-request-note"
                      name="delivery_request_note"
                      rows="2"
                      class="form-input"
                      placeholder="Optional delivery instructions (landmark, preferred time)"
                      disabled
                    ></textarea>
                    <p class="form-hint">Delivery requests are reviewed by sales or admin before dispatch.</p>
                  </div>

                  <div id="checkout-error" class="alert alert-error hidden"></div>
                  <div id="checkout-status" class="alert alert-warning hidden"></div>
                  <div id="checkout-success" class="alert alert-success hidden"></div>

                  <div class="checkout-pay-footer">
                    <div class="checkout-pay-footer-inner">
                      <button type="submit" class="btn btn-primary">
                        Confirm and Pay with MTN MoMo
                      </button>
                      <div class="checkout-pay-footer-meta">
                        <i class="fa fa-lock" aria-hidden="true"></i>
                        <span>Secure MTN MoMo payment. We never store your MoMo PIN.</span>
                      </div>
                    </div>
                  </div>

                  <div class="terms-text">
                    By confirming you agree to our
                    <a href="/terms" class="link">terms &amp; conditions</a>.
                  </div>
                </form>
              </div>
            </div>

            {{-- small helper card --}}
            <div class="info-box">
              <div class="info-box-title">Need help?</div>
              <div class="info-box-body">
                Contact support at
                <a href="mailto:support@toonga.example" class="link">support@toonga.example</a>
              </div>
            </div>
          </div>
        </div>
      @endif
    </div>
  </div>
</main>

{{-- Bottom navigation (mobile) --}}
<nav class="app-bottom-nav" role="navigation" aria-label="App Navigation">
  <a href="/" class="bn-item {{ request()->is('/') ? 'active' : '' }}" data-nav="home" aria-label="Home">
    <svg class="ico" viewBox="0 0 24 24" fill="currentColor">
      <path d="M12 3l9 8h-3v9h-5v-6h-2v6H6v-9H3l9-8z" />
    </svg>
    <span>Home</span>
  </a>
  <a href="#" id="toongaOpenNavBottom" class="bn-item" data-nav="pay" aria-label="Pay with Toonga">
    <img src="/image/logo.png" alt="Toonga" class="ico" style="border-radius:6px" />
    <span>Pay</span>
  </a>
  <a href="{{ route('cart.index') }}" class="bn-item active" data-nav="cart" aria-label="Cart">
    <svg class="ico" viewBox="0 0 24 24" fill="currentColor">
      <path d="M7 18c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zm10 0c-1.1 0-1.99.9-1.99 2S15.9 22 17 22s2-.9 2-2-.9-2-2-2zM7.17 14h9.66c.75 0 1.41-.41 1.75-1.03l3.58-6.49A1 1 0 0018.89 5H6.21l-.94-2H2v2h2l3.6 7.59-1.35 2.44A2 2 0 006 17h12v-2H7.42a.25.25 0 01-.25-.25c0-.04.01-.08.03-.11L7.17 14z" />
    </svg>
    <span>Cart</span>
    <span class="bn-count" aria-hidden="true" style="display:none">0</span>
  </a>
  @guest
    <a href="/login" class="bn-item" data-nav="account" aria-label="Account">
      <svg class="ico" viewBox="0 0 24 24" fill="currentColor">
        <path d="M12 12c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm0 2c-3.31 0-10 1.66-10 5v3h20v-3c0-3.34-6.69-5-10-5z" />
      </svg>
      <span>Account</span>
    </a>
  @else
    <a href="/account" class="bn-item" data-nav="account" aria-label="Account">
      <svg class="ico" viewBox="0 0 24 24" fill="currentColor">
        <path d="M12 12c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm0 2c-3.31 0-10 1.66-10 5v3h20v-3c0-3.34-6.69-5-10-5z" />
      </svg>
      <span>Account</span>
    </a>
  @endguest
</nav>

@endsection

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
  @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');
  @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

  :root{
    --bg: #000000;
    --bg-deep: #030305;
    --glass: rgba(255,255,255,0.03);

    --accent: #f3b93a;
    --accent-strong: #fbbf24;
    --accent-glow: rgba(243,185,58,0.3);

    --text-primary: #ffffff;
    --text-secondary: #e8eef1;
    --text-muted: #8b93a0;
    --text-muted-2: #aeb6bd;

    --checkout-bg: #000000;
    --checkout-card-bg: #0d0d0d;
    --checkout-card-border: #1c1c1c;
    --checkout-card-header-bg: linear-gradient(to bottom, rgba(255,255,255,0.02), rgba(0,0,0,0.9));
    --checkout-divider: #171717;
    --checkout-input-bg: #0b0b0b;
    --checkout-input-border: #171717;

    --error-bg: #2c0b0b;
    --error-border: #991b1b;
    --error-text: #fca5a5;
    --success-bg: #07200b;
    --success-border: #166534;
    --success-text: #86efac;
    --warning-bg: #2b2200;
    --warning-border: #854d0e;
    --warning-text: #fde047;

    --shadow-soft: 0 8px 26px rgba(0,0,0,0.6);
    --shadow-strong: 0 18px 50px rgba(0,0,0,0.7);

    --desktop-header-h: 68px;
    --header-h: 56px;
    --bottom-nav-h: 64px;
    --radius: 12px;
    --radius-lg: 16px;
    --ease: cubic-bezier(.2,.9,.25,1);
    --container-w: 1100px;
    --trans: 200ms var(--ease);
    --focus-color: rgba(243,185,58,0.14);
  }

  *{
    box-sizing:border-box;
    margin:0;
    padding:0;
    font-family:'Plus Jakarta Sans', 'Inter', system-ui,-apple-system,"Segoe UI",Roboto,"Helvetica Neue",Arial;
  }

  html,
  body{
    height:100%;
    margin:0;
    background:#000000;  /* solid dark */
    color:var(--text-secondary);
    -webkit-font-smoothing:antialiased;
    -moz-osx-font-smoothing:grayscale;
    -webkit-text-size-adjust:100%;
  }

  body{
    transition:background .25s var(--ease);
    overflow-x:hidden;
  }

  a{color:inherit;text-decoration:none}
  a:hover{text-decoration:none}

  .container{
    max-width:var(--container-w);
    margin:0 auto;
    padding:0 16px;
  }

  .truncate-label{
    max-width:120px;
    overflow:hidden;
    text-overflow:ellipsis;
    white-space:nowrap;
  }

  .hide-xs{display:inline-flex;}
  .hide-sm{display:inline-flex;}
  @media (max-width:480px){
    .hide-xs{display:none !important;}
  }
  @media (max-width:640px){
    .hide-sm{display:none !important;}
  }

  .checkout-main{
    display:block;
    min-height:100vh;
    padding-top:calc(var(--desktop-header-h) + 1.25rem);
    padding-bottom:2rem;
  }

  .checkout-page {
    min-height: 100vh;
    background:#000000;   /* full dark body */
    color: var(--text-primary);
    overflow-x:hidden;
  }

  .checkout-container {
    max-width: 1180px;
    margin: 0 auto;
    padding: 3rem 1.5rem 3.5rem;
  }

  @media (max-width:1024px){
    .checkout-container{
      padding: 2.5rem 1.25rem 3rem;
    }
  }
  @media (max-width:640px){
    .checkout-container{
      padding: 1.8rem 1rem 2.4rem;
    }
  }

  .checkout-header{
    display:flex;
    align-items:flex-start;
    justify-content:space-between;
    gap:1rem;
    margin-bottom:1.75rem;
    flex-wrap:wrap;
  }
  .checkout-header-main{
    max-width:100%;
  }

  .checkout-title {
    font-size: clamp(1.8rem, 4.4vw, 2.3rem);
    font-weight: 800;
    letter-spacing: -0.03em;
    color: var(--text-primary);
  }

  .checkout-subtitle {
    margin-top: 0.5rem;
    font-size: 0.9rem;
    color: var(--text-muted);
    max-width: 480px;
  }

  .checkout-header-chip{
    padding:0.65rem 0.9rem;
    border-radius:999px;
    border:1px solid rgba(243,185,58,0.3);
    background:radial-gradient(circle at top, rgba(243,185,58,0.18), rgba(10,10,10,0.95));
    font-size:0.8rem;
    display:inline-flex;
    align-items:center;
    gap:0.35rem;
    white-space:nowrap;
  }
  .checkout-header-chip span:first-child{
    color:var(--text-muted-2);
  }
  .checkout-header-chip span:last-child{
    color:var(--accent);
    font-weight:600;
  }

  /* Mobile meta */
  .checkout-mobile-meta{
    display:flex;
    align-items:center;
    gap:1rem;
    padding:1rem 1.25rem;
    border-radius:var(--radius-lg);
    border:1px solid var(--checkout-card-border);
    background:linear-gradient(135deg, rgba(15,15,15,0.92), rgba(10,10,10,0.88));
    box-shadow:var(--shadow-soft);
    margin-bottom:1.25rem;
  }
  .checkout-mobile-meta .meta-block{
    display:flex;
    flex-direction:column;
    gap:0.15rem;
  }
  .checkout-mobile-meta .meta-label{
    font-size:0.7rem;
    text-transform:uppercase;
    letter-spacing:0.08em;
    color:var(--text-muted);
  }
  .checkout-mobile-meta .meta-value{
    font-weight:700;
    font-size:1rem;
    color:var(--text-primary);
    white-space:nowrap;
  }
  .checkout-mobile-meta .meta-total{color:var(--accent);}
  .checkout-mobile-meta .meta-link{
    margin-left:auto;
    font-size:0.85rem;
    color:var(--accent);
    text-decoration:underline;
    font-weight:600;
    white-space:nowrap;
  }

  .checkout-card {
    background: linear-gradient(135deg, rgba(12,12,12,0.98), rgba(5,5,5,0.98));
    border: 1px solid var(--checkout-card-border);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-soft);
    overflow: hidden;
  }

  .checkout-card-header {
    padding: 1rem 1.5rem;
    border-bottom: 1px solid var(--checkout-divider);
    background: var(--checkout-card-header-bg);
    font-weight: 600;
    color: var(--text-secondary);
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:0.5rem;
  }

  .order-count {
    font-size: 0.8rem;
    color: var(--text-muted);
    font-weight: 400;
    white-space: nowrap;
  }

  .checkout-card-body {
    padding: 1.5rem;
  }

  .checkout-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 1.5rem;
  }

  /* allow both columns to shrink nicely on small screens */
  .checkout-grid > div{
    min-width:0;
  }

  @media (min-width: 960px) {
    .checkout-grid {
      grid-template-columns: minmax(0, 1.35fr) minmax(0, 1fr);
      align-items:flex-start;
    }
  }

  .order-items {
    list-style: none;
    padding: 0;
    margin: 0;
  }

  .order-item {
    padding: 0.9rem 0;
    border-bottom: 1px solid var(--checkout-divider);
    display: flex;
    align-items: center;
    gap: 0.85rem;
  }

  .order-item:last-child {
    border-bottom: none;
  }

  .order-item-media{
    flex:0 0 auto;
  }

  .order-item-image {
    width: 4rem;
    height: 4rem;
    border-radius: var(--radius);
    border: 1px solid var(--checkout-divider);
    box-shadow: inset 0 2px 4px rgba(0,0,0,0.3);
    display:block;
    background: radial-gradient(circle at 30% 0, rgba(243,185,58,0.18), #050505);
    object-fit: contain;
    object-position: center;
    padding: 4px;
  }

  .order-item-details {
    flex: 1;
    min-width: 0;
  }

  .order-item-row{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:0.75rem;
  }

  .order-item-name {
    color: var(--text-primary);
    font-weight: 600;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    font-size:0.9rem;
  }

  .order-item-meta {
    margin-top: 0.25rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.75rem;
    font-size: 0.82rem;
    flex-wrap: wrap;
  }

  .order-item-qty {
    color: var(--text-muted);
  }
  .order-item-qty span{
    font-weight:500;
    color:var(--text-secondary);
  }

  .order-item-sku {
    font-size: 0.75rem;
    color: var(--text-muted-2);
  }

  .order-item-price {
    font-size: 0.9rem;
    color: var(--accent);
    white-space: nowrap;
    font-weight:600;
  }

  .order-summary-line {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-top: 0.5rem;
    color: var(--text-secondary);
    font-size:0.9rem;
  }

  .order-summary-line.total {
    margin-top: 1.5rem;
    padding-top: 1.25rem;
    border-top: 1px solid var(--checkout-divider);
    font-size: 1.05rem;
    font-weight: 600;
  }

  .order-summary-line.total .amount {
    color: var(--accent);
    font-weight: 600;
  }

  .summary-amount-muted{
    font-weight:500;
    color:var(--text-muted-2);
  }

  .form-group {
    margin-bottom: 1rem;
  }

  .form-label {
    display: block;
    font-size: 0.875rem;
    font-weight: 500;
    color: var(--text-secondary);
    margin-bottom: 0.25rem;
  }

  .form-input {
    width: 100%;
    padding: 0.75rem;
    border-radius: var(--radius);
    background: var(--checkout-input-bg);
    border: 1px solid var(--checkout-input-border);
    color: var(--text-primary);
    font-size: 0.95rem;
    transition: all var(--trans);
  }

  .delivery-toggle {
    display: flex;
    align-items: center;
    gap: 0.65rem;
    padding: 0.65rem 0.75rem;
    border-radius: var(--radius);
    border: 1px solid rgba(243, 185, 58, 0.2);
    background: rgba(17, 20, 24, 0.55);
    color: var(--text-primary);
    font-size: 0.9rem;
    cursor: pointer;
  }

  .delivery-toggle input {
    width: 16px;
    height: 16px;
    accent-color: var(--accent);
  }

  .delivery-request-group textarea:disabled {
    opacity: 0.6;
    cursor: not-allowed;
  }

  .form-input::placeholder {
    color: var(--text-muted-2);
  }

  .form-input:focus {
    outline: none;
    border-color: var(--accent);
    box-shadow: 0 0 0 3px var(--focus-color);
  }

  .form-hint {
    margin-top: 0.25rem;
    font-size: 0.75rem;
    color: var(--text-muted-2);
  }

  .msisdn-row{
    display:flex;
    align-items:center;
    gap:0.5rem;
  }
  .msisdn-prefix{
    padding:0.75rem 0.9rem;
    border-radius:var(--radius);
    background:#050505;
    border:1px solid var(--checkout-input-border);
    font-size:0.88rem;
    color:var(--text-muted-2);
    white-space:nowrap;
  }
  .saved-momo-list{
    display:grid;
    gap:0.5rem;
  }
  .saved-momo-item{
    display:flex;
    align-items:center;
    gap:0.7rem;
    padding:0.7rem 0.9rem;
    border-radius:var(--radius);
    border:1px solid var(--checkout-input-border);
    background:rgba(255,255,255,0.04);
    cursor:pointer;
  }
  .saved-momo-item:hover{
    border-color:rgba(255,255,255,0.18);
  }
  .saved-momo-radio{
    width:1.1rem;height:1.1rem;
    accent-color:var(--accent);
  }
  .saved-momo-label{
    color:var(--text-color);
    font-weight:600;
    font-size:0.98rem;
  }

  .alert {
    padding: 0.75rem 1rem;
    border-radius: 0.5rem;
    font-size: 0.82rem;
    border: 1px solid;
    margin-bottom: 0.75rem;
  }

  .alert.hidden {
    display: none;
  }

  .alert-error {
    background: var(--error-bg);
    border-color: var(--error-border);
    color: var(--error-text);
  }

  .alert-success {
    background: var(--success-bg);
    border-color: var(--success-border);
    color: var(--success-text);
  }

  .alert-warning {
    background: var(--warning-bg);
    border-color: var(--warning-border);
    color: var(--warning-text);
  }

  .btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.75rem;
    padding: 0.75rem 1.5rem;
    border-radius: var(--radius);
    font-weight: 600;
    font-size: 0.95rem;
    cursor: pointer;
    transition: all var(--trans);
    border: none;
  }

  .btn-primary {
    background: linear-gradient(to bottom, var(--accent), var(--accent-strong));
    color: #000;
    box-shadow: 0 4px 12px rgba(243,185,58,0.3);
  }

  .btn-primary:hover {
    opacity: 0.95;
    transform: translateY(-1px);
    box-shadow: 0 6px 16px rgba(243,185,58,0.4);
  }

  .btn-primary:disabled {
    opacity: 0.5;
    cursor: not-allowed;
    transform: none;
  }

  .btn-secondary {
    background: linear-gradient(135deg, rgba(30,30,30,0.6), rgba(20,20,20,0.9));
    color: var(--accent);
    border: 1px solid rgba(243,185,58,0.25);
  }

  .btn-secondary:hover {
    background: linear-gradient(135deg, rgba(40,35,30,0.8), rgba(25,20,15,0.95));
    border-color: rgba(243,185,58,0.4);
  }

  .info-box {
    margin-top: 1rem;
    padding: 0.9rem 1rem;
    background: var(--checkout-card-bg);
    border: 1px solid var(--checkout-card-border);
    border-radius: var(--radius-lg);
    font-size: 0.84rem;
    color: var(--text-muted);
  }

  .info-box-title {
    font-weight: 500;
    color: var(--text-secondary);
    margin-bottom: 0.25rem;
  }

  .empty-state {
    background: var(--checkout-card-bg);
    border: 1px solid var(--checkout-card-border);
    border-radius: var(--radius-lg);
    padding: 1.4rem 1.3rem;
    display: flex;
    align-items: center;
    gap: 1rem;
    box-shadow:var(--shadow-soft);
  }

  .empty-state-text {
    flex: 1;
    color: var(--text-secondary);
  }
  .empty-state-text h2{
    font-size:1.05rem;
    margin-bottom:0.25rem;
  }
  .empty-state-text p{
    font-size:0.85rem;
    color:var(--text-muted-2);
  }

  .payment-info {
    margin-bottom: 1.25rem;
    padding-bottom: 1.25rem;
    border-bottom: 1px solid var(--checkout-divider);
  }

  .payment-info-label {
    font-size: 0.85rem;
    color: var(--text-muted);
    margin-bottom: 0.25rem;
  }

  .payment-info-value {
    font-weight: 500;
    color: var(--text-primary);
    font-size:0.95rem;
  }

  .payment-info-value .email {
    color: var(--text-muted);
    font-size: 0.85rem;
  }

  .payment-method-text {
    font-size: 0.85rem;
    color: var(--text-secondary);
    margin-bottom:0.4rem;
  }

  .payment-method-empty{
    color:var(--text-muted-2);
  }

  .payment-method-text .highlight {
    font-weight: 500;
    color: var(--accent);
  }

  .payment-method-text .detail {
    color: var(--text-muted);
  }

  .link {
    color: var(--accent);
    transition: color var(--trans);
  }

  .link:hover {
    color: var(--accent-strong);
  }

  .manage-link{
    font-size:0.85rem;
    display:inline-flex;
    margin-top:0.2rem;
  }

  .terms-text {
    font-size: 0.75rem;
    color: var(--text-muted-2);
    margin-top: 1rem;
    line-height:1.4;
  }

  .checkout-pay-footer{
    margin-top:1.25rem;
  }
  .checkout-pay-footer-inner{
    display:flex;
    flex-direction:column;
    gap:0.4rem;
  }
  .checkout-pay-footer-meta{
    display:flex;
    align-items:center;
    gap:0.4rem;
    font-size:0.75rem;
    color:var(--text-muted-2);
  }
  .checkout-pay-footer-meta i{
    font-size:0.75rem;
    color:var(--accent);
  }

  .checkout-form{
    margin-top:1rem;
  }

  .payment-total-line{
    margin-top:1.1rem;
    padding-top:1.1rem;
  }

  .app-bottom-nav{
    position:fixed;
    left:0;
    right:0;
    bottom:0;
    height:var(--bottom-nav-h);
    background:rgba(10,10,10,0.96);
    border-top:1px solid rgba(243,185,58,0.18);
    backdrop-filter:blur(10px);
    -webkit-backdrop-filter:blur(10px);
    display:none;
    align-items:center;
    justify-content:space-around;
    z-index:80;
    padding-bottom:env(safe-area-inset-bottom, 0px);
  }
  .bn-item{
    position:relative;
    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:center;
    gap:4px;
    color:#e8eef1;
    font-size:11px;
    font-weight:600;
    min-width:56px;
    transition:color .2s var(--ease);
  }
  .bn-item .ico{
    width:22px;
    height:22px;
    display:block;
  }
  .bn-item.active,
  .bn-item:focus{
    color:var(--accent-strong);
  }
  .bn-count{
    position:absolute;
    top:6px;
    right:16px;
    min-width:18px;
    height:18px;
    padding:0 6px;
    border-radius:999px;
    background:var(--accent-strong);
    color:#111;
    font-size:11px;
    font-weight:700;
    line-height:1;
    display:flex;
    align-items:center;
    justify-content:center;
    box-shadow:0 6px 16px rgba(0,0,0,0.45);
  }

  .md-hidden{display:block}
  .md-flex{display:none}
  @media(min-width:768px){ .md-hidden{display:none} .md-flex{display:flex} }
  .lg-flex{display:none}
  @media(min-width:1024px){ .lg-flex{display:flex} }
  @media(min-width:1024px){ :root{ --desktop-header-h:52px } }

  @media (max-width: 1023px){
    header.site-header{ display:none; }
    .checkout-main{
      padding-top:calc(env(safe-area-inset-top, 0px) + 1.25rem);
    }
  }

  @media (max-width: 640px) {
    .checkout-main{
      padding-top:calc(env(safe-area-inset-top, 0px) + 0.85rem);
      padding-bottom:calc(var(--bottom-nav-h, 64px) + env(safe-area-inset-bottom) + 1rem);
    }

    body{
      padding-bottom:calc(var(--bottom-nav-h, 64px) + env(safe-area-inset-bottom, 0px));
    }

    .app-bottom-nav{display:flex;}

    .checkout-card{
      border-radius:14px;
    }

    .checkout-card-body{
      padding:0.9rem 0.9rem 4rem; /* tighter on mobile so it fits horizontally */
    }

    .order-item{
      padding:0.8rem 0;
      align-items:flex-start;
      gap:0.75rem;
    }

    .order-item-image{
      width:3.3rem;
      height:3.3rem;
    }

    .order-item-row{
      align-items:flex-start;
    }

    .order-item-meta{
      flex-direction:column;
      align-items:flex-start;
      gap:0.25rem;
    }

    .order-summary-line{
      flex-direction:row;
      align-items:flex-start;
      gap:0.35rem;
    }

    .order-summary-line > div:first-child{
      font-size:0.85rem;
    }

    .checkout-header{
      margin-bottom:1.35rem;
    }

    .checkout-pay-footer{
      position:sticky;
      bottom:calc(var(--bottom-nav-h, 64px) + env(safe-area-inset-bottom));
      left:0;
      right:0;
      margin-top:1.1rem;
      padding-top:0.75rem;
      background:linear-gradient(to top,#000 70%, transparent);
      z-index:5;
    }
    .checkout-pay-footer-inner{
      background:#050505;
      border-radius:14px;
      border:1px solid var(--checkout-card-border);
      padding:0.75rem 0.9rem 0.85rem;
      box-shadow:0 -10px 30px rgba(0,0,0,0.7);
    }
    .checkout-pay-footer .btn-primary{
      width:100%;
    }

    .empty-state{
      flex-direction:column;
      align-items:flex-start;
    }
    .empty-state .btn{
      width:100%;
      justify-content:center;
    }

    .checkout-mobile-meta{
      flex-wrap:wrap;
      gap:0.75rem 1rem;
    }
  }

  /* HEADER ART */
  header.site-header{
    position:fixed;
    top:0;
    left:0;
    right:0;
    z-index:70;
    width:100%;
    height:var(--desktop-header-h, 68px);
    transition:all .35s var(--ease);
    background: linear-gradient(135deg, rgba(10,10,10,0.9) 0%, rgba(20,15,10,0.95) 45%, rgba(15,10,5,0.9) 100%);
    border-bottom:2px solid transparent;
    backdrop-filter: blur(20px) saturate(120%);
    -webkit-backdrop-filter: blur(20px) saturate(120%);
    overflow:visible;
  }

  header.site-header::before {
    content: '';
    position: absolute;
    bottom: -2px;
    left: -100%;
    width: 300%;
    height: 2px;
    background: linear-gradient(90deg,
      transparent 0%,
      var(--accent) 25%,
      var(--accent-strong) 50%,
      var(--accent) 75%,
      transparent 100%);
    animation: borderFlow 8s linear infinite;
    opacity: 0.6;
    z-index: 1;
  }

  @keyframes borderFlow {
    0% { left: -100%; }
    100% { left: 100%; }
  }

  header.site-header::after {
    content: '';
    position: absolute;
    top: 50%;
    left: 20%;
    width: 150px;
    height: 150px;
    background: radial-gradient(circle, var(--accent-glow) 0%, transparent 70%);
    border-radius: 50%;
    animation: orbFloat 15s ease-in-out infinite;
    pointer-events: none;
    filter: blur(40px);
    opacity: 0.3;
    transform: translateY(-50%);
    z-index: 0;
  }

  @keyframes orbFloat {
    0%, 100% { transform: translate(0, -50%) scale(1); }
    33% { transform: translate(30px, calc(-50% + 10px)) scale(1.1); }
    66% { transform: translate(-20px, calc(-50% - 5px)) scale(0.9); }
  }

  header.site-header.scrolled{
    background: linear-gradient(135deg, rgba(5,5,5,0.98) 0%, rgba(15,10,8,0.98) 50%, rgba(10,8,5,0.98) 100%);
    box-shadow: 0 10px 40px rgba(243,185,58,0.12), 0 20px 60px rgba(0,0,0,0.9);
    border-bottom-color: rgba(243,185,58,0.2);
  }

  .header-inner{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:10px;
    padding:8px 0;
    height:100%;
    position:relative;
    z-index:2;
  }

  .logo-wrap{
    display:flex;
    align-items:center;
    gap:10px;
    padding:6px;
    border-radius:12px;
    transition:transform .35s var(--ease), filter .35s var(--ease);
    position:relative;
    z-index:2;
  }

  .logo-wrap::before {
    content: '';
    position: absolute;
    inset: -4px;
    background: radial-gradient(circle at center, var(--accent-glow), transparent);
    border-radius: 14px;
    opacity: 0;
    transition: opacity .35s var(--ease);
    z-index: -1;
    filter: blur(12px);
  }

  .logo-wrap:hover {
    transform:translateY(-2px);
  }

  .logo-wrap:hover::before {
    opacity: 1;
  }

  .logo-badge{
    position:relative;
    padding:8px;
    border-radius:12px;
    background: linear-gradient(135deg, rgba(243,185,58,0.16), rgba(251,191,36,0.08));
    border: 1px solid rgba(243,185,58,0.35);
    box-shadow:
      0 4px 14px rgba(0,0,0,0.6),
      inset 0 1px 0 rgba(255,255,255,0.12),
      0 0 20px rgba(243,185,58,0.12);
    display:flex;
    align-items:center;
    justify-content:center;
    width:36px;
    height:36px;
    animation: logoGlow 3s ease-in-out infinite;
  }

  @keyframes logoGlow {
    0%, 100% { box-shadow: 0 4px 14px rgba(0,0,0,0.6), inset 0 1px 0 rgba(255,255,255,0.12), 0 0 20px rgba(243,185,58,0.12); }
    50% { box-shadow: 0 4px 14px rgba(0,0,0,0.6), inset 0 1px 0 rgba(255,255,255,0.12), 0 0 30px rgba(243,185,58,0.3); }
  }

  .logo-badge img{
    display:block;
    width:20px;
    height:20px;
    border-radius:6px;
    object-fit:cover;
    filter:brightness(1.1) drop-shadow(0 2px 4px rgba(0,0,0,0.5));
  }

  .logo-dot{
    position:absolute;
    top:-3px;
    right:-3px;
    width:10px;
    height:10px;
    background:#10b981;
    border-radius:999px;
    box-shadow:0 0 0 2px rgba(0,0,0,0.8), 0 0 10px rgba(16,185,129,0.5);
    animation:dotPulse 2000ms infinite;
    z-index: 10;
  }

  @keyframes dotPulse{
    0%{transform:scale(1); box-shadow:0 0 0 2px rgba(0,0,0,0.8), 0 0 10px rgba(16,185,129,0.5);}
    50%{transform:scale(1.2); box-shadow:0 0 0 3px rgba(0,0,0,0.8), 0 0 20px rgba(16,185,129,0.8);}
    100%{transform:scale(1); box-shadow:0 0 0 2px rgba(0,0,0,0.8), 0 0 10px rgba(16,185,129,0.5);}
  }

  .logo-text{display:none}
  @media(min-width:480px){ .logo-text{display:block} }
  .logo-title{
    font-size:15px;
    font-weight:800;
    line-height:1.2;
    background: linear-gradient(135deg, #fef3c7, var(--accent-strong), #fde68a);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    letter-spacing: 0.5px;
    filter: drop-shadow(0 0 10px var(--accent-glow));
  }
  .logo-sub{
    font-size:11px;
    opacity:.7;
    line-height:1.3;
    color:var(--text-muted-2);
    font-weight:500;
    letter-spacing: 0.3px;
  }

  .spacer{flex:1;min-width:8px}

  .header-actions{
    display:flex;
    align-items:center;
    gap:8px;
    position:relative;
    z-index:2;
  }

  .hbtn{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap:8px;
    min-height:32px;
    height:32px;
    padding:0 14px;
    border-radius:11px;
    border:1px solid rgba(243,185,58,0.15);
    background:#000000;
    color:#e6eef0;
    cursor:pointer;
    transition:all .25s var(--ease);
    box-shadow:
      0 4px 12px rgba(0,0,0,0.5),
      inset 0 1px 0 rgba(255,255,255,0.05);
    -webkit-tap-highlight-color: transparent;
    font-weight:500;
    font-size:13px;
    position:relative;
    overflow:hidden;
  }

  .hbtn::before {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, var(--accent-glow), transparent);
    opacity: 0;
    transition: opacity .25s var(--ease);
    border-radius: 11px;
    z-index: 0;
  }

  .hbtn > * {
    position: relative;
    z-index: 1;
  }

  .hbtn:hover {
    transform: translateY(-2px);
    box-shadow:
      0 8px 24px rgba(0,0,0,0.6),
      0 0 30px rgba(243,185,58,0.2),
      inset 0 1px 0 rgba(255,255,255,0.1);
    background:#050505;
    border-color: rgba(243,185,58,0.4);
  }

  .hbtn:hover::before {
    opacity: 0.3;
  }

  .hbtn:active {
    transform: translateY(-1px);
  }

  .hbtn .icon{
    width:18px;
    height:18px;
    display:inline-block;
    flex:0 0 auto;
    opacity:.95;
    filter: drop-shadow(0 1px 2px rgba(0,0,0,0.3));
  }

  .user-avatar{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    width:20px;
    height:20px;
    border-radius:50%;
    background:#f3b93a;
    color:#111;
    font-weight:900;
    font-size:11px;
    flex:0 0 auto;
  }

  .badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 18px;
    height: 18px;
    padding: 0 5px;
    border-radius: 999px;
    background: var(--accent);
    color: #000;
    font-size: 11px;
    font-weight: 700;
    line-height: 1;
  }

  .dropdown{position:relative}
  .dropdown-panel{
    position:absolute;
    top:calc(100% + 10px);
    right:0;
    min-width:240px;
    border-radius:16px;
    overflow:hidden;
    border:1px solid rgba(243,185,58,0.2);
    backdrop-filter: blur(16px) saturate(120%);
    -webkit-backdrop-filter: blur(16px) saturate(120%);
    background: linear-gradient(135deg, rgba(15,15,15,0.98), rgba(20,18,15,0.98));
    box-shadow:
      0 20px 60px rgba(0,0,0,0.8),
      0 0 40px rgba(243,185,58,0.1),
      inset 0 1px 0 rgba(255,255,255,0.05);
    display:none;
    transform-origin: top right;
    transition: opacity .2s var(--ease), transform .2s var(--ease);
    opacity:0;
    transform: translateY(-6px) scale(.98);
    z-index: 100;
  }
  .dropdown.open .dropdown-panel{ display:block; opacity:1; transform: translateY(0) scale(1); }

  .dropdown-list {
    max-height: 350px;
    overflow-y: auto;
  }

  .dropdown-item{
    width:100%;
    display:flex;
    align-items:center;
    gap:6px;
    text-align:left;
    padding:10px 14px;
    color:#e9eef0;
    background:transparent;
    border:none;
    cursor:pointer;
    font-size:13px;
    transition:all .2s var(--ease);
    position:relative;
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
  .dropdown-item:hover {
    background: rgba(243,185,58,0.08);
    transform: translateX(3px);
    color: var(--accent-strong);
  }
  .dropdown-item:hover::before {
    opacity: 1;
  }

  .dropdown-head{
    padding:12px 14px;
    border-bottom:1px solid rgba(243,185,58,0.15);
    color:#eef4f6;
    background: linear-gradient(180deg, rgba(243,185,58,0.05), transparent);
  }
  .dropdown-head-title {
    font-weight: 600;
    font-size: 14px;
  }
  .dropdown-muted{color:var(--text-muted);font-size:12px;margin-top:4px}
  .dropdown-contact-list{
    padding:6px;
    display:flex;
    flex-direction:column;
    gap:2px;
  }

  @media (max-width:768px){
    .contact-dd{
      display:none;
    }
  }
</style>

@endpush

@push('scripts')
<script>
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
    const elContactDropdown = document.getElementById('contact-dropdown');
    const elContactToggle = document.getElementById('contact-toggle');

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

    document.addEventListener('click', (e) => {
      const target = e.target;
      if (!(target instanceof Element)) return;
      const wrap = target.closest('[data-dropdown]');
      document.querySelectorAll('.dropdown.open').forEach(d => {
        if (d !== wrap) d.classList.remove('open');
      });
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') {
        document.querySelectorAll('.dropdown.open').forEach(d => d.classList.remove('open'));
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

    elUserToggle?.addEventListener('click', (e) => {
      e.stopPropagation();
      const willOpen = !elUserDropdown.classList.contains('open');
      openDropdown(elUserDropdown, willOpen);
    });

    elContactToggle?.addEventListener('click', function(e) {
      e.stopPropagation();
      const dd = elContactDropdown;
      const willOpen = dd && !dd.classList.contains('open');
      if (dd) openDropdown(dd, willOpen);
    });

    let scrollT;
    function onScroll() {
      if (!elHeader) return;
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
    onScroll();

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
        const res = await fetch('/api/categories', { headers: { Accept: 'application/json' } });
        if (!res.ok) throw new Error('network');
        const data = await res.json();
        if (!Array.isArray(data)) throw new Error('bad-data');
        const cats = data
          .filter(c => c && (typeof c.is_active === 'undefined' || c.is_active));
        if (cats.length === 0) throw new Error('empty');

        if (elCatItems) {
          elCatItems.innerHTML = '';
          cats.forEach(c => {
            const slug = (c.slug || String(c.name||'').toLowerCase().replace(/\s+/g,'-'));
            const a = document.createElement('a');
            a.className = 'dropdown-item';
            a.href = '/categories/' + slug;
            a.setAttribute('data-cat', slug);
            a.textContent = c.name || slug;
            a.tabIndex = 0;
            elCatItems.appendChild(a);
          });
          elCatItems.querySelectorAll('[data-cat]').forEach(el => {
            el.addEventListener('click', (ev) => {
              const slug = ev.currentTarget.getAttribute('data-cat');
              if (slug && elCatLabel) {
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

        if (elCatItems) {
          elCatItems.innerHTML = '';
          fallback.forEach(c => {
            const a = document.createElement('a');
            a.className = 'dropdown-item';
            a.href = '/categories/' + c.slug;
            a.setAttribute('data-cat', c.slug);
            a.textContent = c.name;
            elCatItems.appendChild(a);
          });
          elCatItems.querySelectorAll('[data-cat]').forEach(el=>{
            el.addEventListener('click', (ev) => {
              const slug = ev.currentTarget.getAttribute('data-cat');
              if (slug && elCatLabel) {
                selectedCategory = slug;
                elCatLabel.textContent = slug.charAt(0).toUpperCase() + slug.slice(1);
                openDropdown(elCatDropdown, false);
              }
            });
          });
        }
      }
    }

    async function loadRewardsPanel() {
      try {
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
        if(!list) return;
        list.innerHTML = '';
        if(!offers || offers.length === 0){
          const d = document.createElement('div');
          d.className = 'dropdown-item';
          d.style.cursor = 'default';
          d.style.opacity = '0.6';
          d.textContent = 'No offers available right now.';
          list.appendChild(d);
          setRewardsCount(0);
          return;
        }
        offers.forEach(o=>{
          const it = document.createElement('a');
          it.className = 'dropdown-item';
          it.href = o.url || ('/offers/' + (o.id || ''));
          it.textContent = o.title || o.name || ('Offer ' + (o.id || ''));
          list.appendChild(it);
        });
        setRewardsCount(offers.length);
      } catch(e){ /* ignore */ }
    }

    setRewardsCount(0);
    loadCategories();
    loadRewardsPanel();
  })();
</script>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('checkout-payment-form');
  if (!form) return;

  const submitBtn = form.querySelector('button[type="submit"]');
  const deliveryToggle = document.getElementById('delivery-request-toggle');
  const deliveryNote = document.getElementById('delivery-request-note');
  const errorBox = document.getElementById('checkout-error');
  const statusBox = document.getElementById('checkout-status');
  const successBox = document.getElementById('checkout-success');
  const savedMomoRadios = document.querySelectorAll('input[name="saved_momo_choice"]');
  const msisdnInput = document.getElementById('checkout-msisdn');
  let pollTimer = null;

  const showBox = (box, message) => {
    if (!box) return;
    box.textContent = message;
    box.classList.remove('hidden');
  };

  const hideBox = (box) => {
    if (!box) return;
    box.classList.add('hidden');
    box.textContent = '';
  };

  const resetFeedback = () => {
    hideBox(errorBox);
    hideBox(statusBox);
    hideBox(successBox);
  };

  const enableButton = () => {
    submitBtn.disabled = false;
    submitBtn.textContent = 'Confirm and Pay with MTN MoMo';
  };

  const disableButton = () => {
    submitBtn.disabled = true;
    submitBtn.textContent = 'Sending request…';
  };

  const syncDeliveryNote = () => {
    if (!deliveryNote) return;
    const enabled = Boolean(deliveryToggle && deliveryToggle.checked);
    deliveryNote.disabled = !enabled;
    if (!enabled) {
      deliveryNote.value = '';
    }
  };

  if (deliveryToggle) {
    deliveryToggle.addEventListener('change', syncDeliveryNote);
    syncDeliveryNote();
  }

  if (savedMomoRadios.length && msisdnInput) {
    const syncFromRadio = (radio) => {
      if (!radio) return;
      const selected = radio.value || '';
      if (selected) {
        msisdnInput.value = selected;
        msisdnInput.readOnly = true;
      } else {
        msisdnInput.readOnly = false;
        msisdnInput.focus();
      }
    };

    savedMomoRadios.forEach(radio => {
      radio.addEventListener('change', () => {
        if (radio.checked) syncFromRadio(radio);
      });
    });

    const checked = Array.from(savedMomoRadios).find(r => r.checked);
    if (checked) {
      syncFromRadio(checked);
    }
  }

  form.addEventListener('submit', async (event) => {
    event.preventDefault();
    resetFeedback();

    const confirmed = await (window.AppConfirm
      ? window.AppConfirm('Do you want to confirm and pay with MTN MoMo?')
      : Promise.resolve(true));
    if (!confirmed) {
      enableButton();
      return;
    }

    disableButton();

    if (pollTimer) {
      clearInterval(pollTimer);
      pollTimer = null;
    }

    const formData = new FormData(form);

    try {
      const response = await fetch(form.action, {
        method: 'POST',
        body: formData,
        headers: { 'Accept': 'application/json' },
        credentials: 'same-origin',
      });
      const payload = await response.json();

      if (!response.ok) {
        const message = extractErrorMessage(payload) || 'Unable to start the payment, please try again.';
        showBox(errorBox, message);
        enableButton();
        return;
      }

      showBox(statusBox, payload.message || 'Payment request sent. Check your phone and approve the MTN MoMo prompt.');
      pollPaymentStatus(payload.status_url, formData.get('_token'));
    } catch (error) {
      console.error(error);
      showBox(errorBox, 'Network error while contacting the payment gateway. Please try again.');
      enableButton();
    }
  });

  function extractErrorMessage(payload) {
    if (!payload) return null;
    if (payload.message && !payload.errors) return payload.message;
    if (payload.errors) {
      const firstKey = Object.keys(payload.errors)[0];
      if (firstKey && payload.errors[firstKey]?.length) {
        return payload.errors[firstKey][0];
      }
    }
    return null;
  }

  function pollPaymentStatus(url, token) {
    if (!url) {
      enableButton();
      return;
    }

    pollTimer = setInterval(async () => {
      try {
        const resp = await fetch(url, {
          headers: { 'Accept': 'application/json' },
          credentials: 'same-origin',
        });
        if (!resp.ok) return;

        const data = await resp.json();

        if (data.status === 'completed') {
          clearInterval(pollTimer);
          pollTimer = null;
          hideBox(statusBox);
          showBox(successBox, 'Payment confirmed! Thank you for shopping with Toonga.');
          await clearCart(token);
          enableButton();
        } else if (['failed', 'cancelled'].includes(data.status)) {
          clearInterval(pollTimer);
          pollTimer = null;
          hideBox(statusBox);
          const reason = data.failure_reason || 'The payment request was not approved.';
          showBox(errorBox, reason);
          enableButton();
        } else {
          showBox(statusBox, 'Waiting for MTN confirmation…');
        }
      } catch (err) {
        console.error(err);
      }
    }, 4000);
  }

  async function clearCart(token) {
    try {
      await fetch('{{ route('cart.clear') }}', {
        method: 'POST',
        headers: {
          'Accept': 'application/json',
          'X-CSRF-TOKEN': token,
        },
        credentials: 'same-origin',
      });
    } catch (e) {
      console.warn('Failed to clear cart after payment', e);
    }
  }
});
</script>

<script>
  (function(){
    const cartCount = {{ $cartCount }};
    function updateCartBadges(count){
      const safe = Math.min(Math.max(Number(count) || 0, 0), 99);
      const desktopBadge = document.querySelector('.hbtn.cart-link .badge-count');
      if (desktopBadge) {
        if (safe > 0) {
          desktopBadge.style.display = 'flex';
          desktopBadge.textContent = safe;
        } else {
          desktopBadge.style.display = 'none';
        }
      }
      const mobileBadge = document.querySelector('.app-bottom-nav .bn-item[data-nav="cart"] .bn-count');
      if (mobileBadge) {
        if (safe > 0) {
          mobileBadge.style.display = 'flex';
          mobileBadge.textContent = safe;
        } else {
          mobileBadge.style.display = 'none';
        }
      }
    }
    updateCartBadges(cartCount);
  })();
</script>

<script>
  (function(){
    const payButton = document.getElementById('toongaOpenNavBottom');
    if (!payButton) return;
    payButton.addEventListener('click', (event) => {
      event.preventDefault();
      const headerPayButton = document.getElementById('toongaOpenNav');
      if (headerPayButton) {
        headerPayButton.click();
        return;
      }
      window.location.href = '/pay/toonga/form';
    });
  })();
</script>
@endpush
