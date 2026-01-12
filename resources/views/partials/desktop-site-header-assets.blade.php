@once
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <style>
    /* Desktop-only header styling for legal/support pages */
    @media (min-width: 1024px) {
      :root {
        --bg: #000000;
        --bg-deep: #030305;
        --glass: rgba(255, 255, 255, 0.03);

        --accent: #f3b93a;
        --accent-strong: #fbbf24;
        --accent-glow: rgba(243, 185, 58, 0.3);
        --muted: #8b93a0;
        --muted-2: #aeb6bd;

        --shadow-soft: 0 8px 26px rgba(0, 0, 0, 0.6);
        --shadow-strong: 0 18px 50px rgba(0, 0, 0, 0.7);

        --header-h: 56px;
        --radius: 12px;
        --ease: cubic-bezier(.2, .9, .25, 1);

        --container-w: 1100px;
        --trans: 200ms var(--ease);
      }

      body {
        padding-top: var(--header-h) !important;
        overflow-x: hidden;
      }

      .container {
        max-width: var(--container-w);
        margin: 0 auto;
        padding: 0 20px;
      }

      header.site-header {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        z-index: 70;
        width: 100%;
        height: var(--header-h);
        transition: all .35s var(--ease);
        background: linear-gradient(135deg, rgba(10, 10, 10, 0.85) 0%, rgba(20, 15, 10, 0.9) 50%, rgba(15, 10, 5, 0.85) 100%);
        border-bottom: 2px solid transparent;
        backdrop-filter: blur(20px) saturate(120%);
        -webkit-backdrop-filter: blur(20px) saturate(120%);
        overflow: visible;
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
        animation: desktopHeaderBorderFlow 8s linear infinite;
        opacity: 0.6;
        z-index: 1;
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
        animation: desktopHeaderOrbFloat 15s ease-in-out infinite;
        pointer-events: none;
        filter: blur(40px);
        opacity: 0.3;
        transform: translateY(-50%);
        z-index: 0;
      }

      @keyframes desktopHeaderBorderFlow {
        0% { left: -100%; }
        100% { left: 100%; }
      }

      @keyframes desktopHeaderOrbFloat {
        0%, 100% { transform: translate(0, -50%) scale(1); }
        33% { transform: translate(30px, calc(-50% + 10px)) scale(1.1); }
        66% { transform: translate(-20px, calc(-50% - 5px)) scale(0.9); }
      }

      header.site-header.scrolled {
        background: linear-gradient(135deg, rgba(5, 5, 5, 0.98) 0%, rgba(15, 10, 8, 0.98) 50%, rgba(10, 8, 5, 0.98) 100%);
        box-shadow: 0 10px 40px rgba(243, 185, 58, 0.1), 0 20px 60px rgba(0, 0, 0, 0.9);
        border-bottom-color: rgba(243, 185, 58, 0.2);
      }

      .header-inner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 8px 0;
        height: 100%;
        position: relative;
        z-index: 2;
      }

      .logo-wrap {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 6px;
        border-radius: 12px;
        transition: transform .35s var(--ease), filter .35s var(--ease);
        position: relative;
        z-index: 2;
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
        transform: translateY(-2px);
      }

      .logo-wrap:hover::before {
        opacity: 1;
      }

      .logo-badge {
        position: relative;
        padding: 8px;
        border-radius: 12px;
        background: linear-gradient(135deg, rgba(243, 185, 58, 0.1), rgba(251, 191, 36, 0.05));
        border: 1px solid rgba(243, 185, 58, 0.3);
        box-shadow:
          0 4px 14px rgba(0, 0, 0, 0.6),
          inset 0 1px 0 rgba(255, 255, 255, 0.1),
          0 0 20px rgba(243, 185, 58, 0.1);
        display: flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
      }

      .logo-badge img {
        display: block;
        width: 20px;
        height: 20px;
        border-radius: 6px;
        object-fit: cover;
      }

      .logo-dot {
        position: absolute;
        top: -3px;
        right: -3px;
        width: 10px;
        height: 10px;
        background: #10b981;
        border-radius: 999px;
        box-shadow: 0 0 0 2px rgba(0, 0, 0, 0.8);
      }

      .logo-text {
        display: block;
      }

      .logo-title {
        font-size: 15px;
        font-weight: 800;
        line-height: 1.2;
        background: linear-gradient(135deg, #fef3c7, var(--accent-strong), #fde68a);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        letter-spacing: 0.5px;
      }

      .logo-sub {
        font-size: 11px;
        opacity: .7;
        line-height: 1.3;
        color: var(--muted-2);
        font-weight: 500;
        letter-spacing: 0.3px;
      }

      .spacer {
        flex: 1;
        min-width: 8px;
      }

      .header-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        position: relative;
        z-index: 2;
      }

      .hbtn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 36px;
        height: 36px;
        padding: 0 14px;
        border-radius: 11px;
        border: 1px solid rgba(243, 185, 58, 0.15);
        background: linear-gradient(135deg, rgba(30, 30, 30, 0.6), rgba(20, 20, 20, 0.8));
        color: #e6eef0;
        cursor: pointer;
        transition: all .25s var(--ease);
        box-shadow:
          0 4px 12px rgba(0, 0, 0, 0.5),
          inset 0 1px 0 rgba(255, 255, 255, 0.05);
        -webkit-tap-highlight-color: transparent;
        font-weight: 500;
        font-size: 13px;
        position: relative;
        overflow: hidden;
      }

      .hbtn:hover {
        transform: translateY(-3px);
        box-shadow:
          0 8px 24px rgba(0, 0, 0, 0.6),
          0 0 30px rgba(243, 185, 58, 0.2),
          inset 0 1px 0 rgba(255, 255, 255, 0.1);
        background: linear-gradient(135deg, rgba(40, 35, 30, 0.8), rgba(30, 25, 20, 0.9));
        border-color: rgba(243, 185, 58, 0.4);
      }

      .hbtn .icon {
        width: 18px;
        height: 18px;
        display: inline-block;
        flex: 0 0 auto;
        opacity: .95;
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

      .dropdown {
        position: relative;
      }

      .dropdown-panel {
        position: absolute;
        top: calc(100% + 10px);
        right: 0;
        min-width: 240px;
        border-radius: 16px;
        overflow: hidden;
        border: 1px solid rgba(243, 185, 58, 0.2);
        backdrop-filter: blur(16px) saturate(120%);
        -webkit-backdrop-filter: blur(16px) saturate(120%);
        background: linear-gradient(135deg, rgba(15, 15, 15, 0.98), rgba(20, 18, 15, 0.98));
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.8);
        display: none;
        z-index: 100;
      }

      .dropdown.open .dropdown-panel {
        display: block;
      }

      .dropdown-list {
        max-height: 400px;
        overflow-y: auto;
      }

      .dropdown-item {
        width: 100%;
        display: block;
        text-align: left;
        padding: 12px 16px;
        color: #e9eef0;
        background: transparent;
        border: none;
        cursor: pointer;
        font-size: 14px;
      }

      .dropdown-item:hover {
        background: rgba(243, 185, 58, 0.08);
        color: var(--accent-strong);
      }

      .dropdown-head {
        padding: 14px 16px;
        border-bottom: 1px solid rgba(243, 185, 58, 0.15);
        color: #eef4f6;
        background: linear-gradient(180deg, rgba(243, 185, 58, 0.05), transparent);
      }

      .dropdown-head-title {
        font-weight: 600;
        font-size: 15px;
      }

      .dropdown-muted {
        color: var(--muted);
        font-size: 13px;
        margin-top: 4px;
      }

      /* Hide header Pay with Toonga + Search */
      #toongaOpenNav {
        display: none !important;
      }

      .header-actions .hbtn[title="Search"],
      .header-actions .hbtn[aria-label="Search"] {
        display: none !important;
      }
    }

    /* On mobile/tablet, do not show this desktop header */
    @media (max-width: 1023px) {
      #site-header {
        display: none !important;
      }
    }
  </style>
@endonce
