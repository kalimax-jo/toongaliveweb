@extends('layouts.app')

@section('body-class', 'bg-black text-white toonga-dark-theme')

@section('hide_header')
@endsection

@php
    $user = auth()->user();
    $userName = $user ? $user->name : 'Guest';
    $initials = collect(explode(' ', trim($userName)))
        ->filter()
        ->map(fn($part) => strtoupper(substr($part, 0, 1)))
        ->take(2)
        ->implode('');
@endphp

@push('styles')
    @include('partials.mobile-site-header-assets')
    @include('partials.desktop-site-header-assets')
    <style>
        .page-shell {
            min-height: calc(100vh - 4rem);
            background: radial-gradient(circle at top, rgba(243, 185, 58, 0.18), transparent 35%), #000000;
            color: #e8eef1;
        }

        .page-shell header h1 {
            color: #fef6d5;
            text-shadow: 0 4px 18px rgba(0, 0, 0, 0.6);
        }

        .page-shell section h2 {
            color: #f3b93a;
        }

        .page-header {
            position: sticky;
            top: 0;
            z-index: 50;
            background: #050505;
            backdrop-filter: blur(8px);
        }

        .page-header {
            display: none !important;
        }
    </style>
@endpush

@section('content')
    @include('partials.mobile-site-header')
    @include('partials.site-header')
    <header class="page-header flex items-center justify-between px-6 py-3 shadow-sm border-b border-[#f3b93a] bg-[#050505]">
        <div class="flex items-center gap-3">
            <a href="/" class="flex items-center gap-3">
                <img src="{{ asset('image/logo.png') }}" alt="Toonga logo" class="w-10 h-10 rounded-2xl border-2 border-[#f3b93a] shadow-lg">
                <div>
                    <p class="text-lg font-semibold tracking-wide text-white m-0">Toonga</p>
                    <p class="text-xs uppercase tracking-widest text-[#f3b93a] m-0">Marketplace</p>
                </div>
            </a>
        </div>
        <div class="flex items-center gap-3">
            <div class="text-right">
                <p class="text-sm font-semibold text-white m-0">{{ $userName }}</p>
                <p class="text-xs text-[#f3b93a] m-0">My Profile</p>
            </div>
            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-[#f97316] to-[#f3b93a] flex items-center justify-center text-white font-semibold shadow-lg">
                {{ $initials ?: 'JD' }}
            </div>
        </div>
    </header>

    <div class="page-shell max-w-5xl mx-auto px-4 py-12 space-y-8">
        <header class="space-y-4">
            <p class="text-sm uppercase tracking-wider text-[#f3b93a]">Toonga</p>
            <h1 class="text-3xl font-extrabold text-white">About Us</h1>
            <p class="text-gray-300">
                Toonga is a marketplace built to help customers shop smarter and vendors reach more buyers—online and in-person. We bring together everyday products, experiences, and payments in one place.
            </p>
        </header>

        <div class="grid gap-4 md:grid-cols-3">
            <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                <h2 class="text-lg font-semibold text-[#f3b93a]">Our mission</h2>
                <p class="mt-2 text-gray-300">
                    We want shopping to be simple, transparent, and rewarding—clear offers, easy checkout, reliable support, and a platform that helps both customers and vendors succeed.
                </p>
            </div>
            <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                <h2 class="text-lg font-semibold text-[#f3b93a]">What we do</h2>
                <p class="mt-2 text-gray-300">We connect customers to products, offers, and lifestyle experiences while supporting vendors with tools for sales, visibility, and payments.</p>
                <ul class="mt-3 space-y-2 text-gray-300 list-disc pl-5">
                    <li>Shop products from multiple vendors.</li>
                    <li>Discover Nightlife offers and tickets via Reels.</li>
                    <li>Checkout using available payment options.</li>
                </ul>
            </div>
            <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                <h2 class="text-lg font-semibold text-[#f3b93a]">Trust & safety</h2>
                <p class="mt-2 text-gray-300">
                    We monitor for abuse, improve security, and respond to reports so the platform stays reliable. Platform rules are covered in our
                    <a class="text-indigo-400 hover:text-indigo-300" href="{{ route('terms') }}">Terms of Service</a>.
                </p>
            </div>
        </div>

        <div class="grid gap-6 md:grid-cols-2">
            <section class="rounded-2xl border border-white/10 bg-white/5 p-6">
                <h2 class="text-xl font-semibold">How the marketplace works</h2>
                <p class="mt-3 text-gray-300">
                    Toonga connects customers and independent vendors. Vendors manage listings, pricing, and fulfillment. We provide the marketplace experience,
                    ordering flow, and support tools.
                </p>
                <div class="mt-4 grid gap-3">
                    <div class="rounded-xl border border-white/10 bg-black/20 p-4">
                        <p class="text-gray-200 font-semibold">1) Browse</p>
                        <p class="mt-1 text-gray-300">Explore categories, offers, and experiences from different vendors.</p>
                    </div>
                    <div class="rounded-xl border border-white/10 bg-black/20 p-4">
                        <p class="text-gray-200 font-semibold">2) Checkout</p>
                        <p class="mt-1 text-gray-300">Add to cart and pay using the available methods shown at checkout.</p>
                    </div>
                    <div class="rounded-xl border border-white/10 bg-black/20 p-4">
                        <p class="text-gray-200 font-semibold">3) Track & support</p>
                        <p class="mt-1 text-gray-300">Follow updates and contact support if something goes wrong.</p>
                    </div>
                </div>
            </section>

            <section class="rounded-2xl border border-white/10 bg-white/5 p-6">
                <h2 class="text-xl font-semibold">Cashback and miles</h2>
                <div class="mt-3 rounded-xl border border-[#f3b93a]/30 bg-black/20 p-4">
                    <p class="text-gray-300">
                        Some purchases may be eligible for cashback or miles. Eligibility and amounts can depend on the offer, vendor, category, and campaign rules.
                        Where applicable, you’ll see cashback/miles messaging on the product, offer, or checkout flow.
                    </p>
                </div>
                <p class="mt-4 text-gray-300">
                    We aim to keep these rewards transparent—if you don’t see cashback or miles listed, assume the purchase is not currently eligible.
                </p>
            </section>
        </div>

        <section class="rounded-2xl border border-white/10 bg-white/5 p-6">
            <h2 class="text-xl font-semibold">For vendors and partners</h2>
            <p class="mt-3 text-gray-300">
                Toonga helps vendors reach customers through listings, promotions, and discovery experiences. If you want to sell products, list experiences, or partner with Toonga,
                contact us so we can guide you through onboarding.
            </p>
            <div class="mt-4 grid gap-3 md:grid-cols-2">
                <div class="rounded-xl border border-white/10 bg-black/20 p-4">
                    <p class="text-gray-200 font-semibold">What to send</p>
                    <ul class="mt-2 space-y-2 text-gray-300 list-disc pl-5">
                        <li>Business name and category</li>
                        <li>Location and operating hours (if applicable)</li>
                        <li>What you want to list (products, tickets, offers)</li>
                    </ul>
                </div>
                <div class="rounded-xl border border-white/10 bg-black/20 p-4">
                    <p class="text-gray-200 font-semibold">Best contact channel</p>
                    <p class="mt-2 text-gray-300">
                        Use the <a class="text-indigo-400 hover:text-indigo-300" href="{{ route('contact') }}">Contact</a> page and mention “Partnership” in your message.
                    </p>
                </div>
            </div>
        </section>

        <section class="rounded-2xl border border-white/10 bg-white/5 p-6">
            <h2 class="text-xl font-semibold">Need help?</h2>
            <p class="mt-3 text-gray-300">
                Visit <a class="text-indigo-400 hover:text-indigo-300" href="{{ route('support') }}">Support</a>, check our <a class="text-indigo-400 hover:text-indigo-300" href="{{ route('faq') }}">FAQ</a>,
                or <a class="text-indigo-400 hover:text-indigo-300" href="{{ route('contact') }}">contact us</a>.
            </p>
        </section>
    </div>

    @include('legal.partials.footer')
@endsection
