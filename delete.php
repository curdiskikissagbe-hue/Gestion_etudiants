<?php
require_once("db.php");

// Vérifier si un ID est passé dans l'URL
if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];

    // Préparer la requête de suppression
    $sql = "DELETE FROM etudiants WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);
}

// Après suppression, revenir sur la page principale
header("Location: index.php");
exit;
?>
