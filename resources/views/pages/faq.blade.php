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
            <h1 class="text-3xl font-extrabold text-white">FAQ</h1>
            <p class="text-gray-300">Quick answers to common questions about Toonga, ordering, payments, and support.</p>
        </header>

        <div class="rounded-2xl border border-[#f3b93a]/25 bg-white/5 p-6">
            <p class="text-gray-300">
                For the fastest help, check <a class="text-indigo-400 hover:text-indigo-300" href="{{ route('support') }}">Support</a> or email
                <a class="text-indigo-400 hover:text-indigo-300" href="mailto:support@toonga.app">support@toonga.app</a>. If it’s about an order, include the order number.
            </p>
        </div>

        <section class="rounded-2xl border border-white/10 bg-white/5 p-6">
            <h2 class="text-xl font-semibold">Account & platform</h2>
            <div class="mt-4 grid gap-4 md:grid-cols-2">
                <div class="rounded-xl border border-white/10 bg-black/20 p-4">
                    <p class="text-gray-200 font-semibold">How do I create an account?</p>
                    <p class="mt-2 text-gray-300">Use the Register page to create your account, then sign in to access your dashboard.</p>
                </div>
                <div class="rounded-xl border border-white/10 bg-black/20 p-4">
                    <p class="text-gray-200 font-semibold">What is Toonga?</p>
                    <p class="mt-2 text-gray-300">Toonga is a marketplace platform that connects customers with independent vendors and partners. You can browse categories, discover offers, and place orders in one place.</p>
                </div>
                <div class="rounded-xl border border-white/10 bg-black/20 p-4">
                    <p class="text-gray-200 font-semibold">I can’t login. What should I do?</p>
                    <p class="mt-2 text-gray-300">Confirm you’re using the same phone/email you registered with. If you still can’t access your account, contact support and include your details so we can help verify your account.</p>
                </div>
                <div class="rounded-xl border border-white/10 bg-black/20 p-4">
                    <p class="text-gray-200 font-semibold">How do I keep my account secure?</p>
                    <p class="mt-2 text-gray-300">Use a strong password, don’t share login codes, and be cautious of messages asking for payment or personal information. If you suspect unauthorized access, contact support immediately.</p>
                </div>
            </div>
        </section>

        <section class="rounded-2xl border border-white/10 bg-white/5 p-6">
            <h2 class="text-xl font-semibold">Orders, delivery & refunds</h2>
            <div class="mt-4 grid gap-4 md:grid-cols-2">
                <div class="rounded-xl border border-white/10 bg-black/20 p-4">
                    <p class="text-gray-200 font-semibold">How do I place an order?</p>
                    <p class="mt-2 text-gray-300">Browse a category, open a product, add it to your cart, then checkout. You’ll see delivery and payment options during checkout.</p>
                </div>
                <div class="rounded-xl border border-white/10 bg-black/20 p-4">
                    <p class="text-gray-200 font-semibold">Can I cancel an order?</p>
                    <p class="mt-2 text-gray-300">Cancellation depends on the vendor and whether the item has already been dispatched. If you need to cancel, contact support as soon as possible and include the order number.</p>
                </div>
                <div class="rounded-xl border border-white/10 bg-black/20 p-4">
                    <p class="text-gray-200 font-semibold">How long does delivery take?</p>
                    <p class="mt-2 text-gray-300">Delivery time depends on the vendor, product type, and location. You’ll see an estimate during checkout. If your order is delayed, contact support and include your order number.</p>
                </div>
                <div class="rounded-xl border border-white/10 bg-black/20 p-4">
                    <p class="text-gray-200 font-semibold">How do refunds work?</p>
                    <p class="mt-2 text-gray-300">Refunds depend on the product category and vendor policy. Some items (like perishable goods or tickets) may be non‑refundable. If a refund is approved, timing can vary by payment provider.</p>
                </div>
            </div>
        </section>

        <section class="rounded-2xl border border-white/10 bg-white/5 p-6">
            <h2 class="text-xl font-semibold">Payments & rewards</h2>
            <div class="mt-4 grid gap-4 md:grid-cols-2">
                <div class="rounded-xl border border-white/10 bg-black/20 p-4">
                    <p class="text-gray-200 font-semibold">What payment methods are supported?</p>
                    <p class="mt-2 text-gray-300">Payment options can include Mobile Money (MoMo), cards, and Toonga Pay depending on the vendor and checkout flow.</p>
                </div>
                <div class="rounded-xl border border-white/10 bg-black/20 p-4">
                    <p class="text-gray-200 font-semibold">My payment failed — what should I do?</p>
                    <p class="mt-2 text-gray-300">First, confirm your balance and phone number (for MoMo), then try again. If the problem continues, contact support and share the time of payment attempt and any error message you saw.</p>
                </div>
                <div class="rounded-xl border border-white/10 bg-black/20 p-4">
                    <p class="text-gray-200 font-semibold">Where can I see my cart?</p>
                    <p class="mt-2 text-gray-300">Open <a class="text-indigo-400 hover:text-indigo-300" href="{{ route('cart.index') }}">Cart</a> to review items and quantities before checkout.</p>
                </div>
                <div class="rounded-xl border border-white/10 bg-black/20 p-4">
                    <p class="text-gray-200 font-semibold">Do you offer cashback or miles?</p>
                    <p class="mt-2 text-gray-300">Eligible purchases may earn cashback or miles. If an offer is eligible, it’s usually shown on the product or during checkout.</p>
                </div>
            </div>
        </section>

        <section class="rounded-2xl border border-white/10 bg-white/5 p-6">
            <h2 class="text-xl font-semibold">Nightlife & tickets</h2>
            <div class="mt-4 grid gap-4 md:grid-cols-2">
                <div class="rounded-xl border border-white/10 bg-black/20 p-4">
                    <p class="text-gray-200 font-semibold">How do Nightlife Reels work?</p>
                    <p class="mt-2 text-gray-300">Reels highlight nightlife offers and tickets. You can browse <a class="text-indigo-400 hover:text-indigo-300" href="/reels">Reels</a> and open an offer to view details and purchase tickets when available.</p>
                </div>
                <div class="rounded-xl border border-white/10 bg-black/20 p-4">
                    <p class="text-gray-200 font-semibold">I bought a ticket — where do I find it?</p>
                    <p class="mt-2 text-gray-300">If you purchased a ticket, check your account and any order confirmation messages. If you can’t find it, contact support with the purchase details so we can help.</p>
                </div>
            </div>
        </section>

        <section class="rounded-2xl border border-white/10 bg-white/5 p-6">
            <h2 class="text-xl font-semibold">Policies & data</h2>
            <div class="mt-4 grid gap-4 md:grid-cols-2">
                <div class="rounded-xl border border-white/10 bg-black/20 p-4">
                    <p class="text-gray-200 font-semibold">How do I request data deletion?</p>
                    <p class="mt-2 text-gray-300">Use the <a class="text-indigo-400 hover:text-indigo-300" href="{{ route('data.deletion') }}">data deletion request</a> page.</p>
                </div>
                <div class="rounded-xl border border-white/10 bg-black/20 p-4">
                    <p class="text-gray-200 font-semibold">Where can I read your policies?</p>
                    <p class="mt-2 text-gray-300">Visit <a class="text-indigo-400 hover:text-indigo-300" href="{{ route('legal') }}">Legal</a> for links to our Privacy Policy, Terms, and Cookie Policy.</p>
                </div>
            </div>
        </section>

        <section class="rounded-2xl border border-white/10 bg-white/5 p-6">
            <h2 class="text-xl font-semibold">Still need help?</h2>
            <p class="mt-3 text-gray-300">
                If your question isn’t listed here, go to <a class="text-indigo-400 hover:text-indigo-300" href="{{ route('support') }}">Support</a> or use the
                <a class="text-indigo-400 hover:text-indigo-300" href="{{ route('contact') }}">Contact</a> page.
            </p>
        </section>
    </div>

    @include('legal.partials.footer')
@endsection
