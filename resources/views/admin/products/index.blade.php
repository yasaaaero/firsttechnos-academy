@extends('admin.layout')

@section('title', 'Produk')

@section('admin.content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Produk / Layanan</h3>

        <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
            Tambah Produk
        </a>
    </div>

    <div class="card admin-card">
        <div class="card-body table-responsive">

            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Gambar</th>
                        <th>Nama</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($products as $p)
                        <tr>
                            <td>
                                @if ($p->image)
                                    <img
                                        class="thumb"
                                        src="{{ str_starts_with($p->image, 'images/')
                                            ? asset($p->image)
                                            : asset('storage/' . $p->image) }}"
                                        alt="{{ $p->name }}"
                                    >
                                @endif
                            </td>

                            <td>{{ $p->name }}</td>
                            <td>{{ $p->category }}</td>

                            <td>
                                Rp {{ number_format($p->price, 0, ',', '.') }}
                            </td>

                            <td>
                                {{ $p->is_active ? 'Aktif' : 'Nonaktif' }}
                            </td>

                            <td>
                                <a
                                    class="btn btn-sm btn-warning"
                                    href="{{ route('admin.products.edit', $p) }}"
                                >
                                    Edit
                                </a>

                                <form
                                    class="d-inline"
                                    method="POST"
                                    action="{{ route('admin.products.destroy', $p) }}"
                                    onsubmit="return confirm('Hapus produk?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-sm btn-danger">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">
                                Belum ada produk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{ $products->links() }}

        </div>
    </div>
@endsection