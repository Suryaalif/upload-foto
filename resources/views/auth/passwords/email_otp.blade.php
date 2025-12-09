@extends('layouts.app')

@section('content')
<div class="container col-md-4 mt-5">

    <h3 class="text-center mb-3">Lupa Password</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form method="POST" action="{{ route('password.otp.send') }}">
        @csrf

        <label>Email</label>
        <input type="email" name="email" class="form-control mb-3" required>

        <button class="btn btn-primary w-100">Kirim OTP</button>
    </form>

</div>
@endsection
