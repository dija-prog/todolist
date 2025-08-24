<?php


namespace Src\Controllers;

use Src\Models\homeModel;

require_once __DIR__ . '/../../config/database.php'; 
require_once __DIR__ . '/../models/HomeModel.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (!empty($email) && !empty($password)) {
        $model = new homeModel($pdo);
        $user = $model->loginUser($email, $password);

        if ($user) {
            $_SESSION['user'] = $user;
            header("Location: index.php?page=tasks"); 
            exit;
        } else {
            echo "Email ou mot de passe incorrect.";
        }
    } else {
        echo "Veuillez remplir tous les champs.";
    }
}
