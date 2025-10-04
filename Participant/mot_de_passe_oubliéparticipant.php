<?php
session_start();  // Démarre la session 

// Vérification du reCAPTCHA uniquement si le formulaire est soumis
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Vérifie si le champ g-recaptcha-response existe dans $_POST
    if (isset($_POST['g-recaptcha-response'])) {
        $secretKey = "6LfIWycrAAAAAJatyDYsQ57sbotXzeBEjSDS2NLt";
        $recaptchaResponse = $_POST['g-recaptcha-response'];

        $verify = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=$secretKey&response=$recaptchaResponse");
        $responseData = json_decode($verify);

        if (!$responseData->success) {
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['g-recaptcha-response'])) {
        $secretKey = "6LfIWycrAAAAAJatyDYsQ57sbotXzeBEjSDS2NLt";
        $recaptchaResponse = $_POST['g-recaptcha-response'];

        $verify = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=$secretKey&response=$recaptchaResponse");
        $responseData = json_decode($verify);

        if (!$responseData->success) {
            $_SESSION['alert'] = [
                'icon' => 'error',
                'title' => 'Erreur reCAPTCHA',
                'text' => 'Veuillez compléter la validation reCAPTCHA.'
            ];
            header("Location: " . $_SERVER['PHP_SELF']);
            exit;
        }
    } else {
        $_SESSION['alert'] = [
            'icon' => 'error',
            'title' => 'reCAPTCHA manquant',
            'text' => 'Veuillez valider le reCAPTCHA.'
        ];
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }
}
        
}
    
}
           
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mot de passe oublié</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style1.css">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert2/11.16.1/sweetalert2.min.css">
    
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>

</head>
<body>

    <!-- Include page header -->
     <!-- Navbar -->
 <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <!-- Logo on the left -->
            <a class="navbar-brand" href="#">
                <img src="../images/logo.png" alt="Waialys Formation Logo" class="navbar-logo">
            </a>

            <!-- Toggler button for mobile -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Centered navigation links -->

           <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
                    <ul class="navbar-nav" style="font-weight: 550;">
                    <li class="nav-item">
                        <a class="nav-link"  href="../accueil.php">Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../Catégorieformations.php">Formations</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../index.php">Produits</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Contact</a>
                    </li>
                    
                    </ul> </div>


           
           



             <!-- Sign-up button on the right -->
        
            <div class="d-flex align-items-center">
                <a href="connexionparticipant.php" class="bnt-connexion me-2">
                <img src="../images-produits/add.png" alt="Connecter" class="me-2" width="48" title="Connecter">
                </a>
                <a href="inscription_participant.php" class="btn btn-outline-light ms-auto me-2">S'inscrire</a>
            </div>
    
        </div>
    </nav>

<!-- Fin Navbar -->

    <!-- Formulaire de réinitialisation -->
    <section class="vh-100" style="background-color: #eee;">
        <div class="container h-100">
            <div class="row d-flex justify-content-center align-items-center h-100">
                <div class="col-lg-12 col-xl-11">
                    <div class="card text-black" style="border-radius: 25px;">
                        <div class="card-body p-md-5">
                            <div class="row justify-content-center">
                                <div class="col-md-10 col-lg-6 col-xl-5 order-2 order-lg-1">
                               <p class="text-center h1 fw-bold mb-5 mx-1 mx-md-4 mt-5" style="white-space: nowrap; color:rgb(10, 124, 239);">Mot de passe oublié ?</p>

                                    <form action="" method="POST">


                                        <!-- input Email -->
                                        <div class="d-flex flex-row align-items-center mb-4">
                                            <div class="form-outline flex-fill mb-0">
                                                <i class="fas fa-envelope fa-lg me-4 fa-fw" style="color:#058df5;"></i>
                                                <label class="form-label">Votre Email <span class="text-danger">*</span></label>
                                                <input name="email_Part" type="email" class="form-control" placeholder="Votre@email.com" required />
                                            </div>
                                        </div>

                                        <!-- reCAPTCHA -->
                                        <div class="mb-3 mt-5 ms-5">
                                            <div class="g-recaptcha" data-sitekey="6LfIWycrAAAAABZynmyITnwV8uG_jImfszUGh7cK" data-callback="enableSubmitBtn"></div>
                                        </div>

                                        <!-- Button Envoyer Email-->
                                         <div class="frame">
                                            <button type="submit" class="custom-btn btn-3">
                                                <span>
                                                    <i class="fas fa-paper-plane"></i> Envoyer
                                                </span>
                                            </button>
                                        </div>
                                        
                                    </form>
                                </div>
                                <div class="col-md-10 col-lg-6 col-xl-7 d-flex align-items-center order-1 order-lg-2">
                                    <img src="../images/image_mot_de_passe_oublié.png" class="img-fluid" width="550" alt="Mot de passe oublié" style="border-radius: 20px;">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

      <!-- Footer -->
      <footer class="footer-section">
        <div class="container">
            <!-- Top Row: Logo, Navigation Links -->
            <div class="row align-items-center">
                <!-- Logo on the left -->
                <div class="col-md-3 text-center text-md-start">
                    <a href="#">
                        <img src="../images/logo.png" alt="Waialys Formation Logo" class="footer-logo">
                    </a>
                </div>
                <!-- Navigation Links (Centered) -->
                <div class="col-md-6">
                    <ul class="nav justify-content-end footer-nav" style="font-weight: 550;">
                        <li class="nav-item">
                            <a class="nav-link" href="../accueil.php">Accueil</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../Catégorieformations.php">Formations</a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link" href="../Index.php">Produits</a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link" href="#">Contact</a>
                        </li>
                    </ul>
                </div>
              
            </div>

            <!-- Slogan (Centered) -->
            
            <div>
                <p class="slogan">Votre partenaire en formation qui vous <br> accompagne vers l’expertise.</p>
            </div>
          

            <!-- Bottom Row: Copyright and Legal Links/Social Icons -->
            <div class="row align-items-center footer-bottom">
                <!-- Copyright on the left -->
                <div class="col-md-6 text-center text-md-start">
                    <p class="copyright">© 2025 Waialys Tous les droits sont réservés.</p>
                </div>
                <!-- Legal Links and Social Icons on the right -->
                <div class="col-md-6 text-center text-md-end">
                  <a href="#" class="legal-link">Mentions Légales</a>
                  <a href="#" class="legal-link">CGV</a>
                  <div class="social-icons d-inline-block ms-2 text-md-end">
                      <a href="https://www.linkedin.com/company/waialys-formation/" class="social-icon linkedin"><i class="fa-brands fa-linkedin"></i></a>
                      <a href="https://www.facebook.com/WaialysFormation?locale=fr_FR" class="social-icon facebook"><i class="fa-brands fa-facebook"></i></a>
                      <a href="https://www.instagram.com/waialys_formation/" class="social-icon instagram"><i class="fa-brands fa-instagram"></i></a>
                      <a href="https://api.whatsapp.com/send?phone=%2B21622044645&context=ARDsaaIARDfoSFM698KJwQRYT9Qh2IVu-DKqgZsZ-CMkGMHpCCxmXtY0BkwJ0Ck2znWZiAAlDOxGH8-CkgKajlhyel8ZULSVGeU_BIaxEut7t8Ou5A0fupS9kEjOFUyslv8p9zssV5AE-CLpU0UBird1mg&source=FB_Page&app=facebook&entry_point=page_cta&fbclid=IwY2xjawJMa-xleHRuA2FlbQIxMAABHaqviOMUAO4iBTqJgsA524vLLAoRXUYWvz6WwgB1s9DBKwUYV-988KoCzw_aem_JLiltRK5a-QOGBGwgPqWrQ" class="social-icon whatsapp"><i class="fa-brands fa-whatsapp"></i></a>
                  </div>
              </div>
            </div>
        </div>
    </footer>
    

    <!-- Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- SweetAlert2 -->
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert2/11.16.1/sweetalert2.all.min.js"></script>

     <?php if (isset($_SESSION['alert'])): ?>
        <script>
            Swal.fire({
                icon: '<?= $_SESSION['alert']['icon'] ?>',
                title: '<?= $_SESSION['alert']['title'] ?>',
                text: '<?= $_SESSION['alert']['text'] ?>',
                confirmButtonText: 'OK'
            });
        </script>
     <?php unset($_SESSION['alert']); endif; ?>

</body>
</html>

<?php
// Inclusion des fichiers PHPMailer
require '../libs/PHPMailer/src/PHPMailer.php';
require '../libs/PHPMailer/src/SMTP.php';
require '../libs/PHPMailer/src/Exception.php';

// Importation des classes PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Connexion à la base de données
include "../inclu/functions.php";
$servername = "localhost";
$DBuser = "root";
$DBpassword = "";
$DBname = "waialysformation";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$DBname", $DBuser, $DBpassword);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Échec de connexion à la base de données : " . $e->getMessage());
}

// Vérification de la soumission du formulaire
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!empty($_POST['email_Part'])) {
        $email = filter_var(trim($_POST['email_Part']), FILTER_SANITIZE_EMAIL);

        // Vérifier si l'email existe en base
        $stmt = $conn->prepare("SELECT Id_Part FROM participant WHERE email_Part = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        

        if ($user) {
            // Générer un token unique
            $token = bin2hex(random_bytes(4));
            $expiry = date("Y-m-d H:i:s", strtotime("+1 hour"));

            // Stocker le token dans la base de données
            $stmt = $conn->prepare("UPDATE participant SET reset_token = ?, reset_expiration = ? WHERE email_Part = ?");
            $stmt->execute([$token, $expiry, $email]);

            // Lien de réinitialisation
            $resetLink = "http://localhost/WaialysFormation/Participant/nouveau_mot_de_passeparticipant.php?reset_token=$token";

            // Envoi du mail
            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'alaabderahim20@gmail.com';
                $mail->Password = 'cvcd pstx jgqt ondn'; 
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port = 587;

                $mail->setFrom('alaabderahim20@gmail.com', 'Waialys Formation');
                $mail->addAddress($email);
                $mail->isHTML(true);
                $mail->Subject = 'Réinitialisation de votre mot de passe';
                $mail->Body = "
                                <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; color: #333;'>
                                    <p>Bonjour,</p>
                                    
                                    <p>Vous avez demandé à réinitialiser votre mot de passe. Cliquez sur le bouton ci-dessous pour procéder :</p>
                                    
                                    <div style='text-align: center; margin: 25px 0;'>
                                        <a href='$resetLink' style='background-color:rgb(18, 173, 100); color: white; padding: 12px 24px; text-align: center; text-decoration: none; display: inline-block; border-radius: 4px; font-weight: bold;'>
                                            Réinitialiser mon mot de passe
                                        </a>
                                    </div>
                                    
                                    <p style='color: #f44336;'><strong>Attention :</strong> Ce lien expirera dans une heure.</p>
                                    
                                    <p>Cordialement,<br>L'équipe de support</p>
                                    
                                    <hr style='border: none; border-top: 1px solid #eee; margin: 20px 0;'>
                                    
                                    <p style='font-size: 12px; color: #777;'>
                                        Si vous n'avez pas demandé cette réinitialisation, veuillez ignorer cet e-mail ou nous contacter.
                                    </p>
                                </div>
                            ";

                $mail->send();

                echo "<script>
                        Swal.fire({
                            icon: 'success',
                            title: 'Email envoyé',
                            text: 'Un email de réinitialisation a été envoyé. Vérifiez votre boîte email !',
                            confirmButtonText: 'OK'
                        });
                      </script>";
            } catch (Exception $e) {
                echo "<script>
                        Swal.fire({
                            icon: 'error',
                            title: 'Erreur',
                            text: 'L'email n'a pas pu être envoyé. Erreur : {$mail->ErrorInfo}',
                            confirmButtonText: 'OK'
                        });
                      </script>";
            }
        } else {
            echo "<script>
                    Swal.fire({
                        icon: 'error',
                        title: 'Erreur',
                        text: 'Aucun compte ne correspond à cet email.',
                        confirmButtonText: 'OK'
                    });
                  </script>";
        }
    }
}
?>
