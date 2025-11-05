
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Toonga Marketplace</title>
  <link rel="icon" type="image/png" href="{{ asset('image/logo.png') }}">
  <link rel="shortcut icon" type="image/png" href="{{ asset('image/logo.png') }}">
  <link rel="apple-touch-icon" href="{{ asset('image/logo.png') }}">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <!-- Font Awesome for phone UI icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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

      --header-h: 48px;
      --radius: 12px;
      --ease: cubic-bezier(.2,.9,.25,1);

      --container-w: 1100px;
      --trans: 200ms var(--ease);
      --bottom-nav-h: 64px; /* default; overridden on mobile with safe area */
    }

    *{box-sizing:border-box;margin:0;padding:0;font-family:Inter, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;}
    html,body{height:100%;margin:0;background:#000;color:#e8eef1;-webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale;-webkit-text-size-adjust:100%;}
    body{padding-top:var(--header-h);transition:background .25s var(--ease);overflow-x:hidden}

    a{color:inherit;text-decoration:none}
    a:hover{text-decoration:none}
    .container{max-width:var(--container-w);margin:0 auto;padding:0 20px}

    /* breakpoints */
    .md-hidden{display:block}
    .md-flex{display:none}
    @media(min-width:768px){ .md-hidden{display:none} .md-flex{display:flex} }
    .lg-flex{display:none}
    @media(min-width:1024px){ .lg-flex{display:flex} }
    @media(min-width:640px){ :root{ --header-h:56px } }

    /* default hidden mobile-only elements */
    /* Hide header Pay with Toonga globally */
    #toongaOpenNav { display: none !important; }
    /* Hide header Search button */
    .header-actions .hbtn[title="Search"],
    .header-actions .hbtn[aria-label="Search"] { display: none !important; }
    .hero-categories-mobile { display: none; }
    .app-bottom-nav { display: none; }
    .mobile-topbar { display: none; }
    .hbtn.small { padding:6px 8px; border-radius:10px; min-height:32px }
    .header-cta .hbtn i { font-size:14px }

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
      padding:8px 0;
      height:100%;
      position:relative;
      z-index:2;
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
    
    .divider{width:1px;height:14px;background:rgba(243,185,58,0.2);margin:0 6px}

    /* dropdown */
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
      max-height: 400px;
      overflow-y: auto;
    }
    
    .dropdown-item{
      width:100%;
      display:block;
      text-align:left;
      padding:12px 16px;
      color:#e9eef0;
      background:transparent;
      border:none;
      cursor:pointer;
      font-size:14px;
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
      transform: translateX(4px);
      color: var(--accent-strong);
    }
    .dropdown-item:hover::before {
      opacity: 1;
    }
    .dropdown-head{
      padding:14px 16px;
      border-bottom:1px solid rgba(243,185,58,0.15);
      color:#eef4f6;
      background: linear-gradient(180deg, rgba(243,185,58,0.05), transparent);
    }
    .dropdown-head-title {
      font-weight: 600;
      font-size: 15px;
    }
    .dropdown-muted{color:var(--muted);font-size:13px;margin-top:4px}

    /* hero */
    .hero{
      position:relative;
      min-height:calc(100vh - var(--header-h));
      display:flex;
      align-items:center;
      justify-content:center;
      text-align:center;
      padding:0 0 18px 0;
      overflow:hidden;
      background: radial-gradient(ellipse at top, rgba(243,185,58,0.03) 0%, transparent 50%),
                  radial-gradient(ellipse at bottom right, rgba(243,185,58,0.02) 0%, transparent 60%),
                  #000;
    }
    
    .hero__bg{position:absolute;inset:0;pointer-events:none;}
    .orb, .hero__overlay{display:none !important;}

    .hero-content{position:relative;z-index:2;padding:12px 16px 6px}

    /* Bottom-anchored categories row inside hero */
    .hero-categories{position:absolute;left:50%;transform:translateX(-50%);bottom:24px;z-index:3;width:min(1100px, calc(100% - 40px))}
    .hero-categories .avatar-track{justify-content:center;margin:0}

    /* Two-column layout inside hero */
    .hero-layout{display:flex;align-items:center;gap:20px;margin-top:-110px}
    .hero-left{flex:0 0 auto;width:min(28vw, 420px);height:min(60vh, 520px);display:flex;align-items:center;justify-content:center;margin-right:30px}
    .hero-right{flex:1;min-width:280px;text-align:left}

    .eyebrow{
      letter-spacing:0.25em;
      color:var(--accent);
      font-weight:700;
      font-size:11px;
      margin-bottom:10px;
      text-transform:uppercase;
      text-shadow: 0 0 20px var(--accent-glow);
      animation: eyebrowPulse 4s ease-in-out infinite;
    }
    
    @keyframes eyebrowPulse {
      0%, 100% { opacity: 0.8; }
      50% { opacity: 1; }
    }
    
    h1{
      margin:0 0 16px 0;
      font-weight:300;
      font-size:clamp(32px,5.8vw,62px);
      line-height:1.05;
      color:#f7fafb;
      text-shadow: 0 4px 30px rgba(0,0,0,0.8), 0 0 40px rgba(243,185,58,0.1);
      letter-spacing: -0.02em;
    }
    
    .highlight{
      color:var(--accent);
      font-weight:700;
      background: linear-gradient(135deg, #fef3c7, var(--accent-strong), var(--accent));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      filter: drop-shadow(0 0 30px var(--accent-glow));
      animation: highlightShimmer 3s ease-in-out infinite;
    }
    
    @keyframes highlightShimmer {
      0%, 100% { filter: drop-shadow(0 0 20px var(--accent-glow)); }
      50% { filter: drop-shadow(0 0 40px var(--accent-glow)); }
    }
    
    .lead{
      margin:0;
      color:var(--muted-2);
      font-size:clamp(15px,2.2vw,18px);
      line-height:1.7;
      font-weight:400;
      text-shadow: 0 2px 10px rgba(0,0,0,0.5);
    }

    /* Enhanced avatar track with artistic styling */
    .avatar-track{
      display:flex;
      gap:16px;
      justify-content:flex-start;
      flex-wrap:wrap;
      overflow:hidden;
      padding:10px 2px;
      margin-top:32px;
    }
    
    .avatar-item{
      display:flex;
      flex-direction:column;
      align-items:center;
      gap:10px;
      width:112px;
      text-align:center;
      transition:transform .35s var(--ease);
      position:relative;
    }
    
    .avatar-item::before {
      content: '';
      position: absolute;
      inset: -8px;
      background: radial-gradient(circle, var(--accent-glow), transparent);
      opacity: 0;
      transition: opacity .35s var(--ease);
      border-radius: 50%;
      filter: blur(20px);
      z-index: -1;
    }
    
    .avatar-item:hover {
      transform:translateY(-8px);
    }
    
    .avatar-item:hover::before {
      opacity: 1;
    }
    
    .ring{
      position:relative;
      width:112px;
      height:112px;
      border-radius:50%;
      display:flex;
      align-items:center;
      justify-content:center;
    }
    
    .ring::before{
      content:"";
      position:absolute;
      inset:0;
      border-radius:50%;
      background:linear-gradient(135deg, var(--accent), #bf7f16, var(--accent-strong));
      opacity:0.95;
      filter:blur(8px);
      animation: ringRotate 6s linear infinite;
    }
    
    @keyframes ringRotate {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }
    
    .inner{
      position:relative;
      width:96px;
      height:96px;
      border-radius:50%;
      background:linear-gradient(135deg,#fde68a,#fbbf24,#f59e0b);
      display:flex;
      align-items:center;
      justify-content:center;
      box-shadow:
        0 12px 30px rgba(0,0,0,0.5),
        inset 0 2px 4px rgba(255,255,255,0.3),
        0 0 40px rgba(243,185,58,0.2);
      overflow:hidden;
    }
    
    .inner img{
      max-width:76%;
      max-height:76%;
      object-fit:contain;
      filter:drop-shadow(0 6px 12px rgba(0,0,0,0.45));
    }
    
    .avatar-item span{
      font-size:14px;
      color:#e9eef8;
      font-weight:500;
      text-shadow: 0 2px 8px rgba(0,0,0,0.6);
    }

    /* ===================== Mobile responsiveness additions ===================== */
    @media (max-width: 640px) {
      /* Stack hero content and ensure copy is visible */
      .hero { display: block; min-height: auto; padding-top: 22px; padding-bottom: 14px; }
      .hero__bg { display: none; }
      :root { --container-w: 100%; --header-h: 56px; --bottom-nav-h: calc(64px + env(safe-area-inset-bottom, 0px)); }
      .container { padding: 0 14px; }
      header.site-header { display:none; }
      .mobile-topbar { display:block; position: sticky; top: 0; z-index: 65; height: 56px; background: linear-gradient(135deg, rgba(10,10,10,0.92) 0%, rgba(20,15,10,0.95) 50%, rgba(15,10,5,0.92) 100%); border-bottom: 1px solid rgba(243,185,58,0.18); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); }
      .mtb-inner { display:flex; align-items:center; gap:10px; height: 56px; }
      .mtb-btn { display:inline-flex; align-items:center; justify-content:center; width:36px; height:36px; border-radius:10px; background: rgba(255,255,255,0.06); border:1px solid rgba(243,185,58,0.18); color:#e8eef1; }
      .mtb-btn i { font-size: 16px; }
      .mtb-avatar { display:inline-flex; align-items:center; justify-content:center; width:36px; height:36px; border-radius:10px; background: rgba(255,255,255,0.06); border:1px solid rgba(243,185,58,0.18); }
      .mtb-initial { color:#111; background: linear-gradient(135deg, #fde68a, #fbbf24); width:28px; height:28px; border-radius:8px; display:flex; align-items:center; justify-content:center; font-size:13px; font-weight:900; }
      body { padding-top: 0; }
      .header-inner { gap: 8px; }
      .logo-badge { width:32px; height:32px; padding:6px; }
      .logo-title { font-size: 14px; }
      .logo-sub { font-size: 10px; }
      /* hide header Pay button on mobile (moved to bottom nav) */
      #toongaOpenNav { display: none !important; }
      /* hide floating Pay with Toonga button on mobile */
      .toonga-fab { display: none !important; }

      /* Keep category selector visible, collapse other header button labels */
      .header-actions .hbtn { padding: 6px 8px; gap: 6px; }
      .header-actions .hbtn span { display: none; }
      #cat-toggle span { display: inline !important; }

      /* Dropdown becomes full-width sheet */
      .dropdown.open .dropdown-panel {
        position: fixed;
        top: var(--header-h);
        left: 0; right: 0;
        width: 100% !important;
        border-radius: 0 0 12px 12px;
        border-left: 0; border-right: 0;
        max-height: calc(100vh - var(--header-h));
        overflow-y: auto;
      }
      .dropdown-item { padding: 14px; font-size: 16px; }
      .dropdown-head { padding: 14px; }

      /* Hero reflow: hide heavy phone stack, center copy */
      .hero-layout { flex-direction: column; gap: 18px; margin-top: -12px; }
      .hero-left { display: none; }
      .hero-right { text-align: center; }
      .lead { font-size: 15px; line-height: 1.6; }

      /* Hide avatar row on mobile; use card slider instead */
      .hero-categories { display: none; }

      /* Card slider for categories (placed under hero copy) */
      .hero-categories-mobile { display:block; position: static; margin-top: 18px; }
      .cards-track {
        display:flex; gap:12px; overflow-x:auto; padding: 8px 2px calc(var(--bottom-nav-h) + 14px); scroll-snap-type: x mandatory;
        -webkit-overflow-scrolling: touch;
      }
      .cards-track::-webkit-scrollbar { height: 0; }
      .cat-card { scroll-snap-align: start; display:block; min-width: 88vw; max-width: 560px; margin-left: 10px; background: rgba(255,255,255,0.03); border: 1px solid rgba(243,185,58,0.16); border-radius: 18px; box-shadow: 0 14px 36px rgba(0,0,0,0.6); overflow: hidden; }
      /* Responsive card height: clamp to viewport while reserving space for hero text, chips, and bottom nav */
      .cat-card .card-img { width: 100%; height: var(--card-img-h, clamp(260px, calc(100vh - var(--bottom-nav-h) - 220px), 520px)); object-fit: cover; display:block; }
      .cat-card .card-body { padding: 14px 16px; display:flex; align-items:center; justify-content:space-between; }
      .cat-card .card-title { font-size: 17px; font-weight: 800; color: #f7fafb; }
      .cat-card .card-cta { font-size: 12px; color: #111; background: linear-gradient(135deg, #fde68a, #fbbf24); padding: 7px 12px; border-radius: 999px; font-weight: 800; }

      /* Category chips above cards */
      .chips-track { display:flex; gap:10px; overflow-x:auto; -webkit-overflow-scrolling: touch; padding: 4px 2px 0; }
      .chips-track::-webkit-scrollbar { height: 0; }
      .chip { flex: 0 0 auto; padding: 8px 12px; border-radius: 999px; background: rgba(255,255,255,0.06); border:1px solid rgba(243,185,58,0.25); color:#e8eef1; font-size:12px; font-weight:700; }
      .chip.active { background: rgba(243,185,58,0.25); color:#111; }

      /* Make dropdowns and sheets more tappable */
      .hbtn { min-height: 36px; }

      /* Space for bottom app nav */
      body { padding-bottom: calc(var(--bottom-nav-h) + 12px); }
    .app-bottom-nav { display:flex; position:fixed; left:0; right:0; bottom:0; height: var(--bottom-nav-h); background: rgba(10,10,10,0.96); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); border-top: 1px solid rgba(243,185,58,0.18); z-index: 60; padding-bottom: env(safe-area-inset-bottom, 0px); }
    .app-bottom-nav .bn-item { flex:1; display:flex; flex-direction:column; align-items:center; justify-content:center; color:#e8eef1; text-decoration:none; font-size:11px; gap:4px; position:relative; }
    .app-bottom-nav .bn-item .ico { width:22px; height:22px; display:block; }
    .app-bottom-nav .bn-item.active, .app-bottom-nav .bn-item:focus { color: #fbbf24; }
    .bn-count{
      position:absolute;
      top:6px;
      right:18px;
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
    }

    @media (max-width: 380px) {
      .avatar-item { width: 78px; }
      .ring { width: 78px; height: 78px; }
      .inner { width: 68px; height: 68px; }
    }
    @media (max-width:1024px){
      .hero-layout{flex-direction:column;gap:28px}
      .hero-left{width:min(64vw, 450px);height:min(48vh, 520px)}
      .hero-right{text-align:center}
      .avatar-track{justify-content:center}
    }

    /* ===================== Phone stack styles ===================== */
    .phone{
      position:absolute;
      width:340px;
      height:690px;
      background:linear-gradient(135deg, #2a2a2a 0%, #1a1a1a 100%);
      border-radius:50px;
      padding:14px;
      box-shadow:
        0 40px 80px rgba(0,0,0,0.8),
        0 20px 40px rgba(0,0,0,0.6), 
        inset 0 1px 2px rgba(255,255,255,0.1);
      transition:all 0.7s cubic-bezier(0.175,0.885,0.32,1.275), opacity 0.5s ease;
      cursor:pointer;
      transform-style:preserve-3d;
      will-change: transform, opacity; /* smoother GPU-accelerated anims */
      display:none;            /* hidden until categories load */
      opacity:0;               /* no flash on first paint */
      pointer-events:none;
    }
    
    .phone2{
      position:absolute;
      width:340px;
      height:690px;
      background:transparent;
      border-radius:38px;
      padding:0;
      box-shadow:0 40px 80px rgba(0,0,0,0.8),0 20px 40px rgba(0,0,0,0.6);
      transition:all 0.7s cubic-bezier(0.175,0.885,0.32,1.275), opacity 0.5s ease;
      cursor:pointer;
      transform-style:preserve-3d;
      will-change: transform, opacity; /* smoother GPU-accelerated anims */
      display:none;            /* hidden until categories load */
      opacity:0;               /* no flash on first paint */
      pointer-events:none;
    }
    
    .phone-showcase{position:relative;width:1100px;height:700px;transform-style:preserve-3d;opacity:0;transform:translateY(10px) scale(.985);transition:opacity .45s var(--ease), transform .45s var(--ease)}
    .phones-wrap.loaded .phone-showcase{opacity:1;transform:none}

    .phone-1{top:50%;left:0px;transform:translateY(-50%) perspective(2000px) rotateY(35deg) rotateX(0deg) scale(0.95);z-index:1}
    .phone-2{top:50%;left:240px;transform:translateY(-50%) perspective(2000px) rotateY(28deg) rotateX(0deg) scale(0.98);z-index:2}
    .phone-3{top:50%;left:500px;transform:translateY(-50%) perspective(2000px) rotateY(20deg) rotateX(0deg) scale(1);z-index:3}
    .phone-4{top:50%;left:780px;transform:translateY(-50%) perspective(2000px) rotateY(12deg) rotateX(0deg) scale(1.02);z-index:4}

    .phone:hover, .phone2:hover{
      transform:translateY(-50%) perspective(1800px) rotateY(0deg) rotateX(0deg) translateZ(100px) scale(1.1);
      box-shadow:
        0 80px 160px rgba(255,165,0,0.6),
        0 40px 80px rgba(0,0,0,0.8),
        0 0 60px rgba(255,165,0,0.3);
      z-index:150 !important;
    }

    .phone-screen{width:100%;height:100%;background:#000;border-radius:38px;overflow:hidden;position:relative;box-shadow:inset 0 0 10px rgba(0,0,0,0.5)}
    .dynamic-island{position:absolute;top:12px;left:50%;transform:translateX(-50%);width:120px;height:35px;background:#000;border-radius:25px;z-index:100;display:flex;align-items:center;justify-content:space-around;padding:0 15px;box-shadow:0 4px 15px rgba(0,0,0,0.8)}
    .island-dot{width:8px;height:8px;background:#FFA500;border-radius:50%;animation:islandPulse 2s infinite}
    @keyframes islandPulse{0%,100%{opacity:1;transform:scale(1)}50%{opacity:.5;transform:scale(.8)}}
    .island-camera{width:12px;height:12px;background:#1a1a1a;border-radius:50%;border:2px solid #333}

    .status-bar{height:60px;background:linear-gradient(135deg,#f0b739 0%,#f0b739 100%);display:flex;align-items:center;justify-content:space-between;padding:0 25px;color:#000;font-size:13px;font-weight:700;position:relative;z-index:2}
    .status-left,.status-right{display:flex;align-items:center;gap:10px}

    .screen-content{height:calc(100% - 60px);overflow:hidden;background:#000;position:relative}
    .screen-bg{position:absolute;top:0;left:0;width:100%;height:100%;object-fit:cover;z-index:0}

    .bottom-nav{position:absolute;bottom:0;left:0;right:0;background:#f0b939;display:flex;justify-content:space-around;padding:12px 0 18px;box-shadow:0 -5px 20px rgba(0,0,0,0.3);z-index:2}
    .nav-item{display:flex;flex-direction:column;align-items:center;color:rgba(0,0,0,0.6);font-size:10px;font-weight:700;transition:all .3s ease;cursor:pointer}
    .nav-item i{font-size:18px;margin-bottom:4px}
    .nav-item.active{color:#000}
    .nav-item.active i{transform:scale(1.15)}

    /* Wrapper to scale all layered phones as a group */
    .phones-wrap{transform-origin:center center}

    @media (max-width:500px){.phone,.phone2{max-width:100%}}
  </style>
</head>
<body>
@php
  if (!isset($cartCount)) {
      $cartCount = ($cartItemsCount ?? null)
          ?? ($cart_item_count ?? null)
          ?? ($cart_items_count ?? null)
          ?? ($cart_count ?? null)
          ?? (session('cart_count') ?? null);
  }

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
  <!-- Compact mobile top bar: logo left, user right -->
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
  @include('partials.site-header')

  <main>
    <section class="hero" role="region" aria-label="Hero">
      <div class="hero__bg" aria-hidden="true">
        <div class="orb orb--gold" aria-hidden="true"></div>
        <div class="orb orb--blue" aria-hidden="true"></div>
        <div class="hero__overlay" aria-hidden="true"></div>
      </div>

      <div class="container hero-content">
        <div class="hero-layout">
          <!-- Left: layered phones -->
          <div class="hero-left">
            <div class="phones-wrap">
              <div class="phone-showcase">
                <!-- Phone 1 (framed) -->
                <div class="phone phone-1">
                  <div class="phone-screen">
                    <div class="dynamic-island">
                      <div class="island-dot"></div>
                      <div class="island-camera"></div>
                    </div>
                    <div class="status-bar">
                      <div class="status-left"><i class="fas fa-arrow-left"></i><span>Night Life</span></div>
                      <div class="status-right"><i class="fas fa-search"></i><i class="fas fa-shopping-bag"></i></div>
                    </div>
                    <div class="screen-content">
                      <img class="screen-bg" src="/image/Layer 1.png" alt="Layer 1">
                      <div class="bottom-nav">
                        <div class="nav-item active"><i class="fas fa-home"></i><span>Home</span></div>
                        <div class="nav-item"><i class="fas fa-fire"></i><span>Trending</span></div>
                        <div class="nav-item"><i class="fas fa-star"></i><span>Premium</span></div>
                        <div class="nav-item"><i class="fas fa-user"></i><span>Profile</span></div>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Phone 2 (frameless) -->
                <div class="phone2 phone-2">
                  <div class="phone-screen">
                    <div class="dynamic-island">
                      <div class="island-dot"></div>
                      <div class="island-camera"></div>
                    </div>
                    <div class="status-bar">
                      <div class="status-left"><i class="fas fa-arrow-left"></i><span>Beverages</span></div>
                      <div class="status-right"><i class="fas fa-search"></i><i class="fas fa-shopping-bag"></i></div>
                    </div>
                    <div class="screen-content">
                      <img class="screen-bg" src="/image/Layer 2.png" alt="Layer 2">
                      <div class="bottom-nav">
                        <div class="nav-item"><i class="fas fa-home"></i><span>Home</span></div>
                        <div class="nav-item active"><i class="fas fa-fire"></i><span>Trending</span></div>
                        <div class="nav-item"><i class="fas fa-star"></i><span>Premium</span></div>
                        <div class="nav-item"><i class="fas fa-user"></i><span>Profile</span></div>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Phone 3 (frameless) -->
                <div class="phone2 phone-3">
                  <div class="phone-screen">
                    <div class="dynamic-island">
                      <div class="island-dot"></div>
                      <div class="island-camera"></div>
                    </div>
                    <div class="status-bar">
                      <div class="status-left"><i class="fas fa-arrow-left"></i><span>Travel</span></div>
                      <div class="status-right"><i class="fas fa-search"></i><i class="fas fa-shopping-bag"></i></div>
                    </div>
                    <div class="screen-content">
                      <img class="screen-bg" src="/image/Layer 3.png" alt="Layer 3">
                      <div class="bottom-nav">
                        <div class="nav-item"><i class="fas fa-home"></i><span>Home</span></div>
                        <div class="nav-item"><i class="fas fa-fire"></i><span>Trending</span></div>
                        <div class="nav-item active"><i class="fas fa-star"></i><span>Premium</span></div>
                        <div class="nav-item"><i class="fas fa-user"></i><span>Profile</span></div>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Phone 4 (frameless) -->
                <div class="phone2 phone-4">
                  <div class="phone-screen">
                    <div class="dynamic-island">
                      <div class="island-dot"></div>
                      <div class="island-camera"></div>
                    </div>
                    <div class="status-bar">
                      <div class="status-left"><i class="fas fa-arrow-left"></i><span>Electronics</span></div>
                      <div class="status-right"><i class="fas fa-search"></i><i class="fas fa-shopping-bag"></i></div>
                    </div>
                    <div class="screen-content">
                      <img class="screen-bg" src="/image/Layer 4.png" alt="Layer 4">
                      <div class="bottom-nav">
                        <div class="nav-item"><i class="fas fa-home"></i><span>Home</span></div>
                        <div class="nav-item"><i class="fas fa-fire"></i><span>Trending</span></div>
                        <div class="nav-item"><i class="fas fa-star"></i><span>Premium</span></div>
                        <div class="nav-item active"><i class="fas fa-user"></i><span>Profile</span></div>
                      </div>
                    </div>
                  </div>
                </div>

              </div>
            </div>
          </div>

          <!-- Right: hero copy -->
          <div class="hero-right">
            <div class="eyebrow">SAVE WHILE SPENDING</div>
            <h1>Elevate your <span class="highlight">moment</span></h1>
            <p class="lead muted-2">Toonga is your gateway to an elevated lifestyle filled with flavor, rhythm, and connection.</p>
          </div>
        </div>
      </div>

      <!-- Bottom categories bar placed at hero bottom (green line area) -->
      <div class="hero-categories">
        <div class="container">
          <div id="cat-avatars" class="avatar-track" aria-live="polite"></div>
        </div>
      </div>

      <!-- Mobile card slider for categories -->
      <div class="hero-categories-mobile">
        <div class="container">
          <div id="cat-chips" class="chips-track" aria-label="Category filters"></div>
          <div id="cat-cards" class="cards-track" aria-live="polite"></div>
        </div>
      </div>
    </section>
  </main>
  
  <!-- Bottom app navigation (mobile) -->
  <nav class="app-bottom-nav" role="navigation" aria-label="App Navigation">
    <a href="/" class="bn-item" data-nav="home" aria-label="Home">
      <svg class="ico" viewBox="0 0 24 24" fill="currentColor"><path d="M12 3l9 8h-3v9h-5v-6H11v6H6v-9H3l9-8z"/></svg>
      <span>Home</span>
    </a>
    <a href="#" id="toongaOpenNavBottom" class="bn-item" data-nav="pay" aria-label="Pay with Toonga">
      <img src="/image/logo.png" alt="Toonga" class="ico" style="border-radius:6px"/>
      <span>Pay</span>
    </a>
    <a href="{{ route('cart.index') }}" class="bn-item" data-nav="cart" aria-label="Cart">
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
      <a href="/profile" class="bn-item" data-nav="account" aria-label="Account">
        <svg class="ico" viewBox="0 0 24 24" fill="currentColor"><path d="M12 12c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm0 2c-3.31 0-10 1.66-10 5v3h20v-3c0-3.34-6.69-5-10-5z"/></svg>
        <span>Account</span>
      </a>
    @endguest
  </nav>

  <script>
    // ========== Header + dropdown logic (from provided page) ==========
    (function () {
      const SCROLL_THRESHOLD = 10;
      const elHeader = document.getElementById('site-header');
      const elCatDropdown = document.getElementById('cat-dropdown');
      const elCatToggle = document.getElementById('cat-toggle');
      const elCatLabel = document.getElementById('cat-label');
      const elCatItems = document.getElementById('cat-items');
      const elCatAvatars = document.getElementById('cat-avatars');
      const elRewardsDropdown = document.getElementById('rewards-dropdown');
      const elRewardsToggle = document.getElementById('rewards-toggle');
      const elRewardsBadge = document.getElementById('rewards-badge');
      const elRewardsClose = document.getElementById('rewards-close');
      const elUserDropdown = document.getElementById('user-dropdown');
      const elUserToggle = document.getElementById('user-toggle');
      const elCatCards = document.getElementById('cat-cards');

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

      // Store all categories and their layer assignments
      let allCategories = [];
      let categoryLayerMap = {}; // Maps category slug to layer number (1-4)

      // Assign categories to layers dynamically
      function assignCategoriesToLayers(cats) {
        categoryLayerMap = {};
        cats.forEach((cat, index) => {
          const slug = (cat.slug || String(cat.name||'').toLowerCase().replace(/\s+/g,'-'));
          const layerNum = (index % 4) + 1; // Distribute across layers 1-4
          categoryLayerMap[slug] = layerNum;
          console.log(`Assigned category "${cat.name}" (${slug}) to Layer ${layerNum}`);
        });
        console.log('Category to Layer Map:', categoryLayerMap);
      }

      // Update phone layers visibility based on active categories
      function updatePhoneLayers() {
        console.log('Updating phone layers...');
        
        // Get all active category slugs
        const activeCategorySlugs = allCategories.map(c => 
          (c.slug || String(c.name||'').toLowerCase().replace(/\s+/g,'-'))
        );
        
        // Determine which layers should be visible
        const activeLayers = new Set();
        activeCategorySlugs.forEach(slug => {
          const layerNum = categoryLayerMap[slug];
          if (layerNum) {
            activeLayers.add(layerNum);
            console.log(`Layer ${layerNum} activated for category: ${slug}`);
          }
        });

        // Phone elements with their layer numbers
        const phoneElements = [
          { el: document.querySelector('.phone-1'), layer: 1, name: 'Layer 1' },
          { el: document.querySelector('.phone-2'), layer: 2, name: 'Layer 2' },
          { el: document.querySelector('.phone-3'), layer: 3, name: 'Layer 3' },
          { el: document.querySelector('.phone-4'), layer: 4, name: 'Layer 4' }
        ];

        // Show/hide layers based on active categories
        phoneElements.forEach(phone => {
          if (!phone.el) return;

          const isActive = activeLayers.has(phone.layer);
          
          if (isActive) {
            console.log(`Ô£ô Showing ${phone.name} (has active category)`);
            phone.el.style.display = 'block';
            phone.el.style.opacity = '1';
            phone.el.style.pointerEvents = 'auto';
            
            // Update status bar with category name
            const statusText = phone.el.querySelector('.status-left span');
            if (statusText) {
              const categoryForLayer = Object.keys(categoryLayerMap).find(
                slug => categoryLayerMap[slug] === phone.layer
              );
              if (categoryForLayer) {
                const cat = allCategories.find(c => {
                  const slug = (c.slug || String(c.name||'').toLowerCase().replace(/\s+/g,'-'));
                  return slug === categoryForLayer;
                });
                if (cat) {
                  statusText.textContent = cat.name;
                  console.log(`  - ${phone.name} status bar updated to: ${cat.name}`);
                }
              }
            }
          } else {
            console.log(`Ô£ù Hiding ${phone.name} (no active category)`);
            phone.el.style.opacity = '0';
            phone.el.style.pointerEvents = 'none';
            setTimeout(() => {
              if (phone.el.style.opacity === '0') {
                phone.el.style.display = 'none';
              }
            }, 500);
          }
        });

        // If we have at least one active layer, fade in the whole showcase wrapper once
        const wrap = document.querySelector('.phones-wrap');
        if (wrap && activeLayers.size > 0) {
          wrap.classList.add('loaded');
        }

        console.log(`Active layers: [${Array.from(activeLayers).sort().join(', ')}]`);
      }

      function buildAvatars(cats) {
        const base = '/image/';
        const known = {
          beverage: base + 'beverage.png',
          travel: base + 'travel.png',
          cars: base + 'cars.png',
          houses: base + 'house.png',
          housing: base + 'house.png',
          nightlife: base + 'night.png',
          'night-life': base + 'night.png',
          electronics: base + 'electronics.png'
        };

        function normalizeKey(k){
          const s = String(k || '').toLowerCase();
          if (s.includes('night')) return 'nightlife';
          if (s.includes('house') || s.includes('home')) return 'houses';
          if (s.includes('car') || s.includes('auto')) return 'cars';
          if (s.includes('travel') || s.includes('tour') || s.includes('trip')) return 'travel';
          if (s.includes('electro') || s.includes('gadget') || s.includes('tech')) return 'electronics';
          if (s.includes('bever') || s.includes('drink') || s.includes('wine') || s.includes('spirit')) return 'beverage';
          return s;
        }

        if (!elCatAvatars) return;
        elCatAvatars.innerHTML = '';
        cats.forEach(c => {
          const name = (c.name || '').trim();
          if (!name) return;
          const rawKey = (c.slug || name).toLowerCase().replace(/\s+/g,'-');
          const key = normalizeKey(rawKey);
          const img = known[key] || known['beverage'];

          const a = document.createElement('a');
          const targetHref = (key === 'nightlife') ? '/reels' : ('/categories/' + rawKey);
          a.href = targetHref;
          a.className = 'avatar-item';
          a.title = name;
          a.innerHTML = `
            <div class="ring" aria-hidden="true">
              <div class="inner"><img src="${img}" alt="${name}"></div>
            </div>
            <span>${name}</span>
          `;

          const imgEl = a.querySelector('img');
          if (imgEl) {
            imgEl.addEventListener('error', () => {
              imgEl.src = known['beverage'];
            }, { once: true });
          }

          elCatAvatars.appendChild(a);
        });
      }

      function buildCards(cats) {
        if (!elCatCards) return;
        elCatCards.innerHTML = '';
        const base = '/image/';
        const known = {
          beverage: base + 'beverage.png',
          travel: base + 'travel.png',
          cars: base + 'cars.png',
          houses: base + 'house.png',
          housing: base + 'house.png',
          nightlife: base + 'night.png',
          'night-life': base + 'night.png',
          electronics: base + 'electronics.png'
        };
        function normalizeKey(k){
          const s = String(k || '').toLowerCase();
          if (s.includes('night')) return 'nightlife';
          if (s.includes('house') || s.includes('home')) return 'houses';
          if (s.includes('car') || s.includes('auto')) return 'cars';
          if (s.includes('travel') || s.includes('tour') || s.includes('trip')) return 'travel';
          if (s.includes('electro') || s.includes('gadget') || s.includes('tech')) return 'electronics';
          if (s.includes('bever') || s.includes('drink') || s.includes('wine') || s.includes('spirit')) return 'beverage';
          return s;
        }
        cats.forEach(c => {
          const name = (c.name || '').trim();
          if (!name) return;
          const rawKey = (c.slug || name).toLowerCase().replace(/\s+/g,'-');
          const key = normalizeKey(rawKey);
          const img = known[key] || known['beverage'];
          const href = (key === 'nightlife') ? '/reels' : ('/categories/' + rawKey);
          const a = document.createElement('a');
          a.className = 'cat-card';
          a.href = href;
          a.setAttribute('data-cat', rawKey);
          a.innerHTML = `
            <img class="card-img" src="${img}" alt="${name}">
            <div class="card-body">
              <div class="card-title">${name}</div>
              <div class="card-cta">Explore</div>
            </div>
          `;
          const imgEl = a.querySelector('img');
          imgEl?.addEventListener('error', () => { imgEl.src = known['beverage']; }, { once: true });
          elCatCards.appendChild(a);
        });
      }

      function buildChips(cats) {
        const el = document.getElementById('cat-chips');
        if (!el) return;
        el.innerHTML = '';
        cats.forEach((c, idx) => {
          const name = (c.name || '').trim(); if (!name) return;
          const slug = (c.slug || name).toLowerCase().replace(/\s+/g,'-');
          const chip = document.createElement('button');
          chip.type = 'button';
          chip.className = 'chip' + (idx === 0 ? ' active' : '');
          chip.textContent = name;
          chip.addEventListener('click', () => {
            el.querySelectorAll('.chip').forEach(x => x.classList.remove('active'));
            chip.classList.add('active');
            const track = document.getElementById('cat-cards');
            const card = track?.querySelector(`[data-cat="${slug}"]`);
            if (card && track) { track.scrollTo({ left: card.offsetLeft - 12, behavior: 'smooth' }); }
          });
          el.appendChild(chip);
        });
      }

      function recalcCardImgHeight() {
        try {
          if (window.innerWidth > 640) {
            document.documentElement.style.removeProperty('--card-img-h');
            return;
          }
          const topbar = document.querySelector('.mobile-topbar');
          const right = document.querySelector('.hero-right');
          const chips = document.getElementById('cat-chips');
          const navHStr = getComputedStyle(document.documentElement).getPropertyValue('--bottom-nav-h').trim();
          const navH = parseFloat(navHStr) || 64;
          const topH = (topbar?.offsetHeight || 0);
          const rightH = (right?.offsetHeight || 0);
          const chipsH = (chips?.offsetHeight || 0);
          const extra = 34; // small breathing space
          let target = window.innerHeight - navH - (topH + rightH + chipsH + extra);
          // Reserve space for card body area (~56px)
          target -= 56;
          const min = 260, max = 520;
          target = Math.max(min, Math.min(max, target));
          document.documentElement.style.setProperty('--card-img-h', target + 'px');
        } catch (e) { /* ignore */ }
      }

      async function loadCategories() {
        try {
          const res = await fetch('/api/categories', { headers: { Accept: 'application/json' }});
          if (!res.ok) throw new Error('network');
          const data = await res.json();
          if (!Array.isArray(data)) throw new Error('bad-data');
          // Only display categories that are explicitly marked active
          const cats = data.filter(c => c && c.is_active === true).slice(0,12);
          if (cats.length === 0) throw new Error('empty');
          
          // Store categories globally
          allCategories = cats;
          console.log('Loaded categories:', cats.map(c => c.name).join(', '));
          
          // Assign categories to layers
          assignCategoriesToLayers(cats);
          
          // Build avatar UI (desktop) and card slider + chips (mobile)
          buildAvatars(cats);
          buildCards(cats);
          buildChips(cats);
          recalcCardImgHeight();
          
          // Update phone layers to show only active categories
          updatePhoneLayers();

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
          
          // Store fallback categories
          allCategories = fallback;
          console.log('Using fallback categories:', fallback.map(c => c.name).join(', '));
          
          // Assign to layers
          assignCategoriesToLayers(fallback);
          
          // Build avatars and cards + chips
          buildAvatars(fallback);
          buildCards(fallback);
          buildChips(fallback);
          recalcCardImgHeight();
          
          // Update layers
          updatePhoneLayers();
          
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
      window.addEventListener('resize', () => { recalcCardImgHeight(); }, { passive: true });
      window.addEventListener('orientationchange', () => { recalcCardImgHeight(); });
    })();

    // ========== Phone interactions + scaling ==========
    (function(){
      const phones = document.querySelectorAll('.phone, .phone2');
      phones.forEach((phone) => {
        phone.addEventListener('mouseenter', function(){
          if (window.innerWidth <= 1150) return;
          this.style.zIndex = '150';
        });
        phone.addEventListener('mouseleave', function(){
          if (window.innerWidth <= 1150) return;
          this.style.zIndex = '';
        });
        phone.addEventListener('click', function(e) {
          const ripple = document.createElement('div');
          ripple.style.position = 'absolute';
          ripple.style.borderRadius = '50%';
          ripple.style.background = 'rgba(255, 165, 0, 0.5)';
          ripple.style.width = '30px';
          ripple.style.height = '30px';
          ripple.style.left = e.offsetX + 'px';
          ripple.style.top = e.offsetY + 'px';
          ripple.style.transform = 'translate(-50%, -50%)';
          ripple.style.pointerEvents = 'none';
          ripple.style.zIndex = '1000';
          const animation = ripple.animate([
            { width: '30px', height: '30px', opacity: 1 },
            { width: '400px', height: '400px', opacity: 0 }
          ], { duration: 800, easing: 'ease-out' });
          this.appendChild(ripple);
          animation.onfinish = () => ripple.remove();
        });
      });

      // Scale phones group to fit hero-left box
      function scalePhonesGroup(){
        const wrap = document.querySelector('.phones-wrap');
        const container = document.querySelector('.hero-left');
        if (!wrap || !container) return;
        const baseW = 1000, baseH = 600;
        const targetW = container.clientWidth || window.innerWidth * 0.25;
        const targetH = container.clientHeight || window.innerHeight * 0.25;
        const s = Math.min(targetW / baseW, targetH / baseH, 1);
        wrap.style.transform = `scale(${s})`;
      }
      window.addEventListener('resize', scalePhonesGroup);
      window.addEventListener('load', scalePhonesGroup);
      scalePhonesGroup();
    })();

    // ========== Bottom nav: Pay with Toonga trigger ==========
    (function(){
      const bottomPay = document.getElementById('toongaOpenNavBottom');
      const navBar = document.querySelector('.app-bottom-nav');
      const navHome = navBar?.querySelector('[data-nav="home"]');
      const navCart = navBar?.querySelector('[data-nav="cart"]');
      const navAccount = navBar?.querySelector('[data-nav="account"]');
      const navPay = bottomPay;

      function setActive(key){
        if (!navBar) return;
        navBar.querySelectorAll('.bn-item').forEach(i=>i.classList.remove('active'));
        const el = navBar.querySelector(`[data-nav="${key}"]`);
        if (el) el.classList.add('active');
      }

      function updateActiveFromPath(){
        const p = (location.pathname || '/');
        if (p === '/' || p === '/home') return setActive('home');
        if (p.startsWith('/cart')) return setActive('cart');
        if (p.startsWith('/profile') || p.startsWith('/login') || p.startsWith('/register') || p.startsWith('/account')) return setActive('account');
        if (p.startsWith('/pay')) return setActive('pay');
      }
      updateActiveFromPath();

      if (bottomPay) {
        bottomPay.addEventListener('click', function(e){
          e.preventDefault();
          const headerBtn = document.getElementById('toongaOpenNav');
          if (headerBtn) { headerBtn.click(); setActive('pay'); return; }
          // Fallback: navigate to pay form route if available
          window.location.href = '/pay/toonga/form';
        });
      }

      // When modal opens/closes, reflect active state
      document.addEventListener('toonga:open', ()=> setActive('pay'));
      document.addEventListener('toonga:close', ()=> updateActiveFromPath());
    })();
  </script>
  <script>
    document.addEventListener('DOMContentLoaded', function(){
      const form = document.getElementById('toongaPayForm');
      if(!form) return;
      const step1 = form.querySelector('[data-step="1"]');
      const step2 = form.querySelector('[data-step="2"]');
      const confirmBtn = document.getElementById('toongaConfirm');
      const backBtn = document.getElementById('toongaBack');
      const statusEl = document.getElementById('toongaStatus') || document.getElementById('toongaResult');

      const vendorSel = document.getElementById('toongaVendor');
      const amountInp = document.getElementById('toongaAmount');
      const methodRadios = form.querySelectorAll('input[name="payment_method"]');
      const msisdnWrap = document.getElementById('toongaMsisdnWrap');
      const msisdnInp = document.getElementById('toongaMsisdn');
      const noteInp = document.getElementById('toongaNote');

      const sumVendor = document.getElementById('sumVendor');
      const sumAmount = document.getElementById('sumAmount');
      const sumMethod = document.getElementById('sumMethod');
      const sumMsisdn = document.getElementById('sumMsisdn');
      const sumMsisdnRow = document.getElementById('sumMsisdnRow');
      const sumNote = document.getElementById('sumNote');

      function currentMethod(){
        const r = Array.from(methodRadios).find(x=>x.checked);
        return r ? r.value : 'mobile_money';
      }
      function maskPhone(val){
        const d = (val||'').replace(/\D+/g,'');
        if(d.length <= 4) return d;
        return '*'.repeat(d.length-4) + d.slice(-4);
      }
      function setStep(n){
        step1.classList.toggle('toonga-hidden', n!==1);
        step2.classList.toggle('toonga-hidden', n!==2);
      }
      methodRadios.forEach(r=> r.addEventListener('change', ()=>{
        msisdnWrap.style.display = currentMethod()==='mobile_money' ? '' : 'none';
      }));
      msisdnWrap.style.display = currentMethod()==='mobile_money' ? '' : 'none';

      confirmBtn?.addEventListener('click', ()=>{
        statusEl.textContent='';
        [vendorSel, amountInp, msisdnInp].forEach(el=> el?.classList?.remove('toonga-invalid'));
        const vendorName = vendorSel.options[vendorSel.selectedIndex]?.text || '';
        const amt = parseFloat((amountInp.value||'').toString());
        const method = currentMethod();
        let invalid = false;
        if(!vendorSel.value){ invalid = true; vendorSel.classList.add('toonga-invalid'); vendorSel.focus(); statusEl.textContent='Please choose a vendor.'; }
        if(!(amt>0)){ invalid = true; amountInp.classList.add('toonga-invalid'); if(!statusEl.textContent) statusEl.textContent='Enter a valid amount.'; }
        if(method==='mobile_money'){
          const d = (msisdnInp.value||'').replace(/\D+/g,'');
          if(d.length < 8){ invalid = true; msisdnInp.classList.add('toonga-invalid'); if(!statusEl.textContent) statusEl.textContent='Enter your mobile number.'; }
        }
        if(invalid) return;
        sumVendor.textContent = vendorName;
        sumAmount.textContent = `${(+amt).toFixed(2)} {{ config('services.momo.currency', 'RWF') }}`;
        sumMethod.textContent = method==='mobile_money' ? 'Mobile Money (MoMo)' : method;
        // Show the exact mobile number the user will confirm on
        sumMsisdn.textContent = (msisdnInp.value || '').trim();
        sumMsisdnRow.style.display = method==='mobile_money' ? '' : 'none';
        sumNote.textContent = (noteInp.value||'-');
        setStep(2);
      });
      backBtn?.addEventListener('click', ()=>{ statusEl.textContent=''; setStep(1); });
    });
  </script>
  <script>
    // Enhance payment modal: show spinner and poll status until confirmed
    document.addEventListener('DOMContentLoaded', function(){
      const form = document.getElementById('toongaPayForm');
      const statusEl = document.getElementById('toongaStatus') || document.getElementById('toongaResult');
      const btn = form?.querySelector('button[type="submit"]');
      const spin = btn?.querySelector('.toonga-spinner');
      if(!form || !statusEl || !btn){ return; }

      function setLoading(on){
        if(on){ btn.setAttribute('disabled','disabled'); spin?.classList.add('spin'); }
        else { btn.removeAttribute('disabled'); spin?.classList.remove('spin'); }
      }

      async function poll(paymentId, attempts=40, intervalMs=3000){
        for(let i=0;i<attempts;i++){
          try{
            const r = await fetch(`/checkout/payments/${paymentId}`, { credentials:'same-origin', headers:{ 'Accept':'application/json' } });
            if(r.status === 401){ setLoading(false); statusEl.textContent='Session expired. Please sign in.'; return; }
            const j = await r.json();
            const status = j?.payment?.status;
            if(status === 'completed'){
              setLoading(false);
              statusEl.textContent = 'Payment confirmed. Thank you!';
              statusEl.style.color = '#c7f9cc';
              return;
            }
            if(status === 'failed'){
              setLoading(false);
              statusEl.textContent = 'Payment failed.';
              statusEl.style.color = '#fecaca';
              return;
            }
            statusEl.textContent = 'Waiting for payment confirmation...';
            statusEl.style.color = '#fef08a';
          }catch{}
          await new Promise(res=>setTimeout(res, intervalMs));
        }
        setLoading(false);
        statusEl.textContent = 'Timed out waiting for confirmation.';
        statusEl.style.color = '#fecaca';
      }

      // Show spinner immediately on submit (capture phase so it reliably fires first)
      form.addEventListener('submit', function(){
        setLoading(true);
        statusEl.textContent = 'Please confirm on your phone...';
        statusEl.style.color = '#fef08a';
      }, true);

      // Intercept the response of POST /pay/toonga to start polling by payment_id
      const _fetch = window.fetch.bind(window);
      window.fetch = async function(input, init){
        const res = await _fetch(input, init);
        try{
          const url = typeof input === 'string' ? input : input?.url || '';
          const method = (init?.method || 'GET').toUpperCase();
          if(method === 'POST' && url.includes('/pay/toonga')){
            const clone = res.clone();
            const data = await clone.json().catch(()=>null);
            if(res.status === 202 && data?.payment_id){
              statusEl.textContent = 'Please confirm on your phone...';
              statusEl.style.color = '#fef08a';
              poll(data.payment_id);
            } else if(!res.ok){
              setLoading(false);
            } else {
              setLoading(false);
            }
          }
        }catch{ setLoading(false); }
        return res;
      }

      // Submit via AJAX to stay in modal and let fetch-interceptor start polling
      form.addEventListener('submit', async (e)=>{
        e.preventDefault();
        statusEl.textContent = 'Please confirm on your phone...';
        statusEl.style.color = '#fef08a';
        const fd = new FormData(form);
        try{
          const csrf = form.querySelector('input[name="_token"]').value;
          const res = await fetch(form.action, { method:'POST', body: fd, credentials:'same-origin', headers:{ 'X-CSRF-TOKEN': csrf, 'Accept':'application/json' } });
          if(res.status === 401){ setLoading(false); window.location.href='/login'; return; }
          if(!res.ok){
            const data = await res.json().catch(()=>({}));
            throw new Error(data.error || 'Payment failed');
          }
          // For 202 Accepted, the fetch interceptor will show waiting text and poll automatically.
        }catch(err){
          setLoading(false);
          statusEl.textContent = 'Error: ' + err.message;
          statusEl.style.color = '#fecaca';
        }
      });
    });
  </script>

  <!-- Pay with Toonga floating button and modal -->
  <style>
    .toonga-fab{position:fixed;right:20px;bottom:22px;z-index:9999;display:inline-flex;align-items:center;gap:10px;padding:12px 14px;border-radius:14px;cursor:pointer;background:linear-gradient(135deg,#fbbf24,#f3b93a);color:#111;font-weight:800;border:1px solid rgba(0,0,0,.15);box-shadow:0 18px 50px rgba(0,0,0,.6), 0 0 40px rgba(243,185,58,.25)}
    .toonga-fab .logo{width:20px;height:20px;border-radius:50%;display:block;object-fit:cover;background:#000;border:1px solid rgba(0,0,0,.25)}
    .toonga-fab:hover{transform:translateY(-2px)}
    .toonga-modal{position:fixed;inset:0;display:none;align-items:center;justify-content:center;z-index:10000}
    .toonga-modal.open{display:flex}
    .toonga-modal__backdrop{position:absolute;inset:0;background:rgba(0,0,0,.65);backdrop-filter:blur(3px)}
    .toonga-modal__card{position:relative;z-index:1;width:min(560px,calc(100% - 32px));border-radius:16px;border:1px solid rgba(243,185,58,.25);background:#111315;box-shadow:0 30px 90px rgba(0,0,0,.7);padding:18px}
    .toonga-modal__head{display:flex;align-items:center;gap:10px;margin-bottom:10px}
    .toonga-modal__title{font-weight:800;background:linear-gradient(135deg,#fef3c7,#f3b93a);-webkit-background-clip:text;-webkit-text-fill-color:transparent}
    .toonga-close{margin-left:auto;background:transparent;border:0;color:#e6e6e6;font-size:18px;cursor:pointer}
    .toonga-field{margin-top:12px}
    .toonga-label{display:block;font-size:13px;color:#aeb6bd;margin-bottom:6px}
    .toonga-input,.toonga-select,.toonga-textarea{width:100%;padding:12px;border-radius:12px;border:1px solid rgba(243,185,58,.18);background:#0c0e10;color:#e9eef2;outline:none}
    .toonga-input:focus,.toonga-select:focus,.toonga-textarea:focus{border-color:rgba(243,185,58,.5);box-shadow:0 0 0 4px rgba(243,185,58,.12)}
    .toonga-actions{display:flex;gap:10px;align-items:center;margin-top:14px}
    .toonga-btn{display:inline-flex;align-items:center;gap:10px;border-radius:12px;padding:12px 16px;border:1px solid rgba(243,185,58,.25);background:linear-gradient(135deg,#fbbf24,#f3b93a);color:#111;font-weight:800;cursor:pointer}
    .toonga-btn[disabled]{opacity:.75;cursor:wait}
    .toonga-spinner{width:16px;height:16px;border:2px solid rgba(0,0,0,.25);border-top-color:#111;border-radius:50%;display:none}
    @keyframes toongaSpin{to{transform:rotate(360deg)}}
    .toonga-spinner.spin{display:inline-block;animation:toongaSpin .8s linear infinite}
    .toonga-hidden{display:none}
    .toonga-invalid{border-color:#ef4444 !important; box-shadow:0 0 0 3px rgba(239,68,68,0.15) !important}
    .toonga-helper{font-size:12px;color:#9aa3ad}
  </style>
  <button id="toongaFab" class="toonga-fab" aria-haspopup="dialog" aria-controls="toongaPayModal">
    <img class="logo" src="/image/logo.png" alt="Toonga" width="20" height="20" />
    <span>Pay with Toonga</span>
  </button>
  <div id="toongaPayModal" class="toonga-modal" role="dialog" aria-modal="true" aria-labelledby="toongaModalTitle">
    <div class="toonga-modal__backdrop" data-close></div>
    <div class="toonga-modal__card">
      <div class="toonga-modal__head">
        <img src="/image/logo.png" alt="" width="22" height="22" style="border-radius:6px">
        <div id="toongaModalTitle" class="toonga-modal__title">Pay with Toonga</div>
        <button class="toonga-close" title="Close" data-close>&times;</button>
      </div>
      <form id="toongaPayForm" action="/pay/toonga" method="post" onsubmit="return false">
        <input type="hidden" name="_token" value="{{ csrf_token() }}" />

        <!-- Step 1: details + method -->
        <div class="toonga-step" data-step="1">
          <div class="toonga-field">
            <label class="toonga-label" for="toongaVendor">Vendor</label>
            <select id="toongaVendor" name="vendor_id" class="toonga-select" required>
              <option value="" disabled selected>Loading vendorsÔÇª</option>
            </select>
          </div>
          <div class="toonga-field">
            <label class="toonga-label" for="toongaAmount">Amount ({{ config('services.momo.currency', 'RWF') }})</label>
            <input id="toongaAmount" class="toonga-input" type="number" min="100" step="1" name="amount" placeholder="e.g. 5000" required />
          </div>
          <div class="toonga-field">
            <label class="toonga-label">Payment Method</label>
            <label style="display:flex;align-items:center;gap:8px;margin-bottom:6px">
              <input type="radio" name="payment_method" value="mobile_money" checked /> Mobile Money (MoMo)
            </label>
          </div>
          <div class="toonga-field" id="toongaMsisdnWrap">
            <label class="toonga-label" for="toongaMsisdn">Mobile Number (MoMo)</label>
            <input id="toongaMsisdn" class="toonga-input" type="tel" name="msisdn" placeholder="e.g. 2507XXXXXXXX" />
          </div>
          <div class="toonga-field">
            <label class="toonga-label" for="toongaNote">Note (optional)</label>
            <textarea id="toongaNote" class="toonga-textarea" rows="3" name="note" placeholder="Add a short description"></textarea>
          </div>
          <div class="toonga-actions">
            <button type="button" id="toongaConfirm" class="toonga-btn">
              <img src="/image/logo.png" alt="" width="18" height="18" style="border-radius:4px"> Confirm
            </button>
            <span id="toongaResult" class="toonga-helper"></span>
          </div>
        </div>

        <!-- Step 2: summary + pay -->
        <div class="toonga-step toonga-hidden" data-step="2">
          <div class="toonga-field">
            <div class="toonga-label">Review and confirm</div>
            <ul id="toongaSummary" style="list-style:none;padding:0;margin:8px 0;color:#e6edf2">
              <li><strong>Vendor:</strong> <span id="sumVendor">-</span></li>
              <li><strong>Amount:</strong> <span id="sumAmount">-</span></li>
              <li><strong>Method:</strong> <span id="sumMethod">-</span></li>
              <li id="sumMsisdnRow"><strong>Mobile:</strong> <span id="sumMsisdn">-</span></li>
              <li><strong>Note:</strong> <span id="sumNote">-</span></li>
            </ul>
          </div>
          <div class="toonga-actions">
            <button type="button" id="toongaBack" class="toonga-btn" style="background:transparent;border-color:rgba(243,185,58,.25);color:#e6edf2">Back</button>
            <button type="submit" class="toonga-btn">
              <span class="toonga-spinner" aria-hidden="true"></span>
              <img src="/image/logo.png" alt="" width="18" height="18" style="border-radius:4px"> Pay
            </button>
          </div>
        </div>
        <div id="toongaStatus" class="toonga-helper" style="margin-top:10px"></div>
      </form>
    </div>
  </div>
  <script>
    (function(){
      const $ = (sel, root=document) => root.querySelector(sel);
      const $$ = (sel, root=document) => Array.from(root.querySelectorAll(sel));
      const fab = $('#toongaFab');
      const modal = $('#toongaPayModal');
      const form = $('#toongaPayForm');
      const vendorSelect = $('#toongaVendor');
      const result = $('#toongaResult');
      let loaded = false;

      function open(){ modal.classList.add('open'); fab?.setAttribute('aria-expanded','true'); if(!loaded){ loadVendors(); } }
      function close(){ modal.classList.remove('open'); fab?.setAttribute('aria-expanded','false'); }
      // Dispatch events so bottom nav can reflect active state
      function dispatch(name){ try{ document.dispatchEvent(new CustomEvent(name)); }catch(e){} }
      const origOpen = open; const origClose = close;
      open = function(){ origOpen(); dispatch('toonga:open'); };
      close = function(){ origClose(); dispatch('toonga:close'); };
      fab?.addEventListener('click', open);
      const openNav = document.getElementById('toongaOpenNav');
      openNav?.addEventListener('click', (e)=>{ e.preventDefault(); open(); });
      $$("[data-close]", modal).forEach(el=> el.addEventListener('click', close));
      document.addEventListener('keydown', (e)=>{ if(e.key==='Escape') close(); });

      async function loadVendors(){
        try{
          const res = await fetch('/api/public/vendors-simple',{headers:{'Accept':'application/json'}});
          const data = await res.json();
          const vendors = (data && (data.vendors||data)) || [];
          vendorSelect.innerHTML = '<option value="" disabled selected>Select a vendor</option>' +
            vendors.map(v=>`<option value="${v.id}">${v.name}</option>`).join('');
          loaded = true;
        }catch(err){
          vendorSelect.innerHTML = '<option value="" disabled selected>Failed to load vendors</option>';
        }
      }

      // Submit handled by spinner+poll script; avoid duplicate fetch here.
      })();
  </script>

  <!-- Footer -->
  <footer style="background: linear-gradient(180deg, #000 0%, #0a0a0a 100%); border-top: 1px solid rgba(243,185,58,0.1); padding: 60px 0 30px; margin-top: 80px;">
    <div class="container">
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 40px; margin-bottom: 40px;">
        <!-- Brand Column -->
        <div>
          <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 16px;">
            <img src="/image/logo.png" alt="Toonga" width="32" height="32" style="border-radius: 8px;">
            <span style="font-size: 20px; font-weight: 800; background: linear-gradient(135deg, #fef3c7, #f3b93a); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Toonga</span>
          </div>
          <p style="color: var(--muted-2); font-size: 14px; line-height: 1.6; margin-bottom: 20px;">
            Your gateway to an elevated lifestyle filled with flavor, rhythm, and connection. Save while spending.
          </p>
          <div style="display: flex; gap: 12px; flex-wrap: wrap;">
            <a href="#" style="width: 36px; height: 36px; border-radius: 8px; background: rgba(243,185,58,0.1); display: flex; align-items: center; justify-content: center; color: var(--accent); transition: all 0.3s;" aria-label="Facebook">
              <i class="fab fa-facebook-f"></i>
            </a>
            <a href="#" style="width: 36px; height: 36px; border-radius: 8px; background: rgba(243,185,58,0.1); display: flex; align-items: center; justify-content: center; color: var(--accent); transition: all 0.3s;" aria-label="Twitter">
              <i class="fab fa-twitter"></i>
            </a>
            <a href="#" style="width: 36px; height: 36px; border-radius: 8px; background: rgba(243,185,58,0.1); display: flex; align-items: center; justify-content: center; color: var(--accent); transition: all 0.3s;" aria-label="Instagram">
              <i class="fab fa-instagram"></i>
            </a>
            <a href="#" style="width: 36px; height: 36px; border-radius: 8px; background: rgba(243,185,58,0.1); display: flex; align-items: center; justify-content: center; color: var(--accent); transition: all 0.3s;" aria-label="LinkedIn">
              <i class="fab fa-linkedin-in"></i>
            </a>
          </div>
        </div>

        <!-- Legal -->
        <div>
          <h3 style="font-size: 16px; font-weight: 700; color: #e9eef8; margin-bottom: 16px; letter-spacing: 0.05em;">Legal</h3>
          <ul style="list-style: none; padding: 0; margin: 0;">
            <li style="margin-bottom: 10px;"><a href="/privacy" style="color: var(--muted-2); font-size: 14px; transition: color 0.3s; display: inline-block;" onmouseover="this.style.color='var(--accent)'" onmouseout="this.style.color='var(--muted-2)'">Privacy Policy</a></li>
            <li style="margin-bottom: 10px;"><a href="/terms" style="color: var(--muted-2); font-size: 14px; transition: color 0.3s; display: inline-block;" onmouseover="this.style.color='var(--accent)'" onmouseout="this.style.color='var(--muted-2)'">Terms of Service</a></li>
            <li style="margin-bottom: 10px;"><a href="/cookies" style="color: var(--muted-2); font-size: 14px; transition: color 0.3s; display: inline-block;" onmouseover="this.style.color='var(--accent)'" onmouseout="this.style.color='var(--muted-2)'">Cookie Policy</a></li>
          </ul>
        </div>

        <!-- Support -->
        <div>
          <h3 style="font-size: 16px; font-weight: 700; color: #e9eef8; margin-bottom: 16px; letter-spacing: 0.05em;">Support</h3>
          <ul style="list-style: none; padding: 0; margin: 0;">
            <li style="margin-bottom: 10px;"><a href="/about" style="color: var(--muted-2); font-size: 14px; transition: color 0.3s; display: inline-block;" onmouseover="this.style.color='var(--accent)'" onmouseout="this.style.color='var(--muted-2)'">About Us</a></li>
            <li style="margin-bottom: 10px;"><a href="/contact" style="color: var(--muted-2); font-size: 14px; transition: color 0.3s; display: inline-block;" onmouseover="this.style.color='var(--accent)'" onmouseout="this.style.color='var(--muted-2)'">Contact</a></li>
            <li style="margin-bottom: 10px;"><a href="/faq" style="color: var(--muted-2); font-size: 14px; transition: color 0.3s; display: inline-block;" onmouseover="this.style.color='var(--accent)'" onmouseout="this.style.color='var(--muted-2)'">FAQ</a></li>
            <li style="margin-bottom: 10px;"><a href="/privacy" style="color: var(--muted-2); font-size: 14px; transition: color 0.3s; display: inline-block;" onmouseover="this.style.color='var(--accent)'" onmouseout="this.style.color='var(--muted-2)'">Privacy Policy</a></li>
            <li style="margin-bottom: 10px;"><a href="/terms" style="color: var(--muted-2); font-size: 14px; transition: color 0.3s; display: inline-block;" onmouseover="this.style.color='var(--accent)'" onmouseout="this.style.color='var(--muted-2)'">Terms of Service</a></li>
          </ul>
        </div>

        <!-- Contact Info -->
        <div>
          <h3 style="font-size: 16px; font-weight: 700; color: #e9eef8; margin-bottom: 16px; letter-spacing: 0.05em;">Get in Touch</h3>
          <ul style="list-style: none; padding: 0; margin: 0;">
            <li style="margin-bottom: 12px; display: flex; align-items: center; gap: 10px; color: var(--muted-2); font-size: 14px;">
              <i class="fas fa-phone" style="color: var(--accent);"></i>
              <a href="tel:1111" style="color: var(--muted-2);" onmouseover="this.style.color='var(--accent)'" onmouseout="this.style.color='var(--muted-2)'">1111</a>
            </li>
            <li style="margin-bottom: 12px; display: flex; align-items: center; gap: 10px; color: var(--muted-2); font-size: 14px;">
              <i class="fas fa-envelope" style="color: var(--accent);"></i>
              <a href="mailto:info@toonga.com" style="color: var(--muted-2); word-break: break-all;" onmouseover="this.style.color='var(--accent)'" onmouseout="this.style.color='var(--muted-2)'">info@toonga.com</a>
            </li>
            <li style="margin-bottom: 12px; display: flex; align-items: start; gap: 10px; color: var(--muted-2); font-size: 14px;">
              <i class="fas fa-map-marker-alt" style="color: var(--accent); margin-top: 2px;"></i>
              <span>Kigali, Rwanda</span>
            </li>
          </ul>
          <div style="margin-top: 20px;">
            <p style="color: var(--muted-2); font-size: 13px; margin-bottom: 8px;">Download our app</p>
            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
              <a href="https://apps.apple.com/app/toonga" target="_blank" rel="noopener noreferrer" style="display: inline-block;">
                <img src="https://developer.apple.com/assets/elements/badges/download-on-the-app-store.svg" alt="Download on App Store" style="height: 36px; max-width: 120px;">
              </a>
              <a href="https://play.google.com/store/apps" target="_blank" rel="noopener noreferrer" style="display: inline-block;">
                <img src="https://upload.wikimedia.org/wikipedia/commons/7/78/Google_Play_Store_badge_EN.svg" alt="Get it on Google Play" style="height: 36px; max-width: 135px;">
              </a>
            </div>
          </div>
        </div>
      </div>

      <!-- Bottom Bar -->
      <div style="border-top: 1px solid rgba(243,185,58,0.08); padding-top: 24px; text-align: center;">
        <p style="color: var(--muted); font-size: 13px; margin: 0;">
          &copy; {{ date('Y') }} Toonga. All rights reserved.
        </p>
      </div>
    </div>
    
    <!-- Footer Responsive Styles -->
    <style>
      @media (max-width: 767px) {
        footer {
          padding: 40px 0 24px !important;
          margin-top: 50px !important;
        }
        footer .container > div:first-child {
          grid-template-columns: 1fr !important;
          gap: 32px !important;
          margin-bottom: 32px !important;
        }
        footer h3 {
          font-size: 15px !important;
          margin-bottom: 12px !important;
        }
        footer p, footer li, footer a {
          font-size: 13px !important;
        }
        footer .container > div:last-child {
          padding-top: 20px !important;
        }
      }
      
      @media (max-width: 479px) {
        footer {
          padding: 32px 0 20px !important;
          margin-top: 40px !important;
        }
        footer .container > div:first-child {
          gap: 28px !important;
          margin-bottom: 28px !important;
        }
      }
    </style>
  </footer>
</body>
</html>

