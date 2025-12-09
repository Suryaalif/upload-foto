@extends('layouts.app')

@section('content')
<div class="container col-md-4 mt-5">

    <h3 class="text-center mb-3">Reset Password</h3>

    <form method="POST" action="{{ route('password.reset.otp') }}">
        @csrf

        <label>Password Baru</label>
        <input type="password" name="password" class="form-control mb-3" required>

        <label>Konfirmasi Password</label>
        <input type="password" name="password_confirmation" class="form-control mb-3" required>

        <button class="btn btn-primary w-100">Reset Password</button>
    </form>

</div>
@endsection
