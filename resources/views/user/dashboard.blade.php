<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>My Account — Toonga</title>

  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  @include('partials.vite', ['assets' => ['resources/css/app.css','resources/js/app.js']])

  <style>
    :root{
      /* base */
      --bg: #000000;
      --bg-deep: #030305;
      --glass: rgba(255,255,255,0.03);

      /* accents */
      --accent: #f3b93a;
      --accent-strong: #fbbf24;
      --accent-glow: rgba(243,185,58,0.3);
      --muted: #8b93a0;
      --muted-2: #aeb6bd;
      --focus-color: rgba(243,185,58,0.14);

      /* shadows */
      --shadow-soft: 0 8px 26px rgba(0,0,0,0.6);
      --shadow-strong: 0 18px 50px rgba(0,0,0,0.7);

      --header-h: 56px;
      --radius: 12px;
      --ease: cubic-bezier(.2,.9,.25,1);
    }

    body { 
      margin:0; 
      font-family:Inter,system-ui,-apple-system,sans-serif; 
      background-color:#000000; 
      padding-top:var(--header-h);
    }
    .nav-link-active { color:#f3b93a; border-color:#f3b93a; }
    .dropdown-content { 
      max-height: 0; 
      overflow: hidden; 
      transition: max-height 0.3s ease-out; 
    }
    .dropdown-content.active { max-height: 1000px; }
    .dropdown-arrow { transition: transform 0.3s ease; }
    .dropdown-arrow.active { transform: rotate(180deg); }

    /* Sidebar styles - make it truly sticky and scrollable */
    .sidebar-container {
      position: sticky;
      top: calc(var(--header-h) + 1rem);
      max-height: calc(100vh - var(--header-h) - 2rem);
      overflow-y: auto;
      overflow-x: hidden;
      /* Custom scrollbar */
      scrollbar-width: thin;
      scrollbar-color: rgba(243,185,58,0.3) rgba(0,0,0,0.2);
    }
    
    .sidebar-container::-webkit-scrollbar {
      width: 6px;
    }
    
    .sidebar-container::-webkit-scrollbar-track {
      background: rgba(0,0,0,0.2);
      border-radius: 3px;
    }
    
    .sidebar-container::-webkit-scrollbar-thumb {
      background: rgba(243,185,58,0.3);
      border-radius: 3px;
    }
    
    .sidebar-container::-webkit-scrollbar-thumb:hover {
      background: rgba(243,185,58,0.5);
    }

    /* ===================== ARTISTIC HEADER ===================== */
    header.site-header{
      position:fixed;
      top:0;
      left:0;
      right:0;
      z-index:70;
      width:100%;
      height:var(--header-h);
      transition:all .35s var(--ease);
      background: linear-gradient(135deg, rgba(10,10,10,0.85) 0%, rgba(20,15,10,0.9) 50%, rgba(15,10,5,0.85) 100%);
      border-bottom:2px solid transparent;
      backdrop-filter: blur(20px) saturate(120%);
      -webkit-backdrop-filter: blur(20px) saturate(120%);
      overflow:visible;
    }
    
    /* Animated gradient border */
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
    
    /* Glowing orbs in header background */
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
      box-shadow: 0 10px 40px rgba(243,185,58,0.1), 0 20px 60px rgba(0,0,0,0.9);
      border-bottom-color: rgba(243,185,58,0.2);
    }
    
    .header-inner{
      display:flex;
      align-items:center;
      justify-content:space-between;
      gap:12px;
      padding:8px 20px;
      height:100%;
      position:relative;
      z-index:2;
      max-width:1400px;
      margin:0 auto;
    }

    /* Artistic logo with glow effect */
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
      background: linear-gradient(135deg, rgba(243,185,58,0.1), rgba(251,191,36,0.05));
      border: 1px solid rgba(243,185,58,0.3);
      box-shadow: 
        0 4px 14px rgba(0,0,0,0.6),
        inset 0 1px 0 rgba(255,255,255,0.1),
        0 0 20px rgba(243,185,58,0.1);
      display:flex;
      align-items:center;
      justify-content:center;
      width:36px;
      height:36px;
      animation: logoGlow 3s ease-in-out infinite;
    }
    
    @keyframes logoGlow {
      0%, 100% { box-shadow: 0 4px 14px rgba(0,0,0,0.6), inset 0 1px 0 rgba(255,255,255,0.1), 0 0 20px rgba(243,185,58,0.1); }
      50% { box-shadow: 0 4px 14px rgba(0,0,0,0.6), inset 0 1px 0 rgba(255,255,255,0.1), 0 0 30px rgba(243,185,58,0.3); }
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

    .logo-text{display:block}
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
      color:var(--muted-2);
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

    /* Enhanced artistic buttons */
    .hbtn{
      display:inline-flex;
      align-items:center;
      justify-content:center;
      gap:8px;
      min-height:36px;
      height:36px;
      padding:0 14px;
      border-radius:11px;
      border:1px solid rgba(243,185,58,0.15);
      background: linear-gradient(135deg, rgba(30,30,30,0.6), rgba(20,20,20,0.8));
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
      text-decoration: none;
    }
    
    /* Button hover glow effect */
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
      transform: translateY(-3px);
      box-shadow: 
        0 8px 24px rgba(0,0,0,0.6),
        0 0 30px rgba(243,185,58,0.2),
        inset 0 1px 0 rgba(255,255,255,0.1);
      background: linear-gradient(135deg, rgba(40,35,30,0.8), rgba(30,25,20,0.9));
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

    .hbtn.danger{
      background: linear-gradient(135deg, rgba(60,20,20,0.6), rgba(40,15,15,0.8));
      border-color: rgba(239,68,68,0.3);
      color: #fca5a5;
    }

    .hbtn.danger:hover{
      background: linear-gradient(135deg, rgba(80,25,25,0.8), rgba(60,20,20,0.9));
      border-color: rgba(239,68,68,0.5);
    }

    /* Enhanced Input Styles */
    input[type="text"],
    input[type="email"],
    input[type="password"],
    input[type="tel"],
    input[type="number"],
    input[type="search"],
    textarea,
    select {
      background: #1c1c1e;
      border: 1px solid #2c2c2e;
      color: #e5e5e7;
      padding: 10px 14px;
      border-radius: 14px;
      font-size: 14px;
      font-weight: 400;
      transition: all 0.3s var(--ease);
      box-shadow: 
        0 2px 8px rgba(0,0,0,0.2),
        inset 0 1px 2px rgba(255,255,255,0.02);
      outline: none;
      width: 100%;
    }

    input[type="text"]::placeholder,
    input[type="email"]::placeholder,
    input[type="password"]::placeholder,
    input[type="tel"]::placeholder,
    input[type="number"]::placeholder,
    input[type="search"]::placeholder,
    textarea::placeholder {
      color: #8e8e93;
      opacity: 0.8;
    }

    input[type="text"]:focus,
    input[type="email"]:focus,
    input[type="password"]:focus,
    input[type="tel"]:focus,
    input[type="number"]:focus,
    input[type="search"]:focus,
    textarea:focus,
    select:focus {
      border-color: var(--accent);
      background: #252528;
      box-shadow: 
        0 4px 16px rgba(243,185,58,0.2),
        0 0 0 3px rgba(243,185,58,0.12),
        inset 0 1px 2px rgba(255,255,255,0.03);
      transform: translateY(-1px);
    }

    input[type="text"]:hover,
    input[type="email"]:hover,
    input[type="password"]:hover,
    input[type="tel"]:hover,
    input[type="number"]:hover,
    input[type="search"]:hover,
    textarea:hover,
    select:hover {
      border-color: #3a3a3c;
      background: #232325;
      box-shadow: 
        0 3px 12px rgba(0,0,0,0.3),
        inset 0 1px 2px rgba(255,255,255,0.03);
    }

    /* Disabled state */
    input:disabled,
    textarea:disabled,
    select:disabled {
      opacity: 0.5;
      cursor: not-allowed;
      background: rgba(28,28,30,0.5);
    }

    /* Checkbox and radio styling */
    input[type="checkbox"],
    input[type="radio"] {
      width: 18px;
      height: 18px;
      border: 2px solid #2c2c2e;
      border-radius: 6px;
      background: #1c1c1e;
      cursor: pointer;
      transition: all 0.2s var(--ease);
      position: relative;
      appearance: none;
      -webkit-appearance: none;
      flex-shrink: 0;
    }

    input[type="radio"] {
      border-radius: 50%;
    }

    input[type="checkbox"]:hover,
    input[type="radio"]:hover {
      border-color: #3a3a3c;
      box-shadow: 0 0 8px rgba(243,185,58,0.2);
    }

    input[type="checkbox"]:checked,
    input[type="radio"]:checked {
      background: linear-gradient(135deg, var(--accent), var(--accent-strong));
      border-color: var(--accent);
      box-shadow: 
        0 2px 8px rgba(243,185,58,0.3),
        inset 0 1px 2px rgba(255,255,255,0.2);
    }

    input[type="checkbox"]:checked::after {
      content: '✓';
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      color: #1c1c1e;
      font-size: 12px;
      font-weight: 700;
    }

    input[type="radio"]:checked::after {
      content: '';
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      width: 8px;
      height: 8px;
      background: #1c1c1e;
      border-radius: 50%;
    }

    /* Label styling */
    label {
      color: var(--muted-2);
      font-size: 14px;
      font-weight: 500;
      margin-bottom: 6px;
      display: block;
      transition: color 0.2s var(--ease);
    }

    label:has(+ input:focus),
    label:has(+ textarea:focus),
    label:has(+ select:focus) {
      color: var(--accent);
    }

    /* Select dropdown arrow */
    select {
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23f3b93a' d='M6 9L1 4h10z'/%3E%3C/svg%3E");
      background-repeat: no-repeat;
      background-position: right 12px center;
      padding-right: 36px;
      cursor: pointer;
    }

    select option {
      background: #1c1c1e;
      color: #e5e5e7;
      padding: 8px;
    }

    /* Textarea specific */
    textarea {
      min-height: 100px;
      resize: vertical;
      line-height: 1.6;
    }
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

    // Active tab (payments by default)
    $activeTab = request('tab', 'payments');

  // If the orders tab is active, preload the user's orders for inline rendering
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

  // If the miles tab is active, preload miles transactions
  if ($activeTab === 'miles') {
    try {
      $milesTransactions = \App\Models\MilesTransaction::where('user_id', $user->id)
        ->orderByDesc('created_at')
        ->paginate(15);
    } catch (\Throwable $e) {
      $milesTransactions = collect();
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

  // Address and password tabs are simple panels; no complex preload required.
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
  @endphp
</head>

<body class="bg-black text-gray-100">
  <!-- Header -->
  <header id="site-header" class="site-header" role="banner">
    <div class="header-inner">
      <a class="logo-wrap" href="/" title="Toonga — Save While Spending">
        <div class="logo-badge">
          <img src="/image/logo.png" alt="Toonga logo" width="24" height="24">
          <span class="logo-dot" aria-hidden="true"></span>
        </div>
        <div class="logo-text">
          <div class="logo-title">Toonga</div>
          <div class="logo-sub">Save While Spending</div>
        </div>
      </a>

      <div class="spacer"></div>

      <nav class="header-actions">
        <a href="/offers" class="hbtn">
          <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <path d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
          <span class="hidden sm:inline">Offers</span>
        </a>

        <a href="/cart" class="hbtn">
          <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <circle cx="9" cy="21" r="1" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            <circle cx="20" cy="21" r="1" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M1 1h4l2.68 13.39a2 2 0 002 1.61h9.72a2 2 0 002-1.61L23 6H6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
          <span class="hidden sm:inline">Cart</span>
        </a>

        <a href="/account" class="hbtn">
          <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2" stroke-width="2" stroke-linecap="round"/>
            <circle cx="12" cy="7" r="4" stroke-width="2"/>
          </svg>
          <span class="hidden sm:inline">{{ $user->name }}</span>
        </a>
        
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="hbtn danger">
            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <span>Sign out</span>
          </button>
        </form>
      </nav>
    </div>
  </header>

  <div class="max-w-7xl mx-auto px-4 py-8 grid grid-cols-1 lg:grid-cols-4 gap-8">
    <!-- Sidebar -->
    <aside class="lg:col-span-1">
      <div class="sidebar-container bg-neutral-900 rounded-xl border border-neutral-800 shadow-sm p-5">
        <!-- Profile Header -->
        <div class="mb-4">
          <div class="flex items-center gap-3">
            <div class="rounded-full bg-neutral-800 w-12 h-12 flex items-center justify-center text-lg font-semibold text-amber-400">
              {{ strtoupper(substr($user->name,0,1)) }}
            </div>
            <div>
              <div class="text-sm text-gray-100 font-semibold">{{ $user->name }}</div>
              <div class="text-xs text-gray-400">{{ $user->email }}</div>
            </div>
          </div>

          <!-- Miles summary -->
          <div class="mt-3 text-sm text-gray-300">
            <span class="font-semibold text-amber-400">{{ number_format($milesData['available_miles']) }}</span> Miles available
          </div>

          <!-- Compact stats -->
          <div class="mt-4 grid grid-cols-3 text-center border-t border-neutral-800 pt-3 text-xs">
            <div>
              <div class="font-semibold text-gray-100">{{ $stats['total_orders'] }}</div>
              <div class="text-gray-500">Orders</div>
            </div>
            <div>
              <div class="font-semibold text-gray-100">{{ number_format($milesData['total_miles']) }}</div>
              <div class="text-gray-500">Total Miles</div>
            </div>
            <div>
              <div class="font-semibold text-gray-100">{{ $stats['cashback'] }} RWF</div>
              <div class="text-gray-500">Cashback</div>
            </div>
          </div>
        </div>

        <!-- Quick Actions -->
        <div class="border-t border-neutral-800 pt-4">
          <div class="text-xs font-semibold text-gray-500 mb-2">Quick Actions</div>
            <div class="grid grid-cols-2 gap-2">
            <a href="/account?tab=orders" class="text-sm text-center py-2 rounded bg-neutral-800 hover:bg-neutral-700 border border-neutral-700 text-gray-300 hover:text-amber-400">My Orders</a>
            <a href="/account?tab=deliveries" class="text-sm text-center py-2 rounded bg-neutral-800 hover:bg-neutral-700 border border-neutral-700 text-gray-300 hover:text-amber-400">My Deliveries</a>
            <a href="/account?tab=miles" class="text-sm text-center py-2 rounded bg-neutral-800 hover:bg-neutral-700 border border-neutral-700 text-gray-300 hover:text-amber-400">My Miles</a>
            <a href="/account?tab=saved-reels" class="text-sm text-center py-2 rounded bg-neutral-800 hover:bg-neutral-700 border border-neutral-700 text-gray-300 hover:text-amber-400">My Saved Reels</a>
          </div>
        </div>

          <!-- Compact Menu (duplicate of header tabs + key account links) -->
          <div class="mt-4 border-t border-neutral-800 pt-4">
            <button onclick="toggleDropdown('menu')" class="w-full flex items-center justify-between text-xs font-semibold text-gray-500 mb-2 hover:text-amber-400 cursor-pointer">
              <span>Menu</span>
              <svg id="menu-arrow" class="dropdown-arrow w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
              </svg>
            </button>
            <div id="menu-content" class="dropdown-content">
              <ul class="text-sm space-y-2 text-gray-300">
                <li><a href="/account?tab=payments" class="flex items-center gap-2 hover:text-amber-400">Payments</a></li>
                <li><a href="/account?tab=orders" class="flex items-center gap-2 hover:text-amber-400">Orders</a></li>
                <li><a href="/account?tab=miles" class="flex items-center gap-2 hover:text-amber-400">Miles</a></li>
                <li><a href="/account?tab=saved-reels" class="flex items-center gap-2 hover:text-amber-400">Saved Reels</a></li>
                <li><a href="/account?tab=address" class="flex items-center gap-2 hover:text-amber-400">Delivery Address</a></li>
                <li><a href="/account?tab=deliveries" class="flex items-center gap-2 hover:text-amber-400">My Deliveries</a></li>
                <li><a href="/account?tab=reset" class="flex items-center gap-2 hover:text-amber-400">Reset Password</a></li>
              </ul>
            </div>
          </div>

        <!-- Account Section -->
        <div class="border-t border-neutral-800 pt-4 mt-4">
          <button onclick="toggleDropdown('account')" class="w-full flex items-center justify-between text-xs font-semibold text-gray-500 mb-2 hover:text-amber-400 cursor-pointer">
            <span>Account</span>
            <svg id="account-arrow" class="dropdown-arrow w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
            </svg>
          </button>
          <div id="account-content" class="dropdown-content">
            <ul class="text-sm space-y-2 text-gray-300">
              <li><a href="/account?tab=address" class="hover:text-amber-400 flex items-center gap-2">Delivery Address</a></li>
              <li><a href="/account" class="hover:text-amber-400 flex items-center gap-2">My Payments</a></li>
              <li><a href="/account?tab=reset" class="hover:text-amber-400 flex items-center gap-2">Reset Password</a></li>
              <li>
                <form method="POST" action="{{ route('logout') }}">
                  @csrf
                  <button type="submit" class="flex items-center gap-2 text-sm text-red-400 hover:underline">
                    Log Out
                  </button>
                </form>
              </li>
            </ul>
          </div>
        </div>

        <!-- Support Section -->
        <div class="border-t border-neutral-800 pt-4 mt-4">
          <button onclick="toggleDropdown('support')" class="w-full flex items-center justify-between text-xs font-semibold text-gray-500 mb-2 hover:text-amber-400 cursor-pointer">
            <span>Support</span>
            <svg id="support-arrow" class="dropdown-arrow w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
            </svg>
          </button>
          <div id="support-content" class="dropdown-content">
            <ul class="text-sm space-y-2 text-gray-300">
              <li><a href="/help" class="hover:text-amber-400 flex items-center gap-2">Help & Support</a></li>
              <li><a href="/terms" class="hover:text-amber-400 flex items-center gap-2">Terms & Privacy</a></li>
            </ul>
          </div>
        </div>
      </div>
    </aside>

    <!-- Main Content -->
    <main class="lg:col-span-3 space-y-6">
      <!-- Dashboard overview cards (moved above tabs) -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
          <a href="/account?tab=orders" class="block p-4 bg-neutral-900 rounded-lg border border-neutral-800 hover:shadow hover:border-amber-400/50 transition-colors">
            <div class="text-sm text-gray-400">Orders</div>
            <div class="mt-2 text-2xl font-semibold text-gray-100">{{ number_format($stats['total_orders'] ?? 0) }}</div>
            <div class="text-xs text-gray-500 mt-1">View your recent orders</div>
          </a>

          <a href="/account?tab=miles" class="block p-4 bg-neutral-900 rounded-lg border border-neutral-800 hover:shadow hover:border-amber-400/50 transition-colors">
            <div class="text-sm text-gray-400">Miles</div>
            <div class="mt-2 text-2xl font-semibold text-amber-400">{{ number_format($milesData['available_miles'] ?? 0) }}</div>
            <div class="text-xs text-gray-500 mt-1">Available miles</div>
          </a>

          <a href="/account?tab=payments" class="block p-4 bg-neutral-900 rounded-lg border border-neutral-800 hover:shadow hover:border-amber-400/50 transition-colors">
            <div class="text-sm text-gray-400">Cashback</div>
            <div class="mt-2 text-2xl font-semibold text-gray-100">{{ number_format($stats['cashback'] ?? 0) }} RWF</div>
            <div class="text-xs text-gray-500 mt-1">Your available cashback</div>
          </a>
        </div>

      <!-- Page Navigation Tabs -->
        <nav class="border-b border-neutral-800 mb-6">
        <ul class="flex flex-wrap gap-6 text-sm font-medium">
          <li>
            <a href="/account?tab=payments" class="pb-2 border-b-2 {{ $activeTab === 'payments' ? 'nav-link-active' : 'border-transparent text-gray-400 hover:border-gray-600 hover:text-gray-300' }}">Payments</a>
          </li>
          <li>
            <a href="/account?tab=orders" class="pb-2 border-b-2 {{ $activeTab === 'orders' ? 'nav-link-active' : 'border-transparent text-gray-400 hover:border-gray-600 hover:text-gray-300' }}">Orders</a>
          </li>
          <li>
            <a href="/account?tab=miles" class="pb-2 border-b-2 {{ $activeTab === 'miles' ? 'nav-link-active' : 'border-transparent text-gray-400 hover:border-gray-600 hover:text-gray-300' }}">Miles</a>
          </li>
          <li>
            <a href="/account?tab=saved-reels" class="pb-2 border-b-2 {{ $activeTab === 'saved-reels' ? 'nav-link-active' : 'border-transparent text-gray-400 hover:border-gray-600 hover:text-gray-300' }}">Saved Reels</a>
          </li>
          <li>
            <a href="/account?tab=address" class="pb-2 border-b-2 {{ $activeTab === 'address' ? 'nav-link-active' : 'border-transparent text-gray-400 hover:border-gray-600 hover:text-gray-300' }}">Delivery Address</a>
          </li>
          <li>
            <a href="/account?tab=deliveries" class="pb-2 border-b-2 {{ $activeTab === 'deliveries' ? 'nav-link-active' : 'border-transparent text-gray-400 hover:border-gray-600 hover:text-gray-300' }}">My Deliveries</a>
          </li>
          <li>
            <a href="/account?tab=reset" class="pb-2 border-b-2 {{ $activeTab === 'reset' ? 'nav-link-active' : 'border-transparent text-gray-400 hover:border-gray-600 hover:text-gray-300' }}">Reset Password</a>
          </li>
        </ul>
      </nav>

  <!-- Payment Section (existing content preserved) -->
  @if($activeTab === 'payments')
  <section id="payments" class="space-y-6">
        <h2 class="text-lg font-semibold text-gray-100">Payments</h2>
        <p class="text-sm text-gray-400">View recent payments, cashback and pay outstanding orders from here. Saved payment methods are listed below.</p>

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

        <div class="bg-neutral-900 rounded-lg border border-neutral-800 p-6">
          <h3 class="font-semibold mb-3 text-gray-100">Recent payments</h3>
          @if($recentPayments->isEmpty())
            <div class="text-sm text-gray-400">No recent payments or paid orders found.</div>
          @else
            <ul class="divide-y divide-neutral-800">
              @foreach($recentPayments as $rp)
                <li class="py-3 flex items-center justify-between">
                  <div>
                    <div class="font-medium text-gray-100">Order #{{ $rp->id }} • {{ $rp->status ?? '—' }}</div>
                    <div class="text-xs text-gray-500">{{ $rp->created_at?->format('M d, Y H:i') }} • {{ number_format($rp->total_amount ?? ($rp->amount ?? 0)) }} RWF</div>
                  </div>
                  <div class="flex items-center gap-2">
                    <a href="/orders/{{ $rp->id }}" class="text-sm text-amber-400 hover:text-amber-300">View</a>
                    @if(empty($rp->is_paid) && empty($rp->payment_status))
                      <a href="/checkout?order={{ $rp->id }}" class="text-sm px-3 py-1 bg-amber-400 text-black rounded hover:bg-amber-300">Pay</a>
                    @endif
                  </div>
                </li>
              @endforeach
            </ul>
          @endif
        </div>

        <!-- (moved) dashboard overview cards are shown above the tabs -->

        @if ($errors->any())
          <div class="p-3 rounded-lg bg-red-900/20 text-red-400 border border-red-800/50">
            <div class="font-semibold mb-1 text-sm">Please fix the following:</div>
            <ul class="list-disc pl-5 text-sm">@foreach ($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
          </div>
        @endif

        @if (session('success'))
          <div class="p-3 rounded-lg bg-emerald-900/20 text-emerald-400 border border-emerald-800/50">{{ session('success') }}</div>
        @endif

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
          <div class="bg-neutral-900 rounded-lg border border-neutral-800 p-6">
            <h3 class="font-semibold mb-4 text-gray-100">Saved Payment Methods</h3>
            <ul class="space-y-3">
              @foreach ($methods as $m)
                <li class="flex items-center justify-between gap-4">
                  <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-neutral-800 border border-neutral-700 flex items-center justify-center text-sm font-medium text-amber-400">
                      @if($m->type === 'card')
                        {{ strtoupper($m->brand ?? 'CC') }}
                      @else
                        MM
                      @endif
                    </div>
                    <div class="text-sm">
                      <div class="font-medium text-gray-100">{{ $m->account_name ?? ($m->name ?? ($m->masked ?? ($m->provider ?? 'Payment method'))) }}</div>
                      <div class="text-xs text-gray-500">
                        @if($m->type === 'card')
                          **** **** **** {{ $m->last4 ?? '----' }}
                        @else
                          {{ $m->provider ?? 'Mobile Money' }} ••••{{ $m->last4 ?? '----' }}
                        @endif
                      </div>
                    </div>
                    @if($m->is_default)
                      <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-emerald-900/20 text-emerald-400 border border-emerald-800/50">Default</span>
                    @endif
                  </div>

                  <div class="flex items-center gap-2">
                    @unless($m->is_default)
                      <form method="POST" action="{{ route('account.payment.default', ['id' => $m->id]) }}">
                        @csrf
                        <button type="submit" class="text-sm px-3 py-1 bg-neutral-800 border border-neutral-700 text-gray-300 rounded hover:bg-neutral-700">Set default</button>
                      </form>
                    @endunless

                    <form method="POST" action="{{ route('account.payment.delete', ['id' => $m->id]) }}" onsubmit="return confirm('Remove this payment method?');">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="text-sm px-3 py-1 bg-neutral-800 border border-red-800/50 text-red-400 rounded hover:bg-red-900/20">Remove</button>
                    </form>
                  </div>
                </li>
              @endforeach
            </ul>
          </div>
        @endif

        <!-- Add Mobile Money -->
        <div class="bg-neutral-900 rounded-lg border border-neutral-800 p-6">
          <h3 class="font-semibold mb-4 text-gray-100">Add Mobile Money</h3>
          <form method="POST" action="{{ route('account.payment.save') }}" class="space-y-4">
            @csrf
            <input type="hidden" name="type" value="mobile_money">
            <div>
              <label class="block text-sm font-medium text-gray-300">Account Name</label>
              <input name="account_name" value="{{ old('account_name') }}" class="w-full border border-neutral-700 bg-neutral-800 text-gray-100 rounded px-3 py-2 focus:outline-none focus:ring-amber-400 focus:border-amber-400" placeholder="e.g. My MTN Account">
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
              <div>
                <label class="block text-sm font-medium text-gray-300">Provider</label>
                <select name="provider" class="w-full border border-neutral-700 bg-neutral-800 text-gray-100 rounded px-3 py-2 focus:outline-none focus:ring-amber-400 focus:border-amber-400">
                  <option value="">Select provider</option>
                  <option value="mtn">MTN MoMo</option>
                  <option value="airtel">Airtel Money</option>
                </select>
              </div>
              <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-300">Mobile Money Number</label>
                <input name="account_number" placeholder="07XXXXXXXX" class="w-full border border-neutral-700 bg-neutral-800 text-gray-100 rounded px-3 py-2 focus:outline-none focus:ring-amber-400 focus:border-amber-400">
              </div>
            </div>
            <div class="flex items-center gap-3">
              <input type="checkbox" name="is_default" value="1" id="momo_default" class="h-4 w-4 text-amber-400 bg-neutral-800 border-neutral-700 rounded focus:ring-amber-400">
              <label for="momo_default" class="text-sm text-gray-300">Set as default</label>
            </div>
            <div><button type="submit" class="px-4 py-2 bg-amber-400 text-black rounded hover:bg-amber-300 font-medium">Add Mobile Money</button></div>
          </form>
        </div>

        <!-- Add Card -->
        <div class="bg-neutral-900 rounded-lg border border-neutral-800 p-6 mt-6">
          <h3 class="font-semibold mb-4 text-gray-100">Add Card</h3>
          <form method="POST" action="{{ route('account.payment.save') }}" class="space-y-4">
            @csrf
            <input type="hidden" name="type" value="card">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
              <div>
                <label class="block text-sm font-medium text-gray-300">Card Brand</label>
                <select name="provider" class="w-full border border-neutral-700 bg-neutral-800 text-gray-100 rounded px-3 py-2 focus:outline-none focus:ring-amber-400 focus:border-amber-400">
                  <option value="">Select brand</option>
                  <option value="visa">Visa</option>
                  <option value="mastercard">Mastercard</option>
                </select>
              </div>
              <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-300">Last 4 Digits or token</label>
                <input name="account_number" placeholder="1234" class="w-full border border-neutral-700 bg-neutral-800 text-gray-100 rounded px-3 py-2 focus:outline-none focus:ring-amber-400 focus:border-amber-400">
              </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
              <input name="expiry_month" placeholder="MM" class="w-full border border-neutral-700 bg-neutral-800 text-gray-100 rounded px-3 py-2 focus:outline-none focus:ring-amber-400 focus:border-amber-400">
              <input name="expiry_year" placeholder="YYYY" class="w-full border border-neutral-700 bg-neutral-800 text-gray-100 rounded px-3 py-2 focus:outline-none focus:ring-amber-400 focus:border-amber-400">
            </div>
            <div class="flex items-center gap-3">
              <input type="checkbox" name="is_default" value="1" id="card_default" class="h-4 w-4 text-amber-400 bg-neutral-800 border-neutral-700 rounded focus:ring-amber-400">
              <label for="card_default" class="text-sm text-gray-300">Set as default</label>
            </div>
            <div><button type="submit" class="px-4 py-2 bg-amber-400 text-black rounded hover:bg-amber-300 font-medium">Add Card</button></div>
          </form>
        </div>
      </section>
      @endif

      @if($activeTab === 'orders')
      <section id="orders" class="space-y-6">
        <h2 class="text-lg font-semibold text-gray-100">Order History</h2>
        <div class="bg-neutral-900 rounded-lg border border-neutral-800 p-6">
          @if(empty($orders) || $orders->isEmpty())
            <div class="text-center py-12 text-gray-400">You have no orders yet.</div>
          @else
            @include('user.orders._table')
          @endif
        </div>
      </section>
      @endif

      @if($activeTab === 'miles')
      <section id="miles" class="space-y-6">
        <h2 class="text-lg font-semibold text-gray-100">Miles</h2>
        <div class="bg-neutral-900 rounded-lg border border-neutral-800 p-6">
          @include('user.miles._table')
        </div>
      </section>
      @endif

      @if($activeTab === 'saved-reels')
      <section id="saved-reels" class="space-y-6">
        <h2 class="text-lg font-semibold text-gray-100">Saved Reels</h2>
        <div class="bg-neutral-900 rounded-lg border border-neutral-800 p-6">
          @include('user.saved_reels._grid')
        </div>
      </section>
      @endif

      @if($activeTab === 'deliveries')
      <section id="deliveries" class="space-y-6">
        <h2 class="text-lg font-semibold text-gray-100">My Deliveries</h2>
        <div class="bg-neutral-900 rounded-lg border border-neutral-800 p-6">
          @include('user.deliveries._list')
        </div>
      </section>
      @endif

      @if($activeTab === 'address')
      <section id="address" class="space-y-6">
        <h2 class="text-lg font-semibold text-gray-100">Delivery Address</h2>
        <div class="bg-neutral-900 rounded-lg border border-neutral-800 p-6">
          @include('user.address._panel')
        </div>
      </section>
      @endif

      @if($activeTab === 'reset')
      <section id="reset" class="space-y-6">
        <h2 class="text-lg font-semibold text-gray-100">Reset Password</h2>
        <div class="bg-neutral-900 rounded-lg border border-neutral-800 p-6">
          @include('user.password._panel')
        </div>
      </section>
      @endif
    </main>
  </div>

  <script>
    function toggleDropdown(id) {
      const content = document.getElementById(id + '-content');
      const arrow = document.getElementById(id + '-arrow');
      
      content.classList.toggle('active');
      arrow.classList.toggle('active');
    }

    // Header scroll effect
    (function() {
      const SCROLL_THRESHOLD = 10;
      const elHeader = document.getElementById('site-header');
      let scrolled = false;

      function onScroll() {
        const next = window.scrollY > SCROLL_THRESHOLD;
        if (next !== scrolled) {
          scrolled = next;
          elHeader.classList.toggle('scrolled', scrolled);
        }
      }
      
      window.addEventListener('scroll', onScroll, { passive: true });
      onScroll();
    })();
  </script>
</body>
</html>
