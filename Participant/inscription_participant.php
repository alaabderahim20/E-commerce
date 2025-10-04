<?php
session_start();  // Démarre la session 

if (isset($_SESSION['Nom_Part'])) {
    header('location:profileparticipant.php');
    exit(); 
}


include "../inclu/functions.php";
$ShowRegistreAlert = 0;
$isParticipant = 0;
$errors = [];

if (!empty($_POST)) {
    // Validation des champs
    if (empty($_POST['nom'])) {
        $errors['nom'] = "Le nom est obligatoire";
    }
    
    if (empty($_POST['prenom'])) {
        $errors['prenom'] = "Le prénom est obligatoire";
    }
    
    if (empty($_POST['tel'])) {
        $errors['tel'] = "Le téléphone est obligatoire";
    } elseif (!preg_match('/^[0-9]{8}$/', $_POST['tel'])) {
        $errors['tel'] = "Le téléphone doit contenir 8 chiffres";
    }
    
    if (empty($_POST['email'])) {
        $errors['email'] = "L'email est obligatoire";
    } elseif (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "L'email n'est pas valide";
    } else {
        // Vérifier si l'email existe déjà
        if (emailExistsparticipant($_POST['email'])) {
            $errors['email'] = "Cet email est déjà utilisé";
        }
    }
    
    if (empty($_POST['mot_passe'])) {
        $errors['mot_passe'] = "Le mot de passe est obligatoire";
    } elseif (strlen($_POST['mot_passe']) < 8) {
        $errors['mot_passe'] = "Le mot de passe doit contenir au moins 8 caractères";
    }
    
    if ($_POST['mot_passe'] !== $_POST['confirm_mot_passe']) {
        $errors['confirm_mot_passe'] = "Les mots de passe ne correspondent pas";
    }
    
    // Si pas d'erreurs, procéder à l'inscription
    if (empty($errors)) {
        if (isset($_POST['is_participant']) && $_POST['is_participant'] == "1") {
            $isParticipant = 1;
            // Si la case étudiant est cochée : ajouter uniquement dans la table participant
            if (AddParticipant($_POST)) {
                $ShowRegistreAlert = 1;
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
    <title>Waialys Formation</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="../css/style1.css">
    <link href="https://fonts.googleapis.com/css2?family=Lato&display=swap" rel="stylesheet">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert2/11.16.1/sweetalert2.min.css">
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
                        <a class="nav-link" href="../accueil.php">Accueil</a>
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
                </ul>
            </div>

            <!-- Sign-up button on the right -->
            <div class="d-flex align-items-center">
                <a href="inscription_participant.php" class="btn btn-outline-light ms-auto me-2">S'inscrire</a>
            </div>
        </div>
    </nav>
<!-- Fin Navbar -->

<!-- Inscription -->
<section style="background-color: #eee;">
  <div class="container h-100">
    <div class="row d-flex justify-content-center align-items-center h-100">
      <div class="col-lg-12 col-xl-11">
        <div class="card text-black" style="border-radius: 25px;">
          <div class="card-body">
            <div class="row justify-content-center">
              <div class="col-md-10 col-lg-6 col-xl-5 order-2 order-lg-1">

                <p class="text-center h1 fw-bold mb-4 mt-9" style="margin-left: 50px; color:rgb(10, 124, 239);">Créer votre compte</p>

                <form class="mx-1 mx-md-4" action="inscription_participant.php" method="POST" id="addparticipant" novalidate>

                  <!-- Nom -->
                  <div class="d-flex flex-row align-items-center mb-4">
                   
                    <div class="form-outline flex-fill mb-0">
                         <i class="fas fa-user fa-lg me-3 fa-fw" style="color:#058df5;"></i>
                        <label class="form-label" for="nom">Votre Nom <span class="text-danger">*</label>
                      <input name="nom" id="nom" type="text" class="form-control <?php echo isset($errors['nom']) ? 'is-invalid' : '' ?>" value="<?php echo isset($_POST['nom']) ? htmlspecialchars($_POST['nom']) : '' ?>"  placeholder="Votre Nom complet" required />
                      <?php if (isset($errors['nom'])): ?>
                          <div class="invalid-feedback"><?php echo $errors['nom'] ?></div>
                      <?php endif; ?>
                    </div>
                  </div>

                  <!-- Prénom -->
                  <div class="d-flex flex-row align-items-center mb-4">
                    <div class="form-outline flex-fill mb-0">
                        <i class="fas fa-user fa-lg me-3 fa-fw" style="color:#058df5;"></i>
                        <label class="form-label" for="prenom">Votre Prénom <span class="text-danger">*</label>
                      <input name="prenom" id="prenom" type="text" class="form-control <?php echo isset($errors['prenom']) ? 'is-invalid' : '' ?>" value="<?php echo isset($_POST['prenom']) ? htmlspecialchars($_POST['prenom']) : '' ?>" placeholder="Votre Prénom complet" required />
                      <?php if (isset($errors['prenom'])): ?>
                          <div class="invalid-feedback"><?php echo $errors['prenom'] ?></div>
                      <?php endif; ?>
                    </div>
                  </div>

                  <!-- Téléphone -->
                  <div class="d-flex flex-row align-items-center mb-4">
                    <div class="form-outline flex-fill mb-0">
                        <i class="fas fa-phone fa-lg me-3 fa-fw" style="color:#058df5;"></i>
                      <label class="form-label" for="tel">Votre Téléphone <span class="text-danger">*</label>
                      <input name="tel" id="tel" type="tel" class="form-control <?php echo isset($errors['tel']) ? 'is-invalid' : '' ?>" value="<?php echo isset($_POST['tel']) ? htmlspecialchars($_POST['tel']) : '' ?>" placeholder="00 000 000" required />
                      <?php if (isset($errors['tel'])): ?>
                          <div class="invalid-feedback"><?php echo $errors['tel'] ?></div>
                      <?php endif; ?>
                    </div>
                  </div>

                  <!-- Email -->
                  <div class="d-flex flex-row align-items-center mb-4">
                    <div class="form-outline flex-fill mb-0">
                        <i class="fas fa-envelope fa-lg me-3 fa-fw" style="color:#058df5;"></i>
                      <label class="form-label" for="email">Votre Email <span class="text-danger">*</label>
                      <input name="email" id="email" type="email" class="form-control <?php echo isset($errors['email']) ? 'is-invalid' : '' ?>" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>" placeholder="Votre@email.com" required />
                      <?php if (isset($errors['email'])): ?>
                          <div class="invalid-feedback"><?php echo $errors['email'] ?></div>
                      <?php endif; ?>
                    </div>
                  </div>

                   <!-- entreprise -->
                   <div class="d-flex flex-row align-items-center mb-4">
                    <div class="form-outline flex-fill mb-0">
                         <i class="fas fa-building fa-lg me-3 fa-fw" style="color:#058df5;"></i>
                      <label class="form-label" for="entreprise">Votre Entreprise <span class="text-secondary">(facultatif)</label>
                      <input name="entreprise" id="entreprise" type="text" class="form-control" value="<?php echo isset($_POST['entreprise']) ? htmlspecialchars($_POST['entreprise']) : '' ?>" placeholder="Entreprise" />
                    </div>
                  </div>

               <!-- Mot de passe -->
                <div class="mb-4">
                        <i class="fas fa-lock fa-lg me-3 fa-fw" style="color:#058df5;"></i>
                        <label class="form-label" for="mot_passe">Mot de passe <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input 
                        name="mot_passe" id="mot_passe" type="password" class="form-control <?php echo isset($errors['mot_passe']) ? 'is-invalid' : '' ?>" placeholder="********" required />
                        <span class="input-group-text" id="togglePassword" style="cursor: pointer; color: #058df5;">
                        <i class="fas fa-eye"></i></span>
                    </div>
                        <?php if (isset($errors['mot_passe'])): ?>
                            <div class="invalid-feedback d-block"><?php echo $errors['mot_passe'] ?></div>
                        <?php endif; ?>
                </div>

                <script>
                document.getElementById('togglePassword').addEventListener('click', function () {
                    const passwordInput = document.getElementById('mot_passe');
                    const icon = this.querySelector('i');
                    if (passwordInput.type === 'password') {
                        passwordInput.type = 'text';
                        icon.classList.remove('fa-eye');
                        icon.classList.add('fa-eye-slash');
                    } else {
                        passwordInput.type = 'password';
                        icon.classList.remove('fa-eye-slash');
                        icon.classList.add('fa-eye');
                    }
                });
                </script>



                 <!-- Confirmer mot de passe -->
                <div class="mb-4">
                    <i class="fas fa-key fa-lg me-3 fa-fw" style="color:#058df5;"></i>
                    <label class="form-label" for="confirm_mot_passe">Confirmer mot de passe <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input name="confirm_mot_passe" id="confirm_mot_passe" type="password" class="form-control <?php echo isset($errors['confirm_mot_passe']) ? 'is-invalid' : '' ?>" placeholder="********" required />
                        <span class="input-group-text" id="toggleConfirmPassword" style="cursor: pointer; color: #058df5;"><i class="fas fa-eye"></i></span>
                    </div>
                    <?php if (isset($errors['confirm_mot_passe'])): ?>
                        <div class="invalid-feedback d-block"><?php echo $errors['confirm_mot_passe'] ?></div>
                    <?php endif; ?>
                </div>

                <script>
                document.getElementById('toggleConfirmPassword').addEventListener('click', function () {
                    const input = document.getElementById('confirm_mot_passe');
                    const icon = this.querySelector('i');
                    if (input.type === 'password') {
                    input.type = 'text';
                    icon.classList.replace('fa-eye', 'fa-eye-slash');
                    } else {
                    input.type = 'password';
                    icon.classList.replace('fa-eye-slash', 'fa-eye');
                    }
                });
                </script>


                  <!-- Checkbox étudiant -->
                  <div class="d-flex flex-row align-items-center mb-4">
                    <i class="fas fa-user-graduate fa-lg me-3 fa-fw" style="color:#058df5;"></i>
                    <div class="flex-fill">
                      <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="isParticipant" name="is_participant" value="1" <?php echo isset($_POST['is_participant']) && $_POST['is_participant'] == "1" ? 'checked' : '' ?>>
                        <label class="form-check-label" for="isParticipant">
                          Je souhaite m'inscrire en tant que participant pour accéder aux formations <span class="text-danger">*
                        </label>
                      </div>
                    </div>
                  </div>


                  <div class="d-flex flex-row align-items-center ms-5 mt-5">
                    <span>J'ai déjà un compte</span>
                    <a href="connexionparticipant.php" class="ms-3 text-decoration-none">Se connecter</a>
                </div>

                  <!-- Bouton inscrire -->
                <div class="frame">
                    <button class="custom-btn btn-3" type="submit">
                        <span><i class="fas fa-user-plus"></i> Créer compte</span>
                    </button>
                </div>

                </form>

              </div>
              <div class="col-md-10 col-lg-7 col-xl-7 d-flex align-items-center order-1 order-lg-2">
                <img src="../images/image_page_inscrire.png" class="img-fluid w-60" alt="Sample image" style="border-radius: 20px;">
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
            <p class="slogan">Votre partenaire en formation qui vous <br> accompagne vers l'expertise.</p>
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
<!-- Fin Footer -->

<!-- Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script> 

<!-- SweetAlert2 -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert2/11.16.1/sweetalert2.all.min.js"></script>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function() {
    $('#addparticipant').submit(function(e) {
        // Réinitialiser les erreurs
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').remove();
        
        let isValid = true;
        
        // Validation des champs obligatoires
        $('#addparticipant [required]').each(function() {
            if ($(this).attr('id') !== 'entreprise' && $(this).val().trim() === '') {
                const fieldName = $(this).attr('name');
                let errorMsg = 'Ce champ est obligatoire';
                
                // Messages personnalisés pour certains champs
                if (fieldName === 'tel') errorMsg = 'Le téléphone est obligatoire';
                else if (fieldName === 'email') errorMsg = 'L\'email est obligatoire';
                else if (fieldName === 'mot_passe') errorMsg = 'Le mot de passe est obligatoire';
                else if (fieldName === 'confirm_mot_passe') errorMsg = 'Veuillez confirmer le mot de passe';
                
                $(this).addClass('is-invalid');
                $(this).after('<div class="invalid-feedback">' + errorMsg + '</div>');
                isValid = false;
            }
        });
        
        // Validation spécifique du téléphone
        const tel = $('#tel').val();
        if (tel && !/^[0-9]{8}$/.test(tel)) {
            $('#tel').addClass('is-invalid');
            $('#tel').after('<div class="invalid-feedback">Le téléphone doit contenir 8 chiffres</div>');
            isValid = false;
        }
        
        // Validation email
        const email = $('#email').val();
        if (email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            $('#email').addClass('is-invalid');
            $('#email').after('<div class="invalid-feedback">L\'email n\'est pas valide</div>');
            isValid = false;
        }
        
        // Validation mot de passe
        const password = $('#mot_passe').val();
        if (password && password.length < 8) {
            $('#mot_passe').addClass('is-invalid');
            $('#mot_passe').after('<div class="invalid-feedback">Le mot de passe doit contenir au moins 8 caractères</div>');
            isValid = false;
        }
        
        // Validation confirmation mot de passe
        if ($('#mot_passe').val() !== $('#confirm_mot_passe').val()) {
            $('#confirm_mot_passe').addClass('is-invalid');
            $('#confirm_mot_passe').after('<div class="invalid-feedback">Les mots de passe ne correspondent pas</div>');
            isValid = false;
        }
        
        if (!isValid) {
            e.preventDefault();
            
            // Afficher une alerte générale
            Swal.fire({
                icon: 'error',
                title: 'Erreur',
                text: 'Veuillez corriger les erreurs dans le formulaire',
                confirmButtonText: 'OK',
            });
        }
    });
    
    // Vérification en temps réel de l'email
    $('#email').on('blur', function() {
        const email = $(this).val();
        if (email && /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            $.ajax({
                url: 'check_email.php',
                method: 'POST',
                data: { email: email },
                dataType: 'json',
                success: function(response) {
                    if (response.exists) {
                        $('#email').addClass('is-invalid');
                        $('#email').next('.invalid-feedback').remove();
                        $('#email').after('<div class="invalid-feedback">Cet email est déjà utilisé</div>');
                    }
                }
            });
        }
    });
});
</script>

<?php
    if($isParticipant == 1) {
        print " 
        <script>
            Swal.fire({
            title: 'Succès',
            text: 'Création de compte Participant avec succès',
            icon: 'success',
            showConfirmButton: false,
            showDenyButton: true,
            denyButtonText: '<i class=\"fas fa-sign-in-alt\"></i> Aller à la Connexion',
            denyButtonColor: '#8e44ad' 
            }).then((result) => {
            if (result.isDenied) {
                window.location.href = 'connexionparticipant.php';
            }
                });
        </script>
        ";
    } 

?>
</body>
</html>