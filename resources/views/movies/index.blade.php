@extends('layouts.app')

@section('title', 'Danh Sách Phim')

@push('styles')
<link href="{{ asset('css/movies.css') }}" rel="stylesheet">
@endpush

@section('content')
@php
    $defaultPoster = asset('images/default-poster.jpg');
    // Phân loại phim theo trạng thái
    $phimDangChieu = $phims->filter(function($phim) {
        return $phim->TrangThai == 'DangChieu';
    });
    $phimSapChieu = $phims->filter(function($phim) {
        return $phim->TrangThai == 'SapChieu';
    });
    $phimNgungChieu = $phims->filter(function($phim) {
        return $phim->TrangThai == 'NgungChieu';
    });
@endphp

<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="text-dark fw-bold"> Danh Sách Phim</h1>
                <p class="text-muted">Khám phá bộ sưu tập phim đa dạng của chúng tôi</p>
            </div>
        </div>
    </div>
</div>

<!-- BỘ LỌC VÀ TÌM KIẾM -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card filter-card border-0 shadow-sm">
            <div class="card-body">
                <form action="{{ route('phim.index') }}" method="GET" class="row g-3">
                    <div class="col-md-4">
                        <input type="text" 
                               name="search" 
                               class="form-control" 
                               placeholder="Tìm kiếm tên phim..."
                               value="{{ request('search') }}">
                    </div>
                    <div class="col-md-3">
                        <select name="theloai" class="form-select">
                            <option value="">Tất cả thể loại</option>
                            @foreach($theLoais as $theLoai)
                            <option value="{{ $theLoai->MaTheLoai }}" 
                                    {{ request('theloai') == $theLoai->MaTheLoai ? 'selected' : '' }}>
                                {{ $theLoai->TenTheLoai }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="trangthai" class="form-select">
                            <option value="">Tất cả trạng thái</option>
                            <option value="DangChieu" {{ request('trangthai') == 'DangChieu' ? 'selected' : '' }}>Đang chiếu</option>
                            <option value="SapChieu" {{ request('trangthai') == 'SapChieu' ? 'selected' : '' }}>Sắp chiếu</option>
                            <option value="NgungChieu" {{ request('trangthai') == 'NgungChieu' ? 'selected' : '' }}>Ngừng chiếu</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-search me-2"></i>Lọc
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- THỐNG KÊ -->
 <!-- THỐNG KÊ -->
<div class="stats-section">
    <span class="badge bg-primary">Tổng số phim: <strong>{{ $tongPhim }}</strong></span>
    <span class="badge bg-success">Đang chiếu: <strong>{{ $phimDangChieuCount }}</strong></span>
    <span class="badge bg-warning text-dark">Sắp chiếu: <strong>{{ $phimSapChieuCount }}</strong></span>
    <span class="badge bg-secondary">Ngừng chiếu: <strong>{{ $phimNgungChieuCount }}</strong></span>
</div>



<!-- PHIM ĐANG CHIẾU -->
@if($phimDangChieu->count() > 0)
<div class="row mb-5">
    <div class="col-12">
        <div class="d-flex align-items-center mb-3">
            <h2 class="text-success mb-0">
                <i class="fas fa-play-circle me-2"></i>ĐANG CHIẾU
            </h2>
            <span class="badge bg-success ms-2 fs-6">{{ $phimDangChieu->count() }} phim</span>
        </div>
        <div class="row">
            @foreach($phimDangChieu as $phim)
            <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
                <div class="card movie-card h-100 border-0 shadow-sm">
                    <div class="position-relative movie-poster">
                        <!-- POSTER PHIM CÓ LINK -->
                        <a href="{{ route('phim.show', $phim->MaPhim) }}" class="d-block">
                            <img src="{{ $phim->Poster ? asset('images/movies/' . $phim->Poster) : $defaultPoster }}" 
                                 class="card-img-top"
                                 alt="{{ $phim->TenPhim }}"
                                 style="height: 350px; object-fit: cover;"
                                 onerror="this.onerror=null; this.src='{{ $defaultPoster }}';">
                        </a>

                      

                        <!-- BADGE TRẠNG THÁI -->
                        <div class="position-absolute top-0 end-0 m-2">
                            <span class="badge bg-success">
                                <i class="fas fa-play-circle me-1"></i>Đang chiếu
                            </span>
                        </div>
                    </div>

                    <div class="card-body">
                        <!-- TÊN PHIM CÓ LINK -->
                        <a href="{{ route('phim.show', $phim->MaPhim) }}" class="text-decoration-none">
                            <h5 class="card-title text-dark fw-bold" style="min-height: 48px;">
                                {{ $phim->TenPhim }}
                            </h5>
                        </a>

                        <!-- THỂ LOẠI -->
                        <div class="mb-2">
                            @foreach($phim->theLoais->take(2) as $theLoai)
                            <span class="badge genre-badge bg-light text-dark border me-1 mb-1">
                                {{ $theLoai->TenTheLoai }}
                            </span>
                            @endforeach
                            @if($phim->theLoais->count() > 2)
                            <span class="badge genre-badge bg-light text-dark border">
                                +{{ $phim->theLoais->count() - 2 }}
                            </span>
                            @endif
                        </div>

                        <div class="movie-info text-muted small">
                            <div class="mb-1">
                                <i class="fas fa-clock me-1"></i>
                                <strong>Thời lượng:</strong> {{ $phim->ThoiLuong }} phút
                            </div>
                            @if($phim->NgayKhoiChieu)
                            <div class="mb-1">
                                <i class="fas fa-calendar-alt me-1"></i>
                                <strong>Khởi chiếu:</strong> {{ date('d/m/Y', strtotime($phim->NgayKhoiChieu)) }}
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endif

<!-- PHIM SẮP CHIẾU -->
@if($phimSapChieu->count() > 0)
<div class="row mb-5">
    <div class="col-12">
        <div class="d-flex align-items-center mb-3">
            <h2 class="text-warning mb-0">
                <i class="fas fa-clock me-2"></i>SẮP CHIẾU
            </h2>
            <span class="badge bg-warning text-dark ms-2 fs-6">{{ $phimSapChieu->count() }} phim</span>
        </div>
        <div class="row">
            @foreach($phimSapChieu as $phim)
            <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
                <div class="card movie-card h-100 border-0 shadow-sm">
                    <div class="position-relative movie-poster">
                        <!-- POSTER PHIM CÓ LINK -->
                        <a href="{{ route('phim.show', $phim->MaPhim) }}" class="d-block">
                            <img src="{{ $phim->Poster ? asset('images/movies/' . $phim->Poster) : $defaultPoster }}" 
                                 class="card-img-top"
                                 alt="{{ $phim->TenPhim }}"
                                 style="height: 350px; object-fit: cover;"
                                 onerror="this.onerror=null; this.src='{{ $defaultPoster }}';">
                        </a>

                        <!-- OVERLAY HOVER -->
                        <div class="hover-overlay">
                            <a href="{{ route('phim.show', $phim->MaPhim) }}" 
                               class="btn btn-primary hover-btn">
                                <i class="fas fa-ticket-alt me-1"></i>Chi tiết
                            </a>
                            @if($phim->LinkTrailer)
                            <button class="btn btn-warning hover-btn trailer-btn" 
                                    data-trailer="{{ $phim->LinkTrailer }}"
                                    data-tenphim="{{ $phim->TenPhim }}">
                                <i class="fas fa-play-circle me-1"></i>Xem trailer
                            </button>
                            @endif
                        </div>

                        <!-- BADGE TRẠNG THÁI -->
                        <div class="position-absolute top-0 end-0 m-2">
                            <span class="badge bg-warning text-dark">
                                <i class="fas fa-clock me-1"></i>Sắp chiếu
                            </span>
                        </div>
                    </div>

                    <div class="card-body">
                        <!-- TÊN PHIM CÓ LINK -->
                        <a href="{{ route('phim.show', $phim->MaPhim) }}" class="text-decoration-none">
                            <h5 class="card-title text-dark fw-bold" style="min-height: 48px;">
                                {{ $phim->TenPhim }}
                            </h5>
                        </a>

                        <!-- THỂ LOẠI -->
                        <div class="mb-2">
                            @foreach($phim->theLoais->take(2) as $theLoai)
                            <span class="badge genre-badge bg-light text-dark border me-1 mb-1">
                                {{ $theLoai->TenTheLoai }}
                            </span>
                            @endforeach
                            @if($phim->theLoais->count() > 2)
                            <span class="badge genre-badge bg-light text-dark border">
                                +{{ $phim->theLoais->count() - 2 }}
                            </span>
                            @endif
                        </div>

                        <div class="movie-info text-muted small">
                            <div class="mb-1">
                                <i class="fas fa-clock me-1"></i>
                                <strong>Thời lượng:</strong> {{ $phim->ThoiLuong }} phút
                            </div>
                            @if($phim->NgayKhoiChieu)
                            <div class="mb-1">
                                <i class="fas fa-calendar-alt me-1"></i>
                                <strong>Khởi chiếu:</strong> {{ date('d/m/Y', strtotime($phim->NgayKhoiChieu)) }}
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endif

<!-- PHIM NGỪNG CHIẾU -->
@if($phimNgungChieu->count() > 0)
<div class="row">
    <div class="col-12">
        <div class="d-flex align-items-center mb-3">
            <h2 class="text-secondary mb-0">
                <i class="fas fa-stop-circle me-2"></i>NGỪNG CHIẾU
            </h2>
            <span class="badge bg-secondary ms-2 fs-6">{{ $phimNgungChieu->count() }} phim</span>
        </div>
        <div class="row">
            @foreach($phimNgungChieu as $phim)
            <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
                <div class="card movie-card h-100 border-0 shadow-sm">
                    <div class="position-relative movie-poster">
                        <!-- POSTER PHIM CÓ LINK -->
                        <a href="{{ route('phim.show', $phim->MaPhim) }}" class="d-block">
                            <img src="{{ $phim->Poster ? asset('images/movies/' . $phim->Poster) : $defaultPoster }}" 
                                 class="card-img-top"
                                 alt="{{ $phim->TenPhim }}"
                                 style="height: 350px; object-fit: cover;"
                                 onerror="this.onerror=null; this.src='{{ $defaultPoster }}';">
                        </a>

                        <!-- OVERLAY HOVER -->
                        <div class="hover-overlay">
                            <a href="{{ route('phim.show', $phim->MaPhim) }}" 
                               class="btn btn-secondary hover-btn">
                                <i class="fas fa-info-circle me-1"></i>Chi tiết
                            </a>
                            @if($phim->LinkTrailer)
                            <button class="btn btn-warning hover-btn trailer-btn" 
                                    data-trailer="{{ $phim->LinkTrailer }}"
                                    data-tenphim="{{ $phim->TenPhim }}">
                                <i class="fas fa-play-circle me-1"></i>Xem trailer
                            </button>
                            @endif
                        </div>

                        <!-- BADGE TRẠNG THÁI -->
                        <div class="position-absolute top-0 end-0 m-2">
                            <span class="badge bg-secondary">
                                <i class="fas fa-stop-circle me-1"></i>Ngừng chiếu
                            </span>
                        </div>
                    </div>

                    <div class="card-body">
                        <!-- TÊN PHIM CÓ LINK -->
                        <a href="{{ route('phim.show', $phim->MaPhim) }}" class="text-decoration-none">
                            <h5 class="card-title text-dark fw-bold" style="min-height: 48px;">
                                {{ $phim->TenPhim }}
                            </h5>
                        </a>

                        <!-- THỂ LOẠI -->
                        <div class="mb-2">
                            @foreach($phim->theLoais->take(2) as $theLoai)
                            <span class="badge genre-badge bg-light text-dark border me-1 mb-1">
                                {{ $theLoai->TenTheLoai }}
                            </span>
                            @endforeach
                            @if($phim->theLoais->count() > 2)
                            <span class="badge genre-badge bg-light text-dark border">
                                +{{ $phim->theLoais->count() - 2 }}
                            </span>
                            @endif
                        </div>

                        <div class="movie-info text-muted small">
                            <div class="mb-1">
                                <i class="fas fa-clock me-1"></i>
                                <strong>Thời lượng:</strong> {{ $phim->ThoiLuong }} phút
                            </div>
                            @if($phim->NgayKhoiChieu)
                            <div class="mb-1">
                                <i class="fas fa-calendar-alt me-1"></i>
                                <strong>Khởi chiếu:</strong> {{ date('d/m/Y', strtotime($phim->NgayKhoiChieu)) }}
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endif

<!-- KHÔNG CÓ PHIM NÀO -->
@if($phims->count() == 0)
<div class="row">
    <div class="col-12 text-center py-5">
        <h4 class="text-muted">📽️ Không tìm thấy phim nào</h4>
    </div>
</div>
@endif

<!-- PHÂN TRANG -->
@if ($phims->hasPages())
<div class="d-flex justify-content-center mt-4 mb-5">
    {{ $phims->appends(request()->query())->links('pagination::bootstrap-5') }}
</div>
@endif

<!-- MODAL XEM TRAILER -->
<div class="modal fade" id="trailerModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="trailerModalTitle">Trailer Phim</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="ratio ratio-16x9">
                    <iframe id="trailerVideo" src="" allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/movies.js') }}"></script>
@endpush