<?php
session_start();

// Récupérer l'action dans l'URL : index.php?page=home
$page = $_GET['page'] ?? 'home';
use Src\Controllers\tasksController;
// use src\Controllers\signControllers;
// use Src\Controllers\homeController;
// use Src\Controllers\ForgotPasswordControllerController;

switch ($page) {
    case 'home':
        require __DIR__ . '/src/views/home.php';
        require_once __DIR__ . '/src/controllers/homeControllers.php';
        break;
        
        
    case 'sign':
        require __DIR__ . '/src/views/sign.php';
        require_once __DIR__ . '/src/controllers/signControllers.php';
        
        break;
        
    case 'tasks':
        if (!isset($_SESSION['user'])) {
        header("Location: index.php?page=tasks");
        exit;
            }

            require_once __DIR__ . '/config/database.php'; // charger $pdo
            require_once __DIR__ . '/src/Controllers/TasksController.php';

    
            $controller = new TasksController($pdo);
            $controller->handleRequest();         // gérer POST (add, update, delete) 
            $tasks = $controller->getTasks();     // récupérer les tâches pour la vue

            require __DIR__ . '/src/views/tasks.php';  // afficher la vue
            break;
    case 'Password':
        require __DIR__ . '/src/views/Password.php';
        require __DIR__ . '/src/Controllers/ForgetPasswordControllers.php';
        require __DIR__ . '/src/models/ForgetPasswordModel.php';
        break;
    case 'Reset':
        require __DIR__ . '/src/views/Reset.php';
        require __DIR__ . '/src/Controllers/ForgetPasswordControllers.php';
    default:
        echo "Page not found.";
}


