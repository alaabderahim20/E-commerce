<?php
session_start();

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (!isset($_SESSION['panier'][1]) || $_SESSION['panier'][1] <= 0) {
    die("Montant invalide.");
}

// Données du panier
$total_panier = $_SESSION['panier'][1];
$receiverWalletId = '6814cd1c9f3f9a0d784da336'; // Remplacez par votre Wallet ID
$apiKey = '6814cd1c9f3f9a0d784da330:9x4IhhHPvbYN3GHnQwNa0cO9'; // Remplacez par votre API Key

// Configuration des en-têtes HTTP
$headers = [
    "x-api-key: $apiKey",
    "Content-Type: application/json"
];

// Préparation des données à envoyer à Konnect
$data = [
    "receiverWalletId" => $receiverWalletId,
    "token" => "TND",
    "amount" => $total_panier * 1000, // Konnect utilise les millimes
    "type" => "immediate",
    "description" => "Paiement pour la commande #" . uniqid(),
    "acceptedPaymentMethods" => ["wallet", "bank_card", "e-DINAR"],
    "lifespan" => 10, // Durée de validité du lien de paiement en minutes
    "checkoutForm" => true,
    "addPaymentFeesToAmount" => true,
    "firstName" => $_SESSION['Nom_Cl'] ?? 'Client',
    "lastName" => $_SESSION['Prenom_Cl'] ?? 'Waialys',
    "phoneNumber" => $_SESSION['Tel_Cl'] ?? '00000000',
    "email" => $_SESSION['Email_Cl'] ?? 'client@waialys.tn',
    "orderId" => uniqid("waialys_"),
    "silentWebhook" => true,
    "successUrl" => "http://localhost/waialysformation/Paiement/success.php",
    "failureUrl" => "http://localhost/waialysformation/Paiement/failure.php",
    "theme" => "light"
];

// Initialisation de la requête cURL
$curl = curl_init();

curl_setopt_array($curl, [
    CURLOPT_URL => "https://api.sandbox.konnect.network/api/v2/payments/init-payment",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => json_encode($data),
    CURLOPT_HTTPHEADER => $headers
]);

$response = curl_exec($curl);
$err = curl_error($curl);
curl_close($curl);

// Gestion des erreurs cURL
if ($err) {
    die("Erreur cURL : " . $err);
}

// Décodage de la réponse
$response_data = json_decode($response, true);

// Pour déboguer : Affiche la réponse complète
echo '<pre>';
print_r($response_data);
echo '</pre>';

// Redirection si le paiement est bien initié
if (isset($response_data['payUrl'])) {
    header("Location: " . $response_data['payUrl']);
    exit;
} else {
    // Affiche les erreurs retournées par Konnect
    echo "Erreur lors de la création du paiement Konnect : ";
    print_r($response_data);
}
?>