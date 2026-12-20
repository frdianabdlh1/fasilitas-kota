@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2 class="mb-1">Dashboard</h2>
    <p class="text-muted mb-4">
        @if ($isAdmin)
            Menampilkan statistik <strong>seluruh laporan</strong>.
        @else
            Menampilkan statistik <strong>laporan milikmu</strong>.
        @endif
    </p>

    {{-- ===== Kartu statistik utama ===== --}}
    <div class="row g-3 mb-3">
        <div class="col-md-3">
            <div class="card shadow-sm h-100 border-start border-4 border-primary">
                <div class="card-body">
                    <small class="text-muted">Total Laporan</small>
                    <h2>{{ $totalReports }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm h-100 border-start border-4 border-warning">
                <div class="card-body">
                    <small class="text-muted">Menunggu</small>
                    <h2>{{ $pendingReports }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm h-100 border-start border-4 border-info">
                <div class="card-body">
                    <small class="text-muted">Diproses</small>
                    <h2>{{ $processReports }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm h-100 border-start border-4 border-success">
                <div class="card-body">
                    <small class="text-muted">Selesai</small>
                    <h2>{{ $doneReports }}</h2>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== Kartu challenge ===== --}}
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <small class="text-muted">Laporan Hari Ini</small>
                    <h2>{{ $todayReports }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <small class="text-muted">Kategori Terbanyak</small>
                    @if ($topCategory)
                        <h4 class="mb-0">{{ $topCategory->name }}</h4>
                        <small class="text-muted">{{ $topCategory->reports_count }} laporan</small>
                    @else
                        <h4 class="mb-0">-</h4>
                        <small class="text-muted">Belum ada laporan</small>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- ===== Grafik ===== --}}
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5>Laporan Berdasarkan Status</h5>
                    <div style="height: 320px;">
                        <canvas id="statusChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5>Laporan Berdasarkan Kategori</h5>
                    <div style="height: 320px;">
                        <canvas id="categoryChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== Laporan terbaru ===== --}}
    <div class="card shadow-sm">
        <div class="card-body">
            <h5>Laporan Terbaru</h5>

            <div class="table-responsive">
                <table class="table table-striped align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Pelapor</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse ($latestReports as $report)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <a href="{{ route('reports.show', $report) }}"
                                   class="text-decoration-none">{{ $report->title }}</a>
                            </td>
                            <td>{{ $report->category?->name ?? '-' }}</td>
                            <td>{{ $report->user?->name ?? '-' }}</td>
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
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">Belum ada laporan.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Chart.js (CDN, versi dikunci) --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>

<script>
    // Grafik status: data berasal dari DashboardController lewat @json()
    new Chart(document.getElementById('statusChart'), {
        type: 'bar',
        data: {
            labels: @json($statusLabels),
            datasets: [{
                label: 'Jumlah Laporan',
                data: @json($statusValues),
                backgroundColor: ['#ffc107', '#0dcaf0', '#198754']
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0 }
                }
            }
        }
    });

    // Grafik kategori (batang horizontal)
    new Chart(document.getElementById('categoryChart'), {
        type: 'bar',
        data: {
            labels: @json($categoryLabels),
            datasets: [{
                label: 'Jumlah Laporan',
                data: @json($categoryValues),
                backgroundColor: '#0d6efd'
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                x: {
                    beginAtZero: true,
                    ticks: { precision: 0 }
                }
            }
        }
    });
</script>
@endsection