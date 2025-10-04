<?php
$idcategorie = $_GET['Id_CP'];

// Connexion à la base de données
include "../../inclu/functions.php";
$conn = connect();

// Requête pour archiver la catégorie (au lieu de la supprimer)
$requette = "UPDATE catégoriepr SET archivé = 0 WHERE Id_CP = :id";

// Préparation et exécution sécurisée
$stmt = $conn->prepare($requette);
$stmt->bindParam(':id', $idcategorie, PDO::PARAM_INT);
$resulat = $stmt->execute();


// Requête pour archiver la catégorie (au lieu de la supprimer)
$requette = "UPDATE catégoriepr SET statut = 'Archiver' WHERE Id_CP = :id";

// Préparation et exécution sécurisée
$stmt = $conn->prepare($requette);
$stmt->bindParam(':id', $idcategorie, PDO::PARAM_INT);
$resulat = $stmt->execute();

if ($resulat) {
    header('location:liste.php?archive=ok'); // Redirection avec message d'archivage
}
?>
