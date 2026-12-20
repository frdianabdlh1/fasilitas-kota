<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ReportController extends Controller
{
    // READ: daftar laporan + relasi (eager loading)
    public function index()
    {
        $reports = Report::with(['user', 'category'])
            ->latest()
            ->paginate(10);

        return view('reports.index', compact('reports'));
    }

    // CREATE: form tambah laporan
    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('reports.create', compact('categories'));
    }

    // CREATE: validasi, simpan file, simpan path ke database
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'category_id' => ['required', 'exists:categories,id'],
            'location' => ['nullable', 'string', 'max:255'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $path = null;

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')
                ->store('reports', 'public');
        }

        Report::create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'category_id' => $validated['category_id'],
            'location' => $validated['location'] ?? null,
            'user_id' => Auth::id(),
            'status' => 'pending',
            'photo' => $path,
        ]);

        return redirect()
            ->route('reports.index')
            ->with('success', 'Laporan berhasil dibuat.');
    }

    // DETAIL: halaman detail laporan beserta foto bukti
    public function show(Report $report)
    {
        $report->load(['user', 'category']);

        return view('reports.show', compact('report'));
    }

    // EDIT: form edit laporan
    public function edit(Report $report)
    {
        $this->authorizeOwner($report);

        $categories = Category::orderBy('name')->get();

        return view('reports.edit', compact('report', 'categories'));
    }

    // UPDATE: foto lama tetap jika tidak ada foto baru
    public function update(Request $request, Report $report)
    {
        $this->authorizeOwner($report);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'category_id' => ['required', 'exists:categories,id'],
            'location' => ['nullable', 'string', 'max:255'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $report->fill([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'category_id' => $validated['category_id'],
            'location' => $validated['location'] ?? null,
        ]);

        if ($request->hasFile('photo')) {
            // Simpan file baru dulu, baru hapus file lama
            $newPath = $request->file('photo')->store('reports', 'public');

            if ($report->photo) {
                Storage::disk('public')->delete($report->photo);
            }

            $report->photo = $newPath;
        }

        $report->save();

        return redirect()
            ->route('reports.index')
            ->with('success', 'Laporan berhasil diperbarui.');
    }

    // DELETE: hapus record sekaligus file fotonya (tidak ada orphan file)
    public function destroy(Report $report)
    {
        $this->authorizeOwner($report);

        if ($report->photo) {
            Storage::disk('public')->delete($report->photo);
        }

        $report->delete();

        return redirect()
            ->route('reports.index')
            ->with('success', 'Laporan berhasil dihapus.');
    }

    // Admin boleh mengubah semua laporan, User hanya laporan miliknya
    private function authorizeOwner(Report $report): void
    {
        $user = Auth::user();

        abort_unless(
            $user->role === 'admin' || $report->user_id === $user->id,
            403,
            'Kamu hanya dapat mengubah laporan milikmu sendiri.'
        );
    }
}