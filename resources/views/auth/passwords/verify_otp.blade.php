@extends('layouts.app')

@section('content')
<div class="container col-md-4 mt-5">

    <h3 class="text-center mb-3">Verifikasi OTP</h3>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('password.otp.check') }}">
        @csrf

        <label>Kode OTP</label>
        <input type="number" name="otp" class="form-control mb-3" required>

        <button class="btn btn-success w-100">Verifikasi</button>
    </form>

</div>
@endsection
