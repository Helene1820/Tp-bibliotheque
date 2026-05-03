<?php
require_once "../config/Database.php";
require_once "../classes/Auteur.php";

$database = new Database();
$db = $database->getConnection();

$auteur = new Auteur($db);
$stmt = $auteur->lire();
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="../style.css">
    <title>Liste des auteurs</title>
</head>
<body>
    <h1>Liste des auteurs</h1>
    <a href="ajouter.php">Ajouter un auteur</a>
    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Nationalité</th>
            <th>Actions</th>
        </tr>

        <?php while($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['nom'] ?></td>
            <td><?= $row['prenom'] ?></td>
            <td><?= $row['nationalite'] ?></td>
            <td>
    <a href="modifier.php?id=<?= $row['id'] ?>">Modifier</a>
    <a href="supprimer.php?id=<?= $row['id'] ?>" onclick="return confirm('Supprimer cet auteur ?')">Supprimer</a>
</td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>