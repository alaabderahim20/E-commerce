<?php


// Démarre la session

session_start();  

// Récupérer les données du formulaire
$IDstock = $_POST['Id_S'];
$Quantitéproduit = $_POST['Quantité'];



    // Connexion à la base de données

    include "../../inclu/functions.php";

    $conn = connect();

    // Création de la requête préparée

    $requette = "UPDATE stock SET Quantité = :quantite WHERE Id_S = :id";

    // Préparation et exécution de la requête

    $stmt = $conn->prepare($requette);

    $resulat = $stmt->execute([
        ':quantite' => $Quantitéproduit,
        ':id' => $IDstock
    ]);

    if ($resulat) {
        header('location:listestock.php?modifier=ok');
    }

?>
