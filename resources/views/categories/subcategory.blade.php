@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-8">
        <div class="flex items-center gap-2 text-sm text-gray-600 mb-4">
            <a href="{{ url('/categories/' . $category->slug) }}" class="hover:text-primary-600">
                {{ $category->name }}
            </a>
            <span class="text-gray-400">/</span>
            <span>{{ $subcategory->name }}</span>
        </div>
        
        <h1 class="text-3xl font-bold text-gray-900">{{ $subcategory->name }}</h1>
        @if($subcategory->description)
            <p class="mt-2 text-gray-600">{{ $subcategory->description }}</p>
        @endif
    </div>

    @if($products->isEmpty())
        <div class="text-center py-12">
            <p class="text-gray-600">No products found in this subcategory.</p>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($products as $product)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow">
                    @if($product->featured_image)
                        <img src="{{ $product->featured_image }}" alt="{{ $product->name }}" class="w-full h-48 object-cover">
                    @endif
                    <div class="p-4">
                        <div class="mb-2">
                            @if($product->vendor)
                                <span class="text-sm text-gray-500">{{ $product->vendor->business_name }}</span>
                            @endif
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900">{{ $product->name }}</h3>
                        <p class="text-gray-600 mt-1 text-sm">{{ Str::limit($product->description, 100) }}</p>
                        <div class="mt-4 flex items-baseline justify-between">
                            <div>
                                <span class="text-lg font-bold text-primary-600">RWF {{ number_format($product->price) }}</span>
                                @if($product->sale_price)
                                    <span class="ml-2 text-sm text-gray-500 line-through">RWF {{ number_format($product->original_price) }}</span>
                                @endif
                            </div>
                            @if($product->can_have_miles)
                                <span class="text-sm text-green-600">✈️ Earn Miles</span>
                            @endif
                        </div>
                        <a href="{{ url('/products/' . $product->slug) }}" 
                           class="mt-4 block w-full text-center bg-primary-600 text-white py-2 rounded-md hover:bg-primary-700 transition-colors">
                            View Details
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $products->links() }}
        </div>
    @endif
</div>
@endsection