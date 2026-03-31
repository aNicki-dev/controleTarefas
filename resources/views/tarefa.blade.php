<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tarefas</title>
    <link rel="stylesheet" href="{{ asset('css/tarefa.css') }}">
</head>
<body>
    <header>
        <nav class="navbar">
            <img class="logo" src="{{ asset('imagens/logo.png') }}" />
            <div class="nomeSite">Fluxo de Tarefas</div>
            <ul class="nav-links">
                <li><a href="{{ url('/') }}">Início</a></li>
                <li><a href="{{ url('/tarefa') }}">Tarefa</a></li>
                <li><a href="{{ url('/consulta') }}">Consultas</a></li>
                <li><a href="{{ url('/contato') }}">Contato</a></li>
            </ul>
        </nav>
    </header>


<div class="container">

    @if(session('sucesso'))
        <div class="alerta-sucesso">{{ session('sucesso') }}</div>
    @endif

    <div class="form-box">
        <h2>Nova Tarefa</h2>
        <form action="/criar-tarefa" method="POST">
            @csrf
            <input type="text" name="txNomeTarefa" placeholder="Nome da tarefa" required />
            <input type="text" name="txDescTarefa" placeholder="Descrição" required />
            <select name="txStatus">
                <option value="pendente">Pendente</option>
                <option value="em andamento">Em andamento</option>
                <option value="concluída">Concluída</option>
            </select>
            <select name="txPrioridade">
                <option value="baixa">Baixa</option>
                <option value="média">Média</option>
                <option value="alta">Alta</option>
            </select>
            <input type="date" name="txData" />
            <button type="submit">Cadastrar</button>
        </form>
    </div>

    <div class="lista-box">
        <h2>Tarefas Cadastradas ({{ $tarefas->count() }})</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Descrição</th>
                    <th>Status</th>
                    <th>Prioridade</th>
                    <th>Vencimento</th>
                    <th>Ações</th>  <!-- ← adicionar -->
                </tr>
            </thead>
            <tbody>
                @foreach($tarefas as $t)
                <tr>
                    <td>{{ $t->id }}</td>
                    <td>{{ $t->nomeTarefa }}</td>
                    <td>{{ $t->descTarefa }}</td>
                    <td>
                        <span class="badge badge-{{ $t->status === 'concluída' ? 'verde' : ($t->status === 'em andamento' ? 'amarelo' : 'cinza') }}">
                            {{ $t->status }}
                        </span>
                    </td>
                    <td>
                        <span class="badge badge-{{ $t->prioridade === 'alta' ? 'vermelho' : ($t->prioridade === 'média' ? 'amarelo' : 'cinza') }}">
                            {{ $t->prioridade }}
                        </span>
                    </td>
                    <td>{{ $t->dataVencimento ?? '-' }}</td>
                    <td>
                        <div style="display: flex; gap: 0.4rem; align-items: center;">
                            <a href="{{ route('tarefa.edit', $t->id) }}" class="btn-editar">Editar</a>
                            <form action="{{ route('tarefa.destroy', $t->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-deletar" onclick="return confirm('Tem certeza?')">Excluir</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>

</body>
</html>