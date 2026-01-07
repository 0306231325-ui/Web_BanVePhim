@extends('layouts.app')

@section('title', $theloai->TenTheLoai)

@push('styles')
<link href="{{ asset('css/theloai_show.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="container mt-4 theloai-show-container">
    <h2 class="mb-4 text-center fw-bold text-orange">
        Phim thuộc thể loại: {{ $theloai->TenTheLoai }}
    </h2>

    @if($phims->isEmpty())
        <p class="text-center text-muted">Hiện chưa có phim nào trong thể loại này.</p>
    @else
    <div class="row">
        @foreach($phims as $phim)
        <div class="col-md-3 mb-4">
            <div class="card movie-card shadow-sm h-100 border-0">
                @if(!empty($phim->Poster))
                    <img src="{{ asset('images/movies/' . $phim->Poster) }}" 
                         class="card-img-top" 
                         alt="{{ $phim->TenPhim }}">
                @else
                    <img src="{{ asset('images/no-image.jpg') }}" 
                         class="card-img-top" 
                         alt="No image">
                @endif
                <div class="card-body text-center">
                    <h6 class="fw-bold text-orange">{{ $phim->TenPhim }}</h6>
                    <p class="text-muted mb-2">Thời lượng: {{ $phim->ThoiLuong }} phút</p>
                    <a href="#" 
                       class="btn btn-orange btn-sm btn-trailer" 
                       data-trailer="{{ $phim->LinkTrailer }}" 
                       data-bs-toggle="modal" 
                       data-bs-target="#trailerModal">
                        Xem Trailer
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>

<!-- Modal hiển thị trailer -->
<div class="modal fade" id="trailerModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content" style="border-radius: 15px; overflow: hidden;">
      <div class="modal-header bg-orange text-white">
        <h5 class="modal-title"> Trailer Phim</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
      </div>
      <div class="modal-body p-0">
        <iframe id="trailerFrame" width="100%" height="480" 
                src="" frameborder="0" allowfullscreen></iframe>
      </div>
    </div>
  </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
  const trailerButtons = document.querySelectorAll('.btn-trailer');
  const trailerFrame = document.getElementById('trailerFrame');
  const trailerModal = document.getElementById('trailerModal');

  trailerButtons.forEach(btn => {
    btn.addEventListener('click', function() {
      const trailerUrl = this.getAttribute('data-trailer');

      // Nếu link là YouTube dạng watch?v= -> đổi sang embed để nhúng
      let embedUrl = trailerUrl;
      if (trailerUrl.includes("watch?v=")) {
  embedUrl = trailerUrl.replace("watch?v=", "embed/");
}


      trailerFrame.src = embedUrl;
    });
  });

  // Khi đóng modal thì dừng video
  trailerModal.addEventListener('hidden.bs.modal', function() {
    trailerFrame.src = "";
  });
});
</script>
@endpush
