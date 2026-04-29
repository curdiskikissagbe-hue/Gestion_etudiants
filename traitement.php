<?php
require_once("db.php");

// Vérifier que les champs sont remplis
if (!empty($_POST['nom']) && !empty($_POST['prenom']) && !empty($_POST['filiere_id'])) {
    
    // Préparer la requête sécurisée
    $sql = "INSERT INTO etudiants (nom, prenom, filiere_id) 
            VALUES (:nom, :prenom, :filiere_id)";
    $stmt = $pdo->prepare($sql);

    // Exécuter avec les valeurs du formulaire
    $stmt->execute([
        ':nom' => $_POST['nom'],
        ':prenom' => $_POST['prenom'],
        ':filiere_id' => $_POST['filiere_id']
    ]);
}

// Après insertion, revenir sur la page principale
header("Location: index.php");
exit;
?>
