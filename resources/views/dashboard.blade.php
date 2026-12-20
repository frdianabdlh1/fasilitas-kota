@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2>Dashboard</h2>

    <div class="card mt-3">
        <div class="card-body">
            <h5>Halo, {{ auth()->user()->name }}!</h5>
            <p class="mb-3">
                Kamu login sebagai
                <span class="badge text-bg-primary">{{ auth()->user()->role }}</span>
            </p>

            <a href="{{ route('reports.index') }}" class="btn btn-primary">Lihat Laporan</a>
            <a href="{{ route('reports.create') }}" class="btn btn-outline-primary">Buat Laporan</a>

            @if (auth()->user()->role === 'admin')
                <a href="{{ route('admin.kategori.index') }}"
                   class="btn btn-warning">Kelola Kategori</a>
            @endif
        </div>
    </div>
</div>
@endsection