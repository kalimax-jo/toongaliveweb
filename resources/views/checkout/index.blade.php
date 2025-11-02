<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Checkout — Toonga Marketplace</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <style>
    /* 
    ========================================
    🎨 COLOR CUSTOMIZATION GUIDE
    ========================================
    
    Change colors easily by modifying the CSS variables below:
    
    Background Colors:
    - --checkout-bg: Main page background
    - --checkout-card-bg: Card backgrounds
    - --checkout-card-border: Card borders
    - --checkout-divider: Dividing lines
    
    Text Colors:
    - --text-primary: Main headings (white by default)
    - --text-secondary: Body text
    - --text-muted: Secondary text
    - --text-muted-2: Tertiary text
    
    Accent Colors (Yellow/Gold):
    - --accent: Primary accent color
    - --accent-strong: Stronger accent shade
    - --accent-glow: Glow/shadow accent
    
    Status Colors:
    - --error-bg, --error-border, --error-text
    - --success-bg, --success-border, --success-text
    - --warning-bg, --warning-border, --warning-text
    
    ========================================
    */
    
    :root{
      /* ========== BASE COLORS (Change these to customize) ========== */
      --bg: #000000;
      --bg-deep: #030305;
      --glass: rgba(255,255,255,0.03);

      /* ========== ACCENT COLORS (Primary brand color) ========== */
      --accent: #f3b93a;
      --accent-strong: #fbbf24;
      --accent-glow: rgba(243,185,58,0.3);
      
      /* ========== TEXT COLORS ========== */
      --text-primary: #ffffff;
      --text-secondary: #e8eef1;
      --text-muted: #8b93a0;
      --text-muted-2: #aeb6bd;
      
      /* ========== CHECKOUT PAGE SPECIFIC COLORS ========== */
      --checkout-bg: #000000;
      --checkout-card-bg: #0d0d0d;
      --checkout-card-border: #1c1c1c;
      --checkout-card-header-bg: linear-gradient(to bottom, transparent, black);
      --checkout-divider: #171717;
      --checkout-input-bg: #0b0b0b;
      --checkout-input-border: #171717;
      
      /* Status colors */
      --error-bg: #2c0b0b;
      --error-border: #991b1b;
      --error-text: #fca5a5;
      --success-bg: #07200b;
      --success-border: #166534;
      --success-text: #86efac;
      --warning-bg: #2b2200;
      --warning-border: #854d0e;
      --warning-text: #fde047;

      /* ========== SHADOWS ========== */
      --shadow-soft: 0 8px 26px rgba(0,0,0,0.6);
      --shadow-strong: 0 18px 50px rgba(0,0,0,0.7);

      /* ========== LAYOUT ========== */
      --header-h: 48px;
      --radius: 12px;
      --radius-lg: 16px;
      --ease: cubic-bezier(.2,.9,.25,1);
      --container-w: 1100px;
      --trans: 200ms var(--ease);
      --focus-color: rgba(243,185,58,0.14);
    }

    *{box-sizing:border-box;margin:0;padding:0;font-family:Inter, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;}
    html,body{height:100%;margin:0;background:var(--bg);color:var(--text-secondary);-webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale;-webkit-text-size-adjust:100%;}
    body{padding-top:var(--header-h);transition:background .25s var(--ease);overflow-x:hidden}

    a{color:inherit;text-decoration:none}
    a:hover{text-decoration:none}
    .container{max-width:var(--container-w);margin:0 auto;padding:0 20px}

    /* ========== CHECKOUT PAGE LAYOUT ========== */
    .checkout-page {
      min-height: 100vh;
      background: var(--checkout-bg);
      color: var(--text-primary);
    }

    .checkout-container {
      max-width: 1280px;
      margin: 0 auto;
      padding: 3rem 1.5rem;
    }

    .checkout-header {
      margin-bottom: 2rem;
    }

    .checkout-title {
      font-size: clamp(1.875rem, 5vw, 2.25rem);
      font-weight: 800;
      letter-spacing: -0.025em;
      color: var(--text-primary);
    }

    .checkout-subtitle {
      margin-top: 0.5rem;
      font-size: 0.875rem;
      color: var(--text-muted);
    }

    /* ========== CHECKOUT CARDS ========== */
    .checkout-card {
      background: var(--checkout-card-bg);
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
    }

    .checkout-card-body {
      padding: 1.5rem;
    }

    /* ========== CHECKOUT GRID ========== */
    .checkout-grid {
      display: grid;
      grid-template-columns: 1fr;
      gap: 1.5rem;
    }

    @media (min-width: 1024px) {
      .checkout-grid {
        grid-template-columns: 2fr 1fr;
      }
    }

    /* ========== ORDER ITEMS ========== */
    .order-items {
      list-style: none;
      padding: 0;
      margin: 0;
    }

    .order-item {
      padding: 1rem 0;
      border-bottom: 1px solid var(--checkout-divider);
      display: flex;
      align-items: center;
      gap: 1rem;
    }

    .order-item:last-child {
      border-bottom: none;
    }

    .order-item-image {
      width: 4rem;
      height: 4rem;
      border-radius: var(--radius);
      object-fit: cover;
      border: 1px solid var(--checkout-divider);
      box-shadow: inset 0 2px 4px rgba(0,0,0,0.3);
    }

    .order-item-details {
      flex: 1;
      min-width: 0;
    }

    .order-item-name {
      color: var(--text-primary);
      font-weight: 600;
      overflow: hidden;
      text-overflow: ellipsis;
      white-space: nowrap;
    }

    .order-item-meta {
      margin-top: 0.25rem;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 0.75rem;
      font-size: 0.875rem;
    }

    .order-item-qty {
      color: var(--text-muted);
    }

    .order-item-sku {
      font-size: 0.75rem;
      color: var(--text-muted-2);
    }

    .order-item-price {
      font-size: 0.875rem;
      color: var(--text-secondary);
      white-space: nowrap;
    }

    /* ========== ORDER SUMMARY ========== */
    .order-summary-line {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-top: 0.5rem;
      color: var(--text-secondary);
    }

    .order-summary-line.total {
      margin-top: 1.5rem;
      padding-top: 1.25rem;
      border-top: 1px solid var(--checkout-divider);
      font-size: 1.125rem;
      font-weight: 600;
    }

    .order-summary-line.total .amount {
      color: var(--accent);
      font-weight: 600;
    }

    /* ========== FORM ELEMENTS ========== */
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
      font-size: 1rem;
      transition: all var(--trans);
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

    /* ========== ALERT BOXES ========== */
    .alert {
      padding: 0.75rem 1rem;
      border-radius: 0.5rem;
      font-size: 0.875rem;
      border: 1px solid;
      margin-bottom: 1rem;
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

    /* ========== BUTTONS ========== */
    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 0.75rem;
      padding: 0.75rem 1.5rem;
      border-radius: var(--radius);
      font-weight: 600;
      font-size: 1rem;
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
      opacity: 0.9;
      transform: translateY(-1px);
      box-shadow: 0 6px 16px rgba(243,185,58,0.4);
    }

    .btn-primary:disabled {
      opacity: 0.5;
      cursor: not-allowed;
      transform: none;
    }

    .btn-secondary {
      background: linear-gradient(135deg, rgba(30,30,30,0.6), rgba(20,20,20,0.8));
      color: var(--accent);
      border: 1px solid rgba(243,185,58,0.15);
    }

    .btn-secondary:hover {
      background: linear-gradient(135deg, rgba(40,35,30,0.8), rgba(30,25,20,0.9));
      border-color: rgba(243,185,58,0.4);
    }

    /* ========== INFO BOX ========== */
    .info-box {
      margin-top: 1rem;
      padding: 1rem;
      background: var(--checkout-card-bg);
      border: 1px solid var(--checkout-card-border);
      border-radius: var(--radius-lg);
      font-size: 0.875rem;
      color: var(--text-muted);
    }

    .info-box-title {
      font-weight: 500;
      color: var(--text-secondary);
      margin-bottom: 0.25rem;
    }

    /* ========== EMPTY STATE ========== */
    .empty-state {
      background: var(--checkout-card-bg);
      border: 1px solid var(--checkout-card-border);
      border-radius: var(--radius-lg);
      padding: 1.5rem;
      display: flex;
      align-items: center;
      gap: 1rem;
    }

    .empty-state-text {
      flex: 1;
      color: var(--text-secondary);
    }

    /* ========== PAYMENT INFO ========== */
    .payment-info {
      margin-bottom: 1.25rem;
      padding-bottom: 1.25rem;
      border-bottom: 1px solid var(--checkout-divider);
    }

    .payment-info-label {
      font-size: 0.875rem;
      color: var(--text-muted);
      margin-bottom: 0.25rem;
    }

    .payment-info-value {
      font-weight: 500;
      color: var(--text-primary);
    }

    .payment-info-value .email {
      color: var(--text-muted);
      font-size: 0.875rem;
    }

    .payment-method-text {
      font-size: 0.875rem;
      color: var(--text-secondary);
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

    /* ========== TERMS TEXT ========== */
    .terms-text {
      font-size: 0.75rem;
      color: var(--text-muted-2);
      margin-top: 1rem;
    }

    /* breakpoints */
    .md-hidden{display:block}
    .md-flex{display:none}
    @media(min-width:768px){ .md-hidden{display:none} .md-flex{display:flex} }
    .lg-flex{display:none}
    @media(min-width:1024px){ .lg-flex{display:flex} }
    @media(min-width:640px){ :root{ --header-h:56px } }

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
  </style>
</head>
<body>
  <!-- ===== ARTISTIC HEADER ===== -->
  <header id="site-header" class="site-header" role="banner">
    <div class="container header-inner">
      <a class="logo-wrap" href="/categories/beverage" title="Toonga — Save While Spending">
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
        <div id="cat-dropdown" class="dropdown" data-dropdown>
          <button id="cat-toggle" class="hbtn" aria-haspopup="menu" aria-expanded="false">
            <span id="cat-label" style="max-width:120px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">Beverage</span>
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

        <button class="hbtn" title="Search" aria-label="Search">
          <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <circle cx="11" cy="11" r="7" stroke-width="2"/>
            <path d="M21 21l-3.5-3.5" stroke-width="2" stroke-linecap="round"/>
          </svg>
          <span>Search</span>
        </button>

        <div id="rewards-dropdown" class="dropdown" data-dropdown>
          <button id="rewards-toggle" class="hbtn" aria-haspopup="menu" aria-expanded="false" title="Special offers">
            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <path d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <span id="rewards-badge" class="badge" style="display:none">0</span>
            <span>Offers</span>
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
              <button id="rewards-close" class="hbtn" style="background:transparent;border:0;padding:8px 10px">Close</button>
            </div>
          </div>
        </div>

        <button class="hbtn" title="Cart" aria-label="Cart" onclick="location.href='/cart'">
          <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <circle cx="9" cy="21" r="1"/>
            <circle cx="20" cy="21" r="1"/>
            <path d="M1 1h4l2.68 12.39a2 2 0 002 1.61h7.72a2 2 0 002-1.61L21 6H6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
          <span>Cart</span>
        </button>

        <a href="/login" class="hbtn" title="Sign In">
          <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2" stroke-width="2" stroke-linecap="round"/>
            <circle cx="12" cy="7" r="4" stroke-width="2"/>
          </svg>
          <span style="font-size:13px">Sign In</span>
        </a>
      </nav>
    </div>
  </header>

  <!-- ===== CHECKOUT CONTENT ===== -->
  <main>
    <div class="checkout-page">
      <div class="checkout-container">
        <div class="checkout-header">
          <h1 class="checkout-title">Checkout</h1>
          <p class="checkout-subtitle">Confirm your order and complete payment securely.</p>
        </div>

        @if (empty($cart['items']))
          <div class="empty-state">
            <div class="empty-state-text">Your cart is empty.</div>
            <a href="/" class="btn btn-secondary">
              Continue shopping
            </a>
          </div>
        @else
          <div class="checkout-grid">
            <!-- Order Summary (left / wide) -->
            <div>
              <div class="checkout-card">
                <div class="checkout-card-header">
                  Order Summary
                </div>

                <div class="checkout-card-body">
                  <ul class="order-items">
                    @foreach ($cart['items'] as $item)
                      <li class="order-item">
                        <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="order-item-image">
                        <div class="order-item-details">
                          <div style="display:flex;align-items:center;justify-content:space-between;gap:1rem;">
                            <div class="order-item-name">{{ $item['name'] }}</div>
                            <div class="order-item-price">RWF {{ number_format($item['subtotal'], 0) }}</div>
                          </div>
                          <div class="order-item-meta">
                            <div class="order-item-qty">Qty <span style="font-weight:500;color:var(--text-secondary);">{{ $item['quantity'] }}</span></div>
                            <div class="order-item-sku">SKU: {{ $item['sku'] ?? '-' }}</div>
                          </div>
                        </div>
                      </li>
                    @endforeach
                  </ul>

                  <div class="order-summary-line">
                    <div>Items</div>
                    <div style="font-weight:500;color:var(--text-secondary);">RWF {{ number_format(collect($cart['items'])->sum('subtotal'), 0) }}</div>
                  </div>

                  <div class="order-summary-line">
                    <div>Delivery</div>
                    <div style="font-weight:500;color:var(--text-secondary);">Calculated at checkout</div>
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
                <div class="checkout-card-header">Payment</div>

                <div class="checkout-card-body">
                  <div class="payment-info">
                    <div class="payment-info-label">Signed in as</div>
                    <div class="payment-info-value">{{ $user->name }} <span class="email">({{ $user->email }})</span></div>
                  </div>

                  @php
                    $pm = null;
                    try {
                      $momo = collect(); $bank = collect(); $cards = collect();
                      if (\Illuminate\Support\Facades\Schema::hasTable('user_momo_accounts')) {
                        $momo = \App\Models\UserMomoAccount::where('user_id', $user->id)->where('is_default', true)->get();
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

                  @if ($pm)
                    <div class="payment-method-text">
                      Using saved payment:
                      <span class="highlight">{{ strtoupper($pm->provider ?? $pm->bank_name ?? $pm->brand ?? 'payment') }}</span>
                      @if (!empty($pm->last4)) <span class="detail">(**** {{ $pm->last4 }})</span> @endif
                    </div>
                  @else
                    <div class="payment-method-text" style="color:var(--text-muted);">You can add and reuse MTN MoMo numbers from your account settings.</div>
                  @endif

                  <a href="{{ route('user.account') }}#payments" class="link" style="font-size:0.875rem;">Manage payment methods</a>

                  <div class="order-summary-line total" style="margin-top:1.25rem;padding-top:1.25rem;">
                    <div>Total</div>
                    <div class="amount">RWF {{ number_format($cart['total'], 0) }}</div>
                  </div>

                  <form id="checkout-payment-form" action="{{ route('checkout.pay') }}" method="POST" style="margin-top:1.5rem;">
                    @csrf
                    <div class="form-group">
                      <label for="checkout-msisdn" class="form-label">MTN MoMo Number</label>
                      <input
                        id="checkout-msisdn"
                        name="msisdn"
                        type="tel"
                        inputmode="numeric"
                        pattern="(?:\+?2507|07)\d{7,8}"
                        required
                        value="{{ old('msisdn', preg_replace('/\s+/', '', $pm->phone ?? $user->phone ?? '')) }}"
                        placeholder="07XXXXXXXX"
                        class="form-input"
                      >
                      <p class="form-hint">Enter the MTN Rwanda number that will approve the payment request.</p>
                    </div>

                    <div id="checkout-error" class="alert alert-error hidden"></div>
                    <div id="checkout-status" class="alert alert-warning hidden"></div>
                    <div id="checkout-success" class="alert alert-success hidden"></div>

                    <button type="submit" class="btn btn-primary" style="width:100%;">
                      Confirm and Pay with MTN MoMo
                    </button>

                    <div class="terms-text">By confirming you agree to our <a href="/terms" class="link">terms & conditions</a>.</div>
                  </form>
                </div>
              </div>

              {{-- small helper card --}}
              <div class="info-box">
                <div class="info-box-title">Need help?</div>
                <div style="margin-top:0.25rem;">Contact support at <a href="mailto:support@toonga.example" class="link">support@toonga.example</a></div>
              </div>
            </div>
          </div>
        @endif
      </div>
    </div>
  </main>

  <!-- ===== HEADER INTERACTION SCRIPTS ===== -->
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
        }
      });

      document.addEventListener('keydown', (ev) => {
        if (ev.key === 'Escape') {
          openDropdown(elCatDropdown, false);
          openDropdown(elRewardsDropdown, false);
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
          const cats = data.filter(c => c && (typeof c.is_active === 'undefined' || c.is_active)).slice(0,12);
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
                if (slug) {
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
  </script>

  <!-- ===== CHECKOUT PAYMENT SCRIPTS ===== -->
  <script>
document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('checkout-payment-form');
  if (!form) return;

  const submitBtn = form.querySelector('button[type="submit"]');
  const errorBox = document.getElementById('checkout-error');
  const statusBox = document.getElementById('checkout-status');
  const successBox = document.getElementById('checkout-success');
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

  form.addEventListener('submit', async (event) => {
    event.preventDefault();
    resetFeedback();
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

      showBox(statusBox, payload.message || 'Payment request sent. Waiting for confirmation…');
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
</body>
</html>