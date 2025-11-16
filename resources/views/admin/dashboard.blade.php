@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container">
    <h2 class="mb-4">Admin Dashboard</h2>

    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h5 class="card-title">Total Products</h5>
                    <h2>{{ $stats['products'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h5 class="card-title">Total Orders</h5>
                    <h2>{{ $stats['orders'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-info">
                <div class="card-body">
                    <h5 class="card-title">Total Customers</h5>
                    <h2>{{ $stats['customers'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-secondary">
                <div class="card-body">
                    <h5 class="card-title">Total Shops</h5>
                    <h2>{{ $stats['shops'] }}</h2>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <h5 class="card-title">Pending Shop Requests</h5>
                    <h2>{{ $stats['pending_requests'] }}</h2>
                    <a href="{{ route('admin.shop-requests.index') }}" class="btn btn-light btn-sm">Review Requests</a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Quick Actions</h5>
                </div>
                <div class="list-group list-group-flush">
                    <a href="{{ route('admin.products.index') }}" class="list-group-item list-group-item-action">
                        <i class="bi bi-box"></i> Manage Products
                    </a>
                    <a href="{{ route('admin.products.create') }}" class="list-group-item list-group-item-action">
                        <i class="bi bi-plus-circle"></i> Add New Product
                    </a>
                    <a href="{{ route('admin.categories.create') }}" class="list-group-item list-group-item-action">
                        <i class="bi bi-plus-circle"></i> Add New Category
                    </a>
                    <a href="{{ route('admin.customers.index') }}" class="list-group-item list-group-item-action">
                        <i class="bi bi-people"></i> Manage Customers
                    </a>
                    <a href="{{ route('admin.orders.index') }}" class="list-group-item list-group-item-action">
                        <i class="bi bi-box-seam"></i> Manage Orders
                    </a>
                    <a href="{{ route('admin.shop-requests.index') }}" class="list-group-item list-group-item-action">
                        <i class="bi bi-shop"></i> Shop Requests
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Recent Orders</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Order #</th>
                                    <th>Customer</th>
                                    <th>Status</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentOrders as $order)
                                <tr>
                                    <td>{{ $order->order_number }}</td>
                                    <td>{{ $order->user->name }}</td>
                                    <td><span class="badge bg-primary">{{ $order->status }}</span></td>
                                    <td>{{ formatRupiah($order->total_amount) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
