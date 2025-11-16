@extends('layouts.app')

@section('title', 'Browse Categories')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Browse Categories</h2>
        @auth
            @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Add Category
                </a>
            @endif
        @endauth
    </div>

    <div class="row">
        @forelse($categories as $category)
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                @if($category->image)
                    <img src="{{ $category->image }}" class="card-img-top" alt="{{ $category->name }}">
                @else
                    <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                        <i class="bi bi-image display-1 text-muted"></i>
                    </div>
                @endif
                <div class="card-body">
                    <h5 class="card-title">{{ $category->name }}</h5>
                    <p class="card-text">{{ $category->description }}</p>
                    <p class="text-muted mb-2">
                        <small>{{ $category->products_count }} products</small>
                    </p>
                    <a href="{{ route('products.index', ['category' => $category->id]) }}" 
                       class="btn btn-primary">
                        View Products
                    </a>
                    @auth
                        @if(auth()->user()->isAdmin())
                            <div class="mt-2">
                                <a href="{{ route('admin.categories.edit', $category) }}" 
                                   class="btn btn-sm btn-outline-secondary">Edit</a>
                                <form action="{{ route('admin.categories.destroy', $category) }}" 
                                      method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger"
                                            onclick="return confirm('Delete this category?')">Delete</button>
                                </form>
                            </div>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="alert alert-info">No categories available.</div>
        </div>
        @endforelse
    </div>
</div>
@endsection
