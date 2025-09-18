@extends('admin.layouts')

@push('style')
    <link rel="stylesheet" href="{{ asset('css/admin/orders/show.css') }}">
@endpush

@section('content')
<div class="container mt-5" style="border: 1px solid #e0e0e0; padding: 20px; border-radius: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
    <h2>Chi tiết đơn hàng</h2>
    <h3>Mã đơn hàng: {{ $order->id }}</h3>

    <p><strong>Khách hàng:</strong> {{ $order->user->full_name ?? $order->user->username }}</p>
    <p><strong>Số điện thoại:</strong> {{ $order->user->phone }}</p>
    <p><strong>Địa chỉ:</strong> {{ $order->shipping_address }}</p>
    <p><strong>Tổng:</strong> {{ number_format($order->total) }}đ</p>
    <p><strong>Phương thức:</strong> {{ $order->payment_method }}</p>

    @php
        $statusMap = [
            'pending' => 'Đang chờ xử lý',
            'processing' => 'Đã xác nhận',
            'shipped' => 'Đang giao hàng',
            'delivered' => 'Đã hoàn thành',
            'cancelled' => 'Đã hủy',
        ];
    @endphp
    <p><strong>Trạng thái:</strong> {{ ucfirst($statusMap[$order->status]) }}</p>

    <div class="d-flex gap-2 mt-3">
        @if(!in_array($order->status, ['cancelled', 'delivered']))
            <form method="POST" action="{{ route('orders.update', $order->id) }}" class="w-25">
                @csrf @method('PUT')
                <button class="btn btn-yellow w-100 h-100">Cập nhật</button>
            </form>

            <form method="POST" action="{{ route('orders.update', $order->id) }}" class="w-25" onsubmit="return confirm('Bạn có chắc muốn hủy đơn hàng này?')">
                @csrf @method('PUT')
                <input type="hidden" name="cancel" value="1">
                <button class="btn btn-danger w-100 h-100">Hủy đơn</button>
            </form>
        @endif
    </div>


    <h4 class="mt-4">Sản phẩm</h4>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Ảnh</th>
                <th>Tên sản phẩm</th>
                <th>Số lượng</th>
                <th>Giá mỗi sản phẩm</th>
                <th>Thành tiền</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
            <tr>
                <td>
                    <img src="{{ asset($item->product->images->first()->image_url ?? 'images/no-image.png') }}"
                        alt="{{ $item->product->name }}"
                        style="width: 60px; height: auto; border-radius: 5px;">
                </td>
                <td>{{ $item->product->name }}</td>
                <td>{{ $item->quantity }}</td>
                <td>{{ number_format($item->price) }}đ</td>
                <td>{{ number_format($item->price * $item->quantity) }}đ</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="btn-group mt-4">
        <a href="{{ route('orders.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Quay lại</a>
    </div>
</div>
@endsection
