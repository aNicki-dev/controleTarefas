<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Total de Tarefas</title>
    <link rel="stylesheet" href="{{ asset('css/consulta.css') }}">
</head>
<body>
<header>
        <nav class="navbar">
            <img class="logo" src="{{ asset('imagens/logo.png') }}" />
            <div class="nomeSite">Fluxo de Tarefas</div>
            <ul class="nav-links">
                <li><a href="{{ url('/home') }}">Início</a></li>
                <li><a href="{{ url('/tarefa') }}">Tarefa</a></li>
                <li><a href="{{ url('/consulta') }}">Consultas</a></li>
                <li><a href="{{ url('/contato') }}">Contato</a></li>
                <li><a href="{{ url('/dashboard') }}">Dashboard</a></li>
            </ul>
        </nav>
</header>

<div class="cards-container">
    <a href="{{ url('/consulta/geral') }}" class="card">
        <h3>Visão Geral</h3>
        <div class="numero">{{ $tarefas->count() + $usuarios->count() }}</div>
        <p>registros no total</p>
    </a>

    <a href="{{ url('/consulta/tarefas') }}" class="card">
        <h3>Tarefas</h3>
        <div class="numero">{{ $tarefas->count() }}</div>
        <p>tarefas cadastradas</p>
    </a>

    <a href="{{ url('/consulta/usuarios') }}" class="card">
        <h3>Usuários</h3>
        <div class="numero">{{ $usuarios->count() }}</div>
        <p>usuários cadastrados</p>
    </a>

</div>

</body>
</html>