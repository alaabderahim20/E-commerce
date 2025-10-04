<?php

$idpanier = $_GET['Id_Pn'];


// connexion à la base de données
include "../../inclu/functions.php";

$conn = connect();


//Création de la réquette 

$requette = "UPDATE panier SET etat_Pn = 'Livré' WHERE Id_Pn = $idpanier";


 //éxecution de la réquette 

 $resulat = $conn->query($requette);

 if ($resulat) {  // si la modification est fait

    header('location:listepanier.php?etat1=Livré'); // redirige l'administrateur vers la page liste des paniers des clients



 }
?>