<?php
// Démarre la session 
session_start();  

//récupérer les données du formulaire
$IDformation = $_POST['Id_F'];
$TitreFormation = $_POST['Titre_F'];
$DétailsFormation = $_POST['Détails_F'];
$PrixFormation = $_POST['prix_F'];
$imageformation = $_POST['image_F'];
$duréeformation = $_POST['durée_F'];


// connexion à la base de données
include "../../inclu/functions.php";
$conn = connect();

// Création de la requête préparée - Utiliser des noms de paramètres sans accents
$requette = "UPDATE formation SET Titre_F = :titre, Détails_F = :details, prix_F = :prix, durée_F = :duree, image_F = :image WHERE Id_F = :id";

// Préparation et exécution de la requête
$stmt = $conn->prepare($requette);

$resulat = $stmt->execute([
    ':titre' => $TitreFormation,
    ':details' => $DétailsFormation, // Changé de :détails à :details (sans accent)
    ':prix' => $PrixFormation,
    ':duree'=> $duréeformation,
    ':image' => $imageformation,
    ':id' => $IDformation
]);

if ($resulat) {
    header('location:listeformations.php?modifier=ok');
}
?>