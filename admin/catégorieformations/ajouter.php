<?php

// Démarre la session 
session_start();  

// Récupérer les données du formulaire
$Nomcategorie = $_POST['Nom_CF'];
$Descriptioncategorie = $_POST['Description_CF'];

// Connexion à la base de données
include "../../inclu/functions.php";
$conn = connect();

try {
    // Création de la requête avec le champ 'archivé' à 1
    $requette = "INSERT INTO catégorief (Nom_CF, Description_CF, archivé) VALUES ('$Nomcategorie', '$Descriptioncategorie', 1)";
    
    // Exécution de la requête
    $resulat = $conn->query($requette);

    if ($resulat) {
        // Si l'ajout est fait
        header('Location: listecatégorieformations.php?ajout=ok');
    }

} catch(PDOException $e) {
    if($e->getCode() == 23000) {
        header('Location: listecatégorieformations.php?erreur=duplicate');
    } else {
        // Pour déboguer les autres erreurs éventuelles
        echo "Erreur : " . $e->getMessage();
    }
}
?>
