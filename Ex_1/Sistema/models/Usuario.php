<?php

class Usuario {

    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function cadastrar($nome, $email, $senha) {
        $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

        $sql = $this->pdo->prepare(
            "INSERT INTO usuarios (nome, email, senha)
             VALUES (:nome, :email, :senha)"
        );

        return $sql->execute([
            ":nome" => $nome,
            ":email" => $email,
            ":senha" => $senhaHash
        ]);
    }

    public function listar() {
        $sql = $this->pdo->query("SELECT * FROM usuarios ORDER BY id DESC");
        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }

    public function login($email, $senha) {
        $sql = $this->pdo->prepare(
            "SELECT * FROM usuarios WHERE email = :email"
        );

        $sql->execute([
            ":email" => $email
        ]);

        $usuario = $sql->fetch(PDO::FETCH_ASSOC);

        if ($usuario && password_verify($senha, $usuario["senha"])) {
            return $usuario;
        }

        return false;
    }

    public function deletar($id) {
        $sql = $this->pdo->prepare(
            "DELETE FROM usuarios WHERE id = :id"
        );

        return $sql->execute([
            ":id" => $id
        ]);
    }
}