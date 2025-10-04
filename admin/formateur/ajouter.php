<?php
// Démarre la session 
session_start();  

//récupérer les données du formulaire

$nomFrmt= $_POST['Nom_Fr'];
$prenomFrmt= $_POST['Prénom_Fr'];
$emailFrmt = $_POST['email_Fr'];
$telFrmt =  $_POST['Tel_Fr'];
$motpasseFrmt =  $_POST['Mot_pass_Fr'];
$spécialitéFrmt =  $_POST['spécialité'];


// Hasher le mot de passe avec md5
$motpasseHashe = md5($motpasseFrmt);

// Connexion à la base de données
include "../../inclu/functions.php";
$conn = connect();

try {
    // Utilisation de requête préparée pour éviter les injections SQL
    $requette = "INSERT INTO formateur (Nom_Fr,Prénom_Fr, email_Fr, Tel_Fr, Mot_pass_Fr, spécialité) 
                 VALUES (:nom, :prenom, :email, :tel, :motpass, :specialite)";

    $stmt = $conn->prepare($requette);
    $resulat = $stmt->execute([
        ':nom' => $nomFrmt,
        ':prenom' => $prenomFrmt,
        ':email' => $emailFrmt,
        ':tel' => $telFrmt,
        ':motpass' => $motpasseHashe,
        ':specialite' => $spécialitéFrmt
    ]);

    if ($resulat) {
        header('location:listeformateur.php?ajout=ok');
    }

} catch(PDOException $e) {
    if ($e->getCode() == 23000) {
        header('location:listeformateur.php?erreur=duplicate');
    } else {
        echo "Erreur : " . $e->getMessage();
    }
}
?>
