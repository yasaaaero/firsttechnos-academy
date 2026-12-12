@extends('layouts.app')

@section('title', 'About')

@section('content')
<div class="about-section">

    <div class="about-header mb-4">
        <h1 class="fw-bold">
            {{ $profile?->name ?? 'About FirstTechnos Academy' }}
        </h1>

        @if($profile?->tagline)
            <p class="lead mt-3 mb-0">
                {{ $profile->tagline }}
            </p>
        @endif
    </div>

    <div class="about-description mb-4">
        <p class="lead">
            {{ $profile?->about ?? 'FirstTechnos Academy adalah tempat belajar bahasa Inggris, calistung, matematika, dan coding.' }}
        </p>
    </div>

    @if($profile?->vision)
        <div class="about-item mb-4">
            <h3 class="fw-bold mb-2">Visi</h3>
            <p>{{ $profile->vision }}</p>
        </div>
    @endif

    @if($profile?->mission)
        <div class="about-item mb-4">
            <h3 class="fw-bold mb-2">Misi</h3>
            <p>{{ $profile->mission }}</p>
        </div>
    @endif

    @if($profile?->address || $profile?->phone || $profile?->email)
        <div class="about-contact mt-5">
            <h3 class="fw-bold mb-3">Informasi Kontak</h3>

            @if($profile?->address)
                <p><strong>Alamat:</strong> {{ $profile->address }}</p>
            @endif

            @if($profile?->phone)
                <p><strong>Telepon:</strong> {{ $profile->phone }}</p>
            @endif

            @if($profile?->email)
                <p><strong>Email:</strong> {{ $profile->email }}</p>
            @endif
        </div>
    @endif

</div>
@endsection