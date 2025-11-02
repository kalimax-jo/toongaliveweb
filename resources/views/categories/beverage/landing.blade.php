<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Toonga — Marketplace (Single Page)</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">`n<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');

    :root{
      /* base */
      --bg: #000000;
      --bg-deep: #030305;
      --card-bg: rgba(255,255,255,0.02);
      --glass: rgba(255,255,255,0.03);

      /* accents */
      --accent: #f3b93a;
      --accent-strong: #fbbf24;
      --muted: #8b93a0;
      --muted-2: #aeb6bd;
      --focus-color: rgba(243,185,58,0.14);

      /* shadows */
      --shadow-soft: 0 8px 26px rgba(0,0,0,0.6);
      --shadow-strong: 0 18px 50px rgba(0,0,0,0.7);

      --header-h: 44px;        /* reduced header height */
      --header-h-lg: 52px;
      --radius: 10px;
      --ease: cubic-bezier(.2,.9,.25,1);
      --container-w: 1100px;
      --trans: 160ms var(--ease);
    }

    *{box-sizing:border-box;font-family:Inter, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;}
    html,body{height:100%;margin:0;background:
      radial-gradient(1200px 600px at 10% 10%, rgba(255,255,255,0.01), transparent 6%),
      radial-gradient(1000px 500px at 90% 80%, rgba(255,255,255,0.01), transparent 6%),
      linear-gradient(180deg,var(--bg), var(--bg-deep) 40%, #020204 100%);
      color:#e8eef1;-webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale;
      -webkit-text-size-adjust:100%;}
    body{padding-top:var(--header-h);transition:background .2s var(--ease);-webkit-font-smoothing:antialiased}

    a{color:inherit;text-decoration:none}
    a:hover{text-decoration:none}
    .container{max-width:var(--container-w);margin:0 auto;padding:0 12px} /* tighter container padding */

    /* breakpoints */
    .md-hidden{display:block}
    .md-flex{display:none}
    @media(min-width:768px){ .md-hidden{display:none} .md-flex{display:flex} }
    .lg-flex{display:none}
    @media(min-width:1024px){ .lg-flex{display:flex} }
    @media(min-width:640px){ :root{ --header-h:var(--header-h-lg) } }

    /* Header - compact */
    .site-header{
      position:fixed;top:0;left:0;right:0;z-index:60;width:100%;
      transition:background .25s var(--ease), box-shadow .25s var(--ease), border-color .25s var(--ease), transform .15s var(--ease);
      background: linear-gradient(180deg, rgba(6,6,6,0.6), rgba(6,6,6,0.45));
      border-bottom:1px solid rgba(255,255,255,0.02);
      backdrop-filter: blur(8px) saturate(110%);
    }
    .site-header.scrolled{
      background: linear-gradient(180deg, rgba(6,6,6,0.85), rgba(3,3,3,0.88));
      box-shadow: var(--shadow-strong);
    }
    .header-inner{display:flex;align-items:center;justify-content:space-between;gap:8px;padding:6px 0}
    .header-inner{height:var(--header-h)}
    @media(min-width:640px){ .header-inner{height:var(--header-h-lg)} }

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

    /* uniform header buttons - compact */
    .hbtn{
      display:inline-flex;align-items:center;justify-content:center;gap:6px;
      min-height:32px;height:32px;padding:0 10px;border-radius:10px;
      border:1px solid rgba(255,255,255,0.04);
      background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));
      color:#e6eef0;cursor:pointer;font-size:13px;
      transition:transform .14s var(--ease), box-shadow .14s var(--ease), background .14s var(--ease);
      box-shadow: 0 6px 14px rgba(0,0,0,0.45);
    }
    .hbtn:hover{ transform: translateY(-2px); box-shadow: 0 10px 28px rgba(0,0,0,0.45); background: rgba(255,255,255,0.04); }
    .hbtn:active{ transform: translateY(0); }
    .hbtn-icon{width:14px;height:14px;display:inline-block;flex:0 0 auto;opacity:.95}
    .divider{width:1px;height:12px;background:rgba(255,255,255,0.06);margin:0 6px}

    /* dropdown - slightly narrower on small screens */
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
    }
    .dropdown.open .dropdown-panel{ display:block; opacity:1; transform: translateY(0) scale(1); }
    .dropdown-item{width:100%;display:block;text-align:left;padding:10px 12px;color:#e9eef0;background:transparent;border:none;cursor:pointer;font-size:13px}
    .dropdown-item:hover{ background: rgba(255,255,255,0.02); transform: translateX(4px); }
    .dropdown-head{padding:10px 12px;border-bottom:1px solid rgba(255,255,255,0.03); color:#eef4f6}
    .dropdown-muted{color:var(--muted);font-size:12px;margin-top:4px}

    /* Hero - compact */
    .hero{position:relative;min-height:calc(100vh - var(--header-h));overflow:hidden;padding:28px 0 36px}
    .hero::before{
      content:"";position:absolute;inset:0;
      background:
        radial-gradient(800px 360px at 10% 10%, rgba(255,255,255,0.01), transparent 8%),
        linear-gradient(180deg, rgba(0,0,0,0.0), rgba(2,4,6,0.55) 45%, rgba(0,0,0,0.9));
      pointer-events:none;
      mix-blend-mode: normal;
    }
    .hero-inner{position:relative;z-index:2;padding:6px 0}
    .eyebrow{letter-spacing:0.18em;color:var(--muted);font-weight:500;font-size:10px;margin-bottom:6px;text-transform:uppercase}
    h1{font-weight:300;margin:4px 0 10px;font-size:clamp(22px,5.4vw,44px);letter-spacing:0.02em;color:#f7fafb;text-shadow: 0 2px 12px rgba(0,0,0,0.55)}
    h1 .accent{color:var(--accent);font-weight:600;text-shadow:none}
    p.lead{color:var(--muted-2);max-width:720px;margin:0 auto 14px;font-size:14px;line-height:1.5}
    .cta{display:inline-block;margin-top:10px;padding:10px 16px;border-radius:10px;border:1px solid rgba(243,185,58,0.12);color:var(--accent);background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));font-weight:600;letter-spacing:.04em;box-shadow:0 6px 18px rgba(0,0,0,0.45)}
    .cta:hover{ transform: translateY(-2px); }

    /* bottle decorative row */
    .bottles{display:flex;justify-content:center;align-items:flex-end;gap:12px;margin:18px 0 22px}
    .bottle-hero{display:block;width:auto;height:120px;object-fit:contain;filter:drop-shadow(0 14px 22px rgba(0,0,0,0.7))}
    @media(min-width:640px){ .bottle-hero{height:140px} }
    @media(min-width:768px){ .bottle-hero{height:180px} }
    @media(min-width:1024px){ .bottle-hero{height:240px} }

    /* products - compact paddings/gaps */
    .products{background: linear-gradient(180deg, transparent, rgba(6,6,6,0.45) 30%, rgba(3,3,3,0.85)); padding:28px 0 56px; position:relative; z-index:2}
    .products-grid{display:grid;grid-template-columns:1fr;gap:14px;align-items:center}
    @media(min-width:1024px){ .products-grid{grid-template-columns:1fr 1fr;gap:20px} }

    .card{
      background: linear-gradient(180deg, rgba(255,255,255,0.014), rgba(255,255,255,0.008));
      border: 1px solid rgba(255,255,255,0.03);
      backdrop-filter: blur(6px) saturate(110%);
      border-radius:calc(var(--radius) - 2px);
      padding:14px;
      box-shadow: 0 8px 26px rgba(0,0,0,0.6);
      transition: transform .18s var(--ease), box-shadow .18s var(--ease), border-color .18s var(--ease);
    }
    .card:hover{ transform: translateY(-4px); box-shadow: 0 18px 46px rgba(0,0,0,0.68); border-color: rgba(255,255,255,0.04); }
    .type{color:var(--accent);font-size:11px;letter-spacing:0.08em;text-transform:uppercase;margin-bottom:6px;font-weight:700}
    .title{font-size:18px;margin:0 0 6px;color:#f6fbfd;font-weight:700}
    .desc{color:var(--muted-2);font-size:13px;margin:0 0 10px}

    .actions{display:flex;gap:8px;flex-wrap:wrap}
    .btn-primary{background: linear-gradient(180deg, var(--accent), var(--accent-strong));color:#050505;padding:8px 12px;border-radius:8px;border:none;cursor:pointer;font-weight:700;box-shadow: 0 8px 22px rgba(243,185,58,0.12);font-size:13px}
    .btn-primary:hover{ transform: translateY(-2px); box-shadow: 0 14px 34px rgba(243,185,58,0.14); }
    .btn-ghost{background:transparent;border:1px solid rgba(255,255,255,0.04);color:var(--muted-2);padding:8px 12px;border-radius:8px;cursor:pointer;font-size:13px}
    .btn-ghost:hover{ transform: translateY(-2px); background: rgba(255,255,255,0.02); color:#eef4f6; }

    /* carousel - smaller ring */
    .carousel{position:relative;display:flex;align-items:center;justify-content:center;gap:10px}
    .nav-btn{width:40px;height:40px;border-radius:999px;background:linear-gradient(180deg,var(--accent),#e7a83a);display:flex;align-items:center;justify-content:center;cursor:pointer;box-shadow: 0 10px 28px rgba(0,0,0,0.6);transition:transform .14s var(--ease)}
    .nav-btn:hover{ transform: translateY(-3px) scale(1.02) }

    .gold-ring{
      width:260px;height:260px;border-radius:50%;
      background: radial-gradient(circle at 35% 35%, rgba(255,255,255,0.08), transparent 12%),
                  linear-gradient(135deg, rgba(243,185,58,0.95), rgba(191,127,22,0.9));
      display:flex;align-items:center;justify-content:center;box-shadow: inset 0 -6px 22px rgba(0,0,0,0.25), 0 20px 44px rgba(0,0,0,0.6);
      transition: transform .18s var(--ease);
    }
    .gold-inner{width:220px;height:220px;border-radius:50%;background: linear-gradient(180deg, rgba(255,255,255,0.04), rgba(255,255,255,0.02));display:flex;align-items:center;justify-content:center}
    @media(min-width:1024px){ .gold-ring{width:300px;height:300px} .gold-inner{width:260px;height:260px} }

    .product-visual img, .product-visual svg{max-width:100%;height:auto;width:auto;filter: drop-shadow(0 16px 30px rgba(0,0,0,0.6)); border-radius:6px}
    .product-visual img{height:140px}
    @media(min-width:640px){ .product-visual img{height:160px} }
    @media(min-width:1024px){ .product-visual img{height:230px} }

    .detail-bubble{position:absolute;top:-10px;left:-44px;text-align:center;transform:translateY(-2px);background:rgba(255,255,255,0.02);padding:6px;border-radius:8px;border:1px solid rgba(255,255,255,0.02);box-shadow:0 6px 14px rgba(0,0,0,0.55);font-size:12px}
    .detail-bubble.right{left:auto;right:-44px}

    .dots{position:absolute;bottom:-22px;left:50%;transform:translateX(-50%);display:flex;gap:6px}
    .dot{width:9px;height:9px;border-radius:50%;background:#394152;cursor:pointer;border:none;transition: transform .14s var(--ease), box-shadow .14s}
    .dot.active{width:11px;height:11px;background:var(--accent);box-shadow: 0 6px 18px rgba(243,185,58,0.12)}

    /* autoplay toggle small */
    .autoplay-toggle{display:inline-flex;align-items:center;gap:6px;padding:6px 8px;border-radius:8px;background:rgba(255,255,255,0.01);border:1px solid rgba(255,255,255,0.03);cursor:pointer;font-size:13px}
    .autoplay-toggle:hover{ transform: translateY(-2px) }
    .muted{color:var(--muted)}
    .muted-2{color:var(--muted-2)}

    /* focus */
    .focus-ring:focus{outline:none;box-shadow:0 0 0 4px var(--focus-color);border-radius:8px}

    /* misc */
    .sr-only{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0}

    /* reduced motion */
    @media (prefers-reduced-motion: reduce){
      *{transition:none!important;animation:none!important}
    }

    /* Responsive compressions */
    @media(max-width:768px){
      :root{--header-h:44px}
      .container{padding:0 10px}
      .logo-badge{width:30px;height:30px}
      .logo-badge img{width:18px;height:18px}
      .hbtn{min-height:30px;height:30px;padding:0 8px;font-size:12px}
      .hero{padding:20px 0 26px}
      .hero::before{background: linear-gradient(180deg, rgba(0,0,0,0.0), rgba(2,4,6,0.6) 35%, rgba(0,0,0,0.9));}
      h1{font-size:clamp(20px,6.5vw,36px)}
      p.lead{font-size:13px}
      .products{padding:18px 0 40px}
      .card{padding:12px}
      .title{font-size:16px}
      .product-visual img{height:120px}
      .gold-ring{width:220px;height:220px}
      .gold-inner{width:184px;height:184px}
      .bottles{margin:14px 0 18px;gap:10px}
    }

    @media(max-width:480px){
      .header-inner{padding:4px 6px}
      .logo-text{display:none}
      .hbtn span:not(.badge){display:none}
      .products-grid{gap:10px}
      .avatar-item{width:84px}
      .ring{width:84px;height:84px}
      .inner{width:68px;height:68px}
      .dots{bottom:-18px}
    }
  </style>
  @vite(['resources/js/public/category-featured.js'])
</head>
<body>
  @include('partials.site-header')<!-- class="site-header" style="background:rgba(6,6,6,0.6)">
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

      <!-- Right actions -->
      <div class="md-flex" style="align-items:center;gap:8px">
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

        <!-- Offers bell -->
        <div id="rewards-dropdown" class="dropdown" data-dropdown>
          <button id="rewards-toggle" class="hbtn" aria-haspopup="menu" aria-expanded="false" title="Special offers">
            <div style="position:relative">
              <svg class="hbtn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
              <span id="rewards-badge" style="position:absolute;top:-6px;right:-6px;width:14px;height:14px;border-radius:50%;background:#10b981;color:#0b0b0b;font-size:9px;display:none;align-items:center;justify-content:center;font-weight:700">0</span>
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

        <!-- Cart placeholder -->
        <button class="hbtn" title="Cart" aria-label="Cart">
          <svg class="hbtn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 12.39a2 2 0 002 1.61h7.72a2 2 0 002-1.61L21 6H6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </button>

        <!-- Sign in -->
        <a href="/login" class="hbtn" title="Sign In"><svg class="hbtn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2" stroke-width="2" stroke-linecap="round"/><circle cx="12" cy="7" r="4" stroke-width="2"/></svg><span style="font-size:12px">Sign In</span></a>

        <span class="divider lg-flex"></span>
        <!-- App store + phone (large only) -->
        <div class="lg-flex" style="align-items:center;gap:6px;padding:6px 8px;border-radius:10px;border:1px solid rgba(255,255,255,0.06);background:rgba(255,255,255,0.02)">
          <a href="https://apps.apple.com/" target="_blank" class="hbtn" style="padding:6px"><svg class="hbtn-icon" viewBox="0 0 24 24" fill="currentColor" width="16" height="16"><path d="M16.365 1.43c0 1.14-.42 2.14-1.26 2.99-.96.98-2.08 1.52-3.33 1.43-.1-1.11.36-2.27 1.24-3.17.9-.93 2.24-1.58 3.35-1.62.02.12.03.24.03.37zM20.9 17.5c-.6 1.37-1.3 2.73-2.2 3.95-1.05 1.46-2.2 2.96-3.92 3.01-1.68.03-2.22-.98-4.14-.98-1.93 0-2.5.95-4.16 1-1.77.04-3.11-1.59-4.17-3.03C.6 19.6-.4 16.34.8 13.78c.88-1.86 2.47-3.03 4.36-3.06 1.71-.03 3.33 1.12 4.14 1.12.79 0 2.39-1.39 4.03-1.19.68.03 2.6.27 3.83 2.05-.1.06-2.29 1.34-2.26 3.99.04 3.19 2.76 4.25 2.8 4.27z"/></svg></a>
          <a href="https://play.google.com/store" target="_blank" class="hbtn" style="padding:6px"><svg class="hbtn-icon" viewBox="0 0 512 512" fill="currentColor" width="16" height="16"><path d="M325.3 234.3L84.7 10.9C77.6 4.6 68.7 1 59.4 1 42.8 1 29 14.8 29 31.4v448.9c0 16.6 13.8 30.4 30.4 30.4 9.3 0 18.2-3.6 25.3-9.9l240.6-223.4c12.6-11.7 12.6-31.1 0-42.8z"/><path d="M353.7 205.2l-47.6 44.2 47.6 44.2 108.5 100.7c13.5 12.6 35.8 2.8 35.8-15.3V119.8c0-18.1-22.3-27.8-35.8-15.3L353.7 205.2z"/></svg></a>
          <span class="divider"></span>
          <div style="display:flex;align-items:center;gap:6px;font-size:12px">
            <svg class="hbtn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" width="14" height="14"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6A19.79 19.79 0 012.09 4.18 2 2 0 014.11 2h3a2 2 0 012 1.72c.12.9.33 1.78.62 2.63a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.45-1.19a2 2 0 012.11-.45c.85.29 1.73.5 2.63.62A2 2 0 0122 16.92z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            <a href="tel:1111" style="color:#e6eef0;font-weight:500">1111</a>
          </div>
        </div>
      </div>
    </div>
  -->

  <main class="hero">
    <div class="hero-inner container">
      <div style="text-align:center;max-width:820px;margin:0 auto">
        <div class="eyebrow">THE EXPERIENCE OF GENERATION</div>
        <h1><span>IN EACH </span><span class="accent">BOTTLE</span></h1>
        <!-- Removed descriptive paragraph and CTA per your request -->
      </div>

      <!-- products -->
      <section id="products" class="products" aria-labelledby="products-heading" style="margin-top:18px">
        <div class="container" style="padding:0">
          <div style="text-align:center;margin-bottom:8px">
            <h2 id="products-heading" style="margin:0;font-weight:300;font-size:22px"><span style="color:var(--accent);font-weight:700">PREMIUM </span><span style="color:#eef4f6">Products</span></h2>
          </div>

          <div class="products-grid" style="margin-top:12px">
            <!-- left: product info -->
            <div>
              <div class="card">
                <div id="product-info" role="status" aria-live="polite">
                  <div id="bev-type" class="type sr-only">Type</div>
                  <h3 id="bev-name" class="title">&nbsp;</h3>
                  <p id="bev-desc" class="desc">&nbsp;</p>
                </div>

                <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;margin-top:8px;flex-wrap:wrap">
                  <div style="flex:1;min-width:160px">
                    <div class="actions">
                      <button id="Explore-product" class="btn-primary focus-ring">Buy</button>
                      <button id="explore-products" class="btn-primary focus-ring">Explore More products</button>
                    </div>
                  </div>

                  <div style="margin-left:8px;display:flex;align-items:center;gap:6px">
                    <button id="autoplay-toggle" class="autoplay-toggle focus-ring" aria-pressed="true" title="Toggle autoplay">
                      <svg id="autoplay-icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M5 3v18l15-9L5 3z" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                      <span class="muted-2" style="font-size:12px">Autoplay</span>
                    </button>
                  </div>
                </div>
              </div>
            </div>

            <!-- right: carousel -->
            <div>
              <div class="carousel" id="carousel" tabindex="0" aria-roledescription="carousel" aria-label="Product carousel">
                <button id="bev-prev" class="nav-btn focus-ring" aria-label="Previous product" title="Previous product">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </button>

                <div style="position:relative;display:flex;align-items:center;justify-content:center;margin:0 10px;flex-direction:column">
                  <div class="gold-ring" aria-hidden="true">
                    <div class="gold-inner">
                      <div id="product-visual-container" class="product-visual" role="img" aria-label="Product image">
                        <!-- injected SVG/product visual -->
                      </div>
                    </div>
                  </div>

                  <!-- Price under circle -->
                  <div id="bev-price" class="bev-price" aria-live="polite" style="margin-top:10px;color:var(--accent);font-weight:700;text-align:center;min-height:20px"></div>
                  <!-- Vendor info under price -->
                  <div id="bev-vendor" class="bev-vendor" style="margin-top:6px;display:flex;align-items:center;justify-content:center;gap:8px;min-height:24px"></div>


                </div>

                <button id="bev-next" class="nav-btn focus-ring" aria-label="Next product" title="Next product">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </button>

                <div class="dots" id="bev-dots" role="tablist" aria-label="Products"></div>
              </div>
            </div>
          </div>
        </div>
  </section>
    </div>
  </main>

  <!-- templates for product visuals (SVGS) - unchanged -->
  <template id="t-product-1">
    <svg viewBox="0 0 200 450" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Hatteras Red bottle image" width="160" height="240">
      <rect x="0" y="0" width="100%" height="100%" fill="transparent"/>
      <g transform="translate(40,10)">
        <rect x="36" y="0" width="28" height="30" rx="5" fill="#FCA5A5"/>
        <rect x="20" y="30" width="80" height="320" rx="20" fill="#991B1B"/>
        <ellipse cx="60" cy="356" rx="40" ry="10" fill="#7F1D1D" opacity="0.6"/>
      </g>
    </svg>
  </template>

  <template id="t-product-2">
    <svg viewBox="0 0 200 450" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Christmas bottle image" width="160" height="240">
      <rect width="100%" height="100%" fill="transparent"/>
      <g transform="translate(40,10)">
        <rect x="36" y="0" width="28" height="30" rx="5" fill="#D1FAE5"/>
        <rect x="20" y="30" width="80" height="320" rx="20" fill="#065F46"/>
        <ellipse cx="60" cy="356" rx="40" ry="10" fill="#064E3B" opacity="0.6"/>
      </g>
    </svg>
  </template>

  <template id="t-product-3">
    <svg viewBox="0 0 200 450" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Lanson bottle image" width="160" height="240">
      <rect width="100%" height="100%" fill="transparent"/>
      <g transform="translate(40,10)">
        <rect x="36" y="0" width="28" height="30" rx="5" fill="#FDE68A"/>
        <rect x="20" y="30" width="80" height="320" rx="20" fill="#B45309"/>
        <ellipse cx="60" cy="356" rx="40" ry="10" fill="#92400E" opacity="0.6"/>
      </g>
    </svg>
  </template>

  <template id="t-product-4">
    <svg viewBox="0 0 200 450" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Absolute vodka bottle image" width="160" height="240">
      <rect width="100%" height="100%" fill="transparent"/>
      <g transform="translate(40,10)">
        <rect x="36" y="0" width="28" height="30" rx="5" fill="#BFDBFE"/>
        <rect x="20" y="30" width="80" height="320" rx="20" fill="#1E3A8A"/>
        <ellipse cx="60" cy="356" rx="40" ry="10" fill="#1E40AF" opacity="0.6"/>
      </g>
    </svg>
  </template>

  <template id="t-product-5">
    <svg viewBox="0 0 200 450" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Belvedere bottle image" width="160" height="240">
      <rect width="100%" height="100%" fill="transparent"/>
      <g transform="translate(40,10)">
        <rect x="36" y="0" width="28" height="30" rx="5" fill="#E9D5FF"/>
        <rect x="20" y="30" width="80" height="320" rx="20" fill="#6D28D9"/>
        <ellipse cx="60" cy="356" rx="40" ry="10" fill="#5B21B6" opacity="0.6"/>
      </g>
    </svg>
  </template>

  <template id="t-product-6">
    <svg viewBox="0 0 200 450" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Vikingfjord bottle image" width="160" height="240">
      <rect width="100%" height="100%" fill="transparent"/>
      <g transform="translate(40,10)">
        <rect x="36" y="0" width="28" height="30" rx="5" fill="#CFFAFE"/>
        <rect x="20" y="30" width="80" height="320" rx="20" fill="#0891B2"/>
        <ellipse cx="60" cy="356" rx="40" ry="10" fill="#0369A1" opacity="0.6"/>
      </g>
    </svg>
  </template>

  <script>
    (function(){
      // Header state and behavior (kept unchanged, only visuals updated)
      const PHONE_NUMBER = '1111';
      const SCROLL_THRESHOLD = 10;
      let showCategoryDropdown = false;
      let showRewards = false;
      let scrolled = false;
      let selectedCategory = 'beverage';

      const elHeader = document.getElementById('site-header');
      const elCatDropdown = document.getElementById('cat-dropdown');
      const elCatToggle = document.getElementById('cat-toggle');
      const elCatLabel = document.getElementById('cat-label');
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
        elHeader.style.background = bg;
        elHeader.classList.toggle('scrolled', scrolled && !isNight(selectedCategory));
      }

      function toggleDropdown(dropEl, state){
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
          showCategoryDropdown = false;
          showRewards = false;
        }
      });

      elCatToggle?.addEventListener('click', (e)=>{
        e.stopPropagation();
        showCategoryDropdown = !showCategoryDropdown;
        toggleDropdown(elCatDropdown, showCategoryDropdown);
      });
      elRewardsToggle?.addEventListener('click', (e)=>{
        e.stopPropagation();
        showRewards = !showRewards;
        toggleDropdown(elRewardsDropdown, showRewards);
      });
      elRewardsClose?.addEventListener('click', ()=>{
        showRewards = false; toggleDropdown(elRewardsDropdown, false);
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
          // default selection logic similar to before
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

      // scroll handling
      let scrollTimer;
      function onScroll(){
        clearTimeout(scrollTimer);
        scrollTimer = setTimeout(()=>{
          const next = window.scrollY > SCROLL_THRESHOLD;
          if(next !== scrolled){ scrolled = next; setHeaderBackground(); }
        }, 10);
      }
      window.addEventListener('scroll', onScroll, { passive:true });

      // rewards badge demo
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

      // product data (prefer DB-configured featured items; fallback to defaults)
      @php
        $mapped = collect($featured ?? [])->values()->map(function($item, $i) use ($category) {
            $p = $item->product ?? null;
            // Resolve image: featured item image -> product featured image -> first gallery image
            $image = $item->image_url ?? ($p->featured_image_url ?? ($p->featured_image ?? (optional(optional($p)->images)->first()->path ?? null)));
            if ($image && !preg_match('/^https?:\/\//i', $image)) {
                $path = ltrim($image, '/');
                if (\Illuminate\Support\Str::startsWith($path, 'public/')) {
                    $path = \Illuminate\Support\Str::after($path, 'public/');
                }
                if (\Illuminate\Support\Str::startsWith($path, 'storage/')) {
                    $image = '/' . $path;
                } elseif (\Illuminate\Support\Facades\Storage::disk('public')->exists($path)) {
                    $image = \Illuminate\Support\Facades\Storage::url($path);
                } else {
                    $image = '/' . $path;
                }
            }
            return [
                'id' => $item->product_id ?? ($p->id ?? ($i+1)),
                'type' => optional($p?->vendor)->business_name ?? ($category->name ?? 'Featured'),
                'name' => $p->name ?? 'Product',
                'description' => $item->description ?? ($p->short_description ?? ($p->description ?? '')),
                'image' => $image,
                'price' => $p ? (float) ($p->price ?? 0) : null,
                'price_text' => $p ? ($p->formatted_price ?? null) : null,
                'vendor_name' => optional($p?->vendor)->business_name,
                'vendor_logo' => optional($p?->vendor)->logo_url ?? optional($p?->vendor)->logo,
                'templateId' => 't-product-' . (($i % 6) + 1),
            ];
        });
      @endphp
      const products = @if(isset($mapped) && $mapped->count() > 0){!! json_encode($mapped, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) !!}@else[
        { id:1, type:'Wine', name:'Hatteras Red', description:'A rich, full-bodied red wine with deep cherry flavors and smooth tannins. Perfect for special occasions and intimate dinners.', image:'/image/product1.png', templateId:'t-product-1' },
        { id:2, type:'Wine', name:'Christmas', description:'A festive seasonal wine with warm spices and berry notes. Crafted specially for holiday celebrations and winter evenings.', image:'/image/product2.png', templateId:'t-product-2' },
        { id:3, type:'Wine', name:'hhs', description:'An elegant champagne with delicate bubbles and crisp citrus notes. The perfect choice for celebrations and toasts.', image:'/image/product3.png', templateId:'t-product-3' },
        { id:4, type:'Vodka', name:'Absolute', description:'Premium Swedish vodka with a clean, smooth taste. Distilled from winter wheat for exceptional purity and character.', image:'/image/product4.png', templateId:'t-product-4' },
        { id:5, type:'Vodka', name:'Belvedere', description:'Polish luxury vodka made from Dankowskie Gold Rye. Known for its smooth texture and subtle vanilla notes.', image:'/image/product5.png', templateId:'t-product-5' },
        { id:6, type:'Vodka', name:'Vikingfjord', description:'Norwegian vodka crafted from glacial water and premium potatoes. Pure, clean taste with Arctic heritage.', image:'/image/product6.png', templateId:'t-product-6' }
      ]@endif;

      let currentIndex = 0;
      const AUTOPLAY_INTERVAL = 4500;
      let autoplay = true;
      let autoplayTimer = null;

      const elType = document.getElementById('bev-type');
      const elName = document.getElementById('bev-name');
      const elDesc = document.getElementById('bev-desc');
      const elVisual = document.getElementById('product-visual-container');
      const btnPrev = document.getElementById('bev-prev');
      const btnNext = document.getElementById('bev-next');
      const dotsContainer = document.getElementById('bev-dots');
      const detailLeft = document.getElementById('bev-detail-left');
      const detailRight = document.getElementById('bev-detail-right');
      const carousel = document.getElementById('carousel');
      const autoplayToggle = document.getElementById('autoplay-toggle');
      const autoplayIcon = document.getElementById('autoplay-icon');

      function buildDots(){
        if(!dotsContainer) return;
        dotsContainer.innerHTML = '';
        products.forEach((p,i)=>{
          const b = document.createElement('button');
          b.className = 'dot';
          b.type = 'button';
          b.setAttribute('role','tab');
          b.setAttribute('aria-selected', i===0 ? 'true':'false');
          b.setAttribute('aria-label', 'Show product ' + (i+1));
          b.dataset.index = i;
          b.addEventListener('click', ()=> setIndex(i, true));
          b.addEventListener('keydown', (ev)=>{
            if(ev.key==='Enter' || ev.key===' ') { ev.preventDefault(); setIndex(i, true); }
          });
          dotsContainer.appendChild(b);
        });
      }

      function renderVisual(product){
        if(!elVisual) return;
        elVisual.classList.add('enter');
        elVisual.innerHTML = '';
        if(product.image){
          const img = new Image();
          img.alt = product.name;
          img.onload = () => {
            elVisual.innerHTML = '';
            elVisual.appendChild(img);
            requestAnimationFrame(()=>{
              elVisual.classList.add('enter-active');
              elVisual.classList.remove('enter');
            });
          };
          img.onerror = () => {
            const tpl = document.getElementById(product.templateId);
            if(tpl){ elVisual.appendChild(tpl.content.cloneNode(true)); }
            requestAnimationFrame(()=>{
              elVisual.classList.add('enter-active');
              elVisual.classList.remove('enter');
            });
          };
          img.src = product.image;
          return;
        }
        const tpl = document.getElementById(product.templateId);
        if(tpl){ elVisual.appendChild(tpl.content.cloneNode(true)); }
        requestAnimationFrame(()=>{
          elVisual.classList.add('enter-active');
          elVisual.classList.remove('enter');
        });
      }

      function updateUI(index){
        const p = products[index];
        if(!p) return;
        if(elType) elType.textContent = p.type;
        if(elName) elName.textContent = p.name;
        if(elDesc) elDesc.textContent = p.description;
        const priceEl = document.getElementById('bev-price');
        const vendorEl = document.getElementById('bev-vendor');
        if (priceEl) {
          const txt = p.price_text || (typeof p.price === 'number' ? `RWF ${Number(p.price).toLocaleString()}` : '');
          priceEl.textContent = txt || '';
        }
        if (vendorEl) {
          // Build small avatar + vendor name
          const name = p.vendor_name || p.type || '';
          const logo = p.vendor_logo || '';
          if (!name && !logo) { vendorEl.innerHTML = ''; }
          else {
            const imgHtml = logo ? `<img src="${String(logo)}" alt="${name ? (name + ' logo') : 'Vendor logo'}" style="width:22px;height:22px;border-radius:999px;object-fit:cover;border:1px solid rgba(255,255,255,0.12)" onerror="this.style.display='none'" />` : '';
            const nameHtml = name ? `<span style="font-size:12px;color:#cfd6dc">${name}</span>` : '';
            vendorEl.innerHTML = imgHtml + nameHtml;
          }
        }
        renderVisual(p);
        const showHints = index === 0;
        if(detailLeft) detailLeft.style.display = showHints ? '' : 'none';
        if(detailRight) detailRight.style.display = showHints ? '' : 'none';
        if(dotsContainer) Array.from(dotsContainer.children).forEach((dot,i)=>{
          dot.classList.toggle('active', i===index);
          dot.setAttribute('aria-selected', i===index ? 'true' : 'false');
        });
      }

      function setIndex(i, userTriggered=false){
        currentIndex = (i + products.length) % products.length;
        updateUI(currentIndex);
        if(userTriggered) restartAutoplay();
      }

      if(btnPrev) btnPrev.addEventListener('click', ()=> setIndex(currentIndex - 1, true));
      if(btnNext) btnNext.addEventListener('click', ()=> setIndex(currentIndex + 1, true));

      if(carousel) carousel.addEventListener('keydown', (ev)=>{
        if(ev.key === 'ArrowLeft'){ ev.preventDefault(); setIndex(currentIndex - 1, true); }
        if(ev.key === 'ArrowRight'){ ev.preventDefault(); setIndex(currentIndex + 1, true); }
        if(ev.key === 'Home'){ ev.preventDefault(); setIndex(0, true); }
        if(ev.key === 'End'){ ev.preventDefault(); setIndex(products.length - 1, true); }
      });

      function startAutoplay(){
        if(autoplayTimer || !autoplay) return;
        autoplayTimer = setInterval(()=> setIndex(currentIndex + 1), AUTOPLAY_INTERVAL);
        if(autoplayToggle) autoplayToggle.setAttribute('aria-pressed','true');
      }
      function stopAutoplay(){
        if(autoplayTimer){ clearInterval(autoplayTimer); autoplayTimer = null; }
        if(autoplayToggle) autoplayToggle.setAttribute('aria-pressed','false');
      }
      function restartAutoplay(){
        stopAutoplay();
        if(autoplay) setTimeout(startAutoplay, 900);
      }

      if(autoplayToggle){
        autoplayToggle.addEventListener('click', ()=>{
          autoplay = !autoplay;
          autoplayToggle.setAttribute('aria-pressed', String(autoplay));
          if(autoplay){
            autoplayIcon.innerHTML = '<path d="M5 3v18l15-9L5 3z" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>';
            startAutoplay();
          } else {
            autoplayIcon.innerHTML = '<path d="M6 4h3v16H6zM15 4h3v16h-3z" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>';
            stopAutoplay();
          }
        });
      }

      if(carousel){
        carousel.addEventListener('mouseenter', stopAutoplay);
        carousel.addEventListener('mouseleave', ()=> { if(autoplay) startAutoplay(); });
        carousel.addEventListener('focusin', stopAutoplay);
        carousel.addEventListener('focusout', ()=> { if(autoplay) startAutoplay(); });
      }

      try{
        const reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if(reduceMotion) autoplay = false;
      }catch(e){}

      // Direct add-to-cart from Buy button (query form at click-time to avoid order-of-DOM issues)
      (function(){
        const buyBtn = document.getElementById('Explore-product');
        if (buyBtn) {
          buyBtn.addEventListener('click', (e) => {
            e.preventDefault();
            try {
              const p = products[currentIndex] || null;
              const pid = p && (p.id || p.product_id);
              if (!pid) return;
              const addForm = document.getElementById('cart-add-form');
              const pidInput = document.getElementById('cart-product-id');
              const qtyInput = document.getElementById('cart-quantity');
              if (!addForm || !pidInput) return;
              pidInput.value = String(pid);
              if (qtyInput && !qtyInput.value) qtyInput.value = '1';
              addForm.submit();
            } catch(_) { /* noop */ }
          });
        }
      })();

      // Explore more products -> navigate to /categories/{slug}/products
      (function(){
        const exploreBtn = document.getElementById('explore-products');
        if (exploreBtn) {
          exploreBtn.addEventListener('click', (e) => {
            e.preventDefault();
            try {
              const m = window.location.pathname.match(/^\/(?:en\/)?categories\/([^\/?#]+)/i);
              const slug = m ? m[1] : 'beverage';
              window.location.href = `/categories/${slug}/products`;
            } catch (_) {
              window.location.href = '/categories/beverage/products';
            }
          });
        }
      })();

      function initHeroBottles(){
        const row = document.getElementById('bottles-row');
        const fallback = document.getElementById('bottles-fallback');
        if(!row || !fallback) return;
        const sources = ['/image/home1.png','/image/home2.png','/image/home3.png'];
        let loaded = 0; let failed = false;
        sources.forEach((src)=>{
          const img = new Image();
          img.className = 'bottle-hero';
          img.alt = 'Premium bottle';
          img.onload = ()=>{ loaded++; row.appendChild(img); if(loaded===sources.length && !failed){ row.style.display='flex'; fallback.style.display='none'; } };
          img.onerror = ()=>{ failed = true; row.style.display='none'; fallback.style.display='flex'; };
          img.src = src;
        });
      }

      buildDots();
      updateUI(currentIndex);
      if(autoplay) startAutoplay();
      initHeroBottles();
      loadCategories();

      window.__toonga = { setIndex, startAutoplay, stopAutoplay, products };
    })();
  </script>
  
  <!-- Hidden form to add item to cart (placed inside body so JS can find it) -->
  <form id="cart-add-form" method="POST" action="/cart/add" style="display:none">
    @csrf
    <input type="hidden" name="product_id" id="cart-product-id" />
    <input type="hidden" name="quantity" id="cart-quantity" value="1" />
    <input type="hidden" name="_redirect" value="{{ request()->path() }}" />
  </form>

</body>
</html>


