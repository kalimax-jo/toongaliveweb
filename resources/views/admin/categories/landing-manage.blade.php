@extends('layouts.admin')

@section('title', 'Category Landing')
@section('description', 'Manage featured products on category landing pages')
@section('active-page', 'Category Management')

@section('content')
<div class="container-fluid px-4">
  <h1 class="mt-4">Category Landing</h1>
  <ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Categories</li>
  </ol>

  @if (session('status'))
    <div class="alert alert-success">{{ session('status') }}</div>
  @endif

  @if (!isset($category))
    <div class="card mb-4">
      <div class="card-header"><i class="fa-solid fa-layer-group me-1"></i>Select a Category</div>
      <div class="card-body">
        <div class="row g-3">
          @foreach ($categories as $cat)
            <div class="col-md-4">
              <div class="border rounded p-3 h-100 d-flex flex-column justify-content-between">
                <div>
                  <div class="fw-semibold">{{ $cat->name }}</div>
                  <div class="text-muted small">Slug: {{ $cat->slug }}</div>
                </div>
                <div class="mt-3">
                  <a class="btn btn-sm btn-primary" href="{{ route('admin.categories.landing.show', $cat->slug) }}">
                    Manage Landing
                  </a>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  @else
    <div class="card mb-4">
      <div class="card-header d-flex justify-content-between align-items-center">
        <div>
          <i class="fa-solid fa-layer-group me-1"></i> Featured for "{{ $category->name }}"
        </div>
        <div>
          <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.categories.landing.index') }}">Back to Categories</a>
        </div>
      </div>
      <div class="card-body">
        @if ($featured->isEmpty())
          <p class="text-muted">No featured products yet.</p>
        @else
          <div class="table-responsive">
            <table class="table table-striped align-middle">
              <thead>
                <tr>
                  <th style="width:80px">Order</th>
                  <th>Product</th>
                  <th>Title</th>
                  <th style="width:90px">Active</th>
                  <th style="width:240px">Actions</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($featured as $item)
                  <tr>
                    <td>{{ $item->order_index }}</td>
                    <td>{{ $item->product?->name }} <span class="text-muted">(ID: {{ $item->product_id }})</span></td>
                    <td>{{ $item->title }}</td>
                    <td>
                      <span class="badge {{ $item->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $item->is_active ? 'Yes' : 'No' }}</span>
                    </td>
                    <td>
                      <form class="row g-2" method="POST" action="{{ route('admin.categories.landing.update', [$category->slug, $item->id]) }}">
                        @csrf
                        <div class="col-auto">
                          <input type="number" name="order_index" value="{{ $item->order_index }}" class="form-control form-control-sm" placeholder="Order" />
                        </div>
                        <div class="col-auto">
                          <input type="text" name="title" value="{{ $item->title }}" class="form-control form-control-sm" placeholder="Title" />
                        </div>
                        <div class="col-auto form-check mt-1">
                          <input class="form-check-input" type="checkbox" name="is_active" id="active{{ $item->id }}" {{ $item->is_active ? 'checked' : '' }}>
                          <label class="form-check-label small" for="active{{ $item->id }}">Active</label>
                        </div>
                        <div class="col-auto">
                          <button class="btn btn-sm btn-primary">Save</button>
                        </div>
                        <div class="col-auto">
                          <form method="POST" action="{{ route('admin.categories.landing.destroy', [$category->slug, $item->id]) }}" data-confirm="Remove this featured item?">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Delete</button>
                          </form>
                        </div>
                      </form>
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @endif
      </div>
    </div>

    <div class="card mb-4">
      <div class="card-header"><i class="fa-solid fa-plus me-1"></i> Add Featured Product</div>
      <div class="card-body">
        <form method="POST" action="{{ route('admin.categories.landing.store', $category->slug) }}">
          @csrf
          <div class="row g-3">
            <div class="col-md-3">
              <label class="form-label">Product ID</label>
              <input name="product_id" type="number" class="form-control" placeholder="e.g., 123" required />
            </div>
            <div class="col-md-4">
              <label class="form-label">Title (optional)</label>
              <input name="title" class="form-control" />
            </div>
            <div class="col-md-3">
              <label class="form-label">Order</label>
              <input name="order_index" type="number" value="0" class="form-control" />
            </div>
            <div class="col-md-2 d-flex align-items-end">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="is_active" id="addActive" checked>
                <label class="form-check-label" for="addActive">Active</label>
              </div>
            </div>
            <div class="col-12">
              <label class="form-label">Description (optional)</label>
              <textarea name="description" rows="3" class="form-control"></textarea>
            </div>
            <div class="col-12">
              <button class="btn btn-warning text-dark">Add Featured</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  @endif
</div>
@endsection
