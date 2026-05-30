<h1>Cadastrar Usuário</h1>

<form action="../../controllers/UsuarioController.php" method="POST">

    <input type="text" name="nome" placeholder="Nome">
    <br><br>

    <input type="email" name="email" placeholder="Email">
    <br><br>

    <input type="password" name="senha" placeholder="Senha">
    <br><br>

    <button type="submit" name="cadastrar">
        Cadastrar
    </button>

</form>

<br>

<a href="../login.php">
    Voltar para login
</a>