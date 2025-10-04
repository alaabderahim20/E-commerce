<?php

// Démarre la session 
session_start();  


//récupérer les données du formulaire

$idAdmin= $_POST['Id_Ad'];
$nomAdmin= $_POST['Nom_Ad'];
$emailAdmin = $_POST['Email_Ad'];
$telAdmin =  $_POST['Tel_Ad'];
$motpasseAdmin =  $_POST['Mot_pass_Ad'];





// connexion à la base de données
include "../../inclu/functions.php";

$conn = connect();


// Création de la requête préparée
$requette = "UPDATE administrateur SET Nom_Ad = :nom, Email_Ad = :email, Tel_Ad = :tel, Mot_pass_Ad = :motpasse WHERE Id_Ad = :id";

// Préparation et exécution de la requête
$stmt = $conn->prepare($requette);

$resulat = $stmt->execute([
    ':nom' => $nomAdmin,
    ':email' => $emailAdmin,
    ':tel' => $telAdmin,
    ':motpasse' => $motpasseAdmin,
    ':id' => $idAdmin
    
]);

if ($resulat) {
    header('location:listesuperadmin.php?modifier=ok');
}



?>