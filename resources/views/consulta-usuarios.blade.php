<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Usuários</title>
    <link rel="stylesheet" href="{{ asset('css/consulta-usuarios.css') }}">
</head>
<body>
<div class="container">
    <a href="{{ url('/consulta') }}" class="back">← Voltar</a>
    <h2>Usuários Cadastrados ({{ $usuarios->count() }})</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Email</th>
            </tr>
        </thead>
        <tbody>
            @foreach($usuarios as $u)
            <tr>
                <td>{{ $u->id }}</td>
                <td>{{ $u->nomeUsuario }}</td>
                <td>{{ $u->emailUsuario }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
</body>
</html>