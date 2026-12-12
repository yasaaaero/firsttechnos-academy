@extends('layouts.app')

@section('title', 'Gallery')

@section('content')
<div class="gallery-section">

    <div class="text-center mb-5 gallery-header">
        <h1 class="fw-bold">Our Gallery</h1>
        <p class="lead">
            Dokumentasi kegiatan FirstTechnos Academy.
        </p>
    </div>

    <div class="row g-4">

        @forelse ($galleries as $gallery)
            <div class="col-lg-4 col-md-6 col-sm-6">
                <div class="card gallery-card h-100">

                    <img
                        src="{{ asset('storage/' . $gallery->image) }}"
                        class="card-img-top gallery-image"
                        alt="{{ $gallery->title }}"
                    >

                    <div class="card-body">
                        <h5 class="card-title fw-bold">
                            {{ $gallery->title }}
                        </h5>

                        @if ($gallery->description)
                            <p class="card-text">
                                {{ $gallery->description }}
                            </p>
                        @endif
                    </div>

                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="gallery-empty text-center">
                    <h4>Belum Ada Foto Galeri</h4>
                    <p>Dokumentasi kegiatan akan ditampilkan di sini.</p>
                </div>
            </div>
        @endforelse

    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $galleries->links() }}
    </div>

</div>
@endsection
