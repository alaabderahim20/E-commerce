<?php

// Démarrage de la session 
session_start();  

// Vérifie si l'utilisateur est connecté 
if (!isset($_SESSION['email_Cl'])) {  
  
    header('location:../Client/connexion.php'); 
    exit(); // On arrête l'exécution du script après la redirection
}


include "../inclu/functions.php";

$conn = connect();

// Récupération des données envoyées par le formulaire en POST
$IDproduit = $_POST['Id_p'];
$quantitécommander = $_POST['quantité_CM'];
$Nomproduit = $_POST['Nom_p'];

$requette = "SELECT Prix_p, Nom_p FROM produits WHERE Id_p='$IDproduit'";  

// Exécution de la requête
$resulat = $conn->query($requette);

// Récupération du résultat sous forme de tableau associatif
$produit = $resulat->fetch();

$total_commande = $quantitécommander * $produit['Prix_p'];

// Si le panier n'existe pas encore dans la session, on le crée
if (!isset($_SESSION['panier'])) {
    // Création d'une structure de panier sous forme de tableau :
    $_SESSION['panier'] = array(null, 0, array(), array());
}

// Incrémentation du montant total du panier
$_SESSION['panier'][1] += $total_commande;

$panier_id = uniqid(); // Génère un identifiant unique pour la commande (optionnel, non présent dans le code initial)
$_SESSION['panier'][3][] = array($quantitécommander, $total_commande, $panier_id, $Nomproduit);

// Redirection vers la page panier pour permettre à l'utilisateur de finaliser la commande
header('location:../panier.php'); 
?>
