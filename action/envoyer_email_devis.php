<?php
// Démarre une session pour stocker les données utilisateur
session_start();

// Vérifie si la requête reçue est bien de type POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    // Si ce n'est pas une requête POST, on renvoie une erreur au format JSON
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
    exit;
}

// Récupère les données envoyées par le formulaire (avec vérification si elles existent)
$nomClient = isset($_POST['nomClient']) ? $_POST['nomClient'] : '';
$emailClient = isset($_POST['emailClient']) ? $_POST['emailClient'] : '';
$entrepriseClient = isset($_POST['entrepriseClient']) ? $_POST['entrepriseClient'] : 'Non spécifiée';
$numeroDevis = isset($_POST['numeroDevis']) ? $_POST['numeroDevis'] : '';
$montantTTC = isset($_POST['montantTTC']) ? $_POST['montantTTC'] : '0';

// Vérifie que les données essentielles ont bien été fournies
if (empty($nomClient) || empty($emailClient) || empty($numeroDevis)) {
    // Si une donnée importante est manquante, on arrête le script et on renvoie une erreur JSON
    echo json_encode(['success' => false, 'message' => 'Données manquantes']);
    exit;
}

// Inclusion des classes PHPMailer nécessaires pour envoyer l'email
require '../libs/PHPMailer/src/PHPMailer.php';
require '../libs/PHPMailer/src/SMTP.php';
require '../libs/PHPMailer/src/Exception.php';

// Importation des namespaces des classes utilisées
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Adresse email à laquelle sera envoyé le message
$destinataire = 'alaabderahim20@gmail.com';
// Sujet de l'email
$sujet = 'Validation de devis #' . $numeroDevis;

// Contenu HTML de l'email (mise en forme du message)
$message = '
<html>
<head>
    <title>Validation de devis</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background-color: #f8f9fa; padding: 20px; text-align: center; }
        .content { padding: 20px; }
        .footer { background-color: #f8f9fa; padding: 20px; text-align: center; font-size: 12px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Validation de devis #' . $numeroDevis . '</h2>
        </div>
        <div class="content">
            <p>Un client a validé un devis sur votre site web.</p>
            <p><strong>Détails du client :</strong></p>
            <ul>
                <li><strong>Nom :</strong> ' . htmlspecialchars($nomClient) . '</li>
                <li><strong>Email :</strong> ' . htmlspecialchars($emailClient) . '</li>
                <li><strong>Entreprise :</strong> ' . htmlspecialchars($entrepriseClient) . '</li>
            </ul>
            <p><strong>Détails du devis :</strong></p>
            <ul>
                <li><strong>Numéro de devis :</strong> ' . htmlspecialchars($numeroDevis) . '</li>
                <li><strong>Montant total TTC :</strong> ' . htmlspecialchars($montantTTC) . ' TND</li>
            </ul>
            <p>Le client valider le devis pour passer au paiement.</p>
        </div>
        <div class="footer">
            <p>Ce message a été envoyé automatiquement depuis votre site web Waialys Formation.</p>
        </div>
    </div>
</body>
</html>
';

try {
    // Création d'une instance de l'objet PHPMailer
    $mail = new PHPMailer(true);
    
    // Configuration du serveur SMTP de Gmail
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com'; // Adresse du serveur SMTP
    $mail->SMTPAuth = true; // Active l'authentification SMTP
    $mail->Username = 'alaabderahim20@gmail.com'; // Adresse email utilisée pour l'envoi
    $mail->Password = 'cvcd pstx jgqt ondn'; // Mot de passe d'application Gmail
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // Chiffrement sécurisé
    $mail->Port = 587; // Port SMTP sécurisé

    // Paramètres de l'email
    $mail->setFrom('alaabderahim20@gmail.com', 'Waialys Formation'); // Expéditeur
    $mail->addAddress($destinataire); // Destinataire principal
    $mail->addReplyTo($emailClient, $nomClient); // Permet de répondre directement au client

    // Contenu de l'email (HTML + version texte alternative)
    $mail->isHTML(true); // Permet l'interprétation du HTML
    $mail->Subject = $sujet; // Sujet de l'email
    $mail->Body = $message; // Contenu HTML
    $mail->AltBody = strip_tags(str_replace(['<br>', '</p>'], ["\n", "\n\n"], $message)); // Version texte brut

    // Envoi de l'email
    $mail->send();

    // Mise à jour de la session pour indiquer que le devis est validé
    $_SESSION['devis_valide'] = true;
    $_SESSION['numero_devis'] = $numeroDevis;

    // Réponse JSON de succès
    echo json_encode(['success' => true]);
} catch (Exception $e) {
    // En cas d’erreur lors de l’envoi du mail, on capture l’exception et on retourne un message d’erreur
    echo json_encode([
        'success' => false, 
        'message' => 'Erreur lors de l\'envoi de l\'email: ' . $mail->ErrorInfo
    ]);
}
?>
