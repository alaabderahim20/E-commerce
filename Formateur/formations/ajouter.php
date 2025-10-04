<?php

// Démarre la session 
session_start();  

//récupérer les données du formulaire

$TitreFormation = $_POST['Titre_F'];
$DétailsFormation = $_POST['Détails_F'];
$PrixFormation = $_POST['prix_F'];
$categorieFormation = $_POST['Id_CatégorieF'];
$duréeFormation = $_POST['durée_F'];



//upload image 

$target_dir = "../../images/"; //dossier pour upload l'image
$target_file = $target_dir . basename($_FILES["image_F"]["name"]); //la nouvel image 

if (move_uploaded_file($_FILES["image_F"]["tmp_name"], $target_file)) {

    $imageformation = $_FILES["image_F"]["name"];

} 
else {
    echo "Sorry, there was an error uploading your file.";
  }

// connexion à la base de données
include "../../inclu/functions.php";

$conn = connect();


try {

//Création de la réquette pour ajouter un produit
$requette = "INSERT INTO formation (Titre_F, Détails_F, prix_F, image_F, Id_CatégorieF, durée_F) VALUES('$TitreFormation','$DétailsFormation','$PrixFormation','$imageformation','$categorieFormation','$duréeFormation')";

//éxecution de la réquette 

$resulat = $conn->query($requette);



header('location:listeformations.php?ajout=ok'); // redirige l'administrateur vers la page liste formations



 
    
} catch(PDOException $e) {
    if($e->getCode() == 23000){

        header('location:listefomations.php?erreur=duplicate'); // redirige l'administrateur vers la page liste formation

   
    }
}


?>