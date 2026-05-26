<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro</title>

    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>

<div class="container">

    <div class="card-auth">

        <img src="{{ asset('imagens/logo.png') }}" class="logo-auth">

        <h1>Criar Conta</h1>

        <form action="/usuario-criar" method="POST">
            @csrf

            <div class="form-group">
                <label>Nome</label>
                <input type="text" name="txNome" placeholder="Digite seu nome">
            </div>

            <div class="form-group">
                <label>E-mail</label>
                <input type="email" name="txEmail" placeholder="Digite seu e-mail">
            </div>

            <div class="form-group">
                <label>Senha</label>
                <input type="password" name="txSenha" placeholder="Digite sua senha">
            </div>

            <button type="submit" class="btn-auth">
                Cadastrar
            </button>

        </form>

        <div class="link-auth">
            <a href="/login">
                Já tenho conta
            </a>
        </div>

    </div>

</div>

</body>
</html>