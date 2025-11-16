@extends('layouts.app')

@section('title', 'My Orders')

@section('content')
<div class="container">
    <h2 class="mb-4">My Orders</h2>

    @forelse($orders as $order)
    <div class="card mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div>
                <strong>Order #{{ $order->order_number }}</strong>
                <span class="badge bg-{{ $order->status == 'delivered' ? 'success' : ($order->status == 'cancelled' ? 'danger' : 'primary') }}">
                    {{ ucfirst($order->status) }}
                </span>
            </div>
            <small class="text-muted">{{ $order->created_at->format('M d, Y') }}</small>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-8">
                    <h6>Items:</h6>
                    @foreach($order->orderItems as $item)
                    <div class="d-flex justify-content-between mb-2">
                        <span>{{ $item->product->name }} x{{ $item->quantity }}</span>
                        <span>{{ formatRupiah($item->price * $item->quantity) }}</span>
                    </div>
                    @endforeach
                </div>
                <div class="col-md-4">
                    <h6>Shipping Address:</h6>
                    <p class="mb-2">{{ $order->shipping_address }}</p>
                    <p class="mb-2"><strong>Phone:</strong> {{ $order->phone }}</p>
                    <p class="mb-2"><strong>Payment:</strong> {{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}</p>
                </div>
            </div>
            <hr>
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Total: <span class="text-primary">{{ formatRupiah($order->total_amount) }}</span></h5>
                <div>
                    <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-outline-primary">View Details</a>
                    <a href="{{ route('orders.invoice', $order) }}" class="btn btn-sm btn-outline-success">
                        <i class="bi bi-file-pdf"></i> Download Invoice
                    </a>
                    @if($order->status == 'pending')
                        <form action="{{ route('orders.cancel', $order) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-danger" 
                                    onclick="return confirm('Are you sure you want to cancel this order?')">
                                Cancel Order
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="alert alert-info">
        You haven't placed any orders yet. <a href="{{ route('products.index') }}">Start shopping</a>
    </div>
    @endforelse
</div>
@endsection
