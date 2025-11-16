@extends('layouts.app')

@section('title', 'Products')

@push('styles')
<style>
    .pagination {
        margin-bottom: 0;
    }
    .pagination .page-link {
        padding: 0.5rem 0.75rem;
        font-size: 0.95rem;
    }
    .pagination .page-item.active .page-link {
        background-color: #0d6efd;
        border-color: #0d6efd;
    }
</style>
@endpush

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Products</h2>
        @auth
            @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Add Product
                </a>
            @endif
        @endauth
    </div>

    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Filter by Category</h5>
                </div>
                <div class="list-group list-group-flush">
                    <a href="{{ route('products.index') }}" 
                       class="list-group-item list-group-item-action {{ !request('category') ? 'active' : '' }}">
                        All Products
                    </a>
                    @foreach($categories as $cat)
                    <a href="{{ route('products.index', ['category' => $cat->id]) }}" 
                       class="list-group-item list-group-item-action {{ request('category') == $cat->id ? 'active' : '' }}">
                        {{ $cat->name }}
                    </a>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-md-9">
            <div class="row">
                @forelse($products as $product)
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        @if($product->image)
                            <img src="{{ asset($product->image) }}" class="card-img-top" alt="{{ $product->name }}" style="height: 200px; object-fit: cover;">
                        @else
                            <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                <i class="bi bi-box display-1 text-muted"></i>
                            </div>
                        @endif
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">{{ $product->name }}</h5>
                            <p class="card-text text-muted small">{{ $product->category->name }}</p>
                            <p class="card-text flex-grow-1">{{ Str::limit($product->description, 80) }}</p>
                            <div class="mt-auto">
                                <h4 class="text-primary">{{ formatRupiah($product->price) }}</h4>
                                @if($product->shop)
                                    <p class="text-muted mb-1">
                                        <small><i class="bi bi-shop"></i> {{ $product->shop->shop_name }}</small>
                                    </p>
                                @endif
                                <p class="text-muted mb-2">
                                    <small>Stock: {{ $product->stock }}</small>
                                </p>
                                <a href="{{ route('products.show', $product) }}" class="btn btn-outline-primary btn-sm">
                                    View Details
                                </a>
                                @auth
                                    @if(!auth()->user()->isAdmin() && $product->stock > 0)
                                        <form action="{{ route('cart.add', $product) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-primary btn-sm">
                                                <i class="bi bi-cart-plus"></i> Add to Cart
                                            </button>
                                        </form>
                                    @endif
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <div class="alert alert-info">No products found.</div>
                </div>
                @endforelse
            </div>

            <div class="mt-4">
                {{ $products->appends(['category' => request('category')])->links('vendor.pagination.custom') }}
            </div>
        </div>
    </div>
</div>
@endsection
