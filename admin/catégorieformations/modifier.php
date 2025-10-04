<?php

// Démarre la session 
session_start();  


//récupérer les données du formulaire

$IDcategorie = $_POST['Id_CF'];
$Nomcategorie = $_POST['Nom_CF'];
$Descriptioncategorie = $_POST['Description_CF'];




// connexion à la base de données
include "../../inclu/functions.php";

$conn = connect();


// Création de la requête préparée
$requette = "UPDATE catégorief SET Nom_CF = :nom, Description_CF = :description WHERE Id_CF = :id";

// Préparation et exécution de la requête
$stmt = $conn->prepare($requette);

$resulat = $stmt->execute([
    ':nom' => $Nomcategorie,
    ':description' => $Descriptioncategorie,
    ':id' => $IDcategorie
]);

if ($resulat) {
    header('location:listecatégorieformations.php?modifier=ok');
}



?>