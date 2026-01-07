@extends('layouts.app')

@section('title', 'Xác nhận đặt vé')

@section('content')
<div class="container py-5">
    <h3 class="text-center text-success mb-5">🎟️ Xác nhận thông tin vé</h3>

    <div class="row justify-content-center">
        <!-- BÊN TRÁI: Thông tin vé -->
        <div class="col-md-6">
            <div class="card shadow p-4 mb-4">
                <h5 class="fw-bold mb-3">Thông tin vé</h5>
                <p><strong>Phim:</strong> {{ $suatChieu->phim->TenPhim }}</p>
                <p><strong>Rạp:</strong> {{ $suatChieu->phongChieu->rapChieu->TenRap }}</p>
                <p><strong>Phòng:</strong> {{ $suatChieu->phongChieu->TenPhong }}</p>
                <p><strong>Suất chiếu:</strong> {{ date('H:i d/m/Y', strtotime($suatChieu->GioBatDau)) }}</p>

                <hr>
                <p><strong>Ghế đã chọn:</strong></p>
                <ul class="list-unstyled">
                    @foreach ($dsGhe as $ghe)
                        <li>🎫 {{ $ghe->TenGhe }} — 
                            <span class="text-muted">{{ number_format($ghe->loaiGhe->GiaVe) }} VNĐ</span>
                        </li>
                    @endforeach
                </ul>

                <hr>
                <p class="fw-bold fs-5 text-primary">
                    Tổng tiền: {{ number_format($tongTien) }} VNĐ
                </p>
            </div>
        </div>

        <!-- BÊN PHẢI: Mã QR và nút -->
        <div class="col-md-4">
            <div class="card shadow p-4 text-center">
                <h5 class="fw-bold mb-3">Quét mã để thanh toán</h5>
                <img src="{{ asset('images/qr-demo.png') }}" 
                     alt="QR Code Thanh toán" 
                     class="img-fluid mb-3 rounded shadow-sm" 
                     style="max-width: 250px;">

                <form action="{{ route('dat-ve.hoan-tat') }}" method="POST">
                    @csrf
                    <input type="hidden" name="suatId" value="{{ $suatChieu->MaSuatChieu }}">
                    <input type="hidden" name="gheDaChon" value="{{ implode(',', $dsGhe->pluck('MaGhe')->toArray()) }}">
                    <input type="hidden" name="tongTien" value="{{ $tongTien }}">

                    <div class="d-flex justify-content-center gap-2 mt-3">
                        <button type="submit" class="btn btn-success">
                            ✅ Đã thanh toán
                        </button>
                        <a href="{{ route('dat-ve.chon-ghe', ['suatId' => $suatChieu->MaSuatChieu]) }}" class="btn btn-outline-danger">
                            ❌ Huỷ thanh toán
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
