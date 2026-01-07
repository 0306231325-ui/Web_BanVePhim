<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Movie App')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- SWIPER CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <!-- LINK ĐẾN FILE CSS RIÊNG -->
   <link href="{{ asset('css/layout.css') }}" rel="stylesheet">
@yield('styles')
@stack('styles')

</head>
<body>
<!-- HEADER ĐEN CHỮ CAM -->
<header class="main-header py-3 bg-black">
    <div class="container">
        <nav class="navbar navbar-expand-lg navbar-dark">
            <!-- LOGO -->
            <a class="navbar-brand d-flex align-items-center" href="/">
                <img src="{{ asset('images/logo.jpeg') }}" alt="Movie App Logo" height="45" class="me-2 rounded">
                <span style="color: orange; font-weight: bold; font-size: 24px;">Phú Mô Vi</span>
            </a>

            <!-- NÚT HAMBURGER (hiện khi lên mobile) -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar"
                aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- MENU -->
            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link text-warning" href="/">Trang Chủ</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-warning" href="/movies">Danh Sách Phim</a>
                    </li>

                    <!-- GÓC ĐIỆN ẢNH DROPDOWN -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-warning" href="#" id="dropdownGocDienAnh"
                           role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Góc Điện Ảnh
                        </a>
                        <ul class="dropdown-menu bg-dark">
                            <li><a class="dropdown-item text-warning" href="/the-loai">Thể Loại Phim</a></li>
                            <li><a class="dropdown-item text-warning" href="/dienvien">Diễn Viên</a></li>
                            <li><a class="dropdown-item text-warning" href="/dao-dien">Đạo Diễn</a></li>
                            <li><a class="dropdown-item text-warning" href="/tin-tuc">Tin Tức</a></li>
                        </ul>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link text-warning" href="/about">Giới Thiệu</a>
                    </li>
                </ul>

                <!-- USER MENU -->
                <div class="d-flex align-items-center gap-2">
                    <button class="btn btn-outline-light btn-sm me-2">Tìm kiếm</button>

                    @if(session('user'))
                        <span class="text-warning fw-bold">{{ session('user')->HoTen }}</span>
                    @else
                        @php $khachHang = session('khachhang'); @endphp
                        @if ($khachHang)
                            <div class="dropdown">
                                <button class="btn btn-light dropdown-toggle" type="button"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    {{ $khachHang->HoTen }}
                                </button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="{{ route('profile.show') }}">Thông tin cá nhân</a></li>
                                    <li>
                                        <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                                            @csrf
                                            <button class="dropdown-item text-danger" type="submit">Đăng xuất</button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-light btn-sm">Đăng nhập</a>
                        @endif
                    @endif
                </div>
            </div>
        </nav>
    </div>
</header>


    <!-- MAIN CONTENT -->
    <main class="main-content">
        <div class="container py-4">
            {{-- NỘI DUNG RIÊNG CỦA TỪNG TRANG --}}
            @yield('content')
        </div>
    </main>

    <!-- FOOTER ĐEN CHỮ CAM - ĐẦY ĐỦ NỘI DUNG -->
    <footer class="main-footer py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <div class="d-flex align-items-center">
                        <img src="{{ asset('images/logo.jpeg') }}" 
                             alt="Movie App Logo" 
                             height="30"
                             class="me-2 rounded">
                        <h5 class="fw-bold mb-0" style="color: #ff7b00;">MOVIE APP</h5>
                    </div>
                    <p class="mb-2 mt-2" style="color: #ff7b00;">Nền tảng xem phim trực tuyến hàng đầu</p>
                    <p class="mb-0" style="color: #ff7b00;">Vul53290@gmail.com</p>
                </div>
                <div class="col-md-3">
                    <h6 class="fw-bold" style="color: #ff7b00;">LIÊN KẾT</h6>
                    <ul class="list-unstyled">
                        <li><a href="/" class="header-link">Trang chủ</a></li>
                        <li><a href="/movies" class="header-link">Phim</a></li>
                        <li><a href="/about" class="header-link">Giới thiệu</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h6 class="fw-bold" style="color: #ff7b00;">HỖ TRỢ</h6>
                    <ul class="list-unstyled">
                        <li><a href="/help" class="header-link">Trợ giúp</a></li>
                        <li><a href="/privacy" class="header-link">Bảo mật</a></li>
                        <li><a href="/terms" class="header-link">Điều khoản</a></li>
                    </ul>
                </div>
            </div>
            <hr class="my-3" style="border-color: rgba(255, 123, 0, 0.3);">
            <div class="text-center">
                <p class="mb-0" style="color: #ff7b00;">&copy; 2024 Movie App. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="{{ asset('js/carousel.js') }}"></script>
    @yield('scripts')
    @stack('scripts')
</body>
</html>