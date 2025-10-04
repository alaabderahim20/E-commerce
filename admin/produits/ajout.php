<?php

// Démarre la session 
session_start();  

//récupérer les données du formulaire

$Nomproduit = $_POST['Nom_p'];
$Descriptionproduit = $_POST['Description_p'];
$Prixproduit = $_POST['Prix_p'];
$categorie = $_POST['Id_Catégorie'];
$createur =  $_SESSION['Id_Ad'];
$quantité = $_POST['Quantité'];
$TVA = $_POST['TVA_p'];


//upload image 

$target_dir = "../../images/"; //dossier pour upload l'image
$target_file = $target_dir . basename($_FILES["Image_p"]["name"]); //la nouvel image 

if (move_uploaded_file($_FILES["Image_p"]["tmp_name"], $target_file)) {

    $imageproduit = $_FILES["Image_p"]["name"];

} 
else {
    echo "Sorry, there was an error uploading your file.";
  }

// connexion à la base de données
include "../../inclu/functions.php";

$conn = connect();


try {

//Création de la réquette pour ajouter un produit
$requette = "INSERT INTO produits (Nom_p, Description_p, Prix_p, créateur, Image_p, Id_Catégorie, TVA_p) VALUES('$Nomproduit','$Descriptionproduit','$Prixproduit','$createur','$imageproduit','$categorie','$TVA')";

//éxecution de la réquette 

$resulat = $conn->query($requette);

 

if ($resulat) {  // si l'ajouter est fait

    //pour récupérer la derniére ID
        $Idproduit = $conn->lastInsertId();

        //Création de la réquette pour ajouter un quantité de produit dans la table stock
        $requette2 = "INSERT INTO stock (Id_produit, Quantité, créateur) VALUES ('$Idproduit', '$quantité', '$createur')";
   

        if($conn->query($requette2)){

            header('location:listeproduit.php?ajout=ok'); // redirige l'administrateur vers la page liste catégorie


        }

}
    
} catch(PDOException $e) {
    if($e->getCode() == 23000){

        header('location:listeproduit.php?erreur=duplicate'); // redirige l'administrateur vers la page liste catégorie

   
    }
}


?>