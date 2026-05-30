<?php

require_once "../config/conexao.php";
require_once "../models/Usuario.php";

$usuarioModel = new Usuario($pdo);

if (isset($_POST["cadastrar"])) {

    $nome = $_POST["nome"];
    $email = $_POST["email"];
    $senha = $_POST["senha"];

    if (empty($nome) || empty($email) || empty($senha)) {
        die("Preencha todos os campos.");
    }

    $usuarioModel->cadastrar($nome, $email, $senha);

    header("Location: ../views/login.php");
    exit;
}

if (isset($_GET["deletar"])) {

    $id = $_GET["deletar"];

    $usuarioModel->deletar($id);

    header("Location: ../views/usuarios/listar.php");
    exit;
}