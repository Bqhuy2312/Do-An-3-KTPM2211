@extends('customer.layouts')

@section('title', 'Đăng nhập')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/customer/auth.css') }}">
@endpush

@section('content')
@if ($errors->any())
    <div class="alert alert-danger">
        <ul style="margin:0; padding-left: 20px;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
<div class="container mt-5" style="max-width: 500px; border: 2px solid #ccc; padding: 20px; border-radius: 5px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
    <h3 class="mb-3">Đăng nhập</h3>
    <form method="POST" action="{{ route('customer.auth.login') }}">
        @csrf
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
        </div>
        <div class="mb-3">
            <label>Mật khẩu</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-yellow w-100">Đăng nhập</button>
    </form>
    <div class="mt-3 text-center">
        <p>Chưa có tài khoản?
            <a href="{{ route('customer.auth.register') }}">Đăng ký ngay</a>
        </p>
    </div>
</div>
@endsection
