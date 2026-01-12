@once
    {{-- Mobile header assets (scoped). Hidden on desktop. --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --tmh-header-h: 54px;
            --tmh-bg: #000000;
            --tmh-border: rgba(55, 65, 81, 0.9);
            --tmh-accent: #f3b93a;
            --tmh-text: #e8eef1;
            --tmh-muted: #9ca3af;
            --tmh-ease: cubic-bezier(.21, .96, .35, 1);
            --tmh-trans: 220ms var(--tmh-ease);
            --tmh-trans-fast: 150ms var(--tmh-ease);
        }

        /* Only apply layout spacing on mobile/tablet */
        @media (max-width: 1023px) {
            body {
                padding-top: var(--tmh-header-h) !important;
            }
        }

        /* Hide this header system on desktop */
        @media (min-width: 1024px) {
            .tmh-header,
            .tmh-drawer-mask,
            .tmh-drawer {
                display: none !important;
            }
        }

        @media (min-width: 768px) and (max-width: 1023px) {
            :root { --tmh-header-h: 60px; }
        }

        .tmh-header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: var(--tmh-header-h);
            background: var(--tmh-bg);
            border-bottom: 1px solid rgba(15, 23, 42, 0.9);
            backdrop-filter: blur(18px);
            z-index: 200;
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.9);
        }

        .tmh-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 100%;
            padding: 0 10px;
        }

        .tmh-logo {
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 800;
            font-size: 18px;
            color: var(--tmh-accent);
            letter-spacing: .02em;
            text-decoration: none;
        }

        .tmh-logo img {
            width: 26px;
            height: 26px;
            border-radius: 9px;
            flex-shrink: 0;
        }

        .tmh-logo-text {
            display: flex;
            flex-direction: column;
            line-height: 1.1;
        }

        .tmh-logo-main {
            font-size: 15px;
            color: var(--tmh-accent);
        }

        .tmh-logo-sub {
            font-size: 10px;
            font-weight: 500;
            color: var(--tmh-muted);
            opacity: .9;
        }

        .tmh-actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .tmh-nav-toggle {
            width: 32px;
            height: 32px;
            background: var(--tmh-bg);
            border: 1px solid var(--tmh-border);
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #e5e7eb;
            cursor: pointer;
            transition: transform var(--tmh-trans-fast), border-color var(--tmh-trans-fast), color var(--tmh-trans-fast);
            box-shadow: 0 10px 26px rgba(0, 0, 0, 0.9);
        }

        .tmh-nav-toggle:active {
            transform: scale(0.96);
        }

        .tmh-drawer-mask {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.65);
            backdrop-filter: blur(6px);
            z-index: 250;
            opacity: 0;
            pointer-events: none;
            transition: opacity var(--tmh-trans);
        }

        .tmh-drawer-mask.is-open {
            opacity: 1;
            pointer-events: auto;
        }

        .tmh-drawer {
            position: fixed;
            top: var(--tmh-header-h);
            right: 0;
            bottom: 0;
            width: 82%;
            max-width: 380px;
            background: var(--tmh-bg);
            box-shadow: -30px 0 60px rgba(0, 0, 0, 0.98);
            transform: translateX(100%);
            transition: transform var(--tmh-trans);
            z-index: 300;
            display: flex;
            flex-direction: column;
        }

        .tmh-drawer.is-open {
            transform: translateX(0);
        }

        .tmh-drawer-scroller {
            flex: 1;
            overflow-y: auto;
            padding: 14px 14px 18px;
        }

        .tmh-drawer-title {
            font-size: 15px;
            font-weight: 800;
            color: #f9fafb;
            margin: 0 0 10px;
        }

        .tmh-section {
            margin-top: 12px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .tmh-section-heading {
            margin: 14px 2px 0;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .16em;
            color: #6b7280;
        }

        .tmh-link {
            position: relative;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 11px 11px 11px 12px;
            border-radius: 14px;
            color: var(--tmh-text);
            border: 1px solid rgba(31, 41, 55, 0.9);
            font-size: 13px;
            background: var(--tmh-bg);
            box-shadow: 0 16px 40px rgba(0, 0, 0, 0.95);
            transition: transform var(--tmh-trans-fast), border-color var(--tmh-trans-fast);
            text-decoration: none;
        }

        button.tmh-link {
            width: 100%;
            text-align: left;
            cursor: pointer;
            font: inherit;
        }

        .tmh-link:active {
            transform: scale(0.99);
        }

        .tmh-icon {
            width: 26px;
            height: 26px;
            border-radius: 999px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--tmh-bg);
            border: 1px solid rgba(148, 163, 184, 0.65);
            flex-shrink: 0;
        }

        .tmh-icon i {
            font-size: 13px;
            color: var(--tmh-accent);
        }

        .tmh-text {
            display: flex;
            flex-direction: column;
            gap: 2px;
            min-width: 0;
        }

        .tmh-title {
            font-size: 13px;
            font-weight: 600;
            color: #f9fafb;
        }

        .tmh-caption {
            font-size: 11px;
            color: var(--tmh-muted);
        }

        @media (max-width: 360px) {
            .tmh-logo-text { display: none; }
            .tmh-logo img { width: 28px; height: 28px; }
        }

        /* Footer (scoped) */
        :root {
            --tmf-bg: var(--tmh-bg, #000000);
            --tmf-accent: var(--tmh-accent, #f3b93a);
            --tmf-muted: var(--tmh-muted, #9ca3af);
            --tmf-container: 820px;
            --tmf-ease: var(--tmh-ease, cubic-bezier(.21, .96, .35, 1));
        }

        .tmf-footer {
            background: var(--tmf-bg);
            border-top: 1px solid rgba(243, 185, 58, 0.15);
            padding: 22px 0 14px;
            margin-top: 48px;
            color: #e8eef1;
        }

        .tmf-inner {
            max-width: var(--tmf-container);
            margin: 0 auto;
            padding: 0 16px;
            text-align: center;
        }

        .tmf-brand {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 10px;
        }

        .tmf-brand img {
            width: 28px;
            height: 28px;
            border-radius: 8px;
        }

        .tmf-brand-text {
            display: flex;
            flex-direction: column;
            gap: 1px;
            text-align: left;
        }

        .tmf-brand-name {
            font-size: 15px;
            font-weight: 800;
            color: var(--tmf-accent);
            letter-spacing: .02em;
        }

        .tmf-brand-tagline {
            font-size: 10px;
            color: var(--tmf-muted);
            font-weight: 500;
            opacity: .95;
        }

        .tmf-desc {
            font-size: 11px;
            color: var(--tmf-muted);
            line-height: 1.5;
            margin: 0 auto 18px;
            max-width: 600px;
        }

        .tmf-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px 12px;
            margin-bottom: 18px;
            text-align: left;
        }

        .tmf-section--full {
            grid-column: 1 / -1;
        }

        .tmf-title {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .1em;
            color: #f9fafb;
            margin-bottom: 8px;
        }

        .tmf-links {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .tmf-link {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 11px;
            color: var(--tmf-muted);
            text-decoration: none;
            padding: 2px 0;
            transition: color 150ms var(--tmf-ease);
        }

        .tmf-link i {
            font-size: 9px;
            color: var(--tmf-accent);
            width: 14px;
            flex-shrink: 0;
        }

        .tmf-link:active {
            color: var(--tmf-accent);
        }

        .tmf-bottom {
            padding-top: 12px;
            border-top: 1px solid rgba(243, 185, 58, 0.1);
        }

        .tmf-copy {
            font-size: 10px;
            color: rgba(139, 147, 160, 0.95);
            line-height: 1.5;
            margin: 0;
        }

        .tmf-inline {
            display: flex;
            gap: 10px;
            justify-content: center;
            flex-wrap: wrap;
            margin-top: 10px;
        }

        .tmf-inline-link {
            font-size: 10px;
            color: var(--tmf-muted);
            text-decoration: none;
            transition: color 150ms var(--tmf-ease);
        }

        .tmf-inline-link:active {
            color: var(--tmf-accent);
        }

        @media (min-width: 600px) {
            .tmf-grid {
                grid-template-columns: 1fr 1fr 1fr;
                max-width: 800px;
                margin-left: auto;
                margin-right: auto;
            }
            .tmf-section--full { grid-column: auto; }
        }

        /* Shared dark theme (scoped) — opt-in via body.toonga-dark-theme */
        body.toonga-dark-theme {
            --bg: #000000;
            --bg-elevated: #000000;
            --bg-deep: #000000;
            --glass: rgba(255, 255, 255, 0.04);
            --glass-soft: rgba(255, 255, 255, 0.02);
            --accent: #f3b93a;
            --accent-strong: #fbbf24;
            --accent-glow: rgba(243, 185, 58, 0.38);
            --muted: #8b93a0;
            --muted-soft: #aeb6bd;
            --error: #f87171;
            --focus-color: rgba(243, 185, 58, 0.14);
            --shadow-soft: 0 14px 40px rgba(0, 0, 0, 0.75);
            --shadow-strong: 0 22px 55px rgba(0, 0, 0, 0.9);

            background: var(--bg) !important;
            color: #e8eef1;
        }

        body.toonga-dark-theme .legal-page,
        body.toonga-dark-theme .page-shell {
            background: radial-gradient(circle at top, rgba(243, 185, 58, 0.18), transparent 35%), var(--bg) !important;
            color: #e8eef1;
        }

        body.toonga-dark-theme .legal-page a,
        body.toonga-dark-theme .page-shell a {
            color: var(--accent) !important;
        }

        body.toonga-dark-theme .legal-page a:hover,
        body.toonga-dark-theme .page-shell a:hover {
            color: var(--accent-strong) !important;
        }
    </style>
@endonce
