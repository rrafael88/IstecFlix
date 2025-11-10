@extends('layouts.fe_master')

@section('content')
<!-- Adicionando o CSS do app.css -->
<link rel="stylesheet" href="{{ asset('css/app.css') }}">

<div class="hero">
    <div class="container-fluid">
        <div class="hero__content">
            <span class="hero__eyebrow">ISTEC Streaming</span>
            <h1>Bem-vindo ao ISTECFLIX</h1>
            <p class="hero__description">
                Explore conteúdos, acompanhe tarefas académicas e mantenha-se ligado à comunidade ISTEC num ambiente
                inspirado na experiência Netflix.
            </p>
            <div class="hero__actions">
                <a class="cta-button" href="{{ route('tasks.all') }}">Explorar Tarefas</a>
                <a class="cta-button cta-button--secondary" href="{{ route('users.all') }}">Todos os Utilizadores</a>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid">
    @auth
        <p class="mt-4">Olá <strong>{{ Auth::user()->name }}</strong> 👋</p>
    @endauth

    <div class="info-box">
        <h5>Dados de Contacto</h5>
        <p>{{ $istecInfo['name'] }}: {{ $istecInfo['address'] }}, {{ $istecInfo['email'] }}</p>
    </div>

    <div class="info-box">
        <h4>Links rápidos</h4>
        <ul>
            <li><a href="{{ route('users.all') }}">Todos os Utilizadores</a></li>
            <li><a href="{{ route('users.add') }}">Adicionar Utilizadores</a></li>
            <li><a href="{{ route('tasks.all') }}">Tarefas</a></li>
        </ul>
    </div>

    @auth
        @if ($favoriteMovies->isNotEmpty())
            <div id="favoritos" class="movie-section">
                <h2>Os Meus Favoritos</h2>
                <div class="movie-row">
                    @foreach ($favoriteMovies as $favorite)
                        <a class="movie movie--favorite" href="{{ route('movies.show', $favorite['slug']) }}">
                            <img src="{{ asset($favorite['image']) }}" alt="{{ $favorite['title'] }}">
                            <span class="movie__favorite-flag">Favorito</span>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    @endauth

    @if ($movies->isNotEmpty())
        <div class="movie-section">
            <h2>Filmes em Destaque</h2>
            <div class="movie-row">
                @foreach ($movies as $movie)
                    @php
                        $isFavorite = $favoriteSlugs->contains($movie['slug']);
                    @endphp
                    <a class="movie{{ $isFavorite ? ' movie--favorite' : '' }}" href="{{ route('movies.show', $movie['slug']) }}">
                        <img src="{{ asset($movie['image']) }}" alt="{{ $movie['title'] }}">
                        @if (!empty($movie['trending']))
                            <span class="movie__badge">Top</span>
                        @endif
                        @if ($isFavorite)
                            <span class="movie__favorite-flag">Favorito</span>
                        @endif
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</div>

@endsection
