@extends('admin.layout')

@section('title', 'Form Galeri')

@section('admin.content')

    <h3 class="mb-4">
        {{ $gallery->exists ? 'Edit Foto' : 'Tambah Foto Galeri' }}
    </h3>

    <form
        class="card admin-card"
        method="POST"
        enctype="multipart/form-data"
        action="{{ $gallery->exists ? route('admin.galleries.update', $gallery) : route('admin.galleries.store') }}"
    >
        <div class="card-body">

            @csrf

            @if ($gallery->exists)
                @method('PUT')
            @endif

            <div class="mb-3">
                <label class="form-label">Judul</label>

                <input
                    type="text"
                    class="form-control"
                    name="title"
                    value="{{ old('title', $gallery->title) }}"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>

                <textarea
                    class="form-control"
                    name="description"
                >{{ old('description', $gallery->description) }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Gambar</label>

                <input
                    type="file"
                    class="form-control"
                    name="image"
                    accept="image/*"
                    @required(!$gallery->exists)
                >
            </div>

            @if ($gallery->image)
                <div class="mb-3">
                    <p class="form-label">Gambar Saat Ini</p>

                    <img
                        src="{{ asset('storage/' . $gallery->image) }}"
                        alt="{{ $gallery->title }}"
                        class="thumb"
                    >
                </div>
            @endif

            <button type="submit" class="btn btn-primary">
                Simpan
            </button>

            <a href="{{ route('admin.galleries.index') }}" class="btn btn-secondary">
                Batal
            </a>

        </div>
    </form>

@endsection