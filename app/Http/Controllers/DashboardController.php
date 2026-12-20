<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Report;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $isAdmin = $user->role === 'admin';

        // Challenge "Dashboard User":
        // Admin melihat semua laporan, User hanya melihat laporan miliknya.
        $scope = fn () => $isAdmin
            ? Report::query()
            : Report::where('user_id', $user->id);

        // ===== Statistik utama (Langkah 3) =====
        $totalReports   = $scope()->count();
        $pendingReports = $scope()->where('status', 'pending')->count();
        $processReports = $scope()->where('status', 'process')->count();
        $doneReports    = $scope()->where('status', 'done')->count();

        // Challenge "Laporan Hari Ini"
        $todayReports = $scope()->whereDate('created_at', today())->count();

        // ===== Laporan per status untuk grafik (Langkah 4) =====
        $statusCounts = $scope()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $statusKeys   = ['pending', 'process', 'done'];
        $statusLabels = ['Menunggu', 'Diproses', 'Selesai'];

        // Status yang belum punya data tetap bernilai 0
        $statusValues = collect($statusKeys)
            ->map(fn ($status) => $statusCounts->get($status, 0))
            ->values()
            ->all();

        // ===== Laporan per kategori (Langkah 5) =====
        $categories = Category::withCount(['reports' => function ($query) use ($isAdmin, $user) {
            if (! $isAdmin) {
                $query->where('user_id', $user->id);
            }
        }])
            ->orderByDesc('reports_count')
            ->get();

        $categoryLabels = $categories->pluck('name')->values()->all();
        $categoryValues = $categories->pluck('reports_count')->values()->all();

        // Challenge "Kategori Terbanyak" (null jika belum ada laporan)
        $topCategory = $categories->first();

        if ($topCategory && $topCategory->reports_count === 0) {
            $topCategory = null;
        }

        // ===== Lima laporan terbaru (Langkah 6) =====
        $latestReports = $scope()
            ->with(['category', 'user'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.index', compact(
            'isAdmin',
            'totalReports',
            'pendingReports',
            'processReports',
            'doneReports',
            'todayReports',
            'statusLabels',
            'statusValues',
            'categoryLabels',
            'categoryValues',
            'topCategory',
            'latestReports'
        ));
    }
}