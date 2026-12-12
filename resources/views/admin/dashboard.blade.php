@extends('admin.layout')

@section('title', 'Dashboard')

@section('admin.content')

    <h3 class="fw-bold mb-1">
        Dashboard Administrator
    </h3>

    <p class="text-secondary mb-4">
        Ringkasan pengelolaan FirstTechnos Academy.
    </p>

    <div class="row g-3">

        @foreach ([
            ['Artikel / Berita', $articleCount],
            ['Produk / Layanan', $productCount],
            ['Galeri', $galleryCount],
            ['Profil Perusahaan', $profileCount],
        ] as $item)

            <div class="col-sm-6 col-xl-3">
                <div class="card admin-card">
                    <div class="card-body">

                        <p class="text-secondary mb-2">
                            {{ $item[0] }}
                        </p>

                        <h2 class="fw-bold">
                            {{ $item[1] }}
                        </h2>

                    </div>
                </div>
            </div>

        @endforeach

    </div>

    <div class="card admin-card mt-4">
        <div class="card-body">

            <h5>Selamat datang di Admin Panel</h5>

            <p class="text-secondary mb-0">
                Gunakan menu di sebelah kiri untuk mengelola konten website.
            </p>

        </div>
    </div>
@endsection