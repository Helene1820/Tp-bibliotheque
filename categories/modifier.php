<?php
require_once "../config/Database.php";
require_once "../classes/Categorie.php";

$database = new Database();
$db = $database->getConnection();

$categorie = new Categorie($db);

$categorie->id = $_GET['id'];

if ($_POST) {
    $categorie->id = $_POST['id'];
    $categorie->libelle = $_POST['libelle'];

    if ($categorie->modifier()) {
        header("Location: index.php");
        exit();
    } else {
        echo "Erreur lors de la modification";
    }
}

$stmt = $categorie->lireUne();
$row = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="../style.css">
    <title>Modifier une catégorie</title>
</head>
<body>
    <h1>Modifier une catégorie</h1>

    <form method="POST">
        <input type="hidden" name="id" value="<?= $row['id'] ?>">

        <label>Libellé :</label><br>
        <input type="text" name="libelle" value="<?= $row['libelle'] ?>" required><br><br>

        <button type="submit">Modifier</button>
    </form>

    <br>
    <a href="index.php">Retour</a>
</body>
</html>