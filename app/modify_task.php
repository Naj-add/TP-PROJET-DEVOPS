<?php
require 'db.php';
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("SELECT * FROM tasks WHERE id = ?");
$stmt->execute([$id]);
$task = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$task) {
    die("Erreur : Tâche non trouvée !");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $titre        = $_POST['titre'] ?? '';
    $description  = $_POST['description'] ?? '';
    $date_echeance = $_POST['date_echeance'] ?? '';
    $statut       = $_POST['statut'] ?? 'À faire';

    $stmt = $pdo->prepare("UPDATE tasks 
                           SET titre = ?, 
                               description = ?, 
                               date_echeance = ?, 
                               statut = ? 
                           WHERE id = ?");
    
    $stmt->execute([$titre, $description, $date_echeance, $statut, $id]);

    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier la tâche</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Modifier la tâche</h1>
        
        <form method="POST">
            <label>Titre de la tâche :</label><br>
            <input type="text" name="titre" value="<?= htmlspecialchars($task['titre']) ?>" required><br><br>
            
            <label>Description :</label><br>
            <textarea name="description" rows="4"><?= htmlspecialchars($task['description'] ?? '') ?></textarea><br><br>
            
            <label>Date d'échéance :</label><br>
            <input type="date" name="date_echeance" 
                   value="<?= $task['date_echeance'] ? htmlspecialchars($task['date_echeance']) : '' ?>"><br><br>
            
            <label>Statut :</label><br>
            <select name="statut">
                <option value="À faire" <?= $task['statut'] == 'À faire' ? 'selected' : '' ?>>À faire</option>
                <option value="En cours" <?= $task['statut'] == 'En cours' ? 'selected' : '' ?>>En cours</option>
                <option value="Terminée" <?= $task['statut'] == 'Terminée' ? 'selected' : '' ?>>Terminée</option>
            </select><br><br>
            
            <button type="submit" class="btn btn-edit">Enregistrer les modifications</button>
            <a href="index.php" class="btn">Annuler</a>
        </form>
    </div>
</body>
</html>