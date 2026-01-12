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
        .legal-page {
            min-height: calc(100vh - 4rem);
            background: radial-gradient(circle at top, rgba(243, 185, 58, 0.18), transparent 35%), #000000;
            color: #e8eef1;
        }

        .legal-page header h1 {
            color: #fef6d5;
            text-shadow: 0 4px 18px rgba(0, 0, 0, 0.6);
        }

        .legal-page section h2 {
            color: #f3b93a;
        }

        .legal-header {
            position: sticky;
            top: 0;
            z-index: 50;
            background: #050505;
            backdrop-filter: blur(8px);
        }

        .legal-header {
            display: none !important;
        }
    </style>
@endpush

@section('content')
    @include('partials.mobile-site-header')
    @include('partials.site-header')
    <header class="legal-header flex items-center justify-between px-6 py-3 shadow-sm border-b border-[#f3b93a] bg-[#050505]">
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

    <div class="legal-page max-w-5xl mx-auto px-4 py-12 space-y-8">
        <header class="space-y-4">
            <p class="text-sm uppercase tracking-wider text-[#f3b93a]">Legal</p>
            <h1 class="text-3xl font-extrabold text-white">Legal & Policies</h1>
            <p class="text-gray-300">
                Welcome to Toonga’s legal hub. This page links to our policies and explains, in plain language, what each one covers so you can quickly find the right information.
            </p>
        </header>

        <div class="rounded-2xl border border-[#f3b93a]/25 bg-white/5 p-6">
            <p class="text-gray-300">
                If you need help with an order, payment, login, or tickets, go straight to
                <a class="text-indigo-400 hover:text-indigo-300" href="{{ route('support') }}">Support</a>.
            </p>
        </div>

        <div class="grid gap-6 md:grid-cols-2">
            <section class="rounded-2xl border border-white/10 bg-white/5 p-6">
                <h2 class="text-xl font-semibold">1. Overview</h2>
                <p class="mt-3 text-gray-300">
                    Toonga is a marketplace platform that connects customers with independent vendors and partners. Our policies describe how the platform works,
                    what you can expect when you browse and purchase, and how we handle personal data and website technologies.
                </p>
                <div class="mt-4 rounded-xl border border-white/10 bg-black/20 p-4">
                    <p class="text-gray-200 font-semibold">How these documents work together</p>
                    <p class="mt-1 text-gray-300">
                        The Terms set the rules for using Toonga, the Privacy Policy explains how we handle personal data, and the Cookie Policy focuses on cookies and similar technologies.
                    </p>
                </div>
            </section>

            <section class="rounded-2xl border border-white/10 bg-white/5 p-6">
                <h2 class="text-xl font-semibold">2. Policies</h2>
                <div class="mt-4 grid gap-3">
                    <a class="block rounded-xl border border-white/10 bg-black/20 p-4 hover:border-[#f3b93a]/40" href="{{ route('terms') }}">
                        <p class="text-gray-200 font-semibold">Terms of Service</p>
                        <p class="mt-1 text-gray-300">Rules for using the platform, including accounts, purchases, and acceptable use.</p>
                    </a>
                    <a class="block rounded-xl border border-white/10 bg-black/20 p-4 hover:border-[#f3b93a]/40" href="{{ route('privacy') }}">
                        <p class="text-gray-200 font-semibold">Privacy Policy</p>
                        <p class="mt-1 text-gray-300">What we collect, why we collect it, how we use it, and your choices.</p>
                    </a>
                    <a class="block rounded-xl border border-white/10 bg-black/20 p-4 hover:border-[#f3b93a]/40" href="{{ route('cookies') }}">
                        <p class="text-gray-200 font-semibold">Cookie Policy</p>
                        <p class="mt-1 text-gray-300">How cookies and similar technologies work and how to manage them.</p>
                    </a>
                    <a class="block rounded-xl border border-white/10 bg-black/20 p-4 hover:border-[#f3b93a]/40" href="{{ route('data.deletion') }}">
                        <p class="text-gray-200 font-semibold">Request Data Deletion</p>
                        <p class="mt-1 text-gray-300">Steps to request deletion and what may be retained for legal/security reasons.</p>
                    </a>
                </div>
            </section>
        </div>

        <section class="rounded-2xl border border-white/10 bg-white/5 p-6">
            <h2 class="text-xl font-semibold">3. Support</h2>
            <div class="mt-4 grid gap-3 md:grid-cols-3">
                <a class="block rounded-xl border border-white/10 bg-black/20 p-4 hover:border-[#f3b93a]/40" href="{{ route('support') }}">
                    <p class="text-gray-200 font-semibold">Support</p>
                    <p class="mt-1 text-gray-300">Help for orders, payments, login, and tickets.</p>
                </a>
                <a class="block rounded-xl border border-white/10 bg-black/20 p-4 hover:border-[#f3b93a]/40" href="{{ route('faq') }}">
                    <p class="text-gray-200 font-semibold">FAQ</p>
                    <p class="mt-1 text-gray-300">Quick answers to common questions.</p>
                </a>
                <a class="block rounded-xl border border-white/10 bg-black/20 p-4 hover:border-[#f3b93a]/40" href="{{ route('contact') }}">
                    <p class="text-gray-200 font-semibold">Contact</p>
                    <p class="mt-1 text-gray-300">Reach the team for support or partnerships.</p>
                </a>
            </div>
            <p class="mt-4 text-gray-300">
                For the fastest help, include your account phone/email and any order number when contacting support.
            </p>
        </section>

        <div class="grid gap-6 md:grid-cols-2">
            <section class="rounded-2xl border border-white/10 bg-white/5 p-6">
                <h2 class="text-xl font-semibold">4. What you’ll find here</h2>
                <ul class="mt-4 space-y-2 text-gray-300 list-disc pl-5">
                    <li><span class="text-gray-200 font-semibold">Clear expectations</span> for buyers, vendors, and visitors.</li>
                    <li><span class="text-gray-200 font-semibold">Data and privacy</span> details, including what we collect and why.</li>
                    <li><span class="text-gray-200 font-semibold">Cookies</span> and tracking preferences for web experiences.</li>
                    <li><span class="text-gray-200 font-semibold">Help channels</span> for orders, payments, login, and tickets.</li>
                    <li><span class="text-gray-200 font-semibold">Account deletion</span> guidance and what happens after you request it.</li>
                </ul>
            </section>

            <section class="rounded-2xl border border-white/10 bg-white/5 p-6">
                <h2 class="text-xl font-semibold">5. Key definitions</h2>
                <p class="mt-3 text-gray-300">
                    You’ll see these words across multiple pages:
                </p>
                <div class="mt-4 grid gap-3">
                    <div class="rounded-xl border border-white/10 bg-black/20 p-4">
                        <p class="text-gray-200 font-semibold">Platform</p>
                        <p class="mt-1 text-gray-300">The Toonga website and mobile applications.</p>
                    </div>
                    <div class="rounded-xl border border-white/10 bg-black/20 p-4">
                        <p class="text-gray-200 font-semibold">Vendor</p>
                        <p class="mt-1 text-gray-300">An independent seller listing products or offers.</p>
                    </div>
                    <div class="rounded-xl border border-white/10 bg-black/20 p-4">
                        <p class="text-gray-200 font-semibold">Partner</p>
                        <p class="mt-1 text-gray-300">A provider of experiences or services (for example, tickets).</p>
                    </div>
                    <div class="rounded-xl border border-white/10 bg-black/20 p-4">
                        <p class="text-gray-200 font-semibold">You/User</p>
                        <p class="mt-1 text-gray-300">Anyone browsing or using Toonga.</p>
                    </div>
                </div>
            </section>
        </div>

        <section class="rounded-2xl border border-white/10 bg-white/5 p-6">
            <h2 class="text-xl font-semibold">6. Need fast help?</h2>
            <p class="mt-3 text-gray-300">
                Start with <a class="text-indigo-400 hover:text-indigo-300" href="{{ route('support') }}">Support</a>.
                For common questions, check <a class="text-indigo-400 hover:text-indigo-300" href="{{ route('faq') }}">FAQ</a>.
                You can also email <a class="text-indigo-400 hover:text-indigo-300" href="mailto:support@toonga.app">support@toonga.app</a>.
            </p>
        </section>
    </div>

    @include('legal.partials.footer')
@endsection
