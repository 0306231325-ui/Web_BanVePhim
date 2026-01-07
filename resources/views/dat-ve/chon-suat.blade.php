@extends('layouts.app')

@section('title', 'Đặt vé - ' . $phim->TenPhim)

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/xuatchieu.css') }}">
@endsection

@section('content')
<div class="container py-5">
    <h2 class="text-center text-primary mb-4">
        <i class="fas fa-ticket-alt me-2"></i>Chọn Suất Chiếu - {{ $phim->TenPhim }}
    </h2>

    <div class="card shadow border-0">
        <div class="card-body">
           @forelse ($suatChieusGrouped as $tenRap => $suatTheoNgay)
    <h4 class="mt-4 fw-bold ten-rap">{{ $tenRap }}</h4>

    @foreach ($suatTheoNgay as $ngayChieu => $suatChieus)
        <h6 class="mt-2 text-secondary">
            {{ date('d/m/Y', strtotime($ngayChieu)) }}
        </h6>

       <div class="suat-chieu-list mb-3">
    @foreach ($suatChieus as $sc)
        <a href="{{ route('dat-ve.chon-ghe', ['suatId' => $sc->MaSuatChieu]) }}"
           class="btn btn-outline-success btn-gio me-2 mb-2">
           {{ date('H:i', strtotime($sc->GioBatDau)) }}
        </a>
    @endforeach
</div>

    @endforeach
@empty
    <p class="text-muted text-center mb-0">
        Hiện chưa có suất chiếu cho phim này.
    </p>
@endforelse

        </div>
    </div>
</div>
@endsection
