<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>My Account — Toonga Mobile</title>

  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  @vite(['resources/css/app.css', 'resources/js/app.js'])

  <style>
        :root{
          --bottom-nav-h: 64px;
          --accent: #f3b93a;
          --accent-strong: #fbbf24;
          --accent-rgb: 243,185,58;
          --ease: cubic-bezier(.2,.9,.25,1);
          --header-h: 54px;
        }
        @supports(padding:max(0px)){
          body{ padding-bottom: calc(var(--bottom-nav-h) + env(safe-area-inset-bottom)); }
        }
        @supports not (padding:max(0px)){
          body{ padding-bottom: var(--bottom-nav-h); }
        }
    body {
      background: #000000;
      font-family: 'Plus Jakarta Sans', 'Inter', system-ui, sans-serif;
      color: #ffffff;
      padding-top: var(--header-h);
    }

    body.drawer-open{ overflow:hidden; }

    a:focus-visible,
    button:focus-visible{
      outline:2px solid rgba(var(--accent-rgb),0.38);
      outline-offset:2px;
      border-radius:10px;
    }

    input:focus-visible,
    select:focus-visible,
    textarea:focus-visible{
      outline:none;
      border-color:var(--accent) !important;
      box-shadow:0 0 0 2px rgba(var(--accent-rgb),0.20) !important;
    }

    .hidden{ display:none !important; }

    .download-modal{
      position:fixed;
      inset:0;
      z-index:500;
      background:rgba(0,0,0,0.70);
      backdrop-filter:blur(8px);
      display:flex;
      align-items:flex-end;
      justify-content:center;
      padding:14px 14px calc(14px + env(safe-area-inset-bottom));
    }

    .download-modal__panel{
      width:min(520px, 100%);
      border-radius:16px;
      background:radial-gradient(circle at 0 0, rgba(var(--accent-rgb),0.18), transparent 55%), #000;
      border:1px solid rgba(var(--accent-rgb),0.22);
      box-shadow:0 22px 60px rgba(0,0,0,0.92);
      padding:14px;
    }

    .download-modal__top{
      display:flex;
      align-items:flex-start;
      justify-content:space-between;
      gap:10px;
    }

    .download-modal__title{
      font-size:14px;
      font-weight:800;
      color:#fff;
      margin:0;
      line-height:1.2;
    }

    .download-modal__subtitle{
      margin-top:6px;
      font-size:12px;
      color:#aeb6bd;
      line-height:1.35;
    }

    .download-modal__close{
      width:34px;
      height:34px;
      border-radius:12px;
      border:1px solid rgba(148,163,184,0.5);
      background:#000;
      color:#e5e7eb;
      cursor:pointer;
      display:flex;
      align-items:center;
      justify-content:center;
      transition:all .18s var(--ease);
      flex-shrink:0;
    }

    .download-modal__close:hover{
      border-color:rgba(var(--accent-rgb),0.65);
      color:var(--accent);
      transform:translateY(-1px);
    }

    .download-modal__actions{
      display:grid;
      grid-template-columns:1fr;
      gap:10px;
      margin-top:12px;
    }

    @media (min-width: 420px){
      .download-modal__actions{ grid-template-columns:1fr 1fr; }
    }

    .download-modal__btn{
      display:flex;
      align-items:center;
      justify-content:center;
      gap:10px;
      padding:12px 12px;
      border-radius:14px;
      font-weight:800;
      font-size:12px;
      border:1px solid rgba(var(--accent-rgb),0.28);
      background:#020617;
      color:#fff;
      text-decoration:none;
      transition:all .18s var(--ease);
      user-select:none;
    }

    .download-modal__btn:hover{
      transform:translateY(-1px);
      border-color:rgba(var(--accent-rgb),0.6);
      box-shadow:0 14px 34px rgba(0,0,0,0.9), 0 0 18px rgba(var(--accent-rgb),0.22);
    }

    .download-modal__btn i{ font-size:14px; color:var(--accent); }

    .download-modal__note{
      margin-top:10px;
      font-size:11px;
      color:#8b93a0;
    }
    
    /* HEADER */
    .header{
      position:fixed;
      top:0;left:0;right:0;
      height:var(--header-h);
      background:#000000;
      border-bottom:1px solid rgba(15,23,42,0.9);
      backdrop-filter:blur(18px);
      z-index:200;
      box-shadow:0 12px 40px rgba(0,0,0,0.9);
    }

    .header-inner{
      display:flex;
      align-items:center;
      justify-content:space-between;
      height:100%;
      padding:0 10px;
    }

    .logo{
      display:flex;
      align-items:center;
      gap:8px;
      font-weight:800;
      font-size:18px;
      color:var(--accent);
      letter-spacing:.02em;
    }

    .logo img{
      width:26px;
      height:26px;
      border-radius:9px;
    }

    .logo-text{
      display:flex;
      flex-direction:column;
      line-height:1.1;
    }

    .logo-main{
      font-size:15px;
    }

    .logo-sub{
      font-size:10px;
      font-weight:500;
      color:#aeb6bd;
      opacity:.9;
    }

    .header-actions{
      display:flex;
      align-items:center;
      gap:8px;
    }

    .header-pill{
      display:inline-flex;
      align-items:center;
      gap:6px;
      padding:6px 10px;
      border-radius:999px;
      font-size:10px;
      font-weight:600;
      background:radial-gradient(circle at 0 0, rgba(243,185,58,0.4), transparent 55%), #020617;
      border:1px solid rgba(243,185,58,0.45);
      color:#fefce8;
      box-shadow:0 12px 30px rgba(0,0,0,0.85), 0 0 25px rgba(243,185,58,0.35);
      white-space:nowrap;
    }
    .header-pill i{ font-size:9px; }

    .nav-toggle{
      width:32px;
      height:32px;
      background:#000000;
      border:1px solid rgba(55,65,81,0.9);
      border-radius:10px;
      display:flex;
      align-items:center;
      justify-content:center;
      color:#e5e7eb;
      cursor:pointer;
      transition:all 0.22s var(--ease);
      box-shadow:0 10px 26px rgba(0,0,0,0.9);
    }
    .nav-toggle:hover{
      background:#020617;
      border-color:rgba(243,185,58,0.75);
      color:var(--accent);
      transform:translateY(-1px);
    }

    /* DRAWER */
    .app-drawer{
      position:fixed;
      top:var(--header-h);
      right:0;
      bottom:var(--bottom-nav-h);
      width:82%;
      max-width:380px;
      background:#000000;
      border-left:1px solid rgba(var(--accent-rgb),0.18);
      box-shadow:-30px 0 60px rgba(0,0,0,0.98);
      transform:translateX(100%);
      transition:transform 0.22s var(--ease);
      z-index:300;
      display:flex;
      flex-direction:column;
    }
    .app-drawer.open{ transform:translateX(0); }

    .drawer-scroller{
      flex:1;
      overflow-y:auto;
      padding:14px 14px 18px;
    }

    .drawer-header{
      padding-bottom:12px;
      margin-bottom:12px;
      border-bottom:1px solid rgba(var(--accent-rgb),0.22);
    }

    .drawer-title-row{
      display:flex;
      align-items:center;
      justify-content:space-between;
      gap:6px;
    }

    .drawer-title{
      font-size:15px;
      font-weight:800;
      color:#f9fafb;
    }

    .drawer-chip{
      font-size:9px;
      text-transform:uppercase;
      letter-spacing:.12em;
      padding:5px 9px;
      border-radius:999px;
      background:#020617;
      border:1px solid rgba(148,163,184,0.55);
      color:#e5e7eb;
      white-space:nowrap;
    }

    .drawer-links{
      display:flex;
      flex-direction:column;
      gap:10px;
    }

    .drawer-link{
      position:relative;
      display:flex;
      align-items:center;
      gap:10px;
      padding:11px 11px 11px 12px;
      border-radius:14px;
      color:#e8eef1;
      border:1px solid rgba(31,41,55,0.9);
      font-size:13px;
      background:#020617;
      box-shadow:0 16px 40px rgba(0,0,0,0.95);
      transition:all 0.15s var(--ease);
    }

    .drawer-link--accent{
      border-color:rgba(243,185,58,0.8);
      background:radial-gradient(circle at 0 0, rgba(243,185,58,0.16), transparent 65%), #020617;
    }

    .drawer-icon-wrap{
      width:26px;
      height:26px;
      border-radius:999px;
      display:flex;
      align-items:center;
      justify-content:center;
      background:#000000;
      border:1px solid rgba(148,163,184,0.65);
      flex-shrink:0;
    }

    .drawer-icon-wrap i{
      font-size:13px;
      color:var(--accent);
    }

    .drawer-text-block{
      display:flex;
      flex-direction:column;
      gap:2px;
    }

    .drawer-link-title{
      font-size:13px;
      font-weight:600;
      color:#f9fafb;
    }

    .drawer-link-caption{
      font-size:11px;
      color:#9ca3af;
    }

    .drawer-tag{
      position:absolute;
      right:10px;
      top:10px;
      font-size:9px;
      text-transform:uppercase;
      letter-spacing:.12em;
      padding:3px 7px;
      border-radius:999px;
      background:rgba(22,163,74,0.14);
      color:#4ade80;
      border:1px solid rgba(22,163,74,0.7);
    }

    .drawer-link:hover{
      background:#000000;
      border-color:rgba(243,185,58,0.85);
      transform:translateY(-1px);
      box-shadow:0 20px 48px rgba(0,0,0,1), 0 0 18px rgba(243,185,58,0.35);
    }

    .drawer-link:active{
      transform:translateY(0);
      box-shadow:0 10px 30px rgba(0,0,0,1);
    }

    .drawer-section {
      margin-top:16px;
      padding-top:14px;
      border-top:1px solid rgba(var(--accent-rgb),0.18);
    }

    .drawer-section:first-of-type {
      margin-top:0;
      padding-top:0;
      border-top:0;
    }

    .drawer-section-toggle {
      width:100%;
      display:flex;
      align-items:center;
      justify-content:space-between;
      background:transparent;
      border:0;
      color:#e5e7eb;
      font-size:11px;
      font-weight:700;
      letter-spacing:.12em;
      text-transform:uppercase;
      padding:6px 4px;
      cursor:pointer;
    }

    .drawer-section-toggle .drawer-arrow {
      font-size:10px;
      color:#94a3b8;
      transition:transform .22s var(--ease), color .22s var(--ease);
    }

    .drawer-section-toggle.open .drawer-arrow {
      transform:rotate(180deg);
      color:var(--accent);
    }

    .drawer-section-body {
      max-height:0;
      overflow:hidden;
      opacity:0;
      transition:max-height .25s var(--ease), opacity .25s var(--ease);
    }

    .drawer-section-body.open {
      opacity:1;
    }

    .drawer-section-title {
      text-transform:uppercase;
      letter-spacing:.12em;
      font-size:10px;
      font-weight:700;
      color:#94a3b8;
      margin-bottom:10px;
    }

    .drawer-mini-link {
      display:flex;
      align-items:center;
      gap:10px;
      padding:10px 12px;
      margin-top:8px;
      border-radius:12px;
      background:#020617;
      border:1px solid rgba(31,41,55,0.65);
      color:#d1d5db;
      font-size:13px;
      font-weight:500;
      text-decoration:none;
      transition:all .18s var(--ease);
    }

    .drawer-mini-link i {
      width:18px;
      text-align:center;
      color:var(--accent);
      font-size:12px;
    }

    .drawer-mini-link:hover {
      border-color:rgba(243,185,58,0.65);
      color:#fefce8;
      transform:translateX(2px);
    }

    .drawer-quick-grid {
      display:grid;
      grid-template-columns:repeat(2, minmax(0, 1fr));
      gap:10px;
      margin-top:12px;
    }

    .drawer-quick-link {
      display:flex;
      flex-direction:column;
      gap:4px;
      padding:12px;
      border-radius:12px;
      background:#020617;
      border:1px solid rgba(31,41,55,0.65);
      color:#f9fafb;
      text-decoration:none;
      font-size:12px;
      font-weight:600;
      transition:all .18s var(--ease);
    }

    .drawer-quick-link span {
      font-size:10px;
      color:#9ca3af;
      font-weight:500;
    }

    .drawer-quick-link:hover {
      border-color:rgba(243,185,58,0.6);
      transform:translateY(-2px);
      color:#fefce8;
    }

    .quick-actions-card {
      margin-bottom:1rem;
    }

    .quick-actions-card h3 {
      font-size:0.85rem;
      font-weight:600;
      color:#f9fafb;
      display:flex;
      align-items:center;
      gap:0.5rem;
      margin-bottom:0.75rem;
    }

    .quick-actions-grid {
      display:grid;
      grid-template-columns:repeat(2, minmax(0, 1fr));
      gap:8px;
    }

    .quick-action-link {
      display:flex;
      align-items:center;
      gap:8px;
      padding:10px 12px;
      border-radius:12px;
      background:rgba(55,65,81,0.45);
      border:1px solid rgba(75,85,99,0.5);
      color:#e5e7eb;
      font-size:12px;
      font-weight:500;
      text-decoration:none;
      transition:all .18s var(--ease);
    }

    .quick-action-link i {
      font-size:12px;
      color:var(--accent);
      width:16px;
      text-align:center;
    }

    .quick-action-link:hover {
      border-color:rgba(243,185,58,0.55);
      color:#fefce8;
      transform:translateY(-1px);
    }

    .drawer-mask{
      position:fixed;
      inset:0;
      background:rgba(0,0,0,0.65);
      backdrop-filter:blur(6px);
      z-index:250;
      opacity:0;
      pointer-events:none;
      transition:opacity 0.22s var(--ease);
    }
    .drawer-mask.open{
      opacity:1;
      pointer-events:auto;
    }
    
    .mobile-card {
      background: rgba(17, 19, 21, 0.95);
      border: 1px solid rgba(var(--accent-rgb), 0.20);
      border-radius: 12px;
      backdrop-filter: blur(10px);
    }
    
    .mobile-card:hover {
      border-color: rgba(var(--accent-rgb), 0.40);
    }
    
    .text-accent {
      color: var(--accent);
    }
    
    .bg-accent {
      background-color: var(--accent-strong);
      color: #000000;
    }
    
    .border-accent {
      border-color: var(--accent);
    }
    
    .active-tab {
      background: rgba(var(--accent-rgb), 0.18);
      border-color: var(--accent);
      color: var(--accent);
    }



    
    /* Navigation Tab Styles */
    .nav-tab-small {
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 6px 8px;
      border-radius: 8px;
      background: rgba(55, 65, 81, 0.3);
      border: 1px solid rgba(75, 85, 99, 0.5);
      color: #9ca3af;
      text-decoration: none;
      transition: all 0.3s ease;
      min-height: 32px;
      font-size: 11px;
      font-weight: 500;
      text-align: center;
    }
    
    .nav-tab-small:hover {
      background: rgba(var(--accent-rgb), 0.10);
      border-color: rgba(var(--accent-rgb), 0.30);
      color: var(--accent);
      transform: translateY(-1px);
    }
    
    .nav-tab-small.active {
      background: rgba(var(--accent-rgb), 0.15);
      border-color: var(--accent);
      color: var(--accent);
      box-shadow: 0 2px 8px rgba(var(--accent-rgb), 0.20);
    }
    /* Bottom Navigation (modern) */
    .app-bottom-nav{
      position:fixed;bottom:0;left:0;right:0;height:var(--bottom-nav-h);
      background:#000;border-top:1px solid rgba(243,185,58,.2);z-index:150;
      padding:env(safe-area-inset-bottom) 0 0;display:flex;align-items:center;justify-content:space-around;
    }
    .bn-item{position:relative;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:8px;border-radius:8px;color:#8b93a0;font-size:10px;font-weight:500;text-decoration:none;transition:all .3s var(--ease);min-width:48px;gap:4px;}
    .bn-item:hover,.bn-item.active{color:var(--accent);background:rgba(243,185,58,.08);}
    .ico{width:20px;height:20px;fill:currentColor;}
    .bn-count{position:absolute;top:6px;right:18px;min-width:18px;height:18px;padding:0 6px;border-radius:999px;background:var(--accent-strong);color:#111;font-size:11px;font-weight:700;line-height:1;display:flex;align-items:center;justify-content:center;box-shadow:0 6px 16px rgba(0,0,0,0.45);}

    .app-confirm { position: fixed; inset: 0; display: none; align-items: center; justify-content: center; z-index: 9999; }
    .app-confirm.is-open { display: flex; }
    .app-confirm__backdrop { position: absolute; inset: 0; background: rgba(0,0,0,0.55); backdrop-filter: blur(2px); }
    .app-confirm__card { position: relative; z-index: 1; width: min(420px, calc(100% - 32px)); border-radius: 16px; background: #0f172a; color: #f8fafc; border: 1px solid rgba(148,163,184,0.35); box-shadow: 0 30px 70px rgba(0,0,0,0.5); padding: 18px; }
    .app-confirm__title { font-size: 16px; font-weight: 700; margin-bottom: 6px; }
    .app-confirm__message { font-size: 13px; color: #cbd5f1; margin-bottom: 16px; }
    .app-confirm__actions { display: flex; justify-content: flex-end; gap: 10px; }
    .app-confirm__btn { border-radius: 10px; padding: 8px 14px; font-size: 12px; font-weight: 600; border: 1px solid transparent; }
    .app-confirm__btn--cancel { background: transparent; border-color: rgba(148,163,184,0.5); color: #e2e8f0; }
    .app-confirm__btn--ok { background: linear-gradient(135deg, #f59e0b, #fbbf24); color: #0b1120; }
    .app-toast-wrap { position: fixed; right: 12px; bottom: 16px; z-index: 10000; display: flex; flex-direction: column; gap: 10px; }
    .app-toast { min-width: 200px; max-width: 300px; padding: 10px 12px; border-radius: 12px; font-size: 12px; font-weight: 600; background: #0f172a; color: #f8fafc; border: 1px solid rgba(148,163,184,0.35); box-shadow: 0 16px 40px rgba(0,0,0,0.35); }
    .app-toast--success { border-color: rgba(34,197,94,0.6); }
    .app-toast--error { border-color: rgba(239,68,68,0.6); }
    .app-toast--info { border-color: rgba(59,130,246,0.6); }
  </style>

  @php
    $user = auth()->user();

    $userMiles = \App\Models\UserMiles::where('user_id', $user->id)->first();
    $milesData = $userMiles ? [
      'available_miles' => (float) $userMiles->available_miles,
      'total_miles' => (float) $userMiles->total_miles,
      'expired_miles' => (float) $userMiles->expired_miles,
    ] : ['available_miles' => 0, 'total_miles' => 0, 'expired_miles' => 0];

    $stats = [
      'total_orders' => \App\Models\Order::where('user_id',$user->id)->count() ?? 0,
      'cashback' => 0
    ];

    $activeTab = request('tab', 'payments');

    // Load data based on active tab
    if ($activeTab === 'orders') {
      try {
        $orders = \App\Models\Order::where('user_id', $user->id)
          ->orderByDesc('created_at')
          ->withCount('orderItems')
          ->paginate(15);
      } catch (\Throwable $e) {
        $orders = collect();
      }
    }

    if ($activeTab === 'miles') {
      try {
        $milesTransactions = \App\Models\MilesTransaction::where('user_id', $user->id)
          ->orderByDesc('created_at')
          ->paginate(15);
      } catch (\Throwable $e) {
        $milesTransactions = collect();
      }
    }

    if ($activeTab === 'address') {
      try {
        $addresses = \App\Models\UserAddress::where('user_id', $user->id)
          ->orderByDesc('is_default')
          ->get();

        $editAddress = null;
        if ($editId = request('edit')) {
          $editAddress = $addresses->firstWhere('id', (int)$editId) ?? \App\Models\UserAddress::where('user_id',$user->id)->find($editId);
        }
      } catch (\Throwable $e) {
        $addresses = collect();
        $editAddress = null;
      }
    }

    // If saved-reels tab is active, preload saved reels
    if ($activeTab === 'saved-reels') {
      try {
        $savedReels = \App\Models\ReelSave::with('reel')
          ->where('user_id', $user->id)
          ->orderByDesc('created_at')
          ->paginate(12);
      } catch (\Throwable $e) {
        $savedReels = collect();
      }
    }

    // If deliveries tab is active, preload recent orders as deliveries
    if ($activeTab === 'deliveries') {
      try {
        $deliveries = \App\Models\Order::where('user_id', $user->id)
          ->orderByDesc('created_at')
          ->withCount('orderItems')
          ->paginate(15);
      } catch (\Throwable $e) {
        $deliveries = collect();
      }
    }
  @endphp
</head>

<body>
  <!-- HEADER -->
  <header class="header">
    <div class="header-inner">
      <div class="logo">
        <img src="{{ asset('image/logo.png') }}" alt="Toonga">
        <div class="logo-text">
          <span class="logo-main">Toonga</span>
          <div class="logo-sub">My Account</div>
        </div>
      </div>
      <div class="header-actions">
        <div class="header-pill">
          <i class="fa-solid fa-star"></i>
          <span>{{ number_format($milesData['available_miles']) }} Miles</span>
        </div>
        <button class="nav-toggle" aria-label="Menu">
          <i class="fas fa-bars"></i>
        </button>
      </div>
    </div>
  </header>

  <!-- DRAWER -->
  <div class="drawer-mask" id="drawerMask"></div>

  <aside class="app-drawer" id="appDrawer" aria-hidden="true">
    <div class="drawer-scroller">
      <header class="drawer-header">
        <div class="drawer-title-row">
          <div class="drawer-title">Toonga menu</div>
          <span class="drawer-chip">picks</span>
        </div>
      </header>

      <nav class="drawer-links" aria-label="Quick Links">
        <!-- QUICK LINKS -->
        <a class="drawer-link" href="/">
          <div class="drawer-icon-wrap">
            <i class="fas fa-home"></i>
          </div>
          <div class="drawer-text-block">
            <div class="drawer-link-title">Home</div>
            <div class="drawer-link-caption">Browse all categories & deals</div>
          </div>
        </a>

        <a class="drawer-link drawer-link--accent" href="/reels">
          <div class="drawer-icon-wrap">
            <i class="fas fa-martini-glass"></i>
          </div>
          <div class="drawer-text-block">
            <div class="drawer-link-title">Nightlife Reels</div>
            <div class="drawer-link-caption">Tickets for concerts, parties & Kigali nights</div>
          </div>
          <span class="drawer-tag">Live</span>
        </a>

        <a class="drawer-link" href="{{ route('cart.index') }}">
          <div class="drawer-icon-wrap">
            <i class="fas fa-shopping-cart"></i>
          </div>
          <div class="drawer-text-block">
            <div class="drawer-link-title">Cart</div>
            <div class="drawer-link-caption">Review your cart & saved picks</div>
          </div>
        </a>

        <a class="drawer-link" href="/profile">
          <div class="drawer-icon-wrap">
            <i class="fas fa-user"></i>
          </div>
          <div class="drawer-text-block">
            <div class="drawer-link-title">Account</div>
            <div class="drawer-link-caption">Profile, orders & savings</div>
          </div>
        </a>

        <div class="drawer-section">
          <div class="drawer-section-title">Quick Actions</div>
          <div class="drawer-quick-grid">
            <a class="drawer-quick-link" href="/account?tab=orders">
              <strong>Orders</strong>
              <span>Track latest purchases</span>
            </a>
            <a class="drawer-quick-link" href="/account?tab=deliveries">
              <strong>Deliveries</strong>
              <span>Check delivery status</span>
            </a>
            <a class="drawer-quick-link" href="/account?tab=miles">
              <strong>Miles</strong>
              <span>View earned rewards</span>
            </a>
            <a class="drawer-quick-link" href="/account?tab=saved-reels">
              <strong>Saved Reels</strong>
              <span>Bookmark highlights</span>
            </a>
          </div>
        </div>

        <div class="drawer-section">
          <button type="button" class="drawer-section-toggle" data-drawer-toggle="drawer-menu-section" aria-expanded="false">
            <span>Menu</span>
            <i class="fas fa-chevron-down drawer-arrow" aria-hidden="true"></i>
          </button>
          <div id="drawer-menu-section" class="drawer-section-body" aria-hidden="true">
            <a class="drawer-mini-link" href="/account?tab=payments">
              <i class="fas fa-credit-card"></i>
              <span>Payments</span>
            </a>
            <a class="drawer-mini-link" href="/account?tab=payment-methods">
              <i class="fas fa-wallet"></i>
              <span>Payment Methods</span>
            </a>
            <a class="drawer-mini-link" href="/account?tab=orders">
              <i class="fas fa-shopping-bag"></i>
              <span>Orders</span>
            </a>
            <a class="drawer-mini-link" href="/account?tab=miles">
              <i class="fas fa-star"></i>
              <span>Miles</span>
            </a>
            <a class="drawer-mini-link" href="/account?tab=saved-reels">
              <i class="fas fa-bookmark"></i>
              <span>Saved Reels</span>
            </a>
            <a class="drawer-mini-link" href="/account?tab=address">
              <i class="fas fa-map-marker-alt"></i>
              <span>Delivery Address</span>
            </a>
            <a class="drawer-mini-link" href="/account?tab=deliveries">
              <i class="fas fa-truck"></i>
              <span>Deliveries</span>
            </a>
            <a class="drawer-mini-link" href="/account?tab=reset">
              <i class="fas fa-key"></i>
              <span>Reset Password</span>
            </a>
          </div>
        </div>

        <div class="drawer-section">
          <button type="button" class="drawer-section-toggle" data-drawer-toggle="drawer-account-section" aria-expanded="false">
            <span>Account</span>
            <i class="fas fa-chevron-down drawer-arrow" aria-hidden="true"></i>
          </button>
          <div id="drawer-account-section" class="drawer-section-body" aria-hidden="true">
            <a class="drawer-mini-link" href="/account?tab=address">
              <i class="fas fa-location-dot"></i>
              <span>Delivery Address</span>
            </a>
            <a class="drawer-mini-link" href="/account?tab=payments">
              <i class="fas fa-credit-card"></i>
              <span>Payments</span>
            </a>
            <a class="drawer-mini-link" href="/account?tab=payment-methods">
              <i class="fas fa-wallet"></i>
              <span>Payment Methods</span>
            </a>
            <a class="drawer-mini-link" href="/account?tab=reset">
              <i class="fas fa-unlock"></i>
              <span>Reset Password</span>
            </a>
            <form method="POST" action="{{ route('logout') }}" class="mt-3">
              @csrf
              <button type="submit" class="drawer-mini-link" style="width:100%;border:0;cursor:pointer;background:#020617;">
                <i class="fas fa-sign-out-alt"></i>
                <span>Log Out</span>
              </button>
            </form>
          </div>
        </div>

        <div class="drawer-section">
          <button type="button" class="drawer-section-toggle" data-drawer-toggle="drawer-support-section" aria-expanded="false">
            <span>Support</span>
            <i class="fas fa-chevron-down drawer-arrow" aria-hidden="true"></i>
          </button>
          <div id="drawer-support-section" class="drawer-section-body" aria-hidden="true">
            <a class="drawer-mini-link" href="/help">
              <i class="fas fa-question-circle"></i>
              <span>Help &amp; Support</span>
            </a>
            <a class="drawer-mini-link" href="/terms">
              <i class="fas fa-file-contract"></i>
              <span>Terms &amp; Privacy</span>
            </a>
          </div>
        </div>
      </nav>
    </div>
  </aside>



  <!-- Mobile Content -->
  <div class="min-h-screen bg-black p-4 pb-20">



    <!-- Content Area -->
    <div class="mobile-card p-4 mb-4">

      <!-- Error and Success Messages -->
      @if ($errors->any())
        <div class="mb-4 p-3 rounded-lg bg-red-900/20 text-red-400 border border-red-800/50">
          <div class="font-medium mb-1 text-sm flex items-center gap-2">
            <i class="fas fa-exclamation-triangle text-xs"></i>
            Please fix the following:
          </div>
          <ul class="list-disc pl-5 text-sm space-y-0.5">
            @foreach ($errors->all() as $err)
              <li>{{ $err }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      @if (session('success'))
        <div class="mb-4 p-3 rounded-lg bg-emerald-900/20 text-emerald-400 border border-emerald-800/50">
          <div class="flex items-center gap-2">
            <i class="fas fa-check-circle text-sm"></i>
            {{ session('success') }}
          </div>
        </div>
      @endif

      @if (session('error'))
        <div class="mb-4 p-3 rounded-lg bg-red-900/20 text-red-400 border border-red-800/50">
          <div class="flex items-center gap-2">
            <i class="fas fa-times-circle text-sm"></i>
            {{ session('error') }}
          </div>
        </div>
      @endif

      <!-- Account Navigation Tabs -->
      <div class="mb-6">
        <!-- User Profile Summary -->
        <div class="mobile-card p-4 mb-4">
          <div class="flex items-center gap-3 mb-3">
            <div class="w-12 h-12 bg-gradient-to-br from-accent/30 to-accent/10 rounded-full flex items-center justify-center border-2 border-accent/20">
              <span class="text-accent font-bold text-lg">{{ strtoupper(substr($user->name,0,1)) }}</span>
            </div>
            <div class="flex-1">
              <div class="font-semibold text-white text-sm">{{ $user->name }}</div>
              <div class="text-xs text-gray-400">{{ $user->email }}</div>
            </div>
            <div class="text-right">
              <div class="text-accent font-bold text-sm">{{ number_format($milesData['available_miles']) }}</div>
              <div class="text-xs text-gray-400">Miles</div>
            </div>
          </div>
          
          <!-- Quick Stats -->
          <div class="grid grid-cols-3 gap-3 pt-3 border-t border-accent/20">
            <div class="text-center">
              <div class="font-bold text-white text-sm">{{ $stats['total_orders'] }}</div>
              <div class="text-xs text-gray-400">Orders</div>
            </div>
            <div class="text-center">
              <div class="font-bold text-white text-sm">{{ number_format($milesData['total_miles']) }}</div>
              <div class="text-xs text-gray-400">Total Miles</div>
            </div>
            <div class="text-center">
              <div class="font-bold text-white text-sm">0</div>
              <div class="text-xs text-gray-400">Cashback</div>
            </div>
          </div>
        </div>

        <!-- Navigation Tabs -->
        <div class="mobile-card p-2">
          <div class="grid grid-cols-4 gap-1 mb-1">
            <a href="/account?tab=payments" class="nav-tab-small {{ $activeTab === 'payments' ? 'active' : '' }}">
              Payments
            </a>
            <a href="/account?tab=orders" class="nav-tab-small {{ $activeTab === 'orders' ? 'active' : '' }}">
              Orders
            </a>
            <a href="/account?tab=miles" class="nav-tab-small {{ $activeTab === 'miles' ? 'active' : '' }}">
              Miles
            </a>
            <a href="/account?tab=address" class="nav-tab-small {{ $activeTab === 'address' ? 'active' : '' }}">
              Address
            </a>
          </div>
          <div class="grid grid-cols-3 gap-1">
            <a href="/account?tab=saved-reels" class="nav-tab-small {{ $activeTab === 'saved-reels' ? 'active' : '' }}">
              Saved
            </a>
            <a href="/account?tab=deliveries" class="nav-tab-small {{ $activeTab === 'deliveries' ? 'active' : '' }}">
              Deliveries
            </a>
            <a href="/account?tab=payment-methods" class="nav-tab-small {{ $activeTab === 'payment-methods' ? 'active' : '' }}">
              Payment Methods
            </a>
            <a href="/account?tab=reset" class="nav-tab-small {{ $activeTab === 'reset' ? 'active' : '' }}">
              Password
            </a>
          </div>
        </div>
      </div>

      <div class="mobile-card quick-actions-card p-4">
        <h3>
          <i class="fas fa-bolt text-amber-400 text-xs"></i>
          Quick actions
        </h3>
        <div class="quick-actions-grid">
          <a href="/account?tab=payment-methods#add-mobile-money" class="quick-action-link">
            <i class="fas fa-wallet"></i>
            <span>Add mobile money</span>
          </a>
          <a href="/account?tab=payment-methods#add-card" class="quick-action-link">
            <i class="fas fa-credit-card"></i>
            <span>Add new card</span>
          </a>
          <a href="/help" class="quick-action-link">
            <i class="fas fa-life-ring"></i>
            <span>Help &amp; support</span>
          </a>
          <a href="/profile" class="quick-action-link">
            <i class="fas fa-user-gear"></i>
            <span>Profile settings</span>
          </a>
        </div>
      </div>

      <div class="text-white">
        @if($activeTab === 'payments')
          <div class="space-y-4">
            <p class="text-gray-400 text-sm">View recent payments, cashback and pay outstanding orders from here.</p>
            
            @php
              try {
                $recentPayments = \App\Models\Order::where('user_id', $user->id)
                  ->orderByDesc('created_at')
                  ->take(10)
                  ->get();
              } catch (\Throwable $e) {
                $recentPayments = collect();
              }
            @endphp

            <!-- Recent Payments Section -->
            <div class="bg-gray-800/30 rounded-lg p-4 border border-gray-700">
              <h3 class="font-semibold mb-4 text-white flex items-center gap-2">
                <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                </svg>
                Recent payments
              </h3>
              @if($recentPayments->isEmpty())
                <div class="text-center py-8 text-gray-400">
                  <svg class="w-12 h-12 mx-auto mb-3 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                  </svg>
                  <div class="text-sm">No recent payments or paid orders found.</div>
                </div>
              @else
                <ul class="divide-y divide-gray-800/50">
                  @foreach($recentPayments as $rp)
                    <li class="py-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between hover:bg-gray-800/30 px-4 -mx-4 rounded-lg transition-colors">
                      <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-gray-600 to-gray-700 flex items-center justify-center">
                          <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                          </svg>
                        </div>
                        <div>
                          <div class="font-semibold text-white">Order #{{ $rp->id }} 
                            <span class="ml-2 inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-900/20 text-green-400 border border-green-800/50">
                              {{ $rp->status ?? 'Pending' }}
                            </span>
                          </div>
                          <div class="text-sm text-gray-400">{{ $rp->created_at?->format('M d, Y H:i') }} • <span class="text-amber-400 font-medium">{{ number_format($rp->total_amount ?? ($rp->amount ?? 0)) }} RWF</span></div>
                        </div>
                      </div>
                      <div class="flex items-center gap-3 flex-wrap sm:flex-nowrap justify-end">
                        <a href="/orders/{{ $rp->id }}" class="text-sm text-amber-400 hover:text-amber-300 font-medium transition-colors">View</a>
                        @if(empty($rp->is_paid) && empty($rp->payment_status))
                          <a href="/checkout?order={{ $rp->id }}" class="text-sm px-4 py-2 bg-gradient-to-r from-amber-400 to-amber-500 text-black rounded-lg hover:from-amber-300 hover:to-amber-400 font-semibold transition-all transform hover:scale-105">Pay Now</a>
                        @endif
                      </div>
                    </li>
                  @endforeach
                </ul>
              @endif
            </div>

        @elseif($activeTab === 'payment-methods')
          <div class="space-y-4">
            <p class="text-gray-400 text-sm">Manage saved payment methods and select which number is used for cashback.</p>

            @php
              try {
                $momo = \Illuminate\Support\Facades\Schema::hasTable('user_momo_accounts') ? \App\Models\UserMomoAccount::where('user_id', $user->id)->orderByDesc('is_default')->get() : collect();
                $cards = \Illuminate\Support\Facades\Schema::hasTable('user_cards') ? \App\Models\UserCard::where('user_id', $user->id)->orderByDesc('is_default')->get() : collect();
                $methods = $momo->map(fn($m) => (object)array_merge($m->toArray(), ['type' => 'mobile_money']))
                  ->concat($cards->map(fn($c) => (object)array_merge($c->toArray(), ['type' => 'card'])));
              } catch (\Throwable $e) {
                $methods = collect();
              }
            @endphp

            @if ($methods->isNotEmpty())
            <!-- Saved Payment Methods Section -->
            <div class="bg-gray-800/30 rounded-lg p-4 border border-gray-700">
              <h3 class="font-semibold mb-6 text-white flex items-center gap-2">
                <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
                Saved Payment Methods
              </h3>
              <ul class="space-y-4">
                @foreach ($methods as $m)
                  <li class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between p-4 rounded-xl bg-gray-800/30 border border-gray-700/50 hover:bg-gray-800/50 hover:border-gray-600/50 transition-all">
                    <div class="flex items-center gap-4 min-w-0">
                      <div class="w-12 h-12 rounded-xl bg-gradient-to-br {{ $m->type === 'card' ? 'from-blue-500 to-blue-600' : 'from-green-500 to-green-600' }} flex items-center justify-center text-sm font-bold text-white shadow-lg">
                        @if($m->type === 'card')
                          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                          </svg>
                        @else
                          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                          </svg>
                        @endif
                      </div>
                      <div class="min-w-0 flex-1">
                        <div class="font-semibold text-white flex items-center gap-2 flex-wrap break-words">
                          {{ $m->account_name ?? ($m->name ?? ($m->masked ?? ($m->provider ?? 'Payment method'))) }}
                          @if($m->is_default)
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-emerald-900/30 text-emerald-400 border border-emerald-700/50">
                              <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                              </svg>
                              Default
                            </span>
                          @endif
                          @if($m->type === 'mobile_money' && !empty($m->meta['cashback_default']))
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-amber-900/30 text-amber-300 border border-amber-700/50">
                              Cashback
                            </span>
                          @endif
                        </div>
                        <div class="text-sm text-gray-400 break-words">
                          @if($m->type === 'card')
                            <span class="text-blue-400">{{ strtoupper($m->brand ?? 'Card') }}</span> •••• •••• •••• {{ $m->last4 ?? '----' }}
                          @else
                            <span class="text-green-400">{{ $m->provider ?? 'Mobile Money' }}</span>
                            {{ $m->phone ?? $m->last4 ?? '----' }}
                          @endif
                        </div>
                      </div>
                    </div>

                    <div class="flex items-center gap-3 flex-wrap sm:flex-nowrap justify-end">
                      @unless($m->is_default)
                        <form method="POST" action="{{ route('account.payment.default', ['id' => $m->id]) }}">
                          @csrf
                          <button type="submit" class="text-xs px-3 py-1.5 bg-gray-700/50 border border-gray-600/50 text-gray-300 rounded-lg hover:bg-gray-600/50 hover:text-white transition-all font-medium">Set default</button>
                        </form>
                      @endunless

                      @if($m->type === 'mobile_money' && empty($m->meta['cashback_default']))
                        <form method="POST" action="{{ route('account.payment.cashback-default', ['id' => $m->id]) }}">
                          @csrf
                          <button type="submit" class="text-xs px-3 py-1.5 bg-amber-900/30 border border-amber-700/50 text-amber-300 rounded-lg hover:bg-amber-900/50 hover:text-amber-200 transition-all font-medium">Use for cashback</button>
                        </form>
                      @endif

                      <form method="POST" action="{{ route('account.payment.delete', ['id' => $m->id]) }}" data-confirm="Remove this payment method?">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs px-3 py-1.5 bg-red-900/30 border border-red-700/50 text-red-400 rounded-lg hover:bg-red-900/50 hover:text-red-300 transition-all font-medium">Remove</button>
                      </form>
                    </div>
                  </li>
                @endforeach
              </ul>
            </div>
            @endif

            <!-- Add Mobile Money Section -->
            <div id="add-mobile-money" class="bg-gray-800/30 rounded-lg p-4 border border-gray-700">
              <h3 class="font-semibold mb-6 text-white flex items-center gap-2">
                <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                </svg>
                Add Mobile Money
              </h3>
              <form method="POST" action="{{ route('account.payment.save') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="type" value="mobile_money">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                  <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Provider</label>
                    <select name="provider" class="w-full bg-gray-800/50 border border-gray-600 rounded-lg px-3 py-2.5 text-white text-sm focus:border-accent focus:outline-none">
                      <option value="">Select provider</option>
                      <option value="mtn">MTN MoMo</option>
                      <option value="airtel">Airtel Money</option>
                    </select>
                  </div>
                  <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Number</label>
                    <input type="tel" name="account_number" placeholder="7XXXXXXXX or 2507XXXXXXXX" maxlength="13" pattern="(?:\+?2507\d{8}|07\d{8}|7\d{8})"
                           class="w-full bg-gray-800/50 border border-gray-600 rounded-lg px-3 py-2.5 text-white text-sm placeholder-gray-400 focus:border-accent focus:outline-none">
                  </div>
                </div>
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                  <label class="flex items-center gap-2 text-sm text-gray-300">
                    <input type="checkbox" name="is_default" value="1" id="momo_default" class="rounded">
                    Set as default payment method
                  </label>
                  <label class="flex items-center gap-2 text-sm text-gray-300">
                    <input type="checkbox" name="cashback_default" value="1" id="momo_cashback_default" class="rounded">
                    Use for cashback
                  </label>
                </div>
                <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white py-2.5 rounded-lg text-sm font-semibold transition-colors">
                  <i class="fas fa-plus mr-2"></i>
                  Add Mobile Money
                </button>
              </form>
            </div>

            <!-- Add Credit Card Section -->
            <div id="add-card" class="bg-gray-800/30 rounded-lg p-4 border border-gray-700">
              <h3 class="font-semibold mb-6 text-white flex items-center gap-2">
                <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                </svg>
                Add Credit/Debit Card
              </h3>
              <form method="POST" action="{{ route('account.payment.save') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="type" value="card">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                  <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Card Brand</label>
                    <select name="provider" class="w-full bg-gray-800/50 border border-gray-600 rounded-lg px-3 py-2.5 text-white text-sm focus:border-accent focus:outline-none">
                      <option value="">Select brand</option>
                      <option value="visa">Visa</option>
                      <option value="mastercard">Mastercard</option>
                    </select>
                  </div>
                  <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Last 4 Digits</label>
                    <input type="text" name="account_number" placeholder="1234" maxlength="4"
                           class="w-full bg-gray-800/50 border border-gray-600 rounded-lg px-3 py-2.5 text-white text-sm placeholder-gray-400 focus:border-accent focus:outline-none">
                  </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                  <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Expiry Month</label>
                    <input type="text" name="expiry_month" placeholder="MM" maxlength="2"
                           class="w-full bg-gray-800/50 border border-gray-600 rounded-lg px-3 py-2.5 text-white text-sm placeholder-gray-400 focus:border-accent focus:outline-none">
                  </div>
                  <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Expiry Year</label>
                    <input type="text" name="expiry_year" placeholder="YYYY" maxlength="4"
                           class="w-full bg-gray-800/50 border border-gray-600 rounded-lg px-3 py-2.5 text-white text-sm placeholder-gray-400 focus:border-accent focus:outline-none">
                  </div>
                </div>
                <div class="flex items-center gap-2">
                  <input type="checkbox" name="is_default" value="1" id="card_default" class="rounded">
                  <label for="card_default" class="text-sm text-gray-300">Set as default payment method</label>
                </div>
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2.5 rounded-lg text-sm font-semibold transition-colors">
                  <i class="fas fa-plus mr-2"></i>
                  Add Credit Card
                </button>
              </form>
            </div>
          </div>

        @elseif($activeTab === 'orders')
          <div class="space-y-4">
            <p class="text-gray-400 text-sm">View your order history, track deliveries, and reorder items from your previous purchases.</p>
            
            @if(empty($orders) || $orders->isEmpty())
              <div class="text-center py-16">
                <svg class="w-16 h-16 mx-auto mb-4 text-gray-500 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                </svg>
                <h3 class="text-lg font-semibold text-gray-400 mb-2">No orders yet</h3>
                <p class="text-gray-500">When you place your first order, it will appear here.</p>
              </div>
            @else
              <!-- Order Summary Stats -->
              <div class="grid grid-cols-3 gap-3 mb-4">
                <div class="bg-gray-800/50 rounded-lg p-3 text-center border border-gray-700">
                  <div class="text-lg font-bold text-white">{{ $orders->total() }}</div>
                  <div class="text-xs text-gray-400">Total Orders</div>
                </div>
                <div class="bg-gray-800/50 rounded-lg p-3 text-center border border-gray-700">
                  <div class="text-lg font-bold text-green-400">{{ $orders->where('status', 'completed')->count() }}</div>
                  <div class="text-xs text-gray-400">Completed</div>
                </div>
                <div class="bg-gray-800/50 rounded-lg p-3 text-center border border-gray-700">
                  <div class="text-lg font-bold text-yellow-400">{{ $orders->where('status', 'pending')->count() }}</div>
                  <div class="text-xs text-gray-400">Pending</div>
                </div>
              </div>

              <!-- Orders List -->
              <div class="space-y-3">
                @foreach($orders as $order)
                  <div class="bg-gray-800/50 rounded-lg border border-gray-700 overflow-hidden">
                    <div class="p-4">
                      <div class="flex justify-between items-start mb-3">
                        <div>
                          <div class="font-semibold text-white flex items-center gap-2">
                            <i class="fas fa-receipt text-accent text-sm"></i>
                            Order #{{ $order->id }}
                          </div>
                          <div class="text-xs text-gray-400">{{ $order->created_at?->format('M d, Y • H:i') }}</div>
                        </div>
                        <div class="text-right">
                          <div class="text-sm font-bold text-accent">{{ number_format($order->total_amount ?? 0) }} RWF</div>
                          <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium 
                            {{ $order->status === 'completed' ? 'bg-green-900/20 text-green-400 border border-green-800/50' : 
                               ($order->status === 'processing' ? 'bg-blue-900/20 text-blue-400 border border-blue-800/50' : 
                               ($order->status === 'shipped' ? 'bg-purple-900/20 text-purple-400 border border-purple-800/50' : 
                                'bg-yellow-900/20 text-yellow-400 border border-yellow-800/50')) }}">
                            @if($order->status === 'completed')
                              <i class="fas fa-check-circle mr-1"></i>
                            @elseif($order->status === 'shipped')
                              <i class="fas fa-truck mr-1"></i>
                            @elseif($order->status === 'processing')
                              <i class="fas fa-cog mr-1"></i>
                            @else
                              <i class="fas fa-clock mr-1"></i>
                            @endif
                            {{ ucfirst($order->status ?? 'Pending') }}
                          </span>
                        </div>
                      </div>
                      
                      <div class="flex items-center justify-between text-xs text-gray-500 mb-3">
                        <span>{{ $order->order_items_count ?? 0 }} items</span>
                        @if($order->payment_method)
                          <span class="flex items-center gap-1">
                            <i class="fas fa-credit-card"></i>
                            {{ ucfirst($order->payment_method) }}
                          </span>
                        @endif
                      </div>

                      <!-- Order Actions -->
                      <div class="flex gap-2 pt-3 border-t border-gray-700">
                        <a href="/orders/{{ $order->id }}" 
                           class="flex-1 text-center py-2 px-3 bg-gray-700/50 border border-gray-600 text-gray-300 rounded-lg hover:bg-gray-600/50 hover:text-white transition-all text-xs font-medium">
                          <i class="fas fa-eye mr-1"></i>
                          View Details
                        </a>

                        @if(($order->payment_status ?? '') === 'paid')
                          <a href="{{ route('account.orders.invoice', $order->id) }}"
                             class="flex-1 text-center py-2 px-3 bg-amber-500/10 border border-amber-400/40 text-amber-300 rounded-lg hover:bg-amber-400/20 hover:text-amber-200 transition-all text-xs font-medium">
                            <i class="fas fa-file-invoice mr-1"></i>
                            Invoice
                          </a>
                        @endif
                        
                        @if($order->status === 'shipped' || $order->status === 'processing')
                          <a href="/orders/{{ $order->id }}/track" 
                             class="flex-1 text-center py-2 px-3 bg-blue-700/30 border border-blue-600 text-blue-300 rounded-lg hover:bg-blue-600/50 hover:text-blue-200 transition-all text-xs font-medium">
                            <i class="fas fa-map-marker-alt mr-1"></i>
                            Track Order
                          </a>
                        @endif
                        
                        @if($order->status === 'completed')
                          <a href="/reorder/{{ $order->id }}" 
                             class="flex-1 text-center py-2 px-3 bg-accent/20 border border-accent text-accent rounded-lg hover:bg-accent hover:text-black transition-all text-xs font-medium">
                            <i class="fas fa-redo mr-1"></i>
                            Reorder
                          </a>
                        @endif
                        
                        @if(empty($order->is_paid) && empty($order->payment_status))
                          <a href="/checkout?order={{ $order->id }}" 
                             class="flex-1 text-center py-2 px-3 bg-accent text-black rounded-lg hover:bg-accent/80 transition-all text-xs font-bold">
                            <i class="fas fa-credit-card mr-1"></i>
                            Pay Now
                          </a>
                        @endif
                      </div>
                    </div>
                  </div>
                @endforeach
              </div>

              @if($orders->hasPages())
                <!-- Pagination -->
                <div class="flex justify-center mt-6">
                  <div class="flex gap-2">
                    @if($orders->onFirstPage())
                      <span class="px-3 py-2 text-xs bg-gray-800 text-gray-500 rounded-lg border border-gray-700">Previous</span>
                    @else
                      <a href="{{ $orders->previousPageUrl() }}" 
                         class="px-3 py-2 text-xs bg-gray-700 text-gray-300 rounded-lg border border-gray-600 hover:bg-gray-600 hover:text-white transition-colors">
                        Previous
                      </a>
                    @endif
                    
                    <span class="px-3 py-2 text-xs bg-accent text-black rounded-lg border border-accent font-medium">
                      {{ $orders->currentPage() }} of {{ $orders->lastPage() }}
                    </span>
                    
                    @if($orders->hasMorePages())
                      <a href="{{ $orders->nextPageUrl() }}" 
                         class="px-3 py-2 text-xs bg-gray-700 text-gray-300 rounded-lg border border-gray-600 hover:bg-gray-600 hover:text-white transition-colors">
                        Next
                      </a>
                    @else
                      <span class="px-3 py-2 text-xs bg-gray-800 text-gray-500 rounded-lg border border-gray-700">Next</span>
                    @endif
                  </div>
                </div>
              @endif
            @endif
          </div>

        @elseif($activeTab === 'miles')
          <div class="space-y-4">
            <p class="text-gray-400 text-sm">Track your miles earnings, view transaction history, and understand how to earn more miles with every purchase.</p>
            
            <!-- Miles Balance Card -->
            <div class="bg-gray-800/30 rounded-lg p-4 border border-gray-700">
              <div class="text-center mb-4">
                <div class="text-3xl font-bold text-accent mb-2 flex items-center justify-center gap-2">
                  <i class="fas fa-star text-2xl"></i>
                  {{ number_format($milesData['available_miles']) }}
                </div>
                <div class="text-sm font-medium text-gray-300">Available Miles</div>
                <div class="text-xs text-gray-400 mt-1">Ready to use on your next order</div>
              </div>
              
              <div class="grid grid-cols-3 gap-4 pt-4 border-t border-gray-700">
                <div class="text-center">
                  <div class="text-sm font-semibold text-white">{{ number_format($milesData['total_miles']) }}</div>
                  <div class="text-xs text-gray-400">Total Earned</div>
                </div>
                <div class="text-center">
                  <div class="text-sm font-semibold text-white">{{ number_format($milesData['expired_miles']) }}</div>
                  <div class="text-xs text-gray-400">Expired</div>
                </div>
                <div class="text-center">
                  <div class="text-sm font-semibold text-white">{{ number_format(max(0, $milesData['total_miles'] - $milesData['available_miles'] - $milesData['expired_miles'])) }}</div>
                  <div class="text-xs text-gray-400">Used</div>
                </div>
              </div>
            </div>

            <!-- How Miles Work -->
            <div class="bg-gray-800/30 rounded-lg p-4 border border-gray-700">
              <h4 class="font-semibold text-accent text-sm mb-2 flex items-center gap-2">
                <i class="fas fa-info-circle text-xs"></i>
                How Miles Work
              </h4>
              <div class="text-xs text-gray-300 space-y-1">
                <div>• Earn 1 mile for every 100 RWF spent</div>
                <div>• Use miles as discount on future orders</div>
                <div>• Miles expire after 12 months</div>
                <div>• Minimum 100 miles required for redemption</div>
              </div>
            </div>

            <!-- Miles Transactions -->
            @if(empty($milesTransactions) || $milesTransactions->isEmpty())
              <div class="bg-gray-800/30 rounded-lg p-6 border border-gray-700">
                <div class="text-center py-16">
                  <svg class="w-16 h-16 mx-auto mb-4 text-gray-500 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                  </svg>
                  <h3 class="text-lg font-semibold text-gray-400 mb-2">No miles activity yet</h3>
                  <p class="text-gray-500">Start shopping to earn your first miles!</p>
                </div>
              </div>
            @else
              <div id="add-address" class="bg-gray-800/30 rounded-lg p-4 border border-gray-700">
                <h3 class="font-semibold mb-4 text-white flex items-center gap-2">
                  <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                  </svg>
                  Miles Program
                </h3>
                <div class="space-y-3 max-h-64 overflow-y-auto">
                  @foreach($milesTransactions as $transaction)
                    <div class="bg-gray-800/50 rounded-lg p-3 border border-gray-700">
                      <div class="flex justify-between items-start">
                        <div class="flex-1">
                          <div class="font-medium text-sm text-white flex items-center gap-2">
                            @if($transaction->type === 'earned')
                              <i class="fas fa-plus-circle text-green-400 text-xs"></i>
                            @else
                              <i class="fas fa-minus-circle text-red-400 text-xs"></i>
                            @endif
                            {{ $transaction->description ?? 'Miles Transaction' }}
                          </div>
                          <div class="text-xs text-gray-400 mt-1">{{ $transaction->created_at?->format('M d, Y • H:i') }}</div>
                          @if($transaction->order_id)
                            <div class="text-xs text-gray-500 mt-1">
                              <i class="fas fa-receipt mr-1"></i>
                              Order #{{ $transaction->order_id }}
                            </div>
                          @endif
                        </div>
                        <div class="text-right">
                          <div class="text-sm font-bold {{ $transaction->type === 'earned' ? 'text-green-400' : 'text-red-400' }}">
                            {{ $transaction->type === 'earned' ? '+' : '-' }}{{ number_format($transaction->amount) }}
                          </div>
                          <div class="text-xs text-gray-500">
                            {{ $transaction->type === 'earned' ? 'Earned' : 'Spent' }}
                          </div>
                        </div>
                      </div>
                      @if($transaction->expires_at)
                        <div class="text-xs text-yellow-400 mt-2 flex items-center gap-1">
                          <i class="fas fa-clock"></i>
                          Expires: {{ \Carbon\Carbon::parse($transaction->expires_at)->format('M d, Y') }}
                        </div>
                      @endif
                    </div>
                  @endforeach
                </div>
                
                @if($milesTransactions->hasPages())
                  <div class="text-center mt-4 pt-3 border-t border-gray-700">
                    <a href="/account?tab=miles" class="text-accent text-sm hover:underline">
                      View All Miles Activity
                    </a>
                  </div>
                @endif
              </div>
            @endif

            <!-- Miles Tips -->
            <div class="bg-gray-800/30 rounded-lg p-4 border border-gray-700">
              <h4 class="font-semibold text-accent text-sm mb-2 flex items-center gap-2">
                <i class="fas fa-lightbulb text-xs"></i>
                Earn More Miles
              </h4>
              <div class="text-xs text-gray-300 space-y-1">
                <div>• Shop during bonus miles promotions</div>
                <div>• Refer friends to earn bonus miles</div>
                <div>• Leave product reviews for extra miles</div>
                <div>• Join our loyalty program for 2x miles</div>
              </div>
            </div>
          </div>

        @elseif($activeTab === 'address')
          <div class="space-y-4">
            <p class="text-gray-400 text-sm">Manage your delivery addresses below. You can add multiple addresses and set a default one.</p>
            
            @if(!empty($editAddress))
              <!-- Edit Address Form -->
              <div class="bg-gray-800/30 rounded-lg p-4 border border-gray-700">
                <h3 class="font-semibold mb-6 text-white flex items-center gap-2">
                  <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                  </svg>
                  Edit Address
                </h3>
                <form method="POST" action="{{ route('account.address.update', $editAddress->id) }}" class="space-y-4">
                  @csrf
                  @method('PUT')
                  
                  <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Address Label</label>
                    <input type="text" name="label" value="{{ old('label', $editAddress->label) }}" 
                           placeholder="e.g. Home, Office, etc."
                           class="w-full bg-gray-800/50 border border-gray-600 rounded-lg px-3 py-2.5 text-white text-sm placeholder-gray-400 focus:border-accent focus:outline-none">
                  </div>
                  
                  <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Address Line 1</label>
                    <input type="text" name="address_line1" value="{{ old('address_line1', $editAddress->address_line1 ?? ($editAddress->street_address ?? '')) }}" 
                           placeholder="Street address, building number"
                           class="w-full bg-gray-800/50 border border-gray-600 rounded-lg px-3 py-2.5 text-white text-sm placeholder-gray-400 focus:border-accent focus:outline-none" required>
                  </div>

                  <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Address Line 2</label>
                    <input type="text" name="address_line2" value="{{ old('address_line2', $editAddress->address_line2 ?? '') }}" 
                           placeholder="Apartment, suite, floor (optional)"
                           class="w-full bg-gray-800/50 border border-gray-600 rounded-lg px-3 py-2.5 text-white text-sm placeholder-gray-400 focus:border-accent focus:outline-none">
                  </div>
                  
                  <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                      <label class="block text-sm font-medium text-gray-300 mb-2">City</label>
                      <input type="text" name="city" value="{{ old('city', $editAddress->city) }}" 
                             placeholder="City"
                         class="w-full bg-gray-800/50 border border-gray-600 rounded-lg px-3 py-2.5 text-white text-sm placeholder-gray-400 focus:border-accent focus:outline-none">
                    </div>
                    <div>
                      <label class="block text-sm font-medium text-gray-300 mb-2">State / District</label>
                      <input type="text" name="state" value="{{ old('state', $editAddress->state ?? ($editAddress->district ?? '')) }}" 
                             placeholder="State / District"
                             class="w-full bg-gray-800/50 border border-gray-600 rounded-lg px-3 py-2.5 text-white text-sm placeholder-gray-400 focus:border-accent focus:outline-none">
                    </div>
                  </div>

                  <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                      <label class="block text-sm font-medium text-gray-300 mb-2">Postal Code</label>
                      <input type="text" name="postal_code" value="{{ old('postal_code', $editAddress->postal_code ?? '') }}" 
                             placeholder="Postal code (optional)"
                             class="w-full bg-gray-800/50 border border-gray-600 rounded-lg px-3 py-2.5 text-white text-sm placeholder-gray-400 focus:border-accent focus:outline-none">
                    </div>
                    <div>
                      <label class="block text-sm font-medium text-gray-300 mb-2">Country</label>
                      <input type="text" name="country" value="{{ old('country', $editAddress->country ?? '') }}" 
                             placeholder="Country (optional)"
                             class="w-full bg-gray-800/50 border border-gray-600 rounded-lg px-3 py-2.5 text-white text-sm placeholder-gray-400 focus:border-accent focus:outline-none">
                    </div>
                  </div>
                  
                  <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Phone Number</label>
                    <input type="tel" name="phone" value="{{ old('phone', $editAddress->phone) }}" 
                           placeholder="0781234567"
                           class="w-full bg-gray-800/50 border border-gray-600 rounded-lg px-3 py-2.5 text-white text-sm placeholder-gray-400 focus:border-accent focus:outline-none">
                  </div>
                  
                  <div class="flex items-center gap-2">
                    <input type="checkbox" name="is_default" value="1" {{ $editAddress->is_default ? 'checked' : '' }} id="edit_default" class="rounded">
                    <label for="edit_default" class="text-sm text-gray-300">Set as default address</label>
                  </div>
                  
                  <div class="flex gap-2">
                    <button type="submit" class="flex-1 bg-accent hover:bg-accent/80 text-black py-2.5 rounded-lg text-sm font-semibold transition-colors">
                      <i class="fas fa-save mr-2"></i>
                      Save Changes
                    </button>
                    <a href="/account?tab=address" class="flex-1 bg-gray-700 hover:bg-gray-600 text-white py-2.5 rounded-lg text-sm font-semibold transition-colors text-center">
                      Cancel
                    </a>
                  </div>
                </form>
              </div>
            @else
              <!-- Add Address Form -->
              <div class="bg-gray-800/30 rounded-lg p-4 border border-gray-700">
                <h3 class="font-semibold mb-6 text-white flex items-center gap-2">
                  <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                  </svg>
                  Add New Address
                </h3>
                <form method="POST" action="{{ route('account.address.store') }}" class="space-y-4">
                  @csrf
                  
                  <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Address Label</label>
                    <input type="text" name="label" value="{{ old('label') }}" 
                           placeholder="e.g. Home, Office, etc."
                           class="w-full bg-gray-800/50 border border-gray-600 rounded-lg px-3 py-2.5 text-white text-sm placeholder-gray-400 focus:border-accent focus:outline-none">
                  </div>
                  
                  <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Address Line 1</label>
                    <input type="text" name="address_line1" value="{{ old('address_line1', old('street_address')) }}" 
                           placeholder="Street address, building number"
                           class="w-full bg-gray-800/50 border border-gray-600 rounded-lg px-3 py-2.5 text-white text-sm placeholder-gray-400 focus:border-accent focus:outline-none" required>
                  </div>

                  <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Address Line 2</label>
                    <input type="text" name="address_line2" value="{{ old('address_line2') }}" 
                           placeholder="Apartment, suite, floor (optional)"
                           class="w-full bg-gray-800/50 border border-gray-600 rounded-lg px-3 py-2.5 text-white text-sm placeholder-gray-400 focus:border-accent focus:outline-none">
                  </div>
                  
                  <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                      <label class="block text-sm font-medium text-gray-300 mb-2">City</label>
                      <input type="text" name="city" value="{{ old('city') }}" 
                             placeholder="City"
                         class="w-full bg-gray-800/50 border border-gray-600 rounded-lg px-3 py-2.5 text-white text-sm placeholder-gray-400 focus:border-accent focus:outline-none">
                    </div>
                    <div>
                      <label class="block text-sm font-medium text-gray-300 mb-2">State / District</label>
                      <input type="text" name="state" value="{{ old('state', old('district')) }}" 
                             placeholder="State / District"
                             class="w-full bg-gray-800/50 border border-gray-600 rounded-lg px-3 py-2.5 text-white text-sm placeholder-gray-400 focus:border-accent focus:outline-none">
                    </div>
                  </div>

                  <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                      <label class="block text-sm font-medium text-gray-300 mb-2">Postal Code</label>
                      <input type="text" name="postal_code" value="{{ old('postal_code') }}" 
                             placeholder="Postal code (optional)"
                             class="w-full bg-gray-800/50 border border-gray-600 rounded-lg px-3 py-2.5 text-white text-sm placeholder-gray-400 focus:border-accent focus:outline-none">
                    </div>
                    <div>
                      <label class="block text-sm font-medium text-gray-300 mb-2">Country</label>
                      <input type="text" name="country" value="{{ old('country') }}" 
                             placeholder="Country (optional)"
                             class="w-full bg-gray-800/50 border border-gray-600 rounded-lg px-3 py-2.5 text-white text-sm placeholder-gray-400 focus:border-accent focus:outline-none">
                    </div>
                  </div>
                  
                  <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Phone Number</label>
                    <input type="tel" name="phone" value="{{ old('phone') }}" 
                           placeholder="0781234567"
                           class="w-full bg-gray-800/50 border border-gray-600 rounded-lg px-3 py-2.5 text-white text-sm placeholder-gray-400 focus:border-accent focus:outline-none">
                  </div>
                  
                  <div class="flex items-center gap-2">
                    <input type="checkbox" name="is_default" value="1" id="new_default" class="rounded">
                    <label for="new_default" class="text-sm text-gray-300">Set as default address</label>
                  </div>
                  
                  <button type="submit" class="w-full bg-accent hover:bg-accent/80 text-black py-2.5 rounded-lg text-sm font-semibold transition-colors">
                    <i class="fas fa-plus mr-2"></i>
                    Add Address
                  </button>
                </form>
              </div>
            @endif

            @if(!empty($addresses) && $addresses->isNotEmpty())
              <!-- Saved Addresses -->
              <div class="bg-gray-800/30 rounded-lg p-4 border border-gray-700">
                <h3 class="font-semibold mb-6 text-white flex items-center gap-2">
                  <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                  </svg>
                  Saved Addresses
                </h3>
                <div class="space-y-3">
                  @foreach($addresses as $address)
                    <div class="bg-gray-800/50 rounded-lg p-3 border border-gray-700">
                      <div class="flex justify-between items-start mb-2">
                        <div class="flex-1">
                          <div class="font-medium text-sm flex items-center gap-2">
                            {{ $address->label ?? 'Address' }}
                            @if($address->is_default)
                              <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-emerald-900/30 text-emerald-400 border border-emerald-700/50">
                                <i class="fas fa-check text-xs mr-1"></i>
                                Default
                              </span>
                            @endif
                          </div>
                          <div class="text-xs text-gray-400 mt-1">
                            {{ $address->address_line1 ?? ($address->street_address ?? '') }}
                            @if(!empty($address->address_line2))
                              <span class="text-gray-500"> • {{ $address->address_line2 }}</span>
                            @endif
                          </div>
                          <div class="text-xs text-gray-500">
                            {{ $address->city ?? '' }}{{ !empty($address->state) ? ', ' . $address->state : (!empty($address->district) ? ', ' . $address->district : '') }}
                            @if(!empty($address->postal_code))
                              <span> {{ $address->postal_code }}</span>
                            @endif
                            @if(!empty($address->country))
                              <span> • {{ $address->country }}</span>
                            @endif
                          </div>
                          @if($address->phone)
                            <div class="text-xs text-gray-500 mt-1">
                              <i class="fas fa-phone text-xs mr-1"></i>
                              {{ $address->phone }}
                            </div>
                          @endif
                        </div>
                      </div>
                      
                      <div class="flex gap-2 pt-2 border-t border-gray-700">
                        <a href="/account?tab=address&edit={{ $address->id }}" 
                           class="text-xs px-3 py-1.5 bg-gray-700/50 border border-gray-600/50 text-gray-300 rounded-lg hover:bg-gray-600/50 hover:text-white transition-all font-medium">
                          Edit
                        </a>
                        
                        @unless($address->is_default)
                          <form method="POST" action="{{ route('account.address.default', $address->id) }}" class="inline">
                            @csrf
                            <button type="submit" class="text-xs px-3 py-1.5 bg-emerald-700/30 border border-emerald-600/50 text-emerald-300 rounded-lg hover:bg-emerald-600/50 hover:text-emerald-200 transition-all font-medium">
                              Set Default
                            </button>
                          </form>
                        @endunless
                        
                        <form method="POST" action="{{ route('account.address.destroy', $address->id) }}" data-confirm="Delete this address?" class="inline">
                          @csrf
                          @method('DELETE')
                          <button type="submit" class="text-xs px-3 py-1.5 bg-red-900/30 border border-red-700/50 text-red-400 rounded-lg hover:bg-red-900/50 hover:text-red-300 transition-all font-medium">
                            Delete
                          </button>
                        </form>
                      </div>
                    </div>
                  @endforeach
                </div>
              </div>
            @endif
          </div>

        @elseif($activeTab === 'saved-reels')
          @if(empty($savedReels) || $savedReels->isEmpty())
            <div class="text-center py-16">
              <svg class="w-16 h-16 mx-auto mb-4 text-gray-500 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
              </svg>
              <h3 class="text-lg font-semibold text-gray-400 mb-2">No saved reels yet</h3>
              <p class="text-gray-500">Your saved reels will appear here</p>
            </div>
          @else
            <div class="grid grid-cols-2 gap-3">
              @foreach($savedReels->take(8) as $savedReel)
                <div class="bg-gray-800/50 rounded-lg border border-gray-700 overflow-hidden js-reel-locked" role="button" tabindex="0" aria-label="Open reel (requires app)">
                  <div class="aspect-video bg-gray-900 relative">
                    @if($savedReel->reel && $savedReel->reel->thumbnail_url)
                      <img src="{{ $savedReel->reel->thumbnail_url }}" alt="{{ $savedReel->reel->title ?? 'Reel thumbnail' }}" class="w-full h-full object-cover">
                    @else
                      <div class="w-full h-full flex items-center justify-center">
                        <i class="fas fa-play text-gray-500 text-2xl"></i>
                      </div>
                    @endif
                    <div class="absolute top-2 right-2">
                      <form method="POST" action="/reels/{{ $savedReel->reel_id }}/unsave">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-black/50 text-red-400 p-1 rounded-full hover:bg-black/70">
                          <i class="fas fa-heart text-xs"></i>
                        </button>
                      </form>
                    </div>
                  </div>
                  <div class="p-2">
                    <div class="text-xs text-white font-medium truncate">
                      {{ $savedReel->reel->title ?? 'Untitled Reel' }}
                    </div>
                    <div class="text-xs text-gray-400">
                      Saved reels{{ $savedReel->created_at?->format('M d') }}
                    </div>
                  </div>
                </div>
              @endforeach
            </div>
            @if($savedReels->hasPages())
              <div class="text-center mt-4">
                <a href="/account?tab=saved-reels" class="text-accent text-sm hover:underline">View All Saved Reels</a>
              </div>
            @endif
          @endif

        @elseif($activeTab === 'deliveries')
          @if(empty($deliveries) || $deliveries->isEmpty())
            <div class="text-center py-16">
              <svg class="w-16 h-16 mx-auto mb-4 text-gray-500 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
              </svg>
              <h3 class="text-lg font-semibold text-gray-400 mb-2">No deliveries yet</h3>
              <p class="text-gray-500">Your delivery tracking will appear here</p>
            </div>
          @else
            <div class="space-y-3">
              @foreach($deliveries->take(10) as $delivery)
                <div class="bg-gray-800/50 rounded-lg p-3 border border-gray-700">
                  <div class="flex justify-between items-start mb-2">
                    <div>
                      <div class="font-medium text-sm flex items-center gap-2">
                        <i class="fas fa-box text-accent text-xs"></i>
                        Order #{{ $delivery->id }}
                      </div>
                      <div class="text-xs text-gray-400">{{ $delivery->created_at?->format('M d, Y H:i') }}</div>
                    </div>
                    <div class="text-right">
                      <div class="text-xs font-semibold {{ $delivery->status === 'delivered' ? 'text-green-400' : ($delivery->status === 'shipped' ? 'text-blue-400' : 'text-yellow-400') }}">
                        {{ ucfirst($delivery->status ?? 'Processing') }}
                      </div>
                      <div class="text-xs text-gray-400">{{ number_format($delivery->total_amount ?? 0) }} RWF</div>
                    </div>
                  </div>
                  <div class="flex justify-between items-center">
                    <div class="text-xs text-gray-500">
                      {{ $delivery->order_items_count ?? 0 }} items
                    </div>
                    <a href="/orders/{{ $delivery->id }}/track" class="text-xs text-accent hover:underline">Track Order</a>
                  </div>
                  
                  @if($delivery->status === 'shipped' || $delivery->status === 'delivered')
                    <div class="mt-2 pt-2 border-t border-gray-700">
                      <div class="flex items-center gap-2 text-xs">
                        <i class="fas fa-truck text-accent"></i>
                        @if($delivery->status === 'delivered')
                          <span class="text-green-400">Delivered</span>
                        @else
                          <span class="text-blue-400">Out for delivery</span>
                        @endif
                        <span class="text-gray-400">• Est. arrival: Today</span>
                      </div>
                    </div>
                  @endif
                </div>
              @endforeach
            </div>
          @endif

        @elseif($activeTab === 'reset')
          <div class="space-y-4">
            <p class="text-gray-400 text-sm">Change your account password below. Make sure to use a strong, unique password.</p>
            
            <div class="bg-gray-800/30 rounded-lg p-6 border border-gray-700">
              <form method="POST" action="{{ route('password.update') }}" class="space-y-6">
                @csrf
                @method('PUT')
                
                <div>
                  <label class="block text-sm font-medium text-gray-300 mb-2">Current Password</label>
                  <input type="password" name="current_password" required
                         class="w-full bg-gray-800/50 border border-gray-600 rounded-lg px-3 py-2.5 text-white text-sm placeholder-gray-400 focus:border-accent focus:outline-none">
                </div>
                
                <div>
                  <label class="block text-sm font-medium text-gray-300 mb-2">New Password</label>
                  <input type="password" name="password" required
                         class="w-full bg-gray-800/50 border border-gray-600 rounded-lg px-3 py-2.5 text-white text-sm placeholder-gray-400 focus:border-accent focus:outline-none">
                  <div class="text-xs text-gray-400 mt-1">Must be at least 8 characters long</div>
                </div>
                
                <div>
                  <label class="block text-sm font-medium text-gray-300 mb-2">Confirm New Password</label>
                  <input type="password" name="password_confirmation" required
                         class="w-full bg-gray-800/50 border border-gray-600 rounded-lg px-3 py-2.5 text-white text-sm placeholder-gray-400 focus:border-accent focus:outline-none">
                </div>
                
                <button type="submit" class="w-full bg-accent hover:bg-accent/80 text-black py-2.5 rounded-lg text-sm font-semibold transition-colors">
                  <i class="fas fa-key mr-2"></i>
                  Update Password
                </button>
              </form>
            </div>
            
            <!-- Password Security Tips -->
            <div class="bg-gray-800/30 rounded-lg p-3 border border-gray-700">
              <h5 class="font-medium text-accent text-sm mb-2 flex items-center gap-2">
                <i class="fas fa-shield-alt text-xs"></i>
                Password Security Tips
              </h5>
              <ul class="text-xs text-gray-300 space-y-1">
                <li>• Use at least 8 characters</li>
                <li>• Include uppercase and lowercase letters</li>
                <li>• Add numbers and special characters</li>
                <li>• Don't reuse passwords from other sites</li>
              </ul>
            </div>
          </div>

        @else
          <div class="text-center py-8 text-gray-400">
            <i class="fas fa-cog text-3xl mb-2"></i>
            <div class="text-sm">{{ ucfirst($activeTab) }} Section</div>
            <p class="text-xs mt-1">This section is coming soon</p>
          </div>
        @endif
      </div>
    </div>



  </div>

  <!-- Reels Download Modal -->
  @php
    $playStoreUrl = 'https://play.google.com/store/apps/details?id=com.toonga.app';
    $appStoreUrl = 'https://apps.apple.com/app/toonga';
  @endphp
  <div id="reelsDownloadModal" class="download-modal hidden" role="dialog" aria-modal="true" aria-hidden="true" aria-labelledby="reelsDownloadTitle">
    <div class="download-modal__panel" role="document">
      <div class="download-modal__top">
        <div>
          <h3 id="reelsDownloadTitle" class="download-modal__title">Get the Toonga app to watch reels</h3>
          <div class="download-modal__subtitle">Reels are available in the mobile app. Download Toonga to continue.</div>
        </div>
        <button type="button" class="download-modal__close" id="reelsDownloadClose" aria-label="Close">
          <i class="fas fa-times" aria-hidden="true"></i>
        </button>
      </div>

      <div class="download-modal__actions">
        <a class="download-modal__btn" href="{{ $playStoreUrl }}" target="_blank" rel="noopener" aria-label="Download from Google Play">
          <i class="fa-brands fa-google-play" aria-hidden="true"></i>
          <span>Google Play</span>
        </a>
        <a class="download-modal__btn" href="{{ $appStoreUrl }}" target="_blank" rel="noopener" aria-label="Download from the App Store">
          <i class="fa-brands fa-apple" aria-hidden="true"></i>
          <span>App Store</span>
        </a>
      </div>
      <div class="download-modal__note">Already have the app? Open it and sign in with this account.</div>
    </div>
  </div>

  <!-- Bottom Navigation -->
  <nav class="app-bottom-nav" role="navigation" aria-label="App Navigation">
    <a href="/" class="bn-item {{ request()->is('/') ? 'active' : '' }}" data-nav="home" aria-label="Home">
      <svg class="ico" viewBox="0 0 24 24" fill="currentColor"><path d="M12 3l9 8h-3v9h-5v-6H11v6H6v-9H3l9-8z"/></svg>
      <span>Home</span>
    </a>
    <a href="#" id="toongaOpenNavBottom" class="bn-item" data-nav="pay" aria-label="Pay with Toonga">
      <img src="/image/logo.png" alt="Toonga" class="ico" style="border-radius:6px"/>
      <span>Pay</span>
    </a>
    <a href="{{ route('cart.index') }}" class="bn-item {{ request()->routeIs('cart.index') ? 'active' : '' }}" data-nav="cart" aria-label="Cart">
      <svg class="ico" viewBox="0 0 24 24" fill="currentColor"><path d="M7 18c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zm10 0c-1.1 0-1.99.9-1.99 2S15.9 22 17 22s2-.9 2-2-.9-2-2-2zM7.17 14h9.66c.75 0 1.41-.41 1.75-1.03l3.58-6.49A1 1 0 0018.89 5H6.21l-.94-2H2v2h2l3.6 7.59-1.35 2.44A2 2 0 006 17h12v-2H7.42a.25.25 0 01-.25-.25c0-.04.01-.08.03-.11L7.17 14z"/></svg>
      <span>Cart</span>
      @php $cartCount = session('cart_count') ?? 0; @endphp
      @if(($cartCount ?? 0) > 0)
        <span class="bn-count" aria-hidden="true">{{ min($cartCount, 99) }}</span>
      @endif
    </a>
    <a href="/account" class="bn-item active" data-nav="account" aria-label="Account">
      <svg class="ico" viewBox="0 0 24 24" fill="currentColor"><path d="M12 12c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm0 2c-3.31 0-10 1.66-10 5v3h20v-3c0-3.34-6.69-5-10-5z"/></svg>
      <span>Account</span>
    </a>
  </nav>

  <script>
    // Drawer functionality
    (function(){
      const drawer = document.getElementById('appDrawer');
      const drawerMask = document.getElementById('drawerMask');
      const toggle = document.querySelector('.nav-toggle');
      
      function openDrawer(){
        drawer.classList.add('open');
        drawer.setAttribute('aria-hidden','false');
        drawerMask.classList.add('open');
        document.body.classList.add('drawer-open');
      }
      
      function closeDrawer(){
        drawer.classList.remove('open');
        drawer.setAttribute('aria-hidden','true');
        drawerMask.classList.remove('open');
        document.body.classList.remove('drawer-open');
      }
      
      toggle?.addEventListener('click', function(){
        if(drawer.classList.contains('open')) closeDrawer();
        else openDrawer();
      });
      
      drawerMask?.addEventListener('click', closeDrawer);
      
      document.addEventListener('keydown', function(e){
        if(e.key === 'Escape') closeDrawer();
      });
    })();

    // Redirect to desktop if screen is large
    function checkScreenSize() {
      if (window.innerWidth >= 1024) {
        window.location.href = '/account{{ request()->getQueryString() ? "?" . request()->getQueryString() : "" }}';
      }
    }
    
    // Check on load and resize
    checkScreenSize();
    window.addEventListener('resize', checkScreenSize);



    // Enhanced mobile functionality
    document.addEventListener('DOMContentLoaded', function() {
      // Reels download gate
      const reelsModal = document.getElementById('reelsDownloadModal');
      const reelsClose = document.getElementById('reelsDownloadClose');
      const openReelsGate = function(){
        if(!reelsModal) return;
        reelsModal.classList.remove('hidden');
        reelsModal.setAttribute('aria-hidden','false');
        document.body.classList.add('drawer-open');
      };
      const closeReelsGate = function(){
        if(!reelsModal) return;
        reelsModal.classList.add('hidden');
        reelsModal.setAttribute('aria-hidden','true');
        document.body.classList.remove('drawer-open');
      };

      reelsClose?.addEventListener('click', function(e){ e.preventDefault(); closeReelsGate(); });
      reelsModal?.addEventListener('click', function(e){ if(e.target === reelsModal) closeReelsGate(); });
      document.addEventListener('keydown', function(e){ if(e.key === 'Escape') closeReelsGate(); });

      document.querySelectorAll('.js-reel-locked').forEach(function(tile){
        tile.addEventListener('click', function(e){
          if (e.target.closest('form') || e.target.closest('button') || e.target.closest('a')) return;
          openReelsGate();
        });
        tile.addEventListener('keydown', function(e){
          if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            openReelsGate();
          }
        });
      });

      document.querySelectorAll('[data-drawer-toggle]').forEach(function(btn){
        const targetId = btn.getAttribute('data-drawer-toggle');
        const targetEl = document.getElementById(targetId);
        if (!targetEl) { return; }
        targetEl.style.maxHeight = '0px';
        btn.addEventListener('click', function(){
          const expanded = !btn.classList.contains('open');
          btn.classList.toggle('open', expanded);
          btn.setAttribute('aria-expanded', expanded ? 'true' : 'false');
          targetEl.classList.toggle('open', expanded);
          if (expanded) {
            targetEl.style.maxHeight = targetEl.scrollHeight + 'px';
            targetEl.setAttribute('aria-hidden', 'false');
          } else {
            targetEl.style.maxHeight = '0px';
            targetEl.setAttribute('aria-hidden', 'true');
          }
        });
      });

      // Add loading states to form submissions
      const forms = document.querySelectorAll('form');
      forms.forEach(form => {
        form.addEventListener('submit', function(e) {
          const submitBtn = this.querySelector('button[type="submit"]');
          if (submitBtn && this.checkValidity()) {
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Processing...';
            submitBtn.disabled = true;
            
            // Re-enable after 10 seconds as fallback
            setTimeout(() => {
              submitBtn.innerHTML = originalText;
              submitBtn.disabled = false;
            }, 10000);
          }
        });
      });

      // Smooth scroll for anchor links
      const anchorLinks = document.querySelectorAll('a[href^="#"]');
      anchorLinks.forEach(link => {
        link.addEventListener('click', function(e) {
          e.preventDefault();
          const target = document.querySelector(this.getAttribute('href'));
          if (target) {
            target.scrollIntoView({
              behavior: 'smooth',
              block: 'start'
            });
          }
        });
      });

      // Auto-hide success messages after 5 seconds
      const successMessages = document.querySelectorAll('.bg-emerald-900\\/20');
      successMessages.forEach(message => {
        setTimeout(() => {
          message.style.opacity = '0';
          message.style.transform = 'translateY(-10px)';
          setTimeout(() => {
            message.remove();
          }, 300);
        }, 5000);
      });

      // Input focus enhancements
      const inputs = document.querySelectorAll('input, textarea, select');
      inputs.forEach(input => {
        input.addEventListener('focus', function() {
          this.style.transform = 'scale(1.01)';
          this.style.boxShadow = '0 0 0 2px rgba(243, 185, 58, 0.2)';
        });
        
        input.addEventListener('blur', function() {
          this.style.transform = 'scale(1)';
          this.style.boxShadow = '';
        });
      });

      // Enhanced card hover effects
      const cards = document.querySelectorAll('.mobile-card, .bg-gray-800\\/50');
      cards.forEach(card => {
        card.addEventListener('touchstart', function() {
          this.style.transform = 'scale(0.98)';
        });
        
        card.addEventListener('touchend', function() {
          this.style.transform = 'scale(1)';
        });
      });

      // Tab switching with history
      const tabLinks = document.querySelectorAll('a[href*="tab="]');
      tabLinks.forEach(link => {
        link.addEventListener('click', function(e) {
          // Add a subtle loading state
          const loader = document.createElement('div');
          loader.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
          loader.className = 'fixed top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 bg-black/80 text-white p-4 rounded-lg z-50';
          document.body.appendChild(loader);
          
          setTimeout(() => {
            loader.remove();
          }, 500);
        });
      });

      // Form validation feedback
      const requiredInputs = document.querySelectorAll('input[required], select[required], textarea[required]');
      requiredInputs.forEach(input => {
        input.addEventListener('invalid', function() {
          this.style.borderColor = '#ef4444';
          this.style.boxShadow = '0 0 0 2px rgba(239, 68, 68, 0.2)';
          
          // Add error message if not exists
          if (!this.nextElementSibling || !this.nextElementSibling.classList.contains('error-message')) {
            const errorMsg = document.createElement('div');
            errorMsg.className = 'error-message text-xs text-red-400 mt-1';
            errorMsg.textContent = this.validationMessage;
            this.parentNode.appendChild(errorMsg);
          }
        });
        
        input.addEventListener('input', function() {
          if (this.validity.valid) {
            this.style.borderColor = '';
            this.style.boxShadow = '';
            
            // Remove error message
            const errorMsg = this.parentNode.querySelector('.error-message');
            if (errorMsg) {
              errorMsg.remove();
            }
          }
        });
      });

      // Confirmation dialogs for destructive actions are handled by AppConfirm.

      // Pull-to-refresh simulation (visual feedback only)
      let startY = 0;
      let currentY = 0;
      let isPulling = false;
      
      document.addEventListener('touchstart', function(e) {
        startY = e.touches[0].pageY;
      });
      
      document.addEventListener('touchmove', function(e) {
        currentY = e.touches[0].pageY;
        if (currentY > startY + 100 && window.scrollY === 0 && !isPulling) {
          isPulling = true;
          document.body.style.transform = 'translateY(20px)';
          document.body.style.transition = 'transform 0.2s ease';
        }
      });
      
      document.addEventListener('touchend', function() {
        if (isPulling) {
          isPulling = false;
          document.body.style.transform = '';
          setTimeout(() => {
            document.body.style.transition = '';
          }, 200);
        }
      });


    });

    // Profile Dropdown Functions
    function toggleProfileDropdown() {
      const dropdown = document.getElementById('profile-dropdown');
      const isOpen = dropdown.classList.contains('open');
      
      if (isOpen) {
        closeProfileDropdown();
      } else {
        openProfileDropdown();
      }
    }
    
    function openProfileDropdown() {
      const dropdown = document.getElementById('profile-dropdown');
      dropdown.classList.add('open');
      dropdown.style.opacity = '1';
      dropdown.style.pointerEvents = 'auto';
      dropdown.style.transform = 'scale(1)';
    }
    
    function closeProfileDropdown() {
      const dropdown = document.getElementById('profile-dropdown');
      dropdown.classList.remove('open');
      dropdown.style.opacity = '0';
      dropdown.style.pointerEvents = 'none';
      dropdown.style.transform = 'scale(0.95)';
    }

    // Close profile dropdown when clicking outside
    document.addEventListener('click', function(e) {
      const dropdown = document.getElementById('profile-dropdown');
      const profileButton = e.target.closest('button[onclick="toggleProfileDropdown()"]');
      
      if (!dropdown.contains(e.target) && !profileButton && dropdown.classList.contains('open')) {
        closeProfileDropdown();
      }
    });

    // Make functions globally available
    window.toggleProfileDropdown = toggleProfileDropdown;
  </script>
  <script>
    // Toonga Pay button behavior in bottom nav
    (function(){
      const payBtn = document.getElementById('toongaOpenNavBottom');
      if(payBtn){
        payBtn.addEventListener('click', function(e){
          e.preventDefault();
          const fab = document.getElementById('toongaFab');
          const headerBtn = document.getElementById('toongaOpenNav');
          if(fab){ fab.click(); return; }
          if(headerBtn){ headerBtn.click(); return; }
          window.location.href = '/pay/toonga/form';
        });
      }
    })();
  </script>

  <div id="app-toast" class="app-toast-wrap" aria-live="polite" aria-atomic="true"></div>
  <div id="app-confirm" class="app-confirm" role="dialog" aria-modal="true" aria-labelledby="app-confirm-title">
    <div class="app-confirm__backdrop" data-confirm-cancel></div>
    <div class="app-confirm__card">
      <div id="app-confirm-title" class="app-confirm__title">Confirm action</div>
      <div id="app-confirm-message" class="app-confirm__message"></div>
      <div class="app-confirm__actions">
        <button type="button" class="app-confirm__btn app-confirm__btn--cancel" data-confirm-cancel>Cancel</button>
        <button type="button" class="app-confirm__btn app-confirm__btn--ok" data-confirm-ok>Confirm</button>
      </div>
    </div>
  </div>

  <script>
    (function(){
      const toastWrap = document.getElementById('app-toast');
      const confirmWrap = document.getElementById('app-confirm');
      const confirmMessage = document.getElementById('app-confirm-message');
      let confirmResolver = null;

      function showToast(type, message, timeout) {
        if (!toastWrap) return;
        const toast = document.createElement('div');
        toast.className = `app-toast app-toast--${type || 'info'}`;
        toast.textContent = message;
        toastWrap.appendChild(toast);
        setTimeout(() => {
          toast.style.opacity = '0';
          toast.style.transform = 'translateY(6px)';
          setTimeout(() => toast.remove(), 200);
        }, timeout || 2800);
      }

      window.Toast = {
        success: (msg) => showToast('success', msg),
        error: (msg) => showToast('error', msg),
        info: (msg) => showToast('info', msg),
      };

      window.AppConfirm = (message) => {
        if (!confirmWrap || !confirmMessage) {
          return Promise.resolve(true);
        }
        confirmMessage.textContent = message || 'Are you sure?';
        confirmWrap.classList.add('is-open');
        return new Promise((resolve) => {
          confirmResolver = resolve;
        });
      };

      function closeConfirm(result) {
        if (!confirmWrap) return;
        confirmWrap.classList.remove('is-open');
        if (confirmResolver) {
          confirmResolver(result);
          confirmResolver = null;
        }
      }

      confirmWrap?.querySelectorAll('[data-confirm-cancel]').forEach((btn) => {
        btn.addEventListener('click', () => closeConfirm(false));
      });
      confirmWrap?.querySelector('[data-confirm-ok]')?.addEventListener('click', () => closeConfirm(true));

      window.addEventListener('toast', (event) => {
        const detail = event.detail || {};
        showToast(detail.type || 'info', detail.message || '');
      });

      window.alert = (message) => showToast('info', message || '');

      document.addEventListener('submit', (event) => {
        const form = event.target;
        if (!form || form.getAttribute('data-confirm') === null) return;
        if (form.dataset.confirmed === '1') return;
        event.preventDefault();
        window.AppConfirm(form.getAttribute('data-confirm')).then((ok) => {
          if (!ok) return;
          form.dataset.confirmed = '1';
          form.submit();
        });
      });
    })();
  </script>
</body>
</html>
