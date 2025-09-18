<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Trang web')</title>
    <link rel="stylesheet" href="{{ asset('css/customer/layouts.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @stack('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
</head>
<body>
    <header class="header">
        <div class="main-menu">
            <div class="menu-logo">
                <a href="/" style="text-decoration: none;">
                    {{-- <img src="{{ asset('img/logo3.jpg') }}" alt="Logo" class="logo" style="height: 50px; width: 100;"> --}}
                    <span class="logo-text">TECH STORE</span>
                </a>
            </div>

            <div class="menu-search">
                <form action="{{ route('customer.products.index') }}" method="GET">
                    <input type="text" name="keyword" class="search-box" placeholder="Bạn tìm gì..." value="{{ request('keyword') }}">
                </form>
            </div>

            <div class="menu-right">
                @auth
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-link text-white" style="text-decoration: none;"><i class="fas fa-sign-out-alt"></i> Đăng xuất</button>
                    </form>
                @else
                    <a href="{{ route('customer.auth.login') }}"><i class="fas fa-sign-in-alt"></i> Đăng nhập</a>
                @endauth
                @auth
                    <a href="{{ route('cart.index') }}"><i class="fas fa-shopping-cart"></i></a>
                @else
                    <a href="{{ route('customer.auth.login') }}"><i class="fas fa-shopping-cart"></i></a>
                @endauth
                @auth
                    <a href="{{ route('customer.profile.index') }}"><i class="fas fa-user"></i>{{ Auth::user()->username }}</a>
                @else
                    <a href="{{ route('customer.auth.login') }}"><i class="fas fa-user"></i></a>
                @endauth
            </div>
        </div>

        <nav class="sub-menu">
            <div class="sub-menu-container">
                    <a href="/">Trang chủ</a>
                @foreach($menuParents as $cat)
                    <a href="{{ route('customer.products.index', ['category' => $cat->id]) }}"
                    class="{{ request('category') == $cat->id ? 'active' : '' }}">
                        {{ $cat->name }}
                    </a>
                @endforeach
            </div>
        </nav>
    </header>

    <main class="content">
        @yield('content')
    </main>

    <footer class="footer">
        <div class="container footer-container">
            <div class="footer-col">
                <h5>Về chúng tôi</h5>
                <p>© 2025 TechStore. All rights reserved.</p>
                <p>Địa chỉ: Số 1, Đường ABC, Phường XYZ, TP. Cần Thơ</p>
                <p>Email: contact@techstore.vn</p>
            </div>

            <div class="footer-col">
                <h5>Liên kết</h5>
                <ul>
                    <li><a href="/">Trang chủ</a></li>
                    <li><a href="{{ route('customer.products.index') }}">Sản phẩm</a></li>
                    <li><a href="{{ route('customer.auth.login') }}">Tài khoản</a></li>
                    <li><a href="{{ route('cart.index') }}">Giỏ hàng</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h5>Kết nối với chúng tôi</h5>
                <div class="footer-social">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-tiktok"></i></a>
                </div>
            </div>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>