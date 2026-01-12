<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>{{ $ticket->ticket_name }} | Toonga Marketplace</title>
  <link rel="icon" type="image/png" href="{{ asset('image/logo.png') }}">
  <link rel="shortcut icon" type="image/png" href="{{ asset('image/logo.png') }}">
  <link rel="apple-touch-icon" href="{{ asset('image/logo.png') }}">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

    :root {
      --bg: #000;
      --header-h: 56px;
      --accent: #f3b93a;
      --accent-strong: #f59e0b;
      --accent-glow: rgba(243,185,58,0.25);
      --ease: cubic-bezier(.2,.9,.25,1);
    }
    * { box-sizing:border-box; margin:0; padding:0; font-family: 'Plus Jakarta Sans', 'Inter', system-ui, sans-serif; }
    html, body { height:100%; background:#030205; color:#fff; -webkit-font-smoothing:antialiased; }
    body { padding-top: var(--header-h); background:#01010d; }

    header.site-header {
      position:fixed; top:0; left:0; right:0; height:var(--header-h);
      background: linear-gradient(135deg, rgba(10,10,10,0.9) 0%, rgba(20,15,10,0.95) 50%, rgba(15,10,5,0.9) 100%);
      border-bottom:2px solid transparent;
      z-index:90;
      padding:0 24px;
      display:flex;
      align-items:center;
      justify-content:space-between;
      backdrop-filter:blur(20px) saturate(120%);
    }
    header.site-header::before{
      content:''; position:absolute; bottom:-2px; left:-100%; width:300%; height:2px;
      background:linear-gradient(90deg, transparent 0%, var(--accent) 25%, var(--accent-strong) 50%, var(--accent) 75%, transparent 100%);
      animation:borderFlow 8s linear infinite;
      opacity:0.7;
    }
    header.site-header::after{
      content:''; position:absolute; top:50%; left:20%; width:150px; height:150px;
      background:radial-gradient(circle, var(--accent-glow) 0%, transparent 70%);
      border-radius:50%; filter:blur(40px); transform:translateY(-50%);
      animation:orbFloat 15s ease-in-out infinite;
      opacity:0.35;
      pointer-events:none;
    }
    @keyframes borderFlow{0%{left:-100%}100%{left:100%}}
    @keyframes orbFloat{0%,100%{transform:translate(0,-50%) scale(1)}33%{transform:translate(30px,calc(-50%+10px)) scale(1.1)}66%{transform:translate(-20px,calc(-50%-5px)) scale(0.9)}}
    .header-left { display:flex; align-items:center; gap:10px; }
    .logo-badge { width:40px; height:40px; border-radius:50%; background:var(--accent); display:flex; align-items:center; justify-content:center; }
    .logo-badge img { width:22px; height:22px; }
    .logo-title { font-size:18px; font-weight:700; color:#fff; }
    .logo-sub { font-size:12px; color:#d4d4d4; letter-spacing:0.2em; }
    .header-nav { display:flex; gap:18px; margin-left:32px; }
    .header-nav a { color:#fff; font-weight:500; font-size:14px; text-transform:uppercase; letter-spacing:0.2em; text-decoration:none; }
    .header-actions { display:flex; gap:12px; align-items:center; }
    .hbtn { border:1px solid rgba(255,255,255,0.15); padding:8px 16px; border-radius:999px; background:rgba(0,0,0,0.2); color:#fff; cursor:pointer; }
    .header-actions .cart-pill { display:flex; align-items:center; gap:6px; padding:6px 12px; border-radius:999px; background:#0a0a0a; border:none; }
    .badge-round { width:28px; height:28px; border-radius:50%; background:var(--accent); display:flex; align-items:center; justify-content:center; color:#05010f; font-weight:700; }
    main { min-height:calc(100vh - var(--header-h)); background:#05010f; padding: var(--header-h) 0 60px; }
    .modal-overlay {
      position:fixed;
      inset:0;
      background:rgba(0,0,0,0.65);
      display:flex;
      align-items:center;
      justify-content:center;
      padding:20px;
      z-index:100;
      opacity:0;
      pointer-events:none;
      transition:opacity 0.3s ease;
    }
    .modal-overlay.active {
      opacity:1;
      pointer-events:auto;
    }
    .modal-card {
      background:#0c0318;
      border-radius:30px;
      border:1px solid rgba(243,185,58,0.4);
      box-shadow:0 45px 90px rgba(0,0,0,0.65);
      width:100%;
      max-width:480px;
      padding:28px;
      position:relative;
    }
    .modal-close {
      position:absolute;
      top:14px;
      right:14px;
      width:38px;
      height:38px;
      border-radius:50%;
      border:none;
      background:rgba(255,255,255,0.06);
      color:#fff;
      font-size:24px;
      line-height:1;
      cursor:pointer;
    }
    .modal-pay-btn.is-loading {
      opacity:0.7;
    }
  </style>
@php
  use App\Models\UserMomoAccount;
  use Illuminate\Support\Facades\Schema;

  $cartSession = session('cart', []);
  $cartItems = is_array($cartSession) && isset($cartSession['items']) ? $cartSession['items'] : [];
  $cartCount = 0;
  if (is_array($cartItems)) {
    foreach ($cartItems as $item) {
      $cartCount += (int) ($item['quantity'] ?? 0);
    }
  }
  $cartCount = max(0, $cartCount);
  $user = auth()->user();
  $isAuthenticated = (bool) $user;
  $defaultMsisdn = null;
  if ($user && Schema::hasTable('user_momo_accounts')) {
    $defaultAccount = UserMomoAccount::where('user_id', $user->id)
      ->where('is_default', true)
      ->first()
      ?? UserMomoAccount::where('user_id', $user->id)->latest('id')->first();
    $defaultMsisdn = $defaultAccount?->phone;
  }
  $loginUrl = route('login');
@endphp
</head>
<body>
  <header class="site-header">
    <div class="header-left">
      <div class="logo-badge">
        <img src="/image/logo.png" alt="Toonga logo">
      </div>
      <div>
        <div class="logo-title">Toonga</div>
        <div class="logo-sub">Save While Spending</div>
      </div>
      <nav class="header-nav">
        <a href="/categories/beverage">Browse</a>
      </nav>
    </div>
    <div class="header-actions">
      <a href="{{ route('cart.index') }}" class="cart-pill">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2">
          <circle cx="9" cy="21" r="1"/>
          <circle cx="20" cy="21" r="1"/>
          <path d="M1 1h4l2.68 12.39a2 2 0 002 1.61h7.72a2 2 0 002-1.61L21 6H6"/>
        </svg>
        <span>Cart</span>
        <span class="badge-round">{{ $cartCount }}</span>
      </a>
    </div>
  </header>

  <main>
    @php
      $seatClasses = $ticket->seats->pluck('seat_class')->filter()->unique()->values();
      $seatData = $ticket->seats->map(function ($seat) use ($ticket) {
          return [
              'id' => $seat->id,
              'label' => $seat->seat_label,
              'class' => $seat->seat_class,
              'zone' => $seat->zone,
              'row' => $seat->row,
              'price' => $seat->seat_price ?? $ticket->price ?? 0,
              'state' => $seat->is_sold ? 'sold' : ($seat->is_reserved ? 'reserved' : 'available'),
          ];
      });
      $classSummary = [];
      foreach ($seatData as $seat) {
          $cls = $seat['class'] ?? 'Standard';
          if (!isset($classSummary[$cls])) {
              $classSummary[$cls] = ['available' => 0, 'total' => 0];
          }
          $classSummary[$cls]['total']++;
          if ($seat['state'] === 'available') {
              $classSummary[$cls]['available']++;
          }
      }
    @endphp
    <div class="container" style="max-width:1100px; margin:0 auto; padding:40px 20px;">
      <div style="background:rgba(10,10,10,0.8); border-radius:40px; padding:40px; border:1px solid rgba(255,255,255,0.1); box-shadow:0 45px 90px rgba(0,0,0,0.6);">
        <!-- ticket content (reuse existing structure) -->
        <section class="ticket-details">
          <p class="ticket-label" style="font-size:12px; letter-spacing:0.4em; text-transform:uppercase; color:rgba(255,255,255,0.6); margin-bottom:10px;">Concert</p>
          <h1 style="font-size:36px; margin-bottom:6px;">{{ $ticket->ticket_name }}</h1>
          <p style="color:rgba(255,255,255,0.6); margin-bottom:20px;">{{ $ticket->venue_name }} · {{ $ticket->event_date ? \Carbon\Carbon::parse($ticket->event_date)->format('M d, Y') : 'Date pending' }} · {{ $ticket->event_start_time }} - {{ $ticket->event_end_time }}</p>
        </section>
        <div class="ticket-steps" style="margin-bottom:28px; display:flex; gap:12px; flex-wrap:wrap;">
          @foreach(['Start with class','Seats','Zones','Finish'] as $index => $label)
            <span style="padding:8px 18px; border-radius:999px; background:{{ $index===0 ? 'linear-gradient(135deg,#f3b93a,#f59e0b)' : 'rgba(255,255,255,0.05)' }}; color:#fff; font-size:12px; letter-spacing:0.4em; text-transform:uppercase;">{{ $label }}</span>
          @endforeach
        </div>
        <script>
        window.__TICKET_DATA__ = {
          seatData: @json($seatData),
          cartAddUrl: '{{ route('cart.add.ticket') }}',
          checkoutUrl: '{{ route('checkout.index') }}',
          currency: '{{ strtoupper($ticket->currency ?? 'RWF') }}',
          ticketId: {{ $ticket->id }},
          ticketPayUrl: '{{ route('tickets.pay', $ticket) }}',
          isAuthenticated: {{ $isAuthenticated ? 'true' : 'false' }},
          defaultMsisdn: '{{ $defaultMsisdn ? addslashes($defaultMsisdn) : '' }}',
          loginUrl: '{{ $loginUrl }}',
        };
        </script>
        {{-- include ticket UI partial similar earlier --}}
        @include('tickets.partials.ticket-body', ['seatClasses' => $seatClasses, 'classSummary' => $classSummary, 'ticket' => $ticket])
      </div>
    </div>
  </main>
</body>
</html>
