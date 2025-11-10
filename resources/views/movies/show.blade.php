@extends('layouts.fe_master')

@section('content')
<article class="movie-hero" style="--hero-image: url('{{ asset($movie['image']) }}');">
    <div class="movie-hero__overlay"></div>
    <div class="container-fluid movie-hero__content">
        <div class="movie-hero__details">
            <span class="movie-hero__label">Filme</span>
            <h1 class="movie-hero__title">{{ $movie['title'] }}</h1>
            <ul class="movie-meta">
                <li>{{ $movie['year'] }}</li>
                <li>{{ $movie['rating'] }}</li>
                <li>{{ $movie['runtime'] }}</li>
                <li>{{ implode(' • ', $movie['genres']) }}</li>
            </ul>
            <p class="movie-hero__synopsis">{{ $movie['synopsis'] }}</p>
            <div class="movie-hero__actions">
                <a class="cta-button" href="#">Assistir</a>
                <a class="cta-button cta-button--secondary" href="{{ route('home') }}">Voltar ao Início</a>
                @auth
                    @if ($isFavorite)
                        <form class="favorite-form" method="POST" action="{{ route('movies.favorite.destroy', $movie['slug']) }}">
                            @csrf
                            @method('DELETE')
                            <button class="cta-button cta-button--secondary favorite-toggle" type="submit">
                                Remover dos Favoritos
                            </button>
                        </form>
                    @else
                        <form class="favorite-form" method="POST" action="{{ route('movies.favorite.store', $movie['slug']) }}">
                            @csrf
                            <button class="cta-button favorite-toggle" type="submit">
                                Adicionar aos Favoritos
                            </button>
                        </form>
                    @endif
                @else
                    <a class="cta-button cta-button--ghost" href="{{ route('login') }}">Entrar para adicionar</a>
                @endauth
            </div>
        </div>
    </div>
</article>

<section class="container-fluid movie-detail">
    <div class="movie-detail__panel">
        <h2>Elenco</h2>
        <p>{{ implode(', ', $movie['cast']) }}</p>
    </div>

    <div class="movie-detail__panel">
        <h2>Sintonia ISTEC</h2>
        <p>
            Conteúdo selecionado pela comunidade ISTECFLIX para inspirar projetos académicos com foco em tecnologia,
            inovação e criatividade.
        </p>
    </div>
</section>

@if ($relatedMovies->isNotEmpty())
    <section class="container-fluid movie-section">
        <h2>Continuar a Ver</h2>
        <div class="movie-row">
            @foreach ($relatedMovies as $related)
                <a class="movie" href="{{ route('movies.show', $related['slug']) }}">
                    <img src="{{ asset($related['image']) }}" alt="{{ $related['title'] }}">
                </a>
            @endforeach
        </div>
    </section>
@endif
@endsection
