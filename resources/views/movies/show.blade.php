@extends('layouts.app')

@section('title', $phim->TenPhim)

@push('styles')
<link href="{{ asset('css/movie-detail.css') }}" rel="stylesheet">
@endpush

@section('content')
@php
    $defaultPoster = asset('images/default-poster.jpg');
@endphp

<div class="container py-4">
    <!-- BREADCRUMB -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('phim.index') }}">Danh sách phim</a></li>
            <li class="breadcrumb-item active">{{ $phim->TenPhim }}</li>
        </ol>
    </nav>

    <div class="row">
        <!-- POSTER VÀ ACTION BUTTONS -->
        <div class="col-lg-4 col-md-5 mb-4">
            <div class="movie-poster-container position-relative">
                <img src="{{ $phim->Poster ? asset('images/movies/' . $phim->Poster) : $defaultPoster }}" 
                     class="img-fluid rounded-3 shadow" 
                     alt="{{ $phim->TenPhim }}"
                     style="width: 100%; height: 500px; object-fit: cover;"
                     onerror="this.onerror=null; this.src='{{ $defaultPoster }}';">
                
                <!-- BADGE TRẠNG THÁI -->
                <div class="position-absolute top-0 end-0 m-3">
                    @if($phim->TrangThai == 'DangChieu')
                    <span class="badge bg-success fs-6">
                        <i class="fas fa-play-circle me-1"></i>Đang chiếu
                    </span>
                    @elseif($phim->TrangThai == 'SapChieu')
                    <span class="badge bg-warning text-dark fs-6">
                        <i class="fas fa-clock me-1"></i>Sắp chiếu
                    </span>
                    @else
                    <span class="badge bg-secondary fs-6">
                        <i class="fas fa-stop-circle me-1"></i>Ngừng chiếu
                    </span>
                    @endif
                </div>
            </div>

            <!-- ACTION BUTTONS -->
            <div class="action-buttons mt-4">
                @if($phim->TrangThai == 'DangChieu')
                <a href="{{ route('dat-ve.create', ['phimId' => $phim->MaPhim]) }}" class="btn btn-primary btn-lg w-100 mb-3">
                    <i class="fas fa-ticket-alt me-2"></i>ĐẶT VÉ NGAY
                </a>
                @elseif($phim->TrangThai == 'SapChieu')
                <button class="btn btn-outline-primary btn-lg w-100 mb-3" disabled>
                    <i class="fas fa-clock me-2"></i>SẮP CHIẾU
                </button>
                @else
                <button class="btn btn-secondary btn-lg w-100 mb-3" disabled>
                    <i class="fas fa-stop-circle me-2"></i>NGỪNG CHIẾU
                </button>
                @endif

                @if($phim->LinkTrailer)
                <button class="btn btn-warning btn-lg w-100 trailer-btn" 
                        data-trailer="{{ $phim->LinkTrailer }}"
                        data-tenphim="{{ $phim->TenPhim }}">
                    <i class="fas fa-play-circle me-2"></i>XEM TRAILER
                </button>
                @endif
            </div>

            <!-- THÔNG TIN NHANH -->
            <div class="quick-info card border-0 shadow-sm mt-4">
                <div class="card-body">
                    <h5 class="card-title text-dark mb-3">
                        <i class="fas fa-info-circle me-2 text-primary"></i>Thông tin nhanh
                    </h5>
                    <div class="info-list">
                        <div class="info-item d-flex justify-content-between py-2 border-bottom">
                            <span class="text-muted">Thời lượng:</span>
                            <strong class="text-dark">{{ $phim->ThoiLuong }} phút</strong>
                        </div>
                        <div class="info-item d-flex justify-content-between py-2 border-bottom">
                            <span class="text-muted">Khởi chiếu:</span>
                            <strong class="text-dark">
                                {{ $phim->NgayKhoiChieu ? date('d/m/Y', strtotime($phim->NgayKhoiChieu)) : 'Chưa xác định' }}
                            </strong>
                        </div>
                        <div class="info-item d-flex justify-content-between py-2 border-bottom">
                            <span class="text-muted">Ngôn ngữ:</span>
                            <strong class="text-dark">Phụ đề Việt</strong>
                        </div>
                        <div class="info-item d-flex justify-content-between py-2">
                            <span class="text-muted">Định dạng:</span>
                            <strong class="text-dark">2D</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- THÔNG TIN CHI TIẾT -->
        <div class="col-lg-8 col-md-7">
            <div class="movie-detail-content">
                <!-- TIÊU ĐỀ VÀ ĐÁNH GIÁ -->
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <h1 class="text-dark fw-bold mb-0">{{ $phim->TenPhim }}</h1>
                    @if($phim->DanhGia > 0)
                    <div class="rating-badge bg-primary text-white px-3 py-2 rounded-3">
                        <div class="text-center">
                            <div class="fs-4 fw-bold">{{ number_format($phim->DanhGia, 1) }}</div>
                            <div class="small">⭐ IMDb</div>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- THỂ LOẠI -->
                <div class="mb-4">
                    @foreach($phim->theLoais as $theLoai)
                    <span class="badge bg-light text-dark border me-2 mb-2 px-3 py-2">
                        <i class="fas fa-tag me-1 text-primary"></i>{{ $theLoai->TenTheLoai }}
                    </span>
                    @endforeach
                </div>

                <!-- MÔ TẢ -->
                @if($phim->MoTa)
                <div class="movie-description card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <h5 class="card-title text-dark mb-3">
                            <i class="fas fa-film me-2 text-primary"></i>Nội dung phim
                        </h5>
                        <p class="card-text text-dark lh-lg" style="text-align: justify; line-height: 1.8;">
                            {{ $phim->MoTa }}
                        </p>
                    </div>
                </div>
                @endif

                <!-- ĐẠO DIỄN VÀ DIỄN VIÊN -->
                <div class="row">
                    @if($phim->daoDiens->count() > 0)
                    <div class="col-md-6 mb-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body">
                                <h5 class="card-title text-dark mb-3">
                                    <i class="fas fa-user me-2 text-primary"></i>Đạo diễn
                                </h5>
                                @foreach($phim->daoDiens as $daoDien)
                                <div class="d-flex align-items-center mb-2">
                                    <div class="avatar bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" 
                                         style="width: 40px; height: 40px;">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <div><strong class="text-dark">{{ $daoDien->TenDaoDien }}</strong></div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endif

                    @if($phim->dienViens->count() > 0)
                    <div class="col-md-6 mb-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body">
                                <h5 class="card-title text-dark mb-3">
                                    <i class="fas fa-users me-2 text-primary"></i>Diễn viên
                                </h5>
                                @foreach($phim->dienViens->take(3) as $dienVien)
                                <div class="d-flex align-items-center mb-2">
                                    <div class="avatar bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3" 
                                         style="width: 40px; height: 40px;">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <div><strong class="text-dark">{{ $dienVien->TenDienVien }}</strong></div>
                                </div>
                                @endforeach
                                @if($phim->dienViens->count() > 3)
                                <div class="text-muted small">+{{ $phim->dienViens->count() - 3 }} diễn viên khác</div>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- LỊCH CHIẾU (giữ tạm, route đã đổi) -->
                @if($phim->suatChieus->count() > 0 && $phim->TrangThai == 'DangChieu')
                <div class="showtimes-section card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title text-dark mb-4">
                            <i class="fas fa-calendar-alt me-2 text-primary"></i>Lịch chiếu
                        </h5>
                        <div class="showtimes-list">
                            @foreach($phim->suatChieus->groupBy(fn($item) => $item->phongChieu->rapChieu->TenRap) as $rap => $suatChieus)
                            <div class="rap-section mb-4">
                                <h6 class="text-dark mb-3">
                                    <i class="fas fa-building me-2 text-warning"></i>{{ $rap }}
                                </h6>
                                <div class="showtime-buttons">
                                    @foreach($suatChieus as $suatChieu)
                                    <a href="{{ route('dat-ve.create', ['phimId' => $phim->MaPhim]) }}" 
                                       class="btn btn-outline-primary btn-sm me-2 mb-2">
                                        {{ date('H:i', strtotime($suatChieu->GioBatDau)) }}
                                    </a>
                                    @endforeach
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- MODAL XEM TRAILER -->
<div class="modal fade" id="trailerModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="trailerModalTitle">Trailer: {{ $phim->TenPhim }}</h5>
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
<script>
document.addEventListener('DOMContentLoaded', function() {
    const trailerBtn = document.querySelector('.trailer-btn');
    const trailerModal = new bootstrap.Modal(document.getElementById('trailerModal'));
    const trailerVideo = document.getElementById('trailerVideo');
    
    if (trailerBtn) {
        trailerBtn.addEventListener('click', function() {
            const trailerUrl = this.dataset.trailer;
            let embedUrl = trailerUrl;

            if (trailerUrl.includes('youtube.com/watch')) {
                const videoId = trailerUrl.split('v=')[1].split('&')[0];
                embedUrl = `https://www.youtube.com/embed/${videoId}`;
            } else if (trailerUrl.includes('youtu.be')) {
                embedUrl = `https://www.youtube.com/embed/${trailerUrl.split('/').pop()}`;
            }

            trailerVideo.src = embedUrl + '?autoplay=1';
            trailerModal.show();
        });
    }

    document.getElementById('trailerModal').addEventListener('hidden.bs.modal', () => {
        trailerVideo.src = '';
    });
});
</script>
@endpush
