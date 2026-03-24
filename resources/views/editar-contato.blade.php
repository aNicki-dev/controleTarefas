<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Contato</title>
    <link rel="stylesheet" href="{{ asset('css/contato.css') }}">
</head>
<body>

<div class="container">
    <div class="card form-card">
        <h2>Editar Contato</h2> <br>

        <form action="{{ route('contato.update', $contato->id) }}" method="POST">
            @csrf
            @method('PUT') <!-- MUITO IMPORTANTE -->

            <div class="form-group">
                <input type="text" name="txNome" placeholder="Nome" value="{{ old('txNome', $contato->nome) }}" required>
            </div>
            <div class="form-group">
                <input type="email" name="txEmail" placeholder="E-mail" value="{{ old('txEmail', $contato->email) }}" required>
            </div>
            <div class="form-group">
                <input type="text" name="txAssunto" placeholder="Assunto" value="{{ old('txAssunto', $contato->assunto) }}" required>
            </div>
            <div class="form-group">
                <textarea name="txMensagem" placeholder="Mensagem" required>{{ old('txMensagem', $contato->mensagem) }}</textarea>
            </div>

            <button type="submit">Atualizar</button>
        </form>
    </div>
</div>

</body>
</html>