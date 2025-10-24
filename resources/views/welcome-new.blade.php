<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Toonga — Marketplace</title>
  @vite(['resources/css/app.css','resources/js/app.js'])
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap');
    * { font-family: 'Inter', sans-serif; }
    body { margin: 0; }
    .gradient-bg { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
    .gradient-text { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
    .card-hover { transition: all 0.3s; }
    .card-hover:hover { transform: translateY(-8px); box-shadow: 0 20px 40px rgba(0,0,0,0.12); }
  </style>
</head>
<body class="bg-gradient-to-br from-slate-50 via-purple-50 to-blue-50">
  
  <!-- Header -->
  <header class="sticky top-0 z-50 bg-white/95 backdrop-blur-lg border-b border-slate-200/50 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 md:px-6 py-4 flex items-center gap-6">
      <a href="/" class="flex items-center gap-3">
        <div class="w-12 h-12 rounded-2xl gradient-bg flex items-center justify-center shadow-lg">
          <svg class="w-7 h-7 text-white" fill="currentColor" viewBox="0 0 24 24">
            <path d="M12 2L2 7v10c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V7l-10-5z"/>
          </svg>
        </div>
        <div class="hidden sm:block">
          <div class="text-xl font-black gradient-text">Toonga</div>
          <div class="text-xs text-slate-500 -mt-1">Marketplace</div>
        </div>
      </a>

      <div class="flex-1 max-w-2xl hidden md:block">
        <input type="text" placeholder="Search products..." class="w-full px-4 py-3 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-purple-500 focus:outline-none">
      </div>

      <div class="ml-auto flex items-center gap-3">
        @auth
          <a href="/account" class="flex items-center gap-2 px-4 py-2 rounded-xl bg-gradient-to-r from-purple-600 to-blue-600 text-white hover:shadow-lg transition-all">
            <div class="h-7 w-7 rounded-full bg-white/20 flex items-center justify-center text-xs font-bold">
              {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
            </div>
            <span class="hidden sm:block text-sm font-semibold">{{ auth()->user()->name }}</span>
          </a>
          <form method="POST" action="{{ route('logout') }}" class="inline">
            @csrf
            <button class="px-4 py-2 text-sm text-red-600 hover:bg-red-50 rounded-lg">Sign out</button>
          </form>
        @else
          <a href="/login" class="px-4 py-2 text-sm text-slate-700 hover:bg-slate-100 rounded-lg">Sign in</a>
          <a href="/register" class="px-4 py-2 rounded-xl bg-gradient-to-r from-purple-600 to-blue-600 text-white text-sm font-semibold hover:shadow-lg">Get started</a>
        @endauth
      </div>
    </div>
  </header>

  <!-- Hero -->
  <section class="py-20 md:py-32">
    <div class="max-w-7xl mx-auto px-4 md:px-6 text-center">
      <h1 class="text-5xl md:text-7xl font-black leading-tight mb-6">
        Discover <span class="gradient-text">Amazing</span> Products
      </h1>
      <p class="text-xl text-slate-600 mb-8 max-w-2xl mx-auto">
        Shop curated categories from trusted vendors
      </p>
      <div class="flex flex-wrap gap-4 justify-center">
        <a href="#categories" class="px-8 py-4 rounded-2xl bg-gradient-to-r from-purple-600 to-blue-600 text-white font-bold hover:shadow-2xl">Explore Now</a>
        <a href="/reels" class="px-8 py-4 rounded-2xl bg-white border-2 border-purple-200 text-purple-700 font-bold hover:bg-purple-50">Watch Reels</a>
      </div>
    </div>
  </section>

  <!-- Categories -->
  <section id="categories" class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 md:px-6">
      <h2 class="text-4xl md:text-5xl font-black text-center mb-12">
        Browse <span class="gradient-text">Categories</span>
      </h2>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @php
          $gradients = ['from-purple-500 to-pink-500', 'from-blue-500 to-cyan-500', 'from-orange-500 to-red-500', 'from-green-500 to-emerald-500', 'from-indigo-500 to-purple-500', 'from-pink-500 to-rose-500'];
          $routes = ['travel' => '/categories/travel/flights', 'cars' => '/categories/cars', 'houses' => '/categories/houses', 'electronics' => '/categories/electronics', 'beverage' => '/categories/beverage', 'nightlife' => '/reels'];
        @endphp
        @foreach($categories as $i => $cat)
          <a href="{{ $routes[$cat->slug] ?? '/categories/'.$cat->slug }}" class="card-hover block group bg-white rounded-3xl p-6 border-2 border-slate-100 hover:border-purple-200">
            <div class="flex items-start justify-between mb-4">
              <div class="w-14 h-14 rounded-2xl bg-gradient-to-br {{ $gradients[$i % count($gradients)] }} flex items-center justify-center group-hover:scale-110 transition-transform">
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
              </div>
              <svg class="w-6 h-6 text-slate-300 group-hover:text-purple-500 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
              </svg>
            </div>
            <h3 class="text-xl font-bold mb-2 group-hover:text-purple-600">{{ $cat->name }}</h3>
            <p class="text-sm text-slate-500">{{ $cat->product_count ?? 0 }} products</p>
          </a>
        @endforeach
      </div>
    </div>
  </section>

  <!-- Features -->
  <section class="py-16">
    <div class="max-w-7xl mx-auto px-4 md:px-6 grid md:grid-cols-3 gap-8">
      <div class="text-center p-8 bg-white rounded-3xl shadow-lg">
        <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-gradient-to-br from-purple-500 to-pink-500 flex items-center justify-center">
          <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
          </svg>
        </div>
        <h3 class="text-xl font-bold mb-2">Trusted Vendors</h3>
        <p class="text-slate-600">Shop from verified sellers</p>
      </div>
      <div class="text-center p-8 bg-white rounded-3xl shadow-lg">
        <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-gradient-to-br from-blue-500 to-cyan-500 flex items-center justify-center">
          <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
          </svg>
        </div>
        <h3 class="text-xl font-bold mb-2">Fast Delivery</h3>
        <p class="text-slate-600">Quick shipping options</p>
      </div>
      <div class="text-center p-8 bg-white rounded-3xl shadow-lg">
        <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-gradient-to-br from-green-500 to-emerald-500 flex items-center justify-center">
          <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
          </svg>
        </div>
        <h3 class="text-xl font-bold mb-2">Best Prices</h3>
        <p class="text-slate-600">Competitive deals</p>
      </div>
    </div>
  </section>

</body>
</html>
