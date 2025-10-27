@extends('layouts.app')

@section('content')
<div class="relative min-h-screen bg-black text-white">
    <!-- Hero Section -->
    <div class="relative min-h-[80vh] flex items-center justify-center overflow-hidden">
        <!-- Background Image with Overlay -->
        <div class="absolute inset-0 z-0">
            <div class="absolute inset-0 bg-black/60 z-10"></div>
            <img src="{{ $category->settings['featured_image'] ?? asset('images/beverage-bg.jpg') }}" 
                 alt="{{ $category->name }}" 
                 class="w-full h-full object-cover">
        </div>

        <!-- Hero Content -->
        <div class="relative z-20 text-center max-w-5xl mx-auto px-4">
            <h1 class="text-2xl md:text-3xl uppercase tracking-wider mb-4">THE EXPERIENCE OF GENERATION</h1>
            <div class="flex flex-col items-center space-y-4">
                <div class="text-4xl md:text-6xl lg:text-7xl font-bold">
                    <span class="text-white">IN EACH</span>
                    <span class="text-yellow-400">BOTTLE</span>
                </div>
                <p class="text-lg md:text-xl max-w-3xl mx-auto opacity-90">
                    {{ $category->settings['banner_text'] ?? 'Toonga brings together the world\'s finest wines and spirits premium selections that capture the vibrant essence of life and the art of taste.' }}
                </p>
                <a href="{{ url('/categories/' . $category->slug . '/products') }}" 
                   class="inline-block mt-8 px-8 py-3 bg-yellow-400 text-black font-semibold rounded-md hover:bg-yellow-300 transition duration-300">
                    PRODUCTS
                </a>
            </div>
        </div>
    </div>

    <!-- Featured Products Carousel -->
    <div class="relative py-20 bg-gradient-to-b from-black to-gray-900">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach(\App\Models\Product::where('category_id', $category->id)
                                        ->where('status', 'approved')
                                        ->where('product_status', 'active')
                                        ->where('featured', true)
                                        ->take(4)
                                        ->get() as $product)
                    <div class="relative group">
                        <div class="relative aspect-[3/4] overflow-hidden rounded-lg">
                            <img src="{{ $product->featured_image }}" 
                                 alt="{{ $product->name }}" 
                                 class="w-full h-full object-cover transform group-hover:scale-105 transition duration-500">
                        </div>
                        <div class="mt-4">
                            <h3 class="text-lg font-semibold">{{ $product->name }}</h3>
                            <p class="text-gray-400">RWF {{ number_format($product->price, 0) }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection