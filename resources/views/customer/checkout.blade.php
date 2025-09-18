@extends('customer.layouts')
@section('title', 'Thanh toán')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/customer/checkout.css') }}">
@endpush

@section('content')
<div class="container mt-4">
    <h3>Thanh toán</h3>

    <table class="table">
        <thead>
            <tr>
                <th>Ảnh</th>
                <th>Sản phẩm</th>
                <th>Số lượng</th>
                <th>Giá</th>
            </tr>
        </thead>
        <tbody>
            @php $total = 0; @endphp
            @foreach($cart as $item)
                @php $total += $item['price'] * $item['quantity']; @endphp
                <tr>
                    <td>
                        <img src="{{ asset($item['image'] ?? 'images/no-image.png') }}" alt="{{ $item['name'] }}" class="img-fluid" style="width: 100px; height: auto;">
                    </td>
                    <td>{{ $item['name'] }}</td>
                    <td>{{ $item['quantity'] }}</td>
                    <td>{{ number_format($item['price'] * $item['quantity']) }}đ</td>
                </tr>
            @endforeach
            <tr>
                <td colspan="2" class="text-end"><strong>Tổng cộng</strong></td>
                <td><strong>{{ number_format($total) }}đ</strong></td>
            </tr>
        </tbody>
    </table>

    <form method="POST" action="{{ route('checkout.process') }}">
        @csrf
        <!-- Bảng thông tin người dùng -->
        <div class="user-info-section mt-5">
            <h4 class="mb-4"><i class="fas fa-user-circle me-2"></i>Thông tin giao hàng</h4>
            
            <div class="card shadow-sm">
                <div class="card-body">
                    <table class="table user-info-table">
                        <tbody>
                            <tr>
                                <th width="30%">Họ tên</th>
                                <td>{{ $user->username ?? 'Chưa cập nhật' }}</td>
                            </tr>
                            <tr>
                                <th>Số điện thoại</th>
                                <td>{{ $user->phone ?? 'Chưa cập nhật' }}</td>
                            </tr>
                            <tr>
                                <th>Địa chỉ</th>
                                <td>
                                    <textarea name="shipping_address" class="form-control" rows="2" required>{{ old('shipping_address', $user->address ?? '') }}</textarea>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <br>

        <h5 class="mb-3">Phương thức thanh toán:</h5>
        <input type="hidden" name="total_amount" value="{{ $total }}">
        <div class="row g-3">
            <div class="col-md-4">
                <div class="form-check border p-3 rounded bg-light h-100">
                    <input class="form-check-input" type="radio" name="payment_method" value="cod" id="cod" checked>
                    <label class="form-check-label" for="cod">
                        <img src="{{ asset('img/payments/cod.png') }}" style="height: 30px;" alt="COD"> <br>
                        Thanh toán khi nhận hàng (COD)
                    </label>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-check border p-3 rounded bg-light h-100">
                    <input class="form-check-input" type="radio" name="payment_method" value="banking" id="banking">
                    <label class="form-check-label" for="banking">
                        <img src="{{ asset('img/payments/bank.png') }}" style="height: 30px;" alt="Bank"> <br>
                        Chuyển khoản ngân hàng
                    </label>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-check border p-3 rounded bg-light h-100">
                    <input class="form-check-input" type="radio" name="payment_method" value="momo" id="momo">
                    <label class="form-check-label" for="momo">
                        <img src="{{ asset('img/payments/momo.png') }}" style="height: 30px;" alt="MoMo"> <br>
                        Ví MoMo
                    </label>
                </div>
            </div>
        </div>

        <button class="btn btn-yellow w-100">Xác nhận đặt hàng</button>
    </form>
</div>
@endsection
