@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/cart.css') }}">
@endpush

@section('content')
<div class="container py-5">
    <h2 class="mb-4">
        <i class="bi bi-cart3"></i> Shopping Cart
    </h2>

    <div class="row">

        <!-- Cart Items -->
        <div class="col-lg-8">
            <div class="card cart-card shadow-sm">
                <div class="card-body">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th width="120">Price</th>
                                <th width="120">Qty</th>
                                <th width="120">Subtotal</th>
                                <th width="60"></th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($cartItems as $item)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="{{ asset($item->product->image) }}" class="product-img me-3">
                                        <div>
                                            <h6 class="mb-1">{{ $item->product->name }}</h6>
                                        </div>
                                    </div>
                                </td>
                                <td>${{ number_format($item->product->price, 2) }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <form action="{{ route('cart.decrease', $item) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button class="btn btn-outline-secondary btn-sm">-</button>
                                        </form>

                                        <span class="mx-3">{{ $item->quantity }}</span>

                                        <form action="{{ route('cart.increase', $item) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button class="btn btn-outline-secondary btn-sm">+</button>
                                        </form>
                                    </div>
                                </td>
                                <td>${{ number_format($item->product->price * $item->quantity, 2) }}</td>
                                <td>
                                    <button class="btn btn-outline-danger btn-sm">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center">
                                    <p class="mb-0">Your cart is empty.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="col-lg-4">

            <div class="card shadow-sm summary-card">

                <div class="card-body">

                    <h4 class="mb-4">
                        Order Summary
                    </h4>

                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal</span>
                        <strong>₹{{ number_format($finalAmount, 2) }}</strong>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span>Shipping</span>
                        <strong>₹0</strong>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span>Discount</span>
                        <strong class="text-success">-₹0</strong>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between mb-4">
                        <h5>Total</h5>
                        <h5>₹{{ number_format($finalAmount, 2) }}</h5>
                    </div>

                    <button class="btn btn-primary w-100 mb-2" onClick="alert('This is the end of my assignment. I hope you like my work. Thank you for giving me the opportunity to show my skills through this assignment.')"><i class="bi bi-credit-card"></i>Proceed to Checkout</button>
                    <a href="{{ url('/') }}" class="btn btn-outline-secondary w-100">Continue Shopping</a>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
