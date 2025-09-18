@extends('customer.layouts')

@section('title', 'Thông tin cá nhân')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/customer/profile.css') }}">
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
                    <h5>{{ $user->full_name ?? $user->username }}</h5>
                    <p class="text-muted">{{ $user->email }}</p>
                </div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item active">
                        <a href="{{ route('customer.profile.index') }}" class="text-dark">
                            <i class="fas fa-user me-2"></i> Thông tin cá nhân
                        </a>
                    </li>
                    <li class="list-group-item {{ request()->routeIs('customer.profile.history') ? 'active' : '' }}">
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
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Thông tin cá nhân</h4>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('customer.profile.update') }}">
                        @csrf
                        @method('PUT')
                        
                        <div class="row mb-3">
                            {{-- <div class="col-md-6">
                                <label class="form-label">Họ và tên</label>
                                <input type="text" name="full_name" class="form-control" 
                                       value="{{ old('full_name', $user->full_name) }}" required>
                            </div> --}}
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" value="{{ $user->email }}" disabled>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Số điện thoại</label>
                                <input type="text" name="phone" class="form-control" 
                                       value="{{ old('phone', $user->phone) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Địa chỉ</label>
                                <input type="text" name="address" class="form-control" 
                                       value="{{ old('address', $user->address) }}">
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-yellow">
                            <i class="fas fa-save me-1"></i> Cập nhật thông tin
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection