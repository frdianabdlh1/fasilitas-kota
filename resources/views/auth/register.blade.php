@extends('layouts.app')

@section('content')
<div class="container py-4" style="max-width: 560px">
    <h3>Daftar Akun</h3>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="mb-3">
            <label>Nama</label>
            <input class="form-control @error('name') is-invalid @enderror"
                   name="name" value="{{ old('name') }}">
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email"
                   class="form-control @error('email') is-invalid @enderror"
                   name="email" value="{{ old('email') }}">
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input type="password"
                   class="form-control @error('password') is-invalid @enderror"
                   name="password">
            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label>Konfirmasi Password</label>
            <input type="password" class="form-control"
                   name="password_confirmation">
        </div>

        <button class="btn btn-primary">Daftar</button>
    </form>
</div>
@endsection