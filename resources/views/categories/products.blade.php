@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-black text-white flex">
    <!-- Fixed Left Sidebar -->
    <div class="w-64 bg-gray-900 border-r border-gray-700 p-4 fixed left-0 top-0 h-full overflow-y-auto">
        <!-- Refine Selection Header -->
        <div class="mb-6">
            <h2 class="text-yellow-400 text-base font-medium">Refine Selection</h2>
        </div>
        
        <form method="GET" class="space-y-6">
            <!-- Collection Section -->
            <div>
                <h3 class="text-white text-xs font-medium mb-3 uppercase tracking-wider">COLLECTION</h3>
                <div class="grid grid-cols-2 gap-2">
                    <!-- All Button -->
                    <label class="flex items-center justify-center px-2 py-2 bg-yellow-400 text-black rounded-md cursor-pointer text-xs font-medium min-h-[32px]">
                        <input type="checkbox" name="sub[]" value="" class="hidden" onclick="this.form.reset(); this.form.submit();">
                        <span class="mr-1 text-xs">🏺</span>
                        All
                    </label>
                    
                    <!-- Wine -->
                    <label class="flex items-center justify-center px-2 py-2 bg-gray-800 hover:bg-gray-700 text-white rounded-md cursor-pointer text-xs min-h-[32px]">
                        <input type="checkbox" name="sub[]" value="wine" class="hidden">
                        <span class="mr-1 text-xs">🍷</span>
                        Wine
                    </label>
                    
                    <!-- Whiskey -->
                    <label class="flex items-center justify-center px-2 py-2 bg-gray-800 hover:bg-gray-700 text-white rounded-md cursor-pointer text-xs min-h-[32px]">
                        <input type="checkbox" name="sub[]" value="whiskey" class="hidden">
                        <span class="mr-1 text-xs">🥃</span>
                        Whiskey
                    </label>
                    
                    <!-- Vodka -->
                    <label class="flex items-center justify-center px-2 py-2 bg-gray-800 hover:bg-gray-700 text-white rounded-md cursor-pointer text-xs min-h-[32px]">
                        <input type="checkbox" name="sub[]" value="vodka" class="hidden">
                        <span class="mr-1 text-xs">🍸</span>
                        Vodka
                    </label>
                    
                    <!-- Champagne -->
                    <label class="flex items-center justify-center px-2 py-2 bg-gray-800 hover:bg-gray-700 text-white rounded-md cursor-pointer text-xs min-h-[32px]">
                        <input type="checkbox" name="sub[]" value="champagne" class="hidden">
                        <span class="mr-1 text-xs">🍾</span>
                        Champag...
                    </label>
                    
                    <!-- Rum -->
                    <label class="flex items-center justify-center px-2 py-2 bg-gray-800 hover:bg-gray-700 text-white rounded-md cursor-pointer text-xs min-h-[32px]">
                        <input type="checkbox" name="sub[]" value="rum" class="hidden">
                        <span class="mr-1 text-xs">🍹</span>
                        Rum
                    </label>
                    
                    <!-- Gin -->
                    <label class="flex items-center justify-center px-2 py-2 bg-gray-800 hover:bg-gray-700 text-white rounded-md cursor-pointer text-xs min-h-[32px]">
                        <input type="checkbox" name="sub[]" value="gin" class="hidden">
                        <span class="mr-1 text-xs">🍸</span>
                        Gin
                    </label>
                </div>
            </div>

            <!-- Price Range Section -->
            <div>
                <h3 class="text-white text-xs font-medium mb-3 uppercase tracking-wider">PRICE RANGE (RWF)</h3>
                <div class="space-y-2">
                    <div class="flex justify-between text-xs text-gray-400 mb-1">
                        <span>Min</span>
                        <span>Max</span>
                    </div>
                    <div class="flex space-x-2">
                        <input type="number" name="min_price" value="{{ $filters['min_price'] ?? '' }}" placeholder="0" 
                               class="w-full px-2 py-1.5 bg-gray-800 border border-gray-600 rounded-md text-white text-xs placeholder-gray-400 focus:outline-none focus:border-yellow-400">
                        <input type="number" name="max_price" value="{{ $filters['max_price'] ?? '' }}" placeholder="500K" 
                               class="w-full px-2 py-1.5 bg-gray-800 border border-gray-600 rounded-md text-white text-xs placeholder-gray-400 focus:outline-none focus:border-yellow-400">
                    </div>
                </div>
            </div>

            <!-- Brands Section -->
            <div>
                <h3 class="text-white text-xs font-medium mb-3 uppercase tracking-wider">BRANDS</h3>
                <div class="space-y-2">
                    <label class="flex items-center space-x-2 cursor-pointer">
                        <input type="checkbox" name="brand[]" value="moet" class="w-3 h-3 bg-gray-800 border border-gray-600 rounded-sm">
                        <span class="text-white text-xs">Moet & Chandon</span>
                    </label>
                    <label class="flex items-center space-x-2 cursor-pointer">
                        <input type="checkbox" name="brand[]" value="dom" class="w-3 h-3 bg-gray-800 border border-gray-600 rounded-sm">
                        <span class="text-white text-xs">Dom Pérignon</span>
                    </label>
                    <div class="text-gray-500 text-xs mt-2">localhost:5183</div>
                </div>
            </div>

            <button type="submit" class="w-full px-3 py-2 bg-yellow-400 text-black font-medium rounded-md hover:bg-yellow-300 transition-colors text-sm">
                Apply Filters
            </button>
        </form>
    </div>

    <!-- Main Content Area with left margin for fixed sidebar -->
    <div class="flex-1 ml-64 bg-black">
        <!-- Top Navigation Bar -->
        <div class="bg-gray-900 border-b border-gray-700 px-4 py-3 sticky top-0 z-10">
            <div class="flex items-center justify-between">
                <!-- Left side with back button and search -->
                <div class="flex items-center space-x-3">
                    <button class="text-gray-400 hover:text-white">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                        </svg>
                    </button>
                    <div class="relative">
                        <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" 
                               placeholder="Search beverages, brands, and more..." 
                               class="w-80 px-3 py-2 bg-gray-800 border border-gray-600 rounded-md text-white text-sm placeholder-gray-400 focus:outline-none focus:border-yellow-400">
                        <button class="absolute right-2 top-2 text-gray-400 hover:text-white">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Right side controls -->
                <div class="flex items-center space-x-3">
                    <select name="sort" class="px-2 py-1.5 bg-gray-800 border border-gray-600 rounded-md text-white text-sm focus:outline-none focus:border-yellow-400">
                        <option value="price" {{ ($filters['sort'] ?? 'price') === 'price' ? 'selected' : '' }}>Price</option>
                        <option value="price_asc" {{ ($filters['sort'] ?? '') === 'price_asc' ? 'selected' : '' }}>Price ↑</option>
                        <option value="price_desc" {{ ($filters['sort'] ?? '') === 'price_desc' ? 'selected' : '' }}>Price ↓</option>
                    </select>
                    
                    <div class="flex items-center space-x-1">
                        <svg class="w-3 h-3 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    
                    <span class="text-gray-400 text-sm">View:</span>
                    
                    <div class="flex items-center space-x-1 bg-gray-800 rounded-md p-0.5">
                        <button class="px-2 py-1 bg-yellow-400 text-black rounded text-xs font-medium flex items-center space-x-1">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M5 3a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2V5a2 2 0 00-2-2H5zM5 11a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2v-2a2 2 0 00-2-2H5zM11 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V5zM11 13a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                            </svg>
                            <span>Grid</span>
                        </button>
                        <button class="px-2 py-1 text-gray-400 hover:text-white rounded text-xs flex items-center space-x-1">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z" clip-rule="evenodd"></path>
                            </svg>
                            <span>Timeline</span>
                        </button>
                        <button class="px-2 py-1 text-gray-400 hover:text-white rounded text-xs flex items-center space-x-1">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"></path>
                            </svg>
                            <span>Carousel</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Display Area -->
        <div class="p-4">
            <!-- Success/Error Messages -->
            @if (session('success'))
                <div class="fixed top-4 right-4 z-50 bg-green-600 text-white px-4 py-2 rounded shadow-lg">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="fixed top-4 right-4 z-50 bg-red-600 text-white px-4 py-2 rounded shadow-lg">
                    {{ session('error') }}
                </div>
            @endif

            @if($products->count() > 0)
                <!-- Featured Product Display (like your image) -->
                @php $featuredProduct = $products->first(); @endphp
                <div class="mb-8 flex justify-center">
                    <div class="bg-white rounded-2xl p-8 max-w-2xl w-full relative overflow-hidden">
                        <!-- Background Watermark -->
                        <div class="absolute left-8 top-1/2 transform -translate-y-1/2 -rotate-90 text-gray-300 text-6xl font-bold opacity-30 select-none">
                            wine-searcher.com
                        </div>
                        
                        <!-- Product Image -->
                        <div class="flex items-center justify-center relative z-10">
                            <img src="{{ $featuredProduct->featured_image_url }}" 
                                 alt="{{ $featuredProduct->name }}" 
                                 class="h-96 w-auto object-contain filter drop-shadow-2xl">
                        </div>
                    </div>
                </div>

                <!-- Product Info Below Featured Display -->
                <div class="text-center mb-8">
                    <h2 class="text-2xl font-bold text-white mb-2">{{ $featuredProduct->name }}</h2>
                    <p class="text-3xl font-bold text-yellow-400 mb-4">RwF {{ number_format($featuredProduct->price, 0) }}</p>
                    
                    @if($featuredProduct->can_have_miles)
                        <p class="text-gray-400 text-sm mb-6">Est. Reward: {{ number_format($featuredProduct->miles_reward) }} miles</p>
                    @endif
                    
                    <!-- Action Buttons -->
                    <div class="flex space-x-4 justify-center">
                        <form method="POST" action="{{ route('cart.add') }}">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $featuredProduct->id }}" />
                            <input type="hidden" name="quantity" value="1" />
                            <button type="submit" class="px-8 py-3 bg-gray-700 text-yellow-400 border border-yellow-400 rounded-lg font-medium hover:bg-yellow-400 hover:text-black transition-all duration-300 flex items-center space-x-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                                <span>Add to Cart</span>
                            </button>
                        </form>
                        
                        <form method="POST" action="{{ route('cart.buy') }}">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $featuredProduct->id }}" />
                            <input type="hidden" name="quantity" value="1" />
                            <button type="submit" class="px-8 py-3 bg-yellow-400 text-black rounded-lg font-medium hover:bg-yellow-300 transition-all duration-300 flex items-center space-x-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17M17 13v6a2 2 0 01-2 2H9a2 2 0 01-2-2v-6m8 0V9a2 2 0 00-2-2H9a2 2 0 00-2 2v4.01"></path>
                                </svg>
                                <span>Buy Now</span>
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Small Product Cards Grid (if more than 1 product) -->
                @if($products->count() > 1)
                    <div class="mt-8">
                        <h3 class="text-lg font-bold text-white mb-4">More Products</h3>
                        <div class="grid grid-cols-6 gap-3">
                            @foreach($products->skip(1) as $product)
                                <div class="bg-gray-900 rounded-lg overflow-hidden hover:bg-gray-800 transition-all duration-200 group max-w-[180px]">
                                    <!-- Small Product Image Container -->
                                    <div class="aspect-[3/4] bg-gray-800 relative overflow-hidden rounded-t-lg">
                                        <img src="{{ $product->featured_image_url }}" 
                                             alt="{{ $product->name }}" 
                                             class="w-full h-full object-contain bg-gray-800 group-hover:scale-105 transition-transform duration-300">
                                    </div>
                                    
                                    <!-- Compact Product Info Section -->
                                    <div class="p-2 space-y-1">
                                        <!-- Product Name -->
                                        <h3 class="text-white font-medium text-xs leading-tight line-clamp-2 h-6">
                                            {{ $product->name }}
                                        </h3>
                                        
                                        <!-- Price and Miles Info -->
                                        <div class="space-y-1">
                                            <p class="text-white font-bold text-xs">
                                                RwF {{ number_format($product->price, 0) }}
                                            </p>
                                            @if($product->can_have_miles)
                                                <p class="text-gray-400 text-xs">
                                                    {{ number_format($product->miles_reward) }} miles
                                                </p>
                                            @endif
                                        </div>
                                        
                                        <!-- Compact Action Buttons -->
                                        <div class="flex space-x-1 pt-1">
                                            <!-- Add to Cart Button -->
                                            <form method="POST" action="{{ route('cart.add') }}" class="flex-1">
                                                @csrf
                                                <input type="hidden" name="product_id" value="{{ $product->id }}" />
                                                <input type="hidden" name="quantity" value="1" />
                                                <button type="submit" class="w-full px-1 py-1 bg-gray-800 text-yellow-400 border border-gray-700 rounded text-xs font-medium hover:bg-gray-700 hover:border-yellow-400 flex items-center justify-center transition-all duration-200">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                                    </svg>
                                                </button>
                                            </form>
                                            
                                            <!-- Buy Now Button -->
                                            <form method="POST" action="{{ route('cart.buy') }}" class="flex-1">
                                                @csrf
                                                <input type="hidden" name="product_id" value="{{ $product->id }}" />
                                                <input type="hidden" name="quantity" value="1" />
                                                <button type="submit" class="w-full px-1 py-1 bg-yellow-400 text-black rounded text-xs font-medium hover:bg-yellow-300 flex items-center justify-center transition-all duration-200">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17M17 13v6a2 2 0 01-2 2H9a2 2 0 01-2-2v-6m8 0V9a2 2 0 00-2-2H9a2 2 0 00-2 2v4.01"></path>
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            @else
                <!-- No Products Message -->
                <div class="text-center text-gray-400 py-20">
                    <h2 class="text-2xl font-bold mb-4">No products found</h2>
                    <p>Try adjusting your filters or search terms.</p>
                </div>
            @endif

            <!-- Pagination -->
            @if($products->hasPages())
                <div class="mt-8 flex justify-center">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    /* Fixed sidebar styling */
    .fixed {
        z-index: 30;
    }

    /* Custom scrollbar for sidebar */
    .overflow-y-auto::-webkit-scrollbar {
        width: 4px;
    }
    
    .overflow-y-auto::-webkit-scrollbar-track {
        background: #374151;
    }
    
    .overflow-y-auto::-webkit-scrollbar-thumb {
        background: #6B7280;
        border-radius: 2px;
    }
    
    .overflow-y-auto::-webkit-scrollbar-thumb:hover {
        background: #9CA3AF;
    }

    /* Checkbox styling */
    input[type="checkbox"] {
        appearance: none;
        background-color: #374151;
        border: 1px solid #4B5563;
        border-radius: 0.125rem;
        display: inline-block;
        position: relative;
        cursor: pointer;
    }

    input[type="checkbox"]:checked {
        background-color: #F59E0B;
        border-color: #F59E0B;
    }

    input[type="checkbox"]:checked::after {
        content: '✓';
        font-size: 10px;
        color: black;
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        font-weight: bold;
    }

    /* Line clamp for product names */
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    /* Small product cards styling */
    .max-w-\[180px\] {
        max-width: 180px;
    }

    /* Compact card heights */
    .h-6 {
        height: 1.5rem;
    }

    /* Product card hover effects */
    .group:hover .group-hover\:scale-105 {
        transform: scale(1.05);
    }

    /* Button hover effects */
    button:hover {
        transform: translateY(-1px);
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    }

    /* Pagination styling */
    .pagination {
        display: flex;
        justify-content: center;
        gap: 0.5rem;
    }
    
    .pagination > * {
        padding: 0.5rem 1rem;
        background: #1F2937;
        border-radius: 0.375rem;
        color: #9CA3AF;
        text-decoration: none;
        border: 1px solid #374151;
        transition: all 0.2s;
        font-size: 0.875rem;
    }
    
    .pagination > *:hover {
        background: #374151;
        color: white;
        transform: translateY(-1px);
    }
    
    .pagination .active {
        background: #F59E0B;
        color: black;
        border-color: #F59E0B;
    }

    /* Focus states */
    input:focus, select:focus, button:focus {
        outline: none;
        border-color: #F59E0B;
        box-shadow: 0 0 0 2px rgba(245, 158, 11, 0.2);
    }

    /* Responsive grid adjustments */
    @media (max-width: 1536px) {
        .grid-cols-6 {
            grid-template-columns: repeat(5, minmax(0, 1fr));
        }
    }

    @media (max-width: 1280px) {
        .grid-cols-6 {
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }
    }

    @media (max-width: 1024px) {
        .grid-cols-6 {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
        
        .ml-64 {
            margin-left: 0;
        }
        
        .fixed.left-0 {
            position: relative;
            width: 100%;
            height: auto;
        }
        
        .flex {
            flex-direction: column;
        }
    }

    @media (max-width: 768px) {
        .w-80 {
            width: 100%;
        }
        
        .grid-cols-6 {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    /* Enhanced transitions */
    * {
        transition-property: background-color, border-color, color, transform, box-shadow, opacity;
        transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
        transition-duration: 200ms;
    }

    /* Featured product styling */
    .filter {
        filter: drop-shadow(0 25px 25px rgba(0, 0, 0, 0.4));
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Auto-hide messages after 4 seconds
        setTimeout(() => {
            const messages = document.querySelectorAll('.fixed.top-4.right-4');
            messages.forEach(msg => {
                msg.style.opacity = '0';
                msg.style.transform = 'translateX(100%)';
                setTimeout(() => msg.remove(), 300);
            });
        }, 4000);

        // Collection button interactions
        document.querySelectorAll('label').forEach(btn => {
            if (btn.querySelector('input[name="sub[]"]')) {
                btn.addEventListener('click', function() {
                    document.querySelectorAll('label').forEach(b => {
                        if (b.querySelector('input[name="sub[]"]')) {
                            b.classList.remove('bg-yellow-400', 'text-black');
                            b.classList.add('bg-gray-800', 'text-white');
                        }
                    });
                    
                    this.classList.remove('bg-gray-800', 'text-white');
                    this.classList.add('bg-yellow-400', 'text-black');
                });
            }
        });

        // Enhanced button loading states
        document.querySelectorAll('form button[type="submit"]').forEach(btn => {
            btn.addEventListener('click', function(e) {
                this.classList.add('opacity-70', 'pointer-events-none');
                const originalContent = this.innerHTML;
                
                this.innerHTML = '<svg class="w-3 h-3 animate-spin mx-auto" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>';
                
                setTimeout(() => {
                    this.innerHTML = originalContent;
                    this.classList.remove('opacity-70', 'pointer-events-none');
                }, 1500);
            });
        });

        // Image error handling
        document.querySelectorAll('img').forEach(img => {
            img.addEventListener('error', function() {
                this.src = 'data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" width="180" height="240" viewBox="0 0 180 240"><rect width="180" height="240" fill="%23374151"/><text x="90" y="120" font-family="Arial" font-size="12" fill="%239CA3AF" text-anchor="middle" dy=".3em">No Image</text></svg>';
            });
        });
    });
</script>
@endpush