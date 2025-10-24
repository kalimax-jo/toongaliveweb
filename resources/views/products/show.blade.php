@extends('layouts.app')

@section('title', $product->name)
@section('meta_description', $product->description)

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-6">
            <div class="product-gallery">
                @if($product->images->count() > 0)
                    <div class="main-image mb-3">
                        <img src="{{ asset('storage/' . $product->images->first()->path) }}" alt="{{ $product->name }}" class="img-fluid">
                    </div>
                    
                    @if($product->images->count() > 1)
                        <div class="row g-2">
                            @foreach($product->images as $image)
                                <div class="col-3">
                                    <img src="{{ asset('storage/' . $image->path) }}" alt="{{ $image->alt ?? $product->name }}" class="img-fluid thumbnail">
                                </div>
                            @endforeach
                        </div>
                    @endif
                @else
                    <div class="placeholder-image bg-light d-flex align-items-center justify-content-center" style="height:400px;">
                        <i class="fas fa-image fa-3x text-muted"></i>
                    </div>
                @endif
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="product-details">
                <h1 class="mb-2">{{ $product->name }}</h1>
                
                <div class="mb-3">
                    <span class="badge bg-primary">{{ $product->category->name }}</span>
                    @if($product->featured)
                        <span class="badge bg-warning text-dark">Featured</span>
                    @endif
                </div>
                
                <div class="mb-3">
                    <div class="product-price">
                        @if($product->sale_price && $product->sale_price < $product->price)
                            <span class="h4 text-danger fw-bold">{{ $product->formatted_sale_price }}</span>
                            <span class="text-muted text-decoration-line-through ms-2">{{ $product->formatted_price }}</span>
                        @else
                            <span class="h4 fw-bold">{{ $product->formatted_price }}</span>
                        @endif
                    </div>
                </div>
                
                <div class="mb-4">
                    <p>{{ $product->description }}</p>
                </div>
                
                <div class="mb-3">
                    <p class="mb-1"><strong>Vendor:</strong> {{ $product->vendor->business_name }}</p>
                    
                    <p class="mb-1">
                        <strong>Availability:</strong>
                        @if($product->quantity > 0)
                            <span class="text-success">In Stock ({{ $product->quantity }} available)</span>
                        @else
                            <span class="text-danger">Out of Stock</span>
                        @endif
                    </p>
                    
                    @if($product->sku)
                        <p class="mb-1"><strong>SKU:</strong> {{ $product->sku }}</p>
                    @endif
                </div>
                
                @if($product->quantity > 0)
                    <div class="d-grid gap-2">
                        <button class="btn btn-primary add-to-cart" data-product-id="{{ $product->id }}">
                            <i class="fas fa-shopping-cart me-2"></i> Add to Cart
                        </button>
                    </div>
                @else
                    <div class="d-grid gap-2">
                        <button class="btn btn-secondary" disabled>
                            <i class="fas fa-times-circle me-2"></i> Out of Stock
                        </button>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <div class="row mt-5">
        <div class="col-12">
            <h3>Related Products</h3>
            <div class="row">
                <!-- Related products will go here -->
                <div class="col-12 text-center py-4">
                    <p class="text-muted">No related products found</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Product gallery thumbnails
        const thumbnails = document.querySelectorAll('.thumbnail');
        const mainImage = document.querySelector('.main-image img');
        
        if (thumbnails.length > 0 && mainImage) {
            thumbnails.forEach(thumb => {
                thumb.addEventListener('click', function() {
                    mainImage.src = this.src;
                });
            });
        }
        
        // Add to cart functionality
        const addToCartBtn = document.querySelector('.add-to-cart');
        if (addToCartBtn) {
            addToCartBtn.addEventListener('click', function() {
                const productId = this.getAttribute('data-product-id');
                
                // Here you would add your cart logic
                alert('Product added to cart!');
                
                // Example of an AJAX call to add to cart
                /*
                fetch('/cart/add', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        product_id: productId,
                        quantity: 1
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Update cart UI
                    }
                });
                */
            });
        }
    });
</script>
@endsection