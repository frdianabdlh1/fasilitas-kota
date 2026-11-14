<?php

namespace App\Http\Controllers;

use App\Models\Report;

class ReportController extends Controller
{
    public function index()
    {
        $reports = Report::with(['user', 'category'])
            ->latest()
            ->paginate(10);

        return view('reports.index', compact('reports'));
    }
}