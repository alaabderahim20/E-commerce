<?php

session_start(); // Démarre la session 
include "../inclu/functions.php"; // Inclusion des fonctions 
$conn = connect();


// Vérifiez si un panier est défini dans la session (ou passez un id_panier)
if (!isset($_SESSION['Id_Pn'])) {
    echo "Aucun panier sélectionné.";
    exit;
}

$id_panier = $_SESSION['Id_Pn'];

// Récupérer les produits et quantités dans le panier
$sql = "SELECT Id_produit, Quantité FROM stock WHERE Id_Pn = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$id_panier]);
$produits = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (!$produits) {
    echo "Panier vide.";
    exit;
}

// Parcourir chaque produit du panier
foreach ($produits as $produit) {
    $id_produit = $produit['Id_produit'];
    $quantite_panier = $produit['Quantité'];

    // Vérifier la quantité en stock
    $sql_stock = "SELECT Quantité FROM stock WHERE Id_produit = ?";
    $stmt_stock = $conn->prepare($sql_stock);
    $stmt_stock->execute([$id_produit]);
    $stock = $stmt_stock->fetch(PDO::FETCH_ASSOC);

    if ($stock) {
        $quantite_stock = $stock['Quantité'];

        if ($quantite_stock >= $quantite_panier) {
            // Mise à jour du stock
            $nouvelle_quantite = $quantite_stock - $quantite_panier;
            $update_sql = "UPDATE stock SET Quantité = ? WHERE Id_produit = ?";
            $update_stmt = $conn->prepare($update_sql);
            $update_stmt->execute([$nouvelle_quantite, $id_produit]);
        } else {
            echo "Stock insuffisant pour le produit ID $id_produit.<br>";
        }
    } else {
        echo "Produit ID $id_produit non trouvé dans le stock.<br>";
    }
}

echo "Mise à jour du stock effectuée avec succès.";
?>
