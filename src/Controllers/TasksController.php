<?php
namespace Src\Controllers;

use Src\Models\TasksModel;


require_once __DIR__ . '/../../config/database.php'; 
require_once __DIR__ . '/../models/TasksModel.php';   



class TasksController {
    private $model;

    public function __construct($pdo) {
        $this->model = new TasksModel ($pdo);
    }

    public function handleRequest() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['addtask'])) {
                $task = trim($_POST['task'] ?? '');
                if ($task !== '') {
                    $this->model->addTask($task);
                }
            } elseif (isset($_POST['update_task'])) {
                $id = $_POST['id_tasks'] ?? null;
                $task = $_POST['task'] ?? '';
                $status = $_POST['status'] ?? 'pending';

                if ($id && $task !== '') {
                    $this->model->updateTask($id, $task, $status);
                }
            } elseif (isset($_POST['delete_task'])) {
                $id = $_POST['id_tasks'] ?? null;
                if ($id) {
                    $this->model->deleteTask($id);
                }
            }
            // Redirige après action pour éviter la soumission multiple
            header("Location: index.php?page=tasks");
            exit;
        }
    }

    public function getTasks() {
        return $this->model->getAllTasks();
    }
}
