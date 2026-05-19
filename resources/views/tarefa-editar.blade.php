<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Tarefa</title>
    <link rel="stylesheet" href="{{ asset('css/tarefa.css') }}">
</head>
<body>

<header>
<header>
        <nav class="navbar">
            <img class="logo" src="{{ asset('imagens/logo.png') }}" />
            <div class="nomeSite">Fluxo de Tarefas</div>
            <ul class="nav-links">
                <li><a href="{{ url('/') }}">Início</a></li>
                <li><a href="{{ url('/tarefa') }}">Tarefa</a></li>
                <li><a href="{{ url('/consulta') }}">Consultas</a></li>
                <li><a href="{{ url('/contato') }}">Contato</a></li>
                <li><a href="{{ url('/dashboard') }}">Dashboard</a></li>
            </ul>
        </nav>
</header>

<div class="container" style="justify-content: center;">
    <div class="form-box">
        <a href="{{ route('tarefa.index') }}" class="back">← Voltar</a>
        <h2>Editar Tarefa</h2>
        <form action="{{ route('tarefa.update', $tarefa->id) }}" method="POST">
            @csrf
            @method('PUT')
            <input type="text" name="txNomeTarefa" value="{{ $tarefa->nomeTarefa }}" required />
            <input type="text" name="txDescTarefa" value="{{ $tarefa->descTarefa }}" required />
            <select name="txStatus">
                <option value="pendente" {{ $tarefa->status === 'pendente' ? 'selected' : '' }}>Pendente</option>
                <option value="em andamento" {{ $tarefa->status === 'em andamento' ? 'selected' : '' }}>Em andamento</option>
                <option value="concluída" {{ $tarefa->status === 'concluída' ? 'selected' : '' }}>Concluída</option>
            </select>
            <select name="txPrioridade">
                <option value="baixa" {{ $tarefa->prioridade === 'baixa' ? 'selected' : '' }}>Baixa</option>
                <option value="média" {{ $tarefa->prioridade === 'média' ? 'selected' : '' }}>Média</option>
                <option value="alta" {{ $tarefa->prioridade === 'alta' ? 'selected' : '' }}>Alta</option>
            </select>
            <input type="date" name="txData" value="{{ $tarefa->dataVencimento }}" />
            <button type="submit">Salvar</button>
        </form>
    </div>
</div>

</body>
</html>