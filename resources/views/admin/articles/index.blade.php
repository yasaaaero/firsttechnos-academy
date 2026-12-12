@extends('admin.layout')

@section('title', 'Artikel')

@section('admin.content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Artikel / Berita</h3>

        <a href="{{ route('admin.articles.create') }}" class="btn btn-primary">
            Tambah Artikel
        </a>
    </div>

    <div class="card admin-card">
        <div class="card-body table-responsive">

            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Gambar</th>
                        <th>Judul</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($articles as $a)
                        <tr>
                            <td>
                                @if ($a->image)
                                    <img
                                        class="thumb"
                                        src="{{ asset('storage/' . $a->image) }}"
                                        alt="{{ $a->title }}"
                                    >
                                @endif
                            </td>

                            <td>{{ $a->title }}</td>

                            <td>
                                {{ $a->published_at?->format('d/m/Y') }}
                            </td>

                            <td>
                                {{ $a->is_published ? 'Terbit' : 'Draft' }}
                            </td>

                            <td>
                                <a
                                    class="btn btn-sm btn-warning"
                                    href="{{ route('admin.articles.edit', $a) }}"
                                >
                                    Edit
                                </a>

                                <form
                                    class="d-inline"
                                    method="POST"
                                    action="{{ route('admin.articles.destroy', $a) }}"
                                    onsubmit="return confirm('Hapus artikel?')"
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
                            <td colspan="5" class="text-center">
                                Belum ada artikel.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{ $articles->links() }}

        </div>
    </div>
@endsection