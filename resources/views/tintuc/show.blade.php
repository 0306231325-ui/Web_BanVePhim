@extends('layouts.app')

@section('title', $tinTuc->TieuDe)

@section('styles')
<link rel="stylesheet" href="{{ asset('css/tintuc_chitiet.css') }}">
@endsection

@section('content')
<div class="container mt-5 mb-5">

    <!-- Tiêu đề -->
    <h2 class="fw-bold text-warning mb-3 text-uppercase">
        <i class="bi bi-camera-reels-fill me-2"></i>{{ $tinTuc->TieuDe }}
    </h2>

    <p class="text-muted small mb-4">
        <i class="bi bi-calendar-event me-1"></i> {{ date('d/m/Y H:i', strtotime($tinTuc->NgayDang)) }}
        <span class="ms-3"><i class="bi bi-eye me-1"></i>{{ $tinTuc->LuotXem }} lượt xem</span>
    </p>

    <!-- Hình ảnh chính -->
    @if($tinTuc->HinhAnh)
        <div class="text-center mb-4">
            <img src="{{ asset('images/tintuc/' . $tinTuc->HinhAnh) }}" 
                 class="img-fluid rounded shadow-lg main-image" 
                 alt="{{ $tinTuc->TieuDe }}">
        </div>
    @endif

    <!-- Nội dung -->
    <div class="news-content mb-5">
        {!! nl2br(e($tinTuc->NoiDung)) !!}
    </div>

    <hr class="my-5">

    <!-- Tin khác -->
    <h4 class="text-warning fw-bold mb-4">
        <i class="bi bi-newspaper me-2"></i>Tin khác
    </h4>

    <div class="row g-4">
        @foreach($tinKhac as $tin)
            <div class="col-md-4">
                <a href="{{ route('tintuc.show', $tin->MaTinTuc) }}" class="text-decoration-none">
                    <div class="card border-0 shadow-sm news-card h-100">
                        @if($tin->HinhAnh)
                            <div class="image-wrapper">
                                <img src="{{ asset('images/tintuc/' . $tin->HinhAnh) }}" 
                                     class="card-img-top" alt="{{ $tin->TieuDe }}">
                            </div>
                        @endif
                        <div class="card-body">
                            <h6 class="fw-bold text-dark">{{ Str::limit($tin->TieuDe, 60) }}</h6>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
</div>
@endsection
