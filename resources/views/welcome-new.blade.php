
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Toonga Marketplace</title>
  <link rel="icon" type="image/png" href="{{ asset('image/logo.png') }}">
  <link rel="shortcut icon" type="image/png" href="{{ asset('image/logo.png') }}">
  <link rel="apple-touch-icon" href="{{ asset('image/logo.png') }}">
  
  <!-- Mobile Device Detection and Redirect -->
  <script>
    function checkScreenSize() {
      if (window.innerWidth < 1024) {
        window.location.href = '/welcome-mobile';
      }
    }
    
    // Check immediately
    checkScreenSize();
    
    // Check on resize
    window.addEventListener('resize', checkScreenSize);
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <!-- Font Awesome for phone UI icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  @php
    $landingHeroBgSetting = \App\Models\Setting::get('landing_hero_bg');
    $landingHeroBgUrl = $landingHeroBgSetting ? asset('storage/' . $landingHeroBgSetting) : asset('image/bgimage.png');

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
    :root{
      /* base */
      --bg: #0b0d10;
      --bg-deep: #07090c;
      --glass: rgba(255,255,255,0.02);

      /* accents */
      --accent: #f3b93a;
      --accent-strong: #fbbf24;
      --accent-glow: rgba(243,185,58,0.14);
      --muted: #8f98a6;
      --muted-2: #aab3bd;
      --focus-color: rgba(243,185,58,0.1);

      /* shadows */
      --shadow-soft: 0 6px 18px rgba(0,0,0,0.45);
      --shadow-strong: 0 14px 34px rgba(0,0,0,0.55);

      --header-h: 48px;
      --radius: 10px;
      --ease: cubic-bezier(.2,.9,.25,1);

      --container-w: 1100px;
      --trans: 200ms var(--ease);
      --bottom-nav-h: 64px; /* default; overridden on mobile with safe area */

      --font-heading: 'Plus Jakarta Sans', 'Inter', system-ui, -apple-system, 'Segoe UI', sans-serif;
      --font-body: 'Plus Jakarta Sans', 'Inter', system-ui, -apple-system, 'Segoe UI', sans-serif;
    }

    *{box-sizing:border-box;margin:0;padding:0;font-family:var(--font-body);}
    h1,h2,h3,h4,h5,h6{font-family:var(--font-heading);}
    html,body{height:100%;margin:0;background:
      radial-gradient(900px 520px at 12% -10%, rgba(243,185,58,0.12), transparent 60%),
      radial-gradient(800px 520px at 88% 5%, rgba(148,163,184,0.08), transparent 60%),
      linear-gradient(180deg, #0b0d10 0%, #0a0c0f 100%);
      color:#e8eef1;-webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale;-webkit-text-size-adjust:100%;}
    body{padding-top:var(--header-h);transition:background .25s var(--ease);overflow:hidden}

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
      background: #000000;
      border-bottom:1px solid rgba(243,185,58,0.35);
      backdrop-filter: blur(10px) saturate(105%);
      -webkit-backdrop-filter: blur(10px) saturate(105%);
      overflow:visible;
    }
    
    /* Animated gradient border */
    header.site-header::before {
      content: none;
    }
    
    @keyframes borderFlow {
      0% { left: -100%; }
      100% { left: 100%; }
    }
    
    /* Glowing orbs in header background */
    header.site-header::after {
      content: none;
    }
    
    @keyframes orbFloat {
      0%, 100% { transform: translate(0, -50%) scale(1); }
      33% { transform: translate(30px, calc(-50% + 10px)) scale(1.1); }
      66% { transform: translate(-20px, calc(-50% - 5px)) scale(0.9); }
    }
    
    header.site-header.scrolled{
      background: #000000;
      box-shadow: 0 10px 26px rgba(0,0,0,0.65);
      border-bottom-color: rgba(243,185,58,0.45);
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
      content: none;
    }
    
    .logo-wrap:hover {
      transform:translateY(-2px);
    }
    
    .logo-wrap:hover::before {
      content: none;
    }
    
    .logo-badge{
      position:relative;
      padding:8px;
      border-radius:10px;
      background: rgba(243,185,58,0.08);
      border: 1px solid rgba(243,185,58,0.22);
      box-shadow: 0 6px 18px rgba(0,0,0,0.55);
      display:flex;
      align-items:center;
      justify-content:center;
      width:36px;
      height:36px;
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
      box-shadow:0 0 0 2px rgba(0,0,0,0.8);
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
      border-radius:10px;
      border:1px solid rgba(243,185,58,0.18);
      background: rgba(18,20,24,0.85);
      color:#e6eef0;
      cursor:pointer;
      transition:all .2s var(--ease);
      box-shadow: 0 4px 12px rgba(0,0,0,0.45);
      -webkit-tap-highlight-color: transparent;
      font-weight:500;
      font-size:13px;
      position:relative;
      overflow:hidden;
    }
    
    /* Button hover glow effect */
    .hbtn::before {
      content: none;
    }
    
    .hbtn > * {
      position: relative;
      z-index: 1;
    }
    
    .hbtn:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 18px rgba(0,0,0,0.55);
      background: rgba(22,24,28,0.95);
      border-color: rgba(243,185,58,0.35);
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
      background: rgba(12,14,18,0.98);
      box-shadow: 0 18px 40px rgba(0,0,0,0.7);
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
      height:calc(100vh - var(--header-h));
      display:flex;
      align-items:center;
      justify-content:center;
      text-align:center;
      padding:24px 0 12px;
      overflow:hidden;
      background: transparent;
    }
    
    .hero__bg{
      position:absolute;
      inset:0;
      pointer-events:none;
      background:
        linear-gradient(90deg, rgba(4,5,6,0.78) 0%, rgba(4,5,6,0.9) 55%, rgba(4,5,6,0.99) 100%),
        radial-gradient(720px 460px at 28% 40%, rgba(243,185,58,0.1), transparent 62%),
        radial-gradient(500px 360px at 12% 18%, rgba(243,185,58,0.08), transparent 60%),
        radial-gradient(1200px 600px at 60% 60%, rgba(0,0,0,0.85), transparent 65%),
        url('{{ $landingHeroBgUrl }}') center/cover no-repeat;
      opacity:1;
    }
    .orb, .hero__overlay{display:none !important;}

    .hero-content{position:relative;z-index:2;padding:16px;height:100%;display:flex;align-items:center}

    /* Bottom-anchored categories row inside hero */
    .hero-categories{position:absolute;left:50%;transform:translateX(-50%);bottom:24px;z-index:3;width:min(1100px, calc(100% - 40px));min-height:56px}
    .hero-categories .avatar-track{justify-content:center;margin:0}

    /* Two-column layout inside hero */
    .hero-layout{display:flex;align-items:center;gap:44px;margin-top:0;max-width:1240px;margin-left:auto;margin-right:auto;width:100%;height:100%}
    .hero-left{position:relative;z-index:3;flex:0 0 auto;width:min(34vw, 520px);height:min(54vh, 540px);display:flex;align-items:center;justify-content:center;filter:drop-shadow(0 30px 80px rgba(0,0,0,0.55))}
    .hero-right{position:relative;z-index:4;flex:1;min-width:320px;max-width:600px;text-align:left;display:flex;flex-direction:column;gap:10px;max-height:calc(100vh - var(--header-h) - 80px);justify-content:center}

    .eyebrow{
      letter-spacing:0.18em;
      color:var(--accent);
      font-weight:600;
      font-size:13px;
      margin-bottom:20px;
      text-transform:uppercase;
      display:inline-block;
      align-self:flex-start;
      width:fit-content;
      padding:6px 14px;
      border-radius:16px;
      background:rgba(243,185,58,0.12);
      border:1px solid rgba(243,185,58,0.45);
      box-shadow:0 8px 20px rgba(0,0,0,0.45);
    }
    
    @keyframes eyebrowPulse {
      0%, 100% { opacity: 0.8; }
      50% { opacity: 1; }
    }
    
    h1{
      margin:0 0 8px 0;
      font-weight:800;
      font-size:clamp(34px,4.2vw,58px);
      line-height:1.15;
      color:#f4d38d;
      text-shadow:0 14px 40px rgba(0,0,0,0.7);
      letter-spacing: -0.02em;
    }

    .hero-title-sub{
      display:block;
      font-size:clamp(18px,2.6vw,30px);
      font-weight:700;
      color:#f4d38d;
      letter-spacing:-0.01em;
      margin-top:4px;
    }
    
    .highlight{
      color:var(--accent);
      font-weight:700;
      background: linear-gradient(135deg, #fff2cc, #f5c04f, #f3b93a);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }
    
    @keyframes highlightShimmer {
      0%, 100% { filter: drop-shadow(0 0 20px var(--accent-glow)); }
      50% { filter: drop-shadow(0 0 40px var(--accent-glow)); }
    }
    
    .lead{
      margin:0 0 8px 0;
      color:#bfc7d4;
      font-size:clamp(15px,1.8vw,19px);
      line-height:1.65;
      font-weight:400;
      max-width:520px;
      text-shadow:0 8px 24px rgba(0,0,0,0.6);
    }

    .hero-proceed{
      display:inline-flex;
      align-items:center;
      gap:8px;
      margin:0 0 6px 0;
      font-size:13px;
      font-weight:700;
      letter-spacing:0.08em;
      text-transform:uppercase;
      color:var(--accent);
      align-self:flex-start;
      width:fit-content;
      border:1px solid rgba(243,185,58,0.4);
      padding:8px 14px;
      border-radius:999px;
      background:rgba(243,185,58,0.08);
      transition:all .2s var(--ease);
    }
    .hero-proceed:hover{
      transform:translateY(-1px);
      border-color:rgba(243,185,58,0.7);
      background:rgba(243,185,58,0.16);
    }

    .hero-downloads{
      margin-top:8px;
      display:flex;
      flex-direction:column;
      gap:10px;
      max-width:420px;
      align-items:flex-start;
    }

    .store-buttons{
      display:flex;
      flex-wrap:wrap;
      align-items:center;
      gap:12px;
    }
    .store-buttons a{
      display:inline-flex;
      align-items:center;
      justify-content:center;
      padding:3px;
      border-radius:14px;
      background:rgba(12,14,18,0.75);
      border:1px solid rgba(255,255,255,0.08);
      box-shadow:0 12px 26px rgba(0,0,0,0.55);
      transition:all .2s var(--ease);
    }
    .store-buttons a:hover{
      transform:translateY(-2px);
      border-color:rgba(243,185,58,0.45);
      box-shadow:0 16px 32px rgba(0,0,0,0.65);
    }

    .store-buttons--center{justify-content:center;}

    .store-button{
      display:flex;
      align-items:center;
      gap:14px;
      padding:14px 20px;
      border-radius:12px;
      border:1px solid rgba(148,163,184,0.2);
      background:rgba(12,14,18,0.92);
      color:#f8fafc;
      min-width:180px;
      text-align:left;
      box-shadow:0 10px 22px rgba(0,0,0,0.5);
      transition:all .2s var(--ease);
      backdrop-filter:blur(10px);
    }

    .store-button svg{
      width:26px;
      height:26px;
      flex-shrink:0;
    }

    .store-button span{
      display:block;
      font-size:12px;
      font-weight:500;
      letter-spacing:.08em;
      text-transform:uppercase;
      color:#b8c1d0;
    }

    .store-button strong{
      display:block;
      font-size:15px;
      font-weight:700;
      color:#f7fafb;
      letter-spacing:.01em;
    }

    .store-button:hover{
      transform:translateY(-2px);
      border-color:rgba(243,185,58,0.4);
      box-shadow:0 16px 30px rgba(0,0,0,0.6);
      background:rgba(16,18,22,0.98);
    }

    .store-button--apple{
      background:rgba(15,17,23,0.92);
    }

    .store-button--google{
      background:rgba(15,17,23,0.92);
    }

    .hero-benefits{
      margin:0 0 8px 0;
      padding:0;
      list-style:none;
      display:grid;
      gap:8px;
      grid-template-columns:repeat(2, minmax(0,1fr));
      max-width:520px;
    }

    .hero-benefits li{
      display:flex;
      align-items:flex-start;
      gap:10px;
      font-size:12.5px;
      color:#eadfca;
      line-height:1.45;
      font-weight:400;
    }

    .hero-benefits i{
      color:var(--accent);
      font-size:14px;
      margin-top:2px;
      flex-shrink:0;
    }

    .hero-metrics{
      display:flex;
      flex-wrap:wrap;
      gap:12px;
    }

    .metric-card{
      flex:0 0 auto;
      min-width:140px;
      padding:12px 14px;
      border-radius:12px;
      border:1px solid rgba(148,163,184,0.2);
      background:rgba(12,14,18,0.75);
      box-shadow:0 8px 18px rgba(0,0,0,0.45);
    }

    .metric-value{
      display:block;
      font-size:18px;
      font-weight:600;
      color:#fef3c7;
      margin-bottom:4px;
    }

    .metric-label{
      font-size:11px;
      color:#9ca3af;
      letter-spacing:.05em;
      text-transform:uppercase;
    }

              <p class="hero-disclaimer">Available on iOS and Android - Free to download - Kigali-first experiences</p>
      font-size:10px;
      color:#94a3b8;
      line-height:1.6;
      margin-top:4px;
      font-weight:400;
    }

    /* Enhanced avatar track with artistic styling */
    .avatar-track{
      display:flex;
      gap:12px;
      justify-content:center;
      flex-wrap:wrap;
      overflow:hidden;
      padding:12px 8px;
      margin-top:0;
      backdrop-filter: blur(6px);
      border-radius:16px;
    }
    
    .avatar-item{
      display:inline-block;
      transition:transform .35s var(--ease);
      position:relative;
      text-decoration:none;
      opacity:1;
      background: rgba(12,14,18,0.7);
      border:1px solid rgba(255,255,255,0.06);
      border-radius:16px;
      padding:6px;
      box-shadow:0 10px 24px rgba(0,0,0,0.35);
    }
    
    .avatar-item::before { content: none; }
    
    .avatar-item:hover {
      transform: translateY(-2px);
    }
    
    .avatar-item:hover::before {
      opacity: 1;
    }
    
    .ring{
      display:inline-flex;
      align-items:center;
      justify-content:center;
      padding: 10px 18px;
      border-radius:12px;
      background:rgba(10,12,16,0.9);
      border: 1px solid rgba(243,185,58,0.22);
      box-shadow: 0 8px 18px rgba(0,0,0,0.5);
      transition: all 0.25s cubic-bezier(.2,.9,.25,1);
      color: #dbe2ec;
      font-weight: 600;
      font-size: 13px;
      text-transform: lowercase;
      letter-spacing: 0.2px;
      min-width: 90px;
      height: 38px;
      backdrop-filter: blur(8px);
    }
    
    .ring:hover {
      background:rgba(14,16,20,0.95);
      box-shadow: 0 12px 24px rgba(0,0,0,0.6);
      color: var(--accent);
      border-color: rgba(243,185,58,0.4);
      transform: translateY(-2px);
    }

    .team-access-dropdown{
      position:relative;
      display:inline-block;
    }
    
    .team-dropdown-toggle{
      display:inline-flex;
      align-items:center;
      gap:8px;
      padding:10px 18px;
      border-radius:12px;
      border:1px solid rgba(243,185,58,0.35);
      background:linear-gradient(135deg, #0a0a0a, #000000);
      color:#ffffff;
      font-size:13px;
      font-weight:600;
      cursor:pointer;
      letter-spacing:0.3px;
      box-shadow:0 8px 22px rgba(0,0,0,0.55), inset 0 1px 0 rgba(255,255,255,0.04);
      transition:all .3s var(--ease);
      min-width:180px;
      justify-content:space-between;
    }
    
    .team-dropdown-toggle:hover{
      background:linear-gradient(135deg, #111111, #050505);
      border-color:rgba(243,185,58,0.5);
      transform:translateY(-1px);
      box-shadow:0 12px 30px rgba(0,0,0,0.6),0 0 18px rgba(243,185,58,0.25),inset 0 1px 0 rgba(255,255,255,0.08);
    }
    
    .team-dropdown-icon{
      font-size:10px;
      transition:transform .3s var(--ease);
    }
    
    .team-access-dropdown.open .team-dropdown-icon{
      transform:rotate(180deg);
    }
    
    .team-dropdown-menu{
      position:absolute;
      bottom:calc(100% + 8px);
      left:50%;
      transform:translateX(-50%);
      min-width:200px;
      background:linear-gradient(135deg, rgba(15,15,15,0.98), rgba(20,18,15,0.98));
      border:1px solid rgba(243,185,58,0.25);
      border-radius:14px;
      box-shadow:0 -16px 48px rgba(0,0,0,0.8), 0 0 0 1px rgba(255,255,255,0.03);
      backdrop-filter:blur(16px);
      overflow:hidden;
      opacity:0;
      visibility:hidden;
      transform:translateX(-50%) translateY(8px);
      transition:all .3s var(--ease);
      z-index:100;
    }
    
    .team-access-dropdown.open .team-dropdown-menu{
      opacity:1;
      visibility:visible;
      transform:translateX(-50%) translateY(0);
    }
    
    .team-dropdown-item{
      display:block;
      padding:12px 16px;
      color:#e9eef0;
      text-decoration:none;
      font-size:13px;
      font-weight:500;
      transition:all .2s var(--ease);
      border-bottom:1px solid rgba(243,185,58,0.08);
      text-align:center;
    }
    
    .team-dropdown-item:last-child{
      border-bottom:none;
    }
    
    .team-dropdown-item:hover{
      background:rgba(243,185,58,0.08);
      color:var(--accent);
    }

    .app-highlight{
      position:relative;
      padding:80px 0;
      background:linear-gradient(180deg, rgba(10,12,16,0.95) 0%, rgba(4,6,10,0.95) 100%);
      overflow:hidden;
    }

    .app-highlight::after{
      display:none;
    }

    .app-highlight__layout{
      display:flex;
      align-items:center;
      gap:60px;
    }

    .app-highlight__copy{flex:1;}

    .app-highlight__copy h2{
      font-size:clamp(32px,4.2vw,46px);
      color:#f8fafc;
      margin-bottom:16px;
      letter-spacing:-0.01em;
    }

    .app-highlight__copy p{
      font-size:16px;
      color:#cbd5f5;
      line-height:1.75;
      max-width:520px;
    }

    .app-highlight__list{
      margin-top:24px;
      display:grid;
      gap:14px;
      list-style:none;
      padding:0;
    }

    .app-highlight__list li{
      display:flex;
      align-items:flex-start;
      gap:12px;
      color:#d1d8e6;
      font-size:15px;
      line-height:1.6;
    }

    .app-highlight__list i{
      color:var(--accent);
      font-size:16px;
      margin-top:2px;
      flex-shrink:0;
    }

    .app-highlight__card{
      flex:1;
      background:rgba(12,15,19,0.9);
      border:1px solid rgba(148,163,184,0.25);
      border-radius:20px;
      padding:32px;
      box-shadow:0 18px 45px rgba(0,0,0,0.5);
      display:grid;
      gap:20px;
    }

    .app-highlight__badge{
      display:inline-flex;
      align-items:center;
      gap:6px;
      padding:6px 12px;
      border-radius:999px;
      background:rgba(243,185,58,0.12);
      border:1px solid rgba(243,185,58,0.25);
      font-size:11px;
      text-transform:uppercase;
      letter-spacing:.14em;
      color:#fcd34d;
      width:max-content;
    }

    .app-highlight__stat{
      font-size:clamp(32px,4vw,44px);
      font-weight:700;
      color:#fef3c7;
      letter-spacing:-0.01em;
    }

    .app-highlight__sub{
      font-size:16px;
      color:#e2e8f0;
      line-height:1.6;
    }

    .app-highlight__card-grid{
      display:grid;
      gap:18px;
    }

    .app-highlight__mini{
      padding:16px;
      border-radius:16px;
      background:rgba(10,12,16,0.8);
      border:1px solid rgba(148,163,184,0.2);
      box-shadow:0 12px 28px rgba(0,0,0,0.4);
    }

    .app-highlight__mini h3{
      font-size:16px;
      color:#f8fafc;
      margin-bottom:6px;
      font-weight:600;
    }

    .app-highlight__mini p{
      font-size:13px;
      color:#cbd5f5;
      line-height:1.6;
    }

    .app-feature-grid{
      padding:70px 0 90px;
      background:#05070c;
    }

    .app-feature-head{
      text-align:center;
      max-width:640px;
      margin:0 auto 48px;
    }

    .app-feature-head h2{
      font-size:clamp(32px,4vw,42px);
      color:#f8fafc;
      margin-bottom:12px;
    }

    .app-feature-head p{
      color:#cbd5f5;
      font-size:16px;
      line-height:1.7;
    }

    .feature-grid{
      display:grid;
      gap:24px;
      grid-template-columns:repeat(3, minmax(0, 1fr));
    }

    .feature-card{
      background:rgba(12,15,19,0.9);
      border:1px solid rgba(148,163,184,0.25);
      border-radius:20px;
      padding:26px;
      box-shadow:0 18px 45px rgba(0,0,0,0.5);
      display:flex;
      flex-direction:column;
      gap:12px;
      transition:transform .25s var(--ease), box-shadow .25s var(--ease);
    }

    .feature-card:hover{
      transform:translateY(-4px);
      box-shadow:0 26px 60px rgba(243,185,58,0.18);
      border-color:rgba(243,185,58,0.4);
    }

    .feature-card i{
      font-size:22px;
      color:var(--accent);
    }

    .feature-card h3{
      font-size:18px;
      color:#f8fafc;
    }

    .feature-card p{
      font-size:14px;
      color:#cbd5f5;
      line-height:1.7;
      flex:1;
    }

    .app-cta-bar{
      padding:70px 0 90px;
      background:#070a11;
      border-top:1px solid rgba(148,163,184,0.15);
      text-align:center;
    }

    .app-cta-bar h2{
      font-size:clamp(30px,3.6vw,40px);
      color:#f8fafc;
      margin-bottom:16px;
    }

    .app-cta-bar p{
      font-size:16px;
      color:#cbd5f5;
      margin-bottom:28px;
    }

    @media (max-width: 1023px) {
      .hero-downloads{margin-left:auto;margin-right:auto;}
      .hero-metrics{justify-content:center;}
      .app-highlight__layout{flex-direction:column;text-align:center;}
      .app-highlight__copy p{margin:0 auto;}
      .app-highlight__list{justify-items:center;}
      .app-highlight__card{width:100%;}
    }

    @media (max-width: 900px) {
      .feature-grid{grid-template-columns:repeat(2, minmax(0, 1fr));}
    }

    @media (max-width: 640px) {
      .store-buttons{justify-content:center;}
      .hero-metrics{justify-content:center;}
      .feature-grid{grid-template-columns:1fr;}
      .metric-card{min-width:130px;}
    }





    @media (max-width: 767px) {
      .featured-icon {
        font-size: 24px;
        color: var(--accent);
      }
      .cards-track {
        display:flex; gap:12px; overflow-x:auto; padding: 8px 2px calc(var(--bottom-nav-h) + 14px); scroll-snap-type: x mandatory;
        -webkit-overflow-scrolling: touch;
      }
      .cards-track::-webkit-scrollbar { height: 0; }
      .cat-card { 
        scroll-snap-align: start; 
        display: block; 
        min-width: 88vw; 
        max-width: 560px; 
        margin-left: 10px; 
        background: linear-gradient(135deg, rgba(30,30,30,0.6), rgba(20,20,20,0.8));
        border: 1px solid rgba(243,185,58,0.3); 
        border-radius: 18px; 
        box-shadow: 
          0 14px 36px rgba(0,0,0,0.6),
          0 0 20px rgba(243,185,58,0.1);
        overflow: hidden; 
        position: relative;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
      }
      
      .cat-card::before {
        content: '';
        position: absolute;
        inset: -2px;
        background: linear-gradient(45deg, var(--accent), transparent, var(--accent-strong), transparent);
        border-radius: 20px;
        opacity: 0;
        transition: opacity 0.4s ease;
        z-index: -1;
        animation: borderFlow 3s linear infinite;
      }
      
      .cat-card:hover::before {
        opacity: 0.3;
      }
      
      .cat-card:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: 
          0 25px 50px rgba(0,0,0,0.8),
          0 0 40px rgba(243,185,58,0.3);
        border-color: rgba(243,185,58,0.6);
      }
      
      /* Responsive card height: clamp to viewport while reserving space for hero text, chips, and bottom nav */
      .cat-card .card-img-wrap{
        position: relative;
        width: 100%;
        height: var(--card-img-h, clamp(260px, calc(100vh - var(--bottom-nav-h) - 220px), 520px));
        box-sizing: border-box;
        --flame-pad: 16px;
        padding: var(--flame-pad);
        background:
          radial-gradient(120% 90% at 20% 15%, rgba(243,185,58,0.14), transparent 55%),
          radial-gradient(120% 90% at 80% 85%, rgba(255,107,0,0.08), transparent 55%),
          linear-gradient(135deg, rgba(243,185,58,0.10), rgba(0,0,0,0));
        border-bottom: 1px solid rgba(243,185,58,0.18);
        border-radius: 18px 18px 0 0;
        overflow: hidden;
      }

      /* Visible inner frame ring so the flame edge is always seen */
      .cat-card .card-img-wrap::before{
        content:'';
        position:absolute;
        inset: calc(var(--flame-pad) - 1px);
        border-radius: 14px;
        border: 1px solid rgba(243,185,58,0.35);
        box-shadow:
          inset 0 0 0 1px rgba(0,0,0,0.35),
          0 0 14px rgba(243,185,58,0.10);
        pointer-events:none;
        opacity: 0.95;
      }

      /* Inner clip so image hover zoom never covers the frame padding */
      .cat-card .card-img-inner{
        position: relative;
        width: 100%;
        height: 100%;
        overflow: hidden;
        border-radius: 14px;
        background:#000;
      }

      .cat-card .card-img { 
        width: 100%; 
        height: 100%;
        object-fit: cover; 
        display: block;
        transition: transform 0.4s ease, filter 0.4s ease;
      }
      
      .cat-card:hover .card-img {
        transform: scale(1.05);
        filter: brightness(1.1) saturate(1.2);
      }

      .cat-card:hover .card-img-wrap::before{
        border-color: rgba(243,185,58,0.55);
        box-shadow:
          inset 0 0 0 1px rgba(0,0,0,0.35),
          0 0 22px rgba(243,185,58,0.18);
      }
      
      /* Flame animation overlay for images */
      .cat-card .card-img-inner::after {
        content: '';
        position: absolute;
        inset: 1px;
        background: radial-gradient(
          circle at 30% 70%,
          rgba(255, 107, 0, 0.3) 0%,
          rgba(255, 165, 0, 0.2) 25%,
          rgba(243, 185, 58, 0.1) 50%,
          transparent 70%
        );
        opacity: 0;
        transition: opacity 0.4s ease;
        animation: flameFlicker 2s ease-in-out infinite alternate;
        pointer-events: none;
      }
      
      .cat-card:hover .card-img-inner::after {
        opacity: 1;
      }
      
      @keyframes flameFlicker {
        0% { 
          transform: scale(1) rotate(0deg);
          opacity: 0.6;
        }
        25% {
          transform: scale(1.05) rotate(1deg);
          opacity: 0.8;
        }
        50% {
          transform: scale(0.95) rotate(-1deg);
          opacity: 0.7;
        }
        75% {
          transform: scale(1.02) rotate(0.5deg);
          opacity: 0.9;
        }
        100% { 
          transform: scale(1) rotate(0deg);
          opacity: 0.6;
        }
      }
      
      .cat-card .card-body { 
        padding: 14px 16px; 
        display: flex; 
        align-items: center; 
        justify-content: space-between;
        background: linear-gradient(135deg, rgba(15,15,15,0.95), rgba(25,20,15,0.95));
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
      }
      
      .cat-card .card-title { 
        font-size: 17px; 
        font-weight: 800; 
        color: #f7fafb;
        text-shadow: 0 2px 8px rgba(0,0,0,0.5);
        background: linear-gradient(135deg, #fef3c7, var(--accent-strong), #fde68a);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
      }
      
      .cat-card .card-cta { 
        font-size: 12px; 
        color: #111; 
        background: linear-gradient(135deg, var(--accent), var(--accent-strong));
        padding: 8px 16px; 
        border-radius: 999px; 
        font-weight: 800;
        border: 1px solid rgba(0,0,0,0.2);
        box-shadow: 
          0 4px 14px rgba(0,0,0,0.3),
          inset 0 1px 0 rgba(255,255,255,0.2);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
      }
      
      .cat-card .card-cta::before {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, rgba(255,255,255,0.2), transparent);
        opacity: 0;
        transition: opacity 0.3s ease;
      }
      
      .cat-card .card-cta:hover {
        transform: translateY(-2px) scale(1.05);
        box-shadow: 
          0 8px 25px rgba(0,0,0,0.4),
          0 0 20px rgba(243,185,58,0.4),
          inset 0 1px 0 rgba(255,255,255,0.3);
      }
      
      .cat-card .card-cta:hover::before {
        opacity: 1;
      }

      /* Category chips above cards */
      .chips-track { display:flex; gap:10px; overflow-x:auto; -webkit-overflow-scrolling: touch; padding: 4px 2px 0; }
      .chips-track::-webkit-scrollbar { height: 0; }
      .chip { flex: 0 0 auto; padding: 8px 12px; border-radius: 999px; background: rgba(255,255,255,0.06); border:1px solid rgba(243,185,58,0.25); color:#e8eef1; font-size:12px; font-weight:700; }
      .chip.active { background: rgba(243,185,58,0.25); color:#111; }
      
      @keyframes borderFlow {
        0% { 
          background: linear-gradient(0deg, var(--accent), transparent, var(--accent-strong), transparent);
        }
        25% { 
          background: linear-gradient(90deg, var(--accent), transparent, var(--accent-strong), transparent);
        }
        50% { 
          background: linear-gradient(180deg, var(--accent), transparent, var(--accent-strong), transparent);
        }
        75% { 
          background: linear-gradient(270deg, var(--accent), transparent, var(--accent-strong), transparent);
        }
        100% { 
          background: linear-gradient(360deg, var(--accent), transparent, var(--accent-strong), transparent);
        }
      }

      /* Make dropdowns and sheets more tappable */
      .hbtn { min-height: 36px; }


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
      .hero-left{width:min(70vw, 520px);height:min(54vh, 560px)}
      .hero-right{text-align:center;align-items:center}
      .avatar-track{justify-content:center}
    }
    @media (max-height:820px){
      .hero-left{width:min(30vw, 440px);height:min(40vh, 420px)}
      .hero-benefits li:last-child{display:none}
      .store-buttons img{height:34px !important}
    }
    @media (max-width:900px){
      .hero-benefits{grid-template-columns:1fr}
    }
    @media (max-height:760px){
      .hero{padding:16px 0 8px}
      .hero-left{width:min(28vw, 400px);height:min(36vh, 380px)}
      .hero-right{gap:6px}
      h1{font-size:clamp(24px,3.4vw,38px)}
      .hero-title-sub{font-size:clamp(16px,2.1vw,22px)}
      .lead{font-size:clamp(13px,1.5vw,16px)}
      .hero-benefits li{font-size:11px}
      .hero-disclaimer{display:none}
    }

    /* ===================== Phone stack styles ===================== */
    .phone{
      position:absolute;
      width:360px;
      height:720px;
      background:linear-gradient(180deg, #1d2026 0%, #12151a 100%);
      border-radius:44px;
      padding:12px;
      box-shadow:
        0 60px 120px rgba(0,0,0,0.7),
        0 24px 50px rgba(0,0,0,0.6), 
        inset 0 1px 1px rgba(255,255,255,0.08);
      border:1px solid rgba(255,255,255,0.06);
      transition:all 0.6s cubic-bezier(0.2,0.8,0.2,1), opacity 0.4s ease;
      cursor:pointer;
      transform-style:preserve-3d;
      backface-visibility:hidden;
      transform-origin:center center;
      will-change: transform, opacity;
      display:none;
      opacity:0;
      pointer-events:none;
    }
    
    .phone2{
      position:absolute;
      width:360px;
      height:720px;
      background:transparent;
      border-radius:38px;
      padding:0;
      box-shadow:0 60px 120px rgba(0,0,0,0.7),0 24px 50px rgba(0,0,0,0.6);
      border:1px solid rgba(255,255,255,0.05);
      transition:all 0.6s cubic-bezier(0.2,0.8,0.2,1), opacity 0.4s ease;
      cursor:pointer;
      transform-style:preserve-3d;
      backface-visibility:hidden;
      transform-origin:center center;
      will-change: transform, opacity;
      display:none;
      opacity:0;
      pointer-events:none;
    }
    
    .phone-showcase{position:relative;width:1400px;height:760px;transform-style:preserve-3d;perspective:2200px;opacity:0;transform:translateY(14px) scale(.98);transition:opacity .55s var(--ease), transform .55s var(--ease);isolation:isolate}
    .phones-wrap.loaded .phone-showcase{opacity:1;transform:none}

    .phone-1{top:50%;left:0px;transform:translateY(-50%) perspective(2000px) rotateY(35deg) rotateX(0deg) scale(0.95);z-index:1}
    .phone-2{top:50%;left:210px;transform:translateY(-50%) perspective(2000px) rotateY(28deg) rotateX(0deg) scale(0.98);z-index:2}
    .phone-3{top:50%;left:420px;transform:translateY(-50%) perspective(2000px) rotateY(20deg) rotateX(0deg) scale(1);z-index:3}
    .phone-4{top:50%;left:630px;transform:translateY(-50%) perspective(2000px) rotateY(12deg) rotateX(0deg) scale(1.02);z-index:4}
    .phone-5{top:50%;left:840px;transform:translateY(-50%) perspective(2000px) rotateY(5deg) rotateX(0deg) scale(1.05);z-index:5}

    .phone:hover, .phone2:hover{
      transform:translateY(-50%) perspective(1800px) rotateY(0deg) rotateX(0deg) translateZ(80px) scale(1.06);
      box-shadow:
        0 90px 160px rgba(0,0,0,0.75),
        0 0 60px rgba(243,185,58,0.22);
      z-index:150 !important;
    }

    .phone-screen{width:100%;height:100%;background:#08090b;border-radius:36px;overflow:hidden;position:relative;box-shadow:inset 0 0 18px rgba(0,0,0,0.7)}
    .dynamic-island{position:absolute;top:12px;left:50%;transform:translateX(-50%);width:120px;height:34px;background:#050507;border-radius:24px;z-index:100;display:flex;align-items:center;justify-content:space-around;padding:0 15px;box-shadow:0 6px 16px rgba(0,0,0,0.85)}
    .island-dot{width:8px;height:8px;background:#f3b93a;border-radius:50%;animation:islandPulse 2s infinite}
    @keyframes islandPulse{0%,100%{opacity:1;transform:scale(1)}50%{opacity:.5;transform:scale(.8)}}
    .island-camera{width:12px;height:12px;background:#1a1a1a;border-radius:50%;border:2px solid #333}

    .status-bar{height:60px;background:linear-gradient(135deg,#f3b93a 0%,#f5c04f 100%);display:flex;align-items:center;justify-content:space-between;padding:0 24px;color:#111;font-size:12px;font-weight:700;letter-spacing:0.03em;position:relative;z-index:2}
    .status-left,.status-right{display:flex;align-items:center;gap:10px}

    .screen-content{height:calc(100% - 60px);overflow:hidden;background:#000;position:relative}

    /* Phone background image should sit inside a framed viewport (not under the bottom nav) */
    .screen-bg-link{
      position:absolute;
      inset:0;
      z-index:1;
      display:block;
      cursor:pointer;
    }

    .screen-bg-wrap{
      position:absolute;
      inset:0;
      border-radius:0;
      overflow:hidden;
      background:#000;
      box-shadow:none;
      z-index:0;
    }

    .screen-bg{position:absolute;inset:0;width:100%;height:100%;object-fit:fill;object-position:center;z-index:0}

    .bottom-nav{position:absolute;bottom:0;left:0;right:0;background:#f3b93a;display:flex;justify-content:space-around;padding:12px 0 18px;box-shadow:0 -8px 22px rgba(0,0,0,0.35);z-index:2}
    .nav-item{display:flex;flex-direction:column;align-items:center;color:rgba(0,0,0,0.6);font-size:10px;font-weight:700;transition:all .3s ease;cursor:pointer}
    .nav-item i{font-size:18px;margin-bottom:4px}
    .nav-item.active{color:#000}
    .nav-item.active i{transform:scale(1.15)}

    /* Wrapper to scale all layered phones as a group */
    .phones-wrap{position:relative;transform-origin:center center;z-index:2;will-change:transform}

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
                      <a class="screen-bg-link" href="#" aria-label="Open category">
                        <div class="screen-bg-wrap">
                          <img class="screen-bg" src="{{ $landingLayerImages['beverage'] }}" alt="Beverage">
                        </div>
                      </a>
                      <div class="bottom-nav">
                        <div class="nav-item active"><i class="fas fa-home"></i><span>Home</span></div>
                        <a class="nav-item nav-fire" href="#" aria-label="Open category"><i class="fas fa-fire"></i><span>Trending</span></a>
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
                      <a class="screen-bg-link" href="#" aria-label="Open category">
                        <div class="screen-bg-wrap">
                          <img class="screen-bg" src="{{ $landingLayerImages['nightlife'] }}" alt="Night Life">
                        </div>
                      </a>
                      <div class="bottom-nav">
                        <div class="nav-item"><i class="fas fa-home"></i><span>Home</span></div>
                        <a class="nav-item nav-fire active" href="#" aria-label="Open category"><i class="fas fa-fire"></i><span>Trending</span></a>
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
                      <a class="screen-bg-link" href="#" aria-label="Open category">
                        <div class="screen-bg-wrap">
                          <img class="screen-bg" src="{{ $landingLayerImages['travel'] }}" alt="Travel">
                        </div>
                      </a>
                      <div class="bottom-nav">
                        <div class="nav-item"><i class="fas fa-home"></i><span>Home</span></div>
                        <a class="nav-item nav-fire" href="#" aria-label="Open category"><i class="fas fa-fire"></i><span>Trending</span></a>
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
                      <a class="screen-bg-link" href="#" aria-label="Open category">
                        <div class="screen-bg-wrap">
                          <img class="screen-bg" src="{{ $landingLayerImages['electronics'] }}" alt="Electronics">
                        </div>
                      </a>
                      <div class="bottom-nav">
                        <div class="nav-item"><i class="fas fa-home"></i><span>Home</span></div>
                        <a class="nav-item nav-fire" href="#" aria-label="Open category"><i class="fas fa-fire"></i><span>Trending</span></a>
                        <div class="nav-item"><i class="fas fa-star"></i><span>Premium</span></div>
                        <div class="nav-item active"><i class="fas fa-user"></i><span>Profile</span></div>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Phone 5 (frameless) -->
                <div class="phone2 phone-5">
                  <div class="phone-screen">
                    <div class="dynamic-island">
                      <div class="island-dot"></div>
                      <div class="island-camera"></div>
                    </div>
                    <div class="status-bar">
                      <div class="status-left"><i class="fas fa-arrow-left"></i><span>Cars</span></div>
                      <div class="status-right"><i class="fas fa-search"></i><i class="fas fa-shopping-bag"></i></div>
                    </div>
                    <div class="screen-content">
                      <a class="screen-bg-link" href="#" aria-label="Open category">
                        <div class="screen-bg-wrap">
                          <img class="screen-bg" src="{{ $landingLayerImages['cars'] }}" alt="Cars">
                        </div>
                      </a>
                      <div class="bottom-nav">
                        <div class="nav-item"><i class="fas fa-home"></i><span>Home</span></div>
                        <a class="nav-item nav-fire" href="#" aria-label="Open category"><i class="fas fa-fire"></i><span>Trending</span></a>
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
            <div class="eyebrow" id="hero-eyebrow">DOWNLOAD THE APP</div>
            <h1 id="hero-title"><span class="highlight">SAVE</span> <span class="hero-title-sub">WHILE SPENDING</span></h1>
            <p class="lead" id="hero-lead">Unlock nightlife, premium offers, and instant rewards with our native app experience built for Kigali.</p>
            <a id="hero-proceed" class="hero-proceed" href="#" aria-label="Proceed to category">Browse categories</a>
            <ul class="hero-benefits">
              <li><i class="fas fa-check-circle"></i>Earn and redeem Toonga Miles automatically on every purchase.</li>
              <li><i class="fas fa-check-circle"></i>Pay securely with Toonga Pay and track deliveries in real time.</li>
              <li><i class="fas fa-check-circle"></i>Unlock priority access to limited events, drops, and flash deals.</li>
            </ul>
            <div class="hero-downloads">
              <div class="store-buttons">
                <a href="https://apps.apple.com/app/toonga" target="_blank" rel="noopener noreferrer" aria-label="Download Toonga on the App Store">
                  <img src="https://developer.apple.com/assets/elements/badges/download-on-the-app-store.svg" alt="Download on the App Store" style="height: 40px;">
                </a>
                <a href="https://play.google.com/store/apps" target="_blank" rel="noopener noreferrer" aria-label="Get Toonga on Google Play">
                  <img src="https://upload.wikimedia.org/wikipedia/commons/7/78/Google_Play_Store_badge_EN.svg" alt="Get it on Google Play" style="height: 40px;">
                </a>
              </div>
              <p class="hero-disclaimer">Available on iOS and Android - Free to download - Kigali-first experiences</p>
            </div>
          </div>
        </div>
      </div>

    </section>

  </main>
  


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
      const landingImages = @json($landingLayerImages);
      const fallbackLandingImage = landingImages.beverage || Object.values(landingImages)[0] || '';
      const categoryImageMap = {
        beverage: landingImages.beverage,
        travel: landingImages.travel,
        cars: landingImages.cars,
        houses: landingImages.housing,
        housing: landingImages.housing,
        nightlife: landingImages.nightlife,
        'night-life': landingImages.nightlife,
        electronics: landingImages.electronics
      };

      function buildAvatars(cats) {
        const known = categoryImageMap;

        function normalizeKey(k){
          const s = String(k || '').toLowerCase();
          if (s.includes('night')) return 'nightlife';
          if (s.includes('house') || s.includes('home') || s.includes('housing')) return 'housing';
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
          const img = known[key] || fallbackLandingImage;
          
          // All buttons will be text-only now
          const hasImage = false;
          const ringClass = 'ring no-image';

          const a = document.createElement('a');
          const targetHref = (key === 'nightlife') ? '/reels' : ('/categories/' + rawKey);
          a.href = targetHref;
          a.className = 'avatar-item';
          a.title = name;
          // Create simple button
          const button = document.createElement('div');
          button.className = 'ring';
          button.textContent = name.toLowerCase();
          a.appendChild(button);

          if (hasImage) {
            const imgEl = a.querySelector('img');
            if (imgEl) {
              imgEl.addEventListener('error', () => {
                imgEl.src = fallbackLandingImage;
              }, { once: true });
            }
          }

          elCatAvatars.appendChild(a);
        });
      }

      function buildCards(cats) {
        if (!elCatCards) return;
        elCatCards.innerHTML = '';
        const known = categoryImageMap;
        function normalizeKey(k){
          const s = String(k || '').toLowerCase();
          if (s.includes('night')) return 'nightlife';
          if (s.includes('house') || s.includes('home') || s.includes('housing')) return 'housing';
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
          const img = known[key] || fallbackLandingImage;
          const href = (key === 'nightlife') ? '/reels' : ('/categories/' + rawKey);
          const a = document.createElement('a');
          a.className = 'cat-card';
          a.href = href;
          a.setAttribute('data-cat', rawKey);
          a.innerHTML = `
            <div class="card-img-wrap">
              <div class="card-img-inner">
                <img class="card-img" src="${img}" alt="${name}">
              </div>
            </div>
            <div class="card-body">
              <div class="card-title">${name}</div>
              <div class="card-cta">Explore</div>
            </div>
          `;
          const imgEl = a.querySelector('img');
          imgEl?.addEventListener('error', () => { imgEl.src = fallbackLandingImage; }, { once: true });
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
          const right = document.querySelector('.hero-right');
          const rightH = (right?.offsetHeight || 0);
          const extra = 34; // small breathing space
          let target = window.innerHeight - rightH - extra;
          // Reserve space for card body area (~56px)
          target -= 56;
          const min = 260, max = 520;
          target = Math.max(min, Math.min(max, target));
          document.documentElement.style.setProperty('--card-img-h', target + 'px');
        } catch (e) { /* ignore */ }
      }

      function normalizeKey(k){
        const s = String(k || '').toLowerCase();
        if (s.includes('night')) return 'nightlife';
        if (s.includes('house') || s.includes('home') || s.includes('housing')) return 'housing';
        if (s.includes('car') || s.includes('auto')) return 'cars';
        if (s.includes('travel') || s.includes('tour') || s.includes('trip')) return 'travel';
        if (s.includes('electro') || s.includes('gadget') || s.includes('tech')) return 'electronics';
        if (s.includes('bever') || s.includes('drink') || s.includes('wine') || s.includes('spirit')) return 'beverage';
        return s;
      }

      function assignCategoriesToLayers(cats) {
        const phones = document.querySelectorAll('.phone, .phone2');
        const known = categoryImageMap;
        phones.forEach((phone, index) => {
          if (index < cats.length) {
            const cat = cats[index];
            const key = normalizeKey(cat.slug || cat.name);
            const img = phone.querySelector('.screen-bg');
            if (img) {
              img.src = known[key] || fallbackLandingImage;
              img.alt = cat.name;
            }
            const bgLink = phone.querySelector('.screen-bg-link');
            if (bgLink) {
              const href = (key === 'nightlife') ? '/reels' : ('/categories/' + key);
              bgLink.setAttribute('href', href);
              bgLink.setAttribute('aria-label', 'Open ' + cat.name);
            }
            const status = phone.querySelector('.status-bar .status-left span');
            if (status) {
              status.textContent = cat.name;
            }
            phone.setAttribute('data-cat-slug', key);
            const href = (key === 'nightlife') ? '/reels' : ('/categories/' + key);
            phone.querySelectorAll('.nav-fire').forEach((link) => {
              link.setAttribute('href', href);
              link.setAttribute('data-cat', key);
              link.setAttribute('aria-label', 'Open ' + cat.name);
            });
          } else {
            // Hide extra phones if more phones than categories
            phone.style.display = 'none';
          }
        });
      }

      function updatePhoneLayers() {
        // Show only the phones that have been assigned categories
        const phones = document.querySelectorAll('.phone, .phone2');
        const activeCount = allCategories ? allCategories.length : 0;
        const visibleCount = Math.min(activeCount, phones.length);
        phones.forEach((phone, index) => {
          if (index < visibleCount) {
            phone.style.display = 'block';
            phone.style.opacity = '1';
            phone.style.pointerEvents = 'auto';
          } else {
            phone.style.display = 'none';
            phone.style.left = '';
          }
        });

        // When only 1-3 categories are active, the default left offsets leave a visible gap.
        // Keep the same phone stack styling, but center the visible cluster within the showcase.
        if (visibleCount > 0) {
          const showcaseW = 1400;
          const phoneW = 360;
          const baseLeft = [0, 210, 420, 630, 840];
          const groupW = (baseLeft[visibleCount - 1] + phoneW) - baseLeft[0];
          const shift = (showcaseW - groupW) / 2 - baseLeft[0];
          for (let i = 0; i < visibleCount; i++) {
            phones[i].style.left = (baseLeft[i] + shift) + 'px';
          }
        }

        // Re-apply responsive scaling now that visibleCount changed.
        window.__scalePhonesGroup?.();
        // Trigger show
        document.querySelector('.phones-wrap').classList.add('loaded');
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
        const baseW = 1200, baseH = 700;
        const targetW = container.clientWidth || window.innerWidth * 0.25;
        const targetH = container.clientHeight || window.innerHeight * 0.25;

        const fitScale = Math.min(targetW / baseW, targetH / baseH);
        const activeCount = Array.isArray(window.allCategories) ? window.allCategories.length : 0;
        const visibleCount = Math.min(activeCount, 5);

        // When fewer categories are active, scale up a bit to avoid a "gap".
        // Keep some upper cap so it doesn't explode on large screens.
        const boost = (visibleCount <= 3) ? 1.18 : (visibleCount === 4 ? 1.10 : 1);
        const s = Math.min(fitScale * boost, 1.25);
        wrap.style.transform = `scale(${s})`;
      }

      // Allow other scripts (category loader) to re-trigger scaling after the phones change.
      window.__scalePhonesGroup = scalePhonesGroup;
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
    // Swipeable Layered Categories Showcase
    document.addEventListener('DOMContentLoaded', function() {
      const categoryItems = document.querySelectorAll('.category-icon-item');
      const layerSlider = document.getElementById('layerSlider');
      const layerNavLeft = document.getElementById('layerNavLeft');
      const layerNavRight = document.getElementById('layerNavRight');
      const indicators = document.querySelectorAll('.indicator');
      const activeCategoryName = document.getElementById('activeCategory');
      const showcase = document.getElementById('layeredShowcase');
      
      let currentIndex = 0;
      const totalSlides = 4;
      
      // Category data
      const categories = [
        { key: 'beverage', name: 'Beverages' },
        { key: 'nightlife', name: 'Nightlife' },
        { key: 'travel', name: 'Travel' },
        { key: 'electronics', name: 'Electronics' }
      ];

      // Update slider position
      function updateSlider(index, animate = true) {
        if (!layerSlider) return;
        
        const translateX = -(index * 25); // 25% per slide
        layerSlider.style.transition = animate ? 'transform 0.5s cubic-bezier(0.25, 0.46, 0.45, 0.94)' : 'none';
        layerSlider.style.transform = `translateX(${translateX}%)`;
        
        // Update indicators
        indicators.forEach((indicator, i) => {
          indicator.classList.toggle('active', i === index);
        });
        
        // Update category icons
        categoryItems.forEach(item => {
          item.classList.remove('active');
          if (item.getAttribute('data-category') === categories[index].key) {
            item.classList.add('active');
          }
        });
        
        // Update active category name
        if (activeCategoryName) {
          activeCategoryName.textContent = categories[index].name;
        }
        
        currentIndex = index;
      }

      // Navigation functions
      function goToSlide(index) {
        if (index < 0) index = totalSlides - 1;
        if (index >= totalSlides) index = 0;
        updateSlider(index);
      }

      function nextSlide() {
        goToSlide(currentIndex + 1);
      }

      function prevSlide() {
        goToSlide(currentIndex - 1);
      }

      // Button event listeners
      layerNavRight?.addEventListener('click', nextSlide);
      layerNavLeft?.addEventListener('click', prevSlide);

      // Indicator click handlers
      indicators.forEach((indicator, index) => {
        indicator.addEventListener('click', () => goToSlide(index));
      });

      // Category icon synchronization
      categoryItems.forEach(item => {
        item.addEventListener('click', function() {
          const category = this.getAttribute('data-category');
          const index = categories.findIndex(c => c.key === category);
          if (index !== -1) {
            goToSlide(index);
          }
        });
      });

      // Touch/Swipe functionality
      let startX = 0;
      let startY = 0;
      let isDragging = false;
      let currentX = 0;

      function handleTouchStart(e) {
        startX = e.touches[0].clientX;
        startY = e.touches[0].clientY;
        isDragging = true;
        layerSlider.style.transition = 'none';
      }

      function handleTouchMove(e) {
        if (!isDragging) return;
        
        e.preventDefault();
        currentX = e.touches[0].clientX;
        const deltaX = currentX - startX;
        const deltaY = Math.abs(e.touches[0].clientY - startY);
        
        // Only process horizontal swipes
        if (deltaY > 50) {
          isDragging = false;
          return;
        }
        
        // Real-time drag effect
        const currentTranslateX = -(currentIndex * 25);
        const dragPercentage = (deltaX / showcase.offsetWidth) * 100;
        const newTranslateX = currentTranslateX + dragPercentage;
        
        layerSlider.style.transform = `translateX(${newTranslateX}%)`;
      }

      function handleTouchEnd(e) {
        if (!isDragging) return;
        
        isDragging = false;
        const deltaX = currentX - startX;
        const threshold = 80; // Minimum swipe distance
        
        layerSlider.style.transition = 'transform 0.5s cubic-bezier(0.25, 0.46, 0.45, 0.94)';
        
        if (Math.abs(deltaX) > threshold) {
          if (deltaX > 0) {
            // Swipe right - go to previous
            prevSlide();
          } else {
            // Swipe left - go to next
            nextSlide();
          }
        } else {
          // Snap back to current position
          updateSlider(currentIndex);
        }
      }

      // Add touch event listeners
      if (showcase) {
        showcase.addEventListener('touchstart', handleTouchStart, { passive: false });
        showcase.addEventListener('touchmove', handleTouchMove, { passive: false });
        showcase.addEventListener('touchend', handleTouchEnd);
      }

      // Mouse drag support for desktop
      let isMouseDown = false;

      function handleMouseDown(e) {
        startX = e.clientX;
        isMouseDown = true;
        layerSlider.style.transition = 'none';
        e.preventDefault();
      }

      function handleMouseMove(e) {
        if (!isMouseDown) return;
        
        currentX = e.clientX;
        const deltaX = currentX - startX;
        
        const currentTranslateX = -(currentIndex * 25);
        const dragPercentage = (deltaX / showcase.offsetWidth) * 100;
        const newTranslateX = currentTranslateX + dragPercentage;
        
        layerSlider.style.transform = `translateX(${newTranslateX}%)`;
      }

      function handleMouseUp(e) {
        if (!isMouseDown) return;
        
        isMouseDown = false;
        const deltaX = currentX - startX;
        const threshold = 80;
        
        layerSlider.style.transition = 'transform 0.5s cubic-bezier(0.25, 0.46, 0.45, 0.94)';
        
        if (Math.abs(deltaX) > threshold) {
          if (deltaX > 0) {
            prevSlide();
          } else {
            nextSlide();
          }
        } else {
          updateSlider(currentIndex);
        }
      }

      if (showcase) {
        showcase.addEventListener('mousedown', handleMouseDown);
        document.addEventListener('mousemove', handleMouseMove);
        document.addEventListener('mouseup', handleMouseUp);
      }

      // Keyboard navigation
      document.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowLeft') {
          prevSlide();
        } else if (e.key === 'ArrowRight') {
          nextSlide();
        }
      });

      // Auto-play functionality (optional)
      let autoPlayInterval;
      
      function startAutoPlay() {
        autoPlayInterval = setInterval(nextSlide, 5000);
      }

      function stopAutoPlay() {
        if (autoPlayInterval) {
          clearInterval(autoPlayInterval);
          autoPlayInterval = null;
        }
      }

      // Start auto-play after delay
      setTimeout(startAutoPlay, 3000);

      // Stop auto-play on user interaction
      showcase?.addEventListener('mouseenter', stopAutoPlay);
      showcase?.addEventListener('touchstart', stopAutoPlay);

      // Initialize
      updateSlider(0, false);
    });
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
              <option value="" disabled selected>Loading vendors...</option>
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

</body>
</html>



