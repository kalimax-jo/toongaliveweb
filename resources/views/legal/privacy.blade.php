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
            <h1 class="text-3xl font-extrabold text-white">Privacy Policy</h1>
            <p class="text-gray-300">
                Toonga Marketplace respects your privacy. This policy explains what information we collect, why we collect it, how we use and share it,
                and the choices available to you when using the Toonga platform.
            </p>
        </header>

        <div class="grid gap-4 md:grid-cols-3">
            <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                <p class="text-xs uppercase tracking-wider text-gray-400">Purpose</p>
                <p class="mt-2 text-gray-300">Deliver services, protect accounts, and improve reliability.</p>
            </div>
            <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                <p class="text-xs uppercase tracking-wider text-gray-400">Sharing</p>
                <p class="mt-2 text-gray-300">Only with trusted partners as needed (payments, delivery, security).</p>
            </div>
            <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                <p class="text-xs uppercase tracking-wider text-gray-400">Your choices</p>
                <p class="mt-2 text-gray-300">Update details, request help, or request deletion.</p>
            </div>
        </div>

        <div class="grid gap-6">
            <section class="rounded-2xl border border-white/10 bg-white/5 p-6">
                <h2 class="text-xl font-semibold">1. Information we collect</h2>
                <p class="mt-3 text-gray-300">
                    We collect information you provide directly (for example when you register, place an order, contact support, or complete verification) and information collected automatically when you use the platform.
                    Payment processing may involve third‑party partners; we receive only the details required to complete and reconcile transactions.
                </p>
                <div class="mt-4 grid gap-3 md:grid-cols-2">
                    <div class="rounded-xl border border-white/10 bg-black/20 p-4">
                        <p class="text-gray-200 font-semibold">Account & profile</p>
                        <p class="mt-1 text-gray-300">Name, phone/email, login and verification details.</p>
                    </div>
                    <div class="rounded-xl border border-white/10 bg-black/20 p-4">
                        <p class="text-gray-200 font-semibold">Orders & transactions</p>
                        <p class="mt-1 text-gray-300">Cart events, order history, payment status, refunds.</p>
                    </div>
                    <div class="rounded-xl border border-white/10 bg-black/20 p-4">
                        <p class="text-gray-200 font-semibold">Support messages</p>
                        <p class="mt-1 text-gray-300">Emails/chats/calls you send to our team.</p>
                    </div>
                    <div class="rounded-xl border border-white/10 bg-black/20 p-4">
                        <p class="text-gray-200 font-semibold">Device & usage</p>
                        <p class="mt-1 text-gray-300">IP address, device type, app version, and diagnostics.</p>
                    </div>
                </div>
                <p class="mt-4 text-gray-300">
                    We may also collect approximate location based on your device or IP address to improve fraud detection, delivery experiences, and regional availability (where applicable).
                </p>
            </section>

            <section class="rounded-2xl border border-white/10 bg-white/5 p-6">
                <h2 class="text-xl font-semibold">2. How we use your information</h2>
                <p class="mt-3 text-gray-300">
                    We use your data to deliver the services you request, keep your account secure, provide customer support, prevent fraud, and improve our products.
                    Aggregated, anonymized usage metrics power analytics, marketing, and product development.
                </p>
                <ul class="mt-4 space-y-2 text-gray-300 list-disc pl-5">
                    <li>Process orders, payments, refunds, and delivery updates.</li>
                    <li>Protect accounts (login security, fraud detection, abuse prevention).</li>
                    <li>Measure performance and improve reliability.</li>
                    <li>Communicate service updates and respond to your requests.</li>
                </ul>
                <div class="mt-4 rounded-xl border border-[#f3b93a]/25 bg-black/20 p-4">
                    <p class="text-gray-300">
                        Where permitted, we may send service communications (order status, security alerts) and—if you choose—marketing communications.
                    </p>
                </div>
            </section>

            <section class="rounded-2xl border border-white/10 bg-white/5 p-6">
                <h2 class="text-xl font-semibold">3. Sharing and disclosure</h2>
                <p class="mt-3 text-gray-300">
                    We may share information with trusted third parties who help operate our platform (payment processors, logistics partners, analytics providers), law enforcement when required, or when you consent.
                    We do not sell your personal data.
                </p>
                <p class="mt-3 text-gray-300">
                    When we share data, we aim to share the minimum necessary for the purpose (for example, delivery address for a courier, or a payment reference for a payment partner).
                </p>
                <div class="mt-4 grid gap-3 md:grid-cols-3">
                    <div class="rounded-xl border border-white/10 bg-black/20 p-4">
                        <p class="text-gray-200 font-semibold">Vendors/partners</p>
                        <p class="mt-1 text-gray-300">Information needed to fulfill your order or ticket purchase.</p>
                    </div>
                    <div class="rounded-xl border border-white/10 bg-black/20 p-4">
                        <p class="text-gray-200 font-semibold">Payment partners</p>
                        <p class="mt-1 text-gray-300">Transaction details needed to process payments securely.</p>
                    </div>
                    <div class="rounded-xl border border-white/10 bg-black/20 p-4">
                        <p class="text-gray-200 font-semibold">Service providers</p>
                        <p class="mt-1 text-gray-300">Hosting, analytics, communications, and security support.</p>
                    </div>
                </div>
            </section>

            <div class="grid gap-6 md:grid-cols-2">
                <section class="rounded-2xl border border-white/10 bg-white/5 p-6">
                    <h2 class="text-xl font-semibold">4. Security and retention</h2>
                    <p class="mt-3 text-gray-300">
                        We secure data with industry-standard controls, limit access on a need-to-know basis, and retain information only as long as necessary to fulfill the purposes described here or comply with legal obligations.
                    </p>
                    <ul class="mt-4 space-y-2 text-gray-300 list-disc pl-5">
                        <li>Access controls and role-based permissions for internal systems.</li>
                        <li>Monitoring and logging to detect suspicious activity.</li>
                        <li>Retention depends on the type of data (account, payments, support, legal requirements).</li>
                    </ul>
                    <p class="mt-4 text-gray-300">
                        If you request deletion, we may still retain limited records where necessary for compliance, fraud prevention, dispute resolution, or accounting.
                    </p>
                </section>

                <section class="rounded-2xl border border-white/10 bg-white/5 p-6">
                    <h2 class="text-xl font-semibold">5. Your choices and controls</h2>
                    <p class="mt-3 text-gray-300">
                        You can update your account information, opt out of marketing communications, and request data portability or deletion by visiting your profile or contacting
                        <a href="mailto:support@toonga.app" class="text-indigo-400 hover:text-indigo-300">support@toonga.app</a>.
                    </p>
                    <div class="mt-4 rounded-xl border border-white/10 bg-black/20 p-4">
                        <p class="text-gray-200 font-semibold">Account deletion</p>
                        <p class="mt-1 text-gray-300">
                            You can request account deletion via the <a class="text-indigo-400 hover:text-indigo-300" href="{{ route('data.deletion') }}">Request Data Deletion</a> page.
                        </p>
                    </div>
                    <ul class="mt-4 space-y-2 text-gray-300 list-disc pl-5">
                        <li>Update profile details and contact information (where available).</li>
                        <li>Request support assistance for account access or correction of information.</li>
                        <li>Request deletion of your account and associated data (subject to exceptions).</li>
                    </ul>
                </section>
            </div>

            <div class="grid gap-6 md:grid-cols-2">
                <section class="rounded-2xl border border-white/10 bg-white/5 p-6">
                    <h2 class="text-xl font-semibold">6. Cookies and similar technologies</h2>
                    <p class="mt-3 text-gray-300">
                        We use cookies and similar technologies to keep sessions working, remember preferences, and understand how the website is used.
                        For details, see our <a class="text-indigo-400 hover:text-indigo-300" href="{{ route('cookies') }}">Cookie Policy</a>.
                    </p>
                </section>

                <section class="rounded-2xl border border-white/10 bg-white/5 p-6">
                    <h2 class="text-xl font-semibold">7. Children’s privacy</h2>
                    <p class="mt-3 text-gray-300">
                        Toonga is intended for users who can form a binding agreement and meet the minimum age requirements described in our Terms.
                        If you believe a minor has provided personal data, contact us so we can review and take appropriate action.
                    </p>
                </section>
            </div>

            <div class="grid gap-6 md:grid-cols-2">
                <section class="rounded-2xl border border-white/10 bg-white/5 p-6">
                    <h2 class="text-xl font-semibold">8. Changes to this policy</h2>
                    <p class="mt-3 text-gray-300">
                        We may update this policy when our practices change. When we do, we post the revised policy here with a new effective date so you always know how Toonga protects your data.
                    </p>
                </section>

                <section class="rounded-2xl border border-white/10 bg-white/5 p-6">
                    <h2 class="text-xl font-semibold">9. Contact</h2>
                    <p class="mt-3 text-gray-300">
                        Questions about privacy? Contact <a class="text-indigo-400 hover:text-indigo-300" href="mailto:support@toonga.app">support@toonga.app</a>.
                    </p>
                </section>
            </div>
        </div>
    </div>

    @include('legal.partials.footer')
@endsection
