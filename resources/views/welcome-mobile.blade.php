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
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  @php
    $landingLayerDefaults = [
      'beverage' => asset('image/layerBeverage.png'),
      'travel' => asset('image/layerTravel.png'),
      'cars' => asset('image/layerCars.png'),
      'housing' => asset('image/layerHousing.png'),
      'nightlife' => asset('image/layerNightlife.png'),
      'electronics' => asset('image/layerElectronics.png'),
    ];
    $landingLayerSettings = [
      'beverage' => \App\Models\Setting::get('landing_flame_beverage'),
      'travel' => \App\Models\Setting::get('landing_flame_travel'),
      'cars' => \App\Models\Setting::get('landing_flame_cars'),
      'housing' => \App\Models\Setting::get('landing_flame_housing'),
      'nightlife' => \App\Models\Setting::get('landing_flame_nightlife'),
      'electronics' => \App\Models\Setting::get('landing_flame_electronics'),
    ];
    $landingLayerImages = [];
    foreach ($landingLayerDefaults as $key => $fallback) {
      $settingValue = $landingLayerSettings[$key] ?? null;
      $landingLayerImages[$key] = $settingValue ? asset('storage/' . $settingValue) : $fallback;
    }
  @endphp

  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

    :root{
      --bg: #000000;
      --bg-elevated: #000000;
      --bg-deep: #000000;
      --glass: rgba(255,255,255,0.04);
      --glass-soft: rgba(255,255,255,0.02);
      --accent: #f3b93a;
      --accent-strong: #fbbf24;
      --accent-glow: rgba(243,185,58,0.38);
      --muted: #8b93a0;
      --muted-soft: #aeb6bd;
      --error: #f87171;

      --focus-color: rgba(243,185,58,0.14);
      --shadow-soft: 0 14px 40px rgba(0,0,0,0.75);
      --shadow-strong: 0 22px 55px rgba(0,0,0,0.9);

      --header-h: 54px;
      --radius-sm: 12px;
      --radius-md: 18px;
      --radius-lg: 22px;
      --radius-pill: 999px;
      --container-w: 520px;
      --bottom-nav-h: 64px;

      --ease: cubic-bezier(.21,.96,.35,1);
      --trans-fast: 150ms var(--ease);
      --trans: 220ms var(--ease);
      --trans-slow: 360ms var(--ease);
    }

    *{
      box-sizing:border-box;
      margin:0;
      padding:0;
      font-family:'Plus Jakarta Sans', 'Inter', system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
    }

    html,body{
      height:100%;
      width:100%;
      background:#000000;
      color:#e8eef1;
      overflow-x:hidden;
      -webkit-font-smoothing:antialiased;
      -moz-osx-font-smoothing:grayscale;
      -webkit-text-size-adjust:100%;
    }

    body{
      padding-top:var(--header-h);
      background:#000000;
      transition:background .3s var(--ease), color .3s var(--ease);
    }

    .app-main{
      min-height:calc(100vh - var(--header-h) - var(--bottom-nav-h));
      padding-bottom:0;
    }

    @supports(padding:max(0px)){
      body{ padding-bottom: 0; }
    }
    @supports not (padding:max(0px)){
      body{ padding-bottom: 0; }
    }

    a{ color:inherit; text-decoration:none; }
    a:hover{ text-decoration:none; }

    .container{
      max-width:var(--container-w);
      width:100%;
      margin:0 auto;
      padding:10px 14px 14px;
    }

    .section-title-row{
      display:flex;
      align-items:center;
      justify-content:space-between;
      margin:0 2px 6px;
      gap:10px;
    }

    .section-title{
      font-size:15px;
      font-weight:700;
      letter-spacing:.04em;
      text-transform:uppercase;
      color:#e5edf5;
    }

    .section-link{
      font-size:11px;
      color:var(--muted-soft);
      display:inline-flex;
      align-items:center;
      gap:4px;
      padding:6px 10px;
      border-radius:999px;
      background:#000000;
      border:1px solid rgba(148,163,184,0.25);
      box-shadow:0 8px 18px rgba(0,0,0,0.7);
      white-space:nowrap;
    }
    .section-link i{ font-size:9px; }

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
      transition:all var(--trans);
    }

    .logo img,
    .logo svg{
      width:26px;
      height:26px;
      border-radius:9px;
      flex-shrink:0;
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
      color:var(--muted-soft);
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
      background:radial-gradient(circle at 0 0, rgba(243,185,58,0.4), transparent 55%), #000000;
      border:1px solid rgba(243,185,58,0.45);
      color:#fefce8;
      box-shadow:0 12px 30px rgba(0,0,0,0.85), 0 0 25px rgba(243,185,58,0.35);
      white-space:nowrap;
    }
    .header-pill i{ font-size:9px; }

    @media (max-width:360px){
      .header-pill{ display:none; }
      .logo-text{ display:none; }
      .logo img, .logo svg{ width:28px; height:28px; }
      .showcase-container{ height:200px; max-height:55vh; }
      .card-cta{ font-size:11px; padding:10px 16px; gap:6px; }
      .layer-title{ font-size:18px; }
      .bn-label{ font-size:9px; }
      .bn-item{ min-width:42px; padding:6px; }
      .layer-nav-btn{ width:36px; height:36px; font-size:12px; }

      .footer-grid{ grid-template-columns:1fr; text-align:center; }
      .footer-section-title{ text-align:center; }
      .footer-links{ align-items:center; }
      .footer-link{ justify-content:center; }
    }

    @media (min-width:361px) and (max-width:400px){
      .showcase-container{ height:220px; }
      .layer-title{ font-size:19px; }
    }

    @media (min-width:600px){
      .container{
        padding-inline:20px;
        padding-top:14px;
        padding-bottom:14px;
      }
      .footer-grid{ 
        grid-template-columns: 1fr 1fr 1fr;
        max-width:800px;
        margin-left:auto;
        margin-right:auto;
      }
      .footer-section-full{ grid-column:1 / -1; }
      .showcase-container{ height:280px; max-height:50vh; }
      .scroll-row{
        margin-bottom:10px;
      }
      .trend-card{ min-width:180px; max-width:200px; }
      .card-cta{ padding:13px 22px; font-size:13px; }
    }

    @media (min-width:768px){
      :root{ --header-h: 60px; --bottom-nav-h: 70px; }\n      .logo-main{ font-size:16px; }
      .logo-sub{ font-size:11px; }
      .showcase-container{ height:320px; }
      .layer-title{ font-size:22px; }
      .bn-item{ min-width:52px; padding:10px; }
      .bn-label{ font-size:11px; }
      .ico{ width:22px; height:22px; }
      .bn-item img{ width:26px; height:26px; }
    }

    @media (orientation:landscape) and (max-height:500px){
      .showcase-container{ height:180px; max-height:40vh; }
      .card-cta{ padding:8px 14px; font-size:10px; }
      .layer-title{ font-size:16px; }
      .layer-nav-btn{ width:36px; height:36px; }
    }

    @media (hover:none) and (pointer:coarse){
      .bn-item:hover{ transform:none; }
      .bn-item:active{ transform:translateY(0) scale(0.95); }
    }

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
      transition:all var(--trans);
      box-shadow:0 10px 26px rgba(0,0,0,0.9);
    }
    .nav-toggle:hover{
      background:#000000;
      border-color:rgba(243,185,58,0.75);
      color:var(--accent);
      transform:translateY(-1px);
    }

    /* TOP SHELL */
    .top-shell{
      padding-top:2px;
      padding-bottom:2px;
    }

    .search-shell{
      padding:2px 2px 0;
      margin-bottom:6px;
    }

    /* Quick vibes card (replaces search) */
    .search-card{
      display:flex;
      flex-direction:column;
      gap:8px;
      padding:10px 12px;
      border-radius:var(--radius-md);
      background:#000000;
      border:1px solid rgba(148,163,184,0.45);
      box-shadow:0 16px 40px rgba(0,0,0,0.85);
    }

    .mood-header{
      display:flex;
      align-items:center;
      gap:10px;
    }

    .mood-icon{
      width:26px;
      height:26px;
      border-radius:50%;
      display:flex;
      align-items:center;
      justify-content:center;
      background:#000000;
      border:1px solid rgba(243,185,58,0.55);
      color:var(--accent);
      font-size:12px;
      flex-shrink:0;
      box-shadow:0 0 14px rgba(243,185,58,0.4);
    }

    .mood-text{
      display:flex;
      flex-direction:column;
      gap:2px;
      min-width:0;
    }

    .mood-eyebrow{
      font-size:10px;
      text-transform:uppercase;
      letter-spacing:.16em;
      color:var(--muted-soft);
    }

    .mood-title{
      font-size:13px;
      font-weight:600;
      color:#f9fafb;
      white-space:nowrap;
      overflow:hidden;
      text-overflow:ellipsis;
    }

    .mood-pills-wrap{
      display:flex;
      align-items:center;
      gap:6px;
      margin-left:36px; /* indent under icon */
      overflow-x:auto;
      padding-bottom:2px;
      -webkit-overflow-scrolling:touch;
      scrollbar-width:none;
    }
    .mood-pills-wrap::-webkit-scrollbar{ display:none; }

    .mood-pill{
      display:inline-flex;
      align-items:center;
      justify-content:center;
      padding:6px 10px;
      border-radius:999px;
      font-size:11px;
      font-weight:500;
      background:#000000;
      border:1px solid rgba(55,65,81,0.9);
      color:#e5e7eb;
      white-space:nowrap;
      box-shadow:0 6px 14px rgba(0,0,0,0.8);
      flex-shrink:0;
      transition:all var(--trans-fast);
    }

    .mood-pill i{
      font-size:10px;
      margin-right:4px;
      color:var(--accent);
    }

    .mood-pill:hover{
      background:#000000;
      border-color:#6b7280;
      color:#f9fafb;
      transform:translateY(-1px);
      box-shadow:0 10px 20px rgba(0,0,0,0.95);
    }

    .mood-pill:active{
      transform:translateY(0) scale(0.98);
      transition:all 0.1s ease;
    }

    .mood-pill--primary{
      border-color:rgba(243,185,58,0.85);
    }

    .top-shell-pill-row{
      margin-top:6px;
      display:flex;
      justify-content:flex-start;
    }

    /* HERO / SHOWCASE */
    .hero{
      padding:4px 0 10px;
    }

    .hero-copy{
      padding:0 4px;
      text-align:left;
      margin-bottom:8px;
    }

    .eyebrow-chip{
      display:inline-flex;
      align-items:center;
      gap:5px;
      letter-spacing:0.26em;
      color:var(--accent);
      font-weight:700;
      font-size:9px;
      margin-bottom:6px;
      text-transform:uppercase;
      text-shadow:0 0 14px var(--accent-glow);
      opacity:.96;
    }

    .eyebrow-dot{
      width:7px;
      height:7px;
      border-radius:50%;
      background:var(--accent-strong);
      box-shadow:0 0 12px rgba(251,191,36,0.95);
    }

    .layer-title{
      font-size:20px;
      font-weight:800;
      line-height:1.22;
      margin-bottom:3px;
      background:linear-gradient(135deg, #fef3c7, var(--accent-strong), #fde68a);
      -webkit-background-clip:text;
      -webkit-text-fill-color:transparent;
      background-clip:text;
      text-shadow:0 3px 10px rgba(0,0,0,0.6);
    }

    .layer-subtitle{
      font-size:12px;
      color:var(--muted-soft);
      font-weight:500;
    }

    .mobile-layered-showcase{
      margin-top:8px;
      margin-bottom:12px;
      padding:0 4px;
      perspective:1200px;
    }

    .showcase-container{
      position:relative;
      height:250px;
      max-height:60vh;
      background:linear-gradient(135deg, #000000 0%, #0a0a0a 100%);
      border-radius:var(--radius-lg);
      overflow:hidden;
      border:1px solid rgba(243,185,58,0.35);
      user-select:none;
      box-shadow:
        0 20px 60px rgba(0,0,0,0.95),
        0 0 40px rgba(243,185,58,0.12),
        inset 0 1px 0 rgba(255,255,255,0.05);
      transition:all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
      will-change:transform, box-shadow;
      transform-style:preserve-3d;
    }

    .showcase-container:active{
      transform:scale(0.96) translateY(2px);
      box-shadow:
        0 10px 30px rgba(0,0,0,0.9),
        0 0 20px rgba(243,185,58,0.08);
    }

    .showcase-container.sliding-left{
      animation:containerSlideLeft 0.65s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .showcase-container.sliding-right{
      animation:containerSlideRight 0.65s cubic-bezier(0.16, 1, 0.3, 1);
    }

    @keyframes containerSlideLeft {
      0% { 
        transform:translateX(0) rotateY(0deg) scale(1);
      }
      25% { 
        transform:translateX(-15px) rotateY(-3deg) scale(0.97);
        box-shadow:
          -10px 20px 50px rgba(0,0,0,0.9),
          0 0 35px rgba(243,185,58,0.18);
      }
      100% { 
        transform:translateX(0) rotateY(0deg) scale(1);
      }
    }

    @keyframes containerSlideRight {
      0% { 
        transform:translateX(0) rotateY(0deg) scale(1);
      }
      25% { 
        transform:translateX(15px) rotateY(3deg) scale(0.97);
        box-shadow:
          10px 20px 50px rgba(0,0,0,0.9),
          0 0 35px rgba(243,185,58,0.18);
      }
      100% { 
        transform:translateX(0) rotateY(0deg) scale(1);
      }
    }

    @keyframes slideInFromRight {
      0% {
        opacity:0;
        transform:translateX(120%) translateZ(-100px) scale(0.85) rotateY(-12deg);
        filter:blur(8px) brightness(0.7);
      }
      60% {
        opacity:0.95;
        transform:translateX(-3%) translateZ(0) scale(1.02) rotateY(1deg);
        filter:blur(0px) brightness(1.05);
      }
      100% {
        opacity:1;
        transform:translateX(0) translateZ(0) scale(1) rotateY(0deg);
        filter:blur(0px) brightness(1);
      }
    }

    @keyframes slideInFromLeft {
      0% {
        opacity:0;
        transform:translateX(-120%) translateZ(-100px) scale(0.85) rotateY(12deg);
        filter:blur(8px) brightness(0.7);
      }
      60% {
        opacity:0.95;
        transform:translateX(3%) translateZ(0) scale(1.02) rotateY(-1deg);
        filter:blur(0px) brightness(1.05);
      }
      100% {
        opacity:1;
        transform:translateX(0) translateZ(0) scale(1) rotateY(0deg);
        filter:blur(0px) brightness(1);
      }
    }

    @keyframes slideOutToLeft {
      0% {
        opacity:1;
        transform:translateX(0) translateZ(0) scale(1) rotateY(0deg);
        filter:blur(0px) brightness(1);
      }
      100% {
        opacity:0;
        transform:translateX(-120%) translateZ(-100px) scale(0.85) rotateY(12deg);
        filter:blur(8px) brightness(0.7);
      }
    }

    @keyframes slideOutToRight {
      0% {
        opacity:1;
        transform:translateX(0) translateZ(0) scale(1) rotateY(0deg);
        filter:blur(0px) brightness(1);
      }
      100% {
        opacity:0;
        transform:translateX(120%) translateZ(-100px) scale(0.85) rotateY(-12deg);
        filter:blur(8px) brightness(0.7);
      }
    }

    .layer-nav-btn{
      position:absolute;
      top:50%;
      transform:translateY(-50%) translateZ(50px);
      width:42px;
      height:42px;
      background:linear-gradient(135deg, rgba(243,185,58,0.15), rgba(0,0,0,0.8));
      backdrop-filter:blur(20px) saturate(180%);
      -webkit-backdrop-filter:blur(20px) saturate(180%);
      border:1.5px solid rgba(243,185,58,0.5);
      border-radius:999px;
      color:#fef3c7;
      cursor:pointer;
      display:flex;
      align-items:center;
      justify-content:center;
      font-size:14px;
      z-index:10;
      transition:all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
      box-shadow:
        0 8px 32px rgba(0,0,0,0.85),
        0 0 24px rgba(243,185,58,0.25),
        inset 0 1px 0 rgba(255,255,255,0.1);
    }

    .layer-nav-btn:hover{
      background:linear-gradient(135deg, rgba(243,185,58,0.35), rgba(243,185,58,0.15));
      backdrop-filter:blur(25px) saturate(200%);
      -webkit-backdrop-filter:blur(25px) saturate(200%);
      border-color:rgba(243,185,58,0.9);
      color:var(--accent-strong);
      transform:translateY(-50%) scale(1.15) translateZ(60px);
      box-shadow:
        0 12px 40px rgba(0,0,0,0.95),
        0 0 40px rgba(243,185,58,0.5),
        inset 0 2px 0 rgba(255,255,255,0.2);
    }

    .layer-nav-btn:active{
      transform:translateY(-50%) scale(0.95) translateZ(40px);
      transition:all 0.15s cubic-bezier(0.4, 0, 0.2, 1);
      box-shadow:
        0 4px 16px rgba(0,0,0,0.8),
        0 0 16px rgba(243,185,58,0.3);
    }

    .layer-nav-btn i{
      transition:transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
      filter:drop-shadow(0 2px 4px rgba(0,0,0,0.5));
    }

    .layer-nav-btn:hover i{
      transform:scale(1.25) rotate(0deg);
      filter:drop-shadow(0 3px 6px rgba(243,185,58,0.6));
    }

    .layer-nav-btn:active i{
      transform:scale(1.1);
    }

    .nav-left{ left:9px; }
    .nav-right{ right:9px; }

    .layer-image{
      position:absolute;
      inset:-2px;
      width:calc(100% + 4px);
      height:calc(100% + 4px);
      object-fit:cover;
      object-position:center;
      opacity:1;
      transition:all 0.6s cubic-bezier(0.16, 1, 0.3, 1);
      transform-origin:center center;
      will-change:transform, opacity, filter;
      display:block;
      margin:0;
      padding:0;
      border:none;
      transform-style:preserve-3d;
      backface-visibility:hidden;
    }

    .layer-image.sliding-out-left{
      animation:slideOutToLeft 0.5s cubic-bezier(0.76, 0, 0.24, 1) forwards;
    }

    .layer-image.sliding-out-right{
      animation:slideOutToRight 0.5s cubic-bezier(0.76, 0, 0.24, 1) forwards;
    }

    .layer-image.sliding-in-left{
      animation:slideInFromLeft 0.7s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }

    .layer-image.sliding-in-right{
      animation:slideInFromRight 0.7s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }

    .showcase-container:hover .layer-image{
      transform:scale(1.12) translateZ(20px);
      filter:brightness(1.15) contrast(1.05) saturate(1.1);
    }

    .showcase-container:active .layer-image{
      transform:scale(0.98);
      filter:brightness(0.95);
    }

    .layer-overlay{
      position:absolute;
      inset:0;
      background:linear-gradient(160deg, rgba(0,0,0,0.0) 0%, rgba(0,0,0,0.5) 60%, rgba(0,0,0,0.9) 100%);
      display:flex;
      justify-content:flex-end;
      align-items:flex-end;
      padding:16px 14px 14px;
      z-index:2;
    }

    .card-cta{
      display:inline-flex;
      align-items:center;
      justify-content:center;
      gap:8px;
      font-size:12px;
      color:#0a0a0a;
      background:linear-gradient(135deg, #fde68a 0%, var(--accent) 50%, var(--accent-strong) 100%);
      padding:12px 20px;
      border-radius:999px;
      font-weight:800;
      letter-spacing:0.02em;
      border:2px solid rgba(243,185,58,0.4);
      box-shadow:
        0 12px 40px rgba(0,0,0,0.95),
        0 6px 20px rgba(243,185,58,0.4),
        0 0 30px rgba(243,185,58,0.5),
        inset 0 2px 4px rgba(255,255,255,0.3),
        inset 0 -2px 4px rgba(0,0,0,0.2);
      transition:all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
      white-space:nowrap;
      animation:ctaEntrance 0.8s cubic-bezier(0.16, 1, 0.3, 1) 0.5s backwards;
      position:relative;
      overflow:hidden;
    }

    @keyframes ctaEntrance {
      0% {
        opacity:0;
        transform:translateY(30px) scale(0.9);
        filter:blur(4px);
      }
      60% {
        opacity:1;
        transform:translateY(-3px) scale(1.03);
        filter:blur(0px);
      }
      100% {
        opacity:1;
        transform:translateY(0) scale(1);
        filter:blur(0px);
      }
    }

    .card-cta::before{
      content:'';
      position:absolute;
      inset:0;
      background:linear-gradient(135deg, rgba(255,255,255,0.4), transparent);
      opacity:0;
      transition:opacity 0.4s var(--ease);
    }

    .card-cta:hover::before{
      opacity:1;
    }

    .card-cta i{ 
      font-size:11px;
      transition:all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
      filter:drop-shadow(0 2px 4px rgba(0,0,0,0.3));
    }

    .card-cta:hover{
      transform:translateY(-5px) scale(1.06);
      border-color:rgba(243,185,58,0.8);
      box-shadow:
        0 20px 60px rgba(0,0,0,1),
        0 10px 30px rgba(243,185,58,0.6),
        0 0 50px rgba(243,185,58,0.7),
        inset 0 3px 6px rgba(255,255,255,0.4),
        inset 0 -2px 4px rgba(0,0,0,0.2);
      background:linear-gradient(135deg, #fef3c7 0%, #fde68a 50%, var(--accent) 100%);
    }

    .card-cta:hover i{
      transform:translateX(6px) rotate(15deg) scale(1.2);
      filter:drop-shadow(0 3px 6px rgba(243,185,58,0.8));
    }

    .card-cta:active{
      transform:translateY(-2px) scale(1.02);
      transition:all 0.15s cubic-bezier(0.4, 0, 0.2, 1);
      box-shadow:
        0 8px 24px rgba(0,0,0,0.9),
        0 4px 12px rgba(243,185,58,0.4),
        0 0 24px rgba(243,185,58,0.5);
    }

    .layer-indicators{
      position:absolute;
      bottom:12px;
      left:50%;
      transform:translateX(-50%);
      display:flex;
      gap:7px;
      z-index:3;
    }

    .indicator{
      width:7px;
      height:7px;
      border-radius:50%;
      background:rgba(243,185,58,0.28);
      border:1px solid rgba(15,23,42,0.9);
      cursor:pointer;
      transition:all var(--trans-fast);
      box-shadow:0 6px 14px rgba(0,0,0,0.8);
    }

    .indicator.active{
      background:var(--accent-strong);
      transform:scale(1.18);
      box-shadow:0 0 14px rgba(251,191,36,0.75);
    }

    .indicator:hover{
      background:rgba(243,185,58,0.7);
      transform:scale(1.1);
    }

    /* ACTIVE CATEGORY BADGE */
    .active-category-display{
      position:absolute;
      top:14px;
      right:14px;
      background:linear-gradient(135deg, rgba(243,185,58,0.12), rgba(0,0,0,0.9));
      border-radius:20px;
      border:1.5px solid rgba(243,185,58,0.6);
      padding:8px 12px;
      display:flex;
      align-items:center;
      gap:8px;
      backdrop-filter:blur(20px) saturate(180%);
      -webkit-backdrop-filter:blur(20px) saturate(180%);
      z-index:3;
      box-shadow:
        0 8px 32px rgba(0,0,0,0.9),
        0 0 24px rgba(243,185,58,0.25),
        inset 0 1px 0 rgba(255,255,255,0.08);
      max-width:72%;
      transition:all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
      animation:badgeEntrance 0.8s cubic-bezier(0.16, 1, 0.3, 1) 0.3s backwards;
    }

    @keyframes badgeEntrance {
      0% {
        opacity:0;
        transform:translateX(30px) translateY(-10px) scale(0.8) rotateZ(5deg);
        filter:blur(4px);
      }
      60% {
        opacity:1;
        transform:translateX(-3px) translateY(0) scale(1.05) rotateZ(-1deg);
        filter:blur(0px);
      }
      100% {
        opacity:1;
        transform:translateX(0) translateY(0) scale(1) rotateZ(0deg);
        filter:blur(0px);
      }
    }

    .active-category-display:hover{
      background:linear-gradient(135deg, rgba(243,185,58,0.25), rgba(0,0,0,0.95));
      border-color:rgba(243,185,58,0.95);
      transform:translateY(-3px) scale(1.02);
      box-shadow:
        0 12px 48px rgba(0,0,0,1),
        0 0 36px rgba(243,185,58,0.4),
        inset 0 2px 0 rgba(255,255,255,0.12);
    }

    .active-pulse{
      width:9px;
      height:9px;
      border-radius:50%;
      background:var(--accent-strong);
      box-shadow:0 0 14px rgba(251,191,36,0.9);
      animation:pulse-mobile 2s infinite;
      flex-shrink:0;
    }

    .active-text{
      display:flex;
      flex-direction:column;
      gap:1px;
      min-width:0;
    }

    .active-label{
      font-size:9px;
      color:var(--accent);
      text-transform:uppercase;
      letter-spacing:0.16em;
      font-weight:600;
      white-space:nowrap;
    }

    .active-category-name{
      font-size:11px;
      font-weight:600;
      color:#e5e7eb;
      white-space:nowrap;
      overflow:hidden;
      text-overflow:ellipsis;
      max-width:100%;
      transition:opacity 0.3s var(--ease), transform 0.3s var(--ease);
    }

    @keyframes pulse-mobile{
      0%,100{ opacity:1; transform:scale(1); }
      50%{ opacity:.55; transform:scale(1.28); }
    }

    /* TRENDING CARDS */
    .scroll-row{
      padding:0 4px 4px;
      margin-bottom:6px;
    }

    .card-scroll{
      display:flex;
      gap:10px;
      overflow-x:auto;
      padding-bottom:4px;
      -webkit-overflow-scrolling:touch;
      scrollbar-width:none;
    }
    .card-scroll::-webkit-scrollbar{ display:none; }

    .trend-card{
      min-width:170px;
      max-width:190px;
      border-radius:18px;
      background:#000000;
      border:1px solid rgba(148,163,184,0.55);
      display:flex;
      flex-direction:column;
      overflow:hidden;
      box-shadow:0 20px 50px rgba(0,0,0,1);
    }

    .trend-media{
      position:relative;
      height:90px;
      overflow:hidden;
    }

    .trend-media img{
      width:100%;
      height:100%;
      object-fit:cover;
      transition:transform .45s var(--ease), opacity .3s var(--ease);
      opacity:.9;
    }

    .trend-card{
      transition:all 0.3s var(--ease);
    }

    .trend-card:hover{
      transform:translateY(-4px);
      box-shadow:0 24px 60px rgba(0,0,0,1), 0 0 20px rgba(243,185,58,0.2);
    }

    .trend-card:hover .trend-media img{
      transform:scale(1.06);
      opacity:1;
    }

    .trend-card:active{
      transform:translateY(-2px) scale(0.99);
      transition:all 0.1s ease;
    }

    .trend-body{
      padding:8px 10px 9px;
      display:flex;
      flex-direction:column;
      gap:3px;
    }

    .trend-title{
      font-size:12px;
      font-weight:600;
      color:#f9fafb;
    }

    .trend-meta-row{
      display:flex;
      align-items:center;
      justify-content:space-between;
      gap:4px;
      margin-top:2px;
    }

    .trend-pill{
      font-size:10px;
      color:var(--muted-soft);
      display:inline-flex;
      align-items:center;
      gap:4px;
    }

    .trend-pill i{ font-size:9px; }

    .trend-badge{
      font-size:9px;
      padding:4px 7px;
      border-radius:999px;
      background:rgba(22,163,74,0.15);
      color:#4ade80;
      border:1px solid rgba(22,163,74,0.7);
    }

    /* BOTTOM NAV – WITH LABELS */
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
      transform:translateY(-2px);
    }

    .bn-item:active{
      transform:translateY(0) scale(0.95);
      transition:all 0.1s ease;
    }

    .bn-item .ico,
    .bn-item img{
      transition:transform 0.3s var(--ease);
      flex-shrink:0;
    }

    .bn-item img{
      width:24px;
      height:24px;
      border-radius:6px;
      object-fit:cover;
    }

    .bn-item:hover .ico,
    .bn-item:hover img{
      transform:scale(1.1);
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
      background:#000000;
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
      gap:12px;
    }

    .drawer-section-heading{
      margin:18px 2px 8px;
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
      background:#000000;
      box-shadow:0 16px 40px rgba(0,0,0,0.95);
      transition:all var(--trans-fast);
    }

    .drawer-link--accent{
      border-color:rgba(243,185,58,0.8);
      background:radial-gradient(circle at 0 0, rgba(243,185,58,0.16), transparent 65%), #000000;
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
      transform:translateY(0) scale(0.98);
      box-shadow:0 10px 30px rgba(0,0,0,1);
      transition:all 0.1s ease;
    }

    .drawer-link .drawer-icon-wrap{
      transition:transform 0.3s var(--ease);
    }

    .drawer-link:hover .drawer-icon-wrap{
      transform:rotate(5deg) scale(1.05);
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

    /* SMOOTH PAGE ANIMATIONS */
    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }

    @keyframes scaleIn {
      from {
        opacity: 0;
        transform: scale(0.9);
      }
      to {
        opacity: 1;
        transform: scale(1);
      }
    }

    @keyframes slideInLeft {
      from {
        opacity: 0;
        transform: translateX(-30px);
      }
      to {
        opacity: 1;
        transform: translateX(0);
      }
    }

    @keyframes slideInRight {
      from {
        opacity: 0;
        transform: translateX(30px);
      }
      to {
        opacity: 1;
        transform: translateX(0);
      }
    }

    @keyframes shimmer {
      0% {
        background-position: -1000px 0;
      }
      100% {
        background-position: 1000px 0;
      }
    }

    /* Page load animations */
    .header {
      animation: fadeIn 0.6s var(--ease) backwards;
    }

    .search-card {
      animation: fadeInUp 0.8s var(--ease) 0.1s backwards;
    }

    .hero {
      animation: fadeInUp 0.8s var(--ease) 0.2s backwards;
    }

    .scroll-row {
      animation: fadeInUp 0.8s var(--ease) 0.3s backwards;
    }

    .app-bottom-nav {
      animation: fadeIn 0.6s var(--ease) 0.4s backwards;
    }

    .toonga-modal{
      position:fixed;
      inset:0;
      display:none;
      align-items:center;
      justify-content:center;
      z-index:10000;
    }
    .toonga-modal.open{ display:flex; }

    .toonga-modal__backdrop{
      position:absolute;
      inset:0;
      background:rgba(0,0,0,.7);
      backdrop-filter:blur(4px);
    }

    .toonga-modal__card{
      position:relative;
      z-index:1;
      width:min(560px,calc(100% - 32px));
      max-height:calc(100vh - 56px);
      margin:16px 12px;
      border-radius:18px;
      border:1px solid rgba(243,185,58,.25);
      background:#000000;
      box-shadow:var(--shadow-strong);
      padding:16px 16px 18px;
      overflow-y:auto;
    }

    .toonga-modal__head{
      display:flex;
      align-items:center;
      gap:10px;
      margin-bottom:10px;
    }

    .toonga-modal__title{
      font-weight:800;
      background:linear-gradient(135deg,#fef3c7,#f3b93a);
      -webkit-background-clip:text;
      -webkit-text-fill-color:transparent;
    }

    .toonga-close{
      margin-left:auto;
      background:transparent;
      border:0;
      color:#e6e6e6;
      font-size:18px;
      cursor:pointer;
    }

    .toonga-field{ margin-top:12px; }

    .toonga-label{
      display:block;
      font-size:12px;
      color:#aeb6bd;
      margin-bottom:5px;
    }

    .toonga-input,
    .toonga-select,
    .toonga-textarea{
      width:100%;
      padding:11px 12px;
      border-radius:12px;
      border:1px solid rgba(148,163,184,0.6);
      background:#000000;
      color:#e9eef2;
      outline:none;
      font-size:13px;
    }

    .toonga-input:focus,
    .toonga-select:focus,
    .toonga-textarea:focus{
      border-color:rgba(243,185,58,.7);
      box-shadow:0 0 0 3px rgba(243,185,58,.14);
    }

    .toonga-actions{
      display:flex;
      gap:10px;
      align-items:center;
      margin-top:14px;
      flex-wrap:wrap;
    }

    .toonga-btn{
      display:inline-flex;
      align-items:center;
      gap:8px;
      border-radius:12px;
      padding:11px 15px;
      border:1px solid rgba(243,185,58,.25);
      background:linear-gradient(135deg,#fbbf24,#f3b93a);
      color:#111;
      font-weight:800;
      cursor:pointer;
      font-size:12px;
    }

    .toonga-btn[disabled]{ opacity:.75; cursor:wait; }

    .toonga-spinner{
      width:16px;
      height:16px;
      border:2px solid rgba(0,0,0,.25);
      border-top-color:#111;
      border-radius:50%;
      display:none;
    }

    @keyframes toongaSpin{ to{ transform:rotate(360deg); } }
    .toonga-spinner.spin{ display:inline-block; animation:toongaSpin .8s linear infinite; }

    .toonga-hidden{ display:none; }

    .toonga-invalid{
      border-color:var(--error) !important;
      box-shadow:0 0 0 3px rgba(248,113,113,0.3) !important;
    }

    .toonga-helper{
      font-size:12px;
      color:#9aa3ad;
    }

    [data-animate="fade-up"]{
      opacity:0;
      transform:translateY(10px);
      transition:opacity .4s var(--ease), transform .4s var(--ease);
    }
    [data-animate="fade-up"].is-visible{
      opacity:1;
      transform:translateY(0);
    }

    /* FOOTER */
    .app-footer{
      background:linear-gradient(to bottom, rgba(243,185,58,0.06), rgba(0,0,0,1) 30%), #000000;
      border-top:1px solid rgba(243,185,58,0.2);
      padding:22px 0 0;
      margin-bottom:calc(var(--bottom-nav-h) + env(safe-area-inset-bottom) + 10px);
      color:#e8eef1;
    }

    .footer-inner{
      max-width:var(--container-w);
      margin:0 auto;
      padding:0 16px;
      text-align:center;
    }

    .footer-brand{
      display:flex;
      align-items:center;
      justify-content:center;
      gap:10px;
      margin-bottom:10px;
    }

    .footer-brand img{
      width:28px;
      height:28px;
      border-radius:8px;
    }

    .footer-brand-text{
      display:flex;
      flex-direction:column;
      gap:1px;
    }

    .footer-brand-name{
      font-size:15px;
      font-weight:800;
      color:var(--accent);
      letter-spacing:.02em;
    }

    .footer-brand-tagline{
      font-size:10px;
      color:var(--muted-soft);
      font-weight:500;
    }

    .footer-description{
      font-size:11px;
      color:var(--muted-soft);
      line-height:1.5;
      margin-bottom:18px;
      text-align:center;
      max-width:600px;
      margin-left:auto;
      margin-right:auto;
    }

    .footer-grid{
      display:grid;
      grid-template-columns:1fr 1fr;
      gap:16px 12px;
      margin-bottom:20px;
      text-align:left;
    }

    .footer-section{
      min-width:0;
    }

    .footer-section-full{
      grid-column:1 / -1;
    }

    .footer-section-title{
      font-size:11px;
      font-weight:700;
      text-transform:uppercase;
      letter-spacing:.1em;
      color:#f9fafb;
      margin-bottom:8px;
    }

    .footer-links{
      display:flex;
      flex-direction:column;
      gap:6px;
    }

    .footer-link{
      display:flex;
      align-items:center;
      gap:6px;
      font-size:11px;
      color:var(--muted-soft);
      text-decoration:none;
      transition:all .2s var(--ease);
      padding:4px 0;
    }

    .footer-link i{
      font-size:9px;
      color:var(--accent);
      width:14px;
      flex-shrink:0;
    }

    .footer-link:active{
      color:var(--accent);
    }

    .footer-badges{
      display:grid;
      grid-template-columns:1fr 1fr;
      gap:8px;
      margin-bottom:16px;
    }

    .footer-badge-link{
      display:flex;
      width:100%;
      align-items:center;
      justify-content:center;
      height:44px;
      border-radius:10px;
      background:rgba(255,255,255,0.02);
      border:1px solid rgba(243,185,58,0.18);
    }

    .footer-badge{
      display:block;
      width:100%;
      height:100%;
      object-fit:contain;
      transition:all .2s var(--ease);
    }

    .footer-badge:active{
      transform:scale(0.98);
      filter:brightness(1.1);
    }

    .footer-social{
      display:flex;
      justify-content:center;
      gap:6px;
      margin-bottom:16px;
    }

    .social-icon{
      display:flex;
      align-items:center;
      justify-content:center;
      width:44px;
      height:44px;
      border-radius:8px;
      background:#000000;
      border:1px solid rgba(243,185,58,0.25);
      color:var(--accent);
      font-size:14px;
      text-decoration:none;
      transition:all .2s var(--ease);
    }

    .social-icon:active{
      background:rgba(243,185,58,0.1);
      border-color:rgba(243,185,58,0.5);
      transform:scale(0.95);
    }

    .footer-bottom{
      padding-top:12px;
      padding-bottom:12px;
      border-top:1px solid rgba(243,185,58,0.1);
      text-align:center;
    }

    .footer-copyright{
      font-size:10px;
      color:var(--muted);
      line-height:1.5;
    }

    .footer-links-inline{
      display:flex;
      gap:10px;
      justify-content:center;
      flex-wrap:wrap;
      margin-top:10px;
    }

    .footer-link-inline{
      font-size:10px;
      color:var(--muted-soft);
      text-decoration:none;
      transition:color .2s var(--ease);
    }

    .footer-link-inline:active{
      color:var(--accent);
    }
  </style>
</head>

<body>
  @php
    // Cart count logic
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

  <!-- HEADER -->
  <header class="header">
    <div class="header-inner">
      <a href="/" class="logo">
        <img src="{{ asset('image/logo.png') }}" alt="Toonga Logo">
        <div class="logo-text">
          <span class="logo-main">Toonga</span>
          <div class="logo-sub">Marketplace</div>
        </div>
      </a>
      <div class="header-actions">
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
            <button type="submit" class="drawer-link" style="width:100%;border:0;cursor:pointer;text-align:left;background:#000000;">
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

        <!-- INFORMATION / SUPPORT LINKS -->
        <div class="drawer-section-heading">Information</div>

        <a class="drawer-link" href="{{ route('legal') }}">
          <div class="drawer-icon-wrap">
            <i class="fas fa-scale-balanced"></i>
          </div>
          <div class="drawer-text-block">
            <div class="drawer-link-title">Legal</div>
            <div class="drawer-link-caption">Policies and key info</div>
          </div>
        </a>

        <a class="drawer-link" href="{{ route('privacy') }}">
          <div class="drawer-icon-wrap">
            <i class="fas fa-user-shield"></i>
          </div>
          <div class="drawer-text-block">
            <div class="drawer-link-title">Privacy Policy</div>
            <div class="drawer-link-caption">How we use your data</div>
          </div>
        </a>

        <a class="drawer-link" href="{{ route('terms') }}">
          <div class="drawer-icon-wrap">
            <i class="fas fa-file-signature"></i>
          </div>
          <div class="drawer-text-block">
            <div class="drawer-link-title">Terms of Service</div>
            <div class="drawer-link-caption">Rules for using Toonga</div>
          </div>
        </a>

        <a class="drawer-link" href="{{ route('cookies') }}">
          <div class="drawer-icon-wrap">
            <i class="fas fa-cookie-bite"></i>
          </div>
          <div class="drawer-text-block">
            <div class="drawer-link-title">Cookie Policy</div>
            <div class="drawer-link-caption">Cookies and tracking</div>
          </div>
        </a>

        <a class="drawer-link" href="{{ route('data.deletion') }}">
          <div class="drawer-icon-wrap">
            <i class="fas fa-trash"></i>
          </div>
          <div class="drawer-text-block">
            <div class="drawer-link-title">Request Data Deletion</div>
            <div class="drawer-link-caption">Ask us to delete your data</div>
          </div>
        </a>

        <a class="drawer-link" href="{{ route('support') }}">
          <div class="drawer-icon-wrap">
            <i class="fas fa-life-ring"></i>
          </div>
          <div class="drawer-text-block">
            <div class="drawer-link-title">Support</div>
            <div class="drawer-link-caption">Help and contact options</div>
          </div>
        </a>

        <a class="drawer-link" href="{{ route('about') }}">
          <div class="drawer-icon-wrap">
            <i class="fas fa-circle-info"></i>
          </div>
          <div class="drawer-text-block">
            <div class="drawer-link-title">About Us</div>
            <div class="drawer-link-caption">What Toonga is building</div>
          </div>
        </a>

        <a class="drawer-link" href="{{ route('contact') }}">
          <div class="drawer-icon-wrap">
            <i class="fas fa-envelope"></i>
          </div>
          <div class="drawer-text-block">
            <div class="drawer-link-title">Contact</div>
            <div class="drawer-link-caption">Reach our team</div>
          </div>
        </a>

        <a class="drawer-link" href="{{ route('faq') }}">
          <div class="drawer-icon-wrap">
            <i class="fas fa-circle-question"></i>
          </div>
          <div class="drawer-text-block">
            <div class="drawer-link-title">FAQ</div>
            <div class="drawer-link-caption">Common questions</div>
          </div>
        </a>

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

  <main class="app-main">
    <!-- TOP: QUICK VIBE CARD -->
    <section class="top-shell">
      <div class="container">
        <div class="search-shell" data-animate="fade-up">
          <div class="search-card">
            <div class="mood-header">
              <div class="mood-icon">
                <i class="fa-solid fa-wand-magic-sparkles"></i>
              </div>
              <div class="mood-text">
                <div class="mood-eyebrow">Categories</div>
                <div class="mood-title">Looking for...</div>
              </div>
            </div>

            <div class="mood-pills-wrap" aria-label="Quick vibes">
              @php $pillCount = 0; @endphp
              @foreach($categories as $cat)
                @php
                  if ($pillCount >= 5) break;
                  $slug = strtolower($cat->slug);
                  if ($slug === 'night-life') $slug = 'nightlife';
                  $href = $slug === 'nightlife' ? '/reels' : '/categories/'.$slug;
                  $pillCount++;
                @endphp
                <a href="{{ $href }}" class="mood-pill {{ $pillCount === 1 ? 'mood-pill--primary' : '' }}">
                  {{ $cat->name }}
                </a>
              @endforeach

              @if($pillCount === 0)
                <a href="/reels" class="mood-pill mood-pill--primary">Nightlife tickets</a>
                <a href="/categories/travel" class="mood-pill">Travel</a>
              @endif
            </div>
          </div>
        </div>

        <div class="top-shell-pill-row" data-animate="fade-up">
          <div class="header-pill">
            <i class="fa-regular fa-circle-dot"></i>
            <span>Cashback and miles on every purchase</span>
          </div>
        </div>
      </div>
    </section>

    <!-- HERO / CATEGORY SHOWCASE -->
    <section class="hero">
      <div class="container">
        @php
          $first = $categories[0] ?? null;
          $slugFirst = $first ? strtolower($first->slug) : null;
          if ($slugFirst === 'night-life') { $slugFirst = 'nightlife'; }

          $overlayTitle = 'One marketplace,';
          $overlaySubtitle = 'shop it all in one place and earn cashback and miles as you go.';

          $imgFirst = $landingLayerImages['beverage'] ?? asset('image/layerBeverage.png');
          switch($slugFirst){
            case 'nightlife': $imgFirst = $landingLayerImages['nightlife'] ?? asset('image/layerNightlife.png'); break;
            case 'travel': $imgFirst = $landingLayerImages['travel'] ?? asset('image/layerTravel.png'); break;
            case 'electronics': $imgFirst = $landingLayerImages['electronics'] ?? asset('image/layerElectronics.png'); break;
            case 'cars': $imgFirst = $landingLayerImages['cars'] ?? asset('image/layerCars.png'); break;
            case 'housing': $imgFirst = $landingLayerImages['housing'] ?? asset('image/layerHousing.png'); break;
            case 'beverage': default: $imgFirst = $landingLayerImages['beverage'] ?? asset('image/layerBeverage.png');
          }
          $targetHref = $slugFirst === 'nightlife' ? '/reels' : ($slugFirst ? '/categories/'.$slugFirst : '/browse');
        @endphp

        <div class="hero-copy" data-animate="fade-up">
          <div class="eyebrow-chip">
            <span class="eyebrow-dot"></span>
            Live more • pay smarter • earn cashback
          </div>
                  <div class="top-shell-pill-row" data-animate="fade-up">
          <div class="header-pill">
            <i class="fa-regular fa-circle-dot"></i>
            <span>Pay with Toonga app</span>
          </div>
        </div>
          <div class="layer-title">{{ $overlayTitle }}</div>
          <div class="layer-subtitle">{{ $overlaySubtitle }}</div>
        </div>

        <div class="mobile-layered-showcase" data-animate="fade-up">
          <div class="showcase-container" id="layeredShowcase">
            <button class="layer-nav-btn nav-left" id="navLeft" aria-label="Previous">
              <i class="fas fa-chevron-left"></i>
            </button>
            <button class="layer-nav-btn nav-right" id="navRight" aria-label="Next">
              <i class="fas fa-chevron-right"></i>
            </button>

            <img class="layer-image" src="{{ $imgFirst }}" alt="{{ $overlayTitle }}">

            <div class="active-category-display" id="activeCategoryDisplay">
              <div class="active-pulse"></div>
              <div class="active-text">
                <div class="active-label">Active drop</div>
                <div class="active-category-name" id="activeCategoryName">
                  {{ $first->name ?? 'All categories' }}
                </div>
              </div>
            </div>

            <div class="layer-overlay">
              <a href="{{ $targetHref }}" class="card-cta">
                <i class="fas fa-compass"></i>
                Explore
              </a>
            </div>

            <div class="layer-indicators" id="layerIndicators"></div>
          </div>
        </div>
      </div>
    </section>

    <!-- FOOTER -->
    <footer class="app-footer">
      <div class="footer-inner">
        <div class="footer-brand">
          <img src="{{ asset('image/logo.png') }}" alt="Toonga">
          <div class="footer-brand-text">
            <div class="footer-brand-name">Toonga</div>
            <div class="footer-brand-tagline">Rwanda's Marketplace</div>
          </div>
        </div>

        <p class="footer-description">
          Shop smarter, earn cashback and miles on every purchase.
        </p>

        <div class="footer-grid">
          <div class="footer-section">
            <div class="footer-section-title">Quick Links</div>
            <div class="footer-links">
              <a href="/" class="footer-link">
                <i class="fas fa-home"></i>
                <span>Home</span>
              </a>
              <a href="/reels" class="footer-link">
                <i class="fas fa-martini-glass"></i>
                <span>Nightlife</span>
              </a>
              <a href="{{ route('cart.index') }}" class="footer-link">
                <i class="fas fa-shopping-cart"></i>
                <span>Cart</span>
              </a>
              @auth
                <a href="/account" class="footer-link">
                  <i class="fas fa-user"></i>
                  <span>Account</span>
                </a>
              @else
                <a href="/login" class="footer-link">
                  <i class="fas fa-sign-in-alt"></i>
                  <span>Sign In</span>
                </a>
              @endauth
            </div>
          </div>

          @if(!empty($categories) && count($categories))
            <div class="footer-section">
              <div class="footer-section-title">Categories</div>
              <div class="footer-links">
                @foreach($categories->take(4) as $cat)
                  @php
                    $slug = strtolower($cat->slug);
                    if ($slug === 'night-life') $slug = 'nightlife';
                    $href = $slug === 'nightlife' ? '/reels' : '/categories/'.$slug;
                  @endphp
                  <a href="{{ $href }}" class="footer-link">
                    <i class="fas fa-chevron-right"></i>
                    <span>{{ $cat->name }}</span>
                  </a>
                @endforeach
              </div>
            </div>
          @endif
        </div>

        <div class="footer-section footer-section-full">
          <div class="footer-section-title">Download App</div>
          <div class="footer-badges">
            <a href="https://apps.apple.com/app/toonga" target="_blank" rel="noopener" class="footer-badge-link">
              <img src="https://tools.applemediaservices.com/api/badges/download-on-the-app-store/black/en-us?size=250x83&amp;releaseDate=1705017600" 
                   alt="Download on the App Store" class="footer-badge">
            </a>
            <a href="https://play.google.com/store/apps/details?id=com.toonga.app" target="_blank" rel="noopener" class="footer-badge-link">
              <img src="https://play.google.com/intl/en_us/badges/static/images/badges/en_badge_web_generic.png" 
                   alt="Get it on Google Play" class="footer-badge">
            </a>
          </div>
        </div>

        <div class="footer-section footer-section-full">
          <div class="footer-section-title">Connect With Us</div>
          <div class="footer-social">
            <a href="https://facebook.com/toonga" class="social-icon" target="_blank" rel="noopener" aria-label="Facebook">
              <i class="fab fa-facebook-f"></i>
            </a>
            <a href="https://twitter.com/toonga" class="social-icon" target="_blank" rel="noopener" aria-label="Twitter">
              <i class="fab fa-twitter"></i>
            </a>
            <a href="https://instagram.com/toonga" class="social-icon" target="_blank" rel="noopener" aria-label="Instagram">
              <i class="fab fa-instagram"></i>
            </a>
          </div>
        </div>

        <div class="footer-bottom">
          <p class="footer-copyright">
            &copy; {{ date('Y') }} Toonga. All rights reserved.
          </p>
          <div class="footer-links-inline">
            <a href="{{ route('legal') }}" class="footer-link-inline">Legal</a>
            <a href="{{ route('privacy') }}" class="footer-link-inline">Privacy Policy</a>
            <a href="{{ route('terms') }}" class="footer-link-inline">Terms of Service</a>
            <a href="{{ route('cookies') }}" class="footer-link-inline">Cookie Policy</a>
            <a href="{{ route('support') }}" class="footer-link-inline">Support</a>
            <a href="{{ route('about') }}" class="footer-link-inline">About Us</a>
            <a href="{{ route('contact') }}" class="footer-link-inline">Contact</a>
            <a href="{{ route('faq') }}" class="footer-link-inline">FAQ</a>
          </div>
        </div>
      </div>
    </footer>
  </main>

  <!-- BOTTOM NAV -->
  <nav class="app-bottom-nav" role="navigation" aria-label="App Navigation">
    <a href="/" class="bn-item active" data-nav="home" aria-label="Home">
      <svg class="ico" viewBox="0 0 24 24" fill="currentColor">
        <path d="M12 3l9 8h-3v9h-5v-6H11v6H6v-9H3l9-8z"/>
      </svg>
      <span class="bn-label">Home</span>
    </a>

    <a href="#" class="bn-item" data-nav="pay" aria-label="Pay" id="toongaOpenNavBottom">
      <img src="{{ asset('image/logo.png') }}" alt="Pay" style="width:24px;height:24px;border-radius:6px;">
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
          <path d="M12 12c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm0 2c-3.31 0-10 1.66-10 5v3h20v-3c0-3.34-6.69-5-10-5z"/>
        </svg>
        <span class="bn-label">Account</span>
      </a>
    @else
      <a href="/account" class="bn-item" data-nav="account" aria-label="Account">
        <svg class="ico" viewBox="0 0 24 24" fill="currentColor">
          <path d="M12 12c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm0 2c-3.31 0-10 1.66-10 5v3h20v-3c0-3.34-6.69-5-10-5z"/>
        </svg>
        <span class="bn-label">Account</span>
      </a>
    @endguest
  </nav>

  <!-- DESKTOP REDIRECT -->
  <script>
    function checkScreenSize() {
      if (window.innerWidth >= 1024) {
        window.location.href = '/{{ request()->getQueryString() ? "?" . request()->getQueryString() : "" }}';
      }
    }
    checkScreenSize();
    window.addEventListener('resize', checkScreenSize);
  </script>

  <!-- MAIN INTERACTIONS -->
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const showcase = document.getElementById('layeredShowcase');
      const imgEl = showcase?.querySelector('.layer-image');
      const exploreBtn = showcase?.querySelector('.card-cta');
      const navLeft = document.getElementById('navLeft');
      const navRight = document.getElementById('navRight');
      const indicatorsEl = document.getElementById('layerIndicators');
      const activeNameEl = document.getElementById('activeCategoryName');

      const drawer = document.getElementById('appDrawer');
      const drawerMask = document.getElementById('drawerMask');
      const headerToggle = document.querySelector('.nav-toggle');
      const payBtn = document.getElementById('toongaOpenNavBottom');

      const landingLayerImages = @json($landingLayerImages);
      const items = [
        @foreach($categories as $cat)
          (function(){
            let slug = '{{ strtolower($cat->slug) }}';
            if (slug === 'night-life') slug = 'nightlife';
            let img = (landingLayerImages && landingLayerImages.beverage) ? landingLayerImages.beverage : '/image/layerBeverage.png';
            switch(slug){
              case 'nightlife': img = (landingLayerImages && landingLayerImages.nightlife) ? landingLayerImages.nightlife : '/image/layerNightlife.png'; break;
              case 'travel': img = (landingLayerImages && landingLayerImages.travel) ? landingLayerImages.travel : '/image/layerTravel.png'; break;
              case 'electronics': img = (landingLayerImages && landingLayerImages.electronics) ? landingLayerImages.electronics : '/image/layerElectronics.png'; break;
              case 'cars': img = (landingLayerImages && landingLayerImages.cars) ? landingLayerImages.cars : '/image/layerCars.png'; break;
              case 'housing': img = (landingLayerImages && landingLayerImages.housing) ? landingLayerImages.housing : '/image/layerHousing.png'; break;
              case 'beverage': default: img = (landingLayerImages && landingLayerImages.beverage) ? landingLayerImages.beverage : '/image/layerBeverage.png';
            }
            const href = slug === 'nightlife' ? '/reels' : `/categories/${slug}`;
            return { slug, name: '{{ $cat->name }}', img, href };
          })(),
        @endforeach
      ].filter(Boolean);

      let idx = 0;

      function updateIndicators(currentIndex) {
        if (!indicatorsEl) return;
        const dots = indicatorsEl.querySelectorAll('.indicator');
        dots.forEach((d, i) => {
          if (i === currentIndex) d.classList.add('active');
          else d.classList.remove('active');
        });
      }

      function show(n, direction) {
        if (!items.length || !imgEl || !showcase) return;
        
        const safeIndex = ((n % items.length) + items.length) % items.length;
        if (safeIndex === idx && direction !== 'init') return;
        
        const it = items[safeIndex];
        const goingForward = direction === 'next' || direction === 'auto' || (direction !== 'prev' && n > idx);

        imgEl.classList.remove('sliding-in-left', 'sliding-in-right', 'sliding-out-left', 'sliding-out-right');
        showcase.classList.remove('sliding-left', 'sliding-right');
        
        if (direction !== 'init') {
          void imgEl.offsetWidth;
          void showcase.offsetWidth;
          
          if (goingForward) {
            imgEl.classList.add('sliding-out-left');
            showcase.classList.add('sliding-left');
          } else {
            imgEl.classList.add('sliding-out-right');
            showcase.classList.add('sliding-right');
          }
          
          setTimeout(function () {
            imgEl.src = it.img;
            imgEl.alt = it.name;
            imgEl.classList.remove('sliding-out-left', 'sliding-out-right');
            void imgEl.offsetWidth;
            
            if (goingForward) {
              imgEl.classList.add('sliding-in-right');
            } else {
              imgEl.classList.add('sliding-in-left');
            }
            
            setTimeout(() => {
              imgEl.classList.remove('sliding-in-left', 'sliding-in-right');
              showcase.classList.remove('sliding-left', 'sliding-right');
            }, 700);
          }, 500);
        } else {
          imgEl.src = it.img;
          imgEl.alt = it.name;
        }

        if (activeNameEl) {
          activeNameEl.style.transition = 'all 0.3s ease';
          activeNameEl.style.opacity = '0';
          activeNameEl.style.transform = 'translateY(-5px)';
          setTimeout(() => {
            activeNameEl.textContent = it.name;
            activeNameEl.style.opacity = '1';
            activeNameEl.style.transform = 'translateY(0)';
          }, 250);
        }
        
        if (exploreBtn) exploreBtn.setAttribute('href', it.href);

        updateIndicators(safeIndex);
        idx = safeIndex;
      }

      if (indicatorsEl) {
        indicatorsEl.innerHTML = '';
        items.forEach((_, i) => {
          const dot = document.createElement('div');
          dot.className = 'indicator';
          dot.setAttribute('role', 'button');
          dot.setAttribute('aria-label', 'Slide ' + (i + 1));
          dot.addEventListener('click', function () {
            const direction = i > idx ? 'next' : 'prev';
            show(i, direction);
            startAuto();
          });
          indicatorsEl.appendChild(dot);
        });
        if (items.length <= 1) indicatorsEl.style.display = 'none';
      }

      show(idx, 'init');
      let timer = null;

      function startAuto() {
        if (timer) clearInterval(timer);
        if (items.length > 1) {
          timer = setInterval(function () {
            show(idx + 1, 'auto');
          }, 6000);
        }
      }
      startAuto();

      if (navLeft) {
        navLeft.addEventListener('click', function () {
          show(idx - 1, 'prev');
          startAuto();
        });
      }
      if (navRight) {
        navRight.addEventListener('click', function () {
          show(idx + 1, 'next');
          startAuto();
        });
      }

      if (showcase) {
        let touchStartX = 0;
        let touchStartY = 0;
        let touchStartTime = 0;
        let isDragging = false;
        let currentTransform = { x: 0, scale: 1, rotation: 0 };
        
        function resetTransform() {
          if (!imgEl || !showcase) return;
          imgEl.style.transition = 'all 0.4s cubic-bezier(0.16, 1, 0.3, 1)';
          imgEl.style.transform = 'translateX(0) scale(1) rotateY(0deg)';
          imgEl.style.opacity = '1';
          imgEl.style.filter = 'blur(0px) brightness(1)';
          
          showcase.style.transition = 'all 0.4s cubic-bezier(0.16, 1, 0.3, 1)';
          showcase.style.transform = 'scale(1) rotateY(0deg)';
          
          currentTransform = { x: 0, scale: 1, rotation: 0 };
        }
        
        showcase.addEventListener('touchstart', function (e) {
          if (e.touches.length > 1) return;
          
          touchStartX = e.touches[0].clientX;
          touchStartY = e.touches[0].clientY;
          touchStartTime = Date.now();
          isDragging = false;
          
          if (imgEl) {
            imgEl.style.transition = 'none';
          }
          if (showcase) {
            showcase.style.transition = 'none';
          }
        }, { passive: true });
        
        showcase.addEventListener('touchmove', function (e) {
          if (e.touches.length > 1) return;
          
          const currentX = e.touches[0].clientX;
          const currentY = e.touches[0].clientY;
          const diffX = currentX - touchStartX;
          const diffY = currentY - touchStartY;
          
          if (!isDragging && Math.abs(diffX) > 10) {
            isDragging = true;
          }
          
          if (!isDragging) return;
          
          if (Math.abs(diffX) > Math.abs(diffY)) {
            e.preventDefault();
          }
          
          if (!imgEl || !showcase) return;
          
          const maxDrag = showcase.offsetWidth * 0.4;
          const clampedDiff = Math.max(-maxDrag, Math.min(maxDrag, diffX));
          const percentage = (clampedDiff / showcase.offsetWidth) * 100;
          const absPercentage = Math.abs(percentage);
          
          const scale = Math.max(0.92, 1 - absPercentage / 150);
          const opacity = Math.max(0.6, 1 - absPercentage / 120);
          const rotation = percentage * 0.12;
          const blur = Math.min(absPercentage / 12, 4);
          const brightness = Math.max(0.85, 1 - absPercentage / 250);
          
          currentTransform = { x: percentage, scale, rotation };
          
          imgEl.style.transform = `translateX(${percentage}%) scale(${scale}) rotateY(${rotation}deg)`;
          imgEl.style.opacity = opacity;
          imgEl.style.filter = `blur(${blur}px) brightness(${brightness})`;
          
          const containerRotation = percentage * 0.06;
          showcase.style.transform = `scale(${scale}) rotateY(${containerRotation}deg)`;
        }, { passive: false });
        
        showcase.addEventListener('touchend', function (e) {
          if (!isDragging) {
            resetTransform();
            return;
          }
          
          isDragging = false;
          
          const touchEndX = e.changedTouches[0].clientX;
          const diffX = touchEndX - touchStartX;
          const timeElapsed = Date.now() - touchStartTime;
          const velocity = Math.abs(diffX) / timeElapsed;
          
          const threshold = showcase.offsetWidth * 0.2;
          const shouldSlide = Math.abs(diffX) > threshold || velocity > 0.4;
          
          if (shouldSlide) {
            if (diffX > 0) {
              show(idx - 1, 'prev');
            } else {
              show(idx + 1, 'next');
            }
            startAuto();
          } else {
            resetTransform();
          }
        }, { passive: true });
        
        showcase.addEventListener('touchcancel', function () {
          isDragging = false;
          resetTransform();
        }, { passive: true });
      }

      function openDrawer() {
        drawer.classList.add('open');
        drawer.setAttribute('aria-hidden', 'false');
        drawerMask.classList.add('open');
      }

      function closeDrawer() {
        drawer.classList.remove('open');
        drawer.setAttribute('aria-hidden', 'true');
        drawerMask.classList.remove('open');
      }

      if (headerToggle) {
        headerToggle.addEventListener('click', function () {
          if (drawer.classList.contains('open')) closeDrawer();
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

      const animatedEls = document.querySelectorAll('[data-animate="fade-up"]');
      if ('IntersectionObserver' in window) {
        const io = new IntersectionObserver((entries) => {
          entries.forEach(entry => {
            if (entry.isIntersecting) {
              entry.target.classList.add('is-visible');
              io.unobserve(entry.target);
            }
          });
        }, { threshold: 0.12 });
        animatedEls.forEach(el => io.observe(el));
      } else {
        animatedEls.forEach(el => el.classList.add('is-visible'));
      }
    });
  </script>

  <!-- Enhanced smooth scrolling and interactions -->

  <div id="toongaPayModal" class="toonga-modal" role="dialog" aria-modal="true" aria-labelledby="toongaModalTitle">
    <div class="toonga-modal__backdrop" data-close></div>
    <div class="toonga-modal__card">
      <div class="toonga-modal__head">
        <img src="/image/logo.png" alt="" width="22" height="22" style="border-radius:6px">
        <div id="toongaModalTitle" class="toonga-modal__title">Pay with Toonga</div>
        <button class="toonga-close" title="Close" aria-label="Close" data-close>&times;</button>
      </div>
      <form id="toongaPayForm" action="/pay/toonga" method="post" onsubmit="return false">
        <input type="hidden" name="_token" value="{{ csrf_token() }}" />

        <div class="toonga-step" data-step="1">
          <div class="toonga-field">
            <label class="toonga-label" for="toongaVendor">Vendor</label>
            <select id="toongaVendor" name="vendor_id" class="toonga-select" required>
              <option value="" disabled selected>Loading vendors…</option>
            </select>
          </div>

          <div class="toonga-field">
            <label class="toonga-label" for="toongaAmount">Amount ({{ config('services.momo.currency', 'RWF') }})</label>
            <input id="toongaAmount" class="toonga-input" type="number" min="100" step="1" name="amount" placeholder="e.g. 5000" required />
          </div>

          <div class="toonga-field">
            <label class="toonga-label">Payment Method</label>
            <label style="display:flex;align-items:center;gap:8px;margin-bottom:6px;font-size:13px;color:#e5e7eb;">
              <input type="radio" name="payment_method" value="mobile_money" checked />
              Mobile Money (MoMo)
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

        <div class="toonga-step toonga-hidden" data-step="2">
          <div class="toonga-field">
            <div class="toonga-label" style="margin-bottom:4px;">Review and confirm</div>
            <ul id="toongaSummary" style="list-style:none;padding:0;margin:8px 0;color:#e6edf2;font-size:13px;">
              <li><strong>Vendor:</strong> <span id="sumVendor">-</span></li>
              <li><strong>Amount:</strong> <span id="sumAmount">-</span></li>
              <li><strong>Method:</strong> <span id="sumMethod">-</span></li>
              <li id="sumMsisdnRow"><strong>Mobile:</strong> <span id="sumMsisdn">-</span></li>
              <li><strong>Note:</strong> <span id="sumNote">-</span></li>
            </ul>
          </div>
          <div class="toonga-actions">
            <button type="button" id="toongaBack" class="toonga-btn" style="background:transparent;border-color:rgba(243,185,58,.25);color:#e6edf2">
              Back
            </button>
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
    /* Step logic & validation */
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

        if(!vendorSel.value){
          invalid = true;
          vendorSel.classList.add('toonga-invalid');
          vendorSel.focus();
          statusEl.textContent='Please choose a vendor.';
        }

        if(!(amt>0)){
          invalid = true;
          amountInp.classList.add('toonga-invalid');
          if(!statusEl.textContent) statusEl.textContent='Enter a valid amount.';
        }

        if(method==='mobile_money'){
          const d = (msisdnInp.value||'').replace(/\D+/g,'');
          if(d.length < 8){
            invalid = true;
            msisdnInp.classList.add('toonga-invalid');
            if(!statusEl.textContent) statusEl.textContent='Enter your mobile number.';
          }
        }

        if(invalid) return;

        sumVendor.textContent = vendorName;
        sumAmount.textContent = `${(+amt).toFixed(2)} {{ config('services.momo.currency', 'RWF') }}`;
        sumMethod.textContent = method==='mobile_money' ? 'Mobile Money (MoMo)' : method;
        sumMsisdn.textContent = (msisdnInp.value || '').trim();
        sumMsisdnRow.style.display = method==='mobile_money' ? '' : 'none';
        sumNote.textContent = (noteInp.value||'-');

        setStep(2);
      });

      backBtn?.addEventListener('click', ()=>{
        statusEl.textContent='';
        setStep(1);
      });
    });
  </script>

  <script>
    /* spinner + polling */
    document.addEventListener('DOMContentLoaded', function(){
      const form = document.getElementById('toongaPayForm');
      const statusEl = document.getElementById('toongaStatus') || document.getElementById('toongaResult');
      const btn = form?.querySelector('button[type="submit"]');
      const spin = btn?.querySelector('.toonga-spinner');
      if(!form || !statusEl || !btn){ return; }

      function setLoading(on){
        if(on){
          btn.setAttribute('disabled','disabled');
          spin?.classList.add('spin');
        } else {
          btn.removeAttribute('disabled');
          spin?.classList.remove('spin');
        }
      }

      async function poll(paymentId, attempts=40, intervalMs=3000){
        for(let i=0;i<attempts;i++){
          try{
            const r = await fetch(`/checkout/payments/${paymentId}`, { credentials:'same-origin', headers:{ 'Accept':'application/json' } });
            if(r.status === 401){
              setLoading(false);
              statusEl.textContent='Session expired. Please sign in.';
              statusEl.style.color='#fecaca';
              return;
            }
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

      form.addEventListener('submit', function(){
        setLoading(true);
        statusEl.textContent = 'Please confirm on your phone...';
        statusEl.style.color = '#fef08a';
      }, true);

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
        }catch{
          setLoading(false);
        }
        return res;
      };

      form.addEventListener('submit', async (e)=>{
        e.preventDefault();
        statusEl.textContent = 'Please confirm on your phone...';
        statusEl.style.color = '#fef08a';
        const fd = new FormData(form);
        try{
          const csrf = form.querySelector('input[name="_token"]').value;
          const res = await fetch(form.action, {
            method:'POST',
            body: fd,
            credentials:'same-origin',
            headers:{ 'X-CSRF-TOKEN': csrf, 'Accept':'application/json' }
          });
          if(res.status === 401){
            setLoading(false);
            window.location.href='/login';
            return;
          }
          if(!res.ok){
            const data = await res.json().catch(()=>({}));
            throw new Error(data.error || 'Payment failed');
          }
        }catch(err){
          setLoading(false);
          statusEl.textContent = 'Error: ' + err.message;
          statusEl.style.color = '#fecaca';
        }
      });
    });
  </script>

  <script>
    /* modal init + vendors */
    (function(){
      const $ = (sel, root=document) => root.querySelector(sel);
      const $$ = (sel, root=document) => Array.from(root.querySelectorAll(sel));

      const fab = $('#toongaFab');
      const modal = $('#toongaPayModal');
      const vendorSelect = $('#toongaVendor');
      let loaded = false;

      function dispatch(name){
        try{ document.dispatchEvent(new CustomEvent(name)); }catch(e){}
      }

      function open(){
        modal.classList.add('open');
        fab?.setAttribute('aria-expanded','true');
        if(!loaded){ loadVendors(); }
        dispatch('toonga:open');
      }

      function close(){
        modal.classList.remove('open');
        fab?.setAttribute('aria-expanded','false');
        dispatch('toonga:close');
      }

      fab?.addEventListener('click', open);
      $$('.toonga-modal [data-close]', modal).forEach(el => el.addEventListener('click', close));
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
    })();
  </script>
</body>
</html>
