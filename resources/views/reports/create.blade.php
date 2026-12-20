@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2>Tambah Laporan</h2>

    <p class="text-muted">
        Pelapor: <strong>{{ auth()->user()->name }}</strong> (otomatis dari akun yang login)
    </p>

    {{-- enctype wajib agar browser mengirim file sebagai uploaded file --}}
    <form action="{{ route('reports.store') }}"
          method="POST"
          enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label class="form-label">Kategori</label>
            <select name="category_id"
                    class="form-select @error('category_id') is-invalid @enderror">
                <option value="">-- Pilih kategori --</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}"
                        @selected(old('category_id') == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Judul</label>
            <input type="text" name="title" value="{{ old('title') }}"
                   class="form-control @error('title') is-invalid @enderror">
            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="description"
                      class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Lokasi</label>
            <input type="text" name="location" value="{{ old('location') }}"
                   class="form-control @error('location') is-invalid @enderror">
            @error('location') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Foto Bukti (opsional, JPG/PNG maks. 2 MB)</label>
            <input type="file" name="photo" id="photo"
                   class="form-control @error('photo') is-invalid @enderror"
                   accept="image/jpeg,image/png">
            @error('photo') <div class="invalid-feedback">{{ $message }}</div> @enderror

            {{-- Preview sebelum upload --}}
            <img id="photo-preview" alt="Preview foto"
                 class="img-thumbnail mt-2 d-none"
                 style="max-height: 200px;">
        </div>

        <button class="btn btn-primary">Simpan</button>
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