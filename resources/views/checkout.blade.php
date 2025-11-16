@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="container">
    <h2 class="mb-4">Checkout</h2>

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Shipping Information</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('orders.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="text" class="form-control @error('phone') is-invalid @enderror" 
                                   id="phone" name="phone" value="{{ old('phone', auth()->user()->phone) }}" required>
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="shipping_address" class="form-label">Shipping Address</label>
                            <textarea class="form-control @error('shipping_address') is-invalid @enderror" 
                                      id="shipping_address" name="shipping_address" rows="3" required>{{ old('shipping_address', auth()->user()->address) }}</textarea>
                            @error('shipping_address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Payment Method</label>
                            
                            <!-- Cash on Delivery (COD) - Only if available -->
                            @if($codAvailable)
                            <div class="alert alert-success mb-3">
                                <i class="bi bi-check-circle-fill"></i> 
                                <strong>Cash on Delivery Available!</strong>
                                <p class="mb-0 small">You're close to the shop. Pay when you receive your order.</p>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="payment_method" 
                                       id="cod" value="cod" checked>
                                <label class="form-check-label" for="cod">
                                    <i class="bi bi-cash-coin"></i> <strong>Cash on Delivery (COD)</strong>
                                    <br>
                                    <small class="text-muted">Pay with cash when your order arrives</small>
                                </label>
                            </div>
                            <hr>
                            @endif
                            
                            <!-- Other Payment Methods -->
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" 
                                       id="debit_card" value="debit_card" {{ !$codAvailable ? 'checked' : '' }}>
                                <label class="form-check-label" for="debit_card">
                                    <i class="bi bi-credit-card"></i> Debit Card
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" 
                                       id="credit_card" value="credit_card">
                                <label class="form-check-label" for="credit_card">
                                    <i class="bi bi-credit-card-2-front"></i> Credit Card
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" 
                                       id="digital_wallet" value="digital_wallet">
                                <label class="form-check-label" for="digital_wallet">
                                    <i class="bi bi-wallet2"></i> Digital Wallet
                                </label>
                            </div>
                            
                            <!-- COD Not Available Message -->
                            @if(!$codAvailable)
                            <div class="alert alert-info mt-3">
                                <i class="bi bi-info-circle"></i> 
                                <small>
                                    <strong>Cash on Delivery not available</strong><br>
                                    COD is only available if you're in the same city as the shop.
                                    @if($shopsInCart->isNotEmpty())
                                        <br>Shop locations: 
                                        @foreach($shopsInCart as $shop)
                                            <span class="badge bg-secondary">{{ $shop->location ?? 'Not specified' }}</span>
                                        @endforeach
                                    @endif
                                </small>
                            </div>
                            @endif
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg w-100">
                            <i class="bi bi-check-circle"></i> Place Order
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Order Summary</h5>
                </div>
                <div class="card-body">
                    @foreach($cartItems as $item)
                    <div class="d-flex justify-content-between mb-2">
                        <span>{{ $item->product->name }} x{{ $item->quantity }}</span>
                        <span>{{ formatRupiah($item->product->price * $item->quantity) }}</span>
                    </div>
                    @endforeach
                    <hr>
                    <div class="d-flex justify-content-between">
                        <strong>Total:</strong>
                        <strong class="text-primary">{{ formatRupiah($total) }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
