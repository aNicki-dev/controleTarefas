<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Total de Tarefas</title>
    <link rel="stylesheet" href="{{ asset('css/consulta.css') }}">

</head>
<body>
    <header>
        <nav class="navbar">
            <img class="logo" src="{{ asset('imagens/logo.png') }}" />
            <div class="nomeSite">Fluxo de Tarefas</div>
            <ul class="nav-links">
                <li><a href="{{ url('/') }}">Início</a></li>
                <li><a href="{{ url('/consulta') }}">Consultas</a></li>
            </ul>
        </nav>
    </header>

 <table class="table">
  <thead>
    <tr>
      <th scope="col">ID</th>
      <th scope="col">Nome da Tarefa</th>
      <th scope="col">Descrição</th>
    </tr>

  </thead>
  <tbody>
    @foreach($tarefa as $c)
        <tr>
            <td>{{$c->id}}</td>
            <td>{{$c->nomeTarefa}}</td>
            <td>{{$c->descTarefa}}</td>

        </tr>
    @endforeach
  </tbody>
</table>

</body>
</html>