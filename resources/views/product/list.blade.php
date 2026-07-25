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
        <!-- Product -->
        <div class="col-lg-3 col-md-6">
            <div class="card product-card shadow-sm">
                <img src="{{ asset('assets/img/image.png') }}" class="product-img">
                <div class="card-body">

                    <h5>Wireless Headphone</h5>
                    <p class="text-muted small">High quality wireless headphone with noise cancellation.</p>
                    <div class="rating mb-2">★★★★★</div>

                    <div class="d-flex justify-content-between align-items-center">
                        <span class="price">$120</span>
                        <button class="btn btn-primary btn-sm">
                            <i class="bi bi-cart-plus"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <a href="{{ url('cart') }}" class="btn btn-primary d-flex align-items-center justify-content-center rounded-circle position-fixed top-0 end-0 m-4 shadow" style="width:60px; height:60px; z-index:1050;">
        <i class="bi bi-cart3 fs-4"></i>
        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
            3
        </span>
    </a>
</div>

@endsection
