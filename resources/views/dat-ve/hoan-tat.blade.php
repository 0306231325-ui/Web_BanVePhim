@extends('layouts.app')

@section('title', 'Đặt vé thành công')

@section('content')
<div class="container text-center py-5">
    <h3 class="text-success mb-4">✅ Đặt vé thành công!</h3>
    <p>Mã đơn: <strong>{{ $don->MaDon }}</strong></p>
    <p>Trạng thái: <strong>{{ $don->TrangThai }}</strong></p>
    <p>Ngày đặt: {{ date('d/m/Y H:i', strtotime($don->NgayDat)) }}</p>
    <p>Tổng tiền: <strong>{{ number_format($don->TongTien) }} VNĐ</strong></p>
    <a href="{{ route('home') }}" class="btn btn-outline-primary mt-3">Về trang chủ</a>
</div>
@endsection
