<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <section>
        <div>
            <form action="/fazerLogin" method="post">
                @csrf
                <div>
                    <label for="">E-mail</label>
                    <input type="text" name="email">
                </div>
                <div>
                    <label for="">Senha</label>
                    <input type="password" name="password">
                </div>
                <div>
                    <input type="submit" value-"Entrar">
                </div>
                <div>
                    <p>
                        Não tem uma conta?
                        <a href="/usuario"> Clique aqui para criar uma. </a>
                    </p>
                </div>
            </form>
        </div>
    </section>
</body>
</html>