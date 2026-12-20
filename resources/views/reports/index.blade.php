@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between mb-3">
        <h2>Daftar Laporan</h2>
        <a href="{{ route('reports.create') }}" class="btn btn-primary">Tambah Laporan</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th>Foto</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Pelapor</th>
                    <th>Lokasi</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($reports as $report)
                <tr>
                    <td>
                        {{-- Thumbnail; memakai gambar default jika tidak ada foto --}}
                        <img src="{{ $report->photo_url }}"
                             alt="Foto {{ $report->title }}"
                             class="img-thumbnail"
                             style="width: 64px; height: 64px; object-fit: cover;">
                    </td>
                    <td>{{ $report->title }}</td>
                    <td>{{ $report->category?->name ?? '-' }}</td>
                    <td>{{ $report->user?->name ?? '-' }}</td>
                    <td>{{ $report->location ?? '-' }}</td>
                    <td>
                        @if ($report->status === 'pending')
                            <span class="badge text-bg-warning">Menunggu</span>
                        @elseif ($report->status === 'process')
                            <span class="badge text-bg-info">Diproses</span>
                        @elseif ($report->status === 'done')
                            <span class="badge text-bg-success">Selesai</span>
                        @else
                            <span class="badge text-bg-secondary">{{ $report->status }}</span>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('reports.show', $report) }}"
                               class="btn btn-info btn-sm">Detail</a>

                            {{-- Edit/Hapus hanya untuk Admin atau pemilik laporan --}}
                            @if (auth()->user()->role === 'admin' || $report->user_id === auth()->id())
                                <a href="{{ route('reports.edit', $report) }}"
                                   class="btn btn-warning btn-sm">Edit</a>

                                <form action="{{ route('reports.destroy', $report) }}"
                                      method="POST"
                                      onsubmit="return confirm('Hapus laporan ini beserta fotonya?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Belum ada laporan.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{ $reports->links() }}
</div>
@endsection