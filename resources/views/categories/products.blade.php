@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-black text-white">
    <!-- Header Section -->
    <div class="border-b border-gray-800">
        <div class="max-w-7xl mx-auto px-4 py-6">
            <div class="flex items-center justify-between">
                <h1 class="text-2xl font-semibold">{{ $category->name }} Selection</h1>
                <div class="flex items-center space-x-4">
                    <!-- Search Bar -->
                    <div class="relative">
                        <input type="text" 
                               placeholder="Search beverages, brands, and more..." 
                               class="w-96 px-4 py-2 bg-gray-900 border border-gray-700 rounded-lg focus:outline-none focus:border-yellow-400">
                    </div>
                    
                    <!-- View Options -->
                    <div class="flex items-center space-x-2">
                        <button class="p-2 hover:bg-gray-800 rounded-md">
                            <span class="text-yellow-400">Grid</span>
                        </button>
                        <button class="p-2 hover:bg-gray-800 rounded-md">Timeline</button>
                        <button class="p-2 hover:bg-gray-800 rounded-md">Carousel</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 py-8">
        <div class="flex gap-8">
            @if (session('success'))
                <div class="fixed top-20 right-6 z-50 bg-green-600 text-white px-4 py-2 rounded shadow">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="fixed top-20 right-6 z-50 bg-red-600 text-white px-4 py-2 rounded shadow">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Sidebar Filters -->
            <div class="w-72 flex-shrink-0">
                <form method="GET" class="space-y-8">
                    <!-- Collections (Subcategories) -->
                    <div>
                        <h3 class="text-lg font-semibold mb-4">COLLECTION</h3>
                        <div class="grid grid-cols-2 gap-2">
                            <label class="flex items-center gap-2 bg-gray-900 hover:bg-gray-800 rounded-md px-3 py-2 cursor-pointer">
                                <input type="checkbox" name="sub[]" value="" class="hidden" onclick="this.form.reset(); this.form.submit();">
                                <span class="text-sm">All</span>
                            </label>
                            @foreach($subcategories as $subcategory)
                                @php $checked = in_array($subcategory->id, $filters['sub'] ?? []); @endphp
                                <label class="flex items-center gap-2 bg-gray-900 hover:bg-gray-800 rounded-md px-3 py-2 cursor-pointer">
                                    <input type="checkbox" name="sub[]" value="{{ $subcategory->id }}" class="accent-yellow-400" {{ $checked ? 'checked' : '' }}>
                                    <span class="text-sm">{{ $subcategory->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Price Range -->
                    <div>
                        <h3 class="text-lg font-semibold mb-4">PRICE RANGE (RWF)</h3>
                        <div class="px-2">
                            <div class="flex justify-between text-sm mb-2">
                                <span>Min</span>
                                <span>Max</span>
                            </div>
                            <div class="flex justify-between mt-2 gap-2">
                                <input type="number" name="min_price" value="{{ $filters['min_price'] ?? '' }}" placeholder="0" class="w-28 px-2 py-1 bg-gray-900 border border-gray-700 rounded">
                                <input type="number" name="max_price" value="{{ $filters['max_price'] ?? '' }}" placeholder="500000" class="w-28 px-2 py-1 bg-gray-900 border border-gray-700 rounded">
                            </div>
                        </div>
                    </div>

                    <!-- Brands (Vendors) -->
                    @if(!empty($vendors) && count($vendors))
                    <div>
                        <h3 class="text-lg font-semibold mb-4">BRANDS</h3>
                        <div class="space-y-2 max-h-64 overflow-auto pr-2">
                            @foreach($vendors as $vendor)
                                @php $checked = in_array($vendor->id, $filters['brand'] ?? []); @endphp
                                <label class="flex items-center gap-2 text-sm">
                                    <input type="checkbox" name="brand[]" value="{{ $vendor->id }}" class="accent-yellow-400" {{ $checked ? 'checked' : '' }}>
                                    <span>{{ $vendor->business_name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <div class="pt-2">
                        <button class="w-full px-4 py-2 bg-yellow-400 text-black rounded-md hover:bg-yellow-300">Apply Filters</button>
                    </div>
                </form>
            </div>

            <!-- Products Grid -->
            <div class="flex-1">
                <!-- Search and sort controls -->
                <form method="GET" class="flex items-center gap-3 mb-6">
                    <div class="flex-1 relative">
                        <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Search beverages, brands, and more..." class="w-full px-4 py-2 bg-gray-900 border border-gray-700 rounded-lg focus:outline-none focus:border-yellow-400 pl-10">
                        <span class="absolute left-3 top-2.5 text-gray-400">🔎</span>
                    </div>
                    <select name="sort" class="px-3 py-2 bg-gray-900 border border-gray-700 rounded">
                        <option value="newest" {{ ($filters['sort'] ?? 'newest') === 'newest' ? 'selected' : '' }}>Newest</option>
                        <option value="price_asc" {{ ($filters['sort'] ?? '') === 'price_asc' ? 'selected' : '' }}>Price ↑</option>
                        <option value="price_desc" {{ ($filters['sort'] ?? '') === 'price_desc' ? 'selected' : '' }}>Price ↓</option>
                    </select>
                    <button class="px-4 py-2 bg-gray-800 border border-gray-700 rounded">View: Grid</button>
                </form>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    @foreach($products as $product)
                        <div class="bg-gray-900 rounded-lg overflow-hidden group">
                            <div class="relative aspect-[3/4] overflow-hidden">
                                <img src="{{ $product->featured_image_url }}" 
                                     alt="{{ $product->name }}" 
                                     class="w-full h-full object-cover transform group-hover:scale-105 transition duration-500">
                            </div>
                            <div class="p-4">
                                <h3 class="text-lg font-semibold mb-2">{{ $product->name }}</h3>
                                <p class="text-yellow-400 mb-2">RWF {{ number_format($product->price, 0) }}</p>
                                @if($product->can_have_miles)
                                    <p class="text-sm text-gray-400 mb-4">Est. Reward: {{ number_format($product->miles_reward) }} miles</p>
                                @else
                                    <p class="text-sm text-gray-400 mb-4">No miles available</p>
                                @endif
                                <div class="flex space-x-2">
                                    <form method="POST" action="{{ route('cart.buy') }}" class="flex-1">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}" />
                                        <input type="hidden" name="quantity" value="1" />
                                        <button class="w-full px-4 py-2 bg-yellow-400 text-black rounded-md hover:bg-yellow-300">
                                            Buy
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('cart.add') }}" class="flex-1">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}" />
                                        <input type="hidden" name="quantity" value="1" />
                                        <button class="w-full px-4 py-2 border border-yellow-400 text-yellow-400 rounded-md hover:bg-yellow-400 hover:text-black">
                                            Cart
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-8">
                    {{ $products->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    /* Custom pagination styling */
    .pagination {
        display: flex;
        justify-content: center;
        gap: 0.5rem;
    }
    .pagination > * {
        padding: 0.5rem 1rem;
        background: #1F2937;
        border-radius: 0.375rem;
    }
    .pagination .active {
        background: #FBBF24;
        color: black;
    }
</style>
@endpush

