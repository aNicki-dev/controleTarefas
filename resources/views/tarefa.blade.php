<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registre Tarefas</title>
    <link rel="stylesheet" href="{{ asset('css/contato.css') }}">
</head>

<header>
    <nav class="navbar">
        <img class="logo" src="{{ asset('imagens/logo.png') }}" />
        <ul class="nav-links">
            <li><a href="{{ url('/') }}">Início</a></li>
            <li><a href="{{ url('/consulta') }}">Consultas</a></li>
            <li><a href="{{ url('/contato') }}">Contato</a></li>
        </ul>
    </nav>
</header>

<body>
    <div class="container">
        <div class="card">
            <form action="/criar-tarefa" method="post">
                @csrf
                <div class="">
                <h2>Registro de tarefas</h2> <br>
                <input type="text" name="txNomeTarefa" placeholder="Nome da Tarefa" />
                </div>
                <div>
                <input type="text" name="txDescTarefa" placeholder="Descrição" />
            </div>
            <input type="submit" value="Enviar" />
        </div>
    </form>
    @if(session('sucesso'))
    <div class="alerta-sucesso">
        {{ session('sucesso') }}
    </div>
    @endif
</div>
</div>
</body>
</html>