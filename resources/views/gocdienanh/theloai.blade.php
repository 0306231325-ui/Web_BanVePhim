@extends('layouts.app')

@section('title', 'Thể Loại Phim')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/theloai.css') }}">
@endpush

@section('content')
<div class="container mt-4 theloai-container">
    <h2 class="mb-4 text-center fw-bold">THỂ LOẠI PHIM</h2>

    <div class="row">
        @foreach($theloais as $tl)
        <div class="col-md-4 mb-4">
            <a href="{{ route('theloai.show', $tl->MaTheLoai) }}" class="text-decoration-none text-orange">
                <div class="card shadow-sm h-100 border-0 hover-card text-center py-4">
                    <div class="card-body">
                        <h5 class="card-title text-uppercase fw-bold mb-3">
                            {{ $tl->TenTheLoai }}
                        </h5>
                        
                    </div>
                </div>
            </a>
        </div>
        @endforeach
    </div>
</div>
@endsection
