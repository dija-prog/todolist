<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/assets/css/style.css">
    <title>todolist</title>
</head>
<body>
    <div class="container">
        <h1>To Do List</h1>
        <form action="index.php?page=tasks" method="POST">
            <input type="text" name="task" placeholder="Créer une tâche:" >
            <button type="submit " name="addtask"> Ajouter une tâche </button>
        </form>
    </div> 
    
    <table class="task-list">
        <thead>
            <tr>
                <th>Tâche</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($tasks as $task): ?>
                <tr>
                    <td><?= htmlspecialchars($task['task']) ?></td>
                    <td><?= htmlspecialchars($task['status']) ?></td>
                    <td>
                        <!-- Formulaire modification -->
                        <form method="POST" action="" style="display:inline-block;">
                            <input type="hidden" name="id_tasks" value="<?= $task['id_tasks'] ?>" />
                            <input type="text" name="task" value="<?= htmlspecialchars($task['task']) ?>" required />
                            <select name="status">
                                <option value="pending" <?= $task['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                                <option value="completed" <?= $task['status'] === 'completed' ? 'selected' : '' ?>>Completed</option>
                            </select>
                            <button type="submit" name="update_task">Modifier</button>
                        </form>

                        <!-- Formulaire suppression -->
                        <form method="POST" action="" style="display:inline-block;" onsubmit="return confirm('Supprimer cette tâche ?');">
                            <input type="hidden" name="id_tasks" value="<?= $task['id_tasks'] ?>" />
                            <button type="submit" name="delete_task">Supprimer</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>