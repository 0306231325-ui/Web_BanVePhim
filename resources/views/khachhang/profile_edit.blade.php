@extends('layouts.app')

@section('title', 'Chỉnh sửa thông tin cá nhân')

@section('content')
<div class="container py-5">
    <div class="profile-container shadow-lg p-4 bg-white rounded-4 mx-auto" style="max-width: 600px;">
        <h3 class="fw-bold text-warning text-center mb-3">Chỉnh sửa thông tin</h3>

        {{-- ✅ Hiển thị thông báo cập nhật thành công --}}
        @if (session('success'))
            <div id="success-message" 
                 class="alert alert-success text-center fw-semibold py-2 mb-4 rounded-3 shadow-sm">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('profile.update') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="fw-semibold text-dark">Họ và tên</label>
                <input type="text" name="HoTen" value="{{ old('HoTen', $kh->HoTen) }}" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="fw-semibold text-dark">Email</label>
                <input type="email" name="Email" value="{{ old('Email', $kh->Email) }}" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="fw-semibold text-dark">Số điện thoại</label>
                <input type="text" name="SoDienThoai" value="{{ old('SoDienThoai', $kh->SoDienThoai) }}" class="form-control">
            </div>

            <div class="text-center mt-4">
                <button type="submit" class="btn btn-success px-4 fw-semibold">Lưu thay đổi</button>
                <a href="{{ route('profile.show') }}" class="btn btn-secondary px-4 fw-semibold">Hủy</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
    <script src="{{ asset('js/profile.js') }}"></script>
@endpush
