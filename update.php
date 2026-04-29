<?php
require_once("db.php");

// Vérifier si un ID est passé dans l'URL
if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];

    // Récupérer les infos de l'étudiant
    $sql = "SELECT * FROM etudiants WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);
    $etudiant = $stmt->fetch();
}

// Si le formulaire est soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sql = "UPDATE etudiants 
            SET nom = :nom, prenom = :prenom, filiere_id = :filiere_id 
            WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nom' => $_POST['nom'],
        ':prenom' => $_POST['prenom'],
        ':filiere_id' => $_POST['filiere_id'],
        ':id' => $_POST['id']
    ]);

    // Retour à la page principale
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier étudiant</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/js/script.js"></script>

</head>
<body>
    <h1>Modifier un étudiant</h1>
    <form action="update.php" method="POST">
        <input type="hidden" name="id" value="<?= $etudiant['id'] ?>">

        <label>Nom :</label>
        <input type="text" name="nom" value="<?= htmlspecialchars($etudiant['nom']) ?>" required><br><br>

        <label>Prénom :</label>
        <input type="text" name="prenom" value="<?= htmlspecialchars($etudiant['prenom']) ?>" required><br><br>

        <label>Filière :</label>
        <select name="filiere_id" required>
            <?php
            $stmt = $pdo->query("SELECT * FROM filieres");
            while ($filiere = $stmt->fetch()) {
                $selected = ($filiere['id'] == $etudiant['filiere_id']) ? "selected" : "";
                echo "<option value='{$filiere['id']}' $selected>{$filiere['nom']}</option>";
            }
            ?>
        </select><br><br>

        <button type="submit">Mettre à jour</button>
    </form>
</body>
</html>
