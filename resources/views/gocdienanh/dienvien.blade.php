@extends('layouts.app')

@section('title', 'Danh sách Diễn Viên')

@section('content')
<link rel="stylesheet" href="{{ asset('css/dienvien.css') }}">

<div class="container mt-4">
    <h2 class="text-center mb-4 text-orange">Danh Sách Diễn Viên</h2>

    <div class="row">
        @foreach($dienviens as $dv)
            <div class="col-md-3 mb-4">
                <div class="card dienvien-card shadow-sm h-100">
                    <img src="{{ asset('images/DienVien/' . $dv->HinhAnh) }}"
                         class="card-img-top dienvien-img"
                         alt="{{ $dv->TenDienVien }}">
                    <div class="card-body text-center">
                        <h5 class="card-title text-orange">{{ $dv->TenDienVien }}</h5>
                        <a href="{{ route('dienvien.show', $dv->MaDienVien) }}" 
                           class="btn btn-outline-orange w-100">
                            Xem chi tiết
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
