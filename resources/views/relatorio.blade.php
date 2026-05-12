<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Relatório</h1>

    <p>Concluídas: {{ $concluidas }}</p>
    <p>Em andamento: {{ $andamento }}</p>
    <p>Pendentes: {{ $pendentes }}</p>
    <p>Total: {{ $total }}</p>
</body>
</html>