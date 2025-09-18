@extends('customer.layouts')

@section('title', 'Danh sách sản phẩm')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/customer/products.css') }}">
@endpush

@section('content')
    <div class="product-page">
        <div class="container">
            <div class="row">
                <div class="col-md-3">
                    <div class="filter-sidebar">
                        <div class="filter-group">
                            <h5 class="filter-title">Danh mục</h5>
                            <ul class="category-list">
                                @foreach($subCategories as $category)
                                <li class="{{ $selectedCategory == $category->id ? 'active' : '' }}">
                                    <a href="{{ request()->fullUrlWithQuery(['category' => $category->id]) }}">
                                        {{ $category->name }}
                                    </a>
                                </li>
                                @endforeach
                                {{-- <li class="{{ !$selectedCategory ? 'active' : '' }}">
                                    <a href="{{ request()->url() }}">Tất cả</a>
                                </li> --}}
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-md-9">
                    <div class="sort-bar mb-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="result-count">{{ $products->total() }} sản phẩm</span>
                            <div class="sort-options">
                                <span class="sort-label">Sắp xếp:</span>
                                <select class="form-select sort-select" onchange="window.location.href = this.value">
                                    <option value="{{ request()->fullUrlWithQuery(['sort' => 'newest']) }}" 
                                        {{ $selectedSort == 'newest' ? 'selected' : '' }}>Mới nhất</option>
                                    <option value="{{ request()->fullUrlWithQuery(['sort' => 'oldest']) }}" 
                                        {{ $selectedSort == 'oldest' ? 'selected' : '' }}>Cũ nhất</option>
                                    <option value="{{ request()->fullUrlWithQuery(['sort' => 'price_high']) }}" 
                                        {{ $selectedSort == 'price_high' ? 'selected' : '' }}>Giá cao đến thấp</option>
                                    <option value="{{ request()->fullUrlWithQuery(['sort' => 'price_low']) }}" 
                                        {{ $selectedSort == 'price_low' ? 'selected' : '' }}>Giá thấp đến cao</option>
                                    <option value="{{ request()->fullUrlWithQuery(['sort' => 'name_asc']) }}" 
                                        {{ $selectedSort == 'name_asc' ? 'selected' : '' }}>Từ A-Z</option>
                                    <option value="{{ request()->fullUrlWithQuery(['sort' => 'name_desc']) }}" 
                                        {{ $selectedSort == 'name_desc' ? 'selected' : '' }}>Từ Z-A</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        @foreach($products as $product)
                        <div class="col-md-4 col-sm-6 mb-4">
                            <div class="product-card">
                                <div class="product-badge">{{ $product->category->name }}</div>
                                <a href="{{ route('customer.products.show', $product->id) }}" class="product-image">
                                    <img src="{{ $product->images->first()->image_url ?? 'https://via.placeholder.com/300x300?text=Product' }}" 
                                         alt="{{ $product->name }}">
                                </a>
                                <div class="product-body">
                                    <h5 class="product-title">
                                        <a href="{{ route('customer.products.show', $product->id) }}">{{ $product->name }}</a>
                                    </h5>
                                    <div class="product-price">
                                        <span class="current-price">{{ number_format($product->price, 0, ',', '.') }}đ</span>
                                    </div>
                                    <div class="product-actions">
                                        <a href="{{ route('customer.products.show', $product->id) }}" class="btn btn-yellow">Xem chi tiết</a> 
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <div class="d-flex justify-content-center mt-4">
                        {{ $products->withQueryString()->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection