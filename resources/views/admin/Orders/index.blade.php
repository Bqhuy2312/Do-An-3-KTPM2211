@extends('admin.layouts')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/orders/index.css') }}">
@endpush

@section('content')
<div class="container mt-5">
    <h2>Danh sách đơn hàng</h2>

    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('orders.index') }}" class="row g-3">
                <div class="row g-3">
                    <div class="col-md-3">
                        <input type="text" name="phone_number" class="form-control" value="{{ request('phone_number') }}" placeholder="Số điện thoại khách hàng">
                    </div>
                    <div class="col-md-3">
                        <select name="payment_method" class="form-select">
                            <option value="">Tất cả phương thức</option>
                            <option value="cod" {{ request('payment_method') == 'cod' ? 'selected' : '' }}>COD</option>
                            <option value="banking" {{ request('payment_method') == 'banking' ? 'selected' : '' }}>Chuyển khoản</option>
                            <option value="momo" {{ request('payment_method') == 'momo' ? 'selected' : '' }}>MoMo</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="status" class="form-select">
                            <option value="">Tất cả trạng thái</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Đang chờ</option>
                            <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Đã xác nhận</option>
                            <option value="shipped" {{ request('status') == 'shipped' ? 'selected' : '' }}>Đang giao</option>
                            <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Hoàn thành</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}" placeholder="Đến ngày">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">Lọc</button>
                    </div>
                    <div class="col-md-2">
                        <a href="{{ route('orders.index') }}" class="btn btn-secondary w-100">Xóa lọc</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <table class="table table-bordered table-orders">
        <thead>
            <tr>
                <th>ID</th>
                <th>Khách hàng</th>
                <th>Tổng tiền</th>
                <th>Trạng thái</th>
                {{-- <th>Thanh toán</th> --}}
                <th>Hành động</th>
            </tr>
        </thead>
        @php
            $statusMap = [
                'pending' => 'Đang chờ xử lý',
                'processing' => 'Đã xác nhận',
                'shipped' => 'Đang giao hàng',
                'delivered' => 'Đã hoàn thành',
                'cancelled' => 'Đã hủy',
            ];
        @endphp
        <tbody>
            @foreach($orders as $order)
            <tr>
                <td>{{ $order->id }}</td>
                <td>{{ $order->user->full_name ?? $order->user->username }}</td>
                <td>{{ number_format($order->total) }}đ</td>
                <td>{{ $statusMap[$order->status] }}</td>
                {{-- <td>{{ $order->payment_status }}</td> --}}
                <td>
                    <a href="{{ route('orders.show', $order->id) }}" class="btn btn-primary btn-sm"><i class="fas fa-eye"></i></a>
                    <form method="POST" action="{{ route('orders.destroy', $order->id) }}" style="display:inline;">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Xoá đơn hàng?')"><i class="fas fa-trash-alt"></i></button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="pagination">
        {{ $orders->links() }}
    </div>
</div>
@endsection
