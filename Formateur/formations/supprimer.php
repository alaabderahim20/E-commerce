<?php

$IDformation = $_GET['Id_F'];


// connexion à la base de données
include "../../inclu/functions.php";

$conn = connect();


//Création de la réquette 

$requette = "DELETE  FROM formation WHERE Id_F= '$IDformation'";



 //éxecution de la réquette 

 $resulat = $conn->query($requette);

 if ($resulat) {  // si la suppression est fait

    header('location:listeformations.php?delete=ok'); // redirige l'administrateur vers la page liste catégorie



 }
?>