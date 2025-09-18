@extends('admin.layouts')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/dashboard.css') }}">
@endpush

@section('content')
<div class="dashboard-container p-4">
    <h4 class="dashboard-title mb-4"><i class="fas fa-chart-pie"></i> Thống kê tổng quan</h4>

    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card card-stat">
                <div class="card-body">
                    <h5><i class="fas fa-shopping-cart"></i> Tổng đơn hàng</h5>
                    <h2>{{ $totalOrders }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-stat">
                <div class="card-body">
                    <h5><i class="fas fa-money-bill-wave"></i> Doanh thu tháng</h5>
                    <h2>{{ number_format($monthlyRevenue) }}đ</h2>
                </div>
            </div>
        </div>
    </div>

    <h4 class="section-title"><i class="fas fa-receipt"></i> Đơn hàng mới nhất</h4>
    <ul class="list-group mb-4">
        @php
            $statusMap = [
                'pending' => 'Đang chờ xử lý',
                'processing' => 'Đã xác nhận',
                'shipped' => 'Đang giao hàng',
                'delivered' => 'Đã hoàn thành',
                'cancelled' => 'Đã hủy',
            ];
        @endphp
        @forelse ($latestOrders as $order)
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <a href="{{ route('orders.show', $order->id) }}" style="text-decoration: none; color: inherit;">
                    Đơn #{{ $order->id }} - {{ $order->user->username ?? 'Khách' }} ({{ number_format($order->total) }}đ)
                </a>
                @foreach($order->items as $item)
                    <p>{{ $item->product->name ?? 'N/A' }}</p>
                @endforeach
                <span class="badge bg-info">{{ $order->payment_method }}</span>
                <p>{{ $order->created_at->format('d-m-Y H:i') }}</p>
                <span class="badge
                    @if($order->status == 'pending') bg-warning
                    @elseif($order->status == 'cancelled') bg-danger
                    @else bg-success
                    @endif
                ">
                    {{ $statusMap[$order->status] }}
                </span>
            </li>
        @empty
            <li class="list-group-item">Chưa có đơn hàng nào.</li>
        @endforelse
    </ul>

    <h4 class="section-title"><i class="fas fa-box"></i> Sản phẩm sắp hết hàng</h4>
    <ul class="list-group mb-4">
        @forelse ($lowStockProducts as $product)
            <li class="list-group-item d-flex justify-content-between">
                <span>{{ $product->name }}</span>
                <span>Còn lại: {{ $product->stock }}</span>
            </li>
        @empty
            <li class="list-group-item">Không có sản phẩm nào sắp hết.</li>
        @endforelse
    </ul>

    <h4 class="section-title"><i class="fas fa-star"></i> Đánh giá mới nhất</h4>
    <ul class="list-group">
        @forelse ($recentReviews as $review)
            <li class="list-group-item">
                <strong>{{ $review->user->username }}</strong> đánh giá
                <strong>{{ $review->product->name }}</strong>:
                {{ $review->rating }}/5 <i class="fas fa-star"></i><br>
                <em>{{ $review->comment }}</em>
            </li>
        @empty
            <li class="list-group-item">Chưa có đánh giá nào.</li>
        @endforelse
    </ul>

    <div class="card mb-4">
        <div class="card-body">
            <h4 class="section-title"><i class="fas fa-chart-line"></i> Doanh thu 7 ngày gần nhất</h4>
            <canvas id="revenueChart" height="100"></canvas>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('revenueChart').getContext('2d');

    const revenueChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($dailyRevenue['labels']) !!},
            datasets: [{
                label: 'Doanh thu (đ)',
                data: {!! json_encode($dailyRevenue['data']) !!},
                backgroundColor: '#FFD600',
                borderColor: '#222',
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return value.toLocaleString();
                        }
                    }
                }
            },
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });
</script>
@endpush