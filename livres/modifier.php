<?php
require_once "../config/Database.php";
require_once "../classes/Livre.php";

$database = new Database();
$db = $database->getConnection();

$livre = new Livre($db);

// listes pour les selects
$auteurs = $db->query("SELECT id, nom FROM auteurs ORDER BY nom ASC");
$categories = $db->query("SELECT id, libelle FROM categories ORDER BY libelle ASC");

$livre->id = $_GET['id'];

if ($_POST) {
    $livre->id = $_POST['id'];
    $livre->titre = $_POST['titre'];
    $livre->isbn = $_POST['isbn'];
    $livre->annee = $_POST['annee'];
    $livre->quantite = $_POST['quantite'];
    $livre->auteur_id = $_POST['auteur_id'];
    $livre->categorie_id = $_POST['categorie_id'];

    if ($livre->modifier()) {
        header("Location: index.php");
        exit();
    } else {
        echo "Erreur lors de la modification";
    }
}

$stmt = $livre->lireUn();
$row = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="../style.css">
    <title>Modifier un livre</title>
</head>
<body>
    <h1>Modifier un livre</h1>

    <form method="POST">
        <input type="hidden" name="id" value="<?= $row['id'] ?>">

        <label>Titre :</label><br>
        <input type="text" name="titre" value="<?= $row['titre'] ?>" required><br><br>

        <label>ISBN :</label><br>
        <input type="text" name="isbn" value="<?= $row['isbn'] ?>" required><br><br>

        <label>Année :</label><br>
        <input type="number" name="annee" value="<?= $row['annee'] ?>" required><br><br>

        <label>Quantité :</label><br>
        <input type="number" name="quantite" value="<?= $row['quantite'] ?>" required><br><br>

        <label>Auteur :</label><br>
        <select name="auteur_id" required>
            <?php while($auteur = $auteurs->fetch(PDO::FETCH_ASSOC)): ?>
                <option value="<?= $auteur['id'] ?>" <?= ($auteur['id'] == $row['auteur_id']) ? 'selected' : '' ?>>
                    <?= $auteur['nom'] ?>
                </option>
            <?php endwhile; ?>
        </select><br><br>

        <label>Catégorie :</label><br>
        <select name="categorie_id" required>
            <?php while($categorie = $categories->fetch(PDO::FETCH_ASSOC)): ?>
                <option value="<?= $categorie['id'] ?>" <?= ($categorie['id'] == $row['categorie_id']) ? 'selected' : '' ?>>
                    <?= $categorie['libelle'] ?>
                </option>
            <?php endwhile; ?>
        </select><br><br>

        <button type="submit">Modifier</button>
    </form>

    <br>
    <a href="index.php">Retour</a>
</body>
</html>