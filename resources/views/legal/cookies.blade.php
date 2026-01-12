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
            <h1 class="text-3xl font-extrabold text-white">Cookie Policy</h1>
            <p class="text-gray-300">
                This Cookie Policy explains how Toonga uses cookies and similar technologies on our website. These technologies help the site work properly,
                keep it secure, remember preferences, and improve performance.
            </p>
        </header>

        <div class="grid gap-4 md:grid-cols-3">
            <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                <p class="text-xs uppercase tracking-wider text-gray-400">Essential</p>
                <p class="mt-2 text-gray-300">Sign‑in, sessions, and security protections.</p>
            </div>
            <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                <p class="text-xs uppercase tracking-wider text-gray-400">Preferences</p>
                <p class="mt-2 text-gray-300">Remember settings like language and choices.</p>
            </div>
            <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                <p class="text-xs uppercase tracking-wider text-gray-400">Analytics</p>
                <p class="mt-2 text-gray-300">Understand usage to improve performance.</p>
            </div>
        </div>

        <div class="grid gap-6">
            <section class="rounded-2xl border border-white/10 bg-white/5 p-6">
                <h2 class="text-xl font-semibold">1. What are cookies?</h2>
                <p class="mt-3 text-gray-300">
                    Cookies are small text files stored on your device when you visit a website. They help websites remember information about your visit (for example, your session,
                    language preferences, or whether you are signed in).
                </p>
                <p class="mt-3 text-gray-300">
                    Similar technologies may include local storage, pixel tags, and device identifiers used for analytics and security.
                </p>
            </section>

            <section class="rounded-2xl border border-white/10 bg-white/5 p-6">
                <h2 class="text-xl font-semibold">2. How we use cookies</h2>
                <p class="mt-3 text-gray-300">
                    We use cookies to keep you signed in (when applicable), improve site performance, understand usage patterns, and enhance your experience.
                    We aim to use the minimum cookies necessary to deliver a reliable and secure service.
                </p>
                <div class="mt-4 grid gap-3 md:grid-cols-3">
                    <div class="rounded-xl border border-white/10 bg-black/20 p-4">
                        <p class="text-gray-200 font-semibold">Essential</p>
                        <p class="mt-1 text-gray-300">Security, session management, and navigation.</p>
                    </div>
                    <div class="rounded-xl border border-white/10 bg-black/20 p-4">
                        <p class="text-gray-200 font-semibold">Preferences</p>
                        <p class="mt-1 text-gray-300">Remember choices like language or settings.</p>
                    </div>
                    <div class="rounded-xl border border-white/10 bg-black/20 p-4">
                        <p class="text-gray-200 font-semibold">Analytics</p>
                        <p class="mt-1 text-gray-300">Understand what pages and features are useful.</p>
                    </div>
                </div>
                <div class="mt-4 rounded-xl border border-[#f3b93a]/25 bg-black/20 p-4">
                    <p class="text-gray-300">Some features may not work correctly if you disable essential cookies.</p>
                </div>
            </section>

            <section class="rounded-2xl border border-white/10 bg-white/5 p-6">
                <h2 class="text-xl font-semibold">3. Third‑party cookies</h2>
                <p class="mt-3 text-gray-300">
                    Some cookies may be set by third parties (for example, analytics providers, embedded content, or payment-related flows depending on how you use the site).
                    These providers may collect data according to their own policies.
                </p>
                <p class="mt-3 text-gray-300">
                    Where we use third parties, we aim to work with reputable providers and share only what is necessary for the relevant service.
                </p>
            </section>

            <section class="rounded-2xl border border-white/10 bg-white/5 p-6">
                <h2 class="text-xl font-semibold">4. Managing cookies</h2>
                <p class="mt-3 text-gray-300">
                    You can control cookies through your browser settings. Disabling cookies may impact some site functionality.
                </p>
                <ul class="mt-4 space-y-2 text-gray-300 list-disc pl-5">
                    <li>Clear cookies in your browser settings to remove existing cookies.</li>
                    <li>Block cookies (or third‑party cookies) to reduce tracking.</li>
                    <li>Use private browsing modes to limit stored data between sessions.</li>
                </ul>
                <p class="mt-4 text-gray-300">
                    If you choose to block cookies entirely, you may need to sign in again more often and certain pages may not load as expected.
                </p>
            </section>

            <div class="grid gap-6 md:grid-cols-2">
                <section class="rounded-2xl border border-white/10 bg-white/5 p-6">
                    <h2 class="text-xl font-semibold">5. More information</h2>
                    <p class="mt-3 text-gray-300">
                        For more about how we handle personal data, see our <a class="text-indigo-400 hover:text-indigo-300" href="{{ route('privacy') }}">Privacy Policy</a>.
                    </p>
                </section>

                <section class="rounded-2xl border border-white/10 bg-white/5 p-6">
                    <h2 class="text-xl font-semibold">6. Contact</h2>
                    <p class="mt-3 text-gray-300">
                        Questions about cookies or tracking? Contact us at <a href="mailto:support@toonga.app" class="text-indigo-400 hover:text-indigo-300">support@toonga.app</a>.
                    </p>
                </section>
            </div>
        </div>
    </div>

    @include('legal.partials.footer')
@endsection
