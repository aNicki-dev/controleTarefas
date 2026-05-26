<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>

<div class="container">

    <div class="card-auth">

        <img src="{{ asset('imagens/logo.png') }}" class="logo-auth">

        <h1>Login</h1>

        <form action="/fazerLogin" method="POST">
            @csrf

            <div class="form-group">
                <label>E-mail</label>
                <input type="email" name="email" placeholder="Digite seu e-mail">
            </div>

            <div class="form-group">
                <label>Senha</label>
                <input type="password" name="password" placeholder="Digite sua senha">
            </div>

            <button type="submit" class="btn-auth">
                Entrar
            </button>

        </form>

        <div class="link-auth">
            <a href="/usuario">
                Criar conta
            </a>
        </div>

    </div>

</div>

</body>
</html>