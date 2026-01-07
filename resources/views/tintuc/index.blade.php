@extends('layouts.app')

@section('title', 'Tin Tức Điện Ảnh')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/tintuc.css') }}">
@endsection

@section('content')
<div class="container mt-5">
    <h2 class="text-center mb-5 fw-bold text-warning text-uppercase">
        <i class="bi bi-camera-reels-fill me-2"></i> Tin Tức Điện Ảnh
    </h2>

    <div class="row g-4">
        @foreach ($tinTucs as $tin)
            <div class="col-lg-4 col-md-6">
                <div class="card news-card border-0 overflow-hidden shadow-lg rounded-4 position-relative">
                    <div class="image-wrapper">
                        @if($tin->HinhAnh)
                            <img src="{{ asset('images/tintuc/' . $tin->HinhAnh) }}" class="card-img-top" alt="{{ $tin->TieuDe }}">
                        @else
                            <img src="{{ asset('images/no-image.jpg') }}" class="card-img-top" alt="No image">
                        @endif
                        <div class="overlay">
                            <a href="{{ route('tintuc.show', $tin->MaTinTuc) }}" class="btn btn-warning text-dark fw-semibold">
                                <i class="bi bi-eye-fill me-1"></i> Xem chi tiết
                            </a>
                        </div>
                    </div>

                    <div class="card-body bg-white">
                        <h5 class="card-title fw-bold text-dark mb-2">{{ $tin->TieuDe }}</h5>
                        <p class="card-text text-secondary">{{ Str::limit(strip_tags($tin->NoiDung), 100) }}</p>
                    </div>

                    <div class="card-footer bg-light small text-muted d-flex justify-content-between">
                        <span><i class="bi bi-calendar-date me-1"></i> {{ date('d/m/Y', strtotime($tin->NgayDang)) }}</span>
                        <span><i class="bi bi-eye me-1"></i> {{ $tin->LuotXem }}</span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="d-flex justify-content-center mt-5">
        {{ $tinTucs->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection

