@extends('customer.layouts')

@section('title', 'Đăng ký')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/customer/auth.css') }}">
@endpush

@section('content')
<div class="container mt-5" style="max-width: 500px; border: 2px solid #ccc; padding: 20px; border-radius: 5px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
    <h3 class="mb-3">Tạo tài khoản</h3>
    <form method="POST" action="{{ route('customer.auth.register') }}">
        @csrf
        {{-- <div class="mb-3">
            <label>Họ tên</label>
            <input type="text" name="full_name" class="form-control" required value="{{ old('full_name') }}">
        </div> --}}
        <div class="mb-3">
            <label>Tên đăng nhập</label>
            <input type="text" name="username" class="form-control" required value="{{ old('username') }}">
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required value="{{ old('email') }}">
        </div>
        <div class="mb-3">
            <label>Số điện thoại</label>
            <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
        </div>
        <div class="mb-3">
            <label>Địa chỉ</label>
            <input type="text" name="address" class="form-control" value="{{ old('address') }}">
        </div>
        <div class="mb-3">
            <label>Mật khẩu</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Nhập lại mật khẩu</label>
            <input type="password" name="password_confirmation" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-yellow w-100">Đăng ký</button>
    </form>
    <div class="mt-3 text-center">
        <p>Đã có tài khoản?
            <a href="{{ route('customer.auth.login') }}">Đăng nhập</a>
        </p>
    </div>
</div>
@endsection
