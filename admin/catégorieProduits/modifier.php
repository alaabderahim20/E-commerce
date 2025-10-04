<?php

// Démarre la session 
session_start();  


//récupérer les données du formulaire

$IDcategorie = $_POST['Id_CP'];
$Nomcategorie = $_POST['Nom_CP'];
$Descriptioncategorie = $_POST['Description_CP'];




// connexion à la base de données
include "../../inclu/functions.php";

$conn = connect();


// Création de la requête préparée
$requette = "UPDATE catégoriepr SET Nom_CP = :nom, Description_CP = :description WHERE Id_CP = :id";

// Préparation et exécution de la requête
$stmt = $conn->prepare($requette);

$resulat = $stmt->execute([
    ':nom' => $Nomcategorie,
    ':description' => $Descriptioncategorie,
    ':id' => $IDcategorie
]);

if ($resulat) {
    header('location:liste.php?modifier=ok');
}



?>