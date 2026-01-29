<!doctype html> 
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Toonga Marketplace - Products</title>

  <link rel="icon" type="image/png" href="{{ asset('image/logo.png') }}">
  <link rel="shortcut icon" type="image/png" href="{{ asset('image/logo.png') }}">
  <link rel="apple-touch-icon" href="{{ asset('image/logo.png') }}">

  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

    /* ========= RESET & BASE ========= */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        -webkit-tap-highlight-color: transparent;
        font-family: 'Plus Jakarta Sans', 'Inter', system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
    }

    html {
        font-size: 16px;
        -webkit-text-size-adjust: 100%;
        -ms-text-size-adjust: 100%;
    }

    html, body {
        width: 100%;
        height: 100%;
        overflow-x: hidden;
        background: #000000;
        color: #e8eef1;
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
    }

    body {
        background-color: #000000 !important;
        color: #e8eef1;
        line-height: 1.6;
        touch-action: manipulation;
        padding-top: var(--header-h);
        transition: background .3s var(--ease), color .3s var(--ease);
    }

    :root {
        --bg: #000000;
        --bg-elevated: #000000;
        --bg-deep: #000000;
        --glass: rgba(255,255,255,0.04);
        --glass-soft: rgba(255,255,255,0.02);
        --accent: #f3b93a;
        --accent-strong: #fbbf24;
        --accent-glow: rgba(243,185,58,0.22);
        /* Neutral borders by default (less “gold everywhere”). */
        --edge: rgba(148,163,184,0.35);
        --edge-soft: rgba(148,163,184,0.25);
        --edge-strong: rgba(243,185,58,0.55);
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
        --radius: 12px;
        --content-padding: 16px;
        --card-gap: 16px;
        --container-max: 1200px;
    }

    @media (max-width: 480px) {
        :root {
            --header-h: 52px;
            --bottom-nav-h: 68px;
            --content-padding: 12px;
            --card-gap: 12px;
        }
    }

    @media (min-width: 600px) {
        :root {
            --content-padding: 20px;
            --card-gap: 20px;
        }
    }

    @media (min-width: 768px) {
        :root {
            --header-h: 60px;
            --bottom-nav-h: 70px;
        }
    }

    @media (min-width: 1024px) {
        :root {
            --header-h: 64px;
            --content-padding: 20px;
            --card-gap: 20px;
        }
    }

    a { color: inherit; text-decoration: none; }
    a:hover { text-decoration: none; }

    /* ========= HEADER ========= */
    .header {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        width: 100%;
        height: var(--header-h);
        background: #000000;
        border-bottom: 1px solid rgba(15,23,42,0.9);
        backdrop-filter: blur(18px);
        z-index: 200;
        box-shadow: 0 12px 40px rgba(0,0,0,0.9);
    }

    .header-inner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        height: 100%;
        width: 100%;
        padding: 0 10px;
    }

    .logo {
        display: flex;
        align-items: center;
        gap: 8px;
        font-weight: 800;
        font-size: 18px;
        color: var(--accent);
        letter-spacing: .02em;
        transition: all var(--trans);
    }

    .logo img,
    .logo svg {
        width: 26px;
        height: 26px;
        border-radius: 9px;
        flex-shrink: 0;
    }

    .logo-text {
        display: flex;
        flex-direction: column;
        line-height: 1.1;
    }

    .logo-main {
        font-size: 15px;
    }

    .logo-sub {
        font-size: 10px;
        font-weight: 500;
        color: var(--muted-soft);
        opacity: .9;
    }

    .header-actions {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .nav-toggle {
        width: 32px;
        height: 32px;
        background: #000000;
        border: 1px solid rgba(55,65,81,0.9);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #e5e7eb;
        cursor: pointer;
        transition: all var(--trans);
        box-shadow: 0 10px 26px rgba(0,0,0,0.9);
    }

    .nav-toggle:hover {
        background: #000000;
        border-color: rgba(243,185,58,0.55);
        color: var(--accent);
        transform: translateY(-1px);
    }

    .nav-toggle:active {
        transform: scale(0.95);
        transition: all 0.1s ease;
    }

    /* ========= MAIN CONTAINER ========= */
    .container {
        max-width: var(--container-w);
        width: 100%;
        margin: 0 auto;
        padding: 10px 14px calc(var(--bottom-nav-h) + 14px);
        min-height: 100vh;
        position: relative;
    }

    @media (min-width: 768px) {
        .container {
            padding-bottom: var(--content-padding);
        }
    }

    /* ========= HERO ========= */
    .page-hero {
        display: grid;
        gap: 6px;
        padding: 7px;
        margin: 4px 0 10px;
        border-radius: 20px;
        position: relative;
        overflow: hidden;
        border: 1px solid var(--edge-soft);
        background: radial-gradient(circle at top right, rgba(243,185,58,0.10), transparent 45%),
                    radial-gradient(circle at bottom left, rgba(57,57,57,0.18), transparent 55%),
                    linear-gradient(135deg, #000000 0%, #0a0a0a 100%);
        box-shadow: none;
    }

    .page-hero::before {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, rgba(243,185,58,0.08), transparent 55%);
        mix-blend-mode: normal;
        pointer-events: none;
        opacity: 0.35;
    }

    .page-hero h1 {
        font-size: clamp(14px, 4.6vw, 19px);
        letter-spacing: -0.02em;
        font-weight: 800;
        color: #f8fafc;
        margin-bottom: 3px;
        position: relative;
        z-index: 1;
        background: linear-gradient(135deg, var(--accent), var(--accent-strong));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .page-hero p {
        color: var(--muted-soft);
        font-size: clamp(10px, 3vw, 12px);
        line-height: 1.4;
        max-width: 55ch;
        position: relative;
        z-index: 1;
    }

    .hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 9px;
        border-radius: 999px;
        font-size: 9px;
        font-weight: 600;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #fefce8;
        background: rgba(243,185,58,0.16);
        border: 1px solid var(--edge);
        backdrop-filter: blur(8px);
        margin-bottom: 4px;
        position: relative;
        z-index: 1;
        box-shadow: none;
    }

    .hero-stat-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 6px;
        position: relative;
        z-index: 1;
    }

    .hero-stat {
        padding: 7px 9px;
        border-radius: 14px;
        border: 1px solid var(--edge);
        background: #000000;
        box-shadow: none;
        display: grid;
        gap: 1px;
        min-width: 0;
    }

    .hero-stat span {
        font-size: 8px;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: var(--muted-soft);
    }

    .hero-stat strong {
        font-size: clamp(12px, 3.2vw, 16px);
        color: var(--accent);
        font-weight: 800;
    }

    @media (max-width: 480px) {
        .page-hero {
            padding: 6px;
            gap: 6px;
        }
        .hero-stat-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 6px;
        }
    }

    @media (min-width: 720px) {
        .page-hero {
            grid-template-columns: 1.2fr 0.8fr;
            align-items: center;
        }
    }

    /* ========= QUICK FILTER CHIPS ========= */
    .quick-chip-bar {
        display: flex;
        gap: 10px;
        overflow-x: auto;
        margin: -4px 0 18px;
        padding: 0 2px 6px;
        scroll-snap-type: x proximity;
        scrollbar-width: none;
    }

    .quick-chip-bar::-webkit-scrollbar {
        height: 0;
        display: none;
    }

    .quick-chip {
        flex: 0 0 auto;
        scroll-snap-align: start;
        padding: 9px 16px;
        border-radius: 999px;
        background: #000000;
        border: 1px solid var(--edge);
        color: #e5e7eb;
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 0.01em;
        text-decoration: none;
        transition: all var(--trans-fast);
        box-shadow: none;
    }

    .quick-chip:focus-visible {
        outline: 2px solid rgba(243,185,58,0.45);
        outline-offset: 2px;
    }

    .quick-chip:hover {
        background: #000000;
        border-color: rgba(243,185,58,0.55);
        color: #f9fafb;
        transform: translateY(-1px);
        box-shadow: none;
    }

    .quick-chip.active {
        background: linear-gradient(135deg, rgba(243,185,58,0.78) 0%, rgba(243,185,58,0.58) 100%);
        color: #0a0a0a;
        border-color: rgba(243,185,58,0.6);
        box-shadow: none;
        font-weight: 700;
    }

    /* ========= ACTIVE FILTERS ========= */
    .active-filters {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
        padding: 14px 16px;
        margin-bottom: 18px;
        border-radius: 16px;
        background: rgba(10,10,10,0.96);
        border: 1px solid rgba(243,185,58,0.18);
        box-shadow: inset 0 1px 0 rgba(255,255,255,0.04), 0 12px 28px rgba(0,0,0,0.75);
    }

    .active-filters-label {
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: rgba(226,232,240,0.7);
        margin-right: 6px;
    }

    .filter-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 12px;
        border-radius: 999px;
        background: rgba(243,185,58,0.1);
        border: 1px solid rgba(243,185,58,0.28);
        color: #f9fafb;
        font-size: 12px;
        text-decoration: none;
        transition: background .2s var(--ease), border-color .2s var(--ease), color .2s var(--ease);
    }

    .filter-pill:hover {
        background: rgba(243,185,58,0.2);
        border-color: rgba(243,185,58,0.4);
        color: #020617;
    }

    .filter-pill-remove {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 16px;
        height: 16px;
        border-radius: 50%;
        background: rgba(255,255,255,0.15);
        color: inherit;
        font-size: 11px;
        font-weight: 700;
    }

    .clear-filters {
        margin-left: auto;
        font-size: 12px;
        font-weight: 600;
        color: var(--accent);
        text-decoration: none;
        transition: color .2s var(--ease);
    }

    .clear-filters:hover {
        color: var(--accent);
    }

    /* ========= TOOLBAR ========= */
    .toolbar {
        background: #000000;
        backdrop-filter: blur(18px);
        border: 1px solid var(--edge);
        padding: 10px 12px;
        border-radius: 14px;
        position: sticky;
        top: calc(var(--header-h) - 50px);
        z-index: 180;
        box-shadow: none;
        margin-bottom: 18px;
        display: grid;
        gap: 12px;
    }

    .toolbar .search-row {
        display: grid;
        grid-template-columns: 1fr auto;
        gap: 10px;
        align-items: center;
    }

    .toolbar .search-input-wrapper {
        position: relative;
        flex: 1;
        min-width: 0;
    }

    .toolbar .search-input {
        width: 100%;
        height: 42px;
        padding: 10px 44px 10px 42px;
        border-radius: 12px;
        border: 1px solid var(--edge);
        background: rgba(255,255,255,0.06);
        color: #fff;
        font-size: 14px;
        outline: none;
        transition: all 0.18s ease;
        box-shadow: none;
    }

    .toolbar .search-input:focus {
        border-color: var(--accent);
        box-shadow: none;
    }

    .toolbar .search-input::placeholder {
        color: #9ca3af;
    }

    .toolbar .search-icon {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #9ca3af;
        width: 18px;
        height: 18px;
    }

    .toolbar .search-submit {
        position: absolute;
        right: 6px;
        top: 50%;
        transform: translateY(-50%);
        width: 34px;
        height: 34px;
        border-radius: 999px;
        border: 1px solid var(--edge);
        background: linear-gradient(135deg, var(--accent), var(--accent-strong));
        color: #111;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        box-shadow: none;
    }

    .toolbar .filters-toggle {
        padding: 10px 14px;
        border-radius: 12px;
        border: 1px solid var(--edge);
        background: rgba(243,185,58,0.12);
        color: var(--accent);
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        white-space: nowrap;
        transition: all .2s;
        box-shadow: none;
    }

    .toolbar .filters-toggle:hover {
        background: rgba(243,185,58,0.18);
    }

    @media (max-width: 480px) {
        .toolbar .filters-toggle { padding-inline: 12px; font-size: 12px; }
    }

    /* ========= FILTERS PANEL ========= */
    .filters {
        margin-top: 12px;
        padding: 14px;
        background: rgba(9,9,9,0.98);
        border-radius: 14px;
        border: 1px solid var(--edge);
        display: none;
        opacity: 0;
        transform: translateY(-6px);
        transition: opacity .25s var(--ease), transform .25s var(--ease);
        box-shadow: none;
    }

    .filters.show {
        display: block;
        opacity: 1;
        transform: translateY(0);
    }

    .filters-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }

    .filters-header h3 {
        font-size: 15px;
        font-weight: 600;
    }

    .filters .filter-section {
        margin-bottom: 14px;
    }

    .filters .filter-section:last-child {
        margin-bottom: 0;
    }

    .filter-label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 6px;
    }

    .price-inputs {
        display: flex;
        gap: 8px;
    }

    .price-input {
        flex: 1;
        padding: 8px 10px;
        border-radius: 8px;
        border: 1px solid rgba(243,185,58,0.3);
        background: rgba(255,255,255,0.04);
        color: #fff;
        font-size: 13px;
        outline: none;
    }

    .price-input::placeholder {
        color: #9ca3af;
    }

    .radio-group,
    .checkbox-group {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .radio-option,
    .checkbox-option {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        color: #e5e7eb;
        cursor: pointer;
    }

    .filters .sort-select {
        width: 100%;
        padding: 8px 10px;
        border-radius: 8px;
        border: 1px solid rgba(243,185,58,0.3);
        background: rgba(255,255,255,0.04);
        color: #fff;
        font-size: 13px;
        outline: none;
    }

    .filters .apply-btn {
        width: 100%;
        margin-top: 6px;
        padding: 10px 12px;
        border-radius: 10px;
        border: none;
        background: var(--accent);
        color: #000;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        transition: background .2s, transform .1s;
    }

    .filters .apply-btn:hover {
        background: var(--accent-strong);
        transform: translateY(-1px);
    }

    /* ========= PRODUCTS SECTION ========= */
    .products-section {
        margin-top: 8px;
    }

    .section-title {
        font-size: clamp(16px, 3vw, 18px);
        font-weight: 600;
        margin-bottom: 10px;
        color: #f5f5f5;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .product-cards {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 8px;
        align-items: stretch;
    }

    @media (min-width: 480px) {
        .product-cards {
            grid-template-columns: repeat(2, 1fr);
            gap: 8px;
        }
    }

    @media (min-width: 768px) {
        .product-cards {
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
        }
    }

    @media (min-width: 1024px) {
        .product-cards {
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
        }
    }

    /* ========= PRODUCT CARD - MODERN REDESIGN ========= */
    .product-card {
        background: #121212;
        border-radius: 9px;
        overflow: hidden;
        border: 1px solid rgba(255,255,255,0.14);
        cursor: pointer;
        display: flex;
        flex-direction: column;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        height: 100%;
        box-shadow: inset 0 1px 0 rgba(255,255,255,0.06), 0 10px 22px rgba(0,0,0,0.55);
    }

    .product-card:hover {
        transform: translateY(-2px);
        border-color: rgba(245,158,11,0.3);
        box-shadow: 
            0 8px 16px -4px rgba(0,0,0,0.4),
            0 2px 6px -2px rgba(0,0,0,0.2),
            0 0 0 1px rgba(245,158,11,0.1);
    }

    .product-card:active {
        transform: translateY(0);
    }

    .card-image {
        position: relative;
        aspect-ratio: 3/2;
        background: #0a0a0a;
        border-bottom: 1px solid rgba(255,255,255,0.08);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 10px;
        overflow: hidden;
    }

    @media (min-width: 480px) {
        .card-image {
            aspect-ratio: 4/3;
            padding: 8px;
        }
    }

    .card-image img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        transition: transform 0.3s ease;
        will-change: transform;
    }

    .product-card:hover .card-image img {
        transform: scale(1.05);
    }

    @media (min-width: 768px) {
        .card-image {
            min-height: 128px;
        }
        .card-image img {
            max-height: 156px;
        }
    }

    .card-discount-badge {
        position: absolute;
        top: 6px;
        left: 6px;
        background: #f59e0b;
        color: #000;
        padding: 2px 7px;
        border-radius: 12px;
        font-size: 9px;
        font-weight: 700;
        z-index: 10;
        box-shadow: 0 1px 3px rgba(0,0,0,0.3);
    }

    .card-stock-badge {
        position: absolute;
        top: 6px;
        right: 6px;
        background: #dc2626;
        color: #fff;
        padding: 2px 7px;
        border-radius: 12px;
        font-size: 8px;
        font-weight: 700;
        z-index: 10;
        box-shadow: 0 1px 3px rgba(0,0,0,0.3);
    }

    .card-content {
        padding: 8px;
        display: flex;
        flex-direction: column;
        gap: 5px;
        flex: 1;
    }

    @media (min-width: 480px) {
        .card-content {
            padding: 8px;
            gap: 5px;
        }
    }

    .card-title {
        font-size: 12px;
        font-weight: 600;
        line-height: 1.3;
        color: #e5e5e5;
        margin: 0;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        text-overflow: ellipsis;
        min-height: 30px;
        transition: color 0.2s ease;
    }

    @media (min-width: 480px) {
        .card-title {
            font-size: 11px;
            min-height: 28px;
        }
    }

    .product-card:hover .card-title {
        color: #fff;
    }

    .card-meta {
        display: flex;
        flex-direction: column;
        gap: 2px;
        font-size: 8px;
        color: #9ca3af;
    }

    .card-meta-item {
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .card-meta-item i {
        font-size: 8px;
        color: #f59e0b;
    }

    .card-price-section {
        display: flex;
        align-items: baseline;
        gap: 5px;
        margin-top: auto;
        padding-top: 4px;
    }

    .card-price {
        font-size: 16px;
        font-weight: 700;
        color: #f59e0b;
        letter-spacing: -0.02em;
    }

    @media (min-width: 480px) {
        .card-price {
            font-size: 14px;
        }
    }

    .card-price-old {
        font-size: 11px;
        color: #6b7280;
        text-decoration: line-through;
        opacity: 0.6;
    }

    .card-actions {
        display: flex;
        gap: 4px;
        margin-top: 6px;
    }

    .card-quantity-controls {
        display: flex;
        align-items: center;
        gap: 3px;
        padding: 2px 4px;
        border-radius: 6px;
        border: 1px solid rgba(255,255,255,0.18);
        background: rgba(0,0,0,0.4);
    }

    .card-quantity-btn {
        width: 18px;
        height: 18px;
        border-radius: 5px;
        border: none;
        background: rgba(245,158,11,0.15);
        color: #f59e0b;
        font-size: 11px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    @media (min-width: 480px) {
        .card-quantity-btn {
            width: 16px;
            height: 16px;
            font-size: 10px;
        }
    }

    .card-quantity-btn:hover {
        background: rgba(245,158,11,0.25);
        transform: scale(1.1);
    }

    .card-quantity-btn:active {
        transform: scale(0.95);
    }

    .card-quantity-value {
        min-width: 18px;
        text-align: center;
        font-size: 11px;
        font-weight: 600;
        color: #fff;
    }

    @media (min-width: 480px) {
        .card-quantity-value {
            min-width: 16px;
            font-size: 10px;
        }
    }

    .card-btn {
        flex: 1;
        height: 30px;
        border-radius: 7px;
        border: none;
        font-size: 11px;
        font-weight: 600;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 4px;
        text-decoration: none;
        transition: all 0.2s ease;
        letter-spacing: 0.01em;
    }

    @media (min-width: 480px) {
        .card-btn {
            height: 28px;
            font-size: 10px;
        }
    }

    .card-btn-primary {
        background: #f59e0b;
        color: #000;
    }

    .card-btn-primary:hover {
        background: #ea950b;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(245,158,11,0.4);
    }

    .card-btn-primary:active {
        transform: translateY(0);
    }

    .card-btn:disabled {
        opacity: 0.55;
        cursor: not-allowed;
    }

    .card-btn i {
        font-size: 9px;
    }

    /* DRAWER */
    .drawer-mask {
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.65);
        backdrop-filter: blur(6px);
        z-index: 250;
        opacity: 0;
        pointer-events: none;
        transition: opacity var(--trans);
    }
    .drawer-mask.open {
        opacity: 1;
        pointer-events: auto;
    }

    .app-drawer {
        position: fixed;
        top: var(--header-h);
        right: 0;
        bottom: var(--bottom-nav-h);
        width: 82%;
        max-width: 380px;
        background: #000000;
        border-left: 0px solid rgba(30,64,175,0.75);
        box-shadow: -30px 0 60px rgba(0,0,0,0.98);
        transform: translateX(100%);
        transition: transform var(--trans);
        z-index: 300;
        display: flex;
        flex-direction: column;
    }
    .app-drawer.open { transform: translateX(0); }

    .drawer-scroller {
        flex: 1;
        overflow-y: auto;
        padding: 14px 14px 18px;
    }

    .drawer-header {
        padding-bottom: 12px;
        margin-bottom: 12px;
        border-bottom: 1px solid rgba(30,64,175,0.7);
    }

    .drawer-title-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 6px;
    }

    .drawer-title {
        font-size: 15px;
        font-weight: 800;
        color: #f9fafb;
    }

    .drawer-chip {
        font-size: 9px;
        text-transform: uppercase;
        letter-spacing: .12em;
        padding: 5px 9px;
        border-radius: 999px;
        background: #000000;
        border: 1px solid rgba(148,163,184,0.55);
        color: #e5e7eb;
        white-space: nowrap;
    }

    .drawer-links {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .drawer-section-heading {
        margin: 16px 2px 4px;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: .16em;
        color: #6b7280;
    }

    .drawer-link {
        position: relative;
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 11px 11px 11px 12px;
        border-radius: 14px;
        color: #e8eef1;
        border: 1px solid rgba(31,41,55,0.9);
        font-size: 13px;
        background: #000000;
        box-shadow: 0 16px 40px rgba(0,0,0,0.95);
        transition: all var(--trans-fast);
    }

    .drawer-link--accent {
        border-color: rgba(243,185,58,0.55);
        background: radial-gradient(circle at 0 0, rgba(243,185,58,0.12), transparent 65%), #000000;
    }

    .drawer-icon-wrap {
        width: 26px;
        height: 26px;
        border-radius: 999px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #000000;
        border: 1px solid rgba(148,163,184,0.65);
        flex-shrink: 0;
    }

    .drawer-icon-wrap i {
        font-size: 13px;
        color: var(--accent);
    }

    .drawer-text-block {
        display: flex;
        flex-direction: column;
        gap: 2px;
    }

    .drawer-link-title {
        font-size: 13px;
        font-weight: 600;
        color: #f9fafb;
    }

    .drawer-link-caption {
        font-size: 11px;
        color: #9ca3af;
    }

    .drawer-tag {
        position: absolute;
        right: 10px;
        top: 10px;
        font-size: 9px;
        text-transform: uppercase;
        letter-spacing: .12em;
        padding: 3px 7px;
        border-radius: 999px;
        background: rgba(22,163,74,0.14);
        color: #4ade80;
        border: 1px solid rgba(22,163,74,0.7);
    }

    .drawer-link:hover {
        background: #000000;
        border-color: rgba(243,185,58,0.55);
        transform: translateY(-1px);
        box-shadow: 0 20px 48px rgba(0,0,0,1);
    }

    .drawer-link:active {
        transform: translateY(0) scale(0.98);
        box-shadow: 0 10px 30px rgba(0,0,0,1);
        transition: all 0.1s ease;
    }

    .drawer-link .drawer-icon-wrap {
        transition: transform 0.3s var(--ease);
    }

    .drawer-link:hover .drawer-icon-wrap {
        transform: rotate(5deg) scale(1.05);
    }

    /* BOTTOM NAV */
    .app-bottom-nav {
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        height: var(--bottom-nav-h);
        background: #000000;
        border-top: 1px solid rgba(243,185,58,0.2);
        z-index: 150;
        padding: env(safe-area-inset-bottom) 0 0;
        display: flex;
        align-items: center;
        justify-content: space-around;
    }

    .bn-item {
        position: relative;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 8px;
        border-radius: 8px;
        color: #8b93a0;
        font-size: 10px;
        font-weight: 500;
        text-decoration: none;
        transition: all .3s var(--ease);
        min-width: 48px;
        gap: 4px;
    }

    .ico {
        width: 20px;
        height: 20px;
        fill: currentColor;
    }

    .bn-label {
        font-size: 10px;
        font-weight: 500;
        color: inherit;
    }

    .bn-item:hover,
    .bn-item.active {
        color: var(--accent);
        background: rgba(243,185,58,0.08);
        transform: translateY(-2px);
    }

    .bn-item:active {
        transform: translateY(0) scale(0.95);
        transition: all 0.1s ease;
    }

    .bn-item .ico,
    .bn-item img {
        transition: transform 0.3s var(--ease);
        flex-shrink: 0;
    }

    .bn-item img {
        width: 24px;
        height: 24px;
        border-radius: 6px;
        object-fit: cover;
    }

    .bn-item:hover .ico,
    .bn-item:hover img {
        transform: scale(1.1);
    }

    .bn-count {
        position: absolute;
        top: 6px;
        right: 18px;
        min-width: 18px;
        height: 18px;
        padding: 0 6px;
        border-radius: 999px;
        background: var(--accent-strong);
        color: #111;
        font-size: 11px;
        font-weight: 700;
        line-height: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 6px 16px rgba(0,0,0,0.45);
    }

    /* (Bottom nav styles removed – using shared partial `mobile-app-nav`) */

    /* ========= PAGINATION ========= */
    .pagination,
    .pagination li,
    .pagination a,
    .pagination span {
        background: transparent !important;
        border: none !important;
        color: #e5e7eb !important;
    }

    .pagination .page-item .page-link {
        background: rgba(255,255,255,0.06) !important;
        color: #e5e7eb !important;
        border: 1px solid rgba(255,255,255,0.16) !important;
        padding: 6px 10px !important;
        border-radius: 8px !important;
    }

    /* ========= EMPTY STATE ========= */
    .empty-state {
        padding: 40px 24px;
        border-radius: 18px;
        border: 1px dashed rgba(243,185,58,0.25);
        background: rgba(14,14,14,0.92);
        box-shadow: inset 0 1px 0 rgba(255,255,255,0.05), 0 18px 32px rgba(0,0,0,0.45);
        display: grid;
        gap: 12px;
        justify-items: center;
    }

    .empty-state h3 {
        font-size: 16px;
        font-weight: 700;
        color: #f9fafb;
    }

    .empty-state p {
        color: #9ca3af;
        font-size: 13px;
        text-align: center;
        max-width: 38ch;
    }

    .empty-state a {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 10px 18px;
        border-radius: 999px;
        background: linear-gradient(135deg, rgba(243,185,58,0.6), rgba(243,185,58,0.35));
        color: #0f172a;
        font-weight: 700;
        text-decoration: none;
        border: 1px solid rgba(243,185,58,0.45);
        transition: transform .2s var(--ease), box-shadow .2s var(--ease);
    }

    .empty-state a:hover {
        transform: translateY(-1px);
        box-shadow: 0 12px 30px rgba(243,185,58,0.28);
    }

    /* ========= FLOATING CONTROLS ========= */
    .scroll-top-btn {
        position: fixed;
        bottom: calc(var(--bottom-nav-h) + 12px);
        right: 16px;
        width: 44px;
        height: 44px;
        border-radius: 50%;
        border: 1px solid rgba(243,185,58,0.4);
        background: rgba(10,10,10,0.92);
        color: var(--accent);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 10px 25px rgba(0,0,0,0.5);
        cursor: pointer;
        transition: transform .25s var(--ease), opacity .25s var(--ease), visibility .25s var(--ease);
        opacity: 0;
        visibility: hidden;
        z-index: 400;
    }

    .scroll-top-btn svg {
        width: 18px;
        height: 18px;
    }

    .scroll-top-btn.show {
        opacity: 1;
        visibility: visible;
        transform: translateY(-6px);
    }

    /* ========= ANIMATIONS & PREFS ========= */
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(18px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    @media (prefers-reduced-motion: reduce) {
        .product-card {
            animation: none;
        }
        .card-btn,
        .product-card,
        .nav-item {
            transition: none;
        }
    }

    @media (prefers-contrast: high) {
        :root {
            --accent: #ffff00;
            --muted: #dddddd;
        }
    }

    /* Custom Scrollbar */
    .custom-scrollbar::-webkit-scrollbar {
        width: 8px;
    }

    .custom-scrollbar::-webkit-scrollbar-track {
        background: rgba(255,255,255,0.03);
    }

    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: rgba(245,158,11,0.3);
        border-radius: 10px;
    }

    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: rgba(245,158,11,0.5);
    }

    /* ========= MODAL (NO TAILWIND) ========= */
    .hidden { display: none !important; }

    .product-modal {
        position: fixed;
        inset: 0;
        z-index: 1000;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        background: rgba(0,0,0,0.92);
        backdrop-filter: blur(12px);
    }

    .product-modal__panel {
        width: 100%;
        height: 100%;
        background: #0f0f0f;
        border: 1px solid rgba(255,255,255,0.14);
        box-shadow: inset 0 1px 0 rgba(255,255,255,0.06), 0 20px 40px -12px rgba(0,0,0,0.92);
        overflow: hidden;
        display: flex;
        flex-direction: column;
        position: relative;
    }

    @media (min-width: 640px) {
        .product-modal { padding: 16px; }
        .product-modal__panel {
            max-width: 980px;
            height: auto;
            max-height: 92vh;
            border-radius: 16px;
        }
    }

    .product-modal__close {
        position: absolute;
        top: 10px;
        right: 10px;
        z-index: 2;
        width: 34px;
        height: 34px;
        border-radius: 999px;
        display: grid;
        place-items: center;
        background: rgba(0,0,0,0.6);
        color: #fff;
        border: 1px solid rgba(255,255,255,0.1);
        backdrop-filter: blur(8px);
        cursor: pointer;
        transition: transform var(--trans-fast), border-color var(--trans-fast);
    }

    .product-modal__close:active { transform: scale(0.96); }
    .product-modal__close svg { width: 14px; height: 14px; }

    .product-modal__scroll {
        overflow-y: auto;
        flex: 1;
    }

    .product-modal__grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 12px;
        padding: 12px;
    }

    @media (min-width: 768px) {
        .product-modal__grid {
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            padding: 16px;
        }
    }

    .product-modal__mediaFrame {
        background: #000;
        border: 1px solid rgba(255,255,255,0.14);
        border-radius: 14px;
        overflow: hidden;
        aspect-ratio: 4 / 3;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 10px;
    }

    @media (min-width: 480px) {
        .product-modal__mediaFrame { padding: 8px; }
    }

    .product-modal__image {
        width: 100%;
        height: 100%;
        object-fit: contain;
        object-position: center;
        display: block;
        padding: 0;
    }

    .product-modal__badge {
        position: absolute;
        top: 12px;
        left: 12px;
        padding: 6px 10px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 800;
        background: #f59e0b;
        color: #000;
        box-shadow: 0 4px 12px rgba(245,158,11,0.4);
    }

    .product-modal__oos {
        position: absolute;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        font-weight: 800;
        color: #fff;
        background: rgba(0,0,0,0.85);
        backdrop-filter: blur(8px);
    }

    .product-modal__details {
        padding-top: 6px;
        display: flex;
        flex-direction: column;
        gap: 10px;
        min-width: 0;
    }

    @media (min-width: 768px) {
        .product-modal__details { padding-top: 0; }
    }

    .product-modal__brand {
        color: #f59e0b;
        font-size: 10px;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        font-weight: 700;
    }

    .product-modal__name {
        color: #fff;
        font-weight: 900;
        letter-spacing: -0.02em;
        line-height: 1.15;
        font-size: 16px;
        padding-right: 44px;
        word-break: break-word;
    }

    @media (min-width: 640px) { .product-modal__name { font-size: 18px; } }
    @media (min-width: 768px) { .product-modal__name { font-size: 20px; } }

    .product-modal__priceRow {
        display: flex;
        align-items: baseline;
        gap: 8px;
    }

    .product-modal__price {
        color: #f59e0b;
        font-weight: 900;
        letter-spacing: -0.03em;
        font-size: 22px;
    }

    @media (min-width: 640px) { .product-modal__price { font-size: 26px; } }

    .product-modal__oldPrice {
        color: #6b7280;
        opacity: 0.65;
        text-decoration: line-through;
        font-size: 12px;
        font-weight: 700;
    }

    .product-modal__miles {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 8px 10px;
        border-radius: 12px;
        background: rgba(245,158,11,0.12);
        border: 1px solid rgba(245,158,11,0.25);
        color: #f59e0b;
        font-size: 12px;
        font-weight: 800;
        width: fit-content;
        max-width: 100%;
    }

    .product-modal__miles svg { width: 14px; height: 14px; flex-shrink: 0; }

    .product-modal__sectionTitle {
        color: #f59e0b;
        font-size: 10px;
        font-weight: 900;
        letter-spacing: 0.12em;
        text-transform: uppercase;
    }

    .product-modal__desc {
        color: #d1d5db;
        font-size: 12px;
        line-height: 1.5;
    }

    .product-modal__qtyRow {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        padding-top: 6px;
    }

    .product-modal__qtyLabel {
        color: #fff;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .product-modal__qtyControls {
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .product-modal__qtyBtn {
        width: 30px;
        height: 30px;
        display: grid;
        place-items: center;
        border-radius: 10px;
        background: rgba(245,158,11,0.15);
        color: #f59e0b;
        border: 1px solid rgba(245,158,11,0.3);
        cursor: pointer;
        transition: transform var(--trans-fast);
    }

    .product-modal__qtyBtn:active { transform: scale(0.96); }
    .product-modal__qtyBtn svg { width: 14px; height: 14px; }

    .product-modal__qtyInput {
        width: 54px;
        height: 30px;
        text-align: center;
        border-radius: 10px;
        font-weight: 900;
        font-size: 12px;
        background: rgba(0,0,0,0.4);
        border: 1px solid rgba(255,255,255,0.1);
        color: #fff;
        outline: none;
    }

    .product-modal__actions {
        display: grid;
        grid-template-columns: 1fr;
        gap: 10px;
        padding-top: 10px;
    }

    @media (min-width: 640px) {
        .product-modal__actions { grid-template-columns: 1fr 1fr; }
    }

    .product-modal__btn {
        height: 40px;
        border-radius: 12px;
        font-weight: 900;
        font-size: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        cursor: pointer;
        border: 0;
        transition: transform var(--trans-fast), opacity var(--trans-fast);
        width: 100%;
    }

    .product-modal__btn:active { transform: scale(0.99); }
    .product-modal__btn:disabled { opacity: 0.4; cursor: not-allowed; }
    .product-modal__btn svg { width: 16px; height: 16px; }

    .product-modal__btn--outline {
        background: rgba(245,158,11,0.12);
        color: #f59e0b;
        border: 1.5px solid rgba(245,158,11,0.3);
    }

    .product-modal__btn--solid {
        background: #f59e0b;
        color: #000;
        box-shadow: 0 3px 10px rgba(245,158,11,0.4);
    }
</style>
</head>

<body>
@php
    // Cart count logic (same as desktop)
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

    // Currency on this page must always be RWF
    $currency = 'RWF';

    $activeCategoryName = $category->name ?? 'Browse';
    $categoryDescription = trim((string) ($category->short_description ?? $category->description ?? ''));
    if ($categoryDescription === '') {
        $categoryDescription = 'Discover crafted beverages, curated for every moment and mood.';
    }

    if (!($attributeGroups ?? null) instanceof \Illuminate\Support\Collection) {
        $attributeGroups = collect($attributeGroups ?? []);
    }

    $attributeGroups = $attributeGroups->map(function ($group) {
        return $group instanceof \Illuminate\Support\Collection ? $group : collect($group ?? []);
    });

    $subcategoryNameMap = collect($subcategories ?? [])->mapWithKeys(function ($sub) {
        return [$sub->id => $sub->name ?? ''];
    })->all();

    $selectedSubcategoryIds = collect($filters['sub'] ?? [])
        ->map(fn ($id) => (int) $id)
        ->filter(fn ($id) => $id > 0)
        ->values();

    $hasSelectedSubcategories = $selectedSubcategoryIds->isNotEmpty();
    $selectedSubcategoryId = $selectedSubcategoryIds->first();

    $generalAttributes = $attributeGroups->get('general', collect());
    if (!($generalAttributes instanceof \Illuminate\Support\Collection)) {
        $generalAttributes = collect($generalAttributes ?? []);
    }
    $specificAttributeGroups = $attributeGroups->except(['general']);
    $hasAnySpecificGroups = $specificAttributeGroups->first(fn ($group) => $group->count() > 0) !== null;
    $hasAttributeFilters = $generalAttributes->count() > 0 || $hasAnySpecificGroups;

    $selectedAttributeFilters = [];
    foreach (($filters['attributes'] ?? []) as $attrSlug => $values) {
        $selectedAttributeFilters[$attrSlug] = array_map('strval', (array) $values);
    }

    $activeDiscount = $activeDiscount ?? 0;

    $totalProducts = method_exists($products, 'total') ? $products->total() : $products->count();
    $subcategoriesCount = is_countable($subcategories ?? null) ? count($subcategories) : 0;
    $vendorNameMap = collect($vendors ?? [])->mapWithKeys(function ($vendor) {
        return [$vendor->id => $vendor->business_name ?? $vendor->brand_name ?? ''];
    })->filter()->all();
    $vendorCount = count($vendorNameMap);
    $rewardEligibleCount = collect($products)->filter(function ($product) {
        return !empty($product->can_have_miles) && ($product->miles_reward ?? 0) > 0;
    })->count();

    $activeBrandIds = collect($filters['brand'] ?? [])
        ->map(fn ($id) => (int) $id)
        ->filter(fn ($id) => $id > 0)
        ->values();

    $activeBrandNames = $activeBrandIds->map(function ($id) use ($vendorNameMap) {
        return $vendorNameMap[$id] ?? null;
    })->filter()->values();

    $baseQuery = collect(request()->query())->except(['page'])->toArray();

    $buildSubUrl = function ($subId) use ($baseQuery) {
        $query = $baseQuery;
        if ($subId) {
            $query['sub'] = $subId;
        } else {
            unset($query['sub']);
        }

        return url()->current() . ($query ? '?' . http_build_query($query) : '');
    };

    $removeFilterUrl = function (string $type, $value = null) use ($baseQuery) {
        $query = $baseQuery;

        if ($type === 'sub') {
            unset($query['sub']);
        }

        if ($type === 'q') {
            unset($query['q']);
        }

        if ($type === 'brand') {
            $brands = collect((array) ($query['brand'] ?? []))
                ->map(fn ($id) => (int) $id)
                ->reject(fn ($id) => $id === (int) $value)
                ->values();

            if ($brands->isEmpty()) {
                unset($query['brand']);
            } else {
                $query['brand'] = $brands->all();
            }
        }

        return url()->current() . ($query ? '?' . http_build_query($query) : '');
    };

    $baseQueryWithoutFilters = collect(request()->query())->except([
        'page',
        'q',
        'sub',
        'brand',
        'attributes',
        'price_min',
        'price_max',
        'sort',
    ])->toArray();

    $clearFiltersUrl = url()->current() . ($baseQueryWithoutFilters ? '?' . http_build_query($baseQueryWithoutFilters) : '');

    $hasSearchQuery = filled($filters['q'] ?? '');
    $hasBrandFilters = $activeBrandIds->isNotEmpty();
    $hasActiveFilters = $hasSelectedSubcategories || $hasBrandFilters || $hasSearchQuery;
    $searchPreview = $hasSearchQuery ? \Illuminate\Support\Str::limit($filters['q'], 28) : '';
    $viewModeParams = collect(request()->only(['force_mobile', 'force_desktop']))
        ->filter(fn ($value) => $value !== null && $value !== '')
        ->toArray();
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
        </nav>
    </div>
</aside>

<!-- BOTTOM NAV -->
<nav class="app-bottom-nav" role="navigation" aria-label="App Navigation">
    <a href="/" class="bn-item" data-nav="home" aria-label="Home">
        <svg class="ico" viewBox="0 0 24 24" fill="currentColor">
            <path d="M12 3l9 8h-3v9h-5v-6H11v6H6v-9H3l9-8z"/>
        </svg>
        <span class="bn-label">Home</span>
    </a>

    <a href="#" class="bn-item" data-nav="pay" aria-label="Pay" id="toongaOpenNavBottom">
        <img src="{{ asset('image/logo.png') }}" alt="Pay" style="width:24px;height:24px;border-radius:6px;">
        <span class="bn-label">Pay</span>
    </a>

    <a href="{{ route('cart.index') }}" class="bn-item active" data-nav="cart" aria-label="Cart">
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

<div class="container">
    <section class="page-hero" aria-labelledby="collection-title">
        <div>
            <span class="hero-badge">Premium Selection</span>
            <h1 id="collection-title">{{ $activeCategoryName }}</h1>
            <p>{{ $categoryDescription }}</p>
        </div>
        <div class="hero-stat-grid">
            <div class="hero-stat">
                <span>Products</span>
                <strong>{{ number_format($totalProducts) }}</strong>
            </div>
            <div class="hero-stat">
                <span>Brands</span>
                <strong>{{ number_format($vendorCount) }}</strong>
            </div>
            <div class="hero-stat">
                <span>Rewards</span>
                <strong>{{ number_format($rewardEligibleCount) }}</strong>
            </div>
        </div>
    </section>

    @if($subcategoriesCount > 0)
        <div class="quick-chip-bar" role="tablist" aria-label="Browse subcategories">
            <a href="{{ $buildSubUrl(null) }}"
               class="{{ 'quick-chip' . ($hasSelectedSubcategories ? '' : ' active') }}"
               role="tab"
               aria-selected="{{ $hasSelectedSubcategories ? 'false' : 'true' }}">
                All
            </a>
            @foreach($subcategories ?? [] as $sub)
                <a href="{{ $buildSubUrl($sub->id) }}"
                   class="{{ 'quick-chip' . ($selectedSubcategoryIds->contains($sub->id) ? ' active' : '') }}"
                   role="tab"
                   aria-selected="{{ $selectedSubcategoryIds->contains($sub->id) ? 'true' : 'false' }}">
                    {{ $sub->name }}
                </a>
            @endforeach
        </div>
    @endif

    @if($hasActiveFilters)
        <div class="active-filters" role="status" aria-live="polite">
            <span class="active-filters-label">Active filters</span>

            @if($hasSelectedSubcategories)
                <a href="{{ $removeFilterUrl('sub') }}" class="filter-pill" aria-label="Remove subcategory filter">
                    <span>Subcategory: {{ $subcategoryNameMap[$selectedSubcategoryId] ?? 'Selected' }}</span>
                    <span class="filter-pill-remove" aria-hidden="true">&times;</span>
                </a>
            @endif

            @foreach($activeBrandIds as $brandId)
                @php $brandLabel = $vendorNameMap[$brandId] ?? 'Brand'; @endphp
                <a href="{{ $removeFilterUrl('brand', $brandId) }}" class="filter-pill" aria-label="Remove {{ $brandLabel }} filter">
                    <span>{{ $brandLabel }}</span>
                    <span class="filter-pill-remove" aria-hidden="true">&times;</span>
                </a>
            @endforeach

            @if($hasSearchQuery)
                <a href="{{ $removeFilterUrl('q') }}" class="filter-pill" aria-label="Clear search filter">
                    <span>Search: '{{ $searchPreview }}'</span>
                    <span class="filter-pill-remove" aria-hidden="true">&times;</span>
                </a>
            @endif

            <a href="{{ $clearFiltersUrl }}" class="clear-filters" aria-label="Reset filters">Reset</a>
        </div>
    @endif

    <!-- Toolbar -->
    <div class="toolbar">
        <form method="GET" action="{{ route('categories.products', $category->slug ?? 'beverage') }}">
            @foreach($viewModeParams as $paramKey => $paramValue)
                <input type="hidden" name="{{ $paramKey }}" value="{{ $paramValue }}">
            @endforeach

            <div class="search-row">
                <div class="search-input-wrapper">
                    <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                    <input type="text" name="q" class="search-input" placeholder="Search products..." value="{{ $filters['q'] ?? '' }}">
                    <button type="submit" class="search-submit" aria-label="Search">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                    </button>
                </div>
                <button type="button" class="filters-toggle" onclick="toggleFilters()" aria-expanded="false" aria-controls="filters">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="22 3 2 3 10 12 10 19 14 21 14 12 22 3"></polygon></svg>
                    <span>Filters</span>
                </button>
            </div>

            <div class="filters" id="filters" aria-hidden="true">
                <div class="filters-header">
                    <h3>Filter products</h3>
                    <button type="button" onclick="toggleFilters()" style="background:none;border:none;color:#9ca3af;font-size:18px;cursor:pointer;" aria-label="Close filters">
                        <i class="fas fa-times" aria-hidden="true"></i>
                    </button>
                </div>

                <div class="filter-section">
                    <label class="filter-label">Subcategory</label>
                    <div class="radio-group">
                        <label class="radio-option">
                            <input type="radio" name="sub" value="" {{ empty($filters['sub']) ? 'checked' : '' }}>
                            All
                        </label>
                        @foreach($subcategories ?? [] as $sub)
                            <label class="radio-option">
                                <input type="radio" name="sub" value="{{ $sub->id }}" {{ in_array($sub->id, $filters['sub'] ?? []) ? 'checked' : '' }}>
                                {{ $sub->name }}
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="filter-section">
                    <label class="filter-label">Brands</label>
                    <div class="checkbox-group">
                        @foreach($vendors ?? [] as $vendor)
                            <label class="checkbox-option">
                                <input type="checkbox" name="brand[]" value="{{ $vendor->id }}" {{ in_array($vendor->id, $filters['brand'] ?? []) ? 'checked' : '' }}>
                                {{ $vendor->business_name }}
                            </label>
                        @endforeach
                    </div>
                </div>

                <button type="submit" class="apply-btn">Apply Filters</button>
            </div>
        </form>
    </div>

    <!-- Product Cards Section -->
    <section class="products-section">
        @if($products->count() > 0)
            <div class="product-cards">
                @foreach($products as $product)
                    @php
                        $price = (int) ($product->price ?? $product->amount ?? 0);
                        $hasDiscount = (int)$activeDiscount > 0;
                        $discounted = $hasDiscount ? max(0, $price - ($price * $activeDiscount) / 100) : $price;
                        $attrs = method_exists($product, 'getAttributes') ? $product->getAttributes() : [];
                        $hasQtyField = is_array($attrs) && (array_key_exists('quantity', $attrs) || array_key_exists('stock_quantity', $attrs));
                        $qty = $hasQtyField ? (int) ($attrs['quantity'] ?? $attrs['stock_quantity'] ?? 0) : null;

                        $stockStatus = strtolower(trim((string) ($product->stock_status ?? '')));
                        $status = strtolower(trim((string) ($product->status ?? '')));
                        $explicitOut = in_array($stockStatus, ['out_of_stock', 'out of stock', 'soldout', 'sold out', 'out', 'unavailable'], true)
                            || in_array($status, ['out_of_stock', 'out of stock', 'soldout', 'sold out', 'out', 'unavailable'], true);

                        $isOut = ($hasQtyField && $qty <= 0) || $explicitOut;
                        $brand = $product->brand ?? $product->vendor_name ?? null;
                        $resolveImage = function ($path) {
                            if (!$path) return '';
                            if (preg_match('/^https?:\/\//i', $path)) return $path;
                            $normalized = ltrim($path, '/');
                            if (\Illuminate\Support\Str::startsWith($normalized, 'public/')) {
                                $normalized = \Illuminate\Support\Str::after($normalized, 'public/');
                            }
                            if (\Illuminate\Support\Str::startsWith($normalized, 'storage/')) {
                                return '/' . $normalized;
                            }
                            if (\Illuminate\Support\Facades\Storage::disk('public')->exists($normalized)) {
                                return \Illuminate\Support\Facades\Storage::url($normalized);
                            }
                            return '/' . $normalized;
                        };
                        $productImage = $resolveImage(
                            data_get($product, 'featured_image_url')
                                ?? data_get($product, 'featured_image')
                                ?? data_get($product, 'image')
                                ?? data_get($product, 'featured_image_path')
                        );
                    @endphp

                    <div class="product-card" data-product-id="{{ $product->id }}"
                         onclick="openProductModal({
                             id: {{ $product->id }},
                             name: {{ json_encode($product->name) }},
                             brand: {{ json_encode($brand ?? '') }},
                             price: {{ $discounted }},
                             originalPrice: {{ $price }},
                             hasDiscount: {{ $hasDiscount ? 'true' : 'false' }},
                             discount: {{ $activeDiscount }},
                             image: {{ json_encode($productImage) }},
                             description: {{ json_encode($product->description ?? 'No description available.') }},
                             isOut: {{ $isOut ? 'true' : 'false' }},
                             milesReward: {{ $product->miles_reward ?? 0 }}
                         })">
                        @if($hasDiscount)
                            <div class="card-discount-badge">-{{ $activeDiscount }}%</div>
                        @endif
                        @if($isOut)
                            <div class="card-stock-badge">Out of Stock</div>
                        @endif

                        <div class="card-image">
                            <img src="{{ $productImage }}"
                                 alt="{{ $product->name }}"
                                 onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22200%22 height=%22200%22%3E%3Crect fill=%22%23000%22 width=%22200%22 height=%22200%22/%3E%3Ctext x=%2250%25%22 y=%2250%25%22 text-anchor=%22middle%22 fill=%22%239CA3AF%22 font-size=%2214%22%3ENo Image%3C/text%3E%3C/svg%3E'">
                        </div>

                        <div class="card-content">
                            <h3 class="card-title">
                                {{ $product->name }}
                            </h3>

                            @if(!empty($product->can_have_miles) && ($product->miles_reward ?? 0) > 0)
                                <div class="card-meta">
                                    <div class="card-meta-item">
                                        <i class="fas fa-star"></i>
                                        <span>+{{ number_format($product->miles_reward) }} miles</span>
                                    </div>
                                </div>
                            @endif

                            <div class="card-price-section">
                                <span class="card-price">{{ number_format($discounted, 0) }} {{ $currency }}</span>
                                @if($hasDiscount)
                                    <span class="card-price-old">{{ number_format($price, 0) }} {{ $currency }}</span>
                                @endif
                            </div>

                            <div class="card-actions" onclick="event.stopPropagation();">
                                <div class="card-quantity-controls">
                                    <button type="button" class="card-quantity-btn" onclick="updateCardQuantity({{ $product->id }}, -1)">-</button>
                                    <span class="card-quantity-value" id="qty-{{ $product->id }}">1</span>
                                    <button type="button" class="card-quantity-btn" onclick="updateCardQuantity({{ $product->id }}, 1)">+</button>
                                </div>
                                <form method="POST" action="{{ route('cart.add') }}" style="flex: 1;">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}" />
                                    <input type="hidden" name="quantity" value="1" id="qty-input-{{ $product->id }}" />
                                    <button type="submit" class="card-btn card-btn-primary" @if($isOut) disabled @endif>
                                        <i class="fas fa-shopping-cart"></i>
                                        Purchase
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            @if($products->hasPages())
                <div style="margin-top:2rem;display:flex;justify-content:center">
                    {{ $products->links() }}
                </div>
            @endif
        @else
            <div class="empty-state">
                <h3>No products found</h3>
                <p>We couldn't match your filters with any drinks. Try adjusting filters or starting fresh.</p>
                <a href="{{ $clearFiltersUrl }}" aria-label="Reset filters and show all products">Reset filters</a>
            </div>
        @endif
    </section>

</div>

<button type="button" class="scroll-top-btn" id="backToTop" aria-label="Back to top">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <polyline points="18 15 12 9 6 15"></polyline>
    </svg>
</button>

<!-- Product Details Modal - REDESIGNED -->
<div id="productModal" class="product-modal hidden" role="dialog" aria-modal="true" aria-hidden="true">
    <div class="product-modal__panel">
        <button type="button" class="product-modal__close" onclick="closeProductModal()" aria-label="Close">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>

        <div class="product-modal__scroll custom-scrollbar">
            <div class="product-modal__grid">
                <div>
                    <div class="product-modal__mediaFrame">
                        <img id="modalMainImage" src="" alt="" class="product-modal__image">
                        <div id="modalDiscountBadge" class="product-modal__badge hidden"></div>
                        <div id="modalOutOfStock" class="product-modal__oos hidden">Out of Stock</div>
                    </div>
                </div>

                <div class="product-modal__details">
                    <div>
                        <p id="modalProductBrand" class="product-modal__brand"></p>
                        <h2 id="modalProductName" class="product-modal__name"></h2>
                    </div>

                    <div class="product-modal__priceRow">
                        <span id="modalProductPrice" class="product-modal__price"></span>
                        <span id="modalOriginalPrice" class="product-modal__oldPrice hidden"></span>
                    </div>

                    <div id="modalMilesReward" class="product-modal__miles hidden">
                        <svg fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        <span>Earn <span id="modalMilesAmount"></span> miles</span>
                    </div>

                    <div>
                        <h3 class="product-modal__sectionTitle">Description</h3>
                        <p id="modalProductDescription" class="product-modal__desc"></p>
                    </div>

                    <div class="product-modal__qtyRow">
                        <span class="product-modal__qtyLabel">Quantity</span>
                        <div class="product-modal__qtyControls">
                            <button type="button" class="product-modal__qtyBtn" onclick="decrementModalQuantity()" aria-label="Decrease">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 12H4"/>
                                </svg>
                            </button>
                            <input type="number" id="modalQuantity" value="1" min="1" class="product-modal__qtyInput" />
                            <button type="button" class="product-modal__qtyBtn" onclick="incrementModalQuantity()" aria-label="Increase">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="product-modal__actions">
                        <form id="modalAddToCartForm" method="POST" action="{{ route('cart.add') }}">
                            @csrf
                            <input type="hidden" id="modalCartProductId" name="product_id" value="" />
                            <input type="hidden" id="modalCartQuantity" name="quantity" value="1" />
                            <button type="submit" class="product-modal__btn product-modal__btn--outline">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                                Add to Cart
                            </button>
                        </form>

                        <form id="modalBuyNowForm" method="POST" action="{{ route('cart.buy') }}">
                            @csrf
                            <input type="hidden" id="modalBuyProductId" name="product_id" value="" />
                            <input type="hidden" id="modalBuyQuantity" name="quantity" value="1" />
                            <button type="submit" class="product-modal__btn product-modal__btn--solid">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                                Buy Now
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Desktop Device Detection and Redirect -->
<script>
    function checkScreenSize() {
        if (window.innerWidth >= 1024) {
            const url = new URL(window.location);
            url.searchParams.delete('force_mobile');
            url.searchParams.set('force_desktop', '1');
            window.location.href = url.toString();
        }
    }
    
    // Check immediately
    checkScreenSize();
    
    // Check on resize
    window.addEventListener('resize', checkScreenSize);
</script>
<script>
    // Drawer functionality
    document.addEventListener('DOMContentLoaded', function() {
        const drawer = document.getElementById('appDrawer');
        const drawerMask = document.getElementById('drawerMask');
        const headerToggle = document.querySelector('.nav-toggle');
        const payBtn = document.getElementById('toongaOpenNavBottom');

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
    });
</script>
<script>
    function toggleFilters() {
        const el = document.getElementById('filters');
        if (!el) return;
        const isOpen = el.classList.toggle('show');
        try{
            const btn = document.querySelector('.filters-toggle');
            if(btn){ btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false'); }
        }catch(e){}
    }

    // Quantity control
    const quantities = {};

    function updateCardQuantity(productId, change) {
        if (!quantities[productId]) quantities[productId] = 1;
        quantities[productId] = Math.max(1, quantities[productId] + change);

        const qtyDisplay = document.getElementById(`qty-${productId}`);
        const qtyInput = document.getElementById(`qty-input-${productId}`);

        if (qtyDisplay) qtyDisplay.textContent = quantities[productId];
        if (qtyInput) qtyInput.value = quantities[productId];
    }

    // (Navigation active state & pay button logic now handled by shared mobile nav partial.)

    // Product Modal Functions
    const PRODUCT_CURRENCY = @json($currency);
    let currentProduct = null;

    function openProductModal(productData) {
        currentProduct = productData;
        const modal = document.getElementById('productModal');
        
        // Populate modal with product data
        document.getElementById('modalMainImage').src = productData.image;
        document.getElementById('modalMainImage').alt = productData.name;
        document.getElementById('modalProductName').textContent = productData.name;
        document.getElementById('modalProductBrand').textContent = productData.brand || '';
        document.getElementById('modalProductPrice').textContent = productData.price.toLocaleString() + ' ' + PRODUCT_CURRENCY;
        document.getElementById('modalProductDescription').textContent = productData.description || 'No description available.';
        
        // Handle discount badge
        if (productData.hasDiscount) {
            document.getElementById('modalDiscountBadge').textContent = '-' + productData.discount + '%';
            document.getElementById('modalDiscountBadge').classList.remove('hidden');
            document.getElementById('modalOriginalPrice').textContent = productData.originalPrice.toLocaleString() + ' ' + PRODUCT_CURRENCY;
            document.getElementById('modalOriginalPrice').classList.remove('hidden');
        } else {
            document.getElementById('modalDiscountBadge').classList.add('hidden');
            document.getElementById('modalOriginalPrice').classList.add('hidden');
        }
        
        // Handle out of stock
        if (productData.isOut) {
            document.getElementById('modalOutOfStock').classList.remove('hidden');
            document.getElementById('modalAddToCartForm').querySelector('button').disabled = true;
            document.getElementById('modalBuyNowForm').querySelector('button').disabled = true;
        } else {
            document.getElementById('modalOutOfStock').classList.add('hidden');
            document.getElementById('modalAddToCartForm').querySelector('button').disabled = false;
            document.getElementById('modalBuyNowForm').querySelector('button').disabled = false;
        }
        
        // Handle miles reward
        if (productData.milesReward > 0) {
            document.getElementById('modalMilesAmount').textContent = productData.milesReward.toLocaleString();
            document.getElementById('modalMilesReward').classList.remove('hidden');
        } else {
            document.getElementById('modalMilesReward').classList.add('hidden');
        }
        
        // Set product IDs for forms
        document.getElementById('modalCartProductId').value = productData.id;
        document.getElementById('modalBuyProductId').value = productData.id;
        
        // Reset quantity
        document.getElementById('modalQuantity').value = 1;
        document.getElementById('modalCartQuantity').value = 1;
        document.getElementById('modalBuyQuantity').value = 1;
        
        // Show modal
        modal.classList.remove('hidden');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }

    function closeProductModal() {
        const modal = document.getElementById('productModal');
        modal.classList.add('hidden');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
        currentProduct = null;
    }

    function incrementModalQuantity() {
        const input = document.getElementById('modalQuantity');
        const newValue = parseInt(input.value) + 1;
        input.value = newValue;
        document.getElementById('modalCartQuantity').value = newValue;
        document.getElementById('modalBuyQuantity').value = newValue;
    }

    function decrementModalQuantity() {
        const input = document.getElementById('modalQuantity');
        const currentValue = parseInt(input.value);
        if (currentValue > 1) {
            const newValue = currentValue - 1;
            input.value = newValue;
            document.getElementById('modalCartQuantity').value = newValue;
            document.getElementById('modalBuyQuantity').value = newValue;
        }
    }

    // Close modal on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeProductModal();
        }
    });

    // Close modal when clicking outside
    document.getElementById('productModal')?.addEventListener('click', function(e) {
        if (e.target === this) {
            closeProductModal();
        }
    });

    // Update quantity inputs when manually changed
    const modalQuantityInput = document.getElementById('modalQuantity');
    if (modalQuantityInput) {
        modalQuantityInput.addEventListener('input', function() {
            const value = Math.max(1, parseInt(this.value) || 1);
            this.value = value;
            document.getElementById('modalCartQuantity').value = value;
            document.getElementById('modalBuyQuantity').value = value;
        });
    }
</script>

</body>
</html>
