<?php
require_once "../config/Database.php";
require_once "../classes/Auteur.php";

$database = new Database();
$db = $database->getConnection();

$auteur = new Auteur($db);

if ($_POST) {
    $auteur->nom = $_POST['nom'];
    $auteur->prenom = $_POST['prenom'];
    $auteur->nationalite = $_POST['nationalite'];

    if ($auteur->ajouter()) {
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
    <title>Ajouter un auteur</title>
</head>

<body>
    <h1>Ajouter un auteur</h1>

    <form method="POST">
        <label>Nom :</label><br>
        <input type="text" name="nom" required><br><br>

        <label>Prénom :</label><br>
        <input type="text" name="prenom" required><br><br>

        <label>Nationalité :</label><br>
        <input type="text" name="nationalite" required><br><br>

        <button type="submit">Ajouter</button>
    </form>

    <br>
    <a href="index.php">Retour</a>
</body>
</html>