<?php
// Démarre la session 
session_start();  

// Récupérer les données du formulaire
$nomAdmin = $_POST['Nom_Ad'];
$emailAdmin = $_POST['Email_Ad'];
$telAdmin = $_POST['Tel_Ad'];
$motpasseAdmin = $_POST['Mot_pass_Ad'];

// Hasher le mot de passe avec md5
$motpasseHashe = md5($motpasseAdmin);

// Connexion à la base de données
include "../../inclu/functions.php";
$conn = connect();

try {
    // Utilisation de requête préparée pour éviter les injections SQL
    $requette = "INSERT INTO administrateur (Nom_Ad, Email_Ad, Tel_Ad, Mot_pass_Ad) 
                 VALUES (:nom, :email, :tel, :motpass)";

    $stmt = $conn->prepare($requette);
    $resulat = $stmt->execute([
        ':nom' => $nomAdmin,
        ':email' => $emailAdmin,
        ':tel' => $telAdmin,
        ':motpass' => $motpasseHashe
    ]);

    if ($resulat) {
        header('location:listesuperadmin.php?ajout=ok');
    }

} catch(PDOException $e) {
    if ($e->getCode() == 23000) {
        header('location:listesuperadmin.php?erreur=duplicate');
    } else {
        echo "Erreur : " . $e->getMessage();
    }
}
?>
