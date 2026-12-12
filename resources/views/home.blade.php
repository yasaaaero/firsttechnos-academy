
@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<section class="fta-hero">
    <div class="fta-hero-content">
        <span class="fta-label">
            WELCOME TO FIRSTTECHNOS ACADEMY
        </span>

        <h1>
            WE ARE THE FIRST<br>
            <span>WE ARE THE FUTURE</span>
        </h1>

        <p>
            {{ $profile?->tagline ?? "Discover your potential, develop new skills, and prepare yourself for a brighter future with FTA." }}
        </p>

        <div class="fta-buttons">
            <a href="/product" class="fta-button-primary">
                Explore Our Programs →
            </a>

            <a href="/about" class="fta-button-secondary">
                About Us
            </a>
        </div>
    </div>

    <div class="fta-bottom-note">
        LEARN · GROW · CREATE THE FUTURE
    </div>
</section>

@if(isset($articles) && $articles->isNotEmpty())
<section class="container py-5">
    <h2 class="fw-bold mb-4">Berita Terbaru</h2>

    <div class="row g-4">
        @foreach($articles as $article)
            <div class="col-md-4 col-sm-6">
                <div class="card h-100 shadow-sm border-0">

                    @if($article->image)
                        <img
                            src="{{ asset('storage/' . $article->image) }}"
                            class="card-img-top"
                            alt="{{ $article->title }}"
                            loading="lazy"
                            style="height: 220px; object-fit: cover;"
                        >
                    @endif

                    <div class="card-body">
                        <h5 class="fw-bold">
                            {{ $article->title }}
                        </h5>

                        <p>
                            {{ $article->excerpt }}
                        </p>
                    </div>

                </div>
            </div>
        @endforeach
    </div>
</section>
@endif

@endsection