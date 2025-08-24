<?php
namespace src\Models;
use PDOException;

class TasksModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAllTasks() {
        $stmt = $this->pdo->prepare("SELECT * FROM tasks ORDER BY id_tasks DESC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function addTask($task) {
    try {
        $stmt = $this->pdo->prepare("INSERT INTO tasks (task, status) VALUES (:task, 'pending')");
        $stmt->execute(['task' => $task]);
    } catch (PDOException $e) {
        echo "Erreur d'insertion : " . $e->getMessage();
    }
    }

    public function getTaskById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM tasks WHERE id_tasks = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function updateTask($id, $task, $status) {
        $stmt = $this->pdo->prepare("UPDATE tasks SET task = :task, status = :status WHERE id_tasks = :id");
        return $stmt->execute([
            'task' => $task,
            'status' => $status,
            'id' => $id
        ]);
    }

    public function deleteTask($id) {
        $stmt = $this->pdo->prepare("DELETE FROM tasks WHERE id_tasks = :id");
        return $stmt->execute(['id' => $id]);
    }
}
