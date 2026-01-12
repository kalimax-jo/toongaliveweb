@extends('layouts.app')

@section('title', 'Team Member Access - Toonga')

@section('body-class', 'bg-black text-white toonga-dark-theme')

@section('hide_header')
@endsection

@push('styles')
    @include('partials.mobile-site-header-assets')
    @include('partials.desktop-site-header-assets')
    <style>
        :root {
            --tm-bg: #07090c;
            --tm-panel: rgba(255,255,255,0.04);
            --tm-border: rgba(255,255,255,0.08);
            --tm-accent: #f3b93a;
            --tm-accent-2: #f7d166;
            --tm-muted: #9aa3ad;
        }

        .team-shell {
            min-height: calc(100vh - 4rem);
            background:
                radial-gradient(800px 420px at 12% -10%, rgba(243,185,58,0.18), transparent 60%),
                radial-gradient(600px 360px at 92% 5%, rgba(125,136,148,0.12), transparent 60%),
                linear-gradient(180deg, #080a0d 0%, #07090c 100%);
            color: #eef2f5;
        }

        .team-hero {
            display: grid;
            gap: 24px;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            align-items: center;
        }

        .hero-tag {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 12px;
            border-radius: 999px;
            background: rgba(243,185,58,0.12);
            border: 1px solid rgba(243,185,58,0.4);
            color: var(--tm-accent);
            font-size: 12px;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            font-weight: 700;
        }

        .hero-title {
            font-size: clamp(30px, 4.4vw, 56px);
            font-weight: 800;
            line-height: 1.08;
            color: #fef6d5;
            text-shadow: 0 12px 30px rgba(0,0,0,0.5);
        }

        .hero-title span {
            color: var(--tm-accent);
        }

        .hero-lead {
            font-size: clamp(15px, 1.7vw, 18px);
            color: #c8d0d8;
            line-height: 1.6;
        }

        .team-grid {
            margin-top: 36px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
        }

        .team-card {
            background: var(--tm-panel);
            border: 1px solid var(--tm-border);
            border-radius: 18px;
            padding: 20px;
            box-shadow: 0 16px 40px rgba(0,0,0,0.45);
            display: flex;
            flex-direction: column;
            gap: 14px;
            min-height: 220px;
            transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
        }

        .team-card:hover {
            transform: translateY(-6px);
            border-color: rgba(243,185,58,0.35);
            box-shadow: 0 20px 44px rgba(0,0,0,0.55);
        }

        .role-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            background: rgba(243,185,58,0.2);
            color: var(--tm-accent);
            font-size: 18px;
        }

        .role-title {
            font-size: 18px;
            font-weight: 700;
        }

        .role-desc {
            font-size: 13px;
            color: var(--tm-muted);
            line-height: 1.5;
        }

        .role-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: auto;
        }

        .role-chip {
            padding: 6px 10px;
            border-radius: 999px;
            border: 1px solid rgba(255,255,255,0.08);
            background: rgba(0,0,0,0.35);
            font-size: 11px;
            color: #d6dce3;
            font-weight: 600;
        }

        .role-action {
            display: inline-flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-top: 16px;
        }

        .role-btn {
            flex: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 14px;
            border-radius: 12px;
            background: linear-gradient(135deg, #fbbf24, #f3b93a);
            color: #111;
            font-weight: 700;
            font-size: 13px;
            border: 0;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .role-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(243,185,58,0.3);
        }

        .support-card {
            margin-top: 32px;
            padding: 20px;
            border-radius: 18px;
            border: 1px solid var(--tm-border);
            background: rgba(0,0,0,0.35);
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
            align-items: center;
            justify-content: space-between;
        }

        .support-card p {
            color: #c8d0d8;
            font-size: 14px;
        }

        .support-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 14px;
            border-radius: 12px;
            border: 1px solid rgba(243,185,58,0.4);
            color: var(--tm-accent);
            font-weight: 700;
            font-size: 13px;
            background: rgba(243,185,58,0.08);
        }
    </style>
@endpush

@section('content')
    @include('partials.mobile-site-header')
    @include('partials.site-header')

    <div class="team-shell">
        <div class="max-w-6xl mx-auto px-4 py-12">
            <section class="team-hero">
                <div class="space-y-4">
                    <span class="hero-tag">Team Member Access</span>
                    <h1 class="hero-title">Choose your portal <span>and get started</span>.</h1>
                    <p class="hero-lead">
                        One gateway for every Toonga team role. Pick the portal that matches your job and jump right in.
                    </p>
                </div>
                <div class="space-y-4">
                    <div class="team-card" style="background: rgba(243,185,58,0.08); border-color: rgba(243,185,58,0.35);">
                        <div class="role-icon"><i class="fas fa-compass"></i></div>
                        <div>
                            <div class="role-title">Need credentials?</div>
                            <p class="role-desc">If you don't have access yet, reach support and we will set up your portal.</p>
                        </div>
                        <a class="support-link" href="{{ route('support') }}">
                            <i class="fas fa-life-ring"></i> Contact support
                        </a>
                    </div>
                </div>
            </section>

            <section class="team-grid">
                <div class="team-card">
                    <div class="role-icon"><i class="fas fa-store"></i></div>
                    <div>
                        <div class="role-title">Vendor Portal</div>
                        <p class="role-desc">Manage products, orders, payouts, and storefront performance in one place.</p>
                    </div>
                    <div class="role-meta">
                        <span class="role-chip">Orders</span>
                        <span class="role-chip">Inventory</span>
                        <span class="role-chip">Payouts</span>
                    </div>
                    <div class="role-action">
                        <a class="role-btn" href="{{ route('vendor.login') }}"><i class="fas fa-arrow-right"></i> Vendor Login</a>
                    </div>
                </div>

                <div class="team-card">
                    <div class="role-icon"><i class="fas fa-briefcase"></i></div>
                    <div>
                        <div class="role-title">Sales Portal</div>
                        <p class="role-desc">Onboard vendors, create partners, and keep deals moving fast.</p>
                    </div>
                    <div class="role-meta">
                        <span class="role-chip">Onboarding</span>
                        <span class="role-chip">Offers</span>
                        <span class="role-chip">Reporting</span>
                    </div>
                    <div class="role-action">
                        <a class="role-btn" href="{{ route('sales.login') }}"><i class="fas fa-arrow-right"></i> Sales Login</a>
                    </div>
                </div>

                <div class="team-card">
                    <div class="role-icon"><i class="fas fa-truck"></i></div>
                    <div>
                        <div class="role-title">Driver Portal</div>
                        <p class="role-desc">See assignments, confirm deliveries, and keep your route organized.</p>
                    </div>
                    <div class="role-meta">
                        <span class="role-chip">Deliveries</span>
                        <span class="role-chip">Status</span>
                        <span class="role-chip">Support</span>
                    </div>
                    <div class="role-action">
                        <a class="role-btn" href="{{ route('driver.login') }}"><i class="fas fa-arrow-right"></i> Driver Login</a>
                    </div>
                </div>

                <div class="team-card">
                    <div class="role-icon"><i class="fas fa-handshake"></i></div>
                    <div>
                        <div class="role-title">Partner Portal</div>
                        <p class="role-desc">Create and manage partner offers with instant visibility across Toonga.</p>
                    </div>
                    <div class="role-meta">
                        <span class="role-chip">Offers</span>
                        <span class="role-chip">Campaigns</span>
                        <span class="role-chip">Insights</span>
                    </div>
                    <div class="role-action">
                        <a class="role-btn" href="{{ route('partner.login') }}"><i class="fas fa-arrow-right"></i> Partner Login</a>
                    </div>
                </div>
            </section>

            <section class="support-card">
                <div>
                    <h2 class="text-lg font-semibold text-white">Access issues?</h2>
                    <p>Tell us your role and we will help you get into the right portal.</p>
                </div>
                <a class="support-link" href="{{ route('support') }}">
                    <i class="fas fa-envelope"></i> Reach support
                </a>
            </section>
        </div>
    </div>
@endsection
