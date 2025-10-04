<?php
$idcategorie = $_GET['Id_CF'];

// Connexion à la base de données
include "../../inclu/functions.php";
$conn = connect();

// Requête pour archiver la catégorie (au lieu de la supprimer)
$requette = "UPDATE catégorief SET archivé = 0 WHERE Id_CF = :id";

// Préparation et exécution sécurisée
$stmt = $conn->prepare($requette);
$stmt->bindParam(':id', $idcategorie, PDO::PARAM_INT);
$resulat = $stmt->execute();


// Requête pour archiver la catégorie (au lieu de la supprimer)
$requette = "UPDATE catégorief SET statut = 'Archiver' WHERE Id_CF = :id";

// Préparation et exécution sécurisée
$stmt = $conn->prepare($requette);
$stmt->bindParam(':id', $idcategorie, PDO::PARAM_INT);
$resulat = $stmt->execute();

if ($resulat) {
    header('location:listecatégorieformations.php?archive=ok'); // Redirection avec message d'archivage
}
?>
