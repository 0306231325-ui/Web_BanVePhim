@extends('layouts.app')

@section('title', 'Đạo Diễn - Góc Điện Ảnh')

@push('styles')
<link href="{{ asset('css/daodien.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="container py-4">
    <h2 class="text-center mb-4" style="color: orange;">Danh Sách Đạo Diễn</h2>

    <div class="row">
        @foreach($daodiens as $dd)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <img src="{{ asset($dd->HinhAnh) }}"  
                         class="card-img-top" 
                         alt="{{ $dd->TenDaoDien }}">
                    <div class="card-body">
                        <h5 class="card-title text-primary">{{ $dd->TenDaoDien }}</h5>
                        <p class="card-text">
                            {{ Str::limit($dd->TieuSu, 120) }}
                        </p>

                        @if($dd->phims->count() > 0)
                            <h6>Phim đã đạo diễn:</h6>
                            <ul class="list-unstyled">
                                @foreach($dd->phims as $phim)
                                    <li> {{ $phim->TenPhim }}</li>
                                @endforeach
                            </ul>
                        @else
                            <small class="text-muted">Chưa có phim nào</small>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
