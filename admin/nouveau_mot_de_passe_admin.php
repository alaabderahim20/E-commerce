<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page nouveau mot de passe administrateur</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="../css/style1.css">
     <!-- SweetAlert2 -->
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert2/11.16.1/sweetalert2.min.css">

     <style>
        .password-toggle {
            cursor: pointer;
            position: absolute;
            right: 15px;
            top: 42px;
            color: #058df5;
            user-select: none;
        }
        .position-relative {
            position: relative;
        }
    </style>

</head>
<body>
   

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
                        <a class="nav-link" href="../formations.php">Formations</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../index.php">Produits</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Contact</a>
                    </li>
                    
                    </ul> </div>
        </div>
    </nav>

<!-- Fin Navbar -->


  <!-- Connexion -->

 <!-- Formulaire de réinitialisation -->
 <section class="vh-100" style="background-color: #eee;">
        <div class="container h-100">
            <div class="row d-flex justify-content-center align-items-center h-100">
                <div class="col-lg-12 col-xl-11">
                    <div class="card text-black" style="border-radius: 25px;">
                        <div class="card-body p-md-5">
                            <div class="row justify-content-center">
                                <div class="col-md-10 col-lg-6 col-xl-5 order-2 order-lg-1">
                                    <p class="text-center h1 fw-bold mb-5 mx-1 mx-md-4 mt-5" style="color:rgb(10, 124, 239);">Réinitialiser mot de passe</p>

                                    <form action="" method="POST" id="nouveau_mot_de_passe_admin">


                                        <!-- Password input -->
                                        <div class="d-flex flex-row align-items-center mb-4 position-relative">
                                            <div data-mdb-input-init class="form-outline flex-fill mb-0">
                                                <i class="fas fa-lock fa-lg me-3 fa-fw" style="color:#058df5;"></i>
                                                <label class="form-label" for="form3Example4c">Nouveau mot de passe <span class="text-danger">*</span></label>
                                                <input name="newpasse_Ad" type="password" id="nouveau_mot_de_passe" class="form-control" placeholder="******"/>
                                                <span toggle="#nouveau_mot_de_passe" class="fa-solid fa-eye password-toggle" title="Afficher/Masquer le mot de passe"></span>

                                            </div>
                                        </div>

                                        <div class="d-flex flex-row align-items-center mb-4 position-relative">
                                            <div data-mdb-input-init class="form-outline flex-fill mb-0">
                                                <i class="fas fa-lock fa-lg me-3 fa-fw" style="color:#058df5;"></i>
                                                <label class="form-label" for="form3Example4c">Confirmation du nouveau mot de passe <span class="text-danger">*</span></label>
                                                <input name="confirm_passe_Ad" type="password" id="confirmer_mot_de_passe" class="form-control" placeholder="******"/>
                                                <span toggle="#confirmer_mot_de_passe" class="fa-solid fa-eye password-toggle" title="Afficher/Masquer le mot de passe"></span>

                                            </div>
                                        </div>


                                        <!-- Button pour modifier mot de passe -->
                                        <div class="frame">
                                            <button type="submit" class="custom-btn btn-3">
                                                <span>
                                                    <i class="fas fa-redo"></i> Réinitialiser
                                                </span>
                                            </button>
                                        </div>

                                    </form>
                                </div>
                                <div class="col-md-10 col-lg-6 col-xl-7 d-flex align-items-center order-1 order-lg-2">
                                    <img src="../images/image-nouveau-mot-passe-administrateur.png" class="img-fluid" width="550" alt="Nouveau mot de passe administrateur" style="border-radius: 20px;">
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
                            <a class="nav-link" href="../formations.php">Formations</a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link" href="../index.php">Produits</a>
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

  </body>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

  <!-- SweetAlert2 -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert2/11.16.1/sweetalert2.all.min.js"></script>


  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>

     // Affichage / masquage du mot de passe
    $(".password-toggle").click(function () {
        const inputSelector = $(this).attr("toggle");
        const input = $(inputSelector);
        if (input.attr("type") === "password") {
            input.attr("type", "text");
            $(this).removeClass("fa-eye").addClass("fa-eye-slash");
        } else {
            input.attr("type", "password");
            $(this).removeClass("fa-eye-slash").addClass("fa-eye");
        }
    });


    $('#nouveau_mot_de_passe_admin').submit(function () {

        // Vérifie si le champs est vide
      if ($('#nouveau_mot_de_passe').val() == "" &&  $('#confirmer_mot_de_passe').val() == ""  ) {
        Swal.fire({
          icon: 'warning',
          title: 'Champ requis',
          text: 'Il faut Remplir les champs par un nouveau mot de passe ...',
         
          confirmButtonText: 'OK',

        });

        return false; // Empêche l'envoi
      }

      // Vérifie si le champs est vide
      if ($('#nouveau_mot_de_passe').val() == "") {
        Swal.fire({
          icon: 'warning',
          title: 'Champ requis',
          text: 'Il faut Taper un Nouveau mot de passe ...',
         
          confirmButtonText: 'OK',

        });

        return false; // Empêche l'envoi
      }
    

    

// Vérifie si le champs est vide
if ($('#confirmer_mot_de_passe').val() == "") {
  Swal.fire({
    icon: 'warning',
    title: 'Champ requis',
    text: 'Il faut Confirmer vos nouveau mot de passe ...',
   
    confirmButtonText: 'OK',

  });

  return false; // Empêche l'envoi
}
})
</script>
</html>

<?php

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

$tokenValide = false;
$email = null;
$tokenMessage = ""; // Variable pour stocker les messages d'erreur liés au token

// Vérifier le token
if(isset($_GET['reset_token_admin']) && $_GET['reset_token_admin'] != '') {
    $token = $_GET['reset_token_admin'];
    $stmt = $conn->prepare('SELECT Email_Ad, reset_expiration_admin FROM administrateur WHERE reset_token_admin = ?');
    $stmt->execute([$token]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($result) {
        $resetExpiration = strtotime($result['reset_expiration_admin']);
        $currentTimestamp = time();

        if ($currentTimestamp > $resetExpiration) {
            $tokenMessage = "
                <script>
                    Swal.fire({
                        icon: 'error',
                        title: 'Temps expiré',
                        text: 'Le lien de réinitialisation a expiré. Veuillez en demander un nouveau.',
                        confirmButtonText: 'OK'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = 'mot-de-passe-oublié-admin.php';
                        }
                    });
                </script>
            ";
        } else {
            $tokenValide = true;
            $email = $result['Email_Ad'];
        }
    } else {
        // Le token n'existe pas dans la base de données ou a déjà été utilisé
        $tokenMessage = "
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Token invalide',
                    text: 'Ce lien de réinitialisation est invalide, a déjà été utilisé ou n\\'existe pas.',
                    confirmButtonText: 'OK'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = 'mot-de-passe-oublié-admin.php';
                    }
                });
            </script>
        ";
    }
} else {
    // Aucun token fourni
    $tokenMessage = "
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Accès non autorisé',
                text: 'Vous devez utiliser un lien de réinitialisation valide pour accéder à cette page.',
                confirmButtonText: 'OK'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'mot-de-passe-oublié-admin.php';
                }
            });
        </script>
    ";
}

// Vérifier si le formulaire a été soumis
if ($tokenValide && isset($_POST['newpasse_Ad']) && isset($_POST['confirm_passe_Ad'])) {
    // Vérifier si les deux mots de passe correspondent
    if ($_POST['newpasse_Ad'] === $_POST['confirm_passe_Ad']) {
        // Les mots de passe correspondent, procéder à la mise à jour
        $hashpassword = md5($_POST['newpasse_Ad']);
        $sql = "UPDATE administrateur SET Mot_pass_Ad = ?, reset_token_admin = NULL, reset_expiration_admin = NULL WHERE Email_Ad = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$hashpassword, $email]);

        echo "
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Mot de passe modifié',
                    text: 'Votre mot de passe a été modifié avec succès.',
                    confirmButtonText: 'OK'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = 'login.php';
                    }
                });
            </script>
        ";
    } else {
        // Les mots de passe ne correspondent pas, afficher un message d'erreur
        echo "
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Erreur de confirmation',
                    text: 'Les mots de passe ne correspondent pas. Veuillez réessayer.',
                    confirmButtonText: 'OK'
                });
            </script>
        ";
    }
}
?>

<!-- Afficher le message d'erreur de token si présent -->
<?php if (!empty($tokenMessage)) echo $tokenMessage; ?>