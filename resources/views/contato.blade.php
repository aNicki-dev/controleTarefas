<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entre em contato</title>
    <link rel="stylesheet" href="{{ asset('css/contato.css') }}">
</head>

<header>
    <nav class="navbar">
        <img class="logo" src="{{ asset('imagens/logo.png') }}" />
        <ul class="nav-links">
            <li><a href="{{ url('/') }}">Início</a></li>
            <li><a href="{{ url('/tarefa') }}">Tarefa</a></li>

            <li><a href="{{ url('/consulta') }}">Consultas</a></li>
        </ul>
    </nav>
</header>

<body>
    <form action="/criar-contato" method="post">
        @csrf
        <div class="">
            <input type="text" name="txNome" placeholder="Nome" />
        </div>
        <div>
            <input type="text" name="txEmail" placeholder="E-mail" />
        </div>
        <div>
            <input type="text" name="txAssunto" placeholder="Assunto" />
        </div>
        <div>
            <input type="text" name="txMensagem" placeholder="Mensagem"/>
        </div>
        <div>
            <input type="submit" value="Enviar" />
        </div>
    </form>
    @if(session('sucesso'))
        <div class="alerta-sucesso">
            {{ session('sucesso') }}
        </div>
    @endif
</body>
</html>