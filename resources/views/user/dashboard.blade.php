<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>My Account — Toonga</title>
  <link rel="icon" type="image/png" href="{{ asset('image/logo.png') }}">
  <link rel="shortcut icon" type="image/png" href="{{ asset('image/logo.png') }}">
  <link rel="apple-touch-icon" href="{{ asset('image/logo.png') }}">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  @vite(['resources/css/app.css', 'resources/js/app.js'])

  <script>
    // Redirect to mobile dashboard on mobile devices
    function checkIsMobile() {
      const userAgent = navigator.userAgent.toLowerCase();
      const isMobile = /android|webos|iphone|ipad|ipod|blackberry|iemobile|opera mini/.test(userAgent);
      const isSmallScreen = window.innerWidth < 1024;
      
      if (isMobile || isSmallScreen) {
        const currentParams = new URLSearchParams(window.location.search);
        const mobileUrl = '/mobile/account' + (currentParams.toString() ? '?' + currentParams.toString() : '');
        window.location.href = mobileUrl;
      }
    }
    
    // Check immediately and on resize
    checkIsMobile();
    window.addEventListener('resize', checkIsMobile);
  </script>

  <style>
    :root{
      /* base colors */
      --bg: #000000;
      --bg-deep: #030305;
      --bg-card: rgba(17, 19, 21, 0.95);
      --bg-sidebar: rgba(12, 14, 16, 0.98);
      --bg-input: rgba(28, 30, 32, 0.9);
      --glass: rgba(255,255,255,0.03);
      --glass-border: rgba(255,255,255,0.08);

      /* text colors */
      --text-primary: #f8fafc;
      --text-secondary: #e2e8f0;
      --text-muted: #94a3b8;
      --text-muted-2: #64748b;
      --text-accent: #fbbf24;

      /* accents */
      --accent: #fdc700;
      --accent-strong: #e6b800;
      --accent-light: #ffe066;
      --accent-glow: rgba(253,199,0,0.3);
      --accent-glow-strong: rgba(253,199,0,0.4);
      
      /* states */
      --success: #10b981;
      --success-glow: rgba(16,185,129,0.3);
      --danger: #ef4444;
      --danger-glow: rgba(239,68,68,0.3);
      --warning: #f59e0b;
      --warning-glow: rgba(245,158,11,0.3);

      /* borders */
      --border-primary: rgba(253,199,0,0.2);
      --border-secondary: rgba(255,255,255,0.1);
      --border-muted: rgba(255,255,255,0.05);
      --focus-ring: rgba(253,199,0,0.4);

      /* shadows */
      --shadow-soft: 0 8px 26px rgba(0,0,0,0.6);
      --shadow-strong: 0 18px 50px rgba(0,0,0,0.7);
      --shadow-glow: 0 0 30px rgba(253,199,0,0.15);

      --header-h: 56px;
      --radius: 12px;
      --radius-lg: 16px;
      --ease: cubic-bezier(.2,.9,.25,1);
    }

    * {
      box-sizing: border-box;
    }
    
    /* Mobile-first CSS reset */
    @media (max-width: 1023px) {
      body {
        background: #000000 !important;
      }
      
      /* Override any conflicting layout styles */
      .container, .max-w-7xl {
        max-width: 100% !important;
        padding: 0 !important;
        margin: 0 !important;
      }
      
      /* Ensure mobile content is visible */
      main, section, div {
        display: block !important;
      }
      
      /* Mobile text color fix */
      * {
        color: #ffffff !important;
      }
      
      /* Force mobile layout visibility */
      .mobile-dashboard {
        display: block !important;
        visibility: visible !important;
        opacity: 1 !important;
      }
    }

    body { 
      margin: 0; 
      font-family: 'Plus Jakarta Sans', 'Inter', system-ui, -apple-system, sans-serif; 
      background: linear-gradient(135deg, #000000 0%, #0a0a0a 50%, #000000 100%);
      background-attachment: fixed;
      color: var(--text-primary);
      line-height: 1.6;
      -webkit-font-smoothing: antialiased;
      -moz-osx-font-smoothing: grayscale;
    }
    
    /* Global text improvements */
    h1 {
      font-size: 1.75rem;
      font-weight: 700;
      color: var(--text-primary);
      letter-spacing: -0.025em;
      line-height: 1.3;
    }
    
    h2 {
      font-size: 1.25rem;
      font-weight: 600;
      color: var(--text-primary);
      letter-spacing: -0.015em;
      line-height: 1.4;
    }
    
    h3 {
      font-size: 1.1rem;
      font-weight: 600;
      color: var(--text-primary);
      line-height: 1.4;
    }
    
    p {
      font-size: 0.9rem;
      color: var(--text-secondary);
      line-height: 1.6;
    }
    .nav-link-active { color: var(--accent); border-color: var(--accent); }
    .dropdown-content { 
      max-height: 0; 
      overflow: hidden; 
      transition: max-height 0.3s ease-out; 
    }
    .dropdown-content.active { max-height: 1000px; }
    .dropdown-arrow { transition: transform 0.3s ease; }
    .dropdown-arrow.active { transform: rotate(180deg); }

    /* Enhanced Sidebar Styling - Completely Fixed positioning */
    .sidebar-container {
      position: fixed;
      top: calc(var(--header-h) + 1rem);
      left: 1.5rem;
      width: 280px;
      height: calc(100vh - var(--header-h) - 2rem);
      overflow-y: auto;
      overflow-x: hidden;
      background: var(--bg-sidebar);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      border: 1px solid var(--border-primary);
      border-radius: var(--radius-lg);
      box-shadow: 
        var(--shadow-strong),
        0 0 40px rgba(253,199,0,0.1),
        inset 0 1px 2px rgba(255,255,255,0.05);
      z-index: 100;
      
      /* Custom scrollbar */
      scrollbar-width: thin;
      scrollbar-color: var(--accent-glow) rgba(0,0,0,0.2);
    }
    
    /* Adjust main content to account for fixed sidebar and align tops */
    @media (min-width: 1024px) {
      .main-content-wrapper {
        margin-left: 320px;
        padding-top: calc(var(--header-h) + 1rem);
      }
    }
    

    
    /* Simple Mobile Styles */
    @media (max-width: 1023px) {
      body {
        background: #000000 !important;
      }
      
      .lg\\:hidden {
        display: block !important;
      }
      
      .hidden.lg\\:block {
        display: none !important;
      }
    }
    
    /* Mobile Sidebar */
    @media (max-width: 1023px) {
      .sidebar-container {
        transform: translateX(-100%);
        transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        left: 0;
        width: 100%;
        max-width: 320px;
        background: rgba(20, 20, 25, 0.98);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        box-shadow: 4px 0 24px rgba(0,0,0,0.5);
        z-index: 100;
        top: 0;
        height: 100vh;
        border-right: 1px solid rgba(253, 199, 0, 0.3);
      }
      
      .sidebar-container.mobile-open {
        transform: translateX(0);
      }
    }
    
    /* Tablet adjustments */
    @media (max-width: 768px) {
      .dashboard-card {
        padding: 1rem !important;
      }
      
      .dashboard-card h3 {
        font-size: 1rem !important;
      }
      
      .text-2xl {
        font-size: 1.5rem !important;
      }
    }
    
    /* Simple Mobile Adjustments */
    @media (max-width: 640px) {
      body {
        padding-top: 56px;
      }
    }
      
      /* Remove excessive top spacing on mobile */
      main {
        padding-top: 0.5rem !important;
        display: block !important;
        width: 100% !important;
        min-height: 80vh !important;
      }
      
      /* Adjust main content container */
      .max-w-7xl {
        padding-top: 0 !important;
        width: 100% !important;
        display: block !important;
      }
      
      /* Force visibility of main sections */
      section {
        display: block !important;
        visibility: visible !important;
      }
      
      /* Ensure grid is visible */
      .grid {
        display: grid !important;
      }
      
      /* Mobile tab content improvements */
      .mobile-tab-content {
        min-height: 200px;
        color: #ffffff !important;
      }
      
      .mobile-tab-content * {
        visibility: visible !important;
        opacity: 1 !important;
      }
      
      /* Mobile table improvements */
      .mobile-tab-content table {
        background: transparent !important;
        color: #ffffff !important;
      }
      
      .mobile-tab-content td, 
      .mobile-tab-content th {
        color: #ffffff !important;
        padding: 0.75rem 0.5rem !important;
      }
      
      /* Mobile navigation tab styling */
      .nav-tab-mobile {
        min-height: 60px !important;
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
        justify-content: center !important;
      }
      
      /* Force mobile layout to show */
      .lg\\:hidden {
        display: block !important;
      }
      
      .hidden.lg\\:block {
        display: none !important;
      }
      
      /* Mobile dashboard container fixes */
      .mobile-dashboard {
        display: block !important;
        width: 100% !important;
        margin: 0 !important;
        padding: 0.5rem !important;
      }
      
      .mobile-dashboard > div {
        width: 100% !important;
        max-width: 100% !important;
      }
      
      /* Mobile content visibility */
      .mobile-dashboard * {
        color: #ffffff !important;
      }
      
      .mobile-dashboard .space-y-4 > * + * {
        margin-top: 1rem !important;
      }
      
      /* Mobile card fixes */
      .mobile-dashboard .bg-gradient-to-r,
      .mobile-dashboard .bg-gradient-to-br {
        background: rgba(17, 19, 21, 0.95) !important;
        border: 1px solid rgba(253, 199, 0, 0.2) !important;
        padding: 1rem !important;
        border-radius: 12px !important;
        margin-bottom: 1rem !important;
      }
      
      /* Ensure mobile text is visible */
      .mobile-dashboard h1,
      .mobile-dashboard h2,
      .mobile-dashboard h3,
      .mobile-dashboard h4,
      .mobile-dashboard p,
      .mobile-dashboard span,
      .mobile-dashboard div {
        color: #ffffff !important;
      }
      
      /* Mobile button fixes */
      .mobile-dashboard button,
      .mobile-dashboard a {
        color: #ffffff !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
      }
    }
    
    /* Tablet adjustments */
    @media (max-width: 1023px) and (min-width: 641px) {
      .main-content-wrapper {
        margin-top: 0 !important;
        padding-top: 0.75rem !important;
      }
    }
    
    .sidebar-container::-webkit-scrollbar {
      width: 8px;
    }
    
    .sidebar-container::-webkit-scrollbar-track {
      background: rgba(0,0,0,0.2);
      border-radius: 6px;
      margin: 8px 0;
    }
    
    .sidebar-container::-webkit-scrollbar-thumb {
      background: linear-gradient(135deg, var(--accent), var(--accent-strong));
      border-radius: 6px;
      box-shadow: 0 0 10px var(--accent-glow);
    }
    
    .sidebar-container::-webkit-scrollbar-thumb:hover {
      background: linear-gradient(135deg, var(--accent-strong), var(--accent-light));
      box-shadow: 0 0 15px var(--accent-glow-strong);
    }

    /* Main content area styling */
    .main-content-area {
      background: var(--bg-card);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      border: 1px solid var(--border-secondary);
      border-radius: var(--radius-lg);
      box-shadow: var(--shadow-soft);
      padding: 2rem;
      margin-bottom: 2rem;
    }

    /* Card enhancements */
    .dashboard-card {
      background: var(--bg-card);
      backdrop-filter: blur(15px);
      -webkit-backdrop-filter: blur(15px);
      border: 1px solid var(--border-secondary);
      border-radius: var(--radius-lg);
      box-shadow: 
        var(--shadow-soft),
        inset 0 1px 2px rgba(255,255,255,0.03);
      transition: all 0.3s var(--ease);
      overflow: hidden;
      position: relative;
    }

    .dashboard-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 2px;
      background: linear-gradient(90deg, 
        transparent 0%, 
        var(--accent) 25%, 
        var(--accent-strong) 50%, 
        var(--accent) 75%, 
        transparent 100%);
      opacity: 0;
      transition: opacity 0.3s var(--ease);
    }

    .dashboard-card:hover {
      transform: translateY(-4px);
      box-shadow: 
        0 12px 40px rgba(0,0,0,0.6),
        var(--shadow-glow),
        inset 0 1px 2px rgba(255,255,255,0.05);
      border-color: var(--border-primary);
    }

    .dashboard-card:hover::before {
      opacity: 1;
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
      margin-left:150px;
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
      background: linear-gradient(135deg, rgba(30,30,30,0.98), rgba(40,38,35,0.98));
      box-shadow: 
        0 20px 60px rgba(0,0,0,0.8),
        0 0 40px rgba(243,185,58,0.1),
        inset 0 1px 0 rgba(255,255,255,0.05);
      display:none;
      transform-origin: top right;
      transition: opacity .2s var(--ease), transform .2s var(--ease);
      opacity:0;
      transform: translateY(-6px) scale(.98);
      z-index: 1000;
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

    /* Login Form Style - Compact & Clean with Better Contrast */
    input[type="text"],
    input[type="email"],
    input[type="password"],
    input[type="tel"],
    input[type="number"],
    input[type="search"],
    textarea,
    select {
      background: #1c1c1c;
      border: 1px solid #525252;
      color: #f5f5f5;
      padding: 8px 12px;
      border-radius: 6px;
      font-size: 14px;
      font-weight: 400;
      font-family: inherit;
      transition: all 0.2s ease;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1), inset 0 1px 2px rgba(0, 0, 0, 0.1);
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
      color: #a3a3a3;
      opacity: 1;
      font-weight: 400;
    }

    input[type="text"]:focus,
    input[type="email"]:focus,
    input[type="password"]:focus,
    input[type="tel"]:focus,
    input[type="number"]:focus,
    input[type="search"]:focus,
    textarea:focus,
    select:focus {
      outline: none;
      border-color: #f59e0b;
      background: #242424;
      box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15), 0 2px 8px rgba(0, 0, 0, 0.15);
    }

    input[type="text"]:hover:not(:focus),
    input[type="email"]:hover:not(:focus),
    input[type="password"]:hover:not(:focus),
    input[type="tel"]:hover:not(:focus),
    input[type="number"]:hover:not(:focus),
    input[type="search"]:hover:not(:focus),
    textarea:hover:not(:focus),
    select:hover:not(:focus) {
      border-color: #737373;
      background: #202020;
    }

    /* Disabled state */
    input:disabled,
    textarea:disabled,
    select:disabled {
      opacity: 0.5;
      cursor: not-allowed;
      background: #1c1c1c;
      border-color: #333333;
    }

    /* Compact Checkbox and Radio Styling with Better Visibility */
    input[type="checkbox"],
    input[type="radio"] {
      width: 16px;
      height: 16px;
      border: 1px solid #525252;
      border-radius: 4px;
      background: #1c1c1c;
      cursor: pointer;
      transition: all 0.2s ease;
      position: relative;
      appearance: none;
      -webkit-appearance: none;
      flex-shrink: 0;
      box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
    }

    input[type="radio"] {
      border-radius: 50%;
    }

    input[type="checkbox"]:hover,
    input[type="radio"]:hover {
      border-color: #f59e0b;
    }

    input[type="checkbox"]:checked,
    input[type="radio"]:checked {
      background: #f59e0b;
      border-color: #f59e0b;
    }

    input[type="checkbox"]:checked::after {
      content: '✓';
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      color: #000;
      font-size: 10px;
      font-weight: 700;
    }

    input[type="radio"]:checked::after {
      content: '';
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      width: 6px;
      height: 6px;
      background: #000;
      border-radius: 50%;
    }

    /* Compact Label Styling */
    label {
      color: #e5e5e5;
      font-size: 13px;
      font-weight: 500;
      margin-bottom: 4px;
      display: block;
      transition: all 0.2s ease;
    }

    /* Compact Select Dropdown */
    select {
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%23a3a3a3' stroke-width='2'%3E%3Cpolyline points='6,9 12,15 18,9'%3E%3C/polyline%3E%3C/svg%3E");
      background-repeat: no-repeat;
      background-position: right 12px center;
      padding-right: 36px;
      cursor: pointer;
    }

    select option {
      background: #262626;
      color: #f5f5f5;
      padding: 8px;
      border: none;
    }

    /* Compact Textarea */
    textarea {
      min-height: 80px;
      resize: vertical;
      line-height: 1.5;
      font-family: inherit;
    }

      border: 1.5px solid rgba(253, 199, 0, 0.25) !important;
      color: #ffffff !important;
      border-radius: 12px !important;
      padding: 14px 18px !important;
      font-size: 15px !important;
      font-weight: 400 !important;
      backdrop-filter: blur(15px) !important;
      -webkit-backdrop-filter: blur(15px) !important;
      box-shadow: 
        0 4px 20px rgba(0, 0, 0, 0.2),
        inset 0 1px 0 rgba(253, 199, 0, 0.15) !important;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
      width: 100% !important;
    }
    
    /* Input focus states */
    input:focus,
    input[type="text"]:focus, 
    input[type="email"]:focus, 
    input[type="password"]:focus, 
    input[type="number"]:focus, 
    input[type="tel"]:focus, 
    input[type="url"]:focus,
    input[type="search"]:focus,
    select:focus, 
    textarea:focus {
      outline: none !important;
      border-color: var(--accent) !important;
      background: rgba(253, 199, 0, 0.12) !important;
      box-shadow: 
        0 0 0 3px rgba(253, 199, 0, 0.1),
        0 8px 30px rgba(0, 0, 0, 0.3),
        inset 0 1px 0 rgba(253, 199, 0, 0.2) !important;
    }
    
    /* Final visibility improvements for dark mode */
    label, .form-label {
      color: #e5e7eb !important;
      font-weight: 500 !important;
    }
    
    .text-gray-400 {
      color: #d1d5db !important;
    }
    
    .text-gray-500 {
      color: #9ca3af !important;
    }
    
    /* Better dropdown hover effects */
    .dropdown-content a:hover,
    .dropdown-content button:hover {
      background: rgba(253, 199, 0, 0.1) !important;
      color: var(--accent) !important;
    }
    
    /* Enhanced button text visibility */
    button {
      font-weight: 500;
    }
    
    /* Improved form text visibility */
    input::placeholder,
    textarea::placeholder {
      color: #9ca3af !important;
      opacity: 0.8;
    }
    
    /* Currency consistency - all monetary values should show RWF */
    .currency:after {
      content: " RWF";
      color: #9ca3af;
      font-size: 0.875em;
      font-weight: normal;
    }
    
    /* Mobile table improvements */
    @media (max-width: 768px) {
      .overflow-x-auto {
        -webkit-overflow-scrolling: touch;
      }
      
      table {
        min-width: 600px;
      }
      
      th, td {
        white-space: nowrap;
        padding: 0.5rem 0.75rem !important;
      }
      
      .dashboard-card .space-y-6 > * + * {
        margin-top: 1.5rem !important;
      }
    }
    
    /* Compact Button Styling to Match Login */
    .btn-primary,
    button[type="submit"]:not(.btn-secondary):not(.btn-danger),
    .bg-amber-400 {
      background: #f59e0b !important;
      color: #000 !important;
      border: none !important;
      padding: 10px 16px !important;
      border-radius: 6px !important;
      font-size: 14px !important;
      font-weight: 500 !important;
      transition: all 0.2s ease !important;
      cursor: pointer !important;
      display: inline-flex !important;
      align-items: center !important;
      justify-content: center !important;
      gap: 8px !important;
      text-decoration: none !important;
    }

    .btn-primary:hover,
    button[type="submit"]:not(.btn-secondary):not(.btn-danger):hover,
    .bg-amber-400:hover {
      background: #d97706 !important;
      transform: translateY(-1px) !important;
    }

    .btn-secondary {
      background: #404040 !important;
      color: #f5f5f5 !important;
      border: 1px solid #525252 !important;
      padding: 10px 16px !important;
      border-radius: 6px !important;
      font-size: 14px !important;
      font-weight: 500 !important;
      transition: all 0.2s ease !important;
    }

    .btn-secondary:hover {
      background: #525252 !important;
      border-color: #737373 !important;
    }

    .btn-danger {
      background: #dc2626 !important;
      color: #fff !important;
      border: none !important;
      padding: 10px 16px !important;
      border-radius: 6px !important;
      font-size: 14px !important;
      font-weight: 500 !important;
    }

    .btn-danger:hover {
      background: #b91c1c !important;
    }

    /* Form spacing */
    .space-y-4 > * + * {
      margin-top: 16px !important;
    }

    .space-y-6 > * + * {
      margin-top: 24px !important;
    }

    /* Exclude certain input types from uniform styling */
    input[type="checkbox"],
    input[type="radio"],
    input[type="hidden"] {
      all: revert !important;
      width: auto !important;
      background: initial !important;
      border: initial !important;
      padding: initial !important;
      box-shadow: initial !important;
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
        ->with(['orderItems.product'])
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
  @php $showSidebarToggle = true; @endphp
  @include('partials.site-header')

  <!-- Mobile sidebar backdrop -->
  <div id="mobile-backdrop" class="lg:hidden fixed inset-0 bg-black/60 backdrop-blur-sm opacity-0 pointer-events-none transition-opacity duration-300" style="z-index: 90;"></div>

  <!-- Fixed Sidebar -->
  <aside class="lg:block">
    <div class="sidebar-container p-4" id="sidebar">
        <!-- Mobile close button -->
        <div class="lg:hidden flex justify-end mb-4">
          <button onclick="closeMobileSidebar()" class="text-gray-400 hover:text-white p-2 rounded-lg hover:bg-gray-800/50 transition-colors">
            <i class="fas fa-times text-lg"></i>
          </button>
        </div>
        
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
            <div class="grid grid-cols-2 gap-1.5">
            <a href="/account?tab=orders" class="text-xs text-center py-1.5 rounded bg-neutral-800 hover:bg-neutral-700 border border-neutral-700 text-gray-300 hover:text-amber-400 font-medium">Orders</a>
            <a href="/account?tab=deliveries" class="text-xs text-center py-1.5 rounded bg-neutral-800 hover:bg-neutral-700 border border-neutral-700 text-gray-300 hover:text-amber-400 font-medium">Deliveries</a>
            <a href="/account?tab=miles" class="text-xs text-center py-1.5 rounded bg-neutral-800 hover:bg-neutral-700 border border-neutral-700 text-gray-300 hover:text-amber-400 font-medium">Miles</a>
            <a href="/account?tab=saved-reels" class="text-xs text-center py-1.5 rounded bg-neutral-800 hover:bg-neutral-700 border border-neutral-700 text-gray-300 hover:text-amber-400 font-medium">Saved Reels</a>
          </div>
        </div>

          <!-- Compact Menu (duplicate of header tabs + key account links) -->
          <div class="mt-4 border-t border-neutral-800 pt-4">
            <button onclick="toggleDropdown('menu')" class="w-full flex items-center justify-between text-sm font-semibold text-gray-300 mb-2 hover:text-amber-400 cursor-pointer">
              <span class="flex items-center gap-2">
                <i class="fas fa-bars text-xs"></i>
                Menu
              </span>
              <i id="menu-arrow" class="dropdown-arrow fas fa-chevron-down text-xs transition-transform"></i>
            </button>
            <div id="menu-content" class="dropdown-content">
              <ul class="text-sm space-y-2 text-gray-300">
                <li><a href="/account?tab=payments" class="flex items-center gap-2 hover:text-amber-400 p-2 rounded hover:bg-gray-800/50"><i class="fas fa-credit-card text-xs w-4"></i>Payments</a></li>
                <li><a href="/account?tab=payment-methods" class="flex items-center gap-2 hover:text-amber-400 p-2 rounded hover:bg-gray-800/50"><i class="fas fa-wallet text-xs w-4"></i>Payment Methods</a></li>
                <li><a href="/account?tab=orders" class="flex items-center gap-2 hover:text-amber-400 p-2 rounded hover:bg-gray-800/50"><i class="fas fa-shopping-bag text-xs w-4"></i>Orders</a></li>
                <li><a href="/account?tab=miles" class="flex items-center gap-2 hover:text-amber-400 p-2 rounded hover:bg-gray-800/50"><i class="fas fa-star text-amber-400 text-xs w-4"></i>Miles</a></li>
                <li><a href="/account?tab=saved-reels" class="flex items-center gap-2 hover:text-amber-400 p-2 rounded hover:bg-gray-800/50"><i class="fas fa-bookmark text-xs w-4"></i>Saved Reels</a></li>
                <li><a href="/account?tab=address" class="flex items-center gap-2 hover:text-amber-400 p-2 rounded hover:bg-gray-800/50"><i class="fas fa-map-marker-alt text-xs w-4"></i>Delivery Address</a></li>
                <li><a href="/account?tab=deliveries" class="flex items-center gap-2 hover:text-amber-400 p-2 rounded hover:bg-gray-800/50"><i class="fas fa-truck text-xs w-4"></i>Deliveries</a></li>
                <li><a href="/account?tab=reset" class="flex items-center gap-2 hover:text-amber-400 p-2 rounded hover:bg-gray-800/50"><i class="fas fa-key text-xs w-4"></i>Reset Password</a></li>
              </ul>
            </div>
          </div>

        <!-- Account Section -->
        <div class="border-t border-neutral-800 pt-4 mt-4">
          <button onclick="toggleDropdown('account')" class="w-full flex items-center justify-between text-sm font-semibold text-gray-300 mb-2 hover:text-amber-400 cursor-pointer">
            <span class="flex items-center gap-2">
              <i class="fas fa-user-circle text-xs"></i>
              Account
            </span>
            <i id="account-arrow" class="dropdown-arrow fas fa-chevron-down text-xs transition-transform"></i>
          </button>
          <div id="account-content" class="dropdown-content">
            <ul class="text-sm space-y-2 text-gray-300">
              <li><a href="/account?tab=address" class="hover:text-amber-400 flex items-center gap-2 p-2 rounded hover:bg-gray-800/50"><i class="fas fa-map-marker-alt text-xs w-4"></i>Delivery Address</a></li>
              <li><a href="/account?tab=payments" class="hover:text-amber-400 flex items-center gap-2 p-2 rounded hover:bg-gray-800/50"><i class="fas fa-credit-card text-xs w-4"></i>Payments</a></li>
              <li><a href="/account?tab=payment-methods" class="hover:text-amber-400 flex items-center gap-2 p-2 rounded hover:bg-gray-800/50"><i class="fas fa-wallet text-xs w-4"></i>Payment Methods</a></li>
              <li><a href="/account?tab=reset" class="hover:text-amber-400 flex items-center gap-2 p-2 rounded hover:bg-gray-800/50"><i class="fas fa-key text-xs w-4"></i>Reset Password</a></li>
              <li>
                <form method="POST" action="{{ route('logout') }}">
                  @csrf
                  <button type="submit" class="flex items-center gap-2 text-sm text-red-400 hover:underline w-full text-left p-2 rounded hover:bg-red-900/20">
                    <i class="fas fa-sign-out-alt text-xs w-4"></i>
                    Log Out
                  </button>
                </form>
              </li>
            </ul>
          </div>
        </div>

        <!-- Support Section -->
        <div class="border-t border-neutral-800 pt-4 mt-4">
          <button onclick="toggleDropdown('support')" class="w-full flex items-center justify-between text-sm font-semibold text-gray-300 mb-2 hover:text-amber-400 cursor-pointer">
            <span class="flex items-center gap-2">
              <i class="fas fa-headset text-xs"></i>
              Support
            </span>
            <i id="support-arrow" class="dropdown-arrow fas fa-chevron-down text-xs transition-transform"></i>
          </button>
          <div id="support-content" class="dropdown-content">
            <ul class="text-sm space-y-2 text-gray-300">
              <li><a href="/help" class="hover:text-amber-400 flex items-center gap-2 p-2 rounded hover:bg-gray-800/50"><i class="fas fa-question-circle text-xs w-4"></i>Help & Support</a></li>
              <li><a href="/terms" class="hover:text-amber-400 flex items-center gap-2 p-2 rounded hover:bg-gray-800/50"><i class="fas fa-file-contract text-xs w-4"></i>Terms & Privacy</a></li>
            </ul>
          </div>
        </div>
      </div>
    </aside>

    <!-- Desktop Only Layout - Mobile users are redirected to /mobile/account -->

    <!-- Desktop Layout -->
    <div class="hidden lg:block main-content-wrapper">
      <main class="max-w-7xl mx-auto px-4 sm:px-6 pb-4 sm:pb-8 space-y-4 sm:space-y-6">
      <!-- Dashboard overview cards (moved above tabs) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5 mb-6">
          <a href="/account?tab=orders" class="dashboard-card block p-4 sm:p-5 group">
            <div class="flex items-center gap-3 mb-3">
              <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-green-500/80 to-green-600/80 flex items-center justify-center">
                <i class="fas fa-shopping-bag text-white text-sm"></i>
              </div>
              <div class="text-sm font-medium text-gray-300 group-hover:text-white transition-colors">Orders</div>
            </div>
            <div class="text-xl sm:text-2xl font-bold text-white mb-1">{{ number_format($stats['total_orders'] ?? 0) }}</div>
            <div class="text-xs text-gray-400 group-hover:text-gray-300 transition-colors">View your recent orders</div>
          </a>

          <a href="/account?tab=miles" class="dashboard-card block p-4 sm:p-5 group">
            <div class="flex items-center gap-3 mb-3">
              <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-green-500/80 to-green-600/80 flex items-center justify-center">
                <i class="fas fa-star text-white text-sm"></i>
              </div>
              <div class="text-sm font-medium text-gray-300 group-hover:text-white transition-colors">Miles</div>
            </div>
            <div class="text-xl sm:text-2xl font-bold text-amber-400 mb-1">{{ number_format($milesData['available_miles'] ?? 0) }}</div>
            <div class="text-xs text-gray-400 group-hover:text-gray-300 transition-colors">Available miles</div>
          </a>

          <a href="/account?tab=payments" class="dashboard-card block p-4 sm:p-5 group">
            <div class="flex items-center gap-3 mb-3">
              <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-green-500/80 to-green-600/80 flex items-center justify-center">
                <i class="fas fa-wallet text-white text-sm"></i>
              </div>
              <div class="text-sm font-medium text-gray-300 group-hover:text-white transition-colors">Cashback</div>
            </div>
            <div class="text-xl sm:text-2xl font-bold text-white mb-1">{{ number_format($stats['cashback'] ?? 0) }} <span class="text-base sm:text-lg text-gray-400">RWF</span></div>
            <div class="text-xs text-gray-400 group-hover:text-gray-300 transition-colors">Your available cashback</div>
          </a>
        </div>

      <!-- Enhanced Navigation Tabs -->
      <nav class="border-b border-gray-800 mb-8 relative">
        <div class="absolute inset-x-0 bottom-0 h-px bg-gradient-to-r from-transparent via-gray-700 to-transparent"></div>
        <ul class="flex flex-wrap gap-8 text-sm font-semibold">
          <li>
            <a href="/account?tab=orders" class="nav-tab pb-4 border-b-2 {{ $activeTab === 'orders' ? 'nav-link-active' : 'border-transparent text-gray-400 hover:border-amber-400/50 hover:text-gray-300' }}">
              <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
              </svg>
              Orders
            </a>
          </li>
          <li>
            <a href="/account?tab=miles" class="nav-tab pb-4 border-b-2 {{ $activeTab === 'miles' ? 'nav-link-active' : 'border-transparent text-gray-400 hover:border-amber-400/50 hover:text-gray-300' }}">
              <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
              </svg>
              Miles
            </a>
          </li>
          <li>
            <a href="/account?tab=saved-reels" class="nav-tab pb-4 border-b-2 {{ $activeTab === 'saved-reels' ? 'nav-link-active' : 'border-transparent text-gray-400 hover:border-amber-400/50 hover:text-gray-300' }}">
              <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
              </svg>
              Saved Reels
            </a>
          </li>
          <li>
            <a href="/account?tab=address" class="nav-tab pb-4 border-b-2 {{ $activeTab === 'address' ? 'nav-link-active' : 'border-transparent text-gray-400 hover:border-amber-400/50 hover:text-gray-300' }}">
              <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
              </svg>
              Address
            </a>
          </li>
          <li>
            <a href="/account?tab=deliveries" class="nav-tab pb-4 border-b-2 {{ $activeTab === 'deliveries' ? 'nav-link-active' : 'border-transparent text-gray-400 hover:border-amber-400/50 hover:text-gray-300' }}">
              <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
              </svg>
              Deliveries
            </a>
          </li>
          <li>
            <a href="/account?tab=payments" class="nav-tab pb-4 border-b-2 {{ $activeTab === 'payments' ? 'nav-link-active' : 'border-transparent text-gray-400 hover:border-amber-400/50 hover:text-gray-300' }}">
              <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
              </svg>
              Payments
            </a>
          </li>
          <li>
            <a href="/account?tab=payment-methods" class="nav-tab pb-4 border-b-2 {{ $activeTab === 'payment-methods' ? 'nav-link-active' : 'border-transparent text-gray-400 hover:border-amber-400/50 hover:text-gray-300' }}">
              <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
              </svg>
              Payment Methods
            </a>
          </li>
          <li>
            <a href="/account?tab=reset" class="nav-tab pb-4 border-b-2 {{ $activeTab === 'reset' ? 'nav-link-active' : 'border-transparent text-gray-400 hover:border-amber-400/50 hover:text-gray-300' }}">
              <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
              </svg>
              Password
            </a>
          </li>
        </ul>
      </nav>

      <style>
        .nav-tab {
          display: flex;
          align-items: center;
          transition: all 0.3s var(--ease);
          position: relative;
        }
        
        .nav-tab:hover {
          transform: translateY(-2px);
        }
        
        .nav-link-active {
          color: var(--accent) !important;
          border-color: var(--accent) !important;
          text-shadow: 0 0 10px var(--accent-glow);
        }
        
        .nav-link-active::before {
          content: '';
          position: absolute;
          bottom: -2px;
          left: 0;
          right: 0;
          height: 2px;
          background: linear-gradient(90deg, var(--accent), var(--accent-strong));
          box-shadow: 0 0 10px var(--accent-glow);
        }

        /* Mobile Responsiveness Enhancements */
        @media (max-width: 768px) {
          .max-w-7xl {
            padding: 0 1rem;
          }
          
          .grid {
            gap: 1.5rem;
          }
          
          .sidebar-container {
            position: static;
            max-height: none;
          }
          
          .dashboard-card {
            padding: 1.25rem !important;
          }
          
          .nav-tab {
            font-size: 13px;
            padding-bottom: 0.75rem;
          }
          
          .nav-tab svg {
            width: 1rem;
            height: 1rem;
          }
          
          h2 {
            font-size: 1.25rem;
          }
          
          .grid-cols-1.sm\\:grid-cols-3 {
            grid-template-columns: 1fr;
          }
          
          .md\\:grid-cols-3 {
            grid-template-columns: 1fr !important;
          }
          
          .md\\:col-span-2 {
            grid-column: span 1 !important;
          }
        }

        @media (max-width: 480px) {
          body {
            padding-top: calc(var(--header-h) - 8px);
          }
          
          .max-w-7xl {
            padding: 0 0.75rem;
          }
          
          .dashboard-card {
            padding: 1rem !important;
            margin-bottom: 1rem;
          }
          
          .nav-tab {
            font-size: 12px;
            gap: 0.25rem;
          }
          
          .flex.flex-wrap.gap-8 {
            gap: 1rem;
          }
        }

        /* Loading animation keyframes */
        @keyframes spin {
          0% { transform: rotate(0deg); }
          100% { transform: rotate(360deg); }
        }

        .animate-spin {
          animation: spin 1s linear infinite;
        }

        /* Input focus enhancement */
        .input-focused {
          transform: scale(1.02);
        }

        /* Error and success message styling */
        .alert {
          border-radius: var(--radius);
          padding: 1rem 1.25rem;
          margin: 1rem 0;
          backdrop-filter: blur(10px);
          -webkit-backdrop-filter: blur(10px);
          border: 1px solid;
          animation: slideIn 0.3s var(--ease);
        }

        .alert-success {
          background: rgba(16, 185, 129, 0.1);
          border-color: rgba(16, 185, 129, 0.3);
          color: #10b981;
        }

        .alert-error {
          background: rgba(239, 68, 68, 0.1);
          border-color: rgba(239, 68, 68, 0.3);
          color: #ef4444;
        }

        @keyframes slideIn {
          from {
            opacity: 0;
            transform: translateY(-10px);
          }
          to {
            opacity: 1;
            transform: translateY(0);
          }
        }

        /* Enhanced hover effects */
        .dashboard-card:hover .text-gray-400 {
          color: var(--text-secondary);
        }

        .dashboard-card:hover .text-gray-500 {
          color: var(--text-muted);
        }

        /* Performance optimizations */
        .dashboard-card {
          contain: layout style;
          will-change: transform, box-shadow;
        }
        
        .nav-tab {
          contain: layout;
          will-change: transform, color;
        }
      </style>

  <!-- Payment Section (existing content preserved) -->
  @if($activeTab === 'payments')
  <section id="payments" class="space-y-6">
        <h2 class="text-lg font-semibold text-gray-100">Payments</h2>
        <p class="text-sm text-gray-400">View recent payments, cashback and pay outstanding orders from here.</p>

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

        <div class="dashboard-card p-6">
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
                    
                    @if(empty($rp->is_paid) && empty($rp->payment_status))
                      <a href="/checkout?order={{ $rp->id }}" class="text-sm px-4 py-2 bg-gradient-to-r from-amber-400 to-amber-500 text-black rounded-lg hover:from-amber-300 hover:to-amber-400 font-semibold transition-all transform hover:scale-105">Pay Now</a>
                    @endif
                  </div>
                </li>
              @endforeach
            </ul>
          @endif
        </div>

        <!-- (moved) dashboard overview cards are shown above the tabs -->
      </section>
      @endif

      @if($activeTab === 'payment-methods')
      <section id="payment-methods" class="space-y-6">
        <h2 class="text-lg font-semibold text-gray-100">Payment Methods</h2>
        <p class="text-sm text-gray-400">Manage saved payment methods and select which number is used for cashback.</p>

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
          <div class="dashboard-card p-6">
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

        <!-- Add Mobile Money -->
        <div class="dashboard-card p-6">
          <h3 class="font-semibold mb-6 text-white flex items-center gap-2">
            <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
            </svg>
            Add Mobile Money
          </h3>
          <form method="POST" action="{{ route('account.payment.save') }}" class="space-y-6">
            @csrf
            <input type="hidden" name="type" value="mobile_money">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6">
              <div>
                <label>Provider</label>
                <select name="provider">
                  <option value="">Select provider</option>
                  <option value="mtn">MTN MoMo</option>
                  <option value="airtel">Airtel Money</option>
                </select>
              </div>
              <div class="md:col-span-2">
                <label>Mobile Money Number</label>
                <input type="tel" name="account_number" placeholder="7XXXXXXXX or 2507XXXXXXXX" maxlength="13" pattern="(?:\+?2507\d{8}|07\d{8}|7\d{8})">
              </div>
            </div>
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
              <label class="flex items-center gap-3 text-sm font-medium">
                <input type="checkbox" name="is_default" value="1" id="momo_default">
                Set as default payment method
              </label>
              <label class="flex items-center gap-3 text-sm font-medium">
                <input type="checkbox" name="cashback_default" value="1" id="momo_cashback_default">
                Use for cashback
              </label>
            </div>
            <div>
              <button type="submit" class="px-4 py-2.5 bg-gray-700 border border-gray-600 text-white rounded-lg hover:bg-gray-600 hover:border-gray-500 font-semibold transition-all transform hover:scale-105 shadow-lg text-sm">
                <i class="fas fa-plus mr-2 text-sm"></i>
                Add Mobile Money
              </button>
            </div>
          </form>
        </div>

        <!-- Add Card -->
        <div class="dashboard-card p-6 mt-8">
          <h3 class="font-semibold mb-6 text-white flex items-center gap-2">
            <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
            </svg>
            Add Credit/Debit Card
          </h3>
          <form method="POST" action="{{ route('account.payment.save') }}" class="space-y-6">
            @csrf
            <input type="hidden" name="type" value="card">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6">
              <div>
                <label>Card Brand</label>
                <select name="provider">
                  <option value="">Select brand</option>
                  <option value="visa">Visa</option>
                  <option value="mastercard">Mastercard</option>
                </select>
              </div>
              <div class="md:col-span-2">
                <label>Last 4 Digits or Token</label>
                <input type="text" name="account_number" placeholder="1234" maxlength="4">
              </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 md:gap-6">
              <div>
                <label>Expiry Month</label>
                <input type="text" name="expiry_month" placeholder="MM" maxlength="2">
              </div>
              <div>
                <label>Expiry Year</label>
                <input type="text" name="expiry_year" placeholder="YYYY" maxlength="4">
              </div>
            </div>
            <div class="flex items-center gap-3">
              <input type="checkbox" name="is_default" value="1" id="card_default">
              <label for="card_default" class="text-sm font-medium">Set as default payment method</label>
            </div>
            <div>
              <button type="submit" class="px-4 py-2.5 bg-gray-700 border border-gray-600 text-white rounded-lg hover:bg-gray-600 hover:border-gray-500 font-semibold transition-all transform hover:scale-105 shadow-lg text-sm">
                <i class="fas fa-plus mr-2 text-sm"></i>
                Add Credit Card
              </button>
            </div>
          </form>
        </div>
      </section>
      @endif

      @if($activeTab === 'orders')
      <section id="orders" class="space-y-6">
        <h2 class="text-xl font-bold text-white flex items-center gap-2">
          <svg class="w-6 h-6 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
          </svg>
          Order History
        </h2>
        <div class="dashboard-card p-6">
          @if(empty($orders) || $orders->isEmpty())
            <div class="text-center py-16">
              <svg class="w-16 h-16 mx-auto mb-4 text-gray-500 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
              </svg>
              <h3 class="text-lg font-semibold text-gray-400 mb-2">No orders yet</h3>
              <p class="text-gray-500">When you place your first order, it will appear here.</p>
            </div>
          @else
            @include('user.orders._table')
          @endif
        </div>
      </section>
      @endif

      @if($activeTab === 'miles')
      <section id="miles" class="space-y-6">
        <h2 class="text-xl font-bold text-white flex items-center gap-2">
          <svg class="w-6 h-6 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
          </svg>
          Miles Program
        </h2>
        <div class="dashboard-card p-6">
          @include('user.miles._table')
        </div>
      </section>
      @endif

      @if($activeTab === 'saved-reels')
      <section id="saved-reels" class="space-y-6">
        <h2 class="text-xl font-bold text-white flex items-center gap-2">
          <svg class="w-6 h-6 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
          </svg>
          Saved Reels
        </h2>
        <div class="dashboard-card p-6">
          @include('user.saved_reels._grid')
        </div>
      </section>
      @endif

      @if($activeTab === 'deliveries')
      <section id="deliveries" class="space-y-6">
        <h2 class="text-xl font-bold text-white flex items-center gap-2">
          <svg class="w-6 h-6 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
          </svg>
          My Deliveries
        </h2>
        <div class="dashboard-card p-6">
          @include('user.deliveries._list')
        </div>
      </section>
      @endif

      @if($activeTab === 'address')
      <section id="address" class="space-y-6">
        <h2 class="text-xl font-bold text-white flex items-center gap-2">
          <svg class="w-6 h-6 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
          </svg>
          Delivery Address
        </h2>
        <div class="dashboard-card p-6">
          @include('user.address._panel')
        </div>
      </section>
      @endif

      @if($activeTab === 'reset')
      <section id="reset" class="space-y-6">
        <h2 class="text-xl font-bold text-white flex items-center gap-2">
          <svg class="w-6 h-6 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
          </svg>
          Reset Password
        </h2>
        <div class="dashboard-card p-6">
          @include('user.password._panel')
        </div>
      </section>
      @endif
      </main>
    </div> <!-- End Desktop Layout -->

  <script>
    // Enhanced dropdown functionality
    function toggleDropdown(id) {
      const content = document.getElementById(id + '-content');
      const arrow = document.getElementById(id + '-arrow');
      
      content.classList.toggle('active');
      arrow.classList.toggle('active');
      
      // Add smooth animation
      if (content.classList.contains('active')) {
        content.style.maxHeight = content.scrollHeight + 'px';
      } else {
        content.style.maxHeight = '0px';
      }
    }

    // Enhanced header scroll effect with performance optimization
    (function() {
      const SCROLL_THRESHOLD = 10;
      const elHeader = document.getElementById('site-header');
      let scrolled = false;
      let ticking = false;

      function updateHeader() {
        const next = window.scrollY > SCROLL_THRESHOLD;
        if (next !== scrolled) {
          scrolled = next;
          elHeader.classList.toggle('scrolled', scrolled);
        }
        ticking = false;
      }

      function onScroll() {
        if (!ticking) {
          requestAnimationFrame(updateHeader);
          ticking = true;
        }
      }
      
      window.addEventListener('scroll', onScroll, { passive: true });
      updateHeader();
    })();

    // Smooth reveal animations for dashboard elements
    (function() {
      const observerOptions = {
        root: null,
        rootMargin: '0px 0px -50px 0px',
        threshold: 0.1
      };

      const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
            observer.unobserve(entry.target);
          }
        });
      }, observerOptions);

      // Observe dashboard cards
      document.querySelectorAll('.dashboard-card').forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(30px)';
        card.style.transition = `all 0.6s var(--ease) ${index * 0.1}s`;
        observer.observe(card);
      });

      // Observe nav tabs
      document.querySelectorAll('.nav-tab').forEach((tab, index) => {
        tab.style.transition = `all 0.3s var(--ease) ${index * 0.05}s`;
      });
    })();

    // Desktop user dropdown handling
    const elUserDropdown = document.getElementById('user-dropdown');
    const elUserToggle = document.getElementById('user-toggle');

    function openDropdown(el, open){
      if(!el) return;
      el.classList.toggle('open', open);
      const btn = el.querySelector('button[aria-haspopup]');
      const panel = el.querySelector('.dropdown-panel');
      if(btn) btn.setAttribute('aria-expanded', String(open));
      if(panel) panel.setAttribute('aria-hidden', String(!open));
    }

    document.addEventListener('click', (e)=>{
      const target = e.target;
      if(!(target instanceof Element)) return;
      const wrap = target.closest('[data-dropdown]');
      [elUserDropdown].forEach(drop=>{
        if(drop && drop !== wrap){ drop.classList.remove('open'); }
      });
    });

    document.addEventListener('keydown', (e)=>{
      if(e.key === 'Escape'){
        [elUserDropdown].forEach(drop=>drop?.classList.remove('open'));
      }
    });

    elUserToggle?.addEventListener('click', (e)=>{
      e.stopPropagation();
      const willOpen = !elUserDropdown?.classList.contains('open');
      openDropdown(elUserDropdown, willOpen);
    });

    // Enhanced form interactions
    document.addEventListener('DOMContentLoaded', function() {
      // Add focus ring animation to all inputs
      const inputs = document.querySelectorAll('input, textarea, select');
      inputs.forEach(input => {
        input.addEventListener('focus', function() {
          this.parentElement.classList.add('input-focused');
        });
        
        input.addEventListener('blur', function() {
          this.parentElement.classList.remove('input-focused');
        });
      });

      // Enhanced mobile sidebar toggle - Make it global
      window.toggleMobileSidebar = function() {
        const sidebar = document.getElementById('sidebar');
        const backdrop = document.getElementById('mobile-backdrop');
        const isOpen = sidebar.classList.contains('mobile-open');
        
        if (isOpen) {
          closeMobileSidebar();
        } else {
          openMobileSidebar();
        }
      }
      
      window.openMobileSidebar = function() {
        const sidebar = document.getElementById('sidebar');
        const backdrop = document.getElementById('mobile-backdrop');
        
        if (sidebar && backdrop) {
          sidebar.classList.add('mobile-open');
          backdrop.style.opacity = '1';
          backdrop.style.pointerEvents = 'auto';
          document.body.style.overflow = 'hidden'; // Prevent background scroll
        }
      }
      
      window.closeMobileSidebar = function() {
        const sidebar = document.getElementById('sidebar');
        const backdrop = document.getElementById('mobile-backdrop');
        
        if (sidebar && backdrop) {
          sidebar.classList.remove('mobile-open');
          backdrop.style.opacity = '0';
          backdrop.style.pointerEvents = 'none';
          document.body.style.overflow = 'auto'; // Restore scroll
        }
      }

      // Close mobile sidebar when clicking backdrop
      document.getElementById('mobile-backdrop').addEventListener('click', closeMobileSidebar);
      
      // Close mobile sidebar when clicking outside
      document.addEventListener('click', function(e) {
        const sidebar = document.getElementById('sidebar');
        const toggleBtn = e.target.closest('button[onclick="toggleMobileSidebar()"]');
        
        if (!sidebar.contains(e.target) && !toggleBtn && window.innerWidth < 1024) {
          closeMobileSidebar();
        }
      });
      
      // Handle window resize
      window.addEventListener('resize', function() {
        if (window.innerWidth >= 1024) {
          closeMobileSidebar();
        }
      });

      // Add loading states on submit without blocking the submission
      const forms = document.querySelectorAll('form');
      forms.forEach(form => {
        form.addEventListener('submit', (e) => {
          const btn = e.submitter;
          if (!btn || btn.type !== 'submit') return;
          btn.innerHTML = '<svg class="animate-spin w-5 h-5 mr-2 inline-block" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="m4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>Processing...';
          btn.disabled = true;
        });
      });
    });

    // Mobile user dropdown handling
    const elMobileUserDropdown = document.getElementById('mobile-user-dropdown');
    const elMobileUserToggle = document.getElementById('mobile-user-toggle');

    function openDropdown(el, open) {
      if (!el) return;
      el.classList.toggle('open', open);
      const btn = el.querySelector('button[aria-haspopup]');
      const panel = el.querySelector('.dropdown-panel');
      if (btn) btn.setAttribute('aria-expanded', String(open));
      if (panel) panel.setAttribute('aria-hidden', String(!open));
    }

    document.addEventListener('click', (e) => {
      const target = e.target;
      if (!(target instanceof Element)) return;
      const wrap = target.closest('[data-dropdown]');
      [elMobileUserDropdown].forEach(drop => {
        if (drop && drop !== wrap) {
          drop.classList.remove('open');
        }
      });
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') {
        [elMobileUserDropdown].forEach(drop => drop?.classList.remove('open'));
      }
    });

    elMobileUserToggle?.addEventListener('click', (e) => {
      e.stopPropagation();
      const willOpen = !elMobileUserDropdown?.classList.contains('open');
      openDropdown(elMobileUserDropdown, willOpen);
    });
  </script>
</body>
</html>
