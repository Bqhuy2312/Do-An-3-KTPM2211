@extends('customer.layouts')

@section('title', 'Thanh toán ngân hàng')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/customer/banking.css') }}">
@endpush

@section('content')
<div class="container mt-5">
    <div class="bg-light p-4 rounded shadow">
        <h4 class="text-center text-dark mb-4"><i class="fas fa-bank"></i> Chuyển khoản ngân hàng</h4>

        <p class="mb-2">Vui lòng chuyển khoản theo thông tin sau:</p>

        <ul class="list-group mb-3">
            <li class="list-group-item"><strong>Ngân hàng:</strong> Vietcombank</li>
            <li class="list-group-item"><strong>Số tài khoản:</strong> 0123 456 789</li>
            <li class="list-group-item"><strong>Chủ tài khoản:</strong> CÔNG TY TNHH DOAN3</li>
            <li class="list-group-item">
                <strong>Nội dung chuyển khoản:</strong>
                <code>Thanh toan don hang #{{ session('last_order_id') }}</code>
            </li>
            <li class="list-group-item">
                <strong>Số tiền:</strong>
                {{ number_format(\App\Models\Order::find(session('last_order_id'))->total ?? 0) }}đ
            </li>
        </ul>

        <div class="text-center mt-4">
            <a href="{{ route('customer.profile.history') }}" class="btn btn-yellow">
                Tôi đã chuyển khoản
            </a>
        </div>
    </div>
</div>
@endsection
