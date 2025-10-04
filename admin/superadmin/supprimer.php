<?php

$idAdmin = $_GET['Id_Ad'];


// connexion à la base de données
include "../../inclu/functions.php";

$conn = connect();


//Création de la réquette 

$requette = "DELETE  FROM administrateur WHERE Id_Ad= '$idAdmin'";


 //éxecution de la réquette 

 $resulat = $conn->query($requette);

 if ($resulat) {  // si la suppression est fait

    header('location:listesuperadmin.php?delete=ok'); // redirige l'administrateur vers la page liste super admin



 }
?>