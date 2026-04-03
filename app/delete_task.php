<?php
require 'db.php';

$id = $_GET['id'] ?? 0;

if ($id > 0) {
    $stmt = $pdo->prepare("DELETE FROM tasks WHERE id = ?");
    $stmt->execute([$id]);
}

header('Location: index.php');
exit;
?>