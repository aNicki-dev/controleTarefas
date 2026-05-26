<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entre em contato</title>
    <link rel="stylesheet" href="{{ asset('css/contato.css') }}">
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

<div class="container">

    <!-- CARD DO FORMULÁRIO -->
    <div class="card form-card">
        <h2>Entre em Contato</h2> <br>

        <!-- FORMULÁRIO DE NOVO CONTATO -->
        <form action="{{ route('contato.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <input type="text" name="txNome" placeholder="Nome" value="{{ old('txNome') }}" required>
            </div>
            <div class="form-group">
                <input type="email" name="txEmail" placeholder="E-mail" value="{{ old('txEmail') }}" required>
            </div>
            <div class="form-group">
                <input type="text" name="txAssunto" placeholder="Assunto" value="{{ old('txAssunto') }}" required>
            </div>
            <div class="form-group">
                <textarea name="txMensagem" placeholder="Mensagem" required>{{ old('txMensagem') }}</textarea>
            </div>
            <button type="submit">Enviar</button>
        </form>

        <!-- MENSAGEM DE SUCESSO -->
        @if(session('sucesso'))
            <div class="alerta-sucesso">
                {{ session('sucesso') }}
            </div>
        @endif
    </div>

    <!-- CARD DA TABELA DE CONTATOS -->
    <div class="card table-card">
        <h2>Contatos Cadastrados</h2>

        @if(isset($contato) && $contato->isEmpty())
            <p class="empty-msg">Nenhum contato cadastrado ainda.</p>
        @elseif(isset($contato))
            <table class="contato-table">
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>E-mail</th>
                        <th>Assunto</th>
                        <th>Mensagem</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($contato as $c)
                    <tr>
                        <td>{{ $c->nome }}</td>
                        <td>{{ $c->email }}</td>
                        <td>{{ $c->assunto }}</td>
                        <td>{{ $c->mensagem }}</td>
                        <td class="actions">
                            <!-- BOTÃO EDITAR -->
                            <a class="edit-btn" href="{{ route('contato.edit', $c->id) }}">Editar</a>

                            <!-- FORM DE EXCLUIR -->
                            <form action="{{ route('contato.destroy', $c->id) }}" method="POST" onsubmit="return confirm('Tem certeza que deseja excluir?');" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button class="delete-btn" type="submit">Excluir</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

</div>

</body>
</html>