<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>{{ $category->name }} - Toonga</title>
  @vite(['resources/css/app.css'])
</head>
<body class="bg-black text-neutral-100">
  <div class="max-w-6xl mx-auto px-4 py-10">
    <h1 class="text-3xl font-bold"><span class="text-amber-400">{{ $category->name }}</span> Landing</h1>
    @if($category->description)
      <p class="mt-2 text-neutral-300">{{ $category->description }}</p>
    @endif

    <div class="mt-8 rounded-xl border border-neutral-800 bg-neutral-900 p-6">
      <h2 class="text-lg font-semibold text-amber-400">Trending Nightlife</h2>
      <p class="text-sm text-neutral-400 mt-1">Discover venues, events and specials near you.</p>
    </div>

    <div class="mt-10">
      <a href="{{ url('/categories/'.$category->slug.'/products') }}" class="inline-flex items-center gap-2 bg-amber-400 hover:bg-amber-300 text-black px-4 py-2 rounded-md font-medium">Browse all {{ strtolower($category->name) }}</a>
    </div>

    <section class="mt-10 space-y-6">
      <div class="rounded-2xl border border-neutral-800 bg-gradient-to-br from-black via-neutral-900 to-neutral-900 p-6">
        <div class="flex items-center justify-between gap-4">
          <div>
            <p class="text-sm uppercase tracking-wide text-neutral-400">Nightlife Services</p>
            <h2 class="text-2xl font-semibold text-white">Ticket Management + Seat Selection</h2>
          </div>
          <span class="inline-flex items-center justify-center rounded-full bg-amber-500/20 px-4 py-1 text-xs font-semibold text-amber-300">Live availability</span>
        </div>
        <p class="mt-3 text-sm leading-relaxed text-neutral-300">We coordinate everything from passes to table packages—syncing your entry tickets, assigned seats, and optional service upgrades so you can skip the line and move straight into the experience.</p>
        <ul class="mt-4 grid gap-3 text-sm text-neutral-300 md:grid-cols-3">
          <li class="flex items-start gap-2">
            <span class="mt-1 h-2 w-2 rounded-full bg-amber-400"></span>
            Reserved seating plans with seat maps and proximity filters.
          </li>
          <li class="flex items-start gap-2">
            <span class="mt-1 h-2 w-2 rounded-full bg-amber-400"></span>
            Real-time ticket availability, instant confirmations, and reminders.
          </li>
          <li class="flex items-start gap-2">
            <span class="mt-1 h-2 w-2 rounded-full bg-amber-400"></span>
            Add concierge services (VIP entry, bottle service, transport) in one checkout.
          </li>
        </ul>
      </div>

      <div class="grid gap-4 md:grid-cols-2">
        <article class="space-y-3 rounded-2xl border border-neutral-800 bg-neutral-950/50 p-5 shadow-xl shadow-amber-900/30">
          <h3 class="text-lg font-semibold text-white">Seat Management Dashboard</h3>
          <p class="text-sm text-neutral-400">View your reserved tables, hold seats, and guest lists in a single dashboard. Adjust seat counts, reassign guests, or upgrade tables without bouncing between tabs.</p>
          <div class="text-xs font-semibold uppercase tracking-wide text-amber-300">Updates we push</div>
          <ul class="text-sm text-neutral-400">
            <li class="mt-1">Live capacity indicators for VIP, patio, and dance-floor tables.</li>
            <li class="mt-1">Auto-fallback to best-available seat if selected row closes.</li>
          </ul>
        </article>
        <article class="space-y-3 rounded-2xl border border-neutral-800 bg-neutral-950/50 p-5 shadow-xl shadow-pink-900/30">
          <h3 class="text-lg font-semibold text-white">Service Layer Inclusions</h3>
          <p class="text-sm text-neutral-400">Need more from your night out? We handle guest arrivals, ticket scanning, and hospitality add-ons so your crew enjoys seamless service from door to dance floor.</p>
          <p class="text-sm text-neutral-400">From valet pickups to soundtrack requests, every service is logged and visible inside your booking so nothing gets overlooked.</p>
        </article>
      </div>

      <div class="rounded-2xl border border-neutral-800 bg-neutral-900 p-6 text-sm text-neutral-300">
        <div class="flex items-center justify-between">
          <p class="text-neutral-400">Need dedicated support?</p>
          <a href="{{ url('/reels') }}" class="text-amber-300 hover:text-amber-200">Talk to nightlife concierge &rarr;</a>
        </div>
        <p class="mt-2">We refresh seat availability every 90 seconds and send you a single confirmation once tickets, seats, and services are locked in. Show up with confidence.</p>
      </div>
    </section>
  </div>
</body>
</html>
