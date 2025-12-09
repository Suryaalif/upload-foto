@extends('layouts.app')

@section('content')
<div class="container py-4">

    <!-- HEADER -->
    <div class="text-center mb-4">
        <h2 class="fw-bold">📸 Galeri Foto</h2>
        <p class="text-muted">Upload, filter, dan download foto.</p>
    </div>

    <!-- FORM UPLOAD -->
    <div class="row justify-content-center mb-4">
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white text-center">
                    Upload Foto Baru
                </div>
                <div class="card-body">

                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger">{{ $errors->first() }}</div>
                    @endif

                    <form action="{{ route('photos.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- KATEGORI -->
                        <div class="mb-3">
                            <label class="form-label">Kategori</label>
                            <div class="d-flex gap-2">
                                <select name="category_id" class="form-select" style="flex:1;">
                                    <option value="">-- Pilih Kategori --</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                    @endforeach
                                </select>

                                @if(auth()->user()->isAdmin())
                                <button type="button" class="btn btn-success"
                                        data-bs-toggle="modal"
                                        data-bs-target="#addCategoryModal">
                                    +
                                </button>
                                @endif
                            </div>
                        </div>

                        <!-- FOTO -->
                        <div class="mb-3">
                            <label class="form-label">Pilih Foto</label>
                            <input type="file" name="photo" class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Upload</button>

                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- FILTER -->
    <div class="mb-3 d-flex flex-wrap gap-2">
        <a href="{{ route('photos.index') }}"
           class="btn btn-sm {{ isset($selectedCategory) ? 'btn-outline-secondary' : 'btn-secondary' }}">
           Semua
        </a>

        @foreach ($categories as $cat)
            <a href="{{ route('photos.filter', $cat->id) }}"
               class="btn btn-sm {{ isset($selectedCategory) && $selectedCategory->id == $cat->id 
                    ? 'btn-primary text-white' : 'btn-outline-primary' }}">
                {{ $cat->name }}
            </a>
        @endforeach
    </div>

    <h5 class="fw-bold mb-3">Koleksi Foto ({{ $photos->total() }})</h5>

    <!-- GRID FOTO -->
    <div class="row g-3">
        @forelse($photos as $photo)
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card shadow-sm border-0 position-relative">

                <!-- BADGE KATEGORI -->
                @if($photo->category)
                <span class="badge bg-primary position-absolute m-2" style="top:0; left:0; z-index:998;">
                    {{ $photo->category->name }}
                </span>
                @endif

                <!-- GAMBAR -->
                <img src="{{ asset('storage/photos/' . $photo->filename) }}"
                     class="card-img-top"
                     style="height:180px;object-fit:cover;cursor:pointer;"
                     data-bs-toggle="modal"
                     data-bs-target="#lightbox{{ $photo->id }}">

                <!-- AKSI -->
                <div class="card-body p-2">
                    <div class="d-grid gap-1 mt-2">
                        <a href="{{ route('photos.download', $photo->id) }}" 
                           class="btn btn-sm btn-outline-primary">
                           Download
                        </a>

                        @if(auth()->user()->isAdmin())
                        <button class="btn btn-sm btn-outline-danger"
                                data-bs-toggle="modal"
                                data-bs-target="#deleteModal{{ $photo->id }}">
                            Hapus
                        </button>
                        @endif
                    </div>
                </div>

            </div>
        </div>

        <!-- LIGHTBOX -->
        <div class="modal fade" id="lightbox{{ $photo->id }}">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content bg-dark">
                    <div class="modal-body text-center p-0">
                        <img src="{{ asset('storage/photos/'.$photo->filename) }}"
                             class="img-fluid"
                             style="max-height:90vh;object-fit:contain;">
                    </div>
                </div>
            </div>
        </div>

        <!-- DELETE MODAL -->
        @if(auth()->user()->isAdmin())
        <div class="modal fade" id="deleteModal{{ $photo->id }}">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">

                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title">Hapus Foto</h5>
                        <button class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        Yakin ingin menghapus foto ini?
                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>

                        <form action="{{ route('photos.destroy', $photo->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger">Hapus</button>
                        </form>
                    </div>

                </div>
            </div>
        </div>
        @endif

        @empty
            <p class="text-center text-muted">Belum ada foto.</p>
        @endforelse
    </div>

    <!-- PAGINATION -->
    @if($photos->hasPages())
        <div class="d-flex justify-content-center mt-3">
            {{ $photos->links() }}
        </div>
    @endif

</div>

@endsection
