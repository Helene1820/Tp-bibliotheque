<?php
require_once "../config/Database.php";
require_once "../classes/Livre.php";

$database = new Database();
$db = $database->getConnection();

$livre = new Livre($db);

// récupérer auteurs
$auteurs = $db->query("SELECT id, nom FROM auteurs ORDER BY nom ASC");

// récupérer catégories
$categories = $db->query("SELECT id, libelle FROM categories ORDER BY libelle ASC");

if ($_POST) {
    $livre->titre = $_POST['titre'];
    $livre->isbn = $_POST['isbn'];
    $livre->annee = $_POST['annee'];
    $livre->quantite = $_POST['quantite'];
    $livre->auteur_id = $_POST['auteur_id'];
    $livre->categorie_id = $_POST['categorie_id'];

    if ($livre->ajouter()) {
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
    <title>Ajouter un livre</title>
</head>
<body>
    <h1>Ajouter un livre</h1>

    <form method="POST">
        <label>Titre :</label><br>
        <input type="text" name="titre" required><br><br>

        <label>ISBN :</label><br>
        <input type="text" name="isbn" required><br><br>

        <label>Année :</label><br>
        <input type="number" name="annee" required><br><br>

        <label>Quantité :</label><br>
        <input type="number" name="quantite" required><br><br>

        <label>Auteur :</label><br>
        <select name="auteur_id" required>
            <option value="">Choisir un auteur</option>
            <?php while($auteur = $auteurs->fetch(PDO::FETCH_ASSOC)): ?>
                <option value="<?= $auteur['id'] ?>"><?= $auteur['nom'] ?></option>
            <?php endwhile; ?>
        </select><br><br>

        <label>Catégorie :</label><br>
        <select name="categorie_id" required>
            <option value="">Choisir une catégorie</option>
            <?php while($categorie = $categories->fetch(PDO::FETCH_ASSOC)): ?>
                <option value="<?= $categorie['id'] ?>"><?= $categorie['libelle'] ?></option>
            <?php endwhile; ?>
        </select><br><br>

        <button type="submit">Ajouter</button>
    </form>

    <br>
    <a href="index.php">Retour</a>
</body>
</html>