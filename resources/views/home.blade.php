@extends('layouts.app')

@section('title', 'Trang Chủ - Movie App')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/index.css') }}">
@endsection

@section('content')
    <!-- CAROUSEL -->
    <div class="swiper mySwiper">
        <div class="swiper-wrapper">
            <div class="swiper-slide"><img src="{{ asset('images/banners/banner1.jpg') }}" alt="Banner 1"></div>
            <div class="swiper-slide"><img src="{{ asset('images/banners/banner2.jpg') }}" alt="Banner 2"></div>
            <div class="swiper-slide"><img src="{{ asset('images/banners/banner3.jpg') }}" alt="Banner 3"></div>
            <div class="swiper-slide"><img src="{{ asset('images/banners/banner4.jpg') }}" alt="Banner 4"></div>
        </div>
        <div class="swiper-pagination"></div>
        <div class="swiper-button-prev"></div>
        <div class="swiper-button-next"></div>
    </div>

    <!-- NỘI DUNG CHÍNH -->
    <div class="container-fluid mt-5 px-0">

      <div class="row">
        
        <!-- SIDEBAR COMBO -->
        <div class="col-md-3">
          <h4 class="fw-bold text-warning mb-3">🍿 Combo Ưu Đãi</h4>
          
          @forelse($combos as $combo)
            <div class="card mb-3 shadow-sm border-0 combo-card">
              <img src="{{ asset('images/combos/' . $combo->HinhAnh) }}" 
                   class="card-img-top rounded-top" 
                   alt="{{ $combo->TenCombo }}">
              <div class="card-body p-3">
                <h6 class="fw-bold text-dark">{{ $combo->TenCombo }}</h6>
                <p class="text-muted small mb-2">{{ $combo->MoTa }}</p>
                <ul class="small text-secondary ps-3 mb-2">
                  @foreach($combo->sanPhams as $sp)
                    <li>{{ $sp->TenSanPham }} × {{ $sp->SoLuong }}</li>
                  @endforeach
                </ul>
                <div class="d-flex justify-content-between align-items-center">
                  <span class="fw-bold text-danger">{{ number_format($combo->GiaCombo, 0, ',', '.') }}₫</span>
                  <button class="btn btn-sm btn-outline-warning">
                    <i class="fas fa-shopping-cart me-1"></i>Mua
                  </button>
                </div>
              </div>
            </div>
          @empty
            <p class="text-muted">Chưa có combo nào.</p>
          @endforelse
        </div>

        <!-- KHU VỰC PHIM -->
        <div class="col-md-9">
            <!-- PHIM ĐANG CHIẾU -->
            <h3 class="mb-4 fw-bold text-uppercase text-warning">🎬 Phim Đang Chiếu</h3>
            <div class="row">
                @forelse($phimDangChieu as $phim)
                    <div class="col-md-4 mb-4">
                        <div class="movie-card position-relative">
                            <div class="movie-img-wrapper">
                                <img src="{{ asset('images/Movies/' . $phim->Poster) }}" 
                                     class="img-fluid rounded" 
                                     alt="{{ $phim->TenPhim }}">
                                
                                <!-- OVERLAY HOVER -->
                                <div class="hover-overlay d-flex flex-column justify-content-center align-items-center">
                                    <a href="{{ route('phim.show', $phim->MaPhim) }}" class="btn btn-primary hover-btn mb-2">
                                        <i class="fas fa-ticket-alt me-1"></i>Chi tiết
                                    </a>

                                    @if($phim->LinkTrailer)
                                        <button class="btn btn-warning text-white hover-btn mb-2 trailer-btn" 
                                                data-trailer="{{ $phim->LinkTrailer }}"
                                                data-tenphim="{{ $phim->TenPhim }}">
                                            <i class="fas fa-play-circle me-1"></i>Xem trailer
                                        </button>
                                    @endif

                                    @if($phim->TrangThai === 'DangChieu')
                                        <a href="#" class="btn btn-success hover-btn">
                                            <i class="fas fa-ticket me-1"></i>Đặt vé
                                        </a>
                                    @endif

                                    <span class="badge position-absolute top-0 end-0 m-2 bg-success">
                                        Đang chiếu
                                    </span>
                                </div>
                            </div>

                            <div class="movie-info p-3">
                                <h5 class="fw-bold">{{ $phim->TenPhim }}</h5>
                                <p class="text-muted small mb-1">
                                    <strong>Thời lượng:</strong> {{ $phim->ThoiLuong }} phút
                                </p>
                                <p class="text-muted small mb-0">
                                    <strong>Khởi chiếu:</strong> {{ \Carbon\Carbon::parse($phim->NgayKhoiChieu)->format('d/m/Y') }}
                                </p>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-muted">Hiện chưa có phim đang chiếu.</p>
                @endforelse
            </div>

            <!-- PHIM SẮP CHIẾU -->
            <h3 class="mt-5 mb-4 fw-bold text-uppercase text-warning">⏳ Phim Sắp Chiếu</h3>
            <div class="row">
                @forelse($phimSapChieu as $phim)
                    <div class="col-md-4 mb-4">
                        <div class="movie-card position-relative">
                            <div class="movie-img-wrapper">
                                <img src="{{ asset('images/Movies/' . $phim->Poster) }}" 
                                     class="img-fluid rounded" 
                                     alt="{{ $phim->TenPhim }}">
                                
                                <!-- OVERLAY HOVER -->
                                <div class="hover-overlay d-flex flex-column justify-content-center align-items-center">
                                    <a href="{{ route('phim.show', $phim->MaPhim) }}" class="btn btn-primary hover-btn mb-2">
                                        <i class="fas fa-ticket-alt me-1"></i>Chi tiết
                                    </a>

                                    @if($phim->LinkTrailer)
                                        <button class="btn btn-warning text-white hover-btn mb-2 trailer-btn" 
                                                data-trailer="{{ $phim->LinkTrailer }}"
                                                data-tenphim="{{ $phim->TenPhim }}">
                                            <i class="fas fa-play-circle me-1"></i>Xem trailer
                                        </button>
                                    @endif

                                    <span class="badge position-absolute top-0 end-0 m-2 bg-warning text-dark">
                                        Sắp chiếu
                                    </span>
                                </div>
                            </div>

                            <div class="movie-info p-3">
                                <h5 class="fw-bold">{{ $phim->TenPhim }}</h5>
                                <p class="text-muted small mb-1">
                                    <strong>Thời lượng:</strong> {{ $phim->ThoiLuong }} phút
                                </p>
                                <p class="text-muted small mb-0">
                                    <strong>Khởi chiếu:</strong> {{ \Carbon\Carbon::parse($phim->NgayKhoiChieu)->format('d/m/Y') }}
                                </p>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-muted">Hiện chưa có phim sắp chiếu.</p>
                @endforelse
            </div>
        </div>
      </div>
    </div>
@endsection

{{-- ⚡ JS PHẢI NẰM NGOÀI CONTENT --}}
@section('scripts')
<!-- Trailer Modal -->
<div class="modal fade" id="trailerModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content bg-dark border-warning border-2 rounded-4">
      <div class="modal-header border-0">
        <h5 class="modal-title text-warning fw-bold" id="trailerTitle"></h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-0">
        <iframe id="trailerFrame" width="100%" height="450"
                src="" frameborder="0" allowfullscreen></iframe>
      </div>
    </div>
  </div>
</div>

<script src="{{ asset('js/trailer.js') }}"></script>
<script src="{{ asset('js/comboEffect.js') }}"></script>

@endsection
