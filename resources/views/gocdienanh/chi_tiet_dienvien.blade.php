@extends('layouts.app')

@section('title', $dienvien->TenDienVien)

@section('styles')
    <link rel="stylesheet" href="{{ url('css/ct_dienvien.css') }}">
@endsection

@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-md-4">
            <img src="{{ asset('images/DienVien/' . $dienvien->HinhAnh) }}" class="img-fluid">
        </div>
        <div class="col-md-8">
            <h2>{{ $dienvien->TenDienVien }}</h2>
            <p class="mt-3">{{ $dienvien->TieuSu }}</p>

            <h4 class="mt-4">Phim đã tham gia:</h4>
            <ul class="list-group">
                @foreach($dienvien->phims as $phim)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span>{{ $phim->TenPhim }}</span>
                        <small class="text-muted">Vai: {{ $phim->pivot->VaiDien }}</small>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
@endsection
