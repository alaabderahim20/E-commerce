<?php

// Démarre la session 
session_start();  


//récupérer les données du formulaire

$Nomcategorie = $_POST['Nom_CP'];
$Descriptioncategorie = $_POST['Description_CP'];
$createur =  $_SESSION['Id_Ad'];



// connexion à la base de données
include "../../inclu/functions.php";

$conn = connect();


try {

//Création de la réquette 
$requette = "INSERT INTO catégoriepr (Nom_CP,Description_CP,créateur, archivé) VALUES('$Nomcategorie','$Descriptioncategorie','$createur', 1)";


//éxecution de la réquette 

$resulat = $conn->query($requette);

if ($resulat) {  // si l'ajouter est fait
   
   header('location:liste.php?ajout=ok'); // redirige l'administrateur vers la page liste catégorie
   
}
    
} catch(PDOException $e) {
    if($e->getCode() == 23000){

        header('location:liste.php?erreur=duplicate'); // redirige l'administrateur vers la page liste catégorie

   
    }
}

?>