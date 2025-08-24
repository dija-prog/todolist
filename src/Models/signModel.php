<?php

namespace src\Models;

use PDO;

class SignModel {
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }
    public function createUser($name, $email, $password)
{
    try {
        $stmt = $this->pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        return $stmt->execute([$name, $email, $hashedPassword]);
    } catch (\PDOException $e) {
        echo "Erreur SQL : " . $e->getMessage();
        return false;
    }
}

}