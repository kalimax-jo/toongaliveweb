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
            <h1 class="text-3xl font-extrabold text-white">Request Data Deletion</h1>
            <p class="text-gray-300">
                You can request deletion of your Toonga account and associated personal data. This page explains how to submit a request,
                what happens after you submit it, what we delete, and what we may need to retain for legal, accounting, and security reasons.
            </p>
        </header>

        <div class="rounded-2xl border border-[#f3b93a]/25 bg-white/5 p-6">
            <p class="text-gray-300">
                To submit a request, email <a class="text-indigo-400 hover:text-indigo-300" href="mailto:support@toonga.app">support@toonga.app</a>.
                For security, contact us from the email/phone linked to your account.
            </p>
        </div>

        <div class="grid gap-6">
            <section class="rounded-2xl border border-white/10 bg-white/5 p-6">
                <h2 class="text-xl font-semibold">1. How to request deletion</h2>
                <div class="mt-4 grid gap-3 md:grid-cols-3">
                    <div class="rounded-xl border border-white/10 bg-black/20 p-4">
                        <p class="text-gray-200 font-semibold">Step 1</p>
                        <p class="mt-1 text-gray-300">Email <a class="text-indigo-400 hover:text-indigo-300" href="mailto:support@toonga.app">support@toonga.app</a>.</p>
                    </div>
                    <div class="rounded-xl border border-white/10 bg-black/20 p-4">
                        <p class="text-gray-200 font-semibold">Step 2</p>
                        <p class="mt-1 text-gray-300">Use the email/phone linked to your account.</p>
                    </div>
                    <div class="rounded-xl border border-white/10 bg-black/20 p-4">
                        <p class="text-gray-200 font-semibold">Step 3</p>
                        <p class="mt-1 text-gray-300">Share the details we need to verify ownership.</p>
                    </div>
                </div>
                <ul class="mt-4 space-y-2 text-gray-300 list-disc pl-5">
                    <li>Provide your account identifier (email/phone) and a short description of your request.</li>
                    <li>If you cannot access your account, explain what changed (lost number, locked email) so we can guide verification.</li>
                    <li>We may request additional verification before we process deletion to prevent unauthorized requests.</li>
                </ul>
            </section>

            <section class="rounded-2xl border border-white/10 bg-white/5 p-6">
                <h2 class="text-xl font-semibold">2. What happens after you request deletion</h2>
                <p class="mt-3 text-gray-300">
                    After we receive your request, we review it and verify your identity. We may also check for any open activity that must be completed first (for example: pending orders, refund processing, chargebacks, or disputes).
                </p>
                <ul class="mt-4 space-y-2 text-gray-300 list-disc pl-5">
                    <li>Typical processing time can vary; we aim to complete requests as quickly as practical.</li>
                    <li>If there are pending orders, refunds, tickets, disputes, or security concerns, deletion may be delayed until they are resolved.</li>
                    <li>We may confirm completion by email once processing is done.</li>
                </ul>
            </section>

            <div class="grid gap-6 md:grid-cols-2">
                <section class="rounded-2xl border border-white/10 bg-white/5 p-6">
                    <h2 class="text-xl font-semibold">3. What data is typically deleted</h2>
                    <p class="mt-3 text-gray-300">
                        When a deletion request is approved, we delete or anonymize eligible personal data linked to your account, where feasible.
                        The exact data depends on how you used the platform.
                    </p>
                    <ul class="mt-4 space-y-2 text-gray-300 list-disc pl-5">
                        <li>Account profile information (for example: name, email/phone, login identifiers, and basic preferences).</li>
                        <li>Saved addresses and contact details stored within your profile.</li>
                        <li>Non-essential usage history tied to your account (where feasible).</li>
                    </ul>
                </section>

                <section class="rounded-2xl border border-white/10 bg-white/5 p-6">
                    <h2 class="text-xl font-semibold">4. Exceptions & retention</h2>
                    <p class="mt-3 text-gray-300">
                        Even after deletion, we may retain certain records where required or permitted for legitimate purposes such as legal compliance, accounting, fraud prevention, and dispute resolution.
                        Where possible, retained data is minimized and access is restricted.
                    </p>
                    <ul class="mt-4 space-y-2 text-gray-300 list-disc pl-5">
                        <li>Transaction and payment references required for reconciliation, audits, and financial compliance.</li>
                        <li>Security logs needed to detect, prevent, or investigate fraud and abuse.</li>
                        <li>Dispute/chargeback records and communications needed to resolve claims.</li>
                    </ul>
                </section>
            </div>

            <section class="rounded-2xl border border-white/10 bg-white/5 p-6">
                <h2 class="text-xl font-semibold">5. Related policies</h2>
                <p class="mt-3 text-gray-300">
                    For more information about how we handle personal data, see our <a class="text-indigo-400 hover:text-indigo-300" href="{{ route('privacy') }}">Privacy Policy</a>.
                    For platform rules and service terms, see our <a class="text-indigo-400 hover:text-indigo-300" href="{{ route('terms') }}">Terms of Service</a>.
                </p>
            </section>
        </div>
    </div>

    @include('legal.partials.footer')
@endsection
