<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tarefas</title>
    <link rel="stylesheet" href="{{ asset('css/consulta-tarefas.css') }}">
</head>
<body>
<div class="container">
    <a href="{{ url('/consulta') }}" class="back">← Voltar</a>
    <h2>Tarefas Cadastradas ({{ $tarefas->count() }})</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome da Tarefa</th>
                <th>Descrição</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tarefas as $t)
            <tr>
                <td>{{ $t->id }}</td>
                <td>{{ $t->nomeTarefa }}</td>
                <td>{{ $t->descTarefa }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
</body>
</html>