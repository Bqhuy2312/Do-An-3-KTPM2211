@extends('customer.layouts')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/customer/checkout.css') }}">
@endpush

@section('title', 'Thanh toán MoMo')

@section('content')
<div class="container mt-5 text-center">
    <h4>🟣 Thanh toán MoMo</h4>
    <p>Quét mã QR MoMo bên dưới để thanh toán đơn hàng.</p>
    <img src="{{ asset('img/payments/momo_qr.jpg') }}" style="height: 300px;" alt="QR MoMo">
    <br><br>
    <a href="{{ route('customer.profile.history') }}" class="btn btn-yellow mt-3">Tôi đã thanh toán</a>
</div>
@endsection