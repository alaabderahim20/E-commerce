<?php
session_start();

include "inclu/functions.php";

// Vérifier si la requête est de type POST et contient des données JSON
$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['commandes']) || !is_array($input['commandes'])) {
    echo json_encode(['success' => false, 'message' => 'Données invalides']);
    exit;
}

$commandes = $input['commandes'];
$prices = [];

// Récupérer les IDs des produits
$productIds = [];
foreach ($commandes as $commande) {
    if (isset($commande[2]) && is_numeric($commande[2])) {
        $productIds[] = $commande[2];
    }
}

// Si aucun ID de produit valide n'a été trouvé
if (empty($productIds)) {
    echo json_encode(['success' => false, 'message' => 'Aucun produit valide trouvé']);
    exit;
}

// Préparer la requête pour récupérer les prix
$placeholders = implode(',', array_fill(0, count($productIds), '?'));
$query = "SELECT ID_p, Prix_p FROM produits WHERE ID_p IN ($placeholders)";
$stmt = $connexion->prepare($query);

// Lier les paramètres
$types = str_repeat('i', count($productIds)); // 'i' pour integer
$stmt->bind_param($types, ...$productIds);

// Exécuter la requête
$stmt->execute();
$result = $stmt->get_result();

// Récupérer les résultats
while ($row = $result->fetch_assoc()) {
    $prices[$row['ID_p']] = (float)$row['Prix_p'];
}

$stmt->close();

// Retourner les prix au format JSON
echo json_encode([
    'success' => true,
    'prices' => $prices
]);
?>