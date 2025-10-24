<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Toonga — Discover, Shop, Experience</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
    <style>
      @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');
      * { font-family: 'Inter', system-ui, -apple-system, sans-serif; }
      body { margin: 0; overflow-x: hidden; }
      .gradient-bg { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
      .gradient-text { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
      .card-hover { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
      .card-hover:hover { transform: translateY(-8px); box-shadow: 0 20px 40px rgba(0,0,0,0.12); }
      .icon-btn { display: inline-flex; align-items: center; justify-content: center; width: 42px; height: 42px; border-radius: 12px; background: white; transition: all 0.2s; }
      .icon-btn:hover { background: #f3f4f6; transform: scale(1.05); }
      .badge { position: absolute; top: -4px; right: -4px; background: linear-gradient(135deg, #f43f5e 0%, #ec4899 100%); color: white; border-radius: 999px; font-size: 10px; font-weight: 700; padding: 3px 7px; box-shadow: 0 2px 8px rgba(244,63,94,0.4); }
      .search-input { border: 2px solid transparent; transition: all 0.3s; }
      .search-input:focus { border-color: #667eea; box-shadow: 0 0 0 4px rgba(102,126,234,0.1); }
      @keyframes float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-10px); } }
      .float-animation { animation: float 3s ease-in-out infinite; }
    </style>
  </head>
  <body class="bg-gradient-to-br from-slate-50 via-purple-50 to-blue-50 text-slate-900">
    <!-- Header -->
    <header class="sticky top-0 z-50 bg-white/95 backdrop-blur-lg border-b border-slate-200/50 shadow-sm">
      <div class="max-w-7xl mx-auto px-4 md:px-6 py-4">
        <div class="flex items-center gap-6">
          <!-- Logo -->
          <a href="/" class="flex items-center gap-3 group">
            <div class="w-12 h-12 rounded-2xl gradient-bg flex items-center justify-center shadow-lg group-hover:shadow-xl transition-shadow">
              <svg class="w-7 h-7 text-white" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12 2L2 7v10c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V7l-10-5z"/>
              </svg>
            </div>
            <div class="hidden sm:block">
              <div class="text-xl font-black gradient-text">Toonga</div>
              <div class="text-xs text-slate-500 -mt-1">Marketplace</div>
            </div>
          </a>

          <!-- Search Bar -->
          <div class="flex-1 max-w-2xl hidden md:block">
            <div class="relative">
              <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
              </svg>
              <input id="header-search" type="text" placeholder="Search products, categories, or brands..." class="search-input w-full pl-12 pr-4 py-3 rounded-2xl bg-slate-50 outline-none text-sm font-medium">
            </div>
          </div>

          <!-- Right Actions -->
          <div class="ml-auto flex items-center gap-3">
            <!-- Cart -->
            <button id="btn-cart" class="relative icon-btn group">
              <svg class="w-5 h-5 text-slate-700 group-hover:text-purple-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
              </svg>
              <span id="cart-count" class="badge hidden">0</span>
            </button>

            <!-- User Menu -->
            <div class="relative">
              <button id="btn-user" class="flex items-center gap-2 px-4 py-2 rounded-xl bg-gradient-to-r from-purple-600 to-blue-600 text-white hover:shadow-lg transition-all">
                <div id="user-avatar" class="h-7 w-7 rounded-full bg-white/20 flex items-center justify-center text-xs font-bold">U</div>
                <span id="user-label" class="hidden sm:block text-sm font-semibold">Sign in</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
              </button>
              <div id="user-menu" class="hidden absolute right-0 mt-2 w-52 bg-white rounded-2xl shadow-xl border border-slate-100 overflow-hidden z-50">
                <a href="/login" class="flex items-center gap-3 px-4 py-3 text-sm text-slate-700 hover:bg-purple-50 transition-colors" id="um-login">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                  </svg>
                  Sign in
                </a>
                <a href="/register" class="flex items-center gap-3 px-4 py-3 text-sm text-slate-700 hover:bg-purple-50 transition-colors" id="um-register">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                  </svg>
                  Create account
                </a>
                <div class="border-t border-slate-100"></div>
                <a href="/account" class="hidden flex items-center gap-3 px-4 py-3 text-sm text-slate-700 hover:bg-purple-50 transition-colors" id="um-account">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                  </svg>
                  My Account
                </a>
                <button class="hidden w-full flex items-center gap-3 px-4 py-3 text-sm text-red-600 hover:bg-red-50 transition-colors" id="um-logout">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                  </svg>
                  Sign out
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </header>

    <!-- Hero Section -->
    <section class="relative overflow-hidden py-20 md:py-32">
      <div class="absolute inset-0 bg-gradient-to-br from-purple-600 via-blue-600 to-indigo-700 opacity-10"></div>
      <div class="absolute inset-0" style="background-image: radial-gradient(circle at 20% 50%, rgba(102, 126, 234, 0.15) 0%, transparent 50%), radial-gradient(circle at 80% 80%, rgba(118, 75, 162, 0.15) 0%, transparent 50%);"></div>
      
      <div class="relative max-w-7xl mx-auto px-4 md:px-6">
        <div class="grid md:grid-cols-2 gap-12 items-center">
          <!-- Left Content -->
          <div>
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-purple-100 text-purple-700 text-sm font-semibold mb-6">
              <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
              </svg>
              Your Trusted Marketplace
            </div>
            <h1 class="text-5xl md:text-7xl font-black leading-tight mb-6">
              Discover <span class="gradient-text">Amazing</span> Products
            </h1>
            <p class="text-xl text-slate-600 mb-8 leading-relaxed">
              Shop curated categories from trusted vendors. Find everything from travel deals to electronics, all in one place.
            </p>
            <div class="flex flex-wrap gap-4">
              <a href="#categories" class="inline-flex items-center gap-2 px-8 py-4 rounded-2xl bg-gradient-to-r from-purple-600 to-blue-600 text-white font-bold text-lg hover:shadow-2xl hover:scale-105 transition-all">
                Explore Now
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                </svg>
              </a>
              <a href="/reels" class="inline-flex items-center gap-2 px-8 py-4 rounded-2xl bg-white border-2 border-purple-200 text-purple-700 font-bold text-lg hover:bg-purple-50 hover:border-purple-300 transition-all">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                  <path d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z"/>
                </svg>
                Watch Reels
              </a>
            </div>
          </div>

          <!-- Right Visual -->
          <div class="relative hidden md:block">
            <div class="float-animation">
              <div class="relative">
                <div class="absolute inset-0 bg-gradient-to-r from-purple-400 to-pink-400 rounded-3xl blur-3xl opacity-30"></div>
                <div class="relative bg-white rounded-3xl shadow-2xl p-8">
                  <div class="grid grid-cols-2 gap-4">
                    <div class="aspect-square rounded-2xl bg-gradient-to-br from-purple-500 to-pink-500 p-6 flex items-center justify-center">
                      <svg class="w-16 h-16 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"/>
                      </svg>
                    </div>
                    <div class="aspect-square rounded-2xl bg-gradient-to-br from-blue-500 to-cyan-500 p-6 flex items-center justify-center">
                      <svg class="w-16 h-16 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                      </svg>
                    </div>
                    <div class="aspect-square rounded-2xl bg-gradient-to-br from-orange-500 to-red-500 p-6 flex items-center justify-center">
                      <svg class="w-16 h-16 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                      </svg>
                    </div>
                    <div class="aspect-square rounded-2xl bg-gradient-to-br from-green-500 to-emerald-500 p-6 flex items-center justify-center">
                      <svg class="w-16 h-16 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                      </svg>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Categories Section -->
    <section id="categories" class="py-16 bg-white">
      <div class="max-w-7xl mx-auto px-4 md:px-6">
        <div class="text-center mb-12">
          <h2 class="text-4xl md:text-5xl font-black mb-4">
            Browse <span class="gradient-text">Categories</span>
          </h2>
          <p class="text-lg text-slate-600">Discover curated collections for every need</p>
        </div>
        <div id="cat-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6"></div>
      </div>
    </section>

    <!-- Features Section -->
    <section class="py-16 bg-gradient-to-br from-slate-50 to-purple-50">
      <div class="max-w-7xl mx-auto px-4 md:px-6">
        <div class="grid md:grid-cols-3 gap-8">
          <div class="text-center p-8 bg-white rounded-3xl shadow-lg hover:shadow-xl transition-shadow">
            <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-gradient-to-br from-purple-500 to-pink-500 flex items-center justify-center">
              <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
              </svg>
            </div>
            <h3 class="text-xl font-bold mb-2">Trusted Vendors</h3>
            <p class="text-slate-600">Shop from verified and reliable sellers</p>
          </div>
          <div class="text-center p-8 bg-white rounded-3xl shadow-lg hover:shadow-xl transition-shadow">
            <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-gradient-to-br from-blue-500 to-cyan-500 flex items-center justify-center">
              <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
              </svg>
            </div>
            <h3 class="text-xl font-bold mb-2">Fast Delivery</h3>
            <p class="text-slate-600">Quick and secure shipping options</p>
          </div>
          <div class="text-center p-8 bg-white rounded-3xl shadow-lg hover:shadow-xl transition-shadow">
            <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-gradient-to-br from-green-500 to-emerald-500 flex items-center justify-center">
              <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
              </svg>
            </div>
            <h3 class="text-xl font-bold mb-2">Best Prices</h3>
            <p class="text-slate-600">Competitive prices and great deals</p>
          </div>
        </div>
      </div>
    </section>

    <script>
      document.addEventListener("DOMContentLoaded", function(){
        window.__INITIAL_CATEGORIES__ = @json($initial ?? []);
      (function(){
        const cats = Array.isArray(window.__INITIAL_CATEGORIES__) ? window.__INITIAL_CATEGORIES__ : [];
        console.log('Categories loaded:', cats);
        const sel = document.getElementById('header-category');
        const grid = document.getElementById('cat-grid');
        
        // Helper function to build category paths
        const pathFor = (slug) => {
          if (!slug) return '/';
          const normalized = slug.toLowerCase().replace(/\s+/g, '-');
          // Map known categories to their routes
          const routes = {
            'travel': '/categories/travel/flights',
            'cars': '/categories/cars',
            'houses': '/categories/houses',
            'electronics': '/categories/electronics',
            'beverage': '/categories/beverage',
            'nightlife': '/reels',
            'night-life': '/reels'
          };
          return routes[normalized] || `/categories/${normalized}`;
        };
        const categoryIcons = {
          'travel': `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>`,
          'cars': `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>`,
          'houses': `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>`,
          'electronics': `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>`,
          'beverage': `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"/>`,
          'nightlife': `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>`
        };
        const gradients = [
          'from-purple-500 to-pink-500',
          'from-blue-500 to-cyan-500',
          'from-orange-500 to-red-500',
          'from-green-500 to-emerald-500',
          'from-indigo-500 to-purple-500',
          'from-pink-500 to-rose-500'
        ];
        const renderCats = (items)=>{
          console.log('Rendering categories:', items);
          if (!grid) {
            console.error('Category grid element not found!');
            return;
          }
          grid.innerHTML = '';
          if (!items || items.length === 0) {
            grid.innerHTML = '<div class="col-span-full text-center py-12 text-slate-500">No categories available</div>';
            return;
          }
          items.forEach((c, i) => {
            const slug = (c.slug || c.name).toLowerCase();
            const icon = categoryIcons[slug] || categoryIcons['electronics'];
            const gradient = gradients[i % gradients.length];
            const a = document.createElement('a');
            a.href = pathFor(c.slug || c.name);
            a.className = 'card-hover block group bg-white rounded-3xl p-6 border-2 border-slate-100 hover:border-purple-200';
            a.innerHTML = `
              <div class="flex items-start justify-between mb-4">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br ${gradient} flex items-center justify-center group-hover:scale-110 transition-transform">
                  <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">${icon}</svg>
                </div>
                <svg class="w-6 h-6 text-slate-300 group-hover:text-purple-500 group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
              </div>
              <h3 class="text-xl font-bold text-slate-900 mb-2 group-hover:text-purple-600 transition-colors">${c.name}</h3>
              <p class="text-sm text-slate-500">${c.product_count ?? 0} products available</p>
            `;
            grid.appendChild(a);
          });
          console.log('Categories rendered successfully');
        };
        // Initialize immediately with server-side data
        if (cats.length > 0) {
          cats.forEach(c => { 
            const o = document.createElement('option'); 
            o.value = c.id; 
            o.textContent = c.name; 
            o.dataset.slug = c.slug || c.name; 
            sel.appendChild(o); 
          });
          renderCats(cats); // Show all active categories
        } else {
          // Fallback: fetch from API if not provided
          fetch('/api/categories')
            .then(r => r.json())
            .then(list => {
              list.forEach(c => { 
                const o = document.createElement('option'); 
                o.value = c.id; 
                o.textContent = c.name; 
                o.dataset.slug = c.slug || c.name; 
                sel.appendChild(o); 
              });
              renderCats(list);
            })
            .catch(e => console.error('Failed to load categories:', e));
        }
        
        sel.addEventListener('change', (e)=>{
          const opt = sel.options[sel.selectedIndex];
          const slug = (opt && opt.dataset && opt.dataset.slug) ? opt.dataset.slug : '';
          const dest = pathFor(slug);
          if (dest) window.location.href = dest;
        });

        // User/menu
        const btnUser = document.getElementById('btn-user');
        const menu = document.getElementById('user-menu');
        const lbl = document.getElementById('user-label');
        const avatar = document.getElementById('user-avatar');
        const login = document.getElementById('um-login');
        const reg = document.getElementById('um-register');
        const acc = document.getElementById('um-account');
        const logout = document.getElementById('um-logout');
        const token = localStorage.getItem('auth_token');
        const user = JSON.parse(localStorage.getItem('user') || 'null');
        if (token && user) {
          lbl.textContent = user.name || 'Account';
          avatar.textContent = (user.name||'U').trim().split(/\s+/).map(s=>s[0]).join('').slice(0,2).toUpperCase();
          login.classList.add('hidden'); reg.classList.add('hidden'); acc.classList.remove('hidden'); logout.classList.remove('hidden');
        }
        btnUser.addEventListener('click', () => { menu.classList.toggle('hidden'); });
        logout?.addEventListener('click', () => { localStorage.removeItem('auth_token'); localStorage.removeItem('user'); window.location.href='/login'; });

        // Cart demo count
        const cartCount = document.getElementById('cart-count');
        const countVal = parseInt(localStorage.getItem('cart_count')||'0',10);
        if (countVal>0){ cartCount.textContent = countVal; cartCount.classList.remove('hidden'); }
        document.getElementById('btn-cart').addEventListener('click', () => {
          const n = parseInt(localStorage.getItem('cart_count')||'0',10)+1; localStorage.setItem('cart_count', n);
          cartCount.textContent = n; cartCount.classList.remove('hidden');
        });
      })(); // Close IIFE
      }); // Close DOMContentLoaded
    </script>
  </body>
  </html>




