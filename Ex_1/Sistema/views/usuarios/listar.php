<?php

session_start();

if (!isset($_SESSION["usuario"])) {
    die("Acesso negado. Faça login primeiro.");
}

require_once "../../config/conexao.php";
require_once "../../models/Usuario.php";

$usuarioModel = new Usuario($pdo);
$usuarios = $usuarioModel->listar();

?>

<h1>Bem-vindo, <?= $_SESSION["usuario"] ?></h1>

<?php if (isset($_COOKIE["usuario"])): ?>
    <p>Cookie salvo: <?= $_COOKIE["usuario"] ?></p>
<?php endif; ?>

<a href="cadastrar.php">Cadastrar novo usuário</a>
<br><br>

<a href="../../logout.php">Sair</a>

<hr>

<h2>Lista de usuários</h2>

<?php foreach ($usuarios as $usuario): ?>

    <p>
        <strong>ID:</strong> <?= $usuario["id"] ?> <br>
        <strong>Nome:</strong> <?= $usuario["nome"] ?> <br>
        <strong>Email:</strong> <?= $usuario["email"] ?> <br>
        <strong>Criado em:</strong> <?= $usuario["criado_em"] ?> <br>

        <a href="../../controllers/UsuarioController.php?deletar=<?= $usuario["id"] ?>">
            Deletar
        </a>
    </p>

    <hr>

<?php endforeach; ?>