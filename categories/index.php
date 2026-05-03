<?php
require_once "../config/Database.php";
require_once "../classes/Categorie.php";

$database = new Database();
$db = $database->getConnection();

$categorie = new Categorie($db);
$stmt = $categorie->lire();
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="../style.css">
    <title>Liste des catégories</title>
</head>
<body>
    <h1>Liste des catégories</h1>
    <a href="ajouter.php">Ajouter une catégorie</a>

    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Libellé</th>
            <th>Actions</th>
        </tr>

        <?php while($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['libelle'] ?></td>
            <td>
                <a href="modifier.php?id=<?= $row['id'] ?>">Modifier</a>
                <a href="supprimer.php?id=<?= $row['id'] ?>" onclick="return confirm('Supprimer cette catégorie ?')">Supprimer</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>