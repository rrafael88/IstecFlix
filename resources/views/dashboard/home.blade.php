@extends('layouts.fe_master')

@section('content')
<div class="container-fluid dashboard">
    <header class="dashboard__header">
        <h1>Painel do MoviePlay</h1>
        <p>Resumo rápido da tua atividade. Explora favoritos, tarefas e ferramentas do campus digital.</p>
    </header>

    <section class="dashboard__grid">
        <article class="dashboard-card">
            <h2>Favoritos</h2>
            <p>Consulta e gere os filmes que marcaste como favoritos.</p>
            <a class="cta-button cta-button--secondary" href="{{ route('home') }}#favoritos">Ver favoritos</a>
        </article>

        <article class="dashboard-card">
            <h2>Tarefas</h2>
            <p>Organiza as tuas tarefas académicas diretamente a partir da plataforma.</p>
            <a class="cta-button" href="{{ route('tasks.all') }}">Ir para tarefas</a>
        </article>

        <article class="dashboard-card">
            <h2>Gestão de Utilizadores</h2>
            <p>Administra contas e acessos dos utilizadores ISTEC.</p>
            <a class="cta-button cta-button--secondary" href="{{ route('users.all') }}">Ver utilizadores</a>
        </article>
    </section>
</div>
@endsection
