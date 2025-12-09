@extends('layouts.app')

@section('content')
<div class="container py-4">

    <h2 class="fw-bold mb-4">
        ⭐ Foto Favorit Saya
        <span class="badge bg-warning text-dark">{{ $photos->count() }}</span>
    </h2>

    <div class="row g-3">
        @forelse($photos as $photo)
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card shadow-sm border-0 position-relative">

                    <img src="{{ asset('storage/photos/'.$photo->filename) }}"
                         class="card-img-top"
                         style="height:180px;object-fit:cover;cursor:pointer;">

                    <div class="card-body text-center">
                        <a href="{{ route('photos.download', $photo->id) }}"
                           class="btn btn-outline-primary btn-sm w-100">
                           Download
                        </a>
                    </div>

                </div>
            </div>
        @empty
            <p class="text-muted text-center mt-5">Belum ada foto favorit.</p>
        @endforelse
    </div>

</div>
@endsection
