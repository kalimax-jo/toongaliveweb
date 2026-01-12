@extends('layouts.admin')

@section('title', 'Product Management')
@section('description', 'Manage product listings and approvals')
@section('active-page', 'Products')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Products</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item active">Products</li>
    </ol>
    
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div>
                <i class="fa-solid fa-bag-shopping me-1"></i>
                Product Management
            </div>
        </div>
        <div class="card-body">
            <!-- Filters -->
            <form action="{{ route('admin.products') }}" method="GET" class="mb-4">
                <div class="row g-3">
                    <div class="col-md-3">
                        <select name="status" class="form-select">
                            <option value="all" {{ $status == 'all' ? 'selected' : '' }}>All Status</option>
                            <option value="active" {{ $status == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ $status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            <option value="pending" {{ $status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="rejected" {{ $status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="category" class="form-select">
                            <option value="">All Categories</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ $category_id == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="vendor" class="form-select">
                            <option value="">All Vendors</option>
                            @foreach($vendors as $vendor)
                                <option value="{{ $vendor->id }}" {{ $vendor_id == $vendor->id ? 'selected' : '' }}>
                                    {{ $vendor->business_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <div class="input-group">
                            <input type="text" class="form-control" placeholder="Search..." name="search" value="{{ $search }}">
                            <button class="btn btn-primary" type="submit">Filter</button>
                        </div>
                    </div>
                </div>
            </form>

            <!-- Bulk Actions Form -->
            <form id="bulkActionForm" action="{{ route('admin.products.bulk') }}" method="POST">
                @csrf
                <div class="d-flex justify-content-between mb-3">
                    <div class="bulk-actions">
                        <div class="input-group" style="width: 300px;">
                            <select name="action" class="form-select">
                                <option value="">Bulk Action</option>
                                <option value="activate">Activate</option>
                                <option value="deactivate">Deactivate</option>
                                <option value="delete">Delete</option>
                            </select>
                            <button class="btn btn-outline-secondary" type="submit" id="bulkActionBtn">Apply</button>
                        </div>
                    </div>
                    <div class="showing-products">
                        Showing {{ $products->firstItem() }} to {{ $products->lastItem() }} of {{ $products->total() }} products
                    </div>
                </div>

                <!-- Products Table -->
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-light">
                            <tr>
                                <th width="30px">
                                    <input type="checkbox" id="selectAll" class="form-check-input">
                                </th>
                                <th>Product</th>
                                <th>Category</th>
                                <th>Vendor</th>
                                <th>Price</th>
                                <th>Inventory</th>
                                <th>Status</th>
                                <th width="150">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($products as $product)
                                <tr>
                                    <td>
                                        <input type="checkbox" name="product_ids[]" value="{{ $product->id }}" class="form-check-input product-checkbox">
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($product->featured_image)
                                                <img src="{{ asset('storage/' . $product->featured_image) }}" alt="{{ $product->name }}" width="50" height="50" class="me-2">
                                            @elseif(isset($product->images) && $product->images !== null && $product->images->isNotEmpty())
                                                <img src="{{ asset('storage/' . $product->images->first()->path) }}" alt="{{ $product->name }}" width="50" height="50" class="me-2">
                                            @else
                                                <div class="placeholder-image bg-light me-2" style="width:50px;height:50px;display:flex;align-items:center;justify-content:center;">
                                                    <i class="fa-solid fa-image text-muted"></i>
                                                </div>
                                            @endif
                                            <div>
                                                <div class="fw-bold">{{ $product->name }}</div>
                                                <small class="text-muted">SKU: {{ $product->sku ?? 'N/A' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $product->category->name ?? 'Uncategorized' }}</td>
                                    <td>{{ $product->vendor->business_name ?? 'Unknown' }}</td>
                                    <td>
                                        @if($product->sale_price && $product->sale_price < $product->price)
                                            <span class="text-decoration-line-through text-muted">{{ $product->formatted_price }}</span>
                                            <span class="fw-bold text-danger">{{ $product->formatted_sale_price }}</span>
                                        @else
                                            <span class="fw-bold">{{ $product->formatted_price }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($product->quantity <= 0)
                                            <span class="badge bg-danger">Out of stock</span>
                                        @elseif($product->quantity <= 5)
                                            <span class="badge bg-warning text-dark">Low stock: {{ $product->quantity }}</span>
                                        @else
                                            <span class="badge bg-success">In stock: {{ $product->quantity }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $product->status == 'active' ? 'success' : ($product->status == 'pending' ? 'warning' : 'secondary') }}">
                                            {{ ucfirst($product->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-sm btn-primary">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </a>
                                            
                                            <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="d-inline" data-confirm="Delete this product?">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            </form>
                                            
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                                    <i class="fa-solid fa-gear"></i>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    @if($product->status != 'active')
                                                    <li>
                                                        <form action="{{ route('admin.products.status', $product->id) }}" method="POST">
                                                            @csrf
                                                            <input type="hidden" name="status" value="active">
                                                            <button type="submit" class="dropdown-item">
                                                                <i class="fa-solid fa-circle-check text-success me-1"></i> Activate
                                                            </button>
                                                        </form>
                                                    </li>
                                                    @endif
                                                    
                                                    @if($product->status != 'inactive')
                                                    <li>
                                                        <form action="{{ route('admin.products.status', $product->id) }}" method="POST">
                                                            @csrf
                                                            <input type="hidden" name="status" value="inactive">
                                                            <button type="submit" class="dropdown-item">
                                                                <i class="fa-solid fa-ban text-warning me-1"></i> Deactivate
                                                            </button>
                                                        </form>
                                                    </li>
                                                    @endif
                                                    
                                                    @if($product->status != 'rejected' && $product->status == 'pending')
                                                    <li>
                                                        <form action="{{ route('admin.products.status', $product->id) }}" method="POST">
                                                            @csrf
                                                            <input type="hidden" name="status" value="rejected">
                                                            <button type="submit" class="dropdown-item">
                                                                <i class="fa-solid fa-circle-xmark text-danger me-1"></i> Reject
                                                            </button>
                                                        </form>
                                                    </li>
                                                    @endif
                                                    
                                                    <li><hr class="dropdown-divider"></li>
                                                    <li>
                                                        <a class="dropdown-item" href="#" onclick="window.open('{{ route('product.show', $product->slug) }}', '_blank')">
                                                            <i class="fa-solid fa-eye me-1"></i> View Product
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4">
                                        <div class="d-flex flex-column align-items-center">
                                            <i class="fa-solid fa-box-open fa-3x text-muted mb-3"></i>
                                            <h5 class="fw-bold">No Products Found</h5>
                                            <p class="text-muted">No products match your search criteria</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </form>
            
            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $products->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Select all functionality
        const selectAllCheckbox = document.getElementById('selectAll');
        const productCheckboxes = document.querySelectorAll('.product-checkbox');
        
        if (selectAllCheckbox) {
            selectAllCheckbox.addEventListener('change', function() {
                const isChecked = this.checked;
                productCheckboxes.forEach(checkbox => {
                    checkbox.checked = isChecked;
                });
            });
        }
        
        // Validate bulk action form submission
        const bulkActionForm = document.getElementById('bulkActionForm');
        const bulkActionBtn = document.getElementById('bulkActionBtn');
        
        if (bulkActionForm && bulkActionBtn) {
            bulkActionForm.addEventListener('submit', async function(e) {
                const action = this.querySelector('select[name="action"]').value;
                const checkedBoxes = document.querySelectorAll('.product-checkbox:checked');
                
                if (!action) {
                    e.preventDefault();
                    window.Toast?.info('Please select an action to perform.');
                    return false;
                }
                
                if (checkedBoxes.length === 0) {
                    e.preventDefault();
                    window.Toast?.info('Please select at least one product.');
                    return false;
                }
                
                if (action === 'delete') {
                    e.preventDefault();
                    const ok = await window.AppConfirm?.('Delete the selected products? This cannot be undone.');
                    if (!ok) return false;
                    this.dataset.confirmed = '1';
                    this.submit();
                    return false;
                }
                
                return true;
            });
        }
    });
</script>
@endsection
