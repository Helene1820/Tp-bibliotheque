<?php
require_once "../config/Database.php";
require_once "../classes/Categorie.php";

$database = new Database();
$db = $database->getConnection();

$categorie = new Categorie($db);

if ($_POST) {
    $categorie->libelle = $_POST['libelle'];

    if ($categorie->ajouter()) {
        header("Location: index.php");
        exit();
    } else {
        echo "Erreur lors de l'ajout";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="../style.css">
    <title>Ajouter une catégorie</title>
</head>
<body>
    <h1>Ajouter une catégorie</h1>

    <form method="POST">
        <label>Libellé :</label><br>
        <input type="text" name="libelle" required><br><br>

        <button type="submit">Ajouter</button>
    </form>

    <br>
    <a href="index.php">Retour</a>
</body>
</html>