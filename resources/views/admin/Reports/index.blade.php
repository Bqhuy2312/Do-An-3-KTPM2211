@extends('admin.layouts')

@section('content')
<div class="container">
    <h2>Báo cáo thống kê sản phẩm</h2>

    {{-- Tổng quan --}}
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <h5 class="card-title">Tổng số sản phẩm</h5>
                    <p class="card-text fs-4">{{ $totalProducts }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <h5 class="card-title">Tổng số sản phẩm đã bán</h5>
                    <p class="card-text fs-4">{{ $totalSold }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Top sản phẩm bán chạy --}}
    <h4>Top 5 sản phẩm bán chạy</h4>
    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>Tên sản phẩm</th>
                <th>Đã bán</th>
                <th>Giá</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($topSelling as $product)
                <tr>
                    <td>{{ $product['name'] }}</td>
                    <td>{{ $product['sold_count'] }}</td>
                    <td>{{ number_format($product['price'] ?? 0) }} đ</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Biểu đồ tỉ lệ --}}
    <h4 class="mt-4">Biểu đồ tỉ lệ sản phẩm bán ra</h4>
    <div style="max-width: 300px; margin: auto;">
        <canvas id="pieChart"></canvas>
    </div>

    {{-- Biểu đồ doanh thu 30 ngày gần nhất --}}
    <div class="card mb-4">
        <div class="card-body">
            <h4 class="section-title">Doanh thu 30 ngày gần nhất</h4>
            <canvas id="revenueChart" height="100"></canvas>
        </div>
    </div>
@endsection

{{-- Scripts --}}
@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const pieLabels = {!! json_encode(array_column($topSelling, 'name')) !!};
        const pieData = {!! json_encode(array_column($topSelling, 'sold_count')) !!};

        new Chart(document.getElementById('pieChart'), {
            type: 'pie',
            data: {
                labels: pieLabels,
                datasets: [{
                    label: 'Số lượng đã bán',
                    data: pieData,
                    backgroundColor: ['#ff6384', '#36a2eb', '#ffcd56', '#4bc0c0', '#9966ff'],
                    hoverOffset: 10
                }]
            }
        });

        const ctx2 = document.getElementById('revenueChart').getContext('2d');
        const revenueChart = new Chart(ctx2, {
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
