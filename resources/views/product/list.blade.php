@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/product-list.css') }}">
@endpush

@section('content')

<div class="container py-5">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-md-6">
            <h2>Product List</h2>
        </div>
    </div>

    <!-- Product Container -->
    <div class="row g-4">
        @forelse($products as $product)
            <!-- Product -->
            <div class="col-lg-3 col-md-6">
                <div class="card product-card shadow-sm">
                    <img src="{{ asset($product->image) }}" class="product-img">
                    <div class="card-body">

                        <h5>{{ $product->name }}</h5>
                        <p class="text-muted small">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
                        <div class="rating mb-2">★★★★★</div>

                        <div class="d-flex justify-content-between align-items-center">
                            <span class="price">₹{{ number_format($product->price, 2) }}</span>
                            @if($cart && $cart->hasProduct($product->id))
                                <button class="btn btn-success" disabled>
                                    Added in Cart
                                </button>
                            @else
                                <form action="{{ route('cart.add', $product) }}" method="POST">
                                    @csrf
                                    <button class="btn btn-primary">
                                        Add to Cart
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <p class="text-center">No products available.</p>
            </div>
        @endforelse
    </div>

    <a href="{{ url('cart') }}" class="btn btn-primary d-flex align-items-center justify-content-center rounded-circle position-fixed top-0 end-0 m-4 shadow" style="width:60px; height:60px; z-index:1050;">
        <i class="bi bi-cart3 fs-4"></i>
        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
            {{ $cartItemCount }}
        </span>
    </a>
</div>

@endsection
