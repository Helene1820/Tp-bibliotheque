<?php
require_once "../config/Database.php";
require_once "../classes/Auteur.php";

$database = new Database();
$db = $database->getConnection();

$auteur = new Auteur($db);

// récupérer l'id
$auteur->id = $_GET['id'];

// supprimer
if ($auteur->supprimer()) {
    header("Location: index.php");
    exit();
} else {
    echo "Erreur lors de la suppression";
}
?>