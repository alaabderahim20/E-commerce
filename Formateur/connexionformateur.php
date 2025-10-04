<?php
session_start();

if (isset($_SESSION['Nom_Fr'])) {
    // Si l'utilisateur est déjà connecté, on redirige vers la page profile
    header('location:profile_formateur.php');
    exit();
}

include "../inclu/functions.php";
$formateur = true;
$loginError = '';  // Déclaration de l'erreur

// Vérification uniquement si le formulaire a été soumis
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Récupérer les données du formulaire
    $email = $_POST['email_Fr'] ?? '';
    $mot_passe = $_POST['Mot_pass_Fr'] ?? '';

    // Connexion de l'utilisateur avec les données du formulaire
    $formateur =  ConnectFormateur(['email_Fr' => $email, 'Mot_pass_Fr' => $mot_passe]);

    if ($formateur === "email_not_found") {
        $loginError = "Aucun compte n'existe avec cet email.";
    } elseif ($formateur === "wrong_password") {
        $loginError = "Mot de passe incorrect. Veuillez réessayer.";
    } elseif (is_array($formateur) && count($formateur) > 0) {
        if (isset($_POST['g-recaptcha-response']) && !empty($_POST['g-recaptcha-response'])) {
            $secretkey = '6LfIWycrAAAAAJatyDYsQ57sbotXzeBEjSDS2NLt';
            $verifyResponse = file_get_contents(
                'https://www.google.com/recaptcha/api/siteverify?secret=' . $secretkey . '&response=' . $_POST['g-recaptcha-response']
            );
            $response = json_decode($verifyResponse);
            if ($response->success) {
                // Session du client
                $_SESSION['Id_Fr'] = $formateur['Id_Fr'];
                $_SESSION['email_Fr'] = $formateur['email_Fr'];
                $_SESSION['Nom_Fr'] = $formateur['Nom_Fr'];
                $_SESSION['Prénom_Fr'] = $formateur['Prénom_Fr'];
                $_SESSION['Mot_pass_Fr'] = $formateur['Mot_pass_Fr'];
                $_SESSION['Tel_Fr'] = $formateur['Tel_Fr'];
                $_SESSION['spécialité'] = $formateur['spécialité'];


                // Afficher la page intermédiaire avec notification sonore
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
                            // Jouer le son de succès
                            const successSound = document.getElementById('successSound');
                            successSound.play().catch(e => console.log("Le son n'a pas pu être joué : ", e));
                            
                            // Notification visuelle
                            Swal.fire({
                              title: "Connexion réussie 🎉",
                              text: "Bienvenue <?php echo $formateur['Nom_Fr']; ?>",
                              icon: "success",
                              showConfirmButton: false,  // Cette ligne masque le bouton OK
                              timer: 3000,
                              timerProgressBar: true,
                              willClose: () => {
                                  window.location.href = "profile_formateur.php";
                              }
                          });
                        });
                    </script>
                </body>
                </html>
                <?php
                exit();
            } else {
                $recaptchaError = "La vérification reCAPTCHA a échoué. Veuillez réessayer.";
            }
        } else {
            $recaptchaError = "Veuillez compléter la vérification reCAPTCHA.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Connexion Formateur</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" crossorigin="anonymous"/>
  <link rel="stylesheet" href="../css/style1.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert2/11.16.1/sweetalert2.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

 <!-- Google Recaptcha -->
 <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#"><img src="../images/logo.png" alt="Logo" class="navbar-logo"></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
   
  </div>
</nav>

<!-- Connexion -->
<section style="background-color: #eee;">
  <div class="container h-100">
    <div class="row d-flex justify-content-center align-items-center h-100">
      <div class="col-lg-12 col-xl-11">
        <p class="text-center h1 fw-bold mb-5 mt-5">
          <i class="fa-solid fa-graduation-cap fa-xl me-2" style="color:rgb(30, 149, 240);"></i>
          Bienvenue sur l'espace du <br> Formateur
        </p>
        <div class="card text-black" style="border-radius: 25px;">
          <div class="card-body p-md-5">
            <div class="row justify-content-center">
              <div class="col-md-10 col-lg-6 col-xl-5">
                <p class="text-center h1 fw-bold mb-5 mt-4"  style="color:rgb(10, 124, 239);">Connecter</p>

                <form action="connexionformateur.php" method="POST" id="connectformateur">
                  <!-- Email -->
                  <div class="d-flex flex-row align-items-center mb-4">
                    
                    <div class="form-outline flex-fill mb-0">
                      <i class="fas fa-envelope fa-lg me-3 fa-fw" style="color:#058df5;"></i>
                      <label class="form-label" for="emailadmin">Votre Email <span class="text-danger">*</span></label>
                      <input name="email_Fr" id="emailformateur" type="email" class="form-control" placeholder="Votre@email.com"/>
                      
                    </div>
                  </div>

                  <!-- Mot de passe -->
                    <div class="d-flex flex-row align-items-center mb-4">
                        <div class="form-outline flex-fill mb-0 position-relative">
                            <i class="fas fa-lock fa-lg me-3 fa-fw" style="color:#058df5;"></i>
                            <label class="form-label" for="motpasseformateur">Mot de passe <span class="text-danger">*</span></label>
                            <div class="position-relative">
                                <input type="password" id="motpasseformateur" class="form-control" name="Mot_pass_Fr" placeholder="********" style="padding-right: 40px;" />
                                <button type="button" class="btn btn-link position-absolute"style="right: -30px; top: -22px; transform: translateY(-50%); background: none; border: none; color: rgb(12, 152, 246);" onclick="togglePassword('motpasseformateur')"><i class="fas fa-eye" id="eyeIcon-motpasseformateur"></i></button>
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

                  <!-- reCAPTCHA -->
                  <div class="mb-3 mt-5 ms-5">
                        <div class="g-recaptcha" data-sitekey="6LfIWycrAAAAABZynmyITnwV8uG_jImfszUGh7cK" data-callback="enableSubmitBtn"></div>
                  </div>

                  <!-- Mot de passe oublié -->
                  <div class="d-flex justify-content-around align-items-center mb-4">
                    <a href="mot_passe_oubliéformateur.php">Mot de passe oublié?</a>
                  </div>

                  <!-- Bouton -->
                  <div class="frame">
                        <button id="mySubmitBtn" type="submit" class="custom-btn btn-3">
                            <span>
                                <i class="fas fa-sign-in-alt"></i> Connecter
                            </span>
                        </button>
                    </div>
                    
                </form>
              </div>

              <div class="col-md-10 col-lg-6 col-xl-7 d-flex align-items-center">
                <img src="../images/image-page-connexion-formateur.png" class="img-fluid" alt="Image">
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Footer (inchangé, même code) -->
<footer class="footer-section">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-md-3 text-center text-md-start">
        <a href="#"><img src="../images/logo.png" alt="Logo" class="footer-logo"></a>
      </div>
     
    </div>
    <div><p class="slogan">Votre partenaire en formation qui vous <br> accompagne vers l’expertise.</p></div>
    <div class="row align-items-center footer-bottom">
      <div class="col-md-6 text-center text-md-start">
        <p class="copyright">© 2025 Waialys Tous les droits sont réservés.</p>
      </div>
      <div class="col-md-6 text-center text-md-end">
        <a href="#" class="legal-link">Mentions Légales</a>
        <a href="#" class="legal-link">CGV</a>
        <div class="social-icons d-inline-block ms-2 text-md-end">
          <a href="#" class="social-icon linkedin"><i class="fa-brands fa-linkedin"></i></a>
          <a href="#" class="social-icon facebook"><i class="fa-brands fa-facebook"></i></a>
          <a href="#" class="social-icon instagram"><i class="fa-brands fa-instagram"></i></a>
          <a href="#" class="social-icon whatsapp"><i class="fa-brands fa-whatsapp"></i></a>
        </div>
      </div>
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert2/11.16.1/sweetalert2.all.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<?php if (!$formateur): ?>
<script>
  Swal.fire({
    title: 'Erreur',
    text: 'Vérifiez vos coordonnées !',
    icon: 'error',
    confirmButtonText: 'OK'
  });
</script>
<?php endif; ?>

<script>
  $('#connectformateur').submit(function () {
    if ($('#emailformateur').val() === "" || $('#motpasseformateur').val() === "") {
      Swal.fire({
        icon: 'warning',
        title: 'Champ requis',
        text: 'Veuillez remplir tous les champs...',
        confirmButtonText: 'OK'
      });
      return false;
    }
  });
</script>
</body>
</html>
