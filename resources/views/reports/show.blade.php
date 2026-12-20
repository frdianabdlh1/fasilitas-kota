@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">Detail Laporan</h2>

    <div class="row g-4">
        <div class="col-md-5">
            {{-- Foto bukti; memakai gambar default jika tidak ada foto --}}
            <img src="{{ $report->photo_url }}"
                 alt="Foto {{ $report->title }}"
                 class="img-fluid rounded border"
                 style="max-height: 300px;">
        </div>

        <div class="col-md-7">
            <h4>{{ $report->title }}</h4>

            <p class="mb-1">
                <span class="text-muted">Kategori:</span>
                {{ $report->category?->name ?? '-' }}
            </p>
            <p class="mb-1">
                <span class="text-muted">Pelapor:</span>
                {{ $report->user?->name ?? '-' }}
            </p>
            <p class="mb-1">
                <span class="text-muted">Status:</span>
                @if ($report->status === 'pending')
                    <span class="badge text-bg-warning">Menunggu</span>
                @elseif ($report->status === 'process')
                    <span class="badge text-bg-info">Diproses</span>
                @elseif ($report->status === 'done')
                    <span class="badge text-bg-success">Selesai</span>
                @else
                    <span class="badge text-bg-secondary">{{ $report->status }}</span>
                @endif
            </p>
            <p class="mb-3">
                <span class="text-muted">Lokasi:</span>
                {{ $report->location ?? '-' }}
            </p>

            <p>{{ $report->description }}</p>

            @unless ($report->photo)
                <p class="text-muted small">Laporan ini belum memiliki foto bukti.</p>
            @endunless
        </div>
    </div>

    <a href="{{ route('reports.index') }}" class="btn btn-secondary mt-4">Kembali</a>
</div>
@endsection