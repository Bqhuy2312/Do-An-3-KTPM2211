<div class="notification-wrapper position-relative ms-auto me-3">
    <!-- Nút thông báo -->
    <button class="btn notification-btn position-relative" type="button" id="notificationDropdown" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="fas fa-bell fa-lg"></i>
        @if(auth()->user()->unreadNotifications->count() > 0)
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                {{ auth()->user()->unreadNotifications->count() }}
                <span class="visually-hidden">unread notifications</span>
            </span>
        @endif
    </button>

    <!-- Dropdown thông báo -->
    <div class="dropdown-menu dropdown-menu-end notification-dropdown p-0" aria-labelledby="notificationDropdown">
        <div class="notification-header p-3 bg-primary text-white d-flex justify-content-between align-items-center">
            <h6 class="mb-0">Thông báo mới</h6>
            @if(auth()->user()->unreadNotifications->count() > 0)
                <form id="mark-all-read" action="{{ route('admin.notifications.markAllRead') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-light">Đánh dấu đã đọc</button>
                </form>
            @endif
        </div>
        
        <div class="notification-list" style="max-height: 400px; overflow-y: auto;">
            @forelse(auth()->user()->unreadNotifications as $notification)
                <a href="{{ $notification->data['url'] }}" class="notification-item dropdown-item d-flex p-3 border-bottom">
                    <div class="flex-shrink-0 me-3">
                        <i class="fas fa-shopping-cart text-primary fa-2x"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="d-flex justify-content-between">
                            <h6 class="mb-1">{{ $notification->data['message'] }}</h6>
                            <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                        </div>
                        <p class="mb-1 text-muted">Khách: {{ $notification->data['customer_name'] }}</p>
                        <small class="text-muted">{{ number_format($notification->data['amount']) }}đ</small>
                    </div>
                </a>
            @empty
                <div class="p-3 text-center text-muted">
                    <i class="fas fa-bell-slash fa-2x mb-2"></i>
                    <p class="mb-0">Không có thông báo mới</p>
                </div>
            @endforelse
        </div>
        
        <div class="notification-footer p-2 text-center border-top">
            <a href="{{ route('admin.notifications.index') }}" class="text-decoration-none">Xem tất cả</a>
        </div>
    </div>
</div>

<style>
    .notification-btn {
        background: transparent;
        border: none;
        color: #6c757d;
        transition: all 0.3s;
    }
    
    .notification-btn:hover {
        color: #0d6efd;
        transform: scale(1.1);
    }
    
    .notification-dropdown {
        width: 350px;
        border: none;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    }
    
    .notification-item {
        transition: background-color 0.2s;
    }
    
    .notification-item:hover {
        background-color: #f8f9fa;
        text-decoration: none;
    }
    
    .notification-item.unread {
        background-color: rgba(13, 110, 253, 0.05);
    }
</style>