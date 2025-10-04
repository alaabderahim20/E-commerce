<?php

$idFrmt = $_GET['Id_Fr'];


// connexion à la base de données
include "../../inclu/functions.php";

$conn = connect();


//Création de la réquette 

$requette = "DELETE  FROM formateur WHERE Id_Fr= '$idFrmt'";


 //éxecution de la réquette 

 $resulat = $conn->query($requette);

 if ($resulat) {  // si la suppression est fait

    header('location:listeformateur.php?delete=ok'); // redirige l'administrateur vers la page liste formateur



 }
?>