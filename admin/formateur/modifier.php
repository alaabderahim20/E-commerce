<?php

// Démarre la session 
session_start();  


//récupérer les données du formulaire

$idFrmt= $_POST['Id_Fr'];
$nomFrmt= $_POST['Nom_Fr'];
$prenomFrmt= $_POST['Prénom_Fr'];
$emailFrmt = $_POST['email_Fr'];
$telFrmt =  $_POST['Tel_Fr'];
$motpasseFrmt =  $_POST['Mot_pass_Fr'];
$spécialitéFrmt =  $_POST['spécialité'];






// connexion à la base de données
include "../../inclu/functions.php";

$conn = connect();


// Création de la requête préparée
$requette = "UPDATE formateur SET Nom_Fr = :nom, Prénom_Fr = :prenom, email_Fr = :email, Tel_Fr = :tel, Mot_pass_Fr = :motpasse, spécialité = :specialite WHERE Id_Fr = :id";

// Préparation et exécution de la requête
$stmt = $conn->prepare($requette);

$resulat = $stmt->execute([
    ':nom' => $nomFrmt,
    ':prenom' => $prenomFrmt,
    ':email' => $emailFrmt,
    ':tel' => $telFrmt,
    ':motpasse' => $motpasseFrmt,
    ':specialite' => $spécialitéFrmt,
    ':id' => $idFrmt
    
]);

if ($resulat) {
    header('location:listeformateur.php?modifier=ok');
}



?>