<?php

// Démarre la session 
session_start();  

// Récupère l'identifiant du produit à supprimer
$id = $_GET['id'];

// L’élément [1] dans $_SESSION['panier'][3][$id] correspond au total pour ce produit
$total_supprimer = $_SESSION['panier'][3][$id][1];

// Soustrait ce montant du total global du panier 
$_SESSION['panier'][1] -= $total_supprimer;

// Supprime le produit du panier 
unset($_SESSION['panier'][3][$id]);

// Redirige l'utilisateur vers la page panier 
header('location:../panier.php');

?>
