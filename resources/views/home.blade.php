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
                <li><a href="{{ url('/consulta') }}">Consultas</a></li>
                <li><a href="{{ url('/tarefa') }}">Tarefa</a></li>
                <li><a href="{{ url('/contato') }}">Contato</a></li>
            </ul>
        </nav>
    </header>

    <main> 
        <section class="tarefas">
            <h1>Minhas Tarefas</h1>

            <div class="cards">
                <button class="filtro ativo">Todas</button>
                <button class="filtro">Pendentes</button>
                <button class="filtro">Concluídas</button>
            </div>
            <!-- <div class="lista-tarefas">

                <div class="card-tarefa">
                    <div class="status"></div>
                    <p>Estudar Laravel</p>
                </div>

                <div class="card-tarefa concluida">
                    <div class="status"></div>
                    <p>Organizar projeto</p>
                </div>

            </div> -->

            <button class="btn-add">+</button>
        </section>
    </main>
</body>
</html>