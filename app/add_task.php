<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $titre        = $_POST['titre'] ?? '';
    $description  = $_POST['description'] ?? '';
    $date_echeance = $_POST['date_echeance'] ?? '';
    $statut       = $_POST['statut'] ?? 'À faire';

    $stmt = $pdo->prepare("INSERT INTO tasks (titre, description, date_echeance, statut) 
                           VALUES (?, ?, ?, ?)");
    
    $stmt->execute([$titre, $description, $date_echeance, $statut]);

    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une tâche</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>+ Ajouter une nouvelle tâche</h1>
        
        <form method="POST">
            <label>Titre de la tâche :</label><br>
            <input type="text" name="titre" required><br><br>
            
            <label>Description :</label><br>
            <textarea name="description" rows="4"></textarea><br><br>
            
            <label>Date d'échéance :</label><br>
            <input type="date" name="date_echeance"><br><br>
            
            <label>Statut :</label><br>
            <select name="statut">
                <option value="À faire">À faire</option>
                <option value="En cours">En cours</option>
                <option value="Terminée">Terminée</option>
            </select><br><br>
            
            <button type="submit" class="btn btn-add">Ajouter la tâche</button>
            <a href="index.php" class="btn">Annuler</a>
        </form>
    </div>
</body>
</html>