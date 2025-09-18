@extends('customer.layouts')
@section('title', 'Giỏ hàng')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/customer/cart.css') }}">
@endpush

@section('content')
<div class="cart-container">
    @if(session('success'))
        <div class="alert alert-success">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif

    <h1 class="cart-title">
        <i class="fas fa-shopping-cart me-2"></i>Giỏ hàng của bạn
    </h1>
    
    @if(session('cart') && count(session('cart')) > 0)
    <div class="cart-wrapper">
        <div class="cart-items">
            @foreach($cart as $item)
            <div class="cart-item">
                <div class="product-image">
                    <img src="{{ asset($item['image'] ?? 'images/no-image.png') }}" alt="{{ $item['name'] }}">
                </div>
                <div class="product-details">
                    <h3 class="product-name">{{ $item['name'] }}</h3>
                    <div class="product-price">{{ number_format($item['price']) }}đ</div>
                </div>
                <div class="product-quantity">
                    <form method="POST" action="{{ route('cart.update') }}" style="display:inline-flex;">
                        @csrf
                        <button type="button" class="quantity-btn minus">-</button>
                        <input type="number" name="quantities[{{ $item['id'] }}]" 
                               value="{{ $item['quantity'] }}" min="1" class="quantity-input">
                        <button type="button" class="quantity-btn plus">+</button>
                        <button type="submit" class="btn btn-sm btn-dark ms-2">Cập nhật</button>
                    </form>
                    {{-- <form method="POST" action="{{ route('cart.update') }}" style="display:inline-flex;">
                        @csrf
                        <input type="number" name="quantities[{{ $item['id'] }}]" value="{{ $item['quantity'] }}" min="1" style="width:60px; text-align:center;">
                        <button type="submit" class="btn btn-sm btn-dark ms-2">Cập nhật</button>
                    </form> --}}
                </div>
                <div class="product-total">{{ number_format($item['price'] * $item['quantity']) }}đ</div>
                <div class="product-remove">
                    <form action="{{ route('cart.remove') }}" method="POST">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $item['id'] }}">
                        <button type="submit" class="remove-btn">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
        
        <div class="cart-summary">
            <div class="summary-card">
                <h3>Tổng đơn hàng</h3>
                <div class="summary-row">
                    <span>Tạm tính:</span>
                    <span>{{ number_format($item['price'] * $item['quantity']) }}đ</span>
                </div>
                <div class="summary-row total">
                    <span>Tổng cộng:</span>
                    <span>{{ number_format($item['price'] * $item['quantity']) }}đ</span>
                </div>
                <a href="{{ route('checkout.index') }}" class="checkout-btn">
                    Tiến hành thanh toán <i class="fas fa-arrow-right ms-2"></i>
                </a>
                <a href="{{ route('customer.products.index') }}" class="continue-shopping">
                    <i class="fas fa-chevron-left me-2"></i> Tiếp tục mua sắm
                </a>
            </div>
        </div>
    </div>
    @else
    <div class="empty-cart">
        <div class="empty-icon">
            <i class="fas fa-shopping-cart"></i>
        </div>
        <h3>Giỏ hàng của bạn đang trống</h3>
        <p>Hãy khám phá cửa hàng và thêm sản phẩm vào giỏ hàng!</p>
        <a href="{{ route('customer.products.index') }}" class="btn btn-primary">
            <i class="fas fa-store me-2"></i> Mua sắm ngay
        </a>
    </div>
    @endif
</div>
@endsection
@push('scripts')
<script>
    document.querySelectorAll('.quantity-btn').forEach(button => {
        button.addEventListener('click', function() {
            const input = this.parentElement.querySelector('.quantity-input');
            if (this.classList.contains('minus')) {
                if (parseInt(input.value) > 1) {
                    input.value = parseInt(input.value) - 1;
                }
            } else {
                input.value = parseInt(input.value) + 1;
            }
        });
    });
</script>
@endpush