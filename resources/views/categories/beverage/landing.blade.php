<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Toonga Marketplace</title>
  <link rel="icon" type="image/png" href="{{ asset('image/logo.png') }}">
  <link rel="shortcut icon" type="image/png" href="{{ asset('image/logo.png') }}">
  <link rel="apple-touch-icon" href="{{ asset('image/logo.png') }}">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');

    :root{
      /* base */
      --bg: #000000;
      --bg-deep: #030305;
      --card-bg: rgba(255,255,255,0.02);
      --glass: rgba(255,255,255,0.03);

      /* accents */
      --accent: #f3b93a;
      --accent-strong: #fbbf24;
      --accent-glow: rgba(243,185,58,0.3);
      --muted: #8b93a0;
      --muted-2: #aeb6bd;
      --muted-soft: #aeb6bd;
      --focus-color: rgba(243,185,58,0.14);

      /* shadows */
      --shadow-soft: 0 8px 26px rgba(0,0,0,0.6);
      --shadow-strong: 0 18px 50px rgba(0,0,0,0.7);

      --header-h: 54px;
      --header-h-lg: 54px;
      --radius: 10px;
      --ease: cubic-bezier(.2,.9,.25,1);
      --container-w: 1100px;
      --bottom-nav-h: 64px;
      --trans: 160ms var(--ease);
      --trans-fast: 150ms var(--ease);
      --font-heading: 'Plus Jakarta Sans', 'Inter', system-ui, -apple-system, 'Segoe UI', sans-serif;
      --font-body: 'Plus Jakarta Sans', 'Inter', system-ui, -apple-system, 'Segoe UI', sans-serif;
    }

    *{
      box-sizing:border-box;
      font-family:var(--font-body);
      scrollbar-width: thin;
      scrollbar-color: #444 #0a0a0a;
    }

    html,body{
      height:100%;
      margin:0;
      background:
        radial-gradient(1200px 600px at 10% 10%, rgba(255,255,255,0.01), transparent 6%),
        radial-gradient(1000px 500px at 90% 80%, rgba(255,255,255,0.01), transparent 6%),
        linear-gradient(180deg,var(--bg), var(--bg-deep) 40%, #020204 100%);
      color:#e8eef1;
      -webkit-font-smoothing:antialiased;
      -moz-osx-font-smoothing:grayscale;
      -webkit-text-size-adjust:100%;
      overflow-x:hidden;
    }

    body{
      padding-top:var(--header-h);
      padding-bottom:var(--bottom-nav-h);
      transition:background .3s var(--ease), color .3s var(--ease);
    }

    .app-main{
      min-height:calc(100vh - var(--header-h) - var(--bottom-nav-h));
      padding-bottom:calc(var(--bottom-nav-h) + 18px);
    }

    @supports(padding:max(0px)){
      body{ padding-bottom: calc(var(--bottom-nav-h) + env(safe-area-inset-bottom)); }
    }
    @supports not (padding:max(0px)){
      body{ padding-bottom: var(--bottom-nav-h); }
    }

    a{color:inherit;text-decoration:none}
    a:hover{text-decoration:none}

    .container{
      max-width:var(--container-w);
      margin:0 auto;
      padding:0 12px;
      width:100%;
    }

    /* breakpoints */
    .md-hidden{display:block}
    .md-flex{display:none}
    @media(min-width:768px){ .md-hidden{display:none} .md-flex{display:flex} }
    .lg-flex{display:none}
    @media(min-width:1024px){ .lg-flex{display:flex} }
    @media(min-width:640px){ :root{ --header-h:var(--header-h-lg) } }

    /* mobile nav defaults (structure kept, styles overridden by Toonga mobile nav below) */
    .mobile-topbar{display:none}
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

    /* === TOONGA MOBILE BOTTOM NAV === */
    .app-bottom-nav{
      position:fixed;
      bottom:0;left:0;right:0;
      height:var(--bottom-nav-h);
      background:#000000;
      border-top:1px solid rgba(243,185,58,0.2);
      z-index:150;
      padding:env(safe-area-inset-bottom) 0 0;
      display:flex;
      align-items:center;
      justify-content:space-around;
    }

    .bn-item{
      position:relative;
      display:flex;
      flex-direction:column;
      align-items:center;
      justify-content:center;
      padding:8px;
      border-radius:8px;
      color:#8b93a0;
      font-size:10px;
      font-weight:500;
      text-decoration:none;
      transition:all .3s var(--ease);
      min-width:48px;
      gap:4px;
    }

    .ico{
      width:20px;
      height:20px;
      fill:currentColor;
    }

    .bn-label{
      font-size:10px;
      font-weight:500;
      color:inherit;
    }

    .bn-item:hover,
    .bn-item.active{
      color:var(--accent);
      background:rgba(243,185,58,0.08);
    }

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

    .cart-toast{
      position:fixed;
      top:18px;
      right:18px;
      z-index:120;
      background:rgba(20,20,20,0.92);
      border:1px solid rgba(243,185,58,0.3);
      color:#f6fbfd;
      padding:10px 14px;
      border-radius:10px;
      box-shadow:0 18px 36px rgba(0,0,0,0.55);
      font-size:13px;
      font-weight:500;
      opacity:0;
      transform:translateY(-10px);
      pointer-events:none;
      transition:opacity .25s var(--ease), transform .25s var(--ease);
    }
    .cart-toast.show{
      opacity:1;
      transform:translateY(0);
    }

    /* DESKTOP HEADER (site-header) – existing */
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

    .header .header-inner{
      display:flex;
      align-items:center;
      justify-content:space-between;
      height:100%;
      padding:0 10px;
    }

    .header .logo{
      display:flex;
      align-items:center;
      gap:8px;
      font-weight:800;
      font-size:18px;
      color:var(--accent);
      letter-spacing:.02em;
      margin-left:10px;
    }

    .header .logo img{
      width:26px;
      height:26px;
      border-radius:9px;
    }

    .header .logo-text{
      display:flex;
      flex-direction:column;
      line-height:1.1;
    }

    .header .logo-main{
      font-size:15px;
    }

    .header .logo-sub{
      font-size:10px;
      font-weight:500;
      color:var(--muted-soft);
      opacity:.9;
    }

    .header .header-actions{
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

    @media (max-width:360px){
      .header-pill{ display:none; }
    }

    .header .nav-toggle{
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
      transition:all var(--trans);
      box-shadow:0 10px 26px rgba(0,0,0,0.9);
      margin-right:10px;
    }
    .header .nav-toggle:hover{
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
      border-left:0px solid rgba(30,64,175,0.75);
      box-shadow:-30px 0 60px rgba(0,0,0,0.98);
      transform:translateX(100%);
      transition:transform var(--trans);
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
      border-bottom:1px solid rgba(30,64,175,0.7);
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

    .drawer-subtitle{
      margin-top:6px;
      font-size:11px;
      line-height:1.4;
      color:#9ca3af;
    }

    .drawer-links{
      display:flex;
      flex-direction:column;
      gap:10px;
    }

    .drawer-section-heading{
      margin:16px 2px 4px;
      font-size:11px;
      text-transform:uppercase;
      letter-spacing:.16em;
      color:#6b7280;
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
      transition:all var(--trans-fast);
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

    .drawer-mask{
      position:fixed;
      inset:0;
      background:rgba(0,0,0,0.65);
      backdrop-filter:blur(6px);
      z-index:250;
      opacity:0;
      pointer-events:none;
      transition:opacity var(--trans);
    }
    .drawer-mask.open{
      opacity:1;
      pointer-events:auto;
    }

    /* Hero */
    .hero{
      position:relative;
      min-height:calc(100vh - var(--header-h));
      overflow:hidden;
      padding:28px 0 36px;
    }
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
    .bottles{
      display:flex;
      justify-content:center;
      align-items:flex-end;
      gap:12px;
      margin:18px 0 22px;
      flex-wrap:wrap;
    }
    .bottle-hero{
      display:block;
      width:auto;
      height:120px;
      max-width:100%;
      object-fit:contain;
      filter:drop-shadow(0 14px 22px rgba(0,0,0,0.7))
    }
    @media(min-width:640px){ .bottle-hero{height:140px} }
    @media(min-width:768px){ .bottle-hero{height:180px} }
    @media(min-width:1024px){ .bottle-hero{height:240px} }

    /* products */
    .products{
      background: linear-gradient(180deg, transparent, rgba(6,6,6,0.45) 30%, rgba(3,3,3,0.85));
      padding:28px 0 56px;
      position:relative;
      z-index:2;
    }
    .products-grid{
      display:grid;
      grid-template-columns:1fr;
      gap:14px;
      align-items:center;
      width:100%;
    }
    @media(min-width:1024px){
      .products-grid{
        grid-template-columns:1fr 1fr;
        gap:20px;
      }
    }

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
    .title{
      font-family:var(--font-heading);
      font-size:19px;
      margin:0 0 8px;
      color:#f6fbfd;
      font-weight:700;
      letter-spacing:0.01em;
    }
    .desc{
      font-family:var(--font-body);
      color:#d1d6dc;
      font-size:14px;
      margin:0 0 12px;
      line-height:1.6;
    }

    .actions{
      display:flex;
      gap:8px;
      flex-wrap:wrap;
    }
    .btn-primary{
      background: linear-gradient(180deg, var(--accent), var(--accent-strong));
      color:#050505;
      padding:8px 12px;
      border-radius:8px;
      border:none;
      cursor:pointer;
      font-weight:700;
      box-shadow: 0 8px 22px rgba(243,185,58,0.12);
      font-size:13px;
      font-family:var(--font-heading);
      letter-spacing:0.01em;
    }
    .btn-primary.is-loading{
      opacity:0.65;
      pointer-events:none;
    }
    .btn-primary:hover{ transform: translateY(-2px); box-shadow: 0 14px 34px rgba(243,185,58,0.14); }
    .btn-ghost{
      background:transparent;
      border:1px solid rgba(255,255,255,0.04);
      color:var(--muted-2);
      padding:8px 12px;
      border-radius:8px;
      cursor:pointer;
      font-size:13px;
      font-family:var(--font-heading);
      letter-spacing:0.01em;
    }
    .btn-ghost:hover{ transform: translateY(-2px); background: rgba(255,255,255,0.02); color:#eef4f6; }

    /* carousel */
    .carousel{
      position:relative;
      display:flex;
      align-items:center;
      justify-content:center;
      gap:10px;
      flex-wrap:wrap;
      max-width:100%;
    }
    .nav-btn{
      width:40px;
      height:40px;
      border-radius:999px;
      background:linear-gradient(180deg,var(--accent),#e7a83a);
      display:flex;
      align-items:center;
      justify-content:center;
      cursor:pointer;
      box-shadow: 0 10px 28px rgba(0,0,0,0.6);
      transition:transform .14s var(--ease)
    }
    .nav-btn:hover{ transform: translateY(-3px) scale(1.02) }

    .gold-ring{
      width:260px;height:260px;border-radius:50%;
      background: radial-gradient(circle at 35% 35%, rgba(255,255,255,0.08), transparent 12%),
                  linear-gradient(135deg, rgba(243,185,58,0.95), rgba(191,127,22,0.9));
      display:flex;align-items:center;justify-content:center;box-shadow: inset 0 -6px 22px rgba(0,0,0,0.25), 0 20px 44px rgba(0,0,0,0.6);
      transition: transform .18s var(--ease);
      max-width:100%;
    }
    .gold-inner{
      width:220px;
      height:220px;
      border-radius:50%;
      background: linear-gradient(180deg, rgba(255,255,255,0.04), rgba(255,255,255,0.02));
      display:flex;align-items:center;justify-content:center;
      max-width:100%;
    }
    @media(min-width:1024px){
      .gold-ring{width:300px;height:300px}
      .gold-inner{width:260px;height:260px}
    }

    .product-visual img, .product-visual svg{
      max-width:100%;
      height:auto;
      width:auto;
      filter: drop-shadow(0 16px 30px rgba(0,0,0,0.6));
      border-radius:6px;
      display:block;
    }
    .product-visual img{height:140px}
    @media(min-width:640px){ .product-visual img{height:160px} }
    @media(min-width:1024px){ .product-visual img{height:230px} }

    .detail-bubble{
      position:absolute;top:-10px;left:-44px;text-align:center;transform:translateY(-2px);
      background:rgba(255,255,255,0.02);padding:6px;border-radius:8px;
      border:1px solid rgba(255,255,255,0.02);box-shadow:0 6px 14px rgba(0,0,0,0.55);font-size:12px
    }
    .detail-bubble.right{left:auto;right:-44px}

    .dots{
      position:absolute;
      bottom:-22px;
      left:50%;
      transform:translateX(-50%);
      display:flex;
      gap:6px;
      width:auto;
    }
    .dot{
      width:9px;
      height:9px;
      border-radius:50%;
      background:#394152;
      cursor:pointer;
      border:none;
      transition: transform .14s var(--ease), box-shadow .14s
    }
    .dot.active{
      width:11px;
      height:11px;
      background:var(--accent);
      box-shadow: 0 6px 18px rgba(243,185,58,0.12)
    }

    /* autoplay toggle small */
    .autoplay-toggle{
      display:inline-flex;
      align-items:center;
      gap:6px;
      padding:6px 8px;
      border-radius:8px;
      background:rgba(255,255,255,0.01);
      border:1px solid rgba(255,255,255,0.03);
      cursor:pointer;
      font-size:13px;
    }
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

    @media(max-width:640px){
      :root{
        --container-w:100%;
      }
      header.site-header{display:none;}
      .container{padding:0 14px}

      .card{
        border-radius:18px;
        padding:14px 13px;
      }

      .products{
        padding-top:16px;
      }

      .products-grid{
        gap:14px;
      }

      .carousel{
        flex-direction:row;
        flex-wrap:nowrap;
        align-items:center;
        justify-content:center;
        gap:10px;
      }

      .nav-btn{
        width:34px;
        height:34px;
      }

      .gold-ring{
        width:210px;
        height:210px;
        border-radius:999px;
      }

      .gold-inner{
        width:176px;
        height:176px;
        border-radius:999px;
      }

      .product-visual img{
        height:130px;
        border-radius:10px;
      }

      .autoplay-toggle{
        display:none !important;
      }

      .hero-inner{
        padding-top:4px;
      }

      .eyebrow{
        font-size:9px;
        letter-spacing:0.16em;
      }

      h1{
        font-size:22px;
      }
    }

    @media(min-width:641px){
      .header,
      .app-drawer,
      .drawer-mask,
      .app-bottom-nav{display:none;}
      body{padding-bottom:0;}
      .app-main{min-height:calc(100vh - var(--header-h));}
    }

    @media(max-width:480px){
      .header .header-inner{padding:4px 8px}
      .hbtn span:not(.badge){display:none}
      .products-grid{gap:12px}
      .dots{bottom:-18px}
      .nav-btn{
        width:32px;
        height:32px;
      }

      .actions{
        gap:6px;
      }
      .btn-primary{
        border-radius:999px;
      }
    }

    /* Extra small tweaks */
    @media(max-width:400px){
      .products-grid{
        gap:12px;
      }

      /* Extra shrink so arrows + circle fit perfectly on smallest phones */
      .gold-ring{
        width:185px;
        height:185px;
      }
      .gold-inner{
        width:152px;
        height:152px;
      }

      .nav-btn{
        width:30px;
        height:30px;
      }
      .actions{
        flex-direction:column;
        align-items:stretch;
      }
      .actions .btn-primary{
        flex:1;
        justify-content:center;
        display:flex;
      }

      .autoplay-toggle span{
        font-size:11px;
      }
    }

    /* ==== Dark Scrollbar ==== */
    ::-webkit-scrollbar {
      width: 10px;
      height: 10px;
    }
    ::-webkit-scrollbar-track {
      background: #0a0a0a;
    }
    ::-webkit-scrollbar-thumb {
      background: linear-gradient(180deg, #2a2a2a, #444);
      border-radius: 8px;
      border: 2px solid #0a0a0a;
    }
    ::-webkit-scrollbar-thumb:hover {
      background: linear-gradient(180deg, #3a3a3a, #555);
    }

  </style>

  @vite(['resources/js/public/category-featured.js'])
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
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
<body data-cart-count="{{ $cartCount }}">
  <div id="cart-toast" class="cart-toast" role="status" aria-live="polite"></div>

  @include('partials.site-header')

  <!-- Artistic header overrides (desktop only, mobile hides site-header) -->
  <style>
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

    .logo-wrap:hover { transform:translateY(-2px); }
    .logo-wrap:hover::before { opacity: 1; }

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

    .logo-text{display:none}
    @media(min-width:480px){.logo-text{display:block}}
    .logo-title{
      font-size:15px;
      font-weight:800;
      line-height:1.2;
      background: linear-gradient(135deg,#fef3c7,var(--accent-strong),#fde68a);
      -webkit-background-clip:text;
      -webkit-text-fill-color:transparent;
      background-clip:text;
      letter-spacing:.5px;
      filter:drop-shadow(0 0 10px var(--accent-glow));
    }
    .logo-sub{
      font-size:11px;
      opacity:.7;
      line-height:1.3;
      color:var(--muted-2);
      font-weight:500;
      letter-spacing:.3px;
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

    .hbtn::before {
      content: '';
      position: absolute;
      inset: 0;
      background: linear-gradient(135deg,var(--accent-glow),transparent);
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

    .hbtn:hover::before { opacity: 0.3; }
    .hbtn:active { transform: translateY(-1px); }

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
      background: linear-gradient(180deg,var(--accent),var(--accent-strong));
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

    @media(max-width:640px){
      header.site-header{display:none;} /* desktop header hidden on mobile */
    }
  </style>

  <!-- MOBILE HEADER + DRAWER (from sample, only used on mobile) -->
  <header class="header">
    <div class="header-inner">
      <div class="logo">
        <img src="{{ asset('image/logo.png') }}" alt="Toonga">
        <div class="logo-text">
          <span class="logo-main">Toonga</span>
          <div class="logo-sub">Marketplace</div>
        </div>
      </div>
      <div class="header-actions">
        <button class="nav-toggle" aria-label="Menu">
          <i class="fas fa-bars"></i>
        </button>
      </div>
    </div>
  </header>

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

        @guest
          <a class="drawer-link" href="/login">
            <div class="drawer-icon-wrap">
              <i class="fas fa-user"></i>
            </div>
            <div class="drawer-text-block">
              <div class="drawer-link-title">Sign in</div>
              <div class="drawer-link-caption">Track orders, cashback & rewards</div>
            </div>
          </a>
        @else
          <a class="drawer-link" href="/account">
            <div class="drawer-icon-wrap">
              <i class="fas fa-user"></i>
            </div>
            <div class="drawer-text-block">
              <div class="drawer-link-title">Account</div>
              <div class="drawer-link-caption">Profile, orders & savings</div>
            </div>
          </a>

          <form method="POST" action="{{ route('logout') }}" style="margin:0;">
            @csrf
            <button type="submit" class="drawer-link" style="width:100%;border:0;cursor:pointer;text-align:left;background:#020617;">
              <div class="drawer-icon-wrap">
                <i class="fas fa-sign-out-alt"></i>
              </div>
              <div class="drawer-text-block">
                <div class="drawer-link-title">Logout</div>
                <div class="drawer-link-caption">Sign out of your account</div>
              </div>
            </button>
          </form>
        @endguest

        <!-- CATEGORIES FROM ACTIVE PRODUCTS -->
        @if(!empty($categories) && count($categories))
          <div class="drawer-section-heading">Shop by category</div>

          @foreach($categories as $cat)
            @php
              $slug = strtolower($cat->slug);
              if ($slug === 'night-life') $slug = 'nightlife';

              $icon = 'fa-tag';
              $caption = 'Shop ' . strtolower($cat->name) . ' with cashback';

              switch ($slug) {
                case 'nightlife':
                  $icon = 'fa-martini-glass';
                  $caption = 'Concerts, parties & nightlife tickets';
                  break;
                case 'travel':
                  $icon = 'fa-plane-departure';
                  $caption = 'Trips, stays & getaways';
                  break;
                case 'electronics':
                  $icon = 'fa-bolt';
                  $caption = 'Phones, TVs & smart devices';
                  break;
                case 'cars':
                  $icon = 'fa-car-side';
                  $caption = 'Cars, rides & mobility deals';
                  break;
                case 'housing':
                  $icon = 'fa-building';
                  $caption = 'Apartments, homes & stays';
                  break;
                case 'beverage':
                  $icon = 'fa-wine-glass';
                  $caption = 'Wine & spirits, curated for you';
                  break;
              }

              $href = $slug === 'nightlife'
                ? '/reels'
                : '/categories/' . $slug;
            @endphp

            <a class="drawer-link" href="{{ $href }}">
              <div class="drawer-icon-wrap">
                <i class="fas {{ $icon }}"></i>
              </div>
              <div class="drawer-text-block">
                <div class="drawer-link-title">{{ $cat->name }}</div>
                <div class="drawer-link-caption">{{ $caption }}</div>
              </div>
            </a>
          @endforeach
        @endif
      </nav>
    </div>
  </aside>

  <main class="hero">
    <div class="hero-inner container">
      <div style="text-align:center;max-width:820px;margin:0 auto">
        <div class="eyebrow">THE EXPERIENCE OF GENERATION</div>
        <h1><span>IN EACH </span><span class="accent">BOTTLE</span></h1>
      </div>

      <!-- products -->
      <section id="products" class="products" aria-labelledby="products-heading" style="margin-top:18px">
        <div class="container" style="padding:0">
          <div style="text-align:center;margin-bottom:8px">
            <h2 id="products-heading" style="margin:0;font-weight:300;font-size:22px">
              <span style="color:var(--accent);font-weight:700">PREMIUM </span>
              <span style="color:#eef4f6">Products</span>
            </h2>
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
                      <svg id="autoplay-icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path d="M5 3v18l15-9L5 3z" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                      </svg>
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
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                  </svg>
                </button>

                <div style="position:relative;display:flex;align-items:center;justify-content:center;margin:0 10px;flex-direction:column;max-width:100%">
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
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                  </svg>
                </button>

                <div class="dots" id="bev-dots" role="tablist" aria-label="Products"></div>
              </div>
            </div>
          </div>
        </div>
      </section>
    </div>
  </main>

  <!-- MOBILE BOTTOM NAV (from sample) -->
  <nav class="app-bottom-nav" role="navigation" aria-label="App Navigation">
    <a href="/" class="bn-item active" data-nav="home" aria-label="Home">
      <svg class="ico" viewBox="0 0 24 24" fill="currentColor">
        <path d="M12 3l9 8h-3v9h-5v-6H11v6H6v-9H3l9-8z"/>
      </svg>
      <span class="bn-label">Home</span>
    </a>

    <a href="#" id="toongaOpenNavBottom" class="bn-item" data-nav="pay" aria-label="Pay with Toonga">
      <img src="/image/logo.png" alt="Toonga" class="ico" style="border-radius:6px"/>
      <span class="bn-label">Pay</span>
    </a>

    <a href="{{ route('cart.index') }}" class="bn-item" data-nav="cart" aria-label="Cart">
      <svg class="ico" viewBox="0 0 24 24" fill="currentColor">
        <path d="M7 18c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zm10 0c-1.1 0-1.99.9-1.99 2S15.9 22 17 22s2-.9 2-2-.9-2-2-2zM7.17 14h9.66c.75 0 1.41-.41 1.75-1.03l3.58-6.49A1 1 0 0018.89 5H6.21l-.94-2H2v2h2l3.6 7.59-1.35 2.44A2 2 0 006 17h12v-2H7.42a.25.25 0 01-.25-.25c0-.04.01-.08.03-.11L7.17 14z"/>
      </svg>
      @if(($cartCount ?? 0) > 0)
        <span class="bn-count" aria-hidden="true">{{ min($cartCount, 99) }}</span>
      @endif
      <span class="bn-label">Cart</span>
    </a>

    @guest
      <a href="/login" class="bn-item" data-nav="account" aria-label="Account">
        <svg class="ico" viewBox="0 0 24 24" fill="currentColor">
          <path d="M12 12c2.76 0 5-2.24 5-5S14.76 2 12 2 7 4.24 7 7s2.24 5 5 5zm0 2c-3.31 0-10 1.66-10 5v3h20v-3c0-3.34-6.69-5-10-5z"/>
        </svg>
        <span class="bn-label">Account</span>
      </a>
    @else
      <a href="/account" class="bn-item" data-nav="account" aria-label="Account">
        <svg class="ico" viewBox="0 0 24 24" fill="currentColor">
          <path d="M12 12c2.76 0 5-2.24 5-5S14.76 2 12 2 7 4.24 7 7s2.24 5 5 5zm0 2c-3.31 0-10 1.66-10 5v3h20v-3c0-3.34-6.69-5-10-5z"/>
        </svg>
        <span class="bn-label">Account</span>
      </a>
    @endguest
  </nav>

  <!-- templates for product visuals (SVGS) -->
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
      // product data (prefer DB-configured featured items; fallback to defaults)
      @php
        $mapped = collect($featured ?? [])->values()->map(function($item, $i) use ($category) {
            $p = $item->product ?? null;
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
        elVisual.innerHTML = '';
        if(product.image){
          const img = new Image();
          img.alt = product.name;
          img.onload = () => {
            elVisual.innerHTML = '';
            elVisual.appendChild(img);
          };
          img.onerror = () => {
            const tpl = document.getElementById(product.templateId);
            if(tpl){ elVisual.appendChild(tpl.content.cloneNode(true)); }
          };
          img.src = product.image;
          return;
        }
        const tpl = document.getElementById(product.templateId);
        if(tpl){ elVisual.appendChild(tpl.content.cloneNode(true)); }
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

      // Direct add-to-cart from Buy button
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
              const qty = qtyInput ? (parseInt(qtyInput.value || '1', 10) || 1) : 1;
              pidInput.value = String(pid);
              if (qtyInput) qtyInput.value = String(qty);

              const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
              if (!csrf || !window.fetch) {
                addForm.submit();
                return;
              }

              const formData = new FormData();
              formData.append('_token', csrf);
              formData.append('product_id', String(pid));
              formData.append('quantity', String(qty));

              buyBtn.disabled = true;
              buyBtn.classList.add('is-loading');

              fetch(addForm.getAttribute('action') || '/cart/add', {
                method: 'POST',
                headers: {
                  'X-Requested-With': 'XMLHttpRequest',
                  'Accept': 'application/json'
                },
                body: formData,
              }).then(async (res) => {
                if (!res.ok) throw new Error('Request failed');
                let data = {};
                const type = res.headers.get('content-type') || '';
                if (type.includes('application/json')) {
                  data = await res.json();
                }
                const nextCount = (typeof data.cart_count !== 'undefined')
                  ? Number(data.cart_count)
                  : Number(document.body.dataset.cartCount || 0) + qty;
                updateCartBadges(nextCount);
                showCartToast(data.message || 'Added to cart.');
              }).catch(() => {
                addForm.submit();
              }).finally(() => {
                buyBtn.disabled = false;
                buyBtn.classList.remove('is-loading');
              });
            } catch(_) { /* noop */ }
          });
        }
      })();

      // Explore more products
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

      window.products = products;
      window.buildDots = buildDots;
      window.updateUI = updateUI;
      window.currentIndex = currentIndex;
      window.__toonga = { setIndex, startAutoplay, stopAutoplay, products };
    })();
  </script>

  <!-- auth dropdown for guest -->
  <script>
    (function(){
      function makeAuthDropdown(){
        const header = document.querySelector('header.site-header');
        if(!header) return;
        const guestLink = header.querySelector('a.hbtn[href="/login"]');
        if(!guestLink) return;

        const dd = document.createElement('div');
        dd.id = 'auth-dropdown';
        dd.className = 'dropdown';
        dd.setAttribute('data-dropdown', '');

        const btn = document.createElement('button');
        btn.id = 'auth-toggle';
        btn.className = 'hbtn';
        btn.setAttribute('aria-haspopup', 'menu');
        btn.setAttribute('aria-expanded', 'false');
        btn.title = 'Sign In';
        btn.innerHTML = guestLink.innerHTML + ' <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M6 9l6 6 6-6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>';

        const panel = document.createElement('div');
        panel.className = 'dropdown-panel';
        panel.style.minWidth = '200px';
        panel.innerHTML = `
          <div class="dropdown-head">
            <div class="dropdown-head-title">Account</div>
            <div class="dropdown-muted">Sign in or create account</div>
          </div>
          <div style="padding:6px">
            <a class="dropdown-item" href="/login">Sign In</a>
            <a class="dropdown-item" href="/register">Create Account</a>
          </div>`;

        dd.appendChild(btn);
        dd.appendChild(panel);
        guestLink.replaceWith(dd);

        btn.addEventListener('click', function(e){
          e.stopPropagation();
          const open = dd.classList.toggle('open');
          btn.setAttribute('aria-expanded', String(open));
        });

        document.addEventListener('click', function(e){
          if(!dd.contains(e.target)){
            if(dd.classList.contains('open')){
              dd.classList.remove('open');
              btn.setAttribute('aria-expanded', 'false');
            }
          }
        });
        document.addEventListener('keydown', function(e){
          if(e.key === 'Escape'){
            dd.classList.remove('open');
            btn.setAttribute('aria-expanded', 'false');
          }
        });
      }

      if(document.readyState === 'loading') document.addEventListener('DOMContentLoaded', makeAuthDropdown);
      else makeAuthDropdown();
    })();
  </script>

  <!-- user dropdown handler -->
  <script>
    (function(){
      function addUserDropdownHandler(){
        const userToggle = document.getElementById('user-toggle');
        const userDropdown = document.getElementById('user-dropdown');
        if(!userToggle || !userDropdown) return;

        userToggle.addEventListener('click', function(e){
          e.stopPropagation();
          const willOpen = !userDropdown.classList.contains('open');
          userDropdown.classList.toggle('open', willOpen);
          userToggle.setAttribute('aria-expanded', String(willOpen));
          const panel = userDropdown.querySelector('.dropdown-panel');
          if(panel) panel.setAttribute('aria-hidden', String(!willOpen));
        });
      }

      if(document.readyState === 'loading') document.addEventListener('DOMContentLoaded', addUserDropdownHandler);
      else addUserDropdownHandler();
    })();
  </script>

  <!-- MOBILE HEADER / DRAWER / PAY BTN JS from sample (trimmed to only those features) -->
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const drawer = document.getElementById('appDrawer');
      const drawerMask = document.getElementById('drawerMask');
      const headerToggle = document.querySelector('.nav-toggle');
      const payBtn = document.getElementById('toongaOpenNavBottom');

      function openDrawer() {
        if (!drawer || !drawerMask) return;
        drawer.classList.add('open');
        drawer.setAttribute('aria-hidden', 'false');
        drawerMask.classList.add('open');
      }

      function closeDrawer() {
        if (!drawer || !drawerMask) return;
        drawer.classList.remove('open');
        drawer.setAttribute('aria-hidden', 'true');
        drawerMask.classList.remove('open');
      }

      if (headerToggle) {
        headerToggle.addEventListener('click', function () {
          if (drawer && drawer.classList.contains('open')) closeDrawer();
          else openDrawer();
        });
      }

      if (drawerMask) {
        drawerMask.addEventListener('click', closeDrawer);
      }

      if (payBtn) {
        payBtn.addEventListener('click', function (e) {
          e.preventDefault();
          const fab = document.getElementById('toongaFab');
          const headerBtn = document.getElementById('toongaOpenNav');
          if (fab) { fab.click(); return; }
          if (headerBtn) { headerBtn.click(); return; }
          window.location.href = '/pay/toonga/form';
        });
      }
    });
  </script>

  <form id="cart-add-form" method="POST" action="/cart/add" style="display:none">
    @csrf
    <input type="hidden" name="product_id" id="cart-product-id" />
    <input type="hidden" name="quantity" id="cart-quantity" value="1" />
    <input type="hidden" name="_redirect" value="{{ request()->path() }}" />
  </form>

</body>
</html>
