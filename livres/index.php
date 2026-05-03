<?php
require_once "../config/Database.php";
require_once "../classes/Livre.php";

$database = new Database();
$db = $database->getConnection();

$livre = new Livre($db);
$stmt = $livre->lire();
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="../style.css">
    <title>Liste des livres</title>
</head>
<body>
    <h1>Liste des livres</h1>
    <a href="ajouter.php">Ajouter un livre</a>

    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Titre</th>
            <th>ISBN</th>
            <th>Année</th>
            <th>Quantité</th>
            <th>Auteur</th>
            <th>Catégorie</th>
            <th>Actions</th>
        </tr>

        <?php while($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['titre'] ?></td>
            <td><?= $row['isbn'] ?></td>
            <td><?= $row['annee'] ?></td>
            <td><?= $row['quantite'] ?></td>
            <td><?= $row['auteur_nom'] ?></td>
            <td><?= $row['categorie_libelle'] ?></td>
            <td>
                <a href="modifier.php?id=<?= $row['id'] ?>">Modifier</a>
                <a href="supprimer.php?id=<?= $row['id'] ?>" onclick="return confirm('Supprimer ce livre ?')">Supprimer</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>