@extends('admin.layout')

@section('title', 'Galeri')

@section('admin.content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Galeri</h3>

        <a href="{{ route('admin.galleries.create') }}" class="btn btn-primary">
            Tambah Foto
        </a>
    </div>

    <div class="row g-3">

        @forelse ($galleries as $g)
            <div class="col-sm-6 col-lg-4">
                <div class="card admin-card h-100">

                    <img
                        src="{{ asset('storage/' . $g->image) }}"
                        class="card-img-top"
                        alt="{{ $g->title }}"
                        style="height: 190px; object-fit: cover;"
                    >

                    <div class="card-body">

                        <h5>{{ $g->title }}</h5>

                        <p>{{ $g->description }}</p>

                        <a
                            class="btn btn-sm btn-warning"
                            href="{{ route('admin.galleries.edit', $g) }}"
                        >
                            Edit
                        </a>

                        <form
                            class="d-inline"
                            method="POST"
                            action="{{ route('admin.galleries.destroy', $g) }}"
                            onsubmit="return confirm('Hapus foto?')"
                        >
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-sm btn-danger">
                                Hapus
                            </button>
                        </form>

                    </div>
                </div>
            </div>

        @empty
            <div class="col-12 text-center">
                Belum ada foto galeri.
            </div>
        @endforelse

    </div>

    {{ $galleries->links() }}
@endsection