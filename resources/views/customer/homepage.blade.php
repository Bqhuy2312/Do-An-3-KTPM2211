@extends('customer.layouts')

@section('title', 'Trang chủ')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/customer/homepage.css') }}">
@endpush

@section('content')
<div class="container mt-4">

    <div id="homepageCarousel" class="carousel slide mb-4" data-bs-ride="carousel">
        <div class="carousel-inner rounded">
            <div class="carousel-item active">
                <img src="{{ asset('img/banner1.jpg') }}" class="d-block w-100" alt="Banner 1">
            </div>
            <div class="carousel-item">
                <img src="{{ asset('img/banner2.jpg') }}" class="d-block w-100" alt="Banner 2">
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#homepageCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#homepageCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>

    <h4 class="section-title">Sản phẩm mới nhất</h4>
    <div class="row mb-5">
        @foreach ($newProducts as $product)
            <div class="col-md-3 mb-4">
                <div class="card product-card h-100">
                    @if ($product->images->first())
                        <img src="{{ asset($product->images->first()->image_url) }}" class="card-img-top" alt="{{ $product->name }}">
                    @endif
                    <div class="card-body">
                        <h5 class="product-name">{{ $product->name }}</h5>
                        <p class="product-price">{{ number_format($product->price) }}đ</p>
                        <a href="{{ route('customer.products.show', $product->id) }}" class="btn btn-yellow w-100">Xem chi tiết</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <h4 class="section-title">Sản phẩm bán chạy</h4>
    <div class="row">
        @foreach ($bestSellingProducts as $product)
            <div class="col-md-3 mb-4">
                <div class="card product-card h-100">
                    @if ($product->images->first())
                        <img src="{{ asset($product->images->first()->image_url) }}" class="card-img-top" alt="{{ $product->name }}">
                    @endif
                    <div class="card-body">
                        <h5 class="product-name">{{ $product->name }}</h5>
                        <p class="product-price">{{ number_format($product->price) }}đ</p>
                        <a href="{{ route('customer.products.show', $product->id) }}" class="btn btn-yellow w-100">Xem chi tiết</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

</div>
@endsection
