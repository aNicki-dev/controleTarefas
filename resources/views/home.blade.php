<!DOCTYPE html>
<html lang="PT-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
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

    <main> 
        <section class="tarefas">
            <h1>Minhas Tarefas</h1>

            @if(session('sucesso'))
                <div class="alerta-sucesso">{{ session('sucesso') }}</div>
            @endif

            <div class="filtros">
                <button class="filtro ativo" onclick="filtrar('todas', event)">Todas</button>
                <button class="filtro" onclick="filtrar('pendente', event)">Pendentes</button>
                <button class="filtro" onclick="filtrar('em andamento', event)">Em andamento</button>
                <button class="filtro" onclick="filtrar('concluída', event)">Concluídas</button>  

                <a href="/relatorio" class="filtro">
                    Relatório
                </a>

                <div class="ordenacao">
                    <a href="/tarefas/asc" class="btn-ordenar">
                        <span>⬆</span> A-Z
                    </a>

                    <a href="/tarefas/desc" class="btn-ordenar">
                        <span>⬇</span> Z-A
                    </a>
                </div>
            </div>


            <table class="table">
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Descrição</th>
                        <th>Status</th>
                        <th>Prioridade</th>
                        <!-- <th>Vencimento</th> -->
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody id="lista">
                    @foreach($tarefas as $t)
                    <tr class="linha-tarefa" data-status="{{ $t->status }}">
                        <td>{{ $t->nomeTarefa }}</td>
                        <td>{{ $t->descTarefa }}</td>
                        <td>
                            <form action="{{ route('tarefa.status', $t->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <select name="status" onchange="this.form.submit()"
                                    class="select-status select-{{ $t->status === 'concluída' ? 'verde' : ($t->status === 'em andamento' ? 'amarelo' : 'cinza') }}">
                                    <option value="pendente" {{ $t->status === 'pendente' ? 'selected' : '' }}>pendente</option>
                                    <option value="em andamento" {{ $t->status === 'em andamento' ? 'selected' : '' }}>em andamento</option>
                                    <option value="concluída" {{ $t->status === 'concluída' ? 'selected' : '' }}>concluída</option>
                                </select>
                            </form>
                        </td>
                        <td>
                            <span class="badge badge-{{ $t->prioridade === 'alta' ? 'vermelho' : ($t->prioridade === 'média' ? 'amarelo' : 'cinza') }}">
                                {{ $t->prioridade }}
                            </span>
                        </td>
                        <!-- <td>{{ $t->dataVencimento ?? '-' }}</td> -->
                        <td>
                            <div style="display:flex; gap:0.4rem;">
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

        </section>

        <script>
            function filtrar(status, event) {
                const linhas = document.querySelectorAll('.linha-tarefa');
                const botoes = document.querySelectorAll('.filtro');

                botoes.forEach(b => b.classList.remove('ativo'));
                event.target.classList.add('ativo');

                linhas.forEach(linha => {
                    if (status === 'todas' || linha.dataset.status === status) {
                        linha.style.display = '';
                    } else {
                        linha.style.display = 'none';
                    }
                });
            }
        </script>
    </main>
</body>
</html>