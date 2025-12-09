@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3 class="mb-4">Manajemen Kategori</h3>

    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-success text-white">
                    Tambah Kategori
                </div>
                <div class="card-body">
                    <form action="{{ route('categories.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Nama Kategori</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <button class="btn btn-success w-100">Simpan</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8 mt-3 mt-md-0">
            <div class="card shadow-sm border-0">
                <div class="card-header">
                    Daftar Kategori
                </div>
                <div class="card-body">
                    @if($categories->isEmpty())
                        <p class="text-muted">Belum ada kategori.</p>
                    @else
                        <table class="table table-sm align-middle">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Nama</th>
                                    <th>Jumlah Foto</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($categories as $cat)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $cat->name }}</td>
                                    <td>{{ $cat->photos_count }}</td>
                                    <td>
                                        <form action="{{ route('categories.destroy', $cat->id) }}" method="POST"
                                              onsubmit="return confirm('Hapus kategori ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
