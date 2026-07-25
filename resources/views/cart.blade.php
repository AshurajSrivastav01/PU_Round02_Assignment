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
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="https://picsum.photos/100?3" class="product-img me-3">
                                        <div>
                                            <h6 class="mb-1">Bluetooth Speaker</h6>
                                            <small class="text-muted">
                                                SKU: BS555
                                            </small>
                                        </div>
                                    </div>
                                </td>
                                <td>$75</td>
                                <td>
                                    <input type="number" class="form-control qty-input" value="1" min="1">
                                </td>
                                <td>$75</td>
                                <td>
                                    <button class="btn btn-outline-danger btn-sm">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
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
                        <strong>$373</strong>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span>Shipping</span>
                        <strong>$10</strong>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span>Discount</span>
                        <strong class="text-success">-$20</strong>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between mb-4">
                        <h5>Total</h5>
                        <h5>$363</h5>
                    </div>

                    <button class="btn btn-primary w-100 mb-2"><i class="bi bi-credit-card"></i>Proceed to Checkout</button>
                    <a href="#" class="btn btn-outline-secondary w-100">Continue Shopping</a>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
