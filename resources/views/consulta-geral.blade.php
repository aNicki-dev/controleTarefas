<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Visão Geral</title>
    <link rel="stylesheet" href="{{ asset('css/consulta-geral.css') }}">
</head>



<body>
    <div class="container">
        <a href="{{ url('/consulta') }}" class="back">← Voltar</a>
        <h1> Visão Geral</h1>

        <h3>Tarefas</h3>
        <table>
            <thead><tr><th>ID</th><th>Nome</th><th>Descrição</th></tr></thead>
            <tbody>
                @foreach($tarefas as $t)
                <tr><td>{{ $t->id }}</td><td>{{ $t->nomeTarefa }}</td><td>{{ $t->descTarefa }}</td></tr>
                @endforeach
            </tbody>
        </table>

        <h3>Usuários</h3>
        <table>
            <thead><tr><th>ID</th><th>Nome</th><th>Email</th></tr></thead>
            <tbody>
                @foreach($usuarios as $u)
                <tr><td>{{ $u->id }}</td>
                    <td>{{ $u->nomeUsuario }}</td>
                    <td>{{ $u->emailUsuario }}</td></tr>
                @endforeach
            </tbody>
        </table>

        <h3>Usuários com mais tarefas</h3>
        <table>
            <thead><tr><th>ID</th><th>Nome</th><th>Email</th><th>Total de Tarefas</th></tr></thead>
            <tbody>
                @foreach($usuariosComMaisTarefas as $u)
                <tr>
                    <td>{{ $u->id }}</td>
                    <td>{{ $u->nomeUsuario }}</td>
                    <td>{{ $u->emailUsuario }}</td>
                    <td>{{ $u->tarefas_count }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

    </div>
</body>
</html>