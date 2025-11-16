@extends('layouts.app')

@section('title', 'Home - Medical Tools Shop')

@section('content')
<div class="container">
    <div class="jumbotron bg-light p-5 rounded">
        <h1 class="display-4">Welcome to Medical Tools Shop</h1>
        <p class="lead">Your trusted source for quality medical equipment and supplies</p>
        <hr class="my-4">
        <p>Browse our extensive catalog of medical tools, diagnostic equipment, and healthcare supplies.</p>
        <a class="btn btn-primary btn-lg" href="{{ route('products.index') }}" role="button">
            <i class="bi bi-shop"></i> Shop Now
        </a>
    </div>

    <div class="row mt-5">
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <i class="bi bi-box-seam display-1 text-primary"></i>
                    <h5 class="card-title mt-3">Wide Selection</h5>
                    <p class="card-text">Browse through our extensive collection of medical tools and equipment.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <i class="bi bi-shield-check display-1 text-success"></i>
                    <h5 class="card-title mt-3">Quality Assured</h5>
                    <p class="card-text">All products are certified and meet international quality standards.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <i class="bi bi-truck display-1 text-info"></i>
                    <h5 class="card-title mt-3">Fast Delivery</h5>
                    <p class="card-text">Quick and reliable shipping to your doorstep.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-12">
            <h2 class="mb-4">Featured Categories</h2>
        </div>
        @foreach($categories as $category)
        <div class="col-md-3 mb-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">{{ $category->name }}</h5>
                    <p class="card-text">{{ Str::limit($category->description, 60) }}</p>
                    <a href="{{ route('products.index', ['category' => $category->id]) }}" class="btn btn-sm btn-outline-primary">
                        View Products
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
