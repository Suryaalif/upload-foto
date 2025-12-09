@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3 class="mb-4">Manajemen Role User</h3>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            @if($users->isEmpty())
                <p class="text-muted">Belum ada user.</p>
            @else
                <table class="table table-striped align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                {{ $user->role }}
                                @if($user->is_blocked)
                                    <span class="badge bg-danger ms-1">Diblokir</span>
                                @endif
                            </td>

                            <td>
                                <!-- FORM UPDATE ROLE -->
                                <form action="{{ route('roles.update', $user->id) }}" method="POST" class="d-flex gap-2">
                                    @csrf
                                    <select name="role" class="form-select form-select-sm" style="width:auto;">
                                        <option value="user" {{ $user->role == 'user' ? 'selected' : '' }}>User</option>
                                        <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                                        <option value="super_admin" {{ $user->role == 'super_admin' ? 'selected' : '' }}>Super Admin</option>
                                    </select>
                                    <button class="btn btn-sm btn-primary">Update</button>
                                </form>

                                <!-- TOMBOL UNLOCK (MUNCUL HANYA JIKA USER DIBLOKIR) -->
                                @if($user->is_blocked)
                                    <form action="{{ route('roles.unlock', $user->id) }}" method="POST" class="mt-2">
                                        @csrf
                                        <button class="btn btn-sm btn-danger">
                                            🔓 Buka Blokir
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
</div>
@endsection
