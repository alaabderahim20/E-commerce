<?php
// Inclusion des fichiers PHPMailer
require 'libs/PHPMailer/src/PHPMailer.php';
require 'libs/PHPMailer/src/SMTP.php';
require 'libs/PHPMailer/src/Exception.php';

// Importation des classes PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Vérification de la soumission du formulaire
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupération et nettoyage des données
    $name = htmlspecialchars(trim($_POST["name"]));
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $subject = htmlspecialchars(trim($_POST["subject"]));
    $message = nl2br(htmlspecialchars(trim($_POST["message"])));

    // Validation des données
    if (empty($name) || empty($message) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo "Veuillez remplir correctement tous les champs.";
        exit;
    }

    // Envoi du mail
    $mail = new PHPMailer(true);
    try {
        // Configuration SMTP (exemple pour Gmail)
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'alaabderahim20@gmail.com'; // Votre email Gmail
        $mail->Password = 'cvcd pstx jgqt ondn'; // Votre mot de passe d'application
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        // Destinataires
        $mail->setFrom($email, $name);
        $mail->addAddress('alaabderahim20@gmail.com'); // Email de réception
        $mail->addReplyTo($email, $name); // Permettre de répondre directement

        // Format HTML
        $mail->isHTML(true);
        $mail->Subject = "Nouveau message de contact : $subject";
        $mail->Body = "
            <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; color: #333;'>
                <h2 style='color: rgb(18, 173, 100);'>Nouveau message de contact</h2>
                
                <p><strong>Nom :</strong> $name</p>
                <p><strong>Email :</strong> $email</p>
                <p><strong>Sujet :</strong> $subject</p>
                
                <div style='background-color: #f9f9f9; padding: 15px; border-radius: 5px; margin: 15px 0;'>
                    <strong>Message :</strong><br>
                    $message
                </div>
                
                <hr style='border: none; border-top: 1px solid #eee; margin: 20px 0;'>
                
                <p style='font-size: 12px; color: #777;'>
                    Message envoyé via le formulaire de contact de Waialys Formation
                </p>
            </div>
        ";

        // Envoi
        $mail->send();
        
        // Réponse JSON pour AJAX
        echo json_encode([
            'success' => true,
            'message' => 'Merci ! Votre message a été envoyé avec succès.'
        ]);
    } catch (Exception $e) {
        // Réponse d'erreur
        echo json_encode([
            'success' => false,
            'message' => "Une erreur s'est produite : " . $mail->ErrorInfo
        ]);
    }
} else {
    http_response_code(403);
    echo "Accès refusé : méthode non autorisée.";
}
?>