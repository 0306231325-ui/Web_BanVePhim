
@extends('layouts.app')

@section('title', 'Thông tin cá nhân')

@push('styles')
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/profile.css') }}">
@endpush

@section('content')
<div class="container py-5">
    <div class="profile-container shadow-lg p-4 bg-white rounded-4 mx-auto">
        <div class="text-center mb-4">
            <div class="profile-icon bg-warning bg-opacity-25 text-warning d-inline-flex justify-content-center align-items-center rounded-circle mb-3">
                <i class="bi bi-person-fill fs-1"></i>
            </div>
            <h3 class="fw-bold text-warning">Thông tin cá nhân</h3>
        </div>

        <div class="profile-info">
            <div class="mb-3">
                <label class="fw-semibold text-dark">Họ và tên:</label>
                <p class="text-secondary">{{ $kh->HoTen }}</p>
            </div>

            <div class="mb-3">
                <label class="fw-semibold text-dark">Email:</label>
                <p class="text-secondary">{{ $kh->Email }}</p>
            </div>

            <div class="mb-3">
                <label class="fw-semibold text-dark">Số điện thoại:</label>
                <p class="text-secondary">{{ $kh->SoDienThoai ?? 'Chưa cập nhật' }}</p>
            </div>

            <div class="mb-3">
                <label class="fw-semibold text-dark">Ngày tạo tài khoản:</label>
                <p class="text-secondary">{{ \Carbon\Carbon::parse($kh->NgayTao)->format('d/m/Y H:i') }}</p>
            </div>

            <div class="mb-3">
                <label class="fw-semibold text-dark">Trạng thái:</label>
                <p class="text-secondary">{{ $kh->TrangThai ? 'Hoạt động' : 'Bị khóa' }}</p>
            </div>

            <div class="text-center mt-4">
                <a href="{{ route('profile.edit') }}" class="btn btn-warning text-white fw-semibold px-4 py-2 rounded-3 shadow-sm">
    <i class="bi bi-pencil-fill me-1"></i> Chỉnh sửa thông tin
</a>

            </div>
        </div>
    </div>
</div>
@endsection

