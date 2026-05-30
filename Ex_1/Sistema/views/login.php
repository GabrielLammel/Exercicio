<h1>Login</h1>

<form action="../controllers/AuthController.php" method="POST">

    <input type="email" name="email" placeholder="Digite seu email">
    <br><br>

    <input type="password" name="senha" placeholder="Digite sua senha">
    <br><br>

    <button type="submit" name="login">
        Entrar
    </button>

</form>

<br>

<a href="usuarios/cadastrar.php">
    Criar conta
</a>