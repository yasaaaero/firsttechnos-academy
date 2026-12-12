@extends('admin.layout')

@section('title', 'Profil Perusahaan')

@section('admin.content')

    <h3 class="mb-4">Profil Perusahaan</h3>

    <form
        class="card admin-card"
        method="POST"
        enctype="multipart/form-data"
        action="{{ route('admin.profile.update') }}"
    >
        <div class="card-body">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama Perusahaan</label>

                <input
                    type="text"
                    class="form-control"
                    name="name"
                    value="{{ old('name', $profile->name) }}"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Tagline</label>

                <input
                    type="text"
                    class="form-control"
                    name="tagline"
                    value="{{ old('tagline', $profile->tagline) }}"
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Tentang</label>

                <textarea
                    class="form-control"
                    name="about"
                    rows="4"
                >{{ old('about', $profile->about) }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Visi</label>

                <textarea
                    class="form-control"
                    name="vision"
                >{{ old('vision', $profile->vision) }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Misi</label>

                <textarea
                    class="form-control"
                    name="mission"
                >{{ old('mission', $profile->mission) }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Alamat</label>

                <textarea
                    class="form-control"
                    name="address"
                >{{ old('address', $profile->address) }}</textarea>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Telepon</label>

                    <input
                        type="text"
                        class="form-control"
                        name="phone"
                        value="{{ old('phone', $profile->phone) }}"
                    >
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Email</label>

                    <input
                        type="email"
                        class="form-control"
                        name="email"
                        value="{{ old('email', $profile->email) }}"
                    >
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Logo</label>

                <input
                    type="file"
                    class="form-control"
                    name="logo"
                    accept="image/*"
                >
            </div>

            @if ($profile->logo)
                <div class="mb-3">
                    <p class="form-label">Logo Saat Ini</p>

                    <img
                        src="{{ asset('storage/' . $profile->logo) }}"
                        alt="Logo {{ $profile->name }}"
                        style="max-width: 180px; max-height: 120px; object-fit: contain;"
                    >
                </div>
            @endif

            <button type="submit" class="btn btn-primary">
                Simpan Profil
            </button>

        </div>
    </form>
@endsection