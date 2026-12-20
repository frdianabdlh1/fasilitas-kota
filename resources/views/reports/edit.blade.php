@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2>Edit Laporan</h2>

    {{-- Form edit juga wajib multipart/form-data --}}
    <form action="{{ route('reports.update', $report) }}"
          method="POST"
          enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Kategori</label>
            <select name="category_id"
                    class="form-select @error('category_id') is-invalid @enderror">
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}"
                        @selected(old('category_id', $report->category_id) == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Judul</label>
            <input type="text" name="title"
                   value="{{ old('title', $report->title) }}"
                   class="form-control @error('title') is-invalid @enderror">
            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="description"
                      class="form-control @error('description') is-invalid @enderror">{{ old('description', $report->description) }}</textarea>
            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Lokasi</label>
            <input type="text" name="location"
                   value="{{ old('location', $report->location) }}"
                   class="form-control @error('location') is-invalid @enderror">
            @error('location') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Foto Bukti</label>

            @if ($report->photo)
                <div class="mb-2">
                    <img src="{{ $report->photo_url }}"
                         alt="Foto saat ini: {{ $report->title }}"
                         class="img-thumbnail"
                         style="max-height: 160px;">
                    <div class="form-text">Foto saat ini. Pilih file baru hanya jika ingin menggantinya.</div>
                </div>
            @endif

            <input type="file" name="photo" id="photo"
                   class="form-control @error('photo') is-invalid @enderror"
                   accept="image/jpeg,image/png">
            @error('photo') <div class="invalid-feedback">{{ $message }}</div> @enderror

            {{-- Preview foto baru sebelum upload --}}
            <img id="photo-preview" alt="Preview foto baru"
                 class="img-thumbnail mt-2 d-none"
                 style="max-height: 200px;">
        </div>

        <button class="btn btn-primary">Update</button>
        <a href="{{ route('reports.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>

<script>
    document.getElementById('photo').addEventListener('change', function (e) {
        const file = e.target.files[0];
        const preview = document.getElementById('photo-preview');

        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.classList.remove('d-none');
        } else {
            preview.classList.add('d-none');
        }
    });
</script>
@endsection