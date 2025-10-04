<?php

// Démarre la session 
session_start();  


//récupérer les données du formulaire

$IDproduit = $_POST['Id_p'];
$Nomproduit = $_POST['Nom_p'];
$Descriptionproduit = $_POST['Description_p'];
$Prixproduit = $_POST['Prix_p'];
$Imageproduit = $_POST['Image_p'];
$TVA = $_POST['TVA_p'];





// connexion à la base de données
include "../../inclu/functions.php";

$conn = connect();


// Création de la requête préparée
$requette = "UPDATE produits SET Nom_p = :nom, Description_p = :description, Prix_p = :prix, Image_p = :image, TVA_p = :TVA  WHERE Id_p = :id";

// Préparation et exécution de la requête
$stmt = $conn->prepare($requette);

$resulat = $stmt->execute([
    ':nom' => $Nomproduit,
    ':description' => $Descriptionproduit,
    ':id' => $IDproduit,
    ':prix' => $Prixproduit,
    ':image' => $Imageproduit,
    ':TVA' => $TVA

]);

if ($resulat) {
    header('location:listeproduit.php?modifier=ok');
}



?>