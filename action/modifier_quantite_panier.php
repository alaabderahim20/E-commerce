<?php
// Démarre la session 
session_start();

// Définit le type de contenu de la réponse HTTP : application/json
header('Content-Type: application/json');

// Initialisation d'un tableau de réponse avec un état par défaut (échec)
$response = ['success' => false, 'message' => ''];

// Vérifie si le panier et la liste des produits existent dans la session
if (!isset($_SESSION['panier']) || !isset($_SESSION['panier'][3])) {
    $response['message'] = 'Panier non trouvé.';
    echo json_encode($response);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupère les données POST avec des valeurs par défaut si elles sont manquantes
    $index = isset($_POST['index']) ? (int)$_POST['index'] : -1; // index du produit dans le panier
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 0; // nouvelle quantité

    // Vérifie que l'index et la quantité sont valides
    if ($index < 0 || $quantity < 1) {
        $response['message'] = 'Paramètres invalides.';
        echo json_encode($response);
        exit;
    }

    // Vérifie si le produit avec l'index donné existe dans le panier
    if (isset($_SESSION['panier'][3][$index])) {
        // Met à jour la quantité du produit dans le panier
        $_SESSION['panier'][3][$index][0] = $quantity; // 0 = index de la quantité dans le tableau du produit

        // Marque la réponse comme un succès
        $response['success'] = true;
        $response['message'] = 'Quantité mise à jour avec succès.';
    } else {
        // Si aucun produit trouvé à cet index
        $response['message'] = 'Produit non trouvé dans le panier.';
    }
} else {
    // Si la méthode HTTP n’est pas POST
    $response['message'] = 'Méthode non autorisée.';
}

// Renvoie la réponse JSON au client (souvent un appel AJAX)
echo json_encode($response);
?>
