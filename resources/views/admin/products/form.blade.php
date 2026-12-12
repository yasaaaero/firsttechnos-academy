@extends('admin.layout')

@section('title', 'Form Produk')

@section('admin.content')

    <h3 class="mb-4">
        {{ $product->exists ? 'Edit Produk' : 'Tambah Produk' }}
    </h3>

    <form
        class="card admin-card"
        method="POST"
        enctype="multipart/form-data"
        action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}"
    >
        <div class="card-body">

            @csrf

            @if ($product->exists)
                @method('PUT')
            @endif

            <div class="mb-3">
                <label class="form-label">Nama Produk</label>

                <input
                    type="text"
                    class="form-control"
                    name="name"
                    value="{{ old('name', $product->name) }}"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Kategori</label>

                <input
                    type="text"
                    class="form-control"
                    name="category"
                    value="{{ old('category', $product->category) }}"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>

                <textarea
                    class="form-control"
                    name="description"
                    required
                >{{ old('description', $product->description) }}</textarea>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Level</label>

                    <input
                        type="text"
                        class="form-control"
                        name="level"
                        value="{{ old('level', $product->level) }}"
                        required
                    >
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Durasi</label>

                    <input
                        type="text"
                        class="form-control"
                        name="duration"
                        value="{{ old('duration', $product->duration) }}"
                        required
                    >
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Harga</label>

                <input
                    type="number"
                    min="0"
                    class="form-control"
                    name="price"
                    value="{{ old('price', $product->price) }}"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Gambar</label>

                <input
                    type="file"
                    class="form-control"
                    name="image"
                    accept="image/*"
                >
            </div>

            @if ($product->image)
                <div class="mb-3">
                    <p class="form-label">Gambar Saat Ini</p>

                    <img
                        src="{{ str_starts_with($product->image, 'images/')
                            ? asset($product->image)
                            : asset('storage/' . $product->image) }}"
                        alt="{{ $product->name }}"
                        class="thumb"
                    >
                </div>
            @endif

            <div class="form-check mb-3">
                <input
                    type="checkbox"
                    class="form-check-input"
                    name="is_active"
                    value="1"
                    id="active"
                    @checked(old('is_active', $product->is_active ?? true))
                >

                <label class="form-check-label" for="active">
                    Produk aktif
                </label>
            </div>

            <button type="submit" class="btn btn-primary">
                Simpan
            </button>

            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
                Batal
            </a>

        </div>
    </form>
@endsection