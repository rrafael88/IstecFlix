<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
   <link rel="stylesheet" href="{{ asset('css/style.css') }}">

</head>

<body class="app-body">
    <header class="app-header">
        <div class="app-header__overlay"></div>
        <div class="app-header__content container-fluid">
            <a class="brand" href="{{ route('home') }}">
                <span class="brand__accent">Movie</span>Play
            </a>
            <nav class="primary-nav">
                <a class="primary-nav__link" href="{{ route('home') }}">Início</a>
                <a class="primary-nav__link" href="{{ route('tasks.all') }}">Tarefas</a>
                @auth
                    <a class="primary-nav__link" href="{{ route('home') }}#favoritos">Favoritos</a>
                    <a class="primary-nav__link" href="{{ route('dashboard.home') }}">Dashboard</a>
                @endauth
            </nav>
            @if (Route::has('login'))
                <div class="header-actions">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="cta-button cta-button--secondary">
                            Dashboard
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="logout-form">
                            @csrf
                            <button class="cta-button" type="submit">Sair</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="cta-button cta-button--secondary">Entrar</a>
                        @if (Route::has('users.add'))
                            <a href="{{ route('users.add') }}" class="cta-button">Registar</a>
                        @endif
                    @endauth
                </div>
            @endif
        </div>
    </header>
    <main class="app-main container-fluid">
        @yield('content')
    </main>
    <footer class="app-footer">
        <div class="app-footer__content container-fluid">
            <div class="app-footer__links">
                <a href="mailto:{{ config('mail.from.address', 'info@istec.pt') }}">Contactos</a>
                <a href="{{ route('tasks.all') }}">Tarefas</a>
                <a href="{{ route('users.all') }}">Utilizadores</a>
            </div>
            <p class="app-footer__copy">© {{ now()->format('Y') }} MoviePlay. Inspirado na Netflix.</p>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>
</body>

</html>
