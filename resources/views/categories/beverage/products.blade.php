@extends('layouts.app')

@section('title', 'Toonga Marketplace')

@push('styles')
<style>
:root {
    --bg: #000000;
    --bg-deep: #030305;
    --glass: rgba(255,255,255,0.03);
    --accent: #f3b93a;
    --accent-strong: #fbbf24;
    --accent-glow: rgba(243,185,58,0.3);
    --muted: #8b93a0;
    --muted-2: #aeb6bd;
    --focus-color: rgba(243,185,58,0.14);
    --shadow-soft: 0 8px 26px rgba(0,0,0,0.6);
    --shadow-strong: 0 18px 50px rgba(0,0,0,0.7);
    --header-h: 48px;
    --radius: 12px;
    --ease: cubic-bezier(.2,.9,.25,1);
    --container-w: 1100px;
    --trans: 200ms var(--ease);
    --bottom-nav-h: 40px;
    --products-toolbar-offset: 132px;
    --products-toolbar-offset-mobile: 188px;
    --sidebar-desktop-width: 280px;
    --sidebar-desktop-gap: 32px;
    --layout-main-offset: calc(var(--sidebar-desktop-width) + var(--sidebar-desktop-gap));
}

/* Mobile responsiveness */
:root {
    --header-h: 48px;
}

.md-hidden { display: block }
.md-flex { display: none }
@media(min-width:768px) { 
    .md-hidden { display: none } 
    .md-flex { display: flex }
    :root { --header-h: 56px }
}
.lg-flex { display: none }
@media(min-width:1024px) { 
    .lg-flex { display: flex }
}

/* Mobile header styles */
@media (max-width: 767px) {
    .page-header {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        z-index: 50;
        background: rgba(0,0,0,0.95);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
    }
}

/* Hide floating payment button */
#floating-pay-button,
.floating-pay,
.toonga-pay-floating,
[data-pay-floating],
#toongaPayButton,
.pay-floating-button,
.pay-with-toonga-floating {
    display: none !important;
}

.products-main {
    padding-top: 0; /* default (mobile-first): toolbar may be inline */
}

/* Reserve space when toolbar is fixed on larger screens so content
   doesn't sit under it. Use header height + estimated toolbar height. */
@media (min-width: 1024px) {
    .products-main {
        padding-top: calc(var(--header-h) + 38px);
    }
}

.products-toolbar {
    position: fixed;
    top: var(--header-h);
    left: 50%;
    transform: translateX(-50%);
    z-index: 60;
    width: 95vw;
    max-width: 1200px;
}

/* Ensure no padding-top on products-main to prevent gap */
.products-main {
    padding-top: 0 !important;
}

/* Add padding to products-container to account for fixed toolbar */
.products-container {
    padding-top: calc(var(--header-h) + 45px) !important;
}

/* Ensure product modal overlays header/toolbar */
#productModal { z-index: 99999 !important; }

@media (max-width: 767px) {
    .products-main {
        /* keep mobile toolbar spacing controlled by earlier variable */
        padding-top: 0 !important;
    }

    .products-container {
        padding-top: 80px !important;
    }
}

@media (min-width: 768px) {
    .products-toolbar {
        /* No top positioning needed for relative */
    }
}

@media (min-width: 1024px) {
    .products-main {
        margin-left: var(--layout-main-offset);
    }

    .products-toolbar {
        left: calc(var(--layout-main-offset) + (100vw - var(--layout-main-offset)) / 2);
        width: calc(100vw - var(--layout-main-offset));
        max-width: calc(100vw - var(--layout-main-offset));
    }
}

/* Sidebar layout tweaks */
#filterSidebar {
    top: calc(var(--header-h) + 12px);
    bottom: 16px;
    max-height: calc(100vh - (var(--header-h) + 28px));
    width: 100%;
    margin: 12px 16px;
    border-radius: 18px;
    overflow: hidden;
}

#filterSidebar .sidebar-scroll {
    height: 100%;
    padding: 1.5rem 1.25rem 1.75rem;
    overflow-y: auto;
    scrollbar-gutter: stable;
}

#filterSidebar .sidebar-scroll form {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

#filterSidebar .sidebar-scroll .chip {
    width: 100%;
    justify-content: center;
}

#filterSidebar .sidebar-scroll::-webkit-scrollbar {
    width: 6px;
}

#filterSidebar .sidebar-scroll::-webkit-scrollbar-thumb {
    background: rgba(240, 183, 57, 0.35);
    border-radius: 999px;
}

#filterSidebar .sidebar-scroll::-webkit-scrollbar-track {
    background: rgba(255, 255, 255, 0.04);
}

@media (min-width: 1024px) {
    #filterSidebar {
        width: var(--sidebar-desktop-width);
    }
}

/* Mobile optimizations */
@media (max-width: 767px) {
    .page-content {
        padding-top: var(--header-h);
        padding-bottom: var(--bottom-nav-h);
    }
    
    #filterSidebar {
        transform: translateX(-100%);
        width: 100%;
        max-width: 300px;
        top: var(--header-h);
        bottom: var(--bottom-nav-h);
        max-height: calc(100vh - var(--header-h) - var(--bottom-nav-h));
        border-radius: 0;
        margin: 0;
    }

    #filterSidebar .sidebar-scroll {
        padding: 1.25rem 1rem 2rem;
    }
    
    #filterSidebar.active {
        transform: translateX(0);
    }
    
    .products-container {
        width: 100%;
        padding: 1rem;
    }

    /* Bottom Navigation Styles */
    nav.fixed {
        height: var(--bottom-nav-h);
        background: rgba(0,0,0,0.95);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
    }

    nav.fixed a {
        transition: color 0.2s var(--ease);
    }

    nav.fixed a:active {
        transform: scale(0.95);
    }

    nav.fixed .fa-home {
        color: var(--accent);
    }
}

/* Responsive grid adjustments */
@media (max-width: 640px) {
    .grid {
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 0.75rem !important;
    }
}
</style>
@endpush

@section('content')
@php
    $cartCount = $cartCount
        ?? ($cartItemsCount ?? null)
        ?? ($cart_item_count ?? null)
        ?? ($cart_items_count ?? null)
        ?? ($cart_count ?? null)
        ?? (session('cart_count') ?? null);

    if ($cartCount === null) {
        $cartCount = 0;
        $cartSession = session('cart');
        if (is_array($cartSession)) {
            if (isset($cartSession['items']) && is_array($cartSession['items'])) {
                foreach ($cartSession['items'] as $item) {
                    $cartCount += (int) ($item['quantity'] ?? 0);
                }
            } else {
                foreach ($cartSession as $item) {
                    if (is_array($item)) {
                        $cartCount += (int) ($item['quantity'] ?? 0);
                    }
                }
            }
        }
    }
    $cartCount = max(0, (int) $cartCount);

    $activeCategoryName = $category->name ?? 'Browse';
    $activeCategorySlug = \Illuminate\Support\Str::slug($activeCategoryName, '-');

    if (!($attributeGroups ?? null) instanceof \Illuminate\Support\Collection) {
        $attributeGroups = collect($attributeGroups ?? []);
    }

    $attributeGroups = $attributeGroups->map(function ($group) {
        return $group instanceof \Illuminate\Support\Collection ? $group : collect($group ?? []);
    });

    $subcategoryNameMap = collect($subcategories ?? [])->mapWithKeys(function ($sub) {
        return [$sub->id => $sub->name ?? ''];
    })->all();

    $selectedSubcategoryIds = collect($filters['sub'] ?? [])
        ->map(fn ($id) => (int) $id)
        ->filter(fn ($id) => $id > 0)
        ->values();

    $hasSelectedSubcategories = $selectedSubcategoryIds->isNotEmpty();
    $selectedSubcategoryId = $selectedSubcategoryIds->first();

    $generalAttributes = $attributeGroups->get('general', collect());
    if (!($generalAttributes instanceof \Illuminate\Support\Collection)) {
        $generalAttributes = collect($generalAttributes ?? []);
    }
    $specificAttributeGroups = $attributeGroups->except(['general']);
    $hasAnySpecificGroups = $specificAttributeGroups->first(fn ($group) => $group->count() > 0) !== null;
    $hasAttributeFilters = $generalAttributes->count() > 0 || $hasAnySpecificGroups;
    $visibleSpecificAttributeGroups = $hasSelectedSubcategories
        ? $specificAttributeGroups->filter(function ($group, $key) use ($selectedSubcategoryIds) {
            return $selectedSubcategoryIds->contains((int) $key) && $group->count() > 0;
        })
        : collect();

    $selectedAttributeFilters = [];
    foreach (($filters['attributes'] ?? []) as $attrSlug => $values) {
        $selectedAttributeFilters[$attrSlug] = array_map('strval', (array) $values);
    }

    $resolveImage = function ($path) {
        if (!$path) return '';
        if (preg_match('/^https?:\/\//i', $path)) return $path;
        $normalized = ltrim($path, '/');
        if (\Illuminate\Support\Str::startsWith($normalized, 'public/')) {
            $normalized = \Illuminate\Support\Str::after($normalized, 'public/');
        }
        if (\Illuminate\Support\Str::startsWith($normalized, 'storage/')) {
            return '/' . $normalized;
        }
        if (\Illuminate\Support\Facades\Storage::disk('public')->exists($normalized)) {
            return \Illuminate\Support\Facades\Storage::url($normalized);
        }
        return '/' . $normalized;
    };
@endphp

<!-- Mobile top bar -->
<div class="md:hidden fixed top-0 left-0 right-0 z-50 bg-black border-b border-[#262626]" style="height: var(--header-h);">
    <div class="flex items-center justify-between px-4 h-full">
        <a href="/" class="flex items-center gap-2">
            <div class="w-8 h-8 relative">
                <img src="/image/logo.png" alt="Toonga" class="w-full h-full object-contain">
            </div>
            <div class="text-[#f3b93a] font-medium">Toonga</div>
        </a>
        @guest
            <a href="/login" class="w-8 h-8 flex items-center justify-center rounded-full bg-[#262626]">
                <i class="fas fa-user text-sm text-gray-300"></i>
            </a>
        @else
            <div class="relative">
                <button id="mobile-user-dropdown-toggle" class="w-8 h-8 flex items-center justify-center rounded-full bg-[#f3b93a] text-black font-bold text-sm">
                    {{ strtoupper(substr(auth()->user()->name ?? 'U',0,1)) }}
                </button>
                <div id="mobile-user-dropdown" class="absolute top-full right-0 mt-2 w-48 bg-black border border-[#262626] rounded-lg shadow-lg hidden">
                    <div class="px-4 py-2 border-b border-[#262626]">
                        <div class="text-sm text-gray-300">Signed in {{ auth()->user()->email }}</div>
                    </div>
                    <a href="/account" class="block px-4 py-2 text-sm text-white hover:bg-[#262626]">My Account</a>
                    <form method="POST" action="{{ route('logout') }}" class="block">
                        @csrf
                        <button type="submit" class="w-full text-left px-4 py-2 text-sm text-white hover:bg-[#262626]">Logout</button>
                    </form>
                </div>
            </div>
        @endguest
    </div>
</div>

@include('partials.site-header')

<!-- Page wrapper -->
<div class="page-content flex min-h-screen bg-black text-white">
    <!-- Mobile filter toggle -->
    <button id="mobileFilterToggle" class="md:hidden fixed bottom-4 right-4 z-50 bg-accent text-black rounded-full p-4 shadow-lg">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path>
        </svg>
    </button>

    <!-- ========== SIDEBAR SECTION ========== -->
    <aside id="filterSidebar" class="w-64 border-r fixed left-0 z-40 transition-transform duration-300 sidebar-panel"
         style="background-color:#0a0a0a; border-color:#1a1a1a;">
        <div class="sidebar-scroll">
            <div class="mb-5">
                <h2 class="text-sm font-bold uppercase tracking-wide" style="color:#f0b739;">Refine Selection</h2>
            </div>
                        <div>
                <h3 class="text-white text-xs font-medium mb-2.5 uppercase tracking-wider">vendors</h3>
                <div class="space-y-2" style="margin-bottom:10px ">
                    @if($vendors->count() > 0)
                        @foreach($vendors as $vendor)
                            @php
                                $isSelected = in_array($vendor->id, $filters['brand'] ?? []);
                            @endphp
                            <label class="flex items-center space-x-2 cursor-pointer">
                                <input type="checkbox" name="brand[]" value="{{ $vendor->id }}" 
                                       class="w-3 h-3 bg-black border border-gray-600 rounded-sm"
                                       {{ $isSelected ? 'checked' : '' }}
                                       onchange="this.form.submit();">
                                <span class="text-white text-xs">{{ $vendor->business_name }}</span>
                            </label>
                        @endforeach
                    @else
                        <div class="text-gray-500 text-xs">No brands available</div>
                    @endif
                </div>
            </div>
            <form method="GET" class="space-y-5">
            <div>
                <h3 class="text-white text-xs font-medium mb-2.5 uppercase tracking-wider">COLLECTION</h3>
                <div class="grid grid-cols-2 gap-2">
                    <label class="chip {{ $selectedSubcategoryId ? '' : 'is-selected' }} flex items-center justify-center px-2 py-2 rounded-md cursor-pointer text-xs font-medium min-h-[32px]">
                        <input type="radio" name="sub" value="" class="hidden" style="display:none;" {{ $selectedSubcategoryId ? '' : 'checked' }} onchange="this.form.submit();">
                        <span>All</span>
                    </label>
                    @foreach($subcategories as $sub)
                        @php
                            $isSelected = $selectedSubcategoryId === $sub->id;
                            $displayName = strlen($sub->name) > 9 ? substr($sub->name, 0, 8) . '...' : $sub->name;
                        @endphp
                        <label class="chip {{ $isSelected ? 'is-selected' : '' }} flex items-center justify-center px-2 py-2 rounded-md cursor-pointer text-xs min-h-[32px]">
                            <input type="radio" name="sub" value="{{ $sub->id }}" class="hidden" style="display:none;" {{ $isSelected ? 'checked' : '' }} onchange="this.form.submit();">
                            {{ $displayName }}
                        </label>
                    @endforeach
                </div>
            </div>

            @if($hasAttributeFilters)
            <div>
                <h3 class="text-white text-xs font-medium mb-2.5 uppercase tracking-wider">ATTRIBUTES</h3>
                <div class="space-y-4">
                    @if($generalAttributes->isNotEmpty())
                        <div class="filter-group-card">
                            <div class="filter-group-header">
                                <span class="filter-group-title">General</span>
                                <span class="filter-group-subtle">Applies to every collection</span>
                            </div>
                            <div class="space-y-2">
                                @foreach($generalAttributes as $attribute)
                                    @php
                                        $appliedValues = array_values(array_unique($selectedAttributeFilters[$attribute['slug']] ?? []));
                                    @endphp
                                    <details class="attribute-item" @if(!empty($appliedValues)) open @endif>
                                        <summary class="attribute-toggle">
                                            <span class="attribute-name">{{ $attribute['name'] }}</span>
                                            <span class="attribute-meta">
                                                @if(!empty($appliedValues))
                                                    <span class="attribute-count">{{ count($appliedValues) }} selected</span>
                                                @endif
                                                <svg class="attribute-chevron" viewBox="0 0 20 20" fill="none" stroke="currentColor">
                                                    <path d="M6 8l4 4 4-4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </span>
                                        </summary>
                                        <div class="attribute-options">
                                            @foreach($attribute['options'] as $option)
                                                @php
                                                    $optionLabel = $option['label'] ?? $option['value'] ?? '';
                                                    $optionValue = (string) ($option['value'] ?? '');
                                                    $optionId = $option['id'] ?? null;
                                                    $isChecked = in_array($optionValue, $appliedValues, true)
                                                        || ($optionId !== null && in_array((string) $optionId, $appliedValues, true));
                                                @endphp
                                                <label class="chip {{ $isChecked ? 'is-selected' : '' }} flex items-center gap-2 px-3 py-2 rounded-md cursor-pointer text-[11px] font-medium min-h-[32px]">
                                                    <input type="checkbox"
                                                        name="attr[{{ $attribute['slug'] }}][]"
                                                        value="{{ $optionValue }}"
                                                        @if($optionId !== null) data-option-id="{{ $optionId }}" @endif
                                                        class="hidden"
                                                        {{ $isChecked ? 'checked' : '' }}
                                                        onchange="this.form.submit();">
                                                    <span class="truncate max-w-[120px]">{{ $optionLabel }}</span>
                                                </label>
                                            @endforeach
                                        </div>
                                    </details>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if($hasSelectedSubcategories)
                        @if($visibleSpecificAttributeGroups->isEmpty())
                            <div class="filter-hint">
                                We don’t have attribute filters for the selected collection yet.
                            </div>
                        @else
                            @foreach($visibleSpecificAttributeGroups as $groupKey => $attributes)
                                @php
                                    $groupLabel = $subcategoryNameMap[(int) $groupKey] ?? 'Collection';
                                @endphp
                                <div class="filter-group-card">
                                    <div class="filter-group-header">
                                        <span class="filter-group-title">{{ $groupLabel }}</span>
                                        <span class="filter-group-subtle">Specific to this selection</span>
                                    </div>
                                    <div class="space-y-2">
                                        @foreach($attributes as $attribute)
                                            @php
                                                $appliedValues = array_values(array_unique($selectedAttributeFilters[$attribute['slug']] ?? []));
                                            @endphp
                                            <details class="attribute-item" @if(!empty($appliedValues)) open @endif>
                                                <summary class="attribute-toggle">
                                                    <span class="attribute-name">{{ $attribute['name'] }}</span>
                                                    <span class="attribute-meta">
                                                        @if(!empty($appliedValues))
                                                            <span class="attribute-count">{{ count($appliedValues) }} selected</span>
                                                        @endif
                                                        <svg class="attribute-chevron" viewBox="0 0 20 20" fill="none" stroke="currentColor">
                                                            <path d="M6 8l4 4 4-4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                        </svg>
                                                    </span>
                                                </summary>
                                                <div class="attribute-options">
                                                    @foreach($attribute['options'] as $option)
                                                        @php
                                                            $optionLabel = $option['label'] ?? $option['value'] ?? '';
                                                            $optionValue = (string) ($option['value'] ?? '');
                                                            $optionId = $option['id'] ?? null;
                                                            $isChecked = in_array($optionValue, $appliedValues, true)
                                                                || ($optionId !== null && in_array((string) $optionId, $appliedValues, true));
                                                        @endphp
                                                        <label class="chip {{ $isChecked ? 'is-selected' : '' }} flex items-center gap-2 px-3 py-2 rounded-md cursor-pointer text-[11px] font-medium min-h-[32px]">
                                                            <input type="checkbox"
                                                                name="attr[{{ $attribute['slug'] }}][]"
                                                                value="{{ $optionValue }}"
                                                                @if($optionId !== null) data-option-id="{{ $optionId }}" @endif
                                                                class="hidden"
                                                                {{ $isChecked ? 'checked' : '' }}
                                                                onchange="this.form.submit();">
                                                            <span class="truncate max-w-[120px]">{{ $optionLabel }}</span>
                                                        </label>
                                                    @endforeach
                                                </div>
                                            </details>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    @elseif($hasAnySpecificGroups)
                        <div class="filter-hint">
                            Select a subcategory above to reveal its tailored attribute filters.
                        </div>
                    @endif
                </div>
            </div>
            @endif

            <div>
                <h3 class="text-white text-xs font-medium mb-2.5 uppercase tracking-wider">PRICE RANGE (RWF)</h3>
                <div class="space-y-2">
                    <div class="flex justify-between text-xs text-gray-400 mb-1">
                        <span>Min</span>
                        <span>Max</span>
                    </div>
                    <div class="flex space-x-2">
                        <input type="number" name="min_price" value="{{ $filters['min_price'] ?? '' }}" placeholder="0" 
                               class="w-full px-2 py-1.5 rounded-md text-white text-xs placeholder-gray-400 focus:outline-none"
                               style="background-color:#000000; border:1px solid #2a2a2a;">
                        <input type="number" name="max_price" value="{{ $filters['max_price'] ?? '' }}" placeholder="500K" 
                               class="w-full px-2 py-1.5 rounded-md text-white text-xs placeholder-gray-400 focus:outline-none"
                               style="background-color:#000000; border:1px solid #2a2a2a;">
                    </div>
                </div>
            </div>

            <button type="submit" class="w-full px-3 py-2 font-medium rounded-md transition-colors text-sm btn-primary">
                Apply Filters
            </button>
            </form>
        </div>
    </aside>

    <!-- ========== MAIN CONTENT AREA ========== -->
    <div class="flex-1 bg-black products-main">
        @php
            $view = request('view','grid');
            $allowedViews = ['grid', 'list', 'timeline'];
            if (!in_array($view, $allowedViews, true)) {
                $view = 'grid';
            }
        @endphp
        
        <!-- ========== TOP BAR WITH SEARCH & FILTERS ========== -->
        <div class="products-toolbar z-30 mt-4" 
             style="background-color: rgba(0, 0, 0, 0.98); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px);">
            <div class="toolbar-inner px-4 sm:px-50 py-2">
                <div class="flex items-center gap-3">
                    <!-- Search Bar -->
                    <div class="flex-1 relative">
                        <input type="text" placeholder="Search beverages, brands, and more..." 
                               class="w-full px-4 py-2.5 pl-10 rounded-lg text-sm"
                               style="background: #000; border: 1px solid #262626; color: #e5e7eb;">
                        <svg class="w-5 h-5 absolute left-3 top-1/2 transform -translate-y-1/2" 
                             style="color: #6b7280;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    
                    
                    <!-- View Toggle -->
                    <div class="view-toggle" role="tablist" aria-label="Products view">
                        <a href="{{ request()->fullUrlWithQuery(['view' => 'grid']) }}" role="tab" aria-selected="{{ $view === 'grid' ? 'true' : 'false' }}" title="Grid view" class="view-btn {{ $view === 'grid' ? 'is-active' : '' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <rect x="3" y="3" width="7" height="7" rx="1"/>
                                <rect x="14" y="3" width="7" height="7" rx="1"/>
                                <rect x="3" y="14" width="7" height="7" rx="1"/>
                                <rect x="14" y="14" width="7" height="7" rx="1"/>
                            </svg>
                            <span class="view-label">Grid</span>
                        </a>

                        <a href="{{ request()->fullUrlWithQuery(['view' => 'list']) }}" role="tab" aria-selected="{{ $view === 'list' ? 'true' : 'false' }}" title="List view" class="view-btn {{ $view === 'list' ? 'is-active' : '' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 6h13M8 12h13M8 18h13"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6h.01M3 12h.01M3 18h.01"/>
                            </svg>
                            <span class="view-label">List</span>
                        </a>
                        <a href="{{ request()->fullUrlWithQuery(['view' => 'timeline']) }}" role="tab" aria-selected="{{ $view === 'timeline' ? 'true' : 'false' }}" title="Timeline view" class="view-btn {{ $view === 'timeline' ? 'is-active' : '' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 6h13M8 12h13M8 18h13"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6v.01M3 12v.01M3 18v.01"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6c2.2 0 4 1.8 4 4s-1.8 4-4 4 1.8 4 4 4"/>
                            </svg>
                            <span class="view-label">Timeline</span>
                        </a>
                    </div>
                </div>
                
                <!-- Breadcrumb / Category Info -->
                <div class="flex items-center gap-2 text-xs" style="color: #9ca3af;">
                    <span style="color: #f0b739; font-weight: 600;">{{ $category->name ?? 'Products' }}</span>
                    <span>•</span>
                    <span>
                        @if($products->total() > 0)
                            {{ $products->total() }} products
                        @else
                            No products
                        @endif
                    </span>
                </div>
            </div>
        </div>

        <!-- ========== PRODUCTS GRID SECTION ========== -->
        <div class="products-container p-30 sm:p-15 pb-16">
            <!-- Mobile Bottom Navigation -->
            <nav class="md:hidden fixed bottom-0 left-0 right-0 bg-black border-t border-[#262626] z-50 py-2">
                <div class="grid grid-cols-4 gap-1">
                    <a href="/" class="flex flex-col items-center justify-center p-2 text-[#f3b93a]">
                        <i class="fas fa-home text-lg"></i>
                        <span class="text-xs mt-1">Home</span>
                    </a>
                    <a href="{{ route('cart.index') }}" class="flex flex-col items-center justify-center p-2 text-gray-400">
                        <div class="relative">
                            <i class="fas fa-shopping-cart text-lg"></i>
                            @if($cartCount > 0)
                                <span class="absolute -top-1 -right-2 bg-[#f3b93a] text-black text-xs rounded-full w-4 h-4 flex items-center justify-center">
                                    {{ min($cartCount, 9) }}
                                </span>
                            @endif
                        </div>
                        <span class="text-xs mt-1">Cart</span>
                    </a>
                    <a href="#" class="flex flex-col items-center justify-center p-2 text-gray-400">
                        <i class="fas fa-wallet text-lg"></i>
                        <span class="text-xs mt-1">Pay</span>
                    </a>
                    <a href="/account" class="flex flex-col items-center justify-center p-2 text-gray-400">
                        <i class="fas fa-user text-lg"></i>
                        <span class="text-xs mt-1">Account</span>
                    </a>
                </div>
            </nav>

            @if($products->count() > 0)
                @php $activeDiscount = $activeDiscount ?? 0; @endphp
                @if($view === 'grid')
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-3 sm:gap-4">
                    @foreach($products as $product)
                        @php
                            $price = (int) ($product->price ?? $product->amount ?? 0);
                            $hasDiscount = (int)$activeDiscount > 0;
                            $discounted = $hasDiscount ? max(0, $price - ($price * $activeDiscount) / 100) : $price;
                            $status = strtolower((string)($product->status ?? ''));
                            $isOut = $status === 'out of stock' || $status === 'out' || $status === 'soldout' || (isset($product->stock_quantity) && (int)$product->stock_quantity === 0);
                            $brand = $product->brand ?? $product->vendor_name ?? null;
                        @endphp
                        <div class="group">
                            <article class="card-lux relative flex {{ $view === 'list' ? 'flex-row items-stretch' : 'flex-col' }} overflow-hidden rounded-2xl border shadow-sm hover:shadow-lg transition-all duration-300 cursor-pointer select-none outline-none focus-visible:ring-2 focus-visible:ring-offset-0 {{ $isOut ? 'opacity-60' : '' }}"
                                     onclick="openProductModal({
                                         id: {{ $product->id }},
                                         name: {{ json_encode($product->name) }},
                                         brand: {{ json_encode($brand ?? '') }},
                                         price: {{ $discounted }},
                                         originalPrice: {{ $price }},
                                         hasDiscount: {{ $hasDiscount ? 'true' : 'false' }},
                                         discount: {{ $activeDiscount }},
                                         image: {{ json_encode($resolveImage($product->featured_image ?? optional($product->images()->orderBy('sort_order')->orderBy('id')->first())->path ?? optional($product->images()->orderBy('sort_order')->orderBy('id')->first())->url ?? null)) }},
                                         description: {{ json_encode($product->description ?? 'No description available.') }},
                                         isOut: {{ $isOut ? 'true' : 'false' }},
                                         milesReward: {{ $product->miles_reward ?? 0 }}
                                     })"
                                     style="
                                        background-color:#000000;
                                        border-color: rgba(240,183,57,0.18);
                                        box-shadow: 0 4px 32px -6px rgba(0,0,0,0.55), 0 0 0 1px rgba(240,183,57,0.05);
                                        backdrop-filter: blur(10px) saturate(140%);
                                        -webkit-backdrop-filter: blur(10px) saturate(140%);
                                     "
                                     aria-label="Product: {{ $product->name }}{{ $isOut ? ' (Out of Stock)' : '' }}">
                                @if($hasDiscount)
                                    <div class="absolute top-2 right-2 z-10">
                                        <span class="inline-flex rounded-full px-2 py-0.5 text-[10px] font-medium" style="background:#f0b739; color:#0a0a0a; box-shadow: 0 2px 4px rgba(0,0,0,0.4)">-{{ $activeDiscount }}%</span>
                                    </div>
                                @endif

                                <div class="relative {{ $view === 'list' ? 'w-28 h-28 sm:w-32 sm:h-32 flex-shrink-0' : 'w-full h-36' }}" style="background: linear-gradient(135deg, #0a0a0a 0%, #1a1a1a 50%, #0a0a0a 100%);">
                                    <img src="{{ $resolveImage($product->featured_image ?? optional($product->images()->orderBy('sort_order')->orderBy('id')->first())->path ?? optional($product->images()->orderBy('sort_order')->orderBy('id')->first())->url ?? null) }}" alt="{{ $product->name }}" loading="lazy" class="h-full w-full object-contain object-center p-2 transition-transform duration-500 group-hover:scale-105"
                                         onerror="this.src='data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%22200%22 height=%22300%22><rect fill=%22%23000000%22 width=%22200%22 height=%22300%22/><text x=%2250%25%22 y=%2250%25%22 text-anchor=%22middle%22 fill=%22%239CA3AF%22 font-size=%2214%22>No Image</text></svg>'">
                                    @if($isOut)
                                        <div class="absolute inset-0 flex items-center justify-center bg-black/50 text-sm font-medium text-gray-200 backdrop-blur-sm">Out of Stock</div>
                                    @endif
                                    <div class="pointer-events-none absolute inset-0" style="background: linear-gradient(to top, rgba(0,0,0,0.4), rgba(0,0,0,0) 50%)"></div>
                                </div>

                                <div class="p-2 flex flex-col gap-2 {{ $view === 'list' ? 'flex-1 min-w-0' : '' }}">
                                    <div class="flex items-center gap-2">
                                        <h3 class="truncate font-semibold text-[12px]" style="color:#f5f5f5" title="{{ $product->name }}">{{ $product->name }}</h3>
                                        @if($brand)
                                            <span class="h-1 w-1 rounded-full" style="background-color: rgba(240,183,57,0.55)"></span>
                                            <span class="truncate max-w-[70px] text-[11px]" style="color:#b5b5b5">{{ $brand }}</span>
                                        @endif
                                    </div>

                                    <div class="flex items-end gap-2">
                                        @if($hasDiscount)
                                            <span class="line-through text-xs" style="color:#3d3d3d">Rwf {{ number_format($price,0) }}</span>
                                        @endif
                                        <span class="font-bold text-[13px]" style="color:#f0b739;">
                                            Rwf {{ number_format($discounted, 0) }}
                                        </span>
                                    </div>

                                    @if(!empty($product->can_have_miles) && ($product->miles_reward ?? 0) > 0)
                                        <div class="text-[11px]" style="color:#b5b5b5">Est. Reward: {{ number_format($product->miles_reward) }} miles</div>
                                    @endif

                                    <div class="mt-1 flex gap-2">
                                        <form method="POST" action="{{ route('cart.add') }}" class="flex-1" onclick="event.stopPropagation();">
                                            @csrf
                                            <input type="hidden" name="product_id" value="{{ $product->id }}" />
                                            <input type="hidden" name="quantity" value="1" />
                                            <button type="submit" class="w-full inline-flex items-center justify-center gap-1 rounded-md border font-medium px-2 py-1 text-[11px] disabled:cursor-not-allowed disabled:opacity-40 btn-outline-primary"
                                                @if($isOut) disabled @endif>
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
                                                Cart
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('cart.buy') }}" class="flex-1" onclick="event.stopPropagation();">
                                            @csrf
                                            <input type="hidden" name="product_id" value="{{ $product->id }}" />
                                            <input type="hidden" name="quantity" value="1" />
                                            <button type="submit" class="w-full inline-flex items-center justify-center gap-1 rounded-md font-semibold px-2 py-1 text-[11px] disabled:cursor-not-allowed disabled:opacity-40 btn-primary"
                                                @if($isOut) disabled @endif>
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 6h15l-1.5 9H7.5L6 6z"/><circle cx="9" cy="20" r="1"/><circle cx="18" cy="20" r="1"/></svg>
                                                Buy
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
                @elseif($view === 'list')
                    <div class="product-list">
                        <div class="product-list-head" aria-hidden="true">
                            <div class="plh-cell">Product</div>
                            <div class="plh-cell plh-price">Price</div>
                            <div class="plh-cell plh-actions">Actions</div>
                        </div>

                        @foreach($products as $product)
                            @php
                                $price = (int) ($product->price ?? $product->amount ?? 0);
                                $hasDiscount = (int)$activeDiscount > 0;
                                $discounted = $hasDiscount ? max(0, $price - ($price * $activeDiscount) / 100) : $price;
                                $status = strtolower((string)($product->status ?? ''));
                                $isOut = $status === 'out of stock' || $status === 'out' || $status === 'soldout' || (isset($product->stock_quantity) && (int)$product->stock_quantity === 0);
                                $brand = $product->brand ?? $product->vendor_name ?? null;
                            @endphp

                            <article class="product-row relative overflow-hidden rounded-2xl border cursor-pointer select-none outline-none focus-visible:ring-2 focus-visible:ring-offset-0 {{ $isOut ? 'opacity-60' : '' }}"
                                     onclick="openProductModal({
                                         id: {{ $product->id }},
                                         name: {{ json_encode($product->name) }},
                                         brand: {{ json_encode($brand ?? '') }},
                                         price: {{ $discounted }},
                                         originalPrice: {{ $price }},
                                         hasDiscount: {{ $hasDiscount ? 'true' : 'false' }},
                                         discount: {{ $activeDiscount }},
                                         image: {{ json_encode($resolveImage($product->featured_image ?? optional($product->images()->orderBy('sort_order')->orderBy('id')->first())->path ?? optional($product->images()->orderBy('sort_order')->orderBy('id')->first())->url ?? null)) }},
                                         description: {{ json_encode($product->description ?? 'No description available.') }},
                                         isOut: {{ $isOut ? 'true' : 'false' }},
                                         milesReward: {{ $product->miles_reward ?? 0 }}
                                     })"
                                     style="background-color:#000000; border-color: rgba(240,183,57,0.18); box-shadow: 0 6px 26px -14px rgba(0,0,0,0.75);"
                                     aria-label="Product: {{ $product->name }}{{ $isOut ? ' (Out of Stock)' : '' }}">

                                @if($hasDiscount)
                                    <div class="absolute top-3 right-3 z-10">
                                        <span class="inline-flex rounded-full px-2 py-0.5 text-[10px] font-medium" style="background:#f0b739; color:#0a0a0a; box-shadow: 0 2px 4px rgba(0,0,0,0.4)">-{{ $activeDiscount }}%</span>
                                    </div>
                                @endif

                                <div class="product-row-inner">
                                    <div class="product-row-product">
                                        <div class="product-row-media relative rounded-xl overflow-hidden"
                                             style="background: linear-gradient(135deg, #0a0a0a 0%, #1a1a1a 50%, #0a0a0a 100%);">
                                            <img src="{{ $resolveImage($product->featured_image ?? optional($product->images()->orderBy('sort_order')->orderBy('id')->first())->path ?? optional($product->images()->orderBy('sort_order')->orderBy('id')->first())->url ?? null) }}" alt="{{ $product->name }}" loading="lazy" class="product-row-img"
                                                 onerror="this.src='data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%22240%22 height=%22180%22><rect fill=%22%23000000%22 width=%22240%22 height=%22180%22/><text x=%2250%25%22 y=%2250%25%22 text-anchor=%22middle%22 fill=%22%239CA3AF%22 font-size=%2214%22 dy=%22.3em%22>No Image</text></svg>'">
                                            @if($isOut)
                                                <div class="absolute inset-0 flex items-center justify-center bg-black/50 text-sm font-medium text-gray-200 backdrop-blur-sm">Out of Stock</div>
                                            @endif
                                        </div>

                                        <div class="product-row-titlewrap">
                                            <h3 class="product-row-title" style="color:#f5f5f5" title="{{ $product->name }}">{{ $product->name }}</h3>
                                            <div class="product-row-meta" style="color:#b5b5b5">
                                                @if($brand)
                                                    <span class="product-row-brand">{{ $brand }}</span>
                                                    <span class="product-row-dot" aria-hidden="true"></span>
                                                @endif
                                                <span class="product-row-cat">Beverage</span>
                                                @if($isOut)
                                                    <span class="product-row-pill" style="border-color: rgba(248,113,113,0.35); color: rgba(248,113,113,0.95); background: rgba(248,113,113,0.08);">Out of stock</span>
                                                @else
                                                    <span class="product-row-pill" style="border-color: rgba(34,197,94,0.30); color: rgba(74,222,128,0.95); background: rgba(34,197,94,0.08);">Available</span>
                                                @endif
                                            </div>

                                            @if(!empty($product->can_have_miles) && ($product->miles_reward ?? 0) > 0)
                                                <div class="product-row-reward" style="color:#b5b5b5">Est. Reward: {{ number_format($product->miles_reward) }} miles</div>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="product-row-pricecell" aria-label="Price">
                                        @if($hasDiscount)
                                            <div class="product-row-old" style="color:#3d3d3d">Rwf {{ number_format($price,0) }}</div>
                                        @endif
                                        <div class="product-row-now" style="color:#f0b739;">Rwf {{ number_format($discounted, 0) }}</div>
                                    </div>

                                    <div class="product-row-actionscell" onclick="event.stopPropagation();" aria-label="Actions">
                                        <form method="POST" action="{{ route('cart.add') }}" class="product-row-action">
                                            @csrf
                                            <input type="hidden" name="product_id" value="{{ $product->id }}" />
                                            <input type="hidden" name="quantity" value="1" />
                                            <button type="submit" class="w-full inline-flex items-center justify-center gap-2 rounded-md border font-medium px-3 py-2 text-[13px] disabled:cursor-not-allowed disabled:opacity-40 btn-outline-primary" @if($isOut) disabled @endif>
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
                                                Cart
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('cart.buy') }}" class="product-row-action">
                                            @csrf
                                            <input type="hidden" name="product_id" value="{{ $product->id }}" />
                                            <input type="hidden" name="quantity" value="1" />
                                            <button type="submit" class="w-full inline-flex items-center justify-center gap-2 rounded-md font-semibold px-3 py-2 text-[13px] disabled:cursor-not-allowed disabled:opacity-40 btn-primary" @if($isOut) disabled @endif>
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 6h15l-1.5 9H7.5L6 6z"/><circle cx="9" cy="20" r="1"/><circle cx="18" cy="20" r="1"/></svg>
                                                Buy
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @elseif($view === 'kanban')
                    @php
                        $activeDiscount = $activeDiscount ?? 0;
                        $subcats = collect($subcategories ?? []);
                        $subcatIdToName = $subcats
                            ->filter(fn ($s) => isset($s->id))
                            ->mapWithKeys(fn ($s) => [(int) $s->id => (string) ($s->name ?? 'Collection')])
                            ->all();

                        // Always show these primary columns first.
                        $primaryKanbanOrder = ['Spirits', 'Wine', 'Vodka', 'Beer'];
                        $kanbanColumns = collect($primaryKanbanOrder)->mapWithKeys(fn ($name) => [$name => []])->all();

                        // Append any remaining collections in sidebar order (only if they end up having items).
                        $sidebarOrder = $subcats
                            ->filter(fn ($s) => isset($s->name))
                            ->map(fn ($s) => (string) $s->name)
                            ->values();

                        foreach ($sidebarOrder as $name) {
                            if (!array_key_exists($name, $kanbanColumns)) {
                                $kanbanColumns[$name] = [];
                            }
                        }

                        // Fallback bucket for products without a known/loaded subcategory.
                        $kanbanColumns['Other'] = [];

                        foreach ($products as $product) {
                            $subId = (int) ($product->subcategory_id ?? ($product->subcategory->id ?? 0));
                            $colName = $subcatIdToName[$subId] ?? null;
                            if ($colName && array_key_exists($colName, $kanbanColumns)) {
                                $kanbanColumns[$colName][] = $product;
                            } else {
                                $kanbanColumns['Other'][] = $product;
                            }
                        }

                        // Show the primary columns even if empty; hide any other empty columns.
                        $kanbanColumns = collect($kanbanColumns)
                            ->filter(function ($items, $name) use ($primaryKanbanOrder) {
                                if (in_array($name, $primaryKanbanOrder, true)) {
                                    return true;
                                }
                                return is_array($items) && count($items) > 0;
                            })
                            ->all();

                        // Hide "Other" if it has no items.
                        if (empty($kanbanColumns['Other'])) {
                            unset($kanbanColumns['Other']);
                        }
                    @endphp
                    <div class="kanban-scroll">
                        <div class="kanban-cols">
                            @foreach($kanbanColumns as $colTitle => $colProducts)
                                <section class="kanban-col rounded-2xl border" style="background: rgba(0,0,0,0.65); border-color: rgba(38,38,38,0.9);">
                                    <div class="kanban-col-head px-4 py-3 border-b" style="border-color: rgba(38,38,38,0.9);">
                                        <div class="flex items-center justify-between">
                                            <h3 class="text-sm font-semibold truncate" style="color:#f5f5f5;" title="{{ $colTitle }}">{{ $colTitle }}</h3>
                                            <span class="text-xs" style="color:#9ca3af;">{{ count($colProducts) }}</span>
                                        </div>
                                    </div>
                                    <div class="kanban-col-body p-3 space-y-3">
                                        @forelse($colProducts as $product)
                                        @php
                                            $price = (int) ($product->price ?? $product->amount ?? 0);
                                            $hasDiscount = (int)$activeDiscount > 0;
                                            $discounted = $hasDiscount ? max(0, $price - ($price * $activeDiscount) / 100) : $price;
                                            $status = strtolower((string)($product->status ?? ''));
                                            $isOut = $status === 'out of stock' || $status === 'out' || $status === 'soldout' || (isset($product->stock_quantity) && (int)$product->stock_quantity === 0);
                                            $brand = $product->brand ?? $product->vendor_name ?? null;
                                        @endphp
                                        <div class="group">
                                            <article class="relative flex items-stretch gap-3 overflow-hidden rounded-2xl border transition-all duration-300 cursor-pointer select-none outline-none focus-visible:ring-2 focus-visible:ring-offset-0 {{ $isOut ? 'opacity-60' : '' }}"
                                                     onclick="openProductModal({
                                                         id: {{ $product->id }},
                                                         name: {{ json_encode($product->name) }},
                                                         brand: {{ json_encode($brand ?? '') }},
                                                         price: {{ $discounted }},
                                                         originalPrice: {{ $price }},
                                                         hasDiscount: {{ $hasDiscount ? 'true' : 'false' }},
                                                         discount: {{ $activeDiscount }},
                                                         image: {{ json_encode($resolveImage($product->featured_image ?? optional($product->images()->orderBy('sort_order')->orderBy('id')->first())->path ?? optional($product->images()->orderBy('sort_order')->orderBy('id')->first())->url ?? null)) }},
                                                         description: {{ json_encode($product->description ?? 'No description available.') }},
                                                         isOut: {{ $isOut ? 'true' : 'false' }},
                                                         milesReward: {{ $product->miles_reward ?? 0 }}
                                                     })"
                                                     style="background-color:#000000; border-color: rgba(240,183,57,0.18); box-shadow: 0 4px 28px -10px rgba(0,0,0,0.6);"
                                                     aria-label="Product: {{ $product->name }}{{ $isOut ? ' (Out of Stock)' : '' }}">
                                                <div class="relative w-20 h-20 flex-shrink-0" style="background: linear-gradient(135deg, #0a0a0a 0%, #141414 60%, #0a0a0a 100%);">
                                                    <img src="{{ $resolveImage($product->featured_image ?? optional($product->images()->orderBy('sort_order')->orderBy('id')->first())->path ?? optional($product->images()->orderBy('sort_order')->orderBy('id')->first())->url ?? null) }}" alt="{{ $product->name }}" loading="lazy" class="h-full w-full object-contain p-2"
                                                         onerror="this.src='data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%22160%22 height=%22160%22 viewBox=%220 0 160 160%22><rect fill=%22%23000000%22 width=%22160%22 height=%22160%22/><text x=%2280%22 y=%2280%22 text-anchor=%22middle%22 fill=%22%239CA3AF%22 font-size=%2212%22 dy=%22.3em%22>No Image</text></svg>'">
                                                </div>
                                                <div class="py-2 pr-2 flex flex-col min-w-0 flex-1">
                                                    <div class="flex items-center gap-2">
                                                        <h4 class="truncate font-semibold text-[12px]" style="color:#f5f5f5" title="{{ $product->name }}">{{ $product->name }}</h4>
                                                        @if($brand)
                                                            <span class="h-1 w-1 rounded-full" style="background-color: rgba(240,183,57,0.55)"></span>
                                                            <span class="truncate text-[11px]" style="color:#b5b5b5">{{ $brand }}</span>
                                                        @endif
                                                    </div>
                                                    <div class="mt-1 flex items-end gap-2">
                                                        @if($hasDiscount)
                                                            <span class="line-through text-xs" style="color:#3d3d3d">Rwf {{ number_format($price,0) }}</span>
                                                        @endif
                                                        <span class="font-bold text-[12px]" style="color:#f0b739;">Rwf {{ number_format($discounted, 0) }}</span>
                                                    </div>
                                                    <div class="mt-2 flex gap-2" onclick="event.stopPropagation();">
                                                        <form method="POST" action="{{ route('cart.add') }}" class="flex-1">
                                                            @csrf
                                                            <input type="hidden" name="product_id" value="{{ $product->id }}" />
                                                            <input type="hidden" name="quantity" value="1" />
                                                            <button type="submit" class="w-full inline-flex items-center justify-center gap-1 rounded-md border font-medium px-2 py-1 text-[11px] disabled:cursor-not-allowed disabled:opacity-40 btn-outline-primary" @if($isOut) disabled @endif>
                                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
                                                                Cart
                                                            </button>
                                                        </form>
                                                        <form method="POST" action="{{ route('cart.buy') }}" class="flex-1">
                                                            @csrf
                                                            <input type="hidden" name="product_id" value="{{ $product->id }}" />
                                                            <input type="hidden" name="quantity" value="1" />
                                                            <button type="submit" class="w-full inline-flex items-center justify-center gap-1 rounded-md font-semibold px-2 py-1 text-[11px] disabled:cursor-not-allowed disabled:opacity-40 btn-primary" @if($isOut) disabled @endif>
                                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 6h15l-1.5 9H7.5L6 6z"/><circle cx="9" cy="20" r="1"/><circle cx="18" cy="20" r="1"/></svg>
                                                                Buy
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </article>
                                        </div>
                                        @empty
                                            <div class="text-sm text-gray-400 px-2 py-8 text-center">No items</div>
                                        @endforelse
                                    </div>
                                </section>
                            @endforeach
                        </div>
                    </div>
                @elseif($view === 'timeline')
                <div class="max-w-7xl mx-auto relative px-4 md:px-6">
                    <div class="timeline-line"></div>
                    <div class="flex flex-col gap-10 relative z-10">
                        @foreach($products as $i => $product)
                            @php
                                $isLeft = ($i % 2) === 0;
                                $brand = $product->brand ?? $product->vendor_name ?? '';
                                $img = $resolveImage($product->featured_image ?? optional($product->images()->orderBy('sort_order')->orderBy('id')->first())->path ?? optional($product->images()->orderBy('sort_order')->orderBy('id')->first())->url ?? null);
                            @endphp
                            <div class="relative">
                                <div class="grid grid-cols-[1fr_70px_1fr] md:grid-cols-[1fr_90px_1fr] items-center gap-4 md:gap-6">
                                    <div class="w-full flex items-center {{ $isLeft ? 'justify-end pr-2' : 'justify-start pl-2' }}">
                                        @if($isLeft)
                                            <div class="max-w-sm w-full">
                                                <div class="rounded-2xl border overflow-hidden"
                                                     style="background-color:#000000; border-color: rgba(240,183,57,0.25)">
                                                    <div class="h-36 bg-black/60 flex items-center justify-center">
                                                        <img src="{{ $img }}" alt="{{ $product->name }}" class="h-full w-full object-contain p-3"
                                                             onerror="this.src='data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%22200%22 height=%22160%22><rect fill=%22%23000000%22 width=%22200%22 height=%22160%22/><text x=%2250%25%22 y=%2250%25%22 text-anchor=%22middle%22 fill=%22%239CA3AF%22 font-size=%2212%22>No Image</text></svg>'" />
                                                    </div>
                                                    <div class="p-3">
                                                        <div class="flex items-center gap-2">
                                                            <h4 class="text-[13px] font-semibold text-white/95 truncate">{{ $product->name }}</h4>
                                                            @if($brand)
                                                                <span class="h-1 w-1 rounded-full" style="background-color: rgba(240,183,57,0.6)"></span>
                                                                <span class="text-[11px] text-gray-300 truncate max-w-[90px]">{{ $brand }}</span>
                                                            @endif
                                                        </div>
                                                        <div class="mt-1 text-[12px]" style="color:#f0b739;">Rwf {{ number_format((int) ($product->price ?? 0),0) }}</div>
                                                    </div>
                                                </div>
                                            </div>
                                        @else
                                            <div class="w-full max-w-sm cursor-default group">
                                                <div class="relative backdrop-blur-xl rounded-r-2xl p-4 border border-transparent transition-all duration-300 overflow-hidden"
                                                     style="background-color: rgba(0,0,0,0.55)">
                                                    <div class="relative z-10">
                                                        <h3 class="text-[14px] font-semibold text-white/95 truncate mb-1">{{ $product->name }}</h3>
                                                        @if($brand)
                                                            <div class="text-[11px] mb-2 font-medium uppercase" style="color:#f0b739">{{ $brand }}</div>
                                                        @endif
                                                        <p class="text-[12px] text-white/70 line-clamp-2">{{ $product->short_description ?? '' }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="relative flex items-center justify-center h-full">
                                        <div class="timeline-dot"></div>
                                    </div>
                                    <div class="w-full flex items-center justify-start pl-2">
                                        @if(!$isLeft)
                                            <div class="max-w-sm w-full">
                                                <div class="rounded-2xl border overflow-hidden"
                                                     style="background-color:#000000; border-color: rgba(240,183,57,0.25)">
                                                    <div class="h-36 bg-black/60 flex items-center justify-center">
                                                        <img src="{{ $img }}" alt="{{ $product->name }}" class="h-full w-full object-contain p-3"
                                                             onerror="this.src='data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%22200%22 height=%22160%22><rect fill=%22%23000000%22 width=%22200%22 height=%22160%22/><text x=%2250%25%22 y=%2250%25%22 text-anchor=%22middle%22 fill=%22%239CA3AF%22 font-size=%2212%22>No Image</text></svg>'" />
                                                    </div>
                                                    <div class="p-3">
                                                        <div class="flex items-center gap-2">
                                                            <h4 class="text-[13px] font-semibold text-white/95 truncate">{{ $product->name }}</h4>
                                                            @if($brand)
                                                                <span class="h-1 w-1 rounded-full" style="background-color: rgba(240,183,57,0.6)"></span>
                                                                <span class="text-[11px] text-gray-300 truncate max-w-[90px]">{{ $brand }}</span>
                                                            @endif
                                                        </div>
                                                        <div class="mt-1 text-[12px]" style="color:#f0b739;">Rwf {{ number_format((int) ($product->price ?? 0),0) }}</div>
                                                    </div>
                                                </div>
                                            </div>
                                        @else
                                            <div class="w-full max-w-sm cursor-default group">
                                                <div class="relative bg-[rgba(0,0,0,0.55)] backdrop-blur-xl rounded-l-2xl p-4 border border-transparent transition-all duration-300 overflow-hidden">
                                                    <div class="relative z-10">
                                                        <h3 class="text-[14px] font-semibold text-white/95 truncate mb-1">{{ $product->name }}</h3>
                                                        @if($brand)
                                                            <div class="text-[11px]" style="color:#f0b739">{{ $brand }}</div>
                                                        @endif
                                                        <p class="text-[12px] text-white/70 line-clamp-2">{{ $product->short_description ?? '' }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                @elseif($view === 'carousel')
                    <div class="overflow-x-auto pb-2" style="scroll-snap-type: x mandatory;">
                        <div class="flex gap-3 sm:gap-4" style="min-width: max-content;">
                            @foreach($products as $product)
                                @php
                                    $price = (int) ($product->price ?? $product->amount ?? 0);
                                    $hasDiscount = (int)$activeDiscount > 0;
                                    $discounted = $hasDiscount ? max(0, $price - ($price * $activeDiscount) / 100) : $price;
                                    $status = strtolower((string)($product->status ?? ''));
                                    $isOut = $status === 'out of stock' || $status === 'out' || $status === 'soldout' || (isset($product->stock_quantity) && (int)$product->stock_quantity === 0);
                                    $brand = $product->brand ?? $product->vendor_name ?? null;
                                @endphp
                                <div class="group" style="scroll-snap-align: start;">
                                    <article class="card-lux relative flex flex-col overflow-hidden rounded-2xl border shadow-sm hover:shadow-lg transition-all duration-300 cursor-pointer select-none outline-none focus-visible:ring-2 focus-visible:ring-offset-0 {{ $isOut ? 'opacity-60' : '' }}"
                                             onclick="openProductModal({
                                                 id: {{ $product->id }},
                                                 name: {{ json_encode($product->name) }},
                                                 brand: {{ json_encode($brand ?? '') }},
                                                 price: {{ $discounted }},
                                                 originalPrice: {{ $price }},
                                                 hasDiscount: {{ $hasDiscount ? 'true' : 'false' }},
                                                 discount: {{ $activeDiscount }},
                                                 image: {{ json_encode($resolveImage($product->featured_image ?? optional($product->images()->orderBy('sort_order')->orderBy('id')->first())->path ?? optional($product->images()->orderBy('sort_order')->orderBy('id')->first())->url ?? null)) }},
                                                 description: {{ json_encode($product->description ?? 'No description available.') }},
                                                 isOut: {{ $isOut ? 'true' : 'false' }},
                                                 milesReward: {{ $product->miles_reward ?? 0 }}
                                             })"
                                             style="
                                                width: 190px;
                                                background-color:#000000;
                                                border-color: rgba(240,183,57,0.18);
                                                box-shadow: 0 4px 32px -6px rgba(0,0,0,0.55), 0 0 0 1px rgba(240,183,57,0.05);
                                                backdrop-filter: blur(10px) saturate(140%);
                                                -webkit-backdrop-filter: blur(10px) saturate(140%);
                                             "
                                             aria-label="Product: {{ $product->name }}{{ $isOut ? ' (Out of Stock)' : '' }}">
                                        @if($hasDiscount)
                                            <div class="absolute top-2 right-2 z-10">
                                                <span class="inline-flex rounded-full px-2 py-0.5 text-[10px] font-medium" style="background:#f0b739; color:#0a0a0a; box-shadow: 0 2px 4px rgba(0,0,0,0.4)">-{{ $activeDiscount }}%</span>
                                            </div>
                                        @endif

                                        <div class="relative w-full h-36" style="background: linear-gradient(135deg, #0a0a0a 0%, #1a1a1a 50%, #0a0a0a 100%);">
                                            <img src="{{ $resolveImage($product->featured_image ?? optional($product->images()->orderBy('sort_order')->orderBy('id')->first())->path ?? optional($product->images()->orderBy('sort_order')->orderBy('id')->first())->url ?? null) }}" alt="{{ $product->name }}" loading="lazy" class="h-full w-full object-contain object-center p-2 transition-transform duration-500 group-hover:scale-105"
                                                 onerror="this.src='data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%22200%22 height=%22300%22><rect fill=%22%23000000%22 width=%22200%22 height=%22300%22/><text x=%2250%25%22 y=%2250%25%22 text-anchor=%22middle%22 fill=%22%239CA3AF%22 font-size=%2214%22>No Image</text></svg>'">
                                            @if($isOut)
                                                <div class="absolute inset-0 flex items-center justify-center bg-black/50 text-sm font-medium text-gray-200 backdrop-blur-sm">Out of Stock</div>
                                            @endif
                                            <div class="pointer-events-none absolute inset-0" style="background: linear-gradient(to top, rgba(0,0,0,0.4), rgba(0,0,0,0) 50%)"></div>
                                        </div>

                                        <div class="p-2 flex flex-col gap-2">
                                            <div class="flex items-center gap-2">
                                                <h3 class="truncate font-semibold text-[12px]" style="color:#f5f5f5" title="{{ $product->name }}">{{ $product->name }}</h3>
                                                @if($brand)
                                                    <span class="h-1 w-1 rounded-full" style="background-color: rgba(240,183,57,0.55)"></span>
                                                    <span class="truncate max-w-[70px] text-[11px]" style="color:#b5b5b5">{{ $brand }}</span>
                                                @endif
                                            </div>
                                            <div class="flex items-end gap-2">
                                                @if($hasDiscount)
                                                    <span class="line-through text-xs" style="color:#3d3d3d">Rwf {{ number_format($price,0) }}</span>
                                                @endif
                                                <span class="font-bold text-[13px]" style="color:#f0b739;">Rwf {{ number_format($discounted, 0) }}</span>
                                            </div>
                                        </div>
                                    </article>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            @else
                <div class="flex flex-col items-center justify-center py-16 sm:py-24 px-4">
                    <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-full flex items-center justify-center mb-6"
                         style="background: rgba(240,183,57,0.1); border: 2px solid rgba(240,183,57,0.3);">
                        <svg class="w-10 h-10 sm:w-12 sm:h-12" style="color: #f0b739;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                        </svg>
                    </div>
                    <h2 class="text-xl sm:text-2xl font-bold mb-3" style="color: #f5f5f5;">No products found</h2>
                    <p class="text-sm sm:text-base text-gray-400 text-center max-w-md mb-6">
                        We couldn't find any products matching your criteria. Try adjusting your filters or search terms.
                    </p>
                    <a href="{{ route('categories.products', $category->slug) }}" 
                       class="inline-flex items-center gap-2 px-6 py-3 rounded-lg font-semibold text-sm btn-primary">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                        Reset Filters
                    </a>
                </div>
            @endif

            @if($products->hasPages())
                <div class="mt-8 flex justify-center">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Product Details Modal -->
<div id="productModal" class="fixed inset-0 z-50 hidden items-center justify-center p-2 sm:p-4" style="background-color: rgba(0,0,0,0.95); backdrop-filter: blur(8px);">
    <div class="relative w-full max-w-4xl max-h-[95vh] overflow-hidden rounded-xl sm:rounded-2xl flex flex-col" 
         style="background-color: #000000; border: 1px sm:border-2 solid #f0b739; box-shadow: 0 25px 50px -12px rgba(240,183,57,0.25);">
        
        <!-- Close Button -->
        <button onclick="closeProductModal()" class="absolute top-2 right-2 sm:top-4 sm:right-4 z-10 w-8 h-8 sm:w-10 sm:h-10 flex items-center justify-center rounded-full transition-all hover:rotate-90"
                style="background-color: rgba(240,183,57,0.2); color: #f0b739;">
            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>

        <!-- Scrollable Content -->
        <!---- procts details cards---->
<div class="overflow-y-auto flex-1">
    <div class="grid md:grid-cols-2 gap-4 sm:gap-6 p-4 sm:p-6">
        <!-- Left: Image Gallery -->
        <div class="space-y-3 sm:space-y-4">
            <div class="relative rounded-lg sm:rounded-xl overflow-hidden aspect-square"
                 style="background: linear-gradient(135deg, #0a0a0a 0%, #1a1a1a 50%, #0a0a0a 100%);">
                <img id="modalMainImage"
                     src=""
                     alt=""
                     class="w-full h-full object-contain p-2 sm:p-3">
                <div id="modalDiscountBadge"
                     class="hidden absolute top-2 left-2 sm:top-3 sm:left-3 px-2 py-0.5 sm:px-2.5 sm:py-1 rounded-full text-[0.65rem] sm:text-xs font-semibold tracking-tight"
                     style="background: #f0b739; color: #000;">
                </div>
                <div id="modalOutOfStock"
                     class="hidden absolute inset-0 flex items-center justify-center text-sm sm:text-lg font-semibold text-white"
                     style="background-color: rgba(0,0,0,0.7); backdrop-filter: blur(4px);">
                    Out of Stock
                </div>
            </div>

            <!-- Thumbnail Gallery -->
            <div id="modalThumbnails" class="grid grid-cols-4 gap-2 hidden"></div>
        </div>

        <!-- Right: Product Details -->
        <!-- pt-6 on mobile so title sits below close button area -->
        <div class="space-y-3 sm:space-y-4 pt-6 sm:pt-5 md:pt-0">
            <!-- Product Name & Brand -->
            <div class="space-y-1">
                <h2 id="modalProductName"
                    class="text-lg sm:text-xl md:text-2xl font-semibold leading-snug mb-0.5 pr-8 break-words"
                    style="color: #f5f5f5;">
                </h2>
                <p id="modalProductBrand"
                   class="text-[0.7rem] sm:text-xs uppercase tracking-wide"
                   style="color: #b5b5b5;">
                </p>
            </div>

            <!-- Price -->
            <div class="flex items-baseline gap-2 sm:gap-2.5">
                <span id="modalProductPrice"
                      class="text-xl sm:text-2xl md:text-3xl font-bold tracking-tight"
                      style="color: #f0b739;">
                </span>
                <span id="modalOriginalPrice"
                      class="hidden text-xs sm:text-sm md:text-base line-through"
                      style="color: #3d3d3d;">
                </span>
            </div>

            <!-- Miles Reward -->
            <div id="modalMilesReward"
                 class="hidden px-3 py-2 rounded-lg flex items-center gap-2"
                 style="background-color: rgba(240,183,57,0.08); border: 1px solid rgba(240,183,57,0.28);">
                <svg class="w-4 h-4 flex-shrink-0" style="color: #f0b739;" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                </svg>
                <span class="text-[0.75rem] sm:text-xs font-medium"
                      style="color: #f0b739;">
                    Earn <span id="modalMilesAmount"></span> miles
                </span>
            </div>

            <!-- Description -->
            <div class="space-y-1.5">
                <h3 class="text-sm sm:text-base font-semibold"
                    style="color: #f0b739;">
                    Description
                </h3>
                <p id="modalProductDescription"
                   class="text-xs sm:text-sm leading-relaxed"
                   style="color: #d1d5db;">
                </p>
            </div>

            <!-- Quantity Selector -->
            <div class="flex items-center gap-3 sm:gap-4 pt-1">
                <span class="text-xs sm:text-sm font-medium whitespace-nowrap"
                      style="color: #f5f5f5;">
                    Quantity
                </span>
                <div class="flex items-center gap-2 sm:gap-2.5">
                    <button onclick="decrementQuantity()"
                            class="w-7 h-7 sm:w-8 sm:h-8 flex items-center justify-center rounded-md transition-transform hover:scale-105"
                            style="background-color: rgba(240,183,57,0.16); color: #f0b739; border: 1px solid #f0b739;">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/>
                        </svg>
                    </button>
                    <input type="number"
                           id="modalQuantity"
                           value="1"
                           min="1"
                           class="w-14 sm:w-16 h-7 sm:h-8 text-center rounded-md font-medium text-xs sm:text-sm"
                           style="background-color: #000; border: 1px solid #2a2a2a; color: #f5f5f5;">
                    <button onclick="incrementQuantity()"
                            class="w-7 h-7 sm:w-8 sm:h-8 flex items-center justify-center rounded-md transition-transform hover:scale-105"
                            style="background-color: rgba(240,183,57,0.16); color: #f0b739; border: 1px solid #f0b739;">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-2 sm:gap-2.5 pt-2 sm:pt-3">
                <form id="modalAddToCartForm" method="POST" action="{{ route('cart.add') }}" class="flex-1">
                    @csrf
                    <input type="hidden" id="modalCartProductId" name="product_id" value="" />
                    <input type="hidden" id="modalCartQuantity" name="quantity" value="1" />
                    <button type="submit"
                            class="w-full py-2 sm:py-2.5 rounded-md sm:rounded-lg font-semibold text-xs sm:text-sm transition-transform hover:scale-[1.02] disabled:opacity-40 disabled:cursor-not-allowed flex items-center justify-center gap-1.5 sm:gap-2"
                            style="background-color: rgba(240,183,57,0.15); color: #f0b739; border: 1px solid #f0b739;">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        Add to Cart
                    </button>
                </form>

                <form id="modalBuyNowForm" method="POST" action="{{ route('cart.buy') }}" class="flex-1">
                    @csrf
                    <input type="hidden" id="modalBuyProductId" name="product_id" value="" />
                    <input type="hidden" id="modalBuyQuantity" name="quantity" value="1" />
                    <button type="submit"
                            class="w-full py-2 sm:py-2.5 rounded-md sm:rounded-lg font-semibold text-xs sm:text-sm transition-transform hover:scale-[1.02] disabled:opacity-40 disabled:cursor-not-allowed flex items-center justify-center gap-1.5 sm:gap-2"
                            style="background-color: #f0b739; color: #000;">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                        Buy Now
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

    </div>
</div>

<nav class="app-bottom-nav" role="navigation" aria-label="App Navigation">
  <a href="/" class="bn-item" data-nav="home" aria-label="Home">
    <svg class="ico" viewBox="0 0 24 24" fill="currentColor"><path d="M12 3l9 8h-3v9h-5v-6h-2v6H6v-9H3l9-8z"/></svg>
    <span>Home</span>
  </a>

  <a href="{{ route('cart.index') }}" class="bn-item" data-nav="cart" aria-label="Cart">
    <svg class="ico" viewBox="0 0 24 24" fill="currentColor"><path d="M7 18c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zm10 0c-1.1 0-1.99.9-1.99 2S15.9 22 17 22s2-.9 2-2-.9-2-2-2zM7.17 14h9.66c.75 0 1.41-.41 1.75-1.03l3.58-6.49A1 1 0 0018.89 5H6.21l-.94-2H2v2h2l3.6 7.59-1.35 2.44A2 2 0 006 17h12v-2H7.42a.25.25 0 01-.25-.25c0-.04.01-.08.03-.11L7.17 14z"/></svg>
    <span>Cart</span>
    @if($cartCount > 0)
      <span class="bn-count" aria-hidden="true">{{ min($cartCount, 99) }}</span>
    @endif
  </a>
  @guest
    <a href="/login" class="bn-item" data-nav="account" aria-label="Account">
      <svg class="ico" viewBox="0 0 24 24" fill="currentColor"><path d="M12 12c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm0 2c-3.31 0-10 1.66-10 5v3h20v-3c0-3.34-6.69-5-10-5z"/></svg>
      <span>Account</span>
    </a>
  @else
    <a href="/profile" class="bn-item" data-nav="account" aria-label="Account">
      <svg class="ico" viewBox="0 0 24 24" fill="currentColor"><path d="M12 12c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm0 2c-3.31 0-10 1.66-10 5v3h20v-3c0-3.34-6.69-5-10-5z"/></svg>
      <span>Account</span>
    </a>
  @endguest
</nav>

@endsection

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" />
<style>

    /*
    ============================================
    TOONGA PRODUCTS PAGE - RESPONSIVE PROFESSIONAL DESIGN
    ============================================
    
    Features:
    - Fully responsive layout (mobile-first)
    - Touch-friendly interface with 44px minimum tap targets
    - Mobile sidebar with overlay and smooth transitions
    - Professional card hover effects and animations
    - Staggered fade-in animations for products
    - Professional empty states
    - Enhanced accessibility (focus states, reduced motion)
    - Custom scrollbar styling
    - Loading states for buttons
    - Sticky header with filters
    - Responsive grid: 2 cols (mobile) → 5 cols (desktop)
    
    Breakpoints:
    - Mobile: < 640px
    - Tablet: 640px - 1024px
    - Desktop: > 1024px
    ============================================
    */
    
    :root{
        --primary:#f0b739;
        --primary-contrast:#0a0a0a;
        --bg:#000000; --bg-deep:#030305;
        --accent:#f0b739; --accent-strong:#ffc850;
        --muted:#8b93a0; --muted-2:#aeb6bd;
        --focus-color: rgba(240,183,57,0.14);
        --shadow-soft: 0 8px 26px rgba(0,0,0,0.6);
        --shadow-strong: 0 18px 50px rgba(0,0,0,0.7);
        --header-h: 44px; --header-h-lg: 52px;
        --radius: 10px; --ease: cubic-bezier(.2,.9,.25,1);
        --container-w: 1100px; --trans: 160ms var(--ease);
    }
    .page-content{margin-top:calc(var(--header-h) + 12px);}
    .sidebar-panel{top:var(--header-h);}
    body{
      background:var(--bg);
      color:#e8eef1;
      font-family:'Plus Jakarta Sans','Inter',system-ui,-apple-system,"Segoe UI",sans-serif;
    }
    .container{max-width:var(--container-w);margin:0 auto;padding:0 20px}
    .spacer{flex:1;min-width:8px}

    .mobile-topbar{
      display:none;
      position:sticky;top:0;z-index:65;
      height:56px;
      background: linear-gradient(135deg, rgba(10,10,10,0.92) 0%, rgba(20,15,10,0.95) 50%, rgba(15,10,5,0.92) 100%);
      border-bottom: 1px solid rgba(243,185,58,0.18);
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
    }
    .mtb-inner{display:flex;align-items:center;gap:10px;height:56px}
    .mtb-btn,
    .mtb-avatar{
      display:inline-flex;align-items:center;justify-content:center;
      width:36px;height:36px;border-radius:10px;
      background: rgba(255,255,255,0.06);
      border:1px solid rgba(243,185,58,0.18);
      color:#e8eef1;
    }
    .mtb-btn i{font-size:16px}
    .mtb-avatar{color:inherit}
    .mtb-initial{
      color:#111;
      background: linear-gradient(135deg, #fde68a, #fbbf24);
      width:28px;height:28px;border-radius:8px;
      display:flex;align-items:center;justify-content:center;
      font-size:13px;font-weight:900;
    }

    .site-header{
      position:fixed;top:0;left:0;right:0;
      z-index:70;width:100%;height:var(--header-h);
      transition:all .35s var(--ease);
      background: linear-gradient(135deg, rgba(10,10,10,0.85) 0%, rgba(20,15,10,0.9) 50%, rgba(15,10,5,0.85) 100%);
      border-bottom:2px solid transparent;
      backdrop-filter: blur(20px) saturate(120%);
      -webkit-backdrop-filter: blur(20px) saturate(120%);
      overflow:visible;
    }
    .site-header::before{
      content:'';position:absolute;bottom:-2px;left:-100%;width:300%;height:2px;
      background:linear-gradient(90deg,transparent 0%,var(--accent) 25%,var(--accent-strong) 50%,var(--accent) 75%,transparent 100%);
      animation:borderFlow 8s linear infinite;opacity:.6;z-index:1;
    }
    @keyframes borderFlow{0%{left:-100%}100%{left:100%}}
    .site-header::after{
      content:'';position:absolute;top:50%;left:20%;width:150px;height:150px;
      background: radial-gradient(circle, var(--accent-glow) 0%, transparent 70%);
      border-radius:50%;animation:orbFloat 15s ease-in-out infinite;
      pointer-events:none;filter:blur(40px);opacity:.3;transform:translateY(-50%);z-index:0;
    }
    @keyframes orbFloat{0%,100%{transform:translate(0,-50%) scale(1)}33%{transform:translate(30px,calc(-50% + 10px)) scale(1.1)}66%{transform:translate(-20px,calc(-50% - 5px)) scale(.9)}}
    .site-header.scrolled{
      background: linear-gradient(135deg, rgba(5,5,5,0.98) 0%, rgba(15,10,8,0.98) 50%, rgba(10,8,5,0.98) 100%);
      box-shadow: 0 10px 40px rgba(243,185,58,0.1), 0 20px 60px rgba(0,0,0,0.9);
      border-bottom-color: rgba(243,185,58,0.2);
    }
    .header-inner{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:8px 0;position:relative;height:100%;z-index:2}
    .header-actions{display:flex;align-items:center;gap:8px;position:relative;z-index:2}

    .logo-wrap{display:flex;align-items:center;gap:10px;padding:6px;border-radius:12px;transition:transform .35s var(--ease), filter .35s var(--ease);position:relative;z-index:2}
    .logo-wrap::before{content:'';position:absolute;inset:-4px;background:radial-gradient(circle at center,var(--accent-glow),transparent);border-radius:14px;opacity:0;transition:opacity .35s var(--ease);z-index:-1;filter:blur(12px)}
    .logo-wrap:hover{transform:translateY(-2px)}
    .logo-wrap:hover::before{opacity:1}
    .logo-badge{position:relative;padding:8px;border-radius:12px;background:linear-gradient(135deg, rgba(243,185,58,0.1), rgba(251,191,36,0.05));border: 1px solid rgba(243,185,58,0.3);box-shadow:0 4px 14px rgba(0,0,0,0.6), inset 0 1px 0 rgba(255,255,255,0.1), 0 0 20px rgba(243,185,58,0.1);display:flex;align-items:center;justify-content:center;width:36px;height:36px;animation:logoGlow 3s ease-in-out infinite}
    @keyframes logoGlow{0%,100%{box-shadow:0 4px 14px rgba(0,0,0,0.6), inset 0 1px 0 rgba(255,255,255,0.1), 0 0 20px rgba(243,185,58,0.1)}50%{box-shadow:0 4px 14px rgba(0,0,0,0.6), inset 0 1px 0 rgba(255,255,255,0.1), 0 0 30px rgba(243,185,58,0.3)}}
    .logo-badge img{display:block;width:20px;height:20px;border-radius:6px;object-fit:cover;filter:brightness(1.1) drop-shadow(0 2px 4px rgba(0,0,0,0.5))}
    .logo-dot{position:absolute;top:-3px;right:-3px;width:10px;height:10px;background:#10b981;border-radius:999px;box-shadow:0 0 0 2px rgba(0,0,0,0.8), 0 0 10px rgba(16,185,129,0.5);animation:dotPulse 2000ms infinite;z-index:10}
    @keyframes dotPulse{0%{transform:scale(1); box-shadow:0 0 0 2px rgba(0,0,0,0.8), 0 0 10px rgba(16,185,129,0.5);}50%{transform:scale(1.2); box-shadow:0 0 0 3px rgba(0,0,0,0.8), 0 0 20px rgba(16,185,129,0.8);}100%{transform:scale(1); box-shadow:0 0 0 2px rgba(0,0,0,0.8), 0 0 10px rgba(16,185,129,0.5);}}
    .logo-text{display:none}
    @media(min-width:480px){ .logo-text{display:block} }
    .logo-title{font-size:15px;font-weight:800;line-height:1.2;background: linear-gradient(135deg, #fef3c7, var(--accent-strong), #fde68a);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;letter-spacing:0.5px;filter: drop-shadow(0 0 10px var(--accent-glow))}
    .logo-sub{font-size:11px;opacity:.7;line-height:1.3;color:var(--muted-2);font-weight:500;letter-spacing: 0.3px;}

    .hbtn{
      display:inline-flex;align-items:center;justify-content:center;gap:8px;
      min-height:36px;height:36px;padding:0 14px;
      border-radius:11px;
      border:1px solid rgba(243,185,58,0.15);
      background: linear-gradient(135deg, rgba(30,30,30,0.6), rgba(20,20,20,0.8));
      color:#e6eef0;cursor:pointer;transition:all .25s var(--ease);
      box-shadow: 0 4px 12px rgba(0,0,0,0.5), inset 0 1px 0 rgba(255,255,255,0.05);
      font-weight:500;font-size:13px;position:relative;overflow:hidden;
      -webkit-tap-highlight-color:transparent;
    }
    .hbtn::before{content:'';position:absolute;inset:0;background: linear-gradient(135deg, var(--accent-glow), transparent);opacity:0;transition: opacity .25s var(--ease);border-radius:11px;z-index:0}
    .hbtn>*{position:relative;z-index:1}
    .hbtn:hover{
      transform: translateY(-3px);
      box-shadow: 0 8px 24px rgba(0,0,0,0.6), 0 0 30px rgba(243,185,58,0.2), inset 0 1px 0 rgba(255,255,255,0.1);
      background: linear-gradient(135deg, rgba(40,35,30,0.8), rgba(30,25,20,0.9));
      border-color: rgba(243,185,58,0.4);
    }
    .hbtn:hover::before{opacity:0.3}
    .hbtn:active{transform:translateY(-1px)}
    .hbtn.small{padding:6px 8px;border-radius:10px;min-height:32px}
    .header-cta .hbtn i{font-size:14px}
    .icon{width:18px;height:18px;display:inline-block;flex:0 0 auto;opacity:.95;filter: drop-shadow(0 1px 2px rgba(0,0,0,0.3))}

    .badge{
      display:inline-flex;align-items:center;justify-content:center;
      min-width:18px;height:18px;padding:0 5px;border-radius:999px;
      background:var(--accent);color:#000;font-size:11px;font-weight:700;line-height:1;
    }
    .badge-count{
      position:absolute;top:-12px;right:-14px;min-width:18px;height:18px;padding:0 6px;
      background:var(--accent-strong);color:#111;border-radius:999px;font-size:11px;font-weight:700;line-height:1;
      box-shadow:0 6px 16px rgba(0,0,0,0.45);display:flex;align-items:center;justify-content:center;
    }

    .dropdown{position:relative}
    .dropdown-panel{
      position:absolute;top:calc(100% + 10px);right:0;min-width:240px;border-radius:16px;overflow:hidden;
      border:1px solid rgba(243,185,58,0.2);
      backdrop-filter: blur(16px) saturate(120%);
      -webkit-backdrop-filter: blur(16px) saturate(120%);
      background: linear-gradient(135deg, rgba(15,15,15,0.98), rgba(20,18,15,0.98));
      box-shadow: 0 20px 60px rgba(0,0,0,0.8), 0 0 40px rgba(243,185,58,0.1), inset 0 1px 0 rgba(255,255,255,0.05);
      display:none;transform-origin: top right;transition: opacity .2s var(--ease), transform .2s var(--ease);
      opacity:0;transform: translateY(-6px) scale(.98);z-index:100;
    }
    .dropdown.open .dropdown-panel{display:block;opacity:1;transform: translateY(0) scale(1);}
    .dropdown-head{padding:14px 16px;border-bottom:1px solid rgba(243,185,58,0.15);color:#eef4f6;background: linear-gradient(180deg, rgba(243,185,58,0.05), transparent);}
    .dropdown-head-title{font-weight:600;font-size:15px;}
    .dropdown-muted{color:var(--muted);font-size:13px;margin-top:4px}
    .dropdown-item{
      width:100%;display:block;text-align:left;padding:12px 16px;color:#e9eef0;background:transparent;border:none;cursor:pointer;font-size:14px;transition:all .2s var(--ease);position:relative;
    }
    .dropdown-item:hover{background: rgba(243,185,58,0.08);transform: translateX(4px);color: var(--accent-strong);}

    .app-bottom-nav{
      display:none;
      position:fixed;left:0;right:0;bottom:0;
      height:var(--bottom-nav-h);
      background: rgba(10,10,10,0.96);
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      border-top: 1px solid rgba(243,185,58,0.18);
      z-index: 60;
      padding-bottom: env(safe-area-inset-bottom, 0px);
    }
    .app-bottom-nav .bn-item{
      flex:1;display:flex;flex-direction:column;align-items:center;justify-content:center;
      color:#e8eef1;text-decoration:none;font-size:11px;gap:4px;position:relative;
    }
    .app-bottom-nav .bn-item .ico{width:22px;height:22px;display:block}
    .app-bottom-nav .bn-item.active,
    .app-bottom-nav .bn-item:focus{color:#fbbf24}
    .bn-count{
      position:absolute;top:6px;right:18px;min-width:18px;height:18px;padding:0 6px;border-radius:999px;
      background:var(--accent-strong);color:#111;font-size:11px;font-weight:700;line-height:1;
      display:flex;align-items:center;justify-content:center;box-shadow:0 6px 16px rgba(0,0,0,0.45);
    }

    header:not(#site-header){display:none !important;}

    @media (max-width:640px){
      :root{ --container-w: 100%; --header-h: 56px; --bottom-nav-h: calc(40px + env(safe-area-inset-bottom, 0px)); }
      .container{padding:0 14px}
      header.site-header{display:none;}
      .mobile-topbar{display:block;}
      body{padding-top:0;padding-bottom:calc(var(--bottom-nav-h) + 12px);}
      .page-content{margin-top:12px;}
      .sidebar-panel{top:0;}
      .app-bottom-nav{display:flex;align-items:center;}
      .header-actions .hbtn{padding:6px 8px;gap:6px}
      .header-actions .hbtn span{display:none}
      #cat-toggle span{display:inline !important;}
    }

    .fixed { z-index: 30; }
    .overflow-y-auto::-webkit-scrollbar { width: 4px; }
    .overflow-y-auto::-webkit-scrollbar-track { background: #000000; }
    .overflow-y-auto::-webkit-scrollbar-thumb { background: #3a3a3a; border-radius: 2px; }
    .overflow-y-auto::-webkit-scrollbar-thumb:hover { background: #555; }

    input[type="checkbox"] {
        appearance: none;
        background-color: #000000;
        border: 1px solid #3a3a3a;
        border-radius: 0.125rem;
        display: inline-block;
        position: relative;
        cursor: pointer;
    }
    input[type="checkbox"]:checked {
        background-color: var(--primary);
        border-color: var(--primary);
    }
    input[type="checkbox"]:checked::after {
        content: '✓';
        font-size: 10px;
        color: var(--primary-contrast);
        position: absolute; top: 50%; left: 50%;
        transform: translate(-50%, -50%);
        font-weight: bold;
    }

    .chip{ 
        background-color:#000000; 
        color:#ffffff; 
        border:1px solid #262626;
        transition: all 0.2s ease;
        font-weight: 500;
    }
    .chip:hover{ 
        border-color:#f0b739; 
        background-color: rgba(240,183,57,0.05);
    }
    .is-selected{ 
        background-color: var(--primary) !important; 
        color: var(--primary-contrast) !important; 
        border-color: var(--primary) !important;
        box-shadow: 0 2px 8px rgba(240,183,57,0.3);
    }

    .filter-group-card {
        border: 1px solid #1f1f1f;
        border-radius: 14px;
        background: #050505;
        padding: 12px 12px 14px;
        box-shadow: 0 12px 28px rgba(0,0,0,0.35);
    }
    .filter-group-header {
        display: flex;
        flex-direction: column;
        gap: 2px;
        margin-bottom: 10px;
    }
    .filter-group-title {
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #f8fafc;
    }
    .filter-group-subtle {
        font-size: 11px;
        color: #9ca3af;
        letter-spacing: 0.04em;
    }
    .filter-hint {
        border: 1px dashed rgba(240,183,57,0.3);
        border-radius: 12px;
        padding: 12px;
        font-size: 11px;
        line-height: 1.5;
        color: #e1e5ec;
        background: rgba(240,183,57,0.06);
    }
    .attribute-item {
        border: 1px solid rgba(255,255,255,0.04);
        border-radius: 12px;
        background: rgba(8,8,8,0.9);
        transition: border-color .2s ease, background .2s ease;
        overflow: hidden;
    }
    .attribute-item[open] {
        border-color: rgba(240,183,57,0.4);
        background: rgba(240,183,57,0.06);
    }
    .attribute-toggle {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        cursor: pointer;
        list-style: none;
        padding: 10px 12px;
        font-size: 12px;
        font-weight: 600;
        color: #f9fafb;
    }
    .attribute-toggle::-webkit-details-marker { display: none; }
    .attribute-name {
        flex: 1;
        min-width: 0;
    }
    .attribute-meta {
        display: flex;
        align-items: center;
        gap: 6px;
        color: #9ca3af;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 0.08em;
    }
    .attribute-count {
        color: #f0b739;
        font-weight: 700;
    }
    .attribute-chevron {
        width: 14px;
        height: 14px;
        transition: transform .2s ease, color .2s ease;
    }
    .attribute-item[open] .attribute-chevron {
        transform: rotate(180deg);
        color: #f0b739;
    }
    .attribute-options {
        padding: 10px 12px 12px;
        border-top: 1px solid rgba(255,255,255,0.04);
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        background: rgba(5,5,5,0.9);
    }

    .line-clamp-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }

    .group:hover .group-hover\:scale-105 { transform: scale(1.05); }

    /* View toggle (segmented control) */
    .view-toggle{
        display:flex;
        align-items:center;
        gap:4px;
        padding:4px;
        border-radius:12px;
        border:1px solid rgba(38,38,38,0.9);
        background: rgba(0,0,0,0.85);
        overflow-x:auto;
        max-width: 320px;
        -webkit-overflow-scrolling: touch;
    }
    .view-toggle::-webkit-scrollbar{height:0}
    .view-btn{
        display:inline-flex;
        align-items:center;
        gap:8px;
        padding:8px 10px;
        border-radius:10px;
        color: #9ca3af;
        border:1px solid transparent;
        white-space: nowrap;
        transition: background .2s var(--ease), color .2s var(--ease), border-color .2s var(--ease);
        flex: 0 0 auto;
    }
    .view-btn:hover{ background: rgba(243,185,58,0.08); color: #e5e7eb; }
    .view-btn.is-active{
        background: rgba(243,185,58,0.18);
        color: #fbbf24;
        border-color: rgba(243,185,58,0.25);
    }
    .view-btn.is-active svg{ color: #fbbf24; }
    .view-label{ display:none; font-size:12px; font-weight:600; letter-spacing:.01em; }
    @media (min-width: 1024px){
        .view-toggle{ max-width: none; overflow: visible; }
        .view-label{ display:inline; }
    }

    /* List view rows */
    .product-row{ transition: transform .25s var(--ease), box-shadow .25s var(--ease); }
    .product-row:hover{ transform: translateY(-2px); box-shadow: 0 18px 44px -24px rgba(0,0,0,0.9); }
    .product-list{ display:flex; flex-direction:column; gap:12px; max-width: 980px; margin: 0 auto; }
    .product-list-head{ display:none; grid-template-columns: 1fr 180px 220px; gap:14px; padding:10px 14px; border:1px solid rgba(38,38,38,0.9); border-radius:14px; background: rgba(0,0,0,0.55); color:#9ca3af; font-size:12px; letter-spacing:.08em; text-transform:uppercase; }
    .product-list-head .plh-price{ text-align:right; }
    .product-list-head .plh-actions{ text-align:right; }

    .product-row-inner{ display:flex; flex-direction:column; gap:12px; padding:12px; }
    .product-row-product{ display:flex; flex-direction:column; gap:12px; min-width:0; }
    .product-row-media{ width:100%; height:180px; flex:0 0 auto; }
    .product-row-img{ width:100%; height:100%; object-fit:contain; object-position:center; padding:12px; display:block; }
    .product-row-titlewrap{ min-width:0; }
    .product-row-title{ font-size:15px; font-weight:700; line-height:1.25; margin:0; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
    .product-row-meta{ margin-top:6px; font-size:12px; display:flex; align-items:center; flex-wrap:wrap; gap:8px; min-width:0; }
    .product-row-brand{ max-width: 420px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
    .product-row-dot{ width:4px; height:4px; border-radius:999px; background: rgba(240,183,57,0.55); flex:0 0 auto; }
    .product-row-cat{ white-space:nowrap; }
    .product-row-pill{ font-size:10px; font-weight:700; letter-spacing:.08em; text-transform:uppercase; padding:3px 8px; border-radius:999px; border:1px solid rgba(240,183,57,0.22); background: rgba(240,183,57,0.08); }

    .product-row-pricecell{ text-align:left; flex:0 0 auto; }
    .product-row-old{ font-size:12px; text-decoration: line-through; }
    .product-row-now{ font-size:15px; font-weight:800; }
    .product-row-reward{ font-size:12px; }
    .product-row-actionscell{ display:flex; gap:10px; }
    .product-row-action{ width:100%; }

    @media (min-width: 640px){
        .product-row-media{ height:150px; }
    }

    @media (min-width: 1024px){
        .product-list-head{ display:grid; }
        .product-row-inner{ display:grid; grid-template-columns: 1fr 180px 220px; align-items:center; gap:14px; padding:14px; }
        .product-row-product{ display:flex; flex-direction:row; align-items:center; gap:14px; min-width:0; }
        .product-row-media{ width:96px; height:96px; }
        .product-row-pricecell{ text-align:right; }
        .product-row-actionscell{ justify-content:flex-end; }
        .product-row-action{ width: 112px; }
        .product-row-img{ padding:10px; }
    }

    /* Kanban */
    .kanban-scroll{ overflow-x:auto; padding-bottom: 10px; -webkit-overflow-scrolling: touch; }
    .kanban-cols{ display:flex; gap:16px; min-width: max-content; }
    .kanban-col{ width: 300px; flex: 0 0 auto; overflow:hidden; }
    .kanban-col-head{ position: sticky; top: 0; z-index: 2; backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); background: rgba(0,0,0,0.7); }
    .kanban-col-body{ max-height: calc(100vh - (var(--header-h) + 220px)); overflow:auto; scrollbar-gutter: stable; }
    @media (min-width: 1024px){
        .kanban-scroll{ overflow: visible; }
        .kanban-cols{ display:grid; grid-template-columns: 1fr 1fr; min-width: 0; }
        .kanban-col{ width: auto; }
    }

    .card-lux {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        will-change: transform;
        position: relative;
        z-index: 1;
    }
    .card-lux:hover { 
        transform: translateY(-3px);
        box-shadow: 0 18px 46px -22px rgba(0,0,0,0.85), 0 0 0 1px rgba(240,183,57,0.12) !important;
        z-index: 5;
    }
    .card-lux:active { transform: scale(0.98); }
    .card-lux:focus { box-shadow: 0 0 0 2px #f0b73955, 0 0 0 4px rgba(0,0,0,0.4); }
    
    /* Professional hover states */
    @media (min-width: 1024px) {
        .card-lux:hover .group-hover\:scale-105 {
            transform: scale(1.08);
        }
    }

    .timeline-line {
        position: absolute; left: 50%; transform: translateX(-50%);
        height: 100%; width: 3px; border-radius: 2px;
        background: linear-gradient(180deg, rgba(240,183,57,0) 0%, rgba(240,183,57,0.55) 50%, rgba(240,183,57,0) 100%);
        z-index: 0;
    }
    .timeline-dot { width:14px; height:14px; border-radius:50%; background: #f0b739; box-shadow: 0 0 0 6px rgba(240,183,57,0.10), 0 10px 30px rgba(0,0,0,0.65); z-index:10; }

    .btn-primary{ 
        background: linear-gradient(135deg, #f0b739, #d4a030); 
        color: #000; 
        box-shadow: 0 4px 18px -4px rgba(240,183,57,0.45);
        font-weight: 700;
        transition: all 0.2s ease;
    }
    .btn-primary:hover{ 
        box-shadow: 0 6px 24px -6px rgba(240,183,57,0.6);
        transform: translateY(-2px);
    }
    .btn-primary:active {
        transform: translateY(0);
    }
    .btn-outline-primary{
        border-color: rgba(240,183,57,0.3);
        background: linear-gradient(135deg, rgba(240,183,57,0.12), rgba(240,183,57,0.04));
        color: var(--primary);
        font-weight: 600;
        transition: all 0.2s ease;
    }
    .btn-outline-primary:hover{
        background: linear-gradient(135deg, rgba(240,183,57,0.22), rgba(240,183,57,0.12));
        border-color: rgba(240,183,57,0.5);
        box-shadow: 0 4px 12px rgba(240,183,57,0.15);
    }

    .active-chip{ background-color: var(--primary); color: var(--primary-contrast); }

    button:hover { transform: translateY(-1px); box-shadow: 0 2px 4px rgba(0,0,0,0.2); }

    .pagination { 
        display: flex; 
        justify-content: center; 
        gap: 0.5rem; 
        flex-wrap: wrap;
        padding: 1rem 0;
    }
    .pagination > * {
        padding: 0.5rem 1rem; 
        background: #000000; 
        border-radius: 0.5rem;
        color: #9CA3AF; 
        text-decoration: none; 
        border: 1px solid #262626;
        transition: all 0.2s; 
        font-size: 0.875rem;
        font-weight: 500;
        min-width: 40px;
        text-align: center;
    }
    .pagination > *:hover { 
        background: rgba(240,183,57,0.08); 
        color: #f0b739; 
        transform: translateY(-2px); 
        border-color: rgba(240,183,57,0.3);
        box-shadow: 0 4px 12px rgba(0,0,0,0.3);
    }
    .pagination .active { 
        background: linear-gradient(135deg, #f0b739, #d4a030); 
        color: #000; 
        border-color: var(--primary);
        font-weight: 700;
        box-shadow: 0 4px 12px rgba(240,183,57,0.3);
    }
    
    @media (max-width: 640px) {
        .pagination > * {
            padding: 0.4rem 0.75rem;
            font-size: 0.8rem;
            min-width: 36px;
        }
    }

    /* Input styling improvements */
    input[type="number"] {
        -moz-appearance: textfield;
    }
    input[type="number"]::-webkit-outer-spin-button,
    input[type="number"]::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }
    
    input, select, textarea {
        transition: all 0.2s ease;
    }
    
    input:hover:not(:focus), 
    select:hover:not(:focus), 
    textarea:hover:not(:focus) {
        border-color: rgba(240,183,57,0.25) !important;
    }

    input:focus, select:focus, button:focus, textarea:focus {
        outline: none; 
        border-color: var(--primary) !important; 
        box-shadow: 0 0 0 3px rgba(240,183,57,0.2);
    }
    
    /* Professional focus visible for accessibility */
    *:focus-visible {
        outline: 2px solid #f0b739;
        outline-offset: 2px;
    }
    
    /* Loading skeleton animation */
    @keyframes shimmer {
        0% { background-position: -1000px 0; }
        100% { background-position: 1000px 0; }
    }
    
    .skeleton {
        animation: shimmer 2s infinite;
        background: linear-gradient(
            90deg,
            rgba(255,255,255,0.03) 0%,
            rgba(255,255,255,0.08) 50%,
            rgba(255,255,255,0.03) 100%
        );
        background-size: 1000px 100%;
    }
    
    /* Scrollbar styling */
    ::-webkit-scrollbar {
        width: 8px;
        height: 8px;
    }
    
    ::-webkit-scrollbar-track {
        background: #0a0a0a;
    }
    
    ::-webkit-scrollbar-thumb {
        background: #2a2a2a;
        border-radius: 4px;
    }
    
    ::-webkit-scrollbar-thumb:hover {
        background: #3a3a3a;
    }
    
    /* Selection color */
    ::selection {
        background: rgba(240,183,57,0.3);
        color: #fff;
    }
    
    /* Loading state for buttons */
    button.loading {
        position: relative;
        color: transparent !important;
        pointer-events: none;
    }
    
    button.loading::after {
        content: '';
        position: absolute;
        width: 16px;
        height: 16px;
        top: 50%;
        left: 50%;
        margin-left: -8px;
        margin-top: -8px;
        border: 2px solid transparent;
        border-top-color: currentColor;
        border-radius: 50%;
        animation: button-loading-spinner 0.6s linear infinite;
    }
    
    @keyframes button-loading-spinner {
        from { transform: rotate(0turn); }
        to { transform: rotate(1turn); }
    }
    
    /* Improved shadow hierarchy */
    .card-lux {
        box-shadow: 
            0 1px 3px rgba(0,0,0,0.12),
            0 1px 2px rgba(0,0,0,0.24),
            0 0 0 1px rgba(240,183,57,0.05);
    }
    
    /* Filter section divider */
    form > div {
        padding-bottom: 1.25rem;
        border-bottom: 1px solid rgba(38, 38, 38, 0.5);
    }
    
    form > div:last-of-type {
        border-bottom: none;
        padding-bottom: 0;
    }
    
    /* Discount badge animation */
    @keyframes pulse-glow {
        0%, 100% { box-shadow: 0 2px 4px rgba(0,0,0,0.4); }
        50% { box-shadow: 0 2px 12px rgba(240,183,57,0.6); }
    }
    
    .card-lux .absolute.top-2.right-2 span {
        animation: pulse-glow 2s ease-in-out infinite;
    }
    
    /* Fade-in animation for products */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .card-lux {
        animation: fadeInUp 0.4s ease-out backwards;
    }
    
    /* Stagger animation for grid items */
    .grid > *:nth-child(1) { animation-delay: 0.05s; }
    .grid > *:nth-child(2) { animation-delay: 0.1s; }
    .grid > *:nth-child(3) { animation-delay: 0.15s; }
    .grid > *:nth-child(4) { animation-delay: 0.2s; }
    .grid > *:nth-child(5) { animation-delay: 0.25s; }
    .grid > *:nth-child(n+6) { animation-delay: 0.3s; }
    
    /* Reduce motion for accessibility */
    @media (prefers-reduced-motion: reduce) {
        *,
        *::before,
        *::after {
            animation-duration: 0.01ms !important;
            animation-iteration-count: 1 !important;
            transition-duration: 0.01ms !important;
        }
    }

    /* ========================================
       LAYOUT STRUCTURE - SIDEBAR + MAIN CONTENT
       ======================================== */
    
    .flex.min-h-screen {
        display: flex;
        position: relative;
    }
    
    /* Sidebar - Fixed on Desktop */
    #filterSidebar {
        width: 256px;
        flex-shrink: 0;
    }
    
    @media (min-width: 1024px) {
        #filterSidebar {
            position: fixed;
            left: 0;
            box-shadow: 4px 0 20px rgba(0, 0, 0, 0.4);
            z-index: 40;
        }
        
        /* Main content area - offset for fixed sidebar */
        .flex-1.bg-black {
            margin-left: 256px !important;
            width: calc(100% - 256px);
        }
        
        .products-container {
            max-width: 100%;
        }
    }
    
    /* Responsive Breakpoints */
    @media (max-width: 1024px) {
        .flex-1.bg-black {
            margin-left: 0 !important;
            width: 100% !important;
        }
        
        #filterSidebar {
            position: fixed;
            height: 100%;
        }
    }
    
    @media (max-width: 768px) { 
        .w-80 { width: 100%; }
        
        /* Make product cards more compact on mobile */
        .card-lux {
            border-radius: 12px;
        }
        
        .card-lux > div:first-child {
            height: 140px !important;
        }
        
        /* Adjust typography for mobile */
        .card-lux h3 {
            font-size: 11px !important;
            line-height: 1.3 !important;
        }
        
        .card-lux .font-bold {
            font-size: 12px !important;
        }
        
        /* Make buttons more touch-friendly */
        .card-lux button {
            padding: 8px !important;
            font-size: 10px !important;
            min-height: 36px;
        }
        
        .card-lux .p-2 {
            padding: 8px !important;
        }
        
        .card-lux .gap-2 {
            gap: 6px !important;
        }
        
        /* Adjust filter sidebar for mobile */
        #filterSidebar {
            width: 85vw;
            max-width: 320px;
        }
        
        /* Timeline adjustments for mobile */
        .timeline-line {
            left: 20px;
        }
        
        .grid.grid-cols-\[1fr_70px_1fr\] {
            grid-template-columns: 40px 1fr !important;
            gap: 12px !important;
        }
    }
    
    @media (max-width: 640px) {
        /* Extra small screens */
        .p-6 {
            padding: 12px !important;
        }
        
        /* Product grid - 2 columns on small phones */
        .grid {
            gap: 8px !important;
        }
        
        /* Modal adjustments */
        #productModal .grid.md\:grid-cols-2 {
            grid-template-columns: 1fr !important;
        }
        
        #productModal .p-4,
        #productModal .p-6 {
            padding: 16px !important;
        }
        
        #productModal .space-y-4,
        #productModal .space-y-6 {
            gap: 16px !important;
        }
        
        #productModal h2 {
            font-size: 1.25rem !important;
        }
        
        #productModal .text-3xl,
        #productModal .text-4xl {
            font-size: 1.5rem !important;
        }
        
        /* Make modal full-screen on very small devices */
        #productModal > div {
            max-height: 100vh;
            border-radius: 0 !important;
        }

        /* Aggressively compact modal sizing for desktop (smallest practical) */
        #productModal {
            font-size: 10px; /* even smaller base font */
            --modal-btn-padding: 4px 6px;
            --modal-btn-font: 10px;
        }

        /* Headings - small but readable */
        #productModal h2,
        #productModal .text-4xl {
            font-size: 0.95rem !important; /* ~15px */
            line-height: 1.02 !important;
            font-weight:700;
        }

        #productModal .text-3xl {
            font-size: 0.8rem !important; /* ~13px */
        }

        /* Price prominence reduced slightly */
        #productModal .price, #productModal .text-4xl.price {
            font-size: 0.85rem !important; /* ~14px */
        }

        /* Content padding */
        #productModal .p-4, #productModal .p-6 {
            padding: 8px !important;
        }

        /* Buttons inside modal - smallest comfortable tap targets */
        #productModal .btn-primary,
        #productModal .btn-outline-primary,
        #productModal button[class*="btn-"],
        #productModal .add-to-cart-btn,
        #productModal .buy-now-btn,
        #productModal .btn-add,
        #productModal .btn-buy {
            padding: var(--modal-btn-padding) !important;
            font-size: var(--modal-btn-font) !important;
            border-radius: 4px !important;
        }

        /* Quantity controls */
        #productModal .qty-btn,
        #productModal .quantity-button,
        #productModal button.qty {
            width: 24px !important;
            height: 24px !important;
            padding: 0 !important;
            font-size: 11px !important;
        }

        /* Make Add/Buy buttons very compact */
        #productModal .add-to-cart-btn,
        #productModal .buy-now-btn,
        #productModal .btn-add,
        #productModal .btn-buy {
            padding: 4px 6px !important;
            font-size: 10px !important;
        }

        /* Constrain image area so modal overall looks smaller */
        #productModal .product-image,
        #productModal .modal-image {
            max-width: 180px !important;
            width: 100% !important;
            margin: 0 auto !important;
        }

        /* Strong overrides for specific modal elements to ensure compact layout */
        #productModal #modalProductName { font-size: 12px !important; margin-bottom: 4px !important; }
        #productModal #modalProductBrand { font-size: 10px !important; color: #a8a8a8 !important; }
        #productModal #modalProductPrice { font-size: 12px !important; font-weight: 700 !important; }

        /* Quantity input and buttons */
        #productModal input#modalQuantity { width: 48px !important; height: 24px !important; font-size: 11px !important; }
        #productModal .flex.items-center > .flex.items-center > button { width: 24px !important; height: 24px !important; }

        /* Action buttons (Add / Buy) - compact */
        #productModal form button[type="submit"] { padding: 4px 6px !important; font-size: 10px !important; min-height: 28px !important; }

        /* Close button smaller */
        #productModal button.absolute {
            width: 20px !important;
            height: 20px !important;
        }

        /* Close button slightly smaller */
        #productModal > div > button[onclick^="closeProductModal"] { width: 36px !important; height: 36px !important; }
    }

    /* Mobile sidebar - hidden by default, shown when .open class is added */
    @media (max-width: 1024px) {
        #filterSidebar {
            transform: translateX(-100%);
        }
        
        #filterSidebar.open {
            transform: translateX(0);
        }
    }

    /* Smooth transitions */
    * { 
        transition-property: background-color, border-color, color, transform, box-shadow, opacity;
        transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1); 
        transition-duration: 200ms; 
    }

    .filter { filter: drop-shadow(0 25px 25px rgba(0,0,0,0.4)); }
    

    
    /* Touch-friendly improvements */
    @media (hover: none) and (pointer: coarse) {
        button, a, .cursor-pointer {
            min-height: 44px;
            min-width: 44px;
        }
        
        .card-lux:active {
            transform: scale(0.98);
        }
    }
</style>
@endpush

@push('scripts')
<!-- Mobile Device Detection and Redirect -->
<script>
    function checkScreenSize() {
        if (window.innerWidth < 1024) {
            const url = new URL(window.location);
            url.searchParams.delete('force_desktop');
            url.searchParams.set('force_mobile', '1');
            window.location.href = url.toString();
        }
    }
    
    // Check immediately
    checkScreenSize();
    
    // Check on resize
    window.addEventListener('resize', checkScreenSize);
</script>

<script>
  (function(){
    const SCROLL_THRESHOLD = 10;
    let scrolled = false;
    let selectedCategory = '{{ $activeCategorySlug }}';
    let cartCount = {{ $cartCount }};
    window.__cartCount = cartCount;

    const elHeader = document.getElementById('site-header');
    const elUserDropdown = document.getElementById('user-dropdown');
    const elUserToggle = document.getElementById('user-toggle');

    function updateCartBadges(count){
      const display = Math.min(Math.max(Number(count) || 0, 0), 99);
      window.__cartCount = display;
      if (document.body) {
        document.body.dataset.cartCount = String(display);
      }
      const desktopBtn = document.querySelector('.hbtn.cart-link');
      if (desktopBtn) {
        let badge = desktopBtn.querySelector('.badge-count');
        if (display > 0) {
          if (!badge) {
            badge = document.createElement('span');
            badge.className = 'badge-count';
            desktopBtn.appendChild(badge);
          }
          badge.textContent = display;
        } else if (badge) {
          badge.remove();
        }
      }
      const mobileBtn = document.querySelector('.app-bottom-nav .bn-item[data-nav="cart"]');
      if (mobileBtn) {
        let badge = mobileBtn.querySelector('.bn-count');
        if (display > 0) {
          if (!badge) {
            badge = document.createElement('span');
            badge.className = 'bn-count';
            badge.setAttribute('aria-hidden','true');
            mobileBtn.appendChild(badge);
          }
          badge.textContent = display;
        } else if (badge) {
          badge.remove();
        }
      }
    }
    updateCartBadges(cartCount);

    function openDropdown(el, open){
      if(!el) return;
      el.classList.toggle('open', open);
      const btn = el.querySelector('button[aria-haspopup]');
      const panel = el.querySelector('.dropdown-panel');
      if(btn) btn.setAttribute('aria-expanded', String(open));
      if(panel) panel.setAttribute('aria-hidden', String(!open));
    }

    document.addEventListener('click', (e)=>{
      const target = e.target;
      if(!(target instanceof Element)) return;
      const wrap = target.closest('[data-dropdown]');
      [elUserDropdown].forEach(drop=>{
        if(drop && drop !== wrap){ drop.classList.remove('open'); }
      });
    });

    document.addEventListener('keydown', (e)=>{
      if(e.key === 'Escape'){
        [elUserDropdown].forEach(drop=>drop?.classList.remove('open'));
      }
    });

    elUserToggle?.addEventListener('click', (e)=>{
      e.stopPropagation();
      const willOpen = !elUserDropdown?.classList.contains('open');
      openDropdown(elUserDropdown, willOpen);
    });

    function isNight(cat){
      return typeof cat === 'string' && /night/i.test(cat);
    }
    function applyHeaderBackground(){
      if(!elHeader) return;
      const bg = isNight(selectedCategory)
        ? 'linear-gradient(90deg, #3b003f, #030306 55%, #5a003f)'
        : (scrolled ? 'linear-gradient(135deg, rgba(5,5,5,0.98) 0%, rgba(15,10,8,0.98) 50%, rgba(10,8,5,0.98) 100%)'
                   : 'linear-gradient(135deg, rgba(10,10,10,0.85) 0%, rgba(20,15,10,0.9) 50%, rgba(15,10,5,0.85) 100%)');
      elHeader.style.background = bg;
      elHeader.classList.toggle('scrolled', scrolled);
    }
    window.addEventListener('scroll', ()=>{
      const next = window.scrollY > SCROLL_THRESHOLD;
      if(next !== scrolled){
        scrolled = next;
        applyHeaderBackground();
      }
    }, { passive:true });
    applyHeaderBackground();
  })();

  (function(){
    const navBar = document.querySelector('.app-bottom-nav');
    if(!navBar) return;
    function setActive(key){
      navBar.querySelectorAll('.bn-item').forEach(i=>i.classList.remove('active'));
      const el = navBar.querySelector(`[data-nav="${key}"]`);
      if (el) el.classList.add('active');
    }
    const path = location.pathname || '/';
    if (path.startsWith('/cart')) {
      setActive('cart');
    } else if (path.startsWith('/profile') || path.startsWith('/login') || path.startsWith('/register') || path.startsWith('/account')) {
      setActive('account');
    } else if (path.startsWith('/pay')) {
      setActive('pay');
    } else {
      setActive('home');
    }
  })();

  // Existing page JS
  document.addEventListener('DOMContentLoaded', function() {
      setTimeout(() => {
          const messages = document.querySelectorAll('.fixed.top-4.right-4');
          messages.forEach(msg => {
              msg.style.opacity = '0';
              msg.style.transform = 'translateX(100%)';
              setTimeout(() => msg.remove(), 300);
          });
      }, 4000);

      // Handle subcategory chip selection with visual feedback
      document.querySelectorAll('label.chip').forEach(label => {
          const checkbox = label.querySelector('input[type="checkbox"]');
          if (checkbox) {
              label.addEventListener('click', function(e) {
                  // Toggle the is-selected class based on checkbox state
                  setTimeout(() => {
                      if (checkbox.checked) {
                          label.classList.add('is-selected');
                      } else {
                          label.classList.remove('is-selected');
                      }
                  }, 10);
              });
          }
      });

      document.querySelectorAll('form button[type="submit"]').forEach(btn => {
          btn.addEventListener('click', function() {
              this.classList.add('opacity-70', 'pointer-events-none');
              const originalContent = this.innerHTML;
              this.innerHTML = '<svg class="w-3 h-3 animate-spin mx-auto" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>';
              setTimeout(() => {
                  this.innerHTML = originalContent;
                  this.classList.remove('opacity-70', 'pointer-events-none');
              }, 1500);
          });
      });

      document.querySelectorAll('img').forEach(img => {
          img.addEventListener('error', function() {
              this.src = 'data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" width="180" height="240" viewBox="0 0 180 240"><rect width="180" height="240" fill="%23000000"/><text x="90" y="120" font-family="Arial" font-size="12" fill="%239CA3AF" text-anchor="middle" dy=".3em">No Image</text></svg>';
          });
      });
  });

  // Product Modal Functions
  let currentProduct = null;

  function openProductModal(productData) {
      currentProduct = productData;
      const modal = document.getElementById('productModal');
      
      // Populate modal with product data
      document.getElementById('modalMainImage').src = productData.image;
      document.getElementById('modalMainImage').alt = productData.name;
      document.getElementById('modalProductName').textContent = productData.name;
      document.getElementById('modalProductBrand').textContent = productData.brand || '';
      document.getElementById('modalProductPrice').textContent = 'Rwf ' + Number(productData.price).toLocaleString();
      document.getElementById('modalProductDescription').textContent = productData.description || 'No description available.';
      
      // Handle discount badge
      if (productData.hasDiscount) {
          document.getElementById('modalDiscountBadge').textContent = '-' + productData.discount + '%';
          document.getElementById('modalDiscountBadge').classList.remove('hidden');
          document.getElementById('modalOriginalPrice').textContent = 'Rwf ' + Number(productData.originalPrice).toLocaleString();
          document.getElementById('modalOriginalPrice').classList.remove('hidden');
      } else {
          document.getElementById('modalDiscountBadge').classList.add('hidden');
          document.getElementById('modalOriginalPrice').classList.add('hidden');
      }
      
      // Handle out of stock
      if (productData.isOut) {
          document.getElementById('modalOutOfStock').classList.remove('hidden');
          document.getElementById('modalAddToCartForm').querySelector('button').disabled = true;
          document.getElementById('modalBuyNowForm').querySelector('button').disabled = true;
      } else {
          document.getElementById('modalOutOfStock').classList.add('hidden');
          document.getElementById('modalAddToCartForm').querySelector('button').disabled = false;
          document.getElementById('modalBuyNowForm').querySelector('button').disabled = false;
      }
      
      // Handle miles reward
      if (productData.milesReward > 0) {
          document.getElementById('modalMilesAmount').textContent = Number(productData.milesReward).toLocaleString();
          document.getElementById('modalMilesReward').classList.remove('hidden');
      } else {
          document.getElementById('modalMilesReward').classList.add('hidden');
      }
      
      // Set product IDs for forms
      document.getElementById('modalCartProductId').value = productData.id;
      document.getElementById('modalBuyProductId').value = productData.id;
      
      // Reset quantity
      document.getElementById('modalQuantity').value = 1;
      document.getElementById('modalCartQuantity').value = 1;
      document.getElementById('modalBuyQuantity').value = 1;
      
      // Show modal
      modal.classList.remove('hidden');
      modal.classList.add('flex');
      document.body.style.overflow = 'hidden';
  }

  function closeProductModal() {
      const modal = document.getElementById('productModal');
      modal.classList.add('hidden');
      modal.classList.remove('flex');
      document.body.style.overflow = '';
      currentProduct = null;
  }

  function incrementQuantity() {
      const input = document.getElementById('modalQuantity');
      const newValue = parseInt(input.value) + 1;
      input.value = newValue;
      document.getElementById('modalCartQuantity').value = newValue;
      document.getElementById('modalBuyQuantity').value = newValue;
  }

  function decrementQuantity() {
      const input = document.getElementById('modalQuantity');
      const currentValue = parseInt(input.value);
      if (currentValue > 1) {
          const newValue = currentValue - 1;
          input.value = newValue;
          document.getElementById('modalCartQuantity').value = newValue;
          document.getElementById('modalBuyQuantity').value = newValue;
      }
  }

  // Update quantity inputs when manually changed
  document.addEventListener('DOMContentLoaded', function() {
      const modalQuantity = document.getElementById('modalQuantity');
      if (modalQuantity) {
          modalQuantity.addEventListener('input', function() {
              const value = Math.max(1, parseInt(this.value) || 1);
              this.value = value;
              document.getElementById('modalCartQuantity').value = value;
              document.getElementById('modalBuyQuantity').value = value;
          });
      }

      // Close modal on escape key
      document.addEventListener('keydown', function(e) {
          if (e.key === 'Escape') {
              closeProductModal();
          }
      });

      // Lazy Loading Implementation
      let page = 1;
      let loading = false;
      let hasMore = true;
      const productsContainer = document.querySelector('.products-container .grid');
      if (!productsContainer) {
          return;
      }
      const loadingIndicator = document.createElement('div');
      loadingIndicator.className = 'loading-indicator flex items-center justify-center p-4';
      loadingIndicator.innerHTML = `
          <div class="animate-spin rounded-full h-8 w-8 border-t-2 border-b-2 border-[#f0b739]"></div>
      `;

      // Function to show loading indicator
      function showLoading() {
          if (!document.querySelector('.loading-indicator')) {
              productsContainer.parentNode.appendChild(loadingIndicator);
          }
      }

      // Function to hide loading indicator
      function hideLoading() {
          const indicator = document.querySelector('.loading-indicator');
          if (indicator) {
              indicator.remove();
          }
      }

      // Function to load more products
      async function loadMoreProducts() {
          if (loading || !hasMore) return;
          
          loading = true;
          showLoading();

          // Get current filters and search params
          const urlParams = new URLSearchParams(window.location.search);
          urlParams.set('page', page + 1);
          urlParams.set('ajax', '1');

          try {
              const response = await fetch(`${window.location.pathname}?${urlParams.toString()}`);
              const data = await response.json();

              if (data.html) {
                  // Insert new products
                  const tempDiv = document.createElement('div');
                  tempDiv.innerHTML = data.html;
                  const newProducts = tempDiv.querySelectorAll('.group');
                  newProducts.forEach(product => {
                      productsContainer.appendChild(product);
                  });

                  page++;
                  hasMore = data.hasMore;

                  // Initialize product modals for new items
                  initializeProductModals(newProducts);
              } else {
                  hasMore = false;
              }
          } catch (error) {
              console.error('Error loading more products:', error);
          } finally {
              loading = false;
              hideLoading();
          }
      }

      // Initialize product modals for newly loaded items
      function initializeProductModals(products) {
          products.forEach(product => {
              const article = product.querySelector('article');
              if (article) {
                  const onclick = article.getAttribute('onclick');
                  if (onclick) {
                      article.addEventListener('click', () => {
                          eval(onclick);
                      });
                  }
              }
          });
      }

      // Infinite scroll handler
      function handleScroll() {
          if (loading) return;

          const scrollPosition = window.innerHeight + window.scrollY;
          const bodyHeight = document.documentElement.scrollHeight;

          if (scrollPosition >= bodyHeight - 1000 && hasMore) { // Load more when within 1000px of bottom
              loadMoreProducts();
          }
      }

      // Handle filter form submission
      function handleFilterSubmit(e) {
          e.preventDefault(); // Prevent form submission
          updateProductsWithFilters();
      }

      // Update URL without page reload
      function updateURL(params) {
          const url = new URL(window.location.href);
          params.forEach((value, key) => {
              if (value) {
                  url.searchParams.set(key, value);
              } else {
                  url.searchParams.delete(key);
              }
          });
          window.history.pushState({}, '', url);
      }

      // Handle filter changes
      async function updateProductsWithFilters() {
          // Show loading state
          loading = true;
          showLoading();
          
          // Reset pagination
          page = 1;
          hasMore = true;

          // Collect all filter values
          const filterForms = document.querySelectorAll('.filter-form');
          const formData = new FormData();
          const urlParams = new URLSearchParams();

          filterForms.forEach(form => {
              const formElements = form.elements;
              for (let i = 0; i < formElements.length; i++) {
                  const element = formElements[i];
                  if (element.name) {
                      if (element.type === 'checkbox') {
                          if (element.checked) {
                              formData.append(element.name, element.value);
                              urlParams.append(element.name, element.value);
                          }
                      } else {
                          formData.append(element.name, element.value);
                          urlParams.append(element.name, element.value);
                      }
                  }
              }
          });

          // Add ajax flag
          formData.append('ajax', '1');
          
          try {
              // Update URL without reload
              updateURL(urlParams);

              // Fetch filtered results
              const response = await fetch(`${window.location.pathname}?${urlParams.toString()}&ajax=1`);
              const data = await response.json();

              if (data.html) {
                  // Clear and update products container
                  productsContainer.innerHTML = '';
                  const tempDiv = document.createElement('div');
                  tempDiv.innerHTML = data.html;
                  const newProducts = tempDiv.querySelectorAll('.group');
                  newProducts.forEach(product => {
                      productsContainer.appendChild(product);
                  });

                  // Update total count if available
                  const totalCountElement = document.querySelector('[data-total-count]');
                  if (totalCountElement && data.total !== undefined) {
                      totalCountElement.textContent = `${data.total} products`;
                  }

                  // Initialize product modals for new items
                  initializeProductModals(newProducts);
                  
                  hasMore = data.hasMore;
              }
          } catch (error) {
              console.error('Error updating products:', error);
          } finally {
              loading = false;
              hideLoading();
          }
      }

      // Debounce function to prevent too many filter updates
      function debounce(func, wait) {
          let timeout;
          return function executedFunction(...args) {
              const later = () => {
                  clearTimeout(timeout);
                  func(...args);
              };
              clearTimeout(timeout);
              timeout = setTimeout(later, wait);
          };
      }

      // Attach scroll event listener
      window.addEventListener('scroll', handleScroll, { passive: true });

      // Attach filter change listeners with debounce
      const debouncedUpdate = debounce(updateProductsWithFilters, 500);
      document.querySelectorAll('.filter-form input, .filter-form select').forEach(input => {
          if (input.type === 'text' || input.type === 'search' || input.type === 'range') {
              input.addEventListener('input', debouncedUpdate);
          } else {
              input.addEventListener('change', updateProductsWithFilters);
          }
      });

      // Prevent form submissions
      document.querySelectorAll('.filter-form').forEach(form => {
          form.addEventListener('submit', handleFilterSubmit);
      });

      // Close modal when clicking outside
      document.getElementById('productModal')?.addEventListener('click', function(e) {
          if (e.target === this) {
              closeProductModal();
          }
      });
  });
</script>

<script>
(function() {
    const toggle = document.getElementById('mobile-user-dropdown-toggle');
    const dropdown = document.getElementById('mobile-user-dropdown');

    if (toggle && dropdown) {
        toggle.addEventListener('click', function(e) {
            e.stopPropagation();
            dropdown.classList.toggle('hidden');
        });

        document.addEventListener('click', function(e) {
            if (!dropdown.contains(e.target) && e.target !== toggle) {
                dropdown.classList.add('hidden');
            }
        });
    }
})();
</script>
@endpush
