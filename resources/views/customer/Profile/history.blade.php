@extends('customer.layouts')

@section('title', 'Lịch sử mua hàng')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/customer/order-history.css') }}">
@endpush

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <div class="avatar mb-3">
                        <i class="fas fa-user-circle fa-5x text-secondary"></i>
                    </div>
                    <h5>{{ Auth::user()->full_name ?? Auth::user()->username }}</h5>
                    <p class="text-muted">{{ Auth::user()->email }}</p>
                </div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item {{ request()->routeIs('customer.profile.index') ? 'active' : '' }}">
                        <a href="{{ route('customer.profile.index') }}" class="text-dark">
                            <i class="fas fa-user me-2"></i> Thông tin cá nhân
                        </a>
                    </li>
                    <li class="list-group-item active">
                        <a href="{{ route('customer.profile.history') }}" class="text-dark">
                            <i class="fas fa-history me-2"></i> Lịch sử đơn hàng
                        </a>
                    </li>
                    <li class="list-group-item">
                        <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="text-dark">
                            <i class="fas fa-sign-out-alt me-2"></i> Đăng xuất
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                    </li>
                </ul>
            </div>
        </div>
        <div class="col-md-9">
            <h3 class="mb-4">Lịch sử đơn hàng</h3>
            @php
                $statusMap = [
                    'pending' => 'Đang chờ xử lý',
                    'processing' => 'Đã xác nhận',
                    'shipped' => 'Đang giao hàng',
                    'delivered' => 'Đã hoàn thành',
                    'cancelled' => 'Đã hủy',
                ];
            @endphp
            @forelse($orders as $order)
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between">
                        <span>Đơn hàng #{{ $order->id }} - {{ $order->created_at->format('d/m/Y H:i') }}</span>
                        <span class="badge bg-secondary">{{ ucfirst($statusMap[$order->status] ?? $order->status) }}</span>
                        @if(!in_array($order->status, ['delivered', 'cancelled']))
                            <form action="{{ route('customer.profile.orders.cancel', $order->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('POST')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Bạn có chắc chắn muốn hủy đơn hàng này?')">
                                    Hủy đơn hàng
                                </button>
                            </form>
                        @endif
                    </div>
                    <div class="card-body">
                        <table class="table table-sm align-middle">
                            <thead>
                                <tr>
                                    <th>Ảnh</th>
                                    <th>Sản phẩm</th>
                                    <th>Số lượng</th>
                                    <th>Giá</th>
                                    <th>Tổng</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $item)
                                <tr>
                                    <td>
                                        <img src="{{ asset($item->product->images->first()->image_url ?? 'images/no-image.png') }}" 
                                            alt="{{ $item->product->name }}" style="width: 60px;">
                                    </td>
                                    <td>
                                        <a href="{{ route('customer.products.show', $item->product->id) }}" style="text-decoration: none; color: inherit;">
                                            {{ $item->product->name }}
                                        </a>
                                    </td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>{{ number_format($item->price) }}đ</td>
                                    <td>{{ number_format($item->price * $item->quantity) }}đ</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="text-end fw-bold">Tổng cộng: {{ number_format($order->total) }}đ</div>
                    </div>
                </div>
            @empty
                <div class="alert alert-info">Bạn chưa có đơn hàng nào.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
