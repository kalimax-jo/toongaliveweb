@extends('layouts.mobile')

@section('title', 'Reels - Toonga')

@push('head')
    <!-- Reels API endpoint -->
    <meta name="reels-api" content="/api/public/reels">
@endpush

@push('styles')
    <style>
        :root {
            --bg: #000000;
            --bg-deep: #030305;
            --glass: rgba(255, 255, 255, 0.03);
            --glass-strong: rgba(15, 15, 15, 0.9);
            --border-subtle: rgba(255, 255, 255, 0.06);
            --border-strong: rgba(255, 255, 255, 0.18);
            --accent: #f3b93a;
            --accent-strong: #fbbf24;
            --accent-soft: rgba(243, 185, 58, 0.25);
            --accent-glow: 0 0 24px rgba(243, 185, 58, 0.45);
            --text-main: #ffffff;
            --text-subtle: rgba(255, 255, 255, 0.65);
            --danger: #ff324b;
            --radius-lg: 20px;
            --radius-pill: 999px;

            /* Full screen - with menu button space */
            --header-height: 0px;
            --nav-height: 0px;
            --ease: cubic-bezier(.21,.96,.35,1);

            --header-h: var(--header-height);
            --bottom-nav-h: var(--nav-height);

            /* Safe areas */
            --safe-top: env(safe-area-inset-top, 0px);
            --safe-bottom: env(safe-area-inset-bottom, 0px);
            --safe-left: env(safe-area-inset-left, 0px);
            --safe-right: env(safe-area-inset-right, 0px);

            /* Full screen */
            --app-height: 100vh;
        }

        /* ===== RESET & BASE ===== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            -webkit-tap-highlight-color: transparent;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        html, body {
            width: 100%;
            height: 100%;
            margin: 0;
            padding: 0;
            overflow: hidden;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #000000;
            color: var(--text-main);
        }

        body {
            overscroll-behavior: none;
            position: relative;
        }

        /* ===== MENU BUTTON - ENHANCED VISIBILITY ===== */
        .reels-menu-btn {
            position: fixed;
            top: calc(16px + var(--safe-top));
            right: calc(16px + var(--safe-right));
            width: 50px;
            height: 50px;
            background: rgba(0, 0, 0, 0.95);
            backdrop-filter: blur(20px);
            border: 2px solid rgba(243, 185, 58, 0.7);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--accent);
            cursor: pointer;
            z-index: 200;
            box-shadow: 0 10px 30px rgba(0,0,0,1), 0 0 20px rgba(243, 185, 58, 0.4);
            transition: all 0.25s ease;
        }

        .reels-menu-btn:hover {
            background: rgba(0, 0, 0, 1);
            border-color: var(--accent-strong);
            transform: translateY(-2px) scale(1.05);
            box-shadow: 0 15px 40px rgba(0,0,0,1), 0 0 30px rgba(243, 185, 58, 0.6);
        }

        .reels-menu-btn i {
            font-size: 20px;
            font-weight: 600;
        }

        /* ===== DRAWER WITH CLOSE BUTTON ===== */
        .app-drawer {
            position: fixed;
            top: 0;
            right: 0;
            bottom: 0;
            width: 85%;
            max-width: 400px;
            background: #000000;
            border-left: 1px solid rgba(243, 185, 58, 0.3);
            box-shadow: -40px 0 80px rgba(0,0,0,1);
            transform: translateX(100%);
            transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1);
            z-index: 300;
            display: flex;
            flex-direction: column;
        }
        .app-drawer.open { transform: translateX(0); }

        .drawer-header {
            padding: calc(20px + var(--safe-top)) 20px 15px;
            border-bottom: 1px solid rgba(243, 185, 58, 0.3);
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: rgba(0, 0, 0, 0.9);
        }

        .drawer-title-row {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .drawer-title {
            font-size: 18px;
            font-weight: 800;
            color: #f9fafb;
            letter-spacing: 0.02em;
        }

        .drawer-chip {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: .12em;
            padding: 6px 10px;
            border-radius: 999px;
            background: rgba(243, 185, 58, 0.15);
            border: 1px solid rgba(243, 185, 58, 0.6);
            color: var(--accent);
            white-space: nowrap;
            font-weight: 700;
        }

        .drawer-close-btn {
            width: 40px;
            height: 40px;
            background: rgba(243, 185, 58, 0.1);
            border: 1px solid rgba(243, 185, 58, 0.4);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--accent);
            cursor: pointer;
            font-size: 20px;
            transition: all 0.2s ease;
        }

        .drawer-close-btn:hover {
            background: rgba(243, 185, 58, 0.2);
            border-color: var(--accent);
            transform: rotate(90deg);
        }

        .drawer-scroller {
            flex: 1;
            overflow-y: auto;
            padding: 20px 16px 30px;
        }

        .drawer-subtitle {
            margin-top: 6px;
            font-size: 12px;
            line-height: 1.4;
            color: #9ca3af;
            padding: 0 4px;
        }

        .drawer-links {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-top: 20px;
        }

        .drawer-section-heading {
            margin: 20px 6px 8px;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .16em;
            color: rgba(243, 185, 58, 0.7);
            font-weight: 600;
        }

        .drawer-link {
            position: relative;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 14px 14px 16px;
            border-radius: 16px;
            color: #e8eef1;
            border: 1px solid rgba(31,41,55,0.9);
            font-size: 14px;
            background: rgba(10, 15, 30, 0.7);
            box-shadow: 0 16px 40px rgba(0,0,0,0.95);
            transition: all 0.25s ease;
            text-decoration: none;
        }

        .drawer-link--accent {
            border-color: rgba(243,185,58,0.8);
            background: radial-gradient(circle at 0 0, rgba(243,185,58,0.2), transparent 65%), rgba(10, 15, 30, 0.8);
        }

        .drawer-icon-wrap {
            width: 32px;
            height: 32px;
            border-radius: 999px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #000000;
            border: 1px solid rgba(243, 185, 58, 0.7);
            flex-shrink: 0;
        }

        .drawer-icon-wrap i {
            font-size: 15px;
            color: var(--accent);
        }

        .drawer-text-block {
            display: flex;
            flex-direction: column;
            gap: 3px;
            flex: 1;
        }

        .drawer-link-title {
            font-size: 15px;
            font-weight: 700;
            color: #f9fafb;
        }

        .drawer-link-caption {
            font-size: 12px;
            color: #9ca3af;
            line-height: 1.3;
        }

        .drawer-tag {
            position: absolute;
            right: 12px;
            top: 12px;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: .12em;
            padding: 4px 8px;
            border-radius: 999px;
            background: rgba(22,163,74,0.2);
            color: #4ade80;
            border: 1px solid rgba(22,163,74,0.7);
            font-weight: 700;
        }

        .drawer-link:hover {
            background: rgba(20, 25, 40, 0.9);
            border-color: rgba(243,185,58,0.9);
            transform: translateY(-2px);
            box-shadow: 0 20px 48px rgba(0,0,0,1), 0 0 20px rgba(243,185,58,0.4);
        }

        .drawer-link:active {
            transform: translateY(0);
            box-shadow: 0 10px 30px rgba(0,0,0,1);
        }

        .drawer-mask {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.8);
            backdrop-filter: blur(10px);
            z-index: 250;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s ease;
        }
        .drawer-mask.open {
            opacity: 1;
            pointer-events: auto;
        }

        /* ===== LOADER ===== */
        #loader {
            position: fixed;
            inset: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: #000000;
            z-index: 1000;
            gap: 20px;
        }

        .spinner-wrapper {
            position: relative;
            width: 70px;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .spinner {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            border: 2px solid rgba(255, 255, 255, 0.08);
            border-top-color: var(--accent);
            border-right-color: var(--accent);
            animation: spin 1s linear infinite;
            box-shadow: 0 0 20px rgba(243, 185, 58, 0.35);
        }

        .spinner-dot {
            position: absolute;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: var(--accent);
            box-shadow: var(--accent-glow);
            animation: pulse 1.4s ease-in-out infinite;
        }

        .loader-text {
            color: var(--accent);
            font-size: 15px;
            font-weight: 600;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }

        @keyframes spin { to { transform: rotate(360deg); } }
        @keyframes pulse {
            0% { transform: scale(0.8); opacity: 0.8; }
            50% { transform: scale(1.1); opacity: 1; }
            100% { transform: scale(0.8); opacity: 0.8; }
        }

        /* ===== REELS CONTAINER ===== */
        #reels-root {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            width: 100vw;
            height: 100vh;
            overflow: hidden;
            z-index: 1;
            background: transparent;
            margin: 0;
            padding: 0;
        }

        .reels-scroller {
            width: 100vw;
            height: 100vh;
            overflow-y: auto;
            scroll-snap-type: y mandatory;
            scroll-behavior: smooth;
            -webkit-overflow-scrolling: touch;
            margin: 0;
            padding: 0;
        }
        .reels-scroller::-webkit-scrollbar { display: none; }

        .reel-item-wrapper {
            scroll-snap-align: start;
            scroll-snap-stop: always;
            width: 100vw;
            height: 100vh;
            height: calc(var(--app-height));
            position: relative;
            background: transparent;
            margin: 0;
            padding: 0;
        }

        /* ===== VIDEO CONTAINER ===== */
        .video-container {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            width: 100vw;
            height: 100vh;
            height: calc(var(--app-height));
            background: transparent;
            overflow: hidden;
            display: block;
            margin: 0;
            padding: 0;
        }

        .video-element {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            min-width: 100vw;
            min-height: 100vh;
            min-height: calc(var(--app-height));
            object-fit: cover;
            object-position: center;
            background: transparent;
            z-index: 30;
            display: block;
            margin: 0;
            padding: 0;
        }

        .video-iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            min-width: 100vw;
            min-height: 100vh;
            min-height: calc(var(--app-height));
            border: none;
            background: transparent;
            z-index: 30;
            display: block;
            margin: 0;
            padding: 0;
        }

        .video-fallback {
            position: absolute;
            scroll-snap-stop: always;
            width: 100vw;
            height: 100vh;
            height: calc(var(--app-height));
            position: relative;
            background: transparent;
            margin: 0;
            padding: 0;
        }

        /* ===== VIDEO CONTAINER ===== */
        .video-container {
            position: absolute;
            inset: 0;
            width: 100vw;
            height: calc(var(--app-height));
            background: #000000;
            overflow: hidden;
            margin: 0;
            padding: 0;
        }

        .video-element,
        .video-iframe {
            position: absolute;
            top: 50%;
            left: 50%;
            width: 100vw;
            height: calc(var(--app-height));
            object-fit: cover;
            object-position: center;
            transform: translate(-50%, -50%) scale(1.12);
            background: transparent;
            z-index: 30;
            display: block;
            margin: 0;
            padding: 0;
        }

        .video-iframe { border: none; }

        .video-fallback {
            position: absolute;
            inset: 0;
            background: #000000;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 30;
        }

        .autoplay-prompt {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            pointer-events: auto;
            z-index: 1200;
            background: rgba(0, 0, 0, 0.85);
            backdrop-filter: blur(10px);
        }

        .autoplay-prompt button {
            background: rgba(243, 185, 58, 0.95);
            color: #000;
            border: none;
            padding: 16px 24px;
            border-radius: 999px;
            font-weight: 800;
            display: flex;
            gap: 10px;
            align-items: center;
            cursor: pointer;
            box-shadow: 0 10px 30px rgba(0,0,0,0.9), 0 0 20px rgba(243, 185, 58, 0.5);
            font-size: 16px;
            transition: all 0.2s ease;
        }

        .autoplay-prompt button:hover {
            background: var(--accent-strong);
            transform: scale(1.05);
        }

        .autoplay-prompt button i { font-size: 18px; }

        .fallback-content {
            text-align: center;
            padding: 20px;
            max-width: 300px;
        }

        .fallback-play-btn {
            width: 70px;
            height: 70px;
            border-radius: 999px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 14px;
            cursor: pointer;
            box-shadow: 0 12px 36px rgba(0,0,0,0.7);
            border: 2px solid rgba(255,255,255,0.2);
            background: var(--accent);
        }
        .fallback-play-btn i {
            color: #000;
            font-size: 26px;
            margin-left: 4px;
        }

        /* ===== VENDOR & PRODUCT OVERLAY ===== */
        .vendor-product-overlay {
            position: absolute;
            bottom: calc(16px + var(--safe-bottom));
            left: max(16px, var(--safe-left));
            z-index: 50;
            pointer-events: auto;
            width: auto;
            max-width: calc(100% - 160px);
            padding: 0 2px;
        }

        .vendor-card {
            background: rgba(0, 0, 0, 0.9);
            backdrop-filter: blur(20px);
            border-radius: 999px;
            padding: 8px 12px;
            border: 1px solid rgba(243, 185, 58, 0.4);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.9), 0 0 15px rgba(243, 185, 58, 0.3);
            display: inline-flex;
            flex-direction: row;
            align-items: center;
            justify-content: flex-start;
            gap: 8px;
            transition: all 0.2s ease;
        }

        .vendor-info { display: flex; align-items: center; gap: 8px; }

        .vendor-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            overflow: hidden;
            border: 2px solid var(--accent);
            background: #000;
            flex-shrink: 0;
            box-shadow: 0 0 15px rgba(243, 185, 58, 0.4);
        }
        .vendor-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .vendor-avatar-fallback-large {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: var(--accent);
            color: #000;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 14px;
            border: 2px solid var(--accent);
            flex-shrink: 0;
        }

        .vendor-details {
            flex: 0 1 auto;
            min-width: 0;
            overflow: hidden;
        }

        .vendor-name {
            color: white;
            font-size: 15px;
            font-weight: 800;
            margin-bottom: 2px;
            line-height: 1.1;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            text-shadow: 0 2px 4px rgba(0,0,0,0.8);
        }

        .vendor-handle {
            color: rgba(255, 255, 255, 0.8);
            font-size: 12px;
            font-weight: 500;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .follow-btn-container { flex-shrink: 0; margin-left: 10px; }

        .follow-btn {
            background: linear-gradient(135deg, #ffd86f, #f3b93a);
            color: #201000;
            border: none;
            padding: 9px 16px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 800;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s ease;
            box-shadow: 0 8px 22px rgba(243, 185, 58, 0.65);
            white-space: nowrap;
        }
        .follow-btn:hover {
            transform: translateY(-1px) scale(1.02);
            box-shadow: 0 12px 26px rgba(243, 185, 58, 0.8);
        }

        .follow-btn.following {
            background: rgba(255, 255, 255, 0.15);
            color: var(--accent);
            border: 1px solid var(--accent);
            box-shadow: none;
        }
        .follow-btn.following:hover {
            background: rgba(255,255,255,0.2);
            border-color: var(--accent-strong);
        }

        /* ===== RIGHT SIDE ACTION BUTTONS ===== */
        .side-actions {
            position: fixed;
            bottom: calc(24px + var(--safe-bottom));
            right: calc(16px + var(--safe-right));
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 16px;
            z-index: 60;
            padding: 12px 6px;
            pointer-events: auto;
        }

        .action-button {
            background: transparent;
            border: none;
            display: flex;
            flex-direction: column;
            align-items: center;
            color: var(--accent);
            cursor: pointer;
            padding: 0;
            position: relative;
            gap: 6px;
            text-decoration: none;
            transition: transform 0.2s ease;
        }

        .action-button:hover { transform: translateY(-2px); }

        .action-icon {
            width: 52px;
            height: 52px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(0, 0, 0, 0.9);
            backdrop-filter: blur(15px);
            border-radius: 50%;
            border: 2px solid rgba(243, 185, 58, 0.5);
            box-shadow: 0 12px 30px rgba(0,0,0,1), 0 0 15px rgba(243, 185, 58, 0.3);
            position: relative;
            overflow: visible;
            transition: all 0.2s ease;
        }

        .action-icon i {
            font-size: 20px;
            color: var(--accent);
            line-height: 1;
        }

        .action-count {
            font-size: 13px;
            font-weight: 800;
            color: var(--accent);
            line-height: 1;
            text-shadow: 0 4px 12px rgba(243,185,58,0.5);
            margin-top: 2px;
            letter-spacing: 0.5px;
        }

        .like-btn.liked .action-icon {
            background: rgba(255, 50, 75, 0.3);
            border-color: rgba(255, 50, 75, 0.8);
        }
        .like-btn.liked .action-icon i { color: #ff324b; }

        .save-btn.saved .action-icon {
            background: rgba(243, 185, 58, 0.2);
            border-color: var(--accent-strong);
        }
        .save-btn.saved .action-icon i { color: var(--accent-strong); }

        /* ===== VOLUME SLIDER ===== */
        .volume-slider-wrapper {
            position: absolute;
            right: calc(70px);
            top: 50%;
            transform: translateY(-50%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0;
            width: 60px;
            background: transparent;
            z-index: 1200;
            pointer-events: auto;
            transition: opacity 0.3s ease;
        }

        .volume-slider {
            -webkit-appearance: none;
            appearance: none;
            width: 100px;
            height: 10px;
            border-radius: 999px;
            background: rgba(0,0,0,0.9);
            border: 2px solid rgba(243,185,58,0.5);
            outline: none;
            transform: rotate(-90deg);
            transform-origin: center;
            margin: 0;
            box-shadow: inset 0 2px 8px rgba(0,0,0,0.8), 0 8px 20px rgba(0,0,0,0.9);
        }

        .volume-slider-wrapper.vs-hidden { opacity: 0; pointer-events: none; }

        .volume-slider::-webkit-slider-thumb {
            -webkit-appearance: none;
            appearance: none;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: var(--accent);
            box-shadow: 0 6px 15px rgba(243,185,58,0.6);
            cursor: pointer;
            border: 3px solid rgba(0,0,0,0.8);
            transition: all 0.2s ease;
        }

        .volume-slider::-webkit-slider-thumb:hover {
            background: var(--accent-strong);
            transform: scale(1.1);
        }

        /* ===== FLOATING APP BUTTONS ===== */
        .floating-app-buttons {
            position: fixed;
            top: calc(16px + var(--safe-top));
            left: calc(16px + var(--safe-left));
            display: flex;
            flex-direction: row;
            gap: 12px;
            z-index: 70;
            pointer-events: auto;
        }

        .app-store-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(0, 0, 0, 0.95);
            backdrop-filter: blur(15px);
            border: 2px solid rgba(255, 255, 255, 0.2);
            color: white;
            font-size: 16px;
            cursor: pointer;
            box-shadow: 0 10px 30px rgba(0,0,0,1);
            transition: all 0.25s ease;
            text-decoration: none;
        }

        .app-store-btn:hover {
            background: rgba(0, 0, 0, 1);
            border-color: var(--accent);
            transform: translateY(-2px) scale(1.05);
            box-shadow: 0 15px 40px rgba(0,0,0,1), 0 0 20px rgba(243, 185, 58, 0.4);
        }

        .app-store-btn.playstore {
            background: linear-gradient(135deg, #00c853, #64dd17);
            border-color: rgba(255,255,255,0.4);
        }

        .app-store-btn.appstore {
            background: linear-gradient(135deg, #007aff, #5856d6);
            border-color: rgba(255,255,255,0.4);
        }

        /* ===== DOWNLOAD APP NOTIFICATION ===== */
        .download-app-notification {
            position: fixed;
            top: calc(var(--safe-top) + 80px);
            right: calc(12px + var(--safe-right));
            background: rgba(6, 6, 6, 0.95);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(243, 185, 58, 0.45);
            border-radius: 20px;
            padding: 14px 16px;
            display: flex;
            gap: 12px;
            align-items: flex-start;
            width: min(320px, calc(100% - 24px));
            box-shadow: 0 20px 45px rgba(0,0,0,0.95), 0 0 20px rgba(243, 185, 58, 0.2);
            z-index: 120;
            transition: all 0.3s ease;
        }

        .download-app-note-icon {
            width: 34px;
            height: 34px;
            border-radius: 12px;
            background: rgba(243, 185, 58, 0.15);
            border: 1px solid rgba(243,185,58,0.4);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--accent);
            flex-shrink: 0;
            font-size: 16px;
        }

        .download-app-note-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .download-app-note-title {
            font-size: 13px;
            font-weight: 800;
            letter-spacing: 0.03em;
            color: #fff;
        }

        .download-app-note-text {
            font-size: 12px;
            color: rgba(255,255,255,0.75);
            line-height: 1.4;
        }

        .download-app-note-actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-top: 4px;
        }

        .download-app-note-btn {
            border-radius: 999px;
            padding: 6px 12px;
            font-size: 11px;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border: 1px solid rgba(255,255,255,0.2);
            color: #fff;
            transition: transform 0.2s ease, border-color 0.2s ease;
        }

        .download-app-note-btn.android {
            background: linear-gradient(135deg, #00c853, #64dd17);
            color: #04110a;
        }

        .download-app-note-btn.ios {
            background: linear-gradient(135deg, #007aff, #5856d6);
        }

        .download-app-note-btn i { font-size: 12px; }

        .download-app-note-btn:hover {
            transform: translateY(-1px);
            border-color: rgba(255,255,255,0.4);
        }

        .download-app-note-close {
            background: transparent;
            border: none;
            color: rgba(255,255,255,0.6);
            font-size: 18px;
            cursor: pointer;
            padding: 4px;
            flex-shrink: 0;
        }

        .download-app-note-close:hover {
            color: #fff;
        }

        /* ===== COMMENTS OVERLAY ===== */
        #comments-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.98);
            z-index: 2000;
            opacity: 0;
            visibility: hidden;
            display: flex;
            flex-direction: column;
            transition: opacity 0.3s ease-out, visibility 0.3s ease-out;
        }

        #comments-overlay.show { opacity: 1; visibility: visible; }

        #comments-panel {
            background: #111111;
            border-radius: 24px 24px 0 0;
            margin-top: auto;
            height: 85vh;
            display: flex;
            flex-direction: column;
            transform: translateY(100%);
            transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            border-top: 1px solid rgba(243, 185, 58, 0.3);
            box-shadow: 0 -25px 60px rgba(0,0,0,1);
        }

        #comments-overlay.show #comments-panel { transform: translateY(0); }

        #comments-header {
            padding: 24px 24px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid rgba(255, 255, 255, 0.15);
            background: rgba(0, 0, 0, 0.8);
            border-radius: 24px 24px 0 0;
        }

        #comments-title {
            font-size: 18px;
            font-weight: 800;
            color: var(--accent);
        }
        #comments-header-sub {
            font-size: 13px;
            color: var(--text-subtle);
            margin-top: 2px;
        }

        #comments-close {
            background: rgba(243, 185, 58, 0.1);
            border: 1px solid rgba(243, 185, 58, 0.4);
            color: var(--accent);
            font-size: 24px;
            width: 44px;
            height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            border-radius: 999px;
            transition: all 0.2s ease;
        }

        #comments-close:hover {
            background: rgba(243, 185, 58, 0.2);
            border-color: var(--accent);
            transform: rotate(90deg);
        }

        #comments-list {
            flex: 1;
            overflow-y: auto;
            padding: 20px 24px 10px;
        }

        .comment-item {
            margin-bottom: 20px;
            padding: 16px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 16px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .comment-header {
            display: flex;
            align-items: baseline;
            gap: 10px;
            margin-bottom: 8px;
        }

        .comment-name {
            font-weight: 700;
            font-size: 15px;
            color: #fff;
        }
        .comment-time {
            font-size: 12px;
            color: var(--text-subtle);
        }

        .comment-text {
            font-size: 14px;
            line-height: 1.5;
            color: rgba(255, 255, 255, 0.9);
        }

        .comments-empty, .comments-loading {
            text-align: center;
            margin-top: 60px;
            font-size: 15px;
            color: var(--text-subtle);
            padding: 20px;
        }

        #comments-input-section {
            padding: 16px 20px 24px;
            border-top: 1px solid rgba(255,255,255,0.15);
            display: flex;
            gap: 12px;
            align-items: center;
            background: rgba(0, 0, 0, 0.8);
        }

        #comment-input-wrapper { flex: 1; position: relative; }

        #comment-input {
            width: 100%;
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(243, 185, 58, 0.4);
            border-radius: 999px;
            padding: 16px 50px 16px 20px;
            color: var(--text-main);
            font-size: 15px;
            outline: none;
            transition: all 0.2s ease;
        }

        #comment-input:focus {
            border-color: var(--accent);
            background: rgba(255,255,255,0.15);
            box-shadow: 0 0 0 3px rgba(243, 185, 58, 0.2);
        }

        #comment-input::placeholder { color: rgba(255,255,255,0.5); }

        #comment-input-emoji {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 20px;
            opacity: 0.8;
            color: var(--accent);
        }

        #comment-post-btn {
            background: var(--accent);
            color: #000;
            border: none;
            border-radius: 999px;
            padding: 14px 22px;
            font-weight: 800;
            font-size: 14px;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            transition: all 0.2s ease;
            box-shadow: 0 6px 20px rgba(243, 185, 58, 0.4);
        }

        #comment-post-btn:hover:not(:disabled) {
            background: var(--accent-strong);
            transform: translateY(-1px);
            box-shadow: 0 8px 25px rgba(243, 185, 58, 0.6);
        }

        #comment-post-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none !important;
        }

        /* ===== HEART ANIMATION ===== */
        @keyframes heartBurst {
            0% { transform: translate(-50%, -50%) scale(0); opacity: 0.8; }
            50% { transform: translate(-50%, -50%) scale(1.5); opacity: 1; }
            100% { transform: translate(-50%, -50%) scale(0.4); opacity: 0; }
        }

        .heart-animation {
            position: fixed;
            font-size: 70px;
            color: rgba(255, 50, 75, 0.95);
            animation: heartBurst 0.9s forwards;
            pointer-events: none;
            z-index: 999;
            text-shadow: 0 0 40px rgba(255,50,75,0.9);
        }

        /* ===== TOAST ===== */
        #toastContainer {
            position: fixed;
            top: calc(var(--safe-top) + 80px);
            right: 16px;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 12px;
            pointer-events: none;
        }

        .toast {
            min-width: 260px;
            max-width: 360px;
            padding: 16px 18px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 700;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.9);
            opacity: 0;
            transform: translateY(-15px) translateX(15px);
            pointer-events: auto;
            backdrop-filter: blur(25px);
            cursor: pointer;
            transition: all 0.35s ease;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .toast.success {
            background: radial-gradient(circle at top, rgba(243,185,58,0.95), rgba(191,145,0,0.96));
            color: #121212;
            border-color: rgba(243, 185, 58, 0.5);
        }

        .toast.error {
            background: radial-gradient(circle at top, rgba(255,50,75,0.96), rgba(130,13,32,0.96));
            color: #fff;
            border-color: rgba(255,50,75,0.5);
        }

        .toast.info {
            background: radial-gradient(circle at top, rgba(30,30,30,0.98), rgba(5,5,5,0.98));
            color: #fff;
            border-color: rgba(255, 255, 255, 0.15);
        }

        /* ===== EMPTY STATE ===== */
        .empty-state {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 20px;
            text-align: center;
            background: #000000;
            z-index: 50;
        }

        .empty-state i {
            font-size: 70px;
            color: var(--accent);
            margin-bottom: 20px;
            text-shadow: var(--accent-glow);
        }

        .empty-state h3 {
            font-size: 22px;
            margin-bottom: 10px;
            color: #fff;
        }
        .empty-state p {
            color: var(--text-subtle);
            font-size: 15px;
            max-width: 300px;
            margin-bottom: 20px;
            line-height: 1.5;
        }

        .empty-cta {
            margin-top: 10px;
            font-size: 13px;
            color: rgba(255,255,255,0.7);
        }

        .hidden { display: none !important; }

        /* ===== SWIPE INDICATOR ===== */
        .swipe-indicator {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: rgba(0, 0, 0, 0.95);
            backdrop-filter: blur(20px);
            padding: 16px 22px;
            border-radius: 999px;
            font-weight: 700;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 12px;
            opacity: 0;
            visibility: hidden;
            z-index: 90;
            transition: all 0.35s ease;
            border: 1px solid rgba(243, 185, 58, 0.4);
            box-shadow: 0 15px 40px rgba(0,0,0,1);
        }

        .swipe-indicator i {
            animation: swipeHint 1.5s ease-in-out infinite;
            color: var(--accent);
            font-size: 16px;
        }

        @keyframes swipeHint {
            0% { transform: translateY(0); opacity: 0.8; }
            50% { transform: translateY(-6px); opacity: 1; }
            100% { transform: translateY(0); opacity: 0.8; }
        }

        .swipe-indicator.show { opacity: 1; visibility: visible; }

        @media (max-width:480px){
            .download-app-notification {
                left: 50%;
                right: auto;
                transform: translateX(-50%);
                width: calc(100% - 32px);
            }
        }

        @media (max-width:360px){
            .vendor-name { font-size: 13px; }
            .vendor-handle { font-size: 10px; }
            .follow-btn { padding: 5px 10px; font-size: 10px; }
            .action-icon { width: 48px; height: 48px; }
            .action-icon i { font-size: 18px; }
            .action-count { font-size: 12px; }
            .app-store-btn { width: 44px; height: 44px; font-size: 16px; }
            .vendor-avatar { width: 30px; height: 30px; }
            .vendor-avatar-fallback-large { width: 30px; height: 30px; font-size: 13px; }
            .vendor-card { padding: 6px 10px; gap: 6px; }
            .floating-app-buttons {
                top: calc(12px + var(--safe-top));
                left: calc(12px + var(--safe-left));
                gap: 8px;
            }
            .reels-menu-btn {
                width: 46px;
                height: 46px;
                top: calc(12px + var(--safe-top));
                right: calc(12px + var(--safe-right));
            }
            .reels-menu-btn i { font-size: 18px; }
            .volume-slider-wrapper {
                right: calc(70px);
            }
            .download-app-notification { top: calc(var(--safe-top) + 70px); }
        }

        /* Fix for iOS Safari */
        @supports (-webkit-touch-callout: none) {
            .reel-item-wrapper { height: -webkit-fill-available; }
        }
    </style>
@endpush

@php
    $reelsCurrentUser = auth()->check()
        ? auth()->user()->only(['id','name','email'])
        : null;
@endphp

@section('content')
    <!-- APP DOWNLOAD RECOMMENDATION SCREEN -->
    <div style="position: fixed; inset: 0; background: linear-gradient(135deg, #000000 0%, #1a1a1a 100%); display: flex; flex-direction: column; align-items: center; justify-content: center; padding: calc(clamp(16px, 5vw, 24px) + var(--safe-top)) clamp(16px, 5vw, 24px) calc(clamp(16px, 5vw, 24px) + var(--safe-bottom)); z-index: 9999; text-align: center; overflow-y: auto; -webkit-overflow-scrolling: touch;">
        <!-- Logo/Icon -->
        <div style="width: clamp(80px, 20vw, 120px); height: clamp(80px, 20vw, 120px); background: linear-gradient(135deg, #ffd86f, #f3b93a); border-radius: clamp(20px, 5vw, 32px); display: flex; align-items: center; justify-content: center; margin-bottom: clamp(20px, 5vw, 32px); box-shadow: 0 20px 60px rgba(243, 185, 58, 0.4);">
            <i class="fas fa-mobile-alt" style="font-size: clamp(32px, 8vw, 56px); color: #000;"></i>
        </div>

        <!-- Title -->
        <h1 style="font-size: clamp(20px, 5vw, 28px); font-weight: 800; color: #ffffff; margin-bottom: clamp(12px, 3vw, 16px); line-height: 1.2;">
            Unlock Full Reels Features
        </h1>

        <!-- Description -->
        <p style="font-size: clamp(14px, 3.5vw, 16px); color: rgba(255, 255, 255, 0.7); margin-bottom: 8px; line-height: 1.6; max-width: min(90%, 400px); padding: 0 12px;">
            We'd love for you to enjoy the complete reels experience! Download the Toonga app to interact with reels, shop seamlessly, and earn cashback & miles on every purchase.
        </p>

        <p style="font-size: clamp(12px, 3vw, 14px); color: rgba(243, 185, 58, 0.9); margin-bottom: clamp(24px, 5vw, 40px); font-weight: 600; padding: 0 12px;">
            Like, comment, share reels + exclusive deals & event tickets
        </p>

        <!-- Download Buttons -->
        <div style="display: flex; flex-direction: column; gap: clamp(12px, 3vw, 16px); width: 100%; max-width: min(90%, 320px); margin-bottom: clamp(16px, 4vw, 24px);">
            <a href="https://play.google.com/store/apps/details?id=com.toonga.app" target="_blank" rel="noopener" style="display: flex; align-items: center; justify-content: center; gap: clamp(8px, 2vw, 12px); padding: clamp(14px, 3.5vw, 18px) clamp(18px, 4vw, 24px); background: linear-gradient(135deg, #00c853, #64dd17); border-radius: clamp(12px, 3vw, 16px); text-decoration: none; color: #000; font-weight: 700; font-size: clamp(14px, 3.5vw, 16px); box-shadow: 0 12px 40px rgba(0, 200, 83, 0.4); transition: transform 0.2s ease;">
                <i class="fab fa-google-play" style="font-size: clamp(20px, 5vw, 24px);"></i>
                <div style="text-align: left;">
                    <div style="font-size: clamp(9px, 2.5vw, 11px); opacity: 0.7;">GET IT ON</div>
                    <div style="font-size: clamp(14px, 3.5vw, 16px); font-weight: 800;">Google Play</div>
                </div>
            </a>

            <a href="https://apps.apple.com/app/toonga/id1234567890" target="_blank" rel="noopener" style="display: flex; align-items: center; justify-content: center; gap: clamp(8px, 2vw, 12px); padding: clamp(14px, 3.5vw, 18px) clamp(18px, 4vw, 24px); background: linear-gradient(135deg, #007aff, #5856d6); border-radius: clamp(12px, 3vw, 16px); text-decoration: none; color: #fff; font-weight: 700; font-size: clamp(14px, 3.5vw, 16px); box-shadow: 0 12px 40px rgba(0, 122, 255, 0.4); transition: transform 0.2s ease;">
                <i class="fab fa-apple" style="font-size: clamp(20px, 5vw, 24px);"></i>
                <div style="text-align: left;">
                    <div style="font-size: clamp(9px, 2.5vw, 11px); opacity: 0.8;">Download on the</div>
                    <div style="font-size: clamp(14px, 3.5vw, 16px); font-weight: 800;">App Store</div>
                </div>
            </a>
        </div>

        <!-- Home Button -->
        <a href="/" style="background: transparent; border: 2px solid rgba(243, 185, 58, 0.5); color: #f3b93a; padding: clamp(12px, 3vw, 14px) clamp(24px, 6vw, 32px); border-radius: clamp(10px, 2.5vw, 12px); font-size: clamp(12px, 3vw, 14px); font-weight: 700; cursor: pointer; transition: all 0.2s ease; text-transform: uppercase; letter-spacing: 0.05em; text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
            <i class="fas fa-home"></i>
            Home
        </a>

        <!-- Features List -->
        <div style="margin-top: clamp(32px, 8vw, 48px); display: flex; flex-direction: column; gap: clamp(12px, 3vw, 16px); max-width: min(90%, 380px); width: 100%;">
            <div style="display: flex; align-items: center; gap: clamp(10px, 2.5vw, 12px);">
                <div style="width: clamp(36px, 8vw, 40px); height: clamp(36px, 8vw, 40px); background: rgba(243, 185, 58, 0.15); border-radius: clamp(10px, 2.5vw, 12px); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                    <i class="fas fa-heart" style="color: #f3b93a; font-size: clamp(16px, 4vw, 18px);"></i>
                </div>
                <div style="text-align: left;">
                    <div style="color: #fff; font-weight: 600; font-size: clamp(13px, 3.2vw, 14px);">Interact with Reels</div>
                    <div style="color: rgba(255, 255, 255, 0.6); font-size: clamp(11px, 2.8vw, 12px);">Like, comment & share your favorites</div>
                </div>
            </div>

            <div style="display: flex; align-items: center; gap: clamp(10px, 2.5vw, 12px);">
                <div style="width: clamp(36px, 8vw, 40px); height: clamp(36px, 8vw, 40px); background: rgba(243, 185, 58, 0.15); border-radius: clamp(10px, 2.5vw, 12px); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                    <i class="fas fa-shopping-bag" style="color: #f3b93a; font-size: clamp(16px, 4vw, 18px);"></i>
                </div>
                <div style="text-align: left;">
                    <div style="color: #fff; font-weight: 600; font-size: clamp(13px, 3.2vw, 14px);">Shop Directly</div>
                    <div style="color: rgba(255, 255, 255, 0.6); font-size: clamp(11px, 2.8vw, 12px);">Buy from reels & earn cashback rewards</div>
                </div>
            </div>

            <div style="display: flex; align-items: center; gap: clamp(10px, 2.5vw, 12px);">
                <div style="width: clamp(36px, 8vw, 40px); height: clamp(36px, 8vw, 40px); background: rgba(243, 185, 58, 0.15); border-radius: clamp(10px, 2.5vw, 12px); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                    <i class="fas fa-ticket-alt" style="color: #f3b93a; font-size: clamp(16px, 4vw, 18px);"></i>
                </div>
                <div style="text-align: left;">
                    <div style="color: #fff; font-weight: 600; font-size: clamp(13px, 3.2vw, 14px);">Event Tickets</div>
                    <div style="color: rgba(255, 255, 255, 0.6); font-size: clamp(11px, 2.8vw, 12px);">Book concerts, parties & nightlife</div>
                </div>
            </div>
        </div>
    </div>

    <!-- LOADER -->
    <div id="loader">
        <div class="spinner-wrapper">
            <div class="spinner"></div>
            <div class="spinner-dot"></div>
        </div>
        <div class="loader-text">Loading reels...</div>
    </div>

    <!-- REELS ROOT -->
    <div id="reels-root"
         data-auth="{{ auth()->check() ? 'true' : 'false' }}"
         data-user='@json($reelsCurrentUser)'>
    </div>

    <!-- EMPTY STATE -->
    <div id="emptyState" class="empty-state hidden">
        <i class="fas fa-video-slash"></i>
        <h3>No Reels Available</h3>
        <p>There's nothing to watch right now. Check back soon for new drops from your favorite stores.</p>
        <div class="empty-cta">Tip: Follow vendors to see more reels.</div>
    </div>

    <!-- SWIPE INDICATOR -->
    <div class="swipe-indicator" id="swipeIndicator">
        <i class="fas fa-arrow-up"></i>
        <span>Swipe up for the next reel</span>
    </div>

    <!-- FLOATING APP BUTTONS -->
    <div class="floating-app-buttons hidden" id="floatingAppButtons">
        <a href="https://play.google.com/store/apps/details?id=com.toonga.app" target="_blank" class="app-store-btn playstore" title="Download on Play Store" rel="noopener">
            <i class="fab fa-google-play"></i>
        </a>
        <a href="https://apps.apple.com/app/toonga/id1234567890" target="_blank" class="app-store-btn appstore" title="Download on App Store" rel="noopener">
            <i class="fab fa-apple"></i>
        </a>
    </div>

    <div class="download-app-notification hidden" id="downloadAppNotification" role="alert">
        <div class="download-app-note-icon">
            <i class="fas fa-bell"></i>
        </div>
        <div class="download-app-note-content">
            <div class="download-app-note-title">Complete your purchase in the app</div>
            <div class="download-app-note-text">Install the Toonga app to buy products from these reels.</div>
            <div class="download-app-note-actions">
                <a href="https://play.google.com/store/apps/details?id=com.toonga.app" target="_blank" rel="noopener" class="download-app-note-btn android">
                    <i class="fab fa-google-play"></i>
                    Android
                </a>
                <a href="https://apps.apple.com/app/toonga/id1234567890" target="_blank" rel="noopener" class="download-app-note-btn ios">
                    <i class="fab fa-apple"></i>
                    iOS
                </a>
            </div>
        </div>
        <button class="download-app-note-close" id="downloadAppNotificationClose" aria-label="Dismiss notification">&times;</button>
    </div>

    <!-- SIDE ACTION BUTTONS -->
    <div class="side-actions hidden" id="sideActions">
        <button class="action-button like-btn" id="likeBtn" title="Like" type="button">
            <div class="action-icon"><i class="fas fa-heart"></i></div>
            <div class="action-count" id="likeCount">0</div>
        </button>

        <button class="action-button" id="commentBtn" title="Comments" type="button">
            <div class="action-icon"><i class="fas fa-comment"></i></div>
            <div class="action-count" id="commentCount">0</div>
        </button>

        <button class="action-button" id="shareBtn" title="Share" type="button">
            <div class="action-icon"><i class="fas fa-share"></i></div>
        </button>

        <button class="action-button save-btn" id="saveBtn" title="Save" type="button">
            <div class="action-icon"><i class="fas fa-bookmark"></i></div>
        </button>

        <!-- Volume slider -->
        <div class="volume-slider-wrapper hidden vs-hidden" id="volumeSliderWrap" aria-hidden="true">
            <input type="range" id="volumeSlider" class="volume-slider" min="0" max="100" value="0">
        </div>

        <button class="action-button" id="soundBtn" title="Sound" type="button">
            <div class="action-icon"><i class="fas fa-volume-mute"></i></div>
        </button>
    </div>

    <!-- COMMENTS OVERLAY -->
    <div id="comments-overlay">
        <div id="comments-panel">
            <div id="comments-header">
                <div>
                    <span id="comments-title">0 Comments</span><br>
                    <span id="comments-header-sub">Join the conversation</span>
                </div>
                <button id="comments-close" type="button" aria-label="Close comments">&times;</button>
            </div>
            <div id="comments-list"></div>
            <div id="comments-input-section">
                <div id="comment-input-wrapper">
                    <input type="text" id="comment-input" placeholder="Add a comment...">
                    <span id="comment-input-emoji">💬</span>
                </div>
                <button id="comment-post-btn" disabled type="button">Post</button>
            </div>
        </div>
    </div>

    <!-- TOAST CONTAINER -->
    <div id="toastContainer"></div>

@endsection

@push('scripts')
    <script src="{{ asset('js/reels-mobile.js') }}"></script>
@endpush
