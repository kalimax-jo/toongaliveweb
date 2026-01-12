<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Reels - Toonga</title>
    @include('partials.vite', ['assets' => [
        'resources/css/app.css',
        'resources/css/reels-desktop.css',
        'resources/css/reels-mobile.css',
        'resources/js/reels.js',
    ]])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <meta name="reels-api" content="/api/public/reels">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

        :root {
            --bg: #000000;
            --panel: #111;
            --ink: #eee;
            --muted: #aaa;
            --accent: #fdc700;
            --round: 12px;
            --header-h: 56px;

            /* Safe areas for mobile */
            --safe-top: env(safe-area-inset-top, 0px);
            --safe-bottom: env(safe-area-inset-bottom, 0px);
            --safe-left: env(safe-area-inset-left, 0px);
            --safe-right: env(safe-area-inset-right, 0px);

            /* Full screen height */
            --app-height: 100vh;
        }
        
        * { box-sizing: border-box; }

        html, body { 
            height: 100%; 
            min-height: 100%;
            margin: 0; 
            padding: 0;
        }

        body.reels-page {
            background: #000; 
            color: var(--ink);
            font-family: 'Plus Jakarta Sans', 'Inter', system-ui, -apple-system, sans-serif;
            overflow: hidden;
            touch-action: pan-y;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        .scrollbar-hide::-webkit-scrollbar { display: none; }
        .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }

        /* Animations */
        @keyframes hintPulse { 0%,100% { opacity:.85; transform: translateY(0);} 50% { opacity:.4; transform: translateY(-3px);} }
        @keyframes heartBeat { 0% { transform: scale(1); } 14% { transform: scale(1.3); } 28% { transform: scale(1); } 42% { transform: scale(1.3); } 70% { transform: scale(1); } }
        @keyframes slideInRight { from { transform: translateX(100px); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
        @keyframes slideInLeft { from { transform: translateX(-100px); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
        @keyframes fadeInUp { from { transform: translateY(30px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
        @keyframes slideInUp { from { transform: translateY(100%); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
        @keyframes bounce { 0%, 20%, 60%, 100% { transform: translateY(0); } 40% { transform: translateY(-10px); } 80% { transform: translateY(-5px); } }

        /* Header is visible on desktop via shared partial */

        /* Main Layout */
        #reels-root {
            height: calc(100dvh - var(--header-h));
            width: 100vw;
            position: fixed;
            left: 0;
            right: 0;
            bottom: 0;
            top: var(--header-h);
            display: flex;
            align-items: flex-start; /* avoid huge empty space above content */
            justify-content: center;
            background: var(--bg);
            padding-top: 2px; /* tighter to header */
            padding-bottom: 0; /* remove extra bottom gap */
            box-sizing: border-box;
        }

        /* Scroll container for reels */
        #reels-root > .snap-y,
        #reels-root > .reels-scroller,
        #reels-root > .reel-feed {
            height: 100%;
            width: 100%;
            overflow-y: auto;
            scroll-snap-type: y mandatory;
            scroll-behavior: smooth;
            overscroll-behavior-y: contain;
            -webkit-overflow-scrolling: touch;
        }

        .snap-y::-webkit-scrollbar { display: none; }
        .snap-start {
            scroll-snap-align: start;
            scroll-snap-stop: always;
            height: 100%;
            transition: transform 0.35s ease, opacity 0.35s ease;
            opacity: 0.85;
            position: relative;
            z-index: 0;
            display: flex;
            align-items: flex-start; /* keep stage pinned near header */
            justify-content: center;
            padding-top: 0;
        }

        .snap-start.is-active {
            opacity: 1;
        }

        .snap-start .stage {
            transition: transform 0.35s ease;
            transform: translate3d(0, 0, 0);
        }

        .snap-start.is-active .stage {
            transform: translate3d(0, 0, 0) scale(1);
        }

        /* Let `.stage` control its own sizing; avoid forcing 100% */
        .snap-start .stage {}

        .stage {
            width: min(1200px, 95vw);
            height: min(700px, 80dvh);
            display: grid;
            gap: 0;
            grid-template-columns: 80px 1fr 360px;
            grid-template-rows: 1fr;
            grid-template-areas: "left phone comments";
            margin: 0 auto; /* center horizontally with no bottom space */
            /* no stage animation on navigation */
            position: relative;
        }

        .bottom-overlay { display: none !important; }

        /* Left Actions */
        .actions {
            grid-area: left;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 20px;
            padding: 20px 0;
            justify-content: center;
        }

        /* Hide mobile-specific elements on desktop */
        .mobile-side-actions,
        .mobile-bottom-info,
        .mobile-topbar,
        .mobile-bottom-nav {
            display: none !important;
        }

        /* MOBILE VIEW - Complete different layout */
        @media (max-width: 768px) {
            :root { --m-top: 48px; --m-bottom: 64px; }
            /* Fill full viewport on mobile; no top header */
            /* Position content directly below fixed header; remove internal gap */
            body.reels-page { padding-top: 0 !important; overflow: hidden !important; }
            #reels-root { 
                top: var(--m-top) !important; 
                height: calc(100dvh - var(--m-top) - var(--m-bottom)) !important; 
                padding: 0 !important;
                position: fixed !important;
                left: 0 !important;
                right: 0 !important;
                bottom: var(--m-bottom) !important;
            }
            /* App Download Modal */
            .app-download-modal {
                position: fixed;
                inset: 0;
                background: rgba(0,0,0,0.95);
                backdrop-filter: blur(8px);
                z-index: 9999;
                display: none;
                align-items: center;
                justify-content: center;
                padding: 20px;
            }
            .app-download-modal.active { display: flex; }
            .app-download-content {
                background: linear-gradient(135deg, #1a1a1a 0%, #0a0a0a 100%);
                border: 2px solid rgba(243,185,58,0.3);
                border-radius: 24px;
                padding: 32px 24px;
                max-width: 400px;
                width: 100%;
                text-align: center;
                box-shadow: 0 20px 60px rgba(0,0,0,0.8);
            }
            .app-download-icon {
                width: 80px;
                height: 80px;
                margin: 0 auto 20px;
                background: linear-gradient(135deg, #f3b93a, #fbbf24);
                border-radius: 20px;
                display: flex;
                align-items: center;
                justify-content: center;
                box-shadow: 0 10px 30px rgba(243,185,58,0.4);
            }
            .app-download-icon img { width: 50px; height: 50px; }
            .app-download-title {
                font-size: 22px;
                font-weight: 800;
                color: #fff;
                margin-bottom: 12px;
            }
            .app-download-text {
                font-size: 14px;
                color: #aaa;
                margin-bottom: 24px;
                line-height: 1.5;
            }
            .app-download-buttons {
                display: flex;
                flex-direction: column;
                gap: 12px;
            }
            .app-store-btn {
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 12px;
                padding: 14px 20px;
                border-radius: 14px;
                background: #fff;
                color: #000;
                font-weight: 700;
                font-size: 14px;
                text-decoration: none;
                transition: all 0.3s ease;
                border: 2px solid transparent;
            }
            .app-store-btn:active {
                transform: scale(0.98);
                background: #f0f0f0;
            }
            .app-store-btn i {
                font-size: 24px;
            }
            .app-store-btn .store-text {
                display: flex;
                flex-direction: column;
                align-items: flex-start;
            }
            .app-store-btn .store-label {
                font-size: 10px;
                font-weight: 500;
                opacity: 0.7;
            }
            .app-store-btn .store-name {
                font-size: 16px;
                font-weight: 800;
            }
            .modal-close-btn {
                margin-top: 16px;
                padding: 12px;
                background: transparent;
                border: 1px solid rgba(243,185,58,0.3);
                border-radius: 12px;
                color: #aaa;
                font-size: 14px;
                cursor: pointer;
                transition: all 0.3s ease;
            }
            .modal-close-btn:active {
                background: rgba(243,185,58,0.1);
                color: #f3b93a;
            }

            /* Mobile header + bottom nav from marketplace (scoped to reels page) */
            .m-header { position: fixed; top: 0; left: 0; right: 0; height: var(--m-top); background: #000; border-bottom: 1px solid rgba(243,185,58,.18); z-index: 200; }
            .m-header .inner { display: flex; align-items: center; justify-content: space-between; height: 100%; padding: 0 16px; }
            .m-header .logo { display: flex; align-items: center; gap: 8px; font-weight: 800; font-size: 18px; color: #f3b93a; }
            .m-header .logo img { width: 24px; height: 24px; border-radius: 6px; }
            .m-header .nav-toggle { width: 32px; height: 32px; background: #0a0a0a; border: 1px solid rgba(243,185,58,.28); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #f3b93a; }

            .m-bottom-nav { position: fixed; bottom: 0; left: 0; right: 0; height: var(--m-bottom); background: #000; border-top: 1px solid rgba(243,185,58,.2); z-index: 150; padding: env(safe-area-inset-bottom) 0 0; display: flex; align-items: center; justify-content: space-around; gap: 2px; }
            .m-bottom-nav .bn-item { position: relative; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 6px 4px; border-radius: 8px; color: #8b93a0; font-size: 10px; font-weight: 500; min-width: 46px; gap: 2px; line-height: 1.05; }
            .m-bottom-nav .bn-item:hover, .m-bottom-nav .bn-item.active { color: #f3b93a; background: rgba(243,185,58,.08); }
            .m-bottom-nav .ico { width: 18px; height: 18px; fill: currentColor; border-radius: 6px; }
            .m-bottom-nav .bn-count { position: absolute; top: 6px; right: 18px; min-width: 18px; height: 18px; padding: 0 6px; border-radius: 999px; background: #fbbf24; color: #111; font-size: 11px; font-weight: 700; line-height: 1; display: flex; align-items: center; justify-content: center; box-shadow: 0 6px 16px rgba(0,0,0,0.45); }
            /* Drawer styles */
            .drawer-mask { position: fixed; inset: 0; background: rgba(0,0,0,.45); backdrop-filter: blur(3px); opacity: 0; pointer-events: none; transition: opacity .25s ease; z-index: 190; }
            .drawer-mask.open { opacity: 1; pointer-events: auto; }
            .app-drawer { position: fixed; top: 48px; right: 0; bottom: var(--m-bottom); width: 78%; max-width: 340px; background:#000; border-left:1px solid rgba(243,185,58,.25); box-shadow:0 18px 50px rgba(0,0,0,.7); transform: translateX(100%); transition: transform .3s cubic-bezier(.2,.9,.25,1); z-index: 195; display:flex; flex-direction:column; }
            .app-drawer.open { transform: translateX(0); }
            .app-drawer .drawer-header { padding: 14px 16px; border-bottom:1px solid rgba(243,185,58,.18); font-weight:800; color:#f3b93a; }
            .app-drawer .drawer-links { display:flex; flex-direction:column; gap:6px; padding:10px; overflow-y:auto; }
            .app-drawer .drawer-link { display:flex; align-items:center; gap:8px; padding:10px 8px; border-radius:8px; color:#e8eef1; border:1px solid rgba(243,185,58,.12); font-size:13px; }
            .app-drawer .drawer-link:hover { background: rgba(243,185,58,.08); border-color: rgba(243,185,58,.25); }

            /* Adjust reels root to account for header and bottom nav */
            /* Ensure scrollable area has breathing room above bottom nav */
            #reels-root > .snap-y, #reels-root > .reels-scroller, #reels-root > .reel-feed { 
                padding-bottom: 0;
                height: 100% !important;
                width: 100% !important;
            }
            .snap-start { 
                height: 100% !important;
                width: 100% !important;
            }
            .snap-start .stage { 
                padding-bottom: 0;
                height: 100% !important;
                width: 100% !important;
            }
            /* Prevent bottom nav overlap with follow/product buttons by lifting meta */
            .meta { margin-bottom: 0; }
            body.reels-page.comments-open {
                overflow: hidden;
            }

            body.reels-page.comments-open .mobile-bottom-nav {
                transform: translateY(100%) !important;
                opacity: 0 !important;
                pointer-events: none !important;
            }

            body.reels-page.comments-open .snap-start.is-active {
                z-index: 4000;
            }

            body.reels-page.comments-open .comments.mobile-active,
            body.reels-page.comments-open .comments.mobile-active .panel {
                z-index: 5000;
            }

            /* Remove padding-bottom from reels body */
            body.reels-page {
                padding-bottom: 0 !important;
            }
            
            .stage {
                width: 100%;
                height: 100%;
                grid-template-columns: 1fr;
                grid-template-rows: 1fr;
                grid-template-areas: "mobile-phone";
                gap: 0;
                margin: 0;
                padding: 0;
                background: #000 !important;
                position: relative;
                display: grid !important;
                overflow: hidden;
            }
            
            .actions {
                display: none;
            }
            
            .comments {
                display: none !important; /* Completely hidden on mobile */
            }
            
            /* Mobile comments overlay - fixed bottom positioning */
            .comments.mobile-active {
                display: flex !important;
                position: fixed;
                left: 0;
                right: 0;
                bottom: 60px; /* sit above bottom nav */
                height: calc(100vh - 60px);
                z-index: 3000; /* Keep overlay above nav */
                background: rgba(0, 0, 0, 0.92);
                backdrop-filter: blur(12px);
                padding: 0 0 env(safe-area-inset-bottom, 0);
                animation: slideInUp 0.3s ease-out;
            }
            
            /* Backdrop overlay */
            .comments.mobile-active::before {
                content: "";
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0, 0, 0, 0.6);
                backdrop-filter: blur(8px);
                z-index: -1;
            }
            
            .comments.mobile-active .panel {
                background: #0b0b0b;
                height: 100%;
                width: 100%;
                border-radius: 20px 20px 0 0;
                position: absolute;
                bottom: 0;
                left: 0;
                right: 0;
                box-shadow: 0 -10px 40px rgba(0, 0, 0, 0.8);
                overflow: hidden;
                display: flex;
                flex-direction: column;
                border: 2px solid #2a2a2a;
                backdrop-filter: blur(10px);
                z-index: 3001;
            }
            
            /* Mobile panel header */
            .comments.mobile-active .panel .head {
                display: flex;
                align-items: center;
                justify-content: flex-start;
                padding: 15px 20px;
                background: #0e0e0e;
                border-bottom: 1px solid #1d1d1d;
                font-weight: 600;
                font-size: 16px;
                color: var(--ink);
                flex-shrink: 0;
                position: relative;
                gap: 12px;
                padding-right: 60px;
            }
            
            /* Comments count title */
            .comments.mobile-active .panel .head .title {
                flex: 1;
                text-align: left;
                font-size: 16px;
            }
            
            /* Mobile comments list - same scrolling as PC */
            .comments.mobile-active .panel .list {
                padding: 4px 0;
                overflow-y: auto;
                overflow-x: hidden;
                flex: 1;
                max-height: calc(100% - 120px);
                scrollbar-width: thin;
                scrollbar-color: #fdc700 rgba(253, 199, 0, 0.1);
            }
            
            /* Mobile scrollbar - same as PC but slightly thinner */
            .comments.mobile-active .panel .list::-webkit-scrollbar {
                width: 4px;
            }
            
            .comments.mobile-active .panel .list::-webkit-scrollbar-track {
                background: rgba(253, 199, 0, 0.1);
                border-radius: 2px;
            }
            
            .comments.mobile-active .panel .list::-webkit-scrollbar-thumb {
                background: #fdc700;
                border-radius: 2px;
                box-shadow: 0 0 5px rgba(253, 199, 0, 0.5);
            }
            
            .comments.mobile-active .panel .list::-webkit-scrollbar-thumb:hover {
                background: #e6b400;
            }
            
            /* Mobile comments - responsive styling */
            .comments.mobile-active .comment {
                padding: 12px 16px;
                border-bottom: 1px solid #1c1c1c;
                word-wrap: break-word;
                overflow-wrap: break-word;
                display: flex;
                flex-direction: column;
                gap: 6px;
            }
            
            .comments.mobile-active .comment:last-child {
                border-bottom: none;
            }
            
            .comments.mobile-active .comment .comment-meta {
                display: flex;
                align-items: center;
                gap: 10px;
                width: 100%;
            }
            
            .comments.mobile-active .comment .name {
                font-weight: 600;
                font-size: 14px;
                color: var(--accent);
            }
            
            .comments.mobile-active .comment .text {
                color: #e0e0e0;
                margin: 0;
                line-height: 1.4;
                font-size: 14px;
            }
            
            .comments.mobile-active .comment .time {
                color: var(--muted);
                font-size: 12px;
                margin-left: auto;
                font-weight: 400;
            }
            
            .comments.mobile-active .panel .input {
                border-top: 1px solid #1d1d1d;
                padding: 10px 14px calc(12px + env(safe-area-inset-bottom, 0));
                display: flex;
                gap: 10px;
                background: #0e0e0e;
                flex-shrink: 0;
                position: relative;
                align-items: center;
            }
            
            .comments.mobile-active .panel input[type="text"] {
                flex: 1;
                background: #000;
                color: #fff;
                border: 1px solid #2c2c2c;
                padding: 8px 12px;
                border-radius: 10px;
                outline: none;
                transition: border-color 0.2s ease, box-shadow 0.2s ease;
                font-size: 13px;
                width: 100%;
                max-width: none;
                min-height: 40px;
                height: 40px;
                line-height: 1.2;
                -webkit-appearance: none;
            }
            
            .comments.mobile-active .panel input[type="text"]:focus {
                border-color: #27a52d;
                box-shadow: 0 0 0 2px rgba(255, 161, 0, 0.15);
            }
            
            .comments.mobile-active .panel button {
                background: #fdc700;
                color: #000;
                border: 1px solid #fdc700;
                padding: 8px 14px;
                border-radius: 10px;
                cursor: pointer;
                transition: all 0.2s ease;
                font-size: 13px;
                font-weight: 600;
                white-space: nowrap;
                min-width: 64px;
                height: 40px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                flex-shrink: 0;
            }
            .comments.mobile-active .panel button:hover,
            .comments.mobile-active .panel button:active {
                background: #e69100;
                color: #000;
                border-color: #e69100;
                transform: scale(0.98);
                box-shadow: 0 2px 10px rgba(255, 161, 0, 0.4);
            }
            
            .comments-close {
                position: absolute !important;
                right: 16px !important;
                top: 50% !important;
                transform: translateY(-50%) !important;
                width: 28px !important;
                height: 28px !important;
                min-width: 28px !important;
                min-height: 28px !important;
                max-width: 28px !important;
                max-height: 28px !important;
                border-radius: 50% !important;
                border: 1px solid rgba(253, 199, 0, 0.7) !important;
                background: rgba(0, 0, 0, 0.8) !important;
                color: #fdc700 !important;
                display: inline-flex !important;
                align-items: center !important;
                justify-content: center !important;
                cursor: pointer !important;
                z-index: 100 !important;
                padding: 0 !important;
                margin: 0 !important;
                line-height: 1 !important;
                font-size: 0 !important;
                box-shadow: 0 2px 8px rgba(0,0,0,0.3) !important;
                transition: all 0.2s ease !important;
            }

            .comments-close svg {
                width: 16px !important;
                height: 16px !important;
                pointer-events: none !important;
            }

            .comments-close:hover {
                background: rgba(253, 199, 0, 0.2) !important;
                transform: translateY(-50%) scale(1.1) !important;
                border-color: #fdc700 !important;
            }
            
            .comments.mobile-active .panel::before {
                display: none;
            }
            
            /* Mobile phone takes full screen */
            .phone {
                grid-area: mobile-phone;
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                z-index: 1;
                overflow: hidden;
                background: #000 !important;
                display: block !important;
            }
            
            .phone-shell {
                width: 100%;
                height: 100%;
                border: none;
                border-radius: 0;
                box-shadow: none;
                position: absolute;
                top: 0;
                left: 0;
                overflow: hidden;
                padding: 0 !important;
                margin: 0 !important;
                background: #000 !important;
                display: block !important;
            }
            
            .phone-shell::before {
                display: none !important; /* Hide notch on full mobile */
            }
            
            /* Disable ALL hover effects on mobile */
            .phone-shell:hover {
                transform: none !important;
                box-shadow: none !important;
            }
            /* Keep mobile UI static (no movement/animations) */
            .mobile-side-actions,
            .mobile-bottom-info,
            .mobile-topbar,
            .mobile-bottom-nav,
            .mobile-action-btn,
            .mobile-action-icon,
            .mobile-action-count,
            .mobile-action-label {
                transition: none !important;
                animation: none !important;
            }
            
            .action:hover,
            .nav-side-btn:hover,
            .product-badge:hover,
            .pill:hover,
            .panel button:hover {
                all: unset !important;
                background: inherit !important;
                transform: none !important;
                box-shadow: none !important;
            }
            
            /* Make video fill the stage without borders/margins */
            .video-card {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                z-index: 2;
                overflow: hidden;
                background: #000 !important;
                padding: 0 !important;
                margin: 0 !important;
                display: block !important;
                visibility: visible !important;
                opacity: 1 !important;
            }
            
            .video-card video,
            .video-card iframe {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                object-fit: cover;
                object-position: center;
                z-index: 2;
                margin: 0;
                padding: 0;
                border: none;
                display: block !important;
                visibility: visible !important;
                opacity: 1 !important;
            }
            
            .tabs {
                display: none !important; /* Hide For You/Followed tabs on mobile */
            }
            
            /* Hide legacy mobile UI we are replacing */
            .mobile-topbar,
            .mobile-bottom-nav,
            .mobile-side-actions,
            .mobile-bottom-info { display: none !important; }
            /* Hide navigation buttons on mobile */
            .nav-side-btn { display: none !important; }

            /* New simplified mobile overlays (topbar removed) */
            /* m-bottombar hidden - using mobile-app-nav partial instead */
            .m-bottombar {
                display: none !important;
            }

            .m-buttons {
                position: fixed;
                right: 12px;
                bottom: calc(var(--m-bottom) + 90px);
                display: flex;
                flex-direction: column;
                gap: 16px;
                z-index: 100;
                pointer-events: none;
                align-items: center;
            }
            .m-buttons > * {
                pointer-events: auto;
            }
            
            /* Mobile action button styles */
            .m-action-btn {
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 6px;
                cursor: pointer;
                transition: transform 0.2s ease;
            }
            
            .m-action-btn:active {
                transform: scale(0.9);
            }
            
            .m-action-btn i {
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
                color: var(--accent);
                font-size: 20px;
                transition: all 0.2s ease;
            }
            
            .m-action-btn .count {
                font-size: 13px;
                font-weight: 800;
                color: var(--accent);
                text-shadow: 0 4px 12px rgba(243,185,58,0.5);
                letter-spacing: 0.5px;
            }
            
            .m-action-btn.liked i {
                background: rgba(255, 50, 75, 0.3);
                border-color: rgba(255, 50, 75, 0.8);
                color: #ff324b;
                box-shadow: 0 12px 30px rgba(255,50,75,0.4), 0 0 15px rgba(255,50,75,0.5);
            }
            
            .m-vendor-product {
                position: fixed;
                left: max(12px, var(--safe-left));
                right: 80px;
                bottom: calc(var(--m-bottom) + 16px + var(--safe-bottom));
                z-index: 90;
                display: flex;
                align-items: center;
                justify-content: space-between;
                background: rgba(0,0,0,0.9);
                backdrop-filter: blur(20px);
                border: 1px solid rgba(243, 185, 58, 0.4);
                padding: 10px 14px;
                border-radius: 999px;
                pointer-events: auto;
                color: #fff;
                font-size: 13px;
                box-shadow: 0 12px 30px rgba(0, 0, 0, 0.9), 0 0 15px rgba(243, 185, 58, 0.3);
                max-width: calc(100% - 160px);
            }
            .m-vendor-product .follow {
                padding: 8px 14px;
                border-radius: 999px;
                background: var(--accent);
                color: #000;
                font-weight: 800;
                font-size: 12px;
                cursor: pointer;
                border: none;
                transition: all 0.2s ease;
                box-shadow: 0 4px 12px rgba(243, 185, 58, 0.5);
                white-space: nowrap;
                display: flex;
                align-items: center;
                gap: 6px;
            }
            
            .m-vendor-product .follow:hover {
                background: #fde68a;
                box-shadow: 0 6px 18px rgba(243, 185, 58, 0.7);
                transform: translateY(-1px);
            }
            
            .m-vendor-product .follow.following {
                background: rgba(255, 255, 255, 0.15);
                color: var(--accent);
                border: 1px solid var(--accent);
                box-shadow: none;
            }
            
            .m-vendor-product .follow.following:hover {
                background: rgba(255,255,255,0.2);
                border-color: #fbbf24;
            }
            .m-vendor-product .follow:active {
                transform: scale(0.95);
            }
            .m-vendor-product .vendor-actions { display: flex; gap: 8px; align-items: center; }
            .m-vendor-product .offer-cta {
                padding: 7px 14px;
                border-radius: 999px;
                border: 1px solid rgba(255,255,255,0.4);
                background: transparent;
                color: #fff;
                font-weight: 600;
                font-size: 11px;
                text-transform: uppercase;
                letter-spacing: 0.05em;
                cursor: pointer;
                transition: all 0.2s ease;
            }
            .m-vendor-product .offer-cta:active {
                background: rgba(255,255,255,0.1);
            }

            .phone-shell { pointer-events: auto; transform: none; }
            .phone-shell .video-card { top: 0; bottom: 0; left: 0; right: 0; }
            .phone-shell .video-card video, .phone-shell .video-card iframe { width: 100%; height: 100%; object-fit: cover; }
            .meta { margin-bottom: 0; }

            /* Only video animates when the reel becomes active on mobile */
            .snap-start.is-active .video-card { animation: fadeInUp 0.35s ease-out; }
            /* Only video animates when the reel becomes active on mobile */
            .snap-start.is-active .video-card {
                animation: fadeInUp 0.35s ease-out;
            }
            
            /* Hide all content overlays on mobile - keep only buttons */
            .bottom-overlay,
            .vendor-overlay, 
            .product-overlay,
            .reel-details-section,
            .meta {
                display: none !important;
                visibility: hidden !important;
                opacity: 0 !important;
                pointer-events: none !important;
                background: transparent !important;
                background-image: none !important;
            }
            
            /* Force remove any gradients and pseudo-elements on mobile */
            .video-card::before,
            .video-card::after {
                display: none !important;
                content: none !important;
                background: none !important;
                background-image: none !important;
            }
            
            /* Remove any potential overlay backgrounds */
            * {
                background-image: none !important;
            }
            
            /* Mobile side actions */
            .mobile-side-actions {
                position: absolute;
                right: 8px;
                bottom: 80px; /* Moved up to account for bottom nav bar */
                z-index: 50; /* High z-index to float above full-screen video */
                display: flex !important; /* Force display on mobile */
                flex-direction: column;
                gap: 10px;
            }
            
            /* Mobile topbar */
            .mobile-topbar {
                display: block !important; /* Force display on mobile */
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                z-index: 1000;
                background: rgba(0, 0, 0, 0.9);
                backdrop-filter: blur(20px);
                border-bottom: 1px solid rgba(255, 161, 0, 0.2);
                padding: 8px 16px;
                height: 56px;
            }
            
            .mobile-topbar .mtb-inner {
                display: flex;
                align-items: center;
                height: 100%;
            }
            
            .mobile-topbar .logo-wrap {
                display: flex;
                align-items: center;
                gap: 8px;
                text-decoration: none;
            }
            
            .mobile-topbar .logo-badge {
                position: relative;
                width: 32px;
                height: 32px;
            }
            
            .mobile-topbar .logo-badge img {
                width: 100%;
                height: 100%;
                border-radius: 50%;
            }
            
            .mobile-topbar .logo-text {
                display: flex;
                flex-direction: column;
            }
            
            .mobile-topbar .logo-title {
                color: #fdc700;
                font-weight: 700;
                font-size: 16px;
                line-height: 1;
            }
            
            .mobile-topbar .logo-sub {
                color: rgba(255, 255, 255, 0.6);
                font-size: 10px;
                line-height: 1;
            }
            
            .mobile-topbar .spacer {
                flex: 1;
            }
            
            .mobile-topbar .mtb-btn,
            .mobile-topbar .mtb-avatar {
                width: 36px;
                height: 36px;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                background: rgba(253, 199, 0, 0.1);
                border: 1px solid rgba(253, 199, 0, 0.3);
                color: #fdc700;
                text-decoration: none;
            }
            
            .mobile-topbar .mtb-initial {
                font-weight: 600;
                font-size: 14px;
            }
            
            .mobile-action-btn {
                display: flex;
                flex-direction: column;
                align-items: center;
                cursor: pointer;
                transition: transform 0.2s ease;
            }
            
            .mobile-action-btn:active {
                transform: scale(0.9);
            }
            
            .mobile-action-icon {
                width: 36px;
                height: 36px;
                background: transparent;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                margin-bottom: 4px;
                backdrop-filter: blur(10px);
                border: 2px solid #ffa100;
            }
            
            .mobile-action-icon svg {
                width: 18px;
                height: 18px;
                color: #fdc700;
            }
            
            .mobile-action-icon.liked {
                animation: heartBeat 0.6s ease-in-out;
            }
            
            .mobile-action-count, .mobile-action-label {
                color: #fdc700;
                font-size: 10px;
                font-weight: 600;
                text-align: center;
                text-shadow: 0 1px 3px rgba(0, 0, 0, 0.8);
                line-height: 1.2;
            }
            
            /* Mobile bottom info overlay */
            .mobile-bottom-info {
                position: absolute;
                bottom: 80px; /* Increased to account for bottom nav bar */
                left: 12px;
                right: 80px; /* Leave space for action buttons */
                z-index: 40;
                pointer-events: none; /* Allow tap-through */
                display: block !important; /* Force display on mobile */
            }
            
            .mobile-vendor-info {
                margin-bottom: 6px;
                display: flex;
                align-items: center;
                gap: 8px;
                flex-wrap: wrap;
            }
            
            .mobile-vendor-name {
                color: white;
                font-size: 13px;
                font-weight: 400;
                text-shadow: 0 1px 3px rgba(0, 0, 0, 0.6);
                pointer-events: auto;
            }
            
            .mobile-follow-btn {
                background: linear-gradient(135deg, rgba(253, 199, 0, 0.12) 0%, rgba(253, 199, 0, 0.06) 100%);
                border: 1px solid rgba(253, 199, 0, 0.4);
                color: #fdc700;
                padding: 5px 14px;
                border-radius: 20px;
                font-size: 11px;
                font-weight: 500;
                cursor: pointer;
                transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
                pointer-events: auto;
                text-shadow: 0 1px 2px rgba(0, 0, 0, 0.4);
                box-shadow: 0 2px 8px rgba(253, 199, 0, 0.15);
                backdrop-filter: blur(10px);
                -webkit-backdrop-filter: blur(10px);
            }
            
            .mobile-follow-btn.following {
                background: linear-gradient(135deg, rgba(253, 199, 0, 0.25) 0%, rgba(253, 199, 0, 0.15) 100%);
                border-color: rgba(253, 199, 0, 0.6);
                box-shadow: 0 2px 12px rgba(253, 199, 0, 0.3), inset 0 1px 2px rgba(255, 255, 255, 0.1);
            }
            
            .mobile-follow-btn:active {
                transform: scale(0.94);
                box-shadow: 0 1px 4px rgba(253, 199, 0, 0.2);
            }
            
            .mobile-reel-title {
                color: rgba(255, 255, 255, 0.85);
                font-size: 12px;
                font-weight: 300;
                text-shadow: 0 1px 3px rgba(0, 0, 0, 0.6);
                opacity: 1;
                line-height: 1.4;
                width: 100%;
            }
            
            .mobile-product-info {
                margin-top: 4px;
            }
            
            .mobile-product-name {
                color: rgba(255, 255, 255, 0.9);
                font-size: 12px;
                font-weight: 400;
                text-shadow: 0 1px 3px rgba(0, 0, 0, 0.6);
                margin-bottom: 2px;
            }
            
            .mobile-product-price {
                color: #fdc700;
                font-size: 13px;
                font-weight: 600;
                text-shadow: 0 1px 3px rgba(0, 0, 0, 0.6);
            }
            
            /* Mobile Bottom Navigation */
            .mobile-bottom-nav {
                position: fixed;
                bottom: 0;
                left: 0;
                right: 0;
                background: rgba(0, 0, 0, 0.95);
                backdrop-filter: blur(20px);
                border-top: 1px solid rgba(255, 161, 0, 0.2);
                padding: 8px 0;
                z-index: 1001; /* Higher than video */
                display: flex !important; /* Force display on mobile */
                justify-content: space-around;
                align-items: center;
                height: 60px;
                transition: transform 0.3s ease, opacity 0.3s ease;
            }

            .mobile-bottom-nav.nav-hidden {
                transform: translateY(100%);
                opacity: 0;
                pointer-events: none;
            }
            
            .bottom-nav-item {
                display: flex;
                flex-direction: column;
                align-items: center;
                cursor: pointer;
                transition: all 0.3s ease;
                padding: 4px 8px;
                min-width: 50px;
            }
            
            .bottom-nav-item.active {
                transform: scale(1.1);
            }
            
            .bottom-nav-icon {
                width: 24px;
                height: 24px;
                margin-bottom: 2px;
                color: #fff;
                transition: color 0.3s ease;
            }
            
            .bottom-nav-item.active .bottom-nav-icon {
                color: #ffa100;
            }
            
            .bottom-nav-label {
                font-size: 10px;
                color: #ccc;
                font-weight: 500;
                transition: color 0.3s ease;
            }
            
            .bottom-nav-item.active .bottom-nav-label {
                color: #ffa100;
            }
            
            /* Search Modal */
            .search-modal {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0, 0, 0, 0.9);
                backdrop-filter: blur(10px);
                z-index: 2000;
                display: flex;
                align-items: flex-start;
                justify-content: center;
                padding-top: 60px;
            }
            
            .search-modal-content {
                width: 90%;
                max-width: 500px;
                background: #1a1a1a;
                border-radius: 16px;
                border: 1px solid rgba(255, 161, 0, 0.3);
                overflow: hidden;
                max-height: 70vh;
                display: flex;
                flex-direction: column;
            }
            
            .search-header {
                display: flex;
                align-items: center;
                padding: 16px;
                border-bottom: 1px solid rgba(255, 161, 0, 0.2);
                background: #111;
            }
            
            .search-input {
                flex: 1;
                background: transparent;
                border: none;
                outline: none;
                color: white;
                font-size: 16px;
                padding: 8px 0;
            }
            
            .search-input::placeholder {
                color: #888;
            }
            
            .search-close {
                background: transparent;
                border: none;
                color: #ffa100;
                font-size: 20px;
                cursor: pointer;
                padding: 4px 8px;
                margin-left: 12px;
            }
            
            .search-results {
                flex: 1;
                overflow-y: auto;
                padding: 16px;
                max-height: 400px;
            }
            
            .suggestion-category {
                margin-bottom: 20px;
            }
            
            .suggestion-category h4 {
                color: #ffa100;
                font-size: 14px;
                font-weight: 600;
                margin-bottom: 8px;
                text-transform: uppercase;
                letter-spacing: 0.5px;
            }
            
            .suggestion-items {
                display: flex;
                flex-direction: column;
                gap: 4px;
            }
            
            .suggestion-item {
                padding: 12px 16px;
                background: rgba(255, 161, 0, 0.1);
                border: 1px solid rgba(255, 161, 0, 0.2);
                border-radius: 8px;
                color: white;
                cursor: pointer;
                transition: all 0.3s ease;
                font-size: 14px;
            }
            
            .suggestion-item:hover {
                background: rgba(255, 161, 0, 0.2);
                border-color: #ffa100;
                transform: translateX(4px);
            }
            
            .search-loading, .no-results, .search-error {
                text-align: center;
                padding: 40px 20px;
                color: #888;
                font-size: 14px;
            }
            
            .search-loading {
                color: #ffa100;
            }
            
            .search-error {
                color: #ff6b6b;
            }
            
            /* Mobile More Options Menu */
            .mobile-more-menu {
                position: fixed;
                bottom: 0;
                left: 0;
                right: 0;
                background: #000000;
                border-radius: 20px 20px 0 0;
                padding: 20px 16px 28px;
                z-index: 1002;
                transform: translateY(100%);
                transition: transform 0.35s cubic-bezier(0.25, 0.46, 0.45, 0.94);
                box-shadow: 0 -8px 32px rgba(0, 0, 0, 0.8);
                border-top: 1px solid rgba(253, 199, 0, 0.12);
                max-height: 50vh;
            }
            
            .mobile-more-menu.active {
                transform: translateY(0);
            }
            
            .mobile-more-menu::before {
                content: "";
                position: absolute;
                top: 8px;
                left: 50%;
                transform: translateX(-50%);
                width: 36px;
                height: 4px;
                background: rgba(253, 199, 0, 0.25);
                border-radius: 2px;
            }
            
            .more-menu-header {
                display: flex;
                align-items: center;
                justify-content: space-between;
                margin-bottom: 18px;
                padding-bottom: 12px;
                border-bottom: 1px solid rgba(255, 255, 255, 0.06);
            }
            
            .more-menu-title {
                color: #fdc700;
                font-size: 15px;
                font-weight: 600;
                letter-spacing: -0.2px;
            }
            
            .more-menu-close {
                width: 28px;
                height: 28px;
                background: transparent;
                border: 1px solid rgba(253, 199, 0, 0.2);
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                cursor: pointer;
                transition: all 0.2s ease;
            }
            
            .more-menu-close:active {
                background: rgba(253, 199, 0, 0.08);
                border-color: rgba(253, 199, 0, 0.3);
                transform: scale(0.94);
            }
            
            .more-menu-close svg {
                width: 14px;
                height: 14px;
                color: rgba(253, 199, 0, 0.7);
                stroke-width: 2;
            }
            
            .more-menu-options {
                display: flex;
                flex-direction: column;
                gap: 8px;
            }
            
            .more-option-btn {
                display: flex;
                align-items: center;
                gap: 14px;
                padding: 14px 16px;
                background: rgba(255, 255, 255, 0.03);
                border: 1px solid rgba(255, 255, 255, 0.08);
                border-radius: 14px;
                cursor: pointer;
                transition: all 0.2s ease;
            }
            
            .more-option-btn:active {
                transform: scale(0.98);
                background: rgba(255, 255, 255, 0.06);
                border-color: rgba(253, 199, 0, 0.15);
            }
            
            .more-option-icon {
                width: 42px;
                height: 42px;
                background: rgba(253, 199, 0, 0.06);
                border: 1px solid rgba(253, 199, 0, 0.15);
                border-radius: 12px;
                display: flex;
                align-items: center;
                justify-content: center;
                flex-shrink: 0;
            }
            
            .more-option-icon svg {
                width: 20px;
                height: 20px;
                color: #fdc700;
            }
            
            .more-option-text {
                flex: 1;
            }
            
            .more-option-label {
                color: #ffffff;
                font-size: 15px;
                font-weight: 500;
                margin-bottom: 2px;
                letter-spacing: -0.2px;
            }
            
            .more-option-desc {
                color: rgba(255, 255, 255, 0.4);
                font-size: 12px;
                font-weight: 400;
                line-height: 1.3;
            }
            
            /* Backdrop for more menu */
            .more-menu-backdrop {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0, 0, 0, 0.6);
                backdrop-filter: blur(4px);
                -webkit-backdrop-filter: blur(4px);
                z-index: 1001;
                opacity: 0;
                visibility: hidden;
                transition: all 0.3s ease;
            }
            
            .more-menu-backdrop.active {
                opacity: 1;
                visibility: visible;
            }
        }
        
        /* Hide mobile actions on desktop */
        @media (min-width: 769px) {
            .mobile-side-actions {
                display: none;
            }
            .mobile-bottom-nav {
                display: none;
            }
            .mobile-more-menu {
                display: none;
            }
            .more-menu-backdrop {
                display: none;
            }
        }
        
        /* TABLET VIEW */
        @media (min-width: 769px) and (max-width: 1024px) {
            .actions {
                display: none;
            }
            .stage {
                grid-template-columns: 1fr 360px;
                grid-template-areas: "phone comments";
            }
        }

        .action {
            width: 44px;
            height: 44px;
            border-radius: 22px;
            border: 2px solid #333;
            color: var(--accent);
            background: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(10px);
            display: grid;
            place-items: center;
            position: relative;
            cursor: pointer;
            transition: none;
            font-size: 18px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            animation: none;
        }
        /* remove stagger animations */

        .action:hover {
            background: rgba(0, 0, 0, 0.8);
            color: var(--accent);
            transform: none; /* no hover animation */
            border-color: #333;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
        }
        .action:hover svg { filter: drop-shadow(0 0 8px currentColor); }
        .action:active { transform: scale(0.95); transition: all 0.1s ease; }
        .action.liked { 
            background: rgba(0, 0, 0, 0.8); /* keep original look when liked */
            color: var(--accent);
            border-color: #333;
        }
        .action.saved { background: var(--accent); color: #000; border-color: var(--accent); }
        .action.muted { background: rgba(255, 68, 68, 0.8); border-color: #ff4444; color: #fff; }

        .action .label {
            position: absolute;
            left: 75px;
            white-space: nowrap;
            top: 50%;
            transform: translateY(-50%);
            color: var(--accent);
            font-size: 13px;
            font-weight: 700;
            background: rgba(0, 0, 0, 0.9);
            padding: 8px 12px;
            border-radius: 20px;
            border: 1px solid #333;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            z-index: 10;
            backdrop-filter: blur(10px);
        }
        .action:hover .label { opacity: 1; visibility: visible; }

        .action .count {
            position: absolute;
            top: -6px;
            right: -6px;
            background: #ff4444;
            color: #fff;
            font-size: 11px;
            font-weight: 700;
            padding: 4px 8px;
            border-radius: 12px;
            min-width: 20px;
            text-align: center;
            border: 2px solid #000;
        }

        /* Center Phone Preview */
        .phone {
            grid-area: phone;
            display: grid;
            place-items: center;
            position: relative;
            overflow: hidden;
        }
        
        .phone:hover,
        .phone *:hover {
            transform: none !important;
            transition: none !important;
            animation: none !important;
        }

        /* Navigation buttons beside phone */
        .nav-side-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 38px;
            height: 38px;
            border-radius: 19px;
            background: rgba(0, 0, 0, 0.8);
            border: 2px solid #333;
            color: var(--accent);
            display: grid;
            place-items: center;
            cursor: pointer;
            transition: none !important; /* disable animations */
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            z-index: 10;
            animation: none !important;
            will-change: auto;
            outline: 0 !important;
        }
        /* Remove all hover/active visual changes (keep completely static) */
        .nav-side-btn:hover,
        .nav-side-btn:active,
        .nav-side-btn:focus {
            background: var(--accent);
            color: #000;
            transform: translateY(-50%) !important;
            border-color: var(--accent);
            box-shadow: 0 0 0 2px rgba(0,0,0,0.6);
            transition: none !important;
            animation: none !important;
        }
        .nav-prev { left: 100px; }
        .nav-next { right: 100px; }
        .phone-shell .nav-side-btn { pointer-events: auto; }

        .phone-shell {
            /* Responsive shell that matches the video's aspect ratio */
            aspect-ratio: var(--media-aspect, 9/16);
            height: min(80dvh, 860px);
            max-height: 100%;
            width: auto;
            max-width: 100%;
            background: #000;
            border: 3px solid #333;
            border-radius: 42px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.6), 0 10px 20px rgba(0, 0, 0, 0.4), inset 0 1px 2px rgba(255, 255, 255, 0.1);
            pointer-events: none;
        }
        .phone-shell::before {
            content: "";
            position: absolute;
            top: 8px;
            left: 50%;
            transform: translateX(-50%);
            width: 40%;
            height: 16px;
            background: #0a0a0a;
            border-radius: 0 0 12px 12px;
            z-index: 10;
        }

        .tabs {
            position: absolute;
            top: 44px;
            left: 12px;
            right: 12px;
            display: flex;
            gap: 8px;
            z-index: 5;
        }
        .tab {
            flex: 0 0 auto;
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 12px;
            color: #ddd;
            background: #111;
            border: 1px solid #2a2a2a;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .tab.is-active { background: var(--accent); color: #000; border-color: transparent; }

        .video-card { 
            position: absolute; 
            inset: 0; 
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            background: #000;
            pointer-events: auto;
        }
        /* Only video animates when the reel becomes active */
        .snap-start.is-active .video-card {
            animation: fadeInUp 0.35s ease-out;
        }
        
        .video-card video,
        .video-card iframe {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            max-width: 100%;
            max-height: 100%;
            object-fit: cover;
            object-position: center;
            transition: none !important;
            transform: none !important;
        }
        
        .video-card:hover,
        .video-card video:hover,
        .video-card iframe:hover {
            transform: none !important;
            transition: none !important;
            animation: none !important;
        }
        
        .meta {
            font-size: 12px;
            background: rgba(0, 0, 0, 0.7);
            padding: 12px 14px;
            border-radius: 12px;
            border: 2px solid rgba(253, 199, 0, 0.3);
            backdrop-filter: blur(8px);
            color: var(--ink);
            margin-top: 8px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.5);
        }
        .meta .title { 
            font-weight: 600; 
            font-size: 14px;
            margin-bottom: 4px;
        }
        .meta .by { 
            color: var(--accent); 
            font-weight: 500;
            font-size: 13px;
            margin-bottom: 6px;
        }
        .meta .product-info { 
            margin-top: 8px; 
            padding: 8px 0;
            border-top: 1px solid rgba(253, 199, 0, 0.2);
        }
        .meta .product-name { 
            font-weight: 600; 
            color: var(--accent); 
            font-size: 15px;
            text-shadow: 0 1px 3px rgba(0, 0, 0, 0.5);
        }
        .meta .product-price { 
            color: #4ade80; 
            font-weight: 700; 
            font-size: 16px; 
            margin-top: 4px;
            text-shadow: 0 1px 3px rgba(0, 0, 0, 0.5);
        }
        .meta .debug-info {
            color: #ff6b6b; 
            font-style: italic;
            font-size: 11px;
        }





        .vendor-overlay {
            margin-bottom: 12px;
        }

        .vendor-title {
            color: white;
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 4px;
            text-shadow: 0 1px 3px rgba(0, 0, 0, 0.8);
        }

        .vendor-handle {
            color: white;
            font-size: 14px;
            opacity: 0.9;
            text-shadow: 0 1px 3px rgba(0, 0, 0, 0.8);
        }

        .product-overlay {
            cursor: pointer;
        }

        .product-badge {
            display: flex;
            align-items: center;
            gap: 10px;
            background: rgba(255, 255, 255, 0.9);
            padding: 12px 16px;
            border-radius: 25px;
            max-width: fit-content;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            transition: all 0.3s ease;
        }

        .product-badge:hover {
            background: rgba(255, 255, 255, 1);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        }

        .product-badge svg {
            width: 16px;
            height: 16px;
            color: #333;
            flex-shrink: 0;
        }

        .product-details {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .product-name {
            color: #333;
            font-size: 14px;
            font-weight: 600;
        }

        .product-price {
            color: #4ade80;
            font-size: 14px;
            font-weight: 700;
        }
        .meta .row { display: flex; align-items: center; gap: 8px; margin-top: 6px; }
        .pill { padding: 4px 10px; border-radius: 999px; border: 1px solid #333; background: #111; font-size: 11px; cursor: pointer; transition: all 0.2s ease; }
        .pill:hover { background: var(--accent); color: #000; }



        /* Right Comments Panel */
        .comments {
            grid-area: comments;
            display: flex;
            flex-direction: column;
            gap: 0;
            animation: none;
            height: 100%;
            max-height: 100%;
            overflow: hidden;
            margin: 0;
            padding: 0;
            align-items: stretch; /* ensure child fills full height */
        }
        .panel {
            background: #000000;
            border: 2px solid #2a2a2a;
            border-radius: 16px; /* show both top and bottom edges */
            overflow: hidden;
            display: flex;
            flex-direction: column;
            flex: 1 1 auto;
            height: 100%;
            max-height: 100%; /* Fill parent to push input to bottom */
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(10px);
            margin: 0 0 12px 0; /* add small bottom spacing to reveal bottom edge */
            padding-bottom: 0; /* no internal bottom spacing */
            border-bottom: 2px solid #2a2a2a; /* keep visible bottom edge */
        }
        .panel .head { display: flex; align-items: center; justify-content: space-between; padding: 10px 12px; background: #000000; border-bottom: 1px solid #1d1d1d; font-weight: 600; font-size: 13px; color: var(--ink); flex-shrink: 0; }
        .panel .list { 
            padding: 4px 0; 
            overflow-y: auto; 
            overflow-x: hidden;
            flex: 1 1 auto; /* fill remaining space */
            max-height: none; /* rely on flex height only */
            scrollbar-width: thin;
            scrollbar-color: #fdc700 rgba(253, 199, 0, 0.1);
        }
        
        /* Custom scrollbar for PC comments */
        .panel .list::-webkit-scrollbar {
            width: 6px;
        }
        
        .panel .list::-webkit-scrollbar-track {
            background: rgba(253, 199, 0, 0.1);
            border-radius: 3px;
        }
        
        .panel .list::-webkit-scrollbar-thumb {
            background: #fdc700;
            border-radius: 3px;
            box-shadow: 0 0 5px rgba(253, 199, 0, 0.3);
        }
        
        .panel .list::-webkit-scrollbar-thumb:hover {
            background: #e6b400;
        }
        
        .comment { 
            padding: 8px 12px; 
            border-bottom: 1px solid #1c1c1c; 
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        .comment:last-child { border-bottom: none; }
        .comment .comment-meta {
            display: flex;
            align-items: center;
            gap: 8px;
            width: 100%;
        }
        .comment .name { font-weight: 600; font-size: 12px; color: var(--accent); }
        .comment .text { color: #e0e0e0; margin-top: 0; line-height: 1.35; font-size: 12px; }
        .comment .time { color: var(--muted); font-size: 11px; margin: 0 0 0 auto; }
        
        .panel .input { 
            border-top: 1px solid #1d1d1d; 
            padding: 10px; 
            display: flex; 
            gap: 8px; 
            background: #0e0e0e; 
            flex-shrink: 0; /* Prevent input area from shrinking */
            position: relative; /* Keep at bottom */
        }
        .panel input[type="text"] { flex: 1; background: #000; color: #fff; border: 1px solid #2c2c2c; padding: 8px 10px; border-radius: 8px; outline: none; transition: border-color 0.2s ease; }
        .panel input[type="text"]:focus { border-color: var(--accent); }
        .panel button:not(.comments-close) { background: #222; color: #ddd; border: 1px solid #2d2d2d; padding: 8px 12px; border-radius: 8px; cursor: pointer; transition: all 0.2s ease; font-size: 12px; font-weight: 600; }
        .panel button:not(.comments-close):hover { background: var(--accent); color: #000; border-color: var(--accent); transform: translateY(-2px); box-shadow: 0 4px 15px rgba(253, 199, 0, 0.3); }
        .panel button:not(.comments-close):active { transform: translateY(0); transition: all 0.1s ease; }

        /* Simple Reel Details Section */
        .reel-details-section {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-bottom: 12px;
        }

        .info-panel {
            background: #1a1a1a;
            border: 1px solid #333;
            border-radius: 6px;
            padding: 8px 10px;
        }

        .panel-header {
            display: flex;
            align-items: center;
            gap: 6px;
            color: var(--accent);
            font-weight: 500;
            font-size: 11px;
            text-transform: uppercase;
            margin-bottom: 4px;
        }

        .panel-content {
            padding: 0;
        }

        .vendor-name-display {
            color: var(--ink);
            font-weight: 600;
            font-size: 13px;
        }

        .business-name {
            color: var(--muted);
            font-size: 11px;
            margin-top: 2px;
        }

        .product-name-display {
            color: var(--ink);
            font-weight: 600;
            font-size: 13px;
            margin-bottom: 3px;
        }

        .product-price-display {
            color: #4ade80;
            font-weight: 700;
            font-size: 14px;
        }

        /* Responsive Breakpoints */
        @media (max-width: 1200px) {
            .stage { 
                grid-template-columns: 50px 1fr 320px; 
                gap: 16px; 
                width: min(1000px, 95vw);
            }
            .action { width: 38px; height: 38px; font-size: 16px; }
        }

        @media (max-width: 1024px) {
            .stage {
                grid-template-columns: 1fr;
                grid-template-rows: auto auto 1fr;
                grid-template-areas: "phone" "left" "comments";
                height: 95dvh;
                width: 100%;
                padding: 0;
            }
            .actions { 
                flex-direction: row; 
                justify-content: space-evenly; 
                padding: 10px 0;
                order: 2;
                grid-area: left;
                width: 100%;
            }
            .action .label { display: none; }
            .phone { 
                padding: 0; 
                position: relative;
            }
            .phone-shell { border-radius: 0; border-left: none; border-right: none; width: 100%; height: 100%; aspect-ratio: auto; }
            .comments { margin-top: 0; }
            .panel { border-radius: 0; }
            .nav-side-btn {
                width: 34px;
                height: 34px;
                border-radius: 17px;
            }
            .nav-prev { left: 5px; }
            .nav-next { right: 5px; }

        }

        @media (max-width: 768px) {
            body.reels-page { 
                overflow: auto; 
                padding-bottom: 60px; /* Account for bottom navigation */
            }
            #reels-root { 
                position: relative; 
                height: auto; 
                min-height: calc(100vh - 60px); /* Account for bottom navigation */
            }
            .stage {
                grid-template-columns: 1fr;
                grid-template-rows: calc(65dvh - 60px) auto auto;
                grid-template-areas: "phone" "left" "comments";
                gap: 0;
                height: auto;
            }
            .phone { position: relative; }
            .phone-shell { border-radius: 0; }
            .actions { background: #000; padding: 12px 0; }
            .action { width: 36px; height: 36px; font-size: 14px; }
            .nav-side-btn {
                width: 30px;
                height: 30px;
                border-radius: 15px;
            }
            .nav-prev { left: 2px; }
            .nav-next { right: 2px; }

        }
    </style>
    <meta name="reels-api" content="/api/public/reels">
</head>
@php
    $reelsCurrentUser = auth()->check() ? auth()->user()->only(['id','name','email']) : null;
@endphp
@php
    // Safe fallbacks for header variables (prevent undefined variable errors)
    $activeCategoryName = $activeCategoryName ?? ($category->name ?? 'Browse');
    $activeCategorySlug = $activeCategorySlug ?? \Illuminate\Support\Str::slug($activeCategoryName, '-');
    $cartCount = isset($cartCount) ? (int) $cartCount : (int) (session('cart_count') ?? 0);
@endphp
<body class="bg-black reels-page">

<!-- Desktop header via shared partial -->
@include('partials.site-header')
{{-- Unified mobile app navigation (only on mobile) --}}
@include('partials.mobile-app-nav')
    <div id="reels-root"
        data-auth="{{ auth()->check() ? 'true' : 'false' }}"
        data-user='@json($reelsCurrentUser)'>
        <div id="loader" class="flex items-center justify-center h-full">
            <div class="animate-spin rounded-full h-16 w-16 border-4 border-yellow-500 border-t-transparent"></div>
        </div>
        <div id="empty" class="hidden h-full w-full flex items-center justify-center text-white">
            <div class="text-center">
                <svg class="w-24 h-24 mx-auto mb-4" style="color: #fdc700;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                </svg>
                <h3 class="text-xl font-semibold mb-2" style="color: #fdc700;">No Reels Yet</h3>
                <p style="color: #fdc700; opacity: 0.7;">Check back later for amazing content!</p>
            </div>
        </div>
    </div>

    

    <script>
    (function() {
        // iOS/Android full height fix
        function setAppHeightVar() {
            const vv = window.visualViewport;
            const h = vv ? vv.height : window.innerHeight;
            document.documentElement.style.setProperty('--app-height', `${Math.floor(h)}px`);
        }
        setAppHeightVar();
        window.addEventListener('resize', setAppHeightVar);
        window.addEventListener('orientationchange', setAppHeightVar);
        if (window.visualViewport) window.visualViewport.addEventListener('resize', setAppHeightVar);

        const apiUrl = document.querySelector('meta[name="reels-api"]').getAttribute('content');
        const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const root = document.getElementById('reels-root');
        const reelsBody = document.body?.classList?.contains('reels-page') ? document.body : null;
        
        // Removed legacy mobile nav/search handlers
        const loader = document.getElementById('loader');
        const emptyState = document.getElementById('empty');
        const isAuthenticated = {{ auth()->check() ? 'true' : 'false' }};
        const currentUser = @json(auth()->check() ? auth()->user()->only(['id', 'name', 'email']) : null);

        let reels = [];
        let currentIndex = 0;
        let scroller = null;
        let currentVolume = 0.7;
        let isMuted = true; // Start muted for autoplay to work
        let hasUserInteracted = false; // Track if user has interacted
        let isSnapAnimating = false; // Prevent multiple snap requests
        let wheelDeltaBuffer = 0;
        let wheelResetTimer = null;
        const viewed = new Set();
        const viewTimers = new Map();

        // Scale video/iframe to cover container without letterboxing
        function scaleVideoToFit(media, container) {
            if (!media || !container) return;
            
            const containerWidth = container.clientWidth;
            const containerHeight = container.clientHeight;
            
            if (!containerWidth || !containerHeight) {
                // Retry after container is sized
                setTimeout(() => scaleVideoToFit(media, container), 200);
                return;
            }
            
            const containerRatio = containerWidth / containerHeight;
            
            let mediaRatio;
            if (media.tagName === 'VIDEO') {
                mediaRatio = media.videoWidth / media.videoHeight;
                
                if (!mediaRatio || mediaRatio === 0) {
                    // Video metadata not loaded yet, retry
                    setTimeout(() => scaleVideoToFit(media, container), 200);
                    return;
                }
            } else if (media.tagName === 'IFRAME') {
                // For iframes, assume 16:9 ratio (common for YouTube/embeds)
                mediaRatio = 16 / 9;
            }
            
            // Apply absolute positioning
            media.style.position = 'absolute';
            media.style.top = '50%';
            media.style.left = '50%';
            media.style.transform = 'translate(-50%, -50%)';
            media.style.objectFit = 'cover';
            media.style.objectPosition = 'center';
            
            // Scale to cover the container perfectly
            if (mediaRatio > containerRatio) {
                // Video is wider than container - fit height, overflow width
                media.style.height = '100%';
                media.style.width = `${(containerHeight * mediaRatio)}px`;
            } else {
                // Video is taller than container - fit width, overflow height
                media.style.width = '100%';
                media.style.height = `${(containerWidth / mediaRatio)}px`;
            }
        }

        // Enable sound after first user interaction (touch or click anywhere)
        function enableSoundOnInteraction() {
            if (!hasUserInteracted) {
                hasUserInteracted = true;
                isMuted = false;
                updateVolume();
                console.log('Sound enabled after user interaction');
            }
        }
        
        // Listen for any interaction to enable sound
        document.addEventListener('touchstart', enableSoundOnInteraction, { once: true, passive: true });
        document.addEventListener('click', enableSoundOnInteraction, { once: true, passive: true });

        // Mobile-first helper: normalize media paths (CRITICAL FIX for black screens)
        function normalizeMediaPath(path) {
            if (!path) return null;
            const p = String(path).trim();
            if (!p) return null;

            // already absolute
            if (p.startsWith('http://') || p.startsWith('https://')) return p;
            if (p.startsWith('blob:') || p.startsWith('data:')) return p;

            // clean leading slashes
            const clean = p.replace(/^\/+/, '');

            // if already "storage/.."
            if (clean.startsWith('storage/')) return `/${clean}`;

            // if already "public/storage/.."
            if (clean.startsWith('public/storage/')) return `/${clean.replace(/^public\//, '')}`;

            // typical Laravel disk: /storage/...
            return `/storage/${clean}`;
        }

        // Mobile-first helper: resolve video source
        function resolveReelVideoSrc(reel) {
            let src = reel?.video_url || reel?.video || reel?.media_url || reel?.video_path || reel?.videoPath || reel?.path || reel?.url || reel?.file_url || reel?.file || reel?.videoFile || '';
            src = (typeof src === 'string') ? src.trim() : (src ? String(src).trim() : '');
            const normalized = normalizeMediaPath(src);
            return normalized || src || '';
        }

        // Mobile-first helper: get vendor info
        function getVendorName(vendor) {
            if (!vendor) return 'Vendor';
            return vendor.business_name || vendor.name || vendor?.user?.name || vendor.contact_name || vendor.email || 'Vendor';
        }

        function getVendorLogo(vendor) {
            if (!vendor) return null;
            const logo = vendor.logo_url || vendor.logo;
            return normalizeMediaPath(logo);
        }

        function resolveVendorSource(reel) {
            if (!reel) return null;
            return reel.vendor_profile || reel.vendorProfile || reel.vendor || reel.product?.vendor || null;
        }

        function videoTypeOf(url, declaredType) {
            const type = (declaredType || '').toLowerCase();
            if (["youtube","tiktok","instagram","gdrive"].includes(type)) return type;
            if (!url) return 'local';
            if (url.includes('youtube.com') || url.includes('youtu.be')) return 'youtube';
            if (url.includes('tiktok.com')) return 'tiktok';
            if (url.includes('instagram.com')) return 'instagram';
            if (url.includes('drive.google.com')) return 'gdrive';
            return 'local';
        }

        function embedUrl(rawUrl, type) {
            if (!rawUrl) return null;
            try {
                if (type === 'youtube') {
                    const patterns = [/youtu\.be\/([\w-]{6,})/i, /v=([\w-]{6,})/i, /\/embed\/([\w-]{6,})/i, /\/shorts\/([\w-]{6,})/i];
                    let id = null; for (const p of patterns) { const m = rawUrl.match(p); if (m) { id = m[1]; break; } }
                    if (!id) return null;
                    const u = new URL(`https://www.youtube.com/embed/${id}`);
                    u.searchParams.set('autoplay','1'); u.searchParams.set('mute','1'); u.searchParams.set('controls','0');
                    u.searchParams.set('modestbranding','1'); u.searchParams.set('rel','0'); u.searchParams.set('loop','1');
                    u.searchParams.set('playsinline','1'); u.searchParams.set('enablejsapi','1'); u.searchParams.set('showinfo','0');
                    u.searchParams.set('fs','0'); u.searchParams.set('iv_load_policy','3'); u.searchParams.set('cc_load_policy','0');
                    u.searchParams.set('disablekb','1'); u.searchParams.set('playlist', id);
                    return u.toString();
                }
                if (type === 'tiktok') {
                    const m = rawUrl.match(/\/video\/(\d+)/); const id = m ? m[1] : null; if (!id) return null;
                    return `https://www.tiktok.com/embed/v2/video/${id}`;
                }
                if (type === 'instagram') {
                    const patterns = [/instagram\.com\/reel\/([A-Za-z0-9_-]+)/, /instagram\.com\/p\/([A-Za-z0-9_-]+)/, /instagram\.com\/reels\/([A-Za-z0-9_-]+)/];
                    let id = null; for (const p of patterns) { const m = rawUrl.match(p); if (m) { id = m[1]; break; } }
                    if (!id) return null; return `https://www.instagram.com/p/${id}/embed`;
                }
            } catch (e) { console.warn('embed parse error', e); }
            return null;
        }

        function h(tag, attrs = {}, children = []) {
            const el = document.createElement(tag);
            for (const [k,v] of Object.entries(attrs)) {
                if (k === 'class') el.className = v;
                else if (k === 'text') el.textContent = v;
                else if (k.startsWith('on') && typeof v === 'function') el.addEventListener(k.slice(2), v, { passive: true });
                else if (v !== null && v !== undefined) el.setAttribute(k, v);
            }
            for (const c of [].concat(children)) { if (c) el.appendChild(c); }
            return el;
        }

        function getOfferTarget(reel) {
            const offer = reel.offer;
            if (!offer) return null;
            const ticketId = offer.ticket?.id || offer.ticket_id;
            if (ticketId) {
                return `/tickets/${ticketId}`;
            }
            const productId = offer.product?.id || offer.product_id || reel.product?.id;
            if (productId) {
                return `/product/${productId}`;
            }
            return null;
        }

        function getOfferCtaLabel(reel) {
            const label = (reel.offer?.cta_label || '').trim();
            return label || 'View offer';
        }

        function formatCount(n) {
            n = Number(n || 0);
            if (n >= 1e9) return (n/1e9).toFixed(1)+'B';
            if (n >= 1e6) return (n/1e6).toFixed(1)+'M';
            if (n >= 1e3) return (n/1e3).toFixed(1)+'K';
            return String(n);
        }

        function formatDateLabel(input) {
            const date = input instanceof Date ? input : new Date(input);
            if (Number.isNaN(date.getTime())) return '';
            return date.toLocaleDateString(undefined, { month: 'short', day: 'numeric', year: 'numeric' });
        }

        function setMobileNavHidden(hidden) { /* legacy no-op */ }

        // Mobile comments functionality
        function isMobileView() {
            return window.innerWidth <= 768;
        }

        function showMobileComments(context) {
            if (!isMobileView()) return;
            
            let commentsSection = null;
            if (context) {
                const stageEl = context.classList?.contains('stage') ? context : context.closest?.('.stage');
                commentsSection = stageEl?.querySelector('.comments');
            }

            if (!commentsSection) {
                commentsSection = document.querySelector('.snap-start.is-active .comments') || document.querySelector('.comments');
            }
            if (!commentsSection) return;
            
            // Add mobile active class to show as overlay
            commentsSection.classList.add('mobile-active');
            
            // Prevent body scroll
            if (reelsBody) {
                reelsBody.style.overflow = 'hidden';
                reelsBody.classList.add('comments-open');
            }
            setMobileNavHidden(true);
        }

        function hideMobileComments() {
            const commentsSection = document.querySelector('.comments.mobile-active');
            if (commentsSection) {
                commentsSection.classList.remove('mobile-active');
                if (reelsBody) {
                    reelsBody.style.overflow = '';
                    reelsBody.classList.remove('comments-open');
                }
            }
            setMobileNavHidden(false);
        }

        // Close mobile comments when clicking outside
        document.addEventListener('click', (e) => {
            if (!isMobileView()) return;
            
            const commentsSection = document.querySelector('.comments.mobile-active');
            if (commentsSection && !commentsSection.contains(e.target)) {
                // Only close if clicking outside the comments panel
                const panel = commentsSection.querySelector('.panel');
                if (panel && !panel.contains(e.target)) {
                    hideMobileComments();
                }
            }
        });

        function showToast(message) {
            const toast = h('div', {
                class: 'fixed top-20 left-1/2 transform -translate-x-1/2 px-6 py-3 rounded-full font-semibold text-center z-50 transition-opacity',
                style: 'background-color: var(--accent); color: #000;',
                text: message
            });
            (reelsBody || document.body).appendChild(toast);
            
            setTimeout(() => {
                toast.style.opacity = '0';
                setTimeout(() => toast.remove(), 300);
            }, 2000);
        }

        async function requestConfirm(message) {
            if (window.ReelsConfirm) {
                return window.ReelsConfirm(message);
            }
            return false;
        }

        // Removed legacy 'more menu' implementation

        function updateVolume() {
            const items = scroller ? scroller.children : [];
            for (let i = 0; i < items.length; i++) {
                const media = items[i].querySelector('video');
                if (media) {
                    media.volume = isMuted ? 0 : currentVolume;
                    media.muted = isMuted;
                }
            }
        }

        function navigateToReel(direction) {
            if (!scroller || reels.length === 0) return;
            const newIndex = Math.max(0, Math.min(currentIndex + direction, reels.length - 1));
            if (newIndex === currentIndex || isSnapAnimating) return;
            const target = scroller.children[newIndex];
            if (!target) return;
            isSnapAnimating = true;
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            setTimeout(() => { isSnapAnimating = false; }, 450);
        }

        function handleWheelSnap(e) {
            if (!scroller || reels.length === 0) return;
            if (Math.abs(e.deltaX) > Math.abs(e.deltaY)) return;
            e.preventDefault();
            wheelDeltaBuffer += e.deltaY;
            const threshold = 45;
            if (Math.abs(wheelDeltaBuffer) > threshold) {
                navigateToReel(wheelDeltaBuffer > 0 ? 1 : -1);
                wheelDeltaBuffer = 0;
            }
            clearTimeout(wheelResetTimer);
            wheelResetTimer = setTimeout(() => { wheelDeltaBuffer = 0; }, 120);
        }

        // Mobile-first helper: normalize media paths
        function normalizeMediaPath(path) {
            if (!path) return null;
            const p = String(path).trim();
            if (!p) return null;

            if (p.startsWith('http://') || p.startsWith('https://')) return p;
            if (p.startsWith('blob:') || p.startsWith('data:')) return p;

            const clean = p.replace(/^\/+/, '');
            if (clean.startsWith('storage/')) return `/${clean}`;
            if (clean.startsWith('public/storage/')) return `/${clean.replace(/^public\//, '')}`;

            return `/storage/${clean}`;
        }

        // Mobile-first helper: resolve video source
        function resolveReelVideoSrc(reel) {
            let src = reel?.video_url || reel?.video || reel?.media_url || reel?.video_path || reel?.videoPath || reel?.path || reel?.url || reel?.file_url || reel?.file || reel?.videoFile || '';
            src = (typeof src === 'string') ? src.trim() : (src ? String(src).trim() : '');
            const normalized = normalizeMediaPath(src);
            return normalized || src || '';
        }

        // Mobile-first helper: get vendor info
        function getVendorName(vendor) {
            if (!vendor) return 'Vendor';
            return vendor.business_name || vendor.name || vendor?.user?.name || vendor.contact_name || vendor.email || 'Vendor';
        }

        function getVendorLogo(vendor) {
            if (!vendor) return null;
            const logo = vendor.logo_url || vendor.logo;
            return normalizeMediaPath(logo);
        }

        function resolveVendorSource(reel) {
            if (!reel) return null;
            return reel.vendor_profile || reel.vendorProfile || reel.vendor || reel.product?.vendor || null;
        }

        function buildReelItem(reel, index) {
            const stage = h('div', { class: 'stage', role: 'application', 'aria-label': 'Video page wireframe' });

            const actions = h('nav', { class: 'actions', 'aria-label': 'Actions' });

            const likeAction = h('div', { class: 'action', 'aria-label': 'Like' });
            likeAction.innerHTML = `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width: 18px; height: 18px;"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>`;
            if (reel.likes_count > 0) {
                likeAction.appendChild(h('span', { class: 'count', text: formatCount(reel.likes_count) }));
            }
            // Set initial liked state
            if (reel.is_liked_by_user) {
                likeAction.classList.add('liked');
            }
            likeAction.appendChild(h('span', { class: 'label', text: 'Like' }));
            likeAction.addEventListener('click', async (e) => {
                e.stopPropagation();
                if (!isAuthenticated) { if (await requestConfirm('You need to login to like reels. Go to login page?')) { window.location.href = '/login'; } return; }
                const wasLiked = likeAction.classList.toggle('liked');
                if (!wasLiked) { likeAction.style.animation = 'heartBeat 0.6s ease-in-out'; setTimeout(() => { likeAction.style.animation = ''; }, 600); }
                let countEl = likeAction.querySelector('.count');
                const currentCount = parseInt(countEl?.textContent?.replace(/[KMB]/g, '') || '0') || reel.likes_count || 0;
                const newCount = wasLiked ? Math.max(0, currentCount - 1) : currentCount + 1;
                if (!countEl && newCount > 0) { countEl = h('span', { class: 'count' }); likeAction.appendChild(countEl); }
                if (countEl) { countEl.textContent = formatCount(newCount); }
                try {
                    const res = await fetch(`/api/public/reels/${reel.id}/like`, { method: 'POST', headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' }, credentials: 'same-origin' });
                    if (!res.ok) { likeAction.classList.toggle('liked'); if (countEl) countEl.textContent = formatCount(currentCount); if (res.status === 401) { showToast('Please login to like reels'); window.location.href = '/login'; } return; }
                    const data = await res.json();
                    if (data && typeof data.likes_count !== 'undefined') { if (countEl) countEl.textContent = formatCount(data.likes_count); reel.likes_count = data.likes_count; reel.is_liked_by_user = data.is_liked; }
                } catch (e) { likeAction.classList.toggle('liked'); if (countEl) countEl.textContent = formatCount(currentCount); console.warn('like failed', e); }
            });
            actions.appendChild(likeAction);

            const shareAction = h('div', { class: 'action', 'aria-label': 'Share' });
            shareAction.innerHTML = `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width: 18px; height: 18px;"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/></svg>`;
            shareAction.appendChild(h('span', { class: 'label', text: 'Share' }));
            shareAction.addEventListener('click', async (e) => {
                e.stopPropagation();
                try {
                    const shareData = { 
                        title: reel.title || reel.caption || (reel.vendor ? `Reel by ${reel.vendor.business_name || reel.vendor.name}` : 'Toonga Reel'), 
                        text: reel.description || reel.caption || '', 
                        url: `${window.location.origin}/reels#reel-${reel.id}` 
                    };
                    if (navigator.share) { await navigator.share(shareData); } else { await navigator.clipboard.writeText(shareData.url); showToast('Link copied to clipboard!'); }
                } catch(e) { console.warn('share failed', e); }
            });
            actions.appendChild(shareAction);

            const saveAction = h('div', { class: 'action', 'aria-label': 'Save' });
            saveAction.innerHTML = `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width: 18px; height: 18px;"><path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"/></svg>`;
            saveAction.appendChild(h('span', { class: 'label', text: 'Save' }));
            // Set initial saved state
            if (reel.is_saved_by_user) {
                saveAction.classList.add('saved');
            }
            saveAction.addEventListener('click', (e) => { e.stopPropagation(); showOptionsMenu(reel); });
            actions.appendChild(saveAction);

            // Volume Control Action
            const volumeAction = h('div', { class: 'action', 'aria-label': 'Volume' });
            volumeAction.innerHTML = isMuted ? 
                `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width: 18px; height: 18px;"><path d="M11 5L6 9H2v6h4l5 4V5zM23 9l-6 6M17 9l6 6"/></svg>` :
                `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width: 18px; height: 18px;"><polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"/><path d="M19.07 4.93a10 10 0 0 1 0 14.14M15.54 8.46a5 5 0 0 1 0 7.07"/></svg>`;
            volumeAction.appendChild(h('span', { class: 'label', text: 'Volume' }));
            volumeAction.addEventListener('click', (e) => {
                e.stopPropagation();
                isMuted = !isMuted;
                volumeAction.classList.toggle('muted', isMuted);
                volumeAction.innerHTML = isMuted ? 
                    `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width: 18px; height: 18px;"><path d="M11 5L6 9H2v6h4l5 4V5zM23 9l-6 6M17 9l6 6"/></svg><span class="label">Volume</span>` :
                    `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width: 18px; height: 18px;"><polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"/><path d="M19.07 4.93a10 10 0 0 1 0 14.14M15.54 8.46a5 5 0 0 1 0 7.07"/></svg><span class="label">Volume</span>`;
                updateVolume();
            });
            actions.appendChild(volumeAction);



            if (reel.product) {
                const cartAction = h('div', { class: 'action', 'aria-label': 'Cart' });
                cartAction.innerHTML = `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width: 18px; height: 18px;"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>`;
                cartAction.appendChild(h('span', { class: 'label', text: 'Cart' }));
                cartAction.addEventListener('click', async (e) => {
                    e.stopPropagation();
                    try {
                        const res = await fetch('/api/cart/add', { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' }, credentials: 'same-origin', body: JSON.stringify({ product_id: reel.product.id, quantity: 1 }) });
                        if (!res.ok) { if (res.status === 401) { showToast('Please login to add items to cart'); window.location.href = '/login'; return; } throw new Error('Failed to add to cart'); }
                        showToast('Added to cart!');
                    } catch (e) { console.error('Add to cart failed', e); showToast('Failed to add to cart'); }
                });
                actions.appendChild(cartAction);

                const buyAction = h('div', { class: 'action', 'aria-label': 'Buy' });
                buyAction.innerHTML = `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width: 18px; height: 18px;"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>`;
                buyAction.appendChild(h('span', { class: 'label', text: 'Buy' }));
                buyAction.addEventListener('click', (e) => { e.stopPropagation(); window.location.href = `/products/${reel.product.id}?buy=true`; });
                actions.appendChild(buyAction);
            }

            const phoneSection = h('section', { class: 'phone', 'aria-label': 'Phone preview' });
            
            const phoneShell = h('div', { class: 'phone-shell' });
            // Navigation buttons placed inside the phone shell (closer to video content)
            const prevNavBtn = h('div', { class: 'nav-side-btn nav-prev', 'aria-label': 'Previous Video' });
            prevNavBtn.innerHTML = `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width: 20px; height: 20px;"><path d="M15 18l-6-6 6-6"/></svg>`;
            prevNavBtn.addEventListener('click', (e) => { e.stopPropagation(); navigateToReel(-1); });
            const nextNavBtn = h('div', { class: 'nav-side-btn nav-next', 'aria-label': 'Next Video' });
            nextNavBtn.innerHTML = `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width: 20px; height: 20px;"><path d="M9 18l6-6-6-6"/></svg>`;
            nextNavBtn.addEventListener('click', (e) => { e.stopPropagation(); navigateToReel(1); });
            phoneShell.appendChild(prevNavBtn);
            phoneShell.appendChild(nextNavBtn);
            const applyAspect = (w, h) => {
                const W = Number(w || 0), H = Number(h || 0);
                if (W > 0 && H > 0) {
                    phoneShell.style.setProperty('--media-aspect', `${W} / ${H}`);
                }
            };
            
            const tabs = h('div', { class: 'tabs', 'aria-label': 'Feed tabs' }, [ h('div', { class: 'tab is-active', text: 'For You' }), h('div', { class: 'tab', text: 'Followed' }) ]);
            phoneShell.appendChild(tabs);

            const videoCard = h('div', { class: 'video-card', 'aria-label': 'Video area' });
            
            // Use robust video source resolution
            const videoSrc = resolveReelVideoSrc(reel);
            const type = videoTypeOf(videoSrc, reel.video_type);
            
            let mediaEl;
            if (type === 'local') {
                mediaEl = h('video', { 
                    src: videoSrc, 
                    playsinline: '', 
                    loop: '', 
                    autoplay: '',
                    muted: true // Start muted for autoplay
                });
                
                // Set container aspect ratio from actual video metadata
                mediaEl.addEventListener('loadedmetadata', function() {
                    applyAspect(mediaEl.videoWidth, mediaEl.videoHeight);
                });
                
                // Error handling for failed video loads
                mediaEl.addEventListener('error', function() {
                    console.error('Video failed to load:', videoSrc);
                    showToast('Video failed to load');
                });
                
                // Will unmute on first user interaction via global listener
                mediaEl.addEventListener('click', () => { 
                    if (mediaEl.paused) {
                        mediaEl.play();
                    } else {
                        mediaEl.pause();
                    }
                });
            } else {
                mediaEl = h('iframe', { 
                    src: embedUrl(videoSrc, type) || videoSrc, 
                    frameborder: '0', 
                    allow: 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture', 
                    allowfullscreen: '' 
                });
                // Default to a vertical aspect for short-form content
                phoneShell.style.setProperty('--media-aspect', '9 / 16');
            }
            mediaEl.dataset.reelId = reel.id;
            mediaEl.dataset.type = type;
            videoCard.appendChild(mediaEl);
            // If we have dimensions from backend, prefer them immediately
            if (reel.video_width && reel.video_height) {
                applyAspect(reel.video_width, reel.video_height);
            }

                        // New simplified mobile overlays and buttons
                        if (isMobileView()) {
                            // Extract vendor name safely
                            const vendorName = (reel.vendor && (reel.vendor.business_name || reel.vendor.name)) || 'Vendor';
                            
                            const bottombar = h('div', { class: 'm-bottombar' });
                                bottombar.innerHTML = `
                                    <div class="item"><div class="icon">🏠</div><div>Home</div></div>
                                    <div class="item"><div class="icon">🔎</div><div>Search</div></div>
                                    <div class="item"><div class="icon">👤</div><div>Profile</div></div>
                                `;

                                const mButtons = h('div', { class: 'm-buttons' });
                                
                                // Create mobile-specific action buttons (don't move desktop ones)
                                // Like button
                                const mLikeBtn = h('div', { class: 'm-action-btn', 'data-action': 'like' });
                                mLikeBtn.innerHTML = `<i class="fas fa-heart"></i>${reel.likes_count > 0 ? `<span class="count">${formatCount(reel.likes_count)}</span>` : ''}`;
                                if (reel.is_liked_by_user) mLikeBtn.classList.add('liked');
                                mLikeBtn.addEventListener('click', (e) => {
                                    e.stopPropagation();
                                    if (likeAction) likeAction.click();
                                    setTimeout(() => {
                                        const desktopCount = likeAction.querySelector('.count');
                                        if (desktopCount) {
                                            const countEl = mLikeBtn.querySelector('.count');
                                            if (countEl) countEl.textContent = desktopCount.textContent;
                                            else if (parseInt(desktopCount.textContent) > 0) {
                                                mLikeBtn.innerHTML = `<i class="fas fa-heart"></i><span class="count">${desktopCount.textContent}</span>`;
                                            }
                                        }
                                        mLikeBtn.classList.toggle('liked', likeAction.classList.contains('liked'));
                                    }, 100);
                                });
                                mButtons.appendChild(mLikeBtn);
                                
                                // Comment button
                                const mCommentBtn = h('div', { class: 'm-action-btn', 'data-action': 'comment' });
                                mCommentBtn.innerHTML = `<i class="fas fa-comment"></i>${reel.comments_count > 0 ? `<span class="count">${formatCount(reel.comments_count)}</span>` : ''}`;
                                mButtons.appendChild(mCommentBtn);
                                
                                // Share button
                                const mShareBtn = h('div', { class: 'm-action-btn m-share-btn', 'data-action': 'share' });
                                mShareBtn.innerHTML = `<i class="fas fa-share"></i>`;
                                mShareBtn.addEventListener('click', (e) => {
                                    e.stopPropagation();
                                    if (shareAction) shareAction.click();
                                });
                                mButtons.appendChild(mShareBtn);
                                
                                // Volume button
                                const mVolumeBtn = h('div', { class: 'm-action-btn', 'data-action': 'volume' });
                                mVolumeBtn.innerHTML = isMuted ? `<i class="fas fa-volume-mute"></i>` : `<i class="fas fa-volume-up"></i>`;
                                mVolumeBtn.addEventListener('click', (e) => {
                                    e.stopPropagation();
                                    if (volumeAction) {
                                        volumeAction.click();
                                        setTimeout(() => {
                                            mVolumeBtn.innerHTML = isMuted ? `<i class="fas fa-volume-mute"></i>` : `<i class="fas fa-volume-up"></i>`;
                                        }, 100);
                                    }
                                });
                                mButtons.appendChild(mVolumeBtn);

                                // Vendor product bar with enhanced visuals
                                const vendorSource = resolveVendorSource(reel);
                                const vendorName = getVendorName(vendorSource);
                                const vendorLogo = getVendorLogo(vendorSource);

                                const vendorProduct = h('div', { class: 'm-vendor-product' });
                                
                                // Build vendor avatar
                                let vendorAvatarHtml = '';
                                if (vendorLogo) {
                                    vendorAvatarHtml = `<div class="vendor-avatar" style="width:38px;height:38px;border-radius:50%;overflow:hidden;border:2px solid var(--accent);background:#000;flex-shrink:0;box-shadow:0 0 15px rgba(243,185,58,0.4);"><img src="${vendorLogo}" alt="${vendorName} logo" loading="lazy" style="width:100%;height:100%;object-fit:cover;"></div>`;
                                } else {
                                    const initial = vendorName.trim().charAt(0).toUpperCase() || 'V';
                                    vendorAvatarHtml = `<div style="width:38px;height:38px;border-radius:50%;background:var(--accent);color:#000;display:flex;align-items:center;justify-content:center;font-weight:bold;font-size:16px;border:2px solid var(--accent);flex-shrink:0;">${initial}</div>`;
                                }
                                
                                vendorProduct.innerHTML = `
                                    <div style="display:flex;align-items:center;gap:10px;flex:1;min-width:0;">
                                        ${vendorAvatarHtml}
                                        <div style="flex:1;min-width:0;overflow:hidden;">
                                            <div style="color:white;font-size:15px;font-weight:800;margin-bottom:2px;line-height:1.1;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;text-shadow:0 2px 4px rgba(0,0,0,0.8);">${vendorName}</div>
                                            <div style="color:rgba(255,255,255,0.8);font-size:12px;font-weight:500;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">${reel.store_name || ''}</div>
                                        </div>
                                    </div>
                                    <div class="vendor-actions"></div>
                                `;
                                
                                const vendorActions = vendorProduct.querySelector('.vendor-actions');
                                
                                // Add offer CTA if exists
                                const ctaTarget = getOfferTarget(reel);
                                if (ctaTarget && vendorActions) {
                                    const ctaButton = h('button', { type: 'button', class: 'offer-cta', text: getOfferCtaLabel(reel) });
                                    ctaButton.addEventListener('click', (e) => {
                                        e.stopPropagation();
                                        window.location.href = ctaTarget;
                                    });
                                    vendorActions.appendChild(ctaButton);
                                }
                                
                                // Create follow button with better UX
                                if (reel.vendor_id && vendorActions) {
                                    const followBtn = h('button', { 
                                        class: 'follow', 
                                        type: 'button',
                                        'aria-label': reel.is_following_vendor ? 'Unfollow' : 'Follow'
                                    });
                                    followBtn.innerHTML = reel.is_following_vendor 
                                        ? '<i class="fas fa-check"></i> Following'
                                        : '<i class="fas fa-plus"></i> Follow';
                                    if (reel.is_following_vendor) followBtn.classList.add('following');
                                    
                                    followBtn.addEventListener('click', async (e) => {
                                        e.preventDefault();
                                        e.stopPropagation();
                                        
                                        if (!isAuthenticated) {
                                            showToast('Please login to follow vendors');
                                            setTimeout(() => window.location.href = '/login', 1200);
                                            return;
                                        }
                                        
                                        const shouldFollow = !followBtn.classList.contains('following');
                                        followBtn.disabled = true;
                                        followBtn.classList.toggle('following');
                                        followBtn.innerHTML = shouldFollow ? '<i class="fas fa-check"></i> Following' : '<i class="fas fa-plus"></i> Follow';
                                        
                                        try {
                                            const res = await fetch(`/api/public/vendors/${reel.vendor_id}/follow`, {
                                                method: shouldFollow ? 'POST' : 'DELETE',
                                                headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                                                credentials: 'same-origin'
                                            });
                                            
                                            if (!res.ok) {
                                                if (res.status === 401) {
                                                    showToast('Please login to follow vendors');
                                                    setTimeout(() => window.location.href = '/login', 1000);
                                                } else {
                                                    showToast('Failed to update follow status');
                                                }
                                                followBtn.classList.toggle('following', !shouldFollow);
                                                followBtn.innerHTML = !shouldFollow ? '<i class="fas fa-check"></i> Following' : '<i class="fas fa-plus"></i> Follow';
                                                return;
                                            }
                                            
                                            const data = await res.json().catch(() => ({}));
                                            const finalState = !!data.is_following;
                                            
                                            followBtn.classList.toggle('following', finalState);
                                            followBtn.innerHTML = finalState ? '<i class="fas fa-check"></i> Following' : '<i class="fas fa-plus"></i> Follow';
                                            reel.is_following_vendor = finalState;
                                            
                                            showToast(finalState ? `Following ${vendorName}!` : 'Unfollowed');
                                        } catch (err) {
                                            console.error('Follow error:', err);
                                            showToast('Network error');
                                            followBtn.classList.toggle('following', !shouldFollow);
                                            followBtn.innerHTML = !shouldFollow ? '<i class="fas fa-check"></i> Following' : '<i class="fas fa-plus"></i> Follow';
                                        } finally {
                                            followBtn.disabled = false;
                                        }
                                    });
                                    
                                    vendorActions.appendChild(followBtn);
                                }

                                phoneShell.appendChild(bottombar);
                                phoneShell.appendChild(mButtons);
                                phoneShell.appendChild(vendorProduct);
                        }
            
            // Add touch swipe support for mobile
            if (isMobileView()) {
                let touchStartY = 0;
                let touchEndY = 0;
                
                videoCard.addEventListener('touchstart', (e) => {
                    touchStartY = e.changedTouches[0].screenY;
                }, { passive: true });
                
                videoCard.addEventListener('touchend', (e) => {
                    touchEndY = e.changedTouches[0].screenY;
                    handleSwipe();
                }, { passive: true });
                
                function handleSwipe() {
                    const swipeDistance = touchStartY - touchEndY;
                    const minSwipeDistance = 50; // minimum swipe distance in pixels
                    
                    if (Math.abs(swipeDistance) > minSwipeDistance) {
                        if (swipeDistance > 0) {
                            // Swipe up - next video
                            navigateToReel(1);
                        } else {
                            // Swipe down - previous video
                            navigateToReel(-1);
                        }
                    }
                }
            }
            
            // Legacy mobile overlays/actions removed; new m-* overlays are used
            
            // Bottom overlay with vendor and product info - ONLY for desktop/tablet view
            if (!isMobileView()) {
                const bottomOverlay = h('div', { class: 'bottom-overlay' });
                
                videoCard.appendChild(bottomOverlay);
            }
            
            // Meta section removed - now using mobile-style overlay
            
            phoneShell.appendChild(videoCard);
            phoneSection.appendChild(phoneShell);

            const commentsSection = h('aside', { class: 'comments', 'aria-label': 'Comments' });
            
            // (removed inline vendor/product panels to keep video frame clean)
            
            // Comments Panel (separate from vendor/product info)
            const panel = h('div', { class: 'panel', role: 'region', 'aria-labelledby': 'cHead' });
            const panelHead = h('div', { class: 'head', id: 'cHead' });
            
            // Add close button for mobile in header FIRST (so it's absolutely positioned)
            if (isMobileView()) {
                const mobileCloseBtn = document.createElement('span');
                mobileCloseBtn.className = 'comments-close';
                mobileCloseBtn.setAttribute('role', 'button');
                mobileCloseBtn.setAttribute('aria-label', 'Close comments');
                mobileCloseBtn.setAttribute('tabindex', '0');
                mobileCloseBtn.innerHTML = `
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                        <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                    </svg>
                `;
                
                const handleClose = (event) => {
                    event.preventDefault();
                    event.stopPropagation();
                    console.log('Close button clicked!');
                    hideMobileComments();
                };
                
                // Add event listeners with proper options
                mobileCloseBtn.addEventListener('click', handleClose, false);
                mobileCloseBtn.addEventListener('touchstart', (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                }, false);
                mobileCloseBtn.addEventListener('touchend', (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    handleClose(e);
                }, false);
                mobileCloseBtn.addEventListener('keydown', (event) => {
                    if (event.key === 'Enter' || event.key === ' ') {
                        event.preventDefault();
                        handleClose(event);
                    }
                }, false);
                
                panelHead.appendChild(mobileCloseBtn);
            }
            
            // Add comment count span
            const commentCountSpan = h('span', { class: 'title', text: `${formatCount(reel.comments_count || 0)} Comments` });
            panelHead.appendChild(commentCountSpan);
            
            // Add desktop ellipsis
            if (!isMobileView()) {
                panelHead.appendChild(h('span', { 'aria-hidden': 'true', text: '⋯' }));
            }
            
            panel.appendChild(panelHead);
            
            const commentsList = h('div', { class: 'list', role: 'list' });
            const inputDiv = h('div', { class: 'input' });
            const commentInput = h('input', { type: 'text', placeholder: 'Add a comment…', 'aria-label': 'Add a comment' });
            const postBtn = h('button', { type: 'button', 'aria-label': 'Post comment', text: 'Post' });
            inputDiv.appendChild(commentInput);
            inputDiv.appendChild(postBtn);
            panel.appendChild(commentsList);
            panel.appendChild(inputDiv);
            commentsSection.appendChild(panel);

            stage.appendChild(actions);
            stage.appendChild(phoneSection);
            stage.appendChild(commentsSection);

            (async () => {
                commentsList.innerHTML = '<div style="color: #aaa; text-align: center; padding: 20px; font-size: 14px;">Loading comments...</div>';
                try {
                    const res = await fetch(`/api/public/reels/${reel.id}/comments`, { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' });
                    if (!res.ok) { throw new Error('Failed to load'); }
                    const comments = await res.json();
                    commentsList.innerHTML = '';
                    if (!comments || comments.length === 0) { commentsList.innerHTML = '<div style="color: #aaa; text-align: center; padding: 20px; font-size: 14px;">No comments yet. Be the first!</div>'; return; }
                    comments.forEach(comment => {
                        const timeLabel = formatDateLabel(comment.created_at);
                        const commentEl = h('div', { class: 'comment', role: 'listitem' }, [
                            h('div', { class: 'comment-meta' }, [
                                h('span', { class: 'name', text: comment.user?.name || 'Guest' }),
                                h('span', { class: 'time', text: timeLabel })
                            ]),
                            h('div', { class: 'text', text: comment.comment })
                        ]);
                        commentsList.appendChild(commentEl);
                    });
                } catch (e) { commentsList.innerHTML = '<div style="color: #fdc700; text-align: center; padding: 20px;">Error loading comments</div>'; }
            })();

            const postComment = async () => {
                const text = commentInput.value.trim();
                if (!text) return;
                if (!isAuthenticated) { showToast('Please login to comment'); window.location.href = '/login'; return; }
                try {
                    const res = await fetch(`/api/public/reels/${reel.id}/comments`, { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' }, credentials: 'same-origin', body: JSON.stringify({ comment: text }) });
                    if (!res.ok) { if (res.status === 401) { showToast('Please login to comment'); window.location.href = '/login'; } return; }
                    const newComment = await res.json();
                    const commentData = newComment.data || newComment;
                    if (!commentData.comment) { console.error('Invalid comment data received', newComment); showToast('Failed to post comment'); return; }
                    commentInput.value = '';
                    if (commentsList.querySelector('div[style*="No comments"]')) { commentsList.innerHTML = ''; }
                    const now = new Date();
                    const commentEl = h('div', { class: 'comment', role: 'listitem' }, [
                        h('div', { class: 'comment-meta' }, [
                            h('span', { class: 'name', text: commentData.user?.name || currentUser?.name || 'You' }),
                            h('span', { class: 'time', text: formatDateLabel(now) })
                        ]),
                        h('div', { class: 'text', text: commentData.comment })
                    ]);
                    commentsList.insertBefore(commentEl, commentsList.firstChild);
                    reel.comments_count = (reel.comments_count || 0) + 1;
                    commentCountSpan.textContent = `${formatCount(reel.comments_count)} Comments`;
                } catch (e) { console.error('Post comment failed', e); }
            };
            postBtn.addEventListener('click', postComment);
            commentInput.addEventListener('keypress', (e) => { if (e.key === 'Enter') postComment(); });
            
            stage.id = `reel-item-${reel.id}`;
            return stage;
        }

        function setActive(idx) {
            currentIndex = Math.max(0, Math.min(idx, reels.length - 1));
            const items = scroller ? scroller.children : [];
            for (let i = 0; i < items.length; i++) {
                items[i]?.classList.toggle('is-active', i === currentIndex);
                const media = items[i].querySelector('video,iframe');
                const type = media?.dataset?.type;
                if (media && type === 'local') {
                    if (i === currentIndex) {
                        media.volume = isMuted ? 0 : currentVolume;
                        media.muted = isMuted;
                        media.play().catch(() => {});
                    } else {
                        media.pause();
                    }
                }
            }
            const currentReel = reels[currentIndex];
            if (currentReel && !viewed.has(currentReel.id)) {
                if (viewTimers.has(currentReel.id)) clearTimeout(viewTimers.get(currentReel.id));
                const t = setTimeout(async () => {
                    try {
                        await fetch(`/api/public/reels/${currentReel.id}/view`, { method: 'POST', headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' } });
                        viewed.add(currentReel.id);
                    } catch (e) { /* ignore */ }
                }, 2000);
                viewTimers.set(currentReel.id, t);
            }
        }

        function onScroll() {
            if (!scroller || reels.length === 0) return;
            const newIndex = Math.round(scroller.scrollTop / scroller.clientHeight);
            if (newIndex !== currentIndex && newIndex < reels.length) setActive(newIndex);
        }

        function showOptionsMenu(reel) {
            if (!isAuthenticated) { if (await requestConfirm('You need to login to save reels. Go to login page?')) { window.location.href = '/login'; } return; }
            (async () => {
                try {
                    const res = await fetch(`/api/reels/${reel.id}/save`, { method: 'POST', headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' }, credentials: 'same-origin' });
                    if (!res.ok) { if (res.status === 401) { showToast('Please login to save reels'); window.location.href = '/login'; } else { throw new Error('Failed to save'); } return; }
                    const data = await res.json();
                    if (data.saved !== undefined) {
                        reel.is_saved_by_user = data.saved;
                        reel.saves_count = data.saves_count;
                        
                        // Update save button visual state
                        const saveBtn = document.querySelector(`#reel-item-${reel.id} .action[aria-label="Save"]`);
                        if (saveBtn) {
                            if (data.saved) {
                                saveBtn.classList.add('saved');
                            } else {
                                saveBtn.classList.remove('saved');
                            }
                        }
                        
                        showToast(data.saved ? '✅ Reel saved!' : '🔖 Reel unsaved');
                    }
                } catch (e) { console.error('Save failed:', e); showToast('Failed to save reel. Please try again.'); }
            })();
        }

        // Keyboard navigation
        document.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowUp' || e.key === 'k') {
                e.preventDefault();
                navigateToReel(-1);
            } else if (e.key === 'ArrowDown' || e.key === 'j') {
                e.preventDefault();
                navigateToReel(1);
            } else if (e.key === 'm') {
                e.preventDefault();
                const volumeBtns = document.querySelectorAll('.volume-btn');
                if (volumeBtns.length > 0) {
                    volumeBtns[currentIndex]?.click();
                }
            }
        });

        async function load() {
            try {
                console.log('Fetching reels from:', apiUrl);
                const res = await fetch(apiUrl, { headers: { 'Accept': 'application/json' } });
                console.log('Response status:', res.status);
                
                if (!res.ok) throw new Error(`HTTP error! status: ${res.status}`);
                
                const payload = await res.json();
                console.log('Payload received:', payload);
                
                reels = Array.isArray(payload) ? payload : (payload.data || []);
                console.log('Loaded reels count:', reels.length);
                
                // Debug: Log first reel structure if available
                if (reels.length > 0) {
                    console.log('First reel data:', {
                        id: reels[0].id,
                        title: reels[0].title,
                        video_url: reels[0].video_url,
                        vendor: reels[0].vendor,
                        product: reels[0].product,
                        likes_count: reels[0].likes_count,
                        is_liked_by_user: reels[0].is_liked_by_user,
                        is_saved_by_user: reels[0].is_saved_by_user
                    });
                    
                    // Log vendor details if available
                    if (reels[0].vendor) {
                        console.log('Vendor details:', {
                            business_name: reels[0].vendor.business_name,
                            name: reels[0].vendor.name
                        });
                    }
                    
                    // Log product details if available
                    if (reels[0].product) {
                        console.log('Product details:', {
                            name: reels[0].product.name,
                            price: reels[0].product.price,
                            currency: reels[0].product.currency
                        });
                    }
                }
            } catch (e) {
                console.error('Failed to load reels', e);
                reels = [];
            }

            loader.classList.add('hidden');
            if (!reels || reels.length === 0) {
                emptyState.classList.remove('hidden');
                return;
            }

            scroller = document.createElement('div');
            scroller.className = 'snap-y snap-mandatory h-full w-full overflow-y-scroll scrollbar-hide reels-scroller';
            Object.assign(scroller.style, {
                height: '100%',
                width: '100%',
                overflowY: 'auto',
                scrollSnapType: 'y mandatory',
                scrollBehavior: 'smooth',
                overscrollBehaviorY: 'contain',
                WebkitOverflowScrolling: 'touch'
            });
            scroller.addEventListener('scroll', onScroll, { passive: true });
            scroller.addEventListener('wheel', handleWheelSnap, { passive: false });

            reels.forEach((reel, i) => {
                const stage = buildReelItem(reel, i);
                const itemWrapper = h('div', { class: 'snap-start h-full w-full flex items-center justify-center' }, [stage]);
                Object.assign(itemWrapper.style, {
                    height: '100%',
                    width: '100%',
                    display: 'flex',
                    alignItems: 'center',
                    justifyContent: 'center'
                });
                scroller.appendChild(itemWrapper);
            });

            root.innerHTML = '';
            root.appendChild(scroller);
            setActive(0);
        }

        load();
    })();
    </script>
    <script>
    // Mobile header drawer + pay button wiring
    document.addEventListener('DOMContentLoaded', function() {
        const headerToggle = document.getElementById('mHeaderToggle');
        const payBtn = document.getElementById('toongaOpenNavBottom');
        const drawer = document.getElementById('appDrawer');
        const mask = document.getElementById('drawerMask');

        function openDrawer(){
            drawer?.classList.add('open');
            mask?.classList.add('open');
            drawer?.setAttribute('aria-hidden','false');
        }
        function closeDrawer(){
            drawer?.classList.remove('open');
            mask?.classList.remove('open');
            drawer?.setAttribute('aria-hidden','true');
        }
        headerToggle?.addEventListener('click', function(){
            if (drawer?.classList.contains('open')) closeDrawer(); else openDrawer();
        });
        mask?.addEventListener('click', closeDrawer);

        // ESC closes drawer
        document.addEventListener('keydown', (e)=>{ if(e.key==='Escape') closeDrawer(); });

        payBtn?.addEventListener('click', function(e){
            e.preventDefault();
            // attempt to open existing Toonga pay UI if present
            const fab = document.getElementById('toongaFab');
            const headerBtn = document.getElementById('toongaOpenNav');
            if (fab) { fab.click(); return; }
            if (headerBtn) { headerBtn.click(); return; }
            window.location.href = '/pay/toonga/form';
        });
    });
    </script>
    
@push('scripts')
<!-- Mobile Device Detection and Redirect -->
</script>

<script>
  (function(){
    const SCROLL_THRESHOLD = 10;
    let scrolled = false;
    let selectedCategory = '{{ $activeCategorySlug }}';
    let cartCount = {{ $cartCount }};
    window.__cartCount = cartCount;

    const elHeader = document.getElementById('site-header');
    const elCatDropdown = document.getElementById('cat-dropdown');
    const elCatToggle = document.getElementById('cat-toggle');
    const elCatLabel = document.getElementById('cat-label');
    const elCatItems = document.getElementById('cat-items');
    const elRewardsDropdown = document.getElementById('rewards-dropdown');
    const elRewardsToggle = document.getElementById('rewards-toggle');
    const elRewardsBadge = document.getElementById('rewards-badge');
    const elRewardsClose = document.getElementById('rewards-close');
    const elUserDropdown = document.getElementById('user-dropdown');
    const elUserToggle = document.getElementById('user-toggle');

    function updateCartBadges(count){
      const display = Math.min(Math.max(Number(count) || 0, 0), 99);
      window.__cartCount = display;
      if (document.body) {
        document.body.dataset.cartCount = String(display);
      }
      const desktopBtn = document.querySelector('.hbtn.cart-link');
      if (desktopBtn) {
        let badge = desktopBtn.querySelector('.badge-count');
        if (display > 0) {
          if (!badge) {
            badge = document.createElement('span');
            badge.className = 'badge-count';
            desktopBtn.appendChild(badge);
          }
          badge.textContent = display;
        } else if (badge) {
          badge.remove();
        }
      }
      const mobileBtn = document.querySelector('.app-bottom-nav .bn-item[data-nav="cart"]');
      if (mobileBtn) {
        let badge = mobileBtn.querySelector('.bn-count');
        if (display > 0) {
          if (!badge) {
            badge = document.createElement('span');
            badge.className = 'bn-count';
            badge.setAttribute('aria-hidden','true');
            mobileBtn.appendChild(badge);
          }
          badge.textContent = display;
        } else if (badge) {
          badge.remove();
        }
      }
    }
    updateCartBadges(cartCount);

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
      [elCatDropdown, elRewardsDropdown, elUserDropdown].forEach(drop=>{
        if(drop && drop !== wrap){ drop.classList.remove('open'); }
      });
    });

    document.addEventListener('keydown', (e)=>{
      if(e.key === 'Escape'){
        [elCatDropdown, elRewardsDropdown, elUserDropdown].forEach(drop=>drop?.classList.remove('open'));
      }
    });

    elCatToggle?.addEventListener('click', (e)=>{
      e.stopPropagation();
      const willOpen = !elCatDropdown?.classList.contains('open');
      openDropdown(elCatDropdown, willOpen);
    });
    elRewardsToggle?.addEventListener('click', (e)=>{
      e.stopPropagation();
      const willOpen = !elRewardsDropdown?.classList.contains('open');
      openDropdown(elRewardsDropdown, willOpen);
    });
    elRewardsClose?.addEventListener('click', ()=>openDropdown(elRewardsDropdown,false));
    elUserToggle?.addEventListener('click', (e)=>{
      e.stopPropagation();
      const willOpen = !elUserDropdown?.classList.contains('open');
      openDropdown(elUserDropdown, willOpen);
    });

    function isNight(cat){
      return typeof cat === 'string' && /night/i.test(cat);
    }
    function applyHeaderBackground(){
      if(!elHeader) return;
      const bg = isNight(selectedCategory)
        ? 'linear-gradient(90deg, #3b003f, #030306 55%, #5a003f)'
        : (scrolled ? 'linear-gradient(135deg, rgba(5,5,5,0.98) 0%, rgba(15,10,8,0.98) 50%, rgba(10,8,5,0.98) 100%)'
                   : 'linear-gradient(135deg, rgba(10,10,10,0.85) 0%, rgba(20,15,10,0.9) 50%, rgba(15,10,5,0.85) 100%)');
      elHeader.style.background = bg;
      elHeader.classList.toggle('scrolled', scrolled);
    }
    window.addEventListener('scroll', ()=>{
      const next = window.scrollY > SCROLL_THRESHOLD;
      if(next !== scrolled){
        scrolled = next;
        applyHeaderBackground();
      }
    }, { passive:true });
    applyHeaderBackground();

    async function loadCategories(){
      try{
        const res = await fetch('/api/categories',{ headers:{'Accept':'application/json'}});
        const data = await res.json();
        if(!Array.isArray(data) || !elCatItems) return;
        elCatItems.innerHTML = '';
        data.filter(c => !('is_active' in c) || c.is_active).forEach(c=>{
          const slug = (c.slug || String(c.name||'').toLowerCase().replace(/\s+/g,'-'));
          const anchor = document.createElement('a');
          anchor.className = 'dropdown-item';
          anchor.href = slug === 'nightlife' ? '/reels' : `/categories/${slug}`;
          anchor.dataset.cat = slug;
          anchor.textContent = c.name || slug;
          anchor.addEventListener('click', ()=>{
            selectedCategory = slug;
            if(elCatLabel) elCatLabel.textContent = c.name || slug;
            applyHeaderBackground();
          });
          elCatItems.appendChild(anchor);
        });
      }catch(e){
        console.warn('Failed to load categories', e);
      }
    }
    loadCategories();

    function setRewardsCount(n){
      if(!elRewardsBadge) return;
      if(n > 0){
        elRewardsBadge.style.display = 'flex';
        elRewardsBadge.textContent = String(Math.min(n, 99));
      } else {
        elRewardsBadge.style.display = 'none';
      }
    }
    setRewardsCount(0);
  })();

  (function(){
    const navBar = document.querySelector('.app-bottom-nav');
    if(!navBar) return;
    function setActive(key){
      navBar.querySelectorAll('.bn-item').forEach(i=>i.classList.remove('active'));
      const el = navBar.querySelector(`[data-nav="${key}"]`);
      if (el) el.classList.add('active');
    }
    const path = location.pathname || '/';
    if (path.startsWith('/cart')) {
      setActive('cart');
    } else if (path.startsWith('/profile') || path.startsWith('/login') || path.startsWith('/register') || path.startsWith('/account')) {
      setActive('account');
    } else if (path.startsWith('/pay')) {
      setActive('pay');
    } else {
      setActive('home');
    }
  })();

  // Existing page JS
  document.addEventListener('DOMContentLoaded', function() {
      setTimeout(() => {
          const messages = document.querySelectorAll('.fixed.top-4.right-4');
          messages.forEach(msg => {
              msg.style.opacity = '0';
              msg.style.transform = 'translateX(100%)';
              setTimeout(() => msg.remove(), 300);
          });
      }, 4000);

      // Handle subcategory chip selection with visual feedback
      document.querySelectorAll('label.chip').forEach(label => {
          const checkbox = label.querySelector('input[type="checkbox"]');
          if (checkbox) {
              label.addEventListener('click', function(e) {
                  setTimeout(() => {
                      if (checkbox.checked) {
                          label.classList.add('is-selected');
                      } else {
                          label.classList.remove('is-selected');
                      }
                  }, 10);
              });
          }
      });

      document.querySelectorAll('form button[type="submit"]').forEach(btn => {
          btn.addEventListener('click', function() {
              this.classList.add('opacity-70', 'pointer-events-none');
              const originalContent = this.innerHTML;
              this.innerHTML = '<svg class="w-3 h-3 animate-spin mx-auto" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>';
              setTimeout(() => {
                  this.innerHTML = originalContent;
                  this.classList.remove('opacity-70', 'pointer-events-none');
              }, 1500);
          });
      });

      document.querySelectorAll('img').forEach(img => {
          img.addEventListener('error', function() {
              this.src = 'data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" width="180" height="240" viewBox="0 0 180 240"><rect width="180" height="240" fill="%23000000"/><text x="90" y="120" font-family="Arial" font-size="12" fill="%239CA3AF" text-anchor="middle" dy=".3em">No Image</text></svg>';
          });
      });
  });

  // Product Modal Functions
  let currentProduct = null;

  function openProductModal(productData) {
      currentProduct = productData;
      const modal = document.getElementById('productModal');
      
      // Populate modal with product data
      document.getElementById('modalMainImage').src = productData.image;
      document.getElementById('modalMainImage').alt = productData.name;
      document.getElementById('modalProductName').textContent = productData.name;
      document.getElementById('modalProductBrand').textContent = productData.brand || '';
      document.getElementById('modalProductPrice').textContent = 'Rwf ' + Number(productData.price).toLocaleString();
      document.getElementById('modalProductDescription').textContent = productData.description || 'No description available.';
      
      // Handle discount badge
      if (productData.hasDiscount) {
          document.getElementById('modalDiscountBadge').textContent = '-' + productData.discount + '%';
          document.getElementById('modalDiscountBadge').classList.remove('hidden');
          document.getElementById('modalOriginalPrice').textContent = 'Rwf ' + Number(productData.originalPrice).toLocaleString();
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
          document.getElementById('modalMilesAmount').textContent = Number(productData.milesReward).toLocaleString();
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
      modal.classList.add('flex');
      document.body.style.overflow = 'hidden';
  }

  function closeProductModal() {
      const modal = document.getElementById('productModal');
      modal.classList.add('hidden');
      modal.classList.remove('flex');
      document.body.style.overflow = '';
      currentProduct = null;
  }

  function incrementQuantity() {
      const input = document.getElementById('modalQuantity');
      const newValue = parseInt(input.value) + 1;
      input.value = newValue;
      document.getElementById('modalCartQuantity').value = newValue;
      document.getElementById('modalBuyQuantity').value = newValue;
  }

  function decrementQuantity() {
      const input = document.getElementById('modalQuantity');
      const currentValue = parseInt(input.value);
      if (currentValue > 1) {
          const newValue = currentValue - 1;
          input.value = newValue;
          document.getElementById('modalCartQuantity').value = newValue;
          document.getElementById('modalBuyQuantity').value = newValue;
      }
  }

  // Update quantity inputs when manually changed
  document.addEventListener('DOMContentLoaded', function() {
      const modalQuantity = document.getElementById('modalQuantity');
      if (modalQuantity) {
          modalQuantity.addEventListener('input', function() {
              const value = Math.max(1, parseInt(this.value) || 1);
              this.value = value;
              document.getElementById('modalCartQuantity').value = value;
              document.getElementById('modalBuyQuantity').value = value;
          });
      }

      // Close modal on escape key
      document.addEventListener('keydown', function(e) {
          if (e.key === 'Escape') {
              closeProductModal();
          }
      });

      // Lazy Loading Implementation
      let page = 1;
      let loading = false;
      let hasMore = true;
      const productsContainer = document.querySelector('.products-container .grid');
      const loadingIndicator = document.createElement('div');
      loadingIndicator.className = 'loading-indicator flex items-center justify-center p-4';
      loadingIndicator.innerHTML = `
          <div class="animate-spin rounded-full h-8 w-8 border-t-2 border-b-2 border-[#f0b739]"></div>
      `;

      // Function to show loading indicator
      function showLoading() {
          if (!document.querySelector('.loading-indicator')) {
              productsContainer.parentNode.appendChild(loadingIndicator);
          }
      }

      // Function to hide loading indicator
      function hideLoading() {
          const indicator = document.querySelector('.loading-indicator');
          if (indicator) {
              indicator.remove();
          }
      }

      // Function to load more products
      async function loadMoreProducts() {
          if (loading || !hasMore) return;
          
          loading = true;
          showLoading();

          // Get current filters and search params
          const urlParams = new URLSearchParams(window.location.search);
          urlParams.set('page', page + 1);
          urlParams.set('ajax', '1');

          try {
              const response = await fetch(`${window.location.pathname}?${urlParams.toString()}`);
              const data = await response.json();

              if (data.html) {
                  // Insert new products
                  const tempDiv = document.createElement('div');
                  tempDiv.innerHTML = data.html;
                  const newProducts = tempDiv.querySelectorAll('.group');
                  newProducts.forEach(product => {
                      productsContainer.appendChild(product);
                  });

                  page++;
                  hasMore = data.hasMore;

                  // Initialize product modals for new items
                  initializeProductModals(newProducts);
              } else {
                  hasMore = false;
              }
          } catch (error) {
              console.error('Error loading more products:', error);
          } finally {
              loading = false;
              hideLoading();
          }
      }

      // Initialize product modals for newly loaded items
      function initializeProductModals(products) {
          products.forEach(product => {
              const article = product.querySelector('article');
              if (article) {
                  const onclick = article.getAttribute('onclick');
                  if (onclick) {
                      article.addEventListener('click', () => {
                          eval(onclick);
                      });
                  }
              }
          });
      }

      // Infinite scroll handler
      function handleScroll() {
          if (loading) return;

          const scrollPosition = window.innerHeight + window.scrollY;
          const bodyHeight = document.documentElement.scrollHeight;

          if (scrollPosition >= bodyHeight - 1000 && hasMore) { // Load more when within 1000px of bottom
              loadMoreProducts();
          }
      }

      // Handle filter form submission
      function handleFilterSubmit(e) {
          e.preventDefault(); // Prevent form submission
          updateProductsWithFilters();
      }

      // Update URL without page reload
      function updateURL(params) {
          const url = new URL(window.location.href);
          params.forEach((value, key) => {
              if (value) {
                  url.searchParams.set(key, value);
              } else {
                  url.searchParams.delete(key);
              }
          });
          window.history.pushState({}, '', url);
      }

      // Handle filter changes
      async function updateProductsWithFilters() {
          // Show loading state
          loading = true;
          showLoading();
          
          // Reset pagination
          page = 1;
          hasMore = true;

          // Collect all filter values
          const filterForms = document.querySelectorAll('.filter-form');
          const formData = new FormData();
          const urlParams = new URLSearchParams();

          filterForms.forEach(form => {
              const formElements = form.elements;
              for (let i = 0; i < formElements.length; i++) {
                  const element = formElements[i];
                  if (element.name) {
                      if (element.type === 'checkbox') {
                          if (element.checked) {
                              formData.append(element.name, element.value);
                              urlParams.append(element.name, element.value);
                          }
                      } else {
                          formData.append(element.name, element.value);
                          urlParams.append(element.name, element.value);
                      }
                  }
              }
          });

          // Add ajax flag
          formData.append('ajax', '1');
          
          try {
              // Update URL without reload
              updateURL(urlParams);

              // Fetch filtered results
              const response = await fetch(`${window.location.pathname}?${urlParams.toString()}&ajax=1`);
              const data = await response.json();

              if (data.html) {
                  // Clear and update products container
                  productsContainer.innerHTML = '';
                  const tempDiv = document.createElement('div');
                  tempDiv.innerHTML = data.html;
                  const newProducts = tempDiv.querySelectorAll('.group');
                  newProducts.forEach(product => {
                      productsContainer.appendChild(product);
                  });

                  // Update total count if available
                  const totalCountElement = document.querySelector('[data-total-count]');
                  if (totalCountElement && data.total !== undefined) {
                      totalCountElement.textContent = `${data.total} products`;
                  }

                  // Initialize product modals for new items
                  initializeProductModals(newProducts);
                  
                  hasMore = data.hasMore;
              }
          } catch (error) {
              console.error('Error updating products:', error);
          } finally {
              loading = false;
              hideLoading();
          }
      }

      // Debounce function to prevent too many filter updates
      function debounce(func, wait) {
          let timeout;
          return function executedFunction(...args) {
              const later = () => {
                  clearTimeout(timeout);
                  func(...args);
              };
              clearTimeout(timeout);
              timeout = setTimeout(later, wait);
          };
      }

      // Attach scroll event listener
      window.addEventListener('scroll', handleScroll, { passive: true });

      // Attach filter change listeners with debounce
      const debouncedUpdate = debounce(updateProductsWithFilters, 500);
      document.querySelectorAll('.filter-form input, .filter-form select').forEach(input => {
          if (input.type === 'text' || input.type === 'search' || input.type === 'range') {
              input.addEventListener('input', debouncedUpdate);
          } else {
              input.addEventListener('change', updateProductsWithFilters);
          }
      });

      // Prevent form submissions
      document.querySelectorAll('.filter-form').forEach(form => {
          form.addEventListener('submit', handleFilterSubmit);
      });

      // Close modal when clicking outside
      document.getElementById('productModal')?.addEventListener('click', function(e) {
          if (e.target === this) {
              closeProductModal();
          }
      });
  });
</script>
@endpush

    <!-- External reels.js provides enhanced mobile navigation, scrolling, and sound handling -->
</body>
</html>
