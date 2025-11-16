@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="container">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Products</a></li>
            <li class="breadcrumb-item active">{{ $product->name }}</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-md-5">
            @if($product->image)
                <img src="{{ asset($product->image) }}" class="img-fluid rounded" alt="{{ $product->name }}" style="max-height: 400px; object-fit: cover;">
            @else
                <div class="bg-light d-flex align-items-center justify-content-center rounded" style="height: 400px;">
                    <i class="bi bi-box display-1 text-muted"></i>
                </div>
            @endif
        </div>

        <div class="col-md-7">
            <h1>{{ $product->name }}</h1>
            <p class="text-muted">
                <a href="{{ route('products.index', ['category' => $product->category_id]) }}">
                    {{ $product->category->name }}
                </a>
            </p>
            
            <h2 class="text-primary">{{ formatRupiah($product->price) }}</h2>
            
            @if($product->shop)
                <div class="alert alert-info">
                    <i class="bi bi-shop"></i> <strong>Sold by:</strong> {{ $product->shop->shop_name }}
                    @if($product->shop->location)
                        <br><small><i class="bi bi-geo-alt"></i> {{ $product->shop->location }}</small>
                    @endif
                </div>
            @endif
            
            <p class="lead">{{ $product->description }}</p>

            <div class="mb-3">
                <strong>Availability:</strong> 
                @if($product->stock > 0)
                    <span class="badge bg-success">In Stock ({{ $product->stock }} available)</span>
                @else
                    <span class="badge bg-danger">Out of Stock</span>
                @endif
            </div>

            @auth
                @if(!auth()->user()->isAdmin())
                    @if($product->stock > 0)
                        <form action="{{ route('cart.add', $product) }}" method="POST" class="mb-3">
                            @csrf
                            <div class="input-group" style="max-width: 200px;">
                                <input type="number" name="quantity" class="form-control" value="1" min="1" max="{{ $product->stock }}">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-cart-plus"></i> Add to Cart
                                </button>
                            </div>
                        </form>
                    @endif
                @else
                    <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-warning">
                        <i class="bi bi-pencil"></i> Edit Product
                    </a>
                @endif
            @else
                <p class="text-muted">
                    <a href="{{ route('login') }}">Login</a> to add this product to your cart.
                </p>
            @endauth

            <hr>

            <h4>Customer Reviews</h4>
            
            @auth
                @if(!auth()->user()->isAdmin())
                    <div class="card mb-3 bg-light">
                        <div class="card-body">
                            <h5 class="card-title">Leave a Review</h5>
                            <form action="{{ route('feedback.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                
                                <div class="mb-3">
                                    <label class="form-label">Rating</label>
                                    <div class="rating-input">
                                        @for($i = 5; $i >= 1; $i--)
                                            <input type="radio" name="rating" value="{{ $i }}" id="star{{ $i }}" {{ $i == 5 ? 'checked' : '' }}>
                                            <label for="star{{ $i }}">
                                                <i class="bi bi-star-fill"></i>
                                            </label>
                                        @endfor
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="comment" class="form-label">Your Review (Optional)</label>
                                    <textarea class="form-control" id="comment" name="comment" rows="3" placeholder="Share your experience with this product..."></textarea>
                                </div>
                                
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-send"></i> Submit Review
                                </button>
                            </form>
                        </div>
                    </div>
                @endif
            @else
                <div class="alert alert-info">
                    <a href="{{ route('login') }}">Login</a> to leave a review for this product.
                </div>
            @endauth

            <h5 class="mt-4">All Reviews ({{ $product->feedbacks->count() }})</h5>
            @forelse($product->feedbacks as $feedback)
                <div class="card mb-2">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <strong>{{ $feedback->user->name }}</strong>
                            <span class="text-warning">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="bi bi-star{{ $i <= $feedback->rating ? '-fill' : '' }}"></i>
                                @endfor
                            </span>
                        </div>
                        <p class="mb-0 mt-2">{{ $feedback->comment }}</p>
                        <small class="text-muted">{{ $feedback->created_at->diffForHumans() }}</small>
                    </div>
                </div>
            @empty
                <p class="text-muted">No reviews yet. Be the first to review this product!</p>
            @endforelse
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .rating-input {
        display: flex;
        flex-direction: row-reverse;
        justify-content: flex-end;
        gap: 5px;
    }
    .rating-input input[type="radio"] {
        display: none;
    }
    .rating-input label {
        cursor: pointer;
        font-size: 2rem;
        color: #ddd;
        transition: color 0.2s;
    }
    .rating-input input[type="radio"]:checked ~ label,
    .rating-input label:hover,
    .rating-input label:hover ~ label {
        color: #ffc107;
    }
</style>
@endpush
