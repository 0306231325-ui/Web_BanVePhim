@extends('layouts.app')

@section('title', 'Chọn ghế - ' . $suatChieu->phim->TenPhim)

@section('styles')
<!-- Bootstrap 5 -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="{{ asset('css/chon-ghe.css') }}" rel="stylesheet">
@endsection

@section('content')
<div class="container py-5">
    <h3 class="text-center text-primary mb-4">
        🎬 Chọn ghế - {{ $suatChieu->phim->TenPhim }}
    </h3>

    <div class="row">
        <!-- Khu vực chọn ghế -->
        <div class="col-md-8 mb-4">
            <div class="screen-label">Màn hình</div>
            <div class="screen"></div>

            @foreach ($dsHang as $hang => $dsGhe)
    <div class="mb-3 d-flex align-items-center justify-content-center">
        <!-- Nhãn hàng -->
        <div class="me-3 fw-bold" style="width: 20px;">{{ $hang }}</div>

        <!-- Danh sách ghế -->
        <div class="seat-map mt-2 flex-grow-1" style="max-width: 85%;">
            @foreach ($dsGhe as $ghe)
                @php
                    $daDat = in_array($ghe->MaGhe, $gheDaDat);
                @endphp
                <div class="seat {{ $daDat ? 'booked' : 'available' }}"
                    data-maghe="{{ $ghe->MaGhe }}"
                    data-tenghe="{{ $ghe->TenGhe }}"
                    data-gia="{{ $ghe->loaiGhe->GiaVe }}">
                    {{ $ghe->TenGhe }}
                </div>
            @endforeach
        </div>
    </div>
@endforeach


            <div class="d-flex justify-content-center mt-4 gap-4">
                <div><span class="seat booked"></span> Đã đặt</div>
                <div><span class="seat available"></span> Còn trống</div>
                <div><span class="seat selected"></span> Đang chọn</div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-md-4">
            <div class="sidebar bg-white shadow p-4 rounded">
                <h5 class="text-center fw-bold mb-3">🧾 Thông tin vé</h5>
                <p><strong>Phim:</strong> {{ $suatChieu->phim->TenPhim }}</p>
                <p><strong>Rạp:</strong> {{ $suatChieu->phongChieu->rapChieu->TenRap }}</p>
                <p><strong>Phòng:</strong> {{ $suatChieu->phongChieu->TenPhong }}</p>
                <p><strong>Suất:</strong> {{ date('H:i d/m/Y', strtotime($suatChieu->GioBatDau)) }}</p>
                <hr>
                <p><strong>Ghế đã chọn:</strong></p>
                <ul id="listGheChon" class="mb-3"></ul>
                <p><strong>Số lượng:</strong> <span id="soLuong">0</span></p>
                <p><strong>Tổng tiền:</strong> <span id="tongTien">0</span> VNĐ</p>
                <form id="formDatVe" action="{{ route('dat-ve.xac-nhan') }}" method="POST">
                    @csrf
                    <input type="hidden" name="suatId" value="{{ $suatChieu->MaSuatChieu }}">
                    <input type="hidden" name="gheDaChon" id="gheDaChon">
                    <input type="hidden" name="tongTien" id="tongTienInput">
                    <button type="submit" class="btn btn-primary w-100 mt-3">Thanh toán</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/chon-ghe.js') }}"></script>
@endsection
