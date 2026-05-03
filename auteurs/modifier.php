<?php
require_once "../config/Database.php";
require_once "../classes/Auteur.php";

$database = new Database();
$db = $database->getConnection();

$auteur = new Auteur($db);

// récupérer l'id
$auteur->id = $_GET['id'];

// si formulaire envoyé
if ($_POST) {
    $auteur->id = $_POST['id'];
    $auteur->nom = $_POST['nom'];
    $auteur->prenom = $_POST['prenom'];
    $auteur->nationalite = $_POST['nationalite'];

    if ($auteur->modifier()) {
        header("Location: index.php");
        exit();
    } else {
        echo "Erreur lors de la modification";
    }
}

// lire l'auteur à modifier
$stmt = $auteur->lireUn();
$row = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="../style.css">
    <title>Modifier un auteur</title>
</head>
<body>
    <h1>Modifier un auteur</h1>

    <form method="POST">
        <input type="hidden" name="id" value="<?= $row['id'] ?>">

        <label>Nom :</label><br>
        <input type="text" name="nom" value="<?= $row['nom'] ?>" required><br><br>

        <label>Prénom :</label><br>
        <input type="text" name="prenom" value="<?= $row['prenom'] ?>" required><br><br>

        <label>Nationalité :</label><br>
        <input type="text" name="nationalite" value="<?= $row['nationalite'] ?>" required><br><br>

        <button type="submit">Modifier</button>
    </form>

    <br>
    <a href="index.php">Retour</a>
</body>
</html>