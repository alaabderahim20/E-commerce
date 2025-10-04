<?php
session_start();

if (isset($_SESSION['Nom_Part'])) {
    header('location:profileparticipant.php');
    exit();
}

include "../inclu/functions.php";
$loginError = '';


// Vérifier si formulaire soumis
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'] ?? '';
    $mot_passe = $_POST['mot_passe'] ?? '';

    // Vérifier d'abord si reCAPTCHA est présent
    if (!isset($_POST['g-recaptcha-response']) || empty($_POST['g-recaptcha-response'])) {
        $recaptchaError = "Veuillez compléter la vérification reCAPTCHA.";
    } else {
        // Vérification reCAPTCHA auprès de Google
        $secretkey = '6LfIWycrAAAAAJatyDYsQ57sbotXzeBEjSDS2NLt';
        $verifyResponse = file_get_contents(
            'https://www.google.com/recaptcha/api/siteverify?secret=' . $secretkey . '&response=' . $_POST['g-recaptcha-response']
        );
        $response = json_decode($verifyResponse);

        if (!$response->success) {
            $recaptchaError = "La vérification reCAPTCHA a échoué. Veuillez réessayer.";
        } else {
            // Si reCAPTCHA ok, procéder à la connexion utilisateur
            $user = Connectparticipant(['email_Part' => $email, 'mot_passe_Part' => $mot_passe]);

            if ($user === "email_not_found") {
                $loginError = "Aucun compte n'existe avec cet email.";
            } elseif ($user === "wrong_password") {
                $loginError = "Mot de passe incorrect. Veuillez réessayer.";
            } elseif (is_array($user) && count($user) > 0) {
                // Connexion réussie : définir les sessions
                $_SESSION['Id_Part'] = $user['Id_Part'];
                $_SESSION['email_Part'] = $user['email_Part'];
                $_SESSION['Nom_Part'] = $user['Nom_Part'];
                $_SESSION['Prénom_Part'] = $user['Prénom_Part'];
                $_SESSION['mot_passe_Part'] = $user['mot_passe_Part'];
                $_SESSION['tel_Part'] = $user['tel_Part'];
               


                // Afficher la notification avec redirection
                ?>
                <!DOCTYPE html>
                <html lang="fr">
                <head>
                    <meta charset="UTF-8">
                    <meta name="viewport" content="width=device-width, initial-scale=1.0">
                    <title>Connexion réussie</title>
                    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert2/11.16.1/sweetalert2.min.css">
                    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert2/11.16.1/sweetalert2.min.js"></script>
                </head>
                <body>
                    <audio id="successSound" src="../sounds/success.mp3" preload="auto"></audio>
                    <script>
                        document.addEventListener("DOMContentLoaded", function() {
                            document.getElementById('successSound').play().catch(e => console.log(e));
                            Swal.fire({
                                title: "Connexion réussie 🎉",
                                text: "Bienvenue <?php echo $user['Prénom_Part'] . ' ' . $user['Nom_Part']; ?>",
                                icon: "success",
                                showConfirmButton: false, // Masquer le bouton OK
                                timer: 3000,
                                timerProgressBar: true,
                                willClose: () => {
                                    window.location.href = "profileparticipant.php";
                                }
                            });
                        });
                    </script>
                </body>
                </html>
                <?php
                exit();
                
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
    <title>Page Connexion</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="../css/style1.css">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert2/11.16.1/sweetalert2.min.css">
    <!-- Google Recaptcha -->
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</head>
<body>

<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($loginError) && $loginError !== ''): ?>
  <script>
      document.addEventListener('DOMContentLoaded', function() {
          Swal.fire({
              title: 'Erreur de connexion',
              text: <?php echo json_encode($loginError); ?>,
              icon: 'error',
              confirmButtonText: 'OK'
          });
      });
  </script>
<?php endif; ?>

<?php if (isset($recaptchaError)): ?>
  <script>
      document.addEventListener('DOMContentLoaded', function() {
          Swal.fire({
              title: 'Erreur reCAPTCHA',
              text: <?php echo json_encode($recaptchaError); ?>,
              icon: 'error',
              confirmButtonText: 'OK'
          });
      });
  </script>
<?php endif; ?>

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


   

  <!-- Connexion Form -->
  <section style="background-color: #eee;">
    <div class="container h-100">
      <div class="row d-flex justify-content-center align-items-center h-100">
        <div class="col-lg-12 col-xl-11">
          <div class="card text-black" style="border-radius: 25px;">
            <div class="card-body p-md-5">
              <div class="row justify-content-center">
                <div class="col-md-10 col-lg-6 col-xl-5 order-2 order-lg-1">
                  <p class="text-center h1 fw-bold mb-5 mx-1 mx-md-4 mt-4" style="color:rgb(10, 124, 239);">Connecter</p>

                  <form action="connexionparticipant.php" method="POST" id="connectparticipant">
                    <?php if(isset($recaptchaError)): ?>
                      <div class="alert alert-danger"><?php echo $recaptchaError; ?></div>
                    <?php endif; ?>

                    <div class="d-flex flex-row align-items-center mb-4">
                      <div class="form-outline flex-fill mb-0">
                         <i class="fas fa-envelope fa-lg me-3 fa-fw" style="color:#058df5;"></i>
                        <label class="form-label" for="email">Votre Email <span class="text-danger">*</span></label>
                        <input type="email" id="email" class="form-control" name="email" placeholder="Votre@email.com"/>
                        
                      </div>
                    </div>

                    <div class="d-flex flex-row align-items-center mb-4">
                        <div class="form-outline flex-fill mb-0 position-relative">
                            <i class="fas fa-lock fa-lg me-3 fa-fw" style="color:#058df5;"></i>
                            <label class="form-label" for="mot_passe">Mot de passe <span class="text-danger">*</span></label>
                            <div class="position-relative">
                                <input type="password" id="mot_passe" class="form-control" name="mot_passe" placeholder="********" style="padding-right: 40px;" />
                                <button type="button" class="btn btn-link position-absolute" style="right: -37px; top: -22px; transform: translateY(-50%); background: none; border: none; color: rgb(12, 152, 246);" onclick="togglePassword('mot_passe')">
                                    <i class="fas fa-eye" id="eyeIcon-mot_passe"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <script>
                    function togglePassword(inputId) {
                        const input = document.getElementById(inputId);
                        const icon = document.getElementById(`eyeIcon-${inputId}`);
                        
                        if (input.type === "password") {
                            input.type = "text";
                            icon.classList.remove("fa-eye");
                            icon.classList.add("fa-eye-slash");
                        } else {
                            input.type = "password";
                            icon.classList.remove("fa-eye-slash");
                            icon.classList.add("fa-eye");
                        }
                    }
                    </script>


                    <div class="d-flex justify-content-around align-items-center mb-4">
                      <a href="mot_de_passe_oubliéparticipant.php" style="text-decoration: none;">Mot de passe oublié?</a>                     
                    </div>

                    <div class="d-flex justify-content-around align-items-center mb-4">
                        Vous n'avez pas de compte?<a href="inscription_participant.php" style="color:rgb(10, 124, 239); text-decoration: none;">Créer un compte</a>
                    </div>

                    <div class="mb-3 mt-5 ms-5">
                        <div class="g-recaptcha" data-sitekey="6LfIWycrAAAAABZynmyITnwV8uG_jImfszUGh7cK" data-callback="enableSubmitBtn"></div>
                    </div>

                    <div class="frame">
                        <button id="mySubmitBtn" type="submit" class="custom-btn btn-3">
                            <span>
                                <i class="fas fa-sign-in-alt"></i> Connecter
                            </span>
                        </button>
                    </div>

                  </form>
                </div>
                <div class="col-md-10 col-lg-6 col-xl-7 d-flex align-items-center order-1 order-lg-2">
                  <img src="../images/image_page_connexion.png" class="img-fluid" alt="Sample image" style="border-radius: 20px;">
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
        <div class="row align-items-center">
            <div class="col-md-3 text-center text-md-start">
                <a href="#">
                    <img src="../images/logo.png" alt="Waialys Formation Logo" class="footer-logo">
                </a>
            </div>
            <div class="col-md-6">
                <ul class="nav justify-content-end footer-nav" style="font-weight: 550;">
                    <li class="nav-item"><a class="nav-link" href="../accueil.php">Accueil</a></li>
                    <li class="nav-item"><a class="nav-link" href="../Catégorieformations.php">Formations</a></li>
                    <li class="nav-item"><a class="nav-link" href="../Index.php">Produits</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Contact</a></li>
                </ul>
            </div>
        </div>
        <div><p class="slogan">Votre partenaire en formation qui vous accompagne vers l'expertise.</p></div>
        <div class="row align-items-center footer-bottom">
            <div class="col-md-6 text-center text-md-start">
                <p class="copyright">© 2025 Waialys Tous les droits sont réservés.</p>
            </div>
            <div class="col-md-6 text-center text-md-end">
              <a href="#" class="legal-link">Mentions Légales</a>
              <a href="#" class="legal-link">CGV</a>
              <div class="social-icons d-inline-block ms-2 text-md-end">
                  <a href="https://www.linkedin.com/company/waialys-formation/" class="social-icon linkedin"><i class="fa-brands fa-linkedin"></i></a>
                  <a href="https://www.facebook.com/WaialysFormation?locale=fr_FR" class="social-icon facebook"><i class="fa-brands fa-facebook"></i></a>
                  <a href="https://www.instagram.com/waialys_formation/" class="social-icon instagram"><i class="fa-brands fa-instagram"></i></a>
                  <a href="https://api.whatsapp.com/send?phone=%2B21622044645&context=ARDsaaIARDfoSFM698KJwQRYT9Qh2IVu-DKqgZsZ-CMkGMHpCCxmXtY0BkwJ0Ck2znWZiAAlDOxGH8-CkgKajlhyel8ZULSVGeU_BIaxEut7t8Ou5A0fupS9kEjOFUyslv8Fllpmiygllswr0BOtjt0iOabhtJ4jFmuS8C7drfX43tNe9vSiH2JvnG7tLr_5aS0P0KLzCGm0VejgRygw0kvM7kCktpa4hP2qVk1Kn3Jbz1ZsP6iHl5JKYXj1ezftdqFwJb4bx2yfuym2tN-cTbTL31Gr8hNpwZANXOTk0jx4fcaSxzDlhDT_F6R3_XjqlQTeU5I5z2PZtcsqv0-k5J0jmVh2s3JWw-8c1Mv5R7zKttKtSTrsYH8l37g==" class="social-icon whatsapp"><i class="fa-brands fa-whatsapp"></i></a>
              </div>
            </div>
        </div>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert2/11.16.1/sweetalert2.min.js"></script>
  <script>
    function enableSubmitBtn() {
      document.getElementById("mySubmitBtn").disabled = false;
    }
    
    // Disable submit button initially
    document.addEventListener('DOMContentLoaded', function() {
      document.getElementById("mySubmitBtn").disabled = true;
    });
    
    $('#connectparticipant').submit(function () {
        if ($('#email').val() == "" && $('#mot_passe').val() == "") {
            Swal.fire({
                icon: 'warning',
                title: 'Champ requis',
                text: 'Il faut remplir les champs avec vos Coordonnées de Compte...',
                confirmButtonText: 'OK',
            });
            return false; // Empêche l'envoi
        }

        if ($('#email').val() == "") {
            Swal.fire({
                icon: 'warning',
                title: 'Champ requis',
                text: 'Il faut Saisir votre Email ...',
                confirmButtonText: 'OK',
            });
            return false;
        }

        if ($('#mot_passe').val() == "") {
            Swal.fire({
                icon: 'warning',
                title: 'Champ requis',
                text: 'Il faut Saisir Votre mot de passe ...',
                confirmButtonText: 'OK',
            });
            return false;
        }
        
        // Check if reCAPTCHA is completed
        var response = grecaptcha.getResponse();
        if(response.length == 0) {
            Swal.fire({
                icon: 'warning',
                title: 'reCAPTCHA requis',
                text: 'Veuillez compléter la vérification reCAPTCHA.',
                confirmButtonText: 'OK',
            });
            return false;
        }
    })
  </script>
</body>
</html>