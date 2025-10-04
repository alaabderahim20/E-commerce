<?php
session_start();

$paymentId = $_GET['paymentId'] ?? null;

if (!$paymentId) {
    die("Aucun ID de paiement reçu.");
}

// Interrogez l’API Konnect pour vérifier le statut du paiement
$apiKey = '6814cd1c9f3f9a0d784da330:9x4IhhHPvbYN3GHnQwNa0cO9';
$headers = [
    "x-api-key: $apiKey",
    "Content-Type: application/json"
];

$curl = curl_init();
curl_setopt_array($curl, [
    CURLOPT_URL => "https://api.sandbox.konnect.network/api/v2/payments/$paymentId",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => $headers
]);

$response = curl_exec($curl);
curl_close($curl);

$data = json_decode($response, true);

// Vérifiez que le paiement est bien réussi
if (isset($data['status']) && $data['status'] === 'completed') {
    // Redirigez vers la page de succès
    header("Location: success.php?paymentId=$paymentId");
    exit;
} else {
    echo "Le paiement n’a pas été confirmé.";
    print_r($data);
}
