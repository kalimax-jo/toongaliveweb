@extends('layouts.admin')

@section('title', 'Edit Product')
@section('description', 'Edit product details and images')
@section('active-page', 'Products')

@section('styles')
<style>
    .product-image-preview {
        position: relative;
        width: 150px;
        height: 150px;
        margin-right: 10px;
        margin-bottom: 10px;
        border: 1px solid #ddd;
        border-radius: 4px;
        overflow: hidden;
    }
    
    .product-image-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .product-image-preview .remove-image {
        position: absolute;
        top: 5px;
        right: 5px;
        background: rgba(255, 255, 255, 0.7);
        border-radius: 50%;
        width: 24px;
        height: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }
    
    .image-container {
        display: flex;
        flex-wrap: wrap;
        margin-bottom: 15px;
    }
</style>
@endsection

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Edit Product</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.products') }}">Products</a></li>
        <li class="breadcrumb-item active">Edit Product</li>
    </ol>
    
    <div class="card mb-4">
        <div class="card-header">
            <i class="fa-solid fa-pen-to-square me-1"></i>
            Edit Product: {{ $product->name }}
        </div>
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('product_update_debug'))
                <div class="alert alert-info mt-3">
                    <h6 class="mb-2">Update debug</h6>
                    <pre style="max-height:300px;overflow:auto;">{{ json_encode(session('product_update_debug'), JSON_PRETTY_PRINT) }}</pre>
                </div>
            @endif
            
            <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <div class="col-md-8">
                        <!-- Basic Information -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">Basic Information</h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Product Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $product->name) }}" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="slug" class="form-label">Slug</label>
                                    <input type="text" class="form-control" id="slug" name="slug" value="{{ old('slug', $product->slug) }}">
                                    <small class="text-muted">Leave empty to auto-generate from name</small>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="sku" class="form-label">SKU</label>
                                    <input type="text" class="form-control" id="sku" name="sku" value="{{ old('sku', $product->sku) }}">
                                </div>
                                
                                <div class="mb-3">
                                    <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
                                    <textarea class="form-control" id="description" name="description" rows="6" required>{{ old('description', $product->description) }}</textarea>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="category_id" class="form-label">Category <span class="text-danger">*</span></label>
                                            <select class="form-select" id="category_id" name="category_id" required>
                                                <option value="">Select Category</option>
                                                @foreach($categories as $category)
                                                    <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                                        {{ $category->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="vendor" class="form-label">Vendor</label>
                                            <input type="text" class="form-control" id="vendor" value="{{ $product->vendor->business_name ?? 'N/A' }}" readonly>
                                            <input type="hidden" name="vendor_id" value="{{ $product->vendor_id }}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Rewards & Commission -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">Rewards & Commission</h5>
                            </div>
                            <div class="card-body">
                                <div class="row mb-3 align-items-center">
                                    <div class="col-md-6">
                                        <label class="form-label">Commission Rate (%)</label>
                                        <input type="number" step="0.01" min="0" max="100" class="form-control" name="commission_rate" value="{{ old('commission_rate', $product->commission_rate) }}">
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <div class="form-check">
                                            <input type="checkbox" class="form-check-input" id="cashback_enabled" name="cashback_enabled" value="1" {{ old('cashback_enabled', $product->can_have_cashback ? 1 : 0) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="cashback_enabled">Enable Cashback</label>
                                        </div>
                                        <div class="mt-2">
                                            <input type="number" step="0.01" min="0" max="100" class="form-control" name="cashback_percentage" value="{{ old('cashback_percentage', $product->cashback_percentage ?? '') }}" placeholder="Cashback %">
                                        </div>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <div class="form-check">
                                            <input type="checkbox" class="form-check-input" id="miles_enabled" name="miles_enabled" value="1" {{ old('miles_enabled', $product->can_have_miles ? 1 : 0) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="miles_enabled">Enable Miles</label>
                                        </div>
                                        <div class="mt-2 text-muted small">
                                            Estimated: <strong>{{ $product->estimated_earned_miles }}</strong> miles
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Pricing and Inventory -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">Pricing & Inventory</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="price" class="form-label">Regular Price <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-text">$</span>
                                                <input type="number" step="0.01" min="0" class="form-control" id="price" name="price" value="{{ old('price', $product->price) }}" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="sale_price" class="form-label">Sale Price</label>
                                            <div class="input-group">
                                                <span class="input-group-text">$</span>
                                                <input type="number" step="0.01" min="0" class="form-control" id="sale_price" name="sale_price" value="{{ old('sale_price', $product->sale_price) }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="quantity" class="form-label">Stock Quantity <span class="text-danger">*</span></label>
                                            <input type="number" min="0" class="form-control" id="quantity" name="quantity" value="{{ old('quantity', $product->quantity) }}" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Product Images -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">Product Images</h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Current Images</label>
                                    <div class="image-container">
                                        @if($product->images && $product->images->count() > 0)
                                            @foreach($product->images as $image)
                                                <div class="product-image-preview">
                                                    <img src="{{ asset('storage/' . $image->path) }}" alt="Product Image">
                                                    <div class="remove-image" data-image-id="{{ $image->id }}">
                                                        <i class="fa-solid fa-xmark"></i>
                                                    </div>
                                                </div>
                                            @endforeach
                                        @else
                                            <div class="text-center p-4 bg-light w-100">
                                                <i class="fa-solid fa-image fa-3x text-muted mb-2"></i>
                                                <p class="mb-0">No images uploaded</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="new_images" class="form-label">Add New Images</label>
                                    <input class="form-control" type="file" id="new_images" name="new_images[]" multiple accept="image/*">
                                    <small class="form-text text-muted">You can select multiple images. Max file size: 2MB each.</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <!-- Product Status -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">Product Status</h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                    <select class="form-select" id="status" name="status" required>
                                        <option value="active" {{ old('status', $product->status) == 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="inactive" {{ old('status', $product->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                        <option value="pending" {{ old('status', $product->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                    </select>
                                </div>

                                @if(\Illuminate\Support\Facades\Schema::hasColumn('products', 'product_status'))
                                    <div class="mb-3">
                                        <label for="product_status" class="form-label">Storefront Status</label>
                                        <select class="form-select" id="product_status" name="product_status">
                                            <option value="active" {{ old('product_status', $product->product_status ?? 'inactive') == 'active' ? 'selected' : '' }}>Active</option>
                                            <option value="inactive" {{ old('product_status', $product->product_status ?? 'inactive') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                        </select>
                                        <small class="form-text text-muted">Controls whether the product is visible on storefront listings.</small>
                                    </div>
                                @endif
                                
                                <div class="mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="featured" name="featured" value="1" {{ old('featured', $product->featured) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="featured">Featured Product</label>
                                    </div>
                                    <small class="form-text text-muted">Featured products appear in special sections of the store.</small>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Product Info</label>
                                    <ul class="list-group">
                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                            Created
                                            <span>{{ $product->created_at->format('M d, Y') }}</span>
                                        </li>
                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                            Last Updated
                                            <span>{{ $product->updated_at->format('M d, Y') }}</span>
                                        </li>
                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                            Product ID
                                            <span>{{ $product->id }}</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">Save Changes</button>
                            <a href="{{ route('admin.products') }}" class="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Handle image deletion
        const removeButtons = document.querySelectorAll('.remove-image');
        removeButtons.forEach(button => {
            button.addEventListener('click', async function() {
                const ok = await window.AppConfirm?.('Remove this image?');
                if (!ok) return;
                const imageId = this.getAttribute('data-image-id');
                
                // Create a hidden input to send the image id for deletion
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'delete_images[]';
                input.value = imageId;
                
                // Append to form
                document.querySelector('form').appendChild(input);
                
                // Remove the image preview from display
                this.closest('.product-image-preview').remove();
            });
        });
        
        // Generate slug from name if slug field is empty
        const nameInput = document.getElementById('name');
        const slugInput = document.getElementById('slug');
        
        if (nameInput && slugInput) {
            nameInput.addEventListener('blur', function() {
                if (slugInput.value === '') {
                    const slug = this.value
                        .toLowerCase()
                        .replace(/[^\w\s-]/g, '')
                        .replace(/[\s_-]+/g, '-')
                        .replace(/^-+|-+$/g, '');
                    
                    slugInput.value = slug;
                }
            });
        }
    });
</script>
@endsection
