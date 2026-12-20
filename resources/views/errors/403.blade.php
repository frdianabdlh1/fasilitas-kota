@extends('layouts.app')

@section('content')
<div class="container py-5 text-center">
    <h1 class="display-4">403</h1>
    <h4 class="mb-3">Akses Ditolak</h4>
    <p class="text-muted">
        {{ $exception->getMessage() ?: 'Kamu tidak memiliki hak akses ke halaman ini.' }}
    </p>
    <a href="{{ route('home') }}" class="btn btn-primary">Kembali ke Beranda</a>
</div>
@endsection