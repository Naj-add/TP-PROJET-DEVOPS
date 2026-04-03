<?php
require 'db.php';

// Create the table if it doesn't exist
$pdo->exec("CREATE TABLE IF NOT EXISTS tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(255) NOT NULL,
    description TEXT,
    date_echeance DATE,
    statut ENUM('À faire', 'En cours', 'Terminée') DEFAULT 'À faire'
)");

// Fetch all tasks
$tasks = $pdo->query("SELECT * FROM tasks ORDER BY date_echeance ASC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Tâches</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1> Task Manager</h1>
        
        <a href="add_task.php" class="btn btn-add"> + Ajouter une tâche</a>

        <ul>
        <?php if (empty($tasks)): ?>
            <li>Aucune tâche pour le moment.</li>
        <?php else: ?>
            <?php foreach ($tasks as $task): ?>
                <li>
                    <strong><?= htmlspecialchars($task['titre']) ?></strong><br>
                    <?= htmlspecialchars($task['description'] ?? '') ?><br>
                    <small>Date : <?= $task['date_echeance'] ? date('d/m/Y', strtotime($task['date_echeance'])) : 'Non définie' ?></small><br>
                    Statut : <?= htmlspecialchars($task['statut']) ?>
                    
                    <a href="delete_task.php?id=<?= $task['id'] ?>" class = "btn btn-delete" 
                       onclick="return confirm('Supprimer cette tâche ?')">Supprimer</a>
                    <a href="modify_task.php?id=<?= $task['id'] ?>" class="btn btn-edit">Modifier</a>   
                </li>
            <?php endforeach; ?>
        <?php endif; ?>
        </ul>
    </div>
</body>
</html>