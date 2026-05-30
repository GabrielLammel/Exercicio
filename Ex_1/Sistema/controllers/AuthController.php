<?php

session_start();

require_once "../config/conexao.php";
require_once "../models/Usuario.php";

$usuarioModel = new Usuario($pdo);

if (isset($_POST["login"])) {

    $email = $_POST["email"];
    $senha = $_POST["senha"];

    $usuario = $usuarioModel->login($email, $senha);

    if ($usuario) {
        $_SESSION["usuario"] = $usuario["nome"];
        $_SESSION["usuario_id"] = $usuario["id"];

        setcookie(
            "usuario",
            $usuario["nome"],
            time() + 3600,
            "/"
        );

        header("Location: ../views/usuarios/listar.php");
        exit;

    } else {
        echo "Email ou senha inválidos.";
    }
}