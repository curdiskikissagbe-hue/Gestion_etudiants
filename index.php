<?php
require_once("db.php");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des étudiants</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/js/script.js"></script>

</head>
<body>
    <h1>Ajouter un étudiant</h1>
    <form action="traitement.php" method="POST">
        <label>Nom :</label>
        <input type="text" name="nom" required><br><br>

        <label>Prénom :</label>
        <input type="text" name="prenom" required><br><br>

        <label>Filière :</label>
        <select name="filiere_id" required>
            <?php
            $stmt = $pdo->query("SELECT * FROM filieres");
            while ($filiere = $stmt->fetch()) {
                echo "<option value='{$filiere['id']}'>{$filiere['nom']}</option>";
            }
            ?>
        </select><br><br>

        <button type="submit">Ajouter</button>
    </form>
</body>
</html>
<?php
// Récupérer les étudiants avec leur filière
$sql = "SELECT e.id, e.nom, e.prenom, f.nom AS filiere
        FROM etudiants e
        INNER JOIN filieres f ON e.filiere_id = f.id";
$stmt = $pdo->query($sql);
?>

<h2>Liste des étudiants</h2>
<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>Nom</th>
        <th>Prénom</th>
        <th>Filière</th>
        <th>Actions</th>
    </tr>
    <?php while ($row = $stmt->fetch()) { ?>
        <tr>
            <td><?= htmlspecialchars($row['nom']) ?></td>
            <td><?= htmlspecialchars($row['prenom']) ?></td>
            <td><?= htmlspecialchars($row['filiere']) ?></td>
            <td>
                <a href="update.php?id=<?= $row['id'] ?>">Modifier</a> |
                <a href="delete.php?id=<?= $row['id'] ?>" 
                   onclick="return confirm('Voulez-vous vraiment supprimer cet étudiant ?');">
                   Supprimer
                </a>
            </td>
        </tr>
    <?php } ?>
</table>
