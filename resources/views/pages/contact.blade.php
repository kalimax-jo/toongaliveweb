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
            <p class="text-sm uppercase tracking-wider text-[#f3b93a]">Support</p>
            <h1 class="text-3xl font-extrabold text-white">Contact</h1>
            <p class="text-gray-300">Reach the Toonga team for support, partnerships, or general questions. If you’re contacting us about an order, include your order number for faster help.</p>
        </header>

        <div class="grid gap-4 md:grid-cols-3">
            <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                <p class="text-xs uppercase tracking-wider text-gray-400">Phone</p>
                <a class="mt-2 block text-lg font-semibold text-indigo-400 hover:text-indigo-300" href="tel:1111">1111</a>
                <p class="mt-2 text-gray-300">Best for quick guidance and urgent issues.</p>
            </div>
            <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                <p class="text-xs uppercase tracking-wider text-gray-400">Email</p>
                <a class="mt-2 block text-lg font-semibold text-indigo-400 hover:text-indigo-300" href="mailto:support@toonga.app">support@toonga.app</a>
                <p class="mt-2 text-gray-300">Best for detailed reports and attachments.</p>
            </div>
            <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                <p class="text-xs uppercase tracking-wider text-gray-400">Location</p>
                <p class="mt-2 text-lg font-semibold text-white">Kigali, Rwanda</p>
                <p class="mt-2 text-gray-300">Serving customers and partners across the region.</p>
            </div>
        </div>

        <div class="grid gap-6 md:grid-cols-2">
            <section class="rounded-2xl border border-white/10 bg-white/5 p-6">
                <h2 class="text-xl font-semibold">When to contact us</h2>
                <p class="mt-3 text-gray-300">
                    Contact us for login issues, orders, payments, deliveries, refunds, tickets, or partnerships.
                    If your question is quick, you may find an answer faster in the <a class="text-indigo-400 hover:text-indigo-300" href="{{ route('faq') }}">FAQ</a>.
                </p>
                <div class="mt-4 rounded-xl border border-white/10 bg-black/20 p-4">
                    <p class="text-gray-200 font-semibold">Fastest path</p>
                    <p class="mt-1 text-gray-300">If you have an order issue, include the order number in your first message.</p>
                </div>
            </section>

            <section class="rounded-2xl border border-white/10 bg-white/5 p-6">
                <h2 class="text-xl font-semibold">What to include</h2>
                <ul class="mt-3 space-y-2 text-gray-300 list-disc pl-5">
                    <li>Your name and the phone/email used on your account</li>
                    <li>Order number (if this is about a purchase or delivery)</li>
                    <li>Vendor name and item name (if applicable)</li>
                    <li>Screenshots or error messages (for bugs and errors)</li>
                </ul>
                <p class="mt-4 text-gray-300">
                    Clear details help us investigate quickly and reduce back‑and‑forth.
                </p>
            </section>
        </div>

        <section class="rounded-2xl border border-white/10 bg-white/5 p-6">
            <h2 class="text-xl font-semibold">Common reasons to contact us</h2>
            <div class="mt-4 grid gap-3 md:grid-cols-2">
                <div class="rounded-xl border border-white/10 bg-black/20 p-4">
                    <p class="text-gray-200 font-semibold">Account</p>
                    <ul class="mt-2 space-y-2 text-gray-300 list-disc pl-5">
                        <li>Login/account access issues</li>
                        <li>Verification questions</li>
                        <li>Suspicious activity reports</li>
                    </ul>
                </div>
                <div class="rounded-xl border border-white/10 bg-black/20 p-4">
                    <p class="text-gray-200 font-semibold">Orders & payments</p>
                    <ul class="mt-2 space-y-2 text-gray-300 list-disc pl-5">
                        <li>Order status, delivery, cancellations, or refunds</li>
                        <li>Payment troubleshooting (MoMo, cards, Toonga Pay)</li>
                        <li>Receipts and payment verification</li>
                    </ul>
                </div>
                <div class="rounded-xl border border-white/10 bg-black/20 p-4">
                    <p class="text-gray-200 font-semibold">Nightlife</p>
                    <ul class="mt-2 space-y-2 text-gray-300 list-disc pl-5">
                        <li>Tickets and entry issues</li>
                        <li>Reels and nightlife listings</li>
                        <li>Event details and availability</li>
                    </ul>
                </div>
                <div class="rounded-xl border border-white/10 bg-black/20 p-4">
                    <p class="text-gray-200 font-semibold">Partnerships</p>
                    <ul class="mt-2 space-y-2 text-gray-300 list-disc pl-5">
                        <li>Sell products on Toonga</li>
                        <li>List experiences and offers</li>
                        <li>Business and collaboration inquiries</li>
                    </ul>
                </div>
            </div>
        </section>

        <div class="grid gap-6 md:grid-cols-2">
            <section class="rounded-2xl border border-white/10 bg-white/5 p-6">
                <h2 class="text-xl font-semibold">Response expectations</h2>
                <p class="mt-3 text-gray-300">
                    We aim to respond as quickly as possible. Some issues (such as payment verification, refunds, or disputes) may require additional checks with partners or vendors.
                    If your request is urgent, include “URGENT” in the subject and provide clear details.
                </p>
            </section>

            <section class="rounded-2xl border border-white/10 bg-white/5 p-6">
                <h2 class="text-xl font-semibold">Privacy & data requests</h2>
                <p class="mt-3 text-gray-300">
                    For privacy, account deletion, or data access questions, review our
                    <a class="text-indigo-400 hover:text-indigo-300" href="{{ route('privacy') }}">Privacy Policy</a>.
                    To request deletion, use the <a class="text-indigo-400 hover:text-indigo-300" href="{{ route('data.deletion') }}">Request Data Deletion</a> page.
                </p>
                <p class="mt-4 text-gray-300">
                    For general questions, start with the <a class="text-indigo-400 hover:text-indigo-300" href="{{ route('faq') }}">FAQ</a>.
                </p>
            </section>
        </div>
    </div>

    @include('legal.partials.footer')
@endsection
