<?php
namespace App\Model;

use App\Database;
use PDO;

class ClienteModel {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function getByEmail(string $email): array|false {
        $stmt = $this->db->prepare('SELECT * FROM clientes WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => $email]);

        return $stmt->fetch();
    }

    public function criar(string $nome, string $email, string $password): int {
        $stmt = $this->db->prepare(
            'INSERT INTO clientes (nome, email, password, criado_em)
             VALUES (:nome, :email, :password, NOW())'
        );

        $stmt->execute([
            ':nome' => $nome,
            ':email' => $email,
            ':password' => password_hash($password, PASSWORD_DEFAULT),
        ]);

        return (int) $this->db->lastInsertId();
    }
}
