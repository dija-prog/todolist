<?php

namespace Src\Controllers;

use Src\Models\SignModel;

require_once __DIR__ . '/../../config/database.php'; 
require_once __DIR__ . '/../models/signModel.php';   


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = $_POST['name'] ?? '';
    $email    = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (!empty($name) && !empty($email) && !empty($password)) {
        $model = new SignModel($pdo);
        $success = $model->createUser($name, $email, $password);


        if ($success) {
            header("Location: index.php?page=home");
            exit;
        } else {
            echo "Erreur lors de l'inscription.";
        }
    } else {
        echo "Veuillez remplir tous les champs.";
    }

    var_dump($_POST);
exit;

}
