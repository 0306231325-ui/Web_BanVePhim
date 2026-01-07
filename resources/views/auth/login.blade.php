@extends('layouts.app')

@section('title', 'Đăng nhập / Đăng ký - Movie App')

@section('content')
<div class="page-wrapper d-flex align-items-center justify-content-center">

  {{-- ==== 🔔 THÔNG BÁO TOÀN CỤC ==== --}}
  @if(session('success'))
    <div class="alert alert-success text-center global-alert">{{ session('success') }}</div>
  @elseif(session('error'))
    <div class="alert alert-danger text-center global-alert">{{ session('error') }}</div>
  @elseif(session('login_error'))
    <div class="alert alert-danger text-center global-alert">{{ session('login_error') }}</div>
  @endif

  <div class="container-auth" id="containerAuth">
    
    {{-- ==== FORM ĐĂNG KÝ ==== --}}
    <div class="form-container sign-up-container">
      <form method="POST" action="{{ route('register.user') }}">
        @csrf
        <h2>Đăng ký tài khoản</h2>

        {{-- Validation lỗi --}}
        @if ($errors->any())
          <div class="alert alert-danger mb-3 form-alert">
            <ul class="mb-0">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <input type="text" name="tenDangNhap" placeholder="Tên đăng nhập" required />
        <input type="text" name="hoTen" placeholder="Họ và tên" required />
        <input type="email" name="email" placeholder="Email" required />
        <input type="text" name="soDienThoai" placeholder="Số điện thoại" />
        <input type="password" name="password" placeholder="Mật khẩu (≥ 6 ký tự)" required minlength="6" />

        <button type="submit" class="btn-submit">Đăng ký</button>
      </form>
    </div>

    {{-- ==== FORM ĐĂNG NHẬP ==== --}}
    <div class="form-container sign-in-container">
      <form method="POST" action="{{ route('login.user') }}">
        @csrf
        <h2>Đăng nhập</h2>

        <input type="text" name="tenDangNhap" placeholder="Tên đăng nhập" required />
        <input type="password" name="password" placeholder="Mật khẩu" required />
        <a href="#">Quên mật khẩu?</a>
        <button type="submit" class="btn-submit">Đăng nhập</button>
      </form>
    </div>

    {{-- ==== OVERLAY ==== --}}
    <div class="overlay-container">
      <div class="overlay">

        {{-- 🎥 VIDEO NỀN ĐỘNG --}}
        <video autoplay loop muted playsinline class="overlay-bg">
          <source src="{{ asset('videos/nen.mp4') }}" type="video/mp4">
        </video>

        <div class="overlay-panel overlay-left">
          <h2>Chào mừng trở lại!</h2>
          <p>Bạn đã có tài khoản?</p>
          <button class="ghost" id="signIn">Đăng nhập</button>
        </div>
        <div class="overlay-panel overlay-right">
          <h2>Xin chào!</h2>
          <p>Bạn chưa có tài khoản?</p>
          <button class="ghost" id="signUp">Đăng ký</button>
        </div>
      </div>
    </div>

  </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/login.css') }}">


@endpush

@push('scripts')
<script>
  document.body.dataset.success = "{{ session('success') ? 'true' : 'false' }}";
  document.body.dataset.registered = "{{ session('registered') ? 'true' : 'false' }}";
</script>
<script src="{{ asset('js/login.js') }}"></script>
@endpush
