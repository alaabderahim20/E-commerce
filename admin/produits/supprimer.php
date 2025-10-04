<?php

$IDproduit = $_GET['Id_p'];


// connexion à la base de données
include "../../inclu/functions.php";

$conn = connect();


//Création de la réquette 

$requette = "DELETE  FROM produits WHERE Id_p= '$IDproduit'";



 //éxecution de la réquette 

 $resulat = $conn->query($requette);

 if ($resulat) {  // si la suppression est fait

    header('location:listeproduit.php?delete=ok'); // redirige l'administrateur vers la page liste catégorie



 }
?>