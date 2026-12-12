@extends('admin.layout')

@section('title', 'Form Artikel')

@section('admin.content')

    <h3 class="mb-4">
        {{ $article->exists ? 'Edit Artikel' : 'Tambah Artikel' }}
    </h3>

    <form
        class="card admin-card"
        method="POST"
        enctype="multipart/form-data"
        action="{{ $article->exists ? route('admin.articles.update', $article) : route('admin.articles.store') }}"
    >
        <div class="card-body">

            @csrf

            @if ($article->exists)
                @method('PUT')
            @endif

            <div class="mb-3">
                <label class="form-label">Judul</label>

                <input
                    type="text"
                    class="form-control"
                    name="title"
                    value="{{ old('title', $article->title) }}"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Ringkasan</label>

                <textarea
                    class="form-control"
                    name="excerpt"
                >{{ old('excerpt', $article->excerpt) }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Isi Artikel</label>

                <textarea
                    class="form-control"
                    name="content"
                    rows="8"
                    required
                >{{ old('content', $article->content) }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal Publikasi</label>

                <input
                    type="date"
                    class="form-control"
                    name="published_at"
                    value="{{ old('published_at', $article->published_at?->format('Y-m-d')) }}"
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

            @if ($article->image)
                <div class="mb-3">
                    <p class="form-label">Gambar Saat Ini</p>

                    <img
                        src="{{ asset('storage/' . $article->image) }}"
                        alt="{{ $article->title }}"
                        class="thumb"
                    >
                </div>
            @endif

            <div class="form-check mb-3">
                <input
                    type="checkbox"
                    class="form-check-input"
                    name="is_published"
                    value="1"
                    id="published"
                    @checked(old('is_published', $article->is_published))
                >

                <label class="form-check-label" for="published">
                    Publikasikan artikel
                </label>
            </div>

            <button type="submit" class="btn btn-primary">
                Simpan
            </button>

            <a href="{{ route('admin.articles.index') }}" class="btn btn-secondary">
                Batal
            </a>

        </div>
    </form>
@endsection